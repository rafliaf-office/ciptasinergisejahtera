import React, { useEffect, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, usePage } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';
import { getLoloPrintMeta } from '../../Components/loloPrintMeta';

export default function ContainerLoloShow({
    title = 'Detail Data LOLO | Gate - Cipta Sinergi Sejahtera',
    record = {},
    gateApprovals: initialApprovals = { edit: null, delete: null },
}) {
    const { csrf_token } = usePage().props;
    const [approvals, setApprovals] = useState(initialApprovals);
    const [requestModal, setRequestModal] = useState(null); // 'edit' | 'delete'
    const [reason, setReason] = useState('');
    const [submitting, setSubmitting] = useState(false);
    const [deleteModalOpen, setDeleteModalOpen] = useState(false);
    const [deleting, setDeleting] = useState(false);
    const [notice, setNotice] = useState(null);

    useEffect(() => {
        if (requestModal || deleteModalOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => {
            document.body.style.overflow = '';
        };
    }, [requestModal, deleteModalOpen]);

    const editAp = approvals?.edit;
    const delAp = approvals?.delete;

    const handleSubmitRequest = async (e) => {
        e.preventDefault();
        if (!requestModal || submitting) return;
        const trimmed = reason.trim();
        if (trimmed.length < 5) {
            setNotice({ type: 'error', text: 'Alasan pengajuan minimal 5 karakter.' });
            return;
        }
        setSubmitting(true);
        setNotice(null);
        try {
            const res = await fetch(`/gate/lolo/${record.lolo_id}/request-approval`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
                body: JSON.stringify({ action_type: requestModal, reason: trimmed }),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.ok) {
                setNotice({ type: 'error', text: json?.message || 'Gagal mengirim pengajuan approval.' });
                return;
            }
            if (json?.approval) {
                setApprovals((prev) => ({ ...prev, [requestModal]: json.approval }));
            }
            setRequestModal(null);
            setReason('');
            setNotice({ type: 'success', text: json.message || 'Pengajuan approval berhasil dikirim.' });
        } catch (err) {
            setNotice({ type: 'error', text: 'Terjadi kesalahan saat mengirim pengajuan.' });
        } finally {
            setSubmitting(false);
        }
    };

    const handleConfirmDelete = () => {
        if (deleting) return;
        setDeleting(true);
        router.delete(`/gate/lolo/${record.lolo_id}`, {
            onFinish: () => setDeleting(false),
        });
    };
    const rawMov = String(record.movement_type || '').toLowerCase();
    const isRelokasi = rawMov.includes('relokasi');
    const isDelivery = rawMov.includes('delivery');
    const isEmpty = String(record.status || '').toLowerCase() === 'empty';

    const detailItems = [
        {
            label: 'Movement Type',
            value: isRelokasi ? 'Relokasi (Out)' : isDelivery ? 'Delivery (Out)' : 'Receiving (In)',
            badgeClass: isRelokasi
                ? 'surface-soft-amber text-warning border-warning-subtle'
                : isDelivery
                    ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle'
                    : 'bg-info-subtle text-info-emphasis border-info-subtle',
        },
        { label: 'Tanggal Shift', value: record.tanggal || '-' },
        { label: 'Shift', value: record.shift || '-' },
        { label: 'Jam In / Out', value: record.jam_in_out || '-' },
        {
            label: Array.isArray(record.container_numbers) && record.container_numbers.length > 1
                ? `No. Kontainer (${record.container_numbers.length} Unit / Trailer)`
                : 'No. Kontainer',
            value: Array.isArray(record.container_numbers) && record.container_numbers.length > 0
                ? record.container_numbers.join(' • ')
                : (record.container_number || '-'),
            mono: true,
            bold: true,
        },
        { label: 'Container Size', value: record.size || '-' },
        { label: 'Container Grade', value: record.grade_name || '-' },
        { label: 'Container Ownership', value: record.ownership_name || '-' },
        { label: 'Container Status', value: record.status || '-' },
        { label: 'Nomor Seal', value: record.seal || '-', mono: true },
        {
            label: 'Tonase',
            value: record.tonase && record.tonase !== '-' ? `${record.tonase} Ton` : '-',
            mono: true,
        },
        {
            label: isEmpty ? 'No. RO' : 'No. DO',
            value: isEmpty ? (record.ro_number || '-') : (record.do_number || '-'),
            mono: true,
        },
        { label: 'Komoditi', value: record.komoditi || '-' },
        { label: 'POL', value: record.pol || '-', mono: true },
        { label: 'POD', value: record.pod || '-', mono: true },
        { label: 'Vessel / Kapal', value: record.vessel || '-' },
        { label: 'Nomor Polisi Truk', value: record.nomor_polisi || '-', mono: true },
        { label: 'Tally / Field', value: record.tally || '-' },
        { label: 'Shipper / EMKL', value: record.shipper || '-' },
        { label: 'Petugas', value: record.staff || '-' },
    ];

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-file-lines fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h1 className="fs-5 fw-bold text-body mb-0">
                                Detail Data LOLO
                            </h1>
                            <p className="fs-xs text-body-secondary mb-0">
                                Kontainer <span className="fw-semibold font-monospace text-body">{record.container_number || '-'}</span> • ID #{record.lolo_id}
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/gate/lolo')}
                            className="btn bg-body border border-secondary-subtle text-body rounded-3 px-3 py-2 fs-xs fw-semibold"
                        >
                            <i className="fa-solid fa-arrow-left me-1" aria-hidden="true"></i>
                            Kembali
                        </button>
                        {(() => {
                            const printMeta = getLoloPrintMeta(record, '/gate/lolo');
                            return (
                                <button
                                    type="button"
                                    onClick={() => window.open(printMeta.url, '_blank')}
                                    className="btn btn-success rounded-3 px-3 py-2 fs-xs fw-semibold shadow-sm"
                                >
                                    <i className="fa-solid fa-print me-1" aria-hidden="true"></i>
                                    {printMeta.label}
                                </button>
                            );
                        })()}
                        {editAp?.status === 'approved' ? (
                            <button
                                type="button"
                                onClick={() => router.visit(`/gate/lolo/${record.lolo_id}/edit`)}
                                className="btn btn-warning rounded-3 px-3 py-2 fs-xs fw-semibold shadow-sm"
                            >
                                <i className="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i>
                                Edit (Disetujui)
                            </button>
                        ) : editAp?.status === 'pending' ? (
                            <button type="button" disabled className="btn surface-soft-amber text-warning border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold">
                                <i className="fa-solid fa-clock me-1" aria-hidden="true"></i>
                                Menunggu Edit
                            </button>
                        ) : (
                            <button
                                type="button"
                                onClick={() => {
                                    setReason('');
                                    setRequestModal('edit');
                                }}
                                className="btn bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                <i className="fa-solid fa-lock me-1" aria-hidden="true"></i>
                                Ajukan Edit
                            </button>
                        )}
                        {delAp?.status === 'approved' ? (
                            <button
                                type="button"
                                onClick={() => setDeleteModalOpen(true)}
                                className="btn btn-danger rounded-3 px-3 py-2 fs-xs fw-semibold shadow-sm"
                            >
                                <i className="fa-solid fa-trash-can me-1" aria-hidden="true"></i>
                                Hapus (Disetujui)
                            </button>
                        ) : delAp?.status === 'pending' ? (
                            <button type="button" disabled className="btn surface-soft-rose text-danger border border-danger-subtle rounded-3 px-3 py-2 fs-xs fw-semibold">
                                <i className="fa-solid fa-clock me-1" aria-hidden="true"></i>
                                Menunggu Hapus
                            </button>
                        ) : (
                            <button
                                type="button"
                                onClick={() => {
                                    setReason('');
                                    setRequestModal('delete');
                                }}
                                className="btn bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                <i className="fa-solid fa-trash-can me-1" aria-hidden="true"></i>
                                Ajukan Hapus
                            </button>
                        )}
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
                            <i className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}`} aria-hidden="true"></i>
                            <span>{notice.text}</span>
                        </div>
                        <button type="button" onClick={() => setNotice(null)} className="btn-close" aria-label="Tutup" />
                    </div>
                )}

                {(editAp?.status === 'approved' || delAp?.status === 'approved') && (
                    <div className="p-3 rounded-3 surface-soft-emerald border border-success-subtle text-success fs-xs d-flex align-items-center gap-2">
                        <i className="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span>
                            SuperAdmin telah menyetujui izin <strong>1x pakai</strong> untuk data ini. Gunakan tombol di atas untuk melanjutkan.
                        </span>
                    </div>
                )}

                {(editAp?.status === 'rejected' || delAp?.status === 'rejected') && (
                    <div className="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger fs-xs">
                        <div className="fw-bold mb-1">
                            <i className="fa-solid fa-ban me-1" aria-hidden="true"></i>
                            Pengajuan sebelumnya ditolak oleh SuperAdmin:
                        </div>
                        {editAp?.status === 'rejected' && (
                            <div>Edit: {editAp.review_note || 'Tidak ada catatan.'}</div>
                        )}
                        {delAp?.status === 'rejected' && (
                            <div>Hapus: {delAp.review_note || 'Tidak ada catatan.'}</div>
                        )}
                    </div>
                )}

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="px-3 px-md-4 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center gap-2">
                        <i className="fa-solid fa-circle-info text-indigo fs-xs" aria-hidden="true"></i>
                        <h2 className="fs-sm fw-bold text-body mb-0">Informasi Lengkap LOLO</h2>
                    </div>

                    <div className="p-3 p-md-4">
                        <div className="row g-3">
                            {detailItems.map((item, idx) => (
                                <div key={idx} className="col-12 col-md-4">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                        <div className="fs-2xs text-body-secondary fw-semibold text-uppercase mb-1">
                                            {item.label}
                                        </div>
                                        {item.badgeClass ? (
                                            <span className={`badge rounded-pill border px-2 py-1 fs-xs ${item.badgeClass}`}>
                                                {item.value}
                                            </span>
                                        ) : (
                                            <div
                                                className={`fs-sm text-body ${item.bold ? 'fw-bold' : 'fw-semibold'} ${
                                                    item.mono ? 'font-monospace' : ''
                                                }`}
                                            >
                                                {item.value}
                                            </div>
                                        )}
                                    </div>
                                </div>
                            ))}

                            <div className="col-12">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                    <div className="fs-2xs text-body-secondary fw-semibold text-uppercase mb-1">
                                        Keterangan
                                    </div>
                                    <div className="fs-sm text-body">
                                        {record.keterangan || '-'}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {Array.isArray(record.containers_list) && record.containers_list.length > 0 && (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 px-md-4 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-2">
                            <div className="d-flex align-items-center gap-2">
                                <i className="fa-solid fa-boxes-stacked text-indigo fs-xs" aria-hidden="true"></i>
                                <h2 className="fs-sm fw-bold text-body mb-0">Detail Kontainer</h2>
                            </div>
                            <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle fs-2xs fw-semibold">
                                {record.containers_list.length} Unit
                            </span>
                        </div>
                        <div className="p-3 p-md-4">
                            <div className="row g-3">
                                {record.containers_list.map((item, idx) => {
                                    const itemStatus = item.status || (idx === 0 ? record.status : '') || '-';
                                    const isItemFull = String(itemStatus).toLowerCase() === 'full';
                                    const itemTon = item.tonase && item.tonase !== '-'
                                        ? `${item.tonase} Ton`
                                        : (idx === 0 && record.tonase && record.tonase !== '-' ? `${record.tonase} Ton` : '-');
                                    const itemSeal = isItemFull
                                        ? ((item.seal && item.seal !== '-') ? item.seal : (idx === 0 && record.seal && record.seal !== '-' ? record.seal : '-'))
                                        : '-';
                                    return (
                                        <div key={item.lolo_detail_id || `${item.container_number}-${idx}`} className="col-12 col-md-6">
                                            <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100 bs-stack-2">
                                                <div className="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom border-secondary-subtle">
                                                    <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle fs-2xs fw-bold">
                                                        Kontainer ke-{idx + 1}
                                                    </span>
                                                    <span className={`badge rounded-pill border fs-2xs fw-semibold ${isItemFull ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle' : 'bg-info-subtle text-info-emphasis border-info-subtle'}`}>
                                                        {itemStatus}
                                                    </span>
                                                </div>
                                                <div className="row g-2 fs-xs">
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">No. Kontainer</div>
                                                        <div className="fw-bold font-monospace text-body">{item.container_number || '-'}</div>
                                                    </div>
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">Size</div>
                                                        <div className="fw-semibold text-body">{item.size || '-'}</div>
                                                    </div>
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">Tonase</div>
                                                        <div className="fw-semibold font-monospace text-body">{itemTon}</div>
                                                    </div>
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">Nomor Seal</div>
                                                        <div className="fw-semibold font-monospace text-body">{itemSeal}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                )}
            </div>

            {requestModal && typeof document !== 'undefined' && createPortal(
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{ zIndex: 2060 }}
                    onClick={() => !submitting && setRequestModal(null)}
                >
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <form onSubmit={handleSubmitRequest} className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                            <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                <h5 className="modal-title fs-sm fw-bold mb-0">
                                    Ajukan Izin {requestModal === 'delete' ? 'Hapus' : 'Edit'} ke SuperAdmin
                                </h5>
                                <button type="button" className="btn-close" disabled={submitting} onClick={() => setRequestModal(null)} />
                            </div>
                            <div className="modal-body p-4 fs-xs">
                                <label className="form-label fw-semibold mb-1">Alasan Pengajuan <span className="text-danger">*</span></label>
                                <textarea
                                    rows={3}
                                    required
                                    minLength={5}
                                    maxLength={500}
                                    value={reason}
                                    onChange={(e) => setReason(e.target.value)}
                                    className="form-control form-control-sm"
                                    placeholder="Jelaskan alasan Anda mengajukan izin ini..."
                                />
                                <div className="form-text mt-1">Izin berlaku 1x pakai setelah disetujui SuperAdmin.</div>
                            </div>
                            <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                <button type="button" disabled={submitting} onClick={() => setRequestModal(null)} className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold">
                                    Batal
                                </button>
                                <button type="submit" disabled={submitting} className={`btn btn-sm rounded-3 px-3 fw-semibold ${requestModal === 'delete' ? 'btn-danger' : 'btn-warning'}`}>
                                    {submitting ? 'Mengirim...' : 'Kirim Pengajuan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>,
                document.body
            )}

            {deleteModalOpen && typeof document !== 'undefined' && createPortal(
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{ zIndex: 2060 }}
                    onClick={() => !deleting && setDeleteModalOpen(false)}
                >
                    <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <div className="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                            <div className="modal-header bg-body-tertiary border-bottom border-secondary-subtle px-4 py-3">
                                <h5 className="modal-title fs-sm fw-bold text-danger mb-0">Konfirmasi Hapus Data LOLO</h5>
                                <button type="button" className="btn-close" disabled={deleting} onClick={() => setDeleteModalOpen(false)} />
                            </div>
                            <div className="modal-body p-4 fs-xs">
                                Yakin ingin menghapus data LOLO <strong className="font-monospace">{record.container_number}</strong>? Data akan dipindahkan ke <strong>Sampah SuperAdmin</strong> dan izin hapus 1x pakai Anda otomatis selesai digunakan.
                            </div>
                            <div className="modal-footer bg-body-tertiary border-top border-secondary-subtle px-4 py-3">
                                <button type="button" disabled={deleting} onClick={() => setDeleteModalOpen(false)} className="btn bg-body border border-secondary-subtle btn-sm rounded-3 px-3 fw-semibold">
                                    Batal
                                </button>
                                <button type="button" disabled={deleting} onClick={handleConfirmDelete} className="btn btn-danger btn-sm rounded-3 px-3 fw-semibold">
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
