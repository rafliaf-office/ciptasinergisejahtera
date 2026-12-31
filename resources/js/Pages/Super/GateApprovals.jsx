import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import TablePagination, { TableLoadingRow } from '../../Components/TablePagination';

const STATUS_TABS = [
    { key: 'pending', label: 'Menunggu', icon: 'fa-solid fa-hourglass-half', activeCls: 'btn-warning text-dark shadow-sm' },
    { key: 'approved', label: 'Disetujui', icon: 'fa-solid fa-circle-check', activeCls: 'btn-success shadow-sm' },
    { key: 'used', label: 'Sudah Dipakai', icon: 'fa-solid fa-check-double', activeCls: 'btn-primary shadow-sm' },
    { key: 'rejected', label: 'Ditolak', icon: 'fa-solid fa-ban', activeCls: 'btn-danger shadow-sm' },
    { key: 'all', label: 'Semua', icon: 'fa-solid fa-layer-group', activeCls: 'btn-dark shadow-sm' },
];

function statusBadge(status) {
    switch (status) {
        case 'pending':
            return (
                <span className="badge rounded-pill surface-soft-amber text-warning border border-warning-subtle px-2 py-1">
                    <i className="fa-solid fa-hourglass-half me-1" aria-hidden="true"></i>
                    Menunggu
                </span>
            );
        case 'approved':
            return (
                <span className="badge rounded-pill surface-soft-emerald text-success border border-success-subtle px-2 py-1">
                    <i className="fa-solid fa-circle-check me-1" aria-hidden="true"></i>
                    Disetujui (1x)
                </span>
            );
        case 'used':
            return (
                <span className="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2 py-1">
                    <i className="fa-solid fa-check-double me-1" aria-hidden="true"></i>
                    Sudah Dipakai
                </span>
            );
        case 'rejected':
            return (
                <span className="badge rounded-pill surface-soft-rose text-danger border border-danger-subtle px-2 py-1">
                    <i className="fa-solid fa-ban me-1" aria-hidden="true"></i>
                    Ditolak
                </span>
            );
        default:
            return <span className="badge bg-secondary-subtle text-body">{status || '-'}</span>;
    }
}

function actionBadge(actionType) {
    if (actionType === 'delete') {
        return (
            <span className="badge rounded-pill surface-soft-rose text-danger border border-danger-subtle px-2 py-1">
                <i className="fa-solid fa-trash-can me-1" aria-hidden="true"></i>
                Hapus
            </span>
        );
    }
    return (
        <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
            <i className="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i>
            Edit
        </span>
    );
}

