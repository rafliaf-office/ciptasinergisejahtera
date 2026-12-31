<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MaritimeTelemetryService
{
    /**
     * Active Indonesian ports with UN/LOCODE and common AIS destination aliases.
     */
    private const PORTS = [
        [
            'id' => 'jakarta',
            'name' => 'Jakarta',
            'code' => 'JKT',
            'port_name' => 'Tanjung Priok',
            'lat' => -6.1045,
            'lon' => 106.8860,
            'aliases' => ['JAKARTA', 'IDJKT', 'JKT', 'PRIOK', 'TG PRIOK', 'TANJUNG PRIOK', 'TANJUNGPRIOK'],
        ],
        [
            'id' => 'pontianak',
            'name' => 'Pontianak',
            'code' => 'PNK',
            'port_name' => 'Dwikora',
            'lat' => -0.0206,
            'lon' => 109.3333,
            'aliases' => ['PONTIANAK', 'IDPNK', 'PNK', 'DWIKORA'],
        ],
        [
            'id' => 'batam',
            'name' => 'Batam',
            'code' => 'BTM',
            'port_name' => 'Batu Ampar',
            'lat' => 1.1585,
            'lon' => 104.0005,
            'aliases' => ['BATAM', 'IDBTH', 'BTM', 'BATU AMPAR', 'SEKUPANG'],
        ],
        [
            'id' => 'surabaya',
            'name' => 'Surabaya',
            'code' => 'SBY',
            'port_name' => 'Tanjung Perak',
            'lat' => -7.2044,
            'lon' => 112.7330,
            'aliases' => ['SURABAYA', 'IDSUB', 'SBY', 'SUB', 'PERAK', 'TG PERAK', 'TANJUNG PERAK', 'TANJUNGPERAK'],
        ],
        [
            'id' => 'semarang',
            'name' => 'Semarang',
            'code' => 'SRG',
            'port_name' => 'Tanjung Emas',
            'lat' => -6.9497,
            'lon' => 110.4250,
            'aliases' => ['SEMARANG', 'IDSRG', 'SRG', 'TG EMAS', 'TANJUNG EMAS'],
        ],
        [
            'id' => 'samarinda',
            'name' => 'Samarinda',
            'code' => 'SMD',
            'port_name' => 'Samarinda',
            'lat' => -0.5060,
            'lon' => 117.1520,
            'aliases' => ['SAMARINDA', 'IDSRI', 'SMD', 'SRI', 'PALARAN'],
        ],
        [
            'id' => 'balikpapan',
            'name' => 'Balikpapan',
            'code' => 'BPN',
            'port_name' => 'Semayang',
            'lat' => -1.2740,
            'lon' => 116.8090,
            'aliases' => ['BALIKPAPAN', 'IDBPN', 'BPN', 'SEMAYANG', 'KARIANGAU'],
        ],
        [
            'id' => 'makassar',
            'name' => 'Makassar',
            'code' => 'MKS',
            'port_name' => 'Soekarno-Hatta',
            'lat' => -5.1210,
            'lon' => 119.4060,
            'aliases' => ['MAKASSAR', 'IDMAK', 'MKS', 'MAK', 'UJUNG PANDANG', 'SOEKARNO'],
        ],
        [
            'id' => 'tanjung_pinang',
            'name' => 'Tanjung Pinang',
            'code' => 'TPG',
            'port_name' => 'Sri Bintan Pura',
            'lat' => 0.9285,
            'lon' => 104.4425,
            'aliases' => ['TANJUNG PINANG', 'TG PINANG', 'IDTNJ', 'TPG', 'TNJ', 'BINTAN'],
        ],
        [
            'id' => 'banjarmasin',
            'name' => 'Banjarmasin',
            'code' => 'BJM',
            'port_name' => 'Trisakti',
            'lat' => -3.3325,
            'lon' => 114.5580,
            'aliases' => ['BANJARMASIN', 'IDBDJ', 'BJM', 'BDJ', 'TRISAKTI'],
        ],
    ];

    /**
     * Active inter-island sea-lane routes.
     */
    private const ROUTES = [
        ['from' => 'jakarta', 'to' => 'surabaya'],
        ['from' => 'jakarta', 'to' => 'pontianak'],
        ['from' => 'jakarta', 'to' => 'batam'],
        ['from' => 'jakarta', 'to' => 'tanjung_pinang'],
        ['from' => 'jakarta', 'to' => 'banjarmasin'],
        ['from' => 'surabaya', 'to' => 'banjarmasin'],
        ['from' => 'surabaya', 'to' => 'balikpapan'],
        ['from' => 'surabaya', 'to' => 'samarinda'],
        ['from' => 'surabaya', 'to' => 'makassar'],
        ['from' => 'surabaya', 'to' => 'pontianak'],
        ['from' => 'pontianak', 'to' => 'balikpapan'],
        ['from' => 'banjarmasin', 'to' => 'makassar'],
        ['from' => 'banjarmasin', 'to' => 'balikpapan'],
        ['from' => 'balikpapan', 'to' => 'samarinda'],
    ];

    /**
     * Indonesian short month labels for telemetry timestamps.
     */
    private const ID_MONTHS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Standard AIS navigational status descriptions.
     */
    private const NAVSTAT_LABELS = [
        0 => 'Under way using engine',
        1 => 'At anchor',
        2 => 'Not under command',
        3 => 'Restricted manoeuvrability',
        4 => 'Constrained by draught',
        5 => 'Moored',
        6 => 'Aground',
        7 => 'Engaged in fishing',
        8 => 'Under way sailing',
        15 => 'Not defined',
    ];

    /**
     * Shared cache key for live WebSocket AIS records (Open Waters / AISStream).
     */
    public const STREAM_CACHE_KEY = 'maritime_live_ais_stream_records';

    /**
     * Provider display names.
     */
    private const PROVIDER_LABELS = [
        'openwaters' => 'Open Waters AIS',
        'aisstream' => 'AISStream Compatible',
        'vesselfinder' => 'VesselFinder',
        'datalastic' => 'Datalastic',
        'myshiptracking' => 'MyShipTracking',
    ];

    /**
     * Ingest live AIS records from browser WebSocket or `maritime:ais-listen` command.
     * Strictly accepts verified ICONLINE MMSIs from config('maritime.fleet') and merges
     * partial updates (e.g., PositionReport + ShipStaticData) cleanly.
     */
    public function ingestStreamRecords(array $items): int
    {
        $fleet = config('maritime.fleet', []);
        $allowedMmsis = [];
        foreach ($fleet as $vessel) {
            $m = trim((string) ($vessel['mmsi'] ?? ''));
            if ($m !== '') {
                $allowedMmsis[$m] = true;
            }
        }
        if (empty($allowedMmsis) || empty($items)) {
            return 0;
        }

        $stored = Cache::get(self::STREAM_CACHE_KEY, []);
        if (!is_array($stored)) {
            $stored = [];
        }

        $accepted = 0;
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $mmsi = trim((string) ($item['mmsi'] ?? ''));
            if ($mmsi === '' || !isset($allowedMmsis[$mmsi])) {
                continue;
            }

            $existing = is_array($stored[$mmsi] ?? null) ? $stored[$mmsi] : [
                'mmsi' => $mmsi,
                'imo' => null,
                'name' => null,
                'lat' => null,
                'lon' => null,
                'speed' => null,
                'course' => null,
                'navstat_code' => null,
                'nav_status' => null,
                'destination' => null,
                'last_port' => null,
                'eta' => null,
                'timestamp' => null,
            ];

            if (array_key_exists('lat', $item) && is_numeric($item['lat'])) {
                $existing['lat'] = (float) $item['lat'];
            }
            if (array_key_exists('lon', $item) && is_numeric($item['lon'])) {
                $existing['lon'] = (float) $item['lon'];
            }
            if (array_key_exists('speed', $item) && is_numeric($item['speed'])) {
                $existing['speed'] = (float) $item['speed'];
            }
            if (array_key_exists('course', $item) && is_numeric($item['course'])) {
                $existing['course'] = (float) $item['course'];
            }
            if (array_key_exists('navstat_code', $item) && is_numeric($item['navstat_code'])) {
                $existing['navstat_code'] = (int) $item['navstat_code'];
            }
            foreach (['imo', 'name', 'nav_status', 'destination', 'last_port', 'eta', 'timestamp'] as $strField) {
                $val = isset($item[$strField]) ? trim((string) $item[$strField]) : '';
                if ($val !== '' && $val !== '0') {
                    $existing[$strField] = $val;
                }
            }

            if (empty($existing['timestamp'])) {
                $existing['timestamp'] = now('UTC')->toIso8601String();
            }

            $stored[$mmsi] = $existing;
            $accepted++;
        }

        if ($accepted > 0) {
            $ttl = max(300, (int) config('maritime.stream_cache_ttl', 86400));
            Cache::put(self::STREAM_CACHE_KEY, $stored, $ttl);
        }

        return $accepted;
    }

    /**
     * Build a telemetry snapshot for the complete ICONLINE fleet exclusively from
     * external AIS provider APIs (zero local database queries).
     */
    public function getTelemetrySnapshot(): array
    {
        $now = now('Asia/Jakarta');
        $provider = strtolower(trim((string) config('maritime.provider', 'openwaters')));
        if (!isset(self::PROVIDER_LABELS[$provider])) {
            $provider = 'openwaters';
        }
        $providerLabel = self::PROVIDER_LABELS[$provider];
        $apiKey = trim((string) config('maritime.api_key', ''));
        $wsUrl = trim((string) config('maritime.ws_url', 'wss://ais.openwaters.io/v1/stream'));
        $cacheTtl = max(15, (int) config('maritime.cache_ttl', 60));
        $fleet = config('maritime.fleet', []);

        $portMap = [];
        foreach (self::PORTS as $p) {
            $portMap[$p['id']] = $p;
        }

        $isStreamProvider = in_array($provider, ['openwaters', 'aisstream'], true);
        $browserStream = [
            'enabled' => false,
            'url' => null,
            'max_mmsi_per_conn' => 10,
        ];

        $aisStatus = 'unconfigured';
        $aisMessage = "Provider AIS: {$providerLabel} (isi MARITIME_AIS_API_KEY di .env)";
        $aisRecords = [];

        if ($isStreamProvider) {
            $stored = Cache::get(self::STREAM_CACHE_KEY, []);
            if (is_array($stored)) {
                $aisRecords = $stored;
            }
            $aisStatus = 'streaming';
            if ($provider === 'openwaters' && $apiKey === '') {
                $browserStream = [
                    'enabled' => true,
                    'url' => $wsUrl !== '' ? $wsUrl : 'wss://ais.openwaters.io/v1/stream',
                    'max_mmsi_per_conn' => 10,
                ];
            }
            $aisMessage = "{$providerLabel} · Terhubung (menunggu sinyal kapal)";
        } elseif ($apiKey !== '' && !empty($fleet)) {
            $mmsis = array_values(array_filter(array_map(fn ($v) => trim((string) ($v['mmsi'] ?? '')), $fleet)));
            $cacheKey = "maritime_ais_snapshot_{$provider}_" . md5($apiKey . '|' . implode(',', $mmsis));

            try {
                $fetched = Cache::remember($cacheKey, $cacheTtl, function () use ($provider, $apiKey, $mmsis) {
                    return $this->fetchFromProvider($provider, $apiKey, $mmsis);
                });

                if (isset($fetched['error'])) {
                    $aisStatus = 'error';
                    $aisMessage = "AIS {$providerLabel}: {$fetched['error']}";
                    Cache::forget($cacheKey);
                } elseif (!empty($fetched['records'])) {
                    $aisRecords = $fetched['records'];
                    $aisStatus = 'connected';
                    $aisMessage = "AIS Live · {$providerLabel}";
                } else {
                    $aisStatus = 'error';
                    $aisMessage = "AIS {$providerLabel}: data armada kosong";
                    Cache::forget($cacheKey);
                }
            } catch (\Throwable $e) {
                Log::warning("MaritimeTelemetryService [{$provider}] failed: " . $e->getMessage());
                $aisStatus = 'error';
                $aisMessage = "AIS {$providerLabel}: gagal menghubungi API";
            }
        }

        $vessels = [];
        $portCounts = array_fill_keys(array_keys($portMap), 0);
        $hasAnyLiveAis = false;
        $liveVesselCount = 0;

        foreach ($fleet as $idx => $base) {
            $mmsi = trim((string) ($base['mmsi'] ?? ''));
            $imo = trim((string) ($base['imo'] ?? ''));
            $live = $mmsi !== '' ? ($aisRecords[$mmsi] ?? null) : null;
            if (!$live && $imo !== '') {
                $live = $aisRecords['IMO:' . $imo] ?? null;
            }

            if ($live && $live['lat'] !== null && $live['lon'] !== null) {
                $hasAnyLiveAis = true;
                $liveVesselCount++;
                $lat = round((float) $live['lat'], 4);
                $lon = round((float) $live['lon'], 4);
                $speed = round((float) ($live['speed'] ?? 0.0), 1);
                $course = (int) round((float) ($live['course'] ?? 0.0));
                $navStatCode = $live['navstat_code'] ?? null;
                $navStatus = trim((string) ($live['nav_status'] ?? ''));
                if ($navStatus === '' && $navStatCode !== null && isset(self::NAVSTAT_LABELS[$navStatCode])) {
                    $navStatus = self::NAVSTAT_LABELS[$navStatCode];
                }

                $nearest = $this->findNearestPort($lat, $lon);
                $isMooredOrAnchored = in_array($navStatCode, [1, 5], true)
                    || (bool) preg_match('/moor|anchor|berth/i', $navStatus);
                $isDocked = ($isMooredOrAnchored || $speed < 1.0) && $nearest['distance_km'] <= 45.0;

                $originPort = $this->matchPortByAlias($live['last_port'] ?? null)
                    ?? ($portMap[$base['origin']] ?? $portMap['surabaya']);
                $destPort = $this->matchPortByAlias($live['destination'] ?? null)
                    ?? ($isDocked ? $nearest['port'] : ($portMap[$base['destination']] ?? $portMap['jakarta']));

                $portId = $isDocked ? $nearest['port']['id'] : null;
                if ($isDocked) {
                    $portCounts[$portId]++;
                }

                $activityAt = $this->parseAisTimestampWib($live['timestamp'] ?? null, $now);
                $rawDest = trim((string) ($live['destination'] ?? ''));

                $vessels[] = [
                    'id' => 'v-' . ($idx + 1),
                    'name' => !empty($live['name']) ? trim((string) $live['name']) : $base['name'],
                    'imo_number' => 'IMO ' . (!empty($live['imo']) ? $live['imo'] : $imo),
                    'mmsi' => $mmsi,
                    'vessel_type' => $base['vessel_type'] ?? 'Container Ship',
                    'route_service' => $originPort['name'] . ' - ' . $destPort['name'],
                    'origin_id' => $originPort['id'],
                    'origin_name' => $originPort['name'],
                    'origin_code' => $originPort['code'],
                    'destination_id' => $destPort['id'],
                    'destination_name' => $destPort['name'],
                    'destination_code' => $destPort['code'],
                    'raw_destination' => $rawDest !== '' ? $rawDest : $destPort['name'],
                    'port_id' => $portId,
                    'status' => $isDocked ? 'docked' : 'sailing',
                    'status_label' => $isDocked ? 'Docked / Sandar' : 'Under Way',
                    'nav_status' => $navStatus !== '' ? $navStatus : ($isDocked ? 'Moored' : 'Under way using engine'),
                    'activity_phase' => $isDocked ? 'DISCHARGE' : 'DEPARTURE',
                    'milestone' => $isDocked ? 'ARRIVAL_POD' : null,
                    'activity_at_wib' => $this->formatIndonesianWib($activityAt),
                    'is_live_ais' => true,
                    'lat' => $lat,
                    'lon' => $lon,
                    'speed_knots' => $speed,
                    'course_deg' => $course,
                    'progress' => $isDocked ? 1.0 : 0.5,
                    'cycle_sec' => (int) ($base['cycle_sec'] ?? 46),
                    'phase' => (float) ($base['phase'] ?? 0.0),
                    'eta_wib' => !empty($live['eta'])
                        ? $this->formatIndonesianWib($this->parseAisTimestampWib($live['eta'], $now))
                        : ($isDocked ? 'Sandar di ' . $nearest['port']['name'] : 'Menuju ' . $destPort['name']),
                ];
                continue;
            }

            // Standby preview when MARITIME_AIS_API_KEY is not configured or vessel has no recent AIS ping
            $origin = $portMap[$base['origin']] ?? $portMap['surabaya'];
            $dest = $portMap[$base['destination']] ?? $portMap['jakarta'];
            $isDocked = ($base['default_state'] ?? 'docked') === 'docked'
                && !empty($base['default_port_id'])
                && isset($portMap[$base['default_port_id']]);

            if ($isDocked) {
                $port = $portMap[$base['default_port_id']];
                $lat = $port['lat'];
                $lon = $port['lon'];
                $progress = 1.0;
                $speed = 0.0;
                $course = 0;
                $statusLabel = 'Docked / Sandar';
                $navStatus = 'Moored';
                $etaLabel = 'Sandar di ' . $port['name'];
                $portCounts[$port['id']]++;
            } else {
                $cycleSec = (float) ($base['cycle_sec'] ?? 46);
                $elapsed = fmod((float) $now->timestamp, $cycleSec);
                $progress = fmod(($elapsed / $cycleSec) + (float) ($base['phase'] ?? 0.0), 1.0);
                $pos = $this->interpolateCurvedPoint($origin['lon'], $origin['lat'], $dest['lon'], $dest['lat'], $progress);
                $nextPos = $this->interpolateCurvedPoint($origin['lon'], $origin['lat'], $dest['lon'], $dest['lat'], min(1.0, $progress + 0.02));
                $lat = round($pos['lat'], 4);
                $lon = round($pos['lon'], 4);
                $course = $this->computeBearing($pos['lat'], $pos['lon'], $nextPos['lat'], $nextPos['lon']);
                $speed = round((float) ($base['speed'] ?? 12.5), 1);
                $statusLabel = 'Under Way';
                $navStatus = 'Under way using engine';
                $etaHours = max(1, (int) round((1.0 - $progress) * 18));
                $etaLabel = $now->copy()->addHours($etaHours)->format('d/m H:i') . ' WIB';
            }

            $activityAt = $now->copy()->subMinutes((int) ($base['offset_min'] ?? 120));

            $vessels[] = [
                'id' => 'v-' . ($idx + 1),
                'name' => $base['name'],
                'imo_number' => 'IMO ' . $imo,
                'mmsi' => $mmsi,
                'vessel_type' => $base['vessel_type'] ?? 'Container Ship',
                'route_service' => $origin['name'] . ' - ' . $dest['name'],
                'origin_id' => $origin['id'],
                'origin_name' => $origin['name'],
                'origin_code' => $origin['code'],
                'destination_id' => $dest['id'],
                'destination_name' => $dest['name'],
                'destination_code' => $dest['code'],
                'raw_destination' => $dest['name'],
                'port_id' => $isDocked ? $base['default_port_id'] : null,
                'status' => $isDocked ? 'docked' : 'sailing',
                'status_label' => $statusLabel,
                'nav_status' => $navStatus,
                'activity_phase' => $isDocked ? 'DISCHARGE' : 'DEPARTURE',
                'milestone' => $isDocked ? 'ARRIVAL_POD' : null,
                'activity_at_wib' => $this->formatIndonesianWib($activityAt),
                'is_live_ais' => false,
                'lat' => $lat,
                'lon' => $lon,
                'speed_knots' => $speed,
                'course_deg' => $course,
                'progress' => round($progress, 4),
                'cycle_sec' => (int) ($base['cycle_sec'] ?? 46),
                'phase' => (float) ($base['phase'] ?? 0.0),
                'eta_wib' => $etaLabel,
            ];
        }

        if ($isStreamProvider && $liveVesselCount > 0) {
            $aisStatus = 'connected';
            $aisMessage = "{$providerLabel} · {$liveVesselCount}/" . count($fleet) . ' kapal live';
        }

        $ports = [];
        foreach (self::PORTS as $p) {
            $ports[] = [
                'id' => $p['id'],
                'name' => $p['name'],
                'code' => $p['code'],
                'port_name' => $p['port_name'],
                'lat' => $p['lat'],
                'lon' => $p['lon'],
                'vessel_count' => $portCounts[$p['id']] ?? 0,
            ];
        }

        $portsMeta = array_map(fn ($p) => [
            'id' => $p['id'],
            'name' => $p['name'],
            'code' => $p['code'],
            'lat' => $p['lat'],
            'lon' => $p['lon'],
            'aliases' => $p['aliases'],
        ], self::PORTS);

        return [
            'eyebrow' => 'MARITIME TELEMETRY',
            'title' => 'ICON Vessel',
            'is_live' => $hasAnyLiveAis,
            'is_live_ais' => $hasAnyLiveAis,
            'live_vessel_count' => $liveVesselCount,
            'provider' => $provider,
            'provider_label' => $providerLabel,
            'ais_status' => $aisStatus,
            'ais_message' => $aisMessage,
            'browser_stream' => $browserStream,
            'source' => strtoupper($provider) . '_AIS',
            'updated_at_wib' => $now->format('H.i.s') . ' WIB',
            'total_vessels' => count($vessels),
            'default_port' => 'jakarta',
            'ports' => $ports,
            'ports_meta' => $portsMeta,
            'routes' => self::ROUTES,
            'vessels' => $vessels,
        ];
    }

    /**
     * Dispatch bulk AIS lookup to the configured external provider.
     */
    private function fetchFromProvider(string $provider, string $apiKey, array $mmsis): array
    {
        return match ($provider) {
            'datalastic' => $this->fetchDatalastic($apiKey, $mmsis),
            'myshiptracking' => $this->fetchMyShipTracking($apiKey, $mmsis),
            default => $this->fetchVesselFinder($apiKey, $mmsis),
        };
    }

    /**
     * VesselFinder bulk AIS API (https://api.vesselfinder.com/vessels).
     */
    private function fetchVesselFinder(string $apiKey, array $mmsis): array
    {
        $timeout = max(5, (int) config('maritime.timeout', 12));
        $response = Http::timeout($timeout)->get('https://api.vesselfinder.com/vessels', [
            'userkey' => $apiKey,
            'mmsi' => implode(',', $mmsis),
            'extradata' => 'voyage',
            'format' => 'json',
        ]);

        if (!$response->successful()) {
            return ['error' => 'HTTP ' . $response->status()];
        }

        $json = $response->json();
        if (is_array($json) && isset($json['error'])) {
            return ['error' => (string) $json['error']];
        }
        if (!is_array($json)) {
            return ['error' => 'Format JSON tidak valid'];
        }

        $records = [];
        foreach ($json as $item) {
            $ais = $item['AIS'] ?? null;
            if (!is_array($ais)) {
                continue;
            }
            $voyage = is_array($item['VOYAGE'] ?? null) ? $item['VOYAGE'] : [];
            $mmsi = trim((string) ($ais['MMSI'] ?? ''));
            $imo = trim((string) ($ais['IMO'] ?? ''));
            $normalized = [
                'mmsi' => $mmsi,
                'imo' => $imo,
                'name' => $ais['NAME'] ?? null,
                'lat' => is_numeric($ais['LATITUDE'] ?? null) ? (float) $ais['LATITUDE'] : null,
                'lon' => is_numeric($ais['LONGITUDE'] ?? null) ? (float) $ais['LONGITUDE'] : null,
                'speed' => is_numeric($ais['SPEED'] ?? null) ? (float) $ais['SPEED'] : 0.0,
                'course' => is_numeric($ais['COURSE'] ?? null) ? (float) $ais['COURSE'] : (is_numeric($ais['HEADING'] ?? null) ? (float) $ais['HEADING'] : 0.0),
                'navstat_code' => is_numeric($ais['NAVSTAT'] ?? null) ? (int) $ais['NAVSTAT'] : null,
                'nav_status' => null,
                'destination' => $ais['DESTINATION'] ?? null,
                'last_port' => $voyage['LAST_PORT'] ?? null,
                'eta' => $ais['ETA'] ?? null,
                'timestamp' => $ais['TIMESTAMP'] ?? null,
            ];
            if ($mmsi !== '') {
                $records[$mmsi] = $normalized;
            }
            if ($imo !== '') {
                $records['IMO:' . $imo] = $normalized;
            }
        }

        return ['records' => $records];
    }

    /**
     * Datalastic bulk AIS API (https://api.datalastic.com/api/v0/vessel_bulk).
     */
    private function fetchDatalastic(string $apiKey, array $mmsis): array
    {
        $timeout = max(5, (int) config('maritime.timeout', 12));
        $pairs = ['api-key=' . urlencode($apiKey)];
        foreach ($mmsis as $mmsi) {
            $pairs[] = 'mmsi=' . urlencode($mmsi);
        }
        $url = 'https://api.datalastic.com/api/v0/vessel_bulk?' . implode('&', $pairs);

        $response = Http::timeout($timeout)->get($url);
        if (!$response->successful()) {
            return ['error' => 'HTTP ' . $response->status()];
        }

        $json = $response->json();
        $list = $json['data']['vessels'] ?? null;
        if (!is_array($list)) {
            $errMsg = $json['error']['message'] ?? ($json['message'] ?? 'Format JSON tidak valid');
            return ['error' => (string) $errMsg];
        }

        $records = [];
        foreach ($list as $v) {
            if (!is_array($v)) {
                continue;
            }
            $mmsi = trim((string) ($v['mmsi'] ?? ''));
            $imo = trim((string) ($v['imo'] ?? ''));
            $normalized = [
                'mmsi' => $mmsi,
                'imo' => $imo,
                'name' => $v['name'] ?? null,
                'lat' => is_numeric($v['lat'] ?? null) ? (float) $v['lat'] : null,
                'lon' => is_numeric($v['lon'] ?? null) ? (float) $v['lon'] : null,
                'speed' => is_numeric($v['speed'] ?? null) ? (float) $v['speed'] : 0.0,
                'course' => is_numeric($v['course'] ?? null) ? (float) $v['course'] : (is_numeric($v['heading'] ?? null) ? (float) $v['heading'] : 0.0),
                'navstat_code' => null,
                'nav_status' => $v['navigation_status'] ?? null,
                'destination' => $v['dest_port'] ?? ($v['destination'] ?? null),
                'last_port' => $v['dep_port'] ?? null,
                'eta' => $v['eta'] ?? null,
                'timestamp' => $v['last_position'] ?? null,
            ];
            if ($mmsi !== '') {
                $records[$mmsi] = $normalized;
            }
            if ($imo !== '') {
                $records['IMO:' . $imo] = $normalized;
            }
        }

        return ['records' => $records];
    }

    /**
     * MyShipTracking bulk AIS API (https://api.myshiptracking.com/api/v2/vessel/bulk).
     */
    private function fetchMyShipTracking(string $apiKey, array $mmsis): array
    {
        $timeout = max(5, (int) config('maritime.timeout', 12));
        $response = Http::timeout($timeout)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'x-api-key' => $apiKey,
            ])
            ->get('https://api.myshiptracking.com/api/v2/vessel/bulk', [
                'mmsi' => implode(',', $mmsis),
                'response' => 'extended',
            ]);

        if (!$response->successful()) {
            return ['error' => 'HTTP ' . $response->status()];
        }

        $json = $response->json();
        $list = $json['data'] ?? null;
        if (!is_array($list)) {
            $errMsg = $json['message'] ?? 'Format JSON tidak valid';
            return ['error' => (string) $errMsg];
        }

        $records = [];
        foreach ($list as $v) {
            if (!is_array($v)) {
                continue;
            }
            $mmsi = trim((string) ($v['mmsi'] ?? ''));
            $imo = trim((string) ($v['imo'] ?? ''));
            $normalized = [
                'mmsi' => $mmsi,
                'imo' => $imo,
                'name' => $v['vessel_name'] ?? null,
                'lat' => is_numeric($v['lat'] ?? null) ? (float) $v['lat'] : null,
                'lon' => is_numeric($v['lng'] ?? null) ? (float) $v['lng'] : null,
                'speed' => is_numeric($v['speed'] ?? null) ? (float) $v['speed'] : 0.0,
                'course' => is_numeric($v['course'] ?? null) ? (float) $v['course'] : 0.0,
                'navstat_code' => is_numeric($v['nav_status'] ?? null) ? (int) $v['nav_status'] : null,
                'nav_status' => is_string($v['nav_status'] ?? null) ? $v['nav_status'] : null,
                'destination' => $v['destination'] ?? null,
                'last_port' => $v['last_port'] ?? null,
                'eta' => $v['eta'] ?? null,
                'timestamp' => $v['received'] ?? null,
            ];
            if ($mmsi !== '') {
                $records[$mmsi] = $normalized;
            }
            if ($imo !== '') {
                $records['IMO:' . $imo] = $normalized;
            }
        }

        return ['records' => $records];
    }

    private function matchPortByAlias(?string $raw): ?array
    {
        $clean = strtoupper(trim((string) $raw));
        if ($clean === '' || $clean === '-') {
            return null;
        }
        $normalized = preg_replace('/[^A-Z0-9\s]/', ' ', $clean);
        $normalized = preg_replace('/\s+/', ' ', trim((string) $normalized));
        foreach (self::PORTS as $port) {
            foreach ($port['aliases'] as $alias) {
                if ($normalized === $alias || str_contains($normalized, $alias)) {
                    return $port;
                }
            }
        }
        return null;
    }

    private function findNearestPort(float $lat, float $lon): array
    {
        $bestPort = self::PORTS[0];
        $bestDist = INF;
        foreach (self::PORTS as $port) {
            $d = $this->haversineKm($lat, $lon, $port['lat'], $port['lon']);
            if ($d < $bestDist) {
                $bestDist = $d;
                $bestPort = $port;
            }
        }
        return [
            'port' => $bestPort,
            'distance_km' => $bestDist,
        ];
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadiusKm * $c;
    }

    private function parseAisTimestampWib(?string $raw, Carbon $fallback): Carbon
    {
        $str = trim((string) $raw);
        if ($str === '') {
            return $fallback->copy();
        }
        try {
            // AIS API timestamps are typically UTC
            return Carbon::parse($str, 'UTC')->setTimezone('Asia/Jakarta');
        } catch (\Throwable $e) {
            return $fallback->copy();
        }
    }

    private function formatIndonesianWib(Carbon $dt): string
    {
        $month = self::ID_MONTHS[(int) $dt->format('n')] ?? $dt->format('M');
        return $dt->format('d') . ' ' . $month . ' ' . $dt->format('Y, H.i.s') . ' WIB';
    }

    /**
     * Compute a smooth quadratic Bezier point between two geographic coordinates.
     */
    private function interpolateCurvedPoint(float $lon1, float $lat1, float $lon2, float $lat2, float $t): array
    {
        $mx = ($lon1 + $lon2) / 2.0;
        $my = ($lat1 + $lat2) / 2.0;
        $dx = $lon2 - $lon1;
        $dy = $lat2 - $lat1;
        $dist = sqrt($dx * $dx + $dy * $dy) ?: 1.0;
        $nx = -$dy / $dist;
        $ny = $dx / $dist;
        if ($ny < 0) {
            $nx = -$nx;
            $ny = -$ny;
        }
        $lift = min(2.4, $dist * 0.22);
        $cx = $mx + $nx * $lift;
        $cy = $my + $ny * $lift;

        $inv = 1.0 - $t;
        return [
            'lon' => $inv * $inv * $lon1 + 2 * $inv * $t * $cx + $t * $t * $lon2,
            'lat' => $inv * $inv * $lat1 + 2 * $inv * $t * $cy + $t * $t * $lat2,
        ];
    }

    private function computeBearing(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dLambda = deg2rad($lon2 - $lon1);
        $y = sin($dLambda) * cos($phi2);
        $x = cos($phi1) * sin($phi2) - sin($phi1) * cos($phi2) * cos($dLambda);
        $brng = rad2deg(atan2($y, $x));
        return (int) fmod($brng + 360.0, 360.0);
    }
}
