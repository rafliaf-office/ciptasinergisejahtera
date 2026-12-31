import React, { useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import TablePagination from '../../Components/TablePagination';

const BADGE_COLOR_CLASSES = {
    blue: 'bg-primary-subtle text-primary border border-primary-subtle',
    sky: 'bg-info-subtle text-info-emphasis border border-info-subtle',
    cyan: 'bg-info-subtle text-info-emphasis border border-info-subtle',
    teal: 'bg-success-subtle text-success border border-success-subtle',
    emerald: 'bg-success-subtle text-success border border-success-subtle',
    indigo: 'surface-soft-indigo text-indigo border border-primary-subtle',
    purple: 'surface-soft-indigo text-indigo border border-primary-subtle',
    amber: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    orange: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    rose: 'bg-danger-subtle text-danger border border-danger-subtle',
    gray: 'bg-secondary-subtle text-secondary border border-secondary-subtle',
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

export default function ContainerSizes({
    title = 'Daftar Size Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    sizes = [],
    urls = {
        size_create: '/super/container/sizes/create',
    },
}) {
    const { csrf_token } = usePage().props;
    const [viewTab, setViewTab] = useState('active');
    const [searchQuery, setSearchQuery] = useState('');
    const [categoryFilter, setCategoryFilter] = useState('all');
    const [statusFilter, setStatusFilter] = useState('all');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [togglingId, setTogglingId] = useState(null);

    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount(
        'size',
        csrf_token
    );

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const sizeCategories = useMemo(() => {
        return Array.from(
            new Set(sizes.map((s) => String(s.size_category || '').trim()).filter(Boolean))
        ).sort();
    }, [sizes]);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return sizes.filter((s) => {
            if (categoryFilter !== 'all' && s.size_category !== categoryFilter) return false;
            if (statusFilter === 'active' && !s.is_active) return false;
            if (statusFilter === 'inactive' && s.is_active) return false;
            if (!q) return true;
            return [s.code, s.name, s.size_category, s.iso_type_code]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }, [sizes, searchQuery, categoryFilter, statusFilter]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    const handleToggle = (item) => {
        setTogglingId(item.size_id);
        router.post(
            `/super/container/sizes/${item.size_id}/toggle`,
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
        router.delete(`/super/container/sizes/${deleteTarget.size_id}`, {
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
                            <i className="fa-solid fa-ruler-combined fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar Size Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Pengelolaan master data ukuran, jenis, kode ISO, dan faktor TEUs kontainer depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(urls.size_create || '/super/container/sizes/create')}
                        className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Tambah Size</span>
                    </button>
                </div>

                {/* Tab Switcher: Daftar Size Kontainer | Sampah */}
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
                        <i className="fa-solid fa-ruler-combined" aria-hidden="true"></i>
                        <span>Daftar Size Kontainer</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {sizes.length}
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
                        module="size"
                        moduleLabel="Size Kontainer"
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
                                <h2 className="h6 fw-bold text-body mb-0">Daftar Size Kontainer</h2>
                            </div>
                            <div className="d-flex flex-column flex-sm-row align-items-sm-center gap-2 flex-grow-1 justify-content-lg-end">
                                <div className="position-relative flex-grow-1" style={{ maxWidth: '320px' }}>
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
                                        placeholder="Cari kode, nama size, kategori, atau ISO..."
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
                                    value={categoryFilter}
                                    onChange={(e) => {
                                        setCategoryFilter(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter kategori ukuran"
                                >
                                    <option value="all">Semua Ukuran</option>
                                    {sizeCategories.map((cat) => (
                                        <option key={cat} value={cat}>
                                            {cat}
                                        </option>
                                    ))}
                                </select>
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
                                    Total: <strong className="text-body">{filtered.length}</strong> data size
                                </div>
                            </div>
                        </div>

                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                    <tr>
                                        <th className="ps-3 py-3" style={{ width: '60px' }}>No</th>
                                        <th className="px-3 py-3">Kode Ukuran</th>
                                        <th className="px-3 py-3">Nama Ukuran</th>
                                        <th className="px-3 py-3 text-center">Kategori</th>
                                        <th className="px-3 py-3 text-center">TEUs</th>
                                        <th className="px-3 py-3 text-center text-nowrap">Total Kontainer</th>
                                        <th className="px-3 py-3 text-center">Urutan</th>
                                        <th className="px-3 py-3 text-center">Status</th>
                                        <th className="pe-3 py-3 text-center" style={{ width: '160px' }}>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {currentSlice.length > 0 ? (
                                        currentSlice.map((item, idx) => {
                                            const badgeClass =
                                                BADGE_COLOR_CLASSES[item.badge_color] || BADGE_COLOR_CLASSES.gray;
                                            const isToggling = togglingId === item.size_id;
                                            return (
                                                <tr key={item.size_id}>
                                                    <td className="ps-3 text-body-secondary font-monospace">
                                                        {startIdx + idx + 1}
                                                    </td>
                                                    <td className="px-3">
                                                        <Link
                                                            href={`/super/container/sizes/${item.size_id}`}
                                                            className={`badge rounded-2 font-monospace fw-bold text-decoration-none px-2 py-1 ${badgeClass}`}
                                                        >
                                                            {item.code || '-'}
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 fw-bold text-body">
                                                        <Link
                                                            href={`/super/container/sizes/${item.size_id}`}
                                                            className="text-body text-decoration-none"
                                                        >
                                                            {item.name || '-'}
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 text-center">
                                                        <span className="badge bg-body-tertiary text-body-secondary border">
                                                            {item.size_category || '-'}
                                                        </span>
                                                    </td>
                                                    <td className="px-3 text-center fw-semibold text-body">
                                                        {Number(item.teus || 0).toFixed(2)}
                                                    </td>
                                                    <td className="px-3 text-center text-nowrap">
                                                        <Link
                                                            href={`/super/container/sizes/${item.size_id}/containers`}
                                                            className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                                                item.containers_count > 0
                                                                    ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                                                    : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                                            }`}
                                                            title={`Lihat daftar kontainer ${item.code}`}
                                                        >
                                                            {Number(item.containers_count || 0).toLocaleString('id-ID')} Unit
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 text-center font-monospace text-body-secondary">
                                                        {item.sort_order}
                                                    </td>
                                                    <td className="px-3 text-center">
                                                        <StatusBadge active={item.is_active} />
                                                    </td>
                                                    <td className="pe-3 text-center">
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/container/sizes/${item.size_id}`)}
                                                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                title="Detail Size"
                                                                aria-label={`Detail ${item.code || item.name}`}
                                                            >
                                                                <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/container/sizes/${item.size_id}/edit`)}
                                                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                title="Edit Size"
                                                                aria-label={`Edit ${item.code || item.name}`}
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                disabled={isToggling}
                                                                onClick={() => handleToggle(item)}
                                                                className={`btn btn-sm rounded-2 px-2 py-1 border ${
                                                                    item.is_active
                                                                        ? 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                                                                        : 'bg-success-subtle text-success border-success-subtle'
                                                                }`}
                                                                title={item.is_active ? 'Nonaktifkan Size' : 'Aktifkan Size'}
                                                                aria-label={item.is_active ? `Nonaktifkan ${item.code}` : `Aktifkan ${item.code}`}
                                                            >
                                                                {isToggling ? (
                                                                    <span className="spinner-border spinner-border-sm" />
                                                                ) : (
                                                                    <i className={`fa-solid ${item.is_active ? 'fa-pause' : 'fa-play'}`} aria-hidden="true"></i>
                                                                )}
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(item)}
                                                                className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                                title="Hapus Size"
                                                                aria-label={`Hapus ${item.code}`}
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
                                                {searchQuery || categoryFilter !== 'all' || statusFilter !== 'all'
                                                    ? 'Tidak ada data Size Kontainer yang sesuai dengan pencarian.'
                                                    : 'Belum ada data Size Kontainer di database.'}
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
                                        Hapus Size Kontainer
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
                                        <strong>{deleteTarget.code}</strong> ({deleteTarget.name}) ke Sampah? Data akan
                                        tersimpan selama 30 hari sebelum dihapus permanen.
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
