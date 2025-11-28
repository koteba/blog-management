<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'موقعي')</title>
    <!-- Bootstrap 5 CDN (use RTL build or your compiled CSS if available) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Alexandria&display=swap');
        body{font-family: "Alexandria", system-ui, -apple-system, 'Segoe UI', Roboto, 'Noto Sans Arabic', 'Helvetica Neue', Arial;}
        .navbar-brand{font-weight:700}
        /* subtle background for public pages */
        body { background: #fbfcfe; }
        .public-register-illustration { background: linear-gradient(135deg,#eef6ff 0%, #ffffff 100%); }
        /* Enhanced navbar styling */
        .navbar-brand { font-size: 1.1rem; }
        .nav-link { transition: all 0.3s ease; }
        .nav-link:hover { color: #667eea !important; transform: translateY(-1px); }
        .btn { transition: all 0.3s ease; }
        .btn:hover { transform: translateY(-2px); }
        .btn-outline-primary:hover { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-color: #667eea; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .btn-primary:hover { background: linear-gradient(135deg, #5568d3 0%, #6b3d92 100%); }
        /* user profile styling */
        .user-profile-btn { display: flex; align-items: center; gap: 0.5rem; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        /* footer hover effects */
        .hover-white { transition: color 0.3s ease; }
        .hover-white:hover { color: white !important; transform: translateY(-1px); }
    </style>
    @stack('styles')
</head>
<body class="bg-white">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
                نظام إدارة المحتوى
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="{{ route('blog.index') }}">
                            المقالات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="{{ route('about') }}">
                            عن الموقع
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="{{ route('contact') }}">
                            تواصل
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>تسجيل الدخول
                        </a>
                        <a href="{{ route('public.register.show') }}" class="btn btn-primary btn-sm px-3 py-2">
                            <i class="bi bi-person-plus me-1"></i>إنشاء حساب
                        </a>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle user-profile-btn" type="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                                <span>{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <h6 class="dropdown-header">{{ auth()->user()->email }}</h6>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if(auth()->user()->hasRole('Visitor'))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                            <i class="bi bi-person-gear me-2"></i>تعديل الملف الشخصي
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i>لوحة التحكم
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-shield-lock me-2"></i>الأمان والخصوصية
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="mt-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <!-- Main Footer Content -->
            <div class="row py-5">
                <!-- Brand Section -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-white fw-bold mb-3">نظام إدارة المحتوى</h5>
                    <p class="text-white-50 mb-3">منصة شاملة لإدارة المحتوى والمقالات بطريقة عصرية وفعالة.</p>
                    <!-- Social Media -->
                    <div class="d-flex gap-2">
                        <a href="#" class="text-white-50 hover-white" title="Facebook">
                            <i class="bi bi-facebook fs-5"></i>
                        </a>
                        <a href="#" class="text-white-50 hover-white" title="Twitter">
                            <i class="bi bi-twitter fs-5"></i>
                        </a>
                        <a href="#" class="text-white-50 hover-white" title="LinkedIn">
                            <i class="bi bi-linkedin fs-5"></i>
                        </a>
                        <a href="#" class="text-white-50 hover-white" title="Instagram">
                            <i class="bi bi-instagram fs-5"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-white fw-bold mb-3">روابط سريعة</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white">الرئيسية</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('blog.index') }}" class="text-white-50 text-decoration-none hover-white">المقالات</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('public.categories.index') }}" class="text-white-50 text-decoration-none hover-white">الأقسام</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('about') }}" class="text-white-50 text-decoration-none hover-white">عن الموقع</a>
                        </li>
                    </ul>
                </div>

                <!-- Legal Links -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="text-white fw-bold mb-3">القوانين والسياسات</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('privacy') }}" class="text-white-50 text-decoration-none hover-white">سياسة الخصوصية</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('terms') }}" class="text-white-50 text-decoration-none hover-white">شروط الاستخدام</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('contact') }}" class="text-white-50 text-decoration-none hover-white">تواصل معنا</a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="text-white fw-bold mb-3">معلومات التواصل</h6>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-envelope text-white-50 me-2"></i>
                        <span class="text-white-50 small">info@example.com</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone text-white-50 me-2"></i>
                        <span class="text-white-50 small">+966 50 123 4567</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt text-white-50 me-2"></i>
                        <span class="text-white-50 small">الرياض، السعودية</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-top border-white-50 py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="text-white-50 small mb-0">
                            © {{ date('Y') }} نظام إدارة المحتوى. جميع الحقوق محفوظة.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-white-50 small mb-0">
                            <i class="bi bi-code-slash me-1"></i>Developed by Eng.Kotaiba
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
