<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('super_content'); ?>
<div class="bs-stack-4">

    
    <!-- 1. Header Page Title & Realtime DateTime Range Filter (2 Kolom Kiri & Kanan, Murni JavaScript) -->
    <?php
        $defaultStartDt = \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d\T00:00');
        $defaultEndDt = \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d\T23:59');
    ?>
    <div class="d-grid bs-cols-1 bs-lg-cols-2 align-items-center gap-3">
        <!-- Kolom Kiri: Judul & Deskripsi Master Kontainer -->
        <div>
            <h1 class="fs-3 fw-bold text-body">Master - Kontainer</h1>
            <p class="fs-xs text-body-secondary mt-1">Kelola data fisik kontainer, tipe kontainer, status ownership, dan lokasi depot yard.</p>
        </div>

        <!-- Kolom Kanan: Realtime DateTime Range Picker Filter (Murni JavaScript Tanpa Method GET) -->
        <div class="d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
            <div class="d-flex flex-wrap align-items-center bg-body border-secondary-subtle rounded-3 px-2 py-2 shadow-sm gap-2">
                <i id="master-cal-icon" class="fa-solid fa-calendar-days fs-xs text-indigo me-1"></i>
                <select id="master-filter-preset" class="surface-soft-indigo text-indigo fs-2xs fw-bold rounded-3 px-2 py-1 border-primary-subtle cursor-pointer" title="Preset Rentang Waktu Cepat">
                    <option value="month" selected>Bulan Ini</option>
                    <option value="today">Hari Ini</option>
                    <option value="yesterday">Kemarin</option>
                    <option value="7days">7 Hari Terakhir</option>
                    <option value="all">Semua Waktu</option>
                    <option value="custom">Rentang Kustom</option>
                </select>
                <span class="text-light d-none d-sm-inline">|</span>
                <div class="d-flex align-items-center gap-1">
                    <input type="datetime-local"
                           id="master-filter-start"
                           value="<?php echo e($defaultStartDt, false); ?>"
                           class="bg-transparent fs-xs fw-semibold text-body-secondary cursor-pointer px-1 py-1 rounded-2"
                           title="Waktu Mulai (Tanggal & Jam)">
                    <span class="fs-2xs fw-bold text-body-secondary px-1">s/d</span>
                    <input type="datetime-local"
                           id="master-filter-end"
                           value="<?php echo e($defaultEndDt, false); ?>"
                           class="bg-transparent fs-xs fw-semibold text-body-secondary cursor-pointer px-1 py-1 rounded-2"
                           title="Waktu Selesai (Tanggal & Jam)">
                </div>
            </div>
            <button type="button" 
                    id="master-filter-reset" 
                    class="d-none px-2 py-2 fs-xs fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer d-flex align-items-center gap-1" 
                    title="Reset ke Bulan Sekarang">
                <i class="fa-solid fa-rotate-left fs-2xs"></i>
                <span>Reset</span>
            </button>
        </div>
    </div>
    
    <!-- 2. Navigation / Quick Action Buttons -->
    <div class="d-flex flex-wrap align-items-center gap-2">
        <!-- Grouped Dropdown: Import & Template -->
        <div class="dropdown">
            <button
                type="button"
                id="btnImportTemplateDropdown"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                class="btn btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3 shadow-sm cursor-pointer"
            >
                <i class="fa-solid fa-file-import text-indigo"></i>
                <span>Import &amp; Template</span>
            </button>

            <ul class="dropdown-menu shadow-lg border border-secondary-subtle rounded-3 py-2" aria-labelledby="btnImportTemplateDropdown" style="min-width: 310px;">
                <li>
                    <h6 class="dropdown-header fs-2xs text-uppercase fw-bold text-body-secondary">Import Data Excel</h6>
                </li>
                <li>
                    <a href="<?php echo e(route('super.container_import_page'), false); ?>" class="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium">
                        <i class="fa-solid fa-box-archive text-warning" style="width: 18px; text-align: center;"></i>
                        <span>Import Data Container</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('super.container_import_update_page'), false); ?>" class="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium">
                        <i class="fa-solid fa-file-pen text-success" style="width: 18px; text-align: center;"></i>
                        <span>Import Update Master</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('super.container_movement_import_page'), false); ?>" class="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium">
                        <i class="fa-solid fa-right-left text-indigo" style="width: 18px; text-align: center;"></i>
                        <span>Import Data Container (Receiving &amp; Delivery)</span>
                    </a>
                </li>

                <li><hr class="dropdown-divider my-2"></li>

                <li>
                    <h6 class="dropdown-header fs-2xs text-uppercase fw-bold text-body-secondary">Unduh Template Excel</h6>
                </li>
                <li>
                    <a href="<?php echo e(route('super.container_template'), false); ?>" class="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium" title="Download Format Excel Master Kontainer">
                        <i class="fa-solid fa-download text-warning" style="width: 18px; text-align: center;"></i>
                        <span>Template Master</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('super.container_template_update'), false); ?>" class="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium" title="Download Format Excel Update Master (5 Kolom)">
                        <i class="fa-solid fa-file-arrow-down text-success" style="width: 18px; text-align: center;"></i>
                        <span>Template Update Master (5 Kolom)</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('super.container_movement_template'), false); ?>" class="dropdown-item d-flex align-items-center gap-2 py-2 fs-sm fw-medium" title="Download Format Excel 29 Kolom Receiving & Delivery">
                        <i class="fa-solid fa-file-arrow-down text-indigo" style="width: 18px; text-align: center;"></i>
                        <span>Template Rec/Del</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Export Master Excel -->
        <a href="<?php echo e(route('super.container_export'), false); ?>" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
            <i class="fa-solid fa-file-excel text-success"></i>
            <span>Export Excel</span>
        </a>
    </div>

    <!-- 2. KPI Metrics Summary Cards -->
    <?php echo $__env->make('super._container_kpi_cards', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- 3. Status Filter Quick Badges -->
    <?php
        $coll = collect($masterContainers ?? []);
        $activeCyCount = $coll->filter(fn($c) => ($c['cy'] ?? '') === 'active')->count();
        $inactiveCyCount = $coll->filter(fn($c) => ($c['cy'] ?? '') === 'inactive')->count();
        $loadedCount = $coll->filter(fn($c) => in_array($c['status'] ?? '', ['Full / Loaded', 'stuffing', 'Full', 'full', 'Muatan', 'Loaded']))->count();
        $emptyCount = $coll->filter(fn($c) => in_array($c['status'] ?? '', ['Empty', 'stripping', 'empty', 'Kosong']))->count();
        $repairCount = $coll->filter(fn($c) => in_array($c['status'] ?? '', ['Under Repair', 'repair', 'Rusak', 'Perbaikan']))->count();
    ?>
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
        <div onclick="dtEngine.filterByStatus('Aktif')" class="bg-body p-3 rounded-3 border-success-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-success">CY Aktif (Di Yard)</span>
                <span class="w-2 h-2 rounded-pill bg-success text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-4 fw-bold text-body"><?php echo e($activeCyCount, false); ?></span>
                <span class="fs-xs text-body-secondary">Unit</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByStatus('Tidak Aktif')" class="bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary">CY Tidak Aktif (Out)</span>
                <span class="w-2 h-2 rounded-pill bg-secondary"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-4 fw-bold text-body"><?php echo e($inactiveCyCount, false); ?></span>
                <span class="fs-xs text-body-secondary">Unit</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByStatus('Full / Loaded')" class="bg-body p-3 rounded-3 border-info-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-primary">Full / Loaded (Muatan)</span>
                <span class="w-2 h-2 rounded-pill bg-primary text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-4 fw-bold text-body"><?php echo e($loadedCount, false); ?></span>
                <span class="fs-xs text-body-secondary">Unit</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByStatus('Empty')" class="bg-body p-3 rounded-3 border-secondary-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-body-secondary">Empty (Kosong)</span>
                <span class="w-2 h-2 rounded-pill bg-secondary"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-4 fw-bold text-body"><?php echo e($emptyCount, false); ?></span>
                <span class="fs-xs text-body-secondary">Unit</span>
            </div>
        </div>
        <div onclick="dtEngine.filterByStatus('Under Repair')" class="bg-body p-3 rounded-3 border-danger-subtle shadow-sm cursor-pointer group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-danger">Under Repair (Perbaikan)</span>
                <span class="w-2 h-2 rounded-pill bg-danger text-white"></span>
            </div>
            <div class="mt-2 d-flex align-items-baseline gap-2">
                <span class="fs-4 fw-bold text-body"><?php echo e($repairCount, false); ?></span>
                <span class="fs-xs text-body-secondary">Unit</span>
            </div>
        </div>
    </div>

    <!-- 4. Main Data Table Card Container -->
    <div id="main-datatable-card" class="bg-body rounded-3 border-secondary-subtle shadow-sm overflow-hidden scroll-mt-6">
        
        <!-- Tab Bar / Card Header: Realtime Tabs & Header Actions -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body">
            <div class="d-flex align-items-center gap-2 gap-sm-4 -mb-px">
                <button type="button" 
                        id="tab-btn-all" 
                        onclick="switchContainerTab('all')" 
                        class="pb-3 px-2 border-b-2 border-warning-subtle fw-bold fs-sm text-warning d-flex align-items-center gap-2 cursor-pointer">
                    <span>Semua Kontainer</span>
                    <span id="dt-tab-badge-all" class="px-2 py-1 fs-xs rounded-pill surface-soft-amber text-warning fw-semibold font-monospace">
                        <?php echo e(count($masterContainers ?? []), false); ?>

                    </span>
                </button>
                <button type="button" 
                        id="tab-btn-active" 
                        onclick="switchContainerTab('active')" 
                        class="pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer">
                    <span class="d-flex align-items-center gap-2">
                        <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                        Stok Aktif Yard
                    </span>
                    <span id="dt-tab-badge-active" class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-semibold font-monospace">
                        <?php echo e($activeCyCount, false); ?>

                    </span>
                </button>
                <button type="button" 
                        id="tab-btn-inactive" 
                        onclick="switchContainerTab('inactive')" 
                        class="pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer">
                    <span>Delivery (Out)</span>
                    <span id="dt-tab-badge-inactive" class="px-2 py-1 fs-xs rounded-pill bg-body-tertiary text-body-secondary fw-semibold font-monospace">
                        <?php echo e($inactiveCyCount, false); ?>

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

        <!-- Search & Advanced Filter Toolbar -->
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle">
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                
                <!-- Search Input with Magnifier Icon -->
                <div class="bs-lg-col-span-2 position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="dt-search-input" 
                           oninput="dtEngine.onSearchInput(this.value)"
                           placeholder="Cari No Kontainer..." 
                           class="w-100 ps-3 pe-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400 shadow-sm">
                    <button type="button" 
                            id="dt-search-clear" 
                            onclick="dtEngine.clearSearch()" 
                            class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                        <i class="fa-solid fa-circle-xmark fs-xs"></i>
                    </button>
                </div>

                <!-- Filter Customer -->
                <div>
                    <select id="dt-filter-ownership" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Customer</option>
                        <?php
                            $distinctOwnerships = collect($masterContainers ?? [])->pluck('ownership')->unique()->filter()->values()->all();
                        ?>
                        <?php $__currentLoopData = $distinctOwnerships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $own): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($own, false); ?>"><?php echo e($own, false); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Filter Kode Tipe / Ukuran (container_size) -->
                <div>
                    <select id="dt-filter-type" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Tipe</option>
                        <?php
                            $filterSizes = $containerSizes ?? \App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        ?>
                        <?php $__currentLoopData = $filterSizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sz->code, false); ?>"><?php echo e($sz->code, false); ?> - <?php echo e($sz->name, false); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Filter Kategori Kontainer (container_category_id) -->
                <div>
                    <select id="dt-filter-category" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Kategori</option>
                        <?php
                            $filterCategories = $categories ?? \App\Models\ContainerCategory::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        ?>
                        <?php $__currentLoopData = $filterCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->container_category_id ?? $cat->id, false); ?>"><?php echo e($cat->name, false); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Filter Grade Kontainer & Reset Action -->
                <div class="d-flex align-items-center gap-2">
                    <select id="dt-filter-grade" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Grade</option>
                        <?php
                            $filterGrades = $grades ?? \App\Models\ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        ?>
                        <?php $__currentLoopData = $filterGrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($gr->container_grade_id ?? $gr->id, false); ?>"><?php echo e($gr->container_grade_name ?? $gr->name, false); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

        <!-- Table Responsive Container -->
        <div class="overflow-x-auto min-h-[320px] position-relative">
            <table class="w-100 text-start border-collapse min-w-[1050px]">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary user-select-none">
                        <th scope="col" class="py-3 ps-3 pe-2 w-10 text-center">
                            <input type="checkbox" id="dt-select-all" onchange="dtEngine.toggleSelectAll(this.checked)" class="border w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer" title="Pilih Semua di Halaman Ini">
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('container_number')" class="py-3 ps-2 pe-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>No Kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="container_number">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('type_code')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Kode Tipe kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="type_code">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('ownership')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Customer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="ownership">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('ownership_name')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Ownership</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="ownership_name">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('nilai')" class="px-3 py-3 text-center cursor-pointer group">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span>Grade</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="nilai">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('kepemilikan')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Kepemilikan</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="kepemilikan">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" onclick="dtEngine.sortBy('status')" class="px-3 py-3 text-start cursor-pointer group">
                            <div class="d-flex align-items-center gap-2">
                                <span>Status Kontainer</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="status">
                                    <i class="fa-solid fa-sort fs-2xs"></i>
                                </span>
                            </div>
                        </th>
                        <th scope="col" class="py-3 ps-3 pe-3 text-end w-24">
                            <span>Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody id="dt-tbody" class="bs-divide-y bg-body fs-sm text-body-secondary fw-normal">
                    
                </tbody>
            </table>
        </div>

        <!-- Table Footer: Pagination & Page Size Control (Identical to Screenshot) -->
        <div class="px-3 py-3 border-top border-secondary-subtle bg-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
            
            <!-- Left Info: Menampilkan X sampai Y dari Z jumlah data -->
            <div id="dt-info-text" class="text-body-secondary fw-medium">
                Menampilkan <strong id="dt-info-start" class="text-body">1</strong> sampai <strong id="dt-info-end" class="text-body">10</strong> dari <strong id="dt-info-total" class="text-body">0</strong> jumlah data
            </div>

            <!-- Right Controls: Pagination Buttons & Per Page Selector -->
            <div class="d-flex flex-wrap align-items-center gap-3">
                
                <!-- Pagination Buttons Container -->
                <div id="dt-pagination" class="d-flex align-items-center gap-1">
                    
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

