import React, { useState } from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import AuthSplitShell, { AuthPasswordInput } from '../../Components/AuthSplitShell';
import AuthLoadingOverlay from '../../Components/AuthLoadingOverlay';

export default function ForgotPassword({ title }) {
    const { csrf_token, flash } = usePage().props;

    const [step, setStep] = useState(1);
    const [checkingEmail, setCheckingEmail] = useState(false);
    const [checkingOldPass, setCheckingOldPass] = useState(false);
    const [step1Error, setStep1Error] = useState('');
    const [step2Error, setStep2Error] = useState('');
    const [step3Error, setStep3Error] = useState('');

    const { data, setData, post, processing, errors } = useForm({
        email: '',
        old_password: '',
        password: '',
        password_confirmation: '',
    });

    const verifyEmailStep = async () => {
        setStep1Error('');
        const email = data.email.trim();
        if (!email) {
            setStep1Error('Email wajib diisi.');
            return;
        }

        setCheckingEmail(true);
        try {
            const res = await fetch('/forgot-password/check-email', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token,
                },
                body: JSON.stringify({ email }),
            });
            const json = await res.json();
            if (!res.ok || !json.valid) {
                setStep1Error(json.message || 'Email tidak valid.');
                return;
            }
            setStep(2);
        } catch (err) {
            setStep1Error('Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            setCheckingEmail(false);
        }
    };

    const verifyOldPasswordStep = async () => {
        setStep2Error('');
        if (!data.old_password) {
            setStep2Error('Kata sandi lama wajib diisi.');
            return;
        }

        setCheckingOldPass(true);
        try {
            const res = await fetch('/forgot-password/check-old-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token,
                },
                body: JSON.stringify({
                    email: data.email.trim(),
                    old_password: data.old_password,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.valid) {
                setStep2Error(json.message || 'Kata sandi lama tidak sesuai.');
                return;
            }
            setStep(3);
        } catch (err) {
            setStep2Error('Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            setCheckingOldPass(false);
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (step === 1) {
            verifyEmailStep();
            return;
        }
        if (step === 2) {
            verifyOldPasswordStep();
            return;
        }

        setStep3Error('');
        if (data.password.length < 6) {
            setStep3Error('Kata sandi baru minimal 6 karakter.');
            return;
        }
        if (data.password !== data.password_confirmation) {
            setStep3Error('Konfirmasi kata sandi baru tidak cocok.');
            return;
        }

        post('/forgot-password', {
            preserveScroll: true,
        });
    };

    const stepBadgeStyle = (num) => {
        if (num < step) {
            return { backgroundColor: '#198754', color: '#ffffff' };
        }
        if (num === step) {
            return { backgroundColor: '#125ca6', color: '#ffffff' };
        }
        return {};
    };

    const stepBadgeClass = (num) => {
        if (num <= step) return 'py-2 px-2 rounded-2 fw-semibold';
        return 'py-2 px-2 rounded-2 fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle';
    };

    const isBusy = checkingEmail || checkingOldPass || processing;
    const isReady =
        (step === 1 && data.email.trim() !== '') ||
        (step === 2 && data.old_password !== '') ||
        (step === 3 && data.password !== '' && data.password_confirmation !== '');

    return (
        <AuthSplitShell title={title || 'Cipta Sinergi Sejahtera - Lupa Kata Sandi'}>
            <div className="mb-3">
                <h1 className="h4 fw-bold text-body mb-1">Lupa Kata Sandi</h1>
                <p className="fs-sm text-body-secondary mb-0">
                    Ingat kata sandi Anda?{' '}
                    <Link href="/login" className="auth-split-accent-link fw-medium">
                        Masuk sekarang
                    </Link>
                </p>
            </div>

            {flash?.error && (
                <div className="alert alert-danger py-2 px-3 fs-xs rounded-3 mb-3" role="alert">
                    {flash.error}
                </div>
            )}

            {/* 3-Step Progress Indicator */}
            <div className="row g-2 mb-3 fs-2xs text-center">
                <div className="col-4">
                    <div className={stepBadgeClass(1)} style={stepBadgeStyle(1)}>
                        1. Cek Email
                    </div>
                </div>
                <div className="col-4">
                    <div className={stepBadgeClass(2)} style={stepBadgeStyle(2)}>
                        2. Sandi Lama
                    </div>
                </div>
                <div className="col-4">
                    <div className={stepBadgeClass(3)} style={stepBadgeStyle(3)}>
                        3. Sandi Baru
                    </div>
                </div>
            </div>

            <form onSubmit={handleSubmit} noValidate>
                {/* STEP 1: Cek Email */}
                {step === 1 && (
                    <div>
                        <div className="mb-3">
                            <label htmlFor="email" className="form-label fs-sm fw-medium text-body mb-1">
                                Email Terdaftar <span className="text-danger">*</span>
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                autoComplete="username"
                                required
                                placeholder="Masukkan email terdaftar"
                                value={data.email}
                                onChange={(e) => {
                                    setData('email', e.target.value);
                                    setStep1Error('');
                                }}
                                className={`form-control rounded-2 py-2 bg-body text-body border-secondary-subtle ${
                                    step1Error || errors.email ? 'is-invalid' : ''
                                }`}
                            />
                            {(step1Error || errors.email) && (
                                <div className="invalid-feedback d-block fs-xs">{step1Error || errors.email}</div>
                            )}
                        </div>

                        <button
                            type="submit"
                            disabled={isBusy}
                            className={`btn auth-split-submit-btn rounded-pill px-4 py-2 fs-sm fw-semibold d-inline-flex align-items-center gap-2 ${
                                isReady ? 'is-ready' : ''
                            }`}
                        >
                            {checkingEmail && (
                                <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            )}
                            <span>{checkingEmail ? 'Memeriksa...' : 'Lanjut'}</span>
                        </button>
                    </div>
                )}

                {/* STEP 2: Cek Kata Sandi Lama */}
                {step === 2 && (
                    <div>
                        <div className="alert alert-light border border-secondary-subtle py-2 px-3 fs-xs rounded-3 mb-3 d-flex align-items-center justify-content-between">
                            <span className="text-truncate me-2">
                                Email: <strong className="text-body">{data.email}</strong>
                            </span>
                            <button
                                type="button"
                                onClick={() => {
                                    setStep(1);
                                    setStep2Error('');
                                }}
                                className="btn btn-link p-0 fs-xs fw-semibold auth-split-accent-link flex-shrink-0"
                            >
                                Ubah
                            </button>
                        </div>

                        <AuthPasswordInput
                            id="old_password"
                            name="old_password"
                            label="Kata Sandi Lama"
                            value={data.old_password}
                            onChange={(e) => {
                                setData('old_password', e.target.value);
                                setStep2Error('');
                            }}
                            placeholder="Masukkan kata sandi lama"
                            autoComplete="current-password"
                            error={step2Error || errors.old_password}
                        />

                        <div className="d-flex align-items-center gap-2 pt-2">
                            <button
                                type="button"
                                onClick={() => {
                                    setStep(1);
                                    setStep2Error('');
                                }}
                                className="btn btn-outline-secondary rounded-pill px-3 py-2 fs-sm fw-semibold"
                            >
                                Kembali
                            </button>
                            <button
                                type="submit"
                                disabled={isBusy}
                                className={`btn auth-split-submit-btn rounded-pill px-4 py-2 fs-sm fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isReady ? 'is-ready' : ''
                                }`}
                            >
                                {checkingOldPass && (
                                    <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                )}
                                <span>{checkingOldPass ? 'Memverifikasi...' : 'Verifikasi'}</span>
                            </button>
                        </div>
                    </div>
                )}

                {/* STEP 3: Kata Sandi Baru */}
                {step === 3 && (
                    <div>
                        <AuthPasswordInput
                            id="password"
                            name="password"
                            label="Kata Sandi Baru"
                            value={data.password}
                            onChange={(e) => {
                                setData('password', e.target.value);
                                setStep3Error('');
                            }}
                            placeholder="Minimal 6 karakter"
                            autoComplete="new-password"
                            error={errors.password}
                        />

                        <AuthPasswordInput
                            id="password_confirmation"
                            name="password_confirmation"
                            label="Konfirmasi Kata Sandi Baru"
                            value={data.password_confirmation}
                            onChange={(e) => {
                                setData('password_confirmation', e.target.value);
                                setStep3Error('');
                            }}
                            placeholder="Ulangi kata sandi baru"
                            autoComplete="new-password"
                            error={step3Error || errors.password_confirmation}
                        />

                        <div className="d-flex align-items-center gap-2 pt-2">
                            <button
                                type="button"
                                onClick={() => {
                                    setStep(2);
                                    setStep3Error('');
                                }}
                                className="btn btn-outline-secondary rounded-pill px-3 py-2 fs-sm fw-semibold"
                            >
                                Kembali
                            </button>
                            <button
                                type="submit"
                                disabled={isBusy}
                                className={`btn auth-split-submit-btn rounded-pill px-4 py-2 fs-sm fw-semibold d-inline-flex align-items-center gap-2 ${
                                    isReady ? 'is-ready' : ''
                                }`}
                            >
                                {processing && (
                                    <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                )}
                                <span>{processing ? 'Menyimpan...' : 'Simpan Sandi'}</span>
                            </button>
                        </div>
                    </div>
                )}
            </form>

            <AuthLoadingOverlay
                show={isBusy}
                label={
                    checkingEmail
                        ? 'Memeriksa email...'
                        : checkingOldPass
                        ? 'Memverifikasi kata sandi...'
                        : 'Menyimpan kata sandi baru...'
                }
            />
        </AuthSplitShell>
    );
}
