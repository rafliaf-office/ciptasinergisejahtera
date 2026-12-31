@extends('layouts.super-main')

@section('title', 'Storage & Tata Ruang Gudang')

@section('super_content')
<div class="bs-stack-4">

  {{-- Notification Alerts --}}
  {{-- Header & Action Buttons --}}
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
    <div>
      <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-indigo text-uppercase mb-1">
        <i class="fa-solid fa-cubes-stacked"></i>
        <span>Warehouse Storage & Rack Layout</span>
      </div>
      <h1 class="fs-3 fw-bold text-body">Storage & Tata Ruang Gudang</h1>
      <p class="fs-sm text-body-secondary mt-1">Visualisasi denah rak, monitoring slot kosong vs terisi, dan kapasitas terpasang gudang.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" onclick="openCreateLocationModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-plus text-indigo"></i>
        <span>Tambah Slot Rak</span>
      </button>
      <button type="button" onclick="openCreateWarehouseModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold shadow-sm">
        <i class="fa-solid fa-warehouse"></i>
        <span>Tambah Fasilitas Gudang</span>
      </button>
    </div>
  </div>

  {{-- Warehouse Selection Tabs --}}
  <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1 custom-scrollbar">
    @foreach($warehouses as $wh)
      @php
        $isSelected = $currentWarehouse && $currentWarehouse->warehouse_id == $wh->warehouse_id;
      @endphp
      <button type="button" data-href="{{ route('super.warehouse.storage', ['warehouse_id' => $wh->warehouse_id]) }}" class="px-3 py-3 rounded-4 border fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 flex-shrink-0 {{ $isSelected ? 'border btn-indigo border-primary-subtle text-white shadow-sm' : 'border bg-body border-secondary-subtle text-body-secondary' }}">
        <i class="fa-solid fa-warehouse {{ $isSelected ? 'text-white' : 'text-indigo' }}"></i>
        <span>{{ $wh->name }}</span>
        <span class="px-2 py-1 rounded-pill fs-2xs font-monospace {{ $isSelected ? 'bg-body text-white' : 'bg-body-tertiary text-body-secondary' }}">
          {{ $wh->code }}
        </span>
      </button>
    @endforeach
  </div>

  @if($currentWarehouse)
    {{-- Active Warehouse Info & Capacity Gauges --}}
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
      
      {{-- Warehouse Details --}}
      <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="px-2 py-1 rounded-2 fs-2xs fw-bold font-monospace surface-soft-indigo text-indigo">{{ $currentWarehouse->code }}</span>
            <span class="px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-emerald text-success">{{ $currentWarehouse->status }}</span>
          </div>
          <h3 class="fs-6 fw-bold text-body">{{ $currentWarehouse->name }}</h3>
          <p class="fs-xs text-body-secondary mt-1">{{ $currentWarehouse->address ?: $currentWarehouse->city }}</p>
        </div>
        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
          <span class="text-body-secondary">Tipe: <strong>{{ $currentWarehouse->type }}</strong></span>
          <button type="button" onclick="openEditWarehouseModal({{ json_encode($currentWarehouse) }})" class="text-indigo fw-semibold fs-xs">
            Edit Gudang
          </button>
        </div>
      </div>

      {{-- Total Area & Volume --}}
      <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Kapasitas Luas & Volume</span>
        <div class="mt-3 bs-stack-2">
          <div class="d-flex align-items-center justify-content-between">
            <span class="fs-xs text-body-secondary">Luas Total</span>
            <strong class="fs-sm text-body">{{ number_format($currentWarehouse->total_area_m2, 0, ',', '.') }} m²</strong>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <span class="fs-xs text-body-secondary">Volume Kubikasi</span>
            <strong class="fs-sm text-body">{{ number_format($currentWarehouse->total_volume_cbm, 0, ',', '.') }} CBM</strong>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <span class="fs-xs text-body-secondary">Maksimal Pallet</span>
            <strong class="fs-sm text-indigo">{{ number_format($currentWarehouse->max_pallet_capacity) }} Pallet</strong>
          </div>
        </div>
      </div>

      {{-- Slot Occupancy breakdown --}}
      <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Status Slot Rak ({{ $totalSlots }} Total)</span>
        <div class="d-grid bs-cols-3 gap-2 mt-3 text-center">
          <div class="p-2 rounded-3 surface-soft-emerald border border-success-subtle">
            <span class="fs-2xs fw-bold text-success d-block text-uppercase">Kosong</span>
            <strong class="fs-6 text-success">{{ $availableSlots }}</strong>
          </div>
          <div class="p-2 rounded-3 surface-soft-rose border border-danger-subtle">
            <span class="fs-2xs fw-bold text-danger d-block text-uppercase">Terisi</span>
            <strong class="fs-6 text-danger">{{ $occupiedSlots }}</strong>
          </div>
          <div class="p-2 rounded-3 bg-body-tertiary border border-secondary-subtle">
            <span class="fs-2xs fw-bold text-body-secondary d-block text-uppercase">Maint.</span>
            <strong class="fs-6 text-body-secondary">{{ $maintenanceSlots }}</strong>
          </div>
        </div>
      </div>

      {{-- Occupancy Gauge --}}
      <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between">
        @php
          $occRate = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100, 1) : $currentWarehouse->occupancy_percentage;
        @endphp
        <div>
          <span class="fs-xs fw-semibold text-body-secondary text-uppercase">Tingkat Okupansi Terpakai</span>
          <div class="fs-3 fw-bold text-body mt-2">{{ $occRate }}%</div>
        </div>
        <div class="w-100 bg-body-tertiary rounded-pill h-2.5 overflow-hidden mt-3">
          <div class="h-2.5 rounded-pill {{ $occRate > 85 ? 'bg-danger text-white' : ($occRate > 60 ? 'btn-amber' : 'btn-indigo') }}" style="width: {{ min(100, $occRate) }}%"></div>
        </div>
      </div>

    </div>

    {{-- INTERACTIVE VISUAL RACKING & ZONE MAP --}}
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm bs-stack-4">
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 pb-3 border-bottom border-secondary-subtle">
        <div>
          <h2 class="fs-6 fw-bold text-body">Denah Visual Racking & Storage Grid</h2>
          <p class="fs-xs text-body-secondary">Representasi visual posisi rak, level penyimpanan, dan status beban/pallet.</p>
        </div>
        
        {{-- Color Legend --}}
        <div class="d-flex align-items-center gap-3 flex-wrap fs-xs">
          <div class="d-flex align-items-center gap-2">
            <span class="w-3 h-3 rounded-2 bg-success text-white d-inline-block"></span>
            <span class="text-body-secondary fw-medium">Kosong (Available)</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="w-3 h-3 rounded-2 btn-amber d-inline-block"></span>
            <span class="text-body-secondary fw-medium">Sebagian (Partial)</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="w-3 h-3 rounded-2 bg-danger text-white d-inline-block"></span>
            <span class="text-body-secondary fw-medium">Penuh (Full)</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="w-3 h-3 rounded-2 bg-secondary d-inline-block"></span>
            <span class="text-body-secondary fw-medium">Maintenance</span>
          </div>
        </div>
      </div>

      @if(empty($zonesGrouped))
        <div class="py-3 text-center text-body-secondary">
          <i class="fa-solid fa-cubes fs-1 mb-3 text-light"></i>
          <p class="fs-sm fw-medium text-body-secondary">Belum ada data slot / rak yang dibuat untuk fasilitas gudang ini.</p>
          <button type="button" onclick="openCreateLocationModal()" class="mt-3 d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-semibold">
            <i class="fa-solid fa-plus"></i> Tambah Slot Rak Pertama
          </button>
        </div>
      @else
        <div class="bs-stack-5">
          @foreach($zonesGrouped as $zoneName => $racks)
            <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                  <span class="px-2 py-1 rounded-3 fs-xs fw-bold bg-dark text-white text-uppercase">{{ $zoneName }}</span>
                  <span class="fs-xs fw-semibold text-body-secondary">{{ count($racks) }} Baris Rak</span>
                </div>
              </div>

              {{-- Racks Grid --}}
              <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-4 gap-3">
                @foreach($racks as $rackCode => $slots)
                  <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm bs-stack-2">
                    <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-2">
                      <span class="fs-xs fw-bold text-body font-monospace"><i class="fa-solid fa-bars-staggered text-indigo me-1"></i> {{ $rackCode }}</span>
                      <span class="fs-2xs text-body-secondary">{{ count($slots) }} Level</span>
                    </div>

                    {{-- Levels within this Rack --}}
                    <div class="bs-stack-2">
                      @foreach($slots as $slot)
                        @php
                          $slotBg = match($slot->current_occupancy) {
                            'empty' => ($slot->status === 'maintenance' ? 'border bg-body-tertiary border-secondary-subtle text-body-secondary' : 'border surface-soft-emerald border-success-subtle text-success'),
                            'partial' => 'border surface-soft-amber border-warning-subtle text-warning',
                            'full' => 'border surface-soft-rose border-danger-subtle text-danger',
                            default => 'border bg-body-tertiary border-secondary-subtle text-body-secondary'
                          };
                          $badgeDot = match($slot->current_occupancy) {
                            'empty' => ($slot->status === 'maintenance' ? 'bg-secondary' : 'bg-success text-white'),
                            'partial' => 'btn-amber',
                            'full' => 'bg-danger text-white',
                            default => 'bg-secondary'
                          };
                        @endphp
                        <div class="p-2 rounded-3 border fs-xs d-flex align-items-center justify-content-between cursor-pointer {{ $slotBg }}" onclick="openSlotDetailModal({{ json_encode($slot) }})">
                          <div class="d-flex align-items-center gap-2">
                            <span class="w-2 h-2 rounded-pill {{ $badgeDot }}"></span>
                            <div>
                              <strong class="font-monospace fs-xs d-block lh-sm">{{ $slot->bin_code }}</strong>
                              <span class="fs-2xs opacity-75">{{ $slot->level_code }} • {{ $slot->slot_type }}</span>
                            </div>
                          </div>
                          <div class="text-end">
                            <span class="fs-2xs fw-bold text-uppercase">{{ $slot->current_occupancy }}</span>
                            <span class="fs-2xs opacity-75 d-block">Max {{ number_format($slot->max_weight_kg) }}kg</span>
                          </div>
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endforeach
              </div>

            </div>
          @endforeach
        </div>
      @endif

    </div>

    {{-- Locations Data Table List --}}
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
      <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
        <div>
          <h3 class="fs-sm fw-bold text-body">Daftar Semua Slot Rak di {{ $currentWarehouse->name }}</h3>
          <p class="fs-xs text-body-secondary">Tabel rincian kapasitas beban, tipe slot, dan reservasi customer</p>
        </div>
      </div>

      <div class="table-responsive">
        <table class="w-100 text-start border-collapse fs-xs text-nowrap">
          <thead>
            <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
              <th class="py-3 px-3">Kode Slot / Bin</th>
              <th class="py-3 px-3">Zona & Rak</th>
              <th class="py-3 px-3">Level</th>
              <th class="py-3 px-3">Tipe Slot</th>
              <th class="py-3 px-3">Beban Maksimal</th>
              <th class="py-3 px-3">Pallet</th>
              <th class="py-3 px-3">Status Okupansi</th>
              <th class="py-3 px-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="bs-divide-y">
            @forelse($locations as $loc)
              <tr class="">
                <td class="py-3 px-3 font-monospace fw-bold text-indigo">{{ $loc->bin_code }}</td>
                <td class="py-3 px-3 fw-semibold text-body">{{ $loc->zone_code }} • {{ $loc->rack_code }}</td>
                <td class="py-3 px-3 text-body-secondary">{{ $loc->level_code }}</td>
                <td class="py-3 px-3">{{ $loc->slot_type }}</td>
                <td class="py-3 px-3">{{ number_format($loc->max_weight_kg) }} kg</td>
                <td class="py-3 px-3">{{ $loc->capacity_pallet }} Pallet</td>
                <td class="py-3 px-3">
                  <span class="px-2 py-1 rounded-pill fs-2xs fw-bold text-uppercase {{ $loc->current_occupancy === 'empty' ? 'surface-soft-emerald text-success' : ($loc->current_occupancy === 'partial' ? 'surface-soft-amber text-warning' : 'surface-soft-rose text-danger') }}">
                    {{ $loc->current_occupancy }}
                  </span>
                </td>
                <td class="py-3 px-3 text-center text-nowrap">
                  <div class="d-flex align-items-center justify-content-center gap-2">
                    <button type="button" onclick="openEditLocationModal({{ json_encode($loc) }})" class="h-7 w-7 rounded-3 bg-body-tertiary text-body-secondary" title="Edit Slot">
                      <i class="fa-solid fa-pen fs-2xs"></i>
                    </button>
                    <button type="button" onclick="openDeleteLocationModal({{ $loc->location_id }}, '{{ $loc->bin_code }}')" class="h-7 w-7 rounded-3 bg-body-tertiary text-body-secondary" title="Hapus Slot">
                      <i class="fa-solid fa-trash-can fs-2xs"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="py-3 text-center text-body-secondary">Tidak ada slot lokasi rak.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @endif

