<?php

namespace Database\Seeders;

use App\Enums\AuditAction;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    /**
     * Seed audit log and notification activity for demo workflows.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@healmate.test')->firstOrFail();
        $doctor = User::where('email', 'doctor@healmate.test')->firstOrFail();
        $patient = User::where('email', 'patient@healmate.test')->firstOrFail();
        $clinic = Clinic::where('name', 'HealMate Family Clinic')->firstOrFail();
        $appointment = Appointment::where('patient_id', $patient->id)->latest('requested_date')->first();
        $prescription = Prescription::where('patient_id', $patient->id)->latest()->first();

        $this->audit(
            actor: $admin,
            action: AuditAction::DoctorVerificationApproved,
            auditable: $doctor->doctorProfile,
            subject: $doctor,
            description: 'Approved doctor verification for Dr. Maria Santos.',
            newValues: ['verification_status' => 'verified'],
        );

        $this->audit(
            actor: $doctor,
            action: AuditAction::ClinicUpdated,
            auditable: $clinic,
            subject: $clinic,
            description: 'Updated clinic profile, hours, and care team assignments.',
            newValues: ['clinic' => $clinic->name, 'status' => $clinic->status],
        );

        if ($appointment) {
            $this->audit(
                actor: $doctor,
                action: AuditAction::AppointmentStatusChanged,
                auditable: $appointment,
                subject: $patient,
                description: 'Changed appointment status during demo workflow.',
                oldValues: ['status' => 'pending'],
                newValues: ['status' => $appointment->status->value],
            );
        }

        if ($prescription) {
            $this->audit(
                actor: $doctor,
                action: AuditAction::PrescriptionCreated,
                auditable: $prescription,
                subject: $patient,
                description: 'Created prescription and generated medicine schedules.',
                newValues: ['diagnosis' => $prescription->diagnosis],
            );
        }

        $this->notify(
            user: $admin,
            id: '11111111-1111-4111-8111-111111111111',
            title: 'Doctor verification queue',
            message: 'There is a pending doctor verification waiting for review.',
        );

        $this->notify(
            user: $doctor,
            id: '22222222-2222-4222-8222-222222222222',
            title: 'Appointment request received',
            message: 'A patient requested a new consultation at HealMate Family Clinic.',
        );

        $this->notify(
            user: $patient,
            id: '33333333-3333-4333-8333-333333333333',
            title: 'Medicine reminder',
            message: 'Your next scheduled medicine dose is coming up soon.',
        );
    }

    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    private function audit(
        ?User $actor,
        AuditAction $action,
        ?Model $auditable,
        ?Model $subject,
        string $description,
        array $oldValues = [],
        array $newValues = [],
    ): void {
        AuditLog::updateOrCreate(
            [
                'action' => $action,
                'description' => $description,
            ],
            [
                'actor_id' => $actor?->id,
                'auditable_type' => $auditable?->getMorphClass(),
                'auditable_id' => $auditable?->getKey(),
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'HealMate Demo Seeder',
            ],
        );
    }

    private function notify(User $user, string $id, string $title, string $message): void
    {
        $user->notifications()->updateOrCreate(
            ['id' => $id],
            [
                'type' => 'database',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'source' => 'demo-seeder',
                ],
                'read_at' => null,
            ],
        );
    }
}
