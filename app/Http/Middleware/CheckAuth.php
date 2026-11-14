<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Fmu;

class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * Validates token from cookie/header against hashed tokens in DB.
     * Attaches Fmu user to request. Redirects to login if unauthenticated.
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->cookie('auth_token')
            ?? $request->bearerToken()
            ?? $request->header('X-Auth-Token');

        // Debug: log token
        \Illuminate\Support\Facades\Log::info('CheckAuth token', ['token' => $token ? substr($token, 0, 10) . '...' : 'null']);

        if (!$token) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $user = Fmu::whereNotNull('token_hash')
            ->where('token_expires_at', '>', now())
            ->get()
            ->first(function ($u) use ($token) {
                return Hash::check($token, $u->token_hash);
            });

        if (!$user) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $request->setUserResolver(fn () => $user);
        $request->attributes->set('fmu', $user);

        return $next($request);
    }
}
