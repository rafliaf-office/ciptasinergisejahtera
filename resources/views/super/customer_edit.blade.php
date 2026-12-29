@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
@php
    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $defaultBack = route('super.customer_detail', encrypt_id($customer['id']));

    if (request()->filled('return_url')) {
        $backUrl = request('return_url');
    } elseif (request()->filled('from')) {
        if (request('from') === 'customer') {
            $backUrl = route('super.customer');
        } elseif (request('from') === 'profile') {
            $backUrl = route('super.customer_profile', encrypt_id($customer['id']));
        } else {
            $backUrl = route('super.customer_detail', encrypt_id($customer['id']));
        }
    } elseif ($previousUrl && $previousUrl !== $currentUrl && !str_contains($previousUrl, '/edit') && !str_contains($previousUrl, '/update')) {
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
                <a href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" class="">{{ $customer['name'] }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-warning">Edit Data</span>
            </div>
            <h1 class="fs-3 fw-bold text-body mt-1">Edit Profil Customer: {{ $customer['name'] }}</h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-indigo surface-soft-indigo border border-primary-subtle rounded-3">
                <i class="fa-solid fa-eye"></i>
                <span>Lihat Detail</span>
            </button>
            <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-xmark text-body-secondary"></i>
                <span>Batal</span>
            </button>
        </div>
    </div>

    <!-- 2. Form Card -->
    <div class="bg-body rounded-4 shadow-sm border border-secondary-subtle overflow-hidden">
        
        <!-- Form Header Banner -->
        <div class="px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="w-11 h-11 rounded-3 bg-body border border-white/15 d-flex align-items-center justify-content-center text-warning fs-4 flex-shrink-0">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h2 class="fs-6 fw-bold text-white">Formulir Pembaruan Data Customer</h2>
                    <p class="fs-xs text-indigo-200/80 mt-1">Perbarui data profil, kontak PIC, atau status kerja sama dengan depo.</p>
                </div>
            </div>
            <span class="d-inline-flex align-items-center px-3 py-1 rounded-pill fs-xs fw-semibold bg-body text-white border border-white/20 font-monospace">
                {{ $customer['customer_code'] ?? ('CUST-' . $customer['id']) }}
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('super.customer_update_post', encrypt_id($customer['id'])) }}" method="POST" class="p-3 p-sm-5 bs-stack-5">
            @csrf
            <input type="hidden" name="return_url" value="{{ $backUrl }}">

            <!-- Section 1: Informasi Utama Perusahaan -->
            <div>
                <h3 class="fs-xs fw-bold text-body-secondary text-uppercase mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-building text-indigo"></i>
                    <span>Informasi Entitas Perusahaan</span>
                </h3>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <!-- Nama Customer / Shipping Line -->
                    <div class="bs-sm-col-span-2">
                        <label for="name" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nama Customer / Shipping Line <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative rounded-3 shadow-sm">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-ship fs-sm"></i>
                            </div>
                            <input type="text" id="name" name="name" value="{{ old('name', $customer['name'] ?? '') }}" required
                                class="w-100 ps-3 pe-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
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
                            <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', $customer['pic_name'] ?? '') }}" required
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
                                <option value="Aktif" {{ ($customer['status'] ?? '') == 'Aktif' ? 'selected' : '' }}>Aktif (Operasional Depo Buka)</option>
                                <option value="Nonaktif" {{ ($customer['status'] ?? '') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif / Penangguhan</option>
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
                            <input type="email" id="email" name="email" value="{{ old('email', $customer['email'] ?? '') }}" required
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
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $customer['phone'] ?? '') }}" required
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
                            <input type="text" id="city" name="city" value="{{ old('city', $customer['city'] ?? '') }}" required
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
                            <input type="text" id="contract_number" name="contract_number" value="{{ old('contract_number', $customer['contract_number'] ?? '') }}"
                                class="w-100 ps-3 pe-3 py-2 fs-sm font-monospace bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="bs-sm-col-span-2">
                        <label for="address" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Alamat Lengkap Kantor / Terminal Pelabuhan
                        </label>
                        <textarea id="address" name="address" rows="3"
                            class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400 resize-none">{{ old('address', $customer['address'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="border-top border-secondary-subtle"></div>

            <!-- Section 3: Catatan Operasional -->
            <div>
                <h3 class="fs-xs fw-bold text-body-secondary text-uppercase mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clipboard-list text-indigo"></i>
                    <span>Catatan Operasional Khusus</span>
                </h3>

                <div>
                    <label for="notes" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Remarks / Catatan Kerja Sama
                    </label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes', $customer['notes'] ?? '') }}" placeholder="Contoh: VIP Partner Depo - Cold Storage & Dedicated Reefer Yard"
                        class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 placeholder-gray-400">
                </div>
            </div>

            <!-- Footer Form Buttons -->
            <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <button type="button" data-href="{{ $backUrl }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm text-center cursor-pointer">
                    <i class="fa-solid fa-arrow-left me-2 text-body-secondary"></i> Batal & Kembali
                </button>

                <div class="d-flex align-items-center gap-3 w-100 w-sm-auto">
                    <button type="submit" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>

    </div>

</div>
@endsection
