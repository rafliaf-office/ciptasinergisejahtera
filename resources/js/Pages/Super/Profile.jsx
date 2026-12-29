import React from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export function ProfileContent({
    user = {},
    profile = {},
    isCustomer = false,
    updateProfileUrl = '/super/profile',
    updateAvatarUrl = '/super/profile/avatar',
    changePasswordUrl = '/super/profile/password',
}) {
    const profileForm = useForm({
        name: user.name || '',
        email: user.email || '',
        phone: profile.phone || '',
        address: profile.address || '',
    });

    const avatarForm = useForm({
        avatar: null,
    });

    const handleProfileSubmit = (e) => {
        e.preventDefault();
        profileForm.post(updateProfileUrl, { preserveScroll: true });
    };

    const handleAvatarChange = (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        avatarForm.setData('avatar', file);
        avatarForm.post(updateAvatarUrl, {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    const avatarSrc =
        profile.avatar_url ||
        user.avatar_url ||
        `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name || 'User')}&background=4f46e5&color=fff&bold=true`;

    return (
        <div className="bs-stack-4 w-100">

            <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                <div className="d-flex align-items-center gap-3">
                    <div className="w-11 h-11 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm flex-shrink-0">
                        <i className="fa-solid fa-user-shield fs-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h1 className="fs-3 fw-bold text-body">Profil Pengguna</h1>
                        <p className="fs-xs text-body-secondary mt-1">
                            Kelola informasi profil dan foto akun Anda.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    onClick={() => router.visit(changePasswordUrl)}
                    className="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 border border-primary-subtle surface-soft-indigo fs-xs fw-semibold text-indigo flex-shrink-0"
                >
                    <i className="fa-solid fa-key fs-xs" aria-hidden="true"></i>
                    <span>Ganti Password</span>
                </button>
            </div>

            <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                {/* Avatar Card */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm d-flex flex-column align-items-center text-center h-fit">
                    <img
                        src={avatarSrc}
                        alt={user.name || 'User'}
                        className="w-24 h-24 rounded-pill object-cover border border-secondary-subtle"
                    />
                    <h2 className="mt-3 fw-bold fs-6 text-body">{user.name || 'Pengguna'}</h2>
                    <p className="fs-xs text-body-secondary text-break">{user.email}</p>
                    <span className="mt-2 d-inline-flex px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                        {isCustomer ? 'Customer Portal' : 'Super Admin'}
                    </span>

                    <div className="mt-3 w-100 bs-stack-2">
                        <label className="d-block w-100 px-3 py-2 fs-xs fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3 cursor-pointer">
                            <i className="fa-solid fa-camera me-2" aria-hidden="true"></i>
                            {avatarForm.processing ? 'Mengunggah...' : 'Ganti Foto Profil'}
                            <input
                                type="file"
                                accept="image/*"
                                onChange={handleAvatarChange}
                                className="d-none"
                            />
                        </label>
                        <button
                            type="button"
                            onClick={() => router.visit(changePasswordUrl)}
                            className="d-block w-100 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3"
                        >
                            <i className="fa-solid fa-key me-2 text-indigo" aria-hidden="true"></i>
                            Halaman Ganti Password
                        </button>
                    </div>
                </div>

                {/* Profile Form Column */}
                <div className="bs-lg-col-span-3">
                    <form
                        onSubmit={handleProfileSubmit}
                        className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm bs-stack-4"
                    >
                        <h3 className="fs-6 fw-bold text-body border-bottom border-secondary-subtle pb-3">
                            Informasi Profil
                        </h3>

                        <div className="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            <div>
                                <label htmlFor="profile-name" className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Nama Lengkap
                                </label>
                                <input
                                    id="profile-name"
                                    type="text"
                                    required
                                    value={profileForm.data.name}
                                    onChange={(e) => profileForm.setData('name', e.target.value)}
                                    className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                                />
                                {profileForm.errors.name && (
                                    <p className="fs-xs text-danger mt-1">{profileForm.errors.name}</p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="profile-email" className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Email
                                </label>
                                <input
                                    id="profile-email"
                                    type="email"
                                    required
                                    value={profileForm.data.email}
                                    onChange={(e) => profileForm.setData('email', e.target.value)}
                                    className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                                />
                                {profileForm.errors.email && (
                                    <p className="fs-xs text-danger mt-1">{profileForm.errors.email}</p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="profile-phone" className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    No. Telepon
                                </label>
                                <input
                                    id="profile-phone"
                                    type="text"
                                    value={profileForm.data.phone}
                                    onChange={(e) => profileForm.setData('phone', e.target.value)}
                                    className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                                />
                            </div>

                            <div>
                                <label htmlFor="profile-address" className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Alamat
                                </label>
                                <input
                                    id="profile-address"
                                    type="text"
                                    value={profileForm.data.address}
                                    onChange={(e) => profileForm.setData('address', e.target.value)}
                                    className="w-100 px-3 py-2 border border-secondary-subtle rounded-3 fs-sm text-body"
                                />
                            </div>
                        </div>

                        <div className="d-flex justify-content-end pt-2 border-top border-secondary-subtle">
                            <button
                                type="submit"
                                disabled={profileForm.processing}
                                className="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer"
                            >
                                {profileForm.processing ? 'Menyimpan...' : 'Simpan Profil'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}

export default function SuperProfile({ title, user, profile }) {
    return (
        <SuperLayout title={title || 'Profil Pengguna | Super Admin - Cipta Sinergi Sejahtera'}>
            <ProfileContent
                user={user}
                profile={profile}
                isCustomer={false}
                updateProfileUrl="/super/profile"
                updateAvatarUrl="/super/profile/avatar"
                changePasswordUrl="/super/profile/password"
            />
        </SuperLayout>
    );
}
