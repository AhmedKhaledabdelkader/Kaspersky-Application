<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class AuthenticationMiddleware
{
    
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'status' => 'error',
                'error'  => 'No token provided',
            ], 401);
        }

        $accessToken = PersonalAccessToken::findToken($token);

        if (! $accessToken) {
            return response()->json([
                'status' => 'error',
                'error'  => 'Invalid token',
            ], 401);
        }

       
        if ($accessToken->created_at->lt(now()->subDays(30))) {
            return response()->json([
                'status' => 'error',
                'error'  => 'Token expired',
            ], 401);
        }

        
        $user = $accessToken->tokenable;

        if (! $user->is_active) {
            return response()->json([
                'status' => 'error',
                'error'  => 'Account is deactivated',
            ], 403);
        }

    
        app('auth')->guard('api')->setUser($user);

     
        $request->attributes->set('accessToken', $accessToken);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}