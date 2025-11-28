@extends('layouts.public')
@section('title', 'الصفحة الرئيسية')
@section('content')

<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5rem 0;
    }
    
    .service-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        background: #fff;
    }
    
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .service-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1rem;
    }
</style>

<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">مرحباً بك في نظام إدارة المحتوى</h1>
        <p class="lead mb-0">منصة شاملة لإدارة المحتوى والمقالات بطريقة احترافية</p>
    </div>
</div>

<div class="container my-5">
    <!-- Services Cards -->
    <div class="row mb-5">
        <!-- Blog Card -->
        <div class="col-lg-4 mb-4">
            <div class="service-card shadow-sm p-4 h-100">
                <div class="service-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-journal-text"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">المدونة الرئيسية</h5>
                <p class="text-center text-muted mb-3">تصفح أحدث المقالات والمحتوى المنشور</p>
                <div class="text-center">
                    <a href="{{ route('blog.index') }}" class="btn btn-primary btn-lg">تصفح المدونة</a>
                </div>
            </div>
        </div>

        <!-- Categories Card -->
        <div class="col-lg-4 mb-4">
            <div class="service-card shadow-sm p-4 h-100">
                <div class="service-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <i class="bi bi-folder"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">إدارة الأصناف</h5>
                <p class="text-center text-muted mb-3">تنظيم المحتوى في أصناف مختلفة</p>
                <div class="text-center">
                    <a href="{{ route('categories.index') }}" class="btn btn-info btn-lg">تصفح الأصناف</a>
                </div>
            </div>
        </div>

        @auth
        <!-- Dashboard Card -->
        <div class="col-lg-4 mb-4">
            <div class="service-card shadow-sm p-4 h-100">
                <div class="service-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">لوحة التحكم</h5>
                <p class="text-center text-muted mb-3">الوصول إلى لوحة التحكم الكاملة</p>
                <div class="text-center">
                    <a href="{{ route('dashboard') }}" class="btn btn-danger btn-lg">دخول لوحة التحكم</a>
                </div>
            </div>
        </div>
        @else
        <!-- Login Card -->
        <div class="col-lg-4 mb-4">
            <div class="service-card shadow-sm p-4 h-100">
                <div class="service-icon" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333;">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">تسجيل الدخول</h5>
                <p class="text-center text-muted mb-3">سجل دخولك للوصول لجميع الميزات</p>
                <div class="text-center">
                    <a href="{{ route('login') }}" class="btn btn-warning btn-lg">تسجيل الدخول</a>
                </div>
            </div>
        </div>
        @endauth
    </div>
</div>

@endsection