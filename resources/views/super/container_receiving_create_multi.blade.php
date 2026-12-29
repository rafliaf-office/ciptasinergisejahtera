@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $nowHour = (int)date('H');
    $currentShift = ($nowHour >= 8 && $nowHour < 16) ? 'Shift 1' : (($nowHour >= 16 && $nowHour < 24) ? 'Shift 2' : 'Shift 3');
    $defaultTanggal = ($currentShift === 'Shift 3') ? date('Y-m-d', strtotime('-1 day')) : date('Y-m-d');

    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $defaultBack = route('super.container_receiving');

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif ($previousUrl && $previousUrl !== $currentUrl && !str_contains($previousUrl, '/create') && !str_contains($previousUrl, '/receiving/store')) {
        $backUrl = $previousUrl;
    } else {
        $backUrl = $defaultBack;
    }
@endphp
<div class="bs-stack-4 pb-3">

    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger shadow-sm">
        <div class="d-flex align-items-start gap-3">
            <div class="w-8 h-8 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fw-bold flex-shrink-0 mt-1">
                <i class="fa-solid fa-circle-exclamation fs-6"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold fs-sm text-danger">Validasi Form:</h4>
                <ul class="fs-xs text-danger mt-1 bs-stack-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- 1. Breadcrumb & Back Navigation -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary text-uppercase">
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('super.container_receiving') }}" class="">Receiving (Gate In)</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-indigo">Multi-Select Kontainer</span>
            </div>
            <h1 class="fs-3 fw-bold text-body mt-1">Form Receiving Multi-Select Kontainer (Gate In)</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.container_receiving_create') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                <i class="fa-solid fa-box"></i> Mode Single Kontainer
            </button>
            <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-xmark text-body-secondary"></i>
                <span>Batal</span>
            </button>
        </div>
    </div>

    <!-- 2. Form Card -->
    <div class="bg-body rounded-4 shadow-sm border border-secondary-subtle overflow-hidden">
        <!-- Form Header Banner -->
        <div class="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white fs-5">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div>
                    <h2 class="fw-bold fs-6">Penerimaan Multi-Kontainer Masuk Depo (Dari Data Master container_id)</h2>
                    <p class="fs-xs text-indigo">Spesifikasi kontainer (Customer, Size, Status, Grade, Tonase, Kategori &amp; Ownership) diambil otomatis dari <code>container_id</code> yang dipilih.</p>
                </div>
            </div>
            <span id="header-shift-badge" class="d-none d-sm-inline-flex align-items-center gap-2 px-3 py-1 rounded-2 fs-xs fw-semibold bg-body text-white backdrop-blur-xs">
                <span class="w-1.5 h-1.5 rounded-pill bg-emerald-400 animate-pulse"></span>
                <span id="header-shift-text">Shift Operasional: {{ $currentShift }} (Aktif)</span>
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.container_receiving_store_multi') }}" method="POST" class="p-3 p-sm-5 bs-stack-5" id="receiving-multi-create-form">
            @csrf
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- Section 1: Informasi Waktu & Shift -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">1</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Waktu Penerimaan &amp; Shift Kerja</h3>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="rec-tanggal" class="d-block fs-xs fw-bold text-body-secondary">
                                Tanggal Masuk (Gate-In) <span class="text-danger">*</span>
                            </label>
                            <span id="rec-tanggal-shift-badge" class="{{ $currentShift === 'Shift 3' ? 'd-inline-flex' : 'd-none' }} align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                <i class="fa-solid fa-moon fs-2xs"></i> Shift 3 (H-1)
                            </span>
                        </div>
                        <input type="date" id="rec-tanggal" name="tanggal" required value="{{ old('tanggal', $defaultTanggal) }}"
                            class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                        <p class="fs-2xs mt-1 d-flex align-items-center justify-content-between" id="rec-tanggal-shift-hint">
                            @if($currentShift === 'Shift 3')
                                <span class="text-warning fw-semibold"><i class="fa-solid fa-moon me-1"></i>Shift 3: Hari kemarin ({{ date('d/m/Y', strtotime('-1 day')) }}).</span>
                                <span class="text-body-secondary">Penagihan: Hari ini ({{ date('d/m/Y') }})</span>
                            @else
                                <span class="text-body-secondary">Operasional &amp; penagihan terhitung tanggal hari ini.</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="rec-jam" class="d-block fs-xs fw-bold text-body-secondary">
                                Jam Masuk <span class="text-danger">*</span>
                            </label>
                            <span id="rec-jam-badge" class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border border-success-subtle" title="Waktu berjalan secara real-time">
                                <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                                <span id="rec-jam-badge-text">Realtime Live</span>
                            </span>
                        </div>
                        <div class="position-relative">
                            <input type="text" id="rec-jam" name="jam_in" required value="{{ date('H:i:s') }} WIB"
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-primary">
                                <i class="fa-regular fa-clock fs-xs"></i>
                            </div>
                            <button type="button" id="btn-sync-realtime-jam" class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center fs-xs fw-semibold text-primary cursor-pointer" title="Sinkronkan kembali ke waktu realtime">
                                <i class="fa-solid fa-rotate me-1 fs-2xs"></i> Live
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="rec-shift" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Shift Operasional <span class="text-danger">*</span>
                        </label>
                        <select id="rec-shift" name="shift" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="Shift 1" {{ old('shift', $currentShift) == 'Shift 1' ? 'selected' : '' }}>Shift 1 (07:31 - 16:00)</option>
                            <option value="Shift 2" {{ old('shift', $currentShift) == 'Shift 2' ? 'selected' : '' }}>Shift 2 (16:00 - 24:00)</option>
                            <option value="Shift 3" {{ old('shift', $currentShift) == 'Shift 3' ? 'selected' : '' }}>Shift 3 (00:00 - 07:30)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Pilih Multi-Kontainer (container_id) & Kapal/Vessel -->
            <div class="bs-stack-4">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">2</div>
                        <h3 class="fs-sm fw-bold text-body text-uppercase">Pilih Nomor Kontainer (Multi-Select dari Master container_id)</h3>
                    </div>
                    <span id="multi-selected-badge" class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                        0 Kontainer Dipilih
                    </span>
                </div>

                <!-- Multi-Select Nomor Kontainer (Full Width) -->
                <div class="bs-stack-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="rec-container-num" class="d-block fs-xs fw-bold text-body-secondary">
                                Nomor Kontainer (Multi-Select &amp; Autofill dari Tabel <code>container</code>) <span class="text-danger">*</span>
                            </label>
                            <span class="fs-2xs text-indigo fw-semibold cursor-pointer" onclick="document.getElementById('rec-container-num').focus()">Klik untuk memilih beberapa kontainer sekaligus</span>
                        </div>

                        <div class="position-relative" id="container-search-wrapper">
                            <input type="text" id="rec-container-num" autocomplete="off"
                                placeholder="Ketik / cari nomor kontainer, customer, atau ukuran (contoh: ICCU8849201)..."
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase fw-bold text-body placeholder-gray-400">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-boxes-stacked fs-xs"></i>
                            </div>
                            <button type="button" id="toggle-container-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka / Tutup Daftar Kontainer">
                                <i class="fa-solid fa-chevron-down fs-xs" id="container-dropdown-icon"></i>
                            </button>

                            <!-- Dropdown Multi-Select Realtime Filter List -->
                            <div id="rec-container-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-72 overflow-y-auto z-50 bs-divide-y">
                                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2 fs-2xs text-body-secondary sticky-top top-0 z-10">
                                    <span id="container-match-count" class="fw-medium">Memuat kontainer...</span>
                                    <div class="d-flex align-items-center gap-3">
                                        <button type="button" id="btn-select-all-filtered" class="text-indigo fw-bold cursor-pointer">
                                            + Pilih Semua Hasil
                                        </button>
                                        <button type="button" onclick="document.getElementById('rec-container-dropdown').classList.add('d-none')" class="text-body-secondary fw-semibold cursor-pointer">
                                            Selesai
                                        </button>
                                    </div>
                                </div>
                                <div id="container-options-list" class="py-1"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Kontainer Terpilih beserta Data Spesifikasi Otomatis dari container_id -->
                    <div class="rounded-3 border border-secondary-subtle bg-body-tertiary p-3 bs-stack-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="fs-xs fw-bold text-body">Daftar Kontainer Terpilih (<span id="selected-containers-count">0</span> unit)</span>
                                <p class="fs-2xs text-body-secondary">Customer, Size, Status, Grade, Kategori &amp; Ownership otomatis mengikuti masing-masing <code>container_id</code>.</p>
                            </div>
                            <button type="button" id="btn-clear-selected-containers" class="d-none fs-xs fw-bold text-danger cursor-pointer">
                                <i class="fa-solid fa-trash-can me-1 fs-2xs"></i>Hapus Semua
                            </button>
                        </div>
                        <div id="selected-containers-list" class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-2">
                            <p id="selected-containers-empty" class="bs-col-span-full fs-xs text-body-secondary fst-italic">Belum ada kontainer dipilih. Klik input pencarian di atas untuk memilih satu atau beberapa kontainer dari database.</p>
                        </div>
                        <div id="selected-containers-hidden-inputs"></div>
                    </div>
                </div>

                <!-- Kolom Nama Kapal & Voyage (Vessel) -->
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="rec-vessel" class="d-block fs-xs fw-bold text-body-secondary">
                            Nama Kapal &amp; Voyage (Vessel)
                        </label>
                        <span id="rec-vessel-badge" class="d-none fs-2xs fw-semibold px-2 py-1 rounded-pill"></span>
                    </div>
                    <div class="position-relative" id="rec-vessel-search-wrapper">
                        <input type="text" id="rec-vessel" name="vessel" autocomplete="off"
                            placeholder="Contoh: MV Meratus Jayapura V.2608 (Opsional)" value="{{ old('vessel') }}"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium placeholder-gray-400">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i class="fa-solid fa-ship fs-xs" id="rec-vessel-icon"></i>
                        </div>
                        <button type="button" id="toggle-rec-vessel-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka daftar kapal terdaftar dari tabel container_lolo">
                            <i class="fa-solid fa-chevron-down fs-xs" id="rec-vessel-dropdown-icon"></i>
                        </button>

                        <div id="rec-vessel-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span id="rec-vessel-match-count" class="fw-medium">Kapal dari tabel container_lolo</span>
                                <span class="text-primary fw-semibold fs-2xs">Klik untuk auto-fill</span>
                            </div>
                            <div id="rec-vessel-options-list" class="py-1"></div>
                        </div>
                    </div>
                    <p id="rec-vessel-help-text" class="fs-2xs text-body-secondary mt-1">Berlaku untuk seluruh kontainer yang dipilih.</p>
                </div>
            </div>

            <!-- Section 3: Catatan Lapangan & EIR Remarks -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">3</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Catatan Lapangan &amp; EIR Remarks (Berlaku untuk Semua Kontainer Terpilih)</h3>
                </div>

                <div>
                    <label for="rec-keterangan" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Keterangan Kondisi Fisik Kontainer &amp; Dokumen (Remarks)
                    </label>
                    <textarea id="rec-keterangan" name="keterangan" rows="3" placeholder="Tambahkan catatan/remarks yang akan disimpan sama untuk seluruh kontainer yang dipilih..."
                        class="w-100 px-3 py-3 bg-body border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400">{{ old('keterangan') }}</textarea>
                    <p class="fs-2xs text-body-secondary mt-1">Catatan/remarks ini akan disimpan dengan nilai yang sama ke setiap kontainer yang di-insert ke tabel database.</p>
                </div>

                <!-- Pilihan Mode Penyimpanan: Insert Baru atau Update Receiving yang Sudah Ada -->
                <div class="mt-3 pt-3 border-top border-secondary-subtle">
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Mode Penyimpanan ke Tabel <code>container_lolo</code> <span class="text-danger">*</span>
                    </label>
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <label class="position-relative d-flex align-items-start gap-3 p-3 rounded-3 border border-secondary-subtle bg-body cursor-pointer has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/40 has-[:checked]:ring-2 has-[:checked]:ring-indigo-500/15">
                            <input type="radio" name="save_mode" value="insert" {{ old('save_mode', 'insert') === 'insert' ? 'checked' : '' }}
                                class="border mt-1 h-4 w-4 text-indigo border-secondary-subtle cursor-pointer">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fs-xs fw-bold text-body">Insert Baru</span>
                                    <span class="fs-2xs fw-semibold px-2 py-1 rounded-2 surface-soft-emerald text-success">Baris Baru</span>
                                </div>
                                <p class="fs-2xs text-body-secondary mt-1">Selalu buat record Receiving baru untuk setiap kontainer meskipun sudah pernah masuk sebelumnya.</p>
                            </div>
                        </label>

                        <label class="position-relative d-flex align-items-start gap-3 p-3 rounded-3 border border-secondary-subtle bg-body cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/40 has-[:checked]:ring-2 has-[:checked]:ring-amber-500/15">
                            <input type="radio" name="save_mode" value="update" {{ old('save_mode') === 'update' ? 'checked' : '' }}
                                class="border mt-1 h-4 w-4 text-warning border-secondary-subtle cursor-pointer">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fs-xs fw-bold text-body">Update Receiving yang Sudah Ada</span>
                                    <span class="fs-2xs fw-semibold px-2 py-1 rounded-2 surface-soft-amber text-warning">Timpa / Insert jika belum ada</span>
                                </div>
                                <p class="fs-2xs text-body-secondary mt-1">Memperbarui record Receiving terakhir jika kontainer sudah ada di <code>container_lolo</code>, atau insert baru jika belum ada.</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Form Action Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2"></i> Batal &amp; Kembali
                </button>

                <div class="d-flex align-items-center gap-3 w-100 w-sm-auto">
                    <button type="reset" id="btn-reset-form" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                        Reset Form
                    </button>
                    <button type="submit" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check-double"></i>
                        <span id="btn-submit-multi-label">Simpan Gate In Multi-Kontainer</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rawContainers = @json($masterContainers ?? []);
        const rawRecVessels = @json($registeredVessels ?? []);
        const oldContainerNumbers = @json(old('container_numbers', []));

        const inputEl = document.getElementById('rec-container-num');
        const dropdownEl = document.getElementById('rec-container-dropdown');
        const listEl = document.getElementById('container-options-list');
        const countEl = document.getElementById('container-match-count');
        const toggleBtn = document.getElementById('toggle-container-dropdown');
        const dropdownIcon = document.getElementById('container-dropdown-icon');
        const wrapperEl = document.getElementById('container-search-wrapper');
        const btnSelectAllFiltered = document.getElementById('btn-select-all-filtered');
        const btnClearAll = document.getElementById('btn-clear-selected-containers');

        const selectedListEl = document.getElementById('selected-containers-list');
        const selectedCountEl = document.getElementById('selected-containers-count');
        const selectedBadgeEl = document.getElementById('multi-selected-badge');
        const selectedHiddenEl = document.getElementById('selected-containers-hidden-inputs');
        const submitLabelEl = document.getElementById('btn-submit-multi-label');
        const vesselInput = document.getElementById('rec-vessel');

        let highlightedIndex = -1;
        let currentFiltered = [];
        let selectedContainers = [];

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
            });
        }

        function formatSizeType(size) {
            if (!size) return '20_GP';
            const s = String(size).toUpperCase().trim();
            if (s.includes('45')) return '45_HC';
            if (s.includes('40') && (s.includes('RF') || s.includes('REEFER'))) return '40_RF';
            if (s.includes('20') && (s.includes('RF') || s.includes('REEFER'))) return '20_RF';
            if (s.includes('40') && (s.includes('HC') || s.includes('HIGH') || s.includes('CUBE') || s.includes('HQ'))) return '40_HC';
            if (s.includes('40')) return '40_GP';
            if (s.includes('21')) return '21_GP';
            if (s.includes('20')) return '20_GP';
            return s.replace(/\s+/g, '_');
        }

        function formatGrade(grade) {
            if (!grade) return 'Grade A Biasa';
            const g = String(grade).toUpperCase().trim();
            if (g.includes('PREMIUM')) return 'Grade A Premium';
            if (g.includes('BIASA')) return 'Grade A Biasa';
            if (g.includes('GRADE B') || g === 'B') return 'Grade B';
            if (g.includes('GRADE C') || g === 'C') return 'Grade C';
            if (g === 'A' || g.includes('GRADE A') || g.includes('FOOD')) return 'Grade A Premium';
            return grade;
        }

        const processedContainers = (rawContainers || []).map((c, idx) => {
            const cid = Number(c.container_id || c.id || 0);
            const num = (c.container_number || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
            const sizeFormatted = formatSizeType(c.size);
            const gradeFormatted = formatGrade(c.grade);
            const sizeDisplay = (c.size_name && c.size_name !== '-') ? c.size_name : sizeFormatted;
            const ownershipDisplay = (c.container_ownership && c.container_ownership !== '-')
                ? c.container_ownership
                : ((c.ownership_name && c.ownership_name !== '-')
                    ? c.ownership_name
                    : ((c.ownership_name_2 && c.ownership_name_2 !== '-')
                        ? c.ownership_name_2
                        : ((c.kepemilikan && c.kepemilikan !== '-') ? c.kepemilikan : '-')));
            const categoryDisplay = (c.category_name && c.category_name !== '-')
                ? c.category_name
                : ((c.category_code && c.category_code !== '-') ? c.category_code : '-');
            const gradeDisplay = (c.container_grade_name && c.container_grade_name !== '-')
                ? c.container_grade_name
                : ((c.grade_name && c.grade_name !== '-') ? c.grade_name : (gradeFormatted || '-'));
            const statusDisplay = c.status || 'Available';
            const cust = (c.customer || c.customer_name || '-').trim();
            const searchKey = `${cid} ${num} ${sizeFormatted} ${sizeDisplay} ${ownershipDisplay} ${categoryDisplay} ${gradeFormatted} ${gradeDisplay} ${cust} ${c.customer_short_name || ''} ${statusDisplay}`.toUpperCase();

            return {
                ...c,
                container_id: cid,
                container_number: num,
                original_index: idx,
                sizeFormatted,
                gradeFormatted,
                sizeDisplay,
                ownershipDisplay,
                categoryDisplay,
                gradeDisplay,
                statusDisplay,
                searchKey,
                customer: cust
            };
        });

        function isContainerSelected(num) {
            const clean = String(num || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            return selectedContainers.some(item => item.container_number === clean);
        }

        function renderSelectedContainers() {
            const count = selectedContainers.length;
            if (selectedCountEl) selectedCountEl.textContent = count;
            if (selectedBadgeEl) selectedBadgeEl.textContent = `${count} Kontainer Dipilih`;
            if (btnClearAll) btnClearAll.classList.toggle('d-none', count === 0);
            if (submitLabelEl) {
                submitLabelEl.textContent = count > 0
                    ? `Simpan Gate In (${count} Kontainer)`
                    : 'Simpan Gate In Multi-Kontainer';
            }

            if (selectedHiddenEl) {
                selectedHiddenEl.innerHTML = selectedContainers.map(item => `
                    ${item.container_id ? `<input type="hidden" name="container_ids[]" value="${Number(item.container_id)}">` : ''}
                    <input type="hidden" name="container_numbers[]" value="${escapeHtml(item.container_number)}">
                `).join('');
            }

            if (!selectedListEl) return;
            if (count === 0) {
                selectedListEl.innerHTML = `<p id="selected-containers-empty" class="bs-col-span-full fs-xs text-body-secondary fst-italic">Belum ada kontainer dipilih. Klik input pencarian di atas untuk memilih satu atau beberapa kontainer dari database.</p>`;
                return;
            }

            selectedListEl.innerHTML = selectedContainers.map((item, idx) => `
                <div class="d-flex align-items-start justify-content-between gap-2 p-3 rounded-3 bg-body border border-primary-subtle shadow-sm fs-xs">
                    <div class="d-flex align-items-start gap-2 min-w-0">
                        <span class="w-5 h-5 rounded-2 surface-soft-indigo text-indigo fw-bold fs-2xs d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1">${idx + 1}</span>
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2">
                                <span class="font-monospace fw-bold text-body">${escapeHtml(item.container_number)}</span>
                                ${item.container_id
                                    ? `<span class="fs-2xs font-monospace text-indigo surface-soft-indigo px-2 py-1 rounded-2">ID #${item.container_id}</span>`
                                    : `<span class="fs-2xs fw-bold text-warning surface-soft-amber border border-warning-subtle px-2 py-1 rounded-2">Input Baru</span>`}
                            </div>
                            <div class="fs-2xs fw-semibold text-body-secondary text-truncate mt-1">${escapeHtml(item.customer || '-')}</div>
                            <div class="fs-2xs text-body-secondary mt-1">
                                ${escapeHtml(item.sizeFormatted || '-')} &bull; ${escapeHtml(item.gradeDisplay || '-')} &bull; ${escapeHtml(item.categoryDisplay || '-')} &bull; ${escapeHtml(item.ownershipDisplay || '-')}
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="window.removeSelectedContainer('${escapeHtml(item.container_number)}')" class="w-6 h-6 rounded-2 text-body-secondary d-inline-flex align-items-center justify-content-center cursor-pointer flex-shrink-0" title="Hapus dari daftar">
                        <i class="fa-solid fa-xmark fs-xs"></i>
                    </button>
                </div>
            `).join('');
        }

        window.removeSelectedContainer = function(num) {
            const clean = String(num || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            selectedContainers = selectedContainers.filter(item => item.container_number !== clean);
            renderSelectedContainers();
            if (isDropdownOpen()) {
                renderDropdown(inputEl.value);
            }
        };

        btnClearAll?.addEventListener('click', function() {
            selectedContainers = [];
            renderSelectedContainers();
            if (isDropdownOpen()) {
                renderDropdown(inputEl.value);
            }
        });

        function addOrToggleContainerObject(c, toggleIfPresent = true) {
            if (!c || !c.container_number) return;
            const num = c.container_number.toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (!num) return;

            if (isContainerSelected(num)) {
                if (toggleIfPresent) {
                    selectedContainers = selectedContainers.filter(item => item.container_number !== num);
                }
            } else {
                selectedContainers.push({
                    container_id: c.container_id || null,
                    container_number: num,
                    sizeFormatted: c.sizeFormatted || '20_GP',
                    customer: c.customer || '-',
                    gradeDisplay: c.gradeDisplay || '-',
                    categoryDisplay: c.categoryDisplay || '-',
                    ownershipDisplay: c.ownershipDisplay || '-'
                });

                if (vesselInput && (!vesselInput.value || vesselInput.value === '-') && c.vessel && c.vessel !== '-') {
                    vesselInput.value = c.vessel;
                    if (typeof updateRecVesselBadge === 'function') updateRecVesselBadge(c.vessel);
                }
            }

            renderSelectedContainers();
            if (isDropdownOpen()) {
                renderDropdown(inputEl.value);
            }
        }

        if (Array.isArray(oldContainerNumbers) && oldContainerNumbers.length > 0) {
            oldContainerNumbers.forEach(num => {
                const clean = String(num || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
                const found = processedContainers.find(c => c.container_number === clean);
                if (found) addOrToggleContainerObject(found, false);
            });
        }

        btnSelectAllFiltered?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            currentFiltered.forEach(c => addOrToggleContainerObject(c, false));
        });

        function renderDropdown(query = '') {
            const cleanQuery = query.trim().toUpperCase();
            const filtered = !cleanQuery
                ? processedContainers
                : processedContainers.filter(c => c.searchKey.includes(cleanQuery));

            currentFiltered = filtered.slice(0, 80);
            highlightedIndex = currentFiltered.length > 0 ? 0 : -1;

            if (countEl) {
                countEl.textContent = cleanQuery
                    ? `Ditemukan ${filtered.length} kontainer (${selectedContainers.length} terpilih)`
                    : `Menampilkan ${currentFiltered.length} dari ${processedContainers.length} kontainer (${selectedContainers.length} terpilih)`;
            }

            if (currentFiltered.length === 0) {
                const cleanAlnumQuery = cleanQuery.replace(/[^A-Z0-9]/g, '');
                listEl.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary bs-stack-2">
                        <div>
                            <i class="fa-solid fa-circle-info text-body-secondary mb-1 fs-sm d-block"></i>
                            Tidak ditemukan kontainer di database dengan kata kunci "<span class="fw-bold text-body">${escapeHtml(cleanQuery)}</span>".
                        </div>
                        ${cleanAlnumQuery.length >= 4 ? `
                            <div>
                                <button type="button" id="btn-add-new-container"
                                    class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white shadow-sm cursor-pointer">
                                    <i class="fa-solid fa-plus fs-2xs"></i>
                                    Input Baru: <span class="font-monospace">${escapeHtml(cleanAlnumQuery)}</span>
                                </button>
                            </div>
                        ` : ''}
                    </div>
                `;
                document.getElementById('btn-add-new-container')?.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    addOrToggleContainerObject({
                        container_id: null,
                        container_number: cleanAlnumQuery,
                        sizeFormatted: '20_GP',
                        customer: 'Kontainer Baru (Auto-resolve)',
                        gradeDisplay: 'Grade A Biasa',
                        categoryDisplay: 'Auto',
                        ownershipDisplay: 'Auto'
                    }, false);
                    inputEl.value = '';
                    renderDropdown('');
                    inputEl.focus();
                });
                return;
            }

            let html = '';
            currentFiltered.forEach((c, idx) => {
                const selected = isContainerSelected(c.container_number);
                const isFirst = (idx === highlightedIndex);
                const rowBg = selected
                    ? 'surface-soft-indigo'
                    : (isFirst ? 'bg-body-tertiary' : 'bs-noop');
                const isFull = (c.status || '').toLowerCase().includes('full') || (c.status || '').toLowerCase().includes('load');
                const badgeColor = isFull ? 'surface-soft-amber text-warning' : 'surface-soft-emerald text-success';

                html += `
                    <div class="container-option-item px-3 py-2 fs-xs font-monospace ${rowBg} cursor-pointer border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                <span class="w-4 h-4 rounded-2 border ${selected ? 'border btn-indigo border-primary-subtle text-white' : 'border bg-body border-secondary-subtle'} d-inline-flex align-items-center justify-content-center fs-2xs flex-shrink-0">
                                    ${selected ? '<i class="fa-solid fa-check"></i>' : ''}
                                </span>
                                <span class="fw-bold ${selected ? 'text-indigo' : 'text-body'}">${escapeHtml(c.container_number)}</span>
                                ${c.container_id ? `<span class="fs-2xs font-monospace text-body-secondary">#${c.container_id}</span>` : ''}
                                <span class="fs-2xs text-body-secondary">(${escapeHtml(c.sizeFormatted)})</span>
                                <span class="fs-2xs px-2 py-1 rounded-2 ${badgeColor}">${escapeHtml(c.statusDisplay)}</span>
                                ${selected ? '<span class="fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-indigo text-indigo">Terpilih</span>' : ''}
                            </div>
                            ${c.customer ? `<span class="fs-2xs fw-medium text-body-secondary flex-shrink-0 ms-2 text-truncate max-w-[140px]">${escapeHtml(c.customer)}</span>` : ''}
                        </div>
                        <div class="mt-1 ps-3 d-flex flex-wrap align-items-center gap-x-2 gap-y-1 fs-2xs text-body-secondary">
                            <span class="fw-semibold text-body-secondary">${escapeHtml(c.sizeDisplay)}</span>
                            <span class="text-light">&bull;</span>
                            <span class="fw-semibold text-body-secondary">${escapeHtml(c.ownershipDisplay)}</span>
                            <span class="text-light">&bull;</span>
                            <span class="fw-semibold text-body-secondary">${escapeHtml(c.categoryDisplay)}</span>
                            <span class="text-light">&bull;</span>
                            <span class="fw-semibold text-body-secondary">${escapeHtml(c.gradeDisplay)}</span>
                        </div>
                    </div>
                `;
            });

            listEl.innerHTML = html;

            listEl.querySelectorAll('.container-option-item').forEach(itemEl => {
                itemEl.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const idx = parseInt(this.getAttribute('data-idx'));
                    addOrToggleContainerObject(currentFiltered[idx], true);
                });
            });
        }

        function openDropdown() {
            dropdownEl.classList.remove('d-none');
            dropdownIcon?.classList.add('rotate-180');
            renderDropdown(inputEl.value);
        }

        function closeDropdown() {
            dropdownEl.classList.add('d-none');
            dropdownIcon?.classList.remove('rotate-180');
            highlightedIndex = -1;
        }

        function isDropdownOpen() {
            return !dropdownEl.classList.contains('d-none');
        }

        inputEl?.addEventListener('focus', openDropdown);
        inputEl?.addEventListener('input', function() {
            if (!isDropdownOpen()) openDropdown();
            renderDropdown(this.value);
        });
        inputEl?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (isDropdownOpen() && highlightedIndex >= 0 && highlightedIndex < currentFiltered.length) {
                    addOrToggleContainerObject(currentFiltered[highlightedIndex], true);
                }
            } else if (e.key === 'Escape') {
                e.preventDefault();
                closeDropdown();
            }
        });

        toggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isDropdownOpen()) closeDropdown();
            else { inputEl.focus(); openDropdown(); }
        });

        document.addEventListener('click', function(e) {
            if (wrapperEl && !wrapperEl.contains(e.target)) closeDropdown();
        });

        // ==========================================
        // REALTIME CLOCK & AUTO-SHIFT MANAGEMENT
        // ==========================================
        const jamInput = document.getElementById('rec-jam');
        const shiftSelect = document.getElementById('rec-shift');
        const tanggalInput = document.getElementById('rec-tanggal');
        const headerShiftText = document.getElementById('header-shift-text');

        let isRealtimeActive = true;
        let isUserShiftModified = false;

        function padZero(num) {
            return String(num).padStart(2, '0');
        }

        function calculateShift(hours, minutes = 0) {
            const totalMinutes = (hours * 60) + minutes;
            if (totalMinutes <= 450) return 'Shift 3'; // 00:00 - 07:30 AM
            if (hours < 16) return 'Shift 1';          // 07:31 - 15:59
            return 'Shift 2';                          // 16:00 - 23:59
        }

        const shiftLabels = {
            'Shift 1': 'Shift 1 (07:31 - 16:00)',
            'Shift 2': 'Shift 2 (16:00 - 24:00)',
            'Shift 3': 'Shift 3 (00:00 - 07:30)'
        };

        function formatDateYmd(dateObj) {
            return `${dateObj.getFullYear()}-${padZero(dateObj.getMonth() + 1)}-${padZero(dateObj.getDate())}`;
        }

        function formatDateDmy(dateObj) {
            return `${padZero(dateObj.getDate())}/${padZero(dateObj.getMonth() + 1)}/${dateObj.getFullYear()}`;
        }

        function isTimeInShift3Window(timeStr) {
            const m = String(timeStr || '').match(/(\d{1,2}):(\d{2})/);
            if (!m) return true;
            const totalMinutes = (parseInt(m[1], 10) * 60) + parseInt(m[2], 10);
            return totalMinutes >= 0 && totalMinutes <= 450; // 00:00 - 07:30 AM
        }

        function getOperationalDateForShift(shiftVal, baseDate = new Date(), timeStr = null) {
            const d = new Date(baseDate.getTime());
            if (shiftVal === 'Shift 3' && isTimeInShift3Window(timeStr ?? `${padZero(baseDate.getHours())}:${padZero(baseDate.getMinutes())}`)) {
                d.setDate(d.getDate() - 1);
            }
            return d;
        }

        function updateTanggalShiftHint(shiftVal) {
            const badge = document.getElementById('rec-tanggal-shift-badge');
            const hint = document.getElementById('rec-tanggal-shift-hint');
            const today = new Date();
            const yesterday = new Date();
            yesterday.setDate(today.getDate() - 1);

            if (shiftVal === 'Shift 3' && isTimeInShift3Window(jamInput?.value)) {
                if (badge) { badge.classList.remove('d-none'); badge.classList.add('inline-flex'); }
                if (hint) hint.innerHTML = `<span class="text-warning fw-semibold"><i class="fa-solid fa-moon me-1"></i>Shift 3 (00:00 - 07:30): Tanggal shift &amp; jam ikut kemarin (${formatDateDmy(yesterday)}).</span><span class="text-body-secondary">Tanggal tagihan: Hari ini (${formatDateDmy(today)})</span>`;
            } else {
                if (badge) { badge.classList.add('d-none'); badge.classList.remove('inline-flex'); }
                if (hint) hint.innerHTML = `<span class="text-body-secondary">Operasional &amp; penagihan terhitung tanggal hari ini (${formatDateDmy(today)}).</span>`;
            }
        }

        function updateRealtimeClock() {
            if (!isRealtimeActive) return;
            const now = new Date();
            if (jamInput) jamInput.value = `${padZero(now.getHours())}:${padZero(now.getMinutes())}:${padZero(now.getSeconds())} WIB`;
            const autoShift = calculateShift(now.getHours(), now.getMinutes());
            if (shiftSelect && !isUserShiftModified) shiftSelect.value = autoShift;
            const activeVal = shiftSelect ? shiftSelect.value : autoShift;
            if (headerShiftText) headerShiftText.textContent = `Shift: ${shiftLabels[activeVal] || activeVal} (Aktif)`;
            if (tanggalInput && !tanggalInput.dataset.manual) {
                const opDate = getOperationalDateForShift(activeVal, now, jamInput?.value);
                tanggalInput.value = formatDateYmd(opDate);
                updateTanggalShiftHint(activeVal);
            }
        }

        jamInput?.addEventListener('input', function() {
            isRealtimeActive = false;
            document.getElementById('btn-sync-realtime-jam')?.classList.remove('d-none');
            const m = this.value.match(/(\d{1,2}):(\d{2})/);
            if (m) {
                const newShift = calculateShift(parseInt(m[1], 10), parseInt(m[2], 10));
                if (shiftSelect && !isUserShiftModified) shiftSelect.value = newShift;
                const activeVal = shiftSelect ? shiftSelect.value : newShift;
                if (headerShiftText) headerShiftText.textContent = `Shift: ${shiftLabels[activeVal] || activeVal} (Aktif)`;
                if (tanggalInput && !tanggalInput.dataset.manual) {
                    tanggalInput.value = formatDateYmd(getOperationalDateForShift(activeVal, new Date(), this.value));
                    updateTanggalShiftHint(activeVal);
                }
            }
        });

        shiftSelect?.addEventListener('change', function() {
            isUserShiftModified = true;
            if (headerShiftText) headerShiftText.textContent = `Shift: ${shiftLabels[this.value] || this.value} (Aktif)`;
            if (tanggalInput && !tanggalInput.dataset.manual) {
                tanggalInput.value = formatDateYmd(getOperationalDateForShift(this.value, new Date(), jamInput?.value));
                updateTanggalShiftHint(this.value);
            }
        });

        tanggalInput?.addEventListener('change', function() {
            this.dataset.manual = '1';
        });

        document.getElementById('btn-sync-realtime-jam')?.addEventListener('click', function() {
            isRealtimeActive = true;
            isUserShiftModified = false;
            if (tanggalInput) delete tanggalInput.dataset.manual;
            this.classList.add('d-none');
            updateRealtimeClock();
        });

        setInterval(updateRealtimeClock, 1000);
        updateRealtimeClock();

        // ==========================================
        // VESSEL AUTOFILL
        // ==========================================
        const recVesselDropdown = document.getElementById('rec-vessel-dropdown');
        const recVesselOptionsList = document.getElementById('rec-vessel-options-list');
        const recVesselToggleBtn = document.getElementById('toggle-rec-vessel-dropdown');
        const recVesselWrapper = document.getElementById('rec-vessel-search-wrapper');
        const recVesselBadge = document.getElementById('rec-vessel-badge');

        function updateRecVesselBadge(val, isNew = false) {
            if (!recVesselBadge) return;
            const trimmed = String(val || '').trim();
            if (!trimmed || trimmed === '-') { recVesselBadge.classList.add('d-none'); return; }
            if (isNew) {
                recVesselBadge.className = 'fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-amber text-warning border border-warning-subtle d-inline-flex align-items-center gap-1';
                recVesselBadge.innerHTML = '<i class="fa-solid fa-plus-circle text-warning"></i> Vessel Baru';
            } else {
                recVesselBadge.className = 'fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-cyan text-primary border border-info-subtle d-inline-flex align-items-center gap-1';
                recVesselBadge.innerHTML = '<i class="fa-solid fa-ship text-primary"></i> Vessel Aktif';
            }
            recVesselBadge.classList.remove('d-none');
        }

        function applyNewVesselInput(rawName) {
            const cleanName = String(rawName || '').trim();
            if (!cleanName) return;
            if (!rawRecVessels.some(v => v.toLowerCase() === cleanName.toLowerCase())) {
                rawRecVessels.unshift(cleanName);
            }
            if (vesselInput) vesselInput.value = cleanName;
            updateRecVesselBadge(cleanName, true);
            recVesselDropdown?.classList.add('d-none');
        }

        function renderRecVesselDropdown(query = '') {
            if (!recVesselOptionsList) return;
            const rawQuery = String(query || '').trim();
            const q = rawQuery.toLowerCase();
            const matches = (!q ? rawRecVessels : rawRecVessels.filter(v => v.toLowerCase().includes(q))).slice(0, 50);
            const hasExactMatch = q !== '' && rawRecVessels.some(v => v.toLowerCase() === q);

            if (matches.length === 0) {
                recVesselOptionsList.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary bs-stack-2">
                        <div>
                            Kapal "<span class="fw-bold text-body">${escapeHtml(rawQuery)}</span>" tidak ditemukan di daftar autofill.
                        </div>
                        ${rawQuery ? `
                            <div>
                                <button type="button" id="btn-add-new-vessel"
                                    class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold bg-primary text-white shadow-sm cursor-pointer">
                                    <i class="fa-solid fa-plus fs-2xs"></i>
                                    Input Baru: "${escapeHtml(rawQuery)}"
                                </button>
                            </div>
                        ` : ''}
                        <div class="fs-2xs text-body-secondary">Kapal baru akan otomatis disimpan saat submit.</div>
                    </div>
                `;
                document.getElementById('btn-add-new-vessel')?.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    applyNewVesselInput(rawQuery);
                });
                return;
            }

            let html = matches.map((v) => `
                <div class="rec-vessel-option-item px-3 py-2 fs-xs text-body cursor-pointer d-flex align-items-center justify-content-between border-bottom border-secondary-subtle"
                     data-val="${escapeHtml(v)}">
                    <span class="fw-bold">${escapeHtml(v)}</span>
                    <span class="fs-2xs px-2 py-1 rounded-2 surface-soft-cyan text-primary fw-semibold">LoLo</span>
                </div>
            `).join('');

            if (rawQuery && !hasExactMatch) {
                html += `
                    <div class="px-3 py-2 surface-soft-cyan border-top border-info-subtle d-flex align-items-center justify-content-between gap-2">
                        <span class="fs-2xs text-body-secondary text-truncate">Tidak ada yang cocok persis?</span>
                        <button type="button" id="btn-add-new-vessel"
                            class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-2 fs-xs fw-bold bg-primary text-white shadow-sm cursor-pointer flex-shrink-0">
                            <i class="fa-solid fa-plus fs-2xs"></i>
                            Input Baru: "${escapeHtml(rawQuery)}"
                        </button>
                    </div>
                `;
            }

            recVesselOptionsList.innerHTML = html;
            recVesselOptionsList.querySelectorAll('.rec-vessel-option-item').forEach(el => {
                el.addEventListener('click', function() {
                    if (vesselInput) vesselInput.value = this.getAttribute('data-val');
                    updateRecVesselBadge(vesselInput.value);
                    recVesselDropdown?.classList.add('d-none');
                });
            });
            document.getElementById('btn-add-new-vessel')?.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                applyNewVesselInput(rawQuery);
            });
        }

        vesselInput?.addEventListener('focus', () => { renderRecVesselDropdown(vesselInput.value); recVesselDropdown?.classList.remove('d-none'); });
        vesselInput?.addEventListener('input', function() { updateRecVesselBadge(this.value); renderRecVesselDropdown(this.value); recVesselDropdown?.classList.remove('d-none'); });
        recVesselToggleBtn?.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); recVesselDropdown?.classList.toggle('d-none'); renderRecVesselDropdown(vesselInput?.value || ''); });
        document.addEventListener('click', (e) => { if (recVesselWrapper && !recVesselWrapper.contains(e.target)) recVesselDropdown?.classList.add('d-none'); });

        // Reset Form
        document.getElementById('btn-reset-form')?.addEventListener('click', function() {
            selectedContainers = [];
            renderSelectedContainers();
        });

        // Submit Validation
        document.getElementById('receiving-multi-create-form')?.addEventListener('submit', function(e) {
            if (selectedContainers.length === 0) {
                e.preventDefault();
                inputEl?.focus();
                openDropdown();
                alert('Silakan pilih minimal 1 Nomor Kontainer dari daftar autofill terlebih dahulu.');
            }
        });
    });
</script>
@endsection
