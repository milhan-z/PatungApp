<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsNotAdmin
{
    // Admin hanya mengelola aplikasi, tidak ikut kos, mencatat pengeluaran, atau membayar.
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user()?->isAdmin(), 403, 'Admin tidak ikut kos. Kelola aplikasi dari halaman admin.');

        return $next($request);
    }
}
