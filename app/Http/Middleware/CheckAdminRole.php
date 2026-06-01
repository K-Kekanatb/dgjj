<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login.page')->with('error', 'Please log in first.');
        }

        $user = Auth::user();

        if (strtoupper($user->role) !== 'ADMIN') {
            return redirect()->route('home')->with('error', 'Unauthorized access. Admin privileges required.');
        }

        return $next($request);
    }
}
