import React from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const BADGE_COLORS = {
    blue: { label: 'Biru (Blue)', className: 'bg-primary-subtle text-primary border border-primary-subtle' },
    sky: { label: 'Biru Langit (Sky)', className: 'bg-info-subtle text-info-emphasis border border-info-subtle' },
    cyan: { label: 'Cyan', className: 'bg-info-subtle text-info-emphasis border border-info-subtle' },
    teal: { label: 'Teal', className: 'bg-success-subtle text-success border border-success-subtle' },
    emerald: { label: 'Hijau (Emerald)', className: 'bg-success-subtle text-success border border-success-subtle' },
    indigo: { label: 'Indigo', className: 'surface-soft-indigo text-indigo border border-primary-subtle' },
    purple: { label: 'Ungu (Purple)', className: 'surface-soft-indigo text-indigo border border-primary-subtle' },
    amber: { label: 'Kuning (Amber)', className: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' },
    orange: { label: 'Oranye (Orange)', className: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' },
    rose: { label: 'Merah (Rose)', className: 'bg-danger-subtle text-danger border border-danger-subtle' },
    gray: { label: 'Abu-abu (Default)', className: 'bg-secondary-subtle text-secondary border border-secondary-subtle' },
};

export default function ContainerSizeShow({
    title = 'Detail Ukuran Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    size = {},
}) {
    const colorMeta = BADGE_COLORS[size.badge_color] || BADGE_COLORS.gray;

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
                            <h1 className="fs-4 fw-bold text-body mb-0">{size.code || size.name || 'Detail Ukuran Kontainer'}</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                {size.name || 'Informasi lengkap spesifikasi teknis ukuran kontainer.'}
                            </p>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 align-self-start align-self-sm-center">
                        <button
                            type="button"
                            onClick={() => router.visit(`/super/container/sizes/${size.size_id}/edit`)}
                            className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            <span>Edit Ukuran</span>
                        </button>
                    </div>
                </div>

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 p-md-4">
                    <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                        Detail Spesifikasi Ukuran Kontainer
                    </h2>

                    <div className="row g-3 fs-sm">
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode Ukuran</span>
                            <code className={`d-inline-block px-2 py-1 rounded-2 fs-xs fw-bold ${colorMeta.className}`}>
                                {size.code || '-'}
                            </code>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Ukuran</span>
                            <span className="d-block fw-bold text-body">{size.name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kategori Ukuran</span>
                            <span className="badge bg-body-tertiary text-body-secondary border">{size.size_category || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode ISO</span>
                            <span className="d-block font-monospace fw-semibold text-body">{size.iso_type_code || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Faktor TEUs</span>
                            <span className="d-block fw-bold text-body">{Number(size.teus || 0).toFixed(2)}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Warna Badge</span>
                            <span className={`badge rounded-pill px-2 py-1 fw-semibold ${colorMeta.className}`}>
                                {colorMeta.label}
                            </span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Status</span>
                            {size.is_active ? (
                                <span className="badge rounded-pill bg-success-subtle text-success d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold">
                                    <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} aria-hidden="true" />
                                    Aktif
                                </span>
                            ) : (
                                <span className="badge rounded-pill bg-secondary-subtle text-secondary d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold">
                                    <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} aria-hidden="true" />
                                    Nonaktif
                                </span>
                            )}
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Total Kontainer</span>
                            <Link
                                href={`/super/container/sizes/${size.size_id}/containers`}
                                className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                    size.containers_count > 0
                                        ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                        : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                }`}
                                title={`Lihat daftar kontainer ${size.code || ''}`}
                            >
                                {Number(size.containers_count || 0).toLocaleString('id-ID')} Unit
                            </Link>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Urutan</span>
                            <span className="d-block fw-semibold text-body">{size.sort_order ?? '-'}</span>
                        </div>

                        <div className="col-12">
                            <hr className="my-1 border-secondary-subtle" />
                        </div>

                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Panjang</span>
                            <span className="d-block text-body">{size.length_ft || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Lebar</span>
                            <span className="d-block text-body">{size.width_ft || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Tinggi</span>
                            <span className="d-block text-body">{size.height_ft || '-'}</span>
                        </div>
                        <div className="col-12 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Dimensi Eksternal</span>
                            <span className="d-block text-body">{size.external_dimensions || '-'}</span>
                        </div>
                        <div className="col-12 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Dimensi Internal</span>
                            <span className="d-block text-body">{size.internal_dimensions || '-'}</span>
                        </div>
                        <div className="col-12 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Bukaan Pintu</span>
                            <span className="d-block text-body">{size.door_opening || '-'}</span>
                        </div>

                        <div className="col-12">
                            <hr className="my-1 border-secondary-subtle" />
                        </div>

                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Max Gross Weight</span>
                            <span className="d-block text-body">{size.max_gross_weight || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Tare Weight</span>
                            <span className="d-block text-body">{size.tare_weight || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Tare Weight (Ton)</span>
                            <span className="d-block text-body">
                                {size.tare_weight_ton !== null && size.tare_weight_ton !== undefined
                                    ? `${Number(size.tare_weight_ton).toFixed(2)} ton`
                                    : '-'}
                            </span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-6">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Max Payload</span>
                            <span className="d-block text-body">{size.max_payload || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-6">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kapasitas Kubik (CBM)</span>
                            <span className="d-block text-body">{size.cubic_capacity_cbm || '-'}</span>
                        </div>

                        <div className="col-12">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kesesuaian Muatan</span>
                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs text-body">
                                {size.cargo_suitability || '-'}
                            </div>
                        </div>
                        <div className="col-12">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Catatan Penanganan</span>
                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs text-body">
                                {size.handling_notes || '-'}
                            </div>
                        </div>
                        <div className="col-12">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Deskripsi</span>
                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs text-body">
                                {size.description || '-'}
                            </div>
                        </div>

                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Dibuat</span>
                            <span className="d-block font-monospace fs-xs text-body">{size.created_at_label || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Diperbarui</span>
                            <span className="d-block font-monospace fs-xs text-body">{size.updated_at_label || '-'}</span>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
