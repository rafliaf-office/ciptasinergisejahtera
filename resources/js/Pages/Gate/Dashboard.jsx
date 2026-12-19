import React from 'react';
import { Link, router } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';

export default function Dashboard({
    title = 'Dashboard Gate | PT. Cipta Sinergi Sejahtera',
    kpi = {},
    recentReceiving = [],
    recentDelivery = [],
    blocks = [],
}) {
    const totalContainers = kpi.total_containers ?? kpi.total_stock ?? kpi.active_stock ?? kpi.total ?? 0;
    const receivingCount = kpi.receiving_today ?? kpi.total_receiving ?? recentReceiving.length;
    const deliveryCount = kpi.delivery_today ?? kpi.total_delivery ?? recentDelivery.length;

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* Header Banner */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-torii-gate fs-4"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Operasional Gate • Depo Kontainer
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Dashboard Level Gate</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Kelola Gate-In (Receiving), Gate-Out (Delivery), pantau Master Container (Hanya Lihat), dan cek kapasitas Blok Yard.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => router.visit('/gate/container/receiving/create')}
                            className="btn btn-indigo text-white rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-truck-ramp-box fs-xs"></i>
                            <span>Input Receiving</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit('/gate/container/delivery/create')}
                            className="btn surface-soft-emerald text-success border border-success-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-truck-fast fs-xs"></i>
                            <span>Input Delivery</span>
                        </button>
                    </div>
                </div>

                {/* KPI Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <Link href="/gate/master-data/container" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">Master Container</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-boxes-stacked"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-body mb-0">{totalContainers}</p>
                        <p className="fs-xs text-indigo mt-1 mb-0">Lihat data (Read-Only) →</p>
                    </Link>

                    <Link href="/gate/container/receiving" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-primary">Receiving (Gate-In)</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-truck-ramp-box"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-primary mb-0">{receivingCount}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Kelola container masuk →</p>
                    </Link>

                    <Link href="/gate/container/delivery" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-success">Delivery (Gate-Out)</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-truck-fast"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-success mb-0">{deliveryCount}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Kelola container keluar →</p>
                    </Link>

                    <Link href="/gate/container/yard" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-warning">Blok Yard</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-border-all"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-warning mb-0">{blocks.length}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Lihat posisi blok →</p>
                    </Link>
                </div>

                {/* Recent Receiving & Delivery */}
                <div className="row g-3">
                    <div className="col-12 col-xl-6">
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden h-100">
                            <div className="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                                <h6 className="fw-bold text-body mb-0 fs-sm">
                                    <i className="fa-solid fa-truck-ramp-box text-primary me-2"></i>
                                    Receiving Terbaru (Gate-In)
                                </h6>
                                <Link href="/gate/container/receiving" className="fs-xs fw-semibold text-indigo text-decoration-none">
                                    Lihat Semua
                                </Link>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs">
                                    <thead className="bg-body-tertiary">
                                        <tr>
                                            <th className="py-2 ps-3">No. Kontainer</th>
                                            <th className="py-2">Customer</th>
                                            <th className="py-2">Size</th>
                                            <th className="py-2 pe-3 text-end">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {recentReceiving.length === 0 ? (
                                            <tr>
                                                <td colSpan={4} className="text-center py-4 text-body-secondary">
                                                    Belum ada data Receiving.
                                                </td>
                                            </tr>
                                        ) : (
                                            recentReceiving.map((r, idx) => (
                                                <tr key={r.id || idx}>
                                                    <td className="ps-3 fw-bold font-monospace text-indigo">{r.container_number || '-'}</td>
                                                    <td>{r.customer || '-'}</td>
                                                    <td>{r.size || '-'}</td>
                                                    <td className="pe-3 text-end text-body-secondary">{r.tanggal || r.date || '-'}</td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-xl-6">
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden h-100">
                            <div className="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                                <h6 className="fw-bold text-body mb-0 fs-sm">
                                    <i className="fa-solid fa-truck-fast text-success me-2"></i>
                                    Delivery Terbaru (Gate-Out)
                                </h6>
                                <Link href="/gate/container/delivery" className="fs-xs fw-semibold text-indigo text-decoration-none">
                                    Lihat Semua
                                </Link>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs">
                                    <thead className="bg-body-tertiary">
                                        <tr>
                                            <th className="py-2 ps-3">No. Kontainer</th>
                                            <th className="py-2">Customer</th>
                                            <th className="py-2">Size</th>
                                            <th className="py-2 pe-3 text-end">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {recentDelivery.length === 0 ? (
                                            <tr>
                                                <td colSpan={4} className="text-center py-4 text-body-secondary">
                                                    Belum ada data Delivery.
                                                </td>
                                            </tr>
                                        ) : (
                                            recentDelivery.map((d, idx) => (
                                                <tr key={d.id || idx}>
                                                    <td className="ps-3 fw-bold font-monospace text-success">{d.container_number || '-'}</td>
                                                    <td>{d.customer || '-'}</td>
                                                    <td>{d.size || '-'}</td>
                                                    <td className="pe-3 text-end text-body-secondary">{d.tanggal || d.date || '-'}</td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </GateLayout>
    );
}
