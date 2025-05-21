<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedAccessControl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = auth()->user();
        if (!$user) {
            abort(403, 'Akses tidak diizinkan');
        }
        // Super admin: full access
        if ($user->hasRole('super')) {
            return $next($request);
        }
        // Admin: hanya boleh create, store, index, show
        if ($user->hasRole('admin')) {
            if (in_array($request->route()->getActionMethod(), ['create', 'store', 'index', 'show'])) {
                return $next($request);
            }
            abort(403, 'Admin hanya boleh tambah dan lihat data');
        }
        // User: hanya boleh index, show
        if ($user->hasRole('user')) {
            if (in_array($request->route()->getActionMethod(), ['index', 'show'])) {
                return $next($request);
            }
            abort(403, 'User hanya boleh lihat data');
        }
        abort(403, 'Akses tidak diizinkan');
    }
}
