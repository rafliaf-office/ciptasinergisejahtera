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

export default function ContainerStockImportCheck({
    title = 'Cek Data & Movement Import Stok Kontainer | Super Admin',
    token = '',
    fileName = 'import_stok.xlsx',
    uploadedAt = '-',
    movementType: initialMovementType = 'receiving',
    summary = {
        total: 0,
        ready: 0,
        unchanged: 0,
        duplicate_in_file: 0,
        invalid: 0,
        has_movement: 0,
        no_movement: 0,
        create_movement: 0,
        update_movement: 0,
    },
    rows = [],
    commitUrl = '/super/container/stock/import/commit',
    backUrl = '/super/container/stock/import',
}) {
    const defaultSelected = useMemo(
        () => rows.filter((r) => r.status === 'ready').map((r) => r.row_id),
        [rows]
    );

    const [selectedIds, setSelectedIds] = useState(defaultSelected);
    const [movementType, setMovementType] = useState(initialMovementType || 'receiving');
    const [syncMovement, setSyncMovement] = useState(true);
    const [statusFilter, setStatusFilter] = useState('all');
    const [movementFilter, setMovementFilter] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [perPage, setPerPage] = useState(25);
    const [currentPage, setCurrentPage] = useState(1);
    const [committing, setCommitting] = useState(false);

    const selectedSet = useMemo(() => new Set(selectedIds), [selectedIds]);

    const filteredRows = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return rows.filter((r) => {
            if (statusFilter !== 'all' && r.status !== statusFilter) return false;
            if (movementFilter === 'has_movement' && !r.has_movement) return false;
            if (movementFilter === 'no_movement' && r.has_movement) return false;
            if (q) {
                const hay = [
                    `#${r.excel_row}`,
                    r.container_number,
                    r.customer_label,
                    r.mlo_name,
                    r.size_code,
                    r.parsed_status,
                    r.vessel,
                    r.latest_movement_label,
                    r.note,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [rows, statusFilter, movementFilter, searchQuery]);

    useEffect(() => {
        setCurrentPage(1);
    }, [statusFilter, movementFilter, searchQuery, perPage]);

    const totalFiltered = filteredRows.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * perPage;
    const paginatedRows = filteredRows.slice(startIdx, startIdx + perPage);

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
        if (selectedIds.length === 0 || !movementType || committing) return;
        setCommitting(true);
        router.post(
            commitUrl,
            {
                token,
                selected_row_ids: selectedIds,
                movement_type: movementType,
                sync_movement: syncMovement,
            },
            {
                preserveScroll: true,
                onFinish: () => setCommitting(false),
            }
        );
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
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
                                Check &amp; Movement • Tahap 2 dari 2
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Cek Data &amp; Movement Update Stok</h1>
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
                            disabled={selectedIds.length === 0 || !movementType || committing}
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
                                    : `Proses Update Stok & Movement (${selectedIds.length})`}
                            </span>
                        </button>
                    </div>
                </div>

                {/* Movement Verification Panel */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                    <div className="row g-3 align-items-center">
                        <div className="col-12 col-lg-5">
                            <label className="form-label fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                Konfirmasi Movement Update Stok
                            </label>
                            <div className="d-flex flex-wrap gap-2">
                                {[
                                    { value: 'receiving', label: 'Receiving (IN / Active)' },
                                    { value: 'delivery', label: 'Delivery (OUT / Inactive)' },
                                    { value: 'relokasi', label: 'Relokasi (OUT / Inactive)' },
                                ].map((opt) => (
                                    <button
                                        key={opt.value}
                                        type="button"
                                        onClick={() => setMovementType(opt.value)}
                                        className={`btn btn-sm rounded-3 px-3 py-1 fs-xs fw-semibold ${
                                            movementType === opt.value
                                                ? 'btn-primary shadow-sm'
                                                : 'bg-body-tertiary border border-secondary-subtle text-body-secondary'
                                        }`}
                                    >
                                        {opt.label}
                                    </button>
                                ))}
                            </div>
                        </div>

                        <div className="col-12 col-lg-4">
                            <div className="form-check form-switch mb-0">
                                <input
                                    id="sync-movement-switch"
                                    type="checkbox"
                                    className="form-check-input"
                                    checked={syncMovement}
                                    onChange={(e) => setSyncMovement(e.target.checked)}
                                />
                                <label htmlFor="sync-movement-switch" className="form-check-label fs-xs fw-semibold text-body">
                                    Sinkronkan Movement ke <code>container_lolo</code>
                                </label>
                            </div>
                            <div className="fs-2xs text-body-secondary mt-1">
                                Movement sama di tanggal tersebut akan diperbarui; jika belum ada akan dibuat baru.
                            </div>
                        </div>

                        <div className="col-12 col-lg-3 d-flex flex-wrap gap-2 justify-content-lg-end">
                            <span className="badge rounded-pill surface-soft-emerald text-success border border-success-subtle px-2 py-1 fs-2xs">
                                Ada Movement: {summary.has_movement || 0}
                            </span>
                            <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle px-2 py-1 fs-2xs">
                                Belum Ada: {summary.no_movement || 0}
                            </span>
                        </div>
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
                                        ? 'border-primary'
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

                {/* Preview Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Toolbar */}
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
                                    Pilih Semua Valid ({Math.max(0, summary.total - summary.invalid)})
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
                                    placeholder="Cari kontainer, customer, MLO, vessel..."
                                    className="form-control form-control-sm rounded-3"
                                />
                            </div>
                            <div className="col-6 col-md-3">
                                <select
                                    value={statusFilter}
                                    onChange={(e) => setStatusFilter(e.target.value)}
                                    className="form-select form-select-sm rounded-3"
                                >
                                    <option value="all">Semua Status Check</option>
                                    <option value="ready">Siap Update</option>
                                    <option value="unchanged">Sudah Sama</option>
                                    <option value="duplicate_in_file">Duplikat di File</option>
                                    <option value="invalid">Tidak Valid</option>
                                </select>
                            </div>
                            <div className="col-6 col-md-3">
                                <select
                                    value={movementFilter}
                                    onChange={(e) => setMovementFilter(e.target.value)}
                                    className="form-select form-select-sm rounded-3"
                                >
                                    <option value="all">Semua Movement</option>
                                    <option value="has_movement">Movement Ada</option>
                                    <option value="no_movement">Belum Ada Movement</option>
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
                                    <th className="py-3">Baris</th>
                                    <th className="py-3">Container Number</th>
                                    <th className="py-3">Customer</th>
                                    <th className="py-3">MLO</th>
                                    <th className="py-3">Hari IN</th>
                                    <th className="py-3">Jam IN</th>
                                    <th className="py-3">Size</th>
                                    <th className="py-3">Status</th>
                                    <th className="py-3">Tonase</th>
                                    <th className="py-3">Vessel</th>
                                    <th className="py-3 text-center">Duration Stay (Days)</th>
                                    <th className="py-3">Stok Saat Ini</th>
                                    <th className="py-3">Status Movement</th>
                                    <th className="py-3">Status Check</th>
                                    <th className="pe-3 py-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginatedRows.length === 0 ? (
                                    <tr>
                                        <td colSpan={16} className="text-center py-5 text-body-secondary">
                                            Tidak ada baris yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedRows.map((row) => {
                                        const meta = STATUS_META[row.status] || STATUS_META.invalid;
                                        const isDisabled = row.status === 'invalid';
                                        const checked = selectedSet.has(row.row_id);
                                        return (
                                            <tr key={row.row_id} className={isDisabled ? 'opacity-75' : ''}>
                                                <td className="ps-3 text-center">
                                                    <input
                                                        type="checkbox"
                                                        className="form-check-input m-0"
                                                        checked={checked}
                                                        disabled={isDisabled}
                                                        onChange={() => toggleRow(row.row_id)}
                                                        aria-label={`Pilih baris ${row.excel_row}`}
                                                    />
                                                </td>
                                                <td className="font-monospace text-body-secondary">#{row.excel_row}</td>
                                                <td className="font-monospace fw-bold text-body">{row.container_number}</td>
                                                <td className="text-body">{row.customer_label || '-'}</td>
                                                <td className="text-body">{row.mlo_name || '-'}</td>
                                                <td className="text-body">{row.hari_in_display || '-'}</td>
                                                <td className="font-monospace text-body">{row.jam_in_display || '-'}</td>
                                                <td className="font-monospace text-body">{row.size_code || '-'}</td>
                                                <td>
                                                    <span className={`badge rounded-pill ${
                                                        String(row.parsed_status).toLowerCase() === 'full'
                                                            ? 'surface-soft-indigo text-indigo border border-primary-subtle'
                                                            : 'surface-soft-cyan text-primary border border-info-subtle'
                                                    }`}>
                                                        {row.parsed_status || '-'}
                                                    </span>
                                                </td>
                                                <td className="font-monospace text-body">{row.tonase || '-'}</td>
                                                <td className="text-body">{row.vessel || '-'}</td>
                                                <td className="text-center font-monospace text-body">
                                                    {row.duration_stay !== null && row.duration_stay !== undefined ? row.duration_stay : '-'}
                                                </td>
                                                <td>
                                                    {row.current_cy ? (
                                                        <span className={`badge rounded-pill ${
                                                            row.current_cy === 'active'
                                                                ? 'surface-soft-emerald text-success border border-success-subtle'
                                                                : 'bg-secondary-subtle text-body-secondary border border-secondary-subtle'
                                                        }`}>
                                                            {row.current_cy === 'active' ? 'IN (active)' : 'OUT (inactive)'}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                                <td>
                                                    {row.has_movement ? (
                                                        <span className="badge rounded-pill surface-soft-emerald text-success border border-success-subtle">
                                                            {row.latest_movement_label || 'Ada Movement'}
                                                        </span>
                                                    ) : (
                                                        <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle">
                                                            Belum Ada
                                                        </span>
                                                    )}
                                                </td>
                                                <td>
                                                    <span className={`badge rounded-pill ${meta.badge}`}>
                                                        {meta.label}
                                                    </span>
                                                </td>
                                                <td className="pe-3 text-body-secondary">{row.note || '-'}</td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Footer Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                        <div className="text-body-secondary">
                            Menampilkan <span className="fw-semibold text-body">{totalFiltered === 0 ? 0 : startIdx + 1}</span> -{' '}
                            <span className="fw-semibold text-body">{Math.min(startIdx + perPage, totalFiltered)}</span> dari{' '}
                            <span className="fw-semibold text-body">{totalFiltered}</span> baris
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
