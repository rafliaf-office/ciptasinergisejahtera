<?php

namespace App\Http\Controllers;

use App\Models\ContainerCategory;
use App\Models\ContainerGrade;
use App\Models\ContainerMlo;
use App\Models\ContainerSize;
use App\Models\ContainerWashing;
use App\Services\ContainerDetailService;
use App\Services\ContainerTableService;
use App\Services\GateApprovalService;
use App\Services\MaritimeTelemetryService;
use App\Services\TrashService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class GateController extends SuperController
{
    protected string $loloRoutePrefix = 'gate';
    protected string $loloPagePrefix = 'Gate';

    protected function loloRouteName(string $action = 'index'): string
    {
        return match ($action) {
            'eir' => 'gate.container_lolo_eir',
            'surat_jalan' => 'gate.container_lolo_surat_jalan',
            default => 'gate.container_lolo',
        };
    }

    protected function reportContext(): array
    {
        return [
            'role' => 'gate',
            'titleSuffix' => 'Admin Gate - Cipta Sinergi Sejahtera',
            'routePrefix' => 'gate.',
            'shiftRoute' => 'gate.lolo.report',
            'shiftExportRoute' => 'gate.lolo.report.export',
            'sessionPrefix' => 'gate_report_',
            'urls' => [
                'reports' => '/gate/reports',
                'shift' => '/gate/lolo/report',
                'shiftExport' => '/gate/lolo/report/export',
                'vessel' => '/gate/reports/vessel',
                'vesselData' => '/gate/reports/vessel/data',
                'vesselDetail' => '/gate/reports/vessel/detail',
                'vesselDetailData' => '/gate/reports/vessel/detail/data',
                'vesselDetailExport' => '/gate/reports/vessel/detail/export',
                'vesselExport' => '/gate/reports/vessel/export',
                'mlo' => '/gate/reports/mlo',
                'mloData' => '/gate/reports/mlo/data',
                'mloDetail' => '/gate/reports/mlo/detail',
                'mloDetailData' => '/gate/reports/mlo/detail/data',
                'mloDetailExport' => '/gate/reports/mlo/detail/export',
                'mloExport' => '/gate/reports/mlo/export',
                'earlyStack' => '/gate/reports/early-stack-full',
                'earlyStackData' => '/gate/reports/early-stack-full/data',
                'earlyStackDetail' => '/gate/reports/early-stack-full/detail',
                'earlyStackDetailData' => '/gate/reports/early-stack-full/detail/data',
                'earlyStackDetailExport' => '/gate/reports/early-stack-full/detail/export',
                'earlyStackExport' => '/gate/reports/early-stack-full/export',
                'loloIndex' => '/gate/lolo',
                'loloDetailBase' => '/gate/lolo',
                'containerDetailBase' => '/gate/master-data/container',
                'yard' => '/gate/container/yard',
                'customer' => null,
                'financeDashboard' => null,
                'financeInvoices' => null,
            ],
        ];
    }

    public function dashboard()
    {
        $kpi = $this->getContainerKpi(null, null, null);
        $blocks = array_values($this->getYardBlocksMeta());

        $loloStats = [
            'total' => 0,
            'receiving' => 0,
            'delivery' => 0,
            'relokasi' => 0,
            'out' => 0,
        ];

        $todayDate = now()->toDateString();
        $todayLabel = now()->format('d/m/Y');
        $todayReceiving = [];
        $todayDelivery = [];
        $todayRelokasi = [];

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

            $todayReceiving = $this->fetchTodayLoloList($todayDate, 'receiving');
            $todayDelivery = $this->fetchTodayLoloList($todayDate, 'delivery');
            $todayRelokasi = $this->fetchTodayLoloList($todayDate, 'relokasi');
        }

        $maritimeTelemetry = app(MaritimeTelemetryService::class)->getTelemetrySnapshot();

        return Inertia::render('Gate/Dashboard', [
            'title' => 'Dashboard Gate | PT. Cipta Sinergi Sejahtera',
            'kpi' => $kpi,
            'loloStats' => $loloStats,
            'todayLabel' => $todayLabel,
            'todayReceiving' => $todayReceiving,
            'todayDelivery' => $todayDelivery,
            'todayRelokasi' => $todayRelokasi,
            'blocks' => $blocks,
            'maritimeTelemetry' => $maritimeTelemetry,
        ]);
    }

    private function fetchTodayLoloList(string $todayDate, string $movementKey): array
    {
        $query = DB::table('container_lolo as cl')
            ->whereRaw('DATE(COALESCE(cl.tanggal_shift, cl.created_at)) = ?', [$todayDate]);

        if ($movementKey === 'relokasi') {
            $query->whereRaw("LOWER(COALESCE(cl.movement_type, '')) LIKE '%relokasi%'");
        } elseif ($movementKey === 'delivery') {
            $query->whereRaw("LOWER(COALESCE(cl.movement_type, '')) LIKE '%delivery%'");
        } else {
            $query->whereRaw("LOWER(COALESCE(cl.movement_type, '')) LIKE '%receiving%'");
        }

        $selects = [
            'cl.lolo_id',
            'cl.tanggal_shift',
            'cl.jam_in_out',
            'cl.shift',
            'cl.movement_type',
            'cl.created_at',
        ];

        $hasCustomer = Schema::hasTable('customer') && Schema::hasColumn('container_lolo', 'customer_id');
        if ($hasCustomer) {
            $query->leftJoin('customer as cust', 'cust.customer_id', '=', 'cl.customer_id');
            $selects[] = 'cust.short_name as customer_short_name';
            $selects[] = 'cust.name as customer_name';
        }

        $rows = $query
            ->select($selects)
            ->orderByDesc('cl.lolo_id')
            ->limit(20)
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
                'd.status',
            ];
            if (Schema::hasTable('container_detail') && Schema::hasTable('container_size')) {
                $dq->leftJoin('container_detail as cd', 'cd.container_id', '=', 'c.container_id')
                    ->leftJoin('container_size as cs', 'cs.container_size_id', '=', 'cd.container_size_id');
                $dSelects[] = 'cs.code as size_code';
            }

            foreach ($dq->select($dSelects)->orderBy('d.lolo_detail_id')->get() as $dr) {
                $lid = (int) $dr->lolo_id;
                $detailMap[$lid]['numbers'][] = (string) ($dr->container_number ?? '');
                if (!empty($dr->size_code)) {
                    $detailMap[$lid]['sizes'][] = (string) $dr->size_code;
                }
                if (!empty($dr->status)) {
                    $detailMap[$lid]['statuses'][] = (string) $dr->status;
                }
            }
        }

        return $rows->map(static function ($r) use ($detailMap) {
            $lid = (int) $r->lolo_id;
            $d = $detailMap[$lid] ?? ['numbers' => [], 'sizes' => [], 'statuses' => []];
            $nums = array_values(array_filter($d['numbers'] ?? []));
            $sizes = array_values(array_unique(array_filter($d['sizes'] ?? [])));
            $dateRaw = $r->tanggal_shift ?: $r->created_at;
            $dateLabel = $dateRaw ? date('d/m/Y', strtotime((string) $dateRaw)) : '-';
            $jam = trim((string) ($r->jam_in_out ?? ''));

            return [
                'lolo_id' => $lid,
                'container_number' => !empty($nums) ? implode(', ', $nums) : '-',
                'customer' => (string) (($r->customer_short_name ?? '') ?: ($r->customer_name ?? '-')),
                'size' => !empty($sizes) ? implode(', ', $sizes) : '-',
                'tanggal' => $jam !== '' ? "{$dateLabel} • {$jam}" : $dateLabel,
                'shift' => (string) ($r->shift ?? '-'),
                'status' => !empty($d['statuses']) ? implode(', ', array_unique($d['statuses'])) : '-',
            ];
        })->all();
    }

    public function container()
    {
        $result = $this->queryGateContainerTable('', '', 10, 1);

        return Inertia::render('Gate/Container', [
            'title' => 'Master Container | Gate - Cipta Sinergi Sejahtera',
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
            $this->queryGateContainerTable($search, $cyFilter, $perPage, $page, $filters)
        );
    }

    private function queryGateContainerTable(string $search, string $cyFilter, int $perPage, int $page, array $filters = []): array
    {
        return ContainerTableService::query($search, $cyFilter, $perPage, $page, true, $filters);
    }

    public function receiving()
    {
        $receivingRecords = $this->getReceivingRecords('all', null, '', '') ?? [];
        $kpi = $this->getContainerKpi(null, $receivingRecords, null);

        return Inertia::render('Gate/Receiving', [
            'title' => 'Receiving (Gate-In) | Gate - Cipta Sinergi Sejahtera',
            'records' => array_values($receivingRecords),
            'kpi' => $kpi,
        ]);
    }

    public function receivingCreate()
    {
        $customersList = $this->getCustomersList() ?? [];
        $sizes = $this->isDatabaseConnected()
            ? ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_size_id', 'code', 'name'])->toArray()
            : [];
        $grades = $this->isDatabaseConnected()
            ? ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_grade_id', 'name'])->toArray()
            : [];

        return Inertia::render('Gate/ReceivingCreate', [
            'title' => 'Input Receiving (Gate-In) | Gate - Cipta Sinergi Sejahtera',
            'customersList' => $customersList,
            'sizes' => $sizes,
            'grades' => $grades,
        ]);
    }

    public function receivingStore(Request $request)
    {
        parent::container_receiving_store($request);

        return redirect()
            ->route('gate.container_receiving')
            ->with('success', 'Data Receiving (Gate-In) berhasil dicatat!');
    }

    public function delivery()
    {
        $deliveryRecords = $this->getDeliveryRecords('all', null, '', '') ?? [];
        $kpi = $this->getContainerKpi(null, null, $deliveryRecords);

        return Inertia::render('Gate/Delivery', [
            'title' => 'Delivery (Gate-Out) | Gate - Cipta Sinergi Sejahtera',
            'records' => array_values($deliveryRecords),
            'kpi' => $kpi,
        ]);
    }

    public function deliveryCreate()
    {
        $customersList = $this->getCustomersList() ?? [];
        $masterContainers = $this->getMasterContainers() ?? [];
        $activeContainers = array_values(array_filter($masterContainers, function ($c) {
            $cy = strtolower(trim((string) ($c['cy'] ?? '')));
            if ($cy === 'inactive') {
                return false;
            }
            if ($cy === 'active') {
                return true;
            }
            $status = strtolower(trim((string) ($c['status'] ?? $c['condition'] ?? '')));
            return !in_array($status, ['out', 'depot out', 'gate out', 'keluar', 'delivered', 'tidak aktif', 'inactive']);
        }));

        $sizes = $this->isDatabaseConnected()
            ? ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_size_id', 'code', 'name'])->toArray()
            : [];
        $grades = $this->isDatabaseConnected()
            ? ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_grade_id', 'name'])->toArray()
            : [];

        return Inertia::render('Gate/DeliveryCreate', [
            'title' => 'Input Delivery (Gate-Out) | Gate - Cipta Sinergi Sejahtera',
            'customersList' => $customersList,
            'activeContainers' => $activeContainers,
            'sizes' => $sizes,
            'grades' => $grades,
        ]);
    }

    public function deliveryStore(Request $request)
    {
        parent::container_delivery_store($request);

        return redirect()
            ->route('gate.container_delivery')
            ->with('success', 'Data Delivery (Gate-Out) berhasil dicatat!');
    }

    public function containerStock()
    {
        return Inertia::render('Gate/ContainerStock', [
            'title' => 'Stok Kontainer | Admin Gate - Cipta Sinergi Sejahtera',
            'records' => ContainerTableService::query('', 'active', 10, 1, false, [], ['available', 'stuffing', 'stripping'])['records'],
            'filterOptions' => ContainerTableService::getFilterOptions(),
        ]);
    }

    public function containerStockData(Request $request)
    {
        return parent::container_stock_data($request);
    }

    public function washing(Request $request)
    {
        $defaultStartDate = date('Y-m-01');
        $defaultEndDate = date('Y-m-t');
        $result = $this->queryWashingTable($request, $defaultStartDate, $defaultEndDate);

        return Inertia::render('Super/ContainerWashing', [
            'title' => 'Daftar Washing Kontainer | Admin Gate - Cipta Sinergi Sejahtera',
            'records' => $result['records'],
            'stats' => $result['stats'],
            'picOptions' => $this->fetchWashingPicOptions(),
            'defaultStartDate' => $defaultStartDate,
            'defaultEndDate' => $defaultEndDate,
            'layoutRole' => 'gate',
            'canManage' => false,
            'canExport' => false,
            'dataUrl' => '/gate/container/washing/data',
            'detailBaseUrl' => '/gate/container/washing',
            'exportExcelUrl' => null,
            'exportPdfUrl' => null,
        ]);
    }

    public function washingData(Request $request)
    {
        return response()->json($this->queryWashingTable($request));
    }

    public function washingShow(Request $request, $id)
    {
        $washing = ContainerWashing::with(['container.customer', 'container.detail.sizeRelation', 'picWashing.user', 'files'])->find($id);
        if (!$washing) {
            return redirect()->route('gate.container_washing')
                ->with('error', 'Data Container Washing tidak ditemukan.');
        }

        return Inertia::render('Gate/ContainerWashingShow', [
            'title' => 'Detail Container Washing #' . $washing->container_washing_id . ' | Gate - Cipta Sinergi Sejahtera',
            'washing' => $this->formatWashingRecordForReact($washing),
        ]);
    }

    public function yard()
    {
        $allBlocksMeta = $this->getYardBlocksMeta();
        $slotMapByBlock = $this->buildYardSlotMapByBlock();

        $blocks = array_values(array_map(static function ($meta) use ($slotMapByBlock) {
            $bid = (int) ($meta['id'] ?? 0);
            $occ = (int) ($slotMapByBlock[$bid]['occupied_count'] ?? 0);
            $meta['occupied'] = $occ;
            $meta['current_count'] = $occ;
            $meta['slot_map'] = $slotMapByBlock[$bid]['slots_map'] ?? [];
            return $meta;
        }, $allBlocksMeta));

        return Inertia::render('Gate/Yard', [
            'title' => 'Lihat Blok Yard | Gate - Cipta Sinergi Sejahtera',
            'blocks' => $blocks,
        ]);
    }

    public function yardBlock($block = 'A')
    {
        $allBlocksMeta = $this->getYardBlocksMeta();
        $rawBlock = urldecode((string) $block);
        $blockKey = strtoupper(trim($rawBlock));
        $blockMeta = $allBlocksMeta[$blockKey] ?? null;

        if (!$blockMeta) {
            foreach ($allBlocksMeta as $meta) {
                if (
                    strtoupper(trim((string) ($meta['key'] ?? ''))) === $blockKey ||
                    strtoupper(trim((string) ($meta['name'] ?? ''))) === $blockKey ||
                    strtoupper(trim((string) ($meta['code'] ?? ''))) === $blockKey ||
                    (is_numeric($rawBlock) && (int) ($meta['id'] ?? 0) === (int) $rawBlock)
                ) {
                    $blockMeta = $meta;
                    break;
                }
            }
        }

        $blockContainers = [];
        $blockId = (int) ($blockMeta['id'] ?? 0);
        $maxSlots = max(1, (int) ($blockMeta['slots'] ?? 4));
        $maxRows = max(1, (int) ($blockMeta['rows'] ?? 6));
        $maxTier = max(1, (int) ($blockMeta['max_tier'] ?? 4));
        $slotMapByBlock = $this->buildYardSlotMapByBlock();
        $blockSlotMap = $slotMapByBlock[$blockId]['slots_map'] ?? [];

        if ($blockId > 0 && $this->isDatabaseConnected() && Schema::hasTable('container_block_detail') && Schema::hasTable('container')) {
            $q = DB::table('container_block_detail as cbd')
                ->join('container as c', 'c.container_id', '=', 'cbd.container_id')
                ->where('cbd.container_block_id', $blockId)
                ->whereRaw("LOWER(TRIM(COALESCE(c.cy, 'active'))) != 'inactive'");

            $selects = [
                'c.container_id as id',
                'c.container_number',
                'c.condition',
                'c.cy',
                'cbd.slot',
                'cbd.row',
                'cbd.tier',
            ];

            if (Schema::hasTable('customer')) {
                $q->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id');
                $selects[] = 'cust.short_name as customer_short_name';
                $selects[] = 'cust.name as customer_name';
            }

            $hasSizeJoin = false;
            if (Schema::hasTable('container_detail') && Schema::hasTable('container_size')) {
                $q->leftJoin('container_detail as cd', 'cd.container_id', '=', 'c.container_id')
                    ->leftJoin('container_size as cs', 'cs.container_size_id', '=', 'cd.container_size_id');
                $selects[] = 'cs.code as size_code';
                $selects[] = 'cs.size_category';
                $selects[] = 'cs.teus';
                $selects[] = 'cs.name as size_name';
                $hasSizeJoin = true;
            }

            $blockContainers = $q->select($selects)
                ->orderBy('cbd.slot')
                ->orderBy('cbd.row')
                ->orderBy('cbd.tier')
                ->get()
                ->map(function ($r) use ($hasSizeJoin, $maxSlots) {
                    $slotNum = (int) preg_replace('/\D/', '', (string) ($r->slot ?? '0'));
                    $span = $hasSizeJoin
                        ? $this->resolveContainerSlotSpan($r->size_code ?? null, $r->size_category ?? null, $r->teus ?? null, $r->size_name ?? null)
                        : 1;
                    $slotEnd = $slotNum > 0 ? min($maxSlots, $slotNum + $span - 1) : $slotNum;
                    return [
                        'id' => (int) $r->id,
                        'container_number' => (string) ($r->container_number ?? '-'),
                        'customer' => (string) (($r->customer_short_name ?? '') ?: ($r->customer_name ?? '-')),
                        'size' => (string) ($r->size_code ?? '-'),
                        'slot' => $r->slot ?? '-',
                        'slot_end' => $slotEnd > $slotNum ? $slotEnd : null,
                        'slot_span' => $span,
                        'row' => $r->row ?? '-',
                        'tier' => $r->tier ?? '-',
                        'status' => ucfirst((string) ($r->condition ?? ($r->cy ?? 'active'))),
                    ];
                })
                ->all();
        }

        return Inertia::render('Gate/YardBlock', [
            'title' => 'Detail Blok ' . ($blockMeta['name'] ?? $blockKey) . ' | Gate - Cipta Sinergi Sejahtera',
            'blockKey' => $blockMeta['key'] ?? $blockKey,
            'blockName' => $blockMeta['name'] ?? $blockKey,
            'blockMeta' => $blockMeta,
            'slots' => $maxSlots,
            'rows' => $maxRows,
            'maxTier' => $maxTier,
            'slotMap' => $blockSlotMap,
            'containers' => $blockContainers,
        ]);
    }

    // =========================================================================
    // LOLO WITH SINGLE-USE APPROVAL FOR EDIT & DELETE
    // =========================================================================

    private function attachGateApprovalsToPayload(array $payload): array
    {
        $userId = (int) (Auth::id() ?? 0);
        $items = $payload['records']['data'] ?? [];
        $loloIds = array_values(array_unique(array_filter(array_map(
            static fn ($row) => (int) ($row['lolo_id'] ?? 0),
            $items
        ))));

        $map = $userId > 0 ? GateApprovalService::getLatestStatusesForLoloIds($userId, $loloIds) : [];

        foreach ($items as &$row) {
            $lid = (int) ($row['lolo_id'] ?? 0);
            $row['gate_approvals'] = $map[$lid] ?? ['edit' => null, 'delete' => null];
        }
        unset($row);

        $payload['records']['data'] = $items;
        $payload['approvalCounts'] = $userId > 0
            ? GateApprovalService::counts($userId)
            : ['all' => 0, 'pending' => 0, 'approved' => 0, 'used' => 0, 'rejected' => 0];

        return $payload;
    }

    private function renderGateLoloTab(string $tab)
    {
        $payload = $this->attachGateApprovalsToPayload(
            $this->fetchContainerLoloData($tab)
        );

        return Inertia::render("{$this->loloPagePrefix}/ContainerLolo", [
            'title' => 'Daftar LOLO Kontainer | Gate - Cipta Sinergi Sejahtera',
            ...$payload,
        ]);
    }

    public function container_lolo()
    {
        $tab = strtolower(trim((string) request()->query('tab', 'all')));
        if (!in_array($tab, ['all', 'receiving', 'delivery', 'relokasi'], true)) {
            $tab = 'all';
        }
        return $this->renderGateLoloTab($tab);
    }

    public function container_lolo_receiving()
    {
        return $this->renderGateLoloTab('receiving');
    }

    public function container_lolo_delivery()
    {
        return $this->renderGateLoloTab('delivery');
    }

    public function container_lolo_relokasi()
    {
        return $this->renderGateLoloTab('relokasi');
    }

    public function container_lolo_data(Request $request)
    {
        $payload = $this->fetchContainerLoloData(
            (string) $request->input('tab', 'all'),
            (string) $request->input('search', ''),
            (string) $request->input('status', ''),
            (string) $request->input('shift', ''),
            (int) $request->input('per_page', 10),
            (int) $request->input('page', 1),
            $request->has('month') ? (string) $request->input('month') : null,
            (string) $request->input('user_id', '')
        );

        return response()->json($this->attachGateApprovalsToPayload($payload));
    }

    public function container_lolo_show($id)
    {
        $record = $this->findContainerLoloRecord((int) $id);
        if (!$record) {
            return redirect()->route('gate.container_lolo')->with('error', 'Data LOLO tidak ditemukan.');
        }

        $userId = (int) (Auth::id() ?? 0);
        $approvalMap = $userId > 0 ? GateApprovalService::getLatestStatusesForLoloIds($userId, [(int) $id]) : [];

        return Inertia::render("{$this->loloPagePrefix}/ContainerLoloShow", [
            'title' => 'Detail Data LOLO | Gate - Cipta Sinergi Sejahtera',
            'record' => $record,
            'gateApprovals' => $approvalMap[(int) $id] ?? ['edit' => null, 'delete' => null],
        ]);
    }

    public function requestLoloApproval(Request $request, $id)
    {
        $validated = $request->validate([
            'action_type' => 'required|in:edit,delete',
            'reason' => 'required|string|min:5|max:500',
        ], [
            'action_type.required' => 'Jenis aksi wajib dipilih.',
            'action_type.in' => 'Jenis aksi tidak valid.',
            'reason.required' => 'Alasan pengajuan wajib diisi.',
            'reason.min' => 'Alasan pengajuan minimal 5 karakter.',
        ]);

        $user = Auth::user();
        $result = GateApprovalService::requestApproval(
            (int) ($user?->user_id ?? $user?->id ?? 0),
            (string) ($user?->name ?? 'Admin Gate'),
            (int) $id,
            (string) $validated['action_type'],
            (string) $validated['reason'],
        );

        return response()->json($result, $result['ok'] ? 200 : 422);
    }

    public function loloApprovalsData(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|string|in:all,pending,approved,rejected,used',
            'search' => 'nullable|string|max:120',
            'per_page' => 'nullable|integer|min:5|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        $userId = (int) (Auth::id() ?? 0);
        $payload = GateApprovalService::listApprovals(
            $userId,
            (string) ($validated['status'] ?? 'all'),
            (string) ($validated['search'] ?? ''),
            (int) ($validated['per_page'] ?? 10),
            (int) ($validated['page'] ?? 1),
        );

        return response()->json($payload);
    }

    public function container_lolo_edit($id)
    {
        $userId = (int) (Auth::id() ?? 0);
        $approval = GateApprovalService::findApprovedUnused($userId, (int) $id, 'edit');
        if (!$approval) {
            return redirect()
                ->route('gate.container_lolo')
                ->with('error', 'Akses edit ditolak. Silakan ajukan approval ke SuperAdmin terlebih dahulu.');
        }

        $record = $this->findContainerLoloRecord((int) $id);
        if (!$record) {
            return redirect()->route('gate.container_lolo')->with('error', 'Data LOLO tidak ditemukan.');
        }

        $preloadIds = [];
        if (!empty($record['container_id'])) {
            $preloadIds[] = (int) $record['container_id'];
        }
        if (!empty($record['containers_list']) && is_array($record['containers_list'])) {
            foreach ($record['containers_list'] as $item) {
                if (!empty($item['container_id'])) {
                    $preloadIds[] = (int) $item['container_id'];
                }
            }
        }

        $createResponse = $this->container_lolo_create($preloadIds);
        $reflection = new \ReflectionProperty($createResponse, 'props');
        $reflection->setAccessible(true);
        $props = $reflection->getValue($createResponse);
        $props['title'] = 'Edit Data LOLO | Gate - Cipta Sinergi Sejahtera';
        $props['editRecord'] = $record;

        return Inertia::render("{$this->loloPagePrefix}/ContainerLoloCreate", $props);
    }

    public function container_lolo_update(Request $request, $id)
    {
        $userId = (int) (Auth::id() ?? 0);
        $approval = GateApprovalService::findApprovedUnused($userId, (int) $id, 'edit');
        if (!$approval) {
            $msg = 'Akses edit ditolak. Izin dari SuperAdmin belum disetujui atau sudah digunakan.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            return redirect()->route('gate.container_lolo')->with('error', $msg);
        }

        $response = parent::container_lolo_update($request, $id);

        // Consume single-use approval only after validation & update succeed
        if (!session()->has('error')) {
            GateApprovalService::markUsed($approval);
        }

        return $response;
    }

    public function container_lolo_destroy(Request $request, $id)
    {
        $userId = (int) (Auth::id() ?? 0);
        $loloId = (int) $id;
        $approval = GateApprovalService::findApprovedUnused($userId, $loloId, 'delete');
        if (!$approval) {
            $msg = 'Akses hapus ditolak. Izin dari SuperAdmin belum disetujui atau sudah digunakan.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            return redirect()->route('gate.container_lolo')->with('error', $msg);
        }

        if (!$this->isDatabaseConnected() || !Schema::hasTable('container_lolo')) {
            $msg = 'Koneksi database tidak tersedia.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 500);
            }
            return back()->with('error', $msg);
        }

        $row = DB::table('container_lolo')->where('lolo_id', $loloId)->first();
        if (!$row) {
            $msg = 'Data LOLO tidak ditemukan.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 404);
            }
            return back()->with('error', $msg);
        }

        // Move to SuperAdmin Sampah (30 days retention) and consume the single-use approval
        if (Schema::hasTable('super_trash_items')) {
            $detailRows = [];
            $containerNumbers = [];
            if (Schema::hasTable('container_lolo_detail')) {
                $detailRows = DB::table('container_lolo_detail')
                    ->where('lolo_id', $loloId)
                    ->get()
                    ->map(static fn ($r) => (array) $r)
                    ->all();

                $cIds = array_values(array_unique(array_filter(array_column($detailRows, 'container_id'))));
                if (!empty($cIds) && Schema::hasTable('container')) {
                    $containerNumbers = DB::table('container')
                        ->whereIn('container_id', $cIds)
                        ->pluck('container_number')
                        ->filter()
                        ->values()
                        ->all();
                }
            }

            $damageRows = Schema::hasTable('container_damage')
                ? DB::table('container_damage')->where('container_lolo_id', $loloId)->get()->map(static fn ($r) => (array) $r)->all()
                : [];

            $label = !empty($containerNumbers)
                ? implode(', ', $containerNumbers)
                : ($row->lolo_code ?: "LOLO #{$loloId}");
            $summaryParts = array_filter([
                $row->movement_type ? strtoupper((string) $row->movement_type) : null,
                $row->tanggal_shift ? (string) $row->tanggal_shift : null,
                $row->shift ? "Shift {$row->shift}" : null,
                $row->nomor_polisi ? "Nopol {$row->nomor_polisi}" : null,
                'Hapus via approval Gate',
            ]);

            TrashService::moveToTrash([
                'module_key' => 'lolo',
                'table_name' => 'container_lolo',
                'primary_key' => 'lolo_id',
                'record_id' => $loloId,
                'record_label' => $label,
                'summary' => implode(' | ', $summaryParts),
                'payload' => (array) $row,
                'related_records' => [
                    ['table' => 'container_lolo_detail', 'rows' => $detailRows],
                    ['table' => 'container_damage', 'rows' => $damageRows],
                ],
                'delete_callback' => function () use ($loloId, $approval) {
                    if (Schema::hasTable('container_damage')) {
                        DB::table('container_damage')->where('container_lolo_id', $loloId)->delete();
                    }
                    if (Schema::hasTable('container_lolo_detail')) {
                        DB::table('container_lolo_detail')->where('lolo_id', $loloId)->delete();
                    }
                    DB::table('container_lolo')->where('lolo_id', $loloId)->delete();
                    GateApprovalService::markUsed($approval);
                },
            ]);
        } else {
            DB::transaction(function () use ($loloId, $approval) {
                if (Schema::hasTable('container_lolo_detail')) {
                    DB::table('container_lolo_detail')->where('lolo_id', $loloId)->delete();
                }
                DB::table('container_lolo')->where('lolo_id', $loloId)->delete();
                GateApprovalService::markUsed($approval);
            });
        }

        $msg = 'Data LOLO berhasil dihapus (dipindahkan ke Sampah SuperAdmin). Izin hapus telah digunakan.';
        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => $msg]);
        }
        return redirect()->route('gate.container_lolo')->with('success', $msg);
    }

    public function containerMlo()
    {
        return Inertia::render('Gate/ContainerMlo', [
            'title' => 'Daftar MLO Kontainer | Admin Gate - Cipta Sinergi Sejahtera',
            'items' => $this->fetchContainerMloList(),
        ]);
    }

    public function containerMloShow($id)
    {
        if (!$this->isDatabaseConnected() || !Schema::hasTable('container_mlo')) {
            return redirect()->route('gate.container_mlo')->with('error', 'Tabel container_mlo belum tersedia di database.');
        }

        $row = ContainerMlo::withCount('details as containers_count')->find($id);
        if (!$row) {
            return redirect()->route('gate.container_mlo')->with('error', 'Data Kontainer MLO tidak ditemukan.');
        }

        $item = $this->serializeContainerMlo($row);

        return Inertia::render('Super/ContainerMloShow', [
            'title' => 'Detail MLO Kontainer: ' . $item['mlo_name'] . ' | Admin Gate - Cipta Sinergi Sejahtera',
            'item' => $item,
            'layoutRole' => 'gate',
            'canManage' => false,
            'backUrl' => '/gate/container/mlo',
            'containersBaseUrl' => '/gate/container/mlo',
        ]);
    }

    public function containerMloContainers($id)
    {
        $id = (int) $id;
        $row = ContainerMlo::find($id);
        if (!$row) {
            return redirect()->route('gate.container_mlo')->with('error', 'Data Kontainer MLO tidak ditemukan.');
        }

        $meta = [
            'type' => 'mlo',
            'id' => (int) $row->mlo_id,
            'fk_column' => 'container_mlo_id',
            'module_label' => 'MLO Kontainer',
            'short_label' => 'MLO',
            'label' => trim((string) ($row->mlo_name ?: "MLO #{$id}")),
            'sublabel' => trim((string) ($row->mlo_full_name ?: ($row->mlo_second_name ?: ''))),
            'back_url' => '/gate/container/mlo',
            'detail_url' => "/gate/container/mlo/{$id}",
            'icon' => 'fa-ship',
        ];

        $result = ContainerTableService::queryByDetailForeignKey(
            'container_mlo_id',
            (int) $row->mlo_id,
            '',
            '',
            10,
            1
        );

        return Inertia::render('Super/ContainerFilteredList', [
            'title' => "Total Kontainer {$meta['label']} | MLO Kontainer - Admin Gate",
            'filterMeta' => $meta,
            'records' => $result['records'],
            'layoutRole' => 'gate',
            'dataUrl' => '/gate/container/filtered-containers/data',
            'containerDetailBaseUrl' => '/gate/master-data/container',
        ]);
    }

    public function containerDetail($id)
    {
        $payload = ContainerDetailService::buildPayload($id, false);
        if (!$payload) {
            return redirect()->route('gate.container')->with('error', 'Data kontainer tidak ditemukan!');
        }

        return Inertia::render('Gate/ContainerDetail', array_merge($payload, [
            'title' => 'Kontainer - ' . $payload['item']['container_number'] . ' | Admin Gate - Cipta Sinergi Sejahtera',
        ]));
    }
}
