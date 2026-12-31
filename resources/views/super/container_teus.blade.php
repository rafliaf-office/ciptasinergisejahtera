@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3">
    <!-- Top Header & Breadcrumb -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-indigo">Setelan TEUs & Kapasitas Depo</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-gradient-amber d-flex align-items-center justify-content-center text-white shadow shadow-indigo-500/20">
                    <i class="fa-solid fa-sliders fs-5"></i>
                </div>
                <span>Setelan TEUs & Kapasitas Depo</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Konfigurasi faktor konversi TEUs (Twenty-foot Equivalent Unit) per tipe kontainer, batas kapasitas lapangan, dan formula kalkulasi okupansi real-time database.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.container_yard') }}" class="px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary fw-semibold fs-xs d-flex align-items-center gap-2">
                <i class="fa-solid fa-cubes-stacked fs-xs text-warning"></i>
                <span>Yard Map & Blok</span>
            </button>
            <button type="button" onclick="openAddTypeModal()" class="px-3 py-2 rounded-3 btn-indigo text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Tipe Kontainer</span>
            </button>
            <form action="{{ route('super.container_teus_reset_defaults') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset seluruh nilai TEUs dan pengaturan kapasitas ke standar ISO Depo CSS?');" class="d-inline">
                @csrf
                <button type="submit" class="px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body-secondary fw-semibold fs-xs d-flex align-items-center gap-2" title="Kembalikan ke standar ISO 20ft=1.0, 40ft=2.0, 45ft=2.25">
                    <i class="fa-solid fa-rotate-left fs-xs text-body-secondary"></i>
                    <span>Reset Standar ISO</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Flash Alert Messages -->
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger fs-sm shadow-sm">
        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
            <i class="fa-solid fa-triangle-exclamation text-danger"></i>
            <span>Terdapat beberapa kesalahan input:</span>
        </div>
        <ul class="bs-stack-1 fs-xs ms-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- 1. Real-Time Occupancy & TEUs Metric Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Card 1: Total TEUs Aktif di Lapangan -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">
                    TEUs Aktif di Yard
                </span>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                    <i class="fa-solid fa-boxes-stacked fs-xs"></i>
                </span>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold text-indigo">
                    {{ number_format($kpi['active_teus'] ?? 0, 2) }}
                </span>
                <span class="fs-sm fw-semibold text-body-secondary">TEUs</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <span>Total Fisik: <strong class="text-body fw-bold">{{ $kpi['active_stock'] ?? 0 }} Box</strong></span>
                <span>•</span>
                <span>Master: <strong class="text-body fw-bold">{{ number_format($kpi['total_teus'] ?? 0, 1) }} TEUs</strong></span>
            </div>
        </div>

        <!-- Card 2: Tingkat Okupansi Lapangan -->
        @php
            $occ = (float)($kpi['yard_occupancy'] ?? 0);
            $warn = (float)($warningThreshold ?? 75);
            $crit = (float)($dangerThreshold ?? 90);
            
            if ($occ >= $crit) {
                $statusColor = 'text-danger';
                $badgeBg = 'border surface-soft-rose text-danger border-danger-subtle';
                $barGradient = 'bg-gradient-rose';
                $statusText = 'Kritis / Penuh';
            } elseif ($occ >= $warn) {
                $statusColor = 'text-warning';
                $badgeBg = 'border surface-soft-amber text-warning border-warning-subtle';
                $barGradient = 'bg-gradient-amber';
                $statusText = 'Padat / Warning';
            } elseif ($occ > 0) {
                $statusColor = 'text-success';
                $badgeBg = 'border surface-soft-emerald text-success border-success-subtle';
                $barGradient = 'bg-gradient-emerald';
                $statusText = 'Normal / Aman';
            } else {
                $statusColor = 'text-body-secondary';
                $badgeBg = 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
                $barGradient = 'bs-noop';
                $statusText = 'Kosong (0%)';
            }
        @endphp
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">
                    Yard Occupancy Rate
                </span>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold border {{ $badgeBg }}">
                    <i class="fa-solid fa-gauge-high fs-xs"></i>
                    <span>{{ $statusText }}</span>
                </span>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold {{ $statusColor }} ">
                    {{ $kpi['yard_occupancy'] ?? 0 }}%
                </span>
                <span class="fs-xs fw-medium text-body-secondary">Basis: {{ strtoupper($occupancyBasis ?? 'TEUS') }}</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle">
                <div class="w-100 bg-body-tertiary rounded-pill h-2 overflow-hidden">
                    <div class=" {{ $barGradient }} h-2 rounded-pill" style="width: {{ min(100, $occ) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Kapasitas Depo -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">
                    Total Kapasitas Yard
                </span>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                    <i class="fa-solid fa-warehouse fs-xs"></i>
                </span>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold text-primary">
                    {{ number_format($yardCapacityTeus ?? 1500) }}
                </span>
                <span class="fs-sm fw-semibold text-body-secondary">TEUs</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <span>Maksimum Box Fisik:</span>
                <strong class="text-body fw-bold">{{ number_format($yardCapacityBox ?? 1200) }} Box</strong>
            </div>
        </div>

        <!-- Card 4: Sisa Kapasitas Tersedia -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">
                    Sisa Slot Tersedia
                </span>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                    <i class="fa-solid fa-circle-check fs-xs"></i>
                </span>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold text-success">
                    {{ number_format($kpi['available_teus'] ?? 1500, 2) }}
                </span>
                <span class="fs-sm fw-semibold text-body-secondary">TEUs Sisa</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <span>Tersisa Fisik:</span>
                <strong class="text-body fw-bold">{{ number_format($kpi['available_box'] ?? 1200) }} Box Tersedia</strong>
            </div>
        </div>
    </div>

    <!-- 2. Main Grid: Parameter Kapasitas Lapangan & Form Konfigurasi TEUs -->
    <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">
        
        <!-- Left Column: Pengaturan Kapasitas Lapangan Depo (4 Cols) -->
        <div class="bs-lg-col-span-4 bs-stack-4">
            <div class="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3 pb-3 border-bottom border-secondary-subtle">
                    <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-sm fw-bold">
                        <i class="fa-solid fa-wrench"></i>
                    </div>
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Parameter Kapasitas Yard</h2>
                        <p class="fs-2xs text-body-secondary">Pengaturan batas kapasitas & ambang batas peringatan</p>
                    </div>
                </div>

                <form action="{{ route('super.container_teus_update_capacity') }}" method="POST" class="mt-3 bs-stack-3">
                    @csrf
                    
                    <!-- Kapasitas Total TEUs -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                            Total Kapasitas Depo (TEUs) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <input type="number" step="1" min="1" max="100000" name="yard_capacity_teus" value="{{ old('yard_capacity_teus', $yardCapacityTeus ?? 1500) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm pe-3 fw-semibold">
                            <span class="position-absolute right-3 top-1/2 fs-xs fw-bold text-body-secondary">TEUs</span>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Standar internasional kapasitas tampung depo dalam satuan TEUs.</p>
                    </div>

                    <!-- Kapasitas Total Box Fisik -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                            Total Kapasitas Lapangan (Box Fisik) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <input type="number" step="1" min="1" max="50000" name="yard_capacity_box" value="{{ old('yard_capacity_box', $yardCapacityBox ?? 1200) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm pe-3 fw-semibold">
                            <span class="position-absolute right-3 top-1/2 fs-xs fw-bold text-body-secondary">Box</span>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Jumlah slot fisik maksimal penumpukan kontainer (Stacking slots).</p>
                    </div>

                    <!-- Basis Formula Perhitungan Okupansi -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Formula Basis Okupansi Utama <span class="text-danger">*</span>
                        </label>
                        <div class="d-grid bs-cols-2 gap-2">
                            <label class="d-flex align-items-center gap-2 p-3 rounded-3 border {{ ($occupancyBasis ?? 'teus') === 'teus' ? 'border border-primary-subtle surface-soft-indigo' : 'border border-secondary-subtle bg-body-tertiary' }} cursor-pointer">
                                <input type="radio" name="occupancy_calc_basis" value="teus" {{ ($occupancyBasis ?? 'teus') === 'teus' ? 'checked' : '' }} class="text-indigo">
                                <div>
                                    <span class="d-block fs-xs fw-bold text-body">TEUs (ISO)</span>
                                    <span class="fs-2xs text-body-secondary d-block">Rekomendasi</span>
                                </div>
                            </label>

                            <label class="d-flex align-items-center gap-2 p-3 rounded-3 border {{ ($occupancyBasis ?? 'teus') === 'box' ? 'border border-primary-subtle surface-soft-indigo' : 'border border-secondary-subtle bg-body-tertiary' }} cursor-pointer">
                                <input type="radio" name="occupancy_calc_basis" value="box" {{ ($occupancyBasis ?? 'teus') === 'box' ? 'checked' : '' }} class="text-indigo">
                                <div>
                                    <span class="d-block fs-xs fw-bold text-body">Box Fisik</span>
                                    <span class="fs-2xs text-body-secondary d-block">Jumlah Unit</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Ambang Batas Peringatan & Kritis (%) -->
                    <div class="d-grid bs-cols-2 gap-3 pt-2">
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                                Warning (%)
                            </label>
                            <div class="position-relative">
                                <input type="number" step="1" min="1" max="100" name="occupancy_warning_threshold" value="{{ old('occupancy_warning_threshold', $warningThreshold ?? 75) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm pe-3">
                                <span class="position-absolute right-2.5 top-1/2 fs-xs fw-bold text-warning">%</span>
                            </div>
                        </div>
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                                Kritis / Danger (%)
                            </label>
                            <div class="position-relative">
                                <input type="number" step="1" min="1" max="100" name="occupancy_danger_threshold" value="{{ old('occupancy_danger_threshold', $dangerThreshold ?? 90) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm pe-3">
                                <span class="position-absolute right-2.5 top-1/2 fs-xs fw-bold text-danger">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-100 py-2 px-3 rounded-3 btn-indigo text-white fw-bold fs-xs d-flex align-items-center justify-content-center gap-2 shadow shadow-indigo-500/20">
                            <i class="fa-solid fa-floppy-disk fs-xs"></i>
                            <span>Simpan Parameter Kapasitas</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card Simulator Proyeksi Okupansi Realtime -->
            <div class="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3 pb-3 border-bottom border-secondary-subtle">
                    <div class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-sm fw-bold">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Simulator TEUs & Okupansi</h2>
                        <p class="fs-2xs text-body-secondary">Proyeksi kalkulasi cepat penambahan unit kontainer</p>
                    </div>
                </div>

                <div class="mt-3 bs-stack-3">
                    <div class="d-grid bs-cols-3 gap-2">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">20ft Box</label>
                            <input type="number" id="sim-20ft" value="{{ $kpi['count_20'] ?? 0 }}" min="0" class="w-100 px-2 py-2 rounded-3 border border-secondary-subtle fs-xs fw-bold text-center bg-body-tertiary text-body" oninput="runTeusSimulator()">
                        </div>
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">40ft Box</label>
                            <input type="number" id="sim-40ft" value="{{ $kpi['count_40'] ?? 0 }}" min="0" class="w-100 px-2 py-2 rounded-3 border border-secondary-subtle fs-xs fw-bold text-center bg-body-tertiary text-body" oninput="runTeusSimulator()">
                        </div>
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">45ft Box</label>
                            <input type="number" id="sim-45ft" value="{{ $kpi['count_45'] ?? 0 }}" min="0" class="w-100 px-2 py-2 rounded-3 border border-secondary-subtle fs-xs fw-bold text-center bg-body-tertiary text-body" oninput="runTeusSimulator()">
                        </div>
                    </div>

                    <!-- Simulator Result Box -->
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-2">
                        <div class="d-flex align-items-center justify-content-between fs-xs">
                            <span class="text-body-secondary">Total Proyeksi Box:</span>
                            <span id="sim-total-box" class="fw-bold text-body">0 Box</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between fs-xs">
                            <span class="text-body-secondary">Total Proyeksi TEUs:</span>
                            <span id="sim-total-teus" class="fw-bold text-indigo">0.00 TEUs</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between fs-xs pt-2 border-top border-secondary-subtle">
                            <span class="fw-bold text-body-secondary">Proyeksi Okupansi:</span>
                            <span id="sim-occupancy-rate" class="fw-bold text-warning fs-sm">0.0%</span>
                        </div>
                        <div class="w-100 bg-body-secondary rounded-pill h-1.5 overflow-hidden">
                            <div id="sim-progress-bar" class="btn-indigo h-1.5 rounded-pill" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Form Tabel Konfigurasi TEUs per Tipe Kontainer (8 Cols) -->
        <div class="bs-lg-col-span-8 bs-stack-4">
            <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                <div class="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 bg-body-tertiary">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-6 fw-bold">
                            <i class="fa-solid fa-table-list"></i>
                        </div>
                        <div>
                            <h2 class="fs-6 fw-bold text-body">Daftar Faktor Pengali TEUs per Tipe Kontainer</h2>
                            <p class="fs-xs text-body-secondary">Ubah nilai TEUs dan sesuaikan langsung dengan kalkulasi database</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-xs fw-semibold px-2 py-1 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle">
                            Total: {{ count($containerTypes) }} Tipe
                        </span>
                    </div>
                </div>

                <form action="{{ route('super.container_teus_update_types') }}" method="POST" id="teusUpdateForm">
                    @csrf
                    
                    <div class="table-responsive">
                        <table class="w-100 text-start fs-xs text-body-secondary text-nowrap">
                            <thead class="bg-body-tertiary text-body-secondary text-uppercase fw-bold fs-2xs border-bottom border-secondary-subtle">
                                <tr>
                                    <th class="py-3 px-3">Tipe & Kode</th>
                                    <th class="py-3 px-3">Kategori Ukuran</th>
                                    <th class="py-3 px-3 text-center">Faktor TEUs <span class="text-danger">*</span></th>
                                    <th class="py-3 px-3 text-center">Stok Yard (Live)</th>
                                    <th class="py-3 px-3 text-center">Total TEUs</th>
                                    <th class="py-3 px-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bs-divide-y fw-medium">
                                @forelse($containerTypes as $type)
                                @php
                                    $stats = $typeStats[$type->type_id] ?? ['total_box' => 0, 'active_box' => 0, 'total_teus' => 0, 'active_teus' => 0];
                                @endphp
                                <tr class="">
                                    <!-- Tipe & Kode -->
                                    <td class="py-3 px-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="w-8 h-8 rounded-3 bg-body-tertiary d-flex align-items-center justify-content-center fw-bold text-body-secondary fs-xs flex-shrink-0">
                                                <i class="fa-solid fa-box text-indigo"></i>
                                            </div>
                                            <div>
                                                <input type="text" name="types[{{ $type->type_id }}][name]" value="{{ $type->name }}" class="fw-bold text-body fs-xs bg-transparent border-bottom border-transparent rounded-2 px-1 py-1 w-100">
                                                <span class="font-monospace fs-2xs text-indigo surface-soft-indigo px-2 py-1 rounded-2 fw-bold">
                                                    {{ $type->code }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Kategori Ukuran -->
                                    <td class="py-3 px-3">
                                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                            {{ $type->size_category }}
                                        </span>
                                    </td>

                                    <!-- Input Faktor TEUs (Editable) -->
                                    <td class="py-3 px-3 text-center">
                                        <div class="d-inline-flex align-items-center justify-content-center">
                                            <input type="number" step="0.01" min="0.1" max="10" name="types[{{ $type->type_id }}][teus]" value="{{ $type->teus }}" required class="w-20 px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body fw-bold text-center fs-xs shadow-sm">
                                        </div>
                                    </td>

                                    <!-- Stok Yard (Live) -->
                                    <td class="py-3 px-3 text-center">
                                        <span class="fw-bold text-body fs-xs">
                                            {{ $stats['active_box'] }} Box
                                        </span>
                                        <span class="d-block fs-2xs text-body-secondary">
                                            (Master: {{ $stats['total_box'] }})
                                        </span>
                                    </td>

                                    <!-- Total TEUs Terhitung -->
                                    <td class="py-3 px-3 text-center">
                                        <span class="fw-bold text-indigo fs-xs">
                                            {{ number_format($stats['active_teus'], 2) }}
                                        </span>
                                        <span class="d-block fs-2xs text-body-secondary">
                                            TEUs
                                        </span>
                                    </td>

                                    <!-- Status Aktif / Toggle -->
                                    <td class="py-3 px-3 text-center">
                                        <label class="d-inline-flex align-items-center cursor-pointer">
                                            <input type="checkbox" name="types[{{ $type->type_id }}][is_active]" value="1" {{ $type->is_active ? 'checked' : '' }} class="visually-hidden">
                                            <div class="position-relative w-9 h-5 bg-body-secondary rounded-pill rtl:peer-checked:after:-translate-x-full"></div>
                                        </label>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-body-secondary fs-xs">
                                        Tidak ada data tipe kontainer di database.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Action Buttons -->
                    <div class="p-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                        <div class="fs-xs text-body-secondary d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-info text-indigo"></i>
                            <span>Perubahan nilai TEUs akan otomatis memperbarui kalkulasi okupansi di seluruh sistem.</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 w-100 w-sm-auto">
                            <button type="submit" class="w-100 w-sm-auto px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs d-flex align-items-center justify-content-center gap-2 shadow shadow-indigo-500/20">
                                <i class="fa-solid fa-floppy-disk fs-xs"></i>
                                <span>Simpan Semua Perubahan Nilai TEUs</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Card Informasi Standar ISO TEUs -->
            <div class="text-white rounded-4 p-3 shadow border border-secondary-subtle">
                <div class="d-flex align-items-start gap-3">
                    <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-warning fs-5 flex-shrink-0">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <div class="bs-stack-2">
                        <h3 class="fs-sm fw-bold text-white d-flex align-items-center gap-2">
                            <span>Panduan Standar Internasional TEUs (Twenty-foot Equivalent Unit)</span>
                            <span class="fs-2xs btn-amber text-warning px-2 py-1 rounded-2 fw-semibold border border-warning-subtle">ISO 668</span>
                        </h3>
                        <p class="fs-xs text-light lh-lg">
                            <strong>TEUs</strong> adalah unit standar kapasitas kargo maritim berdasarkan kontainer standar ISO 20 kaki.
                        </p>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-2 pt-2 fs-2xs">
                            <div class="p-2 rounded-3 bg-body border border-white/10">
                                <span class="fw-bold text-warning d-block">20ft Container = 1.0 TEU</span>
                                <span class="text-body-secondary fs-2xs">Ukuran standar dasar (General Purpose / Dry)</span>
                            </div>
                            <div class="p-2 rounded-3 bg-body border border-white/10">
                                <span class="fw-bold text-indigo d-block">40ft Container = 2.0 TEUs</span>
                                <span class="text-body-secondary fs-2xs">Ukuran ganda (Standard Dry & High Cube)</span>
                            </div>
                            <div class="p-2 rounded-3 bg-body border border-white/10">
                                <span class="fw-bold text-success d-block">45ft Container = 2.25 TEUs</span>
                                <span class="text-body-secondary fs-2xs">Pallet Wide High Cube (Ekstra Panjang)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Tipe Kontainer Baru -->
<div id="addTypeModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
    <div class="bg-body rounded-4 max-w-lg w-100 border border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in">
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-sm">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3 class="fs-6 fw-bold text-body">Tambah Tipe Kontainer Baru</h3>
            </div>
            <button type="button" onclick="closeAddTypeModal()" class="text-body-secondary p-1">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="{{ route('super.container_teus_store_type') }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            
            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                        Kode Tipe <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="code" placeholder="Misal: 45_PW" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-xs font-monospace text-uppercase">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                        Kategori Ukuran <span class="text-danger">*</span>
                    </label>
                    <select name="size_category" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-xs">
                        <option value="20ft">20ft</option>
                        <option value="40ft">40ft</option>
                        <option value="45ft">45ft</option>
                        <option value="21ft">21ft (Domestic)</option>
                        <option value="Other">Lainnya / Khusus</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                    Nama Tipe Kontainer <span class="text-danger">*</span>
                </label>
                <input type="text" name="name" placeholder="Misal: 45ft Pallet Wide High Cube" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-xs">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                    Nilai TEUs (Faktor Pengali) <span class="text-danger">*</span>
                </label>
                <input type="number" step="0.01" min="0.1" max="10" name="teus" value="1.0" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-xs fw-bold">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary mb-1">
                    Keterangan Singkat
                </label>
                <textarea name="description" rows="2" placeholder="Deskripsi peruntukan kargo atau spesifikasi..." class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-xs"></textarea>
            </div>

            <div class="d-flex align-items-center gap-2 pt-1">
                <input type="checkbox" name="is_active" id="is_active_modal" value="1" checked class="border rounded-2 border-secondary-subtle text-indigo">
                <label for="is_active_modal" class="fs-xs fw-semibold text-body-secondary">
                    Aktifkan tipe kontainer ini dalam operasional depo
                </label>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeAddTypeModal()" class="px-3 py-2 rounded-3 border border-secondary-subtle text-body-secondary fs-xs fw-semibold">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-500/20">
                    Simpan Tipe Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddTypeModal() {
        document.getElementById('addTypeModal').classList.remove('d-none');
    }

    function closeAddTypeModal() {
        document.getElementById('addTypeModal').classList.add('d-none');
    }

    // Interactive Realtime Simulator
    function runTeusSimulator() {
        const c20 = parseInt(document.getElementById('sim-20ft').value) || 0;
        const c40 = parseInt(document.getElementById('sim-40ft').value) || 0;
        const c45 = parseInt(document.getElementById('sim-45ft').value) || 0;

        const totalBox = c20 + c40 + c45;
        const totalTeus = (c20 * 1.0) + (c40 * 2.0) + (c45 * 2.25);
        
        const capacityTeus = {{ (float)($yardCapacityTeus ?? 1500) }};
        const capacityBox = {{ (int)($yardCapacityBox ?? 1200) }};
        const basis = '{{ $occupancyBasis ?? "teus" }}';

        let occupancy = 0;
        if (basis === 'box') {
            occupancy = totalBox === 0 ? 0 : (totalBox / capacityBox) * 100;
        } else {
            occupancy = totalTeus === 0 ? 0 : (totalTeus / capacityTeus) * 100;
        }

        occupancy = Math.min(100, Math.round(occupancy * 10) / 10);

        document.getElementById('sim-total-box').textContent = totalBox + ' Box';
        document.getElementById('sim-total-teus').textContent = totalTeus.toFixed(2) + ' TEUs';
        document.getElementById('sim-occupancy-rate').textContent = occupancy.toFixed(1) + '%';
        
        const bar = document.getElementById('sim-progress-bar');
        bar.style.width = occupancy + '%';

        if (occupancy >= 90) {
            bar.className = 'bg-danger text-white h-1.5 rounded-pill';
            document.getElementById('sim-occupancy-rate').className = 'fw-bold text-danger fs-sm';
        } else if (occupancy >= 75) {
            bar.className = 'btn-amber h-1.5 rounded-pill';
            document.getElementById('sim-occupancy-rate').className = 'fw-bold text-warning fs-sm';
        } else {
            bar.className = 'btn-indigo h-1.5 rounded-pill';
            document.getElementById('sim-occupancy-rate').className = 'fw-bold text-indigo fs-sm';
        }
    }

    // Run once on load
    document.addEventListener('DOMContentLoaded', function() {
        runTeusSimulator();
    });
</script>
@endsection
