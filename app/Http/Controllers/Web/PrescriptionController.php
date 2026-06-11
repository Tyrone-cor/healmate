<?php

namespace App\Http\Controllers\Web;

use App\Actions\Prescriptions\CreatePrescriptionAction;
use App\Actions\Reports\CalculateMedicationAdherenceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrescriptionRequest;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PrescriptionController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Prescription::query()->with(['doctor', 'patient', 'items']);

        if ($request->user()->role->value === 'patient') {
            $query->where('patient_id', $request->user()->id);
        } elseif ($request->user()->role->value === 'doctor') {
            $query->where('doctor_id', $request->user()->id);
        }

        return Inertia::render($request->user()->role->value === 'doctor' ? 'doctor/prescriptions' : 'patient/prescriptions', [
            'prescriptions' => $query->latest()->get(),
        ]);
    }

    public function store(
        StorePrescriptionRequest $request,
        Appointment $appointment,
        CreatePrescriptionAction $createPrescription,
    ): RedirectResponse {
        Gate::authorize('create', Prescription::class);

        $createPrescription->handle($request->user(), $appointment, $request->validated());

        return back()->with('status', 'Prescription created and medicine schedules generated.');
    }

    public function show(
        Prescription $prescription,
        CalculateMedicationAdherenceAction $calculateMedicationAdherence,
    ): Response {
        Gate::authorize('view', $prescription);

        return Inertia::render('patient/prescription-detail', [
            'prescription' => $prescription->load(['doctor', 'patient', 'items.schedules.logs']),
            'adherence' => $calculateMedicationAdherence->handle($prescription),
        ]);
    }
}
