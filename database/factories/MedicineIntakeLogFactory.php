<?php

namespace Database\Factories;

use App\Enums\MedicineScheduleStatus;
use App\Models\MedicineIntakeLog;
use App\Models\MedicineSchedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicineIntakeLog>
 */
class MedicineIntakeLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'medicine_schedule_id' => MedicineSchedule::factory(),
            'patient_id' => User::factory()->patient(),
            'status' => MedicineScheduleStatus::Taken,
            'scheduled_date' => today()->toDateString(),
            'scheduled_time' => '08:00',
            'actual_action_time' => now(),
            'patient_note' => fake()->sentence(),
            'reason' => null,
        ];
    }
}
