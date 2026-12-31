import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import MaritimeTelemetryPanel from '../../Components/MaritimeTelemetryPanel';

export default function Dashboard({
    title = 'Dashboard | Super Admin - Cipta Sinergi Sejahtera',
    todayLabel = '',
    totalContainers = 0,
    loloStats = { total: 0, receiving: 0, delivery: 0, relokasi: 0, out: 0 },
    blocksCount = 0,
    maritimeTelemetry = null,
}) {
    const { auth } = usePage().props;
    const userName = auth?.user?.name || 'Super Admin';
    const formatNum = (val) => new Intl.NumberFormat('id-ID').format(Number(val || 0));

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* 1. Greeting Header */}
                <div className="px-1">
                    <h1 className="fs-4 fw-bold text-body mb-0">
                        Hi, {userName}. Tetap fokus dalam menjalani pekerjaan
                    </h1>
                </div>

                {/* 2. Maritime Telemetry Map ("ICON Vessel") */}
                {maritimeTelemetry && (
                    <MaritimeTelemetryPanel initialData={maritimeTelemetry} />
                )}

                {/* 3. 3 KPI Summary Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    {/* Card 1: Total Kontainer */}
                    <Link
                        href="/super/master-data/container"
                        className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between"
                    >
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-body-secondary">
                                    Total Kontainer
                                </span>
                                <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                                </div>
                            </div>
                            <p id="stat-total-containers" className="fs-3 fw-bold text-body mb-0">
                                {formatNum(totalContainers)}
                            </p>
                        </div>
                        <p className="fs-xs text-indigo mt-2 mb-0">Lihat data kontainer →</p>
                    </Link>

                    {/* Card 2: Total LOLO */}
                    <Link
                        href="/super/transaction/lolo"
                        className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between"
                    >
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-primary">
                                    LOLO Hari Ini {todayLabel ? `(${todayLabel})` : ''}
                                </span>
                                <div className="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-truck-ramp-box" aria-hidden="true"></i>
                                </div>
                            </div>
                            <p id="stat-total-lolo" className="fs-3 fw-bold text-primary mb-2">
                                {formatNum(loloStats.total)}
                            </p>
                            <div className="d-flex flex-wrap align-items-center gap-2 fs-xs text-body-secondary">
                                <span className="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle fw-semibold">
                                    In Receiving: {formatNum(loloStats.receiving)}
                                </span>
                                <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-semibold">
                                    Out: {formatNum(loloStats.out)} (Delivery: {formatNum(loloStats.delivery)} • Relokasi: {formatNum(loloStats.relokasi)})
                                </span>
                            </div>
                        </div>
                        <p className="fs-xs text-body-secondary mt-2 mb-0">Kelola data LOLO →</p>
                    </Link>

                    {/* Card 3: Blok */}
                    <Link
                        href="/super/container/yard"
                        className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between"
                    >
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-warning">
                                    Blok
                                </span>
                                <div className="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-border-all" aria-hidden="true"></i>
                                </div>
                            </div>
                            <p id="stat-blocks" className="fs-3 fw-bold text-warning mb-0">
                                {formatNum(blocksCount)}
                            </p>
                        </div>
                        <p className="fs-xs text-body-secondary mt-2 mb-0">Lihat blok yard →</p>
                    </Link>
                </div>
            </div>
        </SuperLayout>
    );
}
