<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    
    
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated',
            ], 401);
        }

        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        foreach ($permissions as $permission) {
           
            if (str_contains($permission, '|')) {
                $any = explode('|', $permission);
                if (! $user->hasAnyPermission($any)) {
                    return $this->forbidden($any, 'any');
                }
            } else {
                
                if (! $user->hasPermissionTo($permission)) {
                    return $this->forbidden([$permission], 'all');
                }
            }
        }

        return $next($request);
    }

    private function forbidden(array $permissions, string $logic): Response
    {
        return response()->json([
            'status'  => 'error',
            'message' => 'Forbidden: insufficient permissions',
            'detail'  => [
                'required'  => $permissions,
                'logic'     => $logic,   // 'any' or 'all'
            ],
        ], 403);
    }
}