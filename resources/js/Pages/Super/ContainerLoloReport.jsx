import React, { useEffect, useMemo, useRef, useState } from 'react';
import { router, usePage } from '@inertiajs/react';
import ReportLayout from '../../Components/ReportLayout';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const SHIFT_ORDER = {
    'I (08.00 - 16.00)': 1,
    'II (16.00 - 24.00)': 2,
    'III (00.00 - 08.00)': 3,
};
const MOVE_ORDER = {
    IN: 1,
    OUT: 2,
    RECEIVING: 1,
    DELIVERY: 2,
    RELOKASI: 3,
};

function pad(n) {
    return String(n).padStart(2, '0');
}

function toDtLocal(dateObj, hms = '00:00') {
    return `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}T${hms}`;
}

function computePresetRange(presetKey) {
    const base = new Date();
    if (presetKey === 'today') {
        return { start: toDtLocal(base, '00:00'), end: toDtLocal(base, '23:59') };
    }
    if (presetKey === 'yesterday') {
        const yest = new Date(base);
        yest.setDate(yest.getDate() - 1);
        return { start: toDtLocal(yest, '00:00'), end: toDtLocal(yest, '23:59') };
    }
    if (presetKey === '7days') {
        const d7 = new Date(base);
        d7.setDate(d7.getDate() - 6);
        return { start: toDtLocal(d7, '00:00'), end: toDtLocal(base, '23:59') };
    }
    if (presetKey === 'month') {
        const mStart = new Date(base.getFullYear(), base.getMonth(), 1);
        const mEnd = new Date(base.getFullYear(), base.getMonth() + 1, 0);
        return { start: toDtLocal(mStart, '00:00'), end: toDtLocal(mEnd, '23:59') };
    }
    if (presetKey === 'all') {
        return {
            start: `${base.getFullYear()}-01-01T00:00`,
            end: `${base.getFullYear()}-12-31T23:59`,
        };
    }
    return null;
}

function formatNum(v) {
    const n = Number(v || 0);
    return Number.isInteger(n)
        ? n.toLocaleString('id-ID')
        : n.toLocaleString('id-ID', { maximumFractionDigits: 2 });
}

function formatTeus(v) {
    return Number(v || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
    });
}

function shortDate(ymd) {
    const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(ymd || '');
    if (!m) return ymd || '-';
    return `${m[3]}-${MONTHS[parseInt(m[2], 10) - 1]}-${m[1].slice(2)}`;
}

function getSpanDays(startDt, endDt) {
    const sm = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(startDt || ''));
    const em = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(endDt || ''));
    if (!sm || !em) return 0;
    const startUtc = Date.UTC(Number(sm[1]), Number(sm[2]) - 1, Number(sm[3]));
    const endUtc = Date.UTC(Number(em[1]), Number(em[2]) - 1, Number(em[3]));
    if (endUtc < startUtc) return 0;
    return Math.floor((endUtc - startUtc) / 86400000) + 1;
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

