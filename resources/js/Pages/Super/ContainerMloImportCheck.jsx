import React, { useEffect, useMemo, useState } from 'react';
import { router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TablePagination from '../../Components/TablePagination';

const STATUS_META = {
    ready: {
        label: 'Siap Update',
        badge: 'surface-soft-emerald text-success border border-success-subtle',
    },
    unchanged: {
        label: 'Sudah Sama',
        badge: 'surface-soft-cyan text-primary border border-info-subtle',
    },
    duplicate_in_file: {
        label: 'Duplikat di File',
        badge: 'surface-soft-amber text-warning border border-warning-subtle',
    },
    invalid: {
        label: 'Tidak Valid',
        badge: 'surface-soft-rose text-danger border border-danger-subtle',
    },
};

function buildPageNumbers(currentPage, totalPages) {
    if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }
    const pages = [1];
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(totalPages - 1, currentPage + 1);
    if (start > 2) pages.push('ellipsis-start');
    for (let p = start; p <= end; p++) pages.push(p);
    if (end < totalPages - 1) pages.push('ellipsis-end');
    pages.push(totalPages);
    return pages;
}

export default function ContainerMloImportCheck({
    title = 'Cek Data Import Update Kontainer MLO | Super Admin',
    token = '',
    fileName = 'import.xlsx',
    uploadedAt = '-',
    summary = { total: 0, ready: 0, unchanged: 0, duplicate_in_file: 0, invalid: 0 },
    rows = [],
    commitUrl = '/super/master-data/container/mlo-import/commit',
    backUrl = '/super/master-data/container/mlo-import',
}) {
    const defaultSelected = useMemo(
        () => rows.filter((r) => r.status === 'ready').map((r) => r.row_id),
        [rows]
    );

    const [selectedIds, setSelectedIds] = useState(defaultSelected);
    const [statusFilter, setStatusFilter] = useState('all');
    const [mloFilter, setMloFilter] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [perPage, setPerPage] = useState(25);
    const [currentPage, setCurrentPage] = useState(1);
    const [committing, setCommitting] = useState(false);

    const selectedSet = useMemo(() => new Set(selectedIds), [selectedIds]);

    const mloOptions = useMemo(() => {
        const set = new Set();
        rows.forEach((r) => {
            if (r.mlo_name) set.add(r.mlo_name);
        });
        return Array.from(set).sort((a, b) => a.localeCompare(b));
    }, [rows]);

    const filteredRows = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return rows.filter((r) => {
            if (statusFilter !== 'all' && r.status !== statusFilter) return false;
            if (mloFilter !== 'all' && r.mlo_name !== mloFilter) return false;
            if (q) {
                const hay = [
                    `#${r.excel_row}`,
                    r.raw_mlo,
                    r.mlo_name,
                    r.container_number,
                    r.current_mlo_name,
                    r.note,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [rows, statusFilter, mloFilter, searchQuery]);

    useEffect(() => {
        setCurrentPage(1);
    }, [statusFilter, mloFilter, searchQuery, perPage]);

    const totalFiltered = filteredRows.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * perPage;
    const paginatedRows = filteredRows.slice(startIdx, startIdx + perPage);
    const pageNumbers = buildPageNumbers(safePage, totalPages);

    const selectablePageRows = paginatedRows.filter((r) => r.status !== 'invalid');
    const allPageChecked =
        selectablePageRows.length > 0 && selectablePageRows.every((r) => selectedSet.has(r.row_id));

    const toggleRow = (rowId) => {
        setSelectedIds((prev) =>
            prev.includes(rowId) ? prev.filter((id) => id !== rowId) : [...prev, rowId]
        );
    };

    const toggleCurrentPage = () => {
        if (allPageChecked) {
            const pageSet = new Set(selectablePageRows.map((r) => r.row_id));
            setSelectedIds((prev) => prev.filter((id) => !pageSet.has(id)));
        } else {
            const merged = new Set([...selectedIds, ...selectablePageRows.map((r) => r.row_id)]);
            setSelectedIds(Array.from(merged));
        }
    };

    const selectReadyOnly = () => {
        setSelectedIds(rows.filter((r) => r.status === 'ready').map((r) => r.row_id));
    };

    const selectAllValid = () => {
        setSelectedIds(rows.filter((r) => r.status !== 'invalid').map((r) => r.row_id));
    };

    const clearSelection = () => {
        setSelectedIds([]);
    };

    const handleCommit = () => {
        if (selectedIds.length === 0 || committing) return;
        setCommitting(true);
        router.post(
            commitUrl,
            {
                token,
                selected_row_ids: selectedIds,
            },
            {
                preserveScroll: true,
                onFinish: () => setCommitting(false),
            }
        );
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-amber text-warning border border-warning-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: 44, height: 44 }}
                        >
                            <i className="fa-solid fa-list-check fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-warning">
                                Check Preview • Update Kontainer MLO
                            </div>
                            <h1 className="h5 fw-bold text-body mb-0">Cek Data Import Update MLO</h1>
                            <p className="fs-xs text-body-secondary mb-0 mt-1">
                                File: <strong className="text-body">{fileName}</strong> • Diunggah {uploadedAt}
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit(backUrl)}
                            className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body-secondary d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-upload" aria-hidden="true"></i>
                            <span>Upload Ulang</span>
                        </button>
                        <button
                            type="button"
                            disabled={selectedIds.length === 0 || committing}
                            onClick={handleCommit}
                            className="btn btn-sm btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            {committing ? (
                                <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            ) : (
                                <i className="fa-solid fa-check-double" aria-hidden="true"></i>
                            )}
                            <span>
                                {committing
                                    ? 'Memproses Update...'
                                    : `Proses Update (${selectedIds.length})`}
                            </span>
                        </button>
                    </div>
                </div>

                {/* 5 Summary Cards */}
                <div className="row g-3">
                    {[
                        { key: 'all', label: 'Total Baris', value: summary.total, cls: 'text-body' },
                        { key: 'ready', label: 'Siap Update', value: summary.ready, cls: 'text-success' },
                        { key: 'unchanged', label: 'Sudah Sama', value: summary.unchanged, cls: 'text-primary' },
                        { key: 'duplicate_in_file', label: 'Duplikat di File', value: summary.duplicate_in_file, cls: 'text-warning' },
                        { key: 'invalid', label: 'Tidak Valid', value: summary.invalid, cls: 'text-danger' },
                    ].map((card) => (
                        <div key={card.key} className="col-6 col-md-4 col-lg">
                            <button
                                type="button"
                                onClick={() => setStatusFilter(card.key)}
                                className={`w-100 text-start bg-body rounded-4 border p-3 shadow-sm ${
                                    statusFilter === card.key
                                        ? 'border-primary ring-1'
                                        : 'border-secondary-subtle'
                                }`}
                            >
                                <div className="fs-2xs fw-bold text-uppercase text-body-secondary">
                                    {card.label}
                                </div>
                                <div className={`fs-4 fw-bold font-monospace mt-1 ${card.cls}`}>
                                    {card.value}
                                </div>
                            </button>
                        </div>
                    ))}
                </div>

                {/* Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Toolbar Preset + Filters */}
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column gap-3">
                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <button
                                    type="button"
                                    onClick={selectReadyOnly}
                                    className="btn btn-sm surface-soft-emerald text-success border border-success-subtle rounded-3 px-3 fs-xs fw-semibold"
                                >
                                    Pilih Siap Update ({summary.ready})
                                </button>
                                <button
                                    type="button"
                                    onClick={selectAllValid}
                                    className="btn btn-sm surface-soft-indigo text-indigo border border-primary-subtle rounded-3 px-3 fs-xs fw-semibold"
                                >
                                    Pilih Semua Valid ({summary.total - summary.invalid})
                                </button>
                                <button
                                    type="button"
                                    onClick={clearSelection}
                                    className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 fs-xs fw-semibold"
                                >
                                    Bersihkan Pilihan
                                </button>
                            </div>
                            <span className="fs-xs text-body-secondary">
                                Dipilih: <strong className="text-body">{selectedIds.length}</strong> baris
                            </span>
                        </div>

                        <div className="row g-2 align-items-center">
                            <div className="col-12 col-md-4">
                                <input
                                    type="text"
                                    autoComplete="off"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                    placeholder="Cari no kontainer, MLO, keterangan..."
                                    className="form-control form-control-sm rounded-3"
                                />
                            </div>
                            <div className="col-6 col-md-3">
                                <select
                                    value={statusFilter}
                                    onChange={(e) => setStatusFilter(e.target.value)}
                                    className="form-select form-select-sm rounded-3"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="ready">Siap Update</option>
                                    <option value="unchanged">Sudah Sama</option>
                                    <option value="duplicate_in_file">Duplikat di File</option>
                                    <option value="invalid">Tidak Valid</option>
                                </select>
                            </div>
                            <div className="col-6 col-md-3">
                                <select
                                    value={mloFilter}
                                    onChange={(e) => setMloFilter(e.target.value)}
                                    className="form-select form-select-sm rounded-3"
                                >
                                    <option value="all">Semua MLO</option>
                                    {mloOptions.map((m) => (
                                        <option key={m} value={m}>
                                            {m}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-12 col-md-2">
                                <select
                                    value={perPage}
                                    onChange={(e) => setPerPage(Number(e.target.value) || 25)}
                                    className="form-select form-select-sm rounded-3"
                                >
                                    <option value={10}>10 / hal</option>
                                    <option value={25}>25 / hal</option>
                                    <option value={50}>50 / hal</option>
                                    <option value={100}>100 / hal</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3 text-center" style={{ width: 44 }}>
                                        <input
                                            type="checkbox"
                                            className="form-check-input m-0"
                                            checked={allPageChecked}
                                            disabled={selectablePageRows.length === 0}
                                            onChange={toggleCurrentPage}
                                            aria-label="Pilih semua di halaman ini"
                                        />
                                    </th>
                                    <th className="py-3 text-nowrap">Baris</th>
                                    <th className="py-3 text-nowrap">MLO (Excel)</th>
                                    <th className="py-3 text-nowrap">MLO Cocok (mlo_id)</th>
                                    <th className="py-3 text-nowrap">No Kontainer</th>
                                    <th className="py-3 text-nowrap">Container ID</th>
                                    <th className="py-3 text-nowrap">MLO Saat Ini</th>
                                    <th className="py-3 text-nowrap">Status</th>
                                    <th className="pe-3 py-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginatedRows.length === 0 ? (
                                    <tr>
                                        <td colSpan={9} className="text-center py-5 text-body-secondary">
                                            Tidak ada baris yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedRows.map((r) => {
                                        const isInvalid = r.status === 'invalid';
                                        const meta = STATUS_META[r.status] || STATUS_META.invalid;
                                        return (
                                            <tr key={r.row_id} className={isInvalid ? 'opacity-75' : ''}>
                                                <td className="ps-3 text-center">
                                                    <input
                                                        type="checkbox"
                                                        className="form-check-input m-0"
                                                        disabled={isInvalid}
                                                        checked={!isInvalid && selectedSet.has(r.row_id)}
                                                        onChange={() => toggleRow(r.row_id)}
                                                        aria-label={`Pilih baris ${r.excel_row}`}
                                                    />
                                                </td>
                                                <td className="font-monospace text-body-secondary">#{r.excel_row}</td>
                                                <td>{r.raw_mlo || '-'}</td>
                                                <td>
                                                    {r.mlo_id ? (
                                                        <span className="fw-semibold text-body">
                                                            {r.mlo_name}{' '}
                                                            <code className="text-body-secondary">(#{r.mlo_id})</code>
                                                        </span>
                                                    ) : (
                                                        <span className="text-danger">-</span>
                                                    )}
                                                </td>
                                                <td className="font-monospace fw-bold text-body">
                                                    {r.container_number || '-'}
                                                </td>
                                                <td className="font-monospace text-body-secondary">
                                                    {r.container_id ? `#${r.container_id}` : '-'}
                                                </td>
                                                <td className="text-body-secondary">
                                                    {r.current_mlo_name ? (
                                                        <span>
                                                            {r.current_mlo_name} <code>(#{r.current_mlo_id})</code>
                                                        </span>
                                                    ) : (
                                                        '-'
                                                    )}
                                                </td>
                                                <td className="text-nowrap">
                                                    <span className={`badge rounded-pill ${meta.badge}`}>
                                                        {meta.label}
                                                    </span>
                                                </td>
                                                <td className="pe-3 text-body-secondary">{r.note}</td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Footer Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                        <div>
                            Menampilkan{' '}
                            <strong className="text-body">{totalFiltered === 0 ? 0 : startIdx + 1}</strong> -{' '}
                            <strong className="text-body">{Math.min(startIdx + perPage, totalFiltered)}</strong> dari{' '}
                            <strong className="text-body">{totalFiltered}</strong> baris
                        </div>
                        <TablePagination
                            currentPage={safePage}
                            totalPages={totalPages}
                            onPageChange={setCurrentPage}
                        />
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
