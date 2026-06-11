<?php

namespace App\Http\Controllers\Web;

use App\Actions\Appointments\ApproveAppointmentAction;
use App\Actions\Appointments\CompleteAppointmentAction;
use App\Actions\Appointments\RejectAppointmentAction;
use App\Actions\Appointments\RescheduleAppointmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentApprovalRequest;
use App\Http\Requests\AppointmentRejectionRequest;
use App\Http\Requests\AppointmentRescheduleRequest;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DoctorAppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('doctor/appointments', [
            'appointments' => Appointment::query()
                ->with(['patient.patientProfile', 'clinic', 'prescriptions.items'])
                ->where('doctor_id', $request->user()->id)
                ->latest()
                ->get(),
        ]);
    }

    public function approve(
        AppointmentApprovalRequest $request,
        Appointment $appointment,
        ApproveAppointmentAction $approveAppointment,
    ): RedirectResponse {
        Gate::authorize('update', $appointment);

        $approveAppointment->handle($appointment, $request->user(), $request->validated());

        return back()->with('status', 'Appointment approved.');
    }

    public function reject(
        AppointmentRejectionRequest $request,
        Appointment $appointment,
        RejectAppointmentAction $rejectAppointment,
    ): RedirectResponse {
        Gate::authorize('update', $appointment);

        $rejectAppointment->handle($appointment, $request->user(), $request->validated());

        return back()->with('status', 'Appointment rejected.');
    }

    public function reschedule(
        AppointmentRescheduleRequest $request,
        Appointment $appointment,
        RescheduleAppointmentAction $rescheduleAppointment,
    ): RedirectResponse {
        Gate::authorize('update', $appointment);

        $rescheduleAppointment->handle($appointment, $request->user(), $request->validated());

        return back()->with('status', 'Appointment rescheduled.');
    }

    public function complete(
        AppointmentApprovalRequest $request,
        Appointment $appointment,
        CompleteAppointmentAction $completeAppointment,
    ): RedirectResponse {
        Gate::authorize('update', $appointment);

        $completeAppointment->handle($appointment, $request->user(), $request->validated());

        return back()->with('status', 'Appointment completed.');
    }
}
