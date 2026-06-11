<?php

namespace App\Models;

use App\Enums\MedicineScheduleStatus;
use Database\Factories\MedicineIntakeLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'medicine_schedule_id',
    'patient_id',
    'status',
    'scheduled_date',
    'scheduled_time',
    'actual_action_time',
    'patient_note',
    'reason',
])]
class MedicineIntakeLog extends Model
{
    /** @use HasFactory<MedicineIntakeLogFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => MedicineScheduleStatus::class,
            'scheduled_date' => 'date',
            'actual_action_time' => 'datetime',
        ];
    }

    public function medicineSchedule(): BelongsTo
    {
        return $this->belongsTo(MedicineSchedule::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
