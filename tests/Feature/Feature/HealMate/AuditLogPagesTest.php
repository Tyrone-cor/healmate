<?php

namespace Tests\Feature\Feature\HealMate;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Enums\AuditAction;
use App\Enums\MedicineScheduleStatus;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\DoctorProfile;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AuditLogPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_view_patient_grouped_and_own_audit_logs(): void
    {
        [$patient, $doctor, $appointment, $prescription, $schedule] = $this->createPrescriptionFixture();

        AuditLog::factory()->create([
            'actor_id' => $doctor->id,
            'action' => AuditAction::AppointmentStatusChanged,
            'auditable_type' => $appointment->getMorphClass(),
            'auditable_id' => $appointment->id,
            'subject_type' => $patient->getMorphClass(),
            'subject_id' => $patient->id,
            'description' => 'Appointment approved.',
            'new_values' => ['status' => AppointmentStatus::Approved->value],
        ]);

        AuditLog::factory()->create([
            'actor_id' => $patient->id,
            'action' => AuditAction::MedicineLogChanged,
            'auditable_type' => $schedule->getMorphClass(),
            'auditable_id' => $schedule->id,
            'subject_type' => $patient->getMorphClass(),
            'subject_id' => $patient->id,
            'description' => 'Patient-reported medicine schedule status updated.',
            'new_values' => ['status' => MedicineScheduleStatus::Taken->value],
        ]);

        AuditLog::factory()->create([
            'actor_id' => $doctor->id,
            'action' => AuditAction::PrescriptionUpdated,
            'auditable_type' => $prescription->getMorphClass(),
            'auditable_id' => $prescription->id,
            'subject_type' => $patient->getMorphClass(),
            'subject_id' => $patient->id,
            'description' => 'Prescription updated.',
            'new_values' => ['status' => 'active'],
        ]);

        $this->actingAs($doctor)
            ->get(route('doctor.audit-logs.index', ['search' => $patient->name]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('doctor/audit-logs')
                ->has('patientGroups', 1)
                ->has('patientGroups.0.logs', 3)
                ->has('ownLogs', 2)
            );
    }

    public function test_patient_prescription_view_is_audited_and_visible_on_patient_audit_page(): void
    {
        [$patient, $doctor, $appointment, $prescription] = $this->createPrescriptionFixture();

        $this->actingAs($patient)
            ->get(route('patient.prescriptions.show', $prescription))
            ->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $patient->id,
            'action' => AuditAction::PrescriptionViewed->value,
            'auditable_type' => $prescription->getMorphClass(),
            'auditable_id' => $prescription->id,
            'subject_id' => $doctor->id,
        ]);

        $this->actingAs($patient)
            ->get(route('patient.audit-logs.index', ['prescription_id' => $prescription->id]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('patient/audit-logs')
                ->has('auditLogs', 1)
                ->where('auditLogs.0.title', 'Prescription viewed')
            );
    }

    /**
     * @return array{User, User, Appointment, Prescription, MedicineSchedule}
     */
    private function createPrescriptionFixture(): array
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
        $prescription = Prescription::factory()->create([
            'appointment_id' => $appointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'diagnosis' => 'Back pain',
        ]);
        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'medicine_name' => 'Ibuprofen',
            'medicine_strength' => '400mg',
            'dosage_amount' => '1 tablet',
            'frequency_type' => 'once_daily',
            'times_per_day' => 1,
            'specific_times' => ['08:00'],
            'start_date' => today()->toDateString(),
            'end_date' => today()->toDateString(),
        ]);
        $schedule = MedicineSchedule::factory()->create([
            'prescription_item_id' => $item->id,
            'patient_id' => $patient->id,
            'medicine_name_snapshot' => 'Ibuprofen 400mg',
            'dosage_snapshot' => '1 tablet',
            'scheduled_date' => today()->toDateString(),
            'scheduled_time' => '08:00',
        ]);

        return [$patient, $doctor, $appointment, $prescription, $schedule];
    }
}
