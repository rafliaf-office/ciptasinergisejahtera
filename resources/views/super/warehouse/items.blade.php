@extends('layouts.super-main')

@section('title', 'Daftar Barang & Inventaris Gudang')

@section('super_content')
<div class="bs-stack-4">

  {{-- Notification Alerts --}}
  @if($errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger fs-sm shadow-sm">
      <div class="d-flex align-items-center gap-2 fw-bold mb-1">
        <i class="fa-solid fa-circle-xmark text-danger"></i>
        <span>Terdapat kesalahan pengisian data:</span>
      </div>
      <ul class="bs-stack-1 fs-xs text-danger">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Header & Action Button --}}
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <div>
      <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-indigo text-uppercase mb-1">
        <i class="fa-solid fa-boxes-packing"></i>
        <span>Warehouse Inventory Management</span>
      </div>
      <h1 class="fs-3 fw-bold text-body">Daftar Barang & Stok Gudang</h1>
      <p class="fs-sm text-body-secondary mt-1">Kelola inventaris barang pelanggan, alokasi rak penyimpanan, dan monitoring batas minimum stok.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" data-href="{{ route('super.warehouse.item_export', request()->query()) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-file-excel text-success"></i>
        <span>Export Excel</span>
      </button>
      <button type="button" onclick="openCreateItemModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-plus"></i>
        <span>Tambah Barang Baru</span>
      </button>
    </div>
  </div>

  {{-- Quick Stats Bar --}}
  <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
    <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm">
      <span class="fs-2xs fw-semibold text-body-secondary text-uppercase">Total SKU</span>
      <div class="fs-4 fw-bold text-body mt-1">{{ number_format($totalItems) }}</div>
    </div>
    <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm">
      <span class="fs-2xs fw-semibold text-success text-uppercase">Stok Aman</span>
      <div class="fs-4 fw-bold text-success mt-1">{{ number_format($totalInStock) }}</div>
    </div>
    <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm">
      <span class="fs-2xs fw-semibold text-warning text-uppercase">Stok Menipis</span>
      <div class="fs-4 fw-bold text-warning mt-1">{{ number_format($totalLowStock) }}</div>
    </div>
    <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm">
      <span class="fs-2xs fw-semibold text-danger text-uppercase">Stok Habis</span>
      <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($totalOutOfStock) }}</div>
    </div>
    <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm bs-col-span-2 bs-sm-col-span-4 bs-lg-col-span-1">
      <span class="fs-2xs fw-semibold text-indigo text-uppercase">Total Nilai Barang</span>
      <div class="fs-6 fw-bold text-indigo mt-1 text-truncate" title="Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}">
        Rp {{ number_format($totalInventoryValue / 1000000, 1, ',', '.') }} Jt
      </div>
    </div>
  </div>

  {{-- Filters & Search Bar --}}
  <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <form method="GET" action="{{ route('super.warehouse.items') }}" class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
      
      {{-- Search --}}
      <div class="position-relative bs-lg-col-span-2">
        <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"></i>
        <input autocomplete="off" type="text" name="search" value="{{ request('search') }}" placeholder="Cari SKU, Nama Barang, Batch, Lokasi..." class="w-100 ps-3 pe-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
      </div>

      {{-- Customer Filter --}}
      <div>
        <select name="customer_id" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Customer</option>
          @foreach($customers as $cust)
            <option value="{{ $cust->customer_id }}" {{ request('customer_id') == $cust->customer_id ? 'selected' : '' }}>
              {{ $cust->name }} ({{ $cust->customer_code }})
            </option>
          @endforeach
        </select>
      </div>

      {{-- Category Filter --}}
      <div>
        <select name="category" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Kategori</option>
          @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
      </div>

      {{-- Status Filter & Submit --}}
      <div class="d-flex align-items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          <option value="">Semua Status</option>
          <option value="In Stock" {{ request('status') == 'In Stock' ? 'selected' : '' }}>In Stock (Aman)</option>
          <option value="Low Stock" {{ request('status') == 'Low Stock' ? 'selected' : '' }}>Low Stock (Menipis)</option>
          <option value="Out of Stock" {{ request('status') == 'Out of Stock' ? 'selected' : '' }}>Out of Stock (Habis)</option>
        </select>

        @if(request()->hasAny(['search', 'customer_id', 'category', 'status', 'warehouse_id']))
          <button type="button" data-href="{{ route('super.warehouse.items') }}" class="bg-transparent p-2 rounded-3 border border-secondary-subtle text-body-secondary flex-shrink-0" title="Reset Filter">
            <i class="fa-solid fa-arrows-rotate fs-xs"></i>
          </button>
        @endif
      </div>

    </form>
  </div>

  {{-- Data Table --}}
  <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
    <div class="table-responsive">
      <table class="w-100 text-start border-collapse text-nowrap">
        <thead>
          <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
            <th class="py-3 px-3">SKU / Kode</th>
            <th class="py-3 px-3">Nama Barang & Kategori</th>
            <th class="py-3 px-3">Customer Pemilik</th>
            <th class="py-3 px-3">Lokasi Gudang / Rak</th>
            <th class="py-3 px-3 text-center">Stok Saat Ini</th>
            <th class="py-3 px-3 text-end">Nilai Estimasi</th>
            <th class="py-3 px-3 text-center">Status</th>
            <th class="py-3 px-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="bs-divide-y fs-xs">
          @forelse($items as $item)
            @php
              $compStatus = $item->computed_status;
              $statusColor = match($compStatus) {
                'In Stock' => 'border surface-soft-emerald text-success border-success-subtle',
                'Low Stock' => 'border surface-soft-amber text-warning border-warning-subtle',
                'Out of Stock' => 'border surface-soft-rose text-danger border-danger-subtle',
                default => 'border bg-body-tertiary text-body-secondary border-secondary-subtle'
              };
            @endphp
            <tr class="">
              
              {{-- SKU --}}
              <td class="py-3 px-3 font-monospace fw-bold text-indigo text-nowrap">
                <div class="d-flex align-items-center gap-2">
                  <span>{{ $item->sku }}</span>
                  <button type="button" onclick="showBarcodeModal('{{ $item->sku }}', '{{ addslashes($item->name) }}', '{{ $item->barcode }}')" class="text-body-secondary" title="Lihat Barcode / QR Label">
                    <i class="fa-solid fa-barcode fs-xs"></i>
                  </button>
                </div>
                @if($item->batch_number)
                  <span class="fs-2xs text-body-secondary fw-normal d-block">Batch: {{ $item->batch_number }}</span>
                @endif
              </td>

              {{-- Nama Barang & Kategori --}}
              <td class="py-3 px-3">
                <div class="fw-bold text-body">{{ $item->name }}</div>
                <div class="d-flex align-items-center gap-2 mt-1">
                  <span class="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary">{{ $item->category }}</span>
                  <span class="fs-2xs text-body-secondary">• {{ $item->unit }}</span>
                </div>
              </td>

              {{-- Customer --}}
              <td class="py-3 px-3">
                @if($item->customer)
                  <a href="{{ route('super.customer_detail', $item->customer->customer_id) }}" class="fw-semibold text-indigo">
                    {{ $item->customer->name }}
                  </a>
                  <span class="fs-2xs font-monospace text-body-secondary d-block">{{ $item->customer->customer_code }}</span>
                @elseif($item->customer_name)
                  <span class="fw-medium text-body-secondary">{{ $item->customer_name }}</span>
                @else
                  <span class="text-body-secondary fst-italic">-</span>
                @endif
              </td>

              {{-- Lokasi Gudang / Rak --}}
              <td class="py-3 px-3">
                <div class="d-flex align-items-center gap-2">
                  <i class="fa-solid fa-location-dot text-indigo fs-xs"></i>
                  <span class="fw-medium text-body text-truncate max-w-[180px]">{{ $item->location_name ?? ($item->warehouse ? $item->warehouse->name : 'Gudang Utama') }}</span>
                </div>
              </td>

              {{-- Stok Saat Ini & Progress --}}
              <td class="py-3 px-3 text-center">
                <div class="fw-bold text-body fs-sm">
                  {{ number_format($item->quantity, 0, ',', '.') }} <span class="fs-xs fw-normal text-body-secondary">{{ $item->unit }}</span>
                </div>
                <div class="fs-2xs text-body-secondary mt-1">
                  Safety: {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}
                </div>
              </td>

              {{-- Nilai Estimasi --}}
              <td class="py-3 px-3 text-end">
                <div class="fw-bold text-body">
                  Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}
                </div>
                <div class="fs-2xs text-body-secondary">
                  @ Rp {{ number_format($item->unit_price, 0, ',', '.') }} / {{ $item->unit }}
                </div>
              </td>

              {{-- Status --}}
              <td class="py-3 px-3 text-center">
                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold border {{ $statusColor }}">
                  {{ $compStatus }}
                </span>
              </td>

              {{-- Aksi --}}
              <td class="py-3 px-3 text-center text-nowrap">
                <div class="d-flex align-items-center justify-content-center gap-2">
                  <button type="button" onclick="openDetailItemModal({{ json_encode($item) }})" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Detail Barang">
                    <i class="fa-solid fa-eye fs-xs"></i>
                  </button>
                  <button type="button" onclick="openEditItemModal({{ json_encode($item) }})" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Edit Barang">
                    <i class="fa-solid fa-pen fs-xs"></i>
                  </button>
                  <button type="button" onclick="openDeleteItemModal({{ $item->item_id }}, '{{ addslashes($item->name) }}', '{{ $item->sku }}')" class="h-8 w-8 rounded-3 bg-body-tertiary text-body-secondary" title="Hapus Barang">
                    <i class="fa-solid fa-trash-can fs-xs"></i>
                  </button>
                </div>
              </td>

            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-3 text-center text-body-secondary">
                <i class="fa-solid fa-box-open fs-1 mb-3 text-light"></i>
                <p class="fs-sm fw-medium text-body-secondary">Tidak ada data barang yang sesuai dengan kriteria filter.</p>
                <button type="button" onclick="openCreateItemModal()" class="mt-3 d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-indigo text-indigo fs-xs fw-semibold">
                  <i class="fa-solid fa-plus"></i> Tambah Barang Baru
                </button>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    @if($items->hasPages())
      <div class="p-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
        <span class="fs-xs text-body-secondary">
          Menampilkan {{ $items->firstItem() }} - {{ $items->lastItem() }} dari total {{ $items->total() }} barang
        </span>
        <div>
          {{ $items->links() }}
        </div>
      </div>
    @endif
  </div>

