@extends('layouts.super-main')

@section('title', 'Dashboard Gudang & Pergudangan')

@section('super_content')
<div class="bs-stack-4">

  {{-- Page Header --}}
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <div>
      <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-indigo text-uppercase mb-1">
        <i class="fa-solid fa-warehouse"></i>
        <span>Warehouse Management System (WMS)</span>
      </div>
      <h1 class="fs-3 fw-bold text-body">Ringkasan & Dashboard Gudang</h1>
      <p class="fs-sm text-body-secondary mt-1">Monitoring inventaris barang, okupansi kapasitas rak, kontrak sewa gudang, dan mutasi barang.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" data-href="{{ route('super.warehouse.items') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-boxes-packing"></i>
        <span>Kelola Barang</span>
      </button>
      <button type="button" data-href="{{ route('super.warehouse.movements') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-truck-ramp-box text-indigo"></i>
        <span>Catat Inbound / Outbound</span>
      </button>
      <button type="button" data-href="{{ route('super.warehouse.leases') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-file-signature text-success"></i>
        <span>Sewa Gudang</span>
      </button>
    </div>
  </div>

  {{-- Top Metrics KPI Cards Grid --}}
  <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
    
    {{-- Card 1: Total SKU & Stok Barang --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Item Barang</span>
        <div class="h-10 w-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
          <i class="fa-solid fa-boxes-stacked fs-5"></i>
        </div>
      </div>
      <div class="mt-3">
        <div class="fs-3 fw-bold text-body">{{ number_format($totalItemsCount) }} <span class="fs-xs fw-semibold text-body-secondary fw-normal">SKU</span></div>
        <p class="fs-xs text-body-secondary mt-1 d-flex align-items-center gap-2">
          <span class="d-inline-block w-2 h-2 rounded-pill bg-success text-white"></span>
          <span>Total Kuantitas: <strong>{{ number_format($totalStockQty, 0, ',', '.') }}</strong> Unit/Sak/Box</span>
        </p>
      </div>
    </div>

    {{-- Card 2: Okupansi Storage Rak --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Okupansi Rak & Storage</span>
        <div class="h-10 w-10 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
          <i class="fa-solid fa-cubes-stacked fs-5"></i>
        </div>
      </div>
      <div class="mt-3">
        <div class="fs-3 fw-bold text-body">{{ $overallOccupancyRate }}%</div>
        <div class="w-100 bg-body-tertiary rounded-pill h-1.5 mt-2 overflow-hidden">
          <div class="bg-primary text-white h-1.5 rounded-pill" style="width: {{ min(100, $overallOccupancyRate) }}%"></div>
        </div>
        <p class="fs-xs text-body-secondary mt-2">
          Terisi: <strong>{{ $occupiedLocations }}</strong> dari <strong>{{ $totalLocations }}</strong> Slot Racking
        </p>
      </div>
    </div>

    {{-- Card 3: Sewa Gudang Aktif --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Kontrak Sewa Aktif</span>
        <div class="h-10 w-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
          <i class="fa-solid fa-file-signature fs-5"></i>
        </div>
      </div>
      <div class="mt-3">
        <div class="fs-3 fw-bold text-body">{{ $activeLeasesCount }} <span class="fs-xs fw-semibold text-body-secondary fw-normal">Kontrak</span></div>
        <p class="fs-xs text-body-secondary mt-1">
          Area Disewa: <strong>{{ number_format($totalLeasedAreaM2, 0, ',', '.') }} m²</strong> ({{ number_format($totalLeasedPallets) }} Pallet)
        </p>
      </div>
    </div>

    {{-- Card 4: Estimasi Nilai Barang --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Estimasi Nilai Inventaris</span>
        <div class="h-10 w-10 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
          <i class="fa-solid fa-vault fs-5"></i>
        </div>
      </div>
      <div class="mt-3">
        <div class="fs-3 fw-bold text-body text-truncate" title="Rp {{ number_format($totalStockValue, 0, ',', '.') }}">
          Rp {{ number_format($totalStockValue / 1000000, 1, ',', '.') }} <span class="fs-xs fw-semibold text-body-secondary fw-normal">Jt</span>
        </div>
        <p class="fs-xs text-body-secondary mt-1">
          Nilai Total: Rp {{ number_format($totalStockValue, 0, ',', '.') }}
        </p>
      </div>
    </div>

  </div>

  {{-- Warning & Alert Banners Grid (Low Stock & Expiring Leases) --}}
  <div class="d-grid bs-cols-1 bs-lg-cols-2 gap-3">
    
    {{-- Low Stock Alert List --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="d-flex h-2.5 w-2.5 rounded-pill bg-danger text-white animate-pulse"></span>
            <h2 class="fs-sm fw-bold text-body">Peringatan Stok Menipis (Low Stock)</h2>
          </div>
          <a href="{{ route('super.warehouse.items', ['status' => 'Low Stock']) }}" class="fs-xs fw-semibold text-indigo">
            Lihat Semua <i class="fa-solid fa-arrow-right fs-2xs ms-1"></i>
          </a>
        </div>

        @if($lowStockItems->isEmpty())
          <div class="py-3 text-center text-body-secondary">
            <i class="fa-solid fa-circle-check text-success fs-2 mb-2"></i>
            <p class="fs-xs fw-medium text-body-secondary">Semua stok barang gudang berada dalam batas aman.</p>
          </div>
        @else
          <div class="bs-stack-2">
            @foreach($lowStockItems as $item)
              <div class="d-flex align-items-center justify-content-between p-3 rounded-3 surface-soft-rose border border-danger-subtle">
                <div class="min-w-0 flex-grow-1 pe-3">
                  <div class="d-flex align-items-center gap-2">
                    <span class="fs-xs fw-bold text-body text-truncate">{{ $item->name }}</span>
                    <span class="px-2 py-1 rounded-2 fs-2xs font-monospace fw-semibold surface-soft-rose text-danger">{{ $item->sku }}</span>
                  </div>
                  <div class="fs-2xs text-body-secondary mt-1">
                    Customer: <span class="fw-medium text-body-secondary">{{ $item->customer ? $item->customer->name : ($item->customer_name ?? 'Umum') }}</span>
                  </div>
                </div>
                <div class="text-end flex-shrink-0">
                  <span class="fs-xs fw-bold text-danger">{{ number_format($item->quantity, 0, ',', '.') }} {{ $item->unit }}</span>
                  <div class="fs-2xs text-body-secondary">Min: {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}</div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    {{-- Expiring Leases Alert List --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="d-flex h-2.5 w-2.5 rounded-pill btn-amber"></span>
            <h2 class="fs-sm fw-bold text-body">Sewa Gudang Hampir Berakhir (≤ 30 Hari)</h2>
          </div>
          <a href="{{ route('super.warehouse.leases', ['status' => 'Hampir Berakhir']) }}" class="fs-xs fw-semibold text-indigo">
            Kelola Sewa <i class="fa-solid fa-arrow-right fs-2xs ms-1"></i>
          </a>
        </div>

        @if($expiringLeases->isEmpty())
          <div class="py-3 text-center text-body-secondary">
            <i class="fa-solid fa-calendar-check text-success fs-2 mb-2"></i>
            <p class="fs-xs fw-medium text-body-secondary">Tidak ada kontrak sewa gudang yang akan jatuh tempo dalam 30 hari ke depan.</p>
          </div>
        @else
          <div class="bs-stack-2">
            @foreach($expiringLeases as $lease)
              @php
                $rem = $lease->remaining_days;
              @endphp
              <div class="d-flex align-items-center justify-content-between p-3 rounded-3 surface-soft-amber border border-warning-subtle">
                <div class="min-w-0 flex-grow-1 pe-3">
                  <div class="d-flex align-items-center gap-2">
                    <span class="fs-xs fw-bold text-body text-truncate">{{ $lease->customer ? $lease->customer->name : $lease->customer_name }}</span>
                    <span class="px-2 py-1 rounded-2 fs-2xs font-monospace fw-semibold surface-soft-amber text-warning">{{ $lease->lease_number }}</span>
                  </div>
                  <div class="fs-2xs text-body-secondary mt-1 text-truncate">
                    Lokasi: {{ $lease->zone_or_space_name ?? ($lease->warehouse ? $lease->warehouse->name : 'Gudang') }}
                  </div>
                </div>
                <div class="text-end flex-shrink-0">
                  <span class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-amber-200 text-warning">
                    {{ $rem <= 0 ? 'Hari Ini' : "Sisa {$rem} Hari" }}
                  </span>
                  <div class="fs-2xs text-body-secondary mt-1">Exp: {{ $lease->end_date ? $lease->end_date->format('d M Y') : '-' }}</div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

  </div>

  {{-- Warehouse Facilities Overview & Recent Movements Grid --}}
  <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
    
    {{-- Facilities Cards (2 Cols) --}}
    <div class="bs-lg-col-span-2 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
      <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
        <div>
          <h2 class="fs-sm fw-bold text-body">Fasilitas Gudang & Kapasitas Terpasang</h2>
          <p class="fs-xs text-body-secondary">Status fasilitas pergudangan aktif dan utilisasi kapasitas</p>
        </div>
        <button type="button" data-href="{{ route('super.warehouse.storage') }}" class="border-0 d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-indigo text-indigo fs-xs fw-semibold">
          <i class="fa-solid fa-cubes-stacked"></i>
          <span>Visual Denah Rak</span>
        </button>
      </div>

      <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
        @foreach($warehouses as $wh)
          @php
            $occPct = $wh->occupancy_percentage;
          @endphp
          <div class="p-3 rounded-3 border border-secondary-subtle">
            <div class="d-flex align-items-start justify-content-between">
              <div>
                <div class="d-flex align-items-center gap-2">
                  <span class="px-2 py-1 rounded-2 fs-2xs fw-bold font-monospace surface-soft-indigo text-indigo">{{ $wh->code }}</span>
                  <span class="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary">{{ $wh->type }}</span>
                </div>
                <h3 class="fs-sm fw-bold text-body mt-2">{{ $wh->name }}</h3>
                <p class="fs-xs text-body-secondary mt-1">{{ $wh->city }} • PIC: {{ $wh->pic_name ?? '-' }}</p>
              </div>
              <span class="px-2 py-1 rounded-pill fs-2xs fw-semibold {{ $wh->status === 'Aktif' ? 'surface-soft-emerald text-success' : 'bg-body-tertiary text-body-secondary' }}">
                {{ $wh->status }}
              </span>
            </div>

            <div class="mt-3 pt-3 border-top border-secondary-subtle">
              <div class="d-flex align-items-center justify-content-between fs-xs mb-2">
                <span class="text-body-secondary fw-medium">Utilisasi Kapasitas</span>
                <span class="fw-bold text-body">{{ $occPct }}%</span>
              </div>
              <div class="w-100 bg-body-secondary rounded-pill h-2 overflow-hidden">
                <div class="h-2 rounded-pill {{ $occPct > 85 ? 'bg-danger text-white' : ($occPct > 60 ? 'btn-amber' : 'btn-indigo') }}" style="width: {{ min(100, $occPct) }}%"></div>
              </div>

              <div class="d-grid bs-cols-3 gap-2 mt-3 pt-2 text-center border-top border-secondary-subtle fs-2xs">
                <div>
                  <span class="text-body-secondary d-block">Luas Total</span>
                  <strong class="text-body">{{ number_format($wh->total_area_m2, 0, ',', '.') }} m²</strong>
                </div>
                <div>
                  <span class="text-body-secondary d-block">Maks Pallet</span>
                  <strong class="text-body">{{ number_format($wh->max_pallet_capacity) }}</strong>
                </div>
                <div>
                  <span class="text-body-secondary d-block">Total Item</span>
                  <strong class="text-body">{{ $wh->items_count }} SKU</strong>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Recent Inbound & Outbound Activity (1 Col) --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
          <div>
            <h2 class="fs-sm fw-bold text-body">Aktivitas Mutasi Terbaru</h2>
            <p class="fs-xs text-body-secondary">Aliran barang masuk & keluar</p>
          </div>
          <a href="{{ route('super.warehouse.movements') }}" class="fs-xs fw-semibold text-indigo">
            Semua <i class="fa-solid fa-arrow-right fs-2xs"></i>
          </a>
        </div>

        @if($recentMovements->isEmpty())
          <div class="py-3 text-center text-body-secondary">
            <i class="fa-solid fa-truck-ramp-box text-light fs-2 mb-2"></i>
            <p class="fs-xs">Belum ada riwayat mutasi barang tercatat.</p>
          </div>
        @else
          <div class="bs-stack-3">
            @foreach($recentMovements as $mov)
              <div class="d-flex align-items-start gap-3 p-2 rounded-3">
                <div class="h-8 w-8 rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center {{ $mov->type === 'inbound' ? 'surface-soft-emerald text-success' : 'surface-soft-cyan text-primary' }}">
                  <i class="fa-solid {{ $mov->type === 'inbound' ? 'fa-arrow-down' : 'fa-arrow-up' }} fs-xs"></i>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-body text-truncate">{{ $mov->item_name }}</span>
                    <span class="fs-2xs fw-bold {{ $mov->type === 'inbound' ? 'text-success' : 'text-primary' }}">
                      {{ $mov->type === 'inbound' ? '+' : '-' }}{{ number_format($mov->quantity, 0, ',', '.') }} {{ $mov->unit }}
                    </span>
                  </div>
                  <div class="fs-2xs text-body-secondary d-flex align-items-center justify-content-between mt-1">
                    <span class="text-truncate">{{ $mov->customer ? $mov->customer->name : $mov->customer_name }}</span>
                    <span class="fs-2xs text-body-secondary flex-shrink-0">{{ $mov->movement_date ? $mov->movement_date->diffForHumans() : '' }}</span>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <div class="mt-3 pt-3 border-top border-secondary-subtle text-center">
        <a href="{{ route('super.warehouse.movements') }}" class="d-inline-flex align-items-center justify-content-center gap-2 w-100 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-xs fw-semibold">
          <i class="fa-solid fa-plus-circle text-indigo"></i>
          <span>Buat Mutasi Baru</span>
        </a>
      </div>
    </div>

  </div>

</div>
@endsection
