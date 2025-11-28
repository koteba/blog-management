<?php

namespace App\Http\Requests\Posts;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:posts,title',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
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
