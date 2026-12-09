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
            'email.required' => __('Email is required.'),
            'email.email' => __('Please enter a valid email address.'),
            'password.required' => __('Password is required.'),
        ]);

        // Membatasi percobaan login untuk keamanan.
        $throttleKey = Str::lower($credentials['email'])
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => __('Too many login attempts. Please try again in :seconds seconds.', ['seconds' => $seconds]),
            ])->onlyInput('email');
        }

        // Memeriksa email dan password.
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'email' => __('The email or password you entered is incorrect.'),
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
            'email' => __('Microsoft 365 SSO integration is not configured on the server yet.'),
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
        $savedLocale = $request->session()->get('app_locale');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (is_string($savedLocale) && in_array($savedLocale, ['id', 'en'], true)) {
            $request->session()->put('app_locale', $savedLocale);
        }

        return redirect()->route('login')
            ->with('success', __('You have successfully signed out.'));
    }
}
