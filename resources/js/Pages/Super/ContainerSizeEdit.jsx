import React from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const SIZE_CATEGORY_OPTIONS = [
    { value: '20ft', label: '20ft' },
    { value: '21ft', label: '21ft' },
    { value: '40ft', label: '40ft' },
    { value: '41ft', label: '41ft' },
    { value: '45ft', label: '45ft' },
];

const BADGE_COLOR_OPTIONS = [
    { value: 'blue', label: 'Biru (Blue)' },
    { value: 'sky', label: 'Biru Langit (Sky)' },
    { value: 'cyan', label: 'Cyan' },
    { value: 'teal', label: 'Teal' },
    { value: 'emerald', label: 'Hijau (Emerald)' },
    { value: 'indigo', label: 'Indigo' },
    { value: 'purple', label: 'Ungu (Purple)' },
    { value: 'amber', label: 'Kuning (Amber)' },
    { value: 'orange', label: 'Oranye (Orange)' },
    { value: 'rose', label: 'Merah (Rose)' },
    { value: 'gray', label: 'Abu-abu (Default)' },
];

function buildSizeCode(name) {
    return String(name || '')
        .trim()
        .toUpperCase()
        .replace(/[^A-Z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '')
        .slice(0, 50);
}

export default function ContainerSizeEdit({
    title = 'Edit Ukuran Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    size = {},
}) {
    const form = useForm({
        name: size.name || '',
        code: size.code || '',
        size_category: size.size_category || '20ft',
        iso_type_code: size.iso_type_code || '',
        teus: size.teus ?? '1.00',
        badge_color: size.badge_color || 'blue',
        sort_order: size.sort_order ?? 0,
        is_active: size.is_active ? 1 : 0,
        length_ft: size.length_ft || '',
        width_ft: size.width_ft || '',
        height_ft: size.height_ft || '',
        external_dimensions: size.external_dimensions || '',
        internal_dimensions: size.internal_dimensions || '',
        door_opening: size.door_opening || '',
        max_gross_weight: size.max_gross_weight || '',
        tare_weight: size.tare_weight || '',
        tare_weight_ton: size.tare_weight_ton ?? '',
        max_payload: size.max_payload || '',
        cubic_capacity_cbm: size.cubic_capacity_cbm || '',
        cargo_suitability: size.cargo_suitability || '',
        handling_notes: size.handling_notes || '',
        description: size.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.put(`/super/container/sizes/${size.size_id}`, {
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
                            onClick={() => router.visit('/super/container/sizes')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Ukuran Kontainer"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-primary">Ukuran Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Edit Ukuran Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Perbarui master data ukuran, jenis, kode ISO, dan spesifikasi teknis kontainer.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(`/super/container/sizes/${size.size_id}`)}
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
                                <label htmlFor="name" className="form-label fs-xs fw-semibold">
                                    Nama Ukuran <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    type="text"
                                    required
                                    maxLength={100}
                                    autoComplete="off"
                                    value={form.data.name}
                                    onChange={(e) => {
                                        const value = e.target.value;
                                        form.setData((prev) => ({
                                            ...prev,
                                            name: value,
                                            code: buildSizeCode(value),
                                        }));
                                    }}
                                    placeholder="Contoh: 20ft General Purpose (Standard Dry)"
                                    className={`form-control form-control-sm py-2 ${form.errors.name ? 'is-invalid' : ''}`}
                                />
                                {form.errors.name && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.name}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="code" className="form-label fs-xs fw-semibold">
                                    Kode Ukuran <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="code"
                                    type="text"
                                    required
                                    maxLength={50}
                                    autoComplete="off"
                                    value={form.data.code}
                                    onChange={(e) => form.setData('code', e.target.value.toUpperCase())}
                                    placeholder="Contoh: 20_GP, 40_HC"
                                    className={`form-control form-control-sm py-2 font-monospace text-uppercase ${form.errors.code ? 'is-invalid' : ''}`}
                                />
                                <div className="form-text fs-2xs">
                                    Otomatis mengikuti Nama Ukuran (dapat disesuaikan bila perlu).
                                </div>
                                {form.errors.code && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.code}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="size_category" className="form-label fs-xs fw-semibold">
                                    Kategori Ukuran <span className="text-danger">*</span>
                                </label>
                                <select
                                    id="size_category"
                                    required
                                    value={form.data.size_category}
                                    onChange={(e) => form.setData('size_category', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${form.errors.size_category ? 'is-invalid' : ''}`}
                                >
                                    {SIZE_CATEGORY_OPTIONS.map((opt) => (
                                        <option key={opt.value} value={opt.value}>
                                            {opt.label}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.size_category && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.size_category}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="iso_type_code" className="form-label fs-xs fw-semibold">
                                    Kode ISO
                                </label>
                                <input
                                    id="iso_type_code"
                                    type="text"
                                    maxLength={50}
                                    autoComplete="off"
                                    value={form.data.iso_type_code}
                                    onChange={(e) => form.setData('iso_type_code', e.target.value)}
                                    placeholder="Contoh: 22G1 / 22GP"
                                    className={`form-control form-control-sm py-2 font-monospace ${form.errors.iso_type_code ? 'is-invalid' : ''}`}
                                />
                                {form.errors.iso_type_code && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.iso_type_code}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="teus" className="form-label fs-xs fw-semibold">
                                    Faktor TEUs <span className="text-danger">*</span>
                                </label>
                                <input
                                    id="teus"
                                    type="number"
                                    required
                                    step="0.01"
                                    min="0"
                                    max="99.99"
                                    value={form.data.teus}
                                    onChange={(e) => form.setData('teus', e.target.value)}
                                    placeholder="Contoh: 1.00 atau 2.00"
                                    className={`form-control form-control-sm py-2 ${form.errors.teus ? 'is-invalid' : ''}`}
                                />
                                {form.errors.teus && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.teus}</div>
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
                                    className={`form-select form-select-sm py-2 ${form.errors.badge_color ? 'is-invalid' : ''}`}
                                >
                                    {BADGE_COLOR_OPTIONS.map((opt) => (
                                        <option key={opt.value} value={opt.value}>
                                            {opt.label}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.badge_color && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.badge_color}</div>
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
                                    className={`form-control form-control-sm py-2 ${form.errors.sort_order ? 'is-invalid' : ''}`}
                                />
                                {form.errors.sort_order && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.sort_order}</div>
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
                                    className={`form-select form-select-sm py-2 ${form.errors.is_active ? 'is-invalid' : ''}`}
                                >
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                                {form.errors.is_active && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.is_active}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="length_ft" className="form-label fs-xs fw-semibold">
                                    Panjang (length_ft)
                                </label>
                                <input
                                    id="length_ft"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.length_ft}
                                    onChange={(e) => form.setData('length_ft', e.target.value)}
                                    placeholder="Contoh: 20 ft (6.06 m)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="width_ft" className="form-label fs-xs fw-semibold">
                                    Lebar (width_ft)
                                </label>
                                <input
                                    id="width_ft"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.width_ft}
                                    onChange={(e) => form.setData('width_ft', e.target.value)}
                                    placeholder="Contoh: 8 ft (2.44 m)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="height_ft" className="form-label fs-xs fw-semibold">
                                    Tinggi (height_ft)
                                </label>
                                <input
                                    id="height_ft"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.height_ft}
                                    onChange={(e) => form.setData('height_ft', e.target.value)}
                                    placeholder="Contoh: 8 ft 6 in (2.59 m)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="external_dimensions" className="form-label fs-xs fw-semibold">
                                    Dimensi Eksternal
                                </label>
                                <input
                                    id="external_dimensions"
                                    type="text"
                                    maxLength={150}
                                    value={form.data.external_dimensions}
                                    onChange={(e) => form.setData('external_dimensions', e.target.value)}
                                    placeholder="Contoh: 6.058 m (P) x 2.438 m (L) x 2.591 m (T)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="internal_dimensions" className="form-label fs-xs fw-semibold">
                                    Dimensi Internal
                                </label>
                                <input
                                    id="internal_dimensions"
                                    type="text"
                                    maxLength={150}
                                    value={form.data.internal_dimensions}
                                    onChange={(e) => form.setData('internal_dimensions', e.target.value)}
                                    placeholder="Contoh: 5.898 m (P) x 2.352 m (L) x 2.393 m (T)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="door_opening" className="form-label fs-xs fw-semibold">
                                    Bukaan Pintu
                                </label>
                                <input
                                    id="door_opening"
                                    type="text"
                                    maxLength={150}
                                    value={form.data.door_opening}
                                    onChange={(e) => form.setData('door_opening', e.target.value)}
                                    placeholder="Contoh: 2.340 m (Lebar) x 2.280 m (Tinggi)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="max_gross_weight" className="form-label fs-xs fw-semibold">
                                    Max Gross Weight
                                </label>
                                <input
                                    id="max_gross_weight"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.max_gross_weight}
                                    onChange={(e) => form.setData('max_gross_weight', e.target.value)}
                                    placeholder="Contoh: 30,480 kg (67,200 lbs)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="tare_weight" className="form-label fs-xs fw-semibold">
                                    Tare Weight
                                </label>
                                <input
                                    id="tare_weight"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.tare_weight}
                                    onChange={(e) => form.setData('tare_weight', e.target.value)}
                                    placeholder="Contoh: 2,400 kg (5,291 lbs)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="tare_weight_ton" className="form-label fs-xs fw-semibold">
                                    Tare Weight (Ton)
                                </label>
                                <input
                                    id="tare_weight_ton"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    value={form.data.tare_weight_ton}
                                    onChange={(e) => form.setData('tare_weight_ton', e.target.value)}
                                    placeholder="Contoh: 2.40"
                                    className={`form-control form-control-sm py-2 ${form.errors.tare_weight_ton ? 'is-invalid' : ''}`}
                                />
                                {form.errors.tare_weight_ton && (
                                    <div className="invalid-feedback d-block fs-2xs">{form.errors.tare_weight_ton}</div>
                                )}
                            </div>

                            <div className="col-12">
                                <label htmlFor="max_payload" className="form-label fs-xs fw-semibold">
                                    Max Payload
                                </label>
                                <input
                                    id="max_payload"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.max_payload}
                                    onChange={(e) => form.setData('max_payload', e.target.value)}
                                    placeholder="Contoh: 28,250 kg (62,284 lbs)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="cubic_capacity_cbm" className="form-label fs-xs fw-semibold">
                                    Kapasitas Kubik (CBM)
                                </label>
                                <input
                                    id="cubic_capacity_cbm"
                                    type="text"
                                    maxLength={50}
                                    value={form.data.cubic_capacity_cbm}
                                    onChange={(e) => form.setData('cubic_capacity_cbm', e.target.value)}
                                    placeholder="Contoh: 33.2 CBM (1,172 cu ft)"
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="cargo_suitability" className="form-label fs-xs fw-semibold">
                                    Kesesuaian Muatan
                                </label>
                                <textarea
                                    id="cargo_suitability"
                                    rows={2}
                                    value={form.data.cargo_suitability}
                                    onChange={(e) => form.setData('cargo_suitability', e.target.value)}
                                    placeholder="Jenis muatan yang sesuai untuk ukuran kontainer ini..."
                                    className="form-control form-control-sm py-2"
                                />
                            </div>

                            <div className="col-12">
                                <label htmlFor="handling_notes" className="form-label fs-xs fw-semibold">
                                    Catatan Penanganan
                                </label>
                                <textarea
                                    id="handling_notes"
                                    rows={2}
                                    value={form.data.handling_notes}
                                    onChange={(e) => form.setData('handling_notes', e.target.value)}
                                    placeholder="Catatan khusus handling atau penumpukan di yard..."
                                    className="form-control form-control-sm py-2"
                                />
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
                                    placeholder="Deskripsi singkat mengenai ukuran/jenis kontainer..."
                                    className="form-control form-control-sm py-2"
                                />
                            </div>
                        </div>
                    </div>

                    <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/sizes')}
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
