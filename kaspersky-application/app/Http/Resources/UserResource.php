<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

         return [
            'id'               => $this->id,
            'name'             => $this->name,
            'email'            => $this->email,
            'role'             => $this->role,

            
            'roles'            => $this->getRoleNames(),
            'permissions'      => $this->getAllPermissions()->pluck('name'),

            'is_active'        => $this->is_active,
            'email_verified'   => !is_null($this->email_verified_at),
            'email_verified_at'=> $this->email_verified_at?->toIso8601String(),

            'last_login_at'    => $this->last_login_at?->toIso8601String(),
            'last_login_ip'    => $this->last_login_ip,

        
            'is_platform_admin'=> $this->isPlatformAdmin(),
            'reseller_id'      => $this->reseller_id,
            'reseller'         => $this->whenLoaded('reseller', fn() => [
                'id'   => $this->reseller->id,
                'name' => $this->reseller->name,
            ]),

            'created_at'       => $this->created_at->toIso8601String(),
            'updated_at'       => $this->updated_at->toIso8601String(),
        ];


        
    }
}
