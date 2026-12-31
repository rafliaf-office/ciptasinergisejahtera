import React from 'react';

export default function ContainerFilterToolbar({
    search = '',
    onSearchChange,
    filters = {},
    onFilterChange,
    filterOptions = {},
    perPage = 10,
    onPerPageChange,
    hasFilter = false,
    onReset,
    loading = false,
}) {
    const customers = Array.isArray(filterOptions?.customers) ? filterOptions.customers : [];
    const ownerships = Array.isArray(filterOptions?.ownerships) ? filterOptions.ownerships : [];
    const grades = Array.isArray(filterOptions?.grades) ? filterOptions.grades : [];
    const categories = Array.isArray(filterOptions?.categories) ? filterOptions.categories : [];
    const mlos = Array.isArray(filterOptions?.mlos)
        ? filterOptions.mlos
        : Array.isArray(filterOptions?.mlo)
            ? filterOptions.mlo
            : [];

    return (
        <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
            <div className="row g-2 align-items-center flex-xl-nowrap">
                <div className="col-12 col-sm-6 col-md-4 col-lg-3 col-xl" style={{ minWidth: 0 }}>
                    <div className="position-relative">
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => onSearchChange?.(e.target.value)}
                            autoComplete="off"
                            placeholder="Cari kontainer..."
                            aria-label="Cari kontainer"
                            className="form-control form-control-sm rounded-3 fs-xs pe-4 bg-body"
                        />
                        {search && (
                            <button
                                type="button"
                                onClick={() => onSearchChange?.('')}
                                className="position-absolute top-50 end-0 translate-middle-y me-2 bg-transparent border-0 p-0 text-body-secondary cursor-pointer"
                                aria-label="Hapus pencarian"
                            >
                                <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                            </button>
                        )}
                    </div>
                </div>

                <div className="col-6 col-sm-6 col-md-4 col-lg-3 col-xl" style={{ minWidth: 0 }}>
                    <select
                        value={filters.customer_id || ''}
                        onChange={(e) => onFilterChange?.('customer_id', e.target.value)}
                        aria-label="Filter Customer"
                        className="form-select form-select-sm rounded-3 fs-xs bg-body w-100"
                    >
                        <option value="">Semua Customer</option>
                        {customers.map((opt) => (
                            <option key={opt.id} value={String(opt.id)}>
                                {opt.label}
                            </option>
                        ))}
                    </select>
                </div>

                <div className="col-6 col-sm-6 col-md-4 col-lg-3 col-xl" style={{ minWidth: 0 }}>
                    <select
                        value={filters.ownership_id || ''}
                        onChange={(e) => onFilterChange?.('ownership_id', e.target.value)}
                        aria-label="Filter Ownership"
                        className="form-select form-select-sm rounded-3 fs-xs bg-body w-100"
                    >
                        <option value="">Semua Ownership</option>
                        {ownerships.map((opt) => (
                            <option key={opt.id} value={String(opt.id)}>
                                {opt.label}
                            </option>
                        ))}
                    </select>
                </div>

                <div className="col-6 col-sm-6 col-md-4 col-lg-3 col-xl" style={{ minWidth: 0 }}>
                    <select
                        value={filters.grade_id || ''}
                        onChange={(e) => onFilterChange?.('grade_id', e.target.value)}
                        aria-label="Filter Grade"
                        className="form-select form-select-sm rounded-3 fs-xs bg-body w-100"
                    >
                        <option value="">Semua Grade</option>
                        {grades.map((opt) => (
                            <option key={opt.id} value={String(opt.id)}>
                                {opt.label}
                            </option>
                        ))}
                    </select>
                </div>

                <div className="col-6 col-sm-6 col-md-4 col-lg-3 col-xl" style={{ minWidth: 0 }}>
                    <select
                        value={filters.category_id || ''}
                        onChange={(e) => onFilterChange?.('category_id', e.target.value)}
                        aria-label="Filter Kepemilikan"
                        className="form-select form-select-sm rounded-3 fs-xs bg-body w-100"
                    >
                        <option value="">Semua Kepemilikan</option>
                        {categories.map((opt) => (
                            <option key={opt.id} value={String(opt.id)}>
                                {opt.label}
                            </option>
                        ))}
                    </select>
                </div>

                <div className="col-6 col-sm-6 col-md-4 col-lg-3 col-xl" style={{ minWidth: 0 }}>
                    <select
                        value={filters.mlo_id || ''}
                        onChange={(e) => onFilterChange?.('mlo_id', e.target.value)}
                        aria-label="Filter MLO"
                        className="form-select form-select-sm rounded-3 fs-xs bg-body w-100"
                    >
                        <option value="">Semua MLO</option>
                        {mlos.map((opt) => (
                            <option key={opt.id} value={String(opt.id)}>
                                {opt.label}
                            </option>
                        ))}
                    </select>
                </div>

                <div className="col-6 col-sm-6 col-md-4 col-lg-3 col-xl-auto" style={{ minWidth: '90px' }}>
                    <select
                        value={perPage}
                        onChange={(e) => onPerPageChange?.(e.target.value)}
                        aria-label="Jumlah baris per halaman"
                        className="form-select form-select-sm rounded-3 fs-xs bg-body w-100"
                    >
                        <option value={10}>10 / hal</option>
                        <option value={25}>25 / hal</option>
                        <option value={50}>50 / hal</option>
                        <option value={100}>100 / hal</option>
                    </select>
                </div>

                {(hasFilter || loading) && (
                    <div className="col-auto d-inline-flex align-items-center gap-1">
                        {hasFilter && (
                            <button
                                type="button"
                                onClick={() => onReset?.()}
                                className="btn btn-sm bg-body border border-secondary-subtle text-body-secondary rounded-3 px-2 fs-xs fw-semibold"
                                title="Reset filter"
                                aria-label="Reset filter"
                            >
                                <i className="fa-solid fa-rotate-left" aria-hidden="true"></i>
                            </button>
                        )}
                        {loading && (
                            <span
                                className="fs-xs text-body-secondary d-inline-flex align-items-center"
                                aria-label="Memuat..."
                            >
                                <i className="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>
                            </span>
                        )}
                    </div>
                )}
            </div>
        </div>
    );
}
