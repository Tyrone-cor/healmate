<?php

namespace App\Actions\Appointments;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AppointmentStatus;
use App\Enums\AuditAction;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;

class CancelAppointmentAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Appointment $appointment, User $actor, array $data = []): Appointment
    {
        return DB::transaction(function () use ($appointment, $actor, $data): Appointment {
            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => AppointmentStatus::Cancelled,
                'cancellation_reason' => $data['cancellation_reason'] ?? $data['reason'] ?? null,
                'status_changed_at' => now(),
            ]);

            $appointment->statusLogs()->create([
                'changed_by_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => AppointmentStatus::Cancelled,
                'reason' => $appointment->cancellation_reason,
                'metadata' => [],
            ]);

            $appointment->doctor->notify(new AppointmentStatusUpdatedNotification($appointment, 'cancelled'));

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $appointment->doctor,
                description: 'Appointment cancelled.',
                oldValues: ['status' => $previousStatus?->value],
                newValues: ['status' => AppointmentStatus::Cancelled->value],
            );

            return $appointment->refresh()->load(['patient', 'doctor', 'clinic']);
        });
    }
}
