<?php

namespace App\Notifications;

use App\Models\MedicineSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MedicineReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly MedicineSchedule $schedule)
    {
        $this->afterCommit();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'medicine_reminder',
            'medicine_schedule_id' => $this->schedule->id,
            'medicine' => $this->schedule->medicine_name_snapshot,
            'scheduled_date' => $this->schedule->scheduled_date?->toDateString(),
            'scheduled_time' => $this->schedule->scheduled_time,
            'title' => 'Medicine reminder',
            'message' => 'Time to log '.$this->schedule->medicine_name_snapshot.'.',
            'url' => '/patient/medicines/today',
        ];
    }
}
