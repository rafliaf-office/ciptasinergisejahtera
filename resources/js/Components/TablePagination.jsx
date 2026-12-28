import React from 'react';

export function buildPageNumbers(current, total) {
    const safeTotal = Math.max(1, Number(total || 1));
    const safeCurrent = Math.min(Math.max(1, Number(current || 1)), safeTotal);

    if (safeTotal <= 5) {
        return Array.from({ length: safeTotal }, (_, i) => i + 1);
    }

    const pages = [1];
    let start = Math.max(2, safeCurrent - 1);
    let end = Math.min(safeTotal - 1, safeCurrent + 1);

    if (safeCurrent <= 3) {
        start = 2;
        end = 4;
    } else if (safeCurrent >= safeTotal - 2) {
        start = safeTotal - 3;
        end = safeTotal - 1;
    }

    if (start > 2) pages.push('ellipsis-start');
    for (let i = start; i <= end; i++) pages.push(i);
    if (end < safeTotal - 1) pages.push('ellipsis-end');
    pages.push(safeTotal);

    return pages;
}

export function TableLoadingRow({ colSpan = 1, label = 'Memuat data...' }) {
    return (
        <tr>
            <td colSpan={colSpan} className="text-center py-5 text-body-secondary">
                <span className="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                {label}
            </td>
        </tr>
    );
}

export default function TablePagination({
    currentPage = 1,
    totalPages = 1,
    onPageChange,
    disabled = false,
}) {
    const safeTotal = Math.max(1, Number(totalPages || 1));
    const safeCurrent = Math.min(Math.max(1, Number(currentPage || 1)), safeTotal);
    const pageItems = buildPageNumbers(safeCurrent, safeTotal);

    const handleGo = (page) => {
        if (disabled || typeof onPageChange !== 'function') return;
        if (page < 1 || page > safeTotal || page === safeCurrent) return;
        onPageChange(page);
    };

    return (
        <div className="d-flex align-items-center gap-1">
            <button
                type="button"
                disabled={disabled || safeCurrent <= 1}
                onClick={() => handleGo(safeCurrent - 1)}
                aria-label="Halaman sebelumnya"
                className="btn btn-sm bg-body border border-secondary-subtle rounded-2 px-2"
            >
                <i className="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>

            <div className="d-none d-sm-flex align-items-center gap-1">
                {pageItems.map((item) =>
                    typeof item === 'number' ? (
                        <button
                            key={item}
                            type="button"
                            disabled={disabled}
                            onClick={() => handleGo(item)}
                            className={`btn btn-sm rounded-2 px-2 fw-semibold ${
                                item === safeCurrent
                                    ? 'btn-primary shadow-sm'
                                    : 'bg-body border border-secondary-subtle text-body'
                            }`}
                            style={{ minWidth: '30px' }}
                            aria-current={item === safeCurrent ? 'page' : undefined}
                        >
                            {item}
                        </button>
                    ) : (
                        <span key={item} className="px-1 text-body-secondary">
                            …
                        </span>
                    )
                )}
            </div>

            <span className="d-sm-none px-2 fw-semibold text-body">
                Hal {safeCurrent} / {safeTotal}
            </span>

            <button
                type="button"
                disabled={disabled || safeCurrent >= safeTotal}
                onClick={() => handleGo(safeCurrent + 1)}
                aria-label="Halaman berikutnya"
                className="btn btn-sm bg-body border border-secondary-subtle rounded-2 px-2"
            >
                <i className="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    );
}
