<?php

namespace App\Notifications;

use App\Models\Prescription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PrescriptionCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Prescription $prescription)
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
            'type' => 'prescription_created',
            'prescription_id' => $this->prescription->id,
            'appointment_id' => $this->prescription->appointment_id,
            'title' => 'New medication instructions',
            'message' => 'Your doctor created medication instructions for your completed checkup.',
            'url' => '/patient/prescriptions/'.$this->prescription->id,
        ];
    }
}
