import React, { useEffect, useRef, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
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

export default function ContainerStock({
    title = 'Stok Kontainer | Super Admin - Cipta Sinergi Sejahtera',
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
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [search, setSearch] = useState('');
    const [filters, setFilters] = useState(EMPTY_FILTERS);
    const [perPage, setPerPage] = useState(Number(initialRecords?.per_page || 10));
    const [loading, setLoading] = useState(false);

    const isFirstRender = useRef(true);
    const abortRef = useRef(null);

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
            const res = await fetch('/super/container/stock/data', {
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
                console.error('Gagal memuat data stok kontainer:', err);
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
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-warehouse fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar Stok Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftar kontainer dengan status CY aktif dan kondisi Available, Stuffing, atau Stripping.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-sm-center">
                        <div className="dropdown">
                            <button
                                type="button"
                                id="btnStockImportTemplateDropdown"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                className="btn btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3 shadow-sm cursor-pointer"
                            >
                                <i className="fa-solid fa-file-import text-indigo" aria-hidden="true"></i>
                                <span>Import &amp; Template</span>
                            </button>
                            <ul
                                className="dropdown-menu dropdown-menu-end shadow-lg border border-secondary-subtle rounded-3 py-2"
                                aria-labelledby="btnStockImportTemplateDropdown"
                                style={{ minWidth: 'min(290px, calc(100dvw - 2rem))' }}
                            >
                                <li>
                                    <h6 className="dropdown-header fs-2xs text-uppercase fw-bold text-body-secondary">
                                        Import Data Excel
                                    </h6>
                                </li>
                                <li>
                                    <button
                                        type="button"
                                        onClick={() => router.visit('/super/container/stock/import')}
                                        className="dropdown-item d-flex align-items-center gap-2 py-2 fs-xs fw-medium"
                                    >
                                        <i className="fa-solid fa-warehouse text-indigo" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                        <span>Import Update Stok Kontainer</span>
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
                                            window.location.assign('/super/container/stock/import/template');
                                        }}
                                        className="dropdown-item d-flex align-items-center gap-2 py-2 fs-xs fw-medium"
                                    >
                                        <i className="fa-solid fa-download text-success" style={{ width: '18px', textAlign: 'center' }} aria-hidden="true"></i>
                                        <span>Unduh Template Excel Stok</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <span className="badge rounded-pill surface-soft-emerald text-success border border-success-subtle px-3 py-2 fs-xs fw-semibold">
                            <i className="fa-solid fa-circle-check me-1" aria-hidden="true"></i>
                            {formatNumber(records.total)} Unit Aktif
                        </span>
                    </div>
                </div>

                {/* Main Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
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
                                    <th className="py-3">Condition</th>
                                    <th className="pe-3 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <TableLoadingRow colSpan={9} label="Memuat data stok kontainer..." />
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
                                                <td>
                                                    {(() => {
                                                        const cond = String(row.condition || '').trim().toLowerCase();
                                                        if (cond === 'available') {
                                                            return (
                                                                <span className="badge rounded-pill surface-soft-emerald text-success border border-success-subtle">
                                                                    Available
                                                                </span>
                                                            );
                                                        }
                                                        if (cond === 'stuffing') {
                                                            return (
                                                                <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle">
                                                                    Stuffing
                                                                </span>
                                                            );
                                                        }
                                                        if (cond === 'stripping') {
                                                            return (
                                                                <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle">
                                                                    Stripping
                                                                </span>
                                                            );
                                                        }
                                                        return (
                                                            <span className="badge rounded-pill bg-secondary-subtle text-body-secondary border border-secondary-subtle">
                                                                {row.condition || '-'}
                                                            </span>
                                                        );
                                                    })()}
                                                </td>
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
                                                    </div>
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan={9} className="text-center py-4 text-body-secondary">
                                            Tidak ada stok kontainer aktif ditemukan.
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
            </div>
        </SuperLayout>
    );
}
