<?php

namespace App\Actions\Appointments;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AppointmentStatus;
use App\Enums\AuditAction;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentRequestedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateAppointmentAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(User $patient, array $data): Appointment
    {
        $doctor = User::query()->with('doctorProfile')->findOrFail($data['doctor_id']);

        if (! $doctor->isVerifiedDoctor()) {
            throw ValidationException::withMessages([
                'doctor_id' => 'Appointments can only be requested with verified doctors.',
            ]);
        }

        return DB::transaction(function () use ($patient, $data, $doctor): Appointment {
            $appointment = Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'clinic_id' => $data['clinic_id'] ?? null,
                'requested_date' => $data['requested_date'],
                'requested_time' => $data['requested_time'],
                'reason_for_visit' => $data['reason'] ?? $data['reason_for_visit'],
                'appointment_type' => $data['appointment_type'],
                'patient_notes' => $data['patient_notes'] ?? null,
                'status' => AppointmentStatus::Pending,
                'status_changed_at' => now(),
            ]);

            $appointment->statusLogs()->create([
                'changed_by_id' => $patient->id,
                'from_status' => null,
                'to_status' => AppointmentStatus::Pending,
                'reason' => 'Patient requested appointment.',
                'metadata' => [],
            ]);

            $doctor->notify(new AppointmentRequestedNotification($appointment));

            $this->recordAuditLog->handle(
                actor: $patient,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $doctor,
                description: 'Patient requested appointment.',
                newValues: ['status' => AppointmentStatus::Pending->value],
            );

            return $appointment->load(['patient', 'doctor', 'clinic']);
        });
    }
}
