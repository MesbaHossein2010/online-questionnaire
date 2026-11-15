<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Fmu;

class VerifiedEmail
{
    /**
     * Redirect to verify-email page if the authenticated user's email is unverified.
     */
    public function handle(Request $request, Closure $next)
    {
        $fmu = $request->attributes->get('fmu');

        if (!$fmu) {
            // Fall back to token-based lookup (same as CheckAuth)
            $fmu = GetUserInfo($request);
        }

        if ($fmu && !$fmu->email_verified_at) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['message' => 'Email verification required'], 403);
            }
            return redirect()->route('verify.email.show');
        }

        return $next($request);
    }
}
