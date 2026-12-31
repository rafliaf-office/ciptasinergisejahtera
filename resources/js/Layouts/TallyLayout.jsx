import React, { useState, useEffect, useRef } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import AuthLoadingOverlay from '../Components/AuthLoadingOverlay';
import FlashAlerts from '../Components/FlashAlerts';
import FilePreviewModal from '../Components/FilePreviewModal';
import AppBreadcrumb from '../Components/AppBreadcrumb';
import FullscreenToggleButton from '../Components/FullscreenToggleButton';
import { performLogout } from '../utils/authSession';

function SmartNavLink({ href, isActive, className, children, title }) {
    const ariaCurrent = isActive ? 'page' : undefined;
    if (href && href.startsWith('/') && !href.startsWith('/logout')) {
        return (
            <Link href={href} className={className} title={title} aria-current={ariaCurrent}>
                {children}
            </Link>
        );
    }
    return (
        <a href={href} className={className} title={title} aria-current={ariaCurrent}>
            {children}
        </a>
    );
}

export default function TallyLayout({ title, breadcrumbs = null, children }) {
    const { auth, csrf_token, current_url } = usePage().props;
    const pathname = (current_url || (typeof window !== 'undefined' ? window.location.pathname : '/tally/dashboard')).split('?')[0];

    const [isCollapsed, setIsCollapsed] = useState(() => {
        if (typeof window !== 'undefined') {
            try {
                return localStorage.getItem('sidebar_collapsed') === 'true';
            } catch (e) {
                return false;
            }
        }
        return false;
    });

    const [mobileDrawerOpen, setMobileDrawerOpen] = useState(false);
    const [profileOpen, setProfileOpen] = useState(false);
    const [loggingOut, setLoggingOut] = useState(false);
    const profileWrapperRef = useRef(null);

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
            if (isCollapsed && e.matches) {
                document.documentElement.classList.add('sidebar-is-collapsed');
            } else {
                document.documentElement.classList.remove('sidebar-is-collapsed');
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
    }, [isCollapsed]);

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

    const [hoveredGroup, setHoveredGroup] = useState(null);
    const [flyoutTopOffsets, setFlyoutTopOffsets] = useState({});
    const hoverTimeoutRef = useRef(null);
    const groupRefs = useRef({});
    const flyoutRefs = useRef({});

    const updateFlyoutPosition = (key) => {
        if (typeof window === 'undefined' || !isCollapsed) return;
        const containerEl = groupRefs.current[key];
        const flyoutEl = flyoutRefs.current[key];
        if (!containerEl || !flyoutEl) return;

        const margin = 12;
        const containerRect = containerEl.getBoundingClientRect();
        const maxAllowedHeight = window.innerHeight - margin * 2;
        const flyoutHeight = Math.min(flyoutEl.scrollHeight || flyoutEl.offsetHeight || 360, maxAllowedHeight);

        let targetTop = containerRect.top;
        if (targetTop + flyoutHeight > window.innerHeight - margin) {
            targetTop = window.innerHeight - margin - flyoutHeight;
        }
        if (targetTop < margin) {
            targetTop = margin;
        }

        const relativeTop = Math.round(targetTop - containerRect.top);
        setFlyoutTopOffsets((prev) => (prev[key] === relativeTop ? prev : { ...prev, [key]: relativeTop }));
    };

    const handleGroupMouseEnter = (key) => {
        if (!isCollapsed) return;
        if (hoverTimeoutRef.current) {
            clearTimeout(hoverTimeoutRef.current);
            hoverTimeoutRef.current = null;
        }
        if (typeof document !== 'undefined' && document.activeElement?.tagName === 'SELECT') {
            document.activeElement.blur();
        }
        updateFlyoutPosition(key);
        setHoveredGroup(key);
    };

    const handleGroupMouseLeave = (key) => {
        if (!isCollapsed) return;
        if (hoverTimeoutRef.current) {
            clearTimeout(hoverTimeoutRef.current);
        }
        hoverTimeoutRef.current = setTimeout(() => {
            setHoveredGroup((curr) => (curr === key ? null : curr));
        }, 180);
    };

    const isMasterDataSection = pathname.startsWith('/tally/master-data');
    const isContainerSection = pathname.startsWith('/tally/container/');

    const [openMenus, setOpenMenus] = useState({
        master_data: isMasterDataSection,
        container: isContainerSection,
    });

    useEffect(() => {
        setOpenMenus({
            master_data: isMasterDataSection,
            container: isContainerSection,
        });
    }, [pathname, isMasterDataSection, isContainerSection]);

    useEffect(() => {
        try {
            localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
            if (isCollapsed && window.innerWidth >= 992) {
                document.documentElement.classList.add('sidebar-is-collapsed');
            } else {
                document.documentElement.classList.remove('sidebar-is-collapsed');
            }
        } catch (e) {}
    }, [isCollapsed]);

    const toggleAccordion = (key) => {
        setOpenMenus((prev) => ({ ...prev, [key]: !prev[key] }));
    };

    const user = auth?.user || {
        name: 'Petugas Tally',
        email: 'tally@depo.com',
        role: 'tally',
        avatar_url: 'https://ui-avatars.com/api/?name=Tally&background=0d9488&color=fff&bold=true',
    };

    const masterDataGroup = {
        key: 'master_data',
        label: 'Master Data',
        icon: 'fa-solid fa-database',
        isActive: isMasterDataSection,
        items: [
            {
                label: 'Kontainer',
                href: '/tally/master-data/container',
                icon: 'fa-solid fa-list-check',
                isActive: pathname === '/tally/master-data/container',
            },
            {
                label: 'Komoditi',
                href: '/tally/master-data/komoditi',
                icon: 'fa-solid fa-boxes-packing',
                isActive: pathname.startsWith('/tally/master-data/komoditi'),
            },
        ],
    };

    const containerGroup = {
        key: 'container',
        label: 'Kontainer',
        icon: 'fa-solid fa-boxes-stacked',
        isActive: isContainerSection,
        items: [
            {
                label: 'Kontainer MLO',
                href: '/tally/container/mlo',
                icon: 'fa-solid fa-ship',
                isActive: pathname.startsWith('/tally/container/mlo'),
            },
            {
                label: 'Container Washing',
                href: '/tally/container/washing',
                icon: 'fa-solid fa-soap',
                isActive: pathname.startsWith('/tally/container/washing'),
            },
        ],
    };

    const renderNavGroup = (group) => {
        const isOpen = openMenus[group.key];
        const effectiveCollapsed = isCollapsed && !mobileDrawerOpen;
        const isFlyoutOpen = effectiveCollapsed && hoveredGroup === group.key;
        const menuId = `submenu-${group.key}`;
        const flyoutTop = flyoutTopOffsets[group.key] ?? 0;

        return (
            <div
                key={group.key}
                ref={(el) => {
                    groupRefs.current[group.key] = el;
                }}
                className="position-relative"
                onMouseEnter={() => handleGroupMouseEnter(group.key)}
                onMouseLeave={() => handleGroupMouseLeave(group.key)}
            >
                <button
                    type="button"
                    aria-expanded={!effectiveCollapsed ? isOpen : isFlyoutOpen}
                    aria-controls={menuId}
                    onClick={() => {
                        if (effectiveCollapsed) {
                            updateFlyoutPosition(group.key);
                            setHoveredGroup((curr) => (curr === group.key ? null : group.key));
                        } else {
                            toggleAccordion(group.key);
                        }
                    }}
                    className={`w-100 app-nav-link cursor-pointer ${
                        isCollapsed
                            ? 'justify-content-between justify-content-lg-center px-lg-0 py-lg-2'
                            : 'justify-content-between'
                    } ${group.isActive ? 'active' : ''}`}
                >
                    <div
                        className={`d-flex align-items-center ${
                            isCollapsed ? 'gap-3 gap-lg-0 justify-content-lg-center' : 'gap-3'
                        }`}
                        style={{ minWidth: 0 }}
                    >
                        <i
                            className={`${group.icon} fs-6 text-center flex-shrink-0`}
                            style={{ width: '1.5rem' }}
                            aria-hidden="true"
                        ></i>
                        {(!isCollapsed || mobileDrawerOpen) && (
                            <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>{group.label}</span>
                        )}
                    </div>
                    {(!isCollapsed || mobileDrawerOpen) && (
                        <i
                            className={`fa-solid fa-chevron-down fs-xs ${
                                isCollapsed ? 'd-lg-none' : ''
                            } ${isOpen ? 'text-primary' : 'text-body-secondary'}`}
                            style={{
                                transition: 'transform 0.2s ease',
                                transform: isOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                            }}
                            aria-hidden="true"
                        ></i>
                    )}
                </button>

                {/* Expanded Accordion Menu */}
                {!effectiveCollapsed && isOpen && (
                    <div
                        id={menuId}
                        className={`d-flex flex-column gap-1 pe-1 pt-1 overflow-hidden ${isCollapsed ? 'd-lg-none' : ''}`}
                        style={{ paddingLeft: '2.25rem' }}
                    >
                        {group.items.map((sub) => (
                            <SmartNavLink
                                key={sub.href}
                                href={sub.href}
                                isActive={sub.isActive}
                                className={`app-nav-link gap-2 px-3 py-2 fs-xs rounded-2 ${
                                    sub.isActive ? 'active fw-semibold' : ''
                                }`}
                            >
                                <span
                                    className={`rounded-circle flex-shrink-0 ${
                                        sub.isActive ? 'bg-primary' : 'bg-secondary-subtle'
                                    }`}
                                    style={{ width: '0.375rem', height: '0.375rem' }}
                                ></span>
                                <span>{sub.label}</span>
                            </SmartNavLink>
                        ))}
                    </div>
                )}

                {/* Collapsed Flyout Menu */}
                {isCollapsed && (
                    <div
                        style={{
                            top: `${flyoutTop}px`,
                            left: '100%',
                            zIndex: 1060,
                            transition: 'opacity 0.15s ease, transform 0.15s ease',
                            transform: isFlyoutOpen ? 'scale(1)' : 'scale(0.95)',
                            pointerEvents: isFlyoutOpen ? 'auto' : 'none',
                        }}
                        className={`d-none d-lg-block position-absolute ps-3 ${
                            isFlyoutOpen ? 'opacity-100' : 'opacity-0'
                        }`}
                    >
                        <div
                            ref={(el) => {
                                flyoutRefs.current[group.key] = el;
                            }}
                            className="app-flyout position-static d-flex flex-column overflow-hidden p-2 rounded-4 shadow-lg"
                            style={{ width: '15rem', maxHeight: 'calc(100vh - 1.5rem)' }}
                        >
                            <div className="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center gap-2 bg-body">
                                <i className={`${group.icon} text-primary fs-xs`} aria-hidden="true"></i>
                                <span className="text-body">{group.label}</span>
                            </div>
                            <div className="d-flex flex-column gap-1">
                                {group.items.map((sub) => (
                                    <SmartNavLink
                                        key={sub.href}
                                        href={sub.href}
                                        isActive={sub.isActive}
                                        className={`app-nav-link gap-2 px-3 py-2 fs-xs rounded-2 ${
                                            sub.isActive ? 'active fw-semibold' : ''
                                        }`}
                                    >
                                        <i
                                            className={`${sub.icon} text-center flex-shrink-0 ${
                                                sub.isActive ? 'text-primary' : 'text-body-secondary'
                                            }`}
                                            style={{ width: '1rem' }}
                                            aria-hidden="true"
                                        ></i>
                                        <span>{sub.label}</span>
                                    </SmartNavLink>
                                ))}
                            </div>
                        </div>
                    </div>
                )}
            </div>
        );
    };

    return (
        <>
            <Head title={title || 'Dashboard Tally | PT. Cipta Sinergi Sejahtera'} />
            <div className="app-shell">
                {/* Mobile Backdrop */}
                {mobileDrawerOpen && (
                    <div
                        data-sidebar-backdrop="true"
                        onClick={() => setMobileDrawerOpen(false)}
                        className="d-lg-none app-sidebar-backdrop"
                    ></div>
                )}

                {/* Sidebar */}
                <aside
                    id="sidebar"
                    className={`app-sidebar justify-content-between p-3 ${
                        isCollapsed ? 'collapsed px-lg-2 py-lg-3' : ''
                    } ${mobileDrawerOpen ? 'mobile-open' : ''}`}
                >
                    <div className="d-flex flex-column h-100" style={{ minHeight: 0 }}>
                        {/* Brand Header */}
                        <div
                            className={`d-flex flex-shrink-0 ${
                                isCollapsed
                                    ? 'align-items-center justify-content-between px-2 py-3 mb-3 flex-lg-column align-items-lg-center justify-content-lg-start gap-lg-2 px-lg-0 py-lg-1 mb-lg-2'
                                    : 'align-items-center justify-content-between px-2 py-3 mb-3'
                            }`}
                            style={{ transition: 'all 0.3s ease' }}
                        >
                            <SmartNavLink
                                href="/tally/dashboard"
                                isActive={pathname === '/tally/dashboard'}
                                className="d-flex align-items-center gap-2 overflow-hidden text-decoration-none"
                                title="Tally Depo"
                            >
                                <img
                                    src="/images/your-company-logo.png"
                                    alt="Cipta Sinergi Sejahtera"
                                    className="logo-light flex-shrink-0 object-fit-contain"
                                    style={{ width: '2.25rem', height: '2.25rem' }}
                                />
                                <img
                                    src="/images/your-company-logo-white.png"
                                    alt="Cipta Sinergi Sejahtera"
                                    className="logo-dark flex-shrink-0 object-fit-contain"
                                    style={{ width: '2.25rem', height: '2.25rem' }}
                                />
                                <div className={`d-flex flex-column ${isCollapsed ? 'd-lg-none' : ''}`}>
                                    <span className="fw-bold fs-6 text-body text-nowrap lh-1">Depo</span>
                                    <span className="fs-2xs fw-bold text-success text-uppercase mt-1">Tally</span>
                                </div>
                            </SmartNavLink>

                            <div className="d-flex align-items-center justify-content-center gap-1">
                                <button
                                    type="button"
                                    onClick={() => setIsCollapsed((c) => !c)}
                                    className="d-none d-lg-inline-flex align-items-center justify-content-center btn btn-sm btn-link text-body-secondary rounded-3 p-0 text-decoration-none cursor-pointer"
                                    style={{ width: '2rem', height: '2rem' }}
                                    title="Minimize / Expand Sidebar"
                                    aria-label="Minimize atau Expand Sidebar"
                                >
                                    <i
                                        className={`fa-solid ${isCollapsed ? 'fa-angles-right' : 'fa-angles-left'} fs-sm`}
                                        aria-hidden="true"
                                    ></i>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setMobileDrawerOpen(false)}
                                    className="d-lg-none btn btn-sm btn-link text-body-secondary p-1 rounded-3 text-decoration-none"
                                    aria-label="Tutup Menu"
                                >
                                    <i className="fa-solid fa-xmark fs-5" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        {/* Navigation Menu */}
                        <nav
                            aria-label="Navigasi Utama Tally"
                            className={`flex-grow-1 d-flex flex-column gap-1 pe-1 ${
                                isCollapsed && !mobileDrawerOpen ? 'overflow-visible' : 'overflow-y-auto overflow-x-hidden'
                            }`}
                            style={{ minHeight: 0 }}
                        >
                            {/* 1. Dashboard */}
                            <div className="position-relative">
                                <SmartNavLink
                                    href="/tally/dashboard"
                                    isActive={pathname === '/tally/dashboard'}
                                    title="Dashboard"
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-lg-center px-lg-0 py-lg-2' : ''
                                    } ${pathname === '/tally/dashboard' ? 'active shadow-sm' : ''}`}
                                >
                                    <i
                                        className="fa-solid fa-house fs-6 text-center flex-shrink-0"
                                        style={{ width: '1.5rem' }}
                                        aria-hidden="true"
                                    ></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>Dashboard</span>
                                </SmartNavLink>
                            </div>

                            {/* 2. Master Data */}
                            {renderNavGroup(masterDataGroup)}

                            {/* 3. Kontainer */}
                            {renderNavGroup(containerGroup)}
                        </nav>

                        {/* Footer User Role Tag */}
                        <div className={`border-top pt-2 mt-2 mt-lg-auto flex-shrink-0 ${isCollapsed ? 'd-lg-none' : ''}`}>
                            <div className="px-2 py-2 rounded-3 bg-body-tertiary d-flex align-items-center gap-2 fs-2xs text-body-secondary">
                                <i className="fa-solid fa-clipboard-check text-success" aria-hidden="true"></i>
                                <span className="text-truncate fw-semibold">Mode Operasional Tally</span>
                            </div>
                        </div>
                    </div>
                </aside>

                {/* Main Content Wrapper */}
                <div className="flex-grow-1 d-flex flex-column bg-body" style={{ minWidth: 0 }}>
                    {/* Topbar */}
                    <header className="app-topbar d-flex align-items-center justify-content-between px-2 px-sm-3 px-lg-4 gap-2 gap-md-3">
                        <div className="d-flex align-items-center gap-2">
                            <button
                                type="button"
                                onClick={() => setMobileDrawerOpen(true)}
                                aria-expanded={mobileDrawerOpen}
                                aria-controls="sidebar"
                                className="d-lg-none btn btn-link text-body-secondary p-2 rounded-3 text-decoration-none flex-shrink-0"
                                aria-label="Buka Menu Navigasi"
                            >
                                <i className="fa-solid fa-bars fs-5" aria-hidden="true"></i>
                            </button>
                            <SmartNavLink
                                href="/tally/dashboard"
                                isActive={pathname === '/tally/dashboard'}
                                className="d-flex d-lg-none align-items-center gap-2 text-decoration-none flex-shrink-0"
                                title="Tally Depo"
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
                            </SmartNavLink>
                            <span className="d-none d-sm-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                                <i className="fa-solid fa-clipboard-user" aria-hidden="true"></i>
                                <span>Tally Lapangan</span>
                            </span>
                        </div>

                        <div className="d-flex align-items-center gap-1 gap-sm-2 gap-md-3 flex-shrink-0">
                            {/* Theme Toggle Button */}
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

                            {/* Fullscreen Toggle Button */}
                            <FullscreenToggleButton />

                            <div className="d-none d-sm-block vr align-self-center" style={{ height: '1.5rem' }}></div>

                            {/* Profile Menu */}
                            <div className="position-relative" ref={profileWrapperRef}>
                                <button
                                    type="button"
                                    aria-expanded={profileOpen}
                                    onClick={() => setProfileOpen((o) => !o)}
                                    className="btn btn-link d-flex align-items-center gap-2 gap-md-3 p-1 rounded-3 text-start text-decoration-none cursor-pointer"
                                >
                                    <img
                                        className="rounded-circle object-fit-cover bg-body-secondary border border-2 border-success-subtle"
                                        style={{ width: '2rem', height: '2rem' }}
                                        src={user.avatar_url}
                                        alt={user.name}
                                    />
                                    <div className="d-none d-sm-flex flex-column">
                                        <span className="fs-xs fw-bold text-body lh-1">{user.name}</span>
                                        <span className="fs-2xs text-body-secondary fw-medium lh-sm mt-1">
                                            {user.role || 'tally'}
                                        </span>
                                    </div>
                                    <i
                                        className="d-none d-sm-inline fa-solid fa-chevron-down fs-xs text-body-secondary mt-1"
                                        style={{
                                            transition: 'transform 0.2s ease',
                                            transform: profileOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                                        }}
                                        aria-hidden="true"
                                    ></i>
                                </button>

                                {profileOpen && (
                                    <div
                                        className="position-absolute end-0 mt-2 rounded-4 bg-body border p-2 shadow-lg animate-in fade-in zoom-in-95"
                                        style={{ width: '14rem', maxWidth: 'calc(100dvw - 1.5rem)', zIndex: 1060 }}
                                    >
                                        <div className="px-3 py-2 border-bottom mb-1">
                                            <p className="fs-xs fw-bold text-body text-truncate mb-0">{user.name}</p>
                                            <p className="fs-2xs text-body-secondary text-truncate mb-0">{user.email}</p>
                                        </div>
                                        <a
                                            href="/logout"
                                            onClick={handleLogout}
                                            className="app-nav-link gap-2 px-3 py-2 fs-xs rounded-3 text-danger"
                                        >
                                            <i
                                                className="fa-solid fa-right-from-bracket text-center"
                                                style={{ width: '1rem' }}
                                                aria-hidden="true"
                                            ></i>
                                            <span>Sign out</span>
                                        </a>
                                    </div>
                                )}
                            </div>
                        </div>
                    </header>

                    {/* Content Window */}
                    <main className="flex-grow-1 p-3 p-md-4 bg-body-tertiary position-relative" style={{ zIndex: 2 }}>
                        <AppBreadcrumb role="tally" pathname={pathname} items={breadcrumbs} />
                        {children}
                    </main>

                    {/* Footer */}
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
