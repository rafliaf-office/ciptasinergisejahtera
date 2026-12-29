@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary">
                <a href="{{ route('super.customer') }}" class="">Master Customer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-primary">{{ $customer['customer_code'] }}</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <span>{{ $customer['name'] }}</span>
                <span class="px-2 py-1 rounded-pill fs-xs fw-bold {{ ($customer['status'] ?? 'Aktif') === 'Aktif' ? 'surface-soft-emerald text-success border border-success-subtle' : 'bg-body-tertiary text-body-secondary border border-secondary-subtle' }}">
                    {{ $customer['status'] ?? 'Aktif' }}
                </span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('super.customer') }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrow-left text-body-secondary"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('super.customer_edit', encrypt_id($customer['id'])) }}" class="px-3 py-2 rounded-3 btn-amber text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Customer</span>
            </a>
            <a href="{{ route('super.customer_create') }}" class="px-3 py-2 rounded-3 bg-primary text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow shadow-blue-500/20">
                <i class="fa-solid fa-plus"></i>
                <span>Customer Baru</span>
            </a>
        </div>
    </div>

    <!-- Alert Success / Error -->
    <!-- Profile Header Hero Banner -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden">
        <div class="position-absolute end-0 top-0 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>
        <div class="position-absolute right-1/3 bottom-0 w-64 h-64 btn-indigo rounded-pill blur-2xl pe-none"></div>

        <div class="position-relative z-10 d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="d-flex align-items-start align-items-sm-center gap-3">
                <div class="w-20 h-20 w-24 h-24 rounded-4 bg-gradient-indigo p-1 shadow-lg flex-shrink-0">
                    <div class="w-100 h-100 app-modal-backdrop rounded-[14px] d-flex align-items-center justify-content-center fs-2 fw-bold text-transparent bg-clip-text">
                        {{ strtoupper(substr($customer['name'], 3, 2)) ?: 'CS' }}
                    </div>
                </div>
                <div class="bs-stack-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="px-2 py-1 rounded-2 bg-primary text-white text-primary border border-info-subtle fs-xs font-monospace fw-semibold">
                            <i class="fa-solid fa-id-badge me-1"></i>{{ $customer['customer_code'] }}
                        </span>
                        <span class="px-2 py-1 rounded-2 bg-body text-light border border-white/10 fs-xs">
                            <i class="fa-solid fa-file-signature me-1 text-warning"></i>{{ $customer['contract_number'] ?? 'CTR-REG-2026' }}
                        </span>
                    </div>
                    <h2 class="fs-2 fw-bold text-white">{{ $customer['name'] }}</h2>
                    <p class="text-light fs-sm d-flex flex-wrap align-items-center gap-x-4 gap-y-1">
                        <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-user-tie text-primary"></i> PIC: {{ $customer['pic_name'] ?? '-' }}</span>
                        <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-location-dot text-danger"></i> {{ $customer['city'] ?? 'Jakarta' }}</span>
                        <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-envelope text-success"></i> {{ $customer['email'] ?? '-' }}</span>
                        <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-phone text-warning"></i> {{ $customer['phone'] ?? '-' }}</span>
                    </p>
                </div>
            </div>

            <!-- Stats Badge Group -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 bg-body backdrop-blur-md p-3 rounded-3 border border-white/10">
                <div class="text-center px-3 py-2">
                    <div class="fs-3 fw-bold text-primary">{{ $stats['total_containers'] ?? 0 }}</div>
                    <div class="fs-2xs text-body-secondary text-uppercase fw-semibold">Total Kontainer</div>
                </div>
                <div class="text-center px-3 py-2 border-start border-white/10">
                    <div class="fs-3 fw-bold text-success">{{ $stats['total_vessels'] ?? 0 }}</div>
                    <div class="fs-2xs text-body-secondary text-uppercase fw-semibold">Armada Kapal</div>
                </div>
                <div class="text-center px-3 py-2 border-start border-white/10">
                    <div class="fs-3 fw-bold text-info">{{ $stats['total_receiving'] ?? 0 }}</div>
                    <div class="fs-2xs text-body-secondary text-uppercase fw-semibold">Gate In</div>
                </div>
                <div class="text-center px-3 py-2 border-start border-white/10">
                    <div class="fs-3 fw-bold text-warning">{{ $stats['total_delivery'] ?? 0 }}</div>
                    <div class="fs-2xs text-body-secondary text-uppercase fw-semibold">Gate Out</div>
                </div>
            </div>
        </div>
    </div>

    <!-- DEDICATED SUB-PAGE DIRECT NAVIGATION LINKS (NO TABS) -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 border-bottom border-secondary-subtle">
        <a href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-primary text-white shadow shadow-blue-500/20">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Ringkasan Overview</span>
        </a>
        
        <a href="{{ route('super.customer_containers', encrypt_id($customer['id'])) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-boxes-stacked text-primary"></i>
            <span>Master Data Kontainer</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-bold">{{ $stats['total_containers'] ?? 0 }}</span>
        </a>

        <a href="{{ route('super.customer_vessels', encrypt_id($customer['id'])) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-ship text-success"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-bold">{{ $stats['total_vessels'] ?? 0 }}</span>
        </a>

        <a href="{{ route('super.customer_categories', encrypt_id($customer['id'])) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-tags text-indigo"></i>
            <span>Kategori & Grade</span>
        </a>

        <a href="{{ route('super.customer_profile', encrypt_id($customer['id'])) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-file-contract text-warning"></i>
            <span>Profil & Dokumen Kontrak</span>
        </a>

        <a href="{{ route('super.customer_gate_history', encrypt_id($customer['id'])) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
            <span>Riwayat Gate In / Out</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-bold">{{ ($stats['total_receiving'] ?? 0) + ($stats['total_delivery'] ?? 0) }}</span>
        </a>

        <a href="{{ route('super.warehouse.items', ['customer_id' => encrypt_id($customer['id'])]) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-boxes-packing text-indigo"></i>
            <span>Barang Gudang</span>
        </a>

        <a href="{{ route('super.warehouse.leases', ['customer_id' => encrypt_id($customer['id'])]) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-file-signature text-success"></i>
            <span>Sewa Gudang</span>
        </a>
    </div>

    <!-- PORTAL ACCESS / LOGIN STATUS BANNER & MANAGEMENT -->
    <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
        @if(!empty($customer['has_login']) || !empty($customer['user_id']))
        <!-- Case 1: Customer ALREADY has Portal Login -->
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div class="d-flex align-items-start align-items-sm-center gap-3">
                <div class="w-12 h-12 rounded-3 surface-soft-emerald border border-success-subtle d-flex align-items-center justify-content-center text-success fs-4 flex-shrink-0">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <div class="bs-stack-1">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h3 class="fs-6 fw-bold text-body">Akses Login Portal Customer: Aktif</h3>
                        <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                            <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                            Terhubung (User ID #{{ $customer['user']['user_id'] ?? ($customer['user_id'] ?? '-') }})
                        </span>
                    </div>
                    <p class="fs-xs text-body-secondary d-flex flex-wrap align-items-center gap-x-4 gap-y-1">
                        <span><strong class="text-body-secondary">Email Login:</strong> <code class="font-monospace fw-bold text-primary">{{ $customer['user']['email'] ?? ($customer['email'] ?? '-') }}</code></span>
                        <span>•</span>
                        <span><strong class="text-body-secondary">Nama Akun:</strong> {{ $customer['user']['name'] ?? ($customer['name'] ?? '-') }}</span>
                        <span>•</span>
                        <span><strong class="text-body-secondary">Role:</strong> Customer Portal</span>
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" onclick="openResetPasswordModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer d-flex align-items-center gap-2">
                    <i class="fa-solid fa-key text-warning"></i>
                    <span>Reset Password</span>
                </button>
                <button type="button" onclick="openRevokeLoginModal()" class="px-3 py-2 fs-xs fw-semibold text-danger surface-soft-rose border border-danger-subtle rounded-3 cursor-pointer d-flex align-items-center gap-2">
                    <i class="fa-solid fa-user-slash"></i>
                    <span>Cabut Akses</span>
                </button>
            </div>
        </div>
        @else
        <!-- Case 2: Customer DOES NOT have Portal Login -->
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="w-12 h-12 rounded-3 surface-soft-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning fs-4 flex-shrink-0">
                    <i class="fa-solid fa-user-lock"></i>
                </div>
                <div class="bs-stack-1">
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fs-6 fw-bold text-body">Akses Login Portal: Belum Dibuat</h3>
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                            Tanpa Akses Portal
                        </span>
                    </div>
                    <p class="fs-xs text-body-secondary max-w-2xl lh-lg">
                        Customer ini belum memiliki akun login portal depo. Klik tombol di samping untuk membuatkan akun login agar customer dapat memantau kontainer, armada kapal, dan riwayat gate in/out secara mandiri.
                    </p>
                </div>
            </div>

            <button type="button" onclick="openCreateLoginModal()" class="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow shadow-indigo-500/20 cursor-pointer d-flex align-items-center justify-content-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-user-plus"></i>
                <span>Buat Akun Login Portal</span>
            </button>
        </div>
        @endif
    </div>

    <!-- MAIN OVERVIEW HUB CARDS -->
    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
        <!-- Card 1: Master Kontainer Dedicated Link Card -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group d-flex flex-column justify-content-between">
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="w-12 h-12 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <span class="px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-cyan text-primary">
                        {{ $stats['total_containers'] }} Unit Box
                    </span>
                </div>
                <div>
                    <h3 class="fs-5 fw-bold text-body">Master Data Kontainer Milik Customer</h3>
                    <p class="fs-sm text-body-secondary mt-1">
                        Kelola seluruh unit kontainer milik {{ $customer['name'] }} yang terdaftar di depo yard, termasuk status fisik, alokasi blok/row/tier, dan tonase.
                    </p>
                </div>
                <div class="bg-body-tertiary rounded-3 p-3 border border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span><i class="fa-solid fa-circle-check text-success me-1"></i> {{ $stats['active_containers'] }} Box Ready di Yard</span>
                    <span><i class="fa-solid fa-circle-xmark text-body-secondary me-1"></i> {{ $stats['total_containers'] - $stats['active_containers'] }} Box Gate Out</span>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle">
                <a href="{{ route('super.customer_containers', encrypt_id($customer['id'])) }}" class="w-100 py-2 px-3 rounded-3 bg-primary text-white fw-semibold fs-sm d-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <span>Buka Halaman Master Kontainer</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Master Kapal Dedicated Link Card -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group d-flex flex-column justify-content-between">
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="w-12 h-12 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-ship"></i>
                    </div>
                    <span class="px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success">
                        {{ $stats['total_vessels'] }} Kapal Armada
                    </span>
                </div>
                <div>
                    <h3 class="fs-5 fw-bold text-body">Master Data Kapal (Armada / Vessels)</h3>
                    <p class="fs-sm text-body-secondary mt-1">
                        Daftar armada kapal pengangkut milik {{ $customer['name'] }} lengkap dengan nomor IMO, Call Sign, bendera negara, kapasitas TEUs, dan rute sandar.
                    </p>
                </div>
                <div class="bg-body-tertiary rounded-3 p-3 border border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span><i class="fa-solid fa-anchor text-primary me-1"></i> {{ $stats['active_vessels'] }} Kapal Aktif Berlayar</span>
                    <span><i class="fa-solid fa-flag text-success me-1"></i> Bendera Indonesia & Internasional</span>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle">
                <a href="{{ route('super.customer_vessels', encrypt_id($customer['id'])) }}" class="w-100 py-2 px-3 rounded-3 bg-success text-white fw-semibold fs-sm d-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <span>Buka Halaman Master Kapal</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Card 3: Profil & Legalitas Dedicated Link Card -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group d-flex flex-column justify-content-between">
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="w-12 h-12 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <span class="px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-amber text-warning">
                        {{ $customer['contract_number'] ?? 'Kontrak Aktif' }}
                    </span>
                </div>
                <div>
                    <h3 class="fs-5 fw-bold text-body">Profil & Dokumen Kontrak</h3>
                    <p class="fs-sm text-body-secondary mt-1">
                        Informasi lengkap entitas bisnis, kontak Person in Charge (PIC), legalitas operasional, alamat kantor cabang, dan klausul khusus kerja sama.
                    </p>
                </div>
                <div class="bg-body-tertiary rounded-3 p-3 border border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span><i class="fa-solid fa-user-check text-warning me-1"></i> PIC: {{ $customer['pic_name'] ?? '-' }}</span>
                    <span><i class="fa-solid fa-envelope text-primary me-1"></i> {{ $customer['email'] ?? '-' }}</span>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle">
                <a href="{{ route('super.customer_profile', encrypt_id($customer['id'])) }}" class="w-100 py-2 px-3 rounded-3 btn-amber text-white fw-semibold fs-sm d-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <span>Buka Halaman Profil & Kontrak</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Card 4: Riwayat Gate In / Out Dedicated Link Card -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group d-flex flex-column justify-content-between">
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <span class="px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo">
                        {{ ($stats['total_receiving'] ?? 0) + ($stats['total_delivery'] ?? 0) }} Transaksi Gate
                    </span>
                </div>
                <div>
                    <h3 class="fs-5 fw-bold text-body">Riwayat Transaksi Gate In & Out</h3>
                    <p class="fs-sm text-body-secondary mt-1">
                        Log penerimaan (*Receiving / Gate In*) dan pengeluaran (*Delivery / Gate Out*) peti kemas milik {{ $customer['name'] }} di pintu gerbang depo.
                    </p>
                </div>
                <div class="bg-body-tertiary rounded-3 p-3 border border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                    <span><i class="fa-solid fa-arrow-down-left text-info me-1"></i> Inbound: {{ $stats['total_receiving'] }}</span>
                    <span><i class="fa-solid fa-arrow-up-right text-warning me-1"></i> Outbound: {{ $stats['total_delivery'] }}</span>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle">
                <a href="{{ route('super.customer_gate_history', encrypt_id($customer['id'])) }}" class="w-100 py-2 px-3 rounded-3 btn-indigo text-white fw-semibold fs-sm d-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <span>Buka Halaman Riwayat Gate</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: BUAT AKUN LOGIN PORTAL CUSTOMER -->
<!-- ========================================================================= -->
<div id="modalCreateLogin" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-lg w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in">
        <!-- Modal Header -->
        <div class="px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo fs-5">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Buat Akun Login Portal</h3>
                    <p class="fs-xs text-indigo-200/80 mt-1">{{ $customer['name'] }}</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateLoginModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="{{ route('super.customer_create_login', encrypt_id($customer['id'])) }}" method="POST" class="p-3 bs-stack-4">
            @csrf
            
            <div class="p-3 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs text-indigo d-flex align-items-start gap-2">
                <i class="fa-solid fa-circle-info text-indigo mt-1"></i>
                <span>Akun ini akan memiliki role <strong>customer</strong> dan otomatis ditautkan ke profil perusahaan <strong>{{ $customer['name'] }}</strong>.</span>
            </div>

            <!-- Nama User -->
            <div>
                <label for="modal_user_name" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                    Nama Akun Pengguna <span class="text-danger">*</span>
                </label>
                <div class="position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-user fs-sm"></i>
                    </div>
                    <input type="text" id="modal_user_name" name="name" value="{{ old('name', $customer['pic_name'] ?? $customer['name']) }}" required
                        class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-slate-400 text-body">
                </div>
            </div>

            <!-- Email Login -->
            <div>
                <label for="modal_user_email" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                    Email untuk Login <span class="text-danger">*</span>
                </label>
                <div class="position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-envelope fs-sm"></i>
                    </div>
                    <input type="email" id="modal_user_email" name="email" value="{{ old('email', $customer['email'] ?? '') }}" required
                        class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-slate-400 text-body">
                </div>
                <p class="fs-2xs text-body-secondary mt-1">Email ini akan digunakan customer untuk masuk ke portal sistem.</p>
            </div>

            <!-- Password -->
            <div>
                <label for="modal_user_password" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                    Password Akses <span class="text-danger">*</span>
                </label>
                <div class="position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-lock fs-sm"></i>
                    </div>
                    <input type="password" id="modal_user_password" name="password" value="123456" required
                        class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-slate-400 text-body">
                    <button type="button" onclick="togglePasswordVisibility('modal_user_password', this)" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                        <i class="fa-solid fa-eye fs-sm"></i>
                    </button>
                </div>
                <p class="fs-2xs text-body-secondary mt-1">Password default: <code>123456</code> (dapat diubah sebelum disimpan).</p>
            </div>

            <!-- Status Akun -->
            <div>
                <label for="modal_user_status" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                    Status Akun Login
                </label>
                <select id="modal_user_status" name="status"
                    class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 text-body">
                    <option value="active" selected>Active (Langsung Dapat Login)</option>
                    <option value="verify">Verify (Menunggu Verifikasi Email)</option>
                    <option value="banned">Banned / Nonaktif</option>
                </select>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3">
                <button type="button" onclick="closeCreateLoginModal()" class="px-3 py-2 fs-sm fw-medium text-body-secondary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow cursor-pointer">
                    <i class="fa-solid fa-check"></i>
                    <span>Buat Akun & Aktifkan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: RESET PASSWORD AKUN PORTAL -->
<!-- ========================================================================= -->
<div id="modalResetPassword" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-md w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in">
        <div class="px-3 py-3 bg-dark text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-amber border border-warning-subtle d-flex align-items-center justify-content-center text-warning fs-5">
                    <i class="fa-solid fa-key"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-white">Reset Password Portal</h3>
                    <p class="fs-xs text-light mt-1">{{ $customer['user']['email'] ?? ($customer['email'] ?? '') }}</p>
                </div>
            </div>
            <button type="button" onclick="closeResetPasswordModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('super.customer_reset_password', encrypt_id($customer['id'])) }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div>
                <label for="new_password" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                    Password Baru <span class="text-danger">*</span>
                </label>
                <div class="position-relative">
                    <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                        <i class="fa-solid fa-lock fs-sm"></i>
                    </div>
                    <input type="password" id="new_password" name="new_password" placeholder="Minimal 4 karakter" required
                        class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-slate-400 text-body">
                    <button type="button" onclick="togglePasswordVisibility('new_password', this)" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer">
                        <i class="fa-solid fa-eye fs-sm"></i>
                    </button>
                </div>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3">
                <button type="button" onclick="closeResetPasswordModal()" class="px-3 py-2 fs-sm fw-medium text-body-secondary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-sm fw-bold btn-amber text-white rounded-3 shadow cursor-pointer">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: CABUT AKSES LOGIN PORTAL -->
<!-- ========================================================================= -->
<div id="modalRevokeLogin" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-md w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in">
        <div class="p-3 text-center bs-stack-3">
            <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto">
                <i class="fa-solid fa-user-slash"></i>
            </div>
            <div>
                <h3 class="fs-5 fw-bold text-body">Cabut Akses Login Portal?</h3>
                <p class="fs-xs text-body-secondary mt-1 lh-lg">
                    Customer <strong>{{ $customer['name'] }}</strong> tidak akan dapat login lagi ke portal customer. Data profil, master kontainer, dan armada kapal tetap tersimpan di sistem.
                </p>
            </div>
            
            <form action="{{ route('super.customer_revoke_login', encrypt_id($customer['id'])) }}" method="POST" class="pt-2 d-flex align-items-center justify-content-center gap-3">
                @csrf
                <button type="button" onclick="closeRevokeLoginModal()" class="px-3 py-2 fs-sm fw-medium text-body-secondary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-sm fw-bold text-white bg-danger rounded-3 shadow cursor-pointer">
                    Ya, Cabut Akses
                </button>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT MODAL HANDLERS -->
<script>
    function openCreateLoginModal() {
        const m = document.getElementById('modalCreateLogin');
        m.classList.remove('d-none');
        m.classList.add('flex');
    }
    function closeCreateLoginModal() {
        const m = document.getElementById('modalCreateLogin');
        m.classList.add('d-none');
        m.classList.remove('flex');
    }

    function openResetPasswordModal() {
        const m = document.getElementById('modalResetPassword');
        m.classList.remove('d-none');
        m.classList.add('flex');
    }
    function closeResetPasswordModal() {
        const m = document.getElementById('modalResetPassword');
        m.classList.add('d-none');
        m.classList.remove('flex');
    }

    function openRevokeLoginModal() {
        const m = document.getElementById('modalRevokeLogin');
        m.classList.remove('d-none');
        m.classList.add('flex');
    }
    function closeRevokeLoginModal() {
        const m = document.getElementById('modalRevokeLogin');
        m.classList.add('d-none');
        m.classList.remove('flex');
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Close modals when clicking backdrop
    window.addEventListener('click', function(e) {
        ['modalCreateLogin', 'modalResetPassword', 'modalRevokeLogin'].forEach(id => {
            const el = document.getElementById(id);
            if (el && e.target === el) {
                el.classList.add('d-none');
                el.classList.remove('flex');
            }
        });
    });
</script>
@endsection
