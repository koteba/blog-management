<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['store','update','destroy']);
    }

    public function store(Request $request, Post $post)
    {
        $data = $request->validate([
            'body' => ['required','string','min:3'],
        ]);

        $comment = $post->comments()->create([
            'user_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        return redirect()->route('blog.show', $post->slug)->with('success', 'تم إضافة تعليقك.');
    }

    public function update(Request $request, Post $post, Comment $comment)
    {
        // authorize
        if (Auth::id() !== $comment->user_id) {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required','string','min:3'],
        ]);

        $comment->update(['body' => $data['body']]);

        return redirect()->route('blog.show', $post->slug)->with('success', 'تم تحديث تعليقك.');
    }

    public function destroy(Post $post, Comment $comment)
    {
        if (Auth::id() !== $comment->user_id && ! Auth::user()->hasRole('System Admin')) {
            abort(403);
        }

        $comment->delete();

        return redirect()->route('blog.show', $post->slug)->with('success', 'تم حذف التعليق.');
    }
}
