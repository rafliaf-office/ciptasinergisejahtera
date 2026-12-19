import React, { useMemo, useState } from 'react';
import { router } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';

export default function Delivery({
    title = 'Delivery (Gate-Out) | Gate - Cipta Sinergi Sejahtera',
    records = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');
    const [shiftFilter, setShiftFilter] = useState('all');
    const [pageSize, setPageSize] = useState(15);
    const [currentPage, setCurrentPage] = useState(1);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return records.filter((d) => {
            if (shiftFilter !== 'all' && String(d.shift || '') !== shiftFilter) return false;
            if (q) {
                const hay = [d.container_number, d.customer, d.nomor_polisi, d.nopol, d.size, d.status, d.do_number, d.ro_number]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [records, shiftFilter, searchQuery]);

    const totalItems = filtered.length;
    const effectiveSize = pageSize === 'all' ? Math.max(1, totalItems) : Number(pageSize);
    const totalPages = Math.max(1, Math.ceil(totalItems / effectiveSize));
    const safePage = Math.min(currentPage, totalPages);

    const paginated = useMemo(() => {
        if (pageSize === 'all') return filtered;
        const start = (safePage - 1) * effectiveSize;
        return filtered.slice(start, start + effectiveSize);
    }, [filtered, safePage, effectiveSize, pageSize]);

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 surface-soft-emerald text-success border border-success-subtle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-truck-fast fs-4"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-success">
                                Level Gate • Gate-Out
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Delivery (Gate-Out)</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Riwayat dan pencatatan kontainer keluar dari depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit('/gate/container/delivery/create')}
                        className="btn btn-success text-white rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm flex-shrink-0"
                    >
                        <i className="fa-solid fa-plus fs-xs"></i>
                        <span>Input Delivery</span>
                    </button>
                </div>

                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                        <div className="position-relative flex-grow-1" style={{ maxWidth: '380px' }}>
                            <i className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"></i>
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari no. kontainer, customer, nopol, DO/RO..."
                                className="form-control form-control-sm ps-5 py-2 rounded-3 fs-xs"
                            />
                        </div>

                        <div className="d-flex flex-wrap align-items-center gap-2">
                            <select
                                value={shiftFilter}
                                onChange={(e) => {
                                    setShiftFilter(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-2 px-3 rounded-3 fs-xs fw-semibold"
                                style={{ width: 'auto' }}
                            >
                                <option value="all">Semua Shift</option>
                                <option value="1">Shift 1</option>
                                <option value="2">Shift 2</option>
                                <option value="3">Shift 3</option>
                            </select>
                            <select
                                value={pageSize}
                                onChange={(e) => {
                                    setPageSize(e.target.value === 'all' ? 'all' : Number(e.target.value));
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-2 px-3 rounded-3 fs-xs fw-semibold"
                                style={{ width: 'auto' }}
                            >
                                <option value={15}>Baris: 15</option>
                                <option value={30}>Baris: 30</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs">
                            <thead className="bg-body-tertiary">
                                <tr>
                                    <th className="py-3 ps-3">No. Kontainer</th>
                                    <th className="py-3 px-3">Customer</th>
                                    <th className="py-3 px-3">Ukuran</th>
                                    <th className="py-3 px-3">Status</th>
                                    <th className="py-3 px-3">Nopol</th>
                                    <th className="py-3 px-3">Tanggal / Jam</th>
                                    <th className="py-3 pe-3 text-end">EIR</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginated.length === 0 ? (
                                    <tr>
                                        <td colSpan={7} className="text-center py-5 text-body-secondary">
                                            Belum ada data Delivery yang sesuai filter.
                                        </td>
                                    </tr>
                                ) : (
                                    paginated.map((d, idx) => (
                                        <tr key={d.id || idx}>
                                            <td className="ps-3 fw-bold font-monospace text-success">{d.container_number || '-'}</td>
                                            <td className="px-3">{d.customer || '-'}</td>
                                            <td className="px-3">{d.size || '-'}</td>
                                            <td className="px-3">
                                                <span className="badge surface-soft-emerald text-success border border-success-subtle fs-2xs">
                                                    {d.status || '-'}
                                                </span>
                                            </td>
                                            <td className="px-3 font-monospace">{d.nomor_polisi || d.nopol || '-'}</td>
                                            <td className="px-3 text-body-secondary">
                                                {d.tanggal || d.date || '-'} {d.jam_out ? `(${d.jam_out})` : ''}
                                            </td>
                                            <td className="pe-3 text-end">
                                                {d.id ? (
                                                    <a
                                                        href={`/gate/container/delivery/${d.id}/pdf-preview`}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-danger rounded-2 px-2 py-1 fs-2xs fw-semibold"
                                                    >
                                                        <i className="fa-solid fa-file-pdf me-1"></i>
                                                        EIR
                                                    </a>
                                                ) : (
                                                    '-'
                                                )}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between fs-xs">
                        <span className="text-body-secondary">
                            Total: <strong className="text-body">{totalItems}</strong> data
                        </span>
                        {pageSize !== 'all' && totalPages > 1 && (
                            <div className="d-flex align-items-center gap-1">
                                <button
                                    type="button"
                                    disabled={safePage <= 1}
                                    onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                    className="btn btn-sm bg-body border border-secondary-subtle px-2 py-1"
                                >
                                    <i className="fa-solid fa-chevron-left fs-2xs"></i>
                                </button>
                                <span className="px-2 fw-semibold">
                                    {safePage} / {totalPages}
                                </span>
                                <button
                                    type="button"
                                    disabled={safePage >= totalPages}
                                    onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                    className="btn btn-sm bg-body border border-secondary-subtle px-2 py-1"
                                >
                                    <i className="fa-solid fa-chevron-right fs-2xs"></i>
                                </button>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </GateLayout>
    );
}
