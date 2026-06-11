<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrescriptionItemResource extends JsonResource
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
            'prescription_id' => $this->prescription_id,
            'medicine_name' => $this->medicine_name,
            'medicine_strength' => $this->medicine_strength,
            'dosage_amount' => $this->dosage_amount,
            'frequency_type' => $this->frequency_type,
            'times_per_day' => $this->times_per_day,
            'specific_times' => $this->specific_times,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'duration_days' => $this->duration_days,
            'meal_instruction' => $this->meal_instruction->value,
            'route' => $this->route->value,
            'special_instructions' => $this->special_instructions,
            'possible_side_effects_note' => $this->possible_side_effects_note,
            'status' => $this->status->value,
            'schedules' => MedicineScheduleResource::collection($this->whenLoaded('schedules')),
        ];
    }
}
