<?php

namespace Database\Factories;

use App\Enums\DoctorVerificationStatus;
use App\Models\DoctorProfile;
use App\Models\DoctorVerification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DoctorVerification>
 */
class DoctorVerificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doctor_profile_id' => DoctorProfile::factory(),
            'reviewed_by_id' => null,
            'prc_license_number' => fake()->unique()->numerify('PRC-#######'),
            'document_path' => 'doctor-verifications/sample.pdf',
            'status' => DoctorVerificationStatus::Pending,
            'remarks' => null,
            'reviewed_at' => null,
        ];
    }
}
