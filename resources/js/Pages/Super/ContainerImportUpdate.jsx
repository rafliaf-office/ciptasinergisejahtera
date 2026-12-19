import React, { useRef, useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function formatFileSize(bytes) {
    if (!bytes) return '0 B';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export default function ContainerImportUpdate({
    title = 'Import Update Master Container',
    customers = [],
    submitUrl = '/super/container/import-update',
    templateUrl = '/super/container/template-update',
    backUrl = '/super/container',
    dashboardUrl = '/super/dashboard',
}) {
    const fileInputRef = useRef(null);
    const [isDragging, setIsDragging] = useState(false);

    const form = useForm({
        customer_id: '',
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
                                <li className="breadcrumb-item active text-success" aria-current="page">
                                    Import Update Master
                                </li>
                            </ol>
                        </nav>
                        <div className="d-flex align-items-center gap-3 mt-1">
                            <div
                                className="rounded-3 bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style={{ width: 44, height: 44 }}
                            >
                                <i className="fa-solid fa-file-pen fs-5" />
                            </div>
                            <div>
                                <h1 className="h4 fw-bold text-body mb-0">Import Update Master Container</h1>
                                <p className="text-body-secondary small mb-0">
                                    Update data master 5 kolom &amp; sinkronkan otomatis seluruh tabel terkait (<code>container_id</code>) dengan pratinjau sebelum simpan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2">
                        <a
                            href={templateUrl}
                            className="btn btn-outline-success btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-download" />
                            <span>Unduh Template Update (5 Kolom)</span>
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
                                    <i className="fa-solid fa-magnifying-glass-chart text-success" />
                                    <h2 className="h6 fw-bold text-body mb-0">Langkah 1: Unggah File Excel Update Master</h2>
                                </div>
                                <span className="badge bg-success-subtle text-success rounded-pill">
                                    Preview Sebelum Update
                                </span>
                            </div>

                            <form onSubmit={handleSubmit} className="card-body p-4 d-flex flex-column gap-4">
                                {/* Format Table Preview */}
                                <div className="rounded-3 border border-secondary-subtle bg-body-tertiary p-3">
                                    <div className="small fw-bold text-body mb-2">
                                        <i className="fa-solid fa-table-columns text-success me-2" />
                                        Format 5 Kolom Excel Update Master:
                                    </div>
                                    <div className="table-responsive">
                                        <table className="table table-bordered table-sm mb-2 small bg-body">
                                            <thead className="table-light">
                                                <tr>
                                                    <th className="fw-semibold text-nowrap">No Kontainer</th>
                                                    <th className="fw-semibold text-nowrap">Kode Tipe Kontainer</th>
                                                    <th className="fw-semibold text-nowrap">Ownership</th>
                                                    <th className="fw-semibold text-nowrap">Nilai</th>
                                                    <th className="fw-semibold text-nowrap">Kepemilikan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr className="text-body-secondary">
                                                    <td className="font-monospace">ICCU1234567</td>
                                                    <td>20_GP</td>
                                                    <td>ICONLINE</td>
                                                    <td>Grade A Biasa</td>
                                                    <td>ICON</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p className="text-body-secondary mb-0" style={{ fontSize: '0.78rem' }}>
                                        Mencocokkan berdasarkan <strong>No Kontainer</strong>, lalu menampilkan perbandingan nilai lama vs baru sebelum memperbarui <code>container</code>, <code>container_detail</code>, <code>container_lolo</code>, dan mencatat log ke <code>container_logs</code>.
                                    </p>
                                </div>

                                {/* Customer Override Dropdown */}
                                <div>
                                    <label className="form-label small fw-bold text-uppercase text-body-secondary mb-2">
                                        Update Customer (<code>customer_id</code>) — Opsional
                                    </label>
                                    <select
                                        className="form-select"
                                        value={form.data.customer_id}
                                        onChange={(e) => form.setData('customer_id', e.target.value)}
                                    >
                                        <option value="">-- Otomatis dari Ownership Excel / Pertahankan --</option>
                                        {customers.map((c) => (
                                            <option key={c.id} value={String(c.id)}>
                                                [ID: {c.id}] {c.name} {c.short_name ? `(${c.short_name})` : ''} {c.code ? `• ${c.code}` : ''}
                                            </option>
                                        ))}
                                    </select>
                                    <div className="form-text small">
                                        Jika dipilih, seluruh kontainer yang dikonfirmasi akan diperbarui <code>customer_id</code>-nya (termasuk transaksi <code>container_lolo</code>).
                                    </div>
                                </div>

                                {/* File Dropzone */}
                                <div>
                                    <label className="form-label small fw-bold text-uppercase text-body-secondary mb-2">
                                        Pilih File Excel (.xlsx, .xls, .csv) <span className="text-danger">*</span>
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
                                                ? 'border-success bg-success-subtle bg-opacity-25'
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
                                            className="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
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
                                                    Klik atau tarik file Excel ke sini
                                                </div>
                                                <div className="text-body-secondary small mt-1">
                                                    Maksimal 10 MB • Format: .xlsx, .xls, .csv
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
                                            className="progress-bar progress-bar-striped progress-bar-animated bg-success"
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
                                        className="btn btn-success text-white btn-sm rounded-3 px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2"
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
                                    <i className="fa-solid fa-shield-check text-success" />
                                    <span>Alur Aman 2 Langkah</span>
                                </h3>
                            </div>
                            <div className="card-body p-4">
                                <ol className="d-flex flex-column gap-2 small text-body-secondary ps-3 mb-0">
                                    <li>
                                        <strong className="text-body">Upload &amp; Cek Preview:</strong> Sistem membaca Excel dan membandingkan data tanpa mengubah database terlebih dahulu.
                                    </li>
                                    <li>
                                        <strong className="text-body">Filter &amp; Pilih Baris:</strong> Anda bisa menyaring berdasarkan status, size, ownership, grade, atau memilih kontainer tertentu saja.
                                    </li>
                                    <li>
                                        <strong className="text-body">Konfirmasi &amp; Update:</strong> Data hanya disimpan ke <code>container</code>, <code>container_detail</code>, <code>container_lolo</code>, dan <code>container_logs</code> setelah Anda klik konfirmasi.
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
