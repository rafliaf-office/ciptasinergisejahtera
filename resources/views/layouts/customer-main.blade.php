@if(!empty($__inertia_partial))
    @yield('customer_content')
    @stack('scripts')
    @php return; @endphp
@endif
<!DOCTYPE html>
<html lang="en" class="h-100 bg-body-tertiary">
<head>
    <title>{{ $title }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('components._theme-head')
    <link rel="icon" href="{{ asset('images/your-company-logo.png') }}" type="image/x-icon">
    <!-- Chrome for Android theme color -->
    <meta name="theme-color" content="#000000">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Meratus">
    <link rel="icon" sizes="512x512" href="/images/icons/icon-512x512.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Meratus">
    <link rel="apple-touch-icon" href="/images/icons/icon-512x512.png">
    
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'" />
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Anti-Flicker Script untuk Persistensi Sidebar State --}}
    <script>
      (function() {
        try {
          const isCollapsed = localStorage.getItem('sidebar_collapsed_customer') === 'true';
          if (isCollapsed) {
            document.documentElement.classList.add('sidebar-is-collapsed');
          }
        } catch (e) {}
      })();
    </script>
    <style>
      #sidebar {
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }

      button.app-nav-link {
        background-color: transparent;
      }

      .rotate-180 {
        transform: rotate(180deg);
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

      .sidebar-flyout {
        display: none;
        width: 12.5rem;
        opacity: 0;
        transform: scale(0.95);
        pointer-events: none;
        transition: opacity 0.15s ease, transform 0.15s ease;
      }

      .sidebar-flyout::before {
        content: '';
        position: absolute;
        top: -8px;
        bottom: -8px;
        left: -16px;
        width: 18px;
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
        html.sidebar-is-collapsed #sidebar .sidebar-accordion-chevron,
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

        html.sidebar-is-collapsed #sidebar .sidebar-menu-group:hover .sidebar-tooltip {
          display: block;
          opacity: 1;
          transform: translateY(-50%) scale(1);
        }

        html.sidebar-is-collapsed #sidebar .sidebar-accordion-menu {
          display: none !important;
        }

        html.sidebar-is-collapsed #sidebar .sidebar-menu-group:hover .sidebar-flyout {
          display: block;
          opacity: 1;
          transform: scale(1);
          pointer-events: auto;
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
<body class="h-100 text-body">
  <div class="app-shell">
    <div id="sidebar-backdrop" class="position-fixed top-0 start-0 w-100 h-100 d-none d-md-none opacity-0" style="z-index: 110; background-color: rgba(15, 23, 42, 0.5); transition: opacity 0.3s ease;"></div>
    
    {{-- Sidebar --}}
    <aside id="sidebar" class="app-sidebar justify-content-between p-3">
      <div class="d-flex flex-column h-100">
        {{-- Header --}}
        <div class="sidebar-header d-flex align-items-center justify-content-between px-2 py-2 mb-3" style="transition: all 0.3s ease;">
          <a href="/customer/dashboard" class="sidebar-brand-wrapper d-flex align-items-center gap-2 text-decoration-none overflow-hidden" title="Depo">
            <img src="{{ asset('images/your-company-logo.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-light sidebar-logo-img flex-shrink-0 object-fit-contain" style="height: 2.25rem; width: 2.25rem; transition: all 0.3s ease;" />
            <img src="{{ asset('images/your-company-logo-white.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-dark sidebar-logo-img flex-shrink-0 object-fit-contain" style="height: 2.25rem; width: 2.25rem; transition: all 0.3s ease;" />
            <span class="sidebar-brand-text fw-bold fs-5 text-body text-nowrap">Depo</span>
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

        {{-- Nav Links --}}
        <nav class="d-flex flex-column gap-1 flex-grow-1 overflow-y-auto overflow-x-hidden pe-1 custom-scrollbar">
          <div class="position-relative sidebar-menu-group">
            <a href="/customer/dashboard" class="app-nav-link sidebar-item {{ Route::is('customer.dashboard') ? 'active' : '' }}">
              <i class="fa-solid fa-house fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Dashboard</span>
            </a>
            <div class="sidebar-tooltip">
              <span>Dashboard</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

          @php
            $isCustContainerActive = Route::is('customer.container*');
          @endphp
          <div class="position-relative sidebar-menu-group">
            <button type="button" id="cust-container-accordion-btn" onclick="toggleCustContainerAccordion()"
              class="app-nav-link sidebar-item w-100 justify-content-between border-0 cursor-pointer {{ $isCustContainerActive ? 'active' : '' }}">
              <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <i class="fa-solid fa-boxes-stacked fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
                <span class="sidebar-text text-truncate">Container</span>
              </div>
              <i id="cust-container-chevron" class="sidebar-accordion-chevron fa-solid fa-chevron-down fs-xs text-body-secondary {{ $isCustContainerActive ? 'text-primary' : '' }}" style="transition: transform 0.2s ease;"></i>
            </button>

            {{-- Accordion Submenu --}}
            <div id="cust-container-accordion-menu" class="sidebar-accordion-menu flex-column gap-1 ps-3 pe-1 pt-1 overflow-hidden {{ $isCustContainerActive ? 'd-flex' : 'd-none' }}">
              <a href="{{ route('customer.containers') }}"
                class="app-nav-link py-2 px-3 fs-xs {{ Route::is('customer.containers') || Route::is('customer.container_create') || Route::is('customer.container_show') || Route::is('customer.container_edit') ? 'active' : '' }}">
                <i class="fa-solid fa-box fs-2xs text-center flex-shrink-0" style="width: 1rem;"></i>
                <span class="text-truncate">Master Container</span>
              </a>
              <a href="{{ route('customer.container_categories') }}"
                class="app-nav-link py-2 px-3 fs-xs {{ Route::is('customer.container_categor*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags fs-2xs text-center flex-shrink-0" style="width: 1rem;"></i>
                <span class="text-truncate">Kategori Container</span>
              </a>
              <a href="{{ route('customer.container_grades') }}"
                class="app-nav-link py-2 px-3 fs-xs {{ Route::is('customer.container_grade*') ? 'active' : '' }}">
                <i class="fa-solid fa-award fs-2xs text-center flex-shrink-0" style="width: 1rem;"></i>
                <span class="text-truncate">Grade Container</span>
              </a>
            </div>

            {{-- Flyout Menu saat Sidebar Collapsed --}}
            <div class="app-flyout sidebar-flyout">
              <div class="px-3 py-1 fs-2xs fw-bold text-uppercase text-body-secondary border-bottom mb-1">Container</div>
              <div class="d-flex flex-column gap-1">
                <a href="{{ route('customer.containers') }}" class="app-nav-link py-2 px-3 fs-xs {{ Route::is('customer.containers') ? 'active' : '' }}">
                  <i class="fa-solid fa-box fs-2xs text-center" style="width: 1rem;"></i>
                  <span>Master Container</span>
                </a>
                <a href="{{ route('customer.container_categories') }}" class="app-nav-link py-2 px-3 fs-xs {{ Route::is('customer.container_categor*') ? 'active' : '' }}">
                  <i class="fa-solid fa-tags fs-2xs text-center" style="width: 1rem;"></i>
                  <span>Kategori Container</span>
                </a>
                <a href="{{ route('customer.container_grades') }}" class="app-nav-link py-2 px-3 fs-xs {{ Route::is('customer.container_grade*') ? 'active' : '' }}">
                  <i class="fa-solid fa-award fs-2xs text-center" style="width: 1rem;"></i>
                  <span>Grade Container</span>
                </a>
              </div>
            </div>
          </div>

          <div class="position-relative sidebar-menu-group">
            <a href="#" class="app-nav-link sidebar-item">
              <i class="fa-solid fa-credit-card fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Pembayaran</span>
            </a>
            <div class="sidebar-tooltip">
              <span>Pembayaran</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>

          <div class="position-relative sidebar-menu-group">
            <a href="#" class="app-nav-link sidebar-item">
              <i class="fa-solid fa-chart-pie fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
              <span class="sidebar-text text-truncate">Laporan</span>
            </a>
            <div class="sidebar-tooltip">
              <span>Laporan</span>
              <div class="sidebar-tooltip-arrow"></div>
            </div>
          </div>
        </nav>

        {{-- Footer Navigation (Pengaturan / Profil) --}}
        <div class="border-top pt-2 mt-auto flex-shrink-0">
          <div class="position-relative sidebar-menu-group">
            <a href="{{ route('customer.profile') }}" class="app-nav-link sidebar-item {{ Route::is('customer.profile') ? 'active' : '' }}" title="Pengaturan">
              <i class="fa-solid fa-user-gear fs-6 text-center flex-shrink-0" style="width: 1.5rem;"></i>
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

    {{-- Navbar & Content --}}
    <div class="flex-grow-1 d-flex flex-column bg-body" style="min-width: 0;">
      <header class="app-topbar d-flex align-items-center justify-content-between px-3 px-md-4 gap-3">
        <button id="open-sidebar-btn" class="d-md-none btn btn-sm btn-outline-secondary border-0 p-2 rounded-2">
          <i class="fa-solid fa-bars fs-5"></i>
        </button>
        <div class="d-flex flex-grow-1 align-items-center gap-2 text-body-secondary" style="max-width: 28rem;">
          <i class="fa-solid fa-magnifying-glass fs-sm"></i>
          <input autocomplete="off" type="search" placeholder="Search..." class="form-control form-control-sm border-0 bg-transparent shadow-none px-1">
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
          @include('components._theme-toggle')
          <button class="btn btn-sm btn-outline-secondary border-0 rounded-circle p-2">
            <i class="fa-regular fa-bell fs-5"></i>
          </button>
          <div class="vr my-2"></div>
          <div class="position-relative">
            <button id="profile-menu-btn" class="btn btn-sm border-0 d-flex align-items-center gap-2 gap-md-3 p-1 rounded-3 text-start cursor-pointer">
              <img class="rounded-circle object-fit-cover bg-body-secondary" style="height: 2rem; width: 2rem;" src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=Customer&background=6366f1&color=ffffff' }}" alt="User">
              <span class="d-none d-sm-inline fs-sm fw-semibold text-body">{{ auth()->user()->name ?? 'Pelanggan' }}</span>
              <i class="d-none d-sm-inline fa-solid fa-chevron-down fs-xs text-body-secondary" id="profile-arrow" style="transition: transform 0.2s ease;"></i>
            </button>
            <div id="profile-dropdown" class="position-absolute end-0 mt-2 rounded-3 bg-body border p-2 shadow-lg d-none opacity-0" style="width: 12rem; z-index: 1050; transition: opacity 0.2s ease, transform 0.2s ease;">
              <a href="{{ route('customer.profile') }}" class="app-nav-link py-2 px-3 fs-sm {{ Route::is('customer.profile') ? 'active' : '' }}">
                <i class="fa-regular fa-user fs-xs text-center" style="width: 1rem;"></i>
                <span>Profil Saya</span>
              </a>
              <hr class="dropdown-divider my-1">
              <a href="/logout" class="app-nav-link py-2 px-3 fs-sm text-danger">
                <i class="fa-solid fa-right-from-bracket fs-xs text-center" style="width: 1rem;"></i>
                <span>Sign out</span>
              </a>
            </div>
          </div>
        </div>
      </header>
      {{-- Content --}}
      <main class="flex-grow-1 p-3 p-md-4 overflow-y-auto custom-scrollbar bg-body-tertiary">
          @yield('customer_content')
      </main>
    </div>
  </div>

  <script>
    // --- Accordion Container Menu ---
    function toggleCustContainerAccordion() {
      const menu = document.getElementById('cust-container-accordion-menu');
      const chevron = document.getElementById('cust-container-chevron');
      if (!menu) return;
      const isHidden = menu.classList.contains('d-none');
      if (isHidden) {
        menu.classList.remove('d-none');
        menu.classList.add('d-flex');
        chevron?.classList.add('rotate-180');
      } else {
        menu.classList.add('d-none');
        menu.classList.remove('d-flex');
        chevron?.classList.remove('rotate-180');
      }
    }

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

    const initialCollapsed = localStorage.getItem('sidebar_collapsed_customer') === 'true';
    updateCollapseIcon(initialCollapsed);

    if (toggleCollapseBtn) {
      toggleCollapseBtn.addEventListener('click', () => {
        const isCurrentlyCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
        const newCollapsedState = !isCurrentlyCollapsed;

        if (newCollapsedState) {
          document.documentElement.classList.add('sidebar-is-collapsed');
          localStorage.setItem('sidebar_collapsed_customer', 'true');
        } else {
          document.documentElement.classList.remove('sidebar-is-collapsed');
          localStorage.setItem('sidebar_collapsed_customer', 'false');
        }

        updateCollapseIcon(newCollapsedState);
      });
    }

    // --- Mobile Drawer ---
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('open-sidebar-btn');
    const closeBtn = document.getElementById('close-sidebar-btn');

    function openSidebar() {
      sidebar.classList.add('mobile-open');
      backdrop.classList.remove('d-none');
      setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        backdrop.classList.add('opacity-100');
      }, 20);
    }

    function closeSidebar() {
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

    // --- Profile Dropdown ---
    const profileBtn = document.getElementById('profile-menu-btn');
    const profileDropdown = document.getElementById('profile-dropdown');
    const profileArrow = document.getElementById('profile-arrow');

    function toggleDropdown() {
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
        toggleDropdown();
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
  </script>
  @include('components._file-preview-modal')
  @include('components._toast-container')
  @include('components._theme-script')
</body>
</html>