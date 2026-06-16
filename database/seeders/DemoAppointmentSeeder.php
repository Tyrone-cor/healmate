<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\AppointmentStatusLog;
use App\Models\Clinic;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAppointmentSeeder extends Seeder
{
    /**
     * Seed demo appointments across the full workflow.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@healmate.test')->firstOrFail();
        $doctor = User::where('email', 'doctor@healmate.test')->firstOrFail();
        $cardiologist = User::where('email', 'doctor.liza@healmate.test')->firstOrFail();
        $familyClinic = Clinic::where('name', 'HealMate Family Clinic')->firstOrFail();
        $heartClinic = Clinic::where('name', 'Makati Heart & Wellness')->firstOrFail();

        $records = [
            [
                'patient' => 'patient@healmate.test',
                'doctor_id' => $doctor->id,
                'clinic_id' => $familyClinic->id,
                'requested_date' => today()->addDay()->toDateString(),
                'requested_time' => '09:00',
                'scheduled_date' => null,
                'scheduled_time' => null,
                'reason_for_visit' => 'Cough, fever, and sore throat for three days.',
                'appointment_type' => AppointmentType::FaceToFace,
                'status' => AppointmentStatus::Pending,
                'doctor_notes' => null,
                'patient_notes' => 'Prefers morning appointment.',
                'log_from' => null,
                'log_to' => AppointmentStatus::Pending,
            ],
            [
                'patient' => 'ana.patient@healmate.test',
                'doctor_id' => $doctor->id,
                'clinic_id' => $familyClinic->id,
                'requested_date' => today()->addDays(3)->toDateString(),
                'requested_time' => '10:30',
                'scheduled_date' => today()->addDays(3)->toDateString(),
                'scheduled_time' => '10:30',
                'reason_for_visit' => 'Asthma follow-up and inhaler review.',
                'appointment_type' => AppointmentType::Online,
                'status' => AppointmentStatus::Approved,
                'doctor_notes' => 'Approved for virtual review.',
                'patient_notes' => 'Will upload peak flow readings.',
                'log_from' => AppointmentStatus::Pending,
                'log_to' => AppointmentStatus::Approved,
            ],
            [
                'patient' => 'roberto.patient@healmate.test',
                'doctor_id' => $cardiologist->id,
                'clinic_id' => $heartClinic->id,
                'requested_date' => today()->addDays(4)->toDateString(),
                'requested_time' => '13:00',
                'scheduled_date' => today()->addDays(5)->toDateString(),
                'scheduled_time' => '14:00',
                'reason_for_visit' => 'Blood pressure has remained elevated.',
                'appointment_type' => AppointmentType::FaceToFace,
                'status' => AppointmentStatus::Rescheduled,
                'doctor_notes' => 'Moved to longer consultation slot.',
                'patient_notes' => 'Can attend after lunch.',
                'reschedule_reason' => 'Doctor requested a longer appointment window.',
                'log_from' => AppointmentStatus::Approved,
                'log_to' => AppointmentStatus::Rescheduled,
            ],
            [
                'patient' => 'carla.patient@healmate.test',
                'doctor_id' => $doctor->id,
                'clinic_id' => $familyClinic->id,
                'requested_date' => today()->subDay()->toDateString(),
                'requested_time' => '08:30',
                'scheduled_date' => today()->subDay()->toDateString(),
                'scheduled_time' => '08:30',
                'reason_for_visit' => 'Migraine episode with nausea.',
                'appointment_type' => AppointmentType::FaceToFace,
                'status' => AppointmentStatus::Completed,
                'doctor_notes' => 'Prescribed pain control and advised hydration.',
                'patient_notes' => 'Pain score 7/10 before visit.',
                'completed_at' => now()->subDay()->setTime(9, 15),
                'log_from' => AppointmentStatus::Approved,
                'log_to' => AppointmentStatus::Completed,
            ],
            [
                'patient' => 'patient@healmate.test',
                'doctor_id' => $cardiologist->id,
                'clinic_id' => $heartClinic->id,
                'requested_date' => today()->subDays(4)->toDateString(),
                'requested_time' => '15:00',
                'scheduled_date' => today()->subDays(4)->toDateString(),
                'scheduled_time' => '15:00',
                'reason_for_visit' => 'Hypertension follow-up and medication refill.',
                'appointment_type' => AppointmentType::FaceToFace,
                'status' => AppointmentStatus::Completed,
                'doctor_notes' => 'Adjusted dosage and scheduled follow-up.',
                'patient_notes' => 'Brought home BP log.',
                'completed_at' => now()->subDays(4)->setTime(15, 40),
                'log_from' => AppointmentStatus::Approved,
                'log_to' => AppointmentStatus::Completed,
            ],
            [
                'patient' => 'miguel.patient@healmate.test',
                'doctor_id' => $doctor->id,
                'clinic_id' => $familyClinic->id,
                'requested_date' => today()->addDays(2)->toDateString(),
                'requested_time' => '11:00',
                'scheduled_date' => today()->addDays(2)->toDateString(),
                'scheduled_time' => '11:00',
                'reason_for_visit' => 'Cholesterol medication counseling.',
                'appointment_type' => AppointmentType::Online,
                'status' => AppointmentStatus::Cancelled,
                'doctor_notes' => null,
                'patient_notes' => 'Patient will rebook next week.',
                'cancellation_reason' => 'Patient schedule conflict.',
                'log_from' => AppointmentStatus::Approved,
                'log_to' => AppointmentStatus::Cancelled,
            ],
            [
                'patient' => 'elena.patient@healmate.test',
                'doctor_id' => $cardiologist->id,
                'clinic_id' => $heartClinic->id,
                'requested_date' => today()->subDays(2)->toDateString(),
                'requested_time' => '16:00',
                'scheduled_date' => null,
                'scheduled_time' => null,
                'reason_for_visit' => 'Requested cardiology consult without referral notes.',
                'appointment_type' => AppointmentType::Online,
                'status' => AppointmentStatus::Rejected,
                'doctor_notes' => 'Asked patient to upload referral and lab results first.',
                'patient_notes' => null,
                'log_from' => AppointmentStatus::Pending,
                'log_to' => AppointmentStatus::Rejected,
            ],
        ];

        foreach ($records as $record) {
            $patient = User::where('email', $record['patient'])->firstOrFail();
            $fromStatus = $record['log_from'];
            $toStatus = $record['log_to'];
            unset($record['patient'], $record['log_from'], $record['log_to']);

            $appointment = Appointment::updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $record['doctor_id'],
                    'requested_date' => $record['requested_date'],
                    'requested_time' => $record['requested_time'],
                ],
                [
                    ...$record,
                    'patient_id' => $patient->id,
                    'status_changed_at' => now()->subHours(6),
                ],
            );

            AppointmentStatusLog::updateOrCreate(
                [
                    'appointment_id' => $appointment->id,
                    'to_status' => $toStatus,
                ],
                [
                    'changed_by_id' => $toStatus === AppointmentStatus::Pending ? $patient->id : $admin->id,
                    'from_status' => $fromStatus,
                    'reason' => $record['reschedule_reason']
                        ?? $record['cancellation_reason']
                        ?? 'Demo workflow status update.',
                    'metadata' => [
                        'source' => 'demo-seeder',
                        'appointment_type' => $record['appointment_type']->value,
                    ],
                ],
            );
        }
    }
}
