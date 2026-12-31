import React, { useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, useForm, usePage } from '@inertiajs/react';
import TablePagination from './TablePagination';

function getGradeBadgeClass(color) {
    switch (String(color || 'amber').toLowerCase()) {
        case 'emerald':
        case 'green':
            return 'border surface-soft-emerald text-success border-success-subtle';
        case 'blue':
        case 'cyan':
            return 'border surface-soft-cyan text-primary border-info-subtle';
        case 'rose':
        case 'red':
            return 'border surface-soft-rose text-danger border-danger-subtle';
        case 'amber':
        case 'yellow':
        case 'orange':
            return 'border surface-soft-amber text-warning border-warning-subtle';
        default:
            return 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
    }
}

function getStatusBadgeClass(status) {
    const st = String(status || '').toLowerCase();
    if (st.includes('depot out') || st === 'out' || st === 'tidak aktif' || st === 'inactive') {
        return 'text-indigo surface-soft-indigo border border-primary-subtle';
    }
    if (st.includes('repair') || st.includes('blocked') || st.includes('damage')) {
        return 'text-danger surface-soft-rose border border-danger-subtle';
    }
    if (
        st.includes('stuffing') ||
        st.includes('stripping') ||
        st.includes('full') ||
        st.includes('empty') ||
        st.includes('relocat')
    ) {
        return 'text-warning surface-soft-amber border border-warning-subtle';
    }
    return 'text-success surface-soft-emerald border border-success-subtle';
}

function getLocalNowInput() {
    const d = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function buildPageNumbers(currentPage, totalPages) {
    if (totalPages <= 5) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }
    const pages = new Set([1, totalPages, currentPage]);
    if (currentPage - 1 > 1) pages.add(currentPage - 1);
    if (currentPage + 1 < totalPages) pages.add(currentPage + 1);
    const sorted = Array.from(pages).sort((a, b) => a - b);
    const result = [];
    for (let i = 0; i < sorted.length; i += 1) {
        if (i > 0 && sorted[i] - sorted[i - 1] > 1) {
            result.push('...');
        }
        result.push(sorted[i]);
    }
    return result;
}

