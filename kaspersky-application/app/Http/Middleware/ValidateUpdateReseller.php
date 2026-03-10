<?php

namespace App\Http\Middleware;

use App\Models\Reseller;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ValidateUpdateReseller
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

           $resellerId = $request->route('id'); 

        $rules=[
            'name' => ['sometimes', 'required', 'string','min:2', 'max:255'],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', Rule::unique('resellers', 'slug')->ignore($resellerId)],
            'type' => [
                'sometimes',
                'required',
                'string',
                Rule::in([
                    Reseller::TYPE_THIRD_PARTY,
                    Reseller::TYPE_2B_WEBSITE,
                    Reseller::TYPE_OFFLINE_STORE,
                ]),
            ],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'size:3'],
            'status' => [
                'nullable',
                'string',
                Rule::in([
                    Reseller::STATUS_ACTIVE,
                    Reseller::STATUS_INACTIVE,
                    Reseller::STATUS_SUSPENDED,
                ]),
            ],
            'korm_environment' => [
                'nullable',
                'string',
                Rule::in([
                    Reseller::ENV_TEST,
                    Reseller::ENV_LIVE,
                ]),
            ],
            'acumatica_customer_id' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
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
