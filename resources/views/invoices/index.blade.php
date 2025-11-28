@extends('layouts.app')

@section('content')
    @include('components.sweet_alerts')

    <div class="d-flex justify-content-center row">
        <div class="card col-md-12 shadow">
            <div class="card-body">
                <div class="card-header row d-flex justify-content-center" style="background: none">
                    <div class="col-md-6">
                        <h4 class="font-weight-bold text-primary">
                            <strong>بيانات الفواتير</strong>
                        </h4>
                    </div>
                    <div class="col-md-6">
                        @if (Auth::user()->invoices_create)

                        <a href="{{ route('invoices.create') }}" class="btn btn-outline-success ms-2" style="float: left">
                            إضافة <i class="bi bi-plus-circle-dotted me-2"></i>
                        </a>
                        @endif
                        <a href="{{ route('invoices.index') }}" class="btn btn-outline-info ms-2" style="float: left">
                            تحديث <i class="bi bi-arrow-clockwise me-2"></i>
                        </a>
                    </div>
                </div>

                <div class="row" style="margin-top:14px;">
                    <div class="col-md-6">
                        <form action="{{ route('invoices.index') }}" method="GET">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="search_number" value="{{ $search_number ?? '' }}"
                                    class="form-control rounded" placeholder="بحث وفق رقم الفاتورة" />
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
                            <th style="text-align:center" scope="col">رقم الفاتورة</th>
                            @if (Auth::user()->invoices_edit || Auth::user()->invoices_show)

                            <th style="text-align:center" scope="col">العمليات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td style="text-align:center">{{ $invoice->id }}</td>
                                <td style="text-align:center">{{ $invoice->invoice_number }}</td>
                                <td style="text-align:center">
                            @if (Auth::user()->invoices_edit)

                                    <a href="{{ route('invoices.edit', ['invoice' => $invoice->id]) }}"
                                        class="btn btn-sm btn-outline-primary me-1" title="تعديل">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @endif
                            @if (Auth::user()->invoices_show)

                                    <a href="{{ route('invoices.show', ['invoice' => $invoice->id]) }}" class="btn btn-sm btn-danger"
                                        title="عرض">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center" style="color:red;">
                                <td colspan="6">لا يوجد نتائج لعرضها</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if (method_exists($invoices, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $invoices->links() }} 
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
