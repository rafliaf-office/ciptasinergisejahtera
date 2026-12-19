import React, { useMemo, useState } from 'react';
import { Link, router, useForm, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function getGradeBadgeClass(color) {
    switch (String(color || 'blue').toLowerCase()) {
        case 'emerald':
            return 'border surface-soft-emerald text-success border-success-subtle';
        case 'blue':
            return 'border surface-soft-cyan text-primary border-info-subtle';
        case 'amber':
            return 'border surface-soft-amber text-warning border-warning-subtle';
        case 'rose':
            return 'border surface-soft-rose text-danger border-danger-subtle';
        default:
            return 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
    }
}

function getCategoryBadgeClass(catVal, catColor) {
    if (catVal === 'Free Use' || catVal === 'Sewa') {
        return 'border border-danger-subtle text-danger surface-soft-rose';
    }
    switch (String(catColor || 'blue').toLowerCase()) {
        case 'emerald':
            return 'bg-success text-white shadow-sm';
        case 'indigo':
            return 'btn-indigo text-white shadow-sm';
        case 'amber':
            return 'btn-amber text-white shadow-sm';
        default:
            return 'bg-primary text-white shadow-sm';
    }
}

function getStatusBadgeClass(status) {
    const st = String(status || '').toLowerCase();
    if (['depot out', 'out', 'tidak aktif'].includes(st) || st.includes('depot out')) {
        return 'text-indigo surface-soft-indigo border border-primary-subtle';
    }
    if (st.includes('repair') || st.includes('blocked')) {
        return 'text-danger surface-soft-rose border border-danger-subtle';
    }
    if (st.includes('stuffing') || st.includes('stripping') || st.includes('full') || st.includes('empty') || st.includes('relocat')) {
        return 'text-warning surface-soft-amber border border-warning-subtle';
    }
    return 'text-success surface-soft-emerald border border-success-subtle';
}

function getOwnershipBadgeClass(ownerName) {
    const upper = String(ownerName || '').toUpperCase().trim();
    if (upper === 'RENT') return 'border surface-soft-amber text-warning border-warning-subtle';
    if (upper === 'CUSTOMER') return 'border surface-soft-indigo text-indigo border-primary-subtle';
    if (upper === 'ICON' || upper === 'ICON SENDIRI') return 'border surface-soft-cyan text-primary border-info-subtle';
    return 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
}

function getLocalNowInput() {
    const d = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

export default function ContainerDetail({
    title = 'Detil & Tracking Kontainer',
    item = {},
    trackings = [],
    currentTracking = null,
    formattedTrackingDate = '-',
    containerLogs = [],
    totalContainerLogs = 0,
}) {
    const { auth } = usePage().props;

    // Modals
    const [showTrackingDetail, setShowTrackingDetail] = useState(false);
    const [showAddLog, setShowAddLog] = useState(false);
    const [showAddTracking, setShowAddTracking] = useState(false);

    // Log table state
    const [searchQuery, setSearchQuery] = useState('');
    const [perPage, setPerPage] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);

    // Forms
    const logForm = useForm({
        container_number: item.container_number || '',
        status: 'Depot Out',
        tanggal: getLocalNowInput(),
        user: auth?.user?.name || 'Cipta Sinergi Sejahtera (CSS)',
        depot: item.depot || '',
        voyage: '',
        no_release: '',
        catatan: '',
    });

    const trackingForm = useForm({
        container_number: item.container_number || '',
        status: 'Depot Out',
        tracked_at: getLocalNowInput(),
        description: 'Kontainer sudah diambil dari depo.',
        depot: item.depot || '',
        voyage: '',
        is_current: true,
    });

    const filteredLogs = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return containerLogs;
        return containerLogs.filter((lg) =>
            [lg.tanggal, lg.status, lg.user, lg.catatan, lg.depot, lg.vendor, lg.voyage, lg.no_release]
                .filter(Boolean)
                .some((v) => String(v).toLowerCase().includes(q))
        );
    }, [containerLogs, searchQuery]);

    const totalItems = filteredLogs.length;
    const effectiveSize = perPage === 'all' ? Math.max(1, totalItems) : Number(perPage);
    const totalPages = Math.max(1, Math.ceil(totalItems / effectiveSize));
    const safePage = Math.min(currentPage, totalPages);

    const paginatedLogs = useMemo(() => {
        if (perPage === 'all') return filteredLogs;
        const start = (safePage - 1) * effectiveSize;
        return filteredLogs.slice(start, start + effectiveSize);
    }, [filteredLogs, safePage, effectiveSize, perPage]);

    const startDisplay = totalItems === 0 ? 0 : (safePage - 1) * effectiveSize + 1;
    const endDisplay = Math.min(safePage * effectiveSize, totalItems);

    const handleLogSubmit = (e) => {
        e.preventDefault();
        logForm.post(item.log_store_url, {
            preserveScroll: true,
            onSuccess: () => {
                setShowAddLog(false);
                logForm.reset('voyage', 'no_release', 'catatan');
            },
        });
    };

    const handleTrackingSubmit = (e) => {
        e.preventDefault();
        trackingForm.post(item.tracking_store_url, {
            preserveScroll: true,
            onSuccess: () => {
                setShowAddTracking(false);
                trackingForm.reset('voyage');
            },
        });
    };

    const dispGradeName = item.container_grade_name || item.grade_name || item.grade || '-';
    const catVal = item.category_name || item.kepemilikan || 'ICON';
    const ownerName = item.ownership_name || item.container_ownership || '-';
    const daysNum = Number(item.dwell_days_num || 0);
    const dwellDaysText = item.dwell_days || `${daysNum} hari`;
    const daysBadgeClass =
        daysNum >= 10
            ? 'border border-danger-subtle text-danger surface-soft-rose'
            : daysNum >= 5
            ? 'border border-warning-subtle text-warning surface-soft-amber'
            : 'border border-secondary-subtle text-body-secondary bg-body-tertiary';
    const dwellTooltip = item.receiving_date
        ? item.delivery_date && String(item.cy || 'active').toLowerCase() === 'inactive'
            ? `Dihitung dari Tgl Receiving: ${item.receiving_date} s/d Tgl Delivery: ${item.delivery_date}`
            : `Dihitung dari Tgl Receiving: ${item.receiving_date} s/d Hari Ini (Belum Delivery)`
        : 'Total hari sejak container receiving';

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-3 pb-3 text-body">
                {/* 1. Breadcrumb & Action Buttons */}
                <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-2 fs-xs text-body-secondary flex-wrap">
                        <span>Data Master</span>
                        <span className="opacity-50">/</span>
                        <Link href="/super/container" className="text-decoration-none text-indigo fw-medium">
                            Kontainer
                        </Link>
                        <span className="opacity-50">/</span>
                        <span>Detil</span>
                        <span className="opacity-50">/</span>
                        <span className="fw-semibold text-body">Tracking</span>
                    </div>

                    <div className="d-flex align-items-center gap-2 flex-wrap">
                        <button
                            type="button"
                            onClick={() => window.goBackRealtime('/super/container')}
                            className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-arrow-left fs-2xs"></i>
                            <span>Kembali</span>
                        </button>
                        {item.edit_url && (
                            <button
                                type="button"
                                onClick={() => router.visit(item.edit_url)}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-warning surface-soft-amber border border-warning-subtle rounded-3 shadow-sm"
                            >
                                <i className="fa-solid fa-pen-to-square fs-2xs"></i>
                                <span>Edit Kontainer</span>
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={() => setShowAddTracking(true)}
                            className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-success surface-soft-emerald border border-success-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-plus fs-2xs"></i>
                            <span>Tambah Tracking</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => setShowAddLog(true)}
                            className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-indigo surface-soft-indigo border border-primary-subtle rounded-3 shadow-sm"
                        >
                            <i className="fa-solid fa-plus fs-2xs"></i>
                            <span>Tambah Log</span>
                        </button>
                    </div>
                </div>

                {/* 2. Card Detil Kontainer */}
                <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4">
                    <h2 className="fs-6 fw-bold text-body mb-3">Detil</h2>

                    <div className="row g-3 fs-sm">
                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">No Kontainer:</span>
                            <span className="d-block font-monospace fw-bold text-body fs-sm">
                                {item.container_number || '-'}
                            </span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode Tipe Kontainer:</span>
                            <span className="d-block font-monospace fw-bold text-body fs-sm">
                                {item.type_code || item.size || '-'}
                            </span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Customer:</span>
                            <span className="d-block fw-semibold text-body fs-sm lh-sm">
                                {item.customer || item.customer_name || '-'}
                            </span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nilai:</span>
                            {dispGradeName !== '-' ? (
                                <span
                                    title={item.grade_criteria || ''}
                                    className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold ${getGradeBadgeClass(item.grade_badge_color)}`}
                                >
                                    {dispGradeName}
                                </span>
                            ) : (
                                <span className="fs-xs text-body-secondary">-</span>
                            )}
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Depot:</span>
                            <span className="d-block fw-semibold text-body fs-sm lh-sm">{item.depot || '-'}</span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kepemilikan:</span>
                            <span
                                className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold ${getCategoryBadgeClass(catVal, item.category_color)}`}
                            >
                                {catVal}
                            </span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Status Kontainer:</span>
                            <span
                                className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold ${getStatusBadgeClass(item.status)}`}
                            >
                                {item.status || '-'}
                            </span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Tahun Manufaktur:</span>
                            <span className="d-block fw-semibold text-body fs-sm">
                                {item.tahun_manufaktur || '08/2024'}
                            </span>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Ownership:</span>
                            {ownerName !== '-' ? (
                                <span
                                    className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold ${getOwnershipBadgeClass(ownerName)}`}
                                >
                                    {ownerName}
                                </span>
                            ) : (
                                <span className="d-block fw-semibold text-body-secondary fs-sm">-</span>
                            )}
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Masa / Total Hari:</span>
                            <span
                                title={dwellTooltip}
                                className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold font-monospace ${daysBadgeClass}`}
                            >
                                {dwellDaysText}
                            </span>
                        </div>
                    </div>
                </div>

                {/* 3. Card Tracking Kontainer */}
                <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4">
                    <div className="d-flex align-items-center justify-content-between pb-2">
                        <h2 className="fs-6 fw-bold text-body mb-0">Tracking Kontainer</h2>
                        <button
                            type="button"
                            onClick={() => setShowTrackingDetail(true)}
                            className="btn btn-link p-0 fs-xs fw-semibold text-warning text-decoration-none"
                        >
                            Lihat Detil ({trackings.length})
                        </button>
                    </div>

                    <div className="mt-2 d-flex align-items-start gap-3">
                        <div className="pt-1 flex-shrink-0">
                            <span
                                className="rounded-circle border border-2 border-success bg-body d-inline-block"
                                style={{ width: '14px', height: '14px' }}
                            ></span>
                        </div>
                        <div>
                            <h3 className="fs-sm fw-bold text-success lh-sm mb-1">
                                {currentTracking?.status || item.status || '-'}
                            </h3>
                            <p className="fs-xs text-body-secondary mb-1">
                                {currentTracking?.description || 'Kontainer sudah diambil dari depo.'}
                            </p>
                            <p className="fs-xs text-body-secondary mb-0">{formattedTrackingDate}</p>
                        </div>
                    </div>
                </div>

                {/* 4. Card Tabel Log Kontainer (React JS) */}
                <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4 bs-stack-3">
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                        <div className="d-flex align-items-center gap-2 flex-wrap">
                            <h2 className="fs-6 fw-bold text-body mb-0">Log Kontainer</h2>
                            <span className="px-2 py-1 rounded-2 surface-soft-amber text-warning border border-warning-subtle fs-xs fw-semibold font-monospace">
                                {item.container_number} ({totalContainerLogs})
                            </span>
                        </div>

                        <div className="position-relative" style={{ minWidth: '250px', maxWidth: '320px' }}>
                            <i className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"></i>
                            <input
                                type="text"
                                autoComplete="off"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari status, user, catatan, voyage..."
                                className="form-control form-control-sm ps-5 pe-4 py-2 fs-xs bg-body-tertiary border-secondary-subtle rounded-3"
                            />
                            {searchQuery && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setSearchQuery('');
                                        setCurrentPage(1);
                                    }}
                                    className="btn btn-link position-absolute top-50 end-0 translate-middle-y text-body-secondary p-1 me-1"
                                >
                                    <i className="fa-solid fa-circle-xmark fs-xs"></i>
                                </button>
                            )}
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs">
                            <thead className="bg-body-tertiary">
                                <tr className="text-body-secondary fw-semibold">
                                    <th className="py-2 px-3 text-center" style={{ width: '48px' }}>No</th>
                                    <th className="py-2 px-3 text-nowrap">Tanggal</th>
                                    <th className="py-2 px-3 text-nowrap">Status</th>
                                    <th className="py-2 px-3 text-nowrap">User</th>
                                    <th className="py-2 px-3 text-nowrap">Catatan</th>
                                    <th className="py-2 px-3 text-nowrap">Depot</th>
                                    <th className="py-2 px-3 text-nowrap">Vendor</th>
                                    <th className="py-2 px-3 text-nowrap">Voyage</th>
                                    <th className="py-2 px-3 text-nowrap">No Release</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginatedLogs.length === 0 ? (
                                    <tr>
                                        <td colSpan={9} className="text-center py-5 text-body-secondary">
                                            {containerLogs.length === 0
                                                ? 'Belum ada riwayat log kontainer.'
                                                : 'Tidak ada log yang cocok dengan kata kunci pencarian.'}
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedLogs.map((lg, idx) => {
                                        const rowNo = (safePage - 1) * effectiveSize + idx + 1;
                                        return (
                                            <tr key={lg.id || `${lg.tanggal}-${idx}`}>
                                                <td className="px-3 text-center text-body-secondary">{rowNo}</td>
                                                <td className="px-3 text-nowrap font-monospace">{lg.tanggal}</td>
                                                <td className="px-3 text-nowrap">
                                                    <span
                                                        className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold ${getStatusBadgeClass(lg.status)}`}
                                                    >
                                                        {lg.status}
                                                    </span>
                                                </td>
                                                <td className="px-3">{lg.user}</td>
                                                <td className="px-3">{lg.catatan}</td>
                                                <td className="px-3">{lg.depot}</td>
                                                <td className="px-3">{lg.vendor}</td>
                                                <td className="px-3 font-monospace">{lg.voyage}</td>
                                                <td className="px-3 font-monospace">{lg.no_release}</td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 pt-3 border-top border-secondary-subtle fs-xs text-body-secondary">
                        <div>
                            Menampilkan <strong className="text-body">{startDisplay}</strong> sampai{' '}
                            <strong className="text-body">{endDisplay}</strong> dari{' '}
                            <strong className="text-body">{totalItems}</strong> jumlah data
                        </div>

                        <div className="d-flex align-items-center gap-2 flex-wrap">
                            {perPage !== 'all' && totalPages > 1 && (
                                <div className="d-flex align-items-center gap-1">
                                    <button
                                        type="button"
                                        disabled={safePage <= 1}
                                        onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                        className="btn btn-sm bg-body border border-secondary-subtle px-2 py-1"
                                    >
                                        <i className="fa-solid fa-chevron-left fs-2xs"></i>
                                    </button>
                                    <span className="px-2 fw-semibold text-body">
                                        {safePage} / {totalPages}
                                    </span>
                                    <button
                                        type="button"
                                        disabled={safePage >= totalPages}
                                        onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                        className="btn btn-sm bg-body border border-secondary-subtle px-2 py-1"
                                    >
                                        <i className="fa-solid fa-chevron-right fs-2xs"></i>
                                    </button>
                                </div>
                            )}

                            <select
                                value={perPage}
                                onChange={(e) => {
                                    setPerPage(e.target.value === 'all' ? 'all' : Number(e.target.value));
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm py-1 px-2 fs-xs"
                                style={{ width: 'auto' }}
                            >
                                <option value={10}>10 / halaman</option>
                                <option value={25}>25 / halaman</option>
                                <option value={50}>50 / halaman</option>
                                <option value={100}>100 / halaman</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {/* MODAL 1: Detail Tracking Milestone */}
            {showTrackingDetail && (
                <div className="modal d-block app-modal-backdrop" tabIndex="-1" onClick={() => setShowTrackingDetail(false)}>
                    <div className="modal-dialog modal-dialog-centered modal-dialog-scrollable" onClick={(e) => e.stopPropagation()}>
                        <div className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                            <div className="modal-header border-secondary-subtle">
                                <div>
                                    <h5 className="modal-title fs-6 fw-bold mb-0">Riwayat Tracking Kontainer</h5>
                                    <p className="fs-2xs text-body-secondary mb-0">
                                        Rute &amp; status perjalanan {item.container_number}
                                    </p>
                                </div>
                                <button type="button" className="btn-close" onClick={() => setShowTrackingDetail(false)}></button>
                            </div>
                            <div className="modal-body bs-stack-3">
                                {trackings.length === 0 ? (
                                    <p className="fs-xs text-body-secondary text-center py-3 mb-0">
                                        Belum ada data milestone tracking yang tersimpan.
                                    </p>
                                ) : (
                                    trackings.map((tr, idx) => (
                                        <div key={tr.id || idx} className="d-flex align-items-start gap-3 pb-2 border-bottom border-secondary-subtle">
                                            <span
                                                className={`rounded-circle border border-2 mt-1 flex-shrink-0 ${
                                                    tr.is_current ? 'border-success bg-success' : 'border-secondary-subtle bg-body'
                                                }`}
                                                style={{ width: '12px', height: '12px' }}
                                            ></span>
                                            <div className="flex-grow-1">
                                                <div className="d-flex align-items-center gap-2">
                                                    <span className={`fs-xs fw-bold ${tr.is_current ? 'text-success' : 'text-body'}`}>
                                                        {tr.status}
                                                    </span>
                                                    {tr.is_current && (
                                                        <span className="badge surface-soft-emerald text-success border border-success-subtle fs-2xs">
                                                            Status Saat Ini
                                                        </span>
                                                    )}
                                                </div>
                                                <p className="fs-xs text-body-secondary mb-1 mt-1">{tr.description}</p>
                                                <div className="d-flex flex-wrap gap-3 fs-2xs text-body-secondary">
                                                    <span>
                                                        <i className="fa-regular fa-calendar me-1"></i>
                                                        {tr.tracked_at_display}
                                                    </span>
                                                    {tr.depot && (
                                                        <span>
                                                            <i className="fa-solid fa-location-dot me-1"></i>
                                                            {tr.depot}
                                                        </span>
                                                    )}
                                                    {tr.user && (
                                                        <span>
                                                            <i className="fa-solid fa-user me-1"></i>
                                                            {tr.user}
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    ))
                                )}
                            </div>
                            <div className="modal-footer border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setShowTrackingDetail(false)}
                                    className="btn btn-sm btn-outline-secondary rounded-3"
                                >
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL 2: Tambah Log Kontainer */}
            {showAddLog && (
                <div className="modal d-block app-modal-backdrop" tabIndex="-1" onClick={() => setShowAddLog(false)}>
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <form onSubmit={handleLogSubmit} className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                            <div className="modal-header border-secondary-subtle">
                                <div>
                                    <h5 className="modal-title fs-6 fw-bold mb-0">Tambah Riwayat Log Kontainer</h5>
                                    <p className="fs-2xs text-body-secondary mb-0">
                                        Kontainer {item.container_number}
                                    </p>
                                </div>
                                <button type="button" className="btn-close" onClick={() => setShowAddLog(false)}></button>
                            </div>
                            <div className="modal-body bs-stack-3 fs-xs">
                                <div className="row g-2">
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Status Aktivitas *</label>
                                        <select
                                            required
                                            value={logForm.data.status}
                                            onChange={(e) => logForm.setData('status', e.target.value)}
                                            className="form-select form-select-sm"
                                        >
                                            <option value="Depot Out">Depot Out</option>
                                            <option value="Tersedia">Tersedia</option>
                                            <option value="On Relocated">On Relocated</option>
                                            <option value="Arrival Discharge">Arrival Discharge</option>
                                            <option value="Arrival POD">Arrival POD</option>
                                            <option value="On Ship">On Ship</option>
                                            <option value="Masuk Pelabuhan">Masuk Pelabuhan</option>
                                            <option value="Gate In">Gate In</option>
                                            <option value="Under Repair">Under Repair</option>
                                        </select>
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Tanggal &amp; Waktu *</label>
                                        <input
                                            type="datetime-local"
                                            required
                                            value={logForm.data.tanggal}
                                            onChange={(e) => logForm.setData('tanggal', e.target.value)}
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">User / Petugas</label>
                                        <input
                                            type="text"
                                            value={logForm.data.user}
                                            onChange={(e) => logForm.setData('user', e.target.value)}
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Depot / Lokasi</label>
                                        <input
                                            type="text"
                                            value={logForm.data.depot}
                                            onChange={(e) => logForm.setData('depot', e.target.value)}
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Voyage / Kapal</label>
                                        <input
                                            type="text"
                                            value={logForm.data.voyage}
                                            onChange={(e) => logForm.setData('voyage', e.target.value)}
                                            placeholder="Contoh: INTAN DAYA 17"
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">No Release / RO / DO</label>
                                        <input
                                            type="text"
                                            value={logForm.data.no_release}
                                            onChange={(e) => logForm.setData('no_release', e.target.value)}
                                            placeholder="Contoh: RO5944123"
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-12">
                                        <label className="form-label fw-semibold">Catatan / Remarks</label>
                                        <input
                                            type="text"
                                            value={logForm.data.catatan}
                                            onChange={(e) => logForm.setData('catatan', e.target.value)}
                                            placeholder="Catatan inspeksi atau aktivitas"
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div className="modal-footer border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setShowAddLog(false)}
                                    className="btn btn-sm btn-outline-secondary rounded-3"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={logForm.processing}
                                    className="btn btn-sm btn-indigo text-white rounded-3 px-3"
                                >
                                    {logForm.processing ? 'Menyimpan...' : 'Simpan Log'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* MODAL 3: Tambah / Perbarui Tracking */}
            {showAddTracking && (
                <div className="modal d-block app-modal-backdrop" tabIndex="-1" onClick={() => setShowAddTracking(false)}>
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <form onSubmit={handleTrackingSubmit} className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                            <div className="modal-header border-secondary-subtle">
                                <div>
                                    <h5 className="modal-title fs-6 fw-bold mb-0">Perbarui Tracking Kontainer</h5>
                                    <p className="fs-2xs text-body-secondary mb-0">
                                        Simpan milestone baru ke tabel container_trackings
                                    </p>
                                </div>
                                <button type="button" className="btn-close" onClick={() => setShowAddTracking(false)}></button>
                            </div>
                            <div className="modal-body bs-stack-3 fs-xs">
                                <div className="row g-2">
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Status Milestone *</label>
                                        <select
                                            required
                                            value={trackingForm.data.status}
                                            onChange={(e) => trackingForm.setData('status', e.target.value)}
                                            className="form-select form-select-sm"
                                        >
                                            <option value="Depot Out">Depot Out</option>
                                            <option value="Tersedia">Tersedia</option>
                                            <option value="Arrival Discharge">Arrival Discharge</option>
                                            <option value="Arrival POD">Arrival POD</option>
                                            <option value="On Ship">On Ship</option>
                                            <option value="Masuk Pelabuhan">Masuk Pelabuhan</option>
                                            <option value="Gate In">Gate In</option>
                                        </select>
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Waktu Kejadian *</label>
                                        <input
                                            type="datetime-local"
                                            required
                                            value={trackingForm.data.tracked_at}
                                            onChange={(e) => trackingForm.setData('tracked_at', e.target.value)}
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-12">
                                        <label className="form-label fw-semibold">Deskripsi Milestone *</label>
                                        <input
                                            type="text"
                                            required
                                            value={trackingForm.data.description}
                                            onChange={(e) => trackingForm.setData('description', e.target.value)}
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Depot / Lokasi</label>
                                        <input
                                            type="text"
                                            value={trackingForm.data.depot}
                                            onChange={(e) => trackingForm.setData('depot', e.target.value)}
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label fw-semibold">Voyage / Pelayaran</label>
                                        <input
                                            type="text"
                                            value={trackingForm.data.voyage}
                                            onChange={(e) => trackingForm.setData('voyage', e.target.value)}
                                            placeholder="Contoh: INTAN DAYA 17"
                                            className="form-control form-control-sm"
                                        />
                                    </div>
                                    <div className="col-12 pt-1">
                                        <div className="form-check">
                                            <input
                                                id="react-is-current-chk"
                                                type="checkbox"
                                                checked={trackingForm.data.is_current}
                                                onChange={(e) => trackingForm.setData('is_current', e.target.checked)}
                                                className="form-check-input"
                                            />
                                            <label htmlFor="react-is-current-chk" className="form-check-label text-body-secondary">
                                                Jadikan sebagai status tracking terkini
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div className="modal-footer border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setShowAddTracking(false)}
                                    className="btn btn-sm btn-outline-secondary rounded-3"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={trackingForm.processing}
                                    className="btn btn-sm btn-success text-white rounded-3 px-3"
                                >
                                    {trackingForm.processing ? 'Menyimpan...' : 'Simpan Tracking'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
