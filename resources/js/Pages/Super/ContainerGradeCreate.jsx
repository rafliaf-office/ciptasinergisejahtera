import React from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const BADGE_COLOR_OPTIONS = [
    { value: 'emerald', label: 'Hijau (Emerald / Grade A)' },
    { value: 'blue', label: 'Biru (Blue / Grade A Biasa)' },
    { value: 'amber', label: 'Kuning (Amber / Grade B)' },
    { value: 'rose', label: 'Merah (Rose / Grade C)' },
    { value: 'gray', label: 'Abu-abu (Default)' },
];

function buildGradeCode(name) {
    return String(name || '')
        .trim()
        .toUpperCase()
        .replace(/[^A-Z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '')
        .slice(0, 50);
}

export default function ContainerGradeCreate({
    title = 'Tambah Grade Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    customers = [],
}) {
    const form = useForm({
        container_grade_name: '',
        container_grade_second_name: '',
        container_grade_code: '',
        customer_id: '',
        badge_color: 'emerald',
        criteria: '',
        description: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post('/super/container/grades', {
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
                            onClick={() => router.visit('/super/container/grades')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Grade Kontainer"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-success">Grade Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Tambah Grade Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Tambahkan standar grade kelayakan fisik dan rekomendasi muatan kontainer baru.
                            </p>
                        </div>
                    </div>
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
                                <label htmlFor="container_grade_name" className="form-label fs-xs fw-semibold">
                                    Nama Grade <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="container_grade_name"
                                    type="text"
                                    required
                                    maxLength={255}
                                    autoComplete="off"
                                    value={form.data.container_grade_name}
                                    onChange={(e) => {
                                        const value = e.target.value;
                                        form.setData((prev) => ({
                                            ...prev,
                                            container_grade_name: value,
                                            container_grade_code: buildGradeCode(value),
                                        }));
                                    }}
                                    placeholder="Contoh: Grade A Premium"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.container_grade_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.container_grade_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_grade_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_grade_second_name" className="form-label fs-xs fw-semibold">
                                    Nama Kedua Grade
                                </label>
                                <input
                                    id="container_grade_second_name"
                                    type="text"
                                    maxLength={100}
                                    autoComplete="off"
                                    value={form.data.container_grade_second_name}
                                    onChange={(e) => form.setData('container_grade_second_name', e.target.value)}
                                    placeholder="Contoh: Grade A Biasa"
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.container_grade_second_name ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.container_grade_second_name && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_grade_second_name}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_grade_code" className="form-label fs-xs fw-semibold">
                                    Kode Grade <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="container_grade_code"
                                    type="text"
                                    required
                                    maxLength={50}
                                    autoComplete="off"
                                    value={form.data.container_grade_code}
                                    onChange={(e) => form.setData('container_grade_code', e.target.value.toUpperCase())}
                                    placeholder="Otomatis mengikuti Nama Grade"
                                    className={`form-control form-control-sm py-2 font-monospace text-uppercase ${
                                        form.errors.container_grade_code ? 'is-invalid' : ''
                                    }`}
                                />
                                <div className="form-text fs-2xs">
                                    Otomatis mengikuti Nama Grade (dapat disesuaikan bila perlu).
                                </div>
                                {form.errors.container_grade_code && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_grade_code}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="badge_color" className="form-label fs-xs fw-semibold">
                                    Warna Badge
                                </label>
                                <select
                                    id="badge_color"
                                    value={form.data.badge_color}
                                    onChange={(e) => form.setData('badge_color', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${
                                        form.errors.badge_color ? 'is-invalid' : ''
                                    }`}
                                >
                                    {BADGE_COLOR_OPTIONS.map((opt) => (
                                        <option key={opt.value} value={opt.value}>
                                            {opt.label}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.badge_color && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.badge_color}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="criteria" className="form-label fs-xs fw-semibold">
                                    Kriteria Fisik
                                </label>
                                <textarea
                                    id="criteria"
                                    rows={3}
                                    value={form.data.criteria}
                                    onChange={(e) => form.setData('criteria', e.target.value)}
                                    placeholder="Kondisi dinding, lantai, kebocoran, pintu, karet segel..."
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.criteria ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.criteria && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.criteria}
                                    </div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="description" className="form-label fs-xs fw-semibold">
                                    Deskripsi &amp; Rekomendasi Muatan
                                </label>
                                <textarea
                                    id="description"
                                    rows={3}
                                    value={form.data.description}
                                    onChange={(e) => form.setData('description', e.target.value)}
                                    placeholder="Contoh: Cocok untuk kargo makanan, farmasi, atau muatan umum..."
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
                            onClick={() => router.visit('/super/container/grades')}
                            className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="btn btn-sm btn-success rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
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
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan Grade'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
