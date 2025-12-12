<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Fmu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        session()->flush();
        $user = Fmu::where('email', $request->email)->first();

        if(Hash::check($request->password, $user->password)){
            session(['user' => $token = mt_rand(100000000000, 999999999999)]);
            $user->token = $token;
            $user->save();
            return redirect()->route('dashboard.index');
        }
        return redirect()->route('auth.login')->withErrors(['login_failed' => 'Incorrect username or password']);
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('auth.login');
    }
}
