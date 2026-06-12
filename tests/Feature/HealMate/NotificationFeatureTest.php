<?php

namespace Tests\Feature\HealMate;

use App\Enums\AppointmentType;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class NotificationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_appointment_request_creates_doctor_notification(): void
    {
        $patient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        DoctorProfile::factory()->for($doctor)->verified()->create();

        $this->actingAs($patient)->post(route('patient.appointments.store'), [
            'doctor_id' => $doctor->id,
            'requested_date' => today()->addDay()->toDateString(),
            'requested_time' => '09:00',
            'reason' => 'Routine checkup',
            'appointment_type' => AppointmentType::FaceToFace->value,
        ])->assertRedirect();

        $notification = $doctor->notifications()->firstOrFail();

        $this->assertSame('appointment_requested', $notification->data['type']);
        $this->assertSame('New appointment request', $notification->data['title']);
        $this->assertSame($patient->id, $notification->data['patient_id']);
        $this->assertNull($notification->read_at);
    }

    public function test_notifications_page_lists_notifications_and_unread_count(): void
    {
        $user = User::factory()->patient()->create();
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'healmate.test',
            'data' => [
                'title' => 'Prescription updated',
                'message' => 'Your doctor updated your prescription.',
            ],
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('notifications/index')
                ->where('auth.unread_notifications_count', 1)
                ->has('notifications', 1, fn (Assert $page) => $page
                    ->where('id', $notification->id)
                    ->where('data.title', 'Prescription updated')
                    ->where('read_at', null)
                    ->etc()
                )
            );
    }

    public function test_user_can_mark_their_own_notification_as_read(): void
    {
        $user = User::factory()->patient()->create();
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'healmate.test',
            'data' => ['title' => 'Prescription updated'],
        ]);

        $this->actingAs($user)
            ->patch(route('notifications.read', $notification))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('notifications/index')
                ->where('auth.unread_notifications_count', 0)
                ->has('notifications', 1, fn (Assert $page) => $page
                    ->where('id', $notification->id)
                    ->has('read_at')
                    ->etc()
                )
            );
    }
}
