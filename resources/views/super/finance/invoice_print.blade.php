<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #000;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .page-container {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 10mm 12mm 12mm 12mm;
            }
        }
    </style>
</head>
<body class="bg-body-tertiary text-body p-3 p-sm-5 min-vh-100">

    <!-- Top Action Bar (No Print) -->
    <div class="no-print max-w-4xl mx-auto mb-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body p-3 rounded-4 shadow-sm border-secondary-subtle">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('super.finance.invoices') }}" class="p-2 text-body-secondary rounded-3" title="Kembali ke Daftar">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="fs-sm fw-bold text-body">Cetak Faktur Tagihan</h1>
                <p class="fs-xs text-body-secondary">{{ $invoice['invoice_number'] }} &bull; {{ $invoice['customer_name'] }}</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('super.finance.invoice_edit', $invoice['id']) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                <i class="fa-solid fa-pen-to-square fs-xs"></i>
                <span>Edit Data</span>
            </a>
            <button type="button" onclick="window.print()" class="d-inline-flex align-items-center gap-2 px-3 py-2 btn-indigo text-white fs-xs fw-bold rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Download PDF</span>
            </button>
        </div>
    </div>

    <!-- Official Invoice Document Sheet (Exact Replica of Sample Invoice) -->
    <div class="page-container max-w-4xl mx-auto bg-body p-3 p-sm-5 shadow-lg border-secondary-subtle position-relative overflow-hidden d-flex flex-column justify-content-between text-[11.5px] lh-base text-body" style="min-height: 1080px;">
        
        <div>
            <!-- 1. Header: Title "INVOICE" on Left & Official Logo on Right -->
            <div class="d-flex align-items-start justify-content-between pb-3 border-b-2 border-black">
                <div>
                    <h1 class="fs-1 fw-bold text-body text-uppercase">INVOICE</h1>
                </div>
                <div class="d-flex align-items-center gap-2 text-end">
                    <img src="{{ asset('images/CSS _ logo with text.png') }}" onerror="this.onerror=null; this.src='{{ asset('images/your-company-logo-with-text.png') }}'" alt="PT. CIPTA SINERGI SEJAHTERA" class="h-11 h-13 object-contain" />
                </div>
            </div>

            <!-- 2. Info Strip: Nomor, Tanggal, NPWP -->
            <div class="py-2 border-b-2 border-black d-grid bs-cols-12 text-[11.5px] gap-2 align-items-center">
                <div class="bs-col-span-5 d-flex align-items-center">
                    <span class="w-16 fw-normal">Nomor</span>
                    <span class="fw-normal me-2">:</span>
                    <span class="fw-normal">{{ $invoice['invoice_number'] }}</span>
                </div>
                <div class="bs-col-span-3 d-flex align-items-center">
                    <span class="fw-normal">Tanggal :</span>
                    <span class="fw-normal ms-1">{{ date('d F Y', strtotime($invoice['issue_date'])) }}</span>
                </div>
                <div class="bs-col-span-4 d-flex align-items-center justify-content-end">
                    <span class="fw-normal">NPWP :</span>
                    <span class="fw-normal ms-1">{{ $settings['company_npwp'] ?? '70.202.712.9-609.000' }}</span>
                </div>
            </div>

            <!-- 3. Ditagihkan Ke & Job Information -->
            <div class="py-2 text-[11.5px] bs-stack-1">
                <div class="d-flex align-items-center">
                    <span class="w-36 fw-normal">Ditagihkan ke</span>
                    <span class="fw-normal me-3">:</span>
                    <span class="fw-bold text-body text-uppercase">{{ $invoice['customer_name'] }}</span>
                </div>
                <div class="d-flex align-items-center text-[10.5px]">
                    <span class="w-36 fw-normal">JOB NUMBER</span>
                    <span class="fw-normal me-3">:</span>
                    <span class="fw-normal">{{ $invoice['job_number'] ?? '' }}</span>
                </div>
                <div class="d-flex align-items-center text-[10.5px]">
                    <span class="w-36 fw-normal">JOB &amp; VESSEL NAME</span>
                    <span class="fw-normal me-3">:</span>
                    <span class="fw-normal">{{ $invoice['vessel_name'] ?? '' }}</span>
                </div>
                <div class="d-flex align-items-center text-[10.5px]">
                    <span class="w-36 fw-normal">CARGO PARTY</span>
                    <span class="fw-normal me-3">:</span>
                    <span class="fw-normal">{{ $invoice['cargo_party'] ?? '' }}</span>
                </div>
            </div>

            <!-- 4. Main Work Items Table (Grouped 2-Tier Headers: Kerja vs Jumlah Total) -->
            <div class="border border-2 border-black mt-1 overflow-x-auto">
                <table class="w-100 text-start border-collapse fs-2xs">
                    <thead>
                        <!-- Tier 1 Header: Kerja vs Jumlah Total -->
                        <tr class="border-bottom border-black text-center fw-bold">
                            <th colspan="3" class="py-1 px-2 border-end border-black">Kerja</th>
                            <th colspan="3" class="py-1 px-2">Jumlah Total</th>
                        </tr>
                        <!-- Tier 2 Header: Columns -->
                        <tr class="border-b-2 border-black fw-bold text-center">
                            <th class="py-1 px-2 border-end border-black w-6/12 text-center">Deskripsi</th>
                            <th class="py-1 px-2 border-end border-black w-1/12 text-center">Quantity</th>
                            <th class="py-1 px-2 border-end border-black w-1.5/12 text-center">Harga</th>
                            <th class="py-1 px-2 border-end border-black w-1.5/12 text-center">Sebelum PPN</th>
                            <th class="py-1 px-2 border-end border-black w-1/12 text-center">PPN</th>
                            <th class="py-1 px-2 w-1.5/12 text-center">Sesudah PPN</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @php
                            $taxRate = (float)($invoice['tax_rate'] ?? 11);
                        @endphp
                        @forelse($invoice['items'] as $item)
                            @php
                                $lineQty = (float)($item['quantity'] ?? 0);
                                $linePrice = (float)($item['unit_price'] ?? 0);
                                $lineSubtotal = (float)($item['total_price'] ?? ($lineQty * $linePrice));
                                $linePpn = round($lineSubtotal * ($taxRate / 100));
                                $lineTotalWithTax = $lineSubtotal + $linePpn;
                            @endphp
                            <tr class="fs-2xs lh-sm">
                                <td class="py-1 px-2 border-end border-black fw-normal">{{ $item['description'] }}</td>
                                <td class="py-1 px-2 border-end border-black text-center fw-normal">{{ $lineQty > 0 ? number_format($lineQty, 0, ',', '.') : '-' }}</td>
                                <td class="py-1 px-2 border-end border-black text-end fw-normal">Rp{{ number_format($linePrice, 0, ',', '.') }}</td>
                                <td class="py-1 px-2 border-end border-black text-end fw-normal">{{ $lineSubtotal > 0 ? 'Rp' . number_format($lineSubtotal, 0, ',', '.') : 'Rp -' }}</td>
                                <td class="py-1 px-2 border-end border-black text-end fw-normal">{{ $linePpn > 0 ? 'Rp' . number_format($linePpn, 0, ',', '.') : 'Rp -' }}</td>
                                <td class="py-1 px-2 text-end fw-normal">{{ $lineTotalWithTax > 0 ? 'Rp' . number_format($lineTotalWithTax, 0, ',', '.') : 'Rp -' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-3 text-center text-body-secondary">Tidak ada rincian item.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($invoice['items']) < 8)
                    <!-- Empty Space Extender for authentic document height -->
                    <tbody>
                        <tr>
                            <td class="h-32 border-end border-black"></td>
                            <td class="h-32 border-end border-black"></td>
                            <td class="h-32 border-end border-black"></td>
                            <td class="h-32 border-end border-black"></td>
                            <td class="h-32 border-end border-black"></td>
                            <td class="h-32"></td>
                        </tr>
                    </tbody>
                    @endif
                </table>
            </div>

            <!-- 5. Instructions (Mohon transfer ke) -->
            <div class="border-x-2 border-b-2 border-black p-2 fs-2xs bs-stack-1 lh-sm">
                <div>Mohon transfer ke :</div>
                <div>1. {{ $invoice['bank_name'] ?? 'Bank BRI' }}</div>
                <div>No. Rekening (IDR) : {{ $invoice['bank_account'] ?? ($settings['bank_bri_acc'] ?? '0328 - 01 - 001835 - 56 - 1') }}</div>
                <div>{{ $invoice['bank_holder'] ?? 'CIPTA SINERGI SEJAHTERA' }}</div>
            </div>
        </div>

        <!-- 6. Bottom 3-Box Grid: Ketentuan, Signature & Totals -->
        <div class="border border-2 border-top-0 border-black d-grid bs-cols-12 text-[10.5px] align-items-stretch mt-0">
            
            <!-- Box 1 (Cols 5): Ketentuan -->
            <div class="bs-col-span-5 p-2 border-r-2 border-black bs-stack-2">
                <div class="fw-bold">Ketentuan :</div>
                <div class="bs-stack-1 fs-2xs lh-sm text-body">
                    @php
                        $terms = explode("\n", $invoice['terms_and_conditions'] ?? ($settings['invoice_terms'] ?? ""));
                    @endphp
                    @foreach($terms as $termLine)
                        @if(trim($termLine))
                            <div>{{ $termLine }}</div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Box 2 (Cols 3): Signature & Stempel Direktur -->
            <div class="bs-col-span-3 p-2 border-r-2 border-black d-flex flex-column align-items-center justify-content-between text-center position-relative">
                <div class="w-100 flex-grow-1 d-flex align-items-center justify-content-center position-relative min-h-[75px]">
                    <!-- CSS Stempel & Signature Graphic Overlay -->
                    <div class="position-relative d-flex align-items-center justify-content-center">
                        <div class="w-16 h-16 rounded-pill border border-2 border-info-subtle text-blue-700/80 d-flex flex-column align-items-center justify-content-center p-1 text-center pe-none">
                            <span class="text-[7.5px] fw-bold text-uppercase lh-1">PT CIPTA SINERGI</span>
                            <i class="fa-solid fa-link fs-xs my-1 text-primary"></i>
                            <span class="text-[7.5px] fw-bold text-uppercase lh-1">SEJAHTERA</span>
                        </div>
                        <svg class="position-absolute w-28 h-14 text-body opacity-90 -rotate-6 pe-none" viewBox="0 0 100 40">
                            <path d="M 10,25 Q 30,5 50,20 T 90,15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M 25,30 Q 45,15 65,30 T 95,25" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>
                <div class="w-100 pt-1 text-center">
                    <div class="fw-bold text-[10.5px] text-decoration-underline text-uppercase text-body">
                        {{ $invoice['director_name'] ?? ($settings['director_name'] ?? 'I KADEK KERTHA LAKSANA') }}
                    </div>
                    <div class="text-[9.5px] text-body">
                        {{ $invoice['director_title'] ?? ($settings['director_title'] ?? 'Direktur') }}
                    </div>
                </div>
            </div>

            <!-- Box 3 (Cols 4): Summary Totals -->
            <div class="bs-col-span-4 p-2 d-flex flex-column justify-content-between text-[10.5px] bs-stack-2">
                <div class="d-flex justify-content-between">
                    <span class="fs-2xs">Jumlah Total Sebelum PPN</span>
                    <span class="fw-normal">Rp {{ number_format($invoice['subtotal'], 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="fs-2xs">Jumlah PPN</span>
                    <span class="fw-normal">Rp {{ number_format($invoice['tax_amount'], 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="fs-2xs">Jumlah Total Setelah PPN</span>
                    <span class="fw-normal">Rp {{ number_format(($invoice['subtotal'] ?? 0) + ($invoice['tax_amount'] ?? 0), 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="fs-2xs">Lain-Lain</span>
                    <span class="fw-normal">
                        @if(($invoice['other_fees'] ?? 0) > 0)
                            Rp {{ number_format($invoice['other_fees'], 0, ',', '.') }}
                        @endif
                    </span>
                </div>
                <div class="d-flex justify-content-between fw-bold pt-2 border-top border-black text-[11.5px]">
                    <span>Grand Total</span>
                    <span>Rp {{ number_format($invoice['grand_total'], 0, ',', '.') }}</span>
                </div>
            </div>

        </div>

    </div>

    @if(!empty($invoice['daily_breakdown']) && !empty($invoice['daily_breakdown']['containers']))
        @php
            $bd = $invoice['daily_breakdown'];
            $activeDays = collect($bd['daily_rows'] ?? [])->filter(fn($d) => ($d['total_boxes'] ?? 0) > 0)->values();
        @endphp
        <!-- Lampiran Rincian Per Hari & Per Container Delivery (1 Prefix Receiving & Delivery) -->
        <div class="page-container max-w-4xl mx-auto bg-body p-3 p-sm-5 shadow-lg border-secondary-subtle mt-3 text-[10.5px] lh-base text-body" style="page-break-before: always;">
            <div class="d-flex align-items-start justify-content-between pb-3 border-b-2 border-black mb-3">
                <div>
                    <h2 class="fs-5 fw-bold text-uppercase">LAMPIRAN RINCIAN HARIAN CONTAINER DELIVERY</h2>
                    <p class="fs-2xs fw-semibold text-body-secondary">
                        Tagihan LOLO &amp; Storage Box Container (Siklus 1 Prefix Receiving &amp; Delivery) &bull; {{ $bd['period_label'] ?? '' }}
                    </p>
                </div>
                <div class="text-end text-[10.5px]">
                    <div class="fw-bold">{{ $invoice['invoice_number'] }}</div>
                    <div>Customer: <span class="fw-bold">{{ $invoice['customer_name'] }}</span></div>
                    <div>Total Siklus Selesai: <span class="fw-bold">{{ $bd['total_boxes'] ?? 0 }} Box ({{ number_format($bd['total_teus'] ?? 0, 0, ',', '.') }} TEUs)</span></div>
                </div>
            </div>

            <!-- A. Rekapitulasi Per Hari Delivery -->
            <div class="mb-3">
                <div class="fw-bold text-uppercase fs-2xs mb-2">A. Rekapitulasi Tagihan Per Hari Delivery ({{ $bd['period_label'] ?? '' }})</div>
                <table class="w-100 border-collapse border border-black fs-2xs">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-black fw-bold text-center">
                            <th class="border-end border-black py-1 px-2 text-start">Tanggal Delivery</th>
                            <th class="border-end border-black py-1 px-1">20' Full</th>
                            <th class="border-end border-black py-1 px-1">40' Full</th>
                            <th class="border-end border-black py-1 px-1">20' Empty</th>
                            <th class="border-end border-black py-1 px-1">40' Empty</th>
                            <th class="border-end border-black py-1 px-1">Total Box</th>
                            <th class="border-end border-black py-1 px-2 text-end">Biaya LOLO (Lift-Off + On)</th>
                            <th class="border-end border-black py-1 px-1">Hari Storage</th>
                            <th class="border-end border-black py-1 px-2 text-end">Biaya Storage Box</th>
                            <th class="py-1 px-2 text-end">Subtotal Harian</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @foreach($activeDays as $dayRow)
                            @php
                                $dayStorageDays = array_sum($dayRow['storage_days'] ?? []);
                            @endphp
                            <tr>
                                <td class="border-end border-black py-1 px-2 fw-semibold">{{ $dayRow['date_label'] }}</td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $dayRow['counts']['full_20'] ?: '-' }}</td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $dayRow['counts']['full_40'] ?: '-' }}</td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $dayRow['counts']['empty_20'] ?: '-' }}</td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $dayRow['counts']['empty_40'] ?: '-' }}</td>
                                <td class="border-end border-black py-1 px-1 text-center fw-bold">{{ $dayRow['total_boxes'] }}</td>
                                <td class="border-end border-black py-1 px-2 text-end">Rp {{ number_format($dayRow['lolo_total'], 0, ',', '.') }}</td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $dayStorageDays }} Hr</td>
                                <td class="border-end border-black py-1 px-2 text-end">Rp {{ number_format($dayRow['storage_total'], 0, ',', '.') }}</td>
                                <td class="py-1 px-2 text-end fw-bold">Rp {{ number_format($dayRow['day_total'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-black bg-body-tertiary fw-bold">
                            <td class="border-end border-black py-2 px-2">TOTAL PERIODE</td>
                            <td class="border-end border-black py-2 px-1 text-center">{{ $bd['counts']['full_20'] ?? 0 }}</td>
                            <td class="border-end border-black py-2 px-1 text-center">{{ $bd['counts']['full_40'] ?? 0 }}</td>
                            <td class="border-end border-black py-2 px-1 text-center">{{ $bd['counts']['empty_20'] ?? 0 }}</td>
                            <td class="border-end border-black py-2 px-1 text-center">{{ $bd['counts']['empty_40'] ?? 0 }}</td>
                            <td class="border-end border-black py-2 px-1 text-center">{{ $bd['total_boxes'] ?? 0 }} Box</td>
                            <td class="border-end border-black py-2 px-2 text-end">Rp {{ number_format($bd['total_lolo'] ?? 0, 0, ',', '.') }}</td>
                            <td class="border-end border-black py-2 px-1 text-center">{{ array_sum($bd['storage_days'] ?? []) }} Hr</td>
                            <td class="border-end border-black py-2 px-2 text-end">Rp {{ number_format($bd['total_storage'] ?? 0, 0, ',', '.') }}</td>
                            <td class="py-2 px-2 text-end">Rp {{ number_format($bd['subtotal'] ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- B. Rincian Per Container Delivery (1 Prefix Receiving & Delivery) -->
            <div>
                <div class="fw-bold text-uppercase fs-2xs mb-2">B. Detail Setiap Container Delivery (1 Prefix Receiving &amp; Delivery)</div>
                <table class="w-100 border-collapse border border-black text-[9.5px]">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-black fw-bold text-center">
                            <th class="border-end border-black py-1 px-1 w-8">No</th>
                            <th class="border-end border-black py-1 px-2 text-start">Tgl Delivery</th>
                            <th class="border-end border-black py-1 px-2 text-start">No. Kontainer (Prefix)</th>
                            <th class="border-end border-black py-1 px-1">Size / Status</th>
                            <th class="border-end border-black py-1 px-2">Tgl Receiving (In)</th>
                            <th class="border-end border-black py-1 px-2">Tgl Delivery (Out)</th>
                            <th class="border-end border-black py-1 px-1">Hari Storage</th>
                            <th class="border-end border-black py-1 px-2 text-end">LOLO (Off + On)</th>
                            <th class="border-end border-black py-1 px-2 text-end">Storage Box</th>
                            <th class="py-1 px-2 text-end">Total (Sebelum PPN)</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @foreach($bd['containers'] as $idx => $c)
                            <tr>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $idx + 1 }}</td>
                                <td class="border-end border-black py-1 px-2">{{ $c['tanggal_delivery_label'] ?? $c['tanggal_delivery'] }}</td>
                                <td class="border-end border-black py-1 px-2 font-monospace fw-bold">
                                    {{ $c['container_number'] }}
                                    @if(($c['cycle_number'] ?? 1) > 1)
                                        <span class="text-[8.5px] fw-normal">(Siklus #{{ $c['cycle_number'] }})</span>
                                    @endif
                                </td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $c['size_type_label'] }}</td>
                                <td class="border-end border-black py-1 px-2 text-center">{{ $c['tanggal_receiving'] }}</td>
                                <td class="border-end border-black py-1 px-2 text-center">{{ $c['tanggal_delivery'] }}</td>
                                <td class="border-end border-black py-1 px-1 text-center">{{ $c['billable_days'] }} Hari</td>
                                <td class="border-end border-black py-1 px-2 text-end">Rp {{ number_format($c['lolo_total'], 0, ',', '.') }}</td>
                                <td class="border-end border-black py-1 px-2 text-end">Rp {{ number_format($c['storage_total'], 0, ',', '.') }}</td>
                                <td class="py-1 px-2 text-end fw-semibold">Rp {{ number_format($c['grand_subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</body>
</html>
