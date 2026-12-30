<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$loginField => $data['login'], 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withErrors([
                'login' => 'Username/email atau kata sandi tidak valid.',
            ])->onlyInput('login');
        }

        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'login' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.',
            ]);
        }

        if ($user->isClient()) {
            Auth::logout();
            return redirect()->route('client-access.form')->withErrors([
                'access_code' => 'Akun klien menggunakan Kode Akses Unik (DOC-2026-001-TRX892), bukan username & password.',
            ]);
        }

        $request->session()->regenerate();
        ActivityLogger::log('login', 'Auth', "{$user->name} ({$user->roleLabel()}) masuk ke sistem internal.");

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            ActivityLogger::log('logout', 'Auth', "{$user->name} keluar dari sistem.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
