<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {
        // Pastikan pengguna sudah login.
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Periksa apakah role pengguna sesuai dengan route.
        abort_unless(
            $request->user()->role === $role,
            403,
            'Kamu tidak memiliki hak akses untuk halaman ini.'
        );

        return $next($request);
    }
}
