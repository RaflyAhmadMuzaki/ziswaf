<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // ETHICS: Pengecekan peran dilakukan ketat di sisi server (server-side authorization) agar batas amanah antar peran tidak dapat dilewati dari klien.
        if ($user === null || $user->status !== 'active') {
            abort(403, 'Akses ditolak.');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak untuk peran Anda.');
        }

        return $next($request);
    }
}
