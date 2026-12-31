@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3" x-data="{ activeTab: 'matrix', currentDepoFilter: 'all', plotFilterBlock: 'all', plotFilterStatus: 'all', plotSearch: '' }">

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

    <!-- 1. Header Page Title & Breadcrumb -->
    <div class="d-flex flex-column gap-3">
        <div class="w-100">
            <div class="d-flex align-items-center gap-2 fs-xs fw-medium text-body-secondary mb-2">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-body fw-semibold">Container Yard & Plotting Bongkaran</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-amber border-warning-subtle d-flex align-items-center justify-content-center text-warning shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-cubes-stacked fs-5"></i>
                </div>
                <div>
                    <h1 class="fs-3 fw-bold text-body">Container Yard, FIFO & Plotting Bongkaran Kapal</h1>
                    <p class="fs-sm text-body-secondary mt-1">Pengaturan kapasitas blok Depo A & Depo B (Tier 4), CRUD alokasi plot kapal sandar, dan setelan aturan FIFO per blok.</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" 
                    onclick="openCreatePlotModal()"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-ship"></i>
                <span>+ Plot Kapal Baru</span>
            </button>
            <a href="{{ route('block.block') }}" target="_blank" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold btn-amber text-white rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Lihat Denah 2D</span>
            </a>
            <button type="button" onclick="showExportToast()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Export Matrix</span>
            </button>
        </div>
    </div>

    <!-- Main Navigation Tab Switcher -->
    <div class="bg-body p-2 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between gap-3 overflow-x-auto">
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <button type="button" 
                    @click="activeTab = 'matrix'" 
                    :class="activeTab === 'matrix' ? 'btn-amber text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'" 
                    class="px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-cubes-stacked fs-xs"></i>
                <span>Denah Yard & Matrix Tier 4</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'plots'" 
                    :class="activeTab === 'plots' ? 'btn-indigo text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'" 
                    class="px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-ship fs-xs"></i>
                <span>Record Plot Kapal Tiap Blok</span>
                <span class="px-2 py-1 rounded-pill fs-2xs fw-bold" :class="activeTab === 'plots' ? 'bg-light bg-opacity-25 text-white' : 'badge-soft-indigo'">
                    {{ count($allPlots ?? []) }}
                </span>
            </button>
            <button type="button" 
                    @click="activeTab = 'fifo'" 
                    :class="activeTab === 'fifo' ? 'bg-success text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'" 
                    class="px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-sliders fs-xs"></i>
                <span>Setelan & Aturan FIFO Tiap Blok</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'logs'" 
                    :class="activeTab === 'logs' ? 'bg-dark text-white shadow-sm fw-bold' : 'text-body-secondary fw-semibold'" 
                    class="px-3 py-2 rounded-3 fs-xs d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-clock-rotate-left fs-xs"></i>
                <span>Riwayat Audit & Log FIFO</span>
                <span class="px-2 py-1 rounded-pill fs-2xs fw-bold" :class="activeTab === 'logs' ? 'bg-light bg-opacity-25 text-white' : 'bg-body-secondary text-body-secondary'">
                    {{ count($fifoLogs ?? []) }}
                </span>
            </button>
        </div>
    </div>
    
    @php
        $activeContainers = collect($masterContainers)->filter(function($c) {
            return is_array($c)
                && ($c['cy'] ?? 'active') !== 'inactive'
                && !in_array($c['status'] ?? '', ['Out', 'Depot Out']);
        });

        // Hanya kontainer aktif/stack/receiving yang sudah ditempatkan di blok, slot, row, tier
        $placedYardContainers = $activeContainers->filter(function($c) {
            $blok = trim((string)($c['blok'] ?? $c['block'] ?? ''));
            $slot = trim((string)($c['slot'] ?? ''));
            $row = trim((string)($c['row'] ?? ''));
            $tier = trim((string)($c['tier'] ?? ''));
            return $blok !== '' && $blok !== '-'
                && $slot !== '' && $slot !== '-'
                && $row !== '' && $row !== '-'
                && $tier !== '' && $tier !== '-';
        })->values();

        $blocksList = $blockData ?? (isset($allBlocks) ? array_values($allBlocks) : []);

        // Separate blocks by Depo A and Depo B strictly from yard_code (fallback to key <= E only if yard_code empty)
        $depoABlocks = collect($blocksList)->filter(fn($b) => ($b['yard_code'] ?? '') === 'DEPO_A' || (empty($b['yard_code']) && ($b['key'] ?? '') <= 'E'))->values();
        $depoBBlocks = collect($blocksList)->filter(fn($b) => ($b['yard_code'] ?? '') === 'DEPO_B' || (empty($b['yard_code']) && ($b['key'] ?? '') > 'E'))->values();

        $depoAYard = collect($yards ?? [])->firstWhere('yard_code', 'DEPO_A');
        $depoBYard = collect($yards ?? [])->firstWhere('yard_code', 'DEPO_B');
        $depoAKeysStr = $depoABlocks->isNotEmpty() ? $depoABlocks->pluck('key')->implode(', ') : '-';
        $depoBKeysStr = $depoBBlocks->isNotEmpty() ? $depoBBlocks->pluck('key')->implode(', ') : '-';
        $depoABlockIds = $depoABlocks->pluck('id')->filter()->values()->all();
        $depoBBlockIds = $depoBBlocks->pluck('id')->filter()->values()->all();

        $depoACapacity = $depoABlocks->sum('max_capacity');
        $depoBCapacity = $depoBBlocks->sum('max_capacity');
        $totalYardCapacity = $depoACapacity + $depoBCapacity;

        // Status Counts
        $countAvailable = $activeContainers->filter(fn($c) => in_array($c['status'] ?? '', ['Available', 'available', 'Siap Pakai']))->count();
        $countLoaded = $activeContainers->filter(fn($c) => in_array($c['status'] ?? '', ['Full / Loaded', 'stuffing', 'Full', 'full', 'Muatan']))->count();
        $countEmpty = $activeContainers->filter(fn($c) => in_array($c['status'] ?? '', ['Empty', 'stripping', 'empty', 'Kosong']))->count();
        $countRepair = $activeContainers->filter(fn($c) => in_array($c['status'] ?? '', ['Under Repair', 'repair', 'Rusak', 'Perbaikan']))->count();
    @endphp

    <!-- ======================================================== -->
    <!-- TAB 1: DENAH YARD, BLOK CAPACITY & MATRIX TIER 4         -->
    <!-- ======================================================== -->
    <div x-show="activeTab === 'matrix'" class="bs-stack-4">

    <!-- FIFO Yard Policy Overview Banner -->
    @php
        $fifoPriority = $fifoQueue['priority_group'] ?? null;
    @endphp
    @if($fifoPriority)
    <div class="p-3 rounded-4 border-warning-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-10 h-10 rounded-3 btn-amber text-body d-flex align-items-center justify-content-center fw-bold fs-5 shadow-sm flex-shrink-0">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="fs-xs fw-bold text-uppercase btn-amber text-body px-2 py-1 rounded-pill">SOP FIFO Yard Depo</span>
                    <span class="fs-sm fw-bold text-body">
                        Blok Prioritas Pengambilan Empty: <span class="text-warning text-decoration-underline decoration-amber-400 fw-bold">{{ $fifoPriority['block_name'] }} ({{ $fifoPriority['vessel_name'] }})</span>
                    </span>
                    <span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                        Bongkaran {{ $fifoPriority['discharge_date_formatted'] }} • {{ $fifoPriority['total_empty'] }} Box Tersedia
                    </span>
                </div>
                <p class="fs-xs text-body-secondary mt-1 lh-lg">
                    Sistem FIFO mewajibkan kontainer empty dari tumpukan bongkaran kapal lama (<strong>{{ $fifoPriority['vessel_name'] }}</strong> di <strong>{{ $fifoPriority['block_name'] }}</strong>) dihabiskan terlebih dahulu sebelum pengeluaran dari blok kapal baru diizinkan.
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <a href="{{ route('super.container_yard_block', $fifoPriority['block_code']) }}" class="px-3 py-2 rounded-3 btn-amber text-white fs-xs fw-bold shadow-sm d-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Buka {{ $fifoPriority['block_name'] }}</span>
            </a>
        </div>
    </div>
    @endif

    <!-- 2. Depo A & Depo B Overview Banner Cards -->
    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
        
        <!-- Depo A Banner Card -->
        <div class="rounded-4 p-3 border-warning-subtle shadow-sm position-relative overflow-hidden">
            <div class="position-absolute -right-6 -bottom-6 text-amber-200/40 pe-none">
                <i class="fa-solid fa-warehouse text-9xl"></i>
            </div>
            <div class="d-flex align-items-start justify-content-between position-relative z-10 gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-amber text-warning fw-bold fs-xs">
                            <span class="w-2 h-2 rounded-pill btn-amber"></span>
                            <span>{{ strtoupper($depoAYard->name ?? 'DEPO A') }} {{ ($depoAYard->dimension_info ?? '') ? '' : '(Area Barat)' }}</span>
                        </div>
                        @if($depoAYard)
                        <button type="button"
                                onclick='openYardSettingsModal(@json($depoAYard), @json($depoABlockIds))'
                                class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 bg-body text-warning border-warning-subtle fs-2xs fw-bold cursor-pointer shadow-sm"
                                title="Edit Pengaturan & Alokasi Blok Depo A">
                            <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                            <span>Edit Depo</span>
                        </button>
                        @endif
                    </div>
                    <h3 class="fs-4 fw-bold text-body">
                        {{ $depoABlocks->isNotEmpty() ? 'Blok ' . $depoAKeysStr : ($depoAYard->block_range ?? 'Belum Ada Blok') }}
                    </h3>
                    <p class="fs-xs text-body-secondary mt-1 max-w-sm">
                        {{ $depoAYard->description ?? 'Khusus penumpukan Empty Container (Kosong) dengan stacking 4 Tingkat (Tier 1 s/d Tier 4).' }}
                        @if(!empty($depoAYard->dimension_info))
                            <span class="d-block fs-2xs text-warning fw-medium mt-1">Dimensi: {{ $depoAYard->dimension_info }} ({{ $depoAYard->total_area_m2 ?? '-' }})</span>
                        @endif
                    </p>
                </div>
                <div class="text-end flex-shrink-0">
                    <span class="fs-3 fw-bold text-warning font-monospace">{{ $depoACapacity }}</span>
                    <span class="fs-xs text-body-secondary d-block fw-medium">Box Kapasitas (Tier 4)</span>
                </div>
            </div>

            <div class="d-grid bs-cols-3 gap-2 mt-3 pt-3 border-top border-warning-subtle position-relative z-10 fs-xs">
                <div class="bg-body p-2 rounded-3 border-warning-subtle">
                    <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase">Total Blok</span>
                    <strong class="text-body fw-bold">{{ $depoABlocks->count() }} Blok</strong> <span class="text-body-secondary">({{ $depoAKeysStr }})</span>
                </div>
                <div class="bg-body p-2 rounded-3 border-warning-subtle">
                    <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase">Ground Footprint</span>
                    <strong class="text-warning fw-bold">{{ $depoABlocks->sum('ground_capacity') }} Slot Lantai</strong>
                </div>
                <div class="bg-body p-2 rounded-3 border-warning-subtle">
                    <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase">Peruntukan</span>
                    <strong class="text-warning fw-bold">{{ $depoAYard->container_type ?? 'Empty Box' }}</strong>
                </div>
            </div>
        </div>

        <!-- Depo B Banner Card -->
        <div class="rounded-4 p-3 border-info-subtle shadow-sm position-relative overflow-hidden">
            <div class="position-absolute -right-6 -bottom-6 text-blue-200/40 pe-none">
                <i class="fa-solid fa-ship text-9xl"></i>
            </div>
            <div class="d-flex align-items-start justify-content-between position-relative z-10 gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-cyan text-primary fw-bold fs-xs">
                            <span class="w-2 h-2 rounded-pill bg-primary text-white"></span>
                            <span>{{ strtoupper($depoBYard->name ?? 'DEPO B') }} {{ ($depoBYard->dimension_info ?? '') ? '' : '(Area Timur & Gudang)' }}</span>
                        </div>
                        @if($depoBYard)
                        <button type="button"
                                onclick='openYardSettingsModal(@json($depoBYard), @json($depoBBlockIds))'
                                class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 bg-body text-primary border-info-subtle fs-2xs fw-bold cursor-pointer shadow-sm"
                                title="Edit Pengaturan & Alokasi Blok Depo B">
                            <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                            <span>Edit Depo</span>
                        </button>
                        @endif
                    </div>
                    <h3 class="fs-4 fw-bold text-body">
                        {{ $depoBBlocks->isNotEmpty() ? 'Blok ' . $depoBKeysStr : ($depoBYard->block_range ?? 'Belum Ada Blok') }}
                    </h3>
                    <p class="fs-xs text-body-secondary mt-1 max-w-sm">
                        {{ $depoBYard->description ?? 'Area Depo B melayani Full Container dan Empty Container dengan alokasi khusus plot bongkaran kapal.' }}
                        @if(!empty($depoBYard->dimension_info))
                            <span class="d-block fs-2xs text-primary fw-medium mt-1">Dimensi: {{ $depoBYard->dimension_info }} ({{ $depoBYard->total_area_m2 ?? '-' }})</span>
                        @endif
                    </p>
                </div>
                <div class="text-end flex-shrink-0">
                    <span class="fs-3 fw-bold text-primary font-monospace">{{ $depoBCapacity }}</span>
                    <span class="fs-xs text-body-secondary d-block fw-medium">Box Kapasitas (Tier 4)</span>
                </div>
            </div>

            <div class="d-grid bs-cols-3 gap-2 mt-3 pt-3 border-top border-info-subtle position-relative z-10 fs-xs">
                <div class="bg-body p-2 rounded-3 border-info-subtle">
                    <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase">Total Blok</span>
                    <strong class="text-body fw-bold">{{ $depoBBlocks->count() }} Blok</strong> <span class="text-body-secondary">({{ $depoBKeysStr }})</span>
                </div>
                <div class="bg-body p-2 rounded-3 border-info-subtle">
                    <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase">Ground Footprint</span>
                    <strong class="text-primary fw-bold">{{ $depoBBlocks->sum('ground_capacity') }} Slot Lantai</strong>
                </div>
                <div class="bg-body p-2 rounded-3 border-info-subtle">
                    <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase">Peruntukan</span>
                    <strong class="text-primary fw-bold">{{ $depoBYard->container_type ?? 'Full & Empty' }}</strong>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Status Filter Quick Badges -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <div onclick="dtEngineYard.filterByStatus('Available')" class="bg-body p-3 rounded-3 border-success-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-success">Available (Siap Pakai)</span>
                <span class="w-2.5 h-2.5 rounded-pill bg-success text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-3 fw-bold text-body">{{ $countAvailable }}</span>
                <span class="fs-xs text-body-secondary fw-medium">Box di Yard</span>
            </div>
        </div>
        <div onclick="dtEngineYard.filterByStatus('Full / Loaded')" class="bg-body p-3 rounded-3 border-info-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-primary">Full / Loaded (Muatan)</span>
                <span class="w-2.5 h-2.5 rounded-pill bg-primary text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-3 fw-bold text-body">{{ $countLoaded }}</span>
                <span class="fs-xs text-body-secondary fw-medium">Box di Yard</span>
            </div>
        </div>
        <div onclick="dtEngineYard.filterByStatus('Empty')" class="bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary">Empty (Kosong)</span>
                <span class="w-2.5 h-2.5 rounded-pill bg-secondary"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-3 fw-bold text-body">{{ $countEmpty }}</span>
                <span class="fs-xs text-body-secondary fw-medium">Box di Yard</span>
            </div>
        </div>
        <div onclick="dtEngineYard.filterByStatus('Under Repair')" class="bg-body p-3 rounded-3 border-danger-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-danger">Under Repair (Perbaikan)</span>
                <span class="w-2.5 h-2.5 rounded-pill bg-danger text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-3 fw-bold text-body">{{ $countRepair }}</span>
                <span class="fs-xs text-body-secondary fw-medium">Box di Yard</span>
            </div>
        </div>
    </div>

    <!-- 4. Interactive Depo Tabs Filter & Block Cards Grid -->
    <div>
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-3">
            <div>
                <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                    <span>Kapasitas Blok Lapangan & Alokasi Plot Bongkaran Kapal</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">Atur setelan dimensi per blok (Tier 4) dan plotting per shipment kapal untuk mencegah tumpukan bongkaran lama bercampur baru.</p>
            </div>

            <!-- Depo Tab Switcher -->
            <div class="d-flex align-items-center p-1 bg-body-tertiary rounded-3 border-secondary-subtle flex-shrink-0">
                <button type="button" 
                        @click="currentDepoFilter = 'all'"
                        :class="currentDepoFilter === 'all' ? 'bg-white text-body shadow-sm font-bold' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer">
                    Semua Blok (A - J)
                </button>
                <button type="button" 
                        @click="currentDepoFilter = 'DEPO_A'"
                        :class="currentDepoFilter === 'DEPO_A' ? 'btn-amber text-white shadow-sm fw-bold' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer">
                    {{ $depoAYard->name ?? 'Depo A' }} ({{ $depoABlocks->count() }} Blok)
                </button>
                <button type="button" 
                        @click="currentDepoFilter = 'DEPO_B'"
                        :class="currentDepoFilter === 'DEPO_B' ? 'bg-primary text-white shadow-sm fw-bold' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer">
                    {{ $depoBYard->name ?? 'Depo B' }} ({{ $depoBBlocks->count() }} Blok)
                </button>
            </div>
        </div>

        <!-- 10 Block Cards Grid (2 Columns on Desktop, 1 Column on Mobile) -->
        <div class="d-grid bs-cols-1 bs-lg-cols-2 gap-3">
            @foreach($blocksList as $b)
                @php
                    $isDepoA = ($b['yard_code'] ?? '') === 'DEPO_A' || (empty($b['yard_code']) && ($b['key'] ?? '') <= 'E');
                    $depoKey = $isDepoA ? 'DEPO_A' : 'DEPO_B';
                    $depoName = $b['yard_name'] ?? ($isDepoA ? 'Depo A' : 'Depo B');
                    $isFullCategory = ($b['category_type'] ?? '') === 'FULL';
                    $colorName = $isFullCategory ? 'blue' : 'amber';

                    $containersInBlock = $activeContainers->filter(function($c) use ($b) {
                        return \App\Services\YardFifoService::normalizeBlock($c['blok'] ?? ($c['block'] ?? '')) === $b['key'];
                    });
                    $countInBlock = $containersInBlock->count();
                    $occupancyPct = min(100, max(0, round(($countInBlock / max(1, $b['max_capacity'])) * 100)));
                    if ($occupancyPct < 15 && $countInBlock > 0) $occupancyPct = max(20, round(($countInBlock / $b['max_capacity']) * 100));

                    $freeSlots = max(0, $b['max_capacity'] - $countInBlock);
                    $activePlot = $b['active_plot'] ?? null;
                    $allPlots = $b['plots'] ?? collect([]);
                    $completedPlots = collect($allPlots)->filter(fn($p) => ($p->plot_status ?? '') === 'Completed');
                    $hasOldPlotAlert = $completedPlots->isNotEmpty() && $countInBlock > 0;
                @endphp

                <div x-show="currentDepoFilter === 'all' || currentDepoFilter === '{{ $depoKey }}'" 
                     class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm{{ $colorName }}-300 d-flex flex-column justify-content-between group">
                    <div>
                        <!-- Card Header -->
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="w-11 h-11 rounded-3 bg-{{ $colorName }}-50 text-{{ $colorName }}-700 fw-bold d-flex align-items-center justify-content-center fs-5 border border-{{ $colorName }}-200 shadow-sm">
                                    {{ $b['key'] }}
                                </div>
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <h4 class="fw-bold text-body fs-sm lh-sm{{ $colorName }}-600">
                                            {{ $b['name'] }}
                                        </h4>
                                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase {{ $isFullCategory ? 'surface-soft-cyan text-primary' : 'surface-soft-amber text-warning' }}">
                                            {{ $b['category_type'] ?? ($isFullCategory ? 'FULL' : 'EMPTY') }}
                                        </span>
                                        @php
                                            $blkKeyUpper = strtoupper($b['key']);
                                            $isThisFifoPriority = ($fifoQueue['priority_block_code'] ?? null) === $blkKeyUpper;
                                            $isThisFifoLocked = (!$isThisFifoPriority && ($fifoQueue['priority_remaining_count'] ?? 0) > 0 && ($b['category_type'] ?? '') === 'EMPTY');
                                        @endphp
                                        @if($isThisFifoPriority)
                                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold btn-amber text-body animate-pulse" title="Prioritas FIFO: Bongkaran kapal lama wajib dihabiskan">
                                                <i class="fa-solid fa-star fs-2xs"></i> FIFO PRIORITAS
                                            </span>
                                        @elseif($isThisFifoLocked)
                                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold bg-body-secondary text-body-secondary" title="Terkunci FIFO: Menunggu sisa kontainer kapal lama selesai">
                                                <i class="fa-solid fa-lock fs-2xs"></i> FIFO LOCKED
                                            </span>
                                        @endif
                                    </div>
                                    <span class="fs-2xs text-body-secondary fw-medium">{{ $depoName }} • Tier {{ $b['max_tier'] ?? 4 }} Stacking</span>
                                </div>
                            </div>
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold bg-{{ $colorName }}-50 text-{{ $colorName }}-700 border border-{{ $colorName }}-200 flex-shrink-0">
                                {{ $occupancyPct }}% Terisi
                            </span>
                        </div>

                        <p class="fs-xs text-body-secondary mt-2 lh-lg">{{ $b['desc'] }}</p>

                        <!-- Visual Slot x Row Seat Map Layout -->
                        @php
                            $smSlots = max(1, min(30, (int)($b['slots'] ?? 4)));
                            $smRows = max(1, min(30, (int)($b['rows'] ?? 6)));
                            $smMaxTier = max(1, (int)($b['max_tier'] ?? 4));
                            $smMap = is_array($b['slot_map'] ?? null) ? $b['slot_map'] : [];
                            $smUrl = route('super.container_yard_block', $b['key']);
                        @endphp
                        <div class="yard-slot-map-box mt-2">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2" style="font-size: 11px;">
                                <div class="d-flex align-items-center gap-3 text-body-secondary fw-semibold">
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="yard-slot-swatch is-occupied" aria-hidden="true"></span>
                                        Terisi
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="yard-slot-swatch is-empty" aria-hidden="true"></span>
                                        Kosong
                                    </span>
                                </div>
                                <span class="text-body-secondary font-monospace fw-semibold">
                                    {{ $smSlots }} Slot × {{ $smRows }} Row • 40ft+ = 2 Slot
                                </span>
                            </div>
                            <div class="yard-slot-map-scroll">
                                <div class="yard-slot-grid" style="grid-template-columns: repeat({{ $smSlots }}, minmax(38px, 1fr));">
                                    @for($smR = 1; $smR <= $smRows; $smR++)
                                        @for($smS = 1; $smS <= $smSlots; $smS++)
                                            @php
                                                $smKey = $smR . '_' . $smS;
                                                $smEntry = $smMap[$smKey] ?? null;
                                                $smCount = (int)($smEntry['count'] ?? 0);
                                                $smSpan = (int)($smEntry['span'] ?? 1);
                                                $smRanges = is_array($smEntry['ranges'] ?? null) ? implode(', ', $smEntry['ranges']) : '';
                                                $smOccupied = $smCount > 0;
                                                $smContainers = is_array($smEntry['containers'] ?? null) ? implode(', ', $smEntry['containers']) : '';
                                                $smSpanNote = ($smSpan >= 2 && $smRanges !== '') ? " • 2 Slot (Slot {$smRanges})" : '';
                                                $smTitle = $smOccupied
                                                    ? "Blok {$b['key']} • Row {$smR}, Slot {$smS}{$smSpanNote} — {$smCount}/{$smMaxTier} Tier ({$smContainers})"
                                                    : "Blok {$b['key']} • Row {$smR}, Slot {$smS} — Kosong (0/{$smMaxTier} Tier)";
                                            @endphp
                                            <a href="{{ $smUrl }}"
                                               title="{{ $smTitle }}"
                                               class="yard-slot-cell {{ $smOccupied ? 'is-occupied' : 'is-empty' }}">
                                                R{{ $smR }}S{{ $smS }}
                                            </a>
                                        @endfor
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <!-- Capacity & Shipment Plotting Row inside Full-Width Card -->
                        <div class="mt-3 d-grid bs-cols-1 gap-3">
                            <!-- Progress Bar & Capacity -->
                            <div class="p-3 bg-body-tertiary rounded-3 border-secondary-subtle d-flex flex-column justify-content-center">
                                <div class="d-flex justify-content-between fs-xs text-body-secondary mb-2 fw-medium">
                                    <span class="text-body-secondary">Utilisasi Kapasitas:</span>
                                    <span><strong class="text-body fw-bold">{{ $countInBlock }}</strong> / {{ $b['max_capacity'] }} Box</span>
                                </div>
                                <div class="w-100 bg-body-secondary rounded-pill h-2.5 overflow-hidden">
                                    <div class="bg-{{ $colorName }}-500 h-2.5 rounded-pill" style="width: {{ $occupancyPct }}%"></div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between fs-2xs text-body-secondary mt-2">
                                    <span>Kapasitas Lantai: <strong class="text-body fw-semibold">{{ $b['ground_capacity'] ?? ($b['slots'] * $b['rows']) }} box</strong></span>
                                    <span>Batas: <strong class="text-success fw-semibold">{{ $b['max_tier'] ?? 4 }} Tingkat (Tier)</strong></span>
                                </div>
                            </div>

                            <!-- 🚢 SHIPMENT PLOTTING BONGKARAN KAPAL SECTION -->
                            <div class="p-3 rounded-3 border {{ $activePlot ? 'border surface-soft-indigo border-primary-subtle' : 'border bg-body-tertiary border-secondary-subtle' }} d-flex flex-column justify-content-center">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-ship text-indigo"></i>
                                        <span>Plot Bongkaran Kapal</span>
                                    </span>
                                    @if($activePlot)
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-emerald text-success">
                                                <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                                                Bongkaran Baru
                                            </span>
                                            <button type="button" 
                                                    onclick="openShipmentPlotModal({{ json_encode($b) }})" 
                                                    class="fs-2xs text-indigo fw-bold cursor-pointer"
                                                    title="Ubah data kapal / voyage / jadwal bongkaran">
                                                <i class="fa-solid fa-pen-to-square fs-2xs"></i> Ubah
                                            </button>
                                            <span class="text-light fs-2xs">|</span>
                                            <button type="button" 
                                                    onclick='openDeletePlotModal(@json($activePlot), "{{ $b["key"] }}")' 
                                                    class="fs-2xs text-danger fw-bold cursor-pointer"
                                                    title="Hapus alokasi plot kapal jika tidak jadi bongkaran">
                                                <i class="fa-solid fa-trash-can fs-2xs"></i> Hapus
                                            </button>
                                        </div>
                                    @else
                                        <span class="fs-2xs text-body-secondary fw-medium">Belum Diplot</span>
                                    @endif
                                </div>

                                @if($activePlot)
                                    <div class="bs-stack-1">
                                        <div class="d-flex align-items-center justify-content-between fs-xs gap-2">
                                            <span class="fw-bold text-body text-truncate" title="{{ $activePlot->vessel_name }}">
                                                {{ $activePlot->vessel_name }}
                                            </span>
                                            <span class="font-monospace fs-2xs text-indigo fw-semibold flex-shrink-0">
                                                {{ $activePlot->voyage_number }}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                                            <span>Bongkaran: {{ $activePlot->discharge_date ? \Carbon\Carbon::parse($activePlot->discharge_date)->format('d M Y') : '-' }}</span>
                                            <span class="fw-medium text-body-secondary">{{ $activePlot->assigned_slots }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="fs-2xs text-body-secondary fst-italic d-flex align-items-center justify-content-between">
                                        <span>Blok siap menerima alokasi baru</span>
                                        <button type="button" 
                                                onclick="openShipmentPlotModal({{ json_encode($b) }})" 
                                                class="text-indigo fw-semibold fs-2xs cursor-pointer">
                                            + Plot Kapal
                                        </button>
                                    </div>
                                @endif

                                @if($hasOldPlotAlert)
                                    <div class="mt-2 pt-2 border-top border-primary-subtle fs-2xs text-warning d-flex align-items-center gap-1">
                                        <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                        <span>Ada sisa kargo bongkaran sebelumnya. Hindari menumpuk kargo baru di slot lama.</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Card Action Footer -->
                    <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                        <a href="{{ route('super.container_yard_block', $b['key']) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-{{ $colorName }}-50 text-{{ $colorName }}-700 border border-{{ $colorName }}-200 fs-xs fw-bold cursor-pointer">
                            <span>Detail & 4-Tier Matrix</span>
                            <i class="fa-solid fa-arrow-right fs-2xs"></i>
                        </a>

                        <div class="d-flex align-items-center gap-2">
                            <!-- Quick Setting Modal Trigger -->
                            <button type="button" 
                                    onclick="openBlockSettingsModal({{ json_encode($b) }})"
                                    class="p-2 text-body-secondary rounded-3 cursor-pointer" 
                                    title="Atur Dimensi & Kapasitas Blok {{ $b['code'] }}">
                                <i class="fa-solid fa-sliders fs-xs"></i>
                            </button>

                            <!-- Quick Plot Shipment Trigger -->
                            <button type="button" 
                                    onclick="openShipmentPlotModal({{ json_encode($b) }})"
                                    class="p-2 text-indigo rounded-3 cursor-pointer" 
                                    title="Plotting Bongkaran Kapal untuk {{ $b['code'] }}">
                                <i class="fa-solid fa-ship fs-xs"></i>
                            </button>

                            <!-- Quick FIFO Setting Trigger -->
                            <button type="button" 
                                    onclick="openFifoSettingsModal({{ json_encode($b) }})"
                                    class="p-2 text-success rounded-3 cursor-pointer" 
                                    title="Setelan Aturan FIFO {{ $b['code'] }}">
                                <i class="fa-solid fa-gear fs-xs"></i>
                            </button>

                            <a href="{{ $b['route_link'] }}" target="_blank" class="p-2 text-body-secondary rounded-3 cursor-pointer" title="Buka Denah Visual 2D">
                                <i class="fa-solid fa-arrow-up-right-from-square fs-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 5. Real-Time Yard Positions Table with Search, Filter & Pagination -->
    <div class="bg-body rounded-4 shadow-sm border-secondary-subtle overflow-hidden">
        
        <!-- Table Header & Tab Bar -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex align-items-center justify-content-between bg-body">
            <div class="d-flex align-items-center gap-3 -mb-px">
                <button type="button" class="pb-3 px-1 border-b-2 border-warning-subtle fw-bold fs-sm text-warning d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-border-all fs-xs"></i>
                    <span>Daftar Penempatan Aktif Seluruh Kontainer di Yard</span>
                    <span id="dt-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-semibold font-monospace">
                        {{ $placedYardContainers->count() }}
                    </span>
                </button>
            </div>
            <div class="fs-xs text-body-secondary d-flex align-items-center gap-2 pb-3">
                <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                <span>Realtime Stacking Monitor (Tier 1 s/d Tier 4)</span>
            </div>
        </div>

        <!-- Search & Advanced Filter Toolbar -->
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle bs-stack-3">
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                
                <!-- Search Input with Magnifier Icon -->
                <div class="bs-lg-col-span-2 position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="dt-search-input" 
                           oninput="dtEngineYard.onSearchInput(this.value)"
                           placeholder="Cari No Kontainer, Blok, Slot, Row, Kapal..." 
                           class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400 shadow-sm">
                    <button type="button" 
                            id="dt-search-clear" 
                            onclick="dtEngineYard.clearSearch()" 
                            class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                        <i class="fa-solid fa-circle-xmark fs-xs"></i>
                    </button>
                </div>

                <!-- Filter Depo (Depo A / Depo B) -->
                <div>
                    <select id="dt-filter-depo" onchange="dtEngineYard.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Depo (A & B)</option>
                        <option value="Depo A">Depo A (Blok A-E)</option>
                        <option value="Depo B">Depo B (Blok F-J)</option>
                    </select>
                </div>

                <!-- Filter Blok -->
                <div>
                    <select id="dt-filter-block" onchange="dtEngineYard.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Blok (A - J)</option>
                        @foreach($blocksList as $b)
                            <option value="{{ $b['code'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Customer -->
                <div>
                    <select id="dt-filter-customer" onchange="dtEngineYard.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Customer</option>
                        @foreach($customersList as $cust)
                            <option value="{{ $cust }}">{{ $cust }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Filter Button -->
                <div>
                    <button type="button" 
                            onclick="dtEngineYard.resetFilters()" 
                            class="w-100 px-3 py-2 bg-body text-body-secondary border-secondary-subtle rounded-3 fs-sm fw-medium shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-arrow-rotate-left fs-xs"></i>
                        <span>Reset Filter</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- DataTable Container -->
        <div class="table-responsive">
            <table class="w-100 text-start border-collapse min-w-[900px] text-nowrap">
                <thead>
                    <tr class="border-bottom border-secondary-subtle bg-body-tertiary fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 ps-3 pe-3">No</th>
                        <th class="px-3 py-3 cursor-pointer user-select-none" onclick="dtEngineYard.sortBy('container_number')">
                            <div class="d-flex align-items-center gap-2">
                                <span>No Kontainer</span>
                                <i class="fa-solid fa-sort fs-2xs text-body-secondary"></i>
                            </div>
                        </th>
                        <th class="px-3 py-3">Ukuran / Tipe</th>
                        <th class="px-3 py-3">Depo & Blok</th>
                        <th class="px-3 py-3">Slot / Row / Tier</th>
                        <th class="px-3 py-3">Customer</th>
                        <th class="px-3 py-3">Plot Bongkaran Kapal</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3">Waktu Masuk</th>
                        <th class="py-3 ps-3 pe-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dt-table-body" class="bs-divide-y fs-sm">
                    <!-- Populated via JavaScript dtEngineYard -->
                </tbody>
            </table>
        </div>

        <!-- DataTable Footer & Pagination -->
        <div class="p-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
            <div id="dt-info-text">
                Menampilkan 0 s/d 0 dari 0 kontainer
            </div>
            <div id="dt-pagination" class="d-flex align-items-center gap-1">
                <!-- Pagination buttons generated dynamically -->
            </div>
        </div>

    </div>
    <!-- End Tab 1: Denah Yard, Blok Capacity & Matrix Tier 4 -->

    <!-- ======================================================== -->
    <!-- TAB 2: RECORD PLOT BONGKARAN KAPAL TIAP BLOK             -->
    <!-- ======================================================== -->
    <div x-show="activeTab === 'plots'" class="bs-stack-4" style="display: none;">
        
        <!-- Plot KPI Overview Cards -->
        @php
            $totalPlots = count($allPlots ?? []);
            $activePlotsCount = collect($allPlots ?? [])->where('plot_status', 'Active')->count();
            $planningPlotsCount = collect($allPlots ?? [])->where('plot_status', 'Planning')->count();
            $completedPlotsCount = collect($allPlots ?? [])->where('plot_status', 'Completed')->count();
        @endphp
        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
            <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Total Plot Kapal</span>
                    <span class="fs-3 fw-bold text-body mt-1 d-block">{{ $totalPlots }}</span>
                    <span class="fs-2xs text-body-secondary mt-1 d-block">Seluruh riwayat record</span>
                </div>
                <div class="w-11 h-11 rounded-3 surface-soft-indigo border-primary-subtle text-indigo d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>

            <div class="bg-body p-3 rounded-4 border-success-subtle shadow-sm d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-success text-uppercase d-block">Bongkaran Aktif</span>
                    <span class="fs-3 fw-bold text-success mt-1 d-block">{{ $activePlotsCount }}</span>
                    <span class="fs-2xs text-success mt-1 d-block">Sedang berjalan di lapangan</span>
                </div>
                <div class="w-11 h-11 rounded-3 surface-soft-emerald border-success-subtle text-success d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                    <i class="fa-solid fa-circle-play"></i>
                </div>
            </div>

            <div class="bg-body p-3 rounded-4 border-warning-subtle shadow-sm d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-warning text-uppercase d-block">Rencana Sandar</span>
                    <span class="fs-3 fw-bold text-warning mt-1 d-block">{{ $planningPlotsCount }}</span>
                    <span class="fs-2xs text-warning mt-1 d-block">Waiting / Planning ETA</span>
                </div>
                <div class="w-11 h-11 rounded-3 surface-soft-amber border-warning-subtle text-warning d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>

            <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Selesai Bongkar</span>
                    <span class="fs-3 fw-bold text-body-secondary mt-1 d-block">{{ $completedPlotsCount }}</span>
                    <span class="fs-2xs text-body-secondary mt-1 d-block">Arsip muatan tuntas</span>
                </div>
                <div class="w-11 h-11 rounded-3 bg-body-tertiary border-secondary-subtle text-body-secondary d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
        </div>

        <!-- Plot Filter & Action Bar Card -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm bs-stack-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                <div>
                    <h2 class="fs-5 fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-clipboard-list text-indigo"></i>
                        <span>Daftar Record Plotting Bongkaran Kapal Tiap Blok</span>
                    </h2>
                    <p class="fs-xs text-body-secondary mt-1">
                        Kelola data segregasi shipment kapal sandar, pantau kuota TEUs, ubah status, serta cegah tumpukan kontainer lama.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <button type="button" 
                            onclick="openCreatePlotModal()"
                            class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>+ Tambah Plot Kapal Baru</span>
                    </button>
                </div>
            </div>

            <!-- Controls: Search & Filters -->
            <div class="d-grid bs-cols-1 bs-sm-cols-12 gap-3 pt-3 border-top border-secondary-subtle">
                <!-- Search Input -->
                <div class="bs-sm-col-span-5 position-relative">
                    <input autocomplete="off" type="text" 
                           x-model="plotSearch" 
                           placeholder="Cari nama kapal, nomor voyage, nomor B/L, blok..." 
                           class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border-secondary-subtle rounded-3 fs-xs text-body shadow-sm">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <button type="button" 
                            x-show="plotSearch" 
                            @click="plotSearch = ''" 
                            class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary">
                        <i class="fa-solid fa-xmark fs-xs"></i>
                    </button>
                </div>

                <!-- Filter Blok -->
                <div class="bs-sm-col-span-4 position-relative">
                    <select x-model="plotFilterBlock" class="w-100 px-3 py-2 bg-body-tertiary border-secondary-subtle rounded-3 fs-xs fw-semibold text-body shadow-sm cursor-pointer">
                        <option value="all">🏢 Semua Blok Depo (A s/d J)</option>
                        @foreach($allBlocks as $blk)
                            <option value="{{ $blk['key'] }}">Blok {{ $blk['key'] }} ({{ $blk['yard_name'] ?? ($blk['key'] <= 'E' ? 'Depo A' : 'Depo B') }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div class="bs-sm-col-span-3 position-relative">
                    <select x-model="plotFilterStatus" class="w-100 px-3 py-2 bg-body-tertiary border-secondary-subtle rounded-3 fs-xs fw-semibold text-body shadow-sm cursor-pointer">
                        <option value="all">⚡ Semua Status Plot</option>
                        <option value="Active">🟢 Active (Bongkaran Berlangsung)</option>
                        <option value="Planning">🟡 Planning (Rencana Sandar)</option>
                        <option value="Completed">⚪ Completed (Selesai Bongkar)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table Card of Plots -->
        <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="w-100 text-start fs-xs border-collapse text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle text-body-secondary fw-bold text-uppercase fs-2xs">
                            <th class="py-3 px-3">Blok & Lokasi</th>
                            <th class="py-3 px-3">Vessel / Nama Kapal</th>
                            <th class="py-3 px-3">Voyage & B/L</th>
                            <th class="py-3 px-3">Tgl Bongkaran</th>
                            <th class="py-3 px-3">Alokasi Slot</th>
                            <th class="py-3 px-3">Realisasi Kuota</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3">Catatan Operasional</th>
                            <th class="py-3 px-3 text-center">Aksi (CRUD)</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @forelse($allPlots as $plot)
                            @php
                                $blkKey = $plot->block ? $plot->block->block_code : '-';
                                $isDepoA = $blkKey <= 'E' && $blkKey >= 'A';
                                $depoLabel = $isDepoA ? 'Depo A' : 'Depo B';
                                $badgeColor = $isDepoA ? 'amber' : 'blue';
                                
                                $pct = $plot->target_teus > 0 ? min(100, round(($plot->current_teus / $plot->target_teus) * 100)) : 0;
                                
                                $searchString = strtolower(($plot->vessel_name ?? '') . ' ' . ($plot->voyage_number ?? '') . ' ' . ($plot->shipment_number ?? '') . ' Blok ' . $blkKey . ' ' . ($plot->notes ?? ''));
                            @endphp
                            <tr class=""
                                x-show="(plotFilterBlock === 'all' || plotFilterBlock === '{{ $blkKey }}') && (plotFilterStatus === 'all' || plotFilterStatus === '{{ $plot->plot_status }}') && (plotSearch === '' || '{{ $searchString }}'.includes(plotSearch.toLowerCase()))">
                                
                                <!-- Blok & Lokasi -->
                                <td class="py-3 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('super.container_yard_block', $blkKey) }}" class="w-8 h-8 rounded-3 bg-{{ $badgeColor }}-100 text-{{ $badgeColor }}-800 fw-bold d-flex align-items-center justify-content-center fs-xs border border-{{ $badgeColor }}-300" title="Buka Detail Blok {{ $blkKey }}">
                                            {{ $blkKey }}
                                        </a>
                                        <div>
                                            <a href="{{ route('super.container_yard_block', $blkKey) }}" class="fw-bold text-body d-block">
                                                Blok {{ $blkKey }}
                                            </a>
                                            <span class="fs-2xs text-body-secondary fw-medium">{{ $depoLabel }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Vessel -->
                                <td class="py-3 px-3 fw-semibold text-body">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="w-7 h-7 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center flex-shrink-0">
                                            <i class="fa-solid fa-ship fs-xs"></i>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-body d-block">{{ $plot->vessel_name }}</span>
                                            @if($plot->vessel)
                                                <span class="fs-2xs text-indigo fw-medium">Master Vessel Terverifikasi</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Voyage & B/L -->
                                <td class="py-3 px-3 font-monospace fs-2xs">
                                    <div class="text-body fw-semibold">{{ $plot->voyage_number ?: '-' }}</div>
                                    <div class="text-body-secondary fs-2xs">{{ $plot->shipment_number ?: '-' }}</div>
                                </td>

                                <!-- Tgl Bongkaran -->
                                <td class="py-3 px-3 text-nowrap">
                                    <div class="fw-semibold text-body">
                                        {{ $plot->discharge_date ? \Carbon\Carbon::parse($plot->discharge_date)->translatedFormat('d M Y') : '-' }}
                                    </div>
                                    <div class="fs-2xs text-body-secondary">
                                        {{ $plot->discharge_date ? \Carbon\Carbon::parse($plot->discharge_date)->diffForHumans() : '' }}
                                    </div>
                                </td>

                                <!-- Alokasi Slot -->
                                <td class="py-3 px-3">
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body border-secondary-subtle">
                                        {{ $plot->assigned_slots ?: 'Semua Slot' }}
                                    </span>
                                </td>

                                <!-- Realisasi Kuota -->
                                <td class="py-3 px-3 min-w-[140px]">
                                    <div class="d-flex align-items-center justify-content-between fs-2xs fw-bold mb-1">
                                        <span class="font-monospace text-body">{{ $plot->current_teus }} / {{ $plot->target_teus }} Box</span>
                                        <span class="text-indigo">{{ $pct }}%</span>
                                    </div>
                                    <div class="w-100 bg-body-tertiary rounded-pill h-1.5 overflow-hidden">
                                        <div class="btn-indigo h-1.5 rounded-pill" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td class="py-3 px-3 text-center text-nowrap">
                                    @if($plot->plot_status === 'Active')
                                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border-success-subtle">
                                            <span class="position-relative d-flex h-2 w-2">
                                                <span class="animate-ping position-absolute d-inline-flex h-100 w-100 rounded-pill bg-emerald-400 opacity-75"></span>
                                                <span class="position-relative d-inline-flex rounded-pill h-2 w-2 bg-success text-white"></span>
                                            </span>
                                            <span>Active</span>
                                        </span>
                                    @elseif($plot->plot_status === 'Planning')
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                                            <i class="fa-solid fa-clock fs-2xs"></i>
                                            <span>Planning</span>
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary border-secondary-subtle">
                                            <i class="fa-solid fa-check fs-2xs"></i>
                                            <span>Completed</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- Catatan Operasional -->
                                <td class="py-3 px-3 text-body-secondary fs-2xs max-w-xs text-truncate" title="{{ $plot->notes }}">
                                    {{ $plot->notes ?: '-' }}
                                </td>

                                <!-- Actions (CRUD) -->
                                <td class="py-3 px-3 text-center text-nowrap">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <!-- Quick Status Switch Form -->
                                        <form action="{{ route('super.container_yard_plot_status', $plot->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $plot->plot_status === 'Active' ? 'Completed' : 'Active' }}">
                                            <button type="submit" 
                                                    title="{{ $plot->plot_status === 'Active' ? 'Tandai Selesai (Completed)' : 'Set Jadi Active' }}"
                                                    class="w-7 h-7 rounded-3 {{ $plot->plot_status === 'Active' ? 'bg-body-tertiary text-body-secondary' : 'surface-soft-emerald text-success' }} d-flex align-items-center justify-content-center fs-xs cursor-pointer">
                                                <i class="fa-solid {{ $plot->plot_status === 'Active' ? 'fa-check' : 'fa-play' }}"></i>
                                            </button>
                                        </form>

                                        <!-- Edit Button -->
                                        <button type="button" 
                                                onclick='openEditPlotModal(@json($plot))'
                                                title="Edit Plot Kapal"
                                                class="w-7 h-7 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-xs cursor-pointer">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button" 
                                                onclick='openDeletePlotModal(@json($plot))'
                                                title="Hapus Plot"
                                                class="w-7 h-7 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-xs cursor-pointer">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-3 text-center text-body-secondary">
                                    <div class="max-w-xs mx-auto">
                                        <i class="fa-solid fa-ship fs-1 mb-3 text-light"></i>
                                        <h4 class="fs-sm fw-bold text-body-secondary">Belum Ada Record Plot Kapal</h4>
                                        <p class="fs-xs text-body-secondary mt-1">Gunakan tombol "+ Tambah Plot Kapal Baru" untuk membuat alokasi bongkaran pertama.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Counter Info -->
            <div class="p-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <div>
                    Menampilkan total <strong>{{ count($allPlots ?? []) }}</strong> record alokasi kapal di seluruh blok lapangan.
                </div>
                <div class="fs-2xs text-body-secondary">
                    Sistem segregasi otomatis mengelompokkan bongkaran untuk evaluasi FIFO penarikan kontainer.
                </div>
            </div>
        </div>

    </div>
    <!-- End Tab 2: Record Plot Bongkaran Kapal Tiap Blok -->

    <!-- ======================================================== -->
    <!-- TAB 3: SETELAN & ATURAN FIFO TIAP BLOK                   -->
    <!-- ======================================================== -->
    <div x-show="activeTab === 'fifo'" class="bs-stack-4" style="display: none;">
        
        <!-- FIFO Operational Concept & Policy Banner -->
        <div class="rounded-4 p-3 border-success-subtle shadow-sm">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="w-12 h-12 rounded-4 bg-success text-white d-flex align-items-center justify-content-center fw-bold fs-4 shadow-sm flex-shrink-0">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="fs-xs fw-bold text-uppercase bg-success text-white px-2 py-1 rounded-pill">SOP FIFO Yard Depo</span>
                            <span class="fs-sm fw-bold text-body">Konfigurasi Aturan First-In First-Out per Blok Lapangan</span>
                        </div>
                        <p class="fs-xs text-body-secondary lh-lg max-w-3xl">
                            Aturan FIFO memastikan tumpukan kontainer empty dari kapal lama wajib dikeluarkan terlebih dahulu sebelum kontainer dari kapal baru dibuka. Anda dapat mengaktifkan/menonaktifkan FIFO per blok, menentukan mode aturan, prioritas antrean (Level 1 s/d 5), strictness (STRICT / WARNING), dan batas toleransi sisa kontainer.
                        </p>
                    </div>
                </div>
                
                <!-- Active FIFO Quick Stats -->
                <div class="d-flex align-items-center gap-3 flex-shrink-0 bg-body p-3 rounded-3 border-success-subtle">
                    <div class="text-center px-2">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold text-uppercase">FIFO Aktif</span>
                        <strong class="fs-6 fw-bold text-success">{{ collect($blockData)->where('is_fifo_active', true)->count() }} / 10</strong>
                    </div>
                    <div class="h-8 w-px bg-emerald-200"></div>
                    <div class="text-center px-2">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold text-uppercase">Mode STRICT</span>
                        <strong class="fs-6 fw-bold text-danger">{{ collect($blockData)->where('fifo_strictness', 'STRICT')->count() }} Blok</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Block FIFO Settings Table Card -->
        <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
            <div class="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 bg-body-tertiary">
                <div>
                    <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-layer-group text-success"></i>
                        <span>Tabel Setelan FIFO & Parameter Operasional Blok A s/d Blok J</span>
                    </h3>
                    <p class="fs-xs text-body-secondary mt-1">
                        Klik toggle untuk aktivasi cepat atau klik "Atur FIFO" untuk menyesuaikan prioritas antrean, mode aturan, strictness, toleransi buffer, dan SOP.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('super.container_yard_fifo_reset_defaults') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin me-reset semua aturan FIFO seluruh blok ke setelan default SOP Depo CSS?')">
                        @csrf
                        <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle shadow-sm cursor-pointer" title="Reset semua setelan FIFO ke standar SOP">
                            <i class="fa-solid fa-rotate-left text-body-secondary fs-2xs"></i>
                            <span>Reset ke SOP Standar</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="w-100 text-start fs-xs border-collapse text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle text-body-secondary fw-bold text-uppercase fs-2xs">
                            <th class="py-3 px-3">Blok & Depo</th>
                            <th class="py-3 px-3 text-center">Status FIFO</th>
                            <th class="py-3 px-3">Mode Aturan FIFO</th>
                            <th class="py-3 px-3 text-center">Tingkat Prioritas</th>
                            <th class="py-3 px-3 text-center">Strictness (Ketat)</th>
                            <th class="py-3 px-3 text-center">Buffer Toleransi</th>
                            <th class="py-3 px-3">Plot Kapal Aktif</th>
                            <th class="py-3 px-3">Catatan SOP Blok</th>
                            <th class="py-3 px-3 text-center">Aksi Setelan</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @foreach($blockData as $b)
                            @php
                                $isDepoA = $b['key'] <= 'E';
                                $depoLabel = $isDepoA ? 'Depo A' : 'Depo B';
                                $colorName = $isDepoA ? 'amber' : 'blue';
                                $isActive = (bool)($b['is_fifo_active'] ?? true);
                                $strictness = $b['fifo_strictness'] ?? 'STRICT';
                                $priority = $b['fifo_priority_level'] ?? 1;
                                $mode = $b['fifo_rule_mode'] ?? 'DISCHARGE_DATE';
                                $buffer = $b['fifo_buffer_tolerance'] ?? 0;
                            @endphp
                            <tr class="">
                                <!-- Blok & Depo -->
                                <td class="py-3 px-3 text-nowrap">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="w-9 h-9 rounded-3 bg-{{ $colorName }}-100 text-{{ $colorName }}-800 fw-bold d-flex align-items-center justify-content-center fs-sm border border-{{ $colorName }}-300 shadow-sm">
                                            {{ $b['key'] }}
                                        </div>
                                        <div>
                                            <a href="{{ route('super.container_yard_block', $b['key']) }}" class="fw-bold text-body d-block">
                                                {{ $b['name'] }}
                                            </a>
                                            <span class="fs-2xs text-body-secondary fw-medium">{{ $depoLabel }} • {{ $b['category_type'] }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Status FIFO Toggle -->
                                <td class="py-3 px-3 text-center text-nowrap">
                                    <form action="{{ route('super.container_yard_block_fifo_toggle', $b['id'] ?? $b['key']) }}" method="POST" class="d-inline-flex align-items-center">
                                        @csrf
                                        <button type="submit" 
                                                title="{{ $isActive ? 'Klik untuk nonaktifkan FIFO' : 'Klik untuk aktifkan FIFO' }}"
                                                class="position-relative d-inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-pill border border-2 border-transparent {{ $isActive ? 'bg-success text-white' : 'bg-body-secondary' }}">
                                            <span class="pe-none d-inline-block h-5 w-5 rounded-pill bg-body shadow-sm {{ $isActive ? '' : '' }}"></span>
                                        </button>
                                    </form>
                                    <div class="fs-2xs fw-bold mt-1 {{ $isActive ? 'text-success' : 'text-body-secondary' }}">
                                        {{ $isActive ? 'AKTIF' : 'NONAKTIF' }}
                                    </div>
                                </td>

                                <!-- Mode Aturan FIFO -->
                                <td class="py-3 px-3 text-nowrap">
                                    @if($mode === 'DISCHARGE_DATE' || $mode === 'STRICT_FIFO')
                                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-indigo text-indigo border-primary-subtle" title="Berdasarkan Tanggal Bongkaran Kapal Terlama">
                                            <i class="fa-solid fa-ship fs-2xs"></i>
                                            <span>Strict FIFO Kapal (Bongkaran)</span>
                                        </span>
                                    @elseif($mode === 'MANUAL_PRIORITY')
                                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-indigo text-indigo border-primary-subtle" title="Sesuai Urutan Level Prioritas Blok">
                                            <i class="fa-solid fa-arrow-down-1-9 fs-2xs"></i>
                                            <span>Manual Priority Level</span>
                                        </span>
                                    @elseif($mode === 'RECEIVING_DATE' || $mode === 'HYBRID_TIER_FIFO')
                                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-amber text-warning border-warning-subtle" title="Hybrid Urutan Tier / Tanggal Gate-in Depo">
                                            <i class="fa-solid fa-cubes-stacked fs-2xs"></i>
                                            <span>Hybrid Tier / Gate-In</span>
                                        </span>
                                    @elseif($mode === 'RESERVATION_FIFO')
                                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-rose text-danger border border-pink-200" title="Alokasi Booking / Booking Khusus Customer">
                                            <i class="fa-solid fa-bookmark fs-2xs"></i>
                                            <span>Customer Booking</span>
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-cyan text-primary border-info-subtle" title="Perputaran Merata Antar Blok">
                                            <i class="fa-solid fa-arrows-rotate fs-2xs"></i>
                                            <span>Balanced Turnover</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- Tingkat Prioritas -->
                                <td class="py-3 px-3 text-center text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fw-bold font-monospace fs-xs {{ $priority == 1 ? 'surface-soft-amber text-warning border-warning-subtle' : 'bg-body-tertiary text-body border-secondary-subtle' }}">
                                        <i class="fa-solid fa-star fs-2xs text-warning"></i>
                                        <span>Level {{ $priority }}</span>
                                    </div>
                                    <span class="fs-2xs text-body-secondary d-block mt-1">
                                        {{ $priority == 1 ? 'Paling Utama' : ($priority <= 3 ? 'Sedang' : 'Normal') }}
                                    </span>
                                </td>

                                <!-- Strictness -->
                                <td class="py-3 px-3 text-center text-nowrap">
                                    @if($strictness === 'STRICT')
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-rose text-danger border-danger-subtle">
                                            <i class="fa-solid fa-shield-halved fs-2xs"></i>
                                            <span>STRICT LOCK</span>
                                        </span>
                                        <span class="fs-2xs text-danger d-block mt-1">Blokir Pengambilan</span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-amber text-warning border-warning-subtle">
                                            <i class="fa-solid fa-triangle-exclamation fs-2xs"></i>
                                            <span>WARNING ONLY</span>
                                        </span>
                                        <span class="fs-2xs text-warning d-block mt-1">Peringatan Alert</span>
                                    @endif
                                </td>

                                <!-- Buffer Toleransi -->
                                <td class="py-3 px-3 text-center text-nowrap font-monospace fw-bold text-body">
                                    <span class="px-2 py-1 bg-body-tertiary rounded-2 border-secondary-subtle fs-xs">
                                        {{ $buffer }} Box
                                    </span>
                                </td>

                                <!-- Plot Kapal Aktif -->
                                <td class="py-3 px-3 text-nowrap">
                                    @if(!empty($b['active_plot']))
                                        <div class="fw-bold text-body d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-ship text-indigo fs-2xs"></i>
                                            <span>{{ $b['active_plot']->vessel_name }}</span>
                                        </div>
                                        <div class="fs-2xs text-body-secondary">
                                            Bongkaran: {{ $b['active_plot']->discharge_date ? \Carbon\Carbon::parse($b['active_plot']->discharge_date)->translatedFormat('d M Y') : '-' }}
                                        </div>
                                    @else
                                        <span class="text-body-secondary fst-italic fs-2xs">- Belum ada plot kapal -</span>
                                    @endif
                                </td>

                                <!-- Catatan SOP -->
                                <td class="py-3 px-3 fs-2xs text-body-secondary max-w-xs text-truncate" title="{{ $b['fifo_notes'] ?? '' }}">
                                    {{ $b['fifo_notes'] ?: 'Standar operasional FIFO lapangan' }}
                                </td>

                                <!-- Actions -->
                                <td class="py-3 px-3 text-center text-nowrap">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <button type="button" 
                                                onclick='openFifoSettingsModal(@json($b))'
                                                class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-success surface-soft-emerald border-success-subtle cursor-pointer">
                                            <i class="fa-solid fa-sliders fs-xs"></i>
                                            <span>Atur FIFO</span>
                                        </button>
                                        <a href="{{ route('super.container_yard_block', $b['key']) }}" 
                                           class="d-inline-flex align-items-center gap-1 px-2 py-2 rounded-3 fs-xs fw-semibold text-body-secondary border-secondary-subtle"
                                           title="Buka Denah Blok">
                                            <i class="fa-solid fa-arrow-up-right-from-square fs-2xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Setelan Kapal yang Di-FIFO-kan Tiap Blok -->
        <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 bg-body-tertiary">
                <div>
                    <h4 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-ship text-indigo"></i>
                        <span>Setelan Kapal yang Di-FIFO-kan Tiap Blok</span>
                    </h4>
                    <p class="fs-2xs text-body-secondary mt-1">
                        Daftar kapal per blok dari tabel <code class="px-1 py-1 bg-body-tertiary rounded-2 fs-2xs">container_block_fifo_vessels</code>. Urutan FIFO terkecil diprioritaskan keluar terlebih dahulu.
                    </p>
                </div>
                <button type="button"
                        onclick="openFifoVesselModal()"
                        class="d-inline-flex align-items-center gap-2 px-3 py-2 btn-indigo text-white fw-semibold rounded-3 fs-xs shadow-sm cursor-pointer flex-shrink-0">
                    <i class="fa-solid fa-plus fs-2xs"></i>
                    <span>Tambah Kapal FIFO</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="w-100 text-start border-collapse text-nowrap">
                    <thead>
                        <tr class="border-bottom border-secondary-subtle text-body-secondary fs-2xs fw-bold text-uppercase bg-body-tertiary">
                            <th class="py-3 px-3 w-12 text-center">No</th>
                            <th class="py-3 px-3 text-nowrap">Blok Yard</th>
                            <th class="py-3 px-3 text-nowrap">Nama Kapal</th>
                            <th class="py-3 px-3 text-nowrap">Voyage</th>
                            <th class="py-3 px-3 text-nowrap text-center">Tgl Bongkaran</th>
                            <th class="py-3 px-3 text-nowrap text-center">Urutan FIFO</th>
                            <th class="py-3 px-3 text-nowrap text-center">Strictness</th>
                            <th class="py-3 px-3 text-nowrap text-center">Status</th>
                            <th class="py-3 px-3">Catatan</th>
                            <th class="py-3 px-3 text-center text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y fs-xs">
                        @forelse($fifoVessels ?? [] as $idx => $fv)
                            <tr class=" {{ $fv->is_active ? '' : 'opacity-60 bg-body-tertiary' }}">
                                <td class="py-3 px-3 text-center font-monospace text-body-secondary">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3 text-nowrap">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="w-7 h-7 rounded-3 surface-soft-amber text-warning fw-bold d-flex align-items-center justify-content-center fs-xs border-warning-subtle">
                                            {{ $fv->block->block_code ?? '-' }}
                                        </span>
                                        <div>
                                            <div class="fw-bold text-body">{{ $fv->block->name ?? 'Blok -' }}</div>
                                            <div class="fs-2xs text-body-secondary">{{ $fv->block->yard->name ?? 'Depo' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-nowrap fw-bold text-body">
                                    <i class="fa-solid fa-ship text-indigo me-2 fs-2xs"></i>
                                    {{ $fv->vessel_name }}
                                </td>
                                <td class="py-3 px-3 text-nowrap font-monospace text-body-secondary">
                                    {{ $fv->voyage_number ?: '-' }}
                                </td>
                                <td class="py-3 px-3 text-nowrap text-center text-body-secondary">
                                    {{ $fv->discharge_date ? \Carbon\Carbon::parse($fv->discharge_date)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-3 px-3 text-nowrap text-center">
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 font-monospace fw-bold fs-xs {{ $fv->fifo_order == 1 ? 'surface-soft-amber text-warning border-warning-subtle' : 'bg-body-tertiary text-body-secondary border-secondary-subtle' }}">
                                        #{{ $fv->fifo_order }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-nowrap text-center">
                                    @if(($fv->strictness ?? 'STRICT') === 'STRICT')
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-rose text-danger border-danger-subtle">
                                            STRICT
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-amber text-warning border-warning-subtle">
                                            WARNING
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-nowrap text-center">
                                    <form action="{{ route('super.container_yard_fifo_vessel_toggle', $fv->container_block_fifo_vessel_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-2 py-1 rounded-pill fs-2xs fw-bold border cursor-pointer {{ $fv->is_active ? 'border surface-soft-emerald text-success border-success-subtle' : 'border bg-body-tertiary text-body-secondary border-secondary-subtle' }}">
                                            {{ $fv->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 px-3 fs-2xs text-body-secondary max-w-xs text-truncate" title="{{ $fv->notes ?? '' }}">
                                    {{ $fv->notes ?: '-' }}
                                </td>
                                <td class="py-3 px-3 text-nowrap text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        @php
                                            $fvPayload = [
                                                'id' => $fv->container_block_fifo_vessel_id,
                                                'container_block_id' => $fv->container_block_id,
                                                'vessel_name' => $fv->vessel_name,
                                                'voyage_number' => $fv->voyage_number ?? '',
                                                'discharge_date' => $fv->discharge_date ? \Carbon\Carbon::parse($fv->discharge_date)->format('Y-m-d') : '',
                                                'fifo_order' => (int)$fv->fifo_order,
                                                'strictness' => $fv->strictness ?? 'STRICT',
                                                'is_active' => (bool)$fv->is_active,
                                                'notes' => $fv->notes ?? '',
                                            ];
                                        @endphp
                                        <button type="button"
                                                onclick='openFifoVesselModal(@json($fvPayload))'
                                                class="px-2 py-1 rounded-3 fs-2xs fw-bold text-indigo surface-soft-indigo border-primary-subtle cursor-pointer"
                                                title="Edit Setelan Kapal FIFO">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('super.container_yard_fifo_vessel_destroy', $fv->container_block_fifo_vessel_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus setelan kapal FIFO {{ addslashes($fv->vessel_name) }}?')">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2 py-1 rounded-3 fs-2xs fw-bold text-danger surface-soft-rose border-danger-subtle cursor-pointer"
                                                    title="Hapus Setelan Kapal FIFO">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-3 text-center text-body-secondary">
                                    <div class="d-flex flex-column align-items-center gap-2">
                                        <i class="fa-solid fa-ship fs-3 text-light"></i>
                                        <span class="fs-xs fw-medium text-body-secondary">Belum ada setelan kapal yang di-FIFO-kan per blok.</span>
                                        <span class="fs-2xs text-body-secondary">Klik tombol "Tambah Kapal FIFO" untuk menentukan kapal dan urutan prioritas tiap blok.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <!-- End Tab 3: Setelan & Aturan FIFO Tiap Blok -->

    <!-- ======================================================== -->
    <!-- TAB 4: RIWAYAT AUDIT & LOG FIFO / PLOTTING KAPAL         -->
    <!-- ======================================================== -->
    <div x-show="activeTab === 'logs'" class="bs-stack-4" style="display: none;">
        
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <div>
                <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-body-secondary"></i>
                    <span>Riwayat Audit Trail & Log Perubahan Operasional FIFO & Plot Kapal</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">
                    Mencatat seluruh rekam jejak pembuatan plot kapal, pembaruan status, penghapusan plot, penyesuaian aturan FIFO, dan riwayat pencegahan pelanggaran antrean.
                </p>
            </div>
            <div class="flex-shrink-0 fs-xs fw-semibold text-body-secondary bg-body-tertiary px-3 py-2 rounded-3 border-secondary-subtle">
                <i class="fa-solid fa-shield-check text-success me-2"></i>
                <span>Recorded Permanently</span>
            </div>
        </div>

        <!-- Log Table Card -->
        <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="w-100 text-start fs-xs border-collapse text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle text-body-secondary fw-bold text-uppercase fs-2xs">
                            <th class="py-3 px-3">Waktu & Tanggal</th>
                            <th class="py-3 px-3">Aksi / Event</th>
                            <th class="py-3 px-3">Target Ref</th>
                            <th class="py-3 px-3">Uraian Catatan Log</th>
                            <th class="py-3 px-3">Depo / Kapal Terkait</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @forelse($fifoLogs as $log)
                            @php
                                $status = $log->status ?? '';
                                $badgeClass = 'border bg-body-tertiary text-body border-secondary-subtle';
                                $icon = 'fa-circle-info';
                                
                                if (str_contains($status, 'CREATED')) {
                                    $badgeClass = 'border surface-soft-indigo text-indigo border-primary-subtle';
                                    $icon = 'fa-plus';
                                } elseif (str_contains($status, 'UPDATED') || str_contains($status, 'SETTING')) {
                                    $badgeClass = 'border surface-soft-cyan text-primary border-info-subtle';
                                    $icon = 'fa-pen';
                                } elseif (str_contains($status, 'STATUS')) {
                                    $badgeClass = 'border surface-soft-amber text-warning border-warning-subtle';
                                    $icon = 'fa-arrows-rotate';
                                } elseif (str_contains($status, 'DELETED')) {
                                    $badgeClass = 'border surface-soft-rose text-danger border-danger-subtle';
                                    $icon = 'fa-trash-can';
                                } elseif (str_contains($status, 'BLOCKED')) {
                                    $badgeClass = 'border surface-soft-rose text-danger border-danger-subtle';
                                    $icon = 'fa-ban';
                                } elseif (str_contains($status, 'OVERRIDE')) {
                                    $badgeClass = 'border surface-soft-indigo text-indigo border-primary-subtle';
                                    $icon = 'fa-key';
                                }
                            @endphp
                            <tr class="">
                                <!-- Waktu -->
                                <td class="py-3 px-3 text-nowrap font-monospace fs-2xs">
                                    <div class="fw-bold text-body">
                                        {{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-' }}
                                    </div>
                                    <div class="fs-2xs text-body-secondary">
                                        {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                                    </div>
                                </td>

                                <!-- Event / Action Badge -->
                                <td class="py-3 px-3 text-nowrap">
                                    <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-2xs fw-bold border {{ $badgeClass }}">
                                        <i class="fa-solid {{ $icon }} fs-2xs"></i>
                                        <span>{{ $status }}</span>
                                    </span>
                                </td>

                                <!-- Target Ref -->
                                <td class="py-3 px-3 font-monospace fw-semibold text-body text-nowrap">
                                    {{ $log->container_number ?: '-' }}
                                </td>

                                <!-- Uraian Catatan Log -->
                                <td class="py-3 px-3 text-body-secondary fs-xs lh-lg max-w-md">
                                    {{ $log->catatan }}
                                </td>

                                <!-- Depo / Kapal -->
                                <td class="py-3 px-3 text-nowrap text-body-secondary fs-2xs">
                                    <div><i class="fa-solid fa-warehouse text-body-secondary me-1"></i>{{ $log->depot ?: 'Yard CSS' }}</div>
                                    @if($log->voyage)
                                        <div class="text-indigo fw-medium"><i class="fa-solid fa-ship text-indigo me-1"></i>{{ $log->voyage }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-3 text-center text-body-secondary">
                                    <div class="max-w-xs mx-auto">
                                        <i class="fa-solid fa-clock-rotate-left fs-2 mb-2 text-light"></i>
                                        <h4 class="fs-xs fw-bold text-body-secondary">Belum Ada Catatan Audit FIFO</h4>
                                        <p class="fs-2xs text-body-secondary mt-1">Aktivitas plotting dan perubahan FIFO akan dicatat otomatis di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <!-- End Tab 4: Riwayat Audit & Log FIFO -->

</div>
<!-- End Main Page Content (Line 5) -->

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

<!-- ============================================ -->
<!-- MODAL: EDIT PENGATURAN DEPO A / DEPO B       -->
<!-- ============================================ -->
<div id="modal-yard-settings" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeYardSettingsModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-3xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column max-h-[calc(100vh-2rem)] max-h-[calc(100vh-4rem)] my-auto" onclick="event.stopPropagation()">
            <form id="form-yard-settings" method="POST" action="" class="d-flex flex-column h-100 min-h-0">
                @csrf

                <!-- Modal Header -->
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-11 h-11 rounded-4 bg-dark text-white fw-bold d-flex align-items-center justify-content-center fs-5 shadow-sm">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <div>
                            <h3 class="fs-5 fw-bold text-body" id="modal-yard-title">Edit Pengaturan Depo</h3>
                            <p class="fs-xs text-body-secondary mt-1">Ubah identitas Depo, dimensi area, peruntukan, serta pilih blok (A - J) yang masuk ke Depo ini.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeYardSettingsModal()" class="w-9 h-9 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer" title="Tutup Modal (Esc)">
                        <i class="fa-solid fa-xmark fs-6"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-3 py-3 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 custom-modal-scrollbar">
                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        <div>
                            <label class="d-block fs-xs fw-bold text-body mb-2">Nama Depo *</label>
                            <input type="text" name="name" id="yard-setting-name" oninput="autoUpdateYardFields()" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body">
                        </div>
                        <div>
                            <label class="d-block fs-xs fw-bold text-body mb-2">Peruntukan Kontainer *</label>
                            <select name="container_type" id="yard-setting-type" onchange="autoUpdateYardFields()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body cursor-pointer">
                                <option value="EMPTY">EMPTY (Kontainer Kosong)</option>
                                <option value="FULL">FULL (Kontainer Muatan/Isi)</option>
                                <option value="FULL & EMPTY">FULL & EMPTY (Gabungan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        <div>
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center justify-content-between">
                                <span>Label Rentang Blok</span>
                                <span class="fs-2xs fw-semibold text-warning surface-soft-amber px-2 py-1 rounded-2">Otomatis</span>
                            </label>
                            <input type="text" name="block_range" id="yard-setting-range" readonly class="w-100 px-3 py-2 bg-body-tertiary border-secondary-subtle rounded-3 fs-sm fw-semibold text-body disabled">
                        </div>
                        <div>
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center justify-content-between">
                                <span>Luas Area (m²)</span>
                                <span class="fs-2xs fw-semibold text-success surface-soft-emerald px-2 py-1 rounded-2">Otomatis (P × L)</span>
                            </label>
                            <input type="text" name="total_area_m2" id="yard-setting-area" readonly class="w-100 px-3 py-2 bg-body-tertiary border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-success disabled">
                        </div>
                    </div>

                    <div class="p-3 bg-body-tertiary rounded-4 border-secondary-subtle">
                        <label class="d-block fs-xs fw-bold text-body mb-2">Info Dimensi / Akses (Meter)</label>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Panjang Area (Meter)</label>
                                <div class="position-relative">
                                    <input type="number" step="0.1" min="0" id="yard-setting-length" oninput="autoUpdateYardFields()" placeholder="60.0" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-body">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Meter</span>
                                </div>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Lebar Area (Meter)</label>
                                <div class="position-relative">
                                    <input type="number" step="0.1" min="0" id="yard-setting-width" oninput="autoUpdateYardFields()" placeholder="82.0" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-body">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Meter</span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="dimension_info" id="yard-setting-dimension">
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center justify-content-between">
                            <span>Deskripsi Area Depo</span>
                            <span class="fs-2xs fw-semibold text-indigo surface-soft-indigo px-2 py-1 rounded-2">Otomatis Menyesuaikan Data</span>
                        </label>
                        <textarea name="description" id="yard-setting-description" rows="2" readonly class="w-100 px-3 py-2 bg-body-tertiary border-secondary-subtle rounded-3 fs-xs text-body-secondary disabled"></textarea>
                    </div>

                    <div class="p-3 bg-body-tertiary rounded-4 border-secondary-subtle">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="fs-xs fw-bold text-body d-flex align-items-center gap-2">
                                <i class="fa-solid fa-cubes text-warning"></i>
                                <span>Pilih Blok yang Masuk ke Depo Ini (Blok A - J)</span>
                            </label>
                            <span class="fs-2xs text-body-secondary">Blok yang dicentang akan otomatis dipindahkan ke Depo ini</span>
                        </div>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-2">
                            @foreach($blocksList as $blkOption)
                                <label class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border-secondary-subtle cursor-pointer fs-xs fw-semibold text-body">
                                    <input type="checkbox" name="block_ids[]" value="{{ $blkOption['id'] }}" data-block-key="{{ $blkOption['key'] }}" onchange="autoUpdateYardFields()" class="border yard-block-checkbox rounded-2 border-secondary-subtle text-warning">
                                    <span>{{ $blkOption['code'] ?? ('Blok ' . $blkOption['key']) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-end gap-2 flex-shrink-0">
                    <button type="button" onclick="closeYardSettingsModal()" class="px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body-secondary fw-semibold fs-xs cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 bg-dark text-white fw-bold fs-xs shadow-sm cursor-pointer d-flex align-items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Pengaturan Depo</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 1: PENGATURAN PARAMETER BLOK DEPO    -->
<!-- ========================================== -->
<div id="modal-block-settings" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeBlockSettingsModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-4xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column max-h-[calc(100vh-2rem)] max-h-[calc(100vh-4rem)] my-auto" onclick="event.stopPropagation()">
            <form id="form-block-settings" method="POST" action="" class="d-flex flex-column h-100 min-h-0">
                @csrf
                
                <!-- Modal Header -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div class="d-flex align-items-center gap-3">
                        <div id="modal-block-badge" class="w-12 h-12 rounded-4 bg-gradient-amber text-white fw-bold d-flex align-items-center justify-content-center fs-4 shadow-sm border-warning-subtle">
                            A
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fs-4 fw-bold text-body" id="modal-block-title">Pengaturan Setelan Blok A</h3>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-amber text-warning border-warning-subtle">
                                    Tier 4 Matrix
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
                    
                    <!-- Section 1: Identitas Blok, Lokasi Depo & Peruntukan Kontainer -->
                    <div class="d-grid bs-cols-1 gap-3">
                        <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-cube text-warning"></i>
                                <span>Nama / Kode Blok Lapangan</span>
                            </label>
                            <input type="text" name="name" id="setting-block-name" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm">
                            <span class="fs-2xs text-body-secondary mt-1 d-block">Label resmi blok (contoh: Blok A, Blok B, dll).</span>
                        </div>

                        <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-warehouse text-warning"></i>
                                <span>Masuk Area Depo</span>
                            </label>
                            <select name="container_yard_id" id="setting-yard-id" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm cursor-pointer">
                                @foreach($yards ?? [] as $y)
                                    <option value="{{ $y->container_yard_id }}">{{ $y->name }} ({{ $y->yard_code }})</option>
                                @endforeach
                            </select>
                            <span class="fs-2xs text-body-secondary mt-1 d-block">Pilih apakah blok ini masuk ke Depo A atau Depo B.</span>
                        </div>

                        <div class="bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                            <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-boxes-stacked text-warning"></i>
                                <span>Peruntukan Muatan Kontainer</span>
                            </label>
                            <select name="category_type" id="setting-category-type" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm cursor-pointer">
                                <option value="EMPTY">EMPTY (Khusus Kontainer Kosong)</option>
                                <option value="FULL">FULL (Khusus Kontainer Muatan/Isi)</option>
                                <option value="MIXED">MIXED (Campuran Empty & Full)</option>
                            </select>
                            <span class="fs-2xs text-body-secondary mt-1 d-block">Tentukan jenis kontainer yang diizinkan distack di blok ini.</span>
                        </div>
                    </div>

                    <!-- Section 2: Dimensi Slot, Row & Batas Stacking Tier -->
                    <div class="p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2">
                                <i class="fa-solid fa-ruler-combined text-warning"></i>
                                <span>Dimensi Grid & Batas Penumpukan (Stacking)</span>
                            </h4>
                            <span class="fs-2xs fw-medium text-warning surface-soft-amber px-2 py-1 rounded-2">
                                Formula: Slot × Row × Tier
                            </span>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Kolom / Slot <span class="text-body-secondary fw-normal">(Membujur)</span>
                                </label>
                                <div class="position-relative">
                                    <input type="number" min="1" max="50" name="slots" id="setting-slots" oninput="calculateCapPreview()" required class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Slot</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Jumlah kolom slot</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Baris / Row <span class="text-body-secondary fw-normal">(Melintang)</span>
                                </label>
                                <div class="position-relative">
                                    <input type="number" min="1" max="50" name="rows" id="setting-rows" oninput="calculateCapPreview()" required class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Row</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Jumlah baris lajur</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Batas Stacking <span class="text-body-secondary fw-normal">(Max Tier)</span>
                                </label>
                                <select name="max_tier" id="setting-max-tier" onchange="calculateCapPreview()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm fw-semibold text-body shadow-sm cursor-pointer">
                                    <option value="1">Tier 1 (Hanya Lantai Dasar)</option>
                                    <option value="2">Tier 2 (Maksimal 2 Tingkat)</option>
                                    <option value="3">Tier 3 (Maksimal 3 Tingkat)</option>
                                    <option value="4" selected>Tier 4 (Standar Operasional)</option>
                                    <option value="5">Tier 5 (Tinggi Khusus)</option>
                                    <option value="6">Tier 6 (Maksimal Depo)</option>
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
                            <input type="number" min="1" name="ground_capacity" id="setting-ground-capacity" oninput="calculateCapPreview(true)" class="w-100 px-3 py-2 bg-body border-warning-subtle rounded-3 fs-6 font-monospace fw-bold text-warning shadow-sm">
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
                            <input type="number" min="1" name="total_capacity" id="setting-total-capacity" required class="w-100 px-3 py-2 bg-body border-success-subtle rounded-3 fs-6 font-monospace fw-bold text-success shadow-sm">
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
                        <textarea name="description" id="setting-description" rows="2" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body shadow-sm" placeholder="Misal: Sisi barat 60.0 Meter dekat gate utama, dialokasikan untuk Empty Box..."></textarea>
                    </div>

                </div>

                <!-- Modal Footer (Sticky at Bottom) -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-3 flex-shrink-0">
                    <div class="fs-2xs text-body-secondary d-none d-sm-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-info text-warning"></i>
                        <span>Perubahan dimensi akan langsung memperbarui denah matrix dan kapasitas yard.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <button type="button" onclick="closeBlockSettingsModal()" class="px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-semibold text-body-secondary border-secondary-subtle cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-bold btn-amber text-white shadow-sm cursor-pointer">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Perubahan Setelan Blok</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 2: PLOTTING SHIPMENT BONGKARAN KAPAL (PENCEGAH TERTUMPUK) -->
<!-- ============================================================== -->
<div id="modal-shipment-plot" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeShipmentPlotModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-4xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column max-h-[calc(100vh-2rem)] max-h-[calc(100vh-4rem)] my-auto" onclick="event.stopPropagation()">
            <form id="form-shipment-plot" method="POST" action="" class="d-flex flex-column h-100 min-h-0">
                @csrf
                
                <!-- Modal Header -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-12 h-12 rounded-4 bg-gradient-indigo text-white fw-bold d-flex align-items-center justify-content-center fs-4 shadow-sm border-primary-subtle flex-shrink-0">
                            <i class="fa-solid fa-ship"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h3 class="fs-4 fw-bold text-body" id="modal-plot-title">Plotting Bongkaran Kapal Baru</h3>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-indigo text-indigo border-primary-subtle">
                                    Shipment Segregation
                                </span>
                            </div>
                            <p class="fs-xs text-body-secondary mt-1">Alokasikan shipment bongkaran kapal per blok lapangan agar muatan kargo baru tidak tertumpuk kargo lama.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeShipmentPlotModal()" class="w-9 h-9 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer" title="Tutup Modal (Esc)">
                        <i class="fa-solid fa-xmark fs-6"></i>
                    </button>
                </div>

                <!-- Modal Body (Scrollable & Wide) -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 overflow-y-auto bs-stack-4 fs-xs flex-grow-1 custom-modal-scrollbar">
                    
                    <!-- Section 1: Identitas Vessel, Blok & Dokumen Pengapalan -->
                    <div class="bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <i class="fa-solid fa-anchor text-indigo"></i>
                            <span>1. Identitas Vessel, Alokasi Blok Depo & Dokumen Pengapalan</span>
                        </h4>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            <!-- 1. Alokasi Blok Depo -->
                            <div id="plot-block-select-container">
                                <label class="d-block fs-xs fw-bold text-body mb-2">
                                    Alokasi Blok Depo <span class="text-danger">*</span>
                                </label>
                                <select name="container_block_id" id="plot-block-select" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body shadow-sm cursor-pointer">
                                    @foreach($allBlocks as $blk)
                                        <option value="{{ $blk['id'] }}">Blok {{ $blk['key'] }} ({{ $blk['yard_name'] ?? ($blk['key'] <= 'E' ? 'Depo A' : 'Depo B') }}) - {{ $blk['category_type'] }}</option>
                                    @endforeach
                                </select>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Tentukan blok tujuan penumpukan box.</span>
                            </div>

                            <!-- 2. Nama Kapal / Vessel -->
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Nama Kapal (Vessel) <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="text" name="vessel_name" id="plot-vessel-name" list="vessels-datalist" required placeholder="Contoh: KM ICON Corintus" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body shadow-sm">
                                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-indigo">
                                        <i class="fa-solid fa-ship fs-xs"></i>
                                    </div>
                                    <datalist id="vessels-datalist">
                                        @foreach($vesselsList as $v)
                                            <option value="{{ $v->vessel_name }}"></option>
                                        @endforeach
                                        <option value="KM ICON Corintus"></option>
                                        <option value="KM ICON Bravo"></option>
                                        <option value="MV Sinar Kudus V.90"></option>
                                        <option value="MV Sinar Praya V.150"></option>
                                        <option value="KM Meratus Minahasa"></option>
                                    </datalist>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Pilih dari database atau ketik nama kapal baru.</span>
                            </div>

                            <!-- 3. Nomor Voyage -->
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Nomor Voyage</label>
                                <div class="position-relative">
                                    <input type="text" name="voyage_number" id="plot-voyage-number" placeholder="Contoh: VOY.2608" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace text-body shadow-sm">
                                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                        <i class="fa-solid fa-route fs-xs"></i>
                                    </div>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Kode trip pelayaran kapal.</span>
                            </div>

                            <!-- 4. Nomor Shipment / B/L -->
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Nomor Shipment / B/L</label>
                                <div class="position-relative">
                                    <input type="text" name="shipment_number" id="plot-shipment-number" placeholder="Contoh: SHP/2026/10/081" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace text-body shadow-sm">
                                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                        <i class="fa-solid fa-file-invoice fs-xs"></i>
                                    </div>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Nomor dokumen Bill of Lading.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Jadwal Sandar & Rencana Alokasi Slot Lapangan -->
                    <div class="p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <i class="fa-solid fa-calendar-days text-indigo"></i>
                            <span>2. Jadwal Sandar & Rencana Alokasi Slot Lapangan</span>
                        </h4>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Tanggal Bongkaran</label>
                                <input type="date" name="discharge_date" id="plot-discharge-date" value="{{ date('Y-m-d') }}" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body shadow-sm cursor-pointer">
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Tanggal sandar / mulai bongkar.</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Alokasi Slot / Row</label>
                                <input type="text" name="assigned_slots" id="plot-assigned-slots" placeholder="Contoh: Slot 1-4 atau Semua Slot" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body shadow-sm">
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Deret slot khusus muatan kapal ini.</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Target Kuota (Box)</label>
                                <div class="position-relative">
                                    <input type="number" min="1" name="target_teus" id="plot-target-teus" value="40" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Box</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Estimasi total kontainer dibongkar.</span>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2">Realisasi Saat Ini (Box)</label>
                                <div class="position-relative">
                                    <input type="number" min="0" name="current_teus" id="plot-current-teus" value="0" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Box</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Jumlah box sudah ditumpuk di blok.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Status Plot & Proteksi Anti-Tumpukan -->
                    <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">
                        <div class="bs-lg-col-span-5 bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle">
                            <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                                <i class="fa-solid fa-circle-dot text-indigo"></i>
                                <span>3. Status Plotting Bongkaran</span>
                            </h4>
                            <select name="plot_status" id="plot-status" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body shadow-sm cursor-pointer">
                                <option value="Active" selected>🟢 Active (Bongkaran Baru Berlangsung)</option>
                                <option value="Planning">🟡 Planning (Rencana Kapal Sandar)</option>
                                <option value="Completed">⚪ Completed (Bongkaran Selesai)</option>
                            </select>
                            <span class="fs-2xs text-body-secondary mt-2 d-block lh-lg">
                                Status <strong>Active</strong> langsung tampil sebagai penanda alokasi aktif di matrix lapangan.
                            </span>
                        </div>

                        <!-- Protective Anti-Tumpukan Checkbox Banner -->
                        <div class="bs-lg-col-span-7 p-3 p-sm-4 surface-soft-indigo rounded-4 border-primary-subtle d-flex align-items-start gap-3" id="plot-archive-container">
                            <input type="checkbox" name="archive_old_plot" id="plot-archive-old" value="1" checked class="mt-1 w-5 h-5 rounded-2 text-indigo cursor-pointer flex-shrink-0">
                            <label for="plot-archive-old" class="cursor-pointer user-select-none">
                                <div class="d-flex align-items-center gap-2">
                                    <strong class="text-body fw-bold fs-xs">Proteksi Anti-Tumpukan (FIFO Stacking Protection)</strong>
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold bg-indigo-200 text-indigo">Rekomendasi</span>
                                </div>
                                <span class="fs-xs text-body-secondary d-block mt-2 lh-lg">
                                    Otomatis tandai plot terdahulu di blok ini sebagai <em>'Completed'</em> agar operator crane memisahkan lajur slot dan kargo lama tidak tertumpuk kargo baru.
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Section 4: Catatan Instruksi Operasional Lapangan -->
                    <div class="bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clipboard-list text-indigo"></i>
                            <span>4. Catatan & Instruksi Khusus Operasional Lapangan</span>
                        </label>
                        <textarea name="notes" id="plot-notes" rows="2" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body shadow-sm" placeholder="Instruksi khusus operator crane, pemisahan slot, perlakuan muatan khusus..."></textarea>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-3 flex-shrink-0">
                    <div class="fs-2xs text-body-secondary d-none d-sm-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-check text-success fs-sm"></i>
                        <span>Data plot ini otomatis terintegrasi ke sistem tracking yard, gate-in, dan gate-out FIFO.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <div id="plot-delete-btn-wrap" class="d-none">
                            <button type="button" onclick="closeShipmentPlotModal(); if(window.currentEditingPlot) openDeletePlotModal(window.currentEditingPlot);" class="d-inline-flex align-items-center gap-2 px-3 py-2 py-sm-2 rounded-3 fs-xs fw-bold text-danger surface-soft-rose border-danger-subtle cursor-pointer" title="Hapus plot jika bongkaran kapal batal">
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Hapus Plot</span>
                            </button>
                        </div>
                        <button type="button" onclick="closeShipmentPlotModal()" class="px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-semibold text-body-secondary border-secondary-subtle cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" id="plot-submit-btn" class="d-inline-flex align-items-center gap-2 px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                            <i class="fa-solid fa-ship"></i>
                            <span id="plot-submit-text">Simpan Alokasi Plot Bongkaran</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 3: PENGATURAN ATURAN FIFO TIAP BLOK DEPO                 -->
<!-- ============================================================== -->
<div id="modal-fifo-settings" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeFifoSettingsModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-4xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column max-h-[calc(100vh-2rem)] max-h-[calc(100vh-4rem)] my-auto" onclick="event.stopPropagation()">
            <form id="form-fifo-settings" method="POST" action="" class="d-flex flex-column h-100 min-h-0">
                @csrf
                <input type="hidden" name="fifo_form_submitted" value="1">
                
                <!-- Modal Header -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div class="d-flex align-items-center gap-3">
                        <div id="fifo-modal-badge" class="w-12 h-12 rounded-4 bg-gradient-emerald text-white fw-bold d-flex align-items-center justify-content-center fs-4 shadow-sm border-success-subtle flex-shrink-0">
                            <i class="fa-solid fa-sliders"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fs-4 fw-bold text-body" id="modal-fifo-title">Setelan Aturan FIFO & Prioritas Antrean Blok</h3>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-emerald text-success border-success-subtle">
                                    SOP Yard
                                </span>
                            </div>
                            <p class="fs-xs text-body-secondary mt-1">Konfigurasi urutan antrean pengeluaran kontainer empty agar kargo lama terpakai tuntas sebelum kargo baru dibuka.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeFifoSettingsModal()" class="w-9 h-9 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer" title="Tutup Modal (Esc)">
                        <i class="fa-solid fa-xmark fs-6"></i>
                    </button>
                </div>

                <!-- Modal Body (Scrollable & Wide) -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 overflow-y-auto bs-stack-4 fs-xs flex-grow-1 custom-modal-scrollbar">
                    
                    <!-- Section 1: Aktivasi & Mode Operasional FIFO (Grid 2 Kolom Lega) -->
                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        <!-- Card 1: Status Aturan FIFO (Toggle Card) -->
                        <div class="bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="d-block fs-xs fw-bold text-body d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-power-off text-success"></i>
                                        <span>Status Aturan FIFO Blok</span>
                                    </label>
                                    <span id="fifo-status-badge" class="px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase surface-soft-emerald text-success border-success-subtle">
                                        AKTIF
                                    </span>
                                </div>
                                <p class="fs-2xs text-body-secondary lh-lg">
                                    Aktifkan validasi sistem FIFO saat gate-out. Pengeluaran kontainer empty dari blok ini wajib mengikuti prioritas bongkaran kapal lama.
                                </p>
                            </div>
                            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                                <span class="fs-xs fw-semibold text-body-secondary" id="fifo-toggle-label">Ganti Status FIFO:</span>
                                <label class="position-relative d-inline-flex align-items-center cursor-pointer">
                                    <input type="checkbox" name="is_fifo_active" id="fifo-is-active" value="1" onchange="updateFifoStatusUI(this.checked)" class="visually-hidden">
                                    <div class="w-12 h-6.5 bg-body-secondary rounded-pill shadow-sm"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Card 2: Mode Aturan FIFO -->
                        <div class="bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle d-flex flex-column justify-content-between">
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-arrows-split-up-and-left text-success"></i>
                                    <span>Mode Aturan Antrean FIFO <span class="text-danger">*</span></span>
                                </label>
                                <select name="fifo_rule_mode" id="fifo-rule-mode" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body shadow-sm cursor-pointer">
                                    <option value="DISCHARGE_DATE">Strict FIFO Kapal (Tanggal Bongkaran Terlama - SOP Standar)</option>
                                    <option value="MANUAL_PRIORITY">Manual Priority Level (Sesuai Urutan Level Blok 1 s/d 5)</option>
                                    <option value="RECEIVING_DATE">FIFO Gate-In (Berdasarkan Tanggal Masuk Depo)</option>
                                    <option value="HYBRID_TIER_FIFO">Hybrid Tier FIFO (Prioritas Tier Teratas Crane)</option>
                                    <option value="RESERVATION_FIFO">Reservation FIFO (Alokasi Customer Booking)</option>
                                    <option value="BALANCED_TURNOVER">Balanced Turnover (Perputaran Merata Antar Blok)</option>
                                    <option value="STRICT_FIFO">Strict FIFO Kapal (Vessel Strict Sequence)</option>
                                </select>
                                <span class="fs-2xs text-body-secondary mt-2 d-block lh-lg">
                                    Metode algoritma sistem dalam menentukan urutan pengeluaran box dari lapangan.
                                </span>
                            </div>
                            <div class="mt-3 p-2 surface-soft-emerald rounded-3 border-success-subtle d-flex align-items-center gap-2 fs-2xs text-success">
                                <i class="fa-solid fa-circle-info text-success flex-shrink-0 fs-xs"></i>
                                <span>Rekomendasi SOP: <strong>Strict FIFO Kapal (Bongkaran Terlama)</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Parameter Prioritas, Strictness & Buffer (Grid 3 Kolom) -->
                    <div class="p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-secondary-subtle">
                            <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2">
                                <i class="fa-solid fa-sliders text-success"></i>
                                <span>Tingkat Prioritas, Kebijakan Ketegasan & Buffer</span>
                            </h4>
                            <span class="fs-2xs fw-medium text-success surface-soft-emerald px-2 py-1 rounded-2">
                                Parameter Dispatching
                            </span>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                            <!-- Col 1: Tingkat Prioritas Antrean -->
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <span>Tingkat Prioritas (1 - 5)</span>
                                </label>
                                <select name="fifo_priority_level" id="fifo-priority-level" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body shadow-sm cursor-pointer">
                                    <option value="1">Level 1 - Prioritas Utama (Segera Dihabiskan)</option>
                                    <option value="2">Level 2 - Prioritas Tinggi</option>
                                    <option value="3">Level 3 - Normal / Standar</option>
                                    <option value="4">Level 4 - Prioritas Rendah</option>
                                    <option value="5">Level 5 - Paling Akhir</option>
                                </select>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Level 1 paling wajib dihabiskan dulu.</span>
                            </div>

                            <!-- Col 2: Strictness -->
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-shield-halved text-danger"></i>
                                    <span>Tingkat Ketegasan (Strictness)</span>
                                </label>
                                <select name="fifo_strictness" id="fifo-strictness" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body shadow-sm cursor-pointer">
                                    <option value="STRICT">STRICT (Kunci & Tolak Pengeluaran)</option>
                                    <option value="WARNING">WARNING (Peringatan Alert, Bisa Lanjut)</option>
                                </select>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">STRICT menolak pengeluaran jika ada blok lebih tua.</span>
                            </div>

                            <!-- Col 3: Buffer Sisa Box -->
                            <div>
                                <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-boxes-stacked text-success"></i>
                                    <span>Buffer Toleransi Sisa Box</span>
                                </label>
                                <div class="position-relative">
                                    <input type="number" min="0" max="100" name="fifo_buffer_tolerance" id="fifo-buffer-tolerance" value="0" class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace fw-bold text-body shadow-sm">
                                    <span class="position-absolute inset-y-0 right-3 d-flex align-items-center fs-xs text-body-secondary pe-none fw-medium">Box</span>
                                </div>
                                <span class="fs-2xs text-body-secondary mt-1 d-block">Batas sisa box sebelum blok lain boleh dibuka.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Catatan SOP & Instruksi Operasional Lapangan -->
                    <div class="bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <label class="d-block fs-xs fw-bold text-body mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clipboard-check text-body-secondary"></i>
                            <span>Catatan & Instruksi Khusus SOP FIFO Lapangan</span>
                        </label>
                        <textarea name="fifo_notes" id="fifo-notes" rows="2" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body shadow-sm" placeholder="Instruksi dispatch untuk operator reach stacker atau tally mengenai penanganan kontainer pada blok ini..."></textarea>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Instruksi ini akan tampil pada panel monitoring yard dan detail blok terkait.</span>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-3 py-3 px-sm-5 py-sm-4 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between gap-3 flex-shrink-0">
                    <div class="fs-2xs text-body-secondary d-none d-sm-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-check text-success fs-sm"></i>
                        <span>Perubahan setelan FIFO akan langsung diterapkan ke validasi Gate-Out dan tercatat di audit trail.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <button type="button" onclick="closeFifoSettingsModal()" class="px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-semibold text-body-secondary border-secondary-subtle cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 px-sm-4 py-sm-2 rounded-3 fs-xs fw-bold text-white bg-success shadow-sm cursor-pointer">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Setelan Aturan FIFO</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 4: KONFIRMASI HAPUS PLOT KAPAL (DELETE RECORD)           -->
<!-- ============================================================== -->
<div id="modal-delete-plot" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeDeletePlotModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border-secondary-subtle overflow-hidden p-3 text-center" onclick="event.stopPropagation()">
            <form id="form-delete-plot" method="POST" action="">
                @csrf
                <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto mb-3 border-danger-subtle">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                
                <h3 class="fs-5 fw-bold text-body mb-1">Hapus Record Plotting Kapal?</h3>
                <p class="fs-xs text-body-secondary mb-3 lh-lg">
                    Anda akan menghapus alokasi plot untuk kapal <strong id="delete-plot-vessel" class="text-body"></strong> (<span id="delete-plot-voyage" class="font-monospace"></span>) di <strong id="delete-plot-block" class="text-indigo"></strong>.
                </p>

                <div class="p-3 surface-soft-amber border-warning-subtle rounded-3 fs-2xs text-warning text-start mb-3 d-flex align-items-start gap-2">
                    <i class="fa-solid fa-circle-info text-warning mt-1 flex-shrink-0"></i>
                    <span>Tindakan ini akan menghapus plotting alokasi. Seluruh catatan aktivitas kontainer yang pernah terjadi tetap tersimpan di riwayat audit log.</span>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-3">
                    <button type="button" onclick="closeDeletePlotModal()" class="w-50 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body-tertiary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="w-50 py-2 rounded-3 fs-xs fw-bold text-white bg-danger shadow-sm cursor-pointer">
                        Ya, Hapus Plot
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 5: TAMBAH / EDIT SETELAN KAPAL FIFO TIAP BLOK            -->
<!-- ============================================================== -->
<div id="modal-fifo-vessel" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 p-md-5" onclick="if(event.target === this) closeFifoVesselModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden" onclick="event.stopPropagation()">
            <form id="form-fifo-vessel" method="POST" action="{{ route('super.container_yard_fifo_vessel_store') }}">
                @csrf
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-ship fs-6"></i>
                        </div>
                        <div>
                            <h3 id="modal-fifo-vessel-title" class="fs-6 fw-bold text-body">Tambah Setelan Kapal FIFO Blok</h3>
                            <p class="fs-2xs text-body-secondary">Pilih kapal dari data LOLO / master atau ketik nama kapal baru.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeFifoVesselModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-3 bs-stack-3 fs-xs">
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Blok Yard <span class="text-danger">*</span></label>
                            <select name="container_block_id" id="fv-block-id" required class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                @foreach($blocksList as $bl)
                                    @if(!empty($bl['id']))
                                        <option value="{{ $bl['id'] }}">{{ $bl['code'] }} ({{ $bl['yard_name'] }})</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Nama Kapal (Vessel) <span class="text-danger">*</span></label>
                            <input type="text" name="vessel_name" id="fv-vessel-name" list="fifo-vessel-datalist" required placeholder="Contoh: MV. ICON Alpha"
                                   class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                            <datalist id="fifo-vessel-datalist">
                                @php
                                    $mergedVessels = collect($loloVessels ?? [])->map(fn($v) => trim((string)($v['name'] ?? '')))
                                        ->merge(collect($vesselsList ?? [])->map(fn($v) => trim((string)($v->vessel_name ?? ''))))
                                        ->filter(fn($n) => $n !== '' && $n !== '-')
                                        ->unique()
                                        ->sort();
                                @endphp
                                @foreach($mergedVessels as $vn)
                                    <option value="{{ $vn }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Voyage</label>
                            <input type="text" name="voyage_number" id="fv-voyage" placeholder="VOY.001"
                                   class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace text-body">
                        </div>

                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Tanggal Bongkaran</label>
                            <input type="date" name="discharge_date" id="fv-discharge-date"
                                   class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body">
                        </div>

                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Urutan Prioritas FIFO <span class="text-danger">*</span></label>
                            <input type="number" name="fifo_order" id="fv-fifo-order" min="1" max="999" value="1" required
                                   class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs font-monospace fw-bold text-body">
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 align-items-center">
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Strictness Aturan <span class="text-danger">*</span></label>
                            <select name="strictness" id="fv-strictness" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                                <option value="STRICT">STRICT (Blokir jika melanggar urutan FIFO)</option>
                                <option value="WARNING">WARNING (Peringatan saja)</option>
                            </select>
                        </div>

                        <div class="pt-3">
                            <label class="d-inline-flex align-items-center gap-2 cursor-pointer user-select-none">
                                <input type="checkbox" name="is_active" id="fv-is-active" value="1" checked class="border w-4 h-4 text-indigo rounded-2 border-secondary-subtle">
                                <span class="fw-bold text-body">Aktifkan setelan kapal FIFO ini</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Catatan</label>
                        <textarea name="notes" id="fv-notes" rows="2" placeholder="Catatan prioritas pengeluaran kontainer..."
                                  class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body"></textarea>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeFifoVesselModal()" class="px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                        Simpan Setelan Kapal FIFO
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Notification Popup -->
<div id="toast-notification" class="position-fixed bottom-6 right-6 z-50 opacity-0 pe-none">
    <div class="bg-dark text-white px-3 py-3 rounded-4 shadow-lg d-flex align-items-center gap-3 border-secondary-subtle">
        <i class="fa-solid fa-circle-check text-success fs-6"></i>
        <div>
            <h5 id="toast-title" class="fs-xs fw-bold">Pemberitahuan</h5>
            <p id="toast-message" class="fs-xs text-body-secondary">Operasi berhasil dijalankan.</p>
        </div>
    </div>
</div>

<script>
    // Block-to-Depo Lookup from Controller ($allBlocks)
    const blockDepoLookup = @json(collect($blocksList ?? [])->mapWithKeys(fn($b) => [strtoupper($b['key'] ?? '') => ($b['yard_name'] ?? 'Depo A')]));

    // Raw Container Records from Controller (placed containers only)
    const rawYardContainersRaw = @json(collect($placedYardContainers ?? [])->values());
    const rawYardContainers = Array.isArray(rawYardContainersRaw) ? rawYardContainersRaw : Object.values(rawYardContainersRaw || {});

    // Format for DataTable Engine
    const yardDataList = rawYardContainers.map(item => {
        const blkCode = (item.blok || item.block || '-').toUpperCase().trim() || '-';
        const cleanBlk = blkCode.replace('BLOK', '').trim();
        const blkLetter = cleanBlk.charAt(0);
        const isDepoA = blkLetter <= 'E' && blkLetter >= 'A';
        const depoName = cleanBlk && cleanBlk !== '-' ? (blockDepoLookup[cleanBlk] || (isDepoA ? 'Depo A' : 'Depo B')) : '-';

        return {
            id: item.id || item.container_id,
            container_number: item.container_number || '-',
            size: item.size_name || item.size || '-',
            type_code: item.type_code || '-',
            depo: depoName,
            blok: blkCode,
            slot: item.slot ? parseInt(item.slot) : '-',
            row: item.row || '-',
            tier: item.tier ? parseInt(item.tier) : '-',
            customer: item.customer || '-',
            vessel: item.vessel || '-',
            status: item.status || 'Available',
            condition: item.condition || 'available',
            jam_in_out: item.jam_in_out || item.created_at || '-',
            edit_yard_url: `/super/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/edit-yard`,
            edit_url: `/super/master-data/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/edit`,
            detail_url: `/super/master-data/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/detail`,
        };
    });

    const dtEngineYard = {
        data: yardDataList,
        filteredData: [...yardDataList],
        currentPage: 1,
        pageSize: 15,
        searchQuery: '',
        filterDepo: '',
        filterBlock: '',
        filterCustomer: '',
        filterStatus: '',
        sortCol: 'container_number',
        sortAsc: true,

        init() {
            this.applyFilters();
        },

        onSearchInput(val) {
            this.searchQuery = val.trim().toLowerCase();
            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) {
                if (this.searchQuery.length > 0) clearBtn.classList.remove('d-none');
                else clearBtn.classList.add('d-none');
            }
            this.currentPage = 1;
            this.applyFilters();
        },

        clearSearch() {
            document.getElementById('dt-search-input').value = '';
            this.onSearchInput('');
        },

        onFilterChange() {
            const elDepo = document.getElementById('dt-filter-depo');
            const elBlk = document.getElementById('dt-filter-block');
            const elCust = document.getElementById('dt-filter-customer');

            this.filterDepo = elDepo ? elDepo.value : '';
            this.filterBlock = elBlk ? elBlk.value : '';
            this.filterCustomer = elCust ? elCust.value : '';
            this.currentPage = 1;
            this.applyFilters();
        },

        filterByStatus(status) {
            this.filterStatus = this.filterStatus === status ? '' : status;
            this.currentPage = 1;
            this.applyFilters();
        },

        resetFilters() {
            document.getElementById('dt-search-input').value = '';
            if (document.getElementById('dt-filter-depo')) document.getElementById('dt-filter-depo').value = '';
            if (document.getElementById('dt-filter-block')) document.getElementById('dt-filter-block').value = '';
            if (document.getElementById('dt-filter-customer')) document.getElementById('dt-filter-customer').value = '';

            this.searchQuery = '';
            this.filterDepo = '';
            this.filterBlock = '';
            this.filterCustomer = '';
            this.filterStatus = '';
            this.currentPage = 1;
            this.applyFilters();
        },

        sortBy(col) {
            if (this.sortCol === col) {
                this.sortAsc = !this.sortAsc;
            } else {
                this.sortCol = col;
                this.sortAsc = true;
            }
            this.applyFilters();
        },

        applyFilters() {
            this.filteredData = this.data.filter(item => {
                if (this.searchQuery) {
                    const matchSearch = (
                        (item.container_number && item.container_number.toLowerCase().includes(this.searchQuery)) ||
                        (item.blok && item.blok.toLowerCase().includes(this.searchQuery)) ||
                        (item.customer && item.customer.toLowerCase().includes(this.searchQuery)) ||
                        (item.vessel && item.vessel.toLowerCase().includes(this.searchQuery)) ||
                        (item.depo && item.depo.toLowerCase().includes(this.searchQuery))
                    );
                    if (!matchSearch) return false;
                }

                if (this.filterDepo && item.depo !== this.filterDepo) {
                    return false;
                }

                if (this.filterBlock) {
                    const cleanBlk = this.filterBlock.replace('Blok', '').trim();
                    if (!item.blok.includes(cleanBlk)) return false;
                }

                if (this.filterCustomer && item.customer !== this.filterCustomer) {
                    return false;
                }

                if (this.filterStatus) {
                    if (this.filterStatus === 'Available' && !item.status.includes('Available') && !item.status.includes('Siap Pakai')) return false;
                    if (this.filterStatus === 'Full / Loaded' && !item.status.includes('Full') && !item.status.includes('stuffing')) return false;
                    if (this.filterStatus === 'Empty' && !item.status.includes('Empty') && !item.status.includes('stripping')) return false;
                    if (this.filterStatus === 'Under Repair' && !item.status.includes('Repair') && !item.status.includes('Rusak')) return false;
                }

                return true;
            });

            // Sort
            this.filteredData.sort((a, b) => {
                let va = a[this.sortCol] || '';
                let vb = b[this.sortCol] || '';
                if (typeof va === 'string') va = va.toLowerCase();
                if (typeof vb === 'string') vb = vb.toLowerCase();

                if (va < vb) return this.sortAsc ? -1 : 1;
                if (va > vb) return this.sortAsc ? 1 : -1;
                return 0;
            });

            this.render();
        },

        goToPage(page) {
            this.currentPage = page;
            this.render();
        },

        escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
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
                    infoText.innerText = 'Tidak ada kontainer yang sesuai filter.';
                } else {
                    infoText.innerText = `Menampilkan ${startIdx + 1} s/d ${endIdx} dari ${total} kontainer aktif di yard`;
                }
            }

            if (!tbody) return;

            if (pageData.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="py-3 text-center text-body-secondary">
                            <div class="d-flex flex-column align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-cubes fs-2 text-light"></i>
                                <span class="fs-sm fw-medium">Tidak ada data kontainer yang sesuai dengan kriteria filter.</span>
                            </div>
                        </td>
                    </tr>
                `;
            } else {
                let html = '';
                pageData.forEach((item, index) => {
                    const rowNumber = startIdx + index + 1;
                    const isDepoA = item.depo === 'Depo A';

                    let statusBadge = 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
                    if (item.status.includes('Available') || item.status.includes('Siap Pakai')) {
                        statusBadge = 'border surface-soft-emerald text-success border-success-subtle';
                    } else if (item.status.includes('Full')) {
                        statusBadge = 'border surface-soft-cyan text-primary border-info-subtle';
                    } else if (item.status.includes('Repair')) {
                        statusBadge = 'border surface-soft-rose text-danger border-danger-subtle';
                    }

                    html += `
                        <tr class="">
                            <td class="py-3 ps-3 pe-3 fs-xs text-body-secondary font-monospace">${rowNumber}</td>
                            
                            <td class="px-3 py-3">
                                <div class="fw-bold text-body font-monospace fs-xs">
                                    ${this.escapeHtml(item.container_number)}
                                </div>
                            </td>

                            <td class="px-3 py-3">
                                <span class="fs-xs fw-semibold text-body">${this.escapeHtml(item.size)}</span>
                                <span class="fs-2xs text-body-secondary d-block">${this.escapeHtml(item.type_code)}</span>
                            </td>

                            <td class="px-3 py-3">
                                <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-2 fs-2xs fw-bold ${isDepoA ? 'surface-soft-amber text-warning border-warning-subtle' : 'border surface-soft-cyan text-primary border-info-subtle'}">
                                    ${this.escapeHtml(item.depo)}
                                </span>
                                <span class="fs-xs fw-bold text-body-secondary d-block mt-1 font-monospace">${this.escapeHtml(item.blok)}</span>
                            </td>

                            <td class="px-3 py-3">
                                <div class="fs-xs font-monospace fw-medium text-body">
                                    S${this.escapeHtml(item.slot)} / R${this.escapeHtml(item.row)}
                                </div>
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-indigo text-indigo border-primary-subtle">
                                    Tier ${this.escapeHtml(item.tier)}
                                </span>
                            </td>

                            <td class="px-3 py-3 fs-xs text-body-secondary">
                                <span class="fw-medium text-truncate max-w-[150px] d-block" title="${this.escapeHtml(item.customer)}">
                                    ${this.escapeHtml(item.customer)}
                                </span>
                            </td>

                            <td class="px-3 py-3 fs-xs">
                                <div class="d-flex align-items-center gap-1 fw-semibold text-body">
                                    <i class="fa-solid fa-ship fs-2xs text-indigo"></i>
                                    <span>${this.escapeHtml(item.vessel)}</span>
                                </div>
                            </td>

                            <td class="px-3 py-3">
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold border ${statusBadge}">
                                    ${this.escapeHtml(item.status)}
                                </span>
                            </td>

                            <td class="px-3 py-3 fs-xs text-body-secondary">
                                ${this.escapeHtml(item.jam_in_out)}
                            </td>

                            <td class="py-3 ps-3 pe-3 text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <a href="${item.edit_yard_url}" class="p-2 text-warning rounded-3" title="Pindahkan Posisi Yard">
                                        <i class="fa-solid fa-location-crosshairs fs-xs"></i>
                                    </a>
                                    <a href="${item.edit_url}" class="p-2 text-indigo rounded-3" title="Edit Kontainer">
                                        <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            }

            this.renderPagination(totalPages);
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
                        onclick="dtEngineYard.goToPage(${this.currentPage - 1})"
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
                            onclick="dtEngineYard.goToPage(${p})"
                            class="px-2 py-1 rounded-3 border fs-xs fw-bold ${isActive ? 'border btn-amber border-warning-subtle text-white shadow-sm' : 'border-secondary-subtle text-body-secondary cursor-pointer'}">
                        ${p}
                    </button>
                `;
            }

            const nextDisabled = this.currentPage === totalPages;
            html += `
                <button type="button" 
                        onclick="dtEngineYard.goToPage(${this.currentPage + 1})"
                        ${nextDisabled ? 'disabled' : ''}
                        class="px-2 py-1 rounded-3 border fs-xs fw-medium ${nextDisabled ? 'border-secondary-subtle text-light disabled' : 'border-secondary-subtle text-body-secondary cursor-pointer'}">
                    <i class="fa-solid fa-chevron-right fs-2xs"></i>
                </button>
            `;

            container.innerHTML = html;
        }
    };

    // Modal Handlers
    function openBlockSettingsModal(block) {
        const modal = document.getElementById('modal-block-settings');
        const form = document.getElementById('form-block-settings');
        const badge = document.getElementById('modal-block-badge');
        const title = document.getElementById('modal-block-title');

        if (!modal || !form) return;

        form.action = `/super/container/yard/block/${block.id}/update`;
        if (badge) badge.innerText = block.key;
        if (title) title.innerText = `Pengaturan Parameter ${block.code}`;

        document.getElementById('setting-block-name').value = block.code || block.name;
        const yardSelect = document.getElementById('setting-yard-id');
        if (yardSelect) yardSelect.value = block.yard_id || '';
        document.getElementById('setting-category-type').value = block.category_type || 'EMPTY';
        document.getElementById('setting-slots').value = block.slots || 4;
        document.getElementById('setting-rows').value = block.rows || 6;
        document.getElementById('setting-max-tier').value = block.max_tier || 4;
        document.getElementById('setting-ground-capacity').value = block.ground_capacity || (block.slots * block.rows);
        document.getElementById('setting-total-capacity').value = block.max_capacity || 96;
        document.getElementById('setting-description').value = block.desc || '';

        calculateCapPreview();

        if (modal.parentElement !== document.body) {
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

    // Modal Scroll Locking Helper
    function setModalScrollLock(locked) {
        document.body.classList.toggle('overflow-hidden', locked);
        document.documentElement.classList.toggle('overflow-hidden', locked);
        const mainEl = document.querySelector('main');
        if (mainEl) {
            mainEl.classList.toggle('overflow-hidden', locked);
        }
    }

    function syncModalScrollLock() {
        const modalIds = ['modal-block-settings', 'modal-yard-settings', 'modal-shipment-plot', 'modal-fifo-settings', 'modal-delete-plot', 'modal-fifo-vessel'];
        const anyOpen = modalIds.some(id => {
            const el = document.getElementById(id);
            return el && !el.classList.contains('d-none');
        });
        if (!anyOpen) {
            setModalScrollLock(false);
        }
    }

    // ============================================
    // MODAL HANDLERS: PLOTTING BONGKARAN KAPAL
    // ============================================
    function openCreatePlotModal(blockId = null) {
        const modal = document.getElementById('modal-shipment-plot');
        const form = document.getElementById('form-shipment-plot');
        const title = document.getElementById('modal-plot-title');
        const submitText = document.getElementById('plot-submit-text');
        const blockSelect = document.getElementById('plot-block-select');
        const archiveContainer = document.getElementById('plot-archive-container');

        if (!modal || !form) return;

        if (blockId) {
            form.action = `/super/container/yard/block/${blockId}/plot`;
            if (blockSelect) blockSelect.value = blockId;
        } else {
            const firstBlockVal = blockSelect ? blockSelect.value : '1';
            form.action = `/super/container/yard/block/${firstBlockVal}/plot`;
        }

        // Update form action when block select changes in create mode
        if (blockSelect) {
            blockSelect.onchange = function() {
                if (!form.dataset.isEdit) {
                    form.action = `/super/container/yard/block/${this.value}/plot`;
                }
            };
        }

        form.dataset.isEdit = '';
        if (title) title.innerText = 'Plotting Bongkaran Kapal Baru';
        if (submitText) submitText.innerText = 'Simpan Alokasi Plot Bongkaran';

        document.getElementById('plot-vessel-name').value = '';
        document.getElementById('plot-voyage-number').value = '';
        document.getElementById('plot-shipment-number').value = '';
        document.getElementById('plot-discharge-date').value = new Date().toISOString().split('T')[0];
        document.getElementById('plot-assigned-slots').value = 'Semua Slot / Row';
        document.getElementById('plot-target-teus').value = 40;
        document.getElementById('plot-current-teus').value = 0;
        document.getElementById('plot-status').value = 'Active';
        document.getElementById('plot-notes').value = 'Alokasi plot bongkaran kapal baru agar tidak tertumpuk dengan kargo lama.';
        
        const archiveCheck = document.getElementById('plot-archive-old');
        if (archiveCheck) archiveCheck.checked = true;
        if (archiveContainer) archiveContainer.style.display = 'flex';

        window.currentEditingPlot = null;
        const deleteWrap = document.getElementById('plot-delete-btn-wrap');
        if (deleteWrap) deleteWrap.classList.add('d-none');

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        const scrollContainer = modal.querySelector('.custom-modal-scrollbar');
        if (scrollContainer) scrollContainer.scrollTop = 0;
        setModalScrollLock(true);
    }

    function openEditPlotModal(plot) {
        const modal = document.getElementById('modal-shipment-plot');
        const form = document.getElementById('form-shipment-plot');
        const title = document.getElementById('modal-plot-title');
        const submitText = document.getElementById('plot-submit-text');
        const blockSelect = document.getElementById('plot-block-select');
        const archiveContainer = document.getElementById('plot-archive-container');

        if (!modal || !form) return;

        form.action = `/super/container/yard/plot/${plot.id}/update`;
        form.dataset.isEdit = '1';

        window.currentEditingPlot = plot;
        const deleteWrap = document.getElementById('plot-delete-btn-wrap');
        if (deleteWrap) deleteWrap.classList.remove('d-none');

        if (title) title.innerText = `Edit Plotting Kapal - ${plot.vessel_name}`;
        if (submitText) submitText.innerText = 'Simpan Perubahan Plot Kapal';

        if (blockSelect) {
            blockSelect.value = plot.container_block_id;
            blockSelect.onchange = null;
        }

        document.getElementById('plot-vessel-name').value = plot.vessel_name || '';
        document.getElementById('plot-voyage-number').value = plot.voyage_number || '';
        document.getElementById('plot-shipment-number').value = plot.shipment_number || '';
        if (plot.discharge_date) {
            document.getElementById('plot-discharge-date').value = plot.discharge_date.substring(0, 10);
        }
        document.getElementById('plot-assigned-slots').value = plot.assigned_slots || 'Semua Slot';
        document.getElementById('plot-target-teus').value = plot.target_teus || 40;
        document.getElementById('plot-current-teus').value = plot.current_teus || 0;
        document.getElementById('plot-status').value = plot.plot_status || 'Active';
        document.getElementById('plot-notes').value = plot.notes || '';

        const archiveCheck = document.getElementById('plot-archive-old');
        if (archiveCheck) archiveCheck.checked = false;
        if (archiveContainer) archiveContainer.style.display = 'none';

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        const scrollContainer = modal.querySelector('.custom-modal-scrollbar');
        if (scrollContainer) scrollContainer.scrollTop = 0;
        setModalScrollLock(true);
    }

    function openShipmentPlotModal(block) {
        if (!block) {
            openCreatePlotModal();
            return;
        }
        if (block.active_plot) {
            openEditPlotModal(block.active_plot);
            return;
        }
        openCreatePlotModal(block.id);
    }

    function closeShipmentPlotModal() {
        const modal = document.getElementById('modal-shipment-plot');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // ============================================
    // MODAL HANDLERS: DELETE PLOT KAPAL
    // ============================================
    function openDeletePlotModal(plot, blockCode = '') {
        const modal = document.getElementById('modal-delete-plot');
        const form = document.getElementById('form-delete-plot');
        if (!modal || !form || !plot) return;

        form.action = `/super/container/yard/plot/${plot.id}/delete`;

        document.getElementById('delete-plot-vessel').innerText = plot.vessel_name || 'Vessel';
        document.getElementById('delete-plot-voyage').innerText = plot.voyage_number || '-';
        
        let blkLabel = '';
        if (plot.block && plot.block.block_code) {
            blkLabel = 'Blok ' + plot.block.block_code;
        } else if (blockCode) {
            blkLabel = 'Blok ' + blockCode;
        } else if (plot.block_code) {
            blkLabel = 'Blok ' + plot.block_code;
        }
        document.getElementById('delete-plot-block').innerText = blkLabel;

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeDeletePlotModal() {
        const modal = document.getElementById('modal-delete-plot');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // ============================================
    // MODAL HANDLERS: SETELAN ATURAN FIFO BLOK
    // ============================================
    function updateFifoStatusUI(isActive) {
        const badge = document.getElementById('fifo-status-badge');
        const toggleLabel = document.getElementById('fifo-toggle-label');
        if (badge) {
            if (isActive) {
                badge.className = 'px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase surface-soft-emerald text-success border-success-subtle';
                badge.innerText = 'AKTIF';
            } else {
                badge.className = 'px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase bg-body-tertiary text-body-secondary border-secondary-subtle';
                badge.innerText = 'NONAKTIF';
            }
        }
        if (toggleLabel) {
            toggleLabel.innerText = isActive ? 'Status Saat Ini: Aktif' : 'Status Saat Ini: Nonaktif';
        }
    }

    function openFifoSettingsModal(block) {
        const modal = document.getElementById('modal-fifo-settings');
        const form = document.getElementById('form-fifo-settings');
        const title = document.getElementById('modal-fifo-title');
        const badge = document.getElementById('fifo-modal-badge');

        if (!modal || !form) return;

        const blockId = (block && (block.id || block.key || block.block_code)) || '1';
        form.action = `/super/container/yard/block/${blockId}/fifo`;
        if (title) title.innerText = `Setelan Aturan FIFO & Prioritas Antrean - ${block.code || block.name || ('Blok ' + blockId)}`;
        if (badge) badge.innerText = block.key || block.block_code || 'A';

        const isActive = block.is_fifo_active !== undefined ? Boolean(block.is_fifo_active) : true;
        document.getElementById('fifo-is-active').checked = isActive;
        updateFifoStatusUI(isActive);
        
        const modeVal = block.fifo_rule_mode || 'DISCHARGE_DATE';
        const ruleSelect = document.getElementById('fifo-rule-mode');
        if (ruleSelect) {
            ruleSelect.value = modeVal;
            if (!ruleSelect.value) {
                ruleSelect.value = 'DISCHARGE_DATE';
            }
        }

        document.getElementById('fifo-priority-level').value = block.fifo_priority_level || 1;
        document.getElementById('fifo-strictness').value = block.fifo_strictness || 'STRICT';
        document.getElementById('fifo-buffer-tolerance').value = block.fifo_buffer_tolerance !== undefined ? block.fifo_buffer_tolerance : 0;
        document.getElementById('fifo-notes').value = block.fifo_notes || '';

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        const scrollContainer = modal.querySelector('.custom-modal-scrollbar');
        if (scrollContainer) scrollContainer.scrollTop = 0;
        setModalScrollLock(true);
    }

    function closeFifoSettingsModal() {
        const modal = document.getElementById('modal-fifo-settings');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    function openFifoVesselModal(item = null) {
        const modal = document.getElementById('modal-fifo-vessel');
        const form = document.getElementById('form-fifo-vessel');
        const title = document.getElementById('modal-fifo-vessel-title');
        if (!modal || !form) return;

        if (item && item.id) {
            form.action = `/super/container/yard/fifo-vessel/${item.id}/update`;
            if (title) title.innerText = `Edit Setelan Kapal FIFO - ${item.vessel_name || ''}`;
            document.getElementById('fv-block-id').value = item.container_block_id || '';
            document.getElementById('fv-vessel-name').value = item.vessel_name || '';
            document.getElementById('fv-voyage').value = item.voyage_number || '';
            document.getElementById('fv-discharge-date').value = item.discharge_date || '';
            document.getElementById('fv-fifo-order').value = item.fifo_order || 1;
            document.getElementById('fv-strictness').value = item.strictness || 'STRICT';
            document.getElementById('fv-is-active').checked = item.is_active !== undefined ? Boolean(item.is_active) : true;
            document.getElementById('fv-notes').value = item.notes || '';
        } else {
            form.action = `{{ route('super.container_yard_fifo_vessel_store') }}`;
            if (title) title.innerText = 'Tambah Setelan Kapal FIFO Blok';
            document.getElementById('fv-vessel-name').value = '';
            document.getElementById('fv-voyage').value = '';
            document.getElementById('fv-discharge-date').value = '';
            document.getElementById('fv-fifo-order').value = 1;
            document.getElementById('fv-strictness').value = 'STRICT';
            document.getElementById('fv-is-active').checked = true;
            document.getElementById('fv-notes').value = '';
        }

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        setModalScrollLock(true);
    }

    function closeFifoVesselModal() {
        const modal = document.getElementById('modal-fifo-vessel');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    function openYardSettingsModal(yard, selectedBlockIds = []) {
        const modal = document.getElementById('modal-yard-settings');
        const form = document.getElementById('form-yard-settings');
        const title = document.getElementById('modal-yard-title');

        if (!modal || !form || !yard) return;

        form.action = `/super/container/yard/${yard.container_yard_id}/update`;
        if (title) title.innerText = `Edit Pengaturan ${yard.name || 'Depo'}`;

        document.getElementById('yard-setting-name').value = yard.name || '';

        const typeSelect = document.getElementById('yard-setting-type');
        const rawType = (yard.container_type || 'EMPTY').toUpperCase().trim();
        if (typeSelect) {
            typeSelect.value = ['EMPTY', 'FULL', 'FULL & EMPTY'].includes(rawType) ? rawType : 'EMPTY';
        }

        // Parse panjang x lebar dari dimension_info (contoh: "60.0 Meter × 82.0 Meter")
        const dimStr = yard.dimension_info || '';
        const dimMatch = dimStr.match(/([\d.,]+)\s*(?:Meter|m)?\s*[×xX*]\s*([\d.,]+)/i);
        const parsedLen = dimMatch ? parseFloat(dimMatch[1].replace(/,/g, '')) : 0;
        const parsedWid = dimMatch ? parseFloat(dimMatch[2].replace(/,/g, '')) : 0;
        document.getElementById('yard-setting-length').value = parsedLen > 0 ? parsedLen : '';
        document.getElementById('yard-setting-width').value = parsedWid > 0 ? parsedWid : '';

        const selectedSet = new Set((selectedBlockIds || []).map(id => Number(id)));
        modal.querySelectorAll('.yard-block-checkbox').forEach(cb => {
            cb.checked = selectedSet.has(Number(cb.value));
        });

        autoUpdateYardFields();

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('d-none');
        const scrollContainer = modal.querySelector('.custom-modal-scrollbar');
        if (scrollContainer) scrollContainer.scrollTop = 0;
        setModalScrollLock(true);
    }

    function autoUpdateYardFields() {
        const modal = document.getElementById('modal-yard-settings');
        if (!modal) return;

        const name = (document.getElementById('yard-setting-name')?.value || 'Depo').trim();
        const typeVal = (document.getElementById('yard-setting-type')?.value || 'EMPTY').trim();

        // 1. Hitung Label Rentang Blok otomatis dari checkbox terpilih
        const checkedKeys = Array.from(modal.querySelectorAll('.yard-block-checkbox:checked'))
            .map(cb => (cb.getAttribute('data-block-key') || '').trim())
            .filter(Boolean)
            .sort();

        let rangeLabel = 'Belum Ada Blok';
        if (checkedKeys.length === 1) {
            rangeLabel = `Blok ${checkedKeys[0]}`;
        } else if (checkedKeys.length > 1) {
            const isContiguous = checkedKeys.every((k, idx) => idx === 0 || k.charCodeAt(0) === checkedKeys[idx - 1].charCodeAt(0) + 1);
            rangeLabel = isContiguous
                ? `Blok ${checkedKeys[0]} s/d ${checkedKeys[checkedKeys.length - 1]}`
                : `Blok ${checkedKeys.join(', ')}`;
        }
        const rangeEl = document.getElementById('yard-setting-range');
        if (rangeEl) rangeEl.value = rangeLabel;

        // 2. Hitung Info Dimensi & Luas Area otomatis (Panjang × Lebar)
        const lenVal = parseFloat(document.getElementById('yard-setting-length')?.value || 0);
        const widVal = parseFloat(document.getElementById('yard-setting-width')?.value || 0);
        const dimEl = document.getElementById('yard-setting-dimension');
        const areaEl = document.getElementById('yard-setting-area');

        let dimText = '-';
        let areaText = '0 m²';
        if (lenVal > 0 && widVal > 0) {
            const lenFmt = Number.isInteger(lenVal) ? `${lenVal}.0` : `${lenVal}`;
            const widFmt = Number.isInteger(widVal) ? `${widVal}.0` : `${widVal}`;
            dimText = `${lenFmt} Meter × ${widFmt} Meter`;
            const areaNum = Math.round(lenVal * widVal * 100) / 100;
            areaText = `${areaNum.toLocaleString('en-US')} m²`;
        }
        if (dimEl) dimEl.value = dimText;
        if (areaEl) areaEl.value = areaText;

        // 3. Buat Deskripsi otomatis menyesuaikan data
        const typeDescMap = {
            'EMPTY': 'Empty Container (Kosong)',
            'FULL': 'Full Container (Muatan/Isi)',
            'FULL & EMPTY': 'Full & Empty Container'
        };
        const typeDesc = typeDescMap[typeVal] || typeVal;
        const descEl = document.getElementById('yard-setting-description');
        if (descEl) {
            const dimPart = dimText !== '-' ? ` dengan dimensi ${dimText} (luas ${areaText})` : '';
            descEl.value = `Area ${name} melayani penumpukan ${typeDesc} (${rangeLabel})${dimPart} dengan kapasitas stacking Tier 1 s/d Tier 4.`;
        }
    }

    function closeYardSettingsModal() {
        const modal = document.getElementById('modal-yard-settings');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // Close modals on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBlockSettingsModal();
            closeYardSettingsModal();
            closeShipmentPlotModal();
            closeDeletePlotModal();
            closeFifoSettingsModal();
            closeFifoVesselModal();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        dtEngineYard.init();
    });

    let toastTimeout;
    function showToast(title, message, isError = false) {
        if (typeof window.showAppToast === 'function') {
            window.showAppToast(title, message, isError ? 'error' : 'success');
        }
    }

    function showExportToast() {
        showToast('Export Matrix Yard', 'Laporan matrix okupansi yard sedang di-generate ke format Excel...');
    }
</script>
@endsection
