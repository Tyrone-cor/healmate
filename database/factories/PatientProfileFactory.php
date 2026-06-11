<?php

namespace Database\Factories;

use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PatientProfile>
 */
class PatientProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->patient(),
            'full_name' => fake()->name(),
            'date_of_birth' => fake()->dateTimeBetween('-75 years', '-18 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['female', 'male', 'prefer_not_to_say']),
            'contact_number' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_number' => fake()->phoneNumber(),
            'known_allergies' => fake()->randomElement(['None reported', 'Penicillin', 'Shellfish']),
            'existing_medical_conditions' => fake()->randomElement(['Hypertension', 'Asthma', 'None reported']),
            'current_medications' => fake()->randomElement(['Amlodipine 5mg', 'None reported']),
            'notes' => fake()->sentence(),
        ];
    }
}
