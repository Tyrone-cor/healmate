<?php

namespace Database\Factories;

use App\Enums\MedicineScheduleStatus;
use App\Models\MedicineSchedule;
use App\Models\PrescriptionItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicineSchedule>
 */
class MedicineScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'prescription_item_id' => PrescriptionItem::factory(),
            'patient_id' => User::factory()->patient(),
            'scheduled_date' => today()->toDateString(),
            'scheduled_time' => fake()->randomElement(['08:00', '13:00', '20:00']),
            'medicine_name_snapshot' => 'Amoxicillin 500mg',
            'dosage_snapshot' => '1 capsule',
            'instruction_snapshot' => 'After meal. Drink plenty of water.',
            'status' => MedicineScheduleStatus::Pending,
            'reminder_sent_at' => null,
            'completed_at' => null,
            'snoozed_until' => null,
        ];
    }
}
