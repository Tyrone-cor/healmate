<?php

namespace App\Http\Controllers\Api;

use App\Actions\Prescriptions\CreatePrescriptionAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Resources\PrescriptionResource;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class PrescriptionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return PrescriptionResource::collection(
            Prescription::query()
                ->with(['doctor', 'items.schedules'])
                ->where('patient_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    public function show(Prescription $prescription): PrescriptionResource
    {
        Gate::authorize('view', $prescription);

        return PrescriptionResource::make($prescription->load(['appointment', 'doctor', 'patient', 'items.schedules.logs']));
    }

    public function store(
        StorePrescriptionRequest $request,
        Appointment $appointment,
        CreatePrescriptionAction $createPrescription,
    ): PrescriptionResource {
        Gate::authorize('create', Prescription::class);

        return PrescriptionResource::make(
            $createPrescription->handle($request->user(), $appointment, $request->validated())
        );
    }
}
