<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Kalau sudah login tapi bukan admin → tolak
        if (Auth::check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Admin.');
        }

        // Belum login → ke halaman login
        return redirect()->route('login')
            ->with('error', 'Silakan login terlebih dahulu.');
    }
}
