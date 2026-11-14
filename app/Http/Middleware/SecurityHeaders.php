<?php

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        return $response
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('X-Frame-Options', 'DENY')
            ->header('X-XSS-Protection', '0')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->header('X-Permitted-Cross-Domain-Policies', 'none')
            ->header('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    }
}