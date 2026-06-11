<?php

namespace App\Http\Controllers\Web;

use App\Actions\MedicineSchedules\MarkMedicineAsMissedAction;
use App\Actions\MedicineSchedules\MarkMedicineAsTakenAction;
use App\Actions\MedicineSchedules\SkipMedicineScheduleAction;
use App\Actions\MedicineSchedules\SnoozeMedicineScheduleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMedicineScheduleStatusRequest;
use App\Models\MedicineSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MedicineScheduleController extends Controller
{
    public function today(Request $request): Response
    {
        return Inertia::render('patient/today-medicines', [
            'schedules' => MedicineSchedule::query()
                ->with('prescriptionItem.prescription.doctor')
                ->where('patient_id', $request->user()->id)
                ->whereDate('scheduled_date', today())
                ->orderBy('scheduled_time')
                ->get(),
        ]);
    }

    public function taken(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $medicineSchedule,
        MarkMedicineAsTakenAction $markMedicineAsTaken,
    ): RedirectResponse {
        Gate::authorize('update', $medicineSchedule);

        $markMedicineAsTaken->handle($medicineSchedule, $request->user(), $request->validated());

        return back()->with('status', 'Medicine marked as taken.');
    }

    public function missed(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $medicineSchedule,
        MarkMedicineAsMissedAction $markMedicineAsMissed,
    ): RedirectResponse {
        Gate::authorize('update', $medicineSchedule);

        $markMedicineAsMissed->handle($medicineSchedule, $request->user(), $request->validated());

        return back()->with('status', 'Medicine marked as missed.');
    }

    public function skip(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $medicineSchedule,
        SkipMedicineScheduleAction $skipMedicineSchedule,
    ): RedirectResponse {
        Gate::authorize('update', $medicineSchedule);

        $skipMedicineSchedule->handle($medicineSchedule, $request->user(), $request->validated());

        return back()->with('status', 'Medicine skipped.');
    }

    public function snooze(
        UpdateMedicineScheduleStatusRequest $request,
        MedicineSchedule $medicineSchedule,
        SnoozeMedicineScheduleAction $snoozeMedicineSchedule,
    ): RedirectResponse {
        Gate::authorize('update', $medicineSchedule);

        $snoozeMedicineSchedule->handle($medicineSchedule, $request->user(), $request->validated());

        return back()->with('status', 'Medicine snoozed.');
    }
}
