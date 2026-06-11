<?php

namespace App\Actions\Prescriptions;

use App\Actions\Audit\RecordAuditLogAction;
use App\Actions\MedicineSchedules\GenerateMedicineSchedulesAction;
use App\Enums\AppointmentStatus;
use App\Enums\AuditAction;
use App\Enums\PrescriptionStatus;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\User;
use App\Notifications\PrescriptionCreatedNotification;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreatePrescriptionAction
{
    public function __construct(
        private readonly GenerateMedicineSchedulesAction $generateMedicineSchedules,
        private readonly RecordAuditLogAction $recordAuditLog,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(User $doctor, Appointment $appointment, array $data): Prescription
    {
        if ($appointment->doctor_id !== $doctor->id) {
            throw ValidationException::withMessages([
                'appointment_id' => 'This appointment is not assigned to the authenticated doctor.',
            ]);
        }

        if ($appointment->status !== AppointmentStatus::Completed) {
            throw ValidationException::withMessages([
                'appointment_id' => 'Prescriptions can only be created after a completed appointment.',
            ]);
        }

        if ($appointment->prescriptions()->exists()) {
            throw ValidationException::withMessages([
                'appointment_id' => 'This appointment already has a prescription. Open the existing prescription to edit it.',
            ]);
        }

        return DB::transaction(function () use ($doctor, $appointment, $data): Prescription {
            $prescription = Prescription::create([
                'appointment_id' => $appointment->id,
                'doctor_id' => $doctor->id,
                'patient_id' => $appointment->patient_id,
                'diagnosis' => $data['diagnosis'] ?? null,
                'general_instructions' => $data['general_instructions'] ?? null,
                'follow_up_date' => $data['follow_up_date'] ?? null,
                'status' => PrescriptionStatus::Active,
            ]);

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

            $appointment->patient->notify(new PrescriptionCreatedNotification($prescription));

            $this->recordAuditLog->handle(
                actor: $doctor,
                action: AuditAction::PrescriptionCreated,
                auditable: $prescription,
                subject: $appointment->patient,
                description: 'Doctor created prescription after completed appointment.',
                newValues: ['prescription_id' => $prescription->id],
            );

            return $prescription->load(['appointment', 'doctor', 'patient', 'items.schedules']);
        });
    }
}
