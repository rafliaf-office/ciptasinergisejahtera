@extends('layouts.super-main')

@section('super_content')
@php
    $isDelivery = ($mode ?? 'delivery') === 'delivery';
    $docTitle = $isDelivery ? 'Equipment Interchange Receipt (EIR) Outbound' : 'Equipment Interchange Receipt (EIR) Inbound';
    $listLabel = $isDelivery ? 'Delivery (Gate-Out)' : 'Receiving (Gate-In)';
    $accentGradient = $isDelivery ? 'bg-gradient-emerald shadow-emerald-500/20' : 'bg-gradient-indigo shadow-blue-500/20';
    $accentText = $isDelivery ? 'text-success' : 'text-primary';

    $activePaper = $paper ?? 'a4';
    $paperSpecs = [
        'a4' => ['short' => 'A4', 'label' => 'A4 Landscape (297 × 210 mm)'],
        'a5' => ['short' => 'A5', 'label' => 'A5 Landscape (210 × 148 mm)'],
        'half_f4' => ['short' => '1/2 F4', 'label' => 'Setengah F4 (215 × 165 mm)'],
        'f4' => ['short' => 'F4', 'label' => 'F4 Landscape (330 × 215 mm)'],
    ];
    $currentSpecLabel = $paperSpecs[$activePaper]['label'] ?? $paperSpecs['a4']['label'];

    $rawStatus = strtoupper(trim((string) ($record['status'] ?? '')));
    $isEmpty = str_contains($rawStatus, 'EMPTY') || str_contains($rawStatus, 'MT') || str_contains($rawStatus, 'KOSONG');
    $activityCode = $isDelivery ? ($isEmpty ? 'MT OUT' : 'FULL OUT') : ($isEmpty ? 'MT IN' : 'FULL IN');

    $ro = trim((string) ($record['ro_number'] ?? ''));
    $do = trim((string) ($record['do_number'] ?? ''));
    $roClean = ($ro !== '' && $ro !== '-') ? $ro : '';
    $doClean = ($do !== '' && $do !== '-') ? $do : '';
    $bkgNo = $isEmpty ? ($roClean ?: ($doClean ?: '-')) : ($doClean ?: ($roClean ?: '-'));

    $weightDisplay = !empty($record['tare_weight_ton'])
        ? number_format((float) $record['tare_weight_ton'], 2, '.', '') . ' Ton'
        : (($record['tonase'] ?? '-') !== '-' ? $record['tonase'] : '-');
@endphp

