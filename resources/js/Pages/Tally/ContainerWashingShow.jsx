import React from 'react';
import { Link, router } from '@inertiajs/react';
import TallyLayout from '../../Layouts/TallyLayout';
import WashingFileManager from '../../Components/WashingFileManager';

export default function ContainerWashingShow({ title, washing }) {
    const tw = String(washing?.type_washing || '').toLowerCase();
    const tc = String(washing?.type_cleaning || '').toLowerCase();
    const twIsChassis = tw === 'on chassis';
    const tcIsCuci = tc === 'cuci';

    const twLabel = twIsChassis ? 'On Chassis' : 'On Container Yard';
    const tcLabel = tcIsCuci ? 'Cuci' : tc ? tc.charAt(0).toUpperCase() + tc.slice(1) : '-';
    const files = Array.isArray(washing?.files) ? washing.files : [];

    return (
        <TallyLayout title={title || `Detail Container Washing #${washing?.container_washing_id}`}>
            <div className="bs-stack-4 pb-3">
                {/* Header Section */}
                <div className="w-100 d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 bg-gradient-cyan text-white d-flex align-items-center justify-content-center shadow shadow-cyan-500/20 flex-shrink-0">
                            <i className="fa-solid fa-soap fs-4" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo mb-1">
                                Detail Washing #{washing?.container_washing_id}
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">
                                Detail Container Washing:{' '}
                                <span className="font-monospace text-indigo">
                                    {washing?.container_number}
                                </span>
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Informasi riwayat washing &amp; cleaning kontainer beserta dokumentasi before/after &amp; fisik box.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => router.visit('/tally/container/washing')}
                            className="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm text-decoration-none"
                        >
                            <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                {/* Detail Cards */}
                <div className="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
                    {/* Card 1: Informasi Washing & Cleaning */}
                    <div className="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                        <div className="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between">
                            <div>
                                <h2 className="fs-sm fw-bold text-body mb-0">
                                    Informasi Washing &amp; Cleaning
                                </h2>
                                <p className="fs-2xs text-body-secondary mt-1 mb-0">
                                    Detail pelaksanaan pencucian kontainer
                                </p>
                            </div>
                            <span className="px-2 py-1 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle font-monospace fs-xs fw-bold">
                                #{washing?.container_washing_id}
                            </span>
                        </div>

                        <div className="p-3 d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-sm">
                            <div>
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                    Nomor Kontainer
                                </p>
                                <p className="font-monospace fw-bold fs-6 text-indigo mb-0">
                                    {washing?.container_number}
                                </p>
                            </div>

                            <div>
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                    Tanggal &amp; Waktu Washing
                                </p>
                                <p className="fw-bold text-body mb-0">
                                    {washing?.washing_date_display || '-'}
                                </p>
                            </div>

                            <div>
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-2">
                                    Tipe Washing
                                </p>
                                <span
                                    className={`d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold border ${
                                        twIsChassis
                                            ? 'surface-soft-cyan text-primary border-info-subtle'
                                            : 'surface-soft-emerald text-success border-success-subtle'
                                    }`}
                                >
                                    <i
                                        className={`fa-solid ${twIsChassis ? 'fa-truck-moving' : 'fa-warehouse'} fs-2xs`}
                                        aria-hidden="true"
                                    ></i>
                                    <span>{twLabel}</span>
                                </span>
                            </div>

                            <div>
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-2">
                                    Tipe Cleaning
                                </p>
                                <span
                                    className={`d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold border ${
                                        tcIsCuci
                                            ? 'surface-soft-cyan text-info border-info-subtle'
                                            : 'surface-soft-amber text-warning border-warning-subtle'
                                    }`}
                                >
                                    <i
                                        className={`fa-solid ${tcIsCuci ? 'fa-droplet' : 'fa-broom'} fs-2xs`}
                                        aria-hidden="true"
                                    ></i>
                                    <span>{tcLabel}</span>
                                </span>
                            </div>

                            <div>
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                    Ukuran &amp; Customer
                                </p>
                                <p className="fw-semibold text-body mb-0">
                                    {washing?.container_size || '-'} &bull; {washing?.container_customer || '-'}
                                </p>
                            </div>

                            <div>
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                    Status / Kondisi Kontainer
                                </p>
                                <p className="fw-semibold text-body mb-0">
                                    {washing?.container_condition || '-'}
                                </p>
                            </div>

                            <div className="pt-3 border-top border-secondary-subtle">
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                    Waktu Input
                                </p>
                                <p className="fs-xs fw-semibold text-body-secondary mb-0">
                                    {washing?.created_at_display || '-'}
                                </p>
                            </div>

                            <div className="pt-3 border-top border-secondary-subtle">
                                <p className="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                    Terakhir Diperbarui
                                </p>
                                <p className="fs-xs fw-semibold text-body-secondary mb-0">
                                    {washing?.updated_at_display || '-'}
                                </p>
                            </div>
                        </div>
                    </div>

                    {/* Card 2: PIC Team Washing */}
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden d-flex flex-column justify-content-between">
                        <div>
                            <div className="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                                <h2 className="fs-sm fw-bold text-body mb-0">PIC Team Washing</h2>
                                <p className="fs-2xs text-body-secondary mt-1 mb-0">
                                    Penanggung jawab pencucian kontainer
                                </p>
                            </div>

                            <div className="p-3 bs-stack-4">
                                <div className="d-flex align-items-center gap-3">
                                    <div className="w-12 h-12 rounded-4 bg-gradient-cyan text-white fw-bold fs-6 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                                        {washing?.pic_initials || 'PW'}
                                    </div>
                                    <div className="min-w-0">
                                        <p className="fw-bold fs-6 text-body text-truncate mb-0">
                                            {washing?.pic_name}
                                        </p>
                                        <p className="fs-xs text-body-secondary text-truncate mb-0">
                                            {washing?.pic_email || '-'}
                                        </p>
                                    </div>
                                </div>

                                <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-2 fs-xs">
                                    <div className="d-flex align-items-center justify-content-between">
                                        <span className="text-body-secondary fw-medium">ID User Washing</span>
                                        <span className="font-monospace fw-bold text-info">
                                            #{washing?.pic_washing_id}
                                        </span>
                                    </div>
                                    <div className="d-flex align-items-center justify-content-between">
                                        <span className="text-body-secondary fw-medium">ID Kontainer</span>
                                        <span className="font-monospace fw-bold text-indigo">
                                            #{washing?.container_id}
                                        </span>
                                    </div>
                                    <div className="d-flex align-items-center justify-content-between">
                                        <span className="text-body-secondary fw-medium">
                                            Total File Dokumentasi
                                        </span>
                                        <span className="fw-bold text-body">
                                            {files.length} file
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                            <Link
                                href="/tally/container/washing"
                                className="fs-xs fw-semibold text-body-secondary text-decoration-none"
                            >
                                &larr; Daftar Washing
                            </Link>
                        </div>
                    </div>
                </div>

                <WashingFileManager
                    washingId={washing?.container_washing_id}
                    containerNumber={washing?.container_number}
                    files={files}
                    readOnly={true}
                />
            </div>
        </TallyLayout>
    );
}