export default function ContainerDetailView({
    item = {},
    trackings = [],
    currentTracking = null,
    formattedTrackingDate = '-',
    containerLogs = [],
    totalContainerLogs = 0,
    backUrl = '/',
    canManage = false,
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

    // Forms (hanya dipakai jika canManage === true)
    const logForm = useForm({
        container_number: item.container_number || '',
        status: 'Depot Out',
        tanggal: getLocalNowInput(),
        user: auth?.user?.name || 'Cipta Sinergi Sejahtera (CSS)',
        depot: item.depot && item.depot !== '-' ? item.depot : '',
        voyage: '',
        no_release: '',
        catatan: '',
    });

    const trackingForm = useForm({
        container_number: item.container_number || '',
        status: 'Depot Out',
        tracked_at: getLocalNowInput(),
        description: 'Kontainer sudah diambil dari depo.',
        depot: item.depot && item.depot !== '-' ? item.depot : '',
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
    const pageNumbers = buildPageNumbers(safePage, totalPages);

    const handleLogSubmit = (e) => {
        e.preventDefault();
        if (!item.log_store_url) return;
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
        if (!item.tracking_store_url) return;
        trackingForm.post(item.tracking_store_url, {
            preserveScroll: true,
            onSuccess: () => {
                setShowAddTracking(false);
                trackingForm.reset('voyage');
            },
        });
    };

    const dispGradeName = item.grade_name && item.grade_name !== '' ? item.grade_name : '-';
    const ownerDisplay = item.ownership_name && item.ownership_name !== '' ? item.ownership_name : '-';

    return (
        <div className="bs-stack-3 pb-4 text-body">
            {/* 1. Header Bar: Back arrow + Kontainer - {container_number} */}
            <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                <div className="d-flex align-items-center gap-2">
                    <button
                        type="button"
                        onClick={() => router.visit(backUrl)}
                        className="btn btn-sm btn-link text-body-secondary text-decoration-none p-1 d-inline-flex align-items-center justify-content-center rounded-2"
                        title="Kembali ke Daftar Kontainer"
                        aria-label="Kembali"
                    >
                        <i className="fa-solid fa-arrow-left fs-5" aria-hidden="true"></i>
                    </button>
                    <h1 className="h5 fw-bold text-body mb-0">
                        Kontainer - {item.container_number || '-'}
                    </h1>
                </div>

                {canManage && (
                    <div className="d-flex align-items-center gap-2 flex-wrap">
                        {item.edit_url && (
                            <button
                                type="button"
                                onClick={() => router.visit(item.edit_url)}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-warning surface-soft-amber border border-warning-subtle rounded-3 shadow-sm"
                            >
                                <i className="fa-solid fa-pen-to-square fs-2xs" aria-hidden="true"></i>
                                <span>Edit Kontainer</span>
                            </button>
                        )}
                        {item.tracking_store_url && (
                            <button
                                type="button"
                                onClick={() => setShowAddTracking(true)}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-success surface-soft-emerald border border-success-subtle rounded-3 shadow-sm"
                            >
                                <i className="fa-solid fa-plus fs-2xs" aria-hidden="true"></i>
                                <span>Tambah Tracking</span>
                            </button>
                        )}
                        {item.log_store_url && (
                            <button
                                type="button"
                                onClick={() => setShowAddLog(true)}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-indigo surface-soft-indigo border border-primary-subtle rounded-3 shadow-sm"
                            >
                                <i className="fa-solid fa-plus fs-2xs" aria-hidden="true"></i>
                                <span>Tambah Log</span>
                            </button>
                        )}
                    </div>
                )}
            </div>

            {/* 2. Card Detil */}
            <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4">
                <h2 className="fs-6 fw-semibold text-body mb-3">Detil</h2>

                <div className="row g-3 fs-sm">
                    {/* Baris 1 */}
                    <div className="col-12 col-sm-6 col-lg-3">
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">No Kontainer:</span>
                        <span className="d-block font-monospace fw-medium text-body fs-sm">
                            {item.container_number || '-'}
                        </span>
                    </div>

                    <div className="col-12 col-sm-6 col-lg-3">
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode Tipe kontainer:</span>
                        <span className="d-block font-monospace fw-medium text-body fs-sm">
                            {item.type_code || '-'}
                        </span>
                    </div>

                    <div className="col-12 col-sm-6 col-lg-3">
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nilai:</span>
                        {dispGradeName !== '-' ? (
                            <span
                                title={item.grade_criteria || dispGradeName}
                                className={`d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold ${getGradeBadgeClass(item.grade_badge_color)}`}
                            >
                                {dispGradeName}
                            </span>
                        ) : (
                            <span className="fs-sm text-body-secondary">-</span>
                        )}
                    </div>

                    <div className="col-12 col-sm-6 col-lg-3">
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Depot:</span>
                        <span className="d-block fw-medium text-body fs-sm lh-sm">
                            {item.depot || '-'}
                        </span>
                    </div>

                    {/* Baris 2 */}
                    <div className="col-12 col-sm-6 col-lg-3">
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kepemilikan:</span>
                        <span className="d-block fw-medium text-body fs-sm">
                            {ownerDisplay}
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
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Tahun manufaktur:</span>
                        <span className="d-block fw-medium text-body fs-sm">
                            {item.tahun_manufaktur || '-'}
                        </span>
                    </div>

                    <div className="col-12 col-sm-6 col-lg-3">
                        <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Customer:</span>
                        <span className="d-block fw-medium text-body fs-sm lh-sm">
                            {item.customer || '-'}
                        </span>
                    </div>
                </div>
            </div>

            {/* 3. Card Tracking Kontainer */}
            <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4">
                <div className="d-flex align-items-center justify-content-between pb-2">
                    <h2 className="fs-6 fw-semibold text-body mb-0">Tracking Kontainer</h2>
                    <button
                        type="button"
                        onClick={() => setShowTrackingDetail(true)}
                        className="btn btn-link p-0 fs-xs fw-semibold text-warning text-decoration-none"
                    >
                        Lihat Detil
                    </button>
                </div>

                {currentTracking ? (
                    <div className="mt-2 d-flex align-items-start gap-3">
                        <div className="pt-1 flex-shrink-0">
                            <span
                                className="rounded-circle border border-2 border-success bg-body d-inline-block"
                                style={{ width: '14px', height: '14px' }}
                            ></span>
                        </div>
                        <div>
                            <h3 className="fs-sm fw-bold text-success lh-sm mb-1">
                                {currentTracking.status || item.status || '-'}
                            </h3>
                            <p className="fs-xs text-body-secondary mb-1">
                                {currentTracking.description || '-'}
                            </p>
                            <p className="fs-xs text-body-secondary mb-0">{formattedTrackingDate}</p>
                        </div>
                    </div>
                ) : (
                    <div className="mt-2 d-flex align-items-start gap-3">
                        <div className="pt-1 flex-shrink-0">
                            <span
                                className="rounded-circle border border-2 border-secondary-subtle bg-body d-inline-block"
                                style={{ width: '14px', height: '14px' }}
                            ></span>
                        </div>
                        <div>
                            <h3 className="fs-sm fw-bold text-body lh-sm mb-1">
                                {item.status || '-'}
                            </h3>
                            <p className="fs-xs text-body-secondary mb-1">
                                Belum ada riwayat tracking pada database.
                            </p>
                            <p className="fs-xs text-body-secondary mb-0">-</p>
                        </div>
                    </div>
                )}
            </div>

            {/* 4. Card Log Kontainer */}
            <div className="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4 bs-stack-3">
                <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2">
                    <div className="d-flex align-items-center gap-2 flex-wrap">
                        <h2 className="fs-6 fw-semibold text-body mb-0">Log Kontainer</h2>
                        <span className="badge rounded-pill bg-body-tertiary text-body-secondary border border-secondary-subtle fs-2xs fw-semibold">
                            {totalContainerLogs}
                        </span>
                    </div>

                    <div className="position-relative" style={{ minWidth: '220px', maxWidth: '300px' }}>
                        <i
                            className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"
                            aria-hidden="true"
                        ></i>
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
                                aria-label="Bersihkan pencarian"
                                className="btn btn-link position-absolute top-50 end-0 translate-middle-y text-body-secondary p-1 me-1"
                            >
                                <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                            </button>
                        )}
                    </div>
                </div>

                <div className="table-responsive rounded-2 border border-secondary-subtle">
                    <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                        <thead className="bg-body-tertiary">
                            <tr className="text-body-secondary fw-semibold">
                                <th className="py-2 px-3 text-center" style={{ width: '52px' }}>No</th>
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
                <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 pt-2 fs-xs text-body-secondary">
                    <div>
                        Menampilkan <strong className="text-body">{startDisplay}</strong> sampai{' '}
                        <strong className="text-body">{endDisplay}</strong> dari{' '}
                        <strong className="text-body">{totalItems}</strong> jumlah data
                    </div>

                    <div className="d-flex align-items-center gap-2 flex-wrap">
                        {perPage !== 'all' && (
                            <TablePagination
                                currentPage={safePage}
                                totalPages={totalPages}
                                onPageChange={setCurrentPage}
                            />
                        )}

                        <select
                            value={perPage}
                            onChange={(e) => {
                                setPerPage(e.target.value === 'all' ? 'all' : Number(e.target.value));
                                setCurrentPage(1);
                            }}
                            aria-label="Jumlah data per halaman"
                            className="form-select form-select-sm py-1 px-2 fs-xs rounded-2"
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

            {/* MODAL 1: Detail Tracking Milestone */}
            {showTrackingDetail &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setShowTrackingDetail(false)}
                    >
                        <div
                            className="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                            onClick={(e) => e.stopPropagation()}
                        >
                            <div className="modal-content rounded-4 border-secondary-subtle shadow-lg">
                                <div className="modal-header border-secondary-subtle">
                                    <div>
                                        <h5 className="modal-title fs-6 fw-bold mb-0">Riwayat Tracking Kontainer</h5>
                                        <p className="fs-2xs text-body-secondary mb-0">
                                            Rute &amp; status perjalanan {item.container_number}
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        onClick={() => setShowTrackingDetail(false)}
                                    ></button>
                                </div>
                                <div className="modal-body bs-stack-3">
                                    {trackings.length === 0 ? (
                                        <p className="fs-xs text-body-secondary text-center py-3 mb-0">
                                            Belum ada data milestone tracking yang tersimpan.
                                        </p>
                                    ) : (
                                        trackings.map((tr, idx) => (
                                            <div
                                                key={tr.id || idx}
                                                className="d-flex align-items-start gap-3 pb-2 border-bottom border-secondary-subtle"
                                            >
                                                <span
                                                    className={`rounded-circle border border-2 mt-1 flex-shrink-0 ${
                                                        tr.is_current
                                                            ? 'border-success bg-success'
                                                            : 'border-secondary-subtle bg-body'
                                                    }`}
                                                    style={{ width: '12px', height: '12px' }}
                                                ></span>
                                                <div className="flex-grow-1">
                                                    <div className="d-flex align-items-center gap-2 flex-wrap">
                                                        <span
                                                            className={`fs-xs fw-bold ${
                                                                tr.is_current ? 'text-success' : 'text-body'
                                                            }`}
                                                        >
                                                            {tr.status}
                                                        </span>
                                                        {tr.is_current && (
                                                            <span className="badge surface-soft-emerald text-success border border-success-subtle fs-2xs">
                                                                Status Saat Ini
                                                            </span>
                                                        )}
                                                    </div>
                                                    <p className="fs-xs text-body-secondary mb-1 mt-1">
                                                        {tr.description || '-'}
                                                    </p>
                                                    <div className="d-flex flex-wrap gap-3 fs-2xs text-body-secondary">
                                                        <span>
                                                            <i className="fa-regular fa-calendar me-1" aria-hidden="true"></i>
                                                            {tr.tracked_at_display}
                                                        </span>
                                                        {tr.depot && (
                                                            <span>
                                                                <i className="fa-solid fa-location-dot me-1" aria-hidden="true"></i>
                                                                {tr.depot}
                                                            </span>
                                                        )}
                                                        {tr.user && (
                                                            <span>
                                                                <i className="fa-solid fa-user me-1" aria-hidden="true"></i>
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
                    </div>,
                    document.body
                )}

            {/* MODAL 2: Tambah Log Kontainer (SuperAdmin) */}
            {canManage &&
                showAddLog &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setShowAddLog(false)}
                    >
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <form
                                onSubmit={handleLogSubmit}
                                className="modal-content rounded-4 border-secondary-subtle shadow-lg"
                            >
                                <div className="modal-header border-secondary-subtle">
                                    <div>
                                        <h5 className="modal-title fs-6 fw-bold mb-0">Tambah Riwayat Log Kontainer</h5>
                                        <p className="fs-2xs text-body-secondary mb-0">
                                            Kontainer {item.container_number}
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        onClick={() => setShowAddLog(false)}
                                    ></button>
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
                    </div>,
                    document.body
                )}

            {/* MODAL 3: Tambah / Perbarui Tracking (SuperAdmin) */}
            {canManage &&
                showAddTracking &&
                typeof document !== 'undefined' &&
                createPortal(
                    <div
                        className="modal d-block app-modal-backdrop"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        style={{ zIndex: 2050 }}
                        onClick={() => setShowAddTracking(false)}
                    >
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <form
                                onSubmit={handleTrackingSubmit}
                                className="modal-content rounded-4 border-secondary-subtle shadow-lg"
                            >
                                <div className="modal-header border-secondary-subtle">
                                    <div>
                                        <h5 className="modal-title fs-6 fw-bold mb-0">Perbarui Tracking Kontainer</h5>
                                        <p className="fs-2xs text-body-secondary mb-0">
                                            Simpan milestone baru ke tabel container_trackings
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup"
                                        onClick={() => setShowAddTracking(false)}
                                    ></button>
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
                                                    onChange={(e) =>
                                                        trackingForm.setData('is_current', e.target.checked)
                                                    }
                                                    className="form-check-input"
                                                />
                                                <label
                                                    htmlFor="react-is-current-chk"
                                                    className="form-check-label text-body-secondary"
                                                >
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
                    </div>,
                    document.body
                )}
        </div>
    );
}
