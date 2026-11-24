<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah role pengguna saat ini ada di dalam daftar $roles yang diizinkan rute
        if (!in_array(Auth::user()->role, $roles)) {
            // Jika tidak ada akses, tampilkan halaman error 403 (Forbidden)
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        // 3. Jika aman, lanjutkan request
        return $next($request);
    }
}