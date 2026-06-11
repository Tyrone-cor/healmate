<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineScheduleResource extends JsonResource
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
            'prescription_item_id' => $this->prescription_item_id,
            'patient_id' => $this->patient_id,
            'scheduled_date' => $this->scheduled_date?->toDateString(),
            'scheduled_time' => $this->scheduled_time,
            'medicine_name_snapshot' => $this->medicine_name_snapshot,
            'dosage_snapshot' => $this->dosage_snapshot,
            'instruction_snapshot' => $this->instruction_snapshot,
            'status' => $this->status->value,
            'reminder_sent_at' => $this->reminder_sent_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'snoozed_until' => $this->snoozed_until?->toISOString(),
            'logs' => MedicineLogResource::collection($this->whenLoaded('logs')),
        ];
    }
}
