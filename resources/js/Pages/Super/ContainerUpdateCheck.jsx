import React, { useEffect, useMemo, useState } from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function DiffCell({ oldVal, newVal, changed }) {
    if (!changed) {
        return <span className="text-body-secondary">{oldVal || '-'}</span>;
    }
    return (
        <div className="d-flex flex-column">
            <span className="fs-2xs text-body-secondary text-decoration-line-through">{oldVal || '-'}</span>
            <span className="fw-bold text-success">→ {newVal || '-'}</span>
        </div>
    );
}

function buildPageNumbers(currentPage, totalPages) {
    if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }

    const pages = [1];
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(totalPages - 1, currentPage + 1);

    if (start > 2) pages.push('ellipsis-start');
    for (let p = start; p <= end; p++) {
        pages.push(p);
    }
    if (end < totalPages - 1) pages.push('ellipsis-end');
    pages.push(totalPages);

    return pages;
}

export default function ContainerUpdateCheck({
    title = 'Cek Preview Update Master Container',
    fileName = 'import.xlsx',
    uploadedAt = '-',
    customers = [],
    defaultCustomerId = '',
    rows = [],
    summary = { total: 0, will_update: 0, no_change: 0, not_found: 0 },
    commitUrl = '/super/container/import-update/commit',
    backUrl = '/super/container',
}) {
    const defaultSelected = useMemo(
        () => rows.filter((r) => r.status === 'will_update').map((r) => r.row_id),
        [rows]
    );
    const [selectedIds, setSelectedIds] = useState(defaultSelected);
    const [selectedCustomerId, setSelectedCustomerId] = useState(defaultCustomerId || '');
    const [committing, setCommitting] = useState(false);

    // Filters
    const [statusFilter, setStatusFilter] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [sizeFilter, setSizeFilter] = useState('all');
    const [ownershipFilter, setOwnershipFilter] = useState('all');
    const [gradeFilter, setGradeFilter] = useState('all');
    const [kepemilikanFilter, setKepemilikanFilter] = useState('all');
    const [changeTypeFilter, setChangeTypeFilter] = useState('all');

    // Pagination
    const [perPage, setPerPage] = useState(25);
    const [currentPage, setCurrentPage] = useState(1);

    const selectedIdSet = useMemo(() => new Set(selectedIds), [selectedIds]);

    // Auto-populated filter dropdown options from uploaded rows
    const filterOptions = useMemo(() => {
        const sizes = new Set();
        const ownerships = new Set();
        const grades = new Set();
        const kepemilikans = new Set();

        for (const r of rows) {
            if (r.old?.size && r.old.size !== '-') sizes.add(r.old.size);
            if (r.new?.size && r.new.size !== '-') sizes.add(r.new.size);

            if (r.old?.ownership && r.old.ownership !== '-') ownerships.add(r.old.ownership);
            if (r.new?.ownership && r.new.ownership !== '-') ownerships.add(r.new.ownership);

            if (r.old?.grade && r.old.grade !== '-') grades.add(r.old.grade);
            if (r.new?.grade && r.new.grade !== '-') grades.add(r.new.grade);

            if (r.old?.kepemilikan && r.old.kepemilikan !== '-') kepemilikans.add(r.old.kepemilikan);
            if (r.new?.kepemilikan && r.new.kepemilikan !== '-') kepemilikans.add(r.new.kepemilikan);
        }

        const sortAlpha = (set) => Array.from(set).sort((a, b) => a.localeCompare(b));
        return {
            sizes: sortAlpha(sizes),
            ownerships: sortAlpha(ownerships),
            grades: sortAlpha(grades),
            kepemilikans: sortAlpha(kepemilikans),
        };
    }, [rows]);

    const hasActiveFilters =
        statusFilter !== 'all' ||
        searchQuery.trim() !== '' ||
        sizeFilter !== 'all' ||
        ownershipFilter !== 'all' ||
        gradeFilter !== 'all' ||
        kepemilikanFilter !== 'all' ||
        changeTypeFilter !== 'all';

    const resetFilters = () => {
        setStatusFilter('all');
        setSearchQuery('');
        setSizeFilter('all');
        setOwnershipFilter('all');
        setGradeFilter('all');
        setKepemilikanFilter('all');
        setChangeTypeFilter('all');
        setCurrentPage(1);
    };

    const filteredRows = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return rows.filter((r) => {
            if (statusFilter !== 'all' && r.status !== statusFilter) return false;

            if (sizeFilter !== 'all' && r.old?.size !== sizeFilter && r.new?.size !== sizeFilter) {
                return false;
            }
            if (
                ownershipFilter !== 'all' &&
                r.old?.ownership !== ownershipFilter &&
                r.new?.ownership !== ownershipFilter
            ) {
                return false;
            }
            if (gradeFilter !== 'all' && r.old?.grade !== gradeFilter && r.new?.grade !== gradeFilter) {
                return false;
            }
            if (
                kepemilikanFilter !== 'all' &&
                r.old?.kepemilikan !== kepemilikanFilter &&
                r.new?.kepemilikan !== kepemilikanFilter
            ) {
                return false;
            }

            if (changeTypeFilter === 'size' && !r.changed?.size) return false;
            if (changeTypeFilter === 'ownership' && !r.changed?.ownership) return false;
            if (changeTypeFilter === 'grade' && !r.changed?.grade) return false;
            if (changeTypeFilter === 'kepemilikan' && !r.changed?.kepemilikan) return false;
            if (changeTypeFilter === 'has_lolo' && !(r.lolo_count > 0)) return false;

            if (q) {
                const hay = [
                    `#${r.excel_row}`,
                    r.container_number,
                    r.old?.size,
                    r.new?.size,
                    r.old?.ownership,
                    r.new?.ownership,
                    r.old?.grade,
                    r.new?.grade,
                    r.old?.kepemilikan,
                    r.new?.kepemilikan,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }

            return true;
        });
    }, [
        rows,
        statusFilter,
        sizeFilter,
        ownershipFilter,
        gradeFilter,
        kepemilikanFilter,
        changeTypeFilter,
        searchQuery,
    ]);

    // Reset to page 1 when filters or page size change
    useEffect(() => {
        setCurrentPage(1);
    }, [
        statusFilter,
        sizeFilter,
        ownershipFilter,
        gradeFilter,
        kepemilikanFilter,
        changeTypeFilter,
        searchQuery,
        perPage,
    ]);

    const totalFiltered = filteredRows.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
    const safePage = Math.min(currentPage, totalPages);

    const paginatedRows = useMemo(() => {
        const start = (safePage - 1) * perPage;
        return filteredRows.slice(start, start + perPage);
    }, [filteredRows, safePage, perPage]);

    const startItem = totalFiltered === 0 ? 0 : (safePage - 1) * perPage + 1;
    const endItem = Math.min(safePage * perPage, totalFiltered);

    const selectableFilteredRows = useMemo(
        () => filteredRows.filter((r) => r.status !== 'not_found'),
        [filteredRows]
    );

    const selectablePageRows = useMemo(
        () => paginatedRows.filter((r) => r.status !== 'not_found'),
        [paginatedRows]
    );

    const allPageSelectableChecked =
        selectablePageRows.length > 0 &&
        selectablePageRows.every((r) => selectedIdSet.has(r.row_id));

    const toggleRow = (rowId) => {
        setSelectedIds((prev) =>
            prev.includes(rowId) ? prev.filter((id) => id !== rowId) : [...prev, rowId]
        );
    };

    const toggleCurrentPage = () => {
        if (allPageSelectableChecked) {
            const pageSet = new Set(selectablePageRows.map((r) => r.row_id));
            setSelectedIds((prev) => prev.filter((id) => !pageSet.has(id)));
        } else {
            const merged = new Set([...selectedIds, ...selectablePageRows.map((r) => r.row_id)]);
            setSelectedIds(Array.from(merged));
        }
    };

    const selectAllFiltered = () => {
        const merged = new Set([...selectedIds, ...selectableFilteredRows.map((r) => r.row_id)]);
        setSelectedIds(Array.from(merged));
    };

    const clearAllSelection = () => {
        setSelectedIds([]);
    };

    const handleCommit = () => {
        if (selectedIds.length === 0) return;
        setCommitting(true);
        router.post(
            commitUrl,
            {
                selected_row_ids: selectedIds,
                customer_id: selectedCustomerId !== '' ? Number(selectedCustomerId) : null,
            },
            {
                preserveScroll: true,
                onFinish: () => setCommitting(false),
            }
        );
    };

    const pageNumbers = useMemo(() => buildPageNumbers(safePage, totalPages), [safePage, totalPages]);

    return (
        <SuperLayout title={title}>
            <div className="d-flex flex-column gap-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-4 surface-soft-emerald text-success border border-success-subtle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                            style={{ width: 48, height: 48 }}
                        >
                            <i className="fa-solid fa-clipboard-check fs-4" />
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-success">
                                Preview Sebelum Update • Master Container
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Cek Perubahan Import Update Master</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                File: <strong className="text-body">{fileName}</strong> • Diunggah: {uploadedAt}
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <Link
                            href={backUrl}
                            className="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-xmark fs-xs" />
                            <span>Batal &amp; Kembali</span>
                        </Link>
                        <button
                            type="button"
                            disabled={committing || selectedIds.length === 0}
                            onClick={handleCommit}
                            className="btn btn-sm btn-success text-white rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            {committing ? (
                                <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true" />
                            ) : (
                                <i className="fa-solid fa-check-double fs-xs" />
                            )}
                            <span>
                                {committing
                                    ? 'Memperbarui...'
                                    : `Konfirmasi & Update (${selectedIds.length.toLocaleString('id-ID')} Kontainer)`}
                            </span>
                        </button>
                    </div>
                </div>

                {/* KPI Summary */}
                <div className="row g-3">
                    <div className="col-6 col-lg-3">
                        <div
                            role="button"
                            onClick={() => setStatusFilter('all')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'all' ? 'border-primary' : 'border-secondary-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-body-secondary">Total Baris Excel</div>
                            <div className="fs-3 fw-bold text-body mt-1">
                                {Number(summary.total || 0).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div
                            role="button"
                            onClick={() => setStatusFilter('will_update')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'will_update' ? 'border-success' : 'border-success-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-success">Siap Diupdate</div>
                            <div className="fs-3 fw-bold text-success mt-1">
                                {Number(summary.will_update || 0).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div
                            role="button"
                            onClick={() => setStatusFilter('no_change')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'no_change' ? 'border-secondary' : 'border-secondary-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-body-secondary">Tidak Berubah</div>
                            <div className="fs-3 fw-bold text-body-secondary mt-1">
                                {Number(summary.no_change || 0).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div
                            role="button"
                            onClick={() => setStatusFilter('not_found')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'not_found' ? 'border-danger' : 'border-danger-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-danger">Tidak Ditemukan</div>
                            <div className="fs-3 fw-bold text-danger mt-1">
                                {Number(summary.not_found || 0).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Target Customer Update Selector (customer_id) */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm w-100">
                    <div className="d-flex flex-column gap-3">
                        <div className="d-flex align-items-start align-items-sm-center gap-3">
                            <span
                                className="rounded-3 bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0 fs-5"
                                style={{ width: 46, height: 46 }}
                            >
                                <i className="fa-solid fa-building-user" />
                            </span>
                            <div>
                                <div className="fs-6 fw-bold text-body">
                                    Update Customer (<code>customer_id</code>) — Opsional
                                </div>
                                <div className="small text-body-secondary mt-1">
                                    Pilih customer jika ingin memperbarui <code>customer_id</code> pada <code>container</code> &amp; <code>container_lolo</code>.
                                </div>
                            </div>
                        </div>
                        <div className="w-100">
                            <select
                                value={selectedCustomerId}
                                onChange={(e) => setSelectedCustomerId(e.target.value)}
                                className="form-select form-select-sm w-100 fw-semibold rounded-3"
                            >
                                <option value="">-- Otomatis dari Ownership Excel / Pertahankan --</option>
                                {customers.map((c) => (
                                    <option key={c.id} value={String(c.id)}>
                                        [ID: {c.id}] {c.name} {c.short_name ? `(${c.short_name})` : ''} {c.code ? `• ${c.code}` : ''}
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>
                </div>

                {/* Preview Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Status Tabs + Search + Per Page */}
                    <div className="p-3 border-bottom border-secondary-subtle d-flex flex-column gap-3">
                        <div className="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-2">
                            <div className="d-flex flex-wrap gap-1">
                                {[
                                    { key: 'all', label: `Semua (${Number(summary.total || 0).toLocaleString('id-ID')})` },
                                    {
                                        key: 'will_update',
                                        label: `Siap Diupdate (${Number(summary.will_update || 0).toLocaleString('id-ID')})`,
                                    },
                                    {
                                        key: 'no_change',
                                        label: `Tidak Berubah (${Number(summary.no_change || 0).toLocaleString('id-ID')})`,
                                    },
                                    {
                                        key: 'not_found',
                                        label: `Tidak Ditemukan (${Number(summary.not_found || 0).toLocaleString('id-ID')})`,
                                    },
                                ].map((tab) => (
                                    <button
                                        key={tab.key}
                                        type="button"
                                        onClick={() => setStatusFilter(tab.key)}
                                        className={`btn btn-sm rounded-3 fs-2xs fw-semibold px-3 py-1 ${
                                            statusFilter === tab.key
                                                ? 'btn-indigo text-white'
                                                : 'bg-body-tertiary border border-secondary-subtle text-body-secondary'
                                        }`}
                                    >
                                        {tab.label}
                                    </button>
                                ))}
                            </div>

                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <div className="input-group input-group-sm" style={{ width: 260 }}>
                                    <span className="input-group-text bg-body-tertiary border-end-0">
                                        <i className="fa-solid fa-magnifying-glass text-body-secondary" />
                                    </span>
                                    <input
                                        type="search"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        placeholder="Cari no. kontainer, #baris..."
                                        className="form-control border-start-0 fs-xs"
                                    />
                                </div>

                                <div className="d-inline-flex align-items-center gap-1">
                                    <span className="fs-2xs text-body-secondary text-nowrap">Tampil:</span>
                                    <select
                                        value={perPage}
                                        onChange={(e) => setPerPage(Number(e.target.value))}
                                        className="form-select form-select-sm fs-xs"
                                        style={{ width: 82 }}
                                    >
                                        {[15, 25, 50, 100, 250].map((n) => (
                                            <option key={n} value={n}>
                                                {n}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>

                        {/* Advanced Column Filters */}
                        <div className="row g-2 align-items-center pt-2 border-top border-secondary-subtle">
                            <div className="col-6 col-md-4 col-xl-2">
                                <select
                                    value={sizeFilter}
                                    onChange={(e) => setSizeFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                    aria-label="Filter Kode Tipe Kontainer"
                                >
                                    <option value="all">Semua Tipe/Size</option>
                                    {filterOptions.sizes.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-4 col-xl-2">
                                <select
                                    value={ownershipFilter}
                                    onChange={(e) => setOwnershipFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                    aria-label="Filter Ownership"
                                >
                                    <option value="all">Semua Ownership</option>
                                    {filterOptions.ownerships.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-4 col-xl-2">
                                <select
                                    value={gradeFilter}
                                    onChange={(e) => setGradeFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                    aria-label="Filter Nilai Grade"
                                >
                                    <option value="all">Semua Nilai/Grade</option>
                                    {filterOptions.grades.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-4 col-xl-2">
                                <select
                                    value={kepemilikanFilter}
                                    onChange={(e) => setKepemilikanFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                    aria-label="Filter Kepemilikan"
                                >
                                    <option value="all">Semua Kepemilikan</option>
                                    {filterOptions.kepemilikans.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-4 col-xl-2">
                                <select
                                    value={changeTypeFilter}
                                    onChange={(e) => setChangeTypeFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                    aria-label="Filter Jenis Perubahan"
                                >
                                    <option value="all">Semua Perubahan</option>
                                    <option value="size">Tipe/Size Berubah</option>
                                    <option value="ownership">Ownership Berubah</option>
                                    <option value="grade">Nilai/Grade Berubah</option>
                                    <option value="kepemilikan">Kepemilikan Berubah</option>
                                    <option value="has_lolo">Punya Relasi Lolo</option>
                                </select>
                            </div>
                            <div className="col-6 col-md-4 col-xl-2 d-flex justify-content-end gap-1">
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={resetFilters}
                                        className="btn btn-sm btn-outline-danger rounded-3 fs-2xs fw-semibold w-100 d-inline-flex align-items-center justify-content-center gap-1"
                                    >
                                        <i className="fa-solid fa-rotate-left" />
                                        <span>Reset Filter</span>
                                    </button>
                                )}
                            </div>
                        </div>

                        {/* Bulk Selection Helper Bar */}
                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 bg-body-tertiary rounded-3 px-3 py-2 fs-2xs">
                            <div className="text-body-secondary">
                                Hasil filter: <strong className="text-body">{totalFiltered.toLocaleString('id-ID')}</strong> baris •
                                Dipilih untuk update:{' '}
                                <strong className="text-success">{selectedIds.length.toLocaleString('id-ID')}</strong> kontainer
                            </div>
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                {selectableFilteredRows.length > 0 && (
                                    <button
                                        type="button"
                                        onClick={selectAllFiltered}
                                        className="btn btn-link btn-sm p-0 text-decoration-none fw-semibold fs-2xs"
                                    >
                                        Pilih Semua Hasil Filter ({selectableFilteredRows.length.toLocaleString('id-ID')})
                                    </button>
                                )}
                                {selectedIds.length > 0 && (
                                    <>
                                        <span className="text-body-secondary">•</span>
                                        <button
                                            type="button"
                                            onClick={clearAllSelection}
                                            className="btn btn-link btn-sm p-0 text-danger text-decoration-none fw-semibold fs-2xs"
                                        >
                                            Hapus Semua Pilihan
                                        </button>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Table */}
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs">
                            <thead className="bg-body-tertiary">
                                <tr>
                                    <th className="py-3 ps-3 text-center" style={{ width: '40px' }}>
                                        <input
                                            type="checkbox"
                                            checked={allPageSelectableChecked}
                                            disabled={selectablePageRows.length === 0}
                                            onChange={toggleCurrentPage}
                                            className="form-check-input cursor-pointer"
                                            title="Pilih semua baris di halaman ini"
                                        />
                                    </th>
                                    <th className="py-3 px-2">Baris</th>
                                    <th className="py-3 px-3">No Kontainer</th>
                                    <th className="py-3 px-3">Kode Tipe Kontainer</th>
                                    <th className="py-3 px-3">Ownership</th>
                                    <th className="py-3 px-3">Nilai (Grade)</th>
                                    <th className="py-3 px-3">Kepemilikan</th>
                                    <th className="py-3 px-3 text-center">Relasi Lolo</th>
                                    <th className="py-3 pe-3 text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginatedRows.length === 0 ? (
                                    <tr>
                                        <td colSpan={9} className="text-center py-5 text-body-secondary">
                                            <i className="fa-solid fa-filter-circle-xmark fs-3 d-block mb-2 opacity-50" />
                                            Tidak ada baris yang sesuai filter.
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedRows.map((r) => {
                                        const canSelect = r.status !== 'not_found';
                                        const isChecked = selectedIdSet.has(r.row_id);
                                        return (
                                            <tr key={r.row_id} className={r.status === 'not_found' ? 'opacity-75' : ''}>
                                                <td className="ps-3 text-center">
                                                    <input
                                                        type="checkbox"
                                                        disabled={!canSelect}
                                                        checked={isChecked}
                                                        onChange={() => toggleRow(r.row_id)}
                                                        className="form-check-input cursor-pointer"
                                                    />
                                                </td>
                                                <td className="px-2 text-body-secondary font-monospace">#{r.excel_row}</td>
                                                <td className="px-3 fw-bold font-monospace text-indigo">
                                                    {r.container_number}
                                                </td>
                                                <td className="px-3 font-monospace">
                                                    <DiffCell oldVal={r.old?.size} newVal={r.new?.size} changed={r.changed?.size} />
                                                </td>
                                                <td className="px-3">
                                                    <DiffCell
                                                        oldVal={r.old?.ownership}
                                                        newVal={r.new?.ownership}
                                                        changed={r.changed?.ownership}
                                                    />
                                                </td>
                                                <td className="px-3">
                                                    <DiffCell oldVal={r.old?.grade} newVal={r.new?.grade} changed={r.changed?.grade} />
                                                </td>
                                                <td className="px-3">
                                                    <DiffCell
                                                        oldVal={r.old?.kepemilikan}
                                                        newVal={r.new?.kepemilikan}
                                                        changed={r.changed?.kepemilikan}
                                                    />
                                                </td>
                                                <td className="px-3 text-center">
                                                    {r.lolo_count > 0 ? (
                                                        <span className="badge surface-soft-cyan text-primary fs-2xs">
                                                            {r.lolo_count} trx
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">0</span>
                                                    )}
                                                </td>
                                                <td className="pe-3 text-end">
                                                    {r.status === 'will_update' && (
                                                        <span className="badge surface-soft-emerald text-success border border-success-subtle fs-2xs">
                                                            Siap Diupdate
                                                        </span>
                                                    )}
                                                    {r.status === 'no_change' && (
                                                        <span className="badge bg-body-tertiary text-body-secondary border border-secondary-subtle fs-2xs">
                                                            Sama
                                                        </span>
                                                    )}
                                                    {r.status === 'not_found' && (
                                                        <span className="badge surface-soft-rose text-danger border border-danger-subtle fs-2xs">
                                                            Tidak Ditemukan
                                                        </span>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    {totalFiltered > 0 && (
                        <div className="p-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                            <div className="fs-xs text-body-secondary">
                                Menampilkan <strong className="text-body">{startItem.toLocaleString('id-ID')}</strong>–
                                <strong className="text-body">{endItem.toLocaleString('id-ID')}</strong> dari{' '}
                                <strong className="text-body">{totalFiltered.toLocaleString('id-ID')}</strong> baris
                                <span className="ms-2 text-body-secondary">
                                    (Halaman {safePage.toLocaleString('id-ID')} / {totalPages.toLocaleString('id-ID')})
                                </span>
                            </div>

                            <nav aria-label="Pagination preview update">
                                <ul className="pagination pagination-sm mb-0 flex-wrap justify-content-center">
                                    <li className={`page-item ${safePage <= 1 ? 'disabled' : ''}`}>
                                        <button
                                            type="button"
                                            className="page-link"
                                            onClick={() => setCurrentPage(1)}
                                            disabled={safePage <= 1}
                                            title="Halaman Pertama"
                                        >
                                            &laquo;
                                        </button>
                                    </li>
                                    <li className={`page-item ${safePage <= 1 ? 'disabled' : ''}`}>
                                        <button
                                            type="button"
                                            className="page-link"
                                            onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                            disabled={safePage <= 1}
                                            title="Sebelumnya"
                                        >
                                            &lsaquo;
                                        </button>
                                    </li>

                                    {pageNumbers.map((item) => {
                                        if (typeof item === 'string') {
                                            return (
                                                <li key={item} className="page-item disabled">
                                                    <span className="page-link">…</span>
                                                </li>
                                            );
                                        }
                                        return (
                                            <li key={item} className={`page-item ${safePage === item ? 'active' : ''}`}>
                                                <button
                                                    type="button"
                                                    className="page-link"
                                                    onClick={() => setCurrentPage(item)}
                                                >
                                                    {item}
                                                </button>
                                            </li>
                                        );
                                    })}

                                    <li className={`page-item ${safePage >= totalPages ? 'disabled' : ''}`}>
                                        <button
                                            type="button"
                                            className="page-link"
                                            onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                            disabled={safePage >= totalPages}
                                            title="Berikutnya"
                                        >
                                            &rsaquo;
                                        </button>
                                    </li>
                                    <li className={`page-item ${safePage >= totalPages ? 'disabled' : ''}`}>
                                        <button
                                            type="button"
                                            className="page-link"
                                            onClick={() => setCurrentPage(totalPages)}
                                            disabled={safePage >= totalPages}
                                            title="Halaman Terakhir"
                                        >
                                            &raquo;
                                        </button>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    )}
                </div>
            </div>
        </SuperLayout>
    );
}
