import React, { useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import TablePagination from '../../Components/TablePagination';

const BADGE_COLOR_CLASSES = {
    emerald: 'bg-success-subtle text-success border border-success-subtle',
    blue: 'bg-primary-subtle text-primary border border-primary-subtle',
    amber: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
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

export default function ContainerGrades({
    title = 'Daftar Grade Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    grades = [],
    urls = {
        grade_create: '/super/container/grades/create',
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
        'grade',
        csrf_token
    );

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return grades.filter((g) => {
            if (statusFilter === 'active' && !g.is_active) return false;
            if (statusFilter === 'inactive' && g.is_active) return false;
            if (!q) return true;
            return [
                g.code,
                g.name,
                g.container_grade_name,
                g.container_grade_second_name,
                g.criteria,
                g.description,
                g.customer_name,
            ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }, [grades, searchQuery, statusFilter]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    const handleToggle = (grade) => {
        setTogglingId(grade.grade_id);
        router.post(
            `/super/container/grades/${grade.grade_id}/toggle`,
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
        router.delete(`/super/container/grades/${deleteTarget.grade_id}`, {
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
                            <i className="fa-solid fa-award fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar Grade Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Pengelolaan standar grade kelayakan fisik dan rekomendasi muatan kontainer depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(urls.grade_create || '/super/container/grades/create')}
                        className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Tambah Grade</span>
                    </button>
                </div>

                {/* Tab Switcher: Daftar Grade Kontainer | Sampah */}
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
                        <i className="fa-solid fa-award" aria-hidden="true"></i>
                        <span>Daftar Grade Kontainer</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {grades.length}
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
                        module="grade"
                        moduleLabel="Grade Kontainer"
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
                                <h2 className="h6 fw-bold text-body mb-0">Daftar Grade Kontainer</h2>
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
                                        placeholder="Cari kode, nama grade, atau pelanggan..."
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
                                    Total: <strong className="text-body">{filtered.length}</strong> data grade
                                </div>
                            </div>
                        </div>

                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                    <tr>
                                        <th className="ps-3 py-3" style={{ width: '60px' }}>No</th>
                                        <th className="px-3 py-3">Pelanggan</th>
                                        <th className="px-3 py-3">Kode Grade</th>
                                        <th className="px-3 py-3">Nama Grade</th>
                                        <th className="px-3 py-3">Nama Kedua Grade</th>
                                        <th className="px-3 py-3 text-center text-nowrap">Total Kontainer</th>
                                        <th className="px-3 py-3 text-center">Urutan</th>
                                        <th className="px-3 py-3 text-center">Status</th>
                                        <th className="pe-3 py-3 text-center" style={{ width: '160px' }}>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {currentSlice.length > 0 ? (
                                        currentSlice.map((grade, idx) => {
                                            const badgeClass =
                                                BADGE_COLOR_CLASSES[grade.badge_color] || BADGE_COLOR_CLASSES.gray;
                                            const codeLabel = grade.container_grade_code || grade.code || '-';
                                            const rawName = String(grade.container_grade_name || '').trim();
                                            const rawSecondName = String(grade.container_grade_second_name || '').trim();
                                            const isToggling = togglingId === grade.grade_id;
                                            return (
                                                <tr key={grade.grade_id}>
                                                    <td className="ps-3 text-body-secondary font-monospace">
                                                        {startIdx + idx + 1}
                                                    </td>
                                                    <td className="px-3 text-body">{grade.customer_name || '-'}</td>
                                                    <td className="px-3">
                                                        <Link
                                                            href={`/super/container/grades/${grade.grade_id}`}
                                                            className={`badge rounded-2 font-monospace fw-bold text-decoration-none px-2 py-1 ${badgeClass}`}
                                                        >
                                                            {codeLabel}
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 fw-bold text-body">
                                                        {rawName ? (
                                                            <Link
                                                                href={`/super/container/grades/${grade.grade_id}`}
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
                                                            href={`/super/container/grades/${grade.grade_id}/containers`}
                                                            className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                                                grade.containers_count > 0
                                                                    ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                                                    : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                                            }`}
                                                            title={`Lihat daftar kontainer ${rawName || codeLabel}`}
                                                        >
                                                            {Number(grade.containers_count || 0).toLocaleString('id-ID')} Unit
                                                        </Link>
                                                    </td>
                                                    <td className="px-3 text-center font-monospace text-body-secondary">
                                                        {grade.sort_order}
                                                    </td>
                                                    <td className="px-3 text-center">
                                                        <StatusBadge active={grade.is_active} />
                                                    </td>
                                                    <td className="pe-3 text-center">
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/container/grades/${grade.grade_id}`)}
                                                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                title="Detail Grade"
                                                                aria-label={`Detail ${rawName || codeLabel}`}
                                                            >
                                                                <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/container/grades/${grade.grade_id}/edit`)}
                                                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                title="Edit Grade"
                                                                aria-label={`Edit ${rawName || codeLabel}`}
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                disabled={isToggling}
                                                                onClick={() => handleToggle(grade)}
                                                                className={`btn btn-sm rounded-2 px-2 py-1 border ${
                                                                    grade.is_active
                                                                        ? 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                                                                        : 'bg-success-subtle text-success border-success-subtle'
                                                                }`}
                                                                title={grade.is_active ? 'Nonaktifkan Grade' : 'Aktifkan Grade'}
                                                                aria-label={grade.is_active ? `Nonaktifkan ${rawName || codeLabel}` : `Aktifkan ${rawName || codeLabel}`}
                                                            >
                                                                {isToggling ? (
                                                                    <span className="spinner-border spinner-border-sm" />
                                                                ) : (
                                                                    <i className={`fa-solid ${grade.is_active ? 'fa-pause' : 'fa-play'}`} aria-hidden="true"></i>
                                                                )}
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(grade)}
                                                                className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                                title="Hapus Grade"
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
                                                    ? 'Tidak ada data Grade Kontainer yang sesuai dengan pencarian.'
                                                    : 'Belum ada data Grade Kontainer di database.'}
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
                                        Hapus Grade Kontainer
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
                                            {deleteTarget.container_grade_name ||
                                                deleteTarget.container_grade_second_name ||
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
