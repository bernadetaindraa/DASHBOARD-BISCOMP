<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses login menggunakan email dan password.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Membatasi percobaan login untuk keamanan.
        $throttleKey = Str::lower($credentials['email'])
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Silakan coba kembali dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        // Memeriksa email dan password.
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])->onlyInput('email');
        }

        // Menghapus penghitung percobaan login.
        RateLimiter::clear($throttleKey);

        // Memperbarui session setelah login berhasil.
        $request->session()->regenerate();

        // Dashboard akan mengarahkan user sesuai role.
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Redirect ke halaman login Microsoft 365 (SSO).
     * Membutuhkan package: laravel/socialite & socialiteproviders/microsoft
     */
    public function redirectToMicrosoft()
    {
        // Jika sudah install Laravel Socialite Microsoft, gunakan baris di bawah:
        // return \Laravel\Socialite\Facades\Socialite::driver('microsoft')->redirect();

        return back()->withErrors([
            'email' => 'Integrasi Microsoft 365 SSO belum dikonfigurasi di server.',
        ]);
    }

    /**
     * Menangani callback dari Microsoft 365 setelah user berhasil login.
     */
    public function handleMicrosoftCallback()
    {
        /* Contoh implementasi jika menggunakan Laravel Socialite:
        $microsoftUser = \Laravel\Socialite\Facades\Socialite::driver('microsoft')->user();
        
        $user = \App\Models\User::where('email', $microsoftUser->getEmail())->first();
        
        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Microsoft Anda tidak terdaftar di sistem BComp GDPS.'
            ]);
        }

        Auth::login($user);
        return redirect()->intended(route('dashboard'));
        */
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}