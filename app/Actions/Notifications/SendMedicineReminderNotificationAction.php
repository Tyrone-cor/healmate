<?php

namespace App\Actions\Notifications;

use App\Models\MedicineSchedule;
use App\Notifications\MedicineReminderNotification;

class SendMedicineReminderNotificationAction
{
    public function handle(MedicineSchedule $schedule): void
    {
        $schedule->patient->notify(new MedicineReminderNotification($schedule));

        $schedule->update([
            'reminder_sent_at' => now(),
        ]);
    }
}
