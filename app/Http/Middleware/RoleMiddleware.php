<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role = 'admin')
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($role === 'admin' && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya HR Admin yang dapat mengakses halaman ini.');
        }

        if ($role === 'super_admin' && !$user->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}