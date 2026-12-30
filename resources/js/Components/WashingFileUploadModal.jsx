import React, { useEffect, useState } from 'react';
import { createPortal } from 'react-dom';
import { router } from '@inertiajs/react';
import { SelectedFilesPreview, WashingFileCard, WashingTargetSelector } from './WashingFileManager';

export default function WashingFileUploadModal({ onChanged = null }) {
    const [context, setContext] = useState(null);
    const [showUploadForm, setShowUploadForm] = useState(true);
    const [uploadStage, setUploadStage] = useState('before');
    const [uploadFiles, setUploadFiles] = useState([]);
    const [uploading, setUploading] = useState(false);

    const [editingFile, setEditingFile] = useState(null);
    const [editTargetWashingId, setEditTargetWashingId] = useState('');
    const [editStage, setEditStage] = useState('before');
    const [editName, setEditName] = useState('');
    const [editReplacementFile, setEditReplacementFile] = useState(null);
    const [savingEdit, setSavingEdit] = useState(false);

    const [deletingFile, setDeletingFile] = useState(null);
    const [deleting, setDeleting] = useState(false);

    useEffect(() => {
        const onOpen = (e) => {
            const detail = e?.detail || {};
            if (!detail.id) return;
            const existingFiles = Array.isArray(detail.files) ? detail.files : [];
            setContext({
                id: detail.id,
                cNum: detail.cNum || `Container #${detail.id}`,
                files: existingFiles,
                washingOptions: Array.isArray(detail.washingOptions) ? detail.washingOptions : [],
            });
            setShowUploadForm(existingFiles.length === 0);
            setUploadStage('before');
            setUploadFiles([]);
            setEditingFile(null);
            setDeletingFile(null);
        };

        const onKeyDown = (e) => {
            if (e.key === 'Escape' && !uploading && !savingEdit && !deleting) {
                setContext(null);
            }
        };

        window.addEventListener('cw:open-upload-modal', onOpen);
        window.addEventListener('keydown', onKeyDown);
        return () => {
            window.removeEventListener('cw:open-upload-modal', onOpen);
            window.removeEventListener('keydown', onKeyDown);
        };
    }, [uploading, savingEdit, deleting]);

    useEffect(() => {
        if (!context) return undefined;
        const prevOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        return () => {
            document.body.style.overflow = prevOverflow;
        };
    }, [context]);

    if (!context || typeof document === 'undefined') {
        return null;
    }

    const handleUploadSubmit = (e) => {
        e.preventDefault();
        if (uploadFiles.length === 0) return;

        const formData = new FormData();
        formData.append('stage', uploadStage);
        uploadFiles.forEach((f) => formData.append('files[]', f));

        setUploading(true);
        router.post(`/super/container/washing/${encodeURIComponent(context.id)}/files`, formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setContext(null);
                setUploadFiles([]);
                if (typeof onChanged === 'function') onChanged();
            },
            onFinish: () => setUploading(false),
        });
    };

    const handleOpenEdit = (file) => {
        setEditingFile(file);
        setEditTargetWashingId(context.id);
        setEditStage(file.stage || 'before');
        setEditName(file.original_name || '');
        setEditReplacementFile(null);
    };

    const handleEditSubmit = (e) => {
        e.preventDefault();
        if (!editingFile) return;

        const formData = new FormData();
        formData.append('container_washing_id', String(editTargetWashingId || context.id));
        formData.append('stage', editStage);
        formData.append('original_name', editName);
        if (editReplacementFile) {
            formData.append('file', editReplacementFile);
        }

        setSavingEdit(true);
        router.post(`/super/container/washing/files/${encodeURIComponent(editingFile.id)}/update`, formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setEditingFile(null);
                setContext(null);
                if (typeof onChanged === 'function') onChanged();
            },
            onFinish: () => setSavingEdit(false),
        });
    };

    const handleDeleteFile = () => {
        if (!deletingFile) return;
        setDeleting(true);
        router.post(
            `/super/container/washing/files/${encodeURIComponent(deletingFile.id)}/delete`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => {
                    setDeletingFile(null);
                    setContext(null);
                    if (typeof onChanged === 'function') onChanged();
                },
                onFinish: () => setDeleting(false),
            }
        );
    };

    return createPortal(
        <div
            className="modal fade show d-block app-modal-backdrop"
            style={{ zIndex: 2050 }}
            tabIndex="-1"
            role="dialog"
            aria-modal="true"
            onClick={() => !uploading && !savingEdit && !deleting && setContext(null)}
        >
            <div className="modal-dialog modal-dialog-centered modal-lg">
                <div
                    onClick={(e) => e.stopPropagation()}
                    className="modal-content rounded-4 border shadow-lg overflow-hidden"
                >
                    <div className="modal-header bg-body-tertiary px-3 py-3 border-bottom d-flex align-items-center justify-content-between">
                        <div className="d-flex align-items-center gap-3">
                            <div
                                className="rounded-3 bg-info text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style={{ width: '2.25rem', height: '2.25rem' }}
                            >
                                <i className="fa-solid fa-images fs-sm" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 className="fs-6 fw-bold text-body mb-0">
                                    {context.files.length > 0 ? 'Preview & Upload Dokumentasi' : 'Upload File Gambar / PDF'}
                                </h3>
                                <p className="fs-2xs text-body-secondary mb-0">
                                    ID #{context.id} &bull; {context.cNum}
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            disabled={uploading || savingEdit || deleting}
                            onClick={() => setContext(null)}
                            className="btn btn-sm btn-link text-body-secondary text-decoration-none p-1 cursor-pointer"
                        >
                            <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div
                        className="modal-body p-3 d-flex flex-column gap-3 overflow-auto"
                        style={{ maxHeight: '75vh' }}
                    >
                        {context.files.length > 0 && (
                            <div className="d-flex flex-column gap-3">
                                <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 border-bottom">
                                    <div className="d-flex align-items-center gap-2">
                                        <span className="fs-xs fw-bold text-body">
                                            File Dokumentasi Terupload
                                        </span>
                                        <span className="badge rounded-pill badge-soft-cyan fs-2xs fw-bold">
                                            {context.files.length} file
                                        </span>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => setShowUploadForm((v) => !v)}
                                        className="btn btn-sm btn-soft-cyan rounded-3 d-inline-flex align-items-center gap-2 fs-xs fw-bold cursor-pointer"
                                    >
                                        <i className={`fa-solid ${showUploadForm ? 'fa-chevron-up' : 'fa-plus'} fs-2xs`} aria-hidden="true"></i>
                                        <span>{showUploadForm ? 'Sembunyikan Form' : 'Tambah Dokumentasi'}</span>
                                    </button>
                                </div>

                                <div className="row row-cols-1 row-cols-sm-2 g-3">
                                    {context.files.map((file) => (
                                        <div key={file.id} className="col">
                                            <WashingFileCard
                                                file={file}
                                                showStageBadge={true}
                                                onEdit={handleOpenEdit}
                                                onDelete={(f) => setDeletingFile(f)}
                                            />
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Panel Hapus Inline */}
                        {deletingFile && (
                            <div className="rounded-3 badge-soft-rose p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                                <div className="fs-xs">
                                    Hapus file <strong>{deletingFile.original_name}</strong> secara permanen?
                                </div>
                                <div className="d-flex align-items-center gap-2 flex-shrink-0">
                                    <button
                                        type="button"
                                        disabled={deleting}
                                        onClick={() => setDeletingFile(null)}
                                        className="btn btn-outline-secondary btn-sm rounded-3 fs-xs fw-semibold cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        disabled={deleting}
                                        onClick={handleDeleteFile}
                                        className="btn btn-danger btn-sm rounded-3 fs-xs fw-bold cursor-pointer"
                                    >
                                        {deleting ? 'Menghapus...' : 'Ya, Hapus'}
                                    </button>
                                </div>
                            </div>
                        )}

                        {/* Panel Inline Edit File */}
                        {editingFile && (
                            <form
                                onSubmit={handleEditSubmit}
                                className="rounded-3 border border-warning-subtle bg-warning-subtle p-3 d-flex flex-column gap-3"
                            >
                                <div className="d-flex align-items-center justify-content-between border-bottom border-warning-subtle pb-2">
                                    <div className="d-flex align-items-center gap-2">
                                        <i className="fa-solid fa-pen-to-square text-warning-emphasis fs-xs" aria-hidden="true"></i>
                                        <span className="fs-xs fw-bold text-warning-emphasis">
                                            Edit File #{editingFile.id}
                                        </span>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => setEditingFile(null)}
                                        className="btn btn-link btn-sm p-0 text-warning-emphasis fs-xs text-decoration-none cursor-pointer"
                                    >
                                        <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <WashingTargetSelector
                                    washingOptions={context.washingOptions}
                                    value={editTargetWashingId}
                                    onChange={(nextId) => setEditTargetWashingId(nextId)}
                                />

                                <div className="row g-3">
                                    <div className="col-12 col-sm-6">
                                        <label className="form-label fs-2xs fw-bold text-body mb-1">
                                            Stage Dokumentasi *
                                        </label>
                                        <select
                                            value={editStage}
                                            onChange={(e) => setEditStage(e.target.value)}
                                            className="form-select form-select-sm rounded-3 fs-xs fw-semibold cursor-pointer"
                                        >
                                            <option value="before">Before Washing (Sebelum)</option>
                                            <option value="after">After Washing (Sesudah)</option>
                                            <option value="box">Fisik Box Container</option>
                                        </select>
                                    </div>
                                    <div className="col-12 col-sm-6">
                                        <label className="form-label fs-2xs fw-bold text-body mb-1">
                                            Nama File
                                        </label>
                                        <input
                                            type="text"
                                            maxLength={255}
                                            value={editName}
                                            onChange={(e) => setEditName(e.target.value)}
                                            className="form-control form-control-sm rounded-3 fs-xs fw-medium"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label className="form-label fs-2xs fw-bold text-body mb-1">
                                        Ganti File Gambar / PDF (Opsional)
                                    </label>
                                    <input
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                                        onChange={(e) => setEditReplacementFile(e.target.files?.[0] || null)}
                                        className="form-control form-control-sm border-dashed rounded-3 fs-xs cursor-pointer"
                                    />
                                </div>

                                <div className="d-flex align-items-center justify-content-end gap-2 pt-1">
                                    <button
                                        type="button"
                                        disabled={savingEdit}
                                        onClick={() => setEditingFile(null)}
                                        className="btn btn-outline-secondary btn-sm rounded-3 fs-xs fw-semibold cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={savingEdit}
                                        className="btn btn-warning btn-sm rounded-3 d-inline-flex align-items-center gap-2 fs-xs fw-bold shadow-sm cursor-pointer"
                                    >
                                        <i className={`fa-solid ${savingEdit ? 'fa-spinner fa-spin' : 'fa-floppy-disk'} fs-2xs`} aria-hidden="true"></i>
                                        <span>{savingEdit ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                                    </button>
                                </div>
                            </form>
                        )}

                        {/* Form Upload File Baru */}
                        {showUploadForm && (
                            <form id="react-modal-upload-washing-form" onSubmit={handleUploadSubmit} className="d-flex flex-column gap-3">
                                {context.files.length > 0 && (
                                    <div className="pt-3 border-top">
                                        <p className="fs-xs fw-bold text-body mb-0">
                                            Tambah Dokumentasi Baru
                                        </p>
                                    </div>
                                )}

                                <div>
                                    <label className="form-label fs-xs fw-bold text-body mb-1">
                                        Stage Dokumentasi *
                                    </label>
                                    <select
                                        value={uploadStage}
                                        onChange={(e) => setUploadStage(e.target.value)}
                                        className="form-select rounded-3 fs-sm fw-semibold cursor-pointer"
                                    >
                                        <option value="before">Before Washing (Fisik Box Sebelum Pencucian)</option>
                                        <option value="after">After Washing (Fisik Box Sesudah Pencucian)</option>
                                        <option value="box">Fisik Box Container (Dokumentasi Kondisi Box)</option>
                                    </select>
                                </div>

                                <div>
                                    <label className="form-label fs-xs fw-bold text-body mb-1">
                                        Pilih File Gambar atau PDF *
                                    </label>
                                    <input
                                        type="file"
                                        multiple
                                        required
                                        accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                                        onChange={(e) => setUploadFiles(Array.from(e.target.files || []))}
                                        className="form-control form-control-sm border-dashed rounded-3 fs-xs fw-medium cursor-pointer"
                                    />
                                    <p className="mt-1 mb-0 fs-2xs text-body-secondary">
                                        Mendukung multi-file: <strong>JPG, JPEG, PNG, WEBP, GIF, PDF</strong> (maks. 10 MB per file).
                                    </p>
                                    <SelectedFilesPreview
                                        files={uploadFiles}
                                        onRemove={(idx) => setUploadFiles((prev) => prev.filter((_, i) => i !== idx))}
                                    />
                                </div>
                            </form>
                        )}
                    </div>

                    <div className="modal-footer bg-body-tertiary px-3 py-3 border-top d-flex align-items-center justify-content-end gap-2">
                        <button
                            type="button"
                            disabled={uploading}
                            onClick={() => setContext(null)}
                            className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fs-xs fw-semibold cursor-pointer"
                        >
                            Tutup
                        </button>
                        {showUploadForm && (
                            <button
                                type="submit"
                                form="react-modal-upload-washing-form"
                                disabled={uploading || uploadFiles.length === 0}
                                className="btn btn-info text-white btn-sm rounded-3 px-3 py-2 fs-xs fw-bold shadow-sm d-inline-flex align-items-center gap-2 cursor-pointer"
                            >
                                <i className={`fa-solid ${uploading ? 'fa-spinner fa-spin' : 'fa-cloud-arrow-up'} fs-xs`} aria-hidden="true"></i>
                                <span>{uploading ? 'Mengupload...' : 'Upload & Simpan'}</span>
                            </button>
                        )}
                    </div>
                </div>
            </div>
        </div>,
        document.body
    );
}
