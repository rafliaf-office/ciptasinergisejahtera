import React, { useRef, useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function formatFileSize(bytes) {
    if (!bytes) return '0 B';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export default function ContainerMloImport({
    title = 'Import Update Kontainer MLO | Super Admin',
    mlos = [],
    hasPendingCheck = false,
    pendingToken = '',
    submitUrl = '/super/master-data/container/mlo-import/stage',
    checkUrl = '/super/master-data/container/mlo-import/check',
    templateUrl = '/super/master-data/container/mlo-import/template',
    backUrl = '/super/master-data/container',
    mloMasterUrl = '/super/container/mlo',
}) {
    const fileInputRef = useRef(null);
    const [isDragging, setIsDragging] = useState(false);

    const form = useForm({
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
                {/* Header */}
                <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div
                            className="rounded-3 surface-soft-indigo text-indigo border border-primary-subtle d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                            style={{ width: 44, height: 44 }}
                        >
                            <i className="fa-solid fa-ship fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h1 className="h4 fw-bold text-body mb-0">Import Update Kontainer MLO</h1>
                            <p className="text-body-secondary small mb-0">
                                Unggah file Excel / CSV 2 kolom untuk memperbarui <code>container_mlo_id</code> pada tabel <code>container_detail</code>.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => {
                                window.location.assign(templateUrl);
                            }}
                            className="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-download" aria-hidden="true"></i>
                            <span>Unduh Template MLO</span>
                        </button>
                        {hasPendingCheck && (
                            <button
                                type="button"
                                onClick={() => router.visit(pendingToken ? `${checkUrl}?token=${encodeURIComponent(pendingToken)}` : checkUrl)}
                                className="btn btn-sm surface-soft-amber text-warning border border-warning-subtle rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                            >
                                <i className="fa-solid fa-list-check" aria-hidden="true"></i>
                                <span>Buka Halaman Check</span>
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={() => router.visit(backUrl)}
                            className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                {/* Main Content */}
                <div className="row g-4">
                    <div className="col-12 col-lg-8">
                        <div className="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div className="card-header bg-body-tertiary border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                                <div className="d-flex align-items-center gap-2">
                                    <i className="fa-solid fa-file-import text-indigo" aria-hidden="true"></i>
                                    <h2 className="h6 fw-bold text-body mb-0">Form Unggah File Update MLO</h2>
                                </div>
                                <span className="badge surface-soft-indigo text-indigo rounded-pill">
                                    .xlsx / .xls / .csv
                                </span>
                            </div>

                            <form onSubmit={handleSubmit} className="card-body p-4 d-flex flex-column gap-4">
                                {/* Info Pre-Checking */}
                                <div className="d-flex align-items-start gap-3 p-3 rounded-3 surface-soft-indigo border border-primary-subtle small">
                                    <i className="fa-solid fa-shield-halved text-indigo fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
                                    <div>
                                        <div className="fw-bold text-indigo">Alur Pengecekan 2 Tahap Aktif</div>
                                        <p className="text-body-secondary mb-0 mt-1" style={{ fontSize: '0.8rem' }}>
                                            Data Excel <strong>tidak langsung</strong> mengubah database. Setelah diunggah, Anda akan diarahkan ke halaman <strong>Cek Data Import</strong> untuk memeriksa kecocokan <code>container_id</code> dan <code>mlo_id</code> sebelum menekan tombol proses update.
                                        </p>
                                    </div>
                                </div>

                                {/* Format 2 Kolom Preview */}
                                <div className="rounded-3 border border-secondary-subtle bg-body-tertiary p-3">
                                    <div className="small fw-bold text-body mb-2">
                                        <i className="fa-solid fa-table-columns text-indigo me-2" aria-hidden="true"></i>
                                        Format 2 Kolom Excel Update Kontainer MLO:
                                    </div>
                                    <div className="table-responsive">
                                        <table className="table table-bordered table-sm mb-2 small bg-body text-nowrap">
                                            <thead>
                                                <tr style={{ backgroundColor: '#4F46E5', color: '#FFFFFF' }}>
                                                    <th className="fw-semibold text-nowrap text-center">MLO</th>
                                                    <th className="fw-semibold text-nowrap text-center">No Kontainer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr className="text-body-secondary text-center">
                                                    <td>{mlos[0]?.mlo_name || 'Heung A'}</td>
                                                    <td className="font-monospace">CRSU1567633</td>
                                                </tr>
                                                <tr className="text-body-secondary text-center">
                                                    <td>{mlos[1]?.mlo_name || 'Sinokor'}</td>
                                                    <td className="font-monospace">TEMU1234567</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p className="text-body-secondary mb-0" style={{ fontSize: '0.78rem' }}>
                                        Kolom <strong>MLO</strong> dicocokkan otomatis (case-insensitive) ke <code>mlo_name</code>, <code>mlo_second_name</code>, <code>mlo_full_name</code>, <code>mlo_slug</code>, atau <code>mlo_id</code>. Kolom <strong>No Kontainer</strong> dicocokkan ke <code>container.container_number</code>.
                                    </p>
                                </div>

                                {/* File Dropzone */}
                                <div>
                                    <label className="form-label small fw-bold text-uppercase text-body-secondary mb-2">
                                        Pilih File Excel / CSV <span className="text-danger">*</span>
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
                                        className={`border border-2 border-dashed rounded-4 p-4 text-center ${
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
                                                <div className="fw-bold text-body small">{form.data.file.name}</div>
                                                <div className="text-body-secondary" style={{ fontSize: '0.78rem' }}>
                                                    {formatFileSize(form.data.file.size)} • Klik untuk ganti file
                                                </div>
                                            </div>
                                        ) : (
                                            <div className="d-flex flex-column align-items-center gap-2 py-2">
                                                <i className="fa-solid fa-cloud-arrow-up fs-2 text-indigo" aria-hidden="true"></i>
                                                <div className="fw-semibold text-body small">
                                                    Klik atau seret file Excel / CSV ke sini
                                                </div>
                                                <div className="text-body-secondary" style={{ fontSize: '0.78rem' }}>
                                                    Format didukung: .xlsx, .xls, .csv (Maksimal 10 MB)
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                    {form.errors.file && (
                                        <div className="text-danger small mt-2">{form.errors.file}</div>
                                    )}
                                </div>

                                <div className="d-flex align-items-center justify-content-end gap-2 pt-2 border-top border-secondary-subtle">
                                    <button
                                        type="button"
                                        onClick={() => router.visit(backUrl)}
                                        className="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fw-semibold"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={!form.data.file || form.processing}
                                        className="btn btn-sm btn-primary rounded-3 px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                                    >
                                        {form.processing ? (
                                            <span
                                                className="spinner-border spinner-border-sm"
                                                role="status"
                                                aria-hidden="true"
                                            ></span>
                                        ) : (
                                            <i className="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i>
                                        )}
                                        <span>{form.processing ? 'Memeriksa File...' : 'Upload & Cek Data'}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {/* Panel Kanan: Referensi MLO di DB */}
                    <div className="col-12 col-lg-4">
                        <div className="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div className="card-header bg-body-tertiary border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                                <div className="d-flex align-items-center gap-2">
                                    <i className="fa-solid fa-database text-indigo" aria-hidden="true"></i>
                                    <h2 className="h6 fw-bold text-body mb-0">Referensi MLO Database</h2>
                                </div>
                                <Link href={mloMasterUrl} className="small text-decoration-none fw-semibold">
                                    Kelola
                                </Link>
                            </div>
                            <div className="card-body p-3">
                                {mlos.length === 0 ? (
                                    <div className="text-center text-body-secondary small py-4">
                                        Belum ada data di tabel <code>container_mlo</code>. Tambahkan MLO terlebih dahulu sebelum import.
                                    </div>
                                ) : (
                                    <div className="table-responsive" style={{ maxHeight: 360 }}>
                                        <table className="table table-sm table-hover align-middle mb-0 fs-xs text-nowrap">
                                            <thead className="bg-body-tertiary sticky-top">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Nama MLO</th>
                                                    <th>Nama Kedua</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {mlos.map((m) => (
                                                    <tr key={m.mlo_id}>
                                                        <td className="font-monospace text-body-secondary">{m.mlo_id}</td>
                                                        <td className="fw-semibold text-body">{m.mlo_name}</td>
                                                        <td className="text-body-secondary">{m.mlo_second_name || '-'}</td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
