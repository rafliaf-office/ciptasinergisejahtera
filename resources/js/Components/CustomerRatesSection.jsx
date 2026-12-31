import React, { useEffect, useMemo, useState } from 'react';
import { createPortal } from 'react-dom';
import { router, useForm } from '@inertiajs/react';

const CATEGORIES = [
    {
        key: 'lolo',
        label: 'LOLO',
        fullLabel: 'LOLO (Lift-On / Lift-Off)',
        icon: 'fa-truck-ramp-box',
        badgeCls: 'bg-success-subtle text-success border border-success-subtle',
        defaultUnit: 'Box/Lift',
        defaultSize: '20ft',
    },
    {
        key: 'storage_container',
        label: 'Storage',
        fullLabel: 'Storage Kontainer (Yard)',
        icon: 'fa-cubes-stacked',
        badgeCls: 'bg-primary-subtle text-primary border border-primary-subtle',
        defaultUnit: 'Box/Hari',
        defaultSize: '20ft',
    },
    {
        key: 'gudang',
        label: 'Gudang',
        fullLabel: 'Gudang (Handling & Operasional)',
        icon: 'fa-boxes-packing',
        badgeCls: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        defaultUnit: 'Ton',
        defaultSize: 'Ton',
    },
    {
        key: 'storage_gudang',
        label: 'Storage Gudang',
        fullLabel: 'Storage Gudang (Sewa & Penyimpanan)',
        icon: 'fa-warehouse',
        badgeCls: 'bg-info-subtle text-info-emphasis border border-info-subtle',
        defaultUnit: 'm²/Bulan',
        defaultSize: 'm²',
    },
    {
        key: 'washing',
        label: 'Washing',
        fullLabel: 'Washing Kontainer',
        icon: 'fa-shower',
        badgeCls: 'bg-info-subtle text-info-emphasis border border-info-subtle',
        defaultUnit: 'Box/Cuci',
        defaultSize: 'All',
    },
    {
        key: 'repair',
        label: 'Repair',
        fullLabel: 'Repair & Maintenance',
        icon: 'fa-wrench',
        badgeCls: 'bg-danger-subtle text-danger border border-danger-subtle',
        defaultUnit: 'Unit',
        defaultSize: 'All',
    },
    {
        key: 'other',
        label: 'Lain-lain',
        fullLabel: 'Kegiatan Lain-lain',
        icon: 'fa-sliders',
        badgeCls: 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
        defaultUnit: 'Kegiatan',
        defaultSize: 'All',
    },
];

const CATEGORY_MAP = Object.fromEntries(CATEGORIES.map((c) => [c.key, c]));

const UNIT_PRESETS = [
    'Box/Lift',
    'Box/Hari',
    'Box/Cuci',
    'Box',
    'm²/Bulan',
    'm²/Hari',
    'Ton/Hari',
    'Ton',
    'm³',
    'Pallet',
    'Pallet/Hari',
    'Jam Kerja',
    'Hari',
    'Unit',
    'Titik',
    'Lembar',
    'Kegiatan',
    'Lump Sum',
];

function formatRupiah(amount) {
    const num = Number(amount || 0);
    return 'Rp ' + num.toLocaleString('id-ID', { maximumFractionDigits: 0 });
}

function RateModal({ open, onClose, title, subtitle, icon, iconClass = 'bg-primary-subtle text-primary', size = '', children }) {
    useEffect(() => {
        if (!open) return;
        const onKey = (e) => {
            if (e.key === 'Escape') onClose();
        };
        document.addEventListener('keydown', onKey);
        document.body.classList.add('modal-open');
        return () => {
            document.removeEventListener('keydown', onKey);
            document.body.classList.remove('modal-open');
        };
    }, [open, onClose]);

    if (!open || typeof document === 'undefined') return null;

    return createPortal(
        <>
            <div
                className="modal fade show d-block"
                style={{ zIndex: 1060 }}
                tabIndex="-1"
                role="dialog"
                aria-modal="true"
                onClick={(e) => {
                    if (e.target === e.currentTarget) onClose();
                }}
            >
                <div className={`modal-dialog modal-dialog-centered modal-dialog-scrollable ${size}`}>
                    <div
                        className="modal-content border-0 rounded-4 shadow-lg overflow-hidden d-flex flex-column"
                        style={{ maxHeight: 'calc(100vh - 2rem)' }}
                    >
                        <div className="modal-header bg-body-tertiary border-bottom px-4 py-3 flex-shrink-0">
                            <div className="d-flex align-items-center gap-3">
                                <span
                                    className={`d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0 ${iconClass}`}
                                    style={{ width: 38, height: 38 }}
                                >
                                    <i className={`fa-solid ${icon}`} />
                                </span>
                                <div>
                                    <h5 className="modal-title fw-bold fs-6 mb-0">{title}</h5>
                                    {subtitle && <div className="small text-body-secondary">{subtitle}</div>}
                                </div>
                            </div>
                            <button type="button" className="btn-close" aria-label="Tutup" onClick={onClose} />
                        </div>
                        {children}
                    </div>
                </div>
            </div>
            <div className="modal-backdrop fade show" style={{ zIndex: 1055 }} />
        </>,
        document.body
    );
}

