<!doctype html>
<html lang="ar" dir="rtl" data-layout="twocolumn" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Sign Up | Velzon - Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ URL('assets/images/favicon.ico') }}">

    <link href="{{ URL('assets/css/bootstrap-rtl.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ URL('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ URL('assets/css/app-rtl.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ URL('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Alexandria&display=swap');

        body {
            font-family: "Alexandria", sans-serif;
            . font-size: 18px;
            margin-bottom: 0;
            font-weight: 400;
        }
    </style>
</head>

<body>

    <!-- auth-page wrapper -->
    <div class="auth-page-wrapper auth-bg-cover py-5 d-flex justify-content-center align-items-center min-vh-100">
        <div class="bg-overlay"></div>
        <!-- auth-page content -->
        <div class="auth-page-content overflow-hidden pt-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card overflow-hidden m-0">
                            <div class="row justify-content-center g-0">
                                <div class="col-lg-6">
                                    <div class="p-lg-5 p-4 auth-one-bg h-100">
                                        <div class="bg-overlay"></div>
                                        <div class="position-relative h-100 d-flex flex-column">
                                            <div class="mb-4">
                                                <h3 class="text-white fw-bold">نظام إدارة المحتوى</h3>
                                            </div>
                                            <div class="mt-auto">
                                                <div class="mb-3">
                                                    <i class="ri-double-quotes-l display-4 text-success"></i>
                                                </div>

                                                <div id="qoutescarouselIndicators" class="carousel slide"
                                                    data-bs-ride="carousel">
                                                    <div class="carousel-indicators">
                                                        <button type="button"
                                                            data-bs-target="#qoutescarouselIndicators"
                                                            data-bs-slide-to="0" class="active" aria-current="true"
                                                            aria-label="Slide 1"></button>
                                                        <button type="button"
                                                            data-bs-target="#qoutescarouselIndicators"
                                                            data-bs-slide-to="1" aria-label="Slide 2"></button>
                                                        <button type="button"
                                                            data-bs-target="#qoutescarouselIndicators"
                                                            data-bs-slide-to="2" aria-label="Slide 3"></button>
                                                    </div>
                                                    <div class="carousel-inner text-center text-white-50 pb-5">
                                                        <div class="carousel-item active">
                                                            <p class="fs-15 fst-italic">"نظام إدارة محتوى احترافي وسهل الاستخدام"</p>
                                                        </div>
                                                        <div class="carousel-item">
                                                            <p class="fs-15 fst-italic">"منصة شاملة لإدارة المقالات والمحتوى"</p>
                                                        </div>
                                                        <div class="carousel-item">
                                                            <p class="fs-15 fst-italic">"تصميم عصري وواجهة مستخدم بسيطة"</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end carousel -->

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="p-lg-5 p-4">
                                        <div>
                                            <h5 class="text-primary">تسجيل الدخول</h5>
                                            <p class="text-muted">ادخل بياناتك للوصول إلى نظام إدارة المحتوى.</p>
                                        </div>

                                        <div class="mt-4">
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                @foreach ($errors->all() as $error)
                                                    <p class="mb-0">{{ $error }}</p>
                                                @endforeach
                                            </div>
                                        @endif
                                        
                                        @if (session('success'))
                                            <div class="alert alert-success">
                                                {{ session('success') }}
                                            </div>
                                        @endif
                                        
                                        <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">البريد الإلكتروني</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">كلمة المرور</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="أدخل كلمة المرور" required>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary w-100" type="submit">تسجيل الدخول</button>
    </div>
</form>

                                            <div class="mt-4 text-center">
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">العودة للموقع</a>
                                                    <a href="{{ route('public.register.show') }}" class="btn btn-outline-primary btn-sm">إنشاء حساب</a>
                                                </div>
                                            </div>

                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->

                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->


    </div>
    <!-- end auth-page-wrapper -->

    <!-- JAVASCRIPT -->
    <script src="{{ URL('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ URL('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ URL('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ URL('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ URL('assets/js/plugins.js') }}"></script>

    <!-- validation init -->
    <script src="{{ URL('assets/js/pages/form-validation.init.js') }}"></script>
    <!-- password create init -->
    <script src="{{ URL('assets/js/pages/passowrd-create.init.js') }}"></script>

    <script>
        // الحصول على العناصر
        const passwordInput = document.getElementById('password-input');
        const passwordToggle = document.getElementById('password-addon');

        // إضافة الحدث عند النقر على الأيقونة
        passwordToggle.addEventListener('click', function() {
            // تغيير نوع الإدخال بين 'password' و 'text'
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.querySelector('i').classList.remove('ri-eye-fill');
                passwordToggle.querySelector('i').classList.add('ri-eye-off-fill');
            } else {
                passwordInput.type = 'password';
                passwordToggle.querySelector('i').classList.remove('ri-eye-off-fill');
                passwordToggle.querySelector('i').classList.add('ri-eye-fill');
            }
        });
    </script>
</body>

</html>
