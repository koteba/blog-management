<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\MangeuserController;
use App\Http\Controllers\MaterialController;

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicAuthController;

// Public homepage (visitors). Authenticated users redirected to dashboard.
Route::get('/', [PublicController::class, 'index'])->name('home');

// Public site view for admins/editors (no redirect)
Route::get('/site', [PublicController::class, 'siteView'])->name('public.site');

// Public blog routes (visitor-friendly)
Route::get('/blog', [\App\Http\Controllers\PostController::class, 'publicIndex'])->name('blog.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\PostController::class, 'publicShow'])->name('blog.show');

// Public pages
Route::get('/about', function() { return view('public.about'); })->name('about');
Route::get('/contact', function() { return view('public.contact'); })->name('contact');
Route::get('/privacy', function() { return view('public.privacy'); })->name('privacy');
Route::get('/terms', function() { return view('public.terms'); })->name('terms');
Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'publicIndex'])->name('public.categories.index');

// Public registration for visitors (assign Visitor role automatically)
Route::get('/join', [PublicAuthController::class, 'showRegisterForm'])->name('public.register.show');
Route::post('/join', [PublicAuthController::class, 'register'])->name('public.register');

// Comments (visitor can read, only auth can create/update/delete)
Route::post('/posts/{post}/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('posts.comments.store')->middleware('auth');
Route::put('/posts/{post}/comments/{comment}', [App\Http\Controllers\CommentController::class, 'update'])->name('posts.comments.update')->middleware('auth');
Route::delete('/posts/{post}/comments/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('posts.comments.destroy')->middleware('auth');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard routes based on roles
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    
    // Admin only routes
    Route::middleware('spatie.role:System Admin')->group(function () {
        Route::get('/admin/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('admin.dashboard');
        Route::resource('users', MangeuserController::class);
        // Roles management (System Admin)
        Route::resource('roles', App\Http\Controllers\RoleController::class);
    });
    
    // Editor and Admin routes
    Route::middleware('spatie.role:System Admin|Editor')->group(function () {
        Route::get('/editor/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('editor.dashboard');
        
        // Categories with permissions
        Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories.index')->middleware('spatie.permission:view categories');
        Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('categories.create')->middleware('spatie.permission:create categories');
        Route::post('/admin/categories', [CategoryController::class, 'store'])->name('categories.store')->middleware('spatie.permission:create categories');
        Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit')->middleware('spatie.permission:edit categories');
        Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('categories.update')->middleware('spatie.permission:edit categories');
        Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy')->middleware('spatie.permission:delete categories');
        Route::get('/admin/categories/{category}', [CategoryController::class, 'show'])->name('categories.show')->middleware('spatie.permission:view categories');
        
        // Materials removed from the application
        

        
        // Posts with permissions
        Route::get('/posts', [\App\Http\Controllers\PostController::class, 'index'])->name('posts.index')->middleware('spatie.permission:view posts');
        Route::get('/posts/create', [\App\Http\Controllers\PostController::class, 'create'])->name('posts.create')->middleware('spatie.permission:create posts');
        Route::post('/posts', [\App\Http\Controllers\PostController::class, 'store'])->name('posts.store')->middleware('spatie.permission:create posts');
        Route::get('/posts/{post}/edit', [\App\Http\Controllers\PostController::class, 'edit'])->name('posts.edit')->middleware('spatie.permission:edit posts');
        Route::put('/posts/{post}', [\App\Http\Controllers\PostController::class, 'update'])->name('posts.update')->middleware('spatie.permission:edit posts');
        Route::delete('/posts/{post}', [\App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy')->middleware('spatie.permission:delete posts');
        Route::get('/posts/{post}', [\App\Http\Controllers\PostController::class, 'show'])->name('posts.show')->middleware('spatie.permission:view posts');
        Route::patch('/posts/{post}/publish', [\App\Http\Controllers\PostController::class, 'publish'])->name('posts.publish')->middleware('spatie.permission:publish posts');
        Route::patch('/posts/{post}/unpublish', [\App\Http\Controllers\PostController::class, 'unpublish'])->name('posts.unpublish')->middleware('spatie.permission:publish posts');
    });
    
    // Visitor dashboard
    Route::middleware('spatie.role:Visitor')->group(function () {
        Route::get('/visitor/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('visitor.dashboard');
    });
    
    // All authenticated users
    Route::get('/403', [ErrorController::class, 'index'])->name('error');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});