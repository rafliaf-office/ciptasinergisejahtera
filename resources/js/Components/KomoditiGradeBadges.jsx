import React from 'react';

export default function KomoditiGradeBadges({ value = '' }) {
    const text = String(value ?? '').trim();
    if (!text || text === '-') {
        return <span className="text-body-secondary">-</span>;
    }

    const tokens = text
        .split(',')
        .map((part) => part.trim())
        .filter(Boolean);

    const isGradeList =
        tokens.length > 0 && tokens.every((tok) => /^[A-Z0-9+-]{1,4}$/i.test(tok));

    if (!isGradeList) {
        return <span>{text}</span>;
    }

    return (
        <div className="d-inline-flex flex-wrap align-items-center gap-2">
            {tokens.map((code, idx) => {
                const upper = code.toUpperCase();
                let variant = 'badge-komoditi-grade-default';
                if (upper.startsWith('A')) {
                    variant = 'badge-komoditi-grade-a';
                } else if (upper.startsWith('B')) {
                    variant = 'badge-komoditi-grade-b';
                } else if (upper.startsWith('C')) {
                    variant = 'badge-komoditi-grade-c';
                }
                return (
                    <span key={`${upper}-${idx}`} className={`badge-komoditi-grade ${variant}`}>
                        {upper}
                    </span>
                );
            })}
        </div>
    );
}
