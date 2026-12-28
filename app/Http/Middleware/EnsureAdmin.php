<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Jika belum login, arahkan ke halaman login
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Jika sudah login tapi bukan admin, baru tampilkan 403
        if (! Auth::user()->is_admin) {
            abort(403, 'Akses khusus administrator.');
        }

        return $next($request);
    }
}