<!-- ========================================================================= -->
<!-- ========================================================================= -->
<!-- 1. MODAL IMPORT DATA CONTAINER (MASTER) -->
<!-- ========================================================================= -->
<div id="importMasterModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeImportMasterModal()">
    <div class="position-relative bg-body rounded-4 max-w-lg w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        <!-- Modal Header -->
        <div class="px-3 py-3 bg-gradient-amber text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20 shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-boxes-stacked fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold fs-6 lh-sm">Import Master Container</h3>
                    <p class="fs-xs text-orange-100/90 mt-1">Unggah master data fisik kontainer & posisi yard ke database</p>
                </div>
            </div>
            <button type="button" onclick="closeImportMasterModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?php echo e(route('super.container_import'), false); ?>" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(85vh-5rem)]">
            <?php echo csrf_field(); ?>
            
            <!-- Info Sinkronisasi Customer Otomatis -->
            <div class="d-flex align-items-start gap-2 p-3 rounded-3 surface-soft-amber border-warning-subtle fs-xs text-warning">
                <i class="fa-solid fa-building-user text-warning fs-sm mt-1 flex-shrink-0"></i>
                <div>
                    <span class="fw-semibold text-warning">Data Customer Otomatis:</span>
                    <p class="fs-2xs text-orange-800/90 mt-1">Customer & shipping line langsung dideteksi dari kolom file Excel dan diselaraskan secara akurat dengan tabel Customer di database.</p>
                </div>
            </div>

            <!-- Mode Duplikasi Data: Sesuai Data Real vs Filter Double -->
            <div>
                <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                    Filter Data Duplikat / Mode Import <span class="text-danger">*</span>
                </label>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="duplicate_handling" value="real_data" checked class="visually-hidden">
                        <div class="p-3 rounded-3 border border-2 border-secondary-subtle fs-xs h-100 d-flex flex-column justify-content-between shadow-sm">
                            <div class="d-flex align-items-center gap-2 fw-bold text-body mb-1">
                                <i class="fa-solid fa-file-lines text-warning"></i>
                                <span>Sesuai Data Real Excel</span>
                            </div>
                            <p class="fs-2xs text-body-secondary lh-sm">
                                Impor seluruh baris apa adanya (izinkan update berulang / multi-record riil).
                            </p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="duplicate_handling" value="filter_double" class="visually-hidden">
                        <div class="p-3 rounded-3 border border-2 border-secondary-subtle fs-xs h-100 d-flex flex-column justify-content-between shadow-sm">
                            <div class="d-flex align-items-center gap-2 fw-bold text-body mb-1">
                                <i class="fa-solid fa-filter text-indigo"></i>
                                <span>Filter Data Double</span>
                            </div>
                            <p class="fs-2xs text-body-secondary lh-sm">
                                Saring & lewati kontainer duplikat (hanya simpan data unik tanpa nomor ganda).
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- File Input Area -->
            <div>
                <label for="excel-file-master-input" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                    Pilih File Excel / CSV Master <span class="text-danger">*</span>
                </label>
                <div class="border border-2 border-dashed border-secondary-subtle rounded-3 p-3 text-center bg-body-tertiary cursor-pointer" onclick="document.getElementById('excel-file-master-input').click()">
                    <input type="file" name="file" id="excel-file-master-input" accept=".xlsx,.xls,.csv" required class="d-none" onchange="handleFileSelectMaster(this)">
                    <div class="w-11 h-11 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center mx-auto mb-2 shadow-sm">
                        <i class="fa-solid fa-cloud-arrow-up fs-4"></i>
                    </div>
                    <div id="file-label-text-master" class="fs-sm fw-semibold text-body">
                        Klik untuk memilih file Excel atau seret file ke sini
                    </div>
                    <p class="fs-xs text-body-secondary mt-1">Mendukung format: .xlsx, .xls, .csv (Maks. 10 MB)</p>
                </div>
            </div>

            <!-- Ketentuan Import Notice -->
            <div class="bg-body-tertiary border-secondary-subtle rounded-3 p-3 bs-stack-2 fs-xs text-body-secondary">
                <div class="d-flex align-items-center gap-2 fw-bold text-body fs-xs">
                    <i class="fa-solid fa-circle-check text-warning"></i>
                    <span>Ketentuan Import Master:</span>
                </div>
                <ul class="bs-stack-1 text-body-secondary fs-2xs ps-1">
                    <li><strong>Mode Duplikat:</strong> Pilih apakah seluruh baris diimpor sesuai data real di Excel atau disaring dengan Filter Data Double.</li>
                    <li><strong>Grade Kontainer:</strong> Otomatis menyesuaikan data master container (container_detail) jika dikosongkan.</li>
                    <li><strong>Kolom Fleksibel:</strong> No Seal, RO, DO, Vessel, Nopol, Blok, Row, dan Tier bisa kosong jika belum ada.</li>
                    <li><strong>Staff:</strong> Default terisi nama CSS jika kolom staff di Excel dikosongkan.</li>
                </ul>
            </div>

            <!-- Modal Footer -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-3">
                <a href="<?php echo e(route('super.container_template'), false); ?>" class="d-inline-flex align-items-center gap-2 fs-xs fw-semibold text-warning cursor-pointer">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Template Master</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeImportMasterModal()" class="px-3 py-2 bg-body-tertiary text-body-secondary fs-xs fw-bold rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold btn-amber text-white rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-file-import"></i>
                        <span>Mulai Import Master</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 1B. MODAL IMPORT UPDATE MASTER CONTAINER (5 KOLOM & SINKRON CONTAINER_ID) -->
