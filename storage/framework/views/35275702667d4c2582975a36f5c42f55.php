<?php if(!empty($__inertia_partial)): ?>
    <?php echo $__env->yieldContent('super_content'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <?php return; ?>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en" class="h-100 bg-body-tertiary">
<head>
    <title><?php echo $__env->yieldContent('title', $title ?? 'CSS Depo & Warehouse Management'); ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $__env->make('components._theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link rel="icon" href="<?php echo e(asset('images/your-company-logo.png'), false); ?>" type="image/x-icon">
    <!-- Chrome for Android theme color -->
    <meta name="theme-color" content="#000000">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Meratus">
    <link rel="icon" sizes="512x512" href="/images/icons/icon-512x512.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Meratus">
    <link rel="apple-touch-icon" href="/images/icons/icon-512x512.png">
    
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    
    <script>
      (function() {
        try {
          const isCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
          if (isCollapsed && window.innerWidth >= 768) {
            document.documentElement.classList.add('sidebar-is-collapsed');
          }
        } catch (e) {}
      })();
    </script>
    <style>
      /* Smooth transitions for sidebar elements */
      #sidebar {
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }

      button.app-nav-link {
        background-color: transparent;
      }

      .rotate-180 {
        transform: rotate(180deg);
      }

      .sidebar-dot {
        width: 0.375rem;
        height: 0.375rem;
        border-radius: 50%;
        flex-shrink: 0;
        background-color: var(--bs-border-color);
      }

      .sidebar-dot.active {
        background-color: var(--brand-accent);
      }

      .sidebar-tooltip {
        display: none;
        pointer-events: none;
        position: absolute;
        left: 100%;
        top: 50%;
        transform: translateY(-50%) scale(0.95);
        margin-left: 0.75rem;
        z-index: 150;
        white-space: nowrap;
        border-radius: 0.5rem;
        background-color: #0f172a;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
        opacity: 0;
        transition: opacity 0.15s ease, transform 0.15s ease;
      }

      .sidebar-tooltip-arrow {
        position: absolute;
        left: -4px;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-top: 4px solid transparent;
        border-bottom: 4px solid transparent;
        border-right: 4px solid #0f172a;
      }
      
      /* Mode Collapsed (Small / Mini) HANYA pada Layar Desktop (min-width: 768px) */
      @media (min-width: 768px) {
        html.sidebar-is-collapsed #sidebar {
          width: 4.5rem !important; /* 72px */
          padding-left: 0.5rem;
          padding-right: 0.5rem;
          overflow: visible !important;
        }

        html.sidebar-is-collapsed #sidebar > div {
          overflow: visible !important;
        }

        html.sidebar-is-collapsed #sidebar nav {
          overflow: visible !important;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-text,
        html.sidebar-is-collapsed #sidebar .sidebar-accordion-chevron,
        html.sidebar-is-collapsed #sidebar .sidebar-section-title,
        html.sidebar-is-collapsed #sidebar .sidebar-brand-text {
          display: none !important;
          opacity: 0;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-item {
          justify-content: center !important;
          padding-left: 0 !important;
          padding-right: 0 !important;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-header {
          flex-direction: column !important;
          align-items: center !important;
          justify-content: center !important;
          gap: 0.625rem !important;
          padding-left: 0 !important;
          padding-right: 0 !important;
          padding-top: 0.25rem !important;
          padding-bottom: 0.5rem !important;
          margin-bottom: 0.75rem !important;
          width: 100% !important;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-brand-wrapper {
          justify-content: center !important;
          align-items: center !important;
          padding-left: 0 !important;
          padding-right: 0 !important;
          margin: 0 auto !important;
          width: 100% !important;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-logo-img {
          height: 2.25rem !important;
          width: 2.25rem !important;
          margin: 0 auto !important;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-header-actions {
          justify-content: center !important;
          align-items: center !important;
          width: 100% !important;
          margin: 0 auto !important;
        }

        html.sidebar-is-collapsed #sidebar #toggle-sidebar-collapse-btn {
          margin: 0 auto !important;
        }

        /* Tampilkan tooltip pada mode collapsed */
        html.sidebar-is-collapsed #sidebar .sidebar-menu-group:hover .sidebar-tooltip {
          display: block;
          opacity: 1;
          transform: translateY(-50%) scale(1);
        }

        /* Dropdown accordion disembunyikan pada mode collapsed */
        html.sidebar-is-collapsed #sidebar .sidebar-accordion-menu {
          display: none !important;
        }

        /* Floating Flyout Popover Dropdown pada mode collapsed */
        html.sidebar-is-collapsed #sidebar .sidebar-flyout-menu {
          display: flex !important;
          flex-direction: column !important;
          max-height: calc(100vh - 1.5rem) !important;
          box-sizing: border-box !important;
          opacity: 0;
          transform: scale(0.95);
          pointer-events: none;
          transition: opacity 0.2s ease, transform 0.2s ease;
        }

        /* Saat flyout di-hover atau dibuka via klik / touch */
        html.sidebar-is-collapsed #sidebar .sidebar-dropdown-group:hover .sidebar-flyout-menu,
        html.sidebar-is-collapsed #sidebar .sidebar-flyout-menu.flyout-open,
        html.sidebar-is-collapsed #sidebar .sidebar-dropdown-group.touch-active .sidebar-flyout-menu {
          opacity: 1 !important;
          transform: scale(1) !important;
          pointer-events: auto !important;
        }
      }

      /* Pada layar mobile (<768px), sidebar selalu full drawer dan flyout selalu dinonaktifkan */
      @media (max-width: 767.98px) {
        #sidebar .sidebar-flyout-menu,
        #sidebar .sidebar-tooltip {
          display: none !important;
          visibility: hidden !important;
          pointer-events: none !important;
        }
      }
      
      /* Invisible hover bridge agar pointer mouse stabil saat berpindah ke popover */
      .sidebar-flyout-menu::before {
        content: '';
        position: absolute;
        top: -12px;
        bottom: -12px;
        left: -24px;
        width: 28px;
      }

      /* Default pada mode regular / expanded */
      .sidebar-flyout-menu {
        display: none;
        width: 16rem;
      }

      #finance-flyout-menu {
        width: 17rem;
      }

      /* Sleek minimalist custom scrollbar secara menyeluruh (Global & Elements) */
      *::-webkit-scrollbar,
      ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
      }
      *::-webkit-scrollbar-track,
      ::-webkit-scrollbar-track {
        background: transparent;
      }
      *::-webkit-scrollbar-thumb,
      ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
        transition: background-color 0.2s ease;
      }
      *::-webkit-scrollbar-thumb:hover,
      ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
      }
      *::-webkit-scrollbar-corner,
      ::-webkit-scrollbar-corner {
        background: transparent;
      }

      /* Firefox standard */
      * {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
      }

      /* Dark mode scrollbar */
      [data-bs-theme="dark"] ::-webkit-scrollbar-thumb,
      [data-bs-theme="dark"] *::-webkit-scrollbar-thumb,
      html.dark ::-webkit-scrollbar-thumb,
      html.dark *::-webkit-scrollbar-thumb {
        background: #475569;
      }
      [data-bs-theme="dark"] ::-webkit-scrollbar-thumb:hover,
      [data-bs-theme="dark"] *::-webkit-scrollbar-thumb:hover,
      html.dark ::-webkit-scrollbar-thumb:hover,
      html.dark *::-webkit-scrollbar-thumb:hover {
        background: #64748b;
      }
      [data-bs-theme="dark"],
      [data-bs-theme="dark"] *,
      html.dark,
      html.dark * {
        scrollbar-color: #475569 transparent;
      }

      /* Khusus elemen ultra-slim (seperti sidebar nav & flyout) */
      .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
        height: 4px;
      }
      .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
      }
      .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
      }
      .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
      }
    </style>
