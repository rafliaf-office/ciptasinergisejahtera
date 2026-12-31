<?php

namespace App\Console\Commands;

use App\Services\MaritimeTelemetryService;
use Illuminate\Console\Command;

class MaritimeAisListenCommand extends Command
{
    protected $signature = 'maritime:ais-listen {--duration=0 : Stop automatically after N seconds (0 = continuous)} {--url= : Override WebSocket URL}';

    protected $description = 'Listen to real-time AIS WebSocket feed (Open Waters / AISStream-compatible) and cache ICONLINE positions';

    public function handle(MaritimeTelemetryService $service): int
    {
        $provider = strtolower(trim((string) config('maritime.provider', 'openwaters')));
        $apiKey = trim((string) config('maritime.api_key', ''));
        $wsUrl = trim((string) ($this->option('url') ?: config('maritime.ws_url', 'wss://ais.openwaters.io/v1/stream')));
        $duration = max(0, (int) $this->option('duration'));

        if ($provider === 'aisstream' && $apiKey === '') {
            $this->error('MARITIME_AIS_API_KEY wajib diisi untuk provider aisstream.');
            return self::FAILURE;
        }

        $fleet = config('maritime.fleet', []);
        $mmsis = array_values(array_filter(array_map(fn ($v) => trim((string) ($v['mmsi'] ?? '')), $fleet)));
        if (empty($mmsis)) {
            $this->error('Daftar armada di config/maritime.php kosong.');
            return self::FAILURE;
        }

        $parts = parse_url($wsUrl);
        if (!$parts || empty($parts['host'])) {
            $this->error("URL WebSocket tidak valid: {$wsUrl}");
            return self::FAILURE;
        }

        $isTls = ($parts['scheme'] ?? 'wss') === 'wss';
        $host = $parts['host'];
        $port = (int) ($parts['port'] ?? ($isTls ? 443 : 80));
        $path = ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');
        $isV0Compat = $provider === 'aisstream' || str_contains($path, '/v0/stream');

        $this->info("Menghubungkan ke {$wsUrl} ({$provider}) untuk " . count($mmsis) . ' kapal ICONLINE...');

        $startedAt = time();
        $totalIngested = 0;

        while ($duration === 0 || (time() - $startedAt) < $duration) {
            $remote = ($isTls ? 'tls://' : 'tcp://') . $host . ':' . $port;
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                    'SNI_enabled' => true,
                    'peer_name' => $host,
                ],
            ]);

            $errno = 0;
            $errstr = '';
            $sock = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
            if (!$sock) {
                $this->warn("Koneksi gagal ({$errno}): {$errstr}. Mencoba ulang dalam 5 detik...");
                if ($duration > 0 && (time() - $startedAt + 5) >= $duration) {
                    break;
                }
                sleep(5);
                continue;
            }

            stream_set_timeout($sock, 5);
            $secKey = base64_encode(random_bytes(16));
            $handshake = "GET {$path} HTTP/1.1\r\n"
                . "Host: {$host}\r\n"
                . "Upgrade: websocket\r\n"
                . "Connection: Upgrade\r\n"
                . "Sec-WebSocket-Key: {$secKey}\r\n"
                . "Sec-WebSocket-Version: 13\r\n\r\n";

            fwrite($sock, $handshake);
            $header = '';
            while (!str_contains($header, "\r\n\r\n")) {
                $chunk = fread($sock, 1024);
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $header .= $chunk;
            }

            if (!str_contains($header, '101')) {
                $this->warn('Handshake WebSocket ditolak: ' . strtok($header, "\r\n"));
                fclose($sock);
                if ($duration > 0 && (time() - $startedAt + 5) >= $duration) {
                    break;
                }
                sleep(5);
                continue;
            }

            $this->info('WebSocket terhubung (101 Switching Protocols). Mengirim langganan MMSI...');

            if ($isV0Compat) {
                $subPayload = [
                    'APIKey' => $apiKey,
                    'BoundingBoxes' => [[[-11.5, 94.5], [6.5, 141.5]]],
                    'FiltersShipMMSI' => $mmsis,
                    'FilterMessageTypes' => ['PositionReport', 'ShipStaticData'],
                ];
                $this->sendTextFrame($sock, json_encode($subPayload));
            } else {
                // Open Waters anonymous allows up to 10 MMSIs per connection
                $subscribeMmsis = array_map('intval', array_slice($mmsis, 0, 10));
                $this->sendTextFrame($sock, json_encode([
                    'type' => 'subscribe',
                    'mmsi' => $subscribeMmsis,
                ]));
            }

            while (!feof($sock) && ($duration === 0 || (time() - $startedAt) < $duration)) {
                $frame = $this->readFrame($sock);
                if ($frame === null) {
                    continue;
                }
                if ($frame['opcode'] === 0x8) {
                    break; // Close frame
                }
                if ($frame['opcode'] === 0x9) {
                    $this->sendPongFrame($sock, $frame['payload']);
                    continue;
                }
                if ($frame['opcode'] !== 0x1) {
                    continue;
                }

                $decoded = json_decode($frame['payload'], true);
                if (!is_array($decoded)) {
                    continue;
                }

                $record = $this->extractRecord($decoded);
                if ($record !== null) {
                    $saved = $service->ingestStreamRecords([$record]);
                    if ($saved > 0) {
                        $totalIngested += $saved;
                        $this->line("[AIS] MMSI {$record['mmsi']} ({$record['lat']}, {$record['lon']})");
                    }
                }
            }

            fclose($sock);
            if ($duration === 0 || (time() - $startedAt) < $duration) {
                $this->warn('Stream terputus, menyambung ulang dalam 5 detik...');
                sleep(5);
            }
        }

        $this->info("Selesai. Total update kapal tersimpan: {$totalIngested}");
        return self::SUCCESS;
    }

    private function extractRecord(array $payload): ?array
    {
        // Format 1: Open Waters native (/v1/stream)
        if (($payload['type'] ?? null) === 'event') {
            $mmsi = trim((string) ($payload['mmsi'] ?? ''));
            if ($mmsi === '') {
                return null;
            }
            $msgType = (string) ($payload['msg_type'] ?? '');
            $msg = is_array($payload['message'] ?? null) ? $payload['message'] : [];

            $rec = [
                'mmsi' => $mmsi,
                'lat' => is_numeric($payload['lat'] ?? null) ? (float) $payload['lat'] : (is_numeric($msg['Latitude'] ?? null) ? (float) $msg['Latitude'] : null),
                'lon' => is_numeric($payload['lon'] ?? null) ? (float) $payload['lon'] : (is_numeric($msg['Longitude'] ?? null) ? (float) $msg['Longitude'] : null),
                'timestamp' => $payload['time'] ?? ($payload['position_at'] ?? null),
            ];

            if ($msgType === 'PositionReport') {
                $rec['speed'] = is_numeric($msg['Sog'] ?? null) ? (float) $msg['Sog'] : null;
                $cog = is_numeric($msg['Cog'] ?? null) ? (float) $msg['Cog'] : null;
                $hdg = (is_numeric($msg['TrueHeading'] ?? null) && (int) $msg['TrueHeading'] <= 360) ? (float) $msg['TrueHeading'] : null;
                $rec['course'] = $cog ?? $hdg;
                $rec['navstat_code'] = is_numeric($msg['NavigationalStatus'] ?? null) ? (int) $msg['NavigationalStatus'] : null;
            } elseif ($msgType === 'ShipStaticData') {
                $rec['imo'] = !empty($msg['ImoNumber']) ? (string) $msg['ImoNumber'] : null;
                $rec['name'] = !empty($msg['Name']) ? trim((string) $msg['Name']) : null;
                $rec['destination'] = !empty($msg['Destination']) ? trim((string) $msg['Destination']) : null;
            }

            return $rec;
        }

        // Format 2: AISStream-compatible (/v0/stream)
        if (isset($payload['MetaData']) && is_array($payload['MetaData'])) {
            $meta = $payload['MetaData'];
            $mmsi = trim((string) ($meta['MMSI'] ?? ''));
            if ($mmsi === '') {
                return null;
            }
            $message = is_array($payload['Message'] ?? null) ? $payload['Message'] : [];
            $pos = is_array($message['PositionReport'] ?? null) ? $message['PositionReport'] : [];
            $static = is_array($message['ShipStaticData'] ?? null) ? $message['ShipStaticData'] : [];

            $cog = is_numeric($pos['Cog'] ?? null) ? (float) $pos['Cog'] : null;
            $hdg = (is_numeric($pos['TrueHeading'] ?? null) && (int) $pos['TrueHeading'] <= 360) ? (float) $pos['TrueHeading'] : null;

            return [
                'mmsi' => $mmsi,
                'imo' => !empty($static['ImoNumber']) ? (string) $static['ImoNumber'] : null,
                'name' => !empty($static['Name']) ? trim((string) $static['Name']) : (!empty($meta['ShipName']) ? trim((string) $meta['ShipName']) : null),
                'lat' => is_numeric($pos['Latitude'] ?? null) ? (float) $pos['Latitude'] : (is_numeric($meta['latitude'] ?? null) ? (float) $meta['latitude'] : null),
                'lon' => is_numeric($pos['Longitude'] ?? null) ? (float) $pos['Longitude'] : (is_numeric($meta['longitude'] ?? null) ? (float) $meta['longitude'] : null),
                'speed' => is_numeric($pos['Sog'] ?? null) ? (float) $pos['Sog'] : null,
                'course' => $cog ?? $hdg,
                'navstat_code' => is_numeric($pos['NavigationalStatus'] ?? null) ? (int) $pos['NavigationalStatus'] : null,
                'destination' => !empty($static['Destination']) ? trim((string) $static['Destination']) : null,
                'timestamp' => $meta['time_utc'] ?? null,
            ];
        }

        return null;
    }

    private function sendTextFrame($sock, string $payload): void
    {
        $this->sendMaskedFrame($sock, 0x1, $payload);
    }

    private function sendPongFrame($sock, string $payload): void
    {
        $this->sendMaskedFrame($sock, 0xA, $payload);
    }

    private function sendMaskedFrame($sock, int $opcode, string $payload): void
    {
        $len = strlen($payload);
        $header = chr(0x80 | ($opcode & 0x0F));
        if ($len <= 125) {
            $header .= chr(0x80 | $len);
        } elseif ($len <= 65535) {
            $header .= chr(0x80 | 126) . pack('n', $len);
        } else {
            $header .= chr(0x80 | 127) . pack('J', $len);
        }

        $mask = random_bytes(4);
        $masked = '';
        for ($i = 0; $i < $len; $i++) {
            $masked .= $payload[$i] ^ $mask[$i % 4];
        }
        @fwrite($sock, $header . $mask . $masked);
    }

    private function readFrame($sock): ?array
    {
        $hdr = $this->readExact($sock, 2);
        if ($hdr === null) {
            return null;
        }
        $opcode = ord($hdr[0]) & 0x0F;
        $masked = (ord($hdr[1]) & 0x80) !== 0;
        $len = ord($hdr[1]) & 0x7F;

        if ($len === 126) {
            $ext = $this->readExact($sock, 2);
            if ($ext === null) {
                return null;
            }
            $len = unpack('n', $ext)[1];
        } elseif ($len === 127) {
            $ext = $this->readExact($sock, 8);
            if ($ext === null) {
                return null;
            }
            $len = unpack('J', $ext)[1];
        }

        $mask = $masked ? $this->readExact($sock, 4) : '';
        $payload = $len > 0 ? $this->readExact($sock, $len) : '';
        if ($payload === null) {
            return null;
        }
        if ($masked && strlen($mask) === 4) {
            for ($i = 0; $i < $len; $i++) {
                $payload[$i] = $payload[$i] ^ $mask[$i % 4];
            }
        }

        return ['opcode' => $opcode, 'payload' => $payload];
    }

    private function readExact($sock, int $length): ?string
    {
        $buf = '';
        while (strlen($buf) < $length) {
            $chunk = @fread($sock, $length - strlen($buf));
            if ($chunk === false || $chunk === '') {
                $meta = stream_get_meta_data($sock);
                if (!empty($meta['timed_out'])) {
                    return null;
                }
                return null;
            }
            $buf .= $chunk;
        }
        return $buf;
    }
}
