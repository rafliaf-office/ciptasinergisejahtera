import React from 'react';
import { Link, router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function getMovementBadgeClass(movementType) {
    const mov = String(movementType || '').toLowerCase();
    if (mov.includes('relokasi')) {
        return 'bg-info-subtle text-info-emphasis border border-info-subtle';
    }
    if (mov.includes('del')) {
        return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
    }
    return 'bg-success-subtle text-success border border-success-subtle';
}

export default function ContainerDamageShow({
    title = 'Detail Damage Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    item = {},
}) {
    const loloUrl =
        item.lolo_detail_url ||
        (item.container_lolo_id ? `/super/transaction/lolo/${item.container_lolo_id}` : null);

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/damage')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Damage Kontainer"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Damage Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Detail Damage Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                <span className="font-monospace fw-semibold text-danger">
                                    #DMG-{item.container_damage_id}
                                </span>{' '}
                                •{' '}
                                <span className="font-monospace text-body">
                                    {item.container_number || '-'}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-sm-center">
                        {loloUrl && (
                            <button
                                type="button"
                                onClick={() => router.visit(loloUrl)}
                                className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                            >
                                <i className="fa-solid fa-file-lines" aria-hidden="true"></i>
                                <span>Lihat Transaksi LOLO</span>
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={() => router.visit(`/super/container/damage/${item.container_damage_id}/edit`)}
                            className="btn btn-sm bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            <span>Edit Damage</span>
                        </button>
                    </div>
                </div>

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 p-md-4">
                        <h2 className="fs-6 fw-bold text-body mb-3 pb-2 border-bottom border-secondary-subtle">
                            Detail Data Damage Kontainer
                        </h2>

                        <div className="row g-3 fs-sm">
                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        ID Damage
                                    </span>
                                    <span className="d-block font-monospace fw-bold text-danger">
                                        #DMG-{item.container_damage_id}
                                    </span>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        No. Kontainer
                                    </span>
                                    {item.container_detail_url ? (
                                        <Link
                                            href={item.container_detail_url}
                                            className="d-inline-block font-monospace fw-bold text-primary text-decoration-none"
                                        >
                                            {item.container_number || '-'}
                                        </Link>
                                    ) : (
                                        <span className="d-block font-monospace fw-bold text-body">
                                            {item.container_number || '-'}
                                        </span>
                                    )}
                                    <div className="d-flex flex-wrap gap-1 mt-1">
                                        <span className="badge rounded-pill bg-secondary-subtle text-body border border-secondary-subtle fs-2xs font-monospace">
                                            {item.size_code || '-'}
                                        </span>
                                        {item.grade_name && item.grade_name !== '-' && (
                                            <span className="badge rounded-pill bg-secondary-subtle text-body-secondary border border-secondary-subtle fs-2xs">
                                                Grade: {item.grade_name}
                                            </span>
                                        )}
                                        {item.category_name && item.category_name !== '-' && (
                                            <span className="badge rounded-pill bg-secondary-subtle text-body-secondary border border-secondary-subtle fs-2xs">
                                                {item.category_name}
                                            </span>
                                        )}
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Customer
                                    </span>
                                    <span className="d-block fw-semibold text-body">
                                        {item.customer_name || '-'}
                                    </span>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Transaksi LOLO
                                    </span>
                                    <div className="d-flex flex-wrap align-items-center gap-2">
                                        {loloUrl ? (
                                            <Link
                                                href={loloUrl}
                                                className="badge rounded-2 bg-body text-primary border border-primary-subtle font-monospace text-decoration-none px-2 py-1"
                                            >
                                                LOLO #{item.container_lolo_id}
                                            </Link>
                                        ) : (
                                            <span className="font-monospace fw-bold text-body">
                                                LOLO #{item.container_lolo_id}
                                            </span>
                                        )}
                                        <span
                                            className={`badge rounded-pill fw-semibold fs-2xs ${getMovementBadgeClass(
                                                item.movement_type
                                            )}`}
                                        >
                                            {item.movement_type || '-'}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Tanggal &amp; Shift
                                    </span>
                                    <span className="d-block fw-medium text-body">
                                        {item.tanggal_shift || '-'} • {item.shift || '-'}
                                    </span>
                                    <span className="d-block fs-2xs text-body-secondary mt-1">
                                        Jam In/Out: {item.jam_in_out || '-'}
                                    </span>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Status &amp; Kondisi
                                    </span>
                                    <span className="d-block fw-medium text-body">
                                        {item.status || '-'}
                                    </span>
                                    <span className="d-block fs-2xs text-body-secondary mt-1">
                                        Kondisi: {item.condition || '-'}
                                    </span>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        No. RO / No. DO
                                    </span>
                                    <div className="fs-xs text-body">
                                        <div>
                                            <span className="text-body-secondary">RO:</span>{' '}
                                            <strong className="font-monospace">{item.ro_number || '-'}</strong>
                                        </div>
                                        <div>
                                            <span className="text-body-secondary">DO:</span>{' '}
                                            <strong className="font-monospace">{item.do_number || '-'}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Vessel &amp; No. Polisi
                                    </span>
                                    <div className="fs-xs text-body">
                                        <div>
                                            <span className="text-body-secondary">Vessel:</span>{' '}
                                            <strong>{item.vessel || '-'}</strong>
                                        </div>
                                        <div>
                                            <span className="text-body-secondary">Nopol:</span>{' '}
                                            <strong className="font-monospace">{item.nomor_polisi || '-'}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Dicatat Pada
                                    </span>
                                    <span className="d-block font-monospace fs-xs fw-medium text-body">
                                        {item.created_at || '-'}
                                    </span>
                                </div>
                            </div>

                            <div className="col-12">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                    <span className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                        Keterangan
                                    </span>
                                    <p className="mb-0 fs-xs text-body">
                                        {item.keterangan || 'Tidak ada keterangan tambahan.'}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-start">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/damage')}
                            className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            <span>Kembali ke Daftar</span>
                        </button>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
