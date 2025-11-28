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
                            <strong>بيانات المقالات</strong>
                        </h4>
                    </div>
                    <div class="col-md-6">
                        @if (Auth::user()->can('create posts'))
                            <a href="{{ route('posts.create') }}" class="btn btn-outline-success ms-2" style="float: left">
                                إضافة <i class="bi bi-plus-circle-dotted me-2"></i>
                            </a>
                        @endif

                        <a href="{{ route('posts.index') }}" class="btn btn-outline-info ms-2" style="float: left">
                            تحديث <i class="bi bi-arrow-clockwise me-2"></i>
                        </a>
                    </div>
                </div>

                <div class="row" style="margin-top:14px;">
                    <div class="col-md-6">
                        <form action="{{ route('posts.index') }}" method="GET">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="search" value="{{ request('search') ?? '' }}" class="form-control rounded" placeholder="بحث بالعنوان أو المحتوى" />
                                <select name="category" class="form-select ms-2">
                                    <option value="">كل الأقسام</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary" style="border-radius: 4px 0 0 4px;">بحث</button>
                            </div>
                        </form>
                    </div>
                </div>
                <br>

                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align:center">#</th>
                            <th style="text-align:center">العنوان</th>
                            <th style="text-align:center">القسم</th>
                            <th style="text-align:center">الحالة</th>
                            <th style="text-align:center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td style="text-align:center">{{ $post->id }}</td>
                                <td style="text-align:center">{{ $post->title }}</td>
                                <td style="text-align:center">{{ optional($post->category)->name ?? '-' }}</td>
                                <td style="text-align:center">{{ $post->status ?? 'draft' }}</td>
                                <td style="text-align:center">
                                    @if (Auth::user()->can('edit posts'))
                                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-outline-primary me-1" title="تعديل">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    @endif
                                    @if (Auth::user()->can('view posts'))
                                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-danger" title="عرض">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif
                                    @if (Auth::user()->can('delete posts'))
                                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="confirm-delete" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center" style="color:red;">
                                <td colspan="5">لا يوجد نتائج لعرضها</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if (method_exists($posts, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $posts->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
