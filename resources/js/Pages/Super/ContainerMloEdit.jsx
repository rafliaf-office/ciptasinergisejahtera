import React from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function previewSlug(text) {
    return (
        String(text || '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '') || 'mlo'
    );
}

export default function ContainerMloEdit({
    title = 'Edit Kontainer MLO | Super Admin - Cipta Sinergi Sejahtera',
    item = {},
}) {
    const form = useForm({
        mlo_name: item.mlo_name || '',
        mlo_second_name: item.mlo_second_name || '',
        mlo_full_name: item.mlo_full_name || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.put(`/super/container/mlo/${item.mlo_id}`, {
            preserveScroll: true,
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/mlo')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Kontainer MLO"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer MLO</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Edit Kontainer MLO</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Perbarui data Main Line Operator (MLO) di database.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(`/super/container/mlo/${item.mlo_id}`)}
                        className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-eye" aria-hidden="true"></i>
                        <span>Lihat Detail</span>
                    </button>
                </div>

                {/* Form Card */}
                <form
                    onSubmit={handleSubmit}
                    className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden"
                >
                    <div className="p-3 p-md-4 bs-stack-3">
                        <div className="row g-3">
                            <div className="col-12 col-md-6">
                                <label htmlFor="mlo_name" className="form-label fs-xs fw-semibold">
                                    Nama MLO <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="mlo_name"
                                    type="text"
                                    required
                                    autoComplete="off"
                                    value={form.data.mlo_name}
                                    onChange={(e) => form.setData('mlo_name', e.target.value)}
                                    placeholder="Contoh: Maersk Line"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.mlo_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.mlo_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.mlo_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12 col-md-6">
                                <label htmlFor="mlo_second_name" className="form-label fs-xs fw-semibold">
                                    Nama Kedua
                                </label>
                                <input
                                    id="mlo_second_name"
                                    type="text"
                                    autoComplete="off"
                                    value={form.data.mlo_second_name}
                                    onChange={(e) => form.setData('mlo_second_name', e.target.value)}
                                    placeholder="Contoh: MSK (opsional)"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.mlo_second_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.mlo_second_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.mlo_second_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="mlo_full_name" className="form-label fs-xs fw-semibold">
                                    Nama Lengkap MLO
                                </label>
                                <input
                                    id="mlo_full_name"
                                    type="text"
                                    autoComplete="off"
                                    value={form.data.mlo_full_name}
                                    onChange={(e) => form.setData('mlo_full_name', e.target.value)}
                                    placeholder="Contoh: PT Heung-A Shipping Indonesia (opsional)"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.mlo_full_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.mlo_full_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.mlo_full_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs">
                                    <span className="text-body-secondary">Preview slug otomatis: </span>
                                    <code className="fw-semibold text-body">
                                        {form.data.mlo_name.trim() ? previewSlug(form.data.mlo_name) : '-'}
                                    </code>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/mlo')}
                            className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="btn btn-sm btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            {form.processing ? (
                                <span
                                    className="spinner-border spinner-border-sm"
                                    role="status"
                                    aria-hidden="true"
                                ></span>
                            ) : (
                                <i className="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                            )}
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
