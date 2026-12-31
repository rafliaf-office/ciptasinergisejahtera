@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header Page Title, Period Filter & Export Actions -->
    <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-xl-between gap-3 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100">
                <i class="fa-solid fa-chart-pie fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Pusat Laporan & Analitik Depo</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border-success-subtle">
                        <i class="fa-solid fa-circle fs-2xs me-2 animate-pulse text-success"></i> Live Data
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Laporan statistik terpadu, throughput pergerakan, performa pelanggan, dan estimasi finansial depo.</p>
            </div>
        </div>

        <!-- Filter & Action Controls -->
        <form method="GET" action="{{ route('super.reports') }}" class="d-flex flex-wrap align-items-center gap-2">
            <!-- Period Filter -->
            <div class="position-relative">
                <select name="period" onchange="this.form.submit()" class="appearance-none bg-body-tertiary border-secondary-subtle text-body-secondary fs-xs fw-medium rounded-3 ps-3 pe-3 py-2 cursor-pointer">
                    <option value="all" {{ ($selectedPeriod ?? 'all') == 'all' ? 'selected' : '' }}>📅 Semua Periode</option>
                    <option value="today" {{ ($selectedPeriod ?? '') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="7days" {{ ($selectedPeriod ?? '') == '7days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="this_month" {{ ($selectedPeriod ?? '') == 'this_month' ? 'selected' : '' }}>Bulan Ini (Agustus 2026)</option>
                    <option value="this_year" {{ ($selectedPeriod ?? '') == 'this_year' ? 'selected' : '' }}>Tahun Berjalan 2026</option>
                </select>
                <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center px-2 text-body-secondary">
                    <i class="fa-solid fa-chevron-down fs-xs"></i>
                </div>
            </div>

            <!-- Customer Filter -->
            <div class="position-relative">
                <select name="customer" onchange="this.form.submit()" class="appearance-none bg-body-tertiary border-secondary-subtle text-body-secondary fs-xs fw-medium rounded-3 ps-3 pe-3 py-2 cursor-pointer max-w-[200px] text-truncate">
                    <option value="all" {{ ($selectedCustomer ?? 'all') == 'all' ? 'selected' : '' }}>🏢 Semua Shipping Line</option>
                    @foreach($customersList as $custName)
                        <option value="{{ $custName }}" {{ ($selectedCustomer ?? '') == $custName ? 'selected' : '' }}>{{ $custName }}</option>
                    @endforeach
                </select>
                <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center px-2 text-body-secondary">
                    <i class="fa-solid fa-chevron-down fs-xs"></i>
                </div>
            </div>

            <input type="hidden" name="tab" id="active-tab-input" value="{{ $activeTab ?? 'all' }}">

            <!-- Export Actions -->
            <div class="d-flex align-items-center gap-2 ms-auto">
                <button type="button" onclick="exportReportToCSV()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-success surface-soft-emerald border-success-subtle rounded-3 shadow-sm cursor-pointer" title="Download Excel CSV">
                    <i class="fa-solid fa-file-excel text-success"></i>
                    <span>Export CSV</span>
                </button>
                <button type="button" onclick="window.print()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body-tertiary border-secondary-subtle rounded-3 shadow-sm cursor-pointer" title="Cetak atau Simpan PDF">
                    <i class="fa-solid fa-print text-body-secondary"></i>
                    <span>Print / PDF</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Executive KPI Overview Metrics -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 bs-xl-cols-3 gap-3">
        <!-- Metric 1: Total Kontainer Aktif di Yard -->
        <div class="bg-body rounded-4 p-3 p-sm-4 border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Stok Aktif Yard</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </span>
            </div>
            <div class="mt-3">
                <span class="fs-2 fw-bold text-body">{{ $kpi['active_in_yard'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">/ {{ $kpi['total_containers'] }} Total</span>
            </div>
            <div class="mt-2 d-flex align-items-center fs-xs text-indigo fw-medium">
                <i class="fa-solid fa-layer-group me-2"></i> Okupansi: {{ $kpi['yard_occupancy_rate'] }}%
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-gradient-indigo"></div>
        </div>

        <!-- Metric 2: Receiving (Gate In) -->
        <div class="bg-body rounded-4 p-3 p-sm-4 border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Gate In (Receiving)</span>
                <span class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-arrow-down-left"></i>
                </span>
            </div>
            <div class="mt-3">
                <span class="fs-2 fw-bold text-primary">{{ $kpi['total_receiving'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Unit</span>
            </div>
            <div class="mt-2 d-flex align-items-center fs-xs text-primary fw-medium">
                <i class="fa-solid fa-truck-moving me-2"></i> Inbound Arrived
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-primary text-white"></div>
        </div>

        <!-- Metric 3: Delivery (Gate Out) -->
        <div class="bg-body rounded-4 p-3 p-sm-4 border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Gate Out (Delivery)</span>
                <span class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-arrow-up-right"></i>
                </span>
            </div>
            <div class="mt-3">
                <span class="fs-2 fw-bold text-success">{{ $kpi['total_delivery'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Unit</span>
            </div>
            <div class="mt-2 d-flex align-items-center fs-xs text-success fw-medium">
                <i class="fa-solid fa-check-double me-2"></i> Outbound Completed
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-success text-white"></div>
        </div>

        <!-- Metric 4: Shipping Line Customers -->
        <div class="bg-body rounded-4 p-3 p-sm-4 border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Partner & Customer</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-building"></i>
                </span>
            </div>
            <div class="mt-3">
                <span class="fs-2 fw-bold text-indigo">{{ $kpi['active_customers'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">/ {{ $kpi['total_customers'] }} Total</span>
            </div>
            <div class="mt-2 d-flex align-items-center fs-xs text-indigo fw-medium">
                <i class="fa-solid fa-handshake me-2"></i> Aktif Kontrak
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-indigo"></div>
        </div>

        <!-- Metric 5: Armada Kapal / Vessels -->
        <div class="bg-body rounded-4 p-3 p-sm-4 border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Armada Kapal</span>
                <span class="w-8 h-8 rounded-3 surface-soft-cyan text-info d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-ship"></i>
                </span>
            </div>
            <div class="mt-3">
                <span class="fs-2 fw-bold text-info">{{ $kpi['active_vessels'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">/ {{ $kpi['total_vessels'] }} Fleet</span>
            </div>
            <div class="mt-2 d-flex align-items-center fs-xs text-info fw-medium">
                <i class="fa-solid fa-compass me-2"></i> Active / Sailing
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-info text-white"></div>
        </div>

        <!-- Metric 6: Estimasi Revenue / Omset -->
        <div class="bg-body rounded-4 p-3 p-sm-4 border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Estimasi Billing</span>
                <span class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-coins"></i>
                </span>
            </div>
            <div class="mt-3">
                <span class="fs-3 fw-bold text-warning">Rp {{ number_format($kpi['total_estimated_revenue'], 0, ',', '.') }}</span>
            </div>
            <div class="mt-2 d-flex align-items-center fs-xs text-warning fw-medium">
                <i class="fa-solid fa-file-invoice-dollar me-2"></i> Depo Services
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-amber"></div>
        </div>
    </div>

    <!-- 3. Navigation Filter Tabs for Report Categories -->
    <div class="border-bottom border-secondary-subtle bg-body px-3 pt-2 rounded-3 shadow-sm">
        <nav class="d-flex gap-2 gap-3 overflow-x-auto" aria-label="Tabs">
            <button type="button" onclick="switchReportTab('all')" id="tab-btn-all" class="border report-tab-btn py-3 px-3 fs-sm fw-semibold border-b-2 border-primary-subtle text-indigo text-nowrap d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-chart-line"></i>
                <span>Semua Fitur & Grafik</span>
            </button>
            <button type="button" onclick="switchReportTab('containers')" id="tab-btn-containers" class="report-tab-btn py-3 px-3 fs-sm fw-medium border-b-2 border-transparent text-body-secondary text-nowrap d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Kontainer & Yard Depo</span>
            </button>
            <button type="button" onclick="switchReportTab('gate')" id="tab-btn-gate" class="report-tab-btn py-3 px-3 fs-sm fw-medium border-b-2 border-transparent text-body-secondary text-nowrap d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-truck-moving"></i>
                <span>Logbook Gate In & Out</span>
            </button>
            <button type="button" onclick="switchReportTab('customers')" id="tab-btn-customers" class="report-tab-btn py-3 px-3 fs-sm fw-medium border-b-2 border-transparent text-body-secondary text-nowrap d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-ship"></i>
                <span>Customer & Armada Kapal</span>
            </button>
            <button type="button" onclick="switchReportTab('finance')" id="tab-btn-finance" class="report-tab-btn py-3 px-3 fs-sm fw-medium border-b-2 border-transparent text-body-secondary text-nowrap d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-wallet"></i>
                <span>Keuangan & Billing</span>
            </button>
        </nav>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. VISUAL CHARTS SECTION (GRID OF CHARTS) -->
    <!-- ========================================================================= -->
    <div id="section-charts" class="bs-stack-4">

        <!-- ROW 1: Container Stock Breakdown & Gate In/Out Trends -->
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">
            
            <!-- Chart 1: Distribusi Ukuran Kontainer -->
            <div class="chart-card bs-lg-col-span-4 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="containers">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Distribusi Ukuran Kontainer</h3>
                        <p class="fs-xs text-body-secondary">Komposisi stok 20ft, 40ft, 45ft HC</p>
                    </div>
                    <span class="p-2 surface-soft-indigo text-indigo rounded-3 fs-sm">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                </div>
                <div class="position-relative py-3 d-flex align-items-center justify-content-center min-h-[260px]">
                    <canvas id="chartContainerSizes"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-grid bs-cols-3 gap-2 text-center fs-xs">
                    <div class="p-2 rounded-3 bg-body-tertiary">
                        <span class="text-body-secondary d-block">20ft</span>
                        <strong class="text-body fs-sm">{{ $chartData['sizes']['data'][0] }}</strong>
                    </div>
                    <div class="p-2 rounded-3 bg-body-tertiary">
                        <span class="text-body-secondary d-block">40ft HC</span>
                        <strong class="text-body fs-sm">{{ $chartData['sizes']['data'][2] }}</strong>
                    </div>
                    <div class="p-2 rounded-3 bg-body-tertiary">
                        <span class="text-body-secondary d-block">45ft HC</span>
                        <strong class="text-body fs-sm">{{ $chartData['sizes']['data'][3] }}</strong>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Tren Logbook Gate In vs Gate Out -->
            <div class="chart-card bs-lg-col-span-8 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="gate">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between pb-3 border-bottom border-secondary-subtle gap-2">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Pergerakan Trafik Gate In & Gate Out</h3>
                        <p class="fs-xs text-body-secondary">Volume receiving vs delivery kontainer harian</p>
                    </div>
                    <div class="d-flex align-items-center gap-3 fs-xs fw-semibold">
                        <span class="d-flex align-items-center gap-2 text-primary">
                            <span class="w-3 h-3 rounded-pill bg-primary text-white d-inline-block"></span> Gate In (Receiving)
                        </span>
                        <span class="d-flex align-items-center gap-2 text-success">
                            <span class="w-3 h-3 rounded-pill bg-success text-white d-inline-block"></span> Gate Out (Delivery)
                        </span>
                    </div>
                </div>
                <div class="position-relative py-3 min-h-[260px]">
                    <canvas id="chartGateTimeline"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between fs-xs text-body-secondary gap-2">
                    <span>Total Throughput Periode: <strong class="text-body">{{ $kpi['total_gate_movements'] }} Kontainer</strong></span>
                    <span>Rata-rata Waktu Gate: <strong class="text-success fw-semibold"><i class="fa-solid fa-clock me-1"></i>~12 Menit / Truk</strong></span>
                </div>
            </div>

        </div>

        <!-- ROW 2: Yard Blocks Occupancy & Shift Distribution -->
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">

            <!-- Chart 3: Okupansi Blok Lapangan Penumpukan Yard -->
            <div class="chart-card bs-lg-col-span-6 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="containers">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Alokasi & Kapasitas Blok Depo</h3>
                        <p class="fs-xs text-body-secondary">Penataan box per zona (Blok A, B, C, D, R)</p>
                    </div>
                    <span class="p-2 surface-soft-emerald text-success rounded-3 fs-sm">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </span>
                </div>
                <div class="position-relative py-3 min-h-[250px]">
                    <canvas id="chartBlockOccupancy"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Zona Terpadat: <strong class="text-indigo">Blok A & C</strong></span>
                    <span>Tingkat Keterisian: <strong class="text-success">{{ $kpi['yard_occupancy_rate'] }}%</strong></span>
                </div>
            </div>

            <!-- Chart 4: Operasional Gate per Shift Kerja -->
            <div class="chart-card bs-lg-col-span-6 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="gate">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Throughput Operasional per Shift Kerja</h3>
                        <p class="fs-xs text-body-secondary">Shift 1 (08:00 - 16:00), Shift 2 (16:00 - 24:00), Shift 3 (00:00 - 08:00)</p>
                    </div>
                    <span class="p-2 surface-soft-amber text-warning rounded-3 fs-sm">
                        <i class="fa-solid fa-business-time"></i>
                    </span>
                </div>
                <div class="position-relative py-3 min-h-[250px]">
                    <canvas id="chartShiftBreakdown"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Shift Terpadat: <strong class="text-body">Shift 1 (08:00 - 16:00)</strong></span>
                    <span>Kesiapan Staf Gate: <strong class="text-success">3 Regu 24/7</strong></span>
                </div>
            </div>

        </div>

        <!-- ROW 3: Customer Ranking & Vessel Fleet -->
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">

            <!-- Chart 5: Top Shipping Line Customers by Volume -->
            <div class="chart-card bs-lg-col-span-7 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="customers">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Top Shipping Line Pelanggan Teraktif</h3>
                        <p class="fs-xs text-body-secondary">Peringkat berdasarkan volume stok & aktivitas gate</p>
                    </div>
                    <span class="p-2 surface-soft-indigo text-indigo rounded-3 fs-sm">
                        <i class="fa-solid fa-ranking-star"></i>
                    </span>
                </div>
                <div class="position-relative py-3 min-h-[260px]">
                    <canvas id="chartCustomerRanking"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Partner Utama: <strong class="text-indigo">PT Meratus Line & PT Samudera Indonesia</strong></span>
                    <span>Total Partner: <strong class="text-body">{{ $kpi['total_customers'] }} Perusahaan</strong></span>
                </div>
            </div>

            <!-- Chart 6: Status & Kondisi Kontainer (Quality Grade) -->
            <div class="chart-card bs-lg-col-span-5 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="containers">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Kondisi & Status Kontainer</h3>
                        <p class="fs-xs text-body-secondary">Grade kelayakan (Food Grade, Grade A-C, Repair)</p>
                    </div>
                    <span class="p-2 surface-soft-rose text-danger rounded-3 fs-sm">
                        <i class="fa-solid fa-award"></i>
                    </span>
                </div>
                <div class="position-relative py-3 d-flex align-items-center justify-content-center min-h-[260px]">
                    <canvas id="chartContainerGrades"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Food Grade Certified: <strong class="text-danger">{{ $chartData['grades']['data'][0] }} Unit</strong></span>
                    <span>Survey Layak: <strong class="text-success">95% Siap Pakai</strong></span>
                </div>
            </div>

        </div>

        <!-- ROW 4: Financial Revenue Streams & Vessel Status -->
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3">

            <!-- Chart 7: Estimasi Pendapatan per Kategori Layanan -->
            <div class="chart-card bs-lg-col-span-7 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="finance">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Estimasi Pendapatan Layanan Depo</h3>
                        <p class="fs-xs text-body-secondary">Breakdown tarif stacking, lift-on/off, stuffing, stripping</p>
                    </div>
                    <span class="p-2 surface-soft-amber text-warning rounded-3 fs-sm">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </span>
                </div>
                <div class="position-relative py-3 min-h-[250px]">
                    <canvas id="chartRevenueStreams"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Total Estimasi Akumulatif: <strong class="text-warning fw-bold">Rp {{ number_format($kpi['total_estimated_revenue'], 0, ',', '.') }}</strong></span>
                    <span>Status Tertagih: <strong class="text-success">78% Lunas</strong></span>
                </div>
            </div>

            <!-- Chart 8: Status Armada Kapal & Pelayaran -->
            <div class="chart-card bs-lg-col-span-5 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex flex-column justify-content-between" data-category="customers">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fw-bold text-body fs-6">Status Armada Kapal Pelayaran</h3>
                        <p class="fs-xs text-body-secondary">Armada Active/Sailing, Docked, Maintenance</p>
                    </div>
                    <span class="p-2 surface-soft-cyan text-info rounded-3 fs-sm">
                        <i class="fa-solid fa-anchor"></i>
                    </span>
                </div>
                <div class="position-relative py-3 d-flex align-items-center justify-content-center min-h-[250px]">
                    <canvas id="chartVesselStatus"></canvas>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Armada Aktif Melaut: <strong class="text-info">{{ $kpi['active_vessels'] }} Kapal</strong></span>
                    <span>Sandar di Dermaga: <strong class="text-body">{{ $chartData['vesselStatus']['data'][1] }} Kapal</strong></span>
                </div>
            </div>

        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 5. DETAILED DATA TABLES (TABULAR REPORTS WITH SEARCH) -->
    <!-- ========================================================================= -->
    <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Table Header Toolbar -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 bg-body-tertiary">
            <div>
                <h3 class="fs-5 fw-bold text-body" id="table-report-title">Data Rinci Master & Posisi Kontainer</h3>
                <p class="fs-xs text-body-secondary mt-1" id="table-report-subtitle">Daftar lengkap record data terverifikasi pada sistem depo.</p>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative w-100 w-64">
                    <i class="fa-solid fa-magnifying-glass position-absolute left-3 top-1/2 text-body-secondary fs-xs"></i>
                    <input autocomplete="off" type="text" id="report-table-search" placeholder="Cari data di tabel..." class="w-100 ps-3 pe-3 py-2 fs-xs bg-body border-secondary-subtle rounded-3">
                </div>
            </div>
        </div>

        <!-- Table 1: Master Stok & Yard Containers (Visible on 'all' and 'containers') -->
        <div id="table-container-wrapper" class="report-table-section table-responsive">
            <table class="w-100 text-start fs-xs text-body-secondary text-nowrap" id="table-containers-data" data-react-pagination="true" data-search-input="report-table-search" data-page-size="10">
                <thead class="bg-body-tertiary text-body-secondary fw-semibold text-uppercase border-bottom border-secondary-subtle">
                    <tr>
                        <th class="px-3 py-3">No. Kontainer & Segel</th>
                        <th class="px-3 py-3">Customer</th>
                        <th class="px-3 py-3">Ukuran / Tipe</th>
                        <th class="px-3 py-3">Status & Grade</th>
                        <th class="px-3 py-3">Alokasi Yard</th>
                        <th class="px-3 py-3">Truk & Waktu</th>
                        <th class="px-3 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @forelse($masterContainers as $c)
                    <tr class="search-row">
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body fs-sm">{{ $c['container_number'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary font-monospace"><i class="fa-solid fa-lock fs-2xs me-1 text-body-secondary"></i>{{ $c['seal'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3 fw-medium text-body">
                            {{ $c['customer'] ?? '-' }}
                        </td>
                        <td class="px-3 py-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary border-secondary-subtle">
                                {{ $c['size'] ?? '-' }}
                            </span>
                            <div class="fs-2xs text-body-secondary mt-1">{{ $c['tonase'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            @php
                                $st = $c['status'] ?? 'Available';
                                $badgeClass = 'border bg-body-tertiary text-body-secondary border-secondary-subtle';
                                if (str_contains(strtolower($st), 'available')) $badgeClass = 'border surface-soft-emerald text-success border-success-subtle';
                                elseif (str_contains(strtolower($st), 'full') || str_contains(strtolower($st), 'loaded')) $badgeClass = 'border surface-soft-cyan text-primary border-info-subtle';
                                elseif (str_contains(strtolower($st), 'repair')) $badgeClass = 'border surface-soft-amber text-warning border-warning-subtle';
                                elseif (str_contains(strtolower($st), 'out')) $badgeClass = 'border surface-soft-rose text-danger border-danger-subtle';
                            @endphp
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-medium border {{ $badgeClass }}">
                                {{ $st }}
                            </span>
                            <div class="fs-2xs text-body-secondary fw-medium mt-1">{{ $c['grade'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-semibold text-body">{{ !empty($c['blok']) ? $c['blok'] : '-' }}</div>
                            @if(!empty($c['row']) || !empty($c['tier']))
                            <div class="fs-2xs text-body-secondary">Row {{ $c['row'] ?? '-' }} • Tier {{ $c['tier'] ?? '-' }}</div>
                            @endif
                        </td>
                        <td class="px-3 py-3">
                            <div class="text-body font-monospace fw-medium">{{ $c['nomor_polisi'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary">{{ $c['created_at'] ?? ($c['tanggal'] ?? '-') }}</div>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <a href="{{ route('super.master_data.container.detail', $c['id'] ?? 1) }}" class="d-inline-flex align-items-center justify-content-center w-7 h-7 rounded-3 bg-body-tertiary text-body-secondary" title="Lihat Passport Kontainer">
                                <i class="fa-solid fa-arrow-up-right-from-square fs-xs"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-3 text-center text-body-secondary">
                            <i class="fa-solid fa-box-open fs-2 mb-2 text-light d-block"></i>
                            Tidak ada data kontainer yang sesuai dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table 2: Logbook Gate In & Gate Out (Visible on 'gate') -->
        <div id="table-gate-wrapper" class="report-table-section d-none table-responsive">
            <table class="w-100 text-start fs-xs text-body-secondary text-nowrap" id="table-gate-data" data-react-pagination="true" data-search-input="report-table-search" data-page-size="10">
                <thead class="bg-body-tertiary text-body-secondary fw-semibold text-uppercase border-bottom border-secondary-subtle">
                    <tr>
                        <th class="px-3 py-3">Tipe Gerbang</th>
                        <th class="px-3 py-3">Tanggal & Jam</th>
                        <th class="px-3 py-3">No. Kontainer</th>
                        <th class="px-3 py-3">Customer & Vessel</th>
                        <th class="px-3 py-3">No. Truk & Shift</th>
                        <th class="px-3 py-3">Dokumen RO / DO</th>
                        <th class="px-3 py-3">Lokasi Yard</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    <!-- Receiving List -->
                    @foreach($receivingRecords as $rec)
                    <tr class="search-row">
                        <td class="px-3 py-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-cyan text-primary border-info-subtle">
                                <i class="fa-solid fa-arrow-down-left me-1 fs-2xs"></i> Gate In (Rec)
                            </span>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body">{{ $rec['tanggal'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary font-monospace">{{ $rec['jam_in'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body">{{ $rec['container_number'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary">{{ $rec['size'] ?? '-' }} • {{ $rec['status'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-semibold text-body">{{ $rec['customer'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary"><i class="fa-solid fa-ship fs-2xs me-1 text-body-secondary"></i>{{ $rec['vessel'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="font-monospace fw-medium text-body">{{ $rec['nomor_polisi'] ?? '-' }}</div>
                            <div class="fs-2xs text-indigo fw-semibold">{{ $rec['shift'] ?? 'Shift 1' }}</div>
                        </td>
                        <td class="px-3 py-3 font-monospace fs-2xs text-body-secondary">
                            {{ $rec['ro_number'] ?? '-' }}
                        </td>
                        <td class="px-3 py-3 fw-medium text-body">
                            @php
                                $locParts = array_filter([$rec['blok'] ?? null, !empty($rec['row']) ? 'R'.$rec['row'] : null, !empty($rec['tier']) ? 'T'.$rec['tier'] : null]);
                            @endphp
                            {{ !empty($locParts) ? implode(' - ', $locParts) : '-' }}
                        </td>
                    </tr>
                    @endforeach

                    <!-- Delivery List -->
                    @foreach($deliveryRecords as $del)
                    <tr class="search-row">
                        <td class="px-3 py-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border-success-subtle">
                                <i class="fa-solid fa-arrow-up-right me-1 fs-2xs"></i> Gate Out (Del)
                            </span>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body">{{ $del['tanggal'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary font-monospace">{{ $del['jam_out'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body">{{ $del['container_number'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary">{{ $del['size'] ?? '-' }} • {{ $del['status'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-semibold text-body">{{ $del['customer'] ?? '-' }}</div>
                            <div class="fs-2xs text-body-secondary"><i class="fa-solid fa-ship fs-2xs me-1 text-body-secondary"></i>{{ $del['vessel'] ?? '-' }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="font-monospace fw-medium text-body">{{ $del['nomor_polisi'] ?? '-' }}</div>
                            <div class="fs-2xs text-indigo fw-semibold">{{ $del['shift'] ?? 'Shift 1' }}</div>
                        </td>
                        <td class="px-3 py-3 font-monospace fs-2xs text-success fw-bold">
                            {{ $del['do_number'] ?? '-' }}
                        </td>
                        <td class="px-3 py-3 fw-medium text-body">
                            @php
                                $locDelParts = array_filter([$del['blok'] ?? null, !empty($del['row']) ? 'R'.$del['row'] : null, !empty($del['tier']) ? 'T'.$del['tier'] : null]);
                            @endphp
                            {{ !empty($locDelParts) ? implode(' - ', $locDelParts) : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Table 3: Customer Performance & Fleet (Visible on 'customers') -->
        <div id="table-customers-wrapper" class="report-table-section d-none table-responsive">
            <table class="w-100 text-start fs-xs text-body-secondary text-nowrap" id="table-customers-data" data-react-pagination="true" data-search-input="report-table-search" data-page-size="10">
                <thead class="bg-body-tertiary text-body-secondary fw-semibold text-uppercase border-bottom border-secondary-subtle">
                    <tr>
                        <th class="px-3 py-3">Kode & Nama Customer</th>
                        <th class="px-3 py-3">Status Kontrak</th>
                        <th class="px-3 py-3 text-center">Stok Kontainer</th>
                        <th class="px-3 py-3 text-center">Armada Kapal</th>
                        <th class="px-3 py-3 text-center">Gate In</th>
                        <th class="px-3 py-3 text-center">Gate Out</th>
                        <th class="px-3 py-3 text-end">Estimasi Revenue</th>
                        <th class="px-3 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @foreach($customerVolumeMap as $cust)
                    <tr class="search-row">
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body fs-sm">{{ $cust['name'] }}</div>
                            <div class="fs-2xs text-body-secondary font-monospace">{{ $cust['code'] }}</div>
                        </td>
                        <td class="px-3 py-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border-success-subtle">
                                {{ $cust['status'] }}
                            </span>
                        </td>
                        <td class="px-3 py-3 text-center fw-bold text-body">
                            {{ $cust['container_count'] }} Box
                        </td>
                        <td class="px-3 py-3 text-center fw-semibold text-info">
                            {{ $cust['vessel_count'] }} Kapal
                        </td>
                        <td class="px-3 py-3 text-center fw-medium text-primary">
                            {{ $cust['receiving_count'] }}
                        </td>
                        <td class="px-3 py-3 text-center fw-medium text-success">
                            {{ $cust['delivery_count'] }}
                        </td>
                        <td class="px-3 py-3 text-end fw-bold text-warning font-monospace">
                            Rp {{ number_format($cust['estimated_revenue'], 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center">
                            <a href="{{ route('super.customer_detail', $cust['id']) }}" class="d-inline-flex align-items-center justify-content-center w-7 h-7 rounded-3 bg-body-tertiary text-body-secondary" title="Buka Detail Customer">
                                <i class="fa-solid fa-arrow-up-right-from-square fs-xs"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Table 4: Finance & Tariffs Breakdown (Visible on 'finance') -->
        <div id="table-finance-wrapper" class="report-table-section d-none table-responsive">
            <table class="w-100 text-start fs-xs text-body-secondary text-nowrap" id="table-finance-data" data-react-pagination="true" data-search-input="report-table-search" data-page-size="10">
                <thead class="bg-body-tertiary text-body-secondary fw-semibold text-uppercase border-bottom border-secondary-subtle">
                    <tr>
                        <th class="px-3 py-3">Kategori Jasa / Layanan Depo</th>
                        <th class="px-3 py-3">Tarif Dasar</th>
                        <th class="px-3 py-3 text-center">Volume Unit / Aktivitas</th>
                        <th class="px-3 py-3 text-end">Subtotal Estimasi Omset</th>
                        <th class="px-3 py-3 text-center">Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    <tr class="search-row">
                        <td class="px-3 py-3 fw-bold text-body">
                            Stacking & Penumpukan Kontainer (Yard Storage)
                            <p class="fs-2xs text-body-secondary fw-normal">Biaya sewa slot yard penumpukan berjangka</p>
                        </td>
                        <td class="px-3 py-3 font-monospace fw-medium text-body-secondary">Rp 150.000 / Hari</td>
                        <td class="px-3 py-3 text-center fw-bold text-body">{{ $kpi['active_in_yard'] }} Kontainer (Avg 5 Hari)</td>
                        <td class="px-3 py-3 text-end font-monospace fw-bold text-warning">Rp {{ number_format($kpi['active_in_yard'] * 150000 * 5, 0, ',', '.') }}</td>
                        <td class="px-3 py-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border-success-subtle">Terbuku</span>
                        </td>
                    </tr>
                    <tr class="search-row">
                        <td class="px-3 py-3 fw-bold text-body">
                            Lift-On / Lift-Off (Gerbang Gate In & Gate Out)
                            <p class="fs-2xs text-body-secondary fw-normal">Handling crane/reach stacker saat receiving & delivery</p>
                        </td>
                        <td class="px-3 py-3 font-monospace fw-medium text-body-secondary">Rp 175.000 / Gerak</td>
                        <td class="px-3 py-3 text-center fw-bold text-body">{{ $kpi['total_gate_movements'] }} Pergerakan</td>
                        <td class="px-3 py-3 text-end font-monospace fw-bold text-warning">Rp {{ number_format($kpi['total_gate_movements'] * 175000, 0, ',', '.') }}</td>
                        <td class="px-3 py-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border-success-subtle">Terbuku</span>
                        </td>
                    </tr>
                    <tr class="search-row">
                        <td class="px-3 py-3 fw-bold text-body">
                            Jasa Stuffing Muatan (Pemuatan Kargo)
                            <p class="fs-2xs text-body-secondary fw-normal">Pemuatan barang ke dalam box kontainer</p>
                        </td>
                        <td class="px-3 py-3 font-monospace fw-medium text-body-secondary">Rp 250.000 / Box</td>
                        <td class="px-3 py-3 text-center fw-bold text-body">2 Aktivitas</td>
                        <td class="px-3 py-3 text-end font-monospace fw-bold text-warning">Rp 500.000</td>
                        <td class="px-3 py-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-cyan text-primary border-info-subtle">Paid Auto-Billing</span>
                        </td>
                    </tr>
                    <tr class="search-row">
                        <td class="px-3 py-3 fw-bold text-body">
                            Jasa Stripping Muatan (Pembongkaran Kargo)
                            <p class="fs-2xs text-body-secondary fw-normal">Pembongkaran kargo dari kontainer impor/repo</p>
                        </td>
                        <td class="px-3 py-3 font-monospace fw-medium text-body-secondary">Rp 250.000 / Box</td>
                        <td class="px-3 py-3 text-center fw-bold text-body">1 Aktivitas</td>
                        <td class="px-3 py-3 text-end font-monospace fw-bold text-warning">Rp 250.000</td>
                        <td class="px-3 py-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-cyan text-primary border-info-subtle">Paid Auto-Billing</span>
                        </td>
                    </tr>
                    <tr class="search-row">
                        <td class="px-3 py-3 fw-bold text-body">
                            Pencucian & Sertifikasi Food Grade
                            <p class="fs-2xs text-body-secondary fw-normal">High pressure steam cleaning & sanitasi reefer/dry</p>
                        </td>
                        <td class="px-3 py-3 font-monospace fw-medium text-body-secondary">Rp 120.000 / Box</td>
                        <td class="px-3 py-3 text-center fw-bold text-body">2 Kontainer</td>
                        <td class="px-3 py-3 text-end font-monospace fw-bold text-warning">Rp 240.000</td>
                        <td class="px-3 py-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success border-success-subtle">Terbuku</span>
                        </td>
                    </tr>
                </tbody>
                <tfoot class="border bg-body-tertiary text-body fw-bold border-t-2 border-secondary-subtle">
                    <tr>
                        <td colspan="3" class="px-3 py-3 text-end text-uppercase fs-xs">Total Akumulasi Pendapatan Depo:</td>
                        <td class="px-3 py-3 text-end fs-sm font-monospace text-warning">Rp {{ number_format($kpi['total_estimated_revenue'], 0, ',', '.') }}</td>
                        <td class="px-3 py-3 text-center fs-xs text-success">Audit Seimbang</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

</div>

<!-- Chart.js CDN Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    // =========================================================================
    // CHART.JS INITIALIZATIONS & CONFIGURATIONS
    // =========================================================================
    document.addEventListener('DOMContentLoaded', function () {
        
        // Colors & Palettes
        const colors = {
            indigo: '#6366f1',
            indigoLight: '#a5b4fc',
            emerald: '#10b981',
            emeraldLight: '#6ee7b7',
            blue: '#3b82f6',
            blueLight: '#93c5fd',
            amber: '#f59e0b',
            amberLight: '#fcd34d',
            purple: '#01156d',
            purpleLight: '#c4b5fd',
            rose: '#f43f5e',
            cyan: '#06b6d4',
            slate: '#64748b',
        };

        const activeCharts = [];
        function getChartTheme(isDark) {
            return {
                textColor: isDark ? '#cbd5e1' : '#475569',
                tickColor: isDark ? '#94a3b8' : '#64748b',
                gridColor: isDark ? 'rgba(51, 65, 85, 0.55)' : '#f1f5f9',
                angleGridColor: isDark ? 'rgba(71, 85, 105, 0.45)' : 'rgba(0, 0, 0, 0.1)',
                sliceBorderColor: isDark ? '#0f172a' : '#ffffff',
                tooltipBg: isDark ? '#1e293b' : '#0f172a',
                tooltipBorder: isDark ? '#334155' : 'rgba(255, 255, 255, 0.1)',
            };
        }

        function applyGlobalChartDefaults(isDark) {
            const t = getChartTheme(isDark);
            Chart.defaults.color = t.textColor;
            Chart.defaults.borderColor = t.gridColor;
            Chart.defaults.plugins.tooltip.backgroundColor = t.tooltipBg;
            Chart.defaults.plugins.tooltip.titleColor = '#f8fafc';
            Chart.defaults.plugins.tooltip.bodyColor = '#e2e8f0';
            Chart.defaults.plugins.tooltip.borderColor = t.tooltipBorder;
            Chart.defaults.plugins.tooltip.borderWidth = 1;
        }

        function syncChartsTheme(isDark) {
            const t = getChartTheme(isDark);
            applyGlobalChartDefaults(isDark);

            activeCharts.forEach((chart) => {
                if (!chart || !chart.options) return;
                if (chart.options.plugins && chart.options.plugins.legend && chart.options.plugins.legend.labels) {
                    chart.options.plugins.legend.labels.color = t.textColor;
                }
                if (chart.options.plugins && chart.options.plugins.tooltip) {
                    chart.options.plugins.tooltip.backgroundColor = t.tooltipBg;
                    chart.options.plugins.tooltip.borderColor = t.tooltipBorder;
                }
                if (chart.options.scales) {
                    Object.values(chart.options.scales).forEach((scale) => {
                        if (!scale) return;
                        if (scale.ticks) scale.ticks.color = t.tickColor;
                        if (scale.grid && scale.grid.display !== false) {
                            scale.grid.color = scale.type === 'radialLinear' ? t.angleGridColor : t.gridColor;
                        }
                        if (scale.angleLines) scale.angleLines.color = t.angleGridColor;
                    });
                }
                if (['doughnut', 'pie', 'polarArea'].includes(chart.config.type)) {
                    chart.data.datasets.forEach((ds) => {
                        ds.borderColor = t.sliceBorderColor;
                    });
                }
                chart.update('none');
            });
        }

        const initialIsDark = typeof window.isDarkMode === 'function'
            ? window.isDarkMode()
            : document.documentElement.classList.contains('dark');
        applyGlobalChartDefaults(initialIsDark);
        const initialTheme = getChartTheme(initialIsDark);

        // 1. Chart: Distribusi Ukuran Kontainer (Doughnut)
        const ctxSizes = document.getElementById('chartContainerSizes');
        if (ctxSizes) {
            activeCharts.push(new Chart(ctxSizes, {
                type: 'doughnut',
                data: {
                    labels: @json($chartData['sizes']['labels']),
                    datasets: [{
                        data: @json($chartData['sizes']['data']),
                        backgroundColor: [colors.blue, colors.indigo, colors.purple, colors.cyan, colors.slate],
                        hoverOffset: 6,
                        borderWidth: 2,
                        borderColor: initialTheme.sliceBorderColor,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 12, font: { size: 11 }, color: initialTheme.textColor }
                        }
                    },
                    cutout: '65%',
                }
            }));
        }

        // 2. Chart: Tren Gate In vs Gate Out Timeline (Line / Area)
        const ctxTimeline = document.getElementById('chartGateTimeline');
        if (ctxTimeline) {
            activeCharts.push(new Chart(ctxTimeline, {
                type: 'line',
                data: {
                    labels: @json($chartData['gateTimeline']['labels']),
                    datasets: [
                        {
                            label: 'Gate In (Receiving)',
                            data: @json($chartData['gateTimeline']['receiving']),
                            borderColor: colors.blue,
                            backgroundColor: 'rgba(59, 130, 246, 0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointBackgroundColor: colors.blue,
                            pointRadius: 4,
                        },
                        {
                            label: 'Gate Out (Delivery)',
                            data: @json($chartData['gateTimeline']['delivery']),
                            borderColor: colors.emerald,
                            backgroundColor: 'rgba(16, 185, 129, 0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointBackgroundColor: colors.emerald,
                            pointRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { color: initialTheme.gridColor }
                        },
                        x: {
                            ticks: { font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { display: false }
                        }
                    }
                }
            }));
        }

        // 3. Chart: Okupansi Blok Depo Yard (Bar)
        const ctxBlocks = document.getElementById('chartBlockOccupancy');
        if (ctxBlocks) {
            activeCharts.push(new Chart(ctxBlocks, {
                type: 'bar',
                data: {
                    labels: @json($chartData['blocks']['labels']),
                    datasets: [{
                        label: 'Jumlah Kontainer Stacking',
                        data: @json($chartData['blocks']['data']),
                        backgroundColor: [colors.indigo, colors.blue, colors.cyan, colors.purple, colors.rose],
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { color: initialTheme.gridColor }
                        },
                        x: {
                            ticks: { font: { size: 9 }, color: initialTheme.tickColor },
                            grid: { display: false }
                        }
                    }
                }
            }));
        }

        // 4. Chart: Throughput Operasional per Shift (Grouped Bar)
        const ctxShifts = document.getElementById('chartShiftBreakdown');
        if (ctxShifts) {
            activeCharts.push(new Chart(ctxShifts, {
                type: 'bar',
                data: {
                    labels: @json($chartData['shifts']['labels']),
                    datasets: [
                        {
                            label: 'Gate In (Receiving)',
                            data: @json($chartData['shifts']['receiving']),
                            backgroundColor: colors.blue,
                            borderRadius: 6,
                        },
                        {
                            label: 'Gate Out (Delivery)',
                            data: @json($chartData['shifts']['delivery']),
                            backgroundColor: colors.emerald,
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { boxWidth: 12, font: { size: 11 }, color: initialTheme.textColor }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { color: initialTheme.gridColor }
                        },
                        x: {
                            ticks: { font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { display: false }
                        }
                    }
                }
            }));
        }

        // 5. Chart: Top Shipping Lines (Horizontal Bar)
        const ctxCustomerRanking = document.getElementById('chartCustomerRanking');
        if (ctxCustomerRanking) {
            activeCharts.push(new Chart(ctxCustomerRanking, {
                type: 'bar',
                data: {
                    labels: @json($chartData['customerRanking']['labels']),
                    datasets: [
                        {
                            label: 'Stok Kontainer',
                            data: @json($chartData['customerRanking']['containers']),
                            backgroundColor: colors.purple,
                            borderRadius: 6,
                        },
                        {
                            label: 'Pergerakan Gate (In+Out)',
                            data: @json($chartData['customerRanking']['movements']),
                            backgroundColor: colors.indigoLight,
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { boxWidth: 12, font: { size: 11 }, color: initialTheme.textColor }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { color: initialTheme.gridColor }
                        },
                        y: {
                            ticks: { font: { size: 10 }, color: initialTheme.tickColor },
                            grid: { display: false }
                        }
                    }
                }
            }));
        }

        // 6. Chart: Kondisi & Grade Kontainer (Polar Area)
        const ctxGrades = document.getElementById('chartContainerGrades');
        if (ctxGrades) {
            activeCharts.push(new Chart(ctxGrades, {
                type: 'polarArea',
                data: {
                    labels: @json($chartData['grades']['labels']),
                    datasets: [{
                        data: @json($chartData['grades']['data']),
                        backgroundColor: [
                            'rgba(244, 63, 94, 0.75)',
                            'rgba(16, 185, 129, 0.75)',
                            'rgba(59, 130, 246, 0.75)',
                            'rgba(245, 158, 11, 0.75)',
                            'rgba(139, 92, 246, 0.75)',
                        ],
                        borderWidth: 1.5,
                        borderColor: initialTheme.sliceBorderColor,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            ticks: { color: initialTheme.tickColor, backdropColor: 'transparent' },
                            grid: { color: initialTheme.angleGridColor },
                            angleLines: { color: initialTheme.angleGridColor }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, padding: 8, font: { size: 10 }, color: initialTheme.textColor }
                        }
                    }
                }
            }));
        }

        // 7. Chart: Estimasi Pendapatan Layanan Depo (Bar)
        const ctxRevenue = document.getElementById('chartRevenueStreams');
        if (ctxRevenue) {
            activeCharts.push(new Chart(ctxRevenue, {
                type: 'bar',
                data: {
                    labels: @json($chartData['revenueCategories']['labels']),
                    datasets: [{
                        label: 'Estimasi Pendapatan (Rp)',
                        data: @json($chartData['revenueCategories']['data']),
                        backgroundColor: [colors.amber, colors.emerald, colors.indigo, colors.blue],
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000).toLocaleString('id-ID') + 'k';
                                },
                                font: { size: 10 },
                                color: initialTheme.tickColor
                            },
                            grid: { color: initialTheme.gridColor }
                        },
                        x: {
                            ticks: { font: { size: 9 }, color: initialTheme.tickColor },
                            grid: { display: false }
                        }
                    }
                }
            }));
        }

        // 8. Chart: Status Armada Kapal (Pie)
        const ctxVessel = document.getElementById('chartVesselStatus');
        if (ctxVessel) {
            activeCharts.push(new Chart(ctxVessel, {
                type: 'pie',
                data: {
                    labels: @json($chartData['vesselStatus']['labels']),
                    datasets: [{
                        data: @json($chartData['vesselStatus']['data']),
                        backgroundColor: [colors.cyan, colors.blue, colors.amber],
                        borderWidth: 2,
                        borderColor: initialTheme.sliceBorderColor,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 10, font: { size: 11 }, color: initialTheme.textColor }
                        }
                    }
                }
            }));
        }

        window.addEventListener('app:themechange', function (e) {
            const isDark = e && e.detail ? !!e.detail.isDark : document.documentElement.classList.contains('dark');
            syncChartsTheme(isDark);
        });

    });

    // =========================================================================
    // TAB SWITCHING LOGIC (ALL, CONTAINERS, GATE, CUSTOMERS, FINANCE)
    // =========================================================================
    function switchReportTab(tabKey) {
        // Update URL/form field
        document.getElementById('active-tab-input').value = tabKey;

        // Reset Tab button styles
        document.querySelectorAll('.report-tab-btn').forEach(btn => {
            btn.classList.remove('border', 'border-primary-subtle', 'text-indigo');
            btn.classList.add('border-transparent', 'text-body-secondary');
        });

        const activeBtn = document.getElementById('tab-btn-' + tabKey);
        if (activeBtn) {
            activeBtn.classList.add('border', 'border-primary-subtle', 'text-indigo');
            activeBtn.classList.remove('border-transparent', 'text-body-secondary');
        }

        // Filter Chart Cards Visibility
        const chartCards = document.querySelectorAll('.chart-card');
        chartCards.forEach(card => {
            const cat = card.getAttribute('data-category');
            if (tabKey === 'all' || cat === tabKey) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        // Toggle Table Views
        const tableContainers = document.getElementById('table-container-wrapper');
        const tableGate = document.getElementById('table-gate-wrapper');
        const tableCustomers = document.getElementById('table-customers-wrapper');
        const tableFinance = document.getElementById('table-finance-wrapper');
        const titleElem = document.getElementById('table-report-title');
        const subTitleElem = document.getElementById('table-report-subtitle');

        [tableContainers, tableGate, tableCustomers, tableFinance].forEach(t => t && t.classList.add('d-none'));

        if (tabKey === 'gate') {
            tableGate.classList.remove('d-none');
            titleElem.textContent = 'Data Logbook Riwayat Gate In & Gate Out';
            subTitleElem.textContent = 'Pencatatan truk kontainer masuk (receiving) dan pengeluaran (delivery) depo.';
        } else if (tabKey === 'customers') {
            tableCustomers.classList.remove('d-none');
            titleElem.textContent = 'Data Pelanggan & Alokasi Armada Kapal';
            subTitleElem.textContent = 'Daftar rekapitulasi volume partner shipping lines dan kepemilikan armada.';
        } else if (tabKey === 'finance') {
            tableFinance.classList.remove('d-none');
            titleElem.textContent = 'Rincian Estimasi Tagihan & Layanan Depo';
            subTitleElem.textContent = 'Rincian pendapatan berdasarkan tarif aktivitas dan jasa penanganan depo.';
        } else {
            // all or containers
            tableContainers.classList.remove('d-none');
            titleElem.textContent = 'Data Rinci Master & Posisi Kontainer';
            subTitleElem.textContent = 'Daftar lengkap record data terverifikasi pada sistem depo.';
        }
    }

    // =========================================================================
    // SEARCH FILTER IN ACTIVE TABLE
    // =========================================================================
    // Search filtering & pagination for report tables is handled by React DomTablePagination.jsx

    // =========================================================================
    // EXPORT REPORT TO CSV UTILITY
    // =========================================================================
    function exportReportToCSV() {
        let visibleTable = document.querySelector('.report-table-section:not(.hidden) table');
        if (!visibleTable) visibleTable = document.querySelector('#table-containers-data');

        let csv = [];
        const rows = visibleTable.querySelectorAll('tr');

        for (let i = 0; i < rows.length; i++) {
            let row = [], cols = rows[i].querySelectorAll('td, th');
            for (let j = 0; j < cols.length - 1; j++) {
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
                data = data.replace(/"/g, '""');
                row.push('"' + data + '"');
            }
            if (row.length > 0) csv.push(row.join(','));
        }

        const csvString = '\uFEFF' + csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.setAttribute('href', url);
        link.setAttribute('download', 'Laporan_Depo_' + new Date().toISOString().slice(0, 10) + '.csv');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

<style>
    @media print {
        header, aside, #sidebar, #sidebar-backdrop, .report-tab-btn, form, button, select, input {
            display: none !important;
        }
        main {
            padding: 0 !important;
            background: #ffffff !important;
        }
        .chart-card {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #e2e8f0 !important;
        }
        .report-table-section {
            display: block !important;
        }
    }
</style>
@endsection
