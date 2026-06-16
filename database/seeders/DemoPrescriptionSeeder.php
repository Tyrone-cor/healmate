<?php

namespace Database\Seeders;

use App\Actions\MedicineSchedules\GenerateMedicineSchedulesAction;
use App\Enums\AppointmentStatus;
use App\Enums\MealInstruction;
use App\Enums\MedicineRoute;
use App\Enums\MedicineScheduleStatus;
use App\Enums\PrescriptionItemStatus;
use App\Enums\PrescriptionStatus;
use App\Models\Appointment;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Database\Seeder;

class DemoPrescriptionSeeder extends Seeder
{
    /**
     * Seed prescriptions, prescription items, medicine schedules, and intake logs.
     */
    public function run(GenerateMedicineSchedulesAction $generateSchedules): void
    {
        $completedAppointments = Appointment::query()
            ->where('status', AppointmentStatus::Completed)
            ->with(['patient', 'doctor'])
            ->orderBy('requested_date')
            ->get();

        foreach ($completedAppointments as $index => $appointment) {
            $prescription = Prescription::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'doctor_id' => $appointment->doctor_id,
                    'patient_id' => $appointment->patient_id,
                    'diagnosis' => $index === 0
                        ? 'Migraine with nausea'
                        : 'Hypertension follow-up',
                    'general_instructions' => $index === 0
                        ? 'Rest in a quiet room, hydrate regularly, and avoid known triggers.'
                        : 'Continue home blood pressure monitoring and reduce sodium intake.',
                    'follow_up_date' => today()->addWeeks($index + 2)->toDateString(),
                    'status' => PrescriptionStatus::Active,
                ],
            );

            $items = $index === 0
                ? [
                    [
                        'medicine_name' => 'Paracetamol',
                        'medicine_strength' => '500mg',
                        'dosage_amount' => '1 tablet',
                        'frequency_type' => 'as_needed',
                        'times_per_day' => 2,
                        'specific_times' => ['08:00', '20:00'],
                        'duration_days' => 5,
                        'meal_instruction' => MealInstruction::AfterMeal,
                        'route' => MedicineRoute::Oral,
                        'special_instructions' => 'Take only when headache is moderate to severe.',
                        'possible_side_effects_note' => 'Avoid exceeding the maximum daily dose.',
                    ],
                    [
                        'medicine_name' => 'Metoclopramide',
                        'medicine_strength' => '10mg',
                        'dosage_amount' => '1 tablet',
                        'frequency_type' => 'twice_daily',
                        'times_per_day' => 2,
                        'specific_times' => ['09:00', '21:00'],
                        'duration_days' => 3,
                        'meal_instruction' => MealInstruction::BeforeMeal,
                        'route' => MedicineRoute::Oral,
                        'special_instructions' => 'Use for nausea as directed.',
                        'possible_side_effects_note' => 'May cause drowsiness.',
                    ],
                ]
                : [
                    [
                        'medicine_name' => 'Amlodipine',
                        'medicine_strength' => '5mg',
                        'dosage_amount' => '1 tablet',
                        'frequency_type' => 'once_daily',
                        'times_per_day' => 1,
                        'specific_times' => ['08:00'],
                        'duration_days' => 14,
                        'meal_instruction' => MealInstruction::NoInstruction,
                        'route' => MedicineRoute::Oral,
                        'special_instructions' => 'Take at the same time every morning.',
                        'possible_side_effects_note' => 'May cause ankle swelling.',
                    ],
                    [
                        'medicine_name' => 'Losartan',
                        'medicine_strength' => '50mg',
                        'dosage_amount' => '1 tablet',
                        'frequency_type' => 'once_daily',
                        'times_per_day' => 1,
                        'specific_times' => ['20:00'],
                        'duration_days' => 14,
                        'meal_instruction' => MealInstruction::AfterMeal,
                        'route' => MedicineRoute::Oral,
                        'special_instructions' => 'Record dizziness or unusually low blood pressure.',
                        'possible_side_effects_note' => 'May cause dizziness.',
                    ],
                ];

            foreach ($items as $itemData) {
                $startDate = today()->subDays(2);
                $endDate = $startDate->copy()->addDays($itemData['duration_days'] - 1);

                $item = PrescriptionItem::updateOrCreate(
                    [
                        'prescription_id' => $prescription->id,
                        'medicine_name' => $itemData['medicine_name'],
                    ],
                    [
                        ...$itemData,
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'status' => PrescriptionItemStatus::Active,
                    ],
                );

                $generateSchedules->handle($item);
                $this->seedScheduleStatuses($item);
            }
        }
    }

    private function seedScheduleStatuses(PrescriptionItem $item): void
    {
        $schedules = $item->schedules()
            ->whereBetween('scheduled_date', [today()->subDays(2), today()->addDays(2)])
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->get();

        foreach ($schedules as $index => $schedule) {
            $status = match (true) {
                $schedule->scheduled_date->isFuture() => MedicineScheduleStatus::Pending,
                $schedule->scheduled_date->isToday() && $index % 5 === 0 => MedicineScheduleStatus::Snoozed,
                $index % 7 === 0 => MedicineScheduleStatus::Missed,
                $index % 6 === 0 => MedicineScheduleStatus::Skipped,
                default => MedicineScheduleStatus::Taken,
            };

            $schedule->update([
                'status' => $status,
                'reminder_sent_at' => $schedule->scheduled_date->isPast()
                    ? now()->subHours(12)
                    : null,
                'completed_at' => $status === MedicineScheduleStatus::Taken
                    ? now()->subHours(2)
                    : null,
                'snoozed_until' => $status === MedicineScheduleStatus::Snoozed
                    ? now()->addMinutes(30)
                    : null,
            ]);

            if ($status === MedicineScheduleStatus::Pending || $status === MedicineScheduleStatus::Snoozed) {
                continue;
            }

            $this->seedIntakeLog($schedule, $status);
        }
    }

    private function seedIntakeLog(MedicineSchedule $schedule, MedicineScheduleStatus $status): void
    {
        $schedule->logs()->updateOrCreate(
            [
                'patient_id' => $schedule->patient_id,
                'scheduled_date' => $schedule->scheduled_date->toDateString(),
                'scheduled_time' => $schedule->scheduled_time,
                'status' => $status,
            ],
            [
                'actual_action_time' => now()->subHours(2),
                'patient_note' => $status === MedicineScheduleStatus::Taken
                    ? 'Taken as scheduled.'
                    : null,
                'reason' => match ($status) {
                    MedicineScheduleStatus::Missed => 'Forgot dose while away from home.',
                    MedicineScheduleStatus::Skipped => 'Skipped after feeling nauseous.',
                    default => null,
                },
            ],
        );
    }
}
