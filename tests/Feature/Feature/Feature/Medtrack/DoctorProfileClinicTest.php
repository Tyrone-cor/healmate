<?php

namespace Tests\Feature\Feature\Feature\Medtrack;

use App\Enums\DoctorVerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DoctorProfileClinicTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_update_profile_and_create_verification_record(): void
    {
        $doctor = User::factory()->doctor()->create();

        $this->actingAs($doctor)
            ->get(route('doctor.profile.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('doctor/profile')
                ->where('profile', null));

        $this->actingAs($doctor)
            ->patch(route('doctor.profile.update'), [
                'professional_title' => 'Dr.',
                'specialty' => 'Family Medicine',
                'prc_license_number' => 'PRC-0000001',
                'years_of_experience' => 8,
                'biography' => 'Primary care physician.',
                'consultation_fee' => 900,
                'contact_number' => '09170000000',
                'verification_document_path' => 'doctor-verifications/prc.pdf',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('doctor_profiles', [
            'user_id' => $doctor->id,
            'specialty' => 'Family Medicine',
            'verification_status' => DoctorVerificationStatus::Pending->value,
        ]);
        $this->assertDatabaseHas('doctor_verifications', [
            'doctor_profile_id' => $doctor->doctorProfile()->firstOrFail()->id,
            'prc_license_number' => 'PRC-0000001',
            'status' => DoctorVerificationStatus::Pending->value,
        ]);
    }

    public function test_doctor_can_create_clinic(): void
    {
        $doctor = User::factory()->doctor()->create();

        $this->actingAs($doctor)
            ->post(route('doctor.clinics.store'), [
                'name' => 'Northside Medical Clinic',
                'description' => 'Outpatient care.',
                'address' => '123 Clinic Road',
                'contact_number' => '09171111111',
                'email' => 'clinic@example.com',
                'available_days' => ['monday', 'wednesday'],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('clinics', [
            'created_by_doctor_id' => $doctor->id,
            'name' => 'Northside Medical Clinic',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('clinic_doctor', [
            'doctor_id' => $doctor->id,
            'role' => 'owner',
        ]);

        $this->actingAs($doctor)
            ->get(route('doctor.clinics.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('doctor/clinics')
                ->has('clinics', 1));
    }
}
