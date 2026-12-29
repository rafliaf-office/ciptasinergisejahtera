@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary">
                <a href="{{ route('super.customer') }}" class="">Master Customer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer_detail', $customer['id']) }}" class="">{{ $customer['name'] }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-warning">Profil & Dokumen Kontrak</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-file-contract text-warning"></i>
                <span>Profil & Dokumen Kontrak: {{ $customer['name'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrow-left text-body-secondary"></i>
                <span>Kembali</span>
            </button>
            <button type="button" data-href="{{ route('super.customer_edit', encrypt_id($customer['id'])) }}" class="px-3 py-2 rounded-3 btn-amber text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Profil & Kontrak</span>
            </button>
        </div>
    </div>

    <!-- Alert Success -->
    <!-- Profile Header Hero Mini Banner -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-14 h-14 rounded-3 bg-gradient-amber p-1 shadow flex-shrink-0">
                <div class="w-100 h-100 app-modal-backdrop rounded-[10px] d-flex align-items-center justify-content-center fs-4 fw-bold text-warning">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="px-2 py-1 rounded-2 bg-primary text-white text-primary fs-xs font-monospace fw-semibold">{{ $customer['customer_code'] }}</span>
                    <span class="px-2 py-1 rounded-2 bg-success text-white text-success fs-xs fw-semibold">{{ $customer['status'] ?? 'Aktif' }}</span>
                </div>
                <h2 class="fs-4 fw-bold text-white mt-1">{{ $customer['name'] }}</h2>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 bg-body backdrop-blur-md px-3 py-2 rounded-3 border border-white/10 fs-xs">
            <div class="text-center px-2">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Nomor MOU Depo</span>
                <span class="fs-sm font-monospace fw-bold text-warning">{{ $customer['contract_number'] ?? 'CTR-2026' }}</span>
            </div>
        </div>
    </div>

    <!-- DEDICATED SUB-PAGE DIRECT NAVIGATION LINKS (NO TABS) -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 border-bottom border-secondary-subtle">
        <button type="button" data-href="{{ route('super.customer_detail', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Ringkasan Overview</span>
        </button>
        
        <button type="button" data-href="{{ route('super.customer_containers', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-boxes-stacked text-primary"></i>
            <span>Master Data Kontainer</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-bold">{{ $stats['total_containers'] ?? 0 }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_vessels', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-ship text-success"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-bold">{{ $stats['total_vessels'] ?? 0 }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_categories', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-tags text-indigo"></i>
            <span>Kategori & Grade</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_profile', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap btn-amber text-white shadow shadow-amber-500/20">
            <i class="fa-solid fa-file-contract"></i>
            <span>Profil & Dokumen Kontrak</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_gate_history', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
            <span>Riwayat Gate In / Out</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-bold">{{ ($stats['total_receiving'] ?? 0) + ($stats['total_delivery'] ?? 0) }}</span>
        </button>
    </div>

    <!-- PROFILE & CONTRACT DETAIL CARDS -->
    <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
        <!-- Company Identity Card -->
        <div class="bs-lg-col-span-2 bs-stack-4">
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-4">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-building text-primary"></i>
                        <span>Entitas Legal & Kontak Operasional</span>
                    </h3>
                    <a href="{{ route('super.customer_edit', encrypt_id($customer['id'])) }}" class="fs-xs fw-semibold text-primary d-flex align-items-center gap-1">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-sm">
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Nama Perusahaan Resmi</span>
                        <span class="fw-bold text-body">{{ $customer['name'] }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Kode Customer Depo</span>
                        <span class="fw-bold font-monospace text-primary">{{ $customer['customer_code'] }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Person In Charge (PIC)</span>
                        <span class="fw-bold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-user-tie text-primary"></i>
                            {{ $customer['pic_name'] ?? '-' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Email Resmi</span>
                        <span class="fw-medium text-body-secondary d-flex align-items-center gap-2">
                            <i class="fa-solid fa-envelope text-success"></i>
                            {{ $customer['email'] ?? '-' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Telepon / Fax</span>
                        <span class="fw-medium text-body-secondary d-flex align-items-center gap-2">
                            <i class="fa-solid fa-phone text-warning"></i>
                            {{ $customer['phone'] ?? '-' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Kota Domisili</span>
                        <span class="fw-medium text-body-secondary d-flex align-items-center gap-2">
                            <i class="fa-solid fa-location-dot text-danger"></i>
                            {{ $customer['city'] ?? 'Jakarta' }}
                        </span>
                    </div>
                </div>

                <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                    <span class="fs-xs text-body-secondary fw-semibold d-block">Alamat Kantor Operasional</span>
                    <span class="fw-medium text-body-secondary">{{ $customer['address'] ?? '-' }}</span>
                </div>
            </div>

            <!-- Portal Login Account Card -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-3">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-indigo"></i>
                        <span>Akses Akun Login Portal Depo</span>
                    </h3>
                    @if(!empty($customer['has_login']) || !empty($customer['user_id']))
                        <span class="px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                            Aktif
                        </span>
                    @else
                        <span class="px-2 py-1 rounded-pill fs-xs fw-medium bg-body-tertiary text-body-secondary border border-secondary-subtle">
                            Belum Ada Akun
                        </span>
                    @endif
                </div>

                @if(!empty($customer['has_login']) || !empty($customer['user_id']))
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-sm">
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Email Login Portal</span>
                        <span class="font-monospace fw-bold text-primary">{{ $customer['user']['email'] ?? ($customer['email'] ?? '-') }}</span>
                    </div>
                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-1">
                        <span class="fs-xs text-body-secondary fw-semibold d-block">Nama Akun Pengguna</span>
                        <span class="fw-bold text-body">{{ $customer['user']['name'] ?? ($customer['name'] ?? '-') }}</span>
                    </div>
                </div>

                <div class="pt-2 d-flex align-items-center gap-3">
                    <button type="button" onclick="openResetPasswordModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer d-flex align-items-center gap-2">
                        <i class="fa-solid fa-key text-warning"></i>
                        <span>Reset Password</span>
                    </button>
                    <button type="button" onclick="openRevokeLoginModal()" class="px-3 py-2 fs-xs fw-semibold text-danger surface-soft-rose border border-danger-subtle rounded-3 cursor-pointer d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-slash"></i>
                        <span>Cabut Akses</span>
                    </button>
                </div>
                @else
                <div class="p-3 rounded-3 surface-soft-amber border border-warning-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div class="bs-stack-1 fs-xs text-warning">
                        <span class="fw-bold d-block fs-sm">Customer ini belum memiliki akun login portal</span>
                        <p class="text-amber-800/80">Buatkan akun login agar customer dapat mengakses sistem secara mandiri.</p>
                    </div>
                    <button type="button" onclick="openCreateLoginModal()" class="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm cursor-pointer d-flex align-items-center justify-content-center gap-2 flex-shrink-0">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Buat Akun Login</span>
                    </button>
                </div>
                @endif
            </div>

            <!-- Notes & Remarks Card -->
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-3">
                <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clipboard-list text-indigo"></i>
                    <span>Catatan Khusus & Standar Operasional</span>
                </h3>
                <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm text-body-secondary lh-lg">
                    {{ $customer['notes'] ?: 'Tidak ada instruksi khusus untuk penanganan kargo customer ini.' }}
                </div>
            </div>
        </div>

        <!-- Contract Documents & SLA Card -->
        <div class="bs-stack-4">
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm bs-stack-4">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-file-contract text-warning"></i>
                        <span>Legalitas & Kontrak Depo</span>
                    </h3>
                    <a href="{{ route('super.contract', ['customer_id' => $customer['id']]) }}" class="fs-xs fw-bold text-indigo d-flex align-items-center gap-1">
                        <span>Kelola Tarif & Kontrak</span>
                        <i class="fa-solid fa-arrow-up-right-from-square fs-2xs"></i>
                    </a>
                </div>

                <div class="bs-stack-3 fs-sm">
                    <div class="p-3 rounded-3 surface-soft-amber border border-warning-subtle">
                        <span class="fs-2xs fw-bold text-warning text-uppercase d-block">No. Perjanjian Kerja Sama</span>
                        <span class="fw-bold font-monospace text-body mt-1 d-block fs-sm">{{ $customer['contract_number'] ?? 'CTR/DEP/2026/0001' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                        <span class="fs-xs text-body-secondary">Status Kontrak</span>
                        <span class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success border border-success-subtle">
                            Aktif & Berlaku
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                        <span class="fs-xs text-body-secondary">Terdaftar Sejak</span>
                        <span class="fs-xs fw-bold font-monospace text-body-secondary">{{ $customer['created_at'] ?? '2025-01-01' }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                        <span class="fs-xs text-body-secondary">Billing / Tagihan</span>
                        <span class="fs-xs fw-semibold text-body-secondary">Term 30 Hari (Invoicing)</span>
                    </div>
                </div>

                <div class="pt-3 border-top border-secondary-subtle bs-stack-2">
                    <span class="fs-xs fw-bold text-body-secondary text-uppercase d-block">Lampiran Dokumen</span>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs">
                        <div class="d-flex align-items-center gap-2 text-body-secondary fw-medium">
                            <i class="fa-solid fa-file-pdf text-danger fs-sm"></i>
                            <span>Salinan_Kontrak_Kerja_Sama.pdf</span>
                        </div>
                        <span class="fs-2xs text-body-secondary">1.8 MB</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs">
                        <div class="d-flex align-items-center gap-2 text-body-secondary fw-medium">
                            <i class="fa-solid fa-file-shield text-primary fs-sm"></i>
                            <span>NIB_dan_NPWP_Perusahaan.pdf</span>
                        </div>
                        <span class="fs-2xs text-body-secondary">850 KB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: BUAT AKUN LOGIN PORTAL CUSTOMER -->
<!-- ========================================================================= -->
<div id="modalCreateLogin" class="position-fixed inset-0 z-50 d-none align-items-center justify-content-center app-modal-backdrop backdrop-blur-xs p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-lg w-100 overflow-hidden shadow-lg border border-secondary-subtle animate-in fade-in zoom-in">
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

        <form action="{{ route('super.customer_create_login', $customer['id']) }}" method="POST" class="p-3 bs-stack-4">
            @csrf
            
            <div class="p-3 rounded-3 surface-soft-indigo border border-primary-subtle fs-xs text-indigo d-flex align-items-start gap-2">
                <i class="fa-solid fa-circle-info text-indigo mt-1"></i>
                <span>Akun ini akan memiliki role <strong>customer</strong> dan otomatis ditautkan ke profil perusahaan <strong>{{ $customer['name'] }}</strong>.</span>
            </div>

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

        <form action="{{ route('super.customer_reset_password', $customer['id']) }}" method="POST" class="p-3 bs-stack-3">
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
            
            <form action="{{ route('super.customer_revoke_login', $customer['id']) }}" method="POST" class="pt-2 d-flex align-items-center justify-content-center gap-3">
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
