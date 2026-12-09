<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('Auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {

    }

    // Logout pengguna
    public function logout()
    {

    }
}
