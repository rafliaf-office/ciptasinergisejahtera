import React, { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';

export default function WashingDeleteModal() {
    const [target, setTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    useEffect(() => {
        const onOpen = (e) => {
            const detail = e?.detail || {};
            if (!detail.id) return;
            setTarget({
                id: detail.id,
                label: detail.label || `Container #${detail.id}`,
            });
        };
        const onKeyDown = (e) => {
            if (e.key === 'Escape' && !deleting) {
                setTarget(null);
            }
        };
        window.addEventListener('cw:open-delete-modal', onOpen);
        window.addEventListener('keydown', onKeyDown);
        return () => {
            window.removeEventListener('cw:open-delete-modal', onOpen);
            window.removeEventListener('keydown', onKeyDown);
        };
    }, [deleting]);

    if (!target) {
        return null;
    }

    const handleConfirmDelete = () => {
        setDeleting(true);
        router.post(
            `/super/container/washing/${encodeURIComponent(target.id)}/delete`,
            {},
            {
                preserveScroll: true,
                onFinish: () => {
                    setDeleting(false);
                    setTarget(null);
                },
            }
        );
    };

    return (
        <div
            className="modal fade show d-block app-modal-backdrop"
            style={{ zIndex: 9990 }}
            tabIndex="-1"
            role="dialog"
            aria-modal="true"
            onClick={() => !deleting && setTarget(null)}
        >
            <div className="modal-dialog modal-dialog-centered" style={{ maxWidth: '28rem' }}>
                <div
                    className="modal-content rounded-4 border shadow-lg"
                    onClick={(e) => e.stopPropagation()}
                >
                    <div className="modal-body p-3 d-flex flex-column gap-3">
                        <div className="d-flex align-items-start gap-3">
                            <div
                                className="rounded-3 badge-soft-rose d-flex align-items-center justify-content-center flex-shrink-0"
                                style={{ width: '2.5rem', height: '2.5rem' }}
                            >
                                <i className="fa-solid fa-trash-can fs-6" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 className="fs-6 fw-bold text-body mb-0">
                                    Pindahkan ke Sampah?
                                </h3>
                                <p className="fs-xs text-body-secondary mt-1 mb-0 lh-base">
                                    Riwayat washing untuk{' '}
                                    <strong className="text-body">{target.label}</strong> beserta seluruh
                                    file dokumentasinya akan dipindahkan ke tab <strong>Sampah</strong> dan
                                    dapat dipulihkan dalam 30 hari sebelum terhapus permanen secara otomatis.
                                </p>
                            </div>
                        </div>

                        <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                            <button
                                type="button"
                                disabled={deleting}
                                onClick={() => setTarget(null)}
                                className="btn btn-outline-secondary btn-sm fw-semibold rounded-3 px-3 py-2 fs-xs cursor-pointer"
                            >
                                Batal
                            </button>
                            <button
                                type="button"
                                disabled={deleting}
                                onClick={handleConfirmDelete}
                                className="btn btn-danger btn-sm fw-bold rounded-3 px-3 py-2 fs-xs shadow-sm cursor-pointer"
                            >
                                {deleting ? 'Menghapus...' : 'Ya, Hapus'}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
