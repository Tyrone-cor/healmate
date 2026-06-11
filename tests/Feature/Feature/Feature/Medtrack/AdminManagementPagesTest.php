<?php

namespace Tests\Feature\Feature\Feature\Medtrack;

use App\Enums\AuditAction;
use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminManagementPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_management_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $patient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        DoctorProfile::factory()->for($doctor)->verified()->create([
            'specialty' => 'Cardiology',
        ]);
        $clinic = Clinic::factory()->create([
            'created_by_doctor_id' => $doctor->id,
        ]);
        $clinic->doctors()->attach($doctor->id, ['role' => 'owner']);
        Appointment::factory()
            ->for($patient, 'patient')
            ->for($doctor, 'doctor')
            ->for($clinic, 'clinic')
            ->create();
        AuditLog::factory()->for($admin, 'actor')->create([
            'action' => AuditAction::ClinicUpdated,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/users')
                ->has('users', 3));

        $this->actingAs($admin)
            ->get(route('admin.clinics.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/clinics')
                ->has('clinics', 1));

        $this->actingAs($admin)
            ->get(route('admin.appointments.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/appointments')
                ->has('appointments', 1));

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/audit-logs')
                ->has('auditLogs', 1));

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/reports')
                ->has('metrics'));
    }

    public function test_admin_can_update_user_role_and_disable_account(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->patient()->create([
            'email' => 'patient@example.com',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.update', $user), [
                'name' => 'Clinic Staff',
                'email' => 'staff@example.com',
                'role' => UserRole::ClinicStaff->value,
            ])
            ->assertRedirect();

        $this->assertSame('Clinic Staff', $user->refresh()->name);
        $this->assertTrue($user->hasRole(UserRole::ClinicStaff));

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $user), [
                'is_active' => false,
                'disabled_reason' => 'Duplicate account.',
            ])
            ->assertRedirect();

        $user->refresh();

        $this->assertFalse($user->is_active);
        $this->assertSame('Duplicate account.', $user->disabled_reason);
        $this->assertDatabaseHas('audit_logs', [
            'action' => AuditAction::AccountDisabled->value,
            'auditable_id' => $user->id,
        ]);
    }
}
