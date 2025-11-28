<?php

namespace App\Http\Requests\Materials;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // يمكنك تخصيصها حسب الصلاحيات
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:materials,name'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'حقل :attribute مطلوب.',
            'name.unique' => 'اسم المادة مسجل مسبقاً.',
            'category_id.required' => 'حقل :attribute مطلوب.',
            'category_id.exists' => 'الصنف المحدد غير موجود.',
            'unit.required' => 'حقل :attribute مطلوب.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم المادة',
            'category_id' => 'الصنف',
            'unit' => 'الوحدة',
            'notes' => 'ملاحظات',
        ];
    }
}
