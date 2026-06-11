<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function actionLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            // credential adalah data yang digunakan untuk melakukan autentikasi, dalam hal ini adalah email dan password. Data tersebut divalidasi dengan aturan required (wajib diisi) dan email (harus berupa email yang valid) untuk email, serta required untuk password.
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
            // Auth::attempt() adalah metode yang digunakan untuk mencoba melakukan autentikasi dengan menggunakan data
        }

        return back()->withErrors([
            'email' => 'Email atau password yang anda masukan tidak valid',
        ]);

    }

    public function actionLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
