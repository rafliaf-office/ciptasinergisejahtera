import React, { useState, useEffect, useMemo } from 'react';

function buildPageNumbers(currentPage, totalPages) {
    if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }
    const pages = [1];
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(totalPages - 1, currentPage + 1);
    if (start > 2) pages.push('...');
    for (let p = start; p <= end; p++) pages.push(p);
    if (end < totalPages - 1) pages.push('...');
    pages.push(totalPages);
    return pages;
}

export default function DomTablePagination({ tableEl, searchInputId = 'report-table-search', defaultPageSize = 10 }) {
    const [searchQuery, setSearchQuery] = useState('');
    const [pageSize, setPageSize] = useState(defaultPageSize);
    const [currentPage, setCurrentPage] = useState(1);

    const allRows = useMemo(() => {
        if (!tableEl) return [];
        return Array.from(tableEl.querySelectorAll('tbody tr.search-row'));
    }, [tableEl]);

    useEffect(() => {
        const searchEl = searchInputId ? document.getElementById(searchInputId) : null;
        if (!searchEl) return;

        setSearchQuery((searchEl.value || '').trim().toLowerCase());
        const onInput = (e) => {
            setSearchQuery((e.target.value || '').trim().toLowerCase());
            setCurrentPage(1);
        };
        searchEl.addEventListener('input', onInput);
        return () => searchEl.removeEventListener('input', onInput);
    }, [searchInputId]);

    const filteredRows = useMemo(() => {
        if (!searchQuery) return allRows;
        return allRows.filter((row) => (row.textContent || '').toLowerCase().includes(searchQuery));
    }, [allRows, searchQuery]);

    const totalItems = filteredRows.length;
    const effectivePageSize = pageSize === 'all' ? Math.max(1, totalItems) : pageSize;
    const totalPages = Math.max(1, Math.ceil(totalItems / effectivePageSize));
    const safePage = Math.min(currentPage, totalPages);

    useEffect(() => {
        if (currentPage !== safePage) {
            setCurrentPage(safePage);
        }
    }, [currentPage, safePage]);

    useEffect(() => {
        const startIdx = (safePage - 1) * effectivePageSize;
        const endIdx = startIdx + effectivePageSize;
        const visibleSet = new Set(filteredRows.slice(startIdx, endIdx));

        allRows.forEach((row) => {
            row.style.display = visibleSet.has(row) ? '' : 'none';
        });
    }, [allRows, filteredRows, safePage, effectivePageSize]);

    if (allRows.length === 0) {
        return null;
    }

    const startDisplay = totalItems === 0 ? 0 : (safePage - 1) * effectivePageSize + 1;
    const endDisplay = Math.min(safePage * effectivePageSize, totalItems);
    const pageNumbers = buildPageNumbers(safePage, totalPages);

    return (
        <div className="px-3 py-3 border-top bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 fs-xs">
            <div className="d-flex align-items-center gap-3 flex-wrap text-body-secondary">
                <span>
                    Menampilkan <strong className="text-body">{startDisplay}–{endDisplay}</strong> dari{' '}
                    <strong className="text-body">{totalItems}</strong> data
                </span>
                <label className="d-inline-flex align-items-center gap-2 mb-0">
                    <span className="text-body-secondary">Baris:</span>
                    <select
                        value={pageSize}
                        onChange={(e) => {
                            const val = e.target.value === 'all' ? 'all' : parseInt(e.target.value, 10);
                            setPageSize(val);
                            setCurrentPage(1);
                        }}
                        className="form-select form-select-sm w-auto fs-xs cursor-pointer"
                    >
                        <option value={10}>10</option>
                        <option value={25}>25</option>
                        <option value={50}>50</option>
                        <option value={100}>100</option>
                        <option value="all">Semua</option>
                    </select>
                </label>
            </div>

            {totalPages > 1 && (
                <div className="d-flex align-items-center gap-1 flex-wrap">
                    <button
                        type="button"
                        disabled={safePage <= 1}
                        onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                        className="btn btn-sm btn-outline-secondary cursor-pointer"
                    >
                        <i className="fa-solid fa-chevron-left fs-2xs" aria-hidden="true"></i>
                    </button>

                    {pageNumbers.map((item, idx) =>
                        item === '...' ? (
                            <span key={`ellipsis-${idx}`} className="px-2 py-1 text-body-secondary">
                                ...
                            </span>
                        ) : (
                            <button
                                key={`page-${item}`}
                                type="button"
                                onClick={() => setCurrentPage(item)}
                                style={{ minWidth: '2rem' }}
                                className={`btn btn-sm fw-semibold cursor-pointer ${
                                    item === safePage
                                        ? 'btn-indigo shadow-sm'
                                        : 'btn-outline-secondary'
                                }`}
                            >
                                {item}
                            </button>
                        )
                    )}

                    <button
                        type="button"
                        disabled={safePage >= totalPages}
                        onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                        className="btn btn-sm btn-outline-secondary cursor-pointer"
                    >
                        <i className="fa-solid fa-chevron-right fs-2xs" aria-hidden="true"></i>
                    </button>
                </div>
            )}
        </div>
    );
}
