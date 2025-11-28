<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Http\Requests\Categories\UpdateCategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
        if (! Auth::user()->can('view categories')) {
            return redirect(route('error'));
        }
    $searchName = $request->query('search_name', '');

    $categories = Category::when($searchName != '', function ($query) use ($searchName) {
        $query->where('name', 'LIKE', '%' . $searchName . '%')
              ->orWhere('notes', 'LIKE', '%' . $searchName . '%');
    })
    ->orderBy('id', 'DESC')
    ->paginate(25)
    ->withQueryString();

    return view('categories.index', [
        'categories' => $categories,
        'search_name' => $searchName,
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
public function create()
{
       if (! Auth::user()->can('create categories')) {
            return redirect(route('error'));
        }
    return view('categories.create');
}


    /**
     * Store a newly created resource in storage.
     */
public function store(StoreCategoryRequest $request)
{
     if (! Auth::user()->can('create categories')) {
            return redirect(route('error'));
        }
    $validatedData = $request->validated();

    Category::create($validatedData);

    return redirect()->route('categories.index')->with('success', 'تم إضافة الصنف بنجاح');
}

    /**
     * Display the specified resource.
     */

public function show(Category $category)
{
     if (! Auth::user()->can('view categories')) {
            return redirect(route('error'));
        }
    // عرض تفاصيل صنف محدد
    return view('categories.show', compact('category'));
}

public function edit(Category $category)
{
     if (! Auth::user()->can('edit categories')) {
            return redirect(route('error'));
        }
    // عرض نموذج التعديل مع بيانات الصنف الحالي
    return view('categories.edit', compact('category'));
}


    /**
     * Update the specified resource in storage.
     */
  public function update(UpdateCategoryRequest $request, Category $category)
{
     if (! Auth::user()->can('edit categories')) {
            return redirect(route('error'));
        }
    $validatedData = $request->validated();

    $category->update($validatedData);

    return redirect()->route('categories.index')->with('success', 'تم تحديث الصنف بنجاح');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Category $category)
{
    if (! Auth::user()->can('delete categories')) {
            return redirect(route('error'));
        }
    $category->delete();

    return redirect()->route('categories.index')->with('delete', 'تم حذف الصنف بنجاح');
}

    /**
     * Public categories listing for visitors
     */
    public function publicIndex()
    {
        $categories = Category::orderBy('name')->get();
        return view('public.categories', compact('categories'));
    }

}
