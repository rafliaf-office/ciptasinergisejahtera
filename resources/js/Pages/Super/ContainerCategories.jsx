import React, { useEffect, useMemo, useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const CATEGORY_COLORS = {
    blue: {
        label: 'Biru (Blue)',
        border: 'border-primary-subtle',
        iconBg: 'bg-primary-subtle text-primary',
        badge: 'bg-primary-subtle text-primary',
        accent: '#0d6efd',
    },
    emerald: {
        label: 'Hijau (Emerald)',
        border: 'border-success-subtle',
        iconBg: 'bg-success-subtle text-success',
        badge: 'bg-success-subtle text-success',
        accent: '#198754',
    },
    indigo: {
        label: 'Ungu / Indigo',
        border: 'border-primary-subtle',
        iconBg: 'surface-soft-indigo text-indigo',
        badge: 'surface-soft-indigo text-indigo',
        accent: '#4f46e5',
    },
    amber: {
        label: 'Kuning (Amber)',
        border: 'border-warning-subtle',
        iconBg: 'bg-warning-subtle text-warning-emphasis',
        badge: 'bg-warning-subtle text-warning-emphasis',
        accent: '#f59e0b',
    },
    rose: {
        label: 'Merah (Rose)',
        border: 'border-danger-subtle',
        iconBg: 'bg-danger-subtle text-danger',
        badge: 'bg-danger-subtle text-danger',
        accent: '#dc3545',
    },
};

const GRADE_THEMES = {
    emerald: {
        label: 'Hijau (Emerald / Grade A)',
        border: 'border-success-subtle',
        badge: 'bg-success-subtle text-success border border-success-subtle',
        icon: 'fa-star text-success',
        stars: 5,
    },
    blue: {
        label: 'Biru (Blue / Grade A Biasa)',
        border: 'border-primary-subtle',
        badge: 'bg-primary-subtle text-primary border border-primary-subtle',
        icon: 'fa-shield-halved text-primary',
        stars: 4,
    },
    amber: {
        label: 'Kuning (Amber / Grade B)',
        border: 'border-warning-subtle',
        badge: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        icon: 'fa-circle-check text-warning',
        stars: 3,
    },
    rose: {
        label: 'Merah (Rose / Grade C)',
        border: 'border-danger-subtle',
        badge: 'bg-danger-subtle text-danger border border-danger-subtle',
        icon: 'fa-triangle-exclamation text-danger',
        stars: 2,
    },
};

function getCategoryIcon(code) {
    const normalized = String(code || '').toUpperCase().replace(/\s+/g, '');
    switch (normalized) {
        case 'LOCAL':
            return 'fa-truck-moving';
        case 'FREEUSE':
            return 'fa-arrows-spin';
        case 'EXPORT':
            return 'fa-earth-americas';
        case 'ICON':
            return 'fa-ship';
        case 'PELANGGAN':
            return 'fa-user-check';
        case 'BGR':
            return 'fa-warehouse';
        default:
            return 'fa-box';
    }
}

function StatusBadge({ active }) {
    if (active) {
        return (
            <span className="badge rounded-pill bg-success-subtle text-success d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold">
                <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} />
                Aktif
            </span>
        );
    }
    return (
        <span className="badge rounded-pill bg-secondary-subtle text-secondary d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold">
            <i className="fa-solid fa-circle" style={{ fontSize: '6px' }} />
            Nonaktif
        </span>
    );
}

function BsModal({ open, onClose, title, icon, iconClass = 'bg-primary-subtle text-primary', size = '', children }) {
    useEffect(() => {
        if (!open) return;
        const handleKey = (e) => {
            if (e.key === 'Escape') onClose();
        };
        document.addEventListener('keydown', handleKey);
        document.body.classList.add('modal-open');
        return () => {
            document.removeEventListener('keydown', handleKey);
            document.body.classList.remove('modal-open');
        };
    }, [open, onClose]);

    if (!open) return null;

    return (
        <>
            <div
                className="modal fade show d-block"
                tabIndex="-1"
                role="dialog"
                aria-modal="true"
                onClick={(e) => {
                    if (e.target === e.currentTarget) onClose();
                }}
            >
                <div className={`modal-dialog modal-dialog-centered ${size}`}>
                    <div className="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                        <div className="modal-header bg-body-tertiary border-bottom px-4 py-3">
                            <div className="d-flex align-items-center gap-2">
                                <span
                                    className={`d-inline-flex align-items-center justify-content-center rounded-3 ${iconClass}`}
                                    style={{ width: 34, height: 34 }}
                                >
                                    <i className={`fa-solid ${icon}`} />
                                </span>
                                <h5 className="modal-title fw-bold fs-6 mb-0">{title}</h5>
                            </div>
                            <button type="button" className="btn-close" aria-label="Tutup" onClick={onClose} />
                        </div>
                        {children}
                    </div>
                </div>
            </div>
            <div className="modal-backdrop fade show" />
        </>
    );
}

