import React from 'react';
import CustomerLayout from '../../Layouts/CustomerLayout';
import { ChangePasswordContent } from '../Super/ChangePassword';

export default function CustomerChangePassword({ title, user, currentPasswordValue = '' }) {
    return (
        <CustomerLayout title={title || 'Ganti Password | Customer - Cipta Sinergi Sejahtera'}>
            <ChangePasswordContent
                user={user}
                currentPasswordValue={currentPasswordValue}
                isCustomer={true}
                profileUrl="/customer/profile"
                updatePasswordUrl="/customer/profile/password"
                backFallbackUrl="/customer/dashboard"
            />
        </CustomerLayout>
    );
}
