@extends('layouts.public')

@section('content')

<style>
    .contact-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5rem 0;
    }
    
    .contact-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        background: #fff;
    }
    
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .contact-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 1rem;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .btn-send {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: transform 0.2s ease;
    }
    
    .btn-send:hover {
        transform: scale(1.02);
        background: linear-gradient(135deg, #5568d3 0%, #6b3d92 100%);
        color: white;
    }
    
    .social-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .social-icon:hover {
        transform: translateY(-3px);
    }
</style>

<!-- Hero Section -->
<div class="contact-hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">تواصل معنا</h1>
        <p class="lead mb-0">نحن هنا للاستماع إلى آرائك واستفسارتك والإجابة على كل أسئلتك</p>
    </div>
</div>

<div class="container my-5">
    <!-- Contact Info Cards -->
    <div class="row mb-5">
        <!-- Phone Card -->
        <div class="col-lg-4 mb-4">
            <div class="contact-card shadow-sm p-4 h-100">
                <div class="contact-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">الهاتف</h5>
                <p class="text-center text-primary fw-bold mb-2">
                    <a href="tel:+966501234567" class="text-decoration-none">+966 50 123 4567</a>
                </p>
                <p class="small text-muted text-center">متاح من الأحد إلى الخميس<br>من 9 صباحاً إلى 5 مساءً</p>
            </div>
        </div>

        <!-- Email Card -->
        <div class="col-lg-4 mb-4">
            <div class="contact-card shadow-sm p-4 h-100">
                <div class="contact-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">البريد الإلكتروني</h5>
                <p class="text-center text-danger fw-bold mb-2">
                    <a href="mailto:info@example.com" class="text-decoration-none">info@example.com</a>
                </p>
                <p class="small text-muted text-center">سنرد على رسالتك<br>خلال 24 ساعة فقط</p>
            </div>
        </div>

        <!-- Location Card -->
        <div class="col-lg-4 mb-4">
            <div class="contact-card shadow-sm p-4 h-100">
                <div class="contact-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-2">العنوان</h5>
                <p class="text-center text-info fw-bold mb-2">
                    الرياض، السعودية
                </p>
                <p class="small text-muted text-center">منطقة النخيل<br>الرياض 12345</p>
            </div>
        </div>
    </div>



    <!-- Social Media Section -->
    <div class="text-center mt-5">
        <h5 class="fw-bold mb-4">تابعنا على وسائل التواصل الاجتماعي</h5>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="#" class="social-icon" style="background: #1877F2; color: white;" title="Facebook">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="#" class="social-icon" style="background: #1DA1F2; color: white;" title="Twitter">
                <i class="bi bi-twitter"></i>
            </a>
            <a href="#" class="social-icon" style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); color: white;" title="Instagram">
                <i class="bi bi-instagram"></i>
            </a>
            <a href="#" class="social-icon" style="background: #0A66C2; color: white;" title="LinkedIn">
                <i class="bi bi-linkedin"></i>
            </a>
            <a href="#" class="social-icon" style="background: #25D366; color: white;" title="WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="row mt-5">
        <div class="col-lg-8 offset-lg-2">
            <h5 class="fw-bold text-center mb-4">الأسئلة الشائعة</h5>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            كم من الوقت يستغرق الرد على استفساراتي؟
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            نسعى للرد على جميع الاستفسارات خلال 24 ساعة كحد أقصى. قد نرد أسرع حسب طبيعة الاستفسار.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            هل يمكنني الاتصال بكم مباشرة عبر الهاتف؟
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            نعم، يمكنك الاتصال بنا على الرقم المعروض أعلاه من الأحد إلى الخميس من 9 صباحاً إلى 5 مساءً.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            هل يمكنني الحصول على محتوى مخصص؟
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            نعم، يمكنك التواصل معنا لمناقشة احتياجاتك وسنرى كيف يمكننا مساعدتك.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
