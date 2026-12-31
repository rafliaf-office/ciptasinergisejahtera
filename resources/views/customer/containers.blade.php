@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
@php
    $records = collect($containerRecords ?? []);
    $totalCount = $records->count();
    $activeCount = $records->filter(fn ($r) => ($r['cy'] ?? '') === 'active' && ($r['condition'] ?? '') !== 'depot out')->count();
    $depotOutCount = $records->filter(fn ($r) => ($r['condition'] ?? '') === 'depot out' || ($r['cy'] ?? '') === 'inactive')->count();
    $totalTeus = $records->sum('teus');
@endphp

<div class="bs-stack-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-11 h-11 rounded-3 surface-soft-cyan border border-info-subtle d-flex align-items-center justify-content-center text-primary shadow-sm flex-shrink-0">
                <i class="fa-solid fa-boxes-stacked fs-5"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Master Data Container</h1>
                    @if(!empty($customer))
                        <span class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                            {{ $customer->short_name ?: $customer->name }}
                        </span>
                    @endif
                </div>
                <p class="fs-sm text-body-secondary mt-1">Daftar seluruh kontainer terdaftar milik perusahaan Anda beserta status yard, ukuran, grade, dan lokasi penumpukan.</p>
            </div>
        </div>
        @if(!empty($customer))
            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                <a href="{{ route('customer.container_create') }}"
                    class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-plus fs-xs"></i>
                    <span>Tambah Container</span>
                </a>
                @if(str_contains(strtoupper((string) $customer->name), 'ICON') || str_contains(strtoupper((string) $customer->short_name), 'ICON'))
                    <button type="button" onclick="openImportContainerModal()"
                        class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-file-import fs-xs"></i>
                        <span>Import Container</span>
                    </button>
                    <a href="{{ route('customer.container_template') }}"
                        class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer" title="Download Template Excel">
                        <i class="fa-solid fa-download fs-xs text-indigo"></i>
                        <span>Template</span>
                    </a>
                @endif
            </div>
        @endif
    </div>

    @if(empty($customer))
        <div class="p-3 rounded-3 surface-soft-amber border border-warning-subtle text-warning d-flex align-items-center gap-3">
            <i class="fa-solid fa-triangle-exclamation fs-5 text-warning"></i>
            <span class="fs-sm fw-medium">Akun Anda belum terhubung dengan data Customer. Silakan hubungi administrator depo.</span>
        </div>
    @endif

    <!-- KPI Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <div class="bg-body rounded-3 border border-secondary-subtle p-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                <span>Total Kontainer</span>
                <span class="w-2 h-2 rounded-pill bg-primary text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="cust-kpi-total" class="fs-3 fw-bold text-body">{{ $totalCount }}</span>
                <span class="fs-xs text-body-secondary fw-medium">Unit</span>
            </div>
        </div>

        <div class="bg-body rounded-3 border border-success-subtle p-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between fs-xs fw-semibold text-success">
                <span>Aktif di Yard (Depo)</span>
                <span class="w-2 h-2 rounded-pill bg-success text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="cust-kpi-active" class="fs-3 fw-bold text-success">{{ $activeCount }}</span>
                <span class="fs-xs text-success fw-medium">Box</span>
            </div>
        </div>

        <div class="bg-body rounded-3 border border-warning-subtle p-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between fs-xs fw-semibold text-warning">
                <span>Depot Out</span>
                <span class="w-2 h-2 rounded-pill btn-amber"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="cust-kpi-out" class="fs-3 fw-bold text-warning">{{ $depotOutCount }}</span>
                <span class="fs-xs text-warning fw-medium">Box</span>
            </div>
        </div>

        <div class="bg-body rounded-3 border border-primary-subtle p-3 shadow-sm">
            <div class="d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                <span>Total Kapasitas (TEUs)</span>
                <span class="w-2 h-2 rounded-pill btn-indigo"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span id="cust-kpi-teus" class="fs-3 fw-bold text-indigo">{{ number_format($totalTeus, 1) }}</span>
                <span class="fs-xs text-indigo fw-medium">TEUs</span>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fs-sm fw-bold text-body">Daftar Kontainer Customer</h2>
                <span id="cust-table-badge" class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-semibold font-monospace">{{ $totalCount }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button type="button" onclick="openBatchEditContainerModal()"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-primary surface-soft-cyan border border-info-subtle rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                    <span>Edit Batch</span>
                    <span id="cust-batch-selected-badge" class="d-none px-2 py-1 fs-xs rounded-pill bg-blue-200 text-primary fw-bold font-monospace">0</span>
                </button>
                <div class="fs-xs text-body-secondary d-none d-sm-flex align-items-center gap-2">
                    <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                    <span>Realtime Filter</span>
                </div>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3 align-items-center">
            <div class="bs-lg-col-span-2 position-relative">
                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                    <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                </div>
                <input autocomplete="off" type="text" id="cust-search-input" oninput="custContainerEngine.applyFilters()"
                    placeholder="Cari nomor kontainer, lokasi blok, atau catatan..."
                    class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400">
            </div>

            <div>
                <select id="cust-filter-size" onchange="custContainerEngine.applyFilters()"
                    class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body-secondary cursor-pointer">
                    <option value="">Semua Ukuran</option>
                    @foreach($sizesList as $sz)
                        <option value="{{ $sz }}">{{ $sz }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select id="cust-filter-condition" onchange="custContainerEngine.applyFilters()"
                    class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body-secondary cursor-pointer">
                    <option value="">Semua Kondisi</option>
                    <option value="available">Available (Di Yard)</option>
                    <option value="stuffing">Stuffing</option>
                    <option value="stripping">Stripping</option>
                    <option value="depot out">Depot Out</option>
                </select>
            </div>

            <div class="d-flex align-items-center gap-2">
                <select id="cust-filter-grade" onchange="custContainerEngine.applyFilters()"
                    class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body-secondary cursor-pointer">
                    <option value="">Semua Grade</option>
                    @foreach($gradesList as $gr)
                        <option value="{{ $gr }}">{{ $gr }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="custContainerEngine.resetFilters()"
                    class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer flex-shrink-0" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="w-100 bs-divide-y fs-sm text-nowrap">
                <thead class="bg-body-tertiary fs-xs fw-bold text-body-secondary text-uppercase">
                    <tr>
                        <th class="py-3 ps-3 pe-2 text-center w-10">
                            <input type="checkbox" id="cust-select-all" onchange="custContainerEngine.toggleSelectAll(this.checked)"
                                class="border w-4 h-4 rounded-2 border-secondary-subtle text-primary cursor-pointer" title="Pilih Semua di Halaman Ini">
                        </th>
                        <th class="py-3 px-3 text-center w-12">No</th>
                        <th class="py-3 px-3 text-start">Nomor Kontainer</th>
                        <th class="py-3 px-3 text-start">Ukuran / TEUs</th>
                        <th class="py-3 px-3 text-start">Grade</th>
                        <th class="py-3 px-3 text-start">Kategori</th>
                        <th class="py-3 px-3 text-start">Ownership</th>
                        <th class="py-3 px-3 text-start">Kondisi</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cust-container-tbody" class="bs-divide-y bg-body"></tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 fs-xs text-body-secondary">
            <div class="d-flex align-items-center gap-3">
                <span>Tampilkan</span>
                <select id="cust-page-size" onchange="custContainerEngine.onPageSizeChange(this.value)"
                    class="px-2 py-1 bg-body border border-secondary-subtle rounded-2 fs-xs fw-semibold cursor-pointer">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">Semua</option>
                </select>
                <span id="cust-page-info">Menampilkan 0 data</span>
            </div>
            <div id="cust-pagination-controls" class="d-flex align-items-center gap-1"></div>
        </div>
    </div>
</div>

<script>
const rawCustomerContainers = @json($containerRecords ?? []);

const custContainerEngine = {
    data: rawCustomerContainers,
    filtered: [...rawCustomerContainers],
    selectedIds: new Set(),
    currentPage: 1,
    pageSize: 10,

    init() {
        this.applyFilters();
    },

    toggleSelectAll(checked) {
        const start = (this.currentPage - 1) * this.pageSize;
        const pageItems = this.filtered.slice(start, start + this.pageSize);
        pageItems.forEach(item => {
            const idStr = String(item.container_id);
            if (checked) this.selectedIds.add(idStr);
            else this.selectedIds.delete(idStr);
        });
        this.render();
    },

    toggleSelectItem(id, checked) {
        const idStr = String(id);
        if (checked) this.selectedIds.add(idStr);
        else this.selectedIds.delete(idStr);
        this.syncSelectUI();
    },

    syncSelectUI() {
        const badge = document.getElementById('cust-batch-selected-badge');
        if (badge) {
            badge.innerText = this.selectedIds.size;
            badge.classList.toggle('d-none', this.selectedIds.size === 0);
        }
        const selectAll = document.getElementById('cust-select-all');
        if (selectAll) {
            const start = (this.currentPage - 1) * this.pageSize;
            const pageItems = this.filtered.slice(start, start + this.pageSize);
            selectAll.checked = pageItems.length > 0 && pageItems.every(i => this.selectedIds.has(String(i.container_id)));
        }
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

    applyFilters() {
        const q = (document.getElementById('cust-search-input')?.value || '').toLowerCase().trim();
        const fSize = (document.getElementById('cust-filter-size')?.value || '').toLowerCase().trim();
        const fCond = (document.getElementById('cust-filter-condition')?.value || '').toLowerCase().trim();
        const fGrade = (document.getElementById('cust-filter-grade')?.value || '').toLowerCase().trim();

        this.filtered = this.data.filter(item => {
            if (q) {
                const hay = `${item.container_number} ${item.size_code} ${item.size_name} ${item.location_display} ${item.note} ${item.category} ${item.ownership}`.toLowerCase();
                if (!hay.includes(q)) return false;
            }
            if (fSize && String(item.size_code || '').toLowerCase() !== fSize) return false;
            if (fCond && String(item.condition || '').toLowerCase() !== fCond) return false;
            if (fGrade && String(item.grade || '').toLowerCase() !== fGrade) return false;
            return true;
        });

        this.currentPage = 1;
        this.render();
    },

    resetFilters() {
        const s = document.getElementById('cust-search-input');
        const sz = document.getElementById('cust-filter-size');
        const cd = document.getElementById('cust-filter-condition');
        const gr = document.getElementById('cust-filter-grade');
        if (s) s.value = '';
        if (sz) sz.value = '';
        if (cd) cd.value = '';
        if (gr) gr.value = '';
        this.applyFilters();
    },

    onPageSizeChange(val) {
        this.pageSize = val === 'all' ? 999999 : (parseInt(val, 10) || 10);
        this.currentPage = 1;
        this.render();
    },

    goToPage(page) {
        const totalPages = Math.max(1, Math.ceil(this.filtered.length / this.pageSize));
        this.currentPage = Math.min(Math.max(1, page), totalPages);
        this.render();
    },

    render() {
        const tbody = document.getElementById('cust-container-tbody');
        const badge = document.getElementById('cust-table-badge');
        if (badge) badge.innerText = this.filtered.length;

        const kpiTotal = document.getElementById('cust-kpi-total');
        const kpiActive = document.getElementById('cust-kpi-active');
        const kpiOut = document.getElementById('cust-kpi-out');
        const kpiTeus = document.getElementById('cust-kpi-teus');
        if (kpiTotal) kpiTotal.innerText = this.filtered.length;
        if (kpiActive) kpiActive.innerText = this.filtered.filter(r => r.cy === 'active' && r.condition !== 'depot out').length;
        if (kpiOut) kpiOut.innerText = this.filtered.filter(r => r.condition === 'depot out' || r.cy === 'inactive').length;
        if (kpiTeus) kpiTeus.innerText = this.filtered.reduce((acc, r) => acc + (parseFloat(r.teus) || 0), 0).toFixed(1);

        if (!tbody) return;

        if (this.filtered.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="py-3 text-center text-body-secondary">
                        <i class="fa-solid fa-box-open fs-3 mb-2 d-block text-light"></i>
                        <span class="fs-sm fw-semibold text-body-secondary d-block">Tidak ada data kontainer ditemukan</span>
                        <span class="fs-xs text-body-secondary">Coba ubah kata kunci pencarian atau reset filter.</span>
                    </td>
                </tr>
            `;
            this.renderPagination();
            return;
        }

        const start = (this.currentPage - 1) * this.pageSize;
        const pageItems = this.filtered.slice(start, start + this.pageSize);

        tbody.innerHTML = pageItems.map((item, idx) => {
            const cond = String(item.condition || 'available').toLowerCase();
            const isOut = cond === 'depot out' || item.cy === 'inactive';
            const condBadge = isOut
                ? '<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-amber text-warning border border-warning-subtle">Depot Out</span>'
                : `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle text-capitalize">${this.escapeHtml(cond)}</span>`;

            return `
                <tr class="">
                    <td class="py-3 ps-3 pe-2 text-center">
                        <input type="checkbox" value="${item.container_id}" onchange="custContainerEngine.toggleSelectItem('${item.container_id}', this.checked)"
                            ${this.selectedIds.has(String(item.container_id)) ? 'checked' : ''}
                            class="border w-4 h-4 rounded-2 border-secondary-subtle text-primary cursor-pointer">
                    </td>
                    <td class="py-3 px-3 text-center fs-xs fw-semibold text-body-secondary">${start + idx + 1}</td>
                    <td class="py-3 px-3 text-nowrap">
                        <span class="font-monospace fw-bold text-body fs-xs">${this.escapeHtml(item.container_number)}</span>
                        <span class="d-block fs-2xs text-body-secondary font-monospace">ID #${item.container_id}</span>
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        <span class="fs-xs fw-bold text-body">${this.escapeHtml(item.size_code)}</span>
                        <span class="d-block fs-2xs text-body-secondary">${this.escapeHtml(item.teus)} TEUs</span>
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                            ${this.escapeHtml(item.grade)}
                        </span>
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        ${item.category && item.category !== '-'
                            ? `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">${this.escapeHtml(item.category)}</span>`
                            : `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-medium bg-body-tertiary text-body-secondary border border-secondary-subtle">-</span>`}
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        ${(() => {
                            const own = String(item.ownership || '-').trim();
                            if (!own || own === '-') {
                                return '<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-medium bg-body-tertiary text-body-secondary border border-secondary-subtle">-</span>';
                            }
                            const isRent = own.toLowerCase().includes('rent') || own.toLowerCase().includes('sewa');
                            const ownCls = isRent
                                ? 'border surface-soft-amber text-warning border-warning-subtle'
                                : 'border surface-soft-emerald text-success border-success-subtle';
                            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold border ${ownCls}">${this.escapeHtml(own)}</span>`;
                        })()}
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        ${condBadge}
                    </td>
                    <td class="py-3 px-3 text-end text-nowrap">
                        <div class="d-inline-flex align-items-center justify-content-end gap-2">
                            <a href="${this.escapeHtml(item.detail_url)}" class="p-2 text-primary rounded-3 cursor-pointer" title="Lihat Detail Container">
                                <i class="fa-solid fa-eye fs-xs"></i>
                            </a>
                            <a href="${this.escapeHtml(item.edit_url)}" class="p-2 text-warning rounded-3 cursor-pointer" title="Edit Container">
                                <i class="fa-solid fa-pen-to-square fs-xs"></i>
                            </a>
                            <button type="button" onclick="openDeleteContainerModal('${this.escapeHtml(item.delete_url)}', '${this.escapeHtml(item.container_number)}')"
                                class="p-2 text-danger rounded-3 cursor-pointer" title="Hapus Container">
                                <i class="fa-solid fa-trash-can fs-xs"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        this.renderPagination();
        this.syncSelectUI();
    },

    renderPagination() {
        const total = this.filtered.length;
        const infoEl = document.getElementById('cust-page-info');
        const ctrlEl = document.getElementById('cust-pagination-controls');

        const start = total === 0 ? 0 : ((this.currentPage - 1) * this.pageSize) + 1;
        const end = Math.min(total, this.currentPage * this.pageSize);
        if (infoEl) infoEl.innerText = `Menampilkan ${start} - ${end} dari ${total} kontainer`;

        if (!ctrlEl) return;
        const totalPages = Math.max(1, Math.ceil(total / this.pageSize));
        if (totalPages <= 1) {
            ctrlEl.innerHTML = '';
            return;
        }

        let html = `<button type="button" onclick="custContainerEngine.goToPage(${this.currentPage - 1})" ${this.currentPage <= 1 ? 'disabled' : ''} class="px-2 py-1 rounded-2 border border-secondary-subtle bg-body cursor-pointer">&laquo;</button>`;
        const maxShow = 5;
        let pStart = Math.max(1, this.currentPage - 2);
        let pEnd = Math.min(totalPages, pStart + maxShow - 1);
        if (pEnd - pStart < maxShow - 1) pStart = Math.max(1, pEnd - maxShow + 1);

        for (let p = pStart; p <= pEnd; p++) {
            const activeCls = p === this.currentPage
                ? 'border bg-primary text-white border-info-subtle fw-bold'
                : 'border bg-body text-body-secondary border-secondary-subtle';
            html += `<button type="button" onclick="custContainerEngine.goToPage(${p})" class="px-2 py-1 rounded-2 border ${activeCls} cursor-pointer">${p}</button>`;
        }
        html += `<button type="button" onclick="custContainerEngine.goToPage(${this.currentPage + 1})" ${this.currentPage >= totalPages ? 'disabled' : ''} class="px-2 py-1 rounded-2 border border-secondary-subtle bg-body cursor-pointer">&raquo;</button>`;
        ctrlEl.innerHTML = html;
    }
};

document.addEventListener('DOMContentLoaded', () => custContainerEngine.init());

function openDeleteContainerModal(deleteUrl, containerNumber) {
    const modal = document.getElementById('deleteContainerModal');
    const form = document.getElementById('delete-container-form');
    const numEl = document.getElementById('delete-container-number');
    if (form) form.action = deleteUrl;
    if (numEl) numEl.innerText = containerNumber || '-';
    if (modal) modal.classList.remove('d-none');
}

function closeDeleteContainerModal() {
    document.getElementById('deleteContainerModal')?.classList.add('d-none');
}

function openImportContainerModal() {
    document.getElementById('importContainerModal')?.classList.remove('d-none');
}

function closeImportContainerModal() {
    document.getElementById('importContainerModal')?.classList.add('d-none');
}

function openBatchEditContainerModal() {
    if (custContainerEngine.selectedIds.size === 0) {
        alert('Silakan centang minimal 1 kontainer terlebih dahulu untuk melakukan Edit Batch.');
        return;
    }

    const hiddenEl = document.getElementById('cust-batch-hidden-inputs');
    if (hiddenEl) {
        hiddenEl.innerHTML = '';
        custContainerEngine.selectedIds.forEach(id => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'selected_ids[]';
            inp.value = id;
            hiddenEl.appendChild(inp);
        });
    }

    const badgeEl = document.getElementById('cust-batch-modal-count');
    const footerEl = document.getElementById('cust-batch-footer-count');
    if (badgeEl) badgeEl.innerText = `${custContainerEngine.selectedIds.size} Kontainer`;
    if (footerEl) footerEl.innerText = custContainerEngine.selectedIds.size;

    document.getElementById('batchEditContainerModal')?.classList.remove('d-none');
}

function closeBatchEditContainerModal() {
    document.getElementById('cust-batch-edit-form')?.reset();
    document.getElementById('batchEditContainerModal')?.classList.add('d-none');
}
</script>

<!-- Modal Edit Batch Container -->
<div id="batchEditContainerModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center" onclick="if(event.target === this) closeBatchEditContainerModal()">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-2xl w-100 overflow-hidden">
        <div class="bg-gradient-indigo px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-pen-to-square fs-6"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fw-bold fs-6">Edit Batch Container</h3>
                        <span id="cust-batch-modal-count" class="px-2 py-1 rounded-pill bg-body text-white font-monospace fs-xs fw-semibold">0 Kontainer</span>
                    </div>
                    <p class="fs-xs text-primary">Hanya komponen yang diubah yang akan memperbarui data kontainer terpilih.</p>
                </div>
            </div>
            <button type="button" onclick="closeBatchEditContainerModal()" class="text-white p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('customer.container_batch_update') }}" method="POST" id="cust-batch-edit-form" class="p-3 bs-stack-3">
            @csrf
            <div id="cust-batch-hidden-inputs"></div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Ukuran / Tipe ISO</label>
                    <select name="container_size_id" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body cursor-pointer">
                        <option value="keep">-- Jangan Ubah --</option>
                        @foreach($sizes ?? [] as $sz)
                            <option value="{{ $sz->container_size_id }}">{{ $sz->code }} - {{ $sz->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Grade Kelayakan</label>
                    <select name="container_grade_id" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body cursor-pointer">
                        <option value="keep">-- Jangan Ubah --</option>
                        @foreach($grades ?? [] as $gr)
                            <option value="{{ $gr->container_grade_id }}">{{ $gr->container_grade_name ?? $gr->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kategori Kontainer</label>
                    <select name="container_category_id" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body cursor-pointer">
                        <option value="keep">-- Jangan Ubah --</option>
                        @foreach($categories ?? [] as $cat)
                            <option value="{{ $cat->container_category_id }}">{{ $cat->name }} ({{ $cat->code ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Ownership</label>
                    <select name="container_ownership_id" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body cursor-pointer">
                        <option value="keep">-- Jangan Ubah --</option>
                        @foreach($ownerships ?? [] as $own)
                            <option value="{{ $own->container_ownership_id }}">
                                {{ $own->ownership_name }}{{ !empty($own->ownership_name_2) ? ' (' . $own->ownership_name_2 . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kondisi</label>
                    <select name="condition" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body cursor-pointer">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="available">Available</option>
                        <option value="stuffing">Stuffing</option>
                        <option value="stripping">Stripping</option>
                        <option value="depot out">Depot Out</option>
                    </select>
                </div>

                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Catatan</label>
                    <textarea name="note" rows="2" placeholder="-- Jangan Ubah (Biarkan Kosong) --"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body"></textarea>
                </div>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                <span class="fs-xs text-body-secondary"><span id="cust-batch-footer-count" class="fw-bold text-body">0</span> kontainer akan diperbarui</span>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeBatchEditContainerModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Batch
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Container (Khusus PT ICON / ICONLINE) -->
<div id="importContainerModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center" onclick="if(event.target === this) closeImportContainerModal()">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-xl w-100 overflow-hidden">
        <div class="bg-gradient-indigo px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-file-excel fs-6"></i>
                </div>
                <div>
                    <h3 class="fw-bold fs-6">Import Data Container</h3>
                    <p class="fs-xs text-indigo">Khusus {{ $customer->name ?? 'PT ICON / ICONLINE' }} (user_id #{{ auth()->id() }} &bull; customer_id #{{ $customer->customer_id ?? '-' }})</p>
                </div>
            </div>
            <button type="button" onclick="closeImportContainerModal()" class="text-white p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('customer.container_import') }}" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-3">
            @csrf
            <div class="p-3 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs text-indigo bs-stack-2">
                <p class="fw-bold">Urutan Kolom Header Excel (.xlsx / .xls / .csv):</p>
                <p class="font-monospace fs-2xs bg-body px-2 py-2 rounded-3 border border-primary-subtle overflow-x-auto text-nowrap">
                    No | No Kontainer | Kode Tipe Kontainer | Ownership | Nilai | Depot | Kepemilikan | Deskripsi
                </p>
            </div>

            <div>
                <label for="cust-import-file" class="d-block fs-xs fw-bold text-body-secondary mb-2">Pilih File Excel / CSV <span class="text-danger">*</span></label>
                <input type="file" id="cust-import-file" name="file" required accept=".xlsx,.xls,.csv"
                    class="w-100 fs-xs text-body-secondary border border-secondary-subtle rounded-3 p-2 bg-body cursor-pointer">
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-3">
                <a href="{{ route('customer.container_template') }}" class="fs-xs fw-semibold text-indigo">
                    <i class="fa-solid fa-download me-1"></i> Download Template Excel
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeImportContainerModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-upload me-1"></i> Proses Import
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Container -->
<div id="deleteContainerModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center" onclick="if(event.target === this) closeDeleteContainerModal()">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-md w-100 overflow-hidden">
        <div class="p-3 text-center bs-stack-3">
            <div class="w-12 h-12 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center mx-auto">
                <i class="fa-solid fa-trash-can fs-5"></i>
            </div>
            <h3 class="fs-6 fw-bold text-body">Hapus Container?</h3>
            <p class="fs-xs text-body-secondary lh-lg">
                Anda yakin ingin menghapus kontainer <span id="delete-container-number" class="font-monospace fw-bold text-body">-</span> dari Master Data Container? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>
        <form id="delete-container-form" method="POST" action="" class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
            @csrf
            <button type="button" onclick="closeDeleteContainerModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
@endsection
