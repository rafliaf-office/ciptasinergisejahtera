import React, { useState, useEffect } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import AuthLoadingOverlay from '../Components/AuthLoadingOverlay';
import FlashAlerts from '../Components/FlashAlerts';
import FilePreviewModal from '../Components/FilePreviewModal';
import FullscreenToggleButton from '../Components/FullscreenToggleButton';
import { performLogout } from '../utils/authSession';

export default function CustomerLayout({ title, children }) {
    const { auth, csrf_token, current_url } = usePage().props;
    const pathname = (current_url || (typeof window !== 'undefined' ? window.location.pathname : '/customer/dashboard')).split('?')[0];

    const [isCollapsed, setIsCollapsed] = useState(() => {
        if (typeof window !== 'undefined') {
            try {
                return localStorage.getItem('sidebar_collapsed_customer') === 'true';
            } catch (e) {
                return false;
            }
        }
        return false;
    });

    const [mobileDrawerOpen, setMobileDrawerOpen] = useState(false);
    const [profileOpen, setProfileOpen] = useState(false);
    const [loggingOut, setLoggingOut] = useState(false);
    const profileWrapperRef = React.useRef(null);

    useEffect(() => {
        setMobileDrawerOpen(false);
        setProfileOpen(false);
    }, [pathname]);

    useEffect(() => {
        if (typeof window === 'undefined') return undefined;
        const mq = window.matchMedia('(min-width: 992px)');
        const onMediaChange = (e) => {
            if (e.matches) {
                setMobileDrawerOpen(false);
            }
        };
        const onKey = (e) => {
            if (e.key === 'Escape') {
                setMobileDrawerOpen(false);
            }
        };
        mq.addEventListener?.('change', onMediaChange);
        document.addEventListener('keydown', onKey);
        return () => {
            mq.removeEventListener?.('change', onMediaChange);
            document.removeEventListener('keydown', onKey);
        };
    }, []);

    useEffect(() => {
        if (!profileOpen) return undefined;
        const onClickOutside = (e) => {
            if (profileWrapperRef.current && !profileWrapperRef.current.contains(e.target)) {
                setProfileOpen(false);
            }
        };
        const onKey = (e) => {
            if (e.key === 'Escape') setProfileOpen(false);
        };
        document.addEventListener('mousedown', onClickOutside);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onClickOutside);
            document.removeEventListener('keydown', onKey);
        };
    }, [profileOpen]);

    const handleLogout = (e) => {
        e.preventDefault();
        setProfileOpen(false);
        setLoggingOut(true);
        performLogout(csrf_token);
    };
    const [flyoutOpen, setFlyoutOpen] = useState(false);
    const flyoutTimerRef = React.useRef(null);

    const handleFlyoutEnter = () => {
        if (!isCollapsed) return;
        if (flyoutTimerRef.current) {
            clearTimeout(flyoutTimerRef.current);
            flyoutTimerRef.current = null;
        }
        setFlyoutOpen(true);
    };

    const handleFlyoutLeave = () => {
        if (!isCollapsed) return;
        if (flyoutTimerRef.current) clearTimeout(flyoutTimerRef.current);
        flyoutTimerRef.current = setTimeout(() => setFlyoutOpen(false), 180);
    };

    const isContainerSection = pathname.startsWith('/customer/container');
    const [containerOpen, setContainerOpen] = useState(isContainerSection);

    useEffect(() => {
        setContainerOpen(isContainerSection);
    }, [pathname, isContainerSection]);

    useEffect(() => {
        try {
            localStorage.setItem('sidebar_collapsed_customer', isCollapsed ? 'true' : 'false');
        } catch (e) {}
    }, [isCollapsed]);

    const user = auth?.user || {
        name: 'Pelanggan',
        email: 'customer@depo.com',
        avatar_url: 'https://ui-avatars.com/api/?name=Customer&background=6366f1&color=ffffff',
    };

    const containerItems = [
        {
            label: 'Master Container',
            href: '/customer/containers',
            icon: 'fa-solid fa-box',
            isActive: pathname.startsWith('/customer/containers'),
        },
        {
            label: 'Kategori Container',
            href: '/customer/container-categories',
            icon: 'fa-solid fa-tags',
            isActive: pathname.startsWith('/customer/container-categories'),
        },
        {
            label: 'Grade Container',
            href: '/customer/container-grades',
            icon: 'fa-solid fa-award',
            isActive: pathname.startsWith('/customer/container-grades'),
        },
    ];

    return (
        <>
            <Head title={title || 'Customer Portal - Cipta Sinergi Sejahtera'} />
            <div className="app-shell">
                {mobileDrawerOpen && (
                    <div
                        data-sidebar-backdrop="true"
                        onClick={() => setMobileDrawerOpen(false)}
                        className="d-lg-none app-sidebar-backdrop"
                    ></div>
                )}

                <aside
                    id="sidebar"
                    className={`app-sidebar ${isCollapsed ? 'collapsed px-lg-2 py-3' : 'p-3'} ${
                        mobileDrawerOpen ? 'mobile-open p-3' : ''
                    }`}
                >
                    <div className="d-flex flex-column h-100">
                        {/* Header */}
                        <div
                            className={`d-flex align-items-center justify-content-between ${
                                isCollapsed ? 'flex-lg-column justify-content-lg-center gap-lg-2 px-2 px-lg-0' : 'px-2'
                            } py-2 mb-3`}
                        >
                            <Link
                                href="/customer/dashboard"
                                className="d-flex align-items-center gap-2 text-decoration-none overflow-hidden"
                                title="Depo"
                            >
                                <img
                                    src="/images/your-company-logo.png"
                                    alt="Cipta Sinergi Sejahtera"
                                    className="logo-light flex-shrink-0"
                                    style={{ width: '2.25rem', height: '2.25rem', objectFit: 'contain' }}
                                />
                                <img
                                    src="/images/your-company-logo-white.png"
                                    alt="Cipta Sinergi Sejahtera"
                                    className="logo-dark flex-shrink-0"
                                    style={{ width: '2.25rem', height: '2.25rem', objectFit: 'contain' }}
                                />
                                <span
                                    className={`fw-bold fs-5 text-body text-nowrap ${
                                        isCollapsed ? 'd-lg-none' : ''
                                    }`}
                                >
                                    Depo
                                </span>
                            </Link>

                            <div className="d-flex align-items-center justify-content-center gap-1">
                                <button
                                    type="button"
                                    onClick={() => setIsCollapsed((c) => !c)}
                                    className="btn btn-sm btn-outline-secondary border-0 d-none d-lg-inline-flex align-items-center justify-content-center p-0 cursor-pointer"
                                    style={{ width: '2rem', height: '2rem' }}
                                    title="Minimize / Expand Sidebar"
                                    aria-label="Minimize atau Expand Sidebar"
                                >
                                    <i
                                        className={`fa-solid ${
                                            isCollapsed ? 'fa-angles-right' : 'fa-angles-left'
                                        } fs-sm`}
                                        aria-hidden="true"
                                    ></i>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setMobileDrawerOpen(false)}
                                    className="btn btn-sm btn-outline-secondary border-0 d-lg-none p-1"
                                    aria-label="Tutup Menu"
                                >
                                    <i className="fa-solid fa-xmark fs-5" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        {/* Navigation */}
                        <nav
                            aria-label="Navigasi Portal Pelanggan"
                            className={`d-flex flex-column gap-1 flex-grow-1 ${
                                isCollapsed && !mobileDrawerOpen ? 'overflow-visible' : 'overflow-y-auto overflow-x-hidden'
                            } pe-1`}
                        >
                            {/* Dashboard */}
                            <div className="position-relative">
                                <Link
                                    href="/customer/dashboard"
                                    aria-current={pathname === '/customer/dashboard' ? 'page' : undefined}
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-lg-center px-lg-0' : ''
                                    } ${pathname === '/customer/dashboard' ? 'active' : ''}`}
                                >
                                    <i className="fa-solid fa-house fs-6 text-center flex-shrink-0" style={{ width: '1.5rem' }} aria-hidden="true"></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>Dashboard</span>
                                </Link>
                            </div>

                            {/* Container Group */}
                            <div
                                className="position-relative"
                                onMouseEnter={handleFlyoutEnter}
                                onMouseLeave={handleFlyoutLeave}
                            >
                                <button
                                    type="button"
                                    aria-expanded={!(isCollapsed && !mobileDrawerOpen) ? containerOpen : flyoutOpen}
                                    aria-controls="customer-container-submenu"
                                    onClick={() => {
                                        if (isCollapsed && !mobileDrawerOpen) setFlyoutOpen((o) => !o);
                                        else setContainerOpen((o) => !o);
                                    }}
                                    className={`app-nav-link w-100 border-0 bg-transparent cursor-pointer ${
                                        isCollapsed ? 'justify-content-between justify-content-lg-center px-lg-0' : 'justify-content-between'
                                    } ${isContainerSection ? 'active' : ''}`}
                                >
                                    <div
                                        className={`d-flex align-items-center ${isCollapsed ? 'gap-3 gap-lg-0 justify-content-lg-center' : 'gap-3'}`}
                                        style={{ minWidth: 0 }}
                                    >
                                        <i className="fa-solid fa-boxes-stacked fs-6 text-center flex-shrink-0" style={{ width: '1.5rem' }} aria-hidden="true"></i>
                                        {(!isCollapsed || mobileDrawerOpen) && (
                                            <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>Container</span>
                                        )}
                                    </div>
                                    {(!isCollapsed || mobileDrawerOpen) && (
                                        <i
                                            className={`fa-solid fa-chevron-down fs-xs text-body-secondary ${
                                                isCollapsed ? 'd-lg-none' : ''
                                            } ${containerOpen ? 'text-primary' : ''}`}
                                            style={{
                                                transition: 'transform 0.2s ease',
                                                transform: containerOpen ? 'rotate(180deg)' : 'none',
                                            }}
                                            aria-hidden="true"
                                        ></i>
                                    )}
                                </button>

                                {!(isCollapsed && !mobileDrawerOpen) && containerOpen && (
                                    <div id="customer-container-submenu" className={`d-flex flex-column gap-1 ps-3 pe-1 pt-1 ${isCollapsed ? 'd-lg-none' : ''}`}>
                                        {containerItems.map((sub) => (
                                            <Link
                                                key={sub.href}
                                                href={sub.href}
                                                aria-current={sub.isActive ? 'page' : undefined}
                                                className={`app-nav-link py-2 fs-xs ${sub.isActive ? 'active' : ''}`}
                                            >
                                                <i className={`${sub.icon} fs-2xs text-center flex-shrink-0`} style={{ width: '1rem' }} aria-hidden="true"></i>
                                                <span className="text-truncate">{sub.label}</span>
                                            </Link>
                                        ))}
                                    </div>
                                )}

                                {isCollapsed && (
                                    <div
                                        className={`d-none d-lg-block app-flyout ${
                                            flyoutOpen ? 'opacity-100' : 'opacity-0'
                                        }`}
                                        style={{
                                            pointerEvents: flyoutOpen ? 'auto' : 'none',
                                            transition: 'opacity 0.15s ease, transform 0.15s ease',
                                            transform: flyoutOpen ? 'scale(1)' : 'scale(0.95)',
                                        }}
                                    >
                                        <div className="px-3 py-1 fs-2xs fw-bold text-uppercase text-body-secondary border-bottom mb-1">
                                            Container
                                        </div>
                                        {containerItems.map((sub) => (
                                            <Link
                                                key={sub.href}
                                                href={sub.href}
                                                aria-current={sub.isActive ? 'page' : undefined}
                                                className={`app-nav-link py-2 fs-xs ${sub.isActive ? 'active' : ''}`}
                                            >
                                                <i className={`${sub.icon} fs-2xs text-center`} style={{ width: '1rem' }} aria-hidden="true"></i>
                                                <span>{sub.label}</span>
                                            </Link>
                                        ))}
                                    </div>
                                )}
                            </div>

                        </nav>

                        {/* Footer Settings / Profile Link */}
                        <div className="border-top pt-2 mt-auto flex-shrink-0">
                            <div className="position-relative">
                                <Link
                                    href="/customer/profile"
                                    aria-current={pathname.startsWith('/customer/profile') ? 'page' : undefined}
                                    title="Pengaturan Profil"
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-lg-center px-lg-0' : ''
                                    } ${pathname.startsWith('/customer/profile') ? 'active' : ''}`}
                                >
                                    <i className="fa-solid fa-user-gear fs-6 text-center flex-shrink-0" style={{ width: '1.5rem' }} aria-hidden="true"></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>Pengaturan</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </aside>

                {/* Main Content */}
                <div className="flex-grow-1 d-flex flex-column bg-body" style={{ minWidth: 0 }}>
                    <header className="app-topbar d-flex align-items-center justify-content-between px-2 px-sm-3 px-lg-4 gap-2 gap-md-3">
                        <div className="d-flex align-items-center gap-2 gap-md-3 flex-grow-1" style={{ minWidth: 0 }}>
                            <button
                                type="button"
                                onClick={() => setMobileDrawerOpen(true)}
                                aria-expanded={mobileDrawerOpen}
                                aria-controls="sidebar"
                                className="btn btn-sm btn-outline-secondary border-0 d-lg-none p-2 flex-shrink-0"
                                aria-label="Buka Menu"
                            >
                                <i className="fa-solid fa-bars fs-5" aria-hidden="true"></i>
                            </button>
                            <Link
                                href="/customer/dashboard"
                                className="d-flex d-lg-none align-items-center gap-2 text-decoration-none flex-shrink-0"
                                title="Depo"
                            >
                                <img
                                    src="/images/your-company-logo.png"
                                    alt="CSS"
                                    className="logo-light object-fit-contain"
                                    style={{ width: '1.75rem', height: '1.75rem' }}
                                />
                                <img
                                    src="/images/your-company-logo-white.png"
                                    alt="CSS"
                                    className="logo-dark object-fit-contain"
                                    style={{ width: '1.75rem', height: '1.75rem' }}
                                />
                                <span className="fw-bold fs-6 text-body d-none d-sm-inline">Depo</span>
                            </Link>
                            <div className="d-none d-sm-flex flex-grow-1 align-items-center gap-2 text-body-secondary" style={{ maxWidth: '24rem', minWidth: 0 }}>
                                <i className="fa-solid fa-magnifying-glass fs-sm flex-shrink-0" aria-hidden="true"></i>
                                <input autoComplete="off"
                                    type="search"
                                    placeholder="Search..."
                                    aria-label="Cari di portal pelanggan"
                                    className="form-control form-control-sm border-0 shadow-none bg-transparent text-body w-100"
                                />
                            </div>
                        </div>
                        <div className="d-flex align-items-center gap-1 gap-sm-2 gap-md-3 flex-shrink-0">
                            <span className="d-none d-xl-inline-flex align-items-center gap-1 badge rounded-pill badge-soft-indigo fs-2xs fw-bold px-2 py-1">
                                <i className="fa-brands fa-react animate-spin" style={{ animationDuration: '8s' }} aria-hidden="true"></i>
                                <span>React 19 + Inertia</span>
                            </span>

                            <button
                                type="button"
                                data-theme-toggle
                                className="theme-toggle-btn d-inline-flex align-items-center justify-content-center rounded-circle border bg-body-tertiary text-body-secondary cursor-pointer p-0"
                                style={{ width: '2.25rem', height: '2.25rem' }}
                                aria-label="Ganti mode tampilan"
                                title="Mode Malam / Mode Terang"
                            >
                                <span className="theme-option-dark align-items-center justify-content-center">
                                    <svg width="16" height="16" className="text-primary flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                                    </svg>
                                </span>
                                <span className="theme-option-light align-items-center justify-content-center">
                                    <svg width="16" height="16" className="text-warning flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                                    </svg>
                                </span>
                            </button>

                            <FullscreenToggleButton />

                            <div className="d-none d-sm-block vr my-auto" style={{ height: '1.5rem' }}></div>

                            <div className="position-relative" ref={profileWrapperRef}>
                                <button
                                    type="button"
                                    aria-expanded={profileOpen}
                                    onClick={() => setProfileOpen((o) => !o)}
                                    className="btn btn-sm border-0 d-flex align-items-center gap-2 gap-md-3 p-1 rounded-3 text-start cursor-pointer"
                                >
                                    <img
                                        className="rounded-circle object-fit-cover bg-body-secondary"
                                        style={{ width: '2rem', height: '2rem' }}
                                        src={user.avatar_url}
                                        alt={user.name}
                                    />
                                    <span className="d-none d-sm-inline fs-sm fw-semibold text-body">
                                        {user.name}
                                    </span>
                                    <i
                                        className="d-none d-sm-inline fa-solid fa-chevron-down fs-xs text-body-secondary"
                                        style={{
                                            transition: 'transform 0.2s ease',
                                            transform: profileOpen ? 'rotate(180deg)' : 'none',
                                        }}
                                        aria-hidden="true"
                                    ></i>
                                </button>
                                {profileOpen && (
                                    <div
                                        className="dropdown-menu show position-absolute end-0 mt-2 p-2 rounded-3 shadow-lg border"
                                        style={{ minWidth: '12rem', maxWidth: 'calc(100dvw - 1.5rem)', zIndex: 1060 }}
                                    >
                                        <Link
                                            href="/customer/profile"
                                            className="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fs-sm"
                                        >
                                            <i className="fa-regular fa-user fs-xs text-center" style={{ width: '1rem' }} aria-hidden="true"></i>
                                            <span>Profil Saya</span>
                                        </Link>
                                        <Link
                                            href="/customer/profile/password"
                                            className="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fs-sm"
                                        >
                                            <i className="fa-solid fa-key fs-xs text-center" style={{ width: '1rem' }} aria-hidden="true"></i>
                                            <span>Ubah Password</span>
                                        </Link>
                                        <hr className="dropdown-divider my-1" />
                                        <a
                                            href="/logout"
                                            onClick={handleLogout}
                                            className="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fs-sm text-danger"
                                        >
                                            <i className="fa-solid fa-right-from-bracket fs-xs text-center" style={{ width: '1rem' }} aria-hidden="true"></i>
                                            <span>Sign out</span>
                                        </a>
                                    </div>
                                )}
                            </div>
                        </div>
                    </header>

                    <main className="flex-grow-1 p-3 p-md-4 bg-body-tertiary position-relative" style={{ zIndex: 2 }}>
                        {children}
                    </main>

                    <footer
                        className="px-3 px-md-4 py-3 border-top border-secondary-subtle bg-body fs-xs text-body-secondary d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 position-relative"
                        style={{ zIndex: 1 }}
                    >
                        <span>
                            &copy; {new Date().getFullYear()}{' '}
                            <strong className="text-body">PT. Cipta Sinergi Sejahtera</strong>. All rights reserved.
                        </span>
                        <span>Depo &amp; Warehouse Management System</span>
                    </footer>
                </div>
            </div>
            <AuthLoadingOverlay show={loggingOut} label="Sedang keluar..." />
            <FlashAlerts />
            <FilePreviewModal />
        </>
    );
}