export default function CustomerRatesSection({
    customer = {},
    rates = [],
    globalTariffs = [],
    containerSizes = [],
    baseUrl = '',
    rateStoreUrl = '',
    rateCopyDefaultsUrl = '',
}) {
    const resolvedBaseUrl = useMemo(() => {
        const raw =
            baseUrl ||
            (typeof window !== 'undefined' ? window.location.pathname : '');
        return String(raw || '').replace(/\/(detail|edit|rates)?\/?$/i, '').replace(/\/+$/, '');
    }, [baseUrl]);

    const effectiveRateStoreUrl = rateStoreUrl || `${resolvedBaseUrl}/rates`;
    const effectiveRateCopyDefaultsUrl = rateCopyDefaultsUrl || `${resolvedBaseUrl}/rates/copy-defaults`;
    const getUpdateUrl = (item) => item?.update_url || `${resolvedBaseUrl}/rates/${item?.id}`;
    const getToggleUrl = (item) => item?.toggle_url || `${resolvedBaseUrl}/rates/${item?.id}/toggle`;
    const getDestroyUrl = (item) => item?.destroy_url || `${resolvedBaseUrl}/rates/${item?.id}`;
    const [activeCategory, setActiveCategory] = useState('all');
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');

    // Modals state
    const [formModalOpen, setFormModalOpen] = useState(false);
    const [editingRate, setEditingRate] = useState(null);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);
    const [copyingDefaults, setCopyingDefaults] = useState(false);
    const [refModalOpen, setRefModalOpen] = useState(false);
    const [refCategory, setRefCategory] = useState('all');

    const form = useForm({
        category: 'lolo',
        tariff_code: '',
        service_name: '',
        size_type: '20ft',
        unit: 'Box/Lift',
        rate: '',
        free_days: 0,
        currency: 'IDR',
        description: '',
        is_active: true,
    });

    const sizeOptions = useMemo(() => {
        const base = ['All', '20ft', '40ft', '45ft', 'Reefer', 'm²', 'Ton', 'CBM', 'Pallet', 'Unit'];
        const extra = (containerSizes || []).map((s) => s.code).filter(Boolean);
        return Array.from(new Set([...base, ...extra]));
    }, [containerSizes]);

    const categoryCounts = useMemo(() => {
        const counts = { all: rates.length };
        CATEGORIES.forEach((c) => {
            counts[c.key] = 0;
        });
        rates.forEach((r) => {
            if (counts[r.category] !== undefined) {
                counts[r.category] += 1;
            } else {
                counts.other += 1;
            }
        });
        return counts;
    }, [rates]);

    const activeCount = useMemo(() => rates.filter((r) => r.is_active).length, [rates]);

    const filteredRates = useMemo(() => {
        const q = search.trim().toLowerCase();
        return rates.filter((r) => {
            if (activeCategory !== 'all' && r.category !== activeCategory) return false;
            if (statusFilter === 'active' && !r.is_active) return false;
            if (statusFilter === 'inactive' && r.is_active) return false;
            if (q) {
                const hay = [
                    r.tariff_code,
                    r.service_name,
                    r.size_type,
                    r.unit,
                    r.description,
                    CATEGORY_MAP[r.category]?.label,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [rates, activeCategory, statusFilter, search]);

    const filteredGlobalTariffs = useMemo(() => {
        if (refCategory === 'all') return globalTariffs;
        return globalTariffs.filter((g) => g.category === refCategory);
    }, [globalTariffs, refCategory]);

    const openCreateModal = (presetCategory = null) => {
        const catKey = presetCategory && CATEGORY_MAP[presetCategory]
            ? presetCategory
            : activeCategory !== 'all'
                ? activeCategory
                : 'lolo';
        const meta = CATEGORY_MAP[catKey] || CATEGORIES[0];
        setEditingRate(null);
        form.clearErrors();
        form.setData({
            category: catKey,
            tariff_code: '',
            service_name: '',
            size_type: meta.defaultSize,
            unit: meta.defaultUnit,
            rate: '',
            free_days: catKey === 'storage_container' ? 5 : 0,
            currency: 'IDR',
            description: '',
            is_active: true,
        });
        setFormModalOpen(true);
    };

    const openCreateFromGlobal = (gt) => {
        setRefModalOpen(false);
        setEditingRate(null);
        form.clearErrors();
        form.setData({
            category: CATEGORY_MAP[gt.category] ? gt.category : 'other',
            tariff_code: gt.tariff_code || '',
            service_name: gt.service_name || '',
            size_type: gt.size_type || 'All',
            unit: gt.unit || 'Kegiatan',
            rate: gt.rate ?? '',
            free_days: gt.free_days ?? 0,
            currency: gt.currency || 'IDR',
            description: gt.description || '',
            is_active: true,
        });
        setFormModalOpen(true);
    };

    const openEditModal = (item) => {
        setEditingRate(item);
        form.clearErrors();
        form.setData({
            category: CATEGORY_MAP[item.category] ? item.category : 'other',
            tariff_code: item.tariff_code || '',
            service_name: item.service_name || '',
            size_type: item.size_type || 'All',
            unit: item.unit || '',
            rate: item.rate ?? '',
            free_days: item.free_days ?? 0,
            currency: item.currency || 'IDR',
            description: item.description || '',
            is_active: Boolean(item.is_active),
        });
        setFormModalOpen(true);
    };

    const handleCategoryChange = (newCat) => {
        const meta = CATEGORY_MAP[newCat];
        if (!editingRate && meta) {
            form.setData((prev) => ({
                ...prev,
                category: newCat,
                unit: meta.defaultUnit,
                size_type: meta.defaultSize,
                free_days: newCat === 'storage_container' ? 5 : 0,
            }));
        } else {
            form.setData('category', newCat);
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editingRate) {
            form.put(getUpdateUrl(editingRate), {
                preserveScroll: true,
                onSuccess: () => {
                    setFormModalOpen(false);
                    setEditingRate(null);
                },
            });
        } else {
            form.post(effectiveRateStoreUrl, {
                preserveScroll: true,
                onSuccess: () => {
                    setFormModalOpen(false);
                },
            });
        }
    };

    const handleToggleStatus = (item) => {
        router.post(getToggleUrl(item), {}, { preserveScroll: true });
    };

    const handleDelete = () => {
        if (!deleteTarget) return;
        setDeleting(true);
        router.delete(getDestroyUrl(deleteTarget), {
            preserveScroll: true,
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    const handleCopyDefaults = () => {
        setCopyingDefaults(true);
        router.post(
            effectiveRateCopyDefaultsUrl,
            {},
            {
                preserveScroll: true,
                onFinish: () => setCopyingDefaults(false),
            }
        );
    };

    return (
        <section id="master-rate-tarif" className="card border border-secondary-subtle shadow-sm rounded-4 overflow-hidden">
            {/* Section Header */}
            <div className="card-header bg-body-tertiary border-bottom px-4 py-3">
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div className="d-flex align-items-start align-items-sm-center gap-3">
                        <div
                            className="rounded-3 bg-primary-subtle text-primary border border-primary-subtle d-flex align-items-center justify-content-center fs-5 flex-shrink-0"
                            style={{ width: 44, height: 44 }}
                        >
                            <i className="fa-solid fa-money-bill-wave" />
                        </div>
                        <div>
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <h2 className="h5 fw-bold text-body mb-0">Master Rate Tarif Semua Kegiatan</h2>
                                <span className="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                    {rates.length} Tarif ({activeCount} Aktif)
                                </span>
                            </div>
                            <p className="small text-body-secondary mb-0 mt-1">
                                Pengaturan tarif khusus untuk <strong>{customer.name || '-'}</strong> meliputi LOLO, Storage, Gudang, Storage Gudang, Washing, Repair, dan Lain-lain.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        {globalTariffs.length > 0 && (
                            <button
                                type="button"
                                onClick={() => setRefModalOpen(true)}
                                className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                            >
                                <i className="fa-solid fa-book-open" />
                                <span>Referensi Standar ({globalTariffs.length})</span>
                            </button>
                        )}
                        <button
                            type="button"
                            disabled={copyingDefaults}
                            onClick={handleCopyDefaults}
                            className="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {copyingDefaults ? (
                                <span className="spinner-border spinner-border-sm" />
                            ) : (
                                <i className="fa-solid fa-wand-magic-sparkles" />
                            )}
                            <span>Salin Template Standar</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => openCreateModal()}
                            className="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-plus" />
                            <span>Tambah Tarif</span>
                        </button>
                    </div>
                </div>
            </div>

            <div className="card-body p-4 d-flex flex-column gap-3">
                {/* Category Filter Pills (Wrapping) */}
                <div className="d-flex flex-wrap align-items-center gap-2">
                    <button
                        type="button"
                        onClick={() => setActiveCategory('all')}
                        className={`btn btn-sm rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-2 ${
                            activeCategory === 'all'
                                ? 'btn-primary text-white shadow-sm'
                                : 'btn-light bg-body-tertiary border border-secondary-subtle text-body-secondary'
                        }`}
                    >
                        <i className="fa-solid fa-layer-group" />
                        <span>Semua</span>
                        <span className={`badge rounded-pill ${activeCategory === 'all' ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'}`}>
                            {categoryCounts.all}
                        </span>
                    </button>

                    {CATEGORIES.map((cat) => {
                        const isSelected = activeCategory === cat.key;
                        return (
                            <button
                                key={cat.key}
                                type="button"
                                onClick={() => setActiveCategory(cat.key)}
                                className={`btn btn-sm rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isSelected
                                        ? 'btn-primary text-white shadow-sm'
                                        : 'btn-light bg-body-tertiary border border-secondary-subtle text-body-secondary'
                                }`}
                            >
                                <i className={`fa-solid ${cat.icon}`} />
                                <span>{cat.label}</span>
                                <span className={`badge rounded-pill ${isSelected ? 'bg-white text-primary' : 'bg-secondary-subtle text-body'}`}>
                                    {categoryCounts[cat.key] || 0}
                                </span>
                            </button>
                        );
                    })}
                </div>

                {/* Search & Status Filter */}
                <div className="row g-2 align-items-center">
                    <div className="col-12 col-md-7 col-lg-8">
                        <div className="input-group input-group-sm">
                            <span className="input-group-text bg-body-tertiary border-secondary-subtle text-body-secondary">
                                <i className="fa-solid fa-magnifying-glass" />
                            </span>
                            <input
                                type="text"
                                className="form-control border-secondary-subtle"
                                placeholder="Cari kode tarif, nama layanan, ukuran, satuan, atau keterangan..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                            />
                            {search && (
                                <button
                                    type="button"
                                    className="btn btn-outline-secondary"
                                    onClick={() => setSearch('')}
                                    aria-label="Reset pencarian"
                                >
                                    <i className="fa-solid fa-xmark" />
                                </button>
                            )}
                        </div>
                    </div>
                    <div className="col-12 col-md-5 col-lg-4 d-flex gap-2">
                        <select
                            className="form-select form-select-sm border-secondary-subtle"
                            value={statusFilter}
                            onChange={(e) => setStatusFilter(e.target.value)}
                        >
                            <option value="all">Semua Status</option>
                            <option value="active">Hanya Aktif</option>
                            <option value="inactive">Hanya Nonaktif</option>
                        </select>
                        {(activeCategory !== 'all' || search || statusFilter !== 'all') && (
                            <button
                                type="button"
                                className="btn btn-outline-secondary btn-sm rounded-3 flex-shrink-0"
                                onClick={() => {
                                    setActiveCategory('all');
                                    setSearch('');
                                    setStatusFilter('all');
                                }}
                                title="Reset semua filter"
                            >
                                <i className="fa-solid fa-rotate-left" />
                            </button>
                        )}
                    </div>
                </div>

                {/* Rates Table */}
                {filteredRates.length === 0 ? (
                    <div className="rounded-4 border border-dashed border-secondary-subtle bg-body-tertiary p-4 p-md-5 text-center">
                        <div
                            className="rounded-4 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center fs-3 mb-3"
                            style={{ width: 58, height: 58 }}
                        >
                            <i className="fa-solid fa-tags" />
                        </div>
                        <h3 className="h6 fw-bold text-body mb-1">
                            {rates.length === 0
                                ? 'Belum Ada Master Rate Tarif Khusus Customer'
                                : 'Tidak Ada Tarif yang Cocok dengan Filter'}
                        </h3>
                        <p className="small text-body-secondary mb-3 mx-auto" style={{ maxWidth: 520 }}>
                            {rates.length === 0
                                ? `Tambahkan tarif kegiatan untuk ${customer.name || 'customer ini'} secara manual atau salin seluruh template tarif standar depo (LOLO, Storage, Gudang, Storage Gudang, Washing, Repair, Lain-lain) dalam 1 klik.`
                                : 'Coba ubah kata kunci pencarian atau pilih kategori kegiatan lainnya.'}
                        </p>
                        <div className="d-flex flex-wrap justify-content-center gap-2">
                            {rates.length === 0 && (
                                <button
                                    type="button"
                                    disabled={copyingDefaults}
                                    onClick={handleCopyDefaults}
                                    className="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                                >
                                    {copyingDefaults ? (
                                        <span className="spinner-border spinner-border-sm" />
                                    ) : (
                                        <i className="fa-solid fa-wand-magic-sparkles" />
                                    )}
                                    <span>Salin Template Tarif Standar</span>
                                </button>
                            )}
                            <button
                                type="button"
                                onClick={() => openCreateModal()}
                                className="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                            >
                                <i className="fa-solid fa-plus" />
                                <span>Tambah Tarif Baru</span>
                            </button>
                        </div>
                    </div>
                ) : (
                    <div className="table-responsive rounded-3 border border-secondary-subtle">
                        <table className="table table-hover align-middle mb-0 small text-nowrap">
                            <thead className="table-light">
                                <tr>
                                    <th className="ps-3 py-2 text-uppercase text-body-secondary fw-bold" style={{ fontSize: '0.72rem' }}>
                                        Kode &amp; Layanan
                                    </th>
                                    <th className="py-2 text-uppercase text-body-secondary fw-bold" style={{ fontSize: '0.72rem' }}>
                                        Kategori
                                    </th>
                                    <th className="py-2 text-uppercase text-body-secondary fw-bold" style={{ fontSize: '0.72rem' }}>
                                        Ukuran / Tipe
                                    </th>
                                    <th className="py-2 text-uppercase text-body-secondary fw-bold" style={{ fontSize: '0.72rem' }}>
                                        Satuan
                                    </th>
                                    <th className="py-2 text-uppercase text-body-secondary fw-bold text-center" style={{ fontSize: '0.72rem' }}>
                                        Free Days
                                    </th>
                                    <th className="py-2 text-uppercase text-body-secondary fw-bold text-end" style={{ fontSize: '0.72rem' }}>
                                        Tarif ({rates[0]?.currency || 'IDR'})
                                    </th>
                                    <th className="py-2 text-uppercase text-body-secondary fw-bold text-center" style={{ fontSize: '0.72rem' }}>
                                        Status
                                    </th>
                                    <th className="pe-3 py-2 text-uppercase text-body-secondary fw-bold text-end" style={{ fontSize: '0.72rem' }}>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {filteredRates.map((item) => {
                                    const catMeta = CATEGORY_MAP[item.category] || CATEGORY_MAP.other;
                                    return (
                                        <tr key={item.id} className={!item.is_active ? 'opacity-75' : ''}>
                                            <td className="ps-3 py-2">
                                                <div className="d-flex flex-column">
                                                    <div className="d-flex align-items-center gap-2 flex-wrap">
                                                        <span className="badge bg-body-secondary text-body font-monospace fw-semibold">
                                                            {item.tariff_code}
                                                        </span>
                                                        <span className="fw-semibold text-body">{item.service_name}</span>
                                                    </div>
                                                    {item.description && (
                                                        <span className="text-body-secondary mt-1" style={{ fontSize: '0.76rem' }}>
                                                            {item.description}
                                                        </span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="py-2 text-nowrap">
                                                <span className={`badge rounded-pill px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1 ${catMeta.badgeCls}`}>
                                                    <i className={`fa-solid ${catMeta.icon}`} />
                                                    <span>{catMeta.label}</span>
                                                </span>
                                            </td>
                                            <td className="py-2 text-nowrap">
                                                <span className="badge bg-body-tertiary text-body border border-secondary-subtle fw-medium">
                                                    {item.size_type || 'All'}
                                                </span>
                                            </td>
                                            <td className="py-2 text-nowrap text-body-secondary fw-medium">
                                                {item.unit}
                                            </td>
                                            <td className="py-2 text-center text-nowrap">
                                                {Number(item.free_days || 0) > 0 ? (
                                                    <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                        {item.free_days} hari
                                                    </span>
                                                ) : (
                                                    <span className="text-body-secondary">-</span>
                                                )}
                                            </td>
                                            <td className="py-2 text-end text-nowrap fw-bold text-body">
                                                {formatRupiah(item.rate)}
                                            </td>
                                            <td className="py-2 text-center text-nowrap">
                                                <span
                                                    className={`badge rounded-pill px-2 py-1 ${
                                                        item.is_active
                                                            ? 'bg-success-subtle text-success border border-success-subtle'
                                                            : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                                    }`}
                                                >
                                                    {item.is_active ? 'Aktif' : 'Nonaktif'}
                                                </span>
                                            </td>
                                            <td className="pe-3 py-2 text-end text-nowrap">
                                                <div className="btn-group btn-group-sm" role="group">
                                                    <button
                                                        type="button"
                                                        className="btn btn-outline-primary"
                                                        title="Edit Tarif"
                                                        onClick={() => openEditModal(item)}
                                                    >
                                                        <i className="fa-solid fa-pen" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className={`btn ${item.is_active ? 'btn-outline-warning' : 'btn-outline-success'}`}
                                                        title={item.is_active ? 'Nonaktifkan Tarif' : 'Aktifkan Tarif'}
                                                        onClick={() => handleToggleStatus(item)}
                                                    >
                                                        <i className={`fa-solid ${item.is_active ? 'fa-toggle-on' : 'fa-toggle-off'}`} />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className="btn btn-outline-danger"
                                                        title="Hapus Tarif"
                                                        onClick={() => setDeleteTarget(item)}
                                                    >
                                                        <i className="fa-solid fa-trash" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>

            {/* MODAL 1: Tambah / Edit Tarif */}
            <RateModal
                open={formModalOpen}
                onClose={() => !form.processing && setFormModalOpen(false)}
                title={editingRate ? 'Edit Master Rate Tarif' : 'Tambah Master Rate Tarif'}
                subtitle={customer.name || ''}
                icon={editingRate ? 'fa-pen-to-square' : 'fa-plus'}
                iconClass={editingRate ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary'}
                size="modal-lg"
            >
                <form
                    onSubmit={handleSubmit}
                    className="d-flex flex-column flex-grow-1 overflow-hidden"
                    style={{ minHeight: 0 }}
                >
                    <div className="modal-body p-4 overflow-y-auto flex-grow-1" style={{ minHeight: 0 }}>
                        <div className="row g-3">
                            <div className="col-12 col-md-6">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Kategori Kegiatan <span className="text-danger">*</span>
                                </label>
                                <select
                                    required
                                    className={`form-select form-select-sm ${form.errors.category ? 'is-invalid' : ''}`}
                                    value={form.data.category}
                                    onChange={(e) => handleCategoryChange(e.target.value)}
                                >
                                    {CATEGORIES.map((c) => (
                                        <option key={c.key} value={c.key}>
                                            {c.fullLabel}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.category && <div className="invalid-feedback">{form.errors.category}</div>}
                            </div>

                            <div className="col-12 col-md-6">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Kode Tarif <span className="text-body-secondary fw-normal">(Opsional, otomatis jika kosong)</span>
                                </label>
                                <input
                                    type="text"
                                    placeholder="Contoh: LOLO-20F, STRG-40F, GDG-TON"
                                    className={`form-control form-control-sm font-monospace text-uppercase ${form.errors.tariff_code ? 'is-invalid' : ''}`}
                                    value={form.data.tariff_code}
                                    onChange={(e) => form.setData('tariff_code', e.target.value)}
                                />
                                {form.errors.tariff_code && <div className="invalid-feedback">{form.errors.tariff_code}</div>}
                            </div>

                            <div className="col-12">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Nama Layanan / Tarif <span className="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    required
                                    placeholder="Contoh: Lift-On / Lift-Off Kontainer 20ft Full"
                                    className={`form-control form-control-sm ${form.errors.service_name ? 'is-invalid' : ''}`}
                                    value={form.data.service_name}
                                    onChange={(e) => form.setData('service_name', e.target.value)}
                                />
                                {form.errors.service_name && <div className="invalid-feedback">{form.errors.service_name}</div>}
                            </div>

                            <div className="col-12 col-md-4">
                                <label className="form-label small fw-bold text-body-secondary">Ukuran / Tipe</label>
                                <input
                                    type="text"
                                    list="customer-rate-size-list"
                                    placeholder="20ft / 40ft / m² / Ton / All"
                                    className={`form-control form-control-sm ${form.errors.size_type ? 'is-invalid' : ''}`}
                                    value={form.data.size_type}
                                    onChange={(e) => form.setData('size_type', e.target.value)}
                                />
                                <datalist id="customer-rate-size-list">
                                    {sizeOptions.map((opt) => (
                                        <option key={opt} value={opt} />
                                    ))}
                                </datalist>
                                {form.errors.size_type && <div className="invalid-feedback">{form.errors.size_type}</div>}
                            </div>

                            <div className="col-12 col-md-4">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Satuan <span className="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    required
                                    list="customer-rate-unit-list"
                                    placeholder="Box/Lift, Box/Hari, m²/Bulan..."
                                    className={`form-control form-control-sm ${form.errors.unit ? 'is-invalid' : ''}`}
                                    value={form.data.unit}
                                    onChange={(e) => form.setData('unit', e.target.value)}
                                />
                                <datalist id="customer-rate-unit-list">
                                    {UNIT_PRESETS.map((u) => (
                                        <option key={u} value={u} />
                                    ))}
                                </datalist>
                                {form.errors.unit && <div className="invalid-feedback">{form.errors.unit}</div>}
                            </div>

                            <div className="col-12 col-md-4">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Free Days (Hari Bebas)
                                </label>
                                <div className="input-group input-group-sm">
                                    <input
                                        type="number"
                                        min="0"
                                        max="3650"
                                        className={`form-control ${form.errors.free_days ? 'is-invalid' : ''}`}
                                        value={form.data.free_days}
                                        onChange={(e) => form.setData('free_days', e.target.value)}
                                    />
                                    <span className="input-group-text">Hari</span>
                                </div>
                                {form.errors.free_days && <div className="invalid-feedback d-block">{form.errors.free_days}</div>}
                            </div>

                            <div className="col-12 col-md-8">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Nominal Tarif <span className="text-danger">*</span>
                                </label>
                                <div className="input-group input-group-sm">
                                    <span className="input-group-text fw-bold">Rp</span>
                                    <input
                                        type="number"
                                        required
                                        min="0"
                                        step="100"
                                        placeholder="0"
                                        className={`form-control fw-bold ${form.errors.rate ? 'is-invalid' : ''}`}
                                        value={form.data.rate}
                                        onChange={(e) => form.setData('rate', e.target.value)}
                                    />
                                    <span className="input-group-text text-body-secondary">
                                        {form.data.rate !== '' ? formatRupiah(form.data.rate) : 'Rp 0'}
                                    </span>
                                </div>
                                {form.errors.rate && <div className="invalid-feedback d-block">{form.errors.rate}</div>}
                            </div>

                            <div className="col-12 col-md-4 d-flex align-items-end">
                                <div className="form-check form-switch mb-1">
                                    <input
                                        className="form-check-input"
                                        type="checkbox"
                                        id="customerRateIsActive"
                                        checked={Boolean(form.data.is_active)}
                                        onChange={(e) => form.setData('is_active', e.target.checked)}
                                    />
                                    <label className="form-check-label small fw-semibold" htmlFor="customerRateIsActive">
                                        Status Tarif Aktif
                                    </label>
                                </div>
                            </div>

                            <div className="col-12">
                                <label className="form-label small fw-bold text-body-secondary">
                                    Keterangan / Syarat Berlaku
                                </label>
                                <textarea
                                    rows="2"
                                    placeholder="Catatan tambahan, ketentuan tier, atau ruang lingkup pekerjaan..."
                                    className={`form-control form-control-sm ${form.errors.description ? 'is-invalid' : ''}`}
                                    value={form.data.description}
                                    onChange={(e) => form.setData('description', e.target.value)}
                                />
                                {form.errors.description && <div className="invalid-feedback">{form.errors.description}</div>}
                            </div>
                        </div>
                    </div>

                    <div className="modal-footer bg-body-tertiary border-top px-4 py-3 flex-shrink-0">
                        <button
                            type="button"
                            disabled={form.processing}
                            className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                            onClick={() => setFormModalOpen(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="btn btn-primary btn-sm rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {form.processing && <span className="spinner-border spinner-border-sm" />}
                            <span>{editingRate ? 'Simpan Perubahan' : 'Simpan Tarif'}</span>
                        </button>
                    </div>
                </form>
            </RateModal>

            {/* MODAL 2: Konfirmasi Hapus Tarif */}
            <RateModal
                open={Boolean(deleteTarget)}
                onClose={() => !deleting && setDeleteTarget(null)}
                title="Hapus Master Rate Tarif?"
                icon="fa-trash"
                iconClass="bg-danger-subtle text-danger"
                size="modal-sm"
            >
                <div className="modal-body p-4 text-center">
                    <div
                        className="rounded-4 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center fs-3 mb-3"
                        style={{ width: 54, height: 54 }}
                    >
                        <i className="fa-solid fa-trash" />
                    </div>
                    <p className="small text-body-secondary mb-0">
                        Hapus tarif <strong className="text-body">{deleteTarget?.service_name}</strong> ({deleteTarget?.tariff_code}) untuk{' '}
                        <strong className="text-body">{customer.name}</strong>?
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
                        onClick={handleDelete}
                    >
                        {deleting && <span className="spinner-border spinner-border-sm" />}
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </RateModal>

            {/* MODAL 3: Referensi Tarif Standar Depo */}
            <RateModal
                open={refModalOpen}
                onClose={() => setRefModalOpen(false)}
                title="Referensi Tarif Standar Depo (Global)"
                subtitle="Klik 'Pakai & Sesuaikan' untuk menyalin tarif ke customer ini dengan harga khusus"
                icon="fa-book-open"
                iconClass="bg-info-subtle text-info-emphasis"
                size="modal-xl"
            >
                <div className="modal-body p-4 d-flex flex-column gap-3 overflow-y-auto flex-grow-1" style={{ minHeight: 0 }}>
                    <div className="d-flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => setRefCategory('all')}
                            className={`btn btn-sm rounded-pill px-3 ${refCategory === 'all' ? 'btn-primary' : 'btn-outline-secondary'}`}
                        >
                            Semua ({globalTariffs.length})
                        </button>
                        {CATEGORIES.map((c) => {
                            const cnt = globalTariffs.filter((g) => g.category === c.key).length;
                            if (cnt === 0) return null;
                            return (
                                <button
                                    key={c.key}
                                    type="button"
                                    onClick={() => setRefCategory(c.key)}
                                    className={`btn btn-sm rounded-pill px-3 ${refCategory === c.key ? 'btn-primary' : 'btn-outline-secondary'}`}
                                >
                                    {c.label} ({cnt})
                                </button>
                            );
                        })}
                    </div>

                    <div className="table-responsive rounded-3 border border-secondary-subtle">
                        <table className="table table-hover align-middle mb-0 small text-nowrap">
                            <thead className="table-light">
                                <tr>
                                    <th className="ps-3">Kode</th>
                                    <th>Layanan</th>
                                    <th>Kategori</th>
                                    <th>Ukuran</th>
                                    <th>Satuan</th>
                                    <th className="text-end">Tarif Standar</th>
                                    <th className="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {filteredGlobalTariffs.map((gt) => {
                                    const catMeta = CATEGORY_MAP[gt.category] || CATEGORY_MAP.other;
                                    return (
                                        <tr key={gt.id}>
                                            <td className="ps-3 font-monospace fw-semibold">{gt.tariff_code}</td>
                                            <td>
                                                <div className="fw-semibold text-body">{gt.service_name}</div>
                                                {gt.description && (
                                                    <div className="text-body-secondary" style={{ fontSize: '0.75rem' }}>
                                                        {gt.description}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="text-nowrap">
                                                <span className={`badge rounded-pill ${catMeta.badgeCls}`}>{catMeta.label}</span>
                                            </td>
                                            <td>{gt.size_type || 'All'}</td>
                                            <td>{gt.unit}</td>
                                            <td className="text-end fw-bold text-nowrap">{formatRupiah(gt.rate)}</td>
                                            <td className="pe-3 text-end text-nowrap">
                                                <button
                                                    type="button"
                                                    onClick={() => openCreateFromGlobal(gt)}
                                                    className="btn btn-outline-primary btn-sm rounded-3 fw-semibold"
                                                >
                                                    <i className="fa-solid fa-copy me-1" />
                                                    Pakai &amp; Sesuaikan
                                                </button>
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div className="modal-footer bg-body-tertiary px-4 py-3">
                    <button
                        type="button"
                        className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                        onClick={() => setRefModalOpen(false)}
                    >
                        Tutup
                    </button>
                </div>
            </RateModal>
        </section>
    );
}
