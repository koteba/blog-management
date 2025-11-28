@extends('layouts.public')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-lg-8">
            <div class="card shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="text-center text-white">
                            <div class="mb-4">
                                <i class="bi bi-person-plus display-1 mb-3"></i>
                            </div>
                            <h4 class="mb-3 fw-bold">انضم لعالم المعرفة</h4>
                            <p class="mb-0">حصل على محتوى منسق ومقالات مختارة بعناية</p>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h4 class="card-title text-primary fw-bold">إنشاء حساب جديد</h4>
                                <p class="text-muted">انضم إلى نظام إدارة المحتوى</p>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form method="POST" action="{{ route('public.register') }}" novalidate>
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">الاسم</label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-lg @error('name') is-invalid @enderror" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">البريد الإلكتروني</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-3">
                                        <label class="form-label">كلمة المرور</label>
                                        <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12 col-sm-6 mb-3">
                                        <label class="form-label">تأكيد كلمة المرور</label>
                                        <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">إنشاء حساب</button>
                                </div>
                            </form>

                            <div class="mt-4 text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">العودة للموقع</a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">لديك حساب؟</a>
                                </div>
                                <p class="mt-3 small text-muted">بالتسجيل سيتم تعيينك كـ <strong>زائر</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
