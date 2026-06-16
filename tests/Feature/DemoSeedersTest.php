<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\DoctorVerificationStatus;
use App\Enums\MedicineScheduleStatus;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use App\Models\MedicineIntakeLog;
use App\Models\MedicineSchedule;
use App\Models\PatientProfile;
use App\Models\PersonalAccessToken;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeders_populate_main_application_modules(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@healmate.test',
            'role' => 'admin',
        ]);

        $this->assertGreaterThanOrEqual(4, DoctorProfile::count());
        $this->assertGreaterThanOrEqual(6, PatientProfile::count());
        $this->assertGreaterThanOrEqual(3, Clinic::count());
        $this->assertGreaterThanOrEqual(7, Appointment::count());
        $this->assertGreaterThanOrEqual(2, Prescription::count());
        $this->assertGreaterThan(0, MedicineSchedule::count());
        $this->assertGreaterThan(0, MedicineIntakeLog::count());
        $this->assertGreaterThan(0, AuditLog::count());
        $this->assertGreaterThan(0, PersonalAccessToken::count());

        $this->assertDatabaseHas('doctor_profiles', [
            'verification_status' => DoctorVerificationStatus::Pending->value,
        ]);

        $this->assertDatabaseHas('appointments', [
            'status' => AppointmentStatus::Rescheduled->value,
        ]);

        $this->assertDatabaseHas('medicine_schedules', [
            'status' => MedicineScheduleStatus::Missed->value,
        ]);

        $this->assertDatabaseHas('notifications', [
            'id' => '33333333-3333-4333-8333-333333333333',
        ]);
    }
}
