import React, { useState, useEffect } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import AuthLoadingOverlay from '../Components/AuthLoadingOverlay';
import FlashAlerts from '../Components/FlashAlerts';
import FilePreviewModal from '../Components/FilePreviewModal';
import AppBreadcrumb from '../Components/AppBreadcrumb';
import FullscreenToggleButton from '../Components/FullscreenToggleButton';
import { performLogout } from '../utils/authSession';

// Routes already powered by Inertia + React
const INERTIA_PATHS = new Set([
    '/super/dashboard',
    '/super/master-data/container',
    '/super/container/stock',
    '/super/container/washing',
    '/super/transaction/lolo',
    '/super/transaction/lolo/create',
    '/super/container/receiving',
    '/super/container/delivery',
    '/super/container/yard',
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

export default function SuperLayout({ title, breadcrumbs = null, children }) {
    const { auth, csrf_token, current_url, pending_gate_approvals_count = 0, unread_notifications_count = 0 } = usePage().props;
    const pathname = (current_url || (typeof window !== 'undefined' ? window.location.pathname : '/super/dashboard')).split('?')[0];

    const [notifOpen, setNotifOpen] = useState(false);
    const [notifCount, setNotifCount] = useState(Number(unread_notifications_count || 0));
    const [notifItems, setNotifItems] = useState([]);
    const [notifLoading, setNotifLoading] = useState(false);
    const notifWrapperRef = React.useRef(null);

    useEffect(() => {
        setNotifCount(Number(unread_notifications_count || 0));
    }, [unread_notifications_count]);

    const fetchNotifSummary = async (showSpinner = false) => {
        if (showSpinner) setNotifLoading(true);
        try {
            const res = await fetch('/super/notifications/summary', {
                headers: { Accept: 'application/json' },
            });
            if (res.ok) {
                const json = await res.json();
                setNotifCount(Number(json?.unread_count ?? 0));
                if (Array.isArray(json?.recent)) {
                    setNotifItems(json.recent);
                }
            }
        } catch (e) {
            // Silent fail for background poll
        } finally {
            if (showSpinner) setNotifLoading(false);
        }
    };

    useEffect(() => {
        const handleSync = (e) => {
            if (e?.detail && typeof e.detail.unread_count === 'number') {
                setNotifCount(e.detail.unread_count);
            }
        };
        window.addEventListener('app:notifications-updated', handleSync);
        const timer = setInterval(() => {
            if (document.visibilityState === 'visible') {
                fetchNotifSummary(false);
            }
        }, 30000);
        return () => {
            window.removeEventListener('app:notifications-updated', handleSync);
            clearInterval(timer);
        };
    }, []);

    useEffect(() => {
        if (!notifOpen) return undefined;
        const onClickOutside = (e) => {
            if (notifWrapperRef.current && !notifWrapperRef.current.contains(e.target)) {
                setNotifOpen(false);
            }
        };
        const onKey = (e) => {
            if (e.key === 'Escape') setNotifOpen(false);
        };
        document.addEventListener('mousedown', onClickOutside);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onClickOutside);
            document.removeEventListener('keydown', onKey);
        };
    }, [notifOpen]);

    const handleBellToggle = () => {
        const nextOpen = !notifOpen;
        setProfileOpen(false);
        setNotifOpen(nextOpen);
        if (nextOpen) {
            fetchNotifSummary(true);
        }
    };

    const handleNotifMarkAllRead = async () => {
        try {
            const res = await fetch('/super/notifications/read-all', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token || '',
                },
            });
            if (res.ok) {
                setNotifCount(0);
                setNotifItems((prev) => prev.map((it) => ({ ...it, is_read: true })));
                window.dispatchEvent(new CustomEvent('app:notifications-updated', { detail: { unread_count: 0 } }));
            }
        } catch (e) {}
    };

    const handleNotifItemClick = async (item) => {
        setNotifOpen(false);
        if (!item.is_read) {
            try {
                const res = await fetch(`/super/notifications/${item.id}/read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf_token || '',
                    },
                    body: JSON.stringify({ is_read: true }),
                });
                if (res.ok) {
                    const json = await res.json();
                    const nextCount = Number(json?.unread_count ?? Math.max(0, notifCount - 1));
                    setNotifCount(nextCount);
                    window.dispatchEvent(new CustomEvent('app:notifications-updated', { detail: { unread_count: nextCount } }));
                }
            } catch (e) {}
        }
        router.visit(item.target_url || '/super/notifications');
    };

    const getNotifActionBadge = (action) => {
        switch (String(action || '').toLowerCase()) {
            case 'insert':
                return 'bg-success-subtle text-success border border-success-subtle';
            case 'update':
                return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
            case 'delete':
                return 'bg-danger-subtle text-danger border border-danger-subtle';
            case 'restore':
                return 'bg-info-subtle text-info-emphasis border border-info-subtle';
            case 'import':
                return 'surface-soft-indigo text-indigo border border-primary-subtle';
            case 'approve':
                return 'bg-success-subtle text-success border border-success-subtle';
            case 'reject':
                return 'bg-danger-subtle text-danger border border-danger-subtle';
            default:
                return 'bg-secondary-subtle text-body-secondary border border-secondary-subtle';
        }
    };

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
    const isMasterDataSection = pathname.startsWith('/super/master-data');
    const isTransaksiSection = pathname.startsWith('/super/transaction') && !pathname.startsWith('/super/transaction/lolo/report');
    const isContainerSection = pathname.startsWith('/super/container');
    const isWarehouseSection = pathname.startsWith('/super/warehouse');
    const isCustomerSection = pathname.startsWith('/super/customer') || pathname.startsWith('/super/contract');
    const isFinanceSection = pathname.startsWith('/super/finance');
    const isUserSection = pathname.startsWith('/super/user');
    const isReportsSection = pathname.startsWith('/super/reports') || pathname.startsWith('/super/transaction/lolo/report');

    const [openMenus, setOpenMenus] = useState({
        master_data: isMasterDataSection,
        container: isContainerSection,
        warehouse: isWarehouseSection,
        transaksi: isTransaksiSection,
        customer: isCustomerSection,
        finance: isFinanceSection,
        user: isUserSection,
        reports: isReportsSection,
    });

    useEffect(() => {
        setOpenMenus({
            master_data: isMasterDataSection,
            container: isContainerSection,
            warehouse: isWarehouseSection,
            transaksi: isTransaksiSection,
            customer: isCustomerSection,
            finance: isFinanceSection,
            user: isUserSection,
            reports: isReportsSection,
        });
    }, [pathname, isMasterDataSection, isContainerSection, isWarehouseSection, isTransaksiSection, isCustomerSection, isFinanceSection, isUserSection, isReportsSection]);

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
                    href: '/super/master-data/container',
                    icon: 'fa-solid fa-list-check',
                    isActive: pathname.startsWith('/super/master-data/container'),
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
                    label: 'MLO Kontainer',
                    href: '/super/container/mlo',
                    icon: 'fa-solid fa-ship',
                    isActive: pathname.startsWith('/super/container/mlo'),
                },
                {
                    label: 'Size Kontainer',
                    href: '/super/container/sizes',
                    icon: 'fa-solid fa-ruler-combined',
                    isActive: pathname.startsWith('/super/container/sizes') || pathname.startsWith('/super/container/types'),
                },
                {
                    label: 'Grade Kontainer',
                    href: '/super/container/grades',
                    icon: 'fa-solid fa-award',
                    isActive: pathname.startsWith('/super/container/grades'),
                },
                {
                    label: 'Kategori Kontainer',
                    href: '/super/container/categories',
                    icon: 'fa-solid fa-tags',
                    isActive: pathname.startsWith('/super/container/categories'),
                },
                {
                    label: 'Stok Kontainer',
                    href: '/super/container/stock',
                    icon: 'fa-solid fa-warehouse',
                    isActive: pathname === '/super/container/stock',
                },
                {
                    label: 'Washing Kontainer',
                    href: '/super/container/washing',
                    icon: 'fa-solid fa-soap',
                    isActive: pathname.startsWith('/super/container/washing'),
                },
                {
                    label: 'Damage Kontainer',
                    href: '/super/container/damage',
                    icon: 'fa-solid fa-triangle-exclamation',
                    isActive: pathname.startsWith('/super/container/damage'),
                },
                {
                    label: 'Yard Map & Block',
                    href: '/super/container/yard',
                    icon: 'fa-solid fa-cubes-stacked',
                    isActive: pathname.startsWith('/super/container/yard'),
                },
                {
                    label: 'Setelan TEUs & Kapasitas',
                    href: '/super/container/teus',
                    icon: 'fa-solid fa-sliders',
                    isActive: pathname.startsWith('/super/container/teus'),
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
            key: 'transaksi',
            label: 'Transaksi',
            icon: 'fa-solid fa-arrow-right-arrow-left',
            isActive: isTransaksiSection,
            items: [
                {
                    label: 'Lolo',
                    href: '/super/transaction/lolo',
                    icon: 'fa-solid fa-truck-ramp-box',
                    isActive:
                        pathname === '/super/transaction/lolo' ||
                        /^\/super\/transaction\/lolo\/\d+(\/edit)?$/.test(pathname),
                },
                {
                    label: 'Tambah Lolo',
                    href: '/super/transaction/lolo/create',
                    icon: 'fa-solid fa-dolly',
                    isActive: pathname === '/super/transaction/lolo/create',
                },
                {
                    label: 'Approval Gate',
                    href: '/super/transaction/gate-approvals',
                    icon: 'fa-solid fa-user-check',
                    isActive: pathname.startsWith('/super/transaction/gate-approvals'),
                    badge: pending_gate_approvals_count > 0 ? pending_gate_approvals_count : null,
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

    const reportsGroup = {
        key: 'reports',
        label: 'Laporan',
        icon: 'fa-solid fa-chart-pie',
        isActive: isReportsSection,
        items: [
            {
                label: 'Ringkasan Laporan',
                href: '/super/reports',
                icon: 'fa-solid fa-chart-pie',
                isActive: pathname === '/super/reports',
            },
            {
                label: 'Laporan Harian Per Shift',
                href: '/super/transaction/lolo/report',
                icon: 'fa-solid fa-table-list',
                isActive: pathname.startsWith('/super/transaction/lolo/report'),
            },
            {
                label: 'Laporan Per Kapal',
                href: '/super/reports/vessel',
                icon: 'fa-solid fa-ship',
                isActive: pathname.startsWith('/super/reports/vessel'),
            },
            {
                label: 'Laporan Per MLO',
                href: '/super/reports/mlo',
                icon: 'fa-solid fa-building-flag',
                isActive: pathname.startsWith('/super/reports/mlo'),
            },
            {
                label: 'Laporan Early Stack FULL',
                href: '/super/reports/early-stack-full',
                icon: 'fa-solid fa-layer-group',
                isActive: pathname.startsWith('/super/reports/early-stack-full'),
            },
        ],
    };

    const renderNavGroup = (group) => {
        const isOpen = openMenus[group.key];
        const effectiveCollapsed = isCollapsed && !mobileDrawerOpen;
        const isFlyoutOpen = effectiveCollapsed && hoveredGroup === group.key;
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
                                <span className="flex-grow-1">{sub.label}</span>
                                {sub.badge ? (
                                    <span className="badge rounded-pill bg-warning text-dark fw-bold" style={{ fontSize: '10px' }}>
                                        {sub.badge}
                                    </span>
                                ) : null}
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
                            zIndex: 1060,
                            transition: 'opacity 0.15s ease, transform 0.15s ease',
                            transform: isFlyoutOpen ? 'scale(1)' : 'scale(0.95)',
                            pointerEvents: isFlyoutOpen ? 'auto' : 'none',
                        }}
                        className={`d-none d-lg-block position-fixed ps-3 ${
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
                                        <span className="flex-grow-1">{sub.label}</span>
                                        {sub.badge ? (
                                            <span className="badge rounded-pill bg-warning text-dark fw-bold" style={{ fontSize: '10px' }}>
                                                {sub.badge}
                                            </span>
                                        ) : null}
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
                        {/* Sidebar Header */}
                        <div
                            className={`d-flex flex-shrink-0 ${
                                isCollapsed
                                    ? 'align-items-center justify-content-between px-2 py-3 mb-3 flex-lg-column align-items-lg-center justify-content-lg-start gap-lg-2 px-lg-0 py-lg-1 mb-lg-2'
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
                                        isCollapsed ? 'd-lg-none' : ''
                                    }`}
                                >
                                    Depo
                                </span>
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
                                        className={`fa-solid ${
                                            isCollapsed ? 'fa-angles-right' : 'fa-angles-left'
                                        } fs-sm`}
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
                                        isCollapsed ? 'justify-content-lg-center px-lg-0 py-lg-2' : ''
                                    } ${pathname === '/super/dashboard' ? 'active shadow-sm' : ''}`}
                                >
                                    <i
                                        className="fa-solid fa-house fs-6 text-center flex-shrink-0"
                                        style={{ width: '1.5rem' }}
                                        aria-hidden="true"
                                    ></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>Dashboard</span>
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
                                            isCollapsed ? 'justify-content-lg-center px-lg-0 py-lg-2' : ''
                                        } ${item.isActive ? 'active shadow-sm' : ''}`}
                                    >
                                        <i
                                            className={`${item.icon} fs-6 text-center flex-shrink-0`}
                                            style={{ width: '1.5rem' }}
                                            aria-hidden="true"
                                        ></i>
                                        <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>
                                            {item.label}
                                        </span>
                                    </SmartNavLink>
                                </div>
                            ))}

                            {/* 4. Pengguna Dropdown */}
                            {renderNavGroup(userGroup)}

                            {/* 5. Laporan Dropdown */}
                            {renderNavGroup(reportsGroup)}
                        </nav>

                        {/* Footer Settings Link */}
                        <div className="border-top pt-2 mt-2 mt-lg-auto flex-shrink-0">
                            <div className="position-relative">
                                <SmartNavLink
                                    href="/super/settings"
                                    isActive={pathname.startsWith('/super/settings')}
                                    title="Pengaturan"
                                    className={`app-nav-link ${
                                        isCollapsed ? 'justify-content-lg-center px-lg-0 py-lg-2' : ''
                                    } ${pathname.startsWith('/super/settings') ? 'active shadow-sm' : ''}`}
                                >
                                    <i
                                        className="fa-solid fa-gear fs-6 text-center flex-shrink-0"
                                        style={{ width: '1.5rem' }}
                                        aria-hidden="true"
                                    ></i>
                                    <span className={`text-truncate ${isCollapsed ? 'd-lg-none' : ''}`}>Pengaturan</span>
                                </SmartNavLink>
                            </div>
                        </div>
                    </div>
                </aside>

                {/* Main Content Wrapper */}
                <div className="flex-grow-1 d-flex flex-column bg-body" style={{ minWidth: 0 }}>
                    {/* Top Header */}
                    <header className="app-topbar d-flex align-items-center justify-content-between px-2 px-sm-3 px-lg-4 gap-2 gap-md-3">
                        <div className="d-flex align-items-center gap-2 gap-md-3 flex-grow-1" style={{ minWidth: 0 }}>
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

                            <div className="d-none d-lg-flex align-items-center gap-2 text-body-secondary flex-grow-1" style={{ maxWidth: '24rem', minWidth: 0 }}>
                                <i className="fa-solid fa-magnifying-glass fs-sm flex-shrink-0" aria-hidden="true"></i>
                                <input autoComplete="off"
                                    type="search"
                                    placeholder="Search..."
                                    aria-label="Cari di aplikasi"
                                    className="form-control form-control-sm bg-transparent border-0 shadow-none text-body w-100"
                                />
                            </div>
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

                            <div className="position-relative" ref={notifWrapperRef}>
                                <button
                                    type="button"
                                    aria-label="Notifikasi"
                                    aria-expanded={notifOpen}
                                    onClick={handleBellToggle}
                                    className={`btn btn-link p-2 rounded-circle text-decoration-none position-relative ${
                                        pathname === '/super/notifications' || notifOpen
                                            ? 'text-primary bg-primary-subtle'
                                            : 'text-body-secondary'
                                    }`}
                                >
                                    <i className={`${notifCount > 0 ? 'fa-solid' : 'fa-regular'} fa-bell fs-5`} aria-hidden="true"></i>
                                    {notifCount > 0 && (
                                        <span
                                            className="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-2 border-body"
                                            style={{ fontSize: '0.62rem', minWidth: '1.15rem', marginLeft: '-0.35rem', marginTop: '0.25rem' }}
                                        >
                                            {notifCount > 99 ? '99+' : notifCount}
                                        </span>
                                    )}
                                </button>

                                {notifOpen && (
                                    <div
                                        className="position-absolute end-0 mt-2 rounded-4 bg-body border border-secondary-subtle shadow-lg overflow-hidden"
                                        style={{ width: '22rem', maxWidth: 'calc(100dvw - 1.5rem)', zIndex: 1060 }}
                                    >
                                        <div className="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                                            <div className="d-flex align-items-center gap-2">
                                                <span className="fs-xs fw-bold text-body">Notifikasi Aktivitas</span>
                                                {notifCount > 0 && (
                                                    <span className="badge rounded-pill bg-danger-subtle text-danger" style={{ fontSize: '0.65rem' }}>
                                                        {notifCount > 99 ? '99+' : notifCount} baru
                                                    </span>
                                                )}
                                            </div>
                                            {notifCount > 0 && (
                                                <button
                                                    type="button"
                                                    onClick={handleNotifMarkAllRead}
                                                    className="btn btn-link p-0 fs-2xs fw-semibold text-primary text-decoration-none"
                                                >
                                                    Tandai Dibaca
                                                </button>
                                            )}
                                        </div>

                                        <div style={{ maxHeight: '22rem', overflowY: 'auto' }}>
                                            {notifLoading && notifItems.length === 0 ? (
                                                <div className="text-center py-4 fs-xs text-body-secondary">
                                                    <span className="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                                                    Memuat...
                                                </div>
                                            ) : notifItems.length === 0 ? (
                                                <div className="text-center py-4 px-3 fs-xs text-body-secondary">
                                                    <i className="fa-regular fa-bell-slash d-block fs-4 mb-2 opacity-50" aria-hidden="true"></i>
                                                    Belum ada notifikasi aktivitas.
                                                </div>
                                            ) : (
                                                <div className="list-group list-group-flush">
                                                    {notifItems.map((it) => (
                                                        <button
                                                            key={it.id}
                                                            type="button"
                                                            onClick={() => handleNotifItemClick(it)}
                                                            className={`list-group-item list-group-item-action border-0 border-bottom border-secondary-subtle px-3 py-2 text-start ${
                                                                !it.is_read ? 'bg-primary-subtle bg-opacity-10' : 'bg-body'
                                                            }`}
                                                        >
                                                            <div className="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                                <div className="d-flex align-items-center gap-1 flex-wrap">
                                                                    {!it.is_read && (
                                                                        <span
                                                                            className="rounded-circle bg-danger flex-shrink-0"
                                                                            style={{ width: '7px', height: '7px' }}
                                                                        ></span>
                                                                    )}
                                                                    <span
                                                                        className={`badge rounded-pill fw-bold ${getNotifActionBadge(it.action)}`}
                                                                        style={{ fontSize: '0.6rem' }}
                                                                    >
                                                                        {String(it.action || '').toUpperCase()}
                                                                    </span>
                                                                    <span className="fs-2xs text-body-secondary fw-semibold">
                                                                        {it.module}
                                                                    </span>
                                                                </div>
                                                                <span className="fs-2xs text-body-secondary text-nowrap">
                                                                    {it.relative_time}
                                                                </span>
                                                            </div>
                                                            <div className={`fs-xs text-body ${!it.is_read ? 'fw-bold' : 'fw-medium'}`}>
                                                                {it.title}
                                                            </div>
                                                            <div className="fs-2xs text-body-secondary mt-1">
                                                                {it.actor_name} • {it.actor_role}
                                                            </div>
                                                        </button>
                                                    ))}
                                                </div>
                                            )}
                                        </div>

                                        <div className="p-2 bg-body-tertiary border-top border-secondary-subtle">
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setNotifOpen(false);
                                                    router.visit('/super/notifications');
                                                }}
                                                className="btn btn-sm btn-primary w-100 rounded-3 fs-xs fw-semibold"
                                            >
                                                Lihat Semua Notifikasi
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>

                            <div className="d-none d-sm-block vr align-self-center" style={{ height: '1.5rem' }}></div>

                            {/* Profile Menu */}
                            <div className="position-relative" ref={profileWrapperRef}>
                                <button
                                    type="button"
                                    aria-expanded={profileOpen}
                                    onClick={() => {
                                        setNotifOpen(false);
                                        setProfileOpen((o) => !o);
                                    }}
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
                                        className="position-absolute end-0 mt-2 rounded-4 bg-body border p-2 shadow-lg animate-in fade-in zoom-in-95"
                                        style={{ width: '14rem', maxWidth: 'calc(100dvw - 1.5rem)', zIndex: 1060 }}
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
                        <AppBreadcrumb role="super" pathname={pathname} items={breadcrumbs} />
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
