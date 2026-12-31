import React, { useEffect, useMemo, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, usePage } from '@inertiajs/react';
import ReportLayout from '../../Components/ReportLayout';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';
import WashingDateRangePicker from '../../Components/WashingDateRangePicker';
import WashingExportMenu from '../../Components/WashingExportMenu';
import WashingFileUploadModal from '../../Components/WashingFileUploadModal';

export default function ContainerWashing({
    title = 'Daftar Washing Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    records: initialRecords = {
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: 0,
        to: 0,
    },
    stats: initialStats = {
        total: 0,
        on_chassis: 0,
        on_yard: 0,
        sapu: 0,
        cuci: 0,
    },
    picOptions = [],
    defaultStartDate = '',
    defaultEndDate = '',
    layoutRole = 'super',
    canManage = true,
    canExport = true,
    dataUrl = '/super/container/washing/data',
    detailBaseUrl = '/super/container/washing',
    exportExcelUrl = '/super/container/washing/export-excel',
    exportPdfUrl = '/super/container/washing/export-pdf',
}) {
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [stats, setStats] = useState(initialStats);
    const [viewTab, setViewTab] = useState('active');
    const [search, setSearch] = useState('');
    const [typeWashing, setTypeWashing] = useState('all');
    const [typeCleaning, setTypeCleaning] = useState('all');
    const [picFilter, setPicFilter] = useState('all');
    const [startDate, setStartDate] = useState(defaultStartDate);
    const [endDate, setEndDate] = useState(defaultEndDate);
    const [pickerKey, setPickerKey] = useState(0);
    const [sortColumn, setSortColumn] = useState('washing_date_iso');
    const [sortDirection, setSortDirection] = useState('desc');
    const [perPage, setPerPage] = useState(Number(initialRecords?.per_page || 10));
    const [loading, setLoading] = useState(false);

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount(
        canManage ? 'washing' : '',
        csrf_token
    );
    const isFirstRender = useRef(true);
    const abortRef = useRef(null);

    useEffect(() => {
        if (initialRecords) setRecords(initialRecords);
    }, [initialRecords]);

    useEffect(() => {
        if (initialStats) setStats(initialStats);
    }, [initialStats]);

    useEffect(() => {
        if (!deleteTarget) return undefined;
        const prevOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        const onKey = (e) => {
            if (e.key === 'Escape' && !deleting) setDeleteTarget(null);
        };
        document.addEventListener('keydown', onKey);
        return () => {
            document.body.style.overflow = prevOverflow;
            document.removeEventListener('keydown', onKey);
        };
    }, [deleteTarget, deleting]);

    const fetchData = async (overrides = {}) => {
        const payload = {
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            type_washing: overrides.type_washing !== undefined ? overrides.type_washing : typeWashing,
            type_cleaning: overrides.type_cleaning !== undefined ? overrides.type_cleaning : typeCleaning,
            pic_washing_id: overrides.pic_washing_id !== undefined ? overrides.pic_washing_id : picFilter,
            start_date: overrides.start_date !== undefined ? overrides.start_date : startDate,
            end_date: overrides.end_date !== undefined ? overrides.end_date : endDate,
            sort: overrides.sort !== undefined ? overrides.sort : sortColumn,
            dir: overrides.dir !== undefined ? overrides.dir : sortDirection,
            per_page: overrides.per_page !== undefined ? overrides.per_page : perPage,
            page: overrides.page !== undefined ? overrides.page : 1,
        };

        if (abortRef.current) {
            abortRef.current.abort();
        }
        const controller = new AbortController();
        abortRef.current = controller;

        setLoading(true);
        try {
            const res = await fetch(dataUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify(payload),
                signal: controller.signal,
            });
            if (!res.ok) return;
            const json = await res.json();
            if (json?.records) setRecords(json.records);
            if (json?.stats) setStats(json.stats);
        } catch (err) {
            if (err?.name !== 'AbortError') {
                console.error('Gagal memuat data washing kontainer:', err);
            }
        } finally {
            if (abortRef.current === controller) {
                setLoading(false);
            }
        }
    };

    useEffect(() => {
        if (isFirstRender.current) {
            isFirstRender.current = false;
            return undefined;
        }
        const timer = setTimeout(() => {
            fetchData({ search, page: 1 });
        }, 300);
        return () => clearTimeout(timer);
    }, [search]);

    useEffect(() => {
        return () => {
            if (abortRef.current) abortRef.current.abort();
        };
    }, []);

    const handleSort = (col) => {
        const nextDir = sortColumn === col ? (sortDirection === 'asc' ? 'desc' : 'asc') : 'asc';
        setSortColumn(col);
        setSortDirection(nextDir);
        fetchData({ sort: col, dir: nextDir, page: 1 });
    };

    const renderSortIcon = (col) => {
        if (sortColumn === col) {
            return (
                <i
                    className={`fa-solid ${sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down'} fs-2xs text-indigo`}
                    aria-hidden="true"
                ></i>
            );
        }
        return <i className="fa-solid fa-sort fs-2xs opacity-50" aria-hidden="true"></i>;
    };

    const isCustomDateRange = startDate !== defaultStartDate || endDate !== defaultEndDate;
    const hasFilter =
        search.trim() !== '' ||
        typeWashing !== 'all' ||
        typeCleaning !== 'all' ||
        picFilter !== 'all' ||
        isCustomDateRange;

    const handleReset = () => {
        setSearch('');
        setTypeWashing('all');
        setTypeCleaning('all');
        setPicFilter('all');
        setStartDate(defaultStartDate);
        setEndDate(defaultEndDate);
        setPickerKey((k) => k + 1);
        setSortColumn('washing_date_iso');
        setSortDirection('desc');
        setPerPage(10);
        fetchData({
            search: '',
            type_washing: 'all',
            type_cleaning: 'all',
            pic_washing_id: 'all',
            start_date: defaultStartDate,
            end_date: defaultEndDate,
            sort: 'washing_date_iso',
            dir: 'desc',
            per_page: 10,
            page: 1,
        });
    };

    const handleConfirmDelete = () => {
        if (!deleteTarget || deleting) return;
        setDeleting(true);
        router.delete(`/super/container/washing/${deleteTarget.container_washing_id}`, {
            preserveScroll: true,
            onSuccess: () => {
                refreshTrashCount();
                fetchData({ page: records.current_page || 1 });
            },
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    const openUploadModal = (item) => {
        window.dispatchEvent(
            new CustomEvent('cw:open-upload-modal', {
                detail: {
                    id: item.container_washing_id,
                    cNum: item.container_number || `Container #${item.container_washing_id}`,
                    files: Array.isArray(item.files) ? item.files : [],
                    washingOptions: [],
                },
            })
        );
    };

    const exportFilters = useMemo(
        () => ({
            search: search.trim(),
            type_washing: typeWashing,
            type_cleaning: typeCleaning,
            pic_washing_id: picFilter,
            sort: sortColumn,
            dir: sortDirection,
        }),
        [search, typeWashing, typeCleaning, picFilter, sortColumn, sortDirection]
    );

    const items = records?.data || [];
    const formatNumber = (num) => new Intl.NumberFormat('id-ID').format(Number(num || 0));

    return (
        <ReportLayout role={layoutRole} title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header Card (seragam MLO Kontainer) */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-soap fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar Washing Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Catat dan kelola riwayat pencucian (washing) serta pembersihan kontainer beserta PIC Team Washing.
                            </p>
                        </div>
                    </div>

                    {(canManage || (canExport && (exportExcelUrl || exportPdfUrl))) && (
                        <div className="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-lg-center">
                            {canManage && (
                                <button
                                    type="button"
                                    onClick={() => router.visit('/super/container/washing/create')}
                                    className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm cursor-pointer"
                                >
                                    <i className="fa-solid fa-plus" aria-hidden="true"></i>
                                    <span>Tambah Washing</span>
                                </button>
                            )}
                            {canExport && (exportExcelUrl || exportPdfUrl) && (
                                <WashingExportMenu
                                    excelBaseUrl={exportExcelUrl}
                                    pdfBaseUrl={exportPdfUrl}
                                    defaultStart={defaultStartDate}
                                    defaultEnd={defaultEndDate}
                                    activeFilters={exportFilters}
                                    alignEnd={true}
                                />
                            )}
                        </div>
                    )}
                </div>

                {/* Tab Switcher: Daftar Washing Kontainer | Sampah (SuperAdmin only) */}
                {canManage && (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => setViewTab('active')}
                            className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                viewTab === 'active'
                                    ? 'btn-primary shadow-sm'
                                    : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                            }`}
                        >
                            <i className="fa-solid fa-soap" aria-hidden="true"></i>
                            <span>Daftar Washing Kontainer</span>
                            <span
                                className={`badge rounded-pill ${
                                    viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                                }`}
                            >
                                {formatNumber(records.total)}
                            </span>
                        </button>
                        <button
                            type="button"
                            onClick={() => {
                                setViewTab('trash');
                                refreshTrashCount();
                            }}
                            className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                viewTab === 'trash'
                                    ? 'btn-danger shadow-sm'
                                    : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                            }`}
                        >
                            <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                            <span>Sampah</span>
                            <span
                                className={`badge rounded-pill ${
                                    viewTab === 'trash'
                                        ? 'bg-white text-danger'
                                        : trashCount > 0
                                          ? 'bg-danger-subtle text-danger'
                                          : 'bg-secondary-subtle text-body-secondary'
                                }`}
                            >
                                {trashCount}
                            </span>
                        </button>
                    </div>
                )}

                {canManage && viewTab === 'trash' ? (
                    <TrashTabPanel
                        module="washing"
                        moduleLabel="Washing Kontainer"
                        csrfToken={csrf_token}
                        refreshKey={trashRefreshKey}
                        onCountChange={setTrashCount}
                        onRestored={() => fetchData({ page: 1 })}
                    />
                ) : (
                    <>
                        {/* KPI Summary Cards */}
                        <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                            <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between mb-2">
                                    <span className="fs-xs fw-bold text-uppercase text-body-secondary">Total Washing</span>
                                    <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                        <i className="fa-solid fa-soap" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <p className="fs-3 fw-bold text-body mb-0">{formatNumber(stats.total)}</p>
                                <p className="fs-xs text-body-secondary mt-1 mb-0">Record sesuai filter aktif</p>
                            </div>

                            <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between mb-2">
                                    <span className="fs-xs fw-bold text-uppercase text-body-secondary">On Chassis</span>
                                    <div className="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                        <i className="fa-solid fa-truck-moving" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <p className="fs-3 fw-bold text-primary mb-0">{formatNumber(stats.on_chassis)}</p>
                                <p className="fs-xs text-body-secondary mt-1 mb-0">Pencucian di atas sasis truk</p>
                            </div>

                            <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between mb-2">
                                    <span className="fs-xs fw-bold text-uppercase text-body-secondary">On Container Yard</span>
                                    <div className="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                                        <i className="fa-solid fa-warehouse" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <p className="fs-3 fw-bold text-success mb-0">{formatNumber(stats.on_yard)}</p>
                                <p className="fs-xs text-body-secondary mt-1 mb-0">Pencucian di area yard</p>
                            </div>

                            <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                                <div className="d-flex align-items-center justify-content-between mb-2">
                                    <span className="fs-xs fw-bold text-uppercase text-body-secondary">Sapu / Cuci</span>
                                    <div className="w-9 h-9 rounded-3 surface-soft-cyan text-info d-flex align-items-center justify-content-center">
                                        <i className="fa-solid fa-broom" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <p className="fs-3 fw-bold text-info mb-0">
                                    {formatNumber(stats.sapu)} / {formatNumber(stats.cuci)}
                                </p>
                                <p className="fs-xs text-body-secondary mt-1 mb-0">Perbandingan tipe cleaning</p>
                            </div>
                        </div>

                        {/* Main Table Card (Server-Side seperti Master Kontainer) */}
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            {/* Filter Toolbar */}
                            <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
                                <div className="row g-2 align-items-center">
                                    <div className="col-12 col-md-6 col-xl">
                                        <div className="position-relative">
                                            <input
                                                type="text"
                                                value={search}
                                                autoComplete="off"
                                                onChange={(e) => setSearch(e.target.value)}
                                                placeholder="Cari no. kontainer, customer, PIC..."
                                                aria-label="Cari data washing"
                                                className="form-control form-control-sm rounded-3 fs-xs pe-4 bg-body"
                                            />
                                            {search && (
                                                <button
                                                    type="button"
                                                    onClick={() => setSearch('')}
                                                    className="position-absolute top-50 end-0 translate-middle-y me-2 bg-transparent border-0 p-0 text-body-secondary cursor-pointer"
                                                    aria-label="Hapus pencarian"
                                                >
                                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                </button>
                                            )}
                                        </div>
                                    </div>

                                    <div className="col-6 col-md-3 col-xl-auto">
                                        <select
                                            value={typeWashing}
                                            onChange={(e) => {
                                                const v = e.target.value;
                                                setTypeWashing(v);
                                                fetchData({ type_washing: v, page: 1 });
                                            }}
                                            aria-label="Filter Tipe Washing"
                                            className="form-select form-select-sm rounded-3 fs-xs bg-body"
                                        >
                                            <option value="all">Semua Tipe Washing</option>
                                            <option value="on chassis">On Chassis</option>
                                            <option value="on container yard">On Container Yard</option>
                                        </select>
                                    </div>

                                    <div className="col-6 col-md-3 col-xl-auto">
                                        <select
                                            value={typeCleaning}
                                            onChange={(e) => {
                                                const v = e.target.value;
                                                setTypeCleaning(v);
                                                fetchData({ type_cleaning: v, page: 1 });
                                            }}
                                            aria-label="Filter Tipe Cleaning"
                                            className="form-select form-select-sm rounded-3 fs-xs bg-body"
                                        >
                                            <option value="all">Semua Tipe Cleaning</option>
                                            <option value="sapu">Sapu</option>
                                            <option value="cuci">Cuci</option>
                                        </select>
                                    </div>

                                    <div className="col-6 col-md-4 col-xl-auto">
                                        <select
                                            value={picFilter}
                                            onChange={(e) => {
                                                const v = e.target.value;
                                                setPicFilter(v);
                                                fetchData({ pic_washing_id: v, page: 1 });
                                            }}
                                            aria-label="Filter PIC Washing"
                                            className="form-select form-select-sm rounded-3 fs-xs bg-body"
                                        >
                                            <option value="all">Semua PIC Washing</option>
                                            {(Array.isArray(picOptions) ? picOptions : []).map((pic) => (
                                                <option key={pic.user_washing_id} value={String(pic.user_washing_id)}>
                                                    {pic.name}
                                                </option>
                                            ))}
                                        </select>
                                    </div>

                                    <div className="col-12 col-md-5 col-xl-auto">
                                        <WashingDateRangePicker
                                            key={pickerKey}
                                            defaultStart={defaultStartDate}
                                            defaultEnd={defaultEndDate}
                                            dispatchEvents={false}
                                            fullWidth={true}
                                            onChange={(s, e) => {
                                                setStartDate(s);
                                                setEndDate(e);
                                                fetchData({ start_date: s, end_date: e, page: 1 });
                                            }}
                                        />
                                    </div>

                                    <div className="col-6 col-md-3 col-xl-auto">
                                        <select
                                            value={perPage}
                                            onChange={(e) => {
                                                const next = Number(e.target.value) || 10;
                                                setPerPage(next);
                                                fetchData({ per_page: next, page: 1 });
                                            }}
                                            aria-label="Jumlah data per halaman"
                                            className="form-select form-select-sm rounded-3 fs-xs bg-body"
                                        >
                                            <option value={10}>10 / hal</option>
                                            <option value={25}>25 / hal</option>
                                            <option value={50}>50 / hal</option>
                                            <option value={100}>100 / hal</option>
                                        </select>
                                    </div>

                                    {hasFilter && (
                                        <div className="col-auto">
                                            <button
                                                type="button"
                                                disabled={loading}
                                                onClick={handleReset}
                                                className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 fs-xs fw-semibold d-inline-flex align-items-center gap-1"
                                            >
                                                <i className="fa-solid fa-rotate-left fs-2xs" aria-hidden="true"></i>
                                                <span>Reset</span>
                                            </button>
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Data Table */}
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                        <tr>
                                            <th className="ps-3 py-3" style={{ width: '56px' }}>
                                                No
                                            </th>
                                            <th
                                                onClick={() => handleSort('container_number')}
                                                className="px-3 py-3 cursor-pointer user-select-none"
                                            >
                                                <span className="d-inline-flex align-items-center gap-1">
                                                    No. Kontainer {renderSortIcon('container_number')}
                                                </span>
                                            </th>
                                            <th
                                                onClick={() => handleSort('pic_name')}
                                                className="px-3 py-3 cursor-pointer user-select-none"
                                            >
                                                <span className="d-inline-flex align-items-center gap-1">
                                                    PIC {renderSortIcon('pic_name')}
                                                </span>
                                            </th>
                                            <th className="px-3 py-3">Tipe Washing</th>
                                            <th className="px-3 py-3">Tipe Cleaning</th>
                                            <th
                                                onClick={() => handleSort('washing_date_iso')}
                                                className="px-3 py-3 cursor-pointer user-select-none"
                                            >
                                                <span className="d-inline-flex align-items-center gap-1">
                                                    Tanggal {renderSortIcon('washing_date_iso')}
                                                </span>
                                            </th>
                                            <th className="pe-3 py-3 text-end" style={{ width: canManage ? '165px' : '72px' }}>
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {loading ? (
                                            <TableLoadingRow colSpan={7} label="Memuat data washing kontainer..." />
                                        ) : items.length > 0 ? (
                                            items.map((item, idx) => {
                                                const rowNo = (records.from || 1) + idx;
                                                const twIsChassis = item.type_washing === 'on chassis';
                                                const tcIsCuci = item.type_cleaning === 'cuci';
                                                const twBadge = twIsChassis
                                                    ? 'surface-soft-cyan text-primary border-info-subtle'
                                                    : 'surface-soft-emerald text-success border-success-subtle';
                                                const tcBadge = tcIsCuci
                                                    ? 'surface-soft-cyan text-info border-info-subtle'
                                                    : 'surface-soft-amber text-warning border-warning-subtle';
                                                const twLabel = twIsChassis ? 'On Chassis' : 'On Container Yard';
                                                const tcLabel = tcIsCuci
                                                    ? 'Cuci'
                                                    : item.type_cleaning
                                                      ? item.type_cleaning.charAt(0).toUpperCase() + item.type_cleaning.slice(1)
                                                      : '-';

                                                return (
                                                    <tr key={item.container_washing_id}>
                                                        <td className="ps-3 text-body-secondary fw-medium font-monospace">
                                                            {rowNo}
                                                        </td>
                                                        <td className="px-3">
                                                            <div className="font-monospace fw-bold text-indigo">
                                                                {item.container_number}
                                                            </div>
                                                            <div className="fs-2xs text-body-secondary">
                                                                {item.size} &bull; {item.customer}
                                                            </div>
                                                        </td>
                                                        <td className="px-3">
                                                            <div className="d-flex align-items-center gap-2">
                                                                <div className="w-8 h-8 rounded-3 bg-gradient-cyan text-white fw-bold fs-2xs d-flex align-items-center justify-content-center flex-shrink-0">
                                                                    {item.pic_initials}
                                                                </div>
                                                                <div className="min-w-0">
                                                                    <div className="fw-bold text-body text-truncate">
                                                                        {item.pic_name}
                                                                    </div>
                                                                    <div className="fs-2xs text-body-secondary text-truncate">
                                                                        {item.pic_email}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td className="px-3 text-nowrap">
                                                            <span
                                                                className={`d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold border ${twBadge}`}
                                                            >
                                                                <i
                                                                    className={`fa-solid ${twIsChassis ? 'fa-truck-moving' : 'fa-warehouse'} fs-2xs`}
                                                                    aria-hidden="true"
                                                                ></i>
                                                                {twLabel}
                                                            </span>
                                                        </td>
                                                        <td className="px-3 text-nowrap">
                                                            <span
                                                                className={`d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold border ${tcBadge}`}
                                                            >
                                                                <i
                                                                    className={`fa-solid ${tcIsCuci ? 'fa-droplet' : 'fa-broom'} fs-2xs`}
                                                                    aria-hidden="true"
                                                                ></i>
                                                                {tcLabel}
                                                            </span>
                                                        </td>
                                                        <td className="px-3 text-nowrap">
                                                            <div className="fw-semibold text-body">
                                                                {item.washing_date_display || '-'}
                                                            </div>
                                                            <div className="fs-2xs text-body-secondary">
                                                                Input: {item.created_at_display || '-'}
                                                            </div>
                                                        </td>
                                                        <td className="pe-3 text-end text-nowrap">
                                                            <div className="d-inline-flex align-items-center gap-1">
                                                                {canManage && (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => openUploadModal(item)}
                                                                        className={`position-relative btn btn-sm rounded-2 px-2 py-1 border ${
                                                                            Number(item.files_count || 0) > 0
                                                                                ? 'surface-soft-emerald text-success border-success-subtle'
                                                                                : 'surface-soft-cyan text-info border-info-subtle'
                                                                        }`}
                                                                        title={
                                                                            Number(item.files_count || 0) > 0
                                                                                ? `Preview & Upload Dokumentasi (${item.files_count} file)`
                                                                                : 'Upload File Gambar / PDF'
                                                                        }
                                                                        aria-label="Upload File Gambar / PDF"
                                                                    >
                                                                        <i
                                                                            className={`fa-solid ${Number(item.files_count || 0) > 0 ? 'fa-images' : 'fa-cloud-arrow-up'}`}
                                                                            aria-hidden="true"
                                                                        ></i>
                                                                        {Number(item.files_count || 0) > 0 && (
                                                                            <span
                                                                                className="position-absolute top-0 start-100 translate-middle p-1 bg-success border border-light rounded-circle"
                                                                                aria-hidden="true"
                                                                            ></span>
                                                                        )}
                                                                    </button>
                                                                )}
                                                                <button
                                                                    type="button"
                                                                    onClick={() => router.visit(`${detailBaseUrl}/${item.container_washing_id}`)}
                                                                    className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                    title="Detail Washing"
                                                                    aria-label={`Detail ${item.container_number}`}
                                                                >
                                                                    <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                                </button>
                                                                {canManage && (
                                                                    <>
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => router.visit(`/super/container/washing/${item.container_washing_id}/edit`)}
                                                                            className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                            title="Edit Washing"
                                                                            aria-label={`Edit ${item.container_number}`}
                                                                        >
                                                                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                                        </button>
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => setDeleteTarget(item)}
                                                                            className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                                            title="Hapus Washing"
                                                                            aria-label={`Hapus ${item.container_number}`}
                                                                        >
                                                                            <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                                        </button>
                                                                    </>
                                                                )}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        ) : (
                                            <tr>
                                                <td colSpan={7} className="text-center py-5 text-body-secondary">
                                                    {hasFilter
                                                        ? 'Tidak ada data washing kontainer yang cocok dengan filter.'
                                                        : 'Belum ada data washing kontainer.'}
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>

                            {/* Footer Pagination */}
                            <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                                <div className="text-body-secondary">
                                    Menampilkan <span className="fw-semibold text-body">{records.from || 0}</span> -{' '}
                                    <span className="fw-semibold text-body">{records.to || 0}</span> dari{' '}
                                    <span className="fw-semibold text-body">{formatNumber(records.total)}</span> data
                                </div>
                                <TablePagination
                                    currentPage={records.current_page || 1}
                                    totalPages={records.last_page || 1}
                                    onPageChange={(page) => fetchData({ page })}
                                    disabled={loading}
                                />
                            </div>
                        </div>
                    </>
                )}
            </div>

            {/* Modal Upload, Preview, Edit & Hapus File (SuperAdmin only, Portal z-index 2050) */}
            {canManage && (
                <WashingFileUploadModal onChanged={() => fetchData({ page: records.current_page || 1 })} />
            )}

            {/* Modal Konfirmasi Hapus Washing (SuperAdmin only, Portal z-index 2050) */}
            {canManage &&
                deleteTarget &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        style={{ zIndex: 2050 }}
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        onClick={() => !deleting && setDeleteTarget(null)}
                    >
                        <div
                            className="modal-dialog modal-dialog-centered"
                            style={{ maxWidth: '28rem' }}
                            onClick={(e) => e.stopPropagation()}
                        >
                            <div className="modal-content rounded-4 border-secondary-subtle shadow-lg overflow-hidden">
                                <div className="modal-body p-4 d-flex flex-column gap-3">
                                    <div className="d-flex align-items-start gap-3">
                                        <div
                                            className="rounded-3 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0"
                                            style={{ width: '2.5rem', height: '2.5rem' }}
                                        >
                                            <i className="fa-solid fa-trash-can fs-6" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <h3 className="fs-6 fw-bold text-body mb-1">Pindahkan ke Sampah?</h3>
                                            <p className="fs-xs text-body-secondary mb-0 lh-base">
                                                Riwayat washing untuk{' '}
                                                <strong className="text-body">{deleteTarget.container_number}</strong>{' '}
                                                beserta seluruh file dokumentasinya akan dipindahkan ke tab{' '}
                                                <strong>Sampah</strong> dan dapat dipulihkan dalam 30 hari sebelum terhapus
                                                permanen secara otomatis.
                                            </p>
                                        </div>
                                    </div>
                                    <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                                        <button
                                            type="button"
                                            disabled={deleting}
                                            onClick={() => setDeleteTarget(null)}
                                            className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 fw-semibold"
                                        >
                                            Batal
                                        </button>
                                        <button
                                            type="button"
                                            disabled={deleting}
                                            onClick={handleConfirmDelete}
                                            className="btn btn-sm btn-danger rounded-3 px-3 fw-bold"
                                        >
                                            <i
                                                className={`fa-solid ${deleting ? 'fa-spinner fa-spin' : 'fa-trash-can'} me-1`}
                                                aria-hidden="true"
                                            ></i>
                                            {deleting ? 'Menghapus...' : 'Ya, Hapus'}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>,
                    document.body
                )}
        </ReportLayout>
    );
}
