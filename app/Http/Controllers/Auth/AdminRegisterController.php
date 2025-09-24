<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminRegisterController extends Controller
{
    public function registrationForm()
    {
        return view('auth.register_admin');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users',
            'password'   => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'admin',
        ]);

        event(new Registered($user));  
        return redirect()->route('verification.notice')->with('status', 'Please check your email for verification link.');
    }

    public function loginForm(){
        return view('auth.login_admin');

    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|string',
        ]);

        
        $user = User::where('email', $credentials['email'])->first();
        
       
        if ($user->role !== 'admin') {
            return back()->withErrors(['email' => 'You are not allowed to login from here.']);
        }
       
        if (! $user->hasVerifiedEmail()) {
            return back()->withErrors(['email' => 'Your email is not verified.']);
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();            
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
}
