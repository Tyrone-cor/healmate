<?php

namespace App\Http\Controllers\Api;

use App\Actions\Appointments\CancelAppointmentAction;
use App\Actions\Appointments\CreateAppointmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentCancellationRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return AppointmentResource::collection(
            Appointment::query()
                ->with(['doctor.doctorProfile', 'patient', 'clinic'])
                ->where('patient_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    public function store(StoreAppointmentRequest $request, CreateAppointmentAction $createAppointment): AppointmentResource
    {
        Gate::authorize('create', Appointment::class);

        return AppointmentResource::make(
            $createAppointment->handle($request->user(), $request->validated())
        );
    }

    public function show(Appointment $appointment): AppointmentResource
    {
        Gate::authorize('view', $appointment);

        return AppointmentResource::make($appointment->load(['doctor.doctorProfile', 'patient', 'clinic']));
    }

    public function cancel(
        AppointmentCancellationRequest $request,
        Appointment $appointment,
        CancelAppointmentAction $cancelAppointment,
    ): JsonResponse {
        Gate::authorize('cancel', $appointment);

        $cancelAppointment->handle($appointment, $request->user(), $request->validated());

        return response()->json(['message' => 'Appointment cancelled.']);
    }
}
