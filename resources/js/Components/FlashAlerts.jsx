import React, { useState, useEffect, useCallback, useRef } from 'react';
import { router, usePage } from '@inertiajs/react';

const TOAST_DURATION_EDIT_DELETE_MS = 60 * 60 * 1000; // 1 jam
const TOAST_DURATION_CREATE_MS = 10 * 60 * 1000;      // 10 menit
const TOAST_DURATION_DEFAULT_MS = 5000;

const EDIT_DELETE_REGEX =
    /\b(diperbarui|diupdate|diubah|diedit|update|updated|edit|edited|ubah|perbarui|dihapus|hapus|delete|deleted|remove|removed|dibatalkan|diaktifkan|dinonaktifkan|disinkronkan|dipindahkan|toggle)\b/i;

const CREATE_REGEX =
    /\b(ditambahkan|dibuat|disimpan|tercatat|create|created|tambah|baru|terdaftar|registrasi|diimpor|import|receiving|delivery|gate-in|gate-out)\b/i;

function resolveToastDelay(toast) {
    if (typeof toast.delay === 'number' && toast.delay > 0) {
        return toast.delay;
    }

    const action = String(toast.action || '').toLowerCase();
    if (action === 'edit' || action === 'update' || action === 'delete') {
        return TOAST_DURATION_EDIT_DELETE_MS;
    }
    if (action === 'create') {
        return TOAST_DURATION_CREATE_MS;
    }

    const combinedText = `${toast.title || ''} ${toast.message || ''}`;
    if (EDIT_DELETE_REGEX.test(combinedText)) {
        return TOAST_DURATION_EDIT_DELETE_MS;
    }
    if (CREATE_REGEX.test(combinedText)) {
        return TOAST_DURATION_CREATE_MS;
    }

    if (toast.edit_container_url || toast.eir_delivery_id) {
        return TOAST_DURATION_CREATE_MS;
    }
    if (toast.type === 'error') {
        return 6500;
    }
    if (toast.type === 'warning') {
        return 6000;
    }
    return TOAST_DURATION_DEFAULT_MS;
}

