import React, { useState, useEffect } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import AuthLoadingOverlay from '../Components/AuthLoadingOverlay';
import FullscreenToggleButton from '../Components/FullscreenToggleButton';
import { performLogout } from '../utils/authSession';

export default function AdminLayout({ title, children }) {
    const { auth, csrf_token, current_url } = usePage().props;
    const pathname = (current_url || (typeof window !== 'undefined' ? window.location.pathname : '/admin/dashboard')).split('?')[0];
    const [mobileOpen, setMobileOpen] = useState(false);
    const [loggingOut, setLoggingOut] = useState(false);

    useEffect(() => {
        setMobileOpen(false);
    }, [pathname]);

    useEffect(() => {
        if (typeof window === 'undefined') return undefined;
        const mq = window.matchMedia('(min-width: 992px)');
        const onMediaChange = (e) => {
            if (e.matches) setMobileOpen(false);
        };
        const onKey = (e) => {
            if (e.key === 'Escape') setMobileOpen(false);
        };
        mq.addEventListener?.('change', onMediaChange);
        document.addEventListener('keydown', onKey);
        return () => {
            mq.removeEventListener?.('change', onMediaChange);
            document.removeEventListener('keydown', onKey);
        };
    }, []);

    const handleLogout = (e) => {
        e.preventDefault();
        setLoggingOut(true);
        performLogout(csrf_token);
    };

    const user = auth?.user || {
        name: 'Admin',
        email: 'admin@depo.com',
    };

    return (
        <>
            <Head title={title || 'Admin - Cipta Sinergi Sejahtera'} />
            <div className="app-shell text-body">
                {mobileOpen && (
                    <div
                        data-sidebar-backdrop="true"
                        onClick={() => setMobileOpen(false)}
                        className="d-lg-none app-sidebar-backdrop"
                    ></div>
                )}

                <aside
                    id="sidebar"
                    className={`app-sidebar ${mobileOpen ? 'mobile-open' : ''}`}
                    data-bs-theme="dark"
                >
                    <div
                        className="d-flex align-items-center justify-content-between px-3 border-bottom flex-shrink-0"
                        style={{ height: '4rem' }}
                    >
                        <Link href="/admin/dashboard" className="d-flex align-items-center gap-2 text-decoration-none">
                            <img
                                src="/images/your-company-logo-white.png"
                                alt="Logo"
                                style={{ width: '2rem', height: '2rem', objectFit: 'contain' }}
                            />
                            <span className="fs-4 fw-bold text-white">Depo</span>
                        </Link>
                        <button
                            type="button"
                            onClick={() => setMobileOpen(false)}
                            className="d-lg-none btn btn-sm btn-link text-white-50 p-1 text-decoration-none"
                            aria-label="Tutup Menu"
                        >
                            <i className="fa-solid fa-xmark fs-5" aria-hidden="true"></i>
                        </button>
                    </div>

                    <nav className="flex-grow-1 d-flex flex-column gap-2 px-3 py-3 overflow-y-auto" aria-label="Navigasi Admin">
                        <Link
                            href="/admin/dashboard"
                            aria-current="page"
                            className="app-nav-link active"
                        >
                            <i className="fa-solid fa-house fs-6 text-center" style={{ width: '1.5rem' }} aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </Link>
                        <a
                            href="/logout"
                            onClick={handleLogout}
                            className="app-nav-link"
                        >
                            <i className="fa-solid fa-right-from-bracket fs-6 text-center" style={{ width: '1.5rem' }} aria-hidden="true"></i>
                            <span>Logout</span>
                        </a>
                    </nav>

                    <div className="border-top p-3 d-flex align-items-center gap-3">
                        <div
                            className="rounded-circle bg-secondary d-flex align-items-center justify-content-center fs-sm fw-semibold text-white flex-shrink-0"
                            style={{ width: '2.25rem', height: '2.25rem' }}
                        >
                            AD
                        </div>
                        <div className="flex-grow-1 overflow-hidden" style={{ minWidth: 0 }}>
                            <p className="fs-sm fw-medium text-white text-truncate mb-0">{user.name}</p>
                            <p className="fs-xs text-truncate text-body-secondary mb-0">{user.email}</p>
                        </div>
                    </div>
                </aside>

                <div className="flex-grow-1 d-flex flex-column" style={{ minWidth: 0 }}>
                    <header className="app-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 gap-2">
                        <div className="d-flex align-items-center gap-2">
                            <button
                                type="button"
                                onClick={() => setMobileOpen((o) => !o)}
                                aria-expanded={mobileOpen}
                                aria-controls="sidebar"
                                className="d-lg-none btn btn-sm btn-outline-secondary border-0 p-2"
                                aria-label="Open Sidebar"
                            >
                                <i className="fa-solid fa-bars fs-5" aria-hidden="true"></i>
                            </button>
                            <span className="d-lg-none fs-5 fw-bold text-body">Depo Admin</span>
                        </div>

                        <div className="d-flex align-items-center gap-1 gap-sm-2 flex-shrink-0">
                            <button
                                type="button"
                                data-theme-toggle
                                className="theme-toggle-btn d-inline-flex align-items-center justify-content-center rounded-circle border bg-body-tertiary text-body-secondary p-0 cursor-pointer"
                                style={{ width: '2.25rem', height: '2.25rem' }}
                                aria-label="Ganti mode tampilan"
                                title="Mode Malam / Mode Terang"
                            >
                                <span className="theme-option-dark align-items-center justify-content-center">
                                    <svg
                                        width="16"
                                        height="16"
                                        className="text-primary flex-shrink-0"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="2"
                                        aria-hidden="true"
                                    >
                                        <path
                                            strokeLinecap="round"
                                            strokeLinejoin="round"
                                            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"
                                        />
                                    </svg>
                                    <span className="visually-hidden">Aktifkan mode malam</span>
                                </span>
                                <span className="theme-option-light align-items-center justify-content-center">
                                    <svg
                                        width="16"
                                        height="16"
                                        className="text-warning flex-shrink-0"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="2"
                                        aria-hidden="true"
                                    >
                                        <path
                                            strokeLinecap="round"
                                            strokeLinejoin="round"
                                            d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                        />
                                    </svg>
                                    <span className="visually-hidden">Aktifkan mode terang</span>
                                </span>
                            </button>

                            <FullscreenToggleButton />
                        </div>
                    </header>

                    <main className="flex-grow-1 d-flex flex-column p-3 p-md-4 p-xl-5 bg-body-tertiary">
                        <div className="container-xl w-100 mx-auto">
                            {children}
                        </div>
                    </main>
                </div>
            </div>
            <AuthLoadingOverlay show={loggingOut} label="Sedang keluar..." />
        </>
    );
}
