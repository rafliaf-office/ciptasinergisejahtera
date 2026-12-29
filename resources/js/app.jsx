import './app.js';
import React from 'react';
import { createInertiaApp, router } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import UniversalPage from './Pages/UniversalPage';

// Ensure scripts mounted dynamically during SPA navigation fire DOMContentLoaded callbacks immediately
if (typeof document !== 'undefined') {
    const origAddEventListener = document.addEventListener.bind(document);
    document.addEventListener = function (type, listener, options) {
        if (type === 'DOMContentLoaded' && document.readyState !== 'loading' && typeof listener === 'function') {
            setTimeout(() => {
                try {
                    listener(new Event('DOMContentLoaded'));
                } catch (e) {
                    console.error(e);
                }
            }, 0);
            return;
        }
        return origAddEventListener(type, listener, options);
    };
}

// React/Inertia SPA Backlink Tracker (replaces document.referrer for SPA navigation)
if (typeof window !== 'undefined') {
    const isFormActionPath = (pathname) => /\/(edit|edit-yard|create|create-multi|update|store)(\/|$)/i.test(pathname);
    let lastVisitedUrl = window.location.href;
    let lastVisitedPath = window.location.pathname;

    // Seed initial entry from document.referrer if available
    try {
        if (document.referrer) {
            const refUrl = new URL(document.referrer);
            if (
                refUrl.origin === window.location.origin &&
                refUrl.pathname !== window.location.pathname &&
                !isFormActionPath(refUrl.pathname)
            ) {
                sessionStorage.setItem('backlink:' + window.location.pathname, refUrl.href);
            }
        }
    } catch (e) {}

    router.on('before', () => {
        lastVisitedUrl = window.location.href;
        lastVisitedPath = window.location.pathname;
    });

    router.on('navigate', (event) => {
        try {
            // Clear any leftover modal scroll locks from previous page
            document.documentElement.classList.remove('overflow-hidden');
            document.body.classList.remove('overflow-hidden');
            const mainEl = document.querySelector('main');
            if (mainEl) mainEl.classList.remove('overflow-hidden');

            const page = event.detail?.page;
            const componentName = page?.component || '';
            const isAuthPage = componentName.startsWith('Auth/');
            if (!isAuthPage && !page?.props?.auth?.user) {
                router.visit('/login', { replace: true });
                return;
            }

            const nextUrl = new URL(page?.url || window.location.pathname, window.location.origin);
            if (
                lastVisitedPath &&
                nextUrl.pathname !== lastVisitedPath &&
                !isFormActionPath(lastVisitedPath)
            ) {
                sessionStorage.setItem('backlink:' + nextUrl.pathname, lastVisitedUrl);
            }
        } catch (e) {}
    });

    window.getReactBackUrl = function (fallbackUrl) {
        const currentPath = window.location.pathname;
        try {
            const stored = sessionStorage.getItem('backlink:' + currentPath);
            if (stored) {
                const parsed = new URL(stored, window.location.origin);
                if (parsed.origin === window.location.origin && parsed.pathname !== currentPath) {
                    return parsed.href;
                }
            }
        } catch (e) {}
        return fallbackUrl || '';
    };

    window.goBackRealtime = function (fallbackUrl) {
        const targetUrl = window.getReactBackUrl(fallbackUrl);
        if (targetUrl) {
            router.visit(targetUrl);
            return false;
        }
        if (window.history.length > 1) {
            window.history.back();
            return false;
        }
        return true;
    };

    // Intercept all React <Link> / <a> "Kembali" buttons globally to return to the actual previous page
    if (!window.__depoGlobalBacklinkClick) {
        window.__depoGlobalBacklinkClick = true;
        document.addEventListener(
            'click',
            (e) => {
                if (
                    e.defaultPrevented ||
                    e.button !== 0 ||
                    e.metaKey ||
                    e.ctrlKey ||
                    e.shiftKey ||
                    e.altKey
                ) {
                    return;
                }

                const anchor = e.target instanceof Element ? e.target.closest('a[href]') : null;
                if (!anchor || anchor.getAttribute('target') === '_blank' || anchor.hasAttribute('download')) {
                    return;
                }

                const text = (anchor.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
                const isBackLink =
                    text === 'kembali' ||
                    text === 'batal & kembali' ||
                    text.startsWith('kembali ke');

                if (!isBackLink) {
                    return;
                }

                const href = anchor.getAttribute('href') || '';
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
                    return;
                }

                const targetUrl = window.getReactBackUrl(href);
                if (targetUrl) {
                    e.preventDefault();
                    e.stopPropagation();
                    router.visit(targetUrl);
                }
            },
            true
        );
    }
}

const pages = import.meta.glob('./Pages/**/*.jsx');

createInertiaApp({
    title: (title) => title || 'CSS Depo & Warehouse Management',
    resolve: async (name) => {
        const loader = pages[`./Pages/${name}.jsx`];
        if (loader) {
            return await loader();
        }
        return { default: UniversalPage };
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    progress: {
        color: '#4f46e5',
        showSpinner: false,
    },
});
