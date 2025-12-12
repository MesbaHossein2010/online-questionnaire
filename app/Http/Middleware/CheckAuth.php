<?php

namespace App\Http\Middleware;

use App\Models\Fmu;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Fmu::where('token', session('user', 'NoUser'))->first()){
            return $next($request);
        }
        abort(401);
    }
}
