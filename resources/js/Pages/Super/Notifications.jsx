import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const TABS = [
    { key: 'all', label: 'Semua', icon: 'fa-solid fa-layer-group' },
    { key: 'unread', label: 'Belum Dibaca', icon: 'fa-solid fa-envelope' },
    { key: 'insert', label: 'Insert', icon: 'fa-solid fa-circle-plus' },
    { key: 'update', label: 'Update', icon: 'fa-solid fa-pen-to-square' },
    { key: 'delete', label: 'Delete', icon: 'fa-solid fa-trash-can' },
    { key: 'other', label: 'Lainnya', icon: 'fa-solid fa-ellipsis' },
];

export function getActionMeta(action) {
    const key = String(action || 'other').toLowerCase();
    switch (key) {
        case 'insert':
            return {
                label: 'INSERT',
                badge: 'bg-success-subtle text-success border border-success-subtle',
                icon: 'fa-solid fa-circle-plus',
            };
        case 'update':
            return {
                label: 'UPDATE',
                badge: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                icon: 'fa-solid fa-pen-to-square',
            };
        case 'delete':
            return {
                label: 'DELETE',
                badge: 'bg-danger-subtle text-danger border border-danger-subtle',
                icon: 'fa-solid fa-trash-can',
            };
        case 'restore':
            return {
                label: 'RESTORE',
                badge: 'bg-info-subtle text-info-emphasis border border-info-subtle',
                icon: 'fa-solid fa-rotate-left',
            };
        case 'import':
            return {
                label: 'IMPORT',
                badge: 'surface-soft-indigo text-indigo border border-primary-subtle',
                icon: 'fa-solid fa-file-import',
            };
        case 'approve':
            return {
                label: 'APPROVE',
                badge: 'bg-success-subtle text-success border border-success-subtle',
                icon: 'fa-solid fa-circle-check',
            };
        case 'reject':
            return {
                label: 'REJECT',
                badge: 'bg-danger-subtle text-danger border border-danger-subtle',
                icon: 'fa-solid fa-circle-xmark',
            };
        default:
            return {
                label: key.toUpperCase(),
                badge: 'bg-secondary-subtle text-body-secondary border border-secondary-subtle',
                icon: 'fa-solid fa-bolt',
            };
    }
}

