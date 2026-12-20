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
        $user = $request->user();

        if ($user !== null) {
            $theme = $user->theme;
            $appearance = in_array($theme, ['light', 'dark'], true) ? $theme : 'system';
        } else {
            $cookie = $request->cookie('appearance');
            $appearance = in_array($cookie, ['light', 'dark', 'system'], true) ? $cookie : 'system';
        }

        View::share('appearance', $appearance);

        return $next($request);
    }
}
