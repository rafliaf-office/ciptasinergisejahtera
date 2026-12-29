import React, { useState, useMemo } from 'react';
import { router, useForm, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export default function UserEdit({
    title = 'Edit Pengguna | Super Admin - Cipta Sinergi Sejahtera',
    editUser = {},
    userLevels = [],
}) {
    const { errors: pageErrors } = usePage().props;
    const [showPassword, setShowPassword] = useState(false);

    const isCustomerUser = String(editUser.role || '').toLowerCase() === 'customer';

    const form = useForm({
        name: editUser.name || '',
        email: editUser.email || '',
        user_level_id: editUser.user_level_id || '',
        status: (editUser.status || 'active').toLowerCase(),
        password: '',
    });

    const selectedLevel = useMemo(() => {
        return userLevels.find((l) => String(l.user_level_id) === String(form.data.user_level_id));
    }, [userLevels, form.data.user_level_id]);

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post(`/super/user/${editUser.id}/update`, {
            preserveScroll: true,
        });
    };

    const handleBack = (e) => {
        e.preventDefault();
        if (typeof window !== 'undefined' && typeof window.goBackRealtime === 'function') {
            window.goBackRealtime('/super/user');
        } else if (typeof window !== 'undefined') {
            window.history.back();
        }
    };

    const avatarSrc =
        editUser.avatar ||
        `https://ui-avatars.com/api/?name=${encodeURIComponent(editUser.name || 'User')}&background=6366f1&color=fff&bold=true`;

    const badgeText = isCustomerUser
        ? 'CUSTOMER'
        : selectedLevel
          ? String(selectedLevel.user_level_name).toUpperCase()
          : 'BELUM ADA LEVEL';

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100">

                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <img
                            src={avatarSrc}
                            alt={editUser.name || 'User'}
                            className="w-12 h-12 rounded-pill object-cover border border-secondary-subtle flex-shrink-0"
                        />
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Manajemen Pengguna • Edit Data
                            </div>
                            <h1 className="fs-3 fw-bold text-body">
                                Edit Pengguna: {editUser.name || '-'}
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1">
                                Perbarui informasi akun, user level, status aktif, dan password pengguna.
                            </p>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2 flex-shrink-0">
                        <button
                            type="button"
                            onClick={handleBack}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-secondary-subtle bg-body fs-xs fw-semibold text-body-secondary cursor-pointer"
                        >
                            <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                {/* Form Card */}
                <form
                    onSubmit={handleSubmit}
                    className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm bs-stack-4"
                >
                    <div className="border-bottom border-secondary-subtle pb-3 d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <h2 className="fs-6 fw-bold text-body">Informasi Akun &amp; User Level</h2>
                            <p className="fs-xs text-body-secondary mt-1">
                                {isCustomerUser
                                    ? 'Akun Customer tidak memerlukan pengaturan User Level.'
                                    : 'Pastikan email valid dan pilih User Level sesuai tabel user_level.'}
                            </p>
                        </div>
                        <span className="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                            {badgeText}
                        </span>
                    </div>

                    <div className="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        <div>
                            <label htmlFor="edit-user-name" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Nama Lengkap <span className="text-danger">*</span>
                            </label>
                            <input
                                id="edit-user-name"
                                type="text"
                                required
                                value={form.data.name}
                                onChange={(e) => form.setData('name', e.target.value)}
                                placeholder="Contoh: Budi Santoso"
                                className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                            />
                            {(form.errors.name || pageErrors?.name) && (
                                <p className="fs-xs text-danger mt-1">{form.errors.name || pageErrors?.name}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="edit-user-email" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Alamat Email <span className="text-danger">*</span>
                            </label>
                            <input
                                id="edit-user-email"
                                type="email"
                                required
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                placeholder="nama@perusahaan.com"
                                className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                            />
                            {(form.errors.email || pageErrors?.email) && (
                                <p className="fs-xs text-danger mt-1">{form.errors.email || pageErrors?.email}</p>
                            )}
                        </div>

                        {!isCustomerUser && (
                            <div>
                                <label htmlFor="edit-user-level" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                    User Level
                                </label>
                                <select
                                    id="edit-user-level"
                                    value={form.data.user_level_id}
                                    onChange={(e) => form.setData('user_level_id', e.target.value)}
                                    className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body bg-body cursor-pointer"
                                >
                                    <option value="">-- Pilih User Level --</option>
                                    {userLevels.map((lvl) => (
                                        <option key={lvl.user_level_id} value={lvl.user_level_id}>
                                            {lvl.user_level_code} — {lvl.user_level_name}
                                        </option>
                                    ))}
                                </select>
                                {(form.errors.user_level_id || pageErrors?.user_level_id) && (
                                    <p className="fs-xs text-danger mt-1">
                                        {form.errors.user_level_id || pageErrors?.user_level_id}
                                    </p>
                                )}
                            </div>
                        )}

                        <div>
                            <label htmlFor="edit-user-status" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Status Akun <span className="text-danger">*</span>
                            </label>
                            <select
                                id="edit-user-status"
                                required
                                value={form.data.status}
                                onChange={(e) => form.setData('status', e.target.value)}
                                className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body bg-body cursor-pointer"
                            >
                                <option value="active">Active (Aktif)</option>
                                <option value="inactive">Inactive (Nonaktif)</option>
                                <option value="banned">Banned (Diblokir)</option>
                            </select>
                            {(form.errors.status || pageErrors?.status) && (
                                <p className="fs-xs text-danger mt-1">{form.errors.status || pageErrors?.status}</p>
                            )}
                        </div>

                        <div className="bs-md-col-span-2">
                            <label htmlFor="edit-user-password" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Password Baru <span className="text-body-secondary fw-normal">(Opsional — biarkan kosong jika tidak diubah)</span>
                            </label>
                            <div className="position-relative">
                                <input
                                    id="edit-user-password"
                                    type={showPassword ? 'text' : 'password'}
                                    minLength={6}
                                    value={form.data.password}
                                    onChange={(e) => form.setData('password', e.target.value)}
                                    placeholder="Minimal 6 karakter jika ingin mengganti password"
                                    className="w-100 px-3 py-2 pe-3 border border-secondary-subtle rounded-3 fs-sm text-body"
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowPassword((s) => !s)}
                                    className="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer"
                                    aria-label="Toggle visibility password"
                                >
                                    <i className={`fa-solid ${showPassword ? 'fa-eye-slash' : 'fa-eye'} fs-sm`} aria-hidden="true"></i>
                                </button>
                            </div>
                            {(form.errors.password || pageErrors?.password) && (
                                <p className="fs-xs text-danger mt-1">{form.errors.password || pageErrors?.password}</p>
                            )}
                        </div>
                    </div>

                    <div className="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/user')}
                            className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer"
                        >
                            <i className="fa-solid fa-floppy-disk fs-xs" aria-hidden="true"></i>
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
