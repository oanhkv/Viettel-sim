<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $legacyRoles = collect($roles)
            ->map(fn (string $role): ?UserRole => UserRole::tryFrom($role))
            ->filter();

        $allowedByLegacyRole = $user !== null && $legacyRoles->contains($user->role);
        $allowedByRbac = ! $allowedByLegacyRole && $user !== null && $user->hasRole(...$roles);

        abort_unless($user !== null && ($allowedByLegacyRole || $allowedByRbac) && $user->canAccessAdmin(), 403);

        return $next($request);
    }
}
