<?php

namespace Database\Seeders;

use App\Actions\MedicineSchedules\GenerateMedicineSchedulesAction;
use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Enums\DoctorVerificationStatus;
use App\Enums\MedicineScheduleStatus;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@healmate.test',
        ]);

        $doctor = User::factory()->doctor()->create([
            'name' => 'Dr. Maria Santos',
            'email' => 'doctor@healmate.test',
        ]);

        DoctorProfile::factory()
            ->for($doctor)
            ->verified()
            ->create([
                'specialty' => 'Family Medicine',
                'prc_license_number' => 'PRC-1002003',
            ]);

        $pendingDoctor = User::factory()->doctor()->create([
            'name' => 'Dr. Paulo Reyes',
            'email' => 'pending.doctor@healmate.test',
        ]);

        DoctorProfile::factory()
            ->for($pendingDoctor)
            ->create([
                'specialty' => 'Internal Medicine',
                'prc_license_number' => 'PRC-8899001',
                'verification_status' => DoctorVerificationStatus::Pending,
            ]);

        $patient = User::factory()->patient()->create([
            'name' => 'Juan Dela Cruz',
            'email' => 'patient@healmate.test',
        ]);

        PatientProfile::factory()->for($patient)->create([
            'full_name' => 'Juan Dela Cruz',
            'known_allergies' => 'Penicillin',
        ]);

        $clinic = Clinic::factory()->create([
            'created_by_doctor_id' => $doctor->id,
            'name' => 'HealMate Family Clinic',
            'address' => '123 Health Avenue, Quezon City',
        ]);
        $clinic->doctors()->attach($doctor->id, ['role' => 'owner']);

        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'status' => AppointmentStatus::Pending,
            'appointment_type' => AppointmentType::FaceToFace,
        ]);

        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'status' => AppointmentStatus::Approved,
            'scheduled_date' => now()->addDays(3)->toDateString(),
            'scheduled_time' => '09:00',
        ]);

        $completedAppointment = Appointment::factory()->completed()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'requested_date' => now()->subDay()->toDateString(),
            'requested_time' => '10:00',
            'scheduled_date' => now()->subDay()->toDateString(),
            'scheduled_time' => '10:00',
            'doctor_notes' => 'Prescribed antibiotics and advised follow-up.',
        ]);

        $prescription = Prescription::factory()->create([
            'appointment_id' => $completedAppointment->id,
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'diagnosis' => 'Upper respiratory tract infection',
        ]);

        $item = $prescription->items()->create([
            'medicine_name' => 'Amoxicillin',
            'medicine_strength' => '500mg',
            'dosage_amount' => '1 capsule',
            'frequency_type' => 'three_times_daily',
            'times_per_day' => 3,
            'specific_times' => ['08:00', '13:00', '20:00'],
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDays(6)->toDateString(),
            'duration_days' => 7,
            'meal_instruction' => 'after_meal',
            'route' => 'oral',
            'special_instructions' => 'Drink plenty of water.',
        ]);

        app(GenerateMedicineSchedulesAction::class)->handle($item);

        $schedules = $item->schedules()->orderBy('scheduled_date')->orderBy('scheduled_time')->limit(3)->get();

        foreach ($schedules as $index => $schedule) {
            $status = [MedicineScheduleStatus::Taken, MedicineScheduleStatus::Missed, MedicineScheduleStatus::Skipped][$index];
            $schedule->update([
                'status' => $status,
                'completed_at' => now(),
            ]);
            $schedule->logs()->create([
                'patient_id' => $patient->id,
                'status' => $status,
                'scheduled_date' => $schedule->scheduled_date,
                'scheduled_time' => $schedule->scheduled_time,
                'actual_action_time' => now(),
                'patient_note' => $index === 0 ? 'Taken after breakfast.' : null,
                'reason' => $index === 1 ? 'Forgot dose while traveling.' : 'Felt nauseous.',
            ]);
        }

        $admin->notifications()->create([
            'id' => fake()->uuid(),
            'type' => 'database',
            'data' => [
                'title' => 'Seed data ready',
                'message' => 'HealMate sample users, doctors, appointments, and medicine schedules were created.',
            ],
        ]);
    }
}
