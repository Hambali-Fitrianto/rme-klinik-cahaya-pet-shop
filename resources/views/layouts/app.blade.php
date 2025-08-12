<!DOCTYPE html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template-no-customizer">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>RME Klinik Cahaya (Pet Shop)</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/assets/img/icons/icon.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
        rel="stylesheet" />

    @stack('prepand-style')
    @include('layouts.partials.styles')
    @stack('addon-style')
    <style>
        .bg-menu-theme {
            background-color: #469B59 !important;
            color: #FFFFFF !important;
        }

        .bg-menu-theme .menu-text {
            color: #FFFFFF !important;
        }

        .bg-menu-theme .menu-link,
        .bg-menu-theme .menu-horizontal-prev,
        .bg-menu-theme .menu-horizontal-next {
            color: #FFFFFF !important;
        }

        .bg-menu-theme .menu-item.active>.menu-link:not(.menu-toggle) {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .light-style .menu-vertical .menu-item.active>.menu-toggle,
        .light-style .menu-vertical .menu-item.open>.menu-toggle {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .menu-vertical .menu-item.open:not(.menu-item-closing)>.menu-link:after {
            color: #fff;
        }

        .menu-vertical .menu-item .menu-toggle::after {
            color: #fff;
        }

        .layout-wrapper:not(.layout-horizontal) .menu-vertical .menu-inner>.menu-item>.menu-sub>.menu-item>.menu-link::before {
            color: #fff !important;
        }

        .bg-menu-theme .menu-inner-shadow {
            background: transparent !important;
        }

        .sikado-header {
            background-color: #059D72;
            color: #fff !important;
        }

        .sikado-header h5 {
            margin: 0px;
            color: #fff !important;
        }
    </style>

    <!-- Helpers -->
    <script src="{{ asset('assets/assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    {{-- <script src="{{ asset('assets/assets/vendor/js/template-customizer.js') }}"></script> --}}
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/assets/js/config.js') }}"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            @include('layouts.partials.sidebar')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                @include('layouts.partials.navbar')

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    @yield('content')
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('layouts.partials.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    @stack('prepand-script')
    @include('layouts.partials.scripts')
    @stack('addon-script')
</body>

</html>
