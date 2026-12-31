import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import ReactHtmlMount from '../../Components/ReactHtmlMount';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import KepemilikanBadge from '../../Components/KepemilikanBadge';
import ContainerFilterToolbar from '../../Components/ContainerFilterToolbar';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const EMPTY_FILTERS = {
    customer_id: '',
    ownership_id: '',
    grade_id: '',
    category_id: '',
    mlo_id: '',
};

export default function Container({
    title,
    htmlContent,
    mode = 'master',
    records: initialRecords = {
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: 0,
        to: 0,
    },
    filterOptions = {},
}) {
    if (htmlContent) {
        return (
            <SuperLayout
                title={
                    title ||
                    (mode === 'stock'
                        ? 'Stok Aktif Kontainer Depo | Super Admin'
                        : 'Master Kontainer | Super Admin - Cipta Sinergi Sejahtera')
                }
            >
                <ReactHtmlMount html={htmlContent} />
            </SuperLayout>
        );
    }

    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [viewTab, setViewTab] = useState('active');
    const [search, setSearch] = useState('');
    const [filters, setFilters] = useState(EMPTY_FILTERS);
    const [perPage, setPerPage] = useState(Number(initialRecords?.per_page || 10));
    const [loading, setLoading] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);
    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount('container', csrf_token);
    const isFirstRender = useRef(true);
    const abortRef = useRef(null);

    useEffect(() => {
        if (deleteTarget) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => {
            document.body.style.overflow = '';
        };
    }, [deleteTarget]);

    const handleConfirmDelete = () => {
        if (!deleteTarget?.container_id || deleting) return;
        setDeleting(true);
        router.delete(`/super/master-data/container/${deleteTarget.container_id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setDeleteTarget(null);
                refreshTrashCount();
                fetchData({ page: records.current_page || 1 });
            },
            onFinish: () => {
                setDeleting(false);
            },
        });
    };

    const fetchData = async (overrides = {}) => {
        const nextFilters = overrides.filters !== undefined ? overrides.filters : filters;
        const payload = {
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            customer_id: nextFilters.customer_id || '',
            ownership_id: nextFilters.ownership_id || '',
            grade_id: nextFilters.grade_id || '',
            category_id: nextFilters.category_id || '',
            mlo_id: nextFilters.mlo_id || '',
            per_page: overrides.per_page !== undefined ? overrides.per_page : perPage,
            page: overrides.page !== undefined ? overrides.page : 1,
        };

        if (abortRef.current) {
            abortRef.current.abort();
        }
        const controller = new AbortController();
        abortRef.current = controller;

        setLoading(true);
        try {
            const res = await fetch('/super/master-data/container/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify(payload),
                signal: controller.signal,
            });
            if (!res.ok) return;
            const json = await res.json();
            if (json?.records) {
                setRecords(json.records);
            }
        } catch (err) {
            if (err?.name !== 'AbortError') {
                console.error('Gagal memuat data kontainer:', err);
            }
        } finally {
            if (abortRef.current === controller) {
                setLoading(false);
            }
        }
    };

    useEffect(() => {
        if (isFirstRender.current) {
            isFirstRender.current = false;
            return undefined;
        }
        const timer = setTimeout(() => {
            fetchData({ search, page: 1 });
        }, 300);
        return () => clearTimeout(timer);
    }, [search]);

    useEffect(() => {
        return () => {
            if (abortRef.current) {
                abortRef.current.abort();
            }
        };
    }, []);

    const handleFilterChange = (key, val) => {
        const nextFilters = { ...filters, [key]: val };
        setFilters(nextFilters);
        fetchData({ filters: nextFilters, page: 1 });
    };

    const handlePerPageChange = (val) => {
        const next = Number(val) || 10;
        setPerPage(next);
        fetchData({ per_page: next, page: 1 });
    };

    const handleReset = () => {
        setSearch('');
        setFilters(EMPTY_FILTERS);
        fetchData({ search: '', filters: EMPTY_FILTERS, page: 1 });
    };

    const goToPage = (page) => {
        if (page < 1 || page > (records.last_page || 1)) return;
        fetchData({ page });
    };

    const items = records?.data || [];
    const hasFilter =
        search.trim() !== '' ||
        Object.values(filters).some((v) => String(v || '').trim() !== '');
    const formatNumber = (num) => new Intl.NumberFormat('id-ID').format(Number(num || 0));

    return (
        <SuperLayout title={title || 'Master Kontainer | Super Admin - Cipta Sinergi Sejahtera'}>
            <div className="bs-stack-4 w-100">
                {/* Header */}
                <div>
                    <h1 className="fs-3 fw-bold text-body mb-0">Master - Kontainer</h1>
                    <p className="fs-xs text-body-secondary mt-1 mb-0">
                        Kelola data fisik kontainer, tipe kontainer, status ownership, dan lokasi depot yard.
                    </p>
                </div>

                {/* Action Buttons */}
                <div className="d-flex flex-wrap align-items-center gap-2">
                    <div className="dropdown">
                        <button
                            type="button"
                            id="btnImportTemplateDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            className="btn btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-file-import text-indigo" aria-hidden="true"></i>
                            <span>Import &amp; Template</span>
                        </button>

                        <ul
                            className="dropdown-menu shadow-lg border border-secondary-subtle rounded-3 py-2"
                            aria-labelledby="btnImportTemplateDropdown"
                            style={{ minWidth: 'min(310px, calc(100dvw - 2rem))' }}
                        >
                            <li>
                                <h6 className="dropdown-header fs-2xs text-uppercase fw-bold text-body-secondary">
                                    Import Data Excel
                                </h6>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    onClick={() => router.visit('/super/master-data/container/import')}
                                    className="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium"
                                >
                                    <i className="fa-solid fa-box-archive text-warning" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                    <span>Import Data Container</span>
                                </button>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    onClick={() => router.visit('/super/container/movement/import')}
                                    className="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium"
                                >
                                    <i className="fa-solid fa-right-left text-indigo" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                    <span>Import Data Container (Receiving &amp; Delivery)</span>
                                </button>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    onClick={() => router.visit('/super/master-data/container/mlo-import')}
                                    className="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium"
                                >
                                    <i className="fa-solid fa-ship text-primary" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                    <span>Import Update Kontainer MLO</span>
                                </button>
                            </li>
                            <li>
                                <hr className="dropdown-divider my-2" />
                            </li>
                            <li>
                                <h6 className="dropdown-header fs-2xs text-uppercase fw-bold text-body-secondary">
                                    Unduh Template Excel
                                </h6>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    onClick={() => {
                                        window.location.assign('/super/master-data/container/template');
                                    }}
                                    className="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium"
                                >
                                    <i className="fa-solid fa-download text-warning" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                    <span>Template Master</span>
                                </button>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    onClick={() => {
                                        window.location.assign('/super/container/movement/template');
                                    }}
                                    className="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium"
                                >
                                    <i className="fa-solid fa-file-arrow-down text-indigo" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                    <span>Template Rec/Del</span>
                                </button>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    onClick={() => {
                                        window.location.assign('/super/master-data/container/mlo-import/template');
                                    }}
                                    className="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium"
                                >
                                    <i className="fa-solid fa-file-excel text-primary" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                    <span>Template Update MLO</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                {/* Tab Switcher: Daftar Kontainer | Sampah */}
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
                        <i className="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                        <span>Daftar Kontainer</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {formatNumber(records.total)}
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
                        module="container"
                        moduleLabel="Master Kontainer"
                        csrfToken={csrf_token}
                        refreshKey={trashRefreshKey}
                        onCountChange={setTrashCount}
                        onRestored={() => fetchData({ page: 1 })}
                    />
                ) : (
                /* Simple Table Card (Filter via React JS + POST /super/master-data/container/data) */
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Filter Toolbar */}
                    <ContainerFilterToolbar
                        search={search}
                        onSearchChange={setSearch}
                        filters={filters}
                        onFilterChange={handleFilterChange}
                        filterOptions={filterOptions}
                        perPage={perPage}
                        onPerPageChange={handlePerPageChange}
                        hasFilter={hasFilter}
                        onReset={handleReset}
                        loading={loading}
                    />

                    {/* Table */}
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3">No</th>
                                    <th className="py-3">No. Kontainer</th>
                                    <th className="py-3">Customer</th>
                                    <th className="py-3">Ownership</th>
                                    <th className="py-3">Grade</th>
                                    <th className="py-3">Kepemilikan</th>
                                    <th className="py-3">MLO</th>
                                    <th className="pe-3 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <TableLoadingRow colSpan={8} label="Memuat data kontainer..." />
                                ) : items.length > 0 ? (
                                    items.map((row, idx) => {
                                        const rowNo = (records.from || 1) + idx;
                                        const custLabel = String(row.customer_short_name || row.customer_name || '').trim();
                                        const ownershipLabel = String(row.ownership_name || '').trim();
                                        const gradeLabel = String(row.grade_name || '').trim();
                                        const categoryLabel = String(row.category_name || '').trim();
                                        const mloLabel = String(row.mlo_name || '').trim();
                                        const gradeBadgeClass = (() => {
                                            const c = String(row.grade_badge_color || '').toLowerCase();
                                            if (c === 'emerald' || c === 'green') return 'surface-soft-emerald text-success border border-success-subtle';
                                            if (c === 'amber' || c === 'yellow' || c === 'orange') return 'surface-soft-amber text-warning border border-warning-subtle';
                                            if (c === 'rose' || c === 'red') return 'surface-soft-rose text-danger border border-danger-subtle';
                                            return 'surface-soft-cyan text-primary border border-info-subtle';
                                        })();
                                        return (
                                            <tr key={row.container_id}>
                                                <td className="ps-3 text-body-secondary fw-medium">{rowNo}</td>
                                                <td>
                                                    <Link
                                                        href={`/super/master-data/container/${row.container_id}/detail`}
                                                        className="fw-bold font-monospace text-body text-decoration-none"
                                                    >
                                                        {row.container_number || '-'}
                                                    </Link>
                                                </td>
                                                <td className="text-body">{custLabel || '-'}</td>
                                                <td className="text-body">{ownershipLabel || '-'}</td>
                                                <td>
                                                    {gradeLabel ? (
                                                        <span className={`badge rounded-pill ${gradeBadgeClass}`}>
                                                            {gradeLabel}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                                <td>
                                                    <KepemilikanBadge label={categoryLabel} color={row.category_color} />
                                                </td>
                                                <td className="text-body">{mloLabel || '-'}</td>
                                                <td className="pe-3 text-center">
                                                    <div className="d-inline-flex align-items-center gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(`/super/master-data/container/${row.container_id}/detail`)}
                                                            className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                            title="Detail"
                                                            aria-label={`Detail ${row.container_number}`}
                                                        >
                                                            <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(`/super/master-data/container/${row.container_id}/edit`)}
                                                            className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                            title="Edit"
                                                            aria-label={`Edit ${row.container_number}`}
                                                        >
                                                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setDeleteTarget(row)}
                                                            className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                            title="Pindahkan ke Sampah"
                                                            aria-label={`Hapus ${row.container_number}`}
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
                                        <td colSpan={8} className="text-center py-4 text-body-secondary">
                                            Tidak ada data kontainer ditemukan.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Footer Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                        <div className="text-body-secondary">
                            Menampilkan <span className="fw-semibold text-body">{records.from || 0}</span> -{' '}
                            <span className="fw-semibold text-body">{records.to || 0}</span> dari{' '}
                            <span className="fw-semibold text-body">{formatNumber(records.total)}</span> data
                        </div>
                        <TablePagination
                            currentPage={records.current_page || 1}
                            totalPages={records.last_page || 1}
                            onPageChange={goToPage}
                            disabled={loading}
                        />
                    </div>
                </div>
                )}
            </div>

            {/* Modal Konfirmasi Hapus Kontainer */}
            {deleteTarget && typeof document !== 'undefined' && createPortal(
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
                                    <h5 className="modal-title fs-sm fw-bold mb-0">Pindahkan Kontainer ke Sampah?</h5>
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
                                Kontainer <strong className="font-monospace text-body">{deleteTarget.container_number}</strong> beserta data terkaitnya akan dipindahkan ke tab <strong>Sampah</strong>. Data dapat dipulihkan dalam 30 hari sebelum terhapus permanen secara otomatis.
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
                                    <i className={`fa-solid ${deleting ? 'fa-spinner fa-spin' : 'fa-trash-can'} me-1`} aria-hidden="true"></i>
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
