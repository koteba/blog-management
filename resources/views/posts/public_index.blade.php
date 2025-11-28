@extends('layouts.public')
@section('title', 'المدونة')
@section('content')

<style>
    .blog-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4rem 0;
    }
</style>

<!-- Hero Section -->
<div class="blog-hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">مدونتنا</h1>
        <p class="lead mb-0">مقالات مفيدة ومحتوى متنوع لتناسب قرّاءنا</p>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('blog.index') }}" class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">البحث</label>
                            <input name="search" value="{{ request('search') }}" type="search" class="form-control" placeholder="ابحث في المقالات...">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label text-muted small">القسم</label>
                            <select name="category" class="form-select">
                                <option value="">كل الأقسام</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label text-muted small">الترتيب</label>
                            <select name="sort" class="form-select">
                                <option value="latest" {{ request('sort')!='popular' ? 'selected' : '' }}>الأحدث</option>
                                <option value="popular" {{ request('sort')=='popular' ? 'selected' : '' }}>الأكثر قراءة</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label text-muted small">&nbsp;</label>
                            <button class="btn btn-primary w-100" type="submit">
                                <i class="bi bi-search me-1"></i>تصفية
                            </button>
                        </div>
                    </form>
                </div>
            </div>

    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}" class="card-img-top object-fit-cover" style="height:180px;" alt="{{ $post->title }}">
                    @else
                        <div class="bg-light" style="height:180px; display:flex; align-items:center; justify-content:center;">
                            <span class="text-muted">لا توجد صورة</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ Str::limit($post->title, 60) }}</h5>
                        <p class="card-text text-muted small mb-2">{{ optional($post->category)->name ?? 'عام' }} • بواسطة {{ optional($post->user)->name ?? 'كاتب' }} • {{ $post->published_at?->diffForHumans() }}</p>
                        <p class="card-text mb-3">{{ Str::limit(strip_tags($post->excerpt ?: $post->content), 120) }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary">اقرأ المزيد</a>
                            <small class="text-muted">{{ $post->views ?? 0 }} مشاهدة</small>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">لم يتم العثور على مقالات للمعاينة.</div>
            </div>
        @endforelse
    </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
