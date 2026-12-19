<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CSS Depo & Warehouse Management') }}</title>
    @include('components._theme-head')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary text-body min-vh-100 d-flex flex-column justify-content-center align-items-center p-3">
    <div class="card border rounded-4 shadow-sm max-w-2xl w-100 overflow-hidden">
        <div class="card-body p-3 p-md-5 text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-4 btn-indigo text-white mb-3 p-3 shadow-sm">
                <i class="fa-solid fa-warehouse fs-3" aria-hidden="true"></i>
            </div>
            <h1 class="fs-3 fw-bold text-body mb-2">PT Cipta Sinergi Sejahtera</h1>
            <p class="fs-sm text-body-secondary mb-3">
                Sistem Manajemen Depo Kontainer, Container Yard, LOLO, Washing, &amp; Pergudangan Terpadu.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @auth
                    <a href="{{ url('/super/dashboard') }}" class="btn btn-indigo rounded-3 px-3 py-2 fs-sm fw-bold">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-indigo rounded-3 px-3 py-2 fs-sm fw-bold">
                        Masuk ke Sistem
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 fs-sm fw-semibold">
                        Halaman Utama
                    </a>
                @endauth
            </div>
        </div>
    </div>
    @include('components._theme-script')
</body>
</html>
