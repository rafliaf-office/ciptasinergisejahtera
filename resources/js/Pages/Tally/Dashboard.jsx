import React, { useMemo, useState } from 'react';
import { usePage } from '@inertiajs/react';
import TallyLayout from '../../Layouts/TallyLayout';

function movementBadgeClass(mov = '') {
    const m = String(mov).toLowerCase();
    if (m.includes('relokasi')) {
        return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
    }
    if (m.includes('delivery') || m.includes('dlv') || m.includes('out')) {
        return 'bg-success-subtle text-success-emphasis border border-success-subtle';
    }
    if (m.includes('receiving') || m.includes('rcv') || m.includes('in')) {
        return 'bg-info-subtle text-info-emphasis border border-info-subtle';
    }
    return 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle';
}

export default function Dashboard({
    title = 'Dashboard Tally | PT. Cipta Sinergi Sejahtera',
    todayLabel = '',
    loloStats = { total: 0, my_total: 0, receiving: 0, delivery: 0, relokasi: 0, out: 0 },
    todayMyTasks = [],
    todayActivities = [],
    yardStats = { total_blocks: 0, total_capacity: 0, total_occupied: 0, available_capacity: 0, occupancy_pct: 0 },
    blocks = [],
}) {
    const { auth } = usePage().props;
    const userName = auth?.user?.name || 'Petugas Tally';

    const [activeTab, setActiveTab] = useState('my_tasks'); // 'my_tasks' | 'all'
    const [searchQuery, setSearchQuery] = useState('');
    const [movementFilter, setMovementFilter] = useState('all');

    const formatNum = (val) => new Intl.NumberFormat('id-ID').format(Number(val || 0));

    const filteredActivities = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return todayActivities.filter((item) => {
            if (movementFilter !== 'all') {
                const mov = String(item.movement_type || '').toLowerCase();
                if (!mov.includes(movementFilter)) return false;
            }
            if (q) {
                const hay = [
                    item.container_number,
                    item.customer,
                    item.vessel,
                    item.nomor_polisi,
                    item.movement_type,
                    item.tally_name,
                ]
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [todayActivities, searchQuery, movementFilter]);

    return (
        <TallyLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* Greeting Header */}
                <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 px-1">
                    <div>
                        <h1 className="fs-4 fw-bold text-body mb-0">
                            Hi, {userName}. Tetap fokus dalam menjalani pekerjaan
                        </h1>
                        <p className="fs-xs text-body-secondary mb-0 mt-1">
                            Ringkasan tugas tally, aktivitas lapangan LOLO, dan okupansi blok yard hari ini.
                        </p>
                    </div>
                    {todayLabel && (
                        <span className="badge rounded-pill bg-body border border-secondary-subtle text-body-secondary px-3 py-2 fs-xs fw-semibold align-self-start align-self-sm-center shadow-sm">
                            <i className="fa-regular fa-calendar me-2 text-success" aria-hidden="true"></i>
                            {todayLabel} WIB
                        </span>
                    )}
                </div>

                {/* 4 KPI Cards */}
                <div className="row g-3">
                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-success-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-success">Tugas Tally Saya</span>
                                <div className="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                                </div>
                            </div>
                            <p className="fs-3 fw-bold text-success mb-1">{formatNum(loloStats.my_total)}</p>
                            <p className="fs-2xs text-body-secondary mb-0">Aktivitas atas nama Anda hari ini</p>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-info-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div className="d-flex align-items-center justify-content-between mb-2">
                                    <span className="fs-xs fw-bold text-uppercase text-primary">LOLO Hari Ini</span>
                                    <div className="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                        <i className="fa-solid fa-truck-ramp-box" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <p className="fs-3 fw-bold text-primary mb-2">{formatNum(loloStats.total)}</p>
                            </div>
                            <div className="d-flex flex-wrap gap-1 fs-2xs">
                                <span className="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle">
                                    RCV: {formatNum(loloStats.receiving)}
                                </span>
                                <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                    OUT: {formatNum(loloStats.out)} (DLV {formatNum(loloStats.delivery)} • REL {formatNum(loloStats.relokasi)})
                                </span>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-primary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div className="d-flex align-items-center justify-content-between mb-2">
                                    <span className="fs-xs fw-bold text-uppercase text-indigo">Okupansi Yard</span>
                                    <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                        <i className="fa-solid fa-cubes-stacked" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <p className="fs-3 fw-bold text-body mb-2">{yardStats.occupancy_pct}%</p>
                            </div>
                            <div className="fs-2xs text-body-secondary">
                                <strong className="text-body">{formatNum(yardStats.total_occupied)}</strong> / {formatNum(yardStats.total_capacity)} box terisi
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="bg-body rounded-4 p-3 border border-warning-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <span className="fs-xs fw-bold text-uppercase text-warning">Blok Yard Aktif</span>
                                <div className="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                                    <i className="fa-solid fa-border-all" aria-hidden="true"></i>
                                </div>
                            </div>
                            <p className="fs-3 fw-bold text-warning mb-1">{formatNum(yardStats.total_blocks)}</p>
                            <p className="fs-2xs text-body-secondary mb-0">
                                Sisa {formatNum(yardStats.available_capacity)} slot kapasitas
                            </p>
                        </div>
                    </div>
                </div>

                {/* Activity Tables with Tab Switcher */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                        <div className="d-flex flex-wrap align-items-center gap-2">
                            <button
                                type="button"
                                onClick={() => setActiveTab('my_tasks')}
                                className={`btn btn-sm px-3 py-2 rounded-3 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                    activeTab === 'my_tasks'
                                        ? 'btn-success text-white shadow-sm'
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className="fa-solid fa-user-check" aria-hidden="true"></i>
                                <span>Tugas Tally Saya</span>
                                <span className={`badge rounded-pill fs-2xs ${activeTab === 'my_tasks' ? 'bg-light text-dark' : 'bg-body text-body-secondary'}`}>
                                    {todayMyTasks.length}
                                </span>
                            </button>

                            <button
                                type="button"
                                onClick={() => setActiveTab('all')}
                                className={`btn btn-sm px-3 py-2 rounded-3 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                    activeTab === 'all'
                                        ? 'btn-primary text-white shadow-sm'
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className="fa-solid fa-list-check" aria-hidden="true"></i>
                                <span>Semua Aktivitas Lapangan</span>
                                <span className={`badge rounded-pill fs-2xs ${activeTab === 'all' ? 'bg-light text-dark' : 'bg-body text-body-secondary'}`}>
                                    {todayActivities.length}
                                </span>
                            </button>
                        </div>

                        {activeTab === 'all' && (
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <div className="input-group input-group-sm" style={{ width: '220px' }}>
                                    <span className="input-group-text bg-body">
                                        <i className="fa-solid fa-magnifying-glass text-body-secondary" aria-hidden="true"></i>
                                    </span>
                                    <input
                                        type="text"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        placeholder="Cari kontainer, nopol..."
                                        className="form-control bg-body"
                                    />
                                </div>
                                <select
                                    value={movementFilter}
                                    onChange={(e) => setMovementFilter(e.target.value)}
                                    className="form-select form-select-sm bg-body"
                                    style={{ width: '140px' }}
                                >
                                    <option value="all">Semua Tipe</option>
                                    <option value="receiving">Receiving</option>
                                    <option value="delivery">Delivery</option>
                                    <option value="relokasi">Relokasi</option>
                                </select>
                            </div>
                        )}
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary text-uppercase fs-2xs">
                                <tr>
                                    <th className="py-2 ps-3">No. Kontainer</th>
                                    <th className="py-2">Movement</th>
                                    <th className="py-2">Size</th>
                                    <th className="py-2">Customer</th>
                                    <th className="py-2">Vessel</th>
                                    <th className="py-2">Nopol</th>
                                    <th className="py-2">Shift / Jam</th>
                                    <th className="py-2 pe-3">Tally</th>
                                </tr>
                            </thead>
                            <tbody>
                                {(activeTab === 'my_tasks' ? todayMyTasks : filteredActivities).length === 0 ? (
                                    <tr>
                                        <td colSpan={8} className="text-center py-4 text-body-secondary">
                                            {activeTab === 'my_tasks'
                                                ? 'Belum ada tugas tally atas nama Anda hari ini.'
                                                : 'Tidak ada aktivitas lapangan yang sesuai hari ini.'}
                                        </td>
                                    </tr>
                                ) : (
                                    (activeTab === 'my_tasks' ? todayMyTasks : filteredActivities).map((r) => (
                                        <tr key={r.lolo_id}>
                                            <td className="ps-3 fw-bold font-monospace text-body">{r.container_number}</td>
                                            <td>
                                                <span className={`badge rounded-pill fs-2xs ${movementBadgeClass(r.movement_type)}`}>
                                                    {r.movement_type}
                                                </span>
                                            </td>
                                            <td className="font-monospace">{r.size}</td>
                                            <td>{r.customer}</td>
                                            <td>{r.vessel}</td>
                                            <td className="font-monospace">{r.nomor_polisi}</td>
                                            <td className="text-nowrap font-monospace text-body-secondary">
                                                {r.shift !== '-' ? `Shift ${r.shift}` : '-'} {r.jam_in_out !== '-' ? `• ${r.jam_in_out}` : ''}
                                            </td>
                                            <td className="pe-3 text-body-secondary">{r.tally_name}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Yard Block Occupancy Overview */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3">
                    <div className="d-flex align-items-center justify-content-between mb-3">
                        <h2 className="fs-sm fw-bold text-body mb-0">
                            <i className="fa-solid fa-warehouse text-warning me-2" aria-hidden="true"></i>
                            Ringkasan Kapasitas Blok Yard
                        </h2>
                        <span className="fs-2xs text-body-secondary fw-semibold">
                            {blocks.length} Blok Aktif
                        </span>
                    </div>

                    {blocks.length === 0 ? (
                        <p className="text-center text-body-secondary fs-xs py-3 mb-0">
                            Belum ada data blok yard tersedia.
                        </p>
                    ) : (
                        <div className="row g-2">
                            {blocks.map((b) => {
                                const isFull = b.category_type === 'FULL';
                                return (
                                    <div key={b.block_code} className="col-6 col-md-4 col-lg-3 col-xl-2">
                                        <div className="p-2 p-sm-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                            <div className="d-flex align-items-center justify-content-between mb-1">
                                                <span className="fw-bold fs-xs text-body">{b.name}</span>
                                                <span className={`badge fs-2xs ${isFull ? 'surface-soft-cyan text-primary' : 'surface-soft-amber text-warning'}`}>
                                                    {b.category_type}
                                                </span>
                                            </div>
                                            <div className="fs-2xs text-body-secondary mb-2">{b.yard_name}</div>
                                            <div className="w-100 bg-body-secondary rounded-pill h-1.5 overflow-hidden mb-1">
                                                <div
                                                    className={`h-1.5 rounded-pill ${isFull ? 'bg-primary' : 'btn-amber'}`}
                                                    style={{ width: `${b.occupancy_pct}%` }}
                                                ></div>
                                            </div>
                                            <div className="d-flex justify-content-between fs-2xs font-monospace">
                                                <span className="fw-bold text-body">{b.occupied}/{b.max_capacity}</span>
                                                <span className="text-body-secondary">{b.occupancy_pct}%</span>
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>
            </div>
        </TallyLayout>
    );
}
