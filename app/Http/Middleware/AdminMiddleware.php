<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // not logged in → go login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        // logged in but not admin → go to user dashboard
        if (!Auth::user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}