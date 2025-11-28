@extends('layouts.app')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">إضافة مقال جديد</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}">المقالات</a></li>
                            <li class="breadcrumb-item active">إضافة مقال</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        @include('components.alerts')

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                    <i class="bi bi-file-text"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">إضافة مقال جديد</h5>
                                <p class="text-muted mb-0">أنشئ مقالاً جديداً واملأ جميع الحقول المطلوبة</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">عنوان المقال <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-type"></i></span>
                                    <input id="title" name="title" type="text" placeholder="أدخل عنوان مميز للمقال"
                                           class="form-control @error('title') is-invalid @enderror"
                                           value="{{ old('title') }}" required>
                                </div>
                                @error('title')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="category_id" class="form-label fw-semibold">القسم <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-tags"></i></span>
                                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                            <option value="">اختر قسم المقال</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('category_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label fw-semibold">حالة المقال <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-eye"></i></span>
                                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                            <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>
                                                <i class="bi bi-check-circle me-1"></i>منشور
                                            </option>
                                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                                                <i class="bi bi-file-earmark me-1"></i>مسودة
                                            </option>
                                        </select>
                                    </div>
                                    <small class="text-muted">المقالات المنشورة تظهر للزوار</small>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="excerpt" class="form-label fw-semibold">مقتطف المقال</label>
                                <textarea id="excerpt" name="excerpt" rows="3" placeholder="مقتطف قصير يوضح محتوى المقال" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt') }}</textarea>
                                <small class="text-muted">مقتطف قصير يظهر في قائمة المقالات</small>
                                @error('excerpt')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="content" class="form-label fw-semibold">محتوى المقال <span class="text-danger">*</span></label>
                                <textarea id="content" name="content" rows="15" placeholder="اكتب محتوى المقال هنا..." class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    حفظ المقال
                                </button>
                                <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    رجوع
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">الصورة المميزة</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="featured_image" class="form-label fw-semibold">رفع صورة</label>
                            <input id="featured_image" name="featured_image" type="file" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">الصيغ المدعومة: JPG, PNG, GIF</small>
                            @error('featured_image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="text-center">
                            <div id="image-preview" class="mb-3" style="display: none;">
                                <img id="preview-img" src="" alt="معاينة الصورة" class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                            <div id="default-placeholder" class="avatar-lg mx-auto mb-3">
                                <div class="avatar-title bg-light text-muted rounded">
                                    <i class="bi bi-image display-6"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-0">اختر صورة جذابة للمقال</p>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">نصائح للكتابة</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="avatar-xs me-2">
                                <span class="avatar-title rounded-circle bg-success-subtle text-success">
                                    <i class="bi bi-lightbulb"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1">عنوان جذاب</h6>
                                <p class="text-muted mb-0 small">اختر عنواناً واضحاً ومثيراً للاهتمام</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="avatar-xs me-2">
                                <span class="avatar-title rounded-circle bg-info-subtle text-info">
                                    <i class="bi bi-paragraph"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1">محتوى مفيد</h6>
                                <p class="text-muted mb-0 small">اكتب محتوى مفيد ومفصل يفيد القارئ</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="avatar-xs me-2">
                                <span class="avatar-title rounded-circle bg-warning-subtle text-warning">
                                    <i class="bi bi-check2-square"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1">مراجعة نهائية</h6>
                                <p class="text-muted mb-0 small">راجع المقال قبل النشر للتأكد من سلامته</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('featured_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const placeholder = document.getElementById('default-placeholder');
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        placeholder.style.display = 'block';
        previewImg.src = '';
    }
});
</script>

@endsection
