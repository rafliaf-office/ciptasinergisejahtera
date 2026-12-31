import React from 'react';
import { Link, usePage } from '@inertiajs/react';

function titleizeSegment(seg = '') {
    const cleaned = decodeURIComponent(String(seg))
        .replace(/[-_]+/g, ' ')
        .trim();
    if (!cleaned) return '';
    return cleaned.replace(/\b\w/g, (c) => c.toUpperCase());
}

function normalizePath(raw = '') {
    const withoutQuery = String(raw || '').split('?')[0].split('#')[0];
    if (!withoutQuery || withoutQuery === '/') return '/';
    return withoutQuery.length > 1 && withoutQuery.endsWith('/')
        ? withoutQuery.slice(0, -1)
        : withoutQuery;
}

function extractDynamicBlock(pathname, props = {}) {
    const m = pathname.match(/\/yard\/block\/([^/]+)$/i);
    if (m) {
        const rawCode = decodeURIComponent(m[1]).replace(/^blok\s*/i, '').trim().toUpperCase();
        if (props?.blockName && String(props.blockName).trim() !== '' && String(props.blockName).trim() !== '-') {
            return String(props.blockName).trim();
        }
        if (props?.currentBlock?.code) {
            return String(props.currentBlock.code).trim();
        }
        return `Blok ${rawCode}`;
    }
    return '';
}

function extractDynamicLabel(props = {}, candidates = []) {
    for (const fn of candidates) {
        try {
            const val = fn(props);
            if (val && String(val).trim() !== '' && String(val).trim() !== '-') {
                return String(val).trim();
            }
        } catch (e) {}
    }
    return '';
}

