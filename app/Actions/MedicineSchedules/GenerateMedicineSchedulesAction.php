<?php

namespace App\Actions\MedicineSchedules;

use App\Models\MedicineSchedule;
use App\Models\PrescriptionItem;
use Carbon\CarbonImmutable;

class GenerateMedicineSchedulesAction
{
    public function handle(PrescriptionItem $prescriptionItem): int
    {
        $created = 0;
        $start = CarbonImmutable::parse($prescriptionItem->start_date)->startOfDay();
        $end = CarbonImmutable::parse($prescriptionItem->end_date)->startOfDay();

        for ($date = $start; $date->lessThanOrEqualTo($end); $date = $date->addDay()) {
            foreach ($prescriptionItem->specific_times as $time) {
                $schedule = MedicineSchedule::firstOrCreate([
                    'prescription_item_id' => $prescriptionItem->id,
                    'scheduled_date' => $date->toDateString(),
                    'scheduled_time' => $time,
                ], [
                    'patient_id' => $prescriptionItem->prescription->patient_id,
                    'medicine_name_snapshot' => trim($prescriptionItem->medicine_name.' '.$prescriptionItem->medicine_strength),
                    'dosage_snapshot' => $prescriptionItem->dosage_amount,
                    'instruction_snapshot' => $this->instructionSnapshot($prescriptionItem),
                ]);

                if ($schedule->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        return $created;
    }

    private function instructionSnapshot(PrescriptionItem $prescriptionItem): string
    {
        return collect([
            $prescriptionItem->meal_instruction->value,
            $prescriptionItem->route->value,
            $prescriptionItem->special_instructions,
        ])->filter()->implode(' | ');
    }
}
