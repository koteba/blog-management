@extends('layouts.app')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">إنشاء دور جديد</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">إدارة الأدوار</a></li>
                            <li class="breadcrumb-item active">إنشاء دور جديد</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        @include('components.alerts')

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title rounded-circle bg-success-subtle text-success">
                                    <i class="bi bi-plus-circle"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">إنشاء دور جديد</h5>
                                <p class="text-muted mb-0">أنشئ دورًا جديدًا وحدد الصلاحيات المناسبة</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('roles.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold">اسم الدور <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="أدخل اسم الدور (مثال: Manager)" autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-semibold mb-0">الصلاحيات والأذونات</h6>
                                    <div class="form-check">
                                        <input type="checkbox" id="select_all_global" class="form-check-input">
                                        <label for="select_all_global" class="form-check-label text-muted">تحديد الكل</label>
                                    </div>
                                </div>
                                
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
                                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm_{{ $perm->id }}" class="form-check-input group-{{ $loop->parent->index }}">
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
                                    إنشاء الدور
                                </button>
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    إلغاء
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle all permissions
document.getElementById('select_all_global').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('input[name="permissions[]"]');
    const groupToggles = document.querySelectorAll('.group-toggle');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    
    groupToggles.forEach(toggle => {
        toggle.checked = this.checked;
    });
});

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
        
        // Update global toggle
        const allCheckboxes = document.querySelectorAll('input[name="permissions[]"]');
        const globalToggle = document.getElementById('select_all_global');
        const checkedCount = Array.from(allCheckboxes).filter(cb => cb.checked).length;
        
        globalToggle.checked = checkedCount === allCheckboxes.length;
        globalToggle.indeterminate = checkedCount > 0 && checkedCount < allCheckboxes.length;
    });
});
</script>

@endsection
