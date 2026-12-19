import React, { useState, useEffect } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import AuthLoadingOverlay from '../Components/AuthLoadingOverlay';
import FlashAlerts from '../Components/FlashAlerts';
import FilePreviewModal from '../Components/FilePreviewModal';

// Routes already powered by Inertia + React
const INERTIA_PATHS = new Set([
    '/super/dashboard',
    '/super/container',
    '/super/container/stock',
    '/super/container/lolo',
    '/super/container/lolo/create',
    '/super/container/receiving',
    '/super/container/delivery',
    '/super/container/yard',
    '/super/container/occupancy',
    '/super/customer',
]);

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

export default function SuperLayout({ title, children }) {
    const { auth, current_url } = usePage().props;
    const pathname = (current_url || (typeof window !== 'undefined' ? window.location.pathname : '/super/dashboard')).split('?')[0];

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

    const handleLogout = (e) => {
        e.preventDefault();
        setProfileOpen(false);
        setLoggingOut(true);
        window.location.href = '/logout';
    };
    const [hoveredGroup, setHoveredGroup] = useState(null);
    const [flyoutTopOffsets, setFlyoutTopOffsets] = useState({});
    const hoverTimeoutRef = React.useRef(null);
    const groupRefs = React.useRef({});
    const flyoutRefs = React.useRef({});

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

        const flyoutPos = {
            top: Math.round(targetTop),
            left: Math.round(containerRect.right),
        };
        setFlyoutTopOffsets((prev) => {
            const curr = prev[key];
            if (curr && curr.top === flyoutPos.top && curr.left === flyoutPos.left) {
                return prev;
            }
            return { ...prev, [key]: flyoutPos };
        });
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

    // Active section checks
    const isMasterDataSection = pathname.startsWith('/super/master-data') || pathname === '/super/container';
    const isContainerSection = pathname.startsWith('/super/container') && pathname !== '/super/container';
    const isWarehouseSection = pathname.startsWith('/super/warehouse');
    const isCustomerSection = pathname.startsWith('/super/customer') || pathname.startsWith('/super/contract');
    const isFinanceSection = pathname.startsWith('/super/finance');
    const isUserSection = pathname.startsWith('/super/user');

    const [openMenus, setOpenMenus] = useState({
        master_data: isMasterDataSection,
        container: isContainerSection,
        warehouse: isWarehouseSection,
        customer: isCustomerSection,
        finance: isFinanceSection,
        user: isUserSection,
    });

    useEffect(() => {
        setOpenMenus({
            master_data: isMasterDataSection,
            container: isContainerSection,
            warehouse: isWarehouseSection,
            customer: isCustomerSection,
            finance: isFinanceSection,
            user: isUserSection,
        });
    }, [pathname, isMasterDataSection, isContainerSection, isWarehouseSection, isCustomerSection, isFinanceSection, isUserSection]);

    useEffect(() => {
        try {
            localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
            if (isCollapsed && window.innerWidth >= 768) {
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
        name: 'Super Admin',
        email: 'admin@depo.com',
        role: 'super-admin',
        avatar_url: 'https://ui-avatars.com/api/?name=Super+Admin&background=6366f1&color=fff&bold=true',
    };

    const navGroups = [
        {
            key: 'master_data',
            label: 'Master Data',
            icon: 'fa-solid fa-database',
            isActive: isMasterDataSection,
            items: [
                {
                    label: 'Kontainer',
                    href: '/super/container',
                    icon: 'fa-solid fa-list-check',
                    isActive: pathname === '/super/container',
                },
                {
                    label: 'Komoditi',
                    href: '/super/master-data/komoditi',
                    icon: 'fa-solid fa-boxes-packing',
                    isActive: pathname.startsWith('/super/master-data/komoditi'),
                },
            ],
        },
        {
            key: 'container',
            label: 'Kontainer',
            icon: 'fa-solid fa-boxes-stacked',
            isActive: isContainerSection,
            items: [
                {
                    label: 'Size & Jenis Kontainer',
                    href: '/super/container/sizes',
                    icon: 'fa-solid fa-ruler-combined',
                    isActive: pathname.startsWith('/super/container/sizes') || pathname.startsWith('/super/container/types'),
                },
                {
                    label: 'Kategori & Grade',
                    href: '/super/container/categories',
                    icon: 'fa-solid fa-tags',
                    isActive: pathname.startsWith('/super/container/categories'),
                },
                {
                    label: 'Stock Kontainer',
                    href: '/super/container/stock',
                    icon: 'fa-solid fa-warehouse',
                    isActive: pathname === '/super/container/stock',
                },
                {
                    label: 'Lolo',
                    href: '/super/container/lolo',
                    icon: 'fa-solid fa-truck-ramp-box',
                    isActive: pathname === '/super/container/lolo',
                },
                {
                    label: 'Tambah Lolo',
                    href: '/super/container/lolo/create',
                    icon: 'fa-solid fa-dolly',
                    isActive: pathname === '/super/container/lolo/create',
                },
                {
                    label: 'Report Harian (Shift)',
                    href: '/super/container/report',
                    icon: 'fa-solid fa-table-list',
                    isActive: pathname.startsWith('/super/container/report'),
                },
                {
                    label: 'Yard Map & Block',
                    href: '/super/container/yard',
                    icon: 'fa-solid fa-cubes-stacked',
                    isActive: pathname.startsWith('/super/container/yard') || pathname === '/super/container/occupancy',
                },
                {
                    label: 'Setelan TEUs & Kapasitas',
                    href: '/super/container/teus',
                    icon: 'fa-solid fa-sliders',
                    isActive: pathname.startsWith('/super/container/teus'),
                },
                {
                    label: 'Container Washing',
                    href: '/super/container/washing',
                    icon: 'fa-solid fa-soap',
                    isActive: pathname.startsWith('/super/container/washing'),
                },
                {
                    label: 'Container Damage',
                    href: '/super/container/damage',
                    icon: 'fa-solid fa-triangle-exclamation',
                    isActive: pathname.startsWith('/super/container/damage'),
                },
            ],
        },
        {
            key: 'warehouse',
            label: 'Gudang',
            icon: 'fa-solid fa-warehouse',
            isActive: isWarehouseSection,
            items: [
                {
                    label: 'Ringkasan Gudang',
                    href: '/super/warehouse/dashboard',
                    icon: 'fa-solid fa-chart-pie',
                    isActive: pathname === '/super/warehouse' || pathname === '/super/warehouse/dashboard',
                },
                {
                    label: 'Daftar Barang',
                    href: '/super/warehouse/items',
                    icon: 'fa-solid fa-boxes-packing',
                    isActive: pathname.startsWith('/super/warehouse/items'),
                },
                {
                    label: 'Sewa Gudang',
                    href: '/super/warehouse/leases',
                    icon: 'fa-solid fa-file-signature',
                    isActive: pathname.startsWith('/super/warehouse/leases'),
                },
                {
                    label: 'Storage & Tata Ruang',
                    href: '/super/warehouse/storage',
                    icon: 'fa-solid fa-cubes-stacked',
                    isActive: pathname.startsWith('/super/warehouse/storage'),
                },
                {
                    label: 'Barang Masuk / Keluar',
                    href: '/super/warehouse/movements',
                    icon: 'fa-solid fa-truck-ramp-box',
                    isActive: pathname.startsWith('/super/warehouse/movements'),
                },
            ],
        },
        {
            key: 'customer',
            label: 'Pelanggan',
            icon: 'fa-solid fa-users',
            isActive: isCustomerSection,
            items: [
                {
                    label: 'Data Pelanggan',
                    href: '/super/customer',
                    icon: 'fa-solid fa-users',
                    isActive: pathname.startsWith('/super/customer') && !pathname.startsWith('/super/customer/contracts'),
                },
                {
                    label: 'Kontrak Pelanggan',
                    href: '/super/contract',
                    icon: 'fa-solid fa-file-contract',
                    isActive: pathname.startsWith('/super/contract') || pathname.startsWith('/super/customer/contracts'),
                },
            ],
        },
        {
            key: 'finance',
            label: 'Keuangan',
            icon: 'fa-solid fa-file-invoice-dollar',
            isActive: isFinanceSection,
            items: [
                {
                    label: 'Dashboard Keuangan',
                    href: '/super/finance/dashboard',
                    icon: 'fa-solid fa-chart-line',
                    isActive: pathname === '/super/finance/dashboard',
                },
                {
                    label: 'Buat Invoice Baru',
                    href: '/super/finance/invoices/create',
                    icon: 'fa-solid fa-file-circle-plus',
                    isActive: pathname === '/super/finance/invoices/create',
                },
                {
                    label: 'Semua Tagihan (Invoices)',
                    href: '/super/finance/invoices',
                    icon: 'fa-solid fa-file-invoice',
                    isActive: pathname === '/super/finance/invoices',
                },
                {
                    label: 'Tagihan Storage Kontainer',
                    href: '/super/finance/storage',
                    icon: 'fa-solid fa-boxes-stacked',
                    isActive: pathname.startsWith('/super/finance/storage'),
                },
                {
                    label: 'Tagihan LoLo Kontainer',
                    href: '/super/finance/lolo',
                    icon: 'fa-solid fa-truck-ramp-box',
                    isActive: pathname.startsWith('/super/finance/lolo'),
                },
                {
                    label: 'Tagihan Storage Gudang',
                    href: '/super/finance/warehouse',
                    icon: 'fa-solid fa-warehouse',
                    isActive: pathname.startsWith('/super/finance/warehouse'),
                },
                {
                    label: 'Laporan Keuntungan (P&L)',
                    href: '/super/finance/profit-loss',
                    icon: 'fa-solid fa-chart-pie',
                    isActive: pathname.startsWith('/super/finance/profit-loss'),
                },
                {
                    label: 'Beban Operasional',
                    href: '/super/finance/expenses',
                    icon: 'fa-solid fa-money-bill-transfer',
                    isActive: pathname.startsWith('/super/finance/expenses'),
                },
                {
                    label: 'Pengaturan PPN & Pajak',
                    href: '/super/finance/settings',
                    icon: 'fa-solid fa-sliders',
                    isActive: pathname.startsWith('/super/finance/settings'),
                },
                {
                    label: 'Master Tarif Layanan',
                    href: '/super/finance/tariffs',
                    icon: 'fa-solid fa-tags',
                    isActive: pathname.startsWith('/super/finance/tariffs'),
                },
            ],
        },
    ];

    const standaloneLinks = [
        {
            label: 'Kalender',
            href: '/super/calendar',
            icon: 'fa-solid fa-calendar-days',
            isActive: pathname.startsWith('/super/calendar'),
        },
        {
            label: 'Dokumen',
            href: '/super/document',
            icon: 'fa-solid fa-file-lines',
            isActive: pathname.startsWith('/super/document'),
        },
        {
            label: 'Berita & Informasi',
            href: '/super/news',
            icon: 'fa-solid fa-newspaper',
            isActive: pathname.startsWith('/super/news'),
        },
    ];

    const userGroup = {
        key: 'user',
        label: 'Pengguna',
        icon: 'fa-solid fa-user-gear',
        isActive: isUserSection,
        items: [
            {
                label: 'Daftar Pengguna',
                href: '/super/user',
                icon: 'fa-solid fa-users',
                isActive: pathname === '/super/user' || pathname === '/super/user/create' || /^\/super\/user\/\d+\/edit$/.test(pathname),
            },
            {
                label: 'Daftar Team Washing',
                href: '/super/user/washing',
                icon: 'fa-solid fa-soap',
                isActive: pathname.startsWith('/super/user/washing'),
            },
            {
                label: 'Daftar Level',
                href: '/super/user/level',
                icon: 'fa-solid fa-layer-group',
                isActive: pathname.startsWith('/super/user/level'),
            },
        ],
    };

    const renderNavGroup = (group) => {
        const isOpen = openMenus[group.key];
        const isFlyoutOpen = isCollapsed && hoveredGroup === group.key;
        const menuId = `submenu-${group.key}`;
        const flyoutPos = flyoutTopOffsets[group.key] ?? { top: 0, left: 72 };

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
                    aria-expanded={!isCollapsed ? isOpen : isFlyoutOpen}
                    aria-controls={menuId}
                    onClick={() => {
                        if (isCollapsed) {
                            updateFlyoutPosition(group.key);
                            setHoveredGroup((curr) => (curr === group.key ? null : group.key));
                        } else {
                            toggleAccordion(group.key);
                        }
                    }}
                    className={`w-100 app-nav-link cursor-pointer ${
                        isCollapsed
                            ? 'justify-content-between justify-content-md-center px-md-0 py-md-2'
                            : 'justify-content-between'
                    } ${group.isActive ? 'active' : ''}`}
                >
                    <div
                        className={`d-flex align-items-center ${
                            isCollapsed ? 'gap-3 gap-md-0 justify-content-md-center' : 'gap-3'
                        }`}
                        style={{ minWidth: 0 }}
                    >
                        <i
                            className={`${group.icon} fs-6 text-center flex-shrink-0`}
                            style={{ width: '1.5rem' }}
                            aria-hidden="true"
                        ></i>
                        {(!isCollapsed || mobileDrawerOpen) && (
                            <span className={`text-truncate ${isCollapsed ? 'd-md-none' : ''}`}>{group.label}</span>
                        )}
                    </div>
                    {(!isCollapsed || mobileDrawerOpen) && (
                        <i
                            className={`fa-solid fa-chevron-down fs-xs ${
                                isCollapsed ? 'd-md-none' : ''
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
                {!isCollapsed && isOpen && (
                    <div
                        id={menuId}
                        className="d-flex flex-column gap-1 pe-1 pt-1 overflow-hidden"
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

                {/* Collapsed Flyout Menu on Desktop Hover/Click with smart upward shift & scroll */}
                {isCollapsed && (
                    <div
                        style={{
                            top: `${flyoutPos.top}px`,
                            left: `${flyoutPos.left}px`,
                            zIndex: 130,
                            transition: 'opacity 0.15s ease, transform 0.15s ease',
                            transform: isFlyoutOpen ? 'scale(1)' : 'scale(0.95)',
                            pointerEvents: isFlyoutOpen ? 'auto' : 'none',
                        }}
                        className={`d-none d-md-block position-fixed ps-3 ${
                            isFlyoutOpen ? 'opacity-100' : 'opacity-0'
                        }`}
                    >
                        <div
                            ref={(el) => {
                                flyoutRefs.current[group.key] = el;
                            }}
                            className="app-flyout position-static d-flex flex-column overflow-hidden p-2 rounded-4 shadow-lg"
                            style={{ width: '16rem', maxHeight: 'calc(100vh - 1.5rem)' }}
                        >
                            <div className="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center justify-content-between flex-shrink-0 bg-body">
                                <span className="d-flex align-items-center gap-2 text-body">
                                    <i className={`${group.icon} text-primary fs-xs`} aria-hidden="true"></i>
                                    {group.label}
                                </span>
                                <span className="badge badge-soft-indigo fs-2xs fw-semibold rounded-2">
                                    Sub-menu
                                </span>
                            </div>
                            <div
                                className="d-flex flex-column gap-1 overflow-y-auto flex-grow-1 pe-1"
                                style={{ minHeight: 0, overscrollBehavior: 'contain' }}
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

    const navOverflowClass = 'overflow-y-auto overflow-x-hidden';

    return (
        <>
            <Head title={title || 'Super Admin - Cipta Sinergi Sejahtera'} />
            <div className="app-shell">
                {/* Mobile Backdrop */}
                {mobileDrawerOpen && (
                    <div
                        data-sidebar-backdrop="true"
                        onClick={() => setMobileDrawerOpen(false)}
                        className="position-fixed top-0 start-0 w-100 h-100 d-md-none"
                        style={{ backgroundColor: 'rgba(15, 23, 42, 0.5)', zIndex: 110 }}
                    ></div>
                )}

                {/* Sidebar */}
                <aside
                    id="sidebar"
                    className={`app-sidebar justify-content-between p-3 ${
                        isCollapsed ? 'collapsed px-md-2 py-md-3' : ''
                    } ${mobileDrawerOpen ? 'mobile-open' : ''}`}
                >
                    <div className="d-flex flex-column h-100" style={{ minHeight: 0 }}>
                        {/* Sidebar Header */}
                        <div
                            className={`d-flex flex-shrink-0 ${
                                isCollapsed
                                    ? 'align-items-center justify-content-between px-2 py-3 mb-3 flex-md-column align-items-md-center justify-content-md-start gap-md-2 px-md-0 py-md-1 mb-md-2'
                                    : 'align-items-center justify-content-between px-2 py-3 mb-3'
                            }`}
                            style={{ transition: 'all 0.3s ease' }}
                        >
                            <SmartNavLink
                                href="/super/dashboard"
                                isActive={pathname === '/super/dashboard'}
                                className="d-flex align-items-center gap-2 overflow-hidden text-decoration-none"
                                title="Depo"
                            >
                                <img
                                    src="/images/your-company-logo.png"
                                    alt="Cipta Sinergi Sejahtera"
                                    className="logo-light flex-shrink-0 object-fit-contain"
                                    style={{ width: '2.25rem', height: '2.25rem', transition: 'all 0.3s ease' }}
                                />
                                <img
                                    src="/images/your-company-logo-white.png"
                                    alt="Cipta Sinergi Sejahtera"
                                    className="logo-dark flex-shrink-0 object-fit-contain"
                                    style={{ width: '2.25rem', height: '2.25rem', transition: 'all 0.3s ease' }}
                                />
                                <span
                                    className={`fw-bold fs-5 text-body text-nowrap ${
                                        isCollapsed ? 'd-md-none' : ''
                                    }`}
                                >
                                    Depo
                                </span>
                            </SmartNavLink>

                            <div className="d-flex align-items-center justify-content-center gap-1">
                                <button
                                    type="button"
                                    onClick={() => setIsCollapsed((c) => !c)}
                                    className="d-none d-md-inline-flex align-items-center justify-content-center btn btn-sm btn-link text-body-secondary rounded-3 p-0 text-decoration-none cursor-pointer"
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
                                    className="d-md-none btn btn-sm btn-link text-body-secondary p-1 rounded-3 text-decoration-none"
                                    aria-label="Tutup Menu"
                                >
                                    <i className="fa-solid fa-xmark fs-5" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        {/* Navigation Menu */}
                        <nav
                            aria-label="Navigasi Utama Super Admin"
                            className={`flex-grow-1 d-flex flex-column gap-1 pe-1 ${navOverflowClass}`}
                            style={{ minHeight: 0 }}
                        >
                            {/* 1. Dashboard */}
                            <div className="position-relative">
                                <SmartNavLink
                                    href="/super/dashboard"
                                    isActive={pathname === '/super/dashboard'}
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-md-center px-md-0 py-md-2' : ''
                                    } ${pathname === '/super/dashboard' ? 'active shadow-sm' : ''}`}
                                >
                                    <i
                                        className="fa-solid fa-house fs-6 text-center flex-shrink-0"
                                        style={{ width: '1.5rem' }}
                                        aria-hidden="true"
                                    ></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-md-none' : ''}`}>Dashboard</span>
                                </SmartNavLink>
                            </div>

                            {/* 2. Dropdown Groups (Kontainer, Gudang, Pelanggan, Keuangan) */}
                            {navGroups.map(renderNavGroup)}

                            {/* 3. Standalone Links (Kalender, Dokumen, Berita) */}
                            {standaloneLinks.map((item) => (
                                <div key={item.href} className="position-relative">
                                    <SmartNavLink
                                        href={item.href}
                                        isActive={item.isActive}
                                        className={`app-nav-link ${
                                            isCollapsed ? 'justify-content-md-center px-md-0 py-md-2' : ''
                                        } ${item.isActive ? 'active shadow-sm' : ''}`}
                                    >
                                        <i
                                            className={`${item.icon} fs-6 text-center flex-shrink-0`}
                                            style={{ width: '1.5rem' }}
                                            aria-hidden="true"
                                        ></i>
                                        <span className={`text-truncate ${isCollapsed ? 'd-md-none' : ''}`}>
                                            {item.label}
                                        </span>
                                    </SmartNavLink>
                                </div>
                            ))}

                            {/* 4. Pengguna Dropdown */}
                            {renderNavGroup(userGroup)}

                            {/* 5. Laporan */}
                            <div className="position-relative">
                                <SmartNavLink
                                    href="/super/reports"
                                    isActive={pathname.startsWith('/super/reports')}
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-md-center px-md-0 py-md-2' : ''
                                    } ${pathname.startsWith('/super/reports') ? 'active shadow-sm' : ''}`}
                                >
                                    <i
                                        className="fa-solid fa-chart-pie fs-6 text-center flex-shrink-0"
                                        style={{ width: '1.5rem' }}
                                        aria-hidden="true"
                                    ></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-md-none' : ''}`}>Laporan</span>
                                </SmartNavLink>
                            </div>
                        </nav>

                        {/* Footer Settings Link */}
                        <div className="border-top pt-2 mt-2 mt-md-auto flex-shrink-0">
                            <div className="position-relative">
                                <SmartNavLink
                                    href="/super/settings"
                                    isActive={pathname.startsWith('/super/settings')}
                                    title="Pengaturan"
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-md-center px-md-0 py-md-2' : ''
                                    } ${pathname.startsWith('/super/settings') ? 'active shadow-sm' : ''}`}
                                >
                                    <i
                                        className="fa-solid fa-gear fs-6 text-center flex-shrink-0"
                                        style={{ width: '1.5rem' }}
                                        aria-hidden="true"
                                    ></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-md-none' : ''}`}>Pengaturan</span>
                                </SmartNavLink>
                            </div>
                        </div>
                    </div>
                </aside>

                {/* Main Content Wrapper */}
                <div className="flex-grow-1 d-flex flex-column bg-body" style={{ minWidth: 0 }}>
                    {/* Top Header */}
                    <header className="app-topbar d-flex align-items-center justify-content-between px-3 px-md-4 gap-3">
                        <div className="d-flex align-items-center gap-3">
                            <button
                                type="button"
                                onClick={() => setMobileDrawerOpen(true)}
                                className="d-md-none btn btn-link text-body-secondary p-2 rounded-3 text-decoration-none"
                                aria-label="Buka Menu Navigasi"
                            >
                                <i className="fa-solid fa-bars fs-5" aria-hidden="true"></i>
                            </button>

                            <div className="d-flex align-items-center gap-2 text-body-secondary" style={{ maxWidth: '28rem' }}>
                                <i className="fa-solid fa-magnifying-glass fs-sm" aria-hidden="true"></i>
                                <input autoComplete="off"
                                    type="search"
                                    placeholder="Search..."
                                    aria-label="Cari di aplikasi"
                                    className="form-control form-control-sm bg-transparent border-0 shadow-none text-body"
                                    style={{ width: '16rem', maxWidth: '100%' }}
                                />
                            </div>
                        </div>

                        <div className="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                            {/* React Flag Badge */}
                            <span className="d-none d-sm-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold badge-soft-indigo">
                                <i
                                    className="fa-brands fa-react text-primary animate-spin"
                                    style={{ animationDuration: '8s' }}
                                    aria-hidden="true"
                                ></i>
                                <span>React 19 + Inertia</span>
                            </span>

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

                            <button
                                type="button"
                                className="btn btn-link text-body-secondary p-2 rounded-circle text-decoration-none"
                                aria-label="Notifikasi"
                            >
                                <i className="fa-regular fa-bell fs-5" aria-hidden="true"></i>
                            </button>

                            <div className="vr align-self-center" style={{ height: '1.5rem' }}></div>

                            {/* Profile Menu */}
                            <div className="position-relative">
                                <button
                                    type="button"
                                    aria-expanded={profileOpen}
                                    onClick={() => setProfileOpen((o) => !o)}
                                    className="btn btn-link d-flex align-items-center gap-2 gap-md-3 p-1 rounded-3 text-start text-decoration-none cursor-pointer"
                                >
                                    <img
                                        className="rounded-circle object-fit-cover bg-body-secondary border border-2 border-primary-subtle"
                                        style={{ width: '2rem', height: '2rem' }}
                                        src={user.avatar_url}
                                        alt={user.name}
                                    />
                                    <div className="d-none d-sm-flex flex-column">
                                        <span className="fs-xs fw-bold text-body lh-1">{user.name}</span>
                                        <span className="fs-2xs text-body-secondary fw-medium lh-sm mt-1">
                                            {user.role}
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
                                        onMouseLeave={() => setProfileOpen(false)}
                                        className="position-absolute end-0 mt-2 rounded-4 bg-body border p-2 shadow-lg animate-in fade-in zoom-in-95"
                                        style={{ width: '14rem', zIndex: 1050 }}
                                    >
                                        <div className="px-3 py-2 border-bottom mb-1">
                                            <p className="fs-xs fw-bold text-body text-truncate mb-0">{user.name}</p>
                                            <p className="fs-2xs text-body-secondary text-truncate mb-0">{user.email}</p>
                                        </div>
                                        <Link
                                            href="/super/profile"
                                            className={`app-nav-link gap-2 px-3 py-2 fs-xs rounded-3 ${
                                                pathname === '/super/profile' ? 'active fw-semibold' : ''
                                            }`}
                                        >
                                            <i
                                                className="fa-solid fa-user text-primary text-center"
                                                style={{ width: '1rem' }}
                                                aria-hidden="true"
                                            ></i>
                                            <span>Profil Saya</span>
                                        </Link>
                                        <Link
                                            href="/super/profile/password"
                                            className={`app-nav-link gap-2 px-3 py-2 fs-xs rounded-3 ${
                                                pathname === '/super/profile/password' ? 'active fw-semibold' : ''
                                            }`}
                                        >
                                            <i
                                                className="fa-solid fa-key text-primary text-center"
                                                style={{ width: '1rem' }}
                                                aria-hidden="true"
                                            ></i>
                                            <span>Ubah Password</span>
                                        </Link>
                                        <hr className="dropdown-divider my-1" />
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
