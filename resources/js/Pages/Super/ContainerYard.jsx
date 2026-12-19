import React, { useState, useMemo } from 'react';
import { Link } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import ReactHtmlMount from '../../Components/ReactHtmlMount';

function normalizeBlockKey(val = '') {
    return String(val)
        .replace(/^blok\s+/i, '')
        .trim()
        .toUpperCase();
}

export default function ContainerYard({
    title,
    htmlContent,
    masterContainers = [],
    blockData = [],
    allBlocks = {},
    yards = [],
    fifoQueue = {},
    allPlots = [],
    fifoLogs = [],
}) {
    if (htmlContent) {
        return (
            <SuperLayout
                title={
                    title || 'Yard Occupancy, FIFO & Plotting Kapal | Super Admin - Cipta Sinergi Sejahtera'
                }
            >
                <ReactHtmlMount html={htmlContent} />
            </SuperLayout>
        );
    }
    const [activeTab, setActiveTab] = useState('matrix'); // 'matrix' | 'plots' | 'fifo' | 'logs'
    const [currentDepoFilter, setCurrentDepoFilter] = useState('all'); // 'all' | 'DEPO_A' | 'DEPO_B'

    const blocksList = useMemo(() => {
        if (Array.isArray(blockData) && blockData.length > 0) return blockData;
        return Object.values(allBlocks || {});
    }, [blockData, allBlocks]);

    const activeContainers = useMemo(() => {
        return masterContainers.filter(
            (c) =>
                c &&
                (c.cy || 'active') !== 'inactive' &&
                !['Out', 'Depot Out'].includes(c.status || '')
        );
    }, [masterContainers]);

    const depoABlocks = useMemo(
        () =>
            blocksList.filter(
                (b) => b.yard_code === 'DEPO_A' || (!b.yard_code && (b.key || '') <= 'E')
            ),
        [blocksList]
    );

    const depoBBlocks = useMemo(
        () =>
            blocksList.filter(
                (b) => b.yard_code === 'DEPO_B' || (!b.yard_code && (b.key || '') > 'E')
            ),
        [blocksList]
    );

    const depoAYard = useMemo(
        () => yards.find((y) => y.yard_code === 'DEPO_A') || null,
        [yards]
    );
    const depoBYard = useMemo(
        () => yards.find((y) => y.yard_code === 'DEPO_B') || null,
        [yards]
    );

    const depoACapacity = useMemo(
        () => depoABlocks.reduce((sum, b) => sum + (Number(b.max_capacity) || 0), 0),
        [depoABlocks]
    );
    const depoBCapacity = useMemo(
        () => depoBBlocks.reduce((sum, b) => sum + (Number(b.max_capacity) || 0), 0),
        [depoBBlocks]
    );

    const statusCounts = useMemo(() => {
        const available = activeContainers.filter((c) =>
            ['Available', 'available', 'Siap Pakai'].includes(c.status || '')
        ).length;
        const loaded = activeContainers.filter((c) =>
            ['Full / Loaded', 'stuffing', 'Full', 'full', 'Muatan'].includes(c.status || '')
        ).length;
        const empty = activeContainers.filter((c) =>
            ['Empty', 'stripping', 'empty', 'Kosong'].includes(c.status || '')
        ).length;
        const repair = activeContainers.filter((c) =>
            ['Under Repair', 'repair', 'Rusak', 'Perbaikan'].includes(c.status || '')
        ).length;
        return { available, loaded, empty, repair };
    }, [activeContainers]);

    const visibleBlocks = useMemo(() => {
        if (currentDepoFilter === 'DEPO_A') return depoABlocks;
        if (currentDepoFilter === 'DEPO_B') return depoBBlocks;
        return blocksList;
    }, [blocksList, depoABlocks, depoBBlocks, currentDepoFilter]);

    const fifoPriority = fifoQueue?.priority_group || null;

    return (
        <SuperLayout
            title={
                title || 'Yard Occupancy, FIFO & Plotting Kapal | Super Admin - Cipta Sinergi Sejahtera'
            }
        >
            <div className="bs-stack-4 pb-3">

                {/* 1. Header Page Title & Breadcrumb */}
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div>
                        <div className="d-flex align-items-center gap-2 fs-xs fw-medium text-body-secondary mb-2">
                            <Link href="/super/dashboard" className="">
                                Dashboard
                            </Link>
                            <i className="fa-solid fa-chevron-right fs-2xs text-body-secondary" aria-hidden="true"></i>
                            <Link href="/super/container" className="">
                                Kontainer
                            </Link>
                            <i className="fa-solid fa-chevron-right fs-2xs text-body-secondary" aria-hidden="true"></i>
                            <span className="text-body fw-semibold">
                                Container Yard & Plotting Bongkaran
                            </span>
                        </div>
                        <div className="d-flex align-items-center gap-3">
                            <div className="w-10 h-10 rounded-3 surface-soft-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning shadow-sm flex-shrink-0">
                                <i className="fa-solid fa-cubes-stacked fs-5" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h1 className="fs-3 fw-bold text-body">
                                    Container Yard, FIFO & Plotting Bongkaran Kapal
                                </h1>
                                <p className="fs-sm text-body-secondary mt-1">
                                    Pengaturan kapasitas blok Depo A & Depo B (Tier 4), CRUD alokasi plot kapal sandar,
                                    dan setelan aturan FIFO per blok.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <a
                            href="/block"
                            target="_blank"
                            rel="noreferrer"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold btn-amber text-white rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                            <span>Lihat Denah 2D Publik</span>
                        </a>
                    </div>
                </div>

                {/* Main Navigation Tab Switcher */}
                <div className="bg-body p-2 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between gap-3 overflow-x-auto">
                    <div className="d-flex align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => setActiveTab('matrix')}
                            className={`px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer ${
                                activeTab === 'matrix'
                                    ? 'btn-amber text-white shadow-sm fw-bold'
                                    : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-cubes-stacked fs-xs" aria-hidden="true"></i>
                            <span>Denah Yard & Matrix Tier 4</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setActiveTab('plots')}
                            className={`px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer ${
                                activeTab === 'plots'
                                    ? 'btn-indigo text-white shadow-sm fw-bold'
                                    : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-ship fs-xs" aria-hidden="true"></i>
                            <span>Record Plot Kapal Tiap Blok</span>
                            <span
                                className={`px-2 py-1 rounded-pill fs-2xs fw-bold ${
                                    activeTab === 'plots'
                                        ? 'bg-body text-white'
                                        : 'surface-soft-indigo text-indigo'
                                }`}
                            >
                                {allPlots.length}
                            </span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setActiveTab('logs')}
                            className={`px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer ${
                                activeTab === 'logs'
                                    ? 'bg-dark text-white shadow-sm fw-bold'
                                    : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-clock-rotate-left fs-xs" aria-hidden="true"></i>
                            <span>Riwayat Audit & Log FIFO</span>
                            <span
                                className={`px-2 py-1 rounded-pill fs-2xs fw-bold ${
                                    activeTab === 'logs' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary'
                                }`}
                            >
                                {fifoLogs.length}
                            </span>
                        </button>
                    </div>
                </div>

                {/* TAB 1: MATRIX & BLOCK CARDS */}
                {activeTab === 'matrix' && (
                    <div className="bs-stack-4">
                        {fifoPriority && (
                            <div className="p-3 rounded-4 border border-warning-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                                <div className="d-flex align-items-center gap-3">
                                    <div className="w-10 h-10 rounded-3 btn-amber text-body d-flex align-items-center justify-content-center fw-bold fs-5 shadow-sm flex-shrink-0">
                                        <i className="fa-solid fa-star" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <div className="d-flex flex-wrap align-items-center gap-2">
                                            <span className="fs-xs fw-bold text-uppercase btn-amber text-body px-2 py-1 rounded-pill">
                                                SOP FIFO Yard Depo
                                            </span>
                                            <span className="fs-sm fw-bold text-body">
                                                Blok Prioritas Pengambilan Empty:{' '}
                                                <span className="text-warning text-decoration-underline decoration-amber-400 fw-bold">
                                                    {fifoPriority.block_name} ({fifoPriority.vessel_name})
                                                </span>
                                            </span>
                                        </div>
                                        <p className="fs-xs text-body-secondary mt-1">
                                            Sistem FIFO mewajibkan kontainer empty dari tumpukan bongkaran kapal lama
                                            dihabiskan terlebih dahulu.
                                        </p>
                                    </div>
                                </div>
                                <a
                                    href={`/super/container/yard/block/${fifoPriority.block_code}`}
                                    className="px-3 py-2 rounded-3 btn-amber text-white fs-xs fw-bold shadow-sm d-flex align-items-center gap-2 flex-shrink-0"
                                >
                                    <i className="fa-solid fa-arrow-right-to-bracket" aria-hidden="true"></i>
                                    <span>Buka {fifoPriority.block_name}</span>
                                </a>
                            </div>
                        )}

                        {/* Depo A & Depo B Banner Cards */}
                        <div className="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                            <div className="rounded-4 p-3 border border-warning-subtle shadow-sm">
                                <div className="d-flex align-items-start justify-content-between gap-3">
                                    <div>
                                        <div className="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-amber text-warning fw-bold fs-xs mb-2">
                                            <span className="w-2 h-2 rounded-pill btn-amber"></span>
                                            <span>{String(depoAYard?.name || 'DEPO A').toUpperCase()}</span>
                                        </div>
                                        <h3 className="fs-4 fw-bold text-body">
                                            Blok {depoABlocks.map((b) => b.key).join(', ') || '-'}
                                        </h3>
                                        <p className="fs-xs text-body-secondary mt-1">
                                            {depoAYard?.description ||
                                                'Khusus penumpukan Empty Container (Kosong) dengan stacking 4 Tingkat (Tier 1 s/d Tier 4).'}
                                        </p>
                                    </div>
                                    <div className="text-end flex-shrink-0">
                                        <span className="fs-3 fw-bold text-warning font-monospace">
                                            {depoACapacity}
                                        </span>
                                        <span className="fs-xs text-body-secondary d-block fw-medium">
                                            Box Kapasitas (Tier 4)
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div className="rounded-4 p-3 border border-info-subtle shadow-sm">
                                <div className="d-flex align-items-start justify-content-between gap-3">
                                    <div>
                                        <div className="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-cyan text-primary fw-bold fs-xs mb-2">
                                            <span className="w-2 h-2 rounded-pill bg-primary text-white"></span>
                                            <span>{String(depoBYard?.name || 'DEPO B').toUpperCase()}</span>
                                        </div>
                                        <h3 className="fs-4 fw-bold text-body">
                                            Blok {depoBBlocks.map((b) => b.key).join(', ') || '-'}
                                        </h3>
                                        <p className="fs-xs text-body-secondary mt-1">
                                            {depoBYard?.description ||
                                                'Area Depo B melayani Full Container dan Empty Container dengan alokasi khusus plot bongkaran kapal.'}
                                        </p>
                                    </div>
                                    <div className="text-end flex-shrink-0">
                                        <span className="fs-3 fw-bold text-primary font-monospace">
                                            {depoBCapacity}
                                        </span>
                                        <span className="fs-xs text-body-secondary d-block fw-medium">
                                            Box Kapasitas (Tier 4)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Status Filter Quick Badges */}
                        <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                            <div className="bg-body p-3 rounded-3 border border-success-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between">
                                    <span className="fs-xs fw-semibold text-success">
                                        Available (Siap Pakai)
                                    </span>
                                    <span className="w-2.5 h-2.5 rounded-pill bg-success text-white"></span>
                                </div>
                                <div className="mt-2 d-flex align-items-baseline gap-2">
                                    <span className="fs-3 fw-bold text-body">
                                        {statusCounts.available}
                                    </span>
                                    <span className="fs-xs text-body-secondary fw-medium">Box di Yard</span>
                                </div>
                            </div>

                            <div className="bg-body p-3 rounded-3 border border-info-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between">
                                    <span className="fs-xs fw-semibold text-primary">
                                        Full / Loaded (Muatan)
                                    </span>
                                    <span className="w-2.5 h-2.5 rounded-pill bg-primary text-white"></span>
                                </div>
                                <div className="mt-2 d-flex align-items-baseline gap-2">
                                    <span className="fs-3 fw-bold text-body">
                                        {statusCounts.loaded}
                                    </span>
                                    <span className="fs-xs text-body-secondary fw-medium">Box di Yard</span>
                                </div>
                            </div>

                            <div className="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between">
                                    <span className="fs-xs fw-semibold text-body-secondary">Empty (Kosong)</span>
                                    <span className="w-2.5 h-2.5 rounded-pill bg-secondary"></span>
                                </div>
                                <div className="mt-2 d-flex align-items-baseline gap-2">
                                    <span className="fs-3 fw-bold text-body">
                                        {statusCounts.empty}
                                    </span>
                                    <span className="fs-xs text-body-secondary fw-medium">Box di Yard</span>
                                </div>
                            </div>

                            <div className="bg-body p-3 rounded-3 border border-danger-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between">
                                    <span className="fs-xs fw-semibold text-danger">
                                        Under Repair (Perbaikan)
                                    </span>
                                    <span className="w-2.5 h-2.5 rounded-pill bg-danger text-white"></span>
                                </div>
                                <div className="mt-2 d-flex align-items-baseline gap-2">
                                    <span className="fs-3 fw-bold text-body">
                                        {statusCounts.repair}
                                    </span>
                                    <span className="fs-xs text-body-secondary fw-medium">Box di Yard</span>
                                </div>
                            </div>
                        </div>

                        {/* Depo Switcher & Block Grid */}
                        <div>
                            <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-3">
                                <div>
                                    <h3 className="fs-6 fw-bold text-body">
                                        Kapasitas Blok Lapangan & Alokasi Plot Bongkaran Kapal
                                    </h3>
                                    <p className="fs-xs text-body-secondary mt-1">
                                        Klik kartu blok untuk mengatur penempatan slot, row, dan tier kontainer di blok
                                        tersebut.
                                    </p>
                                </div>

                                <div className="d-flex align-items-center p-1 bg-body-tertiary rounded-3 border border-secondary-subtle flex-shrink-0">
                                    <button
                                        type="button"
                                        onClick={() => setCurrentDepoFilter('all')}
                                        className={`px-3 py-2 rounded-3 fs-xs cursor-pointer ${
                                            currentDepoFilter === 'all'
                                                ? 'bg-body text-body shadow-sm fw-bold'
                                                : 'text-body-secondary fw-medium'
                                        }`}
                                    >
                                        Semua Blok ({blocksList.length})
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setCurrentDepoFilter('DEPO_A')}
                                        className={`px-3 py-2 rounded-3 fs-xs cursor-pointer ${
                                            currentDepoFilter === 'DEPO_A'
                                                ? 'btn-amber text-white shadow-sm fw-bold'
                                                : 'text-body-secondary fw-medium'
                                        }`}
                                    >
                                        Depo A ({depoABlocks.length} Blok)
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setCurrentDepoFilter('DEPO_B')}
                                        className={`px-3 py-2 rounded-3 fs-xs cursor-pointer ${
                                            currentDepoFilter === 'DEPO_B'
                                                ? 'bg-primary text-white shadow-sm fw-bold'
                                                : 'text-body-secondary fw-medium'
                                        }`}
                                    >
                                        Depo B ({depoBBlocks.length} Blok)
                                    </button>
                                </div>
                            </div>

                            <div className="d-grid bs-cols-1 bs-lg-cols-2 gap-3">
                                {visibleBlocks.map((b) => {
                                    const isFullCategory = b.category_type === 'FULL';
                                    const countInBlock = activeContainers.filter(
                                        (c) => normalizeBlockKey(c.blok || c.block) === String(b.key).toUpperCase()
                                    ).length;
                                    const maxCap = Math.max(1, Number(b.max_capacity) || 100);
                                    const occupancyPct = Math.min(100, Math.round((countInBlock / maxCap) * 100));
                                    const freeSlots = Math.max(0, maxCap - countInBlock);

                                    return (
                                        <div
                                            key={b.key}
                                            className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between group"
                                        >
                                            <div>
                                                <div className="d-flex align-items-start justify-content-between gap-2">
                                                    <div className="d-flex align-items-center gap-3">
                                                        <div
                                                            className={`w-11 h-11 rounded-3 ${
                                                                isFullCategory
                                                                    ? 'border surface-soft-cyan text-primary border-info-subtle'
                                                                    : 'border surface-soft-amber text-warning border-warning-subtle'
                                                            } fw-bold d-flex align-items-center justify-content-center fs-5 border shadow-sm`}
                                                        >
                                                            {b.key}
                                                        </div>
                                                        <div>
                                                            <div className="d-flex flex-wrap align-items-center gap-2">
                                                                <h4 className="fw-bold text-body fs-sm">
                                                                    {b.name || `Blok ${b.key}`}
                                                                </h4>
                                                                <span
                                                                    className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase ${
                                                                        isFullCategory
                                                                            ? 'surface-soft-cyan text-primary'
                                                                            : 'surface-soft-amber text-warning'
                                                                    }`}
                                                                >
                                                                    {b.category_type || (isFullCategory ? 'FULL' : 'EMPTY')}
                                                                </span>
                                                            </div>
                                                            <p className="fs-xs text-body-secondary mt-1">
                                                                {b.description ||
                                                                    `Kapasitas ${maxCap} Box (${b.ground_capacity || 0} Ground Slot x Tier 4)`}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <div className="text-end flex-shrink-0">
                                                        <span className="fs-5 fw-bold text-body font-monospace">
                                                            {countInBlock} / {maxCap}
                                                        </span>
                                                        <span className="d-block fs-2xs text-body-secondary">
                                                            Sisa {freeSlots} Box
                                                        </span>
                                                    </div>
                                                </div>

                                                <div className="mt-3">
                                                    <div className="d-flex align-items-center justify-content-between fs-xs text-body-secondary mb-2">
                                                        <span>Okupansi Blok {b.key}</span>
                                                        <strong className="text-body">{occupancyPct}%</strong>
                                                    </div>
                                                    <div className="w-100 bg-body-tertiary rounded-pill h-2.5 overflow-hidden">
                                                        <div
                                                            className={`h-2.5 rounded-pill ${
                                                                isFullCategory ? 'bg-primary text-white' : 'btn-amber'
                                                            }`}
                                                            style={{ width: `${occupancyPct}%` }}
                                                        ></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div className="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                                                <span className="fs-xs text-body-secondary">
                                                    Ground Slot:{' '}
                                                    <strong className="text-body">
                                                        {b.ground_capacity || Math.round(maxCap / 4)}
                                                    </strong>
                                                </span>
                                                <a
                                                    href={`/super/container/yard/block/${b.key}`}
                                                    className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle"
                                                >
                                                    <span>Detail & Slot Blok {b.key}</span>
                                                    <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                )}

                {/* TAB 2: PLOTS TABLE */}
                {activeTab === 'plots' && (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 py-3 border-bottom border-secondary-subtle">
                            <h3 className="fs-6 fw-bold text-body">Record Plot Bongkaran Kapal Tiap Blok</h3>
                            <p className="fs-xs text-body-secondary mt-1">
                                Daftar plotting jadwal kapal sandar dan alokasi blok kontainer.
                            </p>
                        </div>
                        <div
                            tabIndex={0}
                            role="region"
                            aria-label="Tabel Record Plot Kapal"
                            className="overflow-x-auto"
                        >
                            <table className="w-100 text-start border-collapse">
                                <thead>
                                    <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-uppercase text-body-secondary">
                                        <th className="px-3 py-3">Blok</th>
                                        <th className="px-3 py-3">Kapal (Vessel)</th>
                                        <th className="px-3 py-3">Voyage</th>
                                        <th className="px-3 py-3">Tanggal Bongkar</th>
                                        <th className="px-3 py-3">Status Plot</th>
                                    </tr>
                                </thead>
                                <tbody className="bs-divide-y fs-sm text-body-secondary">
                                    {allPlots.length > 0 ? (
                                        allPlots.map((p, idx) => (
                                            <tr
                                                key={p.container_block_plot_id || p.id || idx}
                                                className=""
                                            >
                                                <td className="px-3 py-3 fw-bold text-body">
                                                    Blok {p.block?.block_code || p.container_block_id || '-'}
                                                </td>
                                                <td className="px-3 py-3 fw-semibold">
                                                    {p.vessel?.vessel_name || p.vessel_name || '-'}
                                                </td>
                                                <td className="px-3 py-3 font-monospace fs-xs">
                                                    {p.voyage_number || '-'}
                                                </td>
                                                <td className="px-3 py-3 fs-xs">{p.discharge_date || '-'}</td>
                                                <td className="px-3 py-3">
                                                    <span className="px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                                                        {p.plot_status || 'Active'}
                                                    </span>
                                                </td>
                                            </tr>
                                        ))
                                    ) : (
                                        <tr>
                                            <td colSpan={5} className="px-3 py-3 text-center text-body-secondary fs-xs">
                                                Belum ada data plot kapal terdaftar.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                {/* TAB 3: AUDIT LOGS */}
                {activeTab === 'logs' && (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 py-3 border-bottom border-secondary-subtle">
                            <h3 className="fs-6 fw-bold text-body">Riwayat Audit & Log Aktivitas FIFO</h3>
                        </div>
                        <div
                            tabIndex={0}
                            role="region"
                            aria-label="Tabel Riwayat Audit Log FIFO"
                            className="overflow-x-auto"
                        >
                            <table className="w-100 text-start border-collapse">
                                <thead>
                                    <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-uppercase text-body-secondary">
                                        <th className="px-3 py-3">Waktu</th>
                                        <th className="px-3 py-3">Status / Aksi</th>
                                        <th className="px-3 py-3">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody className="bs-divide-y fs-sm text-body-secondary">
                                    {fifoLogs.length > 0 ? (
                                        fifoLogs.map((log, idx) => (
                                            <tr key={log.container_log_id || log.id || idx} className="">
                                                <td className="px-3 py-3 fs-xs font-monospace text-body-secondary">
                                                    {log.created_at || '-'}
                                                </td>
                                                <td className="px-3 py-3">
                                                    <span className="px-2 py-1 rounded-2 fs-xs fw-bold bg-body-tertiary text-body">
                                                        {log.status}
                                                    </span>
                                                </td>
                                                <td className="px-3 py-3 fs-xs text-body-secondary">
                                                    {log.description || log.notes || '-'}
                                                </td>
                                            </tr>
                                        ))
                                    ) : (
                                        <tr>
                                            <td colSpan={3} className="px-3 py-3 text-center text-body-secondary fs-xs">
                                                Belum ada riwayat audit log FIFO.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </div>
        </SuperLayout>
    );
}
