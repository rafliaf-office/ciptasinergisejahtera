@extends('layouts.super-main')
@section('title', $title ?? 'Container Washing | Super Admin - Cipta Sinergi Sejahtera')

@section('super_content')
<div class="bs-stack-4 pb-3">

    {{-- Flash Alerts --}}
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger shadow-sm animate-in fade-in">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fw-bold flex-shrink-0 mt-1">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold fs-sm text-danger">Validasi Gagal:</h4>
                <ul class="fs-xs text-danger mt-1 bs-stack-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-danger p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- Header Section --}}
    <div class="w-100 d-flex flex-column gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3 w-100">
            <div class="w-12 h-12 rounded-4 bg-gradient-cyan text-white d-flex align-items-center justify-content-center shadow shadow-cyan-500/20 flex-shrink-0">
                <i class="fa-solid fa-soap fs-4"></i>
            </div>
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-uppercase text-indigo mb-1">
                    <span>Kontainer</span>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <span class="text-body-secondary fw-normal">Tabel container_washing</span>
                </div>
                <h1 class="fs-3 fw-bold text-body">Container Washing &amp; Cleaning</h1>
                <p class="fs-xs text-body-secondary mt-1">Catat dan kelola riwayat pencucian (washing) serta pembersihan kontainer beserta PIC Team Washing.</p>
            </div>
        </div>

        <div class="w-100 d-flex flex-wrap align-items-center gap-2 pt-3 border-top border-secondary-subtle">
            <button type="button" data-href="{{ route('super.container_washing_create') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Container Washing</span>
            </button>
            {{-- ReactJS Export Menu dengan Datepicker Range --}}
            <div id="cw-export-menu-anchor"
                data-excel-url="{{ route('super.container_washing_export_excel') }}"
                data-pdf-url="{{ route('super.container_washing_export_pdf') }}"
                data-default-start="{{ $defaultStartDate ?? date('Y-m-01') }}"
                data-default-end="{{ $defaultEndDate ?? date('Y-m-t') }}"></div>
        </div>
    </div>

    {{-- Tab Switcher: Daftar Washing | Sampah --}}
    <div id="super-trash-switcher-anchor"
        data-module="washing"
        data-module-label="Container Washing"
        data-active-label="Daftar Washing"
        data-active-icon="fa-solid fa-soap"
        data-active-target="cw-active-section"
        data-csrf="{{ csrf_token() }}"></div>

    <div id="cw-active-section" class="bs-stack-4">
    {{-- KPI Summary Cards (Realtime Updated) --}}
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">Total Washing</span>
                <div class="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-soap"></i>
                </div>
            </div>
            <p id="kpi-total" class="fs-3 fw-bold text-body">{{ $stats['total'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Record sesuai filter aktif</p>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">On Chassis</span>
                <div class="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-truck-moving"></i>
                </div>
            </div>
            <p id="kpi-on-chassis" class="fs-3 fw-bold text-primary">{{ $stats['on_chassis'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Pencucian di atas sasis truk</p>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">On Container Yard</span>
                <div class="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
            </div>
            <p id="kpi-on-yard" class="fs-3 fw-bold text-success">{{ $stats['on_yard'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Pencucian di area yard</p>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">Sapu / Cuci</span>
                <div class="w-9 h-9 rounded-3 surface-soft-cyan text-info d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-broom"></i>
                </div>
            </div>
            <p id="kpi-cleaning-ratio" class="fs-3 fw-bold text-info">{{ $stats['sapu'] ?? 0 }} / {{ $stats['cuci'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Perbandingan tipe cleaning</p>
        </div>
    </div>

    {{-- Realtime Filter & Data Table Card --}}
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm">
        <div class="p-3 p-sm-4 border-bottom border-secondary-subtle cw-filter-bar-wrap">
            <div class="cw-filter-bar">
                {{-- Live Search Input --}}
                <div class="cw-filter-search position-relative">
                    <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 fs-xs text-body-secondary"></i>
                    <input
                        type="text"
                        id="cw-search-input"
                        value="{{ $search ?? '' }}"
                        autocomplete="off"
                        placeholder="Cari no. kontainer, customer, atau PIC..."
                        class="w-100 ps-3 pe-3 py-2 fs-xs fw-medium bg-body border border-secondary-subtle rounded-3 text-body"
                    >
                    <button type="button" id="cw-search-clear" onclick="cwEngine.clearSearch()" class="d-none position-absolute right-2.5 top-1/2 text-body-secondary cursor-pointer" title="Bersihkan pencarian">
                        <i class="fa-solid fa-circle-xmark fs-xs"></i>
                    </button>
                </div>

                {{-- Filter Tipe Washing --}}
                <select id="cw-filter-washing" class="cw-filter-select px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer">
                    <option value="all" {{ ($washingFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua Tipe Washing</option>
                    <option value="on chassis" {{ ($washingFilter ?? '') === 'on chassis' ? 'selected' : '' }}>On Chassis</option>
                    <option value="on container yard" {{ ($washingFilter ?? '') === 'on container yard' ? 'selected' : '' }}>On Container Yard</option>
                </select>

                {{-- Filter Tipe Cleaning --}}
                <select id="cw-filter-cleaning" class="cw-filter-select px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer">
                    <option value="all" {{ ($cleaningFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua Tipe Cleaning</option>
                    <option value="sapu" {{ ($cleaningFilter ?? '') === 'sapu' ? 'selected' : '' }}>Sapu</option>
                    <option value="cuci" {{ ($cleaningFilter ?? '') === 'cuci' ? 'selected' : '' }}>Cuci</option>
                </select>

                {{-- Filter PIC Washing --}}
                <select id="cw-filter-pic" class="cw-filter-select px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer">
                    <option value="all" {{ ($picFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua PIC Washing</option>
                    @foreach($picOptions as $pic)
                        <option value="{{ $pic['user_washing_id'] }}" {{ (string) ($picFilter ?? 'all') === (string) $pic['user_washing_id'] ? 'selected' : '' }}>{{ $pic['name'] }}</option>
                    @endforeach
                </select>

                {{-- Filter Datepicker Range (ReactJS - Default Bulan Ini) --}}
                <div id="cw-date-range-filter-anchor"
                    class="cw-filter-date"
                    data-default-start="{{ $defaultStartDate ?? date('Y-m-01') }}"
                    data-default-end="{{ $defaultEndDate ?? date('Y-m-t') }}"></div>

                <button type="button" id="cw-reset-btn" onclick="cwEngine.resetFilters()" class="cw-filter-reset d-none px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-rotate-left fs-2xs"></i>
                    <span>Reset</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-100 bs-divide-y fs-xs">
                <thead class="bg-body-tertiary">
                    <tr>
                        <th onclick="cwEngine.sortBy('container_washing_id')" class="py-3 ps-3 pe-3 text-start fw-bold text-uppercase text-body-secondary w-20 cursor-pointer user-select-none">
                            <span class="d-inline-flex align-items-center gap-1">ID <i id="sort-icon-container_washing_id" class="fa-solid fa-sort fs-2xs opacity-50"></i></span>
                        </th>
                        <th onclick="cwEngine.sortBy('container_number')" class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none">
                            <span class="d-inline-flex align-items-center gap-1">No. Kontainer <i id="sort-icon-container_number" class="fa-solid fa-sort fs-2xs opacity-50"></i></span>
                        </th>
                        <th onclick="cwEngine.sortBy('pic_name')" class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none">
                            <span class="d-inline-flex align-items-center gap-1">PIC <i id="sort-icon-pic_name" class="fa-solid fa-sort fs-2xs opacity-50"></i></span>
                        </th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Tipe Washing</th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Tipe Cleaning</th>
                        <th onclick="cwEngine.sortBy('washing_date_iso')" class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none">
                            <span class="d-inline-flex align-items-center gap-1">Tanggal <i id="sort-icon-washing_date_iso" class="fa-solid fa-sort fs-2xs opacity-50"></i></span>
                        </th>
                        <th class="py-3 ps-3 pe-3 text-end fw-bold text-uppercase text-body-secondary w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cw-table-body" class="bs-divide-y bg-body"></tbody>
            </table>
        </div>

        {{-- Realtime Pagination Bar --}}
        <div class="px-3 px-sm-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 fs-xs">
            <div class="text-body-secondary fw-medium">
                Menampilkan <span id="cw-info-start" class="fw-bold text-body">0</span> - <span id="cw-info-end" class="fw-bold text-body">0</span> dari <span id="cw-info-total" class="fw-bold text-body">0</span> data
            </div>
            <div class="d-flex align-items-center flex-wrap justify-content-between justify-content-sm-end gap-3">
                <div class="d-flex align-items-center gap-2 text-body-secondary fw-semibold">
                    <span>Tampil:</span>
                    <select id="cw-page-size" class="px-2 py-2 fs-xs fw-bold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <div id="cw-pagination-controls" class="d-flex align-items-center flex-wrap gap-2"></div>
            </div>
        </div>
    </div>
    </div>
</div>

{{-- ReactJS Mount Anchor: Modal Upload, Preview, Edit & Hapus File Container Washing --}}
<div id="cw-upload-modal-anchor"></div>

{{-- ============================================================== --}}
{{-- MODAL: HAPUS CONTAINER WASHING                                 --}}
{{-- ============================================================== --}}
<div id="modal-delete-washing" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3" onclick="if(event.target === this) closeDeleteWashingModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border border-secondary-subtle overflow-hidden animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
            <form id="form-delete-washing" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="p-3 text-center bs-stack-3">
                    <div class="w-12 h-12 mx-auto rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <h3 class="fs-5 fw-bold text-body">Pindahkan ke Sampah?</h3>
                    <p class="fs-xs text-body-secondary">
                        Riwayat washing untuk <strong id="delete-washing-name" class="text-body">kontainer ini</strong> beserta file dokumentasinya akan dipindahkan ke tab <strong>Sampah</strong> dan otomatis terhapus permanen dalam 30 hari.
                    </p>
                </div>
                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeDeleteWashingModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 bg-danger text-white fs-xs fw-bold shadow-sm cursor-pointer">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const containerWashingBaseUrl = @json(url('/super/container/washing'));
    const exportExcelBaseUrl = @json(route('super.container_washing_export_excel'));
    const exportPdfBaseUrl = @json(route('super.container_washing_export_pdf'));
    const defaultStartDate = @json($defaultStartDate ?? date('Y-m-01'));
    const defaultEndDate = @json($defaultEndDate ?? date('Y-m-t'));
    const rawWashingData = @json($washingRows ?? []);
    const dbContainers = @json($containerOptions ?? []);
    const dbUserWashings = @json($picOptions ?? []);

    function escapeHtmlStr(str) {
        return String(str ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    // =========================================================================
    // Realtime JavaScript Filter, Sort & Pagination Engine
    // =========================================================================
    const cwEngine = {
        data: rawWashingData,
        filtered: [],
        searchQuery: '',
        washingFilter: 'all',
        cleaningFilter: 'all',
        picFilter: 'all',
        defaultStartDate: defaultStartDate,
        defaultEndDate: defaultEndDate,
        startDate: defaultStartDate,
        endDate: defaultEndDate,
        sortColumn: 'container_washing_id',
        sortDirection: 'desc',
        currentPage: 1,
        pageSize: 10,

        init() {
            const searchEl = document.getElementById('cw-search-input');
            const washingEl = document.getElementById('cw-filter-washing');
            const cleaningEl = document.getElementById('cw-filter-cleaning');
            const picEl = document.getElementById('cw-filter-pic');
            const pageSizeEl = document.getElementById('cw-page-size');

            this.searchQuery = (searchEl?.value || '').trim().toLowerCase();
            this.washingFilter = washingEl?.value || 'all';
            this.cleaningFilter = cleaningEl?.value || 'all';
            this.picFilter = picEl?.value || 'all';
            this.startDate = this.defaultStartDate;
            this.endDate = this.defaultEndDate;
            this.pageSize = pageSizeEl?.value === 'all' ? 'all' : parseInt(pageSizeEl?.value || '10', 10);

            if (searchEl) {
                searchEl.addEventListener('input', (e) => {
                    this.searchQuery = e.target.value.trim().toLowerCase();
                    this.currentPage = 1;
                    this.update();
                });
            }
            if (washingEl) {
                washingEl.addEventListener('change', (e) => {
                    this.washingFilter = e.target.value;
                    this.currentPage = 1;
                    this.update();
                });
            }
            if (cleaningEl) {
                cleaningEl.addEventListener('change', (e) => {
                    this.cleaningFilter = e.target.value;
                    this.currentPage = 1;
                    this.update();
                });
            }
            if (picEl) {
                picEl.addEventListener('change', (e) => {
                    this.picFilter = e.target.value;
                    this.currentPage = 1;
                    this.update();
                });
            }
            if (this._dateRangeListener) {
                window.removeEventListener('cw:date-range-change', this._dateRangeListener);
            }
            this._dateRangeListener = (e) => {
                this.startDate = e?.detail?.startDate || '';
                this.endDate = e?.detail?.endDate || '';
                this.currentPage = 1;
                this.update();
            };
            window.addEventListener('cw:date-range-change', this._dateRangeListener);
            if (pageSizeEl) {
                pageSizeEl.addEventListener('change', (e) => {
                    this.pageSize = e.target.value === 'all' ? 'all' : parseInt(e.target.value, 10);
                    this.currentPage = 1;
                    this.update();
                });
            }

            if (window.location.search) {
                try {
                    window.history.replaceState({}, document.title, window.location.pathname);
                } catch (err) {}
            }

            this.update();
        },

        clearSearch() {
            const searchEl = document.getElementById('cw-search-input');
            if (searchEl) searchEl.value = '';
            this.searchQuery = '';
            this.currentPage = 1;
            this.update();
        },

        resetFilters() {
            const searchEl = document.getElementById('cw-search-input');
            const washingEl = document.getElementById('cw-filter-washing');
            const cleaningEl = document.getElementById('cw-filter-cleaning');
            const picEl = document.getElementById('cw-filter-pic');

            if (searchEl) searchEl.value = '';
            if (washingEl) washingEl.value = 'all';
            if (cleaningEl) cleaningEl.value = 'all';
            if (picEl) picEl.value = 'all';

            this.searchQuery = '';
            this.washingFilter = 'all';
            this.cleaningFilter = 'all';
            this.picFilter = 'all';
            this.startDate = this.defaultStartDate;
            this.endDate = this.defaultEndDate;
            window.dispatchEvent(new CustomEvent('cw:date-range-reset', {
                detail: { startDate: this.defaultStartDate, endDate: this.defaultEndDate }
            }));
            this.currentPage = 1;
            this.update();
        },

        sortBy(column) {
            if (this.sortColumn === column) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = column;
                this.sortDirection = 'asc';
            }
            this.update();
        },

        goToPage(page) {
            const totalPages = this.getTotalPages();
            if (page < 1 || page > totalPages) return;
            this.currentPage = page;
            this.renderTable();
            this.renderPagination();
        },

        getTotalPages() {
            if (this.pageSize === 'all' || this.filtered.length === 0) return 1;
            return Math.ceil(this.filtered.length / this.pageSize);
        },

        applyFiltersAndSort() {
            const q = this.searchQuery;

            this.filtered = this.data.filter((item) => {
                if (this.washingFilter !== 'all' && item.type_washing !== this.washingFilter) {
                    return false;
                }
                if (this.cleaningFilter !== 'all' && item.type_cleaning !== this.cleaningFilter) {
                    return false;
                }
                if (this.picFilter !== 'all' && String(item.pic_washing_id) !== String(this.picFilter)) {
                    return false;
                }
                if (this.startDate !== '' || this.endDate !== '') {
                    const iso = item.washing_date_iso || '';
                    if (!iso) return false;
                    const ymd = iso.slice(0, 10);
                    if (this.startDate !== '' && ymd < this.startDate) return false;
                    if (this.endDate !== '' && ymd > this.endDate) return false;
                }
                if (q) {
                    const haystack = `${item.container_washing_id} ${item.container_number} ${item.size} ${item.customer} ${item.pic_name} ${item.pic_email} ${item.type_washing} ${item.type_cleaning}`.toLowerCase();
                    if (!haystack.includes(q)) return false;
                }
                return true;
            });

            const col = this.sortColumn;
            const dir = this.sortDirection === 'asc' ? 1 : -1;
            this.filtered.sort((a, b) => {
                if (col === 'container_washing_id') {
                    return (Number(a[col]) - Number(b[col])) * dir;
                }
                return String(a[col] || '').localeCompare(String(b[col] || '')) * dir;
            });

            const totalPages = this.getTotalPages();
            if (this.currentPage > totalPages) this.currentPage = totalPages;
        },

        update() {
            this.applyFiltersAndSort();
            this.syncControlsUi();
            this.updateKpis();
            this.renderSortIcons();
            this.renderTable();
            this.renderPagination();
        },

        syncControlsUi() {
            const clearBtn = document.getElementById('cw-search-clear');
            const resetBtn = document.getElementById('cw-reset-btn');
            const isCustomDateRange = this.startDate !== this.defaultStartDate || this.endDate !== this.defaultEndDate;
            const hasFilter = this.searchQuery !== '' || this.washingFilter !== 'all' || this.cleaningFilter !== 'all' || this.picFilter !== 'all' || isCustomDateRange;

            if (clearBtn) clearBtn.classList.toggle('d-none', this.searchQuery === '');
            if (resetBtn) resetBtn.classList.toggle('d-none', !hasFilter);

            window.dispatchEvent(new CustomEvent('cw:filters-sync', {
                detail: {
                    search: this.searchQuery,
                    type_washing: this.washingFilter,
                    type_cleaning: this.cleaningFilter,
                    pic_washing_id: this.picFilter,
                    sort: this.sortColumn,
                    dir: this.sortDirection,
                }
            }));
        },

        updateKpis() {
            const total = this.filtered.length;
            let onChassis = 0, onYard = 0, sapu = 0, cuci = 0;
            this.filtered.forEach((item) => {
                if (item.type_washing === 'on chassis') onChassis++;
                else if (item.type_washing === 'on container yard') onYard++;
                if (item.type_cleaning === 'sapu') sapu++;
                else if (item.type_cleaning === 'cuci') cuci++;
            });

            const elTotal = document.getElementById('kpi-total');
            const elChassis = document.getElementById('kpi-on-chassis');
            const elYard = document.getElementById('kpi-on-yard');
            const elRatio = document.getElementById('kpi-cleaning-ratio');

            if (elTotal) elTotal.innerText = total;
            if (elChassis) elChassis.innerText = onChassis;
            if (elYard) elYard.innerText = onYard;
            if (elRatio) elRatio.innerText = `${sapu} / ${cuci}`;
        },

        renderSortIcons() {
            ['container_washing_id', 'container_number', 'pic_name', 'washing_date_iso'].forEach((col) => {
                const icon = document.getElementById('sort-icon-' + col);
                if (!icon) return;
                if (this.sortColumn === col) {
                    icon.className = this.sortDirection === 'asc'
                        ? 'fa-solid fa-sort-up fs-2xs text-indigo'
                        : 'fa-solid fa-sort-down fs-2xs text-indigo';
                } else {
                    icon.className = 'fa-solid fa-sort fs-2xs opacity-40';
                }
            });
        },

        renderTable() {
            const tbody = document.getElementById('cw-table-body');
            if (!tbody) return;

            const total = this.filtered.length;
            let pageItems = this.filtered;
            if (this.pageSize !== 'all') {
                const start = (this.currentPage - 1) * this.pageSize;
                pageItems = this.filtered.slice(start, start + this.pageSize);
            }

            if (pageItems.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 0 !important;">
                            <div class="max-w-sm mx-auto bs-stack-2 d-flex flex-column align-items-center justify-content-center" style="min-height: 300px; padding: 5rem 1.5rem;">
                                <div class="w-12 h-12 mx-auto rounded-4 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center fs-4">
                                    <i class="fa-solid fa-soap"></i>
                                </div>
                                <p class="fs-sm fw-bold text-body">${this.data.length === 0 ? 'Belum ada data Container Washing' : 'Tidak ada data yang cocok dengan filter'}</p>
                                <p class="fs-xs text-body-secondary">${this.data.length === 0 ? 'Klik <strong>Tambah Container Washing</strong> untuk mencatat kegiatan washing & cleaning kontainer.' : 'Coba ubah kata kunci pencarian atau klik tombol <strong>Reset</strong>.'}</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = pageItems.map((item) => {
                const twIsChassis = item.type_washing === 'on chassis';
                const tcIsCuci = item.type_cleaning === 'cuci';

                const twBadge = twIsChassis
                    ? 'border surface-soft-cyan text-primary border-info-subtle'
                    : 'border surface-soft-emerald text-success border-success-subtle';
                const tcBadge = tcIsCuci
                    ? 'border surface-soft-cyan text-info border-info-subtle'
                    : 'border surface-soft-amber text-warning border-warning-subtle';

                const twLabel = twIsChassis ? 'On Chassis' : 'On Container Yard';
                const tcLabel = tcIsCuci ? 'Cuci' : (item.type_cleaning ? item.type_cleaning.charAt(0).toUpperCase() + item.type_cleaning.slice(1) : '-');
                const washDateHtml = item.washing_date_display && item.washing_date_display !== '-'
                    ? `<div class="fw-semibold text-body">${escapeHtmlStr(item.washing_date_display)}</div>`
                    : `<div class="text-body-secondary">-</div>`;

                return `
                    <tr class="">
                        <td class="py-3 ps-3 pe-3 font-monospace fw-bold text-body-secondary">#${item.container_washing_id}</td>
                        <td class="px-3 py-3">
                            <div class="font-monospace fw-bold fs-sm text-indigo">${escapeHtmlStr(item.container_number)}</div>
                            <div class="fs-2xs text-body-secondary">${escapeHtmlStr(item.size)} • ${escapeHtmlStr(item.customer)}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="w-8 h-8 rounded-3 bg-gradient-cyan text-white fw-bold fs-2xs d-flex align-items-center justify-content-center flex-shrink-0">
                                    ${escapeHtmlStr(item.pic_initials)}
                                </div>
                                <div>
                                    <p class="fw-bold text-body">${escapeHtmlStr(item.pic_name)}</p>
                                    <p class="fs-2xs text-body-secondary">${escapeHtmlStr(item.pic_email)}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3">
                            <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold border ${twBadge}">
                                <i class="fa-solid ${twIsChassis ? 'fa-truck-moving' : 'fa-warehouse'} fs-2xs"></i>
                                ${twLabel}
                            </span>
                        </td>
                        <td class="px-3 py-3">
                            <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold border ${tcBadge}">
                                <i class="fa-solid ${tcIsCuci ? 'fa-droplet' : 'fa-broom'} fs-2xs"></i>
                                ${escapeHtmlStr(tcLabel)}
                            </span>
                        </td>
                        <td class="px-3 py-3 text-body-secondary fw-medium">
                            ${washDateHtml}
                            <div class="fs-2xs text-body-secondary">Input: ${escapeHtmlStr(item.created_at_display)}</div>
                        </td>
                        <td class="py-3 ps-3 pe-3 text-end">
                            <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                <button
                                    type="button"
                                    onclick="openUploadWashingModal(${item.container_washing_id}, '${escapeHtmlStr(item.container_number).replace(/'/g, "\\'")}')"
                                    class="position-relative w-8 h-8 rounded-3 ${Number(item.files_count || 0) > 0 ? 'border surface-soft-emerald text-success border-success-subtle' : 'border surface-soft-cyan text-info border-info-subtle'} border fs-xs d-inline-flex align-items-center justify-content-center cursor-pointer"
                                    title="${Number(item.files_count || 0) > 0 ? 'Preview & Upload Dokumentasi (' + Number(item.files_count) + ' file)' : 'Upload File Gambar / PDF'}"
                                    aria-label="Upload File Gambar / PDF"
                                >
                                    <i class="fa-solid ${Number(item.files_count || 0) > 0 ? 'fa-images' : 'fa-cloud-arrow-up'}"></i>
                                    ${Number(item.files_count || 0) > 0 ? '<span class="position-absolute -top-1 -right-1 w-2.5 h-2.5 rounded-pill bg-success text-white"></span>' : ''}
                                </button>
                                <button type="button"
                                    data-href="${containerWashingBaseUrl}/${encodeURIComponent(item.container_washing_id)}"
                                    class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle fs-xs d-inline-flex align-items-center justify-content-center cursor-pointer"
                                    title="Detail Container Washing"
                                    aria-label="Detail Container Washing"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <button type="button"
                                    data-href="${containerWashingBaseUrl}/${encodeURIComponent(item.container_washing_id)}/edit"
                                    class="w-8 h-8 rounded-3 surface-soft-amber text-warning border border-warning-subtle fs-xs d-inline-flex align-items-center justify-content-center cursor-pointer"
                                    title="Edit Container Washing"
                                    aria-label="Edit Container Washing"
                                >
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button
                                    type="button"
                                    onclick="openDeleteWashingModal(${item.container_washing_id}, '${escapeHtmlStr(item.container_number).replace(/'/g, "\\'")}')"
                                    class="w-8 h-8 rounded-3 surface-soft-rose text-danger border border-danger-subtle fs-xs d-inline-flex align-items-center justify-content-center cursor-pointer"
                                    title="Hapus Container Washing"
                                    aria-label="Hapus Container Washing"
                                >
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        },

        renderPagination() {
            const total = this.filtered.length;
            const totalPages = this.getTotalPages();
            const startIdx = total === 0 ? 0 : (this.pageSize === 'all' ? 1 : (this.currentPage - 1) * this.pageSize + 1);
            const endIdx = total === 0 ? 0 : (this.pageSize === 'all' ? total : Math.min(this.currentPage * this.pageSize, total));

            const startEl = document.getElementById('cw-info-start');
            const endEl = document.getElementById('cw-info-end');
            const totalEl = document.getElementById('cw-info-total');
            if (startEl) startEl.innerText = startIdx;
            if (endEl) endEl.innerText = endIdx;
            if (totalEl) totalEl.innerText = total;

            const container = document.getElementById('cw-pagination-controls');
            if (!container) return;

            if (total === 0 || totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = `
                <button type="button" onclick="cwEngine.goToPage(${this.currentPage - 1})" ${this.currentPage <= 1 ? 'disabled' : ''} class="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary fw-semibold cursor-pointer">
                    <i class="fa-solid fa-chevron-left fs-2xs"></i>
                </button>
            `;

            const pages = [];
            for (let p = 1; p <= totalPages; p++) {
                if (p === 1 || p === totalPages || Math.abs(p - this.currentPage) <= 1) {
                    pages.push(p);
                } else if (pages[pages.length - 1] !== '...') {
                    pages.push('...');
                }
            }

            pages.forEach((p) => {
                if (p === '...') {
                    html += `<span class="px-2 text-body-secondary">...</span>`;
                } else {
                    const activeCls = p === this.currentPage
                        ? 'border btn-indigo text-white border-primary-subtle shadow-sm'
                        : 'border bg-body text-body-secondary border-secondary-subtle';
                    html += `<button type="button" onclick="cwEngine.goToPage(${p})" class="px-3 py-2 rounded-3 border fw-bold fs-xs cursor-pointer ${activeCls}">${p}</button>`;
                }
            });

            html += `
                <button type="button" onclick="cwEngine.goToPage(${this.currentPage + 1})" ${this.currentPage >= totalPages ? 'disabled' : ''} class="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary fw-semibold cursor-pointer">
                    <i class="fa-solid fa-chevron-right fs-2xs"></i>
                </button>
            `;

            container.innerHTML = html;
        }
    };

    // =========================================================================
    // Modal Upload (ReactJS) & Hapus (ReactJS) Container Washing
    // =========================================================================
    function openUploadWashingModal(washingId, cNum) {
        const rowItem = rawWashingData.find((r) => Number(r.container_washing_id) === Number(washingId));
        window.dispatchEvent(new CustomEvent('cw:open-upload-modal', {
            detail: {
                id: washingId,
                cNum: cNum || (rowItem ? rowItem.container_number : ''),
                files: (rowItem && Array.isArray(rowItem.files)) ? rowItem.files : [],
                washingOptions: rawWashingData,
            }
        }));
    }

    function openDeleteWashingModal(washingId, cNum) {
        window.dispatchEvent(new CustomEvent('cw:open-delete-modal', {
            detail: {
                id: washingId,
                label: (cNum || 'Container') + ' (#' + washingId + ')'
            }
        }));
    }
    function closeDeleteWashingModal() {
        document.getElementById('modal-delete-washing')?.classList.add('d-none');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeDeleteWashingModal();
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            cwEngine.init();
        });
    } else {
        cwEngine.init();
    }
</script>
@endsection
