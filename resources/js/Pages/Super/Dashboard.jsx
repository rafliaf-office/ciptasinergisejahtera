import React from 'react';
import { Link } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import ContainerKpiCards from '../../Components/ContainerKpiCards';
import ReactHtmlMount from '../../Components/ReactHtmlMount';

export default function Dashboard({
    title,
    htmlContent,
    kpi = {},
    masterContainers = [],
    receivingRecords = [],
    deliveryRecords = [],
    clientInvoices = [],
    customers = [],
    customersCount = null,
}) {
    if (htmlContent) {
        return (
            <SuperLayout title={title || 'Dashboard | Super Admin - Cipta Sinergi Sejahtera'}>
                <ReactHtmlMount html={htmlContent} />
            </SuperLayout>
        );
    }
    const activeStock = kpi.active_stock ?? masterContainers.length;
    const completedDeliveries = kpi.delivery_this_month ?? deliveryRecords.length;

    return (
        <SuperLayout title={title || 'Dashboard | Super Admin - Cipta Sinergi Sejahtera'}>
            <div className="bs-stack-4">

                {/* 1. Header Page Title & Quick Actions */}
                <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm">
                            <i className="fa-solid fa-gauge-high fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h1 className="fs-3 fw-bold text-body">Dashboard</h1>
                            <p className="fs-sm text-body-secondary mt-1">
                                Ringkasan tagihan, data kontainer yard, dan metrik operasional depo.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <Link
                            href="/super/container"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3"
                        >
                            <i className="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                            <span>Master Kontainer</span>
                        </Link>
                        <Link
                            href="/super/container/yard"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-warning surface-soft-amber border border-warning-subtle rounded-3"
                        >
                            <i className="fa-solid fa-cubes-stacked" aria-hidden="true"></i>
                            <span>Yard Map & FIFO</span>
                        </Link>
                        <Link
                            href="/super/customer"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-success surface-soft-emerald border border-success-subtle rounded-3"
                        >
                            <i className="fa-solid fa-users" aria-hidden="true"></i>
                            <span>Data Pelanggan ({customersCount ?? customers.length})</span>
                        </Link>
                    </div>
                </div>

                {/* 2. KPI Summary Stats Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-3">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Kontainer Aktif
                            </span>
                            <div className="w-10 h-10 surface-soft-indigo text-indigo rounded-3 d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-boxes-stacked fs-6" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p id="stat-active" className="fs-2 fw-bold text-body">
                            {activeStock}
                        </p>
                        <p className="fs-xs text-body-secondary mt-1">Unit siap di yard depo</p>
                    </div>

                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-3">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Sudah Diambil
                            </span>
                            <div className="w-10 h-10 surface-soft-emerald text-success rounded-3 d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-truck-ramp-box fs-6" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p id="stat-completed" className="fs-2 fw-bold text-success">
                            {completedDeliveries}
                        </p>
                        <p className="fs-xs text-body-secondary mt-1">Gate-out selesai terkirim</p>
                    </div>

                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-3">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Tunggakan Tagihan
                            </span>
                            <div className="w-10 h-10 surface-soft-rose text-danger rounded-3 d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-triangle-exclamation fs-6" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p id="stat-overdue" className="fs-2 fw-bold text-danger">
                            2
                        </p>
                        <p className="fs-xs text-body-secondary mt-1">Invoice berstatus overdue</p>
                    </div>

                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-3">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Total Pendapatan
                            </span>
                            <div className="w-10 h-10 surface-soft-amber text-warning rounded-3 d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-file-invoice-dollar fs-6" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p id="stat-revenue" className="fs-2 fw-bold text-body">
                            $75,700.00
                        </p>
                        <p className="fs-xs text-body-secondary mt-1">Periode aktif berjalan</p>
                    </div>
                </div>

                {/* 3. Direct Operational Navigation Cards */}
                <div>
                    <h2 className="fs-sm fw-bold text-body-secondary text-uppercase mb-3">
                        Navigasi Cepat Operasional Kontainer & Yard
                    </h2>
                    <ContainerKpiCards
                        kpi={kpi}
                        masterContainersCount={masterContainers.length}
                        receivingCount={receivingRecords.length}
                        deliveryCount={deliveryRecords.length}
                    />
                </div>

                {/* 4. Client Invoices Overview */}
                {clientInvoices.length > 0 && (
                    <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                            <div>
                                <h3 className="fs-6 fw-bold text-body">Tagihan & Mitra Pelayaran Terbaru</h3>
                                <p className="fs-xs text-body-secondary mt-1">
                                    Ringkasan status tagihan pelanggan utama depo.
                                </p>
                            </div>
                            <Link
                                href="/super/customer"
                                className="fs-xs fw-semibold text-indigo d-flex align-items-center gap-1"
                            >
                                <span>Lihat Semua Pelanggan</span>
                                <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                            </Link>
                        </div>
                        <div className="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-3 gap-3 p-3">
                            {clientInvoices.map((inv) => (
                                <div
                                    key={inv.id}
                                    className="rounded-3 border border-secondary-subtle p-3 bg-body-tertiary d-flex flex-column justify-content-between gap-3"
                                >
                                    <div className="d-flex align-items-start justify-content-between gap-2">
                                        <div>
                                            <h4 className="fw-bold fs-sm text-body">{inv.name}</h4>
                                            <span className="d-inline-block mt-1 fs-2xs font-monospace text-body-secondary">
                                                {inv.customer_code}
                                            </span>
                                        </div>
                                        <span
                                            className={`px-2 py-1 rounded-pill fs-2xs fw-semibold border ${
                                                inv.status === 'Overdue'
                                                    ? 'border surface-soft-rose text-danger border-danger-subtle'
                                                    : 'border surface-soft-emerald text-success border-success-subtle'
                                            }`}
                                        >
                                            {inv.status}
                                        </span>
                                    </div>
                                    <div className="pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                                        <span className="text-body-secondary">{inv.last_invoice}</span>
                                        <strong className="text-body fw-bold">{inv.amount}</strong>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </SuperLayout>
    );
}
