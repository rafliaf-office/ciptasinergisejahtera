@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $defaultBack = route('super.customer_vessels', encrypt_id($customer['id']));

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif (request()->filled('from')) {
        if (request('from') === 'detail') {
            $backUrl = route('super.customer_vessel_detail', [encrypt_id($customer['id']), encrypt_id($vessel['id'] ?? $vessel['vessel_id'])]);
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
                <a href="{{ route('super.customer_detail', $customer['id']) }}" class="">{{ $customer['name'] }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer_vessels', $customer['id']) }}" class="">Master Kapal</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-warning">Edit Armada</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-pen-to-square text-warning"></i>
                <span>Edit Data Armada: {{ $vessel['vessel_name'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_vessel_detail', [$customer['id'], $vessel['id'] ?? $vessel['vessel_id']]) }}" class="px-3 py-2 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle fs-sm fw-medium d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>Lihat Spesifikasi</span>
            </button>
            <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-xmark text-body-secondary"></i>
                <span>Batal</span>
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <!-- 2. Form Card Container -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Header Banner -->
        <div class="px-3 py-3 text-white d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 border-bottom border-warning-subtle">
            <div class="d-flex align-items-center gap-3">
                <div class="w-12 h-12 rounded-3 btn-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning fs-4 flex-shrink-0">
                    <i class="fa-solid fa-ship"></i>
                </div>
                <div>
                    <h2 class="fs-6 fw-bold text-white">Formulir Pembaruan Data Armada Kapal</h2>
                    <p class="fs-xs text-amber-200/80 mt-1">Customer Pemilik: <strong>{{ $customer['name'] }}</strong> ({{ $customer['customer_code'] }})</p>
                </div>
            </div>
            <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-semibold bg-body text-white border border-white/20 font-monospace w-fit">
                Vessel ID #{{ $vessel['id'] ?? $vessel['vessel_id'] }}
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.customer_vessel_update', [$customer['id'], $vessel['id'] ?? $vessel['vessel_id']]) }}" method="POST" class="p-3 p-sm-5 bs-stack-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- SECTION 1: Identitas & Klasifikasi Kapal -->
            <div class="bs-stack-3">
                <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary text-uppercase pb-2 border-bottom border-secondary-subtle">
                    <i class="fa-solid fa-id-card text-success fs-sm"></i>
                    <span>1. Identitas & Klasifikasi Kapal</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <!-- Nama Kapal -->
                    <div>
                        <label for="vessel_name" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nama Kapal (Vessel Name) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-ship fs-sm"></i>
                            </div>
                            <input type="text" id="vessel_name" name="vessel_name" value="{{ old('vessel_name', $vessel['vessel_name'] ?? '') }}" required placeholder="Contoh: KM Icon Nusantara V.01" class="w-100 ps-3 pe-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm fw-semibold">
                        </div>
                    </div>

                    <!-- Call Sign -->
                    <div>
                        <label for="call_sign" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Call Sign (Tanda Panggilan)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-tower-broadcast fs-sm"></i>
                            </div>
                            <input type="text" id="call_sign" name="call_sign" value="{{ old('call_sign', ($vessel['call_sign'] ?? '') === '-' ? '' : ($vessel['call_sign'] ?? '')) }}" placeholder="Contoh: PKIC1" class="w-100 ps-3 pe-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                        </div>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <!-- Nomor IMO -->
                    <div>
                        <label for="imo_number" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nomor IMO (IMO Number)
                        </label>
                        <div class="position-relative rounded-3">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-fingerprint fs-sm"></i>
                            </div>
                            <input type="text" id="imo_number" name="imo_number" value="{{ old('imo_number', ($vessel['imo_number'] ?? '') === '-' ? '' : ($vessel['imo_number'] ?? '')) }}" placeholder="Contoh: IMO 9481901" class="w-100 ps-3 pe-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                        </div>
                    </div>

                    <!-- Bendera Negara -->
                    <div>
                        <label for="flag" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Bendera Negara (Flag)
                        </label>
                        @php
                            $currentFlag = old('flag', $vessel['flag'] ?? 'Indonesia 🇮🇩');
                        @endphp
                        <select id="flag" name="flag" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                            <option value="Indonesia 🇮🇩" {{ str_contains($currentFlag, 'Indonesia') ? 'selected' : '' }}>Indonesia 🇮🇩</option>
                            <option value="Singapore 🇸🇬" {{ str_contains($currentFlag, 'Singapore') ? 'selected' : '' }}>Singapore 🇸🇬</option>
                            <option value="Panama 🇵🇦" {{ str_contains($currentFlag, 'Panama') ? 'selected' : '' }}>Panama 🇵🇦</option>
                            <option value="Liberia 🇱🇷" {{ str_contains($currentFlag, 'Liberia') ? 'selected' : '' }}>Liberia 🇱🇷</option>
                            <option value="Marshall Islands 🇲🇭" {{ str_contains($currentFlag, 'Marshall') ? 'selected' : '' }}>Marshall Islands 🇲🇭</option>
                            <option value="Hong Kong 🇭🇰" {{ str_contains($currentFlag, 'Hong Kong') ? 'selected' : '' }}>Hong Kong 🇭🇰</option>
                            <option value="Denmark 🇩🇰" {{ str_contains($currentFlag, 'Denmark') ? 'selected' : '' }}>Denmark 🇩🇰</option>
                            <option value="Japan 🇯🇵" {{ str_contains($currentFlag, 'Japan') ? 'selected' : '' }}>Japan 🇯🇵</option>
                        </select>
                    </div>

                    <!-- Tipe Kapal -->
                    <div>
                        <label for="vessel_type" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Tipe / Klasifikasi Kapal
                        </label>
                        @php
                            $currentType = old('vessel_type', $vessel['vessel_type'] ?? 'Container Ship (Feeder)');
                        @endphp
                        <select id="vessel_type" name="vessel_type" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                            <option value="Container Ship (Feeder)" {{ str_contains($currentType, 'Feeder') ? 'selected' : '' }}>Container Ship (Feeder)</option>
                            <option value="Container Ship" {{ $currentType === 'Container Ship' ? 'selected' : '' }}>Container Ship</option>
                            <option value="Fully Cellular Containership" {{ str_contains($currentType, 'Cellular') ? 'selected' : '' }}>Fully Cellular Containership</option>
                            <option value="Container Ship (Panamax)" {{ str_contains($currentType, 'Panamax') ? 'selected' : '' }}>Container Ship (Panamax)</option>
                            <option value="General Cargo / Box" {{ str_contains($currentType, 'Cargo') ? 'selected' : '' }}>General Cargo / Box</option>
                            <option value="Ro-Ro Container" {{ str_contains($currentType, 'Ro-Ro') ? 'selected' : '' }}>Ro-Ro Container</option>
                            <option value="Bulk Carrier" {{ str_contains($currentType, 'Bulk') ? 'selected' : '' }}>Bulk Carrier</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Kapasitas Muatan & Tonase -->
            <div class="bs-stack-3">
                <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary text-uppercase pb-2 border-bottom border-secondary-subtle">
                    <i class="fa-solid fa-boxes-stacked text-primary fs-sm"></i>
                    <span>2. Kapasitas Muatan & Tonase</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <!-- Kapasitas TEUs -->
                    <div>
                        <label for="capacity_teus" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kapasitas Kontainer (TEUs)
                        </label>
                        <input type="text" id="capacity_teus" name="capacity_teus" value="{{ old('capacity_teus', ($vessel['capacity_teus'] ?? '') === '-' ? '' : ($vessel['capacity_teus'] ?? '')) }}" placeholder="Contoh: 1,100 TEUs" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm fw-semibold text-primary">
                    </div>

                    <!-- Gross Tonnage (GRT) -->
                    <div>
                        <label for="grt" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Gross Tonnage (GRT)
                        </label>
                        <input type="text" id="grt" name="grt" value="{{ old('grt', ($vessel['grt'] ?? '') === '-' ? '' : ($vessel['grt'] ?? '')) }}" placeholder="Contoh: 8,400 GT" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                    </div>

                    <!-- Deadweight (DWT) -->
                    <div>
                        <label for="dwt" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Deadweight Tonnage (DWT)
                        </label>
                        <input type="text" id="dwt" name="dwt" value="{{ old('dwt', ($vessel['dwt'] ?? '') === '-' ? '' : ($vessel['dwt'] ?? '')) }}" placeholder="Contoh: 12,500 DWT" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Dimensi Fisik & Tahun -->
            <div class="bs-stack-3">
                <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary text-uppercase pb-2 border-bottom border-secondary-subtle">
                    <i class="fa-solid fa-ruler-combined text-indigo fs-sm"></i>
                    <span>3. Dimensi Fisik & Tahun Pembuatan</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <!-- LOA -->
                    <div>
                        <label for="loa" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Panjang Keseluruhan (LOA)
                        </label>
                        <input type="text" id="loa" name="loa" value="{{ old('loa', ($vessel['loa'] ?? '') === '-' ? '' : ($vessel['loa'] ?? '')) }}" placeholder="Contoh: 139.5 m" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                    </div>

                    <!-- Beam -->
                    <div>
                        <label for="beam" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Lebar Kapal (Beam)
                        </label>
                        <input type="text" id="beam" name="beam" value="{{ old('beam', ($vessel['beam'] ?? '') === '-' ? '' : ($vessel['beam'] ?? '')) }}" placeholder="Contoh: 22.0 m" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                    </div>

                    <!-- Draft -->
                    <div>
                        <label for="draft" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Draft Maksimal (Summer Draft)
                        </label>
                        <input type="text" id="draft" name="draft" value="{{ old('draft', ($vessel['draft'] ?? '') === '-' ? '' : ($vessel['draft'] ?? '')) }}" placeholder="Contoh: 7.8 m" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                    </div>

                    <!-- Built Year -->
                    <div>
                        <label for="built_year" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Tahun Pembuatan (Built Year)
                        </label>
                        <input type="text" id="built_year" name="built_year" value="{{ old('built_year', $vessel['built_year'] ?? date('Y')) }}" placeholder="Contoh: 2019" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Operasional, Trayek & Catatan -->
            <div class="bs-stack-3">
                <div class="d-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary text-uppercase pb-2 border-bottom border-secondary-subtle">
                    <i class="fa-solid fa-route text-success fs-sm"></i>
                    <span>4. Trayek Sandar, Operator & Status</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <!-- Rute Sandar -->
                    <div>
                        <label for="route_service" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Rute / Trayek Sandar (Service Route)
                        </label>
                        <input type="text" id="route_service" name="route_service" value="{{ old('route_service', ($vessel['route_service'] ?? '') === '-' ? '' : ($vessel['route_service'] ?? '')) }}" placeholder="Contoh: Surabaya - Balikpapan - Samarinda" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                    </div>

                    <!-- Shipping Agent -->
                    <div>
                        <label for="shipping_agent" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Agen Pelayaran / Operator
                        </label>
                        <input type="text" id="shipping_agent" name="shipping_agent" value="{{ old('shipping_agent', $vessel['shipping_agent'] ?? ($customer['name'] . ' Agency')) }}" placeholder="Contoh: PT Indo Container Line Agency" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                    </div>
                </div>

                <!-- Status Operasional -->
                <div>
                    <label for="status" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Status Operasional Kapal <span class="text-danger">*</span>
                    </label>
                    @php
                        $currentStatus = old('status', $vessel['status'] ?? 'Active / Sailing');
                    @endphp
                    <select id="status" name="status" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm fw-semibold">
                        <option value="Active / Sailing" {{ str_contains($currentStatus, 'Active') || str_contains($currentStatus, 'Sailing') ? 'selected' : '' }}>Active / Sailing (Aktif Berlayar)</option>
                        <option value="Docked / Berthing" {{ str_contains($currentStatus, 'Dock') || str_contains($currentStatus, 'Berth') ? 'selected' : '' }}>Docked / Berthing (Sandar di Dermaga)</option>
                        <option value="Under Maintenance" {{ str_contains($currentStatus, 'Maint') || str_contains($currentStatus, 'Repair') ? 'selected' : '' }}>Under Maintenance (Docking / Perbaikan)</option>
                        <option value="Inactive" {{ str_contains($currentStatus, 'Inactive') || str_contains($currentStatus, 'Lay-up') ? 'selected' : '' }}>Inactive / Lay-up (Tidak Aktif)</option>
                    </select>
                </div>

                <!-- Catatan Khusus -->
                <div>
                    <label for="notes" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Catatan Khusus Operasional
                    </label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Tambahkan catatan khusus teknis, sertifikat kapal, memo kapten, atau instruksi sandar..." class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm lh-lg">{{ old('notes', $vessel['notes'] ?? '') }}</textarea>
                </div>
            </div>

            <!-- Form Submit Buttons -->
            <div class="d-flex flex-column-reverse flex-sm-row align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="border-0 w-100 w-sm-auto px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-sm fw-semibold text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2"></i> Batal & Kembali
                </button>
                <button type="submit" class="w-100 w-sm-auto px-3 py-2 rounded-3 btn-amber text-white fs-sm fw-bold shadow shadow-amber-500/20 d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Armada</span>
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
