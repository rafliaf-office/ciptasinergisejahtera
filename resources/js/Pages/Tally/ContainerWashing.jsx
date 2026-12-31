import React, { useMemo, useState } from 'react';
import { router } from '@inertiajs/react';
import TallyLayout from '../../Layouts/TallyLayout';
import WashingDateRangePicker from '../../Components/WashingDateRangePicker';

export default function ContainerWashing({
    title = 'Container Washing | Tally - Cipta Sinergi Sejahtera',
    washingRows = [],
    picOptions = [],
    defaultStartDate = '',
    defaultEndDate = '',
}) {
    const [searchQuery, setSearchQuery] = useState('');
    const [washingFilter, setWashingFilter] = useState('all');
    const [cleaningFilter, setCleaningFilter] = useState('all');
    const [picFilter, setPicFilter] = useState('all');
    const [startDate, setStartDate] = useState(defaultStartDate);
    const [endDate, setEndDate] = useState(defaultEndDate);
    const [pickerKey, setPickerKey] = useState(0);
    const [sortColumn, setSortColumn] = useState('washing_date_iso');
    const [sortDirection, setSortDirection] = useState('desc');
    const [pageSize, setPageSize] = useState('10');
    const [currentPage, setCurrentPage] = useState(1);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        const rows = (Array.isArray(washingRows) ? washingRows : []).filter((item) => {
            if (washingFilter !== 'all' && item.type_washing !== washingFilter) {
                return false;
            }
            if (cleaningFilter !== 'all' && item.type_cleaning !== cleaningFilter) {
                return false;
            }
            if (picFilter !== 'all' && String(item.pic_washing_id) !== String(picFilter)) {
                return false;
            }
            if (startDate !== '' || endDate !== '') {
                const iso = item.washing_date_iso || '';
                if (!iso) return false;
                const ymd = iso.slice(0, 10);
                if (startDate !== '' && ymd < startDate) return false;
                if (endDate !== '' && ymd > endDate) return false;
            }
            if (q) {
                const haystack = `${item.container_washing_id} ${item.container_number} ${item.size} ${item.customer} ${item.pic_name} ${item.pic_email} ${item.type_washing} ${item.type_cleaning}`.toLowerCase();
                if (!haystack.includes(q)) return false;
            }
            return true;
        });

        const dir = sortDirection === 'asc' ? 1 : -1;
        return [...rows].sort((a, b) => {
            if (sortColumn === 'container_washing_id') {
                return (Number(a[sortColumn]) - Number(b[sortColumn])) * dir;
            }
            return String(a[sortColumn] || '').localeCompare(String(b[sortColumn] || '')) * dir;
        });
    }, [washingRows, searchQuery, washingFilter, cleaningFilter, picFilter, startDate, endDate, sortColumn, sortDirection]);

    const stats = useMemo(() => {
        let onChassis = 0;
        let onYard = 0;
        let sapu = 0;
        let cuci = 0;
        filtered.forEach((item) => {
            if (item.type_washing === 'on chassis') onChassis++;
            else if (item.type_washing === 'on container yard') onYard++;
            if (item.type_cleaning === 'sapu') sapu++;
            else if (item.type_cleaning === 'cuci') cuci++;
        });
        return {
            total: filtered.length,
            on_chassis: onChassis,
            on_yard: onYard,
            sapu,
            cuci,
        };
    }, [filtered]);

    const totalPages = useMemo(() => {
        if (pageSize === 'all' || filtered.length === 0) return 1;
        return Math.ceil(filtered.length / Number(pageSize));
    }, [filtered.length, pageSize]);

    const safePage = Math.min(currentPage, totalPages);

    const pageItems = useMemo(() => {
        if (pageSize === 'all') return filtered;
        const size = Number(pageSize);
        const start = (safePage - 1) * size;
        return filtered.slice(start, start + size);
    }, [filtered, pageSize, safePage]);

    const infoStart = filtered.length === 0 ? 0 : pageSize === 'all' ? 1 : (safePage - 1) * Number(pageSize) + 1;
    const infoEnd = filtered.length === 0 ? 0 : pageSize === 'all' ? filtered.length : Math.min(safePage * Number(pageSize), filtered.length);

    const isCustomDateRange = startDate !== defaultStartDate || endDate !== defaultEndDate;
    const hasFilter =
        searchQuery.trim() !== '' ||
        washingFilter !== 'all' ||
        cleaningFilter !== 'all' ||
        picFilter !== 'all' ||
        isCustomDateRange;

    const handleSort = (col) => {
        if (sortColumn === col) {
            setSortDirection((d) => (d === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortColumn(col);
            setSortDirection('asc');
        }
        setCurrentPage(1);
    };

    const renderSortIcon = (col) => {
        if (sortColumn === col) {
            return (
                <i
                    className={`fa-solid ${sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down'} fs-2xs text-indigo`}
                    aria-hidden="true"
                ></i>
            );
        }
        return <i className="fa-solid fa-sort fs-2xs opacity-50" aria-hidden="true"></i>;
    };

    const resetFilters = () => {
        setSearchQuery('');
        setWashingFilter('all');
        setCleaningFilter('all');
        setPicFilter('all');
        setStartDate(defaultStartDate);
        setEndDate(defaultEndDate);
        setPickerKey((k) => k + 1);
        setCurrentPage(1);
    };

    const pageNumbers = useMemo(() => {
        if (totalPages <= 1) return [];
        const pages = [];
        const maxButtons = 5;
        let start = Math.max(1, safePage - Math.floor(maxButtons / 2));
        let end = Math.min(totalPages, start + maxButtons - 1);
        if (end - start + 1 < maxButtons) {
            start = Math.max(1, end - maxButtons + 1);
        }
        for (let i = start; i <= end; i++) {
            pages.push(i);
        }
        return pages;
    }, [totalPages, safePage]);

    return (
        <TallyLayout title={title}>
            <div className="bs-stack-4 pb-3">
                {/* Header Section */}
                <div className="w-100 d-flex flex-column gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
                    <div className="d-flex align-items-center gap-3 w-100">
                        <div className="w-12 h-12 rounded-4 bg-gradient-cyan text-white d-flex align-items-center justify-content-center shadow shadow-cyan-500/20 flex-shrink-0">
                            <i className="fa-solid fa-soap fs-4" aria-hidden="true"></i>
                        </div>
                        <div className="flex-grow-1 min-w-0">
                            <div className="fs-2xs fw-bold text-uppercase text-indigo mb-1">
                                Kontainer
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Container Washing &amp; Cleaning</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Riwayat pencucian (washing) serta pembersihan kontainer beserta PIC Team Washing.
                            </p>
                        </div>
                    </div>
                </div>

                {/* KPI Summary Cards */}
                <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">Total Washing</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-soap" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-body mb-0">{stats.total}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Record sesuai filter aktif</p>
                    </div>

                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">On Chassis</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-truck-moving" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-primary mb-0">{stats.on_chassis}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Pencucian di atas sasis truk</p>
                    </div>

                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">On Container Yard</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-warehouse" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-success mb-0">{stats.on_yard}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Pencucian di area yard</p>
                    </div>

                    <div className="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                        <div className="d-flex align-items-center justify-content-between mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">Sapu / Cuci</span>
                            <div className="w-9 h-9 rounded-3 surface-soft-cyan text-info d-flex align-items-center justify-content-center">
                                <i className="fa-solid fa-broom" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p className="fs-3 fw-bold text-info mb-0">{stats.sapu} / {stats.cuci}</p>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Perbandingan tipe cleaning</p>
                    </div>
                </div>

                {/* Filter & Data Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm">
                    <div className="p-3 p-sm-4 border-bottom border-secondary-subtle cw-filter-bar-wrap">
                        <div className="cw-filter-bar">
                            <div className="cw-filter-search position-relative">
                                <input
                                    type="text"
                                    value={searchQuery}
                                    autoComplete="off"
                                    onChange={(e) => {
                                        setSearchQuery(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    placeholder="Cari no. kontainer, customer, atau PIC..."
                                    className="w-100 ps-3 pe-4 py-2 fs-xs fw-medium bg-body border border-secondary-subtle rounded-3 text-body"
                                />
                                {searchQuery !== '' && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setSearchQuery('');
                                            setCurrentPage(1);
                                        }}
                                        className="btn btn-link btn-sm p-0 position-absolute top-50 end-0 translate-middle-y me-2 text-body-secondary cursor-pointer"
                                        title="Bersihkan pencarian"
                                    >
                                        <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                                    </button>
                                )}
                            </div>

                            <select
                                value={washingFilter}
                                onChange={(e) => {
                                    setWashingFilter(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="cw-filter-select px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer"
                            >
                                <option value="all">Semua Tipe Washing</option>
                                <option value="on chassis">On Chassis</option>
                                <option value="on container yard">On Container Yard</option>
                            </select>

                            <select
                                value={cleaningFilter}
                                onChange={(e) => {
                                    setCleaningFilter(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="cw-filter-select px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer"
                            >
                                <option value="all">Semua Tipe Cleaning</option>
                                <option value="sapu">Sapu</option>
                                <option value="cuci">Cuci</option>
                            </select>

                            <select
                                value={picFilter}
                                onChange={(e) => {
                                    setPicFilter(e.target.value);
                                    setCurrentPage(1);
                                }}
                                className="cw-filter-select px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer"
                            >
                                <option value="all">Semua PIC Washing</option>
                                {(Array.isArray(picOptions) ? picOptions : []).map((pic) => (
                                    <option key={pic.user_washing_id} value={pic.user_washing_id}>
                                        {pic.name}
                                    </option>
                                ))}
                            </select>

                            <div className="cw-filter-date">
                                <WashingDateRangePicker
                                    key={pickerKey}
                                    defaultStart={defaultStartDate}
                                    defaultEnd={defaultEndDate}
                                    dispatchEvents={false}
                                    fullWidth={true}
                                    onChange={(s, e) => {
                                        setStartDate(s);
                                        setEndDate(e);
                                        setCurrentPage(1);
                                    }}
                                />
                            </div>

                            {hasFilter && (
                                <button
                                    type="button"
                                    onClick={resetFilters}
                                    className="cw-filter-reset px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer d-inline-flex align-items-center gap-2"
                                >
                                    <i className="fa-solid fa-rotate-left fs-2xs" aria-hidden="true"></i>
                                    <span>Reset</span>
                                </button>
                            )}
                        </div>
                    </div>

                    <div className="table-responsive">
                        <table className="w-100 bs-divide-y fs-xs text-nowrap">
                            <thead className="bg-body-tertiary">
                                <tr>
                                    <th
                                        onClick={() => handleSort('container_washing_id')}
                                        className="py-3 ps-3 pe-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                        style={{ width: '5rem' }}
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            ID {renderSortIcon('container_washing_id')}
                                        </span>
                                    </th>
                                    <th
                                        onClick={() => handleSort('container_number')}
                                        className="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            No. Kontainer {renderSortIcon('container_number')}
                                        </span>
                                    </th>
                                    <th
                                        onClick={() => handleSort('pic_name')}
                                        className="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            PIC {renderSortIcon('pic_name')}
                                        </span>
                                    </th>
                                    <th className="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">
                                        Tipe Washing
                                    </th>
                                    <th className="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">
                                        Tipe Cleaning
                                    </th>
                                    <th
                                        onClick={() => handleSort('washing_date_iso')}
                                        className="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary cursor-pointer user-select-none"
                                    >
                                        <span className="d-inline-flex align-items-center gap-1">
                                            Tanggal {renderSortIcon('washing_date_iso')}
                                        </span>
                                    </th>
                                    <th className="py-3 ps-3 pe-3 text-end fw-bold text-uppercase text-body-secondary" style={{ width: '5.5rem' }}>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bs-divide-y bg-body">
                                {pageItems.length === 0 ? (
                                    <tr>
                                        <td colSpan={7} className="text-center" style={{ padding: 0 }}>
                                            <div
                                                className="mx-auto bs-stack-2 d-flex flex-column align-items-center justify-content-center"
                                                style={{ minHeight: '260px', maxWidth: '24rem', padding: '4rem 1.5rem' }}
                                            >
                                                <div className="w-12 h-12 mx-auto rounded-4 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center fs-4">
                                                    <i className="fa-solid fa-soap" aria-hidden="true"></i>
                                                </div>
                                                <p className="fs-sm fw-bold text-body mb-0">
                                                    {washingRows.length === 0 ? 'Belum ada data Container Washing' : 'Tidak ada data yang cocok dengan filter'}
                                                </p>
                                                <p className="fs-xs text-body-secondary mb-0">
                                                    {washingRows.length === 0
                                                        ? 'Data pencucian dan pembersihan kontainer akan tampil di sini.'
                                                        : 'Coba ubah kata kunci pencarian atau klik tombol Reset.'}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                ) : (
                                    pageItems.map((item) => {
                                        const twIsChassis = item.type_washing === 'on chassis';
                                        const tcIsCuci = item.type_cleaning === 'cuci';
                                        const twBadge = twIsChassis
                                            ? 'surface-soft-cyan text-primary border-info-subtle'
                                            : 'surface-soft-emerald text-success border-success-subtle';
                                        const tcBadge = tcIsCuci
                                            ? 'surface-soft-cyan text-info border-info-subtle'
                                            : 'surface-soft-amber text-warning border-warning-subtle';
                                        const twLabel = twIsChassis ? 'On Chassis' : 'On Container Yard';
                                        const tcLabel = tcIsCuci
                                            ? 'Cuci'
                                            : item.type_cleaning
                                                ? item.type_cleaning.charAt(0).toUpperCase() + item.type_cleaning.slice(1)
                                                : '-';

                                        return (
                                            <tr key={item.container_washing_id}>
                                                <td className="py-3 ps-3 pe-3 font-monospace fw-bold text-body-secondary">
                                                    #{item.container_washing_id}
                                                </td>
                                                <td className="px-3 py-3">
                                                    <div className="font-monospace fw-bold fs-sm text-indigo">
                                                        {item.container_number}
                                                    </div>
                                                    <div className="fs-2xs text-body-secondary">
                                                        {item.size} &bull; {item.customer}
                                                    </div>
                                                </td>
                                                <td className="px-3 py-3">
                                                    <div className="d-flex align-items-center gap-2">
                                                        <div className="w-8 h-8 rounded-3 bg-gradient-cyan text-white fw-bold fs-2xs d-flex align-items-center justify-content-center flex-shrink-0">
                                                            {item.pic_initials}
                                                        </div>
                                                        <div>
                                                            <p className="fw-bold text-body mb-0">{item.pic_name}</p>
                                                            <p className="fs-2xs text-body-secondary mb-0">{item.pic_email}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td className="px-3 py-3">
                                                    <span className={`d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold border ${twBadge}`}>
                                                        <i
                                                            className={`fa-solid ${twIsChassis ? 'fa-truck-moving' : 'fa-warehouse'} fs-2xs`}
                                                            aria-hidden="true"
                                                        ></i>
                                                        {twLabel}
                                                    </span>
                                                </td>
                                                <td className="px-3 py-3">
                                                    <span className={`d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold border ${tcBadge}`}>
                                                        <i
                                                            className={`fa-solid ${tcIsCuci ? 'fa-droplet' : 'fa-broom'} fs-2xs`}
                                                            aria-hidden="true"
                                                        ></i>
                                                        {tcLabel}
                                                    </span>
                                                </td>
                                                <td className="px-3 py-3 text-body-secondary fw-medium">
                                                    <div className={item.washing_date_display && item.washing_date_display !== '-' ? 'fw-semibold text-body' : 'text-body-secondary'}>
                                                        {item.washing_date_display || '-'}
                                                    </div>
                                                    <div className="fs-2xs text-body-secondary">
                                                        Input: {item.created_at_display || '-'}
                                                    </div>
                                                </td>
                                                <td className="py-3 ps-3 pe-3 text-end">
                                                    <button
                                                        type="button"
                                                        onClick={() => router.visit(`/tally/container/washing/${item.container_washing_id}`)}
                                                        className="w-8 h-8 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle fs-xs d-inline-flex align-items-center justify-content-center text-decoration-none cursor-pointer"
                                                        title="Detail Container Washing"
                                                        aria-label="Detail Container Washing"
                                                    >
                                                        <i className="fa-solid fa-eye" aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Bar */}
                    <div className="px-3 px-sm-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 fs-xs">
                        <div className="text-body-secondary fw-medium">
                            Menampilkan <span className="fw-bold text-body">{infoStart}</span> - <span className="fw-bold text-body">{infoEnd}</span> dari <span className="fw-bold text-body">{filtered.length}</span> data
                        </div>
                        <div className="d-flex align-items-center flex-wrap justify-content-between justify-content-sm-end gap-3">
                            <div className="d-flex align-items-center gap-2 text-body-secondary fw-semibold">
                                <span>Tampil:</span>
                                <select
                                    value={pageSize}
                                    onChange={(e) => {
                                        setPageSize(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    className="px-2 py-2 fs-xs fw-bold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer"
                                >
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="all">Semua</option>
                                </select>
                            </div>
                            {totalPages > 1 && (
                                <div className="d-flex align-items-center flex-wrap gap-1">
                                    <button
                                        type="button"
                                        disabled={safePage <= 1}
                                        onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                        className="btn btn-sm bg-body border border-secondary-subtle rounded-3 fs-xs fw-semibold text-body-secondary cursor-pointer"
                                    >
                                        <i className="fa-solid fa-chevron-left fs-2xs" aria-hidden="true"></i>
                                    </button>
                                    {pageNumbers.map((num) => (
                                        <button
                                            key={num}
                                            type="button"
                                            onClick={() => setCurrentPage(num)}
                                            className={`btn btn-sm rounded-3 fs-xs fw-bold cursor-pointer ${
                                                num === safePage
                                                    ? 'btn-indigo text-white'
                                                    : 'bg-body border border-secondary-subtle text-body-secondary'
                                            }`}
                                        >
                                            {num}
                                        </button>
                                    ))}
                                    <button
                                        type="button"
                                        disabled={safePage >= totalPages}
                                        onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                        className="btn btn-sm bg-body border border-secondary-subtle rounded-3 fs-xs fw-semibold text-body-secondary cursor-pointer"
                                    >
                                        <i className="fa-solid fa-chevron-right fs-2xs" aria-hidden="true"></i>
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </TallyLayout>
    );
}
