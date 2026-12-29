@if(!empty($__inertia_partial))
    @yield('admin_content')
    @stack('scripts')
    @php return; @endphp
@endif
<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $title }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('components._theme-head')
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Anti-Flicker Script untuk Persistensi Sidebar State --}}
    <script>
      (function() {
        try {
          const isCollapsed = localStorage.getItem('sidebar_collapsed_admin') === 'true';
          if (isCollapsed) {
            document.documentElement.classList.add('sidebar-is-collapsed');
          }
        } catch (e) {}
      })();
    </script>
    <style>
      #sidebar {
        background-color: #18181b;
        color: #a1a1aa;
        border-right: 1px solid #27272a !important;
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }

      #sidebar .admin-nav-link {
        color: #a1a1aa;
      }

      #sidebar .admin-nav-link:hover {
        background-color: #27272a;
        color: #ffffff;
      }

      #sidebar .admin-nav-link.active {
        background-color: #27272a;
        color: #ffffff;
        font-weight: 600;
      }

      #sidebar .admin-nav-link.logout-link:hover {
        color: #f87171;
      }

      #sidebar .sidebar-icon-btn {
        width: 2rem;
        height: 2rem;
        color: #a1a1aa;
        background: transparent;
        border: 0;
        transition: background-color 0.15s ease, color 0.15s ease;
      }

      #sidebar .sidebar-icon-btn:hover {
        background-color: #27272a;
        color: #ffffff;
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
        background-color: #27272a;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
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
        border-right: 4px solid #27272a;
      }

      @media (max-width: 767.98px) {
        .admin-main {
          padding-top: 5rem !important;
        }
      }

      @media (min-width: 768px) {
        html.sidebar-is-collapsed #sidebar {
          width: 4.5rem !important;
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
        html.sidebar-is-collapsed #sidebar .sidebar-user-details,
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
          height: auto !important;
          flex-direction: column !important;
          align-items: center !important;
          justify-content: center !important;
          gap: 0.625rem !important;
          padding-left: 0 !important;
          padding-right: 0 !important;
          padding-top: 0.75rem !important;
          padding-bottom: 0.75rem !important;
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
          height: 2rem !important;
          width: 2rem !important;
          margin: 0 auto !important;
          display: block !important;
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

        html.sidebar-is-collapsed #sidebar .sidebar-menu-group:hover .sidebar-tooltip {
          display: block;
          opacity: 1;
          transform: translateY(-50%) scale(1);
        }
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
<body class="bg-body-tertiary text-body">

    <div class="app-shell">

    <!-- Mobile Header -->
    <header class="app-topbar d-flex align-items-center justify-content-between px-3 d-md-none w-100 position-fixed top-0 start-0" style="z-index: 105;">
        <div class="fs-5 fw-bold text-body">{{ config('app.name') }}</div>
        <div class="d-flex align-items-center gap-2">
          @include('components._theme-toggle')
          <button id="open-sidebar" class="btn btn-sm btn-outline-secondary border-0 p-2" aria-label="Open Sidebar">
            <i class="fa-solid fa-bars fs-5"></i>
          </button>
        </div>
    </header>

    <!-- Sidebar Component -->
    <aside id="sidebar" class="app-sidebar">
        
        <!-- Sidebar Header -->
        <div class="sidebar-header d-flex align-items-center justify-content-between px-3 border-bottom" style="height: 4rem; border-color: #27272a !important; transition: all 0.3s ease;">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-wrapper d-flex align-items-center gap-2 text-decoration-none overflow-hidden" title="{{ config('app.name') }}">
                <img src="{{ asset('images/your-company-logo-white.png') }}" alt="Logo" class="sidebar-logo-img flex-shrink-0 object-fit-contain" style="height: 2rem; width: 2rem; transition: all 0.3s ease;" />
                <span class="fs-5 fw-bold text-white sidebar-brand-text text-truncate">{{ config('app.name') }}</span>
            </a>
            <div class="sidebar-header-actions d-flex align-items-center justify-content-center gap-1">
                <button id="toggle-sidebar-collapse-btn" class="d-none d-md-inline-flex align-items-center justify-content-center rounded-3 sidebar-icon-btn" title="Minimize / Expand Sidebar">
                    <i id="collapse-icon" class="fa-solid fa-angles-left fs-sm" style="transition: transform 0.3s ease;"></i>
                </button>
                <button id="close-sidebar" class="d-md-none rounded-2 sidebar-icon-btn p-2" aria-label="Close Sidebar">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-grow-1 d-flex flex-column gap-1 px-3 py-3 overflow-y-auto custom-scrollbar">
            <div class="position-relative sidebar-menu-group">
                <a href="{{ route('admin.dashboard') }}" class="app-nav-link admin-nav-link sidebar-item active">
                    <i class="fa-solid fa-house fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                    <span class="sidebar-text text-truncate">Dashboard</span>
                </a>
                <div class="sidebar-tooltip">
                    <span>Dashboard</span>
                    <div class="sidebar-tooltip-arrow"></div>
                </div>
            </div>

            <div class="position-relative sidebar-menu-group">
                <a href="/customer" class="app-nav-link admin-nav-link sidebar-item">
                    <i class="fa-solid fa-users fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                    <span class="sidebar-text text-truncate">Customer</span>
                </a>
                <div class="sidebar-tooltip">
                    <span>Customer</span>
                    <div class="sidebar-tooltip-arrow"></div>
                </div>
            </div>

            <div class="position-relative sidebar-menu-group">
                <a href="/laporan" class="app-nav-link admin-nav-link sidebar-item">
                    <i class="fa-solid fa-chart-pie fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                    <span class="sidebar-text text-truncate">Laporan</span>
                </a>
                <div class="sidebar-tooltip">
                    <span>Laporan</span>
                    <div class="sidebar-tooltip-arrow"></div>
                </div>
            </div>

            <div class="position-relative sidebar-menu-group">
                <a href="/logout" class="app-nav-link admin-nav-link logout-link sidebar-item">
                    <i class="fa-solid fa-right-from-bracket fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                    <span class="sidebar-text text-truncate">Logout</span>
                </a>
                <div class="sidebar-tooltip">
                    <span>Logout</span>
                    <div class="sidebar-tooltip-arrow"></div>
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer User Profile -->
        <div class="border-top p-3 d-flex align-items-center gap-3" style="border-color: #27272a !important;">
            <div class="rounded-circle d-flex align-items-center justify-content-center fs-sm fw-semibold text-white flex-shrink-0" style="height: 2.25rem; width: 2.25rem; background-color: #3f3f46;">AD</div>
            <div class="flex-grow-1 sidebar-user-details" style="min-width: 0;">
                <p class="fs-sm fw-medium text-white text-truncate mb-0">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="fs-xs text-truncate mb-0" style="color: #71717a;">{{ auth()->user()->email ?? 'admin@depo.com' }}</p>
            </div>
        </div>
    </aside>

    <!-- Mobile Backdrop Overlay -->
    <div id="sidebar-backdrop" class="position-fixed top-0 start-0 w-100 h-100 d-none d-md-none backdrop-blur-xs" style="z-index: 110; background-color: rgba(24, 24, 27, 0.45);"></div>

    <!-- Primary Main Content Window -->
    <main class="admin-main flex-grow-1 d-flex flex-column overflow-y-auto custom-scrollbar p-3 p-lg-5">
        <div class="d-none d-md-flex justify-content-end w-100 mx-auto mb-3" style="max-width: 72rem;">
            @include('components._theme-toggle')
        </div>
        <div class="w-100 mx-auto" style="max-width: 72rem;">
            @yield('admin_content')
        </div>
    </main>

    </div>

    <script>
    // --- Collapse Sidebar ---
    const toggleCollapseBtn = document.getElementById('toggle-sidebar-collapse-btn');
    const collapseIcon = document.getElementById('collapse-icon');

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

    const initialCollapsed = localStorage.getItem('sidebar_collapsed_admin') === 'true';
    updateCollapseIcon(initialCollapsed);

    if (toggleCollapseBtn) {
      toggleCollapseBtn.addEventListener('click', () => {
        const isCurrentlyCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
        const newCollapsedState = !isCurrentlyCollapsed;

        if (newCollapsedState) {
          document.documentElement.classList.add('sidebar-is-collapsed');
          localStorage.setItem('sidebar_collapsed_admin', 'true');
        } else {
          document.documentElement.classList.remove('sidebar-is-collapsed');
          localStorage.setItem('sidebar_collapsed_admin', 'false');
        }

        updateCollapseIcon(newCollapsedState);
      });
    }

    // --- Mobile Drawer ---
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('open-sidebar');
    const closeBtn = document.getElementById('close-sidebar');

    function toggleSidebar() {
        sidebar.classList.toggle('mobile-open');
        backdrop.classList.toggle('d-none');
    }

    if (openBtn) openBtn.addEventListener('click', toggleSidebar);
    if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
    if (backdrop) backdrop.addEventListener('click', toggleSidebar);
    </script>
    @include('components._theme-script')
</body>
</html>