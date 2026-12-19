import React from 'react';
import CustomerLayout from '../../Layouts/CustomerLayout';
import { ProfileContent } from '../Super/Profile';

export default function CustomerProfile({ title, user, profile }) {
    return (
        <CustomerLayout title={title || 'Profil Saya | Customer - Cipta Sinergi Sejahtera'}>
            <ProfileContent
                user={user}
                profile={profile}
                isCustomer={true}
                updateProfileUrl="/customer/profile/update"
                updateAvatarUrl="/customer/profile/avatar"
                changePasswordUrl="/customer/profile/password"
            />
        </CustomerLayout>
    );
}
