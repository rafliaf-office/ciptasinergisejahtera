import React from 'react';
import SuperLayout from '../Layouts/SuperLayout';
import GateLayout from '../Layouts/GateLayout';

export default function ReportLayout({ role = 'super', title, breadcrumbs = null, children }) {
    if (role === 'gate') {
        return (
            <GateLayout title={title} breadcrumbs={breadcrumbs}>
                {children}
            </GateLayout>
        );
    }

    return (
        <SuperLayout title={title} breadcrumbs={breadcrumbs}>
            {children}
        </SuperLayout>
    );
}
