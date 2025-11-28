@extends('layouts.app')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center">
                <h4 class="mb-3">إدارة المواد محذوفة</h4>
                <p class="text-muted">ميزة إدارة المواد أُزيلت من النظام. لا توجد صفحات مرتبطة بالمواد الآن.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة إلى لوحة التحكم</a>
            </div>
        </div>
    </div>
</div>

@endsection
