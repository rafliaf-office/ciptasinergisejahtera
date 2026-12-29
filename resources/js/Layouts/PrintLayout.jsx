import React from 'react';
import { Head } from '@inertiajs/react';

export default function PrintLayout({ title, children }) {
    return (
        <>
            <Head title={title || 'Cetak Dokumen - PT Cipta Sinergi Sejahtera'} />
            <div className="bg-light text-dark p-3 p-sm-4 min-vh-100">{children}</div>
        </>
    );
}
