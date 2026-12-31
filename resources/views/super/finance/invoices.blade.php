@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Messages -->
    <!-- 1. Header Page Title, Actions & Modal Triggers -->
    <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm bs-stack-3">
        {{-- Header Info (Icon, Title, Badge, Subtitle) --}}
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100 flex-shrink-0">
                <i class="fa-solid fa-file-invoice fs-4"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Manajemen Tagihan (Invoices)</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border-primary-subtle">
                        {{ count($allInvoices) }} Faktur Terdaftar
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Penerbitan, pelacakan status bayar, dan rekapitulasi faktur tagihan pelanggan depo.</p>
            </div>
        </div>

        {{-- Action Buttons Row (Full Width di bawah teks) --}}
        <div class="pt-3 border-top border-secondary-subtle d-flex flex-wrap align-items-center gap-2 w-100">
            <!-- Tombol Generate Invoice Otomatis -->
            <button type="button" onclick="openGenerateInvoiceModal()" class="w-100 w-sm-auto flex-grow-1 min-w-[200px] d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-white bg-gradient-indigo rounded-3 shadow shadow-indigo-100 cursor-pointer text-nowrap">
                <i class="fa-solid fa-wand-magic-sparkles fs-xs"></i>
                <span>Generate Invoice Otomatis</span>
            </button>

            <!-- Tombol Setel Rules Tagihan -->
            <button type="button" onclick="openRulesModal()" class="w-100 w-sm-auto flex-grow-1 min-w-[160px] d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border-secondary-subtle rounded-3 shadow-sm cursor-pointer text-nowrap">
                <i class="fa-solid fa-sliders text-indigo fs-xs"></i>
                <span>Setel Rules Tagihan</span>
            </button>

            <!-- Tombol Master Tarif -->
            <button type="button" data-href="{{ route('super.finance.tariffs') }}" class="w-100 w-sm-auto flex-grow-1 min-w-[160px] d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border-secondary-subtle rounded-3 shadow-sm cursor-pointer text-nowrap">
                <i class="fa-solid fa-tags text-success fs-xs"></i>
                <span>Master Tarif Layanan</span>
            </button>

            <!-- Tombol Buat Manual -->
            <button type="button" data-href="{{ route('super.finance.invoice_create') }}" class="w-100 w-sm-auto flex-grow-1 min-w-[140px] d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-indigo surface-soft-indigo border-primary-subtle rounded-3 shadow-sm text-nowrap">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Manual Builder</span>
            </button>

            <!-- Tombol Export Excel -->
            <button type="button" data-href="{{ route('super.finance.export_excel') }}" class="w-100 w-sm-auto flex-grow-1 min-w-[130px] d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-medium text-success surface-soft-emerald border-success-subtle rounded-3 shadow-sm text-nowrap">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Export Excel</span>
            </button>
        </div>
    </div>

    <!-- Active Billing Rules Overview Banner -->
    <div class="rounded-4 p-3 p-sm-4 text-white shadow-lg border-primary-subtle">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="bs-stack-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold btn-indigo text-indigo border-primary-subtle">
                        <i class="fa-solid fa-circle-check text-indigo fs-2xs"></i> Rules Billing Aktif
                    </span>
                    <span class="fs-xs text-body-secondary fw-medium">· 3 Jenis Invoice & Aturan Khusus Pelanggan</span>
                </div>
                <h3 class="fs-5 fw-bold text-white d-flex align-items-center gap-2">
                    <span>Sistem Penagihan Depo: 3 Jenis Layanan Invoice</span>
                </h3>
                <p class="fs-xs text-light max-w-3xl lh-lg">
                    Mendukung penerbitan faktur tagihan untuk 3 jenis invoice utama depo: <span class="fw-bold text-primary">Tagihan LOLO & Storage Box Container</span>, <span class="fw-bold text-warning">Storage Outdoor</span>, dan <span class="fw-bold text-indigo">Storage Indoor</span>, serta setelan khusus per pelanggan seperti <span class="fw-bold text-warning">ICONLINE</span> (tagihan LOLO & Storage Box Container ditagihkan setiap 2 periode: 01-15 dan 16-30 per bulan).
                </p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" onclick="openRulesModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-indigo bg-indigo-200 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-gear fs-xs"></i>
                    <span>Kelola Rules</span>
                </button>
            </div>
        </div>

        <!-- 3 Badges Jenis Layanan Invoice Depo -->
        <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3 mt-3 pt-3 border-top border-primary-subtle fs-xs">
            <!-- 1. LOLO & Storage Box Container -->
            <div class="bg-body rounded-3 p-3 border border-white/10">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-white d-flex align-items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-primary fs-xs"></i> 1. LOLO & Storage Box Container
                    </span>
                    <span class="fs-2xs text-primary bg-primary text-white px-2 py-1 rounded-2 font-monospace">General & Custom</span>
                </div>
                <div class="fs-2xs text-light bs-stack-1">
                    <div>LOLO 20ft: Rp {{ number_format($billingRules['general']['categories']['lolo_container']['rate_20'] ?? 175000, 0, ',', '.') }} / lift</div>
                    <div class="fs-2xs text-blue-200/80">Storage 20ft: Rp {{ number_format($billingRules['general']['categories']['storage_container']['rate_20'] ?? 7500, 0, ',', '.') }} / hari (Free {{ $billingRules['general']['categories']['storage_container']['free_days'] ?? 5 }} Hari)</div>
                </div>
            </div>

            <!-- 2. Storage Outdoor -->
            <div class="bg-body rounded-3 p-3 border border-white/10">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-white d-flex align-items-center gap-2">
                        <i class="fa-solid fa-sun text-warning fs-xs"></i> 2. Storage Outdoor
                    </span>
                    <span class="fs-2xs text-warning btn-amber px-2 py-1 rounded-2 font-monospace">General</span>
                </div>
                <div class="fs-2xs text-light bs-stack-1">
                    <div>Open Yard · Rp {{ number_format($billingRules['general']['categories']['storage_outdoor']['default_rate'] ?? 16000, 0, ',', '.') }} / m² / bln</div>
                    <div class="fs-2xs text-amber-200/80">Penumpukan area kargo terbuka luar ruangan</div>
                </div>
            </div>

            <!-- 3. Storage Indoor -->
            <div class="bg-body rounded-3 p-3 border border-white/10">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-white d-flex align-items-center gap-2">
                        <i class="fa-solid fa-warehouse text-indigo fs-xs"></i> 3. Storage Indoor
                    </span>
                    <span class="fs-2xs text-indigo btn-indigo px-2 py-1 rounded-2 font-monospace">General</span>
                </div>
                <div class="fs-2xs text-light bs-stack-1">
                    <div>Ruang Gudang · Rp {{ number_format($billingRules['general']['categories']['storage_indoor']['default_rate'] ?? ($billingRules['general']['categories']['storage_gudang']['default_rate'] ?? 6500), 0, ',', '.') }} / m² / bln</div>
                    <div class="fs-2xs text-purple-200/80">Sewa ruang gudang penyimpanan tertutup</div>
                </div>
            </div>
        </div>

        <!-- Highlight Custom Rules Customer ICONLINE -->
        <div class="mt-2 btn-amber border-warning-subtle rounded-3 p-2 px-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 fs-xs">
            <div class="d-flex align-items-center gap-2">
                <span class="w-6 h-6 rounded-3 btn-amber text-body fw-bold text-center leading-6 fs-xs flex-shrink-0">⭐</span>
                <div>
                    <span class="fw-bold text-warning">Otomatis Invoice Customer ICON (ICONLINE) Aktif:</span>
                    <span class="text-light ms-1">Data terambil otomatis setelah selesai <span class="fw-bold text-white">1 siklus prefix Receiving &amp; Delivery</span>, terbagi menjadi 2 periode tagihan setiap tanggal <span class="text-decoration-underline decoration-amber-400 fw-semibold">01 - 15</span> dan <span class="text-decoration-underline decoration-amber-400 fw-semibold">16 - 31</span> per bulan (dirinci per hari dari setiap container delivery).</span>
                </div>
            </div>
            <button type="button" onclick="openRulesModal('customer', '12')" class="text-warning text-decoration-underline fs-2xs fw-semibold text-nowrap cursor-pointer">
                Edit Rules ICONLINE &rarr;
            </button>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. PANEL OTOMATIS INVOICE CUSTOMER ICON (2 PERIODE: 01-15 & 16-31) -->
    <!-- ===================================================================== -->
    <div class="bg-body rounded-4 border-primary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-primary-subtle d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="d-flex align-items-start align-items-sm-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-rotate fs-6"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="fs-6 fw-bold text-body">Otomatis Invoice LOLO &amp; Storage Box Container — Customer ICON</h2>
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border-success-subtle">
                            <i class="fa-solid fa-check-double fs-2xs"></i> 1 Prefix Receiving + Delivery
                        </span>
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                            {{ $iconPairedData['paired_count'] ?? count($iconPairedData['paired'] ?? []) }} Siklus Selesai
                        </span>
                        @if(($iconPairedData['in_yard_count'] ?? 0) > 0)
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-medium bg-body-tertiary text-body-secondary border-secondary-subtle" title="Kontainer yang baru Receiving (Gate-In) dan belum Delivery belum ditagihkan sampai siklus selesai">
                            {{ $iconPairedData['in_yard_count'] }} Masih di Yard (Belum Delivery)
                        </span>
                        @endif
                    </div>
                    <p class="fs-xs text-body-secondary mt-1">
                        Setiap kontainer yang telah menyelesaikan 1 siklus Receiving (Lift-Off) &amp; Delivery (Lift-On) otomatis masuk ke tagihan periode <strong class="text-body-secondary">Tanggal 01 - 15</strong> atau <strong class="text-body-secondary">Tanggal 16 - 31</strong> sesuai tanggal delivery.
                    </p>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                <div class="d-flex align-items-center gap-2 bg-body border-secondary-subtle rounded-3 px-3 py-2 shadow-sm">
                    <i class="fa-regular fa-calendar text-indigo fs-xs"></i>
                    <span class="fs-xs fw-semibold text-body-secondary">Bulan:</span>
                    <select id="icon-ActiveMonthSelect" onchange="iconPeriodEngine.onMonthChange(this.value)" class="fs-xs fw-bold text-body bg-transparent cursor-pointer">
                        @foreach($iconMonths as $ym)
                            @php
                                $ymLabel = \Carbon\Carbon::parse($ym . '-01')->translatedFormat('F Y');
                            @endphp
                            <option value="{{ $ym }}" {{ $ym === $defaultIconMonth ? 'selected' : '' }}>{{ $ymLabel }} ({{ $ym }})</option>
                        @endforeach
                    </select>
                </div>

                <form method="POST" action="{{ route('super.finance.invoice_generate') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="customer_id" value="{{ $iconCustomerId ?? 12 }}">
                    <input type="hidden" name="rule_type" value="custom">
                    <input type="hidden" name="period_type" value="both_periods">
                    <input type="hidden" name="period_month" id="syncFormMonthInput" value="{{ $defaultIconMonth }}">
                    <input type="hidden" name="categories[]" value="lolo_storage_container">
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-arrows-rotate fs-xs"></i>
                        <span>Sinkronkan 2 Periode Otomatis</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- 2 Period Summary Cards (Periode 1: 01-15 & Periode 2: 16-31) -->
        <div class="p-3 d-grid bs-cols-1 bs-lg-cols-2 gap-3 bg-body-tertiary" id="icon-period-cards-container">
            {{-- Dirender secara realtime oleh iconPeriodEngine --}}
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. MAIN DATA CARD: 3 REALTIME TABS (FAKTUR, DETAIL PER HARI, DETAIL KONTAINER) -->
    <!-- ===================================================================== -->
    <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden" id="main-invoices-workspace">

        <!-- Tab Navigation Header -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
            <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-4 -mb-px">
                <button type="button" id="main-tab-btn-invoices" onclick="switchWorkspaceTab('invoices')" class="pb-3 px-2 border-b-2 border-primary-subtle fw-bold fs-xs text-indigo d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Daftar Faktur Tagihan</span>
                    <span id="dt-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-bold font-monospace">
                        {{ count($allInvoices ?? []) }}
                    </span>
                </button>

                <button type="button" id="main-tab-btn-daily" onclick="switchWorkspaceTab('daily')" class="pb-3 px-2 border-b-2 border-transparent fw-bold fs-xs text-body-secondary d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-calendar-day text-warning"></i>
                    <span>Detail Per Hari Delivery (ICON: 01-15 &amp; 16-31)</span>
                    <span id="daily-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-bold font-monospace">0 Hari</span>
                </button>

                <button type="button" id="main-tab-btn-containers" onclick="switchWorkspaceTab('containers')" class="pb-3 px-2 border-b-2 border-transparent fw-bold fs-xs text-body-secondary d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-boxes-stacked text-success"></i>
                    <span>Detail Setiap Container Delivery (1 Prefix Rec+Del)</span>
                    <span id="containers-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-bold font-monospace">0 Box</span>
                </button>
            </div>

            <div class="d-flex align-items-center gap-2 pb-3">
                <div class="fs-xs text-body-secondary align-items-center gap-2 d-none d-sm-flex">
                    <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                    <span>Realtime Filter Engine</span>
                </div>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- TAB PANE 1: DAFTAR FAKTUR TAGIHAN (INVOICES) -->
        <!-- ================================================================= -->
        <div id="workspace-pane-invoices">
            <!-- Search & Realtime Filter Toolbar -->
            <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                    <!-- Search Input -->
                    <div class="bs-lg-col-span-2 position-relative">
                        <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                            <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                        </div>
                        <input autocomplete="off" type="text"
                               id="dt-search-input"
                               oninput="dtEngine.onSearchInput(this.value)"
                               placeholder="Cari No. Invoice, Customer, Periode (01-15 / 16-31)..."
                               class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body placeholder-gray-400 shadow-sm">
                        <button type="button"
                                id="dt-search-clear"
                                onclick="dtEngine.clearSearch()"
                                class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                            <i class="fa-solid fa-circle-xmark fs-xs"></i>
                        </button>
                    </div>

                    <!-- Filter Customer -->
                    <div>
                        <select id="dt-filter-customer" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary shadow-sm cursor-pointer">
                            <option value="">Semua Customer</option>
                            <option value="ICON">ICON (ICONLINE)</option>
                            @foreach($customers as $c)
                                <option value="{{ $c['name'] }}">{{ $c['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Periode Tagihan -->
                    <div>
                        <select id="dt-filter-period" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary shadow-sm cursor-pointer">
                            <option value="">Semua Periode Tagihan</option>
                            <option value="first_half">Periode 1 (Tanggal 01 - 15)</option>
                            <option value="second_half">Periode 2 (Tanggal 16 - 31)</option>
                            <option value="full_month">Bulanan Penuh</option>
                        </select>
                    </div>

                    <!-- Filter Jenis Layanan -->
                    <div>
                        <select id="dt-filter-type" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary shadow-sm cursor-pointer">
                            <option value="">Semua Jenis Invoice</option>
                            <option value="lolo_storage_container">LOLO &amp; Storage Box Container</option>
                            <option value="storage_outdoor">Storage Outdoor</option>
                            <option value="storage_indoor">Storage Indoor</option>
                        </select>
                    </div>

                    <!-- Filter Status & Reset -->
                    <div class="d-flex align-items-center gap-2">
                        <select id="dt-filter-status" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body-secondary shadow-sm cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="unpaid">Belum Bayar (Unpaid)</option>
                            <option value="paid">Lunas (Paid)</option>
                            <option value="overdue">Jatuh Tempo (Overdue)</option>
                        </select>

                        <button type="button"
                                onclick="dtEngine.resetAllFilters()"
                                class="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer flex-shrink-0"
                                title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Invoices Table -->
            <div class="table-responsive min-h-[280px] position-relative">
                <table class="w-100 text-start border-collapse min-w-[1100px] text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-bold text-body-secondary user-select-none">
                            <th scope="col" onclick="dtEngine.sortBy('invoice_number')" class="py-3 ps-3 pe-3 cursor-pointer">
                                <div class="d-flex align-items-center gap-2">
                                    <span>No. Invoice &amp; Ref</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="invoice_number"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('customer_name')" class="px-3 py-3 cursor-pointer">
                                <div class="d-flex align-items-center gap-2">
                                    <span>Customer</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="customer_name"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('period_label')" class="px-3 py-3 cursor-pointer">
                                <div class="d-flex align-items-center gap-2">
                                    <span>Periode Tagihan</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="period_label"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('total_boxes')" class="px-3 py-3 text-center cursor-pointer">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <span>Siklus 1 Prefix (Rec+Del)</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="total_boxes"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('total_lolo')" class="px-3 py-3 text-end cursor-pointer">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span>Total LOLO</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="total_lolo"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('total_storage')" class="px-3 py-3 text-end cursor-pointer">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span>Total Storage Box</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="total_storage"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('tax_amount')" class="px-3 py-3 text-end cursor-pointer">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span>PPN (11%)</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="tax_amount"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('grand_total')" class="px-3 py-3 text-end cursor-pointer">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span>Grand Total</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="grand_total"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" onclick="dtEngine.sortBy('raw_status')" class="px-3 py-3 text-center cursor-pointer">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <span>Status</span>
                                    <span class="dt-sort-icon text-body-secondary" data-col="raw_status"><i class="fa-solid fa-sort fs-2xs"></i></span>
                                </div>
                            </th>
                            <th scope="col" class="py-3 ps-3 pe-3 text-end">
                                <span>Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="dt-tbody" class="bs-divide-y bg-body fs-xs text-body-secondary">
                        {{-- Dirender oleh dtEngine --}}
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
                <div id="dt-info-text" class="text-body-secondary fw-medium">
                    Menampilkan <strong id="dt-info-start" class="text-body">1</strong> sampai <strong id="dt-info-end" class="text-body">10</strong> dari <strong id="dt-info-total" class="text-body">0</strong> faktur tagihan
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div id="dt-pagination" class="d-flex align-items-center gap-1"></div>
                    <div class="d-flex align-items-center gap-2 ps-2 border-start border-secondary-subtle">
                        <select id="dt-page-size" onchange="dtEngine.onPageSizeChange(this.value)" class="px-2 py-1 bg-body border-secondary-subtle rounded-2 fs-xs fw-medium text-body-secondary cursor-pointer shadow-sm">
                            <option value="10">10 / halaman</option>
                            <option value="25">25 / halaman</option>
                            <option value="50">50 / halaman</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- TAB PANE 2: REKAPITULASI PER HARI DELIVERY (ICON 2 PERIODE: 01-15 & 16-31) -->
        <!-- ================================================================= -->
        <div id="workspace-pane-daily" class="d-none">
            <!-- Realtime Filter Toolbar for Daily Breakdown -->
            <div class="p-3 surface-soft-amber border-bottom border-secondary-subtle">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-12 gap-3 align-items-end">
                    <div class="bs-lg-col-span-2">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Bulan Tagihan</label>
                        <select id="daily-filter-month" onchange="iconPeriodEngine.onMonthChange(this.value)" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body cursor-pointer">
                            @foreach($iconMonths as $ym)
                                @php $ymLabel = \Carbon\Carbon::parse($ym . '-01')->translatedFormat('F Y'); @endphp
                                <option value="{{ $ym }}" {{ $ym === $defaultIconMonth ? 'selected' : '' }}>{{ $ymLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bs-lg-col-span-3">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Periode Tagihan ICON</label>
                        <select id="daily-filter-period" onchange="iconPeriodEngine.onPeriodFilterChange(this.value)" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body cursor-pointer">
                            <option value="all">Semua (Periode 1: 01-15 &amp; Periode 2: 16-31)</option>
                            <option value="first_half">Periode 1 (Tanggal 01 s/d 15)</option>
                            <option value="second_half">Periode 2 (Tanggal 16 s/d 31)</option>
                        </select>
                    </div>

                    <div class="bs-lg-col-span-2">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Size / Status</label>
                        <select id="daily-filter-sizestatus" onchange="iconPeriodEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-medium text-body-secondary cursor-pointer">
                            <option value="all">Semua Size &amp; Status</option>
                            <option value="full_20">20' Full</option>
                            <option value="full_40">40' Full</option>
                            <option value="empty_20">20' Empty</option>
                            <option value="empty_40">40' Empty</option>
                        </select>
                    </div>

                    <div class="bs-lg-col-span-3">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Cari No. Kontainer / Prefix / Tanggal</label>
                        <div class="position-relative">
                            <input autocomplete="off" type="text" id="daily-filter-search" oninput="iconPeriodEngine.onSearchChange(this.value)" placeholder="Contoh: ICCU, 05 Juli, RO/DO..." class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body">
                            <i class="fa-solid fa-magnifying-glass text-body-secondary fs-xs position-absolute left-3 top-2.5"></i>
                        </div>
                    </div>

                    <div class="bs-lg-col-span-2 d-flex align-items-center gap-2">
                        <button type="button" onclick="iconPeriodEngine.toggleAllDays()" id="btn-toggle-all-days" class="flex-grow-1 px-3 py-2 fs-xs fw-bold text-indigo surface-soft-indigo border-primary-subtle rounded-3 cursor-pointer text-nowrap">
                            <i class="fa-solid fa-angles-down me-1"></i> Buka Semua Hari
                        </button>
                        <button type="button" onclick="iconPeriodEngine.resetFilters()" class="px-2 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Daily Delivery Summary Table -->
            <div class="table-responsive">
                <table class="w-100 text-start border-collapse min-w-[1100px] fs-xs text-nowrap">
                    <thead>
                        <tr class="bg-dark text-white fw-bold text-uppercase fs-2xs">
                            <th class="py-3 ps-3 pe-2">Tanggal Delivery</th>
                            <th class="py-3 px-2 text-center">Periode</th>
                            <th class="py-3 px-2 text-center app-modal-backdrop">20' Full</th>
                            <th class="py-3 px-2 text-center app-modal-backdrop">40' Full</th>
                            <th class="py-3 px-2 text-center app-modal-backdrop">20' Empty</th>
                            <th class="py-3 px-2 text-center app-modal-backdrop">40' Empty</th>
                            <th class="py-3 px-2 text-center">Total Box (Rec+Del)</th>
                            <th class="py-3 px-3 text-end">Biaya LOLO Harian<br><span class="fs-2xs fw-normal text-light">(Lift-Off + Lift-On)</span></th>
                            <th class="py-3 px-2 text-center">Total Hari Storage</th>
                            <th class="py-3 px-3 text-end">Biaya Storage Harian<br><span class="fs-2xs fw-normal text-light">(Tgl Rec s/d Tgl Del)</span></th>
                            <th class="py-3 px-3 text-end">Subtotal Harian</th>
                            <th class="py-3 px-3 text-end">Total + PPN 11%</th>
                            <th class="py-3 ps-2 pe-3 text-end">Detail Kontainer</th>
                        </tr>
                    </thead>
                    <tbody id="daily-breakdown-tbody" class="bs-divide-y bg-body">
                        {{-- Dirender oleh iconPeriodEngine --}}
                    </tbody>
                    <tfoot id="daily-breakdown-tfoot" class="border bg-body-tertiary border-t-2 border-secondary-subtle fw-bold text-body">
                        {{-- Dirender oleh iconPeriodEngine --}}
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- TAB PANE 3: DETAIL SETIAP CONTAINER DELIVERY (1 PREFIX REC + DEL) -->
        <!-- ================================================================= -->
        <div id="workspace-pane-containers" class="d-none">
            <!-- Realtime Filter Toolbar for Individual Containers -->
            <div class="p-3 surface-soft-emerald border-bottom border-secondary-subtle">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-12 gap-3 align-items-end">
                    <div class="bs-lg-col-span-2">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Bulan Delivery</label>
                        <select id="cont-filter-month" onchange="iconPeriodEngine.onMonthChange(this.value)" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body cursor-pointer">
                            @foreach($iconMonths as $ym)
                                @php $ymLabel = \Carbon\Carbon::parse($ym . '-01')->translatedFormat('F Y'); @endphp
                                <option value="{{ $ym }}" {{ $ym === $defaultIconMonth ? 'selected' : '' }}>{{ $ymLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bs-lg-col-span-2">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Periode Tagihan</label>
                        <select id="cont-filter-period" onchange="iconPeriodEngine.onPeriodFilterChange(this.value)" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-bold text-body cursor-pointer">
                            <option value="all">Semua (01-15 &amp; 16-31)</option>
                            <option value="first_half">Periode 1 (01 - 15)</option>
                            <option value="second_half">Periode 2 (16 - 31)</option>
                        </select>
                    </div>

                    <div class="bs-lg-col-span-2">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Tanggal Delivery Harian</label>
                        <select id="cont-filter-date" onchange="iconPeriodEngine.onDateFilterChange(this.value)" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-medium text-body-secondary cursor-pointer">
                            <option value="all">Semua Tanggal</option>
                        </select>
                    </div>

                    <div class="bs-lg-col-span-2">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Size / Status</label>
                        <select id="cont-filter-sizestatus" onchange="iconPeriodEngine.onContainerSizeFilterChange(this.value)" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs fw-medium text-body-secondary cursor-pointer">
                            <option value="all">Semua Size &amp; Status</option>
                            <option value="full_20">20' Full</option>
                            <option value="full_40">40' Full</option>
                            <option value="empty_20">20' Empty</option>
                            <option value="empty_40">40' Empty</option>
                        </select>
                    </div>

                    <div class="bs-lg-col-span-3">
                        <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Cari Prefix / Nomor Kontainer</label>
                        <div class="position-relative">
                            <input autocomplete="off" type="text" id="cont-filter-search" oninput="iconPeriodEngine.onSearchChange(this.value)" placeholder="Ketik No. Kontainer (misal: ICCU)..." class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-xs text-body">
                            <i class="fa-solid fa-magnifying-glass text-body-secondary fs-xs position-absolute left-3 top-2.5"></i>
                        </div>
                    </div>

                    <div class="bs-lg-col-span-1 d-flex justify-content-end">
                        <button type="button" onclick="iconPeriodEngine.resetFilters()" class="w-100 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Individual Container Delivery Table -->
            <div class="table-responsive">
                <table class="w-100 text-start border-collapse min-w-[1150px] fs-xs text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle fw-bold text-body-secondary text-uppercase fs-2xs">
                            <th class="py-3 ps-3 pe-2 w-12">No</th>
                            <th class="py-3 px-2">Tgl Delivery</th>
                            <th class="py-3 px-2 text-center">Periode</th>
                            <th class="py-3 px-2">No. Kontainer (Prefix)</th>
                            <th class="py-3 px-2 text-center">Size / Status</th>
                            <th class="py-3 px-2">Receiving (Gate-In)</th>
                            <th class="py-3 px-2">Delivery (Gate-Out)</th>
                            <th class="py-3 px-2 text-center">Lama Storage</th>
                            <th class="py-3 px-2 text-end">Biaya LOLO<br><span class="fs-2xs fw-normal text-body-secondary">(Lift-Off + Lift-On)</span></th>
                            <th class="py-3 px-2 text-end">Biaya Storage<br><span class="fs-2xs fw-normal text-body-secondary">(Hari × Tarif)</span></th>
                            <th class="py-3 px-2 text-end">Subtotal</th>
                            <th class="py-3 ps-2 pe-3 text-end">Total (+PPN 11%)</th>
                        </tr>
                    </thead>
                    <tbody id="cont-breakdown-tbody" class="bs-divide-y bg-body">
                        {{-- Dirender oleh iconPeriodEngine --}}
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer for Container Breakdown -->
            <div class="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
                <div class="text-body-secondary fw-medium">
                    Menampilkan <strong id="cont-info-start" class="text-body">0</strong> sampai <strong id="cont-info-end" class="text-body">0</strong> dari <strong id="cont-info-total" class="text-body">0</strong> siklus container delivery
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div id="cont-pagination" class="d-flex align-items-center gap-1"></div>
                    <select id="cont-page-size" onchange="iconPeriodEngine.onContPageSizeChange(this.value)" class="px-2 py-1 bg-body border-secondary-subtle rounded-2 fs-xs fw-medium text-body-secondary cursor-pointer">
                        <option value="25">25 / halaman</option>
                        <option value="50">50 / halaman</option>
                        <option value="100">100 / halaman</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- MODAL 1: BUAT INVOICE BARU (DYNAMIC MULTI-ITEMS & AUTO PPN) -->
<!-- ========================================================================= -->
<div id="createInvoiceModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-3xl w-100 max-h-[90vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Header -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm">
                    <i class="fa-solid fa-file-circle-plus fs-5"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Penerbitan Faktur Tagihan Baru</h3>
                    <p class="fs-xs text-body-secondary">Lengkapi data pelanggan, rincian biaya layanan, dan kalkulasi PPN</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateInvoiceModal()" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form method="POST" action="{{ route('super.finance.invoice_store') }}" class="overflow-y-auto p-3 bs-stack-4 flex-grow-1 fs-xs">
            @csrf
            
            <!-- Grid Identitas Customer & Tanggal -->
            <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Nama Customer / Shipping Line <span class="text-danger">*</span></label>
                    <select name="customer_name" id="modalCustomerSelect" onchange="fillCustomerInfo(this)" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c['name'] }}" data-code="{{ $c['code'] }}" data-id="{{ $c['id'] }}">{{ $c['name'] }} ({{ $c['code'] }})</option>
                        @endforeach
                    </select>
                    <input type="hidden" name="customer_code" id="modalCustomerCode">
                    <input type="hidden" name="customer_id" id="modalCustomerId">
                </div>

                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Jenis Invoice / Layanan <span class="text-danger">*</span></label>
                    <select name="invoice_type" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                        <option value="lolo_storage_container">1. Tagihan LOLO & Storage Box Container</option>
                        <option value="storage_outdoor">2. Tagihan Storage Outdoor</option>
                        <option value="storage_indoor">3. Tagihan Storage Indoor</option>
                        <option value="all">Paket Terpadu (All-in-One)</option>
                    </select>
                </div>

                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Tanggal Terbit Faktur <span class="text-danger">*</span></label>
                    <input type="date" name="issue_date" value="{{ date('Y-m-d') }}" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                </div>

                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Batas Jatuh Tempo (Due Date) <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                </div>
            </div>

            <!-- Rincian Item Tagihan Dinamis -->
            <div class="border-secondary-subtle rounded-3 p-3 bg-body-tertiary bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h4 class="fs-xs fw-bold text-body text-uppercase">Rincian Komponen Biaya (Items)</h4>
                    <button type="button" onclick="addInvoiceItemRow()" class="d-inline-flex align-items-center gap-2 px-3 py-1 fs-xs fw-semibold text-indigo surface-soft-indigo rounded-3 cursor-pointer">
                        <i class="fa-solid fa-plus fs-2xs"></i>
                        <span>Tambah Baris Item</span>
                    </button>
                </div>

                <div id="invoiceItemsContainer" class="bs-stack-2">
                    <!-- Row 1 Default -->
                    <div class="d-grid bs-cols-12 gap-2 align-items-center bg-body p-2 rounded-3 border-secondary-subtle item-row">
                        <div class="bs-col-span-5">
                            <input type="text" name="item_description[]" placeholder="Deskripsi layanan (misal: Storage 40ft HC 10 Hari)" required class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs item-desc">
                        </div>
                        <div class="bs-col-span-2">
                            <input type="text" name="item_size[]" placeholder="Ukuran/Tipe" value="40ft HC" class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs">
                        </div>
                        <div class="bs-col-span-2">
                            <input type="number" name="item_quantity[]" value="1" min="1" step="any" oninput="calculateInvoiceTotal()" placeholder="Qty" required class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-center item-qty">
                        </div>
                        <div class="bs-col-span-2">
                            <input type="number" name="item_price[]" value="0" min="0" step="any" oninput="calculateInvoiceTotal()" placeholder="Harga Satuan" required class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-end item-price">
                        </div>
                        <div class="bs-col-span-1 text-center">
                            <button type="button" onclick="removeInvoiceItemRow(this)" class="text-body-secondary p-1">
                                <i class="fa-solid fa-trash fs-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Pajak PPN & Kalkulasi Final -->
            <div class="surface-soft-indigo p-3 rounded-3 border-primary-subtle bs-stack-3">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3 fs-xs">
                    <div>
                        <label class="d-block fw-semibold text-body-secondary mb-1">Tarif Pajak PPN (%)</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="tax_rate" id="modalTaxRate" value="{{ $settings['ppn_rate'] ?? 11 }}" step="0.1" oninput="calculateInvoiceTotal()" class="w-20 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-bold text-center">
                            <span class="fw-bold text-body-secondary">%</span>
                        </div>
                    </div>

                    <div>
                        <label class="d-block fw-semibold text-body-secondary mb-1">Mode PPN</label>
                        <select name="tax_mode" id="modalTaxMode" onchange="calculateInvoiceTotal()" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-medium">
                            <option value="exclude" {{ ($settings['ppn_mode'] ?? 'exclude') === 'exclude' ? 'selected' : '' }}>Exclude (+ ditambahkan)</option>
                            <option value="include" {{ ($settings['ppn_mode'] ?? '') === 'include' ? 'selected' : '' }}>Include (sudah termasuk)</option>
                        </select>
                    </div>

                    <div>
                        <label class="d-block fw-semibold text-body-secondary mb-1">Potongan Diskon (IDR)</label>
                        <input type="number" name="discount_amount" id="modalDiscount" value="0" min="0" oninput="calculateInvoiceTotal()" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-end fw-medium">
                    </div>
                </div>

                <!-- Live Summary Calculation -->
                <div class="border-top border-primary-subtle pt-3 bs-stack-2 fs-xs">
                    <div class="d-flex align-items-center justify-content-between text-body-secondary">
                        <span>Subtotal Item:</span>
                        <span id="previewSubtotal" class="fw-bold text-body">Rp 0</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between text-body-secondary">
                        <span>PPN (<span id="previewPpnRate">{{ $settings['ppn_rate'] ?? 11 }}</span>%):</span>
                        <span id="previewPpnAmount" class="fw-bold text-body">Rp 0</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between fs-sm fw-bold text-indigo pt-1 border-top border-primary-subtle">
                        <span>Grand Total Tagihan:</span>
                        <span id="previewGrandTotal" class="fs-6 text-indigo">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Catatan / Instruksi Pembayaran -->
            <div>
                <label class="d-block fw-bold text-body-secondary mb-1">Catatan Tambahan / Instruksi Rekening</label>
                <textarea name="notes" rows="2" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs" placeholder="Catatan instruksi transfer bank...">Mohon transfer pembayaran ke rekening BCA 829-019-8822 a/n PT Cipta Sinergi Sejahtera.</textarea>
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeCreateInvoiceModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                    Terbitkan & Simpan Invoice
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: TANDAI LUNAS (MARK AS PAID) -->
<!-- ========================================================================= -->
<div id="payModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg animate-in fade-in zoom-in-95">
        <div class="d-flex align-items-center gap-3 pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-money-bill-check fs-5"></i>
            </div>
            <div>
                <h3 class="fs-6 fw-bold text-body">Konfirmasi Pelunasan Tagihan</h3>
                <p class="fs-xs text-body-secondary" id="payModalInvoiceNum">Invoice #</p>
            </div>
        </div>

        <form id="payModalForm" method="POST" action="" class="bs-stack-3 fs-xs">
            @csrf
            <div>
                <label class="d-block fw-bold text-body-secondary mb-1">Total Tagihan</label>
                <input type="text" id="payModalAmount" readonly class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-bold text-body">
            </div>

            <div>
                <label class="d-block fw-bold text-body-secondary mb-1">Metode Pembayaran <span class="text-danger">*</span></label>
                <select name="payment_method" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                    <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                    <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                    <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                    <option value="Cash / Kasir Depo">Cash / Tunai Kasir Depo</option>
                    <option value="Giro / Cek Bank">Giro / Cek Bank</option>
                </select>
            </div>

            <div>
                <label class="d-block fw-bold text-body-secondary mb-1">Nomor Bukti Transfer / Slip Bank</label>
                <input type="text" name="payment_reference" placeholder="Contoh: TRF-BCA-889102" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
            </div>

            <div>
                <label class="d-block fw-bold text-body-secondary mb-1">Tanggal Bayar <span class="text-danger">*</span></label>
                <input type="date" name="paid_at" value="{{ date('Y-m-d') }}" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closePayModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white bg-success rounded-3 shadow-sm cursor-pointer">
                    Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: GENERATE INVOICE OTOMATIS (GENERAL & CUSTOM RULES) -->
<!-- ========================================================================= -->
<div id="generateInvoiceModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-2xl w-100 max-h-[92vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Header -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body text-white d-flex align-items-center justify-content-center border border-white/20">
                    <i class="fa-solid fa-wand-magic-sparkles fs-5 text-warning"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Generate Invoice Otomatis</h3>
                    <p class="fs-xs text-indigo">Penerbitan faktur berbasis database dengan General Rules atau Custom Rules Pelanggan</p>
                </div>
            </div>
            <button type="button" onclick="closeGenerateInvoiceModal()" class="text-white p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form method="POST" action="{{ route('super.finance.invoice_generate') }}" class="overflow-y-auto p-3 bs-stack-3 flex-grow-1 fs-xs">
            @csrf

            <!-- 1. Pilih Pelanggan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">Pilih Pelanggan Depo <span class="text-danger">*</span></label>
                <select name="customer_id" id="genCustomerSelect" onchange="onGenCustomerSelect(this)" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                    <option value="">-- Pilih Customer Terdaftar --</option>
                    @foreach($customers as $c)
                        @php
                            $cId = (string)($c['id'] ?? $c['customer_id'] ?? '');
                            $cRule = $billingRules['customers'][$cId] ?? null;
                            $isCustom = ($cRule && ($cRule['rule_type'] ?? '') === 'custom');
                        @endphp
                        <option value="{{ $c['id'] }}" 
                                data-id="{{ $c['id'] }}" 
                                data-code="{{ $c['code'] }}" 
                                data-is-custom="{{ $isCustom ? '1' : '0' }}" 
                                data-cycle="{{ $cRule['billing_cycle'] ?? 'monthly' }}"
                                data-categories="{{ json_encode($cRule['active_categories'] ?? ['storage_container', 'lolo_container']) }}"
                                data-notes="{{ $cRule['notes'] ?? 'Mengikuti General Invoice Rules Depo' }}"
                                {{ $c['id'] == 12 ? 'selected' : '' }}>
                            {{ $c['name'] }} ({{ $c['code'] }}) {{ $isCustom ? '⭐ [Rules Khusus: 2 Periode]' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Customer Dynamic Rule Info Box -->
            <div id="genRuleInfoBox" class="p-3 rounded-3 border btn-amber border-warning-subtle text-warning">
                <div class="d-flex align-items-start gap-2">
                    <span id="genRuleIcon" class="fs-6 mt-1">⭐</span>
                    <div class="bs-stack-1">
                        <div class="fw-bold d-flex align-items-center gap-2">
                            <span id="genRuleBadge" class="px-2 py-1 rounded-2 fs-2xs fw-bold btn-amber text-body">⭐ RULES KHUSUS AKTIF</span>
                            <span id="genRuleTitle" class="text-body fw-bold">ICONLINE (ICON)</span>
                        </div>
                        <p id="genRuleDesc" class="fs-2xs text-body-secondary">Khusus ICONLINE: Tagihan LOLO & Storage ditagihkan setiap 2 periode (01-15 dan 16-30) per bulan dengan free storage 7 hari.</p>
                    </div>
                </div>
            </div>

            <!-- 2. Pilihan Jenis Rules Yang Diterapkan -->
            <div class="bg-body-tertiary p-3 rounded-3 border-secondary-subtle bs-stack-2">
                <label class="d-block fw-bold text-body">Setelan Rules Yang Digunakan <span class="text-danger">*</span></label>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-2">
                    <label class="d-flex align-items-start gap-2 p-2 rounded-3 border bg-body border-secondary-subtle cursor-pointer">
                        <input type="radio" name="rule_type" id="genRuleTypeCustom" value="custom" checked onchange="onRuleTypeToggle(this)" class="mt-1 text-indigo">
                        <div>
                            <span class="d-block fw-bold text-body">⭐ Custom Customer Rule</span>
                            <span class="fs-2xs text-body-secondary">Contoh ICONLINE: 2 Periode (01-15 & 16-30), Free Storage 7 Hari.</span>
                        </div>
                    </label>

                    <label class="d-flex align-items-start gap-2 p-2 rounded-3 border bg-body border-secondary-subtle cursor-pointer">
                        <input type="radio" name="rule_type" id="genRuleTypeGeneral" value="general" onchange="onRuleTypeToggle(this)" class="mt-1 text-indigo">
                        <div>
                            <span class="d-block fw-bold text-body">🏢 General Invoice Rule</span>
                            <span class="fs-2xs text-body-secondary">Standar umum depo: Siklus Bulanan penuh, Free Storage 5 Hari.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 3. Periode & Bulan Tagihan -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fw-bold text-body mb-1">Bulan & Tahun Tagihan <span class="text-danger">*</span></label>
                    <input type="month" name="period_month" id="genPeriodMonth" value="{{ $defaultIconMonth ?? date('Y-m') }}" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                </div>

                <div>
                    <label class="d-block fw-bold text-body mb-1">Pilihan Periode Tagihan <span class="text-danger">*</span></label>
                    <select name="period_type" id="genPeriodType" onchange="onGenPeriodTypeChange()" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                        <option value="both_periods" selected>Otomatis 2 Periode Sekaligus (01-15 &amp; 16-31) - Khusus ICON</option>
                        <option value="first_half">Periode 1 (Tanggal 01 s/d 15) - ICONLINE</option>
                        <option value="second_half">Periode 2 (Tanggal 16 s/d 31) - ICONLINE</option>
                        <option value="full_month">Bulanan Penuh (01 s/d Akhir Bulan)</option>
                        <option value="custom">Rentang Tanggal Kustom</option>
                    </select>
                </div>
            </div>

            <!-- Custom Date Range Row (Hidden unless custom period selected) -->
            <div id="genCustomDateRow" class="d-grid bs-cols-2 gap-3 d-none bg-body-tertiary p-3 rounded-3 border-secondary-subtle">
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Tanggal Mulai</label>
                    <input type="date" name="custom_start_date" id="genCustomStartDate" value="{{ date('Y-m-01') }}" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-medium">
                </div>
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Tanggal Akhir</label>
                    <input type="date" name="custom_end_date" id="genCustomEndDate" value="{{ date('Y-m-d') }}" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-medium">
                </div>
            </div>

            <!-- 4. Pilih 3 Jenis Layanan Invoice -->
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="d-block fw-bold text-body">Jenis Tagihan (3 Jenis Invoice Depo) <span class="text-danger">*</span></label>
                    <span class="fs-2xs text-body-secondary">Pilih satu atau lebih jenis tagihan yang diterbitkan</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-2">
                    <!-- Jenis 1: LOLO & Storage Box Container -->
                    <label class="d-flex align-items-start gap-2 p-3 rounded-3 border-primary-subtle surface-soft-indigo cursor-pointer">
                        <input type="checkbox" name="categories[]" value="lolo_storage_container" id="cat_lolo_storage_container" checked class="mt-1 rounded-2 text-indigo w-4 h-4">
                        <div class="flex-grow-1">
                            <span class="fw-bold text-indigo d-flex align-items-center gap-2 fs-xs">
                                <i class="fa-solid fa-boxes-stacked text-indigo"></i> LOLO & Storage Container
                            </span>
                            <span class="fs-2xs text-body-secondary d-block mt-1">Lift-On/Off & Penumpukan Yard Box (20ft & 40ft)</span>
                        </div>
                    </label>

                    <!-- Jenis 2: Storage Outdoor -->
                    <label class="d-flex align-items-start gap-2 p-3 rounded-3 border-secondary-subtle bg-body cursor-pointer">
                        <input type="checkbox" name="categories[]" value="storage_outdoor" id="cat_storage_outdoor" class="mt-1 rounded-2 text-indigo w-4 h-4">
                        <div class="flex-grow-1">
                            <span class="fw-bold text-body d-flex align-items-center gap-2 fs-xs">
                                <i class="fa-solid fa-sun text-warning"></i> Storage Outdoor
                            </span>
                            <span class="fs-2xs text-body-secondary d-block mt-1">Sewa Area Terbuka / Open Yard Kargo (m²)</span>
                        </div>
                    </label>

                    <!-- Jenis 3: Storage Indoor -->
                    <label class="d-flex align-items-start gap-2 p-3 rounded-3 border-secondary-subtle bg-body cursor-pointer">
                        <input type="checkbox" name="categories[]" value="storage_indoor" id="cat_storage_indoor" class="mt-1 rounded-2 text-indigo w-4 h-4">
                        <div class="flex-grow-1">
                            <span class="fw-bold text-body d-flex align-items-center gap-2 fs-xs">
                                <i class="fa-solid fa-warehouse text-indigo"></i> Storage Indoor
                            </span>
                            <span class="fs-2xs text-body-secondary d-block mt-1">Sewa Ruang Gudang Tertutup / Indoor (m²)</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Estimasi & Informasi Database -->
            <div class="surface-soft-indigo border-primary-subtle rounded-3 p-3 fs-2xs text-indigo bs-stack-1">
                <div class="fw-bold d-flex align-items-center gap-2">
                    <i class="fa-solid fa-database text-indigo"></i>
                    <span>Kalkulasi Otomatis dari Database CSS Depo</span>
                </div>
                <p class="text-indigo-700/90 lh-lg">
                    Sistem akan menghitung pergerakan container yard, lift-on/off, atau sewa gudang berdasarkan data riil pelanggan pada database, lalu menyusun rincian faktur dengan kalkulasi PPN 11% secara instan.
                </p>
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeGenerateInvoiceModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white bg-gradient-indigo rounded-3 shadow shadow-indigo-100 cursor-pointer">
                    <i class="fa-solid fa-bolt fs-xs text-warning"></i>
                    <span>Generate Faktur Sekarang</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: SETELAN RULES TAGIHAN (GENERAL & CUSTOM RULES) -->
<!-- ========================================================================= -->
<div id="rulesModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-3xl w-100 max-h-[92vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Header -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-dark text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-indigo text-indigo border-primary-subtle d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-sliders fs-5"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Konfigurasi Rules Tagihan Invoice</h3>
                    <p class="fs-xs text-body-secondary">Atur General Invoice Rules (3 Jenis Tagihan) dan Aturan Khusus Pelanggan (Custom Rules)</p>
                </div>
            </div>
            <button type="button" onclick="closeRulesModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Tab Nav -->
        <div class="d-flex border-bottom border-secondary-subtle bg-body-tertiary px-3 pt-3 gap-2">
            <button type="button" onclick="switchRulesTab('tab_general')" id="tabBtnGeneral" class="px-3 py-2 fs-xs fw-bold border-b-2 border-primary-subtle text-indigo cursor-pointer d-flex align-items-center gap-2">
                <i class="fa-solid fa-gear fs-xs"></i>
                <span>1. General Rules (3 Jenis Tagihan)</span>
            </button>
            <button type="button" onclick="switchRulesTab('tab_customer')" id="tabBtnCustomer" class="px-3 py-2 fs-xs fw-bold border-b-2 border-transparent text-body-secondary cursor-pointer d-flex align-items-center gap-2">
                <i class="fa-solid fa-user-gear fs-xs"></i>
                <span>2. Custom Rules Pelanggan (ICONLINE, dll)</span>
            </button>
        </div>

        <div class="overflow-y-auto p-3 flex-grow-1 fs-xs">
            <!-- TAB 1: GENERAL INVOICE RULES -->
            <div id="tab_general_content" class="bs-stack-4">
                <div class="surface-soft-indigo border-primary-subtle rounded-3 p-3 text-indigo fs-xs">
                    <p class="fw-bold mb-1">🏢 General Invoice Rules (Default Depo)</p>
                    <p class="text-indigo fs-2xs lh-lg">
                        Tarif dan ketentuan ini diterapkan sebagai setelan standar untuk seluruh pelanggan umum depo yang tidak memiliki aturan kontrak khusus.
                    </p>
                </div>

                <form method="POST" action="{{ route('super.finance.invoice_rules_update') }}" class="bs-stack-3">
                    @csrf
                    <input type="hidden" name="action_type" value="update_general">

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Siklus Penagihan Default</label>
                            <select name="general_billing_cycle" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold">
                                <option value="monthly" {{ ($billingRules['general']['billing_cycle'] ?? '') === 'monthly' ? 'selected' : '' }}>Bulanan Penuh (Monthly)</option>
                                <option value="biweekly" {{ ($billingRules['general']['billing_cycle'] ?? '') === 'biweekly' ? 'selected' : '' }}>2 Periode per Bulan</option>
                            </select>
                        </div>
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Termin Jatuh Tempo (Hari)</label>
                            <input type="number" name="general_due_days" value="{{ $billingRules['general']['due_days'] ?? 30 }}" min="1" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold">
                        </div>
                        <div>
                            <label class="d-block fw-bold text-body-secondary mb-1">Tarif PPN (%)</label>
                            <input type="number" step="0.1" name="general_tax_rate" value="{{ $billingRules['general']['tax_rate'] ?? 11.0 }}" min="0" max="100" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold">
                        </div>
                    </div>

                    <h4 class="fw-bold text-body pt-2 border-top border-secondary-subtle d-flex align-items-center gap-2">
                        <span>3 Setelan Jenis Invoice Depo:</span>
                    </h4>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <!-- 1. LOLO & Storage Box Container -->
                        <div class="p-3 rounded-3 border-primary-subtle surface-soft-indigo bs-stack-2 bs-sm-col-span-3 bs-lg-col-span-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-bold text-indigo d-flex align-items-center gap-2 fs-xs">
                                    <i class="fa-solid fa-boxes-stacked text-indigo"></i> 1. LOLO & Storage Box Container
                                </span>
                                <span class="fs-2xs surface-soft-indigo text-indigo px-2 py-1 rounded-2 fw-bold">Yard Depo</span>
                            </div>

                            <!-- LOLO Rates -->
                            <div class="bs-stack-1 pt-1 border-top border-primary-subtle">
                                <span class="fs-2xs fw-bold text-indigo text-uppercase d-block">Tarif LOLO (Reach Stacker)</span>
                                <div class="d-grid bs-cols-2 gap-2">
                                    <div>
                                        <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">20ft / Lift</label>
                                        <input type="number" name="rate_lolo_20" value="{{ $billingRules['general']['categories']['lolo_container']['rate_20'] ?? 175000 }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                    </div>
                                    <div>
                                        <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">40ft / Lift</label>
                                        <input type="number" name="rate_lolo_40" value="{{ $billingRules['general']['categories']['lolo_container']['rate_40'] ?? 235000 }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                    </div>
                                </div>
                            </div>

                            <!-- Storage Box Container Rates -->
                            <div class="bs-stack-1 pt-2 border-top border-primary-subtle">
                                <span class="fs-2xs fw-bold text-indigo text-uppercase d-block">Tarif Penumpukan Yard</span>
                                <div class="d-grid bs-cols-2 gap-2">
                                    <div>
                                        <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">20ft / Hari</label>
                                        <input type="number" name="rate_storage_container_20" value="{{ $billingRules['general']['categories']['storage_container']['rate_20'] ?? 7500 }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                    </div>
                                    <div>
                                        <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">40ft / Hari</label>
                                        <input type="number" name="rate_storage_container_40" value="{{ $billingRules['general']['categories']['storage_container']['rate_40'] ?? 15000 }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                    </div>
                                </div>
                                <div class="pt-1">
                                    <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Free Days Masa Tenggang (Hari)</label>
                                    <input type="number" name="free_days_storage_container" value="{{ $billingRules['general']['categories']['storage_container']['free_days'] ?? 5 }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                            </div>
                        </div>

                        <!-- 2. Storage Outdoor -->
                        <div class="p-3 rounded-3 border-warning-subtle surface-soft-amber bs-stack-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-bold text-warning d-flex align-items-center gap-2 fs-xs">
                                    <i class="fa-solid fa-sun text-warning"></i> 2. Storage Outdoor
                                </span>
                                <span class="fs-2xs surface-soft-amber text-warning px-2 py-1 rounded-2 fw-bold">Open Yard</span>
                            </div>
                            <p class="fs-2xs text-body-secondary">Penumpukan kargo area luar ruangan terbuka.</p>
                            <div class="pt-2">
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Tarif Sewa (Rp / m² / Bulan)</label>
                                <input type="number" name="rate_storage_outdoor" value="{{ $billingRules['general']['categories']['storage_outdoor']['default_rate'] ?? 16000 }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-bold text-body">
                            </div>
                        </div>

                        <!-- 3. Storage Indoor -->
                        <div class="p-3 rounded-3 border-primary-subtle surface-soft-indigo bs-stack-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-bold text-indigo d-flex align-items-center gap-2 fs-xs">
                                    <i class="fa-solid fa-warehouse text-indigo"></i> 3. Storage Indoor
                                </span>
                                <span class="fs-2xs surface-soft-indigo text-indigo px-2 py-1 rounded-2 fw-bold">Gudang</span>
                            </div>
                            <p class="fs-2xs text-body-secondary">Sewa ruang penyimpanan tertutup / gudang indoor.</p>
                            <div class="pt-2">
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Tarif Sewa (Rp / m² / Bulan)</label>
                                <input type="number" name="rate_storage_indoor" value="{{ $billingRules['general']['categories']['storage_indoor']['default_rate'] ?? ($billingRules['general']['categories']['storage_gudang']['default_rate'] ?? 6500) }}" required class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-bold text-body">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top border-secondary-subtle d-flex justify-content-end">
                        <button type="submit" class="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                            Simpan General Rules
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAB 2: CUSTOM RULES PELANGGAN -->
            <div id="tab_customer_content" class="bs-stack-4 d-none">
                <div class="surface-soft-amber border-warning-subtle rounded-3 p-3 text-warning fs-xs">
                    <div class="fw-bold d-flex align-items-center gap-2 mb-1 text-warning">
                        <span>⭐ Custom Customer Rules (Contoh Kasus: Customer ICONLINE)</span>
                    </div>
                    <p class="text-warning fs-2xs lh-lg">
                        Atur aturan penagihan khusus pelanggan. Misalnya customer <span class="fw-bold text-warning">ICONLINE</span>: tagihan LOLO & Storage Box Container ditagihkan setiap 2 periode (<span class="text-decoration-underline">01 - 15</span> dan <span class="text-decoration-underline">16 - 30/31</span> dalam 1 bulan) dengan masa tenggang free storage 7 hari.
                    </p>
                </div>

                <form method="POST" action="{{ route('super.finance.invoice_rules_update') }}" class="bs-stack-3">
                    @csrf
                    <input type="hidden" name="action_type" value="update_customer">

                    <!-- Customer Picker -->
                    <div>
                        <label class="d-block fw-bold text-body mb-1">Pilih Customer Yang Dikonfigurasi <span class="text-danger">*</span></label>
                        <select name="customer_id" id="rulesCustomerSelect" onchange="onRulesCustomerSelect(this)" required class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-bold text-body">
                            @foreach($customers as $c)
                                @php
                                    $cId = (string)($c['id'] ?? $c['customer_id'] ?? '');
                                    $cRule = $billingRules['customers'][$cId] ?? null;
                                    $isCust = ($cRule && ($cRule['rule_type'] ?? '') === 'custom');
                                @endphp
                                <option value="{{ $c['id'] }}" {{ $c['id'] == 12 ? 'selected' : '' }}>
                                    {{ $c['name'] }} ({{ $c['code'] }}) {{ $isCust ? '⭐ [Custom 2 Periode]' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Rule Switch -->
                    <div class="d-grid bs-cols-2 gap-3">
                        <label class="d-flex align-items-center gap-2 p-2 rounded-3 border-primary-subtle surface-soft-indigo cursor-pointer">
                            <input type="radio" name="rule_type" id="ruleTypeRadioCustom" value="custom" checked class="text-indigo">
                            <div>
                                <span class="fw-bold text-indigo d-block">Gunakan Custom Rule</span>
                                <span class="fs-2xs text-indigo">Terapkan tarif & siklus khusus</span>
                            </div>
                        </label>

                        <label class="d-flex align-items-center gap-2 p-2 rounded-3 border-secondary-subtle bg-body cursor-pointer">
                            <input type="radio" name="rule_type" id="ruleTypeRadioGeneral" value="general" class="text-indigo">
                            <div>
                                <span class="fw-bold text-body d-block">Ikuti General Rule</span>
                                <span class="fs-2xs text-body-secondary">Terapkan aturan umum depo</span>
                            </div>
                        </label>
                    </div>

                    <!-- Siklus Tagihan Khusus -->
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 bg-body-tertiary p-3 rounded-3 border-secondary-subtle">
                        <div>
                            <label class="d-block fw-bold text-body mb-1">Siklus Tagihan</label>
                            <select name="customer_billing_cycle" id="rulesBillingCycle" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-semibold">
                                <option value="biweekly" selected>2 Periode (01-15 & 16-30/31) - Rekomendasi ICONLINE</option>
                                <option value="monthly">Bulanan Penuh (01 s/d Akhir Bulan)</option>
                                <option value="weekly">Mingguan (Per 7 Hari)</option>
                            </select>
                        </div>
                        <div>
                            <label class="d-block fw-bold text-body mb-1">Termin Jatuh Tempo Khusus (Hari)</label>
                            <input type="number" name="customer_due_days" id="rulesDueDays" value="14" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-semibold">
                        </div>
                    </div>

                    <!-- Kategori Layanan Aktif untuk Customer ini -->
                    <div>
                        <label class="d-block fw-bold text-body mb-2">3 Jenis Layanan Invoice Yang Ditagihkan</label>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-2">
                            <label class="d-flex align-items-center gap-2 p-2 rounded-3 border bg-body border-secondary-subtle fs-xs cursor-pointer">
                                <input type="checkbox" name="customer_categories[]" value="lolo_storage_container" id="custCatLoloStorage" checked class="rounded-2 text-indigo">
                                <span class="fw-bold text-body">1. LOLO & Storage Box Container</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 p-2 rounded-3 border bg-body border-secondary-subtle fs-xs cursor-pointer">
                                <input type="checkbox" name="customer_categories[]" value="storage_outdoor" id="custCatOutdoor" class="rounded-2 text-indigo">
                                <span class="fw-bold text-body">2. Storage Outdoor</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 p-2 rounded-3 border bg-body border-secondary-subtle fs-xs cursor-pointer">
                                <input type="checkbox" name="customer_categories[]" value="storage_indoor" id="custCatIndoor" class="rounded-2 text-indigo">
                                <span class="fw-bold text-body">3. Storage Indoor</span>
                            </label>
                        </div>
                    </div>

                    <!-- Tarif Khusus Khusus Customer -->
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <!-- Storage Container Custom -->
                        <div class="p-3 rounded-3 border-info-subtle surface-soft-cyan bs-stack-2">
                            <span class="fw-bold text-primary d-block fs-xs">Tarif Storage Box Kontainer Khusus:</span>
                            <div class="d-grid bs-cols-2 gap-2">
                                <div>
                                    <label class="d-block fs-2xs text-body-secondary mb-1">20ft / Hari</label>
                                    <input type="number" name="cust_storage_20" id="custStorage20" value="25000" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                                <div>
                                    <label class="d-block fs-2xs text-body-secondary mb-1">40ft / Hari</label>
                                    <input type="number" name="cust_storage_40" id="custStorage40" value="50000" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                            </div>
                            <div>
                                <label class="d-block fs-2xs text-body-secondary mb-1">Free Storage Days (Hari Tenggang)</label>
                                <input type="number" name="cust_free_days" id="custFreeDays" value="7" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                            </div>
                        </div>

                        <!-- LOLO Container Custom -->
                        <div class="p-3 rounded-3 border-success-subtle surface-soft-emerald bs-stack-2">
                            <span class="fw-bold text-success d-block fs-xs">Tarif LOLO Reach Stacker Khusus:</span>
                            <div class="d-grid bs-cols-2 gap-2">
                                <div>
                                    <label class="d-block fs-2xs text-body-secondary mb-1">20ft / Lift</label>
                                    <input type="number" name="cust_lolo_20" id="custLolo20" value="200000" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                                <div>
                                    <label class="d-block fs-2xs text-body-secondary mb-1">40ft / Lift</label>
                                    <input type="number" name="cust_lolo_40" id="custLolo40" value="325000" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                            </div>
                        </div>
                    </div>

                        <!-- LOLO Container Custom -->
                        <div class="p-3 rounded-3 border-success-subtle surface-soft-emerald bs-stack-2">
                            <span class="fw-bold text-success d-block fs-xs">Tarif LOLO Reach Stacker Khusus:</span>
                            <div class="d-grid bs-cols-2 gap-2">
                                <div>
                                    <label class="d-block fs-2xs text-body-secondary mb-1">20ft / Lift</label>
                                    <input type="number" name="cust_lolo_20" id="custLolo20" value="200000" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                                <div>
                                    <label class="d-block fs-2xs text-body-secondary mb-1">40ft / Lift</label>
                                    <input type="number" name="cust_lolo_40" id="custLolo40" value="325000" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-1 fs-xs fw-bold text-body">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Catatan Khusus Tagihan / Nomor SPK</label>
                        <input type="text" name="customer_notes" id="custNotes" value="Khusus ICONLINE: Tagihan LOLO & Storage ditagihkan setiap 2 periode (01-15 dan 16-30) per bulan dengan free storage 7 hari." class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                    </div>

                    <div class="pt-3 border-top border-secondary-subtle d-flex justify-content-end">
                        <button type="submit" class="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                            Simpan Rules Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL DELETE INVOICE / KONTAINER -->
<!-- ========================================================================= -->
<div id="delete-invoice-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="delete-invoice-panel" class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border-secondary-subtle">
        <div class="w-12 h-12 rounded-3 surface-soft-rose border-danger-subtle d-flex align-items-center justify-content-center text-danger fs-4 mx-auto mb-3">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="fs-5 fw-bold text-body text-center">Hapus Data Kontainer / Faktur?</h3>
        <p class="fs-xs text-body-secondary text-center mt-1">Data ini akan dihapus dari sistem pencatatan depo.</p>

        <div class="mt-3 p-3 bg-body-tertiary rounded-3 border-secondary-subtle bs-stack-2 fs-xs text-body-secondary">
            <div class="d-flex justify-content-between">
                <span class="text-body-secondary">Nomor:</span>
                <strong id="del-modal-num" class="font-monospace text-body">-</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-body-secondary">Pelanggan:</span>
                <span id="del-modal-customer" class="fw-semibold text-body">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-body-secondary">Total Tagihan:</span>
                <span id="del-modal-total" class="fw-semibold text-warning">-</span>
            </div>
        </div>

        <div class="mt-3 d-flex align-items-center justify-content-end gap-3">
            <button type="button" onclick="closeDeleteInvoiceModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                Batal
            </button>
            <form id="delete-invoice-form" method="POST" action="" class="d-inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-trash-can fs-xs"></i>
                    <span>Ya, Hapus Data</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL BATCH EDIT -->
<!-- ========================================================================= -->
<div id="batch-edit-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="batch-modal-panel" class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border-secondary-subtle">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-2">
                <div class="w-9 h-9 rounded-3 surface-soft-amber border-warning-subtle text-warning d-flex align-items-center justify-content-center fs-sm fw-bold">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Edit Batch</h3>
                    <p class="fs-xs text-body-secondary"><span id="batch-selected-count">0</span> item terpilih</p>
                </div>
            </div>
            <button type="button" onclick="closeBatchModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="bs-stack-3 fs-xs">
            <p class="text-body-secondary">Pilih tindakan massal yang ingin diterapkan pada item kontainer / invoice terpilih:</p>
            <button type="button" onclick="alert('Batch edit status berhasil diterapkan'); closeBatchModal();" class="w-100 d-flex align-items-center justify-content-between p-3 rounded-3 border-success-subtle surface-soft-emerald text-success fw-semibold cursor-pointer">
                <span class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-check text-success"></i>
                    <span>Tandai Semua Lunas (Paid)</span>
                </span>
                <i class="fa-solid fa-chevron-right text-success fs-xs"></i>
            </button>
            <button type="button" onclick="window.location='{{ route('super.finance.export_excel') }}'" class="w-100 d-flex align-items-center justify-content-between p-3 rounded-3 border-info-subtle surface-soft-cyan text-primary fw-semibold cursor-pointer">
                <span class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-file-excel text-primary"></i>
                    <span>Export Item Terpilih ke Excel</span>
                </span>
                <i class="fa-solid fa-chevron-right text-primary fs-xs"></i>
            </button>
        </div>
        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex justify-content-end">
            <button type="button" onclick="closeBatchModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL RINCIAN HARIAN & PER-KONTAINER DELIVERY (1 PREFIX REC + DEL) -->
<!-- ========================================================================= -->
<div id="dailyBreakdownModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-6xl w-100 max-h-[92vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Modal Header -->
        <div class="p-3 p-sm-4 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3 text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-amber text-warning border-warning-subtle d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-calendar-check fs-5"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h3 class="fs-6 fw-bold text-white" id="modal-bd-title">Rincian Per Hari Container Delivery</h3>
                        <span id="modal-bd-badge" class="px-2 py-1 rounded-pill fs-2xs fw-bold btn-amber text-body">Periode</span>
                    </div>
                    <p class="fs-xs text-indigo mt-1" id="modal-bd-subtitle">Tagihan LOLO &amp; Storage Box Container (Siklus 1 Prefix Receiving &amp; Delivery)</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button" data-href="#" id="modal-bd-print-btn" data-target="_blank" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white shadow-sm">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Faktur &amp; Lampiran</span>
                </button>
                <button type="button" onclick="closeDailyBreakdownModal()" class="text-light p-2 rounded-3 cursor-pointer">
                    <i class="fa-solid fa-xmark fs-6"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="overflow-y-auto p-3 bs-stack-4 flex-grow-1 fs-xs bg-body-tertiary" id="modal-bd-body">
            {{-- Dirender secara dinamis --}}
        </div>

        <!-- Modal Footer -->
        <div class="px-3 py-3 border-top border-secondary-subtle bg-body d-flex align-items-center justify-content-between fs-xs">
            <span class="text-body-secondary">Data dihitung otomatis setelah kontainer menyelesaikan 1 siklus Receiving (Gate-In) &amp; Delivery (Gate-Out).</span>
            <button type="button" onclick="closeDailyBreakdownModal()" class="px-3 py-2 fs-xs fw-bold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    const invoiceBillingRules = @json($billingRules);
    const rawInvoicesData = @json($allInvoices ?? []);
    const iconBreakdownsByMonth = @json($iconBreakdownsByMonth ?? []);
    const defaultIconMonth = @json($defaultIconMonth ?? date('Y-m'));
    const iconInYardCount = {{ (int)($iconPairedData['in_yard_count'] ?? 0) }};

    // Hydrate daily_rows[].containers & full_month in memory to keep initial HTML lightweight
    Object.keys(iconBreakdownsByMonth).forEach(ym => {
        const mObj = iconBreakdownsByMonth[ym];
        if (!mObj) return;
        ['first_half', 'second_half'].forEach(pKey => {
            const bd = mObj[pKey];
            if (!bd) return;
            const byDate = {};
            (bd.containers || []).forEach(c => {
                const d = c.tanggal_delivery || c.delivery_date;
                if (!byDate[d]) byDate[d] = [];
                byDate[d].push(c);
            });
            (bd.daily_rows || []).forEach(dr => {
                dr.containers = byDate[dr.date_ymd] || [];
            });
        });
        if (!mObj.full_month && mObj.first_half && mObj.second_half) {
            const p1 = mObj.first_half;
            const p2 = mObj.second_half;
            mObj.full_month = {
                period_month: ym,
                period_type: 'full_month',
                period_label: `Bulan Penuh (${ym})`,
                total_boxes: (p1.total_boxes || 0) + (p2.total_boxes || 0),
                total_teus: (p1.total_teus || 0) + (p2.total_teus || 0),
                total_lolo: (p1.total_lolo || 0) + (p2.total_lolo || 0),
                total_storage: (p1.total_storage || 0) + (p2.total_storage || 0),
                subtotal: (p1.subtotal || 0) + (p2.subtotal || 0),
                daily_rows: [...(p1.daily_rows || []), ...(p2.daily_rows || [])],
                containers: [...(p1.containers || []), ...(p2.containers || [])],
            };
        }
    });

    function formatRupiah(num) {
        return 'Rp ' + Math.round(parseFloat(num) || 0).toLocaleString('id-ID');
    }

    function escapeHtmlStr(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // =========================================================================
    // TAB SWITCHER WORKSPACE (3 TABS: INVOICES, DAILY, CONTAINERS)
    // =========================================================================
    function switchWorkspaceTab(tabName) {
        const tabs = ['invoices', 'daily', 'containers'];
        tabs.forEach(t => {
            const pane = document.getElementById('workspace-pane-' + t);
            const btn = document.getElementById('main-tab-btn-' + t);
            if (pane) {
                if (t === tabName) pane.classList.remove('d-none');
                else pane.classList.add('d-none');
            }
            if (btn) {
                if (t === tabName) {
                    btn.className = 'pb-3 px-2 border-b-2 border-primary-subtle fw-bold fs-xs text-indigo d-flex align-items-center gap-2 cursor-pointer';
                } else {
                    btn.className = 'pb-3 px-2 border-b-2 border-transparent fw-bold fs-xs text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
                }
            }
        });
    }

    // Modal Generate Invoice
    function openGenerateInvoiceModal() {
        document.getElementById('generateInvoiceModal').classList.remove('d-none');
        const custSelect = document.getElementById('genCustomerSelect');
        if (custSelect && custSelect.value) {
            onGenCustomerSelect(custSelect);
        }
    }

    function closeGenerateInvoiceModal() {
        document.getElementById('generateInvoiceModal').classList.add('d-none');
    }

    function onGenCustomerSelect(select) {
        const selected = select.options[select.selectedIndex];
        if (!selected || !selected.value) return;

        const isCustom = selected.getAttribute('data-is-custom') === '1';
        const cycle = selected.getAttribute('data-cycle') || 'monthly';
        const notes = selected.getAttribute('data-notes') || '';
        const catsJson = selected.getAttribute('data-categories');
        let activeCats = ['storage_container', 'lolo_container'];
        try {
            activeCats = JSON.parse(catsJson) || activeCats;
        } catch(e) {}

        const infoBox = document.getElementById('genRuleInfoBox');
        const badge = document.getElementById('genRuleBadge');
        const title = document.getElementById('genRuleTitle');
        const desc = document.getElementById('genRuleDesc');
        const radioCustom = document.getElementById('genRuleTypeCustom');
        const radioGeneral = document.getElementById('genRuleTypeGeneral');
        const periodTypeSelect = document.getElementById('genPeriodType');

        if (isCustom || String(selected.value) === '12') {
            infoBox.className = 'p-3 rounded-3 border btn-amber border-warning-subtle text-warning';
            badge.className = 'px-2 py-1 rounded-2 fs-2xs fw-bold btn-amber text-body';
            badge.textContent = '⭐ 2 PERIODE OTOMATIS (01-15 & 16-31)';
            title.textContent = selected.text.trim();
            desc.textContent = notes || 'Tagihan LOLO & Storage Box Container diambil setelah 1 prefix Receiving & Delivery selesai, dibagi menjadi 2 periode (01-15 & 16-31).';
            radioCustom.checked = true;
            if (cycle === 'biweekly' || String(selected.value) === '12') {
                periodTypeSelect.value = 'both_periods';
            }
        } else {
            infoBox.className = 'p-3 rounded-3 border surface-soft-indigo border-primary-subtle text-indigo';
            badge.className = 'px-2 py-1 rounded-2 fs-2xs fw-bold bg-indigo-200 text-indigo';
            badge.textContent = '🏢 GENERAL RULES';
            title.textContent = selected.text.trim();
            desc.textContent = 'Mengikuti General Invoice Rules Depo: Siklus Bulanan Penuh.';
            radioGeneral.checked = true;
            periodTypeSelect.value = 'full_month';
        }

        const hasContainer = activeCats.includes('lolo_storage_container') || activeCats.includes('storage_container') || activeCats.includes('lolo_container');
        const cbLoloStg = document.getElementById('cat_lolo_storage_container');
        if (cbLoloStg) cbLoloStg.checked = hasContainer;

        const hasOutdoor = activeCats.includes('storage_outdoor');
        const cbOutdoor = document.getElementById('cat_storage_outdoor');
        if (cbOutdoor) cbOutdoor.checked = hasOutdoor;

        const hasIndoor = activeCats.includes('storage_indoor') || activeCats.includes('storage_gudang');
        const cbIndoor = document.getElementById('cat_storage_indoor');
        if (cbIndoor) cbIndoor.checked = hasIndoor;

        onGenPeriodTypeChange();
    }

    function onRuleTypeToggle(radio) {
        const periodTypeSelect = document.getElementById('genPeriodType');
        if (radio.value === 'custom') {
            periodTypeSelect.value = 'both_periods';
        } else {
            periodTypeSelect.value = 'full_month';
        }
        onGenPeriodTypeChange();
    }

    function onGenPeriodTypeChange() {
        const type = document.getElementById('genPeriodType').value;
        const customDateRow = document.getElementById('genCustomDateRow');
        if (type === 'custom') {
            customDateRow.classList.remove('d-none');
        } else {
            customDateRow.classList.add('d-none');
        }
    }

    // Modal Rules Management
    function openRulesModal(tab = 'general', customerId = null) {
        document.getElementById('rulesModal').classList.remove('d-none');
        if (tab === 'customer') {
            switchRulesTab('tab_customer');
            if (customerId) {
                const select = document.getElementById('rulesCustomerSelect');
                if (select) {
                    select.value = customerId;
                    onRulesCustomerSelect(select);
                }
            }
        } else {
            switchRulesTab('tab_general');
        }
    }

    function closeRulesModal() {
        document.getElementById('rulesModal').classList.add('d-none');
    }

    function switchRulesTab(tab) {
        const genContent = document.getElementById('tab_general_content');
        const custContent = document.getElementById('tab_customer_content');
        const btnGen = document.getElementById('tabBtnGeneral');
        const btnCust = document.getElementById('tabBtnCustomer');

        if (tab === 'tab_customer') {
            genContent.classList.add('d-none');
            custContent.classList.remove('d-none');
            btnCust.className = 'px-3 py-2 fs-xs fw-bold border-b-2 border-primary-subtle text-indigo cursor-pointer d-flex align-items-center gap-2';
            btnGen.className = 'px-3 py-2 fs-xs fw-bold border-b-2 border-transparent text-body-secondary cursor-pointer d-flex align-items-center gap-2';
        } else {
            custContent.classList.add('d-none');
            genContent.classList.remove('d-none');
            btnGen.className = 'px-3 py-2 fs-xs fw-bold border-b-2 border-primary-subtle text-indigo cursor-pointer d-flex align-items-center gap-2';
            btnCust.className = 'px-3 py-2 fs-xs fw-bold border-b-2 border-transparent text-body-secondary cursor-pointer d-flex align-items-center gap-2';
        }
    }

    function onRulesCustomerSelect(select) {
        const custId = String(select.value);
        const custRule = invoiceBillingRules?.customers?.[custId] || null;

        const isCustom = custRule && custRule.rule_type === 'custom';
        document.getElementById('ruleTypeRadioCustom').checked = isCustom;
        document.getElementById('ruleTypeRadioGeneral').checked = !isCustom;

        document.getElementById('rulesBillingCycle').value = custRule?.billing_cycle || 'biweekly';
        document.getElementById('rulesDueDays').value = custRule?.due_days || 14;

        const cats = custRule?.active_categories || ['lolo_storage_container', 'storage_container', 'lolo_container'];
        const hasCustContainer = cats.includes('lolo_storage_container') || cats.includes('storage_container') || cats.includes('lolo_container');
        const custCatLoloStorage = document.getElementById('custCatLoloStorage');
        if (custCatLoloStorage) custCatLoloStorage.checked = hasCustContainer;

        const custCatOutdoor = document.getElementById('custCatOutdoor');
        if (custCatOutdoor) custCatOutdoor.checked = cats.includes('storage_outdoor');

        const custCatIndoor = document.getElementById('custCatIndoor');
        if (custCatIndoor) custCatIndoor.checked = (cats.includes('storage_indoor') || cats.includes('storage_gudang'));

        document.getElementById('custStorage20').value = custRule?.storage_container?.rate_20 || 20000;
        document.getElementById('custStorage40').value = custRule?.storage_container?.rate_40 || 40000;
        document.getElementById('custFreeDays').value = custRule?.storage_container?.free_days || 0;

        document.getElementById('custLolo20').value = custRule?.lolo_container?.rate_20 || 220000;
        document.getElementById('custLolo40').value = custRule?.lolo_container?.rate_40 || 320000;

        document.getElementById('custNotes').value = custRule?.notes || '';
    }

    // Modal Buat Invoice Manual & Pay Modal
    function openCreateInvoiceModal() {
        document.getElementById('createInvoiceModal').classList.remove('d-none');
        calculateInvoiceTotal();
    }
    function closeCreateInvoiceModal() {
        document.getElementById('createInvoiceModal').classList.add('d-none');
    }

    function openPayModal(invoice) {
        document.getElementById('payModalInvoiceNum').textContent = 'Invoice: ' + invoice.invoice_number + ' - ' + invoice.customer_name;
        document.getElementById('payModalAmount').value = 'Rp ' + Number(invoice.grand_total).toLocaleString('id-ID');
        document.getElementById('payModalForm').action = '/super/finance/invoices/' + invoice.id + '/pay';
        document.getElementById('payModal').classList.remove('d-none');
    }
    function closePayModal() {
        document.getElementById('payModal').classList.add('d-none');
    }

    function fillCustomerInfo(select) {
        const selected = select.options[select.selectedIndex];
        document.getElementById('modalCustomerCode').value = selected.getAttribute('data-code') || '';
        document.getElementById('modalCustomerId').value = selected.getAttribute('data-id') || '';
    }

    function addInvoiceItemRow() {
        const container = document.getElementById('invoiceItemsContainer');
        const row = document.createElement('div');
        row.className = 'd-grid bs-cols-12 gap-2 align-items-center bg-body p-2 rounded-3 border-secondary-subtle item-row animate-in fade-in';
        row.innerHTML = `
            <div class="bs-col-span-5">
                <input type="text" name="item_description[]" placeholder="Deskripsi layanan" required class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs item-desc">
            </div>
            <div class="bs-col-span-2">
                <input type="text" name="item_size[]" placeholder="Ukuran" value="20ft GP" class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs">
            </div>
            <div class="bs-col-span-2">
                <input type="number" name="item_quantity[]" value="1" min="1" step="any" oninput="calculateInvoiceTotal()" placeholder="Qty" required class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-center item-qty">
            </div>
            <div class="bs-col-span-2">
                <input type="number" name="item_price[]" value="0" min="0" step="any" oninput="calculateInvoiceTotal()" placeholder="Harga Satuan" required class="w-100 border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-end item-price">
            </div>
            <div class="bs-col-span-1 text-center">
                <button type="button" onclick="removeInvoiceItemRow(this)" class="text-body-secondary p-1">
                    <i class="fa-solid fa-trash fs-xs"></i>
                </button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeInvoiceItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('.item-row').remove();
            calculateInvoiceTotal();
        } else {
            alert('Minimal satu baris rincian layanan harus ada.');
        }
    }

    function calculateInvoiceTotal() {
        const rows = document.querySelectorAll('.item-row');
        let subtotal = 0;
        rows.forEach(r => {
            const qty = parseFloat(r.querySelector('.item-qty')?.value) || 0;
            const price = parseFloat(r.querySelector('.item-price')?.value) || 0;
            subtotal += (qty * price);
        });

        const taxRate = parseFloat(document.getElementById('modalTaxRate')?.value) || 0;
        const taxMode = document.getElementById('modalTaxMode')?.value || 'exclude';
        const discount = parseFloat(document.getElementById('modalDiscount')?.value) || 0;

        const taxable = Math.max(0, subtotal - discount);
        let taxAmount = 0;
        let grandTotal = 0;

        if (taxMode === 'include') {
            taxAmount = taxable - (taxable / (1 + (taxRate / 100)));
            grandTotal = taxable;
        } else {
            taxAmount = taxable * (taxRate / 100);
            grandTotal = taxable + taxAmount;
        }

        document.getElementById('previewSubtotal').textContent = 'Rp ' + Math.round(subtotal).toLocaleString('id-ID');
        document.getElementById('previewPpnRate').textContent = taxRate;
        document.getElementById('previewPpnAmount').textContent = 'Rp ' + Math.round(taxAmount).toLocaleString('id-ID');
        document.getElementById('previewGrandTotal').textContent = 'Rp ' + Math.round(grandTotal).toLocaleString('id-ID');
    }

    // =========================================================================
    // TAB 1 ENGINE: DAFTAR FAKTUR TAGIHAN (INVOICES)
    // =========================================================================
    const normalizedData = rawInvoicesData.map((item, idx) => {
        const custName = (item.customer_name || 'ICONLINE').trim();
        const custCode = (item.customer_code || '').trim();
        const invType = (item.invoice_type || '').toLowerCase();

        let invoiceCategory = 'lolo_storage_container';
        let invoiceCategoryName = 'LOLO & Storage Box Container';
        if (invType.includes('outdoor')) {
            invoiceCategory = 'storage_outdoor';
            invoiceCategoryName = 'Storage Outdoor';
        } else if (invType.includes('indoor') || invType.includes('gudang') || invType.includes('warehouse')) {
            invoiceCategory = 'storage_indoor';
            invoiceCategoryName = 'Storage Indoor';
        }

        const pType = item.period_type || (
            (item.payment_reference || '').endsWith('-P1') || /Periode 01\s*-\s*15/i.test(item.notes || '')
                ? 'first_half'
                : ((item.payment_reference || '').endsWith('-P2') || /Periode 16\s*-/i.test(item.notes || '') ? 'second_half' : 'full_month')
        );
        const pMonth = item.period_month || defaultIconMonth;
        const pLabel = item.period_label || (
            pType === 'first_half' ? 'Periode 1 (01 - 15)' : (pType === 'second_half' ? 'Periode 2 (16 - 31)' : 'Bulanan Penuh')
        );

        const bd = item.daily_breakdown || ((Number(item.customer_id) === 12 || custName.toUpperCase().includes('ICON')) && iconBreakdownsByMonth[pMonth] ? iconBreakdownsByMonth[pMonth][pType] : null);
        let totalBoxes = parseInt(item.total_boxes ?? (bd ? bd.total_boxes : 0), 10) || 0;
        let totalLolo = parseFloat(item.total_lolo ?? (bd ? bd.total_lolo : 0)) || 0;
        let totalStorage = parseFloat(item.total_storage ?? (bd ? bd.total_storage : 0)) || 0;

        if (!totalLolo && !totalStorage && Array.isArray(item.items)) {
            item.items.forEach(it => {
                const tp = parseFloat(it.total_price) || 0;
                if ((it.item_type || '').includes('lolo')) totalLolo += tp;
                else if ((it.item_type || '').includes('storage')) totalStorage += tp;
            });
        }

        const subtotalNum = parseFloat(item.subtotal) || 0;
        const taxAmountNum = parseFloat(item.tax_amount) || 0;
        const grandTotalNum = parseFloat(item.grand_total) || 0;
        const rawStatus = (item.status || 'unpaid').toLowerCase();

        return {
            id: item.id || (idx + 1),
            invoice_number: item.invoice_number || ('INV-' + (idx + 1)),
            payment_reference: item.payment_reference || '-',
            customer_id: item.customer_id || 12,
            customer_name: custName,
            customer_code: custCode,
            invoice_category: invoiceCategory,
            invoice_category_name: invoiceCategoryName,
            period_type: pType,
            period_month: item.period_month || defaultIconMonth,
            period_label: pLabel,
            total_boxes: totalBoxes,
            total_lolo: totalLolo,
            total_storage: totalStorage,
            subtotal: subtotalNum,
            tax_amount: taxAmountNum,
            grand_total: grandTotalNum,
            grand_total_formatted: formatRupiah(grandTotalNum),
            raw_status: rawStatus,
            issue_date: item.issue_date || '',
            due_date: item.due_date || '',
            notes: item.notes || '',
            daily_breakdown: bd,
            print_url: '/super/finance/invoices/' + (item.id || (idx + 1)) + '/print',
            edit_url: '/super/finance/invoices/' + (item.id || (idx + 1)) + '/edit',
            raw_item: item,
        };
    });

    const dtEngine = {
        data: normalizedData,
        filtered: [...normalizedData],
        searchQuery: '',
        filters: {
            customer: '',
            period: '',
            type: '',
            status: ''
        },
        sortColumn: 'issue_date',
        sortDirection: 'desc',
        currentPage: 1,
        pageSize: 10,

        init() {
            this.applyFiltersAndSort();
            this.render();
        },

        onSearchInput(query) {
            this.searchQuery = (query || '').toLowerCase().trim();
            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) {
                if (this.searchQuery) clearBtn.classList.remove('d-none');
                else clearBtn.classList.add('d-none');
            }
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        clearSearch() {
            const input = document.getElementById('dt-search-input');
            if (input) input.value = '';
            this.onSearchInput('');
        },

        onFilterChange() {
            this.filters.customer = (document.getElementById('dt-filter-customer')?.value || '').toLowerCase().trim();
            this.filters.period = (document.getElementById('dt-filter-period')?.value || '').toLowerCase().trim();
            this.filters.type = (document.getElementById('dt-filter-type')?.value || '').toLowerCase().trim();
            this.filters.status = (document.getElementById('dt-filter-status')?.value || '').toLowerCase().trim();

            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        resetAllFilters() {
            if (document.getElementById('dt-search-input')) document.getElementById('dt-search-input').value = '';
            if (document.getElementById('dt-filter-customer')) document.getElementById('dt-filter-customer').value = '';
            if (document.getElementById('dt-filter-period')) document.getElementById('dt-filter-period').value = '';
            if (document.getElementById('dt-filter-type')) document.getElementById('dt-filter-type').value = '';
            if (document.getElementById('dt-filter-status')) document.getElementById('dt-filter-status').value = '';

            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) clearBtn.classList.add('d-none');

            this.searchQuery = '';
            this.filters = { customer: '', period: '', type: '', status: '' };
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        sortBy(columnKey) {
            if (this.sortColumn === columnKey) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = columnKey;
                this.sortDirection = 'asc';
            }
            this.applyFiltersAndSort();
            this.render();
        },

        applyFiltersAndSort() {
            const q = this.searchQuery;
            const fCust = this.filters.customer;
            const fPeriod = this.filters.period;
            const fType = this.filters.type;
            const fStatus = this.filters.status;

            this.filtered = this.data.filter(item => {
                if (q) {
                    const hay = `${item.invoice_number} ${item.payment_reference} ${item.customer_name} ${item.period_label} ${item.notes}`.toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                if (fCust) {
                    if (!item.customer_name.toLowerCase().includes(fCust) && !item.customer_code.toLowerCase().includes(fCust)) return false;
                }
                if (fPeriod) {
                    if (item.period_type !== fPeriod) return false;
                }
                if (fType) {
                    if (item.invoice_category !== fType) return false;
                }
                if (fStatus) {
                    if (item.raw_status !== fStatus) return false;
                }
                return true;
            });

            const col = this.sortColumn;
            const dir = this.sortDirection === 'asc' ? 1 : -1;
            this.filtered.sort((a, b) => {
                let valA = a[col] ?? '';
                let valB = b[col] ?? '';
                if (typeof valA === 'string') valA = valA.toLowerCase();
                if (typeof valB === 'string') valB = valB.toLowerCase();
                if (valA < valB) return -1 * dir;
                if (valA > valB) return 1 * dir;
                return 0;
            });
        },

        onPageSizeChange(val) {
            this.pageSize = val === 'all' ? 999999 : (parseInt(val, 10) || 10);
            this.currentPage = 1;
            this.render();
        },

        goToPage(pageNum) {
            const totalPages = Math.ceil(this.filtered.length / this.pageSize) || 1;
            this.currentPage = Math.max(1, Math.min(totalPages, pageNum));
            this.render();
        },

        render() {
            this.renderTable();
            this.renderInfoAndPagination();
            this.renderSortIcons();
        },

        renderTable() {
            const tbody = document.getElementById('dt-tbody');
            if (!tbody) return;

            const total = this.filtered.length;
            if (total === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="text-center py-3 text-body-secondary">
                            <div class="w-12 h-12 rounded-3 surface-soft-indigo border-primary-subtle d-flex align-items-center justify-content-center text-indigo mx-auto mb-3">
                                <i class="fa-solid fa-file-invoice fs-5"></i>
                            </div>
                            <h4 class="fw-bold text-body fs-sm">Tidak Ada Faktur Tagihan Ditemukan</h4>
                            <p class="fs-xs text-body-secondary mt-1">Sesuaikan kata kunci pencarian atau reset filter di atas.</p>
                        </td>
                    </tr>
                `;
                return;
            }

            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = Math.min(startIndex + this.pageSize, total);
            const currentSlice = this.filtered.slice(startIndex, endIndex);

            let html = '';
            currentSlice.forEach(item => {
                // Badge Periode (01-15 vs 16-31)
                let periodBadge = '';
                if (item.period_type === 'first_half') {
                    periodBadge = `
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-indigo text-indigo border-primary-subtle">
                            <i class="fa-regular fa-calendar-check fs-2xs"></i> ${escapeHtmlStr(item.period_label)}
                        </span>
                    `;
                } else if (item.period_type === 'second_half') {
                    periodBadge = `
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fs-xs fw-bold surface-soft-amber text-warning border-warning-subtle">
                            <i class="fa-regular fa-calendar-days fs-2xs"></i> ${escapeHtmlStr(item.period_label)}
                        </span>
                    `;
                } else {
                    periodBadge = `
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fs-xs fw-medium bg-body-tertiary text-body-secondary border-secondary-subtle">
                            ${escapeHtmlStr(item.period_label)}
                        </span>
                    `;
                }

                // Badge Status
                let statusBadge = '';
                if (item.raw_status === 'paid') {
                    statusBadge = `<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success border-success-subtle"><i class="fa-solid fa-circle-check fs-2xs"></i> Lunas</span>`;
                } else if (item.raw_status === 'overdue') {
                    statusBadge = `<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-rose text-danger border-danger-subtle"><i class="fa-solid fa-circle-exclamation fs-2xs"></i> Jatuh Tempo</span>`;
                } else {
                    statusBadge = `<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-amber text-warning border-warning-subtle"><i class="fa-regular fa-clock fs-2xs"></i> Belum Bayar</span>`;
                }

                const hasDailyBreakdown = item.daily_breakdown && item.daily_breakdown.total_boxes > 0;

                html += `
                    <tr class="">
                        <td class="py-3 ps-3 pe-3">
                            <div class="font-monospace fw-bold text-indigo cursor-pointer" onclick="window.open('${item.print_url}', '_blank')">
                                ${escapeHtmlStr(item.invoice_number)}
                            </div>
                            <div class="fs-2xs text-body-secondary font-monospace mt-1">
                                ${escapeHtmlStr(item.payment_reference)} &bull; Terbit: ${escapeHtmlStr(item.issue_date)}
                            </div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-bold text-body">${escapeHtmlStr(item.customer_name)}</div>
                            <div class="fs-2xs text-body-secondary">${escapeHtmlStr(item.invoice_category_name)}</div>
                        </td>
                        <td class="px-3 py-3">
                            ${periodBadge}
                        </td>
                        <td class="px-3 py-3 text-center">
                            ${item.total_boxes > 0 ? `
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 surface-soft-emerald text-success border-success-subtle fw-bold fs-xs">
                                    <i class="fa-solid fa-box text-success fs-2xs"></i> ${item.total_boxes} Box
                                </span>
                            ` : `<span class="text-body-secondary fs-xs">-</span>`}
                        </td>
                        <td class="px-3 py-3 text-end fw-semibold text-body">
                            ${item.total_lolo > 0 ? formatRupiah(item.total_lolo) : '-'}
                        </td>
                        <td class="px-3 py-3 text-end fw-semibold text-body">
                            ${item.total_storage > 0 ? formatRupiah(item.total_storage) : '-'}
                        </td>
                        <td class="px-3 py-3 text-end text-body-secondary">
                            ${formatRupiah(item.tax_amount)}
                        </td>
                        <td class="px-3 py-3 text-end fw-bold text-indigo">
                            ${item.grand_total_formatted}
                        </td>
                        <td class="px-3 py-3 text-center">
                            ${statusBadge}
                        </td>
                        <td class="py-3 ps-3 pe-3 text-end text-nowrap">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                ${hasDailyBreakdown ? `
                                    <button type="button" onclick="openDailyBreakdownModalByInvoiceId('${item.id}')" class="d-inline-flex align-items-center gap-1 px-2 py-2 fs-xs fw-bold text-indigo surface-soft-indigo border-primary-subtle rounded-3 cursor-pointer" title="Lihat Detail Per Hari & Setiap Container Delivery">
                                        <i class="fa-solid fa-list-check fs-2xs"></i>
                                        <span>Detail Harian</span>
                                    </button>
                                ` : ''}
                                <button type="button" data-href="${item.print_url}" data-target="_blank" class="border-0 bg-transparent p-2 text-body-secondary rounded-3" title="Cetak Faktur & Lampiran PDF">
                                    <i class="fa-solid fa-print fs-xs"></i>
                                </button>
                                <button type="button" data-href="${item.edit_url}" class="border-0 bg-transparent p-2 text-body-secondary rounded-3" title="Edit Faktur">
                                    <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                </button>
                                <button type="button" onclick="openPayModalById('${item.id}')" class="p-2 text-body-secondary rounded-3 cursor-pointer" title="Tandai Lunas">
                                    <i class="fa-solid fa-money-bill-check fs-xs"></i>
                                </button>
                                <button type="button" onclick="openDeleteInvoiceModal('${item.id}', '${escapeHtmlStr(item.invoice_number)}', '${escapeHtmlStr(item.customer_name)}', '${escapeHtmlStr(item.grand_total_formatted)}')" class="p-2 text-body-secondary rounded-3 cursor-pointer" title="Hapus">
                                    <i class="fa-solid fa-trash-can fs-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        },

        renderInfoAndPagination() {
            const total = this.filtered.length;
            const startIndex = total === 0 ? 0 : (this.currentPage - 1) * this.pageSize + 1;
            const endIndex = Math.min(this.currentPage * this.pageSize, total);

            if (document.getElementById('dt-info-start')) document.getElementById('dt-info-start').innerText = startIndex;
            if (document.getElementById('dt-info-end')) document.getElementById('dt-info-end').innerText = endIndex;
            if (document.getElementById('dt-info-total')) document.getElementById('dt-info-total').innerText = total;
            if (document.getElementById('dt-badge-count')) document.getElementById('dt-badge-count').innerText = total;

            const paginationEl = document.getElementById('dt-pagination');
            if (!paginationEl) return;

            const totalPages = Math.ceil(total / this.pageSize) || 1;
            let html = '';
            const prevDisabled = this.currentPage <= 1;
            html += `<button type="button" onclick="dtEngine.goToPage(${this.currentPage - 1})" ${prevDisabled ? 'disabled' : ''} class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${prevDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">&lt;</button>`;
            for (let p = 1; p <= totalPages; p++) {
                const active = p === this.currentPage;
                html += `<button type="button" onclick="dtEngine.goToPage(${p})" class="px-2 py-1 fs-xs rounded-2 border ${active ? 'border-primary-subtle text-indigo surface-soft-indigo fw-bold' : 'border-secondary-subtle text-body-secondary bg-body cursor-pointer'}">${p}</button>`;
            }
            const nextDisabled = this.currentPage >= totalPages;
            html += `<button type="button" onclick="dtEngine.goToPage(${this.currentPage + 1})" ${nextDisabled ? 'disabled' : ''} class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${nextDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">&gt;</button>`;
            paginationEl.innerHTML = html;
        },

        renderSortIcons() {
            document.querySelectorAll('.dt-sort-icon').forEach(icon => {
                const col = icon.getAttribute('data-col');
                if (col === this.sortColumn) {
                    icon.innerHTML = this.sortDirection === 'asc'
                        ? '<i class="fa-solid fa-sort-up text-indigo fs-2xs"></i>'
                        : '<i class="fa-solid fa-sort-down text-indigo fs-2xs"></i>';
                } else {
                    icon.innerHTML = '<i class="fa-solid fa-sort fs-2xs text-body-secondary"></i>';
                }
            });
        }
    };

    // =========================================================================
    // ENGINE 2 PERIODE CUSTOMER ICON (01-15 & 16-31): HARIAN & PER-KONTAINER
    // =========================================================================
    const iconPeriodEngine = {
        activeMonth: defaultIconMonth,
        periodFilter: 'all', // 'all', 'first_half', 'second_half'
        dateFilter: 'all',
        sizeStatusFilter: 'all',
        searchQuery: '',
        expandedDates: new Set(),
        contCurrentPage: 1,
        contPageSize: 25,

        init() {
            this.syncSelectValues();
            this.populateDateDropdown();
            this.renderPeriodCards();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        getMonthData() {
            return iconBreakdownsByMonth[this.activeMonth] || { first_half: null, second_half: null, full_month: null };
        },

        syncSelectValues() {
            ['icon-ActiveMonthSelect', 'daily-filter-month', 'cont-filter-month', 'syncFormMonthInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = this.activeMonth;
            });
            ['daily-filter-period', 'cont-filter-period'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = this.periodFilter;
            });
            ['daily-filter-sizestatus', 'cont-filter-sizestatus'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = this.sizeStatusFilter;
            });
            ['daily-filter-search', 'cont-filter-search'].forEach(id => {
                const el = document.getElementById(id);
                if (el && el.value !== this.searchQuery) el.value = this.searchQuery;
            });
        },

        onMonthChange(ym) {
            this.activeMonth = ym;
            this.dateFilter = 'all';
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.populateDateDropdown();
            this.renderPeriodCards();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        onPeriodFilterChange(val) {
            this.periodFilter = val || 'all';
            this.dateFilter = 'all';
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.populateDateDropdown();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        onDateFilterChange(val) {
            this.dateFilter = val || 'all';
            this.contCurrentPage = 1;
            this.renderContainersTable();
        },

        onFilterChange() {
            const val = document.getElementById('daily-filter-sizestatus')?.value || 'all';
            this.sizeStatusFilter = val;
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        onContainerSizeFilterChange(val) {
            this.sizeStatusFilter = val || 'all';
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        onSearchChange(q) {
            this.searchQuery = (q || '').trim();
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        resetFilters() {
            this.periodFilter = 'all';
            this.dateFilter = 'all';
            this.sizeStatusFilter = 'all';
            this.searchQuery = '';
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.populateDateDropdown();
            this.renderDailyTable();
            this.renderContainersTable();
        },

        populateDateDropdown() {
            const dateSelect = document.getElementById('cont-filter-date');
            if (!dateSelect) return;

            const mData = this.getMonthData();
            const full = mData.full_month;
            let optionsHtml = `<option value="all">Semua Tanggal Delivery</option>`;
            if (full && Array.isArray(full.daily_rows)) {
                full.daily_rows.forEach(dr => {
                    if (dr.total_boxes <= 0) return;
                    if (this.periodFilter === 'first_half' && dr.day > 15) return;
                    if (this.periodFilter === 'second_half' && dr.day < 16) return;
                    optionsHtml += `<option value="${dr.date_ymd}" ${this.dateFilter === dr.date_ymd ? 'selected' : ''}>${escapeHtmlStr(dr.date_label)} (${dr.total_boxes} Box)</option>`;
                });
            }
            dateSelect.innerHTML = optionsHtml;
        },

        findInvoiceForPeriod(periodType) {
            const code = periodType === 'first_half' ? '-P1' : '-P2';
            const ymSlash = this.activeMonth.replace('-', '/');
            return normalizedData.find(inv =>
                (inv.payment_reference && inv.payment_reference.includes(`JOB/${ymSlash}/`) && inv.payment_reference.endsWith(code)) ||
                (inv.period_type === periodType && inv.period_month === this.activeMonth)
            ) || null;
        },

        openPeriodInTab(periodType, targetTab = 'daily') {
            this.periodFilter = periodType;
            this.dateFilter = 'all';
            this.contCurrentPage = 1;
            this.syncSelectValues();
            this.populateDateDropdown();
            this.renderDailyTable();
            this.renderContainersTable();
            switchWorkspaceTab(targetTab);
            const ws = document.getElementById('main-invoices-workspace');
            if (ws) ws.scrollIntoView({ behavior: 'smooth', block: 'start' });
        },

        renderPeriodCards() {
            const container = document.getElementById('icon-period-cards-container');
            if (!container) return;

            const mData = this.getMonthData();
            const periods = [
                {
                    key: 'first_half',
                    title: 'Periode 1 (Tanggal 01 - 15)',
                    badgeColor: 'btn-indigo text-white',
                    borderColor: 'border-primary-subtle',
                    headerBg: 'surface-soft-indigo',
                    bd: mData.first_half
                },
                {
                    key: 'second_half',
                    title: 'Periode 2 (Tanggal 16 - 31)',
                    badgeColor: 'btn-amber text-body',
                    borderColor: 'border-warning-subtle',
                    headerBg: 'surface-soft-amber',
                    bd: mData.second_half
                }
            ];

            let html = '';
            periods.forEach(p => {
                const bd = p.bd;
                if (!bd) return;
                const inv = this.findInvoiceForPeriod(p.key);
                const taxRate = 11;
                const subtotal = parseFloat(bd.subtotal) || 0;
                const ppn = Math.round(subtotal * (taxRate / 100));
                const grandTotal = subtotal + ppn;
                const activeDaysCount = (bd.daily_rows || []).filter(r => r.total_boxes > 0).length;
                const totalStorageDays = Object.values(bd.storage_days || {}).reduce((a, b) => a + (parseInt(b, 10) || 0), 0);

                html += `
                    <div class="rounded-4 border ${p.borderColor} bg-body shadow-sm overflow-hidden d-flex flex-column justify-content-between">
                        <div>
                            <!-- Card Header -->
                            <div class="px-3 py-3 ${p.headerBg} border-bottom ${p.borderColor} d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="px-2 py-1 rounded-3 fs-xs fw-bold ${p.badgeColor}">${escapeHtmlStr(bd.period_label)}</span>
                                    <span class="fs-xs fw-bold text-body-secondary">&bull; ${activeDaysCount} Hari Delivery Aktif</span>
                                </div>
                                ${inv ? `
                                    <a href="${inv.print_url}" target="_blank" class="font-monospace fs-xs fw-bold text-indigo d-flex align-items-center gap-1">
                                        <i class="fa-solid fa-file-invoice fs-2xs"></i> ${escapeHtmlStr(inv.invoice_number)}
                                    </a>
                                ` : `<span class="fs-xs text-body-secondary fst-italic">Faktur Otomatis Siap</span>`}
                            </div>

                            <!-- Card Body -->
                            <div class="p-3 bs-stack-3">
                                <!-- Box Counts Breakdown -->
                                <div class="d-grid bs-cols-5 gap-2 text-center">
                                    <div class="p-2 rounded-3 bg-dark text-white">
                                        <div class="fs-2xs text-light fw-medium">Total Siklus</div>
                                        <div class="fs-sm fw-bold text-warning">${bd.total_boxes} Box</div>
                                        <div class="fs-2xs text-body-secondary">${bd.total_teus} TEUs</div>
                                    </div>
                                    <div class="p-2 rounded-3 bg-body-tertiary border-secondary-subtle">
                                        <div class="fs-2xs text-body-secondary fw-semibold">20' Full</div>
                                        <div class="fs-sm fw-bold text-body">${bd.counts.full_20}</div>
                                        <div class="fs-2xs text-body-secondary">${bd.storage_days.full_20} Hr</div>
                                    </div>
                                    <div class="p-2 rounded-3 bg-body-tertiary border-secondary-subtle">
                                        <div class="fs-2xs text-body-secondary fw-semibold">40' Full</div>
                                        <div class="fs-sm fw-bold text-body">${bd.counts.full_40}</div>
                                        <div class="fs-2xs text-body-secondary">${bd.storage_days.full_40} Hr</div>
                                    </div>
                                    <div class="p-2 rounded-3 bg-body-tertiary border-secondary-subtle">
                                        <div class="fs-2xs text-body-secondary fw-semibold">20' Empty</div>
                                        <div class="fs-sm fw-bold text-body">${bd.counts.empty_20}</div>
                                        <div class="fs-2xs text-body-secondary">${bd.storage_days.empty_20} Hr</div>
                                    </div>
                                    <div class="p-2 rounded-3 bg-body-tertiary border-secondary-subtle">
                                        <div class="fs-2xs text-body-secondary fw-semibold">40' Empty</div>
                                        <div class="fs-sm fw-bold text-body">${bd.counts.empty_40}</div>
                                        <div class="fs-2xs text-body-secondary">${bd.storage_days.empty_40} Hr</div>
                                    </div>
                                </div>

                                <!-- Financial Breakdown -->
                                <div class="p-3 rounded-3 bg-body-tertiary border-secondary-subtle bs-stack-2 fs-xs">
                                    <div class="d-flex align-items-center justify-content-between text-body-secondary">
                                        <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-arrows-up-down text-primary w-4"></i> Total Biaya LOLO (Lift-Off Receiving + Lift-On Delivery):</span>
                                        <span class="fw-bold text-body">${formatRupiah(bd.total_lolo)}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between text-body-secondary">
                                        <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-warehouse text-warning w-4"></i> Total Biaya Storage Box (${totalStorageDays} Box-Hari):</span>
                                        <span class="fw-bold text-body">${formatRupiah(bd.total_storage)}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between text-body-secondary pt-1 border-top border-secondary-subtle">
                                        <span>Subtotal Sebelum PPN:</span>
                                        <span class="fw-bold text-body">${formatRupiah(subtotal)}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between text-body-secondary">
                                        <span>PPN (11%):</span>
                                        <span class="fw-semibold text-body">${formatRupiah(ppn)}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between fs-sm fw-bold text-indigo pt-2 border-top border-secondary-subtle">
                                        <span>Grand Total Tagihan ${p.key === 'first_half' ? 'Periode 1' : 'Periode 2'}:</span>
                                        <span class="text-indigo">${formatRupiah(grandTotal)}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions Footer -->
                        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" onclick="iconPeriodEngine.openPeriodInTab('${p.key}', 'daily')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-indigo surface-soft-indigo border-primary-subtle cursor-pointer">
                                    <i class="fa-solid fa-calendar-day fs-2xs"></i>
                                    <span>Rincian Per Hari</span>
                                </button>
                                <button type="button" onclick="iconPeriodEngine.openPeriodInTab('${p.key}', 'containers')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-success surface-soft-emerald border-success-subtle cursor-pointer">
                                    <i class="fa-solid fa-boxes-stacked fs-2xs"></i>
                                    <span>Detail ${bd.total_boxes} Kontainer</span>
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" onclick="openDailyBreakdownModalByPeriod('${p.key}')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle cursor-pointer">
                                    <i class="fa-solid fa-expand fs-2xs"></i>
                                    <span>Modal</span>
                                </button>
                                ${inv ? `
                                    <button type="button" data-href="${inv.print_url}" data-target="_blank" class="border-0 d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white bg-dark">
                                        <i class="fa-solid fa-print fs-2xs"></i>
                                        <span>Cetak Faktur</span>
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        },

        filterContainerItem(c) {
            if (this.sizeStatusFilter !== 'all' && c.size_status_key !== this.sizeStatusFilter) {
                return false;
            }
            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                const hay = `${c.container_number} ${c.prefix} ${c.tanggal_delivery} ${c.tanggal_delivery_label} ${c.tanggal_receiving} ${c.size_type_label} ${c.ro_number} ${c.do_number} ${c.vessel}`.toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        },

        toggleDayExpand(dateYmd) {
            if (this.expandedDates.has(dateYmd)) {
                this.expandedDates.delete(dateYmd);
            } else {
                this.expandedDates.add(dateYmd);
            }
            this.renderDailyTable();
        },

        toggleAllDays() {
            const mData = this.getMonthData();
            const full = mData.full_month;
            if (!full || !Array.isArray(full.daily_rows)) return;

            const activeDates = full.daily_rows.filter(r => r.total_boxes > 0).map(r => r.date_ymd);
            if (this.expandedDates.size >= activeDates.length) {
                this.expandedDates.clear();
            } else {
                activeDates.forEach(d => this.expandedDates.add(d));
            }
            this.renderDailyTable();
        },

        renderDailyTable() {
            const tbody = document.getElementById('daily-breakdown-tbody');
            const tfoot = document.getElementById('daily-breakdown-tfoot');
            const badge = document.getElementById('daily-badge-count');
            if (!tbody || !tfoot) return;

            const mData = this.getMonthData();
            let rows = [];
            if (this.periodFilter === 'first_half' && mData.first_half) {
                rows = mData.first_half.daily_rows || [];
            } else if (this.periodFilter === 'second_half' && mData.second_half) {
                rows = mData.second_half.daily_rows || [];
            } else if (mData.full_month) {
                rows = mData.full_month.daily_rows || [];
            }

            let html = '';
            let activeDayCount = 0;
            let sumF20 = 0, sumF40 = 0, sumE20 = 0, sumE40 = 0, sumBoxes = 0, sumTeus = 0;
            let sumLolo = 0, sumStorageDays = 0, sumStorage = 0, sumSub = 0;

            rows.forEach(dr => {
                const matchedContainers = (dr.containers || []).filter(c => this.filterContainerItem(c));
                if (matchedContainers.length === 0) return;

                activeDayCount++;
                let cF20 = 0, cF40 = 0, cE20 = 0, cE40 = 0, dTeus = 0, dLolo = 0, dStgDays = 0, dStorage = 0;
                matchedContainers.forEach(c => {
                    if (c.size_status_key === 'full_20') cF20++;
                    else if (c.size_status_key === 'full_40') cF40++;
                    else if (c.size_status_key === 'empty_20') cE20++;
                    else if (c.size_status_key === 'empty_40') cE40++;
                    dTeus += (parseFloat(c.teus) || 1);
                    dLolo += (parseFloat(c.lolo_total) || 0);
                    dStgDays += (parseInt(c.billable_days, 10) || 0);
                    dStorage += (parseFloat(c.storage_total) || 0);
                });

                const dBoxes = matchedContainers.length;
                const dSub = dLolo + dStorage;
                const dGrand = Math.round(dSub * 1.11);

                sumF20 += cF20; sumF40 += cF40; sumE20 += cE20; sumE40 += cE40;
                sumBoxes += dBoxes; sumTeus += dTeus;
                sumLolo += dLolo; sumStorageDays += dStgDays; sumStorage += dStorage; sumSub += dSub;

                const isPeriod1 = dr.day <= 15;
                const periodBadge = isPeriod1
                    ? `<span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo border-primary-subtle">P1 (01-15)</span>`
                    : `<span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">P2 (16-31)</span>`;

                const isExpanded = this.expandedDates.has(dr.date_ymd);

                html += `
                    <tr class="cursor-pointer ${isExpanded ? 'surface-soft-indigo fw-semibold' : ''}" onclick="iconPeriodEngine.toggleDayExpand('${dr.date_ymd}')">
                        <td class="py-3 ps-3 pe-2 fw-bold text-body text-nowrap">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid ${isExpanded ? 'fa-chevron-down text-indigo' : 'fa-chevron-right text-body-secondary'} fs-2xs w-3"></i>
                                <span>${escapeHtmlStr(dr.date_label)}</span>
                            </div>
                        </td>
                        <td class="py-3 px-2 text-center">${periodBadge}</td>
                        <td class="py-3 px-2 text-center ${cF20 > 0 ? 'fw-bold text-body' : 'text-light'}">${cF20 || '-'}</td>
                        <td class="py-3 px-2 text-center ${cF40 > 0 ? 'fw-bold text-body' : 'text-light'}">${cF40 || '-'}</td>
                        <td class="py-3 px-2 text-center ${cE20 > 0 ? 'fw-bold text-body' : 'text-light'}">${cE20 || '-'}</td>
                        <td class="py-3 px-2 text-center ${cE40 > 0 ? 'fw-bold text-body' : 'text-light'}">${cE40 || '-'}</td>
                        <td class="py-3 px-2 text-center">
                            <span class="px-2 py-1 rounded-2 surface-soft-emerald text-success border-success-subtle fw-bold">${dBoxes} Box</span>
                        </td>
                        <td class="py-3 px-3 text-end fw-semibold text-primary">${formatRupiah(dLolo)}</td>
                        <td class="py-3 px-2 text-center fw-semibold text-warning">${dStgDays} Hari</td>
                        <td class="py-3 px-3 text-end fw-semibold text-warning">${formatRupiah(dStorage)}</td>
                        <td class="py-3 px-3 text-end fw-bold text-body">${formatRupiah(dSub)}</td>
                        <td class="py-3 px-3 text-end fw-bold text-indigo">${formatRupiah(dGrand)}</td>
                        <td class="py-3 ps-2 pe-3 text-end">
                            <button type="button" onclick="event.stopPropagation(); iconPeriodEngine.toggleDayExpand('${dr.date_ymd}')" class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fs-2xs fw-bold ${isExpanded ? 'btn-indigo text-white' : 'bg-body-tertiary text-body-secondary'} cursor-pointer">
                                <span>${isExpanded ? 'Tutup' : 'Detail (' + dBoxes + ')'}</span>
                            </button>
                        </td>
                    </tr>
                `;

                if (isExpanded) {
                    html += `
                        <tr class="bg-body-tertiary">
                            <td colspan="13" class="border p-3 border-b-2 border-primary-subtle">
                                <div class="bg-body rounded-3 border-primary-subtle shadow-sm overflow-hidden">
                                    <div class="px-3 py-2 bg-indigo-950 text-white d-flex flex-wrap align-items-center justify-content-between gap-2 fs-xs">
                                        <div class="fw-bold d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-boxes-stacked text-warning"></i>
                                            <span>Rincian Container Delivery Tanggal ${escapeHtmlStr(dr.date_label)} (${dBoxes} Kontainer Selesai 1 Prefix Receiving &amp; Delivery)</span>
                                        </div>
                                        <span class="text-indigo fs-2xs">LOLO: ${formatRupiah(dLolo)} &bull; Storage (${dStgDays} Hari): ${formatRupiah(dStorage)} &bull; Subtotal: ${formatRupiah(dSub)}</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="w-100 text-start border-collapse fs-2xs text-nowrap">
                                            <thead>
                                                <tr class="bg-body-tertiary border-bottom border-secondary-subtle fw-bold text-body-secondary">
                                                    <th class="py-2 px-3 w-10">No</th>
                                                    <th class="py-2 px-3">No. Kontainer (Prefix)</th>
                                                    <th class="py-2 px-2 text-center">Size / Status</th>
                                                    <th class="py-2 px-3">Tanggal Receiving (Gate-In)</th>
                                                    <th class="py-2 px-3">Tanggal Delivery (Gate-Out)</th>
                                                    <th class="py-2 px-2 text-center">Lama Storage</th>
                                                    <th class="py-2 px-3 text-end">LOLO (Lift-Off + Lift-On)</th>
                                                    <th class="py-2 px-3 text-end">Storage Box (Hari × Tarif)</th>
                                                    <th class="py-2 px-3 text-end">Subtotal Kontainer</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bs-divide-y">
                                                ${matchedContainers.map((c, idx) => `
                                                    <tr class="">
                                                        <td class="py-2 px-3 text-body-secondary">${idx + 1}</td>
                                                        <td class="py-2 px-3 font-monospace fw-bold text-body">
                                                            ${escapeHtmlStr(c.container_number)}
                                                            ${c.cycle_number > 1 ? `<span class="ms-1 px-2 py-1 rounded-2 surface-soft-amber text-warning fs-2xs">Siklus #${c.cycle_number}</span>` : ''}
                                                        </td>
                                                        <td class="py-2 px-2 text-center">
                                                            <span class="px-2 py-1 rounded-2 fw-bold fs-2xs ${c.status_norm === 'FULL' ? 'surface-soft-cyan text-primary border-info-subtle' : 'border bg-body-tertiary text-body-secondary border-secondary-subtle'}">
                                                                ${escapeHtmlStr(c.size_type_label)}
                                                            </span>
                                                        </td>
                                                        <td class="py-2 px-3 text-body-secondary">
                                                            <span class="fw-semibold text-success">${escapeHtmlStr(c.tanggal_receiving)}</span>
                                                            <span class="text-body-secondary fs-2xs ms-1">(${escapeHtmlStr(c.shift_receiving)})</span>
                                                        </td>
                                                        <td class="py-2 px-3 text-body-secondary">
                                                            <span class="fw-semibold text-indigo">${escapeHtmlStr(c.tanggal_delivery)}</span>
                                                            <span class="text-body-secondary fs-2xs ms-1">(${escapeHtmlStr(c.shift_delivery)})</span>
                                                        </td>
                                                        <td class="py-2 px-2 text-center fw-bold text-warning">${c.billable_days} Hari</td>
                                                        <td class="py-2 px-3 text-end">
                                                            <div class="fw-semibold text-body">${formatRupiah(c.lolo_total)}</div>
                                                            <div class="fs-2xs text-body-secondary">Off: ${formatRupiah(c.lift_off_fee)} + On: ${formatRupiah(c.lift_on_fee)}</div>
                                                        </td>
                                                        <td class="py-2 px-3 text-end">
                                                            <div class="fw-semibold text-body">${formatRupiah(c.storage_total)}</div>
                                                            <div class="fs-2xs text-body-secondary">${c.billable_days} Hr × ${formatRupiah(c.storage_rate)}</div>
                                                        </td>
                                                        <td class="py-2 px-3 text-end fw-bold text-indigo">${formatRupiah(c.grand_subtotal)}</td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `;
                }
            });

            if (activeDayCount === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="13" class="py-3 text-center text-body-secondary">
                            Tidak ada data pergerakan container delivery pada filter ini.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = html;
            }

            if (badge) badge.textContent = `${activeDayCount} Hari`;

            const sumGrand = Math.round(sumSub * 1.11);
            tfoot.innerHTML = `
                <tr>
                    <td class="py-3 ps-3 pe-2 fw-bold" colspan="2">TOTAL REKAPITULASI (${activeDayCount} Hari Delivery)</td>
                    <td class="py-3 px-2 text-center">${sumF20}</td>
                    <td class="py-3 px-2 text-center">${sumF40}</td>
                    <td class="py-3 px-2 text-center">${sumE20}</td>
                    <td class="py-3 px-2 text-center">${sumE40}</td>
                    <td class="py-3 px-2 text-center text-success">${sumBoxes} Box (${sumTeus} TEUs)</td>
                    <td class="py-3 px-3 text-end text-primary">${formatRupiah(sumLolo)}</td>
                    <td class="py-3 px-2 text-center text-warning">${sumStorageDays} Hari</td>
                    <td class="py-3 px-3 text-end text-warning">${formatRupiah(sumStorage)}</td>
                    <td class="py-3 px-3 text-end text-body">${formatRupiah(sumSub)}</td>
                    <td class="py-3 px-3 text-end text-indigo fs-sm fw-bold">${formatRupiah(sumGrand)}</td>
                    <td class="py-3 ps-2 pe-3"></td>
                </tr>
            `;
        },

        onContPageSizeChange(val) {
            this.contPageSize = val === 'all' ? 999999 : (parseInt(val, 10) || 25);
            this.contCurrentPage = 1;
            this.renderContainersTable();
        },

        goToContPage(p) {
            this.contCurrentPage = Math.max(1, p);
            this.renderContainersTable();
        },

        renderContainersTable() {
            const tbody = document.getElementById('cont-breakdown-tbody');
            const badge = document.getElementById('containers-badge-count');
            if (!tbody) return;

            const mData = this.getMonthData();
            let allConts = [];
            if (this.periodFilter === 'first_half' && mData.first_half) {
                allConts = mData.first_half.containers || [];
            } else if (this.periodFilter === 'second_half' && mData.second_half) {
                allConts = mData.second_half.containers || [];
            } else if (mData.full_month) {
                allConts = mData.full_month.containers || [];
            }

            const filtered = allConts.filter(c => {
                if (this.dateFilter !== 'all' && c.tanggal_delivery !== this.dateFilter) return false;
                return this.filterContainerItem(c);
            });

            if (badge) badge.textContent = `${filtered.length} Box`;

            const total = filtered.length;
            const totalPages = Math.ceil(total / this.contPageSize) || 1;
            if (this.contCurrentPage > totalPages) this.contCurrentPage = totalPages;

            const startIdx = (this.contCurrentPage - 1) * this.contPageSize;
            const endIdx = Math.min(startIdx + this.contPageSize, total);
            const slice = filtered.slice(startIdx, endIdx);

            if (document.getElementById('cont-info-start')) document.getElementById('cont-info-start').textContent = total === 0 ? 0 : startIdx + 1;
            if (document.getElementById('cont-info-end')) document.getElementById('cont-info-end').textContent = endIdx;
            if (document.getElementById('cont-info-total')) document.getElementById('cont-info-total').textContent = total;

            if (total === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="12" class="py-3 text-center text-body-secondary">
                            Tidak ada data container delivery yang sesuai dengan filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = slice.map((c, i) => {
                    const num = startIdx + i + 1;
                    const isP1 = (parseInt(c.day_delivery, 10) || 1) <= 15;
                    const pBadge = isP1
                        ? `<span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo border-primary-subtle">01 - 15</span>`
                        : `<span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-amber text-warning border-warning-subtle">16 - 31</span>`;
                    const totalWithTax = Math.round((parseFloat(c.grand_subtotal) || 0) * 1.11);

                    return `
                        <tr class="">
                            <td class="py-2 ps-3 pe-2 text-body-secondary fw-medium">${num}</td>
                            <td class="py-2 px-2 fw-semibold text-body text-nowrap">${escapeHtmlStr(c.tanggal_delivery_label || c.tanggal_delivery)}</td>
                            <td class="py-2 px-2 text-center">${pBadge}</td>
                            <td class="py-2 px-2 font-monospace fw-bold text-indigo text-nowrap">
                                ${escapeHtmlStr(c.container_number)}
                                ${c.cycle_number > 1 ? `<span class="ms-1 px-2 py-1 rounded-2 surface-soft-amber text-warning fs-2xs">Siklus #${c.cycle_number}</span>` : ''}
                            </td>
                            <td class="py-2 px-2 text-center">
                                <span class="px-2 py-1 rounded-2 fs-2xs fw-bold ${c.status_norm === 'FULL' ? 'surface-soft-cyan text-primary border-info-subtle' : 'border bg-body-tertiary text-body-secondary border-secondary-subtle'}">
                                    ${escapeHtmlStr(c.size_type_label)}
                                </span>
                            </td>
                            <td class="py-2 px-2 text-nowrap">
                                <div class="fw-semibold text-success">${escapeHtmlStr(c.tanggal_receiving)}</div>
                                <div class="fs-2xs text-body-secondary">${escapeHtmlStr(c.shift_receiving)}</div>
                            </td>
                            <td class="py-2 px-2 text-nowrap">
                                <div class="fw-semibold text-indigo">${escapeHtmlStr(c.tanggal_delivery)}</div>
                                <div class="fs-2xs text-body-secondary">${escapeHtmlStr(c.shift_delivery)}</div>
                            </td>
                            <td class="py-2 px-2 text-center">
                                <span class="px-2 py-1 rounded-2 surface-soft-amber text-warning border-warning-subtle fw-bold">${c.billable_days} Hari</span>
                            </td>
                            <td class="py-2 px-2 text-end">
                                <div class="fw-semibold text-body">${formatRupiah(c.lolo_total)}</div>
                                <div class="fs-2xs text-body-secondary">Off ${formatRupiah(c.lift_off_fee)} + On ${formatRupiah(c.lift_on_fee)}</div>
                            </td>
                            <td class="py-2 px-2 text-end">
                                <div class="fw-semibold text-body">${formatRupiah(c.storage_total)}</div>
                                <div class="fs-2xs text-body-secondary">${c.billable_days} Hr × ${formatRupiah(c.storage_rate)}</div>
                            </td>
                            <td class="py-2 px-2 text-end fw-bold text-body">${formatRupiah(c.grand_subtotal)}</td>
                            <td class="py-2 ps-2 pe-3 text-end fw-bold text-indigo">${formatRupiah(totalWithTax)}</td>
                        </tr>
                    `;
                }).join('');
            }

            const pagEl = document.getElementById('cont-pagination');
            if (pagEl) {
                let pHtml = '';
                const maxB = 5;
                let sP = Math.max(1, this.contCurrentPage - 2);
                let eP = Math.min(totalPages, sP + maxB - 1);
                if (eP - sP < maxB - 1) sP = Math.max(1, eP - maxB + 1);

                pHtml += `<button type="button" onclick="iconPeriodEngine.goToContPage(${this.contCurrentPage - 1})" ${this.contCurrentPage <= 1 ? 'disabled' : ''} class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${this.contCurrentPage <= 1 ? 'text-light bg-body-tertiary' : 'text-body-secondary bg-body cursor-pointer'}">&lt;</button>`;
                for (let p = sP; p <= eP; p++) {
                    const act = p === this.contCurrentPage;
                    pHtml += `<button type="button" onclick="iconPeriodEngine.goToContPage(${p})" class="px-2 py-1 fs-xs rounded-2 border ${act ? 'border-success-subtle surface-soft-emerald text-success fw-bold' : 'border-secondary-subtle bg-body text-body-secondary cursor-pointer'}">${p}</button>`;
                }
                pHtml += `<button type="button" onclick="iconPeriodEngine.goToContPage(${this.contCurrentPage + 1})" ${this.contCurrentPage >= totalPages ? 'disabled' : ''} class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${this.contCurrentPage >= totalPages ? 'text-light bg-body-tertiary' : 'text-body-secondary bg-body cursor-pointer'}">&gt;</button>`;
                pagEl.innerHTML = pHtml;
            }
        }
    };

    // =========================================================================
    // MODAL RINCIAN HARIAN INVOICE
    // =========================================================================
    function renderDailyBreakdownIntoModal(bd, invoiceNumber, customerName, printUrl) {
        if (!bd) return;
        document.getElementById('modal-bd-title').textContent = `Rincian Harian & Container Delivery — ${customerName || 'ICONLINE'}`;
        document.getElementById('modal-bd-badge').textContent = bd.period_label || 'Periode Tagihan';
        document.getElementById('modal-bd-subtitle').textContent = `${invoiceNumber ? 'No. Faktur: ' + invoiceNumber + ' • ' : ''}Total ${bd.total_boxes} Kontainer Selesai 1 Prefix Receiving & Delivery`;
        const printBtn = document.getElementById('modal-bd-print-btn');
        if (printBtn) {
            if (printUrl) {
                printBtn.dataset.href = printUrl;
                printBtn.classList.remove('d-none');
            } else {
                printBtn.classList.add('d-none');
            }
        }

        const activeDays = (bd.daily_rows || []).filter(r => r.total_boxes > 0);
        const subtotal = parseFloat(bd.subtotal) || 0;
        const ppn = Math.round(subtotal * 0.11);
        const grandTotal = subtotal + ppn;

        const bodyEl = document.getElementById('modal-bd-body');
        bodyEl.innerHTML = `
            <!-- Summary Strip -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
                <div class="p-3 rounded-3 bg-body border-secondary-subtle">
                    <div class="fs-2xs text-body-secondary">Siklus Selesai (Rec+Del)</div>
                    <div class="fs-6 fw-bold text-body mt-1">${bd.total_boxes} Box (${bd.total_teus} TEUs)</div>
                </div>
                <div class="p-3 rounded-3 bg-body border-secondary-subtle">
                    <div class="fs-2xs text-body-secondary">Total Biaya LOLO</div>
                    <div class="fs-6 fw-bold text-primary mt-1">${formatRupiah(bd.total_lolo)}</div>
                </div>
                <div class="p-3 rounded-3 bg-body border-secondary-subtle">
                    <div class="fs-2xs text-body-secondary">Total Biaya Storage</div>
                    <div class="fs-6 fw-bold text-warning mt-1">${formatRupiah(bd.total_storage)}</div>
                </div>
                <div class="p-3 rounded-3 bg-body border-secondary-subtle">
                    <div class="fs-2xs text-body-secondary">PPN (11%)</div>
                    <div class="fs-6 fw-bold text-body mt-1">${formatRupiah(ppn)}</div>
                </div>
                <div class="p-3 rounded-3 bg-indigo-950 text-white bs-col-span-2 bs-sm-col-span-1">
                    <div class="fs-2xs text-indigo">Grand Total Tagihan</div>
                    <div class="fs-6 fw-bold text-warning mt-1">${formatRupiah(grandTotal)}</div>
                </div>
            </div>

            <!-- A. Tabel Rekapitulasi Per Hari Delivery -->
            <div class="bg-body rounded-3 border-secondary-subtle overflow-hidden">
                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle fw-bold text-body">
                    A. Rekapitulasi Tagihan Per Hari Delivery (${escapeHtmlStr(bd.period_label)})
                </div>
                <div class="table-responsive">
                    <table class="w-100 text-start border-collapse fs-xs text-nowrap">
                        <thead>
                            <tr class="bg-body-tertiary border-bottom border-secondary-subtle fw-bold text-body-secondary fs-2xs">
                                <th class="py-2 px-3">Tanggal Delivery</th>
                                <th class="py-2 px-2 text-center">20' Full</th>
                                <th class="py-2 px-2 text-center">40' Full</th>
                                <th class="py-2 px-2 text-center">20' Empty</th>
                                <th class="py-2 px-2 text-center">40' Empty</th>
                                <th class="py-2 px-2 text-center">Total Box</th>
                                <th class="py-2 px-3 text-end">Biaya LOLO Harian</th>
                                <th class="py-2 px-2 text-center">Hari Storage</th>
                                <th class="py-2 px-3 text-end">Biaya Storage Harian</th>
                                <th class="py-2 px-3 text-end">Subtotal Harian</th>
                            </tr>
                        </thead>
                        <tbody class="bs-divide-y">
                            ${activeDays.map(dr => {
                                const stgDays = (dr.storage_days.full_20 || 0) + (dr.storage_days.full_40 || 0) + (dr.storage_days.empty_20 || 0) + (dr.storage_days.empty_40 || 0);
                                return `
                                    <tr class="">
                                        <td class="py-2 px-3 fw-bold text-body">${escapeHtmlStr(dr.date_label)}</td>
                                        <td class="py-2 px-2 text-center">${dr.counts.full_20 || '-'}</td>
                                        <td class="py-2 px-2 text-center">${dr.counts.full_40 || '-'}</td>
                                        <td class="py-2 px-2 text-center">${dr.counts.empty_20 || '-'}</td>
                                        <td class="py-2 px-2 text-center">${dr.counts.empty_40 || '-'}</td>
                                        <td class="py-2 px-2 text-center fw-bold text-success">${dr.total_boxes} Box</td>
                                        <td class="py-2 px-3 text-end fw-semibold">${formatRupiah(dr.lolo_total)}</td>
                                        <td class="py-2 px-2 text-center">${stgDays} Hr</td>
                                        <td class="py-2 px-3 text-end fw-semibold">${formatRupiah(dr.storage_total)}</td>
                                        <td class="py-2 px-3 text-end fw-bold text-indigo">${formatRupiah(dr.day_total)}</td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- B. Tabel Detail Setiap Container Delivery -->
            <div class="bg-body rounded-3 border-secondary-subtle overflow-hidden">
                <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle fw-bold text-body">
                    B. Detail Setiap Container Delivery (${bd.containers.length} Kontainer — Siklus 1 Prefix Receiving &amp; Delivery)
                </div>
                <div class="table-responsive max-h-96">
                    <table class="w-100 text-start border-collapse fs-2xs text-nowrap">
                        <thead class="sticky-top top-0 bg-body-tertiary border-bottom border-secondary-subtle fw-bold text-body-secondary">
                            <tr>
                                <th class="py-2 px-3">No</th>
                                <th class="py-2 px-3">Tgl Delivery</th>
                                <th class="py-2 px-3">No. Kontainer (Prefix)</th>
                                <th class="py-2 px-2 text-center">Size/Status</th>
                                <th class="py-2 px-3">Tgl Receiving (In)</th>
                                <th class="py-2 px-3">Tgl Delivery (Out)</th>
                                <th class="py-2 px-2 text-center">Lama Storage</th>
                                <th class="py-2 px-3 text-end">Biaya LOLO</th>
                                <th class="py-2 px-3 text-end">Biaya Storage</th>
                                <th class="py-2 px-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bs-divide-y">
                            ${(bd.containers || []).map((c, idx) => `
                                <tr class="">
                                    <td class="py-2 px-3 text-body-secondary">${idx + 1}</td>
                                    <td class="py-2 px-3 fw-semibold">${escapeHtmlStr(c.tanggal_delivery_label || c.tanggal_delivery)}</td>
                                    <td class="py-2 px-3 font-monospace fw-bold text-body">${escapeHtmlStr(c.container_number)}</td>
                                    <td class="py-2 px-2 text-center">${escapeHtmlStr(c.size_type_label)}</td>
                                    <td class="py-2 px-3 text-success fw-medium">${escapeHtmlStr(c.tanggal_receiving)}</td>
                                    <td class="py-2 px-3 text-indigo fw-medium">${escapeHtmlStr(c.tanggal_delivery)}</td>
                                    <td class="py-2 px-2 text-center fw-bold text-warning">${c.billable_days} Hari</td>
                                    <td class="py-2 px-3 text-end">${formatRupiah(c.lolo_total)}</td>
                                    <td class="py-2 px-3 text-end">${formatRupiah(c.storage_total)}</td>
                                    <td class="py-2 px-3 text-end fw-bold text-indigo">${formatRupiah(c.grand_subtotal)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        document.getElementById('dailyBreakdownModal').classList.remove('d-none');
    }

    function openDailyBreakdownModalByInvoiceId(id) {
        const inv = normalizedData.find(i => String(i.id) === String(id));
        if (inv && inv.daily_breakdown) {
            renderDailyBreakdownIntoModal(inv.daily_breakdown, inv.invoice_number, inv.customer_name, inv.print_url);
        }
    }

    function openDailyBreakdownModalByPeriod(periodKey) {
        const mData = iconPeriodEngine.getMonthData();
        const bd = mData[periodKey];
        const inv = iconPeriodEngine.findInvoiceForPeriod(periodKey);
        if (bd) {
            renderDailyBreakdownIntoModal(bd, inv ? inv.invoice_number : '', 'ICONLINE', inv ? inv.print_url : '');
        }
    }

    function closeDailyBreakdownModal() {
        document.getElementById('dailyBreakdownModal').classList.add('d-none');
    }

    // Helper functions for actions
    function openPayModalById(id) {
        const inv = normalizedData.find(i => String(i.id) === String(id));
        if (inv && inv.raw_item) {
            openPayModal(inv.raw_item);
        }
    }

    function openDeleteInvoiceModal(id, num, cust, total) {
        document.getElementById('del-modal-num').textContent = num || '-';
        document.getElementById('del-modal-customer').textContent = cust || '-';
        document.getElementById('del-modal-total').textContent = total || '-';
        document.getElementById('delete-invoice-form').action = '/super/finance/invoices/' + id;

        const modal = document.getElementById('delete-invoice-modal');
        const panel = document.getElementById('delete-invoice-panel');
        modal.classList.remove('d-none');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('scale-95');
            panel.classList.add('scale-100');
        }, 10);
    }

    function closeDeleteInvoiceModal() {
        const modal = document.getElementById('delete-invoice-modal');
        const panel = document.getElementById('delete-invoice-panel');
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('d-none');
        }, 200);
    }

    function closeBatchModal() {
        const modal = document.getElementById('batch-edit-modal');
        const panel = document.getElementById('batch-modal-panel');
        if (!modal || !panel) return;
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('d-none');
        }, 200);
    }

    document.addEventListener('DOMContentLoaded', () => {
        dtEngine.init();
        iconPeriodEngine.init();
    });
</script>
@endsection
