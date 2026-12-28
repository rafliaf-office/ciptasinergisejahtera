<?php

namespace App\Http\Controllers;

use App\Models\ContainerMlo;
use App\Models\ContainerWashing;
use App\Models\UserWashing;
use App\Services\ContainerDetailService;
use App\Services\ContainerTableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class TallyController extends Controller
{
    public function dashboard()
    {
        $now = now('Asia/Jakarta');
        $todayDate = $now->toDateString();
        $todayLabel = $now->format('d/m/Y');
        $currentUserId = Auth::id();

        $loloStats = [
            'total' => 0,
            'my_total' => 0,
            'receiving' => 0,
            'delivery' => 0,
            'relokasi' => 0,
            'out' => 0,
        ];

        $todayMyTasks = [];
        $todayActivities = [];

        if ($this->isDatabaseConnected() && Schema::hasTable('container_lolo')) {
            $movRows = DB::table('container_lolo')
                ->whereRaw('DATE(COALESCE(tanggal_shift, created_at)) = ?', [$todayDate])
                ->selectRaw("LOWER(TRIM(COALESCE(movement_type, ''))) as mov, COUNT(*) as total")
                ->groupByRaw("LOWER(TRIM(COALESCE(movement_type, '')))")
                ->get();

            foreach ($movRows as $mr) {
                $cnt = (int) $mr->total;
                $mov = (string) $mr->mov;
                $loloStats['total'] += $cnt;

                if (str_contains($mov, 'relokasi')) {
                    $loloStats['relokasi'] += $cnt;
                    $loloStats['out'] += $cnt;
                } elseif (str_contains($mov, 'delivery') || str_contains($mov, 'dlv') || str_contains($mov, 'out')) {
                    $loloStats['delivery'] += $cnt;
                    $loloStats['out'] += $cnt;
                } elseif (str_contains($mov, 'receiving') || str_contains($mov, 'rcv') || str_contains($mov, 'in')) {
                    $loloStats['receiving'] += $cnt;
                }
            }

            if ($currentUserId && Schema::hasColumn('container_lolo', 'user_id')) {
                $loloStats['my_total'] = (int) DB::table('container_lolo')
                    ->whereRaw('DATE(COALESCE(tanggal_shift, created_at)) = ?', [$todayDate])
                    ->where('user_id', $currentUserId)
                    ->count();

                $todayMyTasks = $this->fetchLoloList($todayDate, (int) $currentUserId, 20);
            }

            $todayActivities = $this->fetchLoloList($todayDate, null, 25);
        }

        [$yardStats, $blocks] = $this->fetchYardSummary();

        return Inertia::render('Tally/Dashboard', [
            'title' => 'Dashboard Tally | PT. Cipta Sinergi Sejahtera',
            'todayLabel' => $todayLabel,
            'loloStats' => $loloStats,
            'todayMyTasks' => $todayMyTasks,
            'todayActivities' => $todayActivities,
            'yardStats' => $yardStats,
            'blocks' => $blocks,
        ]);
    }

    private function isDatabaseConnected(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function fetchLoloList(string $todayDate, ?int $onlyUserId = null, int $limit = 20): array
    {
        $query = DB::table('container_lolo as cl')
            ->whereRaw('DATE(COALESCE(cl.tanggal_shift, cl.created_at)) = ?', [$todayDate]);

        if ($onlyUserId !== null && Schema::hasColumn('container_lolo', 'user_id')) {
            $query->where('cl.user_id', $onlyUserId);
        }

        $selects = [
            'cl.lolo_id',
            'cl.tanggal_shift',
            'cl.movement_type',
            'cl.created_at',
        ];

        foreach (['shift', 'jam_in_out', 'nomor_polisi', 'vessel', 'staff'] as $col) {
            if (Schema::hasColumn('container_lolo', $col)) {
                $selects[] = "cl.{$col}";
            }
        }

        if (Schema::hasTable('customer') && Schema::hasColumn('container_lolo', 'customer_id')) {
            $query->leftJoin('customer as cust', 'cust.customer_id', '=', 'cl.customer_id');
            $selects[] = 'cust.short_name as customer_short_name';
            $selects[] = 'cust.name as customer_name';
        }

        if (Schema::hasTable('users') && Schema::hasColumn('container_lolo', 'user_id')) {
            $query->leftJoin('users as u', 'u.user_id', '=', 'cl.user_id');
            $selects[] = 'u.name as tally_user_name';
        }

        $rows = $query
            ->select($selects)
            ->orderByDesc('cl.lolo_id')
            ->limit($limit)
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $loloIds = $rows->pluck('lolo_id')->map(static fn ($id) => (int) $id)->all();
        $detailMap = [];

        if (Schema::hasTable('container_lolo_detail') && Schema::hasTable('container')) {
            $dq = DB::table('container_lolo_detail as d')
                ->join('container as c', 'c.container_id', '=', 'd.container_id')
                ->whereIn('d.lolo_id', $loloIds);

            $dSelects = [
                'd.lolo_id',
                'c.container_number',
            ];

            if (Schema::hasTable('container_detail') && Schema::hasTable('container_size') && Schema::hasColumn('container_detail', 'container_size_id')) {
                $dq->leftJoin('container_detail as cd', 'cd.container_id', '=', 'c.container_id')
                    ->leftJoin('container_size as cs', 'cs.container_size_id', '=', 'cd.container_size_id');
                $dSelects[] = 'cs.code as size_code';
            }

            foreach ($dq->select($dSelects)->orderBy('d.lolo_detail_id')->get() as $dr) {
                $lid = (int) $dr->lolo_id;
                $cNum = trim((string) ($dr->container_number ?? ''));
                if ($cNum !== '') {
                    $detailMap[$lid]['numbers'][] = $cNum;
                }
                if (!empty($dr->size_code)) {
                    $detailMap[$lid]['sizes'][] = (string) $dr->size_code;
                }
            }
        }

        return $rows->map(static function ($r) use ($detailMap) {
            $lid = (int) $r->lolo_id;
            $d = $detailMap[$lid] ?? ['numbers' => [], 'sizes' => []];
            $nums = array_values(array_unique(array_filter($d['numbers'] ?? [])));
            $sizes = array_values(array_unique(array_filter($d['sizes'] ?? [])));
            $dateRaw = $r->tanggal_shift ?: $r->created_at;
            $dateLabel = $dateRaw ? date('d/m/Y', strtotime((string) $dateRaw)) : '-';
            $customer = trim((string) (($r->customer_short_name ?? '') ?: ($r->customer_name ?? '')));
            $tallyName = trim((string) (($r->tally_user_name ?? '') ?: ($r->staff ?? '')));

            return [
                'lolo_id' => $lid,
                'container_number' => !empty($nums) ? implode(', ', $nums) : '-',
                'movement_type' => trim((string) ($r->movement_type ?? '-')) ?: '-',
                'shift' => trim((string) ($r->shift ?? '-')) ?: '-',
                'jam_in_out' => trim((string) ($r->jam_in_out ?? '-')) ?: '-',
                'nomor_polisi' => trim((string) ($r->nomor_polisi ?? '-')) ?: '-',
                'vessel' => trim((string) ($r->vessel ?? '-')) ?: '-',
                'customer' => $customer !== '' ? $customer : '-',
                'size' => !empty($sizes) ? implode(', ', $sizes) : '-',
                'tally_name' => $tallyName !== '' ? $tallyName : '-',
                'tanggal' => $dateLabel,
            ];
        })->values()->all();
    }

    private function fetchYardSummary(): array
    {
        $yardStats = [
            'total_blocks' => 0,
            'total_capacity' => 0,
            'total_occupied' => 0,
            'available_capacity' => 0,
            'occupancy_pct' => 0,
        ];
        $blocks = [];

        if (!$this->isDatabaseConnected() || !Schema::hasTable('container_block')) {
            return [$yardStats, $blocks];
        }

        $blockQuery = DB::table('container_block as cb')
            ->where('cb.is_active', true);

        $selects = [
            'cb.container_block_id',
            'cb.block_code',
            'cb.name',
            'cb.category_type',
            'cb.total_capacity',
        ];

        if (Schema::hasTable('container_yard')) {
            $blockQuery->leftJoin('container_yard as cy', 'cy.container_yard_id', '=', 'cb.container_yard_id');
            $selects[] = 'cy.name as yard_name';
        }

        $blockRows = $blockQuery
            ->select($selects)
            ->orderBy('cb.block_code')
            ->get();

        $occupiedByBlock = [];
        if (Schema::hasTable('container_block_detail') && Schema::hasTable('container')) {
            $occRows = DB::table('container_block_detail as cbd')
                ->join('container as c', 'c.container_id', '=', 'cbd.container_id')
                ->whereRaw("LOWER(TRIM(COALESCE(c.cy, 'active'))) != 'inactive'")
                ->selectRaw('cbd.container_block_id, COUNT(*) as total')
                ->groupBy('cbd.container_block_id')
                ->get();

            foreach ($occRows as $or) {
                $occupiedByBlock[(int) $or->container_block_id] = (int) $or->total;
            }
        }

        foreach ($blockRows as $br) {
            $bid = (int) $br->container_block_id;
            $code = strtoupper(trim((string) ($br->block_code ?? '')));
            $cap = max(0, (int) ($br->total_capacity ?? 0));
            $occ = (int) ($occupiedByBlock[$bid] ?? 0);
            $pct = $cap > 0 ? min(100, (int) round(($occ / $cap) * 100)) : 0;

            $yardStats['total_blocks']++;
            $yardStats['total_capacity'] += $cap;
            $yardStats['total_occupied'] += $occ;

            $blocks[] = [
                'block_code' => $code,
                'name' => trim((string) ($br->name ?? '')) ?: ('Blok ' . $code),
                'yard_name' => trim((string) ($br->yard_name ?? '')) ?: ($code <= 'E' ? 'Depo A' : 'Depo B'),
                'category_type' => strtoupper(trim((string) ($br->category_type ?? 'EMPTY'))) ?: 'EMPTY',
                'occupied' => $occ,
                'max_capacity' => $cap,
                'occupancy_pct' => $pct,
            ];
        }

        $yardStats['available_capacity'] = max(0, $yardStats['total_capacity'] - $yardStats['total_occupied']);
        $yardStats['occupancy_pct'] = $yardStats['total_capacity'] > 0
            ? min(100, (int) round(($yardStats['total_occupied'] / $yardStats['total_capacity']) * 100))
            : 0;

        return [$yardStats, $blocks];
    }

    // =========================================================================
    // MASTER DATA: KONTAINER & KOMODITI
    // =========================================================================

    public function container()
    {
        $result = $this->queryContainerTable('', '', 10, 1);

        return Inertia::render('Tally/Container', [
            'title' => 'Master Data Kontainer | Tally - Cipta Sinergi Sejahtera',
            'records' => $result['records'],
            'counts' => $result['counts'],
            'filterOptions' => ContainerTableService::getFilterOptions(),
        ]);
    }

    public function containerData(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $cyFilter = strtolower(trim((string) $request->input('cy', '')));
        if (!in_array($cyFilter, ['active', 'inactive'], true)) {
            $cyFilter = '';
        }
        $filters = [
            'customer_id' => (int) $request->input('customer_id', 0),
            'ownership_id' => (int) $request->input('ownership_id', 0),
            'grade_id' => (int) $request->input('grade_id', 0),
            'category_id' => (int) $request->input('category_id', 0),
            'mlo_id' => (int) $request->input('mlo_id', 0),
        ];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }
        $page = max(1, (int) $request->input('page', 1));

        return response()->json(
            $this->queryContainerTable($search, $cyFilter, $perPage, $page, $filters)
        );
    }

    private function queryContainerTable(string $search, string $cyFilter, int $perPage, int $page, array $filters = []): array
    {
        return ContainerTableService::query($search, $cyFilter, $perPage, $page, true, $filters);
    }

    private function resolveKomoditiTable(): ?string
    {
        if (!$this->isDatabaseConnected()) {
            return null;
        }
        if (Schema::hasTable('commodities')) {
            return 'commodities';
        }
        if (Schema::hasTable('komoditi')) {
            return 'komoditi';
        }
        return null;
    }

    private function resolveKomoditiColumns(?string $table = null): array
    {
        $table = $table ?? $this->resolveKomoditiTable();
        if (!$table || !$this->isDatabaseConnected()) {
            return ['pk' => 'id', 'code' => 'code', 'name' => 'name', 'desc' => 'description', 'active' => 'is_active'];
        }
        $cols = Schema::getColumnListing($table);
        $pick = static function (array $candidates) use ($cols) {
            foreach ($candidates as $c) {
                if (in_array($c, $cols, true)) {
                    return $c;
                }
            }
            return null;
        };

        return [
            'pk' => $pick(['id', 'commodity_id', 'komoditi_id']) ?? 'id',
            'code' => $pick(['code', 'kode', 'commodity_code', 'kode_komoditi']),
            'name' => $pick(['name', 'nama', 'commodity_name', 'nama_komoditi', 'komoditi']) ?? 'name',
            'desc' => $pick(['description', 'keterangan', 'note', 'catatan']),
            'active' => $pick(['is_active', 'status', 'active']),
        ];
    }

    public function komoditi()
    {
        $items = [];
        $table = $this->resolveKomoditiTable();
        if ($table) {
            $kCols = $this->resolveKomoditiColumns($table);
            $query = DB::table($table);
            if (Schema::hasTable('customer') && Schema::hasColumn($table, 'customer_id')) {
                $query->leftJoin('customer as cust', "{$table}.customer_id", '=', 'cust.customer_id')
                    ->select("{$table}.*", 'cust.name as customer_name');
            }
            $rows = $query->orderBy("{$table}.{$kCols['pk']}", 'desc')->get();

            foreach ($rows as $row) {
                $arr = (array) $row;
                $activeRaw = $kCols['active'] ? ($arr[$kCols['active']] ?? true) : true;
                $isActive = is_bool($activeRaw)
                    ? $activeRaw
                    : !in_array(strtolower(trim((string) $activeRaw)), ['0', 'false', 'inactive', 'nonaktif', 'tidak aktif'], true);

                $rawDesc = $kCols['desc'] ? (string) ($arr[$kCols['desc']] ?? '') : '';
                $cleanDesc = trim((string) preg_replace('/^nilai asal:\s*/i', '', $rawDesc));

                $items[] = [
                    'id' => $arr[$kCols['pk']] ?? null,
                    'customer_name' => !empty($arr['customer_name']) ? (string) $arr['customer_name'] : '-',
                    'kode' => $kCols['code'] ? (string) ($arr[$kCols['code']] ?? '') : '',
                    'nama' => (string) ($arr[$kCols['name']] ?? '-'),
                    'keterangan' => $cleanDesc,
                    'is_active' => $isActive,
                ];
            }
        }

        return Inertia::render('Tally/Komoditi', [
            'title' => 'Master Data Komoditi | Tally - Cipta Sinergi Sejahtera',
            'komoditis' => $items,
        ]);
    }

    // =========================================================================
    // KONTAINER: CONTAINER WASHING
    // =========================================================================

    public function washing()
    {
        $washingRows = [];
        $picOptions = [];

        if ($this->isDatabaseConnected()) {
            try {
                if (Schema::hasTable('container_washing')) {
                    $washings = ContainerWashing::with([
                        'container.customer',
                        'container.detail.sizeRelation',
                        'picWashing.user',
                        'files',
                    ])
                        ->orderByDesc('container_washing_id')
                        ->get();

                    $washingRows = $washings
                        ->map(fn (ContainerWashing $item) => $this->formatWashingRecord($item))
                        ->values()
                        ->all();
                }

                if (Schema::hasTable('user_washing')) {
                    $picOptions = UserWashing::with('user')
                        ->orderByDesc('user_washing_id')
                        ->get()
                        ->map(static fn (UserWashing $w) => [
                            'user_washing_id' => (int) $w->user_washing_id,
                            'user_id' => (int) $w->user_id,
                            'name' => (string) ($w->user?->name ?? ('User #' . $w->user_id)),
                            'email' => (string) ($w->user?->email ?? '-'),
                        ])
                        ->values()
                        ->all();
                }
            } catch (\Throwable $e) {
                $washingRows = [];
                $picOptions = [];
            }
        }

        $now = now('Asia/Jakarta');

        return Inertia::render('Tally/ContainerWashing', [
            'title' => 'Container Washing | Tally - Cipta Sinergi Sejahtera',
            'washingRows' => $washingRows,
            'picOptions' => $picOptions,
            'defaultStartDate' => $now->copy()->startOfMonth()->toDateString(),
            'defaultEndDate' => $now->copy()->endOfMonth()->toDateString(),
        ]);
    }

    public function washingShow($id)
    {
        if (!$this->isDatabaseConnected() || !Schema::hasTable('container_washing')) {
            return redirect()->route('tally.container_washing')
                ->with('error', 'Data Container Washing tidak ditemukan.');
        }

        $washing = ContainerWashing::with([
            'container.customer',
            'container.detail.sizeRelation',
            'picWashing.user',
            'files',
        ])->find($id);

        if (!$washing) {
            return redirect()->route('tally.container_washing')
                ->with('error', 'Data Container Washing tidak ditemukan.');
        }

        return Inertia::render('Tally/ContainerWashingShow', [
            'title' => 'Detail Container Washing #' . $washing->container_washing_id . ' | Tally - Cipta Sinergi Sejahtera',
            'washing' => $this->formatWashingRecord($washing),
        ]);
    }

    private function formatWashingRecord(ContainerWashing $washing): array
    {
        $c = $washing->container;
        $cNum = $c?->container_number ?? ('Container #' . $washing->container_id);
        $cSize = $c?->detail?->sizeRelation?->code ?? ($c?->size ?? '-');
        $cCust = $c?->customer?->name ?? ($c?->customer_name ?? '-');
        $cCond = $c?->condition ?? ($c?->status ?? '-');

        $pic = $washing->picWashing?->user;
        $picName = $pic?->name ?? ('Team #' . $washing->pic_washing_id);
        $picEmail = $pic?->email ?? '-';
        $picInitials = collect(explode(' ', $picName))
            ->filter()
            ->take(2)
            ->map(static fn ($w) => strtoupper(substr($w, 0, 1)))
            ->implode('') ?: 'PW';

        $mappedFiles = $washing->relationLoaded('files') && $washing->files
            ? $washing->files->map(static function ($f) {
                $isPdf = str_contains(strtolower((string) $f->mime_type), 'pdf')
                    || str_ends_with(strtolower((string) $f->file_path), '.pdf');
                $bytes = (int) ($f->file_size ?? 0);
                $sizeLabel = $bytes >= 1048576
                    ? number_format($bytes / 1048576, 2) . ' MB'
                    : ($bytes >= 1024 ? number_format($bytes / 1024, 1) . ' KB' : $bytes . ' B');

                return [
                    'id' => (int) $f->container_washing_file_id,
                    'stage' => (string) ($f->stage ?? 'before'),
                    'original_name' => (string) ($f->original_name ?? 'File'),
                    'file_path' => (string) ($f->file_path ?? ''),
                    'url' => asset($f->file_path),
                    'is_pdf' => $isPdf,
                    'file_size_label' => $sizeLabel,
                    'created_at_display' => $f->created_at ? $f->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-',
                ];
            })->values()->all()
            : [];

        $tw = strtolower((string) ($washing->type_washing ?? ''));
        $tc = strtolower((string) ($washing->type_cleaning ?? ''));

        return [
            'container_washing_id' => (int) $washing->container_washing_id,
            'container_id' => (int) $washing->container_id,
            'customer_id' => (int) ($c?->customer_id ?? 0),
            'pic_washing_id' => (int) $washing->pic_washing_id,
            'container_number' => (string) $cNum,
            'size' => (string) $cSize,
            'container_size' => (string) $cSize,
            'customer' => (string) $cCust,
            'container_customer' => (string) $cCust,
            'container_condition' => (string) $cCond,
            'pic_name' => (string) $picName,
            'pic_email' => (string) $picEmail,
            'pic_initials' => (string) $picInitials,
            'type_washing' => $tw,
            'type_cleaning' => $tc,
            'washing_date_display' => $washing->washing_date
                ? \Carbon\Carbon::parse($washing->washing_date)->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'
                : '-',
            'washing_date_iso' => $washing->washing_date
                ? \Carbon\Carbon::parse($washing->washing_date)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s')
                : '',
            'created_at_display' => $washing->created_at
                ? \Carbon\Carbon::parse($washing->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'
                : '-',
            'updated_at_display' => $washing->updated_at
                ? \Carbon\Carbon::parse($washing->updated_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'
                : '-',
            'files' => $mappedFiles,
        ];
    }

    public function containerMlo()
    {
        $items = [];
        if ($this->isDatabaseConnected() && Schema::hasTable('container_mlo')) {
            $items = ContainerMlo::orderByDesc('mlo_id')
                ->get()
                ->map(function (ContainerMlo $row) {
                    return [
                        'mlo_id' => (int) $row->mlo_id,
                        'mlo_slug' => (string) ($row->mlo_slug ?? ''),
                        'mlo_name' => (string) ($row->mlo_name ?? ''),
                        'mlo_second_name' => (string) ($row->mlo_second_name ?? ''),
                        'mlo_full_name' => (string) ($row->mlo_full_name ?? ''),
                        'created_at_label' => $row->created_at
                            ? \Carbon\Carbon::parse($row->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i')
                            : '-',
                        'updated_at_label' => $row->updated_at
                            ? \Carbon\Carbon::parse($row->updated_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i')
                            : '-',
                    ];
                })
                ->values()
                ->all();
        }

        return Inertia::render('Tally/ContainerMlo', [
            'title' => 'Kontainer MLO | Tally - Cipta Sinergi Sejahtera',
            'items' => $items,
        ]);
    }

    public function containerDetail($id)
    {
        $payload = ContainerDetailService::buildPayload($id, false);
        if (!$payload) {
            return redirect()->route('tally.container')->with('error', 'Data kontainer tidak ditemukan!');
        }

        return Inertia::render('Tally/ContainerDetail', array_merge($payload, [
            'title' => 'Kontainer - ' . $payload['item']['container_number'] . ' | Tally - Cipta Sinergi Sejahtera',
        ]));
    }
}
