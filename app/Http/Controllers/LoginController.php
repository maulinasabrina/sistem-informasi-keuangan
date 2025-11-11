<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Validasi request

        $credentials = $request->only('username', 'password');
        // dd($credentials);

        if (Auth::attempt($credentials)) {
            // Login berhasil
            return redirect()->intended('/dashboard');
        } else {
            // Login gagal
            return redirect('/login')->withErrors(['error' => 'Username atau password salah.']);
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }

    
}
