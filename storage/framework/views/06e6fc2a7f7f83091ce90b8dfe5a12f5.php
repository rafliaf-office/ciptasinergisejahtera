<?php $__env->startSection('super_content'); ?>
<div class="bs-stack-4 pb-3">
    <!-- Top Header & Breadcrumb -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="<?php echo e(route('super.dashboard'), false); ?>" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="<?php echo e(route('super.container'), false); ?>" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-indigo">Size & Jenis Kontainer</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-500/20">
                    <i class="fa-solid fa-ruler-combined fs-5"></i>
                </div>
                <span>Master Data Size & Jenis Kontainer</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Klasifikasi standar ISO, dimensi fisik presisi (20_GP, 40_HC, dll.), kapasitas kubikasi/tonase muatan, serta sinkronisasi data riil unit di database depo.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="<?php echo e(route('super.container'), false); ?>" class="px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body-secondary fw-semibold fs-xs d-flex align-items-center gap-2">
                <i class="fa-solid fa-boxes-stacked fs-xs text-indigo"></i>
                <span>Ringkasan Master</span>
            </a>
            <button type="button" onclick="openAddTypeModal()" class="px-3 py-2 rounded-3 btn-indigo text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Tipe Baru</span>
            </button>
        </div>
    </div>

    <!-- Flash Alert Messages -->
    <?php if(isset($errors) && $errors->any()): ?>
    <div class="p-3 rounded-4 surface-soft-rose border-danger-subtle text-danger fs-sm shadow-sm">
        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
            <i class="fa-solid fa-triangle-exclamation text-danger"></i>
            <span>Terdapat beberapa kesalahan input:</span>
        </div>
        <ul class="bs-stack-1 fs-xs ms-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error, false); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- 4 KPI Stat Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- 1. Total Jenis & Standar ISO -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Standar Tipe & Size</span>
                    <span class="fs-3 fw-bold text-body mt-1 d-block"><?php echo e($kpi['total_types'], false); ?> Tipe</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-ruler-combined"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Tipe Aktif Beroperasi</span>
                <span class="d-inline-flex align-items-center gap-1 fw-bold text-indigo">
                    <span class="w-2 h-2 rounded-pill btn-indigo"></span>
                    <?php echo e($kpi['active_types'], false); ?> dari <?php echo e($kpi['total_types'], false); ?>

                </span>
            </div>
        </div>

        <!-- 2. Total Unit di Database MySQL -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Total Unit di Database</span>
                    <span class="fs-3 fw-bold text-primary mt-1 d-block"><?php echo e(number_format($kpi['total_db_containers']), false); ?> Unit</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-cubes-stacked"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Stok Aktif Yard</span>
                <span class="fw-bold text-body-secondary"><?php echo e(number_format($kpi['active_yard_containers']), false); ?> Unit (CY Active)</span>
            </div>
        </div>

        <!-- 3. Yard Space Occupation (TEUs) -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Kapasitas Muat TEUs</span>
                    <span class="fs-3 fw-bold text-success mt-1 d-block"><?php echo e(number_format($kpi['total_teus']), false); ?> TEUs</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Faktor Konversi TEU</span>
                <span class="fw-bold text-success">20'=1 | 40'=2 | 45'=2.25</span>
            </div>
        </div>

        <!-- 4. Dominasi Ukuran Terbanyak -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Ukuran Terbanyak</span>
                    <span class="fs-3 fw-bold text-indigo mt-1 d-block"><?php echo e($kpi['most_used_code'], false); ?></span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-trophy"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Populasi di Database</span>
                <span class="fw-bold text-indigo"><?php echo e(number_format($kpi['most_used_count']), false); ?> Unit</span>
            </div>
        </div>
    </div>

    <!-- Visual Comparison & Dimension Guide Banner -->
    <div class="rounded-4 p-3 text-white border-primary-subtle shadow-lg overflow-hidden position-relative">
        <div class="position-absolute -right-10 -bottom-10 opacity-10 text-indigo text-9xl pe-none">
            <i class="fa-solid fa-boxes-stacked"></i>
        </div>
        <div class="position-relative z-10 d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="max-w-2xl bs-stack-2">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill btn-indigo border-primary-subtle text-indigo fs-xs fw-semibold">
                    <i class="fa-solid fa-lightbulb text-warning"></i>
                    <span>Panduan Standar Ukuran Depo</span>
                </div>
                <h3 class="fs-4 fw-bold text-white">
                    Perbedaan Utama: Standard 20_GP, 40_GP vs High-Cube 40_HC
                </h3>
                <p class="fs-xs text-light lh-lg">
                    Kontainer <strong>40_HC (High Cube)</strong> memiliki ketinggian <strong>9 ft 6 in (2.89 m)</strong> atau 1 kaki (30 cm) lebih tinggi dibanding kontainer standard <strong>20_GP / 40_GP (8 ft 6 in / 2.59 m)</strong>, memberikan kapasitas volume ekstra hingga <strong>76.4 CBM</strong> untuk muatan ringan bervolume tinggi.
                </p>
            </div>
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3 flex-shrink-0">
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <span class="fs-2xs text-uppercase fw-bold text-indigo d-block">20_GP (Standard)</span>
                    <span class="fs-5 fw-bold text-white d-block mt-1">33.2 CBM</span>
                    <span class="fs-2xs text-light">1 TEU • 28.2 Ton Max</span>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border-primary-subtle text-center">
                    <span class="fs-2xs text-uppercase fw-bold text-info d-block">40_HC (High Cube)</span>
                    <span class="fs-5 fw-bold text-white d-block mt-1">76.4 CBM</span>
                    <span class="fs-2xs text-info">2 TEUs • +30cm Tinggi</span>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center bs-col-span-2 bs-sm-col-span-1">
                    <span class="fs-2xs text-uppercase fw-bold text-success d-block">40_GP (Standard)</span>
                    <span class="fs-5 fw-bold text-white d-block mt-1">67.7 CBM</span>
                    <span class="fs-2xs text-light">2 TEUs • 26.7 Ton Max</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Toolbar, Search & View Switcher -->
    <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <!-- Size Category Filters -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php
                $sizeLabels = [
                    'all' => 'Semua Ukuran',
                    '20ft' => "20 Feet (20_GP, 20_RF, 20_OT)",
                    '40ft' => "40 Feet (40_HC, 40_GP, 40_HR)",
                    '45ft' => "45 Feet (45_HC)",
                    '21ft' => "21 Feet (Domestik)",
                ];
            ?>
            <?php $__currentLoopData = $availableSizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('super.container_sizes', ['size' => $sOpt, 'status' => request('status', 'all'), 'search' => request('search')]), false); ?>" 
                   class="px-3 py-2 rounded-3 fs-xs fw-bold <?php echo e($currentSize === $sOpt ? 'btn-indigo text-white shadow-sm shadow-indigo-500/30' : 'bg-body-tertiary text-body-secondary', false); ?>">
                    <?php echo e($sizeLabels[$sOpt] ?? strtoupper($sOpt), false); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Search & View Mode Switcher -->
        <div class="d-flex align-items-center gap-3">
            <div class="position-relative w-100 w-64">
                <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 fs-xs text-body-secondary"></i>
                <input autocomplete="off" type="text" id="searchInput" onkeyup="filterContainerCards()" placeholder="Cari kode (20_GP, 40_HC), komoditas..." 
                       value="<?php echo e($search, false); ?>"
                       class="w-100 ps-3 pe-3 py-2 fs-xs rounded-3 bg-body-tertiary border-secondary-subtle text-body">
            </div>

            <div class="d-flex align-items-center rounded-3 bg-body-tertiary p-1 border-secondary-subtle flex-shrink-0">
                <button type="button" onclick="switchView('grid')" id="btnViewGrid" class="px-2 py-2 rounded-3 fs-xs fw-bold bg-body text-indigo shadow-sm" title="Tampilan Kartu Grid">
                    <i class="fa-solid fa-grid-2"></i>
                </button>
                <button type="button" onclick="switchView('table')" id="btnViewTable" class="px-2 py-2 rounded-3 fs-xs fw-bold text-body-secondary" title="Tampilan Tabel Spesifikasi">
                    <i class="fa-solid fa-table-list"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- VIEW 1: GRID CARDS VIEW (DEFAULT) -->
    <!-- ===================================================================== -->
    <div id="gridContainer" class="d-grid bs-cols-1 bs-md-cols-2 bs-xl-cols-3 gap-3">
        <?php $__empty_1 = true; $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $badgeColor = $type->badge_color ?? 'blue';
            $colorClasses = match($badgeColor) {
                'indigo' => [
                    'border' => 'border-primary-subtle',
                    'header_bg' => 'surface-soft-indigo',
                    'badge' => 'surface-soft-indigo text-indigo border-primary-subtle',
                    'icon_bg' => 'btn-indigo text-white shadow-indigo-500/20',
                    'accent_text' => 'text-indigo',
                    'btn' => 'btn-indigo text-white',
                ],
                'cyan' => [
                    'border' => 'border-info-subtle',
                    'header_bg' => 'surface-soft-cyan',
                    'badge' => 'surface-soft-cyan text-info border-info-subtle',
                    'icon_bg' => 'bg-info text-white shadow-cyan-500/20',
                    'accent_text' => 'text-info',
                    'btn' => 'bg-info text-white',
                ],
                'teal' => [
                    'border' => 'border-success-subtle',
                    'header_bg' => 'surface-soft-emerald',
                    'badge' => 'surface-soft-emerald text-success border-success-subtle',
                    'icon_bg' => 'bg-success text-white shadow-teal-500/20',
                    'accent_text' => 'text-success',
                    'btn' => 'bg-success text-white',
                ],
                'emerald' => [
                    'border' => 'border-success-subtle',
                    'header_bg' => 'surface-soft-emerald',
                    'badge' => 'surface-soft-emerald text-success border-success-subtle',
                    'icon_bg' => 'bg-success text-white shadow-emerald-500/20',
                    'accent_text' => 'text-success',
                    'btn' => 'bg-success text-white',
                ],
                'amber' => [
                    'border' => 'border-warning-subtle',
                    'header_bg' => 'surface-soft-amber',
                    'badge' => 'surface-soft-amber text-warning border-warning-subtle',
                    'icon_bg' => 'btn-amber text-white shadow-amber-500/20',
                    'accent_text' => 'text-warning',
                    'btn' => 'btn-amber text-white',
                ],
                'rose' => [
                    'border' => 'border-danger-subtle',
                    'header_bg' => 'surface-soft-rose',
                    'badge' => 'surface-soft-rose text-danger border-danger-subtle',
                    'icon_bg' => 'bg-danger text-white shadow-rose-500/20',
                    'accent_text' => 'text-danger',
                    'btn' => 'bg-danger text-white',
                ],
                'purple' => [
                    'border' => 'border-primary-subtle',
                    'header_bg' => 'surface-soft-indigo',
                    'badge' => 'surface-soft-indigo text-indigo border-primary-subtle',
                    'icon_bg' => 'btn-indigo text-white shadow-purple-500/20',
                    'accent_text' => 'text-indigo',
                    'btn' => 'btn-indigo text-white',
                ],
                'orange' => [
                    'border' => 'border-warning-subtle',
                    'header_bg' => 'surface-soft-amber',
                    'badge' => 'surface-soft-amber text-warning border-warning-subtle',
                    'icon_bg' => 'btn-amber text-white shadow-orange-500/20',
                    'accent_text' => 'text-warning',
                    'btn' => 'btn-amber text-white',
                ],
                default => [
                    'border' => 'border-info-subtle',
                    'header_bg' => 'surface-soft-cyan',
                    'badge' => 'surface-soft-cyan text-primary border-info-subtle',
                    'icon_bg' => 'bg-primary text-white shadow-blue-500/20',
                    'accent_text' => 'text-primary',
                    'btn' => 'bg-primary text-white',
                ]
            };
        ?>

        <div class="type-card bg-body rounded-4 border <?php echo e($colorClasses['border'], false); ?> shadow-sm d-flex flex-column justify-content-between overflow-hidden group"
             data-code="<?php echo e(strtolower($type->code), false); ?>" 
             data-name="<?php echo e(strtolower($type->name), false); ?>"
             data-iso="<?php echo e(strtolower($type->iso_type_code ?? ''), false); ?>"
             data-cargo="<?php echo e(strtolower($type->cargo_suitability ?? ''), false); ?>">
            
            <!-- Card Header -->
            <div class="p-3 <?php echo e($colorClasses['header_bg'], false); ?> border-bottom <?php echo e($colorClasses['border'], false); ?> d-flex align-items-start justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-4 <?php echo e($colorClasses['icon_bg'], false); ?> shadow d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                        <i class="fa-solid <?php echo e($type->icon ?: 'fa-cube', false); ?>"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-6 fw-bold text-body"><?php echo e($type->code, false); ?></span>
                            <span class="fs-2xs fw-bold px-2 py-1 rounded-2 <?php echo e($colorClasses['badge'], false); ?>">
                                <?php echo e($type->size_category, false); ?>

                            </span>
                        </div>
                        <span class="fs-xs text-body-secondary fw-medium d-block mt-1">
                            ISO: <?php echo e($type->iso_type_code ?: '-', false); ?> • <?php echo e($type->teus, false); ?> TEU
                        </span>
                    </div>
                </div>

                <!-- Active status badge / switch -->
                <div class="d-flex align-items-center gap-2">
                    <?php if($type->is_active): ?>
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border-success-subtle">
                        <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                        Aktif
                    </span>
                    <?php else: ?>
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary border-secondary-subtle">
                        Nonaktif
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Card Body: Technical Specs Grid -->
            <div class="p-3 bs-stack-3 flex-grow-1 d-flex flex-column justify-content-between">
                <div>
                    <h4 class="fs-sm fw-bold text-body line-clamp-1 mb-1"><?php echo e($type->name, false); ?></h4>
                    <p class="fs-xs text-body-secondary line-clamp-2 lh-lg"><?php echo e($type->description, false); ?></p>
                </div>

                <!-- 4 Quick Key Metrics -->
                <div class="d-grid bs-cols-2 gap-2 bg-body-tertiary p-3 rounded-4 border-secondary-subtle">
                    <div>
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Kapasitas Volume</span>
                        <span class="fs-xs fw-bold text-body d-block mt-1"><?php echo e($type->cubic_capacity_cbm ?: '-', false); ?></span>
                    </div>
                    <div>
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Max Payload</span>
                        <span class="fs-xs fw-bold text-body d-block mt-1"><?php echo e($type->max_payload ?: '-', false); ?></span>
                    </div>
                    <div>
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Dimensi Luar (P x L x T)</span>
                        <span class="fs-xs fw-semibold text-body-secondary d-block mt-1 text-truncate" title="<?php echo e($type->external_dimensions, false); ?>"><?php echo e($type->external_dimensions ?: '-', false); ?></span>
                    </div>
                    <div>
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Berat Kosong (Tare)</span>
                        <span class="fs-xs fw-semibold text-body-secondary d-block mt-1"><?php echo e($type->tare_weight ?: '-', false); ?></span>
                    </div>
                </div>

                <!-- Database Real-Time Counter Bar -->
                <div class="p-3 rounded-4 surface-soft-indigo border-primary-subtle">
                    <div class="d-flex align-items-center justify-content-between fs-xs mb-2">
                        <span class="fw-bold text-body-secondary d-flex align-items-center gap-2">
                            <i class="fa-solid fa-database text-indigo fs-2xs"></i>
                            Data di Database:
                        </span>
                        <span class="fw-bold text-indigo">
                            <?php echo e(number_format((float)($type->live_total ?? 0)), false); ?> Unit
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2 fs-2xs fw-semibold text-body-secondary">
                        <span class="px-2 py-1 rounded-2 bg-body border-secondary-subtle">Empty: <strong><?php echo e(number_format((float)($type->live_empty ?? 0)), false); ?></strong></span>
                        <span class="px-2 py-1 rounded-2 bg-body border-secondary-subtle">Full: <strong><?php echo e(number_format((float)($type->live_full ?? 0)), false); ?></strong></span>
                        <span class="px-2 py-1 rounded-2 bg-body border-secondary-subtle">Yard: <strong><?php echo e(number_format((float)($type->live_active_yard ?? 0)), false); ?></strong></span>
                    </div>
                </div>
            </div>

            <!-- Card Footer: Action Buttons -->
            <div class="p-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                <a href="<?php echo e(route('super.container_type_detail', $type->type_id), false); ?>" class="flex-grow-1 py-2 px-3 rounded-3 <?php echo e($colorClasses['btn'], false); ?> fw-bold fs-xs d-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-info fs-xs"></i>
                    <span>Keterangan Detail</span>
                </a>
                <a href="<?php echo e(route('super.container_type_edit', $type->type_id), false); ?>" class="p-2 rounded-3 bg-body text-body-secondary border-secondary-subtle fs-xs" title="Edit Spesifikasi">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <button type="button" onclick="openDeleteTypeModal('<?php echo e($type->type_id, false); ?>', '<?php echo e(addslashes($type->code), false); ?>', '<?php echo e(addslashes($type->name), false); ?>')" class="p-2 rounded-3 bg-body text-danger border-secondary-subtle fs-xs" title="Hapus Tipe">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bs-col-span-full py-3 text-center bg-body rounded-4 border-secondary-subtle p-3">
            <div class="w-16 h-16 rounded-4 bg-body-tertiary d-flex align-items-center justify-content-center mx-auto text-body-secondary fs-3 mb-3">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="fs-6 fw-bold text-body">Tidak ada data ukuran/tipe kontainer ditemukan</h3>
            <p class="fs-xs text-body-secondary mt-1">Coba sesuaikan kata kunci pencarian atau tambah data tipe kontainer baru.</p>
            <button type="button" onclick="openAddTypeModal()" class="mt-3 px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Tambah Tipe Kontainer
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- ===================================================================== -->
    <!-- VIEW 2: COMPREHENSIVE TABLE VIEW (HIDDEN BY DEFAULT) -->
    <!-- ===================================================================== -->
    <div id="tableContainer" class="d-none bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-100 text-start fs-xs">
                <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase fs-2xs border-bottom border-secondary-subtle">
                    <tr>
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Kode & Tipe</th>
                        <th class="py-3 px-3">Size & ISO</th>
                        <th class="py-3 px-3">Dimensi Luar (P x L x T)</th>
                        <th class="py-3 px-3">Volume (CBM)</th>
                        <th class="py-3 px-3">Max Payload / Gross</th>
                        <th class="py-3 px-3">TEUs</th>
                        <th class="py-3 px-3">Unit di DB</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y text-body-secondary">
                    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="">
                        <td class="py-3 px-3 fw-semibold text-body-secondary"><?php echo e($idx + 1, false); ?></td>
                        <td class="py-3 px-3 fw-bold text-body">
                            <div class="d-flex align-items-center gap-2">
                                <span class="px-2 py-1 rounded-3 surface-soft-indigo text-indigo fw-bold"><?php echo e($type->code, false); ?></span>
                                <span class="fw-semibold"><?php echo e($type->name, false); ?></span>
                            </div>
                        </td>
                        <td class="py-3 px-3">
                            <span class="fw-bold text-body"><?php echo e($type->size_category, false); ?></span>
                            <span class="fs-2xs text-body-secondary d-block"><?php echo e($type->iso_type_code ?: '-', false); ?></span>
                        </td>
                        <td class="py-3 px-3 fw-medium"><?php echo e($type->external_dimensions ?: '-', false); ?></td>
                        <td class="py-3 px-3 fw-bold text-indigo"><?php echo e($type->cubic_capacity_cbm ?: '-', false); ?></td>
                        <td class="py-3 px-3">
                            <span class="fw-bold text-body"><?php echo e($type->max_payload ?: '-', false); ?></span>
                            <span class="fs-2xs text-body-secondary d-block">Gross: <?php echo e($type->max_gross_weight ?: '-', false); ?></span>
                        </td>
                        <td class="py-3 px-3 fw-bold text-body"><?php echo e($type->teus, false); ?></td>
                        <td class="py-3 px-3">
                            <span class="d-inline-flex align-items-center gap-1 fw-bold text-indigo">
                                <i class="fa-solid fa-cube fs-2xs"></i>
                                <?php echo e(number_format((float)($type->live_total ?? 0)), false); ?>

                            </span>
                        </td>
                        <td class="py-3 px-3">
                            <?php if($type->is_active): ?>
                                <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success">Aktif</span>
                            <?php else: ?>
                                <span class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <a href="<?php echo e(route('super.container_type_detail', $type->type_id), false); ?>" class="p-2 rounded-3 surface-soft-indigo text-indigo" title="Lihat Detail">
                                    <i class="fa-solid fa-eye fs-xs"></i>
                                </a>
                                <a href="<?php echo e(route('super.container_type_edit', $type->type_id), false); ?>" class="p-2 rounded-3 bg-body-tertiary text-body-secondary" title="Edit">
                                    <i class="fa-solid fa-pen fs-xs"></i>
                                </a>
                                <button type="button" onclick="openDeleteTypeModal('<?php echo e($type->type_id, false); ?>', '<?php echo e(addslashes($type->code), false); ?>', '<?php echo e(addslashes($type->name), false); ?>')" class="p-2 rounded-3 surface-soft-rose text-danger" title="Hapus Tipe">
                                    <i class="fa-solid fa-trash-can fs-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 1: INTERACTIVE DETAIL SPESIFIKASI & UNIT KONTAINER (TABBED) -->
