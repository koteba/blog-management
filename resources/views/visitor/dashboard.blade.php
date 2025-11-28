@extends('layouts.visitor')
@section('content')

<style>
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
    }
    
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 15px;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .recent-posts-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
</style>

<div class="page-content">
    <div class="container-fluid">
        
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-card p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-2">مرحباً بك، {{ $user->name }}!</h3>
                            <p class="mb-0 opacity-75">أهلاً بك في لوحة تحكم الزائر. يمكنك تصفح المحتوى والمقالات المتاحة.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="me-3">
                                    <small class="d-block opacity-75">عضو منذ</small>
                                    <strong>{{ $user->created_at->format('M Y') }}</strong>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-circle p-3">
                                    <i class="bi bi-person-circle fs-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <h4 class="fw-bold text-primary">{{ $totalPosts }}</h4>
                        <p class="text-muted mb-0">إجمالي المقالات</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                            <i class="bi bi-folder"></i>
                        </div>
                        <h4 class="fw-bold text-info">{{ $totalCategories }}</h4>
                        <p class="text-muted mb-0">الأصناف المتاحة</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h4 class="fw-bold text-danger">زائر</h4>
                        <p class="text-muted mb-0">نوع الحساب</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h4 class="fw-bold text-warning">{{ $user->created_at->diffForHumans() }}</h4>
                        <p class="text-muted mb-0">تاريخ الانضمام</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card recent-posts-card">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h5 class="card-title mb-0">الإجراءات السريعة</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('blog.index') }}" class="btn btn-outline-primary w-100 py-3">
                                    <i class="bi bi-journal-text me-2"></i>
                                    تصفح المقالات
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('public.categories.index') }}" class="btn btn-outline-info w-100 py-3">
                                    <i class="bi bi-folder me-2"></i>
                                    عرض الأصناف
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('profile.edit') }}" class="btn btn-outline-success w-100 py-3">
                                    <i class="bi bi-person-gear me-2"></i>
                                    تعديل الملف الشخصي
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 py-3">
                                    <i class="bi bi-house me-2"></i>
                                    الصفحة الرئيسية
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Posts -->
        @if($recentPosts->count())
        <div class="row">
            <div class="col-12">
                <div class="card recent-posts-card">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">أحدث المقالات</h5>
                            <a href="{{ route('blog.index') }}" class="btn btn-sm btn-outline-primary">عرض الكل</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($recentPosts as $post)
                            <div class="col-md-6 col-lg-4">
                                <div class="card border-0 bg-light h-100">
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="{{ $post->title }}">
                                    @endif
                                    <div class="card-body">
                                        <h6 class="card-title">{{ Str::limit($post->title, 50) }}</h6>
                                        <p class="card-text small text-muted">
                                            {{ optional($post->category)->name ?? 'عام' }} • 
                                            {{ $post->published_at?->diffForHumans() }}
                                        </p>
                                        <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection