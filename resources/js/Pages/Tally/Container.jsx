import React, { useEffect, useRef, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import TallyLayout from '../../Layouts/TallyLayout';
import KepemilikanBadge from '../../Components/KepemilikanBadge';
import ContainerFilterToolbar from '../../Components/ContainerFilterToolbar';

const EMPTY_FILTERS = {
    customer_id: '',
    ownership_id: '',
    grade_id: '',
    category_id: '',
    mlo_id: '',
};

export default function Container({
    title = 'Master Data Kontainer | Tally - Cipta Sinergi Sejahtera',
    records: initialRecords = {
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: 0,
        to: 0,
    },
    counts: initialCounts = { all: 0, active: 0, inactive: 0 },
    filterOptions = {},
}) {
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [counts, setCounts] = useState(initialCounts);
    const [activeTab, setActiveTab] = useState('all'); // 'all' | 'active' | 'inactive'
    const [search, setSearch] = useState('');
    const [filters, setFilters] = useState(EMPTY_FILTERS);
    const [perPage, setPerPage] = useState(Number(initialRecords?.per_page || 10));
    const [loading, setLoading] = useState(false);
    const isFirstRender = useRef(true);
    const abortRef = useRef(null);

    const fetchData = async (overrides = {}) => {
        const nextTab = overrides.tab !== undefined ? overrides.tab : activeTab;
        const nextFilters = overrides.filters !== undefined ? overrides.filters : filters;
        const cyVal = nextTab === 'active' || nextTab === 'inactive' ? nextTab : '';
        const payload = {
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            cy: cyVal,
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

        setActiveTab(nextTab);
        setLoading(true);
        try {
            const res = await fetch('/tally/master-data/container/data', {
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
            if (json?.records) setRecords(json.records);
            if (json?.counts) setCounts(json.counts);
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
            if (abortRef.current) abortRef.current.abort();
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
        fetchData({ tab: 'all', search: '', filters: EMPTY_FILTERS, page: 1 });
    };

    const goToPage = (page) => {
        if (page < 1 || page > (records.last_page || 1)) return;
        fetchData({ page });
    };

    const items = records?.data || [];
    const hasFilter =
        search.trim() !== '' ||
        activeTab !== 'all' ||
        Object.values(filters).some((v) => String(v || '').trim() !== '');
    const formatNumber = (num) => new Intl.NumberFormat('id-ID').format(Number(num || 0));

    return (
        <TallyLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-boxes-stacked fs-4" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Master Data
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Master Data Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftar seluruh data kontainer di sistem depo.
                            </p>
                        </div>
                    </div>
                </div>

                {/* Tab Bar */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                    <button
                        type="button"
                        onClick={() => fetchData({ tab: 'all', page: 1 })}
                        className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                            activeTab === 'all'
                                ? 'btn-primary shadow-sm'
                                : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                        }`}
                    >
                        <i className="fa-solid fa-layer-group" aria-hidden="true"></i>
                        <span>Semua Kontainer</span>
                        <span
                            className={`badge rounded-pill ${
                                activeTab === 'all' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {formatNumber(counts.all)}
                        </span>
                    </button>

                    <button
                        type="button"
                        onClick={() => fetchData({ tab: 'active', page: 1 })}
                        className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                            activeTab === 'active'
                                ? 'btn-success shadow-sm'
                                : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                        }`}
                    >
                        <i className="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span>Stok Aktif Yard</span>
                        <span
                            className={`badge rounded-pill ${
                                activeTab === 'active' ? 'bg-white text-success' : 'surface-soft-emerald text-success'
                            }`}
                        >
                            {formatNumber(counts.active)}
                        </span>
                    </button>

                    <button
                        type="button"
                        onClick={() => fetchData({ tab: 'inactive', page: 1 })}
                        className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                            activeTab === 'inactive'
                                ? 'btn-secondary shadow-sm'
                                : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                        }`}
                    >
                        <i className="fa-solid fa-truck-arrow-right" aria-hidden="true"></i>
                        <span>Tidak Aktif</span>
                        <span
                            className={`badge rounded-pill ${
                                activeTab === 'inactive' ? 'bg-white text-dark' : 'bg-secondary-subtle text-body-secondary'
                            }`}
                        >
                            {formatNumber(counts.inactive)}
                        </span>
                    </button>
                </div>

                {/* Table Card */}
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
                                    <th className="pe-3 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className={loading ? 'opacity-50' : ''}>
                                {items.length > 0 ? (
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
                                                        href={`/tally/master-data/container/${row.container_id}`}
                                                        className="fw-bold font-monospace text-body text-decoration-none fs-xs"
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
                                                    <button
                                                        type="button"
                                                        onClick={() => router.visit(`/tally/master-data/container/${row.container_id}`)}
                                                        className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                        title="Detail Kontainer"
                                                        aria-label={`Detail ${row.container_number}`}
                                                    >
                                                        <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan={8} className="text-center py-4 text-body-secondary">
                                            {loading ? 'Memuat data...' : 'Tidak ada data kontainer ditemukan.'}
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
                        <div className="d-flex align-items-center gap-1">
                            <button
                                type="button"
                                disabled={loading || (records.current_page || 1) <= 1}
                                onClick={() => goToPage((records.current_page || 1) - 1)}
                                className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-2"
                                aria-label="Halaman sebelumnya"
                            >
                                <i className="fa-solid fa-chevron-left" aria-hidden="true"></i>
                            </button>
                            <span className="px-2 fw-semibold text-body">
                                Hal {records.current_page || 1} / {records.last_page || 1}
                            </span>
                            <button
                                type="button"
                                disabled={loading || (records.current_page || 1) >= (records.last_page || 1)}
                                onClick={() => goToPage((records.current_page || 1) + 1)}
                                className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-2"
                                aria-label="Halaman berikutnya"
                            >
                                <i className="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </TallyLayout>
    );
}
