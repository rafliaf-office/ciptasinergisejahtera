<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PreventBackHistory
{
    public const AUTH_MARKER_COOKIE = 'depo_auth_active';

    /**
     * Prevent browser HTTP cache / bfcache on authenticated & auth pages,
     * revoke sessions for banned/inactive users immediately, and keep the
     * client-readable auth session marker cookie in sync with server Auth state.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user && in_array(strtolower((string) ($user->status ?? 'active')), ['banned', 'inactive'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $response = $request->expectsJson()
                    ? response()->json([
                        'authenticated' => false,
                        'message' => 'Sesi Anda berakhir karena akun tidak aktif atau diblokir.',
                    ], 401)
                    : redirect()->route('login')->withErrors([
                        'email' => 'Sesi Anda berakhir karena akun tidak aktif atau diblokir.',
                    ]);

                $this->applyNoCacheHeaders($response);
                $response->headers->setCookie(Cookie::forget(self::AUTH_MARKER_COOKIE, '/'));

                return $response;
            }
        }

        $response = $next($request);

        if (!$response instanceof BinaryFileResponse && !$response instanceof StreamedResponse) {
            $this->applyNoCacheHeaders($response);
        }

        if ($request->hasSession()) {
            if (Auth::check()) {
                $response->headers->setCookie(cookie(
                    self::AUTH_MARKER_COOKIE,
                    '1',
                    0,
                    '/',
                    null,
                    $request->isSecure(),
                    false,
                    false,
                    'lax'
                ));
            } else {
                $response->headers->setCookie(Cookie::forget(self::AUTH_MARKER_COOKIE, '/'));
            }
        }

        return $response;
    }

    private function applyNoCacheHeaders(Response $response): void
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }
}
