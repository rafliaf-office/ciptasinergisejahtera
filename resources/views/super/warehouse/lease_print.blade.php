<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perjanjian Sewa Gudang - {{ $lease->lease_number }}</title>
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
  <div class="max-w-4xl mx-auto mb-3 no-print d-flex align-items-center justify-content-between bg-body p-3 rounded-4 shadow-sm border-secondary-subtle">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('super.warehouse.leases') }}" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-xs fw-semibold">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Sewa
      </a>
      <span class="fs-xs text-body-secondary">Pratinjau Dokumen Kontrak Sewa Gudang</span>
    </div>
    <div class="d-flex align-items-center gap-2">
      <button onclick="window.print()" class="px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-bold shadow-sm d-flex align-items-center gap-2">
        <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
      </button>
    </div>
  </div>

  {{-- Document Sheet --}}
  <div class="max-w-4xl mx-auto bg-body p-3 p-md-5 rounded-4 shadow-lg border-secondary-subtle print:border-none print:shadow-none print:rounded-none">
    
    {{-- Letterhead / Kop Surat --}}
    <div class="border d-flex align-items-center justify-content-between border-b-2 border-secondary-subtle pb-3 mb-3">
      <div class="d-flex align-items-center gap-3">
        <div class="h-16 w-16 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center fw-bold fs-3">
          CSS
        </div>
        <div>
          <h1 class="fs-4 fw-bold text-body">PT CIPTA SINERGI SEJAHTERA</h1>
          <p class="fs-xs fw-semibold text-body-secondary">Container Depo & Integrated Logistics Warehousing Solutions</p>
          <p class="fs-2xs text-body-secondary">Jl. Prapat Kurung Selatan No. 12, Tanjung Perak, Surabaya • Telp: (031) 329-8811</p>
        </div>
      </div>
      <div class="text-end">
        <span class="d-inline-block px-3 py-1 rounded-pill fs-xs font-monospace fw-bold surface-soft-indigo text-indigo border-primary-subtle">
          {{ $lease->lease_number }}
        </span>
        <div class="fs-2xs text-body-secondary mt-1">Status: <strong class="text-success text-uppercase">{{ $lease->status }}</strong></div>
      </div>
    </div>

    {{-- Title --}}
    <div class="text-center my-3">
      <h2 class="fs-5 fw-bold text-body text-uppercase">SURAT PERJANJIAN SEWA FASILITAS PERGUDANGAN</h2>
      <p class="fs-xs font-monospace text-body-secondary mt-1">NOMOR KONTRAK: {{ $lease->lease_number }}</p>
    </div>

    {{-- Parties Information --}}
    <div class="bs-stack-3 fs-xs lh-lg mb-3">
      <p>Pada hari ini, disepakati perjanjian sewa fasilitas pergudangan antara pihak-pihak sebagai berikut:</p>
      
      <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3 p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
        {{-- First Party --}}
        <div>
          <div class="fw-bold text-body text-uppercase fs-2xs mb-2 text-indigo">PIHAK PERTAMA (PENGELOLA GUDANG):</div>
          <table class="w-100 fs-xs bs-stack-1">
            <tr>
              <td class="w-24 text-body-secondary">Nama Badan:</td>
              <td class="fw-bold text-body">PT Cipta Sinergi Sejahtera</td>
            </tr>
            <tr>
              <td class="text-body-secondary">Alamat:</td>
              <td class="text-body-secondary">Jl. Prapat Kurung Selatan No. 12, Tanjung Perak, Surabaya</td>
            </tr>
            <tr>
              <td class="text-body-secondary">Telepon:</td>
              <td class="text-body-secondary">(031) 329-8811 / +62 812-3456-7890</td>
            </tr>
          </table>
        </div>

        {{-- Second Party --}}
        <div>
          <div class="fw-bold text-body text-uppercase fs-2xs mb-2 text-indigo">PIHAK KEDUA (PENYEWA):</div>
          <table class="w-100 fs-xs bs-stack-1">
            <tr>
              <td class="w-24 text-body-secondary">Nama Perusahaan:</td>
              <td class="fw-bold text-body">{{ $lease->customer ? $lease->customer->name : $lease->customer_name }}</td>
            </tr>
            <tr>
              <td class="text-body-secondary">Kode Customer:</td>
              <td class="font-monospace text-body-secondary">{{ $lease->customer ? $lease->customer->customer_code : '-' }}</td>
            </tr>
            <tr>
              <td class="text-body-secondary">PIC Penyewa:</td>
              <td class="text-body-secondary">{{ $lease->customer ? $lease->customer->pic_name : ($lease->pic_name ?? '-') }}</td>
            </tr>
            <tr>
              <td class="text-body-secondary">Telepon / Email:</td>
              <td class="text-body-secondary">{{ $lease->customer ? $lease->customer->phone : ($lease->pic_phone ?? '-') }}</td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    {{-- Lease Specifications & Commercial Terms --}}
    <div class="mb-3">
      <h3 class="fs-xs fw-bold text-body text-uppercase mb-2 border-bottom border-secondary-subtle pb-1">
        PASAL 1: OBJEK SEWA & SPESIFIKASI RUANG GUDANG
      </h3>
      <table class="w-100 fs-xs border-secondary-subtle rounded-3 overflow-hidden mb-3">
        <tbody class="bs-divide-y">
          <tr class="bg-body-tertiary">
            <td class="py-2 px-3 fw-semibold text-body-secondary w-1/3">Fasilitas Gudang</td>
            <td class="py-2 px-3 fw-bold text-body">{{ $lease->warehouse ? $lease->warehouse->name : ($lease->warehouse_name ?? 'Gudang Utama') }}</td>
          </tr>
          <tr>
            <td class="py-2 px-3 fw-semibold text-body-secondary">Alokasi Zona / Ruang / Blok</td>
            <td class="py-2 px-3 fw-bold text-body">{{ $lease->zone_or_space_name ?? 'Area Khusus Standar' }}</td>
          </tr>
          <tr class="bg-body-tertiary">
            <td class="py-2 px-3 fw-semibold text-body-secondary">Tipe Skema Sewa</td>
            <td class="py-2 px-3 text-body fw-semibold">{{ $lease->lease_type }}</td>
          </tr>
          <tr>
            <td class="py-2 px-3 fw-semibold text-body-secondary">Luas Area & Kapasitas Disewa</td>
            <td class="py-2 px-3 text-body fw-bold">
              @if($lease->allocated_area_m2 > 0)
                {{ number_format($lease->allocated_area_m2, 0, ',', '.') }} m² (Meter Persegi)
              @endif
              @if($lease->allocated_pallet_count > 0)
                • {{ number_format($lease->allocated_pallet_count) }} Pallet Position
              @endif
            </td>
          </tr>
          <tr class="bg-body-tertiary">
            <td class="py-2 px-3 fw-semibold text-body-secondary">Masa Berlaku Kontrak</td>
            <td class="py-2 px-3 text-body fw-bold">
              {{ $lease->start_date ? $lease->start_date->format('d F Y') : '-' }} s/d {{ $lease->end_date ? $lease->end_date->format('d F Y') : '-' }}
            </td>
          </tr>
        </tbody>
      </table>

      <h3 class="fs-xs fw-bold text-body text-uppercase mb-2 border-bottom border-secondary-subtle pb-1 mt-3">
        PASAL 2: TARIF SEWA & SKEMA PEMBAYARAN
      </h3>
      <table class="w-100 fs-xs border-secondary-subtle rounded-3 overflow-hidden mb-3">
        <tbody class="bs-divide-y">
          <tr class="bg-body-tertiary">
            <td class="py-2 px-3 fw-semibold text-body-secondary w-1/3">Tarif Sewa Satuan</td>
            <td class="py-2 px-3 fw-bold text-body">Rp {{ number_format($lease->rate_per_unit, 0, ',', '.') }} / {{ $lease->billing_period }}</td>
          </tr>
          <tr>
            <td class="py-2 px-3 fw-semibold text-body-secondary">Total Nilai Kontrak Sewa</td>
            <td class="py-2 px-3 fw-bold text-indigo fs-sm">Rp {{ number_format($lease->total_rate, 0, ',', '.') }}</td>
          </tr>
          <tr class="bg-body-tertiary">
            <td class="py-2 px-3 fw-semibold text-body-secondary">Uang Jaminan (Deposit)</td>
            <td class="py-2 px-3 text-body fw-bold">Rp {{ number_format($lease->deposit_amount, 0, ',', '.') }}</td>
          </tr>
          <tr>
            <td class="py-2 px-3 fw-semibold text-body-secondary">Status Pembayaran</td>
            <td class="py-2 px-3 fw-bold text-success text-uppercase">{{ $lease->payment_status }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    {{-- Terms & Conditions --}}
    <div class="mb-3">
      <h3 class="fs-xs fw-bold text-body text-uppercase mb-2 border-bottom border-secondary-subtle pb-1">
        PASAL 3: SYARAT & KETENTUAN KHUSUS
      </h3>
      <div class="fs-2xs text-body-secondary bs-stack-2 lh-lg p-3 rounded-3 bg-body-tertiary border-secondary-subtle">
        <p>1. Pihak Pertama berkewajiban menyediakan fasilitas pergudangan dalam kondisi layak operasional, keamanan 24 jam, dan akses operasional forklift sesuai jadwal kerja.</p>
        <p>2. Pihak Kedua dilarang menyimpan barang terlarang, narkotika, senjata tajam/api tanpa izin, atau bahan berbahaya non-terdeklarasi.</p>
        <p>3. Pembayaran biaya sewa wajib ditransfer sesuai siklus penagihan resmi PT Cipta Sinergi Sejahtera paling lambat 7 hari kerja sejak tanggal invoice diterbitkan.</p>
        @if($lease->terms_and_conditions)
          <p class="fw-medium text-body mt-2"><strong>Ketentuan Tambahan:</strong><br>{!! nl2br(e($lease->terms_and_conditions)) !!}</p>
        @endif
      </div>
    </div>

    {{-- Signature Blocks --}}
    <div class="d-grid bs-cols-2 gap-3 text-center fs-xs mt-3 pt-3 border-top border-secondary-subtle">
      <div>
        <p class="fw-semibold text-body-secondary mb-3">PIHAK PERTAMA,<br><strong>PT CIPTA SINERGI SEJAHTERA</strong></p>
        <div class="w-44 border-bottom border-secondary-subtle mx-auto"></div>
        <p class="fw-bold text-body mt-1">Kepala Divisi Pergudangan / Depo</p>
      </div>

      <div>
        <p class="fw-semibold text-body-secondary mb-3">PIHAK KEDUA,<br><strong>{{ $lease->customer ? $lease->customer->name : $lease->customer_name }}</strong></p>
        <div class="w-44 border-bottom border-secondary-subtle mx-auto"></div>
        <p class="fw-bold text-body mt-1">{{ $lease->customer ? ($lease->customer->pic_name ?? 'Direktur / Pimpinan') : 'Penyewa' }}</p>
      </div>
    </div>

  </div>

</body>
</html>
