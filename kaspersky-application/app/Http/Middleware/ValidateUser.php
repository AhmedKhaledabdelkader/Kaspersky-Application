<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ValidateUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rules=[
            'reseller_id' => ['nullable', 'integer', 'exists:resellers,id'],
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'    => ['required', 'confirmed', Password::defaults()],
            'role'        => ['required', Rule::in([
                                User::ROLE_SUPER_ADMIN,
                                User::ROLE_ADMIN,
                                User::ROLE_RESELLER,
                             ])],
            'is_active'   => ['sometimes', 'boolean'],
        ];

    
     $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }



        return $next($request);



    }
}
