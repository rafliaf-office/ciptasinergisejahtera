<?php

use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Home\BlockController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\TallyController;
use App\Http\Controllers\SuperController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerRateController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. ROOT ENTRYPOINT (Wajib Login -> Redirect ke Dashboard sesuai Role)
// =========================================================================
Route::middleware('auth')->get('/', [AuthController::class, 'redirectToDashboard'])->name('home');

// Lightweight session status check (used by client bfcache/history auth guards)
Route::get('/auth/session-status', [AuthController::class, 'sessionStatus'])->name('auth.session_status');

// =========================================================================
// 2. AUTHENTICATION ROUTES (Guest Only)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password/check-email', [AuthController::class, 'checkForgotEmail'])->name('password.check_email');
    Route::post('/forgot-password/check-old-password', [AuthController::class, 'checkForgotOldPassword'])->name('password.check_old_password');
    Route::post('/forgot-password', [AuthController::class, 'resetPasswordWithOldPassword'])->name('password.reset_old');
});


// =========================================================================
// 3. PROTECTED ROUTES (Wajib Login & Ter-vetted Spatie)
// =========================================================================
Route::middleware(['auth'])->group(function () {
    
    // Global Logout
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Informasi & Yard (Hanya dapat diakses setelah login)
    Route::prefix('block')->name('block.')->group(function () {
        Route::get('/', [BlockController::class, 'block'])->name('block');
        Route::get('/{block}', [BlockController::class, 'show_block'])->name('show_block');
    });
    Route::get('/about-us', [HomeController::class, 'about_us'])->name('about_us');
    Route::get('/support', [HomeController::class, 'support'])->name('support');
    Route::post('/support/contact', [HomeController::class, 'contact_submit'])->name('support.contact');
    Route::get('/career', [HomeController::class, 'career'])->name('career');
    Route::post('/career/apply', [HomeController::class, 'career_apply'])->name('career.apply');
    Route::get('/news', [HomeController::class, 'news'])->name('news');
    Route::get('/news/{slug}', [HomeController::class, 'news_detail'])->name('news.detail');

    // Dashboard Rute Dinamis berdasarkan tabel user_level.page
    Route::get('/dir/dashboard', [AuthController::class, 'levelDashboard'])->name('dir.dashboard');
    Route::get('/spv/dashboard', [AuthController::class, 'levelDashboard'])->name('spv.dashboard');
    Route::get('/finance/dashboard', [AuthController::class, 'levelDashboard'])->name('finance.dashboard');
    Route::get('/marketing/dashboard', [AuthController::class, 'levelDashboard'])->name('marketing.dashboard');
    Route::get('/staff/dashboard', [AuthController::class, 'levelDashboard'])->name('staff.dashboard');

    // --- KELOMPOK SUPER ADMIN ---
    Route::prefix('super') // URL: /super/...
        ->name('super.')   // Nama Rute: super....
        ->middleware(['role:super-admin']) // Kunci Spatie
        ->group(function () {
            // Route::resource('super', SuperController::class);
            Route::get('/dashboard', [SuperController::class, 'index'])->name('dashboard');
            Route::get('/maritime-telemetry', [SuperController::class, 'maritime_telemetry'])->name('maritime_telemetry');
            Route::post('/maritime-telemetry/ingest', [SuperController::class, 'maritime_telemetry_ingest'])->name('maritime_telemetry.ingest');
            
            // SuperAdmin Trash (Sampah - Temporary Delete, Restore & Permanent Delete)
            Route::post('/trash/data', [SuperController::class, 'trash_data'])->name('trash_data');
            Route::post('/trash/{id}/restore', [SuperController::class, 'trash_restore'])->whereNumber('id')->name('trash_restore');
            Route::delete('/trash/{id}/force', [SuperController::class, 'trash_force_delete'])->whereNumber('id')->name('trash_force_delete');
            Route::delete('/trash/empty', [SuperController::class, 'trash_empty'])->name('trash_empty');

            // Transaksi (LOLO, Report Shift, Gate Approvals)
            Route::prefix('transaction')->name('transaction.')->group(function () {
                Route::get('/lolo', [SuperController::class, 'container_lolo'])->name('lolo');
                Route::post('/lolo/data', [SuperController::class, 'container_lolo_data'])->name('lolo.data');
                Route::post('/lolo/export-excel', [SuperController::class, 'container_lolo_export_excel'])->name('lolo.export_excel');
                Route::post('/lolo/export-pdf', [SuperController::class, 'container_lolo_export_pdf'])->name('lolo.export_pdf');
                Route::get('/lolo/create', [SuperController::class, 'container_lolo_create'])->name('lolo.create');
                Route::get('/lolo/containers/search', [SuperController::class, 'container_lolo_search_containers'])->name('lolo.containers.search');
                Route::post('/lolo', [SuperController::class, 'container_lolo_store'])->name('lolo.store');
                Route::get('/lolo/{id}', [SuperController::class, 'container_lolo_show'])->whereNumber('id')->name('lolo.show');
                Route::get('/lolo/{id}/eir', [SuperController::class, 'container_lolo_eir'])->whereNumber('id')->name('lolo.eir');
                Route::get('/lolo/{id}/surat-jalan', [SuperController::class, 'container_lolo_surat_jalan'])->whereNumber('id')->name('lolo.surat_jalan');
                Route::get('/lolo/{id}/edit', [SuperController::class, 'container_lolo_edit'])->whereNumber('id')->name('lolo.edit');
                Route::put('/lolo/{id}', [SuperController::class, 'container_lolo_update'])->whereNumber('id')->name('lolo.update');
                Route::delete('/lolo/{id}', [SuperController::class, 'container_lolo_destroy'])->whereNumber('id')->name('lolo.destroy');

                // LOLO Daily & Shift Movement Report
                Route::match(['get', 'post'], '/lolo/report', [SuperController::class, 'container_report'])->name('lolo.report');
                Route::match(['get', 'post'], '/lolo/report/export', [SuperController::class, 'container_report_export'])->name('lolo.report.export');

                // Gate Edit/Delete Approval Management
                Route::get('/gate-approvals', [SuperController::class, 'gate_approvals'])->name('gate_approvals');
                Route::post('/gate-approvals/data', [SuperController::class, 'gate_approvals_data'])->name('gate_approvals.data');
                Route::post('/gate-approvals/{id}/approve', [SuperController::class, 'gate_approval_approve'])->whereNumber('id')->name('gate_approvals.approve');
                Route::post('/gate-approvals/{id}/reject', [SuperController::class, 'gate_approval_reject'])->whereNumber('id')->name('gate_approvals.reject');
            });

            // Redirect kompatibilitas untuk URI lama Transaksi (LOLO, Report Shift, Gate Approvals)
            Route::redirect('/container/lolo', '/super/transaction/lolo');
            Route::redirect('/container/lolo/create', '/super/transaction/lolo/create');
            Route::get('/container/lolo/{id}', fn ($id) => redirect()->route('super.transaction.lolo.show', ['id' => $id]))->whereNumber('id');
            Route::get('/container/lolo/{id}/edit', fn ($id) => redirect()->route('super.transaction.lolo.edit', ['id' => $id]))->whereNumber('id');
            Route::get('/container/lolo/{id}/eir', fn ($id) => redirect()->route('super.transaction.lolo.eir', ['id' => $id]))->whereNumber('id');
            Route::get('/container/lolo/{id}/surat-jalan', fn ($id) => redirect()->route('super.transaction.lolo.surat_jalan', ['id' => $id]))->whereNumber('id');
            Route::redirect('/lolo/report', '/super/transaction/lolo/report');
            Route::redirect('/gate-approvals', '/super/transaction/gate-approvals');

            // Redirect kompatibilitas untuk URI lama Master Kontainer
            Route::redirect('/container', '/super/master-data/container');
            Route::get('/container/stock', [SuperController::class, 'container_stock'])->name('container_stock');
            Route::post('/container/stock/data', [SuperController::class, 'container_stock_data'])->name('container_stock_data');
            

            // Route Import Stock Container
            Route::post('/container/stock/import', [SuperController::class, 'container_stock_import'])->name('container_stock_import');
            Route::get('/container/stock/import', [SuperController::class, 'container_stock_import_page'])->name('container_stock.import');
            Route::post('/container/stock/import/stage', [SuperController::class, 'container_stock_import_stage'])->name('container_stock.import.stage');
            Route::get('/container/stock/import/check', [SuperController::class, 'container_stock_import_check'])->name('container_stock.import.check');
            Route::post('/container/stock/import/commit', [SuperController::class, 'container_stock_import_commit'])->name('container_stock.import.commit');
            Route::get('/container/stock/import/template', [SuperController::class, 'container_stock_import_template'])->name('container_stock.import.template');
            
            // Receiving (Gate-In) Separate Page & Form & Import/Export
            Route::get('/container/receiving', [SuperController::class, 'container_receiving'])->name('container_receiving');
            Route::get('/container/receiving/create', [SuperController::class, 'container_receiving_create'])->name('container_receiving_create');
            Route::get('/container/receiving/create-multi', [SuperController::class, 'container_receiving_create_multi'])->name('container_receiving_create_multi');
            Route::post('/container/receiving/store-multi', [SuperController::class, 'container_receiving_store_multi'])->name('container_receiving_store_multi');
            Route::post('/container/receiving', [SuperController::class, 'container_receiving_store'])->name('container_receiving_store');
            Route::post('/container/receiving/store', [SuperController::class, 'container_receiving_store'])->name('container_receiving_store_post');
            Route::post('/container/receiving/import', [SuperController::class, 'container_receiving_import'])->name('container_receiving_import');
            Route::post('/container/receiving/batch-update', [SuperController::class, 'container_receiving_batch_update'])->name('container_receiving_batch_update');
            Route::get('/container/receiving/template', [SuperController::class, 'container_receiving_template'])->name('container_receiving_template');
            Route::get('/container/receiving/export', [SuperController::class, 'container_receiving_export'])->name('container_receiving_export');
            Route::get('/container/receiving/{id}/detail', [SuperController::class, 'container_receiving_detail'])->name('container_receiving_detail');
            Route::get('/container/receiving/{id}/pdf', [SuperController::class, 'container_receiving_pdf'])->name('container_receiving_pdf');
            Route::get('/container/receiving/{id}/pdf-preview', [SuperController::class, 'container_receiving_pdf_preview'])->name('container_receiving_pdf_preview');


            // Delivery (Gate-Out) Separate Page & Form & Import/Export
            Route::get('/container/delivery', [SuperController::class, 'container_delivery'])->name('container_delivery');
            Route::get('/container/delivery/create', [SuperController::class, 'container_delivery_create'])->name('container_delivery_create');
            Route::post('/container/delivery', [SuperController::class, 'container_delivery_store'])->name('container_delivery_store');
            Route::post('/container/delivery/store', [SuperController::class, 'container_delivery_store'])->name('container_delivery_store_post');
            Route::post('/container/delivery/check-fifo', [SuperController::class, 'container_delivery_check_fifo'])->name('container_delivery_check_fifo');
            Route::post('/container/delivery/import', [SuperController::class, 'container_delivery_import'])->name('container_delivery_import');
            Route::post('/container/delivery/batch-update', [SuperController::class, 'container_delivery_batch_update'])->name('container_delivery_batch_update');
            Route::get('/container/delivery/template', [SuperController::class, 'container_delivery_template'])->name('container_delivery_template');
            Route::get('/container/delivery/export', [SuperController::class, 'container_delivery_export'])->name('container_delivery_export');
            Route::get('/container/delivery/{id}/detail', [SuperController::class, 'container_delivery_detail'])->name('container_delivery_detail');
            Route::get('/container/delivery/{id}/pdf', [SuperController::class, 'container_delivery_pdf'])->name('container_delivery_pdf');
            Route::get('/container/delivery/{id}/pdf-preview', [SuperController::class, 'container_delivery_pdf_preview'])->name('container_delivery_pdf_preview');


            // Master Data -> Kontainer & Komoditi
            Route::prefix('master-data')->name('master_data.')->group(function () {
                // Master Kontainer
                Route::get('/container', [SuperController::class, 'container'])->name('container');
                Route::post('/container/data', [SuperController::class, 'container_data'])->name('container.data');
                Route::get('/container/import', [SuperController::class, 'container_import_page'])->name('container.import');
                Route::post('/container/import', [SuperController::class, 'container_import'])->name('container.import.store');
                Route::get('/container/import/check', [SuperController::class, 'container_import_check'])->name('container.import.check');
                Route::post('/container/import/commit', [SuperController::class, 'container_import_commit'])->name('container.import.commit');
                Route::post('/container/batch-update', [SuperController::class, 'container_batch_update'])->name('container.batch_update');
                Route::get('/container/template', [SuperController::class, 'container_template'])->name('container.template');

                // Import Update Kontainer MLO (Stage -> Check -> Commit)
                Route::get('/container/mlo-import', [SuperController::class, 'container_mlo_import_page'])->name('container.mlo_import');
                Route::post('/container/mlo-import/stage', [SuperController::class, 'container_mlo_import_stage'])->name('container.mlo_import.stage');
                Route::get('/container/mlo-import/check', [SuperController::class, 'container_mlo_import_check'])->name('container.mlo_import.check');
                Route::post('/container/mlo-import/commit', [SuperController::class, 'container_mlo_import_commit'])->name('container.mlo_import.commit');
                Route::get('/container/mlo-import/template', [SuperController::class, 'container_mlo_import_template'])->name('container.mlo_import.template');

                // Detail, Tracking, Log, Edit & Delete Master Kontainer
                Route::get('/container/{id}/detail', [SuperController::class, 'container_detail'])->name('container.detail');
                Route::get('/container/{id}/tracking', [SuperController::class, 'container_detail'])->name('container.tracking');
                Route::post('/container/{id}/logs', [SuperController::class, 'container_log_store'])->name('container.logs.store');
                Route::post('/container/{id}/trackings', [SuperController::class, 'container_tracking_store'])->name('container.trackings.store');
                Route::get('/container/{id}/logs-data', [SuperController::class, 'container_logs_data'])->name('container.logs.data');
                Route::get('/container/{id}/edit', [SuperController::class, 'container_edit'])->name('container.edit');
                Route::put('/container/{id}', [SuperController::class, 'container_update'])->name('container.update');
                Route::post('/container/{id}/update', [SuperController::class, 'container_update'])->name('container.update_post');
                Route::delete('/container/{id}', [SuperController::class, 'container_destroy'])->name('container.destroy');
                Route::get('/container/{id}', [SuperController::class, 'container_detail'])->name('container.show');

                // Master Komoditi
                Route::get('/komoditi', [SuperController::class, 'komoditi_index'])->name('komoditi');
                Route::get('/komoditi/create', [SuperController::class, 'komoditi_create'])->name('komoditi.create');
                Route::post('/komoditi', [SuperController::class, 'komoditi_store'])->name('komoditi.store');
                Route::get('/komoditi/{id}/edit', [SuperController::class, 'komoditi_edit'])->whereNumber('id')->name('komoditi.edit');
                Route::put('/komoditi/{id}', [SuperController::class, 'komoditi_update'])->whereNumber('id')->name('komoditi.update');
                Route::delete('/komoditi/{id}', [SuperController::class, 'komoditi_destroy'])->whereNumber('id')->name('komoditi.destroy');
            });

            // Nopol Auto-complete & Auto-correct Endpoint dari tabel container_lolo
            Route::get('/container/nopol-list', [SuperController::class, 'container_nopol_list'])->name('container_nopol_list');

            // Container Washing CRUD (tabel container_washing)
            Route::get('/container/washing', [SuperController::class, 'container_washing'])->name('container_washing');
            Route::post('/container/washing/data', [SuperController::class, 'container_washing_data'])->name('container_washing.data');
            Route::get('/container/washing/create', [SuperController::class, 'container_washing_create'])->name('container_washing_create');
            Route::get('/container/washing/export-excel', [SuperController::class, 'container_washing_export_excel'])->name('container_washing_export_excel');
            Route::get('/container/washing/export-pdf', [SuperController::class, 'container_washing_export_pdf'])->name('container_washing_export_pdf');
            Route::post('/container/washing/store', [SuperController::class, 'container_washing_store'])->name('container_washing_store');
            Route::put('/container/washing/files/{fileId}', [SuperController::class, 'container_washing_file_update'])->whereNumber('fileId')->name('container_washing_file_update');
            Route::post('/container/washing/files/{fileId}/update', [SuperController::class, 'container_washing_file_update'])->whereNumber('fileId')->name('container_washing_file_update_post');
            Route::delete('/container/washing/files/{fileId}', [SuperController::class, 'container_washing_file_destroy'])->whereNumber('fileId')->name('container_washing_file_destroy');
            Route::post('/container/washing/files/{fileId}/delete', [SuperController::class, 'container_washing_file_destroy'])->whereNumber('fileId')->name('container_washing_file_destroy_post');
            Route::get('/container/washing/{id}/edit', [SuperController::class, 'container_washing_edit'])->whereNumber('id')->name('container_washing_edit');
            Route::post('/container/washing/{id}/files', [SuperController::class, 'container_washing_file_store'])->whereNumber('id')->name('container_washing_file_store');
            Route::get('/container/washing/{id}', [SuperController::class, 'container_washing_show'])->whereNumber('id')->name('container_washing_show');
            Route::put('/container/washing/{id}', [SuperController::class, 'container_washing_update'])->whereNumber('id')->name('container_washing_update');
            Route::post('/container/washing/{id}/update', [SuperController::class, 'container_washing_update'])->whereNumber('id')->name('container_washing_update_post');
            Route::delete('/container/washing/{id}', [SuperController::class, 'container_washing_destroy'])->whereNumber('id')->name('container_washing_destroy');
            Route::post('/container/washing/{id}/delete', [SuperController::class, 'container_washing_destroy'])->whereNumber('id')->name('container_washing_destroy_post');

            // Container Damage Management Routes (FK -> container_lolo)
            Route::get('/container/damage', [SuperController::class, 'container_damage'])->name('container_damage');
            Route::get('/container/damage/create', [SuperController::class, 'container_damage_create'])->name('container_damage_create');
            Route::post('/container/damage', [SuperController::class, 'container_damage_store'])->name('container_damage_store');
            Route::get('/container/damage/{id}', [SuperController::class, 'container_damage_show'])->whereNumber('id')->name('container_damage_show');
            Route::get('/container/damage/{id}/edit', [SuperController::class, 'container_damage_edit'])->whereNumber('id')->name('container_damage_edit');
            Route::put('/container/damage/{id}', [SuperController::class, 'container_damage_update'])->whereNumber('id')->name('container_damage_update');
            Route::delete('/container/damage/{id}', [SuperController::class, 'container_damage_destroy'])->whereNumber('id')->name('container_damage_destroy');

            // Movement (Receiving & Delivery) Unified Import, Pre-Check Page, Stage, Commit & Template
            Route::get('/container/movement/import', [SuperController::class, 'container_movement_import_page'])->name('container_movement_import_page');
            Route::get('/container/movement/check-page', [SuperController::class, 'container_movement_check_page'])->name('container_movement_check_page');
            Route::post('/container/movement/stage', [SuperController::class, 'container_movement_stage'])->name('container_movement_stage');
            Route::post('/container/movement/check-analyze', [SuperController::class, 'container_movement_check_analyze'])->name('container_movement_check_analyze');
            Route::post('/container/movement/commit', [SuperController::class, 'container_movement_commit'])->name('container_movement_commit');
            Route::post('/container/movement/check', [SuperController::class, 'container_movement_check'])->name('container_movement_check');
            Route::post('/container/movement/import', [SuperController::class, 'container_movement_import'])->name('container_movement_import');
            Route::get('/container/movement/template', [SuperController::class, 'container_movement_template'])->name('container_movement_template');

            // Yard Occupancy & Block Capacity Separate Page
            Route::get('/container/yard', [SuperController::class, 'container_yard'])->name('container_yard');
            Route::get('/container/yard/export', [SuperController::class, 'container_yard_export'])->name('container_yard_export');
            Route::post('/container/yard/{id}/update', [SuperController::class, 'container_yard_update'])->whereNumber('id')->name('container_yard_update');
            Route::get('/container/occupancy', fn () => redirect()->route('super.container_yard'))->name('container_yard_alias');
            Route::get('/container/yard/block/{block}', [SuperController::class, 'container_yard_block'])->name('container_yard_block');
            Route::post('/container/yard/block/{id}/update', [SuperController::class, 'container_yard_block_update'])->name('container_yard_block_update');

            // CRUD Container Block Detail (Per Block Yard Slot Placement)
            Route::post('/container/yard/block/{id}/detail', [SuperController::class, 'container_block_detail_store'])->name('container_block_detail_store');
            Route::post('/container/yard/block/{id}/detail/batch', [SuperController::class, 'container_block_detail_batch_store'])->name('container_block_detail_batch_store');
            Route::post('/container/yard/block/{id}/detail/batch-action', [SuperController::class, 'container_block_detail_batch_action'])->name('container_block_detail_batch_action');
            Route::put('/container/yard/block/detail/{detailId}', [SuperController::class, 'container_block_detail_update'])->whereNumber('detailId')->name('container_block_detail_update');
            Route::post('/container/yard/block/detail/{detailId}/update', [SuperController::class, 'container_block_detail_update'])->whereNumber('detailId')->name('container_block_detail_update_post');
            Route::delete('/container/yard/block/detail/{detailId}', [SuperController::class, 'container_block_detail_destroy'])->whereNumber('detailId')->name('container_block_detail_destroy');
            Route::post('/container/yard/block/detail/{detailId}/delete', [SuperController::class, 'container_block_detail_destroy'])->whereNumber('detailId')->name('container_block_detail_destroy_post');

            Route::post('/container/yard/block/{id}/plot', [SuperController::class, 'container_yard_plot_store'])->name('container_yard_plot_store');
            Route::put('/container/yard/plot/{id}', [SuperController::class, 'container_yard_plot_update'])->whereNumber('id')->name('container_yard_plot_update');
            Route::post('/container/yard/plot/{id}/update', [SuperController::class, 'container_yard_plot_update'])->whereNumber('id')->name('container_yard_plot_update_post');
            Route::post('/container/yard/plot/{id}/status', [SuperController::class, 'container_yard_plot_status'])->whereNumber('id')->name('container_yard_plot_status');
            Route::delete('/container/yard/plot/{id}', [SuperController::class, 'container_yard_plot_destroy'])->whereNumber('id')->name('container_yard_plot_destroy');
            Route::post('/container/yard/plot/{id}/delete', [SuperController::class, 'container_yard_plot_destroy'])->whereNumber('id')->name('container_yard_plot_destroy_post');
            Route::post('/container/yard/block/{id}/fifo', [SuperController::class, 'container_yard_block_fifo_update'])->name('container_yard_block_fifo_update');
            Route::post('/container/yard/block/{id}/fifo-toggle', [SuperController::class, 'container_yard_block_fifo_toggle'])->name('container_yard_block_fifo_toggle');
            Route::post('/container/yard/fifo/reset-defaults', [SuperController::class, 'container_yard_fifo_reset_defaults'])->name('container_yard_fifo_reset_defaults');
            Route::post('/container/yard/fifo-vessel', [SuperController::class, 'container_yard_fifo_vessel_store'])->name('container_yard_fifo_vessel_store');
            Route::put('/container/yard/fifo-vessel/{id}', [SuperController::class, 'container_yard_fifo_vessel_update'])->whereNumber('id')->name('container_yard_fifo_vessel_update');
            Route::post('/container/yard/fifo-vessel/{id}/update', [SuperController::class, 'container_yard_fifo_vessel_update'])->whereNumber('id')->name('container_yard_fifo_vessel_update_post');
            Route::post('/container/yard/fifo-vessel/{id}/toggle', [SuperController::class, 'container_yard_fifo_vessel_toggle'])->whereNumber('id')->name('container_yard_fifo_vessel_toggle');
            Route::delete('/container/yard/fifo-vessel/{id}', [SuperController::class, 'container_yard_fifo_vessel_destroy'])->whereNumber('id')->name('container_yard_fifo_vessel_destroy');
            Route::post('/container/yard/fifo-vessel/{id}/delete', [SuperController::class, 'container_yard_fifo_vessel_destroy'])->whereNumber('id')->name('container_yard_fifo_vessel_destroy_post');

            // Yard Position Modification
            Route::get('/container/{id}/edit-yard', [SuperController::class, 'container_edit_yard'])->name('container_edit_yard');
            Route::post('/container/{id}/update-yard', [SuperController::class, 'container_update_yard'])->name('container_update_yard');

            // Container MLO CRUD (tabel container_mlo)
            Route::get('/container/mlo', [SuperController::class, 'container_mlo'])->name('container_mlo');
            Route::get('/container/mlo/create', [SuperController::class, 'container_mlo_create'])->name('container_mlo_create');
            Route::post('/container/mlo', [SuperController::class, 'container_mlo_store'])->name('container_mlo_store');
            Route::get('/container/mlo/{id}/containers', [SuperController::class, 'container_mlo_containers'])->whereNumber('id')->name('container_mlo_containers');
            Route::post('/container/filtered-containers/data', [SuperController::class, 'container_filtered_data'])->name('container_filtered_data');
            Route::get('/container/mlo/{id}', [SuperController::class, 'container_mlo_show'])->whereNumber('id')->name('container_mlo_show');
            Route::get('/container/mlo/{id}/edit', [SuperController::class, 'container_mlo_edit'])->whereNumber('id')->name('container_mlo_edit');
            Route::put('/container/mlo/{id}', [SuperController::class, 'container_mlo_update'])->whereNumber('id')->name('container_mlo_update');
            Route::delete('/container/mlo/{id}', [SuperController::class, 'container_mlo_destroy'])->whereNumber('id')->name('container_mlo_destroy');

            // Container Categories & Grades Management Routes
            Route::get('/container/categories', [SuperController::class, 'container_categories'])->name('container_categories');
            Route::get('/container/categories/create', [SuperController::class, 'container_category_create'])->name('container_category_create');
            Route::post('/container/categories', [SuperController::class, 'container_category_store'])->name('container_category_store');
            Route::get('/container/categories/{id}/containers', [SuperController::class, 'container_category_containers'])->whereNumber('id')->name('container_category_containers');
            Route::get('/container/categories/{id}', [SuperController::class, 'container_category_show'])->whereNumber('id')->name('container_category_show');
            Route::get('/container/categories/{id}/edit', [SuperController::class, 'container_category_edit'])->whereNumber('id')->name('container_category_edit');
            Route::put('/container/categories/{id}', [SuperController::class, 'container_category_update'])->name('container_category_update');
            Route::post('/container/categories/{id}/update', [SuperController::class, 'container_category_update'])->name('container_category_update_post');
            Route::delete('/container/categories/{id}', [SuperController::class, 'container_category_destroy'])->name('container_category_destroy');
            Route::post('/container/categories/{id}/delete', [SuperController::class, 'container_category_destroy'])->name('container_category_destroy_post');
            Route::post('/container/categories/{id}/toggle', [SuperController::class, 'container_category_toggle'])->name('container_category_toggle');

            Route::get('/container/grades', [SuperController::class, 'container_grades'])->name('container_grades');
            Route::get('/container/grades/create', [SuperController::class, 'container_grade_create'])->name('container_grade_create');
            Route::post('/container/grades', [SuperController::class, 'container_grade_store'])->name('container_grade_store');
            Route::get('/container/grades/{id}/containers', [SuperController::class, 'container_grade_containers'])->whereNumber('id')->name('container_grade_containers');
            Route::get('/container/grades/{id}', [SuperController::class, 'container_grade_show'])->whereNumber('id')->name('container_grade_show');
            Route::get('/container/grades/{id}/edit', [SuperController::class, 'container_grade_edit'])->whereNumber('id')->name('container_grade_edit');
            Route::put('/container/grades/{id}', [SuperController::class, 'container_grade_update'])->name('container_grade_update');
            Route::post('/container/grades/{id}/update', [SuperController::class, 'container_grade_update'])->name('container_grade_update_post');
            Route::delete('/container/grades/{id}', [SuperController::class, 'container_grade_destroy'])->name('container_grade_destroy');
            Route::post('/container/grades/{id}/delete', [SuperController::class, 'container_grade_destroy'])->name('container_grade_destroy_post');
            Route::post('/container/grades/{id}/toggle', [SuperController::class, 'container_grade_toggle'])->name('container_grade_toggle');

            // Container Sizes & Types (20_GP, 40_HC, etc.) Management Routes
            Route::get('/container/sizes', [SuperController::class, 'container_sizes'])->name('container_sizes');
            Route::get('/container/types', [SuperController::class, 'container_sizes'])->name('container_types');
            Route::get('/container/sizes/create', [SuperController::class, 'container_type_create'])->name('container_type_create');
            Route::post('/container/sizes', [SuperController::class, 'container_type_store'])->name('container_type_store');
            Route::get('/container/sizes/{id}/containers', [SuperController::class, 'container_type_containers'])->whereNumber('id')->name('container_type_containers');
            Route::get('/container/sizes/{id}', [SuperController::class, 'container_type_detail'])->whereNumber('id')->name('container_type_show');
            Route::get('/container/sizes/{id}/detail', [SuperController::class, 'container_type_detail'])->name('container_type_detail');
            Route::get('/container/sizes/{id}/edit', [SuperController::class, 'container_type_edit'])->name('container_type_edit');
            Route::put('/container/sizes/{id}', [SuperController::class, 'container_type_update'])->name('container_type_update');
            Route::post('/container/sizes/{id}/update', [SuperController::class, 'container_type_update'])->name('container_type_update_post');
            Route::delete('/container/sizes/{id}', [SuperController::class, 'container_type_destroy'])->name('container_type_destroy');
            Route::post('/container/sizes/{id}/delete', [SuperController::class, 'container_type_destroy'])->name('container_type_destroy_post');
            Route::post('/container/sizes/{id}/toggle', [SuperController::class, 'container_type_toggle'])->name('container_type_toggle');
            
            // Container TEUs Factor & Yard Capacity Setting Routes
            Route::get('/container/teus', [SuperController::class, 'container_teus'])->name('container_teus');
            Route::get('/container/teus-settings', [SuperController::class, 'container_teus'])->name('container_teus_settings');
            Route::post('/container/teus/update-types', [SuperController::class, 'container_teus_update_types'])->name('container_teus_update_types');
            Route::post('/container/teus/update-capacity', [SuperController::class, 'container_teus_update_capacity'])->name('container_teus_update_capacity');
            Route::post('/container/teus/reset-defaults', [SuperController::class, 'container_teus_reset_defaults'])->name('container_teus_reset_defaults');
            Route::post('/container/teus/store-type', [SuperController::class, 'container_teus_store_type'])->name('container_teus_store_type');
            
            // Customer Management Routes
            Route::get('/customer', [SuperController::class, 'customer'])->name('customer');
            Route::get('/customer/create', [SuperController::class, 'customer_create'])->name('customer_create');
            Route::post('/customer/store', [SuperController::class, 'customer_store'])->name('customer_store');
            Route::post('/customer/data_store', [SuperController::class, 'customer_store'])->name('customer_data_store');
            
            // Dedicated Separate Pages per Customer
            Route::get('/customer/{id}', [SuperController::class, 'customer_detail'])->name('customer_detail');
            Route::get('/customer/{id}/detail', [SuperController::class, 'customer_detail'])->name('customer_detail_alias');
            Route::get('/customer/{id}/containers', [SuperController::class, 'customer_containers'])->name('customer_containers');
            Route::get('/customer/{id}/container-page', [SuperController::class, 'customer_containers'])->name('customer_containers_alias');
            Route::get('/customer/{id}/vessels', [SuperController::class, 'customer_vessels'])->name('customer_vessels');
            Route::get('/customer/{id}/kapal', [SuperController::class, 'customer_vessels'])->name('customer_vessels_alias');
            Route::get('/customer/{id}/categories', [SuperController::class, 'customer_categories'])->name('customer_categories');
            Route::get('/customer/{id}/kategori', [SuperController::class, 'customer_categories'])->name('customer_categories_alias');
            Route::get('/customer/{id}/profile', [SuperController::class, 'customer_profile'])->name('customer_profile');
            Route::get('/customer/{id}/kontrak', [SuperController::class, 'customer_profile'])->name('customer_profile_alias');
            Route::get('/customer/{id}/gate-history', [SuperController::class, 'customer_gate_history'])->name('customer_gate_history');
            Route::get('/customer/{id}/gate', [SuperController::class, 'customer_gate_history'])->name('customer_gate_history_alias');

            Route::get('/customer/{id}/edit', [SuperController::class, 'customer_edit'])->name('customer_edit');
            Route::put('/customer/{id}', [SuperController::class, 'customer_update'])->name('customer_update');
            Route::post('/customer/{id}/update', [SuperController::class, 'customer_update'])->name('customer_update_post');
            Route::delete('/customer/{id}', [SuperController::class, 'customer_destroy'])->name('customer_destroy');
            Route::post('/customer/{id}/delete', [SuperController::class, 'customer_destroy'])->name('customer_destroy_post');

            // Sub-actions on Customer Detail: Master Kontainer & Kapal & Kategori
            Route::post('/customer/{id}/container', [SuperController::class, 'customer_container_store'])->name('customer_container_store');
            Route::post('/customer/{id}/containers/batch-import', [SuperController::class, 'customer_container_batch_import'])->name('customer_container_batch_import');
            Route::post('/customer/{id}/containers/batch-generate', [SuperController::class, 'customer_container_batch_generate'])->name('customer_container_batch_generate');
            Route::get('/customer/{id}/containers/template', [SuperController::class, 'customer_container_template'])->name('customer_container_template');
            Route::delete('/customer/{id}/container/{container_id}', [SuperController::class, 'customer_container_destroy'])->name('customer_container_destroy');
            Route::post('/customer/{id}/container/{container_id}/delete', [SuperController::class, 'customer_container_destroy'])->name('customer_container_destroy_post');
            Route::get('/customer/{id}/container/{container_id}/edit', [SuperController::class, 'customer_container_edit'])->name('customer_container_edit');
            Route::get('/customer/{id}/containers/{container_id}/edit', [SuperController::class, 'customer_container_edit'])->name('customer_container_edit_alias');
            Route::put('/customer/{id}/container/{container_id}', [SuperController::class, 'customer_container_update'])->name('customer_container_update');
            Route::post('/customer/{id}/container/{container_id}/update', [SuperController::class, 'customer_container_update'])->name('customer_container_update_post');
            Route::post('/customer/{id}/containers/batch-update', [SuperController::class, 'customer_container_batch_update'])->name('customer_container_batch_update');

            Route::get('/customer/{id}/vessel/{vessel_id}', [SuperController::class, 'customer_vessel_detail'])->name('customer_vessel_detail');
            Route::get('/customer/{id}/vessels/{vessel_id}', [SuperController::class, 'customer_vessel_detail'])->name('customer_vessel_detail_alias');
            Route::get('/customer/{id}/vessel/{vessel_id}/edit', [SuperController::class, 'customer_vessel_edit'])->name('customer_vessel_edit');
            Route::get('/customer/{id}/vessels/{vessel_id}/edit', [SuperController::class, 'customer_vessel_edit'])->name('customer_vessel_edit_alias');

            Route::post('/customer/{id}/vessel', [SuperController::class, 'customer_vessel_store'])->name('customer_vessel_store');
            Route::put('/customer/{id}/vessel/{vessel_id}', [SuperController::class, 'customer_vessel_update'])->name('customer_vessel_update');
            Route::post('/customer/{id}/vessel/{vessel_id}/update', [SuperController::class, 'customer_vessel_update'])->name('customer_vessel_update_post');
            Route::delete('/customer/{id}/vessel/{vessel_id}', [SuperController::class, 'customer_vessel_destroy'])->name('customer_vessel_destroy');
            Route::post('/customer/{id}/vessel/{vessel_id}/delete', [SuperController::class, 'customer_vessel_destroy'])->name('customer_vessel_destroy_post');

            Route::post('/customer/{id}/categories', [SuperController::class, 'customer_category_store'])->name('customer_category_store');
            Route::put('/customer/{id}/categories/{cat_id}', [SuperController::class, 'customer_category_update'])->name('customer_category_update');
            Route::post('/customer/{id}/categories/{cat_id}/update', [SuperController::class, 'customer_category_update'])->name('customer_category_update_post');
            Route::delete('/customer/{id}/categories/{cat_id}', [SuperController::class, 'customer_category_destroy'])->name('customer_category_destroy');
            Route::post('/customer/{id}/categories/{cat_id}/delete', [SuperController::class, 'customer_category_destroy'])->name('customer_category_destroy_post');

            Route::post('/customer/{id}/grades', [SuperController::class, 'customer_grade_store'])->name('customer_grade_store');
            Route::put('/customer/{id}/grades/{grade_id}', [SuperController::class, 'customer_grade_update'])->name('customer_grade_update');
            Route::post('/customer/{id}/grades/{grade_id}/update', [SuperController::class, 'customer_grade_update'])->name('customer_grade_update_post');
            Route::delete('/customer/{id}/grades/{grade_id}', [SuperController::class, 'customer_grade_destroy'])->name('customer_grade_destroy');
            Route::post('/customer/{id}/grades/{grade_id}/delete', [SuperController::class, 'customer_grade_destroy'])->name('customer_grade_destroy_post');
            Route::post('/customer/{id}/sync-categories', [SuperController::class, 'customer_sync_categories'])->name('customer_sync_categories');

            // Customer Portal Login Account Management (On-Demand)
            Route::post('/customer/{id}/create-login', [SuperController::class, 'customer_create_login'])->name('customer_create_login');
            Route::post('/customer/{id}/revoke-login', [SuperController::class, 'customer_revoke_login'])->name('customer_revoke_login');
            Route::post('/customer/{id}/reset-password', [SuperController::class, 'customer_reset_password'])->name('customer_reset_password');

            // Customer Master Rate Tarif Semua Kegiatan (LOLO, Storage, Gudang, Storage Gudang, Washing, Repair, Lain-lain)
            Route::post('/customer/{id}/rates', [CustomerRateController::class, 'store'])->name('customer_rate_store');
            Route::post('/customer/{id}/rates/copy-defaults', [CustomerRateController::class, 'copyDefaults'])->name('customer_rate_copy_defaults');
            Route::put('/customer/{id}/rates/{rateId}', [CustomerRateController::class, 'update'])->whereNumber('rateId')->name('customer_rate_update');
            Route::post('/customer/{id}/rates/{rateId}/toggle', [CustomerRateController::class, 'toggle'])->whereNumber('rateId')->name('customer_rate_toggle');
            Route::delete('/customer/{id}/rates/{rateId}', [CustomerRateController::class, 'destroy'])->whereNumber('rateId')->name('customer_rate_destroy');

            // Customer Contracts Management Routes
            Route::get('/contract', [SuperController::class, 'contract'])->name('contract');
            Route::get('/customer/contracts', [SuperController::class, 'contract'])->name('customer_contracts');
            Route::post('/contract', [SuperController::class, 'contract_store'])->name('contract_store');
            Route::post('/contract/store', [SuperController::class, 'contract_store'])->name('contract_store_post');
            Route::put('/contract/{id}', [SuperController::class, 'contract_update'])->name('contract_update');
            Route::post('/contract/{id}/update', [SuperController::class, 'contract_update'])->name('contract_update_post');
            Route::delete('/contract/{id}', [SuperController::class, 'contract_destroy'])->name('contract_destroy');
            Route::post('/contract/{id}/delete', [SuperController::class, 'contract_destroy'])->name('contract_destroy_post');
            Route::post('/contract/{id}/renew', [SuperController::class, 'contract_renew'])->name('contract_renew');
            Route::post('/contract/{id}/terminate', [SuperController::class, 'contract_terminate'])->name('contract_terminate');
            Route::get('/contract/export/excel', [SuperController::class, 'contract_export_excel'])->name('contract_export_excel');
            Route::get('/contract/{id}/print', [SuperController::class, 'contract_print'])->name('contract_print');

            Route::get('/user', [SuperController::class, 'users'])->name('user');
            Route::get('/user/create', [SuperController::class, 'user_create'])->name('user_create');
            Route::post('/user/store', [SuperController::class, 'user_store'])->name('user_store');
            Route::post('/user/data_store', [SuperController::class, 'user_store'])->name('user_data_store');
            Route::get('/user/customer/create', [SuperController::class, 'user_customer_create'])->name('user_customer_create');
            Route::post('/user/customer/store', [SuperController::class, 'user_customer_store'])->name('user_customer_store');
            Route::get('/user/washing', [SuperController::class, 'user_washing'])->name('user_washing');
            Route::post('/user/washing/store', [SuperController::class, 'user_washing_store'])->name('user_washing_store');
            Route::put('/user/washing/{id}', [SuperController::class, 'user_washing_update'])->name('user_washing_update');
            Route::post('/user/washing/{id}/update', [SuperController::class, 'user_washing_update'])->name('user_washing_update_post');
            Route::delete('/user/washing/{id}', [SuperController::class, 'user_washing_destroy'])->name('user_washing_destroy');
            Route::post('/user/washing/{id}/delete', [SuperController::class, 'user_washing_destroy'])->name('user_washing_destroy_post');
            Route::get('/user/level', [SuperController::class, 'user_level'])->name('user_level');
            Route::get('/user/level/create', [SuperController::class, 'user_level_create'])->name('user_level_create');
            Route::post('/user/level/store', [SuperController::class, 'user_level_store'])->name('user_level_store');
            Route::get('/user/level/{id}/edit', [SuperController::class, 'user_level_edit'])->name('user_level_edit');
            Route::put('/user/level/{id}', [SuperController::class, 'user_level_update'])->name('user_level_update');
            Route::post('/user/level/{id}/update', [SuperController::class, 'user_level_update'])->name('user_level_update_post');
            Route::delete('/user/level/{id}', [SuperController::class, 'user_level_destroy'])->name('user_level_destroy');
            Route::post('/user/level/{id}/delete', [SuperController::class, 'user_level_destroy'])->name('user_level_destroy_post');
            Route::get('/user/{id}/edit', [SuperController::class, 'user_edit'])->name('user_edit');
            Route::put('/user/{id}', [SuperController::class, 'user_update'])->name('user_update');
            Route::post('/user/{id}/update', [SuperController::class, 'user_update'])->name('user_update_post');
            Route::post('/user/{id}/status', [SuperController::class, 'user_update_status'])->name('user_update_status');
            Route::delete('/user/{id}', [SuperController::class, 'user_destroy'])->name('user_destroy');
            Route::post('/user/{id}/delete', [SuperController::class, 'user_destroy'])->name('user_destroy_post');
            
            // Calendar & Scheduling Routes
            Route::get('/calendar', [SuperController::class, 'calendar'])->name('calendar');
            Route::post('/calendar', [SuperController::class, 'calendar_store'])->name('calendar_store');
            Route::put('/calendar/{id}', [SuperController::class, 'calendar_update'])->name('calendar_update');
            Route::post('/calendar/{id}/update', [SuperController::class, 'calendar_update'])->name('calendar_update_post');
            Route::delete('/calendar/{id}', [SuperController::class, 'calendar_destroy'])->name('calendar_destroy');
            Route::post('/calendar/{id}/delete', [SuperController::class, 'calendar_destroy'])->name('calendar_destroy_post');
            Route::get('/calendar/export', [SuperController::class, 'calendar_export'])->name('calendar_export');

            // Document Management Routes
            Route::get('/document', [SuperController::class, 'document'])->name('document');
            Route::post('/document/upload', [SuperController::class, 'document_upload'])->name('document_upload');
            Route::put('/document/{id}', [SuperController::class, 'document_update'])->name('document_update');
            Route::post('/document/{id}/update', [SuperController::class, 'document_update'])->name('document_update_post');
            Route::delete('/document/{id}', [SuperController::class, 'document_destroy'])->name('document_destroy');
            Route::post('/document/{id}/delete', [SuperController::class, 'document_destroy'])->name('document_destroy_post');
            Route::get('/document/{id}/download', [SuperController::class, 'document_download'])->name('document_download');
            
            Route::get('/reports', [SuperController::class, 'reports'])->name('reports');
            Route::get('/reports/vessel', [SuperController::class, 'reports_vessel'])->name('reports.vessel');
            Route::post('/reports/vessel/data', [SuperController::class, 'reports_vessel_data'])->name('reports.vessel.data');
            Route::post('/reports/vessel/detail', [SuperController::class, 'reports_vessel_detail_open'])->name('reports.vessel.detail.open');
            Route::get('/reports/vessel/detail', [SuperController::class, 'reports_vessel_detail'])->name('reports.vessel.detail');
            Route::post('/reports/vessel/detail/data', [SuperController::class, 'reports_vessel_detail_data'])->name('reports.vessel.detail.data');
            Route::post('/reports/vessel/detail/export', [SuperController::class, 'reports_vessel_detail_export'])->name('reports.vessel.detail.export');
            Route::post('/reports/vessel/export', [SuperController::class, 'reports_vessel_export'])->name('reports.vessel.export');

            Route::get('/reports/mlo', [SuperController::class, 'reports_mlo'])->name('reports.mlo');
            Route::post('/reports/mlo/data', [SuperController::class, 'reports_mlo_data'])->name('reports.mlo.data');
            Route::post('/reports/mlo/detail', [SuperController::class, 'reports_mlo_detail_open'])->name('reports.mlo.detail.open');
            Route::get('/reports/mlo/detail', [SuperController::class, 'reports_mlo_detail'])->name('reports.mlo.detail');
            Route::post('/reports/mlo/detail/data', [SuperController::class, 'reports_mlo_detail_data'])->name('reports.mlo.detail.data');
            Route::post('/reports/mlo/detail/export', [SuperController::class, 'reports_mlo_detail_export'])->name('reports.mlo.detail.export');
            Route::post('/reports/mlo/export', [SuperController::class, 'reports_mlo_export'])->name('reports.mlo.export');

            Route::get('/reports/early-stack-full', [SuperController::class, 'reports_early_stack_full'])->name('reports.early_stack_full');
            Route::post('/reports/early-stack-full/data', [SuperController::class, 'reports_early_stack_full_data'])->name('reports.early_stack_full.data');
            Route::post('/reports/early-stack-full/detail', [SuperController::class, 'reports_early_stack_full_detail_open'])->name('reports.early_stack_full.detail.open');
            Route::get('/reports/early-stack-full/detail', [SuperController::class, 'reports_early_stack_full_detail'])->name('reports.early_stack_full.detail');
            Route::post('/reports/early-stack-full/detail/data', [SuperController::class, 'reports_early_stack_full_detail_data'])->name('reports.early_stack_full.detail.data');
            Route::post('/reports/early-stack-full/detail/export', [SuperController::class, 'reports_early_stack_full_detail_export'])->name('reports.early_stack_full.detail.export');
            Route::post('/reports/early-stack-full/export', [SuperController::class, 'reports_early_stack_full_export'])->name('reports.early_stack_full.export');

            Route::get('/settings', [SuperController::class, 'settings'])->name('settings');

            // Activity Notifications (SuperAdmin)
            Route::get('/notifications', [SuperController::class, 'notifications'])->name('notifications');
            Route::post('/notifications/data', [SuperController::class, 'notifications_data'])->name('notifications.data');
            Route::get('/notifications/summary', [SuperController::class, 'notifications_summary'])->name('notifications.summary');
            Route::post('/notifications/read-all', [SuperController::class, 'notifications_mark_all_read'])->name('notifications.read_all');
            Route::post('/notifications/{id}/read', [SuperController::class, 'notifications_mark_read'])->whereNumber('id')->name('notifications.read');
            Route::delete('/notifications/clear/read', [SuperController::class, 'notifications_clear_read'])->name('notifications.clear_read');
            Route::delete('/notifications/{id}', [SuperController::class, 'notifications_destroy'])->whereNumber('id')->name('notifications.destroy');

            // News / Berita & Pengumuman Management
            Route::get('/news', [SuperController::class, 'news'])->name('news');
            Route::post('/news', [SuperController::class, 'news_store'])->name('news_store');
            Route::post('/news/store', [SuperController::class, 'news_store'])->name('news_store_post');
            Route::put('/news/{id}', [SuperController::class, 'news_update'])->name('news_update');
            Route::post('/news/{id}/update', [SuperController::class, 'news_update'])->name('news_update_post');
            Route::delete('/news/{id}', [SuperController::class, 'news_destroy'])->name('news_destroy');
            Route::post('/news/{id}/delete', [SuperController::class, 'news_destroy'])->name('news_destroy_post');
            Route::post('/news/{id}/toggle-status', [SuperController::class, 'news_toggle_status'])->name('news_toggle_status');
            Route::post('/news/{id}/toggle-featured', [SuperController::class, 'news_toggle_featured'])->name('news_toggle_featured');

            // =================================================================
            // Modul Keuangan, Billing & Laporan Laba Rugi
            // =================================================================
            Route::prefix('finance')->name('finance.')->group(function () {
                Route::get('/dashboard', [FinanceController::class, 'dashboard'])->name('dashboard');
                Route::get('/invoices', [FinanceController::class, 'invoices'])->name('invoices');
                Route::get('/invoices/create', [FinanceController::class, 'invoice_create'])->name('invoice_create');
                Route::post('/invoices', [FinanceController::class, 'invoice_store'])->name('invoice_store');
                Route::get('/invoices/{id}/edit', [FinanceController::class, 'invoice_edit'])->name('invoice_edit');
                Route::put('/invoices/{id}', [FinanceController::class, 'invoice_update'])->name('invoice_update');
                Route::post('/invoices/{id}/update', [FinanceController::class, 'invoice_update_post'])->name('invoice_update_post');
                Route::post('/invoices/{id}/pay', [FinanceController::class, 'invoice_pay'])->name('invoice_pay');
                Route::delete('/invoices/{id}', [FinanceController::class, 'invoice_destroy'])->name('invoice_destroy');
                Route::post('/invoices/{id}/delete', [FinanceController::class, 'invoice_destroy'])->name('invoice_destroy_post');
                Route::get('/invoice/{id}/print', [FinanceController::class, 'invoice_print'])->name('invoice_print');
                Route::get('/invoices/export', [FinanceController::class, 'export_excel'])->name('export_excel');
                Route::post('/invoices/generate', [FinanceController::class, 'invoice_generate'])->name('invoice_generate');
                Route::post('/invoices/rules', [FinanceController::class, 'invoice_rules_update'])->name('invoice_rules_update');

                Route::get('/storage', [FinanceController::class, 'storage'])->name('storage');
                Route::get('/lolo', [FinanceController::class, 'lolo'])->name('lolo');
                Route::get('/warehouse', [FinanceController::class, 'warehouse'])->name('warehouse');
                Route::get('/profit-loss', [FinanceController::class, 'profit_loss'])->name('profit_loss');
                Route::get('/expenses', [FinanceController::class, 'expenses'])->name('expenses');
                Route::post('/expenses', [FinanceController::class, 'expense_store'])->name('expense_store');
                Route::delete('/expenses/{id}', [FinanceController::class, 'expense_destroy'])->name('expense_destroy');
                Route::post('/expenses/{id}/delete', [FinanceController::class, 'expense_destroy'])->name('expense_destroy_post');

                Route::get('/settings', [FinanceController::class, 'settings'])->name('settings');
                Route::post('/settings', [FinanceController::class, 'settings_update'])->name('settings_update');
                Route::put('/settings', [FinanceController::class, 'settings_update'])->name('settings_update_put');

                // Master Tarif & Harga Layanan Depo (LoLo, Storage Kontainer, Storage Gudang, Washing, Repair, dan lainnya)
                Route::get('/tariffs', [FinanceController::class, 'tariffs'])->name('tariffs');
                Route::post('/tariffs', [FinanceController::class, 'tariff_store'])->name('tariff_store');
                Route::get('/tariffs/api/list', [FinanceController::class, 'tariffs_api'])->name('tariffs_api');
                Route::get('/tariffs/{id}/data', [FinanceController::class, 'tariff_show'])->name('tariff_show');
                Route::put('/tariffs/{id}', [FinanceController::class, 'tariff_update'])->name('tariff_update');
                Route::post('/tariffs/{id}/update', [FinanceController::class, 'tariff_update'])->name('tariff_update_post');
                Route::delete('/tariffs/{id}', [FinanceController::class, 'tariff_destroy'])->name('tariff_destroy');
                Route::post('/tariffs/{id}/delete', [FinanceController::class, 'tariff_destroy'])->name('tariff_destroy_post');
                Route::post('/tariffs/{id}/toggle-status', [FinanceController::class, 'tariff_toggle_status'])->name('tariff_toggle_status');
            });

            // =================================================================
            // Modul Gudang / Warehouse Management System (WMS)
            // =================================================================
            Route::prefix('warehouse')->name('warehouse.')->group(function () {
                Route::get('/dashboard', [WarehouseController::class, 'dashboard'])->name('dashboard');
                Route::get('/', [WarehouseController::class, 'dashboard'])->name('index');
                
                // List Barang / Inventory
                Route::get('/items', [WarehouseController::class, 'items'])->name('items');
                Route::post('/items', [WarehouseController::class, 'item_store'])->name('item_store');
                Route::post('/items/store', [WarehouseController::class, 'item_store'])->name('item_store_post');
                Route::put('/items/{id}', [WarehouseController::class, 'item_update'])->name('item_update');
                Route::post('/items/{id}/update', [WarehouseController::class, 'item_update'])->name('item_update_post');
                Route::delete('/items/{id}', [WarehouseController::class, 'item_destroy'])->name('item_destroy');
                Route::post('/items/{id}/delete', [WarehouseController::class, 'item_destroy'])->name('item_destroy_post');
                Route::get('/items/export', [WarehouseController::class, 'item_export'])->name('item_export');

                // Sewa Gudang / Leases
                Route::get('/leases', [WarehouseController::class, 'leases'])->name('leases');
                Route::post('/leases', [WarehouseController::class, 'lease_store'])->name('lease_store');
                Route::post('/leases/store', [WarehouseController::class, 'lease_store'])->name('lease_store_post');
                Route::put('/leases/{id}', [WarehouseController::class, 'lease_update'])->name('lease_update');
                Route::post('/leases/{id}/update', [WarehouseController::class, 'lease_update'])->name('lease_update_post');
                Route::post('/leases/{id}/renew', [WarehouseController::class, 'lease_renew'])->name('lease_renew');
                Route::post('/leases/{id}/terminate', [WarehouseController::class, 'lease_terminate'])->name('lease_terminate');
                Route::delete('/leases/{id}', [WarehouseController::class, 'lease_destroy'])->name('lease_destroy');
                Route::post('/leases/{id}/delete', [WarehouseController::class, 'lease_destroy'])->name('lease_destroy_post');
                Route::get('/lease/{id}/print', [WarehouseController::class, 'lease_print'])->name('lease_print');

                // Storage & Tata Ruang Gudang / Racks
                Route::get('/storage', [WarehouseController::class, 'storage'])->name('storage');
                Route::post('/facilities', [WarehouseController::class, 'warehouse_store'])->name('warehouse_store');
                Route::put('/facilities/{id}', [WarehouseController::class, 'warehouse_update'])->name('warehouse_update');
                Route::post('/facilities/{id}/update', [WarehouseController::class, 'warehouse_update'])->name('warehouse_update_post');
                Route::delete('/facilities/{id}', [WarehouseController::class, 'warehouse_destroy'])->name('warehouse_destroy');
                Route::post('/facilities/{id}/delete', [WarehouseController::class, 'warehouse_destroy'])->name('warehouse_destroy_post');

                Route::post('/locations', [WarehouseController::class, 'location_store'])->name('location_store');
                Route::put('/locations/{id}', [WarehouseController::class, 'location_update'])->name('location_update');
                Route::post('/locations/{id}/update', [WarehouseController::class, 'location_update'])->name('location_update_post');
                Route::delete('/locations/{id}', [WarehouseController::class, 'location_destroy'])->name('location_destroy');
                Route::post('/locations/{id}/delete', [WarehouseController::class, 'location_destroy'])->name('location_destroy_post');

                // Mutasi Barang (Inbound & Outbound)
                Route::get('/movements', [WarehouseController::class, 'movements'])->name('movements');
                Route::post('/movements', [WarehouseController::class, 'movement_store'])->name('movement_store');
                Route::post('/movements/store', [WarehouseController::class, 'movement_store'])->name('movement_store_post');
                Route::delete('/movements/{id}', [WarehouseController::class, 'movement_destroy'])->name('movement_destroy');
                Route::post('/movements/{id}/delete', [WarehouseController::class, 'movement_destroy'])->name('movement_destroy_post');
                Route::get('/movement/{id}/print', [WarehouseController::class, 'movement_print'])->name('movement_print');
            });

            // Profil Pengguna (Super Admin)
            Route::get('/profile', [SuperController::class, 'profile'])->name('profile');
            Route::put('/profile', [SuperController::class, 'profile_update'])->name('profile_update');
            Route::post('/profile', [SuperController::class, 'profile_update'])->name('profile_update_post');
            Route::post('/profile/avatar', [SuperController::class, 'profile_avatar_update'])->name('profile_avatar_update');
            Route::delete('/profile/avatar', [SuperController::class, 'profile_avatar_remove'])->name('profile_avatar_remove');
            Route::post('/profile/avatar/remove', [SuperController::class, 'profile_avatar_remove'])->name('profile_avatar_remove_post');
            Route::get('/profile/password', [SuperController::class, 'profile_password'])->name('profile_password');
            Route::put('/profile/password', [SuperController::class, 'profile_password_update'])->name('profile_password_update');
            Route::post('/profile/password', [SuperController::class, 'profile_password_update'])->name('profile_password_update_post');
    });

    // --- KELOMPOK GATE (Dashboard, Master Container Read-Only, Receiving, Delivery, Lihat Blok) ---
    Route::prefix('gate')
        ->name('gate.')
        ->middleware(['role:gate'])
        ->group(function () {
            Route::get('/dashboard', [GateController::class, 'dashboard'])->name('dashboard');
            Route::get('/maritime-telemetry', [GateController::class, 'maritime_telemetry'])->name('maritime_telemetry');
            Route::post('/maritime-telemetry/ingest', [GateController::class, 'maritime_telemetry_ingest'])->name('maritime_telemetry.ingest');
            Route::redirect('/container', '/gate/master-data/container');

            Route::get('/container/receiving', [GateController::class, 'receiving'])->name('container_receiving');
            Route::get('/container/receiving/create', [GateController::class, 'receivingCreate'])->name('container_receiving_create');
            Route::post('/container/receiving', [GateController::class, 'receivingStore'])->name('container_receiving_store');
            Route::get('/container/receiving/{id}/detail', [SuperController::class, 'container_receiving_detail'])->name('container_receiving_detail');
            Route::get('/container/receiving/{id}/pdf', [SuperController::class, 'container_receiving_pdf'])->name('container_receiving_pdf');
            Route::get('/container/receiving/{id}/pdf-preview', [SuperController::class, 'container_receiving_pdf_preview'])->name('container_receiving_pdf_preview');

            Route::get('/container/delivery', [GateController::class, 'delivery'])->name('container_delivery');
            Route::get('/container/delivery/create', [GateController::class, 'deliveryCreate'])->name('container_delivery_create');
            Route::post('/container/delivery', [GateController::class, 'deliveryStore'])->name('container_delivery_store');
            Route::post('/container/delivery/check-fifo', [SuperController::class, 'container_delivery_check_fifo'])->name('container_delivery_check_fifo');
            Route::get('/container/delivery/{id}/detail', [SuperController::class, 'container_delivery_detail'])->name('container_delivery_detail');
            Route::get('/container/delivery/{id}/pdf', [SuperController::class, 'container_delivery_pdf'])->name('container_delivery_pdf');
            Route::get('/container/delivery/{id}/pdf-preview', [SuperController::class, 'container_delivery_pdf_preview'])->name('container_delivery_pdf_preview');

            Route::get('/container/nopol-list', [SuperController::class, 'container_nopol_list'])->name('container_nopol_list');

            Route::get('/container/mlo', [GateController::class, 'containerMlo'])->name('container_mlo');
            Route::get('/container/mlo/{id}', [GateController::class, 'containerMloShow'])->whereNumber('id')->name('container_mlo_show');
            Route::get('/container/mlo/{id}/containers', [GateController::class, 'containerMloContainers'])->whereNumber('id')->name('container_mlo_containers');
            Route::get('/container/stock', [GateController::class, 'containerStock'])->name('container_stock');
            Route::post('/container/stock/data', [GateController::class, 'containerStockData'])->name('container_stock_data');
            Route::post('/container/filtered-containers/data', [GateController::class, 'container_filtered_data'])->name('container_filtered_data');
            Route::get('/container/washing', [GateController::class, 'washing'])->name('container_washing');
            Route::post('/container/washing/data', [GateController::class, 'washingData'])->name('container_washing.data');
            Route::get('/container/washing/{id}', [GateController::class, 'washingShow'])->whereNumber('id')->name('container_washing_show');

            Route::get('/container/yard', [GateController::class, 'yard'])->name('container_yard');
            Route::get('/container/yard/block/{block}', [GateController::class, 'yardBlock'])->name('container_yard_block');

            // Transaksi LOLO (Copy dari Super Admin)
            Route::get('/lolo', [GateController::class, 'container_lolo'])->name('container_lolo');
            Route::get('/lolo/receiving', [GateController::class, 'container_lolo_receiving'])->name('lolo_receiving');
            Route::get('/lolo/delivery', [GateController::class, 'container_lolo_delivery'])->name('lolo_delivery');
            Route::get('/lolo/relokasi', [GateController::class, 'container_lolo_relokasi'])->name('lolo_relokasi');
            Route::post('/lolo/data', [GateController::class, 'container_lolo_data'])->name('container_lolo_data');
            Route::post('/lolo/export-excel', [GateController::class, 'container_lolo_export_excel'])->name('lolo.export_excel');
            Route::post('/lolo/export-pdf', [GateController::class, 'container_lolo_export_pdf'])->name('lolo.export_pdf');
            Route::post('/lolo/approvals/data', [GateController::class, 'loloApprovalsData'])->name('lolo_approvals_data');
            Route::get('/lolo/create', [GateController::class, 'container_lolo_create'])->name('container_lolo_create');
            Route::get('/lolo/containers/search', [GateController::class, 'container_lolo_search_containers'])->name('lolo.containers.search');
            Route::post('/lolo', [GateController::class, 'container_lolo_store'])->name('container_lolo_store');
            Route::get('/lolo/{id}', [GateController::class, 'container_lolo_show'])->whereNumber('id')->name('container_lolo_show');
            Route::get('/lolo/{id}/eir', [GateController::class, 'container_lolo_eir'])->whereNumber('id')->name('container_lolo_eir');
            Route::get('/lolo/{id}/surat-jalan', [GateController::class, 'container_lolo_surat_jalan'])->whereNumber('id')->name('container_lolo_surat_jalan');
            Route::post('/lolo/{id}/request-approval', [GateController::class, 'requestLoloApproval'])->whereNumber('id')->name('lolo_request_approval');
            Route::get('/lolo/{id}/edit', [GateController::class, 'container_lolo_edit'])->whereNumber('id')->name('container_lolo_edit');
            Route::put('/lolo/{id}', [GateController::class, 'container_lolo_update'])->whereNumber('id')->name('container_lolo_update');
            Route::delete('/lolo/{id}', [GateController::class, 'container_lolo_destroy'])->whereNumber('id')->name('container_lolo_destroy');

            // Laporan (Copy dari Super Admin)
            Route::match(['get', 'post'], '/lolo/report', [GateController::class, 'container_report'])->name('lolo.report');
            Route::match(['get', 'post'], '/lolo/report/export', [GateController::class, 'container_report_export'])->name('lolo.report.export');

            Route::get('/reports', [GateController::class, 'reports'])->name('reports');
            Route::get('/reports/vessel', [GateController::class, 'reports_vessel'])->name('reports.vessel');
            Route::post('/reports/vessel/data', [GateController::class, 'reports_vessel_data'])->name('reports.vessel.data');
            Route::post('/reports/vessel/detail', [GateController::class, 'reports_vessel_detail_open'])->name('reports.vessel.detail.open');
            Route::get('/reports/vessel/detail', [GateController::class, 'reports_vessel_detail'])->name('reports.vessel.detail');
            Route::post('/reports/vessel/detail/data', [GateController::class, 'reports_vessel_detail_data'])->name('reports.vessel.detail.data');
            Route::post('/reports/vessel/detail/export', [GateController::class, 'reports_vessel_detail_export'])->name('reports.vessel.detail.export');
            Route::post('/reports/vessel/export', [GateController::class, 'reports_vessel_export'])->name('reports.vessel.export');

            Route::get('/reports/mlo', [GateController::class, 'reports_mlo'])->name('reports.mlo');
            Route::post('/reports/mlo/data', [GateController::class, 'reports_mlo_data'])->name('reports.mlo.data');
            Route::post('/reports/mlo/detail', [GateController::class, 'reports_mlo_detail_open'])->name('reports.mlo.detail.open');
            Route::get('/reports/mlo/detail', [GateController::class, 'reports_mlo_detail'])->name('reports.mlo.detail');
            Route::post('/reports/mlo/detail/data', [GateController::class, 'reports_mlo_detail_data'])->name('reports.mlo.detail.data');
            Route::post('/reports/mlo/detail/export', [GateController::class, 'reports_mlo_detail_export'])->name('reports.mlo.detail.export');
            Route::post('/reports/mlo/export', [GateController::class, 'reports_mlo_export'])->name('reports.mlo.export');

            Route::get('/reports/early-stack-full', [GateController::class, 'reports_early_stack_full'])->name('reports.early_stack_full');
            Route::post('/reports/early-stack-full/data', [GateController::class, 'reports_early_stack_full_data'])->name('reports.early_stack_full.data');
            Route::post('/reports/early-stack-full/detail', [GateController::class, 'reports_early_stack_full_detail_open'])->name('reports.early_stack_full.detail.open');
            Route::get('/reports/early-stack-full/detail', [GateController::class, 'reports_early_stack_full_detail'])->name('reports.early_stack_full.detail');
            Route::post('/reports/early-stack-full/detail/data', [GateController::class, 'reports_early_stack_full_detail_data'])->name('reports.early_stack_full.detail.data');
            Route::post('/reports/early-stack-full/detail/export', [GateController::class, 'reports_early_stack_full_detail_export'])->name('reports.early_stack_full.detail.export');
            Route::post('/reports/early-stack-full/export', [GateController::class, 'reports_early_stack_full_export'])->name('reports.early_stack_full.export');

            // Master Data (Container & Komoditi - Read Only)
            Route::prefix('master-data')->group(function () {
                Route::get('/container', [GateController::class, 'container'])->name('container');
                Route::post('/container/data', [GateController::class, 'containerData'])->name('container_data');
                Route::get('/container/{id}', [GateController::class, 'containerDetail'])->name('container_detail');
                Route::get('/container/{id}/detail', [GateController::class, 'containerDetail'])->name('container_detail_alias');
                Route::get('/komoditi', [GateController::class, 'komoditi_index'])->name('komoditi');
            });
        });

    // --- KELOMPOK TALLY ---
    Route::prefix('tally')
        ->name('tally.')
        ->middleware(['role:tally'])
        ->group(function () {
            Route::get('/dashboard', [TallyController::class, 'dashboard'])->name('dashboard');

            // Master Data
            Route::prefix('master-data')->group(function () {
                Route::get('/container', [TallyController::class, 'container'])->name('container');
                Route::post('/container/data', [TallyController::class, 'containerData'])->name('container_data');
                Route::get('/container/{id}', [TallyController::class, 'containerDetail'])->name('container_detail');
                Route::get('/container/{id}/detail', [TallyController::class, 'containerDetail'])->name('container_detail_alias');
                Route::get('/komoditi', [TallyController::class, 'komoditi'])->name('komoditi');
            });

            // Kontainer
            Route::get('/container/mlo', [TallyController::class, 'containerMlo'])->name('container_mlo');
            Route::get('/container/washing', [TallyController::class, 'washing'])->name('container_washing');
            Route::get('/container/washing/{id}', [TallyController::class, 'washingShow'])->whereNumber('id')->name('container_washing_show');
        });

    // --- KELOMPOK ADMIN BIASA ---
    Route::prefix('admin') // URL: /admin/...
        ->name('admin.')   // Nama Rute: admin....
        ->middleware(['role:admin']) // Kunci Spatie
        ->group(function () {
            
            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/products', [AdminController::class, 'indexProducts'])->name('products');
            Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
            
    });

    // --- KELOMPOK MANAGER ---
    Route::prefix('manager') // URL: /manager/...
        ->name('manager.')   // Nama Rute: manager....
        ->middleware(['role:manager']) // Kunci Spatie
        ->group(function () {
            
            Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');
            Route::get('/approvals', [ManagerController::class, 'approvals'])->name('approvals');
            
    });

    // --- KELOMPOK CUSTOMER ---
    Route::prefix('customer') // URL: /customer/...
        ->name('customer.')   // Nama Rute: customer....
        ->middleware(['role:customer']) // Kunci Spatie
        ->group(function () {
            
            Route::get('/dashboard', [CustomerController::class, 'index'])->name('dashboard');
            Route::get('/containers', [CustomerController::class, 'containers'])->name('containers');
            Route::get('/containers/create', [CustomerController::class, 'containerCreate'])->name('container_create');
            Route::post('/containers', [CustomerController::class, 'containerStore'])->name('container_store');
            Route::post('/containers/import', [CustomerController::class, 'containerImport'])->name('container_import');
            Route::post('/containers/batch-update', [CustomerController::class, 'containerBatchUpdate'])->name('container_batch_update');
            Route::get('/containers/template', [CustomerController::class, 'containerTemplate'])->name('container_template');
            Route::get('/containers/{id}', [CustomerController::class, 'containerShow'])->name('container_show')->whereNumber('id');
            Route::get('/containers/{id}/edit', [CustomerController::class, 'containerEdit'])->name('container_edit')->whereNumber('id');
            Route::post('/containers/{id}/update', [CustomerController::class, 'containerUpdate'])->name('container_update')->whereNumber('id');
            Route::delete('/containers/{id}', [CustomerController::class, 'containerDestroy'])->name('container_destroy')->whereNumber('id');
            Route::post('/containers/{id}/delete', [CustomerController::class, 'containerDestroy'])->name('container_destroy_post')->whereNumber('id');
            Route::get('/container-categories', [CustomerController::class, 'containerCategories'])->name('container_categories');
            Route::post('/container-categories', [CustomerController::class, 'containerCategoryStore'])->name('container_category_store');
            Route::post('/container-categories/{id}/update', [CustomerController::class, 'containerCategoryUpdate'])->name('container_category_update')->whereNumber('id');
            Route::post('/container-categories/{id}/delete', [CustomerController::class, 'containerCategoryDestroy'])->name('container_category_destroy')->whereNumber('id');
            Route::get('/container-grades', [CustomerController::class, 'containerGrades'])->name('container_grades');
            Route::post('/container-grades', [CustomerController::class, 'containerGradeStore'])->name('container_grade_store');
            Route::get('/container-grades/{id}', [CustomerController::class, 'containerGradeShow'])->name('container_grade_show')->whereNumber('id');
            Route::post('/container-grades/{id}/update', [CustomerController::class, 'containerGradeUpdate'])->name('container_grade_update')->whereNumber('id');
            Route::post('/container-grades/{id}/delete', [CustomerController::class, 'containerGradeDestroy'])->name('container_grade_destroy')->whereNumber('id');
            Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
            Route::post('/profile/update', [CustomerController::class, 'profileUpdate'])->name('profile_update');
            Route::post('/profile/avatar', [CustomerController::class, 'profileAvatarUpdate'])->name('profile_avatar_update');
            Route::post('/profile/avatar/remove', [CustomerController::class, 'profileAvatarRemove'])->name('profile_avatar_remove');
            Route::get('/profile/password', [CustomerController::class, 'profilePassword'])->name('profile_password');
            Route::post('/profile/password', [CustomerController::class, 'profilePasswordUpdate'])->name('profile_password_update');
            Route::get('/approvals', [CustomerController::class, 'approvals'])->name('approvals');
            
    });
});

// Fallback: Pastikan tidak ada akses ke halaman lain tanpa login
Route::fallback(function (\Illuminate\Http\Request $request) {
    if (\Illuminate\Support\Facades\Auth::check()) {
        return redirect(AuthController::resolveDashboardPath(\Illuminate\Support\Facades\Auth::user()));
    }
    return redirect()->route('login');
});