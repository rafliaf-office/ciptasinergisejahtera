@extends('layouts.auth-main')
@section('title', $title)
@section('auth_content')
@php
    $initialStep = 1;
    if ($errors->has('password')) {
        $initialStep = 3;
    } elseif ($errors->has('old_password')) {
        $initialStep = 2;
    }
@endphp
<div class="d-flex min-vh-100 flex-column justify-content-center px-3 py-3 px-lg-5 position-relative z-0" style="background-image: url({{ asset('images/login-img.jpg') }}); background-size: cover; background-position: center top;">
    <span class="mask bg-gradient-fahmi opacity-8"></span>
    <div class="position-relative z-10 mx-sm-auto w-100 max-w-sm bg-body p-3 rounded-t-md">
        <img src="{{ asset('images/CSS _ logo with text.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-light mx-auto h-10 w-auto" />
        <img src="{{ asset('images/your-company-logo-with-text-white.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-dark mx-auto h-10 w-auto" />
    </div>
    <div class="position-relative z-10 mx-sm-auto w-100 max-w-sm bg-body-tertiary p-3 rounded-b-md">
        @if(session('failed'))
        <div class="bg-danger text-white rounded-1 px-3 py-2 mb-3 fs-sm">{{ session('failed') }}</div>
        @endif

        <h2 class="text-center text-2xl/9 fw-bold text-body">Reset Password</h2>
        <p class="mt-1 mb-3 text-center fs-xs text-body-secondary">
            Ikuti 3 langkah verifikasi untuk mengatur ulang password Anda.
        </p>

        {{-- 3-Step Progress Indicator --}}
        <div class="d-grid bs-cols-3 gap-2 mb-3 fs-2xs fw-semibold text-center">
            <div id="step-ind-1" class="py-2 px-2 rounded-2 {{ $initialStep === 1 ? 'bg-blue-950 text-white' : 'bg-success text-white' }}">
                1. Cek Email
            </div>
            <div id="step-ind-2" class="py-2 px-2 rounded-2 {{ $initialStep === 2 ? 'bg-blue-950 text-white' : ($initialStep > 2 ? 'bg-success text-white' : 'bg-body-secondary text-body-secondary') }}">
                2. Pass Lama
            </div>
            <div id="step-ind-3" class="py-2 px-2 rounded-2 {{ $initialStep === 3 ? 'bg-blue-950 text-white' : 'bg-body-secondary text-body-secondary' }}">
                3. Pass Baru
            </div>
        </div>

        <form id="reset-password-form" action="{{ route('password.reset_old') }}" method="POST" class="bs-stack-3">
            @csrf

            {{-- STEP 1: Check Email --}}
            <div id="step-1" class="{{ $initialStep === 1 ? '' : 'd-none' }} mt-3 bs-stack-3">
                <div>
                    <label for="email" class="d-block text-sm/6 fw-medium text-body">Email</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" autocomplete="username" required placeholder="Enter Email" value="{{ old('email') }}" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
                    </div>
                    <p id="step-1-error" aria-live="polite" class="fs-xs text-danger mt-2 {{ $errors->has('email') ? '' : 'd-none' }}">
                        @error('email'){{ $message }}@enderror
                    </p>
                </div>

                <div class="pt-1 bs-stack-3">
                    <button type="button" id="btn-check-email" class="cursor-pointer d-flex w-100 justify-content-center align-items-center gap-2 rounded-2 bg-blue-950 px-3 py-2 text-sm/6 fw-semibold text-white shadow-sm">
                        <span>Lanjut</span>
                    </button>
                    <div class="text-center fs-sm">
                        <a href="{{ route('login') }}" class="fw-semibold text-primary">Kembali ke Log in</a>
                    </div>
                </div>
            </div>

            {{-- STEP 2: Check Password Lama --}}
            <div id="step-2" class="{{ $initialStep === 2 ? '' : 'd-none' }} mt-3 bs-stack-3">
                <div class="d-flex align-items-center justify-content-between bg-body border border-secondary-subtle rounded-2 px-3 py-2 fs-xs">
                    <div class="text-truncate">
                        <span class="text-body-secondary">Email:</span>
                        <span id="verified-email-display" class="fw-semibold text-body">{{ old('email') }}</span>
                    </div>
                    <button type="button" id="btn-change-email" class="text-primary fw-semibold flex-shrink-0 ms-2 cursor-pointer">
                        Ubah
                    </button>
                </div>

                <div>
                    <label for="old_password" class="d-block text-sm/6 fw-medium text-body">Password Lama</label>
                    <div class="position-relative w-100 mt-2">
                        <input id="old_password" type="password" name="old_password" autocomplete="current-password" required placeholder="Masukkan password lama" class="w-100 rounded-2 bg-body py-2 pe-3 ps-3 fs-6 text-body -outline-offset-1 text-sm/6" />
                        <button type="button" data-toggle-password="old_password" aria-pressed="false" aria-label="Show password" class="position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary cursor-pointer">
                            <svg class="icon-eye-open size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="icon-eye-closed d-none size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <p id="step-2-error" aria-live="polite" class="fs-xs text-danger mt-2 {{ $errors->has('old_password') ? '' : 'd-none' }}">
                        @error('old_password'){{ $message }}@enderror
                    </p>
                </div>

                <div class="pt-1 bs-stack-3">
                    <div class="d-flex gap-2">
                        <button type="button" id="btn-back-to-1" class="cursor-pointer w-1/3 rounded-2 bg-body border border-secondary-subtle px-3 py-2 text-sm/6 fw-semibold text-body-secondary">
                            Kembali
                        </button>
                        <button type="button" id="btn-check-old-password" class="cursor-pointer flex-grow-1 d-flex justify-content-center align-items-center gap-2 rounded-2 bg-blue-950 px-3 py-2 text-sm/6 fw-semibold text-white shadow-sm">
                            <span>Lanjut</span>
                        </button>
                    </div>
                    <div class="text-center fs-sm">
                        <a href="{{ route('login') }}" class="fw-semibold text-primary">Kembali ke Log in</a>
                    </div>
                </div>
            </div>

            {{-- STEP 3: Password Baru & Konfirmasi --}}
            <div id="step-3" class="{{ $initialStep === 3 ? '' : 'd-none' }} mt-3 bs-stack-3">
                <div class="surface-soft-emerald border border-success-subtle text-success rounded-2 px-3 py-2 fs-xs">
                    Email & password lama terverifikasi. Silakan masukkan password baru Anda.
                </div>

                <div>
                    <label for="new_password" class="d-block text-sm/6 fw-medium text-body">Password Baru</label>
                    <div class="position-relative w-100 mt-2">
                        <input id="new_password" type="password" name="password" autocomplete="new-password" minlength="6" required aria-describedby="new-password-help" placeholder="Minimal 6 karakter" class="w-100 rounded-2 bg-body py-2 pe-3 ps-3 fs-6 text-body -outline-offset-1 text-sm/6" />
                        <button type="button" data-toggle-password="new_password" aria-pressed="false" aria-label="Show password" class="position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary cursor-pointer">
                            <svg class="icon-eye-open size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="icon-eye-closed d-none size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <span id="new-password-help" class="d-block fs-2xs text-body-secondary mt-1">Minimal 6 karakter dan berbeda dari password lama.</span>
                </div>

                <div>
                    <label for="password_confirmation" class="d-block text-sm/6 fw-medium text-body">Konfirmasi Password Baru</label>
                    <div class="position-relative w-100 mt-2">
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="6" required placeholder="Ulangi password baru" class="w-100 rounded-2 bg-body py-2 pe-3 ps-3 fs-6 text-body -outline-offset-1 text-sm/6" />
                        <button type="button" data-toggle-password="password_confirmation" aria-pressed="false" aria-label="Show password" class="position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary cursor-pointer">
                            <svg class="icon-eye-open size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="icon-eye-closed d-none size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <p id="step-3-error" aria-live="polite" class="fs-xs text-danger mt-2 {{ $errors->has('password') ? '' : 'd-none' }}">
                        @error('password'){{ $message }}@enderror
                    </p>
                </div>

                <div class="pt-1 bs-stack-3">
                    <div class="d-flex gap-2">
                        <button type="button" id="btn-back-to-2" class="cursor-pointer w-1/3 rounded-2 bg-body border border-secondary-subtle px-3 py-2 text-sm/6 fw-semibold text-body-secondary">
                            Kembali
                        </button>
                        <button type="submit" id="btn-submit-reset" class="cursor-pointer flex-grow-1 d-flex justify-content-center rounded-2 bg-blue-950 px-3 py-2 text-sm/6 fw-semibold text-white shadow-sm">
                            Reset Password
                        </button>
                    </div>
                    <div class="text-center fs-sm">
                        <a href="{{ route('login') }}" class="fw-semibold text-primary">Kembali ke Log in</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('input[name="_token"]')?.value || '';
    const form = document.getElementById('reset-password-form');

    const stepPanels = {
        1: document.getElementById('step-1'),
        2: document.getElementById('step-2'),
        3: document.getElementById('step-3'),
    };
    const stepInds = {
        1: document.getElementById('step-ind-1'),
        2: document.getElementById('step-ind-2'),
        3: document.getElementById('step-ind-3'),
    };

    const emailInput = document.getElementById('email');
    const oldPassInput = document.getElementById('old_password');
    const newPassInput = document.getElementById('new_password');
    const confirmPassInput = document.getElementById('password_confirmation');
    const verifiedEmailDisplay = document.getElementById('verified-email-display');

    const step1Err = document.getElementById('step-1-error');
    const step2Err = document.getElementById('step-2-error');
    const step3Err = document.getElementById('step-3-error');

    const btnCheckEmail = document.getElementById('btn-check-email');
    const btnCheckOldPass = document.getElementById('btn-check-old-password');
    const btnBackTo1 = document.getElementById('btn-back-to-1');
    const btnChangeEmail = document.getElementById('btn-change-email');
    const btnBackTo2 = document.getElementById('btn-back-to-2');

    let currentStep = {{ $initialStep }};

    function showError(el, msg) {
        if (!el) return;
        el.textContent = msg;
        el.classList.remove('d-none');
    }

    function clearError(el) {
        if (!el) return;
        el.textContent = '';
        el.classList.add('d-none');
    }

    function goToStep(step) {
        currentStep = step;
        [1, 2, 3].forEach((s) => {
            stepPanels[s].classList.toggle('d-none', s !== step);
            const ind = stepInds[s];
            ind.classList.remove('bg-blue-950', 'bg-success', 'text-white', 'bg-body-secondary', 'text-white', 'text-body-secondary');
            if (s < step) {
                ind.classList.add('bg-success', 'text-white', 'text-white');
            } else if (s === step) {
                ind.classList.add('bg-blue-950', 'text-white');
            } else {
                ind.classList.add('bg-body-secondary', 'text-body-secondary');
            }
        });

        if (step === 1) {
            emailInput?.focus();
        } else if (step === 2) {
            if (verifiedEmailDisplay) verifiedEmailDisplay.textContent = emailInput.value.trim();
            oldPassInput?.focus();
        } else if (step === 3) {
            newPassInput?.focus();
        }
    }

    async function verifyEmailStep() {
        clearError(step1Err);
        const email = emailInput.value.trim();
        if (!email) {
            showError(step1Err, 'Email wajib diisi.');
            emailInput.focus();
            return;
        }

        btnCheckEmail.disabled = true;
        btnCheckEmail.querySelector('span').textContent = 'Memeriksa...';

        try {
            const res = await fetch("{{ route('password.check_email') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ email }),
            });
            const data = await res.json();
            if (!res.ok || !data.valid) {
                showError(step1Err, data.message || 'Email tidak valid.');
                return;
            }
            goToStep(2);
        } catch (err) {
            showError(step1Err, 'Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            btnCheckEmail.disabled = false;
            btnCheckEmail.querySelector('span').textContent = 'Lanjut';
        }
    }

    async function verifyOldPasswordStep() {
        clearError(step2Err);
        const email = emailInput.value.trim();
        const oldPassword = oldPassInput.value;
        if (!oldPassword) {
            showError(step2Err, 'Password lama wajib diisi.');
            oldPassInput.focus();
            return;
        }

        btnCheckOldPass.disabled = true;
        btnCheckOldPass.querySelector('span').textContent = 'Memeriksa...';

        try {
            const res = await fetch("{{ route('password.check_old_password') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ email, old_password: oldPassword }),
            });
            const data = await res.json();
            if (!res.ok || !data.valid) {
                showError(step2Err, data.message || 'Password lama tidak sesuai.');
                return;
            }
            goToStep(3);
        } catch (err) {
            showError(step2Err, 'Terjadi kesalahan koneksi. Silakan coba lagi.');
        } finally {
            btnCheckOldPass.disabled = false;
            btnCheckOldPass.querySelector('span').textContent = 'Lanjut';
        }
    }

    btnCheckEmail?.addEventListener('click', verifyEmailStep);
    btnCheckOldPass?.addEventListener('click', verifyOldPasswordStep);
    btnBackTo1?.addEventListener('click', () => goToStep(1));
    btnChangeEmail?.addEventListener('click', () => goToStep(1));
    btnBackTo2?.addEventListener('click', () => goToStep(2));

    emailInput?.addEventListener('input', () => clearError(step1Err));
    oldPassInput?.addEventListener('input', () => clearError(step2Err));
    newPassInput?.addEventListener('input', () => clearError(step3Err));
    confirmPassInput?.addEventListener('input', () => clearError(step3Err));

    emailInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            verifyEmailStep();
        }
    });
    oldPassInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            verifyOldPasswordStep();
        }
    });

    form?.addEventListener('submit', (e) => {
        if (currentStep !== 3) {
            e.preventDefault();
            if (currentStep === 1) verifyEmailStep();
            else if (currentStep === 2) verifyOldPasswordStep();
            return;
        }
        clearError(step3Err);
        const newPass = newPassInput.value;
        const confirmPass = confirmPassInput.value;
        if (newPass.length < 6) {
            e.preventDefault();
            showError(step3Err, 'Password baru minimal 6 karakter.');
            newPassInput.focus();
            return;
        }
        if (newPass !== confirmPass) {
            e.preventDefault();
            showError(step3Err, 'Konfirmasi password baru tidak cocok.');
            confirmPassInput.focus();
        }
    });
});
</script>
@endsection
