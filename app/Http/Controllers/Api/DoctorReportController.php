<?php

namespace App\Http\Controllers\Api;

use App\Actions\Reports\CalculateMedicationAdherenceAction;
use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class DoctorReportController extends Controller
{
    public function adherence(Prescription $prescription, CalculateMedicationAdherenceAction $calculateMedicationAdherence): JsonResponse
    {
        Gate::authorize('view', $prescription);

        return response()->json([
            'data' => $calculateMedicationAdherence->handle($prescription),
        ]);
    }
}
