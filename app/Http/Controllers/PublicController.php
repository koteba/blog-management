<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PublicController extends Controller
{
    /**
     * Show the public homepage for all users.
     */
    public function index(Request $request)
    {
        $posts = Post::where('status', 'published')->latest()->take(6)->get();

        return view('public.home', compact('posts'));
    }

    /**
     * Show the public site view for admins/editors without redirect
     */
    public function siteView(Request $request)
    {
        $posts = Post::where('status', 'published')->latest()->take(6)->get();
        return view('public.home', compact('posts'));
    }
}
