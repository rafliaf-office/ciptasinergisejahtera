<?php

namespace App\Services;

use App\Models\Container;
use App\Models\ContainerLolo;
use App\Models\ContainerMlo;
use App\Models\ContainerSize;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ContainerStockImportService
{
    public const STAGING_PREFIX = 'stock_import_';
    public const STAGING_TTL_SECONDS = 21600; // 6 jam

    public const HEADERS = [
        'Container Number',
        'Customer',
        'MLO',
        'Hari IN',
        'Jam IN',
        'Size',
        'Status',
        'Tonase',
        'Vessel',
        'Duration Stay (Days)',
    ];

    private static function stagingDir(): string
    {
        $dir = storage_path('app/import_staging');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }

    private static function sanitizeToken(string $token): string
    {
        return preg_replace('/[^a-zA-Z0-9_-]/', '', trim($token)) ?: '';
    }

    private static function stagingPath(string $token): string
    {
        return self::stagingDir() . DIRECTORY_SEPARATOR . self::STAGING_PREFIX . self::sanitizeToken($token) . '.json';
    }

    private static function cleanupExpiredStaging(): void
    {
        $pattern = self::stagingDir() . DIRECTORY_SEPARATOR . self::STAGING_PREFIX . '*.json';
        foreach (glob($pattern) ?: [] as $oldFile) {
            if (is_file($oldFile) && (time() - filemtime($oldFile)) > self::STAGING_TTL_SECONDS) {
                @unlink($oldFile);
            }
        }
    }

    private static function normalizeHeader(string $value): string
    {
        $clean = strtolower(trim(preg_replace('/\s+/', ' ', $value)));
        return trim(str_replace(['.', '_', '-', '(', ')'], ' ', $clean));
    }

    private static function normalizeLookupKey(string $value): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $value)));
    }

    private static function normalizeCompactKey(string $value): string
    {
        return strtolower(preg_replace('/[^a-z0-9]/i', '', trim($value)));
    }

    private static function normalizeContainerNumber(string $value): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', trim($value)));
    }

    private static function resolveShiftFromTime(?string $timeStr): string
    {
        if (!$timeStr || !str_contains($timeStr, ':')) {
            return 'I (08.00 - 16.00)';
        }
        $hour = (int) explode(':', $timeStr)[0];
        if ($hour >= 8 && $hour < 16) {
            return 'I (08.00 - 16.00)';
        }
        if ($hour >= 16 && $hour < 24) {
            return 'II (16.00 - 24.00)';
        }
        return 'III (00.00 - 08.00)';
    }

    private static function parseDateValue($raw): array
    {
        if ($raw === null || trim((string) $raw) === '' || trim((string) $raw) === '-') {
            return ['valid' => true, 'date' => null, 'display' => '-'];
        }

        if (is_numeric($raw)) {
            $num = (float) $raw;
            if ($num > 20000 && $num < 80000) {
                try {
                    $dt = ExcelDate::excelToDateTimeObject($num);
                    return [
                        'valid' => true,
                        'date' => $dt->format('Y-m-d'),
                        'display' => $dt->format('d/m/Y'),
                    ];
                } catch (\Throwable $e) {
                }
            }
        }

        $str = trim((string) $raw);
        $formats = [
            'Y-m-d',
            'Y/m/d',
            'd/m/Y',
            'd-m-Y',
            'd.m.Y',
            'd/m/y',
            'd-m-y',
            'd M Y',
            'd F Y',
            'M d, Y',
            'Y-m-d H:i:s',
            'd/m/Y H:i:s',
            'd-m-Y H:i:s',
            'd/m/Y H:i',
            'd-m-Y H:i',
        ];

        foreach ($formats as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $str);
                if ($dt !== false) {
                    return [
                        'valid' => true,
                        'date' => $dt->format('Y-m-d'),
                        'display' => $dt->format('d/m/Y'),
                    ];
                }
            } catch (\Throwable $e) {
            }
        }

        $ts = strtotime(str_replace('/', '-', $str));
        if ($ts !== false && $ts > 0) {
            $dt = Carbon::createFromTimestamp($ts);
            return [
                'valid' => true,
                'date' => $dt->format('Y-m-d'),
                'display' => $dt->format('d/m/Y'),
            ];
        }

        return ['valid' => false, 'date' => null, 'display' => $str];
    }

    private static function parseTimeValue($raw): array
    {
        if ($raw === null || trim((string) $raw) === '' || trim((string) $raw) === '-') {
            return ['valid' => true, 'time' => null, 'display' => '-'];
        }

        if (is_numeric($raw)) {
            $num = (float) $raw;
            if ($num >= 0 && $num < 1) {
                $totalSeconds = (int) round($num * 86400);
                $h = intdiv($totalSeconds, 3600) % 24;
                $m = intdiv($totalSeconds % 3600, 60);
                $s = $totalSeconds % 60;
                $time = sprintf('%02d:%02d:%02d', $h, $m, $s);
                return ['valid' => true, 'time' => $time, 'display' => sprintf('%02d:%02d', $h, $m)];
            }
        }

        $str = trim((string) $raw);
        if (preg_match('/^(\d{1,2})[:.](\d{2})(?:[:.](\d{2}))?/', $str, $m)) {
            $h = (int) $m[1];
            $min = (int) $m[2];
            $sec = isset($m[3]) ? (int) $m[3] : 0;
            if ($h >= 0 && $h <= 23 && $min >= 0 && $min <= 59 && $sec >= 0 && $sec <= 59) {
                $time = sprintf('%02d:%02d:%02d', $h, $min, $sec);
                return ['valid' => true, 'time' => $time, 'display' => sprintf('%02d:%02d', $h, $min)];
            }
        }

        return ['valid' => false, 'time' => null, 'display' => $str];
    }

    private static function parseStatusValue(string $raw): array
    {
        $clean = strtolower(trim($raw));
        if ($clean === '' || $clean === '-') {
            return ['valid' => true, 'status' => 'Empty'];
        }
        $compact = preg_replace('/[^a-z]/', '', $clean);
        if (in_array($compact, ['empty', 'mt', 'mty', 'kosong', 'available', 'avail'], true)) {
            return ['valid' => true, 'status' => 'Empty'];
        }
        if (in_array($compact, ['full', 'fl', 'fcl', 'stuffing', 'laden', 'load', 'loaded', 'muat'], true)) {
            return ['valid' => true, 'status' => 'Full'];
        }
        return ['valid' => false, 'status' => $raw];
    }

    private static function parseTonaseValue($raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        $clean = str_replace(',', '.', trim((string) $raw));
        $clean = preg_replace('/[^0-9.]/', '', $clean);
        if ($clean === '' || !is_numeric($clean)) {
            return null;
        }
        $val = (float) $clean;
        if ($val <= 0) {
            return null;
        }
        return number_format($val, 2, '.', '');
    }

    private static function buildCustomerLookupMap(): array
    {
        if (!Schema::hasTable('customer')) {
            return [];
        }
        $map = [];
        $rows = Customer::orderBy('customer_id', 'asc')->get(['customer_id', 'customer_code', 'short_name', 'name']);
        foreach ($rows as $c) {
            $entry = [
                'customer_id' => (int) $c->customer_id,
                'label' => trim((string) ($c->short_name ?: $c->name)),
            ];
            foreach ([(string) $c->customer_id, (string) ($c->customer_code ?? ''), (string) ($c->short_name ?? ''), (string) ($c->name ?? '')] as $cand) {
                $key = self::normalizeLookupKey($cand);
                if ($key !== '' && !isset($map[$key])) {
                    $map[$key] = $entry;
                }
                $ckey = self::normalizeCompactKey($cand);
                if ($ckey !== '' && !isset($map[$ckey])) {
                    $map[$ckey] = $entry;
                }
            }
        }
        return $map;
    }

    private static function buildMloLookupMap(): array
    {
        if (!Schema::hasTable('container_mlo')) {
            return [];
        }
        $map = [];
        $rows = ContainerMlo::orderBy('mlo_id', 'asc')->get();
        foreach ($rows as $mlo) {
            $entry = [
                'mlo_id' => (int) $mlo->mlo_id,
                'mlo_name' => (string) ($mlo->mlo_name ?? ''),
            ];
            foreach ([
                (string) $mlo->mlo_id,
                (string) ($mlo->mlo_name ?? ''),
                (string) ($mlo->mlo_second_name ?? ''),
                (string) ($mlo->mlo_full_name ?? ''),
                (string) ($mlo->mlo_slug ?? ''),
            ] as $cand) {
                $key = self::normalizeLookupKey($cand);
                if ($key !== '' && !isset($map[$key])) {
                    $map[$key] = $entry;
                }
                $ckey = self::normalizeCompactKey($cand);
                if ($ckey !== '' && !isset($map[$ckey])) {
                    $map[$ckey] = $entry;
                }
            }
        }
        return $map;
    }

    private static function buildSizeLookupMap(): array
    {
        if (!Schema::hasTable('container_size')) {
            return [];
        }
        $map = [];
        $byCode = [];
        $rows = ContainerSize::orderBy('container_size_id', 'asc')->get(['container_size_id', 'code', 'name', 'size_category', 'iso_type_code']);
        foreach ($rows as $sz) {
            $entry = [
                'container_size_id' => (int) $sz->container_size_id,
                'code' => (string) ($sz->code ?? ''),
                'name' => (string) ($sz->name ?? ''),
            ];
            $codeKey = self::normalizeCompactKey($entry['code']);
            if ($codeKey !== '') {
                $byCode[$codeKey] = $entry;
            }
            foreach ([(string) $sz->container_size_id, $entry['code'], $entry['name'], (string) ($sz->iso_type_code ?? '')] as $cand) {
                $k = self::normalizeLookupKey($cand);
                if ($k !== '' && !isset($map[$k])) {
                    $map[$k] = $entry;
                }
                $ck = self::normalizeCompactKey($cand);
                if ($ck !== '' && !isset($map[$ck])) {
                    $map[$ck] = $entry;
                }
            }
        }

        $aliases = [
            '20' => '20gp',
            '20ft' => '20gp',
            '20dc' => '20gp',
            '20dry' => '20gp',
            '20ftdry' => '20gp',
            '20ftgp' => '20gp',
            '20std' => '20gp',
            '20st' => '20gp',
            '20gp' => '20gp',
            '40' => '40gp',
            '40ft' => '40gp',
            '40dc' => '40gp',
            '40dry' => '40gp',
            '40ftdry' => '40gp',
            '40ftgp' => '40gp',
            '40std' => '40gp',
            '40gp' => '40gp',
            '40hc' => '40hc',
            '40hq' => '40hc',
            '40fthc' => '40hc',
            '40fthq' => '40hc',
            '40highcube' => '40hc',
            '45' => '45hc',
            '45ft' => '45hc',
            '45hc' => '45hc',
            '45hq' => '45hc',
            '20rf' => '20rf',
            '20reefer' => '20rf',
            '40rf' => '40hr',
            '40hr' => '40hr',
            '40rh' => '40hr',
            '40reefer' => '40hr',
            '20ot' => '20ot',
            '40fr' => '40fr',
            '20tk' => '20tk',
            '20tank' => '20tk',
        ];
        foreach ($aliases as $alias => $targetCode) {
            if (!isset($map[$alias]) && isset($byCode[$targetCode])) {
                $map[$alias] = $byCode[$targetCode];
            }
        }

        return $map;
    }

    public static function parseAndStage(UploadedFile $file, string $movementType = 'receiving'): array
    {
        return self::parseAndStageFromPath($file->getRealPath(), $file->getClientOriginalName(), $movementType);
    }

    public static function parseAndStageFromPath(string $filePath, string $originalName = 'import_stok.xlsx', string $movementType = 'receiving'): array
    {
        self::cleanupExpiredStaging();

        $movementType = strtolower(trim($movementType));
        if (!in_array($movementType, ['receiving', 'delivery', 'relokasi'], true)) {
            $movementType = 'receiving';
        }
        $targetCy = $movementType === 'receiving' ? 'active' : 'inactive';
        $targetMovementLabel = match ($movementType) {
            'delivery' => 'Delivery',
            'relokasi' => 'Relokasi',
            default => 'Receiving',
        };

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheetRows = $sheet->toArray(null, false, false, true);

        if (empty($sheetRows)) {
            throw new \RuntimeException('File Excel kosong atau tidak memiliki baris data.');
        }

        $aliases = [
            'container_number' => ['container number', 'no kontainer', 'nomor kontainer', 'no container', 'nomor container', 'container no', 'kontainer', 'container'],
            'customer' => ['customer', 'pelanggan', 'shipping line', 'owner', 'nama customer'],
            'mlo' => ['mlo', 'nama mlo', 'container mlo', 'mlo name', 'kode mlo'],
            'hari_in' => ['hari in', 'tanggal in', 'tgl in', 'date in', 'tanggal masuk', 'tgl masuk', 'tanggal', 'tanggal shift', 'date'],
            'jam_in' => ['jam in', 'waktu in', 'time in', 'jam masuk', 'waktu masuk', 'jam', 'jam in out', 'time'],
            'size' => ['size', 'ukuran', 'container size', 'size type', 'type size'],
            'status' => ['status', 'empty full', 'status kontainer', 'condition', 'kondisi'],
            'tonase' => ['tonase', 'weight', 'berat', 'tonnage', 'gross weight'],
            'vessel' => ['vessel', 'kapal', 'nama kapal', 'vessel name'],
            'duration_stay' => ['duration stay days', 'duration stay', 'duration', 'lama inap', 'lama tinggal', 'stay days', 'hari inap'],
        ];

        $headerRowKey = null;
        $colMap = [];
        $inspected = 0;

        foreach ($sheetRows as $rowIdx => $cols) {
            $inspected++;
            $found = [];
            foreach ($cols as $colLetter => $cellVal) {
                $norm = self::normalizeHeader((string) ($cellVal ?? ''));
                if ($norm === '') {
                    continue;
                }
                foreach ($aliases as $field => $list) {
                    if (!isset($found[$field]) && in_array($norm, $list, true)) {
                        $found[$field] = $colLetter;
                        break;
                    }
                }
            }
            if (isset($found['container_number']) && count($found) >= 3) {
                $headerRowKey = $rowIdx;
                $colMap = $found;
                break;
            }
            if ($inspected >= 5) {
                break;
            }
        }

        if ($headerRowKey === null) {
            reset($sheetRows);
            $headerRowKey = key($sheetRows);
            $colMap = [
                'container_number' => 'A',
                'customer' => 'B',
                'mlo' => 'C',
                'hari_in' => 'D',
                'jam_in' => 'E',
                'size' => 'F',
                'status' => 'G',
                'tonase' => 'H',
                'vessel' => 'I',
                'duration_stay' => 'J',
            ];
        }

        $rawEntries = [];
        $uniqueNumbers = [];

        foreach ($sheetRows as $rowIdx => $cols) {
            if ($rowIdx <= $headerRowKey) {
                continue;
            }

            $get = fn (string $k) => isset($colMap[$k]) ? ($cols[$colMap[$k]] ?? null) : null;
            $rawContainer = trim((string) ($get('container_number') ?? ''));
            $rawCustomer = trim((string) ($get('customer') ?? ''));
            $rawMlo = trim((string) ($get('mlo') ?? ''));
            $rawHariIn = $get('hari_in');
            $rawJamIn = $get('jam_in');
            $rawSize = trim((string) ($get('size') ?? ''));
            $rawStatus = trim((string) ($get('status') ?? ''));
            $rawTonase = $get('tonase');
            $rawVessel = trim((string) ($get('vessel') ?? ''));
            $rawDuration = $get('duration_stay');

            $isAllEmpty = $rawContainer === ''
                && $rawCustomer === ''
                && $rawMlo === ''
                && trim((string) ($rawHariIn ?? '')) === ''
                && trim((string) ($rawJamIn ?? '')) === ''
                && $rawSize === ''
                && $rawStatus === ''
                && trim((string) ($rawTonase ?? '')) === ''
                && $rawVessel === ''
                && trim((string) ($rawDuration ?? '')) === '';

            if ($isAllEmpty) {
                continue;
            }

            $normContainer = self::normalizeContainerNumber($rawContainer);
            if ($normContainer !== '') {
                $uniqueNumbers[$normContainer] = true;
            }

            $rawEntries[] = [
                'excel_row' => (int) $rowIdx,
                'raw_container' => $rawContainer,
                'container_number' => $normContainer,
                'raw_customer' => $rawCustomer,
                'raw_mlo' => $rawMlo,
                'raw_hari_in' => $rawHariIn,
                'raw_jam_in' => $rawJamIn,
                'raw_size' => $rawSize,
                'raw_status' => $rawStatus,
                'raw_tonase' => $rawTonase,
                'raw_vessel' => $rawVessel,
                'raw_duration' => $rawDuration,
            ];
        }

        if (empty($rawEntries)) {
            throw new \RuntimeException('Tidak ada baris data yang dapat diproses setelah header.');
        }

        $customerMap = self::buildCustomerLookupMap();
        $mloMap = self::buildMloLookupMap();
        $sizeMap = self::buildSizeLookupMap();

        $containerMap = [];
        $containerIds = [];
        $allNumbers = array_keys($uniqueNumbers);

        foreach (array_chunk($allNumbers, 1000) as $chunk) {
            $dbRows = DB::table('container as c')
                ->leftJoin('container_detail as cd', 'cd.container_id', '=', 'c.container_id')
                ->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id')
                ->leftJoin('container_mlo as cm', 'cm.mlo_id', '=', 'cd.container_mlo_id')
                ->leftJoin('container_size as cs', 'cs.container_size_id', '=', 'cd.container_size_id')
                ->whereIn('c.container_number', $chunk)
                ->select([
                    'c.container_id',
                    'c.container_number',
                    'c.cy',
                    'c.condition',
                    'c.customer_id as current_customer_id',
                    'cust.short_name as current_customer_short',
                    'cust.name as current_customer_name',
                    'cd.container_detail_id',
                    'cd.container_mlo_id as current_mlo_id',
                    'cm.mlo_name as current_mlo_name',
                    'cd.container_size_id as current_size_id',
                    'cs.code as current_size_code',
                ])
                ->get();

            foreach ($dbRows as $r) {
                $key = self::normalizeContainerNumber((string) $r->container_number);
                if ($key !== '' && !isset($containerMap[$key])) {
                    $cid = (int) $r->container_id;
                    $containerIds[$cid] = true;
                    $containerMap[$key] = [
                        'container_id' => $cid,
                        'container_number' => (string) $r->container_number,
                        'cy' => strtolower(trim((string) ($r->cy ?? 'inactive'))),
                        'condition' => (string) ($r->condition ?? ''),
                        'has_detail' => $r->container_detail_id !== null,
                        'current_customer_id' => $r->current_customer_id !== null ? (int) $r->current_customer_id : null,
                        'current_customer_label' => trim((string) ($r->current_customer_short ?: ($r->current_customer_name ?? ''))),
                        'current_mlo_id' => $r->current_mlo_id !== null ? (int) $r->current_mlo_id : null,
                        'current_mlo_name' => trim((string) ($r->current_mlo_name ?? '')),
                        'current_size_id' => $r->current_size_id !== null ? (int) $r->current_size_id : null,
                        'current_size_code' => trim((string) ($r->current_size_code ?? '')),
                    ];
                }
            }
        }

        // Load movement history from container_lolo_detail + container_lolo
        $latestMovementByCid = [];
        $movementsByCidDate = [];
        if (
            !empty($containerIds)
            && Schema::hasTable('container_lolo')
            && Schema::hasTable('container_lolo_detail')
        ) {
            foreach (array_chunk(array_keys($containerIds), 1000) as $cidChunk) {
                $movRows = DB::table('container_lolo_detail as cld')
                    ->join('container_lolo as cl', 'cl.lolo_id', '=', 'cld.lolo_id')
                    ->whereIn('cld.container_id', $cidChunk)
                    ->orderByDesc('cl.tanggal_shift')
                    ->orderByDesc('cl.lolo_id')
                    ->select([
                        'cld.lolo_detail_id',
                        'cld.container_id',
                        'cld.status as detail_status',
                        'cld.tonase as detail_tonase',
                        'cl.lolo_id',
                        'cl.movement_type',
                        'cl.tanggal_shift',
                        'cl.jam_in_out',
                        'cl.vessel',
                    ])
                    ->get();

                foreach ($movRows as $mr) {
                    $cid = (int) $mr->container_id;
                    $mType = strtolower(trim((string) ($mr->movement_type ?? '')));
                    $mDate = $mr->tanggal_shift ? substr((string) $mr->tanggal_shift, 0, 10) : '';
                    if (!isset($latestMovementByCid[$cid])) {
                        $latestMovementByCid[$cid] = [
                            'lolo_id' => (int) $mr->lolo_id,
                            'lolo_detail_id' => (int) $mr->lolo_detail_id,
                            'movement_type' => ucfirst($mType ?: '-'),
                            'tanggal' => $mDate,
                            'vessel' => trim((string) ($mr->vessel ?? '')),
                            'status' => trim((string) ($mr->detail_status ?? '')),
                        ];
                    }
                    $dateKey = $cid . '|' . $mType . '|' . $mDate;
                    if (!isset($movementsByCidDate[$dateKey])) {
                        $movementsByCidDate[$dateKey] = [
                            'lolo_id' => (int) $mr->lolo_id,
                            'lolo_detail_id' => (int) $mr->lolo_detail_id,
                            'movement_type' => ucfirst($mType ?: '-'),
                            'tanggal' => $mDate,
                            'vessel' => trim((string) ($mr->vessel ?? '')),
                            'status' => trim((string) ($mr->detail_status ?? '')),
                        ];
                    }
                }
            }
        }

        $today = Carbon::today();
        $seenContainers = [];
        $rows = [];
        $summary = [
            'total' => 0,
            'ready' => 0,
            'unchanged' => 0,
            'duplicate_in_file' => 0,
            'invalid' => 0,
            'has_movement' => 0,
            'no_movement' => 0,
            'create_movement' => 0,
            'update_movement' => 0,
        ];

        $rowIdCounter = 1;
        foreach ($rawEntries as $entry) {
            $cNum = $entry['container_number'];
            $matchedContainer = $cNum !== '' ? ($containerMap[$cNum] ?? null) : null;

            $custKey = self::normalizeLookupKey($entry['raw_customer']);
            $custCompact = self::normalizeCompactKey($entry['raw_customer']);
            $matchedCustomer = $entry['raw_customer'] !== ''
                ? ($customerMap[$custKey] ?? $customerMap[$custCompact] ?? null)
                : null;

            $mloKey = self::normalizeLookupKey($entry['raw_mlo']);
            $mloCompact = self::normalizeCompactKey($entry['raw_mlo']);
            $matchedMlo = $entry['raw_mlo'] !== ''
                ? ($mloMap[$mloKey] ?? $mloMap[$mloCompact] ?? null)
                : null;

            $sizeKey = self::normalizeLookupKey($entry['raw_size']);
            $sizeCompact = self::normalizeCompactKey($entry['raw_size']);
            $matchedSize = $entry['raw_size'] !== ''
                ? ($sizeMap[$sizeKey] ?? $sizeMap[$sizeCompact] ?? null)
                : null;

            $dateParsed = self::parseDateValue($entry['raw_hari_in']);
            $timeParsed = self::parseTimeValue($entry['raw_jam_in']);
            $statusParsed = self::parseStatusValue($entry['raw_status']);
            $tonaseParsed = self::parseTonaseValue($entry['raw_tonase']);

            $durationStay = null;
            $rawDurStr = trim((string) ($entry['raw_duration'] ?? ''));
            if ($rawDurStr !== '' && is_numeric($rawDurStr)) {
                $durationStay = max(0, (int) round((float) $rawDurStr));
            } elseif ($dateParsed['valid'] && $dateParsed['date']) {
                try {
                    $durationStay = max(0, (int) Carbon::parse($dateParsed['date'])->diffInDays($today, false));
                } catch (\Throwable $e) {
                    $durationStay = null;
                }
            }

            $errors = [];
            $warnings = [];

            if ($cNum === '') {
                $errors[] = 'Container Number kosong';
            } elseif (!$matchedContainer) {
                $errors[] = "Container Number \"{$cNum}\" tidak ditemukan di master container";
            }
            if (!$dateParsed['valid']) {
                $errors[] = "Format Hari IN \"{$dateParsed['display']}\" tidak valid";
            }
            if (!$statusParsed['valid']) {
                $errors[] = "Status \"{$entry['raw_status']}\" tidak valid (gunakan Empty / Full)";
            }
            if (!$timeParsed['valid']) {
                $warnings[] = "Format Jam IN \"{$timeParsed['display']}\" tidak valid (akan diisi default 08:00)";
            }
            if ($entry['raw_customer'] !== '' && !$matchedCustomer) {
                $warnings[] = "Customer \"{$entry['raw_customer']}\" belum cocok (data lama dipertahankan)";
            }
            if ($entry['raw_mlo'] !== '' && !$matchedMlo) {
                $warnings[] = "MLO \"{$entry['raw_mlo']}\" belum cocok (data lama dipertahankan)";
            }
            if ($entry['raw_size'] !== '' && !$matchedSize) {
                $warnings[] = "Size \"{$entry['raw_size']}\" belum cocok (data lama dipertahankan)";
            }

            $latestMov = $matchedContainer ? ($latestMovementByCid[$matchedContainer['container_id']] ?? null) : null;
            $hasMovement = $latestMov !== null;

            $effectiveDate = $dateParsed['date'] ?: $today->format('Y-m-d');
            $movMatchKey = $matchedContainer
                ? ($matchedContainer['container_id'] . '|' . $movementType . '|' . $effectiveDate)
                : '';
            $matchedMov = ($movMatchKey !== '' && isset($movementsByCidDate[$movMatchKey]))
                ? $movementsByCidDate[$movMatchKey]
                : null;
            $movementAction = $matchedMov ? 'update_movement' : 'create_movement';

            $status = 'ready';
            if (!empty($errors)) {
                $status = 'invalid';
            } elseif (isset($seenContainers[$cNum])) {
                $status = 'duplicate_in_file';
                $warnings[] = 'Duplikat di file (baris pertama di #' . $seenContainers[$cNum] . ')';
            } else {
                $seenContainers[$cNum] = $entry['excel_row'];
                $sameCy = $matchedContainer['cy'] === $targetCy;
                $sameCustomer = !$matchedCustomer || $matchedContainer['current_customer_id'] === $matchedCustomer['customer_id'];
                $sameMlo = !$matchedMlo || $matchedContainer['current_mlo_id'] === $matchedMlo['mlo_id'];
                $sameSize = !$matchedSize || $matchedContainer['current_size_id'] === $matchedSize['container_size_id'];
                $sameMov = $matchedMov !== null
                    && strtolower($matchedMov['status']) === strtolower($statusParsed['status'])
                    && ($entry['raw_vessel'] === '' || strcasecmp($matchedMov['vessel'], $entry['raw_vessel']) === 0);

                if ($sameCy && $sameCustomer && $sameMlo && $sameSize && $sameMov) {
                    $status = 'unchanged';
                }
            }

            $notes = array_merge($errors, $warnings);
            if (empty($notes)) {
                if ($status === 'unchanged') {
                    $notes[] = 'Stok & movement sudah sesuai';
                } else {
                    $notes[] = $movementAction === 'update_movement'
                        ? 'Siap update stok & perbarui movement ' . $targetMovementLabel
                        : 'Siap update stok & buat movement ' . $targetMovementLabel . ' baru';
                }
            }

            $summary['total']++;
            $summary[$status]++;
            if ($status !== 'invalid') {
                if ($hasMovement) {
                    $summary['has_movement']++;
                } else {
                    $summary['no_movement']++;
                }
                $summary[$movementAction]++;
            }

            $effectiveTime = ($timeParsed['valid'] && $timeParsed['time']) ? $timeParsed['time'] : '08:00:00';

            $rows[] = [
                'row_id' => $rowIdCounter++,
                'excel_row' => $entry['excel_row'],
                'container_number' => $cNum !== '' ? $cNum : $entry['raw_container'],
                'container_id' => $matchedContainer['container_id'] ?? null,
                'has_detail' => $matchedContainer['has_detail'] ?? false,
                'current_cy' => $matchedContainer['cy'] ?? null,
                'current_customer_label' => $matchedContainer['current_customer_label'] ?? null,
                'current_mlo_name' => $matchedContainer['current_mlo_name'] ?? null,
                'current_size_code' => $matchedContainer['current_size_code'] ?? null,
                'raw_customer' => $entry['raw_customer'],
                'customer_id' => $matchedCustomer['customer_id'] ?? null,
                'customer_label' => $matchedCustomer['label'] ?? ($entry['raw_customer'] ?: '-'),
                'raw_mlo' => $entry['raw_mlo'],
                'mlo_id' => $matchedMlo['mlo_id'] ?? null,
                'mlo_name' => $matchedMlo['mlo_name'] ?? ($entry['raw_mlo'] ?: '-'),
                'hari_in' => $dateParsed['valid'] ? $effectiveDate : null,
                'hari_in_display' => $dateParsed['valid'] ? Carbon::parse($effectiveDate)->format('d/m/Y') : $dateParsed['display'],
                'jam_in' => $effectiveTime,
                'jam_in_display' => substr($effectiveTime, 0, 5),
                'shift' => self::resolveShiftFromTime($effectiveTime),
                'raw_size' => $entry['raw_size'],
                'size_id' => $matchedSize['container_size_id'] ?? null,
                'size_code' => $matchedSize['code'] ?? ($entry['raw_size'] ?: '-'),
                'parsed_status' => $statusParsed['valid'] ? $statusParsed['status'] : $entry['raw_status'],
                'tonase' => $tonaseParsed,
                'vessel' => $entry['raw_vessel'] !== '' ? $entry['raw_vessel'] : null,
                'duration_stay' => $durationStay,
                'has_movement' => $hasMovement,
                'latest_movement_label' => $latestMov
                    ? ($latestMov['movement_type'] . ($latestMov['tanggal'] ? ' (' . Carbon::parse($latestMov['tanggal'])->format('d/m/Y') . ')' : ''))
                    : null,
                'matched_lolo_id' => $matchedMov['lolo_id'] ?? null,
                'matched_lolo_detail_id' => $matchedMov['lolo_detail_id'] ?? null,
                'movement_action' => $movementAction,
                'status' => $status,
                'note' => implode('; ', $notes),
            ];
        }

        $token = Str::random(24);
        $payload = [
            'token' => $token,
            'file_name' => $originalName,
            'uploaded_at' => now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
            'movement_type' => $movementType,
            'summary' => $summary,
            'rows' => $rows,
        ];

        file_put_contents(self::stagingPath($token), json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }

    public static function loadStaged(?string $token): ?array
    {
        $clean = self::sanitizeToken((string) $token);
        if ($clean === '') {
            return null;
        }
        $path = self::stagingPath($clean);
        if (!is_file($path)) {
            return null;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : null;
    }

    public static function commitStaged(
        string $token,
        array $selectedRowIds,
        string $movementType = 'receiving',
        bool $syncMovement = true,
        ?int $userId = null,
        string $staffName = 'Super Admin'
    ): array {
        $staged = self::loadStaged($token);
        if (!$staged) {
            throw new \RuntimeException('Sesi check import stok tidak ditemukan atau sudah kedaluwarsa. Silakan unggah ulang file Excel.');
        }

        $movementType = strtolower(trim($movementType));
        if (!in_array($movementType, ['receiving', 'delivery', 'relokasi'], true)) {
            $movementType = 'receiving';
        }
        $targetCy = $movementType === 'receiving' ? 'active' : 'inactive';
        $movementLabel = match ($movementType) {
            'delivery' => 'Delivery',
            'relokasi' => 'Relokasi',
            default => 'Receiving',
        };
        $movementKey = match ($movementType) {
            'delivery' => 'dlv',
            'relokasi' => 'rel',
            default => 'rcv',
        };
        $statusActivity = $movementType === 'receiving' ? 'GATE IN' : 'GATE OUT';

        $selectedSet = array_flip(array_map('intval', $selectedRowIds));
        $targetRows = array_values(array_filter(
            $staged['rows'] ?? [],
            fn ($r) => isset($selectedSet[(int) ($r['row_id'] ?? 0)]) && ($r['status'] ?? '') !== 'invalid' && !empty($r['container_id'])
        ));

        if (empty($targetRows)) {
            throw new \RuntimeException('Tidak ada baris valid yang dipilih untuk diproses.');
        }

        $hasContainerCy = Schema::hasColumn('container', 'cy');
        $hasContainerCond = Schema::hasColumn('container', 'condition');
        $hasContainerUpdated = Schema::hasColumn('container', 'updated_at');
        $hasDetailTable = Schema::hasTable('container_detail');
        $hasDetailSize = $hasDetailTable && Schema::hasColumn('container_detail', 'container_size_id');
        $hasDetailMlo = $hasDetailTable && Schema::hasColumn('container_detail', 'container_mlo_id');
        $hasLoloTable = Schema::hasTable('container_lolo');
        $hasLoloDetailTable = Schema::hasTable('container_lolo_detail');
        $hasLogsTable = Schema::hasTable('container_logs');
        $loloCols = $hasLoloTable ? array_flip(Schema::getColumnListing('container_lolo')) : [];
        $loloDetailCols = $hasLoloDetailTable ? array_flip(Schema::getColumnListing('container_lolo_detail')) : [];

        $updatedStock = 0;
        $createdMovements = 0;
        $updatedMovements = 0;
        $loggedCount = 0;
        $skipped = 0;

        DB::transaction(function () use (
            $targetRows,
            $targetCy,
            $movementType,
            $movementLabel,
            $movementKey,
            $statusActivity,
            $syncMovement,
            $userId,
            $staffName,
            $hasContainerCy,
            $hasContainerCond,
            $hasContainerUpdated,
            $hasDetailTable,
            $hasDetailSize,
            $hasDetailMlo,
            $hasLoloTable,
            $hasLoloDetailTable,
            $hasLogsTable,
            $loloCols,
            $loloDetailCols,
            &$updatedStock,
            &$createdMovements,
            &$updatedMovements,
            &$loggedCount,
            &$skipped
        ) {
            $now = now();
            $seqBase = $hasLoloTable ? ((int) DB::table('container_lolo')->max('lolo_id') + 1) : 1;

            foreach ($targetRows as $row) {
                $cid = (int) $row['container_id'];
                if ($cid <= 0) {
                    $skipped++;
                    continue;
                }

                $rowStatus = in_array($row['parsed_status'] ?? '', ['Empty', 'Full'], true)
                    ? $row['parsed_status']
                    : 'Empty';
                $normalizedCondition = Container::normalizeCondition(null, $rowStatus, $targetCy);

                // 1. Update container
                $containerUpdate = [];
                if ($hasContainerCy) {
                    $containerUpdate['cy'] = $targetCy;
                }
                if ($hasContainerCond) {
                    $containerUpdate['condition'] = $normalizedCondition;
                }
                if (!empty($row['customer_id'])) {
                    $containerUpdate['customer_id'] = (int) $row['customer_id'];
                }
                if ($hasContainerUpdated) {
                    $containerUpdate['updated_at'] = $now;
                }
                if (!empty($containerUpdate)) {
                    DB::table('container')->where('container_id', $cid)->update($containerUpdate);
                }

                // 2. Update/insert container_detail
                if ($hasDetailTable && (!empty($row['size_id']) || !empty($row['mlo_id']))) {
                    $detailFields = [];
                    if ($hasDetailSize && !empty($row['size_id'])) {
                        $detailFields['container_size_id'] = (int) $row['size_id'];
                    }
                    if ($hasDetailMlo && !empty($row['mlo_id'])) {
                        $detailFields['container_mlo_id'] = (int) $row['mlo_id'];
                    }
                    if (!empty($detailFields)) {
                        $existsDetail = DB::table('container_detail')->where('container_id', $cid)->exists();
                        if ($existsDetail) {
                            $detailFields['updated_at'] = $now;
                            DB::table('container_detail')->where('container_id', $cid)->update($detailFields);
                        } else {
                            $detailFields['container_id'] = $cid;
                            $detailFields['created_at'] = $now;
                            $detailFields['updated_at'] = $now;
                            DB::table('container_detail')->insert($detailFields);
                        }
                    }
                }

                $updatedStock++;

                $tanggal = $row['hari_in'] ?: date('Y-m-d');
                $jam = $row['jam_in'] ?: '08:00:00';
                $shift = $row['shift'] ?: self::resolveShiftFromTime($jam);
                $vessel = $row['vessel'] ?: null;
                $tonase = $row['tonase'] ?: null;
                $custId = !empty($row['customer_id']) ? (int) $row['customer_id'] : null;

                // 3. Sync movement in container_lolo & container_lolo_detail
                if ($syncMovement && $hasLoloTable && $hasLoloDetailTable) {
                    $conditionEnum = ContainerLolo::resolveCondition(null, $rowStatus, $movementLabel);

                    // Re-check same-day matching movement in DB (handles if user changed movement_type on Check page)
                    $existingMov = DB::table('container_lolo_detail as cld')
                        ->join('container_lolo as cl', 'cl.lolo_id', '=', 'cld.lolo_id')
                        ->where('cld.container_id', $cid)
                        ->whereRaw('LOWER(TRIM(cl.movement_type)) = ?', [$movementType])
                        ->whereDate('cl.tanggal_shift', $tanggal)
                        ->orderByDesc('cl.lolo_id')
                        ->select(['cl.lolo_id', 'cld.lolo_detail_id'])
                        ->first();

                    if ($existingMov) {
                        $updLolo = [];
                        if (isset($loloCols['jam_in_out'])) $updLolo['jam_in_out'] = $jam;
                        if (isset($loloCols['shift'])) $updLolo['shift'] = $shift;
                        if (isset($loloCols['condition'])) $updLolo['condition'] = $conditionEnum;
                        if ($vessel !== null && isset($loloCols['vessel'])) $updLolo['vessel'] = $vessel;
                        if ($custId !== null && isset($loloCols['customer_id'])) $updLolo['customer_id'] = $custId;
                        if (isset($loloCols['updated_at'])) $updLolo['updated_at'] = $now;
                        if (!empty($updLolo)) {
                            DB::table('container_lolo')->where('lolo_id', $existingMov->lolo_id)->update($updLolo);
                        }

                        $updDet = [];
                        if (isset($loloDetailCols['status'])) $updDet['status'] = $rowStatus;
                        if ($tonase !== null && isset($loloDetailCols['tonase'])) $updDet['tonase'] = $tonase;
                        if (isset($loloDetailCols['updated_at'])) $updDet['updated_at'] = $now;
                        if (!empty($updDet)) {
                            DB::table('container_lolo_detail')->where('lolo_detail_id', $existingMov->lolo_detail_id)->update($updDet);
                        }
                        $updatedMovements++;
                    } else {
                        $cycleCount = (int) ContainerLolo::forContainer($cid)->count() + 1;
                        $loloCode = "css_{$movementKey}_{$seqBase}";
                        if (isset($loloCols['lolo_code'])) {
                            while (DB::table('container_lolo')->where('lolo_code', $loloCode)->exists()) {
                                $seqBase++;
                                $loloCode = "css_{$movementKey}_{$seqBase}";
                            }
                        }
                        $seqBase++;

                        if ($custId === null) {
                            $custId = (int) (DB::table('container')->where('container_id', $cid)->value('customer_id') ?? 1);
                        }

                        $candidateLolo = [
                            'lolo_code' => $loloCode,
                            'tanggal_shift' => $tanggal,
                            'jam_in_out' => $jam,
                            'tanggal_tagihan' => $tanggal . ' ' . $jam,
                            'shift' => $shift,
                            'user_id' => $userId,
                            'staff' => $staffName,
                            'customer_id' => $custId,
                            'condition' => $conditionEnum,
                            'vessel' => $vessel,
                            'movement_type' => $movementLabel,
                            'note' => 'Import Update Stok Kontainer',
                            'keterangan' => 'Import Update Stok Kontainer',
                            'status_activity' => $statusActivity,
                            'is_duplicate' => 0,
                            'cycle_count' => $cycleCount,
                            'container_lolo_slug' => ContainerLolo::generateLoloSlug(
                                (string) $row['container_number'],
                                $movementLabel,
                                $tanggal . ' 00:00:00',
                                $cycleCount
                            ),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];

                        $insertLolo = [];
                        foreach ($candidateLolo as $col => $val) {
                            if (isset($loloCols[$col])) {
                                $insertLolo[$col] = $val;
                            }
                        }

                        $newLoloId = DB::table('container_lolo')->insertGetId($insertLolo);

                        $candidateDet = [
                            'lolo_id' => $newLoloId,
                            'container_id' => $cid,
                            'status' => $rowStatus,
                            'tonase' => $tonase,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $insertDet = [];
                        foreach ($candidateDet as $col => $val) {
                            if (isset($loloDetailCols[$col])) {
                                $insertDet[$col] = $val;
                            }
                        }
                        DB::table('container_lolo_detail')->insert($insertDet);
                        $createdMovements++;
                    }
                }

                // 4. Record container log & tracking
                if ($hasLogsTable) {
                    $customerLabel = ($row['customer_label'] ?? '') !== '-' && !empty($row['customer_label'])
                        ? (string) $row['customer_label']
                        : (string) ($row['current_customer_label'] ?? '-');
                    $sizeLabel = ($row['size_code'] ?? '') !== '-' && !empty($row['size_code'])
                        ? (string) $row['size_code']
                        : (string) ($row['current_size_code'] ?? '');
                    $tonaseSuffix = $tonase ? " • {$tonase} Ton" : '';
                    $logPayload = [
                        'container_id' => $cid,
                        'container_number' => (string) $row['container_number'],
                        'tanggal_shift' => $tanggal,
                        'jam_in_out' => $jam,
                        'customer_name' => $customerLabel ?: '-',
                        'vessel' => $vessel ?: '-',
                        'size' => $sizeLabel,
                        'status' => $rowStatus,
                        'staff' => $staffName,
                        'keterangan' => "Import Update Stok Kontainer ({$movementLabel} • {$rowStatus}{$tonaseSuffix})",
                    ];

                    $logEntry = null;
                    if ($syncMovement) {
                        if ($movementType === 'receiving') {
                            $logEntry = ContainerLogService::logReceiving($logPayload, $staffName);
                        } elseif ($movementType === 'delivery') {
                            $logEntry = ContainerLogService::logDelivery($logPayload, $staffName);
                        } else {
                            $logEntry = ContainerLogService::record([
                                'container_id' => $cid,
                                'container_number' => (string) $row['container_number'],
                                'tanggal' => "{$tanggal} {$jam}",
                                'status' => 'Relokasi (Out)',
                                'user' => $staffName,
                                'catatan' => $logPayload['keterangan'],
                                'vendor' => $logPayload['customer_name'],
                                'voyage' => $vessel ?: '-',
                                'activity_type' => 'relocate',
                                'sync_tracking' => true,
                            ]);
                        }
                    } else {
                        $logEntry = ContainerLogService::record([
                            'container_id' => $cid,
                            'container_number' => (string) $row['container_number'],
                            'tanggal' => "{$tanggal} {$jam}",
                            'status' => 'Update Stok (' . strtoupper($targetCy) . ')',
                            'user' => $staffName,
                            'catatan' => "Import Update Stok Kontainer (CY: {$targetCy}, Condition: {$normalizedCondition})",
                            'vendor' => $logPayload['customer_name'],
                            'voyage' => $vessel ?: '-',
                            'activity_type' => 'update',
                            'sync_tracking' => true,
                        ]);
                    }

                    if ($logEntry) {
                        $loggedCount++;
                    }
                }
            }
        });

        @unlink(self::stagingPath($token));

        return [
            'total_processed' => $updatedStock,
            'updated_stock' => $updatedStock,
            'created_movements' => $createdMovements,
            'updated_movements' => $updatedMovements,
            'logged_count' => $loggedCount,
            'skipped' => $skipped,
        ];
    }

    public static function buildTemplateSpreadsheet(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Update Stok Kontainer');

        $colLetters = range('A', 'J');
        foreach (self::HEADERS as $idx => $label) {
            $cell = $colLetters[$idx] . '1';
            $sheet->setCellValue($cell, $label);
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '111827']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '4B5563']],
            ],
        ];
        $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $samples = [];
        try {
            $dbSamples = DB::table('container as c')
                ->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id')
                ->leftJoin('container_detail as cd', 'cd.container_id', '=', 'c.container_id')
                ->leftJoin('container_mlo as cm', 'cm.mlo_id', '=', 'cd.container_mlo_id')
                ->leftJoin('container_size as cs', 'cs.container_size_id', '=', 'cd.container_size_id')
                ->orderBy('c.container_id', 'desc')
                ->limit(2)
                ->get([
                    'c.container_number',
                    'cust.short_name as customer_short',
                    'cust.name as customer_name',
                    'cm.mlo_name',
                    'cs.code as size_code',
                ]);

            foreach ($dbSamples as $i => $s) {
                $samples[] = [
                    (string) $s->container_number,
                    (string) ($s->customer_short ?: ($s->customer_name ?? 'CSS')),
                    (string) ($s->mlo_name ?? 'Heung A'),
                    now('Asia/Jakarta')->subDays(3 - $i)->format('Y-m-d'),
                    $i === 0 ? '08:30' : '14:15',
                    (string) ($s->size_code ?? '20_GP'),
                    $i === 0 ? 'Empty' : 'Full',
                    $i === 0 ? '2.20' : '24.50',
                    'KM MERATUS SAMPLE',
                    (string) (3 - $i),
                ];
            }
        } catch (\Throwable $e) {
        }

        if (empty($samples)) {
            $samples = [
                ['CRSU1567633', 'CSS', 'Heung A', now('Asia/Jakarta')->subDays(3)->format('Y-m-d'), '08:30', '20_GP', 'Empty', '2.20', 'KM MERATUS SAMPLE', '3'],
                ['TEMU1234567', 'ICON', 'Sinokor', now('Asia/Jakarta')->subDays(2)->format('Y-m-d'), '14:15', '40_HC', 'Full', '24.50', 'KM SPIL SAMPLE', '2'],
            ];
        }

        $rNum = 2;
        foreach ($samples as $rowVals) {
            foreach ($rowVals as $cIdx => $val) {
                $sheet->setCellValue($colLetters[$cIdx] . $rNum, $val);
            }
            $rNum++;
        }

        $sheet->getStyle('A2:J' . ($rNum - 1))->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        foreach ($colLetters as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }
}
