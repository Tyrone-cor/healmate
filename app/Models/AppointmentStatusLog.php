<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Database\Factories\AppointmentStatusLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'appointment_id',
    'changed_by_id',
    'from_status',
    'to_status',
    'reason',
    'metadata',
])]
class AppointmentStatusLog extends Model
{
    /** @use HasFactory<AppointmentStatusLogFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'from_status' => AppointmentStatus::class,
            'to_status' => AppointmentStatus::class,
            'metadata' => 'array',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_id');
    }
}
