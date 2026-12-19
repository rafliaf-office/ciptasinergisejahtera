import React, { useMemo, useState } from 'react';
import { router } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const EMPTY_FORM = {
    kode: '',
    nama: '',
    keterangan: '',
    is_active: true,
};

export default function Komoditi({
    title = 'Master Data Komoditi | Super Admin - Cipta Sinergi Sejahtera',
    komoditis = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);

    const [formModalOpen, setFormModalOpen] = useState(false);
    const [editingItem, setEditingItem] = useState(null);
    const [formData, setFormData] = useState(EMPTY_FORM);
    const [saving, setSaving] = useState(false);
    const [errors, setErrors] = useState({});

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return komoditis;
        return komoditis.filter(
            (item) =>
                (item.customer_name || '').toLowerCase().includes(q) ||
                (item.nama || '').toLowerCase().includes(q) ||
                (item.kode || '').toLowerCase().includes(q) ||
                (item.keterangan || '').toLowerCase().includes(q)
        );
    }, [komoditis, searchQuery]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIdx = (safePage - 1) * pageSize;
    const currentSlice = filtered.slice(startIdx, startIdx + pageSize);

    const openCreateModal = () => {
        setEditingItem(null);
        setFormData(EMPTY_FORM);
        setErrors({});
        setFormModalOpen(true);
    };

    const openEditModal = (item) => {
        setEditingItem(item);
        setFormData({
            kode: item.kode || '',
            nama: item.nama || '',
            keterangan: item.keterangan || '',
            is_active: item.is_active !== false,
        });
        setErrors({});
        setFormModalOpen(true);
    };

    const closeFormModal = () => {
        if (saving) return;
        setFormModalOpen(false);
        setEditingItem(null);
        setErrors({});
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        setSaving(true);
        setErrors({});

        const options = {
            preserveScroll: true,
            onSuccess: () => {
                setSaving(false);
                setFormModalOpen(false);
                setEditingItem(null);
            },
            onError: (errs) => {
                setSaving(false);
                setErrors(errs || {});
            },
        };

        if (editingItem) {
            router.put(`/super/master-data/komoditi/${editingItem.id}`, formData, options);
        } else {
            router.post('/super/master-data/komoditi', formData, options);
        }
    };

    const handleConfirmDelete = () => {
        if (!deleteTarget || deleting) return;
        setDeleting(true);
        router.delete(`/super/master-data/komoditi/${deleteTarget.id}`, {
            preserveScroll: true,
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-boxes-packing fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Master Data
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Data Komoditi</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Kelola daftar master komoditi barang di database depo.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={openCreateModal}
                        className="btn btn-primary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Tambah Komoditi</span>
                    </button>
                </div>

                {/* Main Table Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        <div className="position-relative flex-grow-1" style={{ maxWidth: '380px' }}>
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setCurrentPage(1);
                                }}
                                placeholder="Cari kode, nama komoditi, atau keterangan..."
                                className="form-control fs-sm"
                            />
                        </div>
                        <div className="fs-xs text-body-secondary fw-medium">
                            Total: <strong className="text-body">{filtered.length}</strong> komoditi
                        </div>
                    </div>

                    <div className="overflow-x-auto min-h-[320px] position-relative">
                        <table className="w-100 text-start border-collapse">
                            <thead>
                                <tr className="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary">
                                    <th scope="col" className="py-3 ps-3 pe-2" style={{ width: '60px' }}>
                                        No
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Customer
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Kode
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Nama Komoditi
                                    </th>
                                    <th scope="col" className="px-3 py-3">
                                        Keterangan
                                    </th>
                                    <th scope="col" className="px-3 py-3 text-center">
                                        Status
                                    </th>
                                    <th scope="col" className="py-3 ps-3 pe-3 text-end" style={{ width: '130px' }}>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bs-divide-y bg-body fs-sm text-body-secondary">
                                {currentSlice.length > 0 ? (
                                    currentSlice.map((item, idx) => (
                                        <tr key={item.id}>
                                            <td className="py-3 ps-3 pe-2 font-monospace fs-xs">
                                                {startIdx + idx + 1}
                                            </td>
                                            <td className="px-3 py-3 fs-xs fw-semibold text-body">
                                                {item.customer_name || '-'}
                                            </td>
                                            <td className="px-3 py-3 font-monospace fs-xs fw-semibold text-body">
                                                {item.kode || '-'}
                                            </td>
                                            <td className="px-3 py-3 fw-bold text-body">
                                                {item.nama}
                                            </td>
                                            <td className="px-3 py-3 fs-xs">
                                                {item.keterangan || '-'}
                                            </td>
                                            <td className="px-3 py-3 text-center">
                                                {item.is_active !== false ? (
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                                                        Aktif
                                                    </span>
                                                ) : (
                                                    <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                                        Nonaktif
                                                    </span>
                                                )}
                                            </td>
                                            <td className="py-3 ps-3 pe-3 text-end">
                                                <div className="d-inline-flex align-items-center gap-1">
                                                    <button
                                                        type="button"
                                                        onClick={() => openEditModal(item)}
                                                        className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-warning rounded-2 px-2 py-1"
                                                        title="Edit Komoditi"
                                                    >
                                                        <i className="fa-solid fa-pen-to-square fs-xs" aria-hidden="true"></i>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => setDeleteTarget(item)}
                                                        className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-danger rounded-2 px-2 py-1"
                                                        title="Hapus Komoditi"
                                                    >
                                                        <i className="fa-solid fa-trash-can fs-xs" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan={7} className="p-0 text-body-secondary">
                                            <div className="table-empty-state">
                                                <div className="w-12 h-12 rounded-4 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm mb-3">
                                                    <i className="fa-solid fa-boxes-packing fs-5" aria-hidden="true"></i>
                                                </div>
                                                <h4 className="fw-bold text-body fs-6 mb-1">
                                                    Belum Ada Data Komoditi
                                                </h4>
                                                <p className="fs-xs text-body-secondary mb-0">
                                                    {searchQuery
                                                        ? 'Tidak ditemukan komoditi sesuai kata kunci pencarian.'
                                                        : 'Klik Tambah Komoditi untuk menambahkan data baru.'}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    <div className="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 fs-xs text-body-secondary">
                        <div>
                            Menampilkan{' '}
                            <strong className="text-body">
                                {filtered.length === 0 ? 0 : startIdx + 1}
                            </strong>{' '}
                            sampai{' '}
                            <strong className="text-body">
                                {Math.min(startIdx + pageSize, filtered.length)}
                            </strong>{' '}
                            dari <strong className="text-body">{filtered.length}</strong> data
                        </div>
                        <div className="d-flex align-items-center gap-2">
                            <button
                                type="button"
                                disabled={safePage <= 1}
                                onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                className="btn btn-sm bg-body border border-secondary-subtle rounded-2 px-2 py-1 fs-xs"
                            >
                                &lt;
                            </button>
                            <span className="px-2 fw-semibold text-body">
                                {safePage} / {totalPages}
                            </span>
                            <button
                                type="button"
                                disabled={safePage >= totalPages}
                                onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                className="btn btn-sm bg-body border border-secondary-subtle rounded-2 px-2 py-1 fs-xs"
                            >
                                &gt;
                            </button>
                            <select
                                value={pageSize >= 999999 ? 'all' : String(pageSize)}
                                onChange={(e) => {
                                    const v = e.target.value;
                                    setPageSize(v === 'all' ? 999999 : parseInt(v, 10) || 10);
                                    setCurrentPage(1);
                                }}
                                className="form-select form-select-sm fs-xs"
                                style={{ width: 'auto' }}
                            >
                                <option value="10">10 / halaman</option>
                                <option value="25">25 / halaman</option>
                                <option value="50">50 / halaman</option>
                                <option value="100">100 / halaman</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {/* Modal Create / Edit Komoditi */}
            {formModalOpen && (
                <div
                    className="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop"
                    onClick={(e) => {
                        if (e.target === e.currentTarget) closeFormModal();
                    }}
                >
                    <div className="bg-body rounded-4 max-w-md w-100 shadow-lg border border-secondary-subtle overflow-hidden">
                        <div className="px-4 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between">
                            <h3 className="fs-6 fw-bold text-body mb-0">
                                {editingItem ? 'Edit Komoditi' : 'Tambah Komoditi'}
                            </h3>
                            <button
                                type="button"
                                onClick={closeFormModal}
                                className="btn-close"
                                aria-label="Tutup"
                            ></button>
                        </div>

                        <form onSubmit={handleSubmit}>
                            <div className="p-4 bs-stack-3">
                                <div>
                                    <label className="form-label fs-xs fw-semibold">Kode Komoditi</label>
                                    <input
                                        type="text"
                                        value={formData.kode}
                                        onChange={(e) =>
                                            setFormData((p) => ({ ...p, kode: e.target.value.toUpperCase() }))
                                        }
                                        className={`form-control font-monospace ${errors.kode ? 'is-invalid' : ''}`}
                                        placeholder="Opsional (mis. KMD-01)"
                                    />
                                    {errors.kode && (
                                        <div className="invalid-feedback d-block fs-2xs">{errors.kode}</div>
                                    )}
                                </div>

                                <div>
                                    <label className="form-label fs-xs fw-semibold">
                                        Nama Komoditi <span className="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={formData.nama}
                                        onChange={(e) => setFormData((p) => ({ ...p, nama: e.target.value }))}
                                        className={`form-control ${errors.nama ? 'is-invalid' : ''}`}
                                        placeholder="Contoh: General Cargo"
                                    />
                                    {errors.nama && (
                                        <div className="invalid-feedback d-block fs-2xs">{errors.nama}</div>
                                    )}
                                </div>

                                <div>
                                    <label className="form-label fs-xs fw-semibold">Keterangan</label>
                                    <textarea
                                        rows={2}
                                        value={formData.keterangan}
                                        onChange={(e) =>
                                            setFormData((p) => ({ ...p, keterangan: e.target.value }))
                                        }
                                        className="form-control"
                                        placeholder="Catatan tambahan (opsional)"
                                    ></textarea>
                                </div>

                                <div className="form-check">
                                    <input
                                        id="komoditi-is-active"
                                        type="checkbox"
                                        checked={formData.is_active}
                                        onChange={(e) =>
                                            setFormData((p) => ({ ...p, is_active: e.target.checked }))
                                        }
                                        className="form-check-input"
                                    />
                                    <label htmlFor="komoditi-is-active" className="form-check-label fs-xs fw-medium">
                                        Status Aktif
                                    </label>
                                </div>
                            </div>

                            <div className="px-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex justify-content-end gap-2">
                                <button
                                    type="button"
                                    disabled={saving}
                                    onClick={closeFormModal}
                                    className="btn bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={saving}
                                    className="btn btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold"
                                >
                                    {saving ? 'Menyimpan...' : editingItem ? 'Simpan Perubahan' : 'Simpan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* Modal Delete Confirmation */}
            {deleteTarget && (
                <div
                    className="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop"
                    onClick={(e) => {
                        if (e.target === e.currentTarget && !deleting) setDeleteTarget(null);
                    }}
                >
                    <div className="bg-body rounded-4 max-w-md w-100 p-4 shadow-lg border border-secondary-subtle">
                        <div className="w-12 h-12 rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4 mb-3">
                            <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        </div>
                        <h3 className="fs-5 fw-bold text-body mb-1">Hapus Komoditi?</h3>
                        <p className="fs-xs text-body-secondary mb-3">
                            Data komoditi <strong className="text-body">{deleteTarget.nama}</strong> akan dihapus permanen.
                        </p>
                        <div className="d-flex justify-content-end gap-2">
                            <button
                                type="button"
                                disabled={deleting}
                                onClick={() => setDeleteTarget(null)}
                                className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                Batal
                            </button>
                            <button
                                type="button"
                                disabled={deleting}
                                onClick={handleConfirmDelete}
                                className="btn btn-danger rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                {deleting ? 'Menghapus...' : 'Ya, Hapus'}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
