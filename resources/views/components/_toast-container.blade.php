@php
    $resolveBladeToastDelay = function (?string $message, string $type = 'success', bool $hasAction = false): int {
        $text = (string) ($message ?? '');
        if (preg_match('/\b(diperbarui|diupdate|diubah|diedit|update|updated|edit|edited|ubah|perbarui|dihapus|hapus|delete|deleted|remove|removed|dibatalkan|diaktifkan|dinonaktifkan|disinkronkan|dipindahkan|toggle)\b/i', $text)) {
            return 3600000; // 1 jam (edit & delete)
        }
        if (preg_match('/\b(ditambahkan|dibuat|disimpan|tercatat|create|created|tambah|baru|terdaftar|registrasi|diimpor|import|receiving|delivery|gate-in|gate-out)\b/i', $text) || $hasAction) {
            return 600000; // 10 menit (create)
        }
        return match ($type) {
            'error' => 6500,
            'warning' => 6000,
            default => 5000,
        };
    };
@endphp

<div id="bs5-toast-container" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1120;" aria-live="polite" aria-atomic="true">
    @if(session('success'))
        @php
            $hasAction = (bool) (session('edit_container_url') || session('eir_delivery_id'));
            $successDelay = $resolveBladeToastDelay(session('success'), 'success', $hasAction);
        @endphp
        <div class="toast bs5-app-toast border shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="{{ $successDelay }}" data-bs-autohide="true">
            <div class="toast-header">
                <span class="rounded-2 me-2 d-inline-flex align-items-center justify-content-center bg-success text-white flex-shrink-0" style="width: 1.35rem; height: 1.35rem;">
                    <i class="fa-solid fa-check fs-2xs" aria-hidden="true"></i>
                </span>
                <strong class="me-auto text-success">Berhasil</strong>
                <small class="text-body-secondary">Baru saja</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body fs-xs">
                <div>{{ session('success') }}</div>
                @if(session('edit_container_url'))
                    <div class="mt-2 pt-2 border-top">
                        <a href="{{ session('edit_container_url') }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 fs-2xs fw-semibold">
                            <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                            <span>Input Posisi Yard {{ session('edit_container_number') }}</span>
                        </a>
                    </div>
                @endif
                @if(session('eir_delivery_id'))
                    <div class="mt-2 pt-2 border-top d-flex flex-wrap gap-1">
                        <button type="button" onclick="window.openFilePreview && window.openFilePreview({ url: '/super/container/delivery/{{ session('eir_delivery_id') }}/pdf?inline=1', downloadUrl: '/super/container/delivery/{{ session('eir_delivery_id') }}/pdf', title: 'Preview EIR Delivery', isPdf: true })" class="btn btn-indigo btn-sm fs-2xs fw-semibold cursor-pointer">
                            <i class="fa-solid fa-eye me-1" aria-hidden="true"></i>Preview EIR
                        </button>
                        <a href="/super/container/delivery/{{ session('eir_delivery_id') }}/pdf" class="btn btn-danger btn-sm fs-2xs fw-semibold">
                            <i class="fa-solid fa-file-pdf me-1" aria-hidden="true"></i>Export PDF
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if(session('error'))
        @php
            $errorDelay = $resolveBladeToastDelay(session('error'), 'error');
        @endphp
        <div class="toast bs5-app-toast border shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="{{ $errorDelay }}" data-bs-autohide="true">
            <div class="toast-header">
                <span class="rounded-2 me-2 d-inline-flex align-items-center justify-content-center bg-danger text-white flex-shrink-0" style="width: 1.35rem; height: 1.35rem;">
                    <i class="fa-solid fa-xmark fs-2xs" aria-hidden="true"></i>
                </span>
                <strong class="me-auto text-danger">Gagal</strong>
                <small class="text-body-secondary">Baru saja</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body fs-xs">
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if(session('warning'))
        @php
            $warningDelay = $resolveBladeToastDelay(session('warning'), 'warning');
        @endphp
        <div class="toast bs5-app-toast border shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="{{ $warningDelay }}" data-bs-autohide="true">
            <div class="toast-header">
                <span class="rounded-2 me-2 d-inline-flex align-items-center justify-content-center bg-warning text-dark flex-shrink-0" style="width: 1.35rem; height: 1.35rem;">
                    <i class="fa-solid fa-exclamation fs-2xs" aria-hidden="true"></i>
                </span>
                <strong class="me-auto text-warning">Peringatan</strong>
                <small class="text-body-secondary">Baru saja</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body fs-xs">
                {{ session('warning') }}
            </div>
        </div>
    @endif

    @if(session('info'))
        @php
            $infoDelay = $resolveBladeToastDelay(session('info'), 'info');
        @endphp
        <div class="toast bs5-app-toast border shadow-lg" role="alert" aria-live="polite" aria-atomic="true" data-bs-delay="{{ $infoDelay }}" data-bs-autohide="true">
            <div class="toast-header">
                <span class="rounded-2 me-2 d-inline-flex align-items-center justify-content-center bg-info text-white flex-shrink-0" style="width: 1.35rem; height: 1.35rem;">
                    <i class="fa-solid fa-info fs-2xs" aria-hidden="true"></i>
                </span>
                <strong class="me-auto text-info">Informasi</strong>
                <small class="text-body-secondary">Baru saja</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body fs-xs">
                {{ session('info') }}
            </div>
        </div>
    @endif
</div>