<div class="bs-stack-4 w-100">
    <!-- Top Header & Action Bar -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ $listUrl }}" class="">{{ $listLabel }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ $backUrl }}" class="">Detail {{ $record['container_number'] ?? '-' }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="{{ $accentText }}">Preview EIR PDF</span>
            </div>

            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 {{ $accentGradient }} d-flex align-items-center justify-content-center text-white shadow flex-shrink-0">
                    <i class="fa-solid fa-file-pdf fs-5"></i>
                </div>
                <span>Preview EIR PDF: {{ $record['container_number'] ?? '-' }}</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Pratinjau dokumen <strong>{{ $docTitle }}</strong> sebelum dicetak atau diunduh. Pilih ukuran kertas <strong>A4</strong>, <strong>A5</strong>, <strong>Setengah F4 (1/2 F4)</strong>, atau <strong>F4</strong>.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Paper Size Switcher -->
            <div class="d-inline-flex align-items-center gap-1 p-1 rounded-3 bg-body border border-secondary-subtle shadow-sm" role="group" aria-label="Ukuran Kertas">
                @foreach($paperSpecs as $pKey => $pInfo)
                    <button
                        type="button"
                        data-paper-option="{{ $pKey }}"
                        data-paper-label="{{ $pInfo['label'] }}"
                        onclick="switchEirPaperSize('{{ $pKey }}')"
                        class="eir-paper-btn px-2 py-2 rounded-3 fs-xs fw-bold cursor-pointer {{ $activePaper === $pKey ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}"
                        title="{{ $pInfo['label'] }}"
                    >
                        {{ $pInfo['short'] }}
                    </button>
                @endforeach
            </div>

            <button type="button" data-href="{{ $backUrl }}" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fw-bold fs-xs d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </button>

            <button type="button" onclick="printPreviewPdf()" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20 cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>Cetak EIR</span>
            </button>

            <button type="button" id="btn-open-pdf-tab" data-href="{{ $pdfInlineUrl }}" data-target="_blank" class="border-0 px-3 py-2 rounded-3 bg-dark text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-up-right-from-square"></i>
                <span>Tab Baru</span>
            </button>

            <button type="button" id="btn-download-pdf" data-href="{{ $pdfDownloadUrl }}" class="border-0 px-3 py-2 rounded-3 bg-danger text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow shadow-rose-500/20">
                <i class="fa-solid fa-download"></i>
                <span>Download EIR PDF</span>
            </button>
        </div>
    </div>

    <!-- Document Summary & PDF Viewer Layout -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-xl-cols-4 gap-3 align-items-start">
        <!-- Left Metadata Card -->
        <div class="bs-xl-col-span-1 bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
            <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                <h2 class="fs-xs fw-bold text-uppercase text-body-secondary">Detail EIR</h2>
                <span class="px-2 py-1 rounded-pill fs-2xs fw-bold {{ $isDelivery ? 'surface-soft-emerald text-success border border-success-subtle' : 'surface-soft-cyan text-primary border border-info-subtle' }}">
                    {{ $activityCode }}
                </span>
            </div>

            <dl class="bs-stack-3 fs-xs">
                <div>
                    <dt class="text-body-secondary fw-semibold">Ukuran Kertas Aktif</dt>
                    <dd id="eir-active-paper-label" class="fw-bold text-indigo mt-1">{{ $currentSpecLabel }}</dd>
                </div>
                <div>
                    <dt class="text-body-secondary fw-semibold">BKG / BL/JO #</dt>
                    <dd class="font-monospace fw-bold text-body mt-1">{{ $bkgNo }}</dd>
                </div>
                <div>
                    <dt class="text-body-secondary fw-semibold">Container No.</dt>
                    <dd class="font-monospace fw-bold fs-sm text-body mt-1">{{ $record['container_number'] ?? '-' }}</dd>
                </div>
                <div class="d-grid bs-cols-2 gap-3">
                    <div>
                        <dt class="text-body-secondary fw-semibold">Size / Type</dt>
                        <dd class="fw-bold text-body mt-1">{{ $record['size'] ?? '-' }} / {{ $record['type_code'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-body-secondary fw-semibold">Weight (Tare)</dt>
                        <dd class="fw-bold text-body mt-1">{{ $weightDisplay }}</dd>
                    </div>
                </div>
                <div>
                    <dt class="text-body-secondary fw-semibold">Ownership (Customer)</dt>
                    <dd class="fw-semibold text-body mt-1">{{ $record['customer_name'] ?? $record['customer'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-body-secondary fw-semibold">Depot / Terminal</dt>
                    <dd class="fw-semibold text-body mt-1">Depo CSS</dd>
                </div>
                <div>
                    <dt class="text-body-secondary fw-semibold">Vessel</dt>
                    <dd class="fw-semibold text-body mt-1">{{ $record['vessel'] ?? $record['vessel_voyage'] ?? '-' }}</dd>
                </div>
                <div class="d-grid bs-cols-2 gap-3">
                    <div>
                        <dt class="text-body-secondary fw-semibold">Activity Code</dt>
                        <dd class="font-monospace fw-bold text-body mt-1">{{ $activityCode }}</dd>
                    </div>
                    <div>
                        <dt class="text-body-secondary fw-semibold">Seal No.</dt>
                        <dd class="font-monospace fw-semibold text-body mt-1">{{ $record['seal'] ?? '-' }}</dd>
                    </div>
                </div>
                <div>
                    <dt class="text-body-secondary fw-semibold">Remark (No. Polisi &amp; Waktu {{ $isDelivery ? 'Keluar' : 'Masuk' }})</dt>
                    <dd class="fw-semibold text-body mt-1">
                        {{ $record['nomor_polisi'] ?? $record['truck_nopol'] ?? '-' }} • {{ $record['tanggal'] ?? '-' }} {{ $isDelivery ? ($record['jam_out'] ?? $record['jam_in_out'] ?? '') : ($record['jam_in'] ?? $record['jam_in_out'] ?? '') }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Right Embedded PDF Viewer -->
        <div class="bs-xl-col-span-3 bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden d-flex flex-column">
            <div class="px-3 py-2 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <div class="d-flex align-items-center gap-2 text-body-secondary fw-semibold">
                    <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                    <span id="eir-viewer-header-label">Dokumen EIR PDF ({{ $currentSpecLabel }}) Siap Pratinjau</span>
                </div>
                <span class="fs-2xs text-body-secondary font-monospace">application/pdf</span>
            </div>

            <div class="position-relative w-100 bg-body-tertiary min-h-[76vh]">
                <div id="pdf-loading-overlay" class="position-absolute inset-0 z-20 d-flex flex-column align-items-center justify-content-center gap-3 text-body-secondary bg-body-tertiary pe-none">
                    <div class="border w-9 h-9 rounded-pill border-3 border-primary-subtle border-t-indigo-500 animate-spin"></div>
                    <span class="fs-xs fw-semibold">Memuat pratinjau dokumen EIR PDF...</span>
                </div>

                <iframe
                    id="pdf-preview-frame"
                    src="{{ $pdfInlineUrl }}#toolbar=1&navpanes=0&view=Fit"
                    title="Preview EIR PDF {{ $record['container_number'] ?? '' }}"
                    class="position-relative z-10 w-100 h-[78vh] border-0 bg-body"
                    onload="document.getElementById('pdf-loading-overlay')?.classList.add('d-none')"
                ></iframe>
            </div>

            <div class="px-3 py-2 bg-body-tertiary border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-2 fs-2xs text-body-secondary">
                <span>Jika pratinjau tidak tampil otomatis di browser Anda, gunakan tombol <strong>Tab Baru</strong> atau <strong>Download EIR PDF</strong>.</span>
                <a id="btn-open-pdf-direct" href="{{ $pdfInlineUrl }}" target="_blank" rel="noopener" class="fw-semibold text-indigo">Buka langsung &rarr;</a>
            </div>
        </div>
    </div>
</div>

<script>
    const eirPdfBaseUrl = @json($pdfBaseUrl ?? $pdfDownloadUrl);
    let currentEirInlineUrl = @json($pdfInlineUrl);

    function switchEirPaperSize(paperKey) {
        const inlineUrl = eirPdfBaseUrl + '?inline=1&paper=' + encodeURIComponent(paperKey);
        const downloadUrl = eirPdfBaseUrl + '?paper=' + encodeURIComponent(paperKey);
        currentEirInlineUrl = inlineUrl;

        const overlay = document.getElementById('pdf-loading-overlay');
        if (overlay) overlay.classList.remove('d-none');

        const frame = document.getElementById('pdf-preview-frame');
        if (frame) {
            frame.src = inlineUrl + '#toolbar=1&navpanes=0&view=Fit';
        }

        const btnTab = document.getElementById('btn-open-pdf-tab');
        if (btnTab) btnTab.dataset.href = inlineUrl;

        const btnDirect = document.getElementById('btn-open-pdf-direct');
        if (btnDirect) btnDirect.href = inlineUrl;

        const btnDl = document.getElementById('btn-download-pdf');
        if (btnDl) btnDl.dataset.href = downloadUrl;

        document.querySelectorAll('.eir-paper-btn').forEach((btn) => {
            const isSelected = btn.getAttribute('data-paper-option') === paperKey;
            if (isSelected) {
                btn.className = 'eir-paper-btn px-2 py-2 rounded-3 fs-xs fw-bold cursor-pointer btn-indigo text-white shadow-sm';
                const lbl = btn.getAttribute('data-paper-label') || paperKey.toUpperCase();
                const labelEl = document.getElementById('eir-active-paper-label');
                const hdrEl = document.getElementById('eir-viewer-header-label');
                if (labelEl) labelEl.innerText = lbl;
                if (hdrEl) hdrEl.innerText = 'Dokumen EIR PDF (' + lbl + ') Siap Pratinjau';
            } else {
                btn.className = 'eir-paper-btn px-2 py-2 rounded-3 fs-xs fw-bold cursor-pointer text-body-secondary';
            }
        });
    }

    function printPreviewPdf() {
        const frame = document.getElementById('pdf-preview-frame');
        try {
            if (frame && frame.contentWindow) {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                return;
            }
        } catch (e) {}
        window.open(currentEirInlineUrl, '_blank', 'noopener');
    }
</script>
@endsection
