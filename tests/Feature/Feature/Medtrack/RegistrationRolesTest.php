<?php

namespace Tests\Feature\Feature\Medtrack;

use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_register_with_patient_profile(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Patient User',
            'email' => 'patient@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => UserRole::Patient->value,
        ]);

        $response->assertRedirect('/patient/dashboard');

        $user = User::where('email', 'patient@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole(UserRole::Patient));
        $this->assertDatabaseHas('patient_profiles', [
            'user_id' => $user->id,
            'full_name' => 'Patient User',
        ]);
    }

    public function test_doctor_can_register_with_pending_profile(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Doctor User',
            'email' => 'doctor@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => UserRole::Doctor->value,
            'specialty' => 'Family Medicine',
            'prc_license_number' => 'PRC-1234567',
        ]);

        $response->assertRedirect('/doctor/dashboard');

        $user = User::where('email', 'doctor@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole(UserRole::Doctor));
        $this->assertDatabaseHas('doctor_profiles', [
            'user_id' => $user->id,
            'specialty' => 'Family Medicine',
            'verification_status' => DoctorVerificationStatus::Pending->value,
        ]);
    }
}
