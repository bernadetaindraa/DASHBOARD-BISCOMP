<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('OTP Verification') }} | BCOMP - Garuda Daya Pratama Sejahtera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/bcomp.css') }}?v={{ file_exists(public_path('css/bcomp.css')) ? filemtime(public_path('css/bcomp.css')) : '1' }}">
</head>
<body class="auth-login-page">

    @if ($errors->any() || session('success'))
        <div class="bcomp-toast-stack bcomp-toast-stack-auth" aria-live="polite" aria-atomic="true">
            @if ($errors->any())
                <div class="alert-box alert-error bcomp-auto-alert js-auto-alert" role="alert" data-duration="3500">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span class="flex-grow-1">{{ $errors->first() }}</span>
                    <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
                </div>
            @elseif (session('success'))
                <div class="alert-box alert-success bcomp-auto-alert js-auto-alert" role="status" data-duration="2800">
                    <i class="bi bi-check-circle-fill"></i>
                    <span class="flex-grow-1">{{ session('success') }}</span>
                    <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
                </div>
            @endif
        </div>
    @endif

    <div class="login-container otp-container">
        <div class="brand-header">
            <div class="brand-logo">
                <img src="{{ asset('images/gdps-icon.webp') }}" alt="GDPS Logo">
            </div>
            <div class="brand-title">BCOMP</div>
        </div>

        <div class="welcome-text">
            <div class="otp-shield-badge">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1>{{ __('OTP Verification') }}</h1>
            <p>{{ __('Enter the 6-digit verification code sent to') }}</p>
            <div class="otp-email-pill">
                <i class="bi bi-envelope-check"></i>
                <span>{{ $maskedEmail }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('login.otp.verify') }}" id="otpVerifyForm">
            @csrf
            <input type="hidden" name="otp" id="otpHiddenInput" value="">

            <div class="otp-digit-grid" role="group" aria-label="{{ __('OTP Verification Code') }}">
                @for ($i = 0; $i < 6; $i++)
                    <input
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="1"
                        autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                        class="otp-digit-input @error('otp') input-error @enderror"
                        data-index="{{ $i }}"
                        aria-label="OTP Digit {{ $i + 1 }}"
                        {{ $i === 0 ? 'autofocus' : '' }}
                        required
                    >
                @endfor
            </div>

            <div class="otp-expiry-row">
                <i class="bi bi-clock"></i>
                <span id="otpExpiryText" data-seconds="{{ (int) $expiresInSeconds }}">
                    @if ($expiresInSeconds > 0)
                        {{ __('Code expires in') }} <strong id="otpExpiryCountdown">{{ sprintf('%02d:%02d', intdiv($expiresInSeconds, 60), $expiresInSeconds % 60) }}</strong>
                    @else
                        <span class="otp-expired-label">{{ __('Code expired. Please resend a new code.') }}</span>
                    @endif
                </span>
            </div>

            <button class="btn-sign-in" type="submit" id="otpSubmitBtn">
                <i class="bi bi-shield-check"></i>
                <span>{{ __('Verify & Sign In') }}</span>
            </button>
        </form>

        <div class="otp-actions-row">
            <form method="POST" action="{{ route('login.otp.resend') }}" id="otpResendForm">
                @csrf
                <button
                    type="submit"
                    id="otpResendBtn"
                    class="otp-link-btn"
                    data-cooldown="{{ (int) $resendWaitSeconds }}"
                    {{ $resendWaitSeconds > 0 ? 'disabled' : '' }}
                >
                    <i class="bi bi-arrow-clockwise"></i>
                    <span id="otpResendLabel">
                        @if ($resendWaitSeconds > 0)
                            {{ __('Resend OTP') }} ({{ $resendWaitSeconds }}s)
                        @else
                            {{ __('Resend OTP') }}
                        @endif
                    </span>
                </button>
            </form>

            <form method="POST" action="{{ route('login.otp.cancel') }}">
                @csrf
                <button type="submit" class="otp-link-btn otp-link-muted">
                    <i class="bi bi-arrow-left"></i>
                    <span>{{ __('Back to Login') }}</span>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const digits = Array.from(document.querySelectorAll('.otp-digit-input'));
            const hiddenInput = document.getElementById('otpHiddenInput');
            const verifyForm = document.getElementById('otpVerifyForm');

            function syncOtpValue() {
                if (!hiddenInput) return;
                hiddenInput.value = digits.map(function (el) { return el.value.replace(/\D/g, ''); }).join('');
            }

            digits.forEach(function (input, idx) {
                input.addEventListener('input', function () {
                    const clean = this.value.replace(/\D/g, '');
                    if (clean.length > 1) {
                        clean.slice(0, 6).split('').forEach(function (ch, offset) {
                            if (digits[offset]) digits[offset].value = ch;
                        });
                        const focusIdx = Math.min(clean.length, digits.length - 1);
                        digits[focusIdx].focus();
                    } else {
                        this.value = clean;
                        if (clean && idx < digits.length - 1) {
                            digits[idx + 1].focus();
                        }
                    }
                    syncOtpValue();
                });

                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Backspace' && !this.value && idx > 0) {
                        digits[idx - 1].value = '';
                        digits[idx - 1].focus();
                        syncOtpValue();
                    } else if (e.key === 'ArrowLeft' && idx > 0) {
                        e.preventDefault();
                        digits[idx - 1].focus();
                    } else if (e.key === 'ArrowRight' && idx < digits.length - 1) {
                        e.preventDefault();
                        digits[idx + 1].focus();
                    }
                });

                input.addEventListener('paste', function (e) {
                    const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
                    const clean = pasted.replace(/\D/g, '').slice(0, 6);
                    if (!clean) return;
                    e.preventDefault();
                    clean.split('').forEach(function (ch, offset) {
                        if (digits[offset]) digits[offset].value = ch;
                    });
                    const focusIdx = Math.min(clean.length, digits.length - 1);
                    digits[focusIdx].focus();
                    syncOtpValue();
                });

                input.addEventListener('focus', function () {
                    this.select();
                });
            });

            if (verifyForm) {
                verifyForm.addEventListener('submit', function () {
                    syncOtpValue();
                });
            }

            const expiryText = document.getElementById('otpExpiryText');
            const expiryCountdown = document.getElementById('otpExpiryCountdown');
            const expiredLabel = @json(__('Code expired. Please resend a new code.'));
            if (expiryText && expiryCountdown) {
                let secLeft = parseInt(expiryText.dataset.seconds || '0', 10);
                if (secLeft > 0) {
                    const expTimer = setInterval(function () {
                        secLeft -= 1;
                        if (secLeft <= 0) {
                            clearInterval(expTimer);
                            expiryText.innerHTML = '<span class="otp-expired-label">' + expiredLabel + '</span>';
                            return;
                        }
                        const mm = String(Math.floor(secLeft / 60)).padStart(2, '0');
                        const ss = String(secLeft % 60).padStart(2, '0');
                        expiryCountdown.textContent = mm + ':' + ss;
                    }, 1000);
                }
            }

            const resendBtn = document.getElementById('otpResendBtn');
            const resendLabel = document.getElementById('otpResendLabel');
            const resendBaseText = @json(__('Resend OTP'));
            if (resendBtn && resendLabel) {
                let waitSec = parseInt(resendBtn.dataset.cooldown || '0', 10);
                if (waitSec > 0) {
                    const resendTimer = setInterval(function () {
                        waitSec -= 1;
                        if (waitSec <= 0) {
                            clearInterval(resendTimer);
                            resendBtn.disabled = false;
                            resendLabel.textContent = resendBaseText;
                            return;
                        }
                        resendLabel.textContent = resendBaseText + ' (' + waitSec + 's)';
                    }, 1000);
                }
            }

            document.querySelectorAll('.js-auto-alert').forEach(function (alertEl) {
                const duration = Math.max(1200, parseInt(alertEl.dataset.duration || '3000', 10));
                alertEl.style.setProperty('--alert-duration', duration + 'ms');

                let remaining = duration;
                let startedAt = Date.now();
                let dismissed = false;
                let timerId = null;

                function dismissAlert() {
                    if (dismissed) return;
                    dismissed = true;
                    clearTimeout(timerId);
                    alertEl.classList.add('is-dismissing');
                    setTimeout(function () { alertEl.remove(); }, 300);
                }

                function startTimer() {
                    if (dismissed) return;
                    startedAt = Date.now();
                    alertEl.classList.remove('is-paused');
                    timerId = setTimeout(dismissAlert, remaining);
                }

                function pauseTimer() {
                    if (dismissed) return;
                    clearTimeout(timerId);
                    remaining = Math.max(0, remaining - (Date.now() - startedAt));
                    alertEl.classList.add('is-paused');
                }

                alertEl.addEventListener('mouseenter', pauseTimer);
                alertEl.addEventListener('mouseleave', startTimer);
                alertEl.querySelector('.js-alert-close')?.addEventListener('click', dismissAlert);
                startTimer();
            });
        });
    </script>
</body>
</html>
