<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            if (!Auth::user()->invoices_index) {
            return redirect(route('error'));
        }
        $search_number = $request->input('search_number');

        if ($search_number) {
            $invoices = Invoice::where('invoice_number', $search_number)
                ->paginate(10);
        } else {
            $invoices = Invoice::paginate(10);
        }
        return view('invoices.index', compact('invoices', 'search_number'));
    }


    public function create()
    {
            if (!Auth::user()->invoices_create) {
            return redirect(route('error'));
        }
        $categories = Category::with('materials')->get(); // التأكد من جلب المواد المرتبطة بكل صنف
        if ($categories->isEmpty()) {
            return redirect()->route('categories.create')->with('error', 'لا توجد أصناف في النظام. الرجاء إضافة أصناف أولاً.');
        }
        // إرسال الأصناف إلى الصفحة
        return view('invoices.create', compact('categories'));
    }


    public function store(Request $request)
    {
            if (!Auth::user()->invoices_create) {
            return redirect(route('error'));
        }
        // التحقق من صحة المدخلات
        $request->validate([
            'invoice_number' => 'required|unique:invoices',
            'currency' => 'required',
            'notes' => 'nullable',
            'materials' => 'required|array',  // التأكد من أن المواد تم اختيارها
            'materials.*.id' => 'required|exists:materials,id',  // التأكد من أن المادة موجودة
            'materials.*.unit_price' => 'required|numeric',
            'materials.*.quantity' => 'required|numeric',
        ]);

        // إنشاء الفاتورة
        $invoice = Invoice::create([
            'invoice_number' => $request->invoice_number,
            'notes' => $request->notes,
            'currency' => $request->currency,
        ]);

        // إضافة تفاصيل الفاتورة
        foreach ($request->materials as $material) {
            $invoice->details()->create([
                'material_id' => $material['id'],
                'unit_price' => $material['unit_price'],
                'quantity' => $material['quantity'],
                'total' => $material['unit_price'] * $material['quantity'],
            ]);
        }

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح!');
    }





    public function edit(Invoice $invoice)
    {
            if (!Auth::user()->invoices_edit) {
            return redirect(route('error'));
        }
        // نجلب الأصناف مع المواد لملء القائمة المنسدلة
        $categories = Category::with('materials')->get();

        // نجلب تفاصيل الفاتورة (المواد المختارة سابقًا)
        $invoice->load(['details.material']);

        return view('invoices.edit', compact('invoice', 'categories'));
    }

    public function update(Request $request, Invoice $invoice)
    {
            if (!Auth::user()->invoices_edit) {
            return redirect(route('error'));
        }
        // التحقق من صحة المدخلات
        $request->validate([
            'invoice_number' => 'required|unique:invoices,invoice_number,' . $invoice->id, // السماح بنفس الرقم لهذه الفاتورة
            'currency'       => 'required',
            'notes'          => 'nullable',
            'materials'                => 'required|array|min:1',
            'materials.*.id'           => 'required|exists:materials,id',
            'materials.*.unit_price'   => 'required|numeric',
            'materials.*.quantity'     => 'required|numeric',
        ]);

        DB::transaction(function () use ($request, $invoice) {
            // تحديث رأس الفاتورة
            $invoice->update([
                'invoice_number' => $request->invoice_number,
                'notes'          => $request->notes,
                'currency'       => $request->currency,
            ]);

            // حذف تفاصيل الفاتورة القديمة وإعادة إنشائها من جديد
            $invoice->details()->delete();

            foreach ($request->materials as $material) {
                $invoice->details()->create([
                    'material_id' => $material['id'],
                    'unit_price'  => $material['unit_price'],
                    'quantity'    => $material['quantity'],
                    'total'       => $material['unit_price'] * $material['quantity'],
                ]);
            }
        });

        return redirect()->route('invoices.index')->with('success', 'تم تحديث الفاتورة بنجاح!');
    }

    public function show(Invoice $invoice)
    {
            if (!Auth::user()->invoices_show) {
            return redirect(route('error'));
        }
        // نجلب الأصناف مع المواد لعرضها في الصفحة
        $categories = Category::with('materials')->get();

        // تحميل التفاصيل المرتبطة بالفاتورة، مثل المواد (باستخدام eager loading)
        $invoice->load('details.material'); // لتسريع عملية تحميل المواد المتعلقة بالفاتورة
        return view('invoices.show', compact('invoice', 'categories'));
    }
    public function destroy(Invoice $invoice)
    {
            if (!Auth::user()->invoices_show) {
            return redirect(route('error'));
        }
        // حذف تفاصيل الفاتورة أولًا (إن كانت موجودة)
        $invoice->details()->delete(); // تأكد من حذف التفاصيل المرتبطة بالفاتورة

        // حذف الفاتورة نفسها
        $invoice->delete();

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('invoices.index')->with('delete', 'تم حذف الفاتورة بنجاح!');
    }

    public function getMaterials($categoryId)
    {
        $materials = Material::where('category_id', $categoryId)->get();
        return response()->json(['materials' => $materials]);
    }
}
