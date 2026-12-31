@extends('layouts.main')
@section('title', $title ?? 'Cipta Sinergi Sejahtera - Blok Depo')

@section('content')
<div class="bg-body min-vh-100 py-3 py-sm-5" x-data="{ 
    activeTab: '{{ $activeTab ?? 'all' }}',
    activeTier: 'all', 
    selectedCell: null,
    showModal: false,
    
    switchTab(tab) {
        this.activeTab = tab;
        this.activeTier = 'all';
        if (window.history.pushState) {
            const url = new URL(window.location);
            if (tab === 'all') {
                url.searchParams.delete('tab');
            } else {
                url.searchParams.set('tab', tab);
            }
            window.history.pushState({}, '', url);
        }
        // Smooth scroll to top of content area on tab switch
        window.scrollTo({ top: 0, behavior: 'smooth' });
    },

    openCell(container, r, s, t, isOccupied, blockName) {
        this.selectedCell = {
            container: container,
            row: r,
            slot: s,
            tier: t,
            isOccupied: isOccupied,
            blockName: blockName
        };
        this.showModal = true;
    },

    init() {
        const params = new URLSearchParams(window.location.search);
        const tabParam = params.get('tab');
        const validBlocks = [{!! collect(array_keys($blocks))->map(fn($k) => "'" . addslashes($k) . "'")->implode(',') !!}];
        if (tabParam && validBlocks.includes(tabParam.toUpperCase())) {
            this.activeTab = tabParam.toUpperCase();
        }
    }
}">
    <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5">
        
        {{-- ========================================================= --}}
        {{-- 1. TOP NAVTABS BAR                                        --}}
        {{-- ========================================================= --}}
        <div class="mb-3 d-flex flex-column align-items-center">
            <div class="w-100">
                <div class="bg-body-tertiary p-2 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-start justify-content-lg-center gap-2 overflow-x-auto scrollbar-none">
                    
                    {{-- Tab 0: Semua Blok (Overview) --}}
                    <button type="button"
                            @click="switchTab('all')"
                            :class="activeTab === 'all' ? 'bg-[#1b3a82] text-white shadow-sm font-bold' : 'text-body-secondary fw-semibold'"
                            class="px-3 py-2 fs-xs rounded-3 text-nowrap cursor-pointer d-flex align-items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Semua Blok</span>
                    </button>

                    <div class="h-5 w-px bg-body-secondary mx-1 flex-shrink-0"></div>

                    {{-- Tabs 1..13: Individual Blocks (A through M) --}}
                    @foreach ($blocks as $code => $b)
                        <button type="button"
                                @click="switchTab('{{ $code }}')"
                                :class="activeTab === '{{ $code }}' ? 'bg-[#1b3a82] text-white shadow-sm font-bold' : 'text-body-secondary fw-semibold'"
                                class="px-3 py-2 fs-xs rounded-3 text-nowrap cursor-pointer d-flex align-items-center gap-2">
                            <span>{{ $code }}</span>
                            @if ($b['occupied_count'] > 0)
                                <span class="w-2 h-2 rounded-pill bg-danger text-white d-inline-block"></span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ========================================================= --}}
        {{-- 2. TAB CONTENT: SEMUA BLOK (EXACT MATCH TO REFERENCE)     --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'all'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             {!! ($activeTab ?? 'all') === 'all' ? '' : 'style="display: none;"' !!}>
            
            {{-- Grid 2 Kolom untuk Semua Blok Depo --}}
            <div class="d-grid bs-cols-1 bs-md-cols-2 gap-y-16 gap-x-8 align-items-start justify-items-center w-100">
                @foreach ($blocks as $code => $b)
                <div class="w-100 d-flex flex-column align-items-center">
                    {{-- Block Title --}}
                    <h2 class="fs-4 fw-bold text-body text-center mb-2">
                        {{ $b['name'] }}
                    </h2>

                    {{-- Action Button --}}
                    <div class="d-flex justify-content-center mb-3">
                        <button type="button"
                                @click="switchTab('{{ $code }}')" 
                                class="d-inline-block bg-[#1b3a82] text-white fw-bold py-2 px-3 rounded-2 fs-sm shadow-sm text-center cursor-pointer">
                            {{ $b['name'] }}
                        </button>
                    </div>

                    {{-- Yard Stacking 2D Grid --}}
                    <div class="d-flex justify-content-center w-100 overflow-x-auto">
                        <div class="inline-grid bg-black gap-1 border border-black" 
                             style="grid-template-columns: repeat({{ $b['slots'] }}, max-content);">
                            @for ($r = 1; $r <= $b['rows']; $r++)
                                @for ($s = 1; $s <= $b['slots']; $s++)
                                    @php
                                        $cell = $b['grid'][$r][$s] ?? null;
                                        $isOccupied = $cell['is_occupied'] ?? false;
                                        $colorClass = $isOccupied ? 'bg-[#dc2626]' : 'bg-[#00a651]';
                                    @endphp
                                    <button type="button"
                                            @click="switchTab('{{ $code }}')"
                                            title="{{ $b['name'] }} - Row {{ $r }}, Slot {{ $s }} ({{ $isOccupied ? 'Terisi / Occupied' : 'Slot Ready - Tersedia ' . $b['max_tier'] . ' Tier' }})"
                                            class="w-7 h-3.5 w-8 h-4 w-9 h-4.5 {{ $colorClass }} d-block cursor-pointer">
                                    </button>
                                @endfor
                            @endfor
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- 3. TAB CONTENT: INDIVIDUAL BLOCK DETAILS (A through M)    --}}
        {{-- ========================================================= --}}
        @foreach ($blocks as $code => $b)
        <div x-show="activeTab === '{{ $code }}'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             {!! ($activeTab ?? 'all') === $code ? '' : 'style="display: none;"' !!}>
            
            {{-- Breadcrumb & Back Action --}}
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-3">
                <button type="button" 
                        @click="switchTab('all')" 
                        class="d-inline-flex align-items-center fs-sm fw-bold text-indigo cursor-pointer">
                    <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Semua Blok Depo
                </button>

                {{-- Mini Block Quick Switcher --}}
                <div class="d-flex flex-wrap align-items-center gap-1 bg-body-tertiary p-2 rounded-3 border border-secondary-subtle">
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase px-2">Pilih Blok:</span>
                    @foreach ($blocks as $bKey => $bItem)
                        <button type="button"
                                @click="switchTab('{{ $bKey }}')" 
                                class="px-2 py-1 fs-xs fw-bold rounded-2 cursor-pointer {{ $code === $bKey ? 'bg-[#1b3a82] text-white shadow-sm' : 'text-body-secondary' }}">
                            {{ $bKey }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Block Header Banner --}}
            <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 mb-3">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-3">
                            <h1 class="fs-2 fw-bold text-body">
                                {{ $b['name'] }}
                            </h1>
                            <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-cyan text-indigo border border-info-subtle">
                                {{ $b['slots'] }} Slot × {{ $b['rows'] }} Row × {{ $b['max_tier'] }} Tier
                            </span>
                        </div>
                        <p class="fs-sm text-body-secondary mt-1">
                            Monitoring tata letak penumpukan petikemas {{ $b['max_tier'] }} tingkat (Tier 1 s/d Tier {{ $b['max_tier'] }}) di Yard Depo CSS.
                        </p>
                    </div>

                    {{-- Key Stats Cards --}}
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                        <div class="bg-body-tertiary border border-secondary-subtle rounded-3 p-3 text-center">
                            <div class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Kapasitas</div>
                            <div class="fs-4 fw-bold text-body">{{ $b['total_capacity'] }} <span class="fs-xs fw-normal text-body-secondary">Box</span></div>
                        </div>
                        <div class="surface-soft-rose border border-danger-subtle rounded-3 p-3 text-center">
                            <div class="fs-xs fw-semibold text-danger text-uppercase">Terisi</div>
                            <div class="fs-4 fw-bold text-danger">{{ $b['occupied_count'] }} <span class="fs-xs fw-normal text-danger">Box</span></div>
                        </div>
                        <div class="surface-soft-emerald border border-success-subtle rounded-3 p-3 text-center">
                            <div class="fs-xs fw-semibold text-success text-uppercase">Tersedia</div>
                            <div class="fs-4 fw-bold text-success">{{ $b['available_capacity'] }} <span class="fs-xs fw-normal text-success">Slot</span></div>
                        </div>
                        <div class="surface-soft-cyan border border-info-subtle rounded-3 p-3 text-center">
                            <div class="fs-xs fw-semibold text-primary text-uppercase">Utilisasi</div>
                            <div class="fs-4 fw-bold text-indigo">{{ $b['occupancy_pct'] }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tier Navigation Tabs --}}
            <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 mb-3">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 pb-3 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-sm fw-bold text-body">Tingkat Penumpukan (Tier):</span>
                        <span class="fs-xs text-body-secondary">Standar {{ $b['max_tier'] }} Tier</span>
                    </div>
                    
                    {{-- Tier Filter Buttons --}}
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" @click="activeTier = 'all'"
                                :class="activeTier === 'all' ? 'btn-indigo text-white shadow-sm' : 'bg-body-tertiary text-body-secondary'"
                                class="px-3 py-2 fs-xs fw-bold rounded-2 cursor-pointer">
                            Semua Tier (1 - {{ $b['max_tier'] }})
                        </button>
                        @for ($t = $b['max_tier']; $t >= 1; $t--)
                        <button type="button" @click="activeTier = {{ $t }}"
                                :class="activeTier === {{ $t }} ? 'btn-indigo text-white shadow-sm' : 'bg-body-tertiary text-body-secondary'"
                                class="px-3 py-2 fs-xs fw-bold rounded-2 cursor-pointer">
                            Tier {{ $t }} {{ $t === $b['max_tier'] ? '(Atas)' : ($t === 1 ? '(Dasar)' : '') }}
                        </button>
                        @endfor
                    </div>
                </div>

                {{-- Legend --}}
                <div class="d-flex flex-wrap align-items-center gap-3 pt-3 fs-xs text-body-secondary">
                    <div class="d-flex align-items-center gap-2">
                        <span class="w-4 h-4 rounded-1 bg-[#dc2626] border border-black d-inline-block"></span>
                        <span class="fw-medium text-body-secondary">Terisi (Occupied / Stacking Kontainer)</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="w-4 h-4 rounded-1 bg-[#00a651] border border-black d-inline-block"></span>
                        <span class="fw-medium text-body-secondary">Slot Ready / Tersedia (Available Ground/Stack Slot)</span>
                    </div>
                    <div class="text-body-secondary">| Klik pada kotak untuk melihat detail posisi kontainer</div>
                </div>
            </div>

            {{-- Tiers Display Section --}}
            <div class="bs-stack-5 mb-3">
                @for ($t = $b['max_tier']; $t >= 1; $t--)
                @php $tData = $b['tiers_data'][$t] ?? null; @endphp
                <div x-show="activeTier === 'all' || activeTier === {{ $t }}" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3">
                    
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2 mb-3 pb-3 border-bottom border-secondary-subtle">
                        <div class="d-flex align-items-center gap-3">
                            <span class="w-8 h-8 rounded-3 bg-[#1b3a82] text-white fw-bold fs-sm d-flex align-items-center justify-content-center shadow-sm">
                                T{{ $t }}
                            </span>
                            <div>
                                <h3 class="fs-6 fw-bold text-body">
                                    {{ $tData['name'] ?? ('Tier ' . $t) }} 
                                    <span class="fs-xs fw-normal text-body-secondary">
                                        {{ $t === $b['max_tier'] ? '(Tingkat Tertinggi / Top Stacking)' : ($t === 1 ? '(Tingkat Dasar / Ground Base)' : '(Tingkat ' . $t . ')') }}
                                    </span>
                                </h3>
                                <p class="fs-xs text-body-secondary">Dimensi Grid: {{ $b['slots'] }} Slot (Kolom) × {{ $b['rows'] }} Row (Baris)</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 fs-xs">
                            <span class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary fw-semibold">
                                Terisi: <strong class="text-danger">{{ $tData['occupied_count'] ?? 0 }}</strong> / {{ $b['ground_slots'] }}
                            </span>
                            <span class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary fw-semibold">
                                Keterisian: <strong class="text-indigo">{{ $tData['occupancy_pct'] ?? 0 }}%</strong>
                            </span>
                        </div>
                    </div>

                    {{-- Yard Stacking Grid for this Tier --}}
                    <div class="d-flex flex-column align-items-center justify-content-center py-3 overflow-x-auto">
                        {{-- Slot Column Indicators (Top) --}}
                        <div class="d-flex flex-row mb-1 ms-3 ms-sm-5">
                            @for ($s = 1; $s <= $b['slots']; $s++)
                                <div class="w-10 w-14 w-16 text-center fs-2xs fw-bold text-body-secondary">
                                    S{{ $s }}
                                </div>
                            @endfor
                        </div>

                        <div class="d-flex flex-row align-items-center">
                            {{-- Row Indicators (Left) --}}
                            <div class="d-flex flex-column me-1 me-sm-2">
                                @for ($r = 1; $r <= $b['rows']; $r++)
                                    <div class="h-6 h-8 h-9 d-flex align-items-center justify-content-end fs-2xs fw-bold text-body-secondary pe-1">
                                        R{{ $r }}
                                    </div>
                                @endfor
                            </div>

                            {{-- Grid Cells --}}
                            <div class="inline-grid bg-black gap-1 border border-black"
                                 style="grid-template-columns: repeat({{ $b['slots'] }}, minmax(0, 1fr));">
                                @for ($r = 1; $r <= $b['rows']; $r++)
                                    @for ($s = 1; $s <= $b['slots']; $s++)
                                        @php
                                            $cell = $tData['grid'][$r][$s] ?? null;
                                            $isOccupied = $cell['is_occupied'] ?? false;
                                            $container = $cell['container'] ?? null;
                                            $bgColor = $isOccupied ? 'bg-[#dc2626]' : 'bg-[#00a651]';
                                        @endphp
                                        <button type="button"
                                                @click="openCell({{ json_encode($container) }}, {{ $r }}, {{ $s }}, {{ $t }}, {{ $isOccupied ? 'true' : 'false' }}, '{{ addslashes($b['name']) }}')"
                                                class="w-10 h-6 w-14 h-8 w-16 h-9 {{ $bgColor }} d-flex align-items-center justify-content-center text-white fs-2xs fw-bold cursor-pointer group position-relative">
                                            @if ($isOccupied)
                                                <span class="text-truncate px-1 fs-2xs">
                                                    {{ $container->container_number ?? 'FULL' }}
                                                </span>
                                            @else
                                                <span class="opacity-0 fs-2xs text-white">
                                                    R{{ $r }}S{{ $s }}
                                                </span>
                                            @endif
                                        </button>
                                    @endfor
                                @endfor
                            </div>
                        </div>
                    </div>

                </div>
                @endfor
            </div>

            {{-- Active Containers Table in this Block --}}
            <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden mb-3">
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div>
                        <h3 class="fs-5 fw-bold text-body">Daftar Kontainer Aktif di {{ $b['name'] }}</h3>
                        <p class="fs-xs text-body-secondary">Data posisi slot, baris, dan tingkat susun kontainer</p>
                    </div>
                    <div class="fs-xs fw-semibold text-body-secondary">
                        Total: <span class="fw-bold text-indigo">{{ $b['containers']->count() }} Kontainer</span>
                    </div>
                </div>

                @if ($b['containers']->isEmpty())
                    <div class="p-3 text-center text-body-secondary">
                        <svg class="w-12 h-12 mx-auto text-light mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <p class="fs-sm fw-medium">Belum ada kontainer yang dialokasikan di {{ $b['name'] }}.</p>
                        <p class="fs-xs text-body-secondary mt-1">Semua slot (Tier 1 s/d Tier {{ $b['max_tier'] }}) berstatus kosong / tersedia.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="w-100 bs-divide-y fs-xs text-nowrap">
                            <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase">
                                <tr>
                                    <th scope="col" class="px-3 py-3 text-start">No. Kontainer</th>
                                    <th scope="col" class="px-3 py-3 text-start">Ukuran</th>
                                    <th scope="col" class="px-3 py-3 text-start">Customer</th>
                                    <th scope="col" class="px-3 py-3 text-center">Posisi Stacking</th>
                                    <th scope="col" class="px-3 py-3 text-center">Grade</th>
                                    <th scope="col" class="px-3 py-3 text-center">Status</th>
                                    <th scope="col" class="px-3 py-3 text-start">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="bs-divide-y bg-body">
                                @foreach ($b['containers'] as $bc)
                                <tr class="">
                                    <td class="px-3 py-3 fw-bold text-body">
                                        {{ $bc->container_number ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3 fw-medium text-body-secondary">
                                        {{ $bc->size ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3 text-body-secondary">
                                        {{ $bc->customer_name ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3 text-center fw-semibold">
                                        @if ($bc->parsed_row && $bc->parsed_slot)
                                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs surface-soft-cyan text-indigo border border-info-subtle font-monospace">
                                                R{{ $bc->parsed_row }} - S{{ $bc->parsed_slot }} - T{{ $bc->parsed_tier ?? 1 }}
                                            </span>
                                        @else
                                            <span class="text-body-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="px-2 py-1 rounded-2 fs-2xs fw-bold bg-body-tertiary text-body">
                                            {{ $bc->grade ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        @php
                                            $st = strtolower($bc->status ?? '');
                                            $stBadge = in_array($st, ['full', 'loaded']) ? 'surface-soft-amber text-warning' : (in_array($st, ['empty', 'kosong']) ? 'surface-soft-cyan text-primary' : 'surface-soft-emerald text-success');
                                        @endphp
                                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase {{ $stBadge }}">
                                            {{ $bc->status ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-body-secondary max-w-xs text-truncate">
                                        {{ $bc->note ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
        @endforeach

    </div>

    {{-- ========================================================= --}}
    {{-- 4. CELL DETAIL MODAL                                      --}}
    {{-- ========================================================= --}}
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="position-fixed inset-0 z-50 d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3"
         style="display: none;">
        
        <div @click.away="showModal = false" 
             class="bg-body rounded-4 shadow-lg border border-secondary-subtle max-w-md w-100 p-3 text-start">
            
            <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-2">
                    <span class="w-3 h-3 rounded-pill" :class="selectedCell?.isOccupied ? 'bg-danger text-white' : 'bg-success"></span>
                    <h3 class="fs-5 fw-bold text-body" x-text="'Detail Posisi ' + (selectedCell?.blockName || 'Blok')">
                    </h3>
                </div>
                <button @click="showModal = false" class="text-body-secondary fs-5 fw-bold cursor-pointer">&times;</button>
            </div>

            <div class="py-3 bs-stack-3 fs-sm">
                <div class="bg-body-tertiary p-3 rounded-3 border border-secondary-subtle d-grid bs-cols-3 text-center">
                    <div>
                        <div class="fs-xs fw-semibold text-body-secondary">Row (Baris)</div>
                        <div class="fs-6 fw-bold text-body" x-text="'R' + selectedCell?.row"></div>
                    </div>
                    <div>
                        <div class="fs-xs fw-semibold text-body-secondary">Slot (Kolom)</div>
                        <div class="fs-6 fw-bold text-body" x-text="'S' + selectedCell?.slot"></div>
                    </div>
                    <div>
                        <div class="fs-xs fw-semibold text-body-secondary">Tier (Tingkat)</div>
                        <div class="fs-6 fw-bold text-indigo" x-text="'T' + selectedCell?.tier"></div>
                    </div>
                </div>

                <template x-if="selectedCell?.isOccupied && selectedCell?.container">
                    <div class="bs-stack-2 pt-2">
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
                            <span class="text-body-secondary fw-medium">Nomor Kontainer:</span>
                            <span class="fw-bold text-body" x-text="selectedCell?.container?.container_number || '-'"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
                            <span class="text-body-secondary fw-medium">Ukuran:</span>
                            <span class="fw-semibold text-body" x-text="selectedCell?.container?.size || '-'"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
                            <span class="text-body-secondary fw-medium">Customer:</span>
                            <span class="fw-semibold text-body" x-text="selectedCell?.container?.customer_name || '-'"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
                            <span class="text-body-secondary fw-medium">Status / Kondisi:</span>
                            <span class="fw-semibold text-body text-uppercase" x-text="(selectedCell?.container?.status || '-') + ' / ' + (selectedCell?.container?.grade || '-')"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-body-secondary fw-medium">Catatan:</span>
                            <span class="text-body-secondary fs-xs" x-text="selectedCell?.container?.note || '-'"></span>
                        </div>
                    </div>
                </template>

                <template x-if="selectedCell?.isOccupied && !selectedCell?.container">
                    <div class="text-center py-3">
                        <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-rose text-danger">
                            Status: Stacking Terisi (Occupied)
                        </span>
                        <p class="fs-xs text-body-secondary mt-2">
                            Slot ini sedang terisi kontainer aktif pada tingkat Tier <span x-text="selectedCell?.tier"></span>.
                        </p>
                    </div>
                </template>

                <template x-if="!selectedCell?.isOccupied">
                    <div class="text-center py-3">
                        <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success">
                            Status: Slot Ready / Tersedia (Available)
                        </span>
                        <p class="fs-xs text-body-secondary mt-2">
                            Slot ini dapat digunakan untuk penumpukan petikemas baru pada tingkat Tier <span x-text="selectedCell?.tier"></span>.
                        </p>
                    </div>
                </template>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex justify-content-end">
                <button type="button" @click="showModal = false"
                        class="px-3 py-2 bg-[#1b3a82] text-white fw-bold rounded-3 fs-xs cursor-pointer">
                    Tutup
                </button>
            </div>

        </div>
    </div>

</div>
@endsection