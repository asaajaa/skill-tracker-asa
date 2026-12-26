<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController
{
    public function showLogin()
    {
        if (session('demo_logged_in')) {
            return redirect()->route('skills.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $expectedEmail = env('DEMO_LOGIN_EMAIL', 'demo@skilltracker.local');
        $expectedPassword = env('DEMO_LOGIN_PASSWORD', 'PasswordDemo123');

        if (
            hash_equals($expectedEmail, $credentials['email']) &&
            hash_equals($expectedPassword, $credentials['password'])
        ) {
            $request->session()->regenerate();
            session(['demo_logged_in' => true, 'demo_user' => $expectedEmail]);

            return redirect()->route('skills.index')->with('success', 'Berhasil masuk.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password demo tidak cocok.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['demo_logged_in', 'demo_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu sudah logout.');
    }
}
