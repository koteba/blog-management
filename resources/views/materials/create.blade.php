@extends('layouts.app')
@section('content')

@include('components.alerts')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="mb-2 card-header row d-flex" style="background: none">
                <div class="col-md-6">
                    <h4 class="font-weight-bold text-primary">
                        <strong>إضافة مادة</strong>
                    </h4>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('materials.store') }}" method="POST">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @extends('layouts.app')
                                @section('content')

                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h4 class="mb-3">إضافة مادة — الميزة معطلة</h4>
                                                <p class="text-muted">إدارة المواد قد أُزيلت من النظام. لا يمكن إضافة مواد جديدة.</p>
                                                <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة إلى لوحة التحكم</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @endsection

