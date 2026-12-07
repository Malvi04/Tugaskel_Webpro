<!DOCTYPE html>
<html class="loading" lang="id" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SITOK</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('app-assets/images/ico/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/selects/select2.min.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap-extended.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/colors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/components.min.css') }}">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/vertical-menu-modern.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/vertical-overlay-menu.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-gradient.min.css') }}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('custom-assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('custom-assets/css/glassmorphism.css') }}?v={{ filemtime(public_path('custom-assets/css/glassmorphism.css')) }}">
    <!-- END: Custom CSS-->

    <style>
        .card {
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border: none;
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 1.2rem 1.5rem;
        }
        .card-title {
            font-weight: 600;
            margin-bottom: 0;
            color: #2c3e50;
        }
        .table thead th {
            border-top: none;
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table td {
            vertical-align: middle;
        }
        .badge {
            font-weight: 600;
            padding: 0.4em 0.7em;
            letter-spacing: 0.3px;
        }
        .brand-text {
            font-family: 'Montserrat', sans-serif;
        }
        .btn {
            border-radius: 5px;
            font-weight: 500;
        }
        .form-control {
            border-radius: 5px;
        }
        .pagination {
            margin-bottom: 0;
        }
    </style>
    @stack('styles')
</head>
<body class="vertical-layout vertical-menu-modern 2-columns menu-expanded fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <!-- Ambient Glassmorphism Orbs -->
    <div class="glass-ambient-orbs">
        <div class="glass-orb glass-orb-1"></div>
        <div class="glass-orb glass-orb-2"></div>
        <div class="glass-orb glass-orb-3"></div>
    </div>

    <!-- Header Navbar -->
    @include('layouts.partials.navbar')

    <!-- Sidebar Menu -->
    @include('layouts.partials.sidebar')

    <!-- Main Content Area -->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row mb-2">
                <div class="content-header-left col-md-7 col-12 mb-1">
                    <h2 class="content-header-title mb-0 font-weight-bold" style="letter-spacing: -0.02em;">@yield('page_title', 'Dashboard')</h2>
                    @hasSection('page_subtitle')
                        <p class="text-muted mb-0 font-small-3 mt-25">@yield('page_subtitle')</p>
                    @else
                        <div class="row breadcrumbs-top mt-25">
                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb font-small-2 p-0 mb-0 bg-transparent">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                                    @yield('breadcrumb')
                                </ol>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="content-header-right col-md-5 col-12 text-md-right align-self-center">
                    @yield('page_actions')
                </div>
            </div>

            <div class="content-body">
                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <i class="feather icon-check-circle mr-1"></i>
                        <strong>Berhasil!</strong> {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <i class="feather icon-alert-triangle mr-1"></i>
                        <strong>Terjadi Kesalahan!</strong> {{ session('error') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <i class="feather icon-alert-circle mr-1"></i>
                        <strong>Perhatian:</strong> {{ session('warning') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible mb-2" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <i class="feather icon-alert-triangle mr-1"></i>
                        <strong>Validasi Gagal:</strong>
                        <ul class="mb-0 mt-50 pl-2">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- Footer -->
    @include('layouts.partials.footer')

    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
    <!-- END: Vendor JS-->

    <script src="{{ asset('app-assets/js/core/app-menu.js') }}"></script>
    <script src="{{ asset('app-assets/js/core/app.js') }}"></script>

    <script>
        $(document).on('show.bs.modal', '.modal', function () {
            if (this.parentNode !== document.body) {
                document.body.appendChild(this);
            }
        });

        // Global Indonesian Currency (Rp) Input Formatter
        (function () {
            function parseIndonesianToRaw(formattedStr) {
                if (!formattedStr) return '';
                const withoutDots = String(formattedStr).replace(/\./g, '');
                const cleaned = withoutDots.replace(/[^\d,]/g, '');
                if (cleaned === '') return '';

                const commaIdx = cleaned.indexOf(',');
                let intPart = commaIdx >= 0 ? cleaned.slice(0, commaIdx) : cleaned;
                let decPart = commaIdx >= 0 ? cleaned.slice(commaIdx + 1).replace(/,/g, '').slice(0, 2) : null;

                intPart = intPart.replace(/^0+(?=\d)/, '');
                if (intPart === '' && decPart !== null) intPart = '0';

                if (decPart !== null && decPart !== '') {
                    return `${intPart}.${decPart}`;
                }
                return intPart;
            }

            function formatIndonesianInput(str, preserveTrailingComma = false) {
                if (str === null || str === undefined) return '';
                const cleaned = String(str).replace(/[^\d,]/g, '');
                if (cleaned === '') return '';

                const commaIdx = cleaned.indexOf(',');
                let intPart = commaIdx >= 0 ? cleaned.slice(0, commaIdx) : cleaned;
                let decPart = commaIdx >= 0 ? cleaned.slice(commaIdx + 1).replace(/,/g, '').slice(0, 2) : null;

                intPart = intPart.replace(/^0+(?=\d)/, '');
                if (intPart === '' && commaIdx >= 0) intPart = '0';
                if (intPart === '') intPart = '0';

                const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                if (commaIdx >= 0 && (preserveTrailingComma || (decPart && decPart.length > 0))) {
                    return `${formattedInt},${decPart || ''}`;
                }
                return formattedInt;
            }

            function initialNumericToIndonesian(val) {
                if (val === null || val === undefined) return '';
                const raw = String(val).trim();
                if (raw === '') return '';

                if (/^\d+(\.\d+)?$/.test(raw)) {
                    let [intPart, decPart] = raw.split('.');
                    intPart = intPart.replace(/^0+(?=\d)/, '') || '0';
                    const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    if (decPart !== undefined) {
                        decPart = decPart.replace(/0+$/, '').slice(0, 2);
                        if (decPart.length > 0) {
                            return `${formattedInt},${decPart}`;
                        }
                    }
                    return formattedInt;
                }

                return formatIndonesianInput(raw, false);
            }

            function getHiddenTarget(el) {
                const targetId = el.getAttribute('data-currency-target');
                if (targetId) {
                    return document.getElementById(targetId);
                }
                const group = el.closest('.input-group');
                if (group) {
                    return group.querySelector('input[type="hidden"]');
                }
                return null;
            }

            function syncCurrencyInput(el, isUserInput = false) {
                const oldVal = el.value;
                const oldCursor = el.selectionStart;

                const hasComma = isUserInput ? oldVal.includes(',') : false;
                const formatted = isUserInput
                    ? formatIndonesianInput(oldVal, hasComma)
                    : initialNumericToIndonesian(oldVal);
                const rawNumeric = parseIndonesianToRaw(formatted);

                if (el.value !== formatted) {
                    el.value = formatted;
                    if (isUserInput && typeof oldCursor === 'number') {
                        const tokensBefore = oldVal.slice(0, oldCursor).replace(/[^\d,]/g, '').length;
                        let newCursor = 0;
                        let seen = 0;
                        while (newCursor < formatted.length && seen < tokensBefore) {
                            if (/[\d,]/.test(formatted[newCursor])) {
                                seen++;
                            }
                            newCursor++;
                        }
                        el.setSelectionRange(newCursor, newCursor);
                    }
                }

                const hidden = getHiddenTarget(el);
                if (hidden) {
                    hidden.value = rawNumeric;
                }
            }

            window.initCurrencyInputs = function (root = document) {
                root.querySelectorAll('.currency-input').forEach(el => {
                    syncCurrencyInput(el, false);
                });
            };

            window.setCurrencyInputValue = function (el, value) {
                if (!el) return;
                el.value = value !== null && value !== undefined ? String(value) : '';
                syncCurrencyInput(el, false);
            };

            document.addEventListener('DOMContentLoaded', function () {
                window.initCurrencyInputs(document);
            });

            // Capture phase so hidden input is updated before inline oninput handlers run
            document.addEventListener('input', function (e) {
                if (e.target && e.target.classList && e.target.classList.contains('currency-input')) {
                    syncCurrencyInput(e.target, true);
                }
            }, true);
        })();
    </script>

    @stack('scripts')
</body>
</html>