export default function GateApprovals({
    title = 'Approval Admin Gate | Super Admin - Cipta Sinergi Sejahtera',
    initialRecords = { data: [], current_page: 1, last_page: 1, per_page: 10, total: 0, from: 0, to: 0 },
    initialCounts = { all: 0, pending: 0, approved: 0, used: 0, rejected: 0 },
}) {
    const { csrf_token } = usePage().props;
    const [records, setRecords] = useState(initialRecords);
    const [counts, setCounts] = useState(initialCounts);
    const [statusTab, setStatusTab] = useState('pending');
    const [search, setSearch] = useState('');
    const [perPage, setPerPage] = useState(10);
    const [loading, setLoading] = useState(false);
    const [notice, setNotice] = useState(null);

    const [reviewModal, setReviewModal] = useState(null); // { mode: 'approve' | 'reject' | 'revoke', item }
    const [reviewNote, setReviewNote] = useState('');
    const [submitting, setSubmitting] = useState(false);
    const isFirstSearch = useRef(true);

    useEffect(() => {
        if (reviewModal) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => {
            document.body.style.overflow = '';
        };
    }, [reviewModal]);

    const fetchData = async (overrides = {}) => {
        const nextStatus = overrides.status !== undefined ? overrides.status : statusTab;
        const payload = {
            status: nextStatus,
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            per_page: overrides.per_page !== undefined ? overrides.per_page : perPage,
            page: overrides.page !== undefined ? overrides.page : 1,
        };

        setStatusTab(nextStatus);
        setLoading(true);
        try {
            const res = await fetch('/super/transaction/gate-approvals/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify(payload),
            });
            if (!res.ok) throw new Error('Gagal memuat daftar approval.');
            const json = await res.json();
            if (json?.records) setRecords(json.records);
            if (json?.counts) setCounts(json.counts);
        } catch (err) {
            setNotice({ type: 'error', text: err?.message || 'Gagal memuat data approval.' });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        if (isFirstSearch.current) {
            isFirstSearch.current = false;
            return undefined;
        }
        const timer = setTimeout(() => {
            fetchData({ search, page: 1 });
        }, 300);
        return () => clearTimeout(timer);
    }, [search]);

    const openReviewModal = (mode, item) => {
        setReviewNote(mode === 'revoke' ? 'Izin dibatalkan oleh SuperAdmin.' : '');
        setReviewModal({ mode, item });
    };

    const submitReview = async (e) => {
        e.preventDefault();
        if (!reviewModal?.item || submitting) return;
        const { mode, item } = reviewModal;
        const url = mode === 'approve'
            ? `/super/transaction/gate-approvals/${item.approval_id}/approve`
            : `/super/transaction/gate-approvals/${item.approval_id}/reject`;

        setSubmitting(true);
        setNotice(null);
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify({ note: reviewNote.trim() || null }),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.ok) {
                setNotice({ type: 'error', text: json?.message || 'Gagal memproses approval.' });
                return;
            }
            setReviewModal(null);
            setNotice({ type: 'success', text: json.message || 'Approval berhasil diperbarui.' });
            await fetchData({ page: records.current_page || 1 });
            router.reload({ only: ['pending_gate_approvals_count'] });
        } catch (err) {
            setNotice({ type: 'error', text: 'Terjadi kesalahan saat memproses approval.' });
        } finally {
            setSubmitting(false);
        }
    };

    const items = records?.data || [];

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 surface-soft-indigo border border-primary-subtle text-indigo d-flex align-items-center justify-content-center flex-shrink-0">
                            <i className="fa-solid fa-user-check fs-4" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo mb-1">
                                Kontrol Akses Admin Gate
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Approval Edit &amp; Hapus LOLO</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Setujui atau tolak permintaan izin Edit/Hapus sekali pakai dari Admin Gate per data LOLO.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={() => fetchData({ page: records.current_page || 1 })}
                        disabled={loading}
                        className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 align-self-start align-self-md-center"
                    >
                        <i className={`fa-solid fa-rotate-right ${loading ? 'fa-spin' : ''}`} aria-hidden="true"></i>
                        <span>Refresh</span>
                    </button>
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

                {/* Status Filter Tabs */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                    {STATUS_TABS.map((t) => {
                        const isActive = statusTab === t.key;
                        const countVal = counts?.[t.key] ?? 0;
                        return (
                            <button
                                key={t.key}
                                type="button"
                                onClick={() => fetchData({ status: t.key, page: 1 })}
                                className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isActive
                                        ? t.activeCls
                                        : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                                }`}
                            >
                                <i className={t.icon} aria-hidden="true"></i>
                                <span>{t.label}</span>
                                <span
                                    className={`badge rounded-pill ${
                                        isActive ? 'bg-white text-dark' : 'bg-secondary-subtle text-body'
                                    }`}
                                >
                                    {countVal}
                                </span>
                            </button>
                        );
                    })}
                </div>

                {/* Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div className="input-group input-group-sm" style={{ maxWidth: '360px' }}>
                            <span className="input-group-text bg-body">
                                <i className="fa-solid fa-magnifying-glass text-body-secondary" aria-hidden="true"></i>
                            </span>
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                className="form-control bg-body"
                                placeholder="Cari no. kontainer, LOLO ID, pemohon, alasan..."
                            />
                        </div>
                        <select
                            value={perPage}
                            onChange={(e) => {
                                const next = Number(e.target.value) || 10;
                                setPerPage(next);
                                fetchData({ per_page: next, page: 1 });
                            }}
                            className="form-select form-select-sm bg-body"
                            style={{ width: '115px' }}
                        >
                            <option value={10}>10 / hal</option>
                            <option value={25}>25 / hal</option>
                            <option value={50}>50 / hal</option>
                        </select>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                                <tr>
                                    <th className="ps-3 py-3">No</th>
                                    <th className="py-3">Waktu Pengajuan</th>
                                    <th className="py-3">Pemohon</th>
                                    <th className="py-3">Data LOLO</th>
                                    <th className="py-3">Aksi Diminta</th>
                                    <th className="py-3">Alasan Pengajuan</th>
                                    <th className="py-3">Status &amp; Catatan</th>
                                    <th className="pe-3 py-3 text-center">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <TableLoadingRow colSpan={8} label="Memuat pengajuan approval..." />
                                ) : items.length > 0 ? (
                                    items.map((item, idx) => {
                                        const rowNo = (records.from || 1) + idx;
                                        return (
                                            <tr key={item.approval_id}>
                                                <td className="ps-3 text-body-secondary fw-medium">{rowNo}</td>
                                                <td className="font-monospace text-body-secondary">{item.created_at_label}</td>
                                                <td className="fw-semibold text-body">{item.requested_by_name}</td>
                                                <td>
                                                    {item.lolo_exists ? (
                                                        <Link
                                                            href={`/super/transaction/lolo/${item.lolo_id}`}
                                                            className="fw-bold text-indigo text-decoration-none font-monospace"
                                                        >
                                                            {item.lolo_snapshot_label}
                                                        </Link>
                                                    ) : (
                                                        <span className="text-body-secondary font-monospace">
                                                            {item.lolo_snapshot_label}
                                                            <span className="ms-1 badge bg-secondary-subtle text-body-secondary">Nonaktif</span>
                                                        </span>
                                                    )}
                                                    <div className="text-body-secondary" style={{ fontSize: '11px' }}>
                                                        LOLO #{item.lolo_id}
                                                    </div>
                                                </td>
                                                <td>{actionBadge(item.action_type)}</td>
                                                <td style={{ maxWidth: '240px' }} className="text-body">
                                                    {item.reason}
                                                </td>
                                                <td style={{ maxWidth: '240px' }}>
                                                    <div>{statusBadge(item.status)}</div>
                                                    {item.reviewed_by_name && (
                                                        <div className="text-body-secondary mt-1" style={{ fontSize: '11px' }}>
                                                            Oleh {item.reviewed_by_name} • {item.reviewed_at_label}
                                                        </div>
                                                    )}
                                                    {item.review_note && (
                                                        <div className="text-body mt-1 fst-italic" style={{ fontSize: '11px' }}>
                                                            &ldquo;{item.review_note}&rdquo;
                                                        </div>
                                                    )}
                                                    {item.used_at_label && (
                                                        <div className="text-primary mt-1" style={{ fontSize: '11px' }}>
                                                            Dipakai: {item.used_at_label}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="pe-3 text-center">
                                                    {item.status === 'pending' ? (
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            <button
                                                                type="button"
                                                                disabled={!item.lolo_exists}
                                                                onClick={() => openReviewModal('approve', item)}
                                                                className="btn btn-sm btn-success rounded-2 px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                                                                title={item.lolo_exists ? 'Setujui izin 1x pakai' : 'Data LOLO sudah tidak aktif'}
                                                            >
                                                                <i className="fa-solid fa-check" aria-hidden="true"></i>
                                                                <span>Setujui</span>
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => openReviewModal('reject', item)}
                                                                className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                                                            >
                                                                <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                                                <span>Tolak</span>
                                                            </button>
                                                        </div>
                                                    ) : item.status === 'approved' ? (
                                                        <button
                                                            type="button"
                                                            onClick={() => openReviewModal('revoke', item)}
                                                            className="btn btn-sm bg-body border border-danger-subtle text-danger rounded-2 px-2 py-1 fw-semibold"
                                                        >
                                                            <i className="fa-solid fa-ban me-1" aria-hidden="true"></i>
                                                            Batalkan Izin
                                                        </button>
                                                    ) : (
                                                        <span className="text-body-secondary">-</span>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan={8} className="text-center py-5 text-body-secondary">
                                            <i className="fa-solid fa-clipboard-check fs-3 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                            <div className="fw-semibold text-body">
                                                Tidak ada pengajuan approval pada tab ini.
                                            </div>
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
                            <span className="fw-semibold text-body">{records.total || 0}</span> pengajuan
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

            {/* Modal Review Approval */}
            {reviewModal &&
                createPortal(
                    <div
                        className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                        style={{ backgroundColor: 'rgba(15, 23, 42, 0.55)', zIndex: 1090 }}
                        role="dialog"
                        aria-modal="true"
                        onClick={() => !submitting && setReviewModal(null)}
                    >
                        <form
                            onSubmit={submitReview}
                            onClick={(e) => e.stopPropagation()}
                            className="bg-body rounded-4 border border-secondary-subtle shadow-lg p-4 w-100"
                            style={{ maxWidth: '480px' }}
                        >
                            <div className="d-flex align-items-center gap-3 mb-3">
                                <div
                                    className={`rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 ${
                                        reviewModal.mode === 'approve'
                                            ? 'surface-soft-emerald text-success border border-success-subtle'
                                            : 'surface-soft-rose text-danger border border-danger-subtle'
                                    }`}
                                    style={{ width: 42, height: 42 }}
                                >
                                    <i
                                        className={`fa-solid ${
                                            reviewModal.mode === 'approve' ? 'fa-circle-check' : 'fa-ban'
                                        } fs-5`}
                                        aria-hidden="true"
                                    ></i>
                                </div>
                                <div>
                                    <h5 className="fw-bold text-body fs-6 mb-0">
                                        {reviewModal.mode === 'approve'
                                            ? `Setujui Izin ${reviewModal.item.action_type === 'edit' ? 'Edit' : 'Hapus'}?`
                                            : reviewModal.mode === 'revoke'
                                                ? 'Batalkan Izin yang Disetujui?'
                                                : 'Tolak Pengajuan Approval?'}
                                    </h5>
                                    <p className="fs-xs text-body-secondary mb-0">
                                        {reviewModal.item.lolo_snapshot_label} • {reviewModal.item.requested_by_name}
                                    </p>
                                </div>
                            </div>

                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs mb-3">
                                <div className="fw-semibold text-body-secondary mb-1">Alasan dari Admin Gate:</div>
                                <div className="text-body">{reviewModal.item.reason}</div>
                            </div>

                            <div className="mb-3">
                                <label className="form-label fs-xs fw-semibold mb-1">
                                    Catatan SuperAdmin {reviewModal.mode === 'approve' ? '(Opsional)' : ''}
                                </label>
                                <textarea
                                    rows={3}
                                    value={reviewNote}
                                    onChange={(e) => setReviewNote(e.target.value)}
                                    maxLength={500}
                                    className="form-control form-control-sm"
                                    placeholder={
                                        reviewModal.mode === 'approve'
                                            ? 'Misal: Silakan perbaiki nomor polisi.'
                                            : 'Misal: Data sudah benar, tidak perlu diubah.'
                                    }
                                />
                            </div>

                            <div className="d-flex justify-content-end gap-2">
                                <button
                                    type="button"
                                    disabled={submitting}
                                    onClick={() => setReviewModal(null)}
                                    className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 fw-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={submitting}
                                    className={`btn btn-sm rounded-3 px-3 fw-semibold ${
                                        reviewModal.mode === 'approve' ? 'btn-success' : 'btn-danger'
                                    }`}
                                >
                                    {submitting
                                        ? 'Memproses...'
                                        : reviewModal.mode === 'approve'
                                            ? 'Ya, Setujui (1x Pakai)'
                                            : reviewModal.mode === 'revoke'
                                                ? 'Ya, Batalkan Izin'
                                                : 'Ya, Tolak'}
                                </button>
                            </div>
                        </form>
                    </div>,
                    document.body
                )}
        </SuperLayout>
    );
}
