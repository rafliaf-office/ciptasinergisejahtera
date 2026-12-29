<?php

namespace App\Services;

use App\Models\Container;
use App\Models\ContainerDetail;
use App\Models\ContainerReceiving;
use App\Models\ContainerBlock;
use App\Models\ContainerBlockDetail;
use App\Models\ContainerBlockPlot;
use App\Models\ContainerBlockFifoVessel;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class YardFifoService
{
    /**
     * Normalisasi string blok ke kode satu huruf (misal: "Blok A" -> "A", "Blok F (5 Slot...)" -> "F")
     */
    public static function normalizeBlock(?string $block): string
    {
        if (empty($block)) {
            return '';
        }
        $b = strtoupper(trim($block));
        $b = str_replace(['BLOK', 'BLOCK', 'DEPO A - ', 'DEPO B - '], '', $b);
        $b = trim($b);

        if (preg_match('/^([A-Z])\b/', $b, $matches)) {
            return $matches[1];
        }

        return substr($b, 0, 1) ?: '';
    }

    /**
     * Cek apakah status kontainer merupakan status EMPTY (pengambilan kontainer kosong).
     */
    public static function isEmptyStatus(?string $status): bool
    {
        if (empty($status)) {
            return true;
        }
        $s = strtolower(trim($status));
        return in_array($s, [
            'empty',
            'available',
            'siap pakai',
            'stripping',
            'kosong',
            'stacking',
            'repo',
            'factory release',
            'relokasi depo'
        ]) || str_contains($s, 'empty') || str_contains($s, 'kosong') || str_contains($s, 'available');
    }

    /**
     * Dapatkan semua kontainer empty yang sedang aktif & benar-benar ditempatkan di blok yard depo (murni dari database).
     */
    public static function getActiveEmptyContainers(?string $customerFilter = null): Collection
    {
        $containers = collect();

        // 1. Ambil murni dari Tabel Database (container, container_detail, container_block_detail, container_block_plots, container_block_fifo_vessels, container_lolo)
        try {
            if (Schema::hasTable('container') && Schema::hasTable('container_block')) {
                $blocksById = [];
                $validBlockCodes = [];
                foreach (ContainerBlock::all() as $blk) {
                    $code = strtoupper(trim((string)$blk->block_code));
                    if ($code !== '') {
                        $blocksById[(int)$blk->container_block_id] = $code;
                        $validBlockCodes[$code] = $blk;
                    }
                }

                // Pre-load penempatan spesifik dari container_block_detail
                $blockDetailByContainerId = [];
                if (Schema::hasTable('container_block_detail')) {
                    foreach (ContainerBlockDetail::all() as $bd) {
                        $blockDetailByContainerId[(int)$bd->container_id] = $bd;
                    }
                }

                // Pre-load setelan kapal FIFO per blok (urutan prioritas terkecil dulu)
                $fifoVesselsByBlockCode = [];
                if (Schema::hasTable('container_block_fifo_vessels')) {
                    $fifoRows = ContainerBlockFifoVessel::where('is_active', true)
                        ->orderBy('fifo_order', 'asc')
                        ->orderBy('discharge_date', 'asc')
                        ->get();
                    foreach ($fifoRows as $fv) {
                        $bCode = $blocksById[(int)$fv->container_block_id] ?? '';
                        if ($bCode && !isset($fifoVesselsByBlockCode[$bCode])) {
                            $fifoVesselsByBlockCode[$bCode] = $fv;
                        }
                    }
                }

                // Pre-load plot kapal per blok
                $plotsByBlockCode = [];
                if (Schema::hasTable('container_block_plots')) {
                    $plots = ContainerBlockPlot::with('block')->orderBy('discharge_date', 'asc')->get();
                    foreach ($plots as $p) {
                        $blkCode = $p->block ? strtoupper(trim((string)$p->block->block_code)) : '';
                        if ($blkCode && !isset($plotsByBlockCode[$blkCode])) {
                            $plotsByBlockCode[$blkCode] = $p;
                        }
                    }
                }

                // Pre-load receiving info dari container_lolo
                $recByNumber = [];
                if (Schema::hasTable('container_lolo')) {
                    $hasTanggalShift = Schema::hasColumn('container_lolo', 'tanggal_shift');
                    $hasNumCol = Schema::hasColumn('container_lolo', 'container_number');
                    $dateCol = $hasTanggalShift ? 'tanggal_shift' : 'tanggal';
                    $selectCols = [
                        $hasNumCol ? 'container_lolo.container_number' : 'container.container_number as container_number',
                        'container_lolo.vessel',
                    ];
                    if (Schema::hasColumn('container_lolo', 'size')) $selectCols[] = 'container_lolo.size';
                    if (Schema::hasColumn('container_lolo', 'grade')) $selectCols[] = 'container_lolo.grade';
                    if (Schema::hasColumn('container_lolo', 'block')) $selectCols[] = 'container_lolo.block';
                    if ($hasTanggalShift) $selectCols[] = 'container_lolo.tanggal_shift';
                    if (Schema::hasColumn('container_lolo', 'tanggal')) $selectCols[] = 'container_lolo.tanggal';

                    $loloQuery = DB::table('container_lolo');
                    if (!$hasNumCol) {
                        $loloQuery->leftJoin('container_lolo_detail as cld', 'cld.lolo_id', '=', 'container_lolo.lolo_id')
                            ->leftJoin('container', 'container.container_id', '=', 'cld.container_id');
                    }
                    $loloRecs = $loloQuery
                        ->where('container_lolo.movement_type', 'Receiving')
                        ->orderBy("container_lolo.{$dateCol}", 'asc')
                        ->get($selectCols);

                    foreach ($loloRecs as $lr) {
                        $num = strtoupper(trim((string)$lr->container_number));
                        if ($num && !isset($recByNumber[$num])) {
                            $lr->tanggal = $lr->tanggal_shift ?? ($lr->tanggal ?? null);
                            $recByNumber[$num] = $lr;
                        }
                    }
                }

                $query = Container::with(['detail.sizeRelation', 'detail.gradeRelation', 'customer', 'grade'])
                    ->where('cy', '!=', 'inactive')
                    ->where(function($q) {
                        $q->whereNull('condition')
                          ->orWhere('condition', '!=', 'depot out');
                    });

                $dbContainers = $query->get();

                foreach ($dbContainers as $c) {
                    $rawStatus = $c->status ?? ($c->condition ?? 'empty');
                    if (!self::isEmptyStatus($rawStatus) && !self::isEmptyStatus($c->condition)) {
                        continue;
                    }

                    $detail = $c->detail;
                    $bd = $blockDetailByContainerId[(int)$c->container_id] ?? null;

                    // Tentukan blok murni dari tabel container_block_detail (berdasarkan container_id).
                    $blkCode = '';
                    $rowVal = null;
                    $slotVal = null;
                    $tierVal = null;

                    if ($bd && isset($blocksById[(int)$bd->container_block_id])) {
                        $blkCode = $blocksById[(int)$bd->container_block_id];
                        $rowVal = $bd->row;
                        $slotVal = $bd->slot;
                        $tierVal = $bd->tier;
                    }

                    if ($blkCode === '') {
                        continue;
                    }

                    $cNum = strtoupper(trim((string)$c->container_number));
                    $rec = $recByNumber[$cNum] ?? null;
                    $fifoVessel = $fifoVesselsByBlockCode[$blkCode] ?? null;
                    $plot = $plotsByBlockCode[$blkCode] ?? null;

                    // Tanggal bongkaran/receiving murni dari DB
                    $dischargeDate = null;
                    if ($fifoVessel && !empty($fifoVessel->discharge_date)) {
                        $dischargeDate = $fifoVessel->discharge_date->format('Y-m-d');
                    } elseif ($plot && !empty($plot->discharge_date)) {
                        $dischargeDate = $plot->discharge_date->format('Y-m-d');
                    } elseif ($rec && !empty($rec->tanggal)) {
                        $dischargeDate = $rec->tanggal;
                    } elseif ($c->created_at) {
                        $dischargeDate = $c->created_at->format('Y-m-d');
                    }

                    // Nama Kapal murni dari DB (setelan kapal FIFO blok, plot kapal, atau container_lolo) — tanpa dummy "Fleet"
                    $vesselName = '';
                    if ($fifoVessel && !empty($fifoVessel->vessel_name) && $fifoVessel->vessel_name !== '-') {
                        $voy = trim((string)($fifoVessel->voyage_number ?? ''));
                        $vesselName = $voy && $voy !== '-' ? ($fifoVessel->vessel_name . ' (' . $voy . ')') : $fifoVessel->vessel_name;
                    } elseif ($plot && !empty($plot->vessel_name) && $plot->vessel_name !== '-') {
                        $vesselName = $plot->vessel_name;
                    } elseif ($rec && !empty($rec->vessel) && $rec->vessel !== '-') {
                        $vesselName = $rec->vessel;
                    }

                    // Jika tidak ada kapal FIFO / plot / vessel sama sekali di blok & kontainer ini, jangan munculkan data dummy FIFO
                    if ($vesselName === '') {
                        continue;
                    }

                    $custName = $c->customer->name ?? '-';
                    $sizeName = $detail?->sizeRelation?->name ?? ($detail?->sizeRelation?->code ?? '-');
                    $gradeName = $detail?->gradeRelation?->container_grade_name ?? ($c->grade->container_grade_name ?? ($c->grade->name ?? '-'));

                    $containers->push([
                        'id' => $c->container_id,
                        'container_number' => $cNum,
                        'size' => $sizeName,
                        'grade' => $gradeName,
                        'status' => $c->condition ? ucfirst($c->condition) : 'Empty',
                        'customer' => $custName,
                        'customer_short_name' => $c->customer->short_name ?? '',
                        'block_code' => $blkCode,
                        'block_name' => 'Blok ' . $blkCode,
                        'row' => $rowVal ?? '-',
                        'slot' => $slotVal ?? '-',
                        'tier' => $tierVal ?? '-',
                        'vessel' => $vesselName,
                        'fifo_order' => $fifoVessel ? (int)$fifoVessel->fifo_order : 999,
                        'strictness_override' => $fifoVessel?->strictness ?? null,
                        'discharge_date' => $dischargeDate,
                        'discharge_timestamp' => $dischargeDate ? (strtotime($dischargeDate) ?: time()) : time(),
                    ]);
                }
            }
        } catch (\Throwable $e) {}

        // Filter customer jika disediakan
        if (!empty($customerFilter) && $customerFilter !== 'all' && $customerFilter !== '-') {
            $cFilterLower = strtolower(trim($customerFilter));
            $containers = $containers->filter(function($c) use ($cFilterLower) {
                return str_contains(strtolower($c['customer']), $cFilterLower) 
                    || str_contains(strtolower($c['customer_short_name'] ?? ''), $cFilterLower);
            });
        }

        return $containers->sortBy([
            ['fifo_order', 'asc'],
            ['discharge_timestamp', 'asc'],
        ])->values();
    }

    /**
     * Mengambil ringkasan antrean FIFO untuk seluruh yard/blok.
     * Mengelompokkan per Kapal & Blok berdasarkan tanggal bongkaran terlama.
     */
    public static function getYardFifoQueue(?string $customerFilter = null): array
    {
        $allEmpty = self::getActiveEmptyContainers($customerFilter);

        // Preload block FIFO settings
        $blocksSettings = [];
        if (Schema::hasTable('container_block')) {
            $blocks = ContainerBlock::all();
            foreach ($blocks as $b) {
                $code = strtoupper(trim((string)$b->block_code));
                $blocksSettings[$code] = $b;
            }
        }

        // Grouping berdasarkan kapal & blok
        $groups = [];
        foreach ($allEmpty as $item) {
            $blkCode = $item['block_code'];
            $blkSetting = $blocksSettings[$blkCode] ?? null;

            // Jika FIFO dinonaktifkan secara spesifik untuk blok ini, tandai
            $isFifoActive = $blkSetting ? (bool)$blkSetting->is_fifo_active : true;
            $priorityLevel = $blkSetting ? (int)($blkSetting->fifo_priority_level ?? 1) : 1;
            $strictness = $item['strictness_override'] ?? ($blkSetting ? ($blkSetting->fifo_strictness ?? 'STRICT') : 'STRICT');
            $bufferTolerance = $blkSetting ? (int)($blkSetting->fifo_buffer_tolerance ?? 0) : 0;
            $ruleMode = $blkSetting ? ($blkSetting->fifo_rule_mode ?? 'DISCHARGE_DATE') : 'DISCHARGE_DATE';
            $fifoOrder = (int)($item['fifo_order'] ?? 999);

            $groupKey = ($item['vessel'] ?: 'Unknown Vessel') . '___' . $item['block_code'];
            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = [
                    'group_key' => $groupKey,
                    'vessel_name' => $item['vessel'],
                    'block_code' => $item['block_code'],
                    'block_name' => $item['block_name'],
                    'discharge_date' => $item['discharge_date'],
                    'discharge_timestamp' => $item['discharge_timestamp'],
                    'discharge_date_formatted' => $item['discharge_date'] ? Carbon::parse($item['discharge_date'])->translatedFormat('d F Y') : '-',
                    'is_fifo_active' => $isFifoActive,
                    'fifo_priority_level' => $priorityLevel,
                    'fifo_order' => $fifoOrder,
                    'fifo_strictness' => $strictness,
                    'fifo_buffer_tolerance' => $bufferTolerance,
                    'fifo_rule_mode' => $ruleMode,
                    'total_empty' => 0,
                    'containers' => [],
                ];
            } else {
                $groups[$groupKey]['fifo_order'] = min($groups[$groupKey]['fifo_order'], $fifoOrder);
            }
            $groups[$groupKey]['total_empty']++;
            $groups[$groupKey]['containers'][] = $item;
        }

        // Urutkan grup:
        // Prioritas utama: yang memiliki is_fifo_active = true, diurutkan berdasarkan fifo_priority_level ASC, fifo_order ASC, lalu discharge_timestamp ASC
        $sortedGroups = collect(array_values($groups))->sort(function ($a, $b) {
            // Aktifkan FIFO didahulukan
            if ($a['is_fifo_active'] !== $b['is_fifo_active']) {
                return $a['is_fifo_active'] ? -1 : 1;
            }
            // Urutkan level prioritas blok (1 = paling prioritas)
            if ($a['fifo_priority_level'] !== $b['fifo_priority_level']) {
                return $a['fifo_priority_level'] <=> $b['fifo_priority_level'];
            }
            // Urutkan urutan kapal FIFO per blok (1 = paling prioritas)
            if (($a['fifo_order'] ?? 999) !== ($b['fifo_order'] ?? 999)) {
                return ($a['fifo_order'] ?? 999) <=> ($b['fifo_order'] ?? 999);
            }
            // Urutkan tanggal bongkaran (paling lama dulu)
            return $a['discharge_timestamp'] <=> $b['discharge_timestamp'];
        })->values()->all();

        // Cari grup prioritas aktif (yang is_fifo_active == true dan sisa box > buffer_tolerance)
        $priorityGroup = null;
        foreach ($sortedGroups as $g) {
            if ($g['is_fifo_active'] && $g['total_empty'] > ($g['fifo_buffer_tolerance'] ?? 0)) {
                $priorityGroup = $g;
                break;
            }
        }

        return [
            'total_empty_in_yard' => $allEmpty->count(),
            'priority_group' => $priorityGroup,
            'all_groups' => $sortedGroups,
            'priority_vessel' => $priorityGroup['vessel_name'] ?? null,
            'priority_block' => $priorityGroup['block_name'] ?? null,
            'priority_block_code' => $priorityGroup['block_code'] ?? null,
            'priority_date' => $priorityGroup['discharge_date'] ?? null,
            'priority_date_formatted' => $priorityGroup['discharge_date_formatted'] ?? null,
            'priority_remaining_count' => $priorityGroup['total_empty'] ?? 0,
            'priority_containers' => $priorityGroup['containers'] ?? [],
        ];
    }

    /**
     * Evaluasi aturan FIFO sebelum Gate Out / Delivery kontainer.
     *
     * Aturan:
     * - Hanya berlaku untuk pengambilan EMPTY / Available.
     * - Memperhatikan setelan FIFO tiap blok (is_fifo_active, strictness, buffer tolerance).
     * - Jika ada blok/kapal lama yang masih memiliki kontainer empty, pengambilan dari blok kapal baru
     *   TIDAK BISA DI-SUBMIT (atau Warning jika STRICTNESS = WARNING) dan memicu peringatan popup.
     */
    public static function evaluateDeliveryFifo(array $deliveryData): array
    {
        $outStatus = $deliveryData['status'] ?? 'Empty';
        $isEmpty = self::isEmptyStatus($outStatus);

        // Jika FCL (Full / Loaded), lewati aturan FIFO empty container
        if (!$isEmpty) {
            return [
                'allowed' => true,
                'is_empty' => false,
                'reason' => 'FCL_CARGO_EXEMPT',
                'title' => 'Pengeluaran Muatan Penuh (FCL)',
                'message' => 'Kontainer bermuatan penuh (FCL) mengikuti surat jalan B/L pengirim dan tidak terikat kuota antrean FIFO Empty Yard.',
            ];
        }

        // Cek Supervisor Emergency Override
        $isOverride = !empty($deliveryData['fifo_override']) || !empty($deliveryData['is_override']);
        $overrideReason = trim((string)($deliveryData['fifo_override_reason'] ?? ($deliveryData['override_reason'] ?? '')));

        if ($isOverride && !empty($overrideReason)) {
            return [
                'allowed' => true,
                'is_empty' => true,
                'is_override' => true,
                'override_reason' => $overrideReason,
                'reason' => 'SUPERVISOR_OVERRIDE',
                'title' => 'Otorisasi Khusus Supervisor Disetujui',
                'message' => "Pengambilan kontainer diizinkan dengan Otorisasi Supervisor Depo: '{$overrideReason}'.",
            ];
        }

        $candidateNum = strtoupper(trim((string)($deliveryData['container_number'] ?? '')));
        $candidateBlock = self::normalizeBlock($deliveryData['blok'] ?? ($deliveryData['block'] ?? ''));
        $candidateVessel = trim((string)($deliveryData['vessel'] ?? ''));
        $candidateCustomer = trim((string)($deliveryData['customer'] ?? ''));
        $candidateDate = $deliveryData['tanggal'] ?? date('Y-m-d');

        // Dapatkan antrean FIFO aktif di yard
        $queue = self::getYardFifoQueue($candidateCustomer ?: null);
        $priorityGroup = $queue['priority_group'] ?? null;

        // Cek setelan blok kandidat jika ada di database
        $candidateBlockSetting = null;
        if (Schema::hasTable('container_block') && !empty($candidateBlock)) {
            $candidateBlockSetting = ContainerBlock::where('block_code', $candidateBlock)->first();
        }

        // Jika blok kandidat secara eksplisit mematikan FIFO, beri kelonggaran
        if ($candidateBlockSetting && !$candidateBlockSetting->is_fifo_active) {
            return [
                'allowed' => true,
                'is_empty' => true,
                'reason' => 'BLOCK_FIFO_DISABLED',
                'title' => 'FIFO Non-Aktif pada Blok ' . $candidateBlock,
                'message' => "Aturan FIFO dinonaktifkan untuk {$candidateBlockSetting->name} sesuai setelan konfigurasi blok.",
            ];
        }

        // Jika tidak ada stok kontainer empty di yard sama sekali
        if (!$priorityGroup || $queue['total_empty_in_yard'] === 0) {
            return [
                'allowed' => true,
                'is_empty' => true,
                'reason' => 'YARD_EMPTY',
                'title' => 'Yard Siap Dipakai',
                'message' => 'Tidak ada konflik tumpukan FIFO di yard.',
            ];
        }

        // Cari tahu informasi spesifik kontainer kandidat dari stok yard jika ada
        $allEmpty = self::getActiveEmptyContainers();
        $matchedCandidate = $allEmpty->firstWhere('container_number', $candidateNum);

        if ($matchedCandidate) {
            $candidateBlock = $matchedCandidate['block_code'];
            if (empty($candidateVessel) || $candidateVessel === '-') {
                $candidateVessel = $matchedCandidate['vessel'];
            }
            $candidateTimestamp = $matchedCandidate['discharge_timestamp'];
            $candidateDate = $matchedCandidate['discharge_date'];
        } else {
            // Jika kontainer baru diketik manual, periksa dari setelan kapal FIFO atau plot blok yang dipilih
            $fifoVesselCfg = Schema::hasTable('container_block_fifo_vessels')
                ? ContainerBlockFifoVessel::where('is_active', true)
                    ->whereHas('block', function($q) use ($candidateBlock) {
                        $q->where('block_code', $candidateBlock);
                    })
                    ->orderBy('fifo_order', 'asc')
                    ->first()
                : null;

            $plot = ContainerBlockPlot::whereHas('block', function($q) use ($candidateBlock) {
                $q->where('block_code', $candidateBlock);
            })->orderBy('discharge_date', 'desc')->first();

            if ($fifoVesselCfg) {
                if (empty($candidateVessel) || $candidateVessel === '-') {
                    $candidateVessel = $fifoVesselCfg->vessel_name;
                }
                $cfgDate = $fifoVesselCfg->discharge_date ? $fifoVesselCfg->discharge_date->format('Y-m-d') : $candidateDate;
                $candidateTimestamp = strtotime($cfgDate) ?: time();
                $candidateDate = $cfgDate;
            } elseif ($plot) {
                if (empty($candidateVessel) || $candidateVessel === '-') {
                    $candidateVessel = $plot->vessel_name;
                }
                $candidateTimestamp = strtotime($plot->discharge_date ? $plot->discharge_date->format('Y-m-d') : $candidateDate);
                $candidateDate = $plot->discharge_date ? $plot->discharge_date->format('Y-m-d') : $candidateDate;
            } else {
                $candidateTimestamp = strtotime($candidateDate) ?: time();
            }
        }

        $priorityTimestamp = $priorityGroup['discharge_timestamp'];
        $priorityBlockCode = $priorityGroup['block_code'];
        $priorityVessel = $priorityGroup['vessel_name'];
        $priorityStrictness = $priorityGroup['fifo_strictness'] ?? 'STRICT';
        $priorityBuffer = (int)($priorityGroup['fifo_buffer_tolerance'] ?? 0);

        // Cek apakah kontainer yang hendak diambil berasal dari blok / kapal prioritas
        $isFromPriorityBlock = ($candidateBlock === $priorityBlockCode);
        $isFromPriorityVessel = (strcasecmp($candidateVessel, $priorityVessel) === 0);

        // Jika kandidat tanggalnya lebih baru (> priorityTimestamp) dan bloknya berbeda dengan blok prioritas:
        $isOlderAvailable = ($priorityTimestamp < $candidateTimestamp) || (!$isFromPriorityBlock && !$isFromPriorityVessel);

        // Jika sisa kontainer di blok prioritas masih di atas batas toleransi buffer
        if ($isOlderAvailable && ($priorityGroup['total_empty'] > $bufferTolerance = $priorityBuffer)) {
            // Format daftar kontainer rekomendasi dari blok lama
            $recommendedList = collect($priorityGroup['containers'] ?? [])->take(6)->map(function($c) {
                return [
                    'container_number' => $c['container_number'],
                    'size' => $c['size'],
                    'grade' => $c['grade'],
                    'block' => $c['block_name'],
                    'location' => $c['block_name'] . ' • Row ' . $c['row'] . ' • Tier ' . $c['tier'],
                    'vessel' => $c['vessel'],
                ];
            })->values()->all();

            $dateFormatted = $priorityGroup['discharge_date_formatted'];

            // Jika strictness adalah WARNING, izinkan tetapi sertakan data warning
            $isStrict = ($priorityStrictness === 'STRICT');

            return [
                'allowed' => !$isStrict,
                'is_warning_only' => !$isStrict,
                'reason' => 'FIFO_OLDER_VESSEL_NOT_EMPTY',
                'title' => $isStrict 
                    ? 'Pelanggaran Aturan FIFO Yard: Blok Kapal Lama Belum Habis!' 
                    : 'Peringatan FIFO Yard: Disarankan Habiskan Blok Kapal Lama Dahulu',
                'message' => "Pengambilan kontainer empty dari blok/kapal baru ({$candidateVessel} di Blok {$candidateBlock}) " . ($isStrict ? "TIDAK DIIZINKAN." : "memicu peringatan.") . " Tumpukan kontainer empty dari bongkaran kapal yang lebih lama ({$priorityVessel} di {$priorityGroup['block_name']}, bongkaran {$dateFormatted}) masih tersisa {$priorityGroup['total_empty']} box dan WAJIB dihabiskan terlebih dahulu sesuai SOP FIFO Depo.",
                'candidate' => [
                    'container_number' => $candidateNum ?: 'Kontainer yang dipilih',
                    'vessel' => $candidateVessel ?: 'Kapal Baru',
                    'block' => 'Blok ' . $candidateBlock,
                    'block_code' => $candidateBlock,
                    'discharge_date' => $candidateDate,
                    'discharge_date_formatted' => Carbon::parse($candidateDate)->translatedFormat('d F Y'),
                ],
                'older_vessel' => [
                    'vessel_name' => $priorityVessel,
                    'block_code' => $priorityGroup['block_code'],
                    'block_name' => $priorityGroup['block_name'],
                    'discharge_date' => $priorityGroup['discharge_date'],
                    'discharge_date_formatted' => $dateFormatted,
                    'remaining_count' => $priorityGroup['total_empty'],
                    'strictness' => $priorityStrictness,
                    'recommended_containers' => $recommendedList,
                ],
                'rule_summary' => [
                    'sop' => 'First-In, First-Out (FIFO) Empty Yard Stacking',
                    'required_action' => "Ambil kontainer dari {$priorityGroup['block_name']} ({$priorityVessel}) sampai habis sebelum membuka blok {$candidateBlock}.",
                ],
            ];
        }

        // Lolos evaluasi FIFO
        return [
            'allowed' => true,
            'is_empty' => true,
            'reason' => 'FIFO_COMPLIANT',
            'title' => 'Sesuai Aturan FIFO Yard',
            'message' => 'Kontainer ini memenuhi aturan FIFO (berasal dari bongkaran kapal prioritas tertua).',
            'priority_vessel' => $priorityVessel,
            'priority_block' => $priorityGroup['block_name'] ?? 'Yard Blok',
        ];
    }
}
