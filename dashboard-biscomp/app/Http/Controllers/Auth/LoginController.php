<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginOtpMail;
use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Throwable;

class LoginController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 5;
    private const OTP_MAX_ATTEMPTS = 5;
    private const OTP_RESEND_COOLDOWN_SECONDS = 60;

    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $request->session()->forget('otp_pending');

        return view('auth.login');
    }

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

        $throttleKey = Str::lower($credentials['email'])
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => __('Too many login attempts. Please try again in :seconds seconds.', ['seconds' => $seconds]),
            ])->onlyInput('email');
        }

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], (string) $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'email' => __('The email or password you entered is incorrect.'),
            ])->onlyInput('email');
        }

        if (isset($user->is_active) && !$user->is_active) {
            return back()->withErrors([
                'email' => __('Your account is inactive. Please contact the administrator.'),
            ])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);

        try {
            $recipientEmail = $this->issueAndSendOtp($user, $request, $request->boolean('remember'));
        } catch (Throwable $e) {
            Log::error('Failed to send login OTP email.', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'email' => __('Failed to send OTP email. Please check the mail server configuration and try again.'),
            ])->onlyInput('email');
        }

        return redirect()
            ->route('login.otp')
            ->with('success', __('A 6-digit OTP verification code has been sent to :email.', [
                'email' => $this->maskEmail($recipientEmail),
            ]));
    }

    public function showOtpForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $pending = $request->session()->get('otp_pending');
        if (!is_array($pending) || empty($pending['user_id']) || empty($pending['otp_id'])) {
            return redirect()->route('login');
        }

        $user = User::find($pending['user_id']);
        $otp = LoginOtp::find($pending['otp_id']);

        if (!$user || !$otp || $otp->user_id !== $user->id) {
            $request->session()->forget('otp_pending');
            return redirect()->route('login')
                ->withErrors(['email' => __('Your OTP session has expired. Please sign in again.')]);
        }

        $recipientEmail = (string) ($pending['recipient_email'] ?? $otp->recipient_email ?? $user->email);
        $sentAt = (int) ($pending['sent_at'] ?? now()->timestamp);
        $resendWaitSeconds = max(0, self::OTP_RESEND_COOLDOWN_SECONDS - (now()->timestamp - $sentAt));
        $expiresInSeconds = $otp->expires_at
            ? max(0, $otp->expires_at->timestamp - now()->timestamp)
            : 0;

        return view('auth.verify-otp', [
            'maskedEmail' => $this->maskEmail($recipientEmail),
            'accountEmail' => $user->email,
            'resendWaitSeconds' => $resendWaitSeconds,
            'expiresInSeconds' => $expiresInSeconds,
            'otpExpiryMinutes' => self::OTP_EXPIRY_MINUTES,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $pending = $request->session()->get('otp_pending');
        if (!is_array($pending) || empty($pending['user_id']) || empty($pending['otp_id'])) {
            return redirect()->route('login')
                ->withErrors(['email' => __('Your OTP session has expired. Please sign in again.')]);
        }

        $rawCode = preg_replace('/\D+/', '', (string) $request->input('otp', ''));
        $request->merge(['otp' => $rawCode]);

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => __('Please enter the 6-digit OTP code.'),
            'otp.digits' => __('OTP code must be exactly 6 digits.'),
        ]);

        $user = User::find($pending['user_id']);
        $otp = LoginOtp::find($pending['otp_id']);

        if (!$user || !$otp || $otp->user_id !== $user->id) {
            $request->session()->forget('otp_pending');
            return redirect()->route('login')
                ->withErrors(['email' => __('Your OTP session has expired. Please sign in again.')]);
        }

        if ($otp->isUsed() || $otp->isExpired()) {
            return back()->withErrors([
                'otp' => __('This OTP code has expired. Please request a new code.'),
            ]);
        }

        if ($otp->hasExceededAttempts(self::OTP_MAX_ATTEMPTS)) {
            return back()->withErrors([
                'otp' => __('Too many incorrect OTP attempts. Please request a new code.'),
            ]);
        }

        if (!Hash::check($validated['otp'], $otp->code_hash)) {
            $otp->increment('attempts');
            $remaining = max(0, self::OTP_MAX_ATTEMPTS - $otp->fresh()->attempts);

            if ($remaining === 0) {
                $otp->update(['used_at' => now()]);
                return back()->withErrors([
                    'otp' => __('Too many incorrect OTP attempts. Please request a new code.'),
                ]);
            }

            return back()->withErrors([
                'otp' => __('Invalid OTP code. :remaining attempt(s) remaining.', ['remaining' => $remaining]),
            ]);
        }

        $otp->update(['used_at' => now()]);
        $remember = (bool) ($pending['remember'] ?? false);
        $request->session()->forget('otp_pending');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('otp_pending');
        if (!is_array($pending) || empty($pending['user_id'])) {
            return redirect()->route('login')
                ->withErrors(['email' => __('Your OTP session has expired. Please sign in again.')]);
        }

        $user = User::find($pending['user_id']);
        if (!$user) {
            $request->session()->forget('otp_pending');
            return redirect()->route('login')
                ->withErrors(['email' => __('Your OTP session has expired. Please sign in again.')]);
        }

        $sentAt = (int) ($pending['sent_at'] ?? 0);
        $elapsed = now()->timestamp - $sentAt;
        if ($elapsed < self::OTP_RESEND_COOLDOWN_SECONDS) {
            $remaining = self::OTP_RESEND_COOLDOWN_SECONDS - $elapsed;
            return back()->withErrors([
                'otp' => __('Please wait :seconds seconds before requesting a new OTP code.', ['seconds' => $remaining]),
            ]);
        }

        try {
            $recipientEmail = $this->issueAndSendOtp($user, $request, (bool) ($pending['remember'] ?? false));
        } catch (Throwable $e) {
            Log::error('Failed to resend login OTP email.', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'otp' => __('Failed to send OTP email. Please check the mail server configuration and try again.'),
            ]);
        }

        return redirect()
            ->route('login.otp')
            ->with('success', __('A new 6-digit OTP verification code has been sent to :email.', [
                'email' => $this->maskEmail($recipientEmail),
            ]));
    }

    public function cancelOtp(Request $request)
    {
        $pending = $request->session()->get('otp_pending');
        if (is_array($pending) && !empty($pending['otp_id'])) {
            LoginOtp::where('id', $pending['otp_id'])
                ->whereNull('used_at')
                ->update(['used_at' => now()]);
        }

        $request->session()->forget('otp_pending');

        return redirect()->route('login');
    }

    private function issueAndSendOtp(User $user, Request $request, bool $remember): string
    {
        $overrideRecipient = trim((string) config('mail.otp_override_recipient', ''));
        $recipientEmail = $overrideRecipient !== '' ? $overrideRecipient : (string) $user->email;

        LoginOtp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $plainCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'recipient_email' => $recipientEmail,
            'code_hash' => Hash::make($plainCode),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to($recipientEmail)->send(new LoginOtpMail($user, $plainCode, self::OTP_EXPIRY_MINUTES));
        } catch (Throwable $e) {
            $otp->delete();
            throw $e;
        }

        $request->session()->put('otp_pending', [
            'user_id' => $user->id,
            'otp_id' => $otp->id,
            'recipient_email' => $recipientEmail,
            'remember' => $remember,
            'sent_at' => now()->timestamp,
        ]);

        return $recipientEmail;
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }

        [$local, $domain] = $parts;
        $len = strlen($local);
        if ($len <= 2) {
            $maskedLocal = substr($local, 0, 1) . str_repeat('*', max(1, $len - 1));
        } else {
            $maskedLocal = substr($local, 0, 2) . str_repeat('*', min(5, $len - 2)) . substr($local, -1);
        }

        return $maskedLocal . '@' . $domain;
    }

    public function redirectToMicrosoft()
    {
        return back()->withErrors([
            'email' => __('Microsoft 365 SSO integration is not configured on the server yet.'),
        ]);
    }

    public function handleMicrosoftCallback()
    {
    }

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
