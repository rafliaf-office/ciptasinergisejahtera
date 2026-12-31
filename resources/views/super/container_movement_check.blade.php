@extends('layouts.super-main')
@section('title', $title ?? 'Pengecekan Batch Excel Receiving & Delivery')

@section('super_content')
@php
    $hasBatch = !empty($analysis) && !empty($analysis['header_found']);
    $summary = $hasBatch ? ($analysis['summary'] ?? []) : [];
    $counts = $summary['counts'] ?? [
        'delivery_without_receiving' => 0,
        'receiving_after_delivery' => 0,
        'prefix_mismatch' => 0,
        'invalid_prefix' => 0,
        'attribute_mismatch' => 0,
        'missing_fields' => 0,
    ];
    $allCheckedRows = $hasBatch ? ($analysis['all_checked_rows'] ?? []) : [];
    $redirectRoute = $meta['redirect_route'] ?? 'super.master_data.container';
    $defaultMovement = $meta['default_movement'] ?? 'auto';
    $duplicateHandling = $meta['duplicate_handling'] ?? 'real_data';

    $backUrl = route('super.master_data.container');
    $backLabel = 'Master Kontainer';
    if ($redirectRoute === 'super.container_receiving') {
        $backUrl = route('super.container_receiving');
        $backLabel = 'Halaman Receiving (Gate-In)';
    } elseif ($redirectRoute === 'super.container_delivery') {
        $backUrl = route('super.container_delivery');
        $backLabel = 'Halaman Delivery (Gate-Out)';
    } elseif ($redirectRoute === 'super.container_stock') {
        $backUrl = route('super.container_stock');
        $backLabel = 'Halaman Stok Kontainer';
    }

    $totalPrefixAndAttrIssues = ($counts['prefix_mismatch'] ?? 0) + ($counts['invalid_prefix'] ?? 0) + ($counts['attribute_mismatch'] ?? 0);
@endphp

