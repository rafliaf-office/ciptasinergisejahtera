import React, { useEffect, useState } from 'react';

function getFullscreenElement() {
    if (typeof document === 'undefined') return null;
    return (
        document.fullscreenElement ||
        document.webkitFullscreenElement ||
        document.mozFullScreenElement ||
        document.msFullscreenElement ||
        null
    );
}

function canUseFullscreen() {
    if (typeof document === 'undefined') return true;
    const el = document.documentElement;
    return Boolean(
        el?.requestFullscreen ||
        el?.webkitRequestFullscreen ||
        el?.mozRequestFullScreen ||
        el?.msRequestFullscreen
    );
}

export default function FullscreenToggleButton() {
    const [isFullscreen, setIsFullscreen] = useState(false);
    const [supported, setSupported] = useState(true);

    useEffect(() => {
        setSupported(canUseFullscreen());
        setIsFullscreen(Boolean(getFullscreenElement()));

        const handleChange = () => {
            setIsFullscreen(Boolean(getFullscreenElement()));
        };

        const events = [
            'fullscreenchange',
            'webkitfullscreenchange',
            'mozfullscreenchange',
            'MSFullscreenChange',
        ];
        events.forEach((evt) => document.addEventListener(evt, handleChange));
        return () => {
            events.forEach((evt) => document.removeEventListener(evt, handleChange));
        };
    }, []);

    if (!supported) return null;

    const handleToggle = () => {
        try {
            if (!getFullscreenElement()) {
                const el = document.documentElement;
                const req =
                    el.requestFullscreen ||
                    el.webkitRequestFullscreen ||
                    el.mozRequestFullScreen ||
                    el.msRequestFullscreen;
                const result = req?.call(el);
                if (result && typeof result.catch === 'function') {
                    result.catch(() => {});
                }
            } else {
                const exit =
                    document.exitFullscreen ||
                    document.webkitExitFullscreen ||
                    document.mozCancelFullScreen ||
                    document.msExitFullscreen;
                const result = exit?.call(document);
                if (result && typeof result.catch === 'function') {
                    result.catch(() => {});
                }
            }
        } catch {
            // Silently ignore browser fullscreen permission rejections
        }
    };

    return (
        <button
            type="button"
            data-fullscreen-toggle
            onClick={handleToggle}
            className="fullscreen-toggle-btn d-inline-flex align-items-center justify-content-center rounded-circle border bg-body-tertiary text-body-secondary p-0 cursor-pointer flex-shrink-0"
            style={{ width: '2.25rem', height: '2.25rem' }}
            aria-label={isFullscreen ? 'Kembali ke ukuran normal' : 'Aktifkan layar penuh'}
            aria-pressed={isFullscreen}
            title={isFullscreen ? 'Ukuran Normal (Esc)' : 'Layar Penuh (Full Size)'}
        >
            {isFullscreen ? (
                <svg
                    width="16"
                    height="16"
                    className="text-primary flex-shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    aria-hidden="true"
                >
                    <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        d="M9 4v5H4m11-5v5h5M4 15h5v5m11-5h-5v5"
                    />
                </svg>
            ) : (
                <svg
                    width="16"
                    height="16"
                    className="flex-shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    aria-hidden="true"
                >
                    <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        d="M4 9V4h5m6 0h5v5M4 15v5h5m11-5v5h-5"
                    />
                </svg>
            )}
        </button>
    );
}
