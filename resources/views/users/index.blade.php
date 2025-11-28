@extends('layouts.app')
@section('content')
    @include('components.sweet_alerts')

    <div class="d-flex justify-content-center row">
        <div class="card col-md-12 shadow">
            <div class="card-body">
                <div class="card-header row d-flex justify-content-center" style="background: none">
                    <div class="col-md-6">
                        <h4 class="font-weight-bold text-primary">
                            <strong>بيانات المواد</strong>
                        </h4>
                    </div>
                    <div class="col-md-6">
                        @can('create users')
                            <a href="{{ route('users.create') }}" class="btn btn-outline-success ms-2" style="float: left">
                                إضافة <i class="bi bi-plus-circle-dotted me-2"></i>
                            </a>
                        @endcan
                        <a href="{{ route('users.index') }}" class="btn btn-outline-info ms-2" style="float: left">
                            تحديث <i class="bi bi-arrow-clockwise me-2"></i>
                        </a>
                    </div>
                </div>

                <div class="row" style="margin-top:14px;">
                    @include('components.alerts')

                    <div class="col-md-6">
                        <form action="{{ route('users.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" value="{{ $search ?? '' }}"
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
                                <th style="text-align:center" scope="col">اسم المستخدم</th>
                                <th style="text-align:center" scope="col">البريد الإلكتروني</th>
                                <th style="text-align:center" scope="col">الدور</th>
                            @if (auth()->user()->can('edit users') || auth()->user()->can('view users') || auth()->user()->can('delete users'))
                                <th style="text-align:center" scope="col">العمليات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td style="text-align:center">{{ $user->id }}</td>
                                <td style="text-align:center">{{ $user->name }}</td>
                                <td style="text-align:center">{{ $user->email ?? '-' }}</td>
                                <td style="text-align:center">{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</td>
                                <td style="text-align:center">
                                    @can('edit users')
                                        <a href="{{ route('users.edit', ['user' => $user->id]) }}" class="btn btn-sm btn-outline-primary me-1" title="تعديل">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    @endcan
                                    @can('view users')
                                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-secondary" title="عرض">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    @can('delete users')
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">حذف</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center" style="color:red;">
                                <td colspan="6">لا يوجد نتائج لعرضها</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- عرض روابط الترقيم -->
                @if (method_exists($users, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $users->links() }}
                    </div>
                @endif



            </div>
        </div>
    </div>
@endsection