<!-- ========================================================================= -->
<div id="importUpdateMasterModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeImportUpdateMasterModal()">
    <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="px-3 py-3 text-white d-flex align-items-center justify-content-between flex-shrink-0" style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.18);">
                    <i class="fa-solid fa-file-pen fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold fs-6 lh-sm mb-0">Import Update Master Container</h3>
                    <p class="fs-2xs mb-0 opacity-75">Update data master &amp; sinkronkan otomatis seluruh tabel terkait (container_id)</p>
                </div>
            </div>
            <button type="button" onclick="closeImportUpdateMasterModal()" class="btn btn-sm btn-link text-white p-2 rounded-3 cursor-pointer text-decoration-none" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="<?php echo e(route('super.container_import_update'), false); ?>" method="POST" enctype="multipart/form-data" class="p-3 p-sm-4 bs-stack-3">
            <?php echo csrf_field(); ?>

            <!-- Format Kolom Excel (Sesuai Gambar) -->
            <div class="rounded-3 border border-secondary-subtle bg-body-tertiary p-3">
                <div class="fs-xs fw-bold text-body mb-2">
                    <i class="fa-solid fa-table-columns text-success me-1"></i>
                    Format 5 Kolom Excel Update Master:
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-2 fs-2xs bg-body">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-semibold text-nowrap">No Kontainer</th>
                                <th class="fw-semibold text-nowrap">Kode Tipe Kontainer</th>
                                <th class="fw-semibold text-nowrap">Ownership</th>
                                <th class="fw-semibold text-nowrap">Nilai</th>
                                <th class="fw-semibold text-nowrap">Kepemilikan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-body-secondary">
                                <td class="font-monospace">ICCU1234567</td>
                                <td>20_GP</td>
                                <td>ICONLINE</td>
                                <td>Grade A Biasa</td>
                                <td>ICON</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="fs-2xs text-body-secondary mb-0">
                    Mencocokkan berdasarkan <strong>No Kontainer</strong>, lalu otomatis memperbarui <code>container</code>, <code>container_detail</code> (Size, Ownership, Grade/Nilai, Kategori/Kepemilikan), serta menyinkronkan <code>customer_id</code> pada transaksi <code>container_lolo</code> yang terkoneksi dengan <code>container_id</code>.
                </p>
            </div>

            <!-- File Dropzone -->
            <div>
                <label class="form-label fs-xs fw-bold text-body mb-1">
                    Pilih File Excel (.xlsx, .xls, .csv) <span class="text-danger">*</span>
                </label>
                <div class="border border-2 border-dashed border-secondary-subtle rounded-3 p-3 text-center bg-body-tertiary position-relative">
                    <input
                        type="file"
                        name="file"
                        id="input-file-update-master"
                        accept=".xlsx,.xls,.csv"
                        required
                        onchange="handleFileSelectUpdateMaster(this)"
                        class="position-absolute inset-0 w-100 h-100 opacity-0 cursor-pointer"
                    >
                    <i class="fa-solid fa-cloud-arrow-up fs-3 text-success mb-2 d-block"></i>
                    <div id="file-label-text-update-master" class="fs-xs fw-semibold text-body">
                        Klik atau tarik file Excel ke sini
                    </div>
                    <div class="fs-2xs text-body-secondary mt-1">Maksimal 10 MB • Format: .xlsx, .xls, .csv</div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top border-secondary-subtle">
                <a href="<?php echo e(route('super.container_template_update'), false); ?>" class="d-inline-flex align-items-center gap-2 fs-xs fw-semibold text-success text-decoration-none cursor-pointer">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Template Update (5 Kolom)</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeImportUpdateMasterModal()" class="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary fs-xs fw-bold rounded-3 px-3 py-2 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-sm btn-success text-white fs-xs fw-bold rounded-3 px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                        <span>Upload &amp; Cek Preview</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 2. MODAL IMPORT DATA CONTAINER (RECEIVING & DELIVERY) -->
<!-- ========================================================================= -->
<div id="importMovementModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeImportMovementModal()">
    <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        <!-- Modal Header -->
        <div class="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20 shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-right-left fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold fs-6 lh-sm">Import Transaksi Kontainer (Receiving & Delivery)</h3>
                    <p class="fs-xs text-indigo-100/90 mt-1">Dilengkapi Pre-Checking Otomatis Receiving vs Delivery & Akurasi Prefix</p>
                </div>
            </div>
            <button type="button" onclick="closeImportMovementModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="importMovementForm" action="<?php echo e(route('super.container_movement_import'), false); ?>" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(88vh-5rem)]">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="default_movement" value="auto">
            
            <!-- Info Sinkronisasi Customer Otomatis -->
            <div class="d-flex align-items-start gap-2 p-3 rounded-3 surface-soft-indigo border-primary-subtle fs-xs text-indigo">
                <i class="fa-solid fa-shield-halved text-indigo fs-sm mt-1 flex-shrink-0"></i>
                <div>
                    <span class="fw-semibold text-indigo">Sistem Pre-Checking Batch Aktif:</span>
                    <p class="fs-2xs text-indigo-800/90 mt-1">Sebelum data diimpor, sistem otomatis memeriksa apakah ada <strong>Delivery tanpa Receiving</strong>, <strong>Receiving setelah tanggal Delivery</strong>, serta <strong>ketidakakuratan / perbedaan Prefix Kontainer</strong> antara Receiving dan Delivery.</p>
                </div>
            </div>

            <!-- Mode Duplikasi Data: Sesuai Data Real vs Filter Double -->
            <div>
                <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                    Filter Data Duplikat / Mode Import <span class="text-danger">*</span>
                </label>
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="duplicate_handling" value="real_data" checked class="visually-hidden" onchange="if(document.getElementById('excel-file-movement-input').files.length) runMovementBatchPreCheck()">
                        <div class="p-3 rounded-3 border border-2 border-secondary-subtle fs-xs h-100 d-flex flex-column justify-content-between shadow-sm">
                            <div class="d-flex align-items-center gap-2 fw-bold text-body mb-1">
                                <i class="fa-solid fa-file-lines text-indigo"></i>
                                <span>Sesuai Data Real Excel</span>
                            </div>
                            <p class="fs-2xs text-body-secondary lh-sm">
                                Impor seluruh baris apa adanya (izinkan transaksi ganda / multi-siklus re-entry).
                            </p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="duplicate_handling" value="filter_double" class="visually-hidden" onchange="if(document.getElementById('excel-file-movement-input').files.length) runMovementBatchPreCheck()">
                        <div class="p-3 rounded-3 border border-2 border-secondary-subtle fs-xs h-100 d-flex flex-column justify-content-between shadow-sm">
                            <div class="d-flex align-items-center gap-2 fw-bold text-body mb-1">
                                <i class="fa-solid fa-filter text-primary"></i>
                                <span>Filter Data Double</span>
                            </div>
                            <p class="fs-2xs text-body-secondary lh-sm">
                                Saring & lewati kontainer duplikat (hanya simpan data unik tanpa nomor ganda).
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- File Input Area -->
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label for="excel-file-movement-input" class="d-block fs-xs fw-bold text-uppercase text-body-secondary">
                        Pilih File Excel / CSV Transaksi <span class="text-danger">*</span>
                    </label>
                    <button type="button" id="btn_recheck_mov" onclick="runMovementBatchPreCheck()" class="d-none d-inline-flex align-items-center gap-1 fs-2xs fw-bold text-indigo cursor-pointer">
                        <i class="fa-solid fa-rotate"></i>
                        <span>Cek Ulang File</span>
                    </button>
                </div>
                <div class="border border-2 border-dashed border-secondary-subtle rounded-3 p-3 text-center bg-body-tertiary cursor-pointer" onclick="document.getElementById('excel-file-movement-input').click()">
                    <input type="file" name="file" id="excel-file-movement-input" accept=".xlsx,.xls,.csv" required class="d-none" onchange="handleFileSelectMovement(this)">
                    <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mx-auto mb-2 shadow-sm">
                        <i class="fa-solid fa-cloud-arrow-up fs-5"></i>
                    </div>
                    <div id="file-label-text-movement" class="fs-sm fw-semibold text-body">
                        Klik untuk memilih file Excel atau seret file ke sini
                    </div>
                    <p class="fs-xs text-body-secondary mt-1">Mendukung file Receiving, Delivery, maupun campuran keduanya (Otomatis dicek)</p>
                </div>
            </div>

            <!-- PANEL HASIL PRE-CHECKING BATCH EXCEL MOVEMENT -->
            <div id="mov_precheck_panel" class="d-none rounded-3 border-secondary-subtle bg-body overflow-hidden shadow-sm">
                <!-- Loading State -->
                <div id="mov_precheck_loading" class="d-none p-3 text-center bs-stack-2 surface-soft-indigo">
                    <div class="d-inline-flex align-items-center justify-content-center w-9 h-9 rounded-pill surface-soft-indigo text-indigo">
                        <i class="fa-solid fa-spinner fa-spin fs-6"></i>
                    </div>
                    <p class="fs-xs fw-bold text-indigo">Sedang Memeriksa Akurasi Data Batch Excel Receiving & Delivery...</p>
                    <p class="fs-2xs text-indigo">Mengecek apakah ada Delivery tanpa Receiving, Tanggal Receiving > Delivery, dan akurasi prefix kontainer.</p>
                </div>

                <!-- Content State -->
                <div id="mov_precheck_result" class="d-none p-3 bs-stack-3">
                    <div id="mov_precheck_banner" class="p-3 rounded-3 border fs-xs d-flex align-items-start gap-2"></div>

                    <!-- KPI Ringkasan Checking -->
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-2 text-center">
                        <div class="p-2 rounded-3 bg-body-tertiary border-secondary-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Baris</div>
                            <div id="mov_chk_total" class="fs-sm fw-bold text-body mt-1">0</div>
                        </div>
                        <div class="p-2 rounded-3 surface-soft-emerald border-success-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-success">Lolos / Valid</div>
                            <div id="mov_chk_valid" class="fs-sm fw-bold text-success mt-1">0</div>
                        </div>
                        <div class="p-2 rounded-3 surface-soft-rose border-danger-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-danger">Del Tanpa Rec</div>
                            <div id="mov_chk_no_rec" class="fs-sm fw-bold text-danger mt-1">0</div>
                        </div>
                        <div class="p-2 rounded-3 surface-soft-amber border-warning-subtle">
                            <div class="fs-2xs fw-bold text-uppercase text-warning">Tgl / Prefix Salah</div>
                            <div id="mov_chk_prefix_date" class="fs-sm fw-bold text-warning mt-1">0</div>
                        </div>
                    </div>

                    <!-- Tabel Detail Anomali -->
                    <div id="mov_precheck_issues_wrap" class="d-none bs-stack-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fs-2xs fw-bold text-uppercase text-danger">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i>Daftar Baris Bermasalah yang Ditemukan:
                            </span>
                            <span id="mov_chk_issue_badge" class="px-2 py-1 fs-2xs fw-bold rounded-pill surface-soft-rose text-danger"></span>
                        </div>
                        <div class="max-h-44 overflow-y-auto border-danger-subtle rounded-3 bs-divide-y bg-body">
                            <table class="w-100 text-start border-collapse fs-2xs">
                                <thead class="surface-soft-rose text-danger sticky-top top-0 fw-bold">
                                    <tr>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">Baris</th>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">No. Kontainer</th>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">Tipe & Waktu</th>
                                        <th class="py-2 px-2 border-bottom border-danger-subtle">Detail Masalah</th>
                                    </tr>
                                </thead>
                                <tbody id="mov_precheck_issues_tbody" class="bs-divide-y text-body-secondary"></tbody>
                            </table>
                        </div>

                        <!-- Opsi Penanganan Saat Ada Baris Bermasalah -->
                        <div id="mov_validation_mode_box" class="p-3 rounded-3 surface-soft-amber border-warning-subtle bs-stack-2">
                            <div class="fs-xs fw-bold text-warning">Tindakan terhadap baris tidak akurat:</div>
                            <label class="d-flex align-items-start gap-2 cursor-pointer fs-xs text-warning">
                                <input type="radio" name="validation_mode" value="reject_all" checked class="mt-1 text-danger" onchange="updateMovSubmitBtnState()">
                                <span><strong>Batalkan Import (Disarankan):</strong> Jangan simpan ke database sebelum file Excel diperbaiki.</span>
                            </label>
                            <label id="mov_skip_invalid_label" class="d-flex align-items-start gap-2 cursor-pointer fs-xs text-warning">
                                <input type="radio" name="validation_mode" value="skip_invalid" class="mt-1 text-indigo" onchange="updateMovSubmitBtnState()">
                                <span><strong>Lewati Baris Bermasalah:</strong> Hanya impor <strong id="mov_skip_valid_count">0</strong> baris yang valid & tolak baris yang bermasalah.</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ketentuan Import Notice -->
            <div class="bg-body-tertiary border-secondary-subtle rounded-3 p-3 bs-stack-2 fs-xs text-body-secondary">
                <div class="d-flex align-items-center gap-2 fw-bold text-body fs-xs">
                    <i class="fa-solid fa-circle-check text-indigo"></i>
                    <span>Ketentuan Checking & Import Receiving & Delivery:</span>
                </div>
                <ul class="bs-stack-1 text-body-secondary fs-2xs ps-1">
                    <li><strong>Proteksi Delivery Tanpa Receiving:</strong> Baris Delivery wajib memiliki data Receiving di file Excel ini atau di Database.</li>
                    <li><strong>Proteksi Urutan Waktu:</strong> Tanggal/jam Receiving tidak boleh lebih baru (setelah) tanggal/jam Delivery.</li>
                    <li><strong>Akurasi Prefix & Seri:</strong> Prefix 4 huruf kontainer pada Receiving dan Delivery harus sama persis dan akurat.</li>
                </ul>
            </div>

            <!-- Modal Footer -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-3">
                <a href="<?php echo e(route('super.container_movement_template'), false); ?>" class="d-inline-flex align-items-center gap-2 fs-xs fw-semibold text-indigo cursor-pointer">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Template Transaksi</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="closeImportMovementModal()" class="px-3 py-2 bg-body-tertiary text-body-secondary fs-xs fw-bold rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="btn_submit_mov_import" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                        <span id="btn_submit_mov_text">Lanjut Pengecekan Batch</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FLOATING BATCH ACTION BAR -->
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
<!-- MODAL BATCH EDIT KONTAINER & DETAIL -->
<!-- ========================================================================= -->
<div id="batchEditModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeBatchEditModal()">
    <div class="position-relative bg-body rounded-4 max-w-2xl w-100 shadow-lg border-secondary-subtle overflow-hidden d-flex flex-column my-auto animate-in fade-in zoom-in-95">
        <!-- Modal Header -->
        <div class="px-3 py-3 bg-gradient-amber text-white d-flex align-items-center justify-content-between flex-shrink-0">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20 shadow-sm flex-shrink-0">
                    <i class="fa-solid fa-pen-to-square fs-5"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fw-bold fs-6 lh-sm">Edit Batch Kontainer</h3>
                        <span id="batch-modal-count-badge" class="px-2 py-1 rounded-pill bg-body text-white font-monospace fs-xs fw-semibold">0 Kontainer</span>
                    </div>
                    <p class="fs-xs text-orange-100/90 mt-1">Perbarui data kontainer & container_detail secara massal</p>
                </div>
            </div>
            <button type="button" onclick="closeBatchEditModal()" class="text-white p-2 rounded-3 cursor-pointer" title="Tutup Modal">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <!-- Modal Body & Form -->
        <form action="<?php echo e(route('super.container_batch_update'), false); ?>" method="POST" id="batch-edit-form" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(85vh-5rem)]">
            <?php echo csrf_field(); ?>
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
                <!-- Customer -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Customer
                    </label>
                    <select name="customer_id" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah (Tetap Pertahankan Asli) --</option>
                        <?php $__currentLoopData = $customersData ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cust['id'] ?? $cust['customer_id'], false); ?>">
                                <?php echo e($cust['name'], false); ?> (<?php echo e($cust['short_name'] ?? $cust['code'] ?? 'CS', false); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="fs-2xs text-body-secondary mt-1">Mengubah customer akan otomatis memperbarui ownership dan kepemilikan sesuai nama singkat customer.</p>
                </div>

                <!-- Ownership Kontainer (container_ownership) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Ownership Kontainer
                    </label>
                    <select name="ownership_name" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <option value="RENT">RENT (Sewa)</option>
                        <option value="CUSTOMER">CUSTOMER (Milik Pelanggan)</option>
                        <option value="ICON sendiri">ICON sendiri (Milik ICON)</option>
                    </select>
                    <p class="fs-2xs text-body-secondary mt-1">Terkoneksi ke tabel <code class="text-primary font-monospace fs-2xs">container_ownership</code> melalui <code class="text-primary font-monospace fs-2xs">container_detail.container_ownership_id</code>.</p>
                </div>

                <!-- Kategori / Kepemilikan (container_categories) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Kategori / Kepemilikan
                    </label>
                    <select name="container_category_id" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <?php
                            $modalCategories = !empty($categories) && count($categories) > 0
                                ? $categories
                                : \App\Models\ContainerCategory::where('is_active', true)->orderBy('sort_order', 'asc')->get();
                        ?>
                        <?php $__currentLoopData = $modalCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->container_category_id ?? $cat->id, false); ?>">
                                <?php echo e($cat->name, false); ?><?php if(!empty($cat->code)): ?> (<?php echo e($cat->code, false); ?>)<?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="fs-2xs text-body-secondary mt-1">Terkoneksi ke tabel <code class="text-primary font-monospace fs-2xs">container_categories</code> melalui <code class="text-primary font-monospace fs-2xs">container_detail.container_category_id</code>.</p>
                </div>

                <!-- Ukuran (Size) -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">
                        Ukuran / Tipe ISO
                    </label>
                    <select name="size" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body shadow-sm">
                        <option value="keep">-- Jangan Ubah --</option>
                        <?php
                            $modalSizes = !empty($sizes) && count($sizes) > 0 ? $sizes : (!empty($containerSizes) && count($containerSizes) > 0 ? $containerSizes : (\App\Models\ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get()));
                        ?>
                        <?php if(!empty($modalSizes) && count($modalSizes) > 0): ?>
                            <?php $__currentLoopData = $modalSizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sz->code, false); ?>"><?php echo e($sz->code, false); ?> - <?php echo e($sz->name, false); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <option value="20_GP">20_GP - 20ft General Purpose</option>
                            <option value="40_GP">40_GP - 40ft General Purpose</option>
                            <option value="40_HC">40_HC - 40ft High Cube</option>
                            <option value="45_HC">45_HC - 45ft High Cube</option>
                        <?php endif; ?>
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
                        <?php if(!empty($grades) && count($grades) > 0): ?>
                            <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($grd->container_grade_name ?? $grd->name, false); ?>"><?php echo e($grd->container_grade_name ?? $grd->name, false); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <option value="Grade A Premium">Grade A Premium</option>
                            <option value="Grade A Biasa">Grade A Biasa</option>
                            <option value="Grade B">Grade B</option>
                            <option value="Grade C">Grade C</option>
                        <?php endif; ?>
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

