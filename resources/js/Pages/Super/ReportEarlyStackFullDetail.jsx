import React, { useEffect, useRef, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import ReportLayout from '../../Components/ReportLayout';

function fmtNum(v) {
    return Number(v || 0).toLocaleString('id-ID');
}

function fmtTeus(v) {
    return Number(v || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 2,
    });
}

function fmtDays(v) {
    return Number(v || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
    });
}

function buildPageNumbers(current, total) {
    if (total <= 5) {
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    const pages = [1];
    let start = Math.max(2, current - 1);
    let end = Math.min(total - 1, current + 1);
    if (current <= 3) {
        start = 2;
        end = 4;
    } else if (current >= total - 2) {
        start = total - 3;
        end = total - 1;
    }
    if (start > 2) pages.push('ellipsis-start');
    for (let i = start; i <= end; i++) pages.push(i);
    if (end < total - 1) pages.push('ellipsis-end');
    pages.push(total);
    return pages;
}

export default function ReportEarlyStackFullDetail({
    title = 'Rincian Early Stack FULL | Super Admin - Cipta Sinergi Sejahtera',
    vessel = '',
    records: initialRecords = { data: [], current_page: 1, last_page: 1, per_page: 25, total: 0, from: 0, to: 0 },
    summary: initialSummary = {},
    customersOptions = [],
    mloOptions = [],
    periodLabel: initialPeriodLabel = 'Semua Periode',
    currentMonthLabel = '',
    currentYear = new Date().getFullYear(),
    filters: initialFilters = { period: 'all', start_date: '', end_date: '', stack_status: 'all', customer: 'all', mlo: 'all', search: '', per_page: 25 },
    reportRole = 'super',
    reportUrls = {},
}) {
    const urls = {
        earlyStack: '/super/reports/early-stack-full',
        earlyStackDetailData: '/super/reports/early-stack-full/detail/data',
        earlyStackDetailExport: '/super/reports/early-stack-full/detail/export',
        containerDetailBase: '/super/master-data/container',
        loloDetailBase: '/super/transaction/lolo',
        ...reportUrls,
    };
    const { csrf_token } = usePage().props;

    const [records, setRecords] = useState(initialRecords);
    const [summary, setSummary] = useState(initialSummary);
    const [periodLabel, setPeriodLabel] = useState(initialPeriodLabel);
    const [filters, setFilters] = useState({
        period: initialFilters.period || 'all',
        start_date: initialFilters.start_date || '',
        end_date: initialFilters.end_date || '',
        stack_status: initialFilters.stack_status || 'all',
        customer: initialFilters.customer || 'all',
        mlo: initialFilters.mlo || 'all',
        search: initialFilters.search || '',
        per_page: Number(initialFilters.per_page || 25),
    });
    const [loading, setLoading] = useState(false);

    const abortRef = useRef(null);
    const timerRef = useRef(null);
    const exportFormRef = useRef(null);
    const cardRef = useRef(null);

    useEffect(() => {
        return () => {
            if (timerRef.current) clearTimeout(timerRef.current);
            if (abortRef.current) abortRef.current.abort();
        };
    }, []);

    const fetchData = async (nextFilters, page = 1, scrollTop = false) => {
        if (abortRef.current) abortRef.current.abort();
        const ctrl = new AbortController();
        abortRef.current = ctrl;
        setLoading(true);

        try {
            const res = await fetch(urls.earlyStackDetailData, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify({
                    vessel,
                    ...nextFilters,
                    per_page: Number(nextFilters.per_page || 25),
                    page: Number(page || 1),
                }),
                signal: ctrl.signal,
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const json = await res.json();
            if (json?.records) setRecords(json.records);
            if (json?.summary) setSummary(json.summary);
            if (json?.periodLabel) setPeriodLabel(json.periodLabel);
            if (scrollTop) {
                cardRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } catch (err) {
            if (err.name === 'AbortError') return;
            console.error('Gagal memuat rincian Early Stack FULL:', err);
        } finally {
            setLoading(false);
        }
    };

    const updateFilters = (patch, delay = 50) => {
        setFilters((prev) => {
            const next = { ...prev, ...patch };
            if (timerRef.current) clearTimeout(timerRef.current);
            timerRef.current = setTimeout(() => fetchData(next, 1, false), delay);
            return next;
        });
    };

    const handleReset = () => {
        const next = {
            period: 'all',
            start_date: '',
            end_date: '',
            stack_status: 'all',
            customer: 'all',
            mlo: 'all',
            search: '',
            per_page: 25,
        };
        setFilters(next);
        fetchData(next, 1, false);
    };

    const items = records?.data || [];
    const currentPage = Number(records?.current_page || 1);
    const totalPages = Number(records?.last_page || 1);
    const pageItems = buildPageNumbers(currentPage, totalPages);
    const hasActiveFilters =
        filters.search.trim() !== '' ||
        filters.period !== 'all' ||
        filters.stack_status !== 'all' ||
        filters.customer !== 'all' ||
        filters.mlo !== 'all';

    return (
        <ReportLayout role={reportRole} title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* 1. Header Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-xl-row align-items-xl-center justify-content-xl-between gap-3">
                    <div className="d-flex align-items-start align-items-sm-center gap-3">
                        <button
                            type="button"
                            onClick={() => router.visit(urls.earlyStack)}
                            title="Kembali ke Laporan Early Stack FULL"
                            aria-label="Kembali ke Laporan Early Stack FULL"
                            className="btn bg-body border border-secondary-subtle text-body rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0 shadow-sm report-no-print"
                            style={{ width: '38px', height: '38px' }}
                        >
                            <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Laporan • Early Stack FULL
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">{vessel || 'Rincian Kapal'}</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Customer: <strong className="text-body">{summary.customers || '-'}</strong>
                                {' • '}Periode: <strong className="text-body">{periodLabel}</strong>
                                {' • '}Masuk: <strong className="text-body">{summary.first_in || '-'} - {summary.last_in || '-'}</strong>
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 report-no-print">
                        <button
                            type="button"
                            onClick={() => exportFormRef.current?.submit()}
                            className="btn btn-sm surface-soft-emerald text-success border border-success-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-file-excel" aria-hidden="true"></i>
                            <span>Export Excel</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => window.print()}
                            className="btn btn-sm btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-print" aria-hidden="true"></i>
                            <span>Cetak Laporan</span>
                        </button>
                    </div>

                    <form
                        ref={exportFormRef}
                        method="POST"
                        action={urls.earlyStackDetailExport}
                        className="d-none"
                    >
                        <input type="hidden" name="_token" value={csrf_token || ''} />
                        <input type="hidden" name="vessel" value={vessel} />
                        <input type="hidden" name="period" value={filters.period} />
                        <input type="hidden" name="start_date" value={filters.start_date} />
                        <input type="hidden" name="end_date" value={filters.end_date} />
                        <input type="hidden" name="stack_status" value={filters.stack_status} />
                        <input type="hidden" name="customer" value={filters.customer} />
                        <input type="hidden" name="mlo" value={filters.mlo} />
                        <input type="hidden" name="search" value={filters.search} />
                    </form>
                </div>

                {/* 2. KPI Summary Cards */}
                <div className="row g-3">
                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Total Box &amp; TEUS</span>
                                <span className="rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-layer-group fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-indigo">{fmtNum(summary.total_boxes)}</span>
                                <span className="fs-xs text-body-secondary">Box ({fmtTeus(summary.total_teus)} TEUS)</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex justify-content-between fs-2xs text-body-secondary">
                                <span>20ft: <strong className="text-body">{fmtNum(summary.box_20)}</strong></span>
                                <span>40ft+: <strong className="text-body">{fmtNum(summary.box_40_plus)}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Masih Stack (In Yard)</span>
                                <span className="rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-warehouse fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-warning">{fmtNum(summary.in_yard_boxes)}</span>
                                <span className="fs-xs text-body-secondary">Box</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                                Belum tercatat transaksi Gate Out
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Sudah Gate Out</span>
                                <span className="rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-truck-arrow-right fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-success">{fmtNum(summary.gated_out_boxes)}</span>
                                <span className="fs-xs text-body-secondary">Box</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                                Sudah tercatat Delivery / Relokasi
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Rata-rata Lama Stack</span>
                                <span className="rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-clock fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-primary">{fmtDays(summary.avg_dwell_days)}</span>
                                <span className="fs-xs text-body-secondary">Hari</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                                Dihitung inklusif dari tanggal masuk
                            </div>
                        </div>
                    </div>
                </div>

                {/* 3. Main Table Card */}
                <div
                    ref={cardRef}
                    className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden position-relative"
                >
                    {/* Filter Bar */}
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            fetchData(filters, 1, false);
                        }}
                        className="p-3 bg-body-tertiary border-bottom border-secondary-subtle report-no-print"
                    >
                        <div className="row g-2 align-items-end">
                            <div className="col-12 col-md-4 col-lg-3">
                                <label htmlFor="esfd-search" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Cari Kontainer / Nopol / RO / DO
                                </label>
                                <div className="position-relative">
                                    <i
                                        className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"
                                        aria-hidden="true"
                                    ></i>
                                    <input
                                        id="esfd-search"
                                        type="text"
                                        value={filters.search}
                                        onChange={(e) => updateFilters({ search: e.target.value }, 250)}
                                        placeholder="Cari kontainer, nopol, RO/DO..."
                                        className="form-control form-control-sm ps-5 pe-4 py-2 fs-xs rounded-3 bg-body"
                                    />
                                    {filters.search && (
                                        <button
                                            type="button"
                                            onClick={() => updateFilters({ search: '' }, 0)}
                                            aria-label="Hapus pencarian"
                                            className="btn btn-link position-absolute top-50 end-0 translate-middle-y p-1 me-1 text-body-secondary"
                                        >
                                            <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                                        </button>
                                    )}
                                </div>
                            </div>

                            <div className="col-6 col-md-4 col-lg-2">
                                <label htmlFor="esfd-period" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Periode Masuk
                                </label>
                                <select
                                    id="esfd-period"
                                    value={filters.period}
                                    onChange={(e) => updateFilters({ period: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua Periode</option>
                                    <option value="today">Hari Ini</option>
                                    <option value="7days">7 Hari Terakhir</option>
                                    <option value="this_month">Bulan Ini ({currentMonthLabel})</option>
                                    <option value="this_year">Tahun {currentYear}</option>
                                    <option value="custom">Rentang Kustom</option>
                                </select>
                            </div>

                            <div className="col-6 col-md-4 col-lg-2">
                                <label htmlFor="esfd-status" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Status Stack
                                </label>
                                <select
                                    id="esfd-status"
                                    value={filters.stack_status}
                                    onChange={(e) => updateFilters({ stack_status: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="in_yard">Masih Stack</option>
                                    <option value="gated_out">Sudah Gate Out</option>
                                </select>
                            </div>

                            <div className="col-6 col-md-4 col-lg-2">
                                <label htmlFor="esfd-customer" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Customer
                                </label>
                                <select
                                    id="esfd-customer"
                                    value={filters.customer}
                                    onChange={(e) => updateFilters({ customer: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua Customer</option>
                                    {customersOptions.map((c) => (
                                        <option key={c.id} value={String(c.id)}>
                                            {c.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="col-6 col-md-4 col-lg-2">
                                <label htmlFor="esfd-mlo" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    MLO
                                </label>
                                <select
                                    id="esfd-mlo"
                                    value={filters.mlo}
                                    onChange={(e) => updateFilters({ mlo: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua MLO</option>
                                    {mloOptions.map((m) => (
                                        <option key={m.id} value={String(m.id)}>
                                            {m.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="col-12 col-md-4 col-lg-1 d-flex align-items-center justify-content-end gap-1">
                                <select
                                    value={filters.per_page}
                                    onChange={(e) => updateFilters({ per_page: Number(e.target.value) }, 0)}
                                    aria-label="Jumlah data per halaman"
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value={15}>15</option>
                                    <option value={25}>25</option>
                                    <option value={50}>50</option>
                                    <option value={100}>100</option>
                                </select>
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={handleReset}
                                        title="Reset filter"
                                        aria-label="Reset filter"
                                        className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-2 py-2 fs-xs"
                                    >
                                        <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                    </button>
                                )}
                            </div>

                            {filters.period === 'custom' && (
                                <>
                                    <div className="col-6 col-md-3 col-lg-2">
                                        <label htmlFor="esfd-start" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                            Dari Tanggal
                                        </label>
                                        <input
                                            id="esfd-start"
                                            type="date"
                                            value={filters.start_date}
                                            onChange={(e) => updateFilters({ start_date: e.target.value }, 100)}
                                            className="form-control form-control-sm py-2 fs-xs rounded-3 bg-body"
                                        />
                                    </div>
                                    <div className="col-6 col-md-3 col-lg-2">
                                        <label htmlFor="esfd-end" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                            Sampai Tanggal
                                        </label>
                                        <input
                                            id="esfd-end"
                                            type="date"
                                            value={filters.end_date}
                                            onChange={(e) => updateFilters({ end_date: e.target.value }, 100)}
                                            className="form-control form-control-sm py-2 fs-xs rounded-3 bg-body"
                                        />
                                    </div>
                                </>
                            )}
                        </div>
                    </form>

                    {/* Table */}
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3" style={{ width: '55px' }}>No</th>
                                    <th className="px-3 py-3 text-nowrap">LOLO #</th>
                                    <th className="px-3 py-3 text-nowrap">No. Kontainer</th>
                                    <th className="px-3 py-3 text-center text-nowrap">Size</th>
                                    <th className="px-3 py-3 text-nowrap">MLO</th>
                                    <th className="px-3 py-3 text-nowrap">Customer</th>
                                    <th className="px-3 py-3 text-nowrap">Tgl Masuk (In)</th>
                                    <th className="px-3 py-3 text-nowrap">Tgl Keluar (Out)</th>
                                    <th className="px-3 py-3 text-end text-nowrap">Lama Stack</th>
                                    <th className="px-3 py-3 text-center text-nowrap">Status</th>
                                    <th className="pe-3 py-3 text-center report-no-print" style={{ width: '75px' }}>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan={11} className="text-center py-5 text-body-secondary">
                                            <span className="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                                            Memuat rincian Early Stack FULL...
                                        </td>
                                    </tr>
                                ) : items.length === 0 ? (
                                    <tr>
                                        <td colSpan={11} className="text-center py-5 text-body-secondary">
                                            <i className="fa-solid fa-layer-group fs-3 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                            Tidak ada rincian kontainer yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((it, idx) => (
                                        <tr key={`${it.lolo_id}-${it.container_id || idx}`}>
                                            <td className="ps-3 font-monospace text-body-secondary">
                                                {(records.from || 1) + idx}
                                            </td>
                                            <td className="px-3 font-monospace text-body-secondary text-nowrap">
                                                #{it.lolo_id}
                                            </td>
                                            <td className="px-3 font-monospace fw-bold text-nowrap">
                                                {it.container_id ? (
                                                    <Link
                                                        href={`${urls.containerDetailBase}/${it.container_id}/detail`}
                                                        className="text-decoration-none text-primary fw-bold"
                                                    >
                                                        {it.container_number}
                                                    </Link>
                                                ) : (
                                                    it.container_number
                                                )}
                                            </td>
                                            <td className="px-3 text-center font-monospace text-nowrap">
                                                {it.size_code}
                                            </td>
                                            <td className="px-3 text-nowrap">
                                                {it.mlo_name || '-'}
                                            </td>
                                            <td className="px-3 text-nowrap">
                                                {it.customer_name || '-'}
                                            </td>
                                            <td className="px-3 font-monospace text-body-secondary text-nowrap fs-2xs">
                                                {it.tgl_in}
                                            </td>
                                            <td className="px-3 font-monospace text-body-secondary text-nowrap fs-2xs">
                                                {it.tgl_out || '-'}
                                            </td>
                                            <td className="px-3 text-end font-monospace fw-semibold text-nowrap">
                                                {fmtNum(it.dwell_days)} hr
                                            </td>
                                            <td className="px-3 text-center text-nowrap">
                                                {it.is_in_yard ? (
                                                    <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                        Masih Stack
                                                    </span>
                                                ) : (
                                                    <span className="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                                        Sudah Gate Out
                                                    </span>
                                                )}
                                            </td>
                                            <td className="pe-3 text-center report-no-print">
                                                <button
                                                    type="button"
                                                    onClick={() => router.visit(`${urls.loloDetailBase}/${it.lolo_id}`)}
                                                    className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                    title={`Lihat Detail LOLO #${it.lolo_id}`}
                                                    aria-label={`Lihat Detail LOLO #${it.lolo_id}`}
                                                >
                                                    <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 fs-xs text-body-secondary report-no-print">
                        <div>
                            Menampilkan <strong className="text-body">{records.from || 0}</strong> -{' '}
                            <strong className="text-body">{records.to || 0}</strong> dari{' '}
                            <strong className="text-body">{fmtNum(records.total || 0)}</strong> kontainer Early Stack FULL
                        </div>

                        <div className="d-flex align-items-center gap-1">
                            <button
                                type="button"
                                disabled={loading || currentPage <= 1}
                                onClick={() => fetchData(filters, currentPage - 1, true)}
                                aria-label="Halaman sebelumnya"
                                className="btn btn-sm bg-body border border-secondary-subtle rounded-2 px-2"
                            >
                                <i className="fa-solid fa-chevron-left" aria-hidden="true"></i>
                            </button>

                            <div className="d-none d-sm-flex align-items-center gap-1">
                                {pageItems.map((item) =>
                                    typeof item === 'number' ? (
                                        <button
                                            key={item}
                                            type="button"
                                            onClick={() => fetchData(filters, item, true)}
                                            className={`btn btn-sm rounded-2 px-2 fw-semibold ${
                                                item === currentPage
                                                    ? 'btn-primary shadow-sm'
                                                    : 'bg-body border border-secondary-subtle text-body'
                                            }`}
                                            style={{ minWidth: '30px' }}
                                            aria-current={item === currentPage ? 'page' : undefined}
                                        >
                                            {item}
                                        </button>
                                    ) : (
                                        <span key={item} className="px-1 text-body-secondary">
                                            …
                                        </span>
                                    )
                                )}
                            </div>

                            <span className="d-sm-none px-2 fw-semibold text-body">
                                Hal {currentPage} / {totalPages}
                            </span>

                            <button
                                type="button"
                                disabled={loading || currentPage >= totalPages}
                                onClick={() => fetchData(filters, currentPage + 1, true)}
                                aria-label="Halaman berikutnya"
                                className="btn btn-sm bg-body border border-secondary-subtle rounded-2 px-2"
                            >
                                <i className="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <style>{`
                @media print {
                    header, aside, nav, .report-no-print {
                        display: none !important;
                    }
                    body { background: #ffffff !important; }
                }
            `}</style>
        </ReportLayout>
    );
}
