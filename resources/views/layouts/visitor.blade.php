<!doctype html>
<html lang="ar" dir="rtl" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>لوحة تحكم الزائر | نظام إدارة المحتوى</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="نظام إدارة المحتوى الاحترافي" name="description" />
    <meta content="Themesbrand" name="author" />
    <link rel="shortcut icon" href="{{ URL('assets/images/favicon.ico') }}">

    <link href="{{ URL('assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL('assets/bootstrap-icons-1.10.5/font/bootstrap-icons.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL('assets/libs/swiper/swiper-bundle.min.css') }}" rel="stylesheet" type="text/css" />

    <script src="{{ URL('assets/js/layout.js') }}"></script>
    <link href="{{ URL('assets/css/bootstrap-rtl.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL('assets/css/app-rtl.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ URL('assets/js/sweetalert.min.js') }}"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Alexandria&display=swap');
        body {
            font-family: "Alexandria", sans-serif;
            font-size: 18px;
            margin-bottom: 0;
            font-weight: 400;
        }
        
        /* تخطيط بدون شريط جانبي */
        body {
            margin: 0;
            padding: 0;
        }
        
        #layout-wrapper {
            margin-left: 0 !important;
            width: 100% !important;
        }
        
        .main-content {
            margin-left: 0 !important;
            margin-right: 0 !important;
            width: 100% !important;
            min-height: calc(100vh - 70px);
        }
        
        #page-topbar {
            position: fixed;
            top: 0;
            left: 0 !important;
            right: 0;
            width: 100% !important;
            z-index: 1000;
        }
        
        .page-content {
            padding-top: 90px;
            width: 100%;
        }
        
        .container-fluid {
            max-width: 100%;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
        
        .navbar-header {
            width: 100%;
            padding: 0 1rem;
        }
        
        .layout-width {
            width: 100% !important;
            max-width: none !important;
        }
        
        .footer {
            width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            position: relative;
            left: 0;
            right: 0;
        }
        
        .footer .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
        
        .footer .row {
            width: 100%;
            margin: 0;
        }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="{{ route('home') }}" class="logo logo-dark">
                                <span class="logo-lg">
                                    <h4 class="mb-0 text-primary">نظام إدارة المحتوى</h4>
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                                data-toggle="fullscreen">
                                <i class="bi bi-arrows-fullscreen"></i>
                            </button>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button"
                                class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                                <i class="bi bi-moon"></i>
                            </button>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <a href="{{ route('home') }}" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" title="الصفحة الرئيسية">
                                <i class="bi bi-house"></i>
                            </a>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user"
                                        src="{{ URL('assets/images/users/avatar-1.jpg') }}" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ auth()->user()->name }}</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ auth()->user()->getRoleNames()->first() }}</span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <h6 class="dropdown-header">مرحباً {{ auth()->user()->name }}!</h6>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">الملف الشخصي</span>
                                </a>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">تسجيل الخروج</span>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="main-content">
            @yield('content')

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © نظام إدارة المحتوى.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Developed by Eng.Kotaiba
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ URL('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ URL('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ URL('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ URL('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ URL('assets/js/plugins.js') }}"></script>
    <script src="{{ URL('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ URL('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ URL('assets/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ URL('assets/libs/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ URL('assets/js/pages/dashboard-ecommerce.init.js') }}"></script>
    <script src="{{ URL('assets/js/app.js') }}"></script>
</body>
</html>