<!-- ========================================================================= -->
<div id="modalDetailType" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs d-none align-items-center justify-content-center p-3">
    <div class="bg-body rounded-4 border-secondary-subtle shadow-lg w-100 max-w-4xl max-h-[90vh] d-flex flex-column overflow-hidden animate-in zoom-in-95">
        
        <!-- Modal Header -->
        <div class="p-3 text-white d-flex align-items-center justify-content-between border-bottom border-secondary-subtle">
            <div class="d-flex align-items-center gap-3">
                <div id="detailIconContainer" class="w-12 h-12 rounded-4 btn-indigo d-flex align-items-center justify-content-center fs-4 text-white shadow-lg">
                    <i id="detailIcon" class="fa-solid fa-cube"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 id="detailCode" class="fs-4 fw-bold text-white">20_GP</h3>
                        <span id="detailBadgeSize" class="fs-xs px-2 py-1 rounded-2 fw-bold btn-indigo text-indigo border-primary-subtle">20ft</span>
                        <span id="detailIsoCode" class="fs-xs text-light">ISO: 22G1</span>
                    </div>
                    <p id="detailName" class="fs-xs text-light fw-medium mt-1">20ft General Purpose (Standard Dry)</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('modalDetailType')" class="w-8 h-8 rounded-3 bg-body text-white d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Detail Tabs Header -->
        <div class="px-3 pt-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center gap-3 fs-xs fw-bold overflow-x-auto">
            <button type="button" onclick="switchDetailTab('tab-detail-specs')" id="btn-tab-detail-specs" class="border detail-tab-btn py-3 px-2 border-b-2 border-primary-subtle text-indigo d-flex align-items-center gap-2">
                <i class="fa-solid fa-ruler-combined"></i>
                <span>Spesifikasi & Dimensi</span>
            </button>
            <button type="button" onclick="switchDetailTab('tab-detail-cargo')" id="btn-tab-detail-cargo" class="detail-tab-btn py-3 px-2 border-b-2 border-transparent text-body-secondary d-flex align-items-center gap-2">
                <i class="fa-solid fa-box-open"></i>
                <span>Peruntukan Muatan</span>
            </button>
            <button type="button" onclick="switchDetailTab('tab-detail-units')" id="btn-tab-detail-units" class="detail-tab-btn py-3 px-2 border-b-2 border-transparent text-body-secondary d-flex align-items-center gap-2">
                <i class="fa-solid fa-cubes"></i>
                <span>Unit di Database</span>
                <span id="detailUnitCountBadge" class="px-2 py-1 rounded-pill surface-soft-indigo text-indigo fw-bold fs-2xs">0</span>
            </button>
            <button type="button" onclick="switchDetailTab('tab-detail-handling')" id="btn-tab-detail-handling" class="detail-tab-btn py-3 px-2 border-b-2 border-transparent text-body-secondary d-flex align-items-center gap-2">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Panduan Yard & Safety</span>
            </button>
        </div>

        <!-- Modal Body Content -->
        <div class="p-3 overflow-y-auto max-h-[60vh] bs-stack-4">
            
            <!-- TAB 1: SPESIFIKASI TEKNIS & DIMENSI -->
            <div id="tab-detail-specs" class="detail-tab-pane bs-stack-4">
                <!-- 6 Major Metric Highlights -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <div class="p-3 rounded-4 surface-soft-indigo border-primary-subtle">
                        <span class="fs-2xs text-uppercase fw-bold text-indigo d-block">Kapasitas Kubikasi (CBM)</span>
                        <span id="detailCbm" class="fs-6 fw-bold text-body mt-1 d-block">33.2 CBM</span>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Volume Ruang Bersih</span>
                    </div>
                    <div class="p-3 rounded-4 surface-soft-emerald border-success-subtle">
                        <span class="fs-2xs text-uppercase fw-bold text-success d-block">Max Net Payload</span>
                        <span id="detailMaxPayload" class="fs-6 fw-bold text-body mt-1 d-block">28,250 kg</span>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Beban Muatan Maksimal</span>
                    </div>
                    <div class="p-3 rounded-4 surface-soft-cyan border-info-subtle">
                        <span class="fs-2xs text-uppercase fw-bold text-primary d-block">Max Gross Weight</span>
                        <span id="detailMaxGross" class="fs-6 fw-bold text-body mt-1 d-block">30,480 kg</span>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Berat Total Bersama Unit</span>
                    </div>
                    <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Berat Kosong (Tare)</span>
                        <span id="detailTareWeight" class="fs-6 fw-bold text-body mt-1 d-block">2,230 kg</span>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Berat Kosong Struktur Baja</span>
                    </div>
                    <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Faktor TEU</span>
                        <span id="detailTeus" class="fs-6 fw-bold text-body mt-1 d-block">1.00 TEU</span>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Twenty-Foot Equivalent</span>
                    </div>
                    <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
                        <span class="fs-2xs text-uppercase fw-bold text-body-secondary d-block">Ukuran Bukaan Pintu</span>
                        <span id="detailDoorOpening" class="fs-xs fw-bold text-body mt-1 d-block text-truncate">2.34m x 2.28m</span>
                        <span class="fs-2xs text-body-secondary mt-1 d-block">Lebar x Tinggi Pintu</span>
                    </div>
                </div>

                <!-- Detailed Measurement Table -->
                <div class="rounded-4 border-secondary-subtle overflow-hidden">
                    <div class="p-3 bg-body-tertiary fw-bold fs-xs text-body border-bottom border-secondary-subtle d-flex align-items-center gap-2">
                        <i class="fa-solid fa-arrows-to-dot text-indigo"></i>
                        <span>Ukuran Fisik Presisi (Metrik & Imperial)</span>
                    </div>
                    <div class="p-3 d-grid bs-cols-1 bs-md-cols-2 gap-3 fs-xs">
                        <div class="bs-stack-2">
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Dimensi Luar (External)</span>
                                <span id="detailExtDim" class="fw-bold text-body text-end">6.058m x 2.438m x 2.591m</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Panjang / Panjang Kaki</span>
                                <span id="detailLength" class="fw-bold text-body">20 ft (6.06 m)</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-body-secondary">Lebar Luar</span>
                                <span id="detailWidth" class="fw-bold text-body">8 ft (2.44 m)</span>
                            </div>
                        </div>
                        <div class="bs-stack-2">
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Dimensi Dalam (Internal)</span>
                                <span id="detailIntDim" class="fw-bold text-body text-end">5.898m x 2.352m x 2.393m</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Tinggi Kontainer</span>
                                <span id="detailHeight" class="fw-bold text-body">8 ft 6 in (2.59 m)</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-body-secondary">Standar Sertifikasi</span>
                                <span class="fw-bold text-success">ISO 6346 / CSC Approved</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PERUNTUKAN MUATAN & KOMODITAS -->
            <div id="tab-detail-cargo" class="detail-tab-pane d-none bs-stack-3">
                <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle bs-stack-3">
                    <h4 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-boxes-packing text-indigo"></i>
                        <span>Karakteristik & Jenis Kargo yang Sesuai</span>
                    </h4>
                    <p id="detailCargoSuitability" class="fs-xs text-body-secondary lh-lg">
                        General dry cargo, barang dalam karton/pallet, tekstil, mesin ringan, komoditas kering umum, semen kemasan, biji-bijian, dan suku cadang industri.
                    </p>
                </div>

                <div class="p-3 rounded-4 surface-soft-amber border-warning-subtle bs-stack-2">
                    <h4 class="fs-xs fw-bold text-warning d-flex align-items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                        <span>Batasan & Ketentuan Pengangkutan</span>
                    </h4>
                    <ul class="fs-xs text-amber-800/90 bs-stack-1 ms-1">
                        <li>Dilarang melebihi berat muatan payload maksimum yang tertera pada CSC plate.</li>
                        <li>Distribusi beban wajib merata di atas lantai lantai kayu lapis/baja tanpa titik tumpu terkonsentrasi tunggal.</li>
                        <li>Wajib menggunakan lashing/dunnage bag untuk mencegah pergeseran kargo selama pelayaran laut.</li>
                    </ul>
                </div>
            </div>

            <!-- TAB 3: UNIT DI DATABASE DEPO -->
            <div id="tab-detail-units" class="detail-tab-pane d-none bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="fs-sm fw-bold text-body">Daftar Kontainer Terdaftar di Database</h4>
                        <p class="fs-xs text-body-secondary">Unit kontainer yang saat ini tersimpan di sistem Depo CSS dengan spesifikasi ukuran ini.</p>
                    </div>
                    <span id="detailTotalDbUnits" class="px-3 py-1 rounded-3 surface-soft-indigo text-indigo fw-bold fs-xs">
                        0 Unit
                    </span>
                </div>

                <div class="rounded-4 border-secondary-subtle overflow-hidden max-h-72 overflow-y-auto">
                    <table class="w-100 text-start fs-xs">
                        <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase fs-2xs sticky-top top-0">
                            <tr>
                                <th class="py-2 px-3">No Kontainer</th>
                                <th class="py-2 px-3">Customer</th>
                                <th class="py-2 px-3">Status</th>
                                <th class="py-2 px-3">Lokasi Yard</th>
                                <th class="py-2 px-3">Grade</th>
                            </tr>
                        </thead>
                        <tbody id="detailUnitsTableBody" class="bs-divide-y text-body-secondary">
                            <tr>
                                <td colspan="5" class="py-3 text-center text-body-secondary">Memuat data kontainer...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 4: PANDUAN YARD & SAFETY -->
            <div id="tab-detail-handling" class="detail-tab-pane d-none bs-stack-3">
                <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle bs-stack-3">
                    <h4 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-helmet-safety text-warning"></i>
                        <span>Petunjuk Penanganan & Stacking Yard</span>
                    </h4>
                    <p id="detailHandlingNotes" class="fs-xs text-body-secondary lh-lg">
                        Dilengkapi forklift pocket standar. Daya tumpuk (stacking capacity) hingga 8-9 tier di yard depo dengan perkerasan beton standar ISO.
                    </p>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div class="p-3 rounded-4 surface-soft-indigo border-primary-subtle">
                        <span class="fs-xs fw-bold text-indigo d-block mb-1">Equipment Penanganan</span>
                        <p class="fs-xs text-body-secondary">Reach Stacker 45T, RTG Spreader 20'/40' Telescopic, Side Loader & Heavy Forklift.</p>
                    </div>
                    <div class="p-3 rounded-4 surface-soft-emerald border-success-subtle">
                        <span class="fs-xs fw-bold text-success d-block mb-1">Batas Penumpukan Yard</span>
                        <p class="fs-xs text-body-secondary">Empty: hingga 6-7 tier • Laden (Isi): maksimal 4-5 tier tergantung daya dukung tanah yard.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal Footer -->
        <div class="p-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between">
            <span class="fs-xs text-body-secondary">Cipta Sinergi Sejahtera • Depo Management System</span>
            <button type="button" onclick="closeModal('modalDetailType')" class="px-3 py-2 rounded-3 bg-body-secondary fw-bold fs-xs text-body">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: TAMBAH TIPE KONTAINER BARU -->
