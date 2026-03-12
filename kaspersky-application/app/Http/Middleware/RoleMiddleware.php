<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated',
            ], 401);
        }

        $allowed = explode('|', $roles);

        if (! $user->hasRole($allowed)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Forbidden: insufficient role',
                'detail'  => [
                    'required_one_of' => $allowed,
                    'your_role'       => $user->role,
                ],
            ], 403);
        }

        return $next($request);
    }
}