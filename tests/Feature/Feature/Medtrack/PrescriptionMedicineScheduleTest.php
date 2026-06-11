<?php

namespace Tests\Feature\Feature\Medtrack;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrescriptionMedicineScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_prescription_generates_expected_medicine_schedules(): void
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

        $this->actingAs($doctor)->post(route('doctor.appointments.prescriptions.store', $appointment), [
            'diagnosis' => 'Upper respiratory tract infection',
            'items' => [[
                'medicine_name' => 'Amoxicillin',
                'medicine_strength' => '500mg',
                'dosage_amount' => '1 capsule',
                'frequency_type' => 'three_times_daily',
                'specific_times' => ['08:00', '13:00', '20:00'],
                'start_date' => today()->toDateString(),
                'end_date' => today()->addDays(6)->toDateString(),
                'meal_instruction' => 'after_meal',
                'route' => 'oral',
            ]],
        ])->assertRedirect();

        $this->assertDatabaseCount('prescriptions', 1);
        $this->assertDatabaseCount('prescription_items', 1);
        $this->assertDatabaseCount('medicine_schedules', 21);
    }
}
