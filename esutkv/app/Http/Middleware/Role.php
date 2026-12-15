<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Semak sama ada pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Semak role pengguna
        if (Auth::user()->role !== $role) {
            abort(403, 'Anda tidak mempunyai akses.');
        }

        return $next($request);
    }
}