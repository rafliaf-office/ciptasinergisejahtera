@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Notification Alerts -->
    @if($errors->any())
        <div class="p-3 rounded-4 surface-soft-rose border-danger-subtle text-danger d-flex align-items-start justify-content-between shadow-sm">
            <div class="d-flex align-items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-danger fs-5 mt-1"></i>
                <div>
                    <h4 class="fs-sm fw-bold text-danger">Terjadi Kesalahan Validasi:</h4>
                    <ul class="fs-xs mt-1 bs-stack-1 text-danger fw-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-danger">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @php
        $isDepoA = ($currentBlock['yard_code'] ?? '') === 'DEPO_A' || $blockKey <= 'E';
        $depoName = $isDepoA ? 'Depo A' : 'Depo B';
        $isFullCategory = ($currentBlock['category_type'] ?? '') === 'FULL';
        $colorTheme = $isFullCategory ? 'blue' : 'amber';
        @endphp

    <!-- 1. Header Page Title -->
    <div class="d-flex flex-column gap-3">
        <div>
            <div class="d-flex align-items-start align-items-sm-center gap-3">
                <div class="w-12 h-12 rounded-4 bg-{{ $colorTheme }}-50 border border-{{ $colorTheme }}-200 d-flex align-items-center justify-content-center text-{{ $colorTheme }}-700 fw-bold fs-4 shadow-sm flex-shrink-0">
                    {{ $currentBlock['key'] }}
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h1 class="fs-3 fw-bold text-body">{{ $currentBlock['name'] }}</h1>
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold {{ $isDepoA ? 'surface-soft-amber text-warning' : 'surface-soft-cyan text-primary' }}">
                            {{ $depoName }}
                        </span>
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase {{ $isFullCategory ? 'bg-primary text-white' : 'btn-amber text-white' }}">
                            {{ $currentBlock['category_type'] ?? ($isFullCategory ? 'FULL' : 'EMPTY') }}
                        </span>
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold bg-{{ $colorTheme }}-50 text-{{ $colorTheme }}-700 border border-{{ $colorTheme }}-200">
                            {{ $occupancyPct }}% Terisi
                        </span>
                                            </div>
                    <p class="fs-sm text-body-secondary mt-1">{{ $currentBlock['desc'] }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Controls (Ditaruh di Bawah, Diurutkan dari Tombol Kembali Dulu) -->
        <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
            <!-- 1. Tombol Kembali (Urutan Pertama) -->
            <button type="button" data-href="{{ route('super.container_yard') }}" 
               class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer"
               title="Kembali ke Container Yard">
                <i class="fa-solid fa-arrow-left fs-xs"></i>
                <span>Kembali</span>
            </button>
            
            <!-- 2. Tempatkan Kontainer ke Blok Trigger -->
            <button type="button" 
                    onclick="openAddBlockDetailModal()"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-bold text-white bg-success rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tempatkan Kontainer</span>
            </button>

            <!-- 3. Atur Parameter Blok Trigger -->
            <button type="button" 
                    onclick='openBlockSettingsModal(@json($currentBlock))'
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-sliders text-warning fs-xs"></i>
                <span>Atur Blok (Tier {{ $maxTier }})</span>
            </button>
        </div>
    </div>

    <!-- 3. Key Metrics Cards for this Block -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        
        <!-- Card 1: Total Okupansi & Kapasitas -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-uppercase text-body-secondary">Utilisasi Kapasitas</span>
                    <span class="w-8 h-8 rounded-3 bg-{{ $colorTheme }}-50 text-{{ $colorTheme }}-600 d-flex align-items-center justify-content-center fw-bold fs-xs border border-{{ $colorTheme }}-100">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span class="fs-2 fw-bold text-body">{{ $totalInBlock }}</span>
                    <span class="fs-xs text-body-secondary fw-medium">/ {{ $maxCapacity }} Max Box</span>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between fs-xs text-body-secondary mb-1 fw-medium">
                        <span>Persentase Okupansi:</span>
                        <span class="fw-bold text-{{ $colorTheme }}-700">{{ $occupancyPct }}%</span>
                    </div>
                    <div class="w-100 bg-body-tertiary rounded-pill h-2 overflow-hidden">
                        <div class="bg-{{ $colorTheme }}-500 h-2 rounded-pill" style="width: {{ $occupancyPct }}%"></div>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary d-flex align-items-center justify-content-between">
                <span>Fondasi: {{ $currentBlock['ground_support'] ?? 'Reinforced Concrete' }}</span>
            </div>
        </div>

        <!-- Card 2: Sisa Slot & Batas Tier 4 -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-uppercase text-body-secondary">Ketersediaan Slot</span>
                    <span class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold fs-xs border-success-subtle">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span class="fs-2 fw-bold text-success">{{ $availableSlots }}</span>
                    <span class="fs-xs text-body-secondary fw-medium">Slot Kosong</span>
                </div>
                <div class="mt-3 bs-stack-2 fs-xs text-body-secondary">
                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">Maksimum Stacking:</span>
                        <strong class="text-body">Tier {{ $maxTier }} (Standar Lapangan)</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">Kapasitas Lantai:</span>
                        <strong class="text-body">{{ $currentBlock['ground_capacity'] ?? ($slots * $rows) }} Box Ground</strong>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle fs-2xs text-success fw-medium d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>Siap menerima alokasi baru</span>
            </div>
        </div>

        <!-- Card 3: Distribusi Ukuran Box -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-uppercase text-body-secondary">Komposisi Ukuran</span>
                    <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-xs border-primary-subtle">
                        <i class="fa-solid fa-ruler-combined"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span class="fs-2 fw-bold text-indigo">{{ $totalInBlock }}</span>
                    <span class="fs-xs text-body-secondary fw-medium">Total Box</span>
                </div>
                <div class="mt-3 d-grid bs-cols-3 gap-2 text-center">
                    <div class="p-2 bg-body-tertiary rounded-3 border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary text-uppercase d-block fw-semibold">20ft</span>
                        <span class="fs-xs fw-bold text-body font-monospace">{{ $count20 }}</span>
                    </div>
                    <div class="p-2 surface-soft-indigo rounded-3 border-primary-subtle">
                        <span class="fs-2xs text-indigo text-uppercase d-block fw-semibold">40ft</span>
                        <span class="fs-xs fw-bold text-indigo font-monospace">{{ $count40 }}</span>
                    </div>
                    <div class="p-2 surface-soft-amber rounded-3 border-warning-subtle">
                        <span class="fs-2xs text-warning text-uppercase d-block fw-semibold">45ft</span>
                        <span class="fs-xs fw-bold text-warning font-monospace">{{ $count45 }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                <span>Rasio TEUs: {{ $count20 + ($count40 * 2) + ($count45 * 2) }} TEUs</span>
            </div>
        </div>

        <!-- Card 4: Breakdown Status Muatan -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-uppercase text-body-secondary">Status Muatan</span>
                    <span class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fw-bold fs-xs border-info-subtle">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span class="fs-2 fw-bold text-body">{{ $countAvailable }}</span>
                    <span class="fs-xs text-success fw-semibold">Available</span>
                </div>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    <button type="button" onclick="dtBlockEngine.filterByStatus('Available')" class="px-2 py-1 rounded-2 fs-2xs fw-medium surface-soft-emerald text-success border-success-subtle">
                        {{ $countAvailable }} Siap Pakai
                    </button>
                    <button type="button" onclick="dtBlockEngine.filterByStatus('Full / Loaded')" class="px-2 py-1 rounded-2 fs-2xs fw-medium surface-soft-cyan text-primary border-info-subtle">
                        {{ $countLoaded }} Full
                    </button>
                    <button type="button" onclick="dtBlockEngine.filterByStatus('Empty')" class="px-2 py-1 rounded-2 fs-2xs fw-medium bg-body-tertiary text-body-secondary border-secondary-subtle">
                        {{ $countEmpty }} Empty
                    </button>
                    @if($countRepair > 0)
                    <button type="button" onclick="dtBlockEngine.filterByStatus('Under Repair')" class="px-2 py-1 rounded-2 fs-2xs fw-medium surface-soft-rose text-danger border-danger-subtle">
                        {{ $countRepair }} Repair
                    </button>
                    @endif
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                <span>Klik badge untuk memfilter tabel</span>
            </div>
        </div>

    </div>

    <!-- 5. Visualisasi Grid Stacking N-Tier (Full Width Seukuran Card dengan Navtabs Sesuai Database) -->
    <div class="bg-body rounded-4 shadow-sm border-secondary-subtle overflow-hidden">
        <!-- Card Header with Title and Dimensions -->
        <div class="p-3 p-sm-4 border-bottom border-secondary-subtle d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 bg-body">
            <div>
                <h3 class="fs-5 fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-layer-group text-{{ $colorTheme }}-600"></i>
                    <span>Visualisasi Grid {{ $maxTier }}-Tier (Tumpukan {{ $currentBlock['code'] }})</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">
                    Dimensi Blok: <strong>{{ $slots }} Slot (Kolom) × {{ $rows }} Row (Baris)</strong> • Batas Stacking: <strong>Tier 1 s/d Tier {{ $maxTier }}</strong> (Kapasitas: {{ $currentBlock['max_capacity'] ?? ($slots * $rows * $maxTier) }} Box)
                </p>
            </div>
            
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" 
                        onclick="openAddBlockDetailModal()" 
                        class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white bg-success rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-plus fs-xs"></i>
                    <span>+ Tempatkan Kontainer</span>
                </button>
            </div>
        </div>

        <!-- Navtabs Tiers (Dihasilkan Sesuai Data max_tier dari Database container_block & container_block_detail) -->
        <div class="border-bottom border-secondary-subtle bg-body-tertiary px-3 px-sm-4 pt-2 overflow-x-auto">
            <div class="d-flex align-items-center gap-2 min-w-max">
                @for($t = 1; $t <= $maxTier; $t++)
                    @php 
                        $tData = $tiersData[$t] ?? null;
                        $occCount = $tData['occupied_count'] ?? 0;
                        $availCount = $tData['available_count'] ?? ($slots * $rows);
                    @endphp
                    <button type="button" 
                            id="tier-navtab-btn-{{ $t }}"
                            onclick="switchTierNavtab({{ $t }})"
                            class="tier-navtab-btn group d-inline-flex align-items-center gap-2 px-3 py-3 fs-xs fw-semibold border-b-2 cursor-pointer {{ $t === 1 ? 'border-' . $colorTheme . '-600 text-' . $colorTheme . '-700 bg-body rounded-top-3 shadow-sm fw-bold' : 'border-transparent text-body-secondary' }}">
                        <span class="w-6 h-6 rounded-3 d-flex align-items-center justify-content-center fs-xs fw-bold {{ $t === 1 ? 'bg-' . $colorTheme . '-100 text-' . $colorTheme . '-700' : 'bg-body-secondary text-body-secondary' }}">
                            T{{ $t }}
                        </span>
                        <span>Tier {{ $t }} {{ $t === 1 ? '(Base / Lantai)' : ($t === $maxTier ? '(Top)' : '') }}</span>
                        @if($availCount > 0)
                            <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border-success-subtle">
                                {{ $availCount }} Tersedia
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-rose text-danger border-danger-subtle">
                                0 Tersedia
                            </span>
                        @endif
                    </button>
                @endfor
            </div>
        </div>

        <!-- Tier Grid Panels: Full-Width Seukuran Card -->
        <div class="p-3 p-sm-4 bg-body-tertiary">
            @for($t = 1; $t <= $maxTier; $t++)
            @php $tData = $tiersData[$t] ?? null; @endphp
            <div id="tier-navpanel-{{ $t }}" class="tier-navpanel {{ $t === 1 ? '' : 'd-none' }} bs-stack-3">
                
                <!-- Full-Width Responsive Grid Container -->
                <div class="w-100 bg-body rounded-4 border-secondary-subtle p-3 p-sm-4 shadow-sm overflow-x-auto">
                    <div class="min-w-[640px] w-100">
                        
                        <!-- 1. Column Header (Slot S1 s/d S5) Full Width -->
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <!-- Left Corner Spacer matching Row Header -->
                            <div class="w-14 w-16 flex-shrink-0 text-center fs-2xs fw-bold text-body-secondary text-uppercase py-2 bg-body-tertiary rounded-3 border-secondary-subtle">
                                ROW \ SLOT
                            </div>
                            <!-- Slot Columns Grid Full Width -->
                            <div class="d-grid gap-2 w-100 flex-grow-1" style="grid-template-columns: repeat({{ $slots }}, minmax(0, 1fr));">
                                @for($s = 1; $s <= $slots; $s++)
                                    <div class="py-2 text-center fs-xs fw-bold text-body-secondary bg-body-tertiary rounded-3 border-secondary-subtle shadow-sm">
                                        Slot {{ $s }}
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- 2. Grid Rows Full Width -->
                        @for($r = 1; $r <= $rows; $r++)
                            <div class="d-flex align-items-stretch gap-2 mb-2">
                                <!-- Left Row Header -->
                                <div class="w-14 w-16 flex-shrink-0 d-flex align-items-center justify-content-center fw-bold fs-xs text-body-secondary bg-body-tertiary rounded-3 border-secondary-subtle shadow-sm">
                                    Row {{ $r }}
                                </div>
                                
                                <!-- Row Cells Full Width -->
                                <div class="d-grid gap-2 w-100 flex-grow-1" style="grid-template-columns: repeat({{ $slots }}, minmax(0, 1fr));">
                                    @for($s = 1; $s <= $slots; $s++)
                                        @php
                                            $cell = $tData['grid'][$r][$s] ?? null;
                                            if (!empty($cell['is_span_continuation'])) {
                                                continue;
                                            }
                                            $isOccupied = $cell['is_occupied'] ?? false;
                                            $cBox = $cell['container'] ?? null;
                                            $cellSpan = (int) ($cell['slot_span'] ?? 1);
                                            $cellSlotEnd = (int) ($cell['slot_end'] ?? $s);
                                            $coordBadge = ($isOccupied && $cellSpan === 2 && $cellSlotEnd > $s)
                                                ? "R{$r}•S{$s}–S{$cellSlotEnd}"
                                                : "R{$r}•S{$s}";
                                        @endphp
                                        @if($isOccupied)
                                            <!-- Occupied Cell (spans 2 columns for 40ft+) -->
                                            <div onclick='openCellDetailModal(@json($cBox), {{ $s }}, {{ $r }}, {{ $t }})'
                                                 title="Row {{ $r }}, {{ $cellSpan === 2 ? "Slot {$s}–{$cellSlotEnd} (2 Slot 20ft)" : "Slot {$s}" }}, Tier {{ $t }} - {{ $cBox['container_number'] ?? 'TERISI' }} (Klik untuk detail / pindah / keluarkan)"
                                                 @if($cellSpan === 2 && $cellSlotEnd > $s) style="grid-column: span 2;" @endif
                                                 class="w-100 min-h-[72px] min-h-[82px] bg-danger text-white rounded-3 border-danger-subtle shadow-sm p-2 p-sm-2 d-flex flex-column justify-content-between cursor-pointer user-select-none group position-relative overflow-hidden">
                                                
                                                <!-- Top Info -->
                                                <div class="d-flex align-items-center justify-content-between fs-2xs fw-semibold text-white">
                                                    <span class="bg-dark bg-opacity-25 px-2 py-1 rounded-2 font-monospace fw-bold">{{ $coordBadge }}</span>
                                                    <span class="d-flex align-items-center gap-1 fw-bold">
                                                        @if($cellSpan === 2)
                                                            <span class="badge bg-warning text-dark fs-2xs">2 Slot</span>
                                                        @endif
                                                        <i class="fa-solid fa-lock fs-2xs"></i>
                                                        <span class="d-none d-sm-inline">Tier {{ $t }}</span>
                                                    </span>
                                                </div>

                                                <!-- Container Number -->
                                                <div class="my-1 text-center">
                                                    <strong class="fs-xs fs-6 fw-bold text-white drop-shadow-xs d-block text-truncate">
                                                        {{ $cBox['container_number'] ?? 'TERISI' }}
                                                    </strong>
                                                    <span class="fs-2xs text-danger fw-medium text-truncate d-block opacity-90">
                                                        {{ $cBox['size'] ?? '40ft' }} {{ !empty($cBox['type']) ? '• ' . $cBox['type'] : '' }}
                                                    </span>
                                                </div>

                                                <!-- Bottom Hover Hint -->
                                                <div class="fs-2xs text-white d-flex align-items-center justify-content-between pt-1 border-top border-white/20">
                                                    <span class="text-truncate">{{ $cBox['customer'] ?? 'Occupied' }}</span>
                                                    <span class="d-none fw-bold text-warning">Detail &rarr;</span>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Empty / Available Cell (Green) -->
                                            <div onclick="openAddBlockDetailModal({{ $s }}, {{ $r }}, {{ $t }})"
                                                 title="Row {{ $r }}, Slot {{ $s }}, Tier {{ $t }} - Tersedia / Kosong (Klik untuk isi slot)"
                                                 class="w-100 min-h-[72px] min-h-[82px] bg-success text-white rounded-3 border-success-subtle shadow-sm p-2 p-sm-2 d-flex flex-column justify-content-between cursor-pointer user-select-none group position-relative overflow-hidden">
                                                
                                                <!-- Top Info -->
                                                <div class="d-flex align-items-center justify-content-between fs-2xs fw-semibold text-white">
                                                    <span class="bg-dark bg-opacity-25 px-2 py-1 rounded-2 font-monospace fw-bold">R{{ $r }}•S{{ $s }}</span>
                                                    <span class="opacity-75 fs-2xs">Tier {{ $t }}</span>
                                                </div>

                                                <!-- Center Info -->
                                                <div class="my-1 text-center">
                                                    <span class="fs-xs fw-bold text-white drop-shadow-xs d-block">
                                                        KOSONG
                                                    </span>
                                                    <span class="d-none align-items-center gap-1 px-2 py-1 rounded-3 bg-body text-success fs-xs fw-bold shadow-sm">
                                                        <i class="fa-solid fa-plus fs-2xs"></i> ISI SLOT
                                                    </span>
                                                </div>

                                                <!-- Bottom Info -->
                                                <div class="fs-2xs text-white d-flex align-items-center justify-content-between pt-1 border-top border-white/20">
                                                    <span>Tersedia</span>
                                                    <span class="font-monospace fs-2xs opacity-75">Ready</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        @endfor

                    </div>
                </div>

                <!-- 3. Footer Legend & Summary for this Tier -->
                <div class="bg-body rounded-3 border-secondary-subtle p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 fs-xs text-body-secondary">
                    <div class="d-flex flex-wrap align-items-center gap-3 gap-sm-4 fw-semibold">
                        <span class="d-flex align-items-center gap-2">
                            <span class="w-4 h-4 rounded-2 bg-[#dc2626] border-danger-subtle d-inline-block shadow-sm"></span>
                            <span>Terisi: <strong class="text-danger fw-bold font-monospace">{{ $tData['occupied_count'] ?? 0 }} Slot</strong></span>
                        </span>
                        <span class="d-flex align-items-center gap-2">
                            <span class="w-4 h-4 rounded-2 bg-[#00a651] border-success-subtle d-inline-block shadow-sm"></span>
                            <span>Kosong / Tersedia: <strong class="text-success fw-bold font-monospace">{{ $tData['available_count'] ?? 0 }} Slot</strong></span>
                        </span>
                        <span class="text-light">|</span>
                        <span class="text-body-secondary">
                            Total Kapasitas Tier {{ $t }}: <strong class="text-body">{{ $slots * $rows }} Box</strong>
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-body-secondary">Utilisasi Tier {{ $t }}:</span>
                        <span class="px-2 py-1 rounded-pill fw-bold fs-xs {{ ($tData['occupied_count'] ?? 0) > 0 ? 'surface-soft-amber text-warning border-warning-subtle' : 'bg-body-tertiary text-body-secondary' }}">
                            {{ $tData['occupancy_pct'] ?? 0 }}%
                        </span>
                    </div>
                </div>

            </div>
            @endfor
        </div>
    </div>

    <!-- 6. Real-Time Block Containers DataTable with Search, Filter & Pagination -->
    <div class="bg-body rounded-4 shadow-sm border-secondary-subtle overflow-hidden">
        
        <!-- Table Header & Tab Title -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
            <div class="d-flex align-items-center gap-3 -mb-px">
                <button type="button" class="pb-3 px-1 border-b-2 border-{{ $colorTheme }}-600 fw-bold fs-sm text-{{ $colorTheme }}-700 d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-table-list fs-xs"></i>
                    <span>Daftar Kontainer di {{ $currentBlock['name'] }}</span>
                    <span id="dt-badge-count" class="px-2 py-1 fs-xs rounded-pill bg-{{ $colorTheme }}-100 text-{{ $colorTheme }}-800 fw-semibold font-monospace">
                        {{ $totalInBlock }}
                    </span>
                </button>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 pb-3">
                <button type="button"
                        onclick="openBatchBlockDetailModal()"
                        class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                    <i class="fa-solid fa-layer-group fs-2xs"></i>
                    <span>+ Batch Tempatkan</span>
                </button>
                <button type="button"
                        onclick="openBatchEditModal()"
                        class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-warning surface-soft-amber border-warning-subtle shadow-sm cursor-pointer">
                    <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                    <span>Batch Edit</span>
                </button>
                <button type="button"
                        onclick="openBatchDeleteModal()"
                        class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-danger surface-soft-rose border-danger-subtle shadow-sm cursor-pointer">
                    <i class="fa-solid fa-trash-can fs-2xs"></i>
                    <span>Batch Hapus</span>
                </button>
                            </div>
        </div>

        <!-- Filter & Search Toolbar Lengkap -->
        @php
            $uniqueCustomers = $blockContainers->pluck('customer')->filter(fn($c) => !empty($c) && $c !== '-')->unique()->sort()->values();
        @endphp
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle bs-stack-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="position-relative w-100 w-72">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="dt-search-input" 
                           oninput="dtBlockEngine.onSearchInput(this.value)"
                           placeholder="Cari No Kontainer, Slot, Row, Kapal..." 
                           class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body placeholder-gray-400 shadow-sm">
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="dt-filter-slot" onchange="dtBlockEngine.onFilterChange()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary{{ $colorTheme }}-500/20 shadow-sm">
                        <option value="">Semua Slot</option>
                        @for($s = 1; $s <= $slots; $s++)
                            <option value="{{ $s }}">Slot {{ $s }}</option>
                        @endfor
                    </select>

                    <select id="dt-filter-row" onchange="dtBlockEngine.onFilterChange()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary{{ $colorTheme }}-500/20 shadow-sm">
                        <option value="">Semua Row</option>
                        @for($r = 1; $r <= $rows; $r++)
                            <option value="{{ $r }}">Row {{ $r }}</option>
                        @endfor
                    </select>

                    <select id="dt-filter-tier" onchange="dtBlockEngine.onFilterChange()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary{{ $colorTheme }}-500/20 shadow-sm">
                        <option value="">Semua Tier</option>
                        @for($t = 1; $t <= $maxTier; $t++)
                            <option value="{{ $t }}">Tier {{ $t }}</option>
                        @endfor
                    </select>

                    <select id="dt-filter-size" onchange="dtBlockEngine.onFilterChange()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary{{ $colorTheme }}-500/20 shadow-sm">
                        <option value="">Semua Ukuran</option>
                        <option value="20">20ft</option>
                        <option value="40">40ft</option>
                        <option value="45">45ft</option>
                    </select>

                    <select id="dt-filter-customer" onchange="dtBlockEngine.onFilterChange()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary{{ $colorTheme }}-500/20 shadow-sm max-w-[160px]">
                        <option value="">Semua Customer</option>
                        @foreach($uniqueCustomers as $custName)
                            <option value="{{ $custName }}">{{ $custName }}</option>
                        @endforeach
                    </select>

                    <select id="dt-filter-status" onchange="dtBlockEngine.onFilterChange()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary{{ $colorTheme }}-500/20 shadow-sm">
                        <option value="">Semua Status</option>
                        <option value="Available">Available</option>
                        <option value="Full / Loaded">Full / Loaded</option>
                        <option value="Empty">Empty</option>
                        <option value="Under Repair">Under Repair</option>
                    </select>

                    <select id="dt-page-size" onchange="dtBlockEngine.onPageSizeChange(this.value)" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body-secondary shadow-sm" title="Jumlah baris per halaman">
                        <option value="10">10 / hal</option>
                        <option value="15" selected>15 / hal</option>
                        <option value="25">25 / hal</option>
                        <option value="50">50 / hal</option>
                        <option value="100">100 / hal</option>
                        <option value="9999">Semua</option>
                    </select>

                    <button type="button" onclick="dtBlockEngine.resetFilters()" class="px-2 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body-secondary cursor-pointer" title="Reset Semua Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </div>

            <!-- Batch Action Toolbar (Muncul saat ada item dicentang) -->
            <div id="dt-batch-bar" class="d-none p-3 surface-soft-indigo border-primary-subtle rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2 fs-xs">
                    <span class="d-inline-flex align-items-center justify-content-center px-2 py-1 rounded-3 btn-indigo text-white fw-bold font-monospace">
                        <span id="dt-selected-count">0</span> dipilih
                    </span>
                    <button type="button" onclick="dtBlockEngine.selectAllFiltered()" class="text-indigo fw-semibold cursor-pointer">Pilih Semua Hasil Filter</button>
                    <span class="text-light">|</span>
                    <button type="button" onclick="dtBlockEngine.clearSelection()" class="text-body-secondary cursor-pointer">Batal Pilih</button>
                </div>

                <form id="form-batch-action" method="POST" action="{{ route('super.container_block_detail_batch_action', $blockModel->container_block_id ?? $blockKey) }}" class="d-flex flex-wrap align-items-center gap-2">
                    @csrf
                    <div id="batch-hidden-inputs"></div>
                    <input type="hidden" name="action" id="batch-action-type" value="">

                    <select id="batch-target-block" name="target_block_id" class="px-2 py-2 bg-body border-primary-subtle rounded-3 fs-xs text-body">
                        <option value="">-- Pindah ke Blok --</option>
                        @foreach($allBlocks as $ab)
                            @if(!empty($ab['id']) && $ab['key'] !== $blockKey)
                                <option value="{{ $ab['id'] }}">{{ $ab['code'] }}</option>
                            @endif
                        @endforeach
                    </select>
                    <button type="button" onclick="dtBlockEngine.submitBatch('move_block')" class="px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-bold cursor-pointer">
                        Pindah Blok
                    </button>

                    <select id="batch-target-status" name="target_status" class="px-2 py-2 bg-body border-warning-subtle rounded-3 fs-xs text-body">
                        <option value="">-- Ubah Status --</option>
                        <option value="available">Available</option>
                        <option value="stuffing">Stuffing (Full)</option>
                        <option value="stripping">Stripping (Empty)</option>
                        <option value="repair">Under Repair</option>
                    </select>
                    <button type="button" onclick="dtBlockEngine.submitBatch('update_status')" class="px-3 py-2 rounded-3 btn-amber text-white fs-xs fw-bold cursor-pointer">
                        Ubah Status
                    </button>

                    <button type="button" onclick="openBatchEditModal()" class="px-3 py-2 rounded-3 bg-dark text-white fs-xs fw-bold cursor-pointer">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Posisi
                    </button>

                    <button type="button" onclick="openBatchDeleteModal()" class="px-3 py-2 rounded-3 bg-danger text-white fs-xs fw-bold cursor-pointer">
                        <i class="fa-solid fa-trash-can me-1"></i> Hapus Batch
                    </button>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="w-100 text-start border-collapse min-w-[850px] text-nowrap">
                <thead>
                    <tr class="border-bottom border-secondary-subtle bg-body-tertiary fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 ps-3 pe-2 w-10 text-center">
                            <input type="checkbox" id="dt-select-all" onchange="dtBlockEngine.toggleSelectAll(this.checked)" class="border w-4 h-4 rounded-2 border-secondary-subtle text-indigo cursor-pointer" title="Pilih semua di halaman ini">
                        </th>
                        <th class="py-3 ps-2 pe-3">No</th>
                        <th class="px-3 py-3">No Kontainer</th>
                        <th class="px-3 py-3">Ukuran</th>
                        <th class="px-3 py-3">Slot / Row / Tier</th>
                        <th class="px-3 py-3">Customer</th>
                        <th class="px-3 py-3">Kapal / Shipment</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="py-3 ps-3 pe-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dt-table-body" class="bs-divide-y fs-sm">
                    <!-- Populated via dtBlockEngine -->
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="p-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
            <div id="dt-info-text">
                Menampilkan data kontainer
            </div>
            <div id="dt-pagination" class="d-flex align-items-center gap-1">
                <!-- Pagination -->
            </div>
        </div>

    </div>

</div>

<!-- Custom Modal Scrollbar Style -->
<style>
.custom-modal-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-modal-scrollbar::-webkit-scrollbar-track {
    background: var(--modal-scroll-track, #f8fafc);
    border-radius: 9999px;
}
.custom-modal-scrollbar::-webkit-scrollbar-thumb {
    background: var(--scrollbar-thumb, #cbd5e1);
    border-radius: 9999px;
}
.custom-modal-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #64748b;
}
</style>

<!-- ========================================== -->
<!-- MODAL 1: PENGATURAN PARAMETER BLOK DEPO    -->
<!-- ========================================== -->
<div id="modal-block-settings" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeBlockSettingsModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-4xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column max-h-[calc(100vh-2rem)] max-h-[calc(100vh-4rem)] my-auto" onclick="event.stopPropagation()">
            <form id="form-block-settings" method="POST" action="" class="d-flex flex-column h-100 min-h-0">
                @csrf
                
                <!-- Modal Header -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary flex-shrink-0">
                    <div class="d-flex align-items-center gap-3">
                        <div id="modal-block-badge" class="w-12 h-12 rounded-4 bg-{{ $colorTheme }}-600 text-white fw-bold d-flex align-items-center justify-content-center fs-4 shadow-sm border border-{{ $colorTheme }}-400">
                            {{ $currentBlock['key'] }}
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fs-4 fw-bold text-body" id="modal-block-title">Pengaturan Setelan {{ $currentBlock['code'] }}</h3>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase bg-{{ $colorTheme }}-100 text-{{ $colorTheme }}-800 border border-{{ $colorTheme }}-200">
                                    Tier {{ $maxTier }} Stacking
                                </span>
                            </div>
                            <p class="fs-xs text-body-secondary mt-1">Sesuaikan dimensi slot membujur, baris melintang, batas stacking tier, dan formula kapasitas total box.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBlockSettingsModal()" class="w-9 h-9 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer" title="Tutup Modal (Esc)">
                        <i class="fa-solid fa-xmark fs-6"></i>
                    </button>
                </div>

                <!-- Modal Body (Scrollable & Wide) -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 overflow-y-auto bs-stack-4 fs-xs flex-grow-1 custom-modal-scrollbar">
                    
                    <!-- Section 1: Identitas Blok & Peruntukan Kontainer -->
                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-cube text-{{ $colorTheme }}-500"></i>
                                <span>Nama / Kode Blok Lapangan</span>
                            </label>
                            <input type="text" name="name" id="setting-block-name" value="{{ $currentBlock['code'] }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm">
                            <span class="fs-2xs text-body-secondary mt-1 d-block">Label resmi blok (contoh: Blok A, Blok B, dll).</span>
                        </div>

                        <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-boxes-stacked text-{{ $colorTheme }}-500"></i>
                                <span>Peruntukan Muatan Kontainer</span>
                            </label>
                            <select name="category_type" id="setting-category-type" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm cursor-pointer">
                                <option value="EMPTY" {{ ($currentBlock['category_type'] ?? '') === 'EMPTY' ? 'selected' : '' }}>EMPTY (Khusus Kontainer Kosong)</option>
                                <option value="FULL" {{ ($currentBlock['category_type'] ?? '') === 'FULL' ? 'selected' : '' }}>FULL (Khusus Kontainer Muatan/Isi)</option>
                                <option value="MIXED" {{ ($currentBlock['category_type'] ?? '') === 'MIXED' ? 'selected' : '' }}>MIXED (Campuran Empty & Full)</option>
                            </select>
                            <span class="fs-2xs text-body-secondary mt-1 d-block">Tentukan jenis kontainer yang diizinkan distack di blok ini.</span>
                        </div>
                    </div>

                    <!-- Section 2: Dimensi Slot, Row & Batas Stacking Tier -->
                    <div class="p-3 p-sm-4{{ $colorTheme }}-50/20 rounded-4 border-secondary-subtle">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2">
                                <i class="fa-solid fa-ruler-combined text-{{ $colorTheme }}-600"></i>
                                <span>Dimensi Grid & Batas Penumpukan (Stacking)</span>
                            </h4>
                            <span class="fs-2xs fw-medium text-{{ $colorTheme }}-800 bg-{{ $colorTheme }}-100/80 px-2 py-1 rounded-2">
                                Formula: Slot × Row × Tier
                            </span>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Kolom / Slot <span class="text-body-secondary fw-normal">(Membujur)</span>
                                </label>
                                <div class="position-relative">
                                    <input type="number" min="1" max="50" name="slots" id="setting-slots" value="{{ $slots }}" oninput="calculateCapPreview()" required class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Slot</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Jumlah kolom slot</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Baris / Row <span class="text-body-secondary fw-normal">(Melintang)</span>
                                </label>
                                <div class="position-relative">
                                    <input type="number" min="1" max="50" name="rows" id="setting-rows" value="{{ $rows }}" oninput="calculateCapPreview()" required class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Row</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Jumlah baris lajur</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Batas Stacking <span class="text-body-secondary fw-normal">(Max Tier)</span>
                                </label>
                                <select name="max_tier" id="setting-max-tier" onchange="calculateCapPreview()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm cursor-pointer">
                                    <option value="1" {{ $maxTier === 1 ? 'selected' : '' }}>Tier 1 (Hanya Lantai Dasar)</option>
                                    <option value="2" {{ $maxTier === 2 ? 'selected' : '' }}>Tier 2 (Maksimal 2 Tingkat)</option>
                                    <option value="3" {{ $maxTier === 3 ? 'selected' : '' }}>Tier 3 (Maksimal 3 Tingkat)</option>
                                    <option value="4" {{ $maxTier === 4 ? 'selected' : '' }}>Tier 4 (Standar Operasional)</option>
                                    <option value="5" {{ $maxTier === 5 ? 'selected' : '' }}>Tier 5 (Tinggi Khusus)</option>
                                    <option value="6" {{ $maxTier === 6 ? 'selected' : '' }}>Tier 6 (Maksimal Depo)</option>
                                </select>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Tingkat aman penumpukan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Ringkasan & Kalkulasi Otomatis Kapasitas Box -->
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <div class="p-3 surface-soft-amber rounded-4 border-warning-subtle">
                            <label class="d-block fs-xs fw-bold text-warning mb-1 d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-layer-group text-warning"></i>
                                    <span>Kapasitas Lantai (Ground Box)</span>
                                </span>
                                <span class="fs-2xs text-warning font-monospace fw-normal">Slot × Row</span>
                            </label>
                            <input type="number" min="1" name="ground_capacity" id="setting-ground-capacity" value="{{ $currentBlock['ground_capacity'] ?? ($slots * $rows) }}" oninput="calculateCapPreview(true)" class="w-100 px-3 py-2 bg-body border-warning-subtle rounded-3 fs-6 font-monospace fw-bold text-warning shadow-sm">
                            <p class="fs-2xs text-amber-800/80 mt-2 lh-sm">
                                Titik tapak kontainer di lantai lapangan (Tier 1). Otomatis dihitung dari Slot × Row.
                            </p>
                        </div>

                        <div class="p-3 surface-soft-emerald rounded-4 border-success-subtle">
                            <label class="d-block fs-xs fw-bold text-success mb-1 d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-cubes text-success"></i>
                                    <span>Total Kapasitas Box (Tier Stacking)</span>
                                </span>
                                <span class="fs-2xs text-success font-monospace fw-normal">Ground × Tier</span>
                            </label>
                            <input type="number" min="1" name="total_capacity" id="setting-total-capacity" value="{{ $maxCapacity }}" required class="w-100 px-3 py-2 bg-body border-success-subtle rounded-3 fs-6 font-monospace fw-bold text-success shadow-sm">
                            <p class="fs-2xs text-emerald-800/80 mt-2 lh-sm">
                                Batas tampung maksimal seluruh tier di blok ini. Dapat disesuaikan manual jika bentuk blok bertingkat.
                            </p>
                        </div>
                    </div>

                    <!-- Dynamic Live Calculation Banner -->
                    <div class="p-3 surface-soft-cyan border-info-subtle rounded-4 d-flex align-items-start gap-3">
                        <div class="w-7 h-7 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                            <i class="fa-solid fa-calculator fs-xs"></i>
                        </div>
                        <div class="fs-2xs text-primary">
                            <div class="fw-bold mb-1">Kalkulasi Otomatis Terminal Yard:</div>
                            <span id="preview-formula-text">
                                Kapasitas Lantai dihitung dari <strong>Kolom (Slot) × Baris (Row)</strong>. Total kapasitas dihitung dari <strong>Kapasitas Lantai × Maksimal Tier</strong>.
                            </span>
                        </div>
                    </div>

                    <!-- Section 4: Deskripsi & Karakteristik Lokasi Lapangan -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-align-left text-body-secondary"></i>
                            <span>Deskripsi / Lokasi Dimensi Lapangan</span>
                        </label>
                        <textarea name="description" id="setting-description" rows="2" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body shadow-sm" placeholder="Misal: Sisi barat 60.0 Meter dekat gate utama, dialokasikan untuk Empty Box...">{{ $currentBlock['desc'] ?? '' }}</textarea>
                    </div>

                </div>

                <!-- Modal Footer (Sticky at Bottom) -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-3 flex-shrink-0">
                    <div class="fs-2xs text-body-secondary d-none d-sm-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-info text-{{ $colorTheme }}-500"></i>
                        <span>Perubahan dimensi akan langsung memperbarui visualisasi grid dan kapasitas blok.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <button type="button" onclick="closeBlockSettingsModal()" class="px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-semibold text-body-secondary border-secondary-subtle cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-bold text-white bg-{{ $colorTheme }}-600 shadow-sm cursor-pointer">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Setelan Blok</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 5: TEMPATKAN KONTAINER (INSERT CONTAINER_BLOCK_DETAIL)   -->
<!-- ============================================================== -->
<div id="modal-add-block-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeAddBlockDetailModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column max-h-[calc(100vh-2rem)] max-h-[calc(100vh-4rem)] my-auto" onclick="event.stopPropagation()">
            <form id="form-add-block-detail" method="POST" action="{{ route('super.container_block_detail_store', $blockModel->container_block_id ?? $blockKey) }}" class="d-flex flex-column h-100 min-h-0">
                @csrf
                
                <!-- Modal Header -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-12 h-12 rounded-4 bg-gradient-emerald text-white fw-bold d-flex align-items-center justify-content-center fs-4 shadow-sm border-success-subtle">
                            <i class="fa-solid fa-box fs-5"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fs-4 fw-bold text-body">Tempatkan Kontainer ke {{ $currentBlock['code'] }}</h3>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-emerald text-success border-success-subtle">
                                    CRUD Block Detail
                                </span>
                            </div>
                            <p class="fs-xs text-body-secondary mt-1">Alokasikan kontainer ke koordinat slot, baris, dan tier tumpukan di blok ini.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeAddBlockDetailModal()" class="w-9 h-9 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer" title="Tutup Modal (Esc)">
                        <i class="fa-solid fa-xmark fs-6"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 custom-modal-scrollbar">
                    
                    <!-- Autofill Container Number + Pendataan Baru Otomatis -->
                    <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle bs-stack-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="d-block fs-xs fw-bold text-body d-flex align-items-center gap-2">
                                <i class="fa-solid fa-truck-ramp-box text-success"></i>
                                <span>Container Number (Autofill / Baru)</span>
                                <span class="text-danger">*</span>
                            </label>
                            <span class="fs-2xs text-body-secondary fw-medium">Terdaftar {{ count($assignableContainers) }} Box</span>
                        </div>

                        <input type="hidden" name="container_id" id="add-detail-container-id" value="">
                        <input type="text"
                               name="container_number"
                               id="add-detail-container-number"
                               list="add-detail-container-datalist"
                               oninput="onPlacementContainerInput(this.value)"
                               autocomplete="off"
                               required
                               placeholder="Ketik atau pilih Container Number (contoh: TCLU1234567)"
                               class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-uppercase text-body shadow-sm">

                        <datalist id="add-detail-container-datalist">
                            @foreach($assignableContainers as $ac)
                                @php
                                    $isPlaced = $ac['is_placed'] ?? false;
                                @endphp
                                <option value="{{ $ac['container_number'] }}">{{ $ac['size_name'] ?? ($ac['size'] ?? '-') }} • {{ $ac['customer'] ?? '-' }} • {{ $ac['status'] ?? 'Available' }} {{ $isPlaced ? '(Sudah di Blok)' : '(Siap Stacking)' }}</option>
                            @endforeach
                        </datalist>

                        <!-- Info Ringkas Jika Container Ditemukan -->
                        <div id="add-detail-existing-info" class="d-none px-3 py-2 rounded-3 surface-soft-cyan border-info-subtle fs-2xs text-primary d-flex align-items-center justify-content-between gap-2 fw-semibold text-nowrap overflow-x-auto">
                        </div>

                        <!-- Form Pendataan Baru Jika Container Number Belum Terdaftar -->
                        <div id="add-detail-new-container-box" class="d-none pt-3 border-top border-success-subtle bs-stack-3">
                            <div class="d-flex align-items-center gap-2 fs-2xs fw-bold text-success surface-soft-emerald border-success-subtle px-3 py-2 rounded-3">
                                <i class="fa-solid fa-circle-plus text-success"></i>
                                <span>Container number baru — akan otomatis masuk ke Master Data Container &amp; pendataan baru.</span>
                            </div>

                            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                                <div>
                                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Customer / Pemilik</label>
                                    <select name="customer_id" id="add-detail-new-customer" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                        @foreach($customersList ?? [] as $cust)
                                            @php $custId = is_array($cust) ? ($cust['id'] ?? $cust['customer_id'] ?? '') : ($cust->customer_id ?? $cust->id ?? ''); $custName = is_array($cust) ? ($cust['name'] ?? '') : ($cust->name ?? ''); @endphp
                                            @if($custId)
                                                <option value="{{ $custId }}">{{ $custName }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Ukuran (Size)</label>
                                    <select name="container_size_id" id="add-detail-new-size" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                        @foreach($containerSizes ?? [] as $sz)
                                            <option value="{{ $sz->container_size_id }}">{{ $sz->name }} ({{ $sz->code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Ownership</label>
                                    <select name="container_ownership_id" id="add-detail-new-ownership" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                        @foreach($containerOwnerships ?? [] as $own)
                                            <option value="{{ $own->container_ownership_id }}">{{ $own->ownership_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Kategori</label>
                                    <select name="container_category_id" id="add-detail-new-category" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                        @foreach($containerCategories ?? [] as $cat)
                                            <option value="{{ $cat->container_category_id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Grade</label>
                                    <select name="container_grade_id" id="add-detail-new-grade" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                        @foreach($containerGrades ?? [] as $grd)
                                            <option value="{{ $grd->container_grade_id }}">{{ $grd->container_grade_name ?? $grd->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Status Awal</label>
                                    <select name="condition" id="add-detail-new-condition" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                        <option value="available">Available</option>
                                        <option value="stuffing">Stuffing</option>
                                        <option value="stripping">Stripping</option>
                                        <option value="repair">Under Repair</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Koordinat Grid (Slot, Row, Tier) -->
                    <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                        <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-location-dot text-success"></i>
                            <span>Koordinat Penempatan di {{ $currentBlock['code'] }}</span>
                        </label>
                        <div class="d-grid bs-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Slot (Kolom) *</label>
                                <input type="number" name="slot" id="add-detail-slot" min="1" max="{{ $slots }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-bold text-body shadow-sm text-center" value="1">
                                <span class="fs-2xs text-body-secondary mt-1 d-block text-center">1 s/d {{ $slots }}</span>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Row (Baris) *</label>
                                <input type="number" name="row" id="add-detail-row" min="1" max="{{ $rows }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-bold text-body shadow-sm text-center" value="1">
                                <span class="fs-2xs text-body-secondary mt-1 d-block text-center">1 s/d {{ $rows }}</span>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Tier (Tingkat) *</label>
                                <input type="number" name="tier" id="add-detail-tier" min="1" max="{{ $maxTier }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-bold text-body shadow-sm text-center" value="1">
                                <span class="fs-2xs text-body-secondary mt-1 d-block text-center">1 s/d {{ $maxTier }}</span>
                            </div>
                        </div>
                        <div class="mt-2 p-2 rounded-3 surface-soft-amber border border-warning-subtle fs-2xs text-warning-emphasis d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-info flex-shrink-0"></i>
                            <span>Kontainer berukuran <strong>40ft ke atas</strong> (40_GP, 40_HC, 41_HIGH_CUBE, 45_HC, dst.) otomatis memakai <strong>2 slot 20ft berurutan</strong> (Slot N &amp; Slot N+1).</span>
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">Catatan Penempatan (Opsional)</label>
                        <input type="text" name="notes" placeholder="Misal: Penempatan inbound ex-vessel / relokasi lapangan" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body shadow-sm">
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-3 py-3 px-sm-5 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3 bg-body-tertiary flex-shrink-0">
                    <button type="button" onclick="closeAddBlockDetailModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white bg-success rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check fs-xs"></i>
                        <span>Simpan Penempatan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL BATCH: TEMPATKAN BANYAK KONTAINER KE BLOK -->
<div id="modal-batch-block-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeBatchBlockDetailModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('super.container_block_detail_batch_store', $blockModel->container_block_id ?? $blockKey) }}">
                @csrf
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between surface-soft-indigo">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Batch Tempatkan Kontainer ke {{ $currentBlock['code'] }}</h3>
                            <p class="fs-2xs text-body-secondary">Pilih beberapa kontainer untuk ditempatkan otomatis berurutan mulai koordinat awal.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBatchBlockDetailModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-3 bs-stack-3 fs-xs">
                    <div class="d-grid bs-cols-3 gap-3">
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Mulai Slot</label>
                            <select name="start_slot" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold">
                                @for($s = 1; $s <= $slots; $s++)
                                    <option value="{{ $s }}">Slot {{ $s }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Mulai Row</label>
                            <select name="start_row" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold">
                                @for($r = 1; $r <= $rows; $r++)
                                    <option value="{{ $r }}">Row {{ $r }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Mulai Tier</label>
                            <select name="start_tier" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold">
                                @for($t = 1; $t <= $maxTier; $t++)
                                    <option value="{{ $t }}">Tier {{ $t }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="fw-bold text-body-secondary">Pilih Kontainer Aktif</label>
                            <input autocomplete="off" type="text" id="batch-modal-search" oninput="filterBatchContainerList(this.value)" placeholder="Cari no kontainer..." class="px-2 py-1 border-secondary-subtle rounded-3 fs-xs w-48">
                        </div>
                        <div id="batch-container-list" class="max-h-60 overflow-y-auto border-secondary-subtle rounded-3 bs-divide-y p-1 bg-body-tertiary">
                            @forelse($assignableContainers ?? [] as $ac)
                                <label class="batch-container-item d-flex align-items-center justify-content-between px-3 py-2 rounded-3 cursor-pointer" data-search="{{ strtolower(($ac['container_number'] ?? '') . ' ' . ($ac['customer'] ?? '') . ' ' . ($ac['size_name'] ?? $ac['size'] ?? '')) }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <input type="checkbox" name="container_ids[]" value="{{ $ac['id'] ?? $ac['container_id'] }}" class="border w-4 h-4 rounded-2 border-secondary-subtle text-indigo">
                                        <span class="font-monospace fw-bold text-body">{{ $ac['container_number'] }}</span>
                                        <span class="text-body-secondary">{{ $ac['size_name'] ?? ($ac['size'] ?? '-') }}</span>
                                    </span>
                                    <span class="fs-2xs {{ !empty($ac['is_placed']) ? 'border text-warning surface-soft-amber border-warning-subtle' : 'border text-success surface-soft-emerald border-success-subtle' }} px-2 py-1 rounded-pill border fw-semibold">
                                        {{ !empty($ac['is_placed']) ? 'Sudah di Yard' : 'Belum di Blok' }}
                                    </span>
                                </label>
                            @empty
                                <p class="p-3 text-center text-body-secondary">Tidak ada kontainer aktif tersedia.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeBatchBlockDetailModal()" class="px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check me-1"></i> Simpan Batch Penempatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL BATCH EDIT: UBAH POSISI / BLOK / STATUS BANYAK KONTAINER -->
<div id="modal-batch-edit-block-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeBatchEditModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-4xl w-100 shadow-lg border-secondary-subtle overflow-hidden" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('super.container_block_detail_batch_action', $blockModel->container_block_id ?? $blockKey) }}">
                @csrf
                <input type="hidden" name="action" value="batch_edit">

                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between surface-soft-amber">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Batch Edit Kontainer di {{ $currentBlock['code'] }}</h3>
                            <p class="fs-2xs text-body-secondary">Centang kontainer dan ubah Blok, Slot, Row, Tier, atau Status secara bersamaan.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBatchEditModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="table-responsive p-3 max-h-[65vh] overflow-y-auto custom-modal-scrollbar">
                    <table class="w-100 text-start border-collapse fs-xs text-nowrap">
                        <thead>
                            <tr class="border-bottom border-secondary-subtle text-body-secondary text-uppercase fs-2xs fw-bold bg-body-tertiary">
                                <th class="py-2 px-3 text-center">Pilih</th>
                                <th class="py-2 px-3">No Kontainer</th>
                                <th class="py-2 px-3">Blok</th>
                                <th class="py-2 px-3">Slot</th>
                                <th class="py-2 px-3">Row</th>
                                <th class="py-2 px-3">Tier</th>
                                <th class="py-2 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody id="batch-edit-tbody" class="bs-divide-y">
                            <!-- Populated by openBatchEditModal() -->
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeBatchEditModal()" class="px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 fs-xs fw-bold btn-amber text-white shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check me-1"></i> Simpan Perubahan Batch
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL BATCH HAPUS: KELUARKAN BANYAK KONTAINER DARI BLOK -->
<div id="modal-batch-delete-block-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeBatchDeleteModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-xl w-100 shadow-lg border-secondary-subtle overflow-hidden" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('super.container_block_detail_batch_action', $blockModel->container_block_id ?? $blockKey) }}">
                @csrf
                <input type="hidden" name="action" value="delete">

                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between surface-soft-rose">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-danger text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-trash-can"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Batch Hapus / Keluarkan dari {{ $currentBlock['code'] }}</h3>
                            <p class="fs-2xs text-body-secondary">Kontainer yang dipilih akan dihapus dari penempatan blok (data master tetap aman).</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBatchDeleteModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div id="batch-delete-list" class="p-3 max-h-64 overflow-y-auto bs-divide-y fs-xs">
                    <!-- Populated by openBatchDeleteModal() -->
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeBatchDeleteModal()" class="px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 fs-xs fw-bold text-white bg-danger shadow-sm cursor-pointer">
                        <i class="fa-solid fa-trash-can me-1"></i> Keluarkan Terpilih
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 6: DETAIL SLOT TERISI & AKSI CEPAT                       -->
<!-- ============================================================== -->
<div id="modal-cell-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeCellDetailModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden p-3" onclick="event.stopPropagation()">
            <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-10 h-10 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-5 border-danger-subtle">
                        <i class="fa-solid fa-cube"></i>
                    </div>
                    <div>
                        <h3 class="fs-6 fw-bold text-body" id="cell-detail-title">Detail Slot Stacking</h3>
                        <p class="fs-xs text-body-secondary" id="cell-detail-coord">Blok {{ $currentBlock['code'] }} • Slot 1, Row 1, Tier 1</p>
                    </div>
                </div>
                <button type="button" onclick="closeCellDetailModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                    <i class="fa-solid fa-xmark fs-sm"></i>
                </button>
            </div>

            <div class="py-3 bs-stack-3 fs-xs">
                <!-- Container Card -->
                <div class="p-3 rounded-4 bg-dark text-white d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-2xs text-body-secondary text-uppercase fw-bold d-block">Nomor Kontainer</span>
                        <span id="cell-detail-number" class="fs-5 font-monospace fw-bold text-warning">-</span>
                    </div>
                    <span id="cell-detail-status" class="px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase bg-success text-white text-success border-success-subtle">Available</span>
                </div>

                <div class="d-grid bs-cols-2 gap-2">
                    <div class="p-3 bg-body-tertiary rounded-3 border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block mb-1">Size / Tipe</span>
                        <span id="cell-detail-size" class="fw-bold text-body fs-xs">-</span>
                    </div>
                    <div class="p-3 bg-body-tertiary rounded-3 border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block mb-1">Customer / Principal</span>
                        <span id="cell-detail-customer" class="fw-bold text-body fs-xs text-truncate d-block">-</span>
                    </div>
                    <div class="p-3 bg-body-tertiary rounded-3 border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block mb-1">Grade Mutu</span>
                        <span id="cell-detail-grade" class="fw-bold text-body fs-xs">-</span>
                    </div>
                    <div class="p-3 bg-body-tertiary rounded-3 border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block mb-1">Vessel / Kapal</span>
                        <span id="cell-detail-vessel" class="fw-bold text-body fs-xs text-truncate d-block">-</span>
                    </div>
                </div>
            </div>

            <!-- Modal Action Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center gap-2">
                <button type="button" id="btn-cell-move" class="w-100 w-sm-auto flex-grow-1 py-2 px-3 rounded-3 fs-xs fw-bold text-warning surface-soft-amber border-warning-subtle cursor-pointer d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-arrows-up-down-left-right fs-xs"></i>
                    <span>Pindahkan Slot</span>
                </button>
                <button type="button" id="btn-cell-remove" class="w-100 w-sm-auto flex-grow-1 py-2 px-3 rounded-3 fs-xs fw-bold text-danger surface-soft-rose border-danger-subtle cursor-pointer d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-arrow-right-from-bracket fs-xs"></i>
                    <span>Keluarkan Box</span>
                </button>
                <button type="button" id="btn-cell-detail" data-href="#" data-target="_blank" class="w-100 w-sm-auto py-2 px-3 rounded-3 fs-xs fw-bold text-indigo surface-soft-indigo border-primary-subtle cursor-pointer d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-arrow-up-right-from-square fs-xs"></i>
                    <span>Detail</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 7: EDIT / PINDAHKAN POSISI SLOT KONTAINER               -->
<!-- ============================================================== -->
<div id="modal-edit-block-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeEditBlockDetailModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto" onclick="event.stopPropagation()">
            <form id="form-edit-block-detail" method="POST" action="" class="d-flex flex-column">
                @csrf
                
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center fs-5 shadow-sm">
                            <i class="fa-solid fa-arrows-up-down-left-right"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Pindahkan Posisi Slot Kontainer</h3>
                            <p class="fs-xs text-body-secondary mt-1">Ubah koordinat penempatan di {{ $currentBlock['code'] }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeEditBlockDetailModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark fs-sm"></i>
                    </button>
                </div>

                <div class="px-3 py-3 bs-stack-3 fs-xs">
                    <div class="p-3 bg-body-tertiary rounded-4 border-secondary-subtle d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fs-2xs text-body-secondary fw-bold text-uppercase d-block">Kontainer Terpilih</span>
                            <span id="edit-detail-number" class="fs-6 font-monospace fw-bold text-body">-</span>
                        </div>
                        <div class="text-end">
                            <span class="fs-2xs text-body-secondary fw-bold text-uppercase d-block">Posisi Asal</span>
                            <span id="edit-detail-old-coord" class="fs-xs fw-bold text-warning">-</span>
                        </div>
                    </div>

                    <div class="surface-soft-amber p-3 rounded-4 border-warning-subtle">
                        <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-location-crosshairs text-warning"></i>
                            <span>Koordinat Baru Tujuan di {{ $currentBlock['code'] }}</span>
                        </label>
                        <div class="d-grid bs-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Slot *</label>
                                <input type="number" name="slot" id="edit-detail-slot" min="1" max="{{ $slots }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-bold text-body shadow-sm text-center">
                                <span class="fs-2xs text-body-secondary mt-1 d-block text-center">1 s/d {{ $slots }}</span>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Row *</label>
                                <input type="number" name="row" id="edit-detail-row" min="1" max="{{ $rows }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-bold text-body shadow-sm text-center">
                                <span class="fs-2xs text-body-secondary mt-1 d-block text-center">1 s/d {{ $rows }}</span>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Tier *</label>
                                <input type="number" name="tier" id="edit-detail-tier" min="1" max="{{ $maxTier }}" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-bold text-body shadow-sm text-center">
                                <span class="fs-2xs text-body-secondary mt-1 d-block text-center">1 s/d {{ $maxTier }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-3 py-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3 bg-body-tertiary">
                    <button type="button" onclick="closeEditBlockDetailModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold btn-amber text-white rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check fs-xs"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 8: KONFIRMASI KELUARKAN KONTAINER DARI BLOK             -->
<!-- ============================================================== -->
<div id="modal-delete-block-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeDeleteBlockDetailModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border-secondary-subtle overflow-hidden p-3 text-center" onclick="event.stopPropagation()">
            <form id="form-delete-block-detail" method="POST" action="">
                @csrf
                <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto mb-3 border-danger-subtle">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </div>
                
                <h3 class="fs-5 fw-bold text-body mb-1">Keluarkan Kontainer dari Blok?</h3>
                <p class="fs-xs text-body-secondary mb-3 lh-lg">
                    Anda akan mengeluarkan kontainer <strong id="delete-detail-number" class="text-body font-monospace"></strong> dari <strong class="text-indigo">{{ $currentBlock['code'] }}</strong> (<span id="delete-detail-coord" class="fw-bold"></span>).
                </p>

                <div class="p-3 surface-soft-amber border-warning-subtle rounded-3 fs-2xs text-warning text-start mb-3 d-flex align-items-start gap-2">
                    <i class="fa-solid fa-circle-info text-warning mt-1 flex-shrink-0"></i>
                    <span>Tindakan ini akan mengosongkan slot tumpukan di container_block_detail dan mengupdate koordinat di container_detail menjadi unassigned.</span>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-3">
                    <button type="button" onclick="closeDeleteBlockDetailModal()" class="w-50 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body-tertiary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="w-50 py-2 rounded-3 fs-xs fw-bold text-white bg-danger shadow-sm cursor-pointer">
                        Ya, Keluarkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const rawBlockContainers = @json($blockContainers);
    const currentBlockKey = @json($blockKey);
    const currentBlockCode = @json($currentBlock['code']);
    const currentBlockColor = @json($colorTheme);
    const blockRecordId = @json($currentBlock['id'] ?? ($blockModel->id ?? 1));

    const blockContainersList = rawBlockContainers.map(item => ({
        id: item.id || item.container_id,
        container_id: item.container_id || item.id,
        container_block_detail_id: item.container_block_detail_id || null,
        hash_id: item.hash_id || item.encrypted_id || '',
        container_number: item.container_number || '-',
        size: item.size || '40ft HC',
        type_code: item.type_code || '40_HC',
        slot: item.slot ? parseInt(item.slot) : 1,
        row: item.row ? parseInt(item.row) : 1,
        tier: item.tier ? parseInt(item.tier) : 1,
        customer: item.customer || '-',
        grade: item.grade || '-',
        vessel: item.vessel || '-',
        status: item.status || 'Available',
        condition: item.condition || 'available',
        jam_in_out: item.jam_in_out || item.created_at || '-',
        is_from_block_detail: Boolean(item.is_from_block_detail || item.container_block_detail_id),
        edit_yard_url: `/super/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/edit-yard`,
        edit_url: `/super/master-data/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/edit`,
        detail_url: `/super/master-data/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/detail`,
    }));

    const dtBlockEngine = {
        data: blockContainersList,
        filteredData: [...blockContainersList],
        currentPage: 1,
        pageSize: 15,
        searchQuery: '',
        filterSlot: '',
        filterRow: '',
        filterTier: '',
        filterSize: '',
        filterCustomer: '',
        filterStatus: '',
        selectedIds: new Set(),

        init() {
            this.applyFilters();
        },

        onSearchInput(val) {
            this.searchQuery = val.trim().toLowerCase();
            this.currentPage = 1;
            this.applyFilters();
        },

        onPageSizeChange(val) {
            this.pageSize = parseInt(val) || 15;
            this.currentPage = 1;
            this.render();
        },

        onFilterChange() {
            const elSlot = document.getElementById('dt-filter-slot');
            const elRow = document.getElementById('dt-filter-row');
            const elTier = document.getElementById('dt-filter-tier');
            const elSize = document.getElementById('dt-filter-size');
            const elCust = document.getElementById('dt-filter-customer');
            const elStatus = document.getElementById('dt-filter-status');

            this.filterSlot = elSlot ? elSlot.value : '';
            this.filterRow = elRow ? elRow.value : '';
            this.filterTier = elTier ? elTier.value : '';
            this.filterSize = elSize ? elSize.value : '';
            this.filterCustomer = elCust ? elCust.value : '';
            this.filterStatus = elStatus ? elStatus.value : '';
            this.currentPage = 1;
            this.applyFilters();
        },

        resetFilters() {
            ['dt-search-input', 'dt-filter-slot', 'dt-filter-row', 'dt-filter-tier', 'dt-filter-size', 'dt-filter-customer', 'dt-filter-status'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
            this.searchQuery = '';
            this.filterSlot = '';
            this.filterRow = '';
            this.filterTier = '';
            this.filterSize = '';
            this.filterCustomer = '';
            this.filterStatus = '';
            this.currentPage = 1;
            this.applyFilters();
        },

        filterByStatus(status) {
            const elStatus = document.getElementById('dt-filter-status');
            this.filterStatus = this.filterStatus === status ? '' : status;
            if (elStatus) elStatus.value = this.filterStatus;
            this.currentPage = 1;
            this.applyFilters();
        },

        applyFilters() {
            this.filteredData = this.data.filter(item => {
                if (this.searchQuery) {
                    const slotStr = `slot ${item.slot}`.toLowerCase();
                    const rowStr = `row ${item.row}`.toLowerCase();
                    const tierStr = `tier ${item.tier}`.toLowerCase();
                    const matchSearch = (
                        item.container_number.toLowerCase().includes(this.searchQuery) ||
                        item.customer.toLowerCase().includes(this.searchQuery) ||
                        item.vessel.toLowerCase().includes(this.searchQuery) ||
                        String(item.size).toLowerCase().includes(this.searchQuery) ||
                        slotStr.includes(this.searchQuery) ||
                        rowStr.includes(this.searchQuery) ||
                        tierStr.includes(this.searchQuery)
                    );
                    if (!matchSearch) return false;
                }

                if (this.filterSlot && String(item.slot) !== String(this.filterSlot)) return false;
                if (this.filterRow && String(item.row) !== String(this.filterRow)) return false;
                if (this.filterTier && String(item.tier) !== String(this.filterTier)) return false;
                if (this.filterSize && !String(item.size).includes(this.filterSize) && !String(item.type_code).includes(this.filterSize)) return false;
                if (this.filterCustomer && item.customer !== this.filterCustomer) return false;

                if (this.filterStatus) {
                    if (this.filterStatus === 'Available' && !item.status.includes('Available') && !item.status.includes('Siap Pakai')) return false;
                    if (this.filterStatus === 'Full / Loaded' && !item.status.includes('Full') && !item.status.includes('stuffing')) return false;
                    if (this.filterStatus === 'Empty' && !item.status.includes('Empty') && !item.status.includes('stripping')) return false;
                    if (this.filterStatus === 'Under Repair' && !item.status.includes('Repair') && !item.status.includes('Rusak')) return false;
                }

                return true;
            });

            this.render();
        },

        toggleSelectRow(detailId, checked) {
            if (!detailId) return;
            const id = String(detailId);
            if (checked) this.selectedIds.add(id);
            else this.selectedIds.delete(id);
            this.syncBatchBar();
        },

        toggleSelectAll(checked) {
            const total = this.filteredData.length;
            const startIdx = (this.currentPage - 1) * this.pageSize;
            const endIdx = Math.min(startIdx + this.pageSize, total);
            const pageData = this.filteredData.slice(startIdx, endIdx);
            pageData.forEach(item => {
                if (item.container_block_detail_id) {
                    const id = String(item.container_block_detail_id);
                    if (checked) this.selectedIds.add(id);
                    else this.selectedIds.delete(id);
                }
            });
            this.render();
        },

        selectAllFiltered() {
            this.filteredData.forEach(item => {
                if (item.container_block_detail_id) {
                    this.selectedIds.add(String(item.container_block_detail_id));
                }
            });
            this.render();
        },

        clearSelection() {
            this.selectedIds.clear();
            this.render();
        },

        syncBatchBar() {
            const bar = document.getElementById('dt-batch-bar');
            const countEl = document.getElementById('dt-selected-count');
            const count = this.selectedIds.size;
            if (countEl) countEl.innerText = count;
            if (bar) bar.classList.toggle('d-none', count === 0);
        },

        submitBatch(action) {
            if (this.selectedIds.size === 0) {
                alert('Pilih minimal 1 kontainer terlebih dahulu.');
                return;
            }
            if (action === 'move_block' && !document.getElementById('batch-target-block').value) {
                alert('Pilih blok tujuan pemindahan terlebih dahulu.');
                return;
            }
            if (action === 'update_status' && !document.getElementById('batch-target-status').value) {
                alert('Pilih status baru terlebih dahulu.');
                return;
            }
            if (action === 'delete' && !confirm(`Keluarkan ${this.selectedIds.size} kontainer terpilih dari blok ini?`)) {
                return;
            }
            const hiddenBox = document.getElementById('batch-hidden-inputs');
            hiddenBox.innerHTML = '';
            this.selectedIds.forEach(id => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'detail_ids[]';
                inp.value = id;
                hiddenBox.appendChild(inp);
            });
            document.getElementById('batch-action-type').value = action;
            document.getElementById('form-batch-action').submit();
        },

        goToPage(p) {
            this.currentPage = p;
            this.render();
        },

        render() {
            const tbody = document.getElementById('dt-table-body');
            const badgeCount = document.getElementById('dt-badge-count');
            const infoText = document.getElementById('dt-info-text');

            if (badgeCount) badgeCount.innerText = this.filteredData.length;

            const total = this.filteredData.length;
            const totalPages = Math.ceil(total / this.pageSize) || 1;
            if (this.currentPage > totalPages) this.currentPage = totalPages;

            const startIdx = (this.currentPage - 1) * this.pageSize;
            const endIdx = Math.min(startIdx + this.pageSize, total);
            const pageData = this.filteredData.slice(startIdx, endIdx);

            if (infoText) {
                if (total === 0) {
                    infoText.innerText = 'Tidak ada kontainer di blok ini sesuai kriteria filter.';
                } else {
                    infoText.innerText = `Menampilkan ${startIdx + 1} s/d ${endIdx} dari ${total} kontainer (Halaman ${this.currentPage} / ${totalPages})`;
                }
            }

            if (!tbody) return;

            const selectAllEl = document.getElementById('dt-select-all');
            if (selectAllEl) {
                const selectableOnPage = pageData.filter(i => i.container_block_detail_id);
                selectAllEl.checked = selectableOnPage.length > 0 && selectableOnPage.every(i => this.selectedIds.has(String(i.container_block_detail_id)));
            }

            if (pageData.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="py-3 text-center text-body-secondary">
                            <div class="d-flex flex-column align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-cubes fs-2 text-light"></i>
                                <span class="fs-sm fw-medium">Tidak ada kontainer aktif di ${currentBlockCode} sesuai kriteria filter.</span>
                            </div>
                        </td>
                    </tr>
                `;
            } else {
                let html = '';
                pageData.forEach((item, index) => {
                    const rowNumber = startIdx + index + 1;
                    const isChecked = item.container_block_detail_id && this.selectedIds.has(String(item.container_block_detail_id));
                    let statusBadge = 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
                    if (item.status.includes('Available') || item.status.includes('Siap Pakai')) {
                        statusBadge = 'border surface-soft-emerald text-success border-success-subtle';
                    } else if (item.status.includes('Full')) {
                        statusBadge = 'border surface-soft-cyan text-primary border-info-subtle';
                    } else if (item.status.includes('Repair')) {
                        statusBadge = 'border surface-soft-rose text-danger border-danger-subtle';
                    }

                    html += `
                        <tr class="${isChecked ? 'surface-soft-indigo' : ''}">
                            <td class="py-3 ps-3 pe-2 text-center">
                                ${item.container_block_detail_id ? `
                                    <input type="checkbox" ${isChecked ? 'checked' : ''} onchange="dtBlockEngine.toggleSelectRow(${item.container_block_detail_id}, this.checked)" class="border w-4 h-4 rounded-2 border-secondary-subtle text-indigo cursor-pointer">
                                ` : ''}
                            </td>
                            <td class="py-3 ps-2 pe-3 fs-xs text-body-secondary font-monospace">${rowNumber}</td>
                            
                            <td class="px-3 py-3">
                                <div class="fw-bold text-body font-monospace fs-xs">
                                    ${item.container_number}
                                </div>
                            </td>

                            <td class="px-3 py-3">
                                <span class="fs-xs fw-semibold text-body">${item.size}</span>
                                <span class="fs-2xs text-body-secondary d-block">${item.type_code}</span>
                            </td>

                            <td class="px-3 py-3">
                                <div class="fs-xs font-monospace fw-medium text-body">
                                    Slot ${item.slot} / Row ${item.row}
                                </div>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-indigo text-indigo border-primary-subtle">
                                    Tier ${item.tier}
                                </span>
                            </td>

                            <td class="px-3 py-3 fs-xs text-body-secondary">
                                <span class="fw-medium text-truncate max-w-[150px] d-block" title="${item.customer}">
                                    ${item.customer}
                                </span>
                            </td>

                            <td class="px-3 py-3 fs-xs">
                                <div class="d-flex align-items-center gap-1 fw-semibold text-body">
                                    <i class="fa-solid fa-ship fs-2xs text-indigo"></i>
                                    <span>${item.vessel}</span>
                                </div>
                            </td>

                            <td class="px-3 py-3">
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold border ${statusBadge}">
                                    ${item.status}
                                </span>
                            </td>

                            <td class="py-3 ps-3 pe-3 text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    ${item.container_block_detail_id ? `
                                        <button type="button" 
                                                onclick="openEditBlockDetailModal(${item.container_block_detail_id}, '${escapeHtml(item.container_number)}', ${item.slot}, ${item.row}, ${item.tier})"
                                                class="p-2 text-warning rounded-3 cursor-pointer" 
                                                title="Pindahkan Posisi Slot">
                                            <i class="fa-solid fa-arrows-up-down-left-right fs-xs"></i>
                                        </button>
                                        <button type="button"
                                                onclick="confirmDeleteBlockDetail(${item.container_block_detail_id}, '${escapeHtml(item.container_number)}', ${item.slot}, ${item.row}, ${item.tier})"
                                                class="p-2 text-danger rounded-3 cursor-pointer" 
                                                title="Keluarkan dari Slot Blok">
                                            <i class="fa-solid fa-arrow-right-from-bracket fs-xs"></i>
                                        </button>
                                    ` : `
                                        <button type="button" 
                                                onclick="openAddBlockDetailModal(${item.slot || 1}, ${item.row || 1}, ${item.tier || 1})"
                                                class="p-2 text-success rounded-3 cursor-pointer" 
                                                title="Alokasikan ke container_block_detail">
                                            <i class="fa-solid fa-plus fs-xs"></i>
                                        </button>
                                        <button type="button" data-href="${item.edit_yard_url}" class="border-0 bg-transparent p-2 text-warning rounded-3" title="Pindahkan Posisi Stacking">
                                            <i class="fa-solid fa-location-crosshairs fs-xs"></i>
                                        </button>
                                    `}
                                    <button type="button" data-href="${item.detail_url}" class="border-0 bg-transparent p-2 text-indigo rounded-3" title="Lihat Detail Kontainer">
                                        <i class="fa-solid fa-eye fs-xs"></i>
                                    </button>
                                    <button type="button" data-href="${item.edit_url}" class="border-0 bg-transparent p-2 text-primary rounded-3" title="Edit Kontainer">
                                        <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            }

            this.renderPagination(totalPages);
            this.syncBatchBar();
        },

        renderPagination(totalPages) {
            const container = document.getElementById('dt-pagination');
            if (!container) return;

            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '';
            const prevDisabled = this.currentPage === 1;
            html += `
                <button type="button" 
                        onclick="dtBlockEngine.goToPage(${this.currentPage - 1})"
                        ${prevDisabled ? 'disabled' : ''}
                        class="px-2 py-1 rounded-3 border fs-xs fw-medium ${prevDisabled ? 'border-secondary-subtle text-light disabled' : 'border-secondary-subtle text-body-secondary cursor-pointer'}">
                    <i class="fa-solid fa-chevron-left fs-2xs"></i>
                </button>
            `;

            let startPage = Math.max(1, this.currentPage - 2);
            let endPage = Math.min(totalPages, startPage + 4);
            if (endPage - startPage < 4) {
                startPage = Math.max(1, endPage - 4);
            }

            for (let p = startPage; p <= endPage; p++) {
                const isActive = p === this.currentPage;
                html += `
                    <button type="button" 
                            onclick="dtBlockEngine.goToPage(${p})"
                            class="px-2 py-1 rounded-3 border fs-xs fw-bold ${isActive ? 'border btn-amber border-warning-subtle text-white shadow-sm' : 'border-secondary-subtle text-body-secondary cursor-pointer'}">
                        ${p}
                    </button>
                `;
            }

            const nextDisabled = this.currentPage === totalPages;
            html += `
                <button type="button" 
                        onclick="dtBlockEngine.goToPage(${this.currentPage + 1})"
                        ${nextDisabled ? 'disabled' : ''}
                        class="px-2 py-1 rounded-3 border fs-xs fw-medium ${nextDisabled ? 'border-secondary-subtle text-light disabled' : 'border-secondary-subtle text-body-secondary cursor-pointer'}">
                    <i class="fa-solid fa-chevron-right fs-2xs"></i>
                </button>
            `;

            container.innerHTML = html;
        }
    };

    // Modal Scroll Locking Helper (delegated to global app.js wheel/touchmove lock)
    function setModalScrollLock(locked) {
        // Intentionally no-op: avoids adding overflow-hidden that jumps scroll or sticks after SPA nav.
    }

    function syncModalScrollLock() {
        const modalIds = ['modal-block-settings', 'modal-add-block-detail', 'modal-batch-block-detail', 'modal-batch-edit-block-detail', 'modal-batch-delete-block-detail', 'modal-cell-detail', 'modal-edit-block-detail', 'modal-delete-block-detail'];
        const anyOpen = modalIds.some(id => {
            const el = document.getElementById(id);
            return el && !el.classList.contains('d-none');
        });
        if (!anyOpen) {
            setModalScrollLock(false);
        }
    }

    // Modal Handlers
    function openBlockSettingsModal(block) {
        const modal = document.getElementById('modal-block-settings');
        const form = document.getElementById('form-block-settings');
        const id = (block && block.id) || blockRecordId;

        if (!modal || !form) return;

        form.action = `/super/container/yard/block/${id}/update`;
        calculateCapPreview();

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        const scrollContainer = modal.querySelector('.custom-modal-scrollbar');
        if (scrollContainer) scrollContainer.scrollTop = 0;
        setModalScrollLock(true);
    }

    function closeBlockSettingsModal() {
        const modal = document.getElementById('modal-block-settings');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    function calculateCapPreview(fromGround = false) {
        const slots = parseInt(document.getElementById('setting-slots')?.value) || 0;
        const rows = parseInt(document.getElementById('setting-rows')?.value) || 0;
        const maxTier = parseInt(document.getElementById('setting-max-tier')?.value) || 4;
        const groundInput = document.getElementById('setting-ground-capacity');
        const totalInput = document.getElementById('setting-total-capacity');
        const formulaEl = document.getElementById('preview-formula-text');

        let ground = 0;
        let total = 0;

        if (!fromGround) {
            ground = slots * rows;
            total = ground * maxTier;
            if (groundInput) groundInput.value = ground;
            if (totalInput) totalInput.value = total;
        } else {
            ground = parseInt(groundInput?.value) || 0;
            total = ground * maxTier;
            if (totalInput) totalInput.value = total;
        }

        if (formulaEl) {
            formulaEl.innerHTML = `Dimensi: <strong>${slots} Slot × ${rows} Row = ${ground} Box (Lantai Dasar)</strong>. Dengan penumpukan hingga <strong>Tier ${maxTier}</strong>, batas maksimal daya tampung blok adalah <strong>${total} Box Kontainer</strong>.`;
        }
    }

    // Helper to escape HTML in JS strings
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // ============================================
    // MODAL HANDLERS: TEMPATKAN KONTAINER (INSERT)
    // ============================================
    const assignableContainersList = @json($assignableContainers ?? []);
    const assignableByNumber = {};
    assignableContainersList.forEach(c => {
        const key = String(c.container_number || '').trim().toUpperCase();
        if (key) assignableByNumber[key] = c;
    });

    function onPlacementContainerInput(rawVal) {
        const num = String(rawVal || '').trim().toUpperCase();
        const elId = document.getElementById('add-detail-container-id');
        const infoBox = document.getElementById('add-detail-existing-info');
        const newBox = document.getElementById('add-detail-new-container-box');
        if (!elId || !infoBox || !newBox) return;

        if (!num) {
            elId.value = '';
            infoBox.classList.add('d-none');
            infoBox.innerHTML = '';
            newBox.classList.add('d-none');
            return;
        }

        const matched = assignableByNumber[num];
        if (matched) {
            elId.value = matched.id || matched.container_id || '';
            newBox.classList.add('d-none');
            const parts = [
                matched.size_name || matched.size || '-',
                matched.container_ownership || matched.ownership_name || matched.kepemilikan || '-',
                matched.category_name || '-',
                matched.grade_name || matched.grade || '-',
            ].filter(Boolean);
            infoBox.innerHTML = `<div class="d-flex align-items-center gap-2 min-w-0 text-truncate">${parts.map(p => `<span class="text-truncate">${escapeHtml(p)}</span>`).join('<span class="text-primary flex-shrink-0">•</span>')}</div>`
                + (matched.is_placed ? '<span class="flex-shrink-0 text-warning fw-bold">(Sudah di Blok — akan dipindah)</span>' : '<span class="flex-shrink-0 text-success fw-bold">(Terdaftar di Master)</span>');
            infoBox.classList.remove('d-none');
        } else {
            elId.value = '';
            infoBox.classList.add('d-none');
            infoBox.innerHTML = '';
            if (num.length >= 4) {
                newBox.classList.remove('d-none');
            } else {
                newBox.classList.add('d-none');
            }
        }
    }

    function openAddBlockDetailModal(slot = 1, row = 1, tier = 1) {
        const modal = document.getElementById('modal-add-block-detail');
        if (!modal) return;

        const elSlot = document.getElementById('add-detail-slot');
        const elRow = document.getElementById('add-detail-row');
        const elTier = document.getElementById('add-detail-tier');
        const elContainerId = document.getElementById('add-detail-container-id');
        const elContainerNum = document.getElementById('add-detail-container-number');

        if (elSlot) elSlot.value = slot;
        if (elRow) elRow.value = row;
        if (elTier) elTier.value = tier;
        if (elContainerId) elContainerId.value = '';
        if (elContainerNum) elContainerNum.value = '';
        onPlacementContainerInput('');

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeAddBlockDetailModal() {
        const modal = document.getElementById('modal-add-block-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    function openBatchBlockDetailModal() {
        const modal = document.getElementById('modal-batch-block-detail');
        if (!modal) return;
        const searchEl = document.getElementById('batch-modal-search');
        if (searchEl) searchEl.value = '';
        filterBatchContainerList('');
        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeBatchBlockDetailModal() {
        const modal = document.getElementById('modal-batch-block-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    function filterBatchContainerList(q) {
        const term = (q || '').trim().toLowerCase();
        document.querySelectorAll('#batch-container-list .batch-container-item').forEach(el => {
            const hay = el.getAttribute('data-search') || '';
            el.classList.toggle('d-none', term !== '' && !hay.includes(term));
        });
    }

    const batchBlockOptions = @json(collect($allBlocks)->filter(fn($b) => !empty($b['id']))->map(fn($b) => ['id' => $b['id'], 'code' => $b['code'], 'key' => $b['key']])->values());
    const currentBlockIdForBatch = @json($blockModel->container_block_id ?? null);

    function openBatchEditModal() {
        const modal = document.getElementById('modal-batch-edit-block-detail');
        const tbody = document.getElementById('batch-edit-tbody');
        if (!modal || !tbody) return;

        const hasChecked = dtBlockEngine.selectedIds.size > 0;
        const rows = blockContainersList.filter(i => i.container_block_detail_id && (!hasChecked || dtBlockEngine.selectedIds.has(String(i.container_block_detail_id))));

        if (rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="py-3 text-center text-body-secondary">Tidak ada kontainer di blok ini yang bisa diedit.</td></tr>';
        } else {
            tbody.innerHTML = rows.map(item => {
                const did = item.container_block_detail_id;
                const blockOpts = batchBlockOptions.map(b => `<option value="${b.id}" ${String(b.id) === String(currentBlockIdForBatch) ? 'selected' : ''}>${b.code}</option>`).join('');
                const cond = (item.condition || 'available').toLowerCase();
                return `
                    <tr class="">
                        <td class="py-2 px-3 text-center">
                            <input type="checkbox" name="detail_ids[]" value="${did}" checked class="border w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer">
                        </td>
                        <td class="py-2 px-3 font-monospace fw-bold text-body">${escapeHtml(item.container_number)}</td>
                        <td class="py-2 px-3">
                            <select name="items[${did}][container_block_id]" class="px-2 py-1 border-secondary-subtle rounded-3 fs-xs bg-body">${blockOpts}</select>
                        </td>
                        <td class="py-2 px-3">
                            <input type="number" min="1" max="50" name="items[${did}][slot]" value="${item.slot || 1}" class="w-16 px-2 py-1 border-secondary-subtle rounded-3 fs-xs font-monospace">
                        </td>
                        <td class="py-2 px-3">
                            <input type="number" min="1" max="50" name="items[${did}][row]" value="${item.row || 1}" class="w-16 px-2 py-1 border-secondary-subtle rounded-3 fs-xs font-monospace">
                        </td>
                        <td class="py-2 px-3">
                            <input type="number" min="1" max="10" name="items[${did}][tier]" value="${item.tier || 1}" class="w-16 px-2 py-1 border-secondary-subtle rounded-3 fs-xs font-monospace">
                        </td>
                        <td class="py-2 px-3">
                            <select name="items[${did}][status]" class="px-2 py-1 border-secondary-subtle rounded-3 fs-xs bg-body">
                                <option value="available" ${cond === 'available' ? 'selected' : ''}>Available</option>
                                <option value="stuffing" ${cond === 'stuffing' ? 'selected' : ''}>Stuffing</option>
                                <option value="stripping" ${cond === 'stripping' ? 'selected' : ''}>Stripping</option>
                                <option value="repair" ${cond === 'repair' ? 'selected' : ''}>Repair</option>
                            </select>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeBatchEditModal() {
        const modal = document.getElementById('modal-batch-edit-block-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    function openBatchDeleteModal() {
        const modal = document.getElementById('modal-batch-delete-block-detail');
        const listEl = document.getElementById('batch-delete-list');
        if (!modal || !listEl) return;

        const hasChecked = dtBlockEngine.selectedIds.size > 0;
        const rows = blockContainersList.filter(i => i.container_block_detail_id && (!hasChecked || dtBlockEngine.selectedIds.has(String(i.container_block_detail_id))));

        if (rows.length === 0) {
            listEl.innerHTML = '<p class="py-3 text-center text-body-secondary">Tidak ada kontainer di blok ini yang bisa dikeluarkan.</p>';
        } else {
            listEl.innerHTML = rows.map(item => `
                <label class="d-flex align-items-center justify-content-between py-2 px-2 rounded-3 cursor-pointer">
                    <span class="d-flex align-items-center gap-2">
                        <input type="checkbox" name="detail_ids[]" value="${item.container_block_detail_id}" checked class="border w-4 h-4 rounded-2 border-secondary-subtle text-danger">
                        <span class="font-monospace fw-bold text-body">${escapeHtml(item.container_number)}</span>
                    </span>
                    <span class="text-body-secondary font-monospace">Slot ${item.slot} • Row ${item.row} • Tier ${item.tier}</span>
                </label>
            `).join('');
        }

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeBatchDeleteModal() {
        const modal = document.getElementById('modal-batch-delete-block-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // ============================================
    // MODAL HANDLERS: DETAIL SLOT TERISI & AKSI
    // ============================================
    let currentActiveCellContainer = null;
    function openCellDetailModal(cBox, slot, row, tier) {
        if (!cBox) return;
        currentActiveCellContainer = cBox;
        const modal = document.getElementById('modal-cell-detail');
        if (!modal) return;

        const elCoord = document.getElementById('cell-detail-coord');
        const elNum = document.getElementById('cell-detail-number');
        const elSize = document.getElementById('cell-detail-size');
        const elCust = document.getElementById('cell-detail-customer');
        const elStat = document.getElementById('cell-detail-status');
        const elGrade = document.getElementById('cell-detail-grade');
        const elVessel = document.getElementById('cell-detail-vessel');

        if (elCoord) elCoord.innerText = `Blok {{ $currentBlock['code'] }} • Slot ${slot}, Row ${row}, Tier ${tier}`;
        if (elNum) elNum.innerText = cBox.container_number || '-';
        if (elSize) elSize.innerText = cBox.size || '40ft HC';
        if (elCust) elCust.innerText = cBox.customer || '-';
        if (elStat) elStat.innerText = cBox.status || 'Available';
        if (elGrade) elGrade.innerText = cBox.grade || 'Grade A';
        if (elVessel) elVessel.innerText = cBox.vessel || '-';

        const detailLink = document.getElementById('btn-cell-detail');
        if (detailLink) {
            detailLink.dataset.href = cBox.detail_url || `/super/master-data/container/${cBox.hash_id || cBox.id}/detail`;
        }

        const btnMove = document.getElementById('btn-cell-move');
        if (btnMove) {
            btnMove.onclick = function() {
                closeCellDetailModal();
                openEditBlockDetailModal(
                    cBox.container_block_detail_id || cBox.id,
                    cBox.container_number,
                    slot,
                    row,
                    tier
                );
            };
        }

        const btnRemove = document.getElementById('btn-cell-remove');
        if (btnRemove) {
            btnRemove.onclick = function() {
                closeCellDetailModal();
                confirmDeleteBlockDetail(
                    cBox.container_block_detail_id || cBox.id,
                    cBox.container_number,
                    slot,
                    row,
                    tier
                );
            };
        }

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeCellDetailModal() {
        const modal = document.getElementById('modal-cell-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // ============================================
    // MODAL HANDLERS: EDIT / PINDAH SLOT
    // ============================================
    function openEditBlockDetailModal(detailId, containerNumber, slot, row, tier) {
        const modal = document.getElementById('modal-edit-block-detail');
        const form = document.getElementById('form-edit-block-detail');
        if (!modal || !form) return;

        form.action = `/super/container/yard/block/detail/${detailId}/update`;

        const elNum = document.getElementById('edit-detail-number');
        const elOldCoord = document.getElementById('edit-detail-old-coord');
        const elSlot = document.getElementById('edit-detail-slot');
        const elRow = document.getElementById('edit-detail-row');
        const elTier = document.getElementById('edit-detail-tier');

        if (elNum) elNum.innerText = containerNumber || '-';
        if (elOldCoord) elOldCoord.innerText = `Slot ${slot}, Row ${row}, Tier ${tier}`;
        if (elSlot) elSlot.value = slot || 1;
        if (elRow) elRow.value = row || 1;
        if (elTier) elTier.value = tier || 1;

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeEditBlockDetailModal() {
        const modal = document.getElementById('modal-edit-block-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // ============================================
    // MODAL HANDLERS: DELETE / KELUARKAN DARI BLOK
    // ============================================
    function confirmDeleteBlockDetail(detailId, containerNumber, slot, row, tier) {
        const modal = document.getElementById('modal-delete-block-detail');
        const form = document.getElementById('form-delete-block-detail');
        if (!modal || !form) return;

        form.action = `/super/container/yard/block/detail/${detailId}/delete`;

        const elNum = document.getElementById('delete-detail-number');
        const elCoord = document.getElementById('delete-detail-coord');

        if (elNum) elNum.innerText = containerNumber || '-';
        if (elCoord) elCoord.innerText = `Slot ${slot}, Row ${row}, Tier ${tier}`;

        if (modal.parentElement !== document.body) {
            modal.setAttribute('data-detached-modal', 'true');
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeDeleteBlockDetailModal() {
        const modal = document.getElementById('modal-delete-block-detail');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // Close modals on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBlockSettingsModal();
            closeAddBlockDetailModal();
            closeBatchBlockDetailModal();
            closeBatchEditModal();
            closeBatchDeleteModal();
            closeCellDetailModal();
            closeEditBlockDetailModal();
            closeDeleteBlockDetailModal();
        }
    });

    // ============================================
    // NAVTABS TIER SWITCHER (SESUAI DATABASE)
    // ============================================
    function switchTierNavtab(tierNum) {
        const colorTheme = @json($colorTheme);
        
        // 1. Hide all tier panels
        document.querySelectorAll('.tier-navpanel').forEach(function(panel) {
            panel.classList.add('d-none');
        });

        // 2. Show the selected tier panel
        const selectedPanel = document.getElementById('tier-navpanel-' + tierNum);
        if (selectedPanel) {
            selectedPanel.classList.remove('d-none');
        }

        // 3. Reset all tab button styles
        document.querySelectorAll('.tier-navtab-btn').forEach(function(btn) {
            btn.classList.remove('border-' + colorTheme + '-600', 'text-' + colorTheme + '-700', 'bg-white', 'rounded-t-xl', 'shadow-sm', 'font-bold');
            btn.classList.add('border-transparent', 'text-body-secondary');
            const badgeIcon = btn.querySelector('span:first-child');
            if (badgeIcon) {
                badgeIcon.classList.remove('bg-' + colorTheme + '-100', 'text-' + colorTheme + '-700');
                badgeIcon.classList.add('bg-body-secondary', 'text-body-secondary');
            }
        });

        // 4. Highlight active tab button
        const activeBtn = document.getElementById('tier-navtab-btn-' + tierNum);
        if (activeBtn) {
            activeBtn.classList.remove('border-transparent', 'text-body-secondary');
            activeBtn.classList.add('border-' + colorTheme + '-600', 'text-' + colorTheme + '-700', 'bg-white', 'rounded-t-xl', 'shadow-sm', 'font-bold');
            const badgeIcon = activeBtn.querySelector('span:first-child');
            if (badgeIcon) {
                badgeIcon.classList.remove('bg-body-secondary', 'text-body-secondary');
                badgeIcon.classList.add('bg-' + colorTheme + '-100', 'text-' + colorTheme + '-700');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        dtBlockEngine.init();
    });
</script>
@endsection
