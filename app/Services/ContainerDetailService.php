<?php

namespace App\Services;

use App\Models\Container;
use App\Models\ContainerLog;
use App\Models\ContainerTracking;
use Carbon\Carbon;

class ContainerDetailService
{
    public static function buildPayload(mixed $idOrNumber, bool $includeSuperActions = false): ?array
    {
        $raw = is_scalar($idOrNumber) ? trim((string) $idOrNumber) : '';
        if ($raw === '') {
            return null;
        }

        $decoded = function_exists('decrypt_id') ? decrypt_id($idOrNumber) : $idOrNumber;
        $relations = [
            'customer',
            'detail.gradeRelation',
            'detail.category',
            'detail.ownership',
            'detail.sizeRelation',
            'containerOwnership',
        ];

        $dbContainer = null;
        if (is_numeric($decoded)) {
            $dbContainer = Container::with($relations)
                ->where('container_id', (int) $decoded)
                ->first();
        }

        if (!$dbContainer) {
            $dbContainer = Container::with($relations)
                ->where('container_number', $raw)
                ->orWhere('container_slug', $raw)
                ->first();
        }

        if (!$dbContainer && is_scalar($decoded) && (string) $decoded !== $raw) {
            $decodedStr = trim((string) $decoded);
            if ($decodedStr !== '') {
                $dbContainer = Container::with($relations)
                    ->where('container_number', $decodedStr)
                    ->orWhere('container_slug', $decodedStr)
                    ->first();
            }
        }

        if (!$dbContainer) {
            return null;
        }

        $cId = (int) $dbContainer->container_id;
        $cNumber = trim((string) ($dbContainer->container_number ?? ''));
        $detail = $dbContainer->detail;

        // Ambil tracking dari tabel container_trackings (menggunakan index container_id & container_number)
        $trackings = ContainerTracking::where(function ($q) use ($cId, $cNumber) {
                $q->where('container_id', $cId);
                if ($cNumber !== '') {
                    $q->orWhere('container_number', $cNumber);
                }
            })
            ->orderByDesc('is_current')
            ->orderByDesc('step_order')
            ->orderByDesc('tracked_at')
            ->orderByDesc('container_tracking_id')
            ->get();

        // Ambil log kontainer dari tabel container_logs (menggunakan index container_id & container_number)
        $containerLogs = ContainerLog::where(function ($q) use ($cId, $cNumber) {
                $q->where('container_id', $cId);
                if ($cNumber !== '') {
                    $q->orWhere('container_number', $cNumber);
                }
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('container_log_id')
            ->get();

        $currentTracking = $trackings->firstWhere('is_current', true) ?? $trackings->first();
        $latestLog = $containerLogs->first();

        // Format status CY & status kontainer
        $rawCond = strtolower(trim((string) ($dbContainer->condition ?? 'available')));
        $rawCy = strtolower(trim((string) ($dbContainer->cy ?? '')));

        $isDepotOut = (
            $rawCy === 'inactive' ||
            in_array($rawCond, ['out', 'depot out', 'tidak aktif', 'inactive'], true)
        );
        $cyStatus = $isDepotOut ? 'inactive' : 'active';

        if ($isDepotOut) {
            $statusFormatted = 'Depot Out';
        } else {
            $statusFormatted = match ($rawCond) {
                'stuffing' => 'Full / Loaded',
                'stripping' => 'Empty',
                'repair', 'under repair' => 'Under Repair',
                default => 'Available',
            };
        }

        // Size & Kode Tipe Kontainer
        $sizeModel = $detail?->sizeRelation ?? $dbContainer->sizeRelation ?? null;
        $typeCode = trim((string) ($sizeModel?->code ?? ''));
        $sizeName = trim((string) ($sizeModel?->name ?? ''));

        // Grade / Nilai
        $gradeRelation = $detail?->gradeRelation ?? null;
        $gradeName = trim((string) ($gradeRelation?->container_grade_name ?? ($gradeRelation?->name ?? '')));
        $gradeCode = trim((string) ($gradeRelation?->container_grade_code ?? ($gradeRelation?->code ?? '')));
        $gradeBadgeColor = trim((string) ($gradeRelation?->badge_color ?? 'amber'));
        $gradeCriteria = trim((string) ($gradeRelation?->criteria ?? ''));

        // Category & Ownership
        $categoryRelation = $detail?->category ?? null;
        $categoryName = trim((string) ($categoryRelation?->name ?? ''));
        $categoryColor = trim((string) ($categoryRelation?->color ?? 'blue'));

        $ownershipName = trim((string) (
            $detail?->ownership?->ownership_name
            ?? $dbContainer->containerOwnership?->ownership_name
            ?? $categoryName
        ));

        // Depot: prioritas container_detail.yard -> currentTracking.depot -> latestLog.depot -> '-'
        $depot = trim((string) ($detail?->yard ?? ''));
        if ($depot === '' && $currentTracking) {
            $depot = trim((string) ($currentTracking->depot ?? ''));
        }
        if ($depot === '' && $latestLog) {
            $depot = trim((string) ($latestLog->depot ?? ''));
        }

        // Customer
        $customerName = trim((string) (
            $dbContainer->customer?->name
            ?? $dbContainer->customer?->short_name
            ?? ''
        ));

        // Format tanggal tracking Indonesia WIB
        $hariIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $bulanIndo = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $formattedTrackingDate = '-';
        if ($currentTracking && $currentTracking->tracked_at) {
            $dt = Carbon::parse($currentTracking->tracked_at)->timezone('Asia/Jakarta');
            $dayName = $hariIndo[$dt->format('l')] ?? $dt->format('l');
            $monthName = $bulanIndo[$dt->format('m')] ?? $dt->format('F');
            $formattedTrackingDate = "{$dayName}, {$dt->format('d')} {$monthName} {$dt->format('Y H:i')}";
        }

        $item = [
            'id' => $cId,
            'container_number' => $cNumber !== '' ? $cNumber : '-',
            'type_code' => $typeCode !== '' ? $typeCode : '-',
            'size_name' => $sizeName !== '' ? $sizeName : '-',
            'grade_name' => $gradeName !== '' ? $gradeName : '-',
            'grade_code' => $gradeCode,
            'grade_badge_color' => $gradeBadgeColor !== '' ? $gradeBadgeColor : 'amber',
            'grade_criteria' => $gradeCriteria,
            'depot' => $depot !== '' ? $depot : '-',
            'ownership_name' => $ownershipName !== '' ? $ownershipName : '-',
            'category_name' => $categoryName !== '' ? $categoryName : '-',
            'category_color' => $categoryColor !== '' ? $categoryColor : 'blue',
            'status' => $statusFormatted,
            'tahun_manufaktur' => '-',
            'customer' => $customerName !== '' ? $customerName : '-',
            'cy' => $cyStatus,
            'condition' => trim((string) ($dbContainer->condition ?? '')) !== '' ? trim((string) $dbContainer->condition) : '-',
        ];

        if ($includeSuperActions) {
            $encryptedItemId = function_exists('encrypt_id') ? encrypt_id($cId) : $cId;
            $item['encrypted_id'] = $encryptedItemId;
            $item['edit_url'] = route('super.master_data.container.edit', $encryptedItemId);
            $item['log_store_url'] = route('super.master_data.container.logs.store', $encryptedItemId);
            $item['tracking_store_url'] = route('super.master_data.container.trackings.store', $encryptedItemId);
        }

        $serializedTrackings = $trackings->map(function ($tr) {
            $trackedDisplay = '-';
            if ($tr->tracked_at) {
                $trackedDisplay = Carbon::parse($tr->tracked_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i');
            }

            return [
                'id' => $tr->container_tracking_id ?? $tr->id ?? null,
                'status' => trim((string) ($tr->status ?? '')) !== '' ? (string) $tr->status : '-',
                'description' => (string) ($tr->description ?? ''),
                'depot' => (string) ($tr->depot ?? ''),
                'user' => (string) ($tr->user ?? ''),
                'voyage' => (string) ($tr->voyage ?? ''),
                'is_current' => (bool) ($tr->is_current ?? false),
                'tracked_at_display' => $trackedDisplay,
            ];
        })->values()->all();

        $serializedLogs = $containerLogs->map(function ($lg) {
            $tanggalDisplay = '-';
            if ($lg->tanggal) {
                $tanggalDisplay = Carbon::parse($lg->tanggal)->timezone('Asia/Jakarta')->format('d/m/Y H:i');
            } elseif ($lg->created_at) {
                $tanggalDisplay = Carbon::parse($lg->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i');
            }

            return [
                'id' => $lg->container_log_id ?? $lg->id ?? null,
                'tanggal' => $tanggalDisplay,
                'status' => trim((string) ($lg->status ?? '')) !== '' ? (string) $lg->status : '-',
                'user' => trim((string) ($lg->user ?? '')) !== '' ? (string) $lg->user : '-',
                'catatan' => trim((string) ($lg->catatan ?? ($lg->note ?? ''))) !== '' ? (string) ($lg->catatan ?? $lg->note) : '-',
                'depot' => trim((string) ($lg->depot ?? '')) !== '' ? (string) $lg->depot : '-',
                'vendor' => trim((string) ($lg->vendor ?? '')) !== '' ? (string) $lg->vendor : '-',
                'voyage' => trim((string) ($lg->voyage ?? '')) !== '' ? (string) $lg->voyage : '-',
                'no_release' => trim((string) ($lg->no_release ?? '')) !== '' ? (string) $lg->no_release : '-',
            ];
        })->values()->all();

        return [
            'item' => $item,
            'trackings' => $serializedTrackings,
            'currentTracking' => $currentTracking ? [
                'status' => trim((string) ($currentTracking->status ?? '')) !== '' ? (string) $currentTracking->status : $statusFormatted,
                'description' => trim((string) ($currentTracking->description ?? '')) !== '' ? (string) $currentTracking->description : '-',
            ] : null,
            'formattedTrackingDate' => $formattedTrackingDate,
            'containerLogs' => $serializedLogs,
            'totalContainerLogs' => count($serializedLogs),
        ];
    }
}
