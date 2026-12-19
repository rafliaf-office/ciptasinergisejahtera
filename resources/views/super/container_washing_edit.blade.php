@extends('layouts.super-main')
@section('title', $title ?? 'Edit Container Washing | Super Admin - Cipta Sinergi Sejahtera')

@section('super_content')
@php
    $selectedContainerId = old('container_id', $washing->container_id);
    $selectedPicId = old('pic_washing_id', $washing->pic_washing_id);
    $selectedTypeWashing = old('type_washing', strtolower((string) ($washing->type_washing ?? 'on chassis')));
    $selectedTypeCleaning = old('type_cleaning', strtolower((string) ($washing->type_cleaning ?? 'sapu')));
    $selectedWashingDate = old('washing_date', $washing->washing_date ? $washing->washing_date->format('Y-m-d\TH:i') : '');
@endphp

<div class="bs-stack-4 pb-3">

    {{-- Header Section --}}
    <div class="w-100 d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-4 bg-gradient-amber text-white d-flex align-items-center justify-content-center shadow shadow-amber-500/20 flex-shrink-0">
                <i class="fa-solid fa-pen-to-square fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-uppercase text-warning mb-1">
                    <span>Kontainer</span>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <a href="{{ route('super.container_washing') }}" class="text-body-secondary fw-normal">Container Washing</a>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <span class="text-body-secondary fw-normal">Edit #{{ $washing->container_washing_id }}</span>
                </div>
                <h1 class="fs-3 fw-bold text-body">Edit Container Washing #{{ $washing->container_washing_id }}</h1>
                <p class="fs-xs text-body-secondary mt-1">Perbarui riwayat pencucian atau pembersihan kontainer dari database.</p>
            </div>
        </div>

        <a href="{{ route('super.container_washing') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer flex-shrink-0">
            <i class="fa-solid fa-arrow-left fs-xs"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Validation Errors --}}
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger shadow-sm animate-in fade-in">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fw-bold flex-shrink-0 mt-1">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold fs-sm text-danger">Validasi Gagal:</h4>
                <ul class="fs-xs text-danger mt-1 bs-stack-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-danger p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-visible">
        <form id="form-edit-washing" method="POST" action="{{ route('super.container_washing_update', $washing->container_washing_id) }}" onsubmit="return validateEditWashingForm()">
            @csrf
            @method('PUT')

            <div class="px-3 py-3 border-bottom border-secondary-subtle rounded-top-4">
                <h2 class="fs-sm fw-bold text-body">Form Edit Container Washing &amp; Cleaning</h2>
                <p class="fs-2xs text-body-secondary mt-1">ID #{{ $washing->container_washing_id }} &bull; {{ $washing->container?->container_number ?? ('Container #' . $washing->container_id) }}</p>
            </div>

            <div class="p-3 bs-stack-4">
                {{-- Tanggal & Waktu Washing (Full Width, Paling Atas) --}}
                <div class="w-100">
                    <label for="edit-washing-date" class="d-block fs-xs fw-bold text-body mb-2">Tanggal &amp; Waktu Washing *</label>
                    <input
                        type="datetime-local"
                        id="edit-washing-date"
                        name="washing_date"
                        value="{{ $selectedWashingDate }}"
                        required
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-semibold text-body"
                    >
                </div>

                {{-- Autofill Container Number (Full Width) --}}
                <div class="position-relative w-100">
                    <label for="edit-container-search" class="d-block fs-xs fw-bold text-body mb-2">Container Number *</label>
                    <input type="hidden" id="edit-container-id" name="container_id" value="{{ $selectedContainerId }}" required>
                    <div class="position-relative">
                        <i class="fa-solid fa-box position-absolute left-3.5 top-1/2 fs-xs text-body-secondary"></i>
                        <input
                            type="text"
                            id="edit-container-search"
                            autocomplete="off"
                            placeholder="Ketik / pilih nomor kontainer..."
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace fw-semibold text-body"
                        >
                        <i class="fa-solid fa-chevron-down position-absolute right-3 top-1/2 fs-xs text-body-secondary pe-none"></i>
                    </div>
                    <div id="edit-container-dropdown" class="d-none position-absolute start-0 end-0 mt-1 max-h-60 overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-50 bs-divide-y"></div>
                    <p id="edit-container-selected-info" class="d-none mt-2 fs-2xs fw-semibold text-success surface-soft-emerald border border-success-subtle px-2 py-1 rounded-3"></p>
                </div>

                {{-- Autofill User Washing / PIC (Full Width) --}}
                <div class="position-relative w-100">
                    <label for="edit-pic-search" class="d-block fs-xs fw-bold text-body mb-2">PIC Team Washing (User Washing) *</label>
                    <input type="hidden" id="edit-pic-id" name="pic_washing_id" value="{{ $selectedPicId }}" required>
                    <div class="position-relative">
                        <i class="fa-solid fa-user-check position-absolute left-3.5 top-1/2 fs-xs text-body-secondary"></i>
                        <input
                            type="text"
                            id="edit-pic-search"
                            autocomplete="off"
                            placeholder="Ketik / pilih nama anggota team washing..."
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-medium text-body"
                        >
                        <i class="fa-solid fa-chevron-down position-absolute right-3 top-1/2 fs-xs text-body-secondary pe-none"></i>
                    </div>
                    <div id="edit-pic-dropdown" class="d-none position-absolute start-0 end-0 mt-1 max-h-60 overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-50 bs-divide-y"></div>
                    <p id="edit-pic-selected-info" class="d-none mt-2 fs-2xs fw-semibold text-success surface-soft-emerald border border-success-subtle px-2 py-1 rounded-3"></p>
                </div>

                <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                    <div>
                        <label for="edit-type-washing" class="d-block fs-xs fw-bold text-body mb-2">Tipe Washing *</label>
                        <select id="edit-type-washing" name="type_washing" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-semibold text-body cursor-pointer">
                            <option value="on chassis" {{ $selectedTypeWashing === 'on chassis' ? 'selected' : '' }}>On Chassis</option>
                            <option value="on container yard" {{ $selectedTypeWashing === 'on container yard' ? 'selected' : '' }}>On Container Yard</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit-type-cleaning" class="d-block fs-xs fw-bold text-body mb-2">Tipe Cleaning *</label>
                        <select id="edit-type-cleaning" name="type_cleaning" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-semibold text-body cursor-pointer">
                            <option value="sapu" {{ $selectedTypeCleaning === 'sapu' ? 'selected' : '' }}>Sapu</option>
                            <option value="cuci" {{ $selectedTypeCleaning === 'cuci' ? 'selected' : '' }}>Cuci</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-end gap-2 rounded-bottom-4">
                <a href="{{ route('super.container_washing') }}" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                    Batal
                </a>
                <button type="submit" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 rounded-3 btn-amber text-white fs-xs fw-bold shadow-sm cursor-pointer">
                    <i class="fa-solid fa-floppy-disk fs-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    const dbContainers = @json($containerOptions);
    const dbUserWashings = @json($picOptions);

    function escapeHtmlStr(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function initSearchableAutofill(config) {
        const inputEl = document.getElementById(config.inputId);
        const hiddenEl = document.getElementById(config.hiddenId);
        const dropdownEl = document.getElementById(config.dropdownId);
        const infoEl = document.getElementById(config.infoId);
        if (!inputEl || !hiddenEl || !dropdownEl) return null;

        function setSelected(item) {
            if (!item) {
                hiddenEl.value = '';
                if (infoEl) {
                    infoEl.classList.add('d-none');
                    infoEl.innerText = '';
                }
                return;
            }
            hiddenEl.value = String(item[config.idKey]);
            inputEl.value = String(item[config.labelKey]);
            if (infoEl) {
                infoEl.innerText = config.formatInfo(item);
                infoEl.classList.remove('d-none');
            }
            dropdownEl.classList.add('d-none');
        }

        function renderOptions(query) {
            const q = String(query || '').trim().toLowerCase();
            const matches = config.items.filter((item) => {
                if (!q) return true;
                return config.searchText(item).toLowerCase().includes(q);
            }).slice(0, 40);

            dropdownEl.innerHTML = '';
            if (matches.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'px-3 py-2 fs-xs text-body-secondary text-center';
                empty.innerText = config.emptyText;
                dropdownEl.appendChild(empty);
            } else {
                matches.forEach((item) => {
                    const row = document.createElement('button');
                    row.type = 'button';
                    row.className = 'w-100 text-start px-3 py-2 d-flex align-items-center justify-content-between gap-2 cursor-pointer';
                    row.innerHTML = config.renderOption(item);
                    row.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        setSelected(item);
                    });
                    dropdownEl.appendChild(row);
                });
            }
            dropdownEl.classList.remove('d-none');
        }

        inputEl.addEventListener('focus', () => renderOptions(inputEl.value));
        inputEl.addEventListener('input', () => {
            const exact = config.items.find((item) => String(item[config.labelKey]).toLowerCase() === inputEl.value.trim().toLowerCase());
            if (exact) {
                hiddenEl.value = String(exact[config.idKey]);
                if (infoEl) {
                    infoEl.innerText = config.formatInfo(exact);
                    infoEl.classList.remove('d-none');
                }
            } else {
                hiddenEl.value = '';
                if (infoEl) infoEl.classList.add('d-none');
            }
            renderOptions(inputEl.value);
        });
        inputEl.addEventListener('blur', () => {
            setTimeout(() => dropdownEl.classList.add('d-none'), 150);
        });

        return { setSelected };
    }

    const editContainerCtrl = initSearchableAutofill({
        items: dbContainers,
        idKey: 'container_id',
        labelKey: 'container_number',
        emptyText: 'Nomor kontainer tidak ditemukan di database.',
        searchText: (c) => `${c.container_number} ${c.size} ${c.customer}`,
        formatInfo: (c) => `Terpilih: ${c.container_number} • ${c.size} • ${c.customer}`,
        renderOption: (c) => `
            <div>
                <div class="font-monospace fw-bold fs-xs text-body">${escapeHtmlStr(c.container_number)}</div>
                <div class="fs-2xs text-body-secondary">${escapeHtmlStr(c.customer)}</div>
            </div>
            <span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo">${escapeHtmlStr(c.size)}</span>
        `,
        inputId: 'edit-container-search',
        hiddenId: 'edit-container-id',
        dropdownId: 'edit-container-dropdown',
        infoId: 'edit-container-selected-info',
    });

    const editPicCtrl = initSearchableAutofill({
        items: dbUserWashings,
        idKey: 'user_washing_id',
        labelKey: 'name',
        emptyText: 'Belum ada anggota di Daftar Team Washing.',
        searchText: (p) => `${p.name} ${p.email} ${p.user_washing_id}`,
        formatInfo: (p) => `PIC Terpilih: ${p.name} (${p.email})`,
        renderOption: (p) => `
            <div>
                <div class="fw-bold fs-xs text-body">${escapeHtmlStr(p.name)}</div>
                <div class="fs-2xs text-body-secondary">${escapeHtmlStr(p.email)}</div>
            </div>
            <span class="px-2 py-1 rounded-2 fs-2xs font-monospace fw-bold surface-soft-cyan text-info">#${p.user_washing_id}</span>
        `,
        inputId: 'edit-pic-search',
        hiddenId: 'edit-pic-id',
        dropdownId: 'edit-pic-dropdown',
        infoId: 'edit-pic-selected-info',
    });

    function validateEditWashingForm() {
        const cId = document.getElementById('edit-container-id')?.value;
        const pId = document.getElementById('edit-pic-id')?.value;
        if (!cId) {
            alert('Silakan pilih Nomor Kontainer dari daftar autofill.');
            document.getElementById('edit-container-search')?.focus();
            return false;
        }
        if (!pId) {
            alert('Silakan pilih PIC User Washing dari daftar autofill.');
            document.getElementById('edit-pic-search')?.focus();
            return false;
        }
        return true;
    }

    function getCurrentLocalDateTime() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const currentContainerId = document.getElementById('edit-container-id')?.value;
        if (currentContainerId && editContainerCtrl) {
            const foundC = dbContainers.find((c) => Number(c.container_id) === Number(currentContainerId));
            if (foundC) editContainerCtrl.setSelected(foundC);
        }

        const currentPicId = document.getElementById('edit-pic-id')?.value;
        if (currentPicId && editPicCtrl) {
            const foundP = dbUserWashings.find((p) => Number(p.user_washing_id) === Number(currentPicId));
            if (foundP) editPicCtrl.setSelected(foundP);
        }

        const dtInput = document.getElementById('edit-washing-date');
        if (dtInput && !dtInput.value) {
            dtInput.value = getCurrentLocalDateTime();
        }
    });
</script>
@endsection
