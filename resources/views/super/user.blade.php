@extends('layouts.super-main')
@section('title', $title ?? 'Manajemen Pengguna | Super Admin - Cipta Sinergi Sejahtera')

@section('super_content')
<div class="bs-stack-4 pb-3">

    {{-- Breadcrumb & Header Section --}}
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 bg-body p-3 rounded-4 border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-4 bg-gradient-indigo text-white d-flex align-items-center justify-content-center shadow shadow-indigo-100 flex-shrink-0">
                <i class="fa-solid fa-users-gear fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-uppercase text-indigo mb-1">
                    <span>Manajemen Hak Akses & Akun</span>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <span class="text-body-secondary fw-normal">Database Users</span>
                </div>
                <h1 class="fs-3 fw-bold text-body">Daftar Pengguna Sistem</h1>
                <p class="fs-xs text-body-secondary mt-1">Kelola data pengguna, peranan (role/level), serta status akun (Active, Inactive, Banned) secara terpusat.</p>
            </div>
        </div>

        <!-- Action Button -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="openAddCustomerUserModal()" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-warning surface-soft-amber border-warning-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-building-user fs-xs"></i>
                <span>Tambah Customer</span>
            </button>
            <button type="button" onclick="openCreateUserModal()" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-user-plus fs-xs"></i>
                <span>Tambah Pengguna</span>
            </button>
        </div>
    </div>

    {{-- Notifikasi Sukses / Error / Validasi --}}
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-3 surface-soft-rose border-danger-subtle text-danger shadow-sm">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fw-bold flex-shrink-0 mt-1">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold fs-sm text-danger">Terdapat kesalahan pengisian formulir:</h4>
                <ul class="fs-xs text-danger mt-1 bs-stack-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-danger p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- KPI Overview Cards --}}
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- Total Users -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <p class="fs-xs fw-semibold text-body-secondary text-uppercase">Total Pengguna</p>
                <h3 class="fs-3 fw-bold text-body mt-1">{{ number_format($kpi['total'] ?? count($usersList ?? [])) }}</h3>
                <p class="fs-xs text-body-secondary mt-1">Seluruh akun terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-indigo border-primary-subtle text-indigo d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Active Users -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <p class="fs-xs fw-semibold text-success text-uppercase">Pengguna Aktif</p>
                <h3 class="fs-3 fw-bold text-success mt-1">{{ number_format($kpi['active'] ?? 0) }}</h3>
                <p class="fs-xs text-body-secondary mt-1">Dapat login & beroperasi</p>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-emerald border-success-subtle text-success d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <!-- Inactive Users -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <p class="fs-xs fw-semibold text-warning text-uppercase">Nonaktif (Inactive)</p>
                <h3 class="fs-3 fw-bold text-warning mt-1">{{ number_format($kpi['inactive'] ?? 0) }}</h3>
                <p class="fs-xs text-body-secondary mt-1">Akses sementara dimatikan</p>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-amber border-warning-subtle text-warning d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-user-clock"></i>
            </div>
        </div>

        <!-- Banned Users -->
        <div class="bg-body p-3 rounded-4 border-secondary-subtle shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <p class="fs-xs fw-semibold text-danger text-uppercase">Diblokir (Banned)</p>
                <h3 class="fs-3 fw-bold text-danger mt-1">{{ number_format($kpi['banned'] ?? 0) }}</h3>
                <p class="fs-xs text-body-secondary mt-1">Ditolak saat login</p>
            </div>
            <div class="w-12 h-12 rounded-3 surface-soft-rose border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                <i class="fa-solid fa-user-slash"></i>
            </div>
        </div>
    </div>

    <!-- Main JavaScript Data Table Card Container -->
    <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Tab Bar: Dynamic Navtabs for User Level / Roles -->
        <div class="border-bottom border-secondary-subtle px-3 px-sm-4 pt-3 pt-sm-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between bg-body gap-3">
            <div id="user-role-navtabs" class="d-flex align-items-center gap-2 gap-sm-3 -mb-px overflow-x-auto w-100 w-sm-auto pb-2 pb-sm-0 scrollbar-none">
                <!-- Navtabs injected dynamically via userTableEngine.renderRoleTabs() -->
            </div>
            
            <div class="d-none d-md-flex align-items-center gap-2 fs-xs text-body-secondary flex-shrink-0 pb-3">
                <span class="w-2 h-2 rounded-pill bg-success text-white animate-pulse"></span>
                <span class="fw-medium">Realtime JS Table</span>
            </div>
        </div>

        <!-- Search & Filter Toolbar -->
        <div class="p-3 p-sm-4 bg-body-tertiary border-bottom border-secondary-subtle">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                
                <!-- Search Input with Clear Button -->
                <div class="position-relative flex-grow-1 max-w-md">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                    </div>
                    <input autocomplete="off" type="text" 
                           id="user-search-input" 
                           oninput="userTableEngine.onSearchInput(this.value)"
                           placeholder="Cari nama, email, customer, role..." 
                           class="d-block w-100 rounded-3 border-secondary-subtle bg-body ps-3 pe-3 py-2 fs-xs text-body placeholder-gray-400 shadow-sm">
                    <button type="button" 
                            id="user-search-clear" 
                            onclick="userTableEngine.clearSearch()" 
                            class="d-none position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer"
                            title="Hapus Pencarian">
                        <i class="fa-solid fa-circle-xmark fs-xs"></i>
                    </button>
                </div>

                <!-- Filters & Controls: Status, Page Size, Reset Button -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    
                    <!-- Filter Status Dropdown -->
                    <div class="position-relative min-w-[145px]">
                        <select id="user-filter-status" 
                                onchange="userTableEngine.onFilterChange()"
                                class="d-block w-100 rounded-3 border-secondary-subtle bg-body ps-3 pe-3 py-2 fs-xs text-body-secondary appearance-none cursor-pointer shadow-sm">
                            <option value="">Semua Status</option>
                            <option value="active">Active (Aktif)</option>
                            <option value="inactive">Inactive (Nonaktif)</option>
                            <option value="banned">Banned (Diblokir)</option>
                        </select>
                        <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary">
                            <i class="fa-solid fa-chevron-down fs-2xs"></i>
                        </div>
                    </div>

                    <!-- Page Size / Limit Pagination Dropdown (Editable limit) -->
                    <div class="d-flex align-items-center gap-2 bg-body border-secondary-subtle rounded-3 px-3 py-2 shadow-sm">
                        <span class="fs-xs text-body-secondary text-nowrap"><i class="fa-solid fa-list-ol fs-2xs me-1 text-body-secondary"></i>Baris:</span>
                        <div class="position-relative">
                            <select id="user-page-size" 
                                    onchange="userTableEngine.onPageSizeChange(this.value)"
                                    class="fs-xs fw-semibold text-body bg-transparent border-0 cursor-pointer py-1 ps-1 pe-3 appearance-none">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="all">Semua</option>
                            </select>
                            <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center text-body-secondary">
                                <i class="fa-solid fa-chevron-down fs-2xs"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Reset Filter Button -->
                    <button type="button" 
                            id="user-reset-btn"
                            onclick="userTableEngine.resetAllFilters()" 
                            class="px-3 py-2 fs-xs fw-medium text-body-secondary bg-body border-secondary-subtle rounded-3 d-flex align-items-center gap-2 shadow-sm cursor-pointer"
                            title="Reset Semua Filter">
                        <i class="fa-solid fa-rotate-left fs-xs text-body-secondary"></i>
                        <span class="d-none d-sm-inline">Reset</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- Table Responsive Container -->
        <div class="table-responsive">
            <table class="w-100 bs-divide-y text-start text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary user-select-none">
                        <th scope="col" onclick="userTableEngine.toggleSort('name')" class="py-3 ps-3 pe-3 fs-xs fw-bold text-uppercase text-body-secondary cursor-pointer">
                            <div class="d-flex align-items-center gap-2">
                                <span>Pengguna</span>
                                <span class="user-sort-icon" data-col="name"><i class="fa-solid fa-sort fs-2xs text-light"></i></span>
                            </div>
                        </th>
                        <th scope="col" onclick="userTableEngine.toggleSort('role')" class="px-3 py-3 fs-xs fw-bold text-uppercase text-body-secondary cursor-pointer">
                            <div class="d-flex align-items-center gap-2">
                                <span>Role / Hak Akses</span>
                                <span class="user-sort-icon" data-col="role"><i class="fa-solid fa-sort fs-2xs text-light"></i></span>
                            </div>
                        </th>
                        <th scope="col" onclick="userTableEngine.toggleSort('status')" class="px-3 py-3 fs-xs fw-bold text-uppercase text-body-secondary cursor-pointer">
                            <div class="d-flex align-items-center gap-2">
                                <span>Status Akun</span>
                                <span class="user-sort-icon" data-col="status"><i class="fa-solid fa-sort fs-2xs text-light"></i></span>
                            </div>
                        </th>
                        <th scope="col" onclick="userTableEngine.toggleSort('customer_name')" class="px-3 py-3 fs-xs fw-bold text-uppercase text-body-secondary cursor-pointer">
                            <div class="d-flex align-items-center gap-2">
                                <span>Customer Terkait</span>
                                <span class="user-sort-icon" data-col="customer_name"><i class="fa-solid fa-sort fs-2xs text-light"></i></span>
                            </div>
                        </th>
                        <th scope="col" onclick="userTableEngine.toggleSort('id')" class="px-3 py-3 fs-xs fw-bold text-uppercase text-body-secondary cursor-pointer">
                            <div class="d-flex align-items-center gap-2">
                                <span>Terdaftar</span>
                                <span class="user-sort-icon" data-col="id"><i class="fa-solid fa-sort fs-2xs text-light"></i></span>
                            </div>
                        </th>
                        <th scope="col" class="ps-3 pe-3 py-3 text-end fs-xs fw-bold text-uppercase text-body-secondary">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody id="user-table-body" class="bs-divide-y bg-body">
                    <!-- Dynamic Rows Rendered by JavaScript -->
                </tbody>
            </table>
        </div>

        <!-- Card Footer Info & Pagination Controls -->
        <div class="p-3 p-sm-4 bg-body-tertiary border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between fs-xs text-body-secondary gap-3">
            <div>
                Menampilkan <span id="user-info-start" class="fw-bold text-body">0</span> - <span id="user-info-end" class="fw-bold text-body">0</span> dari <span id="user-info-total" class="fw-bold text-body">0</span> pengguna <span id="user-info-filtered-label" class="text-body-secondary"></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div id="user-pagination" class="d-flex align-items-center gap-1 flex-wrap">
                    <!-- Dynamic Pagination Buttons -->
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- MODAL TAMBAH CUSTOMER KE PENGGUNA (Seperti Team Washing) -->
<div id="add-customer-user-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="add-customer-user-panel" class="bg-body rounded-4 max-w-lg w-100 p-3 p-sm-5 shadow-lg border-secondary-subtle max-h-[90vh] overflow-y-auto">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-6 fw-bold shadow-sm">
                    <i class="fa-solid fa-building-user"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Tambahkan Akun Customer</h3>
                    <p class="fs-xs text-body-secondary">Hubungkan data customer dengan akun login pengguna (seperti Team Washing).</p>
                </div>
            </div>
            <button type="button" onclick="closeAddCustomerUserModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <form action="{{ route('super.user_customer_store') }}" method="POST" class="bs-stack-3">
            @csrf

            <div>
                <label class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Pilih Customer <span class="text-danger">*</span>
                </label>
                <select name="customer_id" id="cust_user_customer_id" required onchange="onCustomerOptionChange(this)"
                        class="d-block w-100 rounded-3 border-secondary-subtle px-3 py-2 fs-sm text-body bg-body cursor-pointer">
                    <option value="">-- Pilih Data Customer --</option>
                    @foreach($customerOptions ?? [] as $custOpt)
                        <option value="{{ $custOpt->customer_id }}"
                                data-name="{{ $custOpt->name }}"
                                data-email="{{ $custOpt->email }}">
                            {{ $custOpt->customer_code ? '[' . $custOpt->customer_code . '] ' : '' }}{{ $custOpt->name }}{{ $custOpt->user_id ? ' (Sudah ada akun)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Metode Penambahan
                </label>
                <div class="d-grid bs-cols-2 gap-2">
                    <label class="d-flex align-items-center gap-2 p-2 rounded-3 border-secondary-subtle cursor-pointer fs-xs fw-semibold text-body-secondary">
                        <input type="radio" name="mode" value="existing" checked onchange="toggleCustomerUserMode('existing')" class="text-indigo">
                        <span>Pilih User Tersedia</span>
                    </label>
                    <label class="d-flex align-items-center gap-2 p-2 rounded-3 border-secondary-subtle cursor-pointer fs-xs fw-semibold text-body-secondary">
                        <input type="radio" name="mode" value="new" onchange="toggleCustomerUserMode('new')" class="text-indigo">
                        <span>Buat Akun Login Baru</span>
                    </label>
                </div>
            </div>

            <div id="cust-mode-existing-fields">
                <label for="cust_user_existing_id" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Pilih Akun Pengguna <span class="text-danger">*</span>
                </label>
                <select name="user_id" id="cust_user_existing_id" required
                        class="d-block w-100 rounded-3 border-secondary-subtle px-3 py-2 fs-sm text-body bg-body cursor-pointer">
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach($availableUsersForCustomer ?? [] as $uOpt)
                        <option value="{{ $uOpt->user_id }}">
                            {{ $uOpt->name }} ({{ $uOpt->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="cust-mode-new-fields" class="d-none bs-stack-3">
                <div>
                    <label for="cust_new_name" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-1">
                        Nama Akun <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" id="cust_new_name" placeholder="Nama customer"
                           class="d-block w-100 rounded-3 border-secondary-subtle px-3 py-2 fs-sm text-body">
                </div>
                <div>
                    <label for="cust_new_email" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-1">
                        Email Login <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email" id="cust_new_email" placeholder="email@customer.com"
                           class="d-block w-100 rounded-3 border-secondary-subtle px-3 py-2 fs-sm text-body">
                </div>
                <div>
                    <label for="cust_new_password" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-1">
                        Password <span class="text-body-secondary fw-normal">(Default: password123)</span>
                    </label>
                    <input type="password" name="password" id="cust_new_password" minlength="6" placeholder="Minimal 6 karakter"
                           class="d-block w-100 rounded-3 border-secondary-subtle px-3 py-2 fs-sm text-body">
                </div>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeAddCustomerUserModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-check fs-xs"></i>
                    <span>Simpan Customer</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CREATE USER -->
<!-- ========================================================================= -->
<div id="create-user-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="create-user-panel" class="bg-body rounded-4 max-w-lg w-100 p-3 p-sm-5 shadow-lg border-secondary-subtle max-h-[90vh] overflow-y-auto">
        
        <!-- Header Modal -->
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-6 fw-bold shadow-sm">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Tambah Pengguna Baru</h3>
                    <p class="fs-xs text-body-secondary">Daftarkan akun pengguna baru langsung ke database.</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateUserModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Form Create User -->
        <form action="{{ route('super.user_store') }}" method="POST" class="bs-stack-3">
            @csrf

            <!-- Field Nama -->
            <div>
                <label for="create_name" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <div class="position-relative rounded-3 shadow-sm">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-regular fa-user fs-sm"></i>
                    </div>
                    <input type="text" name="name" id="create_name" required placeholder="Contoh: Budi Santoso"
                           class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body placeholder-gray-400">
                </div>
            </div>

            <!-- Field Email -->
            <div>
                <label for="create_email" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Alamat Email <span class="text-danger">*</span>
                </label>
                <div class="position-relative rounded-3 shadow-sm">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-regular fa-envelope fs-sm"></i>
                    </div>
                    <input type="email" name="email" id="create_email" required placeholder="budi@ciptasinergi.com"
                           class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body placeholder-gray-400">
                </div>
            </div>

            <!-- Grid Role & Status -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                
                <!-- Role -->
                <div>
                    <label for="create_role" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                        Role / Hak Akses <span class="text-danger">*</span>
                    </label>
                    <div class="position-relative rounded-3 shadow-sm">
                        <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                            <i class="fa-solid fa-shield-halved fs-sm"></i>
                        </div>
                        <select name="role" id="create_role" required
                                class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body bg-body appearance-none cursor-pointer">
                            @foreach($availableRoles ?? [] as $roleItem)
                            <option value="{{ $roleItem->name }}" {{ $roleItem->name == 'admin' ? 'selected' : '' }}>
                                {{ ucwords(str_replace('-', ' ', $roleItem->name)) }}
                            </option>
                            @endforeach
                        </select>
                        <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary">
                            <i class="fa-solid fa-chevron-down fs-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="create_status" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                        Status Akun <span class="text-danger">*</span>
                    </label>
                    <div class="position-relative rounded-3 shadow-sm">
                        <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                            <i class="fa-solid fa-circle-check fs-sm"></i>
                        </div>
                        <select name="status" id="create_status" required
                                class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body bg-body appearance-none cursor-pointer">
                            <option value="active" selected>Active (Aktif)</option>
                            <option value="inactive">Inactive (Nonaktif)</option>
                            <option value="banned">Banned (Diblokir)</option>
                        </select>
                        <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary">
                            <i class="fa-solid fa-chevron-down fs-xs"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Field Password -->
            <div>
                <label for="create_password" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Password Akun
                </label>
                <div class="position-relative rounded-3 shadow-sm">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-solid fa-lock fs-sm"></i>
                    </div>
                    <input type="password" name="password" id="create_password" placeholder="Minimal 6 karakter"
                           class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body placeholder-gray-400">
                    <button type="button" onclick="togglePasswordVisibility('create_password', this)" class="position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary cursor-pointer">
                        <i class="fa-regular fa-eye fs-xs"></i>
                    </button>
                </div>
                <p class="fs-2xs text-body-secondary mt-1">Jika dikosongkan, password otomatis disetel ke: <code class="bg-body-tertiary text-body-secondary px-1 py-1 rounded-2 font-monospace">password123</code></p>
            </div>

            <!-- Modal Footer / Actions -->
            <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle mt-3">
                <button type="button" onclick="closeCreateUserModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-check fs-xs"></i>
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL EDIT USER -->
<!-- ========================================================================= -->
<div id="edit-user-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="edit-user-panel" class="bg-body rounded-4 max-w-lg w-100 p-3 p-sm-5 shadow-lg border-secondary-subtle max-h-[90vh] overflow-y-auto">
        
        <!-- Header Modal -->
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-6 fw-bold shadow-sm">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Edit Pengguna</h3>
                    <p class="fs-xs text-body-secondary">Perbarui informasi akun, role, status, atau password.</p>
                </div>
            </div>
            <button type="button" onclick="closeEditUserModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <!-- Form Edit User -->
        <form id="edit-user-form" action="" method="POST" class="bs-stack-3">
            @csrf
            @method('PUT')

            <!-- Field Nama -->
            <div>
                <label for="edit_name" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <div class="position-relative rounded-3 shadow-sm">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-regular fa-user fs-sm"></i>
                    </div>
                    <input type="text" name="name" id="edit_name" required placeholder="Contoh: Budi Santoso"
                           class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body placeholder-gray-400">
                </div>
            </div>

            <!-- Field Email -->
            <div>
                <label for="edit_email" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Alamat Email <span class="text-danger">*</span>
                </label>
                <div class="position-relative rounded-3 shadow-sm">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-regular fa-envelope fs-sm"></i>
                    </div>
                    <input type="email" name="email" id="edit_email" required placeholder="budi@ciptasinergi.com"
                           class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body placeholder-gray-400">
                </div>
            </div>

            <!-- Grid Role & Status -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                
                <!-- Role -->
                <div>
                    <label for="edit_role" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                        Role / Hak Akses <span class="text-danger">*</span>
                    </label>
                    <div class="position-relative rounded-3 shadow-sm">
                        <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                            <i class="fa-solid fa-shield-halved fs-sm"></i>
                        </div>
                        <select name="role" id="edit_role" required
                                class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body bg-body appearance-none cursor-pointer">
                            @foreach($availableRoles ?? [] as $roleItem)
                            <option value="{{ $roleItem->name }}">
                                {{ ucwords(str_replace('-', ' ', $roleItem->name)) }}
                            </option>
                            @endforeach
                        </select>
                        <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary">
                            <i class="fa-solid fa-chevron-down fs-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="edit_status" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                        Status Akun <span class="text-danger">*</span>
                    </label>
                    <div class="position-relative rounded-3 shadow-sm">
                        <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                            <i class="fa-solid fa-circle-check fs-sm"></i>
                        </div>
                        <select name="status" id="edit_status" required
                                class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body bg-body appearance-none cursor-pointer">
                            <option value="active">Active (Aktif)</option>
                            <option value="inactive">Inactive (Nonaktif)</option>
                            <option value="banned">Banned (Diblokir)</option>
                        </select>
                        <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary">
                            <i class="fa-solid fa-chevron-down fs-xs"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Field Password Baru -->
            <div>
                <label for="edit_password" class="d-block fs-xs fw-semibold text-uppercase text-body-secondary mb-2">
                    Ganti Password (Opsional)
                </label>
                <div class="position-relative rounded-3 shadow-sm">
                    <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                        <i class="fa-solid fa-lock fs-sm"></i>
                    </div>
                    <input type="password" name="password" id="edit_password" placeholder="Biarkan kosong jika tidak ingin diubah"
                           class="d-block w-100 rounded-3 border-secondary-subtle ps-3 pe-3 py-2 fs-sm text-body placeholder-gray-400">
                    <button type="button" onclick="togglePasswordVisibility('edit_password', this)" class="position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary cursor-pointer">
                        <i class="fa-regular fa-eye fs-xs"></i>
                    </button>
                </div>
                <p class="fs-2xs text-body-secondary mt-1">Kosongkan kolom password jika tetap ingin menggunakan password yang lama.</p>
            </div>

            <!-- Modal Footer / Actions -->
            <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle mt-3">
                <button type="button" onclick="closeEditUserModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold btn-amber text-white rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-check fs-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL QUICK CHANGE STATUS -->
<!-- ========================================================================= -->
<div id="status-user-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="status-user-panel" class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border-secondary-subtle">
        
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-6 fw-bold">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Ubah Status Akun</h3>
                    <p class="fs-xs text-body-secondary">Pengguna: <strong id="status-modal-user-name" class="text-body">-</strong></p>
                </div>
            </div>
            <button type="button" onclick="closeQuickStatusModal()" class="text-body-secondary p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>
        </div>

        <form id="status-user-form" action="" method="POST" class="bs-stack-3">
            @csrf
            
            <p class="fs-xs text-body-secondary mb-3">Pilih status operasional akun untuk pengguna ini:</p>

            <div class="bs-stack-2">
                
                <!-- Status: Active -->
                <label class="d-flex align-items-start gap-3 p-3 rounded-3 border-secondary-subtle cursor-pointer has-checked:border-emerald-500 has-checked:bg-emerald-50/40">
                    <input type="radio" name="status" value="active" id="status-radio-active" class="mt-1 text-success">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="w-2 h-2 rounded-pill bg-success text-white"></span>
                            <span class="fs-xs fw-bold text-body">Active (Aktif)</span>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Akun dapat login secara normal dan mengakses seluruh fitur sesuai role.</p>
                    </div>
                </label>

                <!-- Status: Inactive -->
                <label class="d-flex align-items-start gap-3 p-3 rounded-3 border-secondary-subtle cursor-pointer has-checked:border-amber-500 has-checked:bg-amber-50/40">
                    <input type="radio" name="status" value="inactive" id="status-radio-inactive" class="mt-1 text-warning">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="w-2 h-2 rounded-pill btn-amber"></span>
                            <span class="fs-xs fw-bold text-body">Inactive (Nonaktif)</span>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Akun ditangguhkan sementara. Pengguna tidak dapat login ke aplikasi.</p>
                    </div>
                </label>

                <!-- Status: Banned -->
                <label class="d-flex align-items-start gap-3 p-3 rounded-3 border-secondary-subtle cursor-pointer has-checked:border-rose-500 has-checked:bg-rose-50/40">
                    <input type="radio" name="status" value="banned" id="status-radio-banned" class="mt-1 text-danger">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="w-2 h-2 rounded-pill bg-danger text-white"></span>
                            <span class="fs-xs fw-bold text-body">Banned (Diblokir)</span>
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Akses pengguna diblokir permanen dan ditolak saat mencoba login.</p>
                    </div>
                </label>

            </div>

            <!-- Modal Footer / Actions -->
            <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle mt-3">
                <button type="button" onclick="closeQuickStatusModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-check fs-xs"></i>
                    <span>Terapkan Status</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL DELETE USER -->
<!-- ========================================================================= -->
<div id="delete-user-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div id="delete-user-panel" class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border-secondary-subtle">
        
        <div class="d-flex align-items-center gap-3 text-danger mb-3">
            <div class="w-10 h-10 rounded-3 surface-soft-rose d-flex align-items-center justify-content-center flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation fs-5"></i>
            </div>
            <div>
                <h3 class="fs-6 fw-bold text-body">Konfirmasi Hapus Pengguna</h3>
                <p class="fs-xs text-body-secondary">Tindakan ini akan menghapus data dari database.</p>
            </div>
        </div>

        <p class="fs-sm text-body-secondary mb-3">
            Apakah Anda yakin ingin menghapus akun pengguna <strong id="delete-modal-user-name" class="fw-semibold text-body">-</strong> secara permanen?
        </p>

        <form id="delete-user-form" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="d-flex align-items-center justify-content-end gap-3">
                <button type="button" onclick="closeDeleteUserModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-trash-can fs-xs"></i>
                    <span>Ya, Hapus Permanen</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT REALTIME USER TABLE ENGINE -->
<!-- ========================================================================= -->
<script>
    const userTableEngine = {
        rawUsers: @json($usersList ?? []),
        availableRoles: @json($availableRoles ?? []),
        authUserId: {{ auth()->id() ?? 0 }},
        
        filtered: [],
        searchQuery: '',
        selectedRole: 'all',
        selectedStatus: '',
        pageSize: 10,
        currentPage: 1,
        sortColumn: 'id',
        sortDirection: 'desc',

        // Helper icons and styles for role levels
        roleMeta: {
            'super-admin': { icon: 'fa-crown', label: 'Super Admin', badgeClass: 'border surface-soft-indigo text-indigo border-primary-subtle' },
            'superadmin': { icon: 'fa-crown', label: 'Super Admin', badgeClass: 'border surface-soft-indigo text-indigo border-primary-subtle' },
            'admin': { icon: 'fa-shield-halved', label: 'Admin', badgeClass: 'border surface-soft-indigo text-indigo border-primary-subtle' },
            'manager': { icon: 'fa-user-tie', label: 'Manager', badgeClass: 'border surface-soft-cyan text-primary border-info-subtle' },
            'staff': { icon: 'fa-id-badge', label: 'Staff', badgeClass: 'border surface-soft-emerald text-success border-success-subtle' },
            'customer': { icon: 'fa-building', label: 'Customer', badgeClass: 'border surface-soft-amber text-warning border-warning-subtle' },
            'operator': { icon: 'fa-user-gear', label: 'Operator', badgeClass: 'border surface-soft-cyan text-info border-info-subtle' },
            'finance': { icon: 'fa-file-invoice-dollar', label: 'Finance', badgeClass: 'border surface-soft-emerald text-success border-success-subtle' }
        },

        getRoleInfo(roleName) {
            const normalized = (roleName || '').toLowerCase().trim();
            if (this.roleMeta[normalized]) {
                return this.roleMeta[normalized];
            }
            // Dynamic fallback for any newly added role / level
            const formattedLabel = normalized
                .replace(/[-_]/g, ' ')
                .replace(/\b\w/g, l => l.toUpperCase()) || 'User';
            return {
                icon: 'fa-user',
                label: formattedLabel,
                badgeClass: 'border bg-body-tertiary text-body-secondary border-secondary-subtle'
            };
        },

        init() {
            this.renderRoleTabs();
            this.applyFiltersAndSort();
            this.render();
        },

        // Render dynamic role navtabs:
        // Automatically aggregates all user levels that exist and have users (count > 0).
        // If a role has 0 users, it is excluded/hidden as requested.
        renderRoleTabs() {
            const container = document.getElementById('user-role-navtabs');
            if (!container) return;

            // Compute counts per role
            const roleCounts = {};
            this.rawUsers.forEach(u => {
                const r = (u.role || 'customer').toLowerCase().trim();
                roleCounts[r] = (roleCounts[r] || 0) + 1;
            });

            // Gather all active roles with count > 0
            const activeRoleKeys = Object.keys(roleCounts).filter(r => roleCounts[r] > 0);

            // Sort active roles cleanly: super-admin first, then admin, then others alphabetically
            const roleOrder = ['super-admin', 'superadmin', 'admin', 'manager', 'staff', 'customer'];
            activeRoleKeys.sort((a, b) => {
                const idxA = roleOrder.indexOf(a);
                const idxB = roleOrder.indexOf(b);
                if (idxA !== -1 && idxB !== -1) return idxA - idxB;
                if (idxA !== -1) return -1;
                if (idxB !== -1) return 1;
                return a.localeCompare(b);
            });

            let tabsHtml = '';

            // 1. Tab "Semua Pengguna"
            const isAllActive = (this.selectedRole === 'all');
            const totalCount = this.rawUsers.length;
            
            tabsHtml += `
                <button type="button" 
                        onclick="userTableEngine.selectRole('all')" 
                        class="pb-3 px-2 px-sm-3 border-b-2 ${isAllActive ? 'border-primary-subtle fw-bold text-indigo' : 'border-transparent fw-medium text-body-secondary'} fs-xs d-flex align-items-center gap-2 cursor-pointer flex-shrink-0">
                    <i class="fa-solid fa-users fs-xs"></i>
                    <span>Semua</span>
                    <span class="px-2 py-1 fs-xs rounded-pill font-monospace fw-bold ${isAllActive ? 'surface-soft-indigo text-indigo' : 'bg-body-tertiary text-body-secondary'}">
                        ${totalCount}
                    </span>
                </button>
            `;

            // 2. Dynamic Tabs for each active User Level / Role
            activeRoleKeys.forEach(roleKey => {
                const info = this.getRoleInfo(roleKey);
                const count = roleCounts[roleKey] || 0;
                const isActive = (this.selectedRole === roleKey);

                tabsHtml += `
                    <button type="button" 
                            onclick="userTableEngine.selectRole('${roleKey}')" 
                            class="pb-3 px-2 px-sm-3 border-b-2 ${isActive ? 'border-primary-subtle fw-bold text-indigo' : 'border-transparent fw-medium text-body-secondary'} fs-xs d-flex align-items-center gap-2 cursor-pointer flex-shrink-0"
                            title="Filter level: ${info.label}">
                        <i class="fa-solid ${info.icon} fs-xs"></i>
                        <span>${info.label}</span>
                        <span class="px-2 py-1 fs-xs rounded-pill font-monospace fw-bold ${isActive ? 'surface-soft-indigo text-indigo' : 'bg-body-tertiary text-body-secondary'}">
                            ${count}
                        </span>
                    </button>
                `;
            });

            container.innerHTML = tabsHtml;
        },

        selectRole(roleKey) {
            this.selectedRole = roleKey;
            this.currentPage = 1;
            this.renderRoleTabs();
            this.applyFiltersAndSort();
            this.render();
        },

        onSearchInput(val) {
            this.searchQuery = (val || '').trim().toLowerCase();
            const clearBtn = document.getElementById('user-search-clear');
            if (clearBtn) {
                if (this.searchQuery.length > 0) {
                    clearBtn.classList.remove('d-none');
                } else {
                    clearBtn.classList.add('d-none');
                }
            }
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        clearSearch() {
            const input = document.getElementById('user-search-input');
            if (input) input.value = '';
            this.searchQuery = '';
            document.getElementById('user-search-clear')?.classList.add('d-none');
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
        },

        onFilterChange() {
            const statusSelect = document.getElementById('user-filter-status');
            this.selectedStatus = statusSelect ? statusSelect.value.trim().toLowerCase() : '';
            this.currentPage = 1;
            this.applyFiltersAndSort();
            this.render();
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

        toggleSort(colName) {
            if (this.sortColumn === colName) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = colName;
                this.sortDirection = 'asc';
            }
            this.applyFiltersAndSort();
            this.render();
        },

        resetAllFilters() {
            this.searchQuery = '';
            this.selectedRole = 'all';
            this.selectedStatus = '';
            this.currentPage = 1;

            const searchInput = document.getElementById('user-search-input');
            if (searchInput) searchInput.value = '';
            document.getElementById('user-search-clear')?.classList.add('d-none');

            const statusSelect = document.getElementById('user-filter-status');
            if (statusSelect) statusSelect.value = '';

            this.renderRoleTabs();
            this.applyFiltersAndSort();
            this.render();
        },

        applyFiltersAndSort() {
            const q = this.searchQuery;
            const role = this.selectedRole;
            const status = this.selectedStatus;

            this.filtered = this.rawUsers.filter(item => {
                // 1. Role Filter via Navtabs
                if (role !== 'all') {
                    const itemRole = (item.role || '').toLowerCase();
                    const itemRoles = (item.roles || []).map(r => r.toLowerCase());
                    if (itemRole !== role && !itemRoles.includes(role)) {
                        return false;
                    }
                }

                // 2. Status Dropdown Filter
                if (status) {
                    const itemStatus = (item.status || '').toLowerCase();
                    if (itemStatus !== status) {
                        return false;
                    }
                }

                // 3. Search Query Filter
                if (q) {
                    const name = (item.name || '').toLowerCase();
                    const email = (item.email || '').toLowerCase();
                    const roleName = (item.role || '').toLowerCase();
                    const customerName = (item.customer_name || '').toLowerCase();
                    const createdAt = (item.created_at || '').toLowerCase();
                    const itemStatus = (item.status || '').toLowerCase();

                    if (!name.includes(q) &&
                        !email.includes(q) &&
                        !roleName.includes(q) &&
                        !customerName.includes(q) &&
                        !createdAt.includes(q) &&
                        !itemStatus.includes(q)) {
                        return false;
                    }
                }

                return true;
            });

            // Sorting logic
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

        render() {
            this.renderTable();
            this.renderInfoAndPagination();
            this.renderSortIcons();
        },

        renderTable() {
            const tbody = document.getElementById('user-table-body');
            if (!tbody) return;

            const total = this.filtered.length;
            if (total === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-3 text-center text-body-secondary">
                            <div class="d-flex flex-column align-items-center justify-content-center max-w-sm mx-auto">
                                <div class="w-14 h-14 rounded-4 surface-soft-indigo border-primary-subtle d-flex align-items-center justify-content-center text-indigo mb-3 shadow-sm">
                                    <i class="fa-solid fa-user-xmark fs-3"></i>
                                </div>
                                <h3 class="fs-6 fw-bold text-body">Tidak ada data pengguna</h3>
                                <p class="fs-xs text-body-secondary mt-1">Tidak ditemukan pengguna yang sesuai dengan kata kunci pencarian atau filter yang dipilih.</p>
                                <div class="mt-3 d-flex gap-2">
                                    <button type="button" onclick="userTableEngine.resetAllFilters()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border-secondary-subtle rounded-3 cursor-pointer">
                                        Reset Filter
                                    </button>
                                    <button type="button" onclick="openCreateUserModal()" class="px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                                        + Tambah Pengguna
                                    </button>
                                </div>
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
            currentSlice.forEach((user) => {
                const isCurrentUser = (this.authUserId == user.id);
                const roleInfo = this.getRoleInfo(user.role);
                const status = (user.status || 'active').toLowerCase();

                // Status Badge & Trigger
                let statusHtml = '';
                if (status === 'active') {
                    statusHtml = `
                        <button type="button" 
                                onclick="openQuickStatusModal('${user.id}', '${this.escapeJsStr(user.name)}', 'active')"
                                class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-emerald text-success border-success-subtle cursor-pointer"
                                title="Klik untuk ubah status">
                            <span class="h-2 w-2 rounded-pill bg-success text-white animate-pulse"></span>
                            <span>Active</span>
                            <i class="fa-solid fa-chevron-down fs-2xs ms-1 opacity-60"></i>
                        </button>
                    `;
                } else if (status === 'banned') {
                    statusHtml = `
                        <button type="button" 
                                onclick="openQuickStatusModal('${user.id}', '${this.escapeJsStr(user.name)}', 'banned')"
                                class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-rose text-danger border-danger-subtle cursor-pointer"
                                title="Klik untuk ubah status">
                            <i class="fa-solid fa-ban fs-2xs"></i>
                            <span>Banned</span>
                            <i class="fa-solid fa-chevron-down fs-2xs ms-1 opacity-60"></i>
                        </button>
                    `;
                } else {
                    const labelCap = status.charAt(0).toUpperCase() + status.slice(1);
                    statusHtml = `
                        <button type="button" 
                                onclick="openQuickStatusModal('${user.id}', '${this.escapeJsStr(user.name)}', '${status}')"
                                class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-amber text-warning border-warning-subtle cursor-pointer"
                                title="Klik untuk ubah status">
                            <span class="h-2 w-2 rounded-pill btn-amber"></span>
                            <span>${labelCap}</span>
                            <i class="fa-solid fa-chevron-down fs-2xs ms-1 opacity-60"></i>
                        </button>
                    `;
                }

                // Customer Column
                let customerHtml = '';
                if (user.customer_name) {
                    const custDetailUrl = user.customer_id ? `/super/customer/${user.customer_id}` : '#';
                    customerHtml = `
                        <a href="${custDetailUrl}" class="d-inline-flex align-items-center gap-2 text-indigo fw-medium">
                            <i class="fa-regular fa-building fs-2xs"></i>
                            <span>${this.escapeHtml(user.customer_name)}</span>
                        </a>
                    `;
                } else {
                    customerHtml = `<span class="text-body-secondary fst-italic">Internal Staff</span>`;
                }

                // Status Dot Color on Avatar
                let avatarDotColor = 'bg-success text-white';
                if (status === 'banned') avatarDotColor = 'bg-danger text-white';
                else if (status === 'inactive') avatarDotColor = 'btn-amber';

                // Delete Button (disabled for logged-in user)
                let deleteActionHtml = '';
                if (!isCurrentUser) {
                    deleteActionHtml = `
                        <button type="button" 
                                onclick="openDeleteUserModal('${user.id}', '${this.escapeJsStr(user.name)}')"
                                class="p-2 text-body-secondary rounded-3 cursor-pointer" 
                                title="Hapus Pengguna">
                            <i class="fa-regular fa-trash-can fs-sm"></i>
                        </button>
                    `;
                } else {
                    deleteActionHtml = `
                        <span class="p-2 text-light disabled" title="Anda tidak dapat menghapus akun Anda sendiri">
                            <i class="fa-regular fa-trash-can fs-sm"></i>
                        </span>
                    `;
                }

                html += `
                    <tr class="group">
                        
                        <!-- User Column (Avatar, Name, Email) -->
                        <td class="text-nowrap py-3 ps-3 pe-3 fs-sm">
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative flex-shrink-0">
                                    <img class="h-10 w-10 rounded-pill object-cover bg-body-tertiary" 
                                         src="${user.avatar || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(user.name || 'User') + '&background=6366f1&color=fff&bold=true'}" 
                                         alt="${this.escapeHtml(user.name || 'User')}"
                                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(user.name || 'User')}&background=6366f1&color=fff&bold=true';">
                                    <span class="position-absolute bottom-0 end-0 d-block h-2.5 w-2.5 rounded-pill ${avatarDotColor}"></span>
                                </div>
                                <div>
                                    <div class="fw-semibold text-body fs-sm d-flex align-items-center gap-2">
                                        <span>${this.escapeHtml(user.name || 'Pengguna')}</span>
                                        ${isCurrentUser ? '<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo">Anda</span>' : ''}
                                    </div>
                                    <div class="fs-xs text-body-secondary fw-normal mt-1 d-flex align-items-center gap-1">
                                        <i class="fa-regular fa-envelope fs-2xs text-body-secondary"></i>
                                        <span>${this.escapeHtml(user.email || '-')}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Role Column -->
                        <td class="text-nowrap px-3 py-3 fs-sm">
                            <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold border ${roleInfo.badgeClass}">
                                <i class="fa-solid ${roleInfo.icon} fs-2xs"></i>
                                <span>${this.escapeHtml(roleInfo.label)}</span>
                            </span>
                        </td>

                        <!-- Status Column -->
                        <td class="text-nowrap px-3 py-3 fs-sm">
                            ${statusHtml}
                        </td>

                        <!-- Customer Terkait -->
                        <td class="text-nowrap px-3 py-3 fs-xs text-body-secondary">
                            ${customerHtml}
                        </td>

                        <!-- Terdaftar Column -->
                        <td class="text-nowrap px-3 py-3 fs-xs text-body-secondary">
                            <div class="fw-medium text-body-secondary">${this.escapeHtml(user.created_at || '-')}</div>
                            <div class="fs-2xs text-body-secondary mt-1">${this.escapeHtml(user.created_at_human || '-')}</div>
                        </td>

                        <!-- Actions Column -->
                        <td class="text-nowrap ps-3 pe-3 py-3 text-end fs-sm fw-medium">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                
                                <!-- Quick Status Change Button -->
                                <button type="button" 
                                        onclick="openQuickStatusModal('${user.id}', '${this.escapeJsStr(user.name)}', '${status}')"
                                        class="p-2 text-body-secondary rounded-3 cursor-pointer" 
                                        title="Ubah Status (Active/Inactive/Banned)">
                                    <i class="fa-solid fa-sliders fs-sm"></i>
                                </button>

                                <!-- Edit User Button (Dedicated Page) -->
                                <a href="/super/user/${user.id}/edit"
                                        class="p-2 text-body-secondary rounded-3 cursor-pointer d-inline-flex align-items-center justify-content-center" 
                                        title="Edit Profil & Hak Akses">
                                    <i class="fa-regular fa-pen-to-square fs-sm"></i>
                                </a>

                                <!-- Delete User Button -->
                                ${deleteActionHtml}

                            </div>
                        </td>

                    </tr>
                `;
            });

            tbody.innerHTML = html;
        },

        renderInfoAndPagination() {
            const total = this.filtered.length;
            const startEl = document.getElementById('user-info-start');
            const endEl = document.getElementById('user-info-end');
            const totalEl = document.getElementById('user-info-total');
            const filterLabelEl = document.getElementById('user-info-filtered-label');

            const startIndex = total === 0 ? 0 : (this.currentPage - 1) * this.pageSize + 1;
            const endIndex = Math.min(this.currentPage * this.pageSize, total);

            if (startEl) startEl.innerText = startIndex;
            if (endEl) endEl.innerText = endIndex;
            if (totalEl) totalEl.innerText = total;

            if (filterLabelEl) {
                if (this.rawUsers.length !== total) {
                    filterLabelEl.innerText = `(difilter dari ${this.rawUsers.length} total)`;
                } else {
                    filterLabelEl.innerText = '';
                }
            }

            const paginationEl = document.getElementById('user-pagination');
            if (!paginationEl) return;

            const totalPages = Math.ceil(total / this.pageSize) || 1;
            let buttonsHtml = '';

            // Previous Button
            const prevDisabled = this.currentPage <= 1;
            buttonsHtml += `
                <button type="button" 
                        onclick="userTableEngine.goToPage(${this.currentPage - 1})" 
                        ${prevDisabled ? 'disabled' : ''}
                        class="px-2 py-1 fs-xs fw-semibold rounded-3 border-secondary-subtle ${prevDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">
                    <i class="fa-solid fa-chevron-left fs-2xs"></i>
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
                    <button type="button" onclick="userTableEngine.goToPage(1)" class="px-2 py-1 fs-xs fw-medium rounded-3 border-secondary-subtle text-body-secondary bg-body cursor-pointer">1</button>
                `;
                if (startPage > 2) {
                    buttonsHtml += `<span class="px-1 text-body-secondary fs-xs">...</span>`;
                }
            }

            for (let p = startPage; p <= endPage; p++) {
                const isActive = p === this.currentPage;
                if (isActive) {
                    buttonsHtml += `
                        <button type="button" class="px-2 py-1 fs-xs fw-bold rounded-3 border-primary-subtle text-white btn-indigo cursor-default shadow-sm">
                            ${p}
                        </button>
                    `;
                } else {
                    buttonsHtml += `
                        <button type="button" onclick="userTableEngine.goToPage(${p})" class="px-2 py-1 fs-xs fw-medium rounded-3 border-secondary-subtle text-body-secondary bg-body cursor-pointer">
                            ${p}
                        </button>
                    `;
                }
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    buttonsHtml += `<span class="px-1 text-body-secondary fs-xs">...</span>`;
                }
                buttonsHtml += `
                    <button type="button" onclick="userTableEngine.goToPage(${totalPages})" class="px-2 py-1 fs-xs fw-medium rounded-3 border-secondary-subtle text-body-secondary bg-body cursor-pointer">${totalPages}</button>
                `;
            }

            // Next Button
            const nextDisabled = this.currentPage >= totalPages;
            buttonsHtml += `
                <button type="button" 
                        onclick="userTableEngine.goToPage(${this.currentPage + 1})" 
                        ${nextDisabled ? 'disabled' : ''}
                        class="px-2 py-1 fs-xs fw-semibold rounded-3 border-secondary-subtle ${nextDisabled ? 'text-light bg-body-tertiary disabled' : 'text-body-secondary bg-body cursor-pointer'}">
                    <i class="fa-solid fa-chevron-right fs-2xs"></i>
                </button>
            `;

            paginationEl.innerHTML = buttonsHtml;
        },

        renderSortIcons() {
            document.querySelectorAll('.user-sort-icon').forEach(icon => {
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
        },

        escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },

        escapeJsStr(str) {
            if (!str) return '';
            return String(str)
                .replace(/\\/g, '\\\\')
                .replace(/'/g, "\\'")
                .replace(/"/g, '\\"');
        }
    };

    // Toggle Password Visibility
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }

    // Modal Helper
    function showModal(modalId, panelId) {
        const modal = document.getElementById(modalId);
        const panel = document.getElementById(panelId);
        if (!modal || !panel) return;
        modal.classList.remove('d-none');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('scale-95');
            panel.classList.add('scale-100');
        }, 10);
    }

    function hideModal(modalId, panelId) {
        const modal = document.getElementById(modalId);
        const panel = document.getElementById(panelId);
        if (!modal || !panel) return;
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('d-none');
        }, 200);
    }

    // Create Modal
    function openCreateUserModal() {
        showModal('create-user-modal', 'create-user-panel');
    }
    function closeCreateUserModal() {
        hideModal('create-user-modal', 'create-user-panel');
    }

    // Edit Modal by User ID (Safe from quote issues)
    function openEditUserModalById(id) {
        const user = userTableEngine.rawUsers.find(u => String(u.id) === String(id));
        if (!user) return;
        openEditUserModal(user);
    }

    function openEditUserModal(user) {
        if (!user) return;
        const form = document.getElementById('edit-user-form');
        const nameInput = document.getElementById('edit_name');
        const emailInput = document.getElementById('edit_email');
        const roleSelect = document.getElementById('edit_role');
        const statusSelect = document.getElementById('edit_status');
        const passInput = document.getElementById('edit_password');

        if (form) form.action = '/super/user/' + user.id;
        if (nameInput) nameInput.value = user.name || '';
        if (emailInput) emailInput.value = user.email || '';
        if (roleSelect) {
            const role = (user.role || '').toLowerCase();
            roleSelect.value = user.role || 'customer';
            for (let opt of roleSelect.options) {
                if (opt.value.toLowerCase() === role) {
                    opt.selected = true;
                    break;
                }
            }
        }
        if (statusSelect) {
            statusSelect.value = (user.status || 'active').toLowerCase();
        }
        if (passInput) passInput.value = '';

        showModal('edit-user-modal', 'edit-user-panel');
    }
    function closeEditUserModal() {
        hideModal('edit-user-modal', 'edit-user-panel');
    }

    // Quick Status Modal
    function openQuickStatusModal(id, name, currentStatus) {
        const nameEl = document.getElementById('status-modal-user-name');
        const form = document.getElementById('status-user-form');
        if (nameEl) nameEl.innerText = name;
        if (form) form.action = '/super/user/' + id + '/status';

        const status = (currentStatus || 'active').toLowerCase();
        const radio = document.getElementById('status-radio-' + status);
        if (radio) {
            radio.checked = true;
        } else {
            const activeRadio = document.getElementById('status-radio-active');
            if (activeRadio) activeRadio.checked = true;
        }

        showModal('status-user-modal', 'status-user-panel');
    }
    function closeQuickStatusModal() {
        hideModal('status-user-modal', 'status-user-panel');
    }

    // Delete Modal
    function openDeleteUserModal(id, name) {
        const nameEl = document.getElementById('delete-modal-user-name');
        const form = document.getElementById('delete-user-form');
        if (nameEl) nameEl.innerText = name;
        if (form) form.action = '/super/user/' + id;

        showModal('delete-user-modal', 'delete-user-panel');
    }
    function closeDeleteUserModal() {
        hideModal('delete-user-modal', 'delete-user-panel');
    }

    // Add Customer User Modal (like Team Washing)
    function openAddCustomerUserModal() {
        showModal('add-customer-user-modal', 'add-customer-user-panel');
    }
    function closeAddCustomerUserModal() {
        hideModal('add-customer-user-modal', 'add-customer-user-panel');
    }
    function toggleCustomerUserMode(mode) {
        const existingBox = document.getElementById('cust-mode-existing-fields');
        const newBox = document.getElementById('cust-mode-new-fields');
        const existingSel = document.getElementById('cust_user_existing_id');
        const newName = document.getElementById('cust_new_name');
        const newEmail = document.getElementById('cust_new_email');
        if (mode === 'new') {
            existingBox?.classList.add('d-none');
            newBox?.classList.remove('d-none');
            if (existingSel) existingSel.required = false;
            if (newName) newName.required = true;
            if (newEmail) newEmail.required = true;
        } else {
            existingBox?.classList.remove('d-none');
            newBox?.classList.add('d-none');
            if (existingSel) existingSel.required = true;
            if (newName) newName.required = false;
            if (newEmail) newEmail.required = false;
        }
    }
    function onCustomerOptionChange(selectEl) {
        const opt = selectEl?.options?.[selectEl.selectedIndex];
        if (!opt) return;
        const nameEl = document.getElementById('cust_new_name');
        const emailEl = document.getElementById('cust_new_email');
        if (nameEl && !nameEl.value) nameEl.value = opt.getAttribute('data-name') || '';
        if (emailEl && !emailEl.value) emailEl.value = opt.getAttribute('data-email') || '';
    }

    // Backdrop click handlers
    ['create-user-modal', 'add-customer-user-modal', 'edit-user-modal', 'status-user-modal', 'delete-user-modal'].forEach(id => {
        document.getElementById(id)?.addEventListener('click', function(e) {
            if (e.target === this) {
                if (id === 'create-user-modal') closeCreateUserModal();
                if (id === 'add-customer-user-modal') closeAddCustomerUserModal();
                if (id === 'edit-user-modal') closeEditUserModal();
                if (id === 'status-user-modal') closeQuickStatusModal();
                if (id === 'delete-user-modal') closeDeleteUserModal();
            }
        });
    });

    // Escape key handler
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateUserModal();
            closeAddCustomerUserModal();
            closeEditUserModal();
            closeQuickStatusModal();
            closeDeleteUserModal();
        }
    });

    // Initialize Engine on DOM Ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            userTableEngine.init();
        });
    } else {
        userTableEngine.init();
    }
</script>
@endsection