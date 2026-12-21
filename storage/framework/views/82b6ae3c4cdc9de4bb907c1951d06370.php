<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('super_content'); ?>
<div class="bs-stack-4">

    
    <!-- 1. Header Page Title -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-indigo border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm">
                    <i class="fa-solid fa-boxes-stacked fs-5"></i>
                </div>
                <div>
                    <h1 class="fs-3 fw-bold text-body">Stok Kontainer</h1>
                    <p class="fs-sm text-body-secondary mt-1" id="stock-page-subtitle">
                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-2 fs-xs fw-bold surface-soft-emerald text-success border-success-subtle">
                            <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                            Stok Aktif di Yard
                        </span>
                        <span class="ms-1 text-body-secondary">Menampilkan kontainer fisik yang saat ini aktif tersimpan di container yard.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 2. Quick Actions -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="<?php echo e(route('super.container_export'), false); ?>" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-success bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <!-- 5. Main Data Table Card Container -->
    <div class="bg-body rounded-3 border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Tab Bar: Daftar Kontainer -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 d-flex align-items-center justify-content-between bg-body">
            <div class="d-flex align-items-center gap-3 -mb-px">
                <button type="button" class="pb-3 px-1 border-b-2 border-primary-subtle fw-bold fs-sm text-indigo d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-boxes-stacked fs-xs"></i>
                    <span>Daftar Stok Kontainer</span>
                    <span id="dt-badge-count" class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-semibold font-monospace">
                        <?php echo e(count($masterContainers ?? []), false); ?>

                    </span>
                </button>
            </div>
            <div class="fs-xs text-body-secondary d-flex align-items-center gap-2 pb-3">
                <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                <span>Realtime Engine</span>
            </div>
        </div>

        <!-- Search & Advanced Filter Toolbar -->
        <div class="p-3 bg-body-tertiary border-bottom border-secondary-subtle bs-stack-3">
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-6 gap-3 align-items-center">
                
                <!-- Search Input with Magnifier Icon -->
                <div class="bs-lg-col-span-2 position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="dt-search-input" 
                           oninput="dtEngine.onSearchInput(this.value)"
                           placeholder="Cari No Kontainer, Seal, Customer, Blok..." 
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
                        <option value="RENT">RENT (Sewa)</option>
                        <option value="CUSTOMER">CUSTOMER</option>
                        <?php $__currentLoopData = $customersList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cName, false); ?>"><?php echo e($cName, false); ?></option>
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

                <!-- Filter Status & Reset Action -->
                <div class="d-flex align-items-center gap-2">
                    <select id="dt-filter-status" onchange="dtEngine.onFilterChange()" class="w-100 px-3 py-2 bg-body border-secondary-subtle rounded-3 fs-sm text-body-secondary shadow-sm cursor-pointer">
                        <option value="">Semua Status (Aktif)</option>
                        <option value="Aktif" selected>Aktif (CY Active - Di Yard)</option>
                        <option value="Available">Available</option>
                        <option value="Full / Loaded">Full / Loaded</option>
                        <option value="Empty">Empty</option>
                        <option value="Under Repair">Under Repair</option>
                    </select>

                    <button type="button" 
                            onclick="dtEngine.resetAllFilters()" 
                            class="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 shadow-sm cursor-pointer flex-shrink-0" 
                            title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>

            </div>

            <!-- Quick Filter Block Badges -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top border-secondary-subtle fs-xs text-body-secondary">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="fw-semibold text-body-secondary me-1">Quick Blok:</span>
                    <button type="button" onclick="dtEngine.filterByBlock('')" class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary fw-medium cursor-pointer">Semua</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok A')" class="px-2 py-1 rounded-2 surface-soft-indigo text-indigo fw-medium cursor-pointer">Blok A (Dry)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok B')" class="px-2 py-1 rounded-2 surface-soft-cyan text-primary fw-medium cursor-pointer">Blok B (Dry)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok C')" class="px-2 py-1 rounded-2 surface-soft-emerald text-success fw-medium cursor-pointer">Blok C (Heavy)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok D')" class="px-2 py-1 rounded-2 surface-soft-amber text-warning fw-medium cursor-pointer">Blok D (Empty)</button>
                    <button type="button" onclick="dtEngine.filterByBlock('Blok R')" class="px-2 py-1 rounded-2 surface-soft-rose text-danger fw-medium cursor-pointer">Blok R (Repair)</button>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div id="stock-batch-bar" class="d-none d-flex align-items-center gap-2">
                        <span class="px-2 py-1 rounded-2 surface-soft-indigo text-indigo fw-semibold">
                            <span id="stock-selected-count">0</span> dipilih
                        </span>
                        <button type="button" onclick="dtEngine.clearSelection()" class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary border border-secondary-subtle fw-medium cursor-pointer">
                            Batal
                        </button>
                    </div>
                    <button type="button"
                            id="stock-select-all-btn"
                            disabled
                            onclick="dtEngine.selectAllFiltered()"
                            class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary border border-secondary-subtle fw-medium opacity-50"
                            style="cursor: not-allowed;">
                        Pilih Semua
                    </button>
                    <button type="button"
                            id="stock-deactivate-btn"
                            disabled
                            onclick="openStockDeactivateModal()"
                            title="Pilih minimal satu kontainer untuk menonaktifkan"
                            class="px-3 py-1 rounded-2 surface-soft-rose text-danger border border-danger-subtle fw-semibold opacity-50"
                            style="cursor: not-allowed;">
                        <i class="fa-solid fa-ban me-1"></i> Nonaktifkan (<span id="stock-deactivate-btn-count">0</span>)
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Responsive Container -->
        <div class="overflow-x-auto min-h-[320px] position-relative">
            <table class="w-100 text-start border-collapse min-w-[950px]">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-body-secondary user-select-none">
                        <th scope="col" class="py-3 ps-3 pe-2 w-10 text-center">
                            <input type="checkbox"
                                   id="dt-select-all"
                                   onchange="dtEngine.toggleSelectAll(this.checked)"
                                   aria-label="Pilih semua kontainer di halaman ini"
                                   class="border w-4 h-4 rounded-2 border-secondary-subtle text-indigo cursor-pointer">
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
                        <th scope="col" onclick="dtEngine.sortBy('cy')" class="px-3 py-3 text-center cursor-pointer group">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span>CY (Stok)</span>
                                <span class="dt-sort-icon text-body-secondary" data-col="cy">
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

        <!-- Table Footer: Pagination & Page Size Control -->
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
<!-- 0. MODAL KONFIRMASI NONAKTIFKAN KONTAINER (STOK) -->
<!-- ========================================================================= -->
<div id="stockDeactivateConfirmModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 p-sm-4 d-flex min-vh-100 align-items-center justify-content-center" onclick="if(event.target === this) closeStockDeactivateModal()">
    <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border border-secondary-subtle overflow-hidden my-auto animate-in fade-in zoom-in-95">
        <div class="p-4">
            <div class="w-12 h-12 rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4 mb-3">
                <i class="fa-solid fa-power-off"></i>
            </div>
            <h3 class="fs-5 fw-bold text-body mb-1" id="stock-deactivate-title">Nonaktifkan Kontainer?</h3>
            <p class="fs-sm text-body-secondary mb-3" id="stock-deactivate-desc">
                Kontainer yang dipilih akan diubah statusnya menjadi <strong>Tidak Aktif (Depot Out / CY Inactive)</strong>.
            </p>
            <form id="stock-batch-deactivate-form" method="POST" action="<?php echo e(route('super.container_batch_update'), false); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="selected_ids" id="stock-deactivate-ids" value="[]">
                <input type="hidden" name="status" value="depot out">
                <div class="d-flex align-items-center justify-content-end gap-2 pt-2">
                    <button type="button" onclick="closeStockDeactivateModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="stock-deactivate-submit-btn" class="px-3 py-2 fs-xs fw-semibold text-white bg-danger border-0 rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-ban me-1"></i> Ya, Nonaktifkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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
        <form action="<?php echo e(route('super.container_stock_import'), false); ?>" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-3 overflow-y-auto max-h-[calc(85vh-5rem)]">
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
                <span id="del-modal-info" class="fw-semibold text-indigo">-</span>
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

    // Normalisasi & Enrich Data Object untuk Realtime Engine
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
        const ownership = item.customer_short_name || item.ownership || (/rent|sewa/i.test(rawCustomer) ? 'RENT' : 'CUSTOMER');
        const kepemilikan = (item.category_name || item.kepemilikan || (ownership === 'RENT' ? 'Free Use' : 'ICON')).trim();

        // Nilai / Grade Badge (Sesuai tabel container_grade di database)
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

        // Depot format
        const block = (item.blok || item.block || '').trim();
        const depot = (item.depot || item.yard || (block ? ('Yard Depo CSS (' + block + ')') : 'Yard Depo CSS')).trim();

        // Status & Durasi (dihitung per hari dari tanggal receiving selama belum delivery)
        const rawStatus = (item.status || '').trim();
        const rawCy = (item.cy || (rawStatus.toLowerCase() === 'tidak aktif' ? 'inactive' : 'active')).toLowerCase();
        const isCyActive = (rawCy === 'active');
        
        let statusDisplay = rawStatus || (isCyActive ? 'Aktif' : 'Tidak Aktif');

        const recDateStr = item.receiving_date || null;
        const delDateStr = item.delivery_date || null;
        let dwellDaysNum = parseInt(item.dwell_days_num ?? item.dwell_days ?? 0, 10) || 0;

        if (recDateStr) {
            const recParts = String(recDateStr).split(' ')[0].split('-');
            if (recParts.length === 3) {
                const recMidnight = new Date(parseInt(recParts[0], 10), parseInt(recParts[1], 10) - 1, parseInt(recParts[2], 10));
                recMidnight.setHours(0, 0, 0, 0);

                if (isCyActive || !delDateStr) {
                    // Selama belum delivery: hitung per hari dari tanggal receiving sampai hari ini
                    const nowMidnight = new Date();
                    nowMidnight.setHours(0, 0, 0, 0);
                    const diffMs = nowMidnight.getTime() - recMidnight.getTime();
                    dwellDaysNum = Math.max(0, Math.floor(diffMs / 86400000));
                } else {
                    // Jika sudah delivery: berhenti pada tanggal delivery
                    const delParts = String(delDateStr).split(' ')[0].split('-');
                    if (delParts.length === 3) {
                        const delMidnight = new Date(parseInt(delParts[0], 10), parseInt(delParts[1], 10) - 1, parseInt(delParts[2], 10));
                        delMidnight.setHours(0, 0, 0, 0);
                        const diffMs = delMidnight.getTime() - recMidnight.getTime();
                        dwellDaysNum = diffMs >= 0 ? Math.floor(diffMs / 86400000) : Math.max(0, Math.floor((new Date().setHours(0,0,0,0) - recMidnight.getTime()) / 86400000));
                    }
                }
            }
        }

        const dwellDaysText = dwellDaysNum + ' hari';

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
            customer: rawCustomer,
            customer_short_name: item.customer_short_name || '',
            nilai: containerGradeName,
            container_grade_name: containerGradeName,
            grade: containerGradeName,
            grade_badge: gradeBadge,
            grade_badge_color: gradeBadgeColor,
            depot: depot,
            block: block,
            slot: (item.slot !== null && item.slot !== undefined) ? item.slot : '',
            row: (item.row !== null && item.row !== undefined) ? item.row : '',
            tier: (item.tier !== null && item.tier !== undefined) ? item.tier : '',
            kepemilikan: kepemilikan,
            ownership_name: item.ownership_name ? String(item.ownership_name).trim() : '',
            ownership_name_2: item.ownership_name_2 ? String(item.ownership_name_2).trim() : '',
            container_ownership_id: item.container_ownership_id || null,
            container_category_id: (item.container_category_id !== null && item.container_category_id !== undefined) ? String(item.container_category_id).trim() : '',
            category_name: item.category_name ? String(item.category_name).trim() : (kepemilikan || ''),
            category_code: item.category_code ? String(item.category_code).trim() : '',
            deskripsi: (item.keterangan && item.keterangan !== '-') ? item.keterangan : '-',
            cy: isCyActive ? 'active' : 'inactive',
            condition: item.condition || (isCyActive ? 'available' : 'depot out'),
            status: statusDisplay,
            receiving_date: recDateStr,
            delivery_date: delDateStr,
            dwell_days_num: dwellDaysNum,
            dwell_days: dwellDaysText,
            duration: dwellDaysText,
            tonase: item.tonase || '-',
            vessel: item.vessel || '-',
            detail_url: '/super/container/' + (item.hash_id || item.encrypted_id || item.id || (idx + 1)) + '/detail',
            edit_url: '/super/container/' + (item.hash_id || item.encrypted_id || item.id || (idx + 1)) + '/edit',
            edit_yard_url: '/super/container/' + (item.hash_id || item.encrypted_id || item.id || (idx + 1)) + '/edit-yard',
        };
    });

    // =========================================================================
    // REALTIME JAVASCRIPT DATATABLES ENGINE (XSS-SAFE & FAST)
    // =========================================================================
    const dtEngine = {
        data: normalizedData,
        filtered: [...normalizedData],
        searchQuery: '',
        filters: {
            ownership: '',
            type: '',
            category: '',
            status: '',
            block: ''
        },
        sortColumn: 'container_number',
        sortDirection: 'asc',
        currentPage: 1,
        pageSize: 10,
        selectedIds: [],

        init() {
            // Bersihkan query string URL (GET method) agar URL tetap bersih tanpa ?status=aktif
            if (window.location.search) {
                try {
                    window.history.replaceState({}, '', window.location.pathname);
                } catch (e) {}
            }

            const statusSelect = document.getElementById('dt-filter-status');
            // Default selalu tampilkan Stok Aktif di Yard saat halaman Stok Kontainer dibuka
            if (statusSelect) statusSelect.value = 'Aktif';
            this.filters.status = 'aktif';

            this.applyFiltersAndSort();
            this.render();
            this.updateBadgeHighlight();
        },

        updateBadgeHighlight() {
            const currentStatus = this.filters.status;
            const badges = {
                'aktif': {
                    el: document.getElementById('quick-badge-aktif'),
                    card: ['ring-2', 'ring-emerald-500', 'border-success-subtle', 'surface-soft-emerald', 'shadow-md'],
                    text: ['text-success'],
                },
                'tidak aktif': {
                    el: document.getElementById('quick-badge-tidak-aktif'),
                    card: ['ring-2', 'ring-rose-500', 'border-danger-subtle', 'surface-soft-rose', 'shadow-md'],
                    text: ['text-danger'],
                },
                'full / loaded': {
                    el: document.getElementById('quick-badge-full'),
                    card: ['ring-2', 'ring-blue-500', 'border-info-subtle', 'surface-soft-cyan', 'shadow-md'],
                    text: ['text-primary'],
                },
                'empty': {
                    el: document.getElementById('quick-badge-empty'),
                    card: ['ring-2', 'ring-gray-400', 'border-secondary-subtle', 'bg-body-tertiary', 'shadow-md'],
                    text: ['text-body-secondary'],
                },
                'under repair': {
                    el: document.getElementById('quick-badge-repair'),
                    card: ['ring-2', 'ring-amber-500', 'border-warning-subtle', 'surface-soft-amber', 'shadow-md'],
                    text: ['text-warning'],
                },
            };

            for (const [key, cfg] of Object.entries(badges)) {
                const el = cfg.el;
                if (!el) continue;
                const countEl = el.querySelector('[data-badge-count]');
                if (currentStatus === key) {
                    el.classList.remove('bg-white');
                    el.classList.add(...cfg.card);
                    if (countEl) {
                        countEl.classList.remove('text-body');
                        countEl.classList.add(...cfg.text);
                    }
                } else {
                    el.classList.remove(...cfg.card);
                    el.classList.add('bg-white');
                    if (countEl) {
                        countEl.classList.remove(...cfg.text);
                        countEl.classList.add('text-body');
                    }
                }
            }

            const subtitleEl = document.getElementById('stock-page-subtitle');
            if (subtitleEl) {
                if (currentStatus === 'aktif') {
                    subtitleEl.innerHTML = `<span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-2 fs-xs fw-bold surface-soft-emerald text-success border-success-subtle"><span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span> Stok Aktif di Yard</span> <span class="ms-1 text-body-secondary">Menampilkan kontainer fisik yang saat ini aktif tersimpan di container yard.</span>`;
                } else if (currentStatus === 'tidak aktif') {
                    subtitleEl.innerHTML = `<span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-2 fs-xs fw-bold surface-soft-rose text-danger border-danger-subtle"><span class="w-1.5 h-1.5 rounded-pill bg-danger text-white"></span> Kontainer Keluar (Out)</span> <span class="ms-1 text-body-secondary">Menampilkan kontainer yang telah keluar dari depo / delivery out.</span>`;
                } else {
                    subtitleEl.innerText = 'Fisik kontainer, posisi penempatan yard blok, dan status kelayakan depo.';
                }
            }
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

            // Simpan status filter di sessionStorage (tanpa query string GET pada URL)
            try {
                if (this.filters.status) {
                    sessionStorage.setItem('container_filter_status', this.filters.status);
                } else {
                    sessionStorage.setItem('container_filter_status', 'all');
                }
            } catch (e) {}

            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
            this.updateBadgeHighlight();
        },

        filterByStatus(statusName) {
            const statusSelect = document.getElementById('dt-filter-status');
            if (statusSelect) {
                statusSelect.value = statusName;
                this.onFilterChange();
            }
        },

        filterByBlock(blockName) {
            this.filters.block = (blockName || '').toLowerCase().trim();
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        resetAllFilters() {
            if (document.getElementById('dt-search-input')) document.getElementById('dt-search-input').value = '';
            if (document.getElementById('dt-filter-ownership')) document.getElementById('dt-filter-ownership').value = '';
            if (document.getElementById('dt-filter-type')) document.getElementById('dt-filter-type').value = '';
            if (document.getElementById('dt-filter-category')) document.getElementById('dt-filter-category').value = '';
            if (document.getElementById('dt-filter-status')) document.getElementById('dt-filter-status').value = '';
            
            const clearBtn = document.getElementById('dt-search-clear');
            if (clearBtn) clearBtn.classList.add('d-none');

            try {
                sessionStorage.removeItem('container_filter_status');
            } catch (e) {}

            this.searchQuery = '';
            this.filters = { ownership: '', type: '', category: '', status: '', block: '' };
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
            this.updateBadgeHighlight();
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
            const fBlock = this.filters.block;

            this.filtered = this.data.filter(item => {
                // Search check
                if (q) {
                    const matchNum = item.container_number.toLowerCase().includes(q);
                    const matchSeal = item.seal.toLowerCase().includes(q);
                    const matchType = item.type_code.toLowerCase().includes(q);
                    const matchCust = item.customer.toLowerCase().includes(q);
                    const matchDepot = item.depot.toLowerCase().includes(q);
                    const matchDesc = item.deskripsi.toLowerCase().includes(q);
                    const matchStatus = item.status.toLowerCase().includes(q);
                    const matchBlock = item.block.toLowerCase().includes(q);
                    if (!matchNum && !matchSeal && !matchType && !matchCust && !matchDepot && !matchDesc && !matchStatus && !matchBlock) {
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

                // Filter Status
                if (fStatus) {
                    if (fStatus === 'aktif') {
                        if (item.cy !== 'active') return false;
                    } else if (fStatus === 'tidak aktif') {
                        if (item.cy !== 'inactive') return false;
                    } else {
                        if (item.status.toLowerCase() !== fStatus) return false;
                    }
                }

                // Filter Block
                if (fBlock) {
                    if (!item.block.toLowerCase().includes(fBlock)) return false;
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
                        <td colspan="9" class="p-0 text-body-secondary">
                            <div class="table-empty-state">
                                <div class="w-12 h-12 rounded-4 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm mb-3">
                                    <i class="fa-solid fa-magnifying-glass fs-5"></i>
                                </div>
                                <h4 class="fw-bold text-body fs-6 mb-1">Tidak Ada Kontainer Ditemukan</h4>
                                <p class="fs-xs text-body-secondary mb-0">Coba sesuaikan kata kunci pencarian atau reset filter di atas.</p>
                                <button type="button" onclick="dtEngine.resetAllFilters()" class="mt-3 px-3 py-2 fs-xs fw-semibold text-indigo surface-soft-indigo border border-primary-subtle rounded-3 cursor-pointer">
                                    <i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                this.syncSelectAllCheckbox();
                this.updateBatchBar();
                return;
            }

            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = Math.min(startIndex + this.pageSize, total);
            const currentSlice = this.filtered.slice(startIndex, endIndex);

            let html = '';
            currentSlice.forEach((item, index) => {
                // Nilai (Grade) Visual Badge dari tabel container_grade di database
                let nilaiBadge = item.grade_badge;

                // Kepemilikan Badge: Menggunakan data dari tabel container_detail yang terkoneksi dengan container_category_id
                let kepemilikanBadge = ``;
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

                // CY (Stok) Status Badge: [ Aktif ] vs [ Tidak Aktif ]
                let cyBadge = ``;
                if (item.cy === 'active') {
                    cyBadge = `<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success border-success-subtle shadow-sm"><i class="fa-solid fa-circle-check fs-2xs text-success"></i> Aktif</span>`;
                } else {
                    cyBadge = `<span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border-secondary-subtle shadow-sm"><i class="fa-solid fa-circle-xmark fs-2xs text-body-secondary"></i> Tidak Aktif</span>`;
                }

                // Status Kontainer Badge (Condition & Dwell Days)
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
                // 1 - 4 hari: abu-abu
                // 5 - 9 hari: kuning
                // 10 hari keatas: merah
                const daysNum = (typeof item.dwell_days_num !== 'undefined' && item.dwell_days_num !== null)
                    ? parseInt(item.dwell_days_num, 10)
                    : (parseInt(String(item.dwell_days || '').replace(/\D+/g, ''), 10) || 0);

                let daysClass = 'border-secondary-subtle text-body-secondary bg-body-tertiary';
                if (daysNum >= 10) {
                    daysClass = 'border-danger-subtle text-danger surface-soft-rose';
                } else if (daysNum >= 5) {
                    daysClass = 'border-warning-subtle text-warning surface-soft-amber';
                }

                const dwellTooltip = item.receiving_date
                    ? (isDepotOut || item.delivery_date
                        ? `Tgl Receiving: ${this.escapeHtml(item.receiving_date)} s/d Tgl Delivery: ${this.escapeHtml(item.delivery_date || '-')}`
                        : `Dihitung dari Tgl Receiving: ${this.escapeHtml(item.receiving_date)} s/d Hari Ini (Belum Delivery)`)
                    : 'Durasi dari tanggal receiving';
                const dwellBadgeHtml = `<span title="${dwellTooltip}" class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-medium border ${daysClass} font-monospace">${this.escapeHtml(item.dwell_days || (daysNum + ' hari'))}</span>`;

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

                const statusBadge = `
                    <div class="d-inline-flex align-items-center gap-2 flex-wrap">
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-medium border ${condClass}">${this.escapeHtml(condLabel)}</span>
                        ${dwellBadgeHtml}
                    </div>
                `;

                const isChecked = this.selectedIds.includes(String(item.id));
                html += `
                    <tr class="${isChecked ? 'surface-soft-indigo' : ''}">
                        <!-- Checkbox -->
                        <td class="text-center py-3 ps-3 pe-2">
                            <input type="checkbox"
                                   value="${this.escapeHtml(item.id)}"
                                   ${isChecked ? 'checked' : ''}
                                   onchange="dtEngine.toggleRowSelection(this.value, this.checked)"
                                   aria-label="Pilih kontainer ${this.escapeHtml(item.container_number)}"
                                   class="dt-row-checkbox border w-4 h-4 rounded-2 border-secondary-subtle text-indigo cursor-pointer">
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
                                <span class="fw-bold">${this.escapeHtml(item.customer_short_name || item.ownership || item.customer || '-')}</span>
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

                        <!-- CY (Stok) -->
                        <td class="text-nowrap px-3 py-3 text-center">
                            ${cyBadge}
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
            this.syncSelectAllCheckbox();
            this.updateBatchBar();
        },

        toggleRowSelection(id, checked) {
            const strId = String(id);
            if (checked) {
                if (!this.selectedIds.includes(strId)) {
                    this.selectedIds.push(strId);
                }
            } else {
                this.selectedIds = this.selectedIds.filter(i => i !== strId);
            }
            this.syncSelectAllCheckbox();
            this.updateBatchBar();
        },

        toggleSelectAll(checked) {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const currentSlice = this.filtered.slice(startIndex, startIndex + this.pageSize);
            if (checked) {
                currentSlice.forEach(item => {
                    const strId = String(item.id);
                    if (!this.selectedIds.includes(strId)) {
                        this.selectedIds.push(strId);
                    }
                });
            } else {
                const sliceIds = new Set(currentSlice.map(i => String(i.id)));
                this.selectedIds = this.selectedIds.filter(id => !sliceIds.has(id));
            }
            this.renderTable();
        },

        selectAllFiltered() {
            if (!this.filtered.length) return;
            this.selectedIds = this.filtered.map(item => String(item.id));
            this.renderTable();
        },

        clearSelection() {
            this.selectedIds = [];
            this.renderTable();
        },

        syncSelectAllCheckbox() {
            const selectAllEl = document.getElementById('dt-select-all');
            if (!selectAllEl) return;
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const currentSlice = this.filtered.slice(startIndex, startIndex + this.pageSize);
            selectAllEl.disabled = currentSlice.length === 0;
            selectAllEl.checked = currentSlice.length > 0 && currentSlice.every(i => this.selectedIds.includes(String(i.id)));
        },

        updateBatchBar() {
            const bar = document.getElementById('stock-batch-bar');
            const countEl = document.getElementById('stock-selected-count');
            const btn = document.getElementById('stock-deactivate-btn');
            const btnCount = document.getElementById('stock-deactivate-btn-count');
            const selectAllBtn = document.getElementById('stock-select-all-btn');
            const count = this.selectedIds.length;
            const hasFilteredData = this.filtered.length > 0;

            if (countEl) countEl.innerText = count;
            if (btnCount) btnCount.innerText = count;

            if (bar) {
                bar.classList.toggle('d-none', count === 0);
            }
            if (selectAllBtn) {
                selectAllBtn.disabled = !hasFilteredData;
                selectAllBtn.classList.toggle('opacity-50', !hasFilteredData);
                selectAllBtn.classList.toggle('cursor-pointer', hasFilteredData);
                selectAllBtn.style.cursor = hasFilteredData ? 'pointer' : 'not-allowed';
                selectAllBtn.title = hasFilteredData
                    ? `Pilih semua ${this.filtered.length} kontainer yang tampil`
                    : 'Tidak ada data yang tampil untuk dipilih';
            }
            if (btn) {
                const hasSelection = count > 0;
                btn.disabled = !hasSelection;
                btn.classList.toggle('opacity-50', !hasSelection);
                btn.classList.toggle('cursor-pointer', hasSelection);
                btn.style.cursor = hasSelection ? 'pointer' : 'not-allowed';
                btn.title = hasSelection
                    ? `Nonaktifkan ${count} kontainer terpilih`
                    : 'Pilih minimal satu kontainer untuk menonaktifkan';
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
                        <button type="button" class="px-2 py-1 fs-xs fw-bold rounded-2 border-primary-subtle text-indigo surface-soft-indigo cursor-default">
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
                        icon.innerHTML = `<i class="fa-solid fa-sort-up text-indigo fs-xs"></i>`;
                    } else {
                        icon.innerHTML = `<i class="fa-solid fa-sort-down text-indigo fs-xs"></i>`;
                    }
                } else {
                    icon.innerHTML = `<i class="fa-solid fa-sort fs-2xs text-light"></i>`;
                }
            });
        }
    };

    // Initialize Realtime Engine on DOM Ready
    document.addEventListener('DOMContentLoaded', () => {
        dtEngine.init();
    });

    // Modal Helpers
    function openImportMasterModal() {
        document.getElementById('importMasterModal')?.classList.remove('d-none');
    }

    function closeImportMasterModal() {
        document.getElementById('importMasterModal')?.classList.add('d-none');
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

    function openStockDeactivateModal() {
        const targetIds = [...dtEngine.selectedIds];

        if (!targetIds.length) {
            return;
        }

        const modal = document.getElementById('stockDeactivateConfirmModal');
        const titleEl = document.getElementById('stock-deactivate-title');
        const descEl = document.getElementById('stock-deactivate-desc');
        const idsInput = document.getElementById('stock-deactivate-ids');

        if (idsInput) idsInput.value = JSON.stringify(targetIds);
        if (titleEl) {
            titleEl.innerText = `Nonaktifkan ${targetIds.length} Kontainer Terpilih?`;
        }
        if (descEl) {
            descEl.innerHTML = `Sebanyak <strong>${targetIds.length} kontainer</strong> akan diubah statusnya menjadi <strong>Tidak Aktif (Depot Out / CY Inactive)</strong>.`;
        }
        if (modal) modal.classList.remove('d-none');
    }

    function closeStockDeactivateModal() {
        const modal = document.getElementById('stockDeactivateConfirmModal');
        if (modal) modal.classList.add('d-none');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.super-main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\depo\resources\views/super/container_stock.blade.php ENDPATH**/ ?>