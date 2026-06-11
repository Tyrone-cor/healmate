<?php

namespace Tests\Feature\Feature\Medtrack;

use App\Enums\AuditAction;
use App\Enums\DoctorVerificationStatus;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_verify_doctor(): void
    {
        $admin = User::factory()->admin()->create();
        $doctor = User::factory()->doctor()->create();
        $profile = DoctorProfile::factory()->for($doctor)->create();

        $response = $this->actingAs($admin)->patch(route('admin.doctor-verifications.update', $profile), [
            'status' => DoctorVerificationStatus::Verified->value,
            'remarks' => 'License validated.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('doctor_profiles', [
            'id' => $profile->id,
            'verification_status' => DoctorVerificationStatus::Verified->value,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => AuditAction::DoctorVerificationApproved->value,
        ]);
    }
}
