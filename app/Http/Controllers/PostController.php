<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\Posts\StorePostRequest;
use App\Http\Requests\Posts\UpdatePostRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::user()->can('view posts')) {
            return redirect(route('error'));
        }

        $query = Post::with(['category', 'user']);
        
        // If user is Editor, show only their posts
        if (Auth::user()->hasRole('Editor')) {
            $query->where('user_id', Auth::id());
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category') || $request->filled('category_id')) {
            $catId = $request->get('category', $request->get('category_id'));
            $query->byCategory($catId);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $posts = $query->latest()->paginate(25)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function create()
    {
        if (! Auth::user()->can('create posts')) {
            return redirect(route('error'));
        }

        $categories = Category::orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    public function store(StorePostRequest $request)
    {
        if (! Auth::user()->can('create posts')) {
            return redirect(route('error'));
        }

        $data = $request->validated();
        $data['user_id'] = Auth::id();

        // Set published_at only if status is published
        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->uploadImage($request->file('featured_image'));
        }

        if (empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'تم إضافة المقال بنجاح');
    }

    public function show(Post $post)
    {
        if (! Auth::user()->can('view posts')) {
            return redirect(route('error'));
        }

        $post->load(['category', 'user']);
        $post->incrementViews();

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        if (! Auth::user()->can('edit posts')) {
            return redirect(route('error'));
        }

        $categories = Category::orderBy('name')->get();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        if (! Auth::user()->can('edit posts')) {
            return redirect(route('error'));
        }

        $data = $request->validated();

        // Set published_at when changing to published status
        if ($data['status'] === 'published' && $post->status !== 'published') {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = $this->uploadImage($request->file('featured_image'));
        }

        if (! empty($data['title']) && $data['title'] !== $post->title && empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $post->id);
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'تم تعديل المقال بنجاح');
    }

    public function destroy(Post $post)
    {
        if (! Auth::user()->can('delete posts')) {
            return redirect(route('error'));
        }

        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('delete', 'تم حذف المقال بنجاح');
    }

    public function publish(Post $post)
    {
        if (! Auth::user()->can('publish posts')) {
            return redirect(route('error'));
        }

        $post->update(['status' => 'published', 'published_at' => now()]);
        return back()->with('success', 'تم نشر المقال بنجاح');
    }

    /**
     * Public listing for visitors — responsive, filterable.
     */
    public function publicIndex(Request $request)
    {
        $query = Post::with(['category', 'user'])->where('status', 'published');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->byCategory($request->get('category'));
        }

        // sorting: latest or popular
        if ($request->get('sort') === 'popular') {
            $query->orderBy('views', 'desc');
        } else {
            $query->latest();
        }

        $posts = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('posts.public_index', compact('posts', 'categories'));
    }

    /**
     * Public single post view by slug.
     */
    public function publicShow($slug)
    {
        $post = Post::with(['category', 'user'])->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $post->incrementViews();
        return view('posts.public_show', compact('post'));
    }

    public function unpublish(Post $post)
    {
        if (! Auth::user()->can('publish posts')) {
            return redirect(route('error'));
        }

        $post->update(['status' => 'draft']);
        return back()->with('success', 'تم إلغاء نشر المقال');
    }

    // helpers
    private function uploadImage($file)
    {
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('posts', $filename, 'public');
    }

    private function generateUniqueSlug($title, $excludeId = null)
    {
        $slug = Str::slug($title);
        $original = $slug;
        $i = 1;
        while (Post::where('slug', $slug)->when($excludeId, function ($q) use ($excludeId) { return $q->where('id', '!=', $excludeId); })->exists()) {
            $slug = $original . '-' . $i;
            $i++;
        }
        return $slug;
    }
}