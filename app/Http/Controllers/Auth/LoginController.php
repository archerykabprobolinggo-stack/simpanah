<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = trim($credentials['username']);

        if (Auth::attempt(['username' => $username, 'password' => $credentials['password']], $request->remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $role = strtolower(trim((string) ($user->role ?? '')));

            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if (in_array($role, ['coach', 'pelatih'])) {
                return redirect('/coach/dashboard');
            }

            return redirect('/athlete/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password yang dimasukkan salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}