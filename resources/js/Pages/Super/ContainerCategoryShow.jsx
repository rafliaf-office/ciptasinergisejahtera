import React from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const BADGE_COLORS = {
    blue: { label: 'Biru (Blue)', className: 'bg-primary-subtle text-primary border border-primary-subtle' },
    emerald: { label: 'Hijau (Emerald)', className: 'bg-success-subtle text-success border border-success-subtle' },
    indigo: { label: 'Ungu / Indigo', className: 'surface-soft-indigo text-indigo border border-primary-subtle' },
    amber: { label: 'Kuning (Amber)', className: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' },
    rose: { label: 'Merah (Rose)', className: 'bg-danger-subtle text-danger border border-danger-subtle' },
    gray: { label: 'Abu-abu (Default)', className: 'bg-secondary-subtle text-secondary border border-secondary-subtle' },
};

export default function ContainerCategoryShow({
    title = 'Detail Kategori Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    category = {},
}) {
    const colorMeta = BADGE_COLORS[category.color] || BADGE_COLORS.gray;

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
                            <h1 className="fs-4 fw-bold text-body mb-0">
                                {category.container_category_name || category.code || 'Detail Kategori Kontainer'}
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Informasi lengkap kategori peruntukan dan kepemilikan kontainer depo.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 align-self-start align-self-sm-center">
                        <button
                            type="button"
                            onClick={() => router.visit(`/super/container/categories/${category.category_id}/edit`)}
                            className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            <span>Edit Kategori</span>
                        </button>
                    </div>
                </div>

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 p-md-4">
                    <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                        Detail Data Kategori
                    </h2>

                    <div className="row g-3 fs-sm">
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode Kategori</span>
                            <code className={`d-inline-block px-2 py-1 rounded-2 fs-xs fw-bold ${colorMeta.className}`}>
                                {category.container_category_code || category.code || '-'}
                            </code>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Kategori</span>
                            <span className="d-block fw-bold text-body">{category.container_category_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Kedua Kategori</span>
                            <span className="d-block fw-medium text-body">{category.container_category_second_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Slug</span>
                            <code className="d-inline-block px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle fs-xs fw-semibold text-body">
                                {category.container_category_slug || '-'}
                            </code>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Pelanggan</span>
                            <span className="d-block fw-medium text-body">{category.customer_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Tipe</span>
                            <span className="badge bg-body-tertiary text-body-secondary border text-uppercase">
                                {category.container_category_type || category.type || 'general'}
                            </span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Warna Badge</span>
                            <span className={`badge rounded-pill px-2 py-1 fw-semibold ${colorMeta.className}`}>
                                {colorMeta.label}
                            </span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Status</span>
                            {category.is_active ? (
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
                                href={`/super/container/categories/${category.category_id}/containers`}
                                className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                    category.containers_count > 0
                                        ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                        : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                }`}
                                title={`Lihat daftar kontainer ${category.container_category_name || category.code || ''}`}
                            >
                                {Number(category.containers_count || 0).toLocaleString('id-ID')} Unit
                            </Link>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Urutan</span>
                            <span className="d-block fw-semibold text-body">{category.sort_order ?? '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Dibuat</span>
                            <span className="d-block font-monospace fs-xs text-body">{category.created_at_label || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Diperbarui</span>
                            <span className="d-block font-monospace fs-xs text-body">{category.updated_at_label || '-'}</span>
                        </div>
                        <div className="col-12">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Deskripsi</span>
                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs text-body">
                                {category.description || '-'}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
