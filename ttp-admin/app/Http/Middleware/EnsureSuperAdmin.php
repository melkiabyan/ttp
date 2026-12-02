<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'Super Admin') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Menu Manajemen Akun khusus untuk Super Admin.');
        }

        return $next($request);
    }
}
