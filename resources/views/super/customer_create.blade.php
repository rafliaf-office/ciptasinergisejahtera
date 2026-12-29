@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $defaultBack = route('super.customer');

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif ($previousUrl && $previousUrl !== $currentUrl && !str_contains($previousUrl, '/create') && !str_contains($previousUrl, '/store')) {
        $backUrl = $previousUrl;
    } else {
        $backUrl = $defaultBack;
    }
@endphp
<div class="bs-stack-4">

    <!-- 1. Header & Navigation Breadcrumb -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary text-uppercase">
                <a href="{{ route('super.customer') }}" class="">Customer</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-indigo">Registrasi Baru</span>
            </div>
            <h1 class="fs-3 fw-bold text-body mt-1">Tambah Customer & Shipping Line Baru</h1>
        </div>

        <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm">
            <i class="fa-solid fa-xmark text-body-secondary"></i>
            <span>Batal</span>
        </button>
    </div>

    <!-- 2. Form Card -->
    <div class="bg-body rounded-4 shadow-sm border border-secondary-subtle overflow-hidden">
        
        <!-- Form Header Banner -->
        <div class="px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-11 h-11 rounded-3 bg-body border border-white/15 d-flex align-items-center justify-content-center text-indigo fs-4 flex-shrink-0">
                    <i class="fa-solid fa-building-user"></i>
                </div>
                <div>
                    <h2 class="fs-6 fw-bold text-white">Form Registrasi Mitra Depo</h2>
                    <p class="fs-xs text-indigo-200/80 mt-1">Data customer ini akan otomatis terhubung dengan modul Master Kontainer & Armada Kapal.</p>
                </div>
            </div>
            <span class="d-none d-sm-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-semibold btn-indigo text-indigo border border-primary-subtle font-monospace">
                AUTO-CODE
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.customer_store') }}" method="POST" autocomplete="off" class="p-3 p-sm-5 bs-stack-5">
            @csrf
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- Section 1: Informasi Utama Perusahaan -->
            <div>
                <h3 class="fs-xs fw-bold text-body-secondary text-uppercase mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-building text-indigo"></i>
                    <span>Informasi Entitas Perusahaan</span>
                </h3>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <!-- Nama Pelayaran -->
                    <div>
                        <label for="name" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nama Pelayaran <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-ship fs-sm"></i>
                            </div>
                            <input type="text" id="name" name="name" placeholder="Contoh: PT Meratus Line / PT Pelayaran Nusantara" required
                                class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                        <p class="fs-2xs text-body-secondary mt-1">Gunakan nama resmi perusahaan atau nama shipping agency.</p>
                    </div>

                    <!-- Short Name -->
                    <div>
                        <label for="short_name" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Short Name <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-book fs-sm"></i>
                            </div>
                            <input type="text" id="short_name" name="short_name" placeholder="Contoh: Pelni" required class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Nama PIC -->
                    <div>
                        <label for="pic_name" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nama PIC (Person in Charge) <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-user-tie fs-sm"></i>
                            </div>
                            <input type="text" id="pic_name" name="pic_name" placeholder="Nama lengkap penanggung jawab" required
                                class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Status Mitra -->
                    <div>
                        <label for="status" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Status Kemitraan <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <select id="status" name="status" required
                                class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 text-body">
                                <option value="Aktif" selected>Aktif (Operasional Depo Buka)</option>
                                <option value="Nonaktif">Nonaktif / Penangguhan</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top border-secondary-subtle"></div>

            <!-- Section 2: Kontak & Lokasi Kantor -->
            <div>
                <h3 class="fs-xs fw-bold text-body-secondary text-uppercase mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-address-book text-indigo"></i>
                    <span>Kontak & Lokasi Kantor</span>
                </h3>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <!-- Email -->
                    <div>
                        <label for="email" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Alamat Email Operasional <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-envelope fs-sm"></i>
                            </div>
                            <input type="email" id="email" name="email" placeholder="ops.surabaya@meratusline.com" required
                                class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Telepon -->
                    <div>
                        <label for="phone" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nomor Telepon / WhatsApp <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-phone fs-sm"></i>
                            </div>
                            <input type="text" id="phone" name="phone" placeholder="+62 31-3292288 / 0812-3456-7890" required
                                class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Kota Domisili -->
                    <div>
                        <label for="city" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kota Domisili Operasional <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-location-dot fs-sm"></i>
                            </div>
                            <input type="text" id="city" name="city" placeholder="Surabaya / Jakarta / Medan" required
                                class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Nomor Kontrak -->
                    <div>
                        <label for="contract_number" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nomor Kontrak / MOU Depo
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-file-contract fs-sm"></i>
                            </div>
                            <input type="text" id="contract_number" name="contract_number" placeholder="CTR/DEP/2026/0081"
                                class="w-100 ps-3 pe-3 py-2 fs-sm font-monospace bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="bs-sm-col-span-2">
                        <label for="address" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Alamat Lengkap Kantor / Terminal Pelabuhan
                        </label>
                        <textarea id="address" name="address" rows="3" placeholder="Jl. Alun-alun Laut No. 12, Kompleks Pelabuhan Tanjung Perak, Surabaya, Jawa Timur"
                            class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400 resize-none"></textarea>
                    </div>
                </div>
            </div>

            <div class="border-top border-secondary-subtle"></div>

            <!-- Section 3: Catatan Operasional & Informasi Portal -->
            <div>
                <h3 class="fs-xs fw-bold text-body-secondary text-uppercase mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clipboard-list text-indigo"></i>
                    <span>Catatan Operasional & Akses Portal</span>
                </h3>

                <div class="bs-stack-3">
                    <!-- Catatan Operasional -->
                    <div>
                        <label for="notes" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Catatan Operasional Khusus
                        </label>
                        <input type="text" id="notes" name="notes" placeholder="Contoh: Priority stacking yard blok A, Reefer monitoring harian"
                            class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                    </div>

                    <!-- Info Box Akses Login Portal -->
                    <div class="p-3 rounded-3 surface-soft-cyan border border-info-subtle d-flex align-items-start gap-3 fs-xs text-primary">
                        <div class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                            <i class="fa-solid fa-shield-halved fs-sm"></i>
                        </div>
                        <div class="bs-stack-1">
                            <span class="fw-bold text-primary d-block fs-sm">Akses Login Portal Dibuat Terpisah</span>
                            <p class="text-blue-700/90 lh-lg">
                                Sesuai kebijakan sistem, data login portal (akun user) <strong>tidak dibuat otomatis</strong> saat registrasi customer baru. Jika customer ini memerlukan akses portal mandiri untuk memantau kontainer & jadwal kapal, Anda dapat membuatkannya langsung melalui menu <strong>Detail Customer</strong> kapan saja.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Form Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2 text-body-secondary"></i> Batal & Kembali
                </button>

                <div class="d-flex align-items-center gap-3 w-100 w-sm-auto">
                    <button type="reset" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                        Reset
                    </button>
                    <button type="submit" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow cursor-pointer">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Data Customer</span>
                    </button>
                </div>
            </div>
        </form>

    </div>

</div>
@endsection