@extends('layouts.app')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">إدارة الأدوار</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">إدارة الأدوار</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        @include('components.alerts')

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">قائمة الأدوار</h5>
                        <a href="{{ route('roles.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            إضافة دور جديد
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>اسم الدور</th>
                                        <th>عدد الصلاحيات</th>
                                        <th>المستخدمين</th>
                                        <th class="text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($roles as $index => $role)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2">
                                                        <span class="avatar-title rounded-circle bg-{{ $role->name == 'System Admin' ? 'danger' : ($role->name == 'Editor' ? 'warning' : 'info') }}-subtle text-{{ $role->name == 'System Admin' ? 'danger' : ($role->name == 'Editor' ? 'warning' : 'info') }}">
                                                            <i class="bi bi-{{ $role->name == 'System Admin' ? 'shield-fill-check' : ($role->name == 'Editor' ? 'pencil-square' : 'eye') }}"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $role->name }}</h6>
                                                        <small class="text-muted">{{ $role->guard_name }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary">
                                                    {{ $role->permissions->count() }} صلاحية
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success">
                                                    {{ $role->users->count() }} مستخدم
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-soft-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('roles.edit', $role->id) }}">
                                                            <i class="bi bi-pencil me-2"></i>تعديل
                                                        </a></li>
                                                        @if($role->name !== 'System Admin')
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{ $role->id }}" data-name="{{ $role->name }}">
                                                                <i class="bi bi-trash me-2"></i>حذف
                                                            </button>
                                                        </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                                    لا توجد أدوار متاحة
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($roles->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $roles->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">حذف الدور</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div class="avatar-lg mx-auto mb-4">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle">
                            <i class="bi bi-exclamation-triangle display-6"></i>
                        </div>
                    </div>
                    <h4 class="text-danger">هل أنت متأكد؟</h4>
                    <p class="text-muted mb-4">هل تريد حذف الدور "<span id="roleName" class="fw-bold"></span>"؟</p>
                    <div class="alert alert-warning text-start">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>تنبيه:</strong> عند حذف هذا الدور سيتم:
                        <ul class="mb-0 mt-2">
                            <li>إزالة الدور من جميع المستخدمين</li>
                            <li>حذف جميع الصلاحيات المرتبطة به</li>
                            <li>لا يمكن التراجع عن هذه العملية</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>إلغاء
                </button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>حذف الدور
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Handle delete modal
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const roleName = document.getElementById('roleName');
    
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const roleId = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        
        roleName.textContent = name;
        deleteForm.action = '{{ route("roles.destroy", "") }}/' + roleId;
    });
});
</script>

@endsection
