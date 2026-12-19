@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
<div class="bs-stack-4 pb-3 w-100">

    <!-- Header & Breadcrumb -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('customer.dashboard') }}" class="">
                    <i class="fa-solid fa-house fs-xs me-1"></i> Dashboard
                </a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-primary fw-bold">Profil Saya</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-id-badge text-primary"></i>
                <span>Profil Pengguna Customer</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">Kelola informasi data akun, foto profil, kontak PIC, dan keamanan password Anda.</p>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold rounded-3 bg-body border border-secondary-subtle text-body-secondary shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- Alerts -->
    @if($errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger fs-sm shadow-sm">
        <div class="d-flex align-items-start gap-3">
            <div class="w-8 h-8 rounded-3 bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                <i class="fa-solid fa-triangle-exclamation fs-sm"></i>
            </div>
            <div class="flex-grow-1">
                <p class="fw-bold text-danger mb-1">Terdapat kesalahan pengisian data:</p>
                <ul class="fs-xs text-danger bs-stack-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Hero Banner -->
    <div class="position-relative overflow-hidden rounded-4 text-white shadow-lg p-3 p-sm-5">
        <div class="position-relative z-10 d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3">
            <div class="position-relative group flex-shrink-0">
                <div class="w-28 h-28 rounded-4 p-1 bg-body overflow-hidden shadow-lg">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-100 h-100 object-cover rounded-[20px] bg-dark text-white" />
                </div>
            </div>

            <div class="flex-grow-1 text-center text-md-start">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                    <span class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-primary text-white text-primary border border-info-subtle text-uppercase">
                        Customer Account
                    </span>
                    @if(!empty($customer))
                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-success text-white text-success border border-success-subtle">
                            {{ $customer->customer_code ?? 'CUST' }} &bull; {{ $customer->short_name ?: $customer->name }}
                        </span>
                    @endif
                </div>
                <h2 class="fs-3 fw-bold">{{ $user->name }}</h2>
                <p class="fs-sm text-blue-200/90 mt-1">{{ $user->email }}</p>

                <div class="mt-3 d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2">
                    <form action="{{ route('customer.profile_avatar_update') }}" method="POST" enctype="multipart/form-data" id="avatar-upload-form">
                        @csrf
                        <input type="file" name="avatar" id="avatar-file-input" accept="image/*" class="d-none" onchange="document.getElementById('avatar-upload-form').submit()">
                        <button type="button" onclick="document.getElementById('avatar-file-input').click()"
                            class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold bg-body text-body shadow-sm cursor-pointer">
                            <i class="fa-solid fa-camera"></i>
                            <span>Ganti Foto Profil</span>
                        </button>
                    </form>

                    @if(!empty($user->profile?->avatar_url))
                    <form action="{{ route('customer.profile_avatar_remove') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold bg-danger text-white text-danger border border-danger-subtle cursor-pointer">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Hapus Foto</span>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Forms Grid -->
    <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
        <!-- Edit User & Customer Info -->
        <div class="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                <h3 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-user-pen text-primary"></i>
                    <span>Edit Data User &amp; Profil</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">Perubahan nama, email, telepon, PIC, dan alamat akan tersimpan ke akun Anda.</p>
            </div>

            <form action="{{ route('customer.profile_update') }}" method="POST" class="p-3 bs-stack-3">
                @csrf

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">Nama Akun / Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">Email Login <span class="text-danger">*</span></label>
                        <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">Nama PIC</label>
                        <input type="text" name="pic_name" value="{{ old('pic_name', $customer->pic_name ?? '') }}" placeholder="Nama penanggung jawab"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                    </div>

                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary mb-2">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? ($customer->phone ?? '')) }}" placeholder="08xxxxxxxxxx"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                    </div>
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3" placeholder="Alamat perusahaan / kantor..."
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">{{ old('address', $profile->address ?? ($customer->address ?? '')) }}</textarea>
                </div>

                <div class="pt-3 border-top border-secondary-subtle d-flex justify-content-end">
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-sm fw-semibold text-white bg-primary shadow-sm cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password Card -->
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden h-fit">
            <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                <h3 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-warning"></i>
                    <span>Ubah Password</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">Minimal 6 karakter untuk keamanan akun.</p>
            </div>

            <form action="{{ route('customer.profile_password_update') }}" method="POST" class="p-3 bs-stack-3">
                @csrf

                <div>
                    <label for="cust_current_password" class="d-block fs-xs fw-bold text-body-secondary mb-2">Password Lama <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" id="cust_current_password" name="current_password" required autocomplete="current-password"
                            value="{{ old('current_password', $currentPasswordValue ?? '') }}" placeholder="Masukkan password saat ini"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                        <button type="button" onclick="toggleCustPasswordVisibility('cust_current_password', 'cust-eye-curr')"
                            class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Tampilkan / Sembunyikan Password">
                            <i id="cust-eye-curr" class="fa-solid fa-eye fs-sm"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="cust_new_password" class="d-block fs-xs fw-bold text-body-secondary mb-2">Password Baru <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" id="cust_new_password" name="password" required minlength="6" autocomplete="new-password"
                            placeholder="Minimal 6 karakter"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                        <button type="button" onclick="toggleCustPasswordVisibility('cust_new_password', 'cust-eye-new')"
                            class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Tampilkan / Sembunyikan Password">
                            <i id="cust-eye-new" class="fa-solid fa-eye fs-sm"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="cust_new_password_confirmation" class="d-block fs-xs fw-bold text-body-secondary mb-2">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" id="cust_new_password_confirmation" name="password_confirmation" required minlength="6" autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body">
                        <button type="button" onclick="toggleCustPasswordVisibility('cust_new_password_confirmation', 'cust-eye-conf')"
                            class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary cursor-pointer" title="Tampilkan / Sembunyikan Password">
                            <i id="cust-eye-conf" class="fa-solid fa-eye fs-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-3 border-top border-secondary-subtle">
                    <button type="submit" class="w-100 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 rounded-3 fs-sm fw-semibold btn-amber text-white shadow-sm cursor-pointer">
                        <i class="fa-solid fa-key"></i>
                        <span>Perbarui Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleCustPasswordVisibility(inputId, eyeIconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(eyeIconId);
    if (!input || !icon) return;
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
</script>
@endsection
