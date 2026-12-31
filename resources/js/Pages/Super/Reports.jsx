import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import ReportLayout from '../../Components/ReportLayout';

const TABS = [
    { key: 'all', label: 'Semua Ringkasan', icon: 'fa-solid fa-chart-line' },
    { key: 'containers', label: 'Kontainer & Yard', icon: 'fa-solid fa-boxes-stacked' },
    { key: 'gate', label: 'Logbook LOLO', icon: 'fa-solid fa-truck-moving' },
    { key: 'customers', label: 'Customer & Kapal', icon: 'fa-solid fa-ship' },
    { key: 'finance', label: 'Keuangan & Billing', icon: 'fa-solid fa-wallet' },
];

const BAR_COLORS = [
    'bg-primary',
    'bg-success',
    'bg-info',
    'bg-warning',
    'bg-danger',
    'bg-secondary',
];

function fmtNum(v) {
    return Number(v || 0).toLocaleString('id-ID');
}

function fmtRp(v) {
    return 'Rp ' + Math.round(Number(v || 0)).toLocaleString('id-ID');
}

function DistributionBars({ title, subtitle, icon, iconClass, items = [], emptyText = 'Belum ada data.' }) {
    const total = items.reduce((acc, it) => acc + Number(it.count || 0), 0);

    return (
        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm h-100 d-flex flex-column">
            <div className="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                <div>
                    <h2 className="fs-6 fw-bold text-body mb-0">{title}</h2>
                    {subtitle && <p className="fs-2xs text-body-secondary mb-0 mt-1">{subtitle}</p>}
                </div>
                <div
                    className={`rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 ${iconClass}`}
                    style={{ width: '36px', height: '36px' }}
                >
                    <i className={icon} aria-hidden="true"></i>
                </div>
            </div>
            <div className="p-3 flex-grow-1">
                {items.length === 0 || total === 0 ? (
                    <div className="text-center py-4 fs-xs text-body-secondary">{emptyText}</div>
                ) : (
                    <div className="d-flex flex-column gap-3">
                        {items.map((item, idx) => {
                            const cnt = Number(item.count || 0);
                            const pct = total > 0 ? Math.round((cnt / total) * 1000) / 10 : 0;
                            const color = BAR_COLORS[idx % BAR_COLORS.length];
                            return (
                                <div key={`${item.label}-${idx}`}>
                                    <div className="d-flex align-items-center justify-content-between gap-2 fs-xs mb-1">
                                        <span className="fw-semibold text-body text-truncate">{item.label}</span>
                                        <span className="text-body-secondary text-nowrap">
                                            <strong className="text-body">{fmtNum(cnt)}</strong> ({pct}%)
                                        </span>
                                    </div>
                                    <div className="progress rounded-pill" style={{ height: '8px' }}>
                                        <div
                                            className={`progress-bar ${color} rounded-pill`}
                                            role="progressbar"
                                            style={{ width: `${Math.max(pct > 0 ? 2 : 0, pct)}%` }}
                                            aria-valuenow={pct}
                                            aria-valuemin={0}
                                            aria-valuemax={100}
                                        ></div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>
        </div>
    );
}

export default function Reports({
    title = 'Pusat Laporan & Analitik Depo | Super Admin - Cipta Sinergi Sejahtera',
    filters = { period: 'all', customer: 'all', tab: 'all' },
    periodLabel = 'Semua Periode',
    currentMonthLabel = '',
    currentYear = new Date().getFullYear(),
    customersOptions = [],
    kpi = {},
    charts = {},
    yardBlocks = [],
    customerRankings = [],
    recentLolo = [],
    financeSummary = {},
    reportRole = 'super',
    reportUrls = {},
}) {
    const urls = {
        reports: '/super/reports',
        shift: '/super/transaction/lolo/report',
        yard: '/super/container/yard',
        loloIndex: '/super/transaction/lolo',
        loloDetailBase: '/super/transaction/lolo',
        customer: '/super/customer',
        financeDashboard: '/super/finance/dashboard',
        financeInvoices: '/super/finance/invoices',
        ...reportUrls,
    };
    const [activeTab, setActiveTab] = useState(filters.tab || 'all');

    const applyFilter = (patch) => {
        const next = {
            period: filters.period || 'all',
            customer: filters.customer || 'all',
            tab: activeTab || 'all',
            ...patch,
        };
        router.get(urls.reports, next, {
            preserveState: true,
            preserveScroll: true,
        });
    };

    const handleTabChange = (tabKey) => {
        setActiveTab(tabKey);
    };

    const handleExportCsv = () => {
        const rows = [
            ['Ringkasan Laporan Depo CSS', periodLabel],
            [],
            ['Metrik', 'Nilai'],
            ['Total Kontainer', kpi.total_containers || 0],
            ['Aktif di Yard', kpi.active_in_yard || 0],
            ['Outbound / Inactive', kpi.outbound_containers || 0],
            ['Okupansi Yard (%)', kpi.yard_occupancy_rate || 0],
            ['Total Receiving (Gate-In)', kpi.total_receiving || 0],
            ['Total Delivery (Gate-Out)', kpi.total_delivery || 0],
            ['Total Relokasi', kpi.total_relokasi || 0],
            ['Washing Kontainer', kpi.washing_count || 0],
            ['Damage Kontainer', kpi.damage_count || 0],
            ['Total Customer', kpi.total_customers || 0],
            ['Customer Aktif', kpi.active_customers || 0],
            ['Total Armada Kapal', kpi.total_vessels || 0],
            ['Total Tagihan (Rp)', financeSummary.grand_total || 0],
            ['Total Terbayar (Rp)', financeSummary.paid_amount || 0],
            [],
            ['Peringkat Customer', 'Kode', 'Total Kontainer', 'Aktif Yard', 'Receiving', 'Out', 'Kapal', 'Total Pergerakan'],
            ...customerRankings.map((c) => [
                `"${String(c.name || '').replace(/"/g, '""')}"`,
                c.code || '-',
                c.container_count || 0,
                c.active_count || 0,
                c.receiving_count || 0,
                c.out_count || 0,
                c.vessel_count || 0,
                c.total_movements || 0,
            ]),
        ];

        const csv = rows.map((r) => r.join(',')).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `laporan-depo-${filters.period || 'all'}.csv`;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    };

    const showContainers = activeTab === 'all' || activeTab === 'containers';
    const showGate = activeTab === 'all' || activeTab === 'gate';
    const showCustomers = activeTab === 'all' || activeTab === 'customers';
    const showFinance = activeTab === 'all' || activeTab === 'finance';

    const timeline = charts.gateTimeline || [];
    const maxTimelineVal = Math.max(
        1,
        ...timeline.map((d) => Math.max(Number(d.receiving || 0), Number(d.out || 0)))
    );

    const shifts = charts.shifts || [];
    const maxShiftVal = Math.max(
        1,
        ...shifts.map((s) => Math.max(Number(s.receiving || 0), Number(s.out || 0)))
    );

    return (
        <ReportLayout role={reportRole} title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* 1. Header Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-xl-row align-items-xl-center justify-content-xl-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0"
                            style={{ width: '44px', height: '44px' }}
                        >
                            <i className="fa-solid fa-chart-pie fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Super Admin • Analitik</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Pusat Laporan &amp; Analitik Depo</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Ringkasan real-time stok kontainer, pergerakan LOLO, okupansi yard, customer, kapal, dan billing ({periodLabel}).
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 report-no-print">
                        <select
                            value={filters.period || 'all'}
                            onChange={(e) => applyFilter({ period: e.target.value })}
                            aria-label="Filter periode"
                            className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                            style={{ width: 'auto', minWidth: '170px' }}
                        >
                            <option value="all">Semua Periode</option>
                            <option value="today">Hari Ini</option>
                            <option value="7days">7 Hari Terakhir</option>
                            <option value="this_month">Bulan Ini ({currentMonthLabel})</option>
                            <option value="this_year">Tahun Berjalan ({currentYear})</option>
                        </select>

                        <select
                            value={filters.customer || 'all'}
                            onChange={(e) => applyFilter({ customer: e.target.value })}
                            aria-label="Filter customer"
                            className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                            style={{ width: 'auto', minWidth: '170px', maxWidth: '240px' }}
                        >
                            <option value="all">Semua Customer</option>
                            {customersOptions.map((c) => (
                                <option key={c.id} value={String(c.id)}>
                                    {c.name}
                                </option>
                            ))}
                        </select>

                        <button
                            type="button"
                            onClick={() => router.visit(urls.shift)}
                            className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-table-list text-indigo" aria-hidden="true"></i>
                            <span>Laporan LOLO</span>
                        </button>

                        <button
                            type="button"
                            onClick={handleExportCsv}
                            className="btn btn-sm surface-soft-emerald text-success border border-success-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-file-excel" aria-hidden="true"></i>
                            <span>Export CSV</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => window.print()}
                            className="btn btn-sm btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-print" aria-hidden="true"></i>
                            <span>Print / PDF</span>
                        </button>
                    </div>
                </div>

                {/* 2. Executive KPI Cards */}
                <div className="row g-3">
                    <div className="col-12 col-sm-6 col-xl-4">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Stok Aktif Yard</span>
                                <span className="rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-boxes-stacked fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-body">{fmtNum(kpi.active_in_yard)}</span>
                                <span className="fs-xs text-body-secondary">/ {fmtNum(kpi.total_containers)} Total</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex justify-content-between fs-2xs text-body-secondary">
                                <span>Slot Terisi: <strong className="text-body">{fmtNum(kpi.occupied_slots)} / {fmtNum(kpi.total_capacity)}</strong></span>
                                <span className="text-indigo fw-semibold">Okupansi {kpi.yard_occupancy_rate || 0}%</span>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-4">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Receiving (Gate-In)</span>
                                <span className="rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-truck-ramp-box fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-success">{fmtNum(kpi.total_receiving)}</span>
                                <span className="fs-xs text-body-secondary">Transaksi</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex justify-content-between fs-2xs text-body-secondary">
                                <span>Washing: <strong className="text-body">{fmtNum(kpi.washing_count)}</strong></span>
                                <span>Damage: <strong className="text-danger">{fmtNum(kpi.damage_count)}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-4">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Delivery &amp; Relokasi (Out)</span>
                                <span className="rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-truck-arrow-right fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-warning">{fmtNum(kpi.total_out)}</span>
                                <span className="fs-xs text-body-secondary">Transaksi</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex justify-content-between fs-2xs text-body-secondary">
                                <span>Delivery: <strong className="text-body">{fmtNum(kpi.total_delivery)}</strong></span>
                                <span>Relokasi: <strong className="text-body">{fmtNum(kpi.total_relokasi)}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-4">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Partner &amp; Customer</span>
                                <span className="rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-building fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-primary">{fmtNum(kpi.active_customers)}</span>
                                <span className="fs-xs text-body-secondary">/ {fmtNum(kpi.total_customers)} Total</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                                Customer aktif terdaftar di sistem
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-4">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Armada Kapal</span>
                                <span className="rounded-3 bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-ship fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-info-emphasis">{fmtNum(kpi.active_vessels)}</span>
                                <span className="fs-xs text-body-secondary">/ {fmtNum(kpi.total_vessels)} Armada</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                                Kapal aktif beroperasi / sailing
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-4">
                        <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between">
                                <span className="fs-xs fw-semibold text-uppercase text-body-secondary">Total Billing Invoice</span>
                                <span className="rounded-3 bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center" style={{ width: '34px', height: '34px' }}>
                                    <i className="fa-solid fa-coins fs-xs" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-2">
                                <span className="fs-3 fw-bold text-body">{fmtRp(financeSummary.grand_total)}</span>
                            </div>
                            <div className="mt-2 pt-2 border-top border-secondary-subtle d-flex justify-content-between fs-2xs text-body-secondary">
                                <span>{fmtNum(financeSummary.total_invoices)} Invoice</span>
                                <span className="text-success fw-semibold">Terbayar: {fmtRp(financeSummary.paid_amount)}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* 3. Tab Switcher */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2 report-no-print">
                    {TABS.map((t) => {
                        const isActive = activeTab === t.key;
                        return (
                            <button
                                key={t.key}
                                type="button"
                                onClick={() => handleTabChange(t.key)}
                                className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isActive
                                        ? 'btn-primary shadow-sm'
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className={t.icon} aria-hidden="true"></i>
                                <span>{t.label}</span>
                            </button>
                        );
                    })}
                </div>

                {/* 4. Kontainer & Yard Section */}
                {showContainers && (
                    <div className="row g-3">
                        <div className="col-12 col-lg-4">
                            <DistributionBars
                                title="Distribusi Ukuran"
                                subtitle="Komposisi size kontainer di master data"
                                icon="fa-solid fa-ruler-combined"
                                iconClass="surface-soft-indigo text-indigo"
                                items={charts.sizes || []}
                            />
                        </div>
                        <div className="col-12 col-lg-4">
                            <DistributionBars
                                title="Distribusi Grade"
                                subtitle="Komposisi kelayakan fisik kontainer"
                                icon="fa-solid fa-award"
                                iconClass="surface-soft-emerald text-success"
                                items={charts.grades || []}
                            />
                        </div>
                        <div className="col-12 col-lg-4">
                            <DistributionBars
                                title="Distribusi Kepemilikan"
                                subtitle="Komposisi kategori kepemilikan kontainer"
                                icon="fa-solid fa-tags"
                                iconClass="surface-soft-cyan text-primary"
                                items={charts.categories || []}
                            />
                        </div>

                        <div className="col-12">
                            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                                <div className="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <div>
                                        <h2 className="fs-6 fw-bold text-body mb-0">Okupansi Blok Yard</h2>
                                        <p className="fs-2xs text-body-secondary mb-0 mt-1">
                                            Jumlah slot terisi dibandingkan kapasitas setiap blok aktif.
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => router.visit(urls.yard)}
                                        className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-1 fs-xs fw-semibold report-no-print"
                                    >
                                        Buka Container Yard
                                    </button>
                                </div>
                                <div className="p-3">
                                    {yardBlocks.length === 0 ? (
                                        <div className="text-center py-4 fs-xs text-body-secondary">Belum ada data blok yard.</div>
                                    ) : (
                                        <div className="row g-3">
                                            {yardBlocks.map((b) => (
                                                <div key={b.id} className="col-12 col-sm-6 col-lg-4 col-xl-3">
                                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                                        <div className="d-flex align-items-center justify-content-between mb-1">
                                                            <span className="fw-bold text-body fs-xs">{b.name}</span>
                                                            <span className="badge rounded-pill bg-primary-subtle text-primary fs-2xs">
                                                                {b.rate}%
                                                            </span>
                                                        </div>
                                                        <div className="fs-2xs text-body-secondary mb-2">
                                                            {fmtNum(b.occupied)} / {fmtNum(b.capacity)} slot
                                                        </div>
                                                        <div className="progress rounded-pill" style={{ height: '7px' }}>
                                                            <div
                                                                className={`progress-bar rounded-pill ${
                                                                    b.rate >= 90 ? 'bg-danger' : b.rate >= 70 ? 'bg-warning' : 'bg-success'
                                                                }`}
                                                                style={{ width: `${Math.max(b.rate > 0 ? 3 : 0, b.rate)}%` }}
                                                            ></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* 5. Logbook LOLO Section */}
                {showGate && (
                    <div className="row g-3">
                        <div className="col-12 col-lg-8">
                            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm h-100 d-flex flex-column">
                                <div className="px-3 py-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <div>
                                        <h2 className="fs-6 fw-bold text-body mb-0">Tren Harian LOLO (14 Tanggal Terakhir)</h2>
                                        <p className="fs-2xs text-body-secondary mb-0 mt-1">
                                            Perbandingan Receiving (In) vs Delivery &amp; Relokasi (Out).
                                        </p>
                                    </div>
                                    <div className="d-flex align-items-center gap-3 fs-2xs fw-semibold">
                                        <span className="d-inline-flex align-items-center gap-1 text-success">
                                            <span className="rounded-1 bg-success d-inline-block" style={{ width: '10px', height: '10px' }}></span>
                                            Receiving
                                        </span>
                                        <span className="d-inline-flex align-items-center gap-1 text-warning">
                                            <span className="rounded-1 bg-warning d-inline-block" style={{ width: '10px', height: '10px' }}></span>
                                            Out
                                        </span>
                                    </div>
                                </div>
                                <div className="p-3 flex-grow-1">
                                    {timeline.length === 0 ? (
                                        <div className="text-center py-4 fs-xs text-body-secondary">Belum ada data transaksi LOLO pada periode ini.</div>
                                    ) : (
                                        <div className="d-flex align-items-end justify-content-between gap-2 overflow-x-auto pb-2" style={{ minHeight: '210px' }}>
                                            {timeline.map((d) => {
                                                const rH = Math.round((Number(d.receiving || 0) / maxTimelineVal) * 140);
                                                const oH = Math.round((Number(d.out || 0) / maxTimelineVal) * 140);
                                                return (
                                                    <div key={d.date} className="d-flex flex-column align-items-center flex-shrink-0" style={{ minWidth: '46px' }}>
                                                        <div className="d-flex align-items-end gap-1" style={{ height: '150px' }}>
                                                            <div
                                                                className="bg-success rounded-top"
                                                                style={{ width: '14px', height: `${Math.max(d.receiving > 0 ? 4 : 0, rH)}px` }}
                                                                title={`Receiving: ${d.receiving}`}
                                                            ></div>
                                                            <div
                                                                className="bg-warning rounded-top"
                                                                style={{ width: '14px', height: `${Math.max(d.out > 0 ? 4 : 0, oH)}px` }}
                                                                title={`Out: ${d.out}`}
                                                            ></div>
                                                        </div>
                                                        <span className="fs-2xs text-body-secondary mt-2 text-nowrap">{d.label}</span>
                                                        <span className="fs-2xs fw-semibold text-body">{d.receiving}/{d.out}</span>
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>

                        <div className="col-12 col-lg-4">
                            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm h-100 d-flex flex-column">
                                <div className="px-3 py-3 border-bottom border-secondary-subtle">
                                    <h2 className="fs-6 fw-bold text-body mb-0">Aktivitas per Shift</h2>
                                    <p className="fs-2xs text-body-secondary mb-0 mt-1">
                                        Beban operasional Gate per shift kerja.
                                    </p>
                                </div>
                                <div className="p-3 d-flex flex-column gap-3 flex-grow-1 justify-content-center">
                                    {shifts.map((sh) => {
                                        const rPct = Math.round((Number(sh.receiving || 0) / maxShiftVal) * 100);
                                        const oPct = Math.round((Number(sh.out || 0) / maxShiftVal) * 100);
                                        return (
                                            <div key={sh.label} className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                                <div className="fw-bold fs-xs text-body mb-2">{sh.label}</div>
                                                <div className="mb-1">
                                                    <div className="d-flex justify-content-between fs-2xs text-body-secondary mb-1">
                                                        <span>Receiving</span>
                                                        <strong className="text-success">{fmtNum(sh.receiving)}</strong>
                                                    </div>
                                                    <div className="progress rounded-pill" style={{ height: '6px' }}>
                                                        <div className="progress-bar bg-success rounded-pill" style={{ width: `${Math.max(sh.receiving > 0 ? 3 : 0, rPct)}%` }}></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div className="d-flex justify-content-between fs-2xs text-body-secondary mb-1">
                                                        <span>Out (Del/Rel)</span>
                                                        <strong className="text-warning">{fmtNum(sh.out)}</strong>
                                                    </div>
                                                    <div className="progress rounded-pill" style={{ height: '6px' }}>
                                                        <div className="progress-bar bg-warning rounded-pill" style={{ width: `${Math.max(sh.out > 0 ? 3 : 0, oPct)}%` }}></div>
                                                    </div>
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </div>

                        <div className="col-12">
                            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                                <div className="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <h2 className="fs-6 fw-bold text-body mb-0">25 Transaksi LOLO Terbaru</h2>
                                    <button
                                        type="button"
                                        onClick={() => router.visit(urls.loloIndex)}
                                        className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-1 fs-xs fw-semibold report-no-print"
                                    >
                                        Lihat Semua LOLO
                                    </button>
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                        <thead className="bg-body-tertiary text-body-secondary">
                                            <tr>
                                                <th className="ps-3 py-2">ID</th>
                                                <th className="px-3 py-2">No. Kontainer</th>
                                                <th className="px-3 py-2">Customer</th>
                                                <th className="px-3 py-2">Movement</th>
                                                <th className="px-3 py-2">Tanggal &amp; Shift</th>
                                                <th className="px-3 py-2">Nopol</th>
                                                <th className="pe-3 py-2 text-center report-no-print" style={{ width: '80px' }}>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {recentLolo.length === 0 ? (
                                                <tr>
                                                    <td colSpan={7} className="text-center py-4 text-body-secondary">
                                                        Belum ada transaksi LOLO pada periode ini.
                                                    </td>
                                                </tr>
                                            ) : (
                                                recentLolo.map((row) => {
                                                    const mov = String(row.movement_type || '').toLowerCase();
                                                    const badgeCls = mov.includes('relokasi')
                                                        ? 'bg-info-subtle text-info-emphasis border border-info-subtle'
                                                        : mov.includes('del')
                                                          ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
                                                          : 'bg-success-subtle text-success border border-success-subtle';
                                                    return (
                                                        <tr key={row.lolo_id}>
                                                            <td className="ps-3 font-monospace text-body-secondary">#{row.lolo_id}</td>
                                                            <td className="px-3 font-monospace fw-bold text-body">{row.container_number}</td>
                                                            <td className="px-3 text-body">{row.customer_name}</td>
                                                            <td className="px-3">
                                                                <span className={`badge rounded-pill fw-semibold ${badgeCls}`}>
                                                                    {row.movement_type}
                                                                </span>
                                                            </td>
                                                            <td className="px-3 text-body-secondary text-nowrap">
                                                                {row.tanggal} • {row.shift}
                                                            </td>
                                                            <td className="px-3 font-monospace text-body-secondary">{row.nomor_polisi}</td>
                                                            <td className="pe-3 text-center report-no-print">
                                                                <button
                                                                    type="button"
                                                                    onClick={() => router.visit(`${urls.loloDetailBase}/${row.lolo_id}`)}
                                                                    className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                    title="Detail LOLO"
                                                                    aria-label={`Detail LOLO #${row.lolo_id}`}
                                                                >
                                                                    <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    );
                                                })
                                            )}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* 6. Customer & Kapal Section */}
                {showCustomers && (
                    <div className="row g-3">
                        <div className="col-12 col-lg-8">
                            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden h-100">
                                <div className="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <h2 className="fs-6 fw-bold text-body mb-0">Peringkat Volume Customer (Top 25)</h2>
                                    {urls.customer && (
                                        <button
                                            type="button"
                                            onClick={() => router.visit(urls.customer)}
                                            className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-1 fs-xs fw-semibold report-no-print"
                                        >
                                            Kelola Customer
                                        </button>
                                    )}
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                        <thead className="bg-body-tertiary text-body-secondary">
                                            <tr>
                                                <th className="ps-3 py-2" style={{ width: '50px' }}>No</th>
                                                <th className="px-3 py-2">Customer</th>
                                                <th className="px-3 py-2 text-end">Total Kontainer</th>
                                                <th className="px-3 py-2 text-end">Aktif Yard</th>
                                                <th className="px-3 py-2 text-end">Receiving</th>
                                                <th className="px-3 py-2 text-end">Out</th>
                                                <th className="pe-3 py-2 text-end">Kapal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {customerRankings.length === 0 ? (
                                                <tr>
                                                    <td colSpan={7} className="text-center py-4 text-body-secondary">
                                                        Belum ada data customer.
                                                    </td>
                                                </tr>
                                            ) : (
                                                customerRankings.map((c, idx) => (
                                                    <tr key={c.id}>
                                                        <td className="ps-3 font-monospace text-body-secondary">{idx + 1}</td>
                                                        <td className="px-3">
                                                            <div className="fw-bold text-body">{c.name}</div>
                                                            <div className="fs-2xs text-body-secondary font-monospace">{c.code}</div>
                                                        </td>
                                                        <td className="px-3 text-end font-monospace fw-bold text-body">{fmtNum(c.container_count)}</td>
                                                        <td className="px-3 text-end font-monospace text-primary">{fmtNum(c.active_count)}</td>
                                                        <td className="px-3 text-end font-monospace text-success">{fmtNum(c.receiving_count)}</td>
                                                        <td className="px-3 text-end font-monospace text-warning">{fmtNum(c.out_count)}</td>
                                                        <td className="pe-3 text-end font-monospace text-info-emphasis">{fmtNum(c.vessel_count)}</td>
                                                    </tr>
                                                ))
                                            )}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div className="col-12 col-lg-4">
                            <DistributionBars
                                title="Status Armada Kapal"
                                subtitle="Distribusi status operasional kapal"
                                icon="fa-solid fa-ship"
                                iconClass="bg-info-subtle text-info-emphasis"
                                items={charts.vesselStatus || []}
                                emptyText="Belum ada data armada kapal."
                            />
                        </div>
                    </div>
                )}

                {/* 7. Keuangan & Billing Section */}
                {showFinance && (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <h2 className="fs-6 fw-bold text-body mb-0">Ringkasan Keuangan &amp; Billing</h2>
                                <p className="fs-2xs text-body-secondary mb-0 mt-1">
                                    Agregasi invoice aktual dari modul keuangan ({periodLabel}).
                                </p>
                            </div>
                            {(urls.financeDashboard || urls.financeInvoices) && (
                                <div className="d-flex gap-2 report-no-print">
                                    {urls.financeDashboard && (
                                        <button
                                            type="button"
                                            onClick={() => router.visit(urls.financeDashboard)}
                                            className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-1 fs-xs fw-semibold"
                                        >
                                            Dashboard Keuangan
                                        </button>
                                    )}
                                    {urls.financeInvoices && (
                                        <button
                                            type="button"
                                            onClick={() => router.visit(urls.financeInvoices)}
                                            className="btn btn-sm btn-primary rounded-3 px-3 py-1 fs-xs fw-semibold"
                                        >
                                            Daftar Invoice
                                        </button>
                                    )}
                                </div>
                            )}
                        </div>

                        <div className="p-3">
                            <div className="row g-3 mb-3">
                                <div className="col-12 col-sm-6 col-lg-3">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                        <span className="d-block fs-2xs text-body-secondary fw-semibold mb-1">Total Tagihan</span>
                                        <span className="fs-5 fw-bold text-body">{fmtRp(financeSummary.grand_total)}</span>
                                    </div>
                                </div>
                                <div className="col-12 col-sm-6 col-lg-3">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                        <span className="d-block fs-2xs text-body-secondary fw-semibold mb-1">Sudah Terbayar</span>
                                        <span className="fs-5 fw-bold text-success">{fmtRp(financeSummary.paid_amount)}</span>
                                    </div>
                                </div>
                                <div className="col-12 col-sm-6 col-lg-3">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                        <span className="d-block fs-2xs text-body-secondary fw-semibold mb-1">Belum Lunas</span>
                                        <span className="fs-5 fw-bold text-warning">{fmtRp(financeSummary.unpaid_amount)}</span>
                                    </div>
                                </div>
                                <div className="col-12 col-sm-6 col-lg-3">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                        <span className="d-block fs-2xs text-body-secondary fw-semibold mb-1">Jatuh Tempo</span>
                                        <span className="fs-5 fw-bold text-danger">{fmtRp(financeSummary.overdue_amount)}</span>
                                    </div>
                                </div>
                            </div>

                            {financeSummary.has_invoices ? (
                                <div className="row g-3">
                                    <div className="col-12 col-lg-6">
                                        <div className="table-responsive rounded-3 border border-secondary-subtle">
                                            <table className="table table-sm mb-0 fs-xs text-nowrap">
                                                <thead className="bg-body-tertiary">
                                                    <tr>
                                                        <th className="px-3 py-2">Status Invoice</th>
                                                        <th className="px-3 py-2 text-end">Jumlah</th>
                                                        <th className="px-3 py-2 text-end">Nominal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {(financeSummary.status_breakdown || []).map((s) => (
                                                        <tr key={s.label}>
                                                            <td className="px-3 py-2 fw-semibold text-body">{s.label}</td>
                                                            <td className="px-3 py-2 text-end font-monospace">{fmtNum(s.count)}</td>
                                                            <td className="px-3 py-2 text-end font-monospace">{fmtRp(s.amount)}</td>
                                                        </tr>
                                                    ))}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div className="col-12 col-lg-6">
                                        <div className="table-responsive rounded-3 border border-secondary-subtle">
                                            <table className="table table-sm mb-0 fs-xs text-nowrap">
                                                <thead className="bg-body-tertiary">
                                                    <tr>
                                                        <th className="px-3 py-2">Tipe Invoice</th>
                                                        <th className="px-3 py-2 text-end">Jumlah</th>
                                                        <th className="px-3 py-2 text-end">Nominal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {(financeSummary.type_breakdown || []).map((t) => (
                                                        <tr key={t.label}>
                                                            <td className="px-3 py-2 fw-semibold text-body">{t.label}</td>
                                                            <td className="px-3 py-2 text-end font-monospace">{fmtNum(t.count)}</td>
                                                            <td className="px-3 py-2 text-end font-monospace">{fmtRp(t.amount)}</td>
                                                        </tr>
                                                    ))}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            ) : (
                                <div className="text-center py-3 fs-xs text-body-secondary">
                                    Belum ada data invoice pada periode yang dipilih.
                                </div>
                            )}
                        </div>
                    </div>
                )}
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