<div class="bs-stack-4 pb-3">

    {{-- Alert Messages --}}
    <!-- 1. STEPPER & HEADER PAGE -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 p-sm-4">
        <!-- Stepper Alur Import Batch -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom border-secondary-subtle">
            <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 fs-xs">
                <div class="d-flex align-items-center gap-2 text-success fw-bold">
                    <span class="w-6 h-6 rounded-pill surface-soft-emerald border border-success-subtle d-flex align-items-center justify-content-center fs-2xs">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <span>1. Upload File Batch Excel</span>
                </div>
                <i class="fa-solid fa-chevron-right fs-2xs text-light"></i>
                <div class="d-flex align-items-center gap-2 text-indigo fw-bold surface-soft-indigo px-3 py-2 rounded-3 border border-primary-subtle">
                    <span class="w-6 h-6 rounded-pill btn-indigo text-white d-flex align-items-center justify-content-center fs-2xs">2</span>
                    <span>2. Pengecekan & Validasi Receiving / Delivery</span>
                </div>
                <i class="fa-solid fa-chevron-right fs-2xs text-light"></i>
                <div class="d-flex align-items-center gap-2 text-body-secondary fw-semibold">
                    <span class="w-6 h-6 rounded-pill bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-center fs-2xs">3</span>
                    <span>3. Klik Import ke Database</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ $backUrl }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-body-secondary bg-body-tertiary">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke {{ $backLabel }}</span>
                </a>
                <button type="button" onclick="document.getElementById('reuploadBox').classList.toggle('d-none')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-indigo surface-soft-indigo border border-primary-subtle cursor-pointer">
                    <i class="fa-solid fa-file-arrow-up"></i>
                    <span>{{ $hasBatch ? 'Ganti / Upload Ulang File Excel' : 'Pilih File Excel' }}</span>
                </button>
            </div>
        </div>

        <!-- Judul Utama & Info File -->
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="w-12 h-12 rounded-4 bg-gradient-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-clipboard-check fs-4"></i>
                </div>
                <div>
                    <h1 class="fs-3 fw-bold text-body">
                        Pengecekan Batch Excel Receiving & Delivery
                    </h1>
                    <p class="fs-xs text-body-secondary mt-1">
                        Verifikasi kelengkapan pasangan Receiving & Delivery, urutan tanggal/waktu transaksi, serta akurasi prefix nomor kontainer sebelum disimpan ke database.
                    </p>
                    @if($hasBatch && !empty($meta))
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 fs-xs">
                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 bg-body-tertiary text-body fw-semibold border border-secondary-subtle">
                            <i class="fa-solid fa-file-excel text-success"></i>
                            <span>{{ $meta['original_name'] ?? 'batch_import.xlsx' }}</span>
                            @if(!empty($meta['file_size']))
                                <span class="text-body-secondary">({{ number_format(($meta['file_size'] / 1024), 1) }} KB)</span>
                            @endif
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-cyan text-primary fw-semibold border border-info-subtle">
                            <i class="fa-solid fa-right-left text-primary"></i>
                            <span>Mode Sumber: {{ strtoupper($defaultMovement === 'auto' ? 'Receiving & Delivery (Otomatis)' : $defaultMovement) }}</span>
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-indigo text-indigo fw-semibold border border-primary-subtle">
                            <i class="fa-solid fa-filter text-indigo"></i>
                            <span id="metaDupBadgeText">Mode Duplikat: {{ $duplicateHandling === 'filter_double' ? 'Filter Data Double (Unik)' : 'Sesuai Data Real Excel' }}</span>
                        </span>
                        <span id="lastCheckedBadge" class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-emerald text-success fw-semibold border border-success-subtle">
                            <i class="fa-solid fa-bolt text-success"></i>
                            <span>Dicek: <span id="lastCheckedTime">{{ now()->format('H:i:s') }}</span> WIB</span>
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            @if($hasBatch)
            <!-- Mode Duplikat Switcher Realtime (JavaScript, tanpa parameter GET) -->
            <div class="d-flex align-items-center gap-2 align-self-start align-self-center bg-body-tertiary p-2 rounded-3 border border-secondary-subtle">
                <button type="button" data-dup="real_data" onclick="switchDuplicateHandling('real_data')"
                   class="dup-switch-btn px-3 py-2 rounded-3 fs-xs fw-bold cursor-pointer {{ $duplicateHandling !== 'filter_double' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                    Sesuai Data Real
                </button>
                <button type="button" data-dup="filter_double" onclick="switchDuplicateHandling('filter_double')"
                   class="dup-switch-btn px-3 py-2 rounded-3 fs-xs fw-bold cursor-pointer {{ $duplicateHandling === 'filter_double' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                    Filter Data Double
                </button>
                <span class="w-px h-5 bg-body-secondary"></span>
                <button type="button" id="btnRecheckRealtime" onclick="runServerRecheck()" title="Cek ulang data terhadap database secara realtime"
                   class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-success cursor-pointer">
                    <i class="fa-solid fa-rotate" id="recheckIcon"></i>
                    <span>Cek Ulang</span>
                </button>
            </div>
            @endif
        </div>

        <!-- Form Upload / Ganti File Excel (Tampil otomatis jika belum ada file atau saat tombol Ganti diklik) -->
        <div id="reuploadBox" class="{{ $hasBatch ? 'd-none' : '' }} mt-3 pt-3 border-top border-secondary-subtle">
            <form action="{{ route('super.container_movement_stage') }}" method="POST" enctype="multipart/form-data" class="bg-body-tertiary border border-secondary-subtle rounded-4 p-3 p-sm-4 bs-stack-3">
                @csrf
                <input type="hidden" name="redirect_route" value="{{ $redirectRoute }}">
                <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">Jenis File Transaksi</label>
                        <select name="default_movement" class="w-100 rounded-3 border border-secondary-subtle bg-body px-3 py-2 fs-xs fw-semibold text-body">
                            <option value="auto" {{ $defaultMovement === 'auto' ? 'selected' : '' }}>Otomatis (Receiving & Delivery Sekaligus)</option>
                            <option value="receiving" {{ $defaultMovement === 'receiving' ? 'selected' : '' }}>Khusus Receiving (Gate-In)</option>
                            <option value="delivery" {{ $defaultMovement === 'delivery' ? 'selected' : '' }}>Khusus Delivery (Gate-Out)</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">Penanganan Duplikat</label>
                        <select name="duplicate_handling" class="w-100 rounded-3 border border-secondary-subtle bg-body px-3 py-2 fs-xs fw-semibold text-body">
                            <option value="real_data" {{ $duplicateHandling !== 'filter_double' ? 'selected' : '' }}>Sesuai Data Real Excel (Semua Siklus)</option>
                            <option value="filter_double" {{ $duplicateHandling === 'filter_double' ? 'selected' : '' }}>Filter Data Double (Hanya Nomor Unik)</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">Pilih File Batch Excel (.xlsx, .xls, .csv)</label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="d-block w-100 fs-xs text-body-secondary cursor-pointer bg-body rounded-3 border border-secondary-subtle">
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-end gap-2">
                    @if($hasBatch)
                    <button type="button" onclick="document.getElementById('reuploadBox').classList.add('d-none')" class="px-3 py-2 rounded-3 fs-xs fw-bold text-body-secondary bg-body border border-secondary-subtle cursor-pointer">
                        Batal
                    </button>
                    @endif
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white btn-indigo shadow-sm cursor-pointer">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                        <span>Mulai Pengecekan Batch Excel</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($hasBatch)
    <!-- 2. KPI RINGKASAN HASIL PENGECEKAN (5 CARDS) -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
        <!-- Total Baris -->
        <div onclick="setCheckFilterStatus('all')" class="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm cursor-pointer">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Baris Batch</span>
                <span class="w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-table-list"></i>
                </span>
            </div>
            <div id="kpi_chk_total" class="fs-3 fw-bold text-body mt-2">{{ $summary['total_rows'] ?? 0 }}</div>
            <div class="fs-2xs text-body-secondary mt-1">
                <span class="fw-bold text-primary" id="kpi_chk_total_rec">{{ $summary['total_receiving'] ?? 0 }} Rec</span> &bull;
                <span class="fw-bold text-warning" id="kpi_chk_total_del">{{ $summary['total_delivery'] ?? 0 }} Del</span>
            </div>
        </div>

        <!-- Data Sesuai / Siap Import -->
        <div onclick="setCheckFilterStatus('valid')" class="bg-body rounded-4 border border-success-subtle p-3 shadow-sm cursor-pointer">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-success">Data Sesuai (Valid)</span>
                <span class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <div id="kpi_chk_valid" class="fs-3 fw-bold text-success mt-2">{{ $summary['valid_rows'] ?? 0 }}</div>
            <div class="fs-2xs text-emerald-700/80 mt-1">
                Siap diimpor (<span id="kpi_chk_valid_rec">{{ $summary['valid_receiving'] ?? 0 }}</span> Rec, <span id="kpi_chk_valid_del">{{ $summary['valid_delivery'] ?? 0 }}</span> Del)
            </div>
        </div>

        <!-- Delivery Tanpa Receiving -->
        <div onclick="setCheckFilterStatus('DELIVERY_WITHOUT_RECEIVING')" class="bg-body rounded-4 border {{ ($counts['delivery_without_receiving'] ?? 0) > 0 ? 'border border-danger-subtle surface-soft-rose' : 'border border-secondary-subtle' }} p-3 shadow-sm cursor-pointer">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-danger">Delivery Tanpa Rec</span>
                <span class="w-8 h-8 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-truck-Fast"></i>
                </span>
            </div>
            <div id="kpi_chk_del_no_rec" class="fs-3 fw-bold {{ ($counts['delivery_without_receiving'] ?? 0) > 0 ? 'text-danger' : 'text-body' }} mt-2">
                {{ $counts['delivery_without_receiving'] ?? 0 }}
            </div>
            <div class="fs-2xs text-body-secondary mt-1">Ada Delivery tapi Receiving tidak ada</div>
        </div>

        <!-- Receiving Setelah Tanggal Delivery -->
        <div onclick="setCheckFilterStatus('RECEIVING_AFTER_DELIVERY')" class="bg-body rounded-4 border {{ ($counts['receiving_after_delivery'] ?? 0) > 0 ? 'border border-warning-subtle surface-soft-amber' : 'border border-secondary-subtle' }} p-3 shadow-sm cursor-pointer">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-warning">Rec Setelah Tgl Del</span>
                <span class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
            </div>
            <div id="kpi_chk_rec_after_del" class="fs-3 fw-bold {{ ($counts['receiving_after_delivery'] ?? 0) > 0 ? 'text-warning' : 'text-body' }} mt-2">
                {{ $counts['receiving_after_delivery'] ?? 0 }}
            </div>
            <div class="fs-2xs text-body-secondary mt-1">Tanggal/jam Receiving &gt; Delivery</div>
        </div>

        <!-- Prefix / Atribut Tidak Akurat -->
        <div onclick="setCheckFilterStatus('PREFIX_MISMATCH')" class="bg-body rounded-4 border {{ $totalPrefixAndAttrIssues > 0 ? 'border border-primary-subtle surface-soft-indigo' : 'border border-secondary-subtle' }} p-3 shadow-sm cursor-pointer">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-indigo">Prefix / Atribut Salah</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-sm">
                    <i class="fa-solid fa-spell-check"></i>
                </span>
            </div>
            <div id="kpi_chk_prefix_err" class="fs-3 fw-bold {{ $totalPrefixAndAttrIssues > 0 ? 'text-indigo' : 'text-body' }} mt-2">
                {{ $totalPrefixAndAttrIssues }}
            </div>
            <div class="fs-2xs text-body-secondary mt-1">Prefix Rec &amp; Del beda / tidak akurat</div>
        </div>
    </div>

    <!-- 3. BANNER STATUS PENGECEKAN & TOMBOL EKSEKUSI IMPORT KE DATABASE -->
    <div id="mainStatusBanner" class="rounded-4 border p-3 shadow-sm {{ ($summary['invalid_rows'] ?? 0) === 0 ? 'border surface-soft-emerald border-success-subtle text-success' : 'border surface-soft-amber border-warning-subtle text-warning' }}">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="d-flex align-items-start gap-3">
                <div id="mainStatusIcon" class="w-11 h-11 rounded-4 d-flex align-items-center justify-content-center fs-5 flex-shrink-0 {{ ($summary['invalid_rows'] ?? 0) === 0 ? 'bg-success text-white' : 'btn-amber text-white' }}">
                    <i class="fa-solid {{ ($summary['invalid_rows'] ?? 0) === 0 ? 'fa-shield-heart' : 'fa-triangle-exclamation' }}"></i>
                </div>
                <div>
                    <h2 id="mainStatusTitle" class="fs-6 fw-bold">
                        @if(($summary['invalid_rows'] ?? 0) === 0)
                            Seluruh Data Batch Excel Telah Dicek &amp; 100% Sesuai!
                        @else
                            Hasil Pengecekan: {{ $summary['valid_rows'] ?? 0 }} Baris Sesuai &amp; {{ $summary['invalid_rows'] ?? 0 }} Baris Bermasalah
                        @endif
                    </h2>
                    <p id="mainStatusDesc" class="fs-xs mt-1 lh-lg">
                        @if(($summary['invalid_rows'] ?? 0) === 0)
                            Tidak ditemukan Delivery tanpa Receiving, tidak ada tanggal Receiving setelah tanggal Delivery, dan seluruh prefix kontainer antara Receiving &amp; Delivery sudah akurat. Silakan klik tombol <strong>Import ke Database</strong> di samping untuk menyimpan transaksi.
                        @else
                            Baris yang bermasalah otomatis <strong>tidak dicentang</strong> agar data tidak akurat tidak masuk ke database. Anda dapat memperbaiki baris bermasalah langsung lewat tombol <strong>Edit / Perbaiki</strong> pada tabel di bawah, atau langsung mengimpor <strong>{{ $summary['valid_rows'] ?? 0 }} baris yang sudah sesuai</strong> ke database.
                        @endif
                    </p>
                </div>
            </div>

            <!-- Form Commit Import ke Database -->
            <form id="commitImportForm" action="{{ route('super.container_movement_commit') }}" method="POST" class="flex-shrink-0 d-flex flex-wrap align-items-center gap-2">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="default_movement" value="{{ $defaultMovement }}">
                <input type="hidden" name="redirect_route" value="{{ $redirectRoute }}">
                <input type="hidden" name="duplicate_handling" id="commit_duplicate_handling" value="{{ $duplicateHandling }}">
                <input type="hidden" name="validation_mode" value="skip_invalid">
                <input type="hidden" name="selected_rows_json" id="selected_rows_json" value="[]">
                <input type="hidden" name="edited_rows_json" id="edited_rows_json" value="{}">

                <button type="submit" id="btnTopCommitImport" onclick="return prepareCommitSubmission()" class="d-inline-flex align-items-center gap-2 px-3 py-3 rounded-3 fs-xs fw-bold text-white bg-success shadow-sm cursor-pointer">
                    <i class="fa-solid fa-database"></i>
                    <span id="btnTopCommitText">Import ke Database ({{ $summary['valid_rows'] ?? 0 }} Baris Sesuai)</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- 4. FILTER BAR & TABEL DETAIL PENGECEKAN BARIS DEMI BARIS -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <!-- Toolbar Filter -->
        <div class="p-3 p-sm-4 border-bottom border-secondary-subtle bg-body-tertiary bs-stack-3">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                <!-- Filter Pills Status -->
                <div class="d-flex flex-wrap align-items-center gap-2" id="checkStatusTabs">
                    <button type="button" data-status="all" onclick="setCheckFilterStatus('all')" class="chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white shadow-sm cursor-pointer">
                        Semua Baris (<span id="tab_cnt_all">{{ count($allCheckedRows) }}</span>)
                    </button>
                    <button type="button" data-status="valid" onclick="setCheckFilterStatus('valid')" class="chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body text-success border border-success-subtle cursor-pointer">
                        <i class="fa-solid fa-check me-1"></i>Data Sesuai (<span id="tab_cnt_valid">{{ $summary['valid_rows'] ?? 0 }}</span>)
                    </button>
                    <button type="button" data-status="invalid" onclick="setCheckFilterStatus('invalid')" class="chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body text-danger border border-danger-subtle cursor-pointer">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Bermasalah (<span id="tab_cnt_invalid">{{ $summary['invalid_rows'] ?? 0 }}</span>)
                    </button>
                    <button type="button" data-status="DELIVERY_WITHOUT_RECEIVING" onclick="setCheckFilterStatus('DELIVERY_WITHOUT_RECEIVING')" class="chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body text-body-secondary border border-secondary-subtle cursor-pointer">
                        Delivery Tanpa Receiving (<span id="tab_cnt_no_rec">{{ $counts['delivery_without_receiving'] ?? 0 }}</span>)
                    </button>
                    <button type="button" data-status="RECEIVING_AFTER_DELIVERY" onclick="setCheckFilterStatus('RECEIVING_AFTER_DELIVERY')" class="chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body text-body-secondary border border-secondary-subtle cursor-pointer">
                        Receiving &gt; Tgl Delivery (<span id="tab_cnt_rec_after">{{ $counts['receiving_after_delivery'] ?? 0 }}</span>)
                    </button>
                    <button type="button" data-status="PREFIX_MISMATCH" onclick="setCheckFilterStatus('PREFIX_MISMATCH')" class="chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body text-body-secondary border border-secondary-subtle cursor-pointer">
                        Prefix / Size Tidak Sama (<span id="tab_cnt_prefix">{{ $totalPrefixAndAttrIssues }}</span>)
                    </button>
                </div>

                <!-- Search & Filter Gerakan -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="filterMovementType" onchange="renderCheckedTable()" class="rounded-3 border border-secondary-subtle bg-body px-3 py-2 fs-xs fw-semibold text-body-secondary">
                        <option value="all">Semua Gerakan (Rec &amp; Del)</option>
                        <option value="Receiving">Hanya Receiving (Gate-In)</option>
                        <option value="Delivery">Hanya Delivery (Gate-Out)</option>
                    </select>

                    <div class="position-relative min-w-[240px]">
                        <i class="fa-solid fa-magnifying-glass text-body-secondary fs-xs position-absolute left-3 top-1/2"></i>
                        <input autocomplete="off" type="text" id="searchCheckInput" oninput="renderCheckedTable()" placeholder="Cari kontainer, prefix, seri, customer..." class="w-100 ps-3 pe-3 py-2 rounded-3 border border-secondary-subtle bg-body fs-xs text-body">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data Hasil Pengecekan -->
        <div class="position-relative">
        <div id="recheckLoadingOverlay" class="d-none position-absolute inset-0 z-20 bg-body backdrop-blur-[1px] d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-primary-subtle shadow fs-xs fw-bold text-indigo">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <span>Memeriksa ulang data batch secara realtime...</span>
            </div>
        </div>
        <div class="table-responsive max-h-[65vh]">
            <table class="w-100 text-start border-collapse fs-xs text-nowrap">
                <thead class="bg-dark text-white sticky-top top-0 z-10 fs-2xs text-uppercase">
                    <tr>
                        <th class="py-3 px-3 text-center w-10">
                            <input type="checkbox" id="chkSelectAllValid" checked onchange="toggleSelectAllValid(this.checked)" class="border rounded-2 border-secondary-subtle text-success cursor-pointer" title="Pilih Semua Baris yang Sesuai">
                        </th>
                        <th class="py-3 px-3">Baris</th>
                        <th class="py-3 px-3">Status Hasil Pengecekan</th>
                        <th class="py-3 px-3">No. Kontainer (Prefix &amp; Seri)</th>
                        <th class="py-3 px-3">Gerakan</th>
                        <th class="py-3 px-3">Tanggal &amp; Jam</th>
                        <th class="py-3 px-3">Referensi Pasangan (Rec &harr; Del)</th>
                        <th class="py-3 px-3">Size / Status</th>
                        <th class="py-3 px-3">Customer / Pelayaran</th>
                        <th class="py-3 px-3">RO / D/O &amp; Lokasi</th>
                        <th class="py-3 px-3 text-center">Aksi Koreksi</th>
                    </tr>
                </thead>
                <tbody id="checkedRowsTbody" class="bs-divide-y bg-body">
                </tbody>
            </table>
        </div>
        </div>
    </div>

    <!-- STICKY BOTTOM ACTION BAR: KLIK IMPORT KE DATABASE -->
    <div class="sticky-top bottom-0 z-30 bg-body backdrop-blur-md border border-secondary-subtle rounded-4 shadow-lg px-3 px-sm-4 py-3 !mb-0">
        <div class="w-100 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 fs-xs">
                <span class="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                    <i class="fa-solid fa-check-double"></i>
                </span>
                <div>
                    <div class="fw-bold text-body">
                        Siap Diimpor ke Database: <span id="stickySelectedCount" class="text-success fw-bold">{{ $summary['valid_rows'] ?? 0 }}</span> Baris Data Sesuai
                    </div>
                    <div class="fs-2xs text-body-secondary">
                        Pastikan data yang dicek sudah sesuai. Baris yang tidak dicentang atau masih bermasalah tidak akan diimpor.
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-end flex-shrink-0">
                <a href="{{ $backUrl }}" class="px-3 py-2 rounded-3 fs-xs fw-bold text-body-secondary bg-body-tertiary">
                    Batal
                </a>
                <button type="button" id="btnBottomCommitImport" onclick="triggerCommitFormSubmit()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white bg-success shadow cursor-pointer">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span id="btnBottomCommitText">Import ke Database ({{ $summary['valid_rows'] ?? 0 }} Baris)</span>
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

