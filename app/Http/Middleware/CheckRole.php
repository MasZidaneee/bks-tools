<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect('login');
        }

        // 2. Cek apakah role user saat ini ada di dalam daftar role yang diizinkan
        if (in_array(auth()->user()->role, $roles)) {
            return $next($request);
        }

        // 3. Jika tidak punya akses, lempar error 403 (Forbidden)
        abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
    }
}