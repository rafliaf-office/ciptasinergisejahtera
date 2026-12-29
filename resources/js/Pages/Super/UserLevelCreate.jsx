import React from 'react';
import { router, useForm, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const PAGE_SUGGESTIONS = [
    '/super/dashboard',
    '/gate/dashboard',
    '/admin/dashboard',
    '/manager/dashboard',
    '/customer/dashboard',
];

export default function UserLevelCreate({
    title = 'Tambah User Level | Super Admin - Cipta Sinergi Sejahtera',
}) {
    const { errors: pageErrors } = usePage().props;

    const form = useForm({
        user_level_name: '',
        user_level_slug: '',
        page: '/super/dashboard',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post('/super/user/level/store', {
            preserveScroll: true,
        });
    };

    const handleBack = (e) => {
        e.preventDefault();
        if (typeof window !== 'undefined' && typeof window.goBackRealtime === 'function') {
            window.goBackRealtime('/super/user/level');
        } else if (typeof window !== 'undefined') {
            window.history.back();
        }
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100">

                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-layer-group fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                User Level • Tambah Data
                            </div>
                            <h1 className="fs-3 fw-bold text-body">
                                Tambah User Level Baru
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1">
                                Isi nama level, slug (untuk role Spatie), dan halaman tujuan login secara terpisah.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={handleBack}
                        className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-secondary-subtle bg-body fs-xs fw-semibold text-body-secondary cursor-pointer flex-shrink-0"
                    >
                        <i className="fa-solid fa-arrow-left fs-xs" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </button>
                </div>

                <form
                    onSubmit={handleSubmit}
                    className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm bs-stack-4"
                >
                    <div className="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                        <div>
                            <label htmlFor="create-level-name" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Nama User Level <span className="text-danger">*</span>
                            </label>
                            <input
                                id="create-level-name"
                                type="text"
                                required
                                value={form.data.user_level_name}
                                onChange={(e) => form.setData('user_level_name', e.target.value)}
                                placeholder="Contoh: Petugas Gate"
                                className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                            />
                            {(form.errors.user_level_name || pageErrors?.user_level_name) && (
                                <p className="fs-xs text-danger mt-1">
                                    {form.errors.user_level_name || pageErrors?.user_level_name}
                                </p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="create-level-slug" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Slug <span className="text-danger">*</span>
                            </label>
                            <input
                                id="create-level-slug"
                                type="text"
                                required
                                value={form.data.user_level_slug}
                                onChange={(e) => form.setData('user_level_slug', e.target.value)}
                                placeholder="Contoh: gate"
                                className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm font-monospace text-body"
                            />
                            {(form.errors.user_level_slug || pageErrors?.user_level_slug) && (
                                <p className="fs-xs text-danger mt-1">
                                    {form.errors.user_level_slug || pageErrors?.user_level_slug}
                                </p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="create-level-page" className="d-block fs-xs fw-semibold text-body-secondary mb-2">
                                Page (Halaman Tujuan Login) <span className="text-danger">*</span>
                            </label>
                            <input
                                id="create-level-page"
                                type="text"
                                required
                                list="user-level-page-suggestions"
                                value={form.data.page}
                                onChange={(e) => form.setData('page', e.target.value)}
                                placeholder="Contoh: /super/dashboard"
                                className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm font-monospace text-body"
                            />
                            <datalist id="user-level-page-suggestions">
                                {PAGE_SUGGESTIONS.map((p) => (
                                    <option key={p} value={p} />
                                ))}
                            </datalist>
                            {(form.errors.page || pageErrors?.page) && (
                                <p className="fs-xs text-danger mt-1">{form.errors.page || pageErrors?.page}</p>
                            )}
                        </div>
                    </div>

                    <div className="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/user/level')}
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
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan User Level'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
