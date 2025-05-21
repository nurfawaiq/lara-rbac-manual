<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Hapus remember_token user
        // if (Auth::check()) {
        //     $user = Auth::user();
        //     $user->setRememberToken(null);
        //     $user->save();
        // }

        // 1. Logout user dari sistem (menghapus autentikasi user yang sedang login)
        Auth::logout();
        // 2. Menghapus semua data session agar tidak bisa digunakan lagi
        $request->session()->invalidate();
        // 3. Membuat ulang CSRF token untuk keamanan (mencegah CSRF attack)
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
