<?php

namespace Tests\Feature\Feature\Feature\HealMate;

use App\Models\Clinic;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PatientDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_browse_verified_doctors_and_active_clinics(): void
    {
        $patient = User::factory()->patient()->create();
        $verifiedDoctor = User::factory()->doctor()->create([
            'name' => 'Dr. Maria Santos',
        ]);
        DoctorProfile::factory()->for($verifiedDoctor)->verified()->create([
            'specialty' => 'Cardiology',
        ]);
        DoctorProfile::factory()->create([
            'specialty' => 'Dermatology',
        ]);
        Clinic::factory()->create([
            'name' => 'Heart Care Clinic',
            'status' => 'active',
        ]);
        Clinic::factory()->create([
            'name' => 'Closed Clinic',
            'status' => 'inactive',
        ]);

        $this->actingAs($patient)
            ->get(route('patient.doctors.index', ['search' => 'Cardiology']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('patient/doctors')
                ->has('doctors', 1)
                ->where('doctors.0.user.name', 'Dr. Maria Santos'));

        $this->actingAs($patient)
            ->get(route('patient.clinics.index', ['search' => 'Heart']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('patient/clinics')
                ->has('clinics', 1)
                ->where('clinics.0.name', 'Heart Care Clinic'));
    }
}
