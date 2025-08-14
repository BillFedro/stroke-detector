<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Cek apakah role user sesuai
        if (auth()->user()->role !== $role) {
            // Jika admin mencoba akses user area, redirect ke admin dashboard
            if (auth()->user()->role === 'admin' && $role === 'user') {
                return redirect()->route('admin.dashboard');
            }

            // Jika user mencoba akses admin area, redirect ke user dashboard
            if (auth()->user()->role === 'user' && $role === 'admin') {
                return redirect()->route('stroke.index')->with('error', 'Akses ditolak! Anda bukan admin.');
            }

            // Jika role tidak dikenali
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
