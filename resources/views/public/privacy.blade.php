@extends('layouts.public')

@section('content')

<style>
    .privacy-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5rem 0;
    }
    
    .section-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        background: #fff;
        margin-bottom: 2rem;
    }
    
    .section-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .section-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
</style>

<!-- Hero Section -->
<div class="privacy-hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">سياسة الخصوصية</h1>
        <p class="lead mb-0">نحن نحترم خصوصيتك ونلتزم بحماية بياناتك الشخصية</p>
        <small class="text-white-50 d-block mt-2">آخر تحديث: {{ date('d/m/Y') }}</small>
    </div>
</div>

<div class="container my-5">
    <!-- Introduction -->
    <div class="row mb-5">
        <div class="col-lg-8 offset-lg-2">
            <div class="section-card shadow-sm p-4">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h4 class="text-center fw-bold mb-3">مقدمة</h4>
                <p class="text-muted">
                    نحن في نظام إدارة المحتوى نقدر ثقتك بنا ونلتزم بحماية خصوصيتك. توضح هذه السياسة كيفية جمع واستخدام وحماية المعلومات التي تقدمها لنا عند استخدام موقعنا الإلكتروني وخدماتنا.
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4 mb-5">
        <!-- Data Collection -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <i class="bi bi-collection"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">المعلومات التي نجمعها</h5>
                <ul class="text-muted small">
                    <li>المعلومات الشخصية</li>
                    <li>معلومات الاستخدام</li>
                    <li>عنوان IP</li>
                    <li>ملفات تعريف الارتباط</li>
                </ul>
            </div>
        </div>
        
        <!-- Data Usage -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <i class="bi bi-gear"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">استخدام المعلومات</h5>
                <ul class="text-muted small">
                    <li>تحسين الخدمات</li>
                    <li>التواصل والتحديثات</li>
                    <li>تخصيص التجربة</li>
                    <li>تحليل الاستخدام</li>
                </ul>
            </div>
        </div>

        <!-- Data Protection -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333;">
                    <i class="bi bi-lock"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">حماية البيانات</h5>
                <ul class="text-muted small">
                    <li>تشفير البيانات</li>
                    <li>خوادم آمنة</li>
                    <li>وصول محدود</li>
                    <li>مراجعة دورية</li>
                </ul>
            </div>
        </div>

        <!-- User Rights -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333;">
                    <i class="bi bi-person-check"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">حقوقك</h5>
                <ul class="text-muted small">
                    <li>الوصول للبيانات</li>
                    <li>تصحيح المعلومات</li>
                    <li>حذف البيانات</li>
                    <li>إيقاف المعالجة</li>
                </ul>
            </div>
        </div>

        <!-- Cookies -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-cookie"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">ملفات الارتباط</h5>
                <p class="text-muted small text-center">
                    نستخدم ملفات تعريف الارتباط لتحسين تجربتك. يمكنك التحكم فيها من إعدادات المتصفح.
                </p>
            </div>
        </div>

        <!-- Contact -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <i class="bi bi-envelope"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">تواصل معنا</h5>
                <p class="text-muted small text-center mb-3">
                    لديك استفسارات حول سياسة الخصوصية؟
                </p>
                <div class="text-center">
                    <a href="{{ route('contact') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-chat-left-text me-1"></i>تواصل
                    </a>
                </div>
            </div>
        </div>
    </div>


</div>

@endsection