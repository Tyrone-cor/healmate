<?php

namespace App\Actions\Prescriptions;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AuditAction;
use App\Enums\PrescriptionStatus;
use App\Models\Prescription;
use App\Models\User;

class CancelPrescriptionAction
{
    public function __construct(private readonly RecordAuditLogAction $recordAuditLog) {}

    public function handle(Prescription $prescription, User $actor): Prescription
    {
        $previousStatus = $prescription->status;

        $prescription->update([
            'status' => PrescriptionStatus::Cancelled,
        ]);

        $this->recordAuditLog->handle(
            actor: $actor,
            action: AuditAction::PrescriptionUpdated,
            auditable: $prescription,
            subject: $prescription->patient,
            description: 'Prescription cancelled.',
            oldValues: ['status' => $previousStatus?->value],
            newValues: ['status' => PrescriptionStatus::Cancelled->value],
        );

        return $prescription->refresh();
    }
}
