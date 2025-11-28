@extends('layouts.app')

@section('content')

@include('components.sweet_alerts')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="font-weight-bold text-primary">عرض بيانات الفاتورة #{{ $invoice->invoice_number }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="invoice_number">رقم الفاتورة</label>
                                <input disabled type="text" name="invoice_number" id="invoice_number" class="form-control"
                                       value="{{ old('invoice_number', $invoice->invoice_number) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="currency">العملة</label>
                                <select name="currency"disabled id="currency" class="form-control" required>
                                    <option value="USD" {{ old('currency', $invoice->currency) == 'USD' ? 'selected' : '' }}>دولار أمريكي</option>
                                    <option value="SYP" {{ old('currency', $invoice->currency) == 'SYP' ? 'selected' : '' }}>سوري</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                       <div class="col-md-12">
                           <div class="form-group mb-3">
                               <label for="notes">الملاحظات</label>
                               <textarea name="notes" id="notes"disabled class="form-control">{{ old('notes', $invoice->notes) }}</textarea>
                           </div>
                       </div>
                    </div>

                    <hr>
                    <h5> المواد المتوفرة في الفاتورة</h5>

                    <div id="materials-section">
                        @php
                            $oldMaterials = old('materials', $invoice->details->map(fn($d)=>[
                                'id' => $d->material_id,
                                'unit_price' => $d->unit_price,
                                'quantity' => $d->quantity,
                                'total' => $d->total,
                            ])->values()->toArray());
                        @endphp

                        @forelse ($oldMaterials as $i => $m)
                            <div class="row material-row mb-3">
                                <div class="col-md-4">
                                    <label>المادة</label>
                                    <select disabled name="materials[{{ $i }}][id]" class="form-control material-select" onchange="updateTotal({{ $i }})" required>
                                        @foreach ($categories as $category)
                                            <optgroup label="{{ $category->name }}">
                                                @foreach ($category->materials as $material)
                                                    <option value="{{ $material->id }}"
                                                        {{ (int)($m['id'] ?? 0) === (int)$material->id ? 'selected' : '' }}>
                                                        {{ $material->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label>السعر</label>
                                    <input type="number" disabled step="0.01" name="materials[{{ $i }}][unit_price]" class="form-control unit-price"
                                           value="{{ $m['unit_price'] ?? '' }}" required onchange="updateTotal({{ $i }})">
                                </div>

                                <div class="col-md-3">
                                    <label>الكمية</label>
                                    <input type="number"disabled step="0.01" name="materials[{{ $i }}][quantity]" class="form-control quantity"
                                           value="{{ $m['quantity'] ?? '' }}" required onchange="updateTotal({{ $i }})">
                                </div>

                                <div class="col-md-3">
                                    <label>الإجمالي</label>
                                    <input type="text"disabled name="materials[{{ $i }}][total]" class="form-control total"
                                           value="{{ $m['total'] ?? '' }}" readonly>
                                </div>

                                <div class="col-md-2 mt-4">
                                </div>
                            </div>
                        @empty
                            <p>لا توجد مواد.</p>
                        @endforelse
                    </div>


                    <hr>

       <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">حذف الفاتورة</button>

                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">رجوع إلى الفواتير</a>
                </form>
            </div>
        </div>
    </div>
</div>
     @include('components.delete_modal', [
        'delete_route' => route('invoices.destroy', $invoice->invoice_number),
        'warning_message' => __('هل انت متأكد من حذف الفاتورة ذات الرقم') . ' ' . $invoice->invoice_number,
    ])
<script>
    // نبدأ العدّ بعد آخر اندكس موجود
    let materialCount = {{ count($oldMaterials) }};

    function addMaterialRow() {
        const i = materialCount;

        let rowHtml = `
        <div class="row material-row mb-3">
            <div class="col-md-4">
                <label>المادة</label>
                <select name="materials[${i}][id]" class="form-control material-select" onchange="updateTotal(${i})" required>
                    <option value="">اختر المادة</option>
                    @foreach ($categories as $category)
                        <optgroup label="{{ $category->name }}">
                            @foreach ($category->materials as $material)
                                <option value="{{ $material->id }}">{{ $material->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label>السعر</label>
                <input type="number" step="0.01" name="materials[${i}][unit_price]" class="form-control unit-price" required onchange="updateTotal(${i})">
            </div>

            <div class="col-md-2">
                <label>الكمية</label>
                <input type="number" step="0.01" name="materials[${i}][quantity]" class="form-control quantity" required onchange="updateTotal(${i})">
            </div>

            <div class="col-md-2">
                <label>الإجمالي</label>
                <input type="text" name="materials[${i}][total]" class="form-control total" readonly>
            </div>

            <div class="col-md-2 mt-4">
                <button type="button" class="btn btn-danger" onclick="removeMaterial(this)">حذف</button>
            </div>
        </div>`;

        document.getElementById('materials-section').insertAdjacentHTML('beforeend', rowHtml);
        materialCount++;
    }

    function removeMaterial(btn) {
        const row = btn.closest('.material-row');
        if (row) row.remove();
    }

    function updateTotal(index) {
        const unitPriceEl = document.querySelectorAll('.unit-price')[index];
        const quantityEl  = document.querySelectorAll('.quantity')[index];
        const totalEl     = document.querySelectorAll('.total')[index];

        if (!unitPriceEl || !quantityEl || !totalEl) return;

        const unitPrice = parseFloat(unitPriceEl.value) || 0;
        const quantity  = parseFloat(quantityEl.value) || 0;
        totalEl.value   = (unitPrice * quantity).toFixed(2);
    }

    // حساب الإجماليات المبدئية للصفوف الموجودة
    document.addEventListener('DOMContentLoaded', function () {
        const rows = document.querySelectorAll('.material-row');
        rows.forEach((_, idx) => updateTotal(idx));
    });
</script>

@endsection
