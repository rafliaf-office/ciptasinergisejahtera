import React, { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthSplitShell, { AuthPasswordInput } from '../../Components/AuthSplitShell';
import AuthLoadingOverlay from '../../Components/AuthLoadingOverlay';

export default function Register({ title }) {
    const [redirecting, setRedirecting] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/register', {
            preserveScroll: true,
            onSuccess: () => setRedirecting(true),
            onError: () => setRedirecting(false),
        });
    };

    const isLoading = processing || redirecting;
    const isReady =
        data.name.trim() !== '' &&
        data.email.trim() !== '' &&
        data.password !== '' &&
        data.password_confirmation !== '';

    return (
        <AuthSplitShell title={title || 'Cipta Sinergi Sejahtera - Daftar Akun'}>
            <div className="mb-3">
                <h1 className="h4 fw-bold text-body mb-1">Daftar Akun</h1>
                <p className="fs-sm text-body-secondary mb-0">
                    Sudah punya akun?{' '}
                    <Link href="/login" className="auth-split-accent-link fw-medium">
                        Masuk sekarang
                    </Link>
                </p>
            </div>

            <form onSubmit={handleSubmit} noValidate>
                <div className="mb-2 pb-1">
                    <label htmlFor="name" className="form-label fs-sm fw-medium text-body mb-1">
                        Nama Lengkap <span className="text-danger">*</span>
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        autoComplete="name"
                        required
                        placeholder="Masukkan nama lengkap"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        className={`form-control rounded-2 py-2 bg-body text-body border-secondary-subtle ${
                            errors.name ? 'is-invalid' : ''
                        }`}
                    />
                    {errors.name && <div className="invalid-feedback d-block fs-xs">{errors.name}</div>}
                </div>

                <div className="mb-2 pb-1">
                    <label htmlFor="email" className="form-label fs-sm fw-medium text-body mb-1">
                        Email <span className="text-danger">*</span>
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        autoComplete="email"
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
                    id="password"
                    name="password"
                    label="Kata Sandi"
                    value={data.password}
                    onChange={(e) => setData('password', e.target.value)}
                    placeholder="Minimal 6 karakter"
                    autoComplete="new-password"
                    error={errors.password}
                />

                <AuthPasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    label="Konfirmasi Kata Sandi"
                    value={data.password_confirmation}
                    onChange={(e) => setData('password_confirmation', e.target.value)}
                    placeholder="Ulangi kata sandi"
                    autoComplete="new-password"
                    error={errors.password_confirmation}
                />

                <div className="pt-1">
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
                        <span>{isLoading ? 'Mendaftar...' : 'Daftar'}</span>
                    </button>
                </div>
            </form>

            <AuthLoadingOverlay show={isLoading} label="Mendaftarkan akun..." />
        </AuthSplitShell>
    );
}