</div>

{{-- MODAL 1: Tambah Barang Baru --}}
<div id="createItemModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div>
        <h3 class="fs-5 fw-bold text-body">Tambah Barang ke Inventaris Gudang</h3>
        <p class="fs-xs text-body-secondary">Daftarkan SKU baru dengan integrasi customer dan lokasi rak gudang.</p>
      </div>
      <button type="button" onclick="closeCreateItemModal()" class="h-8 w-8 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form action="{{ route('super.warehouse.item_store') }}" method="POST" class="bs-stack-3">
      @csrf
      
      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        
        {{-- SKU --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kode SKU / Item Code <span class="text-danger">*</span></label>
          <input type="text" name="sku" required placeholder="e.g. SKU-SMN-001" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>

        {{-- Nama Barang --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nama Barang <span class="text-danger">*</span></label>
          <input type="text" name="name" required placeholder="e.g. Semen Gresik 50kg" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        {{-- Customer --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Customer Pemilik (Tabel Customer)</label>
          <select name="customer_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Customer --</option>
            @foreach($customers as $cust)
              <option value="{{ $cust->customer_id }}">{{ $cust->name }} ({{ $cust->customer_code }})</option>
            @endforeach
          </select>
        </div>

        {{-- Kategori --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kategori Barang <span class="text-danger">*</span></label>
          <select name="category" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            @foreach($categories as $cat)
              <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach
          </select>
        </div>

        {{-- Satuan & Stok Awal --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Satuan <span class="text-danger">*</span></label>
          <select name="unit" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Pcs">Pcs / Buah</option>
            <option value="Sak/Bag">Sak / Bag</option>
            <option value="Box/Karton">Box / Karton</option>
            <option value="Pallet">Pallet</option>
            <option value="Drum/Barel">Drum / Barel</option>
            <option value="Ton">Ton</option>
            <option value="CBM">CBM / Meter Kubik</option>
            <option value="Roll">Roll</option>
            <option value="Set">Set</option>
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Jumlah Stok Awal <span class="text-danger">*</span></label>
          <input type="number" step="any" name="quantity" required min="0" value="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        {{-- Min Stock & Estimasi Harga --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Safety / Minimum Stock</label>
          <input type="number" step="any" name="min_stock" min="0" value="10" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Estimasi Nilai Satuan (Rp)</label>
          <input type="number" step="any" name="unit_price" min="0" value="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        {{-- Gudang & Lokasi Rak --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Fasilitas Gudang</label>
          <select name="warehouse_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Fasilitas Gudang --</option>
            @foreach($warehouses as $wh)
              <option value="{{ $wh->warehouse_id }}">{{ $wh->name }} ({{ $wh->code }})</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Slot Racking / Denah Rak (Opsional)</label>
          <select name="warehouse_location_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Slot Rak --</option>
            @foreach($locations as $loc)
              <option value="{{ $loc->location_id }}">{{ $loc->full_location_name }} ({{ $loc->slot_type }})</option>
            @endforeach
          </select>
        </div>

        {{-- Batch / Lot & Expiry --}}
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nomor Batch / Lot</label>
          <input type="text" name="batch_number" placeholder="e.g. LOT-2026-081" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tanggal Kadaluarsa (Jika Ada)</label>
          <input type="date" name="expiry_date" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

      </div>

      {{-- Catatan --}}
      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Catatan / Spesifikasi Penanganan</label>
        <textarea name="notes" rows="2" placeholder="Catatan kelembaban, penanganan khusus, atau instruksi stacking..." class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle"></textarea>
      </div>

      {{-- Form Actions --}}
      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeCreateItemModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 btn-indigo text-white shadow-sm">
          Simpan Barang Baru
        </button>
      </div>

    </form>
  </div>
</div>

{{-- MODAL 2: Edit Barang --}}
<div id="editItemModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div>
        <h3 class="fs-5 fw-bold text-body">Edit Data Barang</h3>
        <p class="fs-xs text-body-secondary" id="editItemSubtitle">Perbarui rincian inventaris barang gudang.</p>
      </div>
      <button type="button" onclick="closeEditItemModal()" class="h-8 w-8 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form id="editItemForm" method="POST" class="bs-stack-3">
      @csrf
      @method('PUT')
      
      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kode SKU <span class="text-danger">*</span></label>
          <input type="text" id="edit_sku" name="sku" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nama Barang <span class="text-danger">*</span></label>
          <input type="text" id="edit_name" name="name" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Customer Pemilik</label>
          <select id="edit_customer_id" name="customer_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Customer --</option>
            @foreach($customers as $cust)
              <option value="{{ $cust->customer_id }}">{{ $cust->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kategori Barang <span class="text-danger">*</span></label>
          <select id="edit_category" name="category" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            @foreach($categories as $cat)
              <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Satuan <span class="text-danger">*</span></label>
          <select id="edit_unit" name="unit" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Pcs">Pcs / Buah</option>
            <option value="Sak/Bag">Sak / Bag</option>
            <option value="Box/Karton">Box / Karton</option>
            <option value="Pallet">Pallet</option>
            <option value="Drum/Barel">Drum / Barel</option>
            <option value="Ton">Ton</option>
            <option value="CBM">CBM / Meter Kubik</option>
            <option value="Roll">Roll</option>
            <option value="Set">Set</option>
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Jumlah Stok Saat Ini <span class="text-danger">*</span></label>
          <input type="number" step="any" id="edit_quantity" name="quantity" required min="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Safety / Minimum Stock</label>
          <input type="number" step="any" id="edit_min_stock" name="min_stock" min="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Estimasi Nilai Satuan (Rp)</label>
          <input type="number" step="any" id="edit_unit_price" name="unit_price" min="0" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Fasilitas Gudang</label>
          <select id="edit_warehouse_id" name="warehouse_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Gudang --</option>
            @foreach($warehouses as $wh)
              <option value="{{ $wh->warehouse_id }}">{{ $wh->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Slot Racking / Lokasi Rak</label>
          <select id="edit_warehouse_location_id" name="warehouse_location_id" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="">-- Pilih Slot Rak --</option>
            @foreach($locations as $loc)
              <option value="{{ $loc->location_id }}">{{ $loc->full_location_name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nomor Batch / Lot</label>
          <input type="text" id="edit_batch_number" name="batch_number" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tanggal Kadaluarsa</label>
          <input type="date" id="edit_expiry_date" name="expiry_date" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>

      </div>

      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Catatan / Spesifikasi</label>
        <textarea id="edit_notes" name="notes" rows="2" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle"></textarea>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeEditItemModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 btn-amber text-white shadow-sm">
          Simpan Perubahan
        </button>
      </div>

    </form>
  </div>
</div>

{{-- MODAL 3: Detail Barang Modal --}}
<div id="detailItemModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-xl w-100 p-3 shadow-lg border border-secondary-subtle">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div>
        <span id="dtl_sku" class="px-2 py-1 rounded-2 fs-xs font-monospace fw-bold surface-soft-indigo text-indigo"></span>
        <h3 id="dtl_name" class="fs-5 fw-bold text-body mt-1"></h3>
      </div>
      <button type="button" onclick="closeDetailItemModal()" class="h-8 w-8 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="bs-stack-3 fs-xs">
      <div class="d-grid bs-cols-2 gap-3 p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
        <div>
          <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Customer Pemilik</span>
          <strong id="dtl_customer" class="text-body fs-sm"></strong>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Kategori</span>
          <strong id="dtl_category" class="text-body fs-sm"></strong>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Stok Saat Ini</span>
          <strong id="dtl_qty" class="text-indigo fs-6 fw-bold"></strong>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Batas Safety Stock</span>
          <strong id="dtl_min_stock" class="text-body fs-sm"></strong>
        </div>
      </div>

      <div class="d-grid bs-cols-2 gap-3">
        <div>
          <span class="text-body-secondary d-block fs-2xs">Lokasi Penyimpanan:</span>
          <span id="dtl_location" class="fw-semibold text-body"></span>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs">No Batch / Lot:</span>
          <span id="dtl_batch" class="fw-semibold text-body"></span>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs">Harga Satuan:</span>
          <span id="dtl_price" class="fw-semibold text-body"></span>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs">Total Estimasi Nilai:</span>
          <span id="dtl_total_val" class="fw-bold text-success"></span>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs">Tgl Masuk:</span>
          <span id="dtl_received" class="fw-semibold text-body"></span>
        </div>
        <div>
          <span class="text-body-secondary d-block fs-2xs">Tgl Kadaluarsa:</span>
          <span id="dtl_expiry" class="fw-semibold text-body"></span>
        </div>
      </div>

      <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle">
        <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold mb-1">Catatan Khusus:</span>
        <p id="dtl_notes" class="text-body-secondary fst-italic"></p>
      </div>
    </div>

    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle mt-3">
      <button type="button" onclick="closeDetailItemModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-body-tertiary text-body-secondary">
        Tutup
      </button>
    </div>
  </div>
</div>

{{-- MODAL 4: Barcode / QR Label Preview --}}
<div id="barcodeModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
  <div class="bg-body rounded-4 max-w-sm w-100 p-3 shadow-lg border border-secondary-subtle text-center">
    <div class="d-flex justify-content-end mb-2">
      <button type="button" onclick="closeBarcodeModal()" class="text-body-secondary">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="p-3 border border-2 border-dashed border-secondary-subtle rounded-4 bg-body-tertiary mb-3 d-inline-block w-100">
      <div class="fs-xs fw-bold text-body-secondary text-uppercase mb-1">CSS LOGISTICS WMS</div>
      <h4 id="bc_item_name" class="fs-sm fw-bold text-body mb-3 text-truncate"></h4>
      
      {{-- SVG Barcode Mockup --}}
      <div class="d-flex justify-content-center my-3">
        <div class="p-3 bg-body rounded-3 shadow-sm border border-secondary-subtle d-inline-block">
          <svg class="w-48 h-16" viewBox="0 0 200 60">
            <rect width="200" height="60" fill="white"/>
            <g fill="black">
              <rect x="10" y="5" width="4" height="40"/>
              <rect x="18" y="5" width="2" height="40"/>
              <rect x="24" y="5" width="6" height="40"/>
              <rect x="34" y="5" width="2" height="40"/>
              <rect x="40" y="5" width="4" height="40"/>
              <rect x="48" y="5" width="8" height="40"/>
              <rect x="60" y="5" width="2" height="40"/>
              <rect x="66" y="5" width="6" height="40"/>
              <rect x="76" y="5" width="4" height="40"/>
              <rect x="84" y="5" width="2" height="40"/>
              <rect x="90" y="5" width="8" height="40"/>
              <rect x="102" y="5" width="4" height="40"/>
              <rect x="110" y="5" width="2" height="40"/>
              <rect x="116" y="5" width="6" height="40"/>
              <rect x="126" y="5" width="4" height="40"/>
              <rect x="134" y="5" width="8" height="40"/>
              <rect x="146" y="5" width="2" height="40"/>
              <rect x="152" y="5" width="4" height="40"/>
              <rect x="160" y="5" width="6" height="40"/>
              <rect x="170" y="5" width="2" height="40"/>
              <rect x="176" y="5" width="8" height="40"/>
              <rect x="188" y="5" width="4" height="40"/>
            </g>
          </svg>
        </div>
      </div>
      
      <div id="bc_sku" class="font-monospace fw-bold fs-sm text-body"></div>
      <div id="bc_barcode" class="font-monospace fs-2xs text-body-secondary mt-1"></div>
    </div>

    <button type="button" onclick="window.print()" class="w-100 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
      <i class="fa-solid fa-print"></i>
      <span>Cetak Label Barcode</span>
    </button>
  </div>
</div>

{{-- MODAL 5: Hapus Konfirmasi --}}
<div id="deleteItemModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
  <div class="bg-body rounded-4 max-w-sm w-100 p-3 shadow-lg border border-secondary-subtle text-center">
    <div class="h-12 w-12 rounded-pill surface-soft-rose text-danger d-flex align-items-center justify-content-center mx-auto mb-3">
      <i class="fa-solid fa-triangle-exclamation fs-4"></i>
    </div>
    <h3 class="fs-6 fw-bold text-body">Konfirmasi Hapus Barang</h3>
    <p class="fs-xs text-body-secondary mt-1">Apakah Anda yakin ingin menghapus barang <strong id="del_item_name" class="text-body"></strong> (<span id="del_item_sku" class="font-monospace"></span>)? Tindakan ini tidak dapat dibatalkan.</p>

    <form id="deleteItemForm" method="POST" class="mt-3 d-flex align-items-center justify-content-center gap-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeDeleteItemModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
        Batal
      </button>
      <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-danger text-white shadow-sm">
        Ya, Hapus Barang
      </button>
    </form>
  </div>
</div>

{{-- JavaScript Modal Controls --}}
<script>
  function openCreateItemModal() {
    document.getElementById('createItemModal').classList.remove('d-none');
  }
  function closeCreateItemModal() {
    document.getElementById('createItemModal').classList.add('d-none');
  }

  function openEditItemModal(item) {
    document.getElementById('editItemForm').action = "/super/warehouse/items/" + item.item_id;
    document.getElementById('edit_sku').value = item.sku || '';
    document.getElementById('edit_name').value = item.name || '';
    document.getElementById('edit_customer_id').value = item.customer_id || '';
    document.getElementById('edit_category').value = item.category || 'General Cargo';
    document.getElementById('edit_unit').value = item.unit || 'Pcs';
    document.getElementById('edit_quantity').value = item.quantity || 0;
    document.getElementById('edit_min_stock').value = item.min_stock || 10;
    document.getElementById('edit_unit_price').value = item.unit_price || 0;
    document.getElementById('edit_warehouse_id').value = item.warehouse_id || '';
    document.getElementById('edit_warehouse_location_id').value = item.warehouse_location_id || '';
    document.getElementById('edit_batch_number').value = item.batch_number || '';
    document.getElementById('edit_expiry_date').value = item.expiry_date ? item.expiry_date.substring(0, 10) : '';
    document.getElementById('edit_notes').value = item.notes || '';
    document.getElementById('editItemModal').classList.remove('d-none');
  }
  function closeEditItemModal() {
    document.getElementById('editItemModal').classList.add('d-none');
  }

  function openDetailItemModal(item) {
    document.getElementById('dtl_sku').innerText = item.sku;
    document.getElementById('dtl_name').innerText = item.name;
    document.getElementById('dtl_customer').innerText = item.customer ? item.customer.name : (item.customer_name || 'Umum');
    document.getElementById('dtl_category').innerText = item.category;
    document.getElementById('dtl_qty').innerText = parseFloat(item.quantity).toLocaleString('id-ID') + ' ' + item.unit;
    document.getElementById('dtl_min_stock').innerText = parseFloat(item.min_stock).toLocaleString('id-ID') + ' ' + item.unit;
    document.getElementById('dtl_location').innerText = item.location_name || (item.warehouse ? item.warehouse.name : '-');
    document.getElementById('dtl_batch').innerText = item.batch_number || '-';
    document.getElementById('dtl_price').innerText = 'Rp ' + parseFloat(item.unit_price).toLocaleString('id-ID');
    document.getElementById('dtl_total_val').innerText = 'Rp ' + (parseFloat(item.quantity) * parseFloat(item.unit_price)).toLocaleString('id-ID');
    document.getElementById('dtl_received').innerText = item.received_date ? item.received_date.substring(0, 10) : '-';
    document.getElementById('dtl_expiry').innerText = item.expiry_date ? item.expiry_date.substring(0, 10) : '-';
    document.getElementById('dtl_notes').innerText = item.notes || 'Tidak ada catatan khusus.';
    document.getElementById('detailItemModal').classList.remove('d-none');
  }
  function closeDetailItemModal() {
    document.getElementById('detailItemModal').classList.add('d-none');
  }

  function showBarcodeModal(sku, name, barcode) {
    document.getElementById('bc_item_name').innerText = name;
    document.getElementById('bc_sku').innerText = sku;
    document.getElementById('bc_barcode').innerText = barcode || 'EAN-13 / CODE-128';
    document.getElementById('barcodeModal').classList.remove('d-none');
  }
  function closeBarcodeModal() {
    document.getElementById('barcodeModal').classList.add('d-none');
  }

  function openDeleteItemModal(id, name, sku) {
    document.getElementById('deleteItemForm').action = "/super/warehouse/items/" + id;
    document.getElementById('del_item_name').innerText = name;
    document.getElementById('del_item_sku').innerText = sku;
    document.getElementById('deleteItemModal').classList.remove('d-none');
  }
  function closeDeleteItemModal() {
    document.getElementById('deleteItemModal').classList.add('d-none');
  }
</script>
@endsection