export default function FlashAlerts() {
    const { flash } = usePage().props;
    const [toasts, setToasts] = useState([]);
    const timersRef = useRef(new Map());

    const dismissToast = useCallback((id) => {
        const timerId = timersRef.current.get(id);
        if (timerId) {
            clearTimeout(timerId);
            timersRef.current.delete(id);
        }
        setToasts((prev) => prev.filter((item) => item.id !== id));
    }, []);

    const pushToast = useCallback((toast) => {
        const id = `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
        const delay = resolveToastDelay(toast);

        setToasts((prev) => [...prev.slice(-3), { ...toast, id, delay }]);

        const timerId = setTimeout(() => {
            timersRef.current.delete(id);
            setToasts((prev) => prev.filter((item) => item.id !== id));
        }, delay);
        timersRef.current.set(id, timerId);
    }, []);

    useEffect(() => {
        return () => {
            timersRef.current.forEach((timerId) => clearTimeout(timerId));
            timersRef.current.clear();
        };
    }, []);

    useEffect(() => {
        if (flash?.success) {
            pushToast({
                type: 'success',
                title: 'Berhasil',
                message: flash.success,
                action: flash.toast_action,
                edit_container_url: flash.edit_container_url,
                edit_container_number: flash.edit_container_number,
                eir_delivery_id: flash.eir_delivery_id,
                eir_container_number: flash.eir_container_number,
            });
        }
        if (flash?.error) {
            pushToast({
                type: 'error',
                title: 'Gagal',
                message: flash.error,
                action: flash.toast_action,
            });
        }
        if (flash?.warning) {
            pushToast({
                type: 'warning',
                title: 'Peringatan',
                message: flash.warning,
                action: flash.toast_action,
            });
        }
        if (flash?.info) {
            pushToast({
                type: 'info',
                title: 'Informasi',
                message: flash.info,
                action: flash.toast_action,
            });
        }
    }, [
        flash?.success,
        flash?.error,
        flash?.warning,
        flash?.info,
        flash?.toast_action,
        flash?.edit_container_url,
        flash?.edit_container_number,
        flash?.eir_delivery_id,
        flash?.eir_container_number,
        pushToast,
    ]);

    useEffect(() => {
        const handleCustomToast = (e) => {
            if (!e?.detail) return;
            pushToast({
                type: e.detail.type || 'success',
                title: e.detail.title || 'Notifikasi',
                message: e.detail.message || '',
                action: e.detail.action || null,
                delay: typeof e.detail.delay === 'number' ? e.detail.delay : null,
            });
        };

        window.addEventListener('app:toast', handleCustomToast);
        window.showAppToast = (title, message, type = 'success', delay = null, action = null) => {
            window.dispatchEvent(new CustomEvent('app:toast', { detail: { title, message, type, delay, action } }));
        };
        window.showToast = (title, message, isError = false, delay = null, action = null) => {
            window.dispatchEvent(
                new CustomEvent('app:toast', {
                    detail: { title, message, type: isError ? 'error' : 'success', delay, action },
                })
            );
        };

        // Route semua browser alert() ke Toast global yang sudah dikonfigurasi
        if (!window.__nativeAlert) {
            window.__nativeAlert = window.alert.bind(window);
        }
        window.alert = (msg) => {
            const text = String(msg ?? '').trim();
            if (!text) return;
            const isError = /\b(gagal|error|salah|tidak valid|tidak ditemukan|tidak boleh|terlalu besar|tidak didukung)\b/i.test(text);
            const isWarning = /\b(harap|silakan|minimal|wajib|pilih|belum|peringatan|centang)\b/i.test(text);
            const type = isError ? 'error' : (isWarning ? 'warning' : 'success');
            const title = isError ? 'Gagal' : (isWarning ? 'Peringatan' : 'Berhasil');
            window.showAppToast(title, text, type);
        };

        return () => {
            window.removeEventListener('app:toast', handleCustomToast);
        };
    }, [pushToast]);

    if (toasts.length === 0) {
        return null;
    }

    const toneMap = {
        success: { badge: 'bg-success text-white', titleCls: 'text-success', icon: 'fa-check' },
        error: { badge: 'bg-danger text-white', titleCls: 'text-danger', icon: 'fa-xmark' },
        warning: { badge: 'bg-warning text-dark', titleCls: 'text-warning', icon: 'fa-exclamation' },
        info: { badge: 'bg-info text-white', titleCls: 'text-info', icon: 'fa-info' },
    };

    return (
        <div
            className="toast-container position-fixed bottom-0 end-0 p-3"
            style={{ zIndex: 1120 }}
            aria-live="polite"
            aria-atomic="true"
        >
            {toasts.map((item) => {
                const tone = toneMap[item.type] || toneMap.success;
                return (
                    <div
                        key={item.id}
                        className="toast show border shadow-lg"
                        role="alert"
                        aria-live="assertive"
                        aria-atomic="true"
                    >
                        <div className="toast-header">
                            <span
                                className={`rounded-2 me-2 d-inline-flex align-items-center justify-content-center flex-shrink-0 ${tone.badge}`}
                                style={{ width: '1.35rem', height: '1.35rem' }}
                            >
                                <i className={`fa-solid ${tone.icon} fs-2xs`} aria-hidden="true"></i>
                            </span>
                            <strong className={`me-auto ${tone.titleCls}`}>{item.title}</strong>
                            <small className="text-body-secondary">Baru saja</small>
                            <button
                                type="button"
                                onClick={() => dismissToast(item.id)}
                                className="btn-close"
                                aria-label="Close"
                            ></button>
                        </div>
                        <div className="toast-body fs-xs">
                            <div>{item.message}</div>
                            {item.edit_container_url && (
                                <div className="mt-2 pt-2 border-top">
                                    <button
                                        type="button"
                                        onClick={() => router.visit(item.edit_container_url)}
                                        className="btn btn-success btn-sm d-inline-flex align-items-center gap-1 fs-2xs fw-semibold"
                                    >
                                        <i className="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                                        <span>Input Posisi Yard {item.edit_container_number}</span>
                                    </button>
                                </div>
                            )}
                            {item.eir_delivery_id && (
                                <div className="mt-2 pt-2 border-top d-flex flex-wrap gap-1">
                                    <button
                                        type="button"
                                        onClick={() =>
                                            window.openFilePreview?.({
                                                url: `/super/container/delivery/${item.eir_delivery_id}/pdf?inline=1`,
                                                downloadUrl: `/super/container/delivery/${item.eir_delivery_id}/pdf`,
                                                title: `EIR Delivery ${item.eir_container_number || ''}`.trim(),
                                                isPdf: true,
                                            })
                                        }
                                        className="btn btn-indigo btn-sm fs-2xs fw-semibold cursor-pointer"
                                    >
                                        <i className="fa-solid fa-eye me-1" aria-hidden="true"></i>
                                        Preview EIR
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => {
                                            window.location.assign(`/super/container/delivery/${item.eir_delivery_id}/pdf`);
                                        }}
                                        className="btn btn-danger btn-sm fs-2xs fw-semibold"
                                    >
                                        <i className="fa-solid fa-file-pdf me-1" aria-hidden="true"></i>
                                        Export PDF
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                );
            })}
        </div>
    );
}
