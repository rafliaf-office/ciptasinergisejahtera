import React, { useState, useRef } from 'react';
import { router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const MOVEMENT_MODES = [
    {
        value: 'auto',
        title: 'Otomatis (Receiving & Delivery)',
        desc: 'Deteksi otomatis transaksi Receiving (Gate-In) & Delivery (Gate-Out) dalam satu file.',
        icon: 'fa-right-left',
        badge: 'surface-soft-indigo text-indigo',
    },
    {
        value: 'receiving',
        title: 'Receiving (Gate-In)',
        desc: 'Fokus import data kontainer masuk depo (Receiving / LOLO In).',
        icon: 'fa-truck-ramp-box',
        badge: 'surface-soft-cyan text-primary',
    },
    {
        value: 'delivery',
        title: 'Delivery (Gate-Out)',
        desc: 'Fokus import data kontainer keluar depo (Delivery / LOLO Out).',
        icon: 'fa-truck-arrow-right',
        badge: 'surface-soft-emerald text-success',
    },
];

export default function ContainerMovementImport({
    title,
    defaultType = 'auto',
    backUrl = '/super/master-data/container',
}) {
    const fileInputRef = useRef(null);
    const [movementType, setMovementType] = useState(defaultType || 'auto');
    const [duplicateHandling, setDuplicateHandling] = useState('real_data');
    const [selectedFile, setSelectedFile] = useState(null);
    const [dragActive, setDragActive] = useState(false);
    const [submitting, setSubmitting] = useState(false);

    const redirectRouteMap = {
        auto: 'super.master_data.container',
        receiving: 'super.container_receiving',
        delivery: 'super.container_delivery',
    };

    const handleFilePicked = (file) => {
        if (!file) return;
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!['xlsx', 'xls', 'csv'].includes(ext)) {
            if (typeof window.showAppToast === 'function') {
                window.showAppToast('Format Tidak Valid', 'Gunakan file Excel (.xlsx, .xls) atau CSV (.csv).', 'error');
            }
            return;
        }
        setSelectedFile(file);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (!selectedFile || submitting) return;

        setSubmitting(true);
        const formData = new FormData();
        formData.append('file', selectedFile);
        formData.append('default_movement', movementType);
        formData.append('duplicate_handling', duplicateHandling);
        formData.append('redirect_route', redirectRouteMap[movementType] || 'super.master_data.container');

        router.post('/super/container/movement/stage', formData, {
            forceFormData: true,
            onFinish: () => setSubmitting(false),
        });
    };

    return (
        <SuperLayout title={title || 'Import Receiving & Delivery (LOLO) | Super Admin'}>
            <div className="bs-stack-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i className="fa-solid fa-file-import fs-5 text-indigo" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase tracking-wider text-indigo">
                                Container LOLO • Batch Import
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">
                                Import Receiving & Delivery Container
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Unggah file Excel / CSV transaksi Receiving & Delivery untuk dilakukan pengecekan batch sebelum disimpan ke database.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => {
                                window.location.assign('/super/container/movement/template');
                            }}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-indigo shadow-sm"
                        >
                            <i className="fa-solid fa-download" aria-hidden="true"></i>
                            <span>Download Template</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/movement/check-page')}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-amber border border-warning-subtle fs-xs fw-semibold text-warning shadow-sm"
                        >
                            <i className="fa-solid fa-list-check" aria-hidden="true"></i>
                            <span>Halaman Cek Batch</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit(backUrl)}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary shadow-sm"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                {/* Main Import Card */}
                <form onSubmit={handleSubmit} className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm bs-stack-4">
                    {/* Info Banner */}
                    <div className="d-flex align-items-start gap-3 p-3 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs">
                        <i className="fa-solid fa-shield-halved text-indigo fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <div>
                            <div className="fw-bold text-indigo">Sistem Pre-Checking Batch Aktif</div>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Setelah file diunggah, sistem otomatis memeriksa kecocokan data existing (berdasarkan Tanggal Shift, Shift, Nomor Kontainer, dan Tipe Receiving/Delivery), validasi urutan tanggal Receiving vs Delivery, serta akurasi prefix kontainer. Data baru yang valid akan dipisahkan untuk siap di-import.
                            </p>
                        </div>
                    </div>

                    {/* Step 1: Tipe Movement */}
                    <div>
                        <label className="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                            1. Jenis Transaksi LOLO <span className="text-danger">*</span>
                        </label>
                        <div className="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                            {MOVEMENT_MODES.map((m) => {
                                const isSelected = movementType === m.value;
                                return (
                                    <button
                                        key={m.value}
                                        type="button"
                                        onClick={() => setMovementType(m.value)}
                                        className={`text-start p-3 rounded-3 border cursor-pointer transition ${
                                            isSelected
                                                ? 'border-primary surface-soft-indigo shadow-sm'
                                                : 'border-secondary-subtle bg-body-tertiary'
                                        }`}
                                    >
                                        <div className="d-flex align-items-center gap-2 mb-1">
                                            <span className={`w-7 h-7 rounded-2 d-inline-flex align-items-center justify-content-center ${m.badge}`}>
                                                <i className={`fa-solid ${m.icon} fs-xs`} aria-hidden="true"></i>
                                            </span>
                                            <span className="fs-xs fw-bold text-body">{m.title}</span>
                                        </div>
                                        <p className="fs-2xs text-body-secondary mb-0">{m.desc}</p>
                                    </button>
                                );
                            })}
                        </div>
                    </div>

                    {/* Step 2: Mode Duplikasi */}
                    <div>
                        <label className="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                            2. Mode Penanganan Data Duplikat <span className="text-danger">*</span>
                        </label>
                        <div className="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            <button
                                type="button"
                                onClick={() => setDuplicateHandling('real_data')}
                                className={`text-start p-3 rounded-3 border cursor-pointer ${
                                    duplicateHandling === 'real_data'
                                        ? 'border-primary surface-soft-indigo shadow-sm'
                                        : 'border-secondary-subtle bg-body-tertiary'
                                }`}
                            >
                                <div className="d-flex align-items-center gap-2 fw-bold fs-xs text-body mb-1">
                                    <i className="fa-solid fa-file-lines text-indigo" aria-hidden="true"></i>
                                    <span>Sesuai Data Real Excel</span>
                                </div>
                                <p className="fs-2xs text-body-secondary mb-0">
                                    Impor seluruh baris baru sesuai data real (izinkan transaksi multi-siklus re-entry jika Tanggal/Shift berbeda).
                                </p>
                            </button>

                            <button
                                type="button"
                                onClick={() => setDuplicateHandling('filter_double')}
                                className={`text-start p-3 rounded-3 border cursor-pointer ${
                                    duplicateHandling === 'filter_double'
                                        ? 'border-primary surface-soft-indigo shadow-sm'
                                        : 'border-secondary-subtle bg-body-tertiary'
                                }`}
                            >
                                <div className="d-flex align-items-center gap-2 fw-bold fs-xs text-body mb-1">
                                    <i className="fa-solid fa-filter text-primary" aria-hidden="true"></i>
                                    <span>Filter Data Double</span>
                                </div>
                                <p className="fs-2xs text-body-secondary mb-0">
                                    Saring & lewati nomor kontainer yang sama di dalam sheet (hanya ambil data unik).
                                </p>
                            </button>
                        </div>
                    </div>

                    {/* Step 3: Dropzone File Excel / CSV */}
                    <div>
                        <label className="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                            3. Pilih File Excel / CSV Transaksi <span className="text-danger">*</span>
                        </label>
                        <div
                            onClick={() => fileInputRef.current?.click()}
                            onDragOver={(e) => {
                                e.preventDefault();
                                setDragActive(true);
                            }}
                            onDragLeave={() => setDragActive(false)}
                            onDrop={(e) => {
                                e.preventDefault();
                                setDragActive(false);
                                const dropped = e.dataTransfer?.files?.[0];
                                if (dropped) handleFilePicked(dropped);
                            }}
                            className={`border border-2 border-dashed rounded-4 p-4 text-center cursor-pointer ${
                                dragActive
                                    ? 'border-primary surface-soft-indigo'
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
                            <div className="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mx-auto mb-2 shadow-sm">
                                <i className={`fa-solid ${selectedFile ? 'fa-file-excel' : 'fa-cloud-arrow-up'} fs-4`} aria-hidden="true"></i>
                            </div>

                            {selectedFile ? (
                                <div>
                                    <div className="fs-sm fw-bold text-body">{selectedFile.name}</div>
                                    <div className="fs-xs text-body-secondary mt-1">
                                        {(selectedFile.size / 1024).toFixed(1)} KB • Siap dilakukan pengecekan batch
                                    </div>
                                    <button
                                        type="button"
                                        onClick={(e) => {
                                            e.stopPropagation();
                                            setSelectedFile(null);
                                            if (fileInputRef.current) fileInputRef.current.value = '';
                                        }}
                                        className="mt-2 px-3 py-1 rounded-2 surface-soft-rose text-danger fs-2xs fw-semibold border border-danger-subtle cursor-pointer"
                                    >
                                        Ganti File
                                    </button>
                                </div>
                            ) : (
                                <div>
                                    <div className="fs-sm fw-semibold text-body">
                                        Klik untuk memilih file Excel / CSV atau seret file ke area ini
                                    </div>
                                    <p className="fs-xs text-body-secondary mt-1 mb-0">
                                        Format didukung: .xlsx, .xls, .csv (Maksimal 10 MB)
                                    </p>
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Footer Action */}
                    <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top border-secondary-subtle">
                        <span className="fs-xs text-body-secondary">
                            <i className="fa-solid fa-circle-info me-1 text-indigo" aria-hidden="true"></i>
                            File akan dianalisis terlebih dahulu di halaman Check Movement sebelum data masuk ke database.
                        </span>

                        <div className="d-flex align-items-center gap-2">
                            <button
                                type="button"
                                onClick={() => router.visit(backUrl)}
                                className="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                disabled={!selectedFile || submitting}
                                className="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 btn-indigo text-white fs-xs fw-bold shadow-sm cursor-pointer"
                            >
                                {submitting ? (
                                    <>
                                        <i className="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>
                                        <span>Menganalisis File...</span>
                                    </>
                                ) : (
                                    <>
                                        <i className="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i>
                                        <span>Upload & Cek Data Batch</span>
                                    </>
                                )}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
