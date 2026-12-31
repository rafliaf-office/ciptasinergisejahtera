import React, { useMemo, useState } from 'react';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TablePagination from '../../Components/TablePagination';
import TrashTabPanel, { useTrashCount } from '../../Components/TrashTabPanel';

const ROLE_META = {
    'super-admin': { icon: 'fa-crown', label: 'Super Admin', badgeClass: 'border surface-soft-indigo text-indigo border-primary-subtle' },
    superadmin: { icon: 'fa-crown', label: 'Super Admin', badgeClass: 'border surface-soft-indigo text-indigo border-primary-subtle' },
    admin: { icon: 'fa-shield-halved', label: 'Admin', badgeClass: 'border surface-soft-indigo text-indigo border-primary-subtle' },
    manager: { icon: 'fa-user-tie', label: 'Manager', badgeClass: 'border surface-soft-cyan text-primary border-info-subtle' },
    staff: { icon: 'fa-id-badge', label: 'Staff', badgeClass: 'border surface-soft-emerald text-success border-success-subtle' },
    customer: { icon: 'fa-building', label: 'Customer', badgeClass: 'border surface-soft-amber text-warning border-warning-subtle' },
    operator: { icon: 'fa-user-gear', label: 'Operator', badgeClass: 'border surface-soft-cyan text-info border-info-subtle' },
    finance: { icon: 'fa-file-invoice-dollar', label: 'Finance', badgeClass: 'border surface-soft-emerald text-success border-success-subtle' },
};

const ROLE_ORDER = ['super-admin', 'superadmin', 'admin', 'manager', 'staff', 'customer'];

function getRoleInfo(roleName) {
    const normalized = String(roleName || '').toLowerCase().trim();
    if (ROLE_META[normalized]) return ROLE_META[normalized];
    const label = normalized
        .replace(/[-_]/g, ' ')
        .replace(/\b\w/g, (l) => l.toUpperCase()) || 'User';
    return {
        icon: 'fa-user',
        label,
        badgeClass: 'border bg-body-tertiary text-body-secondary border-secondary-subtle',
    };
}

function getStatusBadge(status) {
    const st = String(status || 'active').toLowerCase();
    if (st === 'active') {
        return { label: 'Active', icon: 'fa-circle-check', cls: 'surface-soft-emerald text-success border-success-subtle' };
    }
    if (st === 'inactive') {
        return { label: 'Inactive', icon: 'fa-clock', cls: 'surface-soft-amber text-warning border-warning-subtle' };
    }
    return { label: 'Banned', icon: 'fa-ban', cls: 'surface-soft-rose text-danger border-danger-subtle' };
}

export default function User({
    title = 'Manajemen Pengguna | Super Admin - Cipta Sinergi Sejahtera',
    usersList = [],
    kpi = { total: 0, active: 0, inactive: 0, banned: 0 },
}) {
    const { auth, csrf_token } = usePage().props;
    const authUserId = Number(auth?.user?.id || 0);

    const [viewTab, setViewTab] = useState('active');
    const [searchQuery, setSearchQuery] = useState('');
    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount('user', csrf_token);
    const [selectedRole, setSelectedRole] = useState('all');
    const [selectedStatus, setSelectedStatus] = useState('');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [sortColumn, setSortColumn] = useState('id');
    const [sortDirection, setSortDirection] = useState('desc');

    // Modals (Quick Status & Delete)
    const [statusTarget, setStatusTarget] = useState(null);
    const [statusValue, setStatusValue] = useState('active');
    const [statusSubmitting, setStatusSubmitting] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const roleTabs = useMemo(() => {
        const counts = {};
        usersList.forEach((u) => {
            const key = String(u.role || 'customer').toLowerCase().trim();
            counts[key] = (counts[key] || 0) + 1;
        });

        const activeKeys = Object.keys(counts).filter((k) => counts[k] > 0);
        activeKeys.sort((a, b) => {
            const ia = ROLE_ORDER.indexOf(a);
            const ib = ROLE_ORDER.indexOf(b);
            if (ia !== -1 && ib !== -1) return ia - ib;
            if (ia !== -1) return -1;
            if (ib !== -1) return 1;
            return a.localeCompare(b);
        });

        return activeKeys.map((key) => ({
            key,
            count: counts[key],
            info: getRoleInfo(key),
        }));
    }, [usersList]);

    const filteredUsers = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        const result = usersList.filter((u) => {
            if (selectedRole !== 'all') {
                const r = String(u.role || 'customer').toLowerCase().trim();
                if (r !== selectedRole) return false;
            }
            if (selectedStatus !== '') {
                const st = String(u.status || 'active').toLowerCase();
                if (st !== selectedStatus) return false;
            }
            if (q) {
                const hay = [u.id, u.name, u.email, u.role, u.customer_name, u.status]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        const dir = sortDirection === 'asc' ? 1 : -1;
        return [...result].sort((a, b) => {
            if (sortColumn === 'id') {
                return (Number(a.id) - Number(b.id)) * dir;
            }
            return String(a[sortColumn] || '').localeCompare(String(b[sortColumn] || '')) * dir;
        });
    }, [usersList, selectedRole, selectedStatus, searchQuery, sortColumn, sortDirection]);

    const totalItems = filteredUsers.length;
    const effectiveSize = pageSize === 'all' ? Math.max(1, totalItems) : Number(pageSize);
    const totalPages = Math.max(1, Math.ceil(totalItems / effectiveSize));
    const safePage = Math.min(currentPage, totalPages);

    const paginatedUsers = useMemo(() => {
        if (pageSize === 'all') return filteredUsers;
        const start = (safePage - 1) * effectiveSize;
        return filteredUsers.slice(start, start + effectiveSize);
    }, [filteredUsers, safePage, effectiveSize, pageSize]);

    const startDisplay = totalItems === 0 ? 0 : (safePage - 1) * effectiveSize + 1;
    const endDisplay = Math.min(safePage * effectiveSize, totalItems);
    const hasFilter = searchQuery !== '' || selectedRole !== 'all' || selectedStatus !== '';

    const handleSort = (col) => {
        if (sortColumn === col) {
            setSortDirection((d) => (d === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortColumn(col);
            setSortDirection('asc');
        }
    };

    const resetFilters = () => {
        setSearchQuery('');
        setSelectedRole('all');
        setSelectedStatus('');
        setCurrentPage(1);
    };

    const openStatusModal = (user) => {
        setStatusTarget(user);
        setStatusValue(String(user.status || 'active').toLowerCase());
    };

    const submitStatusUpdate = (e) => {
        e.preventDefault();
        if (!statusTarget) return;
        setStatusSubmitting(true);
        router.post(
            `/super/user/${statusTarget.id}/status`,
            { status: statusValue },
            {
                preserveScroll: true,
                onFinish: () => {
                    setStatusSubmitting(false);
                    setStatusTarget(null);
                },
            }
        );
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleting(true);
        router.post(
            `/super/user/${deleteTarget.id}/delete`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => {
                    refreshTrashCount();
                },
                onFinish: () => {
                    setDeleting(false);
                    setDeleteTarget(null);
                },
            }
        );
    };

    const sortIcon = (col) => {
        if (sortColumn !== col) return 'fa-solid fa-sort fs-2xs opacity-40';
        return sortDirection === 'asc'
            ? 'fa-solid fa-sort-up fs-2xs text-indigo'
            : 'fa-solid fa-sort-down fs-2xs text-indigo';
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-users-gear fs-4"></i>
                        </div>
                        <div>
                            <div className="d-flex align-items-center gap-2 fs-2xs fw-bold text-uppercase text-indigo mb-1">
                                <span>Manajemen Hak Akses &amp; Akun</span>
                                <span className="text-body-secondary">•</span>
                                <span className="text-body-secondary fw-normal">Database Users</span>
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Daftar Pengguna Sistem</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Kelola data pengguna, peranan (role/level), serta status akun (Active, Inactive, Banned) secara terpusat.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/user/customer/create')}
                            className="btn surface-soft-amber text-warning border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-building fs-xs"></i>
                            <span>Tambah Customer</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit('/super/user/create')}
                            className="btn btn-indigo text-white rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-user-plus fs-xs"></i>
                            <span>Tambah Pengguna</span>
                        </button>
                    </div>
                </div>

                {/* Tab Switcher: Daftar Pengguna | Sampah */}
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
                        <i className="fa-solid fa-users-gear" aria-hidden="true"></i>
                        <span>Daftar Pengguna</span>
                        <span
                            className={`badge rounded-pill ${
                                viewTab === 'active' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'
                            }`}
                        >
                            {usersList.length}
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

                {viewTab === 'trash' ? (
                    <TrashTabPanel
                        module="user"
                        moduleLabel="Pengguna"
                        csrfToken={csrf_token}
                        refreshKey={trashRefreshKey}
                        onCountChange={setTrashCount}
                        onRestored={() => router.reload({ preserveScroll: true })}
                    />
                ) : (
                <>
                {/* KPI Summary Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">Total Pengguna</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-body mb-0">{kpi.total ?? usersList.length}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Seluruh akun terdaftar</p>
                    </div>

                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-success">Pengguna Aktif</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-user-check"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-success mb-0">{kpi.active ?? 0}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Dapat login &amp; beroperasi</p>
                    </div>

                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-warning">Nonaktif (Inactive)</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-user-clock"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-warning mb-0">{kpi.inactive ?? 0}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Akses sementara dimatikan</p>
                    </div>

                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-danger">Diblokir (Banned)</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-user-slash"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-danger mb-0">{kpi.banned ?? 0}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Ditolak saat login</p>
                    </div>
                </div>

                {/* Role Tabs + Filter + Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    {/* Role Navtabs */}
                    <div className="px-3 px-md-4 pt-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <div className="d-flex align-items-center gap-2 overflow-x-auto">
                            <button
                                type="button"
                                onClick={() => {
                                    setSelectedRole('all');
                                    setCurrentPage(1);
                                }}
                                className={`pb-3 px-2 px-sm-3 border-0 border-bottom border-2 bg-transparent fs-xs d-flex align-items-center gap-2 flex-shrink-0 cursor-pointer ${
                                    selectedRole === 'all'
                                        ? 'border-primary fw-bold text-indigo'
                                        : 'border-transparent fw-medium text-body-secondary'
                                }`}
                            >
                                <i className="fa-solid fa-users fs-xs"></i>
                                <span>Semua</span>
                                <span
                                    className={`px-2 py-0.5 fs-2xs rounded-pill font-monospace fw-bold ${
                                        selectedRole === 'all'
                                            ? 'surface-soft-indigo text-indigo'
                                            : 'bg-body-tertiary text-body-secondary'
                                    }`}
                                >
                                    {usersList.length}
                                </span>
                            </button>

                            {roleTabs.map((tab) => {
                                const active = selectedRole === tab.key;
                                return (
                                    <button
                                        key={tab.key}
                                        type="button"
                                        onClick={() => {
                                            setSelectedRole(tab.key);
                                            setCurrentPage(1);
                                        }}
                                        className={`pb-3 px-2 px-sm-3 border-0 border-bottom border-2 bg-transparent fs-xs d-flex align-items-center gap-2 flex-shrink-0 cursor-pointer ${
                                            active
                                                ? 'border-primary fw-bold text-indigo'
                                                : 'border-transparent fw-medium text-body-secondary'
                                        }`}
                                    >
                                        <i className={`fa-solid ${tab.info.icon} fs-xs`}></i>
                                        <span>{tab.info.label}</span>
                                        <span
                                            className={`px-2 py-0.5 fs-2xs rounded-pill font-monospace fw-bold ${
                                                active
                                                    ? 'surface-soft-indigo text-indigo'
                                                    : 'bg-body-tertiary text-body-secondary'
                                            }`}
                                        >
                                            {tab.count}
                                        </span>
                                    </button>
                                );
                            })}
                        </div>

                        <span className="pb-2 d-inline-flex align-items-center gap-2 fs-2xs fw-semibold text-success">
                            <span className="w-2 h-2 rounded-circle bg-success"></span>
                            <span>React JS + Laravel 13</span>
                        </span>
                    </div>

                    {/* Filter Toolbar */}
                    <div className="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                        <div className="position-relative flex-grow-1" style={{ maxWidth: '380px' }}>
                            <i className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"></i>
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari nama, email, customer, role..."
                                className="form-control form-control-sm ps-5 pe-4 py-2 rounded-3 bg-body text-body border-secondary-subtle fs-xs"
                            />
                            {searchQuery && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setSearchQuery('');
                                        setCurrentPage(1);
                                    }}
                                    className="btn btn-link position-absolute top-50 end-0 translate-middle-y text-body-secondary p-1 me-1"
                                    title="Bersihkan"
                                >
                                    <i className="fa-solid fa-circle-xmark fs-xs"></i>
                                </button>
                            )}
                        </div>

                        <div className="d-flex flex-wrap align-items-center gap-2">
                            <select
                                value={selectedStatus}
                                onChange={(e) => {
                                    setSelectedStatus(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-2 px-3 rounded-3 bg-body text-body border-secondary-subtle fs-xs fw-semibold"
                                style={{ width: 'auto' }}
                            >
                                <option value="">Semua Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="banned">Banned</option>
                            </select>

                            <select
                                value={pageSize}
                                onChange={(e) => {
                                    const v = e.target.value;
                                    setPageSize(v === 'all' ? 'all' : Number(v));
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-2 px-3 rounded-3 bg-body text-body border-secondary-subtle fs-xs fw-semibold"
                                style={{ width: 'auto' }}
                            >
                                <option value={10}>Baris: 10</option>
                                <option value={25}>Baris: 25</option>
                                <option value={50}>Baris: 50</option>
                                <option value="all">Baris: Semua</option>
                            </select>

                            {hasFilter && (
                                <button
                                    type="button"
                                    onClick={resetFilters}
                                    className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-1"
                                >
                                    <i className="fa-solid fa-rotate-left fs-2xs"></i>
                                    <span>Reset</span>
                                </button>
                            )}
                        </div>
                    </div>

                    {/* Table */}
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary">
                                <tr>
                                    <th
                                        onClick={() => handleSort('name')}
                                        className="py-3 ps-3 pe-2 fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            Pengguna <i className={sortIcon('name')}></i>
                                        </span>
                                    </th>
                                    <th
                                        onClick={() => handleSort('role')}
                                        className="py-3 px-3 fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            Role / Hak Akses <i className={sortIcon('role')}></i>
                                        </span>
                                    </th>
                                    <th
                                        onClick={() => handleSort('status')}
                                        className="py-3 px-3 fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            Status Akun <i className={sortIcon('status')}></i>
                                        </span>
                                    </th>
                                    <th className="py-3 px-3 fw-bold text-uppercase text-body-secondary">
                                        Customer Terkait
                                    </th>
                                    <th
                                        onClick={() => handleSort('created_at')}
                                        className="py-3 px-3 fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            Terdaftar <i className={sortIcon('created_at')}></i>
                                        </span>
                                    </th>
                                    <th className="py-3 ps-3 pe-3 text-end fw-bold text-uppercase text-body-secondary">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bg-body">
                                {paginatedUsers.length === 0 ? (
                                    <tr>
                                        <td colSpan={6} className="text-center py-5 px-3">
                                            <div className="d-flex flex-column align-items-center justify-content-center py-4">
                                                <div className="w-12 h-12 rounded-4 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center fs-4 mb-2">
                                                    <i className="fa-solid fa-users-slash"></i>
                                                </div>
                                                <p className="fs-sm fw-bold text-body mb-1">
                                                    {usersList.length === 0
                                                        ? 'Belum ada data pengguna'
                                                        : 'Tidak ada pengguna yang cocok dengan filter'}
                                                </p>
                                                <p className="fs-xs text-body-secondary mb-0">
                                                    Coba ubah kata kunci pencarian atau klik tombol Reset.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedUsers.map((u) => {
                                        const rInfo = getRoleInfo(u.role);
                                        const sInfo = getStatusBadge(u.status);
                                        const isSelf = Number(u.id) === authUserId;
                                        return (
                                            <tr key={u.id}>
                                                <td className="py-3 ps-3 pe-2">
                                                    <div className="d-flex align-items-center gap-2">
                                                        <img
                                                            src={u.avatar}
                                                            alt={u.name}
                                                            className="rounded-3 object-fit-cover flex-shrink-0"
                                                            style={{ width: '36px', height: '36px' }}
                                                        />
                                                        <div className="min-w-0">
                                                            <div className="fw-bold text-body d-flex align-items-center gap-1">
                                                                <span className="text-truncate">{u.name}</span>
                                                                {isSelf && (
                                                                    <span className="badge surface-soft-indigo text-indigo fs-2xs">
                                                                        Anda
                                                                    </span>
                                                                )}
                                                            </div>
                                                            <div className="fs-2xs text-body-secondary text-truncate">
                                                                {u.email}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td className="py-3 px-3">
                                                    <span
                                                        className={`d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold ${rInfo.badgeClass}`}
                                                    >
                                                        <i className={`fa-solid ${rInfo.icon} fs-2xs`}></i>
                                                        <span>{u.role || rInfo.label}</span>
                                                    </span>
                                                </td>
                                                <td className="py-3 px-3">
                                                    <button
                                                        type="button"
                                                        onClick={() => openStatusModal(u)}
                                                        className={`btn btn-sm border rounded-pill px-2 py-1 fs-2xs fw-bold d-inline-flex align-items-center gap-1 ${sInfo.cls}`}
                                                        title="Klik untuk ubah status akun"
                                                    >
                                                        <i className={`fa-solid ${sInfo.icon} fs-2xs`}></i>
                                                        <span>{sInfo.label}</span>
                                                    </button>
                                                </td>
                                                <td className="py-3 px-3">
                                                    {u.customer_name ? (
                                                        <span className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 surface-soft-amber text-warning border border-warning-subtle fs-2xs fw-semibold">
                                                            <i className="fa-solid fa-building fs-2xs"></i>
                                                            <span>{u.customer_name}</span>
                                                        </span>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                                <td className="py-3 px-3 text-body-secondary font-monospace">
                                                    {u.created_at || '-'}
                                                </td>
                                                <td className="py-3 ps-3 pe-3 text-end">
                                                    <div className="d-inline-flex align-items-center gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(`/super/user/${u.id}/edit`)}
                                                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-indigo rounded-2 px-2 py-1"
                                                            title="Edit Pengguna"
                                                        >
                                                            <i className="fa-solid fa-pen-to-square fs-xs"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => openStatusModal(u)}
                                                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-warning rounded-2 px-2 py-1"
                                                            title="Ubah Status"
                                                        >
                                                            <i className="fa-solid fa-user-shield fs-xs"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            disabled={isSelf}
                                                            onClick={() => setDeleteTarget(u)}
                                                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-danger rounded-2 px-2 py-1"
                                                            title={isSelf ? 'Tidak dapat menghapus akun sendiri' : 'Hapus Pengguna'}
                                                        >
                                                            <i className="fa-solid fa-trash-can fs-xs"></i>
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

                    {/* Pagination Bar */}
                    <div className="px-3 px-md-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 fs-xs">
                        <div className="text-body-secondary fw-medium">
                            Menampilkan <strong className="text-body">{startDisplay}</strong> -{' '}
                            <strong className="text-body">{endDisplay}</strong> dari{' '}
                            <strong className="text-body">{totalItems}</strong> pengguna
                        </div>

                        {pageSize !== 'all' && totalPages > 1 && (
                            <TablePagination
                                currentPage={safePage}
                                totalPages={totalPages}
                                onPageChange={setCurrentPage}
                            />
                        )}
                    </div>
                </div>
                </>
                )}
            </div>

            {/* MODAL 1: Quick Status Update */}
            {statusTarget && (
                <div
                    className="modal d-block app-modal-backdrop"
                    tabIndex="-1"
                    onClick={() => setStatusTarget(null)}
                >
                    <div className="modal-dialog modal-dialog-centered modal-sm" onClick={(e) => e.stopPropagation()}>
                        <form onSubmit={submitStatusUpdate} className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                            <div className="modal-header border-secondary-subtle">
                                <h5 className="modal-title fs-6 fw-bold">Ubah Status Akun</h5>
                                <button
                                    type="button"
                                    className="btn-close"
                                    onClick={() => setStatusTarget(null)}
                                ></button>
                            </div>
                            <div className="modal-body">
                                <p className="fs-xs text-body-secondary mb-2">
                                    Akun: <strong className="text-body">{statusTarget.name}</strong>
                                </p>
                                <select
                                    value={statusValue}
                                    onChange={(e) => setStatusValue(e.target.value)}
                                    className="form-select form-select-sm"
                                >
                                    <option value="active">Active (Aktif)</option>
                                    <option value="inactive">Inactive (Nonaktif)</option>
                                    <option value="banned">Banned (Diblokir)</option>
                                </select>
                            </div>
                            <div className="modal-footer border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setStatusTarget(null)}
                                    className="btn btn-sm btn-outline-secondary rounded-3"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={statusSubmitting}
                                    className="btn btn-sm btn-indigo text-white rounded-3 px-3"
                                >
                                    {statusSubmitting ? 'Menyimpan...' : 'Simpan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* MODAL 4: Konfirmasi Hapus Pengguna */}
            {deleteTarget && (
                <div
                    className="modal d-block app-modal-backdrop"
                    tabIndex="-1"
                    onClick={() => setDeleteTarget(null)}
                >
                    <div className="modal-dialog modal-dialog-centered modal-sm" onClick={(e) => e.stopPropagation()}>
                        <div className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                            <div className="modal-body text-center p-4">
                                <div className="w-12 h-12 mx-auto rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-4 mb-3">
                                    <i className="fa-solid fa-trash-can"></i>
                                </div>
                                <h6 className="fw-bold text-body">Pindahkan ke Sampah?</h6>
                                <p className="fs-xs text-body-secondary mb-0">
                                    Akun <strong className="text-body">{deleteTarget.name}</strong> akan dipindahkan ke tab <strong>Sampah</strong> dan dapat dipulihkan dalam 30 hari sebelum terhapus permanen secara otomatis.
                                </p>
                            </div>
                            <div className="modal-footer border-secondary-subtle justify-content-center">
                                <button
                                    type="button"
                                    onClick={() => setDeleteTarget(null)}
                                    className="btn btn-sm btn-outline-secondary rounded-3"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    disabled={deleting}
                                    onClick={confirmDelete}
                                    className="btn btn-sm btn-danger rounded-3 px-3"
                                >
                                    {deleting ? 'Menghapus...' : 'Ya, Hapus'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
