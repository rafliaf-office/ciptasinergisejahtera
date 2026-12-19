import React, { useMemo, useRef, useState } from 'react';
import { router } from '@inertiajs/react';

export const WASHING_STAGE_META = {
    before: {
        key: 'before',
        badge: 'BEFORE',
        title: 'Before Washing (Sebelum Pencucian)',
        shortTitle: 'Before Washing',
        emptyText: 'Belum ada file Before Washing',
        badgeCls: 'badge-soft-amber',
        btnCls: 'btn-soft-amber',
        accentCls: 'text-warning-emphasis',
    },
    after: {
        key: 'after',
        badge: 'AFTER',
        title: 'After Washing (Sesudah Pencucian)',
        shortTitle: 'After Washing',
        emptyText: 'Belum ada file After Washing',
        badgeCls: 'badge-soft-emerald',
        btnCls: 'btn-soft-emerald',
        accentCls: 'text-success',
    },
    box: {
        key: 'box',
        badge: 'FISIK BOX',
        title: 'Dokumentasi Fisik Box Container',
        shortTitle: 'Fisik Box Container',
        emptyText: 'Belum ada file Dokumentasi Fisik Box Container',
        badgeCls: 'badge-soft-indigo',
        btnCls: 'btn-soft-indigo',
        accentCls: 'text-primary',
    },
};

export function formatFileBytes(bytes) {
    const b = Number(bytes) || 0;
    if (b >= 1048576) return `${(b / 1048576).toFixed(2)} MB`;
    if (b >= 1024) return `${(b / 1024).toFixed(1)} KB`;
    return `${b} B`;
}

export function WashingTargetSelector({ washingOptions = [], value, onChange }) {
    const selectedItem = useMemo(
        () => washingOptions.find((w) => Number(w.container_washing_id) === Number(value)) || null,
        [washingOptions, value]
    );

    const [query, setQuery] = useState(
        selectedItem ? `#${selectedItem.container_washing_id} • ${selectedItem.container_number}` : ''
    );
    const [open, setOpen] = useState(false);

    const matches = useMemo(() => {
        const q = query.trim().toLowerCase();
        if (!q) return washingOptions.slice(0, 40);
        return washingOptions
            .filter((w) =>
                `#${w.container_washing_id} ${w.container_washing_id} ${w.container_number} ${w.size} ${w.customer} ${w.pic_name} ${w.washing_date_display}`
                    .toLowerCase()
                    .includes(q)
            )
            .slice(0, 40);
    }, [washingOptions, query]);

    const handlePick = (item) => {
        onChange(item.container_washing_id);
        setQuery(`#${item.container_washing_id} • ${item.container_number}`);
        setOpen(false);
    };

    return (
        <div className="position-relative">
            <label className="form-label fs-xs fw-bold text-body mb-1">
                Container Washing (Pindah ke ID / Kontainer) <span className="text-danger">*</span>
            </label>
            <div className="position-relative">
                <i
                    className="fa-solid fa-soap position-absolute top-50 start-0 ms-3 fs-xs text-body-secondary pe-none"
                    aria-hidden="true"
                ></i>
                <input
                    type="text"
                    value={query}
                    autoComplete="off"
                    onFocus={() => setOpen(true)}
                    onBlur={() => setTimeout(() => setOpen(false), 160)}
                    onChange={(e) => {
                        const nextVal = e.target.value;
                        setQuery(nextVal);
                        setOpen(true);
                        const lower = nextVal.trim().toLowerCase();
                        const exact = washingOptions.find(
                            (w) =>
                                `#${w.container_washing_id} • ${w.container_number}`.toLowerCase() === lower ||
                                String(w.container_washing_id) === lower
                        );
                        if (exact) {
                            onChange(exact.container_washing_id);
                        }
                    }}
                    placeholder="Ketik ID washing, nomor kontainer, atau PIC..."
                    className="form-control rounded-3 fs-sm font-monospace fw-semibold ps-3 pe-3"
                />
                <i
                    className="fa-solid fa-chevron-down position-absolute top-50 end-0 me-3 fs-xs text-body-secondary pe-none"
                    aria-hidden="true"
                ></i>
            </div>

            {open && (
                <div
                    className="position-absolute start-0 end-0 mt-1 bg-body border rounded-3 shadow-lg z-3 overflow-auto"
                    style={{ maxHeight: '13rem' }}
                >
                    {matches.length === 0 ? (
                        <div className="px-3 py-2 fs-xs text-body-secondary text-center">
                            Data Container Washing tidak ditemukan.
                        </div>
                    ) : (
                        <div className="list-group list-group-flush">
                            {matches.map((w) => (
                                <button
                                    key={w.container_washing_id}
                                    type="button"
                                    onMouseDown={(e) => {
                                        e.preventDefault();
                                        handlePick(w);
                                    }}
                                    className="list-group-item list-group-item-action w-100 text-start px-3 py-2 d-flex align-items-center justify-content-between gap-2 cursor-pointer"
                                >
                                    <div>
                                        <div className="font-monospace fw-bold fs-xs text-body">
                                            #{w.container_washing_id} • {w.container_number}
                                        </div>
                                        <div className="fs-2xs text-body-secondary">
                                            {w.pic_name} • {w.washing_date_display}
                                        </div>
                                    </div>
                                    <span className="badge badge-soft-indigo fs-2xs fw-bold">
                                        {w.size}
                                    </span>
                                </button>
                            ))}
                        </div>
                    )}
                </div>
            )}

            {selectedItem && (
                <p className="mt-2 mb-0 fs-2xs fw-semibold badge-soft-emerald px-2 py-1 rounded-3">
                    Terpilih: Washing #{selectedItem.container_washing_id} • {selectedItem.container_number} (CID #{selectedItem.container_id}) • {selectedItem.pic_name}
                </p>
            )}
        </div>
    );
}

