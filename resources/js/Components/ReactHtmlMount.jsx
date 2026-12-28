import React, { useEffect, useRef } from 'react';
import { createRoot } from 'react-dom/client';
import { router } from '@inertiajs/react';
import DomTablePagination from './DomTablePagination';
import WashingDateRangePicker from './WashingDateRangePicker';
import WashingDeleteModal from './WashingDeleteModal';
import WashingExportMenu from './WashingExportMenu';
import WashingFileUploadModal from './WashingFileUploadModal';
import { BladeTrashTabSwitcher } from './TrashTabPanel';

// Routes that return file downloads or raw streams rather than Inertia pages
const NON_SPA_PATH_PATTERNS = [
    /^\/logout(\/|$)/i,
    /\/(export|export-excel|export-pdf|template|download)(\/|$|\?)/i,
    /\/pdf(\/|$|\?)/i,
];

function shouldBypassSpaNavigation(href) {
    if (!href) return true;
    const trimmed = href.trim();
    if (
        trimmed === '' ||
        trimmed.startsWith('#') ||
        trimmed.startsWith('javascript:') ||
        trimmed.startsWith('mailto:') ||
        trimmed.startsWith('tel:') ||
        trimmed.startsWith('https://wa.me')
    ) {
        return true;
    }

    try {
        const url = new URL(trimmed, window.location.origin);
        if (url.origin !== window.location.origin) {
            return true;
        }
        // Keep /pdf-preview in SPA, only bypass raw /pdf downloads
        if (/\/pdf-preview(\/|$|\?)/i.test(url.pathname)) {
            return false;
        }
        return NON_SPA_PATH_PATTERNS.some((regex) => regex.test(url.pathname));
    } catch (e) {
        return true;
    }
}

