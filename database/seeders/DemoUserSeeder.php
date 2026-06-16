<?php

namespace Database\Seeders;

use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use App\Models\DeviceToken;
use App\Models\DoctorProfile;
use App\Models\DoctorVerification;
use App\Models\PatientProfile;
use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    /**
     * Seed demo users, role profiles, verification requests, and API devices.
     */
    public function run(): void
    {
        $admin = $this->seedUser('Admin User', 'admin@healmate.test', UserRole::Admin);

        $this->seedDoctor(
            user: $this->seedUser('Dr. Maria Santos', 'doctor@healmate.test', UserRole::Doctor),
            specialty: 'Family Medicine',
            license: 'PRC-1002003',
            status: DoctorVerificationStatus::Verified,
            experience: 14,
            fee: 900,
        );

        $this->seedDoctor(
            user: $this->seedUser('Dr. Liza Tan', 'doctor.liza@healmate.test', UserRole::Doctor),
            specialty: 'Cardiology',
            license: 'PRC-4421788',
            status: DoctorVerificationStatus::Verified,
            experience: 18,
            fee: 1500,
        );

        $this->seedDoctor(
            user: $this->seedUser('Dr. Paulo Reyes', 'pending.doctor@healmate.test', UserRole::Doctor),
            specialty: 'Internal Medicine',
            license: 'PRC-8899001',
            status: DoctorVerificationStatus::Pending,
            experience: 7,
            fee: 1100,
        );

        $this->seedDoctor(
            user: $this->seedUser('Dr. Adrian Lim', 'doctor.adrian@healmate.test', UserRole::Doctor),
            specialty: 'Dermatology',
            license: 'PRC-7753104',
            status: DoctorVerificationStatus::Rejected,
            experience: 5,
            fee: 1200,
        );

        $patients = [
            ['Juan Dela Cruz', 'patient@healmate.test', 'Penicillin', 'Hypertension', 'Amlodipine 5mg'],
            ['Ana Mendoza', 'ana.patient@healmate.test', 'None reported', 'Asthma', 'Salbutamol inhaler'],
            ['Roberto Garcia', 'roberto.patient@healmate.test', 'Shellfish', 'Type 2 diabetes', 'Metformin 500mg'],
            ['Carla Villanueva', 'carla.patient@healmate.test', 'Aspirin', 'Migraine', 'None reported'],
            ['Miguel Ramos', 'miguel.patient@healmate.test', 'None reported', 'High cholesterol', 'Atorvastatin 20mg'],
            ['Elena Cruz', 'elena.patient@healmate.test', 'Latex', 'None reported', 'None reported'],
        ];

        foreach ($patients as [$name, $email, $allergies, $conditions, $medications]) {
            $patient = $this->seedUser($name, $email, UserRole::Patient);

            PatientProfile::updateOrCreate(
                ['user_id' => $patient->id],
                [
                    'full_name' => $name,
                    'date_of_birth' => fake()->dateTimeBetween('-68 years', '-21 years')->format('Y-m-d'),
                    'gender' => fake()->randomElement(['female', 'male']),
                    'contact_number' => '+63 9'.fake()->numerify('## ### ####'),
                    'address' => fake()->randomElement([
                        'Makati City, Metro Manila',
                        'Quezon City, Metro Manila',
                        'Pasig City, Metro Manila',
                        'Taguig City, Metro Manila',
                    ]),
                    'emergency_contact_name' => fake()->name(),
                    'emergency_contact_number' => '+63 9'.fake()->numerify('## ### ####'),
                    'known_allergies' => $allergies,
                    'existing_medical_conditions' => $conditions,
                    'current_medications' => $medications,
                    'notes' => 'Demo patient record for care coordination workflows.',
                ],
            );

            $this->seedAccessRecords($patient, 'mobile');
        }

        $clinicStaff = $this->seedUser('Grace Navarro', 'clinic.staff@healmate.test', UserRole::ClinicStaff);

        $this->seedAccessRecords($admin, 'admin-console');
        $this->seedAccessRecords($clinicStaff, 'front-desk');
    }

    private function seedUser(string $name, string $email, UserRole $role): User
    {
        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'is_active' => true,
            'disabled_at' => null,
            'disabled_reason' => null,
            'remember_token' => Str::random(10),
        ])->save();

        return $user;
    }

    private function seedDoctor(
        User $user,
        string $specialty,
        string $license,
        DoctorVerificationStatus $status,
        int $experience,
        int $fee,
    ): void {
        $profile = DoctorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'professional_title' => 'Dr.',
                'specialty' => $specialty,
                'prc_license_number' => $license,
                'years_of_experience' => $experience,
                'biography' => "{$user->name} is a {$specialty} specialist available for demo consultations.",
                'consultation_fee' => $fee,
                'contact_number' => '+63 9'.fake()->numerify('## ### ####'),
                'verification_document_path' => "doctor-verifications/{$license}.pdf",
                'verification_status' => $status,
                'verification_remarks' => $status === DoctorVerificationStatus::Rejected
                    ? 'Document image was unreadable. Please upload a clearer copy.'
                    : null,
                'verified_at' => $status === DoctorVerificationStatus::Verified ? now()->subDays(12) : null,
                'rejected_at' => $status === DoctorVerificationStatus::Rejected ? now()->subDays(2) : null,
            ],
        );

        DoctorVerification::updateOrCreate(
            [
                'doctor_profile_id' => $profile->id,
                'prc_license_number' => $license,
            ],
            [
                'reviewed_by_id' => $status === DoctorVerificationStatus::Pending
                    ? null
                    : User::where('email', 'admin@healmate.test')->value('id'),
                'document_path' => "doctor-verifications/{$license}.pdf",
                'status' => $status,
                'remarks' => $profile->verification_remarks,
                'reviewed_at' => $status === DoctorVerificationStatus::Pending ? null : now()->subDays(3),
            ],
        );

        $this->seedAccessRecords($user, 'doctor-portal');
    }

    private function seedAccessRecords(User $user, string $tokenName): void
    {
        DeviceToken::updateOrCreate(
            [
                'user_id' => $user->id,
                'token' => 'ExponentPushToken['.Str::slug($user->email).']',
            ],
            [
                'provider' => 'expo',
                'platform' => fake()->randomElement(['ios', 'android']),
                'device_name' => "{$user->name}'s phone",
                'last_used_at' => now()->subHours(fake()->numberBetween(1, 48)),
            ],
        );

        PersonalAccessToken::updateOrCreate(
            ['token' => hash('sha256', "demo-token-{$user->email}")],
            [
                'tokenable_type' => User::class,
                'tokenable_id' => $user->id,
                'name' => $tokenName,
                'abilities' => ['*'],
                'last_used_at' => now()->subDays(fake()->numberBetween(0, 5)),
                'expires_at' => now()->addMonths(3),
            ],
        );
    }
}
