@extends('layouts.app')

@section('content')

    @include('components.sweet_alerts')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="font-weight-bold text-primary">إضافة فاتورة</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('invoices.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="invoice_number">رقم الفاتورة</label>
                                    <input type="text" name="invoice_number" id="invoice_number" class="form-control"
                                        required>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                                         <label for="currency">العملة</label>
                            <select name="currency" id="currency" class="form-control" required>
                                <option value="">اختر العملة</option>
                                <option value="USD" selected>دولار أمريكي</option>
                                <option value="SYP">سوري</option>
                            </select>
           </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="notes">الملاحظات</label>
                                    <textarea name="notes" id="notes" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>


                        <hr>

                        <h5>إضافة مواد الى الفاتورة</h5>

                        <!-- المواد -->
                        <div id="materials-section">
                            @if ($categories->isNotEmpty())
                                <div class="row material-row mb-3">
                                    <div class="col-md-4">
                                        <label for="material">المادة</label>
                                        <select name="materials[0][id]" class="form-control material-select"
                                            onchange="updateTotal(0)" required>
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
                                        <label for="unit_price">السعر</label>
                                        <input type="number" name="materials[0][unit_price]"
                                            class="form-control unit-price" required onchange="updateTotal(0)">
                                    </div>

                                    <div class="col-md-2">
                                        <label for="quantity">الكمية</label>
                                        <input type="number" name="materials[0][quantity]" class="form-control quantity"
                                            required onchange="updateTotal(0)">
                                    </div>

                                    <div class="col-md-2">
                                        <label for="total">الإجمالي</label>
                                        <input type="text" name="materials[0][total]" class="form-control total"
                                            readonly>
                                    </div>

                                    <div class="col-md-2 mt-4">
                                        <button type="button" class="btn btn-danger"
                                            onclick="removeMaterial(0)">حذف</button>
                                    </div>
                                </div>
                            @else
                                <p>لا توجد مواد متاحة. الرجاء إضافة مواد في الأصناف.</p>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success" onclick="addMaterialRow()">إضافة مادة</button>

                        <hr>

                        <button type="submit" class="btn btn-primary">حفظ الفاتورة</button>
                            <a href="{{ route('invoices.index') }}" class="btn btn-primary w-md">رجوع إلى الفواتير</a>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // إضافة مادة جديدة
        let materialCount = 1;

        function addMaterialRow() {
            let rowHtml = `
                <div class="row material-row mb-3">
                    <div class="col-md-4">
                        <label for="material">المادة</label>
                        <select name="materials[${materialCount}][id]" class="form-control material-select" onchange="updateTotal(${materialCount})" required>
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
                        <label for="unit_price">السعر</label>
                        <input type="number" name="materials[${materialCount}][unit_price]" class="form-control unit-price" required onchange="updateTotal(${materialCount})">
                    </div>

                    <div class="col-md-2">
                        <label for="quantity">الكمية</label>
                        <input type="number" name="materials[${materialCount}][quantity]" class="form-control quantity" required onchange="updateTotal(${materialCount})">
                    </div>

                    <div class="col-md-2">
                        <label for="total">الإجمالي</label>
                        <input type="text" name="materials[${materialCount}][total]" class="form-control total" readonly>
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger" onclick="removeMaterial(${materialCount})">حذف</button>
                    </div>
                </div>
            `;

            document.getElementById('materials-section').insertAdjacentHTML('beforeend', rowHtml);
            materialCount++;
        }

        // إزالة مادة
        function removeMaterial(index) {
            document.querySelectorAll('.material-row')[index].remove();
        }

        // تحديث الإجمالي للمادة
        function updateTotal(index) {
            let unitPrice = document.querySelectorAll('.unit-price')[index].value;
            let quantity = document.querySelectorAll('.quantity')[index].value;
            let total = unitPrice * quantity;
            document.querySelectorAll('.total')[index].value = total;
        }
    </script>

@endsection
