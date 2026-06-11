<?php

namespace App\Actions\Notifications;

use App\Models\Prescription;
use App\Notifications\PrescriptionCreatedNotification;

class SendPrescriptionCreatedNotificationAction
{
    public function handle(Prescription $prescription): void
    {
        $prescription->patient->notify(new PrescriptionCreatedNotification($prescription));
    }
}
