<?php

namespace App\Http\Requests\Materials;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // عدل حسب صلاحيات المستخدم
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materials', 'name')->ignore($this->material->id),
            ],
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
