@extends('layouts.app')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center">
                <h4 class="mb-3">تعديل مادة — تم تعطيل هذه الميزة</h4>
                <p class="text-muted">خصائص تعديل المواد لم تعد متاحة. لقد تم إزالة إدارة المواد من النظام.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة إلى لوحة التحكم</a>
            </div>
        </div>
    </div>
</div>

@endsection
            <div class="card-body">
