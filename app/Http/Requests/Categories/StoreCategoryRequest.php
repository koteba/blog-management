<?php

namespace App\Http\Requests\Categories;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name',
            'notes' => 'nullable|string',
        ];
    }

    // تخصيص رسائل الخطأ باللغة العربية
    public function messages(): array
    {
        return [
            'name.required' => 'حقل :attribute مطلوب.',
            'name.string' => 'حقل :attribute يجب أن يكون نصاً.',
            'name.max' => 'حقل :attribute لا يجب أن يتجاوز 255 حرفاً.',
            'name.unique' => 'حقل :attribute مسجل مسبقاً.',
            'notes.string' => 'حقل :attribute يجب أن يكون نصاً.',
        ];
    }

    // تخصيص أسماء الحقول ليتم عرضها في الرسائل بشكل مفهوم
    public function attributes(): array
    {
        return [
            'name' => 'اسم الصنف',
            'notes' => 'الملاحظات',
        ];
    }
}
