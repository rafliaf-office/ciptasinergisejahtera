import React, { useEffect, useMemo, useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function buildPageNumbers(currentPage, totalPages) {
    if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }
    const pages = [1];
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(totalPages - 1, currentPage + 1);
    if (start > 2) pages.push('ellipsis-start');
    for (let p = start; p <= end; p++) pages.push(p);
    if (end < totalPages - 1) pages.push('ellipsis-end');
    pages.push(totalPages);
    return pages;
}

function BsModal({ open, onClose, title, icon, iconClass = 'bg-danger-subtle text-danger', size = '', children }) {
    useEffect(() => {
        if (!open) return;
        const handleKey = (e) => {
            if (e.key === 'Escape') onClose();
        };
        document.addEventListener('keydown', handleKey);
        document.body.classList.add('modal-open');
        return () => {
            document.removeEventListener('keydown', handleKey);
            document.body.classList.remove('modal-open');
        };
    }, [open, onClose]);

    if (!open) return null;

    return (
        <>
            <div
                className="modal fade show d-block"
                tabIndex="-1"
                role="dialog"
                aria-modal="true"
                onClick={(e) => {
                    if (e.target === e.currentTarget) onClose();
                }}
            >
                <div className={`modal-dialog modal-dialog-centered ${size}`}>
                    <div className="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                        <div className="modal-header bg-body-tertiary border-bottom px-4 py-3">
                            <div className="d-flex align-items-center gap-2">
                                <span
                                    className={`d-inline-flex align-items-center justify-content-center rounded-3 ${iconClass}`}
                                    style={{ width: 34, height: 34 }}
                                >
                                    <i className={`fa-solid ${icon}`} />
                                </span>
                                <h5 className="modal-title fw-bold fs-6 mb-0">{title}</h5>
                            </div>
                            <button type="button" className="btn-close" aria-label="Tutup" onClick={onClose} />
                        </div>
                        {children}
                    </div>
                </div>
            </div>
            <div className="modal-backdrop fade show" />
        </>
    );
}

