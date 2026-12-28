import React from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const BADGE_COLOR_OPTIONS = [
    { value: 'blue', label: 'Biru (Blue)' },
    { value: 'emerald', label: 'Hijau (Emerald)' },
    { value: 'indigo', label: 'Ungu / Indigo' },
    { value: 'amber', label: 'Kuning (Amber)' },
    { value: 'rose', label: 'Merah (Rose)' },
    { value: 'gray', label: 'Abu-abu (Default)' },
];

function buildCategoryCode(name) {
    return String(name || '')
        .trim()
        .toUpperCase()
        .replace(/[^A-Z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '')
        .slice(0, 255);
}

export default function ContainerCategoryEdit({
    title = 'Edit Kategori Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    category = {},
    customers = [],
}) {
    const form = useForm({
        customer_id: category.customer_id > 0 ? String(category.customer_id) : '',
        container_category_name: category.container_category_name || '',
        container_category_second_name: category.container_category_second_name || '',
        container_category_code: category.container_category_code || category.code || '',
        container_category_type: category.container_category_type || category.type || 'general',
        color: category.color || 'blue',
        sort_order: category.sort_order ?? 0,
        is_active: category.is_active ? 1 : 0,
        description: category.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.put(`/super/container/categories/${category.category_id}`, {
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
                            onClick={() => router.visit('/super/container/categories')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Kategori Kontainer"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-primary">Kategori Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Edit Kategori Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Perbarui data kategori peruntukan dan kepemilikan kontainer depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(`/super/container/categories/${category.category_id}`)}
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
                            <div className="col-12">
                                <label htmlFor="customer_id" className="form-label fs-xs fw-semibold">
                                    Pelanggan
                                </label>
                                <select
                                    id="customer_id"
                                    value={form.data.customer_id}
                                    onChange={(e) => form.setData('customer_id', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${
                                        form.errors.customer_id ? 'is-invalid' : ''
                                    }`}
                                >
                                    <option value="">-- Tanpa Pelanggan (Opsional) --</option>
                                    {customers.map((c) => (
                                        <option key={c.customer_id} value={c.customer_id}>
                                            {c.name}{c.customer_code ? ` (${c.customer_code})` : ''}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.customer_id && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.customer_id}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_category_name" className="form-label fs-xs fw-semibold">
                                    Nama Kategori <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="container_category_name"
                                    type="text"
                                    required
                                    maxLength={255}
                                    autoComplete="off"
                                    value={form.data.container_category_name}
                                    onChange={(e) => {
                                        const value = e.target.value;
                                        form.setData((prev) => ({
                                            ...prev,
                                            container_category_name: value,
                                            container_category_code: buildCategoryCode(value),
                                        }));
                                    }}
                                    placeholder="Contoh: Freeuse, Export, Pelanggan"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.container_category_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.container_category_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_category_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_category_second_name" className="form-label fs-xs fw-semibold">
                                    Nama Kedua Kategori
                                </label>
                                <input
                                    id="container_category_second_name"
                                    type="text"
                                    maxLength={255}
                                    autoComplete="off"
                                    value={form.data.container_category_second_name}
                                    onChange={(e) => form.setData('container_category_second_name', e.target.value)}
                                    placeholder="Contoh: Nama alternatif (opsional)"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.container_category_second_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.container_category_second_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_category_second_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_category_code" className="form-label fs-xs fw-semibold">
                                    Kode Kategori <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="container_category_code"
                                    type="text"
                                    required
                                    maxLength={255}
                                    autoComplete="off"
                                    value={form.data.container_category_code}
                                    onChange={(e) => form.setData('container_category_code', e.target.value.toUpperCase())}
                                    placeholder="Otomatis mengikuti Nama Kategori"
                                    className={`form-control form-control-sm py-2 font-monospace text-uppercase ${
                                        form.errors.container_category_code ? 'is-invalid' : ''
                                    }`}
                                />
                                <div className="form-text fs-2xs">
                                    Otomatis mengikuti Nama Kategori (dapat disesuaikan bila perlu).
                                </div>
                                {form.errors.container_category_code && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_category_code}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_category_type" className="form-label fs-xs fw-semibold">
                                    Tipe
                                </label>
                                <select
                                    id="container_category_type"
                                    value={form.data.container_category_type}
                                    onChange={(e) => form.setData('container_category_type', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${
                                        form.errors.container_category_type ? 'is-invalid' : ''
                                    }`}
                                >
                                    <option value="general">General</option>
                                    <option value="custom">Custom</option>
                                </select>
                                {form.errors.container_category_type && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_category_type}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="color" className="form-label fs-xs fw-semibold">
                                    Warna Badge
                                </label>
                                <select
                                    id="color"
                                    value={form.data.color}
                                    onChange={(e) => form.setData('color', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${
                                        form.errors.color ? 'is-invalid' : ''
                                    }`}
                                >
                                    {BADGE_COLOR_OPTIONS.map((opt) => (
                                        <option key={opt.value} value={opt.value}>
                                            {opt.label}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.color && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.color}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="sort_order" className="form-label fs-xs fw-semibold">
                                    Urutan
                                </label>
                                <input
                                    id="sort_order"
                                    type="number"
                                    min="0"
                                    value={form.data.sort_order}
                                    onChange={(e) => form.setData('sort_order', e.target.value === '' ? 0 : Number(e.target.value))}
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.sort_order ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.sort_order && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.sort_order}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="is_active" className="form-label fs-xs fw-semibold">
                                    Status
                                </label>
                                <select
                                    id="is_active"
                                    value={form.data.is_active ? '1' : '0'}
                                    onChange={(e) => form.setData('is_active', Number(e.target.value))}
                                    className={`form-select form-select-sm py-2 ${
                                        form.errors.is_active ? 'is-invalid' : ''
                                    }`}
                                >
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                                {form.errors.is_active && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.is_active}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="description" className="form-label fs-xs fw-semibold">
                                    Deskripsi
                                </label>
                                <textarea
                                    id="description"
                                    rows={3}
                                    value={form.data.description}
                                    onChange={(e) => form.setData('description', e.target.value)}
                                    placeholder="Jelaskan peruntukan kategori ini dalam kegiatan operasional depo..."
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.description ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.description && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.description}
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>

                    <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/categories')}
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
