<?php

namespace App\Actions\Appointments;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AppointmentStatus;
use App\Enums\AuditAction;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompleteAppointmentAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Appointment $appointment, User $actor, array $data = []): Appointment
    {
        if (! in_array($appointment->status, [AppointmentStatus::Approved, AppointmentStatus::Rescheduled], true)) {
            throw ValidationException::withMessages([
                'appointment' => 'Only approved or rescheduled appointments can be completed.',
            ]);
        }

        return DB::transaction(function () use ($appointment, $actor, $data): Appointment {
            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => AppointmentStatus::Completed,
                'scheduled_date' => $appointment->scheduled_date ?? $appointment->requested_date,
                'scheduled_time' => $appointment->scheduled_time ?? $appointment->requested_time,
                'doctor_notes' => $data['doctor_notes'] ?? $appointment->doctor_notes,
                'completed_at' => now(),
                'status_changed_at' => now(),
            ]);

            $appointment->statusLogs()->create([
                'changed_by_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => AppointmentStatus::Completed,
                'reason' => $data['doctor_notes'] ?? 'Appointment completed.',
                'metadata' => [],
            ]);

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $appointment->patient,
                description: 'Appointment completed.',
                oldValues: ['status' => $previousStatus?->value],
                newValues: ['status' => AppointmentStatus::Completed->value],
            );

            return $appointment->refresh()->load(['patient', 'doctor', 'clinic']);
        });
    }
}
