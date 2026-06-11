<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrescriptionResource extends JsonResource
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
            'appointment_id' => $this->appointment_id,
            'doctor_id' => $this->doctor_id,
            'patient_id' => $this->patient_id,
            'appointment' => AppointmentResource::make($this->whenLoaded('appointment')),
            'doctor' => UserResource::make($this->whenLoaded('doctor')),
            'patient' => UserResource::make($this->whenLoaded('patient')),
            'diagnosis' => $this->diagnosis,
            'general_instructions' => $this->general_instructions,
            'follow_up_date' => $this->follow_up_date?->toDateString(),
            'status' => $this->status->value,
            'items' => PrescriptionItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
