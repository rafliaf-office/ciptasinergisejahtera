@if(!empty($__inertia_partial))
    @yield('content')
    @stack('scripts')
    @php return; @endphp
@endif
<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('components._theme-head')
    {{--  --}}
    <link rel="icon" href="{{ asset('images/your-company-logo.png') }}" type="image/x-icon">
    <!-- Web Application Manifest -->
    {{-- <link rel="manifest" href="https://www.meratus.com/manifest.json"> --}}
    <!-- Chrome for Android theme color -->
    <meta name="theme-color" content="#000000">
    <!-- Add to homescreen for Chrome on Android -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Meratus">
    <link rel="icon" sizes="512x512" href="/images/icons/icon-512x512.png">
    <!-- Add to homescreen for Safari on iOS -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Meratus">
    <link rel="apple-touch-icon" href="/images/icons/icon-512x512.png">
    {{--  --}}
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite('resources/css/app.css')
    {{--  --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    {{--  --}}
</head>
<body>
    {{-- Navbar --}}
    @include('components._navbar-main')
    {{-- Content --}}
    <main>
    @yield('content')
    </main>
    {{-- Footer --}}
    @include('components._footer-main')

    {{-- Floating Assistant Chat Widget --}}
    @include('components._assistant-chat')
    @include('components._theme-script')
</body>
</html>