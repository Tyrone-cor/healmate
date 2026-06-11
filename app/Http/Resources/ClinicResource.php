<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClinicResource extends JsonResource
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
            'description' => $this->description,
            'address' => $this->address,
            'contact_number' => $this->contact_number,
            'email' => $this->email,
            'opening_hours' => $this->opening_hours,
            'available_days' => $this->available_days,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'logo_path' => $this->logo_path,
            'status' => $this->status,
            'doctors' => UserResource::collection($this->whenLoaded('doctors')),
        ];
    }
}
