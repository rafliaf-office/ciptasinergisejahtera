import React, { useRef, useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function formatFileSize(bytes) {
    if (!bytes) return '0 B';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export default function ContainerImportMaster({
    title = 'Import Master Container',
    customers = [],
    submitUrl = '/super/container/import',
    templateUrl = '/super/container/template',
    backUrl = '/super/container',
    dashboardUrl = '/super/dashboard',
}) {
    const fileInputRef = useRef(null);
    const [isDragging, setIsDragging] = useState(false);

    const form = useForm({
        customer_id: '',
        duplicate_handling: 'real_data',
        file: null,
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
        if (dropped) {
            handleFilePicked(dropped);
        }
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
            <div className="d-flex flex-column gap-4 pb-4">
                {/* Breadcrumb & Header */}
                <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <nav aria-label="breadcrumb" className="mb-1">
                            <ol className="breadcrumb mb-0 small fw-semibold">
                                <li className="breadcrumb-item">
                                    <Link href={dashboardUrl} className="text-decoration-none">
                                        Dashboard
                                    </Link>
                                </li>
                                <li className="breadcrumb-item">
                                    <Link href={backUrl} className="text-decoration-none">
                                        Master Container
                                    </Link>
                                </li>
                                <li className="breadcrumb-item active text-warning" aria-current="page">
                                    Import Data Container
                                </li>
                            </ol>
                        </nav>
                        <div className="d-flex align-items-center gap-3 mt-1">
                            <div
                                className="rounded-3 bg-warning-subtle text-warning border border-warning-subtle d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style={{ width: 44, height: 44 }}
                            >
                                <i className="fa-solid fa-box-archive fs-5" />
                            </div>
                            <div>
                                <h1 className="h4 fw-bold text-body mb-0">Import Master Container</h1>
                                <p className="text-body-secondary small mb-0">
                                    Unggah master data fisik kontainer &amp; posisi yard dari file Excel / CSV ke database.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2">
                        <a
                            href={templateUrl}
                            className="btn btn-outline-warning btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-download" />
                            <span>Unduh Template Master</span>
                        </a>
                        <Link
                            href={backUrl}
                            className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-arrow-left" />
                            <span>Kembali</span>
                        </Link>
                    </div>
                </div>

                {/* Main Content */}
                <div className="row g-4">
                    <div className="col-12 col-lg-8">
                        <div className="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div className="card-header bg-body-tertiary border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                                <div className="d-flex align-items-center gap-2">
                                    <i className="fa-solid fa-file-import text-warning" />
                                    <h2 className="h6 fw-bold text-body mb-0">Form Unggah File Master Container</h2>
                                </div>
                                <span className="badge bg-warning-subtle text-warning-emphasis rounded-pill">
                                    .xlsx / .xls / .csv
                                </span>
                            </div>

                            <form onSubmit={handleSubmit} className="card-body p-4 d-flex flex-column gap-4">
                                {/* Format 6 Kolom Excel Preview */}
                                <div className="rounded-3 border border-secondary-subtle bg-body-tertiary p-3">
                                    <div className="small fw-bold text-body mb-2">
                                        <i className="fa-solid fa-table-columns text-warning me-2" />
                                        Format 6 Kolom Excel Master Container:
                                    </div>
                                    <div className="table-responsive">
                                        <table className="table table-bordered table-sm mb-2 small bg-body">
                                            <thead>
                                                <tr style={{ backgroundColor: '#4F46E5', color: '#FFFFFF' }}>
                                                    <th className="fw-semibold text-nowrap text-center">No Kontainer</th>
                                                    <th className="fw-semibold text-nowrap text-center">Kode Tipe kontainer</th>
                                                    <th className="fw-semibold text-nowrap text-center">Ownership</th>
                                                    <th className="fw-semibold text-nowrap text-center">Grade</th>
                                                    <th className="fw-semibold text-nowrap text-center">Kategori</th>
                                                    <th className="fw-semibold text-nowrap text-center">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr className="text-body-secondary">
                                                    <td className="font-monospace">ICCU1234567</td>
                                                    <td>20_GP</td>
                                                    <td>ICONLINE</td>
                                                    <td>Grade A Biasa</td>
                                                    <td>ICON</td>
                                                    <td>Master kontainer baru</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p className="text-body-secondary mb-0" style={{ fontSize: '0.78rem' }}>
                                        Otomatis menyelaraskan <strong>Kode Tipe</strong>, <strong>Ownership</strong>, <strong>Grade</strong>, <strong>Kategori</strong>, dan <strong>Keterangan</strong> ke tabel <code>container</code>, <code>container_detail</code>, dan <code>container_logs</code>.
                                    </p>
                                </div>

                                {/* Customer Selection Dropdown */}
                                <div>
                                    <label className="form-label small fw-bold text-uppercase text-body-secondary mb-2">
                                        Pilih Customer Tujuan (<code>customer_id</code>)
                                    </label>
                                    <select
                                        className="form-select"
                                        value={form.data.customer_id}
                                        onChange={(e) => form.setData('customer_id', e.target.value)}
                                    >
                                        <option value="">-- Otomatis dari Ownership Excel --</option>
                                        {customers.map((c) => (
                                            <option key={c.id} value={String(c.id)}>
                                                [{c.id}] {c.name} {c.short_name ? `(${c.short_name})` : ''} {c.code ? `• ${c.code}` : ''}
                                            </option>
                                        ))}
                                    </select>
                                    <div className="form-text small">
                                        Pilih customer spesifik agar <code>customer_id</code> saat insert/update tidak terisi otomatis secara acak. Bisa juga diubah kembali di halaman Check Preview.
                                    </div>
                                </div>

                                {/* Duplicate Handling Mode */}
                                <div>
                                    <label className="form-label small fw-bold text-uppercase text-body-secondary mb-2">
                                        Filter Data Duplikat / Mode Import <span className="text-danger">*</span>
                                    </label>
                                    <div className="row g-3">
                                        <div className="col-12 col-sm-6">
                                            <div
                                                role="button"
                                                onClick={() => form.setData('duplicate_handling', 'real_data')}
                                                className={`p-3 rounded-3 border border-2 h-100 transition ${
                                                    form.data.duplicate_handling === 'real_data'
                                                        ? 'border-warning bg-warning-subtle bg-opacity-25 shadow-sm'
                                                        : 'border-secondary-subtle bg-body-tertiary'
                                                }`}
                                            >
                                                <div className="d-flex align-items-center justify-content-between mb-1">
                                                    <div className="d-flex align-items-center gap-2 fw-bold text-body small">
                                                        <i className="fa-solid fa-file-lines text-warning" />
                                                        <span>Sesuai Data Real Excel</span>
                                                    </div>
                                                    <input
                                                        type="radio"
                                                        name="duplicate_handling"
                                                        value="real_data"
                                                        checked={form.data.duplicate_handling === 'real_data'}
                                                        onChange={() => form.setData('duplicate_handling', 'real_data')}
                                                        className="form-check-input m-0"
                                                    />
                                                </div>
                                                <p className="text-body-secondary mb-0" style={{ fontSize: '0.78rem' }}>
                                                    Impor seluruh baris apa adanya (izinkan update berulang / multi-record riil).
                                                </p>
                                            </div>
                                        </div>

                                        <div className="col-12 col-sm-6">
                                            <div
                                                role="button"
                                                onClick={() => form.setData('duplicate_handling', 'filter_double')}
                                                className={`p-3 rounded-3 border border-2 h-100 transition ${
                                                    form.data.duplicate_handling === 'filter_double'
                                                        ? 'border-primary bg-primary-subtle bg-opacity-25 shadow-sm'
                                                        : 'border-secondary-subtle bg-body-tertiary'
                                                }`}
                                            >
                                                <div className="d-flex align-items-center justify-content-between mb-1">
                                                    <div className="d-flex align-items-center gap-2 fw-bold text-body small">
                                                        <i className="fa-solid fa-filter text-primary" />
                                                        <span>Filter Data Double</span>
                                                    </div>
                                                    <input
                                                        type="radio"
                                                        name="duplicate_handling"
                                                        value="filter_double"
                                                        checked={form.data.duplicate_handling === 'filter_double'}
                                                        onChange={() => form.setData('duplicate_handling', 'filter_double')}
                                                        className="form-check-input m-0"
                                                    />
                                                </div>
                                                <p className="text-body-secondary mb-0" style={{ fontSize: '0.78rem' }}>
                                                    Saring &amp; lewati kontainer duplikat (hanya simpan data unik tanpa nomor ganda).
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {/* File Dropzone */}
                                <div>
                                    <label className="form-label small fw-bold text-uppercase text-body-secondary mb-2">
                                        Pilih File Excel / CSV Master <span className="text-danger">*</span>
                                    </label>
                                    <div
                                        role="button"
                                        onClick={() => fileInputRef.current?.click()}
                                        onDragOver={(e) => {
                                            e.preventDefault();
                                            setIsDragging(true);
                                        }}
                                        onDragLeave={() => setIsDragging(false)}
                                        onDrop={handleDrop}
                                        className={`border border-2 border-dashed rounded-4 p-4 text-center ${
                                            isDragging
                                                ? 'border-warning bg-warning-subtle bg-opacity-25'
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
                                        <div
                                            className="rounded-3 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                                            style={{ width: 52, height: 52 }}
                                        >
                                            <i className="fa-solid fa-cloud-arrow-up fs-4" />
                                        </div>

                                        {form.data.file ? (
                                            <div>
                                                <div className="fw-bold text-body small">{form.data.file.name}</div>
                                                <div className="text-body-secondary small mt-1">
                                                    {formatFileSize(form.data.file.size)}
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={(e) => {
                                                        e.stopPropagation();
                                                        form.setData('file', null);
                                                        if (fileInputRef.current) fileInputRef.current.value = '';
                                                    }}
                                                    className="btn btn-outline-danger btn-sm rounded-3 mt-2"
                                                >
                                                    <i className="fa-solid fa-xmark me-1" />
                                                    Ganti File
                                                </button>
                                            </div>
                                        ) : (
                                            <div>
                                                <div className="fw-semibold text-body small">
                                                    Klik untuk memilih file Excel atau tarik file ke sini
                                                </div>
                                                <div className="text-body-secondary small mt-1">
                                                    Mendukung format: .xlsx, .xls, .csv (Maks. 10 MB)
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                    {form.errors.file && (
                                        <div className="text-danger small mt-1 fw-semibold">{form.errors.file}</div>
                                    )}
                                </div>

                                {form.progress && (
                                    <div className="progress" style={{ height: 8 }}>
                                        <div
                                            className="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                            style={{ width: `${form.progress.percentage}%` }}
                                        />
                                    </div>
                                )}

                                {/* Footer Actions */}
                                <div className="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <Link
                                        href={backUrl}
                                        className="btn btn-light border btn-sm rounded-3 px-3 py-2 fw-semibold"
                                    >
                                        Batal
                                    </Link>
                                    <button
                                        type="submit"
                                        disabled={form.processing || !form.data.file}
                                        className="btn btn-warning text-dark btn-sm rounded-3 px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2"
                                    >
                                        {form.processing ? (
                                            <span className="spinner-border spinner-border-sm" />
                                        ) : (
                                            <i className="fa-solid fa-magnifying-glass-chart" />
                                        )}
                                        <span>{form.processing ? 'Memproses Preview...' : 'Upload & Cek Preview'}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {/* Side Info Card */}
                    <div className="col-12 col-lg-4">
                        <div className="card border-0 shadow-sm rounded-4">
                            <div className="card-header bg-body-tertiary border-bottom px-4 py-3">
                                <h3 className="h6 fw-bold text-body mb-0 d-flex align-items-center gap-2">
                                    <i className="fa-solid fa-circle-check text-warning" />
                                    <span>Ketentuan Import Master</span>
                                </h3>
                            </div>
                            <div className="card-body p-4">
                                <ul className="d-flex flex-column gap-2 small text-body-secondary ps-3 mb-0">
                                    <li>
                                        <strong className="text-body">Mode Duplikat:</strong> Pilih apakah seluruh baris diimpor sesuai data real di Excel atau disaring dengan Filter Data Double.
                                    </li>
                                    <li>
                                        <strong className="text-body">Grade Kontainer:</strong> Otomatis menyesuaikan data master container (<code>container_detail</code>) jika dikosongkan.
                                    </li>
                                    <li>
                                        <strong className="text-body">Kolom Fleksibel:</strong> No Seal, RO, DO, Vessel, Nopol, Blok, Row, dan Tier bisa kosong jika belum ada.
                                    </li>
                                    <li>
                                        <strong className="text-body">Staff:</strong> Default terisi nama CSS jika kolom staff di Excel dikosongkan.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
