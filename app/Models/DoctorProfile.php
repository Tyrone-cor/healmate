<?php

namespace App\Models;

use App\Enums\DoctorVerificationStatus;
use Database\Factories\DoctorProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'professional_title',
    'specialty',
    'prc_license_number',
    'years_of_experience',
    'biography',
    'consultation_fee',
    'contact_number',
    'profile_photo_path',
    'verification_document_path',
    'verification_status',
    'verification_remarks',
    'verified_at',
    'rejected_at',
])]
class DoctorProfile extends Model
{
    /** @use HasFactory<DoctorProfileFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'verification_status' => DoctorVerificationStatus::class,
            'verified_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(DoctorVerification::class);
    }

    public function isVerified(): bool
    {
        return $this->verification_status === DoctorVerificationStatus::Verified;
    }
}
