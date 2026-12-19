import React, { useState, useMemo } from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export default function UserLevel({
    title = 'User Level | Super Admin - Cipta Sinergi Sejahtera',
    levels = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const filteredLevels = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return levels;
        return levels.filter((lvl) =>
            [lvl.user_level_name, lvl.user_level_slug, lvl.user_level_code, lvl.page]
                .filter(Boolean)
                .some((val) => String(val).toLowerCase().includes(q))
        );
    }, [levels, searchQuery]);

    const totalItems = filteredLevels.length;
    const effectiveSize = pageSize === 'all' ? Math.max(1, totalItems) : pageSize;
    const totalPages = Math.max(1, Math.ceil(totalItems / effectiveSize));
    const safePage = Math.min(currentPage, totalPages);

    const paginatedLevels = useMemo(() => {
        const start = (safePage - 1) * effectiveSize;
        return filteredLevels.slice(start, start + effectiveSize);
    }, [filteredLevels, safePage, effectiveSize]);

    const handleDeleteConfirm = () => {
        if (!deleteTarget) return;
        setDeleting(true);
        router.post(
            `/super/user/level/${deleteTarget.user_level_id}/delete`,
            {},
            {
                preserveScroll: true,
                onFinish: () => {
                    setDeleting(false);
                    setDeleteTarget(null);
                },
            }
        );
    };

    const startDisplay = totalItems === 0 ? 0 : (safePage - 1) * effectiveSize + 1;
    const endDisplay = Math.min(safePage * effectiveSize, totalItems);

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100">

                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-layer-group fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Pengguna • Tabel user_level
                            </div>
                            <h1 className="fs-3 fw-bold text-body">
                                Manajemen User Level
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1">
                                Kelola daftar level pengguna beserta kode dan slug pada sistem depo.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 flex-shrink-0">
                        <Link
                            href="/super/user/level/create"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold shadow-sm"
                        >
                            <i className="fa-solid fa-plus fs-xs" aria-hidden="true"></i>
                            <span>Tambah User Level</span>
                        </Link>
                    </div>
                </div>

                {/* Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                        <div className="position-relative w-100 w-72">
                            <i
                                className="fa-solid fa-magnifying-glass position-absolute left-3 top-1/2 text-body-secondary fs-xs"
                                aria-hidden="true"
                            ></i>
                            <input autoComplete="off"
                                type="search"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari nama, slug, atau kode level..."
                                className="w-100 ps-3 pe-3 py-2 fs-xs border border-secondary-subtle rounded-3"
                            />
                        </div>

                        <div className="d-flex align-items-center gap-2 fs-xs text-body-secondary">
                            <span>Total:</span>
                            <span className="fw-bold text-body">{totalItems}</span>
                            <span>level</span>
                        </div>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-100 text-start fs-xs text-body-secondary">
                            <thead className="bg-body-tertiary text-body-secondary fw-semibold text-uppercase border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="px-3 py-3 w-14 text-center">No</th>
                                    <th className="px-3 py-3">Kode Level</th>
                                    <th className="px-3 py-3">Nama User Level</th>
                                    <th className="px-3 py-3">Slug</th>
                                    <th className="px-3 py-3">Page</th>
                                    <th className="px-3 py-3">Diperbarui</th>
                                    <th className="px-3 py-3 text-center w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="bs-divide-y">
                                {paginatedLevels.length === 0 ? (
                                    <tr>
                                        <td colSpan={7} className="px-3 py-3 text-center text-body-secondary">
                                            <i className="fa-solid fa-layer-group fs-3 mb-2 d-block text-light" aria-hidden="true"></i>
                                            {searchQuery
                                                ? 'Tidak ada user level yang cocok dengan pencarian.'
                                                : 'Belum ada data user level di tabel user_level.'}
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedLevels.map((lvl, idx) => (
                                        <tr key={lvl.user_level_id} className="">
                                            <td className="px-3 py-3 text-center fw-medium text-body-secondary">
                                                {(safePage - 1) * effectiveSize + idx + 1}
                                            </td>
                                            <td className="px-3 py-3">
                                                <span className="d-inline-flex align-items-center px-2 py-1 rounded-3 fs-2xs fw-bold font-monospace surface-soft-indigo text-indigo border border-primary-subtle">
                                                    {lvl.user_level_code}
                                                </span>
                                            </td>
                                            <td className="px-3 py-3 fw-bold text-body fs-sm">
                                                {lvl.user_level_name}
                                            </td>
                                            <td className="px-3 py-3 font-monospace text-body-secondary">
                                                {lvl.user_level_slug}
                                            </td>
                                            <td className="px-3 py-3 font-monospace text-indigo fs-xs">
                                                {lvl.page || '-'}
                                            </td>
                                            <td className="px-3 py-3 text-body-secondary">
                                                {lvl.updated_at_display || '-'}
                                            </td>
                                            <td className="px-3 py-3">
                                                <div className="d-flex align-items-center justify-content-center gap-2">
                                                    <Link
                                                        href={`/super/user/level/${lvl.user_level_id}/edit`}
                                                        className="p-2 text-body-secondary rounded-3"
                                                        title="Edit User Level"
                                                    >
                                                        <i className="fa-regular fa-pen-to-square fs-sm" aria-hidden="true"></i>
                                                    </Link>
                                                    <button
                                                        type="button"
                                                        onClick={() => setDeleteTarget(lvl)}
                                                        className="p-2 text-body-secondary rounded-3 cursor-pointer"
                                                        title="Hapus User Level"
                                                    >
                                                        <i className="fa-regular fa-trash-can fs-sm" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    {totalItems > 0 && (
                        <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 fs-xs">
                            <div className="d-flex align-items-center gap-3 flex-wrap text-body-secondary">
                                <span>
                                    Menampilkan <strong className="text-body">{startDisplay}–{endDisplay}</strong> dari{' '}
                                    <strong className="text-body">{totalItems}</strong> data
                                </span>
                                <label className="d-inline-flex align-items-center gap-2">
                                    <span className="text-body-secondary">Baris:</span>
                                    <select
                                        value={pageSize}
                                        onChange={(e) => {
                                            const val = e.target.value === 'all' ? 'all' : parseInt(e.target.value, 10);
                                            setPageSize(val);
                                            setCurrentPage(1);
                                        }}
                                        className="px-2 py-1 rounded-3 border border-secondary-subtle bg-body text-body fs-xs cursor-pointer"
                                    >
                                        <option value={10}>10</option>
                                        <option value={25}>25</option>
                                        <option value={50}>50</option>
                                        <option value="all">Semua</option>
                                    </select>
                                </label>
                            </div>

                            {totalPages > 1 && (
                                <div className="d-flex align-items-center gap-1 flex-wrap">
                                    <button
                                        type="button"
                                        disabled={safePage <= 1}
                                        onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                        className="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary cursor-pointer"
                                    >
                                        <i className="fa-solid fa-chevron-left fs-2xs" aria-hidden="true"></i>
                                    </button>
                                    {Array.from({ length: totalPages }, (_, i) => i + 1).map((p) => (
                                        <button
                                            key={p}
                                            type="button"
                                            onClick={() => setCurrentPage(p)}
                                            className={`min-w-[2rem] px-2 py-2 rounded-3 border fw-semibold cursor-pointer ${
                                                p === safePage
                                                    ? 'border btn-indigo border-primary-subtle text-white'
                                                    : 'border border-secondary-subtle bg-body text-body-secondary'
                                            }`}
                                        >
                                            {p}
                                        </button>
                                    ))}
                                    <button
                                        type="button"
                                        disabled={safePage >= totalPages}
                                        onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                        className="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary cursor-pointer"
                                    >
                                        <i className="fa-solid fa-chevron-right fs-2xs" aria-hidden="true"></i>
                                    </button>
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </div>

            {/* Delete Confirmation Modal */}
            {deleteTarget && (
                <div
                    className="position-fixed inset-0 z-[140] d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs"
                    onClick={() => !deleting && setDeleteTarget(null)}
                >
                    <div
                        className="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border border-secondary-subtle bs-stack-3"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div className="d-flex align-items-start gap-3">
                            <div className="w-10 h-10 rounded-3 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                                <i className="fa-solid fa-triangle-exclamation fs-6" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 className="fs-6 fw-bold text-body">Hapus User Level?</h3>
                                <p className="fs-xs text-body-secondary mt-1 lh-lg">
                                    Anda yakin ingin menghapus user level{' '}
                                    <strong className="text-body">{deleteTarget.user_level_name}</strong>{' '}
                                    (<span className="font-monospace">{deleteTarget.user_level_code}</span>)? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>

                        <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                            <button
                                type="button"
                                disabled={deleting}
                                onClick={() => setDeleteTarget(null)}
                                className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer"
                            >
                                Batal
                            </button>
                            <button
                                type="button"
                                disabled={deleting}
                                onClick={handleDeleteConfirm}
                                className="px-3 py-2 fs-xs fw-bold text-white bg-danger rounded-3 shadow-sm cursor-pointer"
                            >
                                {deleting ? 'Menghapus...' : 'Ya, Hapus'}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
