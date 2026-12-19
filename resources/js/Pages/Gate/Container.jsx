import React, { useMemo, useState } from 'react';
import GateLayout from '../../Layouts/GateLayout';

export default function Container({
    title = 'Master Container (Hanya Lihat) | Gate - Cipta Sinergi Sejahtera',
    containers = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');
    const [cyFilter, setCyFilter] = useState('all');
    const [sizeFilter, setSizeFilter] = useState('all');
    const [pageSize, setPageSize] = useState(15);
    const [currentPage, setCurrentPage] = useState(1);
    const [detailTarget, setDetailTarget] = useState(null);

    const uniqueSizes = useMemo(() => {
        const set = new Set();
        containers.forEach((c) => {
            if (c.size && c.size !== '-') set.add(c.size);
        });
        return Array.from(set).sort();
    }, [containers]);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return containers.filter((c) => {
            if (cyFilter !== 'all') {
                const isActive = String(c.cy || 'active').toLowerCase() !== 'inactive';
                if (cyFilter === 'active' && !isActive) return false;
                if (cyFilter === 'inactive' && isActive) return false;
            }
            if (sizeFilter !== 'all' && c.size !== sizeFilter) return false;
            if (q) {
                const hay = [c.container_number, c.customer, c.size, c.blok, c.status, c.seal, c.grade]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [containers, cyFilter, sizeFilter, searchQuery]);

    const totalItems = filtered.length;
    const effectiveSize = pageSize === 'all' ? Math.max(1, totalItems) : Number(pageSize);
    const totalPages = Math.max(1, Math.ceil(totalItems / effectiveSize));
    const safePage = Math.min(currentPage, totalPages);

    const paginated = useMemo(() => {
        if (pageSize === 'all') return filtered;
        const start = (safePage - 1) * effectiveSize;
        return filtered.slice(start, start + effectiveSize);
    }, [filtered, safePage, effectiveSize, pageSize]);

    const startDisplay = totalItems === 0 ? 0 : (safePage - 1) * effectiveSize + 1;
    const endDisplay = Math.min(safePage * effectiveSize, totalItems);

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-boxes-stacked fs-4"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Level Gate • Master Container
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Master Data Container</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftar seluruh kontainer di sistem (mode hanya lihat, tanpa akses ubah atau hapus).
                            </p>
                        </div>
                    </div>
                </div>

                {/* Table Card */}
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
                                placeholder="Cari no. kontainer, customer, blok, seal..."
                                className="form-control form-control-sm ps-5 py-2 rounded-3 bg-body text-body border-secondary-subtle fs-xs"
                            />
                        </div>

                        <div className="d-flex flex-wrap align-items-center gap-2">
                            <select
                                value={cyFilter}
                                onChange={(e) => {
                                    setCyFilter(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-2 px-3 rounded-3 fs-xs fw-semibold"
                                style={{ width: 'auto' }}
                            >
                                <option value="all">Semua CY</option>
                                <option value="active">Di Dalam Yard (Active)</option>
                                <option value="inactive">Sudah Keluar (Out)</option>
                            </select>

                            <select
                                value={sizeFilter}
                                onChange={(e) => {
                                    setSizeFilter(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-2 px-3 rounded-3 fs-xs fw-semibold"
                                style={{ width: 'auto' }}
                            >
                                <option value="all">Semua Ukuran</option>
                                {uniqueSizes.map((s) => (
                                    <option key={s} value={s}>
                                        {s}
                                    </option>
                                ))}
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
                                <option value={50}>Baris: 50</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs">
                            <thead className="bg-body-tertiary">
                                <tr>
                                    <th className="py-3 ps-3">No. Kontainer</th>
                                    <th className="py-3 px-3">Ukuran</th>
                                    <th className="py-3 px-3">Customer</th>
                                    <th className="py-3 px-3">Lokasi Yard</th>
                                    <th className="py-3 px-3">Grade</th>
                                    <th className="py-3 px-3">Status</th>
                                    <th className="py-3 pe-3 text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginated.length === 0 ? (
                                    <tr>
                                        <td colSpan={7} className="text-center py-5 text-body-secondary">
                                            Tidak ada data kontainer yang sesuai filter.
                                        </td>
                                    </tr>
                                ) : (
                                    paginated.map((c, idx) => {
                                        const loc =
                                            c.blok && c.blok !== '-'
                                                ? `${c.blok} (${c.slot || '-'}/${c.row || '-'}/${c.tier || '-'})`
                                                : '-';
                                        return (
                                            <tr key={c.id || `${c.container_number}-${idx}`}>
                                                <td className="ps-3 fw-bold font-monospace text-indigo">
                                                    {c.container_number}
                                                </td>
                                                <td className="px-3">{c.size}</td>
                                                <td className="px-3">{c.customer}</td>
                                                <td className="px-3 font-monospace">{loc}</td>
                                                <td className="px-3">{c.grade}</td>
                                                <td className="px-3">
                                                    <span className="badge surface-soft-cyan text-primary border border-info-subtle fs-2xs">
                                                        {c.status}
                                                    </span>
                                                </td>
                                                <td className="pe-3 text-end">
                                                    <button
                                                        type="button"
                                                        onClick={() => setDetailTarget(c)}
                                                        className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-indigo rounded-2 px-2 py-1 fs-2xs fw-semibold"
                                                    >
                                                        <i className="fa-solid fa-eye me-1"></i>
                                                        Lihat
                                                    </button>
                                                </td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 fs-xs">
                        <div className="text-body-secondary">
                            Menampilkan <strong className="text-body">{startDisplay}</strong> -{' '}
                            <strong className="text-body">{endDisplay}</strong> dari{' '}
                            <strong className="text-body">{totalItems}</strong> kontainer
                        </div>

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

            {/* Read-Only Detail Modal */}
            {detailTarget && (
                <div className="modal d-block app-modal-backdrop" tabIndex="-1" onClick={() => setDetailTarget(null)}>
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <div className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                            <div className="modal-header border-secondary-subtle">
                                <h5 className="modal-title fs-6 fw-bold font-monospace text-indigo">
                                    {detailTarget.container_number}
                                </h5>
                                <button type="button" className="btn-close" onClick={() => setDetailTarget(null)}></button>
                            </div>
                            <div className="modal-body fs-xs bs-stack-2">
                                <div className="d-flex justify-content-between border-bottom pb-2">
                                    <span className="text-body-secondary">Customer</span>
                                    <strong className="text-body">{detailTarget.customer}</strong>
                                </div>
                                <div className="d-flex justify-content-between border-bottom pb-2">
                                    <span className="text-body-secondary">Ukuran</span>
                                    <strong className="text-body">{detailTarget.size}</strong>
                                </div>
                                <div className="d-flex justify-content-between border-bottom pb-2">
                                    <span className="text-body-secondary">Ownership</span>
                                    <strong className="text-body">{detailTarget.ownership}</strong>
                                </div>
                                <div className="d-flex justify-content-between border-bottom pb-2">
                                    <span className="text-body-secondary">Grade</span>
                                    <strong className="text-body">{detailTarget.grade}</strong>
                                </div>
                                <div className="d-flex justify-content-between border-bottom pb-2">
                                    <span className="text-body-secondary">Seal</span>
                                    <strong className="text-body">{detailTarget.seal}</strong>
                                </div>
                                <div className="d-flex justify-content-between border-bottom pb-2">
                                    <span className="text-body-secondary">Lokasi (Blok/Slot/Row/Tier)</span>
                                    <strong className="text-body font-monospace">
                                        {detailTarget.blok || '-'} / {detailTarget.slot || '-'} / {detailTarget.row || '-'} /{' '}
                                        {detailTarget.tier || '-'}
                                    </strong>
                                </div>
                                <div className="d-flex justify-content-between">
                                    <span className="text-body-secondary">Status</span>
                                    <strong className="text-indigo">{detailTarget.status}</strong>
                                </div>
                            </div>
                            <div className="modal-footer border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setDetailTarget(null)}
                                    className="btn btn-sm btn-secondary rounded-3"
                                >
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </GateLayout>
    );
}
