import React, { useState } from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import AuthSplitShell, { AuthPasswordInput } from '../../Components/AuthSplitShell';
import AuthLoadingOverlay from '../../Components/AuthLoadingOverlay';

export default function Login({ title, failed }) {
    const { flash } = usePage().props;
    const [redirecting, setRedirecting] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/login', {
            preserveScroll: true,
            onSuccess: () => setRedirecting(true),
            onError: () => setRedirecting(false),
        });
    };

    const isLoading = processing || redirecting;
    const isReady = data.email.trim() !== '' && data.password !== '';
    const errorMessage = failed || flash?.error;
    const successMessage = flash?.success;

    return (
        <AuthSplitShell title={title || 'Cipta Sinergi Sejahtera - Masuk Akun'}>
            <div className="mb-4">
                <h1 className="h4 fw-bold text-body mb-1">Masuk Akun</h1>
                <p className="fs-sm text-body-secondary mb-0">
                    Belum punya akun?{' '}
                    <Link href="/register" className="auth-split-accent-link fw-medium">
                        Daftar sekarang
                    </Link>
                </p>
            </div>

            {successMessage && (
                <div className="alert alert-success py-2 px-3 fs-xs rounded-3 mb-3" role="alert">
                    {successMessage}
                </div>
            )}
            {errorMessage && (
                <div className="alert alert-danger py-2 px-3 fs-xs rounded-3 mb-3" role="alert">
                    {errorMessage}
                </div>
            )}

            <form onSubmit={handleSubmit} autoComplete="off" noValidate>
                <div className="mb-3">
                    <label htmlFor="email" className="form-label fs-sm fw-medium text-body mb-1">
                        Email <span className="text-danger">*</span>
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        autoComplete="off"
                        required
                        placeholder="Masukkan email"
                        value={data.email}
                        onChange={(e) => setData('email', e.target.value)}
                        className={`form-control rounded-2 py-2 bg-body text-body border-secondary-subtle ${
                            errors.email ? 'is-invalid' : ''
                        }`}
                    />
                    {errors.email && <div className="invalid-feedback d-block fs-xs">{errors.email}</div>}
                </div>

                <AuthPasswordInput
                    id="current-password"
                    name="password"
                    label="Kata Sandi"
                    value={data.password}
                    onChange={(e) => setData('password', e.target.value)}
                    placeholder="Masukkan kata sandi"
                    autoComplete="off"
                    error={errors.password}
                />

                <div className="d-flex align-items-center justify-content-between mb-4">
                    <Link href="/forgot-password" className="auth-split-accent-link fs-sm fw-medium">
                        Lupa Kata Sandi
                    </Link>

                    <div className="form-check mb-0">
                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            checked={data.remember}
                            onChange={(e) => setData('remember', e.target.checked)}
                            className="form-check-input cursor-pointer"
                        />
                        <label htmlFor="remember" className="form-check-label fs-xs text-body-secondary cursor-pointer">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <div>
                    <button
                        type="submit"
                        disabled={isLoading}
                        className={`btn auth-split-submit-btn rounded-pill px-4 py-2 fs-sm fw-semibold d-inline-flex align-items-center gap-2 ${
                            isReady ? 'is-ready' : ''
                        }`}
                    >
                        {isLoading && (
                            <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        )}
                        <span>{isLoading ? 'Memproses...' : 'Masuk'}</span>
                    </button>
                </div>
            </form>

            <AuthLoadingOverlay show={isLoading} label="Memproses login..." />
        </AuthSplitShell>
    );
}
