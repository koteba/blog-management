<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();
        
        // Check if user is a visitor
        if ($user->hasRole('Visitor')) {
            return $this->visitorDashboard();
        }
        
        // Admin/Editor dashboard
        $category = Category::count();

        $userCount = User::count();

        return view('dashboard', compact('user', 'category', 'userCount'));
    }
    
    private function visitorDashboard()
    {
        $user = auth()->user();
        $totalPosts = \App\Models\Post::where('status', 'published')->count();
        $totalCategories = Category::count();
        $recentPosts = \App\Models\Post::where('status', 'published')
                                      ->with('category')
                                      ->latest()
                                      ->take(5)
                                      ->get();
        
        return view('visitor.dashboard', compact('user', 'totalPosts', 'totalCategories', 'recentPosts'));
    }
}
