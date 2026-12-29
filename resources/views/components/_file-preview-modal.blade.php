<div id="global-file-preview-modal" role="dialog" aria-modal="true" class="d-none position-fixed inset-0 z-top app-modal-backdrop backdrop-blur-xs p-2 p-sm-4 d-flex align-items-center justify-content-center" onclick="if(event.target === this) window.closeFilePreview()">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg w-100 max-w-5xl overflow-hidden d-flex flex-column" style="max-height: 92vh;">
        <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2 flex-shrink-0">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <span id="gfp-icon-wrap" class="w-8 h-8 rounded-2 d-inline-flex align-items-center justify-content-center flex-shrink-0 surface-soft-indigo text-indigo">
                    <i id="gfp-icon" class="fa-solid fa-image fs-xs"></i>
                </span>
                <div class="min-w-0">
                    <div id="gfp-title" class="fs-xs fw-bold text-body text-truncate">Preview File</div>
                    <div id="gfp-subtitle" class="fs-2xs text-body-secondary">Preview</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a id="gfp-download-btn" href="#" download class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 btn-indigo text-white fs-2xs fw-semibold">
                    <i class="fa-solid fa-download"></i>
                    <span class="d-none d-sm-inline">Unduh</span>
                </a>
                <button type="button" onclick="window.closeFilePreview()" class="w-8 h-8 rounded-2 bg-body border border-secondary-subtle d-inline-flex align-items-center justify-content-center text-body-secondary cursor-pointer" aria-label="Tutup preview">
                    <i class="fa-solid fa-xmark fs-sm"></i>
                </button>
            </div>
        </div>
        <div id="gfp-body" class="flex-grow-1 overflow-auto bg-body-tertiary d-flex align-items-center justify-content-center p-2 p-sm-3" style="min-height: 60vh;"></div>
    </div>
</div>

<script>
    (function () {
        function isPdfUrl(url, explicit) {
            if (typeof explicit === 'boolean') return explicit;
            const clean = String(url || '').split('?')[0].toLowerCase();
            return clean.endsWith('.pdf') || /\/pdf(\/|$|\?)/i.test(String(url || ''));
        }

        function escapeAttr(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        window.openFilePreview = function (opts) {
            if (!opts || !opts.url) return;
            const modal = document.getElementById('global-file-preview-modal');
            const body = document.getElementById('gfp-body');
            const titleEl = document.getElementById('gfp-title');
            const subEl = document.getElementById('gfp-subtitle');
            const iconWrap = document.getElementById('gfp-icon-wrap');
            const icon = document.getElementById('gfp-icon');
            const dlBtn = document.getElementById('gfp-download-btn');
            if (!modal || !body) return;

            const isPdf = isPdfUrl(opts.url, opts.isPdf);
            const title = opts.title || 'Preview File';

            if (titleEl) titleEl.textContent = title;
            if (subEl) subEl.textContent = isPdf ? 'Preview Dokumen PDF' : 'Preview Gambar';
            if (dlBtn) dlBtn.href = opts.downloadUrl || opts.url;
            if (iconWrap && icon) {
                iconWrap.className = 'w-8 h-8 rounded-2 d-inline-flex align-items-center justify-content-center flex-shrink-0 ' + (isPdf ? 'surface-soft-rose text-danger' : 'surface-soft-indigo text-indigo');
                icon.className = 'fa-solid ' + (isPdf ? 'fa-file-pdf' : 'fa-image') + ' fs-xs';
            }

            if (isPdf) {
                body.innerHTML = `<iframe src="${escapeAttr(opts.url)}" title="${escapeAttr(title)}" class="w-100 rounded-3 border border-secondary-subtle bg-white" style="height: 75vh; min-height: 460px;"></iframe>`;
            } else {
                body.innerHTML = `<img src="${escapeAttr(opts.url)}" alt="${escapeAttr(title)}" class="rounded-3 shadow-sm object-contain" style="max-height: 75vh; max-width: 100%;" />`;
            }

            modal.classList.remove('d-none');
        };

        window.closeFilePreview = function () {
            const modal = document.getElementById('global-file-preview-modal');
            const body = document.getElementById('gfp-body');
            if (modal) modal.classList.add('d-none');
            if (body) body.innerHTML = '';
        };

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') window.closeFilePreview();
        });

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
            ].join(',');

            const getActiveModal = () => {
                const list = document.querySelectorAll(MODAL_SELECTOR);
                for (let i = list.length - 1; i >= 0; i--) {
                    const el = list[i];
                    if (el && !el.classList.contains('d-none') && !el.classList.contains('hidden')) {
                        return el;
                    }
                }
                return null;
            };

            const canScrollInDirection = (el, deltaY) => {
                if (!el || el === document.body || el === document.documentElement) return false;
                const overflowY = getComputedStyle(el).overflowY;
                if ((overflowY === 'auto' || overflowY === 'scroll') && el.scrollHeight > el.clientHeight + 1) {
                    if (deltaY < 0 && el.scrollTop > 0) return true;
                    if (deltaY > 0 && el.scrollTop + el.clientHeight < el.scrollHeight - 1) return true;
                }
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
        }
    })();
</script>
