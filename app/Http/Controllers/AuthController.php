<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* Register View */
    public function registerForm()
    {
        return view('auth.register');
    }

    /* Register Logic */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'min:8'
            ],
            'password_confirmation' => 'required|same:password',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login.form')
            ->with('success', 'Registration successful! Redirecting to login...');
    }

    /* Login View */
    public function loginForm()
    {
        return view('auth.login');
    }

    /* Login Logic */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:users,email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->route('dashboard')
                ->with('success', 'Login successful! Redirecting to dashboard...');
        }

        return back()->with('error', 'Invalid login credentials');
    }

    /* Dashboard */
    public function dashboard()
    {
        return view('dashboard');
    }

    /* Logout */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login.form')->with('success', 'Logged out successfully');
    }
}
