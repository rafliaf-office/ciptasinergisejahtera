<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\ContainerBlock;
use App\Models\ContainerYard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BlockController extends Controller
{
    /**
     * Get default block configuration definition exactly matching the Depo Layout
     */
    private function getDefaultBlockDefinitions(): array
    {
        return [
            ['block_code' => 'A', 'name' => 'Blok A', 'slots' => 3, 'rows' => 6, 'max_tier' => 4, 'total_capacity' => 72, 'color_theme' => 'amber', 'description' => 'Depo A - Blok A Stacking Empty Container (3 Slot × 6 Row, 4 Tier)'],
            ['block_code' => 'B', 'name' => 'Blok B', 'slots' => 7, 'rows' => 4, 'max_tier' => 4, 'total_capacity' => 96, 'color_theme' => 'amber', 'description' => 'Depo A - Blok B Stacking Empty Container (7 Slot × 4 Row, 4 Tier)'],
            ['block_code' => 'C', 'name' => 'Blok C', 'slots' => 3, 'rows' => 12, 'max_tier' => 4, 'total_capacity' => 144, 'color_theme' => 'amber', 'description' => 'Depo A - Blok C Stacking Empty Container (3 Slot × 12 Row, 4 Tier)'],
            ['block_code' => 'D', 'name' => 'Blok D', 'slots' => 4, 'rows' => 4, 'max_tier' => 4, 'total_capacity' => 48, 'color_theme' => 'amber', 'description' => 'Depo A - Blok D Stacking Empty Container (4 Slot bertingkat, 4 Tier)'],
            ['block_code' => 'E', 'name' => 'Blok E', 'slots' => 3, 'rows' => 6, 'max_tier' => 4, 'total_capacity' => 72, 'color_theme' => 'amber', 'description' => 'Depo A - Blok E (E1 & E2) Stacking Empty Container (3 Slot × 6 Row, 4 Tier)'],
            ['block_code' => 'F', 'name' => 'Blok F', 'slots' => 8, 'rows' => 6, 'max_tier' => 4, 'total_capacity' => 184, 'color_theme' => 'blue', 'description' => 'Depo B - Blok F Stacking Full Container (8 Slot × 6 Row, 4 Tier)'],
            ['block_code' => 'G', 'name' => 'Blok G', 'slots' => 5, 'rows' => 6, 'max_tier' => 4, 'total_capacity' => 120, 'color_theme' => 'blue', 'description' => 'Depo B - Blok G (G1 & G2) Stacking Full Container (5 Slot × 6 Row, 4 Tier)'],
            ['block_code' => 'H', 'name' => 'Blok H', 'slots' => 4, 'rows' => 6, 'max_tier' => 4, 'total_capacity' => 96, 'color_theme' => 'blue', 'description' => 'Depo B - Blok H Stacking Full Container dekat stuffing (4 Slot × 6 Row, 4 Tier)'],
            ['block_code' => 'I', 'name' => 'Blok I', 'slots' => 3, 'rows' => 4, 'max_tier' => 4, 'total_capacity' => 48, 'color_theme' => 'amber', 'description' => 'Depo B - Blok I Stacking Empty Container dekat washing repair (3 Slot × 4 Row, 4 Tier)'],
            ['block_code' => 'J', 'name' => 'Blok J', 'slots' => 10, 'rows' => 4, 'max_tier' => 4, 'total_capacity' => 160, 'color_theme' => 'amber', 'description' => 'Depo B - Blok J Stacking Empty Container jalur Gate Mirah (10 Slot × 4 Row, 4 Tier)'],
        ];
    }

    /**
     * Ensure container_yard and container_block tables are seeded with correct dimensions
     */
    private function getOrSeedBlocks()
    {
        if (Schema::hasTable('container_block')) {
            $existing = ContainerBlock::with('yard')->where('is_active', true)->orderBy('container_block_id')->get();
            if ($existing->isNotEmpty()) {
                return $existing;
            }

            // Seed container_yard Depo A & Depo B if missing
            $depoA = ContainerYard::firstOrCreate(
                ['yard_code' => 'DEPO_A'],
                [
                    'name' => 'Depo A',
                    'block_range' => 'Blok A s/d E',
                    'container_type' => 'EMPTY',
                    'total_area_m2' => '4,920 m²',
                    'dimension_info' => '60.0 Meter × 82.0 Meter',
                    'description' => 'Area Depo A sisi barat khusus penumpukan Empty Container (Blok A sampai Blok E) dengan kapasitas stacking Tier 1 s/d Tier 4.',
                    'is_active' => true,
                ]
            );

            $depoB = ContainerYard::firstOrCreate(
                ['yard_code' => 'DEPO_B'],
                [
                    'name' => 'Depo B',
                    'block_range' => 'Blok F s/d J',
                    'container_type' => 'FULL & EMPTY',
                    'total_area_m2' => '3,850 m²',
                    'dimension_info' => '102.0 Meter × 29.0 Meter',
                    'description' => 'Area Depo B sisi timur & gudang melayani Full Container (Blok F, G, H) dan Empty Container (Blok I, J) dengan jalur ke Gate Mirah.',
                    'is_active' => true,
                ]
            );

            $defaults = $this->getDefaultBlockDefinitions();
            foreach ($defaults as $b) {
                $yardId = $b['block_code'] <= 'E' ? ($depoA->container_yard_id ?? $depoA->id) : ($depoB->container_yard_id ?? $depoB->id);
                $categoryType = $b['block_code'] <= 'E' || in_array($b['block_code'], ['I', 'J']) ? 'EMPTY' : 'FULL';

                ContainerBlock::updateOrCreate(
                    ['block_code' => $b['block_code']],
                    [
                        'container_yard_id' => $yardId,
                        'name' => $b['name'],
                        'category_type' => $categoryType,
                        'slots' => $b['slots'],
                        'rows' => $b['rows'],
                        'ground_capacity' => $b['slots'] * $b['rows'],
                        'max_tier' => $b['max_tier'],
                        'total_capacity' => $b['total_capacity'],
                        'color_theme' => $b['color_theme'],
                        'description' => $b['description'],
                        'is_active' => true,
                    ]
                );
            }

            return ContainerBlock::with('yard')->where('is_active', true)->orderBy('container_block_id')->get();
        }

        return collect($this->getDefaultBlockDefinitions())->map(fn($item, $idx) => (object)array_merge($item, ['id' => $idx + 1]));
    }

    /**
     * Get active containers with details strictly from database
     */
    private function getActiveYardContainers()
    {
        if (!Schema::hasTable('container') || !Schema::hasTable('container_detail')) {
            return collect();
        }

        try {
            $records = \App\Models\Container::with(['customer', 'detail', 'grade'])
                ->whereHas('detail', function ($q) {
                    $q->whereNotNull('block')
                      ->where('block', '!=', '')
                      ->where('block', '!=', '-');
                })
                ->get();

            $active = [];
            foreach ($records as $dbc) {
                $rawCy = strtolower(trim((string)($dbc->cy ?? 'active')));
                $rawStatus = strtolower(trim((string)($dbc->status ?? '')));
                if ($rawCy === 'inactive' || in_array($rawStatus, ['out', 'tidak aktif', 'inactive', 'depot out', 'gate out'])) {
                    continue;
                }

                $detail = $dbc->detail;
                if (!$detail) {
                    continue;
                }

                $active[] = (object)[
                    'container_id' => $dbc->container_id,
                    'container_number' => $dbc->container_number,
                    'size' => $dbc->size ?: '-',
                    'status' => $dbc->status ?: '-',
                    'condition' => $dbc->condition ?: '-',
                    'cy' => $dbc->cy,
                    'customer_id' => $dbc->customer_id,
                    'customer_name' => $dbc->customer->name ?? ($dbc->ownership ?: '-'),
                    'container_detail_id' => $detail->container_detail_id,
                    'grade' => $dbc->grade->name ?? ($detail->grade ?: '-'),
                    'yard' => $detail->yard ?: '-',
                    'block' => $detail->block,
                    'row' => $detail->row,
                    'slot' => $detail->slot,
                    'tier' => $detail->tier,
                    'note' => $detail->note ?: '-',
                    'created_at' => $detail->created_at,
                    'updated_at' => $detail->updated_at,
                ];
            }

            return collect($active);
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Prepare unified Depo Block Data for both Overview and Tabs
     */
    private function prepareDepoBlockData(string $activeTab = 'all'): array
    {
        $rawBlocks = $this->getOrSeedBlocks();
        $containers = $this->getActiveYardContainers();
        $validBlockCodes = collect($rawBlocks)->map(fn($blk) => strtoupper((string)$blk->block_code))->values()->all();

        // Group containers by normalized block code from database
        $containersByBlock = [];
        foreach ($containers as $c) {
            $blockStr = strtoupper(trim((string)$c->block));
            $blockCode = '';
            if (preg_match('/\b([A-Z])\b/i', $blockStr, $m)) {
                $blockCode = strtoupper($m[1]);
            } elseif (preg_match('/BLOK\s*([A-Z])/i', $blockStr, $m)) {
                $blockCode = strtoupper($m[1]);
            }

            if ($blockCode && in_array($blockCode, $validBlockCodes)) {
                $row = (int)preg_replace('/[^0-9]/', '', (string)$c->row);
                $slot = (int)preg_replace('/[^0-9]/', '', (string)$c->slot);
                $tier = (int)preg_replace('/[^0-9]/', '', (string)$c->tier);

                $c->parsed_row = $row > 0 ? $row : null;
                $c->parsed_slot = $slot > 0 ? $slot : null;
                $c->parsed_tier = $tier > 0 ? $tier : (($row > 0 && $slot > 0) ? 1 : null);

                $containersByBlock[$blockCode][] = $c;
            }
        }

        $blocks = [];
        $totalDepoCapacity = 0;
        $totalDepoOccupied = 0;

        foreach ($rawBlocks as $b) {
            $code = strtoupper(trim((string)$b->block_code));
            $slots = max(1, (int)$b->slots);
            $rows = max(1, (int)$b->rows);
            $maxTier = max(1, (int)($b->max_tier ?: 4));
            $groundSlots = (int)($b->ground_capacity ?: ($slots * $rows));
            $totalCapacity = (int)($b->total_capacity ?: ($groundSlots * $maxTier));
            $totalDepoCapacity += $totalCapacity;

            $blockContainers = collect($containersByBlock[$code] ?? []);
            $occupiedCount = $blockContainers->count();
            $totalDepoOccupied += $occupiedCount;

            // 1. Overview 2D Grid
            $overviewGrid = [];
            for ($r = 1; $r <= $rows; $r++) {
                $overviewGrid[$r] = [];
                for ($s = 1; $s <= $slots; $s++) {
                    $cellContainers = $blockContainers->filter(function ($item) use ($r, $s) {
                        return $item->parsed_row === $r && $item->parsed_slot === $s;
                    })->values();

                    $isOccupied = $cellContainers->isNotEmpty();

                    $overviewGrid[$r][$s] = [
                        'row' => $r,
                        'slot' => $s,
                        'is_occupied' => $isOccupied,
                        'tier_count' => $cellContainers->count(),
                        'containers' => $cellContainers,
                        'color' => $isOccupied ? '#dc2626' : '#00a651',
                    ];
                }
            }

            // 2. Tiers Data (Tier 1..maxTier)
            $tiersData = [];
            for ($t = 1; $t <= $maxTier; $t++) {
                $tierGrid = [];
                $occupiedInTier = 0;

                for ($r = 1; $r <= $rows; $r++) {
                    $tierGrid[$r] = [];
                    for ($s = 1; $s <= $slots; $s++) {
                        $cMatch = $blockContainers->first(function ($item) use ($r, $s, $t) {
                            return $item->parsed_row === $r && $item->parsed_slot === $s && $item->parsed_tier === $t;
                        });

                        $isOccupied = ($cMatch !== null);
                        if ($isOccupied) {
                            $occupiedInTier++;
                        }

                        $tierGrid[$r][$s] = [
                            'row' => $r,
                            'slot' => $s,
                            'tier' => $t,
                            'is_occupied' => $isOccupied,
                            'container' => $cMatch,
                            'color' => $isOccupied ? '#dc2626' : '#00a651',
                        ];
                    }
                }

                $tiersData[$t] = [
                    'tier' => $t,
                    'name' => 'Tier ' . $t,
                    'grid' => $tierGrid,
                    'occupied_count' => $occupiedInTier,
                    'available_count' => max(0, $groundSlots - $occupiedInTier),
                    'occupancy_pct' => min(100, round(($occupiedInTier / max(1, $groundSlots)) * 100, 1)),
                ];
            }

            $count20 = $blockContainers->filter(fn($c) => str_contains($c->size ?? '', '20'))->count();
            $count40 = $blockContainers->filter(fn($c) => str_contains($c->size ?? '', '40'))->count();
            $count45 = $blockContainers->filter(fn($c) => str_contains($c->size ?? '', '45'))->count();

            $countAvailable = $blockContainers->filter(fn($c) => in_array(strtolower($c->status ?? ''), ['available', 'siap pakai', 'tersedia']))->count();
            $countEmpty = $blockContainers->filter(fn($c) => in_array(strtolower($c->status ?? ''), ['empty', 'stripping', 'kosong']))->count();
            $countFull = $blockContainers->filter(fn($c) => in_array(strtolower($c->status ?? ''), ['full', 'loaded', 'stuffing', 'muatan']))->count();
            $countRepair = $blockContainers->filter(fn($c) => in_array(strtolower($c->status ?? ''), ['repair', 'under repair', 'rusak']))->count();

            $blocks[$code] = [
                'id' => $b->id,
                'block_code' => $code,
                'name' => $b->name,
                'slots' => $slots,
                'rows' => $rows,
                'max_tier' => $maxTier,
                'total_capacity' => $totalCapacity,
                'ground_slots' => $groundSlots,
                'occupied_count' => $occupiedCount,
                'available_capacity' => max(0, $totalCapacity - $occupiedCount),
                'occupancy_pct' => min(100, round(($occupiedCount / max(1, $totalCapacity)) * 100, 1)),
                'grid' => $overviewGrid,
                'tiers_data' => $tiersData,
                'containers' => $blockContainers,
                'count20' => $count20,
                'count40' => $count40,
                'count45' => $count45,
                'countAvailable' => $countAvailable,
                'countEmpty' => $countEmpty,
                'countFull' => $countFull,
                'countRepair' => $countRepair,
            ];
        }

        $validTabs = array_merge(['all'], array_keys($blocks));
        if (!in_array($activeTab, $validTabs)) {
            $activeTab = 'all';
        }

        return [
            'title' => 'Cipta Sinergi Sejahtera - Blok',
            'blocks' => $blocks,
            'activeTab' => $activeTab,
            'totalDepoCapacity' => $totalDepoCapacity,
            'totalDepoOccupied' => $totalDepoOccupied,
            'totalDepoAvailable' => max(0, $totalDepoCapacity - $totalDepoOccupied),
        ];
    }

    /**
     * Display Blocks Page with Navtabs (Overview and Individual Blocks)
     */
    public function block(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $data = $this->prepareDepoBlockData($tab);
        return inertia_view('home.block.block', $data);
    }

    /**
     * Display Single Block Tab View
     */
    public function show_block(Request $request, $block = 'A')
    {
        $rawBlockKey = strtoupper(trim((string)$block));
        $blockKey = str_replace('BLOK', '', $rawBlockKey);
        $blockKey = trim($blockKey);

        $validBlocks = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
        if (Schema::hasTable('container_block')) {
            $dbCodes = ContainerBlock::where('is_active', true)->pluck('block_code')->map(fn($c) => strtoupper(trim((string)$c)))->toArray();
            if (!empty($dbCodes)) {
                $validBlocks = $dbCodes;
            }
        }

        if (!in_array($blockKey, $validBlocks)) {
            $blockKey = $validBlocks[0] ?? 'A';
        }

        $data = $this->prepareDepoBlockData($blockKey);
        return inertia_view('home.block.block', $data);
    }
}