export default function ContainerLoloReport({
    title = 'Laporan Harian Per Shift | Super Admin - Cipta Sinergi Sejahtera',
    reportData: initialReportData = {},
    reportUrl = '/super/transaction/lolo/report',
    exportUrl = '/super/transaction/lolo/report/export',
    reportRole = 'super',
    loloIndexUrl = '/super/transaction/lolo',
}) {
    const { csrf_token } = usePage().props;
    const defaultRange = useMemo(() => computePresetRange('today'), []);

    const [reportData, setReportData] = useState(initialReportData || {});
    const [filters, setFilters] = useState(() => ({
        preset: initialReportData?.preset || 'today',
        start_datetime: initialReportData?.start_datetime || defaultRange.start,
        end_datetime: initialReportData?.end_datetime || defaultRange.end,
        shift: initialReportData?.selected_shift || 'all',
        movement: initialReportData?.selected_movement || 'all',
        size: initialReportData?.selected_size || 'all',
        status: initialReportData?.selected_status || 'all',
    }));
    const [loading, setLoading] = useState(false);
    const [loadError, setLoadError] = useState('');
    const [currentPage, setCurrentPage] = useState(1);
    const [daysPerPage, setDaysPerPage] = useState(5);

    const abortRef = useRef(null);
    const timerRef = useRef(null);
    const exportFormRef = useRef(null);
    const tableCardRef = useRef(null);

    useEffect(() => {
        if (typeof window !== 'undefined' && window.location.search) {
            try {
                window.history.replaceState(null, '', reportUrl);
            } catch (e) {}
        }
        return () => {
            if (timerRef.current) clearTimeout(timerRef.current);
            if (abortRef.current) abortRef.current.abort();
        };
    }, [reportUrl]);

    const fetchReport = async (nextFilters) => {
        if (!nextFilters.start_datetime || !nextFilters.end_datetime) return;

        if (abortRef.current) abortRef.current.abort();
        const ctrl = new AbortController();
        abortRef.current = ctrl;
        setLoading(true);
        setLoadError('');

        try {
            const formData = new FormData();
            formData.append('_token', csrf_token || '');
            formData.append('ajax', '1');
            Object.entries(nextFilters).forEach(([k, v]) => {
                formData.append(k, String(v ?? ''));
            });

            const res = await fetch(reportUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: formData,
                signal: ctrl.signal,
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const json = await res.json();
            setReportData(json?.data || {});
            setCurrentPage(1);
        } catch (err) {
            if (err.name === 'AbortError') return;
            console.error('Gagal memuat laporan LOLO:', err);
            setLoadError('Terjadi kesalahan saat memuat data laporan. Silakan coba beberapa saat lagi.');
        } finally {
            setLoading(false);
        }
    };

    const updateFiltersAndLoad = (patch, delay = 50) => {
        setCurrentPage(1);
        setFilters((prev) => {
            const next = { ...prev, ...patch };
            if (timerRef.current) clearTimeout(timerRef.current);
            timerRef.current = setTimeout(() => fetchReport(next), delay);
            return next;
        });
    };

    const handlePresetChange = (presetKey) => {
        const range = presetKey !== 'custom' ? computePresetRange(presetKey) : null;
        if (range) {
            updateFiltersAndLoad(
                {
                    preset: presetKey,
                    start_datetime: range.start,
                    end_datetime: range.end,
                },
                50
            );
        } else {
            updateFiltersAndLoad({ preset: presetKey }, 50);
        }
    };

    const handleReset = () => {
        const range = computePresetRange('today');
        updateFiltersAndLoad(
            {
                preset: 'today',
                start_datetime: range.start,
                end_datetime: range.end,
                shift: 'all',
                movement: 'all',
                size: 'all',
                status: 'all',
            },
            0
        );
    };

    const handleExport = () => {
        exportFormRef.current?.submit();
    };

    const kpi = reportData?.kpi || {};
    const avgTeus = Number(kpi.total_boxes || 0) > 0
        ? Math.round((Number(kpi.total_teus || 0) / Number(kpi.total_boxes || 1)) * 100) / 100
        : 0;
    const labelPeriod = reportData?.label_period || '-';

    const sizeOptions = useMemo(() => {
        const list = (reportData?.available_sizes || []).map((s) => String(s));
        if (filters.size !== 'all' && !list.includes(String(filters.size))) {
            list.push(String(filters.size));
        }
        return Array.from(new Set(list)).sort((a, b) => Number(a) - Number(b));
    }, [reportData?.available_sizes, filters.size]);

    const tree = reportData?.tree || {};
    const dateKeys = useMemo(() => Object.keys(tree).sort((a, b) => b.localeCompare(a)), [tree]);
    const grandTotal = reportData?.grand_total || { boxes: 0, teus: 0 };
    const multiDate = dateKeys.length > 1;

    const selectedSpanDays = useMemo(
        () => getSpanDays(filters.start_datetime, filters.end_datetime),
        [filters.start_datetime, filters.end_datetime]
    );
    const isPaginationActive = selectedSpanDays >= 10 || dateKeys.length >= 10;
    const totalPages = isPaginationActive ? Math.max(1, Math.ceil(dateKeys.length / daysPerPage)) : 1;
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = isPaginationActive ? (safePage - 1) * daysPerPage : 0;
    const visibleDateKeys = useMemo(
        () => (isPaginationActive ? dateKeys.slice(startIdx, startIdx + daysPerPage) : dateKeys),
        [isPaginationActive, dateKeys, startIdx, daysPerPage]
    );
    const pageSubtotal = useMemo(() => {
        let boxes = 0;
        let teus = 0;
        visibleDateKeys.forEach((k) => {
            boxes += Number(tree[k]?.subtotal?.boxes || 0);
            teus += Number(tree[k]?.subtotal?.teus || 0);
        });
        return { boxes, teus };
    }, [visibleDateKeys, tree]);
    const pageItems = useMemo(
        () => buildPageNumbers(safePage, totalPages),
        [safePage, totalPages]
    );

    const handlePageChange = (nextPage) => {
        const clamped = Math.max(1, Math.min(totalPages, nextPage));
        if (clamped === safePage) return;
        setCurrentPage(clamped);
        tableCardRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    return (
        <ReportLayout role={reportRole} title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* 1. Header Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 report-no-print">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0"
                            style={{ width: '44px', height: '44px' }}
                        >
                            <i className="fa-solid fa-table-list fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Laporan • Harian Per Shift
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">
                                Laporan Harian Per Shift
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Rekapitulasi pergerakan kontainer harian &amp; shift operasional untuk Receiving, Delivery, dan Relokasi.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit(loloIndexUrl)}
                            className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-list" aria-hidden="true"></i>
                            <span>Daftar LOLO</span>
                        </button>
                        <button
                            type="button"
                            onClick={handleExport}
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

                    {/* Hidden POST form for Excel download */}
                    <form
                        ref={exportFormRef}
                        method="POST"
                        action={exportUrl}
                        className="d-none"
                    >
                        <input type="hidden" name="_token" value={csrf_token || ''} />
                        <input type="hidden" name="preset" value={filters.preset} />
                        <input type="hidden" name="start_datetime" value={filters.start_datetime} />
                        <input type="hidden" name="end_datetime" value={filters.end_datetime} />
                        <input type="hidden" name="shift" value={filters.shift} />
                        <input type="hidden" name="movement" value={filters.movement} />
                        <input type="hidden" name="size" value={filters.size} />
                        <input type="hidden" name="status" value={filters.status} />
                    </form>
                </div>

                {/* 2. KPI Summary Cards */}
                <div className="row g-3 report-no-print">
                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-body-secondary text-uppercase">Total Box</span>
                                <div
                                    className="rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center"
                                    style={{ width: '34px', height: '34px' }}
                                >
                                    <i className="fa-solid fa-boxes-stacked fs-xs" aria-hidden="true"></i>
                                </div>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-body">{formatNum(kpi.total_boxes)}</span>
                                <span className="fs-xs fw-medium text-body-secondary">Unit Box</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span>Empty: <strong className="text-body">{formatNum(kpi.empty_boxes)}</strong></span>
                                <span>Full: <strong className="text-body">{formatNum(kpi.full_boxes)}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-body-secondary text-uppercase">Total Volume TEUS</span>
                                <div
                                    className="rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center"
                                    style={{ width: '34px', height: '34px' }}
                                >
                                    <i className="fa-solid fa-weight-hanging fs-xs" aria-hidden="true"></i>
                                </div>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-indigo">{formatTeus(kpi.total_teus)}</span>
                                <span className="fs-xs fw-medium text-body-secondary">TEUS</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary text-truncate">
                                Rata-rata: <strong className="text-body">{avgTeus}</strong> TEU / Box
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-body-secondary text-uppercase">IN (Receiving)</span>
                                <div
                                    className="rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center"
                                    style={{ width: '34px', height: '34px' }}
                                >
                                    <i className="fa-solid fa-truck-ramp-box fs-xs" aria-hidden="true"></i>
                                </div>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-success">{formatNum(kpi.receiving_boxes)}</span>
                                <span className="fs-xs fw-medium text-body-secondary">Box</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span>Volume TEUS:</span>
                                <strong className="text-success">{formatTeus(kpi.receiving_teus)} TEUS</strong>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-body-secondary text-uppercase">OUT (Delivery &amp; Relokasi)</span>
                                <div
                                    className="rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center"
                                    style={{ width: '34px', height: '34px' }}
                                >
                                    <i className="fa-solid fa-truck-arrow-right fs-xs" aria-hidden="true"></i>
                                </div>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-3 fw-bold text-warning">{formatNum(kpi.delivery_boxes)}</span>
                                <span className="fs-xs fw-medium text-body-secondary">Box</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span>Volume TEUS:</span>
                                <strong className="text-warning">{formatTeus(kpi.delivery_teus)} TEUS</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {/* 3. Main Report Card (Filter Toolbar + Pivot Table / Empty State) */}
                <div
                    ref={tableCardRef}
                    id="report-printable-area"
                    className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden position-relative"
                >
                    {/* Filter Toolbar */}
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle report-no-print">
                        <div className="row g-2 align-items-end">
                            {/* Row 1 */}
                            <div className="col-12 col-sm-4 col-lg-2">
                                <label htmlFor="f-preset" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Preset Waktu
                                </label>
                                <select
                                    id="f-preset"
                                    value={filters.preset}
                                    onChange={(e) => handlePresetChange(e.target.value)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="today">Hari Ini</option>
                                    <option value="yesterday">Kemarin</option>
                                    <option value="7days">7 Hari Terakhir</option>
                                    <option value="month">Bulan Ini</option>
                                    <option value="all">Semua Waktu</option>
                                    <option value="custom">Rentang Kustom</option>
                                </select>
                            </div>

                            <div className="col-12 col-sm-4 col-lg-3">
                                <label htmlFor="f-start-datetime" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Waktu Mulai
                                </label>
                                <input
                                    id="f-start-datetime"
                                    type="datetime-local"
                                    value={filters.start_datetime}
                                    onChange={(e) =>
                                        updateFiltersAndLoad(
                                            { preset: 'custom', start_datetime: e.target.value },
                                            250
                                        )
                                    }
                                    className="form-control form-control-sm py-2 fs-xs rounded-3 bg-body"
                                />
                            </div>

                            <div className="col-12 col-sm-4 col-lg-3">
                                <label htmlFor="f-end-datetime" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Waktu Selesai
                                </label>
                                <input
                                    id="f-end-datetime"
                                    type="datetime-local"
                                    value={filters.end_datetime}
                                    onChange={(e) =>
                                        updateFiltersAndLoad(
                                            { preset: 'custom', end_datetime: e.target.value },
                                            250
                                        )
                                    }
                                    className="form-control form-control-sm py-2 fs-xs rounded-3 bg-body"
                                />
                            </div>

                            <div className="col-12 col-lg-4">
                                <label htmlFor="f-shift" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Shift Kerja
                                </label>
                                <select
                                    id="f-shift"
                                    value={filters.shift}
                                    onChange={(e) => updateFiltersAndLoad({ shift: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua Shift</option>
                                    <option value="I (08.00 - 16.00)">I (08.00 - 16.00)</option>
                                    <option value="II (16.00 - 24.00)">II (16.00 - 24.00)</option>
                                    <option value="III (00.00 - 08.00)">III (00.00 - 08.00)</option>
                                </select>
                            </div>

                            {/* Row 2 */}
                            <div className="col-6 col-sm-4 col-lg-3">
                                <label htmlFor="f-movement" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Movement
                                </label>
                                <select
                                    id="f-movement"
                                    value={filters.movement}
                                    onChange={(e) => updateFiltersAndLoad({ movement: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua</option>
                                    <option value="IN">IN (Receiving)</option>
                                    <option value="OUT">OUT (Delivery &amp; Relokasi)</option>
                                </select>
                            </div>

                            <div className="col-6 col-sm-4 col-lg-2">
                                <label htmlFor="f-size" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Size
                                </label>
                                <select
                                    id="f-size"
                                    value={filters.size}
                                    onChange={(e) => updateFiltersAndLoad({ size: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua</option>
                                    {sizeOptions.map((sz) => (
                                        <option key={sz} value={sz}>
                                            {sz}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="col-12 col-sm-4 col-lg-2">
                                <label htmlFor="f-status" className="form-label fs-2xs fw-bold text-body-secondary mb-1">
                                    Status
                                </label>
                                <select
                                    id="f-status"
                                    value={filters.status}
                                    onChange={(e) => updateFiltersAndLoad({ status: e.target.value }, 50)}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="EMPTY">EMPTY</option>
                                    <option value="FULL">FULL</option>
                                </select>
                            </div>

                            <div className="col-12 col-lg-5 d-flex flex-wrap align-items-center justify-content-between justify-content-lg-end gap-2 pt-2 pt-lg-0">
                                <div className="fs-xs text-body-secondary d-flex align-items-center gap-2">
                                    <i className="fa-regular fa-clock text-indigo" aria-hidden="true"></i>
                                    <span>
                                        Periode: <strong className="text-body">{labelPeriod}</strong>
                                    </span>
                                </div>
                                <button
                                    type="button"
                                    onClick={handleReset}
                                    className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                                >
                                    <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                    <span>Reset Filter</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Error / Empty / Table */}
                    {loadError ? (
                        <div className="d-flex flex-column align-items-center justify-content-center text-center p-4 p-md-5">
                            <div
                                className="rounded-4 surface-soft-rose border border-danger-subtle d-flex align-items-center justify-content-center text-danger mb-3 shadow-sm"
                                style={{ width: '56px', height: '56px' }}
                            >
                                <i className="fa-solid fa-triangle-exclamation fs-4" aria-hidden="true"></i>
                            </div>
                            <h2 className="fs-6 fw-bold text-body mb-1">Gagal Memuat Data</h2>
                            <p className="fs-xs text-body-secondary mb-3" style={{ maxWidth: '420px' }}>
                                {loadError}
                            </p>
                            <button
                                type="button"
                                onClick={() => fetchReport(filters)}
                                className="btn btn-sm btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                Coba Lagi
                            </button>
                        </div>
                    ) : !loading && dateKeys.length === 0 ? (
                        <div className="d-flex flex-column align-items-center justify-content-center text-center p-4 p-md-5">
                            <div
                                className="rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-center text-body-secondary mb-3 shadow-sm"
                                style={{ width: '56px', height: '56px' }}
                            >
                                <i className="fa-solid fa-box-open fs-4" aria-hidden="true"></i>
                            </div>
                            <h2 className="fs-6 fw-bold text-body mb-1">Belum Ada Data</h2>
                            <p className="fs-xs text-body-secondary mb-3" style={{ maxWidth: '420px' }}>
                                Belum ada data pergerakan kontainer (receiving / delivery / relokasi) pada rentang waktu yang dipilih.
                            </p>
                            <div className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs text-indigo">
                                <i className="fa-regular fa-calendar-days" aria-hidden="true"></i>
                                <span>Ubah rentang waktu atau filter lain di atas untuk melihat data.</span>
                            </div>
                        </div>
                    ) : (
                        <div className="table-responsive p-3">
                            <table className="lolo-pivot-table text-nowrap">
                                <colgroup>
                                    <col style={{ width: '13%' }} />
                                    <col style={{ width: '15%' }} />
                                    <col style={{ width: '14%' }} />
                                    <col style={{ width: '14%' }} />
                                    <col style={{ width: '14%' }} />
                                    <col style={{ width: '15%' }} />
                                    <col style={{ width: '15%' }} />
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th className="ph-dim">Tanggal</th>
                                        <th className="ph-dim">Shift</th>
                                        <th className="ph-dim">In / Out</th>
                                        <th className="ph-dim">Size</th>
                                        <th className="ph-dim">Status</th>
                                        <th className="ph-val">BOX</th>
                                        <th className="ph-val">TEUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {loading ? (
                                        <TableLoadingRow colSpan={7} label="Memuat data laporan..." />
                                    ) : visibleDateKeys.map((dateKey) => {
                                        const dGroup = tree[dateKey] || {};
                                        const dateLabel = dGroup.short_label || shortDate(dateKey);
                                        const rows = [];

                                        const shifts = Object.values(dGroup.shifts || {}).sort(
                                            (a, b) =>
                                                (a.order || SHIFT_ORDER[a.name] || 9) -
                                                (b.order || SHIFT_ORDER[b.name] || 9)
                                        );

                                        shifts.forEach((sh) => {
                                            let shiftRendered = false;
                                            const moves = Object.values(sh.movements || {}).sort(
                                                (a, b) =>
                                                    (MOVE_ORDER[a.name] || 9) - (MOVE_ORDER[b.name] || 9)
                                            );

                                            moves.forEach((mv) => {
                                                let moveRendered = false;
                                                const sizes = Object.values(mv.sizes || {}).sort(
                                                    (a, b) => Number(a.name) - Number(b.name)
                                                );

                                                sizes.forEach((sz) => {
                                                    const stats = Object.values(sz.statuses || {}).sort(
                                                        (a, b) =>
                                                            String(a.name).localeCompare(String(b.name))
                                                    );

                                                    stats.forEach((st, idx) => {
                                                        const first = idx === 0;
                                                        const showShift = !shiftRendered;
                                                        const showMove = !moveRendered;
                                                        shiftRendered = true;
                                                        moveRendered = true;
                                                        rows.push({
                                                            key: `${dateKey}-${sh.name}-${mv.name}-${sz.name}-${st.name}`,
                                                            cells: (
                                                                <>
                                                                    <td className="c-white c-line-r">{showShift ? sh.name : ''}</td>
                                                                    <td className="c-white">{showMove ? mv.name : ''}</td>
                                                                    <td className="c-white">{first ? sz.name : ''}</td>
                                                                    <td className="c-soft">{st.name}</td>
                                                                    <td className="c-white">{formatNum(st.boxes)}</td>
                                                                    <td className="c-white">{formatNum(st.teus)}</td>
                                                                </>
                                                            ),
                                                        });
                                                    });

                                                    rows.push({
                                                        key: `${dateKey}-${sh.name}-${mv.name}-${sz.name}-total`,
                                                        cells: (
                                                            <>
                                                                <td className="c-white c-line-r"></td>
                                                                <td className="c-soft"></td>
                                                                <td className="c-sub">{sz.name} Total</td>
                                                                <td className="c-sub"></td>
                                                                <td className="c-sub">{formatNum(sz.subtotal?.boxes)}</td>
                                                                <td className="c-sub">{formatNum(sz.subtotal?.teus)}</td>
                                                            </>
                                                        ),
                                                    });
                                                });

                                                rows.push({
                                                    key: `${dateKey}-${sh.name}-${mv.name}-total`,
                                                    cells: (
                                                        <>
                                                            <td className="c-white c-line-r"></td>
                                                            <td className="c-sub">{mv.name} Total</td>
                                                            <td className="c-sub"></td>
                                                            <td className="c-sub"></td>
                                                            <td className="c-sub">{formatNum(mv.subtotal?.boxes)}</td>
                                                            <td className="c-sub">{formatNum(mv.subtotal?.teus)}</td>
                                                        </>
                                                    ),
                                                });
                                            });

                                            rows.push({
                                                key: `${dateKey}-${sh.name}-total`,
                                                cells: (
                                                    <>
                                                        <td className="c-sub c-left">{sh.name} Total</td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-green">{formatNum(sh.subtotal?.boxes)}</td>
                                                        <td className="c-sub">{formatNum(sh.subtotal?.teus)}</td>
                                                    </>
                                                ),
                                            });
                                        });

                                        return (
                                            <React.Fragment key={dateKey}>
                                                {rows.map((row, idx) => (
                                                    <tr key={row.key}>
                                                        {idx === 0 && (
                                                            <td className="c-date" rowSpan={rows.length}>
                                                                {dateLabel}
                                                            </td>
                                                        )}
                                                        {row.cells}
                                                    </tr>
                                                ))}
                                                {multiDate && (
                                                    <tr>
                                                        <td className="c-sub c-left fw-bold">{dateLabel} Total</td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-sub"></td>
                                                        <td className="c-sub fw-bold">{formatNum(dGroup.subtotal?.boxes)}</td>
                                                        <td className="c-sub fw-bold">{formatNum(dGroup.subtotal?.teus)}</td>
                                                    </tr>
                                                )}
                                            </React.Fragment>
                                        );
                                    })}
                                </tbody>
                                <tfoot>
                                    {isPaginationActive && totalPages > 1 && (
                                        <tr>
                                            <td className="c-sub c-left">Subtotal Halaman (Hal {safePage})</td>
                                            <td className="c-sub"></td>
                                            <td className="c-sub"></td>
                                            <td className="c-sub"></td>
                                            <td className="c-sub"></td>
                                            <td className="c-sub">{formatNum(pageSubtotal.boxes)}</td>
                                            <td className="c-sub">{formatNum(pageSubtotal.teus)}</td>
                                        </tr>
                                    )}
                                    <tr>
                                        <td className="c-left">Grand Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>{formatNum(grandTotal.boxes)}</td>
                                        <td>{formatNum(grandTotal.teus)}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    )}

                    {/* Pagination Footer (Aktif otomatis jika rentang >= 10 hari) */}
                    {isPaginationActive && dateKeys.length > 0 && !loadError && (
                        <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 fs-xs text-body-secondary report-no-print">
                            <div>
                                Rentang <strong className="text-body">{Math.max(selectedSpanDays, dateKeys.length)} hari</strong> • Menampilkan tanggal{' '}
                                <strong className="text-body">{startIdx + 1}</strong> -{' '}
                                <strong className="text-body">{Math.min(startIdx + visibleDateKeys.length, dateKeys.length)}</strong>{' '}
                                dari <strong className="text-body">{dateKeys.length}</strong> tanggal
                            </div>

                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <select
                                    value={daysPerPage}
                                    onChange={(e) => {
                                        setDaysPerPage(Number(e.target.value) || 5);
                                        setCurrentPage(1);
                                        tableCardRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                    }}
                                    aria-label="Jumlah tanggal per halaman"
                                    className="form-select form-select-sm py-1 px-2 fs-xs rounded-2 bg-body"
                                    style={{ width: 'auto' }}
                                >
                                    <option value={5}>5 tanggal / hal</option>
                                    <option value={7}>7 tanggal / hal</option>
                                    <option value={10}>10 tanggal / hal</option>
                                    <option value={15}>15 tanggal / hal</option>
                                </select>

                                <TablePagination
                                    currentPage={safePage}
                                    totalPages={totalPages}
                                    onPageChange={handlePageChange}
                                    disabled={loading}
                                />
                            </div>
                        </div>
                    )}
                </div>
            </div>

            <style>{`
                .lolo-pivot-table {
                    width: 100%;
                    min-width: 820px;
                    border-collapse: collapse;
                    table-layout: fixed;
                    font-size: 12.5px;
                    color: #111827;
                }
                .lolo-pivot-table th,
                .lolo-pivot-table td {
                    padding: 4px 10px;
                    line-height: 1.35rem;
                    text-align: center;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    border-bottom: 1px solid #ffffff;
                }
                .lolo-pivot-table thead th {
                    font-weight: 600;
                    padding-top: 6px;
                    padding-bottom: 6px;
                }
                .lolo-pivot-table .ph-dim {
                    background: #dce1ea;
                    font-style: italic;
                    color: #1f2937;
                    border-bottom: 1px solid #c3cad6;
                }
                .lolo-pivot-table .ph-val {
                    background: #64748b;
                    color: #ffffff;
                    border-left: 1px solid #ffffff;
                    border-bottom: 1px solid #475569;
                }
                .lolo-pivot-table .c-date {
                    background: #ffffff;
                    vertical-align: top;
                    font-weight: 600;
                    border-right: 1px solid #e3e7ee;
                }
                .lolo-pivot-table .c-white { background: #ffffff; }
                .lolo-pivot-table .c-soft { background: #f3f5f8; }
                .lolo-pivot-table .c-sub { background: #dce1ea; font-weight: 600; }
                .lolo-pivot-table .c-green { background: #16a34a; font-weight: 700; color: #ffffff; }
                .lolo-pivot-table .c-left { text-align: left; }
                .lolo-pivot-table .c-line-r { border-right: 1px solid #e3e7ee; }
                .lolo-pivot-table tfoot td {
                    background: #dce1ea;
                    font-weight: 700;
                    border-top: 1.5px solid #111827;
                    border-bottom: 3px double #111827;
                    padding-top: 6px;
                    padding-bottom: 6px;
                }

                @media screen {
                    html.dark .lolo-pivot-table,
                    [data-bs-theme="dark"] .lolo-pivot-table {
                        color: #e2e8f0;
                    }
                    html.dark .lolo-pivot-table th,
                    html.dark .lolo-pivot-table td,
                    [data-bs-theme="dark"] .lolo-pivot-table th,
                    [data-bs-theme="dark"] .lolo-pivot-table td {
                        border-bottom-color: #1e293b;
                    }
                    html.dark .lolo-pivot-table .ph-dim,
                    [data-bs-theme="dark"] .lolo-pivot-table .ph-dim {
                        background: #1e293b;
                        color: #e2e8f0;
                        border-bottom-color: #334155;
                    }
                    html.dark .lolo-pivot-table .ph-val,
                    [data-bs-theme="dark"] .lolo-pivot-table .ph-val {
                        background: #334155;
                        color: #f8fafc;
                        border-left-color: #1e293b;
                        border-bottom-color: #475569;
                    }
                    html.dark .lolo-pivot-table .c-date,
                    html.dark .lolo-pivot-table .c-white,
                    [data-bs-theme="dark"] .lolo-pivot-table .c-date,
                    [data-bs-theme="dark"] .lolo-pivot-table .c-white {
                        background: #0f172a;
                        border-right-color: #243247;
                    }
                    html.dark .lolo-pivot-table .c-soft,
                    [data-bs-theme="dark"] .lolo-pivot-table .c-soft {
                        background: #162033;
                    }
                    html.dark .lolo-pivot-table .c-sub,
                    [data-bs-theme="dark"] .lolo-pivot-table .c-sub {
                        background: #1e293b;
                        color: #f1f5f9;
                    }
                    html.dark .lolo-pivot-table .c-green,
                    [data-bs-theme="dark"] .lolo-pivot-table .c-green {
                        background: #059669;
                        color: #ffffff;
                    }
                    html.dark .lolo-pivot-table .c-line-r,
                    [data-bs-theme="dark"] .lolo-pivot-table .c-line-r {
                        border-right-color: #243247;
                    }
                    html.dark .lolo-pivot-table tfoot td,
                    [data-bs-theme="dark"] .lolo-pivot-table tfoot td {
                        background: #1e293b;
                        color: #f8fafc;
                        border-top-color: #475569;
                        border-bottom-color: #64748b;
                    }
                }

                @media print {
                    header, aside, nav, .report-no-print, button {
                        display: none !important;
                    }
                    body { background: #ffffff !important; }
                    #report-printable-area { border: none !important; box-shadow: none !important; }
                    .lolo-pivot-table { min-width: 0; font-size: 9.5pt; }
                    .lolo-pivot-table * {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
            `}</style>
        </ReportLayout>
    );
}
