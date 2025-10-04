<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show login page
    public function loginPage()
    {
        return view('auth.login');
    }

    // Handle login
    public function postLogin(Request $request)
{
    // ✅ Validate request directly (no manual Validator::make)
    $validated = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ], [
        'email.required' => 'Email is required',
        'email.email'    => 'Please enter a valid email address',
        'password.required' => 'Password is required',
    ]);

    // ✅ Attempt login with Auth::attempt
    if (Auth::attempt([
        'email'    => $validated['email'],
        'password' => $validated['password'],
        'user_type'=> 3 // your legacy logic for type=3
    ])) {
        $request->session()->regenerate(); // prevents session fixation

        return redirect()->route('admin.dashboard')
            ->with('success', trans('admin::users.login.success'));
    }

    // ❌ Login failed
    return back()->withErrors([
        'email' => "no login",
    ])->withInput();
}

    // Show register page


    // Handle register

    // Dashboard
    public function dashboard()
    {
        return view('dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }
}
