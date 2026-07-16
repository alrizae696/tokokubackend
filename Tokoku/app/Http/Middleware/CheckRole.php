<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckRole middleware.
 *
 * Usage in routes:  ->middleware('role:seller')
 *                   ->middleware('role:admin,seller')  (any of the listed roles)
 *
 * Reads the user's roles from the user_roles pivot table via the roles() relationship,
 * NOT a single role column on users.
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Load roles once and cache on the model instance
        $userRoleNames = $user->roles->pluck('role_name')->map(fn ($r) => $r instanceof \BackedEnum ? $r->value : $r)->toArray();

        foreach ($roles as $role) {
            if (in_array($role, $userRoleNames, true)) {
                return $next($request);
            }
        }

        return response()->json(['message' => 'Forbidden. Insufficient role.'], 403);
    }
}
