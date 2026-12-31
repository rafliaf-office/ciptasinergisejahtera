import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { router } from '@inertiajs/react';
import TablePagination, { TableLoadingRow } from './TablePagination';

function resolveCsrfToken(explicitToken) {
    if (explicitToken) return explicitToken;
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') || '' : '';
}

function daysBadgeClass(days) {
    if (days <= 3) return 'surface-soft-rose text-danger border border-danger-subtle';
    if (days <= 7) return 'surface-soft-amber text-warning border border-warning-subtle';
    return 'bg-body-tertiary text-body-secondary border border-secondary-subtle';
}

export function TrashTabPanel({
    module,
    moduleLabel = 'Data',
    csrfToken = '',
    onRestored,
    onCountChange,
    refreshKey = 0,
}) {
    const [records, setRecords] = useState({
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: 0,
        to: 0,
    });
    const [totalInModule, setTotalInModule] = useState(0);
    const [retentionDays, setRetentionDays] = useState(30);
    const [search, setSearch] = useState('');
    const [perPage, setPerPage] = useState(10);
    const [loading, setLoading] = useState(false);
    const [actionId, setActionId] = useState(null);
    const [notice, setNotice] = useState(null);
    const [forceTarget, setForceTarget] = useState(null);
    const [confirmEmptyOpen, setConfirmEmptyOpen] = useState(false);
    const [emptying, setEmptying] = useState(false);
    const isFirstSearch = useRef(true);
    const abortRef = useRef(null);

    const token = resolveCsrfToken(csrfToken);

    useEffect(() => {
        if (forceTarget || confirmEmptyOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => {
            document.body.style.overflow = '';
        };
    }, [forceTarget, confirmEmptyOpen]);

    const fetchTrash = async (overrides = {}) => {
        const payload = {
            module,
            search: (overrides.search !== undefined ? overrides.search : search).trim(),
            per_page: overrides.per_page !== undefined ? overrides.per_page : perPage,
            page: overrides.page !== undefined ? overrides.page : 1,
        };

        if (abortRef.current) {
            abortRef.current.abort();
        }
        const controller = new AbortController();
        abortRef.current = controller;

        setLoading(true);
        try {
            const res = await fetch('/super/trash/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify(payload),
                signal: controller.signal,
            });
            if (!res.ok) {
                throw new Error('Gagal memuat data Sampah.');
            }
            const json = await res.json();
            if (json?.records) setRecords(json.records);
            const nextTotal = Number(json?.total_in_module ?? json?.records?.total ?? 0);
            setTotalInModule(nextTotal);
            if (json?.retention_days) setRetentionDays(Number(json.retention_days));
            if (typeof onCountChange === 'function') {
                onCountChange(nextTotal);
            }
        } catch (err) {
            if (err?.name !== 'AbortError') {
                setNotice({ type: 'error', text: err?.message || 'Gagal memuat data Sampah.' });
            }
        } finally {
            if (abortRef.current === controller) {
                setLoading(false);
            }
        }
    };

    useEffect(() => {
        fetchTrash({ page: 1 });
        return () => {
            if (abortRef.current) abortRef.current.abort();
        };
    }, [module, refreshKey]);

    useEffect(() => {
        if (isFirstSearch.current) {
            isFirstSearch.current = false;
            return undefined;
        }
        const timer = setTimeout(() => {
            fetchTrash({ search, page: 1 });
        }, 300);
        return () => clearTimeout(timer);
    }, [search]);

    const handleRestore = async (item) => {
        if (!item?.trash_id || actionId !== null) return;
        setActionId(item.trash_id);
        setNotice(null);
        try {
            const res = await fetch(`/super/trash/${item.trash_id}/restore`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({}),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.ok) {
                setNotice({ type: 'error', text: json?.message || 'Gagal memulihkan data.' });
                return;
            }
            setNotice({ type: 'success', text: json.message || 'Data berhasil dipulihkan.' });
            await fetchTrash({ page: records.current_page || 1 });
            if (typeof onRestored === 'function') {
                onRestored(item);
            }
        } catch (err) {
            setNotice({ type: 'error', text: 'Terjadi kesalahan saat memulihkan data.' });
        } finally {
            setActionId(null);
        }
    };

    const handleForceDelete = async () => {
        if (!forceTarget?.trash_id || actionId !== null) return;
        setActionId(forceTarget.trash_id);
        setNotice(null);
        try {
            const res = await fetch(`/super/trash/${forceTarget.trash_id}/force`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.ok) {
                setNotice({ type: 'error', text: json?.message || 'Gagal menghapus data secara permanen.' });
                return;
            }
            setForceTarget(null);
            setNotice({ type: 'success', text: json.message || 'Data dihapus permanen.' });
            await fetchTrash({ page: records.current_page || 1 });
        } catch (err) {
            setNotice({ type: 'error', text: 'Terjadi kesalahan saat menghapus data permanen.' });
        } finally {
            setActionId(null);
        }
    };

    const handleEmptyTrash = async () => {
        if (emptying) return;
        setEmptying(true);
        setNotice(null);
        try {
            const res = await fetch('/super/trash/empty', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ module }),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json?.ok) {
                setNotice({ type: 'error', text: json?.message || 'Gagal mengosongkan Sampah.' });
                return;
            }
            setConfirmEmptyOpen(false);
            setNotice({ type: 'success', text: json.message || 'Sampah berhasil dikosongkan.' });
            await fetchTrash({ page: 1 });
        } catch (err) {
            setNotice({ type: 'error', text: 'Terjadi kesalahan saat mengosongkan Sampah.' });
        } finally {
            setEmptying(false);
        }
    };

    const items = records?.data || [];

    return (
        <div className="bs-stack-3 w-100">
            {/* Info Banner */}
            <div className="p-3 rounded-4 surface-soft-amber border border-warning-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                <div className="d-flex align-items-start align-items-md-center gap-2 fs-xs text-warning-emphasis">
                    <i className="fa-solid fa-clock-rotate-left flex-shrink-0 mt-1 mt-md-0" aria-hidden="true"></i>
                    <span>
                        Data yang dihapus dari <strong>{moduleLabel}</strong> disimpan sementara di tab <strong>Sampah</strong> dan akan{' '}
                        <strong>terhapus permanen secara otomatis setelah {retentionDays} hari</strong>. Anda dapat memulihkan atau menghapus permanen secara manual kapan saja.
                    </span>
                </div>
                {totalInModule > 0 && (
                    <button
                        type="button"
                        onClick={() => setConfirmEmptyOpen(true)}
                        disabled={loading || emptying}
                        className="btn btn-sm btn-danger rounded-3 px-3 fw-semibold flex-shrink-0 d-inline-flex align-items-center gap-1"
                    >
                        <i className="fa-solid fa-dumpster-fire" aria-hidden="true"></i>
                        <span>Kosongkan Sampah ({totalInModule})</span>
                    </button>
                )}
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
                    <button
                        type="button"
                        onClick={() => setNotice(null)}
                        className="btn-close"
                        aria-label="Tutup notifikasi"
                    />
                </div>
            )}

            {/* Main Trash Card */}
            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                <div className="p-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div className="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                        <div className="input-group input-group-sm" style={{ maxWidth: '340px' }}>
                            <span className="input-group-text bg-body">
                                <i className="fa-solid fa-magnifying-glass text-body-secondary" aria-hidden="true"></i>
                            </span>
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                className="form-control bg-body"
                                placeholder={`Cari di Sampah ${moduleLabel}...`}
                            />
                            {search && (
                                <button
                                    type="button"
                                    onClick={() => setSearch('')}
                                    className="btn bg-body border border-start-0 text-body-secondary"
                                    title="Bersihkan pencarian"
                                >
                                    <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                </button>
                            )}
                        </div>
                        <select
                            value={perPage}
                            onChange={(e) => {
                                const next = Number(e.target.value) || 10;
                                setPerPage(next);
                                fetchTrash({ per_page: next, page: 1 });
                            }}
                            className="form-select form-select-sm bg-body"
                            style={{ width: '110px' }}
                            aria-label="Jumlah baris per halaman"
                        >
                            <option value={10}>10 / hal</option>
                            <option value={25}>25 / hal</option>
                            <option value={50}>50 / hal</option>
                        </select>
                    </div>
                    <button
                        type="button"
                        onClick={() => fetchTrash({ page: records.current_page || 1 })}
                        disabled={loading}
                        className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 fw-semibold d-inline-flex align-items-center gap-1"
                    >
                        <i className={`fa-solid fa-rotate-right ${loading ? 'fa-spin' : ''}`} aria-hidden="true"></i>
                        <span>Refresh</span>
                    </button>
                </div>

                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                        <thead className="bg-body-tertiary text-body-secondary border-bottom border-secondary-subtle">
                            <tr>
                                <th className="ps-3 py-3">No</th>
                                <th className="py-3">Data</th>
                                <th className="py-3">Ringkasan</th>
                                <th className="py-3">Dihapus Oleh</th>
                                <th className="py-3">Waktu Hapus</th>
                                <th className="py-3">Sisa Waktu</th>
                                <th className="pe-3 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <TableLoadingRow colSpan={7} label="Memuat data Sampah..." />
                            ) : items.length > 0 ? (
                                items.map((item, idx) => {
                                    const rowNo = (records.from || 1) + idx;
                                    const isBusy = actionId === item.trash_id;
                                    return (
                                        <tr key={item.trash_id}>
                                            <td className="ps-3 text-body-secondary fw-medium">{rowNo}</td>
                                            <td>
                                                <div className="fw-bold text-body">{item.record_label}</div>
                                                <div className="text-body-secondary font-monospace" style={{ fontSize: '11px' }}>
                                                    ID #{item.record_id}
                                                    {item.has_files && (
                                                        <span className="ms-2 badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                                            <i className="fa-solid fa-paperclip me-1" aria-hidden="true"></i>
                                                            File
                                                        </span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="text-body-secondary" style={{ maxWidth: '280px' }}>
                                                {item.summary || '-'}
                                            </td>
                                            <td className="text-body fw-medium">{item.deleted_by_name}</td>
                                            <td>
                                                <div className="text-body font-monospace">{item.deleted_at_label}</div>
                                                <div className="text-body-secondary" style={{ fontSize: '11px' }}>
                                                    Kedaluwarsa: {item.expires_at_label}
                                                </div>
                                            </td>
                                            <td>
                                                <span className={`badge rounded-pill px-2 py-1 ${daysBadgeClass(item.days_remaining)}`}>
                                                    Sisa {item.days_remaining} hari
                                                </span>
                                            </td>
                                            <td className="pe-3 text-center">
                                                <div className="d-inline-flex align-items-center gap-1">
                                                    <button
                                                        type="button"
                                                        disabled={isBusy}
                                                        onClick={() => handleRestore(item)}
                                                        className="btn btn-sm surface-soft-emerald text-success border border-success-subtle rounded-2 px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                                                        title="Pulihkan data ke daftar aktif"
                                                    >
                                                        <i className={`fa-solid ${isBusy ? 'fa-spinner fa-spin' : 'fa-rotate-left'}`} aria-hidden="true"></i>
                                                        <span>Pulihkan</span>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        disabled={isBusy}
                                                        onClick={() => setForceTarget(item)}
                                                        className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-2 px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                                                        title="Hapus permanen (tidak dapat dipulihkan)"
                                                    >
                                                        <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                        <span>Hapus Permanen</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    );
                                })
                            ) : (
                                <tr>
                                    <td colSpan={7} className="text-center py-5 text-body-secondary">
                                        <i className="fa-regular fa-trash-can fs-3 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                        <div className="fw-semibold text-body">
                                            Sampah {moduleLabel} kosong.
                                        </div>
                                        <div className="fs-xs text-body-secondary mt-1">
                                            Tidak ada data yang sedang berada di Sampah.
                                        </div>
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Pagination Footer */}
                <div className="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                    <div className="text-body-secondary">
                        Menampilkan <span className="fw-semibold text-body">{records.from || 0}</span> -{' '}
                        <span className="fw-semibold text-body">{records.to || 0}</span> dari{' '}
                        <span className="fw-semibold text-body">{records.total || 0}</span> data di Sampah
                    </div>
                    <TablePagination
                        currentPage={records.current_page || 1}
                        totalPages={records.last_page || 1}
                        onPageChange={(p) => fetchTrash({ page: p })}
                        disabled={loading}
                    />
                </div>
            </div>

            {/* Confirm Force Delete Modal */}
            {forceTarget &&
                createPortal(
                    <div
                        className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                        style={{ backgroundColor: 'rgba(15, 23, 42, 0.55)', zIndex: 1090 }}
                        role="dialog"
                        aria-modal="true"
                        onClick={() => !actionId && setForceTarget(null)}
                    >
                        <div
                            className="bg-body rounded-4 border border-secondary-subtle shadow-lg p-4 w-100"
                            style={{ maxWidth: '460px' }}
                            onClick={(e) => e.stopPropagation()}
                        >
                            <div className="d-flex align-items-center gap-3 mb-3">
                                <div
                                    className="rounded-3 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0"
                                    style={{ width: 42, height: 42 }}
                                >
                                    <i className="fa-solid fa-triangle-exclamation fs-5" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h5 className="fw-bold text-body mb-0 fs-6">Hapus Permanen?</h5>
                                    <p className="fs-xs text-body-secondary mb-0">
                                        Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                </div>
                            </div>
                            <p className="fs-xs text-body-secondary mb-3">
                                Data <strong className="text-body">{forceTarget.record_label}</strong> (ID #{forceTarget.record_id}) beserta file lampiran terkait akan dihapus permanen dari sistem.
                            </p>
                            <div className="d-flex justify-content-end gap-2">
                                <button
                                    type="button"
                                    disabled={actionId !== null}
                                    onClick={() => setForceTarget(null)}
                                    className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 fw-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    disabled={actionId !== null}
                                    onClick={handleForceDelete}
                                    className="btn btn-sm btn-danger rounded-3 px-3 fw-semibold"
                                >
                                    {actionId !== null ? (
                                        <>
                                            <i className="fa-solid fa-spinner fa-spin me-1" aria-hidden="true"></i>
                                            Menghapus...
                                        </>
                                    ) : (
                                        'Ya, Hapus Permanen'
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>,
                    document.body
                )}

            {/* Confirm Empty Trash Modal */}
            {confirmEmptyOpen &&
                createPortal(
                    <div
                        className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                        style={{ backgroundColor: 'rgba(15, 23, 42, 0.55)', zIndex: 1090 }}
                        role="dialog"
                        aria-modal="true"
                        onClick={() => !emptying && setConfirmEmptyOpen(false)}
                    >
                        <div
                            className="bg-body rounded-4 border border-secondary-subtle shadow-lg p-4 w-100"
                            style={{ maxWidth: '460px' }}
                            onClick={(e) => e.stopPropagation()}
                        >
                            <div className="d-flex align-items-center gap-3 mb-3">
                                <div
                                    className="rounded-3 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0"
                                    style={{ width: 42, height: 42 }}
                                >
                                    <i className="fa-solid fa-dumpster-fire fs-5" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h5 className="fw-bold text-body mb-0 fs-6">Kosongkan Sampah {moduleLabel}?</h5>
                                    <p className="fs-xs text-body-secondary mb-0">
                                        Seluruh {totalInModule} data di Sampah akan dihapus permanen.
                                    </p>
                                </div>
                            </div>
                            <p className="fs-xs text-body-secondary mb-3">
                                Setelah dikosongkan, seluruh data dan file terkait pada tab Sampah modul <strong>{moduleLabel}</strong> tidak dapat dipulihkan kembali.
                            </p>
                            <div className="d-flex justify-content-end gap-2">
                                <button
                                    type="button"
                                    disabled={emptying}
                                    onClick={() => setConfirmEmptyOpen(false)}
                                    className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 fw-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    disabled={emptying}
                                    onClick={handleEmptyTrash}
                                    className="btn btn-sm btn-danger rounded-3 px-3 fw-semibold"
                                >
                                    {emptying ? (
                                        <>
                                            <i className="fa-solid fa-spinner fa-spin me-1" aria-hidden="true"></i>
                                            Mengosongkan...
                                        </>
                                    ) : (
                                        'Ya, Kosongkan Semua'
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>,
                    document.body
                )}
        </div>
    );
}

/**
 * Helper hook for Inertia pages to keep the "Sampah" tab badge count in sync.
 */
export function useTrashCount(module, csrfToken) {
    const [trashCount, setTrashCount] = useState(0);
    const [trashRefreshKey, setTrashRefreshKey] = useState(0);
    const token = resolveCsrfToken(csrfToken);

    const refreshTrashCount = async () => {
        if (!module) return;
        try {
            const res = await fetch('/super/trash/data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ module, per_page: 5, page: 1 }),
            });
            if (!res.ok) return;
            const json = await res.json();
            setTrashCount(Number(json?.total_in_module ?? json?.records?.total ?? 0));
            setTrashRefreshKey((k) => k + 1);
        } catch (err) {
            // ignore silent count errors
        }
    };

    useEffect(() => {
        if (!module) return;
        refreshTrashCount();
    }, [module]);

    return { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount };
}

/**
 * Switcher mounted inside Blade views wrapped by ReactHtmlMount (Washing & Customer).
 */
export function BladeTrashTabSwitcher({
    module,
    moduleLabel,
    activeLabel = 'Data Aktif',
    activeIcon = 'fa-solid fa-table-list',
    activeTargetId = '',
    csrfToken = '',
}) {
    const [mode, setMode] = useState('active');
    const { trashCount, setTrashCount, trashRefreshKey, refreshTrashCount } = useTrashCount(module, csrfToken);

    useEffect(() => {
        if (!activeTargetId) return;
        const el = document.getElementById(activeTargetId);
        if (!el) return;
        if (mode === 'trash') {
            el.classList.add('d-none');
        } else {
            el.classList.remove('d-none');
        }
    }, [mode, activeTargetId]);

    return (
        <div className="bs-stack-4 w-100">
            <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-2 d-flex flex-wrap gap-2">
                <button
                    type="button"
                    onClick={() => setMode('active')}
                    className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                        mode === 'active'
                            ? 'btn-primary shadow-sm'
                            : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                    }`}
                >
                    <i className={activeIcon} aria-hidden="true"></i>
                    <span>{activeLabel}</span>
                </button>
                <button
                    type="button"
                    onClick={() => {
                        setMode('trash');
                        refreshTrashCount();
                    }}
                    className={`btn rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 ${
                        mode === 'trash'
                            ? 'btn-danger shadow-sm'
                            : 'bg-body-tertiary text-body-secondary border border-secondary-subtle'
                    }`}
                >
                    <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                    <span>Sampah</span>
                    <span
                        className={`badge rounded-pill ${
                            mode === 'trash'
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

            {mode === 'trash' && (
                <TrashTabPanel
                    module={module}
                    moduleLabel={moduleLabel}
                    csrfToken={csrfToken}
                    refreshKey={trashRefreshKey}
                    onCountChange={setTrashCount}
                    onRestored={() => {
                        router.reload({ preserveScroll: true });
                    }}
                />
            )}
        </div>
    );
}

export default TrashTabPanel;
