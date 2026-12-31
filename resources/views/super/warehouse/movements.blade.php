@extends('layouts.super-main')

@section('title', 'Mutasi Barang Masuk & Keluar Gudang')

@section('super_content')
<div class="bs-stack-4">

  {{-- Notification Alerts --}}
  {{-- Header & Action Buttons --}}
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <div>
      <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-indigo text-uppercase mb-1">
        <i class="fa-solid fa-truck-ramp-box"></i>
        <span>Inbound & Outbound Goods Movement</span>
      </div>
      <h1 class="fs-3 fw-bold text-body">Barang Masuk & Keluar (Mutasi)</h1>
      <p class="fs-sm text-body-secondary mt-1">Pencatatan Surat Jalan Penerimaan (Inbound) dan Pengeluaran (Outbound) dengan update stok otomatis.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" onclick="openInboundModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-success text-white fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-arrow-down"></i>
        <span>Catat Barang Masuk (Inbound)</span>
      </button>
      <button type="button" onclick="openOutboundModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-primary text-white fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-arrow-up"></i>
        <span>Catat Barang Keluar (Outbound)</span>
      </button>
    </div>
  </div>

  {{-- Quick Stats Bar --}}
  <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Mutasi</span>
      <div class="fs-3 fw-bold text-body mt-1">{{ number_format($totalMovements) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Semua transaksi barang</p>
    </div>
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-success text-uppercase">Barang Masuk (Inbound)</span>
      <div class="fs-3 fw-bold text-success mt-1">{{ number_format($totalInbound) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Penerimaan & gate-in barang</p>
    </div>
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-primary text-uppercase">Barang Keluar (Outbound)</span>
      <div class="fs-3 fw-bold text-primary mt-1">{{ number_format($totalOutbound) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Pengiriman & dispatch</p>
    </div>
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <span class="fs-xs fw-semibold text-indigo text-uppercase">Mutasi Hari Ini</span>
      <div class="fs-3 fw-bold text-indigo mt-1">{{ number_format($todayMovements) }}</div>
      <p class="fs-2xs text-body-secondary mt-1">Aktivitas gudang hari ini</p>
    </div>
  </div>

  {{-- Filter Bar --}}
  <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <form method="GET" action="{{ route('super.warehouse.movements') }}" class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
      
      <div class="position-relative bs-lg-col-span-2">
        <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"></i>
        <input autocomplete="off" type="text" name="search" value="{{ request('search') }}" placeholder="Cari No Dokumen, No Surat Jalan, Truk, Supir..." class="w-100 ps-3 pe-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
      </div>

      <div>
        <select name="type" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Tipe Mutasi</option>
          <option value="inbound" {{ request('type') == 'inbound' ? 'selected' : '' }}>Masuk (Inbound)</option>
          <option value="outbound" {{ request('type') == 'outbound' ? 'selected' : '' }}>Keluar (Outbound)</option>
          <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>Transfer Internal</option>
        </select>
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

      <div class="d-flex align-items-center gap-2">
        <select name="warehouse_id" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Gudang</option>
          @foreach($warehouses as $wh)
            <option value="{{ $wh->warehouse_id }}" {{ request('warehouse_id') == $wh->warehouse_id ? 'selected' : '' }}>
              {{ $wh->name }}
            </option>
          @endforeach
        </select>

        @if(request()->hasAny(['search', 'type', 'customer_id', 'warehouse_id']))
          <button type="button" data-href="{{ route('super.warehouse.movements') }}" class="bg-transparent p-2 rounded-3 border border-secondary-subtle text-body-secondary flex-shrink-0" title="Reset Filter">
            <i class="fa-solid fa-arrows-rotate fs-xs"></i>
          </button>
        @endif
      </div>

    </form>
  </div>

  {{-- Movements Table --}}
  <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
    <div class="table-responsive">
      <table class="w-100 text-start border-collapse fs-xs text-nowrap">
        <thead>
          <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
            <th class="py-3 px-3">No. Dokumen / Mutasi</th>
            <th class="py-3 px-3 text-center">Tipe</th>
            <th class="py-3 px-3">Barang & SKU</th>
            <th class="py-3 px-3">Customer</th>
            <th class="py-3 px-3 text-center">Kuantitas</th>
            <th class="py-3 px-3">Asal / Tujuan</th>
            <th class="py-3 px-3">Truk & Supir</th>
            <th class="py-3 px-3">Waktu Mutasi</th>
            <th class="py-3 px-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="bs-divide-y">
          @forelse($movements as $mov)
            <tr class="">
              
              {{-- No Dokumen --}}
              <td class="py-3 px-3 text-nowrap">
                <span class="font-monospace fw-bold text-indigo">{{ $mov->movement_number }}</span>
                @if($mov->reference_no)
                  <span class="fs-2xs text-body-secondary d-block mt-1">Ref: {{ $mov->reference_no }}</span>
                @endif
              </td>

              {{-- Tipe --}}
              <td class="py-3 px-3 text-center text-nowrap">
                @if($mov->type === 'inbound')
                  <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                    <i class="fa-solid fa-arrow-down"></i> Masuk
                  </span>
                @elseif($mov->type === 'outbound')
                  <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-cyan text-primary border border-info-subtle">
                    <i class="fa-solid fa-arrow-up"></i> Keluar
                  </span>
                @else
                  <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                    <i class="fa-solid fa-shuffle"></i> Transfer
                  </span>
                @endif
              </td>

              {{-- Barang --}}
              <td class="py-3 px-3">
                <div class="fw-bold text-body">{{ $mov->item_name }}</div>
                <span class="fs-2xs font-monospace text-body-secondary">{{ $mov->sku }}</span>
              </td>

              {{-- Customer --}}
              <td class="py-3 px-3">
                @if($mov->customer)
                  <a href="{{ route('super.customer_detail', $mov->customer->customer_id) }}" class="fw-semibold text-indigo">
                    {{ $mov->customer->name }}
                  </a>
                @else
                  <span class="text-body-secondary fw-medium">{{ $mov->customer_name ?? '-' }}</span>
                @endif
              </td>

              {{-- Qty --}}
              <td class="py-3 px-3 text-center text-nowrap">
                <strong class="fs-sm fw-bold {{ $mov->type === 'inbound' ? 'text-success' : 'text-primary' }}">
                  {{ $mov->type === 'inbound' ? '+' : '-' }}{{ number_format($mov->quantity, 0, ',', '.') }}
                </strong>
                <span class="fs-2xs text-body-secondary d-block">{{ $mov->unit }}</span>
              </td>

              {{-- Asal / Tujuan --}}
              <td class="py-3 px-3">
                <div class="fs-2xs text-body-secondary">
                  <span class="text-body-secondary">Dari:</span> {{ $mov->location_from ?: '-' }}
                </div>
                <div class="fs-2xs text-body fw-medium mt-1">
                  <span class="text-body-secondary">Ke:</span> {{ $mov->location_to ?: ($mov->warehouse ? $mov->warehouse->name : '-') }}
                </div>
              </td>

              {{-- Truk & Supir --}}
              <td class="py-3 px-3 text-nowrap">
                <div class="font-monospace fw-bold text-body">{{ $mov->truck_number ?: '-' }}</div>
                <span class="fs-2xs text-body-secondary d-block">{{ $mov->driver_name ?: '-' }}</span>
              </td>

              {{-- Waktu --}}
              <td class="py-3 px-3 text-nowrap">
                <div class="text-body fw-medium">
                  {{ $mov->movement_date ? $mov->movement_date->format('d/m/Y H:i') : '-' }}
                </div>
                <span class="fs-2xs text-body-secondary d-block">Op: {{ $mov->pic_operator ?: 'Admin' }}</span>
              </td>

              {{-- Aksi --}}
              <td class="py-3 px-3 text-center text-nowrap">
                <div class="d-flex align-items-center justify-content-center gap-2">
                  <a href="{{ route('super.warehouse.movement_print', $mov->movement_id) }}" target="_blank" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center" title="Cetak Surat Jalan / Bukti Mutasi">
                    <i class="fa-solid fa-print fs-xs"></i>
                  </a>
                  <button type="button" onclick="openDeleteMovementModal({{ $mov->movement_id }}, '{{ $mov->movement_number }}')" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Hapus Catatan">
                    <i class="fa-solid fa-trash-can fs-xs"></i>
                  </button>
                </div>
              </td>

            </tr>
          @empty
            <tr>
              <td colspan="9" class="py-3 text-center text-body-secondary">
                <i class="fa-solid fa-truck-ramp-box fs-1 mb-3 text-light"></i>
                <p class="fs-sm fw-medium text-body-secondary">Belum ada data riwayat mutasi barang.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($movements->hasPages())
      <div class="p-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
        <span class="fs-xs text-body-secondary">
          Menampilkan {{ $movements->firstItem() }} - {{ $movements->lastItem() }} dari total {{ $movements->total() }} mutasi
        </span>
        <div>
          {{ $movements->links() }}
        </div>
      </div>
    @endif
  </div>

</div>

{{-- MODAL 1: Catat Barang Masuk (Inbound) --}}
<div id="inboundModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div class="d-flex align-items-center gap-2">
        <div class="h-9 w-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold">
          <i class="fa-solid fa-arrow-down"></i>
        </div>
        <div>
          <h3 class="fs-5 fw-bold text-body">Catat Penerimaan Barang (Inbound)</h3>
          <p class="fs-xs text-body-secondary">Stok barang di gudang akan otomatis bertambah saat mutasi disimpan.</p>
        </div>
      </div>
      <button type="button" onclick="closeInboundModal()" class="text-body-secondary">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form action="{{ route('super.warehouse.movement_store') }}" method="POST" class="bs-stack-3">
      @csrf
      <input type="hidden" name="type" value="inbound">
      <input type="hidden" name="status" value="Completed">

      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">No. Bukti Penerimaan (GRN / No Mutasi) <span class="text-danger">*</span></label>
          <input type="text" name="movement_number" required value="INB-{{ date('Y') }}-{{ sprintf('%04d', rand(100, 9999)) }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Pilih Barang yang Diterima <span class="text-danger">*</span></label>
          <select name="warehouse_item_id" required onchange="handleItemSelect(this, 'inbound')" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Barang --</option>
            @foreach($items as $it)
              <option value="{{ $it->item_id }}" data-unit="{{ $it->unit }}" data-cust="{{ $it->customer_id }}" data-wh="{{ $it->warehouse_id }}" data-stock="{{ $it->quantity }}">
                {{ $it->name }} ({{ $it->sku }}) - Stok: {{ $it->quantity }} {{ $it->unit }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kuantitas Masuk <span class="text-danger">*</span></label>
          <div class="d-flex align-items-center gap-2">
            <input type="number" step="any" name="quantity" required min="0.01" placeholder="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
            <input type="text" id="inbound_unit" name="unit" value="Pcs" readonly class="w-24 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body-tertiary text-body-secondary text-center fw-bold">
          </div>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Customer Pemilik</label>
          <select id="inbound_customer" name="customer_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Sesuai Data Barang --</option>
            @foreach($customers as $cust)
              <option value="{{ $cust->customer_id }}">{{ $cust->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Gudang Tujuan Masuk</label>
          <select id="inbound_warehouse" name="warehouse_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Gudang --</option>
            @foreach($warehouses as $wh)
              <option value="{{ $wh->warehouse_id }}">{{ $wh->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Lokasi Asal Pengirim</label>
          <input type="text" name="location_from" placeholder="e.g. Pabrik Gresik / Pelabuhan Tanjung Perak" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">No. Surat Jalan Vendor / Pengirim</label>
          <input type="text" name="reference_no" placeholder="e.g. SJ/VND/2026/0991" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nomor Truk & Supir</label>
          <div class="d-grid bs-cols-2 gap-2">
            <input type="text" name="truck_number" placeholder="Plat Truk (L 8991 UT)" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace text-uppercase">
            <input type="text" name="driver_name" placeholder="Nama Supir" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
          </div>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tanggal Penerimaan <span class="text-danger">*</span></label>
          <input type="datetime-local" name="movement_date" required value="{{ date('Y-m-d\TH:i') }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Operator / Petugas Penerima</label>
          <input type="text" name="pic_operator" value="{{ auth()->user()?->name ?? 'Staff Gudang' }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

      </div>

      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Catatan Kondisi Barang</label>
        <textarea name="notes" rows="2" placeholder="Kondisi kemasan utuh, segel baik..." class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle"></textarea>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeInboundModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-success text-white shadow-sm">
          Simpan Penerimaan Barang
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL 2: Catat Barang Keluar (Outbound) --}}
<div id="outboundModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div class="d-flex align-items-center gap-2">
        <div class="h-9 w-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fw-bold">
          <i class="fa-solid fa-arrow-up"></i>
        </div>
        <div>
          <h3 class="fs-5 fw-bold text-body">Catat Pengeluaran Barang (Outbound / Delivery)</h3>
          <p class="fs-xs text-body-secondary">Stok barang di gudang akan otomatis terpotong saat mutasi disimpan.</p>
        </div>
      </div>
      <button type="button" onclick="closeOutboundModal()" class="text-body-secondary">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form action="{{ route('super.warehouse.movement_store') }}" method="POST" class="bs-stack-3">
      @csrf
      <input type="hidden" name="type" value="outbound">
      <input type="hidden" name="status" value="Completed">

      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">No. Surat Jalan / Delivery Order (DO) <span class="text-danger">*</span></label>
          <input type="text" name="movement_number" required value="OUT-{{ date('Y') }}-{{ sprintf('%04d', rand(100, 9999)) }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Pilih Barang yang Dikeluarkan <span class="text-danger">*</span></label>
          <select name="warehouse_item_id" required onchange="handleItemSelect(this, 'outbound')" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Barang --</option>
            @foreach($items as $it)
              <option value="{{ $it->item_id }}" data-unit="{{ $it->unit }}" data-cust="{{ $it->customer_id }}" data-wh="{{ $it->warehouse_id }}" data-stock="{{ $it->quantity }}">
                {{ $it->name }} ({{ $it->sku }}) - Tersedia: {{ $it->quantity }} {{ $it->unit }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kuantitas Dikeluarkan <span class="text-danger">*</span></label>
          <div class="d-flex align-items-center gap-2">
            <input type="number" step="any" name="quantity" required min="0.01" placeholder="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
            <input type="text" id="outbound_unit" name="unit" value="Pcs" readonly class="w-24 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body-tertiary text-body-secondary text-center fw-bold">
          </div>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Customer Pemilik / Tujuan</label>
          <select id="outbound_customer" name="customer_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Sesuai Data Barang --</option>
            @foreach($customers as $cust)
              <option value="{{ $cust->customer_id }}">{{ $cust->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Lokasi / Alamat Tujuan Pengiriman</label>
          <input type="text" name="location_to" placeholder="e.g. Dermaga Jamrud / KM Meratus" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">No. Referensi Order / PO</label>
          <input type="text" name="reference_no" placeholder="e.g. PO/MRTS/2026/0881" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nomor Truk & Supir</label>
          <div class="d-grid bs-cols-2 gap-2">
            <input type="text" name="truck_number" placeholder="Plat Truk (W 8192 UZ)" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace text-uppercase">
            <input type="text" name="driver_name" placeholder="Nama Supir" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
          </div>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tanggal Pengeluaran <span class="text-danger">*</span></label>
          <input type="datetime-local" name="movement_date" required value="{{ date('Y-m-d\TH:i') }}" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

      </div>

      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Catatan Pengiriman</label>
        <textarea name="notes" rows="2" placeholder="Instruksi bongkar muat..." class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle"></textarea>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeOutboundModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-primary text-white shadow-sm">
          Simpan Pengeluaran Barang
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL 3: Hapus Mutasi --}}
<div id="deleteMovementModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
  <div class="bg-body rounded-4 max-w-sm w-100 p-3 shadow-lg border border-secondary-subtle text-center">
    <div class="h-12 w-12 rounded-pill surface-soft-rose text-danger d-flex align-items-center justify-content-center mx-auto mb-3">
      <i class="fa-solid fa-triangle-exclamation fs-4"></i>
    </div>
    <h3 class="fs-6 fw-bold text-body">Hapus Catatan Mutasi</h3>
    <p class="fs-xs text-body-secondary mt-1">Hapus dokumen mutasi No. <strong id="del_mov_no" class="font-monospace text-body"></strong>?</p>

    <form id="deleteMovementForm" method="POST" class="mt-3 d-flex align-items-center justify-content-center gap-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeDeleteMovementModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
        Batal
      </button>
      <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-danger text-white">
        Ya, Hapus
      </button>
    </form>
  </div>
</div>

<script>
  function openInboundModal() {
    document.getElementById('inboundModal').classList.remove('d-none');
  }
  function closeInboundModal() {
    document.getElementById('inboundModal').classList.add('d-none');
  }

  function openOutboundModal() {
    document.getElementById('outboundModal').classList.remove('d-none');
  }
  function closeOutboundModal() {
    document.getElementById('outboundModal').classList.add('d-none');
  }

  function handleItemSelect(selectElem, type) {
    const selectedOption = selectElem.options[selectElem.selectedIndex];
    const unit = selectedOption.getAttribute('data-unit') || 'Pcs';
    const custId = selectedOption.getAttribute('data-cust') || '';
    const whId = selectedOption.getAttribute('data-wh') || '';

    if (type === 'inbound') {
      document.getElementById('inbound_unit').value = unit;
      if (custId) document.getElementById('inbound_customer').value = custId;
      if (whId) document.getElementById('inbound_warehouse').value = whId;
    } else if (type === 'outbound') {
      document.getElementById('outbound_unit').value = unit;
      if (custId) document.getElementById('outbound_customer').value = custId;
    }
  }

  function openDeleteMovementModal(id, movNo) {
    document.getElementById('deleteMovementForm').action = "/super/warehouse/movements/" + id;
    document.getElementById('del_mov_no').innerText = movNo;
    document.getElementById('deleteMovementModal').classList.remove('d-none');
  }
  function closeDeleteMovementModal() {
    document.getElementById('deleteMovementModal').classList.add('d-none');
  }
</script>
@endsection
