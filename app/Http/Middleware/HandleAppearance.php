<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class HandleAppearance
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $appearance = 'system';

        if ($request->user()) {
            $theme = $request->user()->theme; // null or 'light'|'dark'|'system'
            if ($theme === 'light' || $theme === 'dark') {
                $appearance = $theme;
            } else {
                // theme is null or 'system' -> follow system, but also allow cookie/local fallback hint
                $cookie = $request->cookie('appearance');
                if (in_array($cookie, ['light', 'dark', 'system'], true)) {
                    $appearance = $cookie;
                } else {
                    $appearance = 'system';
                }
            }
        } else {
            $cookie = $request->cookie('appearance');
            if (in_array($cookie, ['light', 'dark', 'system'], true)) {
                $appearance = $cookie;
            } else {
                $appearance = 'system';
            }
        }

        View::share('appearance', $appearance);

        return $next($request);
    }
}
