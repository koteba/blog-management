<?php

namespace App\Http\Requests\Categories;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($this->category->id),
            ],
            'notes' => 'nullable|string',
        ];
    }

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

    public function attributes(): array
    {
        return [
            'name' => 'اسم الصنف',
            'notes' => 'الملاحظات',
        ];
    }
}
