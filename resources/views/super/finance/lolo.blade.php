@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header Page Title & Summary -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-emerald d-flex align-items-center justify-content-center text-white shadow shadow-emerald-100">
                <i class="fa-solid fa-truck-ramp-box fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Tagihan Lift-On / Lift-Off (LoLo)</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                        {{ count($loloRows) }} Pergerakan Siap Tagih
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Penagihan biaya handling angkat muat Gate-In, Gate-Out, dan penataan relokasi yard shifting.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.finance.invoices') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm">
                <i class="fa-solid fa-file-invoice fs-xs"></i>
                <span>Buat Invoice LoLo</span>
            </button>
        </div>
    </div>

    <!-- 2. KPI Summary Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Potensi Pendapatan LoLo</span>
            <div class="fs-3 fw-bold text-body mt-2">Rp {{ number_format($totalLoloUnbilled, 0, ',', '.') }}</div>
            <p class="fs-xs text-success fw-semibold mt-1">Total jasa angkat muat belum ditagihkan</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Standar Tarif LoLo 20ft</span>
            <div class="fs-3 fw-bold text-indigo mt-2">Rp 150.000 <span class="fs-xs text-body-secondary fw-normal">/ lift</span></div>
            <p class="fs-xs text-body-secondary mt-1">Berlaku untuk Gate-In Receiving & Gate-Out Delivery</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Standar Tarif LoLo 40ft</span>
            <div class="fs-3 fw-bold text-indigo mt-2">Rp 250.000 <span class="fs-xs text-body-secondary fw-normal">/ lift</span></div>
            <p class="fs-xs text-body-secondary mt-1">Berlaku untuk Kontainer 40ft GP, HC & Reefer</p>
        </div>
    </div>

    <!-- 3. Tabel Daftar Pergerakan LoLo -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body-tertiary">
            <form method="GET" action="{{ route('super.finance.lolo') }}" class="d-flex align-items-center gap-2">
                <select name="customer" onchange="this.form.submit()" class="bg-body border border-secondary-subtle fs-xs fw-medium rounded-3 px-3 py-2 text-body-secondary min-w-[200px]">
                    <option value="all">🏢 Semua Pelanggan</option>
                    @foreach($customers as $c)
                        <option value="{{ $c['name'] }}" {{ $selectedCustomer === $c['name'] ? 'selected' : '' }}>{{ $c['name'] }}</option>
                    @endforeach
                </select>
                @if($selectedCustomer !== 'all')
                <a href="{{ route('super.finance.lolo') }}" class="fs-xs text-danger fw-semibold">Reset</a>
                @endif
            </form>

            <span class="fs-xs text-body-secondary">Menampilkan <strong>{{ count($loloRows) }}</strong> pergerakan lifting</span>
        </div>

        <div class="table-responsive">
            <table class="w-100 text-start border-collapse text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">No. Kontainer</th>
                        <th class="py-3 px-3">Pelanggan</th>
                        <th class="py-3 px-3">Ukuran</th>
                        <th class="py-3 px-3">Aktivitas Handling</th>
                        <th class="py-3 px-3">Alat Berat / Operator</th>
                        <th class="py-3 px-3">No. Polisi Truk</th>
                        <th class="py-3 px-3 text-end">Tarif LoLo (IDR)</th>
                        <th class="py-3 px-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fs-xs">
                    @forelse($loloRows as $row)
                    <tr class="">
                        <td class="py-3 px-3 text-body-secondary">
                            {{ date('d M Y', strtotime($row['date'])) }}
                        </td>
                        <td class="py-3 px-3 fw-bold text-body">
                            {{ $row['container_number'] }}
                        </td>
                        <td class="py-3 px-3 fw-medium text-body">
                            {{ $row['customer_name'] }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary">
                                {{ $row['size'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                                <i class="fa-solid fa-arrows-up-down-left-right fs-2xs me-1"></i>
                                {{ $row['activity'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-body-secondary">
                            {{ $row['operator'] }}
                        </td>
                        <td class="py-3 px-3 font-monospace text-body-secondary">
                            {{ $row['truck_plate'] }}
                        </td>
                        <td class="py-3 px-3 text-end fw-bold text-body fs-sm">
                            Rp {{ number_format($row['rate'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                Unbilled
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-3 text-center text-body-secondary">Tidak ada riwayat pergerakan lifting ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
