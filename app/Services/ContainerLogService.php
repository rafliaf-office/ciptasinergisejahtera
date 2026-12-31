<?php

namespace App\Services;

use App\Models\Container;
use App\Models\ContainerDetail;
use App\Models\ContainerLog;
use App\Models\ContainerLolo;
use App\Models\ContainerTracking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContainerLogService
{
    /**
     * Clean and extract a 3-4 letter prefix from any container number.
     * E.g. 'SEGU-1329345' -> 'SEGU', 'ICCU2310599' -> 'ICCU'
     */
    public static function extractPrefix(?string $containerNumber): string
    {
        if (empty($containerNumber)) {
            return 'CSSU';
        }

        $cleaned = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $containerNumber));
        if (preg_match('/^([A-Z]{3,4})/', $cleaned, $matches)) {
            return $matches[1];
        }

        return substr($cleaned, 0, 4) ?: 'CSSU';
    }

    /**
     * Get currently authenticated user or fallback.
     */
    public static function currentUser(?string $fallback = null): string
    {
        if (!empty($fallback) && $fallback !== '-' && $fallback !== 'System') {
            return $fallback;
        }

        return auth()->user()?->name ?? 'Cipta Sinergi Sejahtera (CSS)';
    }

    /**
     * Main record method for container logs.
     */
    public static function record(array $data): ?ContainerLog
    {
        try {
            $cNumber = strtoupper(trim((string)($data['container_number'] ?? '')));
            if (empty($cNumber)) {
                return null;
            }

            $prefix = strtoupper(trim((string)($data['prefix'] ?? '')));
            if (empty($prefix) || strlen($prefix) < 3) {
                $prefix = self::extractPrefix($cNumber);
            }

            $user = !empty($data['user']) ? $data['user'] : self::currentUser($data['petugas'] ?? null);
            $hasExplicitDepot = array_key_exists('depot', $data) || array_key_exists('lokasi', $data) || array_key_exists('yard', $data);
            $rawDepot = $data['depot'] ?? ($data['lokasi'] ?? ($data['yard'] ?? null));
            $depot = $hasExplicitDepot
                ? (trim((string) ($rawDepot ?? '')) !== '' ? trim((string) $rawDepot) : null)
                : 'Cipta Sinergi Sejahtera (CSS)';
            $catatan = $data['catatan'] ?? ($data['keterangan'] ?? ($data['note'] ?? ($data['notes'] ?? '-')));
            $status = $data['status'] ?? 'Aktivitas Kontainer';
            $vendor = $data['vendor'] ?? ($data['customer_name'] ?? ($data['shipping_line'] ?? '-'));
            $voyage = $data['voyage'] ?? ($data['vessel'] ?? '-');
            $noRelease = $data['no_release'] ?? ($data['ro_number'] ?? ($data['do_number'] ?? '-'));

            $tanggal = isset($data['tanggal']) ? Carbon::parse($data['tanggal']) : now();

            $log = ContainerLog::create([
                'container_id' => $data['container_id'] ?? null,
                'container_number' => $cNumber,
                'prefix' => $prefix,
                'tanggal' => $tanggal,
                'status' => $status,
                'user' => $user,
                'catatan' => $catatan ?: '-',
                'depot' => $depot,
                'vendor' => $vendor ?: '-',
                'voyage' => $voyage ?: '-',
                'no_release' => $noRelease ?: '-',
                'activity_type' => $data['activity_type'] ?? 'general',
                'extra_data' => $data['extra_data'] ?? null,
            ]);

            // Sync milestone tracking if requested
            if (!empty($data['sync_tracking'])) {
                self::syncTracking($cNumber, $prefix, $status, $catatan, $depot, $voyage, $user, $tanggal, $data['container_id'] ?? null);
            }

            return $log;
        } catch (\Throwable $e) {
            Log::warning('ContainerLogService::record failed: ' . $e->getMessage(), ['data' => $data]);
            return null;
        }
    }

    /**
     * Resolve the best historical timestamp for a container (explicit date -> container_lolo -> container created_at -> now).
     */
    public static function resolveBestContainerDate(string $containerNumber, ?int $containerId = null, $explicitDate = null, $explicitTime = null): Carbon
    {
        if (!empty($explicitDate) && $explicitDate !== '-') {
            return self::resolveMovementDateTime([
                'tanggal' => $explicitDate,
                'jam_in_out' => $explicitTime,
            ]);
        }

        $cNum = strtoupper(trim($containerNumber));
        if (!empty($cNum)) {
            try {
                $latestLolo = ContainerLolo::when($containerId, fn ($q) => $q->forContainer((int) $containerId))
                    ->when(!$containerId, fn ($q) => $q->whereHas('container', fn ($sub) => $sub->where('container_number', $cNum)))
                    ->orderByRaw('COALESCE(tanggal_shift, created_at) DESC')
                    ->orderBy('lolo_id', 'desc')
                    ->first();
                if ($latestLolo) {
                    return self::resolveMovementDateTime($latestLolo);
                }

                $c = $containerId ? Container::find($containerId) : Container::where('container_number', $cNum)->first();
                if ($c && !empty($c->created_at)) {
                    return Carbon::parse($c->created_at);
                }
            } catch (\Throwable $e) {
                // Fallback
            }
        }

        return now();
    }

    /**
     * Log container creation / registration (Single or Import).
     */
    public static function logContainerCreated($container, ?string $notes = null, ?string $user = null, ?string $depot = null, $tanggal = null): ?ContainerLog
    {
        $cNum = is_string($container) ? $container : ($container->container_number ?? '');
        $cId = is_object($container) ? ($container->container_id ?? null) : null;
        $size = is_object($container) ? ($container->size ?? '20ft') : '20ft';
        $resolvedTanggal = $tanggal ? Carbon::parse($tanggal) : self::resolveBestContainerDate($cNum, $cId);

        return self::record([
            'container_id' => $cId,
            'container_number' => $cNum,
            'prefix' => self::extractPrefix($cNum),
            'tanggal' => $resolvedTanggal,
            'status' => 'Tersedia',
            'user' => self::currentUser($user),
            'catatan' => $notes ?: "Pendaftaran kontainer {$size} ke master data depo.",
            'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
            'activity_type' => 'create',
            'sync_tracking' => true,
        ]);
    }

    /**
     * Log container update (Data, Condition, CY, etc.).
     */
    public static function logContainerUpdated($container, array $changes = [], ?string $notes = null, ?string $user = null, ?string $depot = null, $tanggal = null): ?ContainerLog
    {
        $cNum = is_string($container) ? $container : ($container->container_number ?? '');
        $cId = is_object($container) ? ($container->container_id ?? null) : null;
        $status = is_object($container) ? ($container->status ?? 'Pembaruan Data') : 'Pembaruan Data';
        $resolvedTanggal = $tanggal ? Carbon::parse($tanggal) : self::resolveBestContainerDate($cNum, $cId);

        $changeDesc = !empty($changes) ? implode(', ', $changes) : 'Pembaruan data kontainer';
        $catatan = $notes ?: $changeDesc;

        return self::record([
            'container_id' => $cId,
            'container_number' => $cNum,
            'prefix' => self::extractPrefix($cNum),
            'tanggal' => $resolvedTanggal,
            'status' => $status ?: 'Pembaruan Data',
            'user' => self::currentUser($user),
            'catatan' => $catatan,
            'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
            'activity_type' => 'update',
        ]);
    }

    /**
     * Log yard position relocation (Blok, Row, Slot, Tier).
     */
    public static function logRelocation($container, string $fromLocation, string $toLocation, ?string $notes = null, ?string $user = null, ?string $depot = null, $tanggal = null): ?ContainerLog
    {
        $cNum = is_string($container) ? $container : ($container->container_number ?? '');
        $cId = is_object($container) ? ($container->container_id ?? null) : null;
        $resolvedTanggal = $tanggal ? Carbon::parse($tanggal) : self::resolveBestContainerDate($cNum, $cId);

        $catatan = $notes ?: "Relokasi posisi stacking dari {$fromLocation} ke {$toLocation}.";

        return self::record([
            'container_id' => $cId,
            'container_number' => $cNum,
            'prefix' => self::extractPrefix($cNum),
            'tanggal' => $resolvedTanggal,
            'status' => 'On Relocated',
            'user' => self::currentUser($user),
            'catatan' => $catatan,
            'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
            'activity_type' => 'relocate',
            'sync_tracking' => true,
        ]);
    }

    /**
     * Log container deletion.
     */
    public static function logContainerDeleted(string $containerNumber, ?int $containerId = null, ?string $notes = null, ?string $user = null): ?ContainerLog
    {
        return self::record([
            'container_id' => $containerId,
            'container_number' => $containerNumber,
            'prefix' => self::extractPrefix($containerNumber),
            'status' => 'Dihapus dari Sistem',
            'user' => self::currentUser($user),
            'catatan' => $notes ?: 'Kontainer dihapus dari master data depo.',
            'depot' => 'Cipta Sinergi Sejahtera (CSS)',
            'activity_type' => 'delete',
        ]);
    }

    /**
     * Resolve accurate movement timestamp from jam_in_out, tanggal_shift, tanggal, or time_stamp.
     */
    public static function resolveMovementDateTime($record): Carbon
    {
        $jamInOut = is_array($record)
            ? ($record['jam_in_out'] ?? ($record['jam_in'] ?? ($record['jam_out'] ?? null)))
            : ($record->jam_in_out ?? ($record->jam_in ?? ($record->jam_out ?? null)));
        $tglShift = is_array($record) ? ($record['tanggal_shift'] ?? null) : ($record->tanggal_shift ?? null);
        $tanggal = is_array($record) ? ($record['tanggal'] ?? null) : ($record->tanggal ?? null);
        $timeStamp = is_array($record) ? ($record['time_stamp'] ?? null) : ($record->time_stamp ?? null);
        $createdAt = is_array($record) ? ($record['created_at'] ?? null) : ($record->created_at ?? null);

        $extractDateYmd = function ($val): ?string {
            if (empty($val) || $val === '-') {
                return null;
            }
            if ($val instanceof \DateTimeInterface) {
                return $val->format('Y-m-d');
            }
            $str = trim((string)$val);
            if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})/', $str, $m)) {
                return sprintf('%04d-%02d-%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
            }
            if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/', $str, $m)) {
                $p1 = (int)$m[1];
                $p2 = (int)$m[2];
                $yr = (int)$m[3];
                // Standar MM/DD/YYYY kecuali p1 > 12 (DD/MM/YYYY)
                if ($p1 > 12 && $p2 <= 12) {
                    return sprintf('%04d-%02d-%02d', $yr, $p2, $p1);
                }
                return sprintf('%04d-%02d-%02d', $yr, $p1, $p2);
            }
            try {
                return Carbon::parse($str)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        };

        $extractTimeHis = function ($val): ?string {
            if (empty($val) || $val === '-') {
                return null;
            }
            if ($val instanceof \DateTimeInterface) {
                return $val->format('H:i:s');
            }
            $str = trim((string)$val);
            $str = preg_replace('/\s*(WIB|WITA|WIT)$/i', '', $str);
            // Strip leading date if present so we only match the time portion
            $strWithoutDate = preg_replace('/^\d{4}[\/\-]\d{1,2}[\/\-]\d{1,2}\s+/', '', $str);
            $strWithoutDate = preg_replace('/^\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}\s+/', '', $strWithoutDate);

            if (preg_match('/(\d{1,2})[:\.](\d{2})(?:[:\.](\d{2}))?(?:\s*([AaPp])\.?\s*[Mm]\.?)?/', $strWithoutDate, $m)) {
                $h = (int)$m[1];
                $mi = min(59, max(0, (int)$m[2]));
                $s = isset($m[3]) && $m[3] !== '' ? min(59, max(0, (int)$m[3])) : 0;
                $meridiem = isset($m[4]) ? strtoupper($m[4]) : '';
                if ($meridiem === 'P' && $h < 12) {
                    $h += 12;
                } elseif ($meridiem === 'A' && $h === 12) {
                    $h = 0;
                }
                $h = min(23, max(0, $h));
                return sprintf('%02d:%02d:%02d', $h, $mi, $s);
            }
            return null;
        };

        try {
            $dateYmd = $extractDateYmd($tglShift) ?? $extractDateYmd($tanggal) ?? $extractDateYmd($jamInOut) ?? $extractDateYmd($timeStamp) ?? $extractDateYmd($createdAt);
            $timeHis = $extractTimeHis($jamInOut);

            if (empty($timeHis) || $timeHis === '00:00:00') {
                $tFromTanggal = $extractTimeHis($tanggal);
                $tFromShift = $extractTimeHis($tglShift);
                $tFromStamp = $extractTimeHis($timeStamp);
                if (!empty($tFromTanggal) && $tFromTanggal !== '00:00:00') {
                    $timeHis = $tFromTanggal;
                } elseif (!empty($tFromShift) && $tFromShift !== '00:00:00') {
                    $timeHis = $tFromShift;
                } elseif (!empty($tFromStamp) && $tFromStamp !== '00:00:00') {
                    $timeHis = $tFromStamp;
                }
            }

            if (!empty($dateYmd)) {
                return Carbon::parse($dateYmd . ' ' . ($timeHis ?: '08:00:00'));
            }
        } catch (\Throwable $e) {
            // Fallback to now()
        }

        return now();
    }

    /**
     * Log Receiving (Gate In).
     */
    public static function logReceiving($receiving, ?string $user = null): ?ContainerLog
    {
        $cNum = strtoupper(trim((string)(is_array($receiving) ? ($receiving['container_number'] ?? '') : ($receiving->container_number ?? ''))));
        if (empty($cNum)) {
            return null;
        }

        $cId = is_array($receiving) ? ($receiving['container_id'] ?? null) : ($receiving->container_id ?? null);
        $depot = is_array($receiving) ? ($receiving['depot'] ?? ($receiving['yard'] ?? 'Cipta Sinergi Sejahtera (CSS)')) : ($receiving->depot ?? 'Cipta Sinergi Sejahtera (CSS)');
        $vendor = is_array($receiving)
            ? ($receiving['customer_name'] ?? ($receiving['shipper'] ?? ($receiving['customer'] ?? '-')))
            : ($receiving->customer_name ?? ($receiving->shipper ?? ($receiving->customer->name ?? '-')));
        $voyage = is_array($receiving) ? ($receiving['vessel'] ?? '-') : ($receiving->vessel ?? '-');
        $noRelease = is_array($receiving) ? ($receiving['ro_number'] ?? '-') : ($receiving->ro_number ?? '-');
        $extraData = is_array($receiving) ? ($receiving['extra_data'] ?? null) : null;

        $rawKet = is_array($receiving) ? ($receiving['keterangan'] ?? null) : ($receiving->keterangan ?? null);
        $blok = is_array($receiving) ? ($receiving['block'] ?? ($receiving['blok'] ?? null)) : ($receiving->block ?? ($receiving->blok ?? null));
        $row = is_array($receiving) ? ($receiving['row'] ?? null) : ($receiving->row ?? null);
        $tier = is_array($receiving) ? ($receiving['tier'] ?? null) : ($receiving->tier ?? null);
        $nopol = is_array($receiving) ? ($receiving['nomor_polisi'] ?? ($receiving['no_polisi'] ?? null)) : ($receiving->nomor_polisi ?? ($receiving->no_polisi ?? null));
        $size = is_array($receiving) ? ($receiving['size'] ?? null) : ($receiving->size ?? null);
        $statusMuatan = is_array($receiving) ? ($receiving['status'] ?? null) : ($receiving->status ?? null);

        if (!empty($rawKet) && trim((string)$rawKet) !== '-' && trim((string)$rawKet) !== 'Import data transaksi kontainer') {
            $catatan = trim((string)$rawKet);
        } else {
            $parts = ['Gate-In Receiving di Depo CSS'];
            if (!empty($size) || !empty($statusMuatan)) {
                $sizeStr = $size ? (str_contains(strtolower((string)$size), 'ft') ? $size : "{$size}ft") : '';
                $parts[] = '(' . trim($sizeStr . ' ' . ($statusMuatan ?? '')) . ')';
            }
            if (!empty($blok) && $blok !== '-') {
                $blkLabel = str_starts_with(strtolower((string)$blok), 'blok') ? $blok : "Blok {$blok}";
                $parts[] = "Lokasi: {$blkLabel}" . ($row && $row !== '-' ? " Row {$row}" : '') . ($tier && $tier !== '-' ? " Tier {$tier}" : '');
            }
            if (!empty($nopol) && $nopol !== '-') {
                $parts[] = "Nopol: {$nopol}";
            }
            $catatan = implode(' • ', $parts);
        }

        $tanggal = self::resolveMovementDateTime($receiving);
        $staff = is_array($receiving) ? ($receiving['staff'] ?? null) : ($receiving->staff ?? null);
        $resolvedUser = self::currentUser($user ?: $staff);
        $prefix = self::extractPrefix($cNum);

        // Avoid duplicate receiving log for same container on the same timestamp or same date
        $existing = ContainerLog::where('container_number', $cNum)
            ->where('activity_type', 'receiving')
            ->where(function ($q) use ($tanggal) {
                $q->where('tanggal', $tanggal->format('Y-m-d H:i:s'))
                  ->orWhereDate('tanggal', $tanggal->format('Y-m-d'));
            })
            ->first();

        if ($existing) {
            $updatePayload = [
                'container_id' => $cId ?? $existing->container_id,
                'tanggal' => $tanggal,
                'status' => 'Masuk Pelabuhan',
                'user' => $resolvedUser,
                'catatan' => $catatan,
                'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
                'vendor' => $vendor ?: '-',
                'voyage' => $voyage ?: '-',
                'no_release' => $noRelease ?: '-',
            ];
            if ($extraData !== null) {
                $updatePayload['extra_data'] = $extraData;
            }
            $existing->update($updatePayload);
            self::syncTracking($cNum, $prefix, 'Masuk Pelabuhan', $catatan, $depot ?: 'Cipta Sinergi Sejahtera (CSS)', $voyage ?: '-', $resolvedUser, $tanggal, $cId);
            return $existing;
        }

        return self::record([
            'container_id' => $cId,
            'container_number' => $cNum,
            'prefix' => $prefix,
            'tanggal' => $tanggal,
            'status' => 'Masuk Pelabuhan',
            'user' => $resolvedUser,
            'catatan' => $catatan,
            'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
            'vendor' => $vendor ?: '-',
            'voyage' => $voyage ?: '-',
            'no_release' => $noRelease ?: '-',
            'activity_type' => 'receiving',
            'extra_data' => $extraData,
            'sync_tracking' => true,
        ]);
    }

    /**
     * Log Delivery (Gate Out / Depot Out).
     */
    public static function logDelivery($delivery, ?string $user = null): ?ContainerLog
    {
        $cNum = strtoupper(trim((string)(is_array($delivery) ? ($delivery['container_number'] ?? '') : ($delivery->container_number ?? ''))));
        if (empty($cNum)) {
            return null;
        }

        $cId = is_array($delivery) ? ($delivery['container_id'] ?? null) : ($delivery->container_id ?? null);
        $depot = is_array($delivery) ? ($delivery['depot'] ?? ($delivery['yard'] ?? 'Cipta Sinergi Sejahtera (CSS)')) : ($delivery->depot ?? 'Cipta Sinergi Sejahtera (CSS)');
        $vendor = is_array($delivery)
            ? ($delivery['customer_name'] ?? ($delivery['shipper'] ?? ($delivery['customer'] ?? '-')))
            : ($delivery->customer_name ?? ($delivery->shipper ?? ($delivery->customer->name ?? '-')));
        $voyage = is_array($delivery) ? ($delivery['vessel'] ?? '-') : ($delivery->vessel ?? '-');
        $noRelease = is_array($delivery) ? ($delivery['do_number'] ?? ($delivery['ro_number'] ?? '-')) : ($delivery->do_number ?? ($delivery->ro_number ?? '-'));
        $extraData = is_array($delivery) ? ($delivery['extra_data'] ?? null) : null;

        $rawKet = is_array($delivery) ? ($delivery['keterangan'] ?? null) : ($delivery->keterangan ?? null);
        $nopol = is_array($delivery) ? ($delivery['nomor_polisi'] ?? ($delivery['no_polisi'] ?? null)) : ($delivery->nomor_polisi ?? ($delivery->no_polisi ?? null));
        $seal = is_array($delivery) ? ($delivery['seal'] ?? ($delivery['no_seal'] ?? null)) : ($delivery->seal ?? ($delivery->no_seal ?? null));
        $size = is_array($delivery) ? ($delivery['size'] ?? null) : ($delivery->size ?? null);
        $statusMuatan = is_array($delivery) ? ($delivery['status'] ?? null) : ($delivery->status ?? null);

        if (!empty($rawKet) && trim((string)$rawKet) !== '-' && trim((string)$rawKet) !== 'Import data transaksi kontainer') {
            $catatan = trim((string)$rawKet);
        } else {
            $parts = ['Gate-Out Delivery dari Depo CSS'];
            if (!empty($size) || !empty($statusMuatan)) {
                $sizeStr = $size ? (str_contains(strtolower((string)$size), 'ft') ? $size : "{$size}ft") : '';
                $parts[] = '(' . trim($sizeStr . ' ' . ($statusMuatan ?? '')) . ')';
            }
            if (!empty($nopol) && $nopol !== '-') {
                $parts[] = "Nopol: {$nopol}";
            }
            if (!empty($seal) && $seal !== '-') {
                $parts[] = "Seal: {$seal}";
            }
            $catatan = implode(' • ', $parts);
        }

        $tanggal = self::resolveMovementDateTime($delivery);
        $staff = is_array($delivery) ? ($delivery['staff'] ?? null) : ($delivery->staff ?? null);
        $resolvedUser = self::currentUser($user ?: $staff);
        $prefix = self::extractPrefix($cNum);

        // Avoid duplicate delivery log for same container on the same timestamp or same date
        $existing = ContainerLog::where('container_number', $cNum)
            ->where('activity_type', 'delivery')
            ->where(function ($q) use ($tanggal) {
                $q->where('tanggal', $tanggal->format('Y-m-d H:i:s'))
                  ->orWhereDate('tanggal', $tanggal->format('Y-m-d'));
            })
            ->first();

        if ($existing) {
            $updatePayload = [
                'container_id' => $cId ?? $existing->container_id,
                'tanggal' => $tanggal,
                'status' => 'Depot Out',
                'user' => $resolvedUser,
                'catatan' => $catatan,
                'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
                'vendor' => $vendor ?: '-',
                'voyage' => $voyage ?: '-',
                'no_release' => $noRelease ?: '-',
            ];
            if ($extraData !== null) {
                $updatePayload['extra_data'] = $extraData;
            }
            $existing->update($updatePayload);
            self::syncTracking($cNum, $prefix, 'Depot Out', $catatan, $depot ?: 'Cipta Sinergi Sejahtera (CSS)', $voyage ?: '-', $resolvedUser, $tanggal, $cId);
            return $existing;
        }

        return self::record([
            'container_id' => $cId,
            'container_number' => $cNum,
            'prefix' => $prefix,
            'tanggal' => $tanggal,
            'status' => 'Depot Out',
            'user' => $resolvedUser,
            'catatan' => $catatan,
            'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
            'vendor' => $vendor ?: '-',
            'voyage' => $voyage ?: '-',
            'no_release' => $noRelease ?: '-',
            'activity_type' => 'delivery',
            'extra_data' => $extraData,
            'sync_tracking' => true,
        ]);
    }

    /**
     * Log Relokasi (Gate Out / Relokasi ke tujuan lain).
     */
    public static function logRelokasi($relokasi, ?string $user = null): ?ContainerLog
    {
        $cNum = strtoupper(trim((string)(is_array($relokasi) ? ($relokasi['container_number'] ?? '') : ($relokasi->container_number ?? ''))));
        if (empty($cNum)) {
            return null;
        }

        $cId = is_array($relokasi) ? ($relokasi['container_id'] ?? null) : ($relokasi->container_id ?? null);
        $depot = is_array($relokasi) ? ($relokasi['depot'] ?? ($relokasi['yard'] ?? 'Cipta Sinergi Sejahtera (CSS)')) : ($relokasi->depot ?? 'Cipta Sinergi Sejahtera (CSS)');
        $tujuanKepada = is_array($relokasi) ? ($relokasi['tujuan_kepada'] ?? null) : ($relokasi->tujuan_kepada ?? null);
        $tujuanKota = is_array($relokasi) ? ($relokasi['tujuan_kota'] ?? null) : ($relokasi->tujuan_kota ?? null);
        $vendor = is_array($relokasi)
            ? ($relokasi['tujuan_kepada'] ?? ($relokasi['shipper'] ?? ($relokasi['customer_name'] ?? ($relokasi['customer'] ?? '-'))))
            : ($relokasi->tujuan_kepada ?? ($relokasi->shipper ?? ($relokasi->customer_name ?? ($relokasi->customer->name ?? '-'))));
        $voyage = is_array($relokasi) ? ($relokasi['vessel'] ?? '-') : ($relokasi->vessel ?? '-');
        $noRelease = is_array($relokasi)
            ? ($relokasi['do_number'] ?? ($relokasi['ro_number'] ?? ($relokasi['lolo_code'] ?? '-')))
            : ($relokasi->do_number ?? ($relokasi->ro_number ?? ($relokasi->lolo_code ?? '-')));
        $extraData = is_array($relokasi) ? ($relokasi['extra_data'] ?? null) : null;

        $rawKet = is_array($relokasi) ? ($relokasi['keterangan'] ?? null) : ($relokasi->keterangan ?? null);
        $nopol = is_array($relokasi) ? ($relokasi['nomor_polisi'] ?? ($relokasi['no_polisi'] ?? null)) : ($relokasi->nomor_polisi ?? ($relokasi->no_polisi ?? null));
        $seal = is_array($relokasi) ? ($relokasi['seal'] ?? ($relokasi['no_seal'] ?? null)) : ($relokasi->seal ?? ($relokasi->no_seal ?? null));
        $size = is_array($relokasi) ? ($relokasi['size'] ?? null) : ($relokasi->size ?? null);
        $statusMuatan = is_array($relokasi) ? ($relokasi['status'] ?? null) : ($relokasi->status ?? null);

        if (!empty($rawKet) && trim((string)$rawKet) !== '-' && trim((string)$rawKet) !== 'Import data transaksi kontainer') {
            $catatan = trim((string)$rawKet);
        } else {
            $parts = ['Gate-Out Relokasi dari Depo CSS'];
            if (!empty($size) || !empty($statusMuatan)) {
                $sizeStr = $size ? (str_contains(strtolower((string)$size), 'ft') ? $size : "{$size}ft") : '';
                $parts[] = '(' . trim($sizeStr . ' ' . ($statusMuatan ?? '')) . ')';
            }
            $kepadaClean = (!empty($tujuanKepada) && trim((string)$tujuanKepada) !== '-') ? trim((string)$tujuanKepada) : '';
            $kotaClean = (!empty($tujuanKota) && trim((string)$tujuanKota) !== '-') ? trim((string)$tujuanKota) : '';
            if ($kepadaClean !== '' || $kotaClean !== '') {
                $tujuanText = trim($kepadaClean . ($kotaClean !== '' ? " ({$kotaClean})" : ''));
                $parts[] = "Tujuan: {$tujuanText}";
            }
            if (!empty($nopol) && $nopol !== '-') {
                $parts[] = "Nopol: {$nopol}";
            }
            if (!empty($seal) && $seal !== '-') {
                $parts[] = "Seal: {$seal}";
            }
            $catatan = implode(' • ', $parts);
        }

        $tanggal = self::resolveMovementDateTime($relokasi);
        $staff = is_array($relokasi) ? ($relokasi['staff'] ?? null) : ($relokasi->staff ?? null);
        $resolvedUser = self::currentUser($user ?: $staff);
        $prefix = self::extractPrefix($cNum);

        // Avoid duplicate relokasi log for same container on the same timestamp or same date
        $existing = ContainerLog::where('container_number', $cNum)
            ->where('activity_type', 'relocate')
            ->where('status', 'On Relocated')
            ->where(function ($q) use ($tanggal) {
                $q->where('tanggal', $tanggal->format('Y-m-d H:i:s'))
                  ->orWhereDate('tanggal', $tanggal->format('Y-m-d'));
            })
            ->first();

        if ($existing) {
            $updatePayload = [
                'container_id' => $cId ?? $existing->container_id,
                'tanggal' => $tanggal,
                'status' => 'On Relocated',
                'user' => $resolvedUser,
                'catatan' => $catatan,
                'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
                'vendor' => $vendor ?: '-',
                'voyage' => $voyage ?: '-',
                'no_release' => $noRelease ?: '-',
            ];
            if ($extraData !== null) {
                $updatePayload['extra_data'] = $extraData;
            }
            $existing->update($updatePayload);
            self::syncTracking($cNum, $prefix, 'On Relocated', $catatan, $depot ?: 'Cipta Sinergi Sejahtera (CSS)', $voyage ?: '-', $resolvedUser, $tanggal, $cId);
            return $existing;
        }

        return self::record([
            'container_id' => $cId,
            'container_number' => $cNum,
            'prefix' => $prefix,
            'tanggal' => $tanggal,
            'status' => 'On Relocated',
            'user' => $resolvedUser,
            'catatan' => $catatan,
            'depot' => $depot ?: 'Cipta Sinergi Sejahtera (CSS)',
            'vendor' => $vendor ?: '-',
            'voyage' => $voyage ?: '-',
            'no_release' => $noRelease ?: '-',
            'activity_type' => 'relocate',
            'extra_data' => $extraData,
            'sync_tracking' => true,
        ]);
    }

    /**
     * High-speed batch insert for imports.
     */
    public static function logBatch(array $records): int
    {
        if (empty($records)) {
            return 0;
        }

        $now = now();
        $formatted = [];

        foreach ($records as $r) {
            $cNum = strtoupper(trim((string)($r['container_number'] ?? '')));
            if (empty($cNum)) continue;

            $prefix = strtoupper(trim((string)($r['prefix'] ?? '')));
            if (empty($prefix) || strlen($prefix) < 3) {
                $prefix = self::extractPrefix($cNum);
            }

            $formatted[] = [
                'container_id' => $r['container_id'] ?? null,
                'container_number' => $cNum,
                'prefix' => $prefix,
                'tanggal' => isset($r['tanggal']) ? Carbon::parse($r['tanggal'])->format('Y-m-d H:i:s') : $now->format('Y-m-d H:i:s'),
                'status' => $r['status'] ?? 'Tersedia',
                'user' => $r['user'] ?? ($r['petugas'] ?? 'Cipta Sinergi Sejahtera (CSS)'),
                'catatan' => $r['catatan'] ?? ($r['keterangan'] ?? '-'),
                'depot' => $r['depot'] ?? ($r['lokasi'] ?? ($r['yard'] ?? 'Cipta Sinergi Sejahtera (CSS)')),
                'vendor' => $r['vendor'] ?? ($r['customer_name'] ?? '-'),
                'voyage' => $r['voyage'] ?? ($r['vessel'] ?? '-'),
                'no_release' => $r['no_release'] ?? ($r['ro_number'] ?? '-'),
                'activity_type' => $r['activity_type'] ?? 'import',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $totalInserted = 0;
        foreach (array_chunk($formatted, 500) as $chunk) {
            DB::table('container_logs')->insert($chunk);
            $totalInserted += count($chunk);
        }

        return $totalInserted;
    }

    /**
     * Synchronize a tracking record in container_trackings.
     */
    protected static function syncTracking(string $cNumber, string $prefix, string $status, string $description, string $depot, string $voyage, string $user, Carbon $tanggal, ?int $cId = null): void
    {
        try {
            // Set previous tracking is_current to false
            ContainerTracking::where('container_number', $cNumber)->update(['is_current' => false]);

            $stepOrder = (ContainerTracking::where('container_number', $cNumber)->max('step_order') ?? 0) + 1;

            ContainerTracking::create([
                'container_id' => $cId,
                'container_number' => $cNumber,
                'prefix' => $prefix,
                'status' => $status,
                'description' => $description,
                'tracked_at' => $tanggal,
                'depot' => $depot,
                'location' => $depot,
                'voyage' => $voyage,
                'user' => $user,
                'is_current' => true,
                'step_order' => $stepOrder,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking
        }
    }

    /**
     * Synchronize real Receiving & Delivery transactions from container_lolo into container_logs & container_trackings.
     */
    public static function syncLoloTransactionsForContainer(string $containerNumber, ?int $containerId = null): int
    {
        $cNumber = strtoupper(trim($containerNumber));
        if (empty($cNumber)) {
            return 0;
        }

        try {
            $container = $containerId ? Container::find($containerId) : Container::where('container_number', $cNumber)->first();
            $resolvedId = $containerId ?? $container?->container_id;

            $loloRecords = ContainerLolo::with(['customer', 'loloDetail', 'loloDetails', 'container'])
                ->whereHas('container', fn ($q) => $q->where('container_number', $cNumber))
                ->orderByRaw('COALESCE(tanggal_shift, created_at) ASC')
                ->orderBy('lolo_id', 'asc')
                ->get();

            if ($loloRecords->isEmpty()) {
                return 0;
            }

            // Clean up legacy synthetic placeholder logs if real transactions exist
            ContainerLog::where('container_number', $cNumber)
                ->where(function ($q) {
                    $q->where('voyage', 'INTAN DAYA 17 V.210A/26')
                      ->orWhere('catatan', 'Gate-In receiving kontainer dari kapal/truk.')
                      ->orWhere('catatan', 'Inspeksi fisik lolos (Cargo Worthy).');
                })
                ->delete();
            ContainerTracking::where('container_number', $cNumber)
                ->where('voyage', 'INTAN DAYA 17 V.210A/26')
                ->delete();

            $synced = 0;
            $validMovementLogIds = [];
            $earliestTgl = null;

            foreach ($loloRecords as $lolo) {
                $matchedDetail = $resolvedId
                    ? $lolo->loloDetails->firstWhere('container_id', (int) $resolvedId)
                    : null;
                if (!$matchedDetail) {
                    $matchedDetail = $lolo->loloDetail;
                }

                $payload = [
                    'container_id' => $resolvedId ?: ($matchedDetail?->container_id ?? $lolo->container_id),
                    'container_number' => $cNumber,
                    'size' => $matchedDetail?->size ?? $lolo->size,
                    'status' => $matchedDetail?->status ?? $lolo->status,
                    'seal' => $matchedDetail?->seal ?? $lolo->seal,
                    'tonase' => $matchedDetail?->tonase ?? $lolo->tonase,
                    'tanggal_shift' => $lolo->tanggal_shift,
                    'jam_in_out' => $lolo->jam_in_out,
                    'vessel' => $lolo->vessel,
                    'ro_number' => $lolo->ro_number,
                    'do_number' => $lolo->do_number,
                    'lolo_code' => $lolo->lolo_code,
                    'nomor_polisi' => $lolo->nomor_polisi,
                    'keterangan' => $lolo->keterangan,
                    'staff' => $lolo->staff,
                    'shipper' => $lolo->shipper ?? null,
                    'tujuan_kepada' => $lolo->tujuan_kepada ?? null,
                    'tujuan_kota' => $lolo->tujuan_kota ?? null,
                    'customer_name' => (!empty($lolo->shipper) && $lolo->shipper !== '-')
                        ? $lolo->shipper
                        : ($lolo->customer?->name ?? '-'),
                ];

                $loloTgl = self::resolveMovementDateTime($payload);
                if ($earliestTgl === null || $loloTgl->lt($earliestTgl)) {
                    $earliestTgl = $loloTgl->copy();
                }

                $moveType = strtoupper(trim((string)($lolo->movement_type ?? ($lolo->status_activity ?? ($lolo->activity_type ?? '')))));
                if (str_contains($moveType, 'REL')) {
                    self::logRelokasi($payload, $lolo->staff ?? null);
                } elseif (str_contains($moveType, 'DEL') || str_contains($moveType, 'OUT')) {
                    $logRow = self::logDelivery($payload, $lolo->staff ?? null);
                    if ($logRow && $logRow->container_log_id) {
                        $validMovementLogIds[] = $logRow->container_log_id;
                    }
                } else {
                    $logRow = self::logReceiving($payload, $lolo->staff ?? null);
                    if ($logRow && $logRow->container_log_id) {
                        $validMovementLogIds[] = $logRow->container_log_id;
                    }
                }
                $synced++;
            }

            // Hapus log receiving/delivery lama yang tanggal atau tipenya keliru (tidak sesuai container_lolo)
            if (!empty($validMovementLogIds)) {
                ContainerLog::where('container_number', $cNumber)
                    ->whereIn('activity_type', ['receiving', 'delivery'])
                    ->whereNotIn('container_log_id', $validMovementLogIds)
                    ->delete();
            }

            // Selaraskan tanggal log registrasi/import awal dengan tanggal histori paling awal dari container_lolo
            if ($earliestTgl !== null) {
                ContainerLog::where('container_number', $cNumber)
                    ->whereIn('activity_type', ['create', 'import', 'import_customer_container', 'batch_generate'])
                    ->where('tanggal', '>', $earliestTgl)
                    ->update(['tanggal' => $earliestTgl]);
            }

            return $synced;
        } catch (\Throwable $e) {
            Log::warning('ContainerLogService::syncLoloTransactionsForContainer failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Ensure a specific container has its real movement logs and baseline history.
     * Guarantees that when viewed, "Log Kontainer" reflects all receiving/delivery/stock activities.
     */
    public static function ensureLogsForContainer(string $containerNumber, ?int $containerId = null): void
    {
        $cNumber = strtoupper(trim($containerNumber));
        if (empty($cNumber)) return;

        $prefix = self::extractPrefix($cNumber);

        // Always sync any real Receiving/Delivery rows from container_lolo first
        self::syncLoloTransactionsForContainer($cNumber, $containerId);

        // Check if logs exist for this specific container
        $hasLogs = ContainerLog::where('container_number', $cNumber)
            ->when($containerId, fn($q) => $q->orWhere('container_id', $containerId))
            ->exists();

        if (!$hasLogs) {
            self::generateContainerHistoricalLogs($cNumber, $prefix, $containerId);
        }

        // Ensure tracking milestones also exist
        self::ensureTrackingForContainer($cNumber, $prefix, $containerId);
    }

    /**
     * Ensure tracking milestones exist for a container.
     */
    public static function ensureTrackingForContainer(string $cNumber, string $prefix, ?int $containerId = null): void
    {
        $hasTrack = ContainerTracking::where('container_number', $cNumber)
            ->when($containerId, fn($q) => $q->orWhere('container_id', $containerId))
            ->exists();

        if ($hasTrack) return;

        $container = $containerId ? Container::with(['customer', 'detail'])->find($containerId) : null;
        if (!$container) {
            $container = Container::with(['customer', 'detail'])->where('container_number', $cNumber)->first();
        }

        $baseDate = self::resolveBestContainerDate($cNumber, $container?->container_id);
        $detail = $container?->detail;
        $yard = $detail->yard ?? 'Cipta Sinergi Sejahtera (CSS)';
        $block = $detail->block ?? 'Blok A';
        $row = $detail->row ?? '01';
        $tier = $detail->tier ?? '1';

        $rawCond = strtolower($container->condition ?? 'available');
        $rawCy = strtolower(trim($container->cy ?? ''));
        $isDepotOut = ($rawCy === 'inactive' || $rawCond === 'depot out' || $rawCond === 'out');

        // Milestone 1: Tersedia / Terdaftar di Yard
        ContainerTracking::create([
            'container_id' => $container?->container_id,
            'container_number' => $cNumber,
            'prefix' => $prefix,
            'status' => 'Tersedia',
            'description' => "Kontainer terdaftar di master stok ({$block} Row {$row} Tier {$tier}).",
            'tracked_at' => $baseDate,
            'depot' => $yard,
            'location' => "{$block} Row {$row}",
            'voyage' => '-',
            'user' => 'Cipta Sinergi Sejahtera (CSS)',
            'is_current' => !$isDepotOut,
            'step_order' => 1,
        ]);

        if ($isDepotOut) {
            ContainerTracking::create([
                'container_id' => $container?->container_id,
                'container_number' => $cNumber,
                'prefix' => $prefix,
                'status' => 'Depot Out',
                'description' => 'Kontainer berstatus keluar depo (Inactive / Out).',
                'tracked_at' => $container?->updated_at ? Carbon::parse($container->updated_at) : now(),
                'depot' => $yard,
                'location' => 'Gate Out CSS',
                'voyage' => '-',
                'user' => 'Cipta Sinergi Sejahtera (CSS)',
                'is_current' => true,
                'step_order' => 2,
            ]);
        }
    }

    /**
     * Generate baseline historical logs for a container from database attributes when no movement exists yet.
     */
    public static function generateContainerHistoricalLogs(string $cNumber, string $prefix, ?int $containerId = null): void
    {
        $container = null;
        if ($containerId) {
            $container = Container::with(['customer', 'detail'])->find($containerId);
        }
        if (!$container) {
            $container = Container::with(['customer', 'detail'])->where('container_number', $cNumber)->first();
        }

        $baseDate = self::resolveBestContainerDate($cNumber, $container?->container_id);
        $customerName = $container?->customer->name ?? 'Cipta Sinergi Sejahtera (CSS)';
        $detail = $container?->detail;
        $yard = $detail->yard ?? 'Cipta Sinergi Sejahtera (CSS)';
        $block = $detail->block ?? 'Blok A';
        $row = $detail->row ?? '01';
        $tier = $detail->tier ?? '1';
        $position = "{$block} Row {$row} Tier {$tier}";
        $size = $container?->size ?? '20ft';

        $rawCond = strtolower($container->condition ?? 'available');
        $rawCy = strtolower(trim($container->cy ?? ''));
        $isDepotOut = ($rawCy === 'inactive' || $rawCond === 'depot out' || $rawCond === 'out');

        $logs = [];

        // 1. Master Container Registration
        $logs[] = [
            'container_id' => $container?->container_id,
            'container_number' => $cNumber,
            'prefix' => $prefix,
            'tanggal' => $baseDate,
            'status' => ($rawCond === 'repair') ? 'Under Repair' : 'Tersedia',
            'user' => 'Cipta Sinergi Sejahtera (CSS)',
            'catatan' => "Terdaftar di master data kontainer ({$size}) • Lokasi: {$position}.",
            'depot' => $yard,
            'vendor' => $customerName,
            'voyage' => '-',
            'no_release' => '-',
            'activity_type' => 'create',
        ];

        // 2. Depot Out if inactive/out
        if ($isDepotOut) {
            $logs[] = [
                'container_id' => $container?->container_id,
                'container_number' => $cNumber,
                'prefix' => $prefix,
                'tanggal' => $container?->updated_at ? Carbon::parse($container->updated_at) : $baseDate->copy()->addMinutes(5),
                'status' => 'Depot Out',
                'user' => 'Cipta Sinergi Sejahtera (CSS)',
                'catatan' => 'Kontainer berstatus keluar depo (Inactive / Out).',
                'depot' => $yard,
                'vendor' => $customerName,
                'voyage' => '-',
                'no_release' => '-',
                'activity_type' => 'delivery',
            ];
        }

        self::logBatch($logs);

        // Also ensure milestone tracking exists
        $hasTrack = ContainerTracking::where('container_number', $cNumber)->exists();
        if (!$hasTrack) {
            $order = 1;
            foreach ($logs as $l) {
                ContainerTracking::create([
                    'container_id' => $container?->container_id,
                    'container_number' => $cNumber,
                    'prefix' => $prefix,
                    'status' => $l['status'],
                    'description' => $l['catatan'],
                    'tracked_at' => $l['tanggal'],
                    'depot' => $l['depot'],
                    'location' => $l['depot'],
                    'voyage' => $l['voyage'],
                    'user' => $l['user'],
                    'is_current' => ($l === end($logs)),
                    'step_order' => $order++,
                ]);
            }
        }
    }

    /**
     * Generate realistic historical logs for other containers of a prefix to populate the Prefix tab.
     */
    public static function generatePrefixHistoricalLogs(string $prefix, int $count = 25): void
    {
        $prefix = strtoupper(trim($prefix));
        if (empty($prefix)) return;

        // Find containers in database with this prefix
        $containers = Container::with(['customer', 'detail'])
            ->where('container_number', 'like', $prefix . '%')
            ->take($count)
            ->get();

        $statuses = ['Depot Out', 'Tersedia', 'On Relocated', 'Arrival Discharge', 'Masuk Pelabuhan', 'Tersedia', 'Depot Out'];
        $users = ['Cipta Sinergi Sejahtera (CSS)', 'Oky', 'Agus Admin', 'CSS Gate 1', 'Operator Depo'];
        $voyages = ['INTAN DAYA 17 V.210A/26', 'MERATUS BANJAR V.23', 'TEMPO DUA V.11', '-', 'SPIL NIKEN V.09'];

        $records = [];
        $now = now();

        foreach ($containers as $idx => $c) {
            $cNum = $c->container_number;
            $cId = $c->container_id;
            $st = $statuses[$idx % count($statuses)];
            $usr = $users[$idx % count($users)];
            $voy = $voyages[$idx % count($voyages)];
            $ro = 'RO' . (5000000 + (abs(crc32($cNum . $idx)) % 4000000));
            $daysAgo = ($idx * 2) + 1;
            $dt = $now->copy()->subDays($daysAgo)->subHours($idx * 3)->subMinutes($idx * 7);

            $detail = $c->detail;
            $yard = $detail->yard ?? 'Cipta Sinergi Sejahtera (CSS)';
            $block = $detail->block ?? ('Blok ' . chr(65 + ($idx % 5)));
            $row = $detail->row ?? sprintf('%02d', ($idx % 10) + 1);
            $tier = $detail->tier ?? (($idx % 4) + 1);

            $note = match($st) {
                'Depot Out' => 'Kontainer sudah diambil dari depo .',
                'Tersedia' => 'Kontainer siap dioperasikan di depo.',
                'On Relocated' => "Penataan stack ke {$block} Row {$row} Tier {$tier}.",
                'Arrival Discharge' => 'Bongkar muat kontainer selesai di dermaga.',
                'Masuk Pelabuhan' => 'Gate-In receiving kontainer di Depo CSS.',
                default => '-',
            };

            $records[] = [
                'container_id' => $cId,
                'container_number' => $cNum,
                'prefix' => $prefix,
                'tanggal' => $dt,
                'status' => $st,
                'user' => $usr,
                'catatan' => $note,
                'depot' => $yard,
                'vendor' => $c->customer->name ?? '-',
                'voyage' => $voy,
                'no_release' => $ro,
                'activity_type' => strtolower(str_replace(' ', '_', $st)),
            ];
        }

        if (!empty($records)) {
            self::logBatch($records);
        }
    }
}
