import React, { useState, useEffect, useMemo } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const SETTING_SECTIONS = [
    {
        category: 'Keuangan & Billing',
        description: 'Konfigurasi pajak PPN, rekening pembayaran resmi, dan standar penagihan.',
        color: 'emerald',
        items: [
            {
                title: 'Pengaturan PPN & Rekening Bank',
                desc: 'Atur tarif PPN (%), mode include/exclude, nomor rekening BRI/Mandiri, dan syarat & ketentuan invoice.',
                href: '/super/finance/settings',
                icon: 'fa-solid fa-file-invoice-dollar',
                badge: 'Keuangan',
                keywords: 'ppn pajak rekening bank invoice billing terms',
            },
            {
                title: 'Manajemen Invoice & Pembayaran',
                desc: 'Kelola daftar tagihan, verifikasi pelunasan, dan cetak PDF invoice resmi.',
                href: '/super/finance/invoices',
                icon: 'fa-solid fa-receipt',
                badge: 'Billing',
                keywords: 'invoice tagihan pembayaran cetak pdf',
            },
        ],
    },
    {
        category: 'Operasional Depo & Kontainer',
        description: 'Master data ukuran, kategori, kapasitas TEUs, dan aturan FIFO per blok yard.',
        color: 'indigo',
        items: [
            {
                title: 'Setelan TEUs & Kapasitas Yard',
                desc: 'Konfigurasi konversi TEUs (20ft/40ft/45ft), kapasitas maksimal yard, dan ambang batas okupansi.',
                href: '/super/container/teus-settings',
                icon: 'fa-solid fa-sliders',
                badge: 'Kapasitas',
                keywords: 'teus kapasitas yard okupansi kontainer',
            },
            {
                title: 'Yard Map, Block & FIFO Settings',
                desc: 'Kelola peta blok lapangan penumpukan serta aturan prioritas FIFO di tiap blok.',
                href: '/super/container/yard',
                icon: 'fa-solid fa-cubes',
                badge: 'Yard & FIFO',
                keywords: 'yard map block fifo penumpukan lokasi',
            },
            {
                title: 'Size & Jenis Kontainer',
                desc: 'Master referensi ukuran (20ft, 40ft, HQ) dan tipe kontainer (Dry, Reefer, Open Top).',
                href: '/super/container/size-type',
                icon: 'fa-solid fa-ruler-combined',
                badge: 'Master Data',
                keywords: 'size jenis ukuran tipe kontainer 20ft 40ft',
            },
            {
                title: 'Kategori & Grade Kontainer',
                desc: 'Standar klasifikasi kondisi & grade kontainer (A, B, C, DM) untuk inspeksi Gate-In.',
                href: '/super/container/category-grade',
                icon: 'fa-solid fa-tags',
                badge: 'Master Data',
                keywords: 'kategori grade kondisi inspeksi',
            },
        ],
    },
    {
        category: 'Gudang & Pelanggan',
        description: 'Pengaturan blok gudang penyimpanan serta profil dan data master pelanggan.',
        color: 'amber',
        items: [
            {
                title: 'Master Block Gudang',
                desc: 'Atur daftar blok gudang, kapasitas rak/slot, dan status ketersediaan ruang simpan.',
                href: '/super/warehouse/blocks',
                icon: 'fa-solid fa-warehouse',
                badge: 'Gudang',
                keywords: 'gudang warehouse block slot kapasitas',
            },
            {
                title: 'Data Pelanggan (Customers)',
                desc: 'Kelola profil perusahaan pelanggan, kontak PIC, NPWP, dan akses portal pelanggan.',
                href: '/super/customer',
                icon: 'fa-solid fa-users',
                badge: 'Pelanggan',
                keywords: 'customer pelanggan npwp pic',
            },
        ],
    },
    {
        category: 'Akun, Pengguna & Keamanan',
        description: 'Pengelolaan profil admin, kata sandi, hak akses role, dan arsip dokumen.',
        color: 'sky',
        items: [
            {
                title: 'Profil Saya & Foto Akun',
                desc: 'Ubah nama, email, foto avatar, nomor telepon, dan alamat akun Anda.',
                href: '/super/profile',
                icon: 'fa-solid fa-user-shield',
                badge: 'Akun',
                keywords: 'profil akun avatar nama email',
            },
            {
                title: 'Ganti Password',
                desc: 'Perbarui kata sandi akun secara berkala pada halaman keamanan terpisah.',
                href: '/super/profile/password',
                icon: 'fa-solid fa-key',
                badge: 'Keamanan',
                keywords: 'password kata sandi keamanan security',
            },
            {
                title: 'Manajemen Pengguna & Role',
                desc: 'Tambah atau ubah akun staff (Super Admin, Admin, Finance, Warehouse, Customer) dan hak aksesnya.',
                href: '/super/users',
                icon: 'fa-solid fa-users-gear',
                badge: 'Akses',
                keywords: 'user pengguna role permission spatie',
            },
            {
                title: 'Dokumen & Arsip Perusahaan',
                desc: 'Kelola dokumen SOP, perjanjian, dan berkas operasional internal depo.',
                href: '/super/document',
                icon: 'fa-solid fa-file-lines',
                badge: 'Arsip',
                keywords: 'dokumen arsip sop file',
            },
            {
                title: 'Berita & Pengumuman',
                desc: 'Publikasi pengumuman operasional dan berita resmi di halaman portal.',
                href: '/super/news',
                icon: 'fa-solid fa-newspaper',
                badge: 'Konten',
                keywords: 'berita pengumuman news portal',
            },
        ],
    },
];

