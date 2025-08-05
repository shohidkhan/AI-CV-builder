<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->role == "admin") {
            return $next($request);
        } else {
            Auth::guard('web')->logout();

            Session::invalidate();
            Session::regenerateToken();

            return redirect('/')->with('error', 'You are not authorized to access this page.');
        }
    }
}
