<?php

namespace App\Models;

use App\Enums\MealInstruction;
use App\Enums\MedicineRoute;
use App\Enums\PrescriptionItemStatus;
use Database\Factories\PrescriptionItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'prescription_id',
    'medicine_name',
    'medicine_strength',
    'dosage_amount',
    'frequency_type',
    'times_per_day',
    'specific_times',
    'start_date',
    'end_date',
    'duration_days',
    'meal_instruction',
    'route',
    'special_instructions',
    'possible_side_effects_note',
    'status',
])]
class PrescriptionItem extends Model
{
    /** @use HasFactory<PrescriptionItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'times_per_day' => 'integer',
            'specific_times' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'duration_days' => 'integer',
            'meal_instruction' => MealInstruction::class,
            'route' => MedicineRoute::class,
            'status' => PrescriptionItemStatus::class,
        ];
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(MedicineSchedule::class);
    }
}
