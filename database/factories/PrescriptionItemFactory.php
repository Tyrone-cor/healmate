<?php

namespace Database\Factories;

use App\Enums\MealInstruction;
use App\Enums\MedicineRoute;
use App\Enums\PrescriptionItemStatus;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrescriptionItem>
 */
class PrescriptionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = today();
        $duration = fake()->numberBetween(5, 10);

        return [
            'prescription_id' => Prescription::factory(),
            'medicine_name' => fake()->randomElement(['Amoxicillin', 'Paracetamol', 'Cetirizine']),
            'medicine_strength' => fake()->randomElement(['500mg', '250mg', '10mg']),
            'dosage_amount' => fake()->randomElement(['1 tablet', '1 capsule']),
            'frequency_type' => 'three_times_daily',
            'times_per_day' => 3,
            'specific_times' => ['08:00', '13:00', '20:00'],
            'start_date' => $startDate->toDateString(),
            'end_date' => $startDate->copy()->addDays($duration - 1)->toDateString(),
            'duration_days' => $duration,
            'meal_instruction' => MealInstruction::AfterMeal,
            'route' => MedicineRoute::Oral,
            'special_instructions' => 'Drink plenty of water.',
            'possible_side_effects_note' => 'May cause stomach upset.',
            'status' => PrescriptionItemStatus::Active,
        ];
    }
}
