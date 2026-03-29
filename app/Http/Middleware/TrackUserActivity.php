<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only track activity for authenticated users
        if (auth()->check()) {
            $user = auth()->user();

            // Throttle updates to once per minute using session
            $lastTracked = session('last_activity_tracked');

            if (!$lastTracked || now()->diffInSeconds($lastTracked) >= 60) {
                $user->updateLastSeen();
                session(['last_activity_tracked' => now()]);
            }
        }

        return $next($request);
    }
}
