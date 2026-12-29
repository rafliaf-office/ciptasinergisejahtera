import React from 'react';

export default function AuthLoadingOverlay({ show = false, label = 'Memproses...' }) {
    if (!show) {
        return null;
    }

    return (
        <div
            role="status"
            aria-live="polite"
            className="position-fixed top-0 start-0 w-100 h-100 backdrop-blur-xs d-flex align-items-center justify-content-center p-3 user-select-none"
            style={{ zIndex: 9995, backgroundColor: 'rgba(15, 23, 42, 0.6)' }}
        >
            <div
                className="bg-body border rounded-4 px-3 py-3 shadow-lg d-flex flex-column align-items-center justify-content-center gap-3"
                style={{ minWidth: '200px' }}
            >
                <div
                    className="spinner-border text-primary"
                    style={{ width: '2.25rem', height: '2.25rem', borderWidth: '3px' }}
                    aria-hidden="true"
                ></div>
                <span className="fs-sm fw-semibold text-body">{label}</span>
            </div>
        </div>
    );
}
