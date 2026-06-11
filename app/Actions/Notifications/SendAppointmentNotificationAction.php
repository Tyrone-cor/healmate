<?php

namespace App\Actions\Notifications;

use App\Models\Appointment;
use App\Notifications\AppointmentRequestedNotification;
use App\Notifications\AppointmentStatusUpdatedNotification;

class SendAppointmentNotificationAction
{
    public function requested(Appointment $appointment): void
    {
        $appointment->doctor->notify(new AppointmentRequestedNotification($appointment));
    }

    public function statusUpdated(Appointment $appointment, string $statusLabel): void
    {
        $appointment->patient->notify(new AppointmentStatusUpdatedNotification($appointment, $statusLabel));
    }
}
