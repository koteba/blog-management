<?php

namespace App\Http\Requests\Posts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required','string','max:255', Rule::unique('posts', 'title')->ignore($this->post->id ?? null)],
            'slug' => ['nullable','string','max:255', Rule::unique('posts', 'slug')->ignore($this->post->id ?? null)],
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'nullable|in:published,draft',
            'category_id' => 'required|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'حقل :attribute مطلوب.',
            'content.required' => 'حقل :attribute مطلوب.',
            'category_id.required' => 'حقل القسم مطلوب.',
            'category_id.exists' => 'القسم المختار غير موجود.',
            'featured_image.image' => 'الصورة يجب أن تكون ملف صورة.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'عنوان المقال',
            'content' => 'محتوى المقال',
            'excerpt' => 'المقتطف',
            'featured_image' => 'الصورة المميزة',
            'category_id' => 'الفئة',
        ];
    }
}
