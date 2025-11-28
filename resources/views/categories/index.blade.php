@extends('layouts.app')
@section('content')
    @include('components.sweet_alerts')
    @include('components.delete_alert')

    <div class="d-flex justify-content-center row">
        <div class="card col-md-12 shadow">
            <div class="card-body">
                <div class="card-header row d-flex justify-content-center" style="background: none">
                    <div class="col-md-6">
                        <h4 class="font-weight-bold text-primary">
                            <strong>بيانات الأصناف</strong>
                        </h4>
                    </div>
                    <div class="col-md-6">
                        @can('create categories')
                            <a href="{{ route('categories.create') }}" class="btn btn-outline-success ms-2"
                                style="float: left">
                                إضافة <i class="bi bi-plus-circle-dotted me-2"></i>
                            </a>
                        @endcan

                        <a href="{{ route('categories.index') }}" class="btn btn-outline-info ms-2" style="float: left">
                            تحديث <i class="bi bi-arrow-clockwise me-2"></i>
                        </a>
                    </div>
                </div>

                <div class="row" style="margin-top:14px;">
                    <div class="col-md-6">
                        <form action="{{ route('categories.index') }}" method="GET">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="search_name" value="{{ $search_name ?? '' }}"
                                    class="form-control rounded" placeholder="بحث بالاسم" />
                                <button type="submit" class="btn btn-primary"
                                    style="border-radius: 4px 0 0 4px;">بحث</button>
                            </div>
                        </form>
                    </div>
                </div>
                <br>

                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align:center" scope="col">#</th>
                            <th style="text-align:center" scope="col">اسم الصنف</th>
                            <th style="text-align:center" scope="col">ملاحظات</th>
                            @if (Auth::user()->can('edit categories') || Auth::user()->can('delete categories'))
                                <th style="text-align:center" scope="col">العمليات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td style="text-align:center">{{ $category->id }}</td>
                                <td style="text-align:center">{{ $category->name }}</td>
                                <td style="text-align:center">{{ $category->notes }}</td>
                                <td style="text-align:center">
                                    @can('edit categories')
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-outline-primary me-1" title="تعديل">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    @endcan
                                    @can('delete categories')
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="confirm-delete d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>

                            </tr>
                        @empty
                            <tr class="text-center" style="color:red;">
                                <td colspan="4">لا يوجد نتائج لعرضها</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- عرض روابط الترقيم إذا كانت موجودة -->
                @if (method_exists($categories, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $categories->links() }}
                    </div>
                @endif


                {{ $categories->links() }}

            </div>
        </div>
    </div>
@endsection