</div>

{{-- MODAL 1: Tambah Fasilitas Gudang --}}
<div id="createWarehouseModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-xl w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <h3 class="fs-5 fw-bold text-body">Tambah Fasilitas Gudang Baru</h3>
      <button type="button" onclick="closeCreateWarehouseModal()" class="text-body-secondary">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form action="{{ route('super.warehouse.warehouse_store') }}" method="POST" class="bs-stack-3">
      @csrf
      <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kode Gudang <span class="text-danger">*</span></label>
          <input type="text" name="code" required placeholder="e.g. WH-05" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace text-uppercase">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nama Fasilitas Gudang <span class="text-danger">*</span></label>
          <input type="text" name="name" required placeholder="e.g. Gudang Transit Perak" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tipe Gudang <span class="text-danger">*</span></label>
          <select name="type" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="General Cargo">General Cargo</option>
            <option value="Cold Storage">Cold Storage (Pendingin)</option>
            <option value="Bonded / Berikat">Bonded / Berikat</option>
            <option value="Hazardous / Dangerous Goods">Hazardous / Dangerous Goods</option>
            <option value="Open Yard Storage">Open Yard Storage (Lapangan Terbuka)</option>
          </select>
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kota</label>
          <input type="text" name="city" value="Surabaya" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Luas Total (m²) <span class="text-danger">*</span></label>
          <input type="number" step="any" name="total_area_m2" required value="1000" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kapasitas Maksimal Pallet <span class="text-danger">*</span></label>
          <input type="number" name="max_pallet_capacity" required value="500" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">PIC Gudang</label>
          <input type="text" name="pic_name" placeholder="Nama Kepala Gudang" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Status Operasional</label>
          <select name="status" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Aktif">Aktif</option>
            <option value="Maintenance">Maintenance</option>
            <option value="Penuh">Penuh</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </div>
      </div>

      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Alamat Lengkap</label>
        <textarea name="address" rows="2" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle"></textarea>
      </div>

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeCreateWarehouseModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 btn-indigo text-white">
          Simpan Fasilitas
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL 2: Tambah Slot Rak Baru --}}
<div id="createLocationModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 overflow-y-auto">
  <div class="bg-body rounded-4 max-w-lg w-100 p-3 shadow-lg border border-secondary-subtle my-3">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <h3 class="fs-5 fw-bold text-body">Tambah Slot Rak / Lokasi Baru</h3>
      <button type="button" onclick="closeCreateLocationModal()" class="text-body-secondary">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form action="{{ route('super.warehouse.location_store') }}" method="POST" class="bs-stack-3">
      @csrf
      
      <div>
        <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Fasilitas Gudang <span class="text-danger">*</span></label>
        <select name="warehouse_id" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
          @foreach($warehouses as $wh)
            <option value="{{ $wh->warehouse_id }}" {{ $currentWarehouse && $currentWarehouse->warehouse_id == $wh->warehouse_id ? 'selected' : '' }}>
              {{ $wh->name }} ({{ $wh->code }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="d-grid bs-cols-3 gap-3">
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Zona <span class="text-danger">*</span></label>
          <input type="text" name="zone_code" required placeholder="e.g. Zone A" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Baris Rak <span class="text-danger">*</span></label>
          <input type="text" name="rack_code" required placeholder="e.g. R-01" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Level <span class="text-danger">*</span></label>
          <input type="text" name="level_code" required value="L1" placeholder="e.g. L1" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle font-monospace">
        </div>
      </div>

      <div class="d-grid bs-cols-2 gap-3">
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tipe Slot <span class="text-danger">*</span></label>
          <select name="slot_type" required class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="Rack Pallet">Rack Pallet</option>
            <option value="Floor Space">Floor Space</option>
            <option value="Bulk / Curah">Bulk / Curah</option>
            <option value="Shelving Box">Shelving Box</option>
            <option value="Cold Room">Cold Room</option>
          </select>
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Beban Maksimal (kg)</label>
          <input type="number" step="any" name="max_weight_kg" value="2000" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kapasitas Pallet</label>
          <input type="number" name="capacity_pallet" value="2" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle">
        </div>
        <div>
          <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Status Okupansi</label>
          <select name="current_occupancy" class="w-100 px-3 py-2 fs-xs rounded-3 border border-secondary-subtle bg-body">
            <option value="empty">Kosong (Empty)</option>
            <option value="partial">Sebagian (Partial)</option>
            <option value="full">Penuh (Full)</option>
          </select>
        </div>
      </div>

      <input type="hidden" name="status" value="available">

      <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
        <button type="button" onclick="closeCreateLocationModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 text-body-secondary">
          Batal
        </button>
        <button type="submit" class="px-3 py-2 fs-xs fw-semibold rounded-3 btn-indigo text-white">
          Simpan Slot Rak
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL 3: Slot Detail Popover --}}
<div id="slotDetailModal" class="position-fixed inset-0 z-50 d-none app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3">
  <div class="bg-body rounded-4 max-w-sm w-100 p-3 shadow-lg border border-secondary-subtle">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
      <div>
        <span id="sd_bin_code" class="fs-sm font-monospace fw-bold text-indigo"></span>
        <h4 id="sd_zone_rack" class="fs-xs text-body-secondary fw-medium"></h4>
      </div>
      <button type="button" onclick="closeSlotDetailModal()" class="text-body-secondary">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="bs-stack-2 fs-xs">
      <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
        <span class="text-body-secondary">Tipe Slot:</span>
        <strong id="sd_slot_type" class="text-body"></strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
        <span class="text-body-secondary">Beban Maksimal:</span>
        <strong id="sd_max_weight" class="text-body"></strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
        <span class="text-body-secondary">Kapasitas Pallet:</span>
        <strong id="sd_capacity_pallet" class="text-body"></strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
        <span class="text-body-secondary">Status Okupansi:</span>
        <span id="sd_occupancy" class="fw-bold text-uppercase"></span>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
        <span class="text-body-secondary">Status Operasional:</span>
        <span id="sd_status" class="fw-bold"></span>
      </div>
    </div>

    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle mt-3">
      <button type="button" onclick="closeSlotDetailModal()" class="px-3 py-2 fs-xs fw-semibold rounded-3 bg-body-tertiary text-body-secondary">
        Tutup
      </button>
    </div>
  </div>
