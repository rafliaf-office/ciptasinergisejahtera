import React from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const BADGE_COLORS = {
    emerald: { label: 'Hijau (Emerald / Grade A)', className: 'bg-success-subtle text-success border border-success-subtle' },
    blue: { label: 'Biru (Blue / Grade A Biasa)', className: 'bg-primary-subtle text-primary border border-primary-subtle' },
    amber: { label: 'Kuning (Amber / Grade B)', className: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' },
    rose: { label: 'Merah (Rose / Grade C)', className: 'bg-danger-subtle text-danger border border-danger-subtle' },
    gray: { label: 'Abu-abu (Default)', className: 'bg-secondary-subtle text-secondary border border-secondary-subtle' },
};

export default function ContainerGradeShow({
    title = 'Detail Grade Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    grade = {},
}) {
    const colorMeta = BADGE_COLORS[grade.badge_color] || BADGE_COLORS.gray;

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
                            <h1 className="fs-4 fw-bold text-body mb-0">{grade.name || grade.code || 'Detail Grade Kontainer'}</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Informasi lengkap standar grade kelayakan fisik dan rekomendasi muatan kontainer.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 align-self-start align-self-sm-center">
                        <button
                            type="button"
                            onClick={() => router.visit(`/super/container/grades/${grade.grade_id}/edit`)}
                            className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            <span>Edit Grade</span>
                        </button>
                    </div>
                </div>

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 p-md-4">
                    <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                        Detail Data Grade
                    </h2>

                    <div className="row g-3 fs-sm">
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode Grade</span>
                            <code className="d-inline-block px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle fs-xs fw-bold text-success">
                                {grade.container_grade_code || grade.code || '-'}
                            </code>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Grade</span>
                            <span className="d-block fw-bold text-body">{grade.container_grade_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Kedua Grade</span>
                            <span className="d-block fw-medium text-body">{grade.container_grade_second_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Slug</span>
                            <code className="d-inline-block px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle fs-xs fw-semibold text-body">
                                {grade.container_grade_slug || '-'}
                            </code>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Pelanggan</span>
                            <span className="d-block fw-medium text-body">{grade.customer_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Warna Badge</span>
                            <span className={`badge rounded-pill px-2 py-1 fw-semibold ${colorMeta.className}`}>
                                {colorMeta.label}
                            </span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Status</span>
                            {grade.is_active ? (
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
                                href={`/super/container/grades/${grade.grade_id}/containers`}
                                className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                    grade.containers_count > 0
                                        ? 'bg-success-subtle text-success border border-success-subtle'
                                        : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                }`}
                                title={`Lihat daftar kontainer ${grade.name || grade.code || ''}`}
                            >
                                {Number(grade.containers_count || 0).toLocaleString('id-ID')} Unit
                            </Link>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Urutan</span>
                            <span className="d-block fw-semibold text-body">{grade.sort_order ?? '-'}</span>
                        </div>
                        <div className="col-12 col-lg-6">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Kriteria Fisik</span>
                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs text-body">
                                {grade.criteria || '-'}
                            </div>
                        </div>
                        <div className="col-12 col-lg-6">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Deskripsi &amp; Rekomendasi Muatan</span>
                            <div className="p-2 px-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs text-body">
                                {grade.description || '-'}
                            </div>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Dibuat</span>
                            <span className="d-block font-monospace fs-xs text-body">{grade.created_at_label || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-3">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Diperbarui</span>
                            <span className="d-block font-monospace fs-xs text-body">{grade.updated_at_label || '-'}</span>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
