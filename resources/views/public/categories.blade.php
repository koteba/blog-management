@extends('layouts.public')
@section('title', 'الأصناف')
@section('content')

<style>
    .categories-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4rem 0;
    }
    
    .category-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        background: #fff;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .category-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 1rem;
    }
</style>

<!-- Hero Section -->
<div class="categories-hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">أصناف المحتوى</h1>
        <p class="lead mb-0">تصفح المحتوى حسب الأصناف المختلفة</p>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if($categories->count())
                <div class="row g-4">
                    @foreach($categories as $category)
                        <div class="col-md-6 col-lg-4">
                            <div class="category-card shadow-sm p-4 h-100">
                                @php
                                    $colors = [
                                        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                                        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                                        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                                        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
                                        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
                                        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)'
                                    ];
                                    $colorIndex = $loop->index % count($colors);
                                @endphp
                                <div class="category-icon" style="background: {{ $colors[$colorIndex] }}; color: white;">
                                    <i class="bi bi-folder"></i>
                                </div>
                                <h5 class="card-title text-center fw-bold mb-2">{{ $category->name }}</h5>
                                @if($category->notes)
                                    <p class="text-center text-muted mb-3">{{ Str::limit($category->notes, 100) }}</p>
                                @endif
                                <div class="text-center">
                                    <a href="{{ route('blog.index', ['category' => $category->id]) }}" class="btn btn-outline-primary">
                                        عرض المقالات
                                    </a>
                                </div>
                                <div class="text-center mt-2">
                                    <small class="text-muted">
                                        {{ $category->posts()->where('status', 'published')->count() }} مقال
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-folder-x display-1 text-muted mb-3"></i>
                    <h4 class="text-muted">لا توجد أصناف متاحة حالياً</h4>
                    <p class="text-muted">سيتم إضافة أصناف جديدة قريباً</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">العودة للرئيسية</a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection