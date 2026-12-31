<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'No autenticado.',
            ], 401);
        }

        $userRole = $user->loadMissing('role')->role?->tag;

        if (! $userRole || ! in_array($userRole, $roles, true)) {
            return response()->json([
                'message' => 'No autorizado para realizar esta acción.',
            ], 403);
        }

        return $next($request);
    }
}