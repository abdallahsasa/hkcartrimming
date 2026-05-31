<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route()->parameter('locale');

        if (in_array($locale, ['ar', 'en'])) {
            app()->setLocale($locale);
        } else {
            app()->setLocale('en');
        }

        // Set direction (RTL for Arabic, LTR for English)
        view()->share('direction', app()->getLocale() === 'ar' ? 'rtl' : 'ltr');
        view()->share('currentLocale', app()->getLocale());

        // Configure URL default parameters for dynamic routing prefix injection
        URL::defaults([
            'locale' => app()->getLocale() === 'en' ? null : app()->getLocale(),
        ]);

        // Forget the locale parameter so it is not passed to controller actions
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
