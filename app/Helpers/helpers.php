<?php

use App\Models\Fmu;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

if (!function_exists('GetUserInfo')) {
    function GetUserInfo(?Request $request = null)
    {
        $request = $request ?: request();

        $token = $request->cookie('auth_token')
            ?? $request->bearerToken()
            ?? $request->header('X-Auth-Token');

        if (!$token) {
            return null;
        }

        return Fmu::whereNotNull('token_hash')
            ->where('token_expires_at', '>', now())
            ->get()
            ->first(function ($u) use ($token) {
                return Hash::check($token, $u->token_hash);
            });
    }
}