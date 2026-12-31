@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4">

    {{-- Alert Messages --}}
    <!-- 1. Header Page Title -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-cyan border-info-subtle d-flex align-items-center justify-content-center text-primary shadow-sm">
                    <i class="fa-solid fa-truck-ramp-box fs-5"></i>
                </div>
                <div>
                    <h1 class="fs-3 fw-bold text-body">Pencatatan & Riwayat Receiving (Gate-In)</h1>
                    <p class="fs-sm text-body-secondary mt-1">Log book kontainer masuk depo, alokasi blok penumpukan, data armada truk & nomor segel.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 2. Quick Actions & Filter -->
    <div class="d-flex flex-column gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.container_receiving_create') }}" class="border-0 d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Receiving Baru</span>
            </button>
            <button type="button" data-href="{{ route('super.container_receiving_create_multi') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-layer-group"></i>
                <span>Receiving Multi Kontainer</span>
            </button>
            <button type="button" data-href="{{ route('super.container_movement_import_page', ['type' => 'receiving']) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-indigo surface-soft-indigo border-primary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-file-import text-indigo"></i>
                <span>Import Excel</span>
            </button>
            <button type="button" data-href="{{ route('super.container_receiving_template') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer" title="Download Template Format Excel">
                <i class="fa-solid fa-download text-indigo"></i>
                <span>Template</span>
            </button>
            <button type="button" id="btn-export-receiving" data-href="{{ route('super.container_receiving_export') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Export Excel</span>
            </button>
        </div>

        <!-- Realtime DateTime Range Picker Filter (Murni JavaScript Tanpa Method GET) -->
        @php
            $defaultStartDt = \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d\T00:00');
            $defaultEndDt = \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d\T23:59');
        @endphp
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center bg-body border-secondary-subtle rounded-3 px-2 py-2 shadow-sm gap-2">
                <i id="rec-cal-icon" class="fa-solid fa-calendar-days fs-xs text-primary me-1"></i>
                <select id="dt-filter-preset" class="surface-soft-cyan text-primary fs-2xs fw-bold rounded-3 px-2 py-1 border-info-subtle cursor-pointer" title="Preset Rentang Waktu Cepat">
                    <option value="month" selected>Bulan Ini</option>
                    <option value="today">Hari Ini</option>
                    <option value="yesterday">Kemarin</option>
                    <option value="7days">7 Hari Terakhir</option>
                    <option value="all">Semua Waktu</option>
                    <option value="custom">Rentang Kustom</option>
                </select>
                <span class="text-light d-none d-sm-inline">|</span>
                <div class="d-flex align-items-center gap-1">
                    <input type="datetime-local"
                           id="dt-filter-start"
                           value="{{ $defaultStartDt }}"
                           class="bg-transparent fs-xs fw-semibold text-body-secondary cursor-pointer px-1 py-1 rounded-2"
                           title="Waktu Mulai (Tanggal & Jam)">
                    <span class="fs-2xs fw-bold text-body-secondary px-1">s/d</span>
                    <input type="datetime-local"
                           id="dt-filter-end"
                           value="{{ $defaultEndDt }}"
                           class="bg-transparent fs-xs fw-semibold text-body-secondary cursor-pointer px-1 py-1 rounded-2"
                           title="Waktu Selesai (Tanggal & Jam)">
                </div>
            </div>
            <button type="button" 
                    id="dt-filter-reset-period" 
                    class="d-none px-2 py-2 fs-xs fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer d-flex align-items-center gap-1" 
                    title="Reset ke Bulan Sekarang">
                <i class="fa-solid fa-rotate-left fs-2xs"></i>
                <span>Reset</span>
            </button>
        </div>
    </div>

    <!-- 2. KPI Summary Cards for Receiving (Filter Akurat & Realtime Murni JavaScript) -->
    @php
        $recColl = collect($receivingRecords ?? []);
        $totalAllTimeRec = $recColl->count();
        $targetYear = (int)date('Y');
        $targetMonth = (int)date('n');

        $idMonths = [
            'januari' => 'January', 'februari' => 'February', 'maret' => 'March',
            'april' => 'April', 'mei' => 'May', 'juni' => 'June',
            'juli' => 'July', 'agustus' => 'August', 'september' => 'September',
            'oktober' => 'October', 'november' => 'November', 'desember' => 'December'
        ];

        $recMonthColl = $recColl->filter(function($r) use ($idMonths, $targetYear, $targetMonth) {
            $tanggal = $r['tanggal'] ?? '';
            if (empty($tanggal) || $tanggal === '-') return false;
            $tanggalStr = trim((string)$tanggal);

            // 1. Format MM/DD/YYYY atau DD/MM/YYYY
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})/', $tanggalStr, $matches)) {
                $val1 = (int)$matches[1];
                $val2 = (int)$matches[2];
                $yr = (int)$matches[3];
                if ($yr === $targetYear) {
                    if ($val1 === $targetMonth) return true;
                    if ($val1 > 12 && $val2 === $targetMonth) return true;
                }
            }

            // 2. Format ISO YYYY-MM-DD
            if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})/', $tanggalStr, $matches)) {
                $yr = (int)$matches[1];
                $mo = (int)$matches[2];
                if ($yr === $targetYear && $mo === $targetMonth) return true;
            }

            // 3. Format teks nama bulan
            $clean = strtolower($tanggalStr);
            foreach ($idMonths as $id => $en) {
                if (str_contains($clean, $id)) {
                    $clean = str_replace($id, $en, $clean);
                    break;
                }
            }
            try {
                $p = \Carbon\Carbon::parse($clean);
                return ($p->year === $targetYear && $p->month === $targetMonth);
            } catch (\Throwable $e) {}

            return false;
        });

        $activeRecColl = $recMonthColl;
        $totalRec = $activeRecColl->count();
        $fclCount = $activeRecColl->filter(fn($r) => in_array($r['status'] ?? '', ['Full / Loaded', 'stuffing', 'Full', 'full']))->count();
        $emptyRecCount = $activeRecColl->filter(fn($r) => in_array($r['status'] ?? '', ['Empty', 'stripping', 'empty', 'Available', 'available']))->count();
        $duplicateRecCount = $activeRecColl->filter(fn($r) => !empty($r['is_duplicate']))->count();

        $kpiMonthCarbon = \Carbon\Carbon::createFromDate($targetYear, $targetMonth, 1);
        $kpiMonthLabel = $kpiMonthCarbon->translatedFormat('M Y');
        $kpiMonthTitle = 'Bulan ' . $kpiMonthCarbon->translatedFormat('F Y');
    @endphp
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <div onclick="dtEngine.resetAllFilters()" class="bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group">
            <div class="d-flex flex-column align-items-start gap-1">
                <span id="kpi-month-badge-wrap" class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-semibold surface-soft-cyan text-primary border-info-subtle text-nowrap" title="{{ $kpiMonthTitle }}">
                    <i class="fa-solid fa-calendar-day fs-2xs"></i>
                    <span id="kpi-month-badge">{{ $kpiMonthLabel }}</span>
                </span>
                <span id="kpi-period-title" class="fs-xs fw-semibold text-body-secondary">Gate-In (Bulan Ini)</span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="kpi-rec-total" class="fs-4 fw-bold text-body">{{ $totalRec }}</span>
                <span class="fs-xs text-body-secondary">Records</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByStatus('Full / Loaded')" class="bg-body p-3 rounded-3 border-info-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-primary">Muatan FCL</span>
                <span class="w-2 h-2 rounded-pill bg-primary text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="kpi-rec-fcl" class="fs-4 fw-bold text-body">{{ $fclCount }}</span>
                <span class="fs-xs text-body-secondary">Box</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByStatus('Empty')" class="bg-body p-3 rounded-3 border-success-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-success">Empty Repo</span>
                <span class="w-2 h-2 rounded-pill bg-success text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="kpi-rec-empty" class="fs-4 fw-bold text-body">{{ $emptyRecCount }}</span>
                <span class="fs-xs text-body-secondary">Box</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByCycle('duplicate')" class="bg-body p-3 rounded-3 border-warning-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-warning">Re-Entry</span>
                <span class="w-2 h-2 rounded-pill btn-amber"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="kpi-rec-duplicate" class="fs-4 fw-bold text-warning">{{ $duplicateRecCount }}</span>
                <span class="fs-xs text-warning fw-medium">Re-entries</span>
            </div>
        </div>
    </div>

    <!-- 3. Main Data Table Card Container -->
    <div class="bg-body rounded-3 border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Tab Bar / Card Header: Daftar Riwayat Receiving & Header Actions -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
            <div class="d-flex align-items-center gap-3 gap-sm-5 -mb-px overflow-x-auto">
                <button type="button" id="tab-btn-all" onclick="dtEngine.setTab('all')"
                    class="pb-3 px-1 border-b-2 border-info-subtle fw-bold fs-sm text-primary d-flex align-items-center gap-2 cursor-pointer text-nowrap">
                    <span>Daftar Riwayat Receiving</span>
                    <span id="dt-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-semibold font-monospace">
                        {{ count($receivingRecords ?? []) }}
                    </span>
                </button>
                <button type="button" id="tab-btn-incomplete" onclick="dtEngine.setTab('incomplete')"
                    class="pb-3 px-1 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer text-nowrap"
                    title="Tampilkan data Receiving yang belum dilengkapi (Nomor Polisi masih kosong / '-')">
                    <span>Daftar Receiving yang Belum Dilengkapi</span>
                    <span id="dt-badge-incomplete-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-semibold font-monospace">
                        0
                    </span>
                </button>
            </div>
            
            <div class="d-flex align-items-center gap-3 pb-3">
                <!-- Tombol Edit Batch -->
                <button type="button" onclick="triggerBatchEdit()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-primary surface-soft-cyan border-info-subtle rounded-3 shadow-sm cursor-pointer" title="Edit Data Receiving Terpilih Secara Massal">
                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                    <span>Edit Batch</span>
                    <span id="dt-header-selected-badge" class="d-none px-2 py-1 fs-xs rounded-pill bg-blue-200 text-primary fw-bold font-monospace">0</span>
                </button>

                <div class="fs-xs text-body-secondary align-items-center gap-2 d-none d-sm-flex">
                    <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                    <span>Realtime JavaScript Engine</span>
                </div>
            </div>
        </div>

        <!-- Search & Advanced Filter Toolbar -->
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle bs-stack-3">
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                
                <!-- Search Input with Magnifier Icon -->
                <div class="bs-lg-col-span-2 position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="dt-search-input" 
                           oninput="dtEngine.onSearchInput(this.value)"
                           placeholder="Cari No Kontainer, Seal, RO, Vessel, Nopol..." 
                           class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400 shadow-sm">
                    <button type="button" 
                            id="dt-search-clear" 
                            onclick="dtEngine.clearSearch()" 
                            class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                        <i class="fa-solid fa-circle-xmark fs-xs"></i>
                    </button>
                </div>

                <!-- Filter Customer / Shipping Line -->
                <div>
                    <select id="dt-filter-customer" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Customer</option>
                        @foreach($customersList ?? [] as $cName)
                            <option value="{{ $cName }}">{{ $cName }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Size / Ukuran (container_size) -->
                <div>
                    <select id="dt-filter-size" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Ukuran</option>
                        @php
                            $filterSizes = $containerSizes ?? \App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        @endphp
                        @foreach($filterSizes as $sz)
                            <option value="{{ $sz->code }}">{{ $sz->code }} - {{ $sz->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div>
                    <select id="dt-filter-status" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="Full / Loaded">Full / Loaded</option>
                        <option value="Empty">Empty</option>
                        <option value="Available">Available</option>
                        <option value="Under Repair">Under Repair</option>
                    </select>
                </div>

                <!-- Filter Siklus / Re-Entry & Reset Action -->
                <div class="d-flex align-items-center gap-2">
                    <select id="dt-filter-duplicate" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Siklus</option>
                        <option value="unique">Hanya Data Unik (1x Masuk)</option>
                        <option value="duplicate">Semua Duplikat / Re-Entry</option>
                        <option value="ex_out">Siklus Ex-Gate Out</option>
                        <option value="cycle_2">Siklus #2 (Re-Entry 2)</option>
                        <option value="cycle_3">Siklus #3+ (Multi Re-Entry)</option>
                    </select>

                    <button type="button" 
                            onclick="dtEngine.resetAllFilters()" 
                            class="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer flex-shrink-0" 
                            title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>

            </div>

            <!-- Quick Filter Tag Helpers -->
            <div class="pt-2 border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="fw-medium text-body-secondary me-1">Quick Blok:</span>
                    <button type="button" onclick="dtEngine.filterByBlock('')" class="px-2 py-1 rounded-2 bg-body border-secondary-subtle text-body-secondary fw-medium cursor-pointer">Semua</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok A')" class="px-2 py-1 rounded-2 surface-soft-indigo border-primary-subtle text-indigo fw-medium cursor-pointer">Blok A (Dry)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok B')" class="px-2 py-1 rounded-2 surface-soft-cyan border-info-subtle text-primary fw-medium cursor-pointer">Blok B (Dry)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok C')" class="px-2 py-1 rounded-2 surface-soft-emerald border-success-subtle text-success fw-medium cursor-pointer">Blok C (Heavy)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok D')" class="px-2 py-1 rounded-2 surface-soft-amber border-warning-subtle text-warning fw-medium cursor-pointer">Blok D (Empty)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok R')" class="px-2 py-1 rounded-2 surface-soft-rose border-danger-subtle text-danger fw-medium cursor-pointer">Blok R (Repair)</button>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="fw-medium text-body-secondary me-1">Quick Siklus:</span>
                    <button type="button" onclick="dtEngine.filterByCycle('')" class="px-2 py-1 rounded-2 bg-body border-secondary-subtle text-body-secondary fw-medium cursor-pointer">Semua</button>
                    <button type="button" onclick="dtEngine.filterByCycle('unique')" class="px-2 py-1 rounded-2 surface-soft-cyan border-info-subtle text-primary fw-medium cursor-pointer">Unik (1x)</button>
                    <button type="button" onclick="dtEngine.filterByCycle('ex_out')" class="px-2 py-1 rounded-2 surface-soft-amber border-warning-subtle text-warning fw-medium cursor-pointer">Ex-Gate Out</button>
                    <button type="button" onclick="dtEngine.filterByCycle('duplicate')" class="px-2 py-1 rounded-2 surface-soft-indigo border-primary-subtle text-indigo fw-medium cursor-pointer">Semua Re-entry</button>
                </div>
            </div>

        </div>

        <!-- Table Responsive Container -->
        <div class="table-responsive min-h-[320px] position-relative">
            <table class="w-100 text-start border-collapse min-w-[1100px] text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary user-select-none">
                        <th scope="col" class="py-3 ps-3 pe-2 w-10 text-center">
                            <input type="checkbox" id="dt-select-all" onchange="dtEngine.toggleSelectAll(this.checked)" class="border w-4 h-4 rounded-2 border-secondary-subtle text-primary cursor-pointer" title="Pilih Semua di Halaman Ini">
                        </th>
                        <th scope="col" class="py-3 px-2 text-center w-10">
                            <span>No</span>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('tanggal')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Tanggal Shift &amp; Jam In</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="tanggal">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('container_number')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="container_number">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('customer')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Customer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="customer">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('size')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Size</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="size">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('status')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Status</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="status">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('tonase')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Tonase</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="tonase">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('grade')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Grade</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="grade">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" class="py-3 ps-3 pe-3 text-end w-24">
                            <span>Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody id="dt-tbody" class="bs-divide-y bg-body fs-sm text-body-secondary fw-normal">
                    {{-- Diisi secara dinamis oleh JavaScript Realtime Engine --}}
                </tbody>
            </table>
        </div>

        <!-- Table Footer: Pagination & Page Size Control -->
        <div class="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
            
            <!-- Left Info: Menampilkan X sampai Y dari Z jumlah data -->
            <div id="dt-info-text" class="text-body-secondary fw-medium">
                Menampilkan <strong id="dt-info-start" class="text-body">1</strong> sampai <strong id="dt-info-end" class="text-body">10</strong> dari <strong id="dt-info-total" class="text-body">0</strong> jumlah data
            </div>

            <!-- Right Controls: Pagination Buttons & Per Page Selector -->
            <div class="d-flex flex-wrap align-items-center gap-3">
                
                <!-- Pagination Buttons Container -->
                <div id="dt-pagination" class="d-flex align-items-center gap-1">
                    {{-- Diisi secara dinamis oleh JavaScript Engine --}}
                </div>

                <!-- Page Size Selector -->
                <div class="d-flex align-items-center gap-2 ps-2 border-start border-secondary-subtle">
                    <select id="dt-page-size" onchange="dtEngine.onPageSizeChange(this.value)" class="px-2 py-1 bg-body border-secondary-subtle rounded-2 fs-xs fw-medium text-body-secondary cursor-pointer shadow-sm">
                        <option value="10">10 / halaman</option>
                        <option value="25">25 / halaman</option>
                        <option value="50">50 / halaman</option>
                        <option value="100">100 / halaman</option>
                        <option value="all">Semua</option>
                    </select>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- FLOATING BATCH ACTION BAR (RECEIVING) -->
<!-- ========================================================================= -->
<div id="batch-action-bar" class="d-none position-fixed bottom-6 left-1/2 z-40 app-modal-backdrop backdrop-blur-md text-white px-3 py-3 rounded-4 shadow-lg border-secondary-subtle d-flex align-items-center gap-3 animate-in fade-in slide-in-from-bottom-4">
    <div class="d-flex align-items-center gap-2 ps-1">
        <span class="d-flex h-3 w-3 position-relative">
            <span class="animate-ping position-absolute d-inline-flex h-100 w-100 rounded-pill bg-blue-400 opacity-75"></span>
            <span class="position-relative d-inline-flex rounded-pill h-3 w-3 bg-primary text-white"></span>
        </span>
        <span class="fs-xs fw-semibold text-light">
            <span id="dt-selected-count" class="fw-bold text-primary fs-sm">0</span> Transaksi Terpilih
        </span>
    </div>
    <div class="h-4 w-px bg-dark text-white"></div>
    <button type="button" onclick="dtEngine.selectAllFiltered()" class="fs-xs text-light cursor-pointer">
        Pilih Semua Hasil Filter (<span id="dt-total-filtered-count">0</span>)
    </button>
    <div class="h-4 w-px bg-dark text-white"></div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" onclick="openBatchEditModal()" class="px-3 py-2 rounded-3 bg-primary text-white fw-bold fs-xs shadow shadow-blue-500/20 d-flex align-items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Batch</span>
        </button>
        <button type="button" onclick="dtEngine.clearSelection()" class="px-2 py-2 rounded-3 bg-body text-light fs-xs cursor-pointer" title="Batalkan Pilihan">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL KONFIRMASI BATCH EDIT SELURUH DATA (PENGGANTI JS ALERT / CONFIRM) -->
<!-- ========================================================================= -->
<div id="batchConfirmModal" class="d-none position-fixed inset-0 z-[70] overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeBatchConfirmModal()">
    <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        
        <!-- Modal Content -->
        <div class="p-3 text-center">
            <div id="batch-confirm-icon-box" class="w-14 h-14 mx-auto rounded-4 surface-soft-cyan border-info-subtle text-primary d-flex align-items-center justify-content-center fs-3 shadow-sm mb-3">
                <i id="batch-confirm-icon" class="fa-solid fa-layer-group"></i>
            </div>
            
            <h3 id="batch-confirm-title" class="fs-6 fw-bold text-body lh-sm">
                Konfirmasi Edit Massal Seluruh Data
            </h3>
            
            <p id="batch-confirm-desc" class="fs-xs text-body-secondary mt-2 lh-lg px-1">
                Belum ada transaksi receiving yang dipilih. Apakah Anda ingin memilih semua data hasil filter saat ini untuk diedit massal?
            </p>

            <!-- Counter Box -->
            <div id="batch-confirm-counter-wrap" class="mt-3 p-3 rounded-3 surface-soft-cyan border-info-subtle d-flex align-items-center justify-content-between text-start">
                <div>
                    <span class="d-block fs-2xs fw-semibold text-primary">Total Data Terfilter</span>
                    <span class="d-block fs-2xs text-primary">Akan dipilih otomatis untuk diedit</span>
                </div>
                <div class="d-flex align-items-baseline gap-1">
                    <span id="batch-confirm-count" class="fs-4 fw-bold font-monospace text-primary">0</span>
                    <span id="batch-confirm-unit" class="fs-xs text-primary fw-medium">Transaksi</span>
                </div>
            </div>

            <p id="batch-confirm-note" class="fs-2xs text-body-secondary mt-3 text-center">
                <i class="fa-solid fa-shield-halved me-1 text-body-secondary"></i>
                Hanya kolom yang Anda ubah di formulir yang akan diperbarui.
            </p>
        </div>

        <!-- Modal Footer -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
            <button type="button" id="batch-confirm-btn-cancel" onclick="closeBatchConfirmModal()" class="px-3 py-2 bg-body text-body-secondary fs-xs fw-semibold rounded-3 border-secondary-subtle cursor-pointer shadow-sm">
                Batal
            </button>
            <button type="button" id="batch-confirm-btn-proceed" onclick="proceedBatchConfirm()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-check"></i>
                <span id="batch-confirm-btn-text">Pilih Semua & Lanjutkan</span>
            </button>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL BATCH EDIT RECEIVING (GATE-IN) -->
<!-- ========================================================================= -->
<div id="batchEditModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeBatchEditModal()">
    <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        <!-- Header Modal -->
        <div class="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20 shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-pen-to-square fs-5"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 id="batch-modal-title" class="fw-bold fs-6 lh-sm">Edit Batch Receiving (Gate-In)</h3>
                        <span id="batch-modal-count-badge" class="px-2 py-1 rounded-pill bg-body text-white font-monospace fs-xs fw-semibold">0 Transaksi</span>
                    </div>
                    <p id="batch-modal-subtitle" class="fs-xs text-blue-100/90 mt-1">Perbarui data transaksi receiving secara massal</p>
                </div>
            </div>
            <button type="button" onclick="closeBatchEditModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.container_receiving_batch_update') }}" method="POST" id="batch-edit-form" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(85vh-5rem)]">
            @csrf
            <div id="batch-hidden-inputs"></div>

            <!-- Guidance Note -->
            <div class="d-flex align-items-start gap-2 p-3 rounded-3 surface-soft-cyan border-info-subtle fs-xs text-primary">
                <i class="fa-solid fa-circle-info text-primary fs-sm mt-1 flex-shrink-0"></i>
                <div>
                    <span class="fw-bold text-primary">Petunjuk Pengisian Massal:</span>
                    <p class="fs-2xs text-blue-800/90 mt-1 lh-lg">
                        Hanya kolom yang Anda pilih atau isi di bawah ini yang akan diperbarui. Kolom yang dibiarkan <strong>"-- Jangan Ubah / Tetap Sama --"</strong> tidak akan mengubah data masing-masing transaksi yang sudah ada.
                    </p>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <!-- Customer Selection -->
                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Customer & Ownership
                    </label>
                    <select name="customer_id" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah (Tetap Pertahankan Asli) --</option>
                        @foreach($customersData ?? [] as $cust)
                            <option value="{{ $cust['id'] ?? $cust['customer_id'] }}">
                                {{ $cust['name'] }} ({{ $cust['short_name'] ?? $cust['code'] ?? 'CS' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Receiving (Gate-In) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1 d-flex align-items-center justify-content-between">
                        <span><i class="fa-regular fa-calendar-days text-primary me-2"></i>Tanggal Gate In</span>
                        <span class="fs-2xs text-body-secondary fw-normal normal-case">Kosongkan jika tetap</span>
                    </label>
                    <input type="date" name="tanggal" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm cursor-pointer">
                </div>

                <!-- Vessel / Kapal Pengangkut -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1 d-flex align-items-center justify-content-between">
                        <span><i class="fa-solid fa-ship text-primary me-2"></i>Vessel / Kapal</span>
                        <span class="fs-2xs text-body-secondary fw-normal normal-case">Kosongkan jika tetap</span>
                    </label>
                    <input autocomplete="off" type="text" name="vessel" list="receiving-vessel-list" placeholder="-- Jangan Ubah (Ketik / Pilih) --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                    <datalist id="receiving-vessel-list">
                        @foreach($vesselsList ?? [] as $vName)
                            <option value="{{ $vName }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <!-- Ukuran (Size) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Ukuran / Tipe ISO
                    </label>
                    <select name="size" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        @php
                            $modalSizes = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                        @endphp
                        @if(!empty($modalSizes) && count($modalSizes) > 0)
                            @foreach($modalSizes as $sz)
                                <option value="{{ $sz->code }}">{{ $sz->code }} - {{ $sz->name }}</option>
                            @endforeach
                        @else
                            <option value="20_GP">20_GP - 20ft General Purpose</option>
                            <option value="40_GP">40_GP - 40ft General Purpose</option>
                            <option value="40_HC">40_HC - 40ft High Cube</option>
                            <option value="45_HC">45_HC - 45ft High Cube</option>
                        @endif
                    </select>
                </div>

                <!-- Status Kontainer -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Status Muatan
                    </label>
                    <select name="status" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="Available">Available (Tersedia)</option>
                        <option value="Full / Loaded">Full / Loaded (Muat / Berisi)</option>
                        <option value="Empty">Empty (Kosong)</option>
                        <option value="Under Repair">Under Repair (Perbaikan)</option>
                    </select>
                </div>

                <!-- Nilai / Grade -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Nilai / Grade Kontainer
                    </label>
                    <select name="grade" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        @if(!empty($grades) && count($grades) > 0)
                            @foreach($grades as $grd)
                                <option value="{{ $grd->container_grade_name ?? $grd->name }}">{{ $grd->container_grade_name ?? $grd->name }}</option>
                            @endforeach
                        @else
                            <option value="Grade A Premium">Grade A Premium</option>
                            <option value="Grade A Biasa">Grade A Biasa</option>
                            <option value="Grade B">Grade B</option>
                            <option value="Grade C">Grade C</option>
                        @endif
                    </select>
                </div>

                <!-- Blok Yard -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Blok Yard Lokasi
                    </label>
                    <select name="block" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="Blok A">Blok A (Dry Container)</option>
                        <option value="Blok B">Blok B (Dry Container)</option>
                        <option value="Blok C">Blok C (Heavy Cargo)</option>
                        <option value="Blok D">Blok D (Empty Container)</option>
                        <option value="Blok R">Blok R (Repair Yard)</option>
                    </select>
                </div>

                <!-- Row & Tier -->
                <div class="d-grid bs-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                            Row
                        </label>
                        <input type="text" name="row" placeholder="-- Tetap --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                            Tier
                        </label>
                        <input type="text" name="tier" placeholder="-- Tetap --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                    </div>
                </div>

                <!-- Shift -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Shift Kerja
                    </label>
                    <select name="shift" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="Shift 1">Shift 1 (08:00 - 16:00)</option>
                        <option value="Shift 2">Shift 2 (16:00 - 24:00)</option>
                        <option value="Shift 3">Shift 3 (00:00 - 08:00)</option>
                    </select>
                </div>

                <!-- Nomor Polisi -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Nomor Polisi Truk
                    </label>
                    <input type="text" name="nomor_polisi" placeholder="-- Jangan Ubah --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm text-uppercase">
                </div>

                <!-- Staff / Petugas -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Petugas / Staff Gate
                    </label>
                    <input type="text" name="staff" placeholder="-- Jangan Ubah --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                </div>

                <!-- Keterangan / Note -->
                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Catatan / Keterangan
                    </label>
                    <textarea name="keterangan" rows="2" placeholder="-- Jangan Ubah (Biarkan Kosong) --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm"></textarea>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                <div class="fs-xs text-body-secondary">
                    <span id="batch-footer-selected-count">0</span> transaksi akan terupdate
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeBatchEditModal()" class="px-3 py-2 bg-body-tertiary text-body-secondary fs-xs fw-bold rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-batch-edit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check-double"></i>
                        <span>Terapkan Batch Edit</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- ========================================================================= -->
<!-- MODAL 1: IMPORT EXCEL / CSV RECEIVING -->
<!-- ========================================================================= -->
<div id="importReceivingModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeImportReceivingModal()">
    <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        <!-- Header Modal -->
        <div class="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20 shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-file-excel fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold fs-6 lh-sm">Import Container Receiving (Gate-In)</h3>
                    <p class="fs-xs text-blue-100/90 mt-1">Dilengkapi Pre-Checking Otomatis Receiving vs Delivery & Akurasi Prefix</p>
                </div>
            </div>
            <button type="button" onclick="closeImportReceivingModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form id="importReceivingForm" action="{{ route('super.container_receiving_import') }}" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(88vh-5rem)]">
            @csrf
            <input type="hidden" name="default_movement" value="receiving">

            <!-- Info Sinkronisasi Customer Otomatis -->
            <div class="d-flex align-items-start gap-2 p-3 rounded-3 surface-soft-cyan border-info-subtle fs-xs text-primary">
                <i class="fa-solid fa-shield-halved text-primary fs-sm mt-1 flex-shrink-0"></i>
                <div>
                    <span class="fw-semibold text-primary">Sistem Pre-Checking Batch Aktif:</span>
                    <p class="fs-2xs text-blue-800/90 mt-1">Sebelum data diimpor, sistem otomatis memeriksa apakah ada <strong>Delivery tanpa Receiving</strong>, <strong>Receiving setelah tanggal Delivery</strong>, serta <strong>ketidakakuratan / perbedaan Prefix Kontainer</strong> antara Receiving dan Delivery.</p>
                </div>
            </div>

            <!-- Mode Duplikasi Data: Sesuai Data Real vs Filter Double -->
            <div>
                <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                    Filter Data Duplikat / Mode Import <span class="text-danger">*</span>
                </label>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="duplicate_handling" value="real_data" checked class="visually-hidden" onchange="if(document.getElementById('receiving_excel_file').files.length) runReceivingBatchPreCheck()">
                        <div class="p-3 rounded-3 border border-2 border-secondary-subtle fs-xs h-100 d-flex flex-column justify-content-between shadow-sm">
                            <div class="d-flex align-items-center gap-2 fw-bold text-body mb-1">
                                <i class="fa-solid fa-file-lines text-primary"></i>
                                <span>Sesuai Data Real Excel</span>
                            </div>
                            <p class="fs-2xs text-body-secondary lh-sm">
                                Impor seluruh baris apa adanya (izinkan transaksi ganda / multi-siklus re-entry).
                            </p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="duplicate_handling" value="filter_double" class="visually-hidden" onchange="if(document.getElementById('receiving_excel_file').files.length) runReceivingBatchPreCheck()">
                        <div class="p-3 rounded-3 border border-2 border-secondary-subtle fs-xs h-100 d-flex flex-column justify-content-between shadow-sm">
                            <div class="d-flex align-items-center gap-2 fw-bold text-body mb-1">
                                <i class="fa-solid fa-filter text-indigo"></i>
                                <span>Filter Data Double</span>
                            </div>
                            <p class="fs-2xs text-body-secondary lh-sm">
                                Saring & lewati kontainer duplikat (hanya simpan data unik tanpa nomor ganda).
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- File Upload Box -->
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary">
                        Pilih File Excel / CSV <span class="text-danger">*</span>
                    </label>
                    <button type="button" id="btn_recheck_rec" onclick="runReceivingBatchPreCheck()" class="d-none d-inline-flex align-items-center gap-1 fs-2xs fw-bold text-primary cursor-pointer">
                        <i class="fa-solid fa-rotate"></i>
                        <span>Cek Ulang File</span>
                    </button>
                </div>
                <div class="border border-2 border-dashed border-secondary-subtle rounded-3 p-3 text-center bg-body-tertiary cursor-pointer" onclick="document.getElementById('receiving_excel_file').click()">
                    <div class="w-10 h-10 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center mx-auto mb-2 shadow-sm">
                        <i class="fa-solid fa-cloud-arrow-up fs-5"></i>
                    </div>
                    <p class="fs-sm fw-semibold text-body" id="file_label_text">Klik untuk memilih file Excel</p>
                    <p class="fs-xs text-body-secondary mt-1">Format file yang didukung: .xlsx, .xls, .csv (Otomatis dicek saat file dipilih)</p>
                    <input type="file" name="file" id="receiving_excel_file" accept=".xlsx,.xls,.csv" required class="d-none" onchange="updateFileLabel(this)">
                </div>
            </div>

            <!-- PANEL HASIL PRE-CHECKING BATCH EXCEL -->
            <div id="rec_precheck_panel" class="d-none rounded-3 border-secondary-subtle bg-body overflow-hidden shadow-sm">
                <!-- Loading State -->
                <div id="rec_precheck_loading" class="d-none p-3 text-center bs-stack-2 surface-soft-cyan">
                    <div class="d-inline-flex align-items-center justify-content-center w-9 h-9 rounded-pill surface-soft-cyan text-primary">
                        <i class="fa-solid fa-spinner fa-spin fs-6"></i>
                    </div>
                    <p class="fs-xs fw-bold text-primary">Sedang Memeriksa Akurasi Data Batch Excel...</p>
                    <p class="fs-2xs text-primary">Mengecek kelengkapan Receiving vs Delivery, kronologi tanggal/jam, dan kesesuaian prefix kontainer.</p>
                </div>

                <!-- Content State -->
                <div id="rec_precheck_result" class="d-none p-3 bs-stack-3">
                    <div id="rec_precheck_banner" class="p-3 rounded-3 border fs-xs d-flex align-items-start gap-2"></div>

                    <!-- KPI Ringkasan Checking -->
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-2 text-center">
                        <div class="p-2 rounded-3 bg-body-tertiary border-secondary-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Baris</div>
                            <div id="rec_chk_total" class="fs-sm fw-bold text-body mt-1">0</div>
                        </div>
                        <div class="p-2 rounded-3 surface-soft-emerald border-success-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-success">Lolos / Valid</div>
                            <div id="rec_chk_valid" class="fs-sm fw-bold text-success mt-1">0</div>
                        </div>
                        <div class="p-2 rounded-3 surface-soft-rose border-danger-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-danger">Del Tanpa Rec</div>
                            <div id="rec_chk_no_rec" class="fs-sm fw-bold text-danger mt-1">0</div>
                        </div>
                        <div class="p-2 rounded-3 surface-soft-amber border-warning-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-warning">Tgl / Prefix Salah</div>
                            <div id="rec_chk_prefix_date" class="fs-sm fw-bold text-warning mt-1">0</div>
                        </div>
                    </div>

                    <!-- Tabel Detail Anomali -->
                    <div id="rec_precheck_issues_wrap" class="d-none bs-stack-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fs-2xs fw-bold text-uppercase text-danger">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i>Daftar Baris Bermasalah yang Ditemukan:
                            </span>
                            <span id="rec_chk_issue_badge" class="px-2 py-1 fs-2xs fw-bold rounded-pill surface-soft-rose text-danger"></span>
                        </div>
                        <div class="table-responsive max-h-44 overflow-y-auto border-danger-subtle rounded-3 bs-divide-y bg-body">
                            <table class="w-100 text-start border-collapse fs-2xs text-nowrap">
                                <thead class="surface-soft-rose text-danger sticky-top top-0 fw-bold">
                                    <tr>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">Baris</th>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">No. Kontainer</th>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">Tipe & Waktu</th>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">Detail Masalah</th>
                                    </tr>
                                </thead>
                                <tbody id="rec_precheck_issues_tbody" class="bs-divide-y text-body-secondary"></tbody>
                            </table>
                        </div>

                        <!-- Opsi Penanganan Saat Ada Baris Bermasalah -->
                        <div id="rec_validation_mode_box" class="p-3 rounded-3 surface-soft-amber border-warning-subtle bs-stack-2">
                            <div class="fs-xs fw-bold text-warning">Tindakan terhadap baris tidak akurat:</div>
                            <label class="d-flex align-items-start gap-2 cursor-pointer fs-xs text-warning">
                                <input type="radio" name="validation_mode" value="reject_all" checked class="mt-1 text-danger" onchange="updateRecSubmitBtnState()">
                                <span><strong>Batalkan Import (Disarankan):</strong> Jangan simpan ke database sebelum file Excel diperbaiki.</span>
                            </label>
                            <label id="rec_skip_invalid_label" class="d-flex align-items-start gap-2 cursor-pointer fs-xs text-warning">
                                <input type="radio" name="validation_mode" value="skip_invalid" class="mt-1 text-primary" onchange="updateRecSubmitBtnState()">
                                <span><strong>Lewati Baris Bermasalah:</strong> Hanya impor <strong id="rec_skip_valid_count">0</strong> baris yang valid & tolak baris yang bermasalah.</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ketentuan & Fitur Cerdas -->
            <div class="bg-body-tertiary border-secondary-subtle rounded-3 p-3 bs-stack-2 fs-xs text-body-secondary">
                <div class="d-flex align-items-center gap-2 fw-bold text-body fs-xs">
                    <i class="fa-solid fa-circle-check text-primary"></i>
                    <span>Ketentuan Checking & Import Batch:</span>
                </div>
                <ul class="bs-stack-1 text-body-secondary fs-2xs ps-1">
                    <li><strong>Proteksi Delivery Tanpa Receiving:</strong> Baris Delivery wajib memiliki data Receiving di file Excel atau di Database.</li>
                    <li><strong>Proteksi Urutan Waktu:</strong> Tanggal/jam Receiving tidak boleh lebih baru (setelah) tanggal/jam Delivery.</li>
                    <li><strong>Akurasi Prefix & Seri:</strong> Prefix 4 huruf kontainer pada Receiving dan Delivery harus sama dan sesuai standar ISO.</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-3">
                <a href="{{ route('super.container_receiving_template') }}" class="d-inline-flex align-items-center gap-2 fs-xs fw-semibold text-primary cursor-pointer">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Template</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeImportReceivingModal()" class="px-3 py-2 bg-body-tertiary text-body-secondary fs-xs fw-bold rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="btn_submit_rec_import" class="px-3 py-2 bg-primary text-white fs-xs fw-bold rounded-3 shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                        <span id="btn_submit_rec_text">Lanjut Pengecekan Batch</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: DETAIL LENGKAP 29 ATRIBUT RECEIVING (POPUP MODAL) -->
<!-- ========================================================================= -->
<div id="detailReceivingModal" class="d-none position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3">
    <div class="bg-body rounded-4 max-w-3xl w-100 shadow-lg border-secondary-subtle overflow-hidden max-h-[90vh] d-flex flex-column">
        <!-- Modal Header -->
        <div class="px-3 py-3 bg-dark text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-9 h-9 rounded-3 bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-sm">
                    <i class="fa-solid fa-passport"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fw-bold fs-6" id="md-container-num">MRSU-2948102</h3>
                        <span id="md-dup-badge" class="d-none px-2 py-1 rounded-2 fs-2xs fw-bold btn-amber text-white">Re-entry</span>
                    </div>
                    <p class="fs-xs text-body-secondary">Detail Paspor & 29 Atribut Transaksi Receiving Inbound</p>
                </div>
            </div>
            <button type="button" onclick="closeRecordDetailModal()" class="text-body-secondary p-1 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Modal Body Scrollable -->
        <div class="p-3 overflow-y-auto bs-stack-4 fs-xs text-body-secondary">
            <!-- Section 1: Kontainer & Fisik -->
            <div>
                <h4 class="fw-bold text-uppercase text-body-secondary fs-2xs mb-2 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-cube text-primary"></i>
                    <span>Spesifikasi & Kondisi Kontainer</span>
                </h4>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 bg-body-tertiary p-3 rounded-3 border-secondary-subtle">
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Nomor Kontainer:</span>
                        <strong class="font-monospace text-body fs-sm" id="md-field-cont">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Nomor Seal / Segel:</span>
                        <strong class="font-monospace text-body" id="md-field-seal">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Ukuran (Size):</span>
                        <strong class="text-body" id="md-field-size">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">TEUS:</span>
                        <strong class="text-body font-monospace" id="md-field-teus">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Status Kontainer:</span>
                        <strong class="text-body" id="md-field-status">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Grade / Mutu:</span>
                        <strong class="text-body" id="md-field-grade">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Tonase / Berat:</span>
                        <strong class="text-body" id="md-field-tonase">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Group Box:</span>
                        <strong class="text-body" id="md-field-group">-</strong>
                    </div>
                </div>
            </div>

            <!-- Section 2: Customer & Shipping Line -->
            <div>
                <h4 class="fw-bold text-uppercase text-body-secondary fs-2xs mb-2 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-ship text-primary"></i>
                    <span>Customer, Pelayaran & Dokumen Order</span>
                </h4>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 bg-body-tertiary p-3 rounded-3 border-secondary-subtle">
                    <div class="bs-sm-col-span-2">
                        <span class="text-body-secondary d-block fs-2xs">Customer / Pemilik:</span>
                        <strong class="text-body" id="md-field-cust">-</strong>
                    </div>
                    <div class="bs-sm-col-span-2">
                        <span class="text-body-secondary d-block fs-2xs">Vessel / Kapal:</span>
                        <strong class="text-body" id="md-field-vessel">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Release Order (RO):</span>
                        <strong class="text-body font-monospace" id="md-field-ro">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Delivery Order (DO):</span>
                        <strong class="text-body font-monospace" id="md-field-do">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Nomor Polisi Truk:</span>
                        <strong class="text-body font-monospace" id="md-field-nopol">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Staff Gate In:</span>
                        <strong class="text-body" id="md-field-staff">-</strong>
                    </div>
                </div>
            </div>

            <!-- Section 3: Waktu, Lokasi Yard & Billing -->
            <div>
                <h4 class="fw-bold text-uppercase text-body-secondary fs-2xs mb-2 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-location-dot text-primary"></i>
                    <span>Waktu Gate-In, Posisi Yard & Tagihan</span>
                </h4>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 bg-body-tertiary p-3 rounded-3 border-secondary-subtle">
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Tanggal Gate In:</span>
                        <strong class="text-body" id="md-field-tgl">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Jam In / Out:</span>
                        <strong class="text-body" id="md-field-jam">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Shift Kerja:</span>
                        <strong class="text-body" id="md-field-shift">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Movement Type:</span>
                        <strong class="text-body" id="md-field-mov">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Blok Yard:</span>
                        <strong class="text-primary fw-bold" id="md-field-blok">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Row / Baris:</span>
                        <strong class="text-body font-monospace" id="md-field-row">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Tier / Susun:</span>
                        <strong class="text-body font-monospace" id="md-field-tier">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Stock CY:</span>
                        <strong class="text-body" id="md-field-cy">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Harga LOLO:</span>
                        <strong class="text-success fw-bold" id="md-field-lolo">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Tanggal Tagihan:</span>
                        <strong class="text-body" id="md-field-tgltagihan">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Bulan Tagihan:</span>
                        <strong class="text-body" id="md-field-blntagihan">-</strong>
                    </div>
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Time Stamp:</span>
                        <strong class="text-body font-monospace fs-2xs" id="md-field-timestamp">-</strong>
                    </div>
                </div>
            </div>

            <!-- Section 4: Keterangan & Status Re-entry -->
            <div class="bg-body-tertiary p-3 rounded-3 border-secondary-subtle">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold mb-1">Keterangan / Catatan Operasional:</span>
                <p class="fs-xs text-body" id="md-field-notes">-</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2 flex-shrink-0">
            <button type="button" onclick="closeRecordDetailModal()" class="px-3 py-2 bg-body-secondary text-body fw-bold fs-xs rounded-3 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- TOAST NOTIFICATION POPUP -->
<div id="toast-notification" class="position-fixed bottom-5 right-5 z-50 d-flex align-items-center gap-3 bg-dark text-white px-3 py-3 rounded-3 shadow-lg border-secondary-subtle opacity-0 pe-none">
    <div id="toast-icon" class="w-8 h-8 rounded-3 bg-success text-white text-success d-flex align-items-center justify-content-center flex-shrink-0">
        <i class="fa-solid fa-check"></i>
    </div>
    <div>
        <h4 id="toast-title" class="fs-sm fw-bold text-white">Berhasil!</h4>
        <p id="toast-message" class="fs-xs text-light">Data telah berhasil diperbarui.</p>
    </div>
</div>

{{-- Pass Receiving Data ke JavaScript via Safe JSON --}}
<script>
    const rawReceivingData = @json($receivingRecords ?? []);

    function empty(val) {
        return !val || val === '' || val === '0' || val === false;
    }

    // Helper ekstraksi timestamp 'YYYY-MM-DD HH:MM:SS' untuk perbandingan akurat
    function extractItemDateTimeFull(item) {
        if (item.datetime_full && /^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2}$/.test(item.datetime_full)) {
            return item.datetime_full;
        }
        const rawTgl = String(item.tanggal || item.tanggal_shift || '').trim();
        let ymd = '';
        let m = rawTgl.match(/^(\d{4})-(\d{1,2})-(\d{1,2})/);
        if (m) {
            ymd = `${m[1]}-${m[2].padStart(2, '0')}-${m[3].padStart(2, '0')}`;
        } else {
            m = rawTgl.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})/);
            if (m) {
                const v1 = parseInt(m[1], 10);
                const v2 = parseInt(m[2], 10);
                const yr = m[3];
                const mo = String(v1 > 12 ? v2 : v1).padStart(2, '0');
                const dy = String(v1 > 12 ? v1 : v2).padStart(2, '0');
                ymd = `${yr}-${mo}-${dy}`;
            }
        }
        if (!ymd) return '';
        const rawJam = String(item.jam_in || item.jam_in_out || item.time_stamp || '').trim();
        const jm = rawJam.match(/(\d{1,2}):(\d{2})(?::(\d{2}))?/);
        const hms = jm
            ? `${jm[1].padStart(2, '0')}:${jm[2].padStart(2, '0')}:${(jm[3] || '00').padStart(2, '0')}`
            : '08:00:00';
        return `${ymd} ${hms}`;
    }

    function normalizeDateTimeBound(val, isEnd) {
        const clean = String(val || '').trim().replace('T', ' ');
        if (!clean) return '';
        if (/^\d{4}-\d{2}-\d{2}$/.test(clean)) {
            return clean + (isEnd ? ' 23:59:59' : ' 00:00:00');
        }
        if (/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}$/.test(clean)) {
            return clean + (isEnd ? ':59' : ':00');
        }
        return clean;
    }

    // Helper Normalisasi Item Receiving
    function normalizeReceivingItem(item, idx) {
        const rawSize = (item.size || '20ft').trim();
        const rawCustomer = (item.customer || item.customer_name || 'PT Meratus Line').trim();
        const rawStatus = (item.status || '').trim();
        const rawGrade = (item.grade || 'Cargo Worthy').trim();
        const rawBlok = (item.blok || item.block || '').trim();
        const cleanBlok = (rawBlok === '-') ? '' : rawBlok;
        const rawRow = (item.row && item.row !== '-') ? String(item.row).trim() : '';
        const rawTier = (item.tier && item.tier !== '-') ? String(item.tier).trim() : '';
        const rawGroupBox = item.group_box || 'DRY';
        const isDup = !empty(item.is_duplicate);
        const cycleNum = parseInt(item.cycle_count || (isDup ? 2 : 1), 10);
        const dupTag = item.duplicate_tag || (isDup ? ('Re-entry #' + cycleNum) : '');

        let statusDisplay = rawStatus || 'Available';

        const normalized = {
            id: item.id || item.receiving_id || (idx + 1),
            receiving_id: item.id || item.receiving_id || (idx + 1),
            tanggal: item.tanggal || '-',
            tanggal_shift: item.tanggal_shift || item.tanggal || '-',
            jam_in: item.jam_in || item.jam_in_out || '-',
            jam_in_out: item.jam_in || item.jam_in_out || '-',
            shift: item.shift || 'Shift 1',
            customer_id: item.customer_id || null,
            customer: rawCustomer,
            customer_name: rawCustomer,
            customer_short_name: item.customer_short_name || '',
            container_number: item.container_number || '-',
            seal: item.seal || '-',
            size: rawSize,
            type_code: item.type_code || '',
            size_name: item.size_name || '',
            size_id: item.container_size_id || item.size_id || null,
            container_size_id: item.container_size_id || item.size_id || null,
            status: statusDisplay,
            grade: rawGrade,
            grade_badge_color: item.grade_badge_color || 'blue',
            tonase: item.tonase || '-',
            ro_number: item.ro_number || '-',
            do_number: item.do_number || '-',
            vessel: item.vessel || '-',
            nomor_polisi: item.nomor_polisi || '-',
            staff: item.staff || 'Admin Gate 1',
            movement_type: item.movement_type || 'Receiving',
            blok: cleanBlok,
            block: cleanBlok,
            row: rawRow,
            tier: rawTier,
            group_box: rawGroupBox,
            note: item.note || null,
            keterangan: (item.keterangan && item.keterangan !== '-') ? item.keterangan : '-',
            status_activity: item.status_activity || 'GATE IN',
            time_stamp: item.time_stamp || '-',
            stock_cy: item.stock_cy || 'CY-1',
            harga_lolo: item.harga_lolo || '-',
            teus: item.teus || (rawSize.includes('40') || rawSize.includes('45') ? '2.0 TEUS' : '1.0 TEUS'),
            tanggal_tagihan: item.tanggal_tagihan || '-',
            bulan_tagihan: item.bulan_tagihan || '-',
            is_duplicate: Boolean(item.is_duplicate),
            duplicate_tag: dupTag,
            cycle_count: cycleNum,
            datetime_full: item.datetime_full || '',
            raw_data: item
        };
        normalized.datetime_full = extractItemDateTimeFull(normalized);
        return normalized;
    }

    // Normalisasi & Enrich Data Object untuk Realtime Engine
    const normalizedReceivingData = rawReceivingData.map((item, idx) => normalizeReceivingItem(item, idx));

    // =========================================================================
    // REALTIME JAVASCRIPT DATATABLES ENGINE FOR RECEIVING (GATE-IN)
    // =========================================================================
    const dtEngine = {
        data: normalizedReceivingData,
        filtered: [...normalizedReceivingData],
        activeTab: 'all',
        allTabCount: 0,
        incompleteTabCount: 0,
        selectedIds: new Set(),
        searchQuery: '',
        filters: {
            customer: '',
            size: '',
            status: '',
            duplicate: '',
            block: '',
            startDatetime: '',
            endDatetime: ''
        },
        sortColumn: 'tanggal',
        sortDirection: 'desc',
        currentPage: 1,
        pageSize: 10,

        isIncompleteRecord(item) {
            const nopol = String(item?.nomor_polisi ?? '').trim();
            return nopol === '' || nopol === '-' || nopol.toLowerCase() === 'null';
        },

        setTab(tabName) {
            this.activeTab = (tabName === 'incomplete') ? 'incomplete' : 'all';
            const btnAll = document.getElementById('tab-btn-all');
            const btnInc = document.getElementById('tab-btn-incomplete');
            if (btnAll && btnInc) {
                if (this.activeTab === 'all') {
                    btnAll.className = 'pb-3 px-1 border-b-2 border-info-subtle fw-bold fs-sm text-primary d-flex align-items-center gap-2 cursor-pointer text-nowrap';
                    btnInc.className = 'pb-3 px-1 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer text-nowrap';
                } else {
                    btnAll.className = 'pb-3 px-1 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer text-nowrap';
                    btnInc.className = 'pb-3 px-1 border-b-2 border-warning-subtle fw-bold fs-sm text-warning d-flex align-items-center gap-2 cursor-pointer text-nowrap';
                }
            }
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        init() {
            this.filters.startDatetime = document.getElementById('dt-filter-start')?.value || '';
            this.filters.endDatetime = document.getElementById('dt-filter-end')?.value || '';
            this.applyFiltersAndSort();
            this.render();
        },

        escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },

        onSearchInput(query) {
            this.searchQuery = (query || '').toLowerCase().trim();
            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) {
                if (this.searchQuery) clearBtn.classList.remove('d-none');
                else clearBtn.classList.add('d-none');
            }
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        clearSearch() {
            const input = document.getElementById('dt-search-input');
            if (input) input.value = '';
            this.onSearchInput('');
        },

        onFilterChange() {
            this.filters.customer = (document.getElementById('dt-filter-customer')?.value || '').toLowerCase().trim();
            this.filters.size = (document.getElementById('dt-filter-size')?.value || '').toLowerCase().trim();
            this.filters.status = (document.getElementById('dt-filter-status')?.value || '').toLowerCase().trim();
            this.filters.duplicate = (document.getElementById('dt-filter-duplicate')?.value || '').toLowerCase().trim();
            this.filters.startDatetime = document.getElementById('dt-filter-start')?.value || '';
            this.filters.endDatetime = document.getElementById('dt-filter-end')?.value || '';

            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        filterByStatus(statusName) {
            const statusSelect = document.getElementById('dt-filter-status');
            if (statusSelect) {
                statusSelect.value = statusName;
                this.onFilterChange();
            }
        },

        filterByBlock(blockName) {
            this.filters.block = (blockName || '').toLowerCase().trim();
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        filterByCycle(cycleVal) {
            const dupSelect = document.getElementById('dt-filter-duplicate');
            if (dupSelect) {
                dupSelect.value = cycleVal;
                this.onFilterChange();
            }
        },

        resetAllFilters() {
            if (document.getElementById('dt-search-input')) document.getElementById('dt-search-input').value = '';
            if (document.getElementById('dt-filter-customer')) document.getElementById('dt-filter-customer').value = '';
            if (document.getElementById('dt-filter-size')) document.getElementById('dt-filter-size').value = '';
            if (document.getElementById('dt-filter-status')) document.getElementById('dt-filter-status').value = '';
            if (document.getElementById('dt-filter-duplicate')) document.getElementById('dt-filter-duplicate').value = '';
            
            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) clearBtn.classList.add('d-none');

            this.searchQuery = '';
            this.filters = {
                customer: '',
                size: '',
                status: '',
                duplicate: '',
                block: '',
                startDatetime: document.getElementById('dt-filter-start')?.value || '',
                endDatetime: document.getElementById('dt-filter-end')?.value || ''
            };
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
            showToast('Filter Direset', 'Semua kriteria pencarian telah dikembalikan seperti semula.');
        },

        sortBy(columnKey) {
            if (this.sortColumn === columnKey) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = columnKey;
                this.sortDirection = 'asc';
            }
            this.applyFiltersAndSort();
            this.render();
        },

        applyFiltersAndSort() {
            const q = this.searchQuery;
            const fCust = this.filters.customer;
            const fSize = this.filters.size;
            const fStatus = this.filters.status;
            const fDup = this.filters.duplicate;
            const fBlock = this.filters.block;
            let startBound = normalizeDateTimeBound(this.filters.startDatetime, false);
            let endBound = normalizeDateTimeBound(this.filters.endDatetime, true);
            if (startBound && endBound && startBound > endBound) {
                const tmp = startBound;
                startBound = endBound;
                endBound = tmp;
            }

            this.filtered = this.data.filter(item => {
                // Filter DateTime Range (Tanggal & Jam Akurat)
                if (startBound || endBound) {
                    const itemDt = item.datetime_full || '';
                    if (!itemDt) return false;
                    if (startBound && itemDt < startBound) return false;
                    if (endBound && itemDt > endBound) return false;
                }

                // Search check
                if (q) {
                    const matchNum = item.container_number.toLowerCase().includes(q);
                    const matchSeal = item.seal.toLowerCase().includes(q);
                    const matchCust = item.customer.toLowerCase().includes(q) || (item.customer_short_name || '').toLowerCase().includes(q);
                    const matchVessel = item.vessel.toLowerCase().includes(q);
                    const matchRo = item.ro_number.toLowerCase().includes(q);
                    const matchDo = item.do_number.toLowerCase().includes(q);
                    const matchNopol = item.nomor_polisi.toLowerCase().includes(q);
                    const matchStaff = item.staff.toLowerCase().includes(q);
                    const matchDesc = item.keterangan.toLowerCase().includes(q);
                    const matchBlok = item.blok.toLowerCase().includes(q);

                    if (!matchNum && !matchSeal && !matchCust && !matchVessel && !matchRo && !matchDo && !matchNopol && !matchStaff && !matchDesc && !matchBlok) {
                        return false;
                    }
                }

                // Filter Customer
                if (fCust) {
                    const matchCust = item.customer.toLowerCase().includes(fCust) || (item.customer_short_name || '').toLowerCase().includes(fCust);
                    if (!matchCust) return false;
                }

                // Filter Size / Tipe (container_size)
                if (fSize) {
                    const itemSize = (item.size || '').toLowerCase();
                    const itemTypeCode = (item.type_code || '').toLowerCase();
                    const itemSizeId = String(item.container_size_id || item.size_id || '');
                    
                    let match = false;
                    if (itemTypeCode && itemTypeCode === fSize) {
                        match = true;
                    } else if (itemSize && itemSize === fSize) {
                        match = true;
                    } else if (itemSizeId && itemSizeId === fSize) {
                        match = true;
                    } else {
                        if (fSize === '20_gp' || fSize === '20ft' || fSize === '20') {
                            match = (itemSize.includes('20') && !itemSize.includes('rf') && !itemSize.includes('reefer') && !itemSize.includes('tk') && !itemSize.includes('tank') && !itemSize.includes('ot') && itemTypeCode !== '20_rf' && itemTypeCode !== '20_tk' && itemTypeCode !== '20_ot') || itemTypeCode === '20_gp';
                        } else if (fSize === '40_hc' || fSize === '40_high_cube' || fSize === '40ft hc') {
                            match = (itemSize.includes('40') && (itemSize.includes('hc') || itemSize.includes('high'))) || itemTypeCode === '40_hc' || itemTypeCode === '40_high_cube';
                        } else if (fSize === '40_gp' || fSize === '40ft' || fSize === '40') {
                            match = (itemSize.includes('40') && !itemSize.includes('hc') && !itemSize.includes('high') && !itemSize.includes('rf') && !itemSize.includes('fr')) || itemTypeCode === '40_gp';
                        } else if (fSize === '45_hc' || fSize === '45_high_cube' || fSize === '45ft' || fSize === '45') {
                            match = itemSize.includes('45') || itemTypeCode === '45_hc' || itemTypeCode === '45_high_cube';
                        } else if (fSize === '21_gp' || fSize === '21ft' || fSize === '21') {
                            match = itemSize.includes('21') || itemTypeCode === '21_gp';
                        } else if (fSize === '20_rf' || fSize === '20ft rf') {
                            match = (itemSize.includes('20') && (itemSize.includes('rf') || itemSize.includes('reefer'))) || itemTypeCode === '20_rf';
                        } else if (fSize === '40_hr' || fSize === '40_rf') {
                            match = (itemSize.includes('40') && (itemSize.includes('rf') || itemSize.includes('reefer') || itemSize.includes('hr'))) || itemTypeCode === '40_hr' || itemTypeCode === '40_rf';
                        } else {
                            match = itemSize.includes(fSize) || itemTypeCode.includes(fSize);
                        }
                    }
                    if (!match) return false;
                }

                // Filter Status
                if (fStatus) {
                    if (item.status.toLowerCase() !== fStatus) return false;
                }

                // Filter Block
                if (fBlock) {
                    if (item.blok.toLowerCase() !== fBlock) return false;
                }

                // Filter Duplicate / Siklus
                if (fDup) {
                    if (fDup === 'unique' && item.is_duplicate) return false;
                    if (fDup === 'duplicate' && !item.is_duplicate) return false;
                    if (fDup === 'ex_out' && !item.duplicate_tag.toLowerCase().includes('ex-gate out')) return false;
                    if (fDup === 'cycle_2' && item.cycle_count !== 2) return false;
                    if (fDup === 'cycle_3' && item.cycle_count < 3) return false;
                }

                return true;
            });

            this.allTabCount = this.filtered.length;
            this.incompleteTabCount = this.filtered.filter(item => this.isIncompleteRecord(item)).length;

            if (this.activeTab === 'incomplete') {
                this.filtered = this.filtered.filter(item => this.isIncompleteRecord(item));
            }

            // Sorting
            const col = this.sortColumn;
            const dir = this.sortDirection === 'asc' ? 1 : -1;

            this.filtered.sort((a, b) => {
                let valA = col === 'tanggal' ? (a.datetime_full || a[col] || '') : (a[col] ?? '');
                let valB = col === 'tanggal' ? (b.datetime_full || b[col] || '') : (b[col] ?? '');

                if (typeof valA === 'string') valA = valA.toLowerCase();
                if (typeof valB === 'string') valB = valB.toLowerCase();

                if (valA < valB) return -1 * dir;
                if (valA > valB) return 1 * dir;
                return 0;
            });
        },

        onPageSizeChange(val) {
            if (val === 'all') {
                this.pageSize = 999999;
            } else {
                this.pageSize = parseInt(val, 10) || 10;
            }
            this.currentPage = 1;
            this.render();
        },

        goToPage(pageNum) {
            const totalPages = Math.ceil(this.filtered.length / this.pageSize) || 1;
            if (pageNum < 1) pageNum = 1;
            if (pageNum > totalPages) pageNum = totalPages;
            this.currentPage = pageNum;
            this.render();
        },

        render() {
            this.renderTable();
            this.renderInfoAndPagination();
            this.renderSortIcons();
            this.syncKpiCards();
        },

        syncKpiCards() {
            const list = this.filtered;
            const total = list.length;
            const fcl = list.filter(r => ['Full / Loaded', 'stuffing', 'Full', 'full'].includes(r.status)).length;
            const emptyCnt = list.filter(r => ['Empty', 'stripping', 'empty', 'Available', 'available'].includes(r.status)).length;
            const dup = list.filter(r => Boolean(r.is_duplicate)).length;

            const badgeEl = document.getElementById('dt-badge-count');
            const incompleteBadgeEl = document.getElementById('dt-badge-incomplete-count');
            const totalEl = document.getElementById('kpi-rec-total');
            const fclEl = document.getElementById('kpi-rec-fcl');
            const emptyEl = document.getElementById('kpi-rec-empty');
            const dupEl = document.getElementById('kpi-rec-duplicate');

            if (badgeEl) badgeEl.innerText = this.allTabCount;
            if (incompleteBadgeEl) incompleteBadgeEl.innerText = this.incompleteTabCount;
            if (totalEl) totalEl.innerText = total;
            if (fclEl) fclEl.innerText = fcl;
            if (emptyEl) emptyEl.innerText = emptyCnt;
            if (dupEl) dupEl.innerText = dup;
        },

        renderTable() {
            const tbody = document.getElementById('dt-tbody');
            if (!tbody) return;

            const total = this.filtered.length;
            if (total === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="text-center py-3 text-body-secondary">
                            <div class="w-12 h-12 rounded-3 surface-soft-cyan border-info-subtle d-flex align-items-center justify-content-center text-primary mx-auto mb-3">
                                <i class="fa-solid fa-magnifying-glass fs-5"></i>
                            </div>
                            <h4 class="fw-bold text-body fs-sm">Tidak Ada Data Receiving Ditemukan</h4>
                            <p class="fs-xs text-body-secondary mt-1">Coba sesuaikan kata kunci pencarian atau reset filter di atas.</p>
                            <button type="button" onclick="dtEngine.resetAllFilters()" class="mt-3 px-3 py-2 fs-xs fw-semibold text-primary surface-soft-cyan border-info-subtle rounded-3 cursor-pointer">
                                Reset Pencarian
                            </button>
                        </td>
                    </tr>
                `;
                return;
            }

            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = Math.min(startIndex + this.pageSize, total);
            const currentSlice = this.filtered.slice(startIndex, endIndex);

            let html = '';
            currentSlice.forEach((item, index) => {
                const globalIndex = startIndex + index + 1;
                const isDup = item.is_duplicate;

                // Status Badge
                let statusBadge = '';
                const st = item.status.toLowerCase();
                if (st.includes('full') || st.includes('stuff')) {
                    statusBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold border surface-soft-cyan text-primary border-info-subtle">${this.escapeHtml(item.status)}</span>`;
                } else if (st.includes('empty') || st.includes('strip')) {
                    statusBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold border bg-body-tertiary text-body-secondary border-secondary-subtle">${this.escapeHtml(item.status)}</span>`;
                } else if (st.includes('repair')) {
                    statusBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold border surface-soft-rose text-danger border-danger-subtle">${this.escapeHtml(item.status)}</span>`;
                } else {
                    statusBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold border surface-soft-emerald text-success border-success-subtle">${this.escapeHtml(item.status)}</span>`;
                }

                // Re-entry Badge
                let dupBadge = '';
                if (isDup) {
                    dupBadge = `
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle shadow-sm" title="${this.escapeHtml(item.duplicate_tag)}">
                            <i class="fa-solid fa-arrows-rotate fs-2xs"></i>
                            ${this.escapeHtml(item.duplicate_tag)}
                        </span>
                    `;
                }

                // Customer Short Badge
                let custShortBadge = '';
                if (item.customer_short_name) {
                    custShortBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo border-primary-subtle">${this.escapeHtml(item.customer_short_name)}</span>`;
                }

                // Raw JSON for Detail Modal
                const jsonStr = JSON.stringify(item.raw_data || item).replace(/"/g, '&quot;');

                html += `
                    <tr class="${isDup ? 'surface-soft-amber' : ''}">
                        <!-- Checkbox Select -->
                        <td class="text-nowrap py-3 ps-3 pe-2 text-center" onclick="event.stopPropagation()">
                            <input type="checkbox" value="${item.id}" data-id="${item.id}" onchange="dtEngine.toggleSelectItem('${item.id}', this.checked)" ${this.selectedIds.has(String(item.id)) ? 'checked' : ''} class="border dt-row-checkbox w-4 h-4 rounded-2 border-secondary-subtle text-primary cursor-pointer">
                        </td>

                        <!-- No -->
                        <td class="text-nowrap py-3 px-2 text-center fs-xs fw-semibold text-body-secondary">
                            ${globalIndex}
                        </td>

                        <!-- Tanggal Shift & Jam In/Out -->
                        <td class="text-nowrap px-3 py-3">
                            <span class="d-inline-flex align-items-center gap-1 fs-xs text-body font-monospace fw-bold">
                                <i class="fa-regular fa-calendar fs-2xs text-primary"></i> ${this.escapeHtml(item.tanggal_shift)}
                            </span>
                            <span class="d-flex align-items-center gap-1 fs-2xs font-monospace fw-semibold text-primary mt-1">
                                <i class="fa-regular fa-clock fs-2xs"></i> ${this.escapeHtml(item.jam_in_out)}
                            </span>
                        </td>

                        <!-- Container -->
                        <td class="text-nowrap px-3 py-3">
                            <div class="d-flex flex-column align-items-start gap-1">
                                <span class="d-block fw-bold text-body font-monospace fs-xs">${this.escapeHtml(item.container_number)}</span>
                                ${dupBadge}
                            </div>
                        </td>

                        <!-- Customer -->
                        <td class="text-nowrap px-3 py-3">
                            <span class="fw-semibold text-body fs-xs">${this.escapeHtml(item.customer)}</span>
                        </td>

                        <!-- Size (FK container_size) -->
                        <td class="text-nowrap px-3 py-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold bg-body-tertiary text-body border-secondary-subtle" title="${this.escapeHtml(item.size_name || item.size)}">
                                ${this.escapeHtml(item.type_code || item.size)}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="text-nowrap px-3 py-3">
                            ${statusBadge}
                        </td>

                        <!-- Tonase -->
                        <td class="text-nowrap px-3 py-3">
                            <span class="d-inline-flex align-items-center fs-xs fw-medium text-body-secondary">
                                <i class="fa-solid fa-weight-hanging fs-2xs text-body-secondary me-2"></i>${this.escapeHtml(item.tonase)}
                            </span>
                        </td>

                        <!-- Grade -->
                        <td class="text-nowrap px-3 py-3">
                            ${(() => {
                                const gradeColors = {
                                    emerald: 'border surface-soft-emerald text-success border-success-subtle',
                                    blue: 'border surface-soft-cyan text-primary border-info-subtle',
                                    amber: 'border surface-soft-amber text-warning border-warning-subtle',
                                    rose: 'border surface-soft-rose text-danger border-danger-subtle',
                                    indigo: 'border surface-soft-indigo text-indigo border-primary-subtle',
                                    purple: 'border surface-soft-indigo text-indigo border-primary-subtle',
                                    cyan: 'border surface-soft-cyan text-info border-info-subtle',
                                    slate: 'border bg-body-tertiary text-body-secondary border-secondary-subtle'
                                };
                                const gCls = gradeColors[(item.grade_badge_color || 'blue').toLowerCase()] || gradeColors.blue;
                                return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold border ${gCls}">${this.escapeHtml(item.grade)}</span>`;
                            })()}
                        </td>

                        <!-- Action -->
                        <td class="text-nowrap py-3 ps-3 pe-3 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <button type="button" data-href="/super/container/receiving/${encodeURIComponent(item.id || item.receiving_id)}/detail" class="border-0 bg-transparent p-2 text-primary rounded-3 cursor-pointer" title="Lihat Detail 29 Kolom">
                                    <i class="fa-solid fa-eye fs-xs"></i>
                                </button>
                                <button type="button" onclick="openSingleEditModal('${this.escapeHtml(String(item.id || item.receiving_id))}')" class="p-2 text-warning rounded-3 cursor-pointer" title="Edit Data Receiving">
                                    <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                </button>
                                <button type="button" data-href="/super/container/receiving/${encodeURIComponent(item.id || item.receiving_id)}/pdf" class="border-0 bg-transparent p-2 text-danger rounded-3 cursor-pointer" title="Export PDF Gate Pass Inbound">
                                    <i class="fa-solid fa-file-pdf fs-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        },

        renderInfoAndPagination() {
            const total = this.filtered.length;
            const startEl = document.getElementById('dt-info-start');
            const endEl = document.getElementById('dt-info-end');
            const totalEl = document.getElementById('dt-info-total');
            const badgeCount = document.getElementById('dt-badge-count');

            const startIndex = total === 0 ? 0 : (this.currentPage - 1) * this.pageSize + 1;
            const endIndex = Math.min(this.currentPage * this.pageSize, total);

            if (startEl) startEl.innerText = startIndex;
            if (endEl) endEl.innerText = endIndex;
            if (totalEl) totalEl.innerText = total;
            if (badgeCount) badgeCount.innerText = total;

            // Render Pagination Buttons
            const paginationEl = document.getElementById('dt-pagination');
            if (!paginationEl) return;

            const totalPages = Math.ceil(total / this.pageSize) || 1;
            let buttonsHtml = '';

            // Prev Button
            const prevDisabled = this.currentPage <= 1;
            buttonsHtml += `
                <button type="button" 
                        onclick="dtEngine.goToPage(${this.currentPage - 1})" 
                        ${prevDisabled ? 'disabled' : ''}
                        class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${prevDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">
                    &lt;
                </button>
            `;

            // Numbered buttons with windowing
            const maxButtons = 5;
            let startPage = Math.max(1, this.currentPage - 2);
            let endPage = Math.min(totalPages, startPage + maxButtons - 1);

            if (endPage - startPage < maxButtons - 1) {
                startPage = Math.max(1, endPage - maxButtons + 1);
            }

            if (startPage > 1) {
                buttonsHtml += `
                    <button type="button" onclick="dtEngine.goToPage(1)" class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer">1</button>
                `;
                if (startPage > 2) {
                    buttonsHtml += `<span class="px-1 text-body-secondary fs-xs">..</span>`;
                }
            }

            for (let p = startPage; p <= endPage; p++) {
                const isActive = p === this.currentPage;
                if (isActive) {
                    buttonsHtml += `
                        <button type="button" class="px-2 py-1 fs-xs fw-bold rounded-2 border-info-subtle text-primary surface-soft-cyan cursor-default">
                            ${p}
                        </button>
                    `;
                } else {
                    buttonsHtml += `
                        <button type="button" onclick="dtEngine.goToPage(${p})" class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer">
                            ${p}
                        </button>
                    `;
                }
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    buttonsHtml += `<span class="px-1 text-body-secondary fs-xs">..</span>`;
                }
                buttonsHtml += `
                    <button type="button" onclick="dtEngine.goToPage(${totalPages})" class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer">${totalPages}</button>
                `;
            }

            // Next Button
            const nextDisabled = this.currentPage >= totalPages;
            buttonsHtml += `
                <button type="button" 
                        onclick="dtEngine.goToPage(${this.currentPage + 1})" 
                        ${nextDisabled ? 'disabled' : ''}
                        class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${nextDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">
                    &gt;
                </button>
            `;

            paginationEl.innerHTML = buttonsHtml;
        },

        renderSortIcons() {
            document.querySelectorAll('.dt-sort-icon').forEach(icon => {
                const col = icon.getAttribute('data-col');
                if (col === this.sortColumn) {
                    if (this.sortDirection === 'asc') {
                        icon.innerHTML = `<i class="fa-solid fa-sort-up text-primary fs-xs"></i>`;
                    } else {
                        icon.innerHTML = `<i class="fa-solid fa-sort-down text-primary fs-xs"></i>`;
                    }
                } else {
                    icon.innerHTML = `<i class="fa-solid fa-sort fs-2xs text-light"></i>`;
                }
            });
        }
    };

    // Initialize Realtime Engine on DOM Ready & Pure JavaScript Listeners (No GET Method / Clean URL)
    $(function() {
        // Bersihkan URL bar jika sebelumnya terdapat query string GET (?start_datetime=...)
        if (window.location.search) {
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        dtEngine.init();

        const defaultStartDt = '{{ \Carbon\Carbon::now()->startOfMonth()->format("Y-m-d\\T00:00") }}';
        const defaultEndDt = '{{ \Carbon\Carbon::now()->endOfMonth()->format("Y-m-d\\T23:59") }}';
        const defaultMonthLabel = '{{ \Carbon\Carbon::now()->translatedFormat("M Y") }}';
        const defaultMonthTitle = 'Bulan {{ \Carbon\Carbon::now()->translatedFormat("F Y") }}';
        const idShortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function formatLocalDtInput(d, timePart) {
            const yr = d.getFullYear();
            const mo = String(d.getMonth() + 1).padStart(2, '0');
            const dy = String(d.getDate()).padStart(2, '0');
            return `${yr}-${mo}-${dy}T${timePart}`;
        }

        function formatShortDtLabel(dtVal) {
            if (!dtVal) return '';
            const m = String(dtVal).match(/^(\d{4})-(\d{2})-(\d{2})(?:[T\s](\d{2}:\d{2}))?/);
            if (!m) return dtVal;
            const dy = m[3];
            const moIdx = parseInt(m[2], 10) - 1;
            const moName = idShortMonths[moIdx] || m[2];
            const hm = m[4] ? ` ${m[4]}` : '';
            return `${dy} ${moName}${hm}`;
        }

        function applyReceivingFilterJS(showNotification = false) {
            const preset = $('#dt-filter-preset').val() || 'custom';
            const startDt = ($('#dt-filter-start').val() || '').trim();
            const endDt = ($('#dt-filter-end').val() || '').trim();

            // Filter data & KPI 100% di sisi client menggunakan JavaScript (0ms, tanpa GET request)
            dtEngine.filters.startDatetime = startDt;
            dtEngine.filters.endDatetime = endDt;
            dtEngine.currentPage = 1;
            dtEngine.applyFiltersAndSort();
            dtEngine.render();

            // Tampilkan / sembunyikan tombol Reset
            if (preset !== 'month' || startDt !== defaultStartDt || endDt !== defaultEndDt) {
                $('#dt-filter-reset-period').removeClass('hidden');
            } else {
                $('#dt-filter-reset-period').addClass('hidden');
            }

            // Update label periode pada kartu KPI
            let rangeLabel = defaultMonthLabel;
            let rangeTitle = defaultMonthTitle;
            let periodSub = 'Bulan Ini';

            if (preset === 'all' && !startDt && !endDt) {
                rangeLabel = 'Semua Waktu';
                rangeTitle = 'Semua Riwayat Transaksi Receiving';
                periodSub = 'Semua';
            } else if (preset === 'today') {
                rangeLabel = 'Hari Ini';
                rangeTitle = `${formatShortDtLabel(startDt)} s/d ${formatShortDtLabel(endDt)}`;
                periodSub = 'Hari Ini';
            } else if (preset === 'yesterday') {
                rangeLabel = 'Kemarin';
                rangeTitle = `${formatShortDtLabel(startDt)} s/d ${formatShortDtLabel(endDt)}`;
                periodSub = 'Kemarin';
            } else if (preset === '7days') {
                rangeLabel = '7 Hari';
                rangeTitle = `${formatShortDtLabel(startDt)} s/d ${formatShortDtLabel(endDt)}`;
                periodSub = '7 Hari Terakhir';
            } else if (preset !== 'month' || startDt !== defaultStartDt || endDt !== defaultEndDt) {
                const sLbl = formatShortDtLabel(startDt) || 'Awal';
                const eLbl = formatShortDtLabel(endDt) || 'Sekarang';
                rangeLabel = `${sLbl} - ${eLbl}`;
                rangeTitle = `Rentang Waktu: ${rangeLabel}`;
                periodSub = 'Rentang Waktu';
            }

            $('#kpi-month-badge').text(rangeLabel);
            $('#kpi-month-badge-wrap').attr('title', rangeTitle);
            $('#kpi-period-title').text(`Gate-In (${periodSub})`);

            if (showNotification && typeof showToast === 'function') {
                showToast('Filter Realtime', `Menampilkan ${dtEngine.filtered.length} data receiving (${rangeLabel}).`);
            }
        }

        // Preset selector handler (Murni JavaScript)
        $('#dt-filter-preset').on('change', function() {
            const val = $(this).val();
            const now = new Date();
            if (val === 'month') {
                $('#dt-filter-start').val(defaultStartDt);
                $('#dt-filter-end').val(defaultEndDt);
            } else if (val === 'today') {
                $('#dt-filter-start').val(formatLocalDtInput(now, '00:00'));
                $('#dt-filter-end').val(formatLocalDtInput(now, '23:59'));
            } else if (val === 'yesterday') {
                const yest = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1);
                $('#dt-filter-start').val(formatLocalDtInput(yest, '00:00'));
                $('#dt-filter-end').val(formatLocalDtInput(yest, '23:59'));
            } else if (val === '7days') {
                const weekAgo = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 6);
                $('#dt-filter-start').val(formatLocalDtInput(weekAgo, '00:00'));
                $('#dt-filter-end').val(formatLocalDtInput(now, '23:59'));
            } else if (val === 'all') {
                $('#dt-filter-start').val('');
                $('#dt-filter-end').val('');
            }
            applyReceivingFilterJS(true);
        });

        // DateTime picker input/change handler (Murni JavaScript)
        $('#dt-filter-start, #dt-filter-end').on('input change', function(e) {
            const s = ($('#dt-filter-start').val() || '').trim();
            const endVal = ($('#dt-filter-end').val() || '').trim();
            if (s === defaultStartDt && endVal === defaultEndDt) {
                $('#dt-filter-preset').val('month');
            } else if (!s && !endVal) {
                $('#dt-filter-preset').val('all');
            } else {
                $('#dt-filter-preset').val('custom');
            }

            applyReceivingFilterJS(e.type === 'change');
        });

        // Reset button handler (Murni JavaScript)
        $('#dt-filter-reset-period').on('click', function(e) {
            e.preventDefault();
            $('#dt-filter-preset').val('month');
            $('#dt-filter-start').val(defaultStartDt);
            $('#dt-filter-end').val(defaultEndDt);
            applyReceivingFilterJS(true);
        });
    });

    // Modal Helpers & Pre-Checking Batch Engine
    let lastRecPreCheckState = { checked: false, hasErrors: false, validRows: 0, invalidRows: 0 };

    function openImportReceivingModal() {
        document.getElementById('importReceivingModal')?.classList.remove('d-none');
    }

    function closeImportReceivingModal() {
        document.getElementById('importReceivingModal')?.classList.add('d-none');
    }

    function updateFileLabel(input) {
        if (input.files && input.files[0]) {
            document.getElementById('file_label_text').innerText = 'File dipilih: ' + input.files[0].name;
            document.getElementById('btn_recheck_rec')?.classList.remove('d-none');
            runReceivingBatchPreCheck();
        }
    }

    function escapeRecHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
        });
    }

    function updateRecSubmitBtnState() {
        const btn = document.getElementById('btn_submit_rec_import');
        const txt = document.getElementById('btn_submit_rec_text');
        if (!btn || !txt) return;

        btn.disabled = false;
        if (!lastRecPreCheckState.checked) {
            btn.className = 'px-3 py-2 bg-primary text-white fs-xs fw-bold rounded-3 shadow-sm d-flex align-items-center gap-2 cursor-pointer';
            txt.innerText = 'Lanjut Pengecekan Batch';
            return;
        }

        if (!lastRecPreCheckState.hasErrors) {
            btn.className = 'px-3 py-2 bg-success text-white fs-xs fw-bold rounded-3 shadow-sm d-flex align-items-center gap-2 cursor-pointer';
            txt.innerText = `Lanjut ke Halaman Pengecekan (${lastRecPreCheckState.validRows} Sesuai)`;
        } else {
            btn.className = 'px-3 py-2 btn-indigo text-white fs-xs fw-bold rounded-3 shadow-sm d-flex align-items-center gap-2 cursor-pointer';
            txt.innerText = `Buka Halaman Pengecekan (${lastRecPreCheckState.validRows} Sesuai / ${lastRecPreCheckState.invalidRows} Cek)`;
        }
    }

    function runReceivingBatchPreCheck() {
        const fileInput = document.getElementById('receiving_excel_file');
        const form = document.getElementById('importReceivingForm');
        if (!fileInput || !fileInput.files.length || !form) return;

        const panel = document.getElementById('rec_precheck_panel');
        const loading = document.getElementById('rec_precheck_loading');
        const result = document.getElementById('rec_precheck_result');
        const banner = document.getElementById('rec_precheck_banner');
        const issuesWrap = document.getElementById('rec_precheck_issues_wrap');
        const issuesTbody = document.getElementById('rec_precheck_issues_tbody');
        const btn = document.getElementById('btn_submit_rec_import');
        const txt = document.getElementById('btn_submit_rec_text');

        panel.classList.remove('d-none');
        loading.classList.remove('d-none');
        result.classList.add('d-none');
        if (btn) {
            btn.disabled = true;
            btn.className = 'px-3 py-2 bg-body-secondary text-body-secondary fs-xs fw-bold rounded-3 disabled d-flex align-items-center gap-2';
        }
        if (txt) txt.innerText = 'Checking Data...';

        const fd = new FormData(form);
        fd.set('default_movement', 'receiving');

        fetch("{{ route('super.container_movement_check') }}", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            loading.classList.add('d-none');
            result.classList.remove('d-none');

            if (!data.success) {
                lastRecPreCheckState = { checked: true, hasErrors: true, validRows: 0, invalidRows: 1 };
                banner.className = 'p-3 rounded-3 border-danger-subtle surface-soft-rose fs-xs text-danger d-flex align-items-start gap-2';
                banner.innerHTML = `<i class="fa-solid fa-circle-xmark text-danger fs-6 mt-1 flex-shrink-0"></i><div><div class="fw-bold">Gagal Membaca File Excel</div><p class="mt-1">${escapeRecHtml(data.message)}</p></div>`;
                issuesWrap.classList.add('d-none');
                updateRecSubmitBtnState();
                return;
            }

            const s = data.summary;
            const c = s.counts || {};
            const prefixDateCount = (c.receiving_after_delivery || 0) + (c.prefix_mismatch || 0) + (c.invalid_prefix || 0) + (c.attribute_mismatch || 0);

            document.getElementById('rec_chk_total').innerText = `${s.total_rows} (${s.total_receiving} Rec / ${s.total_delivery} Del)`;
            document.getElementById('rec_chk_valid').innerText = s.valid_rows;
            document.getElementById('rec_chk_no_rec').innerText = c.delivery_without_receiving || 0;
            document.getElementById('rec_chk_prefix_date').innerText = prefixDateCount;
            document.getElementById('rec_skip_valid_count').innerText = s.valid_rows;

            lastRecPreCheckState = {
                checked: true,
                hasErrors: data.has_errors,
                validRows: s.valid_rows,
                invalidRows: s.invalid_rows
            };

            if (!data.has_errors) {
                banner.className = 'p-3 rounded-3 border-success-subtle surface-soft-emerald fs-xs text-success d-flex align-items-start gap-2';
                banner.innerHTML = `
                    <i class="fa-solid fa-circle-check text-success fs-6 mt-1 flex-shrink-0"></i>
                    <div>
                        <div class="fw-bold text-success">LOLOS CHECKING BATCH (100% AKURAT)</div>
                        <p class="fs-2xs text-success mt-1">Seluruh <strong>${s.valid_rows} baris</strong> (${s.valid_receiving} Receiving & ${s.valid_delivery} Delivery) telah diperiksa: tidak ada Delivery tanpa Receiving, urutan tanggal/waktu sesuai, dan prefix kontainer akurat.</p>
                    </div>
                `;
                issuesWrap.classList.add('d-none');
            } else {
                const detailPoints = [];
                if (c.delivery_without_receiving > 0) detailPoints.push(`<strong>${c.delivery_without_receiving}</strong> Delivery Tanpa Receiving`);
                if (c.receiving_after_delivery > 0) detailPoints.push(`<strong>${c.receiving_after_delivery}</strong> Receiving Setelah Tanggal Delivery`);
                if ((c.prefix_mismatch + c.invalid_prefix) > 0) detailPoints.push(`<strong>${c.prefix_mismatch + c.invalid_prefix}</strong> Prefix Tidak Sama / Tidak Akurat`);
                if (c.attribute_mismatch > 0) detailPoints.push(`<strong>${c.attribute_mismatch}</strong> Ukuran (Size) Berbeda`);
                if (c.missing_fields > 0) detailPoints.push(`<strong>${c.missing_fields}</strong> Kolom Wajib Kosong`);

                banner.className = 'p-3 rounded-3 border-danger-subtle surface-soft-rose fs-xs text-danger d-flex align-items-start gap-2';
                banner.innerHTML = `
                    <i class="fa-solid fa-triangle-exclamation text-danger fs-6 mt-1 flex-shrink-0"></i>
                    <div>
                        <div class="fw-bold text-danger">DITEMUKAN ${s.invalid_rows} BARIS TIDAK AKURAT SAAT CHECKING!</div>
                        <p class="fs-2xs text-danger mt-1">Rincian temuan: ${detailPoints.join(' &bull; ')}.</p>
                    </div>
                `;

                issuesWrap.classList.remove('d-none');
                document.getElementById('rec_chk_issue_badge').innerText = `${s.invalid_rows} Baris Bermasalah`;

                const skipLabel = document.getElementById('rec_skip_invalid_label');
                const rejectRadio = document.querySelector('#importReceivingForm input[name="validation_mode"][value="reject_all"]');
                if (rejectRadio) rejectRadio.checked = true;
                if (skipLabel) {
                    if (s.valid_rows > 0) {
                        skipLabel.classList.remove('d-none');
                    } else {
                        skipLabel.classList.add('d-none');
                    }
                }

                let rowsHtml = '';
                (data.issues || []).forEach(item => {
                    const badges = (item.errors || []).map(err => {
                        let badgeColor = 'border surface-soft-rose text-danger border-danger-subtle';
                        if (err.code === 'RECEIVING_AFTER_DELIVERY') badgeColor = 'border surface-soft-amber text-warning border-warning-subtle';
                        else if (err.code === 'PREFIX_MISMATCH_REC_DEL' || err.code === 'INVALID_CONTAINER_PREFIX') badgeColor = 'border surface-soft-indigo text-indigo border-primary-subtle';
                        return `<div class="mb-1 last:mb-0"><span class="d-inline-block px-2 py-1 fs-2xs fw-bold rounded-2 border ${badgeColor} me-1">${escapeRecHtml(err.label)}</span><span>${escapeRecHtml(err.message)}</span></div>`;
                    }).join('');

                    const moveBadge = item.movement_type === 'Delivery'
                        ? '<span class="px-2 py-1 rounded-2 surface-soft-amber text-warning fw-bold fs-2xs">DELIVERY</span>'
                        : '<span class="px-2 py-1 rounded-2 surface-soft-cyan text-primary fw-bold fs-2xs">RECEIVING</span>';

                    rowsHtml += `
                        <tr class="align-top">
                            <td class="py-2 px-2 fw-bold text-body text-nowrap">#${item.row_index}</td>
                            <td class="py-2 px-2 font-monospace fw-bold text-body text-nowrap">${escapeRecHtml(item.container_number)}<div class="fs-2xs fw-normal text-body-secondary">${escapeRecHtml(item.size)} &bull; ${escapeRecHtml(item.customer)}</div></td>
                            <td class="py-2 px-2 text-nowrap">${moveBadge}<div class="fs-2xs text-body-secondary mt-1">${escapeRecHtml(item.tanggal)} ${escapeRecHtml(item.jam_in_out)}</div></td>
                            <td class="py-2 px-2 fs-2xs lh-sm">${badges}</td>
                        </tr>
                    `;
                });
                issuesTbody.innerHTML = rowsHtml;
            }

            updateRecSubmitBtnState();
        })
        .catch(err => {
            loading.classList.add('d-none');
            result.classList.remove('d-none');
            banner.className = 'p-3 rounded-3 border-danger-subtle surface-soft-rose fs-xs text-danger';
            banner.innerText = 'Gagal menghubungi server untuk checking file Excel: ' + err.message;
            updateRecSubmitBtnState();
        });
    }

    function showRecordDetailModalDirect(sliceIndex) {
        const startIndex = (dtEngine.currentPage - 1) * dtEngine.pageSize;
        const item = dtEngine.filtered[startIndex + sliceIndex];
        if (item) {
            showRecordDetailModal(item);
        }
    }

    function showRecordDetailModal(data) {
        document.getElementById('md-container-num').innerText = data.container_number || '-';
        document.getElementById('md-field-cont').innerText = data.container_number || '-';
        document.getElementById('md-field-seal').innerText = data.seal || '-';
        document.getElementById('md-field-size').innerText = data.size || '-';
        document.getElementById('md-field-teus').innerText = data.teus || '-';
        document.getElementById('md-field-status').innerText = data.status || '-';
        document.getElementById('md-field-grade').innerText = data.grade || '-';
        document.getElementById('md-field-tonase').innerText = data.tonase || '-';
        document.getElementById('md-field-group').innerText = data.group_box || 'DRY';

        document.getElementById('md-field-cust').innerText = data.customer || data.customer_name || '-';
        document.getElementById('md-field-vessel').innerText = data.vessel || '-';
        document.getElementById('md-field-ro').innerText = data.ro_number || '-';
        document.getElementById('md-field-do').innerText = data.do_number || '-';
        document.getElementById('md-field-nopol').innerText = data.nomor_polisi || '-';
        document.getElementById('md-field-staff').innerText = data.staff || '-';

        document.getElementById('md-field-tgl').innerText = data.tanggal || '-';
        document.getElementById('md-field-jam').innerText = data.jam_in || data.jam_in_out || '-';
        document.getElementById('md-field-shift').innerText = data.shift || 'Shift 1';
        document.getElementById('md-field-mov').innerText = data.movement_type || 'Receiving';
        document.getElementById('md-field-blok').innerText = data.blok || data.block || '-';
        document.getElementById('md-field-row').innerText = data.row || '-';
        document.getElementById('md-field-tier').innerText = data.tier || '-';
        document.getElementById('md-field-cy').innerText = data.stock_cy || 'CY-1';
        document.getElementById('md-field-lolo').innerText = data.harga_lolo || '-';
        document.getElementById('md-field-tgltagihan').innerText = data.tanggal_tagihan || '-';
        document.getElementById('md-field-blntagihan').innerText = data.bulan_tagihan || '-';
        document.getElementById('md-field-timestamp').innerText = data.time_stamp || '-';
        document.getElementById('md-field-notes').innerText = data.keterangan || '-';

        const dupBadge = document.getElementById('md-dup-badge');
        if (data.is_duplicate) {
            dupBadge.classList.remove('d-none');
            dupBadge.innerText = data.duplicate_tag || ('Re-entry #' + (data.cycle_count || '2'));
        } else {
            dupBadge.classList.add('d-none');
        }

        document.getElementById('detailReceivingModal')?.classList.remove('d-none');
    }

    function closeRecordDetailModal() {
        document.getElementById('detailReceivingModal')?.classList.add('d-none');
    }

    // Modal Batch Confirmation Helpers (Menggantikan JS Alert & Confirm bawaan)
    let onBatchConfirmProceedCallback = null;
    let onBatchConfirmCancelCallback = null;

    function showBatchPromptModal({ type = 'confirm', title, message, count = 0, unit = 'Transaksi', btnText, onConfirm, onCancel }) {
        const modal = document.getElementById('batchConfirmModal');
        if (!modal) return;

        const iconBox = document.getElementById('batch-confirm-icon-box');
        const icon = document.getElementById('batch-confirm-icon');
        const titleEl = document.getElementById('batch-confirm-title');
        const descEl = document.getElementById('batch-confirm-desc');
        const counterWrap = document.getElementById('batch-confirm-counter-wrap');
        const countEl = document.getElementById('batch-confirm-count');
        const unitEl = document.getElementById('batch-confirm-unit');
        const noteEl = document.getElementById('batch-confirm-note');
        const cancelBtn = document.getElementById('batch-confirm-btn-cancel');
        const proceedBtn = document.getElementById('batch-confirm-btn-proceed');
        const btnTextEl = document.getElementById('batch-confirm-btn-text');

        if (titleEl) titleEl.innerText = title;
        if (descEl) descEl.innerText = message;
        if (unitEl) unitEl.innerText = unit;

        if (type === 'empty') {
            if (iconBox) iconBox.className = 'w-14 h-14 mx-auto rounded-4 surface-soft-cyan border-info-subtle text-primary d-flex align-items-center justify-content-center fs-3 shadow-sm mb-3';
            if (icon) icon.className = 'fa-solid fa-circle-info';
            if (counterWrap) counterWrap.classList.add('d-none');
            if (noteEl) noteEl.classList.add('d-none');
            if (cancelBtn) cancelBtn.classList.add('d-none');
            if (proceedBtn) {
                proceedBtn.disabled = false;
                proceedBtn.classList.remove('d-none');
                if (btnTextEl) btnTextEl.innerText = 'Tutup';
            }
            onBatchConfirmProceedCallback = null;
            onBatchConfirmCancelCallback = null;
        } else {
            if (iconBox) iconBox.className = 'w-14 h-14 mx-auto rounded-4 surface-soft-cyan border-info-subtle text-primary d-flex align-items-center justify-content-center fs-3 shadow-sm mb-3';
            if (icon) icon.className = 'fa-solid fa-layer-group';
            if (counterWrap) counterWrap.classList.remove('d-none');
            if (noteEl) noteEl.classList.remove('d-none');
            if (countEl) countEl.innerText = Number(count).toLocaleString('id-ID');
            if (cancelBtn) {
                cancelBtn.classList.remove('d-none');
                cancelBtn.disabled = false;
            }
            if (proceedBtn) {
                proceedBtn.disabled = false;
                proceedBtn.classList.remove('d-none');
                if (btnTextEl) btnTextEl.innerText = btnText || 'Pilih Semua & Lanjutkan';
            }
            onBatchConfirmProceedCallback = onConfirm || null;
            onBatchConfirmCancelCallback = onCancel || null;
        }

        modal.classList.remove('d-none');
    }

    function closeBatchConfirmModal() {
        const cancelCb = onBatchConfirmCancelCallback;
        document.getElementById('batchConfirmModal')?.classList.add('d-none');
        onBatchConfirmProceedCallback = null;
        onBatchConfirmCancelCallback = null;
        if (typeof cancelCb === 'function') {
            cancelCb();
        }
    }

    function proceedBatchConfirm() {
        const cb = onBatchConfirmProceedCallback;
        onBatchConfirmCancelCallback = null;
        if (typeof cb === 'function') {
            const keepOpen = cb();
            if (keepOpen === true) {
                return;
            }
        }
        closeBatchConfirmModal();
    }

    // Modal Batch Edit Helpers
    function triggerBatchEdit() {
        if (dtEngine.selectedIds.size === 0) {
            if (dtEngine.filtered.length === 0) {
                showBatchPromptModal({
                    type: 'empty',
                    title: 'Tidak Ada Data',
                    message: 'Tidak ada transaksi receiving yang tersedia untuk diedit massal pada filter saat ini.'
                });
                return;
            }
            showBatchPromptModal({
                type: 'confirm',
                title: 'Konfirmasi Edit Massal Seluruh Data',
                message: `Belum ada transaksi receiving yang dipilih secara manual. Apakah Anda ingin memilih semua ${dtEngine.filtered.length.toLocaleString('id-ID')} transaksi receiving hasil filter saat ini untuk diedit massal?`,
                count: dtEngine.filtered.length,
                unit: 'Transaksi',
                btnText: 'Pilih Semua & Lanjutkan',
                onConfirm: function() {
                    dtEngine.selectAllFiltered();
                    openBatchEditModal();
                }
            });
        } else {
            openBatchEditModal();
        }
    }

    function openSingleEditModal(recordId) {
        const item = dtEngine.data.find(r => String(r.id || r.receiving_id) === String(recordId));
        if (!item) return;

        const form = document.getElementById('batch-edit-form');
        if (form) form.reset();

        const hiddenContainer = document.getElementById('batch-hidden-inputs');
        if (hiddenContainer) {
            hiddenContainer.innerHTML = '';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ids[]';
            input.value = String(item.id || item.receiving_id);
            hiddenContainer.appendChild(input);
        }

        const titleEl = document.getElementById('batch-modal-title');
        const subtitleEl = document.getElementById('batch-modal-subtitle');
        const badge = document.getElementById('batch-modal-count-badge');
        const footerCount = document.getElementById('batch-footer-selected-count');

        if (titleEl) titleEl.innerText = 'Edit Data Receiving (Gate-In)';
        if (subtitleEl) subtitleEl.innerText = `Perbarui data kontainer ${item.container_number || ''}`;
        if (badge) badge.innerText = item.container_number || '1 Transaksi';
        if (footerCount) footerCount.innerText = '1';

        if (form) {
            const setVal = (name, val) => {
                const el = form.querySelector(`[name="${name}"]`);
                if (el && val !== undefined && val !== null) el.value = val;
            };
            if (item.customer_id) setVal('customer_id', String(item.customer_id));
            if (item.tanggal && item.tanggal !== '-') setVal('tanggal', item.tanggal);
            if (item.vessel && item.vessel !== '-') setVal('vessel', item.vessel);
            if (item.type_code) setVal('size', item.type_code);
            if (item.status) setVal('status', item.status);
            if (item.grade) setVal('grade', item.grade);
            if (item.shift) setVal('shift', item.shift);
            setVal('nomor_polisi', (item.nomor_polisi && item.nomor_polisi !== '-') ? item.nomor_polisi : '');
            if (item.staff && item.staff !== '-') setVal('staff', item.staff);
            setVal('keterangan', (item.note || (item.keterangan && item.keterangan !== '-' ? item.keterangan : '')) || '');
        }

        document.getElementById('batchEditModal')?.classList.remove('d-none');
    }

    function openBatchEditModal() {
        if (dtEngine.selectedIds.size === 0) {
            showBatchPromptModal({
                type: 'empty',
                title: 'Pilih Transaksi',
                message: 'Silakan pilih minimal 1 transaksi receiving untuk diedit secara massal.'
            });
            return;
        }

        const form = document.getElementById('batch-edit-form');
        if (form) form.reset();

        const titleEl = document.getElementById('batch-modal-title');
        const subtitleEl = document.getElementById('batch-modal-subtitle');
        if (titleEl) titleEl.innerText = 'Edit Batch Receiving (Gate-In)';
        if (subtitleEl) subtitleEl.innerText = 'Perbarui data transaksi receiving secara massal';

        const hiddenContainer = document.getElementById('batch-hidden-inputs');
        if (hiddenContainer) {
            hiddenContainer.innerHTML = '';
            dtEngine.selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selected_ids[]';
                input.value = id;
                hiddenContainer.appendChild(input);
            });
        }

        const badge = document.getElementById('batch-modal-count-badge');
        const footerCount = document.getElementById('batch-footer-selected-count');
        if (badge) badge.innerText = `${dtEngine.selectedIds.size} Transaksi`;
        if (footerCount) footerCount.innerText = dtEngine.selectedIds.size;

        document.getElementById('batchEditModal')?.classList.remove('d-none');
    }

    function closeBatchEditModal() {
        document.getElementById('batch-edit-form')?.reset();
        document.getElementById('batchEditModal')?.classList.add('d-none');
    }

    // Intercept form submit to prompt confirmation before updating
    document.addEventListener('DOMContentLoaded', function() {
        const batchForm = document.getElementById('batch-edit-form');
        if (batchForm) {
            batchForm.addEventListener('submit', function(e) {
                if (this.dataset.confirmed === 'true') {
                    return true;
                }
                e.preventDefault();
                const count = dtEngine.selectedIds.size;

                // Otomatis sembunyikan form modal batch edit agar terganti oleh modal konfirmasi
                const editModal = document.getElementById('batchEditModal');
                if (editModal) {
                    editModal.classList.add('d-none');
                }

                showBatchPromptModal({
                    type: 'confirm',
                    title: 'Konfirmasi Simpan Perubahan Massal',
                    message: `Apakah Anda yakin ingin menerapkan perubahan data ini ke seluruh ${count.toLocaleString('id-ID')} transaksi receiving terpilih?`,
                    count: count,
                    unit: 'Transaksi',
                    btnText: 'Ya, Terapkan Sekarang',
                    onConfirm: () => {
                        batchForm.dataset.confirmed = 'true';
                        const proceedBtn = document.getElementById('batch-confirm-btn-proceed');
                        const cancelBtn = document.getElementById('batch-confirm-btn-cancel');
                        if (proceedBtn) {
                            proceedBtn.disabled = true;
                            proceedBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i><span>Memproses Data...</span>';
                        }
                        if (cancelBtn) cancelBtn.classList.add('d-none');
                        batchForm.submit();
                        return true; // Pertahankan modal konfirmasi dengan state loading hingga form dikirim
                    },
                    onCancel: () => {
                        // Jika batal, kembalikan modal form edit tanpa mereset isian form
                        if (editModal) {
                            editModal.classList.remove('d-none');
                        }
                    }
                });
            });
        }
    });

    // dtEngine Selection Methods Implementation
    dtEngine.toggleSelectItem = function(id, checked) {
        if (checked) {
            this.selectedIds.add(String(id));
        } else {
            this.selectedIds.delete(String(id));
        }
        this.updateBatchBar();
        const selectAllCb = document.getElementById('dt-select-all');
        if (selectAllCb) {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const currentSlice = this.filtered.slice(startIndex, startIndex + this.pageSize);
            selectAllCb.checked = currentSlice.length > 0 && currentSlice.every(i => this.selectedIds.has(String(i.id)));
        }
    };

    dtEngine.toggleSelectAll = function(checked) {
        const startIndex = (this.currentPage - 1) * this.pageSize;
        const currentSlice = this.filtered.slice(startIndex, startIndex + this.pageSize);
        currentSlice.forEach(i => {
            if (checked) {
                this.selectedIds.add(String(i.id));
            } else {
                this.selectedIds.delete(String(i.id));
            }
        });
        this.renderTable();
        this.updateBatchBar();
    };

    dtEngine.selectAllFiltered = function() {
        this.filtered.forEach(i => this.selectedIds.add(String(i.id)));
        this.renderTable();
        this.updateBatchBar();
    };

    dtEngine.clearSelection = function() {
        this.selectedIds.clear();
        const selectAllCb = document.getElementById('dt-select-all');
        if (selectAllCb) selectAllCb.checked = false;
        this.renderTable();
        this.updateBatchBar();
    };

    dtEngine.updateBatchBar = function() {
        const bar = document.getElementById('batch-action-bar');
        const countEl = document.getElementById('dt-selected-count');
        const totalFiltEl = document.getElementById('dt-total-filtered-count');
        const totalCount = this.selectedIds.size;

        if (countEl) countEl.innerText = totalCount;
        if (totalFiltEl) totalFiltEl.innerText = this.filtered.length;

        const headerBadge = document.getElementById('dt-header-selected-badge');
        if (headerBadge) {
            if (totalCount > 0) {
                headerBadge.innerText = totalCount;
                headerBadge.classList.remove('d-none');
            } else {
                headerBadge.classList.add('d-none');
            }
        }

        if (bar) {
            if (totalCount > 0) {
                bar.classList.remove('d-none');
            } else {
                bar.classList.add('d-none');
            }
        }
    };

    let toastTimeout;
    function showToast(title, message, isError = false) {
        if (typeof window.showAppToast === 'function') {
            window.showAppToast(title, message, isError ? 'error' : 'success');
        }
    }

    function printCard(containerNum) {
        showToast('Cetak Dokumen EIR', `Mempersiapkan cetak dokumen Gate Pass & EIR Inbound untuk ${containerNum}...`);
    }
</script>
@endsection
