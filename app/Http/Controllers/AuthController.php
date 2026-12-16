<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBerdasarkanPeran();
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'kata_sandi' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('ingat_saya');

        if (! Auth::attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['kata_sandi'],
        ], $remember)) {
            return back()
                ->withInput($request->only('username', 'ingat_saya'))
                ->withErrors(['username' => 'Username atau kata sandi yang Anda masukkan tidak sesuai.']);
        }

        $user = Auth::user();

        if (! $user->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.']);
        }

        if ($user->isPetugas() && $user->pos && ! $user->pos->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Pos yang ditugaskan pada akun ini sedang tidak aktif.']);
        }

        $request->session()->regenerate();

        return $this->redirectBerdasarkanPeran();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('sukses', 'Anda telah berhasil keluar dari sistem.');
    }

    private function redirectBerdasarkanPeran(): RedirectResponse
    {
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            return redirect()->intended(route('admin.beranda'));
        }

        return redirect()->intended(route('petugas.beranda'));
    }
}
