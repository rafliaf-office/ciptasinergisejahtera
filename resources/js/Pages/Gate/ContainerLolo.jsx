import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, usePage } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';
import { getLoloPrintMeta } from '../../Components/loloPrintMeta';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const TABS = [
    { key: 'all', label: 'Semua LOLO', icon: 'fa-solid fa-layer-group' },
    { key: 'receiving', label: 'Receiving', icon: 'fa-solid fa-truck-ramp-box' },
    { key: 'delivery', label: 'Delivery', icon: 'fa-solid fa-truck-arrow-right' },
    { key: 'relokasi', label: 'Relokasi', icon: 'fa-solid fa-arrows-turn-right' },
];

export default function ContainerLolo({
    title = 'Daftar LOLO Kontainer | Gate - Cipta Sinergi Sejahtera',
    records: initialRecords = { data: [], current_page: 1, last_page: 1, per_page: 10, total: 0, from: null, to: null },
    counts: initialCounts = { all: 0, receiving: 0, delivery: 0, relokasi: 0 },
    approvalCounts: initialApprovalCounts = { all: 0, pending: 0, approved: 0, used: 0, rejected: 0 },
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
    const [exportMenuOpen, setExportMenuOpen] = useState(false);
    const exportDropdownRef = useRef(null);
    const exportFormRef = useRef(null);
    const fetchAbortRef = useRef(null);
    const requestSeqRef = useRef(0);
    const isFirstSearchMountRef = useRef(true);
    const skipNextSearchEffectRef = useRef(false);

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

    // Approval states (single-use per data)
    const [approvalCounts, setApprovalCounts] = useState(initialApprovalCounts);
    const [approvalsRecords, setApprovalsRecords] = useState({ data: [], current_page: 1, last_page: 1, per_page: 10, total: 0, from: 0, to: 0 });
    const [approvalStatusFilter, setApprovalStatusFilter] = useState('all');
    const [approvalSearch, setApprovalSearch] = useState('');
    const [approvalLoading, setApprovalLoading] = useState(false);
    const [notice, setNotice] = useState(null);

    const [requestModal, setRequestModal] = useState(null); // { row, actionType: 'edit' | 'delete', previousRejection }
    const [requestReason, setRequestReason] = useState('');
    const [requestSubmitting, setRequestSubmitting] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState(null); // { lolo_id, container_number }
    const [deleting, setDeleting] = useState(false);

    useEffect(() => {
        if (previewItem || containerPreview || requestModal || deleteTarget) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => {
            document.body.style.overflow = '';
        };
    }, [previewItem, containerPreview, requestModal, deleteTarget]);

    const fetchApprovals = async (overrides = {}) => {
        const nextStatus = overrides.status !== undefined ? overrides.status : approvalStatusFilter;
        const payload = {
            status: nextStatus,
            search: (overrides.search !== undefined ? overrides.search : approvalSearch).trim(),
            per_page: 10,
            page: overrides.page !== undefined ? overrides.page : 1,
        };
        setApprovalStatusFilter(nextStatus);
        setApprovalLoading(true);
        try {
            const res = await fetch('/gate/lolo/approvals/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify(payload),
            });
            if (res.ok) {
                const json = await res.json();
                if (json?.records) setApprovalsRecords(json.records);
                if (json?.counts) setApprovalCounts(json.counts);
            }
        } catch (err) {
            console.error('Gagal memuat pengajuan approval:', err);
        } finally {
            setApprovalLoading(false);
        }
    };

    const handleSubmitApprovalRequest = async (e) => {
        e.preventDefault();
        if (!requestModal?.row?.lolo_id || requestSubmitting) return;
        const trimmed = requestReason.trim();
        if (trimmed.length < 5) {
            setNotice({ type: 'error', text: 'Alasan pengajuan minimal 5 karakter.' });
            return;
        }
        setRequestSubmitting(true);
        setNotice(null);
        try {
            const res = await fetch(`/gate/lolo/${requestModal.row.lolo_id}/request-approval`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify({
                    action_type: requestModal.actionType,
                    reason: trimmed,
                }),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.ok) {
                setNotice({ type: 'error', text: json?.message || 'Gagal mengirim pengajuan approval.' });
                return;
            }
            setRequestModal(null);
            setRequestReason('');
            setNotice({ type: 'success', text: json.message || 'Pengajuan approval berhasil dikirim ke SuperAdmin.' });
            await visitWithParams({ tab: activeTab === 'approvals' ? 'all' : activeTab, page: records.current_page || 1 });
            if (activeTab === 'approvals') {
                await fetchApprovals({ page: 1 });
            }
        } catch (err) {
            setNotice({ type: 'error', text: 'Terjadi kesalahan saat mengirim pengajuan approval.' });
        } finally {
            setRequestSubmitting(false);
        }
    };

    const handleConfirmDelete = () => {
        if (!deleteTarget?.lolo_id || deleting) return;
        setDeleting(true);
        router.delete(`/gate/lolo/${deleteTarget.lolo_id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setDeleteTarget(null);
                if (activeTab === 'approvals') {
                    fetchApprovals({ page: 1 });
                } else {
                    visitWithParams({ page: records.current_page || 1 });
                }
            },
            onFinish: () => setDeleting(false),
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
            const res = await fetch('/gate/lolo/data', {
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
                    if (json?.approvalCounts) setApprovalCounts(json.approvalCounts);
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
        if (tabKey === 'approvals') {
            setActiveTab('approvals');
            fetchApprovals({ page: 1 });
            return;
        }
        visitWithParams({ tab: tabKey, page: 1 });
    };

    const approvalBadgeCount = Number(approvalCounts?.pending || 0) + Number(approvalCounts?.approved || 0);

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
                ? '/gate/lolo/export-pdf'
                : '/gate/lolo/export-excel';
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
        <GateLayout title={title}>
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
                            onClick={() => router.visit('/gate/lolo/create')}
                            className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-plus" aria-hidden="true"></i>
                            <span>Tambah LOLO</span>
                        </button>
                    </div>

                    <form
                        ref={exportFormRef}
                        method="POST"
                        action="/gate/lolo/export-excel"
                        className="d-none"
                    >
                        <input type="hidden" name="_token" value={csrf_token || ''} />
                        <input type="hidden" name="tab" value={activeTab === 'approvals' ? 'all' : activeTab} />
                        {search.trim() ? <input type="hidden" name="search" value={search.trim()} /> : null}
                        {month ? <input type="hidden" name="month" value={month} /> : null}
                        {shift ? <input type="hidden" name="shift" value={shift} /> : null}
                        {userId ? <input type="hidden" name="user_id" value={userId} /> : null}
                    </form>
                </div>

                {/* Tabs: Semua LOLO, Receiving, Delivery, Relokasi & Pengajuan Approval */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2">
                    <div className="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center justify-content-xl-between gap-2">
                        <div className="row g-2 flex-grow-1 flex-xl-grow-0">
                            {TABS.map((t) => {
                                const isActive = activeTab === t.key;
                                const countVal = counts?.[t.key] ?? 0;
                                return (
                                    <div key={t.key} className="col-6 col-sm-3 col-xl-auto">
                                        <button
                                            type="button"
                                            onClick={() => handleTabChange(t.key)}
                                            className={`btn w-100 rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap ${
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
                                    </div>
                                );
                            })}
                        </div>
                        <div className="d-grid d-xl-flex flex-xl-shrink-0">
                            <button
                                type="button"
                                onClick={() => handleTabChange('approvals')}
                                className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap ${
                                    activeTab === 'approvals'
                                        ? 'btn-warning text-dark shadow-sm'
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className="fa-solid fa-user-check" aria-hidden="true"></i>
                                <span>Pengajuan Approval</span>
                                <span
                                    className={`badge rounded-pill ${
                                        activeTab === 'approvals'
                                            ? 'bg-white text-dark'
                                            : approvalBadgeCount > 0
                                                ? 'bg-warning text-dark'
                                                : 'bg-secondary-subtle text-body-secondary'
                                    }`}
                                >
                                    {approvalBadgeCount}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                {notice && (
                    <div
                        className={`p-3 rounded-3 border d-flex align-items-center justify-content-between gap-2 fs-xs ${
                            notice.type === 'success'
                                ? 'surface-soft-emerald border-success-subtle text-success'
                                : 'surface-soft-rose border-danger-subtle text-danger'
                        }`}
                    >
                        <div className="d-flex align-items-center gap-2 fw-semibold">
                            <i
                                className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}`}
                                aria-hidden="true"
                            ></i>
                            <span>{notice.text}</span>
                        </div>
                        <button type="button" onClick={() => setNotice(null)} className="btn-close" aria-label="Tutup" />
                    </div>
                )}

                {activeTab === 'approvals' ? (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <select
                                    value={approvalStatusFilter}
                                    onChange={(e) => fetchApprovals({ status: e.target.value, page: 1 })}
                                    className="form-select form-select-sm bg-body"
                                    style={{ width: '160px' }}
                                >
                                    <option value="all">Semua Status ({approvalCounts?.all ?? 0})</option>
                                    <option value="pending">Menunggu ({approvalCounts?.pending ?? 0})</option>
                                    <option value="approved">Disetujui ({approvalCounts?.approved ?? 0})</option>
                                    <option value="used">Sudah Dipakai ({approvalCounts?.used ?? 0})</option>
                                    <option value="rejected">Ditolak ({approvalCounts?.rejected ?? 0})</option>
                                </select>
                                <div className="input-group input-group-sm" style={{ maxWidth: '260px' }}>
                                    <input
                                        type="text"
                                        value={approvalSearch}
                                        onChange={(e) => setApprovalSearch(e.target.value)}
                                        onKeyDown={(e) => e.key === 'Enter' && fetchApprovals({ search: approvalSearch, page: 1 })}
                                        className="form-control bg-body"
                                        placeholder="Cari kontainer / alasan..."
                                    />
                                    <button
                                        type="button"
                                        onClick={() => fetchApprovals({ search: approvalSearch, page: 1 })}
                                        className="btn bg-body border border-start-0 text-body-secondary"
                                    >
                                        <i className="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <button
                                type="button"
                                disabled={approvalLoading}
                                onClick={() => fetchApprovals({ page: approvalsRecords.current_page || 1 })}
                                className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 fw-semibold"
                            >
                                <i className={`fa-solid fa-rotate-right me-1 ${approvalLoading ? 'fa-spin' : ''}`} aria-hidden="true"></i>
                                Refresh
                            </button>
                        </div>

                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                                <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                    <tr>
                                        <th className="ps-3 py-3">Waktu</th>
                                        <th className="py-3">Data LOLO</th>
                                        <th className="py-3">Aksi</th>
                                        <th className="py-3">Alasan Anda</th>
                                        <th className="py-3">Status &amp; Catatan SuperAdmin</th>
                                        <th className="pe-3 py-3 text-center">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {approvalLoading ? (
                                        <TableLoadingRow colSpan={6} label="Memuat pengajuan..." />
                                    ) : (approvalsRecords?.data || []).length > 0 ? (
                                        approvalsRecords.data.map((ap) => (
                                            <tr key={ap.approval_id}>
                                                <td className="ps-3 font-monospace text-body-secondary">{ap.created_at_label}</td>
                                                <td>
                                                    <div className="fw-bold font-monospace text-body">{ap.lolo_snapshot_label}</div>
                                                    <div className="text-body-secondary" style={{ fontSize: '11px' }}>LOLO #{ap.lolo_id}</div>
                                                </td>
                                                <td>
                                                    {ap.action_type === 'delete' ? (
                                                        <span className="badge rounded-pill surface-soft-rose text-danger border border-danger-subtle">Hapus</span>
                                                    ) : (
                                                        <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Edit</span>
                                                    )}
                                                </td>
                                                <td style={{ maxWidth: '220px' }}>{ap.reason}</td>
                                                <td style={{ maxWidth: '240px' }}>
                                                    {ap.status === 'pending' && (
                                                        <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle">Menunggu SuperAdmin</span>
                                                    )}
                                                    {ap.status === 'approved' && (
                                                        <span className="badge rounded-pill surface-soft-emerald text-success border border-success-subtle">Disetujui (1x pakai)</span>
                                                    )}
                                                    {ap.status === 'used' && (
                                                        <span className="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle">Sudah Dipakai</span>
                                                    )}
                                                    {ap.status === 'rejected' && (
                                                        <span className="badge rounded-pill surface-soft-rose text-danger border border-danger-subtle">Ditolak</span>
                                                    )}
                                                    {ap.review_note && (
                                                        <div className="text-body mt-1 fst-italic" style={{ fontSize: '11px' }}>
                                                            &ldquo;{ap.review_note}&rdquo;
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="pe-3 text-center">
                                                    {ap.status === 'approved' && ap.lolo_exists ? (
                                                        ap.action_type === 'edit' ? (
                                                            <button
                                                                type="button"
                                                                onClick={() => router.visit(`/gate/lolo/${ap.lolo_id}/edit`)}
                                                                className="btn btn-sm btn-warning rounded-2 px-2 py-1 fw-semibold"
                                                            >
                                                                <i className="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i>
                                                                Buka Edit
                                                            </button>
                                                        ) : (
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget({ lolo_id: ap.lolo_id, container_number: ap.lolo_snapshot_label })}
                                                                className="btn btn-sm btn-danger rounded-2 px-2 py-1 fw-semibold"
                                                            >
                                                                <i className="fa-solid fa-trash-can me-1" aria-hidden="true"></i>
                                                                Hapus Sekarang
                                                            </button>
                                                        )
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                            </tr>
                                        ))
                                    ) : (
                                        <tr>
                                            <td colSpan={6} className="text-center py-5 text-body-secondary">
                                                Belum ada pengajuan approval.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                        <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                            <div className="text-body-secondary">
                                Menampilkan <span className="fw-semibold text-body">{approvalsRecords.from || 0}</span> -{' '}
                                <span className="fw-semibold text-body">{approvalsRecords.to || 0}</span> dari{' '}
                                <span className="fw-semibold text-body">{approvalsRecords.total || 0}</span> pengajuan
                            </div>
                            <TablePagination
                                currentPage={approvalsRecords.current_page || 1}
                                totalPages={approvalsRecords.last_page || 1}
                                onPageChange={(page) => fetchApprovals({ page })}
                                disabled={approvalLoading}
                            />
                        </div>
                    </div>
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
                                onClick={() => router.visit('/gate/lolo/create')}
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
                                                                onClick={() => router.visit(`/gate/lolo/${row.lolo_id}`)}
                                                                className="btn btn-sm bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-2 px-2 py-1"
                                                                title="Halaman Detail"
                                                                aria-label="Halaman Detail"
                                                            >
                                                                <i className="fa-solid fa-file-lines" aria-hidden="true"></i>
                                                            </button>
                                                            {(() => {
                                                                const printMeta = getLoloPrintMeta(row, '/gate/lolo');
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
                                                            {/* Approval-gated Edit */}
                                                            {(() => {
                                                                const editAp = row.gate_approvals?.edit;
                                                                if (editAp?.status === 'approved') {
                                                                    return (
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => router.visit(`/gate/lolo/${row.lolo_id}/edit`)}
                                                                            className="btn btn-sm btn-warning rounded-2 px-2 py-1 fw-semibold"
                                                                            title="Izin Edit disetujui SuperAdmin (1x pakai)"
                                                                        >
                                                                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                                        </button>
                                                                    );
                                                                }
                                                                if (editAp?.status === 'pending') {
                                                                    return (
                                                                        <button
                                                                            type="button"
                                                                            disabled
                                                                            className="btn btn-sm surface-soft-amber text-warning border border-warning-subtle rounded-2 px-2 py-1"
                                                                            title="Menunggu approval Edit dari SuperAdmin"
                                                                        >
                                                                            <i className="fa-solid fa-clock" aria-hidden="true"></i>
                                                                        </button>
                                                                    );
                                                                }
                                                                return (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => {
                                                                            setRequestReason('');
                                                                            setRequestModal({
                                                                                row,
                                                                                actionType: 'edit',
                                                                                previousRejection: editAp?.status === 'rejected' ? editAp : null,
                                                                            });
                                                                        }}
                                                                        className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-2 px-2 py-1"
                                                                        title={editAp?.status === 'rejected' ? 'Pengajuan Edit ditolak — ajukan ulang' : 'Ajukan Izin Edit ke SuperAdmin'}
                                                                    >
                                                                        <i className="fa-solid fa-lock" aria-hidden="true"></i>
                                                                    </button>
                                                                );
                                                            })()}
                                                            {/* Approval-gated Delete */}
                                                            {(() => {
                                                                const delAp = row.gate_approvals?.delete;
                                                                if (delAp?.status === 'approved') {
                                                                    return (
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => setDeleteTarget({ lolo_id: row.lolo_id, container_number: row.container_number })}
                                                                            className="btn btn-sm btn-danger rounded-2 px-2 py-1 fw-semibold"
                                                                            title="Izin Hapus disetujui SuperAdmin (1x pakai)"
                                                                        >
                                                                            <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                                        </button>
                                                                    );
                                                                }
                                                                if (delAp?.status === 'pending') {
                                                                    return (
                                                                        <button
                                                                            type="button"
                                                                            disabled
                                                                            className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1 opacity-75"
                                                                            title="Menunggu approval Hapus dari SuperAdmin"
                                                                        >
                                                                            <i className="fa-solid fa-clock" aria-hidden="true"></i>
                                                                        </button>
                                                                    );
                                                                }
                                                                return (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => {
                                                                            setRequestReason('');
                                                                            setRequestModal({
                                                                                row,
                                                                                actionType: 'delete',
                                                                                previousRejection: delAp?.status === 'rejected' ? delAp : null,
                                                                            });
                                                                        }}
                                                                        className="btn btn-sm bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-2 px-2 py-1"
                                                                        title={delAp?.status === 'rejected' ? 'Pengajuan Hapus ditolak — ajukan ulang' : 'Ajukan Izin Hapus ke SuperAdmin'}
                                                                    >
                                                                        <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                                    </button>
                                                                );
                                                            })()}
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
                                        router.visit(`/gate/lolo/${id}`);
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
                                            router.visit(`/gate/lolo/${id}`);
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

            {/* Modal Ajukan Approval Edit / Hapus */}
            {requestModal && typeof document !== 'undefined' && createPortal(
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{ zIndex: 2060 }}
                    onClick={() => !requestSubmitting && setRequestModal(null)}
                >
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <form onSubmit={handleSubmitApprovalRequest} className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                            <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                <div className="d-flex align-items-center gap-2">
                                    <i
                                        className={`fa-solid ${requestModal.actionType === 'delete' ? 'fa-trash-can text-danger' : 'fa-pen-to-square text-warning'}`}
                                        aria-hidden="true"
                                    ></i>
                                    <h5 className="modal-title fs-sm fw-bold mb-0">
                                        Ajukan Izin {requestModal.actionType === 'delete' ? 'Hapus' : 'Edit'} ke SuperAdmin
                                    </h5>
                                </div>
                                <button
                                    type="button"
                                    className="btn-close"
                                    aria-label="Tutup"
                                    disabled={requestSubmitting}
                                    onClick={() => setRequestModal(null)}
                                ></button>
                            </div>
                            <div className="modal-body p-4 fs-xs">
                                <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle mb-3">
                                    <div className="text-body-secondary">Data LOLO:</div>
                                    <div className="fw-bold font-monospace text-body">
                                        {requestModal.row.container_number || `LOLO #${requestModal.row.lolo_id}`} (ID #{requestModal.row.lolo_id})
                                    </div>
                                </div>

                                {requestModal.previousRejection && (
                                    <div className="p-2 px-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger mb-3">
                                        <div className="fw-bold mb-1">Pengajuan sebelumnya ditolak:</div>
                                        <div>{requestModal.previousRejection.review_note || 'Tidak ada catatan.'}</div>
                                    </div>
                                )}

                                <label className="form-label fw-semibold mb-1">
                                    Alasan Pengajuan <span className="text-danger">*</span>
                                </label>
                                <textarea
                                    rows={3}
                                    required
                                    minLength={5}
                                    maxLength={500}
                                    value={requestReason}
                                    onChange={(e) => setRequestReason(e.target.value)}
                                    className="form-control form-control-sm"
                                    placeholder={
                                        requestModal.actionType === 'delete'
                                            ? 'Jelaskan mengapa data LOLO ini perlu dihapus...'
                                            : 'Jelaskan perubahan apa yang perlu dilakukan...'
                                    }
                                />
                                <div className="form-text mt-1">
                                    Izin berlaku <strong>1x pakai</strong> khusus untuk data ini setelah disetujui SuperAdmin.
                                </div>
                            </div>
                            <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                <button
                                    type="button"
                                    disabled={requestSubmitting}
                                    onClick={() => setRequestModal(null)}
                                    className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={requestSubmitting}
                                    className={`btn btn-sm rounded-3 px-3 fw-semibold ${requestModal.actionType === 'delete' ? 'btn-danger' : 'btn-warning'}`}
                                >
                                    {requestSubmitting ? 'Mengirim...' : 'Kirim Pengajuan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>,
                document.body
            )}

            {/* Modal Konfirmasi Hapus (Hanya setelah disetujui SuperAdmin) */}
            {deleteTarget && typeof document !== 'undefined' && createPortal(
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{ zIndex: 2060 }}
                    onClick={() => !deleting && setDeleteTarget(null)}
                >
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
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
                                Anda memiliki izin dari SuperAdmin (1x pakai). Yakin ingin menghapus data LOLO{' '}
                                <strong className="font-monospace text-body">{deleteTarget.container_number}</strong>?
                                Data akan dipindahkan ke <strong>Sampah SuperAdmin</strong> dan izin hapus otomatis selesai digunakan.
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
                                    {deleting ? 'Menghapus...' : 'Ya, Hapus Data'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>,
                document.body
            )}
        </GateLayout>
    );
}
