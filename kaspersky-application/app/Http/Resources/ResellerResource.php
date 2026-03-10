<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResellerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'email' => $this->email,
            'type' => $this->type,
            'address' => $this->address,
            'phone' => $this->phone,
            'contactPerson' => $this->contact_person,
            'taxId' => $this->tax_id,
            'country' => $this->country,
            'status' => $this->status,
            'kormEnvironment' => $this->korm_environment,
            'acumaticaCustomerId' => $this->acumatica_customer_id,
            'notes' => $this->notes,
            'activatedAt' => $this->activated_at?$this->activated_at->format('d/m/Y'): null,
            'wentLiveAt' => $this->went_live_at?$this->went_live_at->format('d/m/Y'): null,
           'createdAt' => $this->created_at? $this->created_at->format('d/m/Y'): null,
            'updatedAt' => $this->updated_at ? $this->updated_at->format('d/m/Y'): null,
        ];


    }
}
