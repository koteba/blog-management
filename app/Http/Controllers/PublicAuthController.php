<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class PublicAuthController extends Controller
{
    // Show public registration form (no role selector)
    public function showRegisterForm()
    {
        return view('public.register');
    }

    // Handle registration and assign Visitor role
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','string','email','max:255','unique:users,email'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Ensure Visitor role exists and assign it
        try {
            $role = Role::firstOrCreate(['name' => 'Visitor']);
            $user->assignRole($role);
        } catch (\Throwable $e) {
            // If assigning role fails, continue without crashing; consider logging
        }

        Auth::login($user);

        return redirect()->route('home')->with('success', 'تم إنشاء الحساب وتسجيل الدخول.');
    }
}
