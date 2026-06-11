<?php

namespace App\Http\Controllers\Web;

use App\Actions\Appointments\CancelAppointmentAction;
use App\Actions\Appointments\CreateAppointmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentCancellationRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('patient/appointments', [
            'appointments' => Appointment::query()
                ->with(['doctor.doctorProfile', 'clinic'])
                ->where('patient_id', $request->user()->id)
                ->latest()
                ->get(),
            'doctors' => DoctorProfile::query()
                ->with('user')
                ->where('verification_status', 'verified')
                ->orderBy('specialty')
                ->get(),
            'clinics' => Clinic::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreAppointmentRequest $request, CreateAppointmentAction $createAppointment): RedirectResponse
    {
        Gate::authorize('create', Appointment::class);

        $createAppointment->handle($request->user(), $request->validated());

        return back()->with('status', 'Appointment request submitted.');
    }

    public function cancel(
        AppointmentCancellationRequest $request,
        Appointment $appointment,
        CancelAppointmentAction $cancelAppointment,
    ): RedirectResponse {
        Gate::authorize('cancel', $appointment);

        $cancelAppointment->handle($appointment, $request->user(), $request->validated());

        return back()->with('status', 'Appointment cancelled.');
    }
}
