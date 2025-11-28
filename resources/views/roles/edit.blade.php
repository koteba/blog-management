@extends('layouts.app')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">تعديل الدور</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">إدارة الأدوار</a></li>
                            <li class="breadcrumb-item active">تعديل الدور</li>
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
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">تعديل الدور: {{ $role->name }}</h5>
                                <p class="text-muted mb-0">تحديد الصلاحيات والأذونات للدور</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('roles.update', $role->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label fw-semibold">اسم الدور</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name) }}" placeholder="أدخل اسم الدور">
                                @error('name') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-semibold mb-3">الصلاحيات والأذونات</h6>
                                
                                @php
                                    $permissionGroups = [
                                        'إدارة المستخدمين' => ['view users', 'create users', 'edit users', 'delete users'],
                                        'إدارة المحتوى' => ['view content', 'create content', 'edit content', 'delete content'],
                                        'إدارة الأصناف' => ['view categories', 'create categories', 'edit categories', 'delete categories'],
                                        'إدارة المقالات' => ['view posts', 'create posts', 'edit posts', 'delete posts', 'publish posts'],
                                        'إعدادات النظام' => ['manage settings', 'view reports']
                                    ];
                                    $allPermissions = $permissions->flatten();
                                @endphp

                                @foreach($permissionGroups as $groupName => $groupPerms)
                                    @php
                                        $availablePerms = $allPermissions->whereIn('name', $groupPerms);
                                    @endphp
                                    @if($availablePerms->count() > 0)
                                    <div class="card border mb-3">
                                        <div class="card-header bg-light">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">
                                                    <i class="bi bi-{{ $groupName == 'إدارة المستخدمين' ? 'people' : ($groupName == 'إدارة المحتوى' ? 'file-text' : ($groupName == 'إدارة الأصناف' ? 'tags' : ($groupName == 'إدارة المقالات' ? 'newspaper' : 'gear'))) }} me-2"></i>
                                                    {{ $groupName }}
                                                </h6>
                                                <div class="form-check">
                                                    <input class="form-check-input group-toggle" type="checkbox" data-group="{{ $loop->index }}">
                                                    <label class="form-check-label text-muted small">تحديد الكل</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach($availablePerms as $perm)
                                                    <div class="col-md-6 col-lg-4 mb-2">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm_{{ $perm->id }}" class="form-check-input group-{{ $loop->parent->index }}" {{ in_array($perm->name, $rolePermissions) ? 'checked' : '' }}>
                                                            <label for="perm_{{ $perm->id }}" class="form-check-label">
                                                                {{ $perm->name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    حفظ التغييرات
                                </button>
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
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
                        <h6 class="card-title mb-0">معلومات الدور</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title rounded-circle bg-info-subtle text-info">
                                    <i class="bi bi-info-circle"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1">اسم الدور</h6>
                                <p class="text-muted mb-0">{{ $role->name }}</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                    <i class="bi bi-shield-check"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1">عدد الصلاحيات</h6>
                                <p class="text-muted mb-0">{{ $role->permissions->count() }} صلاحية</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title rounded-circle bg-success-subtle text-success">
                                    <i class="bi bi-people"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1">عدد المستخدمين</h6>
                                <p class="text-muted mb-0">{{ $role->users->count() }} مستخدم</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle group permissions
document.querySelectorAll('.group-toggle').forEach(function(toggle) {
    toggle.addEventListener('change', function() {
        const groupIndex = this.dataset.group;
        const groupCheckboxes = document.querySelectorAll('.group-' + groupIndex);
        groupCheckboxes.forEach(function(checkbox) {
            checkbox.checked = toggle.checked;
        });
    });
});

// Update group toggle when individual permissions change
document.querySelectorAll('input[name="permissions[]"]').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const groupClass = this.className.match(/group-(\d+)/);
        if (groupClass) {
            const groupIndex = groupClass[1];
            const groupCheckboxes = document.querySelectorAll('.group-' + groupIndex);
            const groupToggle = document.querySelector('[data-group="' + groupIndex + '"]');
            
            const checkedCount = Array.from(groupCheckboxes).filter(cb => cb.checked).length;
            groupToggle.checked = checkedCount === groupCheckboxes.length;
            groupToggle.indeterminate = checkedCount > 0 && checkedCount < groupCheckboxes.length;
        }
    });
});

// Initialize group toggles
document.querySelectorAll('.group-toggle').forEach(function(toggle) {
    const groupIndex = toggle.dataset.group;
    const groupCheckboxes = document.querySelectorAll('.group-' + groupIndex);
    const checkedCount = Array.from(groupCheckboxes).filter(cb => cb.checked).length;
    
    toggle.checked = checkedCount === groupCheckboxes.length;
    toggle.indeterminate = checkedCount > 0 && checkedCount < groupCheckboxes.length;
});
</script>

@endsection
