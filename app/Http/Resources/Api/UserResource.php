<?php

namespace App\Http\Resources\Api;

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
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'preferred_donation' => $this->preferred_donation,
        ];

        if ($this->role === 'foundation_admin' && $this->relationLoaded('foundation') && $this->foundation) {
            $data['foundation_id'] = $this->foundation->id;
            $data['type'] = $this->foundation->type;
            $data['location'] = $this->foundation->location;
            $data['is_verified'] = (bool) $this->foundation->is_verified;
        }

        return $data;
    }
}
