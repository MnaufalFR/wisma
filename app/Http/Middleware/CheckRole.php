<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pemakaian: ->middleware('role:admin')  atau  ->middleware('role:admin,vendor')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Belum login -> arahkan ke halaman login
        if (!Auth::check()) {
            return redirect()->guest(route('login'));
        }

        $user = Auth::user();

        // 2. Role tidak diizinkan -> tolak dengan 403 (tanpa redirect, agar ketat)
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
