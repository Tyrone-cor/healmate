<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineLogResource;
use App\Models\MedicineIntakeLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class MedicineLogController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return MedicineLogResource::collection(
            MedicineIntakeLog::query()
                ->with('medicineSchedule')
                ->where('patient_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    public function patient(User $patient): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', MedicineIntakeLog::class);

        return MedicineLogResource::collection(
            MedicineIntakeLog::query()
                ->with('medicineSchedule.prescriptionItem.prescription')
                ->where('patient_id', $patient->id)
                ->whereHas('medicineSchedule.prescriptionItem.prescription', fn ($query) => $query->where('doctor_id', request()->user()->id))
                ->latest()
                ->get()
        );
    }
}
