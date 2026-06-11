<?php

namespace App\Models;

use App\Enums\MedicineScheduleStatus;
use Database\Factories\MedicineScheduleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'prescription_item_id',
    'patient_id',
    'scheduled_date',
    'scheduled_time',
    'medicine_name_snapshot',
    'dosage_snapshot',
    'instruction_snapshot',
    'status',
    'reminder_sent_at',
    'completed_at',
    'snoozed_until',
])]
class MedicineSchedule extends Model
{
    /** @use HasFactory<MedicineScheduleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'status' => MedicineScheduleStatus::class,
            'reminder_sent_at' => 'datetime',
            'completed_at' => 'datetime',
            'snoozed_until' => 'datetime',
        ];
    }

    public function prescriptionItem(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MedicineIntakeLog::class);
    }
}
