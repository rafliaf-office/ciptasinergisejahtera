<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surat Jalan / Bukti Mutasi Gudang - {{ $movement->movement_number }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @media print {
      body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body class="bg-body-tertiary text-body p-3 p-md-5">

  {{-- Print Bar --}}
  <div class="max-w-3xl mx-auto mb-3 no-print d-flex align-items-center justify-content-between bg-body p-3 rounded-4 shadow-sm border-secondary-subtle">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('super.warehouse.movements') }}" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-xs fw-semibold">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Mutasi
      </a>
      <span class="fs-xs text-body-secondary">Pratinjau Surat Jalan & Bukti Mutasi Barang</span>
    </div>
    <button onclick="window.print()" class="px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-bold shadow-sm d-flex align-items-center gap-2">
      <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
    </button>
  </div>

  {{-- Document Sheet --}}
  <div class="max-w-3xl mx-auto bg-body p-3 p-md-5 rounded-4 shadow-lg border-secondary-subtle print:border-none print:shadow-none print:rounded-none">
    
    {{-- Letterhead / Kop Surat --}}
    <div class="border d-flex align-items-center justify-content-between border-b-2 border-secondary-subtle pb-3 mb-3">
      <div class="d-flex align-items-center gap-3">
        <div class="h-12 w-12 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center fw-bold fs-4">
          CSS
        </div>
        <div>
          <h1 class="fs-6 fw-bold text-body">PT CIPTA SINERGI SEJAHTERA</h1>
          <p class="fs-2xs fw-medium text-body-secondary">Surabaya Integrated Logistics & Warehouse Terminal</p>
        </div>
      </div>
      <div class="text-end">
        <span class="d-inline-block px-3 py-1 rounded-pill fs-xs font-monospace fw-bold surface-soft-indigo text-indigo border-primary-subtle">
          {{ $movement->movement_number }}
        </span>
        <div class="fs-2xs text-body-secondary mt-1 font-monospace">Tgl: {{ $movement->movement_date ? $movement->movement_date->format('d/m/Y H:i') : date('d/m/Y') }}</div>
      </div>
    </div>

    {{-- Title Document --}}
    <div class="text-center my-3">
      <h2 class="fs-6 fw-bold text-body text-uppercase">
        {{ $movement->type === 'inbound' ? 'BUKTI PENERIMAAN BARANG GUDANG (GOODS RECEIPT NOTE)' : ($movement->type === 'outbound' ? 'SURAT JALAN PENGELUARAN BARANG (DELIVERY ORDER)' : 'BUKTI TRANSFER INTERNAL BARANG') }}
      </h2>
      <p class="fs-xs font-monospace text-body-secondary">NO. DOKUMEN: {{ $movement->movement_number }}</p>
    </div>

    {{-- Transaction Metadata Grid --}}
    <div class="d-grid bs-cols-2 gap-3 p-3 rounded-4 bg-body-tertiary border-secondary-subtle fs-xs mb-3">
      <div>
        <table class="w-100 bs-stack-1">
          <tr>
            <td class="w-28 text-body-secondary">Customer:</td>
            <td class="fw-bold text-body">{{ $movement->customer ? $movement->customer->name : ($movement->customer_name ?? '-') }}</td>
          </tr>
          <tr>
            <td class="text-body-secondary">Fasilitas Gudang:</td>
            <td class="fw-semibold text-body">{{ $movement->warehouse ? $movement->warehouse->name : 'Gudang Utama' }}</td>
          </tr>
          <tr>
            <td class="text-body-secondary">No. Referensi:</td>
            <td class="font-monospace text-body">{{ $movement->reference_no ?: '-' }}</td>
          </tr>
        </table>
      </div>

      <div>
        <table class="w-100 bs-stack-1">
          <tr>
            <td class="w-28 text-body-secondary">No. Truk:</td>
            <td class="font-monospace fw-bold text-body">{{ $movement->truck_number ?: '-' }}</td>
          </tr>
          <tr>
            <td class="text-body-secondary">Nama Supir:</td>
            <td class="fw-semibold text-body">{{ $movement->driver_name ?: '-' }}</td>
          </tr>
          <tr>
            <td class="text-body-secondary">Petugas / PIC:</td>
            <td class="text-body">{{ $movement->pic_operator ?: 'Staff Gudang' }}</td>
          </tr>
        </table>
      </div>
    </div>

    {{-- Locations from/to --}}
    <div class="d-grid bs-cols-2 gap-3 fs-xs mb-3 px-2">
      <div class="p-3 rounded-3 bg-body-tertiary border-secondary-subtle">
        <span class="text-body-secondary d-block fs-2xs fw-bold text-uppercase">Lokasi Asal (Origin):</span>
        <strong class="text-body mt-1 d-block">{{ $movement->location_from ?: '-' }}</strong>
      </div>
      <div class="p-3 rounded-3 bg-body-tertiary border-secondary-subtle">
        <span class="text-body-secondary d-block fs-2xs fw-bold text-uppercase">Lokasi Tujuan (Destination):</span>
        <strong class="text-body mt-1 d-block">{{ $movement->location_to ?: ($movement->warehouse ? $movement->warehouse->name : '-') }}</strong>
      </div>
    </div>

    {{-- Items Table --}}
    <div class="border-secondary-subtle rounded-3 overflow-hidden mb-3">
      <table class="w-100 text-start border-collapse fs-xs">
        <thead class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
          <tr>
            <th class="py-2 px-3 text-center w-12">No</th>
            <th class="py-2 px-3">Kode SKU</th>
            <th class="py-2 px-3">Nama Barang</th>
            <th class="py-2 px-3 text-center">Jumlah Kuantitas</th>
            <th class="py-2 px-3">Satuan</th>
          </tr>
        </thead>
        <tbody class="bs-divide-y">
          <tr>
            <td class="py-3 px-3 text-center fw-bold text-body-secondary">1</td>
            <td class="py-3 px-3 font-monospace fw-bold text-indigo">{{ $movement->sku ?: '-' }}</td>
            <td class="py-3 px-3">
              <strong class="text-body d-block">{{ $movement->item_name }}</strong>
              @if($movement->notes)
                <span class="fs-2xs text-body-secondary fst-italic d-block mt-1">Catatan: {{ $movement->notes }}</span>
              @endif
            </td>
            <td class="py-3 px-3 text-center fw-bold fs-sm text-body">
              {{ number_format($movement->quantity, 0, ',', '.') }}
            </td>
            <td class="py-3 px-3 fw-semibold text-body-secondary">{{ $movement->unit }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    {{-- Signatures --}}
    <div class="d-grid bs-cols-3 gap-3 text-center fs-xs mt-3 pt-3 border-top border-secondary-subtle">
      <div>
        <p class="fw-semibold text-body-secondary mb-3">Pengirim / Driver,</p>
        <div class="w-32 border-bottom border-secondary-subtle mx-auto"></div>
        <p class="fw-bold text-body mt-1">{{ $movement->driver_name ?: '( ........................ )' }}</p>
      </div>

      <div>
        <p class="fw-semibold text-body-secondary mb-3">Petugas Gudang,</p>
        <div class="w-32 border-bottom border-secondary-subtle mx-auto"></div>
        <p class="fw-bold text-body mt-1">{{ $movement->pic_operator ?: 'Staff WMS' }}</p>
      </div>

      <div>
        <p class="fw-semibold text-body-secondary mb-3">Penerima / Customer,</p>
        <div class="w-32 border-bottom border-secondary-subtle mx-auto"></div>
        <p class="fw-bold text-body mt-1">{{ $movement->customer ? $movement->customer->pic_name : '( ........................ )' }}</p>
      </div>
    </div>

  </div>

</body>
</html>
