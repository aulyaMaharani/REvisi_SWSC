<?php

namespace App\Http\Controllers; // Sesuaikan dengan folder Anda

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;

class ResetPasswordController extends Controller
{
    // Ini adalah fungsi yang Anda tanyakan
    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        // Simpan password baru (Otomatis menggunakan Bcrypt karena Hash::make)
        $user->password = Hash::make($request->password);
        $user->setRememberToken(Str::random(60));
        $user->save();

        // Hapus token reset agar tidak bisa dipakai lagi (Opsional tapi disarankan)
        \DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui! Silakan login.');
    }

    // Tambahkan juga fungsi ini agar halaman form reset bisa terbuka
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }
}