<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Login') }} | BCOMP - Garuda Daya Pratama Sejahtera</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Unified Application Stylesheet -->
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

    <div class="login-container">
        <div class="brand-header">
            <div class="brand-logo">
                <img src="{{ asset('images/gdps-icon.webp') }}" alt="GDPS Logo">
            </div>
            <div class="brand-title">BCOMP</div>
        </div>

        <div class="welcome-text">
            <h1>{{ __('Welcome back') }}</h1>
            <p>{{ __('Sign in to access your Business Compliance Dashboard.') }}</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">{{ __('Email Address') }}</label>
                <div class="input-wrapper">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="name@garudapratama.com"
                        autocomplete="username"
                        class="@error('email') input-error @enderror"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="field">
                <label for="password">{{ __('Password') }}</label>
                <div class="input-wrapper password-box">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="{{ __('Enter your password') }}"
                        autocomplete="current-password"
                        class="@error('password') input-error @enderror"
                        required
                    >
                    <button
                        class="toggle-password"
                        type="button"
                        aria-controls="password"
                        aria-label="{{ __('Toggle password visibility') }}"
                        onclick="togglePassword()"
                    >
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <label class="remember-row" for="remember">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <span>{{ __('Keep me signed in') }}</span>
            </label>

            <button class="btn-sign-in" type="submit">{{ __('Sign in') }}</button>
        </form>

        <div class="divider">{{ __('OR CONTINUE WITH') }}</div>

        <a href="{{ route('microsoft.login') }}" class="btn-microsoft">
            <svg width="17" height="17" viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg">
                <rect x="1" y="1" width="9" height="9" fill="#f25022"/>
                <rect x="11" y="1" width="9" height="9" fill="#7fba00"/>
                <rect x="1" y="11" width="9" height="9" fill="#01a4ef"/>
                <rect x="11" y="11" width="9" height="9" fill="#ffb900"/>
            </svg>
            {{ __('Continue with Microsoft') }}
        </a>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            const isVisible = input.type === 'text';

            input.type = isVisible ? 'password' : 'text';
            icon.className = isVisible ? 'bi bi-eye' : 'bi bi-eye-slash';
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-auto-alert').forEach(function (alertEl) {
                const duration = Math.max(1500, parseInt(alertEl.dataset.duration || '5000', 10));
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
