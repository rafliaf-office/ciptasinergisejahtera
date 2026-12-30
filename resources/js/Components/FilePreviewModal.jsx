import React, { useState, useEffect } from 'react';
import { createPortal } from 'react-dom';

function detectIsPdf(url = '', explicitIsPdf = undefined) {
    if (typeof explicitIsPdf === 'boolean') return explicitIsPdf;
    const clean = String(url).split('?')[0].toLowerCase();
    return clean.endsWith('.pdf') || /\/pdf(\/|$|\?)/i.test(String(url));
}

export default function FilePreviewModal() {
    const [preview, setPreview] = useState(null);
    const [zoom, setZoom] = useState(1);

    useEffect(() => {
        const handleOpen = (e) => {
            const detail = e?.detail;
            if (!detail || !detail.url) return;
            setZoom(1);
            setPreview({
                url: detail.url,
                title: detail.title || 'Preview File',
                isPdf: detectIsPdf(detail.url, detail.isPdf),
                downloadUrl: detail.downloadUrl || detail.url,
            });
        };

        const handleKeyDown = (e) => {
            if (e.key === 'Escape') {
                setPreview(null);
            }
        };

        window.addEventListener('app:file-preview', handleOpen);
        window.addEventListener('keydown', handleKeyDown);
        window.openFilePreview = (opts) => {
            window.dispatchEvent(new CustomEvent('app:file-preview', { detail: opts }));
        };

        return () => {
            window.removeEventListener('app:file-preview', handleOpen);
            window.removeEventListener('keydown', handleKeyDown);
        };
    }, []);

    if (!preview || typeof document === 'undefined') {
        return null;
    }

    return createPortal(
        <div
            role="dialog"
            aria-modal="true"
            aria-label={preview.title}
            onClick={() => setPreview(null)}
            style={{ zIndex: 2100 }}
            className="position-fixed inset-0 z-top app-modal-backdrop app-modal-preview-top backdrop-blur-xs p-2 p-sm-4 d-flex align-items-center justify-content-center"
        >
            <div
                onClick={(e) => e.stopPropagation()}
                className="bg-body rounded-4 border border-secondary-subtle shadow-lg w-100 max-w-5xl overflow-hidden d-flex flex-column"
                style={{ maxHeight: '92vh' }}
            >
                {/* Header */}
                <div className="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2 flex-shrink-0">
                    <div className="d-flex align-items-center gap-2 min-w-0">
                        <span
                            className={`w-8 h-8 rounded-2 d-inline-flex align-items-center justify-content-center flex-shrink-0 ${
                                preview.isPdf ? 'surface-soft-rose text-danger' : 'surface-soft-indigo text-indigo'
                            }`}
                        >
                            <i className={`fa-solid ${preview.isPdf ? 'fa-file-pdf' : 'fa-image'} fs-xs`} aria-hidden="true"></i>
                        </span>
                        <div className="min-w-0">
                            <div className="fs-xs fw-bold text-body text-truncate" title={preview.title}>
                                {preview.title}
                            </div>
                            <div className="fs-2xs text-body-secondary">
                                {preview.isPdf ? 'Preview Dokumen PDF' : 'Preview Gambar'}
                            </div>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 flex-shrink-0">
                        {!preview.isPdf && (
                            <div className="d-none d-sm-inline-flex align-items-center gap-1 bg-body border border-secondary-subtle rounded-2 px-1 py-1">
                                <button
                                    type="button"
                                    onClick={() => setZoom((z) => Math.max(0.5, Number((z - 0.25).toFixed(2))))}
                                    className="px-2 py-1 fs-2xs fw-bold text-body-secondary rounded-1 cursor-pointer"
                                    title="Perkecil"
                                >
                                    <i className="fa-solid fa-magnifying-glass-minus" aria-hidden="true"></i>
                                </button>
                                <span className="fs-2xs fw-semibold text-body px-1">{Math.round(zoom * 100)}%</span>
                                <button
                                    type="button"
                                    onClick={() => setZoom((z) => Math.min(3, Number((z + 0.25).toFixed(2))))}
                                    className="px-2 py-1 fs-2xs fw-bold text-body-secondary rounded-1 cursor-pointer"
                                    title="Perbesar"
                                >
                                    <i className="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i>
                                </button>
                            </div>
                        )}

                        <button
                            type="button"
                            onClick={() => {
                                const a = document.createElement('a');
                                a.href = preview.downloadUrl;
                                a.download = '';
                                document.body.appendChild(a);
                                a.click();
                                a.remove();
                            }}
                            className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 btn-indigo border-0 text-white fs-2xs fw-semibold"
                        >
                            <i className="fa-solid fa-download" aria-hidden="true"></i>
                            <span className="d-none d-sm-inline">Unduh</span>
                        </button>

                        <button
                            type="button"
                            onClick={() => setPreview(null)}
                            className="w-8 h-8 rounded-2 bg-body border border-secondary-subtle d-inline-flex align-items-center justify-content-center text-body-secondary cursor-pointer"
                            aria-label="Tutup preview"
                        >
                            <i className="fa-solid fa-xmark fs-sm" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                {/* Body */}
                <div className="flex-grow-1 overflow-auto bg-body-tertiary d-flex align-items-center justify-content-center p-2 p-sm-3" style={{ minHeight: '60vh' }}>
                    {preview.isPdf ? (
                        <iframe
                            src={preview.url}
                            title={preview.title}
                            className="w-100 rounded-3 border border-secondary-subtle bg-white"
                            style={{ height: '75vh', minHeight: '460px' }}
                        />
                    ) : (
                        <div className="d-flex align-items-center justify-content-center w-100 h-100 overflow-auto">
                            <img
                                src={preview.url}
                                alt={preview.title}
                                className="rounded-3 shadow-sm object-contain"
                                style={{
                                    maxHeight: zoom === 1 ? '75vh' : 'none',
                                    maxWidth: zoom === 1 ? '100%' : 'none',
                                    transform: `scale(${zoom})`,
                                    transformOrigin: 'center center',
                                    transition: 'transform 0.15s ease',
                                }}
                            />
                        </div>
                    )}
                </div>
            </div>
        </div>,
        document.body
    );
}
