import React, { useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import TablePagination from '../../Components/TablePagination';

const CATEGORY_COLORS = {
    blue: {
        badge: 'bg-primary-subtle text-primary border border-primary-subtle',
    },
    emerald: {
        badge: 'bg-success-subtle text-success border border-success-subtle',
    },
    indigo: {
        badge: 'surface-soft-indigo text-indigo border border-primary-subtle',
    },
    amber: {
        badge: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    },
    rose: {
        badge: 'bg-danger-subtle text-danger border border-danger-subtle',
    },
    gray: {
        badge: 'bg-secondary-subtle text-secondary border border-secondary-subtle',
    },
};

function StatusBadge({ active }) {
    if (active) {
        return (
            <span className="badge rounded-pill bg-success-subtle text-success d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold">
                <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} aria-hidden="true" />
                Aktif
            </span>
        );
    }
    return (
        <span className="badge rounded-pill bg-secondary-subtle text-secondary d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold">
            <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} aria-hidden="true" />
            Nonaktif
        </span>
    );
}

export default function ContainerCategories({
    title = 'Daftar Kategori Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    categories = [],
    urls = {
        category_create: '/super/container/categories/create',
    },
}) {
    const { csrf_token } = usePage().props;
    const [viewTab, setViewTab] = useState('active');
    const [searchQuery, setSearchQuery] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [togglingId, setTogglingId] = useState(null);

    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount(
        'category',
        csrf_token
    );

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return categories.filter((c) => {
            if (statusFilter === 'active' && !c.is_active) return false;
            if (statusFilter === 'inactive' && c.is_active) return false;
            if (!q) return true;
            return [
                c.code,
                c.container_category_code,
                c.name,
                c.container_category_name,
                c.container_category_second_name,
                c.type,
                c.container_category_type,
                c.customer_name,
                c.description,
            ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }, [categories, searchQuery, statusFilter]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    const handleToggle = (cat) => {
        setTogglingId(cat.category_id);
        router.post(
            `/super/container/categories/${cat.category_id}/toggle`,
            {},
            {
                preserveScroll: true,
                onFinish: () => setTogglingId(null),
            }
        );
    };

    const handleConfirmDelete = () => {
        if (!deleteTarget || deleting) return;
        setDeleting(true);
        router.delete(`/super/container/categories/${deleteTarget.category_id}`, {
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
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0"
                            style={{ width: '44px', height: '44px' }}
                        >
                            <i className="fa-solid fa-tags fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar Kategori Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Pengelolaan master data kategori peruntukan dan kepemilikan kontainer depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(urls.category_create || '/super/container/categories/create')}
                        className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Tambah Kategori</span>
                    </button>
                </div>

                {/* Tab Switcher: Daftar Kategori Kontainer | Sampah */}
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
                        <i className="fa-solid fa-tags" aria-hidden="true"></i>
                        <span>Daftar Kategori Kontainer</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {categories.length}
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

                {viewTab === 'trash' ? (
                    <TrashTabPanel
                        module="category"
                        moduleLabel="Kategori Kontainer"
                        csrfToken={csrf_token}
                        refreshKey={trashRefreshKey}
                        onCountChange={setTrashCount}
                        onRestored={() => router.reload({ preserveScroll: true })}
                    />
                ) : (
                    /* Main Table Card */
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
                            <div className="me-lg-2">
                                <h2 className="h6 fw-bold text-body mb-0">Daftar Kategori Kontainer</h2>
                            </div>
                            <div className="d-flex flex-column flex-sm-row align-items-sm-center gap-2 flex-grow-1 justify-content-lg-end">
                                <div className="position-relative flex-grow-1" style={{ maxWidth: '340px' }}>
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
                                        placeholder="Cari kode, nama kategori, atau pelanggan..."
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
                                <select
                                    className="form-select form-select-sm py-2 fs-xs rounded-3"
                                    style={{ width: 'auto', minWidth: '130px' }}
                                    value={statusFilter}
                                    onChange={(e) => {
                                        setStatusFilter(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter status"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                                <div className="fs-xs text-body-secondary fw-medium text-nowrap">
                                    Total: <strong className="text-body">{filtered.length}</strong> data kategori
                                </div>
                            </div>
                        </div>

                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                    <tr>
                                        <th className="ps-3 py-3" style={{ width: '60px' }}>No</th>
                                        <th className="px-3 py-3">Pelanggan</th>
                                        <th className="px-3 py-3">Kode Kategori</th>
                                        <th className="px-3 py-3">Nama Kategori</th>
                                        <th className="px-3 py-3">Nama Kedua Kategori</th>
                                        <th className="px-3 py-3 text-center text-nowrap">Total Kontainer</th>
                                        <th className="px-3 py-3 text-center">Urutan</th>
                                        <th className="px-3 py-3 text-center">Status</th>
                                        <th className="pe-3 py-3 text-center" style={{ width: '160px' }}>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {currentSlice.length > 0 ? (
                                        currentSlice.map((cat, idx) => {
                                            const theme = CATEGORY_COLORS[cat.color] || CATEGORY_COLORS.gray;
                                            const codeLabel = cat.container_category_code || cat.code || '-';
                                            const rawName = String(cat.container_category_name || '').trim();
                                            const rawSecondName = String(cat.container_category_second_name || '').trim();
                                            const isToggling = togglingId === cat.category_id;
                                            return (
                                                <tr key={cat.category_id}>
                                                    <td className="ps-3 text-body-secondary font-monospace">
                                                        {startIdx + idx + 1}
                                                    </td>
                                                    <td className="px-3 text-body">{cat.customer_name || '-'}</td>
                                                    <td className="px-3">
                                                        <Link
                                                            href={`/super/container/categories/${cat.category_id}`}
                                                            className={`badge rounded-2 font-monospace fw-bold text-decoration-none px-2 py-1 ${theme.badge}`}
                                                        >
                                                            {codeLabel}
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 fw-bold text-body">
                                                        {rawName ? (
                                                            <Link
                                                                href={`/super/container/categories/${cat.category_id}`}
                                                                className="text-body text-decoration-none"
                                                            >
                                                                {rawName}
                                                            </Link>
                                                        ) : (
                                                            <span className="text-body-secondary fw-normal">-</span>
                                                        )}
                                                    </td>
                                                    <td className="px-3 text-body-secondary">{rawSecondName || '-'}</td>
                                                    <td className="px-3 text-center text-nowrap">
                                                        <Link
                                                            href={`/super/container/categories/${cat.category_id}/containers`}
                                                            className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                                                cat.containers_count > 0
                                                                    ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                                                    : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                                            }`}
                                                            title={`Lihat daftar kontainer ${rawName || codeLabel}`}
                                                        >
                                                            {Number(cat.containers_count || 0).toLocaleString('id-ID')} Unit
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 text-center font-monospace text-body-secondary">
                                                        {cat.sort_order}
                                                    </td>
                                                    <td className="px-3 text-center">
                                                        <StatusBadge active={cat.is_active} />
                                                    </td>
                                                    <td className="pe-3 text-center">
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/container/categories/${cat.category_id}`)}
                                                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                title="Detail Kategori"
                                                                aria-label={`Detail ${rawName || codeLabel}`}
                                                            >
                                                                <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/container/categories/${cat.category_id}/edit`)}
                                                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                title="Edit Kategori"
                                                                aria-label={`Edit ${rawName || codeLabel}`}
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                disabled={isToggling}
                                                                onClick={() => handleToggle(cat)}
                                                                className={`btn btn-sm rounded-2 px-2 py-1 border ${
                                                                    cat.is_active
                                                                        ? 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                                                                        : 'bg-success-subtle text-success border-success-subtle'
                                                                }`}
                                                                title={cat.is_active ? 'Nonaktifkan Kategori' : 'Aktifkan Kategori'}
                                                                aria-label={cat.is_active ? `Nonaktifkan ${rawName || codeLabel}` : `Aktifkan ${rawName || codeLabel}`}
                                                            >
                                                                {isToggling ? (
                                                                    <span className="spinner-border spinner-border-sm" />
                                                                ) : (
                                                                    <i className={`fa-solid ${cat.is_active ? 'fa-pause' : 'fa-play'}`} aria-hidden="true"></i>
                                                                )}
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(cat)}
                                                                className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                                title="Hapus Kategori"
                                                                aria-label={`Hapus ${rawName || codeLabel}`}
                                                            >
                                                                <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            );
                                        })
                                    ) : (
                                        <tr>
                                            <td colSpan={9} className="text-center py-5 text-body-secondary">
                                                {searchQuery || statusFilter !== 'all'
                                                    ? 'Tidak ada data Kategori Kontainer yang sesuai dengan pencarian.'
                                                    : 'Belum ada data Kategori Kontainer di database.'}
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
            </div>

            {/* Modal Konfirmasi Hapus */}
            {deleteTarget &&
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
                                        Hapus Kategori Kontainer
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
                                        <strong>
                                            {deleteTarget.container_category_name ||
                                                deleteTarget.name ||
                                                deleteTarget.code}
                                        </strong>{' '}
                                        ke Sampah? Data akan tersimpan selama 30 hari sebelum dihapus permanen.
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
        </SuperLayout>
    );
}
