<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\AppointmentStatusLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AppointmentStatusLog>
 */
class AppointmentStatusLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'appointment_id' => Appointment::factory(),
            'changed_by_id' => null,
            'from_status' => AppointmentStatus::Pending,
            'to_status' => AppointmentStatus::Approved,
            'reason' => fake()->sentence(),
            'metadata' => [],
        ];
    }
}
