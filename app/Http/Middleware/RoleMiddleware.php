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
        // Pastikan pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        // Superadmin diizinkan mengakses rute manapun (bypass role check)
        if ($userRole === 'superadmin' || session()->has('impersonator_id')) {
            return $next($request);
        }

        // Cek apakah role pengguna sesuai dengan role yang diminta rute
        if ($userRole !== $role) {
            // Pengalihan ke dashboard sesuai role pengguna masing-masing
            if ($userRole === 'superadmin') {
                return redirect('/superadmin/dashboard');
            } elseif ($userRole === 'dinkes') {
                return redirect('/dinkes/dashboard');
            } else {
                return redirect('/puskesmas/dashboard');
            }
        }

        return $next($request);
    }
}
