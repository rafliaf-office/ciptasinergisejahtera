@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $defaultBack = route('super.master_data.container');

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif (request()->filled('from')) {
        if (request('from') === 'detail') {
            $backUrl = route('super.master_data.container.detail', encrypt_id($container['id']));
        } elseif (request('from') === 'customer_containers' && !empty($container['customer_id'])) {
            $backUrl = route('super.customer_containers', encrypt_id($container['customer_id']));
        } else {
            $backUrl = route('super.master_data.container');
        }
    } elseif ($previousUrl && $previousUrl !== $currentUrl && !str_contains($previousUrl, '/edit-yard') && !str_contains($previousUrl, '/update-yard')) {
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
                <span class="text-indigo">Alokasi Yard</span>
            </div>
            <h1 class="fs-3 fw-bold text-body mt-1">Update Posisi Yard Kontainer</h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                <i class="fa-solid fa-location-dot"></i> Yard Slot Allocation
            </span>
            <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-xmark text-body-secondary"></i>
                <span>Batal</span>
            </button>
        </div>
    </div>

    <!-- 2. Container Info Card Summary -->
    <div class="bg-body rounded-4 shadow-sm border border-secondary-subtle overflow-hidden">
        <div class="p-3 text-white d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-12 h-12 rounded-3 bg-body d-flex align-items-center justify-content-center text-white fs-4">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 fw-bold font-monospace">{{ $container['container_number'] }}</span>
                        @if($container['status'] == 'Available')
                            <span class="px-2 py-1 rounded-pill fs-xs fw-medium bg-success text-white text-success border border-success-subtle">
                                {{ $container['status'] }}
                            </span>
                        @elseif($container['status'] == 'Full / Loaded')
                            <span class="px-2 py-1 rounded-pill fs-xs fw-medium bg-primary text-white text-primary border border-info-subtle">
                                {{ $container['status'] }}
                            </span>
                        @elseif($container['status'] == 'Empty')
                            <span class="px-2 py-1 rounded-pill fs-xs fw-medium bg-secondary text-light border border-secondary-subtle">
                                {{ $container['status'] }}
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-pill fs-xs fw-medium bg-danger text-white text-danger border border-danger-subtle">
                                {{ $container['status'] }}
                            </span>
                        @endif
                    </div>
                    <p class="fs-xs text-indigo mt-1 d-flex align-items-center gap-2">
                        <span>{{ $container['customer'] ?? '-' }}</span>
                        <span>•</span>
                        <span>{{ $container['size'] ?? '-' }}</span>
                        <span>•</span>
                        <span>Seal: <strong class="font-monospace text-white">{{ $container['seal'] ?? '-' }}</strong></span>
                    </p>
                </div>
            </div>

            <!-- Current Position Tag -->
            <div class="bg-body border border-white/15 px-3 py-2 rounded-3 text-start text-md-end">
                <span class="fs-2xs text-uppercase fw-bold text-indigo d-block">Posisi Saat Ini</span>
                <span class="fs-6 fw-bold text-white font-monospace">
                    {{ $container['blok'] }} | Row {{ $container['row'] }} | Tier {{ $container['tier'] }}
                </span>
            </div>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.container_update_yard', $container['id']) }}" method="POST" class="p-3 p-sm-5 bs-stack-4">
            @csrf
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- Yard Grid: Blok, Row, Tier -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <!-- Blok -->
                <div>
                    <label for="edit-yard-blok" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Blok Yard <span class="text-danger">*</span>
                    </label>
                    <select id="edit-yard-blok" name="blok" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                        @foreach(['A' => '3 Slot × 6 Row', 'B' => '5 Slot × 6 Row', 'C' => '2 Slot × 6 Row', 'D' => '2 Slot × 6 Row', 'E' => '3 Slot × 3 Row', 'F' => '5 Slot × 5 Row', 'G' => '3 Slot × 3 Row', 'H' => '4 Slot × 3 Row', 'I' => '5 Slot × 4 Row', 'J' => '4 Slot × 3 Row', 'K' => '5 Slot × 7 Row', 'L' => '4 Slot × 6 Row', 'M' => '4 Slot × 3 Row'] as $bCode => $bSpec)
                            @php $bName = 'Blok ' . $bCode; @endphp
                            <option value="{{ $bName }}" {{ ($container['blok'] ?? '') == $bName || ($container['block'] ?? '') == $bName ? 'selected' : '' }}>
                                {{ $bName }} ({{ $bSpec }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Row -->
                <div>
                    <label for="edit-yard-row" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Row (Baris 01-20) <span class="text-danger">*</span>
                    </label>
                    <select id="edit-yard-row" name="row" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                        @for($r = 1; $r <= 20; $r++)
                            @php $rowVal = sprintf('%02d', $r); @endphp
                            <option value="{{ $rowVal }}" {{ (string)$container['row'] === (string)$rowVal || (int)$container['row'] === $r ? 'selected' : '' }}>
                                Row {{ $rowVal }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Tier -->
                <div>
                    <label for="edit-yard-tier" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Tier (Tingkat Tumpukan 1-5) <span class="text-danger">*</span>
                    </label>
                    <select id="edit-yard-tier" name="tier" required onchange="updateTierVisual(this.value)" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-bold">
                        <option value="1" {{ (string)$container['tier'] === '1' ? 'selected' : '' }}>Tier 1 (Dasar Tanah)</option>
                        <option value="2" {{ (string)$container['tier'] === '2' ? 'selected' : '' }}>Tier 2 (Tumpukan 2)</option>
                        <option value="3" {{ (string)$container['tier'] === '3' ? 'selected' : '' }}>Tier 3 (Tumpukan 3)</option>
                        <option value="4" {{ (string)$container['tier'] === '4' ? 'selected' : '' }}>Tier 4 (Tumpukan 4)</option>
                        <option value="5" {{ (string)$container['tier'] === '5' ? 'selected' : '' }}>Tier 5 (Top Stack)</option>
                    </select>
                </div>
            </div>

            <!-- Visual Stacking Guide -->
            <div class="surface-soft-indigo p-3 rounded-3 border border-primary-subtle">
                <div class="d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo mb-2">
                    <span class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-layer-group text-indigo"></i>
                        <span>Visualisasi Tingkat Tumpukan Kontainer:</span>
                    </span>
                    <span id="tier-preview-label" class="fw-bold text-indigo">Tier {{ $container['tier'] }} Selected</span>
                </div>
                <div class="d-flex gap-2 h-4">
                    <div id="tier-bar-1" class="flex-grow-1 rounded-2 btn-indigo"></div>
                    <div id="tier-bar-2" class="flex-grow-1 rounded-2 {{ (int)$container['tier'] >= 2 ? 'btn-indigo' : 'bg-indigo-200' }} "></div>
                    <div id="tier-bar-3" class="flex-grow-1 rounded-2 {{ (int)$container['tier'] >= 3 ? 'btn-indigo' : 'bg-indigo-200' }} "></div>
                    <div id="tier-bar-4" class="flex-grow-1 rounded-2 {{ (int)$container['tier'] >= 4 ? 'btn-indigo' : 'bg-indigo-200' }} "></div>
                    <div id="tier-bar-5" class="flex-grow-1 rounded-2 {{ (int)$container['tier'] >= 5 ? 'btn-indigo' : 'bg-indigo-200' }} "></div>
                </div>
                <div class="d-flex justify-content-between fs-2xs text-body-secondary fw-medium mt-2 px-1">
                    <span>Tier 1 (Ground)</span>
                    <span>Tier 2</span>
                    <span>Tier 3</span>
                    <span>Tier 4</span>
                    <span>Tier 5 (Top)</span>
                </div>
            </div>

            <!-- Keterangan & Catatan Kondisi -->
            <div>
                <label for="edit-yard-keterangan" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                    Keterangan & Catatan Kondisi Lapangan
                </label>
                <textarea id="edit-yard-keterangan" name="keterangan" rows="4" placeholder="Tambahkan catatan relokasi slot yard, instruksi crane, inspeksi fisik kontainer..."
                    class="w-100 px-3 py-3 bg-body border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400">{{ $container['keterangan'] ?? '' }}</textarea>
            </div>

            <!-- Action Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2"></i> Batal & Kembali
                </button>

                <button type="submit" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Posisi Yard</span>
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function updateTierVisual(tierVal) {
        const tier = parseInt(tierVal) || 1;
        document.getElementById('tier-preview-label').innerText = `Tier ${tier} Selected`;
        for (let i = 1; i <= 5; i++) {
            const bar = document.getElementById(`tier-bar-${i}`);
            if (i <= tier) {
                bar.className = "flex-grow-1 rounded-2 btn-indigo";
            } else {
                bar.className = "flex-grow-1 rounded-2 bg-indigo-200";
            }
        }
    }
</script>
@endsection
