import React, { useEffect, useRef, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import ReportLayout from '../../Components/ReportLayout';
import KepemilikanBadge from '../../Components/KepemilikanBadge';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const BADGE_CLASSES = {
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

export default function ContainerFilteredList({
    title = 'Daftar Total Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    filterMeta = {
        type: '',
        id: 0,
        module_label: 'Kontainer',
        short_label: 'Filter',
        label: '-',
        sublabel: '',
        back_url: '/super/master-data/container',
        detail_url: '',
        icon: 'fa-boxes-stacked',
    },
    records: initialRecords = {
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: 0,
        to: 0,
    },
    layoutRole = 'super',
    dataUrl = '/super/container/filtered-containers/data',
    containerDetailBaseUrl = '/super/master-data/container',
}) {
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [search, setSearch] = useState('');
    const [cy, setCy] = useState('');
    const [perPage, setPerPage] = useState(Number(initialRecords?.per_page || 10));
    const [loading, setLoading] = useState(false);

    const isFirstRender = useRef(true);
    const abortRef = useRef(null);

    const fetchData = async (overrides = {}) => {
        const payload = {
            type: filterMeta.type,
            id: Number(filterMeta.id || 0),
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            cy: overrides.cy !== undefined ? overrides.cy : cy,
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
            const res = await fetch(dataUrl, {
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
                console.error('Gagal memuat daftar kontainer:', err);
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
            return;
        }
        const timer = setTimeout(() => {
            fetchData({ page: 1 });
        }, 250);
        return () => clearTimeout(timer);
    }, [search, cy, perPage]);

    useEffect(() => {
        return () => {
            if (abortRef.current) abortRef.current.abort();
        };
    }, []);

    const rows = Array.isArray(records?.data) ? records.data : [];
    const currentPage = Number(records?.current_page || 1);
    const lastPage = Math.max(1, Number(records?.last_page || 1));
    const total = Number(records?.total || 0);
    const from = Number(records?.from || 0);
    const to = Number(records?.to || 0);

    return (
        <ReportLayout role={layoutRole} title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <button
                            type="button"
                            onClick={() => router.visit(filterMeta.back_url || '/super/master-data/container')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title={`Kembali ke ${filterMeta.module_label}`}
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">{filterMeta.module_label}</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">
                                Total Kontainer: {filterMeta.label}
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                {filterMeta.sublabel
                                    ? `Daftar kontainer terkait ${filterMeta.label} (${filterMeta.sublabel}).`
                                    : `Daftar kontainer yang terdaftar pada ${filterMeta.module_label} ${filterMeta.label}.`}
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-sm-center">
                        <span className="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-xs fw-semibold">
                            <i className={`fa-solid ${filterMeta.icon || 'fa-boxes-stacked'} me-1`} aria-hidden="true"></i>
                            {total.toLocaleString('id-ID')} Unit
                        </span>
                        {filterMeta.detail_url && (
                            <button
                                type="button"
                                onClick={() => router.visit(filterMeta.detail_url)}
                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                            >
                                <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                <span>Lihat Detail {filterMeta.short_label}</span>
                            </button>
                        )}
                    </div>
                </div>

                {/* Main Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
                        <div className="me-lg-2 d-flex align-items-center gap-2">
                            <h2 className="h6 fw-bold text-body mb-0">Daftar Kontainer</h2>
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
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    placeholder="Cari nomor kontainer atau pelanggan..."
                                    className="form-control form-control-sm ps-5 pe-4 py-2 fs-xs rounded-3"
                                />
                                {search && (
                                    <button
                                        type="button"
                                        onClick={() => setSearch('')}
                                        aria-label="Hapus pencarian"
                                        className="btn btn-link position-absolute top-50 end-0 translate-middle-y p-1 me-1 text-body-secondary"
                                    >
                                        <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                                    </button>
                                )}
                            </div>
                            <select
                                className="form-select form-select-sm py-2 fs-xs rounded-3"
                                style={{ width: 'auto', minWidth: '145px' }}
                                value={cy}
                                onChange={(e) => setCy(e.target.value)}
                                aria-label="Filter status CY"
                            >
                                <option value="">Semua Status CY</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <div className="fs-xs text-body-secondary fw-medium text-nowrap">
                                Total: <strong className="text-body">{total.toLocaleString('id-ID')}</strong> kontainer
                            </div>
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3" style={{ width: '60px' }}>No</th>
                                    <th className="px-3 py-3 text-nowrap">No. Kontainer</th>
                                    <th className="px-3 py-3">Pelanggan</th>
                                    <th className="px-3 py-3 text-center">Size</th>
                                    <th className="px-3 py-3">Ownership</th>
                                    <th className="px-3 py-3">Grade</th>
                                    <th className="px-3 py-3">Kategori</th>
                                    <th className="px-3 py-3">MLO</th>
                                    <th className="pe-3 py-3 text-center" style={{ width: '80px' }}>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <TableLoadingRow colSpan={9} label="Memuat data kontainer..." />
                                ) : rows.length > 0 ? (
                                    rows.map((row, idx) => {
                                        const sizeClass = BADGE_CLASSES[row.size_badge_color] || BADGE_CLASSES.gray;
                                        const gradeClass = BADGE_CLASSES[row.grade_badge_color] || BADGE_CLASSES.gray;
                                        return (
                                            <tr key={`${row.container_detail_id}-${row.container_id}`}>
                                                <td className="ps-3 text-body-secondary font-monospace">
                                                    {(from || 1) + idx}
                                                </td>
                                                <td className="px-3 text-nowrap">
                                                    <Link
                                                        href={`${containerDetailBaseUrl}/${row.container_id}`}
                                                        className="fw-bold font-monospace text-body text-decoration-none link-primary"
                                                    >
                                                        {row.container_number || '-'}
                                                    </Link>
                                                </td>
                                                <td className="px-3 text-body">
                                                    {row.customer_name || row.customer_short_name || '-'}
                                                </td>
                                                <td className="px-3 text-center text-nowrap">
                                                    {row.size_code ? (
                                                        <span className={`badge rounded-2 font-monospace fw-semibold px-2 py-1 ${sizeClass}`}>
                                                            {row.size_code}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                                <td className="px-3 text-body-secondary">
                                                    {row.ownership_name || '-'}
                                                </td>
                                                <td className="px-3 text-nowrap">
                                                    {row.grade_name ? (
                                                        <span className={`badge rounded-pill fw-semibold px-2 py-1 ${gradeClass}`}>
                                                            {row.grade_name}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                                <td className="px-3 text-nowrap">
                                                    <KepemilikanBadge label={row.category_name} color={row.category_color} />
                                                </td>
                                                <td className="px-3 text-body-secondary">
                                                    {row.mlo_name || '-'}
                                                </td>
                                                <td className="pe-3 text-center">
                                                    <button
                                                        type="button"
                                                        onClick={() => router.visit(`${containerDetailBaseUrl}/${row.container_id}`)}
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
                                        <td colSpan={9} className="text-center py-5 text-body-secondary">
                                            {search || cy
                                                ? 'Tidak ada kontainer yang sesuai dengan filter.'
                                                : 'Belum ada kontainer terkait.'}
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Footer Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                        <div>
                            Menampilkan <strong className="text-body">{total === 0 ? 0 : from}</strong> -{' '}
                            <strong className="text-body">{to}</strong> dari{' '}
                            <strong className="text-body">{total.toLocaleString('id-ID')}</strong> data
                        </div>
                        <div className="d-flex align-items-center gap-2">
                            <select
                                value={perPage}
                                onChange={(e) => setPerPage(Number(e.target.value) || 10)}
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
                                currentPage={currentPage}
                                totalPages={lastPage}
                                onPageChange={(p) => fetchData({ page: p })}
                                disabled={loading}
                            />
                        </div>
                    </div>
                </div>
            </div>
        </ReportLayout>
    );
}