<!-- ========================================================================= -->
<!-- MODAL DELETE KONTAINER -->
<!-- ========================================================================= -->
<div id="delete-container-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="delete-modal-panel" class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border-secondary-subtle">
        <div class="w-12 h-12 rounded-3 surface-soft-rose border-danger-subtle d-flex align-items-center justify-content-center text-danger fs-4 mx-auto mb-3">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="fs-5 fw-bold text-body text-center">Hapus Data Kontainer?</h3>
        <p class="fs-xs text-body-secondary text-center mt-1">Data kontainer ini akan dihapus dari tabel master database Depo.</p>

        <div class="mt-3 p-3 bg-body-tertiary rounded-3 border-secondary-subtle bs-stack-2 fs-xs text-body-secondary">
            <div class="d-flex justify-content-between">
                <span class="text-body-secondary">Nomor Kontainer:</span>
                <strong id="del-modal-container" class="font-monospace text-body">-</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-body-secondary">Customer:</span>
                <span id="del-modal-customer" class="fw-semibold text-body">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-body-secondary">Ukuran / Posisi:</span>
                <span id="del-modal-info" class="fw-semibold text-warning">-</span>
            </div>
        </div>

        <div class="mt-3 d-flex align-items-center justify-content-end gap-3">
            <button type="button" onclick="closeDeleteModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                Batal
            </button>
            <form id="delete-container-form" method="POST" action="" class="d-inline-block">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-trash-can fs-xs"></i>
                    <span>Ya, Hapus Data</span>
                </button>
            </form>
        </div>
</div>

<!-- Realtime Toast Notification Component -->
<div id="toast-notification" class="position-fixed bottom-5 right-5 z-50 d-flex align-items-center gap-3 bg-dark text-white px-3 py-3 rounded-3 shadow-lg border-secondary-subtle opacity-0 pe-none">
    <div id="toast-icon" class="w-8 h-8 rounded-3 btn-indigo text-indigo d-flex align-items-center justify-content-center flex-shrink-0">
        <i class="fa-solid fa-check"></i>
    </div>
    <div>
        <h4 id="toast-title" class="fs-sm fw-bold text-white">Berhasil!</h4>
        <p id="toast-message" class="fs-xs text-light">Data telah berhasil diperbarui.</p>
    </div>
</div>


