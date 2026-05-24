<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * SetLocale Middleware
 * Syllabus: Middleware, Localization, Sessions, Cookies
 *
 * Reads the locale from session (set via HomeController::setLanguage),
 * falls back to cookie, then to application default.
 */
class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: Session > Cookie > Config default
        $locale = $request->session()->get('locale')
                ?? $request->cookie('locale')
                ?? config('app.locale', 'en');

        // Only allow supported locales
        $supported = ['en', 'hi'];
        if (!in_array($locale, $supported)) {
            $locale = 'en';
        }

        // Set the application locale (Syllabus: Localization)
        App::setLocale($locale);

        return $next($request);
    }
}
