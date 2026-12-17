<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return redirect('/login');
        }

        // Memeriksa apakah role user yang sedang login ada di antara parameter middleware
        if (! in_array($request->user()->role, $roles)) {
            // Pengamanan tambahan: jika role adalah pelatih/coach, izinkan keduanya
            if (in_array($request->user()->role, ['pelatih', 'coach']) && (in_array('pelatih', $roles) || in_array('coach', $roles))) {
                return $next($request);
            }
            
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}