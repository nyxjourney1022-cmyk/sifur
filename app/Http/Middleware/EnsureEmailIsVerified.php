<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Refresh dari DB untuk dapat data terkini (penting setelah Google OAuth)
        $verified = $user->email_verified_at !== null;

        // Sudah verified — lanjut
        if ($verified) {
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
