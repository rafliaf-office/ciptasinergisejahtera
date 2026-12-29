import React, { useState } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import AuthLoadingOverlay from '../Components/AuthLoadingOverlay';

export default function AdminLayout({ title, children }) {
    const { auth } = usePage().props;
    const [mobileOpen, setMobileOpen] = useState(false);
    const [loggingOut, setLoggingOut] = useState(false);

    const handleLogout = (e) => {
        e.preventDefault();
        setLoggingOut(true);
        window.location.href = '/logout';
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
                        onClick={() => setMobileOpen(false)}
                        className="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-md-none"
                        style={{ zIndex: 110 }}
                    ></div>
                )}

                <aside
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

                <div className="flex-grow-1 d-flex flex-column overflow-hidden" style={{ minWidth: 0 }}>
                    <header className="app-topbar d-flex align-items-center justify-content-between px-3 d-md-none">
                        <div className="fs-4 fw-bold text-body">Depo Admin</div>
                        <button
                            type="button"
                            onClick={() => setMobileOpen((o) => !o)}
                            className="btn btn-sm btn-outline-secondary border-0 p-2"
                            aria-label="Open Sidebar"
                        >
                            <i className="fa-solid fa-bars fs-4" aria-hidden="true"></i>
                        </button>
                    </header>

                    <main className="flex-grow-1 d-flex flex-column overflow-y-auto p-3 p-lg-5">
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
