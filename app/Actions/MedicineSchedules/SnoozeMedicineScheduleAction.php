<?php

namespace App\Actions\MedicineSchedules;

use App\Enums\MedicineScheduleStatus;
use App\Models\MedicineSchedule;
use App\Models\User;

class SnoozeMedicineScheduleAction
{
    public function __construct(private readonly UpdateMedicineScheduleStatusAction $updateMedicineScheduleStatus) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(MedicineSchedule $schedule, User $actor, array $data = []): MedicineSchedule
    {
        return $this->updateMedicineScheduleStatus->handle($schedule, $actor, MedicineScheduleStatus::Snoozed, $data);
    }
}