export default function ReactHtmlMount({ html = '' }) {
    const containerRef = useRef(null);

    useEffect(() => {
        const container = containerRef.current;
        if (!container) return;

        // Clean up any previously injected dynamic scripts
        document.querySelectorAll('script[data-react-mount="true"]').forEach((s) => s.remove());

        // Inject the HTML markup
        container.innerHTML = html || '';

        // Remove legacy duplicate inline breadcrumbs in SuperAdmin/Gate Blade pages
        // (unified breadcrumb is rendered by SuperLayout / GateLayout)
        try {
            const p = window.location.pathname || '';
            if (p.startsWith('/super/') || p.startsWith('/gate/')) {
                container.querySelectorAll('nav[aria-label="breadcrumb" i]').forEach((nav) => {
                    nav.remove();
                });

                const candidateRows = Array.from(container.querySelectorAll('div')).filter((el) => {
                    if (el.closest('table, form, [id*="modal" i]')) return false;
                    if (el.querySelector('h1, h2, h3, h4, h5, h6, button, form, table, input, select')) return false;
                    const chevrons = el.querySelectorAll('i.fa-chevron-right');
                    if (chevrons.length === 0 || chevrons.length > 6) return false;
                    const links = el.querySelectorAll('a[href*="/super/"], a[href*="/gate/"]');
                    if (links.length === 0) return false;
                    const txt = (el.textContent || '').trim();
                    return txt.length > 0 && txt.length < 180;
                });

                candidateRows.forEach((row) => {
                    // Only remove the innermost matching row near the top header (avoid stripping outer wrappers)
                    if (!row.querySelector('div')) {
                        row.remove();
                    }
                });
            }
        } catch (e) {}

        // Hoist any Blade flash/validation alert banners to the very top of the page
        try {
            const topWrapper =
                container.firstElementChild &&
                container.firstElementChild.tagName === 'DIV' &&
                (container.firstElementChild.className.includes('gap-') ||
                    container.firstElementChild.className.includes('bs-stack-'))
                    ? container.firstElementChild
                    : container;

            const candidateAlerts = Array.from(
                container.querySelectorAll(
                    'div.alert, div.rounded-3[class*="alert-"], div.rounded-3[class*="surface-soft-"], div.rounded-4[class*="surface-soft-"], div.rounded-3[class*="bg-success-subtle"], div.rounded-3[class*="bg-danger-subtle"], div.rounded-3[class*="bg-warning-subtle"], div.rounded-3[class*="badge-soft-"]'
                )
            ).filter((el) => {
                if (el.closest('.row, .d-grid, table, form, [id*="modal"]')) return false;
                const hasAlertIcon = Boolean(
                    el.querySelector('.fa-circle-check, .fa-triangle-exclamation, .fa-circle-exclamation')
                );
                const hasDismissBtn = Boolean(el.querySelector('button[onclick*="remove()"], .btn-close'));
                return hasAlertIcon || hasDismissBtn;
            });

            // Prepend in reverse order so original order is preserved at the very top
            candidateAlerts.reverse().forEach((alertEl) => {
                if (topWrapper.firstElementChild !== alertEl) {
                    if (topWrapper === container && !alertEl.className.includes('mb-')) {
                        alertEl.classList.add('mb-4');
                    }
                    topWrapper.prepend(alertEl);
                }
            });
        } catch (e) {
            // ignore alert hoisting errors
        }

        // Sync hidden return_url inputs with React/Inertia SPA backlink tracker
        try {
            const backUrl = typeof window.getReactBackUrl === 'function' ? window.getReactBackUrl('') : '';
            if (backUrl) {
                container.querySelectorAll('input[type="hidden"][name="return_url"]').forEach((input) => {
                    input.value = backUrl;
                });
            }
        } catch (e) {}

        // Execute all <script> tags inside the mounted content
        const scriptNodes = Array.from(container.querySelectorAll('script'));
        scriptNodes.forEach((oldScript) => {
            const newScript = document.createElement('script');
            newScript.setAttribute('data-react-mount', 'true');

            Array.from(oldScript.attributes).forEach((attr) => {
                newScript.setAttribute(attr.name, attr.value);
            });

            if (oldScript.src) {
                newScript.src = oldScript.src;
            } else {
                // Convert top-level const/let declarations to var so navigating between
                // pages in an SPA never throws "Identifier has already been declared"
                const safeCode = (oldScript.textContent || '').replace(
                    /^(\s*)(const|let)\s+/gm,
                    '$1var '
                );
                newScript.textContent = safeCode;
            }

            oldScript.parentNode?.removeChild(oldScript);
            document.body.appendChild(newScript);
        });

        // Re-initialize Alpine.js tree if Alpine is loaded on the page
        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            try {
                window.Alpine.initTree(container);
            } catch (e) {}
        }

        // Wire password visibility toggles ([data-toggle-password])
        container.querySelectorAll('[data-toggle-password]').forEach((toggleButton) => {
            if (toggleButton.dataset.reactWired === 'true') return;
            toggleButton.dataset.reactWired = 'true';
            toggleButton.addEventListener('click', () => {
                const targetId = toggleButton.getAttribute('data-toggle-password');
                const passwordInput = document.getElementById(targetId);
                if (!passwordInput) return;

                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                const eyeOpen = toggleButton.querySelector('.icon-eye-open');
                const eyeClosed = toggleButton.querySelector('.icon-eye-closed');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.classList.toggle('d-none', isPassword);
                    eyeClosed.classList.toggle('d-none', !isPassword);
                }

                toggleButton.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                toggleButton.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        });

        // Intercept internal <a> and button[data-href] clicks for seamless Inertia SPA navigation
        const handleLinkClick = (e) => {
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

            const el = e.target.closest('a, button[data-href]');
            if (!el || !container.contains(el)) return;

            const isButton = el.tagName === 'BUTTON';
            const href = el.getAttribute('href') || el.getAttribute('data-href');
            const target = el.getAttribute('target') || el.getAttribute('data-target');
            const hasDownload = el.hasAttribute('download') || el.hasAttribute('data-download');

            if (!href) return;

            if (target === '_blank') {
                if (isButton) {
                    e.preventDefault();
                    window.open(href, '_blank', 'noopener,noreferrer');
                }
                return;
            }

            if (hasDownload || shouldBypassSpaNavigation(href)) {
                if (isButton) {
                    e.preventDefault();
                    if (hasDownload) {
                        const a = document.createElement('a');
                        a.href = href;
                        a.download = el.getAttribute('download') || el.getAttribute('data-download') || '';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                    } else {
                        window.location.assign(href);
                    }
                }
                return;
            }

            if (isButton && el.getAttribute('onclick')) {
                return;
            }

            e.preventDefault();

            // If this is a "Kembali" link without explicit onclick handler, use React SPA backlink tracker
            const anchorText = (el.textContent || '').trim().toLowerCase();
            if (
                !el.getAttribute('onclick') &&
                (anchorText === 'kembali' || anchorText.startsWith('kembali ke')) &&
                typeof window.goBackRealtime === 'function'
            ) {
                window.goBackRealtime(href);
                return;
            }

            router.visit(href);
        };

        // Mount ReactJS Pagination for tables marked with data-react-pagination="true"
        const paginationRoots = [];
        container.querySelectorAll('table[data-react-pagination="true"]').forEach((tableEl) => {
            const wrapper = tableEl.parentElement;
            if (!wrapper) return;
            const host = document.createElement('div');
            host.className = 'react-table-pagination-host';
            wrapper.appendChild(host);
            const root = createRoot(host);
            const searchId = tableEl.getAttribute('data-search-input') || 'report-table-search';
            const defaultSize = parseInt(tableEl.getAttribute('data-page-size') || '10', 10) || 10;
            root.render(
                <DomTablePagination tableEl={tableEl} searchInputId={searchId} defaultPageSize={defaultSize} />
            );
            paginationRoots.push(root);
        });

        // Mount ReactJS Delete & File Upload Modals for Container Washing if present
        if (container.querySelector('#modal-delete-washing')) {
            const modalHost = document.createElement('div');
            modalHost.className = 'react-washing-delete-modal-host';
            container.appendChild(modalHost);
            const modalRoot = createRoot(modalHost);
            modalRoot.render(<WashingDeleteModal />);
            paginationRoots.push(modalRoot);
        }

        if (container.querySelector('#cw-upload-modal-anchor')) {
            const uploadHost = document.createElement('div');
            uploadHost.className = 'react-washing-upload-modal-host';
            container.appendChild(uploadHost);
            const uploadRoot = createRoot(uploadHost);
            uploadRoot.render(<WashingFileUploadModal />);
            paginationRoots.push(uploadRoot);
        }

        const dateRangeAnchor = container.querySelector('#cw-date-range-filter-anchor');
        if (dateRangeAnchor) {
            const defaultStart = dateRangeAnchor.getAttribute('data-default-start') || '';
            const defaultEnd = dateRangeAnchor.getAttribute('data-default-end') || '';
            const dateRangeRoot = createRoot(dateRangeAnchor);
            dateRangeRoot.render(
                <WashingDateRangePicker defaultStart={defaultStart} defaultEnd={defaultEnd} fullWidth={true} />
            );
            paginationRoots.push(dateRangeRoot);
        }

        const exportMenuAnchor = container.querySelector('#cw-export-menu-anchor');
        if (exportMenuAnchor) {
            const excelBaseUrl = exportMenuAnchor.getAttribute('data-excel-url') || '';
            const pdfBaseUrl = exportMenuAnchor.getAttribute('data-pdf-url') || '';
            const defaultStart = exportMenuAnchor.getAttribute('data-default-start') || '';
            const defaultEnd = exportMenuAnchor.getAttribute('data-default-end') || '';
            const exportMenuRoot = createRoot(exportMenuAnchor);
            exportMenuRoot.render(
                <WashingExportMenu
                    excelBaseUrl={excelBaseUrl}
                    pdfBaseUrl={pdfBaseUrl}
                    defaultStart={defaultStart}
                    defaultEnd={defaultEnd}
                />
            );
            paginationRoots.push(exportMenuRoot);
        }

        const trashSwitcherAnchor = container.querySelector('#super-trash-switcher-anchor');
        if (trashSwitcherAnchor) {
            const trashRoot = createRoot(trashSwitcherAnchor);
            trashRoot.render(
                <BladeTrashTabSwitcher
                    module={trashSwitcherAnchor.getAttribute('data-module') || ''}
                    moduleLabel={trashSwitcherAnchor.getAttribute('data-module-label') || 'Data'}
                    activeLabel={trashSwitcherAnchor.getAttribute('data-active-label') || 'Data Aktif'}
                    activeIcon={trashSwitcherAnchor.getAttribute('data-active-icon') || 'fa-solid fa-table-list'}
                    activeTargetId={trashSwitcherAnchor.getAttribute('data-active-target') || ''}
                    csrfToken={trashSwitcherAnchor.getAttribute('data-csrf') || ''}
                />
            );
            paginationRoots.push(trashRoot);
        }

        container.addEventListener('click', handleLinkClick);

        return () => {
            container.removeEventListener('click', handleLinkClick);
            paginationRoots.forEach((root) => {
                try {
                    root.unmount();
                } catch (e) {
                    // ignore unmount errors on detached DOM
                }
            });
            document.querySelectorAll('script[data-react-mount="true"]').forEach((s) => s.remove());
            document.querySelectorAll('[data-detached-modal="true"]').forEach((el) => el.remove());
            document.documentElement.classList.remove('overflow-hidden');
            document.body.classList.remove('overflow-hidden');
            const mainEl = document.querySelector('main');
            if (mainEl) mainEl.classList.remove('overflow-hidden');
        };
    }, [html]);

    return <div ref={containerRef} className="react-page-mount w-100" />;
}
