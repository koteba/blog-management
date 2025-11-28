@extends('layouts.public')

@section('content')

<style>
    .about-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5rem 0;
    }
    
    .about-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        background: #fff;
    }
    
    .about-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .value-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1rem;
        transition: transform 0.3s ease;
    }
    
    .value-card:hover .value-icon {
        transform: scale(1.1);
    }
    
    .btn-explore {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: transform 0.2s ease;
    }
    
    .btn-explore:hover {
        transform: scale(1.02);
        background: linear-gradient(135deg, #5568d3 0%, #6b3d92 100%);
        color: white;
    }
</style>

<!-- Hero Section -->
<div class="about-hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">عن موقعنا</h1>
        <p class="lead mb-0">منصة معرفية متخصصة في تقديم محتوى تعليمي منسق وموثوق بأعلى معايير الجودة</p>
    </div>
</div>

<div class="container my-5">
    <!-- Vision & Mission Section -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <div class="about-card shadow-sm p-4 h-100">
                <div class="value-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="bi bi-eye-fill"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-3">رؤيتنا</h5>
                <p class="text-center text-muted mb-0">توفير منصة معرفية شاملة تساعد الأفراد على تطوير مهاراتهم وزيادة معرفتهم في مختلف المجالات بطريقة سهلة وممتعة وفعّالة.</p>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="about-card shadow-sm p-4 h-100">
                <div class="value-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <i class="bi bi-target"></i>
                </div>
                <h5 class="card-title text-center fw-bold mb-3">مهمتنا</h5>
                <p class="text-center text-muted mb-0">تقديم محتوى تعليمي عالي الجودة ومنسق بعناية من قبل خبراء، مع التركيز على الفهم العميق والتطبيق العملي لكل موضوع.</p>
            </div>
        </div>
    </div>

    <!-- Core Values Section -->
    <section class="mb-5">
        <h2 class="h2 fw-bold mb-5 text-center">قيمنا الأساسية</h2>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <i class="bi bi-lightbulb-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-2">الابتكار</h6>
                    <p class="small text-muted mb-0">نسعى لتقديم محتوى حديث وطرق تعليمية مبتكرة تواكب تطورات العصر والتكنولوجيا الحديثة.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-2">الجودة</h6>
                    <p class="small text-muted mb-0">كل محتوى يمر بمراجعة دقيقة من قبل الخبراء لضمان أعلى معايير الصحة والدقة العلمية.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                        <i class="bi bi-hand-thumbs-up-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-2">التفاني</h6>
                    <p class="small text-muted mb-0">التزامنا المستمر بخدمة القارئ والمتعلم بكل احترافية واهتمام بتفاصيل تجربتهم.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Offer Section -->
    <div class="row mt-5">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow border-0 overflow-hidden">
                <div class="card-header bg-gradient p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h4 class="card-title mb-0 text-white fw-bold">
                        <i class="bi bi-book-fill me-2"></i>محتوانا المتنوع
                    </h4>
                </div>
                <div class="card-body p-5">
                    <p class="mb-4">يتضمن موقعنا مجموعة متنوعة من المقالات والدروس التعليمية التي تغطي مختلف المجالات والتخصصات. كل مقالة تُكتب بعناية فائقة لضمان وضوح المعلومات وسهولة الفهم.</p>
                    
                    <h5 class="fw-bold mb-3">نركز على توفير:</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i><strong>شروحات تفصيلية</strong></li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i><strong>أمثلة واقعية</strong></li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i><strong>تطبيقات عملية</strong></li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i><strong>تحديثات دورية</strong></li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i><strong>موثوقية عالية</strong></li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i><strong>سهولة الفهم</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action Section -->
    <div class="row mt-5">
        <div class="col-lg-8 offset-lg-2">
            <div class="text-center p-5 rounded" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); border: 2px solid rgba(102, 126, 234, 0.2);">
                <h3 class="fw-bold mb-3">انضم إلى مجتمعنا المتنامي</h3>
                <p class="text-muted mb-4">كن جزءاً من آلاف المتعلمين الذين يطورون مهاراتهم ويتوسعون معارفهم معنا كل يوم</p>
                @guest
                    <a href="{{ route('public.register.show') }}" class="btn btn-explore btn-lg text-white fw-bold">
                        <i class="bi bi-person-plus me-2"></i>إنشاء حساب مجاني الآن
                    </a>
                @else
                    <a href="{{ route('blog.index') }}" class="btn btn-explore btn-lg text-white fw-bold">
                        <i class="bi bi-book me-2"></i>استكشف جميع المقالات
                    </a>
                @endguest
            </div>
        </div>
    </div>
</div>

@endsection
