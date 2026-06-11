<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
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
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'clinic_id' => $this->clinic_id,
            'patient' => UserResource::make($this->whenLoaded('patient')),
            'doctor' => UserResource::make($this->whenLoaded('doctor')),
            'clinic' => ClinicResource::make($this->whenLoaded('clinic')),
            'requested_date' => $this->requested_date?->toDateString(),
            'requested_time' => $this->requested_time,
            'scheduled_date' => $this->scheduled_date?->toDateString(),
            'scheduled_time' => $this->scheduled_time,
            'reason_for_visit' => $this->reason_for_visit,
            'appointment_type' => $this->appointment_type->value,
            'status' => $this->status->value,
            'doctor_notes' => $this->doctor_notes,
            'patient_notes' => $this->patient_notes,
            'reschedule_reason' => $this->reschedule_reason,
            'cancellation_reason' => $this->cancellation_reason,
            'completed_at' => $this->completed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
