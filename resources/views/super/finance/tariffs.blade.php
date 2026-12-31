@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Notification Messages -->
    <!-- 1. Header Page Title & Action Buttons -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-4 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100 flex-shrink-0">
                <i class="fa-solid fa-tags fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Master Tarif & Harga Layanan Depo</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                        <span class="w-1.5 h-1.5 rounded-pill bg-success text-white me-2 animate-pulse"></span>
                        Terkoneksi Database
                    </span>
                </div>
                <p class="fs-xs text-body-secondary mt-1">
                    Kelola harga standar LoLo, storage kontainer, storage gudang, washing, repair, dan handling kargo depo.
                </p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="openAddTariffModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow shadow-indigo-100 cursor-pointer">
                <i class="fa-solid fa-circle-plus fs-xs"></i>
                <span>Tambah Tarif Baru</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.invoice_create') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3">
                <i class="fa-solid fa-file-circle-plus text-indigo"></i>
                <span>Buat Invoice</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.invoices') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3">
                <i class="fa-solid fa-file-invoice text-body-secondary"></i>
                <span>Daftar Tagihan</span>
            </button>
        </div>
    </div>

    <!-- 2. KPI Summary Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Card 1: Total Tarif -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Total Master Tarif</span>
                <div class="fs-3 fw-bold text-body mt-1">{{ $stats['total'] }} <span class="fs-xs fw-semibold text-success">({{ $stats['active'] }} Aktif)</span></div>
                <p class="fs-2xs text-body-secondary mt-1">Tersimpan dalam database</p>
            </div>
            <div class="w-11 h-11 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-5">
                <i class="fa-solid fa-database"></i>
            </div>
        </div>

        <!-- Card 2: LOLO Container -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Tarif LOLO Container</span>
                <div class="fs-3 fw-bold text-success mt-1">{{ $stats['lolo_count'] }} <span class="fs-xs text-body-secondary fw-normal">Layanan</span></div>
                <p class="fs-2xs text-body-secondary mt-1">Rata-rata: Rp {{ number_format($stats['avg_lolo'], 0, ',', '.') }}/lift</p>
            </div>
            <div class="w-11 h-11 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-5">
                <i class="fa-solid fa-truck-ramp-box"></i>
            </div>
        </div>

        <!-- Card 3: Storage Yard & Gudang -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Tarif Storage & Gudang</span>
                <div class="fs-3 fw-bold text-primary mt-1">{{ $stats['storage_container_count'] + $stats['storage_gudang_count'] }} <span class="fs-xs text-body-secondary fw-normal">Layanan</span></div>
                <p class="fs-2xs text-body-secondary mt-1">Yard Kontainer & Gudang Indoor</p>
            </div>
            <div class="w-11 h-11 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-5">
                <i class="fa-solid fa-cubes-stacked"></i>
            </div>
        </div>

        <!-- Card 4: Washing, Repair & Lainnya -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="fs-2xs fw-bold text-body-secondary text-uppercase d-block">Washing, Repair & Lainnya</span>
                <div class="fs-3 fw-bold text-warning mt-1">{{ $stats['washing_count'] + $stats['repair_count'] + $stats['other_count'] }} <span class="fs-xs text-body-secondary fw-normal">Layanan</span></div>
                <p class="fs-2xs text-body-secondary mt-1">Cuci, M&R, Reefer & Cargo Handling</p>
            </div>
            <div class="w-11 h-11 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-5">
                <i class="fa-solid fa-wrench"></i>
            </div>
        </div>
    </div>

    <!-- 3. Filter Navigation & Table Container -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Header Filters -->
        <div class="p-3 p-sm-4 border-bottom border-secondary-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 bg-body-tertiary">
            <!-- Category Tabs -->
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1 pb-md-0 scrollbar-thin">
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'all', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap {{ $currentCategory === 'all' ? 'btn-indigo text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    Semua ({{ $stats['total'] }})
                </button>
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'lolo', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 {{ $currentCategory === 'lolo' ? 'bg-success text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    <i class="fa-solid fa-truck-ramp-box fs-2xs"></i>
                    <span>LOLO ({{ $stats['lolo_count'] }})</span>
                </button>
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'storage_container', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 {{ $currentCategory === 'storage_container' ? 'bg-primary text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    <i class="fa-solid fa-cubes-stacked fs-2xs"></i>
                    <span>Storage Kontainer ({{ $stats['storage_container_count'] }})</span>
                </button>
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'storage_gudang', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 {{ $currentCategory === 'storage_gudang' ? 'btn-indigo text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    <i class="fa-solid fa-warehouse fs-2xs"></i>
                    <span>Storage Gudang ({{ $stats['storage_gudang_count'] }})</span>
                </button>
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'washing', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 {{ $currentCategory === 'washing' ? 'bg-info text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    <i class="fa-solid fa-shower fs-2xs"></i>
                    <span>Washing ({{ $stats['washing_count'] }})</span>
                </button>
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'repair', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 {{ $currentCategory === 'repair' ? 'btn-amber text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    <i class="fa-solid fa-wrench fs-2xs"></i>
                    <span>Repair ({{ $stats['repair_count'] }})</span>
                </button>
                <button type="button" data-href="{{ route('super.finance.tariffs', ['category' => 'other', 'q' => $searchQuery]) }}" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold text-nowrap d-flex align-items-center gap-2 {{ $currentCategory === 'other' ? 'btn-indigo text-white shadow-sm' : 'bg-body text-body-secondary border border-secondary-subtle' }}">
                    <i class="fa-solid fa-sliders fs-2xs"></i>
                    <span>Lainnya ({{ $stats['other_count'] }})</span>
                </button>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('super.finance.tariffs') }}" class="d-flex align-items-center gap-2">
                <input type="hidden" name="category" value="{{ $currentCategory }}">
                <div class="position-relative">
                    <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"></i>
                    <input autocomplete="off" type="text" name="q" id="searchTariffInput" value="{{ $searchQuery }}" placeholder="Cari kode atau nama tarif..." 
                           class="bg-body border border-secondary-subtle rounded-3 ps-3 pe-3 py-2 fs-xs fw-medium text-body w-56 w-64">
                </div>
                @if(!empty($searchQuery))
                <a href="{{ route('super.finance.tariffs', ['category' => $currentCategory]) }}" class="px-2 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-xs fw-semibold">
                    Reset
                </a>
                @endif
            </form>
        </div>

        <!-- Master Table -->
        <div class="table-responsive">
            <table class="w-100 text-start border-collapse text-nowrap" id="tariffsTable">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">Kategori Layanan</th>
                        <th class="py-3 px-3">Kode Tarif</th>
                        <th class="py-3 px-3">Nama Layanan & Deskripsi</th>
                        <th class="py-3 px-3">Ukuran / Tipe</th>
                        <th class="py-3 px-3">Satuan</th>
                        <th class="py-3 px-3 text-end">Tarif Dasar (IDR)</th>
                        <th class="py-3 px-3 text-center">Free Days</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fs-xs">
                    @forelse($tariffs as $tariff)
                    <tr class="tariff-row" data-search="{{ strtolower($tariff->tariff_code . ' ' . $tariff->service_name . ' ' . $tariff->description) }}">
                        <!-- Kategori -->
                        <td class="py-3 px-3 text-nowrap">
                            <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-2xs fw-bold border {{ $tariff->category_badge }}">
                                <i class="fa-solid {{ $tariff->category_icon }} fs-2xs"></i>
                                <span>{{ $tariff->category_label }}</span>
                            </span>
                        </td>

                        <!-- Kode Tarif -->
                        <td class="py-3 px-3 text-nowrap font-monospace fw-bold text-body">
                            {{ $tariff->tariff_code }}
                        </td>

                        <!-- Nama Layanan & Deskripsi -->
                        <td class="py-3 px-3">
                            <div class="fw-bold text-body">{{ $tariff->service_name }}</div>
                            @if($tariff->description)
                            <div class="fs-2xs text-body-secondary mt-1 line-clamp-1 max-w-md">{{ $tariff->description }}</div>
                            @endif
                        </td>

                        <!-- Ukuran / Tipe -->
                        <td class="py-3 px-3 text-nowrap">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary">
                                {{ $tariff->size_type ?: 'All' }}
                            </span>
                        </td>

                        <!-- Satuan -->
                        <td class="py-3 px-3 text-nowrap text-body-secondary fw-medium">
                            {{ $tariff->unit }}
                        </td>

                        <!-- Tarif Dasar -->
                        <td class="py-3 px-3 text-end text-nowrap font-monospace fw-bold text-indigo fs-sm">
                            {{ $tariff->formatted_rate }}
                        </td>

                        <!-- Free Days -->
                        <td class="py-3 px-3 text-center text-nowrap">
                            @if($tariff->free_days > 0)
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">
                                {{ $tariff->free_days }} Hari
                            </span>
                            @else
                            <span class="text-body-secondary fs-2xs">-</span>
                            @endif
                        </td>

                        <!-- Status Toggle -->
                        <td class="py-3 px-3 text-center text-nowrap">
                            <form method="POST" action="{{ route('super.finance.tariff_toggle_status', $tariff->id) }}" class="d-inline">
                                @csrf
                                <button type="submit" title="Klik untuk ubah status" class="cursor-pointer d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold border {{ $tariff->is_active ? 'border surface-soft-emerald text-success border-success-subtle' : 'border bg-body-tertiary text-body-secondary border-secondary-subtle' }}">
                                    <span class="w-1.5 h-1.5 rounded-pill {{ $tariff->is_active ? 'bg-success text-white' : 'bg-secondary' }}"></span>
                                    <span>{{ $tariff->is_active ? 'Aktif' : 'Non-aktif' }}</span>
                                </button>
                            </form>
                        </td>

                        <!-- Aksi (Edit & Hapus) -->
                        <td class="py-3 px-3 text-center text-nowrap">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <button type="button" 
                                        onclick="openEditTariffModal({{ $tariff->id }}, '{{ addslashes($tariff->tariff_code) }}', '{{ addslashes($tariff->service_name) }}', '{{ $tariff->category }}', '{{ addslashes($tariff->size_type) }}', '{{ addslashes($tariff->unit) }}', {{ $tariff->rate }}, {{ $tariff->free_days }}, '{{ addslashes($tariff->description) }}', {{ $tariff->is_active ? 1 : 0 }}, '{{ $tariff->customer_id ?? '' }}')" 
                                        class="p-2 text-indigo rounded-3 cursor-pointer" 
                                        title="Edit Tarif Ini">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" 
                                        onclick="openDeleteTariffModal({{ $tariff->id }}, '{{ addslashes($tariff->tariff_code) }}', '{{ addslashes($tariff->service_name) }}')" 
                                        class="p-2 text-danger rounded-3 cursor-pointer" 
                                        title="Hapus Tarif">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-3 text-center text-body-secondary">
                            <div class="w-16 h-16 rounded-4 bg-body-tertiary border border-secondary-subtle text-body-secondary d-flex align-items-center justify-content-center fs-3 mx-auto mb-3">
                                <i class="fa-solid fa-tags"></i>
                            </div>
                            <p class="fw-bold text-body-secondary">Tidak ada tarif yang cocok dengan filter</p>
                            <p class="fs-xs text-body-secondary mt-1">Coba ubah kata kunci pencarian atau kategori di atas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary bg-body-tertiary">
            <span>Menampilkan <strong>{{ count($tariffs) }}</strong> tarif dari total <strong>{{ $stats['total'] }}</strong> data</span>
            <span class="fs-2xs text-body-secondary">Perubahan tarif tersimpan otomatis ke database CSS Depo</span>
        </div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- MODAL 1: TAMBAH TARIF BARU -->
<!-- ========================================================================= -->
<div id="addTariffModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-xl w-100 max-h-[92vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Header -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body text-white d-flex align-items-center justify-content-center border border-white/20">
                    <i class="fa-solid fa-circle-plus fs-5 text-success"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Tambah Master Tarif Baru</h3>
                    <p class="fs-xs text-indigo">Daftarkan tarif layanan baru untuk sistem penagihan depo</p>
                </div>
            </div>
            <button type="button" onclick="closeAddTariffModal()" class="text-white p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form method="POST" action="{{ route('super.finance.tariff_store') }}" class="overflow-y-auto p-3 bs-stack-3 flex-grow-1 fs-xs">
            @csrf

            <!-- Kategori Layanan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">
                    Kategori Layanan <span class="text-danger">*</span>
                </label>
                <select name="category" id="addCategory" required onchange="onCategoryChange(this, 'add')" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                    <option value="lolo">🏗️ LOLO Container (Lift On / Lift Off)</option>
                    <option value="storage_container">📦 Storage Container (Penumpukan Yard)</option>
                    <option value="storage_gudang">🏢 Storage Gudang & Open Yard (Indoor/Outdoor)</option>
                    <option value="washing">🚿 Washing Kontainer (Pencucian)</option>
                    <option value="repair">🔧 Repair & Maintenance (Perbaikan M&R)</option>
                    <option value="other">⚙️ Layanan Lainnya (Reefer Plug-in, Handling Kargo, dll)</option>
                </select>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <!-- Kode Tarif -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">
                        Kode Tarif <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="tariff_code" id="addTariffCode" placeholder="Contoh: LOLO-20F" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs font-monospace fw-bold text-uppercase text-body">
                </div>

                <!-- Ukuran / Tipe -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Ukuran / Tipe</label>
                    <input type="text" name="size_type" id="addSizeType" placeholder="Contoh: 20ft, 40ft, Ton, m², All" value="20ft" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium text-body">
                </div>
            </div>

            <!-- Nama Layanan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">
                    Nama Layanan Resmi <span class="text-danger">*</span>
                </label>
                <input type="text" name="service_name" id="addServiceName" placeholder="Contoh: Lift-On / Lift-Off Kontainer 20ft Full" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-bold text-body">
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <!-- Tarif Dasar (IDR) -->
                <div class="bs-sm-col-span-2">
                    <label class="d-block fw-bold text-body mb-1">
                        Tarif Dasar (IDR) <span class="text-danger">*</span>
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute left-3.5 top-1/2 text-body-secondary fw-bold fs-xs">Rp</span>
                        <input type="number" name="rate" id="addRate" placeholder="0" min="0" step="any" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 ps-3 pe-3 py-2 fs-xs font-monospace fw-bold text-body">
                    </div>
                </div>

                <!-- Satuan -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">
                        Satuan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="unit" id="addUnit" value="Box/Lift" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <!-- Free Days -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Masa Bebas (Hari)</label>
                    <input type="number" name="free_days" id="addFreeDays" value="0" min="0" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium text-body">
                    <span class="fs-2xs text-body-secondary mt-1 d-block">Diperhitungkan khusus storage</span>
                </div>

                <!-- Status Aktif -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Status Tarif</label>
                    <div class="d-flex align-items-center gap-3 pt-2">
                        <label class="position-relative d-inline-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="visually-hidden">
                            <div class="w-11 h-6 bg-body-secondary rounded-pill"></div>
                        </label>
                        <span class="fs-xs fw-bold text-body-secondary">Aktif & Siap Digunakan</span>
                    </div>
                </div>
            </div>

            <!-- Deskripsi / Keterangan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">Keterangan Layanan</label>
                <textarea name="description" rows="2" placeholder="Catatan operasional atau klausul aturan penagihan..." class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs text-body"></textarea>
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeAddTariffModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow shadow-indigo-100 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk fs-xs"></i>
                    <span>Simpan ke Database</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: EDIT TARIF -->
<!-- ========================================================================= -->
<div id="editTariffModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-xl w-100 max-h-[92vh] d-flex flex-column shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <!-- Header -->
        <div class="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-dark text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-indigo text-indigo border border-primary-subtle d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-pen-to-square fs-5"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Edit Master Tarif</h3>
                    <p class="fs-xs text-body-secondary" id="editModalHeaderSub">Perbarui harga dan parameter layanan</p>
                </div>
            </div>
            <button type="button" onclick="closeEditTariffModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form id="editTariffForm" method="POST" action="" class="overflow-y-auto p-3 bs-stack-3 flex-grow-1 fs-xs">
            @csrf
            @method('PUT')

            <!-- Kategori Layanan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">
                    Kategori Layanan <span class="text-danger">*</span>
                </label>
                <select name="category" id="editCategory" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                    <option value="lolo">🏗️ LOLO Container (Lift On / Lift Off)</option>
                    <option value="storage_container">📦 Storage Container (Penumpukan Yard)</option>
                    <option value="storage_gudang">🏢 Storage Gudang & Open Yard (Indoor/Outdoor)</option>
                    <option value="washing">🚿 Washing Kontainer (Pencucian)</option>
                    <option value="repair">🔧 Repair & Maintenance (Perbaikan M&R)</option>
                    <option value="other">⚙️ Layanan Lainnya (Reefer Plug-in, Handling Kargo, dll)</option>
                </select>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <!-- Kode Tarif -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">
                        Kode Tarif <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="tariff_code" id="editTariffCode" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs font-monospace fw-bold text-uppercase text-body">
                </div>

                <!-- Ukuran / Tipe -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Ukuran / Tipe</label>
                    <input type="text" name="size_type" id="editSizeType" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium text-body">
                </div>
            </div>

            <!-- Nama Layanan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">
                    Nama Layanan Resmi <span class="text-danger">*</span>
                </label>
                <input type="text" name="service_name" id="editServiceName" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-bold text-body">
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <!-- Tarif Dasar (IDR) -->
                <div class="bs-sm-col-span-2">
                    <label class="d-block fw-bold text-body mb-1">
                        Tarif Dasar (IDR) <span class="text-danger">*</span>
                    </label>
                    <div class="position-relative">
                        <span class="position-absolute left-3.5 top-1/2 text-body-secondary fw-bold fs-xs">Rp</span>
                        <input type="number" name="rate" id="editRate" min="0" step="any" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 ps-3 pe-3 py-2 fs-xs font-monospace fw-bold text-body">
                    </div>
                </div>

                <!-- Satuan -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">
                        Satuan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="unit" id="editUnit" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <!-- Free Days -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Masa Bebas (Hari)</label>
                    <input type="number" name="free_days" id="editFreeDays" min="0" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium text-body">
                </div>

                <!-- Status Aktif -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Status Tarif</label>
                    <div class="d-flex align-items-center gap-3 pt-2">
                        <label class="position-relative d-inline-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="is_active" id="editIsActive" value="1" class="visually-hidden">
                            <div class="w-11 h-6 bg-body-secondary rounded-pill"></div>
                        </label>
                        <span class="fs-xs fw-bold text-body-secondary">Aktif & Digunakan</span>
                    </div>
                </div>
            </div>

            <!-- Deskripsi / Keterangan -->
            <div>
                <label class="d-block fw-bold text-body mb-1">Keterangan Layanan</label>
                <textarea name="description" id="editDescription" rows="2" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs text-body"></textarea>
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeEditTariffModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow shadow-indigo-100 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk fs-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 3: KONFIRMASI HAPUS TARIF -->
<!-- ========================================================================= -->
<div id="deleteTariffModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg animate-in fade-in zoom-in-95">
        <div class="d-flex align-items-center gap-3 pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="w-11 h-11 rounded-4 surface-soft-rose text-danger border border-danger-subtle d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 class="fs-6 fw-bold text-body">Konfirmasi Hapus Tarif</h3>
                <p class="fs-xs text-body-secondary" id="deleteModalCode">Kode Tarif</p>
            </div>
        </div>

        <p class="fs-xs text-body-secondary lh-lg mb-3">
            Apakah Anda yakin ingin menghapus tarif <strong id="deleteModalName" class="text-body">...</strong> dari database? Tindakan ini tidak dapat dibatalkan.
        </p>

        <form id="deleteTariffForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="d-flex align-items-center justify-content-end gap-2 pt-2">
                <button type="button" onclick="closeDeleteTariffModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-xs fw-bold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-trash-can me-2"></i>
                    <span>Ya, Hapus Permanen</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Live Search Filtering on Tariffs Table
document.getElementById('searchTariffInput')?.addEventListener('input', function(e) {
    const q = e.target.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.tariff-row');
    rows.forEach(r => {
        const text = r.getAttribute('data-search') || '';
        if (text.includes(q)) {
            r.style.display = '';
        } else {
            r.style.display = 'none';
        }
    });
});

// Category helper defaults
const categoryDefaults = {
    'lolo': { unit: 'Box/Lift', size: '20ft', free: 0 },
    'storage_container': { unit: 'Box/Hari', size: '20ft', free: 5 },
    'storage_gudang': { unit: 'm²/Bulan', size: 'm²', free: 0 },
    'washing': { unit: 'Box/Cuci', size: 'All', free: 0 },
    'repair': { unit: 'Jam Kerja', size: 'All', free: 0 },
    'other': { unit: 'Unit', size: 'All', free: 0 }
};

function onCategoryChange(selectElem, mode) {
    const cat = selectElem.value;
    const def = categoryDefaults[cat] || { unit: 'Unit', size: 'All', free: 0 };
    if (mode === 'add') {
        document.getElementById('addUnit').value = def.unit;
        document.getElementById('addSizeType').value = def.size;
        document.getElementById('addFreeDays').value = def.free;
    }
}

// Modal open/close functions
function openAddTariffModal() {
    document.getElementById('addTariffModal').classList.remove('d-none');
}

function closeAddTariffModal() {
    document.getElementById('addTariffModal').classList.add('d-none');
}

function openEditTariffModal(id, code, name, category, size, unit, rate, freeDays, description, isActive, customerId) {
    const form = document.getElementById('editTariffForm');
    form.action = "{{ url('/super/finance/tariffs') }}/" + id;

    document.getElementById('editModalHeaderSub').textContent = `Kode: ${code} - ${name}`;
    document.getElementById('editTariffCode').value = code;
    document.getElementById('editServiceName').value = name;
    document.getElementById('editCategory').value = category;
    document.getElementById('editSizeType').value = size || 'All';
    document.getElementById('editUnit').value = unit;
    document.getElementById('editRate').value = rate;
    document.getElementById('editFreeDays').value = freeDays;
    document.getElementById('editDescription').value = description || '';
    document.getElementById('editIsActive').checked = (isActive == 1);

    document.getElementById('editTariffModal').classList.remove('d-none');
}

function closeEditTariffModal() {
    document.getElementById('editTariffModal').classList.add('d-none');
}

function openDeleteTariffModal(id, code, name) {
    const form = document.getElementById('deleteTariffForm');
    form.action = "{{ url('/super/finance/tariffs') }}/" + id;
    document.getElementById('deleteModalCode').textContent = 'Kode Tarif: ' + code;
    document.getElementById('deleteModalName').textContent = `[${code}] ${name}`;
    document.getElementById('deleteTariffModal').classList.remove('d-none');
}

function closeDeleteTariffModal() {
    document.getElementById('deleteTariffModal').classList.add('d-none');
}
</script>
@endsection
