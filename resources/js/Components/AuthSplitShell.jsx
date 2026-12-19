import React, { useState } from 'react';
import AuthLayout from '../Layouts/AuthLayout';

export function AuthPasswordInput({
    id,
    name,
    label,
    value,
    onChange,
    placeholder = 'Masukkan kata sandi',
    autoComplete = 'current-password',
    error,
    required = true,
}) {
    const [show, setShow] = useState(false);

    return (
        <div className="mb-2 pb-1">
            <label htmlFor={id} className="form-label fs-sm fw-medium text-body mb-1">
                {label} {required && <span className="text-danger">*</span>}
            </label>
            <div className="position-relative">
                <input
                    id={id}
                    type={show ? 'text' : 'password'}
                    name={name}
                    autoComplete={autoComplete}
                    required={required}
                    placeholder={placeholder}
                    value={value}
                    onChange={onChange}
                    className={`form-control rounded-2 py-2 pe-5 bg-body text-body border-secondary-subtle ${
                        error ? 'is-invalid' : ''
                    }`}
                />
                <button
                    type="button"
                    onClick={() => setShow((prev) => !prev)}
                    aria-pressed={show}
                    aria-label={show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'}
                    className="btn btn-link position-absolute top-50 end-0 translate-middle-y text-body-secondary text-decoration-none px-3 py-1 border-0"
                >
                    <i className={`fa-regular ${show ? 'fa-eye' : 'fa-eye-slash'} fs-sm`}></i>
                </button>
            </div>
            {error && <div className="invalid-feedback d-block fs-xs">{error}</div>}
        </div>
    );
}

export default function AuthSplitShell({ title, children }) {
    return (
        <AuthLayout title={title}>
            <style>{`
                .auth-split-root {
                    min-height: 100vh;
                    min-height: 100dvh;
                    overflow-x: hidden;
                }
                @media (min-width: 992px) {
                    .auth-split-root,
                    .auth-split-row {
                        height: 100vh;
                        height: 100dvh;
                        overflow: hidden;
                    }
                    .auth-split-form-pane {
                        height: 100%;
                        overflow-y: auto;
                        scrollbar-width: none;
                    }
                    .auth-split-form-pane::-webkit-scrollbar {
                        display: none;
                    }
                }
                .auth-split-accent-link {
                    color: #125ca6;
                    text-decoration: none;
                    transition: color 0.15s ease;
                }
                .auth-split-accent-link:hover {
                    color: #0d4b8a;
                    text-decoration: underline;
                }
                .auth-split-submit-btn {
                    background-color: #6b9fd4;
                    border-color: #6b9fd4;
                    color: #ffffff;
                    transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
                }
                .auth-split-submit-btn.is-ready {
                    background-color: #125ca6;
                    border-color: #125ca6;
                    box-shadow: 0 6px 16px rgba(18, 92, 166, 0.28);
                }
                .auth-split-submit-btn:hover:not(:disabled) {
                    background-color: #0d4b8a;
                    border-color: #0d4b8a;
                    color: #ffffff;
                    transform: translateY(-1px);
                }
                .auth-split-submit-btn:disabled {
                    opacity: 0.72;
                    cursor: not-allowed;
                }
                .auth-split-dashes {
                    position: absolute;
                    top: 0;
                    right: 0;
                    width: 88px;
                    height: 100%;
                    pointer-events: none;
                    opacity: 0.75;
                }
                .auth-split-illustration-pane {
                    background: linear-gradient(145deg, #125ca6 0%, #0d4b8a 100%);
                }
            `}</style>

            <div className="container-fluid p-0 auth-split-root">
                <div className="row g-0 auth-split-row min-vh-100">
                    {/* Left Panel: Form */}
                    <div className="col-12 col-lg-6 auth-split-form-pane d-flex flex-column justify-content-center bg-body position-relative px-4 px-sm-5 py-4">
                        {/* Subtle diagonal dashes near right edge */}
                        <svg
                            className="auth-split-dashes d-none d-lg-block"
                            viewBox="0 0 96 900"
                            fill="none"
                            preserveAspectRatio="none"
                            aria-hidden="true"
                        >
                            {[
                                [64, 120, '#38bdf8'], [82, 165, '#cbd5e1'], [52, 220, '#94a3b8'],
                                [78, 285, '#38bdf8'], [45, 340, '#cbd5e1'], [72, 410, '#38bdf8'],
                                [58, 470, '#94a3b8'], [84, 535, '#38bdf8'], [48, 600, '#cbd5e1'],
                                [74, 665, '#38bdf8'], [56, 730, '#94a3b8'], [80, 795, '#38bdf8'],
                                [62, 850, '#cbd5e1'],
                            ].map(([x, y, color], idx) => (
                                <line
                                    key={idx}
                                    x1={x}
                                    y1={y}
                                    x2={x + 8}
                                    y2={y + 6}
                                    stroke={color}
                                    strokeWidth="2.5"
                                    strokeLinecap="round"
                                />
                            ))}
                        </svg>

                        <div className="mx-auto w-100 position-relative z-1" style={{ maxWidth: '410px' }}>
                            <div className="mb-3 pb-1">
                                <img
                                    src="/images/CSS _ logo with text.png"
                                    alt="PT. Cipta Sinergi Sejahtera"
                                    className="logo-light img-fluid"
                                    style={{ maxHeight: '40px', width: 'auto' }}
                                />
                                <img
                                    src="/images/your-company-logo-with-text-white.png"
                                    alt="PT. Cipta Sinergi Sejahtera"
                                    className="logo-dark img-fluid"
                                    style={{ maxHeight: '40px', width: 'auto' }}
                                />
                            </div>

                            {children}
                        </div>
                    </div>

                    {/* Right Panel: Isometric Port & Container Ship Illustration */}
                    <div className="col-lg-6 d-none d-lg-block auth-split-illustration-pane position-relative overflow-hidden p-0 h-100">
                        <img
                            src="/images/auth-depo-illustration.jpg"
                            alt="Ilustrasi Depo Kontainer & Pelabuhan"
                            className="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                        />
                    </div>
                </div>
            </div>
        </AuthLayout>
    );
}
