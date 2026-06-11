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

class ApproveAppointmentAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Appointment $appointment, User $actor, array $data = []): Appointment
    {
        if ($appointment->status !== AppointmentStatus::Pending) {
            throw ValidationException::withMessages([
                'appointment' => 'Only pending appointments can be approved.',
            ]);
        }

        return DB::transaction(function () use ($appointment, $actor, $data): Appointment {
            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => AppointmentStatus::Approved,
                'scheduled_date' => $data['scheduled_date'] ?? $appointment->requested_date,
                'scheduled_time' => $data['scheduled_time'] ?? $appointment->requested_time,
                'doctor_notes' => $data['doctor_notes'] ?? $appointment->doctor_notes,
                'status_changed_at' => now(),
            ]);

            $appointment->statusLogs()->create([
                'changed_by_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => AppointmentStatus::Approved,
                'reason' => $data['doctor_notes'] ?? 'Appointment approved.',
                'metadata' => [],
            ]);

            $appointment->patient->notify(new AppointmentStatusUpdatedNotification($appointment, 'approved'));

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $appointment->patient,
                description: 'Appointment approved.',
                oldValues: ['status' => $previousStatus?->value],
                newValues: ['status' => AppointmentStatus::Approved->value],
            );

            return $appointment->refresh()->load(['patient', 'doctor', 'clinic']);
        });
    }
}
