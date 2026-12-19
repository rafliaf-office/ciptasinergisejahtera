import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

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

export default function ContainerImportCheck({
    title = 'Check Preview Import Master Container',
    fileName = 'import.xlsx',
    uploadedAt = '-',
    duplicateHandling = 'real_data',
    customers = [],
    defaultCustomerId = '',
    rows = [],
    summary = { total: 0, new: 0, exists: 0, duplicate_in_file: 0, invalid: 0 },
    commitUrl = '/super/container/import/commit',
    backUrl = '/super/container/import',
    masterUrl = '/super/container',
}) {
    const defaultSelected = useMemo(() => {
        return rows
            .filter((r) => {
                if (r.status === 'invalid') return false;
                if (duplicateHandling === 'filter_double' && r.status === 'duplicate_in_file') {
                    return false;
                }
                return r.status === 'new' || r.status === 'exists' || r.status === 'duplicate_in_file';
            })
            .map((r) => r.row_id);
    }, [rows, duplicateHandling]);

    const [selectedIds, setSelectedIds] = useState(defaultSelected);
    const [selectedCustomerId, setSelectedCustomerId] = useState(defaultCustomerId || '');
    const [customerError, setCustomerError] = useState('');
    const customerSelectRef = useRef(null);
    const [activePreset, setActivePreset] = useState(
        duplicateHandling === 'filter_double' ? 'insert_update' : 'all_valid'
    );
    const [committing, setCommitting] = useState(false);

    // Filters
    const [statusFilter, setStatusFilter] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [sizeFilter, setSizeFilter] = useState('all');
    const [ownershipFilter, setOwnershipFilter] = useState('all');
    const [gradeFilter, setGradeFilter] = useState('all');
    const [categoryFilter, setCategoryFilter] = useState('all');

    // Pagination
    const [perPage, setPerPage] = useState(25);
    const [currentPage, setCurrentPage] = useState(1);

    const selectedIdSet = useMemo(() => new Set(selectedIds), [selectedIds]);

    // Live breakdown of selected rows
    const selectedStats = useMemo(() => {
        let newCount = 0;
        let existsCount = 0;
        let dupCount = 0;
        for (const r of rows) {
            if (!selectedIdSet.has(r.row_id)) continue;
            if (r.status === 'new') newCount++;
            else if (r.status === 'exists') existsCount++;
            else if (r.status === 'duplicate_in_file') dupCount++;
        }
        return { newCount, existsCount, dupCount };
    }, [rows, selectedIdSet]);

    const applyPreset = (presetKey) => {
        setActivePreset(presetKey);
        if (presetKey === 'insert_only') {
            setSelectedIds(rows.filter((r) => r.status === 'new').map((r) => r.row_id));
        } else if (presetKey === 'insert_update') {
            setSelectedIds(
                rows.filter((r) => r.status === 'new' || r.status === 'exists').map((r) => r.row_id)
            );
        } else if (presetKey === 'update_only') {
            setSelectedIds(rows.filter((r) => r.status === 'exists').map((r) => r.row_id));
        } else if (presetKey === 'all_valid') {
            setSelectedIds(rows.filter((r) => r.status !== 'invalid').map((r) => r.row_id));
        } else if (presetKey === 'none') {
            setSelectedIds([]);
        }
    };

    const filterOptions = useMemo(() => {
        const sizes = new Set();
        const ownerships = new Set();
        const grades = new Set();
        const categories = new Set();

        for (const r of rows) {
            if (r.size && r.size !== '-') sizes.add(r.size);
            if (r.ownership && r.ownership !== '-') ownerships.add(r.ownership);
            if (r.grade && r.grade !== '-') grades.add(r.grade);
            if (r.category && r.category !== '-') categories.add(r.category);
        }

        const sortAlpha = (set) => Array.from(set).sort((a, b) => a.localeCompare(b));
        return {
            sizes: sortAlpha(sizes),
            ownerships: sortAlpha(ownerships),
            grades: sortAlpha(grades),
            categories: sortAlpha(categories),
        };
    }, [rows]);

    const hasActiveFilters =
        statusFilter !== 'all' ||
        searchQuery.trim() !== '' ||
        sizeFilter !== 'all' ||
        ownershipFilter !== 'all' ||
        gradeFilter !== 'all' ||
        categoryFilter !== 'all';

    const resetFilters = () => {
        setStatusFilter('all');
        setSearchQuery('');
        setSizeFilter('all');
        setOwnershipFilter('all');
        setGradeFilter('all');
        setCategoryFilter('all');
        setCurrentPage(1);
    };

    const filteredRows = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return rows.filter((r) => {
            if (statusFilter !== 'all' && r.status !== statusFilter) return false;
            if (sizeFilter !== 'all' && r.size !== sizeFilter) return false;
            if (ownershipFilter !== 'all' && r.ownership !== ownershipFilter) return false;
            if (gradeFilter !== 'all' && r.grade !== gradeFilter) return false;
            if (categoryFilter !== 'all' && r.category !== categoryFilter) return false;

            if (q) {
                const hay = [
                    `#${r.excel_row}`,
                    r.container_number,
                    r.size,
                    r.ownership,
                    r.grade,
                    r.category,
                    r.note,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [rows, statusFilter, sizeFilter, ownershipFilter, gradeFilter, categoryFilter, searchQuery]);

    useEffect(() => {
        setCurrentPage(1);
    }, [statusFilter, sizeFilter, ownershipFilter, gradeFilter, categoryFilter, searchQuery, perPage]);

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
        () => filteredRows.filter((r) => r.status !== 'invalid'),
        [filteredRows]
    );

    const selectablePageRows = useMemo(
        () => paginatedRows.filter((r) => r.status !== 'invalid'),
        [paginatedRows]
    );

    const allPageSelectableChecked =
        selectablePageRows.length > 0 &&
        selectablePageRows.every((r) => selectedIdSet.has(r.row_id));

    const toggleRow = (rowId) => {
        setActivePreset('custom');
        setSelectedIds((prev) =>
            prev.includes(rowId) ? prev.filter((id) => id !== rowId) : [...prev, rowId]
        );
    };

    const toggleCurrentPage = () => {
        setActivePreset('custom');
        if (allPageSelectableChecked) {
            const pageSet = new Set(selectablePageRows.map((r) => r.row_id));
            setSelectedIds((prev) => prev.filter((id) => !pageSet.has(id)));
        } else {
            const merged = new Set([...selectedIds, ...selectablePageRows.map((r) => r.row_id)]);
            setSelectedIds(Array.from(merged));
        }
    };

    const selectAllFiltered = () => {
        setActivePreset('custom');
        const merged = new Set([...selectedIds, ...selectableFilteredRows.map((r) => r.row_id)]);
        setSelectedIds(Array.from(merged));
    };

    const selectOnlyNew = () => {
        applyPreset('insert_only');
    };

    const clearAllSelection = () => {
        applyPreset('none');
    };

    const handleCommit = () => {
        if (selectedIds.length === 0) return;
        if (!selectedCustomerId) {
            const msg = 'Harap pilih Target Customer (customer_id) terlebih dahulu sebelum submit import!';
            setCustomerError(msg);
            if (typeof window.showAppToast === 'function') {
                window.showAppToast('Customer Belum Dipilih', msg, 'warning');
            }
            if (customerSelectRef.current) {
                customerSelectRef.current.scrollIntoView({ behavior: 'smooth', block: 'center' });
                customerSelectRef.current.focus();
            }
            return;
        }
        setCustomerError('');
        setCommitting(true);
        router.post(
            commitUrl,
            {
                selected_row_ids: selectedIds,
                customer_id: Number(selectedCustomerId),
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
                            className="rounded-4 surface-soft-amber text-warning border border-warning-subtle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                            style={{ width: 48, height: 48 }}
                        >
                            <i className="fa-solid fa-clipboard-check fs-4" />
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-warning">
                                Check Preview Sebelum Import • Master Container
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Cek Data Import Master Container</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                File: <strong className="text-body">{fileName}</strong> • Diunggah: {uploadedAt} • Mode:{' '}
                                <span className="badge bg-body-tertiary text-body border">
                                    {duplicateHandling === 'filter_double' ? 'Filter Data Double' : 'Sesuai Data Real Excel'}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <Link
                            href={backUrl}
                            className="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-arrow-left fs-xs" />
                            <span>Unggah Ulang</span>
                        </Link>
                        <Link
                            href={masterUrl}
                            className="btn btn-sm btn-light border rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-xmark fs-xs" />
                            <span>Batal</span>
                        </Link>
                        <button
                            type="button"
                            disabled={committing || selectedIds.length === 0}
                            onClick={handleCommit}
                            className="btn btn-sm btn-warning text-dark rounded-3 px-4 py-2 fs-xs fw-bold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            {committing ? (
                                <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true" />
                            ) : (
                                <i className="fa-solid fa-check-double fs-xs" />
                            )}
                            <span>
                                {committing
                                    ? 'Mengimpor...'
                                    : `Konfirmasi & Import (${selectedIds.length.toLocaleString('id-ID')} Kontainer)`}
                            </span>
                        </button>
                    </div>
                </div>

                {/* 4 KPI Summary Cards */}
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
                            onClick={() => setStatusFilter('new')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'new' ? 'border-success' : 'border-success-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-success">Kontainer Baru (Insert)</div>
                            <div className="fs-3 fw-bold text-success mt-1">
                                {Number(summary.new || 0).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div
                            role="button"
                            onClick={() => setStatusFilter('exists')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'exists' ? 'border-warning' : 'border-warning-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-warning">Sudah Ada (Update)</div>
                            <div className="fs-3 fw-bold text-warning mt-1">
                                {Number(summary.exists || 0).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div
                            role="button"
                            onClick={() => setStatusFilter('duplicate_in_file')}
                            className={`bg-body rounded-4 p-3 border shadow-sm h-100 ${
                                statusFilter === 'duplicate_in_file' ? 'border-danger' : 'border-danger-subtle'
                            }`}
                        >
                            <div className="fs-2xs fw-bold text-uppercase text-danger">Duplikat di Excel</div>
                            <div className="fs-3 fw-bold text-danger mt-1">
                                {Number((summary.duplicate_in_file || 0) + (summary.invalid || 0)).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Target Customer Selector (customer_id) */}
                <div
                    className={`bg-body rounded-4 border p-3 p-md-4 shadow-sm w-100 ${
                        customerError ? 'border-danger border-2' : 'border-secondary-subtle'
                    }`}
                >
                    <div className="d-flex flex-column gap-3">
                        <div className="d-flex align-items-start align-items-sm-center justify-content-between gap-3 flex-wrap">
                            <div className="d-flex align-items-start align-items-sm-center gap-3">
                                <span
                                    className={`rounded-3 border d-inline-flex align-items-center justify-content-center flex-shrink-0 fs-5 ${
                                        customerError
                                            ? 'bg-danger-subtle text-danger border-danger-subtle'
                                            : 'bg-primary-subtle text-primary border-primary-subtle'
                                    }`}
                                    style={{ width: 46, height: 46 }}
                                >
                                    <i className="fa-solid fa-building-user" />
                                </span>
                                <div>
                                    <div className="fs-6 fw-bold text-body d-flex align-items-center gap-2 flex-wrap">
                                        <span>
                                            Target Customer (<code>customer_id</code>) untuk Insert &amp; Update{' '}
                                            <span className="text-danger">*</span>
                                        </span>
                                        <span className="badge rounded-pill bg-danger-subtle text-danger fs-2xs">
                                            Wajib Dipilih
                                        </span>
                                    </div>
                                    <div className="small text-body-secondary mt-1">
                                        Jangan lupa pilih customer sebelum klik <strong>Konfirmasi &amp; Import</strong>. Semua baris terpilih akan memakai <code>customer_id</code> ini (termasuk sinkronisasi <code>container_lolo</code>).
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div className="w-100">
                            <select
                                ref={customerSelectRef}
                                value={selectedCustomerId}
                                onChange={(e) => {
                                    setSelectedCustomerId(e.target.value);
                                    if (e.target.value) setCustomerError('');
                                }}
                                required
                                className={`form-select form-select-sm w-100 fw-semibold rounded-3 ${
                                    customerError ? 'is-invalid' : ''
                                }`}
                            >
                                <option value="">-- Pilih Target Customer (Wajib Dipilih) --</option>
                                {customers.map((c) => (
                                    <option key={c.id} value={String(c.id)}>
                                        [ID: {c.id}] {c.name} {c.short_name ? `(${c.short_name})` : ''} {c.code ? `• ${c.code}` : ''}
                                    </option>
                                ))}
                            </select>
                            {customerError && (
                                <div className="invalid-feedback d-flex align-items-center gap-1 fw-semibold mt-2">
                                    <i className="fa-solid fa-triangle-exclamation" />
                                    <span>{customerError}</span>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* Instant Execution Mode Presets */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                    <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
                        <div className="d-flex align-items-center gap-2">
                            <i className="fa-solid fa-bolt text-warning" />
                            <span className="fs-xs fw-bold text-body text-uppercase">
                                Pilihan Instant Aksi Import
                            </span>
                            {activePreset === 'custom' && (
                                <span className="badge bg-secondary-subtle text-body-secondary rounded-pill fs-2xs">
                                    Pilihan Manual
                                </span>
                            )}
                        </div>
                        <div className="fs-2xs text-body-secondary">
                            Terpilih:{' '}
                            <strong className="text-success">{selectedStats.newCount.toLocaleString('id-ID')} Baru</strong> •{' '}
                            <strong className="text-warning">{selectedStats.existsCount.toLocaleString('id-ID')} Update</strong>
                            {selectedStats.dupCount > 0 && (
                                <>
                                    {' '}•{' '}
                                    <strong className="text-danger">{selectedStats.dupCount.toLocaleString('id-ID')} Duplikat</strong>
                                </>
                            )}
                        </div>
                    </div>

                    <div className="row g-2">
                        {[
                            {
                                key: 'insert_only',
                                title: 'Insert yang Belum Ada Saja',
                                desc: 'Hanya tambah kontainer baru, lewati yang sudah ada',
                                count: summary.new || 0,
                                icon: 'fa-plus-circle',
                                activeCls: 'border-success bg-success-subtle text-success',
                                iconCls: 'text-success',
                            },
                            {
                                key: 'insert_update',
                                title: 'Insert & Update (Unik)',
                                desc: 'Tambah baru + update yang sudah ada (tanpa duplikat Excel)',
                                count: (summary.new || 0) + (summary.exists || 0),
                                icon: 'fa-arrows-rotate',
                                activeCls: 'border-primary bg-primary-subtle text-primary',
                                iconCls: 'text-indigo',
                            },
                            {
                                key: 'update_only',
                                title: 'Update yang Sudah Ada Saja',
                                desc: 'Hanya perbarui kontainer lama, tidak tambah baru',
                                count: summary.exists || 0,
                                icon: 'fa-pen-to-square',
                                activeCls: 'border-warning bg-warning-subtle text-warning-emphasis',
                                iconCls: 'text-warning',
                            },
                            {
                                key: 'all_valid',
                                title: 'Semua Baris Valid',
                                desc: 'Proses seluruh baris (baru + update + duplikat Excel)',
                                count: (summary.new || 0) + (summary.exists || 0) + (summary.duplicate_in_file || 0),
                                icon: 'fa-layer-group',
                                activeCls: 'border-info bg-info-subtle text-info-emphasis',
                                iconCls: 'text-info',
                            },
                        ].map((preset) => {
                            const isActive = activePreset === preset.key;
                            return (
                                <div key={preset.key} className="col-12 col-sm-6 col-xl-3">
                                    <button
                                        type="button"
                                        onClick={() => applyPreset(preset.key)}
                                        className={`w-100 text-start p-3 rounded-3 border border-2 h-100 d-flex flex-column justify-content-between gap-2 transition cursor-pointer ${
                                            isActive
                                                ? preset.activeCls
                                                : 'border-secondary-subtle bg-body-tertiary text-body'
                                        }`}
                                    >
                                        <div className="d-flex align-items-center justify-content-between gap-2 w-100">
                                            <span className="fw-bold fs-xs d-inline-flex align-items-center gap-2">
                                                <i className={`fa-solid ${preset.icon} ${isActive ? '' : preset.iconCls}`} />
                                                <span>{preset.title}</span>
                                            </span>
                                            <span
                                                className={`badge rounded-pill fs-2xs ${
                                                    isActive ? 'bg-body text-body border' : 'bg-body text-body-secondary border'
                                                }`}
                                            >
                                                {Number(preset.count).toLocaleString('id-ID')}
                                            </span>
                                        </div>
                                        <div className={`fs-2xs lh-sm ${isActive ? 'opacity-75' : 'text-body-secondary'}`}>
                                            {preset.desc}
                                        </div>
                                    </button>
                                </div>
                            );
                        })}
                    </div>
                </div>

                {/* Preview Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 border-bottom border-secondary-subtle d-flex flex-column gap-3">
                        <div className="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-2">
                            <div className="d-flex flex-wrap gap-1">
                                {[
                                    { key: 'all', label: `Semua (${Number(summary.total || 0).toLocaleString('id-ID')})` },
                                    { key: 'new', label: `Kontainer Baru (${Number(summary.new || 0).toLocaleString('id-ID')})` },
                                    { key: 'exists', label: `Sudah Ada (${Number(summary.exists || 0).toLocaleString('id-ID')})` },
                                    {
                                        key: 'duplicate_in_file',
                                        label: `Duplikat Excel (${Number(summary.duplicate_in_file || 0).toLocaleString('id-ID')})`,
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

                        {/* Column Filters */}
                        <div className="row g-2 align-items-center pt-2 border-top border-secondary-subtle">
                            <div className="col-6 col-md-3 col-xl-2">
                                <select
                                    value={sizeFilter}
                                    onChange={(e) => setSizeFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                >
                                    <option value="all">Semua Tipe/Size</option>
                                    {filterOptions.sizes.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-3 col-xl-3">
                                <select
                                    value={ownershipFilter}
                                    onChange={(e) => setOwnershipFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                >
                                    <option value="all">Semua Ownership</option>
                                    {filterOptions.ownerships.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-3 col-xl-2">
                                <select
                                    value={gradeFilter}
                                    onChange={(e) => setGradeFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                >
                                    <option value="all">Semua Grade</option>
                                    {filterOptions.grades.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-3 col-xl-3">
                                <select
                                    value={categoryFilter}
                                    onChange={(e) => setCategoryFilter(e.target.value)}
                                    className="form-select form-select-sm fs-xs"
                                >
                                    <option value="all">Semua Kategori</option>
                                    {filterOptions.categories.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-12 col-xl-2 d-flex justify-content-end">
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
                                Dipilih untuk import:{' '}
                                <strong className="text-warning">{selectedIds.length.toLocaleString('id-ID')}</strong> kontainer
                            </div>
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                {summary.new > 0 && (
                                    <button
                                        type="button"
                                        onClick={selectOnlyNew}
                                        className="btn btn-link btn-sm p-0 text-success text-decoration-none fw-semibold fs-2xs"
                                    >
                                        Hanya Kontainer Baru ({summary.new.toLocaleString('id-ID')})
                                    </button>
                                )}
                                {selectableFilteredRows.length > 0 && (
                                    <>
                                        <span className="text-body-secondary">•</span>
                                        <button
                                            type="button"
                                            onClick={selectAllFiltered}
                                            className="btn btn-link btn-sm p-0 text-decoration-none fw-semibold fs-2xs"
                                        >
                                            Pilih Semua Hasil Filter ({selectableFilteredRows.length.toLocaleString('id-ID')})
                                        </button>
                                    </>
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
                                    <th className="py-3 px-3">Grade</th>
                                    <th className="py-3 px-3">Kategori</th>
                                    <th className="py-3 px-3">Keterangan</th>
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
                                        const canSelect = r.status !== 'invalid';
                                        const isChecked = selectedIdSet.has(r.row_id);
                                        return (
                                            <tr key={r.row_id} className={r.status === 'invalid' ? 'opacity-75' : ''}>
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
                                                    {r.size ? (
                                                        <div className="d-flex flex-column">
                                                            <span className="fw-semibold">
                                                                {r.size}{' '}
                                                                {r.size_id ? (
                                                                    <span className="badge bg-primary-subtle text-primary fs-2xs ms-1">
                                                                        #{r.size_id}
                                                                    </span>
                                                                ) : (
                                                                    <span className="badge bg-danger-subtle text-danger fs-2xs ms-1">
                                                                        Belum cocok FK
                                                                    </span>
                                                                )}
                                                            </span>
                                                            {r.raw_size && r.raw_size !== r.size && (
                                                                <span className="fs-2xs text-body-secondary">Excel: {r.raw_size}</span>
                                                            )}
                                                        </div>
                                                    ) : (
                                                        <span className="text-body-secondary fst-italic opacity-50">(kosong)</span>
                                                    )}
                                                </td>
                                                <td className="px-3">
                                                    {r.ownership ? (
                                                        <div className="d-flex align-items-center gap-1 flex-wrap">
                                                            <span>{r.ownership}</span>
                                                            {r.ownership_id ? (
                                                                <span className="badge bg-info-subtle text-info-emphasis fs-2xs">
                                                                    #{r.ownership_id}
                                                                </span>
                                                            ) : (
                                                                <span className="badge bg-warning-subtle text-warning-emphasis fs-2xs">
                                                                    Baru
                                                                </span>
                                                            )}
                                                        </div>
                                                    ) : (
                                                        <span className="text-body-secondary fst-italic opacity-50">(kosong)</span>
                                                    )}
                                                </td>
                                                <td className="px-3">
                                                    {r.grade ? (
                                                        <div className="d-flex flex-column">
                                                            <span className="d-inline-flex align-items-center gap-1 flex-wrap">
                                                                <span>{r.grade}</span>
                                                                {r.grade_id ? (
                                                                    <span className="badge bg-success-subtle text-success fs-2xs">
                                                                        #{r.grade_id}
                                                                    </span>
                                                                ) : (
                                                                    <span className="badge bg-danger-subtle text-danger fs-2xs">
                                                                        Belum cocok FK
                                                                    </span>
                                                                )}
                                                            </span>
                                                            {r.raw_grade && r.raw_grade !== r.grade && (
                                                                <span className="fs-2xs text-body-secondary">Excel: {r.raw_grade}</span>
                                                            )}
                                                        </div>
                                                    ) : (
                                                        <span className="text-body-secondary fst-italic opacity-50">(kosong)</span>
                                                    )}
                                                </td>
                                                <td className="px-3">
                                                    {r.category ? (
                                                        <div className="d-flex align-items-center gap-1 flex-wrap">
                                                            <span>{r.category}</span>
                                                            {r.category_id && (
                                                                <span className="badge bg-secondary-subtle text-body-secondary fs-2xs">
                                                                    #{r.category_id}
                                                                </span>
                                                            )}
                                                        </div>
                                                    ) : (
                                                        <span className="text-body-secondary fst-italic opacity-50">(kosong)</span>
                                                    )}
                                                </td>
                                                <td className="px-3 text-body-secondary" style={{ maxWidth: 240 }}>
                                                    {r.note ? r.note : <span className="text-body-secondary fst-italic opacity-50">(kosong)</span>}
                                                </td>
                                                <td className="pe-3 text-end">
                                                    {r.status === 'new' && (
                                                        <span className="badge surface-soft-emerald text-success border border-success-subtle fs-2xs">
                                                            Baru (Insert)
                                                        </span>
                                                    )}
                                                    {r.status === 'exists' && (
                                                        <span className="badge surface-soft-amber text-warning border border-warning-subtle fs-2xs">
                                                            Sudah Ada (Update)
                                                        </span>
                                                    )}
                                                    {r.status === 'duplicate_in_file' && (
                                                        <span className="badge surface-soft-rose text-danger border border-danger-subtle fs-2xs">
                                                            Duplikat di Excel
                                                        </span>
                                                    )}
                                                    {r.status === 'invalid' && (
                                                        <span className="badge bg-danger text-white fs-2xs">
                                                            Invalid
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

                            <nav aria-label="Pagination preview import master">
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
