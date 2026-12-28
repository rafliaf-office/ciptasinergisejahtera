import React, { useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export default function UserCustomerCreate({
    title = 'Tambah Akun Customer | Super Admin - Cipta Sinergi Sejahtera',
    customerOptions = [],
    availableUsersForCustomer = [],
}) {
    const [showPassword, setShowPassword] = useState(false);

    const form = useForm({
        mode: 'existing',
        customer_id: '',
        user_id: '',
        name: '',
        email: '',
        password: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post('/super/user/customer/store', {
            preserveScroll: true,
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 surface-soft-amber text-warning border border-warning-subtle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-building fs-4"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Manajemen Pengguna • Akun Customer
                            </div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Tambah / Hubungkan Akun Customer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Hubungkan customer dengan pengguna yang sudah ada atau buat akun login customer baru.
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
                                    <label htmlFor="customer_id" className="form-label fs-xs fw-semibold text-body">
                                        Pilih Customer <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        id="customer_id"
                                        required
                                        value={form.data.customer_id}
                                        onChange={(e) => form.setData('customer_id', e.target.value)}
                                        className={`form-select ${form.errors.customer_id ? 'is-invalid' : ''}`}
                                    >
                                        <option value="">-- Pilih Customer --</option>
                                        {customerOptions.map((c) => (
                                            <option key={c.customer_id} value={c.customer_id}>
                                                {c.customer_code ? `[${c.customer_code}] ` : ''}
                                                {c.name}
                                            </option>
                                        ))}
                                    </select>
                                    {form.errors.customer_id && (
                                        <div className="invalid-feedback d-block fs-2xs">{form.errors.customer_id}</div>
                                    )}
                                </div>

                                <div className="col-12 col-md-6">
                                    <label className="form-label fs-xs fw-semibold text-body">Mode Akun</label>
                                    <div className="d-flex gap-2">
                                        <button
                                            type="button"
                                            onClick={() => form.setData('mode', 'existing')}
                                            className={`btn flex-fill fs-xs fw-semibold py-2 rounded-3 ${
                                                form.data.mode === 'existing'
                                                    ? 'btn-indigo text-white'
                                                    : 'btn-outline-secondary'
                                            }`}
                                        >
                                            <i className="fa-solid fa-link me-1"></i>
                                            Pilih User yang Ada
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => form.setData('mode', 'new')}
                                            className={`btn flex-fill fs-xs fw-semibold py-2 rounded-3 ${
                                                form.data.mode === 'new'
                                                    ? 'btn-indigo text-white'
                                                    : 'btn-outline-secondary'
                                            }`}
                                        >
                                            <i className="fa-solid fa-user-plus me-1"></i>
                                            Buat User Baru
                                        </button>
                                    </div>
                                </div>

                                {form.data.mode === 'existing' ? (
                                    <div className="col-12">
                                        <label htmlFor="user_id" className="form-label fs-xs fw-semibold text-body">
                                            Pilih Pengguna <span className="text-danger">*</span>
                                        </label>
                                        <select
                                            id="user_id"
                                            required
                                            value={form.data.user_id}
                                            onChange={(e) => form.setData('user_id', e.target.value)}
                                            className={`form-select ${form.errors.user_id ? 'is-invalid' : ''}`}
                                        >
                                            <option value="">-- Pilih Pengguna --</option>
                                            {availableUsersForCustomer.map((u) => (
                                                <option key={u.user_id} value={u.user_id}>
                                                    {u.name} ({u.email})
                                                </option>
                                            ))}
                                        </select>
                                        {form.errors.user_id && (
                                            <div className="invalid-feedback d-block fs-2xs">{form.errors.user_id}</div>
                                        )}
                                    </div>
                                ) : (
                                    <>
                                        <div className="col-12 col-md-4">
                                            <label htmlFor="name" className="form-label fs-xs fw-semibold text-body">
                                                Nama Akun <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                id="name"
                                                type="text"
                                                required
                                                value={form.data.name}
                                                onChange={(e) => form.setData('name', e.target.value)}
                                                className={`form-control ${form.errors.name ? 'is-invalid' : ''}`}
                                                placeholder="Nama PIC Customer"
                                            />
                                            {form.errors.name && (
                                                <div className="invalid-feedback d-block fs-2xs">{form.errors.name}</div>
                                            )}
                                        </div>

                                        <div className="col-12 col-md-4">
                                            <label htmlFor="email" className="form-label fs-xs fw-semibold text-body">
                                                Email Login <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                id="email"
                                                type="email"
                                                required
                                                value={form.data.email}
                                                onChange={(e) => form.setData('email', e.target.value)}
                                                className={`form-control ${form.errors.email ? 'is-invalid' : ''}`}
                                                placeholder="email@customer.com"
                                            />
                                            {form.errors.email && (
                                                <div className="invalid-feedback d-block fs-2xs">{form.errors.email}</div>
                                            )}
                                        </div>

                                        <div className="col-12 col-md-4">
                                            <label htmlFor="password" className="form-label fs-xs fw-semibold text-body">
                                                Kata Sandi <span className="text-body-secondary fw-normal">(opsional)</span>
                                            </label>
                                            <div className="position-relative">
                                                <input
                                                    id="password"
                                                    type={showPassword ? 'text' : 'password'}
                                                    value={form.data.password}
                                                    onChange={(e) => form.setData('password', e.target.value)}
                                                    className={`form-control pe-5 ${form.errors.password ? 'is-invalid' : ''}`}
                                                    placeholder="Default: password123"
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
                                    </>
                                )}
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
                                <span>{form.processing ? 'Memproses...' : 'Hubungkan Akun Customer'}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </SuperLayout>
    );
}