</head>
<body class="h-100 text-body">
  <div class="app-shell">
    <div id="sidebar-backdrop" class="position-fixed top-0 start-0 w-100 h-100 d-none d-md-none opacity-0" style="z-index: 110; background-color: rgba(15, 23, 42, 0.5); transition: opacity 0.3s ease;"></div>
    
    
    <aside id="sidebar" class="app-sidebar justify-content-between p-3">
      <div class="d-flex flex-column h-100">
        
        <div class="sidebar-header d-flex align-items-center justify-content-between px-2 py-2 mb-3" style="transition: all 0.3s ease;">
          <a href="<?php echo e(route('super.dashboard'), false); ?>" class="sidebar-brand-wrapper d-flex align-items-center gap-2 text-decoration-none overflow-hidden" title="Depo">
            <img src="<?php echo e(asset('images/your-company-logo.png'), false); ?>" alt="Cipta Sinergi Sejahtera" class="logo-light sidebar-logo-img flex-shrink-0 object-fit-contain" style="height: 2.25rem; width: 2.25rem; transition: all 0.3s ease;" />
            <img src="<?php echo e(asset('images/your-company-logo-white.png'), false); ?>" alt="Cipta Sinergi Sejahtera" class="logo-dark sidebar-logo-img flex-shrink-0 object-fit-contain" style="height: 2.25rem; width: 2.25rem; transition: all 0.3s ease;" />
            <span class="sidebar-brand-text fw-bold fs-5 text-body text-nowrap" style="transition: all 0.2s ease;">Depo</span>
          </a>
          
          <div class="sidebar-header-actions d-flex align-items-center justify-content-center gap-1">
            
            <button id="toggle-sidebar-collapse-btn" class="d-none d-md-inline-flex align-items-center justify-content-center btn btn-sm btn-outline-secondary border-0 rounded-3" style="height: 2rem; width: 2rem;" title="Minimize / Expand Sidebar">
              <i id="collapse-icon" class="fa-solid fa-angles-left fs-sm" style="transition: transform 0.3s ease;"></i>
            </button>
            
            <button id="close-sidebar-btn" class="d-md-none btn btn-sm btn-outline-secondary border-0 p-1 rounded-3">
              <i class="fa-solid fa-xmark fs-5"></i>
            </button>
          </div>
        </div>

        
        <nav class="d-flex flex-column gap-1 flex-grow-1 overflow-y-auto overflow-x-hidden pe-1 custom-scrollbar">
          
          
          <div class="position-relative sidebar-menu-group">
            <a href="/super/dashboard" class="app-nav-link sidebar-item <?php echo e(Route::is('super.dashboard') ? 'active shadow-sm' : '', false); ?>">
              <i class="fa-solid fa-house fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Dashboard</span>
            </a>
            
            <div class="sidebar-tooltip">
              <span>Dashboard</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

          
          <?php
            $isContainerActive = Route::is('super.master_data.container*');
          ?>
          <div class="position-relative sidebar-dropdown-group" id="container-dropdown-container">
            
            <button type="button" id="container-dropdown-btn" class="app-nav-link sidebar-item w-100 justify-content-between border-0 <?php echo e($isContainerActive ? 'active' : '', false); ?>">
              <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <i class="fa-solid fa-boxes-stacked fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                <span class="sidebar-text text-truncate">Kontainer</span>
              </div>
              <i id="container-dropdown-chevron" class="sidebar-accordion-chevron fa-solid fa-chevron-down fs-xs text-body-secondary <?php echo e($isContainerActive ? 'text-primary' : '', false); ?>" style="transition: transform 0.2s ease;"></i>
            </button>

            
            <div id="container-accordion-menu" class="sidebar-accordion-menu flex-column gap-1 ps-3 pe-1 pt-1 overflow-hidden <?php echo e($isContainerActive ? 'd-flex' : 'd-none', false); ?>">
              <a href="<?php echo e(route('super.master_data.container'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.master_data.container') && !request()->routeIs('super.container_stock') && !request()->routeIs('super.container_receiving*') && !request()->routeIs('super.container_delivery*') && !request()->routeIs('super.transaction.lolo.report*') && !request()->routeIs('super.container_yard*') && !request()->routeIs('super.container_categories*') && !request()->routeIs('super.container_sizes*') && !request()->routeIs('super.container_types*') && !request()->routeIs('super.container_teus*') && !request()->routeIs('super.container_washing*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.master_data.container') && !request()->routeIs('super.container_stock') && !request()->routeIs('super.container_receiving*') && !request()->routeIs('super.container_delivery*') && !request()->routeIs('super.transaction.lolo.report*') && !request()->routeIs('super.container_yard*') && !request()->routeIs('super.container_categories*') && !request()->routeIs('super.container_sizes*') && !request()->routeIs('super.container_types*') && !request()->routeIs('super.container_teus*') && !request()->routeIs('super.container_washing*') ? 'active' : '', false); ?>"></span>
                <span>Ringkasan Kontainer</span>
              </a>
              <a href="<?php echo e(route('super.container_sizes'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_sizes*') || Route::is('super.container_types*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_sizes*') || Route::is('super.container_types*') ? 'active' : '', false); ?>"></span>
                <span>Size & Jenis Kontainer</span>
              </a>
              <a href="<?php echo e(route('super.container_categories'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_categories*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_categories*') ? 'active' : '', false); ?>"></span>
                <span>Kategori & Grade</span>
              </a>
              <a href="<?php echo e(route('super.container_stock'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_stock') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_stock') ? 'active' : '', false); ?>"></span>
                <span>Stock Kontainer</span>
              </a>
              <a href="<?php echo e(route('super.container_receiving'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_receiving*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_receiving*') ? 'active' : '', false); ?>"></span>
                <span>Receiving (Gate-In)</span>
              </a>
              <a href="<?php echo e(route('super.container_delivery'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_delivery*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_delivery*') ? 'active' : '', false); ?>"></span>
                <span>Delivery (Gate-Out)</span>
              </a>
              <a href="<?php echo e(route('super.transaction.lolo.report'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.transaction.lolo.report*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.transaction.lolo.report*') ? 'active' : '', false); ?>"></span>
                <span>Report Harian (Shift)</span>
              </a>
              <a href="<?php echo e(route('super.container_yard'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_yard*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_yard*') ? 'active' : '', false); ?>"></span>
                <span>Yard Map & Block</span>
              </a>
              <a href="<?php echo e(route('super.container_teus'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_teus*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_teus*') ? 'active' : '', false); ?>"></span>
                <span>Setelan TEUs & Kapasitas</span>
              </a>
              <a href="<?php echo e(route('super.container_washing'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_washing*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_washing*') ? 'active' : '', false); ?>"></span>
                <span>Container Washing</span>
              </a>
              <a href="<?php echo e(route('super.container_damage'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_damage*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.container_damage*') ? 'active' : '', false); ?>"></span>
                <span>Container Damage</span>
              </a>
            </div>

            
            <div id="container-flyout-menu" class="app-flyout sidebar-flyout-menu">
              <div class="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center justify-content-between flex-shrink-0 bg-body">
                <span class="d-flex align-items-center gap-2 text-body">
                  <i class="fa-solid fa-boxes-stacked text-primary fs-xs"></i>
                  Kontainer
                </span>
                <span class="badge rounded-pill badge-soft-indigo fs-2xs">Sub-menu</span>
              </div>
              <div class="d-flex flex-column gap-1 overflow-y-auto custom-scrollbar flex-grow-1 pe-1">
                <a href="<?php echo e(route('super.master_data.container'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.master_data.container') && !request()->routeIs('super.container_stock') && !request()->routeIs('super.container_receiving*') && !request()->routeIs('super.container_delivery*') && !request()->routeIs('super.transaction.lolo.report*') && !request()->routeIs('super.container_yard*') && !request()->routeIs('super.container_categories*') && !request()->routeIs('super.container_sizes*') && !request()->routeIs('super.container_types*') && !request()->routeIs('super.container_teus*') && !request()->routeIs('super.container_washing*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-list-check text-center" style="width: 1rem;"></i>
                  <span>Ringkasan Kontainer</span>
                </a>
                <a href="<?php echo e(route('super.container_sizes'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_sizes*') || Route::is('super.container_types*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-ruler-combined text-center" style="width: 1rem;"></i>
                  <span>Size & Jenis Kontainer</span>
                </a>
                <a href="<?php echo e(route('super.container_categories'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_categories*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-tags text-center" style="width: 1rem;"></i>
                  <span>Kategori & Grade</span>
                </a>
                <a href="<?php echo e(route('super.container_stock'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_stock') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-warehouse text-center" style="width: 1rem;"></i>
                  <span>Stock Kontainer</span>
                </a>
                <a href="<?php echo e(route('super.container_receiving'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_receiving*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-truck-ramp-box text-center" style="width: 1rem;"></i>
                  <span>Receiving (Gate-In)</span>
                </a>
                <a href="<?php echo e(route('super.container_delivery'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_delivery*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-truck-arrow-right text-center" style="width: 1rem;"></i>
                  <span>Delivery (Gate-Out)</span>
                </a>
                <a href="<?php echo e(route('super.transaction.lolo.report'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.transaction.lolo.report*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-table-list text-center" style="width: 1rem;"></i>
                  <span>Report Harian (Shift)</span>
                </a>
                <a href="<?php echo e(route('super.container_yard'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_yard*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-cubes-stacked text-center" style="width: 1rem;"></i>
                  <span>Yard Map & Block</span>
                </a>
                <a href="<?php echo e(route('super.container_teus'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_teus*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-sliders text-center" style="width: 1rem;"></i>
                  <span>Setelan TEUs & Kapasitas</span>
                </a>
                <a href="<?php echo e(route('super.container_washing'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_washing*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-soap text-center" style="width: 1rem;"></i>
                  <span>Container Washing</span>
                </a>
                <a href="<?php echo e(route('super.container_damage'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.container_damage*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-triangle-exclamation text-center" style="width: 1rem;"></i>
                  <span>Container Damage</span>
                </a>
              </div>
            </div>
          </div>

          
          <?php
            $isWarehouseMenuActive = Route::is('super.warehouse*');
          ?>
          <div class="position-relative sidebar-dropdown-group" id="warehouse-dropdown-container">
            
            <button type="button" id="warehouse-dropdown-btn" class="app-nav-link sidebar-item w-100 justify-content-between border-0 <?php echo e($isWarehouseMenuActive ? 'active' : '', false); ?>">
              <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <i class="fa-solid fa-warehouse fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                <span class="sidebar-text text-truncate">Gudang</span>
              </div>
              <i id="warehouse-dropdown-chevron" class="sidebar-accordion-chevron fa-solid fa-chevron-down fs-xs text-body-secondary <?php echo e($isWarehouseMenuActive ? 'text-primary' : '', false); ?>" style="transition: transform 0.2s ease;"></i>
            </button>

            
            <div id="warehouse-accordion-menu" class="sidebar-accordion-menu flex-column gap-1 ps-3 pe-1 pt-1 overflow-hidden <?php echo e($isWarehouseMenuActive ? 'd-flex' : 'd-none', false); ?>">
              <a href="<?php echo e(route('super.warehouse.dashboard'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.dashboard') || Route::is('super.warehouse.index') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.warehouse.dashboard') || Route::is('super.warehouse.index') ? 'active' : '', false); ?>"></span>
                <span>Ringkasan Gudang</span>
              </a>
              <a href="<?php echo e(route('super.warehouse.items'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.items*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.warehouse.items*') ? 'active' : '', false); ?>"></span>
                <span>Daftar Barang</span>
              </a>
              <a href="<?php echo e(route('super.warehouse.leases'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.leases*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.warehouse.leases*') ? 'active' : '', false); ?>"></span>
                <span>Sewa Gudang</span>
              </a>
              <a href="<?php echo e(route('super.warehouse.storage'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.storage*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.warehouse.storage*') ? 'active' : '', false); ?>"></span>
                <span>Storage & Tata Ruang</span>
              </a>
              <a href="<?php echo e(route('super.warehouse.movements'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.movements*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.warehouse.movements*') ? 'active' : '', false); ?>"></span>
                <span>Barang Masuk / Keluar</span>
              </a>
            </div>

            
            <div id="warehouse-flyout-menu" class="app-flyout sidebar-flyout-menu">
              <div class="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center justify-content-between flex-shrink-0 bg-body">
                <span class="d-flex align-items-center gap-2 text-body">
                  <i class="fa-solid fa-warehouse text-primary fs-xs"></i>
                  Gudang
                </span>
                <span class="badge rounded-pill badge-soft-indigo fs-2xs">Sub-menu</span>
              </div>
              <div class="d-flex flex-column gap-1 overflow-y-auto custom-scrollbar flex-grow-1 pe-1">
                <a href="<?php echo e(route('super.warehouse.dashboard'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.dashboard') || Route::is('super.warehouse.index') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-chart-pie text-center" style="width: 1rem;"></i>
                  <span>Ringkasan Gudang</span>
                </a>
                <a href="<?php echo e(route('super.warehouse.items'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.items*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-boxes-packing text-center" style="width: 1rem;"></i>
                  <span>Daftar Barang</span>
                </a>
                <a href="<?php echo e(route('super.warehouse.leases'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.leases*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-file-signature text-center" style="width: 1rem;"></i>
                  <span>Sewa Gudang</span>
                </a>
                <a href="<?php echo e(route('super.warehouse.storage'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.storage*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-cubes-stacked text-center" style="width: 1rem;"></i>
                  <span>Storage & Tata Ruang</span>
                </a>
                <a href="<?php echo e(route('super.warehouse.movements'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.warehouse.movements*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-truck-ramp-box text-center" style="width: 1rem;"></i>
                  <span>Barang Masuk / Keluar</span>
                </a>
              </div>
            </div>
          </div>

          
          <?php
            $isCustomerMenuActive = Route::is('super.customer*') || Route::is('super.contract*');
          ?>
          <div class="position-relative sidebar-dropdown-group" id="customer-dropdown-container">
            
            <button type="button" id="customer-dropdown-btn" class="app-nav-link sidebar-item w-100 justify-content-between border-0 <?php echo e($isCustomerMenuActive ? 'active' : '', false); ?>">
              <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <i class="fa-solid fa-users fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                <span class="sidebar-text text-truncate">Pelanggan</span>
              </div>
              <i id="customer-dropdown-chevron" class="sidebar-accordion-chevron fa-solid fa-chevron-down fs-xs text-body-secondary <?php echo e($isCustomerMenuActive ? 'text-primary' : '', false); ?>" style="transition: transform 0.2s ease;"></i>
            </button>

            
            <div id="customer-accordion-menu" class="sidebar-accordion-menu flex-column gap-1 ps-3 pe-1 pt-1 overflow-hidden <?php echo e($isCustomerMenuActive ? 'd-flex' : 'd-none', false); ?>">
              <a href="<?php echo e(route('super.customer'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.customer*') && !Route::is('super.contract*') && !request()->routeIs('super.customer_contracts') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.customer*') && !Route::is('super.contract*') && !request()->routeIs('super.customer_contracts') ? 'active' : '', false); ?>"></span>
                <span>Data Pelanggan</span>
              </a>
              <a href="<?php echo e(route('super.contract'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.contract*') || request()->routeIs('super.customer_contracts') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.contract*') || request()->routeIs('super.customer_contracts') ? 'active' : '', false); ?>"></span>
                <span>Kontrak Pelanggan</span>
              </a>
            </div>

            
            <div id="customer-flyout-menu" class="app-flyout sidebar-flyout-menu">
              <div class="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center justify-content-between flex-shrink-0 bg-body">
                <span class="d-flex align-items-center gap-2 text-body">
                  <i class="fa-solid fa-users text-primary fs-xs"></i>
                  Pelanggan
                </span>
                <span class="badge rounded-pill badge-soft-indigo fs-2xs">Sub-menu</span>
              </div>
              <div class="d-flex flex-column gap-1 overflow-y-auto custom-scrollbar flex-grow-1 pe-1">
                <a href="<?php echo e(route('super.customer'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.customer*') && !Route::is('super.contract*') && !request()->routeIs('super.customer_contracts') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-users text-center" style="width: 1rem;"></i>
                  <span>Data Pelanggan</span>
                </a>
                <a href="<?php echo e(route('super.contract'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.contract*') || request()->routeIs('super.customer_contracts') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-file-contract text-center" style="width: 1rem;"></i>
                  <span>Kontrak Pelanggan</span>
                </a>
              </div>
            </div>
          </div>

          
          <?php
            $isFinanceMenuActive = Route::is('super.finance*');
          ?>
          <div class="position-relative sidebar-dropdown-group" id="finance-dropdown-container">
            
            <button type="button" id="finance-dropdown-btn" class="app-nav-link sidebar-item w-100 justify-content-between border-0 <?php echo e($isFinanceMenuActive ? 'active' : '', false); ?>">
              <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <i class="fa-solid fa-file-invoice-dollar fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                <span class="sidebar-text text-truncate">Keuangan</span>
              </div>
              <i id="finance-dropdown-chevron" class="sidebar-accordion-chevron fa-solid fa-chevron-down fs-xs text-body-secondary <?php echo e($isFinanceMenuActive ? 'text-primary' : '', false); ?>" style="transition: transform 0.2s ease;"></i>
            </button>

            
            <div id="finance-accordion-menu" class="sidebar-accordion-menu flex-column gap-1 ps-3 pe-1 pt-1 overflow-hidden <?php echo e($isFinanceMenuActive ? 'd-flex' : 'd-none', false); ?>">
              <a href="<?php echo e(route('super.finance.dashboard'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.dashboard') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.dashboard') ? 'active' : '', false); ?>"></span>
                <span>Dashboard Keuangan</span>
              </a>
              <a href="<?php echo e(route('super.finance.invoice_create'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.invoice_create') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.invoice_create') ? 'active' : '', false); ?>"></span>
                <span>Buat Invoice Baru</span>
              </a>
              <a href="<?php echo e(route('super.finance.invoices'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.invoices') && !Route::is('super.finance.invoice_create') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.invoices') && !Route::is('super.finance.invoice_create') ? 'active' : '', false); ?>"></span>
                <span>Semua Tagihan (Invoices)</span>
              </a>
              <a href="<?php echo e(route('super.finance.storage'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.storage*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.storage*') ? 'active' : '', false); ?>"></span>
                <span>Tagihan Storage Kontainer</span>
              </a>
              <a href="<?php echo e(route('super.finance.lolo'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.lolo*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.lolo*') ? 'active' : '', false); ?>"></span>
                <span>Tagihan LoLo Kontainer</span>
              </a>
              <a href="<?php echo e(route('super.finance.warehouse'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.warehouse*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.warehouse*') ? 'active' : '', false); ?>"></span>
                <span>Tagihan Storage Gudang</span>
              </a>
              <a href="<?php echo e(route('super.finance.profit_loss'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.profit_loss*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.profit_loss*') ? 'active' : '', false); ?>"></span>
                <span>Laporan Keuntungan (P&L)</span>
              </a>
              <a href="<?php echo e(route('super.finance.expenses'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.expenses*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.expenses*') ? 'active' : '', false); ?>"></span>
                <span>Beban Operasional</span>
              </a>
              <a href="<?php echo e(route('super.finance.settings'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.settings*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.settings*') ? 'active' : '', false); ?>"></span>
                <span>Pengaturan PPN & Pajak</span>
              </a>
              <a href="<?php echo e(route('super.finance.tariffs'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.tariffs*') ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e(Route::is('super.finance.tariffs*') ? 'active' : '', false); ?>"></span>
                <span>Master Tarif Layanan</span>
              </a>
            </div>

            
            <div id="finance-flyout-menu" class="app-flyout sidebar-flyout-menu">
              <div class="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center justify-content-between flex-shrink-0 bg-body">
                <span class="d-flex align-items-center gap-2 text-body">
                  <i class="fa-solid fa-file-invoice-dollar text-primary fs-xs"></i>
                  Keuangan
                </span>
                <span class="badge rounded-pill badge-soft-indigo fs-2xs">Sub-menu</span>
              </div>
              <div class="d-flex flex-column gap-1 overflow-y-auto custom-scrollbar flex-grow-1 pe-1">
                <a href="<?php echo e(route('super.finance.dashboard'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.dashboard') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-chart-line text-center" style="width: 1rem;"></i>
                  <span>Dashboard Keuangan</span>
                </a>
                <a href="<?php echo e(route('super.finance.invoice_create'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.invoice_create') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-file-circle-plus text-center" style="width: 1rem;"></i>
                  <span>Buat Invoice Baru</span>
                </a>
                <a href="<?php echo e(route('super.finance.invoices'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.invoices') && !Route::is('super.finance.invoice_create') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-file-invoice text-center" style="width: 1rem;"></i>
                  <span>Semua Tagihan (Invoices)</span>
                </a>
                <a href="<?php echo e(route('super.finance.storage'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.storage*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-boxes-stacked text-center" style="width: 1rem;"></i>
                  <span>Tagihan Storage Kontainer</span>
                </a>
                <a href="<?php echo e(route('super.finance.lolo'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.lolo*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-truck-ramp-box text-center" style="width: 1rem;"></i>
                  <span>Tagihan LoLo Kontainer</span>
                </a>
                <a href="<?php echo e(route('super.finance.warehouse'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.warehouse*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-warehouse text-center" style="width: 1rem;"></i>
                  <span>Tagihan Storage Gudang</span>
                </a>
                <a href="<?php echo e(route('super.finance.profit_loss'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.profit_loss*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-chart-pie text-center" style="width: 1rem;"></i>
                  <span>Laporan Keuntungan (P&L)</span>
                </a>
                <a href="<?php echo e(route('super.finance.expenses'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.expenses*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-money-bill-transfer text-center" style="width: 1rem;"></i>
                  <span>Beban Operasional</span>
                </a>
                <a href="<?php echo e(route('super.finance.settings'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.settings*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-sliders text-center" style="width: 1rem;"></i>
                  <span>Pengaturan PPN & Pajak</span>
                </a>
                <a href="<?php echo e(route('super.finance.tariffs'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e(Route::is('super.finance.tariffs*') ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-tags text-center" style="width: 1rem;"></i>
                  <span>Master Tarif Layanan</span>
                </a>
              </div>
            </div>
          </div>

          
          <div class="position-relative sidebar-menu-group">
            <a href="<?php echo e(route('super.calendar'), false); ?>" class="app-nav-link sidebar-item <?php echo e(Route::is('super.calendar*') ? 'active shadow-sm' : '', false); ?>">
              <i class="fa-solid fa-calendar-days fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Kalender</span>
            </a>
            
            <div class="sidebar-tooltip">
              <span>Kalender</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

          
          <div class="position-relative sidebar-menu-group">
            <a href="<?php echo e(route('super.document'), false); ?>" class="app-nav-link sidebar-item <?php echo e(Route::is('super.document*') ? 'active shadow-sm' : '', false); ?>">
              <i class="fa-solid fa-file-lines fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Dokumen</span>
            </a>
            
            <div class="sidebar-tooltip">
              <span>Dokumen</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

          
          <div class="position-relative sidebar-menu-group">
            <a href="<?php echo e(route('super.news'), false); ?>" class="app-nav-link sidebar-item <?php echo e(Route::is('super.news*') ? 'active shadow-sm' : '', false); ?>">
              <i class="fa-solid fa-newspaper fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Berita & Informasi</span>
            </a>
            
            <div class="sidebar-tooltip">
              <span>Berita & Informasi</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

          
          <?php
            $isUserMenuActive = Route::is('super.user*');
            $isUserListActive = Route::is('super.user') || Route::is('super.user_create');
            $isUserWashingActive = Route::is('super.user_washing*');
          ?>
          <div class="position-relative sidebar-dropdown-group" id="user-dropdown-container">
            
            <button type="button" id="user-dropdown-btn" class="app-nav-link sidebar-item w-100 justify-content-between border-0 <?php echo e($isUserMenuActive ? 'active' : '', false); ?>">
              <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <i class="fa-solid fa-user-gear fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                <span class="sidebar-text text-truncate">Pengguna</span>
              </div>
              <i id="user-dropdown-chevron" class="sidebar-accordion-chevron fa-solid fa-chevron-down fs-xs text-body-secondary <?php echo e($isUserMenuActive ? 'text-primary' : '', false); ?>" style="transition: transform 0.2s ease;"></i>
            </button>

            
            <div id="user-accordion-menu" class="sidebar-accordion-menu flex-column gap-1 ps-3 pe-1 pt-1 overflow-hidden <?php echo e($isUserMenuActive ? 'd-flex' : 'd-none', false); ?>">
              <a href="<?php echo e(route('super.user'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e($isUserListActive ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e($isUserListActive ? 'active' : '', false); ?>"></span>
                <span>Daftar Pengguna</span>
              </a>
              <a href="<?php echo e(route('super.user_washing'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e($isUserWashingActive ? 'active' : '', false); ?>">
                <span class="sidebar-dot <?php echo e($isUserWashingActive ? 'active' : '', false); ?>"></span>
                <span>Daftar Team Washing</span>
              </a>
            </div>

            
            <div id="user-flyout-menu" class="app-flyout sidebar-flyout-menu">
              <div class="px-3 py-2 fs-xs fw-bold text-body-secondary text-uppercase border-bottom mb-1 d-flex align-items-center justify-content-between flex-shrink-0 bg-body">
                <span class="d-flex align-items-center gap-2 text-body">
                  <i class="fa-solid fa-user-gear text-primary fs-xs"></i>
                  Pengguna
                </span>
                <span class="badge rounded-pill badge-soft-indigo fs-2xs">Sub-menu</span>
              </div>
              <div class="d-flex flex-column gap-1 overflow-y-auto custom-scrollbar flex-grow-1 pe-1">
                <a href="<?php echo e(route('super.user'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e($isUserListActive ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-users text-center" style="width: 1rem;"></i>
                  <span>Daftar Pengguna</span>
                </a>
                <a href="<?php echo e(route('super.user_washing'), false); ?>" class="app-nav-link py-2 px-3 fs-xs <?php echo e($isUserWashingActive ? 'active' : '', false); ?>">
                  <i class="fa-solid fa-soap text-center" style="width: 1rem;"></i>
                  <span>Daftar Team Washing</span>
                </a>
              </div>
            </div>
          </div>

          
          <div class="position-relative sidebar-menu-group">
            <a href="<?php echo e(route('super.reports'), false); ?>" class="app-nav-link sidebar-item <?php echo e(Route::is('super.reports*') ? 'active shadow-sm' : '', false); ?>">
              <i class="fa-solid fa-chart-pie fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Laporan</span>
            </a>
            
            <div class="sidebar-tooltip">
              <span>Laporan</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

        </nav>

        
        <div class="border-top pt-2 mt-auto flex-shrink-0">
          <div class="position-relative sidebar-menu-group">
            <a href="/super/settings" class="app-nav-link sidebar-item <?php echo e(Route::is('super.settings*') ? 'active shadow-sm' : '', false); ?>" title="Pengaturan">
              <i class="fa-solid fa-gear fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Pengaturan</span>
            </a>
            <div class="sidebar-tooltip">
              <span>Pengaturan</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>
        </div>

      </div>
    </aside>

    
    <div class="flex-grow-1 d-flex flex-column bg-body" style="min-width: 0;">
      
      <header class="app-topbar d-flex align-items-center justify-content-between px-3 px-md-4 gap-3">
        <div class="d-flex align-items-center gap-3">
          
          <button id="open-sidebar-btn" class="d-md-none btn btn-sm btn-outline-secondary border-0 p-2 rounded-3">
            <i class="fa-solid fa-bars fs-5"></i>
          </button>
          
          <div class="d-flex align-items-center gap-2 text-body-secondary" style="max-width: 28rem;">
            <i class="fa-solid fa-magnifying-glass fs-sm"></i>
            <input autocomplete="off" type="search" placeholder="Search..." class="form-control form-control-sm border-0 bg-transparent shadow-none px-1" style="width: clamp(10rem, 22vw, 20rem);">
          </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
          <?php echo $__env->make('components._theme-toggle', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <button class="btn btn-sm btn-outline-secondary border-0 rounded-circle p-2">
            <i class="fa-regular fa-bell fs-5"></i>
          </button>
          <div class="vr my-2"></div>
          <div class="position-relative">
            <button id="profile-menu-btn" class="btn btn-sm border-0 d-flex align-items-center gap-2 gap-md-3 p-1 rounded-3 text-start cursor-pointer">
              <img class="rounded-circle object-fit-cover bg-body-secondary border border-primary-subtle" style="height: 2rem; width: 2rem;" src="<?php echo e(auth()->user()?->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()?->name ?? 'Super Admin') . '&background=6366f1&color=fff&bold=true', false); ?>" alt="<?php echo e(auth()->user()?->name ?? 'User', false); ?>">
              <div class="d-none d-sm-flex flex-column">
                <span class="fs-xs fw-bold text-body lh-1"><?php echo e(auth()->user()?->name ?? 'Super Admin', false); ?></span>
                <span class="fs-2xs text-body-secondary fw-medium mt-1 lh-1"><?php echo e(auth()->user()?->getRoleNames()->first() ?? 'Super Admin', false); ?></span>
              </div>
              <i class="d-none d-sm-inline fa-solid fa-chevron-down fs-xs text-body-secondary" id="profile-arrow" style="transition: transform 0.2s ease;"></i>
            </button>
            <div id="profile-dropdown" class="position-absolute end-0 mt-2 rounded-4 bg-body border p-2 shadow-lg d-none opacity-0" style="width: 14rem; z-index: 1050; transition: opacity 0.2s ease, transform 0.2s ease;">
              <div class="px-3 py-2 border-bottom mb-1">
                <p class="fs-xs fw-bold text-body text-truncate mb-0"><?php echo e(auth()->user()?->name ?? 'Super Admin', false); ?></p>
                <p class="fs-2xs text-body-secondary text-truncate mb-0"><?php echo e(auth()->user()?->email ?? 'admin@depo.com', false); ?></p>
              </div>
              <a href="<?php echo e(route('super.profile'), false); ?>" class="app-nav-link py-2 px-3 fs-xs">
                <i class="fa-solid fa-user text-primary text-center" style="width: 1rem;"></i>
                <span>Profil Saya</span>
              </a>
              <a href="<?php echo e(route('super.profile'), false); ?>#security" class="app-nav-link py-2 px-3 fs-xs">
                <i class="fa-solid fa-key text-primary text-center" style="width: 1rem;"></i>
                <span>Ubah Password</span>
              </a>
              <hr class="dropdown-divider my-1">
              <a href="/logout" class="app-nav-link py-2 px-3 fs-xs text-danger">
                <i class="fa-solid fa-right-from-bracket text-center" style="width: 1rem;"></i>
                <span>Sign out</span>
              </a>
            </div>
          </div>
        </div>
      </header>

      
      <main class="flex-grow-1 p-3 p-md-4 overflow-y-auto custom-scrollbar bg-body-tertiary">
          <?php echo $__env->yieldContent('super_content'); ?>
      </main>
    </div>
  </div>

  <script>
    // ==========================================
    // 1. Logika Collapse / Minimize Sidebar
    // ==========================================
    const toggleCollapseBtn = document.getElementById('toggle-sidebar-collapse-btn');
    const collapseIcon = document.getElementById('collapse-icon');
    const containerFlyoutMenu = document.getElementById('container-flyout-menu');
    const warehouseFlyoutMenu = document.getElementById('warehouse-flyout-menu');
    const customerFlyoutMenu = document.getElementById('customer-flyout-menu');
    const financeFlyoutMenu = document.getElementById('finance-flyout-menu');
    const userFlyoutMenu = document.getElementById('user-flyout-menu');

    function updateCollapseIcon(isCollapsed) {
      if (!collapseIcon) return;
      if (isCollapsed) {
        collapseIcon.classList.remove('fa-angles-left');
        collapseIcon.classList.add('fa-angles-right');
      } else {
        collapseIcon.classList.remove('fa-angles-right');
        collapseIcon.classList.add('fa-angles-left');
      }
    }

    // Set initial icon state based on stored preference
    const initialCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
    updateCollapseIcon(initialCollapsed);

    if (toggleCollapseBtn) {
      toggleCollapseBtn.addEventListener('click', () => {
        const isCurrentlyCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
        const newCollapsedState = !isCurrentlyCollapsed;

        if (newCollapsedState) {
          document.documentElement.classList.add('sidebar-is-collapsed');
          localStorage.setItem('sidebar_collapsed', 'true');
          setTimeout(() => {
            document.querySelectorAll('.sidebar-dropdown-group').forEach(positionFlyoutMenu);
          }, 50);
        } else {
          document.documentElement.classList.remove('sidebar-is-collapsed');
          localStorage.setItem('sidebar_collapsed', 'false');
          document.querySelectorAll('.sidebar-flyout-menu').forEach(f => {
            f.style.top = '';
            f.classList.remove('flyout-open');
          });
        }

        if (containerFlyoutMenu) containerFlyoutMenu.classList.remove('flyout-open');
        if (warehouseFlyoutMenu) warehouseFlyoutMenu.classList.remove('flyout-open');
        if (customerFlyoutMenu) customerFlyoutMenu.classList.remove('flyout-open');
        if (financeFlyoutMenu) financeFlyoutMenu.classList.remove('flyout-open');
        if (userFlyoutMenu) userFlyoutMenu.classList.remove('flyout-open');

        updateCollapseIcon(newCollapsedState);
      });
    }

    // ==========================================
    // 2. Smart Positioning Flyout Dropdown saat Collapsed (Anti Terpotong)
    // ==========================================
    function positionFlyoutMenu(container) {
      if (!container) return;
      const isCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
      const flyout = container.querySelector('.sidebar-flyout-menu');
      if (!flyout) return;

      if (!isCollapsed || window.innerWidth < 768) {
        flyout.style.top = '';
        return;
      }

      const containerRect = container.getBoundingClientRect();
      const flyoutHeight = flyout.offsetHeight || flyout.scrollHeight || 380;
      const viewportHeight = window.innerHeight;
      const margin = 12; // 12px margin dari tepi atas & bawah layar

      // Posisi top default sejajar dengan container button
      let targetTop = containerRect.top;

      // Jika bagian bawah flyout melebihi batas bawah layar, geser ke atas
      if (targetTop + flyoutHeight > viewportHeight - margin) {
        targetTop = viewportHeight - margin - flyoutHeight;
      }

      // Pastikan flyout tidak terpotong di atas layar
      if (targetTop < margin) {
        targetTop = margin;
      }

      // Hitung offset relatif terhadap container
      const relativeTop = Math.round(targetTop - containerRect.top);
      flyout.style.top = `${relativeTop}px`;
    }

    // Attach mouseenter listener pada setiap dropdown container untuk reposisi dinamis
    document.querySelectorAll('.sidebar-dropdown-group').forEach(container => {
      container.addEventListener('mouseenter', () => {
        positionFlyoutMenu(container);
      });
    });

    // Reposisi saat resize window
    window.addEventListener('resize', () => {
      if (document.documentElement.classList.contains('sidebar-is-collapsed') && window.innerWidth >= 768) {
        document.querySelectorAll('.sidebar-dropdown-group').forEach(positionFlyoutMenu);
      } else {
        document.querySelectorAll('.sidebar-flyout-menu').forEach(f => {
          f.style.top = '';
        });
      }
    });

    // ==========================================
    // 3. Logika Dropdown Sidebar (Accordion di Regular & Flyout di Collapsed)
    // ==========================================
    function setupSidebarDropdown(btnId, menuId, chevronId, containerId, flyoutId) {
      const btn = document.getElementById(btnId);
      const menu = document.getElementById(menuId);
      const chevron = document.getElementById(chevronId);
      const container = document.getElementById(containerId);
      const flyout = document.getElementById(flyoutId);

      if (btn) {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const isCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');

          // Mode Collapsed pada Layar Desktop: Toggle Flyout Popover
          if (window.innerWidth >= 768 && isCollapsed) {
            if (flyout) {
              // Close other open flyouts
              if (containerFlyoutMenu && containerFlyoutMenu !== flyout) containerFlyoutMenu.classList.remove('flyout-open');
              if (warehouseFlyoutMenu && warehouseFlyoutMenu !== flyout) warehouseFlyoutMenu.classList.remove('flyout-open');
              if (customerFlyoutMenu && customerFlyoutMenu !== flyout) customerFlyoutMenu.classList.remove('flyout-open');
              if (financeFlyoutMenu && financeFlyoutMenu !== flyout) financeFlyoutMenu.classList.remove('flyout-open');
              if (userFlyoutMenu && userFlyoutMenu !== flyout) userFlyoutMenu.classList.remove('flyout-open');

              positionFlyoutMenu(container);
              flyout.classList.toggle('flyout-open');
            }
            return;
          }

          // Mode Regular (dan Mobile Drawer): Toggle Accordion Submenu
          if (menu) {
            const isHidden = menu.classList.contains('d-none');
            if (isHidden) {
              menu.classList.remove('d-none');
              menu.classList.add('d-flex');
              if (chevron) chevron.classList.add('rotate-180', 'text-primary');
            } else {
              menu.classList.remove('d-flex');
              menu.classList.add('d-none');
              if (chevron) chevron.classList.remove('rotate-180', 'text-primary');
            }
          }
        });
      }
    }

    // Inisialisasi dropdown Kontainer, Gudang, Pelanggan, & Keuangan
    setupSidebarDropdown('container-dropdown-btn', 'container-accordion-menu', 'container-dropdown-chevron', 'container-dropdown-container', 'container-flyout-menu');
    setupSidebarDropdown('warehouse-dropdown-btn', 'warehouse-accordion-menu', 'warehouse-dropdown-chevron', 'warehouse-dropdown-container', 'warehouse-flyout-menu');
    setupSidebarDropdown('customer-dropdown-btn', 'customer-accordion-menu', 'customer-dropdown-chevron', 'customer-dropdown-container', 'customer-flyout-menu');
    setupSidebarDropdown('finance-dropdown-btn', 'finance-accordion-menu', 'finance-dropdown-chevron', 'finance-dropdown-container', 'finance-flyout-menu');
    setupSidebarDropdown('user-dropdown-btn', 'user-accordion-menu', 'user-dropdown-chevron', 'user-dropdown-container', 'user-flyout-menu');

    // Menutup flyout popover jika pengguna mengklik di luar menu dropdown
    window.addEventListener('click', (e) => {
      if (containerFlyoutMenu && !e.target.closest('#container-dropdown-container')) {
        containerFlyoutMenu.classList.remove('flyout-open');
      }
      if (warehouseFlyoutMenu && !e.target.closest('#warehouse-dropdown-container')) {
        warehouseFlyoutMenu.classList.remove('flyout-open');
      }
      if (customerFlyoutMenu && !e.target.closest('#customer-dropdown-container')) {
        customerFlyoutMenu.classList.remove('flyout-open');
      }
      if (financeFlyoutMenu && !e.target.closest('#finance-dropdown-container')) {
        financeFlyoutMenu.classList.remove('flyout-open');
      }
      if (userFlyoutMenu && !e.target.closest('#user-dropdown-container')) {
        userFlyoutMenu.classList.remove('flyout-open');
      }
    });

    // ==========================================
    // 4. Touch Support untuk Popover & Tooltip di Mobile/Tablet
    // ==========================================
    document.querySelectorAll('.sidebar-menu-group, .sidebar-dropdown-group').forEach(item => {
      item.addEventListener('touchstart', function(e) {
        if (document.documentElement.classList.contains('sidebar-is-collapsed') && window.innerWidth >= 768) {
          positionFlyoutMenu(item);
          document.querySelectorAll('.sidebar-menu-group, .sidebar-dropdown-group').forEach(other => {
            if (other !== item) other.classList.remove('touch-active');
          });
          item.classList.toggle('touch-active');
        }
      }, { passive: true });
    });

    // ==========================================
    // 4. Logika Mobile Drawer Sidebar
    // ==========================================
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('open-sidebar-btn');
    const closeBtn = document.getElementById('close-sidebar-btn');

    function openSidebar() {
      if (!sidebar || !backdrop) return;
      sidebar.classList.add('mobile-open');
      backdrop.classList.remove('d-none');
      setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        backdrop.classList.add('opacity-100');
      }, 20);
    }

    function closeSidebar() {
      if (!sidebar || !backdrop) return;
      sidebar.classList.remove('mobile-open');
      backdrop.classList.remove('opacity-100');
      backdrop.classList.add('opacity-0');
      setTimeout(() => {
        backdrop.classList.add('d-none');
      }, 300);
    }

    if (openBtn) openBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    // ==========================================
    // 5. Logika Dropdown Profil Header
    // ==========================================
    const profileBtn = document.getElementById('profile-menu-btn');
    const profileDropdown = document.getElementById('profile-dropdown');
    const profileArrow = document.getElementById('profile-arrow');

    function toggleProfileDropdown() {
      if (!profileDropdown) return;
      const isHidden = profileDropdown.classList.contains('d-none');
      
      if (isHidden) {
        profileDropdown.classList.remove('d-none');
        if (profileArrow) profileArrow.classList.add('rotate-180');
        setTimeout(() => {
          profileDropdown.classList.remove('opacity-0');
          profileDropdown.classList.add('opacity-100');
        }, 10);
      } else {
        profileDropdown.classList.remove('opacity-100');
        profileDropdown.classList.add('opacity-0');
        if (profileArrow) profileArrow.classList.remove('rotate-180');
        setTimeout(() => {
          profileDropdown.classList.add('d-none');
        }, 200);
      }
    }

    if (profileBtn) {
      profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleProfileDropdown();
      });
    }

    window.addEventListener('click', () => {
      if (profileDropdown && !profileDropdown.classList.contains('d-none')) {
        profileDropdown.classList.remove('opacity-100');
        profileDropdown.classList.add('opacity-0');
        if (profileArrow) profileArrow.classList.remove('rotate-180');
        setTimeout(() => {
          profileDropdown.classList.add('d-none');
        }, 200);
      }
    });
    // ==========================================
    // 6. Global Realtime Backlink & Return URL Helper (Tanpa Query GET ?from=)
    // ==========================================
    (function () {
      const currentPath = window.location.pathname;
      const storageKey = 'backlink:' + currentPath;
      const isFormActionPath = (pathname) => /\/(edit|edit-yard|create|update|store)(\/|$)/i.test(pathname);

      let resolvedBackUrl = '';
      try {
        if (document.referrer) {
          const refUrl = new URL(document.referrer);
          if (
            refUrl.origin === window.location.origin &&
            refUrl.href !== window.location.href &&
            refUrl.pathname !== currentPath &&
            !isFormActionPath(refUrl.pathname)
          ) {
            resolvedBackUrl = refUrl.href;
            sessionStorage.setItem(storageKey, resolvedBackUrl);
          }
        }
        if (!resolvedBackUrl) {
          resolvedBackUrl = sessionStorage.getItem(storageKey) || '';
        }
      } catch (e) {
        resolvedBackUrl = '';
      }

      // Sinkronkan input hidden return_url secara realtime agar redirect POST kembali ke halaman asal
      if (resolvedBackUrl) {
        document.querySelectorAll('input[type="hidden"][name="return_url"]').forEach((input) => {
          input.value = resolvedBackUrl;
        });
      }

      window.goBackRealtime = function (fallbackUrl) {
        let targetUrl = '';
        try {
          if (document.referrer) {
            const refUrl = new URL(document.referrer);
            if (
              refUrl.origin === window.location.origin &&
              refUrl.href !== window.location.href &&
              refUrl.pathname !== window.location.pathname &&
              !isFormActionPath(refUrl.pathname)
            ) {
              targetUrl = refUrl.href;
            }
          }
          if (!targetUrl) {
            targetUrl = sessionStorage.getItem(storageKey) || '';
          }
        } catch (e) {
          targetUrl = '';
        }

        const finalUrl = targetUrl || fallbackUrl;
        if (finalUrl) {
          window.location.href = finalUrl;
          return false;
        }
        return true;
      };

      // Pastikan jika browser memakai bfcache saat navigasi back, halaman di-reload realtime
      window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
          window.location.reload();
        }
      });
    })();
  </script>
  <?php echo $__env->make('components._file-preview-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('components._toast-container', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('components._theme-script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html><?php /**PATH C:\laragon\www\depo\resources\views/layouts/super-main.blade.php ENDPATH**/ ?>