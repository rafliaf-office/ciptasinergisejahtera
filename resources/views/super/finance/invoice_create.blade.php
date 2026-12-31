@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Breadcrumbs & Top Action Bar -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="fs-3 fw-bold text-body">Buat Faktur Tagihan (Invoice Builder)</h1>
                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border-primary-subtle">
                    Template Resmi PT CSS
                </span>
            </div>
            <p class="fs-sm text-body-secondary mt-1">Lengkapi formulir tagihan di sebelah kiri untuk melihat pratinjau langsung faktur di sebelah kanan.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="loadSampleAssaInvoice()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-indigo surface-soft-indigo border-primary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-wand-magic-sparkles text-indigo"></i>
                <span>Muat Contoh PT ASSA</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.invoices') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border-secondary-subtle rounded-3">
                <i class="fa-solid fa-list text-body-secondary"></i>
                <span>Daftar Invoice</span>
            </button>
        </div>
    </div>

    <!-- Quick Presets Selector Banner -->
    <div class="rounded-4 p-3 text-white shadow d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-9 h-9 rounded-3 btn-indigo text-indigo d-flex align-items-center justify-content-center border-primary-subtle">
                <i class="fa-solid fa-bolt fs-sm"></i>
            </div>
            <div>
                <h4 class="fs-xs fw-bold text-uppercase text-indigo">Preset Cepat Faktur Tagihan</h4>
                <p class="fs-xs text-light">Pilih template berikut untuk mengisi otomatis rincian kerja & ketentuan:</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="loadSampleAssaInvoice()" class="px-3 py-2 rounded-3 fs-xs fw-semibold bg-body text-white border border-white/15 cursor-pointer">
                🏢 Sewa Gudang Outdoor (Besi & Pipa HDPE)
            </button>
            <button type="button" onclick="loadSampleContainerStorage()" class="px-3 py-2 rounded-3 fs-xs fw-semibold bg-body text-white border border-white/15 cursor-pointer">
                📦 Storage Penumpukan Kontainer 40ft & 20ft
            </button>
            <button type="button" onclick="loadSampleLolo()" class="px-3 py-2 rounded-3 fs-xs fw-semibold bg-body text-white border border-white/15 cursor-pointer">
                🏗️ Lift-On / Lift-Off (LoLo) Depo
            </button>
            <button type="button" onclick="resetFormToBlank()" class="px-3 py-2 rounded-3 fs-xs fw-semibold bg-danger text-white text-danger border-danger-subtle cursor-pointer">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset Form
            </button>
        </div>
    </div>

    <!-- Main Builder Grid: Left (Form Controls) & Right (Live Paper Mockup) -->
    <form id="invoiceForm" method="POST" action="{{ route('super.finance.invoice_store') }}" class="d-grid bs-cols-1 bs-xl-cols-12 gap-3 align-items-start">
        @csrf
        <input type="hidden" name="action_type" id="formActionType" value="save">

        <!-- ================================================================= -->
        <!-- LEFT COLUMN (COL-SPAN-7): FORM INPUT BUILDER -->
        <!-- ================================================================= -->
        <div class="bs-xl-col-span-6 bs-stack-4">

            <!-- Card 1: Identitas Dokumen & Pelanggan -->
            <div class="bg-body p-3 p-sm-4 rounded-4 border-secondary-subtle shadow-sm bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="w-7 h-7 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-xs">1</span>
                        <h3 class="fs-sm fw-bold text-body">Informasi Faktur & Ditagihkan Ke</h3>
                    </div>
                    <span class="fs-2xs text-body-secondary">Header Dokumen</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-xs">
                    <!-- Nomor Invoice -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">
                            Nomor Invoice <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-2">
                            <input type="text" name="invoice_number" id="inputInvoiceNumber" value="{{ $nextInvoiceNumber }}" required oninput="updateLivePreview()" placeholder="Contoh: 0003/04/INV/CSS/VII/2026" class="flex-grow-1 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs font-monospace fw-bold text-body">
                            <button type="button" onclick="regenerateNumber()" title="Generate Ulang Format Nomor" class="p-2 text-body-secondary border-secondary-subtle rounded-3">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tanggal Terbit -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">
                            Tanggal Terbit <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="issue_date" id="inputIssueDate" value="{{ $currentDate }}" required onchange="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                    </div>

                    <!-- NPWP Perusahaan CSS -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">NPWP Perusahaan (Penerbit)</label>
                        <input type="text" name="company_npwp" id="inputCompanyNpwp" value="{{ $settings['company_npwp'] ?? '70.202.712.9-609.000' }}" oninput="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs font-monospace text-body">
                    </div>

                    <!-- Kategori Layanan -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Kategori Layanan <span class="text-danger">*</span></label>
                        <select name="invoice_type" id="inputInvoiceType" required onchange="onInvoiceTypeChange()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                            <option value="lolo_storage_container" selected>1. Tagihan LOLO & Storage Box Container</option>
                            <option value="storage_outdoor">2. Tagihan Storage Outdoor (Open Yard)</option>
                            <option value="storage_indoor">3. Tagihan Storage Indoor (Gudang)</option>
                            <option value="all">Paket Terpadu (All-in-One)</option>
                        </select>
                    </div>

                    <!-- Ditagihkan Ke (Customer) -->
                    <div class="bs-sm-col-span-2">
                        <label class="d-block fw-bold text-body-secondary mb-1">
                            Ditagihkan Ke (Nama Customer / Perusahaan) <span class="text-danger">*</span>
                        </label>
                        <div class="d-grid bs-cols-1 bs-sm-cols-12 gap-2">
                            <div class="bs-sm-col-span-5">
                                <select id="customerQuickSelect" onchange="onCustomerSelect(this)" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                                    <option value="">-- Pilih dari Master Customer --</option>
                                    @foreach($customers as $c)
                                    <option value="{{ $c['name'] }}" data-code="{{ $c['code'] }}" data-id="{{ $c['id'] }}" {{ ($selectedCustomer['name'] ?? '') === $c['name'] ? 'selected' : '' }}>
                                        {{ $c['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="bs-sm-col-span-7">
                                <input autocomplete="off" type="text" name="customer_name" id="inputCustomerName" value="{{ $selectedCustomer['name'] ?? 'PT. AMAN SAMUDERA SEJAHTERA ABADI' }}" required oninput="updateLivePreview()" placeholder="Ketik nama pelanggan..." class="w-100 bg-body border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-bold text-body">
                            </div>
                        </div>
                        <input type="hidden" name="customer_code" id="inputCustomerCode" value="{{ $selectedCustomer['code'] ?? 'CUST-ASSA01' }}">
                        <input type="hidden" name="customer_id" id="inputCustomerId" value="{{ $selectedCustomer['id'] ?? 1 }}">
                    </div>

                    <!-- Batas Jatuh Tempo & Termin -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Batas Jatuh Tempo (Due Date)</label>
                        <input type="date" name="due_date" id="inputDueDate" value="{{ $dueDate }}" required onchange="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                    </div>

                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Termin Pembayaran</label>
                        <select name="payment_terms" id="inputPaymentTerms" onchange="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                            <option value="DP 50% & Pelunasan" selected>DP 50% & Pelunasan</option>
                            <option value="Net 30">Net 30 (30 Hari)</option>
                            <option value="Net 14">Net 14 (14 Hari)</option>
                            <option value="Net 7">Net 7 (1 Minggu)</option>
                            <option value="Cash / Tunai di Depo">Cash / Tunai di Depo</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Card 2: Rincian Kerja / Layanan (Interactive Table Items) -->
            <div class="bg-body p-3 p-sm-4 rounded-4 border-secondary-subtle shadow-sm bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="w-7 h-7 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-xs">2</span>
                        <div>
                            <h3 class="fs-sm fw-bold text-body">Rincian Item Kerja / Layanan</h3>
                            <p class="fs-2xs text-body-secondary">Kalkulasi otomatis Qty × Harga Satuan, PPN 11%, dan Total Sesudah PPN</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" onclick="openTariffPickerModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-success surface-soft-emerald border-success-subtle rounded-3 cursor-pointer">
                            <i class="fa-solid fa-tags fs-2xs"></i>
                            <span>Pilih dari Master Tarif</span>
                        </button>
                        <button type="button" onclick="addNewItemRow()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-indigo surface-soft-indigo rounded-3 cursor-pointer">
                            <i class="fa-solid fa-plus fs-2xs"></i>
                            <span>Tambah Baris</span>
                        </button>
                    </div>
                </div>

                <!-- Form Table Container -->
                <div class="bs-stack-3" id="formItemsList">
                    <!-- Default Items will be loaded by JS -->
                </div>

                <!-- Sub-actions Table -->
                <div class="d-flex align-items-center justify-content-between pt-2">
                    <button type="button" onclick="addNewItemRow()" class="fs-xs fw-semibold text-indigo d-flex align-items-center gap-1">
                        <i class="fa-solid fa-circle-plus"></i>
                        <span>Tambah baris kerja lainnya</span>
                    </button>
                    <span class="fs-xs text-body-secondary" id="totalRowsCount">3 Baris Terdaftar</span>
                </div>
            </div>

            <!-- Card 3: Rekening Pembayaran, Ketentuan & Tanda Tangan -->
            <div class="bg-body p-3 p-sm-4 rounded-4 border-secondary-subtle shadow-sm bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="w-7 h-7 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-xs">3</span>
                        <h3 class="fs-sm fw-bold text-body">Instruksi Transfer, Ketentuan & Otorisasi</h3>
                    </div>
                    <span class="fs-2xs text-body-secondary">Footer Dokumen</span>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-xs">
                    <!-- Bank Pilihan -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Bank Tujuan Transfer</label>
                        <select name="bank_name" id="inputBankName" onchange="onBankChange(this)" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                            <option value="Bank BRI" data-acc="0328 - 01 - 001835 - 56 - 1" data-holder="CIPTA SINERGI SEJAHTERA" selected>Bank BRI (0328 - 01 - 001835 - 56 - 1)</option>
                            <option value="Bank BCA" data-acc="829-019-8822" data-holder="PT Cipta Sinergi Sejahtera">Bank BCA (829-019-8822)</option>
                            <option value="Bank Mandiri" data-acc="142-00-9928172-1" data-holder="PT Cipta Sinergi Sejahtera">Bank Mandiri (142-00-9928172-1)</option>
                            <option value="Bank BNI" data-acc="098-765-4321" data-holder="PT Cipta Sinergi Sejahtera">Bank BNI (098-765-4321)</option>
                        </select>
                    </div>

                    <!-- Nomor Rekening -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Nomor Rekening & Atas Nama</label>
                        <input type="text" name="bank_account" id="inputBankAccount" value="{{ $settings['bank_bri_acc'] ?? '0328 - 01 - 001835 - 56 - 1' }}" oninput="updateLivePreview()" placeholder="No. Rekening" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs font-monospace fw-bold text-body">
                        <input type="hidden" name="bank_holder" id="inputBankHolder" value="CIPTA SINERGI SEJAHTERA">
                    </div>

                    <!-- Penandatangan (Direktur) -->
                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Nama Penandatangan</label>
                        <input type="text" name="director_name" id="inputDirectorName" value="{{ $settings['director_name'] ?? 'I KADEK KERTHA LAKSANA' }}" oninput="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-bold text-body">
                    </div>

                    <div>
                        <label class="d-block fw-bold text-body-secondary mb-1">Jabatan Penandatangan</label>
                        <input type="text" name="director_title" id="inputDirectorTitle" value="{{ $settings['director_title'] ?? 'Direktur' }}" oninput="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium text-body">
                    </div>

                    <!-- Ketentuan Tagihan -->
                    <div class="bs-sm-col-span-2">
                        <label class="d-block fw-bold text-body-secondary mb-1">Ketentuan Pembayaran (Syarat & Ketentuan)</label>
                        <textarea name="terms_and_conditions" id="inputTerms" rows="4" oninput="updateLivePreview()" class="w-100 bg-body-tertiary border-secondary-subtle rounded-3 px-3 py-2 fs-xs text-body lh-lg">1 Skema pembayaran dilakukan dengan metode down-payment (DP) sebesar 50%, 1 minggu/7 hari setelah barang tiba di lokasi.
2 Pelunasan pembayaran dilakukan maksimal 1 minggu/7 hari sebelum masa sewa berakhir.
3 Harga belum termasuk pajak sesuai dengan ketentuan yang berlaku, akan ditagihkan disaat pelunasan pembayaran.</textarea>
                    </div>
                </div>
            </div>

            <!-- Card 4: Penyesuaian Pajak, Lain-Lain & Submit Actions -->
            <div class="surface-soft-indigo p-3 p-sm-4 rounded-4 border-primary-subtle shadow-sm bs-stack-3">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3 fs-xs">
                    <div>
                        <label class="d-block fw-semibold text-body-secondary mb-1">Tarif Pajak PPN (%)</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="tax_rate" id="inputTaxRate" value="{{ $settings['ppn_rate'] ?? 11 }}" step="0.1" oninput="calculateAllTotals()" class="w-20 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-bold text-center">
                            <span class="fw-bold text-body-secondary">%</span>
                        </div>
                    </div>

                    <div>
                        <label class="d-block fw-semibold text-body-secondary mb-1">Biaya Lain-Lain (IDR)</label>
                        <input type="number" name="other_fees" id="inputOtherFees" value="0" min="0" oninput="calculateAllTotals()" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-end fw-medium">
                    </div>

                    <div>
                        <label class="d-block fw-semibold text-body-secondary mb-1">Potongan Diskon (IDR)</label>
                        <input type="number" name="discount_amount" id="inputDiscount" value="0" min="0" oninput="calculateAllTotals()" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-end fw-medium">
                    </div>
                </div>

                <!-- Summary Totals Calculation -->
                <div class="bg-body p-3 rounded-3 border-primary-subtle bs-stack-2 fs-xs">
                    <div class="d-flex justify-content-between text-body-secondary">
                        <span>Jumlah Total Sebelum PPN:</span>
                        <span id="calcSubtotal" class="fw-bold text-body">Rp 12.144.000</span>
                    </div>
                    <div class="d-flex justify-content-between text-body-secondary">
                        <span>Jumlah PPN (<span id="calcTaxRateLabel">11</span>%):</span>
                        <span id="calcTaxAmount" class="fw-bold text-body">Rp 1.335.840</span>
                    </div>
                    <div class="d-flex justify-content-between text-body-secondary">
                        <span>Jumlah Total Setelah PPN:</span>
                        <span id="calcTotalAfterTax" class="fw-bold text-body">Rp 13.479.840</span>
                    </div>
                    <div class="d-flex justify-content-between text-body-secondary">
                        <span>Lain-Lain:</span>
                        <span id="calcOtherFees" class="fw-medium text-body-secondary">-</span>
                    </div>
                    <div class="d-flex justify-content-between fs-6 fw-bold text-indigo pt-2 border-top border-secondary-subtle">
                        <span>GRAND TOTAL:</span>
                        <span id="calcGrandTotal" class="text-indigo font-monospace">Rp 13.479.840</span>
                    </div>
                </div>

                <!-- Submit Action Buttons -->
                <div class="pt-2 d-flex flex-column flex-sm-row align-items-center justify-content-end gap-3">
                    <button type="button" onclick="submitInvoice('save')" class="w-100 w-sm-auto px-3 py-2 bg-dark text-white fs-xs fw-bold rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        <span>Simpan Invoice</span>
                    </button>
                    <button type="button" onclick="submitInvoice('save_and_print')" class="w-100 w-sm-auto px-3 py-2 btn-indigo text-white fs-xs fw-bold rounded-3 shadow shadow-indigo-200 cursor-pointer">
                        <i class="fa-solid fa-print me-2"></i>
                        <span>Simpan & Cetak Faktur (PDF)</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- ================================================================= -->
        <!-- RIGHT COLUMN (COL-SPAN-6): LIVE AUTHENTIC PAPER INVOICE PREVIEW -->
        <!-- ================================================================= -->
        <div class="bs-xl-col-span-6 sticky-top top-6 bs-stack-3">
            
            <div class="d-flex align-items-center justify-content-between bg-body px-3 py-2 rounded-3 border-secondary-subtle shadow-sm">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-eye text-indigo fs-xs"></i>
                    <span class="fs-xs fw-bold text-body text-uppercase">Live Preview Dokumen Cetak</span>
                </div>
                <span class="fs-2xs text-body-secondary font-monospace">Format Kertas A4 Standar</span>
            </div>

            <!-- Paper Sheet Mockup (Matches exact user image!) -->
            <div class="bg-body border border-2 border-secondary-subtle rounded-0 shadow-lg p-3 p-sm-5 text-body fs-2xs position-relative overflow-hidden min-h-[750px] d-flex flex-column justify-content-between" id="paperMockup">
                
                <div>
                    <!-- 1. Header: Title & Company Logo -->
                    <div class="d-flex align-items-start justify-content-between pb-3 border-b-2 border-black">
                        <div>
                            <h1 class="fs-2 fw-bold text-body text-uppercase">INVOICE</h1>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-end">
                            <img src="{{ asset('images/CSS _ logo with text.png') }}" onerror="this.onerror=null; this.src='{{ asset('images/your-company-logo-with-text.png') }}'" alt="PT. CIPTA SINERGI SEJAHTERA" class="h-10 h-12 object-contain" />
                        </div>
                    </div>

                    <!-- 2. Info Strip: Nomor, Tanggal, NPWP -->
                    <div class="py-2 border-b-2 border-black d-grid bs-cols-12 fs-2xs gap-2 align-items-center">
                        <div class="bs-col-span-5 d-flex align-items-center">
                            <span class="w-16 fw-normal">Nomor</span>
                            <span class="fw-normal me-2">:</span>
                            <span class="fw-normal" id="prevInvoiceNumber">0003/04/INV/CSS/VII/2026</span>
                        </div>
                        <div class="bs-col-span-3 d-flex align-items-center">
                            <span class="fw-normal">Tanggal :</span>
                            <span class="fw-normal ms-1" id="prevIssueDate">13 July 2026</span>
                        </div>
                        <div class="bs-col-span-4 d-flex align-items-center justify-content-end">
                            <span class="fw-normal">NPWP :</span>
                            <span class="fw-normal ms-1" id="prevCompanyNpwp">70.202.712.9-609.000</span>
                        </div>
                    </div>

                    <!-- 3. Ditagihkan Ke -->
                    <div class="py-2 d-flex align-items-center fs-2xs">
                        <span class="w-24 fw-normal">Ditagihkan ke</span>
                        <span class="fw-normal me-2">:</span>
                        <span class="fw-bold text-body" id="prevCustomerName">PT. AMAN SAMUDERA SEJAHTERA ABADI</span>
                    </div>

                    <!-- 4. Main Work Items Table (Grouped 2-Tier Headers) -->
                    <div class="border border-2 border-black mt-1 table-responsive">
                        <table class="w-100 text-start border-collapse text-[10.5px] text-nowrap">
                            <thead>
                                <!-- Tier 1 Header: Kerja vs Jumlah Total -->
                                <tr class="border-bottom border-black text-center fw-bold">
                                    <th colspan="4" class="py-1 px-2 border-end border-black">Kerja</th>
                                    <th colspan="2" class="py-1 px-2">Jumlah Total</th>
                                </tr>
                                <!-- Tier 2 Header: Columns -->
                                <tr class="border-b-2 border-black fw-bold text-center">
                                    <th class="py-1 px-2 border-end border-black w-5/12 text-center">Deskripsi</th>
                                    <th class="py-1 px-2 border-end border-black w-1/12 text-center">Quantity</th>
                                    <th class="py-1 px-2 border-end border-black w-2/12 text-center">Harga</th>
                                    <th class="py-1 px-2 border-end border-black w-2/12 text-center">Sebelum PPN</th>
                                    <th class="py-1 px-2 border-end border-black w-1/12 text-center">PPN</th>
                                    <th class="py-1 px-2 w-2/12 text-center">Sesudah PPN</th>
                                </tr>
                            </thead>
                            <tbody id="prevItemsTableBody" class="bs-divide-y">
                                <!-- Dynamic rows from JS -->
                            </tbody>
                            <!-- Empty Space Lines Extender for standard document height -->
                            <tbody id="emptyRowsSpacer">
                                <tr>
                                    <td class="h-44 border-end border-black"></td>
                                    <td class="h-44 border-end border-black"></td>
                                    <td class="h-44 border-end border-black"></td>
                                    <td class="h-44 border-end border-black"></td>
                                    <td class="h-44 border-end border-black"></td>
                                    <td class="h-44"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- 5. Instructions (Mohon transfer ke) -->
                    <div class="border-x-2 border-b-2 border-black p-2 text-[10.5px] bs-stack-1 lh-sm">
                        <div>Mohon transfer ke :</div>
                        <div id="prevBankLine1">1. Bank BRI</div>
                        <div id="prevBankLine2">No. Rekening (IDR) : 0328 - 01 - 001835 - 56 - 1</div>
                        <div id="prevBankLine3">CIPTA SINERGI SEJAHTERA</div>
                    </div>
                </div>

                <!-- 6. Bottom 3-Box Grid: Ketentuan, Signature, Totals -->
                <div class="border border-2 border-top-0 border-black d-grid bs-cols-12 fs-2xs align-items-stretch mt-0">
                    
                    <!-- Box 1 (Cols 5): Ketentuan -->
                    <div class="bs-col-span-5 p-2 border-r-2 border-black bs-stack-1">
                        <div class="fw-bold">Ketentuan :</div>
                        <div id="prevTermsList" class="bs-stack-1 text-[9.5px] lh-sm text-body">
                            <!-- Injected by JS -->
                        </div>
                    </div>

                    <!-- Box 2 (Cols 3): Signature & Stempel Direktur -->
                    <div class="bs-col-span-3 p-2 border-r-2 border-black d-flex flex-column align-items-center justify-content-between text-center position-relative">
                        <div class="w-100 flex-grow-1 d-flex align-items-center justify-content-center position-relative min-h-[65px]">
                            <!-- CSS Stempel & Signature Graphic Overlay -->
                            <div class="position-relative d-flex align-items-center justify-content-center">
                                <div class="w-14 h-14 rounded-pill border border-2 border-info-subtle text-blue-700/80 d-flex flex-column align-items-center justify-content-center p-1 text-center pe-none">
                                    <span class="fs-2xs fw-bold text-uppercase lh-1">PT CIPTA SINERGI</span>
                                    <i class="fa-solid fa-link fs-2xs my-1 text-primary"></i>
                                    <span class="fs-2xs fw-bold text-uppercase lh-1">SEJAHTERA</span>
                                </div>
                                <svg class="position-absolute w-24 h-12 text-body opacity-90 -rotate-6 pe-none" viewBox="0 0 100 40">
                                    <path d="M 10,25 Q 30,5 50,20 T 90,15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M 25,30 Q 45,15 65,30 T 95,25" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-100 pt-1 border-top border-transparent text-center">
                            <div class="fw-bold fs-2xs text-decoration-underline text-uppercase text-body" id="prevDirectorName">I KADEK KERTHA LAKSANA</div>
                            <div class="fs-2xs text-body" id="prevDirectorTitle">Direktur</div>
                        </div>
                    </div>

                    <!-- Box 3 (Cols 4): Summary Totals -->
                    <div class="bs-col-span-4 p-2 d-flex flex-column justify-content-between fs-2xs bs-stack-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-[9.5px]">Jumlah Total Sebelum PPN</span>
                            <span class="fw-normal" id="prevTotalBeforeTax">Rp 12,144,000</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-[9.5px]">Jumlah PPN</span>
                            <span class="fw-normal" id="prevTotalTax">Rp 1,335,840</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-[9.5px]">Jumlah Total Setelah PPN</span>
                            <span class="fw-normal" id="prevTotalAfterTax">Rp 13,479,840</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-[9.5px]">Lain-Lain</span>
                            <span class="fw-normal" id="prevOtherFees"></span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold pt-1 border-top border-black fs-2xs">
                            <span>Grand Total</span>
                            <span id="prevGrandTotal">Rp 13,479,840</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
    // State items rincian tagihan
    let invoiceItems = [
        {
            description: "Sewa Gudang Outdoor Besi Ulir 37 Pkgng",
            quantity: 225,
            price: 16000,
            unit: "Pkgng"
        },
        {
            description: "Sewa Gudang Outdoor Pipa HDPE 9 Krat",
            quantity: 445,
            price: 16000,
            unit: "Krat"
        },
        {
            description: "Sewa Gudang Outdoor Pipa HDPE 9 Krat",
            quantity: 89,
            price: 16000,
            unit: "Krat"
        }
    ];

    document.addEventListener('DOMContentLoaded', function() {
        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    });

    // Render Baris Form Input Items
    function renderFormItems() {
        const container = document.getElementById('formItemsList');
        container.innerHTML = '';

        invoiceItems.forEach((item, index) => {
            const row = document.createElement('div');
            row.className = 'd-grid bs-cols-12 gap-2 align-items-center bg-body-tertiary p-3 rounded-3 border-secondary-subtle item-row animate-in fade-in';
            row.innerHTML = `
                <div class="bs-col-span-12 bs-sm-col-span-5">
                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Deskripsi Pekerjaan / Layanan #${index + 1}</label>
                    <input type="text" name="item_description[]" value="${item.description}" required oninput="onItemChange(${index}, 'description', this.value)" placeholder="Deskripsi layanan..." class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs fw-medium text-body">
                </div>
                <div class="bs-col-span-4 bs-sm-col-span-2">
                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Quantity</label>
                    <input type="number" name="item_quantity[]" value="${item.quantity}" min="1" step="any" required oninput="onItemChange(${index}, 'quantity', this.value)" placeholder="Qty" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-center fw-bold text-body">
                </div>
                <div class="bs-col-span-4 bs-sm-col-span-2">
                    <label class="d-block fs-2xs fw-bold text-body-secondary mb-1">Harga Satuan (Rp)</label>
                    <input type="number" name="item_price[]" value="${item.price}" min="0" step="any" required oninput="onItemChange(${index}, 'price', this.value)" placeholder="Harga" class="w-100 bg-body border-secondary-subtle rounded-3 px-2 py-2 fs-xs text-end fw-medium text-body">
                </div>
                <div class="bs-col-span-3 bs-sm-col-span-2 text-end">
                    <span class="d-block fs-2xs fw-bold text-body-secondary mb-1">Subtotal</span>
                    <span class="fs-xs fw-bold text-indigo d-block py-1">Rp ${formatNumber(item.quantity * item.price)}</span>
                </div>
                <div class="bs-col-span-1 text-center">
                    <button type="button" onclick="removeItemRow(${index})" class="text-body-secondary p-2 rounded-3" title="Hapus baris">
                        <i class="fa-solid fa-trash fs-xs"></i>
                    </button>
                </div>
            `;
            container.appendChild(row);
        });

        document.getElementById('totalRowsCount').textContent = `${invoiceItems.length} Baris Terdaftar`;
    }

    function onItemChange(index, field, value) {
        if (field === 'quantity' || field === 'price') {
            invoiceItems[index][field] = parseFloat(value) || 0;
        } else {
            invoiceItems[index][field] = value;
        }
        calculateAllTotals();
        updateLivePreview();
    }

    function addNewItemRow() {
        invoiceItems.push({
            description: "Layanan Depo Tambahan",
            quantity: 1,
            price: 100000,
            unit: "Unit"
        });
        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    }

    function removeItemRow(index) {
        if (invoiceItems.length <= 1) {
            alert('Minimal 1 baris item kerja harus ada.');
            return;
        }
        invoiceItems.splice(index, 1);
        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    }

    function calculateAllTotals() {
        let subtotal = 0;
        const taxRate = parseFloat(document.getElementById('inputTaxRate')?.value) || 11;
        const discount = parseFloat(document.getElementById('inputDiscount')?.value) || 0;
        const otherFees = parseFloat(document.getElementById('inputOtherFees')?.value) || 0;

        invoiceItems.forEach(item => {
            subtotal += (item.quantity * item.price);
        });

        const taxable = Math.max(0, subtotal - discount);
        const taxAmount = Math.round(taxable * (taxRate / 100));
        const totalAfterTax = taxable + taxAmount;
        const grandTotal = totalAfterTax + otherFees;

        // Update Form summary
        document.getElementById('calcSubtotal').textContent = 'Rp ' + formatNumber(subtotal);
        document.getElementById('calcTaxRateLabel').textContent = taxRate;
        document.getElementById('calcTaxAmount').textContent = 'Rp ' + formatNumber(taxAmount);
        document.getElementById('calcTotalAfterTax').textContent = 'Rp ' + formatNumber(totalAfterTax);
        document.getElementById('calcOtherFees').textContent = otherFees > 0 ? 'Rp ' + formatNumber(otherFees) : '-';
        document.getElementById('calcGrandTotal').textContent = 'Rp ' + formatNumber(grandTotal);

        // Update Paper Mockup summary
        document.getElementById('prevTotalBeforeTax').textContent = 'Rp ' + formatNumber(subtotal);
        document.getElementById('prevTotalTax').textContent = 'Rp ' + formatNumber(taxAmount);
        document.getElementById('prevTotalAfterTax').textContent = 'Rp ' + formatNumber(totalAfterTax);
        document.getElementById('prevOtherFees').textContent = otherFees > 0 ? 'Rp ' + formatNumber(otherFees) : '';
        document.getElementById('prevGrandTotal').textContent = 'Rp ' + formatNumber(grandTotal);
    }

    function updateLivePreview() {
        // Headers & Meta
        const invoiceNum = document.getElementById('inputInvoiceNumber')?.value || '0003/04/INV/CSS/VII/2026';
        const rawDate = document.getElementById('inputIssueDate')?.value;
        const npwp = document.getElementById('inputCompanyNpwp')?.value || '70.202.712.9-609.000';
        const customerName = document.getElementById('inputCustomerName')?.value || 'PT. AMAN SAMUDERA SEJAHTERA ABADI';
        const directorName = document.getElementById('inputDirectorName')?.value || 'I KADEK KERTHA LAKSANA';
        const directorTitle = document.getElementById('inputDirectorTitle')?.value || 'Direktur';
        const bankName = document.getElementById('inputBankName')?.value || 'Bank BRI';
        const bankAcc = document.getElementById('inputBankAccount')?.value || '0328 - 01 - 001835 - 56 - 1';
        const bankHolder = document.getElementById('inputBankHolder')?.value || 'CIPTA SINERGI SEJAHTERA';

        document.getElementById('prevInvoiceNumber').textContent = invoiceNum;
        document.getElementById('prevCompanyNpwp').textContent = npwp;
        document.getElementById('prevCustomerName').textContent = customerName;
        document.getElementById('prevDirectorName').textContent = directorName;
        document.getElementById('prevDirectorTitle').textContent = directorTitle;

        // Format Date
        if (rawDate) {
            const d = new Date(rawDate);
            const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            document.getElementById('prevIssueDate').textContent = `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        }

        // Bank instructions
        document.getElementById('prevBankLine1').textContent = `1. ${bankName}`;
        document.getElementById('prevBankLine2').textContent = `No. Rekening (IDR) : ${bankAcc}`;
        document.getElementById('prevBankLine3').textContent = bankHolder;

        // Render Paper Table Body
        const tbody = document.getElementById('prevItemsTableBody');
        tbody.innerHTML = '';
        const taxRate = parseFloat(document.getElementById('inputTaxRate')?.value) || 11;

        invoiceItems.forEach(item => {
            const lineSubtotal = item.quantity * item.price;
            const linePpn = Math.round(lineSubtotal * (taxRate / 100));
            const lineTotal = lineSubtotal + linePpn;

            const tr = document.createElement('tr');
            tr.className = 'border-bottom border-secondary-subtle text-[10.5px]';
            tr.innerHTML = `
                <td class="py-2 px-2 border-end border-black fw-normal">${item.description}</td>
                <td class="py-2 px-2 border-end border-black text-center fw-normal">${item.quantity}</td>
                <td class="py-2 px-2 border-end border-black text-end fw-normal">Rp.${formatNumber(item.price)}</td>
                <td class="py-2 px-2 border-end border-black text-end fw-normal">Rp ${formatNumber(lineSubtotal)}</td>
                <td class="py-2 px-2 border-end border-black text-end fw-normal">Rp${formatNumber(linePpn)}</td>
                <td class="py-2 px-2 text-end fw-normal">Rp ${formatNumber(lineTotal)}</td>
            `;
            tbody.appendChild(tr);
        });

        // Terms List (Ketentuan)
        const termsText = document.getElementById('inputTerms')?.value || '';
        const termsContainer = document.getElementById('prevTermsList');
        termsContainer.innerHTML = '';
        const termsLines = termsText.split('\n').filter(l => l.trim().length > 0);
        termsLines.forEach(line => {
            const p = document.createElement('div');
            p.textContent = line;
            termsContainer.appendChild(p);
        });
    }

    function formatNumber(num) {
        return Number(num).toLocaleString('id-ID');
    }

    function onCustomerSelect(select) {
        const option = select.options[select.selectedIndex];
        if (option.value) {
            document.getElementById('inputCustomerName').value = option.value;
            document.getElementById('inputCustomerCode').value = option.getAttribute('data-code') || '';
            document.getElementById('inputCustomerId').value = option.getAttribute('data-id') || '';
            updateLivePreview();
        }
    }

    function onBankChange(select) {
        const option = select.options[select.selectedIndex];
        document.getElementById('inputBankAccount').value = option.getAttribute('data-acc') || '';
        document.getElementById('inputBankHolder').value = option.getAttribute('data-holder') || 'CIPTA SINERGI SEJAHTERA';
        updateLivePreview();
    }

    function onInvoiceTypeChange() {
        const type = document.getElementById('inputInvoiceType').value;
        const currentNum = document.getElementById('inputInvoiceNumber').value;
        // Update category code in number (e.g. 04, 01, 02)
        const parts = currentNum.split('/');
        if (parts.length >= 6) {
            const catCode = type === 'container_storage' ? '01' : (type === 'container_lolo' ? '02' : (type === 'handling' ? '03' : '04'));
            parts[1] = catCode;
            document.getElementById('inputInvoiceNumber').value = parts.join('/');
            updateLivePreview();
        }
    }

    function regenerateNumber() {
        const type = document.getElementById('inputInvoiceType').value;
        const catCode = type === 'container_storage' ? '01' : (type === 'container_lolo' ? '02' : (type === 'handling' ? '03' : '04'));
        const now = new Date();
        const romans = ["I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"];
        const romanMonth = romans[now.getMonth()];
        const year = now.getFullYear();
        const randSeq = String(Math.floor(Math.random() * 900) + 100).padStart(4, '0');
        document.getElementById('inputInvoiceNumber').value = `${randSeq}/${catCode}/INV/CSS/${romanMonth}/${year}`;
        updateLivePreview();
    }

    // =========================================================================
    // PRESET LOADERS
    // =========================================================================
    function loadSampleAssaInvoice() {
        document.getElementById('inputInvoiceNumber').value = '0003/04/INV/CSS/VII/2026';
        document.getElementById('inputCustomerName').value = 'PT. AMAN SAMUDERA SEJAHTERA ABADI';
        document.getElementById('inputCustomerCode').value = 'CUST-ASSA01';
        document.getElementById('inputInvoiceType').value = 'warehouse_storage';
        document.getElementById('inputPaymentTerms').value = 'DP 50% & Pelunasan';

        invoiceItems = [
            {
                description: "Sewa Gudang Outdoor Besi Ulir 37 Pkgng",
                quantity: 225,
                price: 16000,
                unit: "Pkgng"
            },
            {
                description: "Sewa Gudang Outdoor Pipa HDPE 9 Krat",
                quantity: 445,
                price: 16000,
                unit: "Krat"
            },
            {
                description: "Sewa Gudang Outdoor Pipa HDPE 9 Krat",
                quantity: 89,
                price: 16000,
                unit: "Krat"
            }
        ];

        document.getElementById('inputBankName').value = 'Bank BRI';
        document.getElementById('inputBankAccount').value = '0328 - 01 - 001835 - 56 - 1';
        document.getElementById('inputBankHolder').value = 'CIPTA SINERGI SEJAHTERA';

        document.getElementById('inputTerms').value = `1 Skema pembayaran dilakukan dengan metode down-payment (DP) sebesar 50%, 1 minggu/7 hari setelah barang tiba di lokasi.\n2 Pelunasan pembayaran dilakukan maksimal 1 minggu/7 hari sebelum masa sewa berakhir.\n3 Harga belum termasuk pajak sesuai dengan ketentuan yang berlaku, akan ditagihkan disaat pelunasan pembayaran.`;

        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    }

    function loadSampleContainerStorage() {
        document.getElementById('inputInvoiceNumber').value = '0004/01/INV/CSS/IX/2026';
        document.getElementById('inputCustomerName').value = 'PT Meratus Line';
        document.getElementById('inputCustomerCode').value = 'CUST-MRTS01';
        document.getElementById('inputInvoiceType').value = 'container_storage';
        document.getElementById('inputPaymentTerms').value = 'Net 30';

        invoiceItems = [
            {
                description: "Penumpukan Container 40ft HC Stacking Yard Blok A (11 Hari Tagih)",
                quantity: 20,
                price: 45000,
                unit: "Unit/Hari"
            },
            {
                description: "Penumpukan Container 20ft GP Stacking Yard Blok B (14 Hari Tagih)",
                quantity: 28,
                price: 25000,
                unit: "Unit/Hari"
            },
            {
                description: "Jasa Pencucian Water Wash & Steam Cleaning Kontainer Food Grade",
                quantity: 12,
                price: 400000,
                unit: "Box"
            }
        ];

        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    }

    function loadSampleLolo() {
        document.getElementById('inputInvoiceNumber').value = '0005/02/INV/CSS/IX/2026';
        document.getElementById('inputCustomerName').value = 'PT Samudera Indonesia';
        document.getElementById('inputCustomerCode').value = 'CUST-SMDR02';
        document.getElementById('inputInvoiceType').value = 'container_lolo';
        document.getElementById('inputPaymentTerms').value = 'Net 14';

        invoiceItems = [
            {
                description: "Lift-On / Lift-Off Container 40ft (Gate-In Receiving & Shifting Kalmar)",
                quantity: 38,
                price: 250000,
                unit: "Box/Lift"
            },
            {
                description: "Lift-On / Lift-Off Container 20ft (Gate-Out Delivery ke Truk)",
                quantity: 60,
                price: 150000,
                unit: "Box/Lift"
            }
        ];

        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    }

    function resetFormToBlank() {
        regenerateNumber();
        invoiceItems = [
            {
                description: "",
                quantity: 1,
                price: 0,
                unit: "Unit"
            }
        ];
        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
    }

    function submitInvoice(actionType) {
        document.getElementById('formActionType').value = actionType;
        document.getElementById('invoiceForm').submit();
    }

    // =========================================================================
    // MODAL PICKER MASTER TARIF
    // =========================================================================
    function openTariffPickerModal() {
        document.getElementById('tariffPickerModal').classList.remove('d-none');
    }

    function closeTariffPickerModal() {
        document.getElementById('tariffPickerModal').classList.add('d-none');
    }

    function addTariffItem(desc, price, unit) {
        // Jika baris pertama kosong, timpa baris tersebut
        if (invoiceItems.length === 1 && !invoiceItems[0].description && invoiceItems[0].price === 0) {
            invoiceItems[0] = {
                description: desc,
                quantity: 1,
                price: parseFloat(price) || 0,
                unit: unit || 'Unit'
            };
        } else {
            invoiceItems.push({
                description: desc,
                quantity: 1,
                price: parseFloat(price) || 0,
                unit: unit || 'Unit'
            });
        }
        renderFormItems();
        calculateAllTotals();
        updateLivePreview();
        closeTariffPickerModal();
    }

    function filterTariffPicker(category) {
        const items = document.querySelectorAll('.tariff-picker-item');
        const btns = document.querySelectorAll('.tariff-tab-btn');
        btns.forEach(b => b.classList.remove('btn-indigo', 'text-white'));
        btns.forEach(b => b.classList.add('bg-white', 'text-body-secondary'));

        const activeBtn = document.getElementById('tab_btn_' + category);
        if (activeBtn) {
            activeBtn.classList.remove('bg-white', 'text-body-secondary');
            activeBtn.classList.add('btn-indigo', 'text-white');
        }

        items.forEach(it => {
            if (category === 'all' || it.getAttribute('data-category') === category) {
                it.style.display = '';
            } else {
                it.style.display = 'none';
            }
        });
    }

    document.getElementById('tariffPickerSearch')?.addEventListener('input', function(e) {
        const q = e.target.value.toLowerCase().trim();
        const items = document.querySelectorAll('.tariff-picker-item');
        items.forEach(it => {
            const text = (it.getAttribute('data-search') || '').toLowerCase();
            if (text.includes(q)) {
                it.style.display = '';
            } else {
                it.style.display = 'none';
            }
        });
    });
</script>

<!-- MODAL: PICKER MASTER TARIF UNTUK INVOICE ITEM -->
<div id="tariffPickerModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-3xl w-100 max-h-[90vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Header -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body text-white d-flex align-items-center justify-content-center border border-white/20">
                    <i class="fa-solid fa-tags fs-5 text-success"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Pilih dari Master Tarif Layanan</h3>
                    <p class="fs-xs text-indigo">Klik tarif di bawah ini untuk memasukkannya langsung ke dalam rincian tagihan</p>
                </div>
            </div>
            <button type="button" onclick="closeTariffPickerModal()" class="text-white p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Filter & Search Bar -->
        <div class="p-3 border-bottom border-secondary-subtle bg-body-tertiary bs-stack-3">
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1 fs-xs">
                <button type="button" onclick="filterTariffPicker('all')" id="tab_btn_all" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold btn-indigo text-white cursor-pointer">
                    Semua Layanan
                </button>
                <button type="button" onclick="filterTariffPicker('lolo')" id="tab_btn_lolo" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold bg-body text-body-secondary border-secondary-subtle cursor-pointer">
                    🏗️ LOLO
                </button>
                <button type="button" onclick="filterTariffPicker('storage_container')" id="tab_btn_storage_container" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold bg-body text-body-secondary border-secondary-subtle cursor-pointer">
                    📦 Storage Container
                </button>
                <button type="button" onclick="filterTariffPicker('storage_gudang')" id="tab_btn_storage_gudang" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold bg-body text-body-secondary border-secondary-subtle cursor-pointer">
                    🏢 Storage Gudang
                </button>
                <button type="button" onclick="filterTariffPicker('washing')" id="tab_btn_washing" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold bg-body text-body-secondary border-secondary-subtle cursor-pointer">
                    🚿 Washing
                </button>
                <button type="button" onclick="filterTariffPicker('repair')" id="tab_btn_repair" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold bg-body text-body-secondary border-secondary-subtle cursor-pointer">
                    🔧 Repair
                </button>
                <button type="button" onclick="filterTariffPicker('other')" id="tab_btn_other" class="tariff-tab-btn px-3 py-2 rounded-3 fw-bold bg-body text-body-secondary border-secondary-subtle cursor-pointer">
                    ⚙️ Lainnya
                </button>
            </div>

            <div class="position-relative">
                <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"></i>
                <input autocomplete="off" type="text" id="tariffPickerSearch" placeholder="Ketik untuk mencari tarif..." class="w-100 bg-body border-secondary-subtle rounded-3 ps-3 pe-3 py-2 fs-xs fw-medium">
            </div>
        </div>

        <!-- Tariff List Items -->
        <div class="overflow-y-auto p-3 flex-grow-1 bs-stack-2 max-h-[55vh]">
            @if(isset($tariffs) && count($tariffs) > 0)
                @foreach($tariffs as $t)
                <div class="tariff-picker-item d-flex align-items-center justify-content-between p-3 rounded-3 border-secondary-subtle cursor-pointer group"
                     data-category="{{ $t->category }}"
                     data-search="{{ strtolower($t->tariff_code . ' ' . $t->service_name . ' ' . $t->description) }}"
                     onclick="addTariffItem('{{ addslashes($t->service_name) }}', {{ $t->rate }}, '{{ addslashes($t->unit) }}')">
                    <div class="bs-stack-1 flex-grow-1 pe-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs font-monospace fw-bold bg-body-tertiary text-body-secondary border-secondary-subtle">
                                {{ $t->tariff_code }}
                            </span>
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold border {{ $t->category_badge }}">
                                {{ $t->category_label }}
                            </span>
                            <span class="fw-bold text-body fs-xs">
                                {{ $t->service_name }}
                            </span>
                        </div>
                        @if($t->description)
                        <p class="fs-2xs text-body-secondary line-clamp-1">{{ $t->description }}</p>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-shrink-0 text-end">
                        <div>
                            <div class="fs-xs font-monospace fw-bold text-indigo">{{ $t->formatted_rate }}</div>
                            <div class="fs-2xs text-body-secondary">per {{ $t->unit }}</div>
                        </div>
                        <button type="button" class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-plus fs-xs"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-3 text-body-secondary fs-xs">
                    Belum ada tarif terdaftar dalam database.
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="p-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between fs-xs text-body-secondary">
            <span>Klik pada tarif di atas untuk memasukkan baris baru secara otomatis.</span>
            <button type="button" onclick="closeTariffPickerModal()" class="px-3 py-2 rounded-3 bg-body-secondary text-body-secondary fw-semibold cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection
