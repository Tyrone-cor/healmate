<?php

namespace Database\Factories;

use App\Models\Clinic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Clinic>
 */
class ClinicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by_doctor_id' => User::factory()->doctor(),
            'name' => fake()->company().' Clinic',
            'description' => fake()->sentence(),
            'address' => fake()->address(),
            'contact_number' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'opening_hours' => ['weekday' => '08:00-17:00', 'saturday' => '08:00-12:00'],
            'available_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
            'latitude' => fake()->latitude(5, 19),
            'longitude' => fake()->longitude(117, 126),
            'logo_path' => null,
            'status' => 'active',
        ];
    }
}
