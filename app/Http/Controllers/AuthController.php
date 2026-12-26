<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['login' => ['required', 'string'], 'password' => ['required', 'string']]);

        $key = Str::lower($request->string('login')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'login' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }

        $field = str_contains($request->input('login'), '@') ? 'email' : 'username';
        $credentials = [$field => $request->input('login'), 'password' => $request->input('password')];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['login' => __('auth.failed')]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return $request->user()->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('home'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        Auth::login(User::create($data + ['username' => $this->usernameFrom($data['email'])]));
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'Akun Anda sudah siap. Selamat datang di Toscana.');
    }

    /** Nama pengguna dibuat dari email, supaya form pendaftaran cukup tiga isian. */
    private function usernameFrom(string $email): string
    {
        $base = Str::limit(preg_replace('/[^a-z0-9_-]/', '', Str::lower(Str::before($email, '@'))), 40, '') ?: 'tamu';
        for ($name = $base, $n = 2; User::where('username', $name)->exists(); $n++) {
            $name = $base.$n;
        }

        return $name;
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
