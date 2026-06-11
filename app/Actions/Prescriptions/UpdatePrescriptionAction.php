<?php

namespace App\Actions\Prescriptions;

use App\Actions\Audit\RecordAuditLogAction;
use App\Actions\MedicineSchedules\GenerateMedicineSchedulesAction;
use App\Enums\AuditAction;
use App\Models\Prescription;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UpdatePrescriptionAction
{
    public function __construct(
        private readonly GenerateMedicineSchedulesAction $generateMedicineSchedules,
        private readonly RecordAuditLogAction $recordAuditLog,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Prescription $prescription, User $actor, array $data): Prescription
    {
        return DB::transaction(function () use ($prescription, $actor, $data): Prescription {
            $prescription->load('items.schedules');
            $oldValues = [
                ...$prescription->only(['diagnosis', 'general_instructions', 'follow_up_date', 'status']),
                'items' => $prescription->items->map(fn ($item): array => $item->only([
                    'medicine_name',
                    'medicine_strength',
                    'dosage_amount',
                    'frequency_type',
                    'times_per_day',
                    'specific_times',
                    'start_date',
                    'end_date',
                    'duration_days',
                    'meal_instruction',
                    'route',
                    'special_instructions',
                    'possible_side_effects_note',
                    'status',
                ]))->values()->all(),
            ];

            $prescription->update(Arr::only($data, [
                'diagnosis',
                'general_instructions',
                'follow_up_date',
                'status',
            ]));

            $prescription->items()->each(function ($item): void {
                $item->schedules()->delete();
                $item->delete();
            });

            foreach ($data['items'] as $itemData) {
                $item = $prescription->items()->create([
                    ...Arr::only($itemData, [
                        'medicine_name',
                        'medicine_strength',
                        'dosage_amount',
                        'frequency_type',
                        'times_per_day',
                        'specific_times',
                        'start_date',
                        'end_date',
                        'duration_days',
                        'meal_instruction',
                        'route',
                        'special_instructions',
                        'possible_side_effects_note',
                    ]),
                    'times_per_day' => $itemData['times_per_day'] ?? count($itemData['specific_times']),
                    'duration_days' => $itemData['duration_days'] ?? (int) CarbonImmutable::parse($itemData['start_date'])->diffInDays(CarbonImmutable::parse($itemData['end_date'])) + 1,
                ]);

                $this->generateMedicineSchedules->handle($item);
            }

            $prescription->refresh()->load(['appointment', 'doctor', 'patient', 'items.schedules']);

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::PrescriptionUpdated,
                auditable: $prescription,
                subject: $prescription->patient,
                description: 'Prescription updated.',
                oldValues: $oldValues,
                newValues: [
                    ...$prescription->only(['diagnosis', 'general_instructions', 'follow_up_date', 'status']),
                    'items' => $prescription->items->map(fn ($item): array => $item->only([
                        'medicine_name',
                        'medicine_strength',
                        'dosage_amount',
                        'frequency_type',
                        'times_per_day',
                        'specific_times',
                        'start_date',
                        'end_date',
                        'duration_days',
                        'meal_instruction',
                        'route',
                        'special_instructions',
                        'possible_side_effects_note',
                        'status',
                    ]))->values()->all(),
                ],
            );

            return $prescription;
        });
    }
}