export function resolveBreadcrumbs(role = 'super', rawPathname = '', pageProps = {}) {
    const pathname = normalizePath(rawPathname);
    const isGate = role === 'gate' || pathname.startsWith('/gate');
    const isTally = !isGate && (role === 'tally' || pathname.startsWith('/tally'));
    const dashHref = isGate ? '/gate/dashboard' : isTally ? '/tally/dashboard' : '/super/dashboard';
    const root = { label: 'Dashboard', href: dashHref, isHome: true };

    if (!pathname || pathname === '/' || pathname === dashHref) {
        return [{ label: 'Dashboard', isHome: true }];
    }

    // ======================
    // TALLY (/tally/*)
    // ======================
    if (isTally) {
        const tallyContainerNum = extractDynamicLabel(pageProps, [
            (p) => p?.item?.container_number,
            (p) => p?.container?.container_number,
        ]);
        const tallyWashNum = extractDynamicLabel(pageProps, [
            (p) => p?.washing?.container_number,
            (p) => p?.item?.container_number,
        ]);

        if (pathname === '/tally/master-data/container') {
            return [root, { label: 'Master Data' }, { label: 'Kontainer' }];
        }
        if (/^\/tally\/master-data\/container\/[^/]+(\/detail)?$/.test(pathname)) {
            return [
                root,
                { label: 'Master Data' },
                { label: 'Kontainer', href: '/tally/master-data/container' },
                { label: tallyContainerNum || 'Detail Kontainer' },
            ];
        }
        if (pathname.startsWith('/tally/master-data/komoditi')) {
            return [root, { label: 'Master Data' }, { label: 'Komoditi' }];
        }
        if (pathname === '/tally/container/mlo') {
            return [root, { label: 'Kontainer' }, { label: 'Kontainer MLO' }];
        }
        if (pathname === '/tally/container/washing') {
            return [root, { label: 'Kontainer' }, { label: 'Container Washing' }];
        }
        if (/^\/tally\/container\/washing\/[^/]+$/.test(pathname)) {
            return [
                root,
                { label: 'Kontainer' },
                { label: 'Container Washing', href: '/tally/container/washing' },
                { label: tallyWashNum ? `Detail ${tallyWashNum}` : 'Detail Washing' },
            ];
        }

        const parts = pathname.replace(/^\/tally\/?/, '').split('/').filter(Boolean);
        return [root, ...parts.map((p) => ({ label: titleizeSegment(p) }))];
    }

    // ======================
    // ADMIN GATE (/gate/*)
    // ======================
    if (isGate) {
        const gateContainerNum = extractDynamicLabel(pageProps, [
            (p) => p?.item?.container_number,
            (p) => p?.container?.container_number,
        ]);
        const gateLoloNum = extractDynamicLabel(pageProps, [
            (p) => p?.record?.lolo_number,
            (p) => p?.lolo?.lolo_number,
            (p) => p?.item?.lolo_number,
        ]);
        const gateWashNum = extractDynamicLabel(pageProps, [
            (p) => p?.washing?.container_number,
            (p) => p?.item?.container_number,
        ]);
        const gateVesselName = extractDynamicLabel(pageProps, [
            (p) => p?.vessel,
        ]);
        const gateReportMloName = extractDynamicLabel(pageProps, [
            (p) => p?.mlo?.mlo_name,
            (p) => p?.mloName,
        ]);
        const gateMloName = extractDynamicLabel(pageProps, [
            (p) => p?.item?.mlo_name,
        ]);

        if (pathname === '/gate/master-data/container') {
            return [root, { label: 'Master Data' }, { label: 'Kontainer' }];
        }
        if (/^\/gate\/master-data\/container\/[^/]+(\/detail)?$/.test(pathname)) {
            return [
                root,
                { label: 'Master Data' },
                { label: 'Kontainer', href: '/gate/master-data/container' },
                { label: gateContainerNum || 'Detail Kontainer' },
            ];
        }
        if (pathname.startsWith('/gate/master-data/komoditi')) {
            return [root, { label: 'Master Data' }, { label: 'Komoditi' }];
        }
        if (pathname === '/gate/container/mlo') {
            return [root, { label: 'Kontainer' }, { label: 'MLO Kontainer' }];
        }
        if (/^\/gate\/container\/mlo\/[^/]+\/containers$/.test(pathname)) {
            const meta = pageProps?.filterMeta;
            return [
                root,
                { label: 'Kontainer' },
                { label: 'MLO Kontainer', href: '/gate/container/mlo' },
                { label: meta?.label || gateMloName || 'Detail MLO', href: meta?.detail_url },
                { label: 'Total Kontainer' },
            ];
        }
        if (/^\/gate\/container\/mlo\/[^/]+$/.test(pathname)) {
            return [
                root,
                { label: 'Kontainer' },
                { label: 'MLO Kontainer', href: '/gate/container/mlo' },
                { label: gateMloName || 'Detail MLO' },
            ];
        }
        if (pathname === '/gate/container/stock') {
            return [root, { label: 'Kontainer' }, { label: 'Stok Kontainer' }];
        }
        if (pathname === '/gate/container/washing') {
            return [root, { label: 'Kontainer' }, { label: 'Washing Kontainer' }];
        }
        if (/^\/gate\/container\/washing\/[^/]+$/.test(pathname)) {
            return [
                root,
                { label: 'Kontainer' },
                { label: 'Washing Kontainer', href: '/gate/container/washing' },
                { label: gateWashNum ? `Detail ${gateWashNum}` : 'Detail Washing' },
            ];
        }
        if (pathname === '/gate/container/yard') {
            return [root, { label: 'Kontainer' }, { label: 'Lihat Blok Yard' }];
        }
        if (/^\/gate\/container\/yard\/block\/[^/]+$/.test(pathname)) {
            return [
                root,
                { label: 'Kontainer' },
                { label: 'Lihat Blok Yard', href: '/gate/container/yard' },
                { label: extractDynamicBlock(pathname, pageProps) || 'Detail Blok' },
            ];
        }
        if (pathname.startsWith('/gate/lolo/report')) {
            return [root, { label: 'Laporan' }, { label: 'Laporan Harian Per Shift' }];
        }
        if (pathname === '/gate/reports/vessel/detail') {
            return [
                root,
                { label: 'Laporan' },
                { label: 'Laporan Per Kapal', href: '/gate/reports/vessel' },
                { label: gateVesselName || 'Rincian Kapal' },
            ];
        }
        if (pathname.startsWith('/gate/reports/vessel')) {
            return [root, { label: 'Laporan' }, { label: 'Laporan Per Kapal' }];
        }
        if (pathname === '/gate/reports/mlo/detail') {
            return [
                root,
                { label: 'Laporan' },
                { label: 'Laporan Per MLO', href: '/gate/reports/mlo' },
                { label: gateReportMloName || 'Rincian MLO' },
            ];
        }
        if (pathname.startsWith('/gate/reports/mlo')) {
            return [root, { label: 'Laporan' }, { label: 'Laporan Per MLO' }];
        }
        if (pathname === '/gate/reports/early-stack-full/detail') {
            return [
                root,
                { label: 'Laporan' },
                { label: 'Laporan Early Stack FULL', href: '/gate/reports/early-stack-full' },
                { label: gateVesselName || 'Rincian Kapal' },
            ];
        }
        if (pathname.startsWith('/gate/reports/early-stack-full')) {
            return [root, { label: 'Laporan' }, { label: 'Laporan Early Stack FULL' }];
        }
        if (pathname.startsWith('/gate/reports')) {
            return [root, { label: 'Laporan' }, { label: 'Ringkasan Laporan' }];
        }
        if (pathname === '/gate/lolo') {
            return [root, { label: 'Transaksi' }, { label: 'LOLO' }];
        }
        if (pathname === '/gate/lolo/receiving') {
            return [root, { label: 'Transaksi' }, { label: 'LOLO', href: '/gate/lolo' }, { label: 'Receiving' }];
        }
        if (pathname === '/gate/lolo/delivery') {
            return [root, { label: 'Transaksi' }, { label: 'LOLO', href: '/gate/lolo' }, { label: 'Delivery' }];
        }
        if (pathname === '/gate/lolo/relokasi') {
            return [root, { label: 'Transaksi' }, { label: 'LOLO', href: '/gate/lolo' }, { label: 'Relokasi' }];
        }
        if (pathname === '/gate/lolo/create') {
            return [root, { label: 'Transaksi' }, { label: 'LOLO', href: '/gate/lolo' }, { label: 'Tambah LOLO' }];
        }
        if (/^\/gate\/lolo\/[^/]+\/edit$/.test(pathname)) {
            return [
                root,
                { label: 'Transaksi' },
                { label: 'LOLO', href: '/gate/lolo' },
                { label: gateLoloNum ? `Edit ${gateLoloNum}` : 'Edit LOLO' },
            ];
        }
        if (/^\/gate\/lolo\/[^/]+$/.test(pathname)) {
            return [
                root,
                { label: 'Transaksi' },
                { label: 'LOLO', href: '/gate/lolo' },
                { label: gateLoloNum ? `Detail ${gateLoloNum}` : 'Detail LOLO' },
            ];
        }
        if (pathname === '/gate/container/receiving') {
            return [root, { label: 'Transaksi' }, { label: 'Receiving' }];
        }
        if (pathname === '/gate/container/receiving/create') {
            return [root, { label: 'Transaksi' }, { label: 'Receiving', href: '/gate/container/receiving' }, { label: 'Tambah Receiving' }];
        }
        if (/^\/gate\/container\/receiving\/[^/]+\/detail$/.test(pathname)) {
            return [
                root,
                { label: 'Transaksi' },
                { label: 'Receiving', href: '/gate/container/receiving' },
                { label: gateContainerNum ? `Detail ${gateContainerNum}` : 'Detail Receiving' },
            ];
        }
        if (/^\/gate\/container\/receiving\/[^/]+\/pdf-preview$/.test(pathname)) {
            return [root, { label: 'Transaksi' }, { label: 'Receiving', href: '/gate/container/receiving' }, { label: 'Preview PDF' }];
        }
        if (pathname === '/gate/container/delivery') {
            return [root, { label: 'Transaksi' }, { label: 'Delivery' }];
        }
        if (pathname === '/gate/container/delivery/create') {
            return [root, { label: 'Transaksi' }, { label: 'Delivery', href: '/gate/container/delivery' }, { label: 'Tambah Delivery' }];
        }
        if (/^\/gate\/container\/delivery\/[^/]+\/detail$/.test(pathname)) {
            return [
                root,
                { label: 'Transaksi' },
                { label: 'Delivery', href: '/gate/container/delivery' },
                { label: gateContainerNum ? `Detail ${gateContainerNum}` : 'Detail Delivery' },
            ];
        }
        if (/^\/gate\/container\/delivery\/[^/]+\/pdf-preview$/.test(pathname)) {
            return [root, { label: 'Transaksi' }, { label: 'Delivery', href: '/gate/container/delivery' }, { label: 'Preview PDF' }];
        }

        // Fallback for any other /gate/* path
        const parts = pathname.replace(/^\/gate\/?/, '').split('/').filter(Boolean);
        return [root, ...parts.map((p) => ({ label: titleizeSegment(p) }))];
    }

    // ======================
    // SUPER ADMIN (/super/*)
    // ======================
    const containerNum = extractDynamicLabel(pageProps, [
        (p) => p?.item?.container_number,
        (p) => p?.container?.container_number,
        (p) => p?.data?.container_number,
    ]);
    const customerName = extractDynamicLabel(pageProps, [
        (p) => p?.customer?.short_name,
        (p) => p?.customer?.name,
    ]);
    const loloNum = extractDynamicLabel(pageProps, [
        (p) => p?.record?.lolo_number,
        (p) => p?.lolo?.lolo_number,
        (p) => p?.item?.lolo_number,
    ]);
    const washNum = extractDynamicLabel(pageProps, [
        (p) => p?.washing?.container_number,
        (p) => p?.item?.container_number,
    ]);
    const damageLabel = extractDynamicLabel(pageProps, [
        (p) => (p?.item?.container_number && p?.item?.container_number !== '-' ? p.item.container_number : ''),
        (p) => (p?.item?.container_damage_id ? `#DMG-${p.item.container_damage_id}` : ''),
    ]);
    const userName = extractDynamicLabel(pageProps, [
        (p) => p?.editUser?.name,
        (p) => p?.targetUser?.name,
    ]);
    const levelName = extractDynamicLabel(pageProps, [
        (p) => p?.level?.name,
    ]);
    const vesselName = extractDynamicLabel(pageProps, [
        (p) => p?.vessel,
    ]);
    const reportMloName = extractDynamicLabel(pageProps, [
        (p) => p?.mlo?.mlo_name,
        (p) => p?.mloName,
    ]);
    const komoditiName = extractDynamicLabel(pageProps, [
        (p) => p?.komoditi?.nama,
    ]);

    // Master Data
    if (pathname === '/super/master-data/container') {
        return [root, { label: 'Master Data' }, { label: 'Kontainer' }];
    }
    if (pathname === '/super/master-data/container/import') {
        return [root, { label: 'Master Data' }, { label: 'Kontainer', href: '/super/master-data/container' }, { label: 'Import Kontainer' }];
    }
    if (pathname === '/super/master-data/container/import/check') {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Kontainer', href: '/super/master-data/container' },
            { label: 'Import Kontainer', href: '/super/master-data/container/import' },
            { label: 'Cek Import' },
        ];
    }
    if (pathname === '/super/master-data/container/mlo-import') {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Kontainer', href: '/super/master-data/container' },
            { label: 'Import Update MLO' },
        ];
    }
    if (pathname === '/super/master-data/container/mlo-import/check') {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Kontainer', href: '/super/master-data/container' },
            { label: 'Import Update MLO', href: '/super/master-data/container/mlo-import' },
            { label: 'Cek Data Import' },
        ];
    }
    if (pathname === '/super/master-data/komoditi/create') {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Komoditi', href: '/super/master-data/komoditi' },
            { label: 'Tambah Komoditi' },
        ];
    }
    if (/^\/super\/master-data\/komoditi\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Komoditi', href: '/super/master-data/komoditi' },
            { label: komoditiName ? `Edit ${komoditiName}` : 'Edit Komoditi' },
        ];
    }
    if (pathname.startsWith('/super/master-data/komoditi')) {
        return [root, { label: 'Master Data' }, { label: 'Komoditi' }];
    }

    // Container Detail / Edit / Edit Yard
    if (/^\/super\/master-data\/container\/[^/]+(\/(detail|tracking))?$/.test(pathname)) {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Kontainer', href: '/super/master-data/container' },
            { label: containerNum || 'Detail Kontainer' },
        ];
    }
    if (/^\/super\/master-data\/container\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Master Data' },
            { label: 'Kontainer', href: '/super/master-data/container' },
            { label: containerNum ? `Edit ${containerNum}` : 'Edit Kontainer' },
        ];
    }
    if (/^\/super\/container\/[^/]+\/edit-yard$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Yard Map & Block', href: '/super/container/yard' },
            { label: containerNum ? `Posisi Yard ${containerNum}` : 'Update Posisi Yard' },
        ];
    }

    // Container Operations
    const mloName = extractDynamicLabel(pageProps, [
        (p) => p?.item?.mlo_name,
    ]);
    if (pathname === '/super/container/mlo') {
        return [root, { label: 'Kontainer' }, { label: 'MLO Kontainer' }];
    }
    if (pathname === '/super/container/mlo/create') {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'MLO Kontainer', href: '/super/container/mlo' },
            { label: 'Tambah MLO' },
        ];
    }
    if (/^\/super\/container\/mlo\/[^/]+\/containers$/.test(pathname)) {
        const meta = pageProps?.filterMeta;
        return [
            root,
            { label: 'Kontainer' },
            { label: 'MLO Kontainer', href: '/super/container/mlo' },
            { label: meta?.label || mloName || 'Detail MLO', href: meta?.detail_url },
            { label: 'Total Kontainer' },
        ];
    }
    if (/^\/super\/container\/mlo\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'MLO Kontainer', href: '/super/container/mlo' },
            { label: mloName ? `Edit ${mloName}` : 'Edit MLO' },
        ];
    }
    if (/^\/super\/container\/mlo\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'MLO Kontainer', href: '/super/container/mlo' },
            { label: mloName || 'Detail MLO' },
        ];
    }
    const sizeLabel = extractDynamicLabel(pageProps, [
        (p) => p?.size?.code,
        (p) => p?.size?.name,
    ]);
    if (pathname === '/super/container/sizes' || pathname === '/super/container/types') {
        return [root, { label: 'Kontainer' }, { label: 'Size Kontainer' }];
    }
    if (pathname === '/super/container/sizes/create') {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Size Kontainer', href: '/super/container/sizes' },
            { label: 'Tambah Ukuran' },
        ];
    }
    if (/^\/super\/container\/sizes\/[^/]+\/containers$/.test(pathname)) {
        const meta = pageProps?.filterMeta;
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Size Kontainer', href: '/super/container/sizes' },
            { label: meta?.label || sizeLabel || 'Detail Size', href: meta?.detail_url },
            { label: 'Total Kontainer' },
        ];
    }
    if (/^\/super\/container\/sizes\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Size Kontainer', href: '/super/container/sizes' },
            { label: sizeLabel ? `Edit ${sizeLabel}` : 'Edit Size' },
        ];
    }
    if (/^\/super\/container\/sizes\/[^/]+(\/detail)?$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Size Kontainer', href: '/super/container/sizes' },
            { label: sizeLabel || 'Detail Size' },
        ];
    }
    const gradeName = extractDynamicLabel(pageProps, [
        (p) => p?.grade?.name,
    ]);
    if (pathname === '/super/container/grades') {
        return [root, { label: 'Kontainer' }, { label: 'Grade Kontainer' }];
    }
    if (pathname === '/super/container/grades/create') {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Grade Kontainer', href: '/super/container/grades' },
            { label: 'Tambah Grade' },
        ];
    }
    if (/^\/super\/container\/grades\/[^/]+\/containers$/.test(pathname)) {
        const meta = pageProps?.filterMeta;
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Grade Kontainer', href: '/super/container/grades' },
            { label: meta?.label || gradeName || 'Detail Grade', href: meta?.detail_url },
            { label: 'Total Kontainer' },
        ];
    }
    if (/^\/super\/container\/grades\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Grade Kontainer', href: '/super/container/grades' },
            { label: gradeName ? `Edit ${gradeName}` : 'Edit Grade' },
        ];
    }
    if (/^\/super\/container\/grades\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Grade Kontainer', href: '/super/container/grades' },
            { label: gradeName || 'Detail Grade' },
        ];
    }
    const categoryName = extractDynamicLabel(pageProps, [
        (p) => p?.category?.container_category_name,
        (p) => p?.category?.name,
    ]);
    if (pathname === '/super/container/categories') {
        return [root, { label: 'Kontainer' }, { label: 'Kategori Kontainer' }];
    }
    if (pathname === '/super/container/categories/create') {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Kategori Kontainer', href: '/super/container/categories' },
            { label: 'Tambah Kategori' },
        ];
    }
    if (/^\/super\/container\/categories\/[^/]+\/containers$/.test(pathname)) {
        const meta = pageProps?.filterMeta;
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Kategori Kontainer', href: '/super/container/categories' },
            { label: meta?.label || categoryName || 'Detail Kategori', href: meta?.detail_url },
            { label: 'Total Kontainer' },
        ];
    }
    if (/^\/super\/container\/categories\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Kategori Kontainer', href: '/super/container/categories' },
            { label: categoryName ? `Edit ${categoryName}` : 'Edit Kategori' },
        ];
    }
    if (/^\/super\/container\/categories\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Kategori Kontainer', href: '/super/container/categories' },
            { label: categoryName || 'Detail Kategori' },
        ];
    }
    if (pathname === '/super/container/stock') {
        return [root, { label: 'Kontainer' }, { label: 'Stok Kontainer' }];
    }
    if (pathname === '/super/container/stock/import') {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Stok Kontainer', href: '/super/container/stock' },
            { label: 'Import Update Stok' },
        ];
    }
    if (pathname === '/super/container/stock/import/check') {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Stok Kontainer', href: '/super/container/stock' },
            { label: 'Import Update Stok', href: '/super/container/stock/import' },
            { label: 'Cek Data & Movement' },
        ];
    }
    if (pathname === '/super/transaction/lolo') {
        return [root, { label: 'Transaksi' }, { label: 'LOLO' }];
    }
    if (pathname === '/super/transaction/lolo/create') {
        return [root, { label: 'Transaksi' }, { label: 'LOLO', href: '/super/transaction/lolo' }, { label: 'Tambah LOLO' }];
    }
    if (/^\/super\/transaction\/lolo\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Transaksi' },
            { label: 'LOLO', href: '/super/transaction/lolo' },
            { label: loloNum ? `Edit ${loloNum}` : 'Edit LOLO' },
        ];
    }
    if (/^\/super\/transaction\/lolo\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Transaksi' },
            { label: 'LOLO', href: '/super/transaction/lolo' },
            { label: loloNum ? `Detail ${loloNum}` : 'Detail LOLO' },
        ];
    }
    if (pathname.startsWith('/super/transaction/lolo/report')) {
        return [root, { label: 'Laporan' }, { label: 'Laporan Harian Per Shift' }];
    }
    if (pathname.startsWith('/super/transaction/gate-approvals')) {
        return [root, { label: 'Transaksi' }, { label: 'Approval Gate' }];
    }
    if (pathname === '/super/container/receiving') {
        return [root, { label: 'Kontainer' }, { label: 'Receiving' }];
    }
    if (pathname === '/super/container/receiving/create') {
        return [root, { label: 'Kontainer' }, { label: 'Receiving', href: '/super/container/receiving' }, { label: 'Tambah Receiving' }];
    }
    if (pathname === '/super/container/receiving/create-multi') {
        return [root, { label: 'Kontainer' }, { label: 'Receiving', href: '/super/container/receiving' }, { label: 'Tambah Receiving Multi' }];
    }
    if (/^\/super\/container\/receiving\/[^/]+\/detail$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Receiving', href: '/super/container/receiving' },
            { label: containerNum ? `Detail ${containerNum}` : 'Detail Receiving' },
        ];
    }
    if (/^\/super\/container\/receiving\/[^/]+\/pdf-preview$/.test(pathname)) {
        return [root, { label: 'Kontainer' }, { label: 'Receiving', href: '/super/container/receiving' }, { label: 'Preview PDF' }];
    }
    if (pathname === '/super/container/delivery') {
        return [root, { label: 'Kontainer' }, { label: 'Delivery' }];
    }
    if (pathname === '/super/container/delivery/create') {
        return [root, { label: 'Kontainer' }, { label: 'Delivery', href: '/super/container/delivery' }, { label: 'Tambah Delivery' }];
    }
    if (/^\/super\/container\/delivery\/[^/]+\/detail$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Delivery', href: '/super/container/delivery' },
            { label: containerNum ? `Detail ${containerNum}` : 'Detail Delivery' },
        ];
    }
    if (/^\/super\/container\/delivery\/[^/]+\/pdf-preview$/.test(pathname)) {
        return [root, { label: 'Kontainer' }, { label: 'Delivery', href: '/super/container/delivery' }, { label: 'Preview PDF' }];
    }
    if (pathname === '/super/container/movement/import') {
        return [root, { label: 'Kontainer' }, { label: 'Import Movement' }];
    }
    if (pathname === '/super/container/movement/check-page') {
        return [root, { label: 'Kontainer' }, { label: 'Import Movement', href: '/super/container/movement/import' }, { label: 'Cek Movement' }];
    }
    if (pathname === '/super/container/yard' || pathname === '/super/container/occupancy') {
        return [root, { label: 'Kontainer' }, { label: 'Yard Map & Block' }];
    }
    if (/^\/super\/container\/yard\/block\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Yard Map & Block', href: '/super/container/yard' },
            { label: extractDynamicBlock(pathname, pageProps) || 'Detail Blok' },
        ];
    }
    if (pathname === '/super/container/teus' || pathname === '/super/container/teus-settings') {
        return [root, { label: 'Kontainer' }, { label: 'Setelan TEUs & Kapasitas' }];
    }
    if (pathname === '/super/container/washing') {
        return [root, { label: 'Kontainer' }, { label: 'Washing Kontainer' }];
    }
    if (pathname === '/super/container/washing/create') {
        return [root, { label: 'Kontainer' }, { label: 'Washing Kontainer', href: '/super/container/washing' }, { label: 'Tambah Washing' }];
    }
    if (/^\/super\/container\/washing\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Washing Kontainer', href: '/super/container/washing' },
            { label: washNum ? `Edit ${washNum}` : 'Edit Washing' },
        ];
    }
    if (/^\/super\/container\/washing\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Washing Kontainer', href: '/super/container/washing' },
            { label: washNum ? `Detail ${washNum}` : 'Detail Washing' },
        ];
    }
    if (pathname === '/super/container/damage') {
        return [root, { label: 'Kontainer' }, { label: 'Damage Kontainer' }];
    }
    if (pathname === '/super/container/damage/create') {
        return [root, { label: 'Kontainer' }, { label: 'Damage Kontainer', href: '/super/container/damage' }, { label: 'Tambah Damage' }];
    }
    if (/^\/super\/container\/damage\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Damage Kontainer', href: '/super/container/damage' },
            { label: damageLabel ? `Edit ${damageLabel}` : 'Edit Damage' },
        ];
    }
    if (/^\/super\/container\/damage\/[^/]+$/.test(pathname)) {
        return [
            root,
            { label: 'Kontainer' },
            { label: 'Damage Kontainer', href: '/super/container/damage' },
            { label: damageLabel ? `Detail ${damageLabel}` : 'Detail Damage' },
        ];
    }

    // Gudang
    if (pathname === '/super/warehouse' || pathname === '/super/warehouse/dashboard') {
        return [root, { label: 'Gudang' }, { label: 'Ringkasan Gudang' }];
    }
    if (pathname.startsWith('/super/warehouse/items')) {
        return [root, { label: 'Gudang' }, { label: 'Daftar Barang' }];
    }
    if (pathname.startsWith('/super/warehouse/leases')) {
        return [root, { label: 'Gudang' }, { label: 'Sewa Gudang' }];
    }
    if (pathname.startsWith('/super/warehouse/storage')) {
        return [root, { label: 'Gudang' }, { label: 'Storage & Tata Ruang' }];
    }
    if (pathname.startsWith('/super/warehouse/movements')) {
        return [root, { label: 'Gudang' }, { label: 'Barang Masuk / Keluar' }];
    }

    // Pelanggan & Kontrak
    if (pathname === '/super/customer') {
        return [root, { label: 'Pelanggan' }, { label: 'Data Pelanggan' }];
    }
    if (pathname === '/super/customer/create') {
        return [root, { label: 'Pelanggan' }, { label: 'Data Pelanggan', href: '/super/customer' }, { label: 'Tambah Pelanggan' }];
    }
    if (pathname === '/super/customer/contracts' || pathname === '/super/contract') {
        return [root, { label: 'Pelanggan' }, { label: 'Kontrak Pelanggan' }];
    }
    const custSubMatch = pathname.match(/^\/super\/customer\/([^/]+)(?:\/(.+))?$/);
    if (custSubMatch && !['create', 'contracts'].includes(custSubMatch[1])) {
        const custId = custSubMatch[1];
        const sub = custSubMatch[2] || '';
        const custDetailHref = `/super/customer/${custId}`;
        const base = [
            root,
            { label: 'Pelanggan' },
            { label: 'Data Pelanggan', href: '/super/customer' },
            { label: customerName || 'Detail Pelanggan', href: sub && sub !== 'detail' ? custDetailHref : undefined },
        ];
        if (!sub || sub === 'detail') return base;
        if (sub === 'edit') return [...base, { label: 'Edit Pelanggan' }];
        if (sub === 'profile' || sub === 'kontrak') return [...base, { label: 'Profil & Kontrak' }];
        if (sub === 'containers' || sub === 'container-page') return [...base, { label: 'Daftar Kontainer' }];
        if (/^containers?\/[^/]+\/edit$/.test(sub)) {
            return [...base, { label: 'Daftar Kontainer', href: `${custDetailHref}/containers` }, { label: 'Edit Kontainer' }];
        }
        if (sub === 'vessels' || sub === 'kapal') return [...base, { label: 'Daftar Kapal' }];
        if (/^vessels?\/[^/]+\/edit$/.test(sub)) {
            return [...base, { label: 'Daftar Kapal', href: `${custDetailHref}/vessels` }, { label: 'Edit Kapal' }];
        }
        if (/^vessels?\/[^/]+$/.test(sub)) {
            return [...base, { label: 'Daftar Kapal', href: `${custDetailHref}/vessels` }, { label: 'Detail Kapal' }];
        }
        if (sub === 'categories' || sub === 'kategori') return [...base, { label: 'Kategori & Grade' }];
        if (sub === 'gate-history' || sub === 'gate') return [...base, { label: 'Riwayat Gate' }];
        return [...base, { label: titleizeSegment(sub.split('/')[0]) }];
    }

    // Keuangan
    if (pathname === '/super/finance/dashboard') {
        return [root, { label: 'Keuangan' }, { label: 'Dashboard Keuangan' }];
    }
    if (pathname === '/super/finance/invoices') {
        return [root, { label: 'Keuangan' }, { label: 'Semua Tagihan' }];
    }
    if (pathname === '/super/finance/invoices/create') {
        return [root, { label: 'Keuangan' }, { label: 'Semua Tagihan', href: '/super/finance/invoices' }, { label: 'Buat Invoice Baru' }];
    }
    if (/^\/super\/finance\/invoices\/[^/]+\/edit$/.test(pathname)) {
        return [root, { label: 'Keuangan' }, { label: 'Semua Tagihan', href: '/super/finance/invoices' }, { label: 'Edit Invoice' }];
    }
    if (pathname.startsWith('/super/finance/storage')) {
        return [root, { label: 'Keuangan' }, { label: 'Tagihan Storage Kontainer' }];
    }
    if (pathname.startsWith('/super/finance/lolo')) {
        return [root, { label: 'Keuangan' }, { label: 'Tagihan LoLo Kontainer' }];
    }
    if (pathname.startsWith('/super/finance/warehouse')) {
        return [root, { label: 'Keuangan' }, { label: 'Tagihan Storage Gudang' }];
    }
    if (pathname.startsWith('/super/finance/profit-loss')) {
        return [root, { label: 'Keuangan' }, { label: 'Laporan Keuntungan (P&L)' }];
    }
    if (pathname.startsWith('/super/finance/expenses')) {
        return [root, { label: 'Keuangan' }, { label: 'Beban Operasional' }];
    }
    if (pathname.startsWith('/super/finance/settings')) {
        return [root, { label: 'Keuangan' }, { label: 'Pengaturan PPN & Pajak' }];
    }
    if (pathname.startsWith('/super/finance/tariffs')) {
        return [root, { label: 'Keuangan' }, { label: 'Master Tarif Layanan' }];
    }

    // Standalone
    if (pathname.startsWith('/super/calendar')) return [root, { label: 'Kalender' }];
    if (pathname.startsWith('/super/document')) return [root, { label: 'Dokumen' }];
    if (pathname.startsWith('/super/news')) return [root, { label: 'Berita & Informasi' }];
    if (pathname === '/super/reports/vessel/detail') {
        return [
            root,
            { label: 'Laporan' },
            { label: 'Laporan Per Kapal', href: '/super/reports/vessel' },
            { label: vesselName || 'Rincian Kapal' },
        ];
    }
    if (pathname.startsWith('/super/reports/vessel')) return [root, { label: 'Laporan' }, { label: 'Laporan Per Kapal' }];
    if (pathname === '/super/reports/mlo/detail') {
        return [
            root,
            { label: 'Laporan' },
            { label: 'Laporan Per MLO', href: '/super/reports/mlo' },
            { label: reportMloName || 'Rincian MLO' },
        ];
    }
    if (pathname.startsWith('/super/reports/mlo')) return [root, { label: 'Laporan' }, { label: 'Laporan Per MLO' }];
    if (pathname === '/super/reports/early-stack-full/detail') {
        return [
            root,
            { label: 'Laporan' },
            { label: 'Laporan Early Stack FULL', href: '/super/reports/early-stack-full' },
            { label: vesselName || 'Rincian Kapal' },
        ];
    }
    if (pathname.startsWith('/super/reports/early-stack-full')) return [root, { label: 'Laporan' }, { label: 'Laporan Early Stack FULL' }];
    if (pathname.startsWith('/super/reports')) return [root, { label: 'Laporan' }, { label: 'Ringkasan Laporan' }];
    if (pathname.startsWith('/super/settings')) return [root, { label: 'Pengaturan' }];
    if (pathname.startsWith('/super/notifications')) return [root, { label: 'Notifikasi' }];
    if (pathname === '/super/profile') return [root, { label: 'Profil Saya' }];
    if (pathname === '/super/profile/password') return [root, { label: 'Profil Saya', href: '/super/profile' }, { label: 'Ubah Password' }];

    // Pengguna
    if (pathname === '/super/user') {
        return [root, { label: 'Pengguna' }, { label: 'Daftar Pengguna' }];
    }
    if (pathname === '/super/user/create') {
        return [root, { label: 'Pengguna' }, { label: 'Daftar Pengguna', href: '/super/user' }, { label: 'Tambah Pengguna' }];
    }
    if (pathname === '/super/user/customer/create') {
        return [root, { label: 'Pengguna' }, { label: 'Daftar Pengguna', href: '/super/user' }, { label: 'Tambah Akun Pelanggan' }];
    }
    if (/^\/super\/user\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Pengguna' },
            { label: 'Daftar Pengguna', href: '/super/user' },
            { label: userName ? `Edit ${userName}` : 'Edit Pengguna' },
        ];
    }
    if (pathname.startsWith('/super/user/washing')) {
        return [root, { label: 'Pengguna' }, { label: 'Daftar Team Washing' }];
    }
    if (pathname === '/super/user/level') {
        return [root, { label: 'Pengguna' }, { label: 'Daftar Level' }];
    }
    if (pathname === '/super/user/level/create') {
        return [root, { label: 'Pengguna' }, { label: 'Daftar Level', href: '/super/user/level' }, { label: 'Tambah Level' }];
    }
    if (/^\/super\/user\/level\/[^/]+\/edit$/.test(pathname)) {
        return [
            root,
            { label: 'Pengguna' },
            { label: 'Daftar Level', href: '/super/user/level' },
            { label: levelName ? `Edit ${levelName}` : 'Edit Level' },
        ];
    }

    // Fallback for any other /super/* path
    const parts = pathname.replace(/^\/super\/?/, '').split('/').filter(Boolean);
    return [root, ...parts.map((p) => ({ label: titleizeSegment(p) }))];
}

