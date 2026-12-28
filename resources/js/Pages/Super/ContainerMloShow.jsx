import React from 'react';
import { Link, router } from '@inertiajs/react';
import ReportLayout from '../../Components/ReportLayout';

export default function ContainerMloShow({
    title = 'Detail Kontainer MLO | Super Admin - Cipta Sinergi Sejahtera',
    item = {},
    layoutRole = 'super',
    canManage = true,
    backUrl = '/super/container/mlo',
    editBaseUrl = '/super/container/mlo',
    containersBaseUrl = '/super/container/mlo',
}) {
    return (
        <ReportLayout role={layoutRole} title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <button
                            type="button"
                            onClick={() => router.visit(backUrl)}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Kontainer MLO"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer MLO</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">{item.mlo_name || 'Detail Kontainer MLO'}</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Informasi lengkap data Main Line Operator (MLO) kontainer.
                            </p>
                        </div>
                    </div>

                    {canManage && (
                        <div className="d-flex align-items-center gap-2 align-self-start align-self-sm-center">
                            <button
                                type="button"
                                onClick={() => router.visit(`${editBaseUrl}/${item.mlo_id}/edit`)}
                                className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                            >
                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                <span>Edit MLO</span>
                            </button>
                        </div>
                    )}
                </div>

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 p-md-4">
                    <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                        Detail Data MLO
                    </h2>

                    <div className="row g-3 fs-sm">
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama MLO</span>
                            <span className="d-block fw-bold text-body">{item.mlo_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Kedua</span>
                            <span className="d-block fw-medium text-body">{item.mlo_second_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Slug</span>
                            <code className="d-inline-block px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle fs-xs fw-semibold text-body">
                                {item.mlo_slug || '-'}
                            </code>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Lengkap</span>
                            <span className="d-block fw-medium text-body">{item.mlo_full_name || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-4">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Total Kontainer</span>
                            <Link
                                href={`${containersBaseUrl}/${item.mlo_id}/containers`}
                                className={`badge rounded-pill fw-semibold px-2 py-1 text-decoration-none ${
                                    item.containers_count > 0
                                        ? 'bg-primary-subtle text-primary border border-primary-subtle'
                                        : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                }`}
                                title={`Lihat daftar kontainer ${item.mlo_name || ''}`}
                            >
                                {Number(item.containers_count || 0).toLocaleString('id-ID')} Unit
                            </Link>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-2">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Dibuat</span>
                            <span className="d-block font-monospace fs-xs text-body">{item.created_at_label || '-'}</span>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-2">
                            <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">Diperbarui</span>
                            <span className="d-block font-monospace fs-xs text-body">{item.updated_at_label || '-'}</span>
                        </div>
                    </div>
                </div>
            </div>
        </ReportLayout>
    );
}
