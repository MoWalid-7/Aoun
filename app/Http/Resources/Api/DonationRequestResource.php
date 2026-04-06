<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationRequestResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'target_amount' => $this->target_amount,
            'donated_amount' => $this->donated_amount,
            'remaining_amount' => $this->remaining_amount,
            'status' => $this->status,
            'image_path' => $this->image_path,
            'category' => $this->category,
            'urgency' => $this->urgency,
            'location' => $this->location,
            'foundation' => new FoundationResource($this->whenLoaded('foundation')),
            'donations' => DonationResource::collection($this->whenLoaded('donations')),
            'created_at' => $this->created_at,
        ];
    }
}
