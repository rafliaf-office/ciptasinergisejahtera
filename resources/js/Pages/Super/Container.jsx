import React, { useState, useMemo, useEffect } from 'react';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import ContainerKpiCards from '../../Components/ContainerKpiCards';
import ReactHtmlMount from '../../Components/ReactHtmlMount';

export default function Container({
    title,
    htmlContent,
    mode = 'master',
    defaultTab = 'all',
    masterContainers = [],
    receivingRecords = [],
    deliveryRecords = [],
    categories = [],
    containerSizes = [],
    grades = [],
    customersData = [],
    kpi = {},
}) {
    if (htmlContent) {
        return (
            <SuperLayout
                title={
                    title ||
                    (mode === 'stock'
                        ? 'Stok Aktif Kontainer Depo | Super Admin'
                        : 'Master Kontainer | Super Admin - Cipta Sinergi Sejahtera')
                }
            >
                <ReactHtmlMount html={htmlContent} />
            </SuperLayout>
        );
    }
    const { csrf_token } = usePage().props;

    // Tab state: 'all' | 'active' | 'inactive'
    const [activeTab, setActiveTab] = useState(mode === 'stock' ? 'active' : defaultTab);
    const [searchQuery, setSearchQuery] = useState('');
    const [filterOwnership, setFilterOwnership] = useState('');
    const [filterType, setFilterType] = useState('');
    const [filterCategory, setFilterCategory] = useState('');
    const [filterStatus, setFilterStatus] = useState('');
    const [sortColumn, setSortColumn] = useState('container_number');
    const [sortDirection, setSortDirection] = useState('asc');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [selectedIds, setSelectedIds] = useState([]);

    // Modals
    const [importMasterOpen, setImportMasterOpen] = useState(false);
    const [importMovementOpen, setImportMovementOpen] = useState(false);
    const [batchEditOpen, setBatchEditOpen] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState(null);

    useEffect(() => {
        try {
            const savedStatus = sessionStorage.getItem('container_filter_status');
            if (savedStatus) {
                sessionStorage.removeItem('container_filter_status');
                if (savedStatus === 'Aktif') {
                    setActiveTab('active');
                }
            }
        } catch (e) {}
    }, []);

    // Quick badge counts
    const counts = useMemo(() => {
        const activeCy = masterContainers.filter((c) => c.cy === 'active').length;
        const inactiveCy = masterContainers.filter((c) => c.cy === 'inactive').length;
        const loaded = masterContainers.filter((c) =>
            ['Full / Loaded', 'stuffing', 'Full', 'full', 'Muatan', 'Loaded'].includes(c.status || '')
        ).length;
        const empty = masterContainers.filter((c) =>
            ['Empty', 'stripping', 'empty', 'Kosong'].includes(c.status || '')
        ).length;
        const repair = masterContainers.filter((c) =>
            ['Under Repair', 'repair', 'Rusak', 'Perbaikan'].includes(c.status || '')
        ).length;
        return { activeCy, inactiveCy, loaded, empty, repair };
    }, [masterContainers]);

    const distinctOwnerships = useMemo(() => {
        const set = new Set();
        masterContainers.forEach((c) => {
            if (c.ownership) set.add(c.ownership);
        });
        return Array.from(set);
    }, [masterContainers]);

    // Filter & sort engine
    const filteredContainers = useMemo(() => {
        const q = searchQuery.toLowerCase().trim();
        const fOwner = filterOwnership.toLowerCase().trim();
        const fType = filterType.toLowerCase().trim();
        const fCat = String(filterCategory).toLowerCase().trim();
        const fStat = filterStatus.toLowerCase().trim();

        const list = masterContainers.filter((item) => {
            // Tab filter
            if (activeTab === 'active' && item.cy !== 'active') return false;
            if (activeTab === 'inactive' && item.cy !== 'inactive') return false;

            // Search
            if (q) {
                const num = (item.container_number || '').toLowerCase();
                const cust = (item.customer || '').toLowerCase();
                const own = (item.ownership || '').toLowerCase();
                const tCode = (item.type_code || '').toLowerCase();
                if (!num.includes(q) && !cust.includes(q) && !own.includes(q) && !tCode.includes(q)) {
                    return false;
                }
            }

            // Ownership / Customer
            if (fOwner) {
                const matchOwner =
                    (item.ownership || '').toLowerCase() === fOwner ||
                    (item.customer || '').toLowerCase().includes(fOwner);
                if (!matchOwner) return false;
            }

            // Size / Type
            if (fType) {
                const matchTypeCode = (item.type_code || '').toLowerCase() === fType;
                const matchSize = (item.size || '').toLowerCase() === fType;
                const matchSizeId = String(item.container_size_id || '') === fType;
                if (!matchTypeCode && !matchSize && !matchSizeId) return false;
            }

            // Category
            if (fCat) {
                const itemCatId = String(item.container_category_id || '').toLowerCase().trim();
                const itemCatName = String(item.category_name || item.kepemilikan || '').toLowerCase().trim();
                const itemCatCode = String(item.category_code || '').toLowerCase().trim();
                if (itemCatId !== fCat && itemCatName !== fCat && itemCatCode !== fCat) return false;
            }

            // Status
            if (fStat) {
                const cCond = (item.condition || '').toLowerCase();
                const cStat = (item.status || '').toLowerCase();
                if (fStat === 'aktif') {
                    if (item.cy !== 'active') return false;
                } else if (fStat === 'tidak aktif') {
                    if (item.cy !== 'inactive') return false;
                } else if (fStat === 'depot out') {
                    if (
                        item.cy !== 'inactive' &&
                        cCond !== 'depot out' &&
                        !cStat.includes('depot out') &&
                        !cStat.includes('out')
                    )
                        return false;
                } else if (fStat === 'available') {
                    if (cCond !== 'available' && !cStat.includes('available')) return false;
                } else if (fStat === 'stuffing' || fStat === 'full / loaded' || fStat === 'full') {
                    if (
                        cCond !== 'stuffing' &&
                        !cStat.includes('full') &&
                        !cStat.includes('stuffing') &&
                        !cStat.includes('load')
                    )
                        return false;
                } else if (fStat === 'stripping' || fStat === 'empty') {
                    if (cCond !== 'stripping' && !cStat.includes('empty') && !cStat.includes('stripping'))
                        return false;
                } else if (!cCond.includes(fStat) && !cStat.includes(fStat)) {
                    return false;
                }
            }

            return true;
        });

        const dir = sortDirection === 'asc' ? 1 : -1;
        return [...list].sort((a, b) => {
            let valA = a[sortColumn] ?? '';
            let valB = b[sortColumn] ?? '';
            if (typeof valA === 'string') valA = valA.toLowerCase();
            if (typeof valB === 'string') valB = valB.toLowerCase();
            if (valA < valB) return -1 * dir;
            if (valA > valB) return 1 * dir;
            return 0;
        });
    }, [
        masterContainers,
        activeTab,
        searchQuery,
        filterOwnership,
        filterType,
        filterCategory,
        filterStatus,
        sortColumn,
        sortDirection,
    ]);

    const totalPages = Math.max(1, Math.ceil(filteredContainers.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIndex = (safePage - 1) * pageSize;
    const currentSlice = filteredContainers.slice(startIndex, startIndex + pageSize);

    const handleSort = (col) => {
        if (sortColumn === col) {
            setSortDirection((d) => (d === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortColumn(col);
            setSortDirection('asc');
        }
    };

    const resetAllFilters = () => {
        setSearchQuery('');
        setFilterOwnership('');
        setFilterType('');
        setFilterCategory('');
        setFilterStatus('');
        setCurrentPage(1);
    };

    const toggleSelectAll = (checked) => {
        const sliceIds = currentSlice.map((i) => String(i.id));
        if (checked) {
            setSelectedIds((prev) => Array.from(new Set([...prev, ...sliceIds])));
        } else {
            setSelectedIds((prev) => prev.filter((id) => !sliceIds.includes(id)));
        }
    };

    const toggleSelectItem = (id, checked) => {
        const strId = String(id);
        if (checked) {
            setSelectedIds((prev) => (prev.includes(strId) ? prev : [...prev, strId]));
        } else {
            setSelectedIds((prev) => prev.filter((item) => item !== strId));
        }
    };

    const renderStatusBadge = (item) => {
        const cond = (item.condition || '').toLowerCase().trim();
        const rawStat = (item.status || '').toLowerCase().trim();
        const isDepotOut =
            cond === 'depot out' ||
            cond === 'out' ||
            item.cy === 'inactive' ||
            rawStat === 'depot out' ||
            rawStat === 'out' ||
            rawStat === 'tidak aktif';

        let condLabel = 'Available';
        let condClass = 'border-success-subtle text-success surface-soft-emerald';

        if (isDepotOut) {
            condLabel = 'Depot Out';
            condClass = 'border-primary-subtle text-indigo surface-soft-indigo';
        } else if (
            cond === 'stuffing' ||
            (!cond && (rawStat.includes('stuffing') || rawStat.includes('full') || rawStat.includes('load')))
        ) {
            condLabel = 'Stuffing';
            condClass = 'border-warning-subtle text-warning surface-soft-amber';
        } else if (
            cond === 'stripping' ||
            (!cond && (rawStat.includes('stripping') || rawStat.includes('empty')))
        ) {
            condLabel = 'Stripping';
            condClass = 'border-warning-subtle text-warning surface-soft-amber';
        } else if (cond.includes('repair') || rawStat.includes('repair')) {
            condLabel = 'Under Repair';
            condClass = 'border-danger-subtle text-danger surface-soft-rose';
        }

        const daysNum =
            item.dwell_days_num !== undefined && item.dwell_days_num !== null
                ? parseInt(item.dwell_days_num, 10)
                : parseInt(String(item.dwell_days || '').replace(/\D+/g, ''), 10) || 0;

        let daysClass = 'border-secondary-subtle text-body-secondary bg-body-tertiary';
        if (daysNum >= 10) {
            daysClass = 'border-danger-subtle text-danger surface-soft-rose';
        } else if (daysNum >= 5) {
            daysClass = 'border-warning-subtle text-warning surface-soft-amber';
        }

        return (
            <div className="d-inline-flex align-items-center gap-2 flex-wrap">
                <span className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-medium border ${condClass}`}>
                    {condLabel}
                </span>
                <span
                    className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-medium border ${daysClass} font-monospace`}
                >
                    {item.dwell_days || `${daysNum} hari`}
                </span>
            </div>
        );
    };

    const handleConfirmDelete = (e) => {
        e.preventDefault();
        if (!deleteTarget) return;
        router.delete(`/super/container/${deleteTarget.id}`, {
            onFinish: () => setDeleteTarget(null),
        });
    };

    return (
        <SuperLayout
            title={
                title ||
                (mode === 'stock'
                    ? 'Stok Aktif Kontainer Depo | Super Admin'
                    : 'Master Kontainer | Super Admin - Cipta Sinergi Sejahtera')
            }
        >
            <div className="bs-stack-4">

                {/* 1. Header Page Title */}
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div>
                        <h1 className="fs-3 fw-bold text-body">
                            {mode === 'stock' ? 'Stok Kontainer Aktif di Yard' : 'Master - Kontainer'}
                        </h1>
                        <p className="fs-xs text-body-secondary mt-1">
                            Kelola data fisik kontainer, tipe kontainer, status ownership, dan lokasi depot yard.
                        </p>
                    </div>

                    {/* Quick Action Buttons */}
                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => setImportMasterOpen(true)}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-warning surface-soft-amber border-warning-subtle rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-box-archive text-warning" aria-hidden="true"></i>
                            <span>Import Data Container</span>
                        </button>

                        <a
                            href="/super/container/movement/import"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-indigo surface-soft-indigo border-primary-subtle rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-right-left text-indigo" aria-hidden="true"></i>
                            <span>Import Receiving & Delivery</span>
                        </a>

                        <a
                            href="/super/container/template"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-download text-warning" aria-hidden="true"></i>
                            <span>Template Master</span>
                        </a>

                        <a
                            href="/super/container/movement/template"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-indigo bg-body border-primary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-file-arrow-down text-indigo" aria-hidden="true"></i>
                            <span>Template Rec/Del</span>
                        </a>

                        <a
                            href="/super/container/export"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-file-excel text-success" aria-hidden="true"></i>
                            <span>Export Excel</span>
                        </a>
                    </div>
                </div>

                {/* 2. KPI Metrics Summary Cards */}
                <ContainerKpiCards
                    kpi={kpi}
                    masterContainersCount={masterContainers.length}
                    receivingCount={receivingRecords.length}
                    deliveryCount={deliveryRecords.length}
                />

                {/* 3. Status Filter Quick Badges */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
                    <button
                        type="button"
                        onClick={() => {
                            setActiveTab('active');
                            setFilterStatus('Aktif');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-success-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-success">CY Aktif (Di Yard)</span>
                            <span className="w-2 h-2 rounded-pill bg-success text-white"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {counts.activeCy}
                            </span>
                            <span className="fs-xs text-body-secondary">Unit</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setActiveTab('inactive');
                            setFilterStatus('Tidak Aktif');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-body-secondary">CY Tidak Aktif (Out)</span>
                            <span className="w-2 h-2 rounded-pill bg-secondary"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {counts.inactiveCy}
                            </span>
                            <span className="fs-xs text-body-secondary">Unit</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setFilterStatus('Stuffing');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-info-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-primary">Full / Loaded (Muatan)</span>
                            <span className="w-2 h-2 rounded-pill bg-primary text-white"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {counts.loaded}
                            </span>
                            <span className="fs-xs text-body-secondary">Unit</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setFilterStatus('Stripping');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-body-secondary">Empty (Kosong)</span>
                            <span className="w-2 h-2 rounded-pill bg-secondary"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {counts.empty}
                            </span>
                            <span className="fs-xs text-body-secondary">Unit</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setFilterStatus('Under Repair');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-danger-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-danger">Under Repair (Perbaikan)</span>
                            <span className="w-2 h-2 rounded-pill bg-danger text-white"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {counts.repair}
                            </span>
                            <span className="fs-xs text-body-secondary">Unit</span>
                        </div>
                    </button>
                </div>

                {/* 4. Main Data Table Card Container */}
                <div className="bg-body rounded-3 border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Tab Bar */}
                    <div className="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
                        <div className="d-flex align-items-center gap-2 gap-sm-4 -mb-px">
                            <button
                                type="button"
                                onClick={() => {
                                    setActiveTab('all');
                                    setCurrentPage(1);
                                }}
                                className={`pb-3 px-2 border-b-2 fs-sm d-flex align-items-center gap-2 cursor-pointer ${
                                    activeTab === 'all'
                                        ? 'border-warning-subtle fw-bold text-warning'
                                        : 'border-transparent fw-semibold text-body-secondary'
                                }`}
                            >
                                <span>Semua Kontainer</span>
                                <span className="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-semibold font-monospace">
                                    {masterContainers.length}
                                </span>
                            </button>

                            <button
                                type="button"
                                onClick={() => {
                                    setActiveTab('active');
                                    setCurrentPage(1);
                                }}
                                className={`pb-3 px-2 border-b-2 fs-sm d-flex align-items-center gap-2 cursor-pointer ${
                                    activeTab === 'active'
                                        ? 'border-success-subtle fw-bold text-success'
                                        : 'border-transparent fw-semibold text-body-secondary'
                                }`}
                            >
                                <span className="d-flex align-items-center gap-2">
                                    <span className="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                                    Stok Aktif Yard
                                </span>
                                <span className="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-semibold font-monospace">
                                    {counts.activeCy}
                                </span>
                            </button>

                            <button
                                type="button"
                                onClick={() => {
                                    setActiveTab('inactive');
                                    setCurrentPage(1);
                                }}
                                className={`pb-3 px-2 border-b-2 fs-sm d-flex align-items-center gap-2 cursor-pointer ${
                                    activeTab === 'inactive'
                                        ? 'border-primary-subtle fw-bold text-indigo'
                                        : 'border-transparent fw-semibold text-body-secondary'
                                }`}
                            >
                                <span>Delivery (Out)</span>
                                <span className="px-2 py-1 fs-xs rounded-pill bg-body-tertiary text-body-secondary fw-semibold font-monospace">
                                    {counts.inactiveCy}
                                </span>
                            </button>
                        </div>

                        <div className="d-flex align-items-center gap-3 pb-3">
                            <button
                                type="button"
                                onClick={() => {
                                    if (selectedIds.length === 0) {
                                        setSelectedIds(filteredContainers.map((c) => String(c.id)));
                                    }
                                    setBatchEditOpen(true);
                                }}
                                className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-warning surface-soft-amber border-warning-subtle rounded-3 shadow-sm cursor-pointer"
                            >
                                <i className="fa-solid fa-pen-to-square text-warning" aria-hidden="true"></i>
                                <span>Edit Batch</span>
                                {selectedIds.length > 0 && (
                                    <span className="px-2 py-1 fs-xs rounded-pill bg-amber-200 text-warning fw-bold font-monospace">
                                        {selectedIds.length}
                                    </span>
                                )}
                            </button>

                            <div className="fs-xs text-body-secondary align-items-center gap-2 d-none d-sm-flex">
                                <span className="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                                <span>React 19 Engine</span>
                            </div>
                        </div>
                    </div>

                    {/* Filter Toolbar */}
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
                        <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                            <div className="bs-lg-col-span-2 position-relative">
                                <div className="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i className="fa-solid fa-magnifying-glass fs-xs" aria-hidden="true"></i>
                                </div>
                                <input autoComplete="off"
                                    type="text"
                                    value={searchQuery}
                                    onChange={(e) => {
                                        setSearchQuery(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    placeholder="Cari No Kontainer..."
                                    aria-label="Cari Nomor Kontainer"
                                    className="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400"
                                />
                            </div>

                            <div>
                                <select
                                    value={filterOwnership}
                                    onChange={(e) => {
                                        setFilterOwnership(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Customer"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Customer</option>
                                    {distinctOwnerships.map((own) => (
                                        <option key={own} value={own}>
                                            {own}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <select
                                    value={filterType}
                                    onChange={(e) => {
                                        setFilterType(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Tipe Kontainer"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Tipe</option>
                                    {containerSizes.map((sz) => (
                                        <option key={sz.code || sz.id} value={sz.code}>
                                            {sz.code} - {sz.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <select
                                    value={filterCategory}
                                    onChange={(e) => {
                                        setFilterCategory(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Kategori Kontainer"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Kategori</option>
                                    {categories.map((cat) => (
                                        <option
                                            key={cat.container_category_id || cat.id}
                                            value={cat.container_category_id || cat.id}
                                        >
                                            {cat.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="d-flex align-items-center gap-2">
                                <select
                                    value={filterStatus}
                                    onChange={(e) => {
                                        setFilterStatus(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Status Kontainer"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Status</option>
                                    <option value="Available">Available</option>
                                    <option value="Stuffing">Stuffing</option>
                                    <option value="Stripping">Stripping</option>
                                    <option value="Depot Out">Depot Out</option>
                                    <option value="Under Repair">Under Repair</option>
                                    <option value="Aktif">Aktif (CY Active)</option>
                                    <option value="Tidak Aktif">Tidak Aktif (CY Inactive)</option>
                                </select>

                                <button
                                    type="button"
                                    onClick={resetAllFilters}
                                    className="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer flex-shrink-0"
                                    title="Reset Filter"
                                    aria-label="Reset semua filter"
                                >
                                    <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Table Container */}
                    <div
                        tabIndex={0}
                        role="region"
                        aria-label="Tabel Master dan Stok Kontainer"
                        className="overflow-x-auto min-h-[320px] position-relative"
                    >
                        <table className="w-100 text-start border-collapse min-w-[1050px]">
                            <thead className="sticky-top top-0 z-10">
                                <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary user-select-none">
                                    <th scope="col" className="py-3 ps-3 pe-2 w-10 text-center">
                                        <input
                                            type="checkbox"
                                            checked={
                                                currentSlice.length > 0 &&
                                                currentSlice.every((i) => selectedIds.includes(String(i.id)))
                                            }
                                            onChange={(e) => toggleSelectAll(e.target.checked)}
                                            aria-label="Pilih semua kontainer di halaman ini"
                                            className="border w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer"
                                        />
                                    </th>
                                    {[
                                        { key: 'container_number', label: 'No Kontainer' },
                                        { key: 'type_code', label: 'Kode Tipe Kontainer' },
                                        { key: 'ownership', label: 'Customer' },
                                        { key: 'ownership_name', label: 'Ownership' },
                                        { key: 'nilai', label: 'Grade' },
                                        { key: 'kepemilikan', label: 'Kepemilikan' },
                                        { key: 'status', label: 'Status Kontainer' },
                                    ].map((col) => (
                                        <th
                                            key={col.key}
                                            scope="col"
                                            onClick={() => handleSort(col.key)}
                                            className="px-3 py-3 text-start cursor-pointer"
                                        >
                                            <div className="d-flex align-items-center gap-2">
                                                <span>{col.label}</span>
                                                <i
                                                    className={`fa-solid ${
                                                        sortColumn === col.key
                                                            ? sortDirection === 'asc'
                                                                ? 'fa-sort-up text-warning'
                                                                : 'fa-sort-down text-warning'
                                                            : 'fa-sort text-light'
                                                    } fs-2xs`}
                                                    aria-hidden="true"
                                                ></i>
                                            </div>
                                        </th>
                                    ))}
                                    <th scope="col" className="py-3 ps-3 pe-3 text-end w-24">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bs-divide-y bg-body fs-sm text-body-secondary">
                                {currentSlice.length > 0 ? (
                                    currentSlice.map((item) => {
                                        const custText = (
                                            item.customer_short_name ||
                                            item.customer ||
                                            item.ownership ||
                                            '-'
                                        ).trim();
                                        const ownName = (
                                            item.ownership_name ||
                                            item.container_ownership ||
                                            '-'
                                        ).trim();
                                        const kepVal = (item.category_name || item.kepemilikan || '-').trim();

                                        return (
                                            <tr
                                                key={item.id}
                                                className=""
                                            >
                                                <td className="text-nowrap py-3 ps-3 pe-2 text-center">
                                                    <input
                                                        type="checkbox"
                                                        checked={selectedIds.includes(String(item.id))}
                                                        onChange={(e) =>
                                                            toggleSelectItem(item.id, e.target.checked)
                                                        }
                                                        aria-label={`Pilih kontainer ${item.container_number}`}
                                                        className="border w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer"
                                                    />
                                                </td>

                                                <td className="text-nowrap py-3 ps-2 pe-3">
                                                    <a
                                                        href={
                                                            item.detail_url ||
                                                            `/super/container/${item.id}/detail`
                                                        }
                                                        className="font-monospace fw-bold fs-sm text-danger"
                                                    >
                                                        {item.container_number}
                                                    </a>
                                                </td>

                                                <td className="text-nowrap px-3 py-3 fs-xs text-body fw-medium">
                                                    {item.type_code || item.size || '-'}
                                                </td>

                                                <td className="text-nowrap px-3 py-3 fs-xs">
                                                    {custText && custText !== '-' ? (
                                                        <span className="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold bg-primary text-white shadow-sm">
                                                            {custText}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>

                                                <td className="text-nowrap px-3 py-3 fs-xs">
                                                    {ownName && ownName !== '-' ? (
                                                        <span className="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold border-primary-subtle text-indigo surface-soft-indigo">
                                                            {ownName}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>

                                                <td className="text-nowrap px-3 py-3 fs-xs">
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border-success-subtle">
                                                        {item.nilai || item.grade || 'A'}
                                                    </span>
                                                </td>

                                                <td className="text-nowrap px-3 py-3 fs-xs">
                                                    {kepVal && kepVal !== '-' ? (
                                                        <span className="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold btn-indigo text-white shadow-sm">
                                                            {kepVal}
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>

                                                <td className="text-nowrap px-3 py-3">
                                                    {renderStatusBadge(item)}
                                                </td>

                                                <td className="text-nowrap py-3 ps-3 pe-3 text-end">
                                                    <div className="d-flex align-items-center justify-content-end gap-2">
                                                        <a
                                                            href={
                                                                item.edit_url ||
                                                                `/super/container/${item.id}/edit`
                                                            }
                                                            className="p-1 text-body-secondary rounded-2"
                                                            title="Edit Kontainer"
                                                        >
                                                            <i
                                                                className="fa-solid fa-pen-to-square fs-xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </a>
                                                        <a
                                                            href={
                                                                item.edit_yard_url ||
                                                                `/super/container/${item.id}/edit-yard`
                                                            }
                                                            className="p-1 text-body-secondary rounded-2"
                                                            title="Edit Posisi Yard"
                                                        >
                                                            <i
                                                                className="fa-solid fa-arrows-up-down-left-right fs-xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </a>
                                                        <button
                                                            type="button"
                                                            onClick={() => setDeleteTarget(item)}
                                                            className="p-1 text-body-secondary rounded-2 cursor-pointer"
                                                            title="Hapus"
                                                            aria-label={`Hapus kontainer ${item.container_number}`}
                                                        >
                                                            <i
                                                                className="fa-solid fa-trash-can fs-xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan={9} className="p-0 text-body-secondary">
                                            <div className="table-empty-state">
                                                <div className="w-12 h-12 rounded-4 surface-soft-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning shadow-sm mb-3">
                                                    <i
                                                        className="fa-solid fa-magnifying-glass fs-5"
                                                        aria-hidden="true"
                                                    ></i>
                                                </div>
                                                <h4 className="fw-bold text-body fs-6 mb-1">
                                                    Tidak Ada Kontainer Ditemukan
                                                </h4>
                                                <p className="fs-xs text-body-secondary mb-0">
                                                    Coba sesuaikan kata kunci pencarian atau reset filter di atas.
                                                </p>
                                                <button
                                                    type="button"
                                                    onClick={resetAllFilters}
                                                    className="mt-3 px-3 py-2 fs-xs fw-semibold text-warning surface-soft-amber border border-warning-subtle rounded-3 cursor-pointer"
                                                >
                                                    <i className="fa-solid fa-rotate-left me-1" aria-hidden="true"></i>
                                                    Reset Pencarian
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Table Footer: Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
                        <div className="text-body-secondary fw-medium">
                            Menampilkan{' '}
                            <strong className="text-body">
                                {filteredContainers.length === 0 ? 0 : startIndex + 1}
                            </strong>{' '}
                            sampai{' '}
                            <strong className="text-body">
                                {Math.min(safePage * pageSize, filteredContainers.length)}
                            </strong>{' '}
                            dari <strong className="text-body">{filteredContainers.length}</strong> jumlah data
                        </div>

                        <div className="d-flex flex-wrap align-items-center gap-3">
                            <div className="d-flex align-items-center gap-1">
                                <button
                                    type="button"
                                    disabled={safePage <= 1}
                                    onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                    className="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer"
                                >
                                    &lt;
                                </button>
                                <span className="px-2 py-1 fs-xs fw-bold rounded-2 border-warning-subtle text-warning surface-soft-amber">
                                    {safePage} / {totalPages}
                                </span>
                                <button
                                    type="button"
                                    disabled={safePage >= totalPages}
                                    onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                    className="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer"
                                >
                                    &gt;
                                </button>
                            </div>

                            <div className="d-flex align-items-center gap-2 ps-2 border-start border-secondary-subtle">
                                <select
                                    value={pageSize >= 999999 ? 'all' : String(pageSize)}
                                    onChange={(e) => {
                                        const val = e.target.value;
                                        setPageSize(val === 'all' ? 999999 : parseInt(val, 10) || 10);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Jumlah baris per halaman"
                                    className="px-2 py-1 bg-body border-secondary-subtle rounded-2 fs-xs fw-medium text-body-secondary cursor-pointer"
                                >
                                    <option value="10">10 / halaman</option>
                                    <option value="25">25 / halaman</option>
                                    <option value="50">50 / halaman</option>
                                    <option value="100">100 / halaman</option>
                                    <option value="all">Semua</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Modal Import Master Container */}
            {importMasterOpen && (
                <div
                    onClick={() => setImportMasterOpen(false)}
                    className="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center animate-in fade-in"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden"
                    >
                        <div className="px-3 py-3 bg-gradient-amber text-white d-flex align-items-center justify-content-between">
                            <h3 className="fw-bold fs-6">Import Master Container</h3>
                            <button
                                type="button"
                                onClick={() => setImportMasterOpen(false)}
                                className="text-white cursor-pointer"
                            >
                                <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                        </div>
                        <form
                            action="/super/container/import"
                            method="POST"
                            encType="multipart/form-data"
                            className="p-3 bs-stack-3"
                        >
                            <input type="hidden" name="_token" value={csrf_token} />
                            <div>
                                <label className="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    File Excel Master Kontainer (.xlsx / .xls / .csv)
                                </label>
                                <input
                                    type="file"
                                    name="file"
                                    required
                                    accept=".xlsx,.xls,.csv"
                                    className="w-100 fs-xs text-body-secondary border-secondary-subtle rounded-3 p-2 bg-body-tertiary"
                                />
                            </div>
                            <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setImportMasterOpen(false)}
                                    className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="px-3 py-2 fs-xs fw-bold btn-amber text-white rounded-3 cursor-pointer"
                                >
                                    Upload & Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* Modal Import Movement (Receiving & Delivery) */}
            {importMovementOpen && (
                <div
                    onClick={() => setImportMovementOpen(false)}
                    className="position-fixed inset-0 z-top app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center animate-in fade-in"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden"
                    >
                        <div className="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between">
                            <h3 className="fw-bold fs-6">Import Data Receiving & Delivery</h3>
                            <button
                                type="button"
                                onClick={() => setImportMovementOpen(false)}
                                className="text-white cursor-pointer"
                            >
                                <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                        </div>
                        <form
                            action="/super/container/movement/stage"
                            method="POST"
                            encType="multipart/form-data"
                            onSubmit={(e) => {
                                e.preventDefault();
                                router.post('/super/container/movement/stage', new FormData(e.currentTarget), {
                                    forceFormData: true,
                                });
                            }}
                            className="p-3 bs-stack-3"
                        >
                            <input type="hidden" name="_token" value={csrf_token} />
                            <input type="hidden" name="redirect_route" value="super.container" />
                            <div>
                                <label className="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    File Excel Receiving / Delivery (.xlsx / .xls / .csv)
                                </label>
                                <input
                                    type="file"
                                    name="file"
                                    required
                                    accept=".xlsx,.xls,.csv"
                                    className="w-100 fs-xs text-body-secondary border-secondary-subtle rounded-3 p-2 bg-body-tertiary"
                                />
                            </div>
                            <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setImportMovementOpen(false)}
                                    className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 cursor-pointer"
                                >
                                    Lanjut Pengecekan Batch
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* Modal Batch Edit */}
            {batchEditOpen && (
                <div
                    onClick={() => setBatchEditOpen(false)}
                    className="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center animate-in fade-in"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden"
                    >
                        <div className="px-3 py-3 bg-gradient-amber text-white d-flex align-items-center justify-content-between">
                            <h3 className="fw-bold fs-6">
                                Edit Massal ({selectedIds.length} Kontainer Terpilih)
                            </h3>
                            <button
                                type="button"
                                onClick={() => setBatchEditOpen(false)}
                                className="text-white cursor-pointer"
                            >
                                <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                        </div>
                        <form action="/super/container/batch-update" method="POST" className="p-3 bs-stack-3">
                            <input type="hidden" name="_token" value={csrf_token} />
                            {selectedIds.map((id) => (
                                <input key={id} type="hidden" name="selected_ids[]" value={id} />
                            ))}
                            <div className="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                                <div>
                                    <label className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Ubah Size / Tipe
                                    </label>
                                    <select
                                        name="container_size_id"
                                        className="w-100 px-3 py-2 border-secondary-subtle rounded-3 fs-xs"
                                    >
                                        <option value="">-- Tetap / Tidak Diubah --</option>
                                        {containerSizes.map((sz) => (
                                            <option key={sz.container_size_id || sz.id} value={sz.container_size_id || sz.id}>
                                                {sz.code} - {sz.name}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Ubah Grade
                                    </label>
                                    <select
                                        name="container_grade_id"
                                        className="w-100 px-3 py-2 border-secondary-subtle rounded-3 fs-xs"
                                    >
                                        <option value="">-- Tetap / Tidak Diubah --</option>
                                        {grades.map((gr) => (
                                            <option key={gr.container_grade_id || gr.id} value={gr.container_grade_id || gr.id}>
                                                {gr.name || gr.code}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                            <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setBatchEditOpen(false)}
                                    className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="px-3 py-2 fs-xs fw-bold btn-amber text-white rounded-3 cursor-pointer"
                                >
                                    Simpan Perubahan Massal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* Modal Delete Confirmation */}
            {deleteTarget && (
                <div
                    onClick={() => setDeleteTarget(null)}
                    className="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center animate-in fade-in"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border-secondary-subtle"
                    >
                        <h3 className="fs-5 fw-bold text-body">
                            Hapus Kontainer {deleteTarget.container_number}?
                        </h3>
                        <p className="fs-xs text-body-secondary mt-1">
                            Data kontainer ini akan dihapus dari daftar aktif depo.
                        </p>
                        <form onSubmit={handleConfirmDelete} className="mt-3 d-flex align-items-center justify-content-end gap-2">
                            <button
                                type="button"
                                onClick={() => setDeleteTarget(null)}
                                className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                className="px-3 py-2 fs-xs fw-bold text-white bg-danger rounded-3 cursor-pointer"
                            >
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
