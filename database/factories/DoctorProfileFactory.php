<?php

namespace Database\Factories;

use App\Enums\DoctorVerificationStatus;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DoctorProfile>
 */
class DoctorProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->doctor(),
            'professional_title' => 'Dr.',
            'specialty' => fake()->randomElement(['Family Medicine', 'Internal Medicine', 'Pediatrics', 'Cardiology']),
            'prc_license_number' => fake()->unique()->numerify('PRC-#######'),
            'years_of_experience' => fake()->numberBetween(2, 24),
            'biography' => fake()->paragraph(),
            'consultation_fee' => fake()->randomFloat(2, 500, 2500),
            'contact_number' => fake()->phoneNumber(),
            'profile_photo_path' => null,
            'verification_document_path' => 'doctor-verifications/sample.pdf',
            'verification_status' => DoctorVerificationStatus::Pending,
            'verification_remarks' => null,
            'verified_at' => null,
            'rejected_at' => null,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => DoctorVerificationStatus::Verified,
            'verified_at' => now(),
            'rejected_at' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => DoctorVerificationStatus::Rejected,
            'verification_remarks' => 'Submitted document could not be validated.',
            'verified_at' => null,
            'rejected_at' => now(),
        ]);
    }
}
