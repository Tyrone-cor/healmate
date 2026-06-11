<?php

namespace App\Actions\MedicineSchedules;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AuditAction;
use App\Enums\MedicineScheduleStatus;
use App\Models\MedicineSchedule;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UpdateMedicineScheduleStatusAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(MedicineSchedule $schedule, User $actor, MedicineScheduleStatus $status, array $data = []): MedicineSchedule
    {
        return DB::transaction(function () use ($schedule, $actor, $status, $data): MedicineSchedule {
            $previousStatus = $schedule->status;

            $schedule->update([
                'status' => $status,
                'completed_at' => $status === MedicineScheduleStatus::Snoozed ? $schedule->completed_at : now(),
                'snoozed_until' => $status === MedicineScheduleStatus::Snoozed ? ($data['snoozed_until'] ?? now()->addMinutes(15)) : null,
            ]);

            $schedule->logs()->create([
                'patient_id' => $schedule->patient_id,
                'status' => $status,
                'scheduled_date' => $schedule->scheduled_date,
                'scheduled_time' => $schedule->scheduled_time,
                'actual_action_time' => now(),
                'patient_note' => $data['patient_note'] ?? null,
                'reason' => $data['reason'] ?? null,
            ]);

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::MedicineLogChanged,
                auditable: $schedule,
                subject: $schedule->patient,
                description: 'Patient-reported medicine schedule status updated.',
                oldValues: ['status' => $previousStatus?->value],
                newValues: ['status' => $status->value],
            );

            return $schedule->refresh()->load(['prescriptionItem.prescription', 'logs']);
        });
    }
}
