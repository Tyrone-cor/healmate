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

class RescheduleAppointmentAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Appointment $appointment, User $actor, array $data): Appointment
    {
        if (! in_array($appointment->status, [AppointmentStatus::Pending, AppointmentStatus::Approved, AppointmentStatus::Rescheduled], true)) {
            throw ValidationException::withMessages([
                'appointment' => 'Only open appointments can be rescheduled.',
            ]);
        }

        return DB::transaction(function () use ($appointment, $actor, $data): Appointment {
            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => AppointmentStatus::Rescheduled,
                'scheduled_date' => $data['scheduled_date'],
                'scheduled_time' => $data['scheduled_time'],
                'reschedule_reason' => $data['reschedule_reason'] ?? $data['reason'] ?? null,
                'status_changed_at' => now(),
            ]);

            $appointment->statusLogs()->create([
                'changed_by_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => AppointmentStatus::Rescheduled,
                'reason' => $appointment->reschedule_reason,
                'metadata' => [],
            ]);

            $appointment->patient->notify(new AppointmentStatusUpdatedNotification($appointment, 'rescheduled'));

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $appointment->patient,
                description: 'Appointment rescheduled.',
                oldValues: ['status' => $previousStatus?->value],
                newValues: ['status' => AppointmentStatus::Rescheduled->value],
            );

            return $appointment->refresh()->load(['patient', 'doctor', 'clinic']);
        });
    }
}
