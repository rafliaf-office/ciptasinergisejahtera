import * as bootstrap from 'bootstrap';

if (typeof window !== 'undefined') {
    window.bootstrap = bootstrap;

    // Global modal scroll lock without altering html/body overflow (prevents page scroll-to-top jump)
    if (!window.__depoModalScrollLock) {
        window.__depoModalScrollLock = true;
        const MODAL_SELECTOR = [
            '.app-modal-backdrop:not(.d-none):not(.hidden)',
            '.bs-modal-backdrop:not(.d-none):not(.hidden)',
            '.modal.show',
            '[role="dialog"]:not(.d-none):not(.hidden):not(.toast)',
            '[aria-modal="true"]:not(.d-none):not(.hidden)',
            '.position-fixed.inset-0[id*="modal" i]:not(.d-none):not(.hidden)',
            '.position-fixed.inset-0.z-50:not(.d-none):not(.hidden)',
        ].join(',');

        const getActiveModal = () => {
            const list = document.querySelectorAll(MODAL_SELECTOR);
            for (let i = list.length - 1; i >= 0; i--) {
                const el = list[i];
                if (!el || el.classList.contains('d-none') || el.classList.contains('hidden')) {
                    continue;
                }
                if (el.style && el.style.display === 'none') {
                    continue;
                }
                const cs = getComputedStyle(el);
                if (
                    cs.display !== 'none' &&
                    cs.visibility !== 'hidden' &&
                    cs.opacity !== '0' &&
                    cs.position === 'fixed'
                ) {
                    return el;
                }
            }
            return null;
        };

        const isScrollableElement = (el) => {
            if (!el || el === document.body || el === document.documentElement) return false;
            const overflowY = getComputedStyle(el).overflowY;
            return (overflowY === 'auto' || overflowY === 'scroll') && el.scrollHeight > el.clientHeight + 1;
        };

        const canScrollInDirection = (el, deltaY) => {
            if (!isScrollableElement(el)) return false;
            if (deltaY < 0 && el.scrollTop > 0) return true;
            if (deltaY > 0 && el.scrollTop + el.clientHeight < el.scrollHeight - 1) return true;
            return false;
        };

        window.addEventListener('wheel', (e) => {
            const activeModal = getActiveModal();
            if (!activeModal) return;
            let node = e.target instanceof Element ? e.target : null;
            while (node && node !== activeModal.parentElement) {
                if (canScrollInDirection(node, e.deltaY)) return;
                node = node.parentElement;
            }
            e.preventDefault();
        }, { passive: false });

        window.addEventListener('touchmove', (e) => {
            const activeModal = getActiveModal();
            if (!activeModal) return;
            let node = e.target instanceof Element ? e.target : null;
            while (node && node !== activeModal.parentElement) {
                if (isScrollableElement(node)) return;
                node = node.parentElement;
            }
            e.preventDefault();
        }, { passive: false });
    }
}