<!-- ========================================================================= -->
<div id="modalAddType" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs d-none align-items-center justify-content-center p-3">
    <div class="bg-body rounded-4 border-secondary-subtle shadow-lg w-100 max-w-2xl max-h-[90vh] d-flex flex-column overflow-hidden animate-in zoom-in-95">
        <div class="p-3 btn-indigo text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center fs-5">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold">Tambah Tipe / Size Kontainer Baru</h3>
                    <p class="fs-xs text-indigo">Masukkan spesifikasi teknis ukuran kontainer baru ke sistem.</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('modalAddType')" class="w-8 h-8 rounded-3 bg-body text-white d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="<?php echo e(route('super.container_type_store'), false); ?>" method="POST" class="p-3 overflow-y-auto bs-stack-3 fs-xs">
            <?php echo csrf_field(); ?>
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kode Tipe Kontainer <span class="text-danger">*</span></label>
                    <input type="text" name="code" placeholder="Contoh: 20_GP, 40_HC, 20_OT" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-bold text-uppercase">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kategori Ukuran <span class="text-danger">*</span></label>
                    <select name="size_category" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-semibold">
                        <option value="20ft">20 Feet (20ft)</option>
                        <option value="40ft">40 Feet (40ft)</option>
                        <option value="45ft">45 Feet (45ft)</option>
                        <option value="21ft">21 Feet (Domestik)</option>
                        <option value="custom">Custom / Khusus</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-1">Nama Lengkap Tipe <span class="text-danger">*</span></label>
                <input type="text" name="name" placeholder="Contoh: 40ft High Cube Dry Container" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-medium">
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kode ISO Type</label>
                    <input type="text" name="iso_type_code" placeholder="Contoh: 45G1 / 22G1" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-semibold">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Faktor TEU <span class="text-danger">*</span></label>
                    <input type="number" step="0.05" name="teus" value="1.0" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-bold">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Warna Badge / Aksen</label>
                    <select name="badge_color" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-medium">
                        <option value="blue">Blue (Biru Standar)</option>
                        <option value="indigo">Indigo (Ungu Biru)</option>
                        <option value="cyan">Cyan (Biru Muda / Reefer)</option>
                        <option value="emerald">Emerald (Hijau ISO Tank)</option>
                        <option value="amber">Amber (Kuning Open Top)</option>
                        <option value="rose">Rose (Merah Flat Rack)</option>
                        <option value="purple">Purple (45ft Ekstra)</option>
                    </select>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Dimensi Luar (P x L x T)</label>
                    <input type="text" name="external_dimensions" placeholder="Contoh: 12.192 m x 2.438 m x 2.896 m" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Dimensi Dalam (Internal)</label>
                    <input type="text" name="internal_dimensions" placeholder="Contoh: 12.032 m x 2.352 m x 2.698 m" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kapasitas Kubikasi</label>
                    <input type="text" name="cubic_capacity_cbm" placeholder="Contoh: 76.4 CBM" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Max Payload</label>
                    <input type="text" name="max_payload" placeholder="Contoh: 28,600 kg" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Tare Weight</label>
                    <input type="text" name="tare_weight" placeholder="Contoh: 3,900 kg" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-1">Karakteristik & Peruntukan Muatan</label>
                <textarea name="cargo_suitability" rows="2" placeholder="Komoditas barang apa saja yang cocok..." class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body"></textarea>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-1">Panduan Handling & Keselamatan Yard</label>
                <textarea name="handling_notes" rows="2" placeholder="Petunjuk penanganan crane, stacking limitation..." class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body"></textarea>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeModal('modalAddType')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-bold">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold shadow shadow-indigo-500/20">
                    Simpan Tipe Kontainer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 3: EDIT TIPE KONTAINER -->
