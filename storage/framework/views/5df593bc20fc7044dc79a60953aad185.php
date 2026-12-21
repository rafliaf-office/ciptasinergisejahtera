<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('super_content'); ?>
<div class="bs-stack-4">

    <!-- 1. Header Page Title & Quick Actions -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm">
                    <i class="fa-solid fa-gauge-high fs-5"></i>
                </div>
                <div>
                    <h1 class="fs-3 fw-bold text-body">Dashboard</h1>
                    <p class="fs-sm text-body-secondary mt-1">Ringkasan tagihan, data kontainer yard, dan metrik operasional depo.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. KPI Summary Stats Cards (Tailwind Light Design) -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Card 1: Kontainer Aktif -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Kontainer Aktif</span>
                <div class="w-10 h-10 surface-soft-indigo text-indigo rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-boxes-stacked fs-6"></i>
                </div>
            </div>
            <p id="stat-active" class="fs-2 fw-bold text-body"><?php echo e($kpi['active_stock'] ?? count($masterContainers ?? []), false); ?></p>
            <p class="fs-xs text-body-secondary mt-1">Unit siap di yard depo</p>
        </div>

        <!-- Card 2: Sudah Diambil -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Sudah Diambil</span>
                <div class="w-10 h-10 surface-soft-emerald text-success rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-truck-ramp-box fs-6"></i>
                </div>
            </div>
            <p id="stat-completed" class="fs-2 fw-bold text-success"><?php echo e($kpi['delivery_this_month'] ?? count($deliveryRecords ?? []), false); ?></p>
            <p class="fs-xs text-body-secondary mt-1">Gate-out selesai terkirim</p>
        </div>

        <!-- Card 3: Tunggakan -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Tunggakan Tagihan</span>
                <div class="w-10 h-10 surface-soft-rose text-danger rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-triangle-exclamation fs-6"></i>
                </div>
            </div>
            <p id="stat-overdue" class="fs-2 fw-bold text-danger">2</p>
            <p class="fs-xs text-body-secondary mt-1">Invoice berstatus overdue</p>
        </div>

        <!-- Card 4: Total Pendapatan -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Total Pendapatan</span>
                <div class="w-10 h-10 surface-soft-amber text-warning rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-file-invoice-dollar fs-6"></i>
                </div>
            </div>
            <p id="stat-revenue" class="fs-2 fw-bold text-body">$75,700.00</p>
            <p class="fs-xs text-body-secondary mt-1">Periode aktif berjalan</p>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.super-main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\depo\resources\views/super/dashboard.blade.php ENDPATH**/ ?>