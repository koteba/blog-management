@extends('layouts.public')
@section('content')

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-5">
                    <header class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary me-2">{{ optional($post->category)->name ?? 'عام' }}</span>
                            <small class="text-muted">{{ $post->published_at?->format('d M Y') }}</small>
                        </div>
                        <h1 class="display-5 fw-bold text-dark mb-3">{{ $post->title }}</h1>
                        <div class="d-flex align-items-center text-muted">
                            <i class="bi bi-person-circle me-2"></i>
                            <span class="me-3">{{ optional($post->user)->name ?? 'كاتب' }}</span>
                            <i class="bi bi-eye me-2"></i>
                            <span>{{ $post->views ?? 0 }} مشاهدة</span>
                        </div>
                    </header>

                    @if($post->featured_image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $post->featured_image) }}" class="img-fluid rounded-3 shadow" alt="{{ $post->title }}" style="object-fit:cover; width:100%; max-height:400px;">
                        </div>
                    @endif

                    <article class="fs-5 lh-lg text-dark">
                        {!! $post->content !!}
                    </article>

                    <hr class="my-4">
                    
                    <!-- Share Section -->
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 text-muted">شارك هذا المقال:</h6>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-twitter"></i> Twitter
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . request()->url()) }}" target="_blank" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                            <button class="btn btn-outline-secondary btn-sm" onclick="copyToClipboard('{{ request()->url() }}')">
                                <i class="bi bi-link-45deg"></i> نسخ الرابط
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments section -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="bi bi-chat-dots me-2 text-primary"></i>
                        التعليقات ({{ $post->comments->count() }})
                    </h5>
                </div>
                <div class="card-body p-4">

                    @guest
                        <div class="alert alert-secondary">للمشاركة بالتعليقات، <a href="{{ route('public.register.show') }}">أنشئ حساب</a> أو <a href="{{ route('login') }}">سجّل الدخول</a>.</div>
                    @endguest

                    @auth
                        <div class="bg-light rounded-3 p-4 mb-4">
                            <form action="{{ route('posts.comments.store', $post->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">أضف تعليقك</label>
                                    <textarea name="body" class="form-control border-0 shadow-sm" rows="4" placeholder="شارك رأيك أو تعليقك حول هذا المقال..." required>{{ old('body') }}</textarea>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary px-4">
                                        <i class="bi bi-send me-2"></i>نشر التعليق
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endauth

                    <div class="comments-list">
                        @foreach($post->comments as $comment)
                            <div class="comment-item border rounded-3 p-4 mb-3 bg-white shadow-sm">
                                <div class="d-flex w-100 justify-content-between align-items-start mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-size: 16px; font-weight: bold;">
                                            {{ substr(optional($comment->user)->name ?? 'م', 0, 1) }}
                                        </div>
                                        <div>
                                            <strong class="text-dark">{{ optional($comment->user)->name ?? 'مستخدم' }}</strong>
                                            <div class="small text-muted">
                                                <i class="bi bi-clock me-1"></i>{{ $comment->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        @auth
                                            @if(auth()->id() === $comment->user_id || auth()->user()->hasRole('System Admin'))
                                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><button class="dropdown-item js-edit-comment" data-id="{{ $comment->id }}">
                                                        <i class="bi bi-pencil me-2"></i>تعديل
                                                    </button></li>
                                                    <li><button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $comment->id }}">
                                                        <i class="bi bi-trash me-2"></i>حذف
                                                    </button></li>
                                                </ul>
                                            @endif
                                        @endauth
                                    </div>
                                </div>

                                <div class="mt-3 comment-body fs-6 text-dark lh-lg" id="comment-body-{{ $comment->id }}">{!! nl2br(e($comment->body)) !!}</div>

                                {{-- Edit form (hidden) --}}
                                @auth
                                    @if(auth()->id() === $comment->user_id)
                                        <form action="{{ route('posts.comments.update', [$post->id, $comment->id]) }}" method="POST" class="mt-2 d-none edit-form" id="edit-form-{{ $comment->id }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-2">
                                                <textarea name="body" class="form-control" rows="3">{{ old('body', $comment->body) }}</textarea>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-primary">حفظ التعديل</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary js-cancel-edit" data-id="{{ $comment->id }}">إلغاء</button>
                                            </div>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Delete Modals -->
            @foreach($post->comments as $comment)
                @auth
                    @if(auth()->id() === $comment->user_id || auth()->user()->hasRole('System Admin'))
                        <div class="modal fade" id="deleteModal{{ $comment->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">حذف التعليق</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        هل أنت متأكد من حذف هذا التعليق؟ لن تتمكن من استعادته بعد الحذف.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                        <form action="{{ route('posts.comments.destroy', [$post->id, $comment->id]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">حذف</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            @endforeach

            <div class="text-center mt-5">
                <a href="{{ route('blog.index') }}" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-arrow-right me-2"></i>عودة إلى المقالات
                </a>
            </div>
        </div>

        <aside class="col-lg-4">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>عن المقال
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-tag text-primary me-2"></i>
                        <span class="fw-semibold">القسم:</span>
                        <span class="ms-2">{{ optional($post->category)->name ?? 'عام' }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-person text-primary me-2"></i>
                        <span class="fw-semibold">المؤلف:</span>
                        <span class="ms-2">{{ optional($post->user)->name ?? 'كاتب' }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar text-primary me-2"></i>
                        <span class="fw-semibold">تاريخ النشر:</span>
                        <span class="ms-2">{{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-bookmark me-2"></i>مقالات مقترحة
                    </h6>
                </div>
                <div class="card-body p-0">
                    @foreach(
                        \App\Models\Post::where('id','!=',$post->id)->whereNotNull('published_at')->latest()->limit(5)->get() as $rel
                    )
                        <div class="p-3 border-bottom hover-bg-light">
                            <a href="{{ route('blog.show', $rel->slug) }}" class="text-decoration-none text-dark fw-semibold d-block mb-1">{{ Str::limit($rel->title, 50) }}</a>
                            <small class="text-muted">
                                <i class="bi bi-tag me-1"></i>{{ optional($rel->category)->name ?? 'عام' }}
                            </small>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>

@endsection

@push('styles')
<style>
.hover-bg-light:hover {
    background-color: #f8f9fa !important;
    transition: background-color 0.2s ease;
}
.comment-item {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.comment-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('click', function(e){
    if(e.target.matches('.js-edit-comment')){
        var id = e.target.dataset.id;
        document.getElementById('comment-body-'+id).classList.add('d-none');
        document.getElementById('edit-form-'+id).classList.remove('d-none');
    }
    if(e.target.matches('.js-cancel-edit')){
        var id = e.target.dataset.id;
        document.getElementById('edit-form-'+id).classList.add('d-none');
        document.getElementById('comment-body-'+id).classList.remove('d-none');
    }
});

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check"></i> تم النسخ';
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-success');
        
        setTimeout(function() {
            btn.innerHTML = originalText;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 2000);
    }).catch(function() {
        alert('فشل في نسخ الرابط');
    });
}
</script>
@endpush
