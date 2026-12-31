import React, { useState, useMemo, useRef } from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TablePagination from '../../Components/TablePagination';
import YardBlockSlotMap from '../../Components/YardBlockSlotMap';
import {
    YardSettingsModal,
    BlockSettingsModal,
    ShipmentPlotModal,
    DeletePlotModal,
    FifoSettingsModal,
    FifoVesselModal,
} from '../../Components/SuperYardModals';

function confirmAction({ title, text, confirmText = 'Ya, Lanjutkan', icon = 'warning' }, onConfirm) {
    if (typeof window !== 'undefined' && window.Swal && typeof window.Swal.fire === 'function') {
        window.Swal.fire({
            title,
            text,
            icon,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then((res) => {
            if (res.isConfirmed) onConfirm();
        });
        return;
    }
    if (typeof window !== 'undefined' && window.confirm(text || title)) {
        onConfirm();
    }
}

export default function ContainerYard({
    title,
    initialTab = 'matrix',
    customersList = [],
    masterContainers = [],
    blockData = [],
    allBlocks = {},
    yards = [],
    vesselsList = [],
    loloVessels = [],
    fifoVessels = [],
    allPlots = [],
    fifoLogs = [],
    fifoQueue = {},
}) {
    const [activeTab, setActiveTab] = useState(
        ['matrix', 'plots', 'fifo', 'logs'].includes(initialTab) ? initialTab : 'matrix'
    );
    const [currentDepoFilter, setCurrentDepoFilter] = useState('all');

    // DataTable state (Tab 1)
    const tableRef = useRef(null);
    const [searchQuery, setSearchQuery] = useState('');
    const [filterDepo, setFilterDepo] = useState('');
    const [filterBlock, setFilterBlock] = useState('');
    const [filterCustomer, setFilterCustomer] = useState('');
    const [filterStatus, setFilterStatus] = useState('');
    const [sortAsc, setSortAsc] = useState(true);
    const [currentPage, setCurrentPage] = useState(1);
    const pageSize = 15;

    // Plots tab filter state (Tab 2)
    const [plotSearch, setPlotSearch] = useState('');
    const [plotFilterBlock, setPlotFilterBlock] = useState('all');
    const [plotFilterStatus, setPlotFilterStatus] = useState('all');

    // Modal states
    const [yardModalState, setYardModalState] = useState({ open: false, yard: null, blockIds: [] });
    const [blockModalState, setBlockModalState] = useState({ open: false, block: null });
    const [plotModalState, setPlotModalState] = useState({ open: false, mode: 'create', plot: null, blockId: null });
    const [deletePlotState, setDeletePlotState] = useState({ open: false, plot: null, blockCode: '' });
    const [fifoModalState, setFifoModalState] = useState({ open: false, block: null });
    const [fifoVesselModalState, setFifoVesselModalState] = useState({ open: false, item: null });

    const blocksList = useMemo(() => {
        if (Array.isArray(blockData) && blockData.length > 0) return blockData;
        return Object.values(allBlocks || {});
    }, [blockData, allBlocks]);

    const depoABlocks = useMemo(
        () => blocksList.filter((b) => b.yard_code === 'DEPO_A' || (!b.yard_code && (b.key || '') <= 'E')),
        [blocksList]
    );
    const depoBBlocks = useMemo(
        () => blocksList.filter((b) => b.yard_code === 'DEPO_B' || (!b.yard_code && (b.key || '') > 'E')),
        [blocksList]
    );

    const depoAYard = useMemo(() => yards.find((y) => y.yard_code === 'DEPO_A') || null, [yards]);
    const depoBYard = useMemo(() => yards.find((y) => y.yard_code === 'DEPO_B') || null, [yards]);

    const depoACapacity = useMemo(
        () => depoABlocks.reduce((sum, b) => sum + (Number(b.max_capacity) || 0), 0),
        [depoABlocks]
    );
    const depoBCapacity = useMemo(
        () => depoBBlocks.reduce((sum, b) => sum + (Number(b.max_capacity) || 0), 0),
        [depoBBlocks]
    );

    const depoAGround = useMemo(
        () => depoABlocks.reduce((sum, b) => sum + (Number(b.ground_capacity) || 0), 0),
        [depoABlocks]
    );
    const depoBGround = useMemo(
        () => depoBBlocks.reduce((sum, b) => sum + (Number(b.ground_capacity) || 0), 0),
        [depoBBlocks]
    );

    const mergedVesselNames = useMemo(() => {
        const set = new Set();
        vesselsList.forEach((v) => {
            const n = String(v?.vessel_name || '').trim();
            if (n && n !== '-') set.add(n);
        });
        loloVessels.forEach((v) => {
            const n = String(v || '').trim();
            if (n && n !== '-') set.add(n);
        });
        return Array.from(set).sort();
    }, [vesselsList, loloVessels]);

    const statusCounts = useMemo(() => {
        let available = 0;
        let loaded = 0;
        let empty = 0;
        let repair = 0;
        masterContainers.forEach((c) => {
            const st = String(c?.status || '');
            if (st === 'Available') available += 1;
            else if (st === 'Full / Loaded') loaded += 1;
            else if (st === 'Empty') empty += 1;
            else if (st === 'Under Repair') repair += 1;
        });
        return { available, loaded, empty, repair };
    }, [masterContainers]);

    const visibleBlocks = useMemo(() => {
        if (currentDepoFilter === 'DEPO_A') return depoABlocks;
        if (currentDepoFilter === 'DEPO_B') return depoBBlocks;
        return blocksList;
    }, [blocksList, depoABlocks, depoBBlocks, currentDepoFilter]);

    const filteredContainers = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        const result = masterContainers.filter((item) => {
            if (q) {
                const hay = [
                    item.container_number,
                    item.blok,
                    item.customer,
                    item.vessel,
                    item.depo,
                    item.slot,
                    item.row,
                ]
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            if (filterDepo && item.depo !== filterDepo) return false;
            if (filterBlock) {
                const cleanBlk = filterBlock.replace(/blok/i, '').trim().toUpperCase();
                if (String(item.block || '').toUpperCase() !== cleanBlk) return false;
            }
            if (filterCustomer && item.customer !== filterCustomer) return false;
            if (filterStatus && item.status !== filterStatus) return false;
            return true;
        });

        result.sort((a, b) => {
            const va = String(a.container_number || '').toLowerCase();
            const vb = String(b.container_number || '').toLowerCase();
            if (va < vb) return sortAsc ? -1 : 1;
            if (va > vb) return sortAsc ? 1 : -1;
            return 0;
        });
        return result;
    }, [masterContainers, searchQuery, filterDepo, filterBlock, filterCustomer, filterStatus, sortAsc]);

    const totalPages = Math.max(1, Math.ceil(filteredContainers.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const pagedContainers = filteredContainers.slice((safePage - 1) * pageSize, safePage * pageSize);

    const filteredPlots = useMemo(() => {
        const q = plotSearch.trim().toLowerCase();
        return allPlots.filter((p) => {
            if (plotFilterBlock !== 'all' && p.block_code !== plotFilterBlock) return false;
            if (plotFilterStatus !== 'all' && p.plot_status !== plotFilterStatus) return false;
            if (q) {
                const hay = `${p.vessel_name} ${p.voyage_number} ${p.shipment_number} blok ${p.block_code} ${p.notes}`.toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [allPlots, plotSearch, plotFilterBlock, plotFilterStatus]);

    const plotStats = useMemo(() => ({
        total: allPlots.length,
        active: allPlots.filter((p) => p.plot_status === 'Active').length,
        planning: allPlots.filter((p) => p.plot_status === 'Planning').length,
        completed: allPlots.filter((p) => p.plot_status === 'Completed').length,
    }), [allPlots]);

    const fifoPriority = fifoQueue?.priority_group || null;
    const fifoActiveCount = blocksList.filter((b) => b.is_fifo_active).length;
    const fifoStrictCount = blocksList.filter((b) => b.fifo_strictness === 'STRICT').length;

    const handleTabChange = (tab) => {
        setActiveTab(tab);
        if (typeof window !== 'undefined' && window.history?.replaceState) {
            const url = new URL(window.location.href);
            if (tab === 'matrix') url.searchParams.delete('tab');
            else url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url.pathname + url.search);
        }
    };

    const handleStatusCardClick = (status) => {
        setFilterStatus((prev) => (prev === status ? '' : status));
        setCurrentPage(1);
        setTimeout(() => {
            tableRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 50);
    };

    const resetYardFilters = () => {
        setSearchQuery('');
        setFilterDepo('');
        setFilterBlock('');
        setFilterCustomer('');
        setFilterStatus('');
        setCurrentPage(1);
    };

    const handleTogglePlotStatus = (plot) => {
        const nextStatus = plot.plot_status === 'Active' ? 'Completed' : 'Active';
        router.post(
            `/super/container/yard/plot/${plot.id}/status`,
            { status: nextStatus, plot_status: nextStatus },
            { preserveScroll: true }
        );
    };

    const handleToggleBlockFifo = (block) => {
        router.post(`/super/container/yard/block/${block.id || block.key}/fifo-toggle`, {}, { preserveScroll: true });
    };

    const handleResetFifoDefaults = () => {
        confirmAction(
            {
                title: 'Reset Aturan FIFO?',
                text: 'Semua setelan FIFO Blok A s/d J akan dikembalikan ke standar default SOP Depo CSS.',
                confirmText: 'Ya, Reset ke SOP',
            },
            () => {
                router.post('/super/container/yard/fifo/reset-defaults', {}, { preserveScroll: true });
            }
        );
    };

    const handleToggleFifoVessel = (fv) => {
        router.post(`/super/container/yard/fifo-vessel/${fv.id}/toggle`, {}, { preserveScroll: true });
    };

    const handleDeleteFifoVessel = (fv) => {
        confirmAction(
            {
                title: 'Hapus Kapal FIFO?',
                text: `Hapus setelan kapal FIFO "${fv.vessel_name}" dari Blok ${fv.block_code}?`,
                confirmText: 'Ya, Hapus',
                icon: 'warning',
            },
            () => {
                router.delete(`/super/container/yard/fifo-vessel/${fv.id}`, { preserveScroll: true });
            }
        );
    };

    const openBlockPlotModal = (block) => {
        if (block?.active_plot?.id) {
            setPlotModalState({ open: true, mode: 'edit', plot: block.active_plot, blockId: block.id });
        } else {
            setPlotModalState({ open: true, mode: 'create', plot: null, blockId: block?.id || null });
        }
    };

    const depoOptions = useMemo(() => {
        const names = new Set();
        blocksList.forEach((b) => b.yard_name && names.add(b.yard_name));
        if (names.size === 0) return ['Depo A', 'Depo B'];
        return Array.from(names).sort();
    }, [blocksList]);

    const getLogBadge = (status = '') => {
        if (status.includes('CREATED')) return { cls: 'surface-soft-indigo text-indigo border-primary-subtle', icon: 'fa-plus' };
        if (status.includes('UPDATED') || status.includes('SETTING')) return { cls: 'surface-soft-cyan text-primary border-info-subtle', icon: 'fa-pen' };
        if (status.includes('STATUS')) return { cls: 'surface-soft-amber text-warning border-warning-subtle', icon: 'fa-arrows-rotate' };
        if (status.includes('DELETED') || status.includes('BLOCKED')) return { cls: 'surface-soft-rose text-danger border-danger-subtle', icon: 'fa-ban' };
        if (status.includes('OVERRIDE')) return { cls: 'surface-soft-indigo text-indigo border-primary-subtle', icon: 'fa-key' };
        return { cls: 'bg-body-tertiary text-body border-secondary-subtle', icon: 'fa-circle-info' };
    };

    return (
        <SuperLayout title={title || 'Yard Occupancy, FIFO & Plotting Kapal | Super Admin - Cipta Sinergi Sejahtera'}>
            <div className="bs-stack-4 pb-4">
                {/* 1. Header Page Title & Quick Actions */}
                <div className="d-flex flex-column gap-3">
                    <div>
                        <div className="d-flex align-items-center gap-3">
                            <div className="w-10 h-10 rounded-3 surface-soft-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning shadow-sm flex-shrink-0">
                                <i className="fa-solid fa-cubes-stacked fs-5" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h1 className="fs-3 fw-bold text-body mb-0">
                                    Container Yard, FIFO &amp; Plotting Bongkaran Kapal
                                </h1>
                                <p className="fs-sm text-body-secondary mb-0 mt-1">
                                    Pengaturan kapasitas blok Depo A &amp; Depo B (Tier 4), CRUD alokasi plot kapal sandar, dan setelan aturan FIFO per blok.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => setPlotModalState({ open: true, mode: 'create', plot: null, blockId: null })}
                            className="btn btn-sm btn-indigo text-white fw-bold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-ship" aria-hidden="true"></i>
                            <span>+ Plot Kapal Baru</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => window.open('/block', '_blank', 'noopener,noreferrer')}
                            className="btn btn-sm btn-amber text-white fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                            <span>Lihat Denah 2D</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => {
                                window.location.assign('/super/container/yard/export');
                            }}
                            className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-file-excel text-success" aria-hidden="true"></i>
                            <span>Export Matrix</span>
                        </button>
                    </div>
                </div>

                {/* 2. Main Navigation Tab Switcher */}
                <div className="bg-body p-2 rounded-4 border border-secondary-subtle shadow-sm overflow-x-auto">
                    <div className="d-flex align-items-center gap-2 flex-nowrap">
                        <button
                            type="button"
                            onClick={() => handleTabChange('matrix')}
                            className={`btn btn-sm px-3 py-2 rounded-3 fs-xs d-inline-flex align-items-center gap-2 flex-shrink-0 ${
                                activeTab === 'matrix' ? 'btn-amber text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-cubes-stacked" aria-hidden="true"></i>
                            <span>Denah Yard &amp; Matrix Tier 4</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => handleTabChange('plots')}
                            className={`btn btn-sm px-3 py-2 rounded-3 fs-xs d-inline-flex align-items-center gap-2 flex-shrink-0 ${
                                activeTab === 'plots' ? 'btn-indigo text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-ship" aria-hidden="true"></i>
                            <span>Record Plot Kapal Tiap Blok</span>
                            <span className={`badge rounded-pill fs-2xs ${activeTab === 'plots' ? 'bg-light text-dark' : 'badge-soft-indigo'}`}>
                                {allPlots.length}
                            </span>
                        </button>

                        <button
                            type="button"
                            onClick={() => handleTabChange('fifo')}
                            className={`btn btn-sm px-3 py-2 rounded-3 fs-xs d-inline-flex align-items-center gap-2 flex-shrink-0 ${
                                activeTab === 'fifo' ? 'btn-success text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-sliders" aria-hidden="true"></i>
                            <span>Setelan &amp; Aturan FIFO Tiap Blok</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => handleTabChange('logs')}
                            className={`btn btn-sm px-3 py-2 rounded-3 fs-xs d-inline-flex align-items-center gap-2 flex-shrink-0 ${
                                activeTab === 'logs' ? 'btn-dark text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'
                            }`}
                        >
                            <i className="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                            <span>Riwayat Audit &amp; Log FIFO</span>
                            <span className={`badge rounded-pill fs-2xs ${activeTab === 'logs' ? 'bg-light text-dark' : 'bg-body-secondary text-body-secondary'}`}>
                                {fifoLogs.length}
                            </span>
                        </button>
                    </div>
                </div>

                {/* ===================================================== */}
                {/* TAB 1: MATRIX, DEPO OVERVIEW, BLOCK CARDS & DATATABLE */}
                {/* ===================================================== */}
                {activeTab === 'matrix' && (
                    <div className="bs-stack-4">
                        {fifoPriority && (
                            <div className="bg-body p-3 rounded-4 border border-warning-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                                <div className="d-flex align-items-center gap-3">
                                    <div className="w-10 h-10 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center fs-5 shadow-sm flex-shrink-0">
                                        <i className="fa-solid fa-star" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <div className="d-flex flex-wrap align-items-center gap-2">
                                            <span className="badge btn-amber text-white text-uppercase fs-2xs">SOP FIFO Yard Depo</span>
                                            <span className="fs-sm fw-bold text-body">
                                                Blok Prioritas Pengambilan Empty:{' '}
                                                <span className="text-warning">{fifoPriority.block_name} ({fifoPriority.vessel_name})</span>
                                            </span>
                                            <span className="badge surface-soft-amber text-warning border border-warning-subtle fs-2xs">
                                                Bongkaran {fifoPriority.discharge_date_formatted} • {fifoPriority.total_empty} Box
                                            </span>
                                        </div>
                                        <p className="fs-xs text-body-secondary mb-0 mt-1">
                                            Kontainer empty dari bongkaran kapal lama wajib dihabiskan terlebih dahulu sebelum blok lain dibuka.
                                        </p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => router.visit(`/super/container/yard/block/${encodeURIComponent(fifoPriority.block_code)}`)}
                                    className="btn btn-sm btn-amber text-white fw-bold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2 flex-shrink-0"
                                >
                                    <i className="fa-solid fa-arrow-right-to-bracket" aria-hidden="true"></i>
                                    <span>Buka {fifoPriority.block_name}</span>
                                </button>
                            </div>
                        )}

                        {/* Depo A & Depo B Banner Cards */}
                        <div className="row g-3">
                            <div className="col-12 col-md-6">
                                <div className="bg-body rounded-4 p-3 border border-warning-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                                    <div className="d-flex align-items-start justify-content-between gap-3">
                                        <div>
                                            <div className="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span className="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-amber text-warning fw-bold fs-xs">
                                                    <span className="w-2 h-2 rounded-pill btn-amber"></span>
                                                    {String(depoAYard?.name || 'DEPO A').toUpperCase()}
                                                </span>
                                                {depoAYard && (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            setYardModalState({
                                                                open: true,
                                                                yard: depoAYard,
                                                                blockIds: depoABlocks.map((b) => b.id).filter(Boolean),
                                                            })
                                                        }
                                                        className="btn btn-sm px-2 py-1 bg-body text-warning border border-warning-subtle rounded-3 fs-2xs fw-bold d-inline-flex align-items-center gap-1"
                                                    >
                                                        <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                        <span>Edit Depo</span>
                                                    </button>
                                                )}
                                            </div>
                                            <h3 className="fs-4 fw-bold text-body mb-1">
                                                {depoABlocks.length > 0 ? `Blok ${depoABlocks.map((b) => b.key).join(', ')}` : 'Belum Ada Blok'}
                                            </h3>
                                            <p className="fs-xs text-body-secondary mb-0">
                                                {depoAYard?.description || 'Khusus penumpukan Empty Container (Kosong) Tier 1 s/d Tier 4.'}
                                            </p>
                                            {depoAYard?.dimension_info && (
                                                <div className="fs-2xs text-warning fw-semibold mt-1">
                                                    Dimensi: {depoAYard.dimension_info} ({depoAYard.total_area_m2 || '-'})
                                                </div>
                                            )}
                                        </div>
                                        <div className="text-end flex-shrink-0">
                                            <span className="fs-3 fw-bold text-warning font-monospace">{depoACapacity}</span>
                                            <span className="fs-2xs text-body-secondary d-block fw-medium">Box Kapasitas</span>
                                        </div>
                                    </div>
                                    <div className="row g-2 mt-3 pt-3 border-top border-warning-subtle fs-xs">
                                        <div className="col-4">
                                            <div className="bg-body-tertiary p-2 rounded-3">
                                                <span className="text-body-secondary d-block fs-2xs text-uppercase fw-semibold">Total Blok</span>
                                                <strong className="text-body">{depoABlocks.length} Blok</strong>
                                            </div>
                                        </div>
                                        <div className="col-4">
                                            <div className="bg-body-tertiary p-2 rounded-3">
                                                <span className="text-body-secondary d-block fs-2xs text-uppercase fw-semibold">Ground</span>
                                                <strong className="text-warning">{depoAGround} Slot</strong>
                                            </div>
                                        </div>
                                        <div className="col-4">
                                            <div className="bg-body-tertiary p-2 rounded-3">
                                                <span className="text-body-secondary d-block fs-2xs text-uppercase fw-semibold">Peruntukan</span>
                                                <strong className="text-warning">{depoAYard?.container_type || 'EMPTY'}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-md-6">
                                <div className="bg-body rounded-4 p-3 border border-info-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                                    <div className="d-flex align-items-start justify-content-between gap-3">
                                        <div>
                                            <div className="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span className="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-cyan text-primary fw-bold fs-xs">
                                                    <span className="w-2 h-2 rounded-pill bg-primary"></span>
                                                    {String(depoBYard?.name || 'DEPO B').toUpperCase()}
                                                </span>
                                                {depoBYard && (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            setYardModalState({
                                                                open: true,
                                                                yard: depoBYard,
                                                                blockIds: depoBBlocks.map((b) => b.id).filter(Boolean),
                                                            })
                                                        }
                                                        className="btn btn-sm px-2 py-1 bg-body text-primary border border-info-subtle rounded-3 fs-2xs fw-bold d-inline-flex align-items-center gap-1"
                                                    >
                                                        <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                        <span>Edit Depo</span>
                                                    </button>
                                                )}
                                            </div>
                                            <h3 className="fs-4 fw-bold text-body mb-1">
                                                {depoBBlocks.length > 0 ? `Blok ${depoBBlocks.map((b) => b.key).join(', ')}` : 'Belum Ada Blok'}
                                            </h3>
                                            <p className="fs-xs text-body-secondary mb-0">
                                                {depoBYard?.description || 'Area Depo B melayani Full & Empty Container dengan alokasi plot kapal.'}
                                            </p>
                                            {depoBYard?.dimension_info && (
                                                <div className="fs-2xs text-primary fw-semibold mt-1">
                                                    Dimensi: {depoBYard.dimension_info} ({depoBYard.total_area_m2 || '-'})
                                                </div>
                                            )}
                                        </div>
                                        <div className="text-end flex-shrink-0">
                                            <span className="fs-3 fw-bold text-primary font-monospace">{depoBCapacity}</span>
                                            <span className="fs-2xs text-body-secondary d-block fw-medium">Box Kapasitas</span>
                                        </div>
                                    </div>
                                    <div className="row g-2 mt-3 pt-3 border-top border-info-subtle fs-xs">
                                        <div className="col-4">
                                            <div className="bg-body-tertiary p-2 rounded-3">
                                                <span className="text-body-secondary d-block fs-2xs text-uppercase fw-semibold">Total Blok</span>
                                                <strong className="text-body">{depoBBlocks.length} Blok</strong>
                                            </div>
                                        </div>
                                        <div className="col-4">
                                            <div className="bg-body-tertiary p-2 rounded-3">
                                                <span className="text-body-secondary d-block fs-2xs text-uppercase fw-semibold">Ground</span>
                                                <strong className="text-primary">{depoBGround} Slot</strong>
                                            </div>
                                        </div>
                                        <div className="col-4">
                                            <div className="bg-body-tertiary p-2 rounded-3">
                                                <span className="text-body-secondary d-block fs-2xs text-uppercase fw-semibold">Peruntukan</span>
                                                <strong className="text-primary">{depoBYard?.container_type || 'FULL & EMPTY'}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Status Filter Quick KPI Cards */}
                        <div className="row g-3">
                            {[
                                { key: 'Available', label: 'Available (Siap Pakai)', count: statusCounts.available, border: 'border-success-subtle', text: 'text-success', dot: 'bg-success' },
                                { key: 'Full / Loaded', label: 'Full / Loaded (Muatan)', count: statusCounts.loaded, border: 'border-info-subtle', text: 'text-primary', dot: 'bg-primary' },
                                { key: 'Empty', label: 'Empty (Kosong)', count: statusCounts.empty, border: 'border-secondary-subtle', text: 'text-body-secondary', dot: 'bg-secondary' },
                                { key: 'Under Repair', label: 'Under Repair (Perbaikan)', count: statusCounts.repair, border: 'border-danger-subtle', text: 'text-danger', dot: 'bg-danger' },
                            ].map((card) => {
                                const isActive = filterStatus === card.key;
                                return (
                                    <div key={card.key} className="col-12 col-sm-6 col-lg-3">
                                        <button
                                            type="button"
                                            onClick={() => handleStatusCardClick(card.key)}
                                            className={`w-100 text-start bg-body p-3 rounded-3 border ${card.border} shadow-sm cursor-pointer ${
                                                isActive ? 'border-2 ring-2' : ''
                                            }`}
                                            style={isActive ? { boxShadow: '0 0 0 2px var(--bs-primary)' } : undefined}
                                        >
                                            <div className="d-flex align-items-center justify-content-between">
                                                <span className={`fs-xs fw-semibold ${card.text}`}>{card.label}</span>
                                                <span className={`w-2.5 h-2.5 rounded-pill ${card.dot}`}></span>
                                            </div>
                                            <div className="mt-2 d-flex align-items-baseline gap-2">
                                                <span className="fs-3 fw-bold text-body">{card.count}</span>
                                                <span className="fs-xs text-body-secondary fw-medium">Box di Yard</span>
                                            </div>
                                        </button>
                                    </div>
                                );
                            })}
                        </div>

                        {/* Depo Filter Switcher & Block Cards Grid */}
                        <div>
                            <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-3">
                                <div>
                                    <h3 className="fs-6 fw-bold text-body mb-0">
                                        Kapasitas Blok Lapangan &amp; Alokasi Plot Bongkaran Kapal
                                    </h3>
                                    <p className="fs-xs text-body-secondary mb-0 mt-1">
                                        Atur setelan dimensi per blok (Tier 4) dan plotting per shipment kapal untuk mencegah tumpukan tercampur.
                                    </p>
                                </div>

                                <div className="d-flex flex-wrap align-items-center p-1 bg-body-tertiary rounded-3 border border-secondary-subtle flex-shrink-0 gap-1">
                                    <button
                                        type="button"
                                        onClick={() => setCurrentDepoFilter('all')}
                                        className={`btn btn-sm px-3 py-1 rounded-3 fs-xs ${
                                            currentDepoFilter === 'all' ? 'bg-body text-body shadow-sm fw-bold' : 'text-body-secondary fw-medium'
                                        }`}
                                    >
                                        Semua Blok ({blocksList.length})
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setCurrentDepoFilter('DEPO_A')}
                                        className={`btn btn-sm px-3 py-1 rounded-3 fs-xs ${
                                            currentDepoFilter === 'DEPO_A' ? 'btn-amber text-white shadow-sm fw-bold' : 'text-body-secondary fw-medium'
                                        }`}
                                    >
                                        {depoAYard?.name || 'Depo A'} ({depoABlocks.length} Blok)
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setCurrentDepoFilter('DEPO_B')}
                                        className={`btn btn-sm px-3 py-1 rounded-3 fs-xs ${
                                            currentDepoFilter === 'DEPO_B' ? 'btn-primary text-white shadow-sm fw-bold' : 'text-body-secondary fw-medium'
                                        }`}
                                    >
                                        {depoBYard?.name || 'Depo B'} ({depoBBlocks.length} Blok)
                                    </button>
                                </div>
                            </div>

                            <div className="row g-3">
                                {visibleBlocks.map((b) => {
                                    const isFullCategory = b.category_type === 'FULL';
                                    const countInBlock = Number(b.occupied ?? b.current_count ?? 0);
                                    const maxCap = Math.max(1, Number(b.max_capacity) || 96);
                                    const occupancyPct = Math.min(100, Math.max(0, Math.round((countInBlock / maxCap) * 100)));
                                    const isFifoPrior = fifoQueue?.priority_block_code === b.key;
                                    const isFifoLocked = !isFifoPrior && (fifoQueue?.priority_remaining_count || 0) > 0 && b.category_type === 'EMPTY';
                                    const activePlot = b.active_plot || null;

                                    return (
                                        <div key={b.key} className="col-12 col-lg-6">
                                            <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm h-100 d-flex flex-column justify-content-between">
                                                <div>
                                                    <div className="d-flex align-items-start justify-content-between gap-2">
                                                        <div className="d-flex align-items-center gap-3">
                                                            <div
                                                                className={`w-11 h-11 rounded-3 fw-bold d-flex align-items-center justify-content-center fs-5 border shadow-sm flex-shrink-0 ${
                                                                    isFullCategory
                                                                        ? 'surface-soft-cyan text-primary border-info-subtle'
                                                                        : 'surface-soft-amber text-warning border-warning-subtle'
                                                                }`}
                                                            >
                                                                {b.key}
                                                            </div>
                                                            <div>
                                                                <div className="d-flex flex-wrap align-items-center gap-2">
                                                                    <h4 className="fw-bold text-body fs-sm mb-0">{b.name}</h4>
                                                                    <span className={`badge fs-2xs text-uppercase ${isFullCategory ? 'surface-soft-cyan text-primary' : 'surface-soft-amber text-warning'}`}>
                                                                        {b.category_type}
                                                                    </span>
                                                                    {isFifoPrior && (
                                                                        <span className="badge btn-amber text-white fs-2xs">
                                                                            <i className="fa-solid fa-star me-1" aria-hidden="true"></i>FIFO PRIORITAS
                                                                        </span>
                                                                    )}
                                                                    {isFifoLocked && (
                                                                        <span className="badge bg-body-secondary text-body-secondary fs-2xs">
                                                                            <i className="fa-solid fa-lock me-1" aria-hidden="true"></i>FIFO LOCKED
                                                                        </span>
                                                                    )}
                                                                </div>
                                                                <span className="fs-2xs text-body-secondary fw-medium">
                                                                    {b.yard_name} • Tier {b.max_tier || 4} Stacking
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <span className={`badge rounded-pill fs-xs flex-shrink-0 border ${isFullCategory ? 'surface-soft-cyan text-primary border-info-subtle' : 'surface-soft-amber text-warning border-warning-subtle'}`}>
                                                            {occupancyPct}% Terisi
                                                        </span>
                                                    </div>

                                                    <p className="fs-xs text-body-secondary mt-2 mb-0">{b.desc}</p>

                                                    <YardBlockSlotMap
                                                        blockKey={b.key}
                                                        slots={b.slots || 4}
                                                        rows={b.rows || 6}
                                                        maxTier={b.max_tier || 4}
                                                        slotMap={b.slot_map || {}}
                                                        onCellClick={() => router.visit(`/super/container/yard/block/${encodeURIComponent(b.key)}`)}
                                                    />

                                                    <div className="mt-3 bs-stack-2">
                                                        <div className="p-3 bg-body-tertiary rounded-3 border border-secondary-subtle">
                                                            <div className="d-flex justify-content-between fs-xs text-body-secondary mb-2 fw-medium">
                                                                <span>Utilisasi Kapasitas:</span>
                                                                <span><strong className="text-body">{countInBlock}</strong> / {maxCap} Box</span>
                                                            </div>
                                                            <div className="w-100 bg-body-secondary rounded-pill h-2.5 overflow-hidden">
                                                                <div
                                                                    className={`h-2.5 rounded-pill ${isFullCategory ? 'bg-primary' : 'btn-amber'}`}
                                                                    style={{ width: `${occupancyPct}%` }}
                                                                ></div>
                                                            </div>
                                                            <div className="d-flex justify-content-between fs-2xs text-body-secondary mt-2">
                                                                <span>Kapasitas Lantai: <strong className="text-body">{b.ground_capacity} box</strong></span>
                                                                <span>Batas: <strong className="text-success">{b.max_tier || 4} Tingkat (Tier)</strong></span>
                                                            </div>
                                                        </div>

                                                        <div className={`p-3 rounded-3 border ${activePlot ? 'surface-soft-indigo border-primary-subtle' : 'bg-body-tertiary border-secondary-subtle'}`}>
                                                            <div className="d-flex align-items-center justify-content-between mb-1">
                                                                <span className="fs-2xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2">
                                                                    <i className="fa-solid fa-ship text-indigo" aria-hidden="true"></i>
                                                                    <span>Plot Bongkaran Kapal</span>
                                                                </span>
                                                                {activePlot ? (
                                                                    <div className="d-flex align-items-center gap-2">
                                                                        <span className="badge surface-soft-emerald text-success fs-2xs">Aktif</span>
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => openBlockPlotModal(b)}
                                                                            className="btn btn-link btn-sm p-0 fs-2xs text-indigo fw-bold text-decoration-none"
                                                                        >
                                                                            Ubah
                                                                        </button>
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => setDeletePlotState({ open: true, plot: activePlot, blockCode: b.key })}
                                                                            className="btn btn-link btn-sm p-0 fs-2xs text-danger fw-bold text-decoration-none"
                                                                        >
                                                                            Hapus
                                                                        </button>
                                                                    </div>
                                                                ) : (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => openBlockPlotModal(b)}
                                                                        className="btn btn-link btn-sm p-0 fs-2xs text-indigo fw-bold text-decoration-none"
                                                                    >
                                                                        + Plot Kapal
                                                                    </button>
                                                                )}
                                                            </div>
                                                            {activePlot ? (
                                                                <div className="fs-xs">
                                                                    <div className="d-flex justify-content-between gap-2">
                                                                        <strong className="text-body text-truncate">{activePlot.vessel_name}</strong>
                                                                        <span className="font-monospace fs-2xs text-indigo fw-semibold flex-shrink-0">{activePlot.voyage_number}</span>
                                                                    </div>
                                                                    <div className="d-flex justify-content-between fs-2xs text-body-secondary">
                                                                        <span>Bongkaran: {activePlot.discharge_date_formatted}</span>
                                                                        <span>{activePlot.assigned_slots}</span>
                                                                    </div>
                                                                </div>
                                                            ) : (
                                                                <div className="fs-2xs text-body-secondary fst-italic">Blok siap menerima alokasi baru.</div>
                                                            )}
                                                            {b.has_old_plot_alert && (
                                                                <div className="mt-2 pt-2 border-top border-primary-subtle fs-2xs text-warning d-flex align-items-center gap-1">
                                                                    <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                                                                    <span>Ada sisa kargo bongkaran sebelumnya. Pisahkan slot kargo baru.</span>
                                                                </div>
                                                            )}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div className="mt-3 pt-3 border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                    <button
                                                        type="button"
                                                        onClick={() => router.visit(`/super/container/yard/block/${encodeURIComponent(b.key)}`)}
                                                        className={`btn btn-sm d-inline-flex align-items-center gap-2 rounded-3 fs-xs fw-bold border ${
                                                            isFullCategory ? 'surface-soft-cyan text-primary border-info-subtle' : 'surface-soft-amber text-warning border-warning-subtle'
                                                        }`}
                                                    >
                                                        <span>Detail &amp; 4-Tier Matrix</span>
                                                        <i className="fa-solid fa-arrow-right fs-2xs" aria-hidden="true"></i>
                                                    </button>
                                                    <div className="d-flex align-items-center gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => setBlockModalState({ open: true, block: b })}
                                                            className="btn btn-sm btn-link text-body-secondary p-2 text-decoration-none"
                                                            title={`Pengaturan Blok ${b.code}`}
                                                        >
                                                            <i className="fa-solid fa-sliders fs-xs" aria-hidden="true"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => openBlockPlotModal(b)}
                                                            className="btn btn-sm btn-link text-indigo p-2 text-decoration-none"
                                                            title={`Plot Kapal ${b.code}`}
                                                        >
                                                            <i className="fa-solid fa-ship fs-xs" aria-hidden="true"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setFifoModalState({ open: true, block: b })}
                                                            className="btn btn-sm btn-link text-success p-2 text-decoration-none"
                                                            title={`Setelan FIFO ${b.code}`}
                                                        >
                                                            <i className="fa-solid fa-gear fs-xs" aria-hidden="true"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => window.open(b.route_link || `/block/${b.key}`, '_blank', 'noopener,noreferrer')}
                                                            className="btn btn-sm btn-link text-body-secondary p-2 text-decoration-none"
                                                            title="Buka Denah Visual 2D"
                                                        >
                                                            <i className="fa-solid fa-arrow-up-right-from-square fs-xs" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>

                        {/* Realtime Yard Positions DataTable */}
                        <div ref={tableRef} className="bg-body rounded-4 shadow-sm border border-secondary-subtle overflow-hidden">
                            <div className="border-bottom border-secondary-subtle px-3 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div className="d-flex align-items-center gap-2 fw-bold fs-sm text-warning">
                                    <i className="fa-solid fa-border-all" aria-hidden="true"></i>
                                    <span>Daftar Penempatan Aktif Seluruh Kontainer di Yard</span>
                                    <span className="badge rounded-pill surface-soft-amber text-warning font-monospace">
                                        {filteredContainers.length}
                                    </span>
                                </div>
                                <span className="fs-xs text-body-secondary">Stacking Monitor (Tier 1 s/d Tier 4)</span>
                            </div>

                            <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
                                <div className="row g-2 align-items-center">
                                    <div className="col-12 col-lg-4">
                                        <div className="input-group input-group-sm">
                                            <span className="input-group-text bg-body">
                                                <i className="fa-solid fa-magnifying-glass text-body-secondary" aria-hidden="true"></i>
                                            </span>
                                            <input
                                                type="text"
                                                value={searchQuery}
                                                onChange={(e) => {
                                                    setSearchQuery(e.target.value);
                                                    setCurrentPage(1);
                                                }}
                                                placeholder="Cari No Kontainer, Blok, Slot, Row, Kapal..."
                                                className="form-control bg-body"
                                            />
                                            {searchQuery && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setSearchQuery('');
                                                        setCurrentPage(1);
                                                    }}
                                                    className="btn btn-outline-secondary"
                                                    title="Hapus Pencarian"
                                                >
                                                    <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                                </button>
                                            )}
                                        </div>
                                    </div>
                                    <div className="col-6 col-md-3 col-lg-2">
                                        <select
                                            value={filterDepo}
                                            onChange={(e) => {
                                                setFilterDepo(e.target.value);
                                                setCurrentPage(1);
                                            }}
                                            className="form-select form-select-sm bg-body"
                                        >
                                            <option value="">Semua Depo</option>
                                            {depoOptions.map((d) => (
                                                <option key={d} value={d}>{d}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="col-6 col-md-3 col-lg-2">
                                        <select
                                            value={filterBlock}
                                            onChange={(e) => {
                                                setFilterBlock(e.target.value);
                                                setCurrentPage(1);
                                            }}
                                            className="form-select form-select-sm bg-body"
                                        >
                                            <option value="">Semua Blok</option>
                                            {blocksList.map((b) => (
                                                <option key={b.key} value={b.key}>{b.code}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="col-6 col-md-3 col-lg-2">
                                        <select
                                            value={filterCustomer}
                                            onChange={(e) => {
                                                setFilterCustomer(e.target.value);
                                                setCurrentPage(1);
                                            }}
                                            className="form-select form-select-sm bg-body"
                                        >
                                            <option value="">Semua Customer</option>
                                            {customersList.map((cust) => (
                                                <option key={cust} value={cust}>{cust}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="col-6 col-md-3 col-lg-2">
                                        <button
                                            type="button"
                                            onClick={resetYardFilters}
                                            className="btn btn-sm btn-outline-secondary w-100 d-inline-flex align-items-center justify-content-center gap-1"
                                        >
                                            <i className="fa-solid fa-arrow-rotate-left fs-2xs" aria-hidden="true"></i>
                                            <span>Reset Filter</span>
                                        </button>
                                    </div>
                                </div>
                                {filterStatus && (
                                    <div className="mt-2 d-flex align-items-center gap-2 fs-xs">
                                        <span className="text-body-secondary">Filter Status Aktif:</span>
                                        <span className="badge bg-primary text-white">{filterStatus}</span>
                                        <button
                                            type="button"
                                            onClick={() => setFilterStatus('')}
                                            className="btn btn-link btn-sm p-0 fs-xs text-danger text-decoration-none"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                )}
                            </div>

                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary text-uppercase fs-2xs">
                                        <tr>
                                            <th className="ps-3">No</th>
                                            <th
                                                className="cursor-pointer user-select-none"
                                                onClick={() => setSortAsc((s) => !s)}
                                            >
                                                No Kontainer{' '}
                                                <i className={`fa-solid ${sortAsc ? 'fa-sort-up' : 'fa-sort-down'} ms-1`} aria-hidden="true"></i>
                                            </th>
                                            <th>Ukuran / Tipe</th>
                                            <th>Depo &amp; Blok</th>
                                            <th>Slot / Row / Tier</th>
                                            <th>Customer</th>
                                            <th>Vessel</th>
                                            <th>Status</th>
                                            <th>Waktu Masuk</th>
                                            <th className="text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {pagedContainers.length === 0 ? (
                                            <tr>
                                                <td colSpan={10} className="py-4 text-center text-body-secondary">
                                                    Tidak ada data kontainer yang sesuai dengan kriteria filter.
                                                </td>
                                            </tr>
                                        ) : (
                                            pagedContainers.map((item, idx) => {
                                                const rowNo = (safePage - 1) * pageSize + idx + 1;
                                                const isDepoA = item.depo === 'Depo A';
                                                const statusBadge =
                                                    item.status === 'Available'
                                                        ? 'surface-soft-emerald text-success border-success-subtle'
                                                        : item.status === 'Full / Loaded'
                                                          ? 'surface-soft-cyan text-primary border-info-subtle'
                                                          : item.status === 'Under Repair'
                                                            ? 'surface-soft-rose text-danger border-danger-subtle'
                                                            : 'bg-body-tertiary text-body-secondary border-secondary-subtle';

                                                return (
                                                    <tr key={item.id}>
                                                        <td className="ps-3 font-monospace text-body-secondary">{rowNo}</td>
                                                        <td className="fw-bold font-monospace text-body">{item.container_number}</td>
                                                        <td>
                                                            <div className="fw-semibold text-body">{item.size_name}</div>
                                                            <div className="fs-2xs text-body-secondary">{item.type_code}</div>
                                                        </td>
                                                        <td>
                                                            <span className={`badge fs-2xs ${isDepoA ? 'surface-soft-amber text-warning' : 'surface-soft-cyan text-primary'}`}>
                                                                {item.depo}
                                                            </span>
                                                            <div className="font-monospace fw-semibold text-body-secondary mt-1">{item.blok}</div>
                                                        </td>
                                                        <td>
                                                            <div className="font-monospace fw-semibold text-body">S{item.slot} / R{item.row}</div>
                                                            <span className="badge surface-soft-indigo text-indigo fs-2xs">Tier {item.tier}</span>
                                                        </td>
                                                        <td className="text-body-secondary">{item.customer}</td>
                                                        <td className="text-body-secondary">
                                                            <i className="fa-solid fa-ship text-indigo me-1 fs-2xs" aria-hidden="true"></i>
                                                            {item.vessel}
                                                        </td>
                                                        <td>
                                                            <span className={`badge border rounded-pill fs-2xs ${statusBadge}`}>
                                                                {item.status}
                                                            </span>
                                                        </td>
                                                        <td className="text-body-secondary text-nowrap">{item.jam_in_out}</td>
                                                        <td className="text-center pe-3">
                                                            <div className="d-inline-flex align-items-center gap-1">
                                                                <button
                                                                    type="button"
                                                                    onClick={() => router.visit(item.edit_yard_url)}
                                                                    className="btn btn-sm btn-link text-warning p-1"
                                                                    title="Pindahkan Posisi Yard"
                                                                >
                                                                    <i className="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => router.visit(item.edit_url)}
                                                                    className="btn btn-sm btn-link text-indigo p-1"
                                                                    title="Edit Kontainer"
                                                                >
                                                                    <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        )}
                                    </tbody>
                                </table>
                            </div>

                            <div className="p-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                                <div>
                                    {filteredContainers.length === 0
                                        ? 'Tidak ada kontainer yang sesuai filter.'
                                        : `Menampilkan ${(safePage - 1) * pageSize + 1} s/d ${Math.min(safePage * pageSize, filteredContainers.length)} dari ${filteredContainers.length} kontainer aktif di yard`}
                                </div>
                                {totalPages > 1 && (
                                    <TablePagination
                                        currentPage={safePage}
                                        totalPages={totalPages}
                                        onPageChange={setCurrentPage}
                                    />
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {/* ===================================================== */}
                {/* TAB 2: RECORD PLOT BONGKARAN KAPAL TIAP BLOK          */}
                {/* ===================================================== */}
                {activeTab === 'plots' && (
                    <div className="bs-stack-4">
                        <div className="row g-3">
                            {[
                                { label: 'Total Plot Kapal', val: plotStats.total, cls: 'text-body', box: 'surface-soft-indigo text-indigo', icon: 'fa-ship' },
                                { label: 'Bongkaran Aktif', val: plotStats.active, cls: 'text-success', box: 'surface-soft-emerald text-success', icon: 'fa-circle-play' },
                                { label: 'Rencana Sandar', val: plotStats.planning, cls: 'text-warning', box: 'surface-soft-amber text-warning', icon: 'fa-calendar-check' },
                                { label: 'Selesai Bongkar', val: plotStats.completed, cls: 'text-body-secondary', box: 'bg-body-tertiary text-body-secondary', icon: 'fa-check-double' },
                            ].map((kpi) => (
                                <div key={kpi.label} className="col-6 col-lg-3">
                                    <div className="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
                                        <div>
                                            <span className="fs-2xs fw-semibold text-body-secondary text-uppercase d-block">{kpi.label}</span>
                                            <span className={`fs-3 fw-bold ${kpi.cls}`}>{kpi.val}</span>
                                        </div>
                                        <div className={`w-10 h-10 rounded-3 d-flex align-items-center justify-content-center fs-5 ${kpi.box}`}>
                                            <i className={`fa-solid ${kpi.icon}`} aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>

                        <div className="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm bs-stack-3">
                            <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                                <div>
                                    <h2 className="fs-5 fw-bold text-body mb-0 d-flex align-items-center gap-2">
                                        <i className="fa-solid fa-clipboard-list text-indigo" aria-hidden="true"></i>
                                        <span>Daftar Record Plotting Bongkaran Kapal Tiap Blok</span>
                                    </h2>
                                    <p className="fs-xs text-body-secondary mb-0 mt-1">
                                        Kelola data segregasi shipment kapal sandar, pantau kuota, dan ubah status.
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => setPlotModalState({ open: true, mode: 'create', plot: null, blockId: null })}
                                    className="btn btn-sm btn-indigo text-white fw-bold px-3 py-2 flex-shrink-0"
                                >
                                    <i className="fa-solid fa-plus me-1" aria-hidden="true"></i> Tambah Plot Kapal Baru
                                </button>
                            </div>

                            <div className="row g-2 pt-2 border-top border-secondary-subtle">
                                <div className="col-12 col-md-5">
                                    <div className="input-group input-group-sm">
                                        <span className="input-group-text bg-body">
                                            <i className="fa-solid fa-magnifying-glass text-body-secondary" aria-hidden="true"></i>
                                        </span>
                                        <input
                                            type="text"
                                            value={plotSearch}
                                            onChange={(e) => setPlotSearch(e.target.value)}
                                            placeholder="Cari nama kapal, voyage, B/L, blok..."
                                            className="form-control bg-body"
                                        />
                                        {plotSearch && (
                                            <button type="button" onClick={() => setPlotSearch('')} className="btn btn-outline-secondary">
                                                <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                            </button>
                                        )}
                                    </div>
                                </div>
                                <div className="col-6 col-md-4">
                                    <select
                                        value={plotFilterBlock}
                                        onChange={(e) => setPlotFilterBlock(e.target.value)}
                                        className="form-select form-select-sm bg-body"
                                    >
                                        <option value="all">Semua Blok Depo</option>
                                        {blocksList.map((blk) => (
                                            <option key={blk.key} value={blk.key}>Blok {blk.key} ({blk.yard_name})</option>
                                        ))}
                                    </select>
                                </div>
                                <div className="col-6 col-md-3">
                                    <select
                                        value={plotFilterStatus}
                                        onChange={(e) => setPlotFilterStatus(e.target.value)}
                                        className="form-select form-select-sm bg-body"
                                    >
                                        <option value="all">Semua Status Plot</option>
                                        <option value="Active">Active</option>
                                        <option value="Planning">Planning</option>
                                        <option value="Completed">Completed</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary text-uppercase fs-2xs">
                                        <tr>
                                            <th className="ps-3">Blok &amp; Lokasi</th>
                                            <th>Vessel / Nama Kapal</th>
                                            <th>Voyage &amp; B/L</th>
                                            <th>Tgl Bongkaran</th>
                                            <th>Alokasi Slot</th>
                                            <th>Realisasi Kuota</th>
                                            <th className="text-center">Status</th>
                                            <th>Catatan</th>
                                            <th className="text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {filteredPlots.length === 0 ? (
                                            <tr>
                                                <td colSpan={9} className="py-4 text-center text-body-secondary">
                                                    Belum ada record plot kapal yang sesuai.
                                                </td>
                                            </tr>
                                        ) : (
                                            filteredPlots.map((plot) => {
                                                const pct = plot.target_teus > 0 ? Math.min(100, Math.round((plot.current_teus / plot.target_teus) * 100)) : 0;
                                                return (
                                                    <tr key={plot.id}>
                                                        <td className="ps-3">
                                                            <Link
                                                                href={`/super/container/yard/block/${encodeURIComponent(plot.block_code || 'A')}`}
                                                                className="fw-bold text-body text-decoration-none d-inline-flex align-items-center gap-2"
                                                            >
                                                                <span className="badge surface-soft-amber text-warning border border-warning-subtle">{plot.block_code}</span>
                                                                <span>Blok {plot.block_code}</span>
                                                            </Link>
                                                            <div className="fs-2xs text-body-secondary">{plot.yard_name}</div>
                                                        </td>
                                                        <td className="fw-bold text-body">
                                                            <i className="fa-solid fa-ship text-indigo me-2" aria-hidden="true"></i>
                                                            {plot.vessel_name}
                                                        </td>
                                                        <td className="font-monospace fs-2xs">
                                                            <div className="fw-semibold text-body">{plot.voyage_number || '-'}</div>
                                                            <div className="text-body-secondary">{plot.shipment_number || '-'}</div>
                                                        </td>
                                                        <td className="text-nowrap">
                                                            <div className="fw-semibold text-body">{plot.discharge_date_formatted}</div>
                                                            <div className="fs-2xs text-body-secondary">{plot.discharge_date_diff}</div>
                                                        </td>
                                                        <td>
                                                            <span className="badge bg-body-tertiary text-body border border-secondary-subtle">
                                                                {plot.assigned_slots || 'Semua Slot'}
                                                            </span>
                                                        </td>
                                                        <td style={{ minWidth: '130px' }}>
                                                            <div className="d-flex justify-content-between fs-2xs fw-bold mb-1">
                                                                <span className="font-monospace">{plot.current_teus}/{plot.target_teus}</span>
                                                                <span className="text-indigo">{pct}%</span>
                                                            </div>
                                                            <div className="w-100 bg-body-tertiary rounded-pill h-1.5 overflow-hidden">
                                                                <div className="btn-indigo h-1.5 rounded-pill" style={{ width: `${pct}%` }}></div>
                                                            </div>
                                                        </td>
                                                        <td className="text-center">
                                                            <span
                                                                className={`badge rounded-pill border fs-2xs ${
                                                                    plot.plot_status === 'Active'
                                                                        ? 'surface-soft-emerald text-success border-success-subtle'
                                                                        : plot.plot_status === 'Planning'
                                                                          ? 'surface-soft-amber text-warning border-warning-subtle'
                                                                          : 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                                                                }`}
                                                            >
                                                                {plot.plot_status}
                                                            </span>
                                                        </td>
                                                        <td className="text-body-secondary fs-2xs" style={{ maxWidth: '220px' }}>
                                                            <div className="text-truncate" title={plot.notes}>{plot.notes || '-'}</div>
                                                        </td>
                                                        <td className="text-center text-nowrap pe-3">
                                                            <div className="d-inline-flex gap-1">
                                                                <button
                                                                    type="button"
                                                                    onClick={() => handleTogglePlotStatus(plot)}
                                                                    title={plot.plot_status === 'Active' ? 'Tandai Selesai' : 'Set Jadi Active'}
                                                                    className={`btn btn-sm p-1 px-2 ${plot.plot_status === 'Active' ? 'bg-body-tertiary text-body-secondary' : 'surface-soft-emerald text-success'}`}
                                                                >
                                                                    <i className={`fa-solid ${plot.plot_status === 'Active' ? 'fa-check' : 'fa-play'}`} aria-hidden="true"></i>
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => setPlotModalState({ open: true, mode: 'edit', plot, blockId: plot.container_block_id })}
                                                                    title="Edit Plot"
                                                                    className="btn btn-sm p-1 px-2 surface-soft-indigo text-indigo"
                                                                >
                                                                    <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => setDeletePlotState({ open: true, plot, blockCode: plot.block_code })}
                                                                    title="Hapus Plot"
                                                                    className="btn btn-sm p-1 px-2 surface-soft-rose text-danger"
                                                                >
                                                                    <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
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
                )}

                {/* ===================================================== */}
                {/* TAB 3: SETELAN & ATURAN FIFO TIAP BLOK                */}
                {/* ===================================================== */}
                {activeTab === 'fifo' && (
                    <div className="bs-stack-4">
                        <div className="bg-body rounded-4 p-3 border border-success-subtle shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                            <div className="d-flex align-items-start gap-3">
                                <div className="w-11 h-11 rounded-4 bg-success text-white d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                                    <i className="fa-solid fa-sliders" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <div className="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span className="badge bg-success text-white text-uppercase fs-2xs">SOP FIFO Yard Depo</span>
                                        <span className="fs-sm fw-bold text-body">Konfigurasi Aturan First-In First-Out per Blok Lapangan</span>
                                    </div>
                                    <p className="fs-xs text-body-secondary mb-0">
                                        Aktif/nonaktifkan FIFO per blok, atur mode aturan, prioritas antrean, strictness, dan batas toleransi buffer.
                                    </p>
                                </div>
                            </div>
                            <div className="d-flex align-items-center gap-3 bg-body-tertiary px-3 py-2 rounded-3 border border-success-subtle flex-shrink-0">
                                <div className="text-center">
                                    <span className="fs-2xs text-body-secondary text-uppercase d-block">FIFO Aktif</span>
                                    <strong className="fs-6 text-success">{fifoActiveCount} / {blocksList.length}</strong>
                                </div>
                                <div className="vr"></div>
                                <div className="text-center">
                                    <span className="fs-2xs text-body-secondary text-uppercase d-block">Mode STRICT</span>
                                    <strong className="fs-6 text-danger">{fifoStrictCount} Blok</strong>
                                </div>
                            </div>
                        </div>

                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2">
                                <div>
                                    <h3 className="fs-6 fw-bold text-body mb-0">
                                        <i className="fa-solid fa-layer-group text-success me-2" aria-hidden="true"></i>
                                        Tabel Setelan FIFO Blok Lapangan
                                    </h3>
                                </div>
                                <button
                                    type="button"
                                    onClick={handleResetFifoDefaults}
                                    className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary fw-semibold"
                                >
                                    <i className="fa-solid fa-rotate-left me-1" aria-hidden="true"></i> Reset ke SOP Standar
                                </button>
                            </div>

                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary text-uppercase fs-2xs">
                                        <tr>
                                            <th className="ps-3">Blok &amp; Depo</th>
                                            <th className="text-center">Status FIFO</th>
                                            <th>Mode Aturan</th>
                                            <th className="text-center">Prioritas</th>
                                            <th className="text-center">Strictness</th>
                                            <th className="text-center">Buffer</th>
                                            <th>Plot Aktif</th>
                                            <th className="text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {blocksList.map((b) => (
                                            <tr key={b.key}>
                                                <td className="ps-3">
                                                    <Link
                                                        href={`/super/container/yard/block/${encodeURIComponent(b.key)}`}
                                                        className="fw-bold text-body text-decoration-none d-inline-flex align-items-center gap-2"
                                                    >
                                                        <span className="badge surface-soft-amber text-warning border border-warning-subtle">{b.key}</span>
                                                        <span>{b.code}</span>
                                                    </Link>
                                                    <div className="fs-2xs text-body-secondary">{b.yard_name} • {b.category_type}</div>
                                                </td>
                                                <td className="text-center">
                                                    <div className="form-check form-switch d-inline-flex align-items-center gap-2 m-0">
                                                        <input
                                                            type="checkbox"
                                                            className="form-check-input cursor-pointer m-0"
                                                            checked={Boolean(b.is_fifo_active)}
                                                            onChange={() => handleToggleBlockFifo(b)}
                                                            title={b.is_fifo_active ? 'Nonaktifkan FIFO' : 'Aktifkan FIFO'}
                                                        />
                                                    </div>
                                                    <div className={`fs-2xs fw-bold mt-1 ${b.is_fifo_active ? 'text-success' : 'text-body-secondary'}`}>
                                                        {b.is_fifo_active ? 'AKTIF' : 'NONAKTIF'}
                                                    </div>
                                                </td>
                                                <td>
                                                    <span className="badge surface-soft-indigo text-indigo border border-primary-subtle fs-2xs">
                                                        {b.fifo_rule_mode || 'DISCHARGE_DATE'}
                                                    </span>
                                                </td>
                                                <td className="text-center">
                                                    <span className="badge surface-soft-amber text-warning border border-warning-subtle font-monospace fs-2xs">
                                                        Level {b.fifo_priority_level || 1}
                                                    </span>
                                                </td>
                                                <td className="text-center">
                                                    <span
                                                        className={`badge border fs-2xs ${
                                                            b.fifo_strictness === 'STRICT'
                                                                ? 'surface-soft-rose text-danger border-danger-subtle'
                                                                : 'surface-soft-amber text-warning border-warning-subtle'
                                                        }`}
                                                    >
                                                        {b.fifo_strictness || 'STRICT'}
                                                    </span>
                                                </td>
                                                <td className="text-center font-monospace fw-bold">{b.fifo_buffer_tolerance ?? 0} Box</td>
                                                <td>
                                                    {b.active_plot ? (
                                                        <div>
                                                            <strong className="text-body d-block">{b.active_plot.vessel_name}</strong>
                                                            <span className="fs-2xs text-body-secondary">{b.active_plot.discharge_date_formatted}</span>
                                                        </div>
                                                    ) : (
                                                        <span className="text-body-secondary fst-italic fs-2xs">- Belum ada plot -</span>
                                                    )}
                                                </td>
                                                <td className="text-center text-nowrap pe-3">
                                                    <div className="d-inline-flex gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => setFifoModalState({ open: true, block: b })}
                                                            className="btn btn-sm surface-soft-emerald text-success border border-success-subtle fw-bold"
                                                        >
                                                            <i className="fa-solid fa-sliders me-1" aria-hidden="true"></i>Atur FIFO
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(`/super/container/yard/block/${encodeURIComponent(b.key)}`)}
                                                            className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary"
                                                            title="Buka Denah Blok"
                                                        >
                                                            <i className="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {/* FIFO Vessels Table */}
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2">
                                <div>
                                    <h4 className="fs-sm fw-bold text-body mb-0">
                                        <i className="fa-solid fa-ship text-indigo me-2" aria-hidden="true"></i>
                                        Setelan Kapal yang Di-FIFO-kan Tiap Blok
                                    </h4>
                                    <p className="fs-2xs text-body-secondary mb-0 mt-1">
                                        Urutan FIFO terkecil diprioritaskan keluar terlebih dahulu.
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => setFifoVesselModalState({ open: true, item: null })}
                                    className="btn btn-sm btn-indigo text-white fw-bold px-3 flex-shrink-0"
                                >
                                    <i className="fa-solid fa-plus me-1" aria-hidden="true"></i> Tambah Kapal FIFO
                                </button>
                            </div>

                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary text-uppercase fs-2xs">
                                        <tr>
                                            <th className="ps-3 text-center">No</th>
                                            <th>Blok Yard</th>
                                            <th>Nama Kapal</th>
                                            <th>Voyage</th>
                                            <th className="text-center">Tgl Bongkaran</th>
                                            <th className="text-center">Urutan FIFO</th>
                                            <th className="text-center">Strictness</th>
                                            <th className="text-center">Status</th>
                                            <th>Catatan</th>
                                            <th className="text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {fifoVessels.length === 0 ? (
                                            <tr>
                                                <td colSpan={10} className="py-4 text-center text-body-secondary">
                                                    Belum ada setelan kapal yang di-FIFO-kan per blok.
                                                </td>
                                            </tr>
                                        ) : (
                                            fifoVessels.map((fv, idx) => (
                                                <tr key={fv.id} className={fv.is_active ? '' : 'opacity-50'}>
                                                    <td className="ps-3 text-center font-monospace text-body-secondary">{idx + 1}</td>
                                                    <td>
                                                        <span className="badge surface-soft-amber text-warning border border-warning-subtle me-1">{fv.block_code}</span>
                                                        <span className="fw-semibold text-body">{fv.block_name}</span>
                                                        <div className="fs-2xs text-body-secondary">{fv.yard_name}</div>
                                                    </td>
                                                    <td className="fw-bold text-body">
                                                        <i className="fa-solid fa-ship text-indigo me-2 fs-2xs" aria-hidden="true"></i>
                                                        {fv.vessel_name}
                                                    </td>
                                                    <td className="font-monospace text-body-secondary">{fv.voyage_number || '-'}</td>
                                                    <td className="text-center text-body-secondary text-nowrap">{fv.discharge_date_formatted}</td>
                                                    <td className="text-center">
                                                        <span className="badge surface-soft-amber text-warning border border-warning-subtle font-monospace">
                                                            #{fv.fifo_order}
                                                        </span>
                                                    </td>
                                                    <td className="text-center">
                                                        <span className={`badge border fs-2xs ${fv.strictness === 'STRICT' ? 'surface-soft-rose text-danger border-danger-subtle' : 'surface-soft-amber text-warning border-warning-subtle'}`}>
                                                            {fv.strictness}
                                                        </span>
                                                    </td>
                                                    <td className="text-center">
                                                        <button
                                                            type="button"
                                                            onClick={() => handleToggleFifoVessel(fv)}
                                                            className={`btn btn-sm rounded-pill fs-2xs fw-bold border px-2 py-1 ${
                                                                fv.is_active ? 'surface-soft-emerald text-success border-success-subtle' : 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                                                            }`}
                                                        >
                                                            {fv.is_active ? 'AKTIF' : 'NONAKTIF'}
                                                        </button>
                                                    </td>
                                                    <td className="fs-2xs text-body-secondary" style={{ maxWidth: '180px' }}>
                                                        <div className="text-truncate" title={fv.notes}>{fv.notes || '-'}</div>
                                                    </td>
                                                    <td className="text-center text-nowrap pe-3">
                                                        <div className="d-inline-flex gap-1">
                                                            <button
                                                                type="button"
                                                                onClick={() => setFifoVesselModalState({ open: true, item: fv })}
                                                                className="btn btn-sm p-1 px-2 surface-soft-indigo text-indigo"
                                                                title="Edit Kapal FIFO"
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => handleDeleteFifoVessel(fv)}
                                                                className="btn btn-sm p-1 px-2 surface-soft-rose text-danger"
                                                                title="Hapus Kapal FIFO"
                                                            >
                                                                <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                )}

                {/* ===================================================== */}
                {/* TAB 4: RIWAYAT AUDIT & LOG FIFO                       */}
                {/* ===================================================== */}
                {activeTab === 'logs' && (
                    <div className="bs-stack-3">
                        <div className="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2">
                            <div>
                                <h3 className="fs-6 fw-bold text-body mb-0">
                                    <i className="fa-solid fa-clock-rotate-left text-body-secondary me-2" aria-hidden="true"></i>
                                    Riwayat Audit Trail &amp; Log Perubahan FIFO &amp; Plot Kapal
                                </h3>
                                <p className="fs-xs text-body-secondary mb-0 mt-1">
                                    Mencatat pembuatan plot kapal, pembaruan status, penghapusan, dan perubahan aturan FIFO.
                                </p>
                            </div>
                            <span className="badge bg-body-tertiary text-body-secondary border border-secondary-subtle px-3 py-2">
                                <i className="fa-solid fa-shield-check text-success me-1" aria-hidden="true"></i> Recorded Permanently
                            </span>
                        </div>

                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary text-uppercase fs-2xs">
                                        <tr>
                                            <th className="ps-3">Waktu &amp; Tanggal (WIB)</th>
                                            <th>Aksi / Event</th>
                                            <th>Target Ref</th>
                                            <th>Uraian Catatan Log</th>
                                            <th className="pe-3">Depo / Kapal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {fifoLogs.length === 0 ? (
                                            <tr>
                                                <td colSpan={5} className="py-4 text-center text-body-secondary">
                                                    Belum ada catatan audit FIFO.
                                                </td>
                                            </tr>
                                        ) : (
                                            fifoLogs.map((log) => {
                                                const badge = getLogBadge(log.status);
                                                return (
                                                    <tr key={log.id}>
                                                        <td className="ps-3 text-nowrap font-monospace fs-2xs">
                                                            <div className="fw-bold text-body">{log.created_at_formatted}</div>
                                                            <div className="text-body-secondary">{log.created_at_diff}</div>
                                                        </td>
                                                        <td className="text-nowrap">
                                                            <span className={`badge border fs-2xs ${badge.cls}`}>
                                                                <i className={`fa-solid ${badge.icon} me-1`} aria-hidden="true"></i>
                                                                {log.status}
                                                            </span>
                                                        </td>
                                                        <td className="font-monospace fw-semibold text-body text-nowrap">{log.container_number || '-'}</td>
                                                        <td className="text-body-secondary">{log.catatan}</td>
                                                        <td className="pe-3 text-nowrap text-body-secondary fs-2xs">
                                                            <div>
                                                                <i className="fa-solid fa-warehouse me-1" aria-hidden="true"></i>
                                                                {log.depot || 'Yard CSS'}
                                                            </div>
                                                            {log.voyage && (
                                                                <div className="text-indigo fw-medium">
                                                                    <i className="fa-solid fa-ship me-1" aria-hidden="true"></i>
                                                                    {log.voyage}
                                                                </div>
                                                            )}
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
                )}
            </div>

            {/* Modals */}
            <YardSettingsModal
                isOpen={yardModalState.open}
                yard={yardModalState.yard}
                selectedBlockIds={yardModalState.blockIds}
                blocksList={blocksList}
                onClose={() => setYardModalState({ open: false, yard: null, blockIds: [] })}
            />

            <BlockSettingsModal
                isOpen={blockModalState.open}
                block={blockModalState.block}
                yards={yards}
                onClose={() => setBlockModalState({ open: false, block: null })}
            />

            <ShipmentPlotModal
                isOpen={plotModalState.open}
                mode={plotModalState.mode}
                plot={plotModalState.plot}
                defaultBlockId={plotModalState.blockId}
                blocksList={blocksList}
                vesselsList={mergedVesselNames}
                onClose={() => setPlotModalState({ open: false, mode: 'create', plot: null, blockId: null })}
                onRequestDelete={(p) => setDeletePlotState({ open: true, plot: p, blockCode: p?.block_code || '' })}
            />

            <DeletePlotModal
                isOpen={deletePlotState.open}
                plot={deletePlotState.plot}
                blockCode={deletePlotState.blockCode}
                onClose={() => setDeletePlotState({ open: false, plot: null, blockCode: '' })}
            />

            <FifoSettingsModal
                isOpen={fifoModalState.open}
                block={fifoModalState.block}
                onClose={() => setFifoModalState({ open: false, block: null })}
            />

            <FifoVesselModal
                isOpen={fifoVesselModalState.open}
                item={fifoVesselModalState.item}
                blocksList={blocksList}
                vesselNames={mergedVesselNames}
                onClose={() => setFifoVesselModalState({ open: false, item: null })}
            />
        </SuperLayout>
    );
}
