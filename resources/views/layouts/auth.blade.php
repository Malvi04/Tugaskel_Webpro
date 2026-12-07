<!DOCTYPE html>
<html class="loading" lang="id" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>@yield('title', 'Masuk') - SITOK (Sistem Informasi Tracking & Operasi Ketersediaan)</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('app-assets/images/ico/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"></noscript>

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/vendors.min.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap-extended.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/colors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/components.min.css') }}">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('custom-assets/css/style.css') }}">
    <!-- END: Custom CSS-->

    <style>
        :root {
            --sitok-blue: #10528b;
            --sitok-blue-dark: #0a365c;
            --sitok-blue-deep: #041426;
            --sitok-blue-light: #2b7bc0;
        }

        * {
            box-sizing: border-box;
        }

        body.auth-page {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            margin: 0;
            background-color: #06182c;
            position: relative;
            overflow-x: hidden;
            color: #ffffff;
        }

        /* Atmospheric blurred blue landscape backdrop */
        .auth-backdrop {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(43, 123, 192, 0.45) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 15%, rgba(16, 82, 139, 0.55) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 85%, rgba(10, 54, 92, 0.8) 0%, transparent 60%),
                linear-gradient(180deg, #1b4d7a 0%, #10528b 42%, #082947 75%, #041324 100%);
            overflow: hidden;
        }

        .auth-backdrop-mountains {
            position: absolute;
            inset: -20px;
            width: calc(100% + 40px);
            height: calc(100% + 40px);
            filter: blur(18px);
            opacity: 0.85;
            pointer-events: none;
        }

        .auth-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
    </style>
    @stack('styles')
</head>
<body class="auth-page">
    <div class="auth-backdrop">
        <svg class="auth-backdrop-mountains" viewBox="0 0 1440 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="skyGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#3a7db8"/>
                    <stop offset="50%" stop-color="#10528b"/>
                    <stop offset="100%" stop-color="#061b30"/>
                </linearGradient>
            </defs>
            <rect width="1440" height="900" fill="url(#skyGrad)"/>
            <path d="M0,480 Q240,340 480,430 T960,390 T1440,450 L1440,900 L0,900 Z" fill="#0d4270" opacity="0.7"/>
            <path d="M0,580 Q320,460 640,560 T1220,510 L1440,560 L1440,900 L0,900 Z" fill="#082b4a" opacity="0.85"/>
            <path d="M0,700 Q380,610 760,690 T1440,660 L1440,900 L0,900 Z" fill="#041526" opacity="0.95"/>
        </svg>
    </div>

    <main class="auth-wrapper">
        @yield('content')
    </main>

    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
    <!-- END: Vendor JS-->

    @stack('scripts')
</body>
</html>
