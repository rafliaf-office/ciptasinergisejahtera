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
        $activePlot = $blockModel->activePlot ?? ($currentBlock['active_plot'] ?? null);
        $allPlots = $blockModel->plots ?? ($currentBlock['plots'] ?? collect([]));
        $completedPlots = collect($allPlots)->filter(fn($p) => ($p->plot_status ?? '') === 'Completed');
        $hasOldPlotAlert = $completedPlots->isNotEmpty() && collect($blockContainers ?? [])->isNotEmpty();
        $curBlockKey = strtoupper($blockKey);
        $isThisFifoPrior = ($fifoQueue['priority_block_code'] ?? null) === $curBlockKey;
        $isThisFifoLocked = (!$isThisFifoPrior && ($fifoQueue['priority_remaining_count'] ?? 0) > 0 && ($currentBlock['category_type'] ?? '') === 'EMPTY');
    @endphp

    <!-- 1. Header Page Title & Breadcrumb -->
    <div class="d-flex flex-column gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-medium text-body-secondary mb-2">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('super.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('super.container_yard') }}" class="">Container Yard</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-body fw-semibold">{{ $currentBlock['code'] }} ({{ $depoName }})</span>
            </div>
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
                        @if($isThisFifoPrior)
                            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold btn-amber text-body animate-pulse shadow-sm">
                                <i class="fa-solid fa-star fs-2xs"></i> PRIORITAS FIFO (HABISKAN DULU)
                            </span>
                        @elseif($isThisFifoLocked)
                            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold bg-body-secondary text-body">
                                <i class="fa-solid fa-lock fs-2xs"></i> TERKUNCI FIFO (MENUNGGU SISA BLOK {{ $fifoQueue['priority_block_code'] ?? 'LAMA' }})
                            </span>
                        @endif
                    </div>
                    <p class="fs-sm text-body-secondary mt-1">{{ $currentBlock['desc'] }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Controls (Ditaruh di Bawah, Diurutkan dari Tombol Kembali Dulu) -->
        <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
            <!-- 1. Tombol Kembali (Urutan Pertama) -->
            <a href="{{ route('super.container_yard') }}" 
               class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer"
               title="Kembali ke Container Yard">
                <i class="fa-solid fa-arrow-left fs-xs"></i>
                <span>Kembali</span>
            </a>
            
            <!-- 2. Tempatkan Kontainer ke Blok Trigger -->
            <button type="button" 
                    onclick="openAddBlockDetailModal()"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-bold text-white bg-success rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tempatkan Kontainer</span>
            </button>

            <!-- 3. Plot Bongkaran Kapal Trigger -->
            <button type="button" 
                    onclick="openShipmentPlotModal({{ json_encode($currentBlock) }})"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-ship fs-xs"></i>
                <span>Plot Bongkaran Kapal</span>
            </button>

            <!-- 4. Atur Parameter Blok Trigger -->
            <button type="button" 
                    onclick="openBlockSettingsModal({{ json_encode($currentBlock) }})"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-sliders text-warning fs-xs"></i>
                <span>Atur Blok (Tier {{ $maxTier }})</span>
            </button>

            <!-- 5. Setelan FIFO Blok Trigger -->
            <button type="button" 
                    onclick="openFifoSettingsModal({{ json_encode($currentBlock) }})"
                    class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-success surface-soft-emerald border-success-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-sliders text-success fs-xs"></i>
                <span>Setelan FIFO</span>
            </button>

            <!-- 6. Denah 2D -->
            <a href="{{ $currentBlock['route_link'] }}" target="_blank" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-{{ $colorTheme }}-600 rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-map-location-dot fs-xs"></i>
                <span>Denah 2D</span>
            </a>
        </div>
    </div>

    <!-- 2. Interactive Block Navigation Switcher Bar (A s/d J) -->
    <div class="bg-body p-2 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center gap-2 overflow-x-auto">
        <span class="fs-xs fw-bold text-body-secondary text-uppercase ps-3 pe-1 flex-shrink-0">Pilih Blok:</span>
        @foreach($allBlocks as $k => $blk)
            @php
                $isCurrent = $k === $blockKey;
                $isBlkDepoA = $k <= 'E';
                $bColor = ($blk['category_type'] ?? '') === 'FULL' ? 'blue' : 'amber';
            @endphp
            <a href="{{ route('super.container_yard_block', $k) }}" 
               class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold flex-shrink-0 cursor-pointer {{ $isCurrent ? 'bg-' . $bColor . '-600 text-white shadow-sm' : 'bg-body-tertiary text-body-secondary border-secondary-subtle' }}">
                <span class="w-5 h-5 rounded-2 d-flex align-items-center justify-content-center fs-2xs fw-bold {{ $isCurrent ? 'bg-body text-white' : 'bg-' . $bColor . '-100 text-' . $bColor . '-700' }}">
                    {{ $k }}
                </span>
                <span>{{ $blk['code'] }}</span>
                <span class="fs-2xs opacity-70">({{ $isBlkDepoA ? 'Depo A' : 'Depo B' }})</span>
                @if($isCurrent)
                    <span class="w-1.5 h-1.5 rounded-pill bg-body animate-pulse"></span>
                @endif
            </a>
        @endforeach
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

    <!-- 4. DEDICATED SECTION: PLOTTING SHIPMENT BONGKARAN KAPAL -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden">
        <div class="position-absolute -right-8 -bottom-8 text-white pe-none">
            <i class="fa-solid fa-ship text-9xl"></i>
        </div>
        
        <div class="position-relative z-10 d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 pb-3 border-bottom border-primary-subtle">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill btn-indigo border-primary-subtle text-indigo fs-xs fw-bold mb-2">
                    <i class="fa-solid fa-anchor"></i>
                    <span>SISTEM ALOKASI SHIPMENT BONGKARAN KAPAL</span>
                </div>
                <h3 class="fs-4 fw-bold">Plotting Penumpukan per Shipment Bongkaran Kapal</h3>
                <p class="fs-xs text-indigo mt-1 max-w-2xl lh-lg">
                    Pengendalian tumpukan kargo di {{ $currentBlock['name'] }} untuk memastikan <strong>bongkaran lama tidak tertumpuk dengan bongkaran baru</strong>, sehingga proses pengeluaran kontainer (Delivery/Stripping) berjalan efisien tanpa perlu shifting/bongkar tumpukan berlebih.
                </p>
            </div>

            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <button type="button" 
                        onclick="openShipmentPlotModal({{ json_encode($currentBlock) }})"
                        class="px-3 py-2 rounded-3 btn-amber text-body fw-bold fs-xs shadow-lg d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Plot Shipment Baru ke Blok Ini</span>
                </button>
            </div>
        </div>

        @if($isThisFifoPrior)
        <div class="mt-3 p-3 rounded-4 btn-amber border-warning-subtle d-flex align-items-center justify-content-between gap-3 fs-xs text-warning">
            <div class="d-flex align-items-center gap-2">
                <span class="w-7 h-7 rounded-3 btn-amber text-body d-flex align-items-center justify-content-center fw-bold">
                    <i class="fa-solid fa-star fs-xs"></i>
                </span>
                <div>
                    <strong class="text-white fw-bold d-block">Status FIFO: Blok Prioritas Pengambilan Empty</strong>
                    <span>Kontainer empty di blok ini adalah prioritas pengeluaran pertama (bongkaran kapal lama). Pengambilan dari blok kapal lain terkunci sampai blok ini habis.</span>
                </div>
            </div>
            <span class="px-2 py-1 rounded-pill fs-2xs fw-bold btn-amber text-body flex-shrink-0">
                ⭐ Prioritas Aktif
            </span>
        </div>
        @elseif($isThisFifoLocked)
        <div class="mt-3 p-3 rounded-4 bg-danger text-white border-danger-subtle d-flex align-items-center justify-content-between gap-3 fs-xs text-danger">
            <div class="d-flex align-items-center gap-2">
                <span class="w-7 h-7 rounded-3 bg-danger text-white d-flex align-items-center justify-content-center fw-bold">
                    <i class="fa-solid fa-lock fs-xs"></i>
                </span>
                <div>
                    <strong class="text-white fw-bold d-block">Status FIFO: Terkunci (Bongkaran Kapal Baru)</strong>
                    <span>Pengambilan kontainer empty dari {{ $currentBlock['name'] }} tidak diizinkan sampai tumpukan kapal lama di {{ $fifoQueue['priority_block'] ?? 'Blok Lama' }} habis (sisa {{ $fifoQueue['priority_remaining_count'] ?? 0 }} box).</span>
                </div>
            </div>
            <a href="{{ route('super.container_yard_block', $fifoQueue['priority_block_code'] ?? 'A') }}" class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-body text-white flex-shrink-0">
                Buka {{ $fifoQueue['priority_block'] ?? 'Blok Prioritas' }} &rarr;
            </a>
        </div>
        @endif

        <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3 mt-3 position-relative z-10">
            
            <!-- Active Plot Card -->
            <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/15 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-white/10">
                        <span class="fs-xs fw-bold text-uppercase text-indigo d-flex align-items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-pill bg-emerald-400 animate-ping"></span>
                            <span>Plotting Aktif (Bongkaran Baru)</span>
                        </span>
                        @if($activePlot)
                            <span class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-emerald-400 text-success">
                                {{ $activePlot->plot_status }}
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-pill fs-2xs fw-medium bg-body text-indigo">
                                Kosong / Belum Ada Plot
                            </span>
                        @endif
                    </div>

                    @if($activePlot)
                        <div class="mt-3 bs-stack-3 fs-xs">
                            <div class="d-flex align-items-baseline justify-content-between">
                                <span class="text-indigo">Nama Kapal (Vessel):</span>
                                <strong class="fs-6 fw-bold text-white d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-ship text-warning fs-sm"></i>
                                    <span>{{ $activePlot->vessel_name }}</span>
                                </strong>
                            </div>
                            <div class="d-grid bs-cols-2 gap-2 p-3 app-modal-backdrop rounded-3">
                                <div>
                                    <span class="text-indigo d-block fs-2xs text-uppercase fw-semibold">Nomor Voyage</span>
                                    <strong class="text-white font-monospace fw-bold">{{ $activePlot->voyage_number }}</strong>
                                </div>
                                <div>
                                    <span class="text-indigo d-block fs-2xs text-uppercase fw-semibold">Nomor B/L / Shipment</span>
                                    <strong class="text-white font-monospace fw-bold">{{ $activePlot->shipment_number ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-indigo d-block fs-2xs text-uppercase fw-semibold">Tanggal Bongkaran</span>
                                    <strong class="text-success fw-bold">
                                        {{ $activePlot->discharge_date ? \Carbon\Carbon::parse($activePlot->discharge_date)->format('d F Y') : '-' }}
                                    </strong>
                                </div>
                                <div>
                                    <span class="text-indigo d-block fs-2xs text-uppercase fw-semibold">Alokasi Penumpukan</span>
                                    <strong class="text-warning fw-bold">{{ $activePlot->assigned_slots }}</strong>
                                </div>
                            </div>
                            <div class="p-3 bg-body rounded-3 border border-white/10">
                                <span class="text-indigo d-block fs-2xs fw-semibold text-uppercase mb-1">Instruksi Lapangan:</span>
                                <p class="text-indigo lh-lg fs-2xs fst-italic">
                                    "{{ $activePlot->notes ?? 'Alokasi plot bongkaran kapal baru.' }}"
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="py-3 text-center text-indigo">
                            <i class="fa-solid fa-ship fs-2 opacity-40 mb-2 d-block"></i>
                            <p class="fs-xs">Blok ini belum dialokasikan untuk shipment bongkaran tertentu.</p>
                            <button type="button" 
                                    onclick="openShipmentPlotModal({{ json_encode($currentBlock) }})" 
                                    class="mt-3 px-3 py-2 rounded-3 bg-body text-white fw-semibold fs-xs cursor-pointer">
                                + Plot Kapal Sekarang
                            </button>
                        </div>
                    @endif
                </div>

                @if($activePlot)
                <div class="mt-3 pt-3 border-top border-white/10 d-flex align-items-center justify-content-between fs-xs">
                    <form action="{{ route('super.container_yard_plot_status', $activePlot->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="plot_status" value="Completed">
                        <button type="submit" class="text-indigo d-flex align-items-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-check-double text-success"></i>
                            <span>Tandai Bongkaran Selesai</span>
                        </button>
                    </form>
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" onclick='openEditPlotModal(@json($activePlot))' class="text-warning fw-semibold cursor-pointer d-flex align-items-center gap-1">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Plot
                        </button>
                        <span class="text-white">|</span>
                        <button type="button" onclick='openDeletePlotModal(@json($activePlot))' class="text-danger fw-semibold cursor-pointer d-flex align-items-center gap-1" title="Hapus alokasi plot kapal jika tidak jadi bongkaran">
                            <i class="fa-solid fa-trash-can"></i> Hapus Plot
                        </button>
                    </div>
                </div>
                @endif
            </div>

            <!-- Historical / Protection Status Card -->
            <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/15 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-white/10">
                        <span class="fs-xs fw-bold text-uppercase text-indigo d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>Riwayat Bongkaran Terdahulu (Anti-Tumpukan)</span>
                        </span>
                        <span class="fs-2xs text-indigo">
                            {{ count($completedPlots) }} Riwayat
                        </span>
                    </div>

                    @if($completedPlots->isNotEmpty())
                        <div class="mt-3 bs-stack-2 max-h-48 overflow-y-auto pe-1">
                            @foreach($completedPlots as $cp)
                                <div class="p-3 app-modal-backdrop rounded-3 border border-white/10 d-flex align-items-start justify-content-between fs-xs">
                                    <div>
                                        <div class="fw-bold text-white d-flex align-items-center gap-2">
                                            <span>{{ $cp->vessel_name }}</span>
                                            <span class="text-indigo font-monospace fs-2xs">({{ $cp->voyage_number }})</span>
                                        </div>
                                        <div class="fs-2xs text-indigo mt-1">
                                            Bongkaran: {{ $cp->discharge_date ? \Carbon\Carbon::parse($cp->discharge_date)->format('d M Y') : '-' }} • {{ $cp->assigned_slots }}
                                        </div>
                                        @if($cp->notes)
                                            <p class="fs-2xs text-amber-200/90 mt-1 line-clamp-1 fst-italic">{{ $cp->notes }}</p>
                                        @endif
                                    </div>
                                    <span class="px-2 py-1 rounded-2 fs-2xs fw-bold bg-body text-indigo flex-shrink-0">
                                        Arsip
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        @if($hasOldPlotAlert)
                        <!-- Protective Warning Callout -->
                        <div class="mt-3 p-3 btn-amber border-warning-subtle rounded-3 text-warning fs-xs d-flex align-items-start gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-warning mt-1 fs-sm flex-shrink-0"></i>
                            <div class="lh-lg fs-2xs">
                                <strong>Peringatan Penumpukan Lapangan:</strong> Masih terdapat alokasi kargo lama. Pastikan operator crane menempatkan kontainer bongkaran kapal baru pada deret slot yang terpisah, agar saat delivery kontainer lama tidak tertutup kontainer baru.
                            </div>
                        </div>
                        @endif
                    @else
                        <div class="py-3 text-center text-indigo">
                            <i class="fa-solid fa-shield-halved fs-2 opacity-40 mb-2 d-block"></i>
                            <p class="fs-xs">Tidak ada konflik bongkaran lama. Seluruh slot di blok ini siap dimanfaatkan bebas.</p>
                        </div>
                    @endif
                </div>

                <div class="mt-3 pt-3 border-top border-white/10 fs-2xs text-indigo d-flex align-items-center justify-content-between">
                    <span>Stacking Policy: <strong>Tier 1 s/d Tier {{ $maxTier }}</strong></span>
                    <span>Metode: <strong>Separated Slot/Row Segregation</strong></span>
                </div>
            </div>

        </div>
    </div>

    <!-- DEDICATED SECTION: ATURAN FIFO & RIWAYAT RECORD PLOT KAPAL BLOK INI -->
    <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">
        
        <!-- Left: FIFO Settings Card for this Block -->
        <div class="bs-lg-col-span-4 bg-body rounded-4 border-secondary-subtle p-3 shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold">
                            <i class="fa-solid fa-sliders fs-sm"></i>
                        </div>
                        <div>
                            <h4 class="fs-xs fw-bold text-uppercase text-body">Aturan FIFO {{ $currentBlock['code'] }}</h4>
                            <span class="fs-2xs text-body-secondary">Konfigurasi Pengeluaran Empty</span>
                        </div>
                    </div>
                    <form action="{{ route('super.container_yard_block_fifo_toggle', $currentBlock['id'] ?? ($blockModel->id ?? 1)) }}" method="POST" class="d-inline">
                        @csrf
                        @php
                            $isFifoAct = (bool)($currentBlock['is_fifo_active'] ?? true);
                        @endphp
                        <button type="submit" 
                                title="{{ $isFifoAct ? 'Nonaktifkan FIFO di blok ini' : 'Aktifkan FIFO di blok ini' }}"
                                class="px-2 py-1 rounded-pill fs-2xs fw-bold border cursor-pointer {{ $isFifoAct ? 'border surface-soft-emerald text-success border-success-subtle' : 'border bg-body-tertiary text-body-secondary border-secondary-subtle' }}">
                            {{ $isFifoAct ? 'FIFO AKTIF' : 'NONAKTIF' }}
                        </button>
                    </form>
                </div>

                <div class="mt-3 bs-stack-3 fs-xs">
                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span class="text-body-secondary fw-medium">Mode Aturan:</span>
                        @php
                            $blkMode = $currentBlock['fifo_rule_mode'] ?? 'DISCHARGE_DATE';
                        @endphp
                        <strong class="fw-bold text-body fs-2xs">
                            @if($blkMode === 'DISCHARGE_DATE' || $blkMode === 'STRICT_FIFO')
                                Strict FIFO Kapal (Bongkaran)
                            @elseif($blkMode === 'MANUAL_PRIORITY')
                                Manual Priority Level
                            @elseif($blkMode === 'RECEIVING_DATE' || $blkMode === 'HYBRID_TIER_FIFO')
                                Hybrid Tier / Gate-In
                            @elseif($blkMode === 'RESERVATION_FIFO')
                                Customer Booking
                            @else
                                Balanced Turnover
                            @endif
                        </strong>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span class="text-body-secondary fw-medium">Prioritas Antrean:</span>
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                            <i class="fa-solid fa-star fs-2xs text-warning"></i>
                            <span>Level {{ $currentBlock['fifo_priority_level'] ?? 1 }}</span>
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span class="text-body-secondary fw-medium">Strictness:</span>
                        @if(($currentBlock['fifo_strictness'] ?? 'STRICT') === 'STRICT')
                            <span class="px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-rose text-danger border-danger-subtle">
                                STRICT LOCK
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-2 fs-2xs fw-bold text-uppercase surface-soft-amber text-warning border-warning-subtle">
                                WARNING ONLY
                            </span>
                        @endif
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span class="text-body-secondary fw-medium">Buffer Toleransi:</span>
                        <strong class="text-body font-monospace fw-bold">{{ $currentBlock['fifo_buffer_tolerance'] ?? 5 }} Box</strong>
                    </div>

                    <div class="p-3 bg-body-tertiary rounded-3 border-secondary-subtle">
                        <span class="text-body-secondary d-block fs-2xs fw-semibold text-uppercase mb-1">Catatan SOP:</span>
                        <p class="text-body-secondary fs-2xs lh-lg fst-italic">
                            "{{ $currentBlock['fifo_notes'] ?: 'Standar operasional FIFO untuk blok ini.' }}"
                        </p>
                    </div>

                    <div class="p-3 surface-soft-indigo rounded-3 border-primary-subtle">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-indigo fs-2xs fw-bold text-uppercase d-flex align-items-center gap-1">
                                <i class="fa-solid fa-ship fs-2xs"></i>
                                <span>Kapal FIFO Blok Ini</span>
                            </span>
                            <a href="{{ route('super.container_yard') }}" class="fs-2xs fw-bold text-indigo">
                                Kelola di FIFO Yard →
                            </a>
                        </div>
                        @if(isset($blockFifoVessels) && $blockFifoVessels->isNotEmpty())
                            <div class="bs-stack-1">
                                @foreach($blockFifoVessels as $bfv)
                                    <div class="d-flex align-items-center justify-content-between fs-2xs bg-body px-2 py-1 rounded-3 border-primary-subtle">
                                        <div class="d-flex align-items-center gap-2 text-truncate">
                                            <span class="font-monospace fw-bold text-warning">#{{ $bfv->fifo_order }}</span>
                                            <span class="fw-bold text-body text-truncate">{{ $bfv->vessel_name }}</span>
                                            @if($bfv->voyage_number)
                                                <span class="fs-2xs text-body-secondary font-monospace">({{ $bfv->voyage_number }})</span>
                                            @endif
                                        </div>
                                        <span class="px-2 py-1 rounded-2 fs-2xs fw-bold {{ $bfv->is_active ? 'surface-soft-emerald text-success' : 'bg-body-tertiary text-body-secondary' }}">
                                            {{ $bfv->is_active ? $bfv->strictness : 'OFF' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="fs-2xs text-body-secondary fst-italic">Belum ada kapal FIFO diatur pada blok ini.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-3 pt-3 border-top border-secondary-subtle">
                <button type="button" 
                        onclick="openFifoSettingsModal({{ json_encode($currentBlock) }})"
                        class="w-100 py-2 rounded-3 bg-success text-white fw-bold fs-xs shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Ubah Setelan Aturan FIFO</span>
                </button>
            </div>
        </div>

        <!-- Right: Comprehensive Table of Plot Records for this Block -->
        <div class="bs-lg-col-span-8 bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden d-flex flex-column justify-content-between">
            <div>
                <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
                    <div>
                        <h4 class="fs-xs fw-bold text-uppercase text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-ship text-indigo"></i>
                            <span>Record Plot Bongkaran Kapal di {{ $currentBlock['code'] }}</span>
                        </h4>
                        <span class="fs-2xs text-body-secondary">Seluruh riwayat segregasi kargo kapal sandar</span>
                    </div>
                    <button type="button" 
                            onclick="openShipmentPlotModal({{ json_encode($currentBlock) }})" 
                            class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>+ Plot Kapal</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-100 text-start fs-xs border-collapse">
                        <thead>
                            <tr class="bg-body-tertiary border-bottom border-secondary-subtle text-body-secondary fw-bold text-uppercase fs-2xs">
                                <th class="py-2 px-3">Kapal & Voyage</th>
                                <th class="py-2 px-3">Tgl Bongkaran</th>
                                <th class="py-2 px-3">Alokasi Slot</th>
                                <th class="py-2 px-3">Realisasi Kuota</th>
                                <th class="py-2 px-3 text-center">Status</th>
                                <th class="py-2 px-3 text-center">Aksi (CRUD)</th>
                            </tr>
                        </thead>
                        <tbody class="bs-divide-y">
                            @forelse($blockPlots as $plot)
                                @php
                                    $pct = $plot->target_teus > 0 ? min(100, round(($plot->current_teus / $plot->target_teus) * 100)) : 0;
                                @endphp
                                <tr class="">
                                    <td class="py-3 px-3">
                                        <div class="fw-bold text-body d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-ship text-indigo fs-xs"></i>
                                            <span>{{ $plot->vessel_name }}</span>
                                        </div>
                                        <div class="fs-2xs text-body-secondary font-monospace">
                                            {{ $plot->voyage_number }} • {{ $plot->shipment_number ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="py-3 px-3 text-nowrap">
                                        <div class="fw-semibold text-body">
                                            {{ $plot->discharge_date ? \Carbon\Carbon::parse($plot->discharge_date)->translatedFormat('d M Y') : '-' }}
                                        </div>
                                        <div class="fs-2xs text-body-secondary">
                                            {{ $plot->discharge_date ? \Carbon\Carbon::parse($plot->discharge_date)->diffForHumans() : '' }}
                                        </div>
                                    </td>

                                    <td class="py-3 px-3 fw-medium text-body-secondary">
                                        {{ $plot->assigned_slots ?: 'Semua Slot' }}
                                    </td>

                                    <td class="py-3 px-3 min-w-[120px]">
                                        <div class="d-flex align-items-center justify-content-between fs-2xs fw-bold mb-1">
                                            <span class="font-monospace text-body">{{ $plot->current_teus }}/{{ $plot->target_teus }} Box</span>
                                            <span class="text-indigo">{{ $pct }}%</span>
                                        </div>
                                        <div class="w-100 bg-body-tertiary rounded-pill h-1.5 overflow-hidden">
                                            <div class="btn-indigo h-1.5 rounded-pill" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </td>

                                    <td class="py-3 px-3 text-center text-nowrap">
                                        @if($plot->plot_status === 'Active')
                                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border-success-subtle">
                                                <span class="w-1.5 h-1.5 rounded-pill bg-success text-white"></span>
                                                <span>Active</span>
                                            </span>
                                        @elseif($plot->plot_status === 'Planning')
                                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                                                Planning
                                            </span>
                                        @else
                                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary border-secondary-subtle">
                                                Completed
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-3 text-center text-nowrap">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <!-- Quick Status Toggle -->
                                            <form action="{{ route('super.container_yard_plot_status', $plot->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="{{ $plot->plot_status === 'Active' ? 'Completed' : 'Active' }}">
                                                <button type="submit" 
                                                        title="{{ $plot->plot_status === 'Active' ? 'Tandai Selesai' : 'Aktifkan' }}"
                                                        class="w-6 h-6 rounded-2 {{ $plot->plot_status === 'Active' ? 'bg-body-tertiary text-body-secondary' : 'surface-soft-emerald text-success' }} d-flex align-items-center justify-content-center fs-2xs cursor-pointer">
                                                    <i class="fa-solid {{ $plot->plot_status === 'Active' ? 'fa-check' : 'fa-play' }}"></i>
                                                </button>
                                            </form>

                                            <!-- Edit Plot -->
                                            <button type="button" 
                                                    onclick='openEditPlotModal(@json($plot))'
                                                    title="Edit Plot"
                                                    class="w-6 h-6 rounded-2 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-2xs cursor-pointer">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <!-- Delete Plot -->
                                            <button type="button" 
                                                    onclick='openDeletePlotModal(@json($plot))'
                                                    title="Hapus Plot"
                                                    class="w-6 h-6 rounded-2 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-2xs cursor-pointer">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-3 text-center text-body-secondary">
                                        Belum ada record plot kapal di blok ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="p-3 border-top border-secondary-subtle bg-body-tertiary fs-2xs text-body-secondary d-flex align-items-center justify-content-between">
                <span>Total: <strong>{{ count($blockPlots ?? []) }}</strong> record alokasi kapal di {{ $currentBlock['code'] }}</span>
                <span>Audit trail aktif</span>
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
                                            $isOccupied = $cell['is_occupied'] ?? false;
                                            $cBox = $cell['container'] ?? null;
                                        @endphp
                                        @if($isOccupied)
                                            <!-- Occupied Cell (Red) -->
                                            <div onclick='openCellDetailModal(@json($cBox), {{ $s }}, {{ $r }}, {{ $t }})'
                                                 title="Row {{ $r }}, Slot {{ $s }}, Tier {{ $t }} - {{ $cBox['container_number'] ?? 'TERISI' }} (Klik untuk detail / pindah / keluarkan)"
                                                 class="w-100 min-h-[72px] min-h-[82px] text-white rounded-3 border-danger-subtle shadow-sm p-2 p-sm-2 d-flex flex-column justify-content-between cursor-pointer user-select-none group position-relative overflow-hidden">
                                                
                                                <!-- Top Info -->
                                                <div class="d-flex align-items-center justify-content-between fs-2xs fw-semibold text-white">
                                                    <span class="app-modal-backdrop px-2 py-1 rounded-2 font-monospace fw-bold">R{{ $r }}•S{{ $s }}</span>
                                                    <span class="d-flex align-items-center gap-1 fw-bold">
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
                                                 class="w-100 min-h-[72px] min-h-[82px] text-white rounded-3 border-success-subtle shadow-sm p-2 p-sm-2 d-flex flex-column justify-content-between cursor-pointer user-select-none group position-relative overflow-hidden">
                                                
                                                <!-- Top Info -->
                                                <div class="d-flex align-items-center justify-content-between fs-2xs fw-semibold text-white">
                                                    <span class="app-modal-backdrop px-2 py-1 rounded-2 font-monospace fw-bold">R{{ $r }}•S{{ $s }}</span>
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
                <div class="fs-xs text-body-secondary d-none d-lg-flex align-items-center gap-2 ms-1">
                    <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                    <span>Realtime Block Index (Tier 1 s/d Tier {{ $maxTier }})</span>
                </div>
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
        <div class="overflow-x-auto">
            <table class="w-100 text-start border-collapse min-w-[850px]">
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
                                <h3 class="fs-4 fw-bold text-body" id="modal-plot-title">Plotting Bongkaran Kapal - {{ $currentBlock['code'] }}</h3>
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
                    
                    <!-- Section 1: Identitas Vessel & Dokumen Pengapalan (3 Kolom Rapi) -->
                    <div class="bg-body-tertiary p-3 p-sm-4 rounded-4 border-secondary-subtle">
                        <h4 class="fs-xs fw-bold text-uppercase text-body-secondary d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <i class="fa-solid fa-anchor text-indigo"></i>
                            <span>1. Identitas Vessel & Dokumen Pengapalan (Blok {{ $currentBlock['code'] }})</span>
                        </h4>

                        <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                            <!-- Nama Kapal / Vessel -->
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

                            <!-- Nomor Voyage -->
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

                            <!-- Nomor Shipment / B/L -->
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

                    <!-- Section 2: Jadwal Sandar & Rencana Alokasi Slot Lapangan (4 Kolom Rapi) -->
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
                            {{ $currentBlock['key'] ?? 'A' }}
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fs-4 fw-bold text-body" id="modal-fifo-title">Setelan Aturan FIFO & Prioritas Antrean {{ $currentBlock['code'] }}</h3>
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

                <div class="p-3 max-h-[65vh] overflow-y-auto custom-modal-scrollbar">
                    <table class="w-100 text-start border-collapse fs-xs">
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
                <a id="btn-cell-detail" href="#" target="_blank" class="w-100 w-sm-auto py-2 px-3 rounded-3 fs-xs fw-bold text-indigo surface-soft-indigo border-primary-subtle cursor-pointer d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-arrow-up-right-from-square fs-xs"></i>
                    <span>Detail</span>
                </a>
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
        edit_url: `/super/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/edit`,
        detail_url: `/super/container/${item.hash_id || item.encrypted_id || item.id || item.container_id}/detail`,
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
                                        <a href="${item.edit_yard_url}" class="p-2 text-warning rounded-3" title="Pindahkan Posisi Stacking">
                                            <i class="fa-solid fa-location-crosshairs fs-xs"></i>
                                        </a>
                                    `}
                                    <a href="${item.detail_url}" class="p-2 text-indigo rounded-3" title="Lihat Detail Kontainer">
                                        <i class="fa-solid fa-eye fs-xs"></i>
                                    </a>
                                    <a href="${item.edit_url}" class="p-2 text-primary rounded-3" title="Edit Kontainer">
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
        const modalIds = ['modal-block-settings', 'modal-shipment-plot', 'modal-fifo-settings', 'modal-delete-plot'];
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

    // ============================================
    // MODAL HANDLERS: PLOTTING BONGKARAN KAPAL
    // ============================================
    function openShipmentPlotModal(block) {
        const modal = document.getElementById('modal-shipment-plot');
        const form = document.getElementById('form-shipment-plot');
        const title = document.getElementById('modal-plot-title');
        const submitText = document.getElementById('plot-submit-text');
        const archiveContainer = document.getElementById('plot-archive-container');
        const id = (block && (block.id || block.key)) || '{{ $blockModel->id ?? $blockKey }}';

        if (!modal || !form) return;

        form.action = `/super/container/yard/block/${id}/plot`;
        if (title) title.innerText = `Plotting Bongkaran Kapal Baru - {{ $currentBlock['code'] }}`;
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
        const archiveContainer = document.getElementById('plot-archive-container');

        if (!modal || !form) return;

        form.action = `/super/container/yard/plot/${plot.id}/update`;

        window.currentEditingPlot = plot;
        const deleteWrap = document.getElementById('plot-delete-btn-wrap');
        if (deleteWrap) deleteWrap.classList.remove('d-none');

        if (title) title.innerText = `Edit Plotting Kapal - ${plot.vessel_name}`;
        if (submitText) submitText.innerText = 'Simpan Perubahan Plot Kapal';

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

    function closeShipmentPlotModal() {
        const modal = document.getElementById('modal-shipment-plot');
        if (modal) modal.classList.add('d-none');
        syncModalScrollLock();
    }

    // ============================================
    // MODAL HANDLERS: DELETE PLOT KAPAL
    // ============================================
    function openDeletePlotModal(plot) {
        const modal = document.getElementById('modal-delete-plot');
        const form = document.getElementById('form-delete-plot');
        if (!modal || !form || !plot) return;

        form.action = `/super/container/yard/plot/${plot.id}/delete`;

        document.getElementById('delete-plot-vessel').innerText = plot.vessel_name || 'Vessel';
        document.getElementById('delete-plot-voyage').innerText = plot.voyage_number || '-';
        document.getElementById('delete-plot-block').innerText = '{{ $currentBlock['code'] }}';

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
        const id = (block && (block.id || block.key || block.block_code)) || '{{ $blockModel->id ?? $blockKey }}';

        if (!modal || !form) return;

        form.action = `/super/container/yard/block/${id}/fifo`;
        if (title) title.innerText = `Setelan Aturan FIFO & Prioritas Antrean - ${block.code || block.name || ('Blok ' + id)}`;
        if (badge) badge.innerText = block.key || block.block_code || '{{ $currentBlock['key'] ?? 'A' }}';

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

        if (modal.parentElement !== document.body) document.body.appendChild(modal);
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

        if (modal.parentElement !== document.body) document.body.appendChild(modal);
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
            detailLink.href = cBox.detail_url || `/super/container/${cBox.hash_id || cBox.id}/detail`;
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
            closeShipmentPlotModal();
            closeDeletePlotModal();
            closeFifoSettingsModal();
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
