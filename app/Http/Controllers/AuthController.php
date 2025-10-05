<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use App\Models\Master;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerPage(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email'=> 'required|email',
            'password' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);
        return redirect()->intended(route('dashboard', absolute:false));
    }
    // Show login page
    public function loginPage()
    {
        return view('auth.login');
    }

    // Handle login
    public function postLogin(Request $request)
    {
        // ✅ Validate request directly (no manual Validator::make)
        $credential = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email is required',
            'email.email'    => 'Please enter a valid email address',
            'password.required' => 'Password is required',
        ]);

        // Hash::make($request->password);

        if(Auth::attempt($credential)){   
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard', absolute:false));
        }
        

        return back()->withErrors(['email' => "Provided credential do not match with records"])->withInput();
    }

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
