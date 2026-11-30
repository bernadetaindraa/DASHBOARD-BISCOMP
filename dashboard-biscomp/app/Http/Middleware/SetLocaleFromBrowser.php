<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromBrowser
{
    public const SUPPORTED_LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->resolveLocale($request);

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }

    protected function resolveLocale(Request $request): string
    {
        // 1. Jika pengguna memilih bahasa secara manual melalui session, gunakan pilihan tersebut.
        if ($request->hasSession()) {
            $sessionLocale = $request->session()->get('app_locale');
            if (is_string($sessionLocale) && in_array($sessionLocale, self::SUPPORTED_LOCALES, true)) {
                return $sessionLocale;
            }
        }

        // 2. Default (Auto): deteksi otomatis sesuai bahasa laptop / browser (header Accept-Language).
        foreach ($request->getLanguages() as $lang) {
            $normalized = strtolower(str_replace('-', '_', (string) $lang));
            $primary = explode('_', $normalized)[0] ?? '';

            if ($primary === 'id' || $primary === 'in') {
                return 'id';
            }

            if ($primary === 'en') {
                return 'en';
            }
        }

        $fallback = strtolower((string) config('app.locale', 'en'));

        return in_array($fallback, self::SUPPORTED_LOCALES, true) ? $fallback : 'en';
    }
}
