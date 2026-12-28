import React from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const GRADE_OPTIONS = ['A', 'B', 'C'];

function parseGradeTokens(str) {
    return String(str || '')
        .split(',')
        .map((s) => s.trim().toUpperCase())
        .filter(Boolean);
}

export default function KomoditiEdit({
    title = 'Edit Komoditi | Super Admin - Cipta Sinergi Sejahtera',
    komoditi = {},
    customers = [],
    commodityTypes = [],
    grades = [],
}) {
    const form = useForm({
        customer_id: komoditi.customer_id ? String(komoditi.customer_id) : '',
        kode: komoditi.kode || '',
        nama: komoditi.nama || '',
        commodity_type_id: komoditi.commodity_type_id ? String(komoditi.commodity_type_id) : '',
        container_grade_id: komoditi.container_grade_id ? String(komoditi.container_grade_id) : '',
        keterangan: komoditi.keterangan || '',
        is_active: komoditi.is_active !== false,
    });

    const toggleGradeToken = (code) => {
        const current = parseGradeTokens(form.data.keterangan);
        const set = new Set(current);
        if (set.has(code)) {
            set.delete(code);
        } else {
            set.add(code);
        }
        const ordered = GRADE_OPTIONS.filter((g) => set.has(g)).concat(
            Array.from(set).filter((g) => !GRADE_OPTIONS.includes(g))
        );
        form.setData('keterangan', ordered.join(', '));
    };

    const activeTokens = new Set(parseGradeTokens(form.data.keterangan));

    const handleSubmit = (e) => {
        e.preventDefault();
        form.put(`/super/master-data/komoditi/${komoditi.id}`, {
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
                            onClick={() => router.visit('/super/master-data/komoditi')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Data Komoditi"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Master Data • Komoditi
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">
                                Edit Komoditi{komoditi.nama ? ` — ${komoditi.nama}` : ''}
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Perbarui data master komoditi di database depo.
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
                            <div className="col-12 col-md-6">
                                <label htmlFor="customer_id" className="form-label fs-xs fw-semibold">
                                    Customer / Pelanggan
                                </label>
                                <select
                                    id="customer_id"
                                    value={form.data.customer_id}
                                    onChange={(e) => form.setData('customer_id', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${form.errors.customer_id ? 'is-invalid' : ''}`}
                                >
                                    <option value="">— Opsional (Semua Customer) —</option>
                                    {customers.map((c) => (
                                        <option key={c.id} value={String(c.id)}>
                                            {c.name}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.customer_id && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.customer_id}</div>
                                )}
                            </div>

                            <div className="col-12 col-md-6">
                                <label htmlFor="kode" className="form-label fs-xs fw-semibold">
                                    Kode Komoditi
                                </label>
                                <input
                                    id="kode"
                                    type="text"
                                    autoComplete="off"
                                    value={form.data.kode}
                                    onChange={(e) => form.setData('kode', e.target.value.toUpperCase())}
                                    placeholder="Contoh: CMD-KARDUS"
                                    className={`form-control form-control-sm py-2 font-monospace ${form.errors.kode ? 'is-invalid' : ''}`}
                                />
                                {form.errors.kode && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.kode}</div>
                                )}
                            </div>

                            <div className="col-12 col-md-6">
                                <label htmlFor="nama" className="form-label fs-xs fw-semibold">
                                    Nama Komoditi <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="nama"
                                    type="text"
                                    required
                                    autoComplete="off"
                                    value={form.data.nama}
                                    onChange={(e) => form.setData('nama', e.target.value)}
                                    placeholder="Contoh: General Cargo"
                                    className={`form-control form-control-sm py-2 ${form.errors.nama ? 'is-invalid' : ''}`}
                                />
                                {form.errors.nama && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.nama}</div>
                                )}
                            </div>

                            <div className="col-12 col-md-3">
                                <label htmlFor="commodity_type_id" className="form-label fs-xs fw-semibold">
                                    Tipe Komoditi
                                </label>
                                <select
                                    id="commodity_type_id"
                                    value={form.data.commodity_type_id}
                                    onChange={(e) => form.setData('commodity_type_id', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${form.errors.commodity_type_id ? 'is-invalid' : ''}`}
                                >
                                    {commodityTypes.map((ct) => (
                                        <option key={ct.id} value={String(ct.id)}>
                                            {ct.name}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.commodity_type_id && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.commodity_type_id}</div>
                                )}
                            </div>

                            <div className="col-12 col-md-3">
                                <label htmlFor="container_grade_id" className="form-label fs-xs fw-semibold">
                                    Grade Utama
                                </label>
                                <select
                                    id="container_grade_id"
                                    value={form.data.container_grade_id}
                                    onChange={(e) => form.setData('container_grade_id', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${form.errors.container_grade_id ? 'is-invalid' : ''}`}
                                >
                                    {grades.map((g) => (
                                        <option key={g.id} value={String(g.id)}>
                                            {g.name}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.container_grade_id && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.container_grade_id}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="keterangan" className="form-label fs-xs fw-semibold">
                                    Keterangan / Grade Diizinkan
                                </label>
                                <div className="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    {GRADE_OPTIONS.map((g) => {
                                        const selected = activeTokens.has(g);
                                        const variant =
                                            g === 'A'
                                                ? 'badge-komoditi-grade-a'
                                                : g === 'B'
                                                  ? 'badge-komoditi-grade-b'
                                                  : 'badge-komoditi-grade-c';
                                        return (
                                            <button
                                                key={g}
                                                type="button"
                                                onClick={() => toggleGradeToken(g)}
                                                className={`badge-komoditi-grade ${variant}`}
                                                style={{
                                                    opacity: selected ? 1 : 0.45,
                                                    cursor: 'pointer',
                                                    boxShadow: selected ? '0 0 0 2px rgba(79,70,229,0.2)' : 'none',
                                                }}
                                                title={`Toggle grade ${g}`}
                                            >
                                                {g}
                                            </button>
                                        );
                                    })}
                                    <span className="fs-2xs text-body-secondary">
                                        Klik A / B / C untuk memilih cepat, atau ketik manual di bawah.
                                    </span>
                                </div>
                                <input
                                    id="keterangan"
                                    type="text"
                                    value={form.data.keterangan}
                                    onChange={(e) => form.setData('keterangan', e.target.value)}
                                    placeholder="Contoh: A, B atau catatan tambahan (opsional)"
                                    className={`form-control form-control-sm py-2 ${form.errors.keterangan ? 'is-invalid' : ''}`}
                                />
                                {form.errors.keterangan && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.keterangan}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <div className="form-check">
                                    <input
                                        id="komoditi-is-active"
                                        type="checkbox"
                                        checked={Boolean(form.data.is_active)}
                                        onChange={(e) => form.setData('is_active', e.target.checked)}
                                        className="form-check-input"
                                    />
                                    <label htmlFor="komoditi-is-active" className="form-check-label fs-xs fw-medium">
                                        Status Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="px-3 px-md-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap justify-content-end gap-2">
                        <button
                            type="button"
                            disabled={form.processing}
                            onClick={() => router.visit('/super/master-data/komoditi')}
                            className="btn bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="btn btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className={`fa-solid ${form.processing ? 'fa-spinner fa-spin' : 'fa-floppy-disk'}`} aria-hidden="true"></i>
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
