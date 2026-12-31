@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $kpi = $reportData['kpi'] ?? [];
    $availableSizes = $reportData['available_sizes'] ?? [];
    $startDt = $reportData['start_datetime'] ?? '';
    $endDt = $reportData['end_datetime'] ?? '';
    $preset = $reportData['preset'] ?? 'today';
    $selectedShift = $reportData['selected_shift'] ?? 'all';
    $selectedMovement = $reportData['selected_movement'] ?? 'all';
    $selectedSize = $reportData['selected_size'] ?? 'all';
    $selectedStatus = $reportData['selected_status'] ?? 'all';
    $labelPeriod = $reportData['label_period'] ?? '-';
    $defaultDate = $reportData['default_date'] ?? date('Y-m-d');
@endphp
<div class="bs-stack-4">

    <!-- 1. Header Page Title & Actions -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-11 h-11 rounded-4 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm">
                <i class="fa-solid fa-table-list fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Laporan Pergerakan Kontainer</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo">
                        Daily & Shift Report
                    </span>
                </div>
                <p class="fs-xs text-body-secondary mt-1">
                    Rekapitulasi pergerakan kontainer harian & shift operasional untuk Receiving (Gate-In) dan Delivery (Gate-Out).
                </p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Export Excel (Method POST Murni JavaScript Tanpa Method GET) -->
            <button type="button" id="btn-export-excel" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-success surface-soft-emerald border border-success-subtle rounded-3 shadow-sm cursor-pointer" title="Export Excel Pivot">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Export Excel</span>
            </button>

            <form id="form-export-excel" method="POST" action="{{ route('super.transaction.lolo.report.export') }}" class="d-none">
                @csrf
                <input type="hidden" name="preset" id="exp-preset">
                <input type="hidden" name="start_datetime" id="exp-start-datetime">
                <input type="hidden" name="end_datetime" id="exp-end-datetime">
                <input type="hidden" name="shift" id="exp-shift">
                <input type="hidden" name="movement" id="exp-movement">
                <input type="hidden" name="size" id="exp-size">
                <input type="hidden" name="status" id="exp-status">
            </form>

            <!-- Print / Cetak -->
            <button type="button" onclick="window.print()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- 2. Filter Bar Card: DateTime Range Picker & Filter Realtime (di atas card) -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 p-sm-4 report-no-print">
        <form id="filter-form" class="bs-stack-3" onsubmit="return false;">
            <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 align-items-end">

                <!-- 1. Group: Rentang Waktu (DateTime Range) - Col 6 -->
                <div class="bs-col-span-12 bs-lg-col-span-6 bs-stack-2">
                    <label class="d-block fs-xs fw-bold text-body-secondary d-flex align-items-center justify-content-between">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-indigo"></i>
                            <span>Rentang Waktu (DateTime Range)</span>
                        </span>
                    </label>
                    <div class="d-flex flex-wrap flex-nowrap align-items-center bg-body-tertiary border border-secondary-subtle rounded-3 p-2 shadow-sm gap-2">
                        <!-- Preset Dropdown -->
                        <div class="position-relative d-flex align-items-center flex-shrink-0">
                            <select name="preset" id="f-preset" class="report-filter surface-soft-indigo text-indigo fs-xs fw-bold rounded-3 ps-2 pe-3 py-2 border border-primary-subtle cursor-pointer appearance-none" title="Pilih Preset Rentang Waktu">
                                <option value="today" {{ $preset === 'today' ? 'selected' : '' }}>Hari Ini</option>
                                <option value="yesterday" {{ $preset === 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                                <option value="7days" {{ $preset === '7days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                <option value="month" {{ $preset === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                                <option value="all" {{ $preset === 'all' ? 'selected' : '' }}>Semua Waktu</option>
                                <option value="custom" {{ $preset === 'custom' ? 'selected' : '' }}>Rentang Kustom</option>
                            </select>
                            <i class="fa-solid fa-chevron-down fs-2xs text-indigo position-absolute right-2 pe-none"></i>
                        </div>

                        <span class="text-light d-none d-sm-inline user-select-none">|</span>

                        <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-[260px]">
                            <!-- Input Tanggal & Jam Mulai -->
                            <div class="position-relative d-flex align-items-center flex-grow-1 bg-body border border-secondary-subtle rounded-3 px-2 py-1 shadow-sm cursor-pointer group" onclick="document.getElementById('f-start-datetime')?.showPicker?.()">
                                <i class="fa-regular fa-calendar fs-2xs text-indigo me-2 flex-shrink-0 pe-none"></i>
                                <input type="datetime-local"
                                       name="start_datetime"
                                       id="f-start-datetime"
                                       value="{{ $startDt }}"
                                       class="report-filter dt-range-native fs-xs fw-semibold text-body bg-transparent cursor-pointer w-100"
                                       title="Waktu Mulai (Klik untuk pilih tanggal & jam)">
                            </div>

                            <span class="fs-2xs fw-bold text-body-secondary flex-shrink-0 user-select-none">s/d</span>

                            <!-- Input Tanggal & Jam Selesai -->
                            <div class="position-relative d-flex align-items-center flex-grow-1 bg-body border border-secondary-subtle rounded-3 px-2 py-1 shadow-sm cursor-pointer group" onclick="document.getElementById('f-end-datetime')?.showPicker?.()">
                                <i class="fa-regular fa-calendar fs-2xs text-indigo me-2 flex-shrink-0 pe-none"></i>
                                <input type="datetime-local"
                                       name="end_datetime"
                                       id="f-end-datetime"
                                       value="{{ $endDt }}"
                                       class="report-filter dt-range-native fs-xs fw-semibold text-body bg-transparent cursor-pointer w-100"
                                       title="Waktu Selesai (Klik untuk pilih tanggal & jam)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Group: Shift Kerja & Receiving / Delivery - Col 6 -->
                <div class="bs-col-span-12 bs-lg-col-span-6">
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <!-- Shift Kerja -->
                        <div class="bs-stack-2">
                            <label class="d-block fs-xs fw-bold text-body-secondary">Shift Kerja</label>
                            <select name="shift" id="f-shift" class="report-filter w-100 fs-xs fw-medium bg-body-tertiary border border-secondary-subtle text-body rounded-3 px-3 py-2 cursor-pointer">
                                <option value="all" {{ $selectedShift === 'all' ? 'selected' : '' }}>Semua Shift</option>
                                <option value="I (08.00 - 16.00)" {{ $selectedShift === 'I (08.00 - 16.00)' ? 'selected' : '' }}>I (08.00 - 16.00)</option>
                                <option value="II (16.00 - 24.00)" {{ $selectedShift === 'II (16.00 - 24.00)' ? 'selected' : '' }}>II (16.00 - 24.00)</option>
                                <option value="III (00.00 - 08.00)" {{ $selectedShift === 'III (00.00 - 08.00)' ? 'selected' : '' }}>III (00.00 - 08.00)</option>
                            </select>
                        </div>

                        <!-- Movement -->
                        <div class="bs-stack-2">
                            <label class="d-block fs-xs fw-bold text-body-secondary">Receiving / Delivery</label>
                            <select name="movement" id="f-movement" class="report-filter w-100 fs-xs fw-medium bg-body-tertiary border border-secondary-subtle text-body rounded-3 px-3 py-2 cursor-pointer">
                                <option value="all" {{ $selectedMovement === 'all' ? 'selected' : '' }}>Semua</option>
                                <option value="RECEIVING" {{ $selectedMovement === 'RECEIVING' ? 'selected' : '' }}>RECEIVING</option>
                                <option value="DELIVERY" {{ $selectedMovement === 'DELIVERY' ? 'selected' : '' }}>DELIVERY</option>
                                <option value="RELOKASI" {{ $selectedMovement === 'RELOKASI' ? 'selected' : '' }}>RELOKASI</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 3. Group: Size & Status - Col 6 -->
                <div class="bs-col-span-12 bs-lg-col-span-6">
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <!-- Size (opsi diisi dinamis dari data) -->
                        <div class="bs-stack-2">
                            <label class="d-block fs-xs fw-bold text-body-secondary">Size</label>
                            <select name="size" id="f-size" class="report-filter w-100 fs-xs fw-medium bg-body-tertiary border border-secondary-subtle text-body rounded-3 px-3 py-2 cursor-pointer">
                                <option value="all">Semua</option>
                                @foreach($availableSizes as $sz)
                                    <option value="{{ $sz }}" {{ (string)$selectedSize === (string)$sz ? 'selected' : '' }}>{{ $sz }}</option>
                                @endforeach
                                @if($selectedSize !== 'all' && !in_array($selectedSize, $availableSizes))
                                    <option value="{{ $selectedSize }}" selected>{{ $selectedSize }}</option>
                                @endif
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="bs-stack-2">
                            <label class="d-block fs-xs fw-bold text-body-secondary">Status</label>
                            <select name="status" id="f-status" class="report-filter w-100 fs-xs fw-medium bg-body-tertiary border border-secondary-subtle text-body rounded-3 px-3 py-2 cursor-pointer">
                                <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                                <option value="EMPTY" {{ $selectedStatus === 'EMPTY' ? 'selected' : '' }}>EMPTY</option>
                                <option value="FULL" {{ $selectedStatus === 'FULL' ? 'selected' : '' }}>FULL</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top border-secondary-subtle">
                <div class="d-flex align-items-center gap-2 fs-xs text-body-secondary">
                    <i class="fa-regular fa-clock text-indigo"></i>
                    <span>Menampilkan data: <strong class="text-body" id="label-period">{{ $labelPeriod }}</strong></span>
                    <span id="loading-indicator" class="d-none align-items-center gap-2 text-indigo fw-semibold">
                        <i class="fa-solid fa-circle-notch fa-spin"></i> Memuat...
                    </span>
                </div>
                <button type="button" id="btn-reset-filter" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary rounded-3 cursor-pointer">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset Filter</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 3. KPI Summary Cards (diperbarui realtime) -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 report-no-print">
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Box</span>
                <div class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <h3 class="fs-3 fw-bold text-body" id="kpi-total-boxes">{{ number_format($kpi['total_boxes'] ?? 0) }}</h3>
                <span class="fs-xs fw-medium text-body-secondary">Unit Box</span>
            </div>
            <div class="mt-2 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                <span>Empty: <b class="text-body" id="kpi-empty-boxes">{{ $kpi['empty_boxes'] ?? 0 }}</b></span>
                <span>Full: <b class="text-body" id="kpi-full-boxes">{{ $kpi['full_boxes'] ?? 0 }}</b></span>
            </div>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Volume TEUS</span>
                <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-weight-hanging"></i>
                </div>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <h3 class="fs-3 fw-bold text-indigo" id="kpi-total-teus">{{ number_format($kpi['total_teus'] ?? 0, 1) }}</h3>
                <span class="fs-xs fw-medium text-body-secondary">TEUS</span>
            </div>
            <div class="mt-2 pt-2 border-top border-secondary-subtle fs-2xs text-body-secondary text-truncate">
                Rata-rata: <span id="kpi-avg-teus">{{ ($kpi['total_boxes'] ?? 0) > 0 ? round(($kpi['total_teus'] ?? 0) / ($kpi['total_boxes'] ?? 1), 2) : 0 }}</span> TEU / Box
            </div>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Receiving (Gate-In)</span>
                <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <h3 class="fs-3 fw-bold text-success" id="kpi-receiving-boxes">{{ number_format($kpi['receiving_boxes'] ?? 0) }}</h3>
                <span class="fs-xs fw-medium text-body-secondary">Box</span>
            </div>
            <div class="mt-2 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                <span>Volume TEUS:</span>
                <b class="text-success"><span id="kpi-receiving-teus">{{ number_format($kpi['receiving_teus'] ?? 0, 1) }}</span> TEUS</b>
            </div>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Delivery (Gate-Out)</span>
                <div class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-truck-arrow-right"></i>
                </div>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <h3 class="fs-3 fw-bold text-warning" id="kpi-delivery-boxes">{{ number_format($kpi['delivery_boxes'] ?? 0) }}</h3>
                <span class="fs-xs fw-medium text-body-secondary">Box</span>
            </div>
            <div class="mt-2 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
                <span>Volume TEUS:</span>
                <b class="text-warning"><span id="kpi-delivery-teus">{{ number_format($kpi['delivery_teus'] ?? 0, 1) }}</span> TEUS</b>
            </div>
        </div>
    </div>

    <!-- 4. Kontainer Laporan (Tabel Pivot atau Card Kosong) -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden position-relative" id="report-printable-area">
        <div id="table-loading-overlay" class="d-none position-absolute inset-0 bg-body z-10 align-items-center justify-content-center">
            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body shadow border border-secondary-subtle fs-sm fw-semibold text-indigo">
                <i class="fa-solid fa-circle-notch fa-spin"></i> Memuat data...
            </div>
        </div>

        <!-- Card Kosong: Tampil jika belum ada data -->
        <div id="empty-state-card" class="{{ empty($reportData['tree']) ? 'd-flex' : 'd-none' }} flex-column align-items-center justify-content-center text-center p-3 p-sm-5">
            <div class="w-16 h-16 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-center text-body-secondary mb-3 shadow-sm">
                <i class="fa-solid fa-box-open fs-3 text-light"></i>
            </div>
            <h4 class="fs-6 fw-bold text-body">Belum Ada Data</h4>
            <p class="fs-xs text-body-secondary max-w-md mt-1 lh-lg">
                Belum ada data pergerakan kontainer (receiving / delivery) pada rentang waktu yang dipilih.
            </p>
            <div class="mt-3 d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs text-indigo">
                <i class="fa-regular fa-calendar-days"></i>
                <span>Silakan ubah rentang waktu atau pilih filter lain di atas untuk melihat data.</span>
            </div>
        </div>

        <!-- Tabel Pivot: Tampil jika ada data -->
        <div id="table-wrapper" class="{{ empty($reportData['tree']) ? 'd-none' : '' }} table-responsive custom-scrollbar p-3 p-sm-3">
            <table class="pivot-report text-nowrap" id="pivot-table">
                <colgroup>
                    <col style="width:13%">
                    <col style="width:15%">
                    <col style="width:14%">
                    <col style="width:14%">
                    <col style="width:14%">
                    <col style="width:15%">
                    <col style="width:15%">
                </colgroup>
                <thead>
                    <tr>
                        <th class="ph-dim">Tanggal</th>
                        <th class="ph-dim">Shift</th>
                        <th class="ph-dim">Receiving or Delivery</th>
                        <th class="ph-dim">Size</th>
                        <th class="ph-dim">Status</th>
                        <th class="ph-val">BOX</th>
                        <th class="ph-val">TEUS</th>
                    </tr>
                </thead>
                <tbody id="pivot-body"></tbody>
                <tfoot id="pivot-foot"></tfoot>
            </table>
        </div>
    </div>

</div>

<style>
    /* ==== DateTime Range Picker: Rapikan icon kalender & value text ==== */
    .dt-range-native {
        min-width: 0;
        font-family: inherit;
        font-variant-numeric: tabular-nums;
        line-height: 1.25rem;
    }
    .dt-range-native::-webkit-calendar-picker-indicator {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .dt-range-native::-webkit-datetime-edit {
        padding: 0;
    }

    /* ==== Tabel Pivot gaya Excel (sesuai contoh laporan) ==== */
    .pivot-report {
        width: 100%;
        min-width: 860px;
        border-collapse: collapse;
        table-layout: fixed;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12.5px;
        color: #111827;
    }
    .pivot-report th,
    .pivot-report td {
        padding: 2px 8px;
        line-height: 1.25rem;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        border-bottom: 1px solid #ffffff;
    }
    .pivot-report thead th {
        font-weight: 400;
        padding-top: 3px;
        padding-bottom: 3px;
    }
    .pivot-report .ph-dim {
        background: #DCE1EA;
        font-style: italic;
        color: #1f2937;
        border-bottom: 1px solid #c3cad6;
    }
    .pivot-report .ph-val {
        background: #8291AD;
        color: #ffffff;
        border-left: 1px solid #ffffff;
        border-bottom: 1px solid #6f7f9c;
    }
    /* Kolom tanggal (rowspan) */
    .pivot-report .c-date {
        background: #ffffff;
        vertical-align: top;
        border-right: 1px solid #E3E7EE;
    }
    /* Sel data biasa */
    .pivot-report .c-white { background: #ffffff; }
    .pivot-report .c-soft  { background: #F3F5F8; }
    .pivot-report .c-sub   { background: #DCE1EA; }
    .pivot-report .c-green { background: #00F000; font-weight: 700; color: #000000; }
    .pivot-report .c-left  { text-align: left; }
    .pivot-report .c-line-r { border-right: 1px solid #E3E7EE; }
    .pivot-report tbody tr:hover td:not(.c-date):not(.c-green) { filter: brightness(0.97); }
    /* Grand total */
    .pivot-report tfoot td {
        background: #DCE1EA;
        font-weight: 700;
        border-top: 1px solid #111827;
        border-bottom: 3px double #111827;
        padding-top: 3px;
        padding-bottom: 3px;
    }
    .pivot-report .empty-state td {
        padding: 40px 12px;
        background: #ffffff;
        white-space: normal;
        color: #6b7280;
    }

    @media screen {
        html.dark .pivot-report,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report {
            color: #e2e8f0;
        }
        html.dark .pivot-report th,
        html.dark .pivot-report td,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report th,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report td {
            border-bottom-color: #1e293b;
        }
        html.dark .pivot-report .ph-dim,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .ph-dim {
            background: #1e293b;
            color: #e2e8f0;
            border-bottom-color: #334155;
        }
        html.dark .pivot-report .ph-val,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .ph-val {
            background: #334155;
            color: #f8fafc;
            border-left-color: #1e293b;
            border-bottom-color: #475569;
        }
        html.dark .pivot-report .c-date,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .c-date,
        html.dark .pivot-report .c-white,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .c-white {
            background: #0f172a;
            border-right-color: #243247;
        }
        html.dark .pivot-report .c-soft,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .c-soft {
            background: #162033;
        }
        html.dark .pivot-report .c-sub,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .c-sub {
            background: #1e293b;
            color: #f1f5f9;
        }
        html.dark .pivot-report .c-green,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .c-green {
            background: #059669;
            color: #ffffff;
        }
        html.dark .pivot-report .c-line-r,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .c-line-r {
            border-right-color: #243247;
        }
        html.dark .pivot-report tbody tr:hover td:not(.c-date):not(.c-green),
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report tbody tr:hover td:not(.c-date):not(.c-green) {
            filter: brightness(1.14);
        }
        html.dark .pivot-report tfoot td,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report tfoot td {
            background: #1e293b;
            color: #f8fafc;
            border-top-color: #475569;
            border-bottom-color: #64748b;
        }
        html.dark .pivot-report .empty-state td,
        html:has(> head > meta[name="color-scheme"][content="dark"]) .pivot-report .empty-state td {
            background: #0f172a;
            color: #94a3b8;
        }
    }

    @media print {
        header, aside, nav, .report-no-print, #btn-export-excel, button {
            display: none !important;
        }
        body { background: #ffffff !important; }
        #report-printable-area { border: none !important; box-shadow: none !important; }
        .pivot-report { min-width: 0; font-size: 10pt; }
        .pivot-report * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>

<script>
(function () {
    const REPORT_URL = @json(route('super.transaction.lolo.report'));
    const EXPORT_URL = @json(route('super.transaction.lolo.report.export'));
    const DEFAULT_DATE = @json($defaultDate);
    const CSRF_TOKEN = @json(csrf_token());
    let reportData = @json($reportData);
    let abortCtrl = null;
    let debounceTimer = null;

    // Bersihkan URL bar browser dari parameter GET jika sebelumnya ada
    if (window.location.search) {
        try {
            history.replaceState(null, '', REPORT_URL);
        } catch (e) {}
    }

    const $ = (id) => document.getElementById(id);
    const MONTHS = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const SHIFT_ORDER = { 'I (08.00 - 16.00)': 1, 'II (16.00 - 24.00)': 2, 'III (00.00 - 08.00)': 3 };
    const MOVE_ORDER = { 'RECEIVING': 1, 'DELIVERY': 2, 'RELOKASI': 3 };

    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function num(v) {
        const n = Number(v || 0);
        return Number.isInteger(n) ? n.toLocaleString('id-ID') : n.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    }
    function pad(n) { return String(n).padStart(2, '0'); }
    function toDtLocal(d, hms = '00:00') {
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${hms}`;
    }
    function shortDate(ymd) {
        const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(ymd || '');
        if (!m) return ymd || '-';
        return `${m[3]}-${MONTHS[parseInt(m[2], 10) - 1]}-${m[1].slice(2)}`;
    }
    const values = (obj) => Object.values(obj || {});

    // ---------- Helper Preset Rentang DateTime (Default: Hari Ini / now()) ----------
    function applyPreset(presetKey) {
        const base = new Date(); // Hari ini / now()
        const startInput = $('f-start-datetime');
        const endInput = $('f-end-datetime');

        if (presetKey === 'today') {
            startInput.value = toDtLocal(base, '00:00');
            endInput.value = toDtLocal(base, '23:59');
        } else if (presetKey === 'yesterday') {
            const yest = new Date(base);
            yest.setDate(yest.getDate() - 1);
            startInput.value = toDtLocal(yest, '00:00');
            endInput.value = toDtLocal(yest, '23:59');
        } else if (presetKey === '7days') {
            const d7 = new Date(base);
            d7.setDate(d7.getDate() - 6);
            startInput.value = toDtLocal(d7, '00:00');
            endInput.value = toDtLocal(base, '23:59');
        } else if (presetKey === 'month') {
            const mStart = new Date(base.getFullYear(), base.getMonth(), 1);
            const mEnd = new Date(base.getFullYear(), base.getMonth() + 1, 0);
            startInput.value = toDtLocal(mStart, '00:00');
            endInput.value = toDtLocal(mEnd, '23:59');
        } else if (presetKey === 'all') {
            startInput.value = `${base.getFullYear()}-01-01T00:00`;
            endInput.value = `${base.getFullYear()}-12-31T23:59`;
        }
    }

    // ---------- Ambil nilai filter ----------
    function getFilters() {
        return {
            preset: $('f-preset').value,
            start_datetime: $('f-start-datetime').value,
            end_datetime: $('f-end-datetime').value,
            shift: $('f-shift').value,
            movement: $('f-movement').value,
            size: $('f-size').value,
            status: $('f-status').value,
        };
    }

    function setLoading(on) {
        $('loading-indicator').classList.toggle('d-none', !on);
        $('loading-indicator').classList.toggle('inline-flex', on);
        $('table-loading-overlay').classList.toggle('d-none', !on);
        $('table-loading-overlay').classList.toggle('flex', on);
    }

    // ---------- Fetch data realtime via POST (Murni JavaScript Tanpa Method GET) ----------
    async function loadReport() {
        const params = getFilters();
        if (!params.start_datetime || !params.end_datetime) return;

        // Jamin URL bar tetap bersih dari query string GET
        if (window.location.search) {
            try {
                history.replaceState(null, '', REPORT_URL);
            } catch (e) {}
        }

        if (abortCtrl) abortCtrl.abort();
        abortCtrl = new AbortController();
        setLoading(true);

        try {
            const formData = new FormData();
            formData.append('_token', CSRF_TOKEN);
            formData.append('ajax', '1');
            Object.entries(params).forEach(([k, v]) => formData.append(k, v));

            const res = await fetch(REPORT_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: formData,
                signal: abortCtrl.signal,
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            reportData = json.data || {};
            render();
        } catch (err) {
            if (err.name === 'AbortError') return;
            console.error(err);
            const emptyCard = $('empty-state-card');
            const tableWrapper = $('table-wrapper');
            if (emptyCard && tableWrapper) {
                emptyCard.classList.remove('d-none');
                emptyCard.classList.add('flex');
                tableWrapper.classList.add('d-none');
                emptyCard.innerHTML = `
                    <div class="w-16 h-16 rounded-4 surface-soft-rose border border-danger-subtle d-flex align-items-center justify-content-center text-danger mb-3 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation fs-3"></i>
                    </div>
                    <h4 class="fs-6 fw-bold text-body">Gagal Memuat Data</h4>
                    <p class="fs-xs text-body-secondary max-w-md mt-2 lh-lg">Terjadi kesalahan saat memuat data laporan. Silakan coba beberapa saat lagi.</p>
                `;
            }
            $('pivot-body').innerHTML = '';
            $('pivot-foot').innerHTML = '';
        } finally {
            setLoading(false);
        }
    }

    function scheduleLoad(delay = 150) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(loadReport, delay);
    }

    // ---------- Render ----------
    function renderSizeOptions() {
        const sel = $('f-size');
        const current = sel.value;
        const sizes = (reportData.available_sizes || []).map(String);
        if (current !== 'all' && !sizes.includes(current)) sizes.push(current);
        sizes.sort((a, b) => Number(a) - Number(b));
        sel.innerHTML = '<option value="all">Semua</option>' +
            sizes.map(s => `<option value="${esc(s)}" ${s === current ? 'selected' : ''}>${esc(s)}</option>`).join('');
    }

    function renderKpi() {
        const k = reportData.kpi || {};
        $('kpi-total-boxes').textContent = num(k.total_boxes);
        $('kpi-empty-boxes').textContent = num(k.empty_boxes);
        $('kpi-full-boxes').textContent = num(k.full_boxes);
        $('kpi-total-teus').textContent = Number(k.total_teus || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        $('kpi-avg-teus').textContent = (k.total_boxes > 0) ? (Math.round((k.total_teus / k.total_boxes) * 100) / 100) : 0;
        $('kpi-receiving-boxes').textContent = num(k.receiving_boxes);
        $('kpi-receiving-teus').textContent = Number(k.receiving_teus || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        $('kpi-delivery-boxes').textContent = num(k.delivery_boxes);
        $('kpi-delivery-teus').textContent = Number(k.delivery_teus || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    }

    function renderPeriodLabel() {
        const lbl = reportData.label_period || '-';
        $('label-period').textContent = lbl;
    }

    function renderTable() {
        const tree = reportData.tree || {};
        const dateKeys = Object.keys(tree).sort();
        const hasData = dateKeys.length > 0;
        const emptyCard = $('empty-state-card');
        const tableWrapper = $('table-wrapper');

        if (!hasData) {
            if (emptyCard) {
                emptyCard.classList.remove('d-none');
                emptyCard.classList.add('flex');
            }
            if (tableWrapper) {
                tableWrapper.classList.add('d-none');
            }
            $('pivot-body').innerHTML = '';
            $('pivot-foot').innerHTML = '';
            return;
        }

        if (emptyCard) {
            emptyCard.classList.add('d-none');
            emptyCard.classList.remove('flex');
        }
        if (tableWrapper) {
            tableWrapper.classList.remove('d-none');
        }

        const multiDate = dateKeys.length > 1;
        let html = '';

        dateKeys.forEach(dateKey => {
            const dGroup = tree[dateKey];
            const dateLabel = dGroup.short_label || shortDate(dateKey);
            const rows = [];

            const shifts = values(dGroup.shifts).sort((a, b) => (a.order || SHIFT_ORDER[a.name] || 9) - (b.order || SHIFT_ORDER[b.name] || 9));
            shifts.forEach(sh => {
                const moves = values(sh.movements).sort((a, b) => (MOVE_ORDER[a.name] || 9) - (MOVE_ORDER[b.name] || 9));
                moves.forEach(mv => {
                    const sizes = values(mv.sizes).sort((a, b) => Number(a.name) - Number(b.name));
                    sizes.forEach(sz => {
                        const stats = values(sz.statuses).sort((a, b) => String(a.name).localeCompare(String(b.name)));
                        stats.forEach((st, idx) => {
                            const first = idx === 0;
                            rows.push(
                                `<td class="c-white c-line-r">${first ? esc(sh.name) : ''}</td>` +
                                `<td class="c-white">${first ? esc(mv.name) : ''}</td>` +
                                `<td class="c-white">${first ? esc(sz.name) : ''}</td>` +
                                `<td class="c-soft">${esc(st.name)}</td>` +
                                `<td class="c-white">${num(st.boxes)}</td>` +
                                `<td class="c-white">${num(st.teus)}</td>`
                            );
                        });
                        // Subtotal Size (contoh: 20 Total)
                        rows.push(
                            `<td class="c-white c-line-r"></td>` +
                            `<td class="c-soft"></td>` +
                            `<td class="c-sub">${esc(sz.name)} Total</td>` +
                            `<td class="c-sub"></td>` +
                            `<td class="c-sub">${num(sz.subtotal.boxes)}</td>` +
                            `<td class="c-sub">${num(sz.subtotal.teus)}</td>`
                        );
                    });
                    // Subtotal Movement (contoh: DELIVERY Total)
                    rows.push(
                        `<td class="c-white c-line-r"></td>` +
                        `<td class="c-sub">${esc(mv.name)} Total</td>` +
                        `<td class="c-sub"></td>` +
                        `<td class="c-sub"></td>` +
                        `<td class="c-sub">${num(mv.subtotal.boxes)}</td>` +
                        `<td class="c-sub">${num(mv.subtotal.teus)}</td>`
                    );
                });
                // Subtotal Shift (contoh: I (08.00 - 16.00) Total) — BOX disorot hijau
                rows.push(
                    `<td class="c-sub c-left">${esc(sh.name)} Total</td>` +
                    `<td class="c-sub"></td>` +
                    `<td class="c-sub"></td>` +
                    `<td class="c-sub"></td>` +
                    `<td class="c-green">${num(sh.subtotal.boxes)}</td>` +
                    `<td class="c-sub">${num(sh.subtotal.teus)}</td>`
                );
            });

            rows.forEach((cells, i) => {
                const dateCell = i === 0 ? `<td class="c-date" rowspan="${rows.length}">${esc(dateLabel)}</td>` : '';
                html += `<tr>${dateCell}${cells}</tr>`;
            });

            if (multiDate) {
                html += `<tr>` +
                    `<td class="c-sub c-left" style="font-weight:700">${esc(dateLabel)} Total</td>` +
                    `<td class="c-sub"></td><td class="c-sub"></td><td class="c-sub"></td><td class="c-sub"></td>` +
                    `<td class="c-sub" style="font-weight:700">${num(dGroup.subtotal.boxes)}</td>` +
                    `<td class="c-sub" style="font-weight:700">${num(dGroup.subtotal.teus)}</td>` +
                `</tr>`;
            }
        });

        $('pivot-body').innerHTML = html;

        const gt = reportData.grand_total || { boxes: 0, teus: 0 };
        $('pivot-foot').innerHTML = `<tr>
            <td class="c-left">Grand Total</td>
            <td></td><td></td><td></td><td></td>
            <td>${num(gt.boxes)}</td>
            <td>${num(gt.teus)}</td>
        </tr>`;
    }

    function render() {
        renderSizeOptions();
        renderKpi();
        renderPeriodLabel();
        renderTable();
    }

    // ---------- Event listeners (Realtime filter tanpa reload) ----------
    $('f-preset').addEventListener('change', function () {
        if (this.value !== 'custom') {
            applyPreset(this.value);
        }
        scheduleLoad(50);
    });

    $('f-start-datetime').addEventListener('input', function () {
        $('f-preset').value = 'custom';
        scheduleLoad(300);
    });
    $('f-start-datetime').addEventListener('change', function () {
        $('f-preset').value = 'custom';
        scheduleLoad(50);
    });

    $('f-end-datetime').addEventListener('input', function () {
        $('f-preset').value = 'custom';
        scheduleLoad(300);
    });
    $('f-end-datetime').addEventListener('change', function () {
        $('f-preset').value = 'custom';
        scheduleLoad(50);
    });

    ['f-shift', 'f-movement', 'f-size', 'f-status'].forEach(id => {
        $(id).addEventListener('change', () => scheduleLoad(50));
    });

    $('btn-reset-filter').addEventListener('click', () => {
        $('f-preset').value = 'today';
        applyPreset('today');
        $('f-shift').value = 'all';
        $('f-movement').value = 'all';
        $('f-size').value = 'all';
        $('f-status').value = 'all';
        scheduleLoad(0);
    });

    // Export Excel via POST (Tanpa Method GET di browser)
    $('btn-export-excel')?.addEventListener('click', function (e) {
        e.preventDefault();
        const params = getFilters();
        $('exp-preset').value = params.preset || '';
        $('exp-start-datetime').value = params.start_datetime || '';
        $('exp-end-datetime').value = params.end_datetime || '';
        $('exp-shift').value = params.shift || '';
        $('exp-movement').value = params.movement || '';
        $('exp-size').value = params.size || '';
        $('exp-status').value = params.status || '';
        $('form-export-excel')?.submit();
    });

    // Inisialisasi awal datetime jika input masih kosong
    if (!$('f-start-datetime').value || !$('f-end-datetime').value) {
        applyPreset('today');
    }

    // Render awal
    render();
})();
</script>
@endsection
