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
    $defaultBack = route('super.container_delivery');

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif ($previousUrl && $previousUrl !== $currentUrl && !str_contains($previousUrl, '/create') && !str_contains($previousUrl, '/delivery/store')) {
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
                <a href="{{ route('super.container_delivery') }}" class="">Delivery (Gate Out)</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-success">Form Input</span>
            </div>
            <h1 class="fs-3 fw-bold text-body mt-1">Form Pencatatan Delivery (Gate Out)</h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                <i class="fa-solid fa-arrow-up-right"></i> Outbound Dispatch
            </span>
            <button type="button" onclick="showFifoQueueInfoModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold surface-soft-amber text-warning border border-warning-subtle cursor-pointer">
                <i class="fa-solid fa-layer-group text-warning"></i> Status FIFO Depo
            </button>
            <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-xmark text-body-secondary"></i>
                <span>Batal</span>
            </button>
        </div>
    </div>

    <!-- Alert Messages (Error / Success) -->
    <!-- FIFO Policy Announcement Banner -->
    @php
        $priorityGroup = $fifoQueue['priority_group'] ?? null;
        $priorityBlkCode = $fifoQueue['priority_block_code'] ?? 'A';
    @endphp
    @if($priorityGroup)
    <div class="p-3 rounded-4 border border-warning-subtle text-warning shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0 shadow-sm">
                <i class="fa-solid fa-boxes-packing fs-sm"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold btn-amber text-body text-uppercase">
                        <i class="fa-solid fa-star fs-2xs"></i> SOP FIFO Yard Aktif
                    </span>
                    <span class="fs-xs fw-bold text-warning">
                        Prioritas Pengambilan Empty: <span class="text-decoration-underline decoration-amber-400 fw-bold">{{ $priorityGroup['block_name'] }}</span> ({{ $priorityGroup['vessel_name'] }})
                    </span>
                </div>
                <p class="fs-xs text-warning mt-1 lh-lg">
                    Sistem mewajibkan menghabiskan kontainer empty dari bongkaran kapal lama (<strong>{{ $priorityGroup['vessel_name'] }}</strong>, masuk <strong>{{ $priorityGroup['discharge_date_formatted'] }}</strong>, sisa <strong>{{ $priorityGroup['total_empty'] }} box</strong>) terlebih dahulu. Pengambilan dari blok kapal baru otomatis <strong>terkunci (tidak bisa submit)</strong> sampai blok kapal lama tuntas.
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <button type="button" onclick="showFifoQueueInfoModal()" class="px-3 py-2 rounded-3 bg-body border border-warning-subtle text-warning fs-xs fw-bold shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-list-ol text-warning"></i>
                <span>Lihat Urutan Antrean</span>
            </button>
        </div>
    </div>
    @endif

    <!-- 2. Form Card -->
    <div class="bg-body rounded-4 shadow-sm border border-secondary-subtle overflow-hidden">
        <!-- Form Header Banner -->
        <div class="px-3 py-3 bg-gradient-emerald text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white fs-5">
                    <i class="fa-solid fa-truck-arrow-right"></i>
                </div>
                <div>
                    <h2 class="fw-bold fs-6">Data Pengeluaran Kontainer Dari Depo</h2>
                    <p class="fs-xs text-success">Pilih kontainer / prefix untuk auto-fill data. Wajib nomor RO untuk status Empty dan DO untuk status Full.</p>
                </div>
            </div>
            <span id="header-shift-badge" class="d-none d-sm-inline-flex align-items-center gap-2 px-3 py-1 rounded-2 fs-xs fw-semibold bg-body text-white backdrop-blur-xs">
                <span class="w-1.5 h-1.5 rounded-pill bg-emerald-400 animate-pulse"></span>
                <span id="header-shift-text">Shift Operasional: {{ $currentShift }} (Aktif)</span>
            </span>
        </div>

        <!-- Form Body -->
        <form id="delivery-form" action="{{ route('super.container_delivery_store') }}" method="POST" class="p-3 p-sm-5 bs-stack-5" onsubmit="return handleDeliverySubmit(event)">
            @csrf
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- Hidden Fields untuk Supervisor Override FIFO -->
            <input type="hidden" id="fifo-override-flag" name="fifo_override" value="0">
            <input type="hidden" id="fifo-override-reason" name="fifo_override_reason" value="">

            <!-- Section 1: Informasi Waktu & Shift -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">1</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Waktu Pengeluaran & Shift Kerja</h3>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="del-tanggal" class="d-block fs-xs fw-bold text-body-secondary">
                                Tanggal Keluar (Gate-Out) <span class="text-danger">*</span>
                            </label>
                            <span id="del-tanggal-shift-badge" class="{{ $currentShift === 'Shift 3' ? 'd-inline-flex' : 'd-none' }} align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                <i class="fa-solid fa-moon fs-2xs"></i> Shift 3 (H-1)
                            </span>
                        </div>
                        <input type="date" id="del-tanggal" name="tanggal" required value="{{ old('tanggal', $defaultTanggal) }}"
                            class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                        <p class="fs-2xs mt-1 d-flex align-items-center justify-content-between" id="del-tanggal-shift-hint">
                            @if($currentShift === 'Shift 3')
                                <span class="text-warning fw-semibold"><i class="fa-solid fa-moon me-1"></i>Shift 3: Hari kemarin ({{ date('d/m/Y', strtotime('-1 day')) }}).</span>
                                <span class="text-body-secondary">Penagihan: Hari ini ({{ date('d/m/Y') }})</span>
                            @else
                                <span class="text-body-secondary">Operasional & penagihan terhitung tanggal hari ini ({{ date('d/m/Y') }}).</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="del-jam" class="d-block fs-xs fw-bold text-body-secondary">
                                Jam Keluar <span class="text-danger">*</span>
                            </label>
                            <span id="del-jam-badge" class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border border-success-subtle" title="Waktu berjalan secara real-time">
                                <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                                <span id="del-jam-badge-text">Realtime Live</span>
                            </span>
                        </div>
                        <div class="position-relative">
                            <input type="text" id="del-jam" name="jam_out" required value="{{ old('jam_out', date('H:i:s') . ' WIB') }}"
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-success">
                                <i class="fa-regular fa-clock fs-xs"></i>
                            </div>
                            <button type="button" id="btn-sync-realtime-del-jam" class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center fs-xs fw-semibold text-success cursor-pointer" title="Sinkronkan kembali ke waktu realtime">
                                <i class="fa-solid fa-rotate me-1 fs-2xs"></i> Live
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="del-shift" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Shift Operasional <span class="text-danger">*</span>
                        </label>
                        <select id="del-shift" name="shift" required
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
                    <div class="w-6 h-6 rounded-2 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">2</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Identitas & Spesifikasi Kontainer</h3>
                </div>

                <!-- Baris 1: Nomor Kontainer (Kiri) & Customer / Shipping Line (Kanan) -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="del-container-num" class="d-block fs-xs fw-bold text-body-secondary">
                                Nomor Kontainer (Prefix + Nomor Serial) <span class="text-danger">*</span>
                            </label>
                            <span class="fs-2xs text-success fw-semibold cursor-pointer" onclick="document.getElementById('del-container-num').focus()">Pilih untuk Auto-Fill</span>
                        </div>
                        <div class="position-relative" id="container-search-wrapper">
                            <input type="text" id="del-container-num" name="container_number" required autocomplete="off"
                                placeholder="Ketik atau pilih kontainer (contoh: ICCU8849201)..." value="{{ old('container_number') }}"
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase fw-bold text-body placeholder-gray-400">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-box fs-xs"></i>
                            </div>
                            <button type="button" id="toggle-container-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka / Tutup Daftar Kontainer">
                                <i class="fa-solid fa-chevron-down fs-xs" id="container-dropdown-icon"></i>
                            </button>

                            <!-- Dropdown Realtime Filter List -->
                            <div id="del-container-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-64 overflow-y-auto z-50 bs-divide-y">
                                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                    <span id="container-match-count" class="fw-medium">Memuat kontainer di yard...</span>
                                    <span class="text-success fw-semibold">Klik opsi untuk mengisi form</span>
                                </div>
                                <div id="container-options-list" class="py-1">
                                    <!-- Dynamic options rendered via JS -->
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan Container Autofill (Size, Ownership, Category, Grade) -->
                        <div id="del-container-autofill-info" class="d-none mt-2 p-2 surface-soft-emerald border border-success-subtle rounded-3 fs-2xs"></div>

                        <!-- Live Real-Time FIFO Feedback Indicator -->
                        <div id="fifo-live-status" class="mt-2 fs-xs fw-medium d-none"></div>
                    </div>

                    <div>
                        <label for="del-customer" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Customer / Shipping Line <span class="text-danger">*</span>
                        </label>
                        <select id="del-customer" name="customer" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="">-- Pilih Customer / Shipping Line (Semua) --</option>
                            @foreach($customersList as $cust)
                                <option value="{{ $cust }}" {{ old('customer') == $cust ? 'selected' : '' }}>{{ $cust }}</option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-1">Otomatis terpilih saat nomor / prefix kontainer ditentukan.</p>
                    </div>
                </div>

                <!-- Baris 2: Ukuran Size, Status Muatan, Grade Kelayakan, Tonase -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div>
                        <label for="del-size" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Ukuran Size <span class="text-danger">*</span>
                        </label>
                        <select id="del-size" name="size" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            @php
                                $sizeOptions = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                                $defaultDelSize = old('size', '40_HC');
                            @endphp
                            @if(!empty($sizeOptions) && count($sizeOptions) > 0)
                                @foreach($sizeOptions as $sz)
                                    @php
                                        $valCode = $sz->code;
                                        $szName = $sz->name;
                                        $isSelected = ($defaultDelSize === $valCode || $defaultDelSize === $sz->size_category || (strtoupper($defaultDelSize) === '40FT HC' && $valCode === '40_HC') || (strtoupper($defaultDelSize) === '20FT' && $valCode === '20_GP') || (strtoupper($defaultDelSize) === '40FT' && $valCode === '40_GP'));
                                    @endphp
                                    <option value="{{ $valCode }}" data-size-id="{{ $sz->container_size_id }}" data-category="{{ $sz->size_category }}" data-name="{{ $szName }}" data-tare-ton="{{ $sz->tare_weight_ton ?? '' }}" data-tare="{{ $sz->tare_weight ?? '' }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $szName }} ({{ $valCode }})
                                    </option>
                                @endforeach
                            @else
                                <option value="20_GP" data-tare-ton="2.40" {{ $defaultDelSize == '20_GP' || $defaultDelSize == '20ft' ? 'selected' : '' }}>20ft General Purpose (20_GP)</option>
                                <option value="40_GP" data-tare-ton="4.00" {{ $defaultDelSize == '40_GP' || $defaultDelSize == '40ft' ? 'selected' : '' }}>40ft General Purpose (40_GP)</option>
                                <option value="40_HC" data-tare-ton="4.20" {{ $defaultDelSize == '40_HC' || $defaultDelSize == '40ft HC' ? 'selected' : '' }}>40ft High Cube (40_HC)</option>
                                <option value="45_HC" data-tare-ton="5.00" {{ $defaultDelSize == '45_HC' || $defaultDelSize == '45ft HC' ? 'selected' : '' }}>45ft High Cube (45_HC)</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label for="del-status" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Status Muatan Outbound <span class="text-danger">*</span>
                        </label>
                        <select id="del-status" name="status" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                            <option value="Empty" {{ old('status', 'Empty') == 'Empty' ? 'selected' : '' }}>Empty</option>
                            <option value="Full / Loaded" {{ old('status') == 'Full / Loaded' ? 'selected' : '' }}>Full</option>
                        </select>
                    </div>

                    <div>
                        <label for="del-grade" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Grade Kelayakan <span class="text-danger">*</span>
                        </label>
                        <select id="del-grade" name="grade" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            @php
                                $gradeOptions = !empty($grades) && count($grades) > 0 ? $grades : (\App\Models\ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get());
                                $defaultDelGrade = old('grade', 'Grade A Premium');
                            @endphp
                            @if(!empty($gradeOptions) && count($gradeOptions) > 0)
                                @foreach($gradeOptions as $grd)
                                    @php
                                        $gName = $grd->container_grade_name ?? $grd->name;
                                        $isSelected = ($defaultDelGrade === $gName) || (empty(old('grade')) && str_contains(strtoupper($gName), 'PREMIUM'));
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
                        <label for="del-tonase" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Tonase (Gross Weight)
                        </label>
                        <div class="position-relative">
                            <input type="text" id="del-tonase" name="tonase" placeholder="Contoh: 2.4 Ton / 4.2 Ton" value="{{ old('tonase', '4.2 Ton') }}"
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
                        <label for="del-category" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kategori Kontainer
                        </label>
                        <select id="del-category" name="container_category_id"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="">-- Pilih Kategori Kontainer --</option>
                            @php
                                $categoryOptions = !empty($categories) && count($categories) > 0 ? $categories : (\App\Models\ContainerCategory::where('is_active', true)->orderBy('sort_order', 'asc')->get());
                            @endphp
                            @foreach($categoryOptions as $cat)
                                <option value="{{ $cat->container_category_id }}" data-code="{{ $cat->code }}" data-name="{{ $cat->name }}" {{ old('container_category_id') == $cat->container_category_id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->code }})
                                </option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-1">Data kategori dari tabel <code>container_categories</code>.</p>
                    </div>

                    <div>
                        <label for="del-ownership" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kepemilikan (Ownership)
                        </label>
                        <select id="del-ownership" name="container_ownership_id"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium">
                            <option value="">-- Pilih Kepemilikan Kontainer --</option>
                            @php
                                $ownershipOptions = !empty($ownerships) && count($ownerships) > 0 ? $ownerships : (\App\Models\ContainerOwnership::orderBy('container_ownership_id', 'asc')->get());
                            @endphp
                            @foreach($ownershipOptions as $own)
                                <option value="{{ $own->container_ownership_id }}" data-name="{{ $own->ownership_name }}" data-name2="{{ $own->ownership_name_2 }}" {{ old('container_ownership_id') == $own->container_ownership_id ? 'selected' : '' }}>
                                    {{ $own->ownership_name }}@if(!empty($own->ownership_name_2)) ({{ $own->ownership_name_2 }})@endif
                                </option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-1">Data kepemilikan dari tabel <code>container_ownership</code>.</p>
                    </div>
                </div>

                <!-- Baris 3: Nama Kapal & Voyage, dan Kolom Dinamis RO / DO / Seal -->
                <!-- Kolom Nama Kapal & Voyage (Vessel) dengan Auto-Correct & History Container LoLo -->
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="del-vessel" class="d-block fs-xs fw-bold text-body-secondary">
                            Nama Kapal & Voyage Asal Bongkaran (Vessel)
                        </label>
                        <span id="del-vessel-badge" class="d-none fs-2xs fw-semibold px-2 py-1 rounded-pill"></span>
                    </div>
                    <div class="position-relative" id="del-vessel-search-wrapper">
                        <input type="text" id="del-vessel" name="vessel" autocomplete="off"
                            placeholder="Contoh: KM ICON Bravo VOY.2601" value="{{ old('vessel', $priorityGroup['vessel_name'] ?? '') }}"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-semibold placeholder-gray-400">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i class="fa-solid fa-ship fs-xs" id="del-vessel-icon"></i>
                        </div>
                        <button type="button" id="toggle-del-vessel-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka daftar kapal terdaftar dari riwayat container_lolo">
                            <i class="fa-solid fa-chevron-down fs-xs" id="del-vessel-dropdown-icon"></i>
                        </button>

                        <!-- Dropdown List Kapal Terdaftar di History Container LoLo -->
                        <div id="del-vessel-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span id="del-vessel-match-count" class="fw-medium">Kapal dari riwayat container_lolo</span>
                                <span class="text-success fw-semibold fs-2xs">Klik untuk auto-fill</span>
                            </div>
                            <div id="del-vessel-options-list" class="py-1">
                                <!-- Dynamic Vessel Options rendered via JS -->
                            </div>
                        </div>
                    </div>
                    <p class="fs-2xs text-body-secondary mt-1 d-flex align-items-center justify-content-between">
                        <span id="del-vessel-help-text">Otomatis cek & auto-correct dari history container_lolo. Kapal/voyage baru otomatis tersimpan.</span>
                    </p>
                </div>

                <!-- Kolom Nomor RO (Release Order) - Tampil Saat Status Empty -->
                <div id="ro-field-wrapper" class="">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="del-ro" class="d-block fs-xs fw-bold text-body-secondary">
                            Nomor Release Order (RO) <span id="ro-required-indicator" class="text-danger fw-bold">*</span>
                        </label>
                        <span id="ro-status-badge" class="fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success border border-success-subtle">
                            Wajib (Kontainer Empty)
                        </span>
                    </div>
                    <div class="position-relative" id="del-ro-wrapper">
                        <input type="text" id="del-ro" name="ro_number" autocomplete="off" placeholder="Contoh: RO/2026/08/00160" value="{{ old('ro_number') }}"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-body fw-semibold">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-success">
                            <i class="fa-solid fa-file-invoice fs-xs"></i>
                        </div>
                        <button type="button" id="toggle-del-ro-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka riwayat Nomor RO dari container_lolo">
                            <i class="fa-solid fa-chevron-down fs-xs" id="del-ro-dropdown-icon"></i>
                        </button>
                        <div id="del-ro-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span id="del-ro-match-count" class="fw-medium">Riwayat RO dari container_lolo</span>
                                <span class="text-success fw-semibold fs-2xs">Klik untuk auto-fill</span>
                            </div>
                            <div id="del-ro-options-list" class="py-1"></div>
                        </div>
                    </div>
                    <p id="ro-help-text" class="fs-2xs text-success fw-medium mt-1">
                        Nomor Release Order (RO) wajib dicatat untuk pengeluaran kontainer kosong (Empty / Repo / Relokasi).
                    </p>
                </div>

                <!-- Kolom Nomor DO (Delivery Order) - Tampil Saat Status Full -->
                <div id="do-field-wrapper" class="d-none">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="del-do" class="d-block fs-xs fw-bold text-body-secondary">
                            Nomor Delivery Order (DO) <span id="do-required-indicator" class="text-danger fw-bold">*</span>
                        </label>
                        <span id="do-status-badge" class="fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-rose text-danger border border-danger-subtle">
                            Wajib (Kontainer Full)
                        </span>
                    </div>
                    <div class="position-relative" id="del-do-wrapper">
                        <input type="text" id="del-do" name="do_number" autocomplete="off" placeholder="Contoh: DO/JKT/2026/0912" value="{{ old('do_number') }}"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-success fw-bold">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-success">
                            <i class="fa-solid fa-file-signature fs-xs"></i>
                        </div>
                        <button type="button" id="toggle-del-do-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka riwayat Nomor DO dari container_lolo">
                            <i class="fa-solid fa-chevron-down fs-xs" id="del-do-dropdown-icon"></i>
                        </button>
                        <div id="del-do-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span id="del-do-match-count" class="fw-medium">Riwayat DO dari container_lolo</span>
                                <span class="text-success fw-semibold fs-2xs">Klik untuk auto-fill</span>
                            </div>
                            <div id="del-do-options-list" class="py-1"></div>
                        </div>
                    </div>
                    <p id="do-help-text" class="fs-2xs text-danger fw-medium mt-1">
                        Nomor surat jalan Delivery Order (DO) pelayaran wajib dicatat untuk kontainer Full / Loaded.
                    </p>
                </div>

                <!-- Kolom Nomor Seal (Segel) - Dinamis tampil saat Full dan tersembunyi saat Empty -->
                <div id="seal-field-wrapper" class="d-none">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="del-seal" class="d-block fs-xs fw-bold text-body-secondary">
                            Nomor Seal (Segel Delivery) <span id="seal-required-indicator" class="text-danger fw-bold">*</span>
                        </label>
                        <span id="seal-status-badge" class="fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-rose text-danger border border-danger-subtle">
                            Wajib (Kontainer Full)
                        </span>
                    </div>
                    <div class="position-relative" id="del-seal-wrapper">
                        <input type="text" id="del-seal" name="seal" autocomplete="off" placeholder="Contoh: SL-993021 (Wajib diisi)" value="{{ old('seal') }}"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-body fw-medium">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i class="fa-solid fa-lock fs-xs"></i>
                        </div>
                        <button type="button" id="toggle-del-seal-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka riwayat Nomor Seal dari container_lolo">
                            <i class="fa-solid fa-chevron-down fs-xs" id="del-seal-dropdown-icon"></i>
                        </button>
                        <div id="del-seal-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                <span id="del-seal-match-count" class="fw-medium">Riwayat Seal dari container_lolo</span>
                                <span class="text-success fw-semibold fs-2xs">Klik untuk auto-fill</span>
                            </div>
                            <div id="del-seal-options-list" class="py-1"></div>
                        </div>
                    </div>
                    <p id="seal-help-text" class="fs-2xs text-danger fw-medium mt-1">
                        Nomor segel fisik kontainer wajib dicatat jika kontainer berstatus Full / Loaded.
                    </p>
                </div>
            </div>

            <!-- Section 3: Truk Pengangkut (Armada Gate-Out) -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">3</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Truk Pengangkut (Armada Gate-Out)</h3>
                </div>

                <div class="bs-stack-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="del-nopol" class="d-block fs-xs fw-bold text-body-secondary">
                                Nomor Polisi Truk Penjemput (Nopol) <span class="text-danger">*</span>
                            </label>
                            <span id="del-nopol-badge" class="d-none fs-2xs fw-semibold px-2 py-1 rounded-pill"></span>
                        </div>
                        <div class="position-relative" id="del-nopol-search-wrapper">
                            <input type="text" id="del-nopol" name="nomor_polisi" required autocomplete="off"
                                placeholder="Contoh: B 9541 TGB" value="{{ old('nomor_polisi') }}"
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase fw-bold text-body placeholder-gray-400">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-truck fs-xs" id="del-nopol-icon"></i>
                            </div>
                            <button type="button" id="toggle-del-nopol-dropdown" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Buka daftar nopol terdaftar dari tabel container_lolo">
                                <i class="fa-solid fa-chevron-down fs-xs" id="del-nopol-dropdown-icon"></i>
                            </button>

                            <!-- Dropdown List Nopol Terdaftar di Container LoLo -->
                            <div id="del-nopol-dropdown" class="d-none position-absolute start-0 end-0 top-full mt-2 bg-body border border-secondary-subtle rounded-3 shadow-lg max-h-56 overflow-y-auto z-50 bs-divide-y">
                                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                    <span id="del-nopol-match-count" class="fw-medium">Nopol dari tabel container_lolo</span>
                                    <span class="text-success fw-semibold fs-2xs">Klik untuk auto-fill</span>
                                </div>
                                <div id="del-nopol-options-list" class="py-1">
                                    <!-- Dynamic Nopol Options rendered via JS -->
                                </div>
                            </div>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1 d-flex align-items-center justify-content-between">
                            <span id="del-nopol-help-text">Otomatis cek & auto-correct dari tabel container_lolo. Nopol baru otomatis tersimpan.</span>
                        </p>
                    </div>

                    <!-- Koordinat Ex-Yard disembunyikan dari UI namun tetap dipertahankan untuk kompatibilitas FIFO & form submit -->
                    <div id="del-yard-coordinates-wrapper" class="d-none" aria-hidden="true">
                        <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="w-9 h-9 rounded-3 surface-soft-emerald border border-success-subtle text-success d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                                    <i class="fa-solid fa-map-location-dot fs-sm"></i>
                                </div>
                                <div class="bs-stack-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <h4 class="fs-xs fw-bold text-body">Posisi Asal Yard Kontainer (Ex-Yard)</h4>
                                        <span id="yard-autofill-badge" class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-secondary text-body-secondary">
                                            <i class="fa-solid fa-info-circle fs-2xs"></i> Otomatis jika ada di Receiving
                                        </span>
                                    </div>
                                    <p class="fs-2xs text-body-secondary lh-lg" id="yard-position-info">
                                        Koordinat Blok, Slot, Row, dan Tier akan otomatis terisi jika data kontainer sudah tercatat di receiving yard.
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span id="yard-position-badge" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle text-body-secondary shadow-sm">
                                    <i class="fa-solid fa-cubes fs-xs text-success"></i>
                                    <span id="yard-position-text">Blok - • Slot - • Row - • Tier -</span>
                                </span>
                            </div>
                        </div>

                        <!-- 4 Input Grid: Blok, Slot, Row, Tier -->
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 pt-1">
                            <!-- 1. Blok Asal Yard -->
                            <div>
                                <label for="del-blok" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    Blok Yard <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <select id="del-blok" name="blok" required
                                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                                        @php
                                            $blocksList = ['Blok A', 'Blok B', 'Blok C', 'Blok D', 'Blok E', 'Blok F', 'Blok G', 'Blok H', 'Blok I', 'Blok J', 'Blok K', 'Blok L', 'Blok M'];
                                            $defaultBlok = old('blok', $priorityGroup['block_name'] ?? 'Blok A');
                                        @endphp
                                        @foreach($blocksList as $bOption)
                                            <option value="{{ $bOption }}" {{ $defaultBlok == $bOption ? 'selected' : '' }}>
                                                {{ $bOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Prioritas FIFO & alokasi yard</span>
                            </div>

                            <!-- 2. Slot Asal Yard -->
                            <div>
                                <label for="del-slot" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    Slot Asal <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <select id="del-slot" name="slot" required
                                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                                        @php $defaultSlot = old('slot', '1'); @endphp
                                        @for($s = 1; $s <= 10; $s++)
                                            <option value="{{ $s }}" {{ (string)$defaultSlot === (string)$s ? 'selected' : '' }}>
                                                Slot {{ $s }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Kolom slot membujur</span>
                            </div>

                            <!-- 3. Row Asal Yard -->
                            <div>
                                <label for="del-row" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    Row (Baris) <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <select id="del-row" name="row" required
                                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                                        @php $defaultRow = old('row', '01'); @endphp
                                        @for($r = 1; $r <= 20; $r++)
                                            @php $rFormatted = sprintf('%02d', $r); @endphp
                                            <option value="{{ $rFormatted }}" {{ (string)$defaultRow === (string)$rFormatted || (int)$defaultRow === $r ? 'selected' : '' }}>
                                                Row {{ $rFormatted }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Baris melintang lapangan</span>
                            </div>

                            <!-- 4. Tier Asal Yard -->
                            <div>
                                <label for="del-tier" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                                    Tier (Tingkat) <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <select id="del-tier" name="tier" required
                                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                                        @php $defaultTier = old('tier', '1'); @endphp
                                        <option value="1" {{ (string)$defaultTier === '1' ? 'selected' : '' }}>Tier 1 (Dasar Tanah)</option>
                                        <option value="2" {{ (string)$defaultTier === '2' ? 'selected' : '' }}>Tier 2 (Tumpukan 2)</option>
                                        <option value="3" {{ (string)$defaultTier === '3' ? 'selected' : '' }}>Tier 3 (Tumpukan 3)</option>
                                        <option value="4" {{ (string)$defaultTier === '4' ? 'selected' : '' }}>Tier 4 (Tumpukan 4)</option>
                                        <option value="5" {{ (string)$defaultTier === '5' ? 'selected' : '' }}>Tier 5 (Top Stack)</option>
                                    </select>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Level elevasi tumpukan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Catatan Pengeluaran & EIR Remarks -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                    <div class="w-6 h-6 rounded-2 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">4</div>
                    <h3 class="fs-sm fw-bold text-body text-uppercase">Catatan Pengeluaran & EIR Remarks</h3>
                </div>

                <div>
                    <label for="del-keterangan" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Keterangan Serah Terima, Driver Delivery Notes & Dokumen
                    </label>
                    <textarea id="del-keterangan" name="keterangan" rows="3" placeholder="Catatan serah terima fisik, supir / vendor ekspedisi, tujuan pelabuhan / pabrik stuffing, atau kondisi segel..."
                        class="w-100 px-3 py-3 bg-body border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400">{{ old('keterangan') }}</textarea>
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
                    <button type="submit" id="btn-submit-delivery" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-success rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Gate Out</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>

<!-- ============================================================== -->
<!-- POPUP MODAL 1: PERINGATAN PELANGGARAN FIFO YARD (DITOLAK KELUAR) -->
<!-- ============================================================== -->
<div id="fifoViolationModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeFifoModal()">
    <div class="bg-body rounded-4 max-w-2xl w-100 shadow-lg border border-danger-subtle overflow-hidden animate-in fade-in zoom-in">
        
        <!-- Modal Header Banner -->
        <div class="px-3 py-3 bg-gradient-rose text-white d-flex align-items-start justify-content-between">
            <div class="d-flex align-items-start gap-3">
                <div class="w-12 h-12 rounded-4 bg-body backdrop-blur-xs d-flex align-items-center justify-content-center text-white fs-3 flex-shrink-0 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
                </div>
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase app-modal-backdrop text-danger mb-1">
                        <i class="fa-solid fa-ban fs-2xs"></i> SOP FIFO Yard Violation
                    </span>
                    <h3 class="fs-4 fw-bold text-white lh-sm" id="fifo-modal-title">
                        Pelanggaran Aturan FIFO: Blok Kapal Lama Belum Habis!
                    </h3>
                    <p class="fs-xs text-danger mt-1">
                        Pengambilan kontainer empty dari blok kapal baru tidak dapat diproses.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeFifoModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Modal Body Content -->
        <div class="p-3 p-sm-5 bs-stack-4">

            <!-- Penjelasan Ringkas Kebijakan FIFO -->
            <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle fs-xs text-danger lh-lg d-flex align-items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-danger fs-6 mt-1 flex-shrink-0"></i>
                <div>
                    <strong class="fw-bold text-danger d-block mb-1">Kenapa pengeluaran ini ditolak?</strong>
                    <span id="fifo-modal-message">
                        Sesuai standar operasional depo (FIFO), kontainer empty yang masuk dari bongkaran kapal yang lebih lama <strong>wajib dihabiskan terlebih dahulu</strong> sampai tuntas sebelum operator diperbolehkan mengambil kontainer dari blok bongkaran kapal baru.
                    </span>
                </div>
            </div>

            <!-- Visual Comparison: Kapal Baru (Ditolak) VS Kapal Lama (Wajib Diambil) -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                
                <!-- Card 1: Kandidat yang Ditolak (Bongkaran Baru) -->
                <div class="p-3 rounded-4 bg-body-tertiary border border-2 border-dashed border-danger-subtle position-relative overflow-hidden">
                    <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-danger-subtle">
                        <span class="fs-2xs fw-bold text-danger text-uppercase d-flex align-items-center gap-2">
                            <i class="fa-solid fa-xmark-circle"></i> Pilihan Anda (Ditolak)
                        </span>
                        <span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-rose text-danger">
                            Bongkaran Baru
                        </span>
                    </div>
                    <div class="mt-3 bs-stack-2 fs-xs">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <span class="text-body-secondary">No. Kontainer:</span>
                            <strong class="font-monospace fw-bold text-body fs-sm" id="fifo-modal-cand-num">-</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">Lokasi Asal:</span>
                            <span class="fw-bold text-danger" id="fifo-modal-cand-block">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">Nama Kapal:</span>
                            <span class="fw-semibold text-body text-truncate max-w-[140px]" id="fifo-modal-cand-vessel">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">Tgl Bongkaran:</span>
                            <span class="fw-medium text-body-secondary" id="fifo-modal-cand-date">-</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Blok Kapal Lama (Wajib Dihabiskan Terlebih Dahulu) -->
                <div class="p-3 rounded-4 border border-2 border-success-subtle position-relative overflow-hidden shadow-sm">
                    <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-success-subtle">
                        <span class="fs-2xs fw-bold text-success text-uppercase d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-success"></i> Prioritas FIFO (Wajib)
                        </span>
                        <span class="px-2 py-1 rounded-2 fs-2xs fw-bold bg-success text-white animate-pulse">
                            Bongkaran Lama
                        </span>
                    </div>
                    <div class="mt-3 bs-stack-2 fs-xs">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <span class="text-success fw-semibold">Nama Kapal:</span>
                            <strong class="fw-bold text-success text-truncate max-w-[140px]" id="fifo-modal-old-vessel">-</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-success fw-semibold">Lokasi Blok:</span>
                            <span class="fw-bold text-success surface-soft-emerald px-2 py-1 rounded-2" id="fifo-modal-old-block">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-success fw-semibold">Tgl Bongkaran:</span>
                            <span class="fw-bold text-success" id="fifo-modal-old-date">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-1 border-top border-success-subtle">
                            <span class="text-success fw-bold">Sisa Stok Empty:</span>
                            <strong class="fs-sm fw-bold text-warning font-monospace" id="fifo-modal-old-remaining">0 Box</strong>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Rekomendasi Kontainer dari Blok Lama yang Bisa Langsung Diambil -->
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2">
                        <i class="fa-solid fa-arrow-down-short-wide text-success"></i>
                        <span>Pilih Kontainer Empty dari Blok Kapal Lama (Solusi Otomatis):</span>
                    </h4>
                    <span class="fs-2xs text-body-secondary">Klik untuk langsung memilih</span>
                </div>

                <div id="fifo-modal-recommendations" class="bs-stack-2 max-h-44 overflow-y-auto pe-1">
                    <!-- Dynamic Recommendation Cards populated by JS -->
                </div>
            </div>

            <!-- Accordion / Toggle: Otorisasi Khusus Supervisor (Emergency Override) -->
            <div class="pt-3 border-top border-secondary-subtle">
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                    <label class="d-flex align-items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="check-supervisor-override" onchange="toggleSupervisorOverride(this.checked)" class="border w-4 h-4 rounded-2 text-danger border-secondary-subtle">
                        <span class="fs-xs fw-bold text-body">
                            Saya memiliki Otorisasi Khusus Supervisor / Kondisi Darurat untuk Bypass FIFO
                        </span>
                    </label>

                    <div id="override-input-wrap" class="d-none mt-3 pt-3 border-top border-secondary-subtle bs-stack-2">
                        <p class="fs-2xs text-body-secondary">
                            Masukkan alasan justifikasi darurat (misal: permintaan khusus pelayaran surat DO/RO tertulis, unit sertifikasi food grade, atau relokasi mendesak). Audit trail akan dicatat permanen ke log aktivitas kontainer.
                        </p>
                        <textarea id="modal-override-reason" rows="2" placeholder="Tuliskan alasan otorisasi khusus supervisor di sini..."
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-xs text-body"></textarea>
                        
                        <button type="button" onclick="submitWithSupervisorOverride()" class="w-100 py-2 bg-danger text-white rounded-3 fs-xs fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-key"></i>
                            <span>Lanjutkan Simpan Gate Out dengan Otorisasi Supervisor</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal Footer -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between">
            <span class="fs-2xs text-body-secondary d-flex align-items-center gap-1">
                <i class="fa-solid fa-clock-rotate-left"></i> FIFO Rule Enforcement
            </span>
            <button type="button" onclick="closeFifoModal()" class="px-3 py-2 bg-body-secondary text-body fw-bold fs-xs rounded-3 cursor-pointer">
                Tutup & Perbaiki Pilihan
            </button>
        </div>

    </div>
</div>

<!-- ============================================================== -->
<!-- POPUP MODAL 2: DAFTAR LENGKAP ANTREAN FIFO YARD DEPO          -->
<!-- ============================================================== -->
<div id="fifoQueueInfoModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeFifoQueueInfoModal()">
    <div class="bg-body rounded-4 max-w-xl w-100 shadow-lg border border-warning-subtle overflow-hidden animate-in fade-in zoom-in">
        <div class="px-3 py-3 bg-gradient-amber text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div>
                    <h3 class="fw-bold fs-6">Antrean FIFO Penumpukan Empty Depo</h3>
                    <p class="fs-xs text-warning">Urutan pengeluaran kontainer kosong berdasarkan tanggal bongkaran kapal.</p>
                </div>
            </div>
            <button type="button" onclick="closeFifoQueueInfoModal()" class="text-white p-1 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-3 bs-stack-3">
            <div class="bs-stack-3 max-h-80 overflow-y-auto pe-1">
                @if(isset($fifoQueue['all_groups']) && count($fifoQueue['all_groups']) > 0)
                    @foreach($fifoQueue['all_groups'] as $index => $grp)
                        @php
                            $isFirst = ($index === 0);
                        @endphp
                        <div class="p-3 rounded-4 border {{ $isFirst ? 'border surface-soft-amber border-warning-subtle shadow-sm' : 'border bg-body-tertiary border-secondary-subtle opacity-80' }}">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="w-6 h-6 rounded-pill d-flex align-items-center justify-content-center fs-xs fw-bold {{ $isFirst ? 'btn-amber text-white' : 'bg-body-secondary text-body-secondary' }}">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <h5 class="fs-xs fw-bold text-body">{{ $grp['block_name'] }} • {{ $grp['vessel_name'] }}</h5>
                                        <span class="fs-2xs text-body-secondary">Bongkaran: {{ $grp['discharge_date_formatted'] }}</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="d-inline-block px-2 py-1 rounded-pill fs-2xs fw-bold {{ $isFirst ? 'btn-amber text-body animate-pulse' : 'bg-body-secondary text-body-secondary' }}">
                                        {{ $isFirst ? '⭐ PRIORITAS FIFO' : '🔒 TERKUNCI' }}
                                    </span>
                                    <span class="d-block fs-2xs fw-bold text-body-secondary mt-1">{{ $grp['total_empty'] }} Box Tersedia</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="py-3 text-center text-body-secondary fs-xs">
                        Belum ada data stok kontainer empty di depo.
                    </div>
                @endif
            </div>
        </div>

        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle text-end">
            <button type="button" onclick="closeFifoQueueInfoModal()" class="px-3 py-2 bg-body-secondary text-body fs-xs fw-bold rounded-3 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rawContainers = @json($masterContainers ?? []);
        const prefixMap = @json($prefixMap ?? []);
        const fifoQueueData = @json($fifoQueue ?? []);
        const receivingYardMap = @json($receivingYardMap ?? []);
        const rawDelVessels = @json($registeredVessels ?? []);
        let bypassAuthorized = false;

        const inputEl = document.getElementById('del-container-num');
        const dropdownEl = document.getElementById('del-container-dropdown');
        const listEl = document.getElementById('container-options-list');
        const countEl = document.getElementById('container-match-count');
        const toggleBtn = document.getElementById('toggle-container-dropdown');
        const dropdownIcon = document.getElementById('container-dropdown-icon');
        const wrapperEl = document.getElementById('container-search-wrapper');

        const customerSelect = document.getElementById('del-customer');
        const sizeSelect = document.getElementById('del-size');
        const gradeSelect = document.getElementById('del-grade');
        const categorySelect = document.getElementById('del-category');
        const ownershipSelect = document.getElementById('del-ownership');
        const statusSelect = document.getElementById('del-status');
        const tonaseInput = document.getElementById('del-tonase');
        const vesselInput = document.getElementById('del-vessel');
        const nopolInput = document.getElementById('del-nopol');

        // Vessel Auto-Complete & Auto-Correct Elements
        const delVesselInput = document.getElementById('del-vessel');
        const delVesselDropdown = document.getElementById('del-vessel-dropdown');
        const delVesselOptionsList = document.getElementById('del-vessel-options-list');
        const delVesselMatchCount = document.getElementById('del-vessel-match-count');
        const delVesselToggleBtn = document.getElementById('toggle-del-vessel-dropdown');
        const delVesselDropdownIcon = document.getElementById('del-vessel-dropdown-icon');
        const delVesselWrapper = document.getElementById('del-vessel-search-wrapper');
        const delVesselBadge = document.getElementById('del-vessel-badge');
        const delVesselHelpText = document.getElementById('del-vessel-help-text');
        const delVesselIcon = document.getElementById('del-vessel-icon');

        // Fields RO vs DO vs Seal
        const roWrapper = document.getElementById('ro-field-wrapper');
        const roInput = document.getElementById('del-ro');
        const doWrapper = document.getElementById('do-field-wrapper');
        const doInput = document.getElementById('del-do');
        const sealWrapper = document.getElementById('seal-field-wrapper');
        const sealInput = document.getElementById('del-seal');

        // Yard Coordinates (Blok, Slot, Row, Tier)
        const delBlokInput = document.getElementById('del-blok');
        const delSlotInput = document.getElementById('del-slot');
        const delRowInput = document.getElementById('del-row');
        const delTierInput = document.getElementById('del-tier');
        const yardPositionText = document.getElementById('yard-position-text');
        const yardPositionInfo = document.getElementById('yard-position-info');
        const yardAutofillBadge = document.getElementById('yard-autofill-badge');
        const delYardCoordinatesWrapper = document.getElementById('del-yard-coordinates-wrapper');

        // Helper untuk memilih nilai select atau menambahkan opsi baru jika nilai kustom
        function setSelectValueOrAdd(selectEl, value, labelPrefix = '') {
            if (!selectEl || value === undefined || value === null || value === '' || value === '-') return false;
            const strVal = String(value).trim();
            const upperVal = strVal.toUpperCase();

            let foundIndex = -1;
            for (let i = 0; i < selectEl.options.length; i++) {
                const opt = selectEl.options[i];
                const optVal = String(opt.value).trim().toUpperCase();
                const optText = String(opt.text).trim().toUpperCase();
                if (optVal === upperVal || optText === upperVal || 
                    (labelPrefix && (optVal.includes(upperVal) || optText.includes(upperVal)))) {
                    foundIndex = i;
                    break;
                }
            }

            if (foundIndex >= 0) {
                selectEl.selectedIndex = foundIndex;
                return true;
            } else {
                const newOpt = document.createElement('option');
                newOpt.value = strVal;
                newOpt.text = labelPrefix ? `${labelPrefix} ${strVal}` : strVal;
                selectEl.appendChild(newOpt);
                selectEl.value = strVal;
                return true;
            }
        }

        // Update display teks dan badge status penataan yard
        function updateYardPositionDisplay(isFromReceiving = false) {
            const b = delBlokInput ? delBlokInput.value : '-';
            const s = delSlotInput ? delSlotInput.value : '-';
            const r = delRowInput ? delRowInput.value : '-';
            const t = delTierInput ? delTierInput.value : '-';

            if (yardPositionText) {
                yardPositionText.textContent = `${b} • Slot ${s} • Row ${r} • Tier ${t}`;
            }

            if (isFromReceiving) {
                if (yardAutofillBadge) {
                    yardAutofillBadge.className = 'd-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle shadow-sm';
                    yardAutofillBadge.innerHTML = '<i class="fa-solid fa-circle-check text-success"></i> Terisi Otomatis dari Receiving';
                }
                if (yardPositionInfo) {
                    yardPositionInfo.innerHTML = `Koordinat asal yard <strong>otomatis terdeteksi dari data receiving</strong> kontainer ini: <strong>${escapeHtml(b)}</strong>, <strong>Slot ${escapeHtml(s)}</strong>, <strong>Row ${escapeHtml(r)}</strong>, <strong>Tier ${escapeHtml(t)}</strong>.`;
                }
                highlightElement(delBlokInput);
                highlightElement(delSlotInput);
                highlightElement(delRowInput);
                highlightElement(delTierInput);
            } else {
                if (yardAutofillBadge) {
                    yardAutofillBadge.className = 'd-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-medium bg-body-secondary text-body-secondary';
                    yardAutofillBadge.innerHTML = '<i class="fa-solid fa-pen fs-2xs text-body-secondary"></i> Lokasi Terverifikasi';
                }
                if (yardPositionInfo) {
                    yardPositionInfo.innerHTML = `Alokasi penataan yard saat ini: <strong>${escapeHtml(b)}</strong>, <strong>Slot ${escapeHtml(s)}</strong>, <strong>Row ${escapeHtml(r)}</strong>, <strong>Tier ${escapeHtml(t)}</strong>.`;
                }
            }
        }

        // ==============================================================
        // KONTROL VISIBILITAS POSISI YARD (EX-YARD)
        // Disembunyikan dulu jika nomor kontainer / prefix belum diinput di form delivery
        // ==============================================================
        function updateYardVisibility() {
            if (!delYardCoordinatesWrapper) return;
            delYardCoordinatesWrapper.classList.add('d-none');
            if (delBlokInput) delBlokInput.required = false;
            if (delSlotInput) delSlotInput.required = false;
            if (delRowInput) delRowInput.required = false;
            if (delTierInput) delTierInput.required = false;
        }

        delBlokInput?.addEventListener('change', function() {
            updateYardPositionDisplay(false);
            triggerLiveFifoCheck();
        });
        delSlotInput?.addEventListener('change', function() {
            updateYardPositionDisplay(false);
        });
        delRowInput?.addEventListener('change', function() {
            updateYardPositionDisplay(false);
        });
        delTierInput?.addEventListener('change', function() {
            updateYardPositionDisplay(false);
        });

        // Jalankan update tampilan awal koordinat yard & visibilitas
        updateYardPositionDisplay(false);
        updateYardVisibility();

        let highlightedIndex = -1;
        let currentFiltered = [];

        // ==============================================================
        // UPDATE VISIBILITAS RO vs DO vs SEAL
        // - Status Empty / Available: Tampilkan RO (Wajib), Sembunyikan DO, Sembunyikan Seal
        // - Status Full / Loaded: Tampilkan DO (Wajib), Sembunyikan RO, Tampilkan Seal (Wajib)
        // ==============================================================
        function updateRoDoSealRequirement() {
            if (!statusSelect) return;
            const stat = (statusSelect.value || '').toLowerCase();
            const isFull = stat.includes('full') || stat.includes('load') || stat.includes('muat');

            if (isFull) {
                // Tampilkan DO, sembunyikan RO
                if (doWrapper) doWrapper.classList.remove('d-none');
                if (doInput) {
                    doInput.required = true;
                    if (!doInput.value) {
                        doInput.placeholder = 'Contoh: DO/JKT/2026/0912 (Wajib diisi)';
                    }
                }

                if (roWrapper) roWrapper.classList.add('d-none');
                if (roInput) {
                    roInput.required = false;
                }

                // Tampilkan Seal
                if (sealWrapper) sealWrapper.classList.remove('d-none');
                if (sealInput) {
                    sealInput.required = true;
                    if (!sealInput.value) {
                        sealInput.placeholder = 'Contoh: SL-993021 (Wajib diisi)';
                    }
                }
            } else {
                // Tampilkan RO, sembunyikan DO
                if (roWrapper) roWrapper.classList.remove('d-none');
                if (roInput) {
                    roInput.required = true;
                    if (!roInput.value) {
                        roInput.placeholder = 'Contoh: RO/2026/08/00160 (Wajib diisi)';
                    }
                }

                if (doWrapper) doWrapper.classList.add('d-none');
                if (doInput) {
                    doInput.required = false;
                }

                // Sembunyikan Seal
                if (sealWrapper) sealWrapper.classList.add('d-none');
                if (sealInput) {
                    sealInput.required = false;
                    sealInput.value = '';
                }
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

        sizeSelect?.addEventListener('change', function() {
            updateTonaseBySizeAndStatus();
        });

        statusSelect?.addEventListener('change', function() {
            updateRoDoSealRequirement();
            updateTonaseBySizeAndStatus();
            triggerLiveFifoCheck();
        });
        updateRoDoSealRequirement();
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

        // Normalisasi data kontainer dari database & session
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
            const statusDisplay = c.status || 'Empty';
            const cust = (c.customer || c.customer_name || '').trim();
            const blok = (c.blok || c.block || '').trim();
            const displayText = `${num} (${sizeFormatted}) - ${gradeFormatted} [${statusDisplay}]`;
            const searchKey = `${num} ${sizeFormatted} ${sizeDisplay} ${ownershipDisplay} ${categoryDisplay} ${gradeFormatted} ${gradeDisplay} ${cust} ${c.customer_short_name || ''} ${c.seal || ''} ${statusDisplay} ${blok}`.toUpperCase();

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
                customer: cust,
                blok: blok
            };
        });

        const autofillInfoEl = document.getElementById('del-container-autofill-info');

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
                    <span class="text-success fw-normal">&bull;</span>
                    <span>${escapeHtml(c.ownershipDisplay || '-')}</span>
                    <span class="text-success fw-normal">&bull;</span>
                    <span>${escapeHtml(c.categoryDisplay || '-')}</span>
                    <span class="text-success fw-normal">&bull;</span>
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
            el.classList.add('ring-2', 'ring-emerald-400', 'surface-soft-emerald', 'transition-all');
            setTimeout(() => {
                el.classList.remove('ring-2', 'ring-emerald-400', 'surface-soft-emerald');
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
                    ? `Ditemukan ${filtered.length} kontainer di yard` 
                    : `Menampilkan ${currentFiltered.length} dari ${processedContainers.length} kontainer`;
            }

            if (currentFiltered.length === 0) {
                listEl.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary">
                        <i class="fa-solid fa-circle-info text-body-secondary mb-1 fs-sm d-block"></i>
                        Tidak ditemukan kontainer terdaftar dengan nomor "<span class="fw-bold text-body">${escapeHtml(cleanQuery)}</span>".<br>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Anda tetap dapat mengetik nomor kontainer secara manual, data prefix akan otomatis mendeteksi pelayaran.</span>
                    </div>
                `;
                return;
            }

            let html = '';
            currentFiltered.forEach((c, idx) => {
                const isFirst = (idx === 0);
                const activeClass = isFirst ? 'bg-body-tertiary text-success fw-semibold' : 'text-body';
                const isFull = (c.status || '').toLowerCase().includes('full') || (c.status || '').toLowerCase().includes('load');
                const badgeColor = isFull ? 'surface-soft-amber text-warning' : 'surface-soft-emerald text-success';

                html += `
                    <div class="container-option-item px-3 py-2 fs-xs font-monospace ${activeClass} cursor-pointer border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                <span class="fw-bold ${isFirst ? 'text-success' : 'text-body'}">${escapeHtml(c.container_number)}</span>
                                <span class="fs-2xs text-body-secondary">(${escapeHtml(c.sizeFormatted)})</span>
                                <span class="fs-2xs px-2 py-1 rounded-2 ${badgeColor}">${escapeHtml(c.statusDisplay)}</span>
                                ${c.blok ? `<span class="fs-2xs px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary fw-semibold">${escapeHtml(c.blok)}</span>` : ''}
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
                    it.classList.add('bg-body-tertiary', 'text-success', 'fw-semibold');
                    it.classList.remove('bs-noop', 'text-body');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('bg-body-tertiary', 'text-success', 'fw-semibold');
                    it.classList.add('text-body');
                }
            });
        }

        // Fungsi Auto-Fill saat kontainer dipilih dari master database
        function selectContainer(c) {
            if (!c) return;

            inputEl.value = (c.container_number || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            highlightElement(inputEl);
            renderContainerAutofillInfo(c);

            // 1. Auto-select Customer / Shipping Line
            if (customerSelect && (c.customer || c.customer_name || c.customer_short_name)) {
                const targetCust = (c.customer || c.customer_name || '').toUpperCase().trim();
                const custShort = (c.customer_short_name || '').toUpperCase().trim();

                for (let i = 0; i < customerSelect.options.length; i++) {
                    const opt = customerSelect.options[i];
                    const optText = (opt.text || '').toUpperCase().trim();
                    const optVal = (opt.value || '').toUpperCase().trim();
                    if (!optVal) continue;

                    if (optVal === targetCust || optText === targetCust || 
                        (custShort && (optVal.includes(custShort) || optText.includes(custShort))) ||
                        (targetCust && (optText.includes(targetCust) || targetCust.includes(optText)))) {
                        customerSelect.selectedIndex = i;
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

            // 4. Update visibilitas & kewajiban kolom RO vs DO vs Seal
            updateRoDoSealRequirement();

            // 5. Auto-fill Dokumen RO atau DO
            const currentStat = (statusSelect?.value || '').toLowerCase();
            const isFullContainer = currentStat.includes('full') || currentStat.includes('load') || currentStat.includes('muat');

            if (isFullContainer) {
                if (doInput && c.do_number && c.do_number !== '-') {
                    doInput.value = c.do_number;
                    highlightElement(doInput);
                }
                if (sealInput && c.seal && c.seal !== '-' && c.seal !== 'SL-') {
                    sealInput.value = c.seal;
                    highlightElement(sealInput);
                }
            } else {
                if (roInput && c.ro_number && c.ro_number !== '-') {
                    roInput.value = c.ro_number;
                    highlightElement(roInput);
                }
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
                if (typeof updateDelVesselBadge === 'function') {
                    updateDelVesselBadge(c.vessel);
                }
            }

            // 9. Auto-fill Nopol jika ada
            if (nopolInput && c.nomor_polisi && c.nomor_polisi !== '-') {
                const autoNopol = formatDelNopolStandard(c.nomor_polisi);
                nopolInput.value = autoNopol;
                highlightElement(nopolInput);
                if (typeof updateDelNopolBadge === 'function') {
                    updateDelNopolBadge(autoNopol);
                }
            }

            // 10. Update Alokasi Posisi Yard (Blok, Slot, Row, Tier) - Otomatis jika data receiving ada
            const cNumClean = (c.container_number || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            const recvData = receivingYardMap[cNumClean] || {};

            const blkVal = (recvData.blok && recvData.blok !== '-') ? recvData.blok : ((c.blok && c.blok !== '-') ? c.blok : ((c.block && c.block !== '-') ? c.block : ''));
            const slotVal = (recvData.slot && recvData.slot !== '-') ? recvData.slot : ((c.slot && c.slot !== '-') ? String(c.slot) : '');
            const rowVal = (recvData.row && recvData.row !== '-') ? recvData.row : ((c.row && c.row !== '-') ? String(c.row).padStart(2, '0') : '');
            const tierVal = (recvData.tier && recvData.tier !== '-') ? recvData.tier : ((c.tier && c.tier !== '-') ? String(c.tier) : '');

            const hasReceivingYard = Boolean((blkVal && blkVal !== '-') || (slotVal && slotVal !== '-') || (rowVal && rowVal !== '-') || (tierVal && tierVal !== '-'));

            if (blkVal) setSelectValueOrAdd(delBlokInput, blkVal, 'Blok');
            if (slotVal) setSelectValueOrAdd(delSlotInput, slotVal, 'Slot');
            if (rowVal) setSelectValueOrAdd(delRowInput, rowVal, 'Row');
            if (tierVal) setSelectValueOrAdd(delTierInput, tierVal, 'Tier');

            updateYardPositionDisplay(hasReceivingYard);
            updateYardVisibility();

            closeDropdown();
            triggerLiveFifoCheck();
        }

        // Deteksi prefix atau kontainer otomatis saat user mengetik
        function tryMatchPrefixFromInput(val) {
            updateYardVisibility();
            const clean = val.trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (clean.length < 3) {
                renderContainerAutofillInfo(null);
                return;
            }

            const exact = processedContainers.find(c => {
                const cNumClean = (c.container_number || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
                return cNumClean === clean;
            });
            if (exact) {
                selectContainer(exact);
                return;
            }

            renderContainerAutofillInfo(null);

            // Jika ada di data receiving map langsung
            if (receivingYardMap[clean]) {
                const rData = receivingYardMap[clean];
                if (rData.blok) setSelectValueOrAdd(delBlokInput, rData.blok, 'Blok');
                if (rData.slot) setSelectValueOrAdd(delSlotInput, rData.slot, 'Slot');
                if (rData.row) setSelectValueOrAdd(delRowInput, rData.row, 'Row');
                if (rData.tier) setSelectValueOrAdd(delTierInput, rData.tier, 'Tier');
                updateYardPositionDisplay(true);
            }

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
            updateYardVisibility();
            renderDropdown(this.value);
            if (!isDropdownOpen()) {
                openDropdown();
            }
            tryMatchPrefixFromInput(this.value);
            triggerLiveFifoCheck();
        });

        inputEl?.addEventListener('keydown', function(e) {
            if (!isDropdownOpen()) {
                if (e.key === 'ArrowDown' || e.key === 'Enter') {
                    openDropdown();
                    return;
                }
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
                if (isDropdownOpen() && highlightedIndex >= 0 && highlightedIndex < currentFiltered.length) {
                    e.preventDefault();
                    selectContainer(currentFiltered[highlightedIndex]);
                }
            } else if (e.key === 'Escape') {
                e.preventDefault();
                closeDropdown();
            }
        });

        toggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isDropdownOpen()) {
                closeDropdown();
            } else {
                inputEl?.focus();
                openDropdown();
            }
        });

        document.addEventListener('click', function(e) {
            if (wrapperEl && !wrapperEl.contains(e.target)) {
                closeDropdown();
            }
        });

        customerSelect?.addEventListener('change', function() {
            if (isDropdownOpen()) {
                renderDropdown(inputEl.value);
            }
            triggerLiveFifoCheck();
        });

        // ==========================================
        // REALTIME FIFO VALIDATION & SUBMIT HANDLER
        // ==========================================
        let fifoDebounceTimer = null;
        function triggerLiveFifoCheck() {
            clearTimeout(fifoDebounceTimer);
            fifoDebounceTimer = setTimeout(runLiveFifoEvaluation, 350);
        }

        async function runLiveFifoEvaluation() {
            const cNum = inputEl?.value.trim();
            const blok = delBlokInput?.value;
            const status = statusSelect?.value;
            const vessel = vesselInput?.value;
            const cust = customerSelect?.value;
            const indicator = document.getElementById('fifo-live-status');

            if (!cNum && !blok) {
                if (indicator) indicator.classList.add('d-none');
                return;
            }

            try {
                const res = await fetch("{{ route('super.container_delivery_check_fifo') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        container_number: cNum,
                        blok: blok,
                        status: status,
                        vessel: vessel,
                        customer: cust,
                    })
                });
                const data = await res.json();

                if (!indicator) return;

                if (data.allowed === false) {
                    indicator.className = 'mt-2 fs-xs fw-semibold text-danger surface-soft-rose border border-danger-subtle px-3 py-2 rounded-3 d-flex align-items-center justify-content-between';
                    indicator.innerHTML = `
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                            <span><strong>Terkunci FIFO:</strong> Wajib habiskan kontainer di ${data.older_vessel?.block_name || 'Blok Lama'} (${data.older_vessel?.vessel_name || ''}, sisa ${data.older_vessel?.remaining_count || 0} box).</span>
                        </div>
                        <button type="button" onclick="openFifoModalWithData(${JSON.stringify(data).replace(/"/g, '&quot;')})" class="text-decoration-underline text-danger fw-bold ms-2 cursor-pointer">Lihat Rincian</button>
                    `;
                    indicator.classList.remove('d-none');
                } else if (data.is_empty) {
                    indicator.className = 'mt-2 fs-xs fw-semibold text-success surface-soft-emerald border border-success-subtle px-3 py-2 rounded-3 d-flex align-items-center gap-2';
                    indicator.innerHTML = `
                        <i class="fa-solid fa-circle-check text-success"></i>
                        <span><strong>Sesuai FIFO:</strong> Berasal dari tumpukan kapal prioritas (${data.priority_block || 'Blok Lama'}).</span>
                    `;
                    indicator.classList.remove('d-none');
                } else {
                    indicator.classList.add('d-none');
                }
            } catch (e) {
                // Silently fallback
            }
        }

        window.triggerLiveFifoCheck = triggerLiveFifoCheck;

        // Intersepsi Form Submit
        window.handleDeliverySubmit = async function(event) {
            if (bypassAuthorized) {
                return true;
            }

            event.preventDefault();

            const form = document.getElementById('delivery-form');
            const cNum = inputEl?.value.trim();
            const blok = delBlokInput?.value;
            const status = statusSelect?.value;
            const vessel = vesselInput?.value;
            const cust = customerSelect?.value;

            try {
                const btn = document.getElementById('btn-submit-delivery');
                const originalBtnHtml = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i><span>Memverifikasi FIFO Depo...</span>';
                }

                const res = await fetch("{{ route('super.container_delivery_check_fifo') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        container_number: cNum,
                        blok: blok,
                        status: status,
                        vessel: vessel,
                        customer: cust,
                        fifo_override: document.getElementById('fifo-override-flag')?.value === '1',
                        fifo_override_reason: document.getElementById('fifo-override-reason')?.value || '',
                    })
                });

                const data = await res.json();
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnHtml;
                }

                if (data.allowed === false) {
                    openFifoModalWithData(data);
                    return false;
                }

                form.submit();
            } catch (e) {
                form.submit();
            }

            return false;
        };

        // Modal FIFO Handlers
        window.openFifoModalWithData = function(data) {
            if (!data) return;
            const modal = document.getElementById('fifoViolationModal');
            if (!modal) return;

            document.getElementById('fifo-modal-cand-num').textContent = data.candidate?.container_number || inputEl?.value || '-';
            document.getElementById('fifo-modal-cand-block').textContent = data.candidate?.block || delBlokInput?.value || '-';
            document.getElementById('fifo-modal-cand-vessel').textContent = data.candidate?.vessel || vesselInput?.value || '-';
            document.getElementById('fifo-modal-cand-date').textContent = data.candidate?.discharge_date_formatted || data.candidate?.discharge_date || '-';

            document.getElementById('fifo-modal-old-vessel').textContent = data.older_vessel?.vessel_name || '-';
            document.getElementById('fifo-modal-old-block').textContent = data.older_vessel?.block_name || '-';
            document.getElementById('fifo-modal-old-date').textContent = data.older_vessel?.discharge_date_formatted || data.older_vessel?.discharge_date || '-';
            document.getElementById('fifo-modal-old-remaining').textContent = (data.older_vessel?.remaining_count || 0) + ' Box';

            if (data.message) {
                document.getElementById('fifo-modal-message').textContent = data.message;
            }

            const recWrap = document.getElementById('fifo-modal-recommendations');
            if (recWrap) {
                recWrap.innerHTML = '';
                const list = data.older_vessel?.recommended_containers || [];
                if (list.length > 0) {
                    list.forEach(c => {
                        const row = document.createElement('div');
                        row.className = 'p-3 rounded-3 bg-body border border-secondary-subtle d-flex align-items-center justify-content-between shadow-sm group';
                        row.innerHTML = `
                            <div class="d-flex align-items-center gap-3">
                                <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold fs-xs">
                                    <i class="fa-solid fa-box"></i>
                                </div>
                                <div>
                                    <strong class="font-monospace fs-xs fw-bold text-body">${c.container_number}</strong>
                                    <div class="fs-2xs text-body-secondary">
                                        ${c.size || '20ft'} • ${c.grade || 'Grade A'} • <span class="fw-semibold text-success">${c.location || c.block}</span>
                                    </div>
                                </div>
                            </div>
                            <button type="button" onclick='pickOlderContainer(${JSON.stringify(c)})' class="px-3 py-2 bg-success text-white rounded-3 fs-xs fw-bold shadow-sm cursor-pointer">
                                <i class="fa-solid fa-check me-1"></i> Gunakan Ini
                            </button>
                        `;
                        recWrap.appendChild(row);
                    });
                } else {
                    recWrap.innerHTML = '<p class="fs-xs text-body-secondary py-2">Tidak ada rekomendasi kontainer tersisa.</p>';
                }
            }

            const chk = document.getElementById('check-supervisor-override');
            if (chk) chk.checked = false;
            toggleSupervisorOverride(false);

            modal.classList.remove('d-none');
        };

        window.closeFifoModal = function() {
            document.getElementById('fifoViolationModal')?.classList.add('d-none');
        };

        window.showFifoQueueInfoModal = function() {
            document.getElementById('fifoQueueInfoModal')?.classList.remove('d-none');
        };

        window.closeFifoQueueInfoModal = function() {
            document.getElementById('fifoQueueInfoModal')?.classList.add('d-none');
        };

        window.pickOlderContainer = function(item) {
            if (!item) return;

            const found = processedContainers.find(c => c.container_number === item.container_number);
            if (found) {
                selectContainer(found);
            } else {
                if (item.container_number && inputEl) inputEl.value = item.container_number;
                const b = item.block ? (item.block.includes('Blok') ? item.block : ('Blok ' + item.block)) : '';
                if (b && delBlokInput) setSelectValueOrAdd(delBlokInput, b, 'Blok');
                if (item.slot && delSlotInput) setSelectValueOrAdd(delSlotInput, item.slot, 'Slot');
                if (item.row && delRowInput) setSelectValueOrAdd(delRowInput, item.row, 'Row');
                if (item.tier && delTierInput) setSelectValueOrAdd(delTierInput, item.tier, 'Tier');
                if (item.vessel && vesselInput) vesselInput.value = item.vessel;
                if (item.size && sizeSelect) sizeSelect.value = item.size;
                if (item.grade && gradeSelect) gradeSelect.value = item.grade;

                updateYardPositionDisplay(true);
            }

            closeFifoModal();
            triggerLiveFifoCheck();
        };

        window.toggleSupervisorOverride = function(checked) {
            const wrap = document.getElementById('override-input-wrap');
            if (wrap) {
                if (checked) {
                    wrap.classList.remove('d-none');
                } else {
                    wrap.classList.add('d-none');
                }
            }
        };

        window.submitWithSupervisorOverride = function() {
            const reason = document.getElementById('modal-override-reason')?.value.trim();
            if (!reason) {
                alert('Harap masukkan alasan justifikasi otorisasi supervisor sebelum melanjutkan.');
                document.getElementById('modal-override-reason')?.focus();
                return;
            }

            bypassAuthorized = true;
            document.getElementById('fifo-override-flag').value = '1';
            document.getElementById('fifo-override-reason').value = reason;

            closeFifoModal();
            document.getElementById('delivery-form')?.submit();
        };

        // ==========================================
        // REALTIME CLOCK & AUTO-SHIFT MANAGEMENT (DELIVERY)
        // ==========================================
        const delJamInput = document.getElementById('del-jam');
        const delShiftSelect = document.getElementById('del-shift');
        const delTanggalInput = document.getElementById('del-tanggal');
        const delJamBadge = document.getElementById('del-jam-badge');
        const btnSyncDelJam = document.getElementById('btn-sync-realtime-del-jam');
        const headerShiftText = document.getElementById('header-shift-text');

        let isDelRealtimeActive = true;
        let isDelUserShiftModified = false;

        function padZero(num) {
            return String(num).padStart(2, '0');
        }

        function formatDelDateYmd(dateObj) {
            const y = dateObj.getFullYear();
            const mo = padZero(dateObj.getMonth() + 1);
            const d = padZero(dateObj.getDate());
            return `${y}-${mo}-${d}`;
        }

        function formatDelDateDmy(dateObj) {
            const d = padZero(dateObj.getDate());
            const mo = padZero(dateObj.getMonth() + 1);
            const y = dateObj.getFullYear();
            return `${d}/${mo}/${y}`;
        }

        // Jika Shift 3 (00:00 - 08:00), tanggal operasional ikut hari kemarin
        function getOperationalDateForDelShift(shiftVal, baseDate = new Date()) {
            const d = new Date(baseDate.getTime());
            if (shiftVal === 'Shift 3') {
                d.setDate(d.getDate() - 1);
            }
            return d;
        }

        function updateDelTanggalShiftHint(shiftVal) {
            const badge = document.getElementById('del-tanggal-shift-badge');
            const hint = document.getElementById('del-tanggal-shift-hint');
            const today = new Date();
            const yesterday = new Date();
            yesterday.setDate(today.getDate() - 1);

            if (shiftVal === 'Shift 3') {
                if (badge) {
                    badge.classList.remove('d-none');
                    badge.classList.add('inline-flex');
                }
                if (hint) {
                    hint.innerHTML = `<span class="text-warning fw-semibold"><i class="fa-solid fa-moon me-1"></i>Shift 3: Hari kemarin (${formatDelDateDmy(yesterday)}).</span><span class="text-body-secondary">Penagihan: Hari ini (${formatDelDateDmy(today)})</span>`;
                }
            } else {
                if (badge) {
                    badge.classList.add('d-none');
                    badge.classList.remove('inline-flex');
                }
                if (hint) {
                    hint.innerHTML = `<span class="text-body-secondary">Operasional & penagihan terhitung tanggal hari ini (${formatDelDateDmy(today)}).</span>`;
                }
            }
        }

        function calculateDelShift(hours) {
            if (hours >= 8 && hours < 16) {
                return 'Shift 1';
            } else if (hours >= 16 && hours < 24) {
                return 'Shift 2';
            } else {
                return 'Shift 3';
            }
        }

        function updateDelRealtimeClock() {
            if (!isDelRealtimeActive) return;

            const now = new Date();
            const h = padZero(now.getHours());
            const m = padZero(now.getMinutes());
            const s = padZero(now.getSeconds());

            if (delJamInput) {
                delJamInput.value = `${h}:${m}:${s} WIB`;
            }

            const autoShift = calculateDelShift(now.getHours());
            if (delShiftSelect && !isDelUserShiftModified) {
                delShiftSelect.value = autoShift;
            }

            const activeShift = (delShiftSelect && isDelUserShiftModified) ? delShiftSelect.value : autoShift;
            if (headerShiftText) {
                headerShiftText.textContent = `Shift Operasional: ${activeShift} (Aktif)`;
            }

            if (delTanggalInput && !delTanggalInput.dataset.manual) {
                const opDate = getOperationalDateForDelShift(activeShift, now);
                delTanggalInput.value = formatDelDateYmd(opDate);
                updateDelTanggalShiftHint(activeShift);
            }
        }

        setInterval(updateDelRealtimeClock, 1000);
        updateDelRealtimeClock();

        function setDelClockMode(isLive) {
            isDelRealtimeActive = isLive;
            if (isLive) {
                if (delJamBadge) {
                    delJamBadge.className = 'd-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border border-success-subtle';
                    delJamBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span><span>Realtime Live</span>';
                }
                if (btnSyncDelJam) btnSyncDelJam.classList.add('d-none');
                updateDelRealtimeClock();
            } else {
                if (delJamBadge) {
                    delJamBadge.className = 'd-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-amber text-warning border border-warning-subtle';
                    delJamBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-pill btn-amber"></span><span>Manual</span>';
                }
                if (btnSyncDelJam) btnSyncDelJam.classList.remove('d-none');
            }
        }

        if (delJamInput) {
            delJamInput.addEventListener('input', function() {
                setDelClockMode(false);
                if (!isDelUserShiftModified) {
                    const match = this.value.match(/(\d{1,2}):(\d{2})/);
                    if (match) {
                        const parsedH = parseInt(match[1], 10);
                        if (!isNaN(parsedH) && parsedH >= 0 && parsedH < 24) {
                            const newShift = calculateDelShift(parsedH);
                            if (delShiftSelect) delShiftSelect.value = newShift;
                            if (headerShiftText) headerShiftText.textContent = `Shift Operasional: ${newShift} (Aktif)`;
                            if (delTanggalInput && !delTanggalInput.dataset.manual) {
                                const opDate = getOperationalDateForDelShift(newShift, new Date());
                                delTanggalInput.value = formatDelDateYmd(opDate);
                            }
                            updateDelTanggalShiftHint(newShift);
                        }
                    }
                }
            });
        }

        if (delShiftSelect) {
            delShiftSelect.addEventListener('change', function() {
                isDelUserShiftModified = true;
                if (headerShiftText) {
                    headerShiftText.textContent = `Shift Operasional: ${this.value} (Dipilih)`;
                }
                if (delTanggalInput && !delTanggalInput.dataset.manual) {
                    const opDate = getOperationalDateForDelShift(this.value, new Date());
                    delTanggalInput.value = formatDelDateYmd(opDate);
                }
                updateDelTanggalShiftHint(this.value);
            });
        }

        if (delTanggalInput) {
            delTanggalInput.addEventListener('change', function() {
                this.dataset.manual = 'true';
            });
        }

        if (btnSyncDelJam) {
            btnSyncDelJam.addEventListener('click', function(e) {
                e.preventDefault();
                isDelUserShiftModified = false;
                if (delTanggalInput) delete delTanggalInput.dataset.manual;
                setDelClockMode(true);
            });
        }

        // ==========================================
        // AUTO-COMPLETE & AUTO-CORRECT NOPOL TRUK (DELIVERY)
        // (Dari tabel container_lolo)
        // ==========================================
        const rawDelNopols = @json($registeredNopols ?? []);
        const delNopolInput = document.getElementById('del-nopol');
        const delNopolDropdown = document.getElementById('del-nopol-dropdown');
        const delNopolOptionsList = document.getElementById('del-nopol-options-list');
        const delNopolMatchCount = document.getElementById('del-nopol-match-count');
        const delNopolToggleBtn = document.getElementById('toggle-del-nopol-dropdown');
        const delNopolDropdownIcon = document.getElementById('del-nopol-dropdown-icon');
        const delNopolWrapper = document.getElementById('del-nopol-search-wrapper');
        const delNopolBadge = document.getElementById('del-nopol-badge');
        const delNopolHelpText = document.getElementById('del-nopol-help-text');
        const delNopolIcon = document.getElementById('del-nopol-icon');

        let highlightedDelNopolIndex = -1;
        let currentFilteredDelNopols = [];

        function cleanDelNopol(str) {
            return String(str || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
        }

        function formatDelNopolStandard(str) {
            if (!str) return '';
            const clean = cleanDelNopol(str);
            const m = clean.match(/^([A-Z]{1,2})(\d{1,4})([A-Z]{0,3})$/);
            if (m) {
                return m[3] ? `${m[1]} ${m[2]} ${m[3]}` : `${m[1]} ${m[2]}`;
            }
            return String(str).toUpperCase().trim();
        }

        function findMatchingRegisteredDelNopol(str) {
            const clean = cleanDelNopol(str);
            if (!clean) return null;
            return rawDelNopols.find(n => cleanDelNopol(n) === clean) || null;
        }

        function updateDelNopolBadge(val) {
            if (!delNopolBadge) return;
            const clean = cleanDelNopol(val);
            if (!clean) {
                delNopolBadge.className = 'd-none';
                if (delNopolHelpText) delNopolHelpText.textContent = 'Otomatis cek & auto-correct dari tabel container_lolo. Nopol baru otomatis tersimpan.';
                if (delNopolIcon) delNopolIcon.className = 'fa-solid fa-truck fs-xs text-body-secondary';
                return;
            }

            const matched = findMatchingRegisteredDelNopol(val);
            if (matched) {
                delNopolBadge.className = 'd-inline-flex align-items-center gap-1 fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success border border-success-subtle';
                delNopolBadge.innerHTML = '<i class="fa-solid fa-check fs-2xs"></i> Terdaftar di LoLo';
                if (delNopolHelpText) delNopolHelpText.textContent = `✓ Nomor polisi terdaftar di tabel container_lolo (${matched}).`;
                if (delNopolIcon) delNopolIcon.className = 'fa-solid fa-truck fs-xs text-success';
            } else {
                delNopolBadge.className = 'd-inline-flex align-items-center gap-1 fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-cyan text-primary border border-info-subtle';
                delNopolBadge.innerHTML = '<i class="fa-solid fa-plus fs-2xs"></i> Data Baru';
                if (delNopolHelpText) delNopolHelpText.textContent = 'Nomor polisi baru (belum di tabel container_lolo). Akan otomatis tersimpan sebagai armada baru.';
                if (delNopolIcon) delNopolIcon.className = 'fa-solid fa-truck fs-xs text-primary';
            }
        }

        function isDelNopolDropdownOpen() {
            return delNopolDropdown && !delNopolDropdown.classList.contains('d-none');
        }

        function openDelNopolDropdown() {
            if (!delNopolDropdown) return;
            renderDelNopolDropdown(delNopolInput?.value || '');
            delNopolDropdown.classList.remove('d-none');
            if (delNopolDropdownIcon) delNopolDropdownIcon.classList.add('rotate-180');
        }

        function closeDelNopolDropdown() {
            if (!delNopolDropdown) return;
            delNopolDropdown.classList.add('d-none');
            if (delNopolDropdownIcon) delNopolDropdownIcon.classList.remove('rotate-180');
            highlightedDelNopolIndex = -1;
        }

        function renderDelNopolDropdown(query = '') {
            if (!delNopolOptionsList) return;
            const cleanQuery = cleanDelNopol(query);

            let matches = [];
            if (!cleanQuery) {
                matches = rawDelNopols;
            } else {
                matches = rawDelNopols.filter(n => cleanDelNopol(n).includes(cleanQuery));
            }

            currentFilteredDelNopols = matches.slice(0, 50);
            highlightedDelNopolIndex = currentFilteredDelNopols.length > 0 ? 0 : -1;

            if (delNopolMatchCount) {
                delNopolMatchCount.textContent = cleanQuery
                    ? `Ditemukan ${matches.length} nopol di container_lolo`
                    : `Menampilkan ${currentFilteredDelNopols.length} nopol dari container_lolo`;
            }

            if (currentFilteredDelNopols.length === 0) {
                const formattedNew = formatDelNopolStandard(query);
                delNopolOptionsList.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary">
                        <span class="text-body-secondary d-block mb-1">Nopol "${escapeHtml(query)}" belum terdaftar di container_lolo</span>
                        <div class="mt-1 px-3 py-2 rounded-3 surface-soft-emerald text-success fw-semibold cursor-pointer d-flex align-items-center justify-content-center gap-2"
                             onclick="selectDelNopol('${escapeHtml(formattedNew)}')">
                            <i class="fa-solid fa-plus fs-2xs"></i>
                            <span>Gunakan <strong>${escapeHtml(formattedNew)}</strong> sebagai data baru</span>
                        </div>
                    </div>
                `;
                return;
            }

            let html = '';
            currentFilteredDelNopols.forEach((n, idx) => {
                const isFirst = (idx === 0);
                const activeClass = isFirst ? 'bg-body-tertiary text-success fw-semibold' : 'text-body';
                html += `
                    <div class="del-nopol-option-item px-3 py-2 fs-xs font-monospace ${activeClass} cursor-pointer d-flex align-items-center justify-content-between border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-truck fs-2xs text-body-secondary"></i>
                            <span class="fw-bold">${escapeHtml(n)}</span>
                        </div>
                        <span class="fs-2xs px-2 py-1 rounded-2 surface-soft-emerald text-success fw-semibold">LoLo</span>
                    </div>
                `;
            });

            const exactMatch = rawDelNopols.some(n => cleanDelNopol(n) === cleanQuery);
            if (cleanQuery && !exactMatch) {
                const formattedNew = formatDelNopolStandard(query);
                html += `
                    <div class="px-3 py-2 fs-xs surface-soft-emerald text-success cursor-pointer d-flex align-items-center justify-content-between border-top border-success-subtle"
                         onclick="selectDelNopol('${escapeHtml(formattedNew)}')">
                        <span><i class="fa-solid fa-plus me-1"></i> Gunakan <strong>${escapeHtml(formattedNew)}</strong> (Data Baru)</span>
                        <span class="fs-2xs fw-semibold text-success bg-body px-2 py-1 rounded-2">Simpan Baru</span>
                    </div>
                `;
            }

            delNopolOptionsList.innerHTML = html;

            delNopolOptionsList.querySelectorAll('.del-nopol-option-item').forEach(itemEl => {
                itemEl.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    selectDelNopol(currentFilteredDelNopols[idx]);
                });

                itemEl.addEventListener('mouseenter', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    updateHighlightedDelNopolIndex(idx);
                });
            });
        }

        function updateHighlightedDelNopolIndex(newIdx) {
            highlightedDelNopolIndex = newIdx;
            const items = delNopolOptionsList.querySelectorAll('.del-nopol-option-item');
            items.forEach((it, i) => {
                if (i === highlightedDelNopolIndex) {
                    it.classList.add('bg-body-tertiary', 'text-success', 'fw-semibold');
                    it.classList.remove('bs-noop', 'text-body');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('bg-body-tertiary', 'text-success', 'fw-semibold');
                    it.classList.add('text-body');
                }
            });
        }

        function selectDelNopol(val) {
            if (!delNopolInput) return;
            const formatted = formatDelNopolStandard(val);
            delNopolInput.value = formatted;
            highlightElement(delNopolInput);
            updateDelNopolBadge(formatted);
            closeDelNopolDropdown();
        }

        window.selectDelNopol = selectDelNopol;

        if (delNopolInput) {
            delNopolInput.addEventListener('input', function() {
                const val = this.value;
                updateDelNopolBadge(val);
                renderDelNopolDropdown(val);
                if (!isDelNopolDropdownOpen()) {
                    openDelNopolDropdown();
                }
            });

            delNopolInput.addEventListener('focus', function() {
                openDelNopolDropdown();
            });

            delNopolInput.addEventListener('blur', function() {
                setTimeout(() => {
                    const val = this.value.trim();
                    if (val) {
                        const matched = findMatchingRegisteredDelNopol(val);
                        this.value = matched || formatDelNopolStandard(val);
                        updateDelNopolBadge(this.value);
                    }
                }, 200);
            });

            delNopolInput.addEventListener('keydown', function(e) {
                if (!isDelNopolDropdownOpen()) {
                    if (e.key === 'ArrowDown' || e.key === 'Enter') {
                        openDelNopolDropdown();
                        return;
                    }
                }

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (currentFilteredDelNopols.length > 0) {
                        const nextIdx = (highlightedDelNopolIndex + 1) % currentFilteredDelNopols.length;
                        updateHighlightedDelNopolIndex(nextIdx);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (currentFilteredDelNopols.length > 0) {
                        const prevIdx = (highlightedDelNopolIndex - 1 + currentFilteredDelNopols.length) % currentFilteredDelNopols.length;
                        updateHighlightedDelNopolIndex(prevIdx);
                    }
                } else if (e.key === 'Enter') {
                    if (isDelNopolDropdownOpen() && highlightedDelNopolIndex >= 0 && highlightedDelNopolIndex < currentFilteredDelNopols.length) {
                        e.preventDefault();
                        selectDelNopol(currentFilteredDelNopols[highlightedDelNopolIndex]);
                    } else {
                        e.preventDefault();
                        const val = this.value.trim();
                        const matched = findMatchingRegisteredDelNopol(val);
                        selectDelNopol(matched || formatDelNopolStandard(val));
                    }
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeDelNopolDropdown();
                }
            });
        }

        delNopolToggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isDelNopolDropdownOpen()) {
                closeDelNopolDropdown();
            } else {
                delNopolInput?.focus();
                openDelNopolDropdown();
            }
        });

        document.addEventListener('click', function(e) {
            if (delNopolWrapper && !delNopolWrapper.contains(e.target)) {
                closeDelNopolDropdown();
            }
        });

        if (delNopolInput && delNopolInput.value) {
            updateDelNopolBadge(delNopolInput.value);
        }

        // ==========================================
        // AUTO-COMPLETE & AUTO-CORRECT VESSEL / NAMA KAPAL (DELIVERY)
        // (Dari history tabel container_lolo)
        // ==========================================
        let highlightedDelVesselIndex = -1;
        let currentFilteredDelVessels = [];

        function cleanDelVessel(str) {
            return String(str || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
        }

        function formatDelVesselStandard(str) {
            if (!str) return '';
            return String(str).trim().replace(/\s+/g, ' ');
        }

        function findMatchingRegisteredDelVessel(str) {
            if (!str) return null;
            const clean = cleanDelVessel(str);
            if (!clean) return null;

            // 1. Exact match (case-insensitive)
            const exact = rawDelVessels.find(v => v.trim().toLowerCase() === str.trim().toLowerCase());
            if (exact) return exact;

            // 2. Alphanumeric match ignoring spacing & punctuation
            const alphaMatch = rawDelVessels.find(v => cleanDelVessel(v) === clean);
            if (alphaMatch) return alphaMatch;

            // 3. Partial match if prefix matches
            const prefixMatch = rawDelVessels.find(v => cleanDelVessel(v).startsWith(clean));
            if (prefixMatch && clean.length >= 4) return prefixMatch;

            return null;
        }

        function updateDelVesselBadge(val) {
            if (!delVesselBadge) return;
            const clean = cleanDelVessel(val);
            if (!clean) {
                delVesselBadge.className = 'd-none';
                if (delVesselHelpText) delVesselHelpText.textContent = 'Otomatis cek & auto-correct dari history container_lolo. Kapal/voyage baru otomatis tersimpan.';
                if (delVesselIcon) delVesselIcon.className = 'fa-solid fa-ship fs-xs text-body-secondary';
                return;
            }

            const matched = findMatchingRegisteredDelVessel(val);
            if (matched) {
                delVesselBadge.className = 'd-inline-flex align-items-center gap-1 fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success border border-success-subtle';
                delVesselBadge.innerHTML = '<i class="fa-solid fa-check fs-2xs"></i> Terdaftar di LoLo';
                if (delVesselHelpText) delVesselHelpText.textContent = `✓ Kapal/Voyage terdaftar di riwayat container_lolo (${matched}).`;
                if (delVesselIcon) delVesselIcon.className = 'fa-solid fa-ship fs-xs text-success';
            } else {
                delVesselBadge.className = 'd-inline-flex align-items-center gap-1 fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-cyan text-primary border border-info-subtle';
                delVesselBadge.innerHTML = '<i class="fa-solid fa-plus fs-2xs"></i> Data Baru';
                if (delVesselHelpText) delVesselHelpText.textContent = 'Kapal/Voyage baru (belum di riwayat container_lolo). Otomatis tersimpan sebagai armada kapal baru.';
                if (delVesselIcon) delVesselIcon.className = 'fa-solid fa-ship fs-xs text-primary';
            }
        }

        function isDelVesselDropdownOpen() {
            return delVesselDropdown && !delVesselDropdown.classList.contains('d-none');
        }

        function openDelVesselDropdown() {
            if (!delVesselDropdown) return;
            renderDelVesselDropdown(delVesselInput?.value || '');
            delVesselDropdown.classList.remove('d-none');
            if (delVesselDropdownIcon) delVesselDropdownIcon.classList.add('rotate-180');
        }

        function closeDelVesselDropdown() {
            if (!delVesselDropdown) return;
            delVesselDropdown.classList.add('d-none');
            if (delVesselDropdownIcon) delVesselDropdownIcon.classList.remove('rotate-180');
            highlightedDelVesselIndex = -1;
        }

        function renderDelVesselDropdown(query = '') {
            if (!delVesselOptionsList) return;
            const cleanQuery = cleanDelVessel(query);
            const rawQueryLower = query.toLowerCase().trim();

            let matches = [];
            if (!cleanQuery) {
                matches = rawDelVessels;
            } else {
                matches = rawDelVessels.filter(v => cleanDelVessel(v).includes(cleanQuery) || v.toLowerCase().includes(rawQueryLower));
            }

            currentFilteredDelVessels = matches.slice(0, 50);
            highlightedDelVesselIndex = currentFilteredDelVessels.length > 0 ? 0 : -1;

            if (delVesselMatchCount) {
                delVesselMatchCount.textContent = cleanQuery
                    ? `Ditemukan ${matches.length} kapal di riwayat container_lolo`
                    : `Menampilkan ${currentFilteredDelVessels.length} kapal dari container_lolo`;
            }

            if (currentFilteredDelVessels.length === 0) {
                const formattedNew = formatDelVesselStandard(query);
                delVesselOptionsList.innerHTML = `
                    <div class="p-3 text-center fs-xs text-body-secondary">
                        <span class="text-body-secondary d-block mb-1">Kapal "${escapeHtml(query)}" belum di riwayat container_lolo</span>
                        <div class="mt-1 px-3 py-2 rounded-3 surface-soft-emerald text-success fw-semibold cursor-pointer d-flex align-items-center justify-content-center gap-2"
                             onclick="selectDelVessel('${escapeHtml(formattedNew)}')">
                            <i class="fa-solid fa-plus fs-2xs"></i>
                            <span>Gunakan <strong>${escapeHtml(formattedNew)}</strong> sebagai data baru</span>
                        </div>
                    </div>
                `;
                return;
            }

            let html = '';
            currentFilteredDelVessels.forEach((v, idx) => {
                const isFirst = (idx === 0);
                const activeClass = isFirst ? 'bg-body-tertiary text-success fw-semibold' : 'text-body';
                html += `
                    <div class="del-vessel-option-item px-3 py-2 fs-xs ${activeClass} cursor-pointer d-flex align-items-center justify-content-between border-bottom border-secondary-subtle last:border-0"
                         data-idx="${idx}">
                        <div class="d-flex align-items-center gap-2 text-truncate">
                            <i class="fa-solid fa-ship fs-2xs text-body-secondary"></i>
                            <span class="fw-bold">${escapeHtml(v)}</span>
                        </div>
                        <span class="fs-2xs px-2 py-1 rounded-2 surface-soft-emerald text-success fw-semibold flex-shrink-0 ms-2">LoLo</span>
                    </div>
                `;
            });

            const exactMatch = rawDelVessels.some(v => cleanDelVessel(v) === cleanQuery);
            if (cleanQuery && !exactMatch) {
                const formattedNew = formatDelVesselStandard(query);
                html += `
                    <div class="px-3 py-2 fs-xs surface-soft-emerald text-success cursor-pointer d-flex align-items-center justify-content-between border-top border-success-subtle"
                         onclick="selectDelVessel('${escapeHtml(formattedNew)}')">
                        <span><i class="fa-solid fa-plus me-1"></i> Gunakan <strong>${escapeHtml(formattedNew)}</strong> (Data Baru)</span>
                        <span class="fs-2xs text-success fw-medium">Simpan Baru</span>
                    </div>
                `;
            }

            delVesselOptionsList.innerHTML = html;

            delVesselOptionsList.querySelectorAll('.del-vessel-option-item').forEach(itemEl => {
                itemEl.addEventListener('click', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    selectDelVessel(currentFilteredDelVessels[idx]);
                });

                itemEl.addEventListener('mouseenter', function() {
                    const idx = parseInt(this.getAttribute('data-idx'));
                    updateHighlightedDelVesselIndex(idx);
                });
            });
        }

        function updateHighlightedDelVesselIndex(newIdx) {
            highlightedDelVesselIndex = newIdx;
            const items = delVesselOptionsList?.querySelectorAll('.del-vessel-option-item') || [];
            items.forEach((it, i) => {
                if (i === highlightedDelVesselIndex) {
                    it.classList.add('bg-body-tertiary', 'text-success', 'fw-semibold');
                    it.classList.remove('bs-noop', 'text-body');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('bg-body-tertiary', 'text-success', 'fw-semibold');
                    it.classList.add('text-body');
                }
            });
        }

        function selectDelVessel(val) {
            if (!delVesselInput) return;
            const finalVal = formatDelVesselStandard(val);
            delVesselInput.value = finalVal;
            highlightElement(delVesselInput);
            updateDelVesselBadge(finalVal);
            closeDelVesselDropdown();
        }

        window.selectDelVessel = selectDelVessel;

        if (delVesselInput) {
            delVesselInput.addEventListener('input', function() {
                const val = this.value;
                updateDelVesselBadge(val);
                renderDelVesselDropdown(val);
                if (!isDelVesselDropdownOpen()) {
                    openDelVesselDropdown();
                }
            });

            delVesselInput.addEventListener('focus', function() {
                openDelVesselDropdown();
            });

            delVesselInput.addEventListener('blur', function() {
                setTimeout(() => {
                    const val = this.value.trim();
                    if (val) {
                        const matched = findMatchingRegisteredDelVessel(val);
                        this.value = matched || formatDelVesselStandard(val);
                        updateDelVesselBadge(this.value);
                    }
                }, 200);
            });

            delVesselInput.addEventListener('keydown', function(e) {
                if (!isDelVesselDropdownOpen()) {
                    if (e.key === 'ArrowDown' || e.key === 'Enter') {
                        openDelVesselDropdown();
                        return;
                    }
                }

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (currentFilteredDelVessels.length > 0) {
                        const nextIdx = (highlightedDelVesselIndex + 1) % currentFilteredDelVessels.length;
                        updateHighlightedDelVesselIndex(nextIdx);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (currentFilteredDelVessels.length > 0) {
                        const prevIdx = (highlightedDelVesselIndex - 1 + currentFilteredDelVessels.length) % currentFilteredDelVessels.length;
                        updateHighlightedDelVesselIndex(prevIdx);
                    }
                } else if (e.key === 'Enter') {
                    if (isDelVesselDropdownOpen() && highlightedDelVesselIndex >= 0 && highlightedDelVesselIndex < currentFilteredDelVessels.length) {
                        e.preventDefault();
                        selectDelVessel(currentFilteredDelVessels[highlightedDelVesselIndex]);
                    } else {
                        e.preventDefault();
                        const val = this.value.trim();
                        const matched = findMatchingRegisteredDelVessel(val);
                        selectDelVessel(matched || formatDelVesselStandard(val));
                    }
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeDelVesselDropdown();
                }
            });
        }

        delVesselToggleBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isDelVesselDropdownOpen()) {
                closeDelVesselDropdown();
            } else {
                delVesselInput?.focus();
                openDelVesselDropdown();
            }
        });

        document.addEventListener('click', function(e) {
            if (delVesselWrapper && !delVesselWrapper.contains(e.target)) {
                closeDelVesselDropdown();
            }
        });

        if (delVesselInput && delVesselInput.value) {
            updateDelVesselBadge(delVesselInput.value);
        }

        // Shared Autofill Dropdown Handler from container_lolo history (RO, DO, Seal)
        function initLoloFieldAutofill(cfg) {
            const input = document.getElementById(cfg.inputId);
            const wrapper = document.getElementById(cfg.wrapperId);
            const dropdown = document.getElementById(cfg.dropdownId);
            const optionsList = document.getElementById(cfg.optionsListId);
            const matchCount = document.getElementById(cfg.matchCountId);
            const toggleBtn = document.getElementById(cfg.toggleBtnId);
            const chevron = document.getElementById(cfg.chevronId);
            if (!input || !wrapper || !dropdown || !optionsList) return;

            const records = Array.isArray(cfg.records) ? cfg.records : [];
            let filtered = [];
            let highlightedIdx = -1;

            function isOpen() {
                return !dropdown.classList.contains('d-none');
            }
            function open() {
                render(input.value);
                dropdown.classList.remove('d-none');
                if (chevron) chevron.classList.add('rotate-180');
            }
            function close() {
                dropdown.classList.add('d-none');
                if (chevron) chevron.classList.remove('rotate-180');
            }
            function selectVal(val) {
                const clean = String(val || '').toUpperCase().trim();
                if (clean && !records.some(r => r.toUpperCase() === clean)) {
                    records.unshift(clean);
                }
                input.value = clean;
                highlightElement(input);
                close();
            }
            function updateHighlight(idx) {
                highlightedIdx = idx;
                optionsList.querySelectorAll('.lolo-autofill-item').forEach((el, i) => {
                    el.classList.toggle('bg-body-tertiary', i === highlightedIdx);
                    el.classList.toggle('text-success', i === highlightedIdx);
                    el.classList.toggle('fw-semibold', i === highlightedIdx);
                    if (i === highlightedIdx) el.scrollIntoView({ block: 'nearest' });
                });
            }
            function render(query) {
                const q = String(query || '').trim().toUpperCase();
                const matches = q ? records.filter(r => r.toUpperCase().includes(q)) : records;
                filtered = matches.slice(0, 50);
                highlightedIdx = filtered.length > 0 ? 0 : -1;

                if (matchCount) {
                    matchCount.textContent = q
                        ? `Ditemukan ${matches.length} ${cfg.label} di container_lolo`
                        : `Menampilkan ${filtered.length} ${cfg.label} dari container_lolo`;
                }

                if (filtered.length === 0) {
                    if (q) {
                        optionsList.innerHTML = `
                            <div class="p-3 text-center fs-xs text-body-secondary">
                                <span class="text-body-secondary d-block mb-2">${cfg.label} "${escapeHtml(q)}" belum ada di riwayat container_lolo</span>
                                <div class="lolo-autofill-new-btn px-3 py-2 rounded-3 surface-soft-emerald text-success fw-semibold cursor-pointer d-flex align-items-center justify-content-center gap-2"
                                     data-new-val="${escapeHtml(q)}">
                                    <i class="fa-solid fa-plus fs-2xs"></i>
                                    <span>Tambahkan <strong class="font-monospace">${escapeHtml(q)}</strong> sebagai data baru</span>
                                </div>
                            </div>
                        `;
                        optionsList.querySelector('.lolo-autofill-new-btn')?.addEventListener('click', () => selectVal(q));
                    } else {
                        optionsList.innerHTML = `<div class="p-3 text-center fs-xs text-body-secondary">Belum ada riwayat ${cfg.label} di container_lolo.</div>`;
                    }
                    return;
                }

                const exactMatch = q && records.some(r => r.toUpperCase() === q);
                let html = filtered.map((item, idx) => `
                    <div class="lolo-autofill-item px-3 py-2 fs-xs font-monospace ${idx === 0 ? 'bg-body-tertiary text-success fw-semibold' : 'text-body'} cursor-pointer d-flex align-items-center justify-content-between border-bottom border-secondary-subtle" data-idx="${idx}">
                        <span class="text-truncate">${escapeHtml(item)}</span>
                        <span class="fs-2xs px-2 py-1 rounded-2 surface-soft-emerald text-success fw-semibold flex-shrink-0 ms-2">LoLo</span>
                    </div>
                `).join('');

                if (q && !exactMatch) {
                    html += `
                        <div class="lolo-autofill-new-btn px-3 py-2 fs-xs surface-soft-emerald text-success cursor-pointer d-flex align-items-center justify-content-between border-top border-success-subtle"
                             data-new-val="${escapeHtml(q)}">
                            <span><i class="fa-solid fa-plus me-1"></i> Tambahkan <strong class="font-monospace">${escapeHtml(q)}</strong> (Data Baru)</span>
                            <span class="fs-2xs text-success fw-semibold">Simpan Baru</span>
                        </div>
                    `;
                }

                optionsList.innerHTML = html;

                optionsList.querySelectorAll('.lolo-autofill-item').forEach(el => {
                    el.addEventListener('click', () => selectVal(filtered[parseInt(el.getAttribute('data-idx'))]));
                    el.addEventListener('mouseenter', () => updateHighlight(parseInt(el.getAttribute('data-idx'))));
                });
                optionsList.querySelector('.lolo-autofill-new-btn')?.addEventListener('click', () => selectVal(q));
            }

            input.addEventListener('focus', open);
            input.addEventListener('input', () => {
                render(input.value);
                if (!isOpen()) open();
            });
            input.addEventListener('keydown', (e) => {
                if (!isOpen()) {
                    if (e.key === 'ArrowDown') open();
                    return;
                }
                if (e.key === 'ArrowDown' && filtered.length > 0) {
                    e.preventDefault();
                    updateHighlight((highlightedIdx + 1) % filtered.length);
                } else if (e.key === 'ArrowUp' && filtered.length > 0) {
                    e.preventDefault();
                    updateHighlight((highlightedIdx - 1 + filtered.length) % filtered.length);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (highlightedIdx >= 0 && filtered[highlightedIdx]) {
                        selectVal(filtered[highlightedIdx]);
                    } else if (input.value.trim()) {
                        selectVal(input.value);
                    }
                } else if (e.key === 'Escape') {
                    close();
                }
            });
            toggleBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                if (isOpen()) close();
                else { input.focus(); open(); }
            });
            document.addEventListener('click', (e) => {
                if (!wrapper.contains(e.target)) close();
            });
        }

        initLoloFieldAutofill({
            inputId: 'del-ro',
            wrapperId: 'del-ro-wrapper',
            dropdownId: 'del-ro-dropdown',
            optionsListId: 'del-ro-options-list',
            matchCountId: 'del-ro-match-count',
            toggleBtnId: 'toggle-del-ro-dropdown',
            chevronId: 'del-ro-dropdown-icon',
            records: @json($loloRoNumbers ?? []),
            label: 'Nomor RO'
        });

        initLoloFieldAutofill({
            inputId: 'del-do',
            wrapperId: 'del-do-wrapper',
            dropdownId: 'del-do-dropdown',
            optionsListId: 'del-do-options-list',
            matchCountId: 'del-do-match-count',
            toggleBtnId: 'toggle-del-do-dropdown',
            chevronId: 'del-do-dropdown-icon',
            records: @json($loloDoNumbers ?? []),
            label: 'Nomor DO'
        });

        initLoloFieldAutofill({
            inputId: 'del-seal',
            wrapperId: 'del-seal-wrapper',
            dropdownId: 'del-seal-dropdown',
            optionsListId: 'del-seal-options-list',
            matchCountId: 'del-seal-match-count',
            toggleBtnId: 'toggle-del-seal-dropdown',
            chevronId: 'del-seal-dropdown-icon',
            records: @json($loloSeals ?? []),
            label: 'Nomor Seal'
        });

        // Reset Event Listener pada Form Delivery
        const deliveryForm = document.getElementById('delivery-form');
        deliveryForm?.addEventListener('reset', function() {
            setTimeout(() => {
                updateYardVisibility();
                if (typeof updateDelVesselBadge === 'function') updateDelVesselBadge('');
                if (typeof updateDelNopolBadge === 'function') updateDelNopolBadge('');
                if (typeof updateRoDoSealRequirement === 'function') updateRoDoSealRequirement();
                if (typeof updateYardPositionDisplay === 'function') updateYardPositionDisplay(false);
            }, 50);
        });

        // Auto open modal jika ada session FIFO violation saat halaman dimuat
        @if(session('fifo_violation'))
            openFifoModalWithData(@json(session('fifo_violation')));
        @endif
    });
</script>
@endsection