const COLOR_MAP = {
    emerald: {
        iconBg: 'border surface-soft-emerald text-success border-success-subtle',
        badge: 'surface-soft-emerald text-success',
        hoverBorder: 'bs-noop',
    },
    indigo: {
        iconBg: 'border surface-soft-indigo text-indigo border-primary-subtle',
        badge: 'surface-soft-indigo text-indigo',
        hoverBorder: 'bs-noop',
    },
    amber: {
        iconBg: 'border surface-soft-amber text-warning border-warning-subtle',
        badge: 'surface-soft-amber text-warning',
        hoverBorder: 'bs-noop',
    },
    sky: {
        iconBg: 'border surface-soft-cyan text-primary border-info-subtle',
        badge: 'surface-soft-cyan text-primary',
        hoverBorder: 'bs-noop',
    },
};

export default function Settings({
    title = 'Pengaturan Aplikasi | Super Admin',
    systemInfo = {},
    financeSummary = {},
    stats = {},
}) {
    const { auth } = usePage().props;
    const [searchQuery, setSearchQuery] = useState('');
    const [themeMode, setThemeMode] = useState(() => {
        if (typeof window === 'undefined') return 'light';
        return localStorage.getItem('theme') || (document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    });
    const [sidebarDefaultCollapsed, setSidebarDefaultCollapsed] = useState(() => {
        if (typeof window === 'undefined') return false;
        return localStorage.getItem('sidebar_collapsed') === 'true';
    });
    const [prefSavedNotice, setPrefSavedNotice] = useState('');

    useEffect(() => {
        if (!prefSavedNotice) return;
        const t = setTimeout(() => setPrefSavedNotice(''), 2500);
        return () => clearTimeout(t);
    }, [prefSavedNotice]);

    const handleThemeChange = (nextTheme) => {
        setThemeMode(nextTheme);
        if (typeof window !== 'undefined') {
            localStorage.setItem('theme', nextTheme);
            const isDark = nextTheme === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
        }
        setPrefSavedNotice(`Tema tampilan diubah ke ${nextTheme === 'dark' ? 'Dark Mode' : 'Light Mode'}.`);
    };

    const handleSidebarPrefChange = (collapsed) => {
        setSidebarDefaultCollapsed(collapsed);
        if (typeof window !== 'undefined') {
            localStorage.setItem('sidebar_collapsed', collapsed ? 'true' : 'false');
        }
        setPrefSavedNotice(
            `Preferensi sidebar disimpan (${collapsed ? 'Minimize' : 'Expanded'}). Reload halaman untuk menerapkan default.`
        );
    };

    const handleBack = (e) => {
        e.preventDefault();
        if (typeof window !== 'undefined' && typeof window.goBackRealtime === 'function') {
            window.goBackRealtime('/super/dashboard');
        } else if (typeof window !== 'undefined') {
            window.history.back();
        }
    };

    const filteredSections = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return SETTING_SECTIONS;
        return SETTING_SECTIONS.map((section) => ({
            ...section,
            items: section.items.filter(
                (item) =>
                    item.title.toLowerCase().includes(q) ||
                    item.desc.toLowerCase().includes(q) ||
                    item.keywords.toLowerCase().includes(q) ||
                    section.category.toLowerCase().includes(q)
            ),
        })).filter((section) => section.items.length > 0);
    }, [searchQuery]);

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4">

                {/* Header Banner */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div className="d-flex align-items-start gap-3">
                        <div className="h-12 w-12 rounded-4 bg-gradient-indigo text-white d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                            <i className="fa-solid fa-gear fs-4" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo mb-1">
                                Sistem • Pusat Konfigurasi
                            </div>
                            <h1 className="fs-3 fw-bold text-body">
                                Pengaturan &amp; Referensi Aplikasi
                            </h1>
                            <p className="fs-sm text-body-secondary mt-1">
                                Kelola preferensi tampilan, akses cepat konfigurasi modul operasional, dan pantau status sistem.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={handleBack}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-secondary-subtle bg-body fs-sm fw-medium text-body-secondary cursor-pointer"
                        >
                            <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                {/* Live Toast Notice for Local Preferences */}
                {prefSavedNotice && (
                    <div className="surface-soft-emerald border border-success-subtle text-success px-3 py-3 rounded-3 fs-sm d-flex align-items-center gap-2">
                        <i className="fa-solid fa-circle-check text-success" aria-hidden="true"></i>
                        <span>{prefSavedNotice}</span>
                    </div>
                )}

                {/* Quick Summary Strip + Search */}
                <div className="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
                    <div className="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm d-flex align-items-center gap-3">
                        <i className="fa-solid fa-magnifying-glass text-body-secondary ps-1" aria-hidden="true"></i>
                        <input autoComplete="off"
                            type="search"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Cari pengaturan (misal: PPN, TEUs, FIFO, Password, Role, Gudang)..."
                            className="w-100 bg-transparent fs-sm text-body placeholder-gray-400"
                        />
                        {searchQuery && (
                            <button
                                type="button"
                                onClick={() => setSearchQuery('')}
                                className="fs-xs text-body-secondary px-2 py-1 rounded-3 cursor-pointer"
                            >
                                Reset
                            </button>
                        )}
                    </div>

                    <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm d-flex align-items-center justify-content-between gap-3">
                        <div className="min-w-0">
                            <div className="fs-2xs fw-semibold text-uppercase text-body-secondary">
                                Tarif PPN Aktif
                            </div>
                            <div className="fs-sm fw-bold text-body text-truncate">
                                {financeSummary.ppn_rate ?? '11'}% ({financeSummary.ppn_mode ?? 'exclude'})
                            </div>
                        </div>
                        <button
                            type="button"
                            onClick={() => router.visit('/super/finance/settings')}
                            className="fs-xs fw-semibold text-indigo surface-soft-indigo border-0 px-3 py-2 rounded-3 flex-shrink-0"
                        >
                            Ubah PPN
                        </button>
                    </div>
                </div>

                {/* Interactive UI Preferences */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 mb-3">
                        <div>
                            <h2 className="fs-6 fw-bold text-body">Preferensi Tampilan &amp; Navigasi</h2>
                            <p className="fs-xs text-body-secondary">
                                Pengaturan ini tersimpan langsung di browser untuk akun{' '}
                                <span className="fw-semibold text-body-secondary">{auth?.user?.name || 'Admin'}</span>.
                            </p>
                        </div>
                    </div>

                    <div className="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        {/* Theme Selector */}
                        <div className="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-3">
                            <div className="d-flex align-items-center gap-3">
                                <div className="h-10 w-10 rounded-3 bg-body border border-secondary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                                    <i className={`fa-solid ${themeMode === 'dark' ? 'fa-moon' : 'fa-sun'}`} aria-hidden="true"></i>
                                </div>
                                <div>
                                    <div className="fs-sm fw-semibold text-body">Tema Antarmuka</div>
                                    <div className="fs-xs text-body-secondary">Pilih tampilan terang atau gelap</div>
                                </div>
                            </div>
                            <div className="d-inline-flex rounded-3 bg-body border border-secondary-subtle p-1 flex-shrink-0">
                                <button
                                    type="button"
                                    onClick={() => handleThemeChange('light')}
                                    className={`px-3 py-2 rounded-3 fs-xs fw-semibold cursor-pointer ${
                                        themeMode !== 'dark'
                                            ? 'btn-indigo text-white'
                                            : 'text-body-secondary'
                                    }`}
                                >
                                    Light
                                </button>
                                <button
                                    type="button"
                                    onClick={() => handleThemeChange('dark')}
                                    className={`px-3 py-2 rounded-3 fs-xs fw-semibold cursor-pointer ${
                                        themeMode === 'dark'
                                            ? 'btn-indigo text-white'
                                            : 'text-body-secondary'
                                    }`}
                                >
                                    Dark
                                </button>
                            </div>
                        </div>

                        {/* Sidebar Default Selector */}
                        <div className="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-3">
                            <div className="d-flex align-items-center gap-3">
                                <div className="h-10 w-10 rounded-3 bg-body border border-secondary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                                    <i className="fa-solid fa-table-columns" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <div className="fs-sm fw-semibold text-body">Mode Sidebar Default</div>
                                    <div className="fs-xs text-body-secondary">Ukuran sidebar saat membuka halaman</div>
                                </div>
                            </div>
                            <div className="d-inline-flex rounded-3 bg-body border border-secondary-subtle p-1 flex-shrink-0">
                                <button
                                    type="button"
                                    onClick={() => handleSidebarPrefChange(false)}
                                    className={`px-3 py-2 rounded-3 fs-xs fw-semibold cursor-pointer ${
                                        !sidebarDefaultCollapsed
                                            ? 'btn-indigo text-white'
                                            : 'text-body-secondary'
                                    }`}
                                >
                                    Expanded
                                </button>
                                <button
                                    type="button"
                                    onClick={() => handleSidebarPrefChange(true)}
                                    className={`px-3 py-2 rounded-3 fs-xs fw-semibold cursor-pointer ${
                                        sidebarDefaultCollapsed
                                            ? 'btn-indigo text-white'
                                            : 'text-body-secondary'
                                    }`}
                                >
                                    Minimize
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Categorized Settings Directory */}
                {filteredSections.length === 0 ? (
                    <div className="bg-body rounded-4 border border-secondary-subtle p-3 text-center">
                        <i className="fa-solid fa-magnifying-glass fs-3 text-light mb-2" aria-hidden="true"></i>
                        <div className="fs-sm fw-semibold text-body-secondary">Pengaturan tidak ditemukan</div>
                        <p className="fs-xs text-body-secondary mt-1">
                            Coba kata kunci lain atau klik Reset untuk melihat semua referensi pengaturan.
                        </p>
                    </div>
                ) : (
                    <div className="bs-stack-4">
                        {filteredSections.map((section) => {
                            const palette = COLOR_MAP[section.color] || COLOR_MAP.indigo;
                            return (
                                <section key={section.category} className="bs-stack-3">
                                    <div>
                                        <h2 className="fs-6 fw-bold text-body">{section.category}</h2>
                                        <p className="fs-xs text-body-secondary">{section.description}</p>
                                    </div>
                                    <div className="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                                        {section.items.map((item) => (
                                            <Link
                                                key={item.href}
                                                href={item.href}
                                                className={`group bg-body rounded-4 border border-secondary-subtle ${palette.hoverBorder} p-3 shadow-sm d-flex align-items-start gap-3`}
                                            >
                                                <div
                                                    className={`h-11 w-11 rounded-3 border ${palette.iconBg} d-flex align-items-center justify-content-center flex-shrink-0`}
                                                >
                                                    <i className={`${item.icon} fs-6`} aria-hidden="true"></i>
                                                </div>
                                                <div className="flex-grow-1 min-w-0">
                                                    <div className="d-flex align-items-center justify-content-between gap-2">
                                                        <h3 className="fs-sm fw-bold text-body text-truncate">
                                                            {item.title}
                                                        </h3>
                                                        <span
                                                            className={`fs-2xs fw-bold text-uppercase px-2 py-1 rounded-2 flex-shrink-0 ${palette.badge}`}
                                                        >
                                                            {item.badge}
                                                        </span>
                                                    </div>
                                                    <p className="fs-xs text-body-secondary mt-1 lh-lg">{item.desc}</p>
                                                    <div className="mt-2 d-inline-flex align-items-center gap-2 fs-xs fw-semibold text-indigo">
                                                        <span>Buka Pengaturan</span>
                                                        <i
                                                            className="fa-solid fa-arrow-right fs-2xs"
                                                            aria-hidden="true"
                                                        ></i>
                                                    </div>
                                                </div>
                                            </Link>
                                        ))}
                                    </div>
                                </section>
                            );
                        })}
                    </div>
                )}

                {/* System & Application Technical Reference */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                    <div className="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h2 className="fs-6 fw-bold text-body">Informasi Sistem &amp; Referensi Aplikasi</h2>
                            <p className="fs-xs text-body-secondary">
                                Ringkasan lingkungan server dan data master aktif pada aplikasi.
                            </p>
                        </div>
                        <span
                            className={`d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-xs fw-semibold ${
                                systemInfo.db_connected
                                    ? 'surface-soft-emerald text-success'
                                    : 'surface-soft-rose text-danger'
                            }`}
                        >
                            <span
                                className={`h-2 w-2 rounded-pill ${
                                    systemInfo.db_connected ? 'bg-success text-white' : 'bg-danger text-white'
                                }`}
                            ></span>
                            {systemInfo.db_connected ? 'Database Terhubung' : 'Database Offline'}
                        </span>
                    </div>

                    <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3">
                        <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <div className="fs-2xs text-body-secondary fw-medium">Aplikasi</div>
                            <div className="fs-xs fw-bold text-body mt-1 text-truncate">
                                {systemInfo.app_name || 'Cipta Sinergi Sejahtera'}
                            </div>
                        </div>
                        <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <div className="fs-2xs text-body-secondary fw-medium">Environment</div>
                            <div className="fs-xs fw-bold text-body mt-1 text-uppercase">
                                {systemInfo.app_env || 'local'}
                            </div>
                        </div>
                        <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <div className="fs-2xs text-body-secondary fw-medium">Laravel / PHP</div>
                            <div className="fs-xs fw-bold text-body mt-1">
                                {systemInfo.laravel_version || '13.x'} / {systemInfo.php_version || '8.3'}
                            </div>
                        </div>
                        <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <div className="fs-2xs text-body-secondary fw-medium">Frontend Stack</div>
                            <div className="fs-xs fw-bold text-body mt-1">React 19 + Inertia v3</div>
                        </div>
                        <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <div className="fs-2xs text-body-secondary fw-medium">Total Pengguna</div>
                            <div className="fs-xs fw-bold text-body mt-1">{stats.users ?? '-'} akun</div>
                        </div>
                        <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <div className="fs-2xs text-body-secondary fw-medium">Total Kontainer</div>
                            <div className="fs-xs fw-bold text-body mt-1">{stats.containers ?? '-'} unit</div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperLayout>
    );
}
