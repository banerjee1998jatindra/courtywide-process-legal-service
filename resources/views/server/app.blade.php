<?php
$userInfo = App\Models\ProcessServer::where('id', session('server_id'))->first();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Process Serving</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('js/select.dataTables.min.css') }}">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <!-- endinject -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <!---------Bootstrap CDN------------>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <!-- toaster -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css"
        integrity="sha256-FdatTf20PQr/rWg+cAKfl6j4/IY3oohFAJ7gVC3M34E=" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/bootstrap-datetimepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2-bootstrap4.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" defer></script>
    <link rel="stylesheet"
        href=
"https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.24/themes/smoothness/jquery-ui.css" />
    <link rel="stylesheet" href="{{ asset('css/jquery.datetimepicker.min.css') }}">
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/server/custom.css') }}">
    <script src="https://unpkg.com/pdf-lib/dist/pdf-lib.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/vue@3.2.2"></script>

    <style>
        .select2-container--default .select2-selection--single {
            padding-top: 10px;
            height: 2.875rem;
        }

        /* CSS for the loader */
        .loader {
            pointer-events: none;
            width: 100%;
            /* Cover the full width of the page */
            height: 100%;
            /* Cover the full height of the page */
            position: fixed;
            /* Keep the loader in a fixed position */
            top: 0;
            left: 0;
            background: rgba(255, 255, 255, 1);
            /* Semi-transparent white background */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            /* Ensure it's on top of other elements */
        }

        .loader::after {
            content: "";
            width: 60px;
            height: 60px;
            border: 5px solid transparent;
            border-color: #EBE8E3;
            border-top-color: #4b49ac;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }
        .hide_unhide{
            position: absolute;
            right: 20px;
            top: 42px
        }
        .partner-class{
            padding-left: 20px;
        }
    </style>
    @yield('custom_css')

    <script src="//d2wy8f7a9ursnm.cloudfront.net/v7/bugsnag.min.js"></script>
    <script type="module">
        import BugsnagPerformance from '//d2wy8f7a9ursnm.cloudfront.net/v1/bugsnag-performance.min.js'
        Bugsnag.start({ apiKey: '{{ env('BUGSNAG_FRONT_API_KEY') }}' })
        BugsnagPerformance.start({ apiKey: '{{ env('BUGSNAG_FRONT_API_KEY') }}' })
    </script>
</head>

<body class="sidebar-icon-only">
    <div class="loader"></div>
    <div class="container-scroller">
        <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand brand-logo mr-5" href="{{ route('server_dashboard') }}">
                    <h4 class="mt-3"> Countrywide Process</h4>
                </a>
                <a class="navbar-brand brand-logo-mini" href="{{ route('server_dashboard') }}"><img
                        src="https://countrywideprocess.com/new_front_assets/images/favicon2.png" alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class="icon-menu"></span>
                </button>
                <ul class="navbar-nav mr-lg-2">
                    <li class="nav-item nav-search d-none d-lg-block">
                        <div class="input-group">
                            <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                                <span class="input-group-text" id="search">
                                    <i class="icon-search"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now"
                                aria-label="search" aria-describedby="search">
                        </div>
                    </li>
                </ul>
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item nav-profile dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                            <img src="{{ asset('images/faces/face28.jpg') }}" alt="profile" />
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown dashboard_menu"
                            aria-labelledby="profileDropdown">
                            <div class="row">
                                <div class="col-md-12">
                                        <div class="row align-items-center">
                                            <div class="col-md-6 col-6">
                                                <a href="#">
                                                    <div class="user-img d-flex justify-content-start align-items-center">
                                                        <img src="{{asset('images/faces/face28.jpg')}}" alt="img" />
                                                        <span>Admin</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-6 col-6 text-right">
                                                <a href="#">
                                                    <div class="d-flex align-items-center justify-content-end dashboard-logo">
                                                        <img src="{{ asset('images/favicon2.png') }}" alt="logo">
                                                        <strong>Apmaas</strong>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-lg-3 col-4">
                                                <a href="{{ route('server_dashboard') }}">
                                                    <div class="dashboard-menu-icon">
                                                        <img src="{{ asset('images/home-icon.png') }}" alt="icon" />
                                                        <span>Home</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-3 col-4">
                                                <a href="{{ route('server_profile') }}">
                                                    <div class="dashboard-menu-icon">
                                                        <img src="{{ asset('images/settings.png') }}">
                                                        <span>Settings</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-12 text-center">
                                                <a href="{{ route('server_logout') }}" class="btn btn-primary btn-sm w-100" value="Submit">Log Out</a>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                    data-toggle="offcanvas">
                    <span class="icon-menu"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">

            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('server_dashboard') }}">
                            <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/dashboard.png') }}">
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('server_affiliates') }}">
                            <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/user.png') }}">
                            <span class="menu-title">Affiliates</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('incoming_server_orders') }}">
                            <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/incoming.png') }}">
                            <span class="menu-title">Incoming Orders</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pending_server_orders') }}">
                            <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/pending.png') }}">
                            <span class="menu-title">Pending Orders</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('executed_server_orders') }}">
                            <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/executed.png') }}">
                            <span class="menu-title">Executed Orders</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('closed_server_orders') }}">
                            <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/close.png') }}">
                            <span class="menu-title">Closed Orders</span>
                        </a>
                    </li>

                </ul>
            </nav>

            @yield('content')


            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('js/dataTables.select.min.js') }}"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('js/template.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/Chart.roundedBarCharts.js') }}"></script>
    <!-- End custom js for this page-->
    <script src="{{ asset('js/client/form.js') }}"></script>
    <script src="//cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.polyfills.min.js"></script>
    <script>
        // Wait for the page to fully load
        window.addEventListener('load', function() {
            // Select the loader element
            const loader = document.querySelector('.loader');
            // Hide the loader
            loader.style.display = 'none';
        });
    </script>

    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true
        }

        @if (Session::has('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (Session::has('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (Session::has('info'))
            toastr.info("{{ session('info') }}");
        @endif

        @if (Session::has('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>


    <script src="{{ asset('js/server/jquery.datetimepicker.min.js') }}"></script>
    <script src="{{ asset('js/cleave.min.js') }}"></script>
    <script src="{{ asset('js/cleave-phone.us.js') }}"></script>


    @yield('custom_js')

</body>

</html>
