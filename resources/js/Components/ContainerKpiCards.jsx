import React from 'react';
import { Link } from '@inertiajs/react';

export default function ContainerKpiCards({
    kpi = {},
    masterContainersCount = 0,
    receivingCount = 0,
    deliveryCount = 0,
    recTitle = 'Receiving',
    delTitle = 'Delivery',
}) {
    const activeStock = kpi.active_stock ?? masterContainersCount;
    const count20 = kpi.count_20 ?? 0;
    const count21 = kpi.count_21 ?? 0;
    const count40 = kpi.count_40 ?? 0;

    const receivingToday = kpi.receiving_today ?? receivingCount;
    const recShift1 = kpi.rec_shift_1 ?? 0;
    const recShift2 = kpi.rec_shift_2 ?? 0;
    const recShift3 = kpi.rec_shift_3 ?? 0;

    const deliveryToday = kpi.delivery_today ?? deliveryCount;
    const delFull = kpi.del_full ?? 0;
    const delEmpty = kpi.del_empty ?? 0;

    const yardOccupancy = kpi.yard_occupancy ?? 0;
    const activeTeus = kpi.active_teus ?? 0;
    const yardCapacityTeus = kpi.yard_capacity_teus ?? 1500;

    const handleStockClick = () => {
        try {
            sessionStorage.setItem('container_filter_status', 'Aktif');
        } catch (e) {}
    };

    return (
        <div className="row g-3">
            {/* Card 1: Stok Aktif Depo */}
            <div className="col-12 col-sm-6 col-lg-3">
                <Link
                    href="/super/container/stock"
                    onClick={handleStockClick}
                    className="card h-100 border rounded-3 shadow-sm text-decoration-none cursor-pointer"
                >
                    <div className="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between">
                                <span
                                    className="fs-xs fw-bold text-uppercase text-body-secondary"
                                    style={{ letterSpacing: '0.05em' }}
                                >
                                    Stok Aktif
                                </span>
                                <span className="badge rounded-pill badge-soft-indigo d-inline-flex align-items-center gap-1 px-2 py-1 fs-xs fw-semibold">
                                    <i className="fa-solid fa-boxes-stacked fs-sm" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-3 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-primary" style={{ letterSpacing: '-0.025em' }}>
                                    {activeStock}
                                </span>
                                <span className="fs-sm fw-medium text-body-secondary">Unit di Yard</span>
                            </div>
                            <div className="mt-3 pt-3 border-top d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                                <span>
                                    20ft: <strong className="text-body">{count20}</strong>
                                </span>
                                <span>•</span>
                                <span>
                                    21ft: <strong className="text-body">{count21}</strong>
                                </span>
                                <span>•</span>
                                <span>
                                    40ft: <strong className="text-body">{count40}</strong>
                                </span>
                            </div>
                        </div>
                        <div className="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                            <span>Stok Aktif Yard</span>
                            <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                        </div>
                    </div>
                </Link>
            </div>

            {/* Card 2: Receiving */}
            <div className="col-12 col-sm-6 col-lg-3">
                <Link
                    href="/super/container/receiving"
                    className="card h-100 border rounded-3 shadow-sm text-decoration-none cursor-pointer"
                >
                    <div className="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between">
                                <span
                                    className="fs-xs fw-bold text-uppercase text-body-secondary"
                                    style={{ letterSpacing: '0.05em' }}
                                >
                                    {recTitle}
                                </span>
                                <span className="badge rounded-pill badge-soft-cyan d-inline-flex align-items-center gap-1 px-2 py-1 fs-xs fw-semibold">
                                    <i className="fa-solid fa-truck-ramp-box fs-sm" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-3 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-info" style={{ letterSpacing: '-0.025em' }}>
                                    {receivingToday}
                                </span>
                                <span className="fs-sm fw-medium text-body-secondary">Kontainer In</span>
                            </div>
                            <div className="mt-3 pt-3 border-top d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                                <span>
                                    Shift 1: <strong className="text-body">{recShift1}</strong>
                                </span>
                                <span>
                                    Shift 2: <strong className="text-body">{recShift2}</strong>
                                </span>
                                <span>
                                    Shift 3: <strong className="text-body">{recShift3}</strong>
                                </span>
                            </div>
                        </div>
                        <div className="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                            <span>Halaman Riwayat In</span>
                            <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                        </div>
                    </div>
                </Link>
            </div>

            {/* Card 3: Delivery */}
            <div className="col-12 col-sm-6 col-lg-3">
                <Link
                    href="/super/container/delivery"
                    className="card h-100 border rounded-3 shadow-sm text-decoration-none cursor-pointer"
                >
                    <div className="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between">
                                <span
                                    className="fs-xs fw-bold text-uppercase text-body-secondary"
                                    style={{ letterSpacing: '0.05em' }}
                                >
                                    {delTitle}
                                </span>
                                <span className="badge rounded-pill badge-soft-emerald d-inline-flex align-items-center gap-1 px-2 py-1 fs-xs fw-semibold">
                                    <i className="fa-solid fa-truck-arrow-right fs-sm" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-3 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-success" style={{ letterSpacing: '-0.025em' }}>
                                    {deliveryToday}
                                </span>
                                <span className="fs-sm fw-medium text-body-secondary">Kontainer Out</span>
                            </div>
                            <div className="mt-3 pt-3 border-top d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                                <span>
                                    Full: <strong className="text-body">{delFull}</strong>
                                </span>
                                <span>•</span>
                                <span>
                                    Empty: <strong className="text-body">{delEmpty}</strong>
                                </span>
                            </div>
                        </div>
                        <div className="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                            <span>Halaman Riwayat Out</span>
                            <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                        </div>
                    </div>
                </Link>
            </div>

            {/* Card 4: Yard Occupancy */}
            <div className="col-12 col-sm-6 col-lg-3">
                <Link
                    href="/super/container/yard"
                    className="card h-100 border rounded-3 shadow-sm text-decoration-none cursor-pointer"
                >
                    <div className="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between">
                                <span
                                    className="fs-xs fw-bold text-uppercase text-body-secondary"
                                    style={{ letterSpacing: '0.05em' }}
                                >
                                    Yard Occupancy
                                </span>
                                <span className="badge rounded-pill badge-soft-amber d-inline-flex align-items-center gap-1 px-2 py-1 fs-xs fw-semibold">
                                    <i className="fa-solid fa-border-all fs-sm" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div className="mt-3 d-flex align-items-baseline gap-2">
                                <span className="fs-2 fw-bold text-warning" style={{ letterSpacing: '-0.025em' }}>
                                    {yardOccupancy}%
                                </span>
                                <span className="fs-xs text-body-secondary">Terisi</span>
                            </div>
                            <div className="mt-3 pt-3 border-top">
                                <div className="d-flex align-items-center justify-content-between fs-2xs text-body-secondary mb-2">
                                    <span>{activeTeus} TEUs</span>
                                    <span>Kapasitas {yardCapacityTeus}</span>
                                </div>
                                <div
                                    className="progress rounded-pill"
                                    style={{ height: '0.5rem' }}
                                    role="progressbar"
                                    aria-valuenow={Math.min(100, yardOccupancy)}
                                    aria-valuemin={0}
                                    aria-valuemax={100}
                                >
                                    <div
                                        className="progress-bar rounded-pill"
                                        style={{
                                            width: `${Math.min(100, yardOccupancy)}%`,
                                            background: 'linear-gradient(to right, #f59e0b, #4f46e5)',
                                        }}
                                    ></div>
                                </div>
                            </div>
                        </div>
                        <div className="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                            <span>Monitoring Blok & Okupansi</span>
                            <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                        </div>
                    </div>
                </Link>
            </div>
        </div>
    );
}
