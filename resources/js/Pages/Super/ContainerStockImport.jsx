import React, { useRef, useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const EXCEL_HEADERS = [
    'Container Number',
    'Customer',
    'MLO',
    'Hari IN',
    'Jam IN',
    'Size',
    'Status',
    'Tonase',
    'Vessel',
    'Duration Stay (Days)',
];

const MOVEMENT_OPTIONS = [
    {
        value: 'receiving',
        title: 'Receiving (IN)',
        desc: 'Kontainer masuk stok depo (cy = active) & sinkron movement Receiving.',
        icon: 'fa-truck-ramp-box',
        badge: 'surface-soft-emerald text-success border border-success-subtle',
    },
    {
        value: 'delivery',
        title: 'Delivery (OUT)',
        desc: 'Kontainer keluar stok depo (cy = inactive) & sinkron movement Delivery.',
        icon: 'fa-truck-arrow-right',
        badge: 'surface-soft-indigo text-indigo border border-primary-subtle',
    },
    {
        value: 'relokasi',
        title: 'Relokasi (OUT)',
        desc: 'Kontainer relokasi keluar (cy = inactive) & sinkron movement Relokasi.',
        icon: 'fa-right-left',
        badge: 'surface-soft-amber text-warning border border-warning-subtle',
    },
];

function formatFileSize(bytes) {
    if (!bytes) return '0 B';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export default function ContainerStockImport({
    title = 'Import Update Stok Kontainer | Super Admin',
    customers = [],
    mlos = [],
    sizes = [],
    hasPendingCheck = false,
    pendingToken = '',
    submitUrl = '/super/container/stock/import/stage',
    checkUrl = '/super/container/stock/import/check',
    templateUrl = '/super/container/stock/import/template',
    backUrl = '/super/container/stock',
}) {
    const fileInputRef = useRef(null);
    const [isDragging, setIsDragging] = useState(false);
    const [refTab, setRefTab] = useState('customer');

    const form = useForm({
        file: null,
        movement_type: 'receiving',
    });

    const handleFilePicked = (file) => {
        if (!file) return;
        form.clearErrors('file');
        form.setData('file', file);
    };

    const handleDrop = (e) => {
        e.preventDefault();
        setIsDragging(false);
        const dropped = e.dataTransfer?.files?.[0];
        if (dropped) handleFilePicked(dropped);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (!form.data.file) return;
        form.post(submitUrl, {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-indigo text-indigo border border-primary-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: 44, height: 44 }}
                        >
                            <i className="fa-solid fa-warehouse fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Stok Kontainer • Tahap 1 dari 2
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Import Update Stok Kontainer</h1>
                            <p className="fs-xs text-body-secondary mb-0 mt-1">
                                Unggah file Excel / CSV 10 kolom untuk diperiksa pada halaman Check &amp; Movement sebelum update stok disimpan.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => window.location.assign(templateUrl)}
                            className="btn btn-sm btn-outline-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-download" aria-hidden="true"></i>
                            <span>Unduh Template Excel</span>
                        </button>
                        {hasPendingCheck && (
                            <button
                                type="button"
                                onClick={() => router.visit(pendingToken ? `${checkUrl}?token=${encodeURIComponent(pendingToken)}` : checkUrl)}
                                className="btn btn-sm surface-soft-amber text-warning border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                            >
                                <i className="fa-solid fa-list-check" aria-hidden="true"></i>
                                <span>Buka Halaman Check</span>
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={() => router.visit(backUrl)}
                            className="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                {/* Main Content */}
                <div className="row g-4">
                    <div className="col-12 col-xl-8">
                        <form onSubmit={handleSubmit} className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="px-3 px-md-4 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                                <div className="d-flex align-items-center gap-2">
                                    <i className="fa-solid fa-file-excel text-success" aria-hidden="true"></i>
                                    <h2 className="h6 fw-bold text-body mb-0">Form Unggah Update Stok Kontainer</h2>
                                </div>
                                <span className="badge surface-soft-indigo text-indigo rounded-pill">
                                    .xlsx / .xls / .csv
                                </span>
                            </div>

                            <div className="p-3 p-md-4 bs-stack-4">
                                {/* Alur 2 Tahap */}
                                <div className="d-flex align-items-start gap-3 p-3 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs">
                                    <i className="fa-solid fa-shield-halved text-indigo fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
                                    <div>
                                        <div className="fw-bold text-indigo">Alur Pengecekan 2 Tahap + Verifikasi Movement</div>
                                        <p className="text-body-secondary mb-0 mt-1">
                                            File Excel <strong>tidak langsung</strong> mengubah database. Sistem akan membuka halaman <strong>Cek Data &amp; Movement</strong> untuk memeriksa kecocokan kontainer, customer, MLO, size, serta status movement di tabel <code>container_lolo</code> sebelum Anda menekan tombol submit update.
                                        </p>
                                    </div>
                                </div>

                                {/* Step 1: Pilih Movement */}
                                <div>
                                    <label className="form-label fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                        1. Pilih Movement Update Stok <span className="text-danger">*</span>
                                    </label>
                                    <div className="row g-2">
                                        {MOVEMENT_OPTIONS.map((opt) => {
                                            const active = form.data.movement_type === opt.value;
                                            return (
                                                <div key={opt.value} className="col-12 col-md-4">
                                                    <button
                                                        type="button"
                                                        onClick={() => form.setData('movement_type', opt.value)}
                                                        className={`w-100 h-100 text-start p-3 rounded-3 border cursor-pointer ${
                                                            active
                                                                ? 'border-primary surface-soft-indigo shadow-sm'
                                                                : 'border-secondary-subtle bg-body-tertiary'
                                                        }`}
                                                    >
                                                        <div className="d-flex align-items-center gap-2 mb-1">
                                                            <span className={`rounded-2 d-inline-flex align-items-center justify-content-center ${opt.badge}`} style={{ width: 28, height: 28 }}>
                                                                <i className={`fa-solid ${opt.icon} fs-2xs`} aria-hidden="true"></i>
                                                            </span>
                                                            <span className="fs-xs fw-bold text-body">{opt.title}</span>
                                                        </div>
                                                        <p className="fs-2xs text-body-secondary mb-0">{opt.desc}</p>
                                                    </button>
                                                </div>
                                            );
                                        })}
                                    </div>
                                    {form.errors.movement_type && (
                                        <div className="text-danger fs-xs mt-1">{form.errors.movement_type}</div>
                                    )}
                                </div>

                                {/* Step 2: Format 10 Kolom Excel */}
                                <div className="rounded-3 border border-secondary-subtle bg-body-tertiary p-3">
                                    <div className="fs-xs fw-bold text-body mb-2">
                                        <i className="fa-solid fa-table-columns text-indigo me-2" aria-hidden="true"></i>
                                        Format 10 Kolom Excel Update Stok Kontainer:
                                    </div>
                                    <div className="table-responsive">
                                        <table className="table table-bordered table-sm mb-2 fs-2xs bg-body text-nowrap">
                                            <thead>
                                                <tr style={{ backgroundColor: '#111827', color: '#FFFFFF' }}>
                                                    {EXCEL_HEADERS.map((h) => (
                                                        <th key={h} className="fw-semibold text-center px-2 py-2" style={{ color: '#FFFFFF', backgroundColor: '#111827' }}>
                                                            {h}
                                                        </th>
                                                    ))}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr className="text-body-secondary text-center">
                                                    <td className="font-monospace">CRSU1567633</td>
                                                    <td>{customers[0]?.short_name || customers[0]?.name || 'CSS'}</td>
                                                    <td>{mlos[0]?.mlo_name || 'Heung A'}</td>
                                                    <td>2026-12-28</td>
                                                    <td>08:30</td>
                                                    <td>{sizes[0]?.code || '20_GP'}</td>
                                                    <td>Empty</td>
                                                    <td>2.20</td>
                                                    <td>KM MERATUS</td>
                                                    <td>3</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p className="text-body-secondary mb-0" style={{ fontSize: '0.75rem' }}>
                                        Kolom <strong>Container Number</strong> wajib cocok dengan master <code>container</code>. Kolom <strong>Customer</strong>, <strong>MLO</strong>, <strong>Size</strong> dicocokkan otomatis (case-insensitive); jika kosong/tidak cocok, nilai lama di database dipertahankan.
                                    </p>
                                </div>

                                {/* Step 3: File Dropzone */}
                                <div>
                                    <label className="form-label fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                        2. Pilih File Excel / CSV <span className="text-danger">*</span>
                                    </label>
                                    <div
                                        role="button"
                                        tabIndex={0}
                                        onClick={() => fileInputRef.current?.click()}
                                        onKeyDown={(e) => {
                                            if (e.key === 'Enter' || e.key === ' ') {
                                                e.preventDefault();
                                                fileInputRef.current?.click();
                                            }
                                        }}
                                        onDragOver={(e) => {
                                            e.preventDefault();
                                            setIsDragging(true);
                                        }}
                                        onDragLeave={() => setIsDragging(false)}
                                        onDrop={handleDrop}
                                        className={`border border-2 border-dashed rounded-4 p-4 text-center cursor-pointer ${
                                            isDragging
                                                ? 'border-primary bg-primary-subtle bg-opacity-25'
                                                : form.errors.file
                                                  ? 'border-danger bg-danger-subtle bg-opacity-10'
                                                  : 'border-secondary-subtle bg-body-tertiary'
                                        }`}
                                    >
                                        <input
                                            ref={fileInputRef}
                                            type="file"
                                            accept=".xlsx,.xls,.csv"
                                            className="d-none"
                                            onChange={(e) => handleFilePicked(e.target.files?.[0])}
                                        />
                                        {form.data.file ? (
                                            <div className="d-flex flex-column align-items-center gap-2">
                                                <i className="fa-solid fa-file-excel fs-2 text-success" aria-hidden="true"></i>
                                                <div className="fw-bold text-body fs-xs">{form.data.file.name}</div>
                                                <div className="text-body-secondary fs-2xs">
                                                    {formatFileSize(form.data.file.size)} • Klik untuk ganti file
                                                </div>
                                            </div>
                                        ) : (
                                            <div className="d-flex flex-column align-items-center gap-2 py-2">
                                                <i className="fa-solid fa-cloud-arrow-up fs-2 text-indigo" aria-hidden="true"></i>
                                                <div className="fw-semibold text-body fs-xs">
                                                    Klik atau seret file Excel / CSV ke sini
                                                </div>
                                                <div className="text-body-secondary fs-2xs">
                                                    Format didukung: .xlsx, .xls, .csv (Maksimal 10 MB)
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                    {form.errors.file && (
                                        <div className="text-danger fs-xs mt-2">{form.errors.file}</div>
                                    )}
                                </div>

                                <div className="d-flex flex-wrap align-items-center justify-content-end gap-2 pt-2 border-top border-secondary-subtle">
                                    <button
                                        type="button"
                                        onClick={() => router.visit(backUrl)}
                                        className="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={!form.data.file || form.processing}
                                        className="btn btn-sm btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                                    >
                                        {form.processing ? (
                                            <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        ) : (
                                            <i className="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i>
                                        )}
                                        <span>{form.processing ? 'Memeriksa File...' : 'Upload & Cek Data'}</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {/* Panel Kanan: Referensi Master */}
                    <div className="col-12 col-xl-4">
                        <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                            <div className="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle">
                                <div className="d-flex align-items-center gap-2 mb-2">
                                    <i className="fa-solid fa-database text-indigo" aria-hidden="true"></i>
                                    <h2 className="h6 fw-bold text-body mb-0">Referensi Master Database</h2>
                                </div>
                                <div className="d-flex gap-1">
                                    {[
                                        { key: 'customer', label: `Customer (${customers.length})` },
                                        { key: 'mlo', label: `MLO (${mlos.length})` },
                                        { key: 'size', label: `Size (${sizes.length})` },
                                    ].map((t) => (
                                        <button
                                            key={t.key}
                                            type="button"
                                            onClick={() => setRefTab(t.key)}
                                            className={`btn btn-sm rounded-3 px-2 py-1 fs-2xs fw-semibold ${
                                                refTab === t.key
                                                    ? 'btn-primary'
                                                    : 'bg-body border border-secondary-subtle text-body-secondary'
                                            }`}
                                        >
                                            {t.label}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            <div className="p-2">
                                <div className="table-responsive" style={{ maxHeight: 390 }}>
                                    {refTab === 'customer' && (
                                        <table className="table table-sm table-hover align-middle mb-0 fs-xs text-nowrap">
                                            <thead className="bg-body-tertiary sticky-top">
                                                <tr>
                                                    <th>Short Name</th>
                                                    <th>Nama Customer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {customers.length === 0 ? (
                                                    <tr>
                                                        <td colSpan={2} className="text-center text-body-secondary py-3">
                                                            Tidak ada data customer.
                                                        </td>
                                                    </tr>
                                                ) : (
                                                    customers.map((c) => (
                                                        <tr key={c.customer_id}>
                                                            <td className="fw-semibold text-body">{c.short_name || '-'}</td>
                                                            <td className="text-body-secondary">{c.name || '-'}</td>
                                                        </tr>
                                                    ))
                                                )}
                                            </tbody>
                                        </table>
                                    )}

                                    {refTab === 'mlo' && (
                                        <table className="table table-sm table-hover align-middle mb-0 fs-xs text-nowrap">
                                            <thead className="bg-body-tertiary sticky-top">
                                                <tr>
                                                    <th>Nama MLO</th>
                                                    <th>Nama Kedua</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {mlos.length === 0 ? (
                                                    <tr>
                                                        <td colSpan={2} className="text-center text-body-secondary py-3">
                                                            Tidak ada data MLO.
                                                        </td>
                                                    </tr>
                                                ) : (
                                                    mlos.map((m) => (
                                                        <tr key={m.mlo_id}>
                                                            <td className="fw-semibold text-body">{m.mlo_name || '-'}</td>
                                                            <td className="text-body-secondary">{m.mlo_second_name || '-'}</td>
                                                        </tr>
                                                    ))
                                                )}
                                            </tbody>
                                        </table>
                                    )}

                                    {refTab === 'size' && (
                                        <table className="table table-sm table-hover align-middle mb-0 fs-xs text-nowrap">
                                            <thead className="bg-body-tertiary sticky-top">
                                                <tr>
                                                    <th>Kode</th>
                                                    <th>Nama Size</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {sizes.length === 0 ? (
                                                    <tr>
                                                        <td colSpan={2} className="text-center text-body-secondary py-3">
                                                            Tidak ada data size.
                                                        </td>
                                                    </tr>
                                                ) : (
                                                    sizes.map((s) => (
                                                        <tr key={s.container_size_id}>
                                                            <td className="fw-semibold font-monospace text-body">{s.code || '-'}</td>
                                                            <td className="text-body-secondary">{s.name || '-'}</td>
                                                        </tr>
                                                    ))
                                                )}
                                            </tbody>
                                        </table>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