</div>

<script>
  function openCreateWarehouseModal() {
    document.getElementById('createWarehouseModal').classList.remove('d-none');
  }
  function closeCreateWarehouseModal() {
    document.getElementById('createWarehouseModal').classList.add('d-none');
  }

  function openCreateLocationModal() {
    document.getElementById('createLocationModal').classList.remove('d-none');
  }
  function closeCreateLocationModal() {
    document.getElementById('createLocationModal').classList.add('d-none');
  }

  function openSlotDetailModal(slot) {
    document.getElementById('sd_bin_code').innerText = slot.bin_code;
    document.getElementById('sd_zone_rack').innerText = slot.zone_code + ' • ' + slot.rack_code + ' • ' + slot.level_code;
    document.getElementById('sd_slot_type').innerText = slot.slot_type;
    document.getElementById('sd_max_weight').innerText = parseFloat(slot.max_weight_kg).toLocaleString('id-ID') + ' kg';
    document.getElementById('sd_capacity_pallet').innerText = slot.capacity_pallet + ' Pallet';
    document.getElementById('sd_occupancy').innerText = slot.current_occupancy;
    document.getElementById('sd_status').innerText = slot.status;
    document.getElementById('slotDetailModal').classList.remove('d-none');
  }
  function closeSlotDetailModal() {
    document.getElementById('slotDetailModal').classList.add('d-none');
  }
</script>
@endsection
