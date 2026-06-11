<?php

namespace App\Actions\Prescriptions;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AuditAction;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UpdatePrescriptionAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Prescription $prescription, User $actor, array $data): Prescription
    {
        return DB::transaction(function () use ($prescription, $actor, $data): Prescription {
            $oldValues = $prescription->only(['diagnosis', 'general_instructions', 'follow_up_date', 'status']);

            $prescription->update($data);

            $this->recordAuditLog->handle(
                actor: $actor,
                action: AuditAction::PrescriptionUpdated,
                auditable: $prescription,
                subject: $prescription->patient,
                description: 'Prescription updated.',
                oldValues: $oldValues,
                newValues: $prescription->only(['diagnosis', 'general_instructions', 'follow_up_date', 'status']),
            );

            return $prescription->refresh()->load(['appointment', 'doctor', 'patient', 'items.schedules']);
        });
    }
}
