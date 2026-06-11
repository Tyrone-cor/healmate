<?php

namespace Tests\Feature\Feature\HealMate;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_request_and_doctor_can_complete_appointment(): void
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

        $appointment = Appointment::firstOrFail();

        $this->assertSame(AppointmentStatus::Pending, $appointment->status);

        $this->actingAs($doctor)->patch(route('doctor.appointments.approve', $appointment), [
            'scheduled_date' => today()->addDay()->toDateString(),
            'scheduled_time' => '09:30',
        ])->assertRedirect();

        $this->assertSame(AppointmentStatus::Approved, $appointment->refresh()->status);

        $this->actingAs($doctor)->patch(route('doctor.appointments.complete', $appointment), [
            'doctor_notes' => 'Completed consultation.',
        ])->assertRedirect();

        $this->assertSame(AppointmentStatus::Completed, $appointment->refresh()->status);
    }

    public function test_completed_appointment_cannot_be_mutated_by_stale_doctor_actions(): void
    {
        $patient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        DoctorProfile::factory()->for($doctor)->verified()->create();
        $appointment = Appointment::factory()->completed()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_type' => AppointmentType::FaceToFace,
            'status' => AppointmentStatus::Completed,
        ]);

        $this->actingAs($doctor)->patch(route('doctor.appointments.approve', $appointment))
            ->assertSessionHasErrors('appointment');

        $this->actingAs($doctor)->patch(route('doctor.appointments.reject', $appointment), [
            'reason' => 'No longer valid.',
        ])->assertSessionHasErrors('appointment');

        $this->actingAs($doctor)->patch(route('doctor.appointments.reschedule', $appointment), [
            'scheduled_date' => today()->addDay()->toDateString(),
            'scheduled_time' => '09:30',
        ])->assertSessionHasErrors('appointment');

        $this->assertSame(AppointmentStatus::Completed, $appointment->refresh()->status);
    }
}
