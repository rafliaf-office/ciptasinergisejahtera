<style>
.kpi-nav-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}
.kpi-nav-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .1) !important;
}
.kpi-nav-card-indigo:hover { border-color: #a5b4fc !important; }
.kpi-nav-card-blue:hover { border-color: #93c5fd !important; }
.kpi-nav-card-emerald:hover { border-color: #6ee7b7 !important; }
.kpi-nav-card-amber:hover { border-color: #fcd34d !important; }
</style>

<!-- 2. KPI Summary Metrics Navigation Cards (Direct Page Links) -->
<div class="row g-3">
    <!-- Card 1: Stok Aktif Depo -->
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?php echo e(route('super.container_stock'), false); ?>"
           onclick="return handleStockCardClick(event)"
           id="kpi-card-stock"
           class="card h-100 border rounded-3 p-3 shadow-sm text-decoration-none d-flex flex-column justify-content-between cursor-pointer kpi-nav-card kpi-nav-card-indigo">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-uppercase text-body-secondary">
                        Stok Aktif
                    </span>
                    <span class="badge rounded-pill badge-soft-indigo d-inline-flex align-items-center gap-1 px-2 py-1 fs-xs fw-semibold">
                        <i class="fa-solid fa-boxes-stacked fs-sm"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span id="kpi-stock-count" class="fs-2 fw-bold text-primary">
                        <?php echo e($kpi['active_stock'] ?? count($masterContainers ?? []), false); ?>

                    </span>
                    <span class="fs-sm fw-medium text-body-secondary">Unit di Yard</span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>20ft: <strong id="kpi-stock-20" class="text-body"><?php echo e($kpi['count_20'] ?? 0, false); ?></strong></span>
                    <span>•</span>
                    <span>21ft: <strong id="kpi-stock-21" class="text-body"><?php echo e($kpi['count_21'] ?? 0, false); ?></strong></span>
                    <span>•</span>
                    <span>40ft: <strong id="kpi-stock-40" class="text-body"><?php echo e($kpi['count_40'] ?? 0, false); ?></strong></span>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                <span>Stok Aktif Yard</span>
                <i class="fa-solid fa-arrow-right fs-2xs"></i>
            </div>
        </a>
    </div>

    <!-- Card 2: Receiving -->
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?php echo e(route('super.container_receiving'), false); ?>"
           class="card h-100 border rounded-3 p-3 shadow-sm text-decoration-none d-flex flex-column justify-content-between cursor-pointer kpi-nav-card kpi-nav-card-blue">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span id="kpi-master-rec-title" class="fs-xs fw-bold text-uppercase text-body-secondary">
                        Receiving
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span id="kpi-rec-count" class="fs-2 fw-bold text-info-emphasis">
                        <?php echo e($kpi['receiving_today'] ?? count($receivingRecords ?? []), false); ?>

                    </span>
                    <span class="fs-sm fw-medium text-body-secondary">Kontainer In</span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Shift 1: <strong id="kpi-rec-shift-1" class="text-body"><?php echo e($kpi['rec_shift_1'] ?? 0, false); ?></strong></span>
                    <span>Shift 2: <strong id="kpi-rec-shift-2" class="text-body"><?php echo e($kpi['rec_shift_2'] ?? 0, false); ?></strong></span>
                    <span>Shift 3: <strong id="kpi-rec-shift-3" class="text-body"><?php echo e($kpi['rec_shift_3'] ?? 0, false); ?></strong></span>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                <span>Halaman Riwayat In</span>
                <i class="fa-solid fa-arrow-right fs-2xs"></i>
            </div>
        </a>
    </div>

    <!-- Card 3: Delivery -->
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?php echo e(route('super.container_delivery'), false); ?>"
           class="card h-100 border rounded-3 p-3 shadow-sm text-decoration-none d-flex flex-column justify-content-between cursor-pointer kpi-nav-card kpi-nav-card-emerald">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span id="kpi-master-del-title" class="fs-xs fw-bold text-uppercase text-body-secondary">
                        Delivery
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span id="kpi-del-count" class="fs-2 fw-bold text-success">
                        <?php echo e($kpi['delivery_today'] ?? count($deliveryRecords ?? []), false); ?>

                    </span>
                    <span class="fs-sm fw-medium text-body-secondary">Kontainer Out</span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span>Full: <strong id="kpi-del-full" class="text-body"><?php echo e($kpi['del_full'] ?? 0, false); ?></strong></span>
                    <span>•</span>
                    <span>Empty: <strong id="kpi-del-empty" class="text-body"><?php echo e($kpi['del_empty'] ?? 0, false); ?></strong></span>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                <span>Halaman Riwayat Out</span>
                <i class="fa-solid fa-arrow-right fs-2xs"></i>
            </div>
        </a>
    </div>

    <!-- Card 4: Yard Occupancy -->
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="<?php echo e(route('super.container_yard'), false); ?>"
           class="card h-100 border rounded-3 p-3 shadow-sm text-decoration-none d-flex flex-column justify-content-between cursor-pointer kpi-nav-card kpi-nav-card-amber">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fs-xs fw-bold text-uppercase text-body-secondary">
                        Yard Occupancy
                    </span>
                    <span class="badge rounded-pill badge-soft-amber d-inline-flex align-items-center gap-1 px-2 py-1 fs-xs fw-semibold">
                        <i class="fa-solid fa-border-all fs-sm"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-baseline gap-2">
                    <span class="fs-2 fw-bold text-warning">
                        <?php echo e($kpi['yard_occupancy'] ?? 0, false); ?>%
                    </span>
                    <span class="fs-xs text-body-secondary">Terisi</span>
                </div>
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between fs-2xs text-body-secondary mb-2">
                        <span><?php echo e($kpi['active_teus'] ?? 0, false); ?> TEUs</span>
                        <span>Kapasitas <?php echo e($kpi['yard_capacity_teus'] ?? 1500, false); ?></span>
                    </div>
                    <div class="progress rounded-pill" style="height: 0.5rem;">
                        <div class="progress-bar rounded-pill" role="progressbar" style="width: <?php echo e(min(100, $kpi['yard_occupancy'] ?? 0), false); ?>%; background: linear-gradient(90deg, #f59e0b, #4f46e5);" aria-valuenow="<?php echo e(min(100, $kpi['yard_occupancy'] ?? 0), false); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-dashed d-flex align-items-center justify-content-between fs-xs fw-semibold text-body-secondary">
                <span>Monitoring Blok & Okupansi</span>
                <i class="fa-solid fa-arrow-right fs-2xs"></i>
            </div>
        </a>
    </div>
</div>

<script>
if (typeof handleStockCardClick !== 'function') {
    function handleStockCardClick(event) {
        // Selalu buka halaman Stok Aktif Yard (page baru), bukan berpindah nav tabs.
        // Filter default "Aktif" dikirim lewat sessionStorage (tanpa query param GET).
        try {
            sessionStorage.setItem('container_filter_status', 'Aktif');
        } catch (e) {}
        return true;
    }
}
</script>
<?php /**PATH C:\laragon\www\depo\resources\views/super/_container_kpi_cards.blade.php ENDPATH**/ ?>