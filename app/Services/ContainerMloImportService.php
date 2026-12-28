<?php

namespace App\Services;

use App\Models\ContainerDetail;
use App\Models\ContainerMlo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ContainerMloImportService
{
    public const STAGING_PREFIX = 'mlo_import_';
    public const STAGING_TTL_SECONDS = 21600; // 6 jam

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
        return str_replace(['.', '_', '-'], ' ', $clean);
    }

    private static function normalizeLookupKey(string $value): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $value)));
    }

    private static function normalizeContainerNumber(string $value): string
    {
        return strtoupper(preg_replace('/\s+/', '', trim($value)));
    }

    /**
     * Bangun peta pencarian MLO (case-insensitive) ke record container_mlo.
     *
     * @return array<string, array{mlo_id:int, mlo_name:string, mlo_second_name:string, mlo_full_name:string, mlo_slug:string}>
     */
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
                'mlo_second_name' => (string) ($mlo->mlo_second_name ?? ''),
                'mlo_full_name' => (string) ($mlo->mlo_full_name ?? ''),
                'mlo_slug' => (string) ($mlo->mlo_slug ?? ''),
            ];

            $candidates = [
                (string) $mlo->mlo_id,
                $entry['mlo_name'],
                $entry['mlo_second_name'],
                $entry['mlo_full_name'],
                $entry['mlo_slug'],
            ];

            foreach ($candidates as $cand) {
                $key = self::normalizeLookupKey($cand);
                if ($key !== '' && !isset($map[$key])) {
                    $map[$key] = $entry;
                }
            }
        }

        return $map;
    }

    /**
     * Parse file Excel/CSV 2 kolom (MLO | No Kontainer), cocokkan dengan DB, dan simpan ke staging JSON.
     */
    public static function parseAndStage(UploadedFile $file): array
    {
        return self::parseAndStageFromPath($file->getRealPath(), $file->getClientOriginalName());
    }

    /**
     * Parse file berdasarkan path absolut (memudahkan pengujian CLI/smoke test).
     */
    public static function parseAndStageFromPath(string $filePath, string $originalName = 'import_mlo.xlsx'): array
    {
        self::cleanupExpiredStaging();

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheetRows = $sheet->toArray(null, true, true, true);

        if (empty($sheetRows)) {
            throw new \RuntimeException('File Excel kosong atau tidak memiliki baris data.');
        }

        // Deteksi baris header dalam 5 baris pertama
        $headerRowKey = null;
        $mloCol = null;
        $containerCol = null;
        $mloAliases = ['mlo', 'nama mlo', 'container mlo', 'mlo name', 'kode mlo', 'mlo id'];
        $containerAliases = [
            'no kontainer',
            'nomor kontainer',
            'no container',
            'nomor container',
            'container number',
            'container no',
            'no kont',
            'kontainer',
            'container',
        ];

        $inspected = 0;
        foreach ($sheetRows as $rowIdx => $cols) {
            $inspected++;
            $foundMlo = null;
            $foundContainer = null;

            foreach ($cols as $colLetter => $cellVal) {
                $norm = trim(self::normalizeHeader((string) ($cellVal ?? '')));
                if ($norm === '') {
                    continue;
                }
                if ($foundMlo === null && in_array($norm, $mloAliases, true)) {
                    $foundMlo = $colLetter;
                } elseif ($foundContainer === null && in_array($norm, $containerAliases, true)) {
                    $foundContainer = $colLetter;
                }
            }

            if ($foundMlo !== null && $foundContainer !== null) {
                $headerRowKey = $rowIdx;
                $mloCol = $foundMlo;
                $containerCol = $foundContainer;
                break;
            }

            if ($inspected >= 5) {
                break;
            }
        }

        // Fallback default: kolom A = MLO, kolom B = No Kontainer, baris 1 = header
        if ($headerRowKey === null) {
            reset($sheetRows);
            $firstKey = key($sheetRows);
            $headerRowKey = $firstKey;
            $mloCol = 'A';
            $containerCol = 'B';
        }

        $rawEntries = [];
        $uniqueContainerNumbers = [];

        foreach ($sheetRows as $rowIdx => $cols) {
            if ($rowIdx <= $headerRowKey) {
                continue;
            }

            $rawMlo = trim((string) ($cols[$mloCol] ?? ''));
            $rawContainer = trim((string) ($cols[$containerCol] ?? ''));

            // Lewati baris benar-benar kosong
            if ($rawMlo === '' && $rawContainer === '') {
                continue;
            }

            $normContainer = self::normalizeContainerNumber($rawContainer);
            if ($normContainer !== '') {
                $uniqueContainerNumbers[$normContainer] = true;
            }

            $rawEntries[] = [
                'excel_row' => (int) $rowIdx,
                'raw_mlo' => $rawMlo,
                'raw_container' => $rawContainer,
                'container_number' => $normContainer,
            ];
        }

        if (empty($rawEntries)) {
            throw new \RuntimeException('Tidak ada baris data yang dapat diproses setelah header.');
        }

        // Bangun lookup map MLO & lookup map Kontainer secara chunked (bebas N+1 & hemat RAM)
        $mloMap = self::buildMloLookupMap();
        $containerMap = [];
        $allNumbers = array_keys($uniqueContainerNumbers);

        foreach (array_chunk($allNumbers, 1000) as $chunk) {
            $dbRows = DB::table('container as c')
                ->leftJoin('container_detail as cd', 'cd.container_id', '=', 'c.container_id')
                ->leftJoin('container_mlo as cm', 'cm.mlo_id', '=', 'cd.container_mlo_id')
                ->whereIn('c.container_number', $chunk)
                ->select([
                    'c.container_id',
                    'c.container_number',
                    'cd.container_detail_id',
                    'cd.container_mlo_id as current_mlo_id',
                    'cm.mlo_name as current_mlo_name',
                ])
                ->get();

            foreach ($dbRows as $r) {
                $key = self::normalizeContainerNumber((string) $r->container_number);
                if ($key !== '' && !isset($containerMap[$key])) {
                    $containerMap[$key] = [
                        'container_id' => (int) $r->container_id,
                        'container_number' => (string) $r->container_number,
                        'has_detail' => $r->container_detail_id !== null,
                        'current_mlo_id' => $r->current_mlo_id !== null ? (int) $r->current_mlo_id : null,
                        'current_mlo_name' => trim((string) ($r->current_mlo_name ?? '')),
                    ];
                }
            }
        }

        $seenContainers = [];
        $rows = [];
        $summary = [
            'total' => 0,
            'ready' => 0,
            'unchanged' => 0,
            'duplicate_in_file' => 0,
            'invalid' => 0,
        ];

        $rowIdCounter = 1;
        foreach ($rawEntries as $entry) {
            $rawMlo = $entry['raw_mlo'];
            $cNum = $entry['container_number'];
            $mloKey = self::normalizeLookupKey($rawMlo);

            $matchedMlo = $mloKey !== '' ? ($mloMap[$mloKey] ?? null) : null;
            $matchedContainer = $cNum !== '' ? ($containerMap[$cNum] ?? null) : null;

            $reasons = [];
            if ($rawMlo === '') {
                $reasons[] = 'Kolom MLO kosong';
            } elseif (!$matchedMlo) {
                $reasons[] = "MLO \"{$rawMlo}\" tidak ditemukan di tabel container_mlo";
            }

            if ($cNum === '') {
                $reasons[] = 'No Kontainer kosong';
            } elseif (!$matchedContainer) {
                $reasons[] = "No Kontainer \"{$cNum}\" tidak ditemukan di tabel container";
            }

            $status = 'ready';
            $note = 'Siap diperbarui';

            if (!empty($reasons)) {
                $status = 'invalid';
                $note = implode('; ', $reasons);
            } elseif (isset($seenContainers[$cNum])) {
                $status = 'duplicate_in_file';
                $note = 'No Kontainer muncul lebih dari sekali di file (baris pertama di baris Excel #' . $seenContainers[$cNum] . ')';
            } else {
                $seenContainers[$cNum] = $entry['excel_row'];
                if ($matchedContainer['current_mlo_id'] !== null && $matchedContainer['current_mlo_id'] === $matchedMlo['mlo_id']) {
                    $status = 'unchanged';
                    $note = 'MLO saat ini sudah sama, tidak perlu diubah';
                } elseif (!$matchedContainer['has_detail']) {
                    $note = 'Baris container_detail akan dibuat otomatis dan diisi container_mlo_id';
                }
            }

            $summary['total']++;
            $summary[$status]++;

            $rows[] = [
                'row_id' => $rowIdCounter++,
                'excel_row' => $entry['excel_row'],
                'raw_mlo' => $rawMlo,
                'mlo_id' => $matchedMlo['mlo_id'] ?? null,
                'mlo_name' => $matchedMlo['mlo_name'] ?? null,
                'mlo_second_name' => $matchedMlo['mlo_second_name'] ?? null,
                'raw_container' => $entry['raw_container'],
                'container_number' => $cNum !== '' ? $cNum : $entry['raw_container'],
                'container_id' => $matchedContainer['container_id'] ?? null,
                'has_detail' => $matchedContainer['has_detail'] ?? false,
                'current_mlo_id' => $matchedContainer['current_mlo_id'] ?? null,
                'current_mlo_name' => ($matchedContainer && $matchedContainer['current_mlo_name'] !== '')
                    ? $matchedContainer['current_mlo_name']
                    : null,
                'status' => $status,
                'note' => $note,
            ];
        }

        $token = Str::random(24);
        $payload = [
            'token' => $token,
            'file_name' => $originalName,
            'uploaded_at' => now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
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

        $raw = file_get_contents($path);
        $data = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($data) || empty($data['rows'])) {
            return null;
        }

        return $data;
    }

    public static function commitStaged(string $token, array $selectedRowIds): array
    {
        $staged = self::loadStaged($token);
        if (!$staged) {
            throw new \RuntimeException('Sesi pengecekan import MLO sudah kedaluwarsa. Silakan unggah ulang file Excel.');
        }

        $selectedSet = array_flip(array_map('intval', $selectedRowIds));
        if (empty($selectedSet)) {
            throw new \RuntimeException('Pilih minimal 1 baris valid untuk diproses.');
        }

        $toProcess = [];
        $skipped = 0;

        foreach ($staged['rows'] as $row) {
            $rowId = (int) ($row['row_id'] ?? 0);
            if (!isset($selectedSet[$rowId])) {
                continue;
            }
            $containerId = $row['container_id'] ?? null;
            $mloId = $row['mlo_id'] ?? null;
            if (($row['status'] ?? '') === 'invalid' || !$containerId || !$mloId) {
                $skipped++;
                continue;
            }
            $toProcess[] = [
                'container_id' => (int) $containerId,
                'mlo_id' => (int) $mloId,
            ];
        }

        if (empty($toProcess)) {
            throw new \RuntimeException('Tidak ada baris valid yang terpilih untuk diperbarui.');
        }

        $updatedCount = 0;
        $createdDetailCount = 0;
        $now = now('Asia/Jakarta');

        DB::transaction(function () use ($toProcess, $now, &$updatedCount, &$createdDetailCount) {
            $allContainerIds = array_values(array_unique(array_column($toProcess, 'container_id')));
            $existingDetailSet = [];

            foreach (array_chunk($allContainerIds, 1000) as $chunk) {
                $found = DB::table('container_detail')
                    ->whereIn('container_id', $chunk)
                    ->pluck('container_id')
                    ->all();
                foreach ($found as $cid) {
                    $existingDetailSet[(int) $cid] = true;
                }
            }

            foreach ($toProcess as $item) {
                $cid = $item['container_id'];
                $mloId = $item['mlo_id'];

                if (isset($existingDetailSet[$cid])) {
                    DB::table('container_detail')
                        ->where('container_id', $cid)
                        ->update([
                            'container_mlo_id' => $mloId,
                            'updated_at' => $now,
                        ]);
                    $updatedCount++;
                } else {
                    ContainerDetail::create([
                        'container_id' => $cid,
                        'container_mlo_id' => $mloId,
                    ]);
                    $existingDetailSet[$cid] = true;
                    $createdDetailCount++;
                }
            }
        });

        @unlink(self::stagingPath($token));

        return [
            'updated' => $updatedCount,
            'created_detail' => $createdDetailCount,
            'skipped' => $skipped,
            'total_processed' => $updatedCount + $createdDetailCount,
        ];
    }

    public static function buildTemplateSpreadsheet(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Import Update MLO');

        // Header sesuai contoh gambar user: MLO | No Kontainer
        $sheet->setCellValue('A1', 'MLO');
        $sheet->setCellValue('B1', 'No Kontainer');

        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->getStyle('A1:B1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(24);

        $sampleMlos = Schema::hasTable('container_mlo')
            ? ContainerMlo::orderBy('mlo_id', 'asc')->limit(2)->pluck('mlo_name')->all()
            : [];
        $sampleContainers = Schema::hasTable('container')
            ? DB::table('container')->orderBy('container_id', 'asc')->limit(2)->pluck('container_number')->all()
            : [];

        $rows = [
            [
                $sampleMlos[0] ?? 'Heung A',
                $sampleContainers[0] ?? 'CRSU1567633',
            ],
            [
                $sampleMlos[1] ?? ($sampleMlos[0] ?? 'Sinokor'),
                $sampleContainers[1] ?? 'TEMU1234567',
            ],
        ];

        $rowNum = 2;
        foreach ($rows as $r) {
            $sheet->setCellValue('A' . $rowNum, $r[0]);
            $sheet->setCellValue('B' . $rowNum, $r[1]);
            $rowNum++;
        }

        $sheet->getColumnDimension('A')->setWidth(28);
        $sheet->getColumnDimension('B')->setWidth(24);

        return $spreadsheet;
    }
}
