<?php

namespace Database\Factories;

use App\Enums\PrescriptionStatus;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prescription>
 */
class PrescriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'appointment_id' => Appointment::factory()->completed(),
            'doctor_id' => User::factory()->doctor(),
            'patient_id' => User::factory()->patient(),
            'diagnosis' => fake()->randomElement(['Upper respiratory tract infection', 'Hypertension follow-up']),
            'general_instructions' => 'Take medicines as directed and report concerning symptoms.',
            'follow_up_date' => now()->addWeeks(2)->toDateString(),
            'status' => PrescriptionStatus::Active,
        ];
    }
}
