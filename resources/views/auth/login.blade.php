<!DOCTYPE html>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="../../assets/" data-template="vertical-menu-template-no-customizer">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    {{-- <meta name="csrf-token" content="{{ csrf_token() }}" /> --}}

    <title>Login | RME Klinik Cahaya (Pet Shop)</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/assets/img/icons/icon.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/fonts/materialdesignicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Menu waves for no-customizer fix -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/node-waves/node-waves.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/css/rtl/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/css/rtl/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
    <!-- Vendor -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/@form-validation/umd/styles/index.min.css') }}" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/css/pages/page-auth.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('assets/assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/assets/js/config.js') }}"></script>
    <style>
        .bg-login {
            background-image: url("{{ asset('assets/assets/img/login/bg_login.png') }}");
        }

        .rme-kc-ps-login-card {
            max-width: 1016px !important;
        }

        .btn-sikado-login {
            background-color: #C664C1 !important;
            border-color: #C664C1 !important;
        }

        .btn-sikado-login:hover {
            background-color: #d37fcf !important;
            border-color: #d37fcf !important;
        }
    </style>
</head>

<body>
    <!-- Content -->

    <div class="position-relative">
        <div class="authentication-wrapper bg-login authentication-basic container-p-y">
            <div class="authentication-inner py-4 rme-kc-ps-login-card">
                {{-- <div class="card p-2"> --}}
                <div class="card p-2">
                    <div class="row">
                        <div class="col-lg-8 hidden-sm-down d-flex align-items-end justify-content-end">
                            <div class="">
                                <img src="{{ asset('assets/assets/img/login/kucing.png') }}" width="660"
                                    height="588" alt="">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card-body">
                                <div class="text-center">
                                    <img src="{{ asset('assets/assets/img/login/logo-rme-kc-ps.png') }}"
                                        class="img-fluid mx-auto d-block" alt="Logo"
                                        style="max-width: 200px; width: 100%; height: auto;">
                                </div>
                                <h4 class="mb-2">Login</h4>
                                <p class="mb-4">Gunakan username dan password anda untuk masuk!</p>

                                @error('failed')
                                    <div class="alert alert-warning alert-dismissible" role="alert">
                                        {{ $message }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @enderror

                                <form id="formAuthentication" class="mb-3" {{-- action="#" --}}
                                    action="{{ route('authtenticate') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="username" class="form-label fw-medium">Username</label>
                                        <input type="text" class="form-control" id="username" name="username"
                                            placeholder="Masukkan username Anda" autofocus>
                                    </div>

                                    <div class="mb-5">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label for="password" class="form-label fw-medium mb-0">Password</label>
                                            {{-- <a href="#" class="text-decoration-none"><small>Lupa
                                                    password?</small></a> --}}
                                            <a href="#" class="text-decoration-none"
                                                style="color: black; font-weight: normal;">
                                                <small>Lupa password?</small>
                                            </a>
                                        </div>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Masukkan password">
                                            <span class="input-group-text cursor-pointer">
                                                <i class="mdi mdi-eye-off-outline"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn d-grid w-100 text-white" type="submit"
                                            style="background-color: #517651; border-color: #517651;">
                                            Login
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <!-- /Login -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('assets/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/assets/js/pages-auth.js') }}"></script>

    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $(".alert").alert('close');
            }, 7000);
        });
        $("#formAuthentication").submit(function(e) {
            $('.btn-sikado-login').html('<div class="spinner-border spinner-border-sm" role="status"></div>');
            $('.btn-sikado-login').prop('disabled', true);
        });
    </script>
    <script>
        $(document).ready(function() {
            // Tangani klik pada ikon mata
            $('.input-group-text').on('click', function() {
                // Ambil elemen input password dan ikon
                const passwordField = $('#password');
                const passwordIcon = $(this).find('i');

                // Cek apakah tipe input password adalah 'password' atau 'text'
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text'); // Ubah tipe menjadi text
                    passwordIcon.removeClass('mdi-eye-off-outline').addClass(
                        'mdi-eye-outline'); // Ganti ikon
                } else {
                    passwordField.attr('type', 'password'); // Ubah tipe menjadi password
                    passwordIcon.removeClass('mdi-eye-outline').addClass(
                        'mdi-eye-off-outline'); // Kembalikan ikon
                }
            });
        });
    </script>
</body>

</html>
