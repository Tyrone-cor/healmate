<?php

namespace Tests\Feature\Feature\HealMate;

use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RecordAccessPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_cannot_view_another_patients_prescription(): void
    {
        $owner = User::factory()->patient()->create();
        $otherPatient = User::factory()->patient()->create();
        $prescription = Prescription::factory()->create([
            'patient_id' => $owner->id,
        ]);

        $this->actingAs($otherPatient)
            ->get(route('patient.prescriptions.show', $prescription))
            ->assertForbidden();
    }

    public function test_unrelated_doctor_cannot_view_prescription(): void
    {
        $doctor = User::factory()->doctor()->create();
        $prescription = Prescription::factory()->create();

        $this->assertTrue(Gate::forUser($doctor)->denies('view', $prescription));
    }
}
