<?php

namespace App\Http\Middleware;

use Closure;

class SetCacheControlHeaders
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Set Cache-Control header for all responses
        $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');

        return $response;
    }
}
