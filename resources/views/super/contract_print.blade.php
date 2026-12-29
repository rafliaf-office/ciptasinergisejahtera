<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cetak Dokumen Kontrak' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
                font-size: 11pt;
            }
            .no-print {
                display: none !important;
            }
            .print-page {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            @page {
                size: A4;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body class="bg-body-tertiary text-body p-3 p-md-5 min-vh-100">

    <!-- Top Action Bar (No Print) -->
    <div class="max-w-4xl mx-auto mb-3 d-flex align-items-center justify-content-between no-print bg-body p-3 rounded-4 shadow-sm border-secondary-subtle">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('super.contract') }}" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-semibold fs-xs d-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Daftar Kontrak</span>
            </a>
            <span class="fs-xs text-body-secondary font-monospace">{{ $contract['contract_number'] }}</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button onclick="window.print()" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Official Printable Document Page -->
    <div class="print-page max-w-4xl mx-auto bg-body p-3 p-md-5 rounded-4 shadow-lg border-secondary-subtle">
        
        <!-- Header / Letterhead -->
        <div class="border d-flex align-items-center justify-content-between border-b-2 border-secondary-subtle pb-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-14 h-14 rounded-3 btn-indigo d-flex align-items-center justify-content-center text-white fs-3 fw-bold">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
                <div>
                    <h1 class="fs-4 fw-bold text-body text-uppercase">PT DEPO LOGISTIK NUSANTARA</h1>
                    <p class="fs-xs text-body-secondary mt-1">Container Yard, CFS Warehouse & Integrated Cargo Terminal Services</p>
                    <p class="fs-2xs text-body-secondary">Jl. Raya Pelabuhan No. 88, Tanjung Perak, Surabaya | Telp: +62 31-55443322 | ops@depo-logistik.com</p>
                </div>
            </div>
            <div class="text-end">
                <span class="d-inline-block px-3 py-1 rounded-2 bg-dark text-white font-monospace fw-bold fs-xs">
                    MOU PERJANJIAN
                </span>
                <p class="fs-2xs font-monospace fw-bold text-body-secondary mt-1">No: {{ $contract['contract_number'] }}</p>
            </div>
        </div>

        <!-- Document Title -->
        <div class="text-center my-3">
            <h2 class="fs-5 fw-bold text-uppercase text-body text-decoration-underline underline-offset-4">
                SURAT PERJANJIAN KERJASAMA OPERASIONAL DEPO & LOGISTIK
            </h2>
            <p class="fs-xs text-body-secondary mt-1 fw-semibold">
                {{ $contract['title'] }}
            </p>
        </div>

        <!-- Contract General Info Table -->
        <div class="mb-3">
            <h3 class="border fs-xs fw-bold text-uppercase text-body bg-body-tertiary p-2 border-l-4 border-primary-subtle mb-2">
                I. IDENTITAS PARA PIHAK & MASA BERLAKU
            </h3>
            <table class="w-100 fs-xs border-collapse">
                <tbody>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary w-1/3">Pihak Pertama (Pengelola Depo)</td>
                        <td class="py-2 fw-bold text-body">PT DEPO LOGISTIK NUSANTARA</td>
                    </tr>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary">Pihak Kedua (Customer / Partner)</td>
                        <td class="py-2 fw-bold text-indigo fs-sm">{{ $contract['customer_name'] }}</td>
                    </tr>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary">Person In Charge (PIC)</td>
                        <td class="py-2 fw-semibold text-body">{{ $contract['pic_name'] ?? '-' }} ({{ $contract['pic_contact'] ?? '-' }})</td>
                    </tr>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary">Jenis / Ruang Lingkup Kontrak</td>
                        <td class="py-2 fw-bold text-body text-uppercase">
                            @if($contract['contract_type'] === 'hybrid')
                                Kontrak Kombinasi (Kontainer & Kargo Umum)
                            @elseif($contract['contract_type'] === 'container')
                                Kontrak Penumpukan & Perawatan Kontainer
                            @else
                                Kontrak Pergudangan & Penanganan Kargo
                            @endif
                        </td>
                    </tr>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary">Jangka Waktu Berlaku</td>
                        <td class="py-2 fw-bold text-body">
                            {{ date('d F Y', strtotime($contract['start_date'])) }} s/d {{ date('d F Y', strtotime($contract['end_date'])) }}
                            <span class="text-body-secondary fw-normal">({{ $contract['duration_months'] ?? 12 }} Bulan)</span>
                        </td>
                    </tr>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary">Termin Pembayaran (TOP) & Tagihan</td>
                        <td class="py-2 fw-semibold text-body">{{ $contract['payment_terms'] }} | Siklus: {{ $contract['billing_cycle'] ?? 'Bulanan' }}</td>
                    </tr>
                    <tr class="border-bottom border-secondary-subtle">
                        <td class="py-2 text-body-secondary">Masa Bebas Penumpukan (Free Days)</td>
                        <td class="py-2 fw-bold text-success">{{ $contract['free_storage_days'] }} Hari Kalender</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-body-secondary">Deposit / Uang Jaminan</td>
                        <td class="py-2 fw-bold text-body">Rp {{ number_format($contract['deposit_amount'] ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tariff Matrix Breakdown -->
        @php
            $rates = $contract['rates_data'] ?? [];
            $cRates = $rates['container'] ?? [];
            $gRates = $rates['cargo'] ?? [];
        @endphp

        @if(in_array($contract['contract_type'], ['container', 'hybrid']))
        <!-- Container Tariff Table -->
        <div class="mb-3">
            <h3 class="border fs-xs fw-bold text-uppercase text-body bg-body-tertiary p-2 border-l-4 border-info-subtle mb-2">
                II. MATRIKS PENYESUAIAN TARIF LAYANAN KONTAINER
            </h3>
            <table class="w-100 fs-xs border-secondary-subtle border-collapse text-start">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle">
                        <th class="p-2 fw-bold text-body-secondary">Jenis Layanan Kontainer</th>
                        <th class="p-2 fw-bold text-body-secondary">Satuan / Parameter</th>
                        <th class="p-2 fw-bold text-body-secondary text-end">Tarif Disepakati (IDR)</th>
                        <th class="p-2 fw-bold text-body-secondary">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    <tr>
                        <td class="p-2 fw-medium">Penumpukan 20' Dry Container (Empty)</td>
                        <td class="p-2 text-body-secondary">Per Box / Hari</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['storage_20ft'] ?? 25000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Setelah {{ $contract['free_storage_days'] }} hari free</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Penumpukan 40' / 40'HC Dry Container</td>
                        <td class="p-2 text-body-secondary">Per Box / Hari</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['storage_40ft'] ?? 45000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Setelah {{ $contract['free_storage_days'] }} hari free</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Penumpukan 45' High Cube Container</td>
                        <td class="p-2 text-body-secondary">Per Box / Hari</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['storage_45ft'] ?? 55000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Standard rate</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Penumpukan Reefer Container (Pit Active)</td>
                        <td class="p-2 text-body-secondary">Per Box / Hari</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['storage_reefer'] ?? 75000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Dedicated Yard Block D</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Lift-On / Lift-Off (Lo-Lo) 20'</td>
                        <td class="p-2 text-body-secondary">Per Lift / Gerakan</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['lolo_20ft'] ?? 150000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Reach Stacker / Top Loader</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Lift-On / Lift-Off (Lo-Lo) 40'</td>
                        <td class="p-2 text-body-secondary">Per Lift / Gerakan</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['lolo_40ft'] ?? 250000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Reach Stacker / Top Loader</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Monitoring & Plug-in Listrik Reefer</td>
                        <td class="p-2 text-body-secondary">Per Box / Hari (24 Jam)</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['plugin_monitoring'] ?? 120000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Termasuk pencatatan suhu berkala</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Pencucian Kontainer (Water Wash)</td>
                        <td class="p-2 text-body-secondary">Per Unit</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['water_wash'] ?? 45000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">High pressure water spray</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Pencucian Kimia (Chemical Wash)</td>
                        <td class="p-2 text-body-secondary">Per Unit</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($cRates['chemical_wash'] ?? 110000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Deodorizing / chemical wash</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Diskon Biaya Perbaikan (M&R) IICL</td>
                        <td class="p-2 text-body-secondary">Persentase (%)</td>
                        <td class="p-2 font-monospace fw-bold text-end text-success">{{ $cRates['repair_discount'] ?? 10 }}%</td>
                        <td class="p-2 text-body-secondary fs-2xs">Dari tarif standar perbaikan depo</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        @if(in_array($contract['contract_type'], ['cargo', 'hybrid']))
        <!-- Cargo Tariff Table -->
        <div class="mb-3">
            <h3 class="border fs-xs fw-bold text-uppercase text-body bg-body-tertiary p-2 border-l-4 border-success-subtle mb-2">
                {{ $contract['contract_type'] === 'hybrid' ? 'III' : 'II' }}. MATRIKS PENYESUAIAN TARIF BARANG KARGO & WAREHOUSE
            </h3>
            <table class="w-100 fs-xs border-secondary-subtle border-collapse text-start">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle">
                        <th class="p-2 fw-bold text-body-secondary">Jenis Layanan Kargo</th>
                        <th class="p-2 fw-bold text-body-secondary">Satuan / Parameter</th>
                        <th class="p-2 fw-bold text-body-secondary text-end">Tarif Disepakati (IDR)</th>
                        <th class="p-2 fw-bold text-body-secondary">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    <tr>
                        <td class="p-2 fw-medium">Sewa Gudang Tertutup (Covered Warehouse)</td>
                        <td class="p-2 text-body-secondary">Per Ton / Hari</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($gRates['warehouse_storage_ton'] ?? 18000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Kargo kering & aman</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Sewa Lapangan Terbuka (Open Yard Cargo)</td>
                        <td class="p-2 text-body-secondary">Per Ton / Hari</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($gRates['yard_storage_ton'] ?? 12000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Breakbulk, baja, pipa</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Handling Bongkar Muat (In / Out)</td>
                        <td class="p-2 text-body-secondary">Per Ton</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($gRates['handling_in_out_ton'] ?? 45000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Forklift & tenaga bongkar</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Stripping / Stuffing Kargo CFS</td>
                        <td class="p-2 text-body-secondary">Per m³ (CBM)</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($gRates['stripping_stuffing_cbm'] ?? 35000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Bongkar/isi ke dalam kontainer</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Lashing & Choking Kargo Khusus</td>
                        <td class="p-2 text-body-secondary">Per Unit / Kargo</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($gRates['lashing_choking'] ?? 125000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Pengikatan sabuk / kawat baja</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Sewa Alat Berat & Forklift</td>
                        <td class="p-2 text-body-secondary">Per Ton Handling</td>
                        <td class="p-2 font-monospace fw-bold text-end text-body">Rp {{ number_format($gRates['forklift_handling_ton'] ?? 25000, 0, ',', '.') }}</td>
                        <td class="p-2 text-body-secondary fs-2xs">Forklift 3-7 Ton</td>
                    </tr>
                    <tr>
                        <td class="p-2 fw-medium">Surcharge Kargo Berbahaya (DG / IMO)</td>
                        <td class="p-2 text-body-secondary">Persentase (%)</td>
                        <td class="p-2 font-monospace fw-bold text-end text-warning">+{{ $gRates['dg_surcharge'] ?? 20 }}%</td>
                        <td class="p-2 text-body-secondary fs-2xs">Biaya proteksi & safety isolation</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        <!-- Terms and Conditions -->
        <div class="mb-3">
            <h3 class="border fs-xs fw-bold text-uppercase text-body bg-body-tertiary p-2 border-l-4 border-secondary-subtle mb-2">
                {{ $contract['contract_type'] === 'hybrid' ? 'IV' : 'III' }}. SYARAT & KETENTUAN KHUSUS OPERASIONAL
            </h3>
            <div class="p-3 rounded-3 border-secondary-subtle fs-xs text-body-secondary lh-lg bg-body-tertiary whitespace-pre-line">
                {{ $contract['terms_and_conditions'] ?: "1. Pihak Kedua wajib mematuhi seluruh Standard Operating Procedure (SOP) keselamatan di area terminal depo.\n2. Pembayaran tagihan dilakukan maksimal sesuai termin pembayaran yang disepakati terhitung sejak tanggal invoice diterbitkan.\n3. Perpanjangan kontrak dapat dilakukan dengan pemberitahuan tertulis sekurang-kurangnya 14 (empat belas) hari kerja sebelum masa kontrak berakhir.\n4. Segala perselisihan yang timbul akan diselesaikan secara musyawarah untuk mufakat." }}
            </div>
        </div>

        <!-- Signature Section -->
        <div class="d-grid bs-cols-2 gap-3 fs-xs pt-3 border-top border-secondary-subtle">
            <div class="text-center">
                <p class="text-body-secondary">Pihak Pertama,</p>
                <p class="fw-bold text-body mt-1">PT DEPO LOGISTIK NUSANTARA</p>
                <div class="h-20 d-flex align-items-center justify-content-center text-light fst-italic fs-2xs">
                    (Meterai & Tanda Tangan)
                </div>
                <p class="fw-bold text-body text-decoration-underline">Direktur Operasional Depo</p>
                <p class="fs-2xs text-body-secondary">Tgl: {{ date('d F Y', strtotime($contract['start_date'])) }}</p>
            </div>

            <div class="text-center">
                <p class="text-body-secondary">Pihak Kedua,</p>
                <p class="fw-bold text-body mt-1">{{ $contract['customer_name'] }}</p>
                <div class="h-20 d-flex align-items-center justify-content-center text-light fst-italic fs-2xs">
                    (Tanda Tangan & Cap Perusahaan)
                </div>
                <p class="fw-bold text-body text-decoration-underline">{{ $contract['pic_name'] ?? 'Authorized Representative' }}</p>
                <p class="fs-2xs text-body-secondary">Tgl: {{ date('d F Y', strtotime($contract['start_date'])) }}</p>
            </div>
        </div>

        <!-- Document Footer -->
        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-2xs text-body-secondary">
            <span>Dicetak secara elektronik melalui Sistem Terpadu Depo Super Admin</span>
            <span>Ref ID: {{ $contract['contract_number'] }} | Halaman 1 dari 1</span>
        </div>

    </div>

</body>
</html>
