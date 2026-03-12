<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
   
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated',
            ], 401);
        }

        if (! $user->hasRole(['admin', 'super_admin'])) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Forbidden: Admins only',
            ], 403);
        }

        return $next($request);
    }
}