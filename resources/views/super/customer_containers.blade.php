@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary">
                <a href="{{ route('super.customer') }}" class="">Master Customer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" class="">{{ $customer['name'] }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-primary">Master Kontainer</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-boxes-stacked text-primary"></i>
                <span>Master Kontainer: {{ $customer['name'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrow-left text-body-secondary"></i>
                <span>Kembali</span>
            </button>
            <button type="button" onclick="openBatchImportModal()" class="px-3 py-2 rounded-3 bg-success text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow shadow-emerald-600/20 cursor-pointer">
                <i class="fa-solid fa-file-import"></i>
                <span>Batch Import Kontainer</span>
            </button>
            <button type="button" onclick="openAddContainerModal()" class="px-3 py-2 rounded-3 bg-primary text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow shadow-blue-500/20 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kontainer / Prefix</span>
            </button>
        </div>
    </div>

    <!-- Alert Success -->
    <!-- Alert Error -->
    <!-- Profile Header Hero Mini Banner -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-14 h-14 rounded-3 bg-gradient-indigo p-1 shadow flex-shrink-0">
                <div class="w-100 h-100 app-modal-backdrop rounded-[10px] d-flex align-items-center justify-content-center fs-4 fw-bold text-primary">
                    {{ strtoupper(substr($customer['name'], 3, 2)) ?: 'CS' }}
                </div>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="px-2 py-1 rounded-2 bg-primary text-white text-primary fs-xs font-monospace fw-semibold">{{ $customer['customer_code'] }}</span>
                    <span class="px-2 py-1 rounded-2 bg-body text-light fs-xs">{{ $customer['contract_number'] ?? 'CTR-2026' }}</span>
                </div>
                <h2 class="fs-4 fw-bold text-white mt-1">{{ $customer['name'] }}</h2>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 bg-body backdrop-blur-md px-3 py-2 rounded-3 border border-white/10 fs-xs">
            <div class="text-center px-2">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Total Box</span>
                <span class="fs-5 fw-bold text-primary">{{ count($containers) }}</span>
            </div>
            <div class="text-center px-2 border-start border-white/10">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Ready di Yard</span>
                <span class="fs-5 fw-bold text-success">{{ collect($containers)->filter(fn($c) => ($c['status'] ?? '') !== 'Out')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- DEDICATED SUB-PAGE DIRECT NAVIGATION LINKS (NO TABS) -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 border-bottom border-secondary-subtle">
        <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Ringkasan Overview</span>
        </button>
        
        <button type="button" data-href="{{ route('super.customer_containers', encrypt_id($customer['id'])) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-primary text-white shadow shadow-blue-500/20">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Master Data Kontainer</span>
            <span class="px-2 py-1 fs-xs rounded-pill bg-body text-white fw-bold">{{ $stats['total_containers'] ?? count($containers) }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_vessels', encrypt_id($customer['id'])) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-ship text-success"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-bold">{{ $stats['total_vessels'] ?? 0 }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_categories', encrypt_id($customer['id'])) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-tags text-indigo"></i>
            <span>Kategori & Grade</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_profile', encrypt_id($customer['id'])) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-file-contract text-warning"></i>
            <span>Profil & Dokumen Kontrak</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_gate_history', encrypt_id($customer['id'])) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
            <span>Riwayat Gate In / Out</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-bold">{{ ($stats['total_receiving'] ?? 0) + ($stats['total_delivery'] ?? 0) }}</span>
        </button>
    </div>

    <!-- Main Data Table Card Container with Filter Toolbar, Sorting & Pagination -->
    <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Tab Bar / Card Header: Daftar Kontainer & Header Actions -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
            <div class="d-flex align-items-center gap-3 -mb-px">
                <button type="button" class="pb-3 px-1 border-b-2 border-warning-subtle fw-bold fs-sm text-warning d-flex align-items-center gap-2 cursor-pointer">
                    <span>Daftar Kontainer</span>
                    <span id="dt-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-semibold font-monospace">
                        {{ count($containers) }}
                    </span>
                </button>
            </div>
            
            <div class="d-flex align-items-center gap-3 pb-3">
                <!-- Tombol Edit Batch -->
                <button type="button" onclick="triggerBatchEdit()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-warning surface-soft-amber border-warning-subtle rounded-3 shadow-sm cursor-pointer" title="Edit Data Kontainer Terpilih Secara Massal">
                    <i class="fa-solid fa-pen-to-square text-warning"></i>
                    <span>Edit Batch</span>
                    <span id="dt-header-selected-badge" class="d-none px-2 py-1 fs-xs rounded-pill bg-amber-200 text-warning fw-bold font-monospace">0</span>
                </button>

                <div class="fs-xs text-body-secondary align-items-center gap-2 d-none d-sm-flex">
                    <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                    <span>Realtime JavaScript Engine</span>
                </div>
            </div>
        </div>

        <!-- Search & Advanced Filter Toolbar (Identik dengan Master Container) -->
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                
                <!-- Search Input with Magnifier Icon & Clear Button -->
                <div class="bs-lg-col-span-2 position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="dt-search-input" 
                           value="{{ $search ?? '' }}"
                           oninput="dtEngine.onSearchInput(this.value)"
                           placeholder="Cari No Kontainer, Tipe, Depot, Customer..." 
                           class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body placeholder-slate-400 shadow-sm">
                    <button type="button" 
                            id="dt-search-clear" 
                            onclick="dtEngine.clearSearch()" 
                            class="{{ empty($search) ? 'd-none' : '' }} position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                        <i class="fa-solid fa-circle-xmark fs-xs"></i>
                    </button>
                </div>

                <!-- Filter Customer -->
                <div>
                    <select id="dt-filter-ownership" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Customer</option>
                        <option value="RENT">RENT (Sewa)</option>
                        <option value="CUSTOMER">CUSTOMER</option>
                    </select>
                </div>

                <!-- Filter Kode Tipe / Ukuran (container_size) -->
                <div>
                    <select id="dt-filter-type" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Tipe</option>
                        @php
                            $filterSizes = $containerSizes ?? \App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        @endphp
                        @foreach($filterSizes as $sz)
                            <option value="{{ $sz->code }}">{{ $sz->code }} - {{ $sz->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kategori Kontainer (container_category_id) -->
                <div>
                    <select id="dt-filter-category" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @php
                            $filterCategories = $categories ?? \App\Models\ContainerCategory::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        @endphp
                        @foreach($filterCategories as $cat)
                            <option value="{{ $cat->container_category_id ?? $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status & Reset Action -->
                <div class="d-flex align-items-center gap-2">
                    <select id="dt-filter-status" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="Available" {{ ($statusFilter ?? '') === 'Available' ? 'selected' : '' }}>Available / In Yard</option>
                        <option value="Depot Out" {{ ($statusFilter ?? '') === 'Depot Out' ? 'selected' : '' }}>Depot Out</option>
                        <option value="Full / Loaded" {{ ($statusFilter ?? '') === 'Full / Loaded' ? 'selected' : '' }}>Full / Loaded</option>
                        <option value="Empty" {{ ($statusFilter ?? '') === 'Empty' ? 'selected' : '' }}>Empty</option>
                        <option value="Under Repair" {{ ($statusFilter ?? '') === 'Under Repair' ? 'selected' : '' }}>Under Repair</option>
                    </select>

                    <button type="button" 
                            onclick="dtEngine.resetAllFilters()" 
                            class="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer flex-shrink-0" 
                            title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- Table Responsive Container with Click-to-Sort Headers -->
        <div class="table-responsive min-h-[320px] position-relative">
            <table class="w-100 text-start border-collapse fs-xs min-w-[1050px] text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary user-select-none">
                        <th scope="col" class="py-3 px-3 w-10 text-center">
                            <input type="checkbox" id="dt-select-all" onchange="dtEngine.toggleSelectAll(this.checked)" class="border w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer" title="Pilih Semua di Halaman Ini">
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('container_number')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>No Kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="container_number">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('type_code')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Kode Tipe kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="type_code">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('ownership')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Customer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="ownership">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('ownership_name')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Ownership</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="ownership_name">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('nilai')" class="py-3 px-3 text-center cursor-pointer group">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span>Grade</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="nilai">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('depot')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Depot</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="depot">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('kepemilikan')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Kepemilikan</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="kepemilikan">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('deskripsi')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Deskripsi</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="deskripsi">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('status')" class="py-3 px-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Status Kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="status">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" class="py-3 px-3 text-center w-28 fw-semibold text-body-secondary">
                            <span>Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody id="dt-tbody" class="bs-divide-y fs-xs bg-body">
                    {{-- Dinamis diisi oleh JavaScript Realtime Engine --}}
                </tbody>
            </table>
        </div>

        <!-- Table Footer: Pagination & Page Size Control (Identical to Master Data Container) -->
        <div class="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
            
            <!-- Left Info: Menampilkan X sampai Y dari Z jumlah data -->
            <div id="dt-info-text" class="text-body-secondary fw-medium">
                Menampilkan <strong id="dt-info-start" class="text-body fw-bold">1</strong> sampai <strong id="dt-info-end" class="text-body fw-bold">10</strong> dari <strong id="dt-info-total" class="text-body fw-bold">0</strong> jumlah data
            </div>

            <!-- Right Controls: Pagination Buttons & Per Page Selector -->
            <div class="d-flex flex-wrap align-items-center gap-3">
                
                <!-- Pagination Buttons Container -->
                <div id="dt-pagination" class="d-flex align-items-center gap-1">
                    {{-- Diisi secara dinamis oleh JavaScript Engine --}}
                </div>

                <!-- Page Size Selector -->
                <div class="d-flex align-items-center gap-2 ps-2 border-start border-secondary-subtle">
                    <select id="dt-page-size" onchange="dtEngine.onPageSizeChange(this.value)" class="px-2 py-1 bg-body border-secondary-subtle rounded-2 fs-xs fw-medium text-body-secondary cursor-pointer shadow-sm">
                        <option value="10">10 / halaman</option>
                        <option value="25">25 / halaman</option>
                        <option value="50">50 / halaman</option>
                        <option value="100">100 / halaman</option>
                        <option value="all">Semua</option>
                    </select>
                </div>

            </div>

        </div>

    </div>
</div>

<!-- MODAL TAMBAH KONTAINER / PREFIX CUSTOMER -->
<div id="modalAddContainer" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs d-none d-flex align-items-center justify-content-center p-3 p-sm-4 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-xl w-100 shadow-lg border-secondary-subtle d-flex flex-column max-h-[90vh] my-auto overflow-hidden">
        <!-- Header (Sticky Top) -->
        <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle px-3 py-3 flex-shrink-0 bg-body sticky-top top-0 z-10">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-body fs-6">Tambah Kontainer / Prefix Baru</h3>
                    <p class="fs-xs text-body-secondary">Customer: <strong class="text-primary">{{ $customer['name'] }}</strong></p>
                </div>
            </div>
            <button type="button" onclick="closeAddContainerModal()" class="w-8 h-8 rounded-3 d-flex align-items-center justify-content-center text-body-secondary cursor-pointer">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Form with scrollable body and sticky footer -->
        <form action="{{ route('super.customer_container_store', $customer['id']) }}" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden m-0 p-0">
            @csrf
            <div class="overflow-y-auto px-3 py-3 bs-stack-3 flex-grow-1">
                @php
                    $rawShort = strtoupper(trim($customer['short_name'] ?? ''));
                    $defaultPfx = !empty($rawShort) ? (strlen($rawShort) >= 4 ? substr($rawShort, 0, 4) : $rawShort . 'U') : 'ICCU';
                    $suggestedList = array_unique(array_filter([
                        $defaultPfx,
                        'ICCU',
                        'ICLU',
                        'MRSU',
                        'TEMU',
                        'SPIL',
                        'TGHU'
                    ]));
                @endphp

                <!-- Identifikasi Prefix & Nomor Kontainer -->
                <div class="p-3 rounded-3 surface-soft-cyan border-info-subtle bs-stack-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <label class="fs-xs fw-bold text-body-secondary text-uppercase">
                            Nomor Kontainer & Prefix
                        </label>
                        <div class="d-flex align-items-center gap-1">
                            <span class="fs-2xs text-body-secondary">Pilih Prefix:</span>
                            @foreach($suggestedList as $pfx)
                            <button type="button" onclick="setAddPrefix('{{ $pfx }}')" class="px-2 py-1 rounded-2 fs-2xs font-monospace fw-bold bg-body border-info-subtle text-primary cursor-pointer">
                                {{ $pfx }}
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Prefix (4 Huruf)</label>
                            <input type="text" id="addPrefixInput" name="prefix" value="{{ $defaultPfx }}" placeholder="ICCU" maxlength="5" class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace fw-bold text-uppercase" oninput="updateAddContainerPreview()">
                        </div>
                        <div class="bs-sm-col-span-2">
                            <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Nomor Seri Kontainer *</label>
                            <input type="text" id="addContainerNumberInput" name="container_number" placeholder="Contoh: 8829102 atau ICCU-8829102" required class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace fw-bold text-uppercase" oninput="updateAddContainerPreview()">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-1 fs-xs">
                        <span class="text-body-secondary">Format yang akan didaftarkan:</span>
                        <span id="addContainerPreviewBadge" class="font-monospace fw-bold text-primary bg-body px-2 py-1 rounded-2 border-info-subtle">
                            {{ $defaultPfx }}-8829102
                        </span>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Nomor Seal / Segel</label>
                        <input type="text" name="seal" placeholder="Otomatis dibuat jika dikosongkan" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm font-monospace">
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Ukuran / Type *</label>
                        <select name="size" required class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                            @php
                                $custModalSizes = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                            @endphp
                            @if(!empty($custModalSizes) && count($custModalSizes) > 0)
                                @foreach($custModalSizes as $sz)
                                    <option value="{{ $sz->code }}" {{ $sz->code === '40_HC' ? 'selected' : '' }}>{{ $sz->name }} ({{ $sz->code }})</option>
                                @endforeach
                            @else
                                <option value="20_GP">20ft General Purpose (20_GP)</option>
                                <option value="40_GP">40ft General Purpose (40_GP)</option>
                                <option value="40_HC" selected>40ft High Cube (40_HC)</option>
                                <option value="45_HC">45ft High Cube (45_HC)</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Status Fisik *</label>
                        <select name="status" required class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                            <option value="Available" selected>Available</option>
                            <option value="Full / Loaded">Full / Loaded</option>
                            <option value="Empty">Empty</option>
                            <option value="Under Repair">Under Repair</option>
                        </select>
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Grade *</label>
                        <select name="grade" required class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                            @php
                                $custModalGrades = !empty($grades) && count($grades) > 0 ? $grades : (\App\Models\ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get());
                            @endphp
                            @if(!empty($custModalGrades) && count($custModalGrades) > 0)
                                @foreach($custModalGrades as $g)
                                    @php $gName = $g->container_grade_name ?? $g->name; @endphp
                                    <option value="{{ $gName }}" {{ str_contains(strtoupper($gName), 'PREMIUM') ? 'selected' : '' }}>{{ $gName }}</option>
                                @endforeach
                            @else
                                <option value="Grade A Premium" selected>Grade A Premium</option>
                                <option value="Grade A Biasa">Grade A Biasa</option>
                                <option value="Grade B">Grade B</option>
                                <option value="Grade C">Grade C</option>
                            @endif
                        </select>
                    </div>
                </div>

                <!-- Yard Allocation -->
                <div class="p-3 rounded-3 bg-body-tertiary border-secondary-subtle bs-stack-3">
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">Alokasi Yard Depo</span>
                    <div class="d-grid bs-cols-4 gap-2">
                        <div class="bs-col-span-2 bs-sm-col-span-1">
                            <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Blok *</label>
                            <select name="blok" required class="w-100 px-2 py-2 rounded-3 bg-body border-secondary-subtle fs-sm">
                                <option value="Blok A">Blok A</option>
                                <option value="Blok B" selected>Blok B</option>
                                <option value="Blok C">Blok C</option>
                                <option value="Blok D">Blok D</option>
                                <option value="Blok Reefer">Blok Reefer</option>
                            </select>
                        </div>
                        <div>
                            <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Slot</label>
                            <input type="text" name="slot" value="1" class="w-100 px-2 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace">
                        </div>
                        <div>
                            <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Row *</label>
                            <input type="text" name="row" value="03" required class="w-100 px-2 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace">
                        </div>
                        <div>
                            <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Tier *</label>
                            <input type="text" name="tier" value="2" required class="w-100 px-2 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace">
                        </div>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Tonase (Berat)</label>
                        <input type="text" name="tonase" value="24.5 Ton" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Kapal Pengangkut (Vessel)</label>
                        <input type="text" name="vessel" placeholder="Contoh: KM Meratus Jaya" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                    </div>
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="2" placeholder="Catatan kondisi peti kemas..." class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm"></textarea>
                </div>
            </div>

            <!-- Footer (Sticky Bottom) -->
            <div class="d-flex align-items-center justify-content-end gap-3 px-3 py-3 border-top border-secondary-subtle bg-body-tertiary flex-shrink-0">
                <button type="button" onclick="closeAddContainerModal()" class="px-3 py-2 rounded-3 bg-body border-secondary-subtle text-body-secondary fs-sm fw-medium cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-primary text-white fs-sm fw-semibold shadow shadow-blue-500/20 d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Kontainer</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FLOATING BATCH ACTION BAR (CUSTOMER CONTAINERS) -->
<!-- ========================================================================= -->
<div id="batch-action-bar" class="d-none position-fixed bottom-6 left-1/2 z-40 app-modal-backdrop backdrop-blur-md text-white px-3 py-3 rounded-4 shadow-lg border-secondary-subtle d-flex align-items-center gap-3 animate-in fade-in slide-in-from-bottom-4">
    <div class="d-flex align-items-center gap-2 ps-1">
        <span class="d-flex h-3 w-3 position-relative">
            <span class="animate-ping position-absolute d-inline-flex h-100 w-100 rounded-pill btn-amber opacity-75"></span>
            <span class="position-relative d-inline-flex rounded-pill h-3 w-3 btn-amber"></span>
        </span>
        <span class="fs-xs fw-semibold text-light">
            <span id="dt-selected-count" class="fw-bold text-warning fs-sm">0</span> Kontainer Terpilih
        </span>
    </div>
    <div class="h-4 w-px bg-dark text-white"></div>
    <button type="button" onclick="dtEngine.selectAllFiltered()" class="fs-xs text-light cursor-pointer">
        Pilih Semua Hasil Filter (<span id="dt-total-filtered-count">0</span>)
    </button>
    <div class="h-4 w-px bg-dark text-white"></div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" onclick="openBatchEditModal()" class="px-3 py-2 rounded-3 btn-amber text-white fw-bold fs-xs shadow shadow-orange-500/20 d-flex align-items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Batch</span>
        </button>
        <button type="button" onclick="dtEngine.clearSelection()" class="px-2 py-2 rounded-3 bg-body text-light fs-xs cursor-pointer" title="Batalkan Pilihan">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL KONFIRMASI BATCH EDIT SELURUH DATA (PENGGANTI JS ALERT / CONFIRM) -->
<!-- ========================================================================= -->
<div id="batchConfirmModal" class="d-none position-fixed inset-0 z-[70] overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeBatchConfirmModal()">
    <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        
        <!-- Modal Content -->
        <div class="p-3 text-center">
            <div id="batch-confirm-icon-box" class="w-14 h-14 mx-auto rounded-4 surface-soft-amber border-warning-subtle text-warning d-flex align-items-center justify-content-center fs-3 shadow-sm mb-3">
                <i id="batch-confirm-icon" class="fa-solid fa-layer-group"></i>
            </div>
            
            <h3 id="batch-confirm-title" class="fs-6 fw-bold text-body lh-sm">
                Konfirmasi Edit Massal Seluruh Data
            </h3>
            
            <p id="batch-confirm-desc" class="fs-xs text-body-secondary mt-2 lh-lg px-1">
                Belum ada kontainer yang dipilih. Apakah Anda ingin memilih semua kontainer hasil filter saat ini untuk diedit massal?
            </p>

            <!-- Counter Box -->
            <div id="batch-confirm-counter-wrap" class="mt-3 p-3 rounded-3 surface-soft-amber border-warning-subtle d-flex align-items-center justify-content-between text-start">
                <div>
                    <span class="d-block fs-2xs fw-semibold text-warning">Total Kontainer Terfilter</span>
                    <span class="d-block fs-2xs text-warning">Akan dipilih otomatis untuk diedit</span>
                </div>
                <div class="d-flex align-items-baseline gap-1">
                    <span id="batch-confirm-count" class="fs-4 fw-bold font-monospace text-warning">0</span>
                    <span id="batch-confirm-unit" class="fs-xs text-warning fw-medium">Box</span>
                </div>
            </div>

            <p id="batch-confirm-note" class="fs-2xs text-body-secondary mt-3 text-center">
                <i class="fa-solid fa-shield-halved me-1 text-body-secondary"></i>
                Hanya kolom yang Anda ubah di formulir yang akan diperbarui.
            </p>
        </div>

        <!-- Modal Footer -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
            <button type="button" id="batch-confirm-btn-cancel" onclick="closeBatchConfirmModal()" class="px-3 py-2 bg-body text-body-secondary fs-xs fw-semibold rounded-3 border-secondary-subtle cursor-pointer shadow-sm">
                Batal
            </button>
            <button type="button" id="batch-confirm-btn-proceed" onclick="proceedBatchConfirm()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold btn-amber text-white rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-check"></i>
                <span id="batch-confirm-btn-text">Pilih Semua & Lanjutkan</span>
            </button>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL BATCH EDIT KONTAINER CUSTOMER -->
<!-- ========================================================================= -->
<div id="batchEditModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeBatchEditModal()">
    <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        <!-- Header Modal -->
        <div class="px-3 py-3 bg-gradient-amber text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20 shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-pen-to-square fs-5"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fw-bold fs-6 lh-sm">Edit Batch Kontainer ({{ $customer['name'] }})</h3>
                        <span id="batch-modal-count-badge" class="px-2 py-1 rounded-pill bg-body text-white font-monospace fs-xs fw-semibold">0 Kontainer</span>
                    </div>
                    <p class="fs-xs text-orange-100/90 mt-1">Perbarui data kontainer & container detail secara massal</p>
                </div>
            </div>
            <button type="button" onclick="closeBatchEditModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.customer_container_batch_update', encrypt_id($customer['id'])) }}" method="POST" id="batch-edit-form" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(85vh-5rem)]">
            @csrf
            <div id="batch-hidden-inputs"></div>

            <!-- Guidance Note -->
            <div class="d-flex align-items-start gap-2 p-3 rounded-3 surface-soft-amber border-warning-subtle fs-xs text-warning">
                <i class="fa-solid fa-circle-info text-warning fs-sm mt-1 flex-shrink-0"></i>
                <div>
                    <span class="fw-bold text-warning">Petunjuk Pengisian Massal:</span>
                    <p class="fs-2xs text-amber-800/90 mt-1 lh-lg">
                        Hanya kolom yang Anda pilih atau isi di bawah ini yang akan diperbarui. Kolom yang dibiarkan <strong>"-- Jangan Ubah / Tetap Sama --"</strong> tidak akan mengubah data masing-masing kontainer yang sudah ada.
                    </p>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <!-- Ukuran (Size) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Ukuran / Tipe ISO
                    </label>
                    <select name="size" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        @php
                            $modalBatchSizes = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                        @endphp
                        @if(!empty($modalBatchSizes) && count($modalBatchSizes) > 0)
                            @foreach($modalBatchSizes as $sz)
                                <option value="{{ $sz->code }}">{{ $sz->code }} - {{ $sz->name }}</option>
                            @endforeach
                        @else
                            <option value="20_GP">20_GP - 20ft General Purpose</option>
                            <option value="40_GP">40_GP - 40ft General Purpose</option>
                            <option value="40_HC">40_HC - 40ft High Cube</option>
                            <option value="45_HC">45_HC - 45ft High Cube</option>
                        @endif
                    </select>
                </div>

                <!-- Status Kontainer -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Status Kontainer
                    </label>
                    <select name="status" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="Available">Available (Tersedia di Depo)</option>
                        <option value="Full / Loaded">Full / Loaded (Muat / Berisi)</option>
                        <option value="Empty">Empty (Kosong)</option>
                        <option value="Under Repair">Under Repair (Perbaikan)</option>
                        <option value="Depot Out">Depot Out (Keluar Depo)</option>
                    </select>
                </div>

                <!-- Nilai / Grade (Detail) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Nilai / Grade Kontainer
                    </label>
                    <select name="grade" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        @if(!empty($grades) && count($grades) > 0)
                            @foreach($grades as $grd)
                                <option value="{{ $grd->container_grade_name ?? $grd->name }}">{{ $grd->container_grade_name ?? $grd->name }}</option>
                            @endforeach
                        @else
                            <option value="Grade A Premium">Grade A Premium</option>
                            <option value="Grade A Biasa">Grade A Biasa</option>
                            <option value="Grade B">Grade B</option>
                            <option value="Grade C">Grade C</option>
                        @endif
                    </select>
                </div>

                <!-- CY Status -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Status Stok CY
                    </label>
                    <select name="cy" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="active">Aktif (CY Active / Receiving)</option>
                        <option value="inactive">Tidak Aktif (CY Inactive / Delivery)</option>
                    </select>
                </div>

                <!-- Detail: Blok Yard -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Blok Yard Lokasi
                    </label>
                    <select name="block" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="Blok A">Blok A (Dry Container)</option>
                        <option value="Blok B">Blok B (Dry Container)</option>
                        <option value="Blok C">Blok C (Heavy Cargo)</option>
                        <option value="Blok D">Blok D (Empty Container)</option>
                        <option value="Blok R">Blok R (Repair Yard)</option>
                    </select>
                </div>

                <!-- Detail: Yard Name -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Nama Yard / Depo
                    </label>
                    <input type="text" name="yard" placeholder="-- Jangan Ubah (Biarkan Kosong) --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                </div>

                <!-- Row, Slot, Tier -->
                <div class="bs-sm-col-span-2 d-grid bs-cols-3 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                            Row
                        </label>
                        <input type="text" name="row" placeholder="-- Tetap --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                            Slot
                        </label>
                        <input type="text" name="slot" placeholder="-- Tetap --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                            Tier
                        </label>
                        <input type="text" name="tier" placeholder="-- Tetap --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                    </div>
                </div>

                <!-- Catatan / Note -->
                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Catatan / Note (Container Detail)
                    </label>
                    <textarea name="note" rows="2" placeholder="-- Jangan Ubah (Biarkan Kosong) --" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm"></textarea>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                <div class="fs-xs text-body-secondary">
                    <span id="batch-footer-selected-count">0</span> kontainer akan terupdate
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeBatchEditModal()" class="px-3 py-2 bg-body-tertiary text-body-secondary fs-xs fw-bold rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-batch-edit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold btn-amber text-white rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-check-double"></i>
                        <span>Terapkan Batch Edit</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL BATCH IMPORT DATA KONTAINER -->
<div id="modalBatchImportContainer" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs d-none d-flex align-items-center justify-content-center p-3 p-sm-4 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-3xl w-100 shadow-lg border-secondary-subtle d-flex flex-column max-h-[92vh] my-auto overflow-hidden">
        <!-- Sticky Header -->
        <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle px-3 py-3 flex-shrink-0 bg-body">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-5 flex-shrink-0">
                    <i class="fa-solid fa-file-import"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-body fs-6 d-flex align-items-center gap-2">
                        <span>Batch Import Data Kontainer</span>
                        <span class="px-2 py-1 fs-xs fw-semibold rounded-pill surface-soft-emerald text-success">Khusus Customer</span>
                    </h3>
                    <p class="fs-xs text-body-secondary">Target Customer: <strong class="text-success">{{ $customer['name'] }}</strong> ({{ $customer['customer_code'] }})</p>
                </div>
            </div>
            <button type="button" onclick="closeBatchImportModal()" class="w-8 h-8 rounded-3 d-flex align-items-center justify-content-center text-body-secondary cursor-pointer">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Mode Tabs Switcher -->
        <div class="d-flex align-items-center border-bottom border-secondary-subtle bg-body-tertiary px-3 pt-2 gap-2 flex-shrink-0">
            <button type="button" id="tabBtnExcel" onclick="switchBatchTab('excel')" class="px-3 py-2 fs-xs fw-bold border-b-2 border-success-subtle text-success d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Import File Excel / CSV</span>
            </button>
            <button type="button" id="tabBtnGenerate" onclick="switchBatchTab('generate')" class="px-3 py-2 fs-xs fw-semibold border-b-2 border-transparent text-body-secondary d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-wand-magic-sparkles text-indigo"></i>
                <span>Quick Batch Generator (Prefix & Nomor)</span>
            </button>
        </div>

        <!-- TAB 1: UPLOAD EXCEL / CSV -->
        <div id="tabContentExcel" class="d-flex flex-column flex-grow-1 overflow-hidden">
            <form action="{{ route('super.customer_container_batch_import', $customer['id']) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden m-0 p-0">
                @csrf
                <div class="overflow-y-auto px-3 py-3 bs-stack-4 flex-grow-1">
                    <!-- Template Download Card -->
                    <div class="p-3 rounded-3 border-success-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="w-10 h-10 rounded-3 bg-success text-white d-flex align-items-center justify-content-center fs-4 flex-shrink-0 shadow-sm">
                                <i class="fa-solid fa-file-excel"></i>
                            </div>
                            <div>
                                <h4 class="fs-sm fw-bold text-body">Download Template Spreadsheet Sesuai Tabel UI</h4>
                                <p class="fs-xs text-body-secondary mt-1">Template resmi 100% sesuai dengan kolom data tabel UI. Kolom opsional yang kosong dapat diisi dengan tanda strip (<strong class="text-success font-monospace">-</strong>).</p>
                            </div>
                        </div>
                        <button type="button" data-href="{{ route('super.customer_container_template', $customer['id']) }}" class="border-0 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 rounded-3 bg-success text-white fw-semibold fs-xs shadow-sm text-nowrap">
                            <i class="fa-solid fa-download"></i>
                            <span>Unduh Template .XLSX</span>
                        </button>
                    </div>

                    <!-- File Upload Dropzone Area -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2 text-uppercase">
                            Pilih File Excel / CSV Kontainer *
                        </label>
                        <div class="border border-2 border-dashed border-secondary-subtle rounded-4 p-3 text-center bg-body-tertiary cursor-pointer position-relative" onclick="document.getElementById('fileBatchImport').click()">
                            <input type="file" id="fileBatchImport" name="file" accept=".xlsx,.xls,.csv" required class="d-none" onchange="handleFileSelect(this)">
                            <div class="d-flex flex-column align-items-center justify-content-center bs-stack-2">
                                <div class="w-12 h-12 rounded-4 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-3">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <div class="fs-sm fw-semibold text-body-secondary">
                                    Klik untuk memilih file atau seret file ke sini
                                </div>
                                <div class="fs-xs text-body-secondary">
                                    Format didukung: <span class="fw-bold text-body-secondary">.XLSX, .XLS, .CSV</span> (Maksimal 10 MB)
                                </div>
                                <div id="fileSelectedBadge" class="d-none mt-2 px-3 py-2 rounded-3 surface-soft-emerald text-success fs-xs font-monospace fw-bold d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-success"></i>
                                    <span id="fileSelectedName">file.xlsx</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Database Column Alignment Details -->
                    <div class="border-secondary-subtle rounded-3 overflow-hidden">
                        <div class="bg-body-tertiary px-3 py-2 d-flex align-items-center justify-content-between fs-xs fw-bold text-body-secondary">
                            <span class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-database text-primary"></i>
                                <span>Penyesuaian Kolom Tabel Database & UI (container & container_detail)</span>
                            </span>
                            <span class="fs-2xs fw-normal text-body-secondary">Otomatis terhubung ke Customer ID #{{ $customer['id'] }}</span>
                        </div>
                        <div class="p-3 bg-body table-responsive">
                            <table class="w-100 text-start fs-xs border-collapse text-nowrap">
                                <thead>
                                    <tr class="fs-2xs text-body-secondary text-uppercase border-bottom border-secondary-subtle pb-1">
                                        <th class="py-1 px-2">Header Kolom Excel</th>
                                        <th class="py-1 px-2">Tabel Database</th>
                                        <th class="py-1 px-2">Nama Kolom DB</th>
                                        <th class="py-1 px-2">Keterangan / Nilai Default</th>
                                    </tr>
                                </thead>
                                <tbody class="bs-divide-y font-monospace fs-2xs">
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">No Kontainer</td>
                                        <td class="py-2 px-2 text-primary">container</td>
                                        <td class="py-2 px-2 fw-semibold">container_number</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">Wajib, nomor unik peti kemas (misal: ICCU-1092831)</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Kode Tipe kontainer</td>
                                        <td class="py-2 px-2 text-primary">container</td>
                                        <td class="py-2 px-2 fw-semibold">size</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">20_GP, 40_GP, 40_HIGH_CUBE, 20_REEFER, 45_HIGH_CUBE</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Customer</td>
                                        <td class="py-2 px-2 text-primary">container</td>
                                        <td class="py-2 px-2 fw-semibold">customer_id / ownership</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">Nama atau ID customer. Jika kosong beri strip (-)</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Nilai / Grade</td>
                                        <td class="py-2 px-2 text-indigo">container_detail</td>
                                        <td class="py-2 px-2 fw-semibold">container_grade_id & grade</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">A, B, C, Grade A Premium, atau ID Grade. Otomatis terhubung foreign key ke tabel container_grade</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Depot</td>
                                        <td class="py-2 px-2 text-indigo">container_detail</td>
                                        <td class="py-2 px-2 fw-semibold">yard</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">Depot / Yard (misal: MASAJI TATANAN CONTAINER). Jika kosong beri strip (-)</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Kepemilikan / Kategori</td>
                                        <td class="py-2 px-2 text-indigo">container_detail</td>
                                        <td class="py-2 px-2 fw-semibold">container_category_id & kepemilikan</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">Free Use, Pelanggan, ICON, BGR, Local, Export. Otomatis terhubung foreign key ke tabel container_categories</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Deskripsi</td>
                                        <td class="py-2 px-2 text-indigo">container_detail</td>
                                        <td class="py-2 px-2 fw-semibold">note</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">Keterangan kondisi / catatan kontainer. Jika kosong beri strip (-)</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-2 fw-bold text-body">Status Kontainer</td>
                                        <td class="py-2 px-2 text-primary">container</td>
                                        <td class="py-2 px-2 fw-semibold">status</td>
                                        <td class="py-2 px-2 text-body-secondary fs-2xs">Available, Full / Loaded, Empty, Under Repair, Depot Out. Jika kosong beri strip (-)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sticky Footer -->
                <div class="d-flex align-items-center justify-content-end gap-3 px-3 py-3 border-top border-secondary-subtle bg-body-tertiary flex-shrink-0">
                    <button type="button" onclick="closeBatchImportModal()" class="px-3 py-2 rounded-3 bg-body border-secondary-subtle text-body-secondary fs-sm fw-medium cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 bg-success text-white fs-sm fw-semibold shadow shadow-emerald-600/20 d-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-file-import"></i>
                        <span>Mulai Batch Import File</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- TAB 2: QUICK BATCH GENERATOR -->
        <div id="tabContentGenerate" class="d-none d-flex flex-column flex-grow-1 overflow-hidden">
            <form action="{{ route('super.customer_container_batch_generate', $customer['id']) }}" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden m-0 p-0">
                @csrf
                <div class="overflow-y-auto px-3 py-3 bs-stack-3 flex-grow-1">
                    <!-- Mode Selector -->
                    <div class="d-grid bs-cols-2 gap-3 p-1 rounded-3 bg-body-tertiary">
                        <button type="button" id="modeBtnRange" onclick="switchGenerateMode('range')" class="py-2 px-3 rounded-3 fs-xs fw-bold bg-body text-primary shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-arrow-down-1-9"></i>
                            <span>Range Urutan Nomor</span>
                        </button>
                        <button type="button" id="modeBtnList" onclick="switchGenerateMode('list')" class="py-2 px-3 rounded-3 fs-xs fw-semibold text-body-secondary d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-list-check"></i>
                            <span>Paste Daftar Nomor</span>
                        </button>
                    </div>
                    <input type="hidden" id="generateModeInput" name="mode" value="range">

                    <!-- Mode Range Section -->
                    <div id="sectionModeRange" class="bs-stack-3 p-3 rounded-3 surface-soft-cyan border-info-subtle">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <label class="fs-xs fw-bold text-body-secondary text-uppercase">
                                Generator Urutan Nomor Kontainer
                            </label>
                            <div class="d-flex align-items-center gap-1">
                                <span class="fs-2xs text-body-secondary">Pilih Prefix:</span>
                                @foreach($suggestedList as $pfx)
                                <button type="button" onclick="setBatchPrefix('{{ $pfx }}')" class="px-2 py-1 rounded-2 fs-2xs font-monospace fw-bold bg-body border-info-subtle text-primary cursor-pointer">
                                    {{ $pfx }}
                                </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Prefix Kontainer *</label>
                                <input type="text" id="batchPrefix" name="prefix" value="{{ $defaultPfx }}" required maxlength="6" class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace fw-bold text-uppercase" oninput="updateBatchPreview()">
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Nomor Mulai *</label>
                                <input type="number" id="batchStartNum" name="start_number" value="100001" required min="1" class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace fw-bold" oninput="updateBatchPreview()">
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Jumlah Kontainer (Unit) *</label>
                                <input type="number" id="batchCount" name="count" value="10" required min="1" max="500" class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace fw-bold" oninput="updateBatchPreview()">
                            </div>
                        </div>

                        <div class="fs-xs text-body-secondary d-flex align-items-center justify-content-between pt-1">
                            <span>Preview Urutan:</span>
                            <span id="batchRangePreview" class="font-monospace fw-bold text-primary bg-body px-2 py-1 rounded-2 border-info-subtle">
                                {{ $defaultPfx }}-100001 s/d {{ $defaultPfx }}-100010 (10 Unit)
                            </span>
                        </div>
                    </div>

                    <!-- Mode List Section -->
                    <div id="sectionModeList" class="d-none bs-stack-3 p-3 rounded-3 surface-soft-indigo border-primary-subtle">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="fs-xs fw-bold text-body-secondary text-uppercase">
                                Tempelkan Daftar Nomor Kontainer
                            </label>
                            <span class="fs-2xs text-body-secondary">1 baris untuk 1 nomor kontainer</span>
                        </div>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Prefix Otomatis</label>
                                <input type="text" name="prefix_default" value="{{ $defaultPfx }}" maxlength="6" class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace fw-bold text-uppercase">
                            </div>
                            <div class="bs-sm-col-span-3">
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Daftar Nomor Kontainer *</label>
                                <textarea id="batchContainerList" name="container_list" rows="3" placeholder="{{ $defaultPfx }}-8829102&#10;{{ $defaultPfx }}-8829103&#10;{{ $defaultPfx }}-8829104" class="w-100 px-3 py-2 rounded-3 bg-body border-secondary-subtle fs-sm font-monospace"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Common Specifications for Batch -->
                    <div class="bs-stack-3 pt-2">
                        <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">
                            Spesifikasi Default Seluruh Kontainer Batch
                        </span>
                        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Ukuran / Type</label>
                                <select name="size" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                                    @php
                                        $custBatchSizes = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                                    @endphp
                                    @if(!empty($custBatchSizes) && count($custBatchSizes) > 0)
                                        @foreach($custBatchSizes as $sz)
                                            <option value="{{ $sz->code }}" {{ $sz->code === '40_HC' ? 'selected' : '' }}>{{ $sz->name }} ({{ $sz->code }})</option>
                                        @endforeach
                                    @else
                                        <option value="20_GP">20ft General Purpose (20_GP)</option>
                                        <option value="40_GP">40ft General Purpose (40_GP)</option>
                                        <option value="40_HC" selected>40ft High Cube (40_HC)</option>
                                        <option value="45_HC">45ft High Cube (45_HC)</option>
                                    @endif
                                </select>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Status Fisik</label>
                                <select name="status" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                                    <option value="Available" selected>Available</option>
                                    <option value="Full / Loaded">Full / Loaded</option>
                                    <option value="Empty">Empty</option>
                                </select>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Grade</label>
                                <select name="grade" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                                    @php
                                        $custBatchGrades = !empty($grades) && count($grades) > 0 ? $grades : (\App\Models\ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get());
                                    @endphp
                                    @if(!empty($custBatchGrades) && count($custBatchGrades) > 0)
                                        @foreach($custBatchGrades as $g)
                                            @php $gName = $g->container_grade_name ?? $g->name; @endphp
                                            <option value="{{ $gName }}" {{ str_contains(strtoupper($gName), 'PREMIUM') ? 'selected' : '' }}>{{ $gName }}</option>
                                        @endforeach
                                    @else
                                        <option value="Grade A Premium" selected>Grade A Premium</option>
                                        <option value="Grade A Biasa">Grade A Biasa</option>
                                        <option value="Grade B">Grade B</option>
                                        <option value="Grade C">Grade C</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="d-grid bs-cols-3 gap-3">
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Blok Yard</label>
                                <select name="blok" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm">
                                    <option value="Blok A">Blok A</option>
                                    <option value="Blok B" selected>Blok B</option>
                                    <option value="Blok C">Blok C</option>
                                    <option value="Blok D">Blok D</option>
                                    <option value="Blok Reefer">Blok Reefer</option>
                                </select>
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Row</label>
                                <input type="text" name="row" value="01" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm font-monospace">
                            </div>
                            <div>
                                <label class="d-block fs-2xs fw-semibold text-body-secondary mb-1">Tier</label>
                                <input type="text" name="tier" value="1" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border-secondary-subtle fs-sm font-monospace">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Footer -->
                <div class="d-flex align-items-center justify-content-end gap-3 px-3 py-3 border-top border-secondary-subtle bg-body-tertiary flex-shrink-0">
                    <button type="button" onclick="closeBatchImportModal()" class="px-3 py-2 rounded-3 bg-body border-secondary-subtle text-body-secondary fs-sm fw-medium cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fs-sm fw-semibold shadow shadow-indigo-600/20 d-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span>Generate & Simpan Batch</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FORM DELETE KONTAINER HIDDEN -->
<form id="formDeleteContainer" method="POST" action="" class="d-none">
    @csrf
</form>

<script>
function openAddContainerModal() {
    document.getElementById('modalAddContainer')?.classList.remove('d-none');
    updateAddContainerPreview();
}

function closeAddContainerModal() {
    document.getElementById('modalAddContainer')?.classList.add('d-none');
}

function openBatchImportModal() {
    document.getElementById('modalBatchImportContainer')?.classList.remove('d-none');
    updateBatchPreview();
}

function closeBatchImportModal() {
    document.getElementById('modalBatchImportContainer')?.classList.add('d-none');
}

function switchBatchTab(tab) {
    const tabExcel = document.getElementById('tabContentExcel');
    const tabGenerate = document.getElementById('tabContentGenerate');
    const btnExcel = document.getElementById('tabBtnExcel');
    const btnGenerate = document.getElementById('tabBtnGenerate');

    if (tab === 'excel') {
        tabExcel.classList.remove('d-none');
        tabGenerate.classList.add('d-none');
        btnExcel.className = 'px-3 py-2 fs-xs fw-bold border-b-2 border-success-subtle text-success d-flex align-items-center gap-2 cursor-pointer';
        btnGenerate.className = 'px-3 py-2 fs-xs fw-semibold border-b-2 border-transparent text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
    } else {
        tabExcel.classList.add('d-none');
        tabGenerate.classList.remove('d-none');
        btnGenerate.className = 'px-3 py-2 fs-xs fw-bold border-b-2 border-primary-subtle text-indigo d-flex align-items-center gap-2 cursor-pointer';
        btnExcel.className = 'px-3 py-2 fs-xs fw-semibold border-b-2 border-transparent text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
        updateBatchPreview();
    }
}

function switchGenerateMode(mode) {
    const modeInput = document.getElementById('generateModeInput');
    const secRange = document.getElementById('sectionModeRange');
    const secList = document.getElementById('sectionModeList');
    const btnRange = document.getElementById('modeBtnRange');
    const btnList = document.getElementById('modeBtnList');

    modeInput.value = mode;

    if (mode === 'range') {
        secRange.classList.remove('d-none');
        secList.classList.add('d-none');
        btnRange.className = 'py-2 px-3 rounded-3 fs-xs fw-bold bg-body text-primary shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer';
        btnList.className = 'py-2 px-3 rounded-3 fs-xs fw-semibold text-body-secondary d-flex align-items-center justify-content-center gap-2 cursor-pointer';
        updateBatchPreview();
    } else {
        secRange.classList.add('d-none');
        secList.classList.remove('d-none');
        btnList.className = 'py-2 px-3 rounded-3 fs-xs fw-bold bg-body text-indigo shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer';
        btnRange.className = 'py-2 px-3 rounded-3 fs-xs fw-semibold text-body-secondary d-flex align-items-center justify-content-center gap-2 cursor-pointer';
    }
}

function setAddPrefix(pfx) {
    const pfxInput = document.getElementById('addPrefixInput');
    if (pfxInput) {
        pfxInput.value = pfx;
        updateAddContainerPreview();
    }
}

function updateAddContainerPreview() {
    const pfxInput = document.getElementById('addPrefixInput');
    const numInput = document.getElementById('addContainerNumberInput');
    const badge = document.getElementById('addContainerPreviewBadge');

    if (!badge) return;

    let pfx = pfxInput ? pfxInput.value.trim().toUpperCase() : '';
    let num = numInput ? numInput.value.trim().toUpperCase() : '';

    if (!num) {
        badge.innerText = pfx ? (pfx + '-XXXXXXX') : '-';
        return;
    }

    if (pfx && !num.startsWith(pfx)) {
        badge.innerText = pfx + '-' + num.replace(/[^A-Za-z0-9]/g, '');
    } else {
        badge.innerText = num;
    }
}

function setBatchPrefix(pfx) {
    const bPfx = document.getElementById('batchPrefix');
    if (bPfx) {
        bPfx.value = pfx;
        updateBatchPreview();
    }
}

function updateBatchPreview() {
    const pfx = (document.getElementById('batchPrefix')?.value || 'ICCU').trim().toUpperCase();
    const start = parseInt(document.getElementById('batchStartNum')?.value || 100001);
    const count = parseInt(document.getElementById('batchCount')?.value || 10);
    const preview = document.getElementById('batchRangePreview');

    if (!preview) return;

    if (isNaN(start) || isNaN(count) || count < 1) {
        preview.innerText = '-';
        return;
    }

    const end = start + count - 1;
    const digits = Math.max(6, String(start).length);
    const startStr = String(start).padStart(digits, '0');
    const endStr = String(end).padStart(digits, '0');

    preview.innerText = pfx + '-' + startStr + ' s/d ' + pfx + '-' + endStr + ' (' + count + ' Unit)';
}

function handleFileSelect(input) {
    const badge = document.getElementById('fileSelectedBadge');
    const nameEl = document.getElementById('fileSelectedName');
    if (input.files && input.files[0]) {
        nameEl.innerText = input.files[0].name + ' (' + (input.files[0].size / 1024).toFixed(1) + ' KB)';
        badge.classList.remove('d-none');
    }
}

function confirmDeleteContainer(id, number) {
    if (confirm('Apakah Anda yakin ingin menghapus kontainer ' + number + ' dari master data customer ini?')) {
        const form = document.getElementById('formDeleteContainer');
        form.action = "{{ url('/super/customer/' . $customer['id'] . '/container') }}/" + id + "/delete";
        form.submit();
    }
}

// Close modals when clicking backdrop or pressing Esc
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddContainerModal();
        closeBatchImportModal();
    }
});

document.getElementById('modalAddContainer')?.addEventListener('click', function(e) {
    if (e.target === this) closeAddContainerModal();
});

document.getElementById('modalBatchImportContainer')?.addEventListener('click', function(e) {
    if (e.target === this) closeBatchImportModal();
});

// =========================================================================
// REALTIME JAVASCRIPT DATATABLES ENGINE (IDENTIK DENGAN MASTER DATA KONTAINER)
// =========================================================================
function safeEscapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
window.escapeHtml = safeEscapeHtml;

const rawCustomerContainers = @json($containers ?? []);

const normalizedCustomerData = rawCustomerContainers.map((item, idx) => {
    // 1. Type Code (e.g. 20_GP, 40_HC, 40_GP) & Size
    const rawSize = String(item.size || '20_GP').trim();
    const sizeId = item.container_size_id || item.size_id || null;
    let typeCode = item.type_code ? String(item.type_code).trim() : '';
    if (!typeCode) {
        if (rawSize.includes('45')) typeCode = '45_HC';
        else if (rawSize.includes('40') && (rawSize.includes('HC') || rawSize.includes('HIGH') || rawSize.includes('High'))) typeCode = '40_HC';
        else if (rawSize.includes('40')) typeCode = '40_GP';
        else if (rawSize.includes('21')) typeCode = '21_GP';
        else if (rawSize.includes('RF') || rawSize.includes('REEFER')) typeCode = '20_RF';
        else typeCode = '20_GP';
    }

    // 2. Ownership: menggunakan customer_id dari tabel container yang terkoneksi dengan tabel customer
    const ownership = String(item.customer_short_name || item.ownership || item.customer || '-').toUpperCase().trim();

    // 3. Nilai / Grade Badge (Sesuai tabel container_grade di database)
    const containerGradeName = (item.container_grade_name || item.grade_name || item.grade || 'Grade A Biasa').trim();
    const gradeBadgeColor = (item.badge_color || item.grade_badge_color || '').toLowerCase();
    let gradeBadgeClass = 'border surface-soft-cyan text-primary border-info-subtle';
    if (gradeBadgeColor === 'emerald' || containerGradeName.toLowerCase().includes('premium')) {
        gradeBadgeClass = 'border surface-soft-emerald text-success border-success-subtle';
    } else if (gradeBadgeColor === 'amber' || containerGradeName.toLowerCase() === 'grade b' || containerGradeName.toLowerCase().includes('grade b')) {
        gradeBadgeClass = 'border surface-soft-amber text-warning border-warning-subtle';
    } else if (gradeBadgeColor === 'rose' || containerGradeName.toLowerCase() === 'grade c' || containerGradeName.toLowerCase().includes('grade c')) {
        gradeBadgeClass = 'border surface-soft-rose text-danger border-danger-subtle';
    }
    const gradeBadge = (containerGradeName === '-' || !containerGradeName)
        ? `<span class="text-body-secondary fw-normal">-</span>`
        : `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border ${gradeBadgeClass}">${safeEscapeHtml(containerGradeName)}</span>`;

    // 4. Depot
    const depot = (item.depot === '-' || item.yard === '-') ? '-' : (item.depot || item.yard || 'MASAJI TATANAN CONTAINER (MTCON)');

    // 5. Kepemilikan: Menggunakan data dari tabel container_detail yang terkoneksi dengan container_category_id
    const kepemilikan = (item.category_name || item.kepemilikan || (ownership === 'RENT' ? 'Free Use' : 'ICON')).trim();
    const kepColor = (item.category_color || '').toLowerCase();
    let kepemilikanBadge = '';
    if (kepemilikan === '-' || !kepemilikan) {
        kepemilikanBadge = `<span class="text-body-secondary fw-normal">-</span>`;
    } else if (kepemilikan === 'Free Use' || kepemilikan === 'Sewa') {
        kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border-danger-subtle text-danger surface-soft-rose">${safeEscapeHtml(kepemilikan)}</span>`;
    } else if (kepemilikan === 'Pelanggan') {
        kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border-success-subtle text-success surface-soft-emerald">${safeEscapeHtml(kepemilikan)}</span>`;
    } else if (kepemilikan === 'Export' || kepColor === 'indigo') {
        kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold btn-indigo text-white shadow-sm">${safeEscapeHtml(kepemilikan)}</span>`;
    } else if (kepemilikan === 'BGR' || kepColor === 'amber') {
        kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold btn-amber text-white shadow-sm">${safeEscapeHtml(kepemilikan)}</span>`;
    } else {
        kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold bg-primary text-white shadow-sm">${safeEscapeHtml(kepemilikan)}</span>`;
    }

    // 6. Deskripsi
    const rawKet = item.deskripsi || item.keterangan || '-';
    const deskripsi = (rawKet && rawKet !== 'Kontainer terdaftar di database Depo.') ? rawKet : '-';

    // 7. Status Kontainer & Dwell Days
    const rawStatus = String(item.status_display || item.status || 'Available').trim();
    const rawCond = String(item.condition || '').trim();
    const isDepotOut = ['out', 'depot out', 'tidak aktif'].includes(rawStatus.toLowerCase()) || rawCond.toLowerCase() === 'depot out';
    const statusText = rawStatus === '-' ? '-' : (isDepotOut ? 'Depot Out' : rawStatus);
    const dwellDays = item.dwell_days || (idx + ' hari');
    const dwellDaysNum = typeof item.dwell_days_num !== 'undefined' && item.dwell_days_num !== null
        ? parseInt(item.dwell_days_num, 10)
        : (parseInt(String(dwellDays).replace(/\D+/g, ''), 10) || 0);

    return {
        id: item.id || (idx + 1),
        container_number: item.container_number || '-',
        seal: item.seal || '-',
        type_code: typeCode,
        size: rawSize,
        size_name: item.size_name || '',
        size_id: sizeId,
        container_size_id: sizeId,
        ownership: ownership,
        nilai: containerGradeName,
        container_grade_name: containerGradeName,
        grade: containerGradeName,
        grade_badge: gradeBadge,
        grade_badge_color: gradeBadgeColor,
        depot: depot,
        kepemilikan: kepemilikan,
        ownership_name: item.ownership_name ? String(item.ownership_name).trim() : '',
        ownership_name_2: item.ownership_name_2 ? String(item.ownership_name_2).trim() : '',
        container_ownership_id: item.container_ownership_id || null,
        container_category_id: (item.container_category_id !== null && item.container_category_id !== undefined) ? String(item.container_category_id).trim() : '',
        category_name: item.category_name ? String(item.category_name).trim() : (kepemilikan || ''),
        category_code: item.category_code ? String(item.category_code).trim() : '',
        kepemilikan_badge: kepemilikanBadge,
        deskripsi: deskripsi,
        condition: rawCond || (isDepotOut ? 'depot out' : 'available'),
        status: statusText,
        raw_status: rawStatus,
        dwell_days_num: dwellDaysNum,
        dwell_days: dwellDays,
        receiving_date: item.receiving_date || null,
        delivery_date: item.delivery_date || null,
        detail_url: '/super/master-data/container/' + (item.hash_id || item.encrypted_id || item.id || (idx + 1)) + '/detail',
        edit_url: '/super/customer/{{ encrypt_id($customer['id']) }}/container/' + (item.hash_id || item.encrypted_id || item.id || (idx + 1)) + '/edit',
        edit_yard_url: '/super/container/' + (item.hash_id || item.encrypted_id || item.id || (idx + 1)) + '/edit-yard',
    };
});

const dtEngine = {
    data: normalizedCustomerData,
    filtered: [...normalizedCustomerData],
    selectedIds: new Set(),
    searchQuery: (@json($search ?? '') || '').toLowerCase().trim(),
    filters: {
        ownership: '',
        type: '',
        category: '',
        status: (@json($statusFilter ?? '') === 'all' ? '' : (@json($statusFilter ?? '') || '')).toLowerCase().trim()
    },
    sortColumn: 'container_number',
    sortDirection: 'asc',
    currentPage: 1,
    pageSize: 10,

    init() {
        if (this.filters.status) {
            const sel = document.getElementById('dt-filter-status');
            if (sel) sel.value = @json($statusFilter ?? '');
        }
        this.applyFiltersAndSort();
        this.render();
    },

    escapeHtml(str) {
        return safeEscapeHtml(str);
    },

    onSearchInput(query) {
        this.searchQuery = (query || '').toLowerCase().trim();
        const clearBtn = document.getElementById('dt-search-clear');
        if (clearBtn) {
            if (this.searchQuery) clearBtn.classList.remove('d-none');
            else clearBtn.classList.add('d-none');
        }
        this.currentPage = 1;
        this.applyFiltersAndSort();
        this.render();
    },

    clearSearch() {
        const input = document.getElementById('dt-search-input');
        if (input) input.value = '';
        this.onSearchInput('');
    },

    onFilterChange() {
        this.filters.ownership = (document.getElementById('dt-filter-ownership')?.value || '').toLowerCase().trim();
        this.filters.type = (document.getElementById('dt-filter-type')?.value || '').toLowerCase().trim();
        this.filters.category = (document.getElementById('dt-filter-category')?.value || '').toLowerCase().trim();
        this.filters.status = (document.getElementById('dt-filter-status')?.value || '').toLowerCase().trim();

        this.currentPage = 1;
        this.applyFiltersAndSort();
        this.render();
    },

    resetAllFilters() {
        const searchInput = document.getElementById('dt-search-input');
        const ownerSelect = document.getElementById('dt-filter-ownership');
        const typeSelect = document.getElementById('dt-filter-type');
        const categorySelect = document.getElementById('dt-filter-category');
        const statusSelect = document.getElementById('dt-filter-status');
        const clearBtn = document.getElementById('dt-search-clear');

        if (searchInput) searchInput.value = '';
        if (ownerSelect) ownerSelect.value = '';
        if (typeSelect) typeSelect.value = '';
        if (categorySelect) categorySelect.value = '';
        if (statusSelect) statusSelect.value = '';
        if (clearBtn) clearBtn.classList.add('d-none');

        this.searchQuery = '';
        this.filters = { ownership: '', type: '', category: '', status: '' };
        this.currentPage = 1;
        this.applyFiltersAndSort();
        this.render();
    },

    sortBy(columnKey) {
        if (this.sortColumn === columnKey) {
            this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            this.sortColumn = columnKey;
            this.sortDirection = 'asc';
        }
        this.applyFiltersAndSort();
        this.render();
    },

    applyFiltersAndSort() {
        const q = this.searchQuery;
        const fOwner = this.filters.ownership;
        const fType = this.filters.type;
        const fCategory = this.filters.category;
        const fStatus = this.filters.status;

        this.filtered = this.data.filter(item => {
            // Search check across all relevant fields
            if (q) {
                const matchNum = item.container_number.toLowerCase().includes(q);
                const matchSeal = item.seal.toLowerCase().includes(q);
                const matchType = item.type_code.toLowerCase().includes(q);
                const matchDepot = item.depot.toLowerCase().includes(q);
                const matchOwner = item.ownership.toLowerCase().includes(q);
                const matchKep = item.kepemilikan.toLowerCase().includes(q);
                const matchDesc = item.deskripsi.toLowerCase().includes(q);
                const matchStatus = item.status.toLowerCase().includes(q);
                if (!matchNum && !matchSeal && !matchType && !matchDepot && !matchOwner && !matchKep && !matchDesc && !matchStatus) {
                    return false;
                }
            }

            // Filter Ownership
            if (fOwner) {
                if (item.ownership.toLowerCase() !== fOwner) return false;
            }

            // Filter Type / Ukuran (container_size)
            if (fType) {
                const matchTypeCode = item.type_code && item.type_code.toLowerCase() === fType;
                const matchSize = item.size && item.size.toLowerCase() === fType;
                const matchSizeId = item.container_size_id && String(item.container_size_id) === fType;
                const isHc = (fType === '40_hc' || fType === '40_high_cube') && (item.type_code?.toLowerCase() === '40_hc' || item.type_code?.toLowerCase() === '40_high_cube' || (item.size?.toLowerCase().includes('40') && item.size?.toLowerCase().includes('hc')));
                const is45Hc = (fType === '45_hc' || fType === '45_high_cube') && (item.type_code?.toLowerCase() === '45_hc' || item.type_code?.toLowerCase() === '45_high_cube' || item.size?.toLowerCase().includes('45'));
                if (!matchTypeCode && !matchSize && !matchSizeId && !isHc && !is45Hc) return false;
            }

            // Filter Kategori Kontainer (container_category_id yang terkoneksi dengan tabel container_detail)
            if (fCategory) {
                const itemCatId = String(item.container_category_id || '').toLowerCase().trim();
                const itemCatName = String(item.category_name || item.kepemilikan || '').toLowerCase().trim();
                const itemCatCode = String(item.category_code || '').toLowerCase().trim();
                if (itemCatId !== fCategory && itemCatName !== fCategory && itemCatCode !== fCategory) {
                    return false;
                }
            }

            // Filter Status
            if (fStatus) {
                if (fStatus === 'aktif' || fStatus === 'available') {
                    if (item.status.toLowerCase() !== 'aktif' && item.status.toLowerCase() !== 'available') return false;
                } else if (fStatus === 'tidak aktif' || fStatus === 'depot out') {
                    if (item.status.toLowerCase() !== 'tidak aktif' && item.status.toLowerCase() !== 'depot out') return false;
                } else {
                    if (item.status.toLowerCase() !== fStatus) return false;
                }
            }

            return true;
        });

        // Sorting
        const col = this.sortColumn;
        const dir = this.sortDirection === 'asc' ? 1 : -1;

        this.filtered.sort((a, b) => {
            let valA = a[col] ?? '';
            let valB = b[col] ?? '';

            if (typeof valA === 'string') valA = valA.toLowerCase();
            if (typeof valB === 'string') valB = valB.toLowerCase();

            if (valA < valB) return -1 * dir;
            if (valA > valB) return 1 * dir;
            return 0;
        });
    },

    onPageSizeChange(val) {
        if (val === 'all') {
            this.pageSize = 999999;
        } else {
            this.pageSize = parseInt(val, 10) || 10;
        }
        this.currentPage = 1;
        this.render();
    },

    goToPage(pageNum) {
        const totalPages = Math.ceil(this.filtered.length / this.pageSize) || 1;
        if (pageNum < 1) pageNum = 1;
        if (pageNum > totalPages) pageNum = totalPages;
        this.currentPage = pageNum;
        this.render();
    },

    render() {
        this.renderTable();
        this.renderInfoAndPagination();
        this.renderSortIcons();
    },

    renderTable() {
        const tbody = document.getElementById('dt-tbody');
        if (!tbody) return;

        const total = this.filtered.length;
        if (total === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="p-0 text-body-secondary">
                        <div class="table-empty-state">
                            <div class="w-12 h-12 rounded-4 surface-soft-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning shadow-sm mb-3">
                                <i class="fa-solid fa-magnifying-glass fs-5"></i>
                            </div>
                            <h4 class="fw-bold text-body fs-6 mb-1">Tidak Ada Kontainer Ditemukan</h4>
                            <p class="fs-xs text-body-secondary mb-0">Coba sesuaikan kata kunci pencarian atau reset filter di atas.</p>
                            <button type="button" onclick="dtEngine.resetAllFilters()" class="mt-3 px-3 py-2 fs-xs fw-semibold text-warning surface-soft-amber border border-warning-subtle rounded-3 cursor-pointer">
                                <i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        const startIndex = (this.currentPage - 1) * this.pageSize;
        const endIndex = Math.min(startIndex + this.pageSize, total);
        const currentSlice = this.filtered.slice(startIndex, endIndex);

        let html = '';
        currentSlice.forEach((item) => {
            const cond = (item.condition || '').toLowerCase().trim();
            const rawStat = (item.status || '').toLowerCase().trim();
            const isDepotOut = cond === 'depot out' || cond === 'out' || rawStat === 'depot out' || rawStat === 'out' || rawStat === 'tidak aktif';

            let condLabel = 'Available';
            let statusBorderClass = 'border-success-subtle text-success surface-soft-emerald';

            if (isDepotOut) {
                condLabel = 'Depot Out';
                statusBorderClass = 'border-primary-subtle text-indigo surface-soft-indigo';
            } else if (cond === 'stuffing' || (!cond && (rawStat.includes('stuffing') || rawStat.includes('full') || rawStat.includes('load')))) {
                condLabel = 'Stuffing';
                statusBorderClass = 'border-warning-subtle text-warning surface-soft-amber';
            } else if (cond === 'stripping' || (!cond && (rawStat.includes('stripping') || rawStat.includes('empty')))) {
                condLabel = 'Stripping';
                statusBorderClass = 'border-warning-subtle text-warning surface-soft-amber';
            } else if (cond.includes('repair') || rawStat.includes('repair')) {
                condLabel = 'Under Repair';
                statusBorderClass = 'border-danger-subtle text-danger surface-soft-rose';
            } else if (cond === 'available' || cond === 'tersedia' || (!cond && (rawStat.includes('available') || rawStat.includes('aktif')))) {
                condLabel = 'Available';
                statusBorderClass = 'border-success-subtle text-success surface-soft-emerald';
            } else if (cond) {
                condLabel = cond.charAt(0).toUpperCase() + cond.slice(1);
                statusBorderClass = 'border-success-subtle text-success surface-soft-emerald';
            }

            // Dwell Days Badge (1-4 abu-abu, 5-9 kuning, 10+ merah)
            const daysNum = (typeof item.dwell_days_num !== 'undefined' && item.dwell_days_num !== null)
                ? parseInt(item.dwell_days_num, 10)
                : (parseInt(String(item.dwell_days || '').replace(/\D+/g, ''), 10) || 0);

            let daysBorderClass = 'border-secondary-subtle text-body-secondary bg-body-tertiary';
            if (daysNum >= 10) {
                daysBorderClass = 'border-danger-subtle text-danger surface-soft-rose';
            } else if (daysNum >= 5) {
                daysBorderClass = 'border-warning-subtle text-warning surface-soft-amber';
            }

            // Ownership Badge (dari container_detail -> container_ownership)
            let ownershipBadge = '';
            const ownName = (item.ownership_name || item.container_ownership || '-').trim();
            const ownUpper = ownName.toUpperCase();
            if (ownName && ownName !== '-') {
                let ownBadgeClass = 'border-secondary-subtle text-body-secondary bg-body-tertiary';
                if (ownUpper === 'RENT') {
                    ownBadgeClass = 'border-warning-subtle text-warning surface-soft-amber';
                } else if (ownUpper === 'CUSTOMER') {
                    ownBadgeClass = 'border-primary-subtle text-indigo surface-soft-indigo';
                } else if (ownUpper === 'ICON' || ownUpper.includes('SENDIRI') || ownUpper === 'ICON SENDIRI') {
                    ownBadgeClass = 'border-info-subtle text-primary surface-soft-cyan';
                }
                ownershipBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold border ${ownBadgeClass} shadow-sm">${this.escapeHtml(ownName)}</span>`;
            } else {
                ownershipBadge = `<span class="text-body-secondary fw-normal">-</span>`;
            }

            html += `
                <tr class="">
                    <!-- Checkbox Select -->
                    <td class="py-3 px-3 text-nowrap text-center" onclick="event.stopPropagation()">
                        <input type="checkbox" value="${item.id}" data-id="${item.id}" onchange="dtEngine.toggleSelectItem('${item.id}', this.checked)" ${this.selectedIds.has(String(item.id)) ? 'checked' : ''} class="border dt-row-checkbox w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer">
                    </td>

                    <!-- No Kontainer (Warna Oranye) -->
                    <td class="py-3 px-3 text-nowrap">
                        <div class="d-flex align-items-center gap-2">
                            <a href="${item.detail_url}" class="fw-medium text-warning cursor-pointer" title="Lihat detail kontainer ${this.escapeHtml(item.container_number)}">
                                ${this.escapeHtml(item.container_number)}
                            </a>
                            <a href="${item.edit_url}" class="w-5 h-5 rounded-2 d-flex align-items-center justify-content-center text-body-secondary" title="Edit Kontainer & Container Detail ${this.escapeHtml(item.container_number)}">
                                <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                            </a>
                        </div>
                    </td>

                    <!-- Kode Tipe kontainer -->
                    <td class="py-3 px-3 text-nowrap text-body-secondary fw-normal">
                        ${this.escapeHtml(item.type_code)}
                    </td>

                    <!-- Customer -->
                    <td class="py-3 px-3 text-nowrap text-body-secondary fw-semibold text-uppercase">
                        ${this.escapeHtml(item.customer_short_name || item.customer || item.ownership || '-')}
                    </td>

                    <!-- Ownership (tabel container_detail -> container_ownership) -->
                    <td class="py-3 px-3 text-nowrap">
                        ${ownershipBadge}
                    </td>

                    <!-- Nilai (Badge Visual dari tabel container_grade) -->
                    <td class="py-3 px-3 text-nowrap text-center">
                        ${item.grade_badge}
                    </td>

                    <!-- Depot -->
                    <td class="py-3 px-3 text-nowrap text-body-secondary fw-normal text-uppercase">
                        ${this.escapeHtml(item.depot)}
                    </td>

                    <!-- Kepemilikan (Badge Sesuai Kategori di Database) -->
                    <td class="py-3 px-3 text-nowrap">
                        ${item.kepemilikan_badge || `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold bg-primary text-white shadow-sm">${this.escapeHtml(item.kepemilikan)}</span>`}
                    </td>

                    <!-- Deskripsi -->
                    <td class="py-3 px-3 text-nowrap text-body-secondary">
                        ${this.escapeHtml(item.deskripsi)}
                    </td>

                    <!-- Status Kontainer -->
                    <td class="py-3 px-3 text-nowrap">
                        <div class="d-inline-flex align-items-center gap-2 flex-wrap text-nowrap">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 border ${statusBorderClass} fs-xs fw-medium">
                                ${this.escapeHtml(condLabel)}
                            </span>
                            ${(item.status !== '-' && item.dwell_days) ? `
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 border ${daysBorderClass} fs-xs font-monospace">
                                ${this.escapeHtml(item.dwell_days)}
                            </span>` : ''}
                        </div>
                    </td>

                    <!-- Aksi (Rapi & Kompak) -->
                    <td class="py-3 px-3 text-nowrap text-center">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <a href="${item.detail_url}" class="w-7 h-7 rounded-3 text-body-secondary d-flex align-items-center justify-content-center fs-xs" title="Lihat Passport Kontainer">
                                <i class="fa-solid fa-passport"></i>
                            </a>
                            <a href="${item.edit_url}" class="w-7 h-7 rounded-3 text-body-secondary d-flex align-items-center justify-content-center fs-xs" title="Edit Data Kontainer & Detail">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="${item.edit_yard_url}" class="w-7 h-7 rounded-3 text-body-secondary d-flex align-items-center justify-content-center fs-xs" title="Relokasi Yard">
                                <i class="fa-solid fa-arrows-up-down-left-right"></i>
                            </a>
                            <button type="button" onclick="confirmDeleteContainer('${item.id}', '${this.escapeHtml(item.container_number)}')" class="w-7 h-7 rounded-3 text-body-secondary d-flex align-items-center justify-content-center fs-xs cursor-pointer" title="Hapus Kontainer">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    },

    renderInfoAndPagination() {
        const total = this.filtered.length;
        const startEl = document.getElementById('dt-info-start');
        const endEl = document.getElementById('dt-info-end');
        const totalEl = document.getElementById('dt-info-total');
        const badgeCount = document.getElementById('dt-badge-count');

        const startIndex = total === 0 ? 0 : (this.currentPage - 1) * this.pageSize + 1;
        const endIndex = Math.min(this.currentPage * this.pageSize, total);

        if (startEl) startEl.innerText = startIndex;
        if (endEl) endEl.innerText = endIndex;
        if (totalEl) totalEl.innerText = total;
        if (badgeCount) badgeCount.innerText = total;

        const paginationEl = document.getElementById('dt-pagination');
        if (!paginationEl) return;

        const totalPages = Math.ceil(total / this.pageSize) || 1;
        let buttonsHtml = '';

        // Prev Button
        const prevDisabled = this.currentPage <= 1;
        buttonsHtml += `
            <button type="button" 
                    onclick="dtEngine.goToPage(${this.currentPage - 1})" 
                    ${prevDisabled ? 'disabled' : ''}
                    class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${prevDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">
                &lt;
            </button>
        `;

        // Numbered buttons with dynamic windowing
        const maxButtons = 5;
        let startPage = Math.max(1, this.currentPage - 2);
        let endPage = Math.min(totalPages, startPage + maxButtons - 1);

        if (endPage - startPage < maxButtons - 1) {
            startPage = Math.max(1, endPage - maxButtons + 1);
        }

        if (startPage > 1) {
            buttonsHtml += `
                <button type="button" onclick="dtEngine.goToPage(1)" class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer">1</button>
            `;
            if (startPage > 2) {
                buttonsHtml += `<span class="px-1 text-body-secondary fs-xs">..</span>`;
            }
        }

        for (let p = startPage; p <= endPage; p++) {
            const isActive = p === this.currentPage;
            if (isActive) {
                buttonsHtml += `
                    <button type="button" class="px-2 py-1 fs-xs fw-bold rounded-2 border-warning-subtle text-warning surface-soft-amber cursor-default">
                        ${p}
                    </button>
                `;
            } else {
                buttonsHtml += `
                    <button type="button" onclick="dtEngine.goToPage(${p})" class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer">
                        ${p}
                    </button>
                `;
            }
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                buttonsHtml += `<span class="px-1 text-body-secondary fs-xs">..</span>`;
            }
            buttonsHtml += `
                <button type="button" onclick="dtEngine.goToPage(${totalPages})" class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle text-body-secondary bg-body cursor-pointer">${totalPages}</button>
            `;
        }

        // Next Button
        const nextDisabled = this.currentPage >= totalPages;
        buttonsHtml += `
            <button type="button" 
                    onclick="dtEngine.goToPage(${this.currentPage + 1})" 
                    ${nextDisabled ? 'disabled' : ''}
                    class="px-2 py-1 fs-xs rounded-2 border-secondary-subtle ${nextDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">
                &gt;
            </button>
        `;

        paginationEl.innerHTML = buttonsHtml;
    },

    renderSortIcons() {
        document.querySelectorAll('.dt-sort-icon').forEach(icon => {
            const col = icon.getAttribute('data-col');
            if (col === this.sortColumn) {
                if (this.sortDirection === 'asc') {
                    icon.innerHTML = `<i class="fa-solid fa-sort-up text-warning fs-xs"></i>`;
                } else {
                    icon.innerHTML = `<i class="fa-solid fa-sort-down text-warning fs-xs"></i>`;
                }
            } else {
                icon.innerHTML = `<i class="fa-solid fa-sort fs-2xs text-light"></i>`;
            }
        });
    },

    toggleSelectItem(id, checked) {
        if (checked) {
            this.selectedIds.add(String(id));
        } else {
            this.selectedIds.delete(String(id));
        }
        this.updateBatchBar();
        const selectAllCb = document.getElementById('dt-select-all');
        if (selectAllCb) {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const currentSlice = this.filtered.slice(startIndex, startIndex + this.pageSize);
            selectAllCb.checked = currentSlice.length > 0 && currentSlice.every(i => this.selectedIds.has(String(i.id)));
        }
    },

    toggleSelectAll(checked) {
        const startIndex = (this.currentPage - 1) * this.pageSize;
        const currentSlice = this.filtered.slice(startIndex, startIndex + this.pageSize);
        currentSlice.forEach(i => {
            if (checked) {
                this.selectedIds.add(String(i.id));
            } else {
                this.selectedIds.delete(String(i.id));
            }
        });
        this.renderTable();
        this.updateBatchBar();
    },

    selectAllFiltered() {
        this.filtered.forEach(i => this.selectedIds.add(String(i.id)));
        this.renderTable();
        this.updateBatchBar();
    },

    clearSelection() {
        this.selectedIds.clear();
        const selectAllCb = document.getElementById('dt-select-all');
        if (selectAllCb) selectAllCb.checked = false;
        this.renderTable();
        this.updateBatchBar();
    },

    updateBatchBar() {
        const bar = document.getElementById('batch-action-bar');
        const countEl = document.getElementById('dt-selected-count');
        const totalFiltEl = document.getElementById('dt-total-filtered-count');
        const totalCount = this.selectedIds.size;

        if (countEl) countEl.innerText = totalCount;
        if (totalFiltEl) totalFiltEl.innerText = this.filtered.length;

        const headerBadge = document.getElementById('dt-header-selected-badge');
        if (headerBadge) {
            if (totalCount > 0) {
                headerBadge.innerText = totalCount;
                headerBadge.classList.remove('d-none');
            } else {
                headerBadge.classList.add('d-none');
            }
        }

        if (bar) {
            if (totalCount > 0) {
                bar.classList.remove('d-none');
            } else {
                bar.classList.add('d-none');
            }
        }
    }
};

// Modal Batch Edit Helpers (Menggantikan JS Alert & Confirm bawaan)
let onBatchConfirmProceedCallback = null;
let onBatchConfirmCancelCallback = null;

function showBatchPromptModal({ type = 'confirm', title, message, count = 0, unit = 'Box', btnText, onConfirm, onCancel }) {
    const modal = document.getElementById('batchConfirmModal');
    if (!modal) return;

    const iconBox = document.getElementById('batch-confirm-icon-box');
    const icon = document.getElementById('batch-confirm-icon');
    const titleEl = document.getElementById('batch-confirm-title');
    const descEl = document.getElementById('batch-confirm-desc');
    const counterWrap = document.getElementById('batch-confirm-counter-wrap');
    const countEl = document.getElementById('batch-confirm-count');
    const unitEl = document.getElementById('batch-confirm-unit');
    const noteEl = document.getElementById('batch-confirm-note');
    const cancelBtn = document.getElementById('batch-confirm-btn-cancel');
    const proceedBtn = document.getElementById('batch-confirm-btn-proceed');
    const btnTextEl = document.getElementById('batch-confirm-btn-text');

    if (titleEl) titleEl.innerText = title;
    if (descEl) descEl.innerText = message;
    if (unitEl) unitEl.innerText = unit;

    if (type === 'empty') {
        if (iconBox) iconBox.className = 'w-14 h-14 mx-auto rounded-4 surface-soft-cyan border-info-subtle text-primary d-flex align-items-center justify-content-center fs-3 shadow-sm mb-3';
        if (icon) icon.className = 'fa-solid fa-circle-info';
        if (counterWrap) counterWrap.classList.add('d-none');
        if (noteEl) noteEl.classList.add('d-none');
        if (cancelBtn) cancelBtn.classList.add('d-none');
        if (proceedBtn) {
            proceedBtn.disabled = false;
            proceedBtn.classList.remove('d-none');
            if (btnTextEl) btnTextEl.innerText = 'Tutup';
        }
        onBatchConfirmProceedCallback = null;
        onBatchConfirmCancelCallback = null;
    } else {
        if (iconBox) iconBox.className = 'w-14 h-14 mx-auto rounded-4 surface-soft-amber border-warning-subtle text-warning d-flex align-items-center justify-content-center fs-3 shadow-sm mb-3';
        if (icon) icon.className = 'fa-solid fa-layer-group';
        if (counterWrap) counterWrap.classList.remove('d-none');
        if (noteEl) noteEl.classList.remove('d-none');
        if (countEl) countEl.innerText = Number(count).toLocaleString('id-ID');
        if (cancelBtn) {
            cancelBtn.classList.remove('d-none');
            cancelBtn.disabled = false;
        }
        if (proceedBtn) {
            proceedBtn.disabled = false;
            proceedBtn.classList.remove('d-none');
            if (btnTextEl) btnTextEl.innerText = btnText || 'Pilih Semua & Lanjutkan';
        }
        onBatchConfirmProceedCallback = onConfirm || null;
        onBatchConfirmCancelCallback = onCancel || null;
    }

    modal.classList.remove('d-none');
}

function closeBatchConfirmModal() {
    const cancelCb = onBatchConfirmCancelCallback;
    document.getElementById('batchConfirmModal')?.classList.add('d-none');
    onBatchConfirmProceedCallback = null;
    onBatchConfirmCancelCallback = null;
    if (typeof cancelCb === 'function') {
        cancelCb();
    }
}

function proceedBatchConfirm() {
    const cb = onBatchConfirmProceedCallback;
    onBatchConfirmCancelCallback = null;
    if (typeof cb === 'function') {
        const keepOpen = cb();
        if (keepOpen === true) {
            return;
        }
    }
    closeBatchConfirmModal();
}

function triggerBatchEdit() {
    if (dtEngine.selectedIds.size === 0) {
        if (dtEngine.filtered.length === 0) {
            showBatchPromptModal({
                type: 'empty',
                title: 'Tidak Ada Data',
                message: 'Tidak ada kontainer yang tersedia untuk diedit massal pada filter saat ini.'
            });
            return;
        }
        showBatchPromptModal({
            type: 'confirm',
            title: 'Konfirmasi Edit Massal Seluruh Data',
            message: `Belum ada kontainer yang dipilih secara manual. Apakah Anda ingin memilih semua ${dtEngine.filtered.length.toLocaleString('id-ID')} kontainer customer hasil filter saat ini untuk diedit massal?`,
            count: dtEngine.filtered.length,
            unit: 'Box',
            btnText: 'Pilih Semua & Lanjutkan',
            onConfirm: function() {
                dtEngine.selectAllFiltered();
                openBatchEditModal();
            }
        });
    } else {
        openBatchEditModal();
    }
}

function openBatchEditModal() {
    if (dtEngine.selectedIds.size === 0) {
        showBatchPromptModal({
            type: 'empty',
            title: 'Pilih Kontainer',
            message: 'Silakan pilih minimal 1 kontainer untuk diedit secara massal.'
        });
        return;
    }

    const hiddenContainer = document.getElementById('batch-hidden-inputs');
    if (hiddenContainer) {
        hiddenContainer.innerHTML = '';
        dtEngine.selectedIds.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ids[]';
            input.value = id;
            hiddenContainer.appendChild(input);
        });
    }

    const badge = document.getElementById('batch-modal-count-badge');
    const footerCount = document.getElementById('batch-footer-selected-count');
    if (badge) badge.innerText = `${dtEngine.selectedIds.size} Kontainer`;
    if (footerCount) footerCount.innerText = dtEngine.selectedIds.size;

    document.getElementById('batchEditModal')?.classList.remove('d-none');
}

function closeBatchEditModal() {
    document.getElementById('batch-edit-form')?.reset();
    document.getElementById('batchEditModal')?.classList.add('d-none');
}

// Intercept form submit to prompt confirmation before updating
document.addEventListener('DOMContentLoaded', function() {
    const batchForm = document.getElementById('batch-edit-form');
    if (batchForm) {
        batchForm.addEventListener('submit', function(e) {
            if (this.dataset.confirmed === 'true') {
                return true;
            }
            e.preventDefault();
            const count = dtEngine.selectedIds.size;

            // Otomatis sembunyikan form modal batch edit agar terganti oleh modal konfirmasi
            const editModal = document.getElementById('batchEditModal');
            if (editModal) {
                editModal.classList.add('d-none');
            }

            showBatchPromptModal({
                type: 'confirm',
                title: 'Konfirmasi Simpan Perubahan Massal',
                message: `Apakah Anda yakin ingin menerapkan perubahan data ini ke seluruh ${count.toLocaleString('id-ID')} kontainer customer terpilih?`,
                count: count,
                unit: 'Box',
                btnText: 'Ya, Terapkan Sekarang',
                onConfirm: () => {
                    batchForm.dataset.confirmed = 'true';
                    const proceedBtn = document.getElementById('batch-confirm-btn-proceed');
                    const cancelBtn = document.getElementById('batch-confirm-btn-cancel');
                    if (proceedBtn) {
                        proceedBtn.disabled = true;
                        proceedBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i><span>Memproses Data...</span>';
                    }
                    if (cancelBtn) cancelBtn.classList.add('d-none');
                    batchForm.submit();
                    return true; // Pertahankan modal konfirmasi dengan state loading hingga form dikirim
                },
                onCancel: () => {
                    // Jika batal, kembalikan modal form edit tanpa mereset isian form
                    if (editModal) {
                        editModal.classList.remove('d-none');
                    }
                }
            });
        });
    }
});

// Initialize Realtime Engine on DOM Ready
document.addEventListener('DOMContentLoaded', () => {
    dtEngine.init();
});
</script>
@endsection
