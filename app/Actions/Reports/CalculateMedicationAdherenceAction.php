<?php

namespace App\Actions\Reports;

use App\Enums\MedicineScheduleStatus;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use Illuminate\Support\Collection;

class CalculateMedicationAdherenceAction
{
    /**
     * @return array{
     *     total_scheduled: int,
     *     total_taken: int,
     *     total_missed: int,
     *     total_skipped: int,
     *     adherence_percentage: float,
     *     most_missed_time: string|null,
     *     recent_missed_doses: Collection<int, MedicineSchedule>,
     *     timeline: Collection<int, array<string, mixed>>,
     *     note: string
     * }
     */
    public function handle(Prescription $prescription): array
    {
        $schedules = MedicineSchedule::query()
            ->whereHas('prescriptionItem', fn ($query) => $query->where('prescription_id', $prescription->id))
            ->with('logs')
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->get();

        $totalScheduled = $schedules->count();
        $totalTaken = $schedules->where('status', MedicineScheduleStatus::Taken)->count();
        $totalMissed = $schedules->where('status', MedicineScheduleStatus::Missed)->count();
        $totalSkipped = $schedules->where('status', MedicineScheduleStatus::Skipped)->count();

        $mostMissedTime = $schedules
            ->where('status', MedicineScheduleStatus::Missed)
            ->groupBy('scheduled_time')
            ->sortByDesc(fn (Collection $group) => $group->count())
            ->keys()
            ->first();

        return [
            'total_scheduled' => $totalScheduled,
            'total_taken' => $totalTaken,
            'total_missed' => $totalMissed,
            'total_skipped' => $totalSkipped,
            'adherence_percentage' => $totalScheduled === 0 ? 0.0 : round(($totalTaken / $totalScheduled) * 100, 2),
            'most_missed_time' => $mostMissedTime,
            'recent_missed_doses' => $schedules->where('status', MedicineScheduleStatus::Missed)->take(-5)->values(),
            'timeline' => $schedules->map(fn (MedicineSchedule $schedule): array => [
                'scheduled_date' => $schedule->scheduled_date?->toDateString(),
                'scheduled_time' => $schedule->scheduled_time,
                'medicine' => $schedule->medicine_name_snapshot,
                'status' => $schedule->status->value,
                'last_reported_at' => $schedule->logs->last()?->actual_action_time?->toISOString(),
            ])->values(),
            'note' => 'Medication logs are patient-reported adherence records and are not absolute proof that medicine was taken.',
        ];
    }
}
