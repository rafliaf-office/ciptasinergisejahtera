import React, { useEffect, useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import TablePagination from '../../Components/TablePagination';

export default function ContainerDamage({
    title = 'Daftar Damage Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    damages = [],
    urls = {
        dashboard: '/super/dashboard',
        containers: '/super/master-data/container',
        create: '/super/container/damage/create',
    },
}) {
    const { csrf_token } = usePage().props;
    const [viewTab, setViewTab] = useState('active');
    const [searchQuery, setSearchQuery] = useState('');
    const [movementFilter, setMovementFilter] = useState('all');
    const [customerFilter, setCustomerFilter] = useState('all');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);

    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount(
        'damage',
        csrf_token
    );

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    useEffect(() => {
        if (!deleteTarget) return undefined;
        document.body.style.overflow = 'hidden';
        const handleKey = (e) => {
            if (e.key === 'Escape' && !deleting) {
                setDeleteTarget(null);
            }
        };
        document.addEventListener('keydown', handleKey);
        return () => {
            document.body.style.overflow = '';
            document.removeEventListener('keydown', handleKey);
        };
    }, [deleteTarget, deleting]);

    const customerOptions = useMemo(() => {
        const set = new Set();
        for (const d of damages) {
            if (d.customer_name && d.customer_name !== '-') set.add(d.customer_name);
        }
        return Array.from(set).sort((a, b) => a.localeCompare(b));
    }, [damages]);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return damages.filter((d) => {
            const movLower = String(d.movement_type || '').toLowerCase();
            if (movementFilter === 'receiving' && (movLower.includes('del') || movLower.includes('relokasi'))) {
                return false;
            }
            if (movementFilter === 'delivery' && !movLower.includes('del') && !movLower.includes('relokasi')) {
                return false;
            }
            if (customerFilter !== 'all' && d.customer_name !== customerFilter) {
                return false;
            }
            if (q) {
                const hay = [
                    `#${d.container_damage_id}`,
                    `#dmg-${d.container_damage_id}`,
                    `#${d.container_lolo_id}`,
                    d.container_number,
                    d.size_code,
                    d.grade_name,
                    d.customer_name,
                    d.movement_type,
                    d.ro_number,
                    d.do_number,
                    d.vessel,
                    d.nomor_polisi,
                    d.keterangan,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [damages, searchQuery, movementFilter, customerFilter]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    const hasActiveFilters =
        searchQuery.trim() !== '' || movementFilter !== 'all' || customerFilter !== 'all';

    const handleConfirmDelete = () => {
        if (!deleteTarget || deleting) return;
        setDeleting(true);
        router.delete(`/super/container/damage/${deleteTarget.container_damage_id}`, {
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

    const handleResetFilters = () => {
        setSearchQuery('');
        setMovementFilter('all');
        setCustomerFilter('all');
        setCurrentPage(1);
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
                            <i className="fa-solid fa-triangle-exclamation fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar Damage Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftar catatan kerusakan kontainer yang terhubung dengan transaksi LOLO depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(urls?.create || '/super/container/damage/create')}
                        className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Tambah Damage</span>
                    </button>
                </div>

                {/* Tab Switcher: Daftar Damage Kontainer | Sampah */}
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
                        <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        <span>Daftar Damage Kontainer</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {damages.length}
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
                        module="damage"
                        moduleLabel="Damage Kontainer"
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
                                <h2 className="h6 fw-bold text-body mb-0">Daftar Damage Kontainer</h2>
                            </div>
                            <div className="d-flex flex-column flex-sm-row flex-wrap align-items-sm-center gap-2 flex-grow-1 justify-content-lg-end">
                                <div className="position-relative flex-grow-1" style={{ maxWidth: '300px' }}>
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
                                        placeholder="Cari no. kontainer, LOLO ID, RO/DO..."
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
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                    style={{ width: 'auto', minWidth: '150px' }}
                                    value={movementFilter}
                                    onChange={(e) => {
                                        setMovementFilter(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter transaksi"
                                >
                                    <option value="all">Semua Transaksi</option>
                                    <option value="receiving">Receiving (In)</option>
                                    <option value="delivery">Delivery (Out)</option>
                                </select>
                                <select
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                    style={{ width: 'auto', minWidth: '150px' }}
                                    value={customerFilter}
                                    onChange={(e) => {
                                        setCustomerFilter(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter customer"
                                >
                                    <option value="all">Semua Customer</option>
                                    {customerOptions.map((c) => (
                                        <option key={c} value={c}>
                                            {c}
                                        </option>
                                    ))}
                                </select>
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={handleResetFilters}
                                        className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-2 py-2 fs-xs fw-semibold"
                                        title="Reset filter"
                                        aria-label="Reset filter"
                                    >
                                        <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                    </button>
                                )}
                                <div className="fs-xs text-body-secondary fw-medium text-nowrap">
                                    Total: <strong className="text-body">{filtered.length}</strong> data
                                </div>
                            </div>
                        </div>

                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                    <tr>
                                        <th className="ps-3 py-3" style={{ width: '60px' }}>No</th>
                                        <th className="px-3 py-3 text-nowrap">ID Damage</th>
                                        <th className="px-3 py-3 text-nowrap">No. Kontainer</th>
                                        <th className="px-3 py-3 text-nowrap">Size &amp; Grade</th>
                                        <th className="px-3 py-3">Customer</th>
                                        <th className="px-3 py-3 text-nowrap">Transaksi LOLO</th>
                                        <th className="px-3 py-3 text-nowrap">RO / DO &amp; Vessel</th>
                                        <th className="px-3 py-3">Keterangan</th>
                                        <th className="pe-3 py-3 text-center" style={{ width: '140px' }}>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {currentSlice.length > 0 ? (
                                        currentSlice.map((item, idx) => {
                                            const movLower = String(item.movement_type || '').toLowerCase();
                                            const isDel = movLower.includes('del') || movLower.includes('relokasi');
                                            const loloUrl = item.lolo_detail_url || `/super/transaction/lolo/${item.container_lolo_id}`;
                                            const showUrl = `/super/container/damage/${item.container_damage_id}`;
                                            const editUrl = `/super/container/damage/${item.container_damage_id}/edit`;
                                            return (
                                                <tr key={item.container_damage_id}>
                                                    <td className="ps-3 text-body-secondary font-monospace">
                                                        {startIdx + idx + 1}
                                                    </td>
                                                    <td className="px-3 text-nowrap">
                                                        <Link
                                                            href={showUrl}
                                                            className="font-monospace fw-bold text-danger text-decoration-none link-danger"
                                                            title={`Lihat Detail #DMG-${item.container_damage_id}`}
                                                        >
                                                            #DMG-{item.container_damage_id}
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 text-nowrap">
                                                        {item.container_detail_url ? (
                                                            <Link
                                                                href={item.container_detail_url}
                                                                className="font-monospace fw-bold text-body text-decoration-none link-primary"
                                                            >
                                                                {item.container_number || '-'}
                                                            </Link>
                                                        ) : (
                                                            <span className="font-monospace fw-bold text-body">
                                                                {item.container_number || '-'}
                                                            </span>
                                                        )}
                                                    </td>
                                                    <td className="px-3 text-nowrap">
                                                        <div className="d-flex flex-column gap-1">
                                                            <span className="font-monospace fw-semibold text-body">
                                                                {item.size_code || '-'}
                                                            </span>
                                                            {item.grade_name && item.grade_name !== '-' && (
                                                                <span className="badge rounded-pill bg-secondary-subtle text-body-secondary border border-secondary-subtle w-fit" style={{ fontSize: '0.68rem' }}>
                                                                    {item.grade_name}
                                                                </span>
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td className="px-3 text-body">
                                                        {item.customer_name || '-'}
                                                    </td>
                                                    <td className="px-3 text-nowrap">
                                                        <div className="d-flex flex-column gap-1">
                                                            <div className="d-flex align-items-center gap-1 flex-wrap">
                                                                <Link
                                                                    href={loloUrl}
                                                                    className="badge rounded-2 bg-secondary-subtle text-body border border-secondary-subtle font-monospace text-decoration-none"
                                                                    title={`Lihat LOLO #${item.container_lolo_id}`}
                                                                >
                                                                    LOLO #{item.container_lolo_id}
                                                                </Link>
                                                                <span
                                                                    className={`badge rounded-pill fw-semibold ${
                                                                        isDel
                                                                            ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                                                            : 'bg-success-subtle text-success border border-success-subtle'
                                                                    }`}
                                                                >
                                                                    {item.movement_type}
                                                                </span>
                                                            </div>
                                                            <span className="text-body-secondary" style={{ fontSize: '0.7rem' }}>
                                                                {item.tanggal_shift} • {item.shift}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td className="px-3 text-body-secondary">
                                                        <div>
                                                            <strong className="text-body">{isDel ? 'DO' : 'RO'}:</strong>{' '}
                                                            {isDel ? (item.do_number || '-') : (item.ro_number || '-')}
                                                        </div>
                                                        <div>
                                                            <strong className="text-body">Vessel:</strong> {item.vessel || '-'}
                                                        </div>
                                                    </td>
                                                    <td className="px-3 text-body-secondary" style={{ maxWidth: '220px' }}>
                                                        {item.keterangan || '-'}
                                                    </td>
                                                    <td className="pe-3 text-center">
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(showUrl)}
                                                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                title="Lihat Detail"
                                                                aria-label={`Detail #DMG-${item.container_damage_id}`}
                                                            >
                                                                <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(editUrl)}
                                                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                title="Edit"
                                                                aria-label={`Edit #DMG-${item.container_damage_id}`}
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(item)}
                                                                className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                                title="Hapus Damage"
                                                                aria-label={`Hapus #DMG-${item.container_damage_id}`}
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
                                                {hasActiveFilters
                                                    ? 'Tidak ada data Damage Kontainer yang sesuai dengan filter.'
                                                    : 'Belum ada data Damage Kontainer di database.'}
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
                            <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <div className="d-flex align-items-center gap-2 text-danger">
                                        <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                                        <h5 className="modal-title fs-sm fw-bold mb-0">
                                            Pindahkan Damage Kontainer ke Sampah?
                                        </h5>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        disabled={deleting}
                                        onClick={() => setDeleteTarget(null)}
                                    ></button>
                                </div>
                                <div className="modal-body p-4 fs-xs">
                                    Catatan Damage Kontainer{' '}
                                    <strong className="font-monospace text-body">
                                        #DMG-{deleteTarget.container_damage_id}
                                    </strong>{' '}
                                    ({deleteTarget.container_number || '-'} • <code>LOLO #{deleteTarget.container_lolo_id}</code>)
                                    akan dipindahkan ke tab <strong>Sampah</strong>. Data dapat dipulihkan dalam 30 hari sebelum
                                    terhapus permanen secara otomatis.
                                </div>
                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                    <button
                                        type="button"
                                        disabled={deleting}
                                        onClick={() => setDeleteTarget(null)}
                                        className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        disabled={deleting}
                                        onClick={handleConfirmDelete}
                                        className="btn btn-danger btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        <i
                                            className={`fa-solid ${deleting ? 'fa-spinner fa-spin' : 'fa-trash-can'} me-1`}
                                            aria-hidden="true"
                                        ></i>
                                        {deleting ? 'Memindahkan...' : 'Pindahkan ke Sampah'}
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
