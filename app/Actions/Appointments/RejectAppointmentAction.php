<?php

namespace App\Actions\Appointments;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AppointmentStatus;
use App\Enums\AuditAction;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectAppointmentAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Appointment $appointment, User $actor, array $data): Appointment
    {
        if ($appointment->status !== AppointmentStatus::Pending) {
            throw ValidationException::withMessages([
                'appointment' => 'Only pending appointments can be rejected.',
            ]);
        }

        return DB::transaction(function () use ($appointment, $actor, $data): Appointment {
            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => AppointmentStatus::Rejected,
                'doctor_notes' => $data['reason'],
                'status_changed_at' => now(),
            ]);

            $appointment->statusLogs()->create([
                'changed_by_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => AppointmentStatus::Rejected,
                'reason' => $data['reason'],
                'metadata' => [],
            ]);

            $appointment->patient->notify(new AppointmentStatusUpdatedNotification($appointment, 'rejected'));

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $appointment->patient,
                description: 'Appointment rejected.',
                oldValues: ['status' => $previousStatus?->value],
                newValues: ['status' => AppointmentStatus::Rejected->value],
            );

            return $appointment->refresh()->load(['patient', 'doctor', 'clinic']);
        });
    }
}