<script>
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

    const rawMasterData = <?php echo json_encode($masterContainers ?? [], 15, 512) ?>;
    const rawMasterReceivingData = <?php echo json_encode($receivingRecords ?? [], 15, 512) ?>;
    const rawMasterDeliveryData = <?php echo json_encode($deliveryRecords ?? [], 15, 512) ?>;

    // Lazy helper to build grade badge HTML only for visible rows
    function buildGradeBadgeHtml(item) {
        const containerGradeName = item.container_grade_name || 'Grade A Biasa';
        if (!containerGradeName || containerGradeName === '-') {
            return `<span class="text-body-secondary fw-normal">-</span>`;
        }
        const gradeBadgeColor = item.grade_badge_color || '';
        const lower = containerGradeName.toLowerCase();
        let gradeBadgeClass = 'border surface-soft-cyan text-primary border-info-subtle';
        if (gradeBadgeColor === 'emerald' || lower.includes('premium')) {
            gradeBadgeClass = 'border surface-soft-emerald text-success border-success-subtle';
        } else if (gradeBadgeColor === 'amber' || lower.includes('grade b')) {
            gradeBadgeClass = 'border surface-soft-amber text-warning border-warning-subtle';
        } else if (gradeBadgeColor === 'rose' || lower.includes('grade c')) {
            gradeBadgeClass = 'border surface-soft-rose text-danger border-danger-subtle';
        }
        return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border ${gradeBadgeClass}">${safeEscapeHtml(containerGradeName)}</span>`;
    }

    // Normalisasi ringan untuk Realtime Engine (tanpa generate HTML untuk ribuan baris sekaligus)
    const normalizedData = rawMasterData.map((item, idx) => {
        const rawSize = (item.size || '20_GP').trim();
        const sizeId = item.container_size_id || item.size_id || null;
        let typeCode = item.type_code ? String(item.type_code).trim() : '';
        if (!typeCode) {
            if (rawSize.includes('45')) typeCode = '45_HC';
            else if (rawSize.includes('40') && (rawSize.includes('HC') || rawSize.includes('High') || rawSize.includes('HIGH'))) typeCode = '40_HC';
            else if (rawSize.includes('40')) typeCode = '40_GP';
            else if (rawSize.includes('21')) typeCode = '21_GP';
            else if (rawSize.includes('RF') || rawSize.includes('REEFER')) typeCode = '20_RF';
            else typeCode = '20_GP';
        }

        const rawCustomer = (item.customer || '-').trim();
        let ownership = (item.customer_short_name || item.customer || item.ownership || '-').trim();
        if (ownership === '-' && item.ownership && item.ownership !== '-') {
            ownership = item.ownership;
        }

        let kepemilikan = (item.category_name || item.kepemilikan || '').trim();
        if (!kepemilikan || kepemilikan === '-') {
            kepemilikan = ownership === 'RENT' ? 'Free Use' : 'ICON';
        }

        const containerGradeName = (item.container_grade_name || item.grade_name || item.grade || 'Grade A Biasa').trim();
        const gradeBadgeColor = (item.badge_color || item.grade_badge_color || '').toLowerCase();
        const rawBlok = (item.blok || item.block || '').trim();
        const block = (rawBlok === '-') ? '' : rawBlok;
        const durationDisplay = item.dwell_days || item.duration || '0 hari';
        const dwellDaysNum = typeof item.dwell_days_num !== 'undefined' && item.dwell_days_num !== null
            ? parseInt(item.dwell_days_num, 10)
            : (parseInt(String(durationDisplay).replace(/\D+/g, ''), 10) || 0);
        const keyId = item.hash_id || item.encrypted_id || item.id || (idx + 1);

        return {
            id: item.id || (idx + 1),
            container_number: item.container_number || '-',
            seal: item.seal || '-',
            type_code: typeCode,
            size: rawSize,
            size_id: sizeId,
            container_size_id: sizeId,
            ownership: ownership,
            customer: rawCustomer,
            customer_short_name: item.customer_short_name || '',
            nilai: containerGradeName,
            container_grade_id: (item.container_grade_id !== null && item.container_grade_id !== undefined) ? String(item.container_grade_id).trim() : '',
            container_grade_name: containerGradeName,
            grade_code: item.grade_code ? String(item.grade_code).trim() : '',
            grade: containerGradeName,
            grade_badge_color: gradeBadgeColor,
            depot: block ? ('Yard Depo CSS (' + block + ')') : 'Yard Depo CSS',
            block: block,
            slot: (item.slot && item.slot !== '-') ? item.slot : '',
            row: (item.row && item.row !== '-') ? String(item.row).trim() : '',
            tier: (item.tier && item.tier !== '-') ? String(item.tier).trim() : '',
            kepemilikan: kepemilikan,
            ownership_name: item.ownership_name ? String(item.ownership_name).trim() : '',
            container_ownership_id: item.container_ownership_id || null,
            container_category_id: (item.container_category_id !== null && item.container_category_id !== undefined) ? String(item.container_category_id).trim() : '',
            category_name: item.category_name ? String(item.category_name).trim() : (kepemilikan || ''),
            category_code: item.category_code ? String(item.category_code).trim() : '',
            category_color: item.category_color || '',
            deskripsi: '-',
            cy: (item.cy || 'active').toLowerCase().trim(),
            condition: (item.condition || 'available').trim(),
            status: (item.status || item.status_display || 'Available').trim(),
            dwell_days_num: dwellDaysNum,
            dwell_days: durationDisplay,
            detail_url: '/super/container/' + keyId + '/detail',
            edit_url: '/super/container/' + keyId + '/edit',
            edit_yard_url: '/super/container/' + keyId + '/edit-yard',
        };
    });

    // =========================================================================
    // REALTIME JAVASCRIPT DATATABLES ENGINE (XSS-SAFE & FAST)
    // =========================================================================
    function switchContainerTab(tabKey) {
        if (typeof dtEngine !== 'undefined') {
            if (tabKey === 'active') {
                dtEngine.filterByStatus('Aktif');
            } else if (tabKey === 'inactive') {
                dtEngine.filterByStatus('Tidak Aktif');
            } else {
                dtEngine.filterByStatus('');
            }
        }
    }

    const dtEngine = {
        data: normalizedData,
        filtered: [...normalizedData],
        selectedIds: new Set(),
        searchQuery: '',
        filters: {
            ownership: '',
            type: '',
            category: '',
            grade: '',
            status: ''
        },
        sortColumn: 'container_number',
        sortDirection: 'asc',
        currentPage: 1,
        pageSize: 10,

        init() {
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
            this.filters.grade = (document.getElementById('dt-filter-grade')?.value || '').toLowerCase().trim();

            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        filterByStatus(statusName) {
            this.filters.status = (statusName || '').toLowerCase().trim();
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();

            // Sync visual tab bar secara realtime
            const tabAll = document.getElementById('tab-btn-all');
            const tabActive = document.getElementById('tab-btn-active');
            const tabInactive = document.getElementById('tab-btn-inactive');

            if (tabAll && tabActive && tabInactive) {
                tabAll.className = 'pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
                tabActive.className = 'pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
                tabInactive.className = 'pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer';

                if (statusName === 'Aktif') {
                    tabActive.className = 'pb-3 px-2 border-b-2 border-success-subtle fw-bold fs-sm text-success d-flex align-items-center gap-2 cursor-pointer';
                } else if (statusName === 'Tidak Aktif' || statusName === 'Depot Out') {
                    tabInactive.className = 'pb-3 px-2 border-b-2 border-secondary-subtle fw-bold fs-sm text-body d-flex align-items-center gap-2 cursor-pointer';
                } else if (!statusName) {
                    tabAll.className = 'pb-3 px-2 border-b-2 border-warning-subtle fw-bold fs-sm text-warning d-flex align-items-center gap-2 cursor-pointer';
                }
            }
        },

        resetAllFilters() {
            if (document.getElementById('dt-search-input')) document.getElementById('dt-search-input').value = '';
            if (document.getElementById('dt-filter-ownership')) document.getElementById('dt-filter-ownership').value = '';
            if (document.getElementById('dt-filter-type')) document.getElementById('dt-filter-type').value = '';
            if (document.getElementById('dt-filter-category')) document.getElementById('dt-filter-category').value = '';
            if (document.getElementById('dt-filter-grade')) document.getElementById('dt-filter-grade').value = '';
            
            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) clearBtn.classList.add('d-none');

            const tabAll = document.getElementById('tab-btn-all');
            const tabActive = document.getElementById('tab-btn-active');
            const tabInactive = document.getElementById('tab-btn-inactive');
            if (tabAll && tabActive && tabInactive) {
                tabAll.className = 'pb-3 px-2 border-b-2 border-warning-subtle fw-bold fs-sm text-warning d-flex align-items-center gap-2 cursor-pointer';
                tabActive.className = 'pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
                tabInactive.className = 'pb-3 px-2 border-b-2 border-transparent fw-semibold fs-sm text-body-secondary d-flex align-items-center gap-2 cursor-pointer';
            }

            this.searchQuery = '';
            this.filters = { ownership: '', type: '', category: '', grade: '', status: '' };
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
            const fGrade = this.filters.grade;
            const fStatus = this.filters.status;

            this.filtered = this.data.filter(item => {
                // Search check
                if (q) {
                    const matchNum = item.container_number.toLowerCase().includes(q);
                    const matchSeal = item.seal.toLowerCase().includes(q);
                    const matchType = item.type_code.toLowerCase().includes(q);
                    const matchCust = item.customer.toLowerCase().includes(q);
                    const matchOwner = item.ownership.toLowerCase().includes(q);
                    const matchKep = item.kepemilikan.toLowerCase().includes(q);
                    const matchCond = item.condition.toLowerCase().includes(q);
                    const matchDepot = item.depot.toLowerCase().includes(q);
                    const matchDesc = item.deskripsi.toLowerCase().includes(q);
                    const matchStatus = item.status.toLowerCase().includes(q);
                    if (!matchNum && !matchSeal && !matchType && !matchCust && !matchOwner && !matchKep && !matchCond && !matchDepot && !matchDesc && !matchStatus) {
                        return false;
                    }
                }

                // Filter Ownership
                if (fOwner) {
                    const matchOwner = item.ownership.toLowerCase() === fOwner || item.customer.toLowerCase().includes(fOwner);
                    if (!matchOwner) return false;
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

                // Filter Kategori Kontainer (container_category_id dari container_detail)
                if (fCategory) {
                    const itemCatId = String(item.container_category_id || '').toLowerCase().trim();
                    const itemCatName = String(item.category_name || item.kepemilikan || '').toLowerCase().trim();
                    const itemCatCode = String(item.category_code || '').toLowerCase().trim();
                    if (itemCatId !== fCategory && itemCatName !== fCategory && itemCatCode !== fCategory) {
                        return false;
                    }
                }

                // Filter Grade Kontainer (container_grade_id dari container_detail)
                if (fGrade) {
                    const itemGradeId = String(item.container_grade_id || '').toLowerCase().trim();
                    const itemGradeName = String(item.container_grade_name || item.grade || '').toLowerCase().trim();
                    const itemGradeCode = String(item.grade_code || '').toLowerCase().trim();
                    if (itemGradeId !== fGrade && itemGradeName !== fGrade && itemGradeCode !== fGrade) {
                        return false;
                    }
                }

                // Filter Status
                if (fStatus) {
                    const cCond = (item.condition || '').toLowerCase();
                    const cStat = (item.status || '').toLowerCase();
                    if (fStatus === 'aktif') {
                        if (item.cy !== 'active') return false;
                    } else if (fStatus === 'tidak aktif') {
                        if (item.cy !== 'inactive') return false;
                    } else if (fStatus === 'depot out') {
                        if (item.cy !== 'inactive' && cCond !== 'depot out' && !cStat.includes('depot out') && !cStat.includes('out')) return false;
                    } else if (fStatus === 'available') {
                        if (cCond !== 'available' && !cStat.includes('available')) return false;
                    } else if (fStatus === 'stuffing' || fStatus === 'full / loaded' || fStatus === 'full') {
                        if (cCond !== 'stuffing' && !cStat.includes('full') && !cStat.includes('stuffing') && !cStat.includes('load')) return false;
                    } else if (fStatus === 'stripping' || fStatus === 'empty') {
                        if (cCond !== 'stripping' && !cStat.includes('empty') && !cStat.includes('stripping')) return false;
                    } else {
                        const matchCond = cCond.includes(fStatus);
                        const matchStatus = cStat.includes(fStatus);
                        if (!matchCond && !matchStatus) return false;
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
                        <td colspan="11" class="p-0 text-body-secondary">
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
            currentSlice.forEach((item, index) => {
                // 1. Nilai (Grade) Visual Badge (lazy render hanya untuk baris yang tampil)
                let nilaiBadge = buildGradeBadgeHtml(item);

                // 2. Customer Badge: Menggunakan data customer_id yang terkoneksi dengan tabel customer
                let customerBadge = '';
                const custText = (item.customer_short_name || item.customer || item.ownership || '-').trim();
                if (custText && custText !== '-') {
                    customerBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold bg-primary text-white shadow-sm">${this.escapeHtml(custText)}</span>`;
                } else {
                    customerBadge = `<span class="text-body-secondary fw-normal">-</span>`;
                }

                // 2b. Ownership Badge: Menggunakan data dari tabel container_detail yang terkoneksi dengan container_ownership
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

                // 3. Kepemilikan Badge: Menggunakan data dari tabel container_detail yang terkoneksi dengan container_category_id
                let kepemilikanBadge = '';
                const kepVal = (item.category_name || item.kepemilikan || '-').trim();
                const kepColor = (item.category_color || '').toLowerCase();
                if (kepVal === '-' || !kepVal) {
                    kepemilikanBadge = `<span class="text-body-secondary fw-normal">-</span>`;
                } else if (kepVal === 'Free Use' || kepVal === 'Sewa') {
                    kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border-danger-subtle text-danger surface-soft-rose">${this.escapeHtml(kepVal)}</span>`;
                } else if (kepVal === 'Pelanggan') {
                    kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border-success-subtle text-success surface-soft-emerald">${this.escapeHtml(kepVal)}</span>`;
                } else if (kepVal === 'Export' || kepColor === 'indigo') {
                    kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold btn-indigo text-white shadow-sm">${this.escapeHtml(kepVal)}</span>`;
                } else if (kepVal === 'BGR' || kepColor === 'amber') {
                    kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold btn-amber text-white shadow-sm">${this.escapeHtml(kepVal)}</span>`;
                } else {
                    kepemilikanBadge = `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold bg-primary text-white shadow-sm">${this.escapeHtml(kepVal)}</span>`;
                }

                // 4. Status Kontainer: Condition & Dwell Days (sisa berapa hari setelah receiving / delivery)
                const cond = (item.condition || '').toLowerCase().trim();
                const rawStat = (item.status || '').toLowerCase().trim();
                const isDepotOut = cond === 'depot out' || cond === 'out' || item.cy === 'inactive' || rawStat === 'depot out' || rawStat === 'out' || rawStat === 'tidak aktif';

                let condLabel = 'Available';
                let condClass = 'border-success-subtle text-success surface-soft-emerald';

                if (isDepotOut) {
                    condLabel = 'Depot Out';
                    condClass = 'border-primary-subtle text-indigo surface-soft-indigo';
                } else if (cond === 'stuffing' || (!cond && (rawStat.includes('stuffing') || rawStat.includes('full') || rawStat.includes('load')))) {
                    condLabel = 'Stuffing';
                    condClass = 'border-warning-subtle text-warning surface-soft-amber';
                } else if (cond === 'stripping' || (!cond && (rawStat.includes('stripping') || rawStat.includes('empty')))) {
                    condLabel = 'Stripping';
                    condClass = 'border-warning-subtle text-warning surface-soft-amber';
                } else if (cond.includes('repair') || rawStat.includes('repair')) {
                    condLabel = 'Under Repair';
                    condClass = 'border-danger-subtle text-danger surface-soft-rose';
                } else if (cond === 'available' || cond === 'tersedia' || (!cond && (rawStat.includes('available') || rawStat.includes('aktif')))) {
                    condLabel = 'Available';
                    condClass = 'border-success-subtle text-success surface-soft-emerald';
                } else if (cond) {
                    condLabel = cond.charAt(0).toUpperCase() + cond.slice(1);
                    condClass = 'border-success-subtle text-success surface-soft-emerald';
                }

                // Berapa hari setelah receiving / delivery:
                // 1 - 4 hari warna abu - abu
                // 5 - 9 hari warna kuning
                // 10 hari keatas warna merah
                const daysNum = (typeof item.dwell_days_num !== 'undefined' && item.dwell_days_num !== null)
                    ? parseInt(item.dwell_days_num, 10)
                    : (parseInt(String(item.dwell_days || '').replace(/\D+/g, ''), 10) || 0);

                let daysClass = 'border-secondary-subtle text-body-secondary bg-body-tertiary'; // 1-4 hari (dan 0 hari)
                if (daysNum >= 10) {
                    daysClass = 'border-danger-subtle text-danger surface-soft-rose'; // 10 hari keatas
                } else if (daysNum >= 5) {
                    daysClass = 'border-warning-subtle text-warning surface-soft-amber'; // 5-9 hari
                }

                const dwellTooltip = item.receiving_date
                    ? (isDepotOut || item.delivery_date
                        ? `Tgl Receiving: ${this.escapeHtml(item.receiving_date)} s/d Tgl Delivery: ${this.escapeHtml(item.delivery_date || '-')}`
                        : `Dihitung dari Tgl Receiving: ${this.escapeHtml(item.receiving_date)} s/d Hari Ini (Belum Delivery)`)
                    : 'Durasi dari tanggal receiving';
                const daysBadge = `<span title="${dwellTooltip}" class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-medium border ${daysClass} font-monospace">${this.escapeHtml(item.dwell_days || (daysNum + ' hari'))}</span>`;

                let statusBadge = `
                    <div class="d-inline-flex align-items-center gap-2 flex-wrap">
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-medium border ${condClass}">${this.escapeHtml(condLabel)}</span>
                        ${daysBadge}
                    </div>
                `;

                html += `
                    <tr class="">
                        <!-- Checkbox Select -->
                        <td class="text-nowrap py-3 ps-3 pe-2 text-center" onclick="event.stopPropagation()">
                            <input type="checkbox" value="${item.id}" data-id="${item.id}" onchange="dtEngine.toggleSelectItem('${item.id}', this.checked)" ${this.selectedIds.has(String(item.id)) ? 'checked' : ''} class="border dt-row-checkbox w-4 h-4 rounded-2 border-secondary-subtle text-warning cursor-pointer">
                        </td>

                        <!-- No Kontainer -->
                        <td class="text-nowrap py-3 ps-2 pe-3">
                            <span class="font-monospace fw-bold fs-sm text-danger cursor-pointer" onclick="window.location='${item.detail_url}'">
                                ${this.escapeHtml(item.container_number)}
                            </span>
                        </td>

                        <!-- Kode Tipe kontainer -->
                        <td class="text-nowrap px-3 py-3 fs-xs text-body fw-medium">
                            ${this.escapeHtml(item.type_code)}
                        </td>

                        <!-- Customer -->
                        <td class="text-nowrap px-3 py-3 fs-xs text-body fw-medium">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                ${customerBadge}
                            </div>
                        </td>

                        <!-- Ownership (tabel container_detail -> container_ownership) -->
                        <td class="text-nowrap px-3 py-3 fs-xs text-body fw-medium">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                ${ownershipBadge}
                            </div>
                        </td>

                        <!-- Nilai -->
                        <td class="text-nowrap px-3 py-3 text-center">
                            ${nilaiBadge}
                        </td>

                        <!-- Kepemilikan -->
                        <td class="text-nowrap px-3 py-3">
                            ${kepemilikanBadge}
                        </td>

                        <!-- Status Kontainer -->
                        <td class="text-nowrap px-3 py-3">
                            ${statusBadge}
                        </td>

                        <!-- Aksi -->
                        <td class="text-nowrap py-3 ps-3 pe-3 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <a href="${item.edit_url}" class="p-1 text-body-secondary rounded-2" title="Edit Kontainer">
                                    <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                </a>
                                <a href="${item.edit_yard_url}" class="p-1 text-body-secondary rounded-2" title="Edit Yard">
                                    <i class="fa-solid fa-arrows-up-down-left-right fs-xs"></i>
                                </a>
                                <button type="button" onclick="openDeleteModal('${item.id}', '${this.escapeHtml(item.container_number)}', '${this.escapeHtml(item.customer)}', '${this.escapeHtml(item.size)}')" class="p-1 text-body-secondary rounded-2 cursor-pointer" title="Hapus">
                                    <i class="fa-solid fa-trash-can fs-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;

            const selectAllCb = document.getElementById('dt-select-all');
            if (selectAllCb) {
                selectAllCb.checked = currentSlice.length > 0 && currentSlice.every(i => this.selectedIds.has(String(i.id)));
            }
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

            // Render Pagination Buttons: < [1] 2 3 ... 7195 >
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

    // Modal Batch Confirmation Helpers (Menggantikan JS Alert & Confirm bawaan)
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

    // Modal Helpers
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
                message: `Belum ada kontainer yang dipilih secara manual. Apakah Anda ingin memilih semua ${dtEngine.filtered.length.toLocaleString('id-ID')} kontainer hasil filter saat ini untuk diedit massal?`,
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
                    message: `Apakah Anda yakin ingin menerapkan perubahan data ini ke seluruh ${count.toLocaleString('id-ID')} kontainer terpilih?`,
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

    // Realtime Toast Helper
    function showToast(title, message, isError = false) {
        if (typeof window.showAppToast === 'function') {
            window.showAppToast(title, message, isError ? 'error' : 'success');
        }
    }

    // Initialize Realtime Engine on DOM Ready & Pure JavaScript Master KPI Filter (No GET Method / Clean URL)
    $(function() {
        // Bersihkan URL bar jika sebelumnya terdapat query string GET (?month=...&year=... atau ?start_datetime=...)
        if (window.location.search) {
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        dtEngine.init();

        const defaultStartDt = '<?php echo e(\Carbon\Carbon::now()->startOfMonth()->format("Y-m-d\\T00:00"), false); ?>';
        const defaultEndDt = '<?php echo e(\Carbon\Carbon::now()->endOfMonth()->format("Y-m-d\\T23:59"), false); ?>';
        const defaultMonthLabel = '<?php echo e(\Carbon\Carbon::now()->translatedFormat("M Y"), false); ?>';
        const idShortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function formatLocalDtInputMaster(d, timePart) {
            const yr = d.getFullYear();
            const mo = String(d.getMonth() + 1).padStart(2, '0');
            const dy = String(d.getDate()).padStart(2, '0');
            return `${yr}-${mo}-${dy}T${timePart}`;
        }

        function formatShortDtLabelMaster(dtVal) {
            if (!dtVal) return '';
            const m = String(dtVal).match(/^(\d{4})-(\d{2})-(\d{2})(?:[T\s](\d{2}:\d{2}))?/);
            if (!m) return dtVal;
            const dy = m[3];
            const moIdx = parseInt(m[2], 10) - 1;
            const moName = idShortMonths[moIdx] || m[2];
            const hm = m[4] ? ` ${m[4]}` : '';
            return `${dy} ${moName}${hm}`;
        }

        function extractMasterMovementDateTime(item, defaultHms) {
            if (item.datetime_full && /^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2}$/.test(item.datetime_full)) {
                return item.datetime_full;
            }
            const rawTgl = String(item.tanggal || item.tanggal_shift || '').trim();
            let ymd = '';
            let m = rawTgl.match(/^(\d{4})-(\d{1,2})-(\d{1,2})/);
            if (m) {
                ymd = `${m[1]}-${m[2].padStart(2, '0')}-${m[3].padStart(2, '0')}`;
            } else {
                m = rawTgl.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})/);
                if (m) {
                    const v1 = parseInt(m[1], 10);
                    const v2 = parseInt(m[2], 10);
                    const yr = m[3];
                    const mo = String(v1 > 12 ? v2 : v1).padStart(2, '0');
                    const dy = String(v1 > 12 ? v1 : v2).padStart(2, '0');
                    ymd = `${yr}-${mo}-${dy}`;
                }
            }
            if (!ymd) return '';
            const rawJam = String(item.jam_in || item.jam_out || item.jam_in_out || item.time_stamp || '').trim();
            const jm = rawJam.match(/(\d{1,2}):(\d{2})(?::(\d{2}))?/);
            const hms = jm
                ? `${jm[1].padStart(2, '0')}:${jm[2].padStart(2, '0')}:${(jm[3] || '00').padStart(2, '0')}`
                : defaultHms;
            return `${ymd} ${hms}`;
        }

        function normalizeMasterBound(val, isEnd) {
            const clean = String(val || '').trim().replace('T', ' ');
            if (!clean) return '';
            if (/^\d{4}-\d{2}-\d{2}$/.test(clean)) {
                return clean + (isEnd ? ' 23:59:59' : ' 00:00:00');
            }
            if (/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}$/.test(clean)) {
                return clean + (isEnd ? ':59' : ':00');
            }
            return clean;
        }

        const enrichedReceivingList = (rawMasterReceivingData || []).map(item => ({
            ...item,
            datetime_full: extractMasterMovementDateTime(item, '08:00:00')
        }));

        const enrichedDeliveryList = (rawMasterDeliveryData || []).map(item => ({
            ...item,
            datetime_full: extractMasterMovementDateTime(item, '10:00:00')
        }));

        function applyMasterDateTimeFilterJS(showNotification = false) {
            const preset = $('#master-filter-preset').val() || 'custom';
            const startDt = ($('#master-filter-start').val() || '').trim();
            const endDt = ($('#master-filter-end').val() || '').trim();

            let startBound = normalizeMasterBound(startDt, false);
            let endBound = normalizeMasterBound(endDt, true);
            if (startBound && endBound && startBound > endBound) {
                const tmp = startBound;
                startBound = endBound;
                endBound = tmp;
            }

            // Filter Receiving & Delivery KPI 100% di sisi client (JavaScript, tanpa GET request)
            const filteredRec = enrichedReceivingList.filter(item => {
                if (!startBound && !endBound) return true;
                const dt = item.datetime_full || '';
                if (!dt) return false;
                if (startBound && dt < startBound) return false;
                if (endBound && dt > endBound) return false;
                return true;
            });

            const filteredDel = enrichedDeliveryList.filter(item => {
                if (!startBound && !endBound) return true;
                const dt = item.datetime_full || '';
                if (!dt) return false;
                if (startBound && dt < startBound) return false;
                if (endBound && dt > endBound) return false;
                return true;
            });

            const recTotal = filteredRec.length;
            const recShift1 = filteredRec.filter(c => String(c.shift || '').toLowerCase().includes('1')).length;
            const recShift2 = filteredRec.filter(c => String(c.shift || '').toLowerCase().includes('2')).length;
            const recShift3 = filteredRec.filter(c => String(c.shift || '').toLowerCase().includes('3')).length;

            const delTotal = filteredDel.length;
            const delFull = filteredDel.filter(c => {
                const st = String(c.status || '').toLowerCase();
                return st.includes('full') || st.includes('load') || st.includes('muat') || st.includes('stuff');
            }).length;
            const delEmpty = filteredDel.filter(c => {
                const st = String(c.status || '').toLowerCase();
                return st.includes('empty') || st.includes('kosong') || st.includes('avail') || st.includes('strip');
            }).length;

            // Update Card 2: Receiving
            $('#kpi-rec-count').text(recTotal);
            $('#kpi-rec-shift-1').text(recShift1);
            $('#kpi-rec-shift-2').text(recShift2);
            $('#kpi-rec-shift-3').text(recShift3);

            // Update Card 3: Delivery
            $('#kpi-del-count').text(delTotal);
            $('#kpi-del-full').text(delFull);
            $('#kpi-del-empty').text(delEmpty);

            // Toggle tombol Reset
            if (preset !== 'month' || startDt !== defaultStartDt || endDt !== defaultEndDt) {
                $('#master-filter-reset').removeClass('d-none');
            } else {
                $('#master-filter-reset').addClass('d-none');
            }

            let rangeLabel = defaultMonthLabel;
            if (preset === 'all' && !startDt && !endDt) {
                rangeLabel = 'Semua Waktu';
            } else if (preset === 'today') {
                rangeLabel = 'Hari Ini';
            } else if (preset === 'yesterday') {
                rangeLabel = 'Kemarin';
            } else if (preset === '7days') {
                rangeLabel = '7 Hari Terakhir';
            } else if (preset !== 'month' || startDt !== defaultStartDt || endDt !== defaultEndDt) {
                const sLbl = formatShortDtLabelMaster(startDt) || 'Awal';
                const eLbl = formatShortDtLabelMaster(endDt) || 'Sekarang';
                rangeLabel = `${sLbl} - ${eLbl}`;
            }

            if (showNotification && typeof showToast === 'function') {
                showToast('Filter Realtime KPI', `Data KPI Receiving (${recTotal}) & Delivery (${delTotal}) diperbarui (${rangeLabel}).`);
            }
        }

        // Jalankan sinkronisasi awal saat halaman selesai dimuat
        applyMasterDateTimeFilterJS(false);

        // Preset selector handler (Murni JavaScript)
        $('#master-filter-preset').on('change', function() {
            const val = $(this).val();
            const now = new Date();
            if (val === 'month') {
                $('#master-filter-start').val(defaultStartDt);
                $('#master-filter-end').val(defaultEndDt);
            } else if (val === 'today') {
                $('#master-filter-start').val(formatLocalDtInputMaster(now, '00:00'));
                $('#master-filter-end').val(formatLocalDtInputMaster(now, '23:59'));
            } else if (val === 'yesterday') {
                const yest = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1);
                $('#master-filter-start').val(formatLocalDtInputMaster(yest, '00:00'));
                $('#master-filter-end').val(formatLocalDtInputMaster(yest, '23:59'));
            } else if (val === '7days') {
                const weekAgo = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 6);
                $('#master-filter-start').val(formatLocalDtInputMaster(weekAgo, '00:00'));
                $('#master-filter-end').val(formatLocalDtInputMaster(now, '23:59'));
            } else if (val === 'all') {
                $('#master-filter-start').val('');
                $('#master-filter-end').val('');
            }
            applyMasterDateTimeFilterJS(true);
        });

        // DateTime picker input/change handler (Murni JavaScript)
        $('#master-filter-start, #master-filter-end').on('input change', function(e) {
            const s = ($('#master-filter-start').val() || '').trim();
            const endVal = ($('#master-filter-end').val() || '').trim();
            if (s === defaultStartDt && endVal === defaultEndDt) {
                $('#master-filter-preset').val('month');
            } else if (!s && !endVal) {
                $('#master-filter-preset').val('all');
            } else {
                $('#master-filter-preset').val('custom');
            }

            applyMasterDateTimeFilterJS(e.type === 'change');
        });

        // Reset button handler (Murni JavaScript)
        $('#master-filter-reset').on('click', function(e) {
            e.preventDefault();
            $('#master-filter-preset').val('month');
            $('#master-filter-start').val(defaultStartDt);
            $('#master-filter-end').val(defaultEndDt);
            applyMasterDateTimeFilterJS(true);
        });
    });

    // Modal Helpers
    function openImportMasterModal() {
        document.getElementById('importMasterModal')?.classList.remove('d-none');
    }

    function closeImportMasterModal() {
        document.getElementById('importMasterModal')?.classList.add('d-none');
    }

    function openImportUpdateMasterModal() {
        document.getElementById('importUpdateMasterModal')?.classList.remove('d-none');
    }

    function closeImportUpdateMasterModal() {
        document.getElementById('importUpdateMasterModal')?.classList.add('d-none');
    }

    function handleFileSelectUpdateMaster(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);
            const labelEl = document.getElementById('file-label-text-update-master');
            if (labelEl) {
                labelEl.innerHTML = `<span class="text-success fw-bold">${fileName}</span> <span class="text-body-secondary">(${fileSize} MB)</span>`;
            }
        }
    }

    function openImportMovementModal() {
        document.getElementById('importMovementModal')?.classList.remove('d-none');
    }

    function closeImportMovementModal() {
        document.getElementById('importMovementModal')?.classList.add('d-none');
    }

    // Alias for backward compatibility
    function openImportModal() {
        openImportMasterModal();
    }

    function closeImportModal() {
        closeImportMasterModal();
    }

    function handleFileSelectMaster(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);
            const labelEl = document.getElementById('file-label-text-master');
            if (labelEl) {
                labelEl.innerHTML = `<span class="text-warning fw-bold">${fileName}</span> (${fileSize} MB)`;
            }
        }
    }

    let lastMovPreCheckState = { checked: false, hasErrors: false, validRows: 0, invalidRows: 0 };

    function handleFileSelectMovement(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);
            const labelEl = document.getElementById('file-label-text-movement');
            if (labelEl) {
                labelEl.innerHTML = `<span class="text-indigo fw-bold">${fileName}</span> (${fileSize} MB)`;
            }
            document.getElementById('btn_recheck_mov')?.classList.remove('d-none');
            runMovementBatchPreCheck();
        }
    }

    function escapeMovHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
        });
    }

    function updateMovSubmitBtnState() {
        const btn = document.getElementById('btn_submit_mov_import');
        const txt = document.getElementById('btn_submit_mov_text');
        if (!btn || !txt) return;

        btn.disabled = false;
        if (!lastMovPreCheckState.checked) {
            btn.className = 'd-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer';
            txt.innerText = 'Lanjut Pengecekan Batch';
            return;
        }

        if (!lastMovPreCheckState.hasErrors) {
            btn.className = 'd-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white bg-success rounded-3 shadow-sm cursor-pointer';
            txt.innerText = `Lanjut ke Halaman Pengecekan (${lastMovPreCheckState.validRows} Sesuai)`;
        } else {
            btn.className = 'd-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer';
            txt.innerText = `Buka Halaman Pengecekan (${lastMovPreCheckState.validRows} Sesuai / ${lastMovPreCheckState.invalidRows} Cek)`;
        }
    }

    function runMovementBatchPreCheck() {
        const fileInput = document.getElementById('excel-file-movement-input');
        const form = document.getElementById('importMovementForm');
        if (!fileInput || !fileInput.files.length || !form) return;

        const panel = document.getElementById('mov_precheck_panel');
        const loading = document.getElementById('mov_precheck_loading');
        const result = document.getElementById('mov_precheck_result');
        const banner = document.getElementById('mov_precheck_banner');
        const issuesWrap = document.getElementById('mov_precheck_issues_wrap');
        const issuesTbody = document.getElementById('mov_precheck_issues_tbody');
        const btn = document.getElementById('btn_submit_mov_import');
        const txt = document.getElementById('btn_submit_mov_text');

        panel.classList.remove('d-none');
        loading.classList.remove('d-none');
        result.classList.add('d-none');
        if (btn) {
            btn.disabled = true;
            btn.className = 'd-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-body-secondary bg-body-secondary rounded-3 disabled';
        }
        if (txt) txt.innerText = 'Checking Data...';

        const fd = new FormData(form);
        fd.set('default_movement', 'auto');

        fetch("<?php echo e(route('super.container_movement_check'), false); ?>", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            loading.classList.add('d-none');
            result.classList.remove('d-none');

            if (!data.success) {
                lastMovPreCheckState = { checked: true, hasErrors: true, validRows: 0, invalidRows: 1 };
                banner.className = 'p-3 rounded-3 border-danger-subtle surface-soft-rose fs-xs text-danger d-flex align-items-start gap-2';
                banner.innerHTML = `<i class="fa-solid fa-circle-xmark text-danger fs-6 mt-1 flex-shrink-0"></i><div><div class="fw-bold">Gagal Membaca File Excel</div><p class="mt-1">${escapeMovHtml(data.message)}</p></div>`;
                issuesWrap.classList.add('d-none');
                updateMovSubmitBtnState();
                return;
            }

            const s = data.summary;
            const c = s.counts || {};
            const prefixDateCount = (c.receiving_after_delivery || 0) + (c.prefix_mismatch || 0) + (c.invalid_prefix || 0) + (c.attribute_mismatch || 0);

            document.getElementById('mov_chk_total').innerText = `${s.total_rows} (${s.total_receiving} Rec / ${s.total_delivery} Del)`;
            document.getElementById('mov_chk_valid').innerText = s.valid_rows;
            document.getElementById('mov_chk_no_rec').innerText = c.delivery_without_receiving || 0;
            document.getElementById('mov_chk_prefix_date').innerText = prefixDateCount;
            document.getElementById('mov_skip_valid_count').innerText = s.valid_rows;

            lastMovPreCheckState = {
                checked: true,
                hasErrors: data.has_errors,
                validRows: s.valid_rows,
                invalidRows: s.invalid_rows
            };

            if (!data.has_errors) {
                banner.className = 'p-3 rounded-3 border-success-subtle surface-soft-emerald fs-xs text-success d-flex align-items-start gap-2';
                banner.innerHTML = `
                    <i class="fa-solid fa-circle-check text-success fs-6 mt-1 flex-shrink-0"></i>
                    <div>
                        <div class="fw-bold text-success">LOLOS CHECKING BATCH (100% AKURAT)</div>
                        <p class="fs-2xs text-success mt-1">Seluruh <strong>${s.valid_rows} baris</strong> (${s.valid_receiving} Receiving & ${s.valid_delivery} Delivery) telah diperiksa: tidak ada Delivery tanpa Receiving, urutan tanggal/waktu sesuai, dan prefix kontainer akurat.</p>
                    </div>
                `;
                issuesWrap.classList.add('d-none');
            } else {
                const detailPoints = [];
                if (c.delivery_without_receiving > 0) detailPoints.push(`<strong>${c.delivery_without_receiving}</strong> Delivery Tanpa Receiving`);
                if (c.receiving_after_delivery > 0) detailPoints.push(`<strong>${c.receiving_after_delivery}</strong> Receiving Setelah Tanggal Delivery`);
                if ((c.prefix_mismatch + c.invalid_prefix) > 0) detailPoints.push(`<strong>${c.prefix_mismatch + c.invalid_prefix}</strong> Prefix Tidak Sama / Tidak Akurat`);
                if (c.attribute_mismatch > 0) detailPoints.push(`<strong>${c.attribute_mismatch}</strong> Ukuran (Size) Berbeda`);
                if (c.missing_fields > 0) detailPoints.push(`<strong>${c.missing_fields}</strong> Kolom Wajib Kosong`);

                banner.className = 'p-3 rounded-3 border-danger-subtle surface-soft-rose fs-xs text-danger d-flex align-items-start gap-2';
                banner.innerHTML = `
                    <i class="fa-solid fa-triangle-exclamation text-danger fs-6 mt-1 flex-shrink-0"></i>
                    <div>
                        <div class="fw-bold text-danger">DITEMUKAN ${s.invalid_rows} BARIS TIDAK AKURAT SAAT CHECKING!</div>
                        <p class="fs-2xs text-danger mt-1">Rincian temuan: ${detailPoints.join(' &bull; ')}.</p>
                    </div>
                `;

                issuesWrap.classList.remove('d-none');
                document.getElementById('mov_chk_issue_badge').innerText = `${s.invalid_rows} Baris Bermasalah`;

                const skipLabel = document.getElementById('mov_skip_invalid_label');
                const rejectRadio = document.querySelector('#importMovementForm input[name="validation_mode"][value="reject_all"]');
                if (rejectRadio) rejectRadio.checked = true;
                if (skipLabel) {
                    if (s.valid_rows > 0) {
                        skipLabel.classList.remove('d-none');
                    } else {
                        skipLabel.classList.add('d-none');
                    }
                }

                let rowsHtml = '';
                (data.issues || []).forEach(item => {
                    const badges = (item.errors || []).map(err => {
                        let badgeColor = 'border surface-soft-rose text-danger border-danger-subtle';
                        if (err.code === 'RECEIVING_AFTER_DELIVERY') badgeColor = 'border surface-soft-amber text-warning border-warning-subtle';
                        else if (err.code === 'PREFIX_MISMATCH_REC_DEL' || err.code === 'INVALID_CONTAINER_PREFIX') badgeColor = 'border surface-soft-indigo text-indigo border-primary-subtle';
                        return `<div class="mb-1 last:mb-0"><span class="d-inline-block px-2 py-1 fs-2xs fw-bold rounded-2 border ${badgeColor} me-1">${escapeMovHtml(err.label)}</span><span>${escapeMovHtml(err.message)}</span></div>`;
                    }).join('');

                    const moveBadge = item.movement_type === 'Delivery'
                        ? '<span class="px-2 py-1 rounded-2 surface-soft-amber text-warning fw-bold fs-2xs">DELIVERY</span>'
                        : '<span class="px-2 py-1 rounded-2 surface-soft-cyan text-primary fw-bold fs-2xs">RECEIVING</span>';

                    rowsHtml += `
                        <tr class="align-top">
                            <td class="py-2 px-2 fw-bold text-body text-nowrap">#${item.row_index}</td>
                            <td class="py-2 px-2 font-monospace fw-bold text-body text-nowrap">${escapeMovHtml(item.container_number)}<div class="fs-2xs fw-normal text-body-secondary">${escapeMovHtml(item.size)} &bull; ${escapeMovHtml(item.customer)}</div></td>
                            <td class="py-2 px-2 text-nowrap">${moveBadge}<div class="fs-2xs text-body-secondary mt-1">${escapeMovHtml(item.tanggal)} ${escapeMovHtml(item.jam_in_out)}</div></td>
                            <td class="py-2 px-2 fs-2xs lh-sm">${badges}</td>
                        </tr>
                    `;
                });
                issuesTbody.innerHTML = rowsHtml;
            }

            updateMovSubmitBtnState();
        })
        .catch(err => {
            loading.classList.add('d-none');
            result.classList.remove('d-none');
            banner.className = 'p-3 rounded-3 border-danger-subtle surface-soft-rose fs-xs text-danger';
            banner.innerText = 'Gagal menghubungi server untuk checking file Excel: ' + err.message;
            updateMovSubmitBtnState();
        });
    }

    function openDeleteModal(id, containerNum, customer, size) {
        const modal = document.getElementById('delete-container-modal');
        const panel = document.getElementById('delete-modal-panel');
        const form = document.getElementById('delete-container-form');

        form.action = `/super/container/${id}`;
        document.getElementById('del-modal-container').innerText = containerNum;
        document.getElementById('del-modal-customer').innerText = customer;
        document.getElementById('del-modal-info').innerText = size;

        modal.classList.remove('d-none');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('scale-95');
            panel.classList.add('scale-100');
        }, 10);
    }

    function closeDeleteModal() {
        const modal = document.getElementById('delete-container-modal');
        const panel = document.getElementById('delete-modal-panel');
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('d-none');
        }, 200);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.super-main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\depo\resources\views/super/container.blade.php ENDPATH**/ ?>