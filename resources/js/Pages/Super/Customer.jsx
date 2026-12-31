import React, { useState, useMemo } from 'react';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import ReactHtmlMount from '../../Components/ReactHtmlMount';

const AVATAR_COLORS = [
    'border surface-soft-indigo text-indigo border-primary-subtle',
    'border surface-soft-cyan text-primary border-info-subtle',
    'border surface-soft-emerald text-success border-success-subtle',
    'border surface-soft-amber text-warning border-warning-subtle',
    'border surface-soft-indigo text-indigo border-primary-subtle',
    'border surface-soft-rose text-danger border-danger-subtle',
];

function getInitials(name = '') {
    const clean = name.replace(/^(PT\.?\s+)/i, '').trim();
    const words = clean.split(/\s+/).filter(Boolean);
    const initials = words
        .slice(0, 2)
        .map((w) => w.charAt(0).toUpperCase())
        .join('');
    return initials || 'CS';
}

function getColorClass(name = '') {
    let hash = 0;
    for (let i = 0; i < name.length; i++) {
        hash = (hash * 31 + name.charCodeAt(i)) | 0;
    }
    return AVATAR_COLORS[Math.abs(hash) % AVATAR_COLORS.length];
}

export default function Customer({
    title,
    htmlContent,
    customers = [],
    search: initialSearch = '',
    statusFilter: initialStatus = '',
    kpi = {},
}) {
    if (htmlContent) {
        return (
            <SuperLayout title={title || 'Master & Data Customer | Super Admin - Cipta Sinergi Sejahtera'}>
                <ReactHtmlMount html={htmlContent} />
            </SuperLayout>
        );
    }
    const { csrf_token } = usePage().props;
    const [searchQuery, setSearchQuery] = useState(initialSearch || '');
    const [statusFilter, setStatusFilter] = useState(initialStatus || '');
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [isDeleting, setIsDeleting] = useState(false);

    const filteredCustomers = useMemo(() => {
        const q = searchQuery.toLowerCase().trim();
        const st = statusFilter.toLowerCase().trim();

        return customers.filter((c) => {
            const name = (c.name || '').toLowerCase();
            const code = (c.customer_code || '').toLowerCase();
            const pic = (c.pic_name || '').toLowerCase();
            const city = (c.city || '').toLowerCase();
            const email = (c.email || '').toLowerCase();
            const rowStatus = (c.status || 'aktif').toLowerCase();

            const matchQuery =
                !q ||
                name.includes(q) ||
                code.includes(q) ||
                pic.includes(q) ||
                city.includes(q) ||
                email.includes(q);
            const matchStatus = !st || rowStatus === st;

            return matchQuery && matchStatus;
        });
    }, [customers, searchQuery, statusFilter]);

    const resetFilters = () => {
        setSearchQuery('');
        setStatusFilter('');
    };

    const handleConfirmDelete = (e) => {
        e.preventDefault();
        if (!deleteTarget) return;
        setIsDeleting(true);
        const targetId = deleteTarget.encrypted_id || deleteTarget.hash_id || deleteTarget.id;
        router.delete(`/super/customer/${targetId}`, {
            onFinish: () => {
                setIsDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    return (
        <SuperLayout title={title || 'Master & Data Customer | Super Admin - Cipta Sinergi Sejahtera'}>
            <div className="bs-stack-4">

                {/* 1. Header Page Title & Primary Actions */}
                <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm">
                            <i className="fa-solid fa-users fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h1 className="fs-3 fw-bold text-body">
                                Manajemen Customer & Shipping Lines
                            </h1>
                            <p className="fs-sm text-body-secondary mt-1">
                                Kelola data mitra pelayaran, kontak PIC, master armada kapal, dan stok kontainer per
                                customer.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/contract')}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-file-contract text-indigo" aria-hidden="true"></i>
                            <span>Kelola Kontrak & Tarif</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit('/super/customer/create')}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo border-0 rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-plus" aria-hidden="true"></i>
                            <span>Tambah Customer</span>
                        </button>
                    </div>
                </div>

                {/* 2. KPI Summary Metrics Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Total Customer
                            </span>
                            <div className="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-users fs-sm" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div className="mt-3 d-flex align-items-baseline gap-2">
                            <span className="fs-2 fw-bold text-body">
                                {kpi.total_customers ?? customers.length}
                            </span>
                            <span className="fs-xs fw-medium text-body-secondary">Mitra Pelayaran</span>
                        </div>
                        <div className="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>
                                Status Aktif:{' '}
                                <strong className="text-success">
                                    {kpi.active_customers ?? customers.length}
                                </strong>
                            </span>
                            <span>•</span>
                            <span>Terdaftar</span>
                        </div>
                    </div>

                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Mitra Aktif Operasional
                            </span>
                            <div className="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-building-circle-check fs-sm" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div className="mt-3 d-flex align-items-baseline gap-2">
                            <span className="fs-2 fw-bold text-success">
                                {kpi.active_customers ?? customers.length}
                            </span>
                            <span className="fs-xs fw-medium text-body-secondary">Shipping Lines</span>
                        </div>
                        <div className="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>
                                Tingkat Keaktifan: <strong className="text-body">100%</strong>
                            </span>
                            <span>•</span>
                            <span className="text-success fw-semibold">Siap Pelayanan</span>
                        </div>
                    </div>

                    <div className="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between">
                            <span className="fs-xs fw-semibold text-uppercase text-body-secondary">
                                Total Armada Kapal
                            </span>
                            <div className="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-ship fs-sm" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div className="mt-3 d-flex align-items-baseline gap-2">
                            <span className="fs-2 fw-bold text-primary">
                                {kpi.total_vessels ?? 16}
                            </span>
                            <span className="fs-xs fw-medium text-body-secondary">Vessels Terdaftar</span>
                        </div>
                        <div className="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>Feeder & Mother Vessel</span>
                            <span>•</span>
                            <span className="text-primary fw-medium">Multi Rute</span>
                        </div>
                    </div>
                </div>

                {/* 3. Filter, Search & Toolbar */}
                <div className="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                    <div className="position-relative w-100 w-96">
                        <div className="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i className="fa-solid fa-magnifying-glass fs-sm" aria-hidden="true"></i>
                        </div>
                        <input autoComplete="off"
                            type="text"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Cari nama perusahaan, kode, PIC, kota..."
                            aria-label="Cari customer"
                            className="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400"
                        />
                    </div>

                    <div className="d-flex align-items-center gap-3 w-100 w-md-auto">
                        <select
                            value={statusFilter}
                            onChange={(e) => setStatusFilter(e.target.value)}
                            aria-label="Filter status customer"
                            className="px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body-secondary"
                        >
                            <option value="">Semua Status</option>
                            <option value="aktif">Status: Aktif</option>
                            <option value="nonaktif">Status: Nonaktif</option>
                        </select>

                        <button
                            type="button"
                            onClick={resetFilters}
                            className="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                            title="Reset Filter"
                            aria-label="Reset filter customer"
                        >
                            <i className="fa-solid fa-rotate-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                {/* 4. Main Customer Table Card */}
                <div className="bg-body rounded-3 shadow-sm border border-secondary-subtle overflow-hidden">
                    <div
                        tabIndex={0}
                        role="region"
                        aria-label="Tabel Daftar Customer dan Shipping Lines"
                        className="table-responsive"
                    >
                        <table className="w-100 text-start border-collapse text-nowrap">
                            <thead className="sticky-top top-0 z-10">
                                <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-uppercase text-body-secondary">
                                    <th scope="col" className="px-3 py-3">
                                        Customer & Perusahaan
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Kontak & PIC
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Master Data Terhubung
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Status
                                    </th>
                                    <th scope="col" className="px-3 py-3 text-end">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bs-divide-y fs-sm text-body-secondary">
                                {filteredCustomers.length > 0 ? (
                                    filteredCustomers.map((cust) => {
                                        const encId = cust.encrypted_id || cust.hash_id || cust.id;
                                        const detailUrl = cust.detail_url || `/super/customer/${encId}`;
                                        const editUrl = cust.edit_url || `/super/customer/${encId}/edit`;
                                        const containersUrl =
                                            cust.containers_url || `/super/customer/${encId}/containers`;
                                        const vesselsUrl = `/super/customer/${encId}/vessels`;
                                        const isActive = (cust.status || 'aktif').toLowerCase() === 'aktif';
                                        const hasLogin = Boolean(cust.has_login || cust.user_id);

                                        return (
                                            <tr
                                                key={cust.id}
                                                className=""
                                            >
                                                <td className="px-3 py-3">
                                                    <div className="d-flex align-items-center gap-3">
                                                        <div
                                                            className={`w-10 h-10 rounded-3 ${getColorClass(
                                                                cust.name
                                                            )} fw-bold d-flex align-items-center justify-content-center fs-sm border shadow-sm flex-shrink-0`}
                                                        >
                                                            {getInitials(cust.name)}
                                                        </div>
                                                        <div>
                                                            <a
                                                                href={detailUrl}
                                                                className="fw-bold text-body d-block"
                                                            >
                                                                {cust.name}
                                                            </a>
                                                            <div className="d-flex align-items-center gap-2 mt-1">
                                                                <span className="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs font-monospace fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                                                    {cust.customer_code || `CUST-${cust.id}`}
                                                                </span>
                                                                <span className="fs-xs text-body-secondary">•</span>
                                                                <span className="fs-xs text-body-secondary">
                                                                    {cust.city || 'Surabaya'}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td className="px-3 py-3">
                                                    <div className="bs-stack-1">
                                                        <span className="fw-medium text-body fs-xs d-flex align-items-center gap-2">
                                                            <i
                                                                className="fa-solid fa-user-tie text-body-secondary fs-2xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                            {cust.pic_name || 'PIC Operasional'}
                                                        </span>
                                                        <span className="d-block fs-xs text-body-secondary font-monospace">
                                                            {cust.email || '-'}
                                                        </span>
                                                        <div className="d-flex align-items-center gap-2 pt-1">
                                                            <span className="fs-2xs text-indigo fw-medium">
                                                                {cust.phone || '-'}
                                                            </span>
                                                            {hasLogin ? (
                                                                <span
                                                                    className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-semibold surface-soft-emerald text-success border border-success-subtle"
                                                                    title="Akses Login Portal Aktif"
                                                                >
                                                                    <i
                                                                        className="fa-solid fa-key fs-2xs"
                                                                        aria-hidden="true"
                                                                    ></i>{' '}
                                                                    Portal Aktif
                                                                </span>
                                                            ) : (
                                                                <span
                                                                    className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-medium bg-body-tertiary text-body-secondary border border-secondary-subtle"
                                                                    title="Belum memiliki akses login portal"
                                                                >
                                                                    <i
                                                                        className="fa-solid fa-lock fs-2xs"
                                                                        aria-hidden="true"
                                                                    ></i>{' '}
                                                                    Tanpa Login
                                                                </span>
                                                            )}
                                                        </div>
                                                    </div>
                                                </td>

                                                <td className="px-3 py-3">
                                                    <div className="d-flex flex-wrap align-items-center gap-2">
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(containersUrl)}
                                                            className="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle"
                                                            title="Master Kontainer Milik Customer"
                                                        >
                                                            <i
                                                                className="fa-solid fa-boxes-stacked fs-2xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                            <span>{cust.containers_count ?? 0} Kontainer</span>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(vesselsUrl)}
                                                            className="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle"
                                                            title="Master Armada Kapal Milik Customer"
                                                        >
                                                            <i
                                                                className="fa-solid fa-ship fs-2xs"
                                                                aria-hidden="true"
                                                            ></i>
                                                            <span>{cust.vessels_count ?? 0} Kapal</span>
                                                        </button>
                                                    </div>
                                                </td>

                                                <td className="px-3 py-3">
                                                    {isActive ? (
                                                        <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle shadow-sm">
                                                            <span className="w-1.5 h-1.5 rounded-pill bg-success text-white me-2 animate-pulse"></span>
                                                            Aktif
                                                        </span>
                                                    ) : (
                                                        <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                                            <span className="w-1.5 h-1.5 rounded-pill bg-secondary me-2"></span>
                                                            Nonaktif
                                                        </span>
                                                    )}
                                                </td>

                                                <td className="px-3 py-3 text-end">
                                                    <div className="d-flex align-items-center justify-content-end gap-2">
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(detailUrl)}
                                                            className="p-2 text-indigo border-0 bg-transparent rounded-3"
                                                            title="Lihat Detail & Master Data Kontainer / Kapal"
                                                        >
                                                            <i className="fa-solid fa-eye fs-sm" aria-hidden="true"></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => router.visit(editUrl)}
                                                            className="p-2 text-warning border-0 bg-transparent rounded-3"
                                                            title="Edit Data Customer"
                                                        >
                                                            <i
                                                                className="fa-solid fa-pen-to-square fs-sm"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setDeleteTarget(cust)}
                                                            className="p-2 text-danger rounded-3 cursor-pointer"
                                                            title="Hapus Customer"
                                                            aria-label={`Hapus ${cust.name}`}
                                                        >
                                                            <i
                                                                className="fa-solid fa-trash-can fs-sm"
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
                                        <td colSpan={5} className="px-3 py-3 text-center text-body-secondary">
                                            <div className="w-12 h-12 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center mx-auto mb-3 fs-4">
                                                <i className="fa-solid fa-users-slash" aria-hidden="true"></i>
                                            </div>
                                            <h4 className="fw-bold text-body fs-6">
                                                Tidak Ada Data Customer Ditemukan
                                            </h4>
                                            <p className="fs-xs text-body-secondary mt-1 max-w-sm mx-auto">
                                                Coba sesuaikan pencarian atau tambahkan customer baru untuk mulai
                                                mengelola kontainer dan kapal mereka.
                                            </p>
                                            <button
                                                type="button"
                                                onClick={() => router.visit('/super/customer/create')}
                                                className="d-inline-flex align-items-center gap-2 mt-3 px-3 py-2 fs-xs fw-semibold text-white btn-indigo border-0 rounded-3"
                                            >
                                                <i className="fa-solid fa-plus" aria-hidden="true"></i> Tambah Customer
                                                Sekarang
                                            </button>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    <div className="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                        <span className="fs-xs text-body-secondary fw-medium">
                            Menampilkan <strong className="text-body">{filteredCustomers.length}</strong> dari{' '}
                            <strong className="text-body">{customers.length}</strong> mitra customer
                        </span>
                        <div className="d-flex align-items-center gap-2 fs-xs text-body-secondary">
                            <span>
                                Klik baris customer atau tombol <strong>Detail</strong> untuk membuka Master Data
                                Kontainer & Kapal mereka.
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {/* Delete Confirmation Modal */}
            {deleteTarget && (
                <div
                    onClick={() => !isDeleting && setDeleteTarget(null)}
                    className="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs animate-in fade-in"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border border-secondary-subtle animate-in zoom-in-95"
                    >
                        <div className="w-12 h-12 rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4 mb-3">
                            <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        </div>
                        <h3 className="fs-5 fw-bold text-body">Hapus Data Customer?</h3>
                        <p className="fs-sm text-body-secondary mt-1 lh-lg">
                            Apakah Anda yakin ingin menghapus data customer{' '}
                            <strong className="text-body fw-semibold">{deleteTarget.name}</strong> (
                            <span className="font-monospace text-body-secondary">
                                {deleteTarget.customer_code || `CUST-${deleteTarget.id}`}
                            </span>
                            )?
                        </p>
                        <div className="p-3 surface-soft-amber rounded-3 border border-warning-subtle text-warning fs-xs mt-3 d-flex align-items-start gap-2">
                            <i className="fa-solid fa-circle-info text-warning mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <span>
                                Tindakan ini akan menghapus akun customer dan referensi terkait dari daftar aktif.
                            </span>
                        </div>

                        <form onSubmit={handleConfirmDelete} className="mt-3 d-flex align-items-center justify-content-end gap-3">
                            <input type="hidden" name="_token" value={csrf_token} />
                            <button
                                type="button"
                                disabled={isDeleting}
                                onClick={() => setDeleteTarget(null)}
                                className="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                disabled={isDeleting}
                                className="px-3 py-2 fs-sm fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer"
                            >
                                {isDeleting ? 'Menghapus...' : 'Ya, Hapus Customer'}
                            </button>
                        </form>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
