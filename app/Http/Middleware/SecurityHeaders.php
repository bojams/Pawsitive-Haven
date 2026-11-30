<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // X-Content-Type-Options: prevent MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // X-Frame-Options: prevent clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Referrer-Policy: control referrer information
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions-Policy: disable sensitive APIs globally
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // Content-Security-Policy: compatible with Laravel + Inertia + Vite.
        // Skipped locally because the Vite dev server serves scripts, styles
        // and fonts from its own origin, which 'self' would block.
        if (! app()->environment('local')) {
            $csp = "default-src 'self';
                style-src 'self' 'unsafe-inline';
                script-src 'self';
                connect-src 'self' ws: wss:;
                img-src 'self' data: blob:;
                font-src 'self';
                object-src 'none';
                base-uri 'self';
                form-action 'self';";
            $response->headers->set('Content-Security-Policy', $csp);
        }

        // Strict-Transport-Security: only add when request is secure (HTTPS)
        // Do NOT add unconditionally — would break local http development
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        return $response;
    }
}
