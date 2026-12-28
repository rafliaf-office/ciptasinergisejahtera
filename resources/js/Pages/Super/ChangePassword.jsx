import React, { useState, useEffect } from 'react';
import { router, useForm, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export function ChangePasswordContent({
    user = {},
    currentPasswordValue = '',
    isCustomer = false,
    profileUrl = '/super/profile',
    updatePasswordUrl = '/super/profile/password',
    backFallbackUrl = '/super/dashboard',
}) {
    const { errors: pageErrors } = usePage().props;
    const [showCurr, setShowCurr] = useState(false);
    const [showNew, setShowNew] = useState(false);
    const [showConf, setShowConf] = useState(false);

    const passwordForm = useForm({
        current_password: currentPasswordValue || '',
        password: '',
        password_confirmation: '',
    });

    useEffect(() => {
        if (currentPasswordValue) {
            passwordForm.setData('current_password', currentPasswordValue);
        }
    }, [currentPasswordValue]);

    const handlePasswordSubmit = (e) => {
        e.preventDefault();
        passwordForm.post(updatePasswordUrl, {
            preserveScroll: true,
            onSuccess: () => {
                passwordForm.setData({
                    current_password: currentPasswordValue || passwordForm.data.password || '',
                    password: '',
                    password_confirmation: '',
                });
            },
        });
    };

    const handleBack = (e) => {
        e.preventDefault();
        if (typeof window !== 'undefined' && typeof window.goBackRealtime === 'function') {
            window.goBackRealtime(backFallbackUrl);
        } else if (typeof window !== 'undefined') {
            window.history.back();
        }
    };

    return (
        <div className="bs-stack-4 w-100">

            {/* Header */}
            <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                <div className="d-flex align-items-center gap-3">
                    <div className="w-11 h-11 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm flex-shrink-0">
                        <i className="fa-solid fa-key fs-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div className="fs-2xs fw-bold text-uppercase text-indigo">
                            Keamanan Akun • {isCustomer ? 'Customer Portal' : 'Super Admin'}
                        </div>
                        <h1 className="fs-3 fw-bold text-body">
                            Ganti Password
                        </h1>
                        <p className="fs-xs text-body-secondary mt-1">
                            Perbarui kata sandi akun <span className="fw-semibold text-body-secondary">{user.email}</span> secara berkala untuk menjaga keamanan.
                        </p>
                    </div>
                </div>

                <div className="d-flex align-items-center gap-2 flex-shrink-0">
                    <button
                        type="button"
                        onClick={() => router.visit(profileUrl)}
                        className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-primary-subtle surface-soft-indigo fs-xs fw-semibold text-indigo"
                    >
                        <i className="fa-solid fa-user fs-xs" aria-hidden="true"></i>
                        <span>Profil Saya</span>
                    </button>
                    <button
                        type="button"
                        onClick={handleBack}
                        className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-secondary-subtle bg-body fs-xs fw-semibold text-body-secondary cursor-pointer"
                    >
                        <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </button>
                </div>
            </div>

            <div className="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
                {/* Form Column */}
                <form
                    onSubmit={handlePasswordSubmit}
                    className="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm bs-stack-4"
                >
                    <div className="border-bottom border-secondary-subtle pb-3">
                        <h2 className="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                            <i className="fa-solid fa-lock text-indigo fs-sm" aria-hidden="true"></i>
                            <span>Form Perubahan Password</span>
                        </h2>
                        <p className="fs-xs text-body-secondary mt-1">
                            Masukkan password saat ini untuk verifikasi, lalu tentukan password baru Anda.
                        </p>
                    </div>

                    <div className="bs-stack-3">
                        <div>
                            <label htmlFor="current_password" className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                Password Saat Ini
                            </label>
                            <div className="position-relative">
                                <input
                                    id="current_password"
                                    type={showCurr ? 'text' : 'password'}
                                    required
                                    value={passwordForm.data.current_password}
                                    onChange={(e) => passwordForm.setData('current_password', e.target.value)}
                                    placeholder="Masukkan password saat ini"
                                    className="w-100 px-3 py-2 pe-3 border border-secondary-subtle rounded-3 fs-sm text-body"
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowCurr((s) => !s)}
                                    className="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer"
                                    aria-label="Toggle visibility password saat ini"
                                >
                                    <i className={`fa-solid ${showCurr ? 'fa-eye-slash' : 'fa-eye'} fs-sm`} aria-hidden="true"></i>
                                </button>
                            </div>
                            {(passwordForm.errors.current_password || pageErrors?.current_password) && (
                                <p className="fs-xs text-danger mt-1">
                                    {passwordForm.errors.current_password || pageErrors?.current_password}
                                </p>
                            )}
                        </div>

                        <div className="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            <div>
                                <label htmlFor="new_password_page" className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Password Baru
                                </label>
                                <div className="position-relative">
                                    <input
                                        id="new_password_page"
                                        type={showNew ? 'text' : 'password'}
                                        required
                                        minLength={6}
                                        value={passwordForm.data.password}
                                        onChange={(e) => passwordForm.setData('password', e.target.value)}
                                        placeholder="Minimal 6 karakter"
                                        className="w-100 px-3 py-2 pe-3 border border-secondary-subtle rounded-3 fs-sm text-body"
                                    />
                                    <button
                                        type="button"
                                        onClick={() => setShowNew((s) => !s)}
                                        className="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer"
                                        aria-label="Toggle visibility password baru"
                                    >
                                        <i className={`fa-solid ${showNew ? 'fa-eye-slash' : 'fa-eye'} fs-sm`} aria-hidden="true"></i>
                                    </button>
                                </div>
                                {(passwordForm.errors.password || pageErrors?.password) && (
                                    <p className="fs-xs text-danger mt-1">
                                        {passwordForm.errors.password || pageErrors?.password}
                                    </p>
                                )}
                            </div>

                            <div>
                                <label
                                    htmlFor="confirm_password_page"
                                    className="d-block fs-xs fw-semibold text-body-secondary mb-1"
                                >
                                    Konfirmasi Password Baru
                                </label>
                                <div className="position-relative">
                                    <input
                                        id="confirm_password_page"
                                        type={showConf ? 'text' : 'password'}
                                        required
                                        minLength={6}
                                        value={passwordForm.data.password_confirmation}
                                        onChange={(e) =>
                                            passwordForm.setData('password_confirmation', e.target.value)
                                        }
                                        placeholder="Ulangi password baru"
                                        className="w-100 px-3 py-2 pe-3 border border-secondary-subtle rounded-3 fs-sm text-body"
                                    />
                                    <button
                                        type="button"
                                        onClick={() => setShowConf((s) => !s)}
                                        className="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer"
                                        aria-label="Toggle visibility konfirmasi password"
                                    >
                                        <i className={`fa-solid ${showConf ? 'fa-eye-slash' : 'fa-eye'} fs-sm`} aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex justify-content-end pt-2 border-top border-secondary-subtle">
                        <button
                            type="submit"
                            disabled={passwordForm.processing}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-check fs-xs" aria-hidden="true"></i>
                            <span>{passwordForm.processing ? 'Memperbarui...' : 'Perbarui Password'}</span>
                        </button>
                    </div>
                </form>

                {/* Security Tips Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm bs-stack-3 h-fit">
                    <div className="d-flex align-items-center gap-2 border-bottom border-secondary-subtle pb-3">
                        <div className="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                            <i className="fa-solid fa-shield-halved fs-sm" aria-hidden="true"></i>
                        </div>
                        <h3 className="fs-sm fw-bold text-body">Panduan Keamanan</h3>
                    </div>

                    <ul className="bs-stack-2 fs-xs text-body-secondary">
                        <li className="d-flex align-items-start gap-2">
                            <i className="fa-solid fa-circle-check text-success mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <span>Gunakan minimal <strong>6 karakter</strong> (disarankan 8+ karakter).</span>
                        </li>
                        <li className="d-flex align-items-start gap-2">
                            <i className="fa-solid fa-circle-check text-success mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <span>Kombinasikan huruf besar, huruf kecil, angka, dan simbol.</span>
                        </li>
                        <li className="d-flex align-items-start gap-2">
                            <i className="fa-solid fa-circle-check text-success mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <span>Hindari menggunakan password yang sama dengan layanan lain.</span>
                        </li>
                    </ul>

                    <div className="pt-3 border-top border-secondary-subtle">
                        <button
                            type="button"
                            onClick={() => router.visit(profileUrl)}
                            className="w-100 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3"
                        >
                            <i className="fa-solid fa-user-pen text-indigo" aria-hidden="true"></i>
                            <span>Kelola Informasi Profil</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default function SuperChangePassword({ title, user, currentPasswordValue = '' }) {
    return (
        <SuperLayout title={title || 'Ganti Password | Super Admin - Cipta Sinergi Sejahtera'}>
            <ChangePasswordContent
                user={user}
                currentPasswordValue={currentPasswordValue}
                isCustomer={false}
                profileUrl="/super/profile"
                updatePasswordUrl="/super/profile/password"
                backFallbackUrl="/super/dashboard"
            />
        </SuperLayout>
    );
}
