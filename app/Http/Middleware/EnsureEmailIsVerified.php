<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return $next($request);
        }

        // Sudah verified — lanjut
        if ($request->user()->isEmailVerified()) {
            return $next($request);
        }

        // Izinkan akses ke halaman verifikasi, logout, dan resend
        $allowed = ['verify.email', 'verify.email.submit', 'verify.email.resend', 'logout', 'logout.expired'];
        if ($request->routeIs(...$allowed)) {
            return $next($request);
        }

        // Belum verified — redirect ke halaman verifikasi
        return redirect()->route('verify.email')
            ->with('info', 'Silakan verifikasi email kamu terlebih dahulu.');
    }
}
