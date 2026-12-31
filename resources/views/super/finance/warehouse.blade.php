@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header Page Title & Summary -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 d-flex align-items-center justify-content-center text-white shadow shadow-purple-100">
                <i class="fa-solid fa-warehouse fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Tagihan Storage Gudang & Handling Kargo</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                        {{ count($cargoRows) }} Batch Kargo Gudang
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Penagihan sewa ruang penyimpanan gudang tertutup per Ton/CBM/Hari dan jasa bongkar muat forklift/TKBM.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.finance.invoices') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm">
                <i class="fa-solid fa-file-invoice fs-xs"></i>
                <span>Buat Invoice Gudang</span>
            </button>
        </div>
    </div>

    <!-- 2. KPI Summary Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Potensi Pendapatan Gudang</span>
            <div class="fs-3 fw-bold text-body mt-2">Rp {{ number_format($totalWarehouseUnbilled, 0, ',', '.') }}</div>
            <p class="fs-xs text-indigo fw-semibold mt-1">Total sewa ruang & handling kargo tertagih</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Tarif Sewa Gudang Tertutup</span>
            <div class="fs-3 fw-bold text-indigo mt-2">Rp 18.000 <span class="fs-xs text-body-secondary fw-normal">/ Ton / Hari</span></div>
            <p class="fs-xs text-body-secondary mt-1">Atau Rp 35.000 / CBM / Hari untuk kargo volumetrik</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Tarif Handling In / Out</span>
            <div class="fs-3 fw-bold text-indigo mt-2">Rp 45.000 <span class="fs-xs text-body-secondary fw-normal">/ Ton</span></div>
            <p class="fs-xs text-body-secondary mt-1">Termasuk armada forklift depo & regu buruh TKBM</p>
        </div>
    </div>

    <!-- 3. Tabel Daftar Tagihan Kargo Gudang -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body-tertiary">
            <form method="GET" action="{{ route('super.finance.warehouse') }}" class="d-flex align-items-center gap-2">
                <select name="customer" onchange="this.form.submit()" class="bg-body border border-secondary-subtle fs-xs fw-medium rounded-3 px-3 py-2 text-body-secondary min-w-[200px]">
                    <option value="all">🏢 Semua Pelanggan</option>
                    @foreach($customers as $c)
                        <option value="{{ $c['name'] }}" {{ $selectedCustomer === $c['name'] ? 'selected' : '' }}>{{ $c['name'] }}</option>
                    @endforeach
                </select>
                @if($selectedCustomer !== 'all')
                <a href="{{ route('super.finance.warehouse') }}" class="fs-xs text-danger fw-semibold">Reset</a>
                @endif
            </form>

            <span class="fs-xs text-body-secondary">Menampilkan <strong>{{ count($cargoRows) }}</strong> batch kargo gudang</span>
        </div>

        <div class="table-responsive">
            <table class="w-100 text-start border-collapse text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">No. Batch</th>
                        <th class="py-3 px-3">Pelanggan</th>
                        <th class="py-3 px-3">Jenis Kargo & Zona</th>
                        <th class="py-3 px-3 text-center">Berat / Volume</th>
                        <th class="py-3 px-3 text-center">Durasi Inap</th>
                        <th class="py-3 px-3 text-end">Biaya Sewa</th>
                        <th class="py-3 px-3 text-end">Biaya Handling</th>
                        <th class="py-3 px-3 text-end">Total Tagihan (IDR)</th>
                        <th class="py-3 px-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fs-xs">
                    @forelse($cargoRows as $row)
                    <tr class="">
                        <td class="py-3 px-3 fw-bold text-body font-monospace">
                            {{ $row['batch_number'] }}
                        </td>
                        <td class="py-3 px-3 fw-medium text-body">
                            {{ $row['customer_name'] }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="fw-semibold text-body d-block">{{ $row['cargo_type'] }}</span>
                            <span class="fs-2xs text-body-secondary">{{ $row['warehouse_zone'] }}</span>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="fw-bold text-body">{{ $row['weight_ton'] }} Ton</span>
                            <span class="fs-2xs text-body-secondary d-block">({{ $row['volume_cbm'] }} CBM)</span>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                                {{ $row['storage_days'] }} Hari
                            </span>
                            <span class="fs-2xs text-body-secondary d-block mt-1">In: {{ date('d/m/Y', strtotime($row['date_in'])) }}</span>
                        </td>
                        <td class="py-3 px-3 text-end text-body-secondary">
                            Rp {{ number_format($row['storage_fee'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-end text-body-secondary">
                            Rp {{ number_format($row['handling_fee'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-end fw-bold text-body fs-sm">
                            Rp {{ number_format($row['total_fee'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                Unbilled
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-3 text-center text-body-secondary">Tidak ada kargo gudang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
