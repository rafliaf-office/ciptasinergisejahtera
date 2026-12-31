@extends('layouts.super-main')

@section('title', 'Sewa Gudang & Manajemen Rental')

@section('super_content')
<div class="bs-stack-4">

  {{-- Notification Alerts --}}
  {{-- Header --}}
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <div>
      <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-indigo text-uppercase mb-1">
        <i class="fa-solid fa-file-signature"></i>
        <span>Warehouse Lease & Rental Contracts</span>
      </div>
      <h1 class="fs-3 fw-bold text-body">Manajemen Sewa Gudang</h1>
      <p class="fs-sm text-body-secondary mt-1">Pengelolaan kontrak sewa ruang, pallet racking, dan billing sewa gudang pelanggan.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" onclick="openCreateLeaseModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-plus"></i>
        <span>Buat Kontrak Sewa Baru</span>
      </button>
    </div>
  </div>

  {{-- Top KPI Cards Grid --}}
  <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Kontrak</span>
      <div class="fs-3 fw-bold text-body mt-1">{{ number_format($totalLeasesCount) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Semua riwayat sewa</p>
    </div>
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-success text-uppercase">Sewa Aktif</span>
      <div class="fs-3 fw-bold text-success mt-1">{{ number_format($activeLeasesCount) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Kontrak sedang berjalan</p>
    </div>
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-warning text-uppercase">Hampir Berakhir</span>
      <div class="fs-3 fw-bold text-warning mt-1">{{ number_format($expiringLeasesCount) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Jatuh tempo dlm ≤ 30 hari</p>
    </div>
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-indigo text-uppercase">Total Area Sewa</span>
      <div class="fs-3 fw-bold text-indigo mt-1">{{ number_format($totalAreaLeasedM2, 0, ',', '.') }} <span class="fs-xs fw-normal text-body-secondary">m²</span></div>
      <p class="fs-2xs text-body-secondary mt-1">Nilai: Rp {{ number_format($totalActiveRevenue / 1000000, 1, ',', '.') }} Jt</p>
    </div>
  </div>

  {{-- Filter & Search Form --}}
  <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <form method="GET" action="{{ route('super.warehouse.leases') }}" class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
      
      <div class="position-relative bs-lg-col-span-2">
        <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"></i>
        <input autocomplete="off" type="text" name="search" value="{{ request('search') }}" placeholder="Cari No Kontrak, Judul, Customer, Ruang..." class="w-100 ps-3 pe-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
      </div>

      <div>
        <select name="customer_id" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Customer</option>
          @foreach($customers as $cust)
            <option value="{{ $cust->customer_id }}" {{ request('customer_id') == $cust->customer_id ? 'selected' : '' }}>
              {{ $cust->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <select name="warehouse_id" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Gudang</option>
          @foreach($warehouses as $wh)
            <option value="{{ $wh->warehouse_id }}" {{ request('warehouse_id') == $wh->warehouse_id ? 'selected' : '' }}>
              {{ $wh->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="d-flex align-items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Status</option>
          <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="Hampir Berakhir" {{ request('status') == 'Hampir Berakhir' ? 'selected' : '' }}>Hampir Berakhir</option>
          <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
          <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        @if(request()->hasAny(['search', 'customer_id', 'warehouse_id', 'status']))
          <button type="button" data-href="{{ route('super.warehouse.leases') }}" class="bg-transparent p-2 rounded-3 border border-secondary-subtle text-body-secondary flex-shrink-0" title="Reset Filter">
            <i class="fa-solid fa-arrows-rotate fs-xs"></i>
          </button>
        @endif
      </div>

    </form>
  </div>

  {{-- Leases Table --}}
  <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
    <div class="table-responsive">
      <table class="w-100 text-start border-collapse text-nowrap">
        <thead>
          <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
            <th class="py-3 px-3">No. Kontrak Sewa</th>
            <th class="py-3 px-3">Customer Penyewa</th>
            <th class="py-3 px-3">Fasilitas & Alokasi Ruang</th>
            <th class="py-3 px-3">Tipe & Luas Sewa</th>
            <th class="py-3 px-3">Periode & Sisa Hari</th>
            <th class="py-3 px-3 text-end">Tarif & Nilai Kontrak</th>
            <th class="py-3 px-3 text-center">Status</th>
            <th class="py-3 px-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="bs-divide-y fs-xs">
          @forelse($leases as $lease)
            @php
              $badge = $lease->status_badge;
              $remaining = $lease->remaining_days;
            @endphp
            <tr class="">
              
              {{-- No Kontrak & Title --}}
              <td class="py-3 px-3 text-nowrap">
                <span class="font-monospace fw-bold text-indigo">{{ $lease->lease_number }}</span>
                <span class="fs-2xs text-body-secondary fw-medium d-block text-truncate max-w-[200px] mt-1" title="{{ $lease->title }}">{{ $lease->title }}</span>
              </td>

              {{-- Customer --}}
              <td class="py-3 px-3">
                @if($lease->customer)
                  <a href="{{ route('super.customer_detail', $lease->customer->customer_id) }}" class="fw-bold text-indigo d-block">
                    {{ $lease->customer->name }}
                  </a>
                  <span class="fs-2xs font-monospace text-body-secondary">{{ $lease->customer->customer_code }}</span>
                @else
                  <span class="fw-bold text-body">{{ $lease->customer_name }}</span>
                @endif
              </td>

              {{-- Fasilitas & Zona --}}
              <td class="py-3 px-3">
                <div class="fw-medium text-body">{{ $lease->warehouse ? $lease->warehouse->name : ($lease->warehouse_name ?? 'Gudang') }}</div>
                <div class="fs-2xs text-body-secondary mt-1 text-truncate max-w-[180px]">{{ $lease->zone_or_space_name ?? 'Area Standar' }}</div>
              </td>

              {{-- Tipe & Luas --}}
              <td class="py-3 px-3">
                <span class="fw-semibold text-body">{{ $lease->lease_type }}</span>
                <div class="fs-2xs text-body-secondary mt-1">
                  @if($lease->allocated_area_m2 > 0)
                    <strong>{{ number_format($lease->allocated_area_m2, 0, ',', '.') }} m²</strong>
                  @endif
                  @if($lease->allocated_pallet_count > 0)
                    • {{ number_format($lease->allocated_pallet_count) }} Pallet
                  @endif
                </div>
              </td>

              {{-- Periode & Sisa Hari --}}
              <td class="py-3 px-3 text-nowrap">
                <div class="text-body fw-medium">
                  {{ $lease->start_date ? $lease->start_date->format('d M Y') : '-' }} s/d {{ $lease->end_date ? $lease->end_date->format('d M Y') : '-' }}
                </div>
                <div class="mt-1">
                  @if($lease->status === 'Aktif')
                    @if($remaining < 0)
                      <span class="fs-2xs fw-bold text-body-secondary">Masa sewa telah selesai</span>
                    @elseif($remaining <= 14)
                      <span class="d-inline-flex align-items-center gap-1 fs-2xs fw-bold text-warning surface-soft-amber px-2 py-1 rounded-pill">
                        <i class="fa-solid fa-clock"></i> Sisa {{ $remaining }} Hari
                      </span>
                    @else
                      <span class="fs-2xs fw-semibold text-success">Sisa {{ $remaining }} Hari</span>
                    @endif
                  @else
                    <span class="fs-2xs text-body-secondary fw-normal">Status: {{ $lease->status }}</span>
                  @endif
                </div>
              </td>

              {{-- Tarif & Total --}}
              <td class="py-3 px-3 text-end text-nowrap">
                <div class="fw-bold text-body">
                  Rp {{ number_format($lease->total_rate, 0, ',', '.') }}
                </div>
                <div class="fs-2xs text-body-secondary">
                  @ Rp {{ number_format($lease->rate_per_unit, 0, ',', '.') }} / {{ $lease->billing_period }}
                </div>
              </td>

              {{-- Status --}}
              <td class="py-3 px-3 text-center text-nowrap">
                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                  {{ $badge['label'] }}
                </span>
                <div class="fs-2xs fw-semibold mt-1 {{ $lease->payment_status === 'Lunas' ? 'text-success' : 'text-warning' }}">
                  {{ $lease->payment_status }}
                </div>
              </td>

              {{-- Aksi --}}
              <td class="py-3 px-3 text-center text-nowrap">
                <div class="d-flex align-items-center justify-content-center gap-2">
                  <a href="{{ route('super.warehouse.lease_print', $lease->lease_id) }}" target="_blank" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center" title="Cetak Surat Perjanjian Sewa">
                    <i class="fa-solid fa-print fs-xs"></i>
                  </a>
                  <button type="button" onclick="openRenewLeaseModal({{ $lease->lease_id }}, '{{ $lease->lease_number }}', '{{ addslashes($lease->customer_name) }}')" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Perpanjang Sewa">
                    <i class="fa-solid fa-clock-rotate-left fs-xs"></i>
                  </button>
                  <button type="button" onclick="openEditLeaseModal({{ json_encode($lease) }})" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Edit Kontrak">
                    <i class="fa-solid fa-pen fs-xs"></i>
                  </button>
                  <button type="button" onclick="openDeleteLeaseModal({{ $lease->lease_id }}, '{{ $lease->lease_number }}')" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Hapus Kontrak">
                    <i class="fa-solid fa-trash-can fs-xs"></i>
                  </button>
                </div>
              </td>

            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-3 text-center text-body-secondary">
                <i class="fa-solid fa-file-contract fs-1 mb-3 text-light"></i>
                <p class="fs-sm fw-medium text-body-secondary">Belum ada kontrak sewa gudang yang terdaftar.</p>
                <button type="button" onclick="openCreateLeaseModal()" class="mt-3 d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-indigo text-indigo fs-xs fw-semibold">
                  <i class="fa-solid fa-plus"></i> Buat Kontrak Sewa Baru
                </button>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($leases->hasPages())
      <div class="p-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
        <span class="fs-xs text-body-secondary">
          Menampilkan {{ $leases->firstItem() }} - {{ $leases->lastItem() }} dari total {{ $leases->total() }} kontrak
        </span>
        <div>
          {{ $leases->links() }}
        </div>
      </div>
    @endif
  </div>

</div>

{{-- MODAL 1: Buat Kontrak Sewa Baru --}}
<div id="createLeaseModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div>
        <h3 class="fs-5 fw-bold text-body">Buat Kontrak Sewa Gudang Baru</h3>
        <p class="fs-xs text-body-secondary">Registrasi kontrak sewa area/kapasitas gudang terintegrasi data customer.</p>
      </div>
      <button type="button" onclick="closeCreateLeaseModal()" class="h-8 w-8 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form action="{{ route('super.warehouse.lease_store') }}" method="POST" class="bs-stack-3">
      @csrf
      
      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nomor Kontrak Sewa <span class="text-danger">*</span></label>
          <input type="text" name="lease_number" required value="WH-LSE-{{ date('Y') }}-{{ sprintf('%03d', rand(10, 999)) }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Judul / Perihal Sewa <span class="text-danger">*</span></label>
          <input type="text" name="title" required placeholder="e.g. Sewa Ruang Gudang Sayap Timur 500m²" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Customer Penyewa <span class="text-danger">*</span></label>
          <select name="customer_id" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Customer --</option>
            @foreach($customers as $cust)
              <option value="{{ $cust->customer_id }}">{{ $cust->name }} ({{ $cust->customer_code }})</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Fasilitas Gudang <span class="text-danger">*</span></label>
          <select name="warehouse_id" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Fasilitas Gudang --</option>
            @foreach($warehouses as $wh)
              <option value="{{ $wh->warehouse_id }}">{{ $wh->name }} ({{ $wh->type }})</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Lokasi / Ruangan / Blok</label>
          <input type="text" name="zone_or_space_name" placeholder="e.g. Blok A1-A4 (500 m²)" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tipe Sewa <span class="text-danger">*</span></label>
          <select name="lease_type" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            @foreach($leaseTypes as $lt)
              <option value="{{ $lt }}">{{ $lt }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Luas Disewa (m²)</label>
          <input type="number" step="any" name="allocated_area_m2" placeholder="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Jumlah Pallet Disewa</label>
          <input type="number" name="allocated_pallet_count" placeholder="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tanggal Mulai <span class="text-danger">*</span></label>
          <input type="date" name="start_date" required value="{{ date('Y-m-d') }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tanggal Selesai <span class="text-danger">*</span></label>
          <input type="date" name="end_date" required value="{{ date('Y-m-d', strtotime('+1 year')) }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tarif Satuan (Rp) <span class="text-danger">*</span></label>
          <input type="number" step="any" name="rate_per_unit" required placeholder="Tarif per m2 / pallet" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Billing Period & Status</label>
          <div class="d-grid bs-cols-2 gap-2">
            <select name="billing_period" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
              <option value="Bulanan">Bulanan</option>
              <option value="Triwulan">Triwulan</option>
              <option value="Tahunan">Tahunan</option>
              <option value="Harian">Harian</option>
            </select>
            <select name="status" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
              <option value="Aktif">Aktif</option>
              <option value="Draft">Draft</option>
            </select>
          </div>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Status Pembayaran</label>
          <select name="payment_status" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Lunas">Lunas</option>
            <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
            <option value="Jatuh Tempo">Jatuh Tempo</option>
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Uang Jaminan / Deposit (Rp)</label>
          <input type="number" step="any" name="deposit_amount" value="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

      </div>

      <div class="d-flex align-items-center gap-2 pt-2">
        <input type="checkbox" id="auto_renewal" name="auto_renewal" value="1" class="h-4 w-4 rounded-2 text-indigo">
        <label for="auto_renewal" class="fs-xs text-body-secondary fw-medium">Aktifkan Auto-Renewal (Perpanjangan Otomatis)</label>
      </div>

      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Syarat & Ketentuan Khusus</label>
        <textarea name="terms_and_conditions" rows="2" placeholder="Ketentuan listrik, forklift, keamanan..." class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle"></textarea>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeCreateLeaseModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 btn-indigo text-white shadow-sm">
          Buat Kontrak Sewa
        </button>
      </div>

    </form>
  </div>
</div>

{{-- MODAL 2: Perpanjang Sewa (Renew Modal) --}}
<div id="renewLeaseModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
  <div class="bg-body rounded-4 max-w-sm w-100 p-3 shadow-lg border border-secondary-subtle">
    <div class="h-12 w-12 rounded-pill surface-soft-emerald text-success d-flex align-items-center justify-content-center mx-auto mb-3">
      <i class="fa-solid fa-clock-rotate-left fs-4"></i>
    </div>
    <h3 class="fs-6 fw-bold text-body text-center">Perpanjang Kontrak Sewa</h3>
    <p class="fs-xs text-body-secondary text-center mt-1">Perpanjang masa sewa untuk kontrak <strong id="renew_lease_no"></strong> (<span id="renew_cust_name"></span>).</p>

    <form id="renewLeaseForm" method="POST" class="mt-3 bs-stack-3">
      @csrf
      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Durasi Perpanjangan</label>
        <select name="months" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="1">1 Bulan</option>
          <option value="3">3 Bulan (Triwulan)</option>
          <option value="6" selected>6 Bulan (Semester)</option>
          <option value="12">12 Bulan (1 Tahun)</option>
          <option value="24">24 Bulan (2 Tahun)</option>
        </select>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeRenewLeaseModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-success text-white shadow-sm">
          Konfirmasi Perpanjang
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL 3: Edit Kontrak Modal --}}
<div id="editLeaseModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div>
        <h3 class="fs-5 fw-bold text-body">Edit Kontrak Sewa Gudang</h3>
        <p class="fs-xs text-body-secondary">Perbarui rincian ketentuan kontrak sewa gudang.</p>
      </div>
      <button type="button" onclick="closeEditLeaseModal()" class="h-8 w-8 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form id="editLeaseForm" method="POST" class="bs-stack-3">
      @csrf
      @method('PUT')
      
      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">No. Kontrak</label>
          <input type="text" id="edit_lease_number" name="lease_number" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Judul Kontrak</label>
          <input type="text" id="edit_title" name="title" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Customer</label>
          <select id="edit_customer_id" name="customer_id" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            @foreach($customers as $cust)
              <option value="{{ $cust->customer_id }}">{{ $cust->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Gudang</label>
          <select id="edit_warehouse_id" name="warehouse_id" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            @foreach($warehouses as $wh)
              <option value="{{ $wh->warehouse_id }}">{{ $wh->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Alokasi Ruang</label>
          <input type="text" id="edit_zone_or_space_name" name="zone_or_space_name" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tipe Sewa</label>
          <select id="edit_lease_type" name="lease_type" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            @foreach($leaseTypes as $lt)
              <option value="{{ $lt }}">{{ $lt }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Luas m²</label>
          <input type="number" step="any" id="edit_allocated_area_m2" name="allocated_area_m2" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Pallet Count</label>
          <input type="number" id="edit_allocated_pallet_count" name="allocated_pallet_count" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tgl Mulai</label>
          <input type="date" id="edit_start_date" name="start_date" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tgl Selesai</label>
          <input type="date" id="edit_end_date" name="end_date" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tarif Satuan</label>
          <input type="number" step="any" id="edit_rate_per_unit" name="rate_per_unit" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Total Nilai</label>
          <input type="number" step="any" id="edit_total_rate" name="total_rate" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Status Kontrak</label>
          <select id="edit_status" name="status" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Aktif">Aktif</option>
            <option value="Selesai">Selesai</option>
            <option value="Dibatalkan">Dibatalkan</option>
            <option value="Draft">Draft</option>
          </select>
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Status Bayar</label>
          <select id="edit_payment_status" name="payment_status" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Lunas">Lunas</option>
            <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
            <option value="Jatuh Tempo">Jatuh Tempo</option>
          </select>
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeEditLeaseModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 btn-amber text-white">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL 4: Hapus Kontrak --}}
<div id="deleteLeaseModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
  <div class="bg-body rounded-4 max-w-sm w-100 p-3 shadow-lg border border-secondary-subtle text-center">
    <div class="h-12 w-12 rounded-pill surface-soft-rose text-danger d-flex align-items-center justify-content-center mx-auto mb-3">
      <i class="fa-solid fa-triangle-exclamation fs-4"></i>
    </div>
    <h3 class="fs-6 fw-bold text-body">Hapus Kontrak Sewa</h3>
    <p class="fs-xs text-body-secondary mt-1">Hapus kontrak sewa No. <strong id="del_lease_no" class="font-monospace text-body"></strong>?</p>

    <form id="deleteLeaseForm" method="POST" class="mt-3 d-flex align-items-center justify-content-center gap-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeDeleteLeaseModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
        Batal
      </button>
      <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-danger text-white">
        Ya, Hapus
      </button>
    </form>
  </div>
</div>

<script>
  function openCreateLeaseModal() {
    document.getElementById('createLeaseModal').classList.remove('d-none');
  }
  function closeCreateLeaseModal() {
    document.getElementById('createLeaseModal').classList.add('d-none');
  }

  function openRenewLeaseModal(id, leaseNo, custName) {
    document.getElementById('renewLeaseForm').action = "/super/warehouse/leases/" + id + "/renew";
    document.getElementById('renew_lease_no').innerText = leaseNo;
    document.getElementById('renew_cust_name').innerText = custName;
    document.getElementById('renewLeaseModal').classList.remove('d-none');
  }
  function closeRenewLeaseModal() {
    document.getElementById('renewLeaseModal').classList.add('d-none');
  }

  function openEditLeaseModal(lease) {
    document.getElementById('editLeaseForm').action = "/super/warehouse/leases/" + lease.lease_id;
    document.getElementById('edit_lease_number').value = lease.lease_number || '';
    document.getElementById('edit_title').value = lease.title || '';
    document.getElementById('edit_customer_id').value = lease.customer_id || '';
    document.getElementById('edit_warehouse_id').value = lease.warehouse_id || '';
    document.getElementById('edit_zone_or_space_name').value = lease.zone_or_space_name || '';
    document.getElementById('edit_lease_type').value = lease.lease_type || 'Per Meter Persegi (m²)';
    document.getElementById('edit_allocated_area_m2').value = lease.allocated_area_m2 || '';
    document.getElementById('edit_allocated_pallet_count').value = lease.allocated_pallet_count || '';
    document.getElementById('edit_start_date').value = lease.start_date ? lease.start_date.substring(0, 10) : '';
    document.getElementById('edit_end_date').value = lease.end_date ? lease.end_date.substring(0, 10) : '';
    document.getElementById('edit_rate_per_unit').value = lease.rate_per_unit || 0;
    document.getElementById('edit_total_rate').value = lease.total_rate || 0;
    document.getElementById('edit_status').value = lease.status || 'Aktif';
    document.getElementById('edit_payment_status').value = lease.payment_status || 'Lunas';
    document.getElementById('editLeaseModal').classList.remove('d-none');
  }
  function closeEditLeaseModal() {
    document.getElementById('editLeaseModal').classList.add('d-none');
  }

  function openDeleteLeaseModal(id, leaseNo) {
    document.getElementById('deleteLeaseForm').action = "/super/warehouse/leases/" + id;
    document.getElementById('del_lease_no').innerText = leaseNo;
    document.getElementById('deleteLeaseModal').classList.remove('d-none');
  }
  function closeDeleteLeaseModal() {
    document.getElementById('deleteLeaseModal').classList.add('d-none');
  }
</script>
@endsection
