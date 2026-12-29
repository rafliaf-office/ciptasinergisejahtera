import React from 'react';
import { router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import { getLoloPrintMeta } from '../../Components/loloPrintMeta';

export default function ContainerLoloShow({
    title = 'Detail Data LOLO | Super Admin - Cipta Sinergi Sejahtera',
    record = {},
}) {
    const rawMov = String(record.movement_type || '').toLowerCase();
    const isRelokasi = rawMov.includes('relokasi');
    const isDelivery = rawMov.includes('delivery');
    const isEmpty = String(record.status || '').toLowerCase() === 'empty';

    const detailItems = [
        {
            label: 'Movement Type',
            value: isRelokasi ? 'Relokasi (Out)' : isDelivery ? 'Delivery (Out)' : 'Receiving (In)',
            badgeClass: isRelokasi
                ? 'surface-soft-amber text-warning border-warning-subtle'
                : isDelivery
                    ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle'
                    : 'bg-info-subtle text-info-emphasis border-info-subtle',
        },
        { label: 'Tanggal Shift', value: record.tanggal || '-' },
        { label: 'Shift', value: record.shift || '-' },
        { label: 'Jam In / Out', value: record.jam_in_out || '-' },
        {
            label: Array.isArray(record.container_numbers) && record.container_numbers.length > 1
                ? `No. Kontainer (${record.container_numbers.length} Unit / Trailer)`
                : 'No. Kontainer',
            value: Array.isArray(record.container_numbers) && record.container_numbers.length > 0
                ? record.container_numbers.join(' • ')
                : (record.container_number || '-'),
            mono: true,
            bold: true,
        },
        { label: 'Container Size', value: record.size || '-' },
        { label: 'Container Grade', value: record.grade_name || '-' },
        { label: 'Container Ownership', value: record.ownership_name || '-' },
        { label: 'Container Status', value: record.status || '-' },
        { label: 'Nomor Seal', value: record.seal || '-', mono: true },
        {
            label: 'Tonase',
            value: record.tonase && record.tonase !== '-' ? `${record.tonase} Ton` : '-',
            mono: true,
        },
        {
            label: isEmpty ? 'No. RO' : 'No. DO',
            value: isEmpty ? (record.ro_number || '-') : (record.do_number || '-'),
            mono: true,
        },
        { label: 'Komoditi', value: record.komoditi || '-' },
        { label: 'POL', value: record.pol || '-', mono: true },
        { label: 'POD', value: record.pod || '-', mono: true },
        { label: 'Vessel / Kapal', value: record.vessel || '-' },
        { label: 'Nomor Polisi Truk', value: record.nomor_polisi || '-', mono: true },
        { label: 'Tally / Field', value: record.tally || '-' },
        { label: 'Shipper / EMKL', value: record.shipper || '-' },
        { label: 'Petugas', value: record.staff || '-' },
    ];

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-file-lines fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h1 className="fs-5 fw-bold text-body mb-0">
                                Detail Data LOLO
                            </h1>
                            <p className="fs-xs text-body-secondary mb-0">
                                Kontainer <span className="fw-semibold font-monospace text-body">{record.container_number || '-'}</span> • ID #{record.lolo_id}
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/transaction/lolo')}
                            className="btn bg-body border border-secondary-subtle text-body rounded-3 px-3 py-2 fs-xs fw-semibold"
                        >
                            <i className="fa-solid fa-arrow-left me-1" aria-hidden="true"></i>
                            Kembali
                        </button>
                        {(() => {
                            const printMeta = getLoloPrintMeta(record, '/super/transaction/lolo');
                            return (
                                <button
                                    type="button"
                                    onClick={() => window.open(printMeta.url, '_blank')}
                                    className="btn btn-success rounded-3 px-3 py-2 fs-xs fw-semibold shadow-sm"
                                >
                                    <i className="fa-solid fa-print me-1" aria-hidden="true"></i>
                                    {printMeta.label}
                                </button>
                            );
                        })()}
                        <button
                            type="button"
                            onClick={() => router.visit(`/super/transaction/lolo/${record.lolo_id}/edit`)}
                            className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold shadow-sm"
                        >
                            <i className="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i>
                            Edit Data
                        </button>
                    </div>
                </div>

                {/* Detail Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="px-3 px-md-4 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center gap-2">
                        <i className="fa-solid fa-circle-info text-indigo fs-xs" aria-hidden="true"></i>
                        <h2 className="fs-sm fw-bold text-body mb-0">Informasi Lengkap LOLO</h2>
                    </div>

                    <div className="p-3 p-md-4">
                        <div className="row g-3">
                            {detailItems.map((item, idx) => (
                                <div key={idx} className="col-12 col-md-4">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100">
                                        <div className="fs-2xs text-body-secondary fw-semibold text-uppercase mb-1">
                                            {item.label}
                                        </div>
                                        {item.badgeClass ? (
                                            <span className={`badge rounded-pill border px-2 py-1 fs-xs ${item.badgeClass}`}>
                                                {item.value}
                                            </span>
                                        ) : (
                                            <div
                                                className={`fs-sm text-body ${item.bold ? 'fw-bold' : 'fw-semibold'} ${
                                                    item.mono ? 'font-monospace' : ''
                                                }`}
                                            >
                                                {item.value}
                                            </div>
                                        )}
                                    </div>
                                </div>
                            ))}

                            <div className="col-12">
                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                                    <div className="fs-2xs text-body-secondary fw-semibold text-uppercase mb-1">
                                        Keterangan
                                    </div>
                                    <div className="fs-sm text-body">
                                        {record.keterangan || '-'}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {Array.isArray(record.containers_list) && record.containers_list.length > 0 && (
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 px-md-4 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-2">
                            <div className="d-flex align-items-center gap-2">
                                <i className="fa-solid fa-boxes-stacked text-indigo fs-xs" aria-hidden="true"></i>
                                <h2 className="fs-sm fw-bold text-body mb-0">Detail Kontainer</h2>
                            </div>
                            <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle fs-2xs fw-semibold">
                                {record.containers_list.length} Unit
                            </span>
                        </div>
                        <div className="p-3 p-md-4">
                            <div className="row g-3">
                                {record.containers_list.map((item, idx) => {
                                    const itemStatus = item.status || (idx === 0 ? record.status : '') || '-';
                                    const isItemFull = String(itemStatus).toLowerCase() === 'full';
                                    const itemTon = item.tonase && item.tonase !== '-'
                                        ? `${item.tonase} Ton`
                                        : (idx === 0 && record.tonase && record.tonase !== '-' ? `${record.tonase} Ton` : '-');
                                    const itemSeal = isItemFull
                                        ? ((item.seal && item.seal !== '-') ? item.seal : (idx === 0 && record.seal && record.seal !== '-' ? record.seal : '-'))
                                        : '-';
                                    return (
                                        <div key={item.lolo_detail_id || `${item.container_number}-${idx}`} className="col-12 col-md-6">
                                            <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle h-100 bs-stack-2">
                                                <div className="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom border-secondary-subtle">
                                                    <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle fs-2xs fw-bold">
                                                        Kontainer ke-{idx + 1}
                                                    </span>
                                                    <span className={`badge rounded-pill border fs-2xs fw-semibold ${isItemFull ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle' : 'bg-info-subtle text-info-emphasis border-info-subtle'}`}>
                                                        {itemStatus}
                                                    </span>
                                                </div>
                                                <div className="row g-2 fs-xs">
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">No. Kontainer</div>
                                                        <div className="fw-bold font-monospace text-body">{item.container_number || '-'}</div>
                                                    </div>
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">Size</div>
                                                        <div className="fw-semibold text-body">{item.size || '-'}</div>
                                                    </div>
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">Tonase</div>
                                                        <div className="fw-semibold font-monospace text-body">{itemTon}</div>
                                                    </div>
                                                    <div className="col-6">
                                                        <div className="fs-2xs text-body-secondary text-uppercase fw-semibold">Nomor Seal</div>
                                                        <div className="fw-semibold font-monospace text-body">{itemSeal}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </SuperLayout>
    );
}
