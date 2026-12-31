@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header Page Title & Quick Actions -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100">
                <i class="fa-solid fa-chart-line fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Pusat Keuangan & Billing</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                        <i class="fa-solid fa-circle fs-2xs me-2 animate-pulse text-success"></i> PPN {{ $settings['ppn_rate'] ?? 11 }}% Aktif
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Monitoring arus kas, tagihan penumpukan yard, handling LoLo, gudang kargo, dan laba rugi.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.finance.invoice_create') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Buat Invoice Baru</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.profit_loss') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-chart-pie text-body-secondary"></i>
                <span>Laporan Laba Rugi</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.settings') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-gear text-body-secondary"></i>
                <span>Pengaturan PPN</span>
            </button>
        </div>
    </div>

    <!-- 2. Alert Tunggakan Jatuh Tempo (Jika Ada) -->
    @if($metrics['overdue_count'] > 0)
    <div class="d-flex align-items-start justify-content-between gap-3 p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                <i class="fa-solid fa-triangle-exclamation fs-6"></i>
            </div>
            <div>
                <h4 class="fs-sm fw-bold text-danger">Terdapat {{ $metrics['overdue_count'] }} Tagihan Melewati Jatuh Tempo!</h4>
                <p class="fs-xs text-danger mt-1">Total tunggakan sebesar <strong>Rp {{ number_format($metrics['total_overdue'], 0, ',', '.') }}</strong> memerlukan tindak lanjut penagihan kepada pelanggan.</p>
            </div>
        </div>
        <button type="button" data-href="{{ route('super.finance.invoices', ['status' => 'overdue']) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-danger bg-body border border-danger-subtle rounded-3 shadow-sm text-nowrap">
            <span>Lihat Tunggakan</span>
            <i class="fa-solid fa-arrow-right fs-2xs"></i>
        </button>
    </div>
    @endif

    <!-- 3. KPI Financial Metrics Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Total Pendapatan Lunas -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-body-secondary text-uppercase">Kas Masuk (Lunas)</span>
                <div class="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-circle-check fs-6"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="fs-3 fw-bold text-body">Rp {{ number_format($metrics['total_paid'], 0, ',', '.') }}</div>
                <div class="d-flex align-items-center gap-2 mt-1 fs-xs text-success fw-semibold">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <span>Penerimaan Pembayaran Realtime</span>
                </div>
            </div>
        </div>

        <!-- Tagihan Tertagih (Outstanding) -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-body-secondary text-uppercase">Piutang (Belum Bayar)</span>
                <div class="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-clock-rotate-left fs-6"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="fs-3 fw-bold text-warning">Rp {{ number_format($metrics['total_outstanding'], 0, ',', '.') }}</div>
                <div class="d-flex align-items-center justify-content-between mt-1 fs-xs text-body-secondary">
                    <span>{{ $metrics['invoices_count'] }} Total Faktur Tagihan</span>
                    <a href="{{ route('super.finance.invoices') }}" class="text-indigo fw-medium">Detail</a>
                </div>
            </div>
        </div>

        <!-- Biaya Operasional / Beban -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-body-secondary text-uppercase">Beban Operasional</span>
                <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-money-bill-transfer fs-6"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="fs-3 fw-bold text-body">Rp {{ number_format($metrics['total_expenses'], 0, ',', '.') }}</div>
                <div class="d-flex align-items-center gap-2 mt-1 fs-xs text-body-secondary">
                    <i class="fa-solid fa-gas-pump text-body-secondary"></i>
                    <span>Solar, Maintenance, Listrik & TKBM</span>
                </div>
            </div>
        </div>

        <!-- Laba Bersih Operasional -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-bold text-body-secondary text-uppercase">Laba Bersih Operasional</span>
                <div class="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-scale-balanced fs-6"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="fs-3 fw-bold {{ $metrics['net_profit'] >= 0 ? 'text-indigo' : 'text-danger' }} ">
                    Rp {{ number_format($metrics['net_profit'], 0, ',', '.') }}
                </div>
                <div class="d-flex align-items-center gap-2 mt-1 fs-xs text-indigo fw-semibold">
                    <i class="fa-solid fa-percent"></i>
                    <span>Margin Keuntungan: {{ $metrics['profit_margin'] }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Navigasi Cepat Modul Tagihan -->
    <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
        <!-- Kartu Tagihan Storage -->
        <a href="{{ route('super.finance.storage') }}" class="group bg-body p-3 rounded-4 border border-secondary-subtle d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-boxes-stacked fs-5"></i>
                </div>
                <span class="fs-xs fw-semibold px-2 py-1 surface-soft-cyan text-primary rounded-pill">Yard Storage</span>
            </div>
            <div class="mt-3">
                <h3 class="fs-6 fw-bold text-body">Tagihan Storage Kontainer</h3>
                <p class="fs-xs text-body-secondary mt-1">Perhitungan otomatis tarif harian per ukuran 20'/40'/45' dikurangi masa bebas hari (Free Days).</p>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                <span>Kelola Storage</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>

        <!-- Kartu Tagihan LoLo -->
        <a href="{{ route('super.finance.lolo') }}" class="group bg-body p-3 rounded-4 border border-secondary-subtle d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-truck-ramp-box fs-5"></i>
                </div>
                <span class="fs-xs fw-semibold px-2 py-1 surface-soft-emerald text-success rounded-pill">Lift On / Off</span>
            </div>
            <div class="mt-3">
                <h3 class="fs-6 fw-bold text-body">Tagihan LoLo Kontainer</h3>
                <p class="fs-xs text-body-secondary mt-1">Penagihan jasa angkat muat Gate-In, Gate-Out, dan penataan relokasi yard shifting.</p>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                <span>Kelola LoLo</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>

        <!-- Kartu Tagihan Storage Gudang -->
        <a href="{{ route('super.finance.warehouse') }}" class="group bg-body p-3 rounded-4 border border-secondary-subtle d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-warehouse fs-5"></i>
                </div>
                <span class="fs-xs fw-semibold px-2 py-1 surface-soft-indigo text-indigo rounded-pill">Kargo Gudang</span>
            </div>
            <div class="mt-3">
                <h3 class="fs-6 fw-bold text-body">Tagihan Storage Gudang</h3>
                <p class="fs-xs text-body-secondary mt-1">Penyimpanan kargo curah/palet per Ton / CBM / Hari dan jasa bongkar muat forklift.</p>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                <span>Kelola Gudang</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>
    </div>

    <!-- 5. Breakdown Kategori Pendapatan & Daftar Tagihan Terkini -->
    <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
        
        <!-- Breakdown Pendapatan per Layanan -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                <h3 class="fs-sm fw-bold text-body">Distribusi Pendapatan Layanan</h3>
                <i class="fa-solid fa-chart-pie text-body-secondary"></i>
            </div>
            
            <div class="bs-stack-3 mt-3 flex-grow-1">
                @php
                    $totalRevSum = max(1, array_sum($revenueBreakdown));
                @endphp
                @foreach($revenueBreakdown as $category => $amount)
                    @php
                        $percentage = round(($amount / $totalRevSum) * 100, 1);
                    @endphp
                    <div>
                        <div class="d-flex align-items-center justify-content-between fs-xs mb-1">
                            <span class="fw-semibold text-body-secondary">{{ $category }}</span>
                            <span class="fw-bold text-body">Rp {{ number_format($amount, 0, ',', '.') }} ({{ $percentage }}%)</span>
                        </div>
                        <div class="w-100 bg-body-tertiary rounded-pill h-2 overflow-hidden">
                            <div class="btn-indigo h-2 rounded-pill" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 pt-3 border-top border-secondary-subtle text-center">
                <a href="{{ route('super.finance.profit_loss') }}" class="fs-xs fw-semibold text-indigo">
                    Lihat Laporan Laba Rugi Lengkap &rarr;
                </a>
            </div>
        </div>

        <!-- Daftar Invoice Terkini -->
        <div class="bs-lg-col-span-2 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                <div>
                    <h3 class="fs-sm fw-bold text-body">Tagihan & Invoicing Terkini</h3>
                    <p class="fs-xs text-body-secondary mt-1">Daftar transaksi penerbitan faktur tagihan operasional</p>
                </div>
                <a href="{{ route('super.finance.invoices') }}" class="fs-xs fw-semibold text-indigo">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive mt-3 flex-grow-1">
                <table class="w-100 text-start border-collapse text-nowrap">
                    <thead>
                        <tr class="border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                            <th class="py-2 px-3">No. Invoice</th>
                            <th class="py-2 px-3">Pelanggan</th>
                            <th class="py-2 px-3">Tgl Terbit</th>
                            <th class="py-2 px-3">Total (IDR)</th>
                            <th class="py-2 px-3">Status</th>
                            <th class="py-2 px-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y fs-xs">
                        @forelse($recentInvoices as $inv)
                        <tr class="">
                            <td class="py-3 px-3 fw-semibold text-body">
                                <a href="{{ route('super.finance.invoice_print', $inv['id']) }}" target="_blank" class="">
                                    {{ $inv['invoice_number'] }}
                                </a>
                            </td>
                            <td class="py-3 px-3 fw-medium text-body-secondary">
                                {{ $inv['customer_name'] }}
                            </td>
                            <td class="py-3 px-3 text-body-secondary">
                                {{ date('d M Y', strtotime($inv['issue_date'])) }}
                            </td>
                            <td class="py-3 px-3 fw-bold text-body">
                                Rp {{ number_format($inv['grand_total'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                @if($inv['status'] === 'paid')
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                                        <i class="fa-solid fa-check fs-2xs me-1"></i> Lunas
                                    </span>
                                @elseif($inv['status'] === 'overdue')
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-rose text-danger border border-danger-subtle">
                                        <i class="fa-solid fa-clock fs-2xs me-1"></i> Jatuh Tempo
                                    </span>
                                @else
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                        <i class="fa-solid fa-hourglass-half fs-2xs me-1"></i> Belum Bayar
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-end">
                                <a href="{{ route('super.finance.invoice_print', $inv['id']) }}" target="_blank" class="d-inline-flex align-items-center gap-1 fs-xs fw-semibold text-indigo p-1 rounded-2" title="Cetak Faktur">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-3 text-center text-body-secondary">Belum ada invoice diterbitkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
