<?php

namespace Tests\Feature\Feature\HealMate;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Enums\AuditAction;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\Prescription;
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

    public function test_prescription_generates_schedules_for_multiple_medicines_with_distinct_dates_and_times(): void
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
            'diagnosis' => 'Back pain',
            'general_instructions' => 'Take only as directed.',
            'items' => [
                [
                    'medicine_name' => 'Ibuprofen',
                    'medicine_strength' => '400mg',
                    'dosage_amount' => '1 tablet',
                    'frequency_type' => 'twice_daily',
                    'times_per_day' => 2,
                    'specific_times' => ['08:00', '20:00'],
                    'start_date' => today()->toDateString(),
                    'end_date' => today()->addDays(2)->toDateString(),
                    'meal_instruction' => 'after_meal',
                    'route' => 'oral',
                    'special_instructions' => 'Stop if stomach pain occurs.',
                ],
                [
                    'medicine_name' => 'Cyclobenzaprine',
                    'medicine_strength' => '5mg',
                    'dosage_amount' => '1 tablet',
                    'frequency_type' => 'once_daily',
                    'times_per_day' => 1,
                    'specific_times' => ['08:00'],
                    'start_date' => today()->addDay()->toDateString(),
                    'end_date' => today()->addDays(4)->toDateString(),
                    'meal_instruction' => 'no_instruction',
                    'route' => 'oral',
                    'special_instructions' => 'Take before sleeping.',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseCount('prescriptions', 1);
        $this->assertDatabaseCount('prescription_items', 2);
        $this->assertDatabaseCount('medicine_schedules', 10);
        $this->assertDatabaseHas('medicine_schedules', [
            'medicine_name_snapshot' => 'Ibuprofen 400mg',
            'scheduled_date' => today()->addDays(2)->toDateTimeString(),
            'scheduled_time' => '20:00',
        ]);
        $this->assertDatabaseHas('medicine_schedules', [
            'medicine_name_snapshot' => 'Cyclobenzaprine 5mg',
            'scheduled_date' => today()->addDays(4)->toDateTimeString(),
            'scheduled_time' => '08:00',
        ]);
    }

    public function test_prescription_rejects_mismatched_times_per_day(): void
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
            'diagnosis' => 'Back pain',
            'items' => [[
                'medicine_name' => 'Ibuprofen',
                'medicine_strength' => '400mg',
                'dosage_amount' => '1 tablet',
                'frequency_type' => 'twice_daily',
                'times_per_day' => 3,
                'specific_times' => ['08:00', '20:00'],
                'start_date' => today()->toDateString(),
                'end_date' => today()->addDays(2)->toDateString(),
                'meal_instruction' => 'after_meal',
                'route' => 'oral',
            ]],
        ])->assertSessionHasErrors('items.0.times_per_day');

        $this->assertDatabaseCount('medicine_schedules', 0);
    }

    public function test_doctor_cannot_create_duplicate_prescription_for_same_appointment(): void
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

        Prescription::factory()->create([
            'appointment_id' => $appointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
        ]);

        $this->actingAs($doctor)->post(route('doctor.appointments.prescriptions.store', $appointment), [
            'diagnosis' => 'Duplicate attempt',
            'items' => [[
                'medicine_name' => 'Ibuprofen',
                'medicine_strength' => '400mg',
                'dosage_amount' => '1 tablet',
                'frequency_type' => 'once_daily',
                'times_per_day' => 1,
                'specific_times' => ['08:00'],
                'start_date' => today()->toDateString(),
                'end_date' => today()->toDateString(),
                'meal_instruction' => 'after_meal',
                'route' => 'oral',
            ]],
        ])->assertSessionHasErrors('appointment_id');

        $this->assertDatabaseCount('prescriptions', 1);
    }

    public function test_doctor_can_edit_prescription_and_regenerate_patient_schedule(): void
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
            'diagnosis' => 'Back pain',
            'items' => [[
                'medicine_name' => 'Ibuprofen',
                'medicine_strength' => '400mg',
                'dosage_amount' => '1 tablet',
                'frequency_type' => 'once_daily',
                'times_per_day' => 1,
                'specific_times' => ['08:00'],
                'start_date' => today()->toDateString(),
                'end_date' => today()->toDateString(),
                'meal_instruction' => 'after_meal',
                'route' => 'oral',
            ]],
        ])->assertRedirect();

        $prescription = Prescription::firstOrFail();
        $this->assertDatabaseCount('medicine_schedules', 1);

        $this->actingAs($doctor)->patch(route('doctor.prescriptions.update', $prescription), [
            'diagnosis' => 'Back pain with spasm',
            'general_instructions' => 'Updated plan.',
            'status' => 'active',
            'items' => [
                [
                    'medicine_name' => 'Ibuprofen',
                    'medicine_strength' => '400mg',
                    'dosage_amount' => '1 tablet',
                    'frequency_type' => 'twice_daily',
                    'times_per_day' => 2,
                    'specific_times' => ['08:00', '20:00'],
                    'start_date' => today()->toDateString(),
                    'end_date' => today()->addDay()->toDateString(),
                    'meal_instruction' => 'after_meal',
                    'route' => 'oral',
                ],
                [
                    'medicine_name' => 'Cyclobenzaprine',
                    'medicine_strength' => '5mg',
                    'dosage_amount' => '1 tablet',
                    'frequency_type' => 'once_daily',
                    'times_per_day' => 1,
                    'specific_times' => ['21:00'],
                    'start_date' => today()->toDateString(),
                    'end_date' => today()->addDay()->toDateString(),
                    'meal_instruction' => 'no_instruction',
                    'route' => 'oral',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('prescriptions', [
            'id' => $prescription->id,
            'diagnosis' => 'Back pain with spasm',
            'general_instructions' => 'Updated plan.',
        ]);
        $this->assertDatabaseCount('prescription_items', 2);
        $this->assertDatabaseCount('medicine_schedules', 6);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $doctor->id,
            'action' => AuditAction::PrescriptionUpdated->value,
            'subject_id' => $patient->id,
        ]);
    }
}
