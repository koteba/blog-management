@extends('layouts.app')
@section('content')

<style>
    .hero {
        background: linear-gradient(90deg, rgba(9,102,255,0.08), rgba(0,0,0,0.02)), url('{{ URL('assets/images/hero-bg.jpg') }}');
        background-size: cover;
        background-position: center;
        padding: 80px 0;
        /* make hero span full viewport width using calc to avoid layout side effects */
        position: relative;
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
    }
    .post-card img { height: 200px; object-fit: cover; }
    .featured-card img { height: 360px; object-fit: cover; }
    @media (max-width: 768px) { .featured-card img { height: 220px; } }
</style>

<header class="hero text-white">
    <div class="container text-center">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-10">
                <h1 class="display-5 fw-bold">مقالات مفيدة تُلهم وتعلم</h1>
                <p class="lead">محتوى مُختار بعناية لقرّاءنا — دروس، مقالات، ونصائح عملية قابلة للتطبيق.</p>
                <div class="mt-4">
                    <a href="{{ route('blog.index') }}" class="btn btn-lg btn-light me-2">تصفح المقالات</a>
                    <a href="{{ route('register') }}" class="btn btn-lg btn-outline-light">انشئ حسابًا مجانيًا</a>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            {{-- featured post --}}
            @if($posts->first())
                @php $f = $posts->first(); @endphp
                <article class="card featured-card mb-4 shadow-sm">
                    @if($f->featured_image)
                        <img src="{{ asset('storage/' . $f->featured_image) }}" class="card-img-top" alt="{{ $f->title }}">
                    @endif
                    <div class="card-body">
                        <h2 class="card-title">{{ Str::limit($f->title, 80) }}</h2>
                        <p class="text-muted small">{{ optional($f->category)->name ?? 'عام' }} • {{ $f->published_at?->diffForHumans() }}</p>
                        <p class="card-text">{{ Str::limit(strip_tags($f->excerpt ?: $f->content), 220) }}</p>
                        <a href="{{ route('blog.show', $f->slug) }}" class="btn btn-primary">اقرأ المقال</a>
                    </div>
                </article>
            @endif

            <div class="row g-4 justify-content-center">
                @forelse($posts->skip(1) as $post)
                    <div class="col-12 col-md-6">
                        <article class="card post-card h-100 shadow-sm text-center">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="{{ $post->title }}">
                            @endif
                            <div class="card-body d-flex flex-column align-items-center">
                                <h5 class="card-title">{{ Str::limit($post->title, 60) }}</h5>
                                <p class="text-muted small mb-2">{{ optional($post->category)->name ?? 'عام' }} • {{ $post->published_at?->diffForHumans() }}</p>
                                <p class="mb-3">{{ Str::limit(strip_tags($post->excerpt ?: $post->content), 110) }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-outline-primary">اقرأ المزيد</a>
                                    <small class="text-muted">{{ $post->views ?? 0 }} مشاهدة</small>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">لا توجد مقالات للعرض الآن.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary">عرض كل المقالات</a>
            </div>
        </div>
        <aside class="col-lg-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5>عن الموقع</h5>
                    <p class="text-muted small">نحن ننشر محتوى يهم القارئ ويساعده على التعلم وتطبيق المعرفة في العمل والحياة.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">انشئ حساب</a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-2">ابحث في الموقع</h6>
                    <form method="GET" action="{{ route('blog.index') }}">
                        <div class="input-group">
                            <input name="search" value="" class="form-control" placeholder="ابحث...">
                            <button class="btn btn-outline-secondary">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
        </aside>
    </div>
</main>

@endsection
