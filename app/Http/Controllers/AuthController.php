<?php

namespace App\Http\Controllers;

use App\Support\EbookCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = EbookCatalog::findUserByEmail($credentials['email']);

        if (! $user || ! password_verify($credentials['password'], $user['password_hash'])) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->withInput();
        }

        $request->session()->put('pembeli_email', $user['email']);
        $request->session()->put('pembeli_name', $user['nama']);

        return redirect()->route('portal');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('pembeli_email');
        $request->session()->forget('pembeli_name');

        return redirect()->route('home');
    }
}
