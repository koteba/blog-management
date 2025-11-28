@extends('layouts.app')
@section('content')

@include('components.alerts')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="mb-2 card-header row d-flex" style="background: none">
                <div class="col-md-6">
                    <h4 class="font-weight-bold text-primary">
                        <strong>تعديل صنف</strong>
                    </h4>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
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

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-4">
                                <label for="name" class="form-label">اسم الصنف</label>
                                <input id="name" name="name" type="text" placeholder="اكتب اسم الصنف هنا"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $category->name) }}">
                                @error('name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="notes" class="form-label">ملاحظات</label>
                                <textarea id="notes" name="notes" placeholder="اكتب ملاحظات إذا وجدت"
                                          class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $category->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-success w-md">تعديل</button>

                        <a href="{{ route('categories.index') }}" class="btn btn-primary w-md">رجوع إلى الأصناف</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
