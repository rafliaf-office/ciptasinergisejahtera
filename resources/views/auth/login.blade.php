@extends('layouts.auth-main')
@section('title', $title)
@section('auth_content')
<div class="d-flex min-vh-100 flex-column justify-content-center px-3 py-3 px-lg-5 position-relative z-0" style="background-image: url({{ asset('images/login-img.jpg') }}); background-size: cover; background-position: center top;">
    <span class="mask bg-gradient-fahmi opacity-8"></span>
    <div class="position-relative z-10 mx-sm-auto w-100 max-w-sm bg-body p-3 rounded-t-md">
        <img src="{{ asset('images/CSS _ logo with text.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-light mx-auto h-10 w-auto" />
        <img src="{{ asset('images/your-company-logo-with-text-white.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-dark mx-auto h-10 w-auto" />
    </div>
    <div class="position-relative z-10 mx-sm-auto w-100 max-w-sm bg-body-tertiary p-3 rounded-b-md">
        @if(session('success'))
        <div class="bg-success text-white rounded-1 px-3 py-2 mb-3 fs-sm">{{ session('success') }}</div>
        @endif
        @if(session('failed'))
        <div class="bg-danger text-white rounded-1 px-3 py-2 mb-3 fs-sm">{{ session('failed') }}</div>
        @endif
        <h2 class="mb-2 text-center text-2xl/9 fw-bold text-body">Log in</h2>
        <form action="/login" method="POST" autocomplete="off" class="bs-stack-4">
            @csrf
            <div>
                <label for="email" class="d-block text-sm/6 fw-medium text-body">Email</label>
                <div class="mt-2">
                    <input id="email" type="email" name="email" autocomplete="off" required placeholder="Enter Email" value="{{ @old('email') }}" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
                </div>
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <label for="current-password" class="d-block text-sm/6 fw-medium text-body">Password</label>
                    <div class="fs-sm">
                        <a href="{{ route('password.request') }}" class="fw-semibold text-primary">Forgot password?</a>
                    </div>
                </div>
                <div class="position-relative w-100 mt-2">
                    <input id="current-password" type="password" name="password" autocomplete="off" required placeholder="Enter password" value="{{ @old('password') }}" class="w-100 rounded-2 bg-body py-2 pe-3 ps-3 fs-6 text-body -outline-offset-1 text-sm/6" />
                    <button type="button" id="togglePassword" data-toggle-password="current-password" aria-pressed="false" aria-label="Show password" class="position-absolute inset-y-0 end-0 d-flex align-items-center pe-3 text-body-secondary cursor-pointer">
                        <svg class="icon-eye-open size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg class="icon-eye-closed d-none size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <div class="d-flex gap-3">
                    <div class="d-flex h-6 flex-shrink-0 align-items-center">
                        <div class="group d-grid size-4 bs-cols-1">
                            <input id="comments" type="checkbox" name="comments" aria-describedby="comments-description" class="col-start-1 row-start-1 appearance-none rounded-1 border border-secondary-subtle bg-body checked:border-blue-950 checked:bg-blue-950 indeterminate:border-blue-950 indeterminate:bg-blue-950 forced-colors:appearance-auto" />
                            <svg viewBox="0 0 14 14" fill="none" class="pe-none col-start-1 row-start-1 size-3.5 align-self-center justify-self-center stroke-white group-has-disabled:stroke-gray-950/25">
                                <path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-checked:opacity-100" />
                                <path d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-indeterminate:opacity-100" />
                            </svg>
                        </div>
                    </div>
                    <div class="text-sm/6">
                        <label for="comments" class="fw-medium text-body">Remember Me</label>
                    </div>
                </div>
            </div>
            <div>
                <button type="submit" class="cursor-pointer d-flex w-100 justify-content-center rounded-2 bg-blue-950 px-3 py-2 text-sm/6 fw-semibold text-white shadow-sm">Login</button>
            </div>
        </form>
    </div>
</div>
@endsection