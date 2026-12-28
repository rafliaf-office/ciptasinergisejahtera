import React, { useEffect, useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';
import CustomerRatesSection from '../../Components/CustomerRatesSection';

function getInitials(name, shortName) {
    const src = String(shortName || name || 'CS').replace(/^PT\.?\s+/i, '').trim();
    const parts = src.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return src.slice(0, 2).toUpperCase() || 'CS';
}

function BsModal({ open, onClose, title, subtitle, icon, iconClass = 'bg-primary-subtle text-primary', size = '', children }) {
    useEffect(() => {
        if (!open) return;
        const onKey = (e) => {
            if (e.key === 'Escape') onClose();
        };
        document.addEventListener('keydown', onKey);
        document.body.classList.add('modal-open');
        return () => {
            document.removeEventListener('keydown', onKey);
            document.body.classList.remove('modal-open');
        };
    }, [open, onClose]);

    if (!open) return null;

    return (
        <>
            <div
                className="modal fade show d-block"
                tabIndex="-1"
                role="dialog"
                aria-modal="true"
                onClick={(e) => {
                    if (e.target === e.currentTarget) onClose();
                }}
            >
                <div className={`modal-dialog modal-dialog-centered ${size}`}>
                    <div className="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                        <div className="modal-header bg-body-tertiary border-bottom px-4 py-3">
                            <div className="d-flex align-items-center gap-3">
                                <span
                                    className={`d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0 ${iconClass}`}
                                    style={{ width: 38, height: 38 }}
                                >
                                    <i className={`fa-solid ${icon}`} />
                                </span>
                                <div>
                                    <h5 className="modal-title fw-bold fs-6 mb-0">{title}</h5>
                                    {subtitle && <div className="small text-body-secondary">{subtitle}</div>}
                                </div>
                            </div>
                            <button type="button" className="btn-close" aria-label="Tutup" onClick={onClose} />
                        </div>
                        {children}
                    </div>
                </div>
            </div>
            <div className="modal-backdrop fade show" />
        </>
    );
}

export default function CustomerDetail({
    title = 'Overview Customer',
    customer = {},
    stats = {
        total_containers: 0,
        active_containers: 0,
        gate_out_containers: 0,
        total_vessels: 0,
        active_vessels: 0,
        total_receiving: 0,
        total_delivery: 0,
    },
    rates = [],
    globalTariffs = [],
    containerSizes = [],
    urls = {},
}) {
    const hasLogin = Boolean(customer?.has_login || customer?.user_id);
    const isActive = (customer?.status || 'Aktif') === 'Aktif';
    const totalGateTx = (stats.total_receiving || 0) + (stats.total_delivery || 0);
    const initials = getInitials(customer?.name, customer?.short_name);

    // Modals
    const [createLoginOpen, setCreateLoginOpen] = useState(false);
    const [resetPwdOpen, setResetPwdOpen] = useState(false);
    const [revokeOpen, setRevokeOpen] = useState(false);
    const [showCreatePwd, setShowCreatePwd] = useState(false);
    const [showResetPwd, setShowResetPwd] = useState(false);
    const [revoking, setRevoking] = useState(false);

    const createLoginForm = useForm({
        name: customer?.pic_name || customer?.name || '',
        email: customer?.email || '',
        password: '',
        status: 'active',
    });

    const resetPwdForm = useForm({
        new_password: '',
    });

    const openCreateLogin = () => {
        createLoginForm.clearErrors();
        createLoginForm.setData({
            name: customer?.pic_name || customer?.name || '',
            email: customer?.email || '',
            password: '',
            status: 'active',
        });
        setShowCreatePwd(false);
        setCreateLoginOpen(true);
    };

    const baseCustomerUrl = String(
        urls.detail || (typeof window !== 'undefined' ? window.location.pathname : '')
    )
        .replace(/\/detail\/?$/i, '')
        .replace(/\/+$/, '');

    const submitCreateLogin = (e) => {
        e.preventDefault();
        createLoginForm.post(urls.create_login || `${baseCustomerUrl}/create-login`, {
            preserveScroll: true,
            onSuccess: () => setCreateLoginOpen(false),
        });
    };

    const openResetPassword = () => {
        resetPwdForm.clearErrors();
        resetPwdForm.setData({ new_password: '' });
        setShowResetPwd(false);
        setResetPwdOpen(true);
    };

    const submitResetPassword = (e) => {
        e.preventDefault();
        resetPwdForm.post(urls.reset_password || `${baseCustomerUrl}/reset-password`, {
            preserveScroll: true,
            onSuccess: () => setResetPwdOpen(false),
        });
    };

    const submitRevokeLogin = () => {
        setRevoking(true);
        router.post(
            urls.revoke_login || `${baseCustomerUrl}/revoke-login`,
            {},
            {
                preserveScroll: true,
                onFinish: () => {
                    setRevoking(false);
                    setRevokeOpen(false);
                },
            }
        );
    };

    const subNavLinks = [
        {
            key: 'overview',
            label: 'Ringkasan Overview',
            href: urls.detail,
            icon: 'fa-chart-pie',
            active: true,
            badge: null,
        },
        {
            key: 'containers',
            label: 'Master Data Kontainer',
            href: urls.containers,
            icon: 'fa-boxes-stacked text-primary',
            active: false,
            badge: stats.total_containers || 0,
            badgeCls: 'bg-primary-subtle text-primary',
        },
        {
            key: 'vessels',
            label: 'Master Data Kapal & Armada',
            href: urls.vessels,
            icon: 'fa-ship text-success',
            active: false,
            badge: stats.total_vessels || 0,
            badgeCls: 'bg-success-subtle text-success',
        },
        {
            key: 'categories',
            label: 'Kategori & Grade',
            href: urls.categories,
            icon: 'fa-tags text-indigo',
            active: false,
            badge: null,
        },
        {
            key: 'profile',
            label: 'Profil & Dokumen Kontrak',
            href: urls.profile,
            icon: 'fa-file-contract text-warning',
            active: false,
            badge: null,
        },
        {
            key: 'gate_history',
            label: 'Riwayat Gate In / Out',
            href: urls.gate_history,
            icon: 'fa-clock-rotate-left text-info',
            active: false,
            badge: totalGateTx,
            badgeCls: 'bg-info-subtle text-info-emphasis',
        },
        {
            key: 'warehouse_items',
            label: 'Barang Gudang',
            href: urls.warehouse_items,
            icon: 'fa-boxes-packing text-primary',
            active: false,
            badge: null,
        },
        {
            key: 'warehouse_leases',
            label: 'Sewa Gudang',
            href: urls.warehouse_leases,
            icon: 'fa-file-signature text-success',
            active: false,
            badge: null,
        },
        {
            key: 'master_rates',
            label: 'Master Rate Tarif',
            href: '#master-rate-tarif',
            icon: 'fa-money-bill-wave text-success',
            active: false,
            isAnchor: true,
            badge: rates.length,
            badgeCls: 'bg-success-subtle text-success',
        },
    ];

    return (
        <SuperLayout title={title}>
            <div className="d-flex flex-column gap-4 pb-4">
                {/* 1. Breadcrumb & Top Actions */}
                <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <div className="d-flex align-items-center gap-2 flex-wrap">
                            <h1 className="h4 fw-bold text-body mb-0">{customer.name || '-'}</h1>
                            <span
                                className={`badge rounded-pill px-3 py-1 fw-semibold ${
                                    isActive
                                        ? 'bg-success-subtle text-success border border-success-subtle'
                                        : 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                }`}
                            >
                                {customer.status || 'Aktif'}
                            </span>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => window.goBackRealtime(urls.index)}
                            className="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            <i className="fa-solid fa-arrow-left" />
                            <span>Kembali</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit(urls.edit)}
                            className="btn btn-warning text-dark btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-pen-to-square" />
                            <span>Edit Customer</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => router.visit(urls.create)}
                            className="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-plus" />
                            <span>Customer Baru</span>
                        </button>
                    </div>
                </div>

                {/* 2. Clean Hero Banner Card */}
                <div
                    className="card border-0 rounded-4 shadow-sm overflow-hidden"
                    style={{
                        background: 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1d4ed8 100%)',
                    }}
                >
                    <div className="card-body p-4">
                        <div className="row g-4 align-items-center">
                            <div className="col-12 col-xl-7">
                                <div className="d-flex align-items-start align-items-sm-center gap-3">
                                    <div
                                        className="rounded-4 d-flex align-items-center justify-content-center fw-bold fs-3 text-white shadow flex-shrink-0 border border-white border-opacity-25"
                                        style={{
                                            width: 68,
                                            height: 68,
                                            background: 'linear-gradient(135deg, #4f46e5 0%, #2563eb 100%)',
                                        }}
                                    >
                                        {initials}
                                    </div>
                                    <div className="min-w-0">
                                        <div className="d-flex flex-wrap align-items-center gap-2 mb-2">
                                            <span className="badge bg-primary text-white font-monospace px-2 py-1">
                                                <i className="fa-solid fa-id-badge me-1" />
                                                {customer.customer_code || '-'}
                                            </span>
                                            <span className="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-2 py-1 fw-medium">
                                                <i className="fa-solid fa-file-signature me-1 text-warning" />
                                                {customer.contract_number || 'CTR-REG-2026'}
                                            </span>
                                        </div>
                                        <h2 className="h4 fw-bold text-white mb-2">{customer.name || '-'}</h2>
                                        <div className="d-flex flex-wrap align-items-center gap-3 text-white-50 small">
                                            <span className="d-inline-flex align-items-center gap-1 text-white">
                                                <i className="fa-solid fa-user-tie text-info" />
                                                PIC: {customer.pic_name || '-'}
                                            </span>
                                            <span className="d-inline-flex align-items-center gap-1 text-white">
                                                <i className="fa-solid fa-location-dot text-danger" />
                                                {customer.city || 'Surabaya'}
                                            </span>
                                            <span className="d-inline-flex align-items-center gap-1 text-white">
                                                <i className="fa-solid fa-envelope text-success" />
                                                {customer.email || '-'}
                                            </span>
                                            <span className="d-inline-flex align-items-center gap-1 text-white">
                                                <i className="fa-solid fa-phone text-warning" />
                                                {customer.phone || '-'}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="col-12 col-xl-5">
                                <div className="row g-2">
                                    {[
                                        { label: 'Total Kontainer', val: stats.total_containers || 0, cls: 'text-info' },
                                        { label: 'Armada Kapal', val: stats.total_vessels || 0, cls: 'text-success' },
                                        { label: 'Gate In', val: stats.total_receiving || 0, cls: 'text-primary' },
                                        { label: 'Gate Out', val: stats.total_delivery || 0, cls: 'text-warning' },
                                    ].map((kpi) => (
                                        <div key={kpi.label} className="col-6 col-sm-3">
                                            <div className="rounded-3 p-3 text-center h-100 border border-white border-opacity-10" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                                                <div className={`fs-4 fw-bold ${kpi.cls}`}>
                                                    {Number(kpi.val).toLocaleString('id-ID')}
                                                </div>
                                                <div className="text-white-50 text-uppercase fw-semibold mt-1" style={{ fontSize: '0.66rem' }}>
                                                    {kpi.label}
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* 3. Wrapping Sub-Navigation Pills (No Horizontal Clipping) */}
                <div className="d-flex flex-wrap align-items-center gap-2 pb-3 border-bottom border-secondary-subtle">
                    {subNavLinks.map((nav) =>
                        nav.isAnchor ? (
                            <button
                                key={nav.key}
                                type="button"
                                onClick={() => {
                                    const targetId = String(nav.href || '').replace(/^#/, '');
                                    const el = targetId ? document.getElementById(targetId) : null;
                                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                                    else if (nav.href) window.location.hash = nav.href;
                                }}
                                className="btn btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 btn-light bg-body-tertiary border border-secondary-subtle text-body-secondary"
                            >
                                <i className={`fa-solid ${nav.icon}`} />
                                <span>{nav.label}</span>
                                {nav.badge !== null && (
                                    <span className={`badge rounded-pill ${nav.badgeCls}`}>
                                        {Number(nav.badge).toLocaleString('id-ID')}
                                    </span>
                                )}
                            </button>
                        ) : (
                            <button
                                key={nav.key}
                                type="button"
                                onClick={() => router.visit(nav.href)}
                                className={`btn btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 ${
                                    nav.active
                                        ? 'btn-primary text-white shadow-sm'
                                        : 'btn-light bg-body-tertiary border border-secondary-subtle text-body-secondary'
                                }`}
                            >
                                <i className={`fa-solid ${nav.icon}`} />
                                <span>{nav.label}</span>
                                {nav.badge !== null && (
                                    <span className={`badge rounded-pill ${nav.badgeCls}`}>
                                        {Number(nav.badge).toLocaleString('id-ID')}
                                    </span>
                                )}
                            </button>
                        )
                    )}
                </div>

                {/* 4. Portal Login Access Card */}
                <div className="card border border-secondary-subtle shadow-sm rounded-4">
                    <div className="card-body p-3 p-md-4">
                        {hasLogin ? (
                            <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                                <div className="d-flex align-items-start align-items-sm-center gap-3">
                                    <div
                                        className="rounded-3 bg-success-subtle text-success border border-success-subtle d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                                        style={{ width: 46, height: 46 }}
                                    >
                                        <i className="fa-solid fa-shield-halved" />
                                    </div>
                                    <div>
                                        <div className="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h3 className="h6 fw-bold text-body mb-0">Akses Login Portal Customer: Aktif</h3>
                                            <span className="badge rounded-pill bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                                                <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} />
                                                Terhubung (User ID #{customer?.user?.user_id || customer?.user_id || '-'})
                                            </span>
                                        </div>
                                        <div className="d-flex flex-wrap align-items-center gap-2 small text-body-secondary">
                                            <span>
                                                Email Login:{' '}
                                                <code className="fw-bold text-primary">
                                                    {customer?.user?.email || customer?.email || '-'}
                                                </code>
                                            </span>
                                            <span>•</span>
                                            <span>
                                                Nama Akun: <strong className="text-body">{customer?.user?.name || customer?.name || '-'}</strong>
                                            </span>
                                            <span>•</span>
                                            <span>Role: Customer Portal</span>
                                        </div>
                                    </div>
                                </div>

                                <div className="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                    <button
                                        type="button"
                                        onClick={openResetPassword}
                                        className="btn btn-outline-warning btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                                    >
                                        <i className="fa-solid fa-key" />
                                        <span>Reset Password</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setRevokeOpen(true)}
                                        className="btn btn-outline-danger btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                                    >
                                        <i className="fa-solid fa-user-slash" />
                                        <span>Cabut Akses</span>
                                    </button>
                                </div>
                            </div>
                        ) : (
                            <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                                <div className="d-flex align-items-start align-items-sm-center gap-3">
                                    <div
                                        className="rounded-3 bg-warning-subtle text-warning border border-warning-subtle d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                                        style={{ width: 46, height: 46 }}
                                    >
                                        <i className="fa-solid fa-user-lock" />
                                    </div>
                                    <div>
                                        <div className="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h3 className="h6 fw-bold text-body mb-0">Akses Login Portal: Belum Dibuat</h3>
                                            <span className="badge rounded-pill bg-secondary-subtle text-secondary">
                                                Tanpa Akses Portal
                                            </span>
                                        </div>
                                        <p className="small text-body-secondary mb-0">
                                            Customer ini belum memiliki akun login portal depo. Buat akun agar customer dapat memantau kontainer, armada kapal, dan riwayat gate secara mandiri.
                                        </p>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    onClick={openCreateLogin}
                                    className="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 flex-shrink-0 shadow-sm"
                                >
                                    <i className="fa-solid fa-user-plus" />
                                    <span>Buat Akun Login Portal</span>
                                </button>
                            </div>
                        )}
                    </div>
                </div>

                {/* 5. Four Main Overview Hub Cards */}
                <div className="row g-3">
                    {/* Card 1: Master Kontainer */}
                    <div className="col-12 col-lg-6">
                        <div className="card border border-secondary-subtle shadow-sm rounded-4 h-100">
                            <div className="card-body p-4 d-flex flex-column justify-content-between gap-3">
                                <div className="d-flex flex-column gap-3">
                                    <div className="d-flex align-items-center justify-content-between">
                                        <div
                                            className="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center fs-5"
                                            style={{ width: 44, height: 44 }}
                                        >
                                            <i className="fa-solid fa-boxes-stacked" />
                                        </div>
                                        <span className="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 fw-bold">
                                            {Number(stats.total_containers || 0).toLocaleString('id-ID')} Unit Box
                                        </span>
                                    </div>
                                    <div>
                                        <h3 className="h5 fw-bold text-body mb-1">Master Data Kontainer Milik Customer</h3>
                                        <p className="small text-body-secondary mb-0">
                                            Kelola seluruh unit kontainer milik <strong>{customer.name}</strong> yang terdaftar di depo yard, termasuk status fisik, alokasi blok/row/tier, dan tonase.
                                        </p>
                                    </div>
                                    <div className="rounded-3 bg-body-tertiary border border-secondary-subtle p-3 d-flex flex-wrap align-items-center justify-content-between gap-2 small text-body-secondary">
                                        <span>
                                            <i className="fa-solid fa-circle-check text-success me-1" />
                                            {Number(stats.active_containers || 0).toLocaleString('id-ID')} Box Ready di Yard
                                        </span>
                                        <span>
                                            <i className="fa-solid fa-circle-xmark text-secondary me-1" />
                                            {Number(stats.gate_out_containers ?? Math.max(0, (stats.total_containers || 0) - (stats.active_containers || 0))).toLocaleString('id-ID')} Box Gate Out
                                        </span>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => router.visit(urls.containers)}
                                    className="btn btn-primary w-100 rounded-3 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                                >
                                    <span>Buka Halaman Master Kontainer</span>
                                    <i className="fa-solid fa-arrow-right" />
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Card 2: Master Kapal */}
                    <div className="col-12 col-lg-6">
                        <div className="card border border-secondary-subtle shadow-sm rounded-4 h-100">
                            <div className="card-body p-4 d-flex flex-column justify-content-between gap-3">
                                <div className="d-flex flex-column gap-3">
                                    <div className="d-flex align-items-center justify-content-between">
                                        <div
                                            className="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center fs-5"
                                            style={{ width: 44, height: 44 }}
                                        >
                                            <i className="fa-solid fa-ship" />
                                        </div>
                                        <span className="badge rounded-pill bg-success-subtle text-success px-3 py-2 fw-bold">
                                            {Number(stats.total_vessels || 0).toLocaleString('id-ID')} Kapal Armada
                                        </span>
                                    </div>
                                    <div>
                                        <h3 className="h5 fw-bold text-body mb-1">Master Data Kapal (Armada / Vessels)</h3>
                                        <p className="small text-body-secondary mb-0">
                                            Daftar armada kapal pengangkut milik <strong>{customer.name}</strong> lengkap dengan nomor IMO, Call Sign, bendera negara, kapasitas TEUs, dan rute sandar.
                                        </p>
                                    </div>
                                    <div className="rounded-3 bg-body-tertiary border border-secondary-subtle p-3 d-flex flex-wrap align-items-center justify-content-between gap-2 small text-body-secondary">
                                        <span>
                                            <i className="fa-solid fa-anchor text-primary me-1" />
                                            {Number(stats.active_vessels || 0).toLocaleString('id-ID')} Kapal Aktif Berlayar
                                        </span>
                                        <span>
                                            <i className="fa-solid fa-flag text-success me-1" />
                                            Bendera Indonesia &amp; Internasional
                                        </span>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => router.visit(urls.vessels)}
                                    className="btn btn-success w-100 rounded-3 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                                >
                                    <span>Buka Halaman Master Kapal</span>
                                    <i className="fa-solid fa-arrow-right" />
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Card 3: Profil & Dokumen Kontrak */}
                    <div className="col-12 col-lg-6">
                        <div className="card border border-secondary-subtle shadow-sm rounded-4 h-100">
                            <div className="card-body p-4 d-flex flex-column justify-content-between gap-3">
                                <div className="d-flex flex-column gap-3">
                                    <div className="d-flex align-items-center justify-content-between">
                                        <div
                                            className="rounded-3 bg-warning-subtle text-warning d-flex align-items-center justify-content-center fs-5"
                                            style={{ width: 44, height: 44 }}
                                        >
                                            <i className="fa-solid fa-file-contract" />
                                        </div>
                                        <span className="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2 fw-bold">
                                            {customer.contract_number || 'Kontrak Aktif'}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 className="h5 fw-bold text-body mb-1">Profil &amp; Dokumen Kontrak</h3>
                                        <p className="small text-body-secondary mb-0">
                                            Informasi lengkap entitas bisnis, kontak Person in Charge (PIC), legalitas operasional, alamat kantor cabang, dan klausul khusus kerja sama.
                                        </p>
                                    </div>
                                    <div className="rounded-3 bg-body-tertiary border border-secondary-subtle p-3 d-flex flex-wrap align-items-center justify-content-between gap-2 small text-body-secondary">
                                        <span>
                                            <i className="fa-solid fa-user-check text-warning me-1" />
                                            PIC: {customer.pic_name || '-'}
                                        </span>
                                        <span>
                                            <i className="fa-solid fa-envelope text-primary me-1" />
                                            {customer.email || '-'}
                                        </span>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => router.visit(urls.profile)}
                                    className="btn btn-warning text-dark w-100 rounded-3 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                                >
                                    <span>Buka Halaman Profil &amp; Kontrak</span>
                                    <i className="fa-solid fa-arrow-right" />
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Card 4: Riwayat Transaksi Gate In & Out */}
                    <div className="col-12 col-lg-6">
                        <div className="card border border-secondary-subtle shadow-sm rounded-4 h-100">
                            <div className="card-body p-4 d-flex flex-column justify-content-between gap-3">
                                <div className="d-flex flex-column gap-3">
                                    <div className="d-flex align-items-center justify-content-between">
                                        <div
                                            className="rounded-3 bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center fs-5"
                                            style={{ width: 44, height: 44 }}
                                        >
                                            <i className="fa-solid fa-clock-rotate-left" />
                                        </div>
                                        <span className="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2 fw-bold">
                                            {Number(totalGateTx).toLocaleString('id-ID')} Transaksi Gate
                                        </span>
                                    </div>
                                    <div>
                                        <h3 className="h5 fw-bold text-body mb-1">Riwayat Transaksi Gate In &amp; Out</h3>
                                        <p className="small text-body-secondary mb-0">
                                            Log penerimaan (<em>Receiving / Gate In</em>) dan pengeluaran (<em>Delivery / Gate Out</em>) peti kemas milik <strong>{customer.name}</strong> di pintu gerbang depo.
                                        </p>
                                    </div>
                                    <div className="rounded-3 bg-body-tertiary border border-secondary-subtle p-3 d-flex flex-wrap align-items-center justify-content-between gap-2 small text-body-secondary">
                                        <span>
                                            <i className="fa-solid fa-arrow-down-left text-info me-1" />
                                            Inbound: <strong className="text-body">{Number(stats.total_receiving || 0).toLocaleString('id-ID')}</strong>
                                        </span>
                                        <span>
                                            <i className="fa-solid fa-arrow-up-right text-warning me-1" />
                                            Outbound: <strong className="text-body">{Number(stats.total_delivery || 0).toLocaleString('id-ID')}</strong>
                                        </span>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => router.visit(urls.gate_history)}
                                    className="btn btn-indigo text-white w-100 rounded-3 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                                >
                                    <span>Buka Halaman Riwayat Gate</span>
                                    <i className="fa-solid fa-arrow-right" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {/* 6. Master Rate Tarif Semua Kegiatan Customer */}
                <CustomerRatesSection
                    customer={customer}
                    rates={rates}
                    globalTariffs={globalTariffs}
                    containerSizes={containerSizes}
                    baseUrl={baseCustomerUrl}
                    rateStoreUrl={urls.rate_store}
                    rateCopyDefaultsUrl={urls.rate_copy_defaults}
                />
            </div>

            {/* MODAL 1: Buat Akun Login Portal */}
            <BsModal
                open={createLoginOpen}
                onClose={() => setCreateLoginOpen(false)}
                title="Buat Akun Login Portal"
                subtitle={customer.name}
                icon="fa-user-plus"
                iconClass="bg-primary-subtle text-primary"
            >
                <form onSubmit={submitCreateLogin}>
                    <div className="modal-body p-4 d-flex flex-column gap-3">
                        <div className="alert alert-primary border-primary-subtle small mb-0 d-flex align-items-start gap-2 rounded-3">
                            <i className="fa-solid fa-circle-info mt-1" />
                            <span>
                                Akun ini akan memiliki role <strong>customer</strong> dan otomatis ditautkan ke profil perusahaan{' '}
                                <strong>{customer.name}</strong>.
                            </span>
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary">
                                Nama Akun Pengguna <span className="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                className={`form-control form-control-sm ${createLoginForm.errors.name ? 'is-invalid' : ''}`}
                                value={createLoginForm.data.name}
                                onChange={(e) => createLoginForm.setData('name', e.target.value)}
                            />
                            {createLoginForm.errors.name && (
                                <div className="invalid-feedback">{createLoginForm.errors.name}</div>
                            )}
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary">
                                Email untuk Login <span className="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                required
                                className={`form-control form-control-sm ${createLoginForm.errors.email ? 'is-invalid' : ''}`}
                                value={createLoginForm.data.email}
                                onChange={(e) => createLoginForm.setData('email', e.target.value)}
                            />
                            {createLoginForm.errors.email && (
                                <div className="invalid-feedback">{createLoginForm.errors.email}</div>
                            )}
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary">
                                Password Akses <span className="text-danger">*</span>
                            </label>
                            <div className="input-group input-group-sm">
                                <input
                                    type={showCreatePwd ? 'text' : 'password'}
                                    required
                                    minLength={4}
                                    placeholder="Masukkan password akun..."
                                    className={`form-control ${createLoginForm.errors.password ? 'is-invalid' : ''}`}
                                    value={createLoginForm.data.password}
                                    onChange={(e) => createLoginForm.setData('password', e.target.value)}
                                />
                                <button
                                    type="button"
                                    className="btn btn-outline-secondary"
                                    onClick={() => setShowCreatePwd((v) => !v)}
                                >
                                    <i className={`fa-solid ${showCreatePwd ? 'fa-eye-slash' : 'fa-eye'}`} />
                                </button>
                                {createLoginForm.errors.password && (
                                    <div className="invalid-feedback">{createLoginForm.errors.password}</div>
                                )}
                            </div>
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary">Status Akun Login</label>
                            <select
                                className="form-select form-select-sm"
                                value={createLoginForm.data.status}
                                onChange={(e) => createLoginForm.setData('status', e.target.value)}
                            >
                                <option value="active">Active (Langsung Dapat Login)</option>
                                <option value="verify">Verify (Menunggu Verifikasi Email)</option>
                                <option value="banned">Banned / Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div className="modal-footer bg-body-tertiary px-4 py-3">
                        <button
                            type="button"
                            className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                            onClick={() => setCreateLoginOpen(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={createLoginForm.processing}
                            className="btn btn-primary btn-sm rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {createLoginForm.processing && <span className="spinner-border spinner-border-sm" />}
                            <span>Buat Akun &amp; Aktifkan</span>
                        </button>
                    </div>
                </form>
            </BsModal>

            {/* MODAL 2: Reset Password Portal */}
            <BsModal
                open={resetPwdOpen}
                onClose={() => setResetPwdOpen(false)}
                title="Reset Password Portal"
                subtitle={customer?.user?.email || customer?.email || ''}
                icon="fa-key"
                iconClass="bg-warning-subtle text-warning"
            >
                <form onSubmit={submitResetPassword}>
                    <div className="modal-body p-4">
                        <label className="form-label small fw-bold text-body-secondary">
                            Password Baru <span className="text-danger">*</span>
                        </label>
                        <div className="input-group input-group-sm">
                            <input
                                type={showResetPwd ? 'text' : 'password'}
                                required
                                minLength={4}
                                placeholder="Minimal 4 karakter"
                                className={`form-control ${resetPwdForm.errors.new_password ? 'is-invalid' : ''}`}
                                value={resetPwdForm.data.new_password}
                                onChange={(e) => resetPwdForm.setData('new_password', e.target.value)}
                            />
                            <button
                                type="button"
                                className="btn btn-outline-secondary"
                                onClick={() => setShowResetPwd((v) => !v)}
                            >
                                <i className={`fa-solid ${showResetPwd ? 'fa-eye-slash' : 'fa-eye'}`} />
                            </button>
                            {resetPwdForm.errors.new_password && (
                                <div className="invalid-feedback">{resetPwdForm.errors.new_password}</div>
                            )}
                        </div>
                    </div>

                    <div className="modal-footer bg-body-tertiary px-4 py-3">
                        <button
                            type="button"
                            className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                            onClick={() => setResetPwdOpen(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={resetPwdForm.processing}
                            className="btn btn-warning text-dark btn-sm rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {resetPwdForm.processing && <span className="spinner-border spinner-border-sm" />}
                            <span>Simpan Password Baru</span>
                        </button>
                    </div>
                </form>
            </BsModal>

            {/* MODAL 3: Cabut Akses Portal */}
            <BsModal
                open={revokeOpen}
                onClose={() => !revoking && setRevokeOpen(false)}
                title="Cabut Akses Login Portal?"
                icon="fa-user-slash"
                iconClass="bg-danger-subtle text-danger"
                size="modal-sm"
            >
                <div className="modal-body p-4 text-center">
                    <div
                        className="rounded-4 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center fs-3 mb-3"
                        style={{ width: 56, height: 56 }}
                    >
                        <i className="fa-solid fa-user-slash" />
                    </div>
                    <p className="small text-body-secondary mb-0">
                        Customer <strong className="text-body">{customer.name}</strong> tidak akan dapat login lagi ke portal customer. Data profil, master kontainer, dan armada kapal tetap tersimpan di sistem.
                    </p>
                </div>
                <div className="modal-footer bg-body-tertiary px-4 py-3 d-flex gap-2">
                    <button
                        type="button"
                        disabled={revoking}
                        className="btn btn-light border btn-sm rounded-3 flex-fill fw-semibold"
                        onClick={() => setRevokeOpen(false)}
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        disabled={revoking}
                        className="btn btn-danger btn-sm rounded-3 flex-fill fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                        onClick={submitRevokeLogin}
                    >
                        {revoking && <span className="spinner-border spinner-border-sm" />}
                        <span>Ya, Cabut Akses</span>
                    </button>
                </div>
            </BsModal>
        </SuperLayout>
    );
}
