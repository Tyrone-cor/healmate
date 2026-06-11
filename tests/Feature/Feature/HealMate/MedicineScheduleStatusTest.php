<?php

namespace Tests\Feature\Feature\HealMate;

use App\Enums\MedicineScheduleStatus;
use App\Models\MedicineSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicineScheduleStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_mark_medicine_as_taken(): void
    {
        $patient = User::factory()->patient()->create();
        $schedule = MedicineSchedule::factory()->create([
            'patient_id' => $patient->id,
            'status' => MedicineScheduleStatus::Pending,
        ]);

        $this->actingAs($patient)->post(route('patient.medicine-schedules.taken', $schedule), [
            'patient_note' => 'Taken after breakfast.',
        ])->assertRedirect();

        $this->assertSame(MedicineScheduleStatus::Taken, $schedule->refresh()->status);
        $this->assertDatabaseHas('medicine_intake_logs', [
            'medicine_schedule_id' => $schedule->id,
            'patient_id' => $patient->id,
            'status' => MedicineScheduleStatus::Taken->value,
        ]);
    }
}
