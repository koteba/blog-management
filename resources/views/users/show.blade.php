@extends('layouts.app')
@section('content')

    @include('components.alerts')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="mb-2 card-header row d-flex" style="background: none">
                    <div class="col-md-6">
                        <h4 class="font-weight-bold text-primary">عرض بيانات المستخدم</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">اسم المستخدم</label>
                            <div class="form-control">{{ $user->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">البريد الإلكتروني</label>
                            <div class="form-control">{{ $user->email ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">الأدوار</label>
                            <div class="form-control">{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</div>
                        </div>
                    </div>

                    <div class="mt-2">
                        <a href="{{ route('users.index') }}" class="btn btn-primary w-md">رجوع إلى القائمة</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <!-- Include the modal with dynamic data -->
    @include('components.delete_modal', [
        'delete_route' => route('users.destroy', $user->id),
        'warning_message' => __('هل انت متأكد من الحذف') . ' ' . $user->name,
    ])
@endsection
