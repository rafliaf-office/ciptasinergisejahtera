@if(!empty($__inertia_partial))
    @yield('auth_content')
    @stack('scripts')
    @php return; @endphp
@endif
<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $title }}</title>
    {{--  --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{--  --}}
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
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'" />
    <style>
    /* .section-shaped .shape span {
        position: absolute;
    } */
    .bg-gradient-fahmi {
        background: #1A2980;
        background: -webkit-linear-gradient(to right, #26D0CE, #1A2980);
        background: linear-gradient(to right, #26D0CE, #1A2980);
    }
    :is([data-bs-theme="dark"], html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .bg-gradient-fahmi {
        background: #071324;
        background: linear-gradient(135deg, #071324 0%, #0f172a 48%, #1e1b4b 100%);
    }
    @media (prefers-color-scheme: dark) {
        html:not(:has(> head > meta[name="color-scheme"][content="light"])) .bg-gradient-fahmi {
            background: #071324;
            background: linear-gradient(135deg, #071324 0%, #0f172a 48%, #1e1b4b 100%);
        }
    }
    .mask {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        transition: all 0.15s ease;
        z-index: -999;
    }
    .opacity-8 {
        opacity: .9 !important;
    }
    :is([data-bs-theme="dark"], html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .opacity-8 {
        opacity: .93 !important;
    }
    </style>
</head>
<body>
    <div class="position-fixed top-0 end-0 mt-3 me-3" style="z-index: 1050;">
        @include('components._theme-toggle', ['variant' => 'auth'])
    </div>
    @yield('auth_content')
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((toggleButton) => {
            toggleButton.addEventListener('click', () => {
                const targetId = toggleButton.getAttribute('data-toggle-password');
                const passwordInput = document.getElementById(targetId);
                if (!passwordInput) return;

                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                const eyeOpen = toggleButton.querySelector('.icon-eye-open');
                const eyeClosed = toggleButton.querySelector('.icon-eye-closed');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.classList.toggle('d-none', isPassword);
                    eyeClosed.classList.toggle('d-none', !isPassword);
                }

                toggleButton.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                toggleButton.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
    @include('components._theme-script')
</body>
</html>