<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    /*
    | Trait ini berisi logika untuk mengirimkan link reset password
    | ke email pengguna secara otomatis.
    */
    use SendsPasswordResetEmails;
    public function showLinkRequestForm()
    {
        return view('Auth.passwords.email');
    }
}