@extends('layouts.app')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="mb-2 card-header row d-flex" style="background: none">
                <div class="col-md-6">
                    <h4 class="font-weight-bold text-primary">
                        <strong>تفاصيل المادة</strong>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                  <form action="{{ route('materials.destroy', $material->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                <div class="mb-4">
                    <label for="name" class="form-label">اسم المادة</label>
                    <input id="name" name="name" type="text" class="form-control"
                           value="{{ $material->name }}" readonly>
                </div>
                <div class="mb-4">
                    <label for="category" class="form-label">الصنف</label>
                          <input id="category" name="category" type="text" class="form-control"
                              value="{{ optional($material->category)->name ?? '-' }}" readonly>
                </div>
                <div class="mb-4">
                    <label for="unit" class="form-label">الوحدة</label>
                    <input id="unit" name="unit" type="text" class="form-control"
                           value="{{ $material->unit }}" readonly>
                </div>
                <div class="mb-4">
                    <label for="notes" class="form-label">ملاحظات</label>
                    <textarea id="notes" name="notes" class="form-control" readonly>{{ $material->notes }}</textarea>
                </div>
                <div>
                       <a type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal">حذف</a>

                    <a href="{{ route('materials.index') }}" class="btn btn-primary w-md">رجوع إلى المواد</a>
                
                </div>
                        </form>

            </div>
        </div>
    </div>
</div>
  @include('components.delete_modal', [
        'delete_route' => route('materials.destroy', $material->id),
        'warning_message' => __('هل انت متأكد من حذف المادة') . ' ' . $material->name,
    ])
@endsection