@if($hasBatch)
<!-- MODAL EDIT / KOREKSI BARIS LANGSUNG DI HALAMAN PENGECEKAN -->
<div id="editCheckRowModal" class="d-none position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center" onclick="if(event.target === this) closeEditCheckRowModal()">
    <div class="bg-body rounded-4 max-w-lg w-100 shadow-lg border border-secondary-subtle overflow-hidden">
        <div class="px-3 py-3 bg-dark text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-indigo"></i>
                <h3 class="fw-bold fs-sm">Koreksi Data Baris Excel #<span id="editModalRowIdx"></span></h3>
            </div>
            <button type="button" onclick="closeEditCheckRowModal()" class="text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-3 bs-stack-3 fs-xs">
            <input type="hidden" id="editRowIndexInput">
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Nomor Kontainer (Prefix + Seri)</label>
                    <input type="text" id="editContainerNumber" class="w-100 rounded-3 border border-secondary-subtle px-3 py-2 font-monospace fw-bold text-uppercase text-body" placeholder="Contoh: MRSU1234567">
                </div>
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Jenis Gerakan</label>
                    <select id="editMovementType" class="w-100 rounded-3 border border-secondary-subtle px-3 py-2 fw-semibold text-body">
                        <option value="Receiving">Receiving (Gate-In)</option>
                        <option value="Delivery">Delivery (Gate-Out)</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Tanggal Transaksi (YYYY-MM-DD)</label>
                    <input type="date" id="editTanggal" class="w-100 rounded-3 border border-secondary-subtle px-3 py-2 fw-semibold text-body">
                </div>
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Jam In/Out (Sesuai Data Excel)</label>
                    <input type="text" id="editJamInOut" class="w-100 rounded-3 border border-secondary-subtle px-3 py-2 fw-semibold text-body" placeholder="Contoh: 2:42:00 PM">
                </div>
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Ukuran (Size)</label>
                    <select id="editSize" class="w-100 rounded-3 border border-secondary-subtle px-3 py-2 fw-semibold text-body">
                        <option value="20ft">20ft</option>
                        <option value="20ft HC">20ft HC</option>
                        <option value="21ft">21ft</option>
                        <option value="21ft HC">21ft HC</option>
                        <option value="40ft">40ft</option>
                        <option value="40ft HC">40ft HC</option>
                        <option value="45ft HC">45ft HC</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fw-bold text-body-secondary mb-1">Customer / Shipping Line</label>
                    <input type="text" id="editCustomer" class="w-100 rounded-3 border border-secondary-subtle px-3 py-2 fw-semibold text-body">
                </div>
            </div>
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeEditCheckRowModal()" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-bold cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="saveInlineRowCorrection()" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold cursor-pointer">
                    <i class="fa-solid fa-check me-1"></i>Simpan Koreksi &amp; Validasi Ulang
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@if($hasBatch)
<script>
    let allCheckedData = @json($allCheckedRows);
    const selectedRowSet = new Set();
    const editedRowsMap = {};
    let currentFilterStatus = 'all';
    let currentDuplicateHandling = @json($duplicateHandling);
    let recheckInFlight = null;
    const CHECK_ANALYZE_URL = @json(route('super.container_movement_check_analyze'));
    const CHECK_CSRF_TOKEN = @json(csrf_token());

    // ==========================================================
    // REALTIME ENGINE: Analisis ulang via fetch POST (tanpa GET / reload)
    // ==========================================================
    function setRecheckLoading(isLoading) {
        document.getElementById('recheckLoadingOverlay')?.classList.toggle('d-none', !isLoading);
        const icon = document.getElementById('recheckIcon');
        if (icon) icon.classList.toggle('fa-spin', isLoading);
        document.querySelectorAll('.dup-switch-btn, #btnRecheckRealtime').forEach(b => b.disabled = isLoading);
    }

    function paintDuplicateSwitcher(mode) {
        document.querySelectorAll('.dup-switch-btn').forEach(btn => {
            const active = btn.getAttribute('data-dup') === mode;
            btn.className = 'dup-switch-btn px-3 py-2 rounded-3 fs-xs fw-bold cursor-pointer ' +
                (active ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary');
        });
        const badge = document.getElementById('metaDupBadgeText');
        if (badge) badge.innerText = 'Mode Duplikat: ' + (mode === 'filter_double' ? 'Filter Data Double (Unik)' : 'Sesuai Data Real Excel');
        const hidden = document.getElementById('commit_duplicate_handling');
        if (hidden) hidden.value = mode;
        const reuploadSelect = document.querySelector('#reuploadBox select[name="duplicate_handling"]');
        if (reuploadSelect) reuploadSelect.value = mode;
    }

    function switchDuplicateHandling(mode) {
        if (mode === currentDuplicateHandling) return;
        const previous = currentDuplicateHandling;
        currentDuplicateHandling = mode;
        paintDuplicateSwitcher(mode);
        runServerRecheck().then(ok => {
            if (!ok) {
                currentDuplicateHandling = previous;
                paintDuplicateSwitcher(previous);
            }
        });
    }

    async function runServerRecheck() {
        if (recheckInFlight) recheckInFlight.abort();
        const controller = new AbortController();
        recheckInFlight = controller;
        setRecheckLoading(true);

        try {
            const res = await fetch(CHECK_ANALYZE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CHECK_CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    duplicate_handling: currentDuplicateHandling,
                    edited_rows: editedRowsMap
                }),
                signal: controller.signal
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success) {
                throw new Error(data.message || `Gagal memeriksa ulang data (HTTP ${res.status}).`);
            }
            applyAnalysisToUI(data);
            return true;
        } catch (err) {
            if (err.name === 'AbortError') return false;
            alert(err.message || 'Gagal memeriksa ulang data batch.');
            return false;
        } finally {
            if (recheckInFlight === controller) {
                recheckInFlight = null;
                setRecheckLoading(false);
            }
        }
    }

    function setKpiNumber(id, value, activeCls) {
        const el = document.getElementById(id);
        if (!el) return;
        el.innerText = value;
        el.classList.remove('text-danger', 'text-warning', 'text-indigo', 'text-body');
        el.classList.add(value > 0 ? activeCls : 'text-body');
    }

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.innerText = value;
    }

    function applyAnalysisToUI(data) {
        const summary = data.summary || {};
        const counts = summary.counts || {};
        const prefixIssues = (counts.prefix_mismatch || 0) + (counts.invalid_prefix || 0) + (counts.attribute_mismatch || 0);
        const validRows = summary.valid_rows || 0;
        const invalidRows = summary.invalid_rows || 0;

        allCheckedData = Array.isArray(data.all_checked_rows) ? data.all_checked_rows : [];

        // Reset pilihan: centang otomatis semua baris yang valid
        selectedRowSet.clear();
        allCheckedData.forEach(r => { if (r.is_valid) selectedRowSet.add(r.row_index); });
        const selectAll = document.getElementById('chkSelectAllValid');
        if (selectAll) selectAll.checked = true;

        // KPI Cards
        setText('kpi_chk_total', summary.total_rows || 0);
        setText('kpi_chk_total_rec', `${summary.total_receiving || 0} Rec`);
        setText('kpi_chk_total_del', `${summary.total_delivery || 0} Del`);
        setText('kpi_chk_valid', validRows);
        setText('kpi_chk_valid_rec', summary.valid_receiving || 0);
        setText('kpi_chk_valid_del', summary.valid_delivery || 0);
        setKpiNumber('kpi_chk_del_no_rec', counts.delivery_without_receiving || 0, 'text-danger');
        setKpiNumber('kpi_chk_rec_after_del', counts.receiving_after_delivery || 0, 'text-warning');
        setKpiNumber('kpi_chk_prefix_err', prefixIssues, 'text-indigo');

        // Tab counters
        setText('tab_cnt_all', allCheckedData.length);
        setText('tab_cnt_valid', validRows);
        setText('tab_cnt_invalid', invalidRows);
        setText('tab_cnt_no_rec', counts.delivery_without_receiving || 0);
        setText('tab_cnt_rec_after', counts.receiving_after_delivery || 0);
        setText('tab_cnt_prefix', prefixIssues);

        // Banner status
        const banner = document.getElementById('mainStatusBanner');
        const icon = document.getElementById('mainStatusIcon');
        const allOk = invalidRows === 0;
        if (banner) {
            banner.className = 'rounded-4 border p-3 shadow-sm ' +
                (allOk ? 'border surface-soft-emerald border-success-subtle text-success' : 'border surface-soft-amber border-warning-subtle text-warning');
        }
        if (icon) {
            icon.className = 'w-11 h-11 rounded-4 d-flex align-items-center justify-content-center fs-5 flex-shrink-0' +
                (allOk ? 'bg-success text-white' : 'btn-amber text-white');
            icon.innerHTML = `<i class="fa-solid ${allOk ? 'fa-shield-heart' : 'fa-triangle-exclamation'}"></i>`;
        }
        const title = document.getElementById('mainStatusTitle');
        if (title) {
            title.innerHTML = allOk
                ? 'Seluruh Data Batch Excel Telah Dicek &amp; 100% Sesuai!'
                : `Hasil Pengecekan: ${validRows} Baris Sesuai &amp; ${invalidRows} Baris Bermasalah`;
        }
        const desc = document.getElementById('mainStatusDesc');
        if (desc) {
            desc.innerHTML = allOk
                ? 'Tidak ditemukan Delivery tanpa Receiving, tidak ada tanggal Receiving setelah tanggal Delivery, dan seluruh prefix kontainer antara Receiving &amp; Delivery sudah akurat. Silakan klik tombol <strong>Import ke Database</strong> di samping untuk menyimpan transaksi.'
                : `Baris yang bermasalah otomatis <strong>tidak dicentang</strong> agar data tidak akurat tidak masuk ke database. Anda dapat memperbaiki baris bermasalah langsung lewat tombol <strong>Edit / Perbaiki</strong> pada tabel di bawah, atau langsung mengimpor <strong>${validRows} baris yang sudah sesuai</strong> ke database.`;
        }

        if (data.duplicate_handling) {
            currentDuplicateHandling = data.duplicate_handling;
            paintDuplicateSwitcher(data.duplicate_handling);
        }
        if (data.checked_at) setText('lastCheckedTime', data.checked_at);

        renderCheckedTable();
        updateCommitButtonCounters();
    }

    // Inisialisasi: centang otomatis semua baris yang valid
    allCheckedData.forEach(r => {
        if (r.is_valid) {
            selectedRowSet.add(r.row_index);
        }
    });

    function escapeHtmlCheck(str) {
        return String(str ?? '').replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
        });
    }

    function setCheckFilterStatus(status) {
        currentFilterStatus = status;
        document.querySelectorAll('.chk-tab-btn').forEach(btn => {
            if (btn.getAttribute('data-status') === status) {
                btn.className = 'chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold btn-indigo text-white shadow-sm cursor-pointer';
            } else {
                btn.className = 'chk-tab-btn px-3 py-2 rounded-3 fs-xs fw-bold bg-body text-body-secondary border border-secondary-subtle cursor-pointer';
            }
        });
        renderCheckedTable();
    }

    function toggleRowSelection(rowIndex, isChecked) {
        if (isChecked) {
            selectedRowSet.add(rowIndex);
        } else {
            selectedRowSet.delete(rowIndex);
        }
        updateCommitButtonCounters();
    }

    function toggleSelectAllValid(isChecked) {
        allCheckedData.forEach(r => {
            if (r.is_valid) {
                if (isChecked) selectedRowSet.add(r.row_index);
                else selectedRowSet.delete(r.row_index);
            }
        });
        renderCheckedTable();
        updateCommitButtonCounters();
    }

    function updateCommitButtonCounters() {
        const count = selectedRowSet.size;
        const stickyEl = document.getElementById('stickySelectedCount');
        const topBtn = document.getElementById('btnTopCommitImport');
        const topTxt = document.getElementById('btnTopCommitText');
        const botBtn = document.getElementById('btnBottomCommitImport');
        const botTxt = document.getElementById('btnBottomCommitText');

        if (stickyEl) stickyEl.innerText = count;
        if (topTxt) topTxt.innerText = `Import ke Database (${count} Baris Sesuai)`;
        if (botTxt) botTxt.innerText = `Import ke Database (${count} Baris)`;

        const disabled = count === 0;
        if (topBtn) {
            topBtn.disabled = disabled;
            topBtn.className = disabled
                ? 'd-inline-flex align-items-center gap-2 px-3 py-3 rounded-3 fs-xs fw-bold text-body-secondary bg-body-secondary disabled'
                : 'd-inline-flex align-items-center gap-2 px-3 py-3 rounded-3 fs-xs fw-bold text-white bg-success shadow-sm cursor-pointer';
        }
        if (botBtn) {
            botBtn.disabled = disabled;
            botBtn.className = disabled
                ? 'd-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-body-secondary bg-body-secondary disabled'
                : 'd-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-bold text-white bg-success shadow cursor-pointer';
        }
    }

    function renderCheckedTable() {
        const tbody = document.getElementById('checkedRowsTbody');
        if (!tbody) return;

        const moveFilter = document.getElementById('filterMovementType')?.value || 'all';
        const q = (document.getElementById('searchCheckInput')?.value || '').trim().toLowerCase();

        const filtered = allCheckedData.filter(item => {
            if (currentFilterStatus === 'valid' && !item.is_valid) return false;
            if (currentFilterStatus === 'invalid' && item.is_valid) return false;
            if (currentFilterStatus === 'DELIVERY_WITHOUT_RECEIVING' && !(item.error_codes || []).includes('DELIVERY_WITHOUT_RECEIVING')) return false;
            if (currentFilterStatus === 'RECEIVING_AFTER_DELIVERY' && !(item.error_codes || []).includes('RECEIVING_AFTER_DELIVERY')) return false;
            if (currentFilterStatus === 'PREFIX_MISMATCH') {
                const codes = item.error_codes || [];
                if (!codes.includes('PREFIX_MISMATCH_REC_DEL') && !codes.includes('INVALID_CONTAINER_PREFIX') && !codes.includes('ATTRIBUTE_MISMATCH_REC_DEL')) {
                    return false;
                }
            }

            if (moveFilter !== 'all' && item.movement_type !== moveFilter) return false;

            if (q) {
                const hay = `${item.row_index} ${item.container_number} ${item.prefix} ${item.serial} ${item.customer} ${item.shipping_line} ${item.ro_number} ${item.do_number} ${item.tanggal} ${item.partner_status}`.toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        if (filtered.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="11" class="py-3 text-center text-body-secondary fs-xs">
                        Tidak ada baris data yang cocok dengan filter pengecekan saat ini.
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        filtered.forEach(item => {
            const isChecked = selectedRowSet.has(item.row_index);
            const isEdited = Boolean(editedRowsMap[item.row_index]);

            let statusHtml = '';
            if (item.is_valid) {
                statusHtml = `
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                        <i class="fa-solid fa-circle-check text-success"></i>
                        <span>SESUAI / SIAP IMPORT</span>
                    </span>
                    ${isEdited ? '<div class="mt-1"><span class="px-2 py-1 rounded-2 surface-soft-indigo text-indigo fw-bold fs-2xs">Telah Dikoreksi</span></div>' : ''}
                `;
            } else {
                const errBadges = (item.errors || []).map(err => {
                    let cls = 'border surface-soft-rose text-danger border-danger-subtle';
                    if (err.code === 'RECEIVING_AFTER_DELIVERY') cls = 'border surface-soft-amber text-warning border-warning-subtle';
                    else if (err.code === 'PREFIX_MISMATCH_REC_DEL' || err.code === 'INVALID_CONTAINER_PREFIX' || err.code === 'ATTRIBUTE_MISMATCH_REC_DEL') cls = 'border surface-soft-indigo text-indigo border-primary-subtle';
                    return `
                        <div class="mb-2 last:mb-0">
                            <span class="d-inline-block px-2 py-1 rounded-2 fs-2xs fw-bold border ${cls}">${escapeHtmlCheck(err.label)}</span>
                            <div class="fs-2xs text-body-secondary mt-1 lh-sm">${escapeHtmlCheck(err.message)}</div>
                        </div>
                    `;
                }).join('');
                statusHtml = errBadges;
            }

            const moveBadge = item.movement_type === 'Delivery'
                ? '<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 surface-soft-amber text-warning border border-warning-subtle fw-bold fs-2xs"><i class="fa-solid fa-truck-arrow-right"></i>DELIVERY</span>'
                : '<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 surface-soft-cyan text-primary border border-info-subtle fw-bold fs-2xs"><i class="fa-solid fa-truck-ramp-box"></i>RECEIVING</span>';

            const partnerCls = item.partner_status.includes('TIDAK ADA') || item.partner_status.includes('TIDak ADA')
                ? 'border text-danger surface-soft-rose border-danger-subtle fw-bold'
                : 'border text-body-secondary bg-body-tertiary border-secondary-subtle';

            html += `
                <tr class="${item.is_valid ? 'bs-noop' : 'bg-rose-50/25 align-top">
                    <td class="py-3 px-3 text-center">
                        <input type="checkbox"
                               ${isChecked ? 'checked' : ''}
                               ${!item.is_valid ? 'disabled' : ''}
                               onchange="toggleRowSelection(${item.row_index}, this.checked)"
                               class="border rounded-2 border-secondary-subtle ${item.is_valid ? 'text-success cursor-pointer' : 'text-light disabled'}">
                    </td>
                    <td class="py-3 px-3 fw-bold text-body text-nowrap">#${item.row_index}</td>
                    <td class="py-3 px-3 min-w-[260px] max-w-md">${statusHtml}</td>
                    <td class="py-3 px-3 text-nowrap">
                        <div class="font-monospace fw-bold fs-sm text-body">${escapeHtmlCheck(item.container_number)}</div>
                        <div class="d-flex align-items-center gap-1 mt-1 fs-2xs">
                            <span class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary fw-bold border border-secondary-subtle">Prefix: ${escapeHtmlCheck(item.prefix || '-')}</span>
                            <span class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary font-monospace border border-secondary-subtle">Seri: ${escapeHtmlCheck(item.serial || '-')}</span>
                        </div>
                    </td>
                    <td class="py-3 px-3 text-nowrap">${moveBadge}</td>
                    <td class="py-3 px-3 text-nowrap">
                        <div class="fw-bold text-body">${escapeHtmlCheck(item.tanggal)}</div>
                        <div class="fs-2xs text-body-secondary">${escapeHtmlCheck(item.jam_in_out)} &bull; ${escapeHtmlCheck(item.shift)}</div>
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        <span class="d-inline-block px-2 py-1 rounded-3 border fs-2xs ${partnerCls}">
                            ${escapeHtmlCheck(item.partner_status)}
                        </span>
                    </td>
                    <td class="py-3 px-3 text-nowrap">
                        <div class="fw-bold text-body">${escapeHtmlCheck(item.size)}</div>
                        <div class="fs-2xs text-body-secondary">${escapeHtmlCheck(item.status)} &bull; ${escapeHtmlCheck(item.tonase)}</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="fw-bold text-body">${escapeHtmlCheck(item.customer)}</div>
                        <div class="fs-2xs text-body-secondary">${escapeHtmlCheck(item.vessel)}</div>
                    </td>
                    <td class="py-3 px-3 text-nowrap fs-2xs">
                        <div><strong>RO:</strong> ${escapeHtmlCheck(item.ro_number)}</div>
                        <div><strong>DO:</strong> ${escapeHtmlCheck(item.do_number)}</div>
                        <div class="text-body-secondary">${escapeHtmlCheck(item.lokasi)}</div>
                    </td>
                    <td class="py-3 px-3 text-center text-nowrap">
                        <button type="button" onclick="openEditCheckRowModal(${item.row_index})" class="d-inline-flex align-items-center gap-1 px-2 py-2 rounded-3 fs-2xs fw-bold text-indigo surface-soft-indigo border border-primary-subtle cursor-pointer">
                            <i class="fa-solid fa-pen"></i>
                            <span>Perbaiki</span>
                        </button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    }

    function openEditCheckRowModal(rowIndex) {
        const item = allCheckedData.find(r => r.row_index === rowIndex);
        if (!item) return;

        document.getElementById('editModalRowIdx').innerText = rowIndex;
        document.getElementById('editRowIndexInput').value = rowIndex;
        document.getElementById('editContainerNumber').value = item.container_number || '';
        document.getElementById('editMovementType').value = item.movement_type || 'Receiving';
        document.getElementById('editTanggal').value = item.tanggal || '';
        document.getElementById('editJamInOut').value = item.jam_in_out || '';
        document.getElementById('editSize').value = item.size || '20ft';
        document.getElementById('editCustomer').value = item.customer !== '-' ? item.customer : '';

        document.getElementById('editCheckRowModal')?.classList.remove('d-none');
    }

    function closeEditCheckRowModal() {
        document.getElementById('editCheckRowModal')?.classList.add('d-none');
    }

    function saveInlineRowCorrection() {
        const rowIndex = parseInt(document.getElementById('editRowIndexInput').value, 10);
        const item = allCheckedData.find(r => r.row_index === rowIndex);
        if (!item) return;

        const newCont = (document.getElementById('editContainerNumber').value || '').toUpperCase().replace(/[^A-Z0-9\-]/g, '');
        const newMove = document.getElementById('editMovementType').value || 'Receiving';
        const newTgl = (document.getElementById('editTanggal').value || '').trim();
        const newJam = (document.getElementById('editJamInOut').value || '').trim();
        const newSize = document.getElementById('editSize').value || '20ft';
        const newCust = (document.getElementById('editCustomer').value || '').trim();

        const clean = newCont.replace(/[^A-Z0-9]/g, '');
        const prefixMatch = clean.match(/^([A-Z]+)/);
        const serialMatch = clean.match(/(\d{4,10})/);

        item.container_number = newCont;
        item.prefix = prefixMatch ? prefixMatch[1] : '';
        item.serial = serialMatch ? serialMatch[1] : '';
        item.movement_type = newMove;
        item.is_delivery = (newMove === 'Delivery');
        item.tanggal = newTgl;
        item.jam_in_out = newJam ? newJam.replace(/\s*WIB$/i, '').trim() : item.jam_in_out;
        item.size = newSize;
        if (newCust) item.customer = newCust.toUpperCase();

        editedRowsMap[rowIndex] = {
            container_number: item.container_number,
            movement_type: item.movement_type,
            tanggal: item.tanggal,
            jam_in_out: item.jam_in_out,
            size: item.size,
            customer: item.customer
        };

        // Validasi ulang realtime ke server (cek database + seluruh batch); fallback ke cek client-side jika gagal
        closeEditCheckRowModal();
        runServerRecheck().then(ok => {
            if (!ok) recheckAllRowsClientSide();
        });
    }

    function parseExcelTimeToComparable24h(jamStr, shiftStr) {
        const raw = String(jamStr || '').trim();
        const shift = String(shiftStr || '').trim();
        const m = raw.match(/(\d{1,2})[:\.](\d{1,2})(?:[:\.](\d{1,2}))?/);
        if (!m) return '00:00:00';
        let h = parseInt(m[1], 10);
        const mi = Math.min(59, Math.max(0, parseInt(m[2], 10)));
        const s = m[3] !== undefined ? Math.min(59, Math.max(0, parseInt(m[3], 10))) : 0;

        const mm = raw.match(/(?<![A-Za-z])([AaPp])\.?\s*[Mm]\.?(?![A-Za-z])/);
        const meridiem = mm ? mm[1].toUpperCase() : '';
        if (meridiem === 'P' && h < 12) h += 12;
        else if (meridiem === 'A' && h === 12) h = 0;

        if (shift && h < 12) {
            if (/(08[\.:]00\s*-\s*16[\.:]00|\bshift\s*(?:1|i)\b|^i\s*\()/i.test(shift) && h >= 1 && h <= 4) {
                h += 12;
            } else if (/(16[\.:]00\s*-\s*24[\.:]00|\bshift\s*(?:2|ii)\b|^ii\s*\()/i.test(shift) && h >= 4 && h <= 11) {
                h += 12;
            }
        }
        h = Math.min(23, Math.max(0, h));
        return `${String(h).padStart(2, '0')}:${String(mi).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    function recheckAllRowsClientSide() {
        let validCnt = 0;
        let invalidCnt = 0;
        let validRec = 0;
        let validDel = 0;
        let cntNoRec = 0;
        let cntRecAfter = 0;
        let cntPrefix = 0;

        allCheckedData.forEach(r => {
            const clean = r.container_number.replace(/[^A-Z0-9]/g, '');
            const validFormat = /^[A-Z]{3,4}\d{5,7}$/.test(clean);
            const errs = [];

            if (!r.tanggal || !/^\d{4}-\d{2}-\d{2}$/.test(r.tanggal)) {
                errs.push({ code: 'MISSING_FIELDS', label: 'Tanggal Tidak Valid', message: 'Tanggal wajib berformat YYYY-MM-DD.' });
            }
            if (!validFormat) {
                cntPrefix++;
                errs.push({ code: 'INVALID_CONTAINER_PREFIX', label: 'Format Prefix Kontainer Tidak Akurat', message: `Nomor kontainer [${r.container_number}] wajib 3-4 huruf prefix + 5-7 digit seri.` });
            }

            // Cek kecocokan prefix dengan nomor seri yang sama di batch
            if (r.serial && r.serial.length >= 5) {
                const oppInBatch = allCheckedData.filter(other => other.row_index !== r.row_index && other.serial === r.serial && other.is_delivery !== r.is_delivery);
                oppInBatch.forEach(partner => {
                    if (partner.prefix && partner.prefix !== r.prefix) {
                        cntPrefix++;
                        errs.push({
                            code: 'PREFIX_MISMATCH_REC_DEL',
                            label: 'Prefix Receiving & Delivery Tidak Sama',
                            message: `Prefix [${r.prefix}] berbeda dengan baris #${partner.row_index} (${partner.container_number}, Prefix: ${partner.prefix}).`
                        });
                    }
                    const baseSizeR = (String(r.size || '').match(/(\d{2})/) || [null, String(r.size || '').toLowerCase().trim()])[1];
                    const baseSizeP = (String(partner.size || '').match(/(\d{2})/) || [null, String(partner.size || '').toLowerCase().trim()])[1];
                    if (partner.size && r.size && baseSizeP !== baseSizeR) {
                        cntPrefix++;
                        errs.push({
                            code: 'ATTRIBUTE_MISMATCH_REC_DEL',
                            label: 'Ukuran (Size) Receiving & Delivery Berbeda',
                            message: `Ukuran [${r.size}] berbeda dengan baris #${partner.row_index} (${partner.size}).`
                        });
                    }
                });
            }

            const sameCleanRecs = allCheckedData.filter(other => other.container_number.replace(/[^A-Z0-9]/g, '') === clean && !other.is_delivery);
            const sameCleanDels = allCheckedData.filter(other => other.container_number.replace(/[^A-Z0-9]/g, '') === clean && other.is_delivery);

            if (r.is_delivery) {
                const hasDbRec = r.partner_status && r.partner_status.includes('Database');
                if (sameCleanRecs.length === 0 && !hasDbRec) {
                    cntNoRec++;
                    errs.push({
                        code: 'DELIVERY_WITHOUT_RECEIVING',
                        label: 'Delivery Tanpa Data Receiving',
                        message: `Kontainer [${r.container_number}] tidak memiliki data Receiving di file Excel maupun Database.`
                    });
                } else if (sameCleanRecs.length > 0) {
                    const firstRec = sameCleanRecs[0];
                    r.partner_status = `Receiving: ${firstRec.tanggal} ${firstRec.jam_in_out} (Excel Baris #${firstRec.row_index})`;
                    const delDt = `${r.tanggal} ${parseExcelTimeToComparable24h(r.jam_in_out, r.shift)}`;
                    const hasPriorRec = sameCleanRecs.some(rec => `${rec.tanggal} ${parseExcelTimeToComparable24h(rec.jam_in_out, rec.shift)}` <= delDt);
                    if (!hasPriorRec && !hasDbRec) {
                        cntRecAfter++;
                        errs.push({
                            code: 'RECEIVING_AFTER_DELIVERY',
                            label: 'Receiving Setelah Tanggal Delivery',
                            message: `Tanggal/Waktu Delivery [${r.tanggal} ${r.jam_in_out}] lebih awal daripada Tanggal/Waktu Receiving [${firstRec.tanggal} ${firstRec.jam_in_out} (Baris ${firstRec.row_index})]. Kontainer tidak boleh Delivery sebelum Receiving.`
                        });
                    }
                }
            } else {
                if (sameCleanDels.length > 0) {
                    const firstDel = sameCleanDels[0];
                    r.partner_status = `Delivery: ${firstDel.tanggal} ${firstDel.jam_in_out} (Excel Baris #${firstDel.row_index})`;
                    const recDt = `${r.tanggal} ${parseExcelTimeToComparable24h(r.jam_in_out, r.shift)}`;
                    const earlierInvalidDel = sameCleanDels.some(del => `${del.tanggal} ${parseExcelTimeToComparable24h(del.jam_in_out, del.shift)}` < recDt);
                    if (earlierInvalidDel) {
                        cntRecAfter++;
                        errs.push({
                            code: 'RECEIVING_AFTER_DELIVERY',
                            label: 'Receiving Setelah Tanggal Delivery',
                            message: `Tanggal/Waktu Receiving [${r.tanggal} ${r.jam_in_out}] tercatat SETELAH Tanggal/Waktu Delivery [${firstDel.tanggal} ${firstDel.jam_in_out} (Baris ${firstDel.row_index})].`
                        });
                    }
                }
            }

            r.errors = errs;
            r.error_codes = errs.map(e => e.code);
            r.is_valid = (errs.length === 0);

            if (r.is_valid) {
                validCnt++;
                if (r.is_delivery) validDel++;
                else validRec++;
                selectedRowSet.add(r.row_index);
            } else {
                invalidCnt++;
                selectedRowSet.delete(r.row_index);
            }
        });

        document.getElementById('kpi_chk_valid').innerText = validCnt;
        document.getElementById('kpi_chk_valid_rec').innerText = validRec;
        document.getElementById('kpi_chk_valid_del').innerText = validDel;
        document.getElementById('kpi_chk_del_no_rec').innerText = cntNoRec;
        document.getElementById('kpi_chk_rec_after_del').innerText = cntRecAfter;
        document.getElementById('kpi_chk_prefix_err').innerText = cntPrefix;

        document.getElementById('tab_cnt_valid').innerText = validCnt;
        document.getElementById('tab_cnt_invalid').innerText = invalidCnt;
        document.getElementById('tab_cnt_no_rec').innerText = cntNoRec;
        document.getElementById('tab_cnt_rec_after').innerText = cntRecAfter;
        document.getElementById('tab_cnt_prefix').innerText = cntPrefix;

        renderCheckedTable();
        updateCommitButtonCounters();
    }

    function prepareCommitSubmission() {
        if (selectedRowSet.size === 0) {
            alert('Tidak ada baris valid yang dipilih untuk diimpor ke database.');
            return false;
        }
        document.getElementById('selected_rows_json').value = JSON.stringify(Array.from(selectedRowSet));
        document.getElementById('edited_rows_json').value = JSON.stringify(editedRowsMap);

        const topBtn = document.getElementById('btnTopCommitImport');
        const botBtn = document.getElementById('btnBottomCommitImport');
        if (topBtn) {
            topBtn.disabled = true;
            topBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Menyimpan ke Database...</span>';
        }
        if (botBtn) {
            botBtn.disabled = true;
            botBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Menyimpan ke Database...</span>';
        }
        return true;
    }

    function triggerCommitFormSubmit() {
        const form = document.getElementById('commitImportForm');
        if (!form) return;
        if (prepareCommitSubmission()) {
            form.submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderCheckedTable();
        updateCommitButtonCounters();
    });
</script>
@endif
@endsection

