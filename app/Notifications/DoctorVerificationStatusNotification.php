<?php

namespace App\Notifications;

use App\Models\DoctorProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class DoctorVerificationStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly DoctorProfile $doctorProfile)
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
            'type' => 'doctor_verification_status',
            'doctor_profile_id' => $this->doctorProfile->id,
            'status' => $this->doctorProfile->verification_status->value,
            'title' => 'Doctor verification '.$this->doctorProfile->verification_status->value,
            'message' => 'Your doctor verification status is '.$this->doctorProfile->verification_status->value.'.',
            'url' => '/doctor/dashboard',
        ];
    }
}