export function SelectedFilesPreview({ files = [], onRemove }) {
    if (!files || files.length === 0) return null;
    return (
        <div className="mt-2 d-flex flex-column gap-2">
            {files.map((file, idx) => (
                <div
                    key={`${file.name}-${idx}`}
                    className="d-flex align-items-center justify-content-between gap-2 px-3 py-2 rounded-3 badge-soft-cyan fs-xs"
                >
                    <div className="d-flex align-items-center gap-2 overflow-hidden" style={{ minWidth: 0 }}>
                        <i
                            className={`fa-solid ${file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf') ? 'fa-file-pdf text-danger' : 'fa-file-image text-info'}`}
                            aria-hidden="true"
                        ></i>
                        <span className="fw-semibold text-body text-truncate">{file.name}</span>
                        <span className="fs-2xs text-body-secondary flex-shrink-0">
                            ({formatFileBytes(file.size)})
                        </span>
                    </div>
                    {onRemove && (
                        <button
                            type="button"
                            onClick={() => onRemove(idx)}
                            className="btn btn-link btn-sm text-danger p-0 px-1 text-decoration-none flex-shrink-0 cursor-pointer"
                            title="Hapus dari daftar"
                        >
                            <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    )}
                </div>
            ))}
        </div>
    );
}

export function WashingFileCard({ file, showStageBadge = false, onEdit, onDelete }) {
    const meta = WASHING_STAGE_META[file.stage] || WASHING_STAGE_META.before;
    const handleOpenPreview = (e) => {
        e?.preventDefault?.();
        if (typeof window.openFilePreview === 'function') {
            window.openFilePreview({
                url: file.url,
                title: file.original_name,
                isPdf: Boolean(file.is_pdf),
                downloadUrl: file.url,
            });
        }
    };

    return (
        <div className="card h-100 rounded-3 border shadow-sm overflow-hidden d-flex flex-column justify-content-between">
            <button
                type="button"
                onClick={handleOpenPreview}
                className="d-flex align-items-center justify-content-center bg-body-secondary overflow-hidden position-relative w-100 border-0 p-0 cursor-pointer"
                style={{ height: '9rem' }}
                title={`Preview ${file.original_name}`}
            >
                {file.is_pdf ? (
                    <div className="text-center p-3">
                        <i className="fa-solid fa-file-pdf fs-1 text-danger mb-1" aria-hidden="true"></i>
                        <p className="fs-2xs fw-bold text-body-secondary text-uppercase mb-0">Dokumen PDF</p>
                    </div>
                ) : (
                    <img
                        src={file.url}
                        alt={file.original_name}
                        className="w-100 h-100 object-fit-cover"
                    />
                )}
                {showStageBadge && (
                    <span className={`position-absolute top-0 start-0 m-2 badge rounded-pill fs-2xs fw-bold ${meta.badgeCls}`}>
                        {meta.badge}
                    </span>
                )}
                <span className="position-absolute top-0 end-0 m-2 badge text-bg-dark bg-opacity-75 fs-2xs fw-semibold">
                    {file.is_pdf ? 'PDF' : 'IMG'}
                </span>
            </button>

            <div className="card-body p-3 d-flex flex-column gap-2">
                <div>
                    <button
                        type="button"
                        onClick={handleOpenPreview}
                        className="fs-xs fw-bold text-body text-start line-clamp-1 cursor-pointer p-0 border-0 bg-transparent"
                        title={file.original_name}
                    >
                        {file.original_name}
                    </button>
                    <p className="fs-2xs text-body-secondary mt-1 mb-0">
                        {file.file_size_label} &bull; {file.created_at_display}
                    </p>
                </div>

                <div className="d-flex align-items-center justify-content-between pt-2 border-top mt-auto">
                    <button
                        type="button"
                        onClick={handleOpenPreview}
                        className="fs-2xs fw-semibold text-primary d-inline-flex align-items-center gap-1 cursor-pointer p-0 border-0 bg-transparent"
                    >
                        <i className="fa-solid fa-eye fs-2xs" aria-hidden="true"></i>
                        <span>Preview</span>
                    </button>
                    <div className="d-inline-flex align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => onEdit(file)}
                            className="btn btn-link btn-sm p-0 fs-2xs fw-semibold text-warning-emphasis text-decoration-none d-inline-flex align-items-center gap-1 cursor-pointer"
                        >
                            <i className="fa-solid fa-pen-to-square fs-2xs" aria-hidden="true"></i>
                            <span>Edit</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => onDelete(file)}
                            className="btn btn-link btn-sm p-0 fs-2xs fw-semibold text-danger text-decoration-none d-inline-flex align-items-center gap-1 cursor-pointer"
                        >
                            <i className="fa-solid fa-trash-can fs-2xs" aria-hidden="true"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default function WashingFileManager({
    washingId,
    containerNumber = '',
    files = [],
    washingOptions = [],
}) {
    const directFileInputRef = useRef(null);
    const [directStage, setDirectStage] = useState('before');
    const [uploadingDirect, setUploadingDirect] = useState(false);

    const [uploadModalOpen, setUploadModalOpen] = useState(false);
    const [uploadStage, setUploadStage] = useState('before');
    const [uploadFiles, setUploadFiles] = useState([]);
    const [uploadingModal, setUploadingModal] = useState(false);

    const [editingFile, setEditingFile] = useState(null);
    const [editTargetWashingId, setEditTargetWashingId] = useState(washingId);
    const [editStage, setEditStage] = useState('before');
    const [editName, setEditName] = useState('');
    const [editReplacementFile, setEditReplacementFile] = useState(null);
    const [savingEdit, setSavingEdit] = useState(false);

    const [deletingFile, setDeletingFile] = useState(null);
    const [isDeleting, setIsDeleting] = useState(false);

    const beforeFiles = useMemo(() => files.filter((f) => f.stage === 'before'), [files]);
    const afterFiles = useMemo(() => files.filter((f) => f.stage === 'after'), [files]);
    const boxFiles = useMemo(() => files.filter((f) => f.stage === 'box'), [files]);

    const triggerDirectUpload = (stage) => {
        setDirectStage(stage);
        if (directFileInputRef.current) {
            directFileInputRef.current.value = '';
            directFileInputRef.current.click();
        }
    };

    const handleDirectFilesSelected = (e) => {
        const picked = Array.from(e.target.files || []);
        if (picked.length === 0) return;

        const formData = new FormData();
        formData.append('stage', directStage);
        picked.forEach((f) => formData.append('files[]', f));

        setUploadingDirect(true);
        router.post(`/super/container/washing/${washingId}/files`, formData, {
            forceFormData: true,
            preserveScroll: true,
            onFinish: () => {
                setUploadingDirect(false);
                if (directFileInputRef.current) directFileInputRef.current.value = '';
            },
        });
    };

    const openUploadModal = (defaultStage = 'before') => {
        setUploadStage(defaultStage);
        setUploadFiles([]);
        setUploadModalOpen(true);
    };

    const handleModalUploadSubmit = (e) => {
        e.preventDefault();
        if (uploadFiles.length === 0) return;

        const formData = new FormData();
        formData.append('stage', uploadStage);
        uploadFiles.forEach((f) => formData.append('files[]', f));

        setUploadingModal(true);
        router.post(`/super/container/washing/${washingId}/files`, formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setUploadModalOpen(false);
                setUploadFiles([]);
            },
            onFinish: () => setUploadingModal(false),
        });
    };

    const openEditModal = (file) => {
        setEditingFile(file);
        setEditTargetWashingId(washingId);
        setEditStage(file.stage || 'before');
        setEditName(file.original_name || '');
        setEditReplacementFile(null);
    };

    const handleEditSubmit = (e) => {
        e.preventDefault();
        if (!editingFile) return;

        const formData = new FormData();
        formData.append('container_washing_id', String(editTargetWashingId || washingId));
        formData.append('stage', editStage);
        formData.append('original_name', editName);
        if (editReplacementFile) {
            formData.append('file', editReplacementFile);
        }

        setSavingEdit(true);
        router.post(`/super/container/washing/files/${editingFile.id}/update`, formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setEditingFile(null);
                setEditReplacementFile(null);
            },
            onFinish: () => setSavingEdit(false),
        });
    };

    const handleConfirmDeleteFile = () => {
        if (!deletingFile) return;
        setIsDeleting(true);
        router.post(
            `/super/container/washing/files/${deletingFile.id}/delete`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => setDeletingFile(null),
                onFinish: () => setIsDeleting(false),
            }
        );
    };

    const renderStageColumn = (stageKey, list, gridCls = 'row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3') => {
        const meta = WASHING_STAGE_META[stageKey];
        const isStageUploading = uploadingDirect && directStage === stageKey;
        return (
            <div className="d-flex flex-column gap-3 w-100">
                <div className="d-flex align-items-center justify-content-between pb-2 border-bottom">
                    <div className="d-flex align-items-center gap-2">
                        <span className={`badge rounded-pill fs-2xs fw-bold ${meta.badgeCls}`}>
                            {meta.badge}
                        </span>
                        <span className="fs-xs fw-bold text-body-secondary">{meta.shortTitle}</span>
                    </div>
                    <span className="fs-xs fw-semibold text-body-secondary">{list.length} file</span>
                </div>

                {list.length === 0 ? (
                    <div className="w-100 p-3 rounded-3 border border-dashed bg-body-tertiary text-center d-flex flex-column align-items-center gap-2">
                        <i
                            className={`fa-${isStageUploading ? 'solid fa-spinner fa-spin' : stageKey === 'box' ? 'solid fa-box' : 'regular fa-images'} fs-4 text-body-secondary`}
                            aria-hidden="true"
                        ></i>
                        <p className="fs-xs fw-semibold text-body-secondary mb-0">{meta.emptyText}</p>
                        <button
                            type="button"
                            disabled={uploadingDirect}
                            onClick={() => triggerDirectUpload(stageKey)}
                            className={`btn btn-link btn-sm p-0 fs-xs fw-bold text-decoration-none cursor-pointer ${meta.accentCls}`}
                        >
                            {isStageUploading ? `Mengupload ${meta.shortTitle}...` : `+ Upload File ${meta.shortTitle} Sekarang`}
                        </button>
                    </div>
                ) : (
                    <div className={gridCls}>
                        {list.map((file) => (
                            <div key={file.id} className="col">
                                <WashingFileCard
                                    file={file}
                                    onEdit={openEditModal}
                                    onDelete={(f) => setDeletingFile(f)}
                                />
                            </div>
                        ))}
                    </div>
                )}
            </div>
        );
    };

    return (
        <div className="card border rounded-4 shadow-sm overflow-hidden">
            {/* Hidden Direct Upload Input */}
            <input
                ref={directFileInputRef}
                type="file"
                multiple
                className="d-none"
                accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                onChange={handleDirectFilesSelected}
            />

            <div className="card-header bg-body-tertiary px-3 py-3 border-bottom d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                <div>
                    <h2 className="fs-6 fw-bold text-body mb-0">
                        Dokumentasi File Gambar &amp; PDF (Before, After &amp; Fisik Box)
                    </h2>
                    <p className="fs-xs text-body-secondary mt-1 mb-0">
                        Folder:{' '}
                        <code className="font-monospace fs-2xs bg-body-secondary text-body px-2 py-1 rounded-2">
                            public/uploads/container_washing/{washingId}
                        </code>{' '}
                        &bull; {files.length} file terupload
                    </p>
                </div>

                <div className="d-flex flex-wrap align-items-center gap-2">
                    <button
                        type="button"
                        disabled={uploadingDirect}
                        onClick={() => triggerDirectUpload('before')}
                        className={`btn btn-sm rounded-3 d-inline-flex align-items-center gap-2 fs-xs fw-bold cursor-pointer ${WASHING_STAGE_META.before.btnCls}`}
                    >
                        <i className={`fa-solid ${uploadingDirect && directStage === 'before' ? 'fa-spinner fa-spin' : 'fa-cloud-arrow-up'} fs-2xs`} aria-hidden="true"></i>
                        <span>+ Upload Before</span>
                    </button>
                    <button
                        type="button"
                        disabled={uploadingDirect}
                        onClick={() => triggerDirectUpload('after')}
                        className={`btn btn-sm rounded-3 d-inline-flex align-items-center gap-2 fs-xs fw-bold cursor-pointer ${WASHING_STAGE_META.after.btnCls}`}
                    >
                        <i className={`fa-solid ${uploadingDirect && directStage === 'after' ? 'fa-spinner fa-spin' : 'fa-cloud-arrow-up'} fs-2xs`} aria-hidden="true"></i>
                        <span>+ Upload After</span>
                    </button>
                    <button
                        type="button"
                        disabled={uploadingDirect}
                        onClick={() => triggerDirectUpload('box')}
                        className={`btn btn-sm rounded-3 d-inline-flex align-items-center gap-2 fs-xs fw-bold cursor-pointer ${WASHING_STAGE_META.box.btnCls}`}
                    >
                        <i className={`fa-solid ${uploadingDirect && directStage === 'box' ? 'fa-spinner fa-spin' : 'fa-box'} fs-2xs`} aria-hidden="true"></i>
                        <span>+ Upload Fisik Box</span>
                    </button>
                    <button
                        type="button"
                        onClick={() => openUploadModal('before')}
                        className="btn btn-info text-white btn-sm rounded-3 d-inline-flex align-items-center gap-2 fs-xs fw-bold shadow-sm cursor-pointer"
                    >
                        <i className="fa-solid fa-folder-plus fs-2xs" aria-hidden="true"></i>
                        <span>Modal Upload</span>
                    </button>
                </div>
            </div>

            <div className="card-body p-3 d-flex flex-column gap-3">
                {renderStageColumn('before', beforeFiles, 'row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3')}
                {renderStageColumn('after', afterFiles, 'row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3')}
                {renderStageColumn('box', boxFiles, 'row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3')}
            </div>

            {/* Modal Upload File (ReactJS Topmost Full-Width Layer) */}
            {uploadModalOpen && (
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    style={{ zIndex: 9990 }}
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    onClick={() => !uploadingModal && setUploadModalOpen(false)}
                >
                    <div className="modal-dialog modal-dialog-centered">
                        <div
                            onClick={(e) => e.stopPropagation()}
                            className="modal-content rounded-4 border shadow-lg overflow-hidden"
                        >
                            <form onSubmit={handleModalUploadSubmit}>
                                <div className="modal-header bg-body-tertiary px-3 py-3 border-bottom d-flex align-items-center justify-content-between">
                                    <div className="d-flex align-items-center gap-3">
                                        <div
                                            className="rounded-3 bg-info text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                            style={{ width: '2.25rem', height: '2.25rem' }}
                                        >
                                            <i className="fa-solid fa-cloud-arrow-up fs-sm" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <h3 className="fs-6 fw-bold text-body mb-0">
                                                Upload File Gambar / PDF
                                            </h3>
                                            <p className="fs-2xs text-body-secondary mb-0">
                                                ID #{washingId} &bull; {containerNumber}
                                            </p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        disabled={uploadingModal}
                                        onClick={() => setUploadModalOpen(false)}
                                        className="btn btn-sm btn-link text-body-secondary text-decoration-none p-1 cursor-pointer"
                                    >
                                        <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <div className="modal-body p-3 d-flex flex-column gap-3">
                                    <div>
                                        <label className="form-label fs-xs fw-bold text-body mb-1">
                                            Stage Dokumentasi <span className="text-danger">*</span>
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
                                            Pilih File Gambar atau PDF <span className="text-danger">*</span>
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
                                            Mendukung multi-file: <strong>JPG, JPEG, PNG, WEBP, GIF, PDF</strong> (maks. 10 MB/file).
                                        </p>
                                        <SelectedFilesPreview
                                            files={uploadFiles}
                                            onRemove={(idx) => setUploadFiles((prev) => prev.filter((_, i) => i !== idx))}
                                        />
                                    </div>
                                </div>

                                <div className="modal-footer bg-body-tertiary px-3 py-3 border-top d-flex align-items-center justify-content-end gap-2">
                                    <button
                                        type="button"
                                        disabled={uploadingModal}
                                        onClick={() => setUploadModalOpen(false)}
                                        className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fs-xs fw-semibold cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={uploadingModal || uploadFiles.length === 0}
                                        className="btn btn-info text-white btn-sm rounded-3 px-3 py-2 fs-xs fw-bold shadow-sm d-inline-flex align-items-center gap-2 cursor-pointer"
                                    >
                                        <i className={`fa-solid ${uploadingModal ? 'fa-spinner fa-spin' : 'fa-cloud-arrow-up'} fs-xs`} aria-hidden="true"></i>
                                        <span>{uploadingModal ? 'Mengupload...' : 'Upload & Simpan'}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}

            {/* Modal Edit File Dokumentasi */}
            {editingFile && (
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    style={{ zIndex: 9990 }}
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    onClick={() => !savingEdit && setEditingFile(null)}
                >
                    <div className="modal-dialog modal-dialog-centered">
                        <div
                            onClick={(e) => e.stopPropagation()}
                            className="modal-content rounded-4 border shadow-lg"
                        >
                            <form onSubmit={handleEditSubmit}>
                                <div className="modal-header bg-body-tertiary px-3 py-3 border-bottom d-flex align-items-center justify-content-between rounded-top-4">
                                    <div className="d-flex align-items-center gap-3">
                                        <div
                                            className="rounded-3 btn-amber d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                            style={{ width: '2.25rem', height: '2.25rem' }}
                                        >
                                            <i className="fa-solid fa-pen-to-square fs-sm" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <h3 className="fs-6 fw-bold text-body mb-0">
                                                Edit File Dokumentasi
                                            </h3>
                                            <p className="fs-2xs text-body-secondary mb-0">
                                                File #{editingFile.id} &bull; {containerNumber}
                                            </p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        disabled={savingEdit}
                                        onClick={() => setEditingFile(null)}
                                        className="btn btn-sm btn-link text-body-secondary text-decoration-none p-1 cursor-pointer"
                                    >
                                        <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <div className="modal-body p-3 d-flex flex-column gap-3">
                                    <WashingTargetSelector
                                        washingOptions={washingOptions}
                                        value={editTargetWashingId}
                                        onChange={(nextId) => setEditTargetWashingId(nextId)}
                                    />

                                    <div>
                                        <label className="form-label fs-xs fw-bold text-body mb-1">
                                            Stage Dokumentasi <span className="text-danger">*</span>
                                        </label>
                                        <select
                                            value={editStage}
                                            onChange={(e) => setEditStage(e.target.value)}
                                            className="form-select rounded-3 fs-sm fw-semibold cursor-pointer"
                                        >
                                            <option value="before">Before Washing (Fisik Box Sebelum Pencucian)</option>
                                            <option value="after">After Washing (Fisik Box Sesudah Pencucian)</option>
                                            <option value="box">Fisik Box Container (Dokumentasi Kondisi Box)</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label className="form-label fs-xs fw-bold text-body mb-1">
                                            Nama File
                                        </label>
                                        <input
                                            type="text"
                                            maxLength={255}
                                            value={editName}
                                            onChange={(e) => setEditName(e.target.value)}
                                            className="form-control rounded-3 fs-sm fw-medium"
                                        />
                                    </div>

                                    <div>
                                        <label className="form-label fs-xs fw-bold text-body mb-1">
                                            Ganti File Gambar / PDF (Opsional)
                                        </label>
                                        <input
                                            type="file"
                                            accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                                            onChange={(e) => setEditReplacementFile(e.target.files?.[0] || null)}
                                            className="form-control form-control-sm border-dashed rounded-3 fs-xs fw-medium cursor-pointer"
                                        />
                                        <p className="mt-1 mb-0 fs-2xs text-body-secondary">
                                            Kosongkan jika hanya ingin mengubah stage, tujuan washing, atau nama file.
                                        </p>
                                    </div>
                                </div>

                                <div className="modal-footer bg-body-tertiary px-3 py-3 border-top d-flex align-items-center justify-content-end gap-2 rounded-bottom-4">
                                    <button
                                        type="button"
                                        disabled={savingEdit}
                                        onClick={() => setEditingFile(null)}
                                        className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fs-xs fw-semibold cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={savingEdit}
                                        className="btn btn-warning btn-sm rounded-3 px-3 py-2 fs-xs fw-bold shadow-sm d-inline-flex align-items-center gap-2 cursor-pointer"
                                    >
                                        <i className={`fa-solid ${savingEdit ? 'fa-spinner fa-spin' : 'fa-floppy-disk'} fs-xs`} aria-hidden="true"></i>
                                        <span>{savingEdit ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}

            {/* Modal Konfirmasi Hapus File */}
            {deletingFile && (
                <div
                    className="modal fade show d-block app-modal-backdrop"
                    style={{ zIndex: 9990 }}
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    onClick={() => !isDeleting && setDeletingFile(null)}
                >
                    <div className="modal-dialog modal-dialog-centered" style={{ maxWidth: '28rem' }}>
                        <div
                            onClick={(e) => e.stopPropagation()}
                            className="modal-content rounded-4 border shadow-lg p-3 d-flex flex-column gap-3"
                        >
                            <div className="d-flex align-items-start gap-3">
                                <div
                                    className="rounded-3 badge-soft-rose d-flex align-items-center justify-content-center flex-shrink-0"
                                    style={{ width: '2.5rem', height: '2.5rem' }}
                                >
                                    <i className="fa-solid fa-trash-can fs-6" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3 className="fs-6 fw-bold text-body mb-1">Hapus File Dokumentasi?</h3>
                                    <p className="fs-xs text-body-secondary mb-0">
                                        File <strong className="text-body">{deletingFile.original_name}</strong> akan dihapus permanen.
                                    </p>
                                </div>
                            </div>
                            <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                                <button
                                    type="button"
                                    disabled={isDeleting}
                                    onClick={() => setDeletingFile(null)}
                                    className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fs-xs fw-semibold cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    disabled={isDeleting}
                                    onClick={handleConfirmDeleteFile}
                                    className="btn btn-danger btn-sm rounded-3 px-3 py-2 fs-xs fw-bold cursor-pointer"
                                >
                                    {isDeleting ? 'Menghapus...' : 'Ya, Hapus'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
