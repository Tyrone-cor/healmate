<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoClinicSeeder extends Seeder
{
    /**
     * Seed demo clinics and doctor/staff memberships.
     */
    public function run(): void
    {
        $doctor = User::where('email', 'doctor@healmate.test')->firstOrFail();
        $cardiologist = User::where('email', 'doctor.liza@healmate.test')->firstOrFail();
        $clinicStaff = User::where('email', 'clinic.staff@healmate.test')->firstOrFail();

        $clinics = [
            [
                'name' => 'HealMate Family Clinic',
                'created_by_doctor_id' => $doctor->id,
                'description' => 'Primary care, chronic care follow-ups, and medication adherence support.',
                'address' => '123 Health Avenue, Quezon City',
                'contact_number' => '+63 2 8555 0101',
                'email' => 'family.clinic@healmate.test',
                'latitude' => 14.6507000,
                'longitude' => 121.0494000,
                'doctors' => [
                    $doctor->id => ['role' => 'owner'],
                    $cardiologist->id => ['role' => 'visiting_doctor'],
                    $clinicStaff->id => ['role' => 'staff'],
                ],
            ],
            [
                'name' => 'Makati Heart & Wellness',
                'created_by_doctor_id' => $cardiologist->id,
                'description' => 'Cardiology consultations, hypertension management, and preventive wellness.',
                'address' => '88 Ayala Avenue, Makati City',
                'contact_number' => '+63 2 8777 0210',
                'email' => 'heart.wellness@healmate.test',
                'latitude' => 14.5547000,
                'longitude' => 121.0244000,
                'doctors' => [
                    $cardiologist->id => ['role' => 'owner'],
                    $doctor->id => ['role' => 'collaborating_doctor'],
                ],
            ],
            [
                'name' => 'Pasig Community Care Center',
                'created_by_doctor_id' => $doctor->id,
                'description' => 'Community outpatient care for routine checkups and prescription renewals.',
                'address' => '42 Shaw Boulevard, Pasig City',
                'contact_number' => '+63 2 8666 0134',
                'email' => 'pasig.care@healmate.test',
                'latitude' => 14.5764000,
                'longitude' => 121.0851000,
                'doctors' => [
                    $doctor->id => ['role' => 'owner'],
                    $clinicStaff->id => ['role' => 'staff'],
                ],
            ],
        ];

        foreach ($clinics as $clinicData) {
            $members = $clinicData['doctors'];
            unset($clinicData['doctors']);

            $clinic = Clinic::updateOrCreate(
                ['name' => $clinicData['name']],
                [
                    ...$clinicData,
                    'opening_hours' => [
                        'weekday' => '08:00-17:00',
                        'saturday' => '08:00-12:00',
                    ],
                    'available_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
                    'logo_path' => 'logo.png',
                    'status' => 'active',
                ],
            );

            $clinic->doctors()->syncWithoutDetaching($members);
        }
    }
}
