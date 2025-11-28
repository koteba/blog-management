<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route('post') ? $this->route('post')->id : null;

        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('posts')->ignore($postId)
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,archived',
            'category_id' => 'required|exists:categories,id',
            'published_at' => 'nullable|date|after_or_equal:today',
            'meta_data' => 'nullable|array',
            'meta_data.meta_title' => 'nullable|string|max:60',
            'meta_data.meta_description' => 'nullable|string|max:160',
            'meta_data.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المقال مطلوب',
            'title.max' => 'عنوان المقال يجب ألا يتجاوز 255 حرف',
            'content.required' => 'محتوى المقال مطلوب',
            'category_id.required' => 'تصنيف المقال مطلوب',
            'category_id.exists' => 'التصنيف المحدد غير موجود',
            'status.required' => 'حالة المقال مطلوبة',
            'status.in' => 'حالة المقال يجب أن تكون مسودة أو منشور أو مؤرشف',
            'featured_image.image' => 'الصورة المميزة يجب أن تكون صورة',
            'featured_image.mimes' => 'الصورة المميزة يجب أن تكون من نوع: jpeg, png, jpg, gif',
            'featured_image.max' => 'حجم الصورة المميزة يجب ألا يتجاوز 2 ميجابايت',
            'published_at.after_or_equal' => 'تاريخ النشر يجب أن يكون اليوم أو في المستقبل',
            'excerpt.max' => 'المقتطف يجب ألا يتجاوز 500 حرف',
            'slug.unique' => 'الرابط المختصر مستخدم بالفعل',
            'meta_data.meta_title.max' => 'عنوان SEO يجب ألا يتجاوز 60 حرف',
            'meta_data.meta_description.max' => 'وصف SEO يجب ألا يتجاوز 160 حرف',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('title') && !$this->has('slug')) {
            $this->merge([
                'slug' => \Str::slug($this->title)
            ]);
        }

        if ($this->status === 'published' && !$this->published_at) {
            $this->merge([
                'published_at' => now()
            ]);
        }
    }
}