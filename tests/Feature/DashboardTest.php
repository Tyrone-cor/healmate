<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use App\Models\MedicineSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertRedirect('/patient/dashboard');

        $this->followingRedirects()
            ->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_role_dashboards_include_analytics_and_calendar_props(): void
    {
        $admin = User::factory()->admin()->create();
        $patient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        $clinicStaff = User::factory()->clinicStaff()->create();
        DoctorProfile::factory()->for($doctor)->verified()->create();
        $clinic = Clinic::factory()->create([
            'created_by_doctor_id' => $doctor->id,
        ]);
        $clinic->doctors()->attach($clinicStaff->id, ['role' => 'staff']);

        Appointment::factory()
            ->for($patient, 'patient')
            ->for($doctor, 'doctor')
            ->for($clinic, 'clinic')
            ->create([
                'requested_date' => today()->toDateString(),
                'requested_time' => '09:00',
            ]);

        MedicineSchedule::factory()
            ->for($patient, 'patient')
            ->create([
                'scheduled_date' => today()->toDateString(),
                'scheduled_time' => '08:00',
            ]);

        $this->actingAs($patient)
            ->get(route('patient.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('patient/dashboard')
                ->has('medicineStatusBreakdown')
                ->has('medicineTrend', 7)
                ->has('appointmentTrend', 7)
                ->has('calendarEvents'));

        $this->actingAs($doctor)
            ->get(route('doctor.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('doctor/dashboard')
                ->has('appointmentStatusBreakdown')
                ->has('appointmentTrend', 7)
                ->has('adherenceBreakdown')
                ->has('calendarEvents'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/dashboard')
                ->has('appointmentStatusBreakdown')
                ->has('userRoleBreakdown')
                ->has('appointmentTrend', 7)
                ->has('calendarEvents'));

        $this->actingAs($clinicStaff)
            ->get(route('clinic.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('clinic/dashboard')
                ->has('appointmentStatusBreakdown')
                ->has('calendarEvents'));
    }
}
