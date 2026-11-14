<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Fmu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showLogin()
    {
        return $this->showLoginForm();
    }

    public function login(LoginRequest $request)
    {
        $request->session()->regenerate();

        $validated = $request->validated();
        $user = Fmu::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return redirect()->route('login')
                ->withErrors(['email' => 'نام کاربری یا رمز عبور اشتباه است'])
                ->onlyInput('email');
        }

        // Generate secure token hash for DB storage, raw token for cookie
        $rawToken = Str::random(64);
        $tokenHash = Hash::make($rawToken);

        // Set token expiry (30 days)
        $expiresAt = now()->addDays(30);

        $user->token_hash = $tokenHash;
        $user->token_expires_at = $expiresAt;
        $user->save();

        // Set secure HttpOnly cookie with SameSite=Lax
        $cookie = cookie(
            'auth_token',
            $rawToken,
            $expiresAt->diffInMinutes(now()),
            '/',
            null,
            config('session.secure', false),  // false for local HTTP
            true,  // HttpOnly
            true, // raw - don't encrypt, middleware needs raw token for hash comparison
            'lax'  // SameSite
        );

        return redirect()->route('dashboard.index')->withCookie($cookie);
    }

    public function logout(Request $request)
    {
        // Invalidate token in DB
        if ($user = $this->getAuthenticatedUser()) {
            $user->token_hash = null;
            $user->token_expires_at = null;
            $user->save();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withCookie(cookie('auth_token', '', -1, '/', null, true, true, true, 'lax'));
    }

    public function checkAuth()
    {
        $user = $this->getAuthenticatedUser();

        if (!$user) {
            return response()->json(['authenticated' => false], 401);
        }

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function user()
    {
        $user = $this->getAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return response()->json($user);
    }

    /**
     * Get authenticated user from token cookie or Authorization header.
     * Validates token hash and expiry.
     */
    private function getAuthenticatedUser(): ?Fmu
    {
        $token = request()->cookie('auth_token')
            ?? request()->bearerToken()
            ?? request()->header('X-Auth-Token');

        if (!$token) {
            return null;
        }

        $user = Fmu::whereNotNull('token_hash')
            ->where('token_expires_at', '>', now())
            ->get()
            ->first(function ($u) use ($token) {
                return Hash::check($token, $u->token_hash);
            });

        return $user;
    }
}