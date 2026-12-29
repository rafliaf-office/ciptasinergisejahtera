import React from 'react';
import SuperLayout from '../Layouts/SuperLayout';
import CustomerLayout from '../Layouts/CustomerLayout';
import PublicLayout from '../Layouts/PublicLayout';
import AuthLayout from '../Layouts/AuthLayout';
import AdminLayout from '../Layouts/AdminLayout';
import PrintLayout from '../Layouts/PrintLayout';
import ReactHtmlMount from '../Components/ReactHtmlMount';

export default function UniversalPage({
    title,
    layoutType = 'super',
    htmlContent = '',
}) {
    const content = <ReactHtmlMount html={htmlContent} />;

    switch (layoutType) {
        case 'customer':
            return <CustomerLayout title={title}>{content}</CustomerLayout>;
        case 'public':
            return <PublicLayout title={title}>{content}</PublicLayout>;
        case 'auth':
            return <AuthLayout title={title}>{content}</AuthLayout>;
        case 'admin':
            return <AdminLayout title={title}>{content}</AdminLayout>;
        case 'print':
            return <PrintLayout title={title}>{content}</PrintLayout>;
        case 'super':
        default:
            return <SuperLayout title={title}>{content}</SuperLayout>;
    }
}
