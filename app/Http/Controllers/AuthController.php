<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 🔐 Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    // 🔐 Register Page
    public function showRegister()
    {
        return view('auth.register');
    }

    // 🚀 Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:student,recruiter'
        ], [
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Invalid email format',
            'email.unique' => 'Email already exists ❌',
            'password.required' => 'Password is required',
            'password.confirmed' => 'Password not matched',
            'role.required' => 'Role must be selected'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', '✅ Registration successful!');
    }

    // 🔥 Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', $request->role)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }

        Auth::login($user);

        // 🎯 Role based redirect
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        } elseif ($user->role === 'recruiter') {
            return redirect('/recruiter/dashboard');
        } else {
            return redirect('/student/dashboard');
        }
    }

    // 🚪 Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}