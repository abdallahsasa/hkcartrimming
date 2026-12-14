<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSiteLaunched
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Always allow admin panel, livewire endpoints, and the coming-soon page itself to avoid loops
        if ($request->is('admin*') || 
            $request->is('livewire*') || 
            $request->is('coming-soon') || 
            $request->is('*/coming-soon') || 
            $request->routeIs('coming-soon')
        ) {
            return $next($request);
        }

        // Check if the site is launched via config or settings database table
        $isLaunchedEnv = (bool) config('app.launched', false);
        $isLaunchedDb = Setting::get('site_launched') === '1';

        // Check if user is logged in (allows administrators to preview the site before launching)
        $isAdmin = auth()->check();

        if ($isLaunchedEnv || $isLaunchedDb || $isAdmin) {
            return $next($request);
        }

        // Redirect public visitors to the coming-soon page
        return redirect()->route('coming-soon');
    }
}
