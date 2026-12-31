import React, { useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import TrashTabPanel, { useTrashCount } from './TrashTabPanel';
import TablePagination from './TablePagination';

const EMPTY_FORM = {
    mlo_name: '',
    mlo_second_name: '',
    mlo_full_name: '',
};

function previewSlug(text) {
    return String(text || '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '') || 'mlo';
}

export default function ContainerMloView({
    items = [],
    canManage = false,
    detailBaseUrl = '',
    editBaseUrl = '',
    headingTitle = 'Kontainer MLO',
    cardTitle = '',
    tabLabel = 'Daftar Kontainer MLO',
    showContainersCount = false,
    showSlugAndUpdated = true,
    containersBaseUrl = '',
}) {
    const totalCols = 5 + (showSlugAndUpdated ? 2 : 0) + (showContainersCount ? 1 : 0);
    const { csrf_token } = usePage().props;
    const [viewTab, setViewTab] = useState('active');
    const [searchQuery, setSearchQuery] = useState('');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);

    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount(
        canManage ? 'mlo' : '',
        csrf_token
    );

    const [detailTarget, setDetailTarget] = useState(null);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return items;
        return items.filter(
            (item) =>
                (item.mlo_name || '').toLowerCase().includes(q) ||
                (item.mlo_second_name || '').toLowerCase().includes(q) ||
                (item.mlo_full_name || '').toLowerCase().includes(q) ||
                (item.mlo_slug || '').toLowerCase().includes(q)
        );
    }, [items, searchQuery]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    const handleConfirmDelete = () => {
        if (!canManage || !deleteTarget || deleting) return;
        setDeleting(true);
        router.delete(`/super/container/mlo/${deleteTarget.mlo_id}`, {
            preserveScroll: true,
            onSuccess: () => {
                refreshTrashCount();
            },
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    return (
        <div className="bs-stack-4 w-100 pb-4">
            {/* Header */}
            <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                <div className="d-flex align-items-center gap-3">
                    <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                        <i className="fa-solid fa-ship fs-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                        <h1 className="fs-4 fw-bold text-body mb-0">{headingTitle}</h1>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">
                            Daftar data Main Line Operator (MLO) kontainer.
                        </p>
                    </div>
                </div>

                {canManage && (
                    <button
                        type="button"
                        onClick={() => router.visit('/super/container/mlo/create')}
                        className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Tambah MLO</span>
                    </button>
                )}
            </div>

            {/* Tab Switcher (SuperAdmin only): Daftar Kontainer MLO | Sampah */}
            {canManage && (
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                    <button
                        type="button"
                        onClick={() => setViewTab('active')}
                        className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                            viewTab === 'active'
                                ? 'btn-primary shadow-sm'
                                : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                        }`}
                    >
                        <i className="fa-solid fa-ship" aria-hidden="true"></i>
                        <span>{tabLabel}</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {items.length}
                        </span>
                    </button>
                    <button
                        type="button"
                        onClick={() => {
                            setViewTab('trash');
                            refreshTrashCount();
                        }}
                        className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                            viewTab === 'trash'
                                ? 'btn-danger shadow-sm'
                                : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                        }`}
                    >
                        <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                        <span>Sampah</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'trash'
                                    ? 'bg-white text-danger'
                                    : trashCount > 0
                                      ? 'bg-danger-subtle text-danger'
                                      : 'bg-secondary-subtle text-body-secondary'
                            }`}
                        >
                            {trashCount}
                        </span>
                    </button>
                </div>
            )}

            {canManage && viewTab === 'trash' ? (
                <TrashTabPanel
                    module="mlo"
                    moduleLabel="Kontainer MLO"
                    csrfToken={csrf_token}
                    refreshKey={trashRefreshKey}
                    onCountChange={setTrashCount}
                    onRestored={() => router.reload({ preserveScroll: true })}
                />
            ) : (
                /* Main Table Card */
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        {cardTitle ? (
                            <div className="me-sm-2">
                                <h2 className="h6 fw-bold text-body mb-0">{cardTitle}</h2>
                            </div>
                        ) : null}
                        <div className="d-flex flex-column flex-sm-row align-items-sm-center gap-2 flex-grow-1 justify-content-sm-end">
                        <div className="position-relative flex-grow-1" style={{ maxWidth: '380px' }}>
                            <i
                                className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"
                                aria-hidden="true"
                            ></i>
                            <input
                                type="text"
                                autoComplete="off"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari nama MLO, nama kedua, nama lengkap, atau slug..."
                                className="form-control form-control-sm ps-5 pe-4 py-2 fs-xs rounded-3"
                            />
                            {searchQuery && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setSearchQuery('');
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Hapus pencarian"
                                    className="btn btn-link position-absolute top-50 end-0 translate-middle-y p-1 me-1 text-body-secondary"
                                >
                                    <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                                </button>
                            )}
                        </div>
                        <div className="fs-xs text-body-secondary fw-medium text-nowrap">
                            Total: <strong className="text-body">{filtered.length}</strong> data MLO
                        </div>
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3" style={{ width: '60px' }}>
                                        No
                                    </th>
                                    <th className="px-3 py-3">Nama MLO</th>
                                    <th className="px-3 py-3">Nama Kedua</th>
                                    <th className="px-3 py-3">Nama Lengkap</th>
                                    {showSlugAndUpdated && (
                                        <>
                                            <th className="px-3 py-3">Slug</th>
                                            <th className="px-3 py-3 text-nowrap">Diperbarui</th>
                                        </>
                                    )}
                                    {showContainersCount && (
                                        <th className="px-3 py-3 text-center text-nowrap">Total Kontainer</th>
                                    )}
                                    <th className="pe-3 py-3 text-center" style={{ width: canManage ? '140px' : '90px' }}>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {currentSlice.length > 0 ? (
                                    currentSlice.map((item, idx) => (
                                        <tr key={item.mlo_id}>
                                            <td className="ps-3 text-body-secondary font-monospace">
                                                {startIdx + idx + 1}
                                            </td>
                                            <td className="px-3 fw-bold text-body">
                                                {detailBaseUrl ? (
                                                    <Link
                                                        href={`${detailBaseUrl}/${item.mlo_id}`}
                                                        className="text-body text-decoration-none"
                                                    >
                                                        {item.mlo_name || '-'}
                                                    </Link>
                                                ) : (
                                                    item.mlo_name || '-'
                                                )}
                                            </td>
                                            <td className="px-3 text-body-secondary">
                                                {item.mlo_second_name || '-'}
                                            </td>
                                            <td className="px-3 text-body-secondary">
                                                {item.mlo_full_name || '-'}
                                            </td>
                                            {showSlugAndUpdated && (
                                                <>
                                                    <td className="px-3 font-monospace text-body-secondary">
                                                        {item.mlo_slug || '-'}
                                                    </td>
                                                    <td className="px-3 font-monospace text-body-secondary text-nowrap">
                                                        {item.updated_at_label || '-'}
                                                    </td>
                                                </>
                                            )}
                                            {showContainersCount && (
                                                <td className="px-3 text-center text-nowrap">
                                                    {containersBaseUrl ? (
                                                        <Link
                                                            href={`${containersBaseUrl}/${item.mlo_id}/containers`}
                                                            className={`d-inline-flex align-items-center justify-content-center rounded-pill fw-semibold text-decoration-none ${
                                                                item.containers_count > 0
                                                                    ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                                                    : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                                            }`}
                                                            style={{ fontSize: '0.72rem', lineHeight: 1.25, padding: '0.2rem 0.6rem' }}
                                                            title={`Lihat daftar kontainer ${item.mlo_name}`}
                                                        >
                                                            {Number(item.containers_count || 0).toLocaleString('id-ID')} Unit
                                                        </Link>
                                                    ) : (
                                                        <span
                                                            className={`d-inline-flex align-items-center justify-content-center rounded-pill fw-semibold ${
                                                                item.containers_count > 0
                                                                    ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                                                    : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                                            }`}
                                                            style={{ fontSize: '0.72rem', lineHeight: 1.25, padding: '0.2rem 0.6rem' }}
                                                        >
                                                            {Number(item.containers_count || 0).toLocaleString('id-ID')} Unit
                                                        </span>
                                                    )}
                                                </td>
                                            )}
                                            <td className="pe-3 text-center">
                                                <div className="d-inline-flex align-items-center gap-1">
                                                    {detailBaseUrl ? (
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(`${detailBaseUrl}/${item.mlo_id}`)}
                                                            className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                            title="Detail MLO"
                                                            aria-label={`Detail ${item.mlo_name}`}
                                                        >
                                                            <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                        </button>
                                                    ) : (
                                                        <button
                                                            type="button"
                                                            onClick={() => setDetailTarget(item)}
                                                            className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                            title="Detail MLO"
                                                            aria-label={`Detail ${item.mlo_name}`}
                                                        >
                                                            <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                        </button>
                                                    )}
                                                    {canManage && (
                                                        <>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`${editBaseUrl || detailBaseUrl || '/super/container/mlo'}/${item.mlo_id}/edit`)}
                                                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                title="Edit MLO"
                                                                aria-label={`Edit ${item.mlo_name}`}
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(item)}
                                                                className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                                title="Hapus MLO"
                                                                aria-label={`Hapus ${item.mlo_name}`}
                                                            >
                                                                <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                            </button>
                                                        </>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan={totalCols} className="text-center py-5 text-body-secondary">
                                            {searchQuery
                                                ? 'Tidak ada data Kontainer MLO yang sesuai dengan pencarian.'
                                                : 'Belum ada data Kontainer MLO di database.'}
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Footer Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                        <div>
                            Menampilkan{' '}
                            <strong className="text-body">{filtered.length === 0 ? 0 : startIdx + 1}</strong> -{' '}
                            <strong className="text-body">
                                {Math.min(startIdx + pageSize, filtered.length)}
                            </strong>{' '}
                            dari <strong className="text-body">{filtered.length}</strong> data
                        </div>
                        <div className="d-flex align-items-center gap-2">
                            <select
                                value={pageSize}
                                onChange={(e) => {
                                    setPageSize(Number(e.target.value) || 10);
                                    setCurrentPage(1);
                                }}
                                aria-label="Jumlah data per halaman"
                                className="form-select form-select-sm py-1 px-2 fs-xs rounded-2"
                                style={{ width: 'auto' }}
                            >
                                <option value={10}>10 / hal</option>
                                <option value={25}>25 / hal</option>
                                <option value={50}>50 / hal</option>
                                <option value={100}>100 / hal</option>
                            </select>
                            <TablePagination
                                currentPage={safePage}
                                totalPages={totalPages}
                                onPageChange={setCurrentPage}
                            />
                        </div>
                    </div>
                </div>
            )}

            {/* Modal Detail (Semua Role) */}
            {detailTarget &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setDetailTarget(null)}
                    >
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-4 border-secondary-subtle shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <div className="d-flex align-items-center gap-2">
                                        <i className="fa-solid fa-ship text-indigo" aria-hidden="true"></i>
                                        <h5 className="modal-title fs-6 fw-bold mb-0">Detail Kontainer MLO</h5>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        onClick={() => setDetailTarget(null)}
                                    ></button>
                                </div>
                                <div className="modal-body p-4 fs-xs bs-stack-2">
                                    <div className="d-flex justify-content-between gap-3 border-bottom pb-2">
                                        <span className="text-body-secondary">Nama MLO</span>
                                        <strong className="text-body text-end">{detailTarget.mlo_name || '-'}</strong>
                                    </div>
                                    <div className="d-flex justify-content-between gap-3 border-bottom pb-2">
                                        <span className="text-body-secondary">Nama Kedua</span>
                                        <strong className="text-body text-end">
                                            {detailTarget.mlo_second_name || '-'}
                                        </strong>
                                    </div>
                                    <div className="d-flex justify-content-between gap-3 border-bottom pb-2">
                                        <span className="text-body-secondary">Nama Lengkap</span>
                                        <strong className="text-body text-end">
                                            {detailTarget.mlo_full_name || '-'}
                                        </strong>
                                    </div>
                                    <div className="d-flex justify-content-between gap-3 border-bottom pb-2">
                                        <span className="text-body-secondary">Slug</span>
                                        <strong className="text-body font-monospace text-end">
                                            {detailTarget.mlo_slug || '-'}
                                        </strong>
                                    </div>
                                    <div className="d-flex justify-content-between gap-3 border-bottom pb-2">
                                        <span className="text-body-secondary">Dibuat</span>
                                        <strong className="text-body font-monospace text-end">
                                            {detailTarget.created_at_label || '-'}
                                        </strong>
                                    </div>
                                    <div className="d-flex justify-content-between gap-3">
                                        <span className="text-body-secondary">Diperbarui</span>
                                        <strong className="text-body font-monospace text-end">
                                            {detailTarget.updated_at_label || '-'}
                                        </strong>
                                    </div>
                                </div>
                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                    <button
                                        type="button"
                                        onClick={() => setDetailTarget(null)}
                                        className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 fw-semibold"
                                    >
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>,
                    document.body
                )}

            {/* Modal Konfirmasi Hapus (SuperAdmin only) */}
            {canManage &&
                deleteTarget &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => !deleting && setDeleteTarget(null)}
                    >
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-4 border-secondary-subtle shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <h5 className="modal-title fs-6 fw-bold mb-0 text-danger">
                                        <i className="fa-solid fa-trash-can me-2" aria-hidden="true"></i>
                                        Hapus Kontainer MLO
                                    </h5>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        disabled={deleting}
                                        onClick={() => setDeleteTarget(null)}
                                    ></button>
                                </div>
                                <div className="modal-body p-4 fs-xs">
                                    <p className="mb-0 text-body">
                                        Yakin ingin memindahkan{' '}
                                        <strong>{deleteTarget.mlo_name}</strong> ke Sampah? Data akan tersimpan
                                        selama 30 hari sebelum dihapus permanen.
                                    </p>
                                </div>
                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                    <button
                                        type="button"
                                        disabled={deleting}
                                        onClick={() => setDeleteTarget(null)}
                                        className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 fw-semibold"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        disabled={deleting}
                                        onClick={handleConfirmDelete}
                                        className="btn btn-sm btn-danger rounded-3 px-3 fw-semibold"
                                    >
                                        {deleting ? 'Menghapus...' : 'Ya, Pindahkan ke Sampah'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>,
                    document.body
                )}
        </div>
    );
}
