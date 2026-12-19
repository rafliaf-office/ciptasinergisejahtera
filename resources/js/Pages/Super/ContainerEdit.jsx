import React, { useMemo } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const STATUS_OPTIONS = [
    { value: 'Available', label: 'Available (Tersedia di Yard)', cy: 'active', condition: 'available' },
    { value: 'Full / Loaded', label: 'Full / Loaded (Stuffing)', cy: 'active', condition: 'stuffing' },
    { value: 'Empty', label: 'Empty (Stripping / Kosong)', cy: 'active', condition: 'stripping' },
    { value: 'Depot Out', label: 'Depot Out (Keluar / Tidak Aktif)', cy: 'inactive', condition: 'depot out' },
    { value: 'Under Repair', label: 'Under Repair (Perbaikan)', cy: 'active', condition: 'available' },
];

export default function ContainerEdit({
    title = 'Edit Kontainer | Super Admin',
    container = {},
    sizes = [],
    categories = [],
    grades = [],
    ownerships = [],
    customersList = [],
    updateUrl = '',
    detailUrl = '/super/container',
    backUrl = '/super/container',
}) {
    const form = useForm({
        container_number: container.container_number || '',
        container_size_id: container.container_size_id ? String(container.container_size_id) : '',
        size: container.type_code || container.size || '20_GP',
        customer_id: container.customer_id ? String(container.customer_id) : '',
        container_ownership_id: container.container_ownership_id ? String(container.container_ownership_id) : '',
        ownership: container.ownership_name || container.ownership || '',
        container_category_id: container.container_category_id ? String(container.container_category_id) : '',
        kepemilikan: container.category_name || container.kepemilikan || '',
        container_grade_id: container.container_grade_id ? String(container.container_grade_id) : '',
        grade: container.container_grade_name || container.grade || '',
        status: container.status || 'Available',
        condition: container.condition || 'available',
        cy: String(container.cy || 'active').toLowerCase(),
        yard: container.yard || container.depot || '',
        block: container.block || container.blok || '',
        slot: container.slot || '',
        row: container.row || '',
        tier: container.tier || '',
        note: container.note || container.deskripsi || '',
        return_url: detailUrl,
    });

    const selectedCustomer = useMemo(() => {
        return customersList.find((c) => String(c.id || c.customer_id) === String(form.data.customer_id));
    }, [customersList, form.data.customer_id]);

    const selectedSize = useMemo(() => {
        return sizes.find((s) => String(s.container_size_id) === String(form.data.container_size_id));
    }, [sizes, form.data.container_size_id]);

    const selectedCategory = useMemo(() => {
        return categories.find((c) => String(c.container_category_id) === String(form.data.container_category_id));
    }, [categories, form.data.container_category_id]);

    const selectedGrade = useMemo(() => {
        return grades.find((g) => String(g.container_grade_id) === String(form.data.container_grade_id));
    }, [grades, form.data.container_grade_id]);

    const selectedOwnership = useMemo(() => {
        return ownerships.find((o) => String(o.container_ownership_id) === String(form.data.container_ownership_id));
    }, [ownerships, form.data.container_ownership_id]);

    const handleStatusChange = (nextStatus) => {
        const meta = STATUS_OPTIONS.find((s) => s.value === nextStatus);
        form.setData((prev) => ({
            ...prev,
            status: nextStatus,
            cy: meta ? meta.cy : prev.cy,
            condition: meta ? meta.condition : prev.condition,
        }));
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        form.put(updateUrl, {
            preserveScroll: true,
        });
    };

    const liveLocation = [form.data.block, form.data.slot, form.data.row, form.data.tier]
        .filter((v) => String(v || '').trim() !== '')
        .join(' / ') || '-';

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* 1. Breadcrumb & Realtime Action Buttons */}
                <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div>
                        <div className="d-flex align-items-center gap-2 fs-xs text-body-secondary mb-1 flex-wrap">
                            <span>Data Master</span>
                            <span className="opacity-50">/</span>
                            <Link href={backUrl} className="text-decoration-none text-indigo fw-medium">
                                Kontainer
                            </Link>
                            <span className="opacity-50">/</span>
                            <Link href={detailUrl} className="text-decoration-none text-indigo fw-medium">
                                Detil
                            </Link>
                            <span className="opacity-50">/</span>
                            <span className="fw-semibold text-body">Edit</span>
                        </div>
                        <h1 className="fs-3 fw-bold text-body mb-0 d-flex align-items-center gap-2 flex-wrap">
                            <span>Edit Kontainer:</span>
                            <span className="font-monospace text-indigo">
                                {form.data.container_number || '-'}
                            </span>
                            {form.isDirty && (
                                <span className="badge surface-soft-amber text-warning border border-warning-subtle fs-2xs">
                                    Belum Disimpan
                                </span>
                            )}
                        </h1>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => window.goBackRealtime(backUrl)}
                            className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-arrow-left fs-2xs"></i>
                            <span>Kembali</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit(detailUrl)}
                            className="btn btn-sm surface-soft-indigo text-indigo border border-primary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-eye fs-2xs"></i>
                            <span>Lihat Detil</span>
                        </button>
                        {form.isDirty && (
                            <button
                                type="button"
                                onClick={() => form.reset()}
                                className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                            >
                                <i className="fa-solid fa-rotate-left fs-2xs"></i>
                                <span>Reset</span>
                            </button>
                        )}
                        <button
                            type="button"
                            disabled={form.processing}
                            onClick={handleSubmit}
                            className="btn btn-sm btn-indigo text-white rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            {form.processing ? (
                                <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            ) : (
                                <i className="fa-solid fa-floppy-disk fs-2xs"></i>
                            )}
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                        </button>
                    </div>
                </div>

                {/* 2. Realtime Live Preview Strip */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                    <div className="d-flex align-items-center justify-content-between mb-2">
                        <span className="fs-2xs fw-bold text-uppercase text-indigo">
                            <i className="fa-solid fa-bolt me-1"></i>
                            Preview Realtime
                        </span>
                        <span className={`badge fs-2xs ${form.data.cy === 'active' ? 'surface-soft-emerald text-success border border-success-subtle' : 'surface-soft-indigo text-indigo border border-primary-subtle'}`}>
                            CY: {form.data.cy.toUpperCase()} • {form.data.status}
                        </span>
                    </div>
                    <div className="row g-2 fs-xs">
                        <div className="col-6 col-md-2">
                            <div className="text-body-secondary fs-2xs">No. Kontainer</div>
                            <div className="fw-bold font-monospace text-body">{form.data.container_number || '-'}</div>
                        </div>
                        <div className="col-6 col-md-2">
                            <div className="text-body-secondary fs-2xs">Tipe / Size</div>
                            <div className="fw-bold font-monospace text-body">
                                {selectedSize?.code || form.data.size || '-'}
                            </div>
                        </div>
                        <div className="col-6 col-md-2">
                            <div className="text-body-secondary fs-2xs">Customer</div>
                            <div className="fw-semibold text-body text-truncate">
                                {selectedCustomer?.name || container.customer || '-'}
                            </div>
                        </div>
                        <div className="col-6 col-md-2">
                            <div className="text-body-secondary fs-2xs">Ownership / Kepemilikan</div>
                            <div className="fw-semibold text-body text-truncate">
                                {selectedOwnership?.ownership_name || form.data.ownership || '-'} /{' '}
                                {selectedCategory?.container_category_name || form.data.kepemilikan || '-'}
                            </div>
                        </div>
                        <div className="col-6 col-md-2">
                            <div className="text-body-secondary fs-2xs">Nilai / Grade</div>
                            <div className="fw-semibold text-primary">
                                {selectedGrade?.container_grade_name || selectedGrade?.name || form.data.grade || '-'}
                            </div>
                        </div>
                        <div className="col-6 col-md-2">
                            <div className="text-body-secondary fs-2xs">Lokasi Yard</div>
                            <div className="fw-bold font-monospace text-body">{liveLocation}</div>
                        </div>
                    </div>
                </div>

                {/* 3. Main Edit Form */}
                <form onSubmit={handleSubmit} className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 p-md-4 bs-stack-4">
                        {/* Section A: Identitas & Master Detail */}
                        <div>
                            <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                                1. Identitas &amp; Atribut Master Kontainer
                            </h2>
                            <div className="row g-3">
                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        No. Kontainer <span className="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={form.data.container_number}
                                        onChange={(e) => form.setData('container_number', e.target.value.toUpperCase())}
                                        className={`form-control font-monospace ${form.errors.container_number ? 'is-invalid' : ''}`}
                                    />
                                    {form.errors.container_number && (
                                        <div className="invalid-feedback d-block fs-2xs">{form.errors.container_number}</div>
                                    )}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Kode Tipe / Ukuran Kontainer
                                    </label>
                                    <select
                                        value={form.data.container_size_id}
                                        onChange={(e) => {
                                            const val = e.target.value;
                                            const sz = sizes.find((s) => String(s.container_size_id) === String(val));
                                            form.setData((prev) => ({
                                                ...prev,
                                                container_size_id: val,
                                                size: sz ? sz.code : prev.size,
                                            }));
                                        }}
                                        className="form-select"
                                    >
                                        <option value="">-- Pilih Ukuran --</option>
                                        {sizes.map((s) => (
                                            <option key={s.container_size_id} value={s.container_size_id}>
                                                {s.code} {s.name ? `- ${s.name}` : ''}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Customer</label>
                                    <select
                                        value={form.data.customer_id}
                                        onChange={(e) => form.setData('customer_id', e.target.value)}
                                        className="form-select"
                                    >
                                        <option value="">-- Pilih Customer --</option>
                                        {customersList.map((c) => (
                                            <option key={c.id || c.customer_id} value={c.id || c.customer_id}>
                                                {c.name} {c.short_name ? `(${c.short_name})` : ''}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Ownership</label>
                                    <select
                                        value={form.data.container_ownership_id}
                                        onChange={(e) => {
                                            const val = e.target.value;
                                            const ow = ownerships.find((o) => String(o.container_ownership_id) === String(val));
                                            form.setData((prev) => ({
                                                ...prev,
                                                container_ownership_id: val,
                                                ownership: ow ? ow.ownership_name : prev.ownership,
                                            }));
                                        }}
                                        className="form-select"
                                    >
                                        <option value="">-- Pilih Ownership --</option>
                                        {ownerships.map((o) => (
                                            <option key={o.container_ownership_id} value={o.container_ownership_id}>
                                                {o.ownership_name}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Kepemilikan / Kategori</label>
                                    <select
                                        value={form.data.container_category_id}
                                        onChange={(e) => {
                                            const val = e.target.value;
                                            const cat = categories.find((c) => String(c.container_category_id) === String(val));
                                            form.setData((prev) => ({
                                                ...prev,
                                                container_category_id: val,
                                                kepemilikan: cat ? cat.container_category_name : prev.kepemilikan,
                                            }));
                                        }}
                                        className="form-select"
                                    >
                                        <option value="">-- Pilih Kategori --</option>
                                        {categories.map((c) => (
                                            <option key={c.container_category_id} value={c.container_category_id}>
                                                {c.container_category_name} ({c.container_category_code})
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Nilai / Grade</label>
                                    <select
                                        value={form.data.container_grade_id}
                                        onChange={(e) => {
                                            const val = e.target.value;
                                            const gr = grades.find((g) => String(g.container_grade_id) === String(val));
                                            form.setData((prev) => ({
                                                ...prev,
                                                container_grade_id: val,
                                                grade: gr ? (gr.container_grade_name || gr.name) : prev.grade,
                                            }));
                                        }}
                                        className="form-select"
                                    >
                                        <option value="">-- Pilih Nilai / Grade --</option>
                                        {grades.map((g) => (
                                            <option key={g.container_grade_id} value={g.container_grade_id}>
                                                {g.container_grade_name || g.name}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>

                        {/* Section B: Status & Lokasi Yard */}
                        <div>
                            <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                                2. Status Operasional &amp; Lokasi Yard
                            </h2>
                            <div className="row g-3">
                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Status Kontainer <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        required
                                        value={form.data.status}
                                        onChange={(e) => handleStatusChange(e.target.value)}
                                        className="form-select"
                                    >
                                        {STATUS_OPTIONS.map((opt) => (
                                            <option key={opt.value} value={opt.value}>
                                                {opt.label}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Status CY</label>
                                    <select
                                        value={form.data.cy}
                                        onChange={(e) => form.setData('cy', e.target.value)}
                                        className="form-select"
                                    >
                                        <option value="active">Active (Di Dalam Yard)</option>
                                        <option value="inactive">Inactive (Sudah Keluar / Out)</option>
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Depot / Yard</label>
                                    <input
                                        type="text"
                                        value={form.data.yard}
                                        onChange={(e) => form.setData('yard', e.target.value)}
                                        className="form-control"
                                    />
                                </div>

                                <div className="col-6 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">Blok</label>
                                    <input
                                        type="text"
                                        value={form.data.block}
                                        onChange={(e) => form.setData('block', e.target.value.toUpperCase())}
                                        placeholder="Contoh: A"
                                        className="form-control font-monospace"
                                    />
                                </div>

                                <div className="col-6 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">Slot</label>
                                    <input
                                        type="text"
                                        value={form.data.slot}
                                        onChange={(e) => form.setData('slot', e.target.value)}
                                        placeholder="1"
                                        className="form-control font-monospace"
                                    />
                                </div>

                                <div className="col-6 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">Row</label>
                                    <input
                                        type="text"
                                        value={form.data.row}
                                        onChange={(e) => form.setData('row', e.target.value)}
                                        placeholder="1"
                                        className="form-control font-monospace"
                                    />
                                </div>

                                <div className="col-6 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">Tier</label>
                                    <input
                                        type="text"
                                        value={form.data.tier}
                                        onChange={(e) => form.setData('tier', e.target.value)}
                                        placeholder="1"
                                        className="form-control font-monospace"
                                    />
                                </div>

                                <div className="col-12">
                                    <label className="form-label fs-xs fw-semibold">Catatan / Keterangan</label>
                                    <textarea
                                        rows={2}
                                        value={form.data.note}
                                        onChange={(e) => form.setData('note', e.target.value)}
                                        placeholder="Catatan tambahan kondisi atau keterangan kontainer..."
                                        className="form-control"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Footer Action Buttons */}
                    <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span className="fs-2xs text-body-secondary">
                            {form.isDirty ? 'Ada perubahan yang belum disimpan.' : 'Semua data sudah tersinkronisasi.'}
                        </span>
                        <div className="d-flex align-items-center gap-2">
                            <Link
                                href={detailUrl}
                                className="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                disabled={form.processing}
                                className="btn btn-sm btn-indigo text-white rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                            >
                                {form.processing && (
                                    <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                )}
                                <span>{form.processing ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
