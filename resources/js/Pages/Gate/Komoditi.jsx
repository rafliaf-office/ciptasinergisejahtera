import React, { useEffect, useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import GateLayout from '../../Layouts/GateLayout';
import KomoditiGradeBadges from '../../Components/KomoditiGradeBadges';
import TablePagination from '../../Components/TablePagination';

export default function Komoditi({
    title = 'Master Data Komoditi | Gate - Cipta Sinergi Sejahtera',
    komoditis = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [detailItem, setDetailItem] = useState(null);

    useEffect(() => {
        if (!detailItem) return undefined;
        document.body.style.overflow = 'hidden';
        const handleKey = (e) => {
            if (e.key === 'Escape') {
                setDetailItem(null);
            }
        };
        document.addEventListener('keydown', handleKey);
        return () => {
            document.body.style.overflow = '';
            document.removeEventListener('keydown', handleKey);
        };
    }, [detailItem]);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return komoditis;
        return komoditis.filter(
            (item) =>
                (item.customer_name || '').toLowerCase().includes(q) ||
                (item.nama || '').toLowerCase().includes(q) ||
                (item.kode || '').toLowerCase().includes(q) ||
                (item.keterangan || '').toLowerCase().includes(q)
        );
    }, [komoditis, searchQuery]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-boxes-packing fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Master Data
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Data Komoditi</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftar seluruh master data komoditi.
                            </p>
                        </div>
                    </div>
                </div>

                {/* Main Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        <div className="position-relative flex-grow-1" style={{ maxWidth: '380px' }}>
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari kode, nama komoditi, atau keterangan..."
                                className="form-control fs-sm"
                            />
                        </div>
                        <div className="fs-xs text-body-secondary fw-medium">
                            Total: <strong className="text-body">{filtered.length}</strong> komoditi
                        </div>
                    </div>

                    <div className="table-responsive min-h-[320px] position-relative">
                        <table className="w-100 text-start border-collapse text-nowrap">
                            <thead>
                                <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary">
                                    <th scope="col" className="py-3 ps-3 pe-2" style={{ width: '60px' }}>
                                        No
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Customer
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Kode
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Nama Komoditi
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Keterangan
                                    </th>
                                    <th scope="col" className="px-3 py-3 text-center">
                                        Status
                                    </th>
                                    <th scope="col" className="py-3 ps-3 pe-3 text-end" style={{ width: '130px' }}>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bs-divide-y bg-body fs-sm text-body-secondary">
                                {currentSlice.length > 0 ? (
                                    currentSlice.map((item, idx) => (
                                        <tr key={item.id}>
                                            <td className="py-3 ps-3 pe-2 font-monospace fs-xs">
                                                {startIdx + idx + 1}
                                            </td>
                                            <td className="px-3 py-3 fs-xs fw-semibold text-body">
                                                {item.customer_name || '-'}
                                            </td>
                                            <td className="px-3 py-3 font-monospace fs-xs fw-semibold text-body">
                                                {item.kode || '-'}
                                            </td>
                                            <td className="px-3 py-3 fw-bold text-body">
                                                {item.nama}
                                            </td>
                                            <td className="px-3 py-3 fs-xs">
                                                <KomoditiGradeBadges value={item.keterangan} />
                                            </td>
                                            <td className="px-3 py-3 text-center">
                                                {item.is_active !== false ? (
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                                                        Aktif
                                                    </span>
                                                ) : (
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                                        Nonaktif
                                                    </span>
                                                )}
                                            </td>
                                            <td className="py-3 ps-3 pe-3 text-end">
                                                <button
                                                    type="button"
                                                    onClick={() => setDetailItem(item)}
                                                    className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                    title="Lihat Detail"
                                                    aria-label="Lihat Detail"
                                                >
                                                    <i className="fa-solid fa-eye fs-xs" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan={7} className="p-0 text-body-secondary">
                                            <div className="table-empty-state">
                                                <div className="w-12 h-12 rounded-4 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm mb-3">
                                                    <i className="fa-solid fa-boxes-packing fs-5" aria-hidden="true"></i>
                                                </div>
                                                <h4 className="fw-bold text-body fs-6 mb-1">
                                                    Belum Ada Data Komoditi
                                                </h4>
                                                <p className="fs-xs text-body-secondary mb-0">
                                                    {searchQuery
                                                        ? 'Tidak ditemukan komoditi sesuai kata kunci pencarian.'
                                                        : 'Belum ada data komoditi yang tersedia.'}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                        <div>
                            Menampilkan{' '}
                            <strong className="text-body">
                                {filtered.length === 0 ? 0 : startIdx + 1}
                            </strong>{' '}
                            sampai{' '}
                            <strong className="text-body">
                                {Math.min(startIdx + pageSize, filtered.length)}
                            </strong>{' '}
                            dari <strong className="text-body">{filtered.length}</strong> data
                        </div>
                        <div className="d-flex align-items-center gap-2">
                            <select
                                value={pageSize >= 999999 ? 'all' : String(pageSize)}
                                onChange={(e) => {
                                    const v = e.target.value;
                                    setPageSize(v === 'all' ? 999999 : parseInt(v, 10) || 10);
                                    setCurrentPage(1);
                                }}
                                aria-label="Jumlah data per halaman"
                                className="form-select form-select-sm py-1 px-2 fs-xs rounded-2"
                                style={{ width: 'auto' }}
                            >
                                <option value="10">10 / hal</option>
                                <option value="25">25 / hal</option>
                                <option value="50">50 / hal</option>
                                <option value="100">100 / hal</option>
                                <option value="all">Semua</option>
                            </select>
                            <TablePagination
                                currentPage={safePage}
                                totalPages={totalPages}
                                onPageChange={setCurrentPage}
                            />
                        </div>
                    </div>
                </div>
            </div>

            {/* Modal Detail Komoditi (Read-Only, Portal agar selalu di atas sidebar & header) */}
            {detailItem &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setDetailItem(null)}
                    >
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <h5 className="modal-title fs-sm fw-bold mb-0 text-body">Detail Komoditi</h5>
                                    <button
                                        type="button"
                                        onClick={() => setDetailItem(null)}
                                        className="btn-close"
                                        aria-label="Tutup"
                                    ></button>
                                </div>

                                <div className="modal-body p-4 bs-stack-3 fs-xs">
                                    <div>
                                        <div className="text-body-secondary fw-semibold mb-1">Customer</div>
                                        <div className="fw-bold text-body">{detailItem.customer_name || '-'}</div>
                                    </div>
                                    <div className="row g-3">
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Kode Komoditi</div>
                                            <div className="fw-semibold font-monospace text-body">{detailItem.kode || '-'}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Status</div>
                                            {detailItem.is_active !== false ? (
                                                <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                                                    Aktif
                                                </span>
                                            ) : (
                                                <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                                    Nonaktif
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-body-secondary fw-semibold mb-1">Nama Komoditi</div>
                                        <div className="fw-bold text-body fs-sm">{detailItem.nama || '-'}</div>
                                    </div>
                                    <div>
                                        <div className="text-body-secondary fw-semibold mb-1">Keterangan</div>
                                        <KomoditiGradeBadges value={detailItem.keterangan} />
                                    </div>
                                </div>

                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                    <button
                                        type="button"
                                        onClick={() => setDetailItem(null)}
                                        className="btn bg-body border border-secondary-subtle text-body-secondary btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>,
                    document.body
                )}
        </GateLayout>
    );
}