export default function ContainerDamage({
    title = 'Container Damage',
    damages = [],
    loloOptions = [],
    stats = { total: 0, receiving: 0, delivery: 0, today: 0 },
    urls = {
        dashboard: '/super/dashboard',
        containers: '/super/container',
        store: '/super/container/damage',
    },
}) {
    // Filters & Pagination
    const [searchQuery, setSearchQuery] = useState('');
    const [movementFilter, setMovementFilter] = useState('all');
    const [customerFilter, setCustomerFilter] = useState('all');
    const [perPage, setPerPage] = useState(15);
    const [currentPage, setCurrentPage] = useState(1);

    // Add / Edit Modal
    const [modalOpen, setModalOpen] = useState(false);
    const [editingItem, setEditingItem] = useState(null);
    const [loloSearch, setLoloSearch] = useState('');
    const form = useForm({
        container_lolo_id: '',
        keterangan: '',
    });

    // Delete Modal
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const customerOptions = useMemo(() => {
        const set = new Set();
        for (const d of damages) {
            if (d.customer_name && d.customer_name !== '-') set.add(d.customer_name);
        }
        return Array.from(set).sort((a, b) => a.localeCompare(b));
    }, [damages]);

    const filteredDamages = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return damages.filter((d) => {
            const movLower = String(d.movement_type || '').toLowerCase();
            if (movementFilter === 'receiving' && (movLower.includes('del') || movLower.includes('relokasi'))) {
                return false;
            }
            if (movementFilter === 'delivery' && !movLower.includes('del') && !movLower.includes('relokasi')) {
                return false;
            }
            if (customerFilter !== 'all' && d.customer_name !== customerFilter) {
                return false;
            }
            if (q) {
                const hay = [
                    `#${d.container_damage_id}`,
                    `#${d.container_lolo_id}`,
                    d.container_number,
                    d.size_code,
                    d.customer_name,
                    d.movement_type,
                    d.ro_number,
                    d.do_number,
                    d.vessel,
                    d.nomor_polisi,
                    d.keterangan,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [damages, searchQuery, movementFilter, customerFilter]);

    useEffect(() => {
        setCurrentPage(1);
    }, [searchQuery, movementFilter, customerFilter, perPage]);

    const totalFiltered = filteredDamages.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
    const safePage = Math.min(currentPage, totalPages);
    const paginatedDamages = useMemo(() => {
        const start = (safePage - 1) * perPage;
        return filteredDamages.slice(start, start + perPage);
    }, [filteredDamages, safePage, perPage]);

    const startItem = totalFiltered === 0 ? 0 : (safePage - 1) * perPage + 1;
    const endItem = Math.min(safePage * perPage, totalFiltered);
    const pageNumbers = useMemo(() => buildPageNumbers(safePage, totalPages), [safePage, totalPages]);

    const hasActiveFilters = searchQuery.trim() !== '' || movementFilter !== 'all' || customerFilter !== 'all';

    // Filtered LOLO options inside modal
    const filteredLoloOptions = useMemo(() => {
        const q = loloSearch.trim().toLowerCase();
        if (!q) return loloOptions.slice(0, 100);
        return loloOptions
            .filter((opt) => opt.label.toLowerCase().includes(q) || String(opt.lolo_id) === q)
            .slice(0, 100);
    }, [loloOptions, loloSearch]);

    const selectedLoloMeta = useMemo(() => {
        return loloOptions.find((o) => String(o.lolo_id) === String(form.data.container_lolo_id)) || null;
    }, [loloOptions, form.data.container_lolo_id]);

    const openCreateModal = () => {
        setEditingItem(null);
        setLoloSearch('');
        form.clearErrors();
        form.setData({
            container_lolo_id: '',
            keterangan: '',
        });
        setModalOpen(true);
    };

    const openEditModal = (item) => {
        setEditingItem(item);
        setLoloSearch('');
        form.clearErrors();
        form.setData({
            container_lolo_id: String(item.container_lolo_id),
            keterangan: item.keterangan || '',
        });
        setModalOpen(true);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editingItem) {
            form.put(`/super/container/damage/${editingItem.container_damage_id}`, {
                preserveScroll: true,
                onSuccess: () => setModalOpen(false),
            });
        } else {
            form.post(urls.store, {
                preserveScroll: true,
                onSuccess: () => setModalOpen(false),
            });
        }
    };

    const executeDelete = () => {
        if (!deleteTarget) return;
        setDeleting(true);
        router.delete(`/super/container/damage/${deleteTarget.container_damage_id}`, {
            preserveScroll: true,
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="d-flex flex-column gap-4 pb-4">
                {/* Header & Breadcrumb */}
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div>
                        <nav aria-label="breadcrumb" className="mb-1">
                            <ol className="breadcrumb mb-0 small fw-semibold">
                                <li className="breadcrumb-item">
                                    <Link href={urls.dashboard} className="text-decoration-none">
                                        Dashboard
                                    </Link>
                                </li>
                                <li className="breadcrumb-item">
                                    <Link href={urls.containers} className="text-decoration-none">
                                        Kontainer
                                    </Link>
                                </li>
                                <li className="breadcrumb-item active text-danger" aria-current="page">
                                    Container Damage
                                </li>
                            </ol>
                        </nav>
                        <div className="d-flex align-items-center gap-3 mt-1">
                            <div
                                className="rounded-3 bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style={{ width: 44, height: 44 }}
                            >
                                <i className="fa-solid fa-triangle-exclamation fs-5" />
                            </div>
                            <div>
                                <h1 className="h4 fw-bold text-body mb-0">Pencatatan Container Damage</h1>
                                <p className="text-body-secondary small mb-0">
                                    Pencatatan kerusakan kontainer pada tabel <code>container_damage</code> yang terhubung FK ke <code>container_lolo</code>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={openCreateModal}
                            className="btn btn-danger btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-plus" />
                            <span>Catat Container Damage</span>
                        </button>
                    </div>
                </div>

                {/* 4 KPI Stat Cards */}
                <div className="row g-3">
                    <div className="col-6 col-xl-3">
                        <div
                            role="button"
                            onClick={() => setMovementFilter('all')}
                            className={`card border shadow-sm rounded-4 h-100 ${
                                movementFilter === 'all' ? 'border-danger' : 'border-secondary-subtle'
                            }`}
                        >
                            <div className="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                        Total Damage
                                    </span>
                                    <div className="fs-3 fw-bold text-danger mt-1">
                                        {Number(stats.total || 0).toLocaleString('id-ID')}
                                    </div>
                                </div>
                                <div
                                    className="rounded-3 bg-danger-subtle text-danger d-flex align-items-center justify-content-center fs-5"
                                    style={{ width: 46, height: 46 }}
                                >
                                    <i className="fa-solid fa-triangle-exclamation" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-6 col-xl-3">
                        <div
                            role="button"
                            onClick={() => setMovementFilter('receiving')}
                            className={`card border shadow-sm rounded-4 h-100 ${
                                movementFilter === 'receiving' ? 'border-success' : 'border-secondary-subtle'
                            }`}
                        >
                            <div className="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                        Dari Receiving (In)
                                    </span>
                                    <div className="fs-3 fw-bold text-success mt-1">
                                        {Number(stats.receiving || 0).toLocaleString('id-ID')}
                                    </div>
                                </div>
                                <div
                                    className="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center fs-5"
                                    style={{ width: 46, height: 46 }}
                                >
                                    <i className="fa-solid fa-truck-ramp-box" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-6 col-xl-3">
                        <div
                            role="button"
                            onClick={() => setMovementFilter('delivery')}
                            className={`card border shadow-sm rounded-4 h-100 ${
                                movementFilter === 'delivery' ? 'border-primary' : 'border-secondary-subtle'
                            }`}
                        >
                            <div className="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                        Dari Delivery (Out)
                                    </span>
                                    <div className="fs-3 fw-bold text-primary mt-1">
                                        {Number(stats.delivery || 0).toLocaleString('id-ID')}
                                    </div>
                                </div>
                                <div
                                    className="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center fs-5"
                                    style={{ width: 46, height: 46 }}
                                >
                                    <i className="fa-solid fa-truck-arrow-right" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-6 col-xl-3">
                        <div className="card border border-secondary-subtle shadow-sm rounded-4 h-100">
                            <div className="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                        Dicatat Hari Ini
                                    </span>
                                    <div className="fs-3 fw-bold text-warning mt-1">
                                        {Number(stats.today || 0).toLocaleString('id-ID')}
                                    </div>
                                </div>
                                <div
                                    className="rounded-3 bg-warning-subtle text-warning d-flex align-items-center justify-content-center fs-5"
                                    style={{ width: 46, height: 46 }}
                                >
                                    <i className="fa-solid fa-calendar-day" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Main Table Card */}
                <div className="card border-0 shadow-sm rounded-4 overflow-hidden">
                    {/* Filter Bar */}
                    <div className="card-header bg-body-tertiary border-bottom p-3">
                        <div className="row g-2 align-items-center">
                            <div className="col-12 col-md-4">
                                <div className="input-group input-group-sm">
                                    <span className="input-group-text bg-body border-end-0">
                                        <i className="fa-solid fa-magnifying-glass text-body-secondary" />
                                    </span>
                                    <input
                                        type="search"
                                        className="form-control border-start-0"
                                        placeholder="Cari no kontainer, LOLO ID, RO/DO, vessel..."
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                    />
                                </div>
                            </div>
                            <div className="col-6 col-md-2">
                                <select
                                    className="form-select form-select-sm"
                                    value={movementFilter}
                                    onChange={(e) => setMovementFilter(e.target.value)}
                                >
                                    <option value="all">Semua Transaksi</option>
                                    <option value="receiving">Receiving (Gate-In)</option>
                                    <option value="delivery">Delivery (Gate-Out)</option>
                                </select>
                            </div>
                            <div className="col-6 col-md-3">
                                <select
                                    className="form-select form-select-sm"
                                    value={customerFilter}
                                    onChange={(e) => setCustomerFilter(e.target.value)}
                                >
                                    <option value="all">Semua Customer</option>
                                    {customerOptions.map((c) => (
                                        <option key={c} value={c}>
                                            {c}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-1">
                                <select
                                    className="form-select form-select-sm"
                                    value={perPage}
                                    onChange={(e) => setPerPage(Number(e.target.value))}
                                >
                                    {[15, 25, 50, 100].map((n) => (
                                        <option key={n} value={n}>
                                            {n}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-6 col-md-2 d-flex justify-content-end">
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setSearchQuery('');
                                            setMovementFilter('all');
                                            setCustomerFilter('all');
                                        }}
                                        className="btn btn-sm btn-outline-danger rounded-3 w-100 fw-semibold d-inline-flex align-items-center justify-content-center gap-1"
                                    >
                                        <i className="fa-solid fa-rotate-left" />
                                        <span>Reset</span>
                                    </button>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Table */}
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 small">
                            <thead className="table-light text-uppercase text-body-secondary" style={{ fontSize: '0.72rem' }}>
                                <tr>
                                    <th className="text-center" style={{ width: 48 }}>#</th>
                                    <th>ID Damage</th>
                                    <th>No Kontainer</th>
                                    <th>Tipe &amp; Grade</th>
                                    <th>Customer</th>
                                    <th>Transaksi LOLO (FK)</th>
                                    <th>RO / DO &amp; Vessel</th>
                                    <th>Keterangan</th>
                                    <th>Dicatat Pada</th>
                                    <th className="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {paginatedDamages.length === 0 ? (
                                    <tr>
                                        <td colSpan={10} className="text-center py-5 text-body-secondary">
                                            <i className="fa-solid fa-triangle-exclamation fs-2 d-block mb-2 opacity-50" />
                                            {damages.length === 0
                                                ? 'Belum ada catatan Container Damage. Klik "Catat Container Damage" untuk menambahkan.'
                                                : 'Tidak ada data Container Damage yang sesuai filter.'}
                                        </td>
                                    </tr>
                                ) : (
                                    paginatedDamages.map((item, idx) => {
                                        const movLower = String(item.movement_type || '').toLowerCase();
                                        const isDel = movLower.includes('del') || movLower.includes('relokasi');
                                        return (
                                            <tr key={item.container_damage_id}>
                                                <td className="text-center text-body-secondary fw-medium">
                                                    {startItem + idx}
                                                </td>
                                                <td className="font-monospace fw-bold text-danger">
                                                    #DMG-{item.container_damage_id}
                                                </td>
                                                <td>
                                                    {item.container_detail_url ? (
                                                        <Link
                                                            href={item.container_detail_url}
                                                            className="font-monospace fw-bold text-primary text-decoration-none"
                                                        >
                                                            {item.container_number}
                                                        </Link>
                                                    ) : (
                                                        <span className="font-monospace fw-bold text-body">
                                                            {item.container_number}
                                                        </span>
                                                    )}
                                                </td>
                                                <td>
                                                    <div className="d-flex flex-column gap-1">
                                                        <span className="font-monospace fw-semibold text-body">
                                                            {item.size_code}
                                                        </span>
                                                        <span className="badge bg-body-tertiary text-body-secondary border w-fit" style={{ fontSize: '0.68rem' }}>
                                                            {item.grade_name}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td className="fw-semibold text-body">{item.customer_name}</td>
                                                <td>
                                                    <div className="d-flex flex-column gap-1">
                                                        <div className="d-flex align-items-center gap-1 flex-wrap">
                                                            <span className="badge bg-secondary-subtle text-body font-monospace">
                                                                LOLO #{item.container_lolo_id}
                                                            </span>
                                                            <span
                                                                className={`badge rounded-pill ${
                                                                    isDel
                                                                        ? 'bg-primary-subtle text-primary'
                                                                        : 'bg-success-subtle text-success'
                                                                }`}
                                                            >
                                                                {item.movement_type}
                                                            </span>
                                                        </div>
                                                        <span className="text-body-secondary" style={{ fontSize: '0.73rem' }}>
                                                            {item.tanggal_shift} • {item.shift}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div className="text-body-secondary" style={{ fontSize: '0.75rem' }}>
                                                        <div>
                                                            <strong className="text-body">{isDel ? 'DO' : 'RO'}:</strong>{' '}
                                                            {isDel ? item.do_number : item.ro_number}
                                                        </div>
                                                        <div>
                                                            <strong className="text-body">Vessel:</strong> {item.vessel}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td className="text-body-secondary" style={{ maxWidth: 220 }}>
                                                    {item.keterangan || <span className="opacity-50 fst-italic">-</span>}
                                                </td>
                                                <td className="text-body-secondary text-nowrap" style={{ fontSize: '0.76rem' }}>
                                                    {item.created_at}
                                                </td>
                                                <td className="text-end">
                                                    <div className="btn-group btn-group-sm">
                                                        <button
                                                            type="button"
                                                            onClick={() => openEditModal(item)}
                                                            className="btn btn-outline-primary"
                                                            title="Edit Container Damage"
                                                        >
                                                            <i className="fa-solid fa-pen-to-square" />
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setDeleteTarget(item)}
                                                            className="btn btn-outline-danger"
                                                            title="Hapus Container Damage"
                                                        >
                                                            <i className="fa-solid fa-trash" />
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

                    {/* Pagination Footer */}
                    {totalFiltered > 0 && (
                        <div className="card-footer bg-body-tertiary border-top p-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                            <div className="small text-body-secondary">
                                Menampilkan <strong className="text-body">{startItem}</strong>–
                                <strong className="text-body">{endItem}</strong> dari{' '}
                                <strong className="text-body">{totalFiltered}</strong> data
                            </div>
                            <nav aria-label="Pagination container damage">
                                <ul className="pagination pagination-sm mb-0">
                                    <li className={`page-item ${safePage <= 1 ? 'disabled' : ''}`}>
                                        <button
                                            type="button"
                                            className="page-link"
                                            onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                            disabled={safePage <= 1}
                                        >
                                            &lsaquo;
                                        </button>
                                    </li>
                                    {pageNumbers.map((item) =>
                                        typeof item === 'string' ? (
                                            <li key={item} className="page-item disabled">
                                                <span className="page-link">…</span>
                                            </li>
                                        ) : (
                                            <li key={item} className={`page-item ${safePage === item ? 'active' : ''}`}>
                                                <button
                                                    type="button"
                                                    className="page-link"
                                                    onClick={() => setCurrentPage(item)}
                                                >
                                                    {item}
                                                </button>
                                            </li>
                                        )
                                    )}
                                    <li className={`page-item ${safePage >= totalPages ? 'disabled' : ''}`}>
                                        <button
                                            type="button"
                                            className="page-link"
                                            onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                            disabled={safePage >= totalPages}
                                        >
                                            &rsaquo;
                                        </button>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    )}
                </div>
            </div>

            {/* Modal Tambah / Edit Container Damage */}
            <BsModal
                open={modalOpen}
                onClose={() => setModalOpen(false)}
                title={editingItem ? `Edit Container Damage #DMG-${editingItem.container_damage_id}` : 'Catat Container Damage Baru'}
                icon={editingItem ? 'fa-pen-to-square' : 'fa-triangle-exclamation'}
                iconClass="bg-danger-subtle text-danger"
                size="modal-lg"
            >
                <form onSubmit={handleSubmit}>
                    <div className="modal-body p-4 d-flex flex-column gap-3">
                        {/* Quick Search for LOLO */}
                        <div>
                            <label className="form-label small fw-bold text-uppercase text-body-secondary mb-1">
                                Cari Transaksi <code>container_lolo</code>
                            </label>
                            <div className="input-group input-group-sm">
                                <span className="input-group-text bg-body-tertiary">
                                    <i className="fa-solid fa-magnifying-glass text-body-secondary" />
                                </span>
                                <input
                                    type="search"
                                    className="form-control"
                                    placeholder="Ketik No Kontainer, LOLO ID, atau Customer untuk menyaring daftar..."
                                    value={loloSearch}
                                    onChange={(e) => setLoloSearch(e.target.value)}
                                />
                            </div>
                        </div>

                        {/* Select container_lolo_id (FK) */}
                        <div>
                            <label className="form-label small fw-bold text-uppercase text-body-secondary mb-1">
                                Pilih Transaksi Container LOLO (<code>container_lolo_id</code>) <span className="text-danger">*</span>
                            </label>
                            <select
                                required
                                value={form.data.container_lolo_id}
                                onChange={(e) => {
                                    const nextId = e.target.value;
                                    const found = loloOptions.find((o) => String(o.lolo_id) === nextId);
                                    form.setData((prev) => ({
                                        ...prev,
                                        container_lolo_id: nextId,
                                        keterangan: prev.keterangan || found?.keterangan || '',
                                    }));
                                }}
                                className={`form-select form-select-sm ${form.errors.container_lolo_id ? 'is-invalid' : ''}`}
                            >
                                <option value="">-- Pilih Transaksi LOLO (Receiving / Delivery) --</option>
                                {filteredLoloOptions.map((opt) => (
                                    <option key={opt.lolo_id} value={String(opt.lolo_id)}>
                                        {opt.label}
                                    </option>
                                ))}
                            </select>
                            {form.errors.container_lolo_id && (
                                <div className="invalid-feedback">{form.errors.container_lolo_id}</div>
                            )}
                            <div className="form-text small">
                                Terhubung langsung melalui Foreign Key <code>container_damage.container_lolo_id</code> → <code>container_lolo.lolo_id</code>.
                            </div>
                        </div>

                        {/* Preview Selected LOLO Details */}
                        {selectedLoloMeta && (
                            <div className="rounded-3 border border-secondary-subtle bg-body-tertiary p-3 small">
                                <div className="row g-2">
                                    <div className="col-6 col-md-4">
                                        <span className="text-body-secondary d-block" style={{ fontSize: '0.72rem' }}>No Kontainer</span>
                                        <strong className="font-monospace text-primary">{selectedLoloMeta.container_number}</strong>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <span className="text-body-secondary d-block" style={{ fontSize: '0.72rem' }}>Customer</span>
                                        <strong>{selectedLoloMeta.customer_name}</strong>
                                    </div>
                                    <div className="col-6 col-md-4">
                                        <span className="text-body-secondary d-block" style={{ fontSize: '0.72rem' }}>Movement / Tanggal</span>
                                        <strong>
                                            {selectedLoloMeta.movement_type} • {selectedLoloMeta.tanggal_shift}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* Keterangan Kerusakan (tersimpan ke container_lolo.keterangan & container_logs) */}
                        <div>
                            <label className="form-label small fw-bold text-uppercase text-body-secondary mb-1">
                                Catatan / Keterangan Kerusakan (Opsional)
                            </label>
                            <textarea
                                rows={3}
                                placeholder="Contoh: Pintu belakang penyok, lantai bocor, karet seal rusak..."
                                className={`form-control form-control-sm ${form.errors.keterangan ? 'is-invalid' : ''}`}
                                value={form.data.keterangan}
                                onChange={(e) => form.setData('keterangan', e.target.value)}
                            />
                            {form.errors.keterangan && (
                                <div className="invalid-feedback">{form.errors.keterangan}</div>
                            )}
                        </div>
                    </div>

                    <div className="modal-footer bg-body-tertiary px-4 py-3">
                        <button
                            type="button"
                            className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                            onClick={() => setModalOpen(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="btn btn-danger btn-sm rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {form.processing && <span className="spinner-border spinner-border-sm" />}
                            <span>{editingItem ? 'Simpan Perubahan' : 'Simpan Container Damage'}</span>
                        </button>
                    </div>
                </form>
            </BsModal>

            {/* Modal Konfirmasi Hapus */}
            <BsModal
                open={Boolean(deleteTarget)}
                onClose={() => !deleting && setDeleteTarget(null)}
                title="Hapus Catatan Damage?"
                icon="fa-trash-can"
                iconClass="bg-danger-subtle text-danger"
                size="modal-sm"
            >
                <div className="modal-body p-4 text-center">
                    <div
                        className="rounded-4 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center fs-3 mb-3"
                        style={{ width: 56, height: 56 }}
                    >
                        <i className="fa-solid fa-trash-can" />
                    </div>
                    <p className="small text-body-secondary mb-0">
                        Hapus catatan Container Damage untuk{' '}
                        <strong className="text-body font-monospace">{deleteTarget?.container_number}</strong>{' '}
                        (<code>LOLO #{deleteTarget?.container_lolo_id}</code>)?
                    </p>
                </div>
                <div className="modal-footer bg-body-tertiary px-4 py-3 d-flex gap-2">
                    <button
                        type="button"
                        disabled={deleting}
                        className="btn btn-light border btn-sm rounded-3 flex-fill fw-semibold"
                        onClick={() => setDeleteTarget(null)}
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        disabled={deleting}
                        className="btn btn-danger btn-sm rounded-3 flex-fill fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                        onClick={executeDelete}
                    >
                        {deleting && <span className="spinner-border spinner-border-sm" />}
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </BsModal>
        </SuperLayout>
    );
}
