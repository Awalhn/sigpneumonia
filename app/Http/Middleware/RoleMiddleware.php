<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== $role) {
            // Redirect user to their own dashboard
            if (auth()->user()->role === 'dinkes') {
                return redirect('/dinkes/dashboard');
            } else {
                return redirect('/puskesmas/dashboard');
            }
        }

        return $next($request);
    }
}
