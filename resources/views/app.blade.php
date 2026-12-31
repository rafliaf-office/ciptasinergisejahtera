<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function () {
            var p = (window.location.pathname || '/').replace(/\/+$/, '') || '/';
            var isGuest = p === '/login' || p === '/register' || p === '/forgot-password' || p.indexOf('/forgot-password/') === 0;
            var hasAuth = /(?:^|;\s*)depo_auth_active=1(?:;|$)/.test(document.cookie || '');
            if (!isGuest && !hasAuth) {
                document.documentElement.style.visibility = 'hidden';
                window.location.replace('/login');
            }
        })();
    </script>
    @include('components._theme-head')
    <link rel="icon" href="{{ asset('images/your-company-logo.png') }}" type="image/x-icon">
    <meta name="theme-color" content="#000000">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Meratus">
    <link rel="icon" sizes="512x512" href="/images/icons/icon-512x512.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Meratus">
    <link rel="apple-touch-icon" href="/images/icons/icon-512x512.png">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'" />
    <noscript><link rel="stylesheet" href="https://rsms.me/inter/inter.css" /></noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @inertiaHead
</head>
<body class="h-100 bg-body-tertiary text-body">
    @inertia
    @include('components._theme-script')
</body>
</html>
