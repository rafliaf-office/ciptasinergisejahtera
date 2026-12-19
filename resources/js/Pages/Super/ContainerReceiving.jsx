import React, { useState, useMemo } from 'react';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import ReactHtmlMount from '../../Components/ReactHtmlMount';

export default function ContainerReceiving({
    title,
    htmlContent,
    receivingRecords = [],
    customersList = [],
    containerSizes = [],
}) {
    if (htmlContent) {
        return (
            <SuperLayout title={title || 'Riwayat Receiving (Gate-In) | Super Admin - Cipta Sinergi Sejahtera'}>
                <ReactHtmlMount html={htmlContent} />
            </SuperLayout>
        );
    }
    const { csrf_token } = usePage().props;

    const [activeTab, setActiveTab] = useState('all'); // 'all' | 'incomplete'
    const [searchQuery, setSearchQuery] = useState('');
    const [filterCustomer, setFilterCustomer] = useState('');
    const [filterSize, setFilterSize] = useState('');
    const [filterStatus, setFilterStatus] = useState('');
    const [filterCycle, setFilterCycle] = useState('');
    const [filterBlock, setFilterBlock] = useState('');
    const [sortColumn, setSortColumn] = useState('tanggal');
    const [sortDirection, setSortDirection] = useState('desc');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [selectedIds, setSelectedIds] = useState([]);
    const [importOpen, setImportOpen] = useState(false);

    const incompleteCount = useMemo(() => {
        return receivingRecords.filter((r) => {
            const nopol = (r.nomor_polisi || r.nopol || '').trim();
            return !nopol || nopol === '-';
        }).length;
    }, [receivingRecords]);

    const filteredRecords = useMemo(() => {
        const q = searchQuery.toLowerCase().trim();
        const fCust = filterCustomer.toLowerCase().trim();
        const fSize = filterSize.toLowerCase().trim();
        const fStat = filterStatus.toLowerCase().trim();
        const fBlk = filterBlock.toLowerCase().trim();

        const list = receivingRecords.filter((r) => {
            if (activeTab === 'incomplete') {
                const nopol = (r.nomor_polisi || r.nopol || '').trim();
                if (nopol && nopol !== '-') return false;
            }

            if (q) {
                const num = (r.container_number || '').toLowerCase();
                const cust = (r.customer || '').toLowerCase();
                const vessel = (r.vessel || '').toLowerCase();
                const nopol = (r.nomor_polisi || r.nopol || '').toLowerCase();
                const ro = (r.ro_number || '').toLowerCase();
                if (
                    !num.includes(q) &&
                    !cust.includes(q) &&
                    !vessel.includes(q) &&
                    !nopol.includes(q) &&
                    !ro.includes(q)
                ) {
                    return false;
                }
            }

            if (fCust && !(r.customer || '').toLowerCase().includes(fCust)) return false;

            if (fSize) {
                const s1 = (r.size || '').toLowerCase();
                const s2 = (r.type_code || '').toLowerCase();
                if (s1 !== fSize && s2 !== fSize) return false;
            }

            if (fStat) {
                const st = (r.status || '').toLowerCase();
                if (fStat === 'full / loaded' && !['full / loaded', 'stuffing', 'full'].includes(st)) return false;
                if (fStat === 'empty' && !['empty', 'stripping', 'available'].includes(st)) return false;
                if (fStat !== 'full / loaded' && fStat !== 'empty' && !st.includes(fStat)) return false;
            }

            if (fBlk) {
                const blk = (r.blok || r.block || '').toLowerCase();
                if (!blk.includes(fBlk.replace('blok ', '').trim()) && !blk.includes(fBlk)) return false;
            }

            if (filterCycle === 'unique' && r.is_duplicate) return false;
            if (filterCycle === 'duplicate' && !r.is_duplicate) return false;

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
        receivingRecords,
        activeTab,
        searchQuery,
        filterCustomer,
        filterSize,
        filterStatus,
        filterBlock,
        filterCycle,
        sortColumn,
        sortDirection,
    ]);

    const kpiCounts = useMemo(() => {
        const total = filteredRecords.length;
        const fcl = filteredRecords.filter((r) =>
            ['Full / Loaded', 'stuffing', 'Full', 'full'].includes(r.status || '')
        ).length;
        const empty = filteredRecords.filter((r) =>
            ['Empty', 'stripping', 'empty', 'Available', 'available'].includes(r.status || '')
        ).length;
        const duplicate = filteredRecords.filter((r) => Boolean(r.is_duplicate)).length;
        return { total, fcl, empty, duplicate };
    }, [filteredRecords]);

    const totalPages = Math.max(1, Math.ceil(filteredRecords.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIndex = (safePage - 1) * pageSize;
    const currentSlice = filteredRecords.slice(startIndex, startIndex + pageSize);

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
        setFilterCustomer('');
        setFilterSize('');
        setFilterStatus('');
        setFilterCycle('');
        setFilterBlock('');
        setCurrentPage(1);
    };

    const toggleSelectAll = (checked) => {
        const sliceIds = currentSlice.map((i) => String(i.id || i.receiving_id));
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

    return (
        <SuperLayout title={title || 'Riwayat Receiving (Gate-In) | Super Admin - Cipta Sinergi Sejahtera'}>
            <div className="bs-stack-4">

                {/* 1. Header Page Title */}
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-cyan border-info-subtle d-flex align-items-center justify-content-center text-primary shadow-sm">
                            <i className="fa-solid fa-truck-ramp-box fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h1 className="fs-3 fw-bold text-body">
                                Pencatatan & Riwayat Receiving (Gate-In)
                            </h1>
                            <p className="fs-sm text-body-secondary mt-1">
                                Log book kontainer masuk depo, alokasi blok penumpukan, data armada truk & nomor segel.
                            </p>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <a
                            href="/super/container/receiving/create"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-primary rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-plus" aria-hidden="true"></i>
                            <span>Receiving Baru</span>
                        </a>
                        <a
                            href="/super/container/receiving/create-multi"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-layer-group" aria-hidden="true"></i>
                            <span>Receiving Multi Kontainer</span>
                        </a>
                        <a
                            href="/super/container/movement/import?type=receiving"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-indigo surface-soft-indigo border-primary-subtle rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-file-import text-indigo" aria-hidden="true"></i>
                            <span>Import Excel</span>
                        </a>
                        <a
                            href="/super/container/receiving/template"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-download text-indigo" aria-hidden="true"></i>
                            <span>Template</span>
                        </a>
                        <a
                            href="/super/container/receiving/export"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-file-excel text-success" aria-hidden="true"></i>
                            <span>Export Excel</span>
                        </a>
                    </div>
                </div>

                {/* 2. KPI Summary Cards for Receiving */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <button
                        type="button"
                        onClick={resetAllFilters}
                        className="text-start bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex flex-column align-items-start gap-1">
                            <span className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-semibold surface-soft-cyan text-primary border-info-subtle text-nowrap">
                                <i className="fa-solid fa-calendar-day fs-2xs" aria-hidden="true"></i>
                                <span>Aktif</span>
                            </span>
                            <span className="fs-xs fw-semibold text-body-secondary">Total Gate-In</span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {kpiCounts.total}
                            </span>
                            <span className="fs-xs text-body-secondary">Records</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setFilterStatus('Full / Loaded');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-info-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-primary">Muatan FCL</span>
                            <span className="w-2 h-2 rounded-pill bg-primary text-white"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {kpiCounts.fcl}
                            </span>
                            <span className="fs-xs text-body-secondary">Box</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setFilterStatus('Empty');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-success-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-success">Empty Repo</span>
                            <span className="w-2 h-2 rounded-pill bg-success text-white"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-body">
                                {kpiCounts.empty}
                            </span>
                            <span className="fs-xs text-body-secondary">Box</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        onClick={() => {
                            setFilterCycle('duplicate');
                            setCurrentPage(1);
                        }}
                        className="text-start bg-body p-3 rounded-3 border-warning-subtle shadow-sm cursor-pointer group"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-warning">Re-Entry</span>
                            <span className="w-2 h-2 rounded-pill btn-amber"></span>
                        </div>
                        <div className="mt-2 d-flex align-items-baseline gap-2">
                            <span className="fs-4 fw-bold text-warning">
                                {kpiCounts.duplicate}
                            </span>
                            <span className="fs-xs text-warning fw-medium">Re-entries</span>
                        </div>
                    </button>
                </div>

                {/* 3. Main Data Table Card Container */}
                <div className="bg-body rounded-3 border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
                        <div className="d-flex align-items-center gap-3 gap-sm-5 -mb-px overflow-x-auto">
                            <button
                                type="button"
                                onClick={() => {
                                    setActiveTab('all');
                                    setCurrentPage(1);
                                }}
                                className={`pb-3 px-1 border-b-2 fs-sm d-flex align-items-center gap-2 cursor-pointer text-nowrap ${
                                    activeTab === 'all'
                                        ? 'border-info-subtle fw-bold text-primary'
                                        : 'border-transparent fw-semibold text-body-secondary'
                                }`}
                            >
                                <span>Daftar Riwayat Receiving</span>
                                <span className="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-semibold font-monospace">
                                    {receivingRecords.length}
                                </span>
                            </button>

                            <button
                                type="button"
                                onClick={() => {
                                    setActiveTab('incomplete');
                                    setCurrentPage(1);
                                }}
                                className={`pb-3 px-1 border-b-2 fs-sm d-flex align-items-center gap-2 cursor-pointer text-nowrap ${
                                    activeTab === 'incomplete'
                                        ? 'border-warning-subtle fw-bold text-warning'
                                        : 'border-transparent fw-semibold text-body-secondary'
                                }`}
                            >
                                <span>Daftar Receiving yang Belum Dilengkapi</span>
                                <span className="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-semibold font-monospace">
                                    {incompleteCount}
                                </span>
                            </button>
                        </div>

                        <div className="fs-xs text-body-secondary align-items-center gap-2 d-none d-sm-flex pb-3">
                            <span className="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                            <span>React 19 Engine</span>
                        </div>
                    </div>

                    {/* Filter Toolbar */}
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle bs-stack-3">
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
                                    placeholder="Cari No Kontainer, Seal, RO, Vessel, Nopol..."
                                    aria-label="Cari Data Receiving"
                                    className="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400"
                                />
                            </div>

                            <div>
                                <select
                                    value={filterCustomer}
                                    onChange={(e) => {
                                        setFilterCustomer(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Customer"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Customer</option>
                                    {customersList.map((cName) => (
                                        <option key={cName} value={cName}>
                                            {cName}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <select
                                    value={filterSize}
                                    onChange={(e) => {
                                        setFilterSize(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Ukuran"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Ukuran</option>
                                    {containerSizes.map((sz) => (
                                        <option key={sz.code || sz.id} value={sz.code}>
                                            {sz.code} - {sz.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <select
                                    value={filterStatus}
                                    onChange={(e) => {
                                        setFilterStatus(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Status"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Status</option>
                                    <option value="Full / Loaded">Full / Loaded</option>
                                    <option value="Empty">Empty</option>
                                    <option value="Available">Available</option>
                                    <option value="Under Repair">Under Repair</option>
                                </select>
                            </div>

                            <div className="d-flex align-items-center gap-2">
                                <select
                                    value={filterCycle}
                                    onChange={(e) => {
                                        setFilterCycle(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    aria-label="Filter Siklus"
                                    className="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                                >
                                    <option value="">Semua Siklus</option>
                                    <option value="unique">Hanya Data Unik (1x Masuk)</option>
                                    <option value="duplicate">Semua Duplikat / Re-Entry</option>
                                </select>

                                <button
                                    type="button"
                                    onClick={resetAllFilters}
                                    className="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer flex-shrink-0"
                                    title="Reset Filter"
                                    aria-label="Reset filter receiving"
                                >
                                    <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        {/* Quick Filter Tags */}
                        <div className="pt-2 border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <span className="fw-medium text-body-secondary me-1">Quick Blok:</span>
                                {['', 'Blok A', 'Blok B', 'Blok C', 'Blok D', 'Blok R'].map((b) => (
                                    <button
                                        key={b || 'all'}
                                        type="button"
                                        onClick={() => {
                                            setFilterBlock(b);
                                            setCurrentPage(1);
                                        }}
                                        className={`px-2 py-1 rounded-2 border fw-medium cursor-pointer ${
                                            filterBlock === b
                                                ? 'border bg-primary text-white border-info-subtle'
                                                : 'border bg-body border-secondary-subtle text-body-secondary'
                                        }`}
                                    >
                                        {b || 'Semua'}
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>

                    {/* Table Container */}
                    <div
                        tabIndex={0}
                        role="region"
                        aria-label="Tabel Riwayat Receiving Kontainer"
                        className="overflow-x-auto min-h-[320px] position-relative"
                    >
                        <table className="w-100 text-start border-collapse min-w-[1100px]">
                            <thead className="sticky-top top-0 z-10">
                                <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary user-select-none">
                                    <th scope="col" className="py-3 ps-3 pe-2 w-10 text-center">
                                        <input
                                            type="checkbox"
                                            checked={
                                                currentSlice.length > 0 &&
                                                currentSlice.every((i) =>
                                                    selectedIds.includes(String(i.id || i.receiving_id))
                                                )
                                            }
                                            onChange={(e) => toggleSelectAll(e.target.checked)}
                                            aria-label="Pilih semua di halaman ini"
                                            className="border w-4 h-4 rounded-2 border-secondary-subtle text-primary cursor-pointer"
                                        />
                                    </th>
                                    <th scope="col" className="py-3 px-2 text-center w-10">
                                        No
                                    </th>
                                    {[
                                        { key: 'tanggal', label: 'Tanggal Shift & Jam In' },
                                        { key: 'container_number', label: 'Kontainer' },
                                        { key: 'customer', label: 'Customer' },
                                        { key: 'size', label: 'Size' },
                                        { key: 'status', label: 'Status' },
                                        { key: 'tonase', label: 'Tonase' },
                                        { key: 'grade', label: 'Grade' },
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
                                                                ? 'fa-sort-up text-primary'
                                                                : 'fa-sort-down text-primary'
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
                                    currentSlice.map((item, idx) => {
                                        const recId = item.id || item.receiving_id;
                                        return (
                                            <tr
                                                key={`${recId}-${idx}`}
                                                className={` ${
                                                    item.is_duplicate ? 'surface-soft-amber' : ''
                                                }`}
                                            >
                                                <td className="text-nowrap py-3 ps-3 pe-2 text-center">
                                                    <input
                                                        type="checkbox"
                                                        checked={selectedIds.includes(String(recId))}
                                                        onChange={(e) => toggleSelectItem(recId, e.target.checked)}
                                                        aria-label={`Pilih receiving ${item.container_number}`}
                                                        className="border w-4 h-4 rounded-2 border-secondary-subtle text-primary cursor-pointer"
                                                    />
                                                </td>
                                                <td className="text-nowrap py-3 px-2 text-center fs-xs fw-semibold text-body-secondary">
                                                    {startIndex + idx + 1}
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <span className="d-inline-flex align-items-center gap-1 fs-xs text-body font-monospace fw-bold">
                                                        <i
                                                            className="fa-regular fa-calendar fs-2xs text-primary"
                                                            aria-hidden="true"
                                                        ></i>{' '}
                                                        {item.tanggal_shift || item.tanggal || '-'}
                                                    </span>
                                                    <span className="d-flex align-items-center gap-1 fs-2xs font-monospace fw-semibold text-primary mt-1">
                                                        <i
                                                            className="fa-regular fa-clock fs-2xs"
                                                            aria-hidden="true"
                                                        ></i>{' '}
                                                        {item.jam_in_out || item.jam_in || '-'}
                                                    </span>
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <div className="d-flex flex-column align-items-start gap-1">
                                                        <span className="d-block fw-bold text-body font-monospace fs-xs">
                                                            {item.container_number}
                                                        </span>
                                                        {item.is_duplicate && (
                                                            <span className="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                                                                Re-Entry #{item.cycle_number || 2}
                                                            </span>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <span className="fw-semibold text-body fs-xs">
                                                        {item.customer || '-'}
                                                    </span>
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold bg-body-tertiary text-body border-secondary-subtle">
                                                        {item.type_code || item.size || '-'}
                                                    </span>
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold surface-soft-cyan text-primary border-info-subtle">
                                                        {item.status || 'Available'}
                                                    </span>
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <span className="d-inline-flex align-items-center fs-xs fw-medium text-body-secondary">
                                                        <i
                                                            className="fa-solid fa-weight-hanging fs-2xs text-body-secondary me-2"
                                                            aria-hidden="true"
                                                        ></i>
                                                        {item.tonase || '-'}
                                                    </span>
                                                </td>
                                                <td className="text-nowrap px-3 py-3">
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold border surface-soft-cyan text-primary border-info-subtle">
                                                        {item.grade || 'A'}
                                                    </span>
                                                </td>
                                                <td className="text-nowrap py-3 ps-3 pe-3 text-end">
                                                    <div className="d-flex align-items-center justify-content-end gap-2">
                                                        <a
                                                            href={`/super/container/receiving/${encodeURIComponent(
                                                                recId
                                                            )}/detail`}
                                                            className="p-2 text-primary rounded-3"
                                                            title="Lihat Detail 29 Kolom"
                                                        >
                                                            <i className="fa-solid fa-eye fs-xs" aria-hidden="true"></i>
                                                        </a>
                                                        <a
                                                            href={`/super/container/receiving/${encodeURIComponent(
                                                                recId
                                                            )}/pdf`}
                                                            className="p-2 text-danger rounded-3"
                                                            title="Export PDF Gate Pass Inbound"
                                                        >
                                                            <i
                                                                className="fa-solid fa-file-pdf fs-xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan={10} className="text-center py-3 text-body-secondary">
                                            <div className="w-12 h-12 rounded-3 surface-soft-cyan border-info-subtle d-flex align-items-center justify-content-center text-primary mx-auto mb-3">
                                                <i
                                                    className="fa-solid fa-magnifying-glass fs-5"
                                                    aria-hidden="true"
                                                ></i>
                                            </div>
                                            <h4 className="fw-bold text-body fs-sm">
                                                Tidak Ada Data Receiving Ditemukan
                                            </h4>
                                            <button
                                                type="button"
                                                onClick={resetAllFilters}
                                                className="mt-3 px-3 py-2 fs-xs fw-semibold text-primary surface-soft-cyan border-info-subtle rounded-3 cursor-pointer"
                                            >
                                                Reset Filter
                                            </button>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
                        <div className="text-body-secondary fw-medium">
                            Menampilkan{' '}
                            <strong className="text-body">
                                {filteredRecords.length === 0 ? 0 : startIndex + 1}
                            </strong>{' '}
                            sampai{' '}
                            <strong className="text-body">
                                {Math.min(safePage * pageSize, filteredRecords.length)}
                            </strong>{' '}
                            dari <strong className="text-body">{filteredRecords.length}</strong> jumlah data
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
                                <span className="px-2 py-1 fs-xs fw-bold rounded-2 border-info-subtle text-primary surface-soft-cyan">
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

            {/* Modal Import Excel Receiving */}
            {importOpen && (
                <div
                    onClick={() => setImportOpen(false)}
                    className="position-fixed inset-0 z-top app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center animate-in fade-in"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden"
                    >
                        <div className="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between">
                            <h3 className="fw-bold fs-6">Import Excel Receiving (Gate-In)</h3>
                            <button
                                type="button"
                                onClick={() => setImportOpen(false)}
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
                            <input type="hidden" name="default_movement" value="receiving" />
                            <input type="hidden" name="redirect_route" value="super.container_receiving" />
                            <div>
                                <label className="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    File Excel Receiving (.xlsx / .xls / .csv)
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
                                    onClick={() => setImportOpen(false)}
                                    className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="px-3 py-2 fs-xs fw-bold text-white bg-primary rounded-3 cursor-pointer"
                                >
                                    Lanjut Pengecekan Batch
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
