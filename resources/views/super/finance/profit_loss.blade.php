@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header Page Title & Period Controls -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100">
                <i class="fa-solid fa-chart-pie fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Laporan Keuntungan & Laba Rugi</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                        <i class="fa-solid fa-circle fs-2xs me-2 animate-pulse text-success"></i> Periode Berjalan 2026
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Analisis kinerja laba rugi komprehensif, margin keuntungan, pendapatan per lini, dan struktur beban.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('super.finance.profit_loss') }}" class="d-flex align-items-center gap-2">
                <select name="period" onchange="this.form.submit()" class="bg-body-tertiary border border-secondary-subtle fs-xs fw-medium rounded-3 px-3 py-2 text-body-secondary cursor-pointer">
                    <option value="this_month" {{ $selectedPeriod === 'this_month' ? 'selected' : '' }}>📅 Bulan Ini (September 2026)</option>
                    <option value="last_month" {{ $selectedPeriod === 'last_month' ? 'selected' : '' }}>Bulan Lalu (Agustus 2026)</option>
                    <option value="this_year" {{ $selectedPeriod === 'this_year' ? 'selected' : '' }}>Tahun Berjalan 2026</option>
                    <option value="all" {{ $selectedPeriod === 'all' ? 'selected' : '' }}>Semua Periode</option>
                </select>
            </form>

            <button type="button" onclick="window.print()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-print text-body-secondary"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- 2. Ringkasan Kinerja Finansial (KPI Metrics) -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Pendapatan Kotor -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Total Pendapatan Usaha</span>
            <div class="fs-3 fw-bold text-body mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="d-flex align-items-center gap-2 mt-1 fs-xs text-indigo fw-semibold">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>6 Lini Layanan Depo</span>
            </div>
        </div>

        <!-- Beban Pokok Pendapatan (COGS) -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Beban Pokok (COGS)</span>
            <div class="fs-3 fw-bold text-danger mt-2">Rp {{ number_format($totalCOGS, 0, ',', '.') }}</div>
            <p class="fs-xs text-body-secondary mt-1">Solar, Upah TKBM & Listrik Reefer</p>
        </div>

        <!-- Laba Kotor (Gross Profit) -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Laba Kotor (Gross Profit)</span>
            <div class="fs-3 fw-bold text-success mt-2">Rp {{ number_format($grossProfit, 0, ',', '.') }}</div>
            <div class="d-flex align-items-center gap-2 mt-1 fs-xs text-success fw-bold">
                <i class="fa-solid fa-chart-simple"></i>
                <span>Gross Margin: {{ $grossMargin }}%</span>
            </div>
        </div>

        <!-- Laba Bersih Operasional -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-indigo text-uppercase">Laba Bersih (Net Profit)</span>
            <div class="fs-3 fw-bold text-indigo mt-2">Rp {{ number_format($operatingProfit, 0, ',', '.') }}</div>
            <div class="d-flex align-items-center gap-2 mt-1 fs-xs text-indigo fw-bold">
                <i class="fa-solid fa-percent"></i>
                <span>Net Margin: {{ $netProfitMargin }}%</span>
            </div>
        </div>
    </div>

    <!-- 3. Laporan Laba Rugi Komprehensif (Statement Format) -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden p-3 bs-stack-4">
        <div class="border-bottom border-secondary-subtle pb-3 d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fs-5 fw-bold text-body">Laporan Laba Rugi (Profit & Loss Statement)</h2>
                <p class="fs-xs text-body-secondary mt-1">PT Cipta Sinergi Sejahtera &bull; Periode: {{ $selectedPeriod === 'this_month' ? 'Bulan September 2026' : 'Tahun 2026' }}</p>
            </div>
            <span class="fs-xs text-body-secondary font-monospace">IDR (Rupiah)</span>
        </div>

        <div class="bs-stack-4 fs-xs">
            
            <!-- SECTION 1: PENDAPATAN USAHA -->
            <div class="bs-stack-2">
                <div class="d-flex align-items-center justify-content-between fw-bold text-body fs-sm pb-1 border-bottom border-secondary-subtle">
                    <span class="text-uppercase">1. PENDAPATAN OPERASIONAL DEPO</span>
                    <span>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                </div>
                <div class="bs-stack-2 ps-3 text-body-secondary">
                    @foreach($revenueBreakdown as $revName => $revVal)
                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span>Pendapatan {{ $revName }}</span>
                        <span class="fw-semibold text-body">Rp {{ number_format($revVal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- SECTION 2: BEBAN POKOK PENDAPATAN (COGS) -->
            <div class="bs-stack-2">
                <div class="d-flex align-items-center justify-content-between fw-bold text-danger fs-sm pb-1 border-bottom border-danger-subtle">
                    <span class="text-uppercase">2. BEBAN POKOK PENDAPATAN (DIRECT COSTS)</span>
                    <span class="text-danger">(Rp {{ number_format($totalCOGS, 0, ',', '.') }})</span>
                </div>
                <div class="bs-stack-2 ps-3 text-body-secondary">
                    @foreach($cogsBreakdown as $cogsName => $cogsVal)
                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span>{{ $cogsName }}</span>
                        <span class="fw-semibold text-danger">(Rp {{ number_format($cogsVal, 0, ',', '.') }})</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- SECTION 3: LABA KOTOR -->
            <div class="p-3 rounded-3 surface-soft-emerald border border-success-subtle d-flex align-items-center justify-content-between text-success fw-bold fs-sm">
                <span>LABA KOTOR (GROSS PROFIT)</span>
                <span>Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
            </div>

            <!-- SECTION 4: BEBAN OPERASIONAL (OPEX) -->
            <div class="bs-stack-2">
                <div class="d-flex align-items-center justify-content-between fw-bold text-body fs-sm pb-1 border-bottom border-secondary-subtle">
                    <span class="text-uppercase">3. BEBAN OPERASIONAL & ADMINISTRASI (OPEX)</span>
                    <span class="text-danger">(Rp {{ number_format($totalOPEX, 0, ',', '.') }})</span>
                </div>
                <div class="bs-stack-2 ps-3 text-body-secondary">
                    @foreach($opexBreakdown as $opexName => $opexVal)
                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-secondary-subtle">
                        <span>{{ $opexName }}</span>
                        <span class="fw-semibold text-danger">(Rp {{ number_format($opexVal, 0, ',', '.') }})</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- SECTION 5: LABA BERSIH OPERASIONAL -->
            <div class="p-3 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-between fw-bold fs-6 shadow shadow-indigo-100">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-trophy text-warning"></i>
                    <span>LABA BERSIH OPERASIONAL (NET PROFIT)</span>
                </div>
                <span>Rp {{ number_format($operatingProfit, 0, ',', '.') }}</span>
            </div>

        </div>
    </div>

    <!-- 4. Perbandingan Tren Keuangan Bulanan -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
        <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
            <div>
                <h3 class="fs-sm fw-bold text-body">Tren Pertumbuhan Laba Bersih (6 Bulan Terakhir)</h3>
                <p class="fs-xs text-body-secondary mt-1">Perbandingan Pendapatan, Total Beban, dan Keuntungan Bersih</p>
            </div>
            <i class="fa-solid fa-chart-line text-indigo"></i>
        </div>

        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 pt-2">
            @foreach($monthlyTrends as $m)
            <div class="bg-body-tertiary p-3 rounded-3 border border-secondary-subtle d-flex flex-column justify-content-between bs-stack-2">
                <span class="fs-xs fw-bold text-body-secondary">{{ $m['month'] }}</span>
                <div class="bs-stack-1 fs-2xs">
                    <div class="d-flex justify-content-between text-success">
                        <span>Rev:</span>
                        <strong class="font-monospace">Rp {{ number_format($m['revenue'] / 1000000, 0) }}jt</strong>
                    </div>
                    <div class="d-flex justify-content-between text-danger">
                        <span>Exp:</span>
                        <strong class="font-monospace">Rp {{ number_format($m['expense'] / 1000000, 0) }}jt</strong>
                    </div>
                    <div class="d-flex justify-content-between text-indigo fw-bold pt-1 border-top border-secondary-subtle">
                        <span>Net:</span>
                        <strong class="font-monospace">Rp {{ number_format($m['profit'] / 1000000, 0) }}jt</strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