export default function Notifications({
    title = 'Notifikasi Aktivitas | Super Admin - Cipta Sinergi Sejahtera',
    records: initialRecords = { data: [], current_page: 1, last_page: 1, per_page: 15, total: 0, from: 0, to: 0 },
    counts: initialCounts = { all: 0, unread: 0, insert: 0, update: 0, delete: 0, other: 0 },
    roles: initialRoles = [],
    modules: initialModules = [],
    filters: initialFilters = { tab: 'all', search: '', role: '', module: '', period: 'all', per_page: 15 },
}) {
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [counts, setCounts] = useState(initialCounts);
    const [roles, setRoles] = useState(initialRoles);
    const [modules, setModules] = useState(initialModules);

    const [activeTab, setActiveTab] = useState(initialFilters.tab || 'all');
    const [search, setSearch] = useState(initialFilters.search || '');
    const [roleFilter, setRoleFilter] = useState(initialFilters.role || '');
    const [moduleFilter, setModuleFilter] = useState(initialFilters.module || '');
    const [periodFilter, setPeriodFilter] = useState(initialFilters.period || 'all');
    const [perPage, setPerPage] = useState(Number(initialFilters.per_page || 15));
    const [loading, setLoading] = useState(false);

    const [detailItem, setDetailItem] = useState(null);
    const [confirmClearOpen, setConfirmClearOpen] = useState(false);
    const [busyId, setBusyId] = useState(null);
    const [bulkBusy, setBulkBusy] = useState(false);
    const [notice, setNotice] = useState(null);

    const stateRef = useRef({
        activeTab,
        search,
        roleFilter,
        moduleFilter,
        periodFilter,
        perPage,
        page: initialRecords?.current_page || 1,
    });
    stateRef.current = {
        activeTab,
        search,
        roleFilter,
        moduleFilter,
        periodFilter,
        perPage,
        page: records?.current_page || 1,
    };

    const fetchData = async (overrides = {}, silent = false) => {
        const nextTab = overrides.tab !== undefined ? overrides.tab : stateRef.current.activeTab;
        const nextSearch = overrides.search !== undefined ? overrides.search : stateRef.current.search;
        const nextRole = overrides.role !== undefined ? overrides.role : stateRef.current.roleFilter;
        const nextModule = overrides.module !== undefined ? overrides.module : stateRef.current.moduleFilter;
        const nextPeriod = overrides.period !== undefined ? overrides.period : stateRef.current.periodFilter;
        const nextPerPage = overrides.per_page !== undefined ? overrides.per_page : stateRef.current.perPage;
        const nextPage = overrides.page !== undefined ? overrides.page : 1;

        if (!silent) {
            setActiveTab(nextTab);
            setRoleFilter(nextRole);
            setModuleFilter(nextModule);
            setPeriodFilter(nextPeriod);
            setPerPage(Number(nextPerPage));
            setLoading(true);
        }

        try {
            const res = await fetch('/super/notifications/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify({
                    tab: nextTab,
                    search: String(nextSearch || '').trim(),
                    role: nextRole,
                    module: nextModule,
                    period: nextPeriod,
                    per_page: Number(nextPerPage),
                    page: Number(nextPage),
                }),
            });
            if (res.ok) {
                const json = await res.json();
                if (json?.records) setRecords(json.records);
                if (json?.counts) {
                    setCounts(json.counts);
                    window.dispatchEvent(
                        new CustomEvent('app:notifications-updated', {
                            detail: { unread_count: Number(json.counts.unread || 0) },
                        })
                    );
                }
                if (Array.isArray(json?.roles)) setRoles(json.roles);
                if (Array.isArray(json?.modules)) setModules(json.modules);
            }
        } catch (err) {
            if (!silent) {
                console.error('Gagal memuat notifikasi:', err);
            }
        } finally {
            if (!silent) setLoading(false);
        }
    };

    // Auto-refresh every 30s when visible and no modal open
    useEffect(() => {
        const timer = setInterval(() => {
            if (document.visibilityState === 'visible' && !detailItem && !confirmClearOpen) {
                fetchData({ page: stateRef.current.page }, true);
            }
        }, 30000);
        return () => clearInterval(timer);
    }, [detailItem, confirmClearOpen]);

    useEffect(() => {
        if (!detailItem && !confirmClearOpen) return undefined;
        document.body.style.overflow = 'hidden';
        const onKey = (e) => {
            if (e.key === 'Escape') {
                setDetailItem(null);
                if (!bulkBusy) setConfirmClearOpen(false);
            }
        };
        document.addEventListener('keydown', onKey);
        return () => {
            document.body.style.overflow = '';
            document.removeEventListener('keydown', onKey);
        };
    }, [detailItem, confirmClearOpen, bulkBusy]);

    const handleMarkRead = async (item, markAsRead = true, openTargetAfter = false) => {
        if (!item?.id) return;
        setBusyId(item.id);
        try {
            const res = await fetch(`/super/notifications/${item.id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify({ is_read: markAsRead }),
            });
            if (res.ok) {
                const json = await res.json();
                window.dispatchEvent(
                    new CustomEvent('app:notifications-updated', {
                        detail: { unread_count: Number(json?.unread_count ?? 0) },
                    })
                );
                if (detailItem?.id === item.id) {
                    setDetailItem((prev) => (prev ? { ...prev, is_read: markAsRead } : prev));
                }
                if (openTargetAfter && item.target_url) {
                    router.visit(item.target_url);
                    return;
                }
                await fetchData({ page: records.current_page || 1 }, true);
            }
        } catch (err) {
            setNotice({ type: 'danger', text: 'Gagal memperbarui status notifikasi.' });
        } finally {
            setBusyId(null);
        }
    };

    const handleOpenDetail = (item) => {
        setDetailItem(item);
        if (!item.is_read) {
            handleMarkRead(item, true, false);
        }
    };

    const handleMarkAllRead = async () => {
        if (bulkBusy || Number(counts.unread || 0) === 0) return;
        setBulkBusy(true);
        setNotice(null);
        try {
            const res = await fetch('/super/notifications/read-all', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
            });
            if (res.ok) {
                const json = await res.json();
                window.dispatchEvent(
                    new CustomEvent('app:notifications-updated', { detail: { unread_count: 0 } })
                );
                setNotice({ type: 'success', text: json?.message || 'Semua notifikasi ditandai sudah dibaca.' });
                await fetchData({ page: 1 }, true);
            }
        } catch (err) {
            setNotice({ type: 'danger', text: 'Gagal menandai semua notifikasi.' });
        } finally {
            setBulkBusy(false);
        }
    };

    const handleDelete = async (item) => {
        if (!item?.id || busyId) return;
        setBusyId(item.id);
        setNotice(null);
        try {
            const res = await fetch(`/super/notifications/${item.id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
            });
            if (res.ok) {
                const json = await res.json();
                window.dispatchEvent(
                    new CustomEvent('app:notifications-updated', {
                        detail: { unread_count: Number(json?.unread_count ?? 0) },
                    })
                );
                if (detailItem?.id === item.id) setDetailItem(null);
                setNotice({ type: 'success', text: 'Notifikasi berhasil dihapus.' });
                await fetchData({ page: records.current_page || 1 }, true);
            }
        } catch (err) {
            setNotice({ type: 'danger', text: 'Gagal menghapus notifikasi.' });
        } finally {
            setBusyId(null);
        }
    };

    const handleClearRead = async () => {
        if (bulkBusy) return;
        setBulkBusy(true);
        setNotice(null);
        try {
            const res = await fetch('/super/notifications/clear/read', {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
            });
            if (res.ok) {
                const json = await res.json();
                window.dispatchEvent(
                    new CustomEvent('app:notifications-updated', {
                        detail: { unread_count: Number(json?.unread_count ?? 0) },
                    })
                );
                setNotice({ type: 'success', text: json?.message || 'Notifikasi yang sudah dibaca berhasil dihapus.' });
                setConfirmClearOpen(false);
                await fetchData({ page: 1 }, true);
            }
        } catch (err) {
            setNotice({ type: 'danger', text: 'Gagal menghapus notifikasi yang sudah dibaca.' });
        } finally {
            setBulkBusy(false);
        }
    };

    const handleResetFilters = () => {
        setSearch('');
        fetchData({
            tab: 'all',
            search: '',
            role: '',
            module: '',
            period: 'all',
            per_page: 15,
            page: 1,
        });
    };

    const items = records?.data || [];
    const readCount = Math.max(0, Number(counts.all || 0) - Number(counts.unread || 0));
    const hasActiveFilters =
        search.trim() !== '' || roleFilter !== '' || moduleFilter !== '' || periodFilter !== 'all';

    const changeEntries = detailItem?.changes && typeof detailItem.changes === 'object'
        ? Object.entries(detailItem.changes)
        : [];

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0"
                            style={{ width: '44px', height: '44px' }}
                        >
                            <i className="fa-solid fa-bell fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Aktivitas Sistem</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Notifikasi Aktivitas Pengguna</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Pantau setiap aktivitas insert, update, delete, restore, import, dan approval pengguna secara real-time.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            disabled={loading}
                            onClick={() => fetchData({ page: records.current_page || 1 })}
                            className="btn btn-sm bg-body border border-secondary-subtle text-body rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className={`fa-solid fa-rotate ${loading ? 'fa-spin' : ''}`} aria-hidden="true"></i>
                            <span>Refresh</span>
                        </button>
                        <button
                            type="button"
                            disabled={bulkBusy || Number(counts.unread || 0) === 0}
                            onClick={handleMarkAllRead}
                            className="btn btn-sm btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-check-double" aria-hidden="true"></i>
                            <span>Tandai Semua Dibaca</span>
                        </button>
                        <button
                            type="button"
                            disabled={bulkBusy || readCount === 0}
                            onClick={() => setConfirmClearOpen(true)}
                            className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-broom" aria-hidden="true"></i>
                            <span>Hapus Sudah Dibaca</span>
                        </button>
                    </div>
                </div>

                {notice && (
                    <div
                        className={`alert alert-${notice.type} alert-dismissible rounded-4 border py-2 px-3 fs-xs d-flex align-items-center justify-content-between mb-0`}
                        role="alert"
                    >
                        <span>{notice.text}</span>
                        <button
                            type="button"
                            className="btn-close position-static ms-2 p-1"
                            aria-label="Tutup"
                            onClick={() => setNotice(null)}
                        ></button>
                    </div>
                )}

                {/* Tab Switcher */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                    {TABS.map((t) => {
                        const isActive = activeTab === t.key;
                        const countVal = Number(counts[t.key] || 0);
                        const activeCls =
                            t.key === 'delete'
                                ? 'btn-danger shadow-sm'
                                : t.key === 'unread'
                                  ? 'btn-warning text-dark shadow-sm'
                                  : t.key === 'insert'
                                    ? 'btn-success shadow-sm'
                                    : 'btn-primary shadow-sm';
                        return (
                            <button
                                key={t.key}
                                type="button"
                                onClick={() => fetchData({ tab: t.key, page: 1 })}
                                className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isActive
                                        ? activeCls
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className={t.icon} aria-hidden="true"></i>
                                <span>{t.label}</span>
                                <span
                                    className={`badge rounded-pill ${
                                        isActive
                                            ? 'bg-white text-dark'
                                            : t.key === 'unread' && countVal > 0
                                              ? 'bg-danger-subtle text-danger'
                                              : 'bg-secondary-subtle text-body'
                                    }`}
                                >
                                    {countVal.toLocaleString('id-ID')}
                                </span>
                            </button>
                        );
                    })}
                </div>

                {/* Main Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Filter Bar */}
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            fetchData({ search, page: 1 });
                        }}
                        className="p-3 bg-body-tertiary border-bottom border-secondary-subtle"
                    >
                        <div className="row g-2 align-items-center">
                            <div className="col-12 col-md-4 col-xl-4">
                                <div className="position-relative">
                                    <i
                                        className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"
                                        aria-hidden="true"
                                    ></i>
                                    <input
                                        type="text"
                                        value={search}
                                        onChange={(e) => setSearch(e.target.value)}
                                        placeholder="Cari pengguna, aktivitas, modul, IP..."
                                        className="form-control form-control-sm ps-5 pe-4 py-2 fs-xs rounded-3"
                                    />
                                    {search && (
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setSearch('');
                                                fetchData({ search: '', page: 1 });
                                            }}
                                            aria-label="Hapus pencarian"
                                            className="btn btn-link position-absolute top-50 end-0 translate-middle-y p-1 me-1 text-body-secondary"
                                        >
                                            <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                                        </button>
                                    )}
                                </div>
                            </div>
                            <div className="col-6 col-md-2 col-xl-2">
                                <select
                                    value={roleFilter}
                                    onChange={(e) => fetchData({ role: e.target.value, page: 1 })}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                    aria-label="Filter role pengguna"
                                >
                                    <option value="">Semua Role</option>
                                    {roles.map((r) => (
                                        <option key={r} value={r}>
                                            {r}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-2 col-xl-2">
                                <select
                                    value={moduleFilter}
                                    onChange={(e) => fetchData({ module: e.target.value, page: 1 })}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                    aria-label="Filter modul"
                                >
                                    <option value="">Semua Modul</option>
                                    {modules.map((m) => (
                                        <option key={m} value={m}>
                                            {m}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-2 col-xl-2">
                                <select
                                    value={periodFilter}
                                    onChange={(e) => fetchData({ period: e.target.value, page: 1 })}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                    aria-label="Filter periode"
                                >
                                    <option value="all">Semua Waktu</option>
                                    <option value="today">Hari Ini</option>
                                    <option value="7d">7 Hari Terakhir</option>
                                    <option value="30d">30 Hari Terakhir</option>
                                </select>
                            </div>
                            <div className="col-6 col-md-2 col-xl-2 d-flex align-items-center gap-2 justify-content-end">
                                <select
                                    value={perPage}
                                    onChange={(e) => fetchData({ per_page: Number(e.target.value), page: 1 })}
                                    className="form-select form-select-sm py-2 fs-xs rounded-3 bg-body"
                                    aria-label="Jumlah data per halaman"
                                >
                                    <option value={15}>15 / hal</option>
                                    <option value={25}>25 / hal</option>
                                    <option value={50}>50 / hal</option>
                                    <option value={100}>100 / hal</option>
                                </select>
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={handleResetFilters}
                                        className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-2 py-2 fs-xs"
                                        title="Reset filter"
                                        aria-label="Reset filter"
                                    >
                                        <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                    </button>
                                )}
                            </div>
                        </div>
                    </form>

                    {/* Table */}
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3 text-center" style={{ width: '40px' }}></th>
                                    <th className="px-3 py-3 text-nowrap" style={{ width: '115px' }}>Aksi</th>
                                    <th className="px-3 py-3 text-nowrap" style={{ width: '185px' }}>Pengguna</th>
                                    <th className="px-3 py-3">Modul &amp; Aktivitas</th>
                                    <th className="px-3 py-3 text-nowrap" style={{ width: '175px' }}>Waktu (WIB)</th>
                                    <th className="pe-3 py-3 text-center" style={{ width: '165px' }}>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <TableLoadingRow colSpan={6} label="Memuat notifikasi..." />
                                ) : items.length === 0 ? (
                                    <tr>
                                        <td colSpan={6} className="text-center py-5 text-body-secondary">
                                            <i className="fa-regular fa-bell-slash fs-3 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                            {hasActiveFilters || activeTab !== 'all'
                                                ? 'Tidak ada notifikasi yang sesuai dengan filter.'
                                                : 'Belum ada aktivitas pengguna yang tercatat.'}
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((item) => {
                                        const meta = getActionMeta(item.action);
                                        const isBusy = busyId === item.id;
                                        return (
                                            <tr
                                                key={item.id}
                                                className={!item.is_read ? 'bg-primary-subtle bg-opacity-10' : ''}
                                            >
                                                <td className="ps-3 text-center">
                                                    <span
                                                        className={`d-inline-block rounded-circle ${
                                                            item.is_read ? 'bg-secondary-subtle' : 'bg-danger'
                                                        }`}
                                                        style={{ width: '9px', height: '9px' }}
                                                        title={item.is_read ? 'Sudah dibaca' : 'Belum dibaca'}
                                                    ></span>
                                                </td>
                                                <td className="px-3 text-nowrap">
                                                    <span className={`badge rounded-pill px-2 py-1 fw-bold d-inline-flex align-items-center gap-1 ${meta.badge}`}>
                                                        <i className={meta.icon} aria-hidden="true"></i>
                                                        <span>{meta.label}</span>
                                                    </span>
                                                </td>
                                                <td className="px-3">
                                                    <div className="fw-bold text-body text-truncate" style={{ maxWidth: '175px' }}>
                                                        {item.actor_name}
                                                    </div>
                                                    <span className="badge rounded-pill bg-secondary-subtle text-body-secondary border border-secondary-subtle fw-medium mt-1" style={{ fontSize: '0.68rem' }}>
                                                        {item.actor_role}
                                                    </span>
                                                </td>
                                                <td className="px-3">
                                                    <div className="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                        <span className="badge rounded-2 bg-body-tertiary text-body border border-secondary-subtle fw-semibold" style={{ fontSize: '0.68rem' }}>
                                                            {item.module}
                                                        </span>
                                                        <button
                                                            type="button"
                                                            onClick={() => handleOpenDetail(item)}
                                                            className={`btn btn-link p-0 text-start text-decoration-none fs-xs ${
                                                                item.is_read ? 'fw-semibold text-body' : 'fw-bold text-primary'
                                                            }`}
                                                        >
                                                            {item.title}
                                                        </button>
                                                        {item.affected_count > 1 && (
                                                            <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle" style={{ fontSize: '0.65rem' }}>
                                                                {item.affected_count} data
                                                            </span>
                                                        )}
                                                    </div>
                                                    {item.description && (
                                                        <div className="text-body-secondary text-truncate" style={{ maxWidth: '520px' }}>
                                                            {item.description}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="px-3 text-nowrap">
                                                    <div className="font-monospace text-body fw-medium">
                                                        {item.created_at_display}
                                                    </div>
                                                    <div className="text-body-secondary" style={{ fontSize: '0.68rem' }}>
                                                        {item.relative_time}
                                                    </div>
                                                </td>
                                                <td className="pe-3 text-center">
                                                    <div className="d-inline-flex align-items-center gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => handleOpenDetail(item)}
                                                            className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-2 px-2 py-1"
                                                            title="Lihat Detail"
                                                            aria-label="Lihat Detail"
                                                        >
                                                            <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                        </button>
                                                        {item.target_url && (
                                                            <button
                                                                type="button"
                                                                onClick={() => {
                                                                    if (!item.is_read) {
                                                                        handleMarkRead(item, true, true);
                                                                    } else {
                                                                        router.visit(item.target_url);
                                                                    }
                                                                }}
                                                                className="btn btn-sm surface-soft-indigo text-indigo border border-primary-subtle rounded-2 px-2 py-1"
                                                                title="Buka Halaman Terkait"
                                                                aria-label="Buka Halaman Terkait"
                                                            >
                                                                <i className="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                                            </button>
                                                        )}
                                                        <button
                                                            type="button"
                                                            disabled={isBusy}
                                                            onClick={() => handleMarkRead(item, !item.is_read, false)}
                                                            className={`btn btn-sm rounded-2 px-2 py-1 border ${
                                                                item.is_read
                                                                    ? 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                                                                    : 'bg-success-subtle text-success border-success-subtle'
                                                            }`}
                                                            title={item.is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca'}
                                                            aria-label={item.is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca'}
                                                        >
                                                            <i
                                                                className={`fa-solid ${item.is_read ? 'fa-envelope' : 'fa-check'}`}
                                                                aria-hidden="true"
                                                            ></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            disabled={isBusy}
                                                            onClick={() => handleDelete(item)}
                                                            className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1"
                                                            title="Hapus Notifikasi"
                                                            aria-label="Hapus Notifikasi"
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

                    {/* Footer Pagination */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                        <div>
                            Menampilkan <strong className="text-body">{records.from || 0}</strong> -{' '}
                            <strong className="text-body">{records.to || 0}</strong> dari{' '}
                            <strong className="text-body">{records.total || 0}</strong> notifikasi
                        </div>
                        <TablePagination
                            currentPage={records.current_page || 1}
                            totalPages={records.last_page || 1}
                            onPageChange={(p) => fetchData({ page: p })}
                            disabled={loading}
                        />
                    </div>
                </div>
            </div>

            {/* Detail Modal */}
            {detailItem &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setDetailItem(null)}
                    >
                        <div className="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <div className="d-flex align-items-center gap-2">
                                        {(() => {
                                            const meta = getActionMeta(detailItem.action);
                                            return (
                                                <span className={`badge rounded-pill px-2 py-1 fw-bold ${meta.badge}`}>
                                                    {meta.label}
                                                </span>
                                            );
                                        })()}
                                        <h5 className="modal-title fs-sm fw-bold mb-0 text-body">
                                            Detail Aktivitas #{detailItem.id}
                                        </h5>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        onClick={() => setDetailItem(null)}
                                    ></button>
                                </div>
                                <div className="modal-body p-4 fs-xs">
                                    <div className="mb-3">
                                        <h6 className="fw-bold text-body mb-1">{detailItem.title}</h6>
                                        {detailItem.description && (
                                            <p className="text-body-secondary mb-0">{detailItem.description}</p>
                                        )}
                                    </div>

                                    <div className="row g-3 mb-3">
                                        <div className="col-6 col-md-4">
                                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                                <div className="text-body-secondary fs-2xs fw-semibold mb-1">Pengguna</div>
                                                <div className="fw-bold text-body">{detailItem.actor_name}</div>
                                                {detailItem.actor_email && (
                                                    <div className="text-body-secondary fs-2xs text-break">{detailItem.actor_email}</div>
                                                )}
                                            </div>
                                        </div>
                                        <div className="col-6 col-md-4">
                                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                                <div className="text-body-secondary fs-2xs fw-semibold mb-1">Role &amp; Modul</div>
                                                <div className="fw-bold text-body">{detailItem.actor_role}</div>
                                                <div className="text-body-secondary fs-2xs">{detailItem.module}</div>
                                            </div>
                                        </div>
                                        <div className="col-12 col-md-4">
                                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                                <div className="text-body-secondary fs-2xs fw-semibold mb-1">Waktu (WIB)</div>
                                                <div className="fw-bold font-monospace text-body">{detailItem.created_at_display}</div>
                                                <div className="text-body-secondary fs-2xs">{detailItem.relative_time}</div>
                                            </div>
                                        </div>
                                        <div className="col-6 col-md-4">
                                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                                <div className="text-body-secondary fs-2xs fw-semibold mb-1">HTTP / IP</div>
                                                <div className="font-monospace text-body fw-semibold">
                                                    {detailItem.http_method || '-'} • {detailItem.ip_address || '-'}
                                                </div>
                                            </div>
                                        </div>
                                        <div className="col-6 col-md-8">
                                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                                <div className="text-body-secondary fs-2xs fw-semibold mb-1">Endpoint / Route</div>
                                                <div className="font-monospace text-body text-break">
                                                    {detailItem.url || '-'}
                                                    {detailItem.route_name ? ` (${detailItem.route_name})` : ''}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {changeEntries.length > 0 && (
                                        <div>
                                            <div className="fw-bold text-body mb-2">
                                                <i className="fa-solid fa-code-compare me-1 text-indigo" aria-hidden="true"></i>
                                                Perubahan Data ({changeEntries.length} kolom)
                                            </div>
                                            <div className="table-responsive rounded-3 border border-secondary-subtle">
                                                <table className="table table-sm table-bordered mb-0 fs-xs text-nowrap">
                                                    <thead className="bg-body-tertiary">
                                                        <tr>
                                                            <th className="px-3 py-2" style={{ width: '28%' }}>Kolom</th>
                                                            <th className="px-3 py-2" style={{ width: '36%' }}>Nilai Lama</th>
                                                            <th className="px-3 py-2" style={{ width: '36%' }}>Nilai Baru</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {changeEntries.map(([field, diff]) => (
                                                            <tr key={field}>
                                                                <td className="px-3 py-2 font-monospace fw-semibold text-body">
                                                                    {field}
                                                                </td>
                                                                <td className="px-3 py-2 font-monospace text-danger text-break">
                                                                    {diff?.old !== null && diff?.old !== undefined && diff?.old !== ''
                                                                        ? String(diff.old)
                                                                        : '-'}
                                                                </td>
                                                                <td className="px-3 py-2 font-monospace text-success text-break">
                                                                    {diff?.new !== null && diff?.new !== undefined && diff?.new !== ''
                                                                        ? String(diff.new)
                                                                        : '-'}
                                                                </td>
                                                            </tr>
                                                        ))}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    )}
                                </div>
                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3 d-flex justify-content-between">
                                    <div>
                                        {detailItem.target_url && (
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    const dest = detailItem.target_url;
                                                    setDetailItem(null);
                                                    router.visit(dest);
                                                }}
                                                className="btn btn-primary btn-sm rounded-3 px-3 fw-semibold"
                                            >
                                                <i className="fa-solid fa-arrow-up-right-from-square me-1" aria-hidden="true"></i>
                                                Buka Halaman Terkait
                                            </button>
                                        )}
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => setDetailItem(null)}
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

            {/* Confirm Clear Read Modal */}
            {confirmClearOpen &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal fade show d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => !bulkBusy && setConfirmClearOpen(false)}
                    >
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                    <h5 className="modal-title fs-sm fw-bold mb-0 text-danger">
                                        <i className="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>
                                        Hapus Notifikasi Sudah Dibaca?
                                    </h5>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        disabled={bulkBusy}
                                        onClick={() => setConfirmClearOpen(false)}
                                    ></button>
                                </div>
                                <div className="modal-body p-4 fs-xs">
                                    Sebanyak <strong>{readCount}</strong> notifikasi yang sudah dibaca akan dihapus permanen. Notifikasi yang belum dibaca tetap tersimpan.
                                </div>
                                <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                    <button
                                        type="button"
                                        disabled={bulkBusy}
                                        onClick={() => setConfirmClearOpen(false)}
                                        className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        disabled={bulkBusy}
                                        onClick={handleClearRead}
                                        className="btn btn-danger btn-sm rounded-3 px-3 fw-semibold"
                                    >
                                        {bulkBusy ? 'Menghapus...' : 'Hapus Sekarang'}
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
