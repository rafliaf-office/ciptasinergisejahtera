@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $defaultBack = route('super.customer_containers', encrypt_id($customer['id']));

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif (request()->filled('from')) {
        if (request('from') === 'detail') {
            $backUrl = route('super.master_data.container.detail', encrypt_id($container['id']));
        } elseif (request('from') === 'container') {
            $backUrl = route('super.master_data.container');
        } elseif (request('from') === 'customer_containers') {
            $backUrl = route('super.customer_containers', encrypt_id($customer['id']));
        } else {
            $backUrl = $defaultBack;
        }
    } elseif ($previousUrl && $previousUrl !== $currentUrl && !str_contains($previousUrl, '/edit') && !str_contains($previousUrl, '/update')) {
        $backUrl = $previousUrl;
    } else {
        $backUrl = $defaultBack;
    }
@endphp
<div class="bs-stack-4 pb-3 text-body">

    <!-- 1. Breadcrumb Navigasi & Action Buttons -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary">
                <a href="{{ route('super.customer') }}" class="">Master Customer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" class="">{{ $customer['name'] }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer_containers', encrypt_id($customer['id'])) }}" class="">Master Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-warning">Edit Kontainer</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-pen-to-square text-warning"></i>
                <span>Edit Kontainer: {{ $container['container_number'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('super.master_data.container.detail', encrypt_id($container['id'])) }}" class="px-3 py-2 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle fs-sm fw-medium d-flex align-items-center gap-2">
                <i class="fa-solid fa-passport"></i>
                <span>Lihat Passport</span>
            </a>
            <a href="{{ route('super.container_edit_yard', encrypt_id($container['id'])) }}" class="px-3 py-2 rounded-3 surface-soft-emerald text-success border border-success-subtle fs-sm fw-medium d-flex align-items-center gap-2">
                <i class="fa-solid fa-arrows-up-down-left-right"></i>
                <span>Relokasi Yard</span>
            </a>
            <a href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2">
                <i class="fa-solid fa-xmark text-body-secondary"></i>
                <span>Batal</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <!-- 2. Form Card Container -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Header Banner -->
        <div class="px-3 py-3 text-white d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 border-bottom border-primary-subtle">
            <div class="d-flex align-items-center gap-3">
                <div class="w-12 h-12 rounded-3 btn-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning fs-4 flex-shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h2 class="fs-6 fw-bold text-white">Formulir Pembaruan Kontainer & Container Detail</h2>
                    <p class="fs-xs text-light mt-1">
                        Customer: <strong class="text-primary fw-semibold">{{ $customer['name'] }}</strong> ({{ $customer['customer_code'] }})
                    </p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-semibold bg-body text-white border border-white/20 font-monospace">
                    ID #{{ $container['id'] }}
                </span>
                <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-semibold btn-amber text-warning border border-warning-subtle font-monospace">
                    {{ $container['container_number'] }}
                </span>
            </div>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.customer_container_update', [encrypt_id($customer['id']), encrypt_id($container['id'])]) }}" method="POST" class="p-3 p-sm-5 bs-stack-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- SECTION 1: Data Utama Kontainer (Tabel container) -->
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary text-uppercase">
                        <i class="fa-solid fa-cube text-primary fs-sm"></i>
                        <span>1. Data Utama Kontainer (Tabel: <code class="text-primary font-monospace fw-bold text-lowercase">container</code>)</span>
                    </div>
                    <span class="fs-2xs text-body-secondary">Data identitas & status operasional kontainer</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <!-- Nomor Kontainer -->
                    <div>
                        <label for="container_number" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nomor Kontainer (No Kontainer) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-hashtag fs-xs"></i>
                            </div>
                            <input type="text" id="container_number" name="container_number" 
                                value="{{ old('container_number', $container['container_number']) }}" 
                                required 
                                class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fw-bold fs-sm text-uppercase shadow-sm" 
                                placeholder="Misal: ICCU1092831">
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Format: 4 huruf prefix + nomor serial kontainer.</p>
                    </div>

                    <!-- Ukuran & Kode Tipe Kontainer (container_detail.container_size_id -> container_size) -->
                    <div>
                        <label for="container_size_id" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Ukuran & Kode Tipe (<code class="text-primary font-monospace fs-2xs">container_detail.container_size_id</code>) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-ruler-combined fs-xs"></i>
                            </div>
                            <select id="container_size_id" name="container_size_id" required class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                @php
                                    $selectedSizeId = (int)($container['container_size_id'] ?? (\App\Models\Container::resolveSizeId($container['type_code'] ?? ($container['size'] ?? 1))));
                                @endphp
                                @if(isset($sizes) && count($sizes) > 0)
                                    @foreach($sizes as $sz)
                                        <option value="{{ $sz->container_size_id }}" {{ $selectedSizeId === (int)$sz->container_size_id ? 'selected' : '' }}>
                                            {{ $sz->code }} - {{ $sz->name }} ({{ $sz->teus }} TEU)
                                        </option>
                                    @endforeach
                                @else
                                    <option value="1" {{ $selectedSizeId === 1 ? 'selected' : '' }}>20_GP - 20ft General Purpose (1.00 TEU)</option>
                                    <option value="2" {{ $selectedSizeId === 2 ? 'selected' : '' }}>40_HC - 40ft High Cube (2.00 TEU)</option>
                                    <option value="3" {{ $selectedSizeId === 3 ? 'selected' : '' }}>40_GP - 40ft General Purpose (2.00 TEU)</option>
                                    <option value="4" {{ $selectedSizeId === 4 ? 'selected' : '' }}>45_HC - 45ft High Cube (2.25 TEU)</option>
                                    <option value="5" {{ $selectedSizeId === 5 ? 'selected' : '' }}>20_RF - 20ft Reefer (1.00 TEU)</option>
                                    <option value="6" {{ $selectedSizeId === 6 ? 'selected' : '' }}>40_RF - 40ft Reefer (2.00 TEU)</option>
                                    <option value="7" {{ $selectedSizeId === 7 ? 'selected' : '' }}>20_OT - 20ft Open Top (1.00 TEU)</option>
                                    <option value="8" {{ $selectedSizeId === 8 ? 'selected' : '' }}>40_FR - 40ft Flat Rack (2.00 TEU)</option>
                                    <option value="9" {{ $selectedSizeId === 9 ? 'selected' : '' }}>20_TK - 20ft ISO Tank (1.00 TEU)</option>
                                    <option value="10" {{ $selectedSizeId === 10 ? 'selected' : '' }}>21_GP - 21ft Domestic Special Purpose (1.05 TEU)</option>
                                @endif
                            </select>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Data ukuran disimpan di tabel <code class="text-primary font-monospace fs-2xs">container_detail</code> terhubung FK ke <code class="text-primary font-monospace fs-2xs">container_size</code>.</p>
                    </div>

                    <!-- Customer (Tabel container.customer_id -> customer.customer_id) -->
                    <div>
                        <label for="customer_id" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Customer (<code class="text-primary font-monospace fs-2xs">container.customer_id</code>) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-building-user fs-xs"></i>
                            </div>
                            <select id="customer_id" name="customer_id" required class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                <option value="">-- Pilih Customer (Pemilik) --</option>
                                @foreach($customersList ?? [] as $cust)
                                    @php
                                        $cIdVal = $cust['id'] ?? ($cust['customer_id'] ?? null);
                                        $cNameVal = $cust['name'] ?? '';
                                        $cShortVal = $cust['short_name'] ?? '';
                                        $cCodeVal = $cust['customer_code'] ?? '';
                                        $currentSelectedId = old('customer_id', $container['customer_id'] ?? ($customer['id'] ?? ''));
                                        $isSelected = (string)$currentSelectedId === (string)$cIdVal;
                                    @endphp
                                    <option value="{{ $cIdVal }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $cNameVal }}{{ $cShortVal ? ' (' . $cShortVal . ')' : '' }} {{ $cCodeVal ? '[' . $cCodeVal . ']' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Customer pemilik kontainer disimpan pada kolom <code class="text-primary font-monospace fs-2xs">container.customer_id</code>.</p>
                    </div>

                    <!-- Ownership Kontainer (Tabel container_detail.container_ownership_id -> container_ownership) -->
                    <div>
                        <label for="container_ownership_id" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Ownership Kontainer (<code class="text-primary font-monospace fs-2xs">container_detail.container_ownership_id</code>)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-id-badge fs-xs"></i>
                            </div>
                            <select id="container_ownership_id" name="container_ownership_id" class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                <option value="0">-- Pilih Ownership (Opsional) --</option>
                                @foreach($ownerships ?? [] as $own)
                                    @php
                                        $ownId = $own->container_ownership_id;
                                        $ownName = $own->ownership_name;
                                        $ownDesc = $own->ownership_name_2 ? ' (' . $own->ownership_name_2 . ')' : '';
                                        $currOwnId = (string)old('container_ownership_id', $container['container_ownership_id'] ?? '');
                                        $currOwnName = strtoupper(trim(old('ownership_name', $container['ownership_name'] ?? '')));
                                        $selected = ($currOwnId === (string)$ownId) || ($currOwnName === strtoupper(trim($ownName)));
                                    @endphp
                                    <option value="{{ $ownId }}" {{ $selected ? 'selected' : '' }}>
                                        {{ $ownName }}{{ $ownDesc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Terkoneksi ke tabel <code class="text-primary font-monospace fs-2xs">container_ownership</code> melalui <code class="text-primary font-monospace fs-2xs">container_detail.container_ownership_id</code>.</p>
                    </div>

                    <!-- Status Kontainer -->
                    <div>
                        <label for="status" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Status Kontainer <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-circle-dot fs-xs"></i>
                            </div>
                            <select id="status" name="status" required class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                @php
                                    $currStatus = strtolower(trim($container['status'] ?? 'Available'));
                                @endphp
                                <option value="Available" {{ in_array($currStatus, ['available', 'aktif']) ? 'selected' : '' }}>Available (Tersedia di Depo)</option>
                                <option value="Full / Loaded" {{ in_array($currStatus, ['full', 'full / loaded', 'loaded']) ? 'selected' : '' }}>Full / Loaded (Ada Muatan)</option>
                                <option value="Empty" {{ in_array($currStatus, ['empty', 'kosong']) ? 'selected' : '' }}>Empty (Kosong)</option>
                                <option value="Under Repair" {{ in_array($currStatus, ['under repair', 'repair', 'rusak']) ? 'selected' : '' }}>Under Repair (Dalam Perbaikan)</option>
                                <option value="Depot Out" {{ in_array($currStatus, ['depot out', 'out', 'tidak aktif', 'inactive']) ? 'selected' : '' }}>Depot Out (Keluar Depo)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Kondisi / Aktivitas -->
                    <div>
                        <label for="condition" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kondisi / Aktivitas Fisik
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-gears fs-xs"></i>
                            </div>
                            <select id="condition" name="condition" class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                @php
                                    $currCond = strtolower(trim($container['condition'] ?? 'available'));
                                @endphp
                                <option value="available" {{ $currCond === 'available' ? 'selected' : '' }}>Available (Siap Pakai / Ready)</option>
                                <option value="stuffing" {{ $currCond === 'stuffing' ? 'selected' : '' }}>Stuffing (Pemuatan Cargo)</option>
                                <option value="stripping" {{ $currCond === 'stripping' ? 'selected' : '' }}>Stripping (Pembongkaran Cargo)</option>
                                <option value="repair" {{ in_array($currCond, ['repair', 'under repair']) ? 'selected' : '' }}>Repair (Perbaikan Bengkel)</option>
                                <option value="stacking" {{ $currCond === 'stacking' ? 'selected' : '' }}>Stacking (Penumpukan di Blok Yard)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Status Container Yard (CY) -->
                    <div>
                        <label for="cy" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Status Container Yard (CY)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-truck-ramp-box fs-xs"></i>
                            </div>
                            <select id="cy" name="cy" class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                @php
                                    $currCy = strtolower(trim($container['cy'] ?? 'active'));
                                @endphp
                                <option value="active" {{ $currCy === 'active' ? 'selected' : '' }}>Active (Masih berada di dalam CY Depo)</option>
                                <option value="inactive" {{ $currCy === 'inactive' ? 'selected' : '' }}>Inactive (Sudah Gate Out / Keluar Depo)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Spesifikasi Fisik & Posisi Yard (Tabel container_detail) -->
            <div class="bs-stack-3 pt-2">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary text-uppercase">
                        <i class="fa-solid fa-map-location-dot text-indigo fs-sm"></i>
                        <span>2. Posisi Yard & Detail Fisik (Tabel: <code class="text-indigo font-monospace fw-bold text-lowercase">container_detail</code>)</span>
                    </div>
                    <span class="fs-2xs text-body-secondary">Koordinat penempatan dan mutu kontainer</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <!-- Kategori Kontainer (FK Master Kategori) -->
                    <div>
                        <label for="container_category_id" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kategori Kontainer (<code class="text-indigo font-monospace fs-2xs">container_categories</code>)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-tags fs-xs"></i>
                            </div>
                            <select id="container_category_id" name="container_category_id" class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories ?? [] as $cat)
                                    <option value="{{ $cat->container_category_id }}" {{ (string)old('container_category_id', $container['container_category_id'] ?? '') === (string)$cat->container_category_id ? 'selected' : '' }}>
                                        {{ $cat->name }} ({{ $cat->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Tersimpan di <code class="text-indigo font-monospace fs-2xs">container_detail.container_category_id</code>.</p>
                    </div>

                    <!-- Grade Kontainer (FK Master Grade) -->
                    <div>
                        <label for="container_grade_id" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Grade Mutu Kontainer (<code class="text-indigo font-monospace fs-2xs">container_grade</code>)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-award fs-xs"></i>
                            </div>
                            <select id="container_grade_id" name="container_grade_id" class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm">
                                <option value="">-- Pilih Grade Mutu --</option>
                                @foreach($grades ?? [] as $grd)
                                    <option value="{{ $grd->container_grade_id ?? $grd->grade_id }}" {{ (string)old('container_grade_id', $container['container_grade_id'] ?? '') === (string)($grd->container_grade_id ?? $grd->grade_id) ? 'selected' : '' }}>
                                        {{ $grd->container_grade_name ?? $grd->name }} ({{ $grd->container_grade_code ?? $grd->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Tersimpan di <code class="text-indigo font-monospace fs-2xs">container_detail.container_grade_id</code>.</p>
                    </div>

                    <!-- Depot / Lokasi Yard -->
                    <div>
                        <label for="yard" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Depot / Lokasi Yard (<code class="text-indigo font-monospace fs-2xs">container_detail.yard</code>)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-warehouse fs-xs"></i>
                            </div>
                            <input type="text" id="yard" name="yard" 
                                value="{{ old('yard', $container['yard'] ?? ($container['depot'] ?? 'MASAJI TATANAN CONTAINER (MTCON)')) }}" 
                                class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-medium fs-sm shadow-sm" 
                                placeholder="Nama Depot atau Yard penyimpanan">
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Depot atau yard penyimpanan fisik kontainer.</p>
                    </div>
                </div>

                <!-- Koordinat Blok / Row / Slot / Tier -->
                <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-3">
                    <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary">
                        <i class="fa-solid fa-location-crosshairs text-indigo"></i>
                        <span>Koordinat Penataan Yard (Block - Row - Slot - Tier)</span>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                        <!-- Blok -->
                        <div>
                            <label for="block" class="d-block fs-2xs fw-semibold text-body-secondary mb-1">
                                Blok (Block)
                            </label>
                            <input type="text" id="block" name="block" 
                                value="{{ old('block', $container['block'] ?? ($container['blok'] ?? '')) }}" 
                                class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase" 
                                placeholder="Contoh: Blok A">
                        </div>

                        <!-- Row -->
                        <div>
                            <label for="row" class="d-block fs-2xs fw-semibold text-body-secondary mb-1">
                                Row (Baris)
                            </label>
                            <input type="text" id="row" name="row" 
                                value="{{ old('row', $container['row'] ?? '') }}" 
                                class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fs-sm" 
                                placeholder="01">
                        </div>

                        <!-- Slot -->
                        <div>
                            <label for="slot" class="d-block fs-2xs fw-semibold text-body-secondary mb-1">
                                Slot (Slot)
                            </label>
                            <input type="text" id="slot" name="slot" 
                                value="{{ old('slot', $container['slot'] ?? '') }}" 
                                class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fs-sm" 
                                placeholder="1">
                        </div>

                        <!-- Tier -->
                        <div>
                            <label for="tier" class="d-block fs-2xs fw-semibold text-body-secondary mb-1">
                                Tier (Tingkat)
                            </label>
                            <input type="text" id="tier" name="tier" 
                                value="{{ old('tier', $container['tier'] ?? '') }}" 
                                class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fs-sm" 
                                placeholder="1">
                        </div>
                    </div>
                </div>

                <!-- Deskripsi / Keterangan Kondisi -->
                <div>
                    <label for="note" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Deskripsi / Keterangan Kondisi Kontainer (<code class="text-indigo font-monospace fs-2xs">container_detail.note</code>)
                    </label>
                    <textarea id="note" name="note" rows="3" 
                        class="w-100 p-3 rounded-3 border border-secondary-subtle bg-body text-body fs-sm shadow-sm resize-none" 
                        placeholder="Tambahkan catatan khusus, riwayat pemeliharaan, atau kondisi kerusakan kontainer...">{{ old('note', $container['note'] ?? ($container['deskripsi'] ?? '')) }}</textarea>
                </div>
            </div>

            <!-- Form Action Footer -->
            <div class="d-flex flex-column-reverse flex-sm-row align-items-sm-center justify-content-sm-between gap-3 pt-3 border-top border-secondary-subtle">
                <a href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-semibold fs-sm text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2"></i> Batal & Kembali
                </a>

                <div class="d-flex align-items-center gap-3">
                    <button type="reset" class="px-3 py-2 rounded-3 border border-secondary-subtle text-body-secondary fw-medium fs-sm cursor-pointer">
                        Reset
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 bg-gradient-indigo text-white fw-semibold fs-sm shadow shadow-blue-500/25 d-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan Kontainer & Detail</span>
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>
@endsection