<!-- ========================================================================= -->
<div id="modalEditType" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs d-none align-items-center justify-content-center p-3">
    <div class="bg-body rounded-4 border-secondary-subtle shadow-lg w-100 max-w-2xl max-h-[90vh] d-flex flex-column overflow-hidden animate-in zoom-in-95">
        <div class="p-3 btn-indigo text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center fs-5">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold">Edit Spesifikasi Tipe Kontainer</h3>
                    <p class="fs-xs text-indigo">Perbarui parameter teknis dan keterangan operasional.</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('modalEditType')" class="w-8 h-8 rounded-3 bg-body text-white d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editTypeForm" action="" method="POST" class="p-3 overflow-y-auto bs-stack-3 fs-xs">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kode Tipe Kontainer <span class="text-danger">*</span></label>
                    <input type="text" id="editCode" name="code" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-bold text-uppercase">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kategori Ukuran <span class="text-danger">*</span></label>
                    <select id="editSizeCategory" name="size_category" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-semibold">
                        <option value="20ft">20 Feet (20ft)</option>
                        <option value="40ft">40 Feet (40ft)</option>
                        <option value="45ft">45 Feet (45ft)</option>
                        <option value="21ft">21 Feet (Domestik)</option>
                        <option value="custom">Custom / Khusus</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-1">Nama Lengkap Tipe <span class="text-danger">*</span></label>
                <input type="text" id="editName" name="name" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-medium">
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kode ISO Type</label>
                    <input type="text" id="editIsoCode" name="iso_type_code" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-semibold">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Faktor TEU <span class="text-danger">*</span></label>
                    <input type="number" step="0.05" id="editTeus" name="teus" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-bold">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Warna Badge</label>
                    <select id="editBadgeColor" name="badge_color" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body fw-medium">
                        <option value="blue">Blue (Biru Standar)</option>
                        <option value="indigo">Indigo (Ungu Biru)</option>
                        <option value="cyan">Cyan (Biru Muda / Reefer)</option>
                        <option value="emerald">Emerald (Hijau ISO Tank)</option>
                        <option value="amber">Amber (Kuning Open Top)</option>
                        <option value="rose">Rose (Merah Flat Rack)</option>
                        <option value="purple">Purple (45ft Ekstra)</option>
                    </select>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Dimensi Luar (P x L x T)</label>
                    <input type="text" id="editExternalDimensions" name="external_dimensions" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Dimensi Dalam (Internal)</label>
                    <input type="text" id="editInternalDimensions" name="internal_dimensions" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Kapasitas Kubikasi</label>
                    <input type="text" id="editCubicCapacity" name="cubic_capacity_cbm" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Max Payload</label>
                    <input type="text" id="editMaxPayload" name="max_payload" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-1">Tare Weight</label>
                    <input type="text" id="editTareWeight" name="tare_weight" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body">
                </div>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-1">Karakteristik & Peruntukan Muatan</label>
                <textarea id="editCargoSuitability" name="cargo_suitability" rows="2" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body"></textarea>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-1">Panduan Handling & Keselamatan Yard</label>
                <textarea id="editHandlingNotes" name="handling_notes" rows="2" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body-tertiary text-body"></textarea>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeModal('modalEditType')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-bold">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold shadow shadow-indigo-500/20">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 4: KONFIRMASI HAPUS PERMANEN TIPE KONTAINER -->
