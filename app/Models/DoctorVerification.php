<?php

namespace App\Models;

use App\Enums\DoctorVerificationStatus;
use Database\Factories\DoctorVerificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'doctor_profile_id',
    'reviewed_by_id',
    'prc_license_number',
    'document_path',
    'status',
    'remarks',
    'reviewed_at',
])]
class DoctorVerification extends Model
{
    /** @use HasFactory<DoctorVerificationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => DoctorVerificationStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function doctorProfile(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_id');
    }
}
