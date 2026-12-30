import React, { useEffect, useMemo, useRef, useState } from 'react';
import WashingDateRangePicker from './WashingDateRangePicker';

export default function WashingExportMenu({
    excelBaseUrl = '',
    pdfBaseUrl = '',
    defaultStart = '',
    defaultEnd = '',
    activeFilters = null,
    alignEnd = false,
}) {
    const [isOpen, setIsOpen] = useState(false);
    const [exportStart, setExportStart] = useState(defaultStart);
    const [exportEnd, setExportEnd] = useState(defaultEnd);
    const [tableFilters, setTableFilters] = useState({
        search: '',
        type_washing: 'all',
        type_cleaning: 'all',
        pic_washing_id: 'all',
        sort: 'container_washing_id',
        dir: 'desc',
    });

    const wrapRef = useRef(null);

    useEffect(() => {
        if (activeFilters) {
            setTableFilters({
                search: activeFilters.search || '',
                type_washing: activeFilters.type_washing || 'all',
                type_cleaning: activeFilters.type_cleaning || 'all',
                pic_washing_id: activeFilters.pic_washing_id || 'all',
                sort: activeFilters.sort || 'washing_date_iso',
                dir: activeFilters.dir || 'desc',
            });
            return undefined;
        }
        // Read initial filter values from DOM in case cwEngine.init() ran before React mounted
        const readInitialFilters = () => ({
            search: (document.getElementById('cw-search-input')?.value || '').trim().toLowerCase(),
            type_washing: document.getElementById('cw-filter-washing')?.value || 'all',
            type_cleaning: document.getElementById('cw-filter-cleaning')?.value || 'all',
            pic_washing_id: document.getElementById('cw-filter-pic')?.value || 'all',
            sort: 'container_washing_id',
            dir: 'desc',
        });
        setTableFilters(readInitialFilters());

        const handleFilterSync = (e) => {
            if (!e?.detail) return;
            setTableFilters({
                search: e.detail.search || '',
                type_washing: e.detail.type_washing || 'all',
                type_cleaning: e.detail.type_cleaning || 'all',
                pic_washing_id: e.detail.pic_washing_id || 'all',
                sort: e.detail.sort || 'container_washing_id',
                dir: e.detail.dir || 'desc',
            });
        };

        window.addEventListener('cw:filters-sync', handleFilterSync);
        return () => window.removeEventListener('cw:filters-sync', handleFilterSync);
    }, [activeFilters]);

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (wrapRef.current && !wrapRef.current.contains(e.target)) {
                setIsOpen(false);
            }
        };
        const handleEsc = (e) => {
            if (e.key === 'Escape') {
                setIsOpen(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        document.addEventListener('keydown', handleEsc);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
            document.removeEventListener('keydown', handleEsc);
        };
    }, []);

    const buildUrl = useMemo(() => {
        return (baseUrl, withImages, withTariff = false) => {
            const params = new URLSearchParams();
            if (tableFilters.search) params.set('search', tableFilters.search);
            if (tableFilters.type_washing !== 'all') params.set('type_washing', tableFilters.type_washing);
            if (tableFilters.type_cleaning !== 'all') params.set('type_cleaning', tableFilters.type_cleaning);
            if (tableFilters.pic_washing_id !== 'all') params.set('pic_washing_id', tableFilters.pic_washing_id);
            if (exportStart) params.set('start_date', exportStart);
            if (exportEnd) params.set('end_date', exportEnd);
            if (tableFilters.sort !== 'container_washing_id' || tableFilters.dir !== 'desc') {
                params.set('sort', tableFilters.sort);
                params.set('dir', tableFilters.dir);
            }
            params.set('with_images', withImages ? '1' : '0');
            params.set('with_tariff', withTariff ? '1' : '0');
            return `${baseUrl}?${params.toString()}`;
        };
    }, [tableFilters, exportStart, exportEnd]);

    return (
        <div ref={wrapRef} className="position-relative d-inline-block" id="cw-export-dropdown-wrap">
            <button
                type="button"
                id="btn-export-washing-dropdown"
                aria-expanded={isOpen ? 'true' : 'false'}
                aria-haspopup="true"
                onClick={() => setIsOpen((v) => !v)}
                className="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 shadow-sm cursor-pointer"
            >
                <i className="fa-solid fa-file-export text-indigo"></i>
                <span>Export</span>
                <i className={`fa-solid fa-chevron-down fs-2xs text-body-secondary ${isOpen ? 'rotate-180' : ''}`}></i>
            </button>

            {isOpen && (
                <div
                    id="menu-export-washing-dropdown"
                    className={`position-absolute ${alignEnd ? 'end-0' : 'start-0'} mt-2 rounded-4 bg-body border border-secondary-subtle shadow-lg p-3 z-40`}
                    style={{ width: '420px', maxWidth: 'calc(100vw - 2rem)' }}
                >
                    <div className="mb-3 pb-3 border-bottom border-secondary-subtle">
                        <div className="fs-2xs fw-bold text-uppercase text-indigo mb-2">
                            <i className="fa-regular fa-calendar-days me-1"></i>
                            Filter Tanggal Export
                        </div>
                        <WashingDateRangePicker
                            defaultStart={defaultStart}
                            defaultEnd={defaultEnd}
                            dispatchEvents={false}
                            fullWidth={true}
                            onChange={(s, e) => {
                                setExportStart(s);
                                setExportEnd(e);
                            }}
                        />
                    </div>

                    <div className="px-2 py-1 fs-2xs fw-bold text-uppercase text-success">
                        Export Excel (.xlsx)
                    </div>
                    <button
                        type="button"
                        id="btn-export-washing-excel-no-img"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(excelBaseUrl, false, false));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-file-excel text-success w-4 text-center"></i>
                            <span>Tanpa Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-secondary-subtle text-secondary-emphasis fw-semibold">
                            Tanpa Tarif
                        </span>
                    </button>
                    <button
                        type="button"
                        id="btn-export-washing-excel-no-img-tariff"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(excelBaseUrl, false, true));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-file-invoice-dollar text-success w-4 text-center"></i>
                            <span>Tanpa Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-success-subtle text-success border border-success-subtle fw-semibold">
                            Dengan Tarif
                        </span>
                    </button>
                    <button
                        type="button"
                        id="btn-export-washing-excel-with-img"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(excelBaseUrl, true, false));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-images text-success w-4 text-center"></i>
                            <span>Pakai Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-secondary-subtle text-secondary-emphasis fw-semibold">
                            Tanpa Tarif
                        </span>
                    </button>
                    <button
                        type="button"
                        id="btn-export-washing-excel-with-img-tariff"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(excelBaseUrl, true, true));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-images text-success w-4 text-center"></i>
                            <span>Pakai Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-success-subtle text-success border border-success-subtle fw-semibold">
                            Dengan Tarif
                        </span>
                    </button>

                    <div className="my-2 border-top border-secondary-subtle"></div>

                    <div className="px-2 py-1 fs-2xs fw-bold text-uppercase text-danger">
                        Export PDF (.pdf)
                    </div>
                    <button
                        type="button"
                        id="btn-export-washing-pdf-no-img"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(pdfBaseUrl, false, false));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-file-pdf text-danger w-4 text-center"></i>
                            <span>Tanpa Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-secondary-subtle text-secondary-emphasis fw-semibold">
                            Tanpa Tarif
                        </span>
                    </button>
                    <button
                        type="button"
                        id="btn-export-washing-pdf-no-img-tariff"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(pdfBaseUrl, false, true));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-file-invoice-dollar text-danger w-4 text-center"></i>
                            <span>Tanpa Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle fw-semibold">
                            Dengan Tarif
                        </span>
                    </button>
                    <button
                        type="button"
                        id="btn-export-washing-pdf-with-img"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(pdfBaseUrl, true, false));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-photo-film text-danger w-4 text-center"></i>
                            <span>Pakai Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-secondary-subtle text-secondary-emphasis fw-semibold">
                            Tanpa Tarif
                        </span>
                    </button>
                    <button
                        type="button"
                        id="btn-export-washing-pdf-with-img-tariff"
                        onClick={() => {
                            setIsOpen(false);
                            window.location.assign(buildUrl(pdfBaseUrl, true, true));
                        }}
                        className="w-100 border-0 bg-transparent text-start d-flex align-items-center justify-content-between gap-2 px-2 py-2 fs-xs fw-medium text-body-secondary rounded-3 text-decoration-none"
                    >
                        <span className="d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-photo-film text-danger w-4 text-center"></i>
                            <span>Pakai Before, After &amp; Fisik Box</span>
                        </span>
                        <span className="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle fw-semibold">
                            Dengan Tarif
                        </span>
                    </button>
                </div>
            )}
        </div>
    );
}
