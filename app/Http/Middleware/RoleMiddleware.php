<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role,
        string ...$roles
    ): Response {
        $allowedRoles = array_merge([$role], $roles);

        if (
            !$request->user() ||
            !in_array($request->user()->role, $allowedRoles, true)
        ) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}