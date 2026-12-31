import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';
import { getLoloPrintMeta } from '../../Components/loloPrintMeta';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const TABS = [
    { key: 'all', label: 'Semua LOLO', icon: 'fa-solid fa-layer-group' },
    { key: 'receiving', label: 'Receiving', icon: 'fa-solid fa-truck-ramp-box' },
    { key: 'delivery', label: 'Delivery', icon: 'fa-solid fa-truck-arrow-right' },
    { key: 'relokasi', label: 'Relokasi', icon: 'fa-solid fa-arrows-turn-right' },
];

export default function ContainerLolo({
    title = 'Daftar LOLO Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    records: initialRecords = { data: [], current_page: 1, last_page: 1, per_page: 10, total: 0, from: null, to: null },
    counts: initialCounts = { all: 0, receiving: 0, delivery: 0, relokasi: 0 },
    availableMonths: initialMonths = [],
    staffOptions: initialStaffOptions = [],
    filters = { tab: 'all', search: '', user_id: '', shift: '', per_page: 10, month: '' },
}) {
    const getCurrentYearMonth = () => {
        const now = new Date();
        return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
    };
    const defaultMonth = filters.month || getCurrentYearMonth();
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [counts, setCounts] = useState(initialCounts);
    const [monthOptions, setMonthOptions] = useState(initialMonths);
    const [staffOptions, setStaffOptions] = useState(initialStaffOptions);
    const [activeTab, setActiveTab] = useState(filters.tab || 'all');
    const [search, setSearch] = useState(filters.search || '');
    const [userId, setUserId] = useState(filters.user_id ? String(filters.user_id) : '');
    const [shift, setShift] = useState(filters.shift || '');
    const [month, setMonth] = useState(defaultMonth);
    const [perPage, setPerPage] = useState(Number(filters.per_page || 10));
    const [loading, setLoading] = useState(false);
    const [previewItem, setPreviewItem] = useState(null);
    const [containerPreview, setContainerPreview] = useState(null);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);
    const [exportMenuOpen, setExportMenuOpen] = useState(false);
    const exportDropdownRef = useRef(null);
    const exportFormRef = useRef(null);
    const fetchAbortRef = useRef(null);
    const requestSeqRef = useRef(0);
    const isFirstSearchMountRef = useRef(true);
    const skipNextSearchEffectRef = useRef(false);
    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount('lolo', csrf_token);

    useEffect(() => () => {
        fetchAbortRef.current?.abort();
    }, []);

    useEffect(() => {
        if (!exportMenuOpen) return;
        const handleClickOutside = (event) => {
            if (exportDropdownRef.current && !exportDropdownRef.current.contains(event.target)) {
                setExportMenuOpen(false);
            }
        };
        const handleKeyDown = (event) => {
            if (event.key === 'Escape') {
                setExportMenuOpen(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        document.addEventListener('keydown', handleKeyDown);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
            document.removeEventListener('keydown', handleKeyDown);
        };
    }, [exportMenuOpen]);

    useEffect(() => {
        if (previewItem || containerPreview || deleteTarget) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => {
            document.body.style.overflow = '';
        };
    }, [previewItem, containerPreview, deleteTarget]);

    const handleConfirmDelete = () => {
        if (!deleteTarget?.lolo_id || deleting) return;
        router.delete(`/super/transaction/lolo/${deleteTarget.lolo_id}`, {
            preserveScroll: true,
            onStart: () => setDeleting(true),
            onFinish: () => setDeleting(false),
            onSuccess: () => {
                setDeleteTarget(null);
                refreshTrashCount();
                visitWithParams({ page: records.current_page || 1 });
            },
        });
    };

    const items = records?.data || [];

    const visitWithParams = async (overrides = {}) => {
        fetchAbortRef.current?.abort();
        const controller = new AbortController();
        fetchAbortRef.current = controller;
        const seq = ++requestSeqRef.current;

        const nextTab = overrides.tab !== undefined ? overrides.tab : activeTab;
        const payload = {
            tab: nextTab,
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            user_id: overrides.user_id !== undefined ? overrides.user_id : userId,
            shift: overrides.shift !== undefined ? overrides.shift : shift,
            month: overrides.month !== undefined ? overrides.month : month,
            per_page: overrides.per_page !== undefined ? overrides.per_page : perPage,
            page: overrides.page !== undefined ? overrides.page : 1,
        };

        setActiveTab(nextTab);
        setLoading(true);
        try {
            const res = await fetch('/super/transaction/lolo/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                signal: controller.signal,
                body: JSON.stringify(payload),
            });
            if (seq === requestSeqRef.current && res.ok) {
                const json = await res.json();
                if (seq === requestSeqRef.current) {
                    if (json?.records) setRecords(json.records);
                    if (json?.counts) setCounts(json.counts);
                    if (Array.isArray(json?.availableMonths)) setMonthOptions(json.availableMonths);
                    if (Array.isArray(json?.staffOptions)) setStaffOptions(json.staffOptions);
                }
            }
        } catch (err) {
            if (err?.name !== 'AbortError') {
                console.error('Gagal memuat data LOLO:', err);
            }
        } finally {
            if (seq === requestSeqRef.current) {
                setLoading(false);
            }
        }
    };

    useEffect(() => {
        if (isFirstSearchMountRef.current) {
            isFirstSearchMountRef.current = false;
            return;
        }
        if (skipNextSearchEffectRef.current) {
            skipNextSearchEffectRef.current = false;
            return;
        }
        const timer = setTimeout(() => {
            visitWithParams({ search, page: 1 });
        }, 300);
        return () => clearTimeout(timer);
    }, [search]);

    const handleTabChange = (tabKey) => {
        if (tabKey === 'trash') {
            setActiveTab('trash');
            refreshTrashCount();
            return;
        }
        visitWithParams({ tab: tabKey, page: 1 });
    };

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        visitWithParams({ search, page: 1 });
    };

    const handleResetFilters = () => {
        const currMonth = getCurrentYearMonth();
        if (search !== '') {
            skipNextSearchEffectRef.current = true;
        }
        setSearch('');
        setUserId('');
        setShift('');
        setMonth(currMonth);
        setPerPage(10);
        visitWithParams({
            tab: activeTab,
            search: '',
            user_id: '',
            shift: '',
            month: currMonth,
            per_page: 10,
            page: 1,
        });
    };

    const goToPage = (pageNum) => {
        if (loading || !pageNum || pageNum < 1 || pageNum > (records.last_page || 1) || pageNum === records.current_page) {
            return;
        }
        visitWithParams({ page: pageNum });
    };

    const handleExport = (format) => {
        setExportMenuOpen(false);
        if (!exportFormRef.current) return;
        exportFormRef.current.action =
            format === 'pdf'
                ? '/super/transaction/lolo/export-pdf'
                : '/super/transaction/lolo/export-excel';
        exportFormRef.current.submit();
    };

    const renderMovementBadge = (movement) => {
        const m = String(movement || '').toLowerCase();
        if (m.includes('relokasi')) {
            return (
                <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle px-2 py-1">
                    <i className="fa-solid fa-arrows-turn-right me-1" aria-hidden="true"></i>
                    Relokasi (Out)
                </span>
            );
        }
        if (m.includes('delivery')) {
            return (
                <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                    <i className="fa-solid fa-truck-arrow-right me-1" aria-hidden="true"></i>
                    Delivery (Out)
                </span>
            );
        }
        return (
            <span className="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">
                <i className="fa-solid fa-truck-ramp-box me-1" aria-hidden="true"></i>
                Receiving (In)
            </span>
        );
    };

    const renderStatusBadge = (st) => {
        const lower = String(st || '').toLowerCase();
        if (lower === 'full') {
            return <span className="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">Full</span>;
        }
        if (lower === 'empty') {
            return <span className="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">Empty</span>;
        }
        return <span className="badge bg-body-tertiary text-body border border-secondary-subtle">{st || '-'}</span>;
    };

    const renderRoDoCell = (row) => {
        const cleanDoc = (v) => {
            const s = String(v ?? '').trim();
            return !s || s === '-' || s === ':' ? '' : s;
        };
        const ro = cleanDoc(row.ro_number);
        const doNum = cleanDoc(row.do_number);
        if (!ro && !doNum) {
            return <span className="text-body-secondary">-</span>;
        }
        return (
            <div className="d-flex flex-column gap-1">
                {ro && (
                    <div className="d-inline-flex align-items-center gap-1 font-monospace fw-semibold text-body text-nowrap">
                        <span className="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle" style={{ fontSize: '10px' }}>RO</span>
                        <span>{ro}</span>
                    </div>
                )}
                {doNum && (
                    <div className="d-inline-flex align-items-center gap-1 font-monospace fw-semibold text-body text-nowrap">
                        <span className="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle" style={{ fontSize: '10px' }}>DO</span>
                        <span>{doNum}</span>
                    </div>
                )}
            </div>
        );
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100">
                {/* Header Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-truck-ramp-box fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Transaksi</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Daftar LOLO Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Catat dan kelola riwayat aktivitas Lift On / Lift Off (LOLO) kontainer (Receiving, Delivery, dan Relokasi).
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-lg-center">
                        <div ref={exportDropdownRef} className="position-relative">
                            <button
                                type="button"
                                onClick={() => setExportMenuOpen((prev) => !prev)}
                                aria-expanded={exportMenuOpen}
                                aria-haspopup="menu"
                                className="btn surface-soft-emerald text-success border border-success-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm cursor-pointer"
                                title="Export data LOLO sesuai filter aktif"
                            >
                                <i className="fa-solid fa-file-export" aria-hidden="true"></i>
                                <span>Export</span>
                                <i
                                    className={`fa-solid fa-chevron-down ms-1 ${exportMenuOpen ? 'fa-rotate-180' : ''}`}
                                    style={{ fontSize: '10px', transition: 'transform 0.15s ease' }}
                                    aria-hidden="true"
                                ></i>
                            </button>

                            {exportMenuOpen && (
                                <div
                                    role="menu"
                                    className="position-absolute end-0 mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg p-1 d-flex flex-column gap-1"
                                    style={{ minWidth: '185px', zIndex: 1050 }}
                                >
                                    <button
                                        type="button"
                                        role="menuitem"
                                        onClick={() => handleExport('excel')}
                                        className="btn btn-sm border-0 bg-transparent text-body rounded-2 px-2 py-2 fs-xs fw-semibold d-flex align-items-center gap-2 text-start w-100 cursor-pointer"
                                    >
                                        <i className="fa-solid fa-file-excel text-success" style={{ width: '16px' }} aria-hidden="true"></i>
                                        <span>Export Excel (.xlsx)</span>
                                    </button>
                                    <button
                                        type="button"
                                        role="menuitem"
                                        onClick={() => handleExport('pdf')}
                                        className="btn btn-sm border-0 bg-transparent text-body rounded-2 px-2 py-2 fs-xs fw-semibold d-flex align-items-center gap-2 text-start w-100 cursor-pointer"
                                    >
                                        <i className="fa-solid fa-file-pdf text-danger" style={{ width: '16px' }} aria-hidden="true"></i>
                                        <span>Export PDF (.pdf)</span>
                                    </button>
                                </div>
                            )}
                        </div>
                        <button
                            type="button"
                            onClick={() => router.visit('/super/transaction/lolo/create')}
                            className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-plus" aria-hidden="true"></i>
                            <span>Tambah LOLO</span>
                        </button>
                    </div>

                    <form
                        ref={exportFormRef}
                        method="POST"
                        action="/super/transaction/lolo/export-excel"
                        className="d-none"
                    >
                        <input type="hidden" name="_token" value={csrf_token || ''} />
                        <input type="hidden" name="tab" value={activeTab === 'trash' ? 'all' : activeTab} />
                        {search.trim() ? <input type="hidden" name="search" value={search.trim()} /> : null}
                        {month ? <input type="hidden" name="month" value={month} /> : null}
                        {shift ? <input type="hidden" name="shift" value={shift} /> : null}
                        {userId ? <input type="hidden" name="user_id" value={userId} /> : null}
                    </form>
                </div>

                {/* 3 Tabs: Semua LOLO, Receiving, Delivery */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                    {TABS.map((t) => {
                        const isActive = activeTab === t.key;
                        const countVal = counts?.[t.key] ?? 0;
                        return (
                            <button
                                key={t.key}
                                type="button"
                                onClick={() => handleTabChange(t.key)}
                                className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isActive
                                        ? 'btn-primary shadow-sm'
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className={t.icon} aria-hidden="true"></i>
                                <span>{t.label}</span>
                                <span
                                    className={`badge rounded-pill ${
                                        isActive ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                                    }`}
                                >
                                    {countVal}
                                </span>
                            </button>
                        );
                    })}
                    <button
                        type="button"
                        onClick={() => handleTabChange('trash')}
                        className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ms-auto ${
                            activeTab === 'trash'
                                ? 'btn-danger shadow-sm'
                                : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                        }`}
                    >
                        <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                        <span>Sampah</span>
                        <span
                            className={`badge rounded-pill ${
                                activeTab === 'trash'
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

                {activeTab === 'trash' ? (
                    <TrashTabPanel
                        module="lolo"
                        moduleLabel="Daftar LOLO"
                        csrfToken={csrf_token}
                        refreshKey={trashRefreshKey}
                        onCountChange={setTrashCount}
                        onRestored={() => visitWithParams({ tab: 'all', page: 1 })}
                    />
                ) : (
                <>
                {/* Filters */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3">
                    <form onSubmit={handleSearchSubmit} className="row g-2 align-items-end flex-xl-nowrap">
                        <div className="col-12 col-xl flex-xl-grow-1" style={{ minWidth: 0 }}>
                            <label className="form-label fs-xs fw-semibold mb-1">Cari Data</label>
                            <div className="input-group input-group-sm">
                                <span className="input-group-text bg-body-tertiary">
                                    <i className="fa-solid fa-magnifying-glass text-body-secondary" aria-hidden="true"></i>
                                </span>
                                <input
                                    type="text"
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    className="form-control"
                                    placeholder="No. Kontainer, RO/DO, Vessel, Nopol..."
                                />
                                {search && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            skipNextSearchEffectRef.current = true;
                                            setSearch('');
                                            visitWithParams({ search: '', page: 1 });
                                        }}
                                        className="btn bg-body-tertiary border border-start-0 border-secondary-subtle text-body-secondary px-2"
                                        title="Hapus Pencarian"
                                        aria-label="Hapus Pencarian"
                                    >
                                        <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                    </button>
                                )}
                            </div>
                        </div>
                        <div className="col-6 col-md-3 col-xl-auto">
                            <label className="form-label fs-xs fw-semibold mb-1">Periode</label>
                            <select
                                value={month}
                                onChange={(e) => {
                                    const val = e.target.value;
                                    setMonth(val);
                                    visitWithParams({ month: val, page: 1 });
                                }}
                                className="form-select form-select-sm w-100 w-xl-auto"
                            >
                                {monthOptions.map((opt) => (
                                    <option key={opt.value} value={opt.value}>
                                        {opt.label}
                                    </option>
                                ))}
                                <option value="all">Semua Bulan</option>
                            </select>
                        </div>
                        <div className="col-6 col-md-3 col-xl-auto">
                            <label className="form-label fs-xs fw-semibold mb-1">Shift</label>
                            <select
                                value={shift}
                                onChange={(e) => {
                                    const val = e.target.value;
                                    setShift(val);
                                    visitWithParams({ shift: val, page: 1 });
                                }}
                                className="form-select form-select-sm w-100 w-xl-auto"
                            >
                                <option value="">Semua Shift</option>
                                <option value="I (08.00 - 16.00)">I (08.00 - 16.00)</option>
                                <option value="II (16.00 - 24.00)">II (16.00 - 24.00)</option>
                                <option value="III (00.00 - 08.00)">III (00.00 - 08.00)</option>
                            </select>
                        </div>
                        <div className="col-6 col-md-3 col-xl-auto" style={{ minWidth: 0 }}>
                            <label className="form-label fs-xs fw-semibold mb-1">Petugas</label>
                            <select
                                value={userId}
                                onChange={(e) => {
                                    const val = e.target.value;
                                    setUserId(val);
                                    visitWithParams({ user_id: val, page: 1 });
                                }}
                                className="form-select form-select-sm w-100 w-xl-auto"
                            >
                                <option value="">Semua Petugas</option>
                                {staffOptions.map((u) => (
                                    <option key={u.user_id} value={String(u.user_id)}>
                                        {u.name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="col-6 col-md-3 col-xl-auto">
                            <label className="form-label fs-xs fw-semibold mb-1">Tampil</label>
                            <select
                                value={perPage}
                                onChange={(e) => {
                                    const val = Number(e.target.value);
                                    setPerPage(val);
                                    visitWithParams({ per_page: val, page: 1 });
                                }}
                                className="form-select form-select-sm w-100 w-xl-auto"
                            >
                                <option value={10}>10 baris</option>
                                <option value={15}>15 baris</option>
                                <option value={25}>25 baris</option>
                                <option value={50}>50 baris</option>
                            </select>
                        </div>
                        <div className="col-12 col-xl-auto">
                            <button
                                type="button"
                                onClick={handleResetFilters}
                                className="btn btn-outline-secondary btn-sm rounded-3 d-inline-flex align-items-center justify-content-center gap-1 px-3 fw-semibold w-100 w-xl-auto"
                                title="Reset Filter ke Awal"
                            >
                                <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                <span>Reset</span>
                            </button>
                        </div>
                    </form>
                </div>

                {/* Table */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {!loading && items.length === 0 ? (
                        <div
                            className="d-flex flex-column align-items-center justify-content-center text-center p-4"
                            style={{ minHeight: '280px' }}
                        >
                            <div className="rounded-circle bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-center mb-3" style={{ width: 56, height: 56 }}>
                                <i className="fa-solid fa-box-open fs-4 text-body-secondary" aria-hidden="true"></i>
                            </div>
                            <h2 className="fs-6 fw-bold text-body mb-1">Belum ada data LOLO</h2>
                            <p className="fs-xs text-body-secondary mb-3">
                                Data untuk kategori ini belum tersedia atau tidak sesuai filter pencarian.
                            </p>
                            <button
                                type="button"
                                onClick={() => router.visit('/super/transaction/lolo/create')}
                                className="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold"
                            >
                                <i className="fa-solid fa-plus me-1" aria-hidden="true"></i>
                                Tambah Data LOLO
                            </button>
                        </div>
                    ) : (
                        <>
                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                    <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                        <tr>
                                            <th className="ps-3 py-3">No</th>
                                            <th className="py-3">Movement</th>
                                            <th className="py-3">Tanggal &amp; Shift</th>
                                            <th className="py-3">No. RO / DO</th>
                                            <th className="py-3">No. Kontainer</th>
                                            <th className="py-3">Petugas</th>
                                            <th className="pe-3 py-3 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {loading ? (
                                            <TableLoadingRow colSpan={7} label="Memuat data LOLO..." />
                                        ) : items.map((row, idx) => {
                                            const rowNumber = (records.from || 1) + idx;
                                            const detailList = Array.isArray(row.containers_list) && row.containers_list.length > 0
                                                ? row.containers_list
                                                : [
                                                    {
                                                        container_number: row.container_number,
                                                        size: row.size,
                                                        status: row.status,
                                                        tonase: row.tonase,
                                                        seal: row.seal,
                                                        grade_name: row.grade_name,
                                                        ownership_name: row.ownership_name,
                                                        category_name: row.category_name,
                                                    },
                                                ];
                                            return (
                                                <tr key={row.lolo_id || idx}>
                                                    <td className="ps-3 text-body-secondary fw-medium">{rowNumber}</td>
                                                    <td>{renderMovementBadge(row.movement_type)}</td>
                                                    <td>
                                                        <div className="fw-semibold text-body">{row.tanggal}</div>
                                                        <div className="text-body-secondary">
                                                            {row.shift} • {row.jam_in_out}
                                                        </div>
                                                    </td>
                                                    <td>{renderRoDoCell(row)}</td>
                                                    <td>
                                                        <div className="d-flex flex-column gap-1">
                                                            {detailList.map((cItem, cIdx) => (
                                                                <button
                                                                    key={`${row.lolo_id}-cn-${cItem.lolo_detail_id || cIdx}`}
                                                                    type="button"
                                                                    onClick={() => setContainerPreview({ row, container: cItem, index: cIdx })}
                                                                    className="btn btn-link p-0 border-0 text-decoration-none d-inline-flex align-items-center gap-1 fw-bold font-monospace text-indigo align-self-start fs-xs"
                                                                    title={`Preview ${cItem.container_number || 'Kontainer'}`}
                                                                    aria-label={`Preview ${cItem.container_number || 'Kontainer'}`}
                                                                >
                                                                    <span>{cItem.container_number || '-'}</span>
                                                                    <i className="fa-solid fa-eye fs-2xs opacity-75" aria-hidden="true"></i>
                                                                </button>
                                                            ))}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div className="fw-medium text-body">{row.staff || '-'}</div>
                                                    </td>
                                                    <td className="pe-3 text-center">
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            <button
                                                                type="button"
                                                                onClick={() => setPreviewItem(row)}
                                                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                                title="Preview Detail"
                                                                aria-label="Preview Detail"
                                                            >
                                                                <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/transaction/lolo/${row.lolo_id}`)}
                                                                className="btn btn-sm bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-2 px-2 py-1"
                                                                title="Halaman Detail"
                                                                aria-label="Halaman Detail"
                                                            >
                                                                <i className="fa-solid fa-file-lines" aria-hidden="true"></i>
                                                            </button>
                                                            {(() => {
                                                                const printMeta = getLoloPrintMeta(row, '/super/transaction/lolo');
                                                                return (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => window.open(printMeta.url, '_blank')}
                                                                        className="btn btn-sm bg-success-subtle text-success-emphasis border border-success-subtle rounded-2 px-2 py-1"
                                                                        title={printMeta.label}
                                                                        aria-label={printMeta.label}
                                                                    >
                                                                        <i className="fa-solid fa-print" aria-hidden="true"></i>
                                                                    </button>
                                                                );
                                                            })()}
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/super/transaction/lolo/${row.lolo_id}/edit`)}
                                                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                title="Edit Data"
                                                                aria-label="Edit Data"
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(row)}
                                                                className="btn btn-sm bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-2 px-2 py-1"
                                                                title="Hapus Data"
                                                                aria-label="Hapus Data"
                                                            >
                                                                <i className="fa-solid fa-trash" aria-hidden="true"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </div>

                            {/* Pagination */}
                            <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                                <div className="text-body-secondary">
                                    Menampilkan <span className="fw-semibold text-body">{records.from || 0}</span> -{' '}
                                    <span className="fw-semibold text-body">{records.to || 0}</span> dari{' '}
                                    <span className="fw-semibold text-body">{records.total || 0}</span> data
                                </div>
                                <TablePagination
                                    currentPage={records.current_page || 1}
                                    totalPages={records.last_page || 1}
                                    onPageChange={goToPage}
                                    disabled={loading}
                                />
                            </div>
                        </>
                    )}
                </div>
                </>
                )}
            </div>

            {/* Modal Preview Detail */}
            {previewItem && typeof document !== 'undefined' && createPortal(
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{ zIndex: 2050 }}
                    onClick={() => setPreviewItem(null)}
                >
                    <div
                        className="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                            <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                <div className="d-flex align-items-center gap-2">
                                    <i className="fa-solid fa-eye text-indigo" aria-hidden="true"></i>
                                    <h5 className="modal-title fs-sm fw-bold mb-0">
                                        Preview Detail LOLO — {previewItem.container_number}
                                    </h5>
                                </div>
                                <button
                                    type="button"
                                    className="btn-close"
                                    aria-label="Tutup"
                                    onClick={() => setPreviewItem(null)}
                                ></button>
                            </div>
                            <div className="modal-body p-4">
                                <div className="row g-3 fs-xs">
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Movement Type</div>
                                        <div>{renderMovementBadge(previewItem.movement_type)}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Tanggal Shift</div>
                                        <div className="fw-semibold text-body">{previewItem.tanggal || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Shift &amp; Jam</div>
                                        <div className="fw-semibold text-body">
                                            {previewItem.shift || '-'} • {previewItem.jam_in_out || '-'}
                                        </div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">No. Kontainer</div>
                                        <div className="fw-bold font-monospace text-body">{previewItem.container_number || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Size &amp; Grade</div>
                                        <div className="fw-semibold text-body">
                                            {previewItem.size || '-'} • {previewItem.grade_name || '-'}
                                        </div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Ownership</div>
                                        <div className="fw-semibold text-body">{previewItem.ownership_name || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Status &amp; Tonase</div>
                                        <div className="d-flex align-items-center gap-2">
                                            {renderStatusBadge(previewItem.status)}
                                            <span className="fw-semibold text-body">
                                                {previewItem.tonase && previewItem.tonase !== '-' ? `${previewItem.tonase} Ton` : '-'}
                                            </span>
                                        </div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">No. RO / No. DO</div>
                                        <div className="fw-semibold font-monospace text-body">
                                            {previewItem.ro_number && previewItem.ro_number !== '-'
                                                ? previewItem.ro_number
                                                : previewItem.do_number && previewItem.do_number !== '-'
                                                    ? previewItem.do_number
                                                    : '-'}
                                        </div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Nomor Seal</div>
                                        <div className="fw-semibold font-monospace text-body">{previewItem.seal || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Komoditi</div>
                                        <div className="fw-semibold text-body">{previewItem.komoditi || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">POL / POD</div>
                                        <div className="fw-semibold font-monospace text-body">
                                            {(previewItem.pol && previewItem.pol !== '-') || (previewItem.pod && previewItem.pod !== '-')
                                                ? `${previewItem.pol || '-'} → ${previewItem.pod || '-'}`
                                                : '-'}
                                        </div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Vessel / Kapal</div>
                                        <div className="fw-semibold text-body">{previewItem.vessel || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Nomor Polisi Truk</div>
                                        <div className="fw-semibold font-monospace text-body">{previewItem.nomor_polisi || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Tally / Field</div>
                                        <div className="fw-semibold text-body">{previewItem.tally || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Shipper / EMKL</div>
                                        <div className="fw-semibold text-body">{previewItem.shipper || '-'}</div>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <div className="text-body-secondary fw-semibold mb-1">Petugas</div>
                                        <div className="fw-semibold text-body">{previewItem.staff || '-'}</div>
                                    </div>
                                    <div className="col-12">
                                        <div className="text-body-secondary fw-semibold mb-1">Keterangan</div>
                                        <div className="p-2 rounded-3 bg-body-tertiary border border-secondary-subtle text-body">
                                            {previewItem.keterangan || '-'}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3 d-flex justify-content-between">
                                <button
                                    type="button"
                                    onClick={() => {
                                        const id = previewItem.lolo_id;
                                        setPreviewItem(null);
                                        router.visit(`/super/transaction/lolo/${id}`);
                                    }}
                                    className="btn btn-primary btn-sm rounded-3 px-3 fw-semibold"
                                >
                                    <i className="fa-solid fa-file-lines me-1" aria-hidden="true"></i>
                                    Buka Halaman Detail
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setPreviewItem(null)}
                                    className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold"
                                >
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>,
                document.body
            )}

            {/* Modal Preview Per Kontainer */}
            {containerPreview && typeof document !== 'undefined' && createPortal((() => {
                const { row, container, index } = containerPreview;
                const effectiveStatus = container.status || (index === 0 ? row.status : '') || '-';
                const isFull = String(effectiveStatus).toLowerCase() === 'full';
                const effectiveTonase = (container.tonase && container.tonase !== '-')
                    ? container.tonase
                    : (index === 0 && row.tonase && row.tonase !== '-' ? row.tonase : '-');
                const effectiveSeal = isFull
                    ? ((container.seal && container.seal !== '-')
                        ? container.seal
                        : (index === 0 && row.seal && row.seal !== '-' ? row.seal : '-'))
                    : '-';
                const effectiveGrade = (container.grade_name && container.grade_name !== '-')
                    ? container.grade_name
                    : (row.grade_name || '-');
                const effectiveOwnership = (container.ownership_name && container.ownership_name !== '-')
                    ? container.ownership_name
                    : (row.ownership_name || '-');
                const effectiveCategory = (container.category_name && container.category_name !== '-')
                    ? container.category_name
                    : '-';

                return (
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setContainerPreview(null)}
                    >
                        <div
                            className="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                            onClick={(e) => e.stopPropagation()}
                        >
                            <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <div className="d-flex align-items-center gap-2">
                                        <i className="fa-solid fa-eye text-indigo" aria-hidden="true"></i>
                                        <h5 className="modal-title fs-sm fw-bold mb-0">
                                            Preview Kontainer — <span className="font-monospace">{container.container_number || '-'}</span>
                                        </h5>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        onClick={() => setContainerPreview(null)}
                                    ></button>
                                </div>
                                <div className="modal-body p-4">
                                    <div className="row g-3 fs-xs">
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">No. Kontainer</div>
                                            <div className="fw-bold font-monospace text-body">{container.container_number || '-'}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Kode Tipe / Size</div>
                                            <div className="fw-semibold font-monospace text-body">{container.size || row.size || '-'}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Grade</div>
                                            <div className="fw-semibold text-body">{effectiveGrade}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Ownership</div>
                                            <div className="fw-semibold text-body">{effectiveOwnership}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Kategori</div>
                                            <div className="fw-semibold text-body">{effectiveCategory}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Status</div>
                                            <div>{renderStatusBadge(effectiveStatus)}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Tonase</div>
                                            <div className="fw-semibold font-monospace text-body">
                                                {effectiveTonase && effectiveTonase !== '-' ? `${effectiveTonase} Ton` : '-'}
                                            </div>
                                        </div>
                                        {isFull && (
                                            <div className="col-6">
                                                <div className="text-body-secondary fw-semibold mb-1">Nomor Seal</div>
                                                <div className="fw-semibold font-monospace text-body">{effectiveSeal}</div>
                                            </div>
                                        )}
                                        <div className="col-12">
                                            <hr className="my-1 border-secondary-subtle" />
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Movement</div>
                                            <div>{renderMovementBadge(row.movement_type)}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Tanggal &amp; Shift</div>
                                            <div className="fw-semibold text-body">
                                                {row.tanggal || '-'} • {row.jam_in_out || '-'}
                                            </div>
                                            <div className="text-body-secondary">{row.shift || '-'}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Nomor Polisi</div>
                                            <div className="fw-semibold font-monospace text-body">{row.nomor_polisi || '-'}</div>
                                        </div>
                                        <div className="col-6">
                                            <div className="text-body-secondary fw-semibold mb-1">Petugas</div>
                                            <div className="fw-semibold text-body">{row.staff || '-'}</div>
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3 d-flex justify-content-between">
                                    <button
                                        type="button"
                                        onClick={() => {
                                            const id = row.lolo_id;
                                            setContainerPreview(null);
                                            router.visit(`/super/transaction/lolo/${id}`);
                                        }}
                                        className="btn btn-primary btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        <i className="fa-solid fa-file-lines me-1" aria-hidden="true"></i>
                                        Buka Halaman Detail
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setContainerPreview(null)}
                                        className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                );
            })(), document.body)}

            {/* Modal Konfirmasi Hapus */}
            {deleteTarget && typeof document !== 'undefined' && createPortal(
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{ zIndex: 2050 }}
                    onClick={() => !deleting && setDeleteTarget(null)}
                >
                    <div
                        className="modal-dialog modal-dialog-centered"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                            <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                <div className="d-flex align-items-center gap-2 text-danger">
                                    <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                                    <h5 className="modal-title fs-sm fw-bold mb-0">Konfirmasi Hapus Data LOLO</h5>
                                </div>
                                <button
                                    type="button"
                                    className="btn-close"
                                    aria-label="Tutup"
                                    disabled={deleting}
                                    onClick={() => setDeleteTarget(null)}
                                ></button>
                            </div>
                            <div className="modal-body p-4 fs-xs">
                                Apakah Anda yakin ingin memindahkan data LOLO untuk kontainer{' '}
                                <span className="fw-bold font-monospace text-body">{deleteTarget.container_number}</span>{' '}
                                ke <strong>Sampah</strong>? Data dapat dipulihkan dalam 30 hari sebelum terhapus permanen secara otomatis.
                            </div>
                            <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                <button
                                    type="button"
                                    disabled={deleting}
                                    onClick={() => setDeleteTarget(null)}
                                    className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    disabled={deleting}
                                    onClick={handleConfirmDelete}
                                    className="btn btn-danger btn-sm rounded-3 px-3 fw-semibold"
                                >
                                    <i className={`fa-solid ${deleting ? 'fa-spinner fa-spin' : 'fa-trash'} me-1`} aria-hidden="true"></i>
                                    {deleting ? 'Menghapus...' : 'Hapus'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>,
                document.body
            )}
        </SuperLayout>
    );
}
