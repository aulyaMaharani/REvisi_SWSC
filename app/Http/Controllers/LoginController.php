<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi user
     */
    public function authenticate(Request $request)
{
    // Ubah 'username' menjadi 'email' di sini
    $request->validate([
        'email' => 'required|email', 
        'password' => 'required'
    ], [
        // Ganti pesan error kustomnya juga
        'email.required' => 'Email wajib diisi.',
        'password.required' => 'Password wajib diisi.'
    ]);

    // Update credential agar mencari kolom email di database
    $credentials = [
        'email' => $request->email,
        'password' => $request->password
    ];

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('index');
    }

    return back()->with('error', 'Email atau password tidak sesuai.')->withInput();
}

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
