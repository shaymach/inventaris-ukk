<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (auth()->attempt($credentials)) {
    $request->session()->regenerate();

    // LOGIKA REDIRECT LANGSUNG KE HALAMAN ADMIN
    if (auth()->user()->role == 'admin') {
        // Kita arahkan langsung ke route 'users.admin' (Halaman tabel admin)
        return redirect()->route('users.admin');
    } else {
        // Operator tetap ke peminjaman atau dashboard staff
        return redirect()->route('lending.index');
    }
}

    // Kalau gagal, balik lagi ke login dengan pesan error
    return back()->withErrors([
        'email' => 'Email atau password salah!',
    ]);
}

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