<script>
    (function () {
        const TOAST_DURATION_EDIT_DELETE_MS = 60 * 60 * 1000; // 1 jam
        const TOAST_DURATION_CREATE_MS = 10 * 60 * 1000;      // 10 menit
        const EDIT_DELETE_REGEX = /\b(diperbarui|diupdate|diubah|diedit|update|updated|edit|edited|ubah|perbarui|dihapus|hapus|delete|deleted|remove|removed|dibatalkan|diaktifkan|dinonaktifkan|disinkronkan|dipindahkan|toggle)\b/i;
        const CREATE_REGEX = /\b(ditambahkan|dibuat|disimpan|tercatat|create|created|tambah|baru|terdaftar|registrasi|diimpor|import|receiving|delivery|gate-in|gate-out)\b/i;

        function resolveToastDelay(title, message, type, explicitDelay, action) {
            if (typeof explicitDelay === 'number' && explicitDelay > 0) {
                return explicitDelay;
            }
            const act = String(action || '').toLowerCase();
            if (act === 'edit' || act === 'update' || act === 'delete') return TOAST_DURATION_EDIT_DELETE_MS;
            if (act === 'create') return TOAST_DURATION_CREATE_MS;

            const combined = `${title || ''} ${message || ''}`;
            if (EDIT_DELETE_REGEX.test(combined)) return TOAST_DURATION_EDIT_DELETE_MS;
            if (CREATE_REGEX.test(combined)) return TOAST_DURATION_CREATE_MS;

            if (type === 'error' || type === 'danger') return 6500;
            if (type === 'warning') return 6000;
            return 5000;
        }

        function initBootstrapToastEl(el) {
            if (!el || el.dataset.toastInitialized) return;
            el.dataset.toastInitialized = '1';

            if (window.bootstrap && window.bootstrap.Toast) {
                const instance = window.bootstrap.Toast.getOrCreateInstance(el);
                instance.show();
                el.addEventListener('hidden.bs.toast', () => {
                    if (el.dataset.dynamicToast === '1') el.remove();
                });
            } else {
                el.classList.add('show');
                const delay = parseInt(el.getAttribute('data-bs-delay') || '5000', 10) || 5000;
                const closeBtn = el.querySelector('[data-bs-dismiss="toast"]');
                let timerId = null;
                const hide = () => {
                    if (timerId) clearTimeout(timerId);
                    el.classList.remove('show');
                    if (el.dataset.dynamicToast === '1') el.remove();
                };
                if (closeBtn) closeBtn.addEventListener('click', hide);
                timerId = setTimeout(hide, delay);
            }
        }

        function escapeToastHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        window.showAppToast = function (title, message, type = 'success', delay = null, action = null) {
            const container = document.getElementById('bs5-toast-container');
            if (!container) return;

            const resolvedDelay = resolveToastDelay(title, message, type, delay, action);

            const toneMap = {
                success: { bg: 'bg-success text-white', text: 'text-success', icon: 'fa-check' },
                error:   { bg: 'bg-danger text-white', text: 'text-danger', icon: 'fa-xmark' },
                danger:  { bg: 'bg-danger text-white', text: 'text-danger', icon: 'fa-xmark' },
                warning: { bg: 'bg-warning text-dark', text: 'text-warning', icon: 'fa-exclamation' },
                info:    { bg: 'bg-info text-white', text: 'text-info', icon: 'fa-info' },
            };
            const tone = toneMap[type] || toneMap.success;

            const toastEl = document.createElement('div');
            toastEl.className = 'toast bs5-app-toast border shadow-lg';
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');
            toastEl.setAttribute('data-bs-delay', String(resolvedDelay));
            toastEl.setAttribute('data-bs-autohide', 'true');
            toastEl.dataset.dynamicToast = '1';

            toastEl.innerHTML = `
                <div class="toast-header">
                    <span class="rounded-2 me-2 d-inline-flex align-items-center justify-content-center ${tone.bg} flex-shrink-0" style="width: 1.35rem; height: 1.35rem;">
                        <i class="fa-solid ${tone.icon} fs-2xs" aria-hidden="true"></i>
                    </span>
                    <strong class="me-auto ${tone.text}">${escapeToastHtml(title || 'Notifikasi')}</strong>
                    <small class="text-body-secondary">Baru saja</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body fs-xs">${escapeToastHtml(message)}</div>
            `;

            container.appendChild(toastEl);
            initBootstrapToastEl(toastEl);
        };

        // Backward-compatible alias for Blade pages calling showToast(title, message, isError)
        window.showToast = function (title, message, isError = false, delay = null, action = null) {
            window.showAppToast(title, message, isError ? 'error' : 'success', delay, action);
        };

        // Route semua browser alert() ke Toast global yang sudah dikonfigurasi
        if (!window.__nativeAlert) {
            window.__nativeAlert = window.alert.bind(window);
        }
        window.alert = function (msg) {
            const text = String(msg ?? '').trim();
            if (!text) return;
            const isError = /\b(gagal|error|salah|tidak valid|tidak ditemukan|tidak boleh|terlalu besar|tidak didukung)\b/i.test(text);
            const isWarning = /\b(harap|silakan|minimal|wajib|pilih|belum|peringatan|centang)\b/i.test(text);
            const type = isError ? 'error' : (isWarning ? 'warning' : 'success');
            const title = isError ? 'Gagal' : (isWarning ? 'Peringatan' : 'Berhasil');
            window.showAppToast(title, text, type);
        };

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('#bs5-toast-container .bs5-app-toast').forEach(initBootstrapToastEl);
        });
    })();
</script>
