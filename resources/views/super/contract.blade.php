@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3">
    <!-- ========================================================================= -->
    <!-- 1. BREADCRUMB & HEADER BAR -->
    <!-- ========================================================================= -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer') }}" class="">Pelanggan</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-indigo fw-bold">Kontrak & Kesepakatan Tarif</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-2">
                <span class="w-10 h-10 rounded-3 btn-indigo text-indigo d-flex align-items-center justify-content-center fs-5 shadow-sm">
                    <i class="fa-solid fa-file-contract"></i>
                </span>
                <span>Kontrak Pelanggan (Barang Kargo & Kontainer)</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Kelola perjanjian legal, penyesuaian tarif khusus kargo/kontainer, masa bebas (free days), dan jangka waktu masa berlaku kontrak pelanggan.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" data-href="{{ route('super.contract_export_excel') }}" class="px-3 py-2 rounded-3 bg-body text-body-secondary border border-secondary-subtle fw-semibold fs-xs d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-excel text-success fs-sm"></i>
                <span>Export Excel</span>
            </button>

            <button type="button" onclick="openCreateContractModal()" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-600/20 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Buat Kontrak Baru</span>
            </button>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. ALERTS -->
    <!-- ========================================================================= -->
    <!-- ========================================================================= -->
    <!-- 3. KPI SUMMARY STATS CARDS -->
    <!-- ========================================================================= -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Card 1: Total Kontrak Aktif -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">Kontrak Aktif</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <span class="fs-3 fw-bold text-body">{{ $kpi['active_contracts'] ?? 0 }}</span>
                        <span class="fs-2xs fw-semibold text-body-secondary">dari {{ $kpi['total_contracts'] ?? 0 }} MOU</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs">
                <span class="text-body-secondary">Total Plafon Kredit:</span>
                <span class="fw-bold font-monospace text-indigo">Rp {{ number_format(($kpi['total_credit_limit'] ?? 0) / 1000000, 0) }} Juta</span>
            </div>
        </div>

        <!-- Card 2: Perlu Perpanjangan (< 30 Hari) -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">Segera Berakhir</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <span class="fs-3 fw-bold text-warning">{{ $kpi['expiring_contracts'] ?? 0 }}</span>
                        <span class="fs-2xs fw-semibold text-warning surface-soft-amber px-2 py-1 rounded-2">&le; 30 Hari</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-4 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs">
                <span class="text-body-secondary">Expired / Selesai:</span>
                <span class="fw-bold text-danger">{{ $kpi['expired_contracts'] ?? 0 }} Kontrak</span>
            </div>
        </div>

        <!-- Card 3: Kontrak Layanan Kontainer -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">Layanan Kontainer</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <span class="fs-3 fw-bold text-primary">{{ $kpi['container_contracts'] ?? 0 }}</span>
                        <span class="fs-2xs fw-semibold text-body-secondary">MOU Depo</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-4 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs">
                <span class="text-body-secondary">Dry, Reefer, Lo-Lo, M&R</span>
                <span class="fw-semibold text-primary d-flex align-items-center gap-1"><i class="fa-solid fa-circle-check fs-2xs"></i> Aktif</span>
            </div>
        </div>

        <!-- Card 4: Kontrak Penanganan Kargo -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">Layanan Kargo & Gudang</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <span class="fs-3 fw-bold text-success">{{ $kpi['cargo_contracts'] ?? 0 }}</span>
                        <span class="fs-2xs fw-semibold text-body-secondary">MOU Kargo</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-4 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                    <i class="fa-solid fa-dolly"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs">
                <span class="text-body-secondary">Breakbulk, CFS, Tonase, Lashing</span>
                <span class="fw-semibold text-success d-flex align-items-center gap-1"><i class="fa-solid fa-circle-check fs-2xs"></i> Siap</span>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. FILTER & SEARCH TOOLBAR -->
    <!-- ========================================================================= -->
    <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
        <form method="GET" action="{{ route('super.contract') }}" class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-12 gap-3 align-items-center">
            
            <!-- Search Input -->
            <div class="bs-lg-col-span-4 position-relative">
                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                    <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                </div>
                <input autocomplete="off" type="search" name="search" value="{{ $currentSearch }}" placeholder="Cari No. Kontrak, Nama Customer, PIC..."
                    class="w-100 ps-3 pe-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
            </div>

            <!-- Filter Tipe Kontrak -->
            <div class="bs-lg-col-span-2">
                <select name="type" onchange="this.form.submit()" class="w-100 py-2 px-3 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body-secondary fw-medium cursor-pointer">
                    <option value="all" {{ $currentType === 'all' ? 'selected' : '' }}>Semua Tipe Kontrak</option>
                    <option value="hybrid" {{ $currentType === 'hybrid' ? 'selected' : '' }}>Kombinasi (Kontainer + Kargo)</option>
                    <option value="container" {{ $currentType === 'container' ? 'selected' : '' }}>Khusus Kontainer</option>
                    <option value="cargo" {{ $currentType === 'cargo' ? 'selected' : '' }}>Khusus Barang Kargo</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div class="bs-lg-col-span-2">
                <select name="status" onchange="this.form.submit()" class="w-100 py-2 px-3 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body-secondary fw-medium cursor-pointer">
                    <option value="all" {{ $currentStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="expiring_soon" {{ $currentStatus === 'expiring_soon' ? 'selected' : '' }}>Segera Berakhir (&le; 30 Hari)</option>
                    <option value="expired" {{ $currentStatus === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                    <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft MOU</option>
                    <option value="terminated" {{ $currentStatus === 'terminated' ? 'selected' : '' }}>Diterminasi</option>
                </select>
            </div>

            <!-- Filter Customer -->
            <div class="bs-lg-col-span-3">
                <select name="customer_id" onchange="this.form.submit()" class="w-100 py-2 px-3 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body-secondary fw-medium cursor-pointer">
                    <option value="all" {{ $currentCustomerId === 'all' ? 'selected' : '' }}>Semua Customer</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust['id'] }}" {{ (string)$currentCustomerId === (string)$cust['id'] ? 'selected' : '' }}>
                            {{ $cust['name'] }} ({{ $cust['customer_code'] ?? 'CUST' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Reset -->
            <div class="bs-lg-col-span-1 d-flex justify-content-end">
                <button type="button" data-href="{{ route('super.contract') }}" title="Reset Filter" class="border-0 w-100 py-2 px-3 fs-xs bg-body-tertiary text-body-secondary rounded-3 fw-bold d-flex align-items-center justify-content-center gap-1 text-center">
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>

        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. MAIN CONTRACTS TABLE / CARDS -->
    <!-- ========================================================================= -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-2">
                <span class="fs-xs fw-bold text-body text-uppercase">Daftar Kontrak Perjanjian</span>
                <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-indigo text-indigo">{{ count($contracts) }} Data</span>
            </div>
            <div class="fs-2xs text-body-secondary">
                Pembaruan real-time tarif & masa berlaku
            </div>
        </div>

        @if(empty($contracts))
        <div class="text-center py-3 px-3">
            <div class="w-16 h-16 rounded-4 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center mx-auto fs-3 mb-3">
                <i class="fa-solid fa-file-circle-xmark"></i>
            </div>
            <h3 class="fs-6 fw-bold text-body-secondary">Tidak ada kontrak ditemukan</h3>
            <p class="fs-xs text-body-secondary max-w-sm mx-auto mt-1">Coba sesuaikan kata kunci pencarian atau filter yang Anda pilih di atas, atau buat kontrak baru.</p>
            <button type="button" onclick="openCreateContractModal()" class="mt-3 px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow-sm d-inline-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Buat Kontrak Baru</span>
            </button>
        </div>
        @else
        <div class="table-responsive">
            <table class="w-100 text-start fs-xs border-collapse text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle text-body-secondary fw-bold text-uppercase fs-2xs">
                        <th class="py-3 px-3">No. Kontrak & Judul</th>
                        <th class="py-3 px-3">Customer & PIC</th>
                        <th class="py-3 px-3">Tipe Kontrak</th>
                        <th class="py-3 px-3">Jangka Waktu & Sisa Hari</th>
                        <th class="py-3 px-3">Ketentuan & Free Days</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @foreach($contracts as $c)
                    @php
                        $remaining = $c['remaining_days'] ?? 0;
                        $rates = $c['rates_data'] ?? [];
                        $cRates = $rates['container'] ?? [];
                        $gRates = $rates['cargo'] ?? [];
                    @endphp
                    <tr class="group">
                        
                        <!-- 1. Nomor Kontrak & Judul -->
                        <td class="py-3 px-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="w-9 h-9 rounded-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-center fw-bold fs-xs shadow-sm flex-shrink-0 mt-1">
                                    <i class="fa-solid fa-file-contract"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="font-monospace fw-bold text-body fs-xs">{{ $c['contract_number'] }}</span>
                                        @if(!empty($c['auto_renewal']))
                                            <span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle" title="Auto-Renewal Aktif">
                                                <i class="fa-solid fa-rotate fs-2xs"></i> Auto
                                            </span>
                                        @endif
                                    </div>
                                    <p class="fw-semibold text-body-secondary fs-xs mt-1 line-clamp-1 max-w-xs" title="{{ $c['title'] }}">
                                        {{ $c['title'] }}
                                    </p>
                                    <span class="fs-2xs text-body-secondary d-block mt-1">
                                        Termin: <strong>{{ $c['payment_terms'] }}</strong> | Deposit: <strong>Rp {{ number_format(($c['deposit_amount'] ?? 0)/1000000, 0) }} Juta</strong>
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- 2. Customer & PIC -->
                        <td class="py-3 px-3">
                            <div class="bs-stack-1">
                                <span class="fw-bold text-body fs-xs d-block">
                                    {{ $c['customer_name'] }}
                                </span>
                                <div class="d-flex align-items-center gap-2 fs-2xs text-body-secondary">
                                    <i class="fa-solid fa-user-tie text-body-secondary fs-2xs"></i>
                                    <span>{{ $c['pic_name'] ?: 'PIC Operasional' }}</span>
                                </div>
                                <span class="fs-2xs text-body-secondary font-monospace d-block">
                                    {{ $c['pic_contact'] ?: '-' }}
                                </span>
                            </div>
                        </td>

                        <!-- 3. Tipe Kontrak -->
                        <td class="py-3 px-3">
                            @if($c['contract_type'] === 'hybrid')
                                <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                                    <i class="fa-solid fa-layer-group fs-2xs"></i>
                                    <span>Kombinasi (Kontainer + Kargo)</span>
                                </span>
                            @elseif($c['contract_type'] === 'container')
                                <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-cyan text-primary border border-info-subtle">
                                    <i class="fa-solid fa-boxes-stacked fs-2xs"></i>
                                    <span>Kontainer Depo</span>
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                                    <i class="fa-solid fa-dolly fs-2xs"></i>
                                    <span>Barang Kargo</span>
                                </span>
                            @endif
                        </td>

                        <!-- 4. Jangka Waktu & Sisa Hari -->
                        <td class="py-3 px-3">
                            <div>
                                <span class="fw-semibold text-body-secondary fs-xs d-block font-monospace">
                                    {{ date('d M Y', strtotime($c['start_date'])) }} &rarr; {{ date('d M Y', strtotime($c['end_date'])) }}
                                </span>
                                <div class="mt-1 d-flex align-items-center gap-2">
                                    @if($remaining > 30)
                                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle d-flex align-items-center gap-1">
                                            <i class="fa-solid fa-hourglass-half fs-2xs"></i> Sisa {{ $remaining }} Hari
                                        </span>
                                    @elseif($remaining >= 0)
                                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle d-flex align-items-center gap-1 animate-pulse">
                                            <i class="fa-solid fa-triangle-exclamation fs-2xs"></i> Sisa {{ $remaining }} Hari (Segera Berakhir)
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-rose text-danger border border-danger-subtle d-flex align-items-center gap-1">
                                            <i class="fa-solid fa-circle-xmark fs-2xs"></i> Kedaluwarsa ({{ abs($remaining) }} hr lalu)
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- 5. Ketentuan & Ringkasan Tarif -->
                        <td class="py-3 px-3">
                            <div class="bs-stack-1 fs-2xs">
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 surface-soft-emerald text-success fw-bold fs-2xs border border-success-subtle">
                                    <i class="fa-solid fa-gift fs-2xs"></i> Free Storage: {{ $c['free_storage_days'] ?? 0 }} Hari
                                </span>
                                
                                @if(in_array($c['contract_type'], ['container', 'hybrid']) && !empty($cRates['storage_20ft']))
                                <div class="text-body-secondary fs-2xs">
                                    <span class="text-body-secondary">20'/40':</span> 
                                    <strong>Rp {{ number_format($cRates['storage_20ft']/1000, 0) }}k / {{ number_format(($cRates['storage_40ft'] ?? 45000)/1000, 0) }}k</strong>
                                </div>
                                @endif

                                @if(in_array($c['contract_type'], ['cargo', 'hybrid']) && !empty($gRates['warehouse_storage_ton']))
                                <div class="text-body-secondary fs-2xs">
                                    <span class="text-body-secondary">Kargo/Ton:</span> 
                                    <strong>Rp {{ number_format($gRates['warehouse_storage_ton']/1000, 0) }}k/hr</strong>
                                </div>
                                @endif
                            </div>
                        </td>

                        <!-- 6. Status Badge -->
                        <td class="py-3 px-3 text-center">
                            @if($c['status'] === 'active')
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-success text-white"></span> Aktif
                                </span>
                            @elseif($c['status'] === 'expiring_soon')
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill btn-amber"></span> Segera Berakhir
                                </span>
                            @elseif($c['status'] === 'expired')
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-rose text-danger border border-danger-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-danger text-white"></span> Kedaluwarsa
                                </span>
                            @elseif($c['status'] === 'draft')
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-secondary"></span> Draft MOU
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-secondary"></span> Diterminasi
                                </span>
                            @endif
                        </td>

                        <!-- 7. Action Buttons -->
                        <td class="py-3 px-3 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                
                                <!-- Tombol Detail Modal -->
                                <button type="button" onclick="openDetailModal({{ json_encode($c) }})" title="Lihat Detail & Matriks Tarif"
                                    class="w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                                    <i class="fa-solid fa-eye fs-xs"></i>
                                </button>

                                <!-- Tombol Edit Modal -->
                                <button type="button" onclick="openEditContractModal({{ json_encode($c) }})" title="Edit Kontrak & Tarif"
                                    class="w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                                    <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                </button>

                                <!-- Tombol Quick Renew -->
                                <button type="button" onclick="openRenewModal({{ json_encode($c) }})" title="Perpanjang Kontrak (Quick Renewal)"
                                    class="w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                                    <i class="fa-solid fa-arrow-rotate-right fs-xs"></i>
                                </button>

                                <!-- Tombol Cetak / PDF Preview -->
                                <button type="button" data-href="{{ route('super.contract_print', $c['id']) }}" data-target="_blank" title="Cetak Dokumen MOU Ringkasan"
                                    class="border-0 w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-print fs-xs"></i>
                                </button>

                                <!-- Tombol Hapus / Terminasi -->
                                <button type="button" onclick="openDeleteModal('{{ $c['id'] }}', '{{ $c['contract_number'] }}', '{{ $c['customer_name'] }}')" title="Hapus Kontrak"
                                    class="w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                                    <i class="fa-solid fa-trash fs-xs"></i>
                                </button>

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 1: FORM BUAT / EDIT KONTRAK PELANGGAN -->
<!-- ========================================================================= -->
<div id="modalContractForm" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-4xl w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in my-3">
        
        <!-- Header Modal -->
        <div class="px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-4 btn-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo fs-5">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h3 id="modalFormTitle" class="fs-6 fw-bold text-white">Buat Kontrak Baru Pelanggan</h3>
                    <p class="fs-xs text-indigo-200/80 mt-1">Konfigurasi jangka waktu, hak istimewa, dan matriks penyesuaian tarif</p>
                </div>
            </div>
            <button type="button" onclick="closeContractFormModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form id="contractMainForm" method="POST" action="{{ route('super.contract_store') }}" enctype="multipart/form-data" class="p-3 bs-stack-4 max-h-[75vh] overflow-y-auto custom-scrollbar">
            @csrf
            <div id="formMethodContainer"></div>

            <!-- TAB / SECTION SELECTOR IN FORM -->
            <div class="d-flex align-items-center gap-2 border-bottom border-secondary-subtle pb-3">
                <button type="button" onclick="switchFormTab('tab-general')" id="btn-tab-general" class="form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white">
                    1. Identitas & Legalitas
                </button>
                <button type="button" onclick="switchFormTab('tab-rates')" id="btn-tab-rates" class="form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body-tertiary text-body-secondary">
                    2. Matriks Penyesuaian Tarif
                </button>
                <button type="button" onclick="switchFormTab('tab-terms')" id="btn-tab-terms" class="form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body-tertiary text-body-secondary">
                    3. Syarat, Berkas & Catatan
                </button>
            </div>

            <!-- ================= FORM TAB 1: IDENTITAS & LEGALITAS ================= -->
            <div id="form-tab-general" class="bs-stack-4">
                
                <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                    <!-- Nomor Kontrak -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nomor Kontrak / MOU <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" id="form_contract_number" name="contract_number" required placeholder="CTR/MRTS/2026/0001"
                                class="flex-grow-1 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                            <button type="button" onclick="generateContractNumber()" class="px-3 py-2 fs-xs fw-bold bg-body-tertiary text-body-secondary rounded-3 flex-shrink-0 cursor-pointer" title="Generate Otomatis">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Auto
                            </button>
                        </div>
                    </div>

                    <!-- Pilih Customer -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Pilih Customer / Partner <span class="text-danger">*</span>
                        </label>
                        <select id="form_customer_id" name="customer_id" required onchange="handleCustomerSelect(this)"
                            class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body fw-semibold cursor-pointer">
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust['id'] }}" data-name="{{ $cust['name'] }}" data-pic="{{ $cust['pic_name'] ?? '' }}" data-phone="{{ $cust['phone'] ?? '' }}">
                                    {{ $cust['name'] }} ({{ $cust['customer_code'] ?? 'CUST' }})
                                </option>
                            @endforeach
                            <option value="custom">Customer Baru / Lainnya (Input Manual)</option>
                        </select>
                        <input type="hidden" id="form_customer_name" name="customer_name" value="">
                    </div>
                </div>

                <!-- Judul Kontrak -->
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Judul Perjanjian Kontrak <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="form_title" name="title" required placeholder="Contoh: Kontrak Layanan Depo Penumpukan Kontainer & Pergudangan Kargo PT Meratus"
                        class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
                </div>

                <!-- Tipe Kontrak & PIC -->
                <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Ruang Lingkup / Tipe Kontrak <span class="text-danger">*</span>
                        </label>
                        <select id="form_contract_type" name="contract_type" required onchange="updateRateTabsVisibility(this.value)"
                            class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 fw-bold text-indigo cursor-pointer">
                            <option value="hybrid">Kombinasi (Kontainer + Kargo)</option>
                            <option value="container">Khusus Kontainer</option>
                            <option value="cargo">Khusus Barang Kargo</option>
                        </select>
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">PIC Customer</label>
                        <input type="text" id="form_pic_name" name="pic_name" placeholder="Nama PIC Penanggung Jawab"
                            class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">Kontak / Telepon PIC</label>
                        <input type="text" id="form_pic_contact" name="pic_contact" placeholder="+62 812-xxxx-xxxx"
                            class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <!-- Periode Tanggal & Durasi -->
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle bs-stack-3">
                    <div class="fs-xs fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-indigo"></i>
                        <span>Jangka Waktu Berlaku & Ketentuan Finansial</span>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-4 gap-3">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" id="form_start_date" name="start_date" value="{{ date('Y-m-d') }}" required onchange="calculateDuration()"
                                class="w-100 px-3 py-2 fs-xs bg-body border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input type="date" id="form_end_date" name="end_date" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required onchange="calculateDuration()"
                                class="w-100 px-3 py-2 fs-xs bg-body border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Masa Bebas (Free Days)</label>
                            <div class="position-relative">
                                <input type="number" id="form_free_storage_days" name="free_storage_days" value="5" min="0" max="30"
                                    class="w-100 px-3 py-2 pe-3 fs-xs fw-bold bg-body border border-secondary-subtle rounded-3">
                                <span class="position-absolute right-3 top-2 fs-2xs fw-bold text-body-secondary">Hari</span>
                            </div>
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Termin Pembayaran (TOP)</label>
                            <select id="form_payment_terms" name="payment_terms"
                                class="w-100 px-3 py-2 fs-xs bg-body border border-secondary-subtle rounded-3 fw-semibold cursor-pointer">
                                <option value="Net 30">Net 30 Hari</option>
                                <option value="Net 14">Net 14 Hari</option>
                                <option value="Net 60">Net 60 Hari</option>
                                <option value="Cash in Advance">Cash in Advance (Lunas di Muka)</option>
                                <option value="DP 50% / Net 30">DP 50% / Net 30</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Uang Jaminan / Deposit (IDR)</label>
                            <input type="number" id="form_deposit_amount" name="deposit_amount" value="25000000" step="1000000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Plafon Kredit Maksimal (IDR)</label>
                            <input type="number" id="form_credit_limit" name="credit_limit" value="200000000" step="5000000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Status Kontrak</label>
                            <select id="form_status" name="status"
                                class="w-100 px-3 py-2 fs-xs bg-body border border-secondary-subtle rounded-3 fw-bold text-body cursor-pointer">
                                <option value="active">Aktif</option>
                                <option value="draft">Draft MOU</option>
                                <option value="expiring_soon">Segera Berakhir</option>
                                <option value="expired">Kedaluwarsa</option>
                                <option value="terminated">Diterminasi</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-1">
                        <input type="checkbox" id="form_auto_renewal" name="auto_renewal" value="1" class="border w-4 h-4 text-indigo rounded-2 border-secondary-subtle">
                        <label for="form_auto_renewal" class="fs-xs fw-semibold text-body-secondary cursor-pointer">
                            Aktifkan Perpanjangan Otomatis (Auto-Renewal) saat masa berlaku berakhir
                        </label>
                    </div>
                </div>

            </div>

            <!-- ================= FORM TAB 2: MATRIKS PENYESUAIAN TARIF ================= -->
            <div id="form-tab-rates" class="d-none bs-stack-4">
                
                <!-- Sub-toggle for Container / Cargo -->
                <div class="p-3 rounded-4 surface-soft-indigo border border-primary-subtle fs-xs text-indigo d-flex align-items-start gap-2">
                    <i class="fa-solid fa-calculator text-indigo fs-sm mt-1"></i>
                    <div>
                        <span class="fw-bold d-block">Pengaturan Tarif Khusus (Disepakati Bersama)</span>
                        <p class="text-indigo-800/80 fs-2xs">Tarif di bawah ini akan menggantikan tarif standar depo untuk customer ini pada saat pembuatan order, invoicing, dan billing storage.</p>
                    </div>
                </div>

                <!-- Bagian 1: Tarif Kontainer -->
                <div id="section-container-rates" class="bs-stack-3">
                    <h4 class="fs-xs fw-bold text-uppercase text-body d-flex align-items-center gap-2 border-bottom border-secondary-subtle pb-2">
                        <i class="fa-solid fa-boxes-stacked text-primary"></i>
                        <span>1. Matriks Tarif Layanan Kontainer</span>
                    </h4>

                    <!-- Storage Breakdown (Full & Empty) -->
                    <div>
                        <span class="fs-2xs fw-bold text-body-secondary d-block mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-layer-group text-indigo fs-xs"></i> Tarif Penumpukan (Storage) Per Box / Hari
                        </span>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-4 gap-3">
                            <div class="surface-soft-indigo p-2 rounded-3 border border-primary-subtle">
                                <label class="d-block fs-2xs fw-bold text-indigo mb-1">Storage Full 20' (Rp/hr)</label>
                                <input type="number" id="rate_storage_full_20" name="storage_full_20" value="20000" step="1000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>

                            <div class="surface-soft-indigo p-2 rounded-3 border border-primary-subtle">
                                <label class="d-block fs-2xs fw-bold text-indigo mb-1">Storage Full 40' (Rp/hr)</label>
                                <input type="number" id="rate_storage_full_40" name="storage_full_40" value="40000" step="1000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>

                            <div class="surface-soft-cyan p-2 rounded-3 border border-info-subtle">
                                <label class="d-block fs-2xs fw-bold text-primary mb-1">Storage Empty 20' (Rp/hr)</label>
                                <input type="number" id="rate_storage_empty_20" name="storage_empty_20" value="10000" step="1000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>

                            <div class="surface-soft-cyan p-2 rounded-3 border border-info-subtle">
                                <label class="d-block fs-2xs fw-bold text-primary mb-1">Storage Empty 40' (Rp/hr)</label>
                                <input type="number" id="rate_storage_empty_40" name="storage_empty_40" value="20000" step="1000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>
                        </div>
                    </div>

                    <!-- LOLO Breakdown (Full & Empty) -->
                    <div>
                        <span class="fs-2xs fw-bold text-body-secondary d-block mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-truck-ramp-box text-success fs-xs"></i> Tarif Lo-Lo (Lift On / Lift Off) Per Box
                        </span>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-4 gap-3">
                            <div class="surface-soft-emerald p-2 rounded-3 border border-success-subtle">
                                <label class="d-block fs-2xs fw-bold text-success mb-1">LoLo Full 20' (Rp/box)</label>
                                <input type="number" id="rate_lift_on_full_20" name="lift_on_full_20" value="220000" step="5000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>

                            <div class="surface-soft-emerald p-2 rounded-3 border border-success-subtle">
                                <label class="d-block fs-2xs fw-bold text-success mb-1">LoLo Full 40' (Rp/box)</label>
                                <input type="number" id="rate_lift_on_full_40" name="lift_on_full_40" value="320000" step="5000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>

                            <div class="surface-soft-emerald p-2 rounded-3 border border-success-subtle">
                                <label class="d-block fs-2xs fw-bold text-success mb-1">LoLo Empty 20' (Rp/box)</label>
                                <input type="number" id="rate_lift_on_empty_20" name="lift_on_empty_20" value="100000" step="5000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>

                            <div class="surface-soft-emerald p-2 rounded-3 border border-success-subtle">
                                <label class="d-block fs-2xs fw-bold text-success mb-1">LoLo Empty 40' (Rp/box)</label>
                                <input type="number" id="rate_lift_on_empty_40" name="lift_on_empty_40" value="160000" step="5000"
                                    class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body border border-secondary-subtle rounded-3">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Container Services -->
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-4 gap-3 pt-1">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Penumpukan 45' (Rp/hr)</label>
                            <input type="number" id="rate_storage_45ft" name="storage_45ft" value="55000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Penumpukan Reefer (Rp/hr)</label>
                            <input type="number" id="rate_storage_reefer" name="storage_reefer" value="75000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Plug-in Listrik Reefer (Rp/hr)</label>
                            <input type="number" id="rate_plugin_monitoring" name="plugin_monitoring" value="120000" step="5000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <input type="hidden" id="rate_storage_20ft" name="storage_20ft" value="20000">
                            <input type="hidden" id="rate_storage_40ft" name="storage_40ft" value="40000">
                            <input type="hidden" id="rate_lolo_20ft" name="lolo_20ft" value="100000">
                            <input type="hidden" id="rate_lolo_40ft" name="lolo_40ft" value="160000">
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Cuci Water Wash (Rp/box)</label>
                            <input type="number" id="rate_water_wash" name="water_wash" value="45000" step="5000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Cuci Chemical Wash (Rp/box)</label>
                            <input type="number" id="rate_chemical_wash" name="chemical_wash" value="110000" step="5000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Diskon Repair M&R IICL (%)</label>
                            <input type="number" id="rate_repair_discount" name="repair_discount" value="15" min="0" max="100"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Tarif Barang Kargo -->
                <div id="section-cargo-rates" class="bs-stack-3 pt-2">
                    <h4 class="fs-xs fw-bold text-uppercase text-body d-flex align-items-center gap-2 border-bottom border-secondary-subtle pb-2">
                        <i class="fa-solid fa-dolly text-success"></i>
                        <span>2. Matriks Tarif Layanan Barang Kargo & Pergudangan</span>
                    </h4>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-4 gap-3">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Sewa Gudang Tertutup (Rp/Ton/hr)</label>
                            <input type="number" id="rate_warehouse_storage_ton" name="warehouse_storage_ton" value="18000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Sewa Lapangan Terbuka (Rp/Ton/hr)</label>
                            <input type="number" id="rate_yard_storage_ton" name="yard_storage_ton" value="12000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Handling Bongkar Muat (Rp/Ton)</label>
                            <input type="number" id="rate_handling_in_out_ton" name="handling_in_out_ton" value="45000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Stripping/Stuffing (Rp/m³)</label>
                            <input type="number" id="rate_stripping_stuffing_cbm" name="stripping_stuffing_cbm" value="35000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Lashing & Choking (Rp/Unit)</label>
                            <input type="number" id="rate_lashing_choking" name="lashing_choking" value="125000" step="5000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Handling Forklift (Rp/Ton)</label>
                            <input type="number" id="rate_forklift_handling_ton" name="forklift_handling_ton" value="25000" step="1000"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>

                        <div>
                            <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Surcharge Kargo Bahaya DG (%)</label>
                            <input type="number" id="rate_dg_surcharge" name="dg_surcharge" value="20" min="0" max="100"
                                class="w-100 px-3 py-2 fs-xs font-monospace fw-bold bg-body-tertiary border border-secondary-subtle rounded-3">
                        </div>
                    </div>
                </div>

            </div>

            <!-- ================= FORM TAB 3: SYARAT, BERKAS & CATATAN ================= -->
            <div id="form-tab-terms" class="d-none bs-stack-4">
                
                <!-- Upload Dokumen PDF -->
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Unggah Dokumen MOU / Salinan Kontrak (PDF/DOC)
                    </label>
                    <div class="d-flex align-items-center gap-3">
                        <input type="file" id="form_document_file" name="document_file" accept=".pdf,.doc,.docx"
                            class="w-100 fs-xs text-body-secondary cursor-pointer">
                    </div>
                    <p class="fs-2xs text-body-secondary mt-1">Format file didukung: PDF, DOC, DOCX. Maksimal ukuran 15 MB.</p>
                </div>

                <!-- Syarat & Ketentuan -->
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Syarat & Ketentuan Khusus (SLA Operasional)
                    </label>
                    <textarea id="form_terms_and_conditions" name="terms_and_conditions" rows="3" placeholder="Tuliskan pasal-pasal kesepakatan operasional atau klausul khusus..."
                        class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 lh-lg"></textarea>
                </div>

                <!-- Catatan Internal -->
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Catatan Internal Tim Operasional & Billing
                    </label>
                    <textarea id="form_notes" name="notes" rows="2" placeholder="Catatan internal yang hanya dapat dilihat oleh tim Super Admin..."
                        class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3"></textarea>
                </div>

            </div>

            <!-- Footer Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                <button type="button" onclick="closeContractFormModal()" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-bold fs-xs cursor-pointer">
                    Batal
                </button>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="goToNextFormTab()" id="btnNextFormTab" class="px-3 py-2 rounded-3 bg-dark text-white fw-bold fs-xs cursor-pointer">
                        Lanjut ke Tarif &rarr;
                    </button>
                    <button type="submit" id="btnSubmitForm" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-600/20 cursor-pointer">
                        Simpan Kontrak
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: DETAIL KONTRAK & BREAKDOWN MATRIKS TARIF -->
<!-- ========================================================================= -->
<div id="modalDetailContract" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-4xl w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in my-3">
        
        <!-- Header Banner Detail -->
        <div class="p-3 text-white position-relative">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-14 h-14 rounded-4 p-1 shadow flex-shrink-0">
                        <div class="w-100 h-100 app-modal-backdrop rounded-[14px] d-flex align-items-center justify-content-center fs-3 text-warning">
                            <i class="fa-solid fa-file-contract"></i>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span id="dtl_number" class="px-2 py-1 rounded-2 bg-body text-white font-monospace fw-bold fs-xs">CTR-0000</span>
                            <span id="dtl_status_badge" class="px-2 py-1 rounded-pill fs-xs fw-bold bg-success text-white">Aktif</span>
                        </div>
                        <h2 id="dtl_title" class="fs-5 fw-bold text-white mt-1">Judul Kontrak</h2>
                        <p id="dtl_customer" class="fs-xs text-indigo mt-1 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-building fs-2xs"></i>
                            <span>PT Customer</span>
                        </p>
                    </div>
                </div>

                <button type="button" onclick="closeDetailModal()" class="w-8 h-8 rounded-3 bg-body text-white d-flex align-items-center justify-content-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Detail Content -->
        <div class="p-3 bs-stack-4 max-h-[70vh] overflow-y-auto custom-scrollbar">
            
            <!-- Summary Progress Bar & Key Stats -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                    <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Jangka Waktu Kontrak</span>
                    <span id="dtl_period" class="fs-xs fw-bold text-body font-monospace d-block mt-1">2025-01-01 s/d 2026-01-01</span>
                    <span id="dtl_remaining_badge" class="fs-2xs fw-bold text-success d-block mt-1">Sisa 280 Hari Lagi</span>
                </div>

                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                    <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Masa Bebas & Termin</span>
                    <span id="dtl_free_days" class="fs-xs fw-bold text-body d-block mt-1">Free Storage: 7 Hari</span>
                    <span id="dtl_payment_terms" class="fs-2xs text-body-secondary d-block mt-1">Termin: Net 30 Hari</span>
                </div>

                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                    <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Deposit & Plafon</span>
                    <span id="dtl_deposit" class="fs-xs font-monospace fw-bold text-body d-block mt-1">Deposit: Rp 50.000.000</span>
                    <span id="dtl_credit_limit" class="fs-2xs font-monospace text-indigo d-block mt-1">Plafon: Rp 500.000.000</span>
                </div>
            </div>

            <!-- Matriks Tarif Container Tabular -->
            <div class="bs-stack-3">
                <h4 class="fs-xs fw-bold text-uppercase text-body d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-2">
                    <span class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-primary"></i>
                        <span>Matriks Tarif Kontainer Yang Disepakati</span>
                    </span>
                    <span class="fs-2xs fw-normal text-body-secondary">Khusus Customer Ini</span>
                </h4>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-2 fs-xs">
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Penumpukan 20'</span>
                        <span id="dtl_c_storage_20" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 25.000</span>
                        <span class="fs-2xs text-body-secondary">per box / hari</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Penumpukan 40' / 40HC</span>
                        <span id="dtl_c_storage_40" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 45.000</span>
                        <span class="fs-2xs text-body-secondary">per box / hari</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Lo-Lo 20'</span>
                        <span id="dtl_c_lolo_20" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 150.000</span>
                        <span class="fs-2xs text-body-secondary">per gerakan lift</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Lo-Lo 40'</span>
                        <span id="dtl_c_lolo_40" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 250.000</span>
                        <span class="fs-2xs text-body-secondary">per gerakan lift</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Plug-in Listrik Reefer</span>
                        <span id="dtl_c_plugin" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 120.000</span>
                        <span class="fs-2xs text-body-secondary">per 24 jam / box</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Cuci Water Wash</span>
                        <span id="dtl_c_water_wash" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 45.000</span>
                        <span class="fs-2xs text-body-secondary">per unit kontainer</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Chemical Wash</span>
                        <span id="dtl_c_chemical_wash" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 110.000</span>
                        <span class="fs-2xs text-body-secondary">per unit kontainer</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Diskon Repair IICL</span>
                        <span id="dtl_c_repair_discount" class="fw-bold font-monospace text-success fs-sm mt-1 d-block">15%</span>
                        <span class="fs-2xs text-body-secondary">potongan tarif repair</span>
                    </div>
                </div>
            </div>

            <!-- Matriks Tarif Kargo Tabular -->
            <div class="bs-stack-3">
                <h4 class="fs-xs fw-bold text-uppercase text-body d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-2">
                    <span class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-dolly text-success"></i>
                        <span>Matriks Tarif Barang Kargo & Pergudangan</span>
                    </span>
                    <span class="fs-2xs fw-normal text-body-secondary">Breakbulk & CFS</span>
                </h4>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-2 fs-xs">
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Sewa Gudang Tertutup</span>
                        <span id="dtl_g_warehouse" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 18.000</span>
                        <span class="fs-2xs text-body-secondary">per ton / hari</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Sewa Lapangan Terbuka</span>
                        <span id="dtl_g_yard" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 12.000</span>
                        <span class="fs-2xs text-body-secondary">per ton / hari</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Handling Bongkar Muat</span>
                        <span id="dtl_g_handling" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 45.000</span>
                        <span class="fs-2xs text-body-secondary">per ton</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Stripping / Stuffing</span>
                        <span id="dtl_g_stripping" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 35.000</span>
                        <span class="fs-2xs text-body-secondary">per m³ (CBM)</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Lashing & Choking</span>
                        <span id="dtl_g_lashing" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 125.000</span>
                        <span class="fs-2xs text-body-secondary">per unit</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Handling Forklift</span>
                        <span id="dtl_g_forklift" class="fw-bold font-monospace text-body fs-sm mt-1 d-block">Rp 25.000</span>
                        <span class="fs-2xs text-body-secondary">per ton</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
                        <span class="fs-2xs text-body-secondary d-block fw-semibold">Surcharge Bahaya DG</span>
                        <span id="dtl_g_dg" class="fw-bold font-monospace text-warning fs-sm mt-1 d-block">+20%</span>
                        <span class="fs-2xs text-body-secondary">IMO Class 3-8</span>
                    </div>
                </div>
            </div>

            <!-- Syarat SLA & Lampiran Dokumen -->
            <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle fs-xs bs-stack-2">
                    <span class="fw-bold text-body d-block">Syarat & Ketentuan Tambahan</span>
                    <p id="dtl_terms" class="text-body-secondary lh-lg whitespace-pre-line fs-2xs">-</p>
                </div>

                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle fs-xs bs-stack-3">
                    <span class="fw-bold text-body d-block">Lampiran Dokumen Berkas</span>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-body border border-secondary-subtle">
                        <div class="d-flex align-items-center gap-2 text-body fw-semibold fs-xs">
                            <i class="fa-solid fa-file-pdf text-danger fs-6"></i>
                            <span id="dtl_doc_name">Salinan_MOU.pdf</span>
                        </div>
                        <span id="dtl_doc_size" class="fs-2xs font-monospace text-body-secondary">2.4 MB</span>
                    </div>
                    <div class="fs-2xs text-body-secondary">
                        Catatan Internal: <span id="dtl_notes" class="fst-italic text-body-secondary">-</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer Modal -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between">
            <button type="button" onclick="closeDetailModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fw-bold fs-xs cursor-pointer">
                Tutup
            </button>
            <div class="d-flex align-items-center gap-2">
                <button type="button" id="dtl_print_btn" data-href="#" data-target="_blank" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow-sm d-flex align-items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Ringkasan</span>
                </button>
            </div>
        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 3: QUICK RENEW KONTRAK -->
<!-- ========================================================================= -->
<div id="modalRenewContract" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-md w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in">
        <div class="p-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="w-9 h-9 rounded-3 bg-success text-white text-success d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-arrow-rotate-right"></i>
                </div>
                <h3 class="fs-sm fw-bold text-white">Perpanjang Masa Berlaku Kontrak</h3>
            </div>
            <button type="button" onclick="closeRenewModal()" class="w-7 h-7 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="renewForm" method="POST" action="" class="p-3 bs-stack-3 fs-xs">
            @csrf
            
            <div class="p-3 rounded-3 surface-soft-indigo border border-primary-subtle text-indigo bs-stack-1">
                <span class="fw-bold d-block" id="renew_contract_number">CTR-0000</span>
                <span class="text-body-secondary d-block" id="renew_customer_name">PT Customer</span>
                <span class="fs-2xs text-body-secondary d-block">Masa Berlaku Saat Ini Berakhir: <strong id="renew_current_end">-</strong></span>
            </div>

            <div>
                <label class="d-block fw-bold text-body-secondary mb-2">Pilih Durasi Perpanjangan</label>
                <div class="d-grid bs-cols-3 gap-2">
                    <label class="p-3 rounded-3 border border-secondary-subtle text-center cursor-pointer has-checked:border-indigo-600 has-checked:bg-indigo-50/50 has-checked:text-indigo-700">
                        <input type="radio" name="months" value="6" class="visually-hidden">
                        <span class="fw-bold fs-sm d-block">6</span>
                        <span class="fs-2xs fw-semibold text-body-secondary">Bulan</span>
                    </label>
                    <label class="p-3 rounded-3 border border-secondary-subtle text-center cursor-pointer has-checked:border-indigo-600 has-checked:bg-indigo-50/50 has-checked:text-indigo-700">
                        <input type="radio" name="months" value="12" checked class="visually-hidden">
                        <span class="fw-bold fs-sm d-block">12</span>
                        <span class="fs-2xs fw-semibold text-body-secondary">1 Tahun</span>
                    </label>
                    <label class="p-3 rounded-3 border border-secondary-subtle text-center cursor-pointer has-checked:border-indigo-600 has-checked:bg-indigo-50/50 has-checked:text-indigo-700">
                        <input type="radio" name="months" value="24" class="visually-hidden">
                        <span class="fw-bold fs-sm d-block">24</span>
                        <span class="fs-2xs fw-semibold text-body-secondary">2 Tahun</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="d-block fw-bold text-body-secondary mb-2">Catatan Perpanjangan / Addendum</label>
                <textarea name="notes" rows="2" placeholder="Catatan perpanjangan kontrak MOU..."
                    class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3"></textarea>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeRenewModal()" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-success text-white fw-bold shadow shadow-emerald-600/20 cursor-pointer">
                    Perpanjang Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 4: HAPUS / TERMINASI KONTRAK -->
<!-- ========================================================================= -->
<div id="modalDeleteContract" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-sm w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in">
        <div class="p-3 text-center bs-stack-3">
            <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto shadow-sm">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            
            <div>
                <h3 class="fs-6 fw-bold text-body">Hapus / Terminasi Kontrak?</h3>
                <p class="fs-xs text-body-secondary mt-1">
                    Anda akan menghapus kontrak <strong id="delete_contract_number" class="text-body">CTR</strong> milik <span id="delete_customer_name" class="fw-semibold text-body-secondary">Customer</span>.
                </p>
            </div>

            <form id="deleteForm" method="POST" action="" class="pt-2 d-flex align-items-center justify-content-center gap-2">
                @csrf
                <input type="hidden" name="_method" value="DELETE">
                <button type="button" onclick="closeDeleteModal()" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-bold fs-xs cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-danger text-white fw-bold fs-xs shadow shadow-rose-600/20 cursor-pointer">
                    Ya, Hapus Kontrak
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT LOGIC & HANDLERS -->
<!-- ========================================================================= -->
<script>
    // ==========================================
    // 1. Tab Switching in Form Modal
    // ==========================================
    let currentActiveTab = 'tab-general';

    function switchFormTab(tabId) {
        currentActiveTab = tabId;
        
        document.getElementById('form-tab-general').classList.add('d-none');
        document.getElementById('form-tab-rates').classList.add('d-none');
        document.getElementById('form-tab-terms').classList.add('d-none');

        document.getElementById('btn-tab-general').className = 'form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body-tertiary text-body-secondary';
        document.getElementById('btn-tab-rates').className = 'form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body-tertiary text-body-secondary';
        document.getElementById('btn-tab-terms').className = 'form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body-tertiary text-body-secondary';

        if (tabId === 'tab-general') {
            document.getElementById('form-tab-general').classList.remove('d-none');
            document.getElementById('btn-tab-general').className = 'form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white';
            document.getElementById('btnNextFormTab').classList.remove('d-none');
            document.getElementById('btnNextFormTab').innerHTML = 'Lanjut ke Tarif &rarr;';
        } else if (tabId === 'tab-rates') {
            document.getElementById('form-tab-rates').classList.remove('d-none');
            document.getElementById('btn-tab-rates').className = 'form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white';
            document.getElementById('btnNextFormTab').classList.remove('d-none');
            document.getElementById('btnNextFormTab').innerHTML = 'Lanjut ke Syarat & Berkas &rarr;';
        } else {
            document.getElementById('form-tab-terms').classList.remove('d-none');
            document.getElementById('btn-tab-terms').className = 'form-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white';
            document.getElementById('btnNextFormTab').classList.add('d-none');
        }
    }

    function goToNextFormTab() {
        if (currentActiveTab === 'tab-general') {
            switchFormTab('tab-rates');
        } else if (currentActiveTab === 'tab-rates') {
            switchFormTab('tab-terms');
        }
    }

    function updateRateTabsVisibility(type) {
        const cSection = document.getElementById('section-container-rates');
        const gSection = document.getElementById('section-cargo-rates');
        if (type === 'container') {
            cSection.style.display = 'block';
            gSection.style.display = 'none';
        } else if (type === 'cargo') {
            cSection.style.display = 'none';
            gSection.style.display = 'block';
        } else {
            cSection.style.display = 'block';
            gSection.style.display = 'block';
        }
    }

    // ==========================================
    // 2. Open / Close Form Modal (Create & Edit)
    // ==========================================
    function openCreateContractModal() {
        document.getElementById('modalFormTitle').innerText = 'Buat Kontrak Baru Pelanggan';
        document.getElementById('contractMainForm').action = "{{ route('super.contract_store') }}";
        document.getElementById('formMethodContainer').innerHTML = '';
        document.getElementById('contractMainForm').reset();
        
        document.getElementById('form_start_date').value = "{{ date('Y-m-d') }}";
        document.getElementById('form_end_date').value = "{{ date('Y-m-d', strtotime('+1 year')) }}";
        document.getElementById('form_free_storage_days').value = "5";
        document.getElementById('form_deposit_amount').value = "25000000";
        document.getElementById('form_credit_limit').value = "200000000";
        
        generateContractNumber();
        switchFormTab('tab-general');

        document.getElementById('modalContractForm').classList.remove('d-none');
        document.getElementById('modalContractForm').classList.add('flex');
    }

    function openEditContractModal(contract) {
        document.getElementById('modalFormTitle').innerText = 'Edit Kontrak: ' + contract.contract_number;
        document.getElementById('contractMainForm').action = "/super/contract/" + contract.id + "/update";
        document.getElementById('formMethodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('form_contract_number').value = contract.contract_number || '';
        document.getElementById('form_title').value = contract.title || '';
        document.getElementById('form_customer_id').value = contract.customer_id || '';
        document.getElementById('form_customer_name').value = contract.customer_name || '';
        document.getElementById('form_contract_type').value = contract.contract_type || 'hybrid';
        document.getElementById('form_pic_name').value = contract.pic_name || '';
        document.getElementById('form_pic_contact').value = contract.pic_contact || '';
        
        document.getElementById('form_start_date').value = contract.start_date || '';
        document.getElementById('form_end_date').value = contract.end_date || '';
        document.getElementById('form_free_storage_days').value = contract.free_storage_days ?? 5;
        document.getElementById('form_payment_terms').value = contract.payment_terms || 'Net 30';
        document.getElementById('form_deposit_amount').value = contract.deposit_amount ?? 0;
        document.getElementById('form_credit_limit').value = contract.credit_limit ?? 0;
        document.getElementById('form_status').value = contract.status || 'active';
        document.getElementById('form_auto_renewal').checked = !!contract.auto_renewal;

        document.getElementById('form_terms_and_conditions').value = contract.terms_and_conditions || '';
        document.getElementById('form_notes').value = contract.notes || '';

        // Populate Rates
        const rates = contract.rates_data || {};
        const cRates = rates.container || {};
        const gRates = rates.cargo || {};

        // Storage & LoLo Full/Empty Breakdown
        document.getElementById('rate_storage_full_20').value = cRates.storage_full_20 ?? (cRates.storage_20ft ?? 20000);
        document.getElementById('rate_storage_full_40').value = cRates.storage_full_40 ?? (cRates.storage_40ft ?? 40000);
        document.getElementById('rate_storage_empty_20').value = cRates.storage_empty_20 ?? (cRates.storage_20ft ?? 10000);
        document.getElementById('rate_storage_empty_40').value = cRates.storage_empty_40 ?? (cRates.storage_40ft ?? 20000);

        document.getElementById('rate_lift_on_full_20').value = cRates.lift_on_full_20 ?? (cRates.lolo_20ft ?? 220000);
        document.getElementById('rate_lift_on_full_40').value = cRates.lift_on_full_40 ?? (cRates.lolo_40ft ?? 320000);
        document.getElementById('rate_lift_on_empty_20').value = cRates.lift_on_empty_20 ?? (cRates.lolo_20ft ?? 100000);
        document.getElementById('rate_lift_on_empty_40').value = cRates.lift_on_empty_40 ?? (cRates.lolo_40ft ?? 160000);

        document.getElementById('rate_storage_20ft').value = cRates.storage_20ft ?? 20000;
        document.getElementById('rate_storage_40ft').value = cRates.storage_40ft ?? 40000;
        document.getElementById('rate_storage_45ft').value = cRates.storage_45ft ?? 55000;
        document.getElementById('rate_storage_reefer').value = cRates.storage_reefer ?? 75000;
        document.getElementById('rate_lolo_20ft').value = cRates.lolo_20ft ?? 100000;
        document.getElementById('rate_lolo_40ft').value = cRates.lolo_40ft ?? 160000;
        document.getElementById('rate_plugin_monitoring').value = cRates.plugin_monitoring ?? 120000;
        document.getElementById('rate_water_wash').value = cRates.water_wash ?? 45000;
        document.getElementById('rate_chemical_wash').value = cRates.chemical_wash ?? 110000;
        document.getElementById('rate_repair_discount').value = cRates.repair_discount ?? 10;

        document.getElementById('rate_warehouse_storage_ton').value = gRates.warehouse_storage_ton ?? 18000;
        document.getElementById('rate_yard_storage_ton').value = gRates.yard_storage_ton ?? 12000;
        document.getElementById('rate_handling_in_out_ton').value = gRates.handling_in_out_ton ?? 45000;
        document.getElementById('rate_stripping_stuffing_cbm').value = gRates.stripping_stuffing_cbm ?? 35000;
        document.getElementById('rate_lashing_choking').value = gRates.lashing_choking ?? 125000;
        document.getElementById('rate_forklift_handling_ton').value = gRates.forklift_handling_ton ?? 25000;
        document.getElementById('rate_dg_surcharge').value = gRates.dg_surcharge ?? 20;

        updateRateTabsVisibility(contract.contract_type || 'hybrid');
        switchFormTab('tab-general');

        document.getElementById('modalContractForm').classList.remove('d-none');
        document.getElementById('modalContractForm').classList.add('flex');
    }

    function closeContractFormModal() {
        document.getElementById('modalContractForm').classList.remove('flex');
        document.getElementById('modalContractForm').classList.add('d-none');
    }

    function generateContractNumber() {
        const year = new Date().getFullYear();
        const rand = Math.floor(1000 + Math.random() * 9000);
        document.getElementById('form_contract_number').value = `CTR/DEP/${year}/${rand}`;
    }

    function handleCustomerSelect(selectElem) {
        const opt = selectElem.options[selectElem.selectedIndex];
        if (opt.value && opt.value !== 'custom') {
            document.getElementById('form_customer_name').value = opt.getAttribute('data-name') || '';
            const pic = opt.getAttribute('data-pic');
            const phone = opt.getAttribute('data-phone');
            if (pic) document.getElementById('form_pic_name').value = pic;
            if (phone) document.getElementById('form_pic_contact').value = phone;
        }
    }

    function calculateDuration() {
        const start = new Date(document.getElementById('form_start_date').value);
        const end = new Date(document.getElementById('form_end_date').value);
        if (!isNaN(start) && !isNaN(end) && end < start) {
            alert('Tanggal berakhir tidak boleh mendahului tanggal mulai!');
        }
    }

    // ==========================================
    // 3. Open Detail Modal
    // ==========================================
    function openDetailModal(contract) {
        document.getElementById('dtl_number').innerText = contract.contract_number || '-';
        document.getElementById('dtl_title').innerText = contract.title || '-';
        document.getElementById('dtl_customer').innerHTML = `<i class="fa-solid fa-building fs-2xs"></i> <span>${contract.customer_name || '-'}</span>`;
        
        // Status badge
        const sBadge = document.getElementById('dtl_status_badge');
        if (contract.status === 'active') {
            sBadge.className = 'px-2 py-1 rounded-pill fs-xs fw-bold bg-success text-white';
            sBadge.innerText = 'Aktif & Berlaku';
        } else if (contract.status === 'expiring_soon') {
            sBadge.className = 'px-2 py-1 rounded-pill fs-xs fw-bold btn-amber text-white';
            sBadge.innerText = 'Segera Berakhir';
        } else if (contract.status === 'expired') {
            sBadge.className = 'px-2 py-1 rounded-pill fs-xs fw-bold bg-danger text-white';
            sBadge.innerText = 'Kedaluwarsa';
        } else {
            sBadge.className = 'px-2 py-1 rounded-pill fs-xs fw-bold bg-secondary text-white';
            sBadge.innerText = (contract.status || 'Draft').toUpperCase();
        }

        document.getElementById('dtl_period').innerText = `${contract.start_date || '-'} s/d ${contract.end_date || '-'}`;
        document.getElementById('dtl_remaining_badge').innerText = (contract.remaining_days >= 0 ? `Sisa ${contract.remaining_days} Hari Lagi` : `Sudah Kedaluwarsa`);
        document.getElementById('dtl_free_days').innerText = `Free Storage: ${contract.free_storage_days ?? 0} Hari`;
        document.getElementById('dtl_payment_terms').innerText = `Termin: ${contract.payment_terms || 'Net 30'}`;
        document.getElementById('dtl_deposit').innerText = `Deposit: Rp ${Number(contract.deposit_amount || 0).toLocaleString('id-ID')}`;
        document.getElementById('dtl_credit_limit').innerText = `Plafon: Rp ${Number(contract.credit_limit || 0).toLocaleString('id-ID')}`;

        // Rates
        const rates = contract.rates_data || {};
        const cRates = rates.container || {};
        const gRates = rates.cargo || {};

        document.getElementById('dtl_c_storage_20').innerText = 'Rp ' + Number(cRates.storage_20ft || 25000).toLocaleString('id-ID');
        document.getElementById('dtl_c_storage_40').innerText = 'Rp ' + Number(cRates.storage_40ft || 45000).toLocaleString('id-ID');
        document.getElementById('dtl_c_lolo_20').innerText = 'Rp ' + Number(cRates.lolo_20ft || 150000).toLocaleString('id-ID');
        document.getElementById('dtl_c_lolo_40').innerText = 'Rp ' + Number(cRates.lolo_40ft || 250000).toLocaleString('id-ID');
        document.getElementById('dtl_c_plugin').innerText = 'Rp ' + Number(cRates.plugin_monitoring || 120000).toLocaleString('id-ID');
        document.getElementById('dtl_c_water_wash').innerText = 'Rp ' + Number(cRates.water_wash || 45000).toLocaleString('id-ID');
        document.getElementById('dtl_c_chemical_wash').innerText = 'Rp ' + Number(cRates.chemical_wash || 110000).toLocaleString('id-ID');
        document.getElementById('dtl_c_repair_discount').innerText = (cRates.repair_discount || 10) + '%';

        document.getElementById('dtl_g_warehouse').innerText = 'Rp ' + Number(gRates.warehouse_storage_ton || 18000).toLocaleString('id-ID');
        document.getElementById('dtl_g_yard').innerText = 'Rp ' + Number(gRates.yard_storage_ton || 12000).toLocaleString('id-ID');
        document.getElementById('dtl_g_handling').innerText = 'Rp ' + Number(gRates.handling_in_out_ton || 45000).toLocaleString('id-ID');
        document.getElementById('dtl_g_stripping').innerText = 'Rp ' + Number(gRates.stripping_stuffing_cbm || 35000).toLocaleString('id-ID');
        document.getElementById('dtl_g_lashing').innerText = 'Rp ' + Number(gRates.lashing_choking || 125000).toLocaleString('id-ID');
        document.getElementById('dtl_g_forklift').innerText = 'Rp ' + Number(gRates.forklift_handling_ton || 25000).toLocaleString('id-ID');
        document.getElementById('dtl_g_dg').innerText = '+' + (gRates.dg_surcharge || 20) + '%';

        document.getElementById('dtl_terms').innerText = contract.terms_and_conditions || 'Tidak ada klausul syarat khusus tambahan.';
        document.getElementById('dtl_doc_name').innerText = contract.document_name || contract.document_file || 'Salinan_MOU.pdf';
        document.getElementById('dtl_doc_size').innerText = contract.document_size || '2.0 MB';
        document.getElementById('dtl_notes').innerText = contract.notes || '-';

        document.getElementById('dtl_print_btn').dataset.href = "/super/contract/" + contract.id + "/print";

        document.getElementById('modalDetailContract').classList.remove('d-none');
        document.getElementById('modalDetailContract').classList.add('flex');
    }

    function closeDetailModal() {
        document.getElementById('modalDetailContract').classList.remove('flex');
        document.getElementById('modalDetailContract').classList.add('d-none');
    }

    // ==========================================
    // 4. Quick Renew Modal
    // ==========================================
    function openRenewModal(contract) {
        document.getElementById('renewForm').action = "/super/contract/" + contract.id + "/renew";
        document.getElementById('renew_contract_number').innerText = contract.contract_number || '-';
        document.getElementById('renew_customer_name').innerText = contract.customer_name || '-';
        document.getElementById('renew_current_end').innerText = contract.end_date || '-';

        document.getElementById('modalRenewContract').classList.remove('d-none');
        document.getElementById('modalRenewContract').classList.add('flex');
    }

    function closeRenewModal() {
        document.getElementById('modalRenewContract').classList.remove('flex');
        document.getElementById('modalRenewContract').classList.add('d-none');
    }

    // ==========================================
    // 5. Delete Modal
    // ==========================================
    function openDeleteModal(id, contractNumber, customerName) {
        document.getElementById('deleteForm').action = "/super/contract/" + id + "/delete";
        document.getElementById('delete_contract_number').innerText = contractNumber;
        document.getElementById('delete_customer_name').innerText = customerName;

        document.getElementById('modalDeleteContract').classList.remove('d-none');
        document.getElementById('modalDeleteContract').classList.add('flex');
    }

    function closeDeleteModal() {
        document.getElementById('modalDeleteContract').classList.remove('flex');
        document.getElementById('modalDeleteContract').classList.add('d-none');
    }
</script>
@endsection