<!-- ========================================================================= -->
<div id="modalDeleteType" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-xs d-none align-items-center justify-content-center p-3">
    <div class="bg-body rounded-4 border-secondary-subtle shadow-lg w-100 max-w-md overflow-hidden animate-in zoom-in-95">
        <div class="p-3 text-center bs-stack-3">
            <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 class="fs-5 fw-bold text-body">Hapus Permanen Tipe Kontainer?</h3>
                <p class="fs-xs text-body-secondary mt-2 lh-lg">
                    Anda akan menghapus tipe kontainer <strong id="deleteTypeCode" class="text-body"></strong> (<span id="deleteTypeName"></span>).
                </p>
                <div class="mt-3 p-3 rounded-3 surface-soft-rose border-danger-subtle fs-xs fw-semibold text-danger">
                    Peringatan: Data yang dihapus akan terhapus secara permanen dari database dan tidak dapat dikembalikan!
                </div>
            </div>

            <form id="deleteTypeForm" action="" method="POST" class="pt-2 d-flex align-items-center justify-content-center gap-3">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="button" onclick="closeModal('modalDeleteType')" class="flex-grow-1 px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-bold fs-xs">
                    Batal
                </button>
                <button type="submit" class="flex-grow-1 px-3 py-2 rounded-3 bg-danger text-white fw-bold fs-xs shadow shadow-rose-500/20">
                    Ya, Hapus Permanen
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT LOGIC FOR LIVE FILTER, TABS & INTERACTIVE DETAIL MODAL -->
<!-- ========================================================================= -->
<script>
    function switchView(mode) {
        const grid = document.getElementById('gridContainer');
        const table = document.getElementById('tableContainer');
        const btnGrid = document.getElementById('btnViewGrid');
        const btnTable = document.getElementById('btnViewTable');

        if (mode === 'grid') {
            grid.classList.remove('d-none');
            table.classList.add('d-none');
            btnGrid.className = "px-2 py-2 rounded-3 fs-xs fw-bold bg-body text-indigo shadow-sm";
            btnTable.className = "px-2 py-2 rounded-3 fs-xs fw-bold text-body-secondary";
        } else {
            grid.classList.add('d-none');
            table.classList.remove('d-none');
            btnTable.className = "px-2 py-2 rounded-3 fs-xs fw-bold bg-body text-indigo shadow-sm";
            btnGrid.className = "px-2 py-2 rounded-3 fs-xs fw-bold text-body-secondary";
        }
    }

    function filterContainerCards() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.type-card');

        cards.forEach(card => {
            const code = card.getAttribute('data-code') || '';
            const name = card.getAttribute('data-name') || '';
            const iso = card.getAttribute('data-iso') || '';
            const cargo = card.getAttribute('data-cargo') || '';

            if (code.includes(query) || name.includes(query) || iso.includes(query) || cargo.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('d-none');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('d-none');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    }

    function switchDetailTab(tabId) {
        document.querySelectorAll('.detail-tab-pane').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.detail-tab-btn').forEach(el => {
            el.classList.remove('border', 'border-primary-subtle', 'text-indigo', 'bs-noop');
            el.classList.add('border-transparent', 'text-body-secondary', 'bs-noop');
        });

        const targetPane = document.getElementById(tabId);
        if (targetPane) targetPane.classList.remove('d-none');

        const targetBtn = document.getElementById('btn-' + tabId);
        if (targetBtn) {
            targetBtn.classList.remove('border-transparent', 'text-body-secondary', 'bs-noop');
            targetBtn.classList.add('border', 'border-primary-subtle', 'text-indigo', 'bs-noop');
        }
    }

    function showTypeDetailModal(typeData) {
        // Bind modal header
        document.getElementById('detailCode').textContent = typeData.code || '-';
        document.getElementById('detailBadgeSize').textContent = typeData.size_category || '20ft';
        document.getElementById('detailIsoCode').textContent = 'ISO: ' + (typeData.iso_type_code || '-');
        document.getElementById('detailName').textContent = typeData.name || '-';
        document.getElementById('detailIcon').className = 'fa-solid ' + (typeData.icon || 'fa-cube');

        // Bind specs
        document.getElementById('detailCbm').textContent = typeData.cubic_capacity_cbm || '-';
        document.getElementById('detailMaxPayload').textContent = typeData.max_payload || '-';
        document.getElementById('detailMaxGross').textContent = typeData.max_gross_weight || '-';
        document.getElementById('detailTareWeight').textContent = typeData.tare_weight || '-';
        document.getElementById('detailTeus').textContent = (typeData.teus || 1.0) + ' TEU';
        document.getElementById('detailDoorOpening').textContent = typeData.door_opening || '-';

        document.getElementById('detailExtDim').textContent = typeData.external_dimensions || '-';
        document.getElementById('detailIntDim').textContent = typeData.internal_dimensions || '-';
        document.getElementById('detailLength').textContent = typeData.length_ft || '-';
        document.getElementById('detailWidth').textContent = typeData.width_ft || '-';
        document.getElementById('detailHeight').textContent = typeData.height_ft || '-';

        // Bind cargo & handling
        document.getElementById('detailCargoSuitability').textContent = typeData.cargo_suitability || 'General dry and standard cargo.';
        document.getElementById('detailHandlingNotes').textContent = typeData.handling_notes || 'Gunakan spreader reach stacker standar dan perhatikan batas penumpukan tier di yard.';

        // Fetch live matching units via AJAX
        const tbody = document.getElementById('detailUnitsTableBody');
        tbody.innerHTML = '<tr><td colspan="5" class="py-3 text-center text-body-secondary"><i class="fa-solid fa-spinner fa-spin me-2"></i> Mengambil data kontainer di database...</td></tr>';
        
        switchDetailTab('tab-detail-specs');
        openModal('modalDetailType');

        fetch(`/super/container/sizes/${typeData.type_id || typeData.code}/detail?format=json`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const total = data.total_containers || 0;
                    document.getElementById('detailUnitCountBadge').textContent = total.toLocaleString();
                    document.getElementById('detailTotalDbUnits').textContent = total.toLocaleString() + ' Unit di Database';

                    if (data.containers && data.containers.length > 0) {
                        tbody.innerHTML = data.containers.map(c => `
                            <tr class="">
                                <td class="py-2 px-3 fw-bold text-body">${c.container_number}</td>
                                <td class="py-2 px-3 fw-medium text-body-secondary text-truncate max-w-[150px]">${c.customer_name}</td>
                                <td class="py-2 px-3">
                                    <span class="px-2 py-1 rounded-2 fs-2xs fw-bold ${c.status === 'full' ? 'bg-emerald-100 text-success : (c.status 'out' 'bg-rose-100 text-danger 'bg-blue-100 text-primary">
                                        ${c.status.toUpperCase()}
                                    </span>
                                </td>
                                <td class="py-2 px-3 fw-semibold text-body-secondary">
                                    ${[c.block, c.row ? 'R' + c.row : '', c.tier ? 'T' + c.tier : ''].filter(Boolean).join(' • ') || '-'}
                                </td>
                                <td class="py-2 px-3">
                                    <span class="fw-bold text-indigo">${c.grade || 'A'}</span>
                                </td>
                            </tr>
                        `).join('');
                    } else {
                        tbody.innerHTML = '<tr><td colspan="5" class="py-3 text-center text-body-secondary">Belum ada unit kontainer dengan ukuran ini di database.</td></tr>';
                    }
                }
            })
            .catch(err => {
                tbody.innerHTML = '<tr><td colspan="5" class="py-3 text-center text-danger">Gagal memuat unit kontainer.</td></tr>';
            });
    }

    function openAddTypeModal() {
        openModal('modalAddType');
    }

    function openEditTypeModal(typeData) {
        document.getElementById('editTypeForm').action = `/super/container/sizes/${typeData.type_id || typeData.id}`;
        document.getElementById('editCode').value = typeData.code || '';
        document.getElementById('editName').value = typeData.name || '';
        document.getElementById('editSizeCategory').value = typeData.size_category || '20ft';
        document.getElementById('editIsoCode').value = typeData.iso_type_code || '';
        document.getElementById('editTeus').value = typeData.teus || 1.0;
        document.getElementById('editBadgeColor').value = typeData.badge_color || 'blue';
        document.getElementById('editExternalDimensions').value = typeData.external_dimensions || '';
        document.getElementById('editInternalDimensions').value = typeData.internal_dimensions || '';
        document.getElementById('editCubicCapacity').value = typeData.cubic_capacity_cbm || '';
        document.getElementById('editMaxPayload').value = typeData.max_payload || '';
        document.getElementById('editTareWeight').value = typeData.tare_weight || '';
        document.getElementById('editCargoSuitability').value = typeData.cargo_suitability || '';
        document.getElementById('editHandlingNotes').value = typeData.handling_notes || '';

        openModal('modalEditType');
    }

    function openDeleteTypeModal(id, code, name) {
        document.getElementById('deleteTypeForm').action = `/super/container/sizes/${id}`;
        document.getElementById('deleteTypeCode').textContent = code || '-';
        document.getElementById('deleteTypeName').textContent = name || '-';
        openModal('modalDeleteType');
    }

    // Close modal on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal('modalDetailType');
            closeModal('modalAddType');
            closeModal('modalEditType');
            closeModal('modalDeleteType');
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.super-main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\depo\resources\views/super/container_sizes.blade.php ENDPATH**/ ?>