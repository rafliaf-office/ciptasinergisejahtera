import React from 'react';
import { Head } from '@inertiajs/react';

export default function AuthLayout({ title, children }) {
    return (
        <>
            <Head title={title || 'Login - PT Cipta Sinergi Sejahtera'} />
            <style>{`
                .bg-gradient-fahmi {
                    background: #1A2980;
                    background: -webkit-linear-gradient(to right, #26D0CE, #1A2980);
                    background: linear-gradient(to right, #26D0CE, #1A2980);
                }
                :is([data-bs-theme="dark"], html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .bg-gradient-fahmi {
                    background: #071324;
                    background: linear-gradient(135deg, #071324 0%, #0f172a 48%, #1e1b4b 100%);
                }
                .mask {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    transition: all 0.15s ease;
                    z-index: 0;
                    pointer-events: none;
                }
                .react-page-mount .sm\\:mx-auto,
                .react-page-mount .mx-auto {
                    position: relative;
                    z-index: 10;
                }
                .opacity-8 {
                    opacity: .9 !important;
                }
            `}</style>
            <div className="position-fixed top-0 end-0 m-3" style={{ zIndex: 1050 }}>
                <button
                    type="button"
                    data-theme-toggle
                    className="theme-toggle-btn d-inline-flex align-items-center justify-content-center rounded-circle border bg-body text-body shadow-sm backdrop-blur-md cursor-pointer p-0"
                    style={{ width: '2.25rem', height: '2.25rem' }}
                    aria-label="Ganti mode tampilan"
                    title="Mode Malam / Mode Terang"
                >
                    <span className="theme-option-dark align-items-center justify-content-center">
                        <svg width="16" height="16" className="text-primary flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                    </span>
                    <span className="theme-option-light align-items-center justify-content-center">
                        <svg width="16" height="16" className="text-warning flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                    </span>
                </button>
            </div>
            {children}
        </>
    );
}
