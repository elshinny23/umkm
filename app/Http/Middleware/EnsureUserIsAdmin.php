<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penjaga utama dashboard admin.
 *
 * - Tamu (belum login)  -> diarahkan ke halaman login.
 * - Login tapi bukan admin -> 403 Forbidden (TIDAK pernah masuk dashboard).
 * - Admin -> lanjut.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->isAdmin(), 403, 'Anda tidak memiliki akses ke halaman admin.');

        return $next($request);
    }
}
