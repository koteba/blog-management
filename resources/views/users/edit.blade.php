@extends('layouts.app')
@section('content')

    @include('components.alerts')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="mb-2 card-header row d-flex" style="background: none">
                    <div class="col-md-6">
                        <h4 class="font-weight-bold text-primary">
                            <strong>تعديل بيانات المستخدم</strong>
                        </h4>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row mb-5">
                            <div class="col-md-6">
                                <label for="name" class="form-label">اسم المستخدم</label>
                                <input id="name" name="name" type="text" placeholder="اكتب اسم المستخدم هنا"
                                    value="{{ old('name', $user->name) }}" required
                                    class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <input id="password" name="password" type="password" placeholder="اكتب كلمة المرور"
                                    class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email" name="email" type="email" placeholder="user@example.com" required
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                                @error('email')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="role" class="form-label">الدور</label>
                                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
                                    <option value="">اختر دوراً</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ (old('role') ?? $user->roles->pluck('name')->first()) == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-success w-md">تعديل</button>

                            <a href="{{ route('users.index') }}" class="btn btn-primary w-md">رجوع إلى القائمة</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
