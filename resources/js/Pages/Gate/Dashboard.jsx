import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';
import MaritimeTelemetryPanel from '../../Components/MaritimeTelemetryPanel';

export default function Dashboard({
    title = 'Dashboard Gate | PT. Cipta Sinergi Sejahtera',
    kpi = {},
    loloStats = { total: 0, receiving: 0, delivery: 0, relokasi: 0, out: 0 },
    todayLabel = '',
    todayReceiving = [],
    todayDelivery = [],
    todayRelokasi = [],
    blocks = [],
    maritimeTelemetry = null,
}) {
    const { auth } = usePage().props;
    const userName = auth?.user?.name || 'Petugas Gate';
    const totalContainers = kpi.total_containers ?? kpi.total_stock ?? kpi.active_stock ?? kpi.total ?? 0;
    const formatNum = (val) => new Intl.NumberFormat('id-ID').format(Number(val || 0));

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* Greeting Header */}
                <div className="px-1">
                    <h1 className="fs-4 fw-bold text-body mb-0">
                        Hi, {userName}. Tetap fokus dalam menjalani pekerjaan
                    </h1>
                </div>

                {/* Maritime Telemetry Map ("ICON Vessel") */}
                {maritimeTelemetry && (
                    <MaritimeTelemetryPanel
                        initialData={maritimeTelemetry}
                        endpointBase="/gate/maritime-telemetry"
                    />
                )}

                {/* KPI Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <Link href="/gate/master-data/container" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-body-secondary">Master Container</span>
                                <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-boxes-stacked"></i>
                                </div>
                            </div>
                            <p className="fs-3 fw-bold text-body mb-0">{formatNum(totalContainers)}</p>
                        </div>
                        <p className="fs-xs text-indigo mt-2 mb-0">Lihat data →</p>
                    </Link>

                    <Link href="/gate/lolo" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-primary">
                                    LOLO Hari Ini {todayLabel ? `(${todayLabel})` : ''}
                                </span>
                                <div className="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-truck-ramp-box"></i>
                                </div>
                            </div>
                            <p className="fs-3 fw-bold text-primary mb-2">{formatNum(loloStats.total)}</p>
                            <div className="d-flex flex-wrap align-items-center gap-2 fs-xs text-body-secondary">
                                <span className="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle fw-semibold">
                                    Receiving: {formatNum(loloStats.receiving)}
                                </span>
                                <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-semibold">
                                    Out: {formatNum(loloStats.out)} (Delivery: {formatNum(loloStats.delivery)} • Relokasi: {formatNum(loloStats.relokasi)})
                                </span>
                            </div>
                        </div>
                        <p className="fs-xs text-body-secondary mt-2 mb-0">Kelola data LOLO →</p>
                    </Link>

                    <Link href="/gate/container/yard" className="text-decoration-none bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-warning">Blok Yard</span>
                                <div className="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-border-all"></i>
                                </div>
                            </div>
                            <p className="fs-3 fw-bold text-warning mb-0">{formatNum(blocks.length)}</p>
                        </div>
                        <p className="fs-xs text-body-secondary mt-2 mb-0">Lihat posisi blok →</p>
                    </Link>
                </div>

                {/* Aktivitas LOLO Hari Ini: Receiving, Delivery, Relokasi */}
                <div className="row g-3">
                    <div className="col-12 col-xl-6">
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden h-100">
                            <div className="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div className="d-flex align-items-center gap-2">
                                    <h6 className="fw-bold text-body mb-0 fs-sm">
                                        <i className="fa-solid fa-truck-ramp-box text-primary me-2"></i>
                                        Receiving Hari Ini (Gate-In)
                                    </h6>
                                    {todayLabel && (
                                        <span className="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle fs-2xs">
                                            {todayLabel}
                                        </span>
                                    )}
                                </div>
                                <Link href="/gate/lolo/receiving" className="fs-xs fw-semibold text-indigo text-decoration-none">
                                    Lihat Semua
                                </Link>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary">
                                        <tr>
                                            <th className="py-2 ps-3">No. Kontainer</th>
                                            <th className="py-2">Customer</th>
                                            <th className="py-2">Size</th>
                                            <th className="py-2 pe-3 text-end">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {todayReceiving.length === 0 ? (
                                            <tr>
                                                <td colSpan={4} className="text-center py-4 text-body-secondary">
                                                    Belum ada data Receiving hari ini.
                                                </td>
                                            </tr>
                                        ) : (
                                            todayReceiving.map((r, idx) => (
                                                <tr key={r.lolo_id || idx}>
                                                    <td className="ps-3">
                                                        <Link href={`/gate/lolo/${r.lolo_id}`} className="fw-bold font-monospace text-indigo text-decoration-none">
                                                            {r.container_number || '-'}
                                                        </Link>
                                                    </td>
                                                    <td>{r.customer || '-'}</td>
                                                    <td>{r.size || '-'}</td>
                                                    <td className="pe-3 text-end text-body-secondary font-monospace">{r.tanggal || '-'}</td>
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
                            <div className="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div className="d-flex align-items-center gap-2">
                                    <h6 className="fw-bold text-body mb-0 fs-sm">
                                        <i className="fa-solid fa-truck-fast text-success me-2"></i>
                                        Delivery Hari Ini (Gate-Out)
                                    </h6>
                                    {todayLabel && (
                                        <span className="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle fs-2xs">
                                            {todayLabel}
                                        </span>
                                    )}
                                </div>
                                <Link href="/gate/lolo/delivery" className="fs-xs fw-semibold text-indigo text-decoration-none">
                                    Lihat Semua
                                </Link>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary">
                                        <tr>
                                            <th className="py-2 ps-3">No. Kontainer</th>
                                            <th className="py-2">Customer</th>
                                            <th className="py-2">Size</th>
                                            <th className="py-2 pe-3 text-end">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {todayDelivery.length === 0 ? (
                                            <tr>
                                                <td colSpan={4} className="text-center py-4 text-body-secondary">
                                                    Belum ada data Delivery hari ini.
                                                </td>
                                            </tr>
                                        ) : (
                                            todayDelivery.map((d, idx) => (
                                                <tr key={d.lolo_id || idx}>
                                                    <td className="ps-3">
                                                        <Link href={`/gate/lolo/${d.lolo_id}`} className="fw-bold font-monospace text-success text-decoration-none">
                                                            {d.container_number || '-'}
                                                        </Link>
                                                    </td>
                                                    <td>{d.customer || '-'}</td>
                                                    <td>{d.size || '-'}</td>
                                                    <td className="pe-3 text-end text-body-secondary font-monospace">{d.tanggal || '-'}</td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div className="col-12">
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div className="d-flex align-items-center gap-2">
                                    <h6 className="fw-bold text-body mb-0 fs-sm">
                                        <i className="fa-solid fa-arrows-turn-right text-warning me-2"></i>
                                        Relokasi Hari Ini (Out)
                                    </h6>
                                    {todayLabel && (
                                        <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle fs-2xs">
                                            {todayLabel}
                                        </span>
                                    )}
                                </div>
                                <Link href="/gate/lolo/relokasi" className="fs-xs fw-semibold text-indigo text-decoration-none">
                                    Lihat Semua
                                </Link>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary">
                                        <tr>
                                            <th className="py-2 ps-3">No. Kontainer</th>
                                            <th className="py-2">Customer</th>
                                            <th className="py-2">Size</th>
                                            <th className="py-2 pe-3 text-end">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {todayRelokasi.length === 0 ? (
                                            <tr>
                                                <td colSpan={4} className="text-center py-4 text-body-secondary">
                                                    Belum ada data Relokasi hari ini.
                                                </td>
                                            </tr>
                                        ) : (
                                            todayRelokasi.map((rl, idx) => (
                                                <tr key={rl.lolo_id || idx}>
                                                    <td className="ps-3">
                                                        <Link href={`/gate/lolo/${rl.lolo_id}`} className="fw-bold font-monospace text-warning text-decoration-none">
                                                            {rl.container_number || '-'}
                                                        </Link>
                                                    </td>
                                                    <td>{rl.customer || '-'}</td>
                                                    <td>{rl.size || '-'}</td>
                                                    <td className="pe-3 text-end text-body-secondary font-monospace">{rl.tanggal || '-'}</td>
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
