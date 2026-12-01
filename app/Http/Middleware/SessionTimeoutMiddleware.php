<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeoutMiddleware
{
    public const TIMEOUT_SECONDS = 15 * 60;

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && ! $request->routeIs('logout')) {
            $lastActivity = $request->session()->get('last_activity');

            if ($lastActivity !== null && (now()->timestamp - (int) $lastActivity) >= self::TIMEOUT_SECONDS) {
                AuthenticatedSessionController::performLogout($request);

                if ($request->expectsJson()) {
                    return response()
                        ->json(['message' => 'Sesi berakhir karena tidak aktif selama 15 menit.'], 401)
                        ->header('Clear-Site-Data', '"cache"')
                        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
                }

                return redirect()
                    ->route('login')
                    ->with('status', 'Sesi Anda telah berakhir karena tab ditutup atau tidak aktif selama 15 menit.')
                    ->header('Clear-Site-Data', '"cache"')
                    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            }

            $request->session()->put('last_activity', now()->timestamp);
        }

        $response = $next($request);

        if (Auth::check()) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        return $response;
    }
}
