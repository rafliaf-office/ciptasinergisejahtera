import React, { useState, useMemo, useRef, useEffect } from 'react';
import { router, useForm, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import { SelectedFilesPreview } from '../../Components/WashingFileManager';

function getLocalDatetimeNow() {
    const now = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
}

export function ContainerWashingFormContent({
    isEdit = false,
    washing = null,
    containerOptions = [],
    picOptions = [],
    submitUrl = '/super/container/washing/store',
}) {
    const { errors: pageErrors } = usePage().props;

    const initialContainer = useMemo(() => {
        if (!washing?.container_id) return null;
        return containerOptions.find((c) => Number(c.container_id) === Number(washing.container_id)) || null;
    }, [washing?.container_id, containerOptions]);

    const [containerQuery, setContainerQuery] = useState(
        initialContainer ? `${initialContainer.container_number} (${initialContainer.size} • ${initialContainer.customer})` : ''
    );
    const [dropdownOpen, setDropdownOpen] = useState(false);
    const dropdownRef = useRef(null);

    const form = useForm({
        container_id: washing?.container_id ? String(washing.container_id) : '',
        pic_washing_id: washing?.pic_washing_id ? String(washing.pic_washing_id) : '',
        type_washing: washing?.type_washing || 'on container yard',
        type_cleaning: washing?.type_cleaning || 'cuci',
        washing_date: washing?.washing_date_input || getLocalDatetimeNow(),
        files_before: [],
        files_after: [],
        files_box: [],
    });

    useEffect(() => {
        const onDocClick = (e) => {
            if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
                setDropdownOpen(false);
            }
        };
        document.addEventListener('click', onDocClick);
        return () => document.removeEventListener('click', onDocClick);
    }, []);

    const filteredContainers = useMemo(() => {
        const q = containerQuery.trim().toLowerCase();
        if (!q) return containerOptions.slice(0, 60);
        return containerOptions
            .filter(
                (c) =>
                    String(c.container_number || '').toLowerCase().includes(q) ||
                    String(c.customer || '').toLowerCase().includes(q) ||
                    String(c.size || '').toLowerCase().includes(q)
            )
            .slice(0, 60);
    }, [containerOptions, containerQuery]);

    const selectedContainer = useMemo(
        () => containerOptions.find((c) => String(c.container_id) === String(form.data.container_id)) || null,
        [containerOptions, form.data.container_id]
    );

    const handleSelectContainer = (c) => {
        form.setData('container_id', String(c.container_id));
        setContainerQuery(`${c.container_number} (${c.size} • ${c.customer})`);
        setDropdownOpen(false);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post(submitUrl, { preserveScroll: true, forceFormData: true });
    };

    const handleBack = (e) => {
        e.preventDefault();
        if (typeof window !== 'undefined' && typeof window.goBackRealtime === 'function') {
            window.goBackRealtime('/super/container/washing');
        } else if (typeof window !== 'undefined') {
            window.history.back();
        }
    };

    return (
        <div className="bs-stack-4 w-100">

            {/* Header */}
            <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                <div className="d-flex align-items-center gap-3">
                    <div
                        className={`w-11 h-11 rounded-3 border d-flex align-items-center justify-content-center shadow-sm flex-shrink-0 ${
                            isEdit
                                ? 'border surface-soft-amber border-warning-subtle text-warning'
                                : 'border surface-soft-indigo border-primary-subtle text-indigo'
                        }`}
                    >
                        <i className={`fa-solid ${isEdit ? 'fa-pen-to-square' : 'fa-soap'} fs-5`} aria-hidden="true"></i>
                    </div>
                    <div>
                        <div className="fs-2xs fw-bold text-uppercase text-indigo">
                            Container Washing • {isEdit ? 'Edit Data' : 'Tambah Data'}
                        </div>
                        <h1 className="fs-3 fw-bold text-body">
                            {isEdit ? `Edit Container Washing #${washing?.container_washing_id}` : 'Tambah Container Washing'}
                        </h1>
                        <p className="fs-xs text-body-secondary mt-1">
                            {isEdit
                                ? 'Perbarui data pencucian/pembersihan kontainer dan PIC Team Washing.'
                                : 'Catat aktivitas pencucian (washing) dan pembersihan kontainer baru.'}
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    onClick={handleBack}
                    className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-secondary-subtle bg-body fs-xs fw-semibold text-body-secondary cursor-pointer flex-shrink-0"
                >
                    <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                    <span>Kembali</span>
                </button>
            </div>

            {/* Form Card */}
            <form onSubmit={handleSubmit} className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm bs-stack-4">
                <div className="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                    {/* Searchable Container Selector */}
                    <div className="bs-md-col-span-2 position-relative" ref={dropdownRef}>
                        <label htmlFor="cw-container-search" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                            Nomor Kontainer <span className="text-danger">*</span>
                        </label>
                        <div className="position-relative">
                            <i
                                className="fa-solid fa-box position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"
                                aria-hidden="true"
                            ></i>
                            <input
                                id="cw-container-search"
                                type="text"
                                autoComplete="off"
                                spellCheck={false}
                                aria-autocomplete="list"
                                value={containerQuery}
                                onFocus={() => setDropdownOpen(true)}
                                onChange={(e) => {
                                    setContainerQuery(e.target.value);
                                    form.setData('container_id', '');
                                    setDropdownOpen(true);
                                }}
                                placeholder="Ketik nomor kontainer atau nama customer untuk mencari..."
                                className="w-100 ps-3 pe-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                            />
                            {containerQuery && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setContainerQuery('');
                                        form.setData('container_id', '');
                                        setDropdownOpen(true);
                                    }}
                                    className="position-absolute right-3 top-1/2 text-body-secondary cursor-pointer"
                                    aria-label="Hapus pilihan kontainer"
                                >
                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                </button>
                            )}
                        </div>

                        {dropdownOpen && (
                            <div className="position-absolute start-0 end-0 mt-2 max-h-60 overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y">
                                {filteredContainers.length === 0 ? (
                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                        Kontainer tidak ditemukan.
                                    </div>
                                ) : (
                                    filteredContainers.map((c) => (
                                        <button
                                            key={c.container_id}
                                            type="button"
                                            onClick={() => handleSelectContainer(c)}
                                            className={`w-100 text-start px-3 py-2 fs-xs d-flex align-items-center justify-content-between gap-2 cursor-pointer ${
                                                String(form.data.container_id) === String(c.container_id) ? 'surface-soft-indigo' : ''
                                            }`}
                                        >
                                            <div>
                                                <span className="fw-bold text-body fs-sm">{c.container_number}</span>
                                                <span className="ms-2 text-body-secondary">
                                                    {c.size} • {c.customer}
                                                </span>
                                            </div>
                                            <span className="fs-2xs fw-semibold px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary">
                                                {c.status}
                                            </span>
                                        </button>
                                    ))
                                )}
                            </div>
                        )}

                        {selectedContainer && (
                            <div className="mt-2 d-inline-flex align-items-center gap-2 px-3 py-1 rounded-3 surface-soft-emerald border border-success-subtle text-success fs-xs fw-medium">
                                <i className="fa-solid fa-circle-check text-success" aria-hidden="true"></i>
                                <span>
                                    Terpilih: <strong>{selectedContainer.container_number}</strong> ({selectedContainer.size} •{' '}
                                    {selectedContainer.customer})
                                </span>
                            </div>
                        )}
                        {(form.errors.container_id || pageErrors?.container_id) && (
                            <p className="fs-xs text-danger mt-1">
                                {form.errors.container_id || pageErrors?.container_id}
                            </p>
                        )}
                    </div>

                    {/* PIC Team Washing */}
                    <div>
                        <label htmlFor="cw-pic" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                            PIC Team Washing <span className="text-danger">*</span>
                        </label>
                        <select
                            id="cw-pic"
                            required
                            value={form.data.pic_washing_id}
                            onChange={(e) => form.setData('pic_washing_id', e.target.value)}
                            className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body bg-body cursor-pointer"
                        >
                            <option value="">-- Pilih Anggota Team Washing --</option>
                            {picOptions.map((p) => (
                                <option key={p.user_washing_id} value={p.user_washing_id}>
                                    {p.name} ({p.email})
                                </option>
                            ))}
                        </select>
                        {(form.errors.pic_washing_id || pageErrors?.pic_washing_id) && (
                            <p className="fs-xs text-danger mt-1">
                                {form.errors.pic_washing_id || pageErrors?.pic_washing_id}
                            </p>
                        )}
                    </div>

                    {/* Washing Date */}
                    <div>
                        <label htmlFor="cw-date" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                            Tanggal &amp; Waktu Washing <span className="text-danger">*</span>
                        </label>
                        <input
                            id="cw-date"
                            type="datetime-local"
                            required
                            value={form.data.washing_date}
                            onChange={(e) => form.setData('washing_date', e.target.value)}
                            className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                        />
                        {(form.errors.washing_date || pageErrors?.washing_date) && (
                            <p className="fs-xs text-danger mt-1">
                                {form.errors.washing_date || pageErrors?.washing_date}
                            </p>
                        )}
                    </div>

                    {/* Tipe Washing */}
                    <div>
                        <label htmlFor="cw-type-washing" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                            Tipe Washing <span className="text-danger">*</span>
                        </label>
                        <select
                            id="cw-type-washing"
                            required
                            value={form.data.type_washing}
                            onChange={(e) => form.setData('type_washing', e.target.value)}
                            className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body bg-body cursor-pointer"
                        >
                            <option value="on container yard">On Container Yard</option>
                            <option value="on chassis">On Chassis</option>
                        </select>
                        {(form.errors.type_washing || pageErrors?.type_washing) && (
                            <p className="fs-xs text-danger mt-1">
                                {form.errors.type_washing || pageErrors?.type_washing}
                            </p>
                        )}
                    </div>

                    {/* Tipe Cleaning */}
                    <div>
                        <label htmlFor="cw-type-cleaning" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                            Tipe Cleaning <span className="text-danger">*</span>
                        </label>
                        <select
                            id="cw-type-cleaning"
                            required
                            value={form.data.type_cleaning}
                            onChange={(e) => form.setData('type_cleaning', e.target.value)}
                            className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body bg-body cursor-pointer"
                        >
                            <option value="cuci">Cuci</option>
                            <option value="sapu">Sapu</option>
                        </select>
                        {(form.errors.type_cleaning || pageErrors?.type_cleaning) && (
                            <p className="fs-xs text-danger mt-1">
                                {form.errors.type_cleaning || pageErrors?.type_cleaning}
                            </p>
                        )}
                    </div>
                </div>

                {!isEdit && (
                    <div className="pt-3 border-top border-secondary-subtle bs-stack-3">
                        <div>
                            <h3 className="fs-xs fw-bold text-uppercase text-body-secondary">
                                Upload Dokumentasi Gambar / PDF (Opsional)
                            </h3>
                            <p className="fs-2xs text-body-secondary mt-1">
                                Mendukung multi-file JPG, JPEG, PNG, WEBP, GIF, PDF (maks. 10 MB per file).
                            </p>
                        </div>

                        <div className="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                            <div>
                                <label className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                    Before Washing
                                </label>
                                <input
                                    type="file"
                                    multiple
                                    accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                                    onChange={(e) => form.setData('files_before', Array.from(e.target.files || []))}
                                    className="w-100 px-3 py-2 bg-body-tertiary border border-dashed border-secondary-subtle rounded-3 fs-xs text-body-secondary cursor-pointer"
                                />
                                <SelectedFilesPreview
                                    files={form.data.files_before}
                                    onRemove={(idx) =>
                                        form.setData(
                                            'files_before',
                                            form.data.files_before.filter((_, i) => i !== idx)
                                        )
                                    }
                                />
                            </div>

                            <div>
                                <label className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                    After Washing
                                </label>
                                <input
                                    type="file"
                                    multiple
                                    accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                                    onChange={(e) => form.setData('files_after', Array.from(e.target.files || []))}
                                    className="w-100 px-3 py-2 bg-body-tertiary border border-dashed border-secondary-subtle rounded-3 fs-xs text-body-secondary cursor-pointer"
                                />
                                <SelectedFilesPreview
                                    files={form.data.files_after}
                                    onRemove={(idx) =>
                                        form.setData(
                                            'files_after',
                                            form.data.files_after.filter((_, i) => i !== idx)
                                        )
                                    }
                                />
                            </div>

                            <div>
                                <label className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                    Fisik Box Container
                                </label>
                                <input
                                    type="file"
                                    multiple
                                    accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                                    onChange={(e) => form.setData('files_box', Array.from(e.target.files || []))}
                                    className="w-100 px-3 py-2 bg-body-tertiary border border-dashed border-secondary-subtle rounded-3 fs-xs text-body-secondary cursor-pointer"
                                />
                                <SelectedFilesPreview
                                    files={form.data.files_box}
                                    onRemove={(idx) =>
                                        form.setData(
                                            'files_box',
                                            form.data.files_box.filter((_, i) => i !== idx)
                                        )
                                    }
                                />
                            </div>
                        </div>
                    </div>
                )}

                <div className="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                    <button
                        type="button"
                        onClick={() => router.visit('/super/container/washing')}
                        className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        disabled={form.processing || !form.data.container_id}
                        className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer"
                    >
                        <i className="fa-solid fa-floppy-disk fs-xs" aria-hidden="true"></i>
                        <span>{form.processing ? 'Menyimpan...' : isEdit ? 'Simpan Perubahan' : 'Simpan Container Washing'}</span>
                    </button>
                </div>
            </form>
        </div>
    );
}

export default function ContainerWashingCreate({ title, containerOptions = [], picOptions = [] }) {
    return (
        <SuperLayout title={title || 'Tambah Container Washing | Super Admin - Cipta Sinergi Sejahtera'}>
            <ContainerWashingFormContent
                isEdit={false}
                containerOptions={containerOptions}
                picOptions={picOptions}
                submitUrl="/super/container/washing/store"
            />
        </SuperLayout>
    );
}
