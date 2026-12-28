@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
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
                <span class="text-success">Detail Armada</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-ship text-success"></i>
                <span>Spesifikasi Armada: {{ $vessel['vessel_name'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_vessels', encrypt_id($customer['id'])) }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrow-left text-body-secondary"></i>
                <span>Kembali</span>
            </button>
            <button type="button" data-href="{{ route('super.customer_vessel_edit', [encrypt_id($customer['id']), encrypt_id($vessel['id'] ?? $vessel['vessel_id'])]) }}" class="px-3 py-2 rounded-3 btn-amber text-white fw-semibold fs-sm d-flex align-items-center gap-2 shadow shadow-amber-500/20 cursor-pointer">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Spesifikasi</span>
            </button>
            <button type="button" onclick="openDeleteVesselModal('{{ $vessel['id'] ?? $vessel['vessel_id'] }}', '{{ addslashes($vessel['vessel_name']) }}', '{{ addslashes($vessel['call_sign'] ?? '-') }}')" class="px-3 py-2 rounded-3 surface-soft-rose text-danger border border-danger-subtle fs-sm fw-semibold d-flex align-items-center gap-2 cursor-pointer shadow-sm">
                <i class="fa-solid fa-trash-can text-danger"></i>
                <span>Hapus Kapal</span>
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <!-- 2. Hero Card Banner -->
    @php
        $statusRaw = strtolower($vessel['status'] ?? 'active');
        $isSailing = str_contains($statusRaw, 'active') || str_contains($statusRaw, 'sailing');
        $isDocked = str_contains($statusRaw, 'dock');
        $isMaint = str_contains($statusRaw, 'maint') || str_contains($statusRaw, 'repair');
    @endphp
    <div class="rounded-4 p-3 p-sm-5 text-white shadow-lg position-relative overflow-hidden d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 border border-success-subtle">
        <div class="d-flex align-items-start align-items-sm-center gap-3">
            <div class="w-20 h-20 rounded-4 bg-gradient-emerald p-1 shadow-lg flex-shrink-0">
                <div class="w-100 h-100 app-modal-backdrop rounded-[14px] d-flex align-items-center justify-content-center fs-2 fw-bold text-success">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>
            <div class="bs-stack-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="px-2 py-1 rounded-2 bg-success text-white text-success border border-success-subtle fs-xs font-monospace fw-semibold">
                        <i class="fa-solid fa-tower-broadcast me-1"></i>{{ $vessel['call_sign'] ?? 'N/A' }}
                    </span>
                    <span class="px-2 py-1 rounded-2 bg-body text-light border border-white/10 fs-xs font-monospace">
                        <i class="fa-solid fa-fingerprint me-1 text-success"></i>{{ $vessel['imo_number'] ?? 'N/A' }}
                    </span>
                    <span class="px-2 py-1 rounded-2 bg-body text-light border border-white/10 fs-xs">
                        <i class="fa-solid fa-flag me-1 text-warning"></i>{{ $vessel['flag'] ?? 'Indonesia 🇮🇩' }}
                    </span>
                </div>
                <h2 class="fs-2 fw-bold text-white">{{ $vessel['vessel_name'] }}</h2>
                <p class="fs-xs text-light d-flex flex-wrap align-items-center gap-x-3 gap-y-1">
                    <span><i class="fa-solid fa-building text-success me-1"></i> Operator: <strong>{{ $vessel['shipping_agent'] ?? ($customer['name'] . ' Agency') }}</strong></span>
                    <span>•</span>
                    <span><i class="fa-solid fa-anchor text-primary me-1"></i> Tipe: {{ $vessel['vessel_type'] ?? 'Container Ship' }}</span>
                    <span>•</span>
                    <span><i class="fa-solid fa-calendar-check text-indigo me-1"></i> Dibuat Tahun: {{ $vessel['built_year'] ?? '-' }}</span>
                </p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 bg-body backdrop-blur-md px-3 py-3 rounded-4 border border-white/10 flex-shrink-0">
            <div class="text-end">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Status Operasional</span>
                @if($isSailing)
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold bg-success text-white text-success border border-success-subtle mt-1">
                        <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-pulse"></span>
                        {{ $vessel['status'] ?? 'Active / Sailing' }}
                    </span>
                @elseif($isDocked)
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold bg-primary text-white text-primary border border-info-subtle mt-1">
                        <span class="w-2 h-2 rounded-pill bg-blue-400"></span>
                        {{ $vessel['status'] ?? 'Docked / Berthing' }}
                    </span>
                @else
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold btn-amber text-warning border border-warning-subtle mt-1">
                        <span class="w-2 h-2 rounded-pill btn-amber"></span>
                        {{ $vessel['status'] ?? 'Under Maintenance' }}
                    </span>
                @endif
            </div>
            <div class="border-start border-white/10 ps-3 text-start">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Customer Pemilik</span>
                <a href="{{ route('super.customer_detail', $customer['id']) }}" class="fs-sm fw-bold text-white d-flex align-items-center gap-1 mt-1">
                    <span>{{ $customer['name'] }}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square fs-2xs text-success"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. Sub-Page Navigation Links (Preserves Context) -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 border-bottom border-secondary-subtle">
        <button type="button" data-href="{{ route('super.customer_detail', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Ringkasan Overview</span>
        </button>
        
        <button type="button" data-href="{{ route('super.customer_containers', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-boxes-stacked text-primary"></i>
            <span>Master Data Kontainer</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-bold">{{ $stats['total_containers'] ?? 0 }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_vessels', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-success text-white shadow shadow-emerald-500/20">
            <i class="fa-solid fa-ship"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill bg-body text-white fw-bold">{{ $stats['total_vessels'] ?? 0 }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_categories', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-tags text-indigo"></i>
            <span>Kategori & Grade</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_profile', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-file-contract text-warning"></i>
            <span>Profil & Dokumen Kontrak</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_gate_history', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
            <span>Riwayat Gate In / Out</span>
        </button>
    </div>

    <!-- 4. Key Metrics Grid Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Kapasitas Kontainer -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Kapasitas Muatan</span>
                <div class="fs-3 fw-bold text-primary mt-1 font-monospace">{{ $vessel['capacity_teus'] ?? '-' }}</div>
                <span class="fs-2xs text-body-secondary mt-1 d-block">Total Twenty-foot Equivalent Units</span>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <!-- Gross Tonnage & Deadweight -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Gross Tonnage (GRT)</span>
                <div class="fs-3 fw-bold text-success mt-1 font-monospace">{{ $vessel['grt'] ?? '-' }}</div>
                <span class="fs-2xs text-body-secondary mt-1 d-block">DWT: {{ $vessel['dwt'] ?? '-' }}</span>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-weight-hanging"></i>
            </div>
        </div>

        <!-- Dimensi LOA x Beam -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Panjang & Lebar</span>
                <div class="fs-4 fw-bold text-body mt-1 font-monospace">
                    {{ $vessel['loa'] ?? '-' }} × {{ $vessel['beam'] ?? '-' }}
                </div>
                <span class="fs-2xs text-body-secondary mt-1 d-block">Dimensi Panjang Keseluruhan (LOA) & Beam</span>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-ruler-combined"></i>
            </div>
        </div>

        <!-- Draft Max -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Draft Maksimal</span>
                <div class="fs-3 fw-bold text-warning mt-1 font-monospace">{{ $vessel['draft'] ?? '-' }}</div>
                <span class="fs-2xs text-body-secondary mt-1 d-block">Summer Draft Max Kedalaman Air</span>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-water"></i>
            </div>
        </div>
    </div>

    <!-- 5. Main Detail Specifications Cards -->
    <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">

        <!-- Left 2 Cols: Technical & Operational Specs -->
        <div class="bs-lg-col-span-2 bs-stack-4">

            <!-- Section A: Identitas Resmi Kapal -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-4">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-5">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-body fs-6">Identitas & Legalitas Kapal</h3>
                            <p class="fs-xs text-body-secondary">Data nomor pendaftaran maritim dan perizinan bendera negara</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 rounded-3 bg-body-tertiary text-body-secondary fs-xs font-monospace fw-semibold">
                        ID: #{{ $vessel['id'] ?? $vessel['vessel_id'] }}
                    </span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-xs">
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="text-body-secondary fw-semibold d-block">Nama Resmi Kapal (Vessel Name):</span>
                        <span class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-ship text-success"></i>
                            {{ $vessel['vessel_name'] }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="text-body-secondary fw-semibold d-block">Tanda Panggilan (Call Sign):</span>
                        <span class="fs-sm font-monospace fw-bold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-tower-broadcast text-primary"></i>
                            {{ $vessel['call_sign'] ?? '-' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="text-body-secondary fw-semibold d-block">Nomor IMO (IMO Number):</span>
                        <span class="fs-sm font-monospace fw-bold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-fingerprint text-indigo"></i>
                            {{ $vessel['imo_number'] ?? '-' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="text-body-secondary fw-semibold d-block">Bendera Pendaftaran (Flag):</span>
                        <span class="fs-sm fw-semibold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-flag text-warning"></i>
                            {{ $vessel['flag'] ?? 'Indonesia 🇮🇩' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="text-body-secondary fw-semibold d-block">Tipe / Klasifikasi Kapal:</span>
                        <span class="fs-sm fw-semibold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-shapes text-success"></i>
                            {{ $vessel['vessel_type'] ?? 'Container Ship (Feeder)' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="text-body-secondary fw-semibold d-block">Tahun Pembuatan (Built Year):</span>
                        <span class="fs-sm font-monospace fw-bold text-body d-flex align-items-center gap-2">
                            <i class="fa-regular fa-calendar-check text-indigo"></i>
                            {{ $vessel['built_year'] ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Section B: Operasional & Trayek Pelayaran -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-4">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-5">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-body fs-6">Rute & Operasional Sandar</h3>
                            <p class="fs-xs text-body-secondary">Trayek pelayaran, keagenan kapal, serta instruksi khusus</p>
                        </div>
                    </div>
                </div>

                <div class="bs-stack-3 fs-xs">
                    <!-- Rute Sandar -->
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-semibold d-block mb-2">Rute / Trayek Sandar (Service Route):</span>
                        <div class="d-flex align-items-center gap-2 text-body fw-semibold fs-sm">
                            <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs flex-shrink-0">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </div>
                            <span>{{ $vessel['route_service'] ?? 'Domestik / Belum ditentukan' }}</span>
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                            <span class="text-body-secondary fw-semibold d-block">Agen Pelayaran / Operator:</span>
                            <span class="fs-sm fw-semibold text-body d-flex align-items-center gap-2">
                                <i class="fa-solid fa-building text-body-secondary"></i>
                                {{ $vessel['shipping_agent'] ?? ($customer['name'] . ' Agency') }}
                            </span>
                        </div>

                        <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                            <span class="text-body-secondary fw-semibold d-block">Status Operasional Saat Ini:</span>
                            <span class="fs-sm fw-bold text-success d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-dot fs-xs"></i>
                                {{ $vessel['status'] ?? 'Active / Sailing' }}
                            </span>
                        </div>
                    </div>

                    <!-- Catatan Operasional -->
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-semibold d-block mb-1">Catatan Operasional Khusus:</span>
                        <p class="text-body-secondary fst-italic lh-lg fs-xs">
                            {{ !empty($vessel['notes']) ? $vessel['notes'] : 'Tidak ada catatan operasional khusus untuk armada kapal ini.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Section C: Spesifikasi Teknis Fisik & Dimensi -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-4">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-5">
                            <i class="fa-solid fa-compass-drafting"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-body fs-6">Dimensi Fisik & Kapasitas Teknis</h3>
                            <p class="fs-xs text-body-secondary">Parameter kelayakan sandar dermaga dan alokasi muatan kontainer</p>
                        </div>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3 fs-xs font-monospace">
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-medium d-block fs-2xs">Panjang LOA</span>
                        <span class="fs-sm fw-bold text-body mt-1 d-block">{{ $vessel['loa'] ?? '-' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-medium d-block fs-2xs">Lebar Beam</span>
                        <span class="fs-sm fw-bold text-body mt-1 d-block">{{ $vessel['beam'] ?? '-' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-medium d-block fs-2xs">Draft Maksimal</span>
                        <span class="fs-sm fw-bold text-body mt-1 d-block">{{ $vessel['draft'] ?? '-' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-medium d-block fs-2xs">Gross Tonnage (GRT)</span>
                        <span class="fs-sm fw-bold text-body mt-1 d-block">{{ $vessel['grt'] ?? '-' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-medium d-block fs-2xs">Deadweight (DWT)</span>
                        <span class="fs-sm fw-bold text-body mt-1 d-block">{{ $vessel['dwt'] ?? '-' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="text-body-secondary fw-medium d-block fs-2xs">Kapasitas Total TEUs</span>
                        <span class="fs-sm fw-bold text-primary mt-1 d-block">{{ $vessel['capacity_teus'] ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 1 Col: Customer Info & Quick Actions -->
        <div class="bs-stack-4">

            <!-- Card: Customer Pemilik -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-3">
                <div class="d-flex align-items-center gap-3 border-bottom border-secondary-subtle pb-3">
                    <div class="w-10 h-10 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-5">
                        <i class="fa-solid fa-building-user"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold text-body fs-sm">Customer Pemilik</h4>
                        <p class="fs-2xs text-body-secondary">Informasi entitas penyewa / depo</p>
                    </div>
                </div>

                <div class="bs-stack-3 fs-xs">
                    <div>
                        <span class="text-body-secondary d-block fs-2xs">Nama Perusahaan:</span>
                        <span class="fw-bold text-body fs-sm">{{ $customer['name'] }}</span>
                    </div>

                    <div class="d-grid bs-cols-2 gap-2 pt-2 border-top border-secondary-subtle">
                        <div>
                            <span class="text-body-secondary d-block fs-2xs">Kode Customer:</span>
                            <span class="font-monospace fw-bold text-body-secondary">{{ $customer['customer_code'] ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-body-secondary d-block fs-2xs">Kota:</span>
                            <span class="fw-semibold text-body-secondary">{{ $customer['city'] ?? 'Surabaya' }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-top border-secondary-subtle">
                        <span class="text-body-secondary d-block fs-2xs">PIC Operasional:</span>
                        <span class="fw-semibold text-body">{{ $customer['pic_name'] ?? 'PIC Operasional' }}</span>
                        @if(!empty($customer['phone']))
                            <div class="text-body-secondary font-monospace mt-1"><i class="fa-solid fa-phone fs-2xs me-1"></i>{{ $customer['phone'] }}</div>
                        @endif
                    </div>

                    <div class="pt-2 border-top border-secondary-subtle">
                        <span class="text-body-secondary d-block fs-2xs">Nomor Kontrak Depo:</span>
                        <span class="font-monospace fw-semibold text-warning">{{ $customer['contract_number'] ?? 'CTR-REG-2026' }}</span>
                    </div>
                </div>

                <div class="pt-3 border-top border-secondary-subtle">
                    <button type="button" data-href="{{ route('super.customer_detail', $customer['id']) }}" class="border-0 w-100 py-2 px-3 rounded-3 bg-body-tertiary text-body-secondary fw-medium fs-xs d-flex align-items-center justify-content-center gap-2">
                        <span>Lihat Profil Customer</span>
                        <i class="fa-solid fa-arrow-right fs-2xs"></i>
                    </button>
                </div>
            </div>

            <!-- Card: Manajemen Aksi Cepat -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-3">
                <h4 class="fw-bold text-body fs-sm d-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-success"></i>
                    <span>Tindakan Kelola Armada</span>
                </h4>

                <div class="bs-stack-2">
                    <button type="button" data-href="{{ route('super.customer_vessel_edit', [encrypt_id($customer['id']), encrypt_id($vessel['id'] ?? $vessel['vessel_id'])]) }}" class="w-100 py-2 px-3 rounded-3 btn-amber text-white fw-semibold fs-xs d-flex align-items-center justify-content-center gap-2 shadow-sm">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Edit Data Spesifikasi Kapal</span>
                    </button>

                    <button type="button" onclick="openDeleteVesselModal('{{ $vessel['id'] ?? $vessel['vessel_id'] }}', '{{ addslashes($vessel['vessel_name']) }}', '{{ addslashes($vessel['call_sign'] ?? '-') }}')" class="w-100 py-2 px-3 rounded-3 surface-soft-rose text-danger border border-danger-subtle fw-semibold fs-xs d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Hapus Kapal Ini</span>
                    </button>

                    <button type="button" data-href="{{ route('super.customer_vessels', encrypt_id($customer['id'])) }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="border-0 w-100 py-2 px-3 rounded-3 bg-body-tertiary text-body-secondary fw-semibold fs-xs d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali ke Master Kapal</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- MODAL DELETE VESSEL (PRESISI & AMAN TANPA OVERFLOW / LAYER ISSUE)          -->
<!-- ========================================================================= -->
<div id="modalDeleteVessel" class="position-fixed inset-0 z-[9999] app-modal-backdrop backdrop-blur-sm d-none d-flex align-items-center justify-content-center p-3 p-sm-4 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="position-relative w-100 max-w-md bg-body rounded-4 shadow-lg border border-secondary-subtle overflow-hidden my-auto" onclick="event.stopPropagation()">
        
        <!-- Top Danger Color Indicator -->
        <div class="h-1.5 w-100 bg-gradient-rose"></div>

        <div class="p-3 p-sm-5 bs-stack-4">
            <!-- Icon Alert & Header -->
            <div class="text-center">
                <div class="w-16 h-16 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto shadow-inner">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 id="deleteModalTitle" class="fs-5 fw-bold text-body mt-3">
                    Konfirmasi Hapus Armada Kapal
                </h3>
                <p class="fs-xs text-body-secondary mt-1">
                    Customer: <strong class="text-body-secondary fw-semibold">{{ $customer['name'] }}</strong>
                </p>
            </div>

            <!-- Target Vessel Preview Box -->
            <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle text-center bs-stack-1">
                <div class="fs-2xs fw-semibold text-body-secondary text-uppercase">Armada yang akan dihapus:</div>
                <div id="delete_vessel_name_display" class="fw-bold text-body fs-sm d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-ship text-danger"></i>
                    <span>{{ $vessel['vessel_name'] }}</span>
                </div>
                <div id="delete_vessel_info_display" class="fs-xs text-body-secondary font-monospace">
                    Call Sign: {{ $vessel['call_sign'] ?? '-' }}
                </div>
            </div>

            <!-- Warning Box Callout -->
            <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger fs-xs d-flex align-items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-danger fs-6 mt-1 flex-shrink-0"></i>
                <div class="bs-stack-1 lh-lg">
                    <strong class="fw-bold d-block">Peringatan: Tindakan ini permanen!</strong>
                    <span>Armada kapal ini akan dihapus dari basis data customer di sistem. Tindakan ini tidak dapat dibatalkan.</span>
                </div>
            </div>

            <!-- Modal Action Buttons -->
            <form id="formDeleteVesselAction" action="{{ url('/super/customer/' . $customer['id'] . '/vessel/' . ($vessel['id'] ?? $vessel['vessel_id']) . '/delete') }}" method="POST" class="pt-2">
                @csrf
                <div class="d-flex flex-column-reverse flex-sm-row align-items-center gap-3">
                    <button type="button" onclick="closeDeleteVesselModal()" class="w-100 w-50 py-2 px-3 rounded-3 bg-body-tertiary text-body-secondary fs-sm fw-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="w-100 w-50 py-2 px-3 rounded-3 bg-danger text-white fs-sm fw-semibold shadow shadow-rose-600/30 d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Ya, Hapus Kapal</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openDeleteVesselModal(id, name, callSign) {
    const modal = document.getElementById('modalDeleteVessel');
    const form = document.getElementById('formDeleteVesselAction');
    const nameDisplay = document.getElementById('delete_vessel_name_display');
    const infoDisplay = document.getElementById('delete_vessel_info_display');

    if (form) {
        form.action = "{{ url('/super/customer/' . $customer['id'] . '/vessel') }}/" + id + "/delete";
    }
    if (nameDisplay) {
        nameDisplay.innerHTML = '<i class="fa-solid fa-ship text-danger"></i> <span>' + name + '</span>';
    }
    if (infoDisplay) {
        infoDisplay.textContent = 'Call Sign: ' + (callSign || '-');
    }

    modal.classList.remove('d-none');
    document.body.classList.add('overflow-hidden');
}

function closeDeleteVesselModal() {
    const modal = document.getElementById('modalDeleteVessel');
    modal.classList.add('d-none');
    document.body.classList.remove('overflow-hidden');
}

// Close when clicking backdrop
document.getElementById('modalDeleteVessel').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteVesselModal();
    }
});

// Close with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteVesselModal();
    }
});
</script>
@endsection