export default function AppBreadcrumb({ role = 'super', pathname = '', items = null }) {
    const page = usePage();
    const effectivePath =
        pathname ||
        page?.props?.current_url ||
        (typeof window !== 'undefined' ? window.location.pathname : '');

    const crumbs = Array.isArray(items) && items.length > 0
        ? items
        : resolveBreadcrumbs(role, effectivePath, page?.props || {});

    if (!crumbs || crumbs.length === 0) {
        return null;
    }

    return (
        <nav aria-label="Breadcrumb" className="app-breadcrumb-nav mb-3">
            <ol className="app-breadcrumb-list">
                {crumbs.map((crumb, idx) => {
                    const isLast = idx === crumbs.length - 1;
                    const key = `${idx}-${crumb.label}`;

                    return (
                        <li key={key} className="app-breadcrumb-item">
                            {idx > 0 && (
                                <i
                                    className="fa-solid fa-chevron-right app-breadcrumb-sep"
                                    aria-hidden="true"
                                ></i>
                            )}
                            {!isLast && crumb.href ? (
                                <Link href={crumb.href} className="app-breadcrumb-link">
                                    {crumb.isHome && (
                                        <i className="fa-solid fa-house me-1" aria-hidden="true"></i>
                                    )}
                                    <span>{crumb.label}</span>
                                </Link>
                            ) : (
                                <span
                                    className={isLast ? 'app-breadcrumb-current' : 'app-breadcrumb-group'}
                                    aria-current={isLast ? 'page' : undefined}
                                >
                                    {crumb.isHome && (
                                        <i className="fa-solid fa-house me-1" aria-hidden="true"></i>
                                    )}
                                    <span>{crumb.label}</span>
                                </span>
                            )}
                        </li>
                    );
                })}
            </ol>
        </nav>
    );
}
