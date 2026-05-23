<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isUser()) {
            return $next($request);
        }

        // Admin yang coba akses halaman user → tolak
        if (Auth::check()) {
            abort(403, 'Akses ditolak.');
        }

        return redirect()->route('login')
            ->with('error', 'Silakan login terlebih dahulu.');
    }
}
