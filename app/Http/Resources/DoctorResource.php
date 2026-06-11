<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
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
            'user_id' => $this->user_id,
            'name' => $this->whenLoaded('user', fn () => $this->user->name),
            'email' => $this->whenLoaded('user', fn () => $this->user->email),
            'professional_title' => $this->professional_title,
            'specialty' => $this->specialty,
            'prc_license_number' => $this->prc_license_number,
            'years_of_experience' => $this->years_of_experience,
            'biography' => $this->biography,
            'consultation_fee' => $this->consultation_fee,
            'contact_number' => $this->contact_number,
            'profile_photo_path' => $this->profile_photo_path,
            'verification_status' => $this->verification_status->value,
            'verification_remarks' => $this->verification_remarks,
            'clinics' => $this->when(
                $this->relationLoaded('user') && $this->user->relationLoaded('clinics'),
                fn () => ClinicResource::collection($this->user->clinics),
            ),
        ];
    }
}