export default function ContainerCategories({
    title = 'Master Kategori & Grade Kontainer',
    categories = [],
    grades = [],
    customers = [],
    stats = {
        total_categories: 0,
        active_categories: 0,
        total_grades: 0,
        active_grades: 0,
        total_customers: 0,
        configured_customers: 0,
    },
    urls = {
        dashboard: '/super/dashboard',
        containers: '/super/container',
        category_store: '/super/container/categories',
        grade_store: '/super/container/grades',
    },
}) {
    const [activeTab, setActiveTab] = useState('categories');

    // Search & filter states per tab
    const [catSearch, setCatSearch] = useState('');
    const [catStatus, setCatStatus] = useState('all');
    const [gradeSearch, setGradeSearch] = useState('');
    const [gradeStatus, setGradeStatus] = useState('all');
    const [custSearch, setCustSearch] = useState('');
    const [custFilter, setCustFilter] = useState('all');

    // Action loading state
    const [togglingKey, setTogglingKey] = useState(null);

    // Category Modal state
    const [catModalOpen, setCatModalOpen] = useState(false);
    const [editingCategory, setEditingCategory] = useState(null);
    const catForm = useForm({
        code: '',
        name: '',
        type: 'general',
        color: 'blue',
        sort_order: 1,
        description: '',
    });

    // Grade Modal state
    const [gradeModalOpen, setGradeModalOpen] = useState(false);
    const [editingGrade, setEditingGrade] = useState(null);
    const gradeForm = useForm({
        code: '',
        name: '',
        badge_color: 'emerald',
        sort_order: 1,
        criteria: '',
        description: '',
    });

    // Delete Modal state
    const [deleteTarget, setDeleteTarget] = useState(null); // { kind: 'category' | 'grade', id, name }
    const [deleting, setDeleting] = useState(false);

    // Filtered data
    const filteredCategories = useMemo(() => {
        const q = catSearch.trim().toLowerCase();
        return categories.filter((c) => {
            if (catStatus === 'active' && !c.is_active) return false;
            if (catStatus === 'inactive' && c.is_active) return false;
            if (!q) return true;
            return [c.code, c.name, c.type, c.description]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }, [categories, catSearch, catStatus]);

    const filteredGrades = useMemo(() => {
        const q = gradeSearch.trim().toLowerCase();
        return grades.filter((g) => {
            if (gradeStatus === 'active' && !g.is_active) return false;
            if (gradeStatus === 'inactive' && g.is_active) return false;
            if (!q) return true;
            return [g.code, g.name, g.criteria, g.description]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }, [grades, gradeSearch, gradeStatus]);

    const filteredCustomers = useMemo(() => {
        const q = custSearch.trim().toLowerCase();
        return customers.filter((c) => {
            const isConfigured = (c.custom_categories_count || 0) > 0 || (c.custom_grades_count || 0) > 0;
            if (custFilter === 'configured' && !isConfigured) return false;
            if (!q) return true;
            return [c.customer_code, c.name, c.city, c.contract_number]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }, [customers, custSearch, custFilter]);

    // Category Modal handlers
    const openCreateCategory = () => {
        setEditingCategory(null);
        catForm.clearErrors();
        catForm.setData({
            code: '',
            name: '',
            type: 'general',
            color: 'blue',
            sort_order: categories.length + 1,
            description: '',
        });
        setCatModalOpen(true);
    };

    const openEditCategory = (cat) => {
        setEditingCategory(cat);
        catForm.clearErrors();
        catForm.setData({
            code: cat.code || '',
            name: cat.name || '',
            type: cat.type || 'general',
            color: cat.color || 'blue',
            sort_order: cat.sort_order ?? 1,
            description: cat.description || '',
        });
        setCatModalOpen(true);
    };

    const submitCategory = (e) => {
        e.preventDefault();
        if (editingCategory) {
            catForm.put(`/super/container/categories/${editingCategory.category_id}`, {
                preserveScroll: true,
                onSuccess: () => setCatModalOpen(false),
            });
        } else {
            catForm.post(urls.category_store, {
                preserveScroll: true,
                onSuccess: () => setCatModalOpen(false),
            });
        }
    };

    // Grade Modal handlers
    const openCreateGrade = () => {
        setEditingGrade(null);
        gradeForm.clearErrors();
        gradeForm.setData({
            code: '',
            name: '',
            badge_color: 'emerald',
            sort_order: grades.length + 1,
            criteria: '',
            description: '',
        });
        setGradeModalOpen(true);
    };

    const openEditGrade = (grade) => {
        setEditingGrade(grade);
        gradeForm.clearErrors();
        gradeForm.setData({
            code: grade.code || '',
            name: grade.name || '',
            badge_color: grade.badge_color || 'emerald',
            sort_order: grade.sort_order ?? 1,
            criteria: grade.criteria || '',
            description: grade.description || '',
        });
        setGradeModalOpen(true);
    };

    const submitGrade = (e) => {
        e.preventDefault();
        if (editingGrade) {
            gradeForm.put(`/super/container/grades/${editingGrade.grade_id}`, {
                preserveScroll: true,
                onSuccess: () => setGradeModalOpen(false),
            });
        } else {
            gradeForm.post(urls.grade_store, {
                preserveScroll: true,
                onSuccess: () => setGradeModalOpen(false),
            });
        }
    };

    // Toggle Active Status
    const handleToggleCategory = (cat) => {
        const key = `cat-${cat.category_id}`;
        setTogglingKey(key);
        router.post(
            `/super/container/categories/${cat.category_id}/toggle`,
            {},
            {
                preserveScroll: true,
                onFinish: () => setTogglingKey(null),
            }
        );
    };

    const handleToggleGrade = (grade) => {
        const key = `grade-${grade.grade_id}`;
        setTogglingKey(key);
        router.post(
            `/super/container/grades/${grade.grade_id}/toggle`,
            {},
            {
                preserveScroll: true,
                onFinish: () => setTogglingKey(null),
            }
        );
    };

    // Confirm Delete
    const executeDelete = () => {
        if (!deleteTarget) return;
        setDeleting(true);
        const endpoint =
            deleteTarget.kind === 'category'
                ? `/super/container/categories/${deleteTarget.id}`
                : `/super/container/grades/${deleteTarget.id}`;

        router.delete(endpoint, {
            preserveScroll: true,
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="d-flex flex-column gap-4 pb-4">
                {/* Top Header & Breadcrumb */}
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div>
                        <nav aria-label="breadcrumb" className="mb-1">
                            <ol className="breadcrumb mb-0 small fw-semibold">
                                <li className="breadcrumb-item">
                                    <Link href={urls.dashboard} className="text-decoration-none">
                                        Dashboard
                                    </Link>
                                </li>
                                <li className="breadcrumb-item">
                                    <Link href={urls.containers} className="text-decoration-none">
                                        Kontainer
                                    </Link>
                                </li>
                                <li className="breadcrumb-item active text-primary" aria-current="page">
                                    Kategori &amp; Grade
                                </li>
                            </ol>
                        </nav>
                        <div className="d-flex align-items-center gap-3 mt-1">
                            <div
                                className="rounded-3 bg-primary text-white d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style={{ width: 42, height: 42 }}
                            >
                                <i className="fa-solid fa-tags fs-5" />
                            </div>
                            <div>
                                <h1 className="h4 fw-bold text-body mb-0">Master Kategori &amp; Grade Kontainer</h1>
                                <p className="text-body-secondary small mb-0">
                                    Pengelolaan master data kategori peruntukan (Local, Free Use, Export) dan standar grade kelayakan kontainer.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="button"
                            onClick={openCreateCategory}
                            className="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-plus" />
                            <span>Tambah Kategori</span>
                        </button>
                        <button
                            type="button"
                            onClick={openCreateGrade}
                            className="btn btn-success btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            <i className="fa-solid fa-award" />
                            <span>Tambah Grade</span>
                        </button>
                    </div>
                </div>

                {/* 4 KPI Stat Cards */}
                <div className="row g-3">
                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="card border-0 shadow-sm rounded-4 h-100">
                            <div className="card-body p-3 d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                            Kategori Kontainer
                                        </span>
                                        <div className="fs-3 fw-bold text-body mt-1">{stats.total_categories}</div>
                                    </div>
                                    <div
                                        className="rounded-3 bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center fs-5"
                                        style={{ width: 46, height: 46 }}
                                    >
                                        <i className="fa-solid fa-layer-group" />
                                    </div>
                                </div>
                                <div className="mt-3 pt-2 border-top d-flex align-items-center justify-content-between small">
                                    <span className="text-body-secondary">Kategori Aktif</span>
                                    <span className="fw-bold text-success">
                                        {stats.active_categories} dari {stats.total_categories}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="card border-0 shadow-sm rounded-4 h-100">
                            <div className="card-body p-3 d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                            Grade Kelayakan
                                        </span>
                                        <div className="fs-3 fw-bold text-body mt-1">{stats.total_grades}</div>
                                    </div>
                                    <div
                                        className="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center fs-5"
                                        style={{ width: 46, height: 46 }}
                                    >
                                        <i className="fa-solid fa-award" />
                                    </div>
                                </div>
                                <div className="mt-3 pt-2 border-top d-flex align-items-center justify-content-between small">
                                    <span className="text-body-secondary">Grade Aktif</span>
                                    <span className="fw-bold text-success">
                                        {stats.active_grades ?? stats.total_grades} dari {stats.total_grades}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="card border-0 shadow-sm rounded-4 h-100">
                            <div className="card-body p-3 d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                            Pelanggan Terhubung
                                        </span>
                                        <div className="fs-3 fw-bold text-body mt-1">{stats.total_customers ?? customers.length}</div>
                                    </div>
                                    <div
                                        className="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center fs-5"
                                        style={{ width: 46, height: 46 }}
                                    >
                                        <i className="fa-solid fa-building-user" />
                                    </div>
                                </div>
                                <div className="mt-3 pt-2 border-top d-flex align-items-center justify-content-between small">
                                    <span className="text-body-secondary">Konfigurasi Khusus</span>
                                    <span className="fw-bold text-primary">{stats.configured_customers} Pelanggan</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-12 col-sm-6 col-xl-3">
                        <div className="card border-0 shadow-sm rounded-4 h-100">
                            <div className="card-body p-3 d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span className="text-body-secondary text-uppercase fw-semibold" style={{ fontSize: '0.72rem' }}>
                                            Kesiapan Depo
                                        </span>
                                        <div className="fs-3 fw-bold text-success mt-1">100%</div>
                                    </div>
                                    <div
                                        className="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center fs-5"
                                        style={{ width: 46, height: 46 }}
                                    >
                                        <i className="fa-solid fa-circle-check" />
                                    </div>
                                </div>
                                <div className="mt-3 pt-2 border-top d-flex align-items-center justify-content-between small">
                                    <span className="text-body-secondary">Integrasi Gate &amp; Yard</span>
                                    <span className="fw-bold text-body">Tersinkronisasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Main Tabbed Card */}
                <div className="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div className="card-header bg-body-tertiary border-bottom px-4 pt-3 pb-0">
                        <ul className="nav nav-tabs border-bottom-0 mb-0 gap-1" role="tablist">
                            <li className="nav-item" role="presentation">
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected={activeTab === 'categories'}
                                    onClick={() => setActiveTab('categories')}
                                    className={`nav-link fw-semibold small d-inline-flex align-items-center gap-2 px-3 py-2 rounded-top-3 ${
                                        activeTab === 'categories' ? 'active bg-body text-primary' : 'text-body-secondary'
                                    }`}
                                >
                                    <i className="fa-solid fa-layer-group" />
                                    <span>Kategori Kontainer</span>
                                    <span className={`badge rounded-pill ${activeTab === 'categories' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary'}`}>
                                        {categories.length}
                                    </span>
                                </button>
                            </li>
                            <li className="nav-item" role="presentation">
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected={activeTab === 'grades'}
                                    onClick={() => setActiveTab('grades')}
                                    className={`nav-link fw-semibold small d-inline-flex align-items-center gap-2 px-3 py-2 rounded-top-3 ${
                                        activeTab === 'grades' ? 'active bg-body text-success' : 'text-body-secondary'
                                    }`}
                                >
                                    <i className="fa-solid fa-award" />
                                    <span>Grade Kelayakan</span>
                                    <span className={`badge rounded-pill ${activeTab === 'grades' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'}`}>
                                        {grades.length}
                                    </span>
                                </button>
                            </li>
                            <li className="nav-item" role="presentation">
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected={activeTab === 'customers'}
                                    onClick={() => setActiveTab('customers')}
                                    className={`nav-link fw-semibold small d-inline-flex align-items-center gap-2 px-3 py-2 rounded-top-3 ${
                                        activeTab === 'customers' ? 'active bg-body text-primary' : 'text-body-secondary'
                                    }`}
                                >
                                    <i className="fa-solid fa-sliders" />
                                    <span>Konfigurasi Pelanggan</span>
                                    <span className={`badge rounded-pill ${activeTab === 'customers' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary'}`}>
                                        {customers.length}
                                    </span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div className="card-body p-4">
                        {/* ===================================================== */}
                        {/* TAB 1: KATEGORI KONTAINER */}
                        {/* ===================================================== */}
                        {activeTab === 'categories' && (
                            <div className="d-flex flex-column gap-4">
                                {/* Toolbar */}
                                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                                    <div>
                                        <div className="d-flex align-items-center gap-2 flex-wrap">
                                            <h2 className="h6 fw-bold text-body mb-0">Daftar Kategori Kontainer Operasional</h2>
                                            <span className="badge rounded-pill bg-info-subtle text-info-emphasis fw-semibold">
                                                General Master
                                            </span>
                                        </div>
                                        <p className="text-body-secondary small mb-0 mt-1">
                                            Klasifikasi tipe peruntukan kontainer yang berlaku di sistem gate dan yard depo.
                                        </p>
                                    </div>

                                    <div className="d-flex flex-wrap align-items-center gap-2">
                                        <div className="input-group input-group-sm" style={{ width: 220 }}>
                                            <span className="input-group-text bg-body-tertiary border-end-0">
                                                <i className="fa-solid fa-magnifying-glass text-body-secondary" />
                                            </span>
                                            <input
                                                type="search"
                                                className="form-control border-start-0"
                                                placeholder="Cari kode / nama..."
                                                value={catSearch}
                                                onChange={(e) => setCatSearch(e.target.value)}
                                            />
                                        </div>
                                        <select
                                            className="form-select form-select-sm"
                                            style={{ width: 130 }}
                                            value={catStatus}
                                            onChange={(e) => setCatStatus(e.target.value)}
                                        >
                                            <option value="all">Semua Status</option>
                                            <option value="active">Aktif</option>
                                            <option value="inactive">Nonaktif</option>
                                        </select>
                                        <button
                                            type="button"
                                            onClick={openCreateCategory}
                                            className="btn btn-outline-primary btn-sm rounded-3 fw-semibold d-inline-flex align-items-center gap-1"
                                        >
                                            <i className="fa-solid fa-plus" />
                                            <span>Tambah Kategori</span>
                                        </button>
                                    </div>
                                </div>

                                {/* Visual Grid Cards */}
                                {filteredCategories.length === 0 ? (
                                    <div className="text-center py-5 border rounded-4 bg-body-tertiary">
                                        <i className="fa-solid fa-layer-group fs-2 text-body-secondary mb-2 d-block" />
                                        <p className="text-body-secondary small mb-0">Tidak ada kategori yang sesuai filter.</p>
                                    </div>
                                ) : (
                                    <div className="row g-3">
                                        {filteredCategories.map((cat) => {
                                            const theme = CATEGORY_COLORS[cat.color] || CATEGORY_COLORS.blue;
                                            const isToggling = togglingKey === `cat-${cat.category_id}`;
                                            return (
                                                <div key={cat.category_id} className="col-12 col-md-6 col-xl-4">
                                                    <div
                                                        className={`card h-100 rounded-4 shadow-sm border ${theme.border}`}
                                                        style={{ borderTopWidth: '3px', borderTopColor: theme.accent }}
                                                    >
                                                        <div className="card-body p-3 d-flex flex-column justify-content-between gap-3">
                                                            <div>
                                                                <div className="d-flex align-items-start justify-content-between gap-2 mb-3">
                                                                    <div
                                                                        className={`rounded-3 d-flex align-items-center justify-content-center fs-5 ${theme.iconBg}`}
                                                                        style={{ width: 42, height: 42 }}
                                                                    >
                                                                        <i className={`fa-solid ${getCategoryIcon(cat.code)}`} />
                                                                    </div>
                                                                    <div className="d-flex align-items-center gap-1 flex-wrap justify-content-end">
                                                                        <span className="badge rounded-pill bg-body-tertiary text-body-secondary border fw-semibold d-inline-flex align-items-center gap-1 px-2 py-1">
                                                                            <i className="fa-solid fa-boxes-stacked text-primary" />
                                                                            {Number(cat.containers_count || 0).toLocaleString('id-ID')} Unit
                                                                        </span>
                                                                        <StatusBadge active={cat.is_active} />
                                                                    </div>
                                                                </div>

                                                                <div className="d-flex align-items-center gap-2 mb-1">
                                                                    <span className={`badge font-monospace text-uppercase fw-bold ${theme.badge}`}>
                                                                        {cat.code}
                                                                    </span>
                                                                    <span className="text-body-secondary" style={{ fontSize: '0.75rem' }}>
                                                                        Urutan #{cat.sort_order}
                                                                    </span>
                                                                    <span className="badge bg-body-tertiary text-body-secondary border text-uppercase ms-auto" style={{ fontSize: '0.68rem' }}>
                                                                        {cat.type || 'general'}
                                                                    </span>
                                                                </div>

                                                                <h3 className="h6 fw-bold text-body mb-1 mt-2">{cat.name}</h3>
                                                                <p className="text-body-secondary small mb-0" style={{ minHeight: 38 }}>
                                                                    {cat.description || 'Tidak ada deskripsi tambahan.'}
                                                                </p>
                                                            </div>

                                                            <div className="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                <button
                                                                    type="button"
                                                                    disabled={isToggling}
                                                                    onClick={() => handleToggleCategory(cat)}
                                                                    className={`btn btn-sm rounded-3 fw-semibold d-inline-flex align-items-center gap-1 ${
                                                                        cat.is_active ? 'btn-light text-secondary border' : 'btn-outline-success'
                                                                    }`}
                                                                >
                                                                    {isToggling ? (
                                                                        <span className="spinner-border spinner-border-sm" />
                                                                    ) : (
                                                                        <i className={`fa-solid ${cat.is_active ? 'fa-pause' : 'fa-play'}`} />
                                                                    )}
                                                                    <span>{cat.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span>
                                                                </button>

                                                                <div className="d-flex align-items-center gap-1">
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => openEditCategory(cat)}
                                                                        className="btn btn-sm btn-outline-primary rounded-3 fw-semibold d-inline-flex align-items-center gap-1"
                                                                    >
                                                                        <i className="fa-solid fa-pen-to-square" />
                                                                        <span>Edit</span>
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        onClick={() =>
                                                                            setDeleteTarget({
                                                                                kind: 'category',
                                                                                id: cat.category_id,
                                                                                name: cat.name,
                                                                            })
                                                                        }
                                                                        className="btn btn-sm btn-outline-danger rounded-3"
                                                                        title="Hapus Kategori"
                                                                    >
                                                                        <i className="fa-solid fa-trash" />
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            );
                                        })}
                                    </div>
                                )}

                                {/* Table View */}
                                <div>
                                    <h3 className="h6 fw-bold text-body mb-3">Tabel Rincian Master Kategori</h3>
                                    <div className="table-responsive border rounded-3">
                                        <table className="table table-hover align-middle mb-0 small">
                                            <thead className="table-light text-uppercase text-body-secondary" style={{ fontSize: '0.73rem' }}>
                                                <tr>
                                                    <th className="text-center" style={{ width: 48 }}>#</th>
                                                    <th>Kode Kategori</th>
                                                    <th>Nama Kategori</th>
                                                    <th>Tipe</th>
                                                    <th className="text-center">Total Kontainer</th>
                                                    <th>Deskripsi</th>
                                                    <th className="text-center">Urutan</th>
                                                    <th className="text-center">Status</th>
                                                    <th className="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {filteredCategories.length === 0 ? (
                                                    <tr>
                                                        <td colSpan={9} className="text-center text-body-secondary py-4">
                                                            Belum ada data kategori kontainer.
                                                        </td>
                                                    </tr>
                                                ) : (
                                                    filteredCategories.map((cat, idx) => (
                                                        <tr key={cat.category_id}>
                                                            <td className="text-center text-body-secondary fw-medium">{idx + 1}</td>
                                                            <td className="font-monospace fw-bold text-primary">{cat.code}</td>
                                                            <td className="fw-semibold text-body">{cat.name}</td>
                                                            <td>
                                                                <span className="badge bg-body-tertiary text-body-secondary border text-uppercase">
                                                                    {cat.type || 'general'}
                                                                </span>
                                                            </td>
                                                            <td className="text-center">
                                                                <span
                                                                    className={`badge rounded-pill fw-semibold px-2 py-1 ${
                                                                        cat.containers_count > 0
                                                                            ? 'bg-primary-subtle text-primary'
                                                                            : 'bg-secondary-subtle text-secondary'
                                                                    }`}
                                                                >
                                                                    {Number(cat.containers_count || 0).toLocaleString('id-ID')} Unit
                                                                </span>
                                                            </td>
                                                            <td className="text-body-secondary" style={{ maxWidth: 320 }}>
                                                                {cat.description || '-'}
                                                            </td>
                                                            <td className="text-center fw-semibold text-body-secondary">{cat.sort_order}</td>
                                                            <td className="text-center">
                                                                <StatusBadge active={cat.is_active} />
                                                            </td>
                                                            <td className="text-end">
                                                                <div className="btn-group btn-group-sm">
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => openEditCategory(cat)}
                                                                        className="btn btn-outline-primary"
                                                                        title="Edit Kategori"
                                                                    >
                                                                        <i className="fa-solid fa-pen-to-square" />
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        onClick={() =>
                                                                            setDeleteTarget({
                                                                                kind: 'category',
                                                                                id: cat.category_id,
                                                                                name: cat.name,
                                                                            })
                                                                        }
                                                                        className="btn btn-outline-danger"
                                                                        title="Hapus Kategori"
                                                                    >
                                                                        <i className="fa-solid fa-trash" />
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    ))
                                                )}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* ===================================================== */}
                        {/* TAB 2: GRADE KELAYAKAN */}
                        {/* ===================================================== */}
                        {activeTab === 'grades' && (
                            <div className="d-flex flex-column gap-4">
                                {/* Toolbar */}
                                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                                    <div>
                                        <div className="d-flex align-items-center gap-2 flex-wrap">
                                            <h2 className="h6 fw-bold text-body mb-0">Standar Grade Kelayakan Fisik &amp; Muatan</h2>
                                            <span className="badge rounded-pill bg-success-subtle text-success fw-semibold">
                                                Quality Matrix
                                            </span>
                                        </div>
                                        <p className="text-body-secondary small mb-0 mt-1">
                                            Klasifikasi grade kualitas kontainer berdasarkan standar inspeksi fisik depo.
                                        </p>
                                    </div>

                                    <div className="d-flex flex-wrap align-items-center gap-2">
                                        <div className="input-group input-group-sm" style={{ width: 220 }}>
                                            <span className="input-group-text bg-body-tertiary border-end-0">
                                                <i className="fa-solid fa-magnifying-glass text-body-secondary" />
                                            </span>
                                            <input
                                                type="search"
                                                className="form-control border-start-0"
                                                placeholder="Cari kode / grade..."
                                                value={gradeSearch}
                                                onChange={(e) => setGradeSearch(e.target.value)}
                                            />
                                        </div>
                                        <select
                                            className="form-select form-select-sm"
                                            style={{ width: 130 }}
                                            value={gradeStatus}
                                            onChange={(e) => setGradeStatus(e.target.value)}
                                        >
                                            <option value="all">Semua Status</option>
                                            <option value="active">Aktif</option>
                                            <option value="inactive">Nonaktif</option>
                                        </select>
                                        <button
                                            type="button"
                                            onClick={openCreateGrade}
                                            className="btn btn-success btn-sm rounded-3 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm"
                                        >
                                            <i className="fa-solid fa-plus" />
                                            <span>Tambah Grade Baru</span>
                                        </button>
                                    </div>
                                </div>

                                {/* Grade Visual Cards */}
                                {filteredGrades.length === 0 ? (
                                    <div className="text-center py-5 border rounded-4 bg-body-tertiary">
                                        <i className="fa-solid fa-award fs-2 text-body-secondary mb-2 d-block" />
                                        <p className="text-body-secondary small mb-0">Tidak ada grade yang sesuai filter.</p>
                                    </div>
                                ) : (
                                    <div className="row g-3">
                                        {filteredGrades.map((grade) => {
                                            const theme = GRADE_THEMES[grade.badge_color] || GRADE_THEMES.blue;
                                            const isToggling = togglingKey === `grade-${grade.grade_id}`;
                                            return (
                                                <div key={grade.grade_id} className="col-12 col-md-6 col-xl-3">
                                                    <div className={`card h-100 rounded-4 shadow-sm border ${theme.border}`}>
                                                        <div className="card-body p-3 d-flex flex-column justify-content-between gap-3">
                                                            <div className="d-flex flex-column gap-2">
                                                                <div className="d-flex align-items-center justify-content-between gap-2">
                                                                    <span className={`badge rounded-3 px-2 py-2 d-inline-flex align-items-center gap-1 fw-bold ${theme.badge}`}>
                                                                        <i className={`fa-solid ${theme.icon}`} />
                                                                        {grade.name}
                                                                    </span>
                                                                    <span className="text-warning" style={{ fontSize: '0.72rem' }} title="Rating Kualitas">
                                                                        {Array.from({ length: theme.stars }).map((_, i) => (
                                                                            <i key={i} className="fa-solid fa-star" />
                                                                        ))}
                                                                    </span>
                                                                </div>

                                                                <div className="d-flex align-items-center justify-content-between gap-2 mt-1">
                                                                    <span className="font-monospace fw-bold text-body-secondary" style={{ fontSize: '0.72rem' }}>
                                                                        {grade.code}
                                                                    </span>
                                                                    <div className="d-flex align-items-center gap-1">
                                                                        <span className="badge rounded-pill bg-body-tertiary text-body-secondary border">
                                                                            {Number(grade.containers_count || 0).toLocaleString('id-ID')} Unit
                                                                        </span>
                                                                        <StatusBadge active={grade.is_active} />
                                                                    </div>
                                                                </div>

                                                                <div>
                                                                    <div className="fw-semibold text-body small mb-1">Kriteria Fisik:</div>
                                                                    <div className="p-2 rounded-3 bg-body-tertiary border text-body-secondary small" style={{ minHeight: 54 }}>
                                                                        {grade.criteria || 'Standar operasional reguler.'}
                                                                    </div>
                                                                </div>

                                                                <div>
                                                                    <div className="fw-semibold text-body-secondary small mb-1">Rekomendasi Muatan:</div>
                                                                    <p className="text-body-secondary small mb-0">{grade.description || '-'}</p>
                                                                </div>
                                                            </div>

                                                            <div className="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                <button
                                                                    type="button"
                                                                    disabled={isToggling}
                                                                    onClick={() => handleToggleGrade(grade)}
                                                                    className={`btn btn-sm rounded-3 fw-semibold d-inline-flex align-items-center gap-1 ${
                                                                        grade.is_active ? 'btn-light text-secondary border' : 'btn-outline-success'
                                                                    }`}
                                                                >
                                                                    {isToggling ? (
                                                                        <span className="spinner-border spinner-border-sm" />
                                                                    ) : (
                                                                        <i className={`fa-solid ${grade.is_active ? 'fa-pause' : 'fa-play'}`} />
                                                                    )}
                                                                    <span>{grade.is_active ? 'Nonaktifkan' : 'Aktifkan'}</span>
                                                                </button>

                                                                <div className="d-flex align-items-center gap-1">
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => openEditGrade(grade)}
                                                                        className="btn btn-sm btn-outline-primary rounded-3"
                                                                        title="Edit Grade"
                                                                    >
                                                                        <i className="fa-solid fa-pen-to-square" />
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        onClick={() =>
                                                                            setDeleteTarget({
                                                                                kind: 'grade',
                                                                                id: grade.grade_id,
                                                                                name: grade.name,
                                                                            })
                                                                        }
                                                                        className="btn btn-sm btn-outline-danger rounded-3"
                                                                        title="Hapus Grade"
                                                                    >
                                                                        <i className="fa-solid fa-trash" />
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            );
                                        })}
                                    </div>
                                )}

                                {/* Grade Table View */}
                                <div>
                                    <h3 className="h6 fw-bold text-body mb-3">Tabel Rincian Master Grade</h3>
                                    <div className="table-responsive border rounded-3">
                                        <table className="table table-hover align-middle mb-0 small">
                                            <thead className="table-light text-uppercase text-body-secondary" style={{ fontSize: '0.73rem' }}>
                                                <tr>
                                                    <th className="text-center" style={{ width: 48 }}>#</th>
                                                    <th>Kode Grade</th>
                                                    <th>Nama Grade</th>
                                                    <th className="text-center">Total Kontainer</th>
                                                    <th>Kriteria Fisik</th>
                                                    <th>Deskripsi &amp; Peruntukan</th>
                                                    <th className="text-center">Urutan</th>
                                                    <th className="text-center">Status</th>
                                                    <th className="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {filteredGrades.length === 0 ? (
                                                    <tr>
                                                        <td colSpan={9} className="text-center text-body-secondary py-4">
                                                            Belum ada data grade kontainer.
                                                        </td>
                                                    </tr>
                                                ) : (
                                                    filteredGrades.map((grade, idx) => (
                                                        <tr key={grade.grade_id}>
                                                            <td className="text-center text-body-secondary fw-medium">{idx + 1}</td>
                                                            <td className="font-monospace fw-bold text-success">{grade.code}</td>
                                                            <td className="fw-semibold text-body">{grade.name}</td>
                                                            <td className="text-center">
                                                                <span
                                                                    className={`badge rounded-pill fw-semibold px-2 py-1 ${
                                                                        grade.containers_count > 0
                                                                            ? 'bg-success-subtle text-success'
                                                                            : 'bg-secondary-subtle text-secondary'
                                                                    }`}
                                                                >
                                                                    {Number(grade.containers_count || 0).toLocaleString('id-ID')} Unit
                                                                </span>
                                                            </td>
                                                            <td className="text-body-secondary" style={{ maxWidth: 240 }}>
                                                                {grade.criteria || '-'}
                                                            </td>
                                                            <td className="text-body-secondary" style={{ maxWidth: 260 }}>
                                                                {grade.description || '-'}
                                                            </td>
                                                            <td className="text-center fw-semibold text-body-secondary">{grade.sort_order}</td>
                                                            <td className="text-center">
                                                                <StatusBadge active={grade.is_active} />
                                                            </td>
                                                            <td className="text-end">
                                                                <div className="btn-group btn-group-sm">
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => openEditGrade(grade)}
                                                                        className="btn btn-outline-primary"
                                                                        title="Edit Grade"
                                                                    >
                                                                        <i className="fa-solid fa-pen-to-square" />
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        onClick={() =>
                                                                            setDeleteTarget({
                                                                                kind: 'grade',
                                                                                id: grade.grade_id,
                                                                                name: grade.name,
                                                                            })
                                                                        }
                                                                        className="btn btn-outline-danger"
                                                                        title="Hapus Grade"
                                                                    >
                                                                        <i className="fa-solid fa-trash" />
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    ))
                                                )}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* ===================================================== */}
                        {/* TAB 3: KONFIGURASI PELANGGAN */}
                        {/* ===================================================== */}
                        {activeTab === 'customers' && (
                            <div className="d-flex flex-column gap-4">
                                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                                    <div>
                                        <div className="d-flex align-items-center gap-2 flex-wrap">
                                            <h2 className="h6 fw-bold text-body mb-0">Konfigurasi Kategori &amp; Grade Pelanggan</h2>
                                            <span className="badge rounded-pill bg-primary-subtle text-primary fw-semibold">
                                                Customer Matrix
                                            </span>
                                        </div>
                                        <p className="text-body-secondary small mb-0 mt-1">
                                            Penetapan tarif Lift-On/Lift-Off, masa free time, dan penamaan kategori khusus untuk masing-masing customer.
                                        </p>
                                    </div>

                                    <div className="d-flex flex-wrap align-items-center gap-2">
                                        <div className="input-group input-group-sm" style={{ width: 240 }}>
                                            <span className="input-group-text bg-body-tertiary border-end-0">
                                                <i className="fa-solid fa-magnifying-glass text-body-secondary" />
                                            </span>
                                            <input
                                                type="search"
                                                className="form-control border-start-0"
                                                placeholder="Cari nama / kode customer..."
                                                value={custSearch}
                                                onChange={(e) => setCustSearch(e.target.value)}
                                            />
                                        </div>
                                        <select
                                            className="form-select form-select-sm"
                                            style={{ width: 170 }}
                                            value={custFilter}
                                            onChange={(e) => setCustFilter(e.target.value)}
                                        >
                                            <option value="all">Semua Pelanggan</option>
                                            <option value="configured">Sudah Dikonfigurasi</option>
                                        </select>
                                    </div>
                                </div>

                                {filteredCustomers.length === 0 ? (
                                    <div className="text-center py-5 border rounded-4 bg-body-tertiary">
                                        <i className="fa-solid fa-building-user fs-2 text-body-secondary mb-2 d-block" />
                                        <p className="text-body-secondary small mb-0">Tidak ada pelanggan yang sesuai pencarian.</p>
                                    </div>
                                ) : (
                                    <div className="row g-3">
                                        {filteredCustomers.map((c) => (
                                            <div key={c.id} className="col-12 col-md-6 col-xl-4">
                                                <div className="card h-100 rounded-4 border bg-body-tertiary shadow-sm">
                                                    <div className="card-body p-3 d-flex flex-column justify-content-between gap-3">
                                                        <div>
                                                            <div className="d-flex align-items-center justify-content-between gap-2">
                                                                <span className="badge font-monospace bg-body text-primary border fw-bold">
                                                                    {c.customer_code}
                                                                </span>
                                                                <span className="small text-body-secondary fw-medium">
                                                                    {c.custom_categories_count} Kategori Kustom
                                                                </span>
                                                            </div>
                                                            <h3 className="h6 fw-bold text-body mt-2 mb-1">{c.name}</h3>
                                                            <p className="text-body-secondary small mb-0">
                                                                {c.city} • {c.contract_number}
                                                            </p>
                                                        </div>

                                                        <div className="pt-2 border-top d-flex align-items-center justify-content-between">
                                                            <span className="small text-body-secondary">
                                                                {c.custom_grades_count} Grade Diatur
                                                            </span>
                                                            <Link
                                                                href={c.manage_url}
                                                                className="btn btn-primary btn-sm rounded-3 fw-semibold d-inline-flex align-items-center gap-2"
                                                            >
                                                                <span>Kelola Konfigurasi</span>
                                                                <i className="fa-solid fa-arrow-right" />
                                                            </Link>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                </div>
            </div>

            {/* ============================================================= */}
            {/* MODAL TAMBAH / EDIT KATEGORI */}
            {/* ============================================================= */}
            <BsModal
                open={catModalOpen}
                onClose={() => setCatModalOpen(false)}
                title={editingCategory ? 'Edit Kategori Kontainer' : 'Tambah Kategori Kontainer'}
                icon={editingCategory ? 'fa-pen-to-square' : 'fa-plus'}
                iconClass="bg-primary-subtle text-primary"
            >
                <form onSubmit={submitCategory}>
                    <div className="modal-body p-4 d-flex flex-column gap-3">
                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Kode Kategori <span className="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                placeholder="Contoh: LOCAL, FREEUSE, EXPORT, TRANSIT"
                                className={`form-control font-monospace text-uppercase ${catForm.errors.code ? 'is-invalid' : ''}`}
                                value={catForm.data.code}
                                onChange={(e) => catForm.setData('code', e.target.value.toUpperCase())}
                            />
                            {catForm.errors.code && <div className="invalid-feedback">{catForm.errors.code}</div>}
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Nama Kategori <span className="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                placeholder="Contoh: Local, Free Use, Export"
                                className={`form-control ${catForm.errors.name ? 'is-invalid' : ''}`}
                                value={catForm.data.name}
                                onChange={(e) => catForm.setData('name', e.target.value)}
                            />
                            {catForm.errors.name && <div className="invalid-feedback">{catForm.errors.name}</div>}
                        </div>

                        <div className="row g-3">
                            <div className="col-sm-4">
                                <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                    Tipe
                                </label>
                                <select
                                    className="form-select"
                                    value={catForm.data.type}
                                    onChange={(e) => catForm.setData('type', e.target.value)}
                                >
                                    <option value="general">General</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                            <div className="col-sm-5">
                                <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                    Warna Badge
                                </label>
                                <select
                                    className="form-select"
                                    value={catForm.data.color}
                                    onChange={(e) => catForm.setData('color', e.target.value)}
                                >
                                    {Object.entries(CATEGORY_COLORS).map(([key, item]) => (
                                        <option key={key} value={key}>
                                            {item.label}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-sm-3">
                                <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                    Urutan
                                </label>
                                <input
                                    type="number"
                                    min="1"
                                    className="form-control"
                                    value={catForm.data.sort_order}
                                    onChange={(e) => catForm.setData('sort_order', Number(e.target.value) || 1)}
                                />
                            </div>
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Deskripsi Kategori
                            </label>
                            <textarea
                                rows={3}
                                placeholder="Jelaskan peruntukan kategori ini dalam kegiatan operasional depo..."
                                className="form-control"
                                value={catForm.data.description}
                                onChange={(e) => catForm.setData('description', e.target.value)}
                            />
                        </div>
                    </div>

                    <div className="modal-footer bg-body-tertiary px-4 py-3">
                        <button
                            type="button"
                            className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                            onClick={() => setCatModalOpen(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={catForm.processing}
                            className="btn btn-primary btn-sm rounded-3 px-3 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {catForm.processing && <span className="spinner-border spinner-border-sm" />}
                            <span>{editingCategory ? 'Perbarui Kategori' : 'Simpan Kategori'}</span>
                        </button>
                    </div>
                </form>
            </BsModal>

            {/* ============================================================= */}
            {/* MODAL TAMBAH / EDIT GRADE */}
            {/* ============================================================= */}
            <BsModal
                open={gradeModalOpen}
                onClose={() => setGradeModalOpen(false)}
                title={editingGrade ? 'Edit Grade Kelayakan' : 'Tambah Grade Kelayakan Kontainer'}
                icon={editingGrade ? 'fa-pen-to-square' : 'fa-award'}
                iconClass="bg-success-subtle text-success"
            >
                <form onSubmit={submitGrade}>
                    <div className="modal-body p-4 d-flex flex-column gap-3">
                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Kode Grade <span className="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                placeholder="Contoh: GRADE_A_PREMIUM, GRADE_A, GRADE_B, GRADE_C"
                                className={`form-control font-monospace text-uppercase ${gradeForm.errors.code ? 'is-invalid' : ''}`}
                                value={gradeForm.data.code}
                                onChange={(e) => gradeForm.setData('code', e.target.value.toUpperCase())}
                            />
                            {gradeForm.errors.code && <div className="invalid-feedback">{gradeForm.errors.code}</div>}
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Nama Grade <span className="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                placeholder="Contoh: Grade A Premium, Grade A Biasa, Grade B, Grade C"
                                className={`form-control ${gradeForm.errors.name ? 'is-invalid' : ''}`}
                                value={gradeForm.data.name}
                                onChange={(e) => gradeForm.setData('name', e.target.value)}
                            />
                            {gradeForm.errors.name && <div className="invalid-feedback">{gradeForm.errors.name}</div>}
                        </div>

                        <div className="row g-3">
                            <div className="col-sm-8">
                                <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                    Warna Badge
                                </label>
                                <select
                                    className="form-select"
                                    value={gradeForm.data.badge_color}
                                    onChange={(e) => gradeForm.setData('badge_color', e.target.value)}
                                >
                                    {Object.entries(GRADE_THEMES).map(([key, item]) => (
                                        <option key={key} value={key}>
                                            {item.label}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-sm-4">
                                <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                    Urutan
                                </label>
                                <input
                                    type="number"
                                    min="1"
                                    className="form-control"
                                    value={gradeForm.data.sort_order}
                                    onChange={(e) => gradeForm.setData('sort_order', Number(e.target.value) || 1)}
                                />
                            </div>
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Kriteria Fisik
                            </label>
                            <textarea
                                rows={2}
                                placeholder="Kondisi dinding, lantai, kebocoran, pintu, karet segel..."
                                className="form-control"
                                value={gradeForm.data.criteria}
                                onChange={(e) => gradeForm.setData('criteria', e.target.value)}
                            />
                        </div>

                        <div>
                            <label className="form-label small fw-bold text-body-secondary text-uppercase mb-1">
                                Deskripsi &amp; Rekomendasi Muatan
                            </label>
                            <textarea
                                rows={2}
                                placeholder="Contoh: Cocok untuk kargo makanan, farmasi, atau muatan umum..."
                                className="form-control"
                                value={gradeForm.data.description}
                                onChange={(e) => gradeForm.setData('description', e.target.value)}
                            />
                        </div>
                    </div>

                    <div className="modal-footer bg-body-tertiary px-4 py-3">
                        <button
                            type="button"
                            className="btn btn-light border btn-sm rounded-3 px-3 fw-semibold"
                            onClick={() => setGradeModalOpen(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={gradeForm.processing}
                            className="btn btn-success btn-sm rounded-3 px-3 fw-semibold d-inline-flex align-items-center gap-2"
                        >
                            {gradeForm.processing && <span className="spinner-border spinner-border-sm" />}
                            <span>{editingGrade ? 'Perbarui Grade' : 'Simpan Grade'}</span>
                        </button>
                    </div>
                </form>
            </BsModal>

            {/* ============================================================= */}
            {/* MODAL KONFIRMASI HAPUS */}
            {/* ============================================================= */}
            <BsModal
                open={Boolean(deleteTarget)}
                onClose={() => !deleting && setDeleteTarget(null)}
                title={deleteTarget?.kind === 'category' ? 'Hapus Kategori?' : 'Hapus Grade?'}
                icon="fa-trash-can"
                iconClass="bg-danger-subtle text-danger"
                size="modal-sm"
            >
                <div className="modal-body p-4 text-center">
                    <div
                        className="rounded-4 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center fs-3 mb-3"
                        style={{ width: 56, height: 56 }}
                    >
                        <i className="fa-solid fa-trash-can" />
                    </div>
                    <p className="small text-body-secondary mb-0">
                        Apakah Anda yakin ingin menghapus {deleteTarget?.kind === 'category' ? 'kategori' : 'grade'}{' '}
                        <strong className="text-body">{deleteTarget?.name}</strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div className="modal-footer bg-body-tertiary px-4 py-3 d-flex gap-2">
                    <button
                        type="button"
                        disabled={deleting}
                        className="btn btn-light border btn-sm rounded-3 flex-fill fw-semibold"
                        onClick={() => setDeleteTarget(null)}
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        disabled={deleting}
                        className="btn btn-danger btn-sm rounded-3 flex-fill fw-semibold d-inline-flex align-items-center justify-content-center gap-2"
                        onClick={executeDelete}
                    >
                        {deleting && <span className="spinner-border spinner-border-sm" />}
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </BsModal>
        </SuperLayout>
    );
}
