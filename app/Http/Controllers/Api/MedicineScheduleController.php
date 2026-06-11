<?php

namespace App\Http\Controllers\Api;

use App\Actions\MedicineSchedules\MarkMedicineAsMissedAction;
use App\Actions\MedicineSchedules\MarkMedicineAsTakenAction;
use App\Actions\MedicineSchedules\SkipMedicineScheduleAction;
use App\Actions\MedicineSchedules\SnoozeMedicineScheduleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMedicineScheduleStatusRequest;
use App\Http\Resources\MedicineScheduleResource;
use App\Models\MedicineSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class MedicineScheduleController extends Controller
{
    public function today(Request $request): AnonymousResourceCollection
    {
        return MedicineScheduleResource::collection(
            MedicineSchedule::query()
                ->with('logs')
                ->where('patient_id', $request->user()->id)
                ->whereDate('scheduled_date', today())
                ->orderBy('scheduled_time')
                ->get()
        );
    }

    public function upcoming(Request $request): AnonymousResourceCollection
    {
        return MedicineScheduleResource::collection(
            MedicineSchedule::query()
                ->where('patient_id', $request->user()->id)
                ->whereDate('scheduled_date', '>=', today())
                ->where('status', 'pending')
                ->orderBy('scheduled_date')
                ->orderBy('scheduled_time')
                ->limit(50)
                ->get()
        );
    }

    public function taken(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $schedule,
        MarkMedicineAsTakenAction $markMedicineAsTaken,
    ): MedicineScheduleResource {
        Gate::authorize('update', $schedule);

        return MedicineScheduleResource::make($markMedicineAsTaken->handle($schedule, $request->user(), $request->validated()));
    }

    public function missed(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $schedule,
        MarkMedicineAsMissedAction $markMedicineAsMissed,
    ): MedicineScheduleResource {
        Gate::authorize('update', $schedule);

        return MedicineScheduleResource::make($markMedicineAsMissed->handle($schedule, $request->user(), $request->validated()));
    }

    public function skip(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $schedule,
        SkipMedicineScheduleAction $skipMedicineSchedule,
    ): MedicineScheduleResource {
        Gate::authorize('update', $schedule);

        return MedicineScheduleResource::make($skipMedicineSchedule->handle($schedule, $request->user(), $request->validated()));
    }

    public function snooze(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $schedule,
        SnoozeMedicineScheduleAction $snoozeMedicineSchedule,
    ): MedicineScheduleResource {
        Gate::authorize('update', $schedule);

        return MedicineScheduleResource::make($snoozeMedicineSchedule->handle($schedule, $request->user(), $request->validated()));
    }
}
