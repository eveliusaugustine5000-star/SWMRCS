<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Check credentials (using email)
        $credentials = $request->only('email', 'password');
        
        // Check if user exists and is active
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email hii haijasajiliwa.',
            ])->onlyInput('email');
        }

        if ($user->status !== 'active') {
            return back()->withErrors([
                'email' => 'Akaunti yako haijaamilishwa. Tafadhali wasiliana na msimamizi.',
            ])->onlyInput('email');
        }

        // Attempt login
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // get logged in user
            $user = Auth::user();

            if ($user) {
                $user->update([
                    'last_login' => now()
                ]);
            }

            // 👇 CHECK IF USER NEEDS TO CHANGE PASSWORD
            if ($user->must_change_password == true && $user->role == 'customer') {
                return redirect()->route('password.change')
                    ->with('warning', 'This is your first login. Please change your password.');
            }

            return $this->redirectToDashboard($user);
        }

        return back()->withErrors([
            'password' => 'Password si sahihi.',
        ])->onlyInput('email');
    }

    protected function redirectToDashboard($user)
    {
        if ($user->role === 'administrator') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->role === 'manager') {
            return redirect()->intended('/manager/dashboard');
        } elseif ($user->role === 'customer') {
            return redirect()->intended('/customer/dashboard');
        } else {
            return redirect()->intended('/dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}