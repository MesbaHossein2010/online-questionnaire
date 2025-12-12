<?php

use App\Models\Fmu;

if (!function_exists('GetUserInfo')) {
    function GetUserInfo()
    {
        $token = session('user', "NoUser");
        if ($token != 'NoUser') {
            return Fmu::where('token', $token)->first();
        }
        return null;
    }
}
