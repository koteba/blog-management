@extends('layouts.public')

@section('content')

<style>
    .terms-hero {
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
<div class="terms-hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">شروط الاستخدام</h1>
        <p class="lead mb-0">القواعد والشروط التي تحكم استخدام موقعنا وخدماتنا</p>
        <small class="text-white-50 d-block mt-2">آخر تحديث: {{ date('d/m/Y') }}</small>
    </div>
</div>

<div class="container my-5">
    <!-- Introduction -->
    <div class="row mb-5">
        <div class="col-lg-8 offset-lg-2">
            <div class="section-card shadow-sm p-4">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-file-text"></i>
                </div>
                <h4 class="text-center fw-bold mb-3">مقدمة</h4>
                <p class="text-muted">
                    مرحباً بك في نظام إدارة المحتوى. باستخدامك لموقعنا وخدماتنا، فإنك توافق على الالتزام بهذه الشروط والأحكام. يرجى قراءة هذه الشروط بعناية قبل استخدام خدماتنا.
                </p>
            </div>
        </div>
    </div>

    <!-- Main Terms Grid -->
    <div class="row g-4 mb-5">
        <!-- Accept Terms -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <i class="bi bi-person-check"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">قبول الشروط</h5>
                <ul class="text-muted small">
                    <li>الموافقة على الشروط</li>
                    <li>الالتزام بالقوانين</li>
                    <li>الاستخدام المسؤول</li>
                    <li>احترام حقوق الآخرين</li>
                </ul>
            </div>
        </div>
        
        <!-- Prohibited Use -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <i class="bi bi-shield-x"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">الاستخدام المحظور</h5>
                <ul class="text-muted small">
                    <li>المحتوى المسيء</li>
                    <li>انتهاك حقوق الملكية</li>
                    <li>محاولة الاختراق</li>
                    <li>الرسائل المزعجة</li>
                </ul>
            </div>
        </div>

        <!-- Intellectual Property -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333;">
                    <i class="bi bi-copyright"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">الملكية الفكرية</h5>
                <ul class="text-muted small">
                    <li>حقوق الطبع محفوظة</li>
                    <li>عدم النسخ بدون إذن</li>
                    <li>احترام العلامات</li>
                    <li>الإبلاغ عن الانتهاكات</li>
                </ul>
            </div>
        </div>

        <!-- Responsibility -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">المسؤولية</h5>
                <ul class="text-muted small">
                    <li>الخدمة "كما هي"</li>
                    <li>عدم ضمان الأضرار</li>
                    <li>أمان الحساب</li>
                    <li>الإبلاغ الفوري</li>
                </ul>
            </div>
        </div>

        <!-- Modifications -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">تعديل الشروط</h5>
                <p class="text-muted small text-center">
                    نحتفظ بالحق في تعديل هذه الشروط. سيتم إشعار المستخدمين بأي تغييرات.
                </p>
            </div>
        </div>

        <!-- Contact -->
        <div class="col-lg-4 col-md-6">
            <div class="section-card shadow-sm p-4 h-100">
                <div class="section-icon mx-auto" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <i class="bi bi-question-circle"></i>
                </div>
                <h5 class="fw-bold mb-3 text-center">أسئلة؟</h5>
                <p class="text-muted small text-center mb-3">
                    لديك استفسارات حول شروط الاستخدام؟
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