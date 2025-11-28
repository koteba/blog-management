<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $editor = User::where('email', 'editor@example.com')->first();
        
        $categories = Category::all();
        
        $posts = [
            [
                'title' => 'مقدمة في البرمجة',
                'content' => 'البرمجة هي عملية كتابة التعليمات للحاسوب لتنفيذ مهام محددة. تعتبر البرمجة من أهم المهارات في العصر الحديث.',
                'excerpt' => 'تعلم أساسيات البرمجة وأهميتها في العصر الحديث',
                'status' => 'published',
                'category_id' => $categories->where('name', 'التقنية')->first()?->id,
                'user_id' => $admin?->id,
            ],
            [
                'title' => 'فوائد الرياضة اليومية',
                'content' => 'ممارسة الرياضة بانتظام لها فوائد عديدة للصحة الجسدية والنفسية. تساعد على تقوية العضلات وتحسين الدورة الدموية.',
                'excerpt' => 'اكتشف الفوائد المذهلة للرياضة على صحتك',
                'status' => 'published',
                'category_id' => $categories->where('name', 'الصحة')->first()?->id,
                'user_id' => $editor?->id,
            ],
            [
                'title' => 'نصائح للدراسة الفعالة',
                'content' => 'الدراسة الفعالة تتطلب تنظيم الوقت واستخدام تقنيات مناسبة. من أهم النصائح تحديد أهداف واضحة وأخذ فترات راحة منتظمة.',
                'excerpt' => 'تعلم كيفية الدراسة بطريقة أكثر فعالية',
                'status' => 'published',
                'category_id' => $categories->where('name', 'التعليم')->first()?->id,
                'user_id' => $admin?->id,
            ],
            [
                'title' => 'أفضل وجهات السفر في الشرق الأوسط',
                'content' => 'الشرق الأوسط يضم العديد من الوجهات السياحية الرائعة. من الأهرامات في مصر إلى البتراء في الأردن.',
                'excerpt' => 'اكتشف أجمل الوجهات السياحية في المنطقة',
                'status' => 'published',
                'category_id' => $categories->where('name', 'السفر')->first()?->id,
                'user_id' => $editor?->id,
            ],
            [
                'title' => 'تطوير تطبيقات الويب الحديثة',
                'content' => 'تطوير تطبيقات الويب يتطلب معرفة بتقنيات متعددة مثل HTML وCSS وJavaScript. Laravel هو إطار عمل ممتاز لتطوير التطبيقات.',
                'excerpt' => 'دليل شامل لتطوير تطبيقات الويب',
                'status' => 'draft',
                'category_id' => $categories->where('name', 'التقنية')->first()?->id,
                'user_id' => $admin?->id,
            ],
        ];

        foreach ($posts as $postData) {
            if ($postData['user_id'] && $postData['category_id']) {
                $post = Post::create([
                    'title' => $postData['title'],
                    'slug' => Str::slug($postData['title']),
                    'content' => $postData['content'],
                    'excerpt' => $postData['excerpt'],
                    'status' => $postData['status'],
                    'category_id' => $postData['category_id'],
                    'user_id' => $postData['user_id'],
                    'published_at' => $postData['status'] === 'published' ? now() : null,
                    'views' => rand(10, 100),
                ]);
            }
        }
    }
}