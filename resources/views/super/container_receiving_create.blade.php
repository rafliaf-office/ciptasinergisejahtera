@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $nowHour = (int)date('H');
    $currentShift = ($nowHour >= 8 && $nowHour < 16) ? 'Shift 1' : (($nowHour >= 16 && $nowHour < 24) ? 'Shift 2' : 'Shift 3');
    // Jika Shift 3 (00:00 - 08:00), tanggal operasional masih terhitung hari kemarin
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

    <!-- 1. Breadcrumb & Back Navigation -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary text-uppercase">
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('super.container_receiving') }}" class="">Receiving (Gate In)</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-primary">Form Input</span>
            </div>
            <h1 class="fs-3 fw-bold text-body mt-1">Form Pencatatan Receiving (Gate In)</h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.container_receiving_create_multi') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                <i class="fa-solid fa-layer-group"></i> Mode Multi-Select Kontainer
            </button>
            <span class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                <i class="fa-solid fa-arrow-down-left"></i> Inbound Reception
            </span>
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
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
                <div>
                    <h2 class="fw-bold fs-6">Data Penerimaan Kontainer Masuk Depo</h2>
                    <p class="fs-xs text-primary">Pilih kontainer / prefix untuk auto-fill data. Nomor segel wajib diisi jika kontainer status Full / Loaded.</p>
                </div>
            </div>
            <span id="header-shift-badge" class="d-none d-sm-inline-flex align-items-center gap-2 px-3 py-1 rounded-2 fs-xs fw-semibold bg-body text-white backdrop-blur-xs">
                <span class="w-1.5 h-1.5 rounded-pill bg-emerald-400 animate-pulse"></span>
                <span id="header-shift-text">Shift Operasional: {{ $currentShift }} (Aktif)</span>
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.container_receiving_store') }}" method="POST" class="p-3 p-sm-5 bs-stack-5" id="receiving-create-form">
            @csrf
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- Section 1: Informasi Waktu & Shift -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">1</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Waktu Penerimaan & Shift Kerja</h3>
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
                                <span class="text-body-secondary">Operasional & penagihan terhitung tanggal hari ini.</span>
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
                            <option value="Shift 1" {{ old('shift', $currentShift) == 'Shift 1' ? 'selected' : '' }}>Shift 1 (08:00 - 16:00)</option>
                            <option value="Shift 2" {{ old('shift', $currentShift) == 'Shift 2' ? 'selected' : '' }}>Shift 2 (16:00 - 24:00)</option>
                            <option value="Shift 3" {{ old('shift', $currentShift) == 'Shift 3' ? 'selected' : '' }}>Shift 3 (00:00 - 08:00)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Identitas & Spesifikasi Kontainer -->
            <div class="bs-stack-4">
                <div class="d-flex align-items-center gap-2 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">2</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Identitas & Spesifikasi Kontainer</h3>
                </div>

                <!-- Baris 1: Nomor Kontainer (Kiri) & Customer / Shipping Line (Kanan) -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="rec-container-num" class="d-block fs-xs fw-bold text-body-secondary">
                                Nomor Kontainer (Prefix + Nomor Serial) <span class="text-danger">*</span>
                            </label>
                            <span class="fs-2xs text-primary fw-semibold cursor-pointer" onclick="document.getElementById('rec-container-num').focus()">Pilih untuk Auto-Fill</span>
                        </div>
                        <div class="position-relative" id="container-search-wrapper">
                            <input type="text" id="rec-container-num" name="container_number" required autocomplete="off"
                                placeholder="Ketik atau pilih kontainer (contoh: ICCU8849201)..."
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase fw-bold text-body placeholder-gray-400">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-box fs-xs"></i>
                            </div>
                            <button type="button" id="toggle-container-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka / Tutup Daftar Kontainer">
                                <i class="fa-solid fa-chevron-down fs-xs" id="container-dropdown-icon"></i>
                            </button>

                            <!-- Dropdown Realtime Filter List -->
                            <div id="rec-container-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-64 overflow-y-auto z-50 bs-divide-y">
                                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                    <span id="container-match-count" class="fw-medium">Memuat kontainer...</span>
                                    <span class="text-primary fw-semibold">Klik opsi untuk mengisi form</span>
                                </div>
                                <div id="container-options-list" class="py-1">
                                    <!-- Dynamic options rendered via JS -->
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan Container Autofill (Size, Ownership, Category, Grade) -->
                        <div id="rec-container-autofill-info" class="d-none mt-2 p-2 surface-soft-cyan border border-info-subtle rounded-3 fs-2xs"></div>
                    </div>

                    <div>
                        <label for="rec-customer" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Customer / Shipping Line <span class="text-danger">*</span>
                        </label>
                        <select id="rec-customer" name="customer" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="">-- Pilih Customer / Shipping Line (Semua) --</option>
                            @foreach($customersList as $cust)
                                <option value="{{ $cust }}">{{ $cust }}</option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-1">Otomatis terpilih saat nomor / prefix kontainer ditentukan.</p>
                    </div>
                </div>

                <!-- Baris 2: Ukuran Size, Status Muatan, Grade Kelayakan, Tonase -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div>
                        <label for="rec-size" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Ukuran Size <span class="text-danger">*</span>
                        </label>
                        <select id="rec-size" name="size" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            @php
                                $sizeOptions = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                                $defaultRecSize = old('size', '40_HC');
                            @endphp
                            @if(!empty($sizeOptions) && count($sizeOptions) > 0)
                                @foreach($sizeOptions as $sz)
                                    @php
                                        $valCode = $sz->code;
                                        $szName = $sz->name;
                                        $isSelected = ($defaultRecSize === $valCode || $defaultRecSize === $sz->size_category || (strtoupper($defaultRecSize) === '40FT HC' && $valCode === '40_HC') || (strtoupper($defaultRecSize) === '20FT' && $valCode === '20_GP') || (strtoupper($defaultRecSize) === '40FT' && $valCode === '40_GP'));
                                    @endphp
                                    <option value="{{ $valCode }}" data-size-id="{{ $sz->container_size_id }}" data-category="{{ $sz->size_category }}" data-name="{{ $szName }}" data-tare-ton="{{ $sz->tare_weight_ton ?? '' }}" data-tare="{{ $sz->tare_weight ?? '' }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $szName }} ({{ $valCode }})
                                    </option>
                                @endforeach
                            @else
                                <option value="20_GP" data-tare-ton="2.40" {{ $defaultRecSize == '20_GP' || $defaultRecSize == '20ft' ? 'selected' : '' }}>20ft General Purpose (20_GP)</option>
                                <option value="40_GP" data-tare-ton="4.00" {{ $defaultRecSize == '40_GP' || $defaultRecSize == '40ft' ? 'selected' : '' }}>40ft General Purpose (40_GP)</option>
                                <option value="40_HC" data-tare-ton="4.20" {{ $defaultRecSize == '40_HC' || $defaultRecSize == '40ft HC' ? 'selected' : '' }}>40ft High Cube (40_HC)</option>
                                <option value="45_HC" data-tare-ton="5.00" {{ $defaultRecSize == '45_HC' || $defaultRecSize == '45ft HC' ? 'selected' : '' }}>45ft High Cube (45_HC)</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label for="rec-status" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Status Muatan <span class="text-danger">*</span>
                        </label>
                        <select id="rec-status" name="status" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                            <option value="Empty" {{ old('status', 'Empty') == 'Empty' ? 'selected' : '' }}>Empty</option>
                            <option value="Full / Loaded" {{ old('status') == 'Full / Loaded' ? 'selected' : '' }}>Full</option>
                        </select>
                    </div>

                    <div>
                        <label for="rec-grade" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Grade Kelayakan <span class="text-danger">*</span>
                        </label>
                        <select id="rec-grade" name="grade" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            @php
                                $gradeOptions = !empty($grades) && count($grades) > 0 ? $grades : (\App\Models\ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get());
                                $defaultRecGrade = old('grade', 'Grade A Premium');
                            @endphp
                            @if(!empty($gradeOptions) && count($gradeOptions) > 0)
                                @foreach($gradeOptions as $grd)
                                    @php
                                        $gName = $grd->container_grade_name ?? $grd->name;
                                        $isSelected = ($defaultRecGrade === $gName) || (empty(old('grade')) && str_contains(strtoupper($gName), 'PREMIUM'));
                                    @endphp
                                    <option value="{{ $gName }}" data-grade-id="{{ $grd->container_grade_id }}" data-code="{{ $grd->container_grade_code ?? $grd->code }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $gName }}
                                    </option>
                                @endforeach
                            @else
                                <option value="Grade A Premium" selected>Grade A Premium</option>
                                <option value="Grade A Biasa">Grade A Biasa</option>
                                <option value="Grade B">Grade B</option>
                                <option value="Grade C">Grade C</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label for="rec-tonase" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Tonase (Gross Weight)
                        </label>
                        <div class="position-relative">
                            <input type="text" id="rec-tonase" name="tonase" placeholder="Contoh: 2.4 Ton / 4.2 Ton" value="{{ old('tonase', '4.2 Ton') }}"
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-weight-hanging fs-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Baris 2B: Kategori Kontainer & Kepemilikan (Ownership) -->
                <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                    <div>
                        <label for="rec-category" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kategori Kontainer
                        </label>
                        <select id="rec-category" name="container_category_id"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="">-- Pilih Kategori Kontainer --</option>
                            @php
                                $recCategoryOptions = !empty($categories) && count($categories) > 0 ? $categories : (\App\Models\ContainerCategory::where('is_active', true)->orderBy('sort_order', 'asc')->get());
                            @endphp
                            @foreach($recCategoryOptions as $cat)
                                <option value="{{ $cat->container_category_id }}" data-code="{{ $cat->code }}" data-name="{{ $cat->name }}" {{ old('container_category_id') == $cat->container_category_id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->code }})
                                </option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-1">Data kategori dari tabel <code>container_categories</code>.</p>
                    </div>

                    <div>
                        <label for="rec-ownership" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kepemilikan (Ownership)
                        </label>
                        <select id="rec-ownership" name="container_ownership_id"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="">-- Pilih Kepemilikan Kontainer --</option>
                            @php
                                $recOwnershipOptions = !empty($ownerships) && count($ownerships) > 0 ? $ownerships : (\App\Models\ContainerOwnership::orderBy('container_ownership_id', 'asc')->get());
                            @endphp
                            @foreach($recOwnershipOptions as $own)
                                <option value="{{ $own->container_ownership_id }}" data-name="{{ $own->ownership_name }}" data-name2="{{ $own->ownership_name_2 }}" {{ old('container_ownership_id') == $own->container_ownership_id ? 'selected' : '' }}>
                                    {{ $own->ownership_name }}@if(!empty($own->ownership_name_2)) ({{ $own->ownership_name_2 }})@endif
                                </option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-1">Data kepemilikan dari tabel <code>container_ownership</code>.</p>
                    </div>
                </div>

                <!-- Kolom Nomor Seal (Segel) - Full Width (Bukan setengah), dinamis tampil saat Full dan tersembunyi saat Empty -->
                <div id="seal-field-wrapper" class="d-none">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="rec-seal" class="d-block fs-xs fw-bold text-body-secondary">
                            Nomor Seal (Segel) <span id="seal-required-indicator" class="text-danger fw-bold">*</span>
                        </label>
                        <span id="seal-status-badge" class="fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-rose text-danger border border-danger-subtle">
                            Wajib (Kontainer Full)
                        </span>
                    </div>
                    <div class="position-relative">
                        <input type="text" id="rec-seal" name="seal" placeholder="Contoh: SL-884920 (Wajib diisi)"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-body fw-medium">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i class="fa-solid fa-lock fs-xs"></i>
                        </div>
                    </div>
                    <p id="seal-help-text" class="fs-2xs text-danger fw-medium mt-1">
                        Nomor segel fisik kontainer wajib dicatat jika kontainer berstatus Full / Loaded.
                    </p>
                </div>

                <!-- Kolom Nama Kapal & Voyage (Vessel) - Full Width dengan Autofill dari container_lolo -->
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="rec-vessel" class="d-block fs-xs fw-bold text-body-secondary">
                            Nama Kapal & Voyage (Vessel)
                        </label>
                        <span id="rec-vessel-badge" class="d-none fs-2xs fw-semibold px-2 py-1 rounded-pill"></span>
                    </div>
                    <div class="position-relative" id="rec-vessel-search-wrapper">
                        <input type="text" id="rec-vessel" name="vessel" autocomplete="off"
                            placeholder="Contoh: MV Meratus Jayapura V.2608" value="{{ old('vessel') }}"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium placeholder-gray-400">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i class="fa-solid fa-ship fs-xs" id="rec-vessel-icon"></i>
                        </div>
                        <button type="button" id="toggle-rec-vessel-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka daftar kapal terdaftar dari tabel container_lolo">
                            <i class="fa-solid fa-chevron-down fs-xs" id="rec-vessel-dropdown-icon"></i>
                        </button>

                        <!-- Dropdown List Kapal Terdaftar di container_lolo -->
                        <div id="rec-vessel-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span id="rec-vessel-match-count" class="fw-medium">Kapal dari tabel container_lolo</span>
                                <span class="text-primary fw-semibold fs-2xs">Klik untuk auto-fill</span>
                            </div>
                            <div id="rec-vessel-options-list" class="py-1">
                                <!-- Dynamic Vessel Options rendered via JS -->
                            </div>
                        </div>
                    </div>
                    <p id="rec-vessel-help-text" class="fs-2xs text-body-secondary mt-1">Ambil otomatis dari kolom vessel container_lolo. Nama kapal & voyage baru otomatis tersimpan.</p>
                </div>
            </div>

            <!-- Section 3: Truk Pengangkut (Armada Gate-In) -->
            <!-- Catatan: Blok, Slot, Row, Tier dihilangkan sesuai permintaan dan dapat diinput melalui Edit Prefix Kontainer -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">3</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Truk Pengangkut (Armada Gate-In)</h3>
                </div>

                <div class="bs-stack-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="rec-nopol" class="d-block fs-xs fw-bold text-body-secondary">
                                Nomor Polisi Truk (Nopol) <span class="text-danger">*</span>
                            </label>
                            <span id="rec-nopol-badge" class="d-none fs-2xs fw-semibold px-2 py-1 rounded-pill"></span>
                        </div>
                        <div class="position-relative" id="rec-nopol-search-wrapper">
                            <input type="text" id="rec-nopol" name="nomor_polisi" required autocomplete="off"
                                placeholder="Contoh: B 9283 UXT"
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase fw-bold text-body placeholder-gray-400">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-truck fs-xs" id="rec-nopol-icon"></i>
                            </div>
                            <button type="button" id="toggle-rec-nopol-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka daftar nopol terdaftar dari tabel container_lolo">
                                <i class="fa-solid fa-chevron-down fs-xs" id="rec-nopol-dropdown-icon"></i>
                            </button>

                            <!-- Dropdown List Nopol Terdaftar di Container LoLo -->
                            <div id="rec-nopol-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                    <span id="rec-nopol-match-count" class="fw-medium">Nopol dari tabel container_lolo</span>
                                    <span class="text-primary fw-semibold fs-2xs">Klik untuk auto-fill</span>
                                </div>
                                <div id="rec-nopol-options-list" class="py-1">
                                    <!-- Dynamic Nopol Options rendered via JS -->
                                </div>
                            </div>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1 d-flex align-items-center justify-content-between">
                            <span id="rec-nopol-help-text">Otomatis cek & auto-correct dari tabel container_lolo. Nopol baru otomatis tersimpan.</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Section 4: Catatan Lapangan & EIR Remarks -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">4</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Catatan Lapangan & EIR Remarks</h3>
                </div>

                <div>
                    <label for="rec-keterangan" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Keterangan Kondisi Fisik Kontainer & Dokumen
                    </label>
                    <textarea id="rec-keterangan" name="keterangan" rows="3" placeholder="Tambahkan catatan kelengkapan segel, kebersihan interior, pintu kontainer, atau instruksi stacking khusus..."
                        class="w-100 px-3 py-3 bg-body border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400"></textarea>
                </div>
            </div>

            <!-- Form Action Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2"></i> Batal & Kembali
                </button>

                <div class="d-flex align-items-center gap-3 w-100 w-sm-auto">
                    <button type="reset" id="btn-reset-form" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                        Reset Form
                    </button>
                    <button type="submit" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Gate In</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rawContainers = @json($masterContainers ?? []);
        const prefixMap = @json($prefixMap ?? []);
        const rawRecVessels = @json($registeredVessels ?? []);

        const inputEl = document.getElementById('rec-container-num');
        const dropdownEl = document.getElementById('rec-container-dropdown');
        const listEl = document.getElementById('container-options-list');
        const countEl = document.getElementById('container-match-count');
        const toggleBtn = document.getElementById('toggle-container-dropdown');
        const dropdownIcon = document.getElementById('container-dropdown-icon');
        const wrapperEl = document.getElementById('container-search-wrapper');

        const customerSelect = document.getElementById('rec-customer');
        const sizeSelect = document.getElementById('rec-size');
        const gradeSelect = document.getElementById('rec-grade');
        const categorySelect = document.getElementById('rec-category');
        const ownershipSelect = document.getElementById('rec-ownership');
        const sealInput = document.getElementById('rec-seal');
        const tonaseInput = document.getElementById('rec-tonase');
        const statusSelect = document.getElementById('rec-status');
        const vesselInput = document.getElementById('rec-vessel');
        const nopolInput = document.getElementById('rec-nopol');

        const sealWrapper = document.getElementById('seal-field-wrapper');
        const sealRequiredIndicator = document.getElementById('seal-required-indicator');
        const sealStatusBadge = document.getElementById('seal-status-badge');
        const sealHelpText = document.getElementById('seal-help-text');

        let highlightedIndex = -1;
        let currentFiltered = [];

        // Update visibilitas & kewajiban kolom seal berdasarkan status muatan kontainer:
        // - Kalau Full / Loaded: tampilkan full width dan wajib diisi (*)
        // - Kalau Empty / Kosong: sembunyikan sepenuhnya (hilangkan saja)
        function updateSealRequirement() {
            if (!statusSelect || !sealInput) return;
            const stat = (statusSelect.value || '').toLowerCase();
            const isFull = stat.includes('full') || stat.includes('load') || stat.includes('muat');

            if (isFull) {
                if (sealWrapper) sealWrapper.classList.remove('d-none');
                sealInput.required = true;
                if (sealRequiredIndicator) {
                    sealRequiredIndicator.innerHTML = '*';
                    sealRequiredIndicator.className = 'text-danger fw-bold';
                }
                if (sealStatusBadge) {
                    sealStatusBadge.textContent = 'Wajib (Kontainer Full)';
                    sealStatusBadge.className = 'fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-rose text-danger border border-danger-subtle';
                }
                if (sealHelpText) {
                    sealHelpText.textContent = 'Nomor segel fisik kontainer wajib dicatat jika kontainer berstatus Full / Loaded.';
                    sealHelpText.className = 'fs-2xs text-danger fw-medium mt-1';
                }
                sealInput.placeholder = 'Contoh: SL-884920 (Wajib diisi)';
            } else {
                if (sealWrapper) sealWrapper.classList.add('d-none');
                sealInput.required = false;
                sealInput.value = '';
            }
        }

        // Helper update Tonase otomatis berdasarkan Tare Weight pada tabel container_size:
        // - Empty: ambil data tare_weight_ton (atau tare_weight) dari option size terpilih
        // - Full: bisa diisi sendiri sesuai data
        function formatTonValue(num) {
            const parsed = parseFloat(num);
            if (!isFinite(parsed) || parsed <= 0) return '2.4 Ton';
            const rounded = Math.round(parsed * 100) / 100;
            return `${rounded % 1 === 0 ? rounded.toFixed(1) : rounded} Ton`;
        }

        function getDefaultEmptyTonase() {
            const selectedOpt = sizeSelect?.options[sizeSelect.selectedIndex];
            const tareTonAttr = selectedOpt?.getAttribute('data-tare-ton');
            if (tareTonAttr && !isNaN(parseFloat(tareTonAttr))) {
                return formatTonValue(tareTonAttr);
            }
            const tareStr = selectedOpt?.getAttribute('data-tare') || '';
            const kgMatch = tareStr.match(/([\d,.]+)\s*kg/i);
            if (kgMatch) {
                const kg = parseFloat(kgMatch[1].replace(/,/g, ''));
                if (isFinite(kg) && kg > 0) return formatTonValue(kg / 1000);
            }
            const s = String(sizeSelect?.value || '').toUpperCase();
            if (s.includes('45')) return '5.0 Ton';
            if (s.includes('40')) return '4.2 Ton';
            return '2.4 Ton';
        }

        function isAutoEmptyTonaseValue(val) {
            const cur = String(val || '').trim();
            if (!cur) return false;
            if (['2.2 Ton', '2.4 Ton', '4.2 Ton', '26.8 Ton'].includes(cur)) return true;
            if (sizeSelect) {
                for (let i = 0; i < sizeSelect.options.length; i++) {
                    const optTon = sizeSelect.options[i].getAttribute('data-tare-ton');
                    if (optTon && formatTonValue(optTon) === cur) return true;
                }
            }
            return false;
        }

        function updateTonaseBySizeAndStatus(forceEmptyUpdate = false) {
            if (!tonaseInput || !sizeSelect || !statusSelect) return;
            const stat = (statusSelect.value || '').toLowerCase();
            const isFull = stat.includes('full') || stat.includes('load') || stat.includes('muat');

            if (isFull) {
                tonaseInput.placeholder = 'Isi tonase sesuai muatan (contoh: 26.8 Ton)';
                if (forceEmptyUpdate || isAutoEmptyTonaseValue(tonaseInput.value)) {
                    tonaseInput.value = '';
                }
            } else {
                const defaultEmpty = getDefaultEmptyTonase();
                tonaseInput.placeholder = `Tare Weight: ${defaultEmpty}`;
                tonaseInput.value = defaultEmpty;
            }
        }

        // Listener saat status muatan atau ukuran size berubah
        sizeSelect?.addEventListener('change', function() {
            updateSealRequirement();
            updateTonaseBySizeAndStatus();
        });
        statusSelect?.addEventListener('change', function() {
            updateSealRequirement();
            updateTonaseBySizeAndStatus();
        });
        // Jalankan initial check (pada status awal Empty, seal wrapper akan tetap hidden & tonase terisi sesuai size)
        updateSealRequirement();
        updateTonaseBySizeAndStatus();

        // Helper Format Ukuran Size (Tabel container_size)
        function formatSizeType(size) {
            if (!size) return '40_HC';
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

        // Helper Format Grade (Sesuai container_grade_name di database)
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

        // Normalisasi data kontainer dari database & session (tanpa stripe / hyphen)
        const processedContainers = (rawContainers || []).map((c, idx) => {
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
            const cust = (c.customer || c.customer_name || '').trim();
            const displayText = `${num} (${sizeFormatted}) - ${gradeFormatted} [${statusDisplay}]`;
            const searchKey = `${num} ${sizeFormatted} ${sizeDisplay} ${ownershipDisplay} ${categoryDisplay} ${gradeFormatted} ${gradeDisplay} ${cust} ${c.customer_short_name || ''} ${c.seal || ''} ${statusDisplay}`.toUpperCase();

            return {
                ...c,
                container_number: num,
                original_index: idx,
                sizeFormatted,
                gradeFormatted,
                sizeDisplay,
                ownershipDisplay,
                categoryDisplay,
                gradeDisplay,
                statusDisplay,
                displayText,
                searchKey,
                customer: cust
            };
        });

        const autofillInfoEl = document.getElementById('rec-container-autofill-info');

        function renderContainerAutofillInfo(c) {
            if (!autofillInfoEl) return;
            if (!c) {
                autofillInfoEl.classList.add('d-none');
                autofillInfoEl.innerHTML = '';
                return;
            }
            autofillInfoEl.innerHTML = `
                <div class="d-flex align-items-center gap-2 text-nowrap overflow-x-auto fw-bold text-body">
                    <span>${escapeHtml(c.sizeDisplay || '-')}</span>
                    <span class="text-primary fw-normal">&bull;</span>
                    <span>${escapeHtml(c.ownershipDisplay || '-')}</span>
                    <span class="text-primary fw-normal">&bull;</span>
                    <span>${escapeHtml(c.categoryDisplay || '-')}</span>
                    <span class="text-primary fw-normal">&bull;</span>
                    <span>${escapeHtml(c.gradeDisplay || '-')}</span>
                </div>
            `;
            autofillInfoEl.classList.remove('d-none');
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
            });
        }

        function highlightElement(el) {
            if (!el) return;
            el.classList.add('ring-2', 'ring-blue-400', 'surface-soft-cyan', 'transition-all');
            setTimeout(() => {
                el.classList.remove('ring-2', 'ring-blue-400', 'surface-soft-cyan');
            }, 800);
        }

        // Render Dropdown List Kontainer
        function renderDropdown(query = '') {
            const cleanQuery = query.trim().toUpperCase();
            const currentCust = (customerSelect?.value || '').trim().toUpperCase();

            let filtered = [];
            if (!cleanQuery) {
                if (currentCust) {
                    const custMatches = processedContainers.filter(c => (c.customer || '').toUpperCase().includes(currentCust));
                    filtered = custMatches.length > 0 ? custMatches : processedContainers;
                } else {
                    filtered = processedContainers;
                }
            } else {
                filtered = processedContainers.filter(c => c.searchKey.includes(cleanQuery));
            }

            currentFiltered = filtered.slice(0, 80);
            highlightedIndex = currentFiltered.length > 0 ? 0 : -1;

            if (countEl) {
                countEl.textContent = cleanQuery 
                    ? `Ditemukan ${filtered.length} kontainer` 
                    : `Menampilkan ${currentFiltered.length} dari ${processedContainers.length} kontainer`;
            }

            if (currentFiltered.length === 0) {
                listEl.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary">
                        <i class="fa-solid fa-circle-info text-body-secondary mb-1 fs-sm d-block"></i>
                        Tidak ditemukan kontainer terdaftar dengan nomor "<span class="fw-bold text-body">${escapeHtml(cleanQuery)}</span>".<br>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Anda tetap dapat mengetik nomor kontainer baru, data prefix akan otomatis mendeteksi pelayaran.</span>
                    </div>
                `;
                return;
            }

            let html = '';
            currentFiltered.forEach((c, idx) => {
                const isFirst = (idx === 0);
                const activeClass = isFirst ? 'bg-body-tertiary text-primary fw-semibold' : 'text-body';
                const isFull = (c.status || '').toLowerCase().includes('full') || (c.status || '').toLowerCase().includes('load');
                const badgeColor = isFull ? 'surface-soft-amber text-warning' : 'surface-soft-emerald text-success';

                html += `
                    <div class="container-option-item px-3 py-2 fs-xs font-monospace ${activeClass} cursor-pointer border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                <span class="fw-bold ${isFirst ? 'text-primary' : 'text-body'}">${escapeHtml(c.container_number)}</span>
                                <span class="fs-2xs text-body-secondary">(${escapeHtml(c.sizeFormatted)})</span>
                                <span class="fs-2xs px-2 py-1 rounded-2 ${badgeColor}">${escapeHtml(c.statusDisplay)}</span>
                            </div>
                            ${c.customer ? `<span class="fs-2xs fw-medium text-body-secondary flex-shrink-0 ms-2 text-truncate max-w-[140px]">${escapeHtml(c.customer)}</span>` : ''}
                        </div>
                        <div class="mt-1 d-flex flex-wrap align-items-center gap-x-2 gap-y-1 fs-2xs text-body-secondary">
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
                itemEl.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    selectContainer(currentFiltered[idx]);
                });

                itemEl.addEventListener('mouseenter', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    updateHighlightedIndex(idx);
                });
            });
        }

        function updateHighlightedIndex(newIdx) {
            highlightedIndex = newIdx;
            const items = listEl.querySelectorAll('.container-option-item');
            items.forEach((it, i) => {
                if (i === highlightedIndex) {
                    it.classList.add('bg-body-tertiary', 'text-primary', 'fw-semibold');
                    it.classList.remove('bs-noop', 'text-body');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('bg-body-tertiary', 'text-primary', 'fw-semibold');
                    it.classList.add('text-body');
                }
            });
        }

        // Fungsi Auto-Fill saat kontainer dipilih dari prefix / master database
        function selectContainer(c) {
            if (!c) return;

            inputEl.value = (c.container_number || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            highlightElement(inputEl);
            renderContainerAutofillInfo(c);

            // 1. Auto-select Customer / Shipping Line
            if (customerSelect && (c.customer || c.customer_name || c.customer_short_name)) {
                const targetCust = (c.customer || c.customer_name || '').toUpperCase().trim();
                const custShort = (c.customer_short_name || '').toUpperCase().trim();
                let foundCust = false;

                for (let i = 0; i < customerSelect.options.length; i++) {
                    const opt = customerSelect.options[i];
                    const optText = (opt.text || '').toUpperCase().trim();
                    const optVal = (opt.value || '').toUpperCase().trim();
                    if (!optVal) continue;

                    if (optVal === targetCust || optText === targetCust || 
                        (custShort && (optVal.includes(custShort) || optText.includes(custShort))) ||
                        (targetCust && (optText.includes(targetCust) || targetCust.includes(optText)))) {
                        customerSelect.selectedIndex = i;
                        foundCust = true;
                        highlightElement(customerSelect);
                        break;
                    }
                }
            }

            // 2. Auto-select Size (Tabel container_size)
            if (sizeSelect && (c.size || c.type_code || c.size_id || c.container_size_id)) {
                const s = String(c.size || c.type_code || '').toUpperCase().trim();
                const targetSizeId = c.size_id || c.container_size_id;
                let matchedIndex = -1;

                // 1. Direct match on value, text, or data-size-id
                for (let i = 0; i < sizeSelect.options.length; i++) {
                    const opt = sizeSelect.options[i];
                    const optVal = (opt.value || '').toUpperCase().trim();
                    const optId = opt.getAttribute('data-size-id');
                    if ((optId && targetSizeId && String(optId) === String(targetSizeId)) || (s && optVal === s)) {
                        matchedIndex = i;
                        break;
                    }
                }

                // 2. Standard code match (45_HC, 40_HC, 40_GP, 20_GP, etc.)
                if (matchedIndex === -1 && s) {
                    let targetCode = null;
                    if (s.includes('45')) targetCode = '45_HC';
                    else if (s.includes('40') && (s.includes('RF') || s.includes('REEFER'))) targetCode = '40_RF';
                    else if (s.includes('20') && (s.includes('RF') || s.includes('REEFER'))) targetCode = '20_RF';
                    else if (s.includes('40') && (s.includes('HC') || s.includes('HIGH') || s.includes('CUBE') || s.includes('HQ'))) targetCode = '40_HC';
                    else if (s.includes('40')) targetCode = '40_GP';
                    else if (s.includes('21')) targetCode = '21_GP';
                    else if (s.includes('20')) targetCode = '20_GP';

                    for (let i = 0; i < sizeSelect.options.length; i++) {
                        const opt = sizeSelect.options[i];
                        const optVal = (opt.value || '').toUpperCase().trim();
                        const optText = (opt.text || '').toUpperCase().trim();
                        if (targetCode && (optVal === targetCode || optText.includes(targetCode))) {
                            matchedIndex = i;
                            break;
                        } else if (optVal.includes(s) || optText.includes(s)) {
                            matchedIndex = i;
                            break;
                        }
                    }
                }

                if (matchedIndex >= 0) {
                    sizeSelect.selectedIndex = matchedIndex;
                    highlightElement(sizeSelect);
                }
            }

            // 3. Auto-select Status Muatan (Empty atau Full)
            if (statusSelect && c.status) {
                const stat = String(c.status).toLowerCase();
                const matchedStatusVal = (stat.includes('full') || stat.includes('load') || stat.includes('muat') || stat.includes('stuff'))
                    ? 'Full / Loaded'
                    : 'Empty';

                for (let i = 0; i < statusSelect.options.length; i++) {
                    if (statusSelect.options[i].value === matchedStatusVal) {
                        statusSelect.selectedIndex = i;
                        highlightElement(statusSelect);
                        break;
                    }
                }
            }

            // 4. Update Kewajiban & Visibilitas Kolom Seal (Tampil Full jika Full, Sembunyikan jika Empty)
            updateSealRequirement();

            // 5. Auto-fill Nomor Seal jika ada di data kontainer dan status adalah Full
            const currentStat = (statusSelect?.value || '').toLowerCase();
            const isFullContainer = currentStat.includes('full') || currentStat.includes('load') || currentStat.includes('muat');
            if (isFullContainer && sealInput && c.seal && c.seal !== '-' && c.seal !== 'SL-') {
                sealInput.value = c.seal;
                highlightElement(sealInput);
            } else if (!isFullContainer && sealInput) {
                sealInput.value = '';
            }

            // 6. Auto-select Grade (Sesuai container_grade_name di database)
            if (gradeSelect && (c.container_grade_name || c.grade)) {
                const gTarget = String(c.container_grade_name || c.grade).toUpperCase().trim();
                let matchedIndex = -1;
                for (let i = 0; i < gradeSelect.options.length; i++) {
                    const optVal = gradeSelect.options[i].value.toUpperCase().trim();
                    if (optVal === gTarget || (gTarget.includes('PREMIUM') && optVal.includes('PREMIUM')) || (gTarget.includes('BIASA') && optVal.includes('BIASA')) || (gTarget.includes('B') && optVal.includes('GRADE B')) || (gTarget.includes('C') && optVal.includes('GRADE C'))) {
                        matchedIndex = i;
                        break;
                    }
                }
                if (matchedIndex >= 0) {
                    gradeSelect.selectedIndex = matchedIndex;
                    highlightElement(gradeSelect);
                }
            }

            // 6B. Auto-select Kategori & Ownership (dari container_categories & container_ownership)
            if (categorySelect) {
                const catIdTarget = c.container_category_id || c.category_id || '';
                const catNameTarget = String(c.category_code || c.category_name || c.kepemilikan || '').toUpperCase().trim();
                let catMatched = -1;
                for (let i = 0; i < categorySelect.options.length; i++) {
                    const opt = categorySelect.options[i];
                    if (catIdTarget && String(opt.value) === String(catIdTarget)) {
                        catMatched = i;
                        break;
                    }
                    const oCode = (opt.getAttribute('data-code') || '').toUpperCase().trim();
                    const oName = (opt.getAttribute('data-name') || '').toUpperCase().trim();
                    if (catNameTarget && (oCode === catNameTarget || oName === catNameTarget)) {
                        catMatched = i;
                        break;
                    }
                }
                if (catMatched >= 0) {
                    categorySelect.selectedIndex = catMatched;
                    highlightElement(categorySelect);
                }
            }

            if (ownershipSelect) {
                const ownIdTarget = c.container_ownership_id || '';
                const ownNameTarget = String(c.ownership_name || c.container_ownership || '').toUpperCase().trim();
                let ownMatched = -1;
                for (let i = 0; i < ownershipSelect.options.length; i++) {
                    const opt = ownershipSelect.options[i];
                    if (ownIdTarget && String(opt.value) === String(ownIdTarget)) {
                        ownMatched = i;
                        break;
                    }
                    const oName = (opt.getAttribute('data-name') || '').toUpperCase().trim();
                    if (ownNameTarget && oName === ownNameTarget) {
                        ownMatched = i;
                        break;
                    }
                }
                if (ownMatched >= 0) {
                    ownershipSelect.selectedIndex = ownMatched;
                    highlightElement(ownershipSelect);
                }
            }

            // 7. Auto-fill Tonase (Empty: tare_weight dari container_size; Full: isi sesuai data)
            if (tonaseInput) {
                if (isFullContainer) {
                    tonaseInput.value = (c.tonase && c.tonase !== '-' && !isAutoEmptyTonaseValue(c.tonase)) ? c.tonase : '';
                    tonaseInput.placeholder = 'Isi tonase sesuai muatan (contoh: 26.8 Ton)';
                    if (tonaseInput.value) highlightElement(tonaseInput);
                } else {
                    updateTonaseBySizeAndStatus(true);
                    highlightElement(tonaseInput);
                }
            }

            // 8. Auto-fill Vessel jika ada
            if (vesselInput && c.vessel && c.vessel !== '-') {
                vesselInput.value = c.vessel;
                highlightElement(vesselInput);
                if (typeof updateRecVesselBadge === 'function') {
                    updateRecVesselBadge(c.vessel);
                }
            }

            // 9. Auto-fill Nopol jika ada
            if (nopolInput && c.nomor_polisi && c.nomor_polisi !== '-') {
                const autoNopol = formatNopolStandard(c.nomor_polisi);
                nopolInput.value = autoNopol;
                highlightElement(nopolInput);
                if (typeof updateNopolBadge === 'function') {
                    updateNopolBadge(autoNopol);
                }
            }

            closeDropdown();
        }

        // Deteksi prefix atau kontainer otomatis saat user mengetik
        function tryMatchPrefixFromInput(val) {
            const clean = val.trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (clean.length < 3) {
                renderContainerAutofillInfo(null);
                return;
            }

            // Jika user mengetik nomor kontainer lengkap yang persis ada di database
            const exact = processedContainers.find(c => {
                const cNumClean = (c.container_number || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
                return cNumClean === clean;
            });
            if (exact) {
                selectContainer(exact);
                return;
            }

            renderContainerAutofillInfo(null);

            const pfx4 = clean.substring(0, 4);
            const pfx3 = clean.substring(0, 3);
            const matchedShipping = prefixMap[pfx4] || prefixMap[pfx3];

            if (matchedShipping && customerSelect && (!customerSelect.value || customerSelect.value === '')) {
                const target = matchedShipping.toUpperCase();
                for (let i = 0; i < customerSelect.options.length; i++) {
                    const opt = customerSelect.options[i];
                    const optVal = (opt.value || '').toUpperCase();
                    const optText = (opt.text || '').toUpperCase();
                    if (optVal.includes(target) || target.includes(optVal) || optText.includes(target) || target.includes(optText)) {
                        customerSelect.selectedIndex = i;
                        highlightElement(customerSelect);
                        break;
                    }
                }
            }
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

        // Event Listeners pada Input Kontainer
        inputEl?.addEventListener('focus', function() {
            openDropdown();
        });

        inputEl?.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            tryMatchPrefixFromInput(this.value);
            if (!isDropdownOpen()) openDropdown();
            renderDropdown(this.value);
        });

        // Keyboard Navigation (Arrow Up, Arrow Down, Enter, Escape)
        inputEl?.addEventListener('keydown', function(e) {
            if (!isDropdownOpen()) {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    openDropdown();
                    e.preventDefault();
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (currentFiltered.length > 0) {
                    const nextIdx = (highlightedIndex + 1) % currentFiltered.length;
                    updateHighlightedIndex(nextIdx);
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (currentFiltered.length > 0) {
                    const prevIdx = (highlightedIndex - 1 + currentFiltered.length) % currentFiltered.length;
                    updateHighlightedIndex(prevIdx);
                }
            } else if (e.key === 'Enter') {
                if (highlightedIndex >= 0 && highlightedIndex < currentFiltered.length) {
                    e.preventDefault();
                    selectContainer(currentFiltered[highlightedIndex]);
                } else {
                    closeDropdown();
                }
            } else if (e.key === 'Escape') {
                e.preventDefault();
                closeDropdown();
            }
        });

        // Toggle Button Click
        toggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isDropdownOpen()) {
                closeDropdown();
            } else {
                inputEl.focus();
                openDropdown();
            }
        });

        // Customer selection change listener -> refresh dropdown list
        customerSelect?.addEventListener('change', function() {
            if (isDropdownOpen()) {
                renderDropdown(inputEl.value);
            }
        });

        // Close on Click Outside
        document.addEventListener('click', function(e) {
            if (wrapperEl && !wrapperEl.contains(e.target)) {
                closeDropdown();
            }
        });

        // ==========================================
        // REALTIME CLOCK & AUTO-SHIFT MANAGEMENT
        // ==========================================
        const jamInput = document.getElementById('rec-jam');
        const shiftSelect = document.getElementById('rec-shift');
        const tanggalInput = document.getElementById('rec-tanggal');
        const jamBadge = document.getElementById('rec-jam-badge');
        const btnSyncJam = document.getElementById('btn-sync-realtime-jam');
        const headerShiftText = document.getElementById('header-shift-text');

        let isRealtimeActive = true;
        let isUserShiftModified = false;

        function padZero(num) {
            return String(num).padStart(2, '0');
        }

        // Shift 3: 00:00 - 07:30
        // Shift 1: 07:31 - 16:00
        // Shift 2: 16:00 - 24:00
        function calculateShift(hours, minutes = 0) {
            const totalMinutes = (hours * 60) + minutes;
            if (totalMinutes <= 450) {
                return 'Shift 3';
            } else if (hours < 16) {
                return 'Shift 1';
            } else {
                return 'Shift 2';
            }
        }

        const shiftLabels = {
            'Shift 1': 'Shift 1 (07:31 - 16:00)',
            'Shift 2': 'Shift 2 (16:00 - 24:00)',
            'Shift 3': 'Shift 3 (00:00 - 07:30)'
        };

        function formatDateYmd(dateObj) {
            const y = dateObj.getFullYear();
            const mo = padZero(dateObj.getMonth() + 1);
            const d = padZero(dateObj.getDate());
            return `${y}-${mo}-${d}`;
        }

        function formatDateDmy(dateObj) {
            const d = padZero(dateObj.getDate());
            const mo = padZero(dateObj.getMonth() + 1);
            const y = dateObj.getFullYear();
            return `${d}/${mo}/${y}`;
        }

        // Jika Shift 3 (00:00 - 08:00), tanggal operasional ikut hari kemarin
        function getOperationalDateForShift(shiftVal, baseDate = new Date()) {
            const d = new Date(baseDate.getTime());
            if (shiftVal === 'Shift 3') {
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

            if (shiftVal === 'Shift 3') {
                if (badge) {
                    badge.classList.remove('d-none');
                    badge.classList.add('inline-flex');
                }
                if (hint) {
                    hint.innerHTML = `<span class="text-warning fw-semibold"><i class="fa-solid fa-moon me-1"></i>Shift 3: Hari kemarin (${formatDateDmy(yesterday)}).</span><span class="text-body-secondary">Penagihan: Hari ini (${formatDateDmy(today)})</span>`;
                }
            } else {
                if (badge) {
                    badge.classList.add('d-none');
                    badge.classList.remove('inline-flex');
                }
                if (hint) {
                    hint.innerHTML = `<span class="text-body-secondary">Operasional & penagihan terhitung tanggal hari ini (${formatDateDmy(today)}).</span>`;
                }
            }
        }

        function updateRealtimeClock() {
            if (!isRealtimeActive) return;

            const now = new Date();
            const h = padZero(now.getHours());
            const m = padZero(now.getMinutes());
            const s = padZero(now.getSeconds());

            if (jamInput) {
                jamInput.value = `${h}:${m}:${s} WIB`;
            }

            const autoShift = calculateShift(now.getHours(), now.getMinutes());
            if (shiftSelect && !isUserShiftModified) {
                shiftSelect.value = autoShift;
            }

            const activeVal = shiftSelect ? shiftSelect.value : autoShift;
            if (headerShiftText) {
                headerShiftText.textContent = `Shift: ${shiftLabels[activeVal] || activeVal} (Aktif)`;
            }

            if (tanggalInput && !tanggalInput.dataset.manual) {
                const opDate = getOperationalDateForShift(activeVal, now);
                tanggalInput.value = formatDateYmd(opDate);
                updateTanggalShiftHint(activeVal);
            }
        }

        setInterval(updateRealtimeClock, 1000);
        updateRealtimeClock();

        function setClockMode(isLive) {
            isRealtimeActive = isLive;
            if (isLive) {
                if (jamBadge) {
                    jamBadge.className = 'd-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border border-success-subtle';
                    jamBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span><span>Realtime Live</span>';
                }
                if (btnSyncJam) btnSyncJam.classList.add('d-none');
                updateRealtimeClock();
            } else {
                if (jamBadge) {
                    jamBadge.className = 'd-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-amber text-warning border border-warning-subtle';
                    jamBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-pill btn-amber"></span><span>Manual</span>';
                }
                if (btnSyncJam) btnSyncJam.classList.remove('d-none');
            }
        }

        if (jamInput) {
            jamInput.addEventListener('input', function() {
                setClockMode(false);
                if (!isUserShiftModified) {
                    const match = this.value.match(/(\d{1,2}):(\d{2})/);
                    if (match) {
                        const parsedH = parseInt(match[1], 10);
                        if (!isNaN(parsedH) && parsedH >= 0 && parsedH < 24) {
                            const newShift = calculateShift(parsedH);
                            if (shiftSelect) shiftSelect.value = newShift;
                            if (headerShiftText) headerShiftText.textContent = `Shift: ${shiftLabels[newShift] || newShift} (Aktif)`;
                            if (tanggalInput && !tanggalInput.dataset.manual) {
                                const opDate = getOperationalDateForShift(newShift, new Date());
                                tanggalInput.value = formatDateYmd(opDate);
                            }
                            updateTanggalShiftHint(newShift);
                        }
                    }
                }
            });
        }

        if (shiftSelect) {
            shiftSelect.addEventListener('change', function() {
                isUserShiftModified = true;
                if (headerShiftText) {
                    headerShiftText.textContent = `Shift: ${shiftLabels[this.value] || this.value}`;
                }
                if (tanggalInput && !tanggalInput.dataset.manual) {
                    const opDate = getOperationalDateForShift(this.value, new Date());
                    tanggalInput.value = formatDateYmd(opDate);
                }
                updateTanggalShiftHint(this.value);
            });
        }

        if (tanggalInput) {
            tanggalInput.addEventListener('change', function() {
                this.dataset.manual = 'true';
            });
        }

        if (btnSyncJam) {
            btnSyncJam.addEventListener('click', function(e) {
                e.preventDefault();
                isUserShiftModified = false;
                if (tanggalInput) delete tanggalInput.dataset.manual;
                setClockMode(true);
            });
        }

        // ==========================================
        // AUTO-COMPLETE & AUTO-CORRECT NOPOL TRUK
        // (Dari tabel container_lolo)
        // ==========================================
        const rawNopols = @json($registeredNopols ?? []);
        const nopolDropdown = document.getElementById('rec-nopol-dropdown');
        const nopolOptionsList = document.getElementById('rec-nopol-options-list');
        const nopolMatchCount = document.getElementById('rec-nopol-match-count');
        const nopolToggleBtn = document.getElementById('toggle-rec-nopol-dropdown');
        const nopolDropdownIcon = document.getElementById('rec-nopol-dropdown-icon');
        const nopolWrapper = document.getElementById('rec-nopol-search-wrapper');
        const nopolBadge = document.getElementById('rec-nopol-badge');
        const nopolHelpText = document.getElementById('rec-nopol-help-text');
        const nopolIcon = document.getElementById('rec-nopol-icon');

        let highlightedNopolIndex = -1;
        let currentFilteredNopols = [];

        function cleanNopol(str) {
            return String(str || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
        }

        // Auto-correct format standar nopol Indonesia (contoh: "b9283uxt" -> "B 9283 UXT")
        function formatNopolStandard(str) {
            if (!str) return '';
            const clean = cleanNopol(str);
            const m = clean.match(/^([A-Z]{1,2})(\d{1,4})([A-Z]{0,3})$/);
            if (m) {
                return m[3] ? `${m[1]} ${m[2]} ${m[3]}` : `${m[1]} ${m[2]}`;
            }
            return String(str).toUpperCase().trim();
        }

        function findMatchingRegisteredNopol(str) {
            const clean = cleanNopol(str);
            if (!clean) return null;
            return rawNopols.find(n => cleanNopol(n) === clean) || null;
        }

        function updateNopolBadge(val) {
            if (!nopolBadge) return;
            const clean = cleanNopol(val);
            if (!clean) {
                nopolBadge.className = 'd-none';
                if (nopolHelpText) nopolHelpText.textContent = 'Otomatis cek & auto-correct dari tabel container_lolo. Nopol baru otomatis tersimpan.';
                if (nopolIcon) nopolIcon.className = 'fa-solid fa-truck fs-xs text-body-secondary';
                return;
            }

            const matched = findMatchingRegisteredNopol(val);
            if (matched) {
                nopolBadge.className = 'd-inline-flex align-items-center gap-1 fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success border border-success-subtle';
                nopolBadge.innerHTML = '<i class="fa-solid fa-check fs-2xs"></i> Terdaftar di LoLo';
                if (nopolHelpText) nopolHelpText.textContent = `✓ Nomor polisi terdaftar di tabel container_lolo (${matched}).`;
                if (nopolIcon) nopolIcon.className = 'fa-solid fa-truck fs-xs text-success';
            } else {
                nopolBadge.className = 'd-inline-flex align-items-center gap-1 fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-cyan text-primary border border-info-subtle';
                nopolBadge.innerHTML = '<i class="fa-solid fa-plus fs-2xs"></i> Data Baru';
                if (nopolHelpText) nopolHelpText.textContent = 'Nomor polisi baru (belum di tabel container_lolo). Akan otomatis tersimpan sebagai armada baru.';
                if (nopolIcon) nopolIcon.className = 'fa-solid fa-truck fs-xs text-primary';
            }
        }

        function isNopolDropdownOpen() {
            return nopolDropdown && !nopolDropdown.classList.contains('d-none');
        }

        function openNopolDropdown() {
            if (!nopolDropdown) return;
            renderNopolDropdown(nopolInput?.value || '');
            nopolDropdown.classList.remove('d-none');
            if (nopolDropdownIcon) nopolDropdownIcon.classList.add('rotate-180');
        }

        function closeNopolDropdown() {
            if (!nopolDropdown) return;
            nopolDropdown.classList.add('d-none');
            if (nopolDropdownIcon) nopolDropdownIcon.classList.remove('rotate-180');
            highlightedNopolIndex = -1;
        }

        function renderNopolDropdown(query = '') {
            if (!nopolOptionsList) return;
            const cleanQuery = cleanNopol(query);

            let matches = [];
            if (!cleanQuery) {
                matches = rawNopols;
            } else {
                matches = rawNopols.filter(n => cleanNopol(n).includes(cleanQuery));
            }

            currentFilteredNopols = matches.slice(0, 50);
            highlightedNopolIndex = currentFilteredNopols.length > 0 ? 0 : -1;

            if (nopolMatchCount) {
                nopolMatchCount.textContent = cleanQuery
                    ? `Ditemukan ${matches.length} nopol di container_lolo`
                    : `Menampilkan ${currentFilteredNopols.length} nopol dari container_lolo`;
            }

            if (currentFilteredNopols.length === 0) {
                const formattedNew = formatNopolStandard(query);
                nopolOptionsList.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary">
                        <span class="text-body-secondary d-block mb-1">Nopol "${escapeHtml(query)}" belum terdaftar di container_lolo</span>
                        <div class="mt-1 px-3 py-2 rounded-3 surface-soft-cyan text-primary fw-semibold cursor-pointer d-flex align-items-center justify-content-center gap-2"
                             onclick="selectNopol('${escapeHtml(formattedNew)}')">
                            <i class="fa-solid fa-plus fs-2xs"></i>
                            <span>Gunakan <strong>${escapeHtml(formattedNew)}</strong> sebagai data baru</span>
                        </div>
                    </div>
                `;
                return;
            }

            let html = '';
            currentFilteredNopols.forEach((n, idx) => {
                const isFirst = (idx === 0);
                const activeClass = isFirst ? 'bg-body-tertiary text-primary fw-semibold' : 'text-body';
                html += `
                    <div class="nopol-option-item px-3 py-2 fs-xs font-monospace ${activeClass} cursor-pointer d-flex align-items-center justify-content-between border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-truck fs-2xs text-body-secondary"></i>
                            <span class="fw-bold">${escapeHtml(n)}</span>
                        </div>
                        <span class="fs-2xs px-2 py-1 rounded-2 surface-soft-emerald text-success fw-semibold">LoLo</span>
                    </div>
                `;
            });

            // Jika ada input dan belum ada match persis, sediakan opsi simpan sebagai data baru
            const exactMatch = rawNopols.some(n => cleanNopol(n) === cleanQuery);
            if (cleanQuery && !exactMatch) {
                const formattedNew = formatNopolStandard(query);
                html += `
                    <div class="px-3 py-2 fs-xs surface-soft-cyan text-primary cursor-pointer d-flex align-items-center justify-content-between border-top border-info-subtle"
                         onclick="selectNopol('${escapeHtml(formattedNew)}')">
                        <span><i class="fa-solid fa-plus me-1"></i> Gunakan <strong>${escapeHtml(formattedNew)}</strong> (Data Baru)</span>
                        <span class="fs-2xs fw-semibold text-primary bg-body px-2 py-1 rounded-2">Simpan Baru</span>
                    </div>
                `;
            }

            nopolOptionsList.innerHTML = html;

            nopolOptionsList.querySelectorAll('.nopol-option-item').forEach(itemEl => {
                itemEl.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    selectNopol(currentFilteredNopols[idx]);
                });

                itemEl.addEventListener('mouseenter', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    updateHighlightedNopolIndex(idx);
                });
            });
        }

        function updateHighlightedNopolIndex(newIdx) {
            highlightedNopolIndex = newIdx;
            const items = nopolOptionsList.querySelectorAll('.nopol-option-item');
            items.forEach((it, i) => {
                if (i === highlightedNopolIndex) {
                    it.classList.add('bg-body-tertiary', 'text-primary', 'fw-semibold');
                    it.classList.remove('bs-noop', 'text-body');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('bg-body-tertiary', 'text-primary', 'fw-semibold');
                    it.classList.add('text-body');
                }
            });
        }

        function selectNopol(val) {
            if (!nopolInput) return;
            const formatted = formatNopolStandard(val);
            nopolInput.value = formatted;
            highlightElement(nopolInput);
            updateNopolBadge(formatted);
            closeNopolDropdown();
        }

        window.selectNopol = selectNopol;

        if (nopolInput) {
            nopolInput.addEventListener('input', function() {
                const val = this.value;
                updateNopolBadge(val);
                renderNopolDropdown(val);
                if (!isNopolDropdownOpen()) {
                    openNopolDropdown();
                }
            });

            nopolInput.addEventListener('focus', function() {
                openNopolDropdown();
            });

            // Auto-correct saat user berpindah field (blur)
            nopolInput.addEventListener('blur', function() {
                setTimeout(() => {
                    const val = this.value.trim();
                    if (val) {
                        const matched = findMatchingRegisteredNopol(val);
                        this.value = matched || formatNopolStandard(val);
                        updateNopolBadge(this.value);
                    }
                }, 200);
            });

            nopolInput.addEventListener('keydown', function(e) {
                if (!isNopolDropdownOpen()) {
                    if (e.key === 'ArrowDown' || e.key === 'Enter') {
                        openNopolDropdown();
                        return;
                    }
                }

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (currentFilteredNopols.length > 0) {
                        const nextIdx = (highlightedNopolIndex + 1) % currentFilteredNopols.length;
                        updateHighlightedNopolIndex(nextIdx);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (currentFilteredNopols.length > 0) {
                        const prevIdx = (highlightedNopolIndex - 1 + currentFilteredNopols.length) % currentFilteredNopols.length;
                        updateHighlightedNopolIndex(prevIdx);
                    }
                } else if (e.key === 'Enter') {
                    if (isNopolDropdownOpen() && highlightedNopolIndex >= 0 && highlightedNopolIndex < currentFilteredNopols.length) {
                        e.preventDefault();
                        selectNopol(currentFilteredNopols[highlightedNopolIndex]);
                    } else {
                        e.preventDefault();
                        const val = this.value.trim();
                        const matched = findMatchingRegisteredNopol(val);
                        selectNopol(matched || formatNopolStandard(val));
                    }
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeNopolDropdown();
                }
            });
        }

        nopolToggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isNopolDropdownOpen()) {
                closeNopolDropdown();
            } else {
                nopolInput?.focus();
                openNopolDropdown();
            }
        });

        document.addEventListener('click', function(e) {
            if (nopolWrapper && !nopolWrapper.contains(e.target)) {
                closeNopolDropdown();
            }
        });

        if (nopolInput && nopolInput.value) {
            updateNopolBadge(nopolInput.value);
        }

        // ==========================================
        // VESSEL (KAPAL & VOYAGE) AUTOFILL & AUTO-SAVE DARI CONTAINER_LOLO
        // ==========================================
        const recVesselDropdown = document.getElementById('rec-vessel-dropdown');
        const recVesselOptionsList = document.getElementById('rec-vessel-options-list');
        const recVesselMatchCount = document.getElementById('rec-vessel-match-count');
        const recVesselToggleBtn = document.getElementById('toggle-rec-vessel-dropdown');
        const recVesselDropdownIcon = document.getElementById('rec-vessel-dropdown-icon');
        const recVesselWrapper = document.getElementById('rec-vessel-search-wrapper');
        const recVesselBadge = document.getElementById('rec-vessel-badge');
        const recVesselHelpText = document.getElementById('rec-vessel-help-text');
        const recVesselIcon = document.getElementById('rec-vessel-icon');

        let highlightedRecVesselIndex = -1;
        let currentFilteredRecVessels = [];

        function cleanRecVessel(str) {
            return String(str || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
        }

        function formatRecVesselStandard(raw) {
            return String(raw || '').trim().replace(/\s+/g, ' ');
        }

        function findMatchingRegisteredRecVessel(inputStr) {
            const cleanIn = cleanRecVessel(inputStr);
            if (!cleanIn) return null;
            for (const v of rawRecVessels) {
                if (cleanRecVessel(v) === cleanIn) return v;
            }
            return null;
        }

        function updateRecVesselBadge(val) {
            if (!recVesselBadge) return;
            const trimmed = String(val || '').trim();
            if (!trimmed || trimmed === '-') {
                recVesselBadge.classList.add('d-none');
                if (recVesselHelpText) recVesselHelpText.textContent = 'Ambil otomatis dari kolom vessel container_lolo. Nama kapal & voyage baru otomatis tersimpan.';
                if (recVesselIcon) recVesselIcon.className = 'fa-solid fa-ship fs-xs text-body-secondary';
                return;
            }

            const matched = findMatchingRegisteredRecVessel(trimmed);
            if (matched) {
                recVesselBadge.className = 'fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-cyan text-primary border border-info-subtle d-inline-flex align-items-center gap-1';
                recVesselBadge.innerHTML = '<i class="fa-solid fa-circle-check text-primary"></i> Terdaftar di container_lolo';
                recVesselBadge.classList.remove('d-none');
                if (recVesselHelpText) recVesselHelpText.textContent = 'Kapal & voyage ditemukan pada data tabel container_lolo.';
                if (recVesselIcon) recVesselIcon.className = 'fa-solid fa-ship fs-xs text-primary';
            } else {
                recVesselBadge.className = 'fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-amber text-warning border border-warning-subtle d-inline-flex align-items-center gap-1';
                recVesselBadge.innerHTML = '<i class="fa-solid fa-plus text-warning"></i> Kapal & Voyage Baru';
                recVesselBadge.classList.remove('d-none');
                if (recVesselHelpText) recVesselHelpText.textContent = 'Kapal & voyage baru akan otomatis tersimpan sebagai data baru saat submit.';
                if (recVesselIcon) recVesselIcon.className = 'fa-solid fa-ship fs-xs text-warning';
            }
        }

        function isRecVesselDropdownOpen() {
            return recVesselDropdown && !recVesselDropdown.classList.contains('d-none');
        }

        function openRecVesselDropdown() {
            if (!recVesselDropdown) return;
            renderRecVesselDropdown(vesselInput?.value || '');
            recVesselDropdown.classList.remove('d-none');
            if (recVesselDropdownIcon) recVesselDropdownIcon.classList.add('rotate-180');
        }

        function closeRecVesselDropdown() {
            if (!recVesselDropdown) return;
            recVesselDropdown.classList.add('d-none');
            if (recVesselDropdownIcon) recVesselDropdownIcon.classList.remove('rotate-180');
            highlightedRecVesselIndex = -1;
        }

        function renderRecVesselDropdown(query = '') {
            if (!recVesselOptionsList) return;
            const cleanQuery = cleanRecVessel(query);
            const rawQueryLower = query.toLowerCase().trim();

            let matches = [];
            if (!cleanQuery) {
                matches = rawRecVessels;
            } else {
                matches = rawRecVessels.filter(v => cleanRecVessel(v).includes(cleanQuery) || v.toLowerCase().includes(rawQueryLower));
            }

            currentFilteredRecVessels = matches.slice(0, 50);
            highlightedRecVesselIndex = currentFilteredRecVessels.length > 0 ? 0 : -1;

            if (recVesselMatchCount) {
                recVesselMatchCount.textContent = cleanQuery
                    ? `Ditemukan ${matches.length} kapal di container_lolo`
                    : `Menampilkan ${currentFilteredRecVessels.length} kapal dari container_lolo`;
            }

            if (currentFilteredRecVessels.length === 0) {
                const formattedNew = formatRecVesselStandard(query);
                recVesselOptionsList.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary">
                        <span class="text-body-secondary d-block mb-1">Kapal "${escapeHtml(query)}" belum ada di container_lolo</span>
                        <div class="mt-1 px-3 py-2 rounded-3 surface-soft-cyan text-primary fw-semibold cursor-pointer d-flex align-items-center justify-content-center gap-2"
                             onclick="selectRecVessel('${escapeHtml(formattedNew)}')">
                            <i class="fa-solid fa-plus fs-2xs"></i>
                            <span>Gunakan <strong>${escapeHtml(formattedNew)}</strong> sebagai data baru</span>
                        </div>
                    </div>
                `;
                return;
            }

            let html = '';
            currentFilteredRecVessels.forEach((v, idx) => {
                const isFirst = (idx === 0);
                const activeClass = isFirst ? 'bg-body-tertiary text-primary fw-semibold' : 'text-body';
                html += `
                    <div class="rec-vessel-option-item px-3 py-2 fs-xs ${activeClass} cursor-pointer d-flex align-items-center justify-content-between border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center gap-2 text-truncate">
                            <i class="fa-solid fa-ship fs-2xs text-body-secondary"></i>
                            <span class="fw-bold">${escapeHtml(v)}</span>
                        </div>
                        <span class="fs-2xs px-2 py-1 rounded-2 surface-soft-cyan text-primary fw-semibold flex-shrink-0 ms-2">LoLo</span>
                    </div>
                `;
            });

            const exactMatch = rawRecVessels.some(v => cleanRecVessel(v) === cleanQuery);
            if (cleanQuery && !exactMatch) {
                const formattedNew = formatRecVesselStandard(query);
                html += `
                    <div class="px-3 py-2 fs-xs surface-soft-cyan text-primary cursor-pointer d-flex align-items-center justify-content-between border-top border-info-subtle"
                         onclick="selectRecVessel('${escapeHtml(formattedNew)}')">
                        <span><i class="fa-solid fa-plus me-1"></i> Gunakan <strong>${escapeHtml(formattedNew)}</strong> (Data Baru)</span>
                        <span class="fs-2xs text-primary fw-medium">Simpan Baru</span>
                    </div>
                `;
            }

            recVesselOptionsList.innerHTML = html;

            recVesselOptionsList.querySelectorAll('.rec-vessel-option-item').forEach(itemEl => {
                itemEl.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    selectRecVessel(currentFilteredRecVessels[idx]);
                });

                itemEl.addEventListener('mouseenter', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    updateHighlightedRecVesselIndex(idx);
                });
            });
        }

        function updateHighlightedRecVesselIndex(newIdx) {
            highlightedRecVesselIndex = newIdx;
            const items = recVesselOptionsList?.querySelectorAll('.rec-vessel-option-item') || [];
            items.forEach((it, i) => {
                if (i === highlightedRecVesselIndex) {
                    it.classList.add('bg-body-tertiary', 'text-primary', 'fw-semibold');
                    it.classList.remove('bs-noop', 'text-body');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('bg-body-tertiary', 'text-primary', 'fw-semibold');
                    it.classList.add('text-body');
                }
            });
        }

        function selectRecVessel(val) {
            if (!vesselInput) return;
            const finalVal = formatRecVesselStandard(val);
            vesselInput.value = finalVal;
            highlightElement(vesselInput);
            updateRecVesselBadge(finalVal);
            closeRecVesselDropdown();
        }

        window.selectRecVessel = selectRecVessel;

        if (vesselInput) {
            vesselInput.addEventListener('input', function() {
                const val = this.value;
                updateRecVesselBadge(val);
                renderRecVesselDropdown(val);
                if (!isRecVesselDropdownOpen()) {
                    openRecVesselDropdown();
                }
            });

            vesselInput.addEventListener('focus', function() {
                openRecVesselDropdown();
            });

            vesselInput.addEventListener('blur', function() {
                setTimeout(() => {
                    const val = this.value.trim();
                    if (val) {
                        const matched = findMatchingRegisteredRecVessel(val);
                        this.value = matched || formatRecVesselStandard(val);
                        updateRecVesselBadge(this.value);
                    }
                }, 200);
            });

            vesselInput.addEventListener('keydown', function(e) {
                if (!isRecVesselDropdownOpen()) {
                    if (e.key === 'ArrowDown' || e.key === 'Enter') {
                        openRecVesselDropdown();
                        return;
                    }
                }

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (currentFilteredRecVessels.length > 0) {
                        const nextIdx = (highlightedRecVesselIndex + 1) % currentFilteredRecVessels.length;
                        updateHighlightedRecVesselIndex(nextIdx);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (currentFilteredRecVessels.length > 0) {
                        const prevIdx = (highlightedRecVesselIndex - 1 + currentFilteredRecVessels.length) % currentFilteredRecVessels.length;
                        updateHighlightedRecVesselIndex(prevIdx);
                    }
                } else if (e.key === 'Enter') {
                    if (isRecVesselDropdownOpen() && highlightedRecVesselIndex >= 0 && highlightedRecVesselIndex < currentFilteredRecVessels.length) {
                        e.preventDefault();
                        selectRecVessel(currentFilteredRecVessels[highlightedRecVesselIndex]);
                    } else {
                        e.preventDefault();
                        const val = this.value.trim();
                        const matched = findMatchingRegisteredRecVessel(val);
                        selectRecVessel(matched || formatRecVesselStandard(val));
                    }
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeRecVesselDropdown();
                }
            });
        }

        recVesselToggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isRecVesselDropdownOpen()) {
                closeRecVesselDropdown();
            } else {
                vesselInput?.focus();
                openRecVesselDropdown();
            }
        });

        document.addEventListener('click', function(e) {
            if (recVesselWrapper && !recVesselWrapper.contains(e.target)) {
                closeRecVesselDropdown();
            }
        });

        // Reset button listener
        document.getElementById('btn-reset-form')?.addEventListener('click', function() {
            isUserShiftModified = false;
            if (tanggalInput) delete tanggalInput.dataset.manual;
            setClockMode(true);
            setTimeout(() => {
                updateSealRequirement();
                if (nopolInput) updateNopolBadge(nopolInput.value);
            }, 50);
        });

        // Form submission check: Pastikan seal diisi jika status Full
        document.getElementById('receiving-create-form')?.addEventListener('submit', function(e) {
            const stat = (statusSelect.value || '').toLowerCase();
            const isFull = stat.includes('full') || stat.includes('load') || stat.includes('muat');
            const sealVal = (sealInput.value || '').trim();

            if (isFull && (!sealVal || sealVal === '-' || sealVal === 'SL-')) {
                e.preventDefault();
                sealInput.focus();
                sealInput.classList.add('ring-2', 'ring-rose-500', 'border', 'border-danger-subtle');
                alert('Kontainer berstatus Full / Loaded: Nomor seal (segel) wajib diisi sebelum menyimpan data gate-in.');
            }
        });
    });
</script>
@endsection
