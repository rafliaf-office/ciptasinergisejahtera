import React from 'react';

export default function KepemilikanBadge({ label = '', color = '' }) {
    const text = String(label ?? '').trim();
    if (!text) {
        return <span className="text-body-secondary">-</span>;
    }

    const norm = text.toLowerCase().replace(/\s+/g, '');
    let variant = '';

    if (norm === 'freeuse' || norm === 'sewa') {
        variant = 'badge-kepemilikan-freeuse';
    } else if (norm === 'pelanggan' || norm === 'customer') {
        variant = 'badge-kepemilikan-pelanggan';
    } else if (norm === 'icon') {
        variant = 'badge-kepemilikan-icon';
    } else {
        const c = String(color || '').toLowerCase();
        if (c === 'rose' || c === 'red') {
            variant = 'badge-kepemilikan-freeuse';
        } else if (c === 'emerald' || c === 'green') {
            variant = 'badge-kepemilikan-icon';
        } else if (c === 'amber' || c === 'yellow' || c === 'orange') {
            variant = 'badge-kepemilikan-amber';
        } else if (c === 'indigo' || c === 'purple' || c === 'blue') {
            variant = 'badge-kepemilikan-indigo';
        } else {
            variant = 'badge-kepemilikan-default';
        }
    }

    return <span className={`badge-kepemilikan ${variant}`}>{text}</span>;
}
