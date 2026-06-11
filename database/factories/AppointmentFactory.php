<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $requestedDate = fake()->dateTimeBetween('+1 day', '+14 days')->format('Y-m-d');

        return [
            'patient_id' => User::factory()->patient(),
            'doctor_id' => User::factory()->doctor(),
            'clinic_id' => null,
            'requested_date' => $requestedDate,
            'requested_time' => fake()->randomElement(['08:00', '09:30', '13:00', '15:30']),
            'scheduled_date' => null,
            'scheduled_time' => null,
            'reason_for_visit' => fake()->sentence(),
            'appointment_type' => AppointmentType::FaceToFace,
            'status' => AppointmentStatus::Pending,
            'doctor_notes' => null,
            'patient_notes' => fake()->sentence(),
            'reschedule_reason' => null,
            'cancellation_reason' => null,
            'completed_at' => null,
            'status_changed_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'scheduled_date' => $attributes['requested_date'] ?? today()->toDateString(),
            'scheduled_time' => $attributes['requested_time'] ?? '09:00',
            'status' => AppointmentStatus::Completed,
            'completed_at' => now(),
            'status_changed_at' => now(),
        ]);
    }
}
