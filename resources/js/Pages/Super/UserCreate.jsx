import React, { useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export default function UserCreate({
    title = 'Tambah Pengguna Baru | Super Admin - Cipta Sinergi Sejahtera',
    userLevels = [],
}) {
    const [showPassword, setShowPassword] = useState(false);

    const defaultLevel = userLevels[0] || null;
    const defaultRole = defaultLevel
        ? defaultLevel.user_level_slug === 'superadmin'
            ? 'super-admin'
            : defaultLevel.user_level_slug
        : 'admin';

    const form = useForm({
        name: '',
        email: '',
        user_level_id: defaultLevel ? String(defaultLevel.user_level_id) : '',
        role: defaultRole,
        status: 'active',
        password: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post('/super/user/store', {
            preserveScroll: true,
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-user-plus fs-4"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Manajemen Pengguna • Tambah Data
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Tambah Pengguna Baru</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftarkan akun pengguna baru beserta role Spatie, user level, dan status aktif.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit('/super/user')}
                        className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 flex-shrink-0"
                    >
                        <i className="fa-solid fa-arrow-left fs-xs"></i>
                        <span>Kembali ke Daftar Pengguna</span>
                    </button>
                </div>

                {/* Form Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <form onSubmit={handleSubmit}>
                        <div className="p-3 p-md-4 bs-stack-3">
                            <div className="row g-3">
                                <div className="col-12 col-md-6">
                                    <label htmlFor="name" className="form-label fs-xs fw-semibold text-body">
                                        Nama Lengkap <span className="text-danger">*</span>
                                    </label>
                                    <input
                                        id="name"
                                        type="text"
                                        required
                                        value={form.data.name}
                                        onChange={(e) => form.setData('name', e.target.value)}
                                        className={`form-control ${form.errors.name ? 'is-invalid' : ''}`}
                                        placeholder="Masukkan nama lengkap"
                                    />
                                    {form.errors.name && (
                                        <div className="invalid-feedback d-block fs-2xs">{form.errors.name}</div>
                                    )}
                                </div>

                                <div className="col-12 col-md-6">
                                    <label htmlFor="email" className="form-label fs-xs fw-semibold text-body">
                                        Email <span className="text-danger">*</span>
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        required
                                        value={form.data.email}
                                        onChange={(e) => form.setData('email', e.target.value)}
                                        className={`form-control ${form.errors.email ? 'is-invalid' : ''}`}
                                        placeholder="nama@perusahaan.com"
                                    />
                                    {form.errors.email && (
                                        <div className="invalid-feedback d-block fs-2xs">{form.errors.email}</div>
                                    )}
                                </div>

                                <div className="col-12 col-md-6">
                                    <label htmlFor="user_level_id" className="form-label fs-xs fw-semibold text-body">
                                        User Level (Role Spatie Otomatis) <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        id="user_level_id"
                                        required
                                        value={form.data.user_level_id}
                                        onChange={(e) => {
                                            const val = e.target.value;
                                            const selected = userLevels.find((l) => String(l.user_level_id) === String(val));
                                            form.setData((prev) => ({
                                                ...prev,
                                                user_level_id: val,
                                                role: selected
                                                    ? (selected.user_level_slug === 'superadmin' ? 'super-admin' : selected.user_level_slug)
                                                    : prev.role,
                                            }));
                                        }}
                                        className={`form-select ${form.errors.user_level_id ? 'is-invalid' : ''}`}
                                    >
                                        <option value="">-- Pilih User Level --</option>
                                        {userLevels.map((lvl) => (
                                            <option key={lvl.user_level_id} value={lvl.user_level_id}>
                                                {lvl.user_level_name} ({lvl.user_level_slug})
                                            </option>
                                        ))}
                                    </select>
                                    {form.errors.user_level_id && (
                                        <div className="invalid-feedback d-block fs-2xs">{form.errors.user_level_id}</div>
                                    )}
                                </div>

                                <div className="col-12 col-md-6">
                                    <label htmlFor="status" className="form-label fs-xs fw-semibold text-body">
                                        Status Akun
                                    </label>
                                    <select
                                        id="status"
                                        value={form.data.status}
                                        onChange={(e) => form.setData('status', e.target.value)}
                                        className="form-select"
                                    >
                                        <option value="active">Active (Aktif)</option>
                                        <option value="inactive">Inactive (Nonaktif)</option>
                                        <option value="banned">Banned (Diblokir)</option>
                                    </select>
                                </div>

                                <div className="col-12 col-md-6">
                                    <label htmlFor="password" className="form-label fs-xs fw-semibold text-body">
                                        Kata Sandi{' '}
                                        <span className="text-body-secondary fw-normal">
                                            (opsional, default: password123)
                                        </span>
                                    </label>
                                    <div className="position-relative">
                                        <input
                                            id="password"
                                            type={showPassword ? 'text' : 'password'}
                                            value={form.data.password}
                                            onChange={(e) => form.setData('password', e.target.value)}
                                            className={`form-control pe-5 ${form.errors.password ? 'is-invalid' : ''}`}
                                            placeholder="Minimal 6 karakter"
                                        />
                                        <button
                                            type="button"
                                            onClick={() => setShowPassword((v) => !v)}
                                            className="btn btn-link position-absolute top-50 end-0 translate-middle-y text-body-secondary px-3"
                                        >
                                            <i className={`fa-regular ${showPassword ? 'fa-eye' : 'fa-eye-slash'} fs-xs`}></i>
                                        </button>
                                    </div>
                                    {form.errors.password && (
                                        <div className="invalid-feedback d-block fs-2xs">{form.errors.password}</div>
                                    )}
                                </div>
                            </div>
                        </div>

                        <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                            <button
                                type="button"
                                onClick={() => router.visit('/super/user')}
                                className="btn btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                disabled={form.processing}
                                className="btn btn-indigo text-white rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                            >
                                {form.processing && (
                                    <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                )}
                                <span>{form.processing ? 'Menyimpan...' : 'Simpan Pengguna'}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </SuperLayout>
    );
}
