<?php

namespace App\Http\Controllers\Api;

use App\Actions\Appointments\ApproveAppointmentAction;
use App\Actions\Appointments\CompleteAppointmentAction;
use App\Actions\Appointments\RejectAppointmentAction;
use App\Actions\Appointments\RescheduleAppointmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentApprovalRequest;
use App\Http\Requests\AppointmentRejectionRequest;
use App\Http\Requests\AppointmentRescheduleRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class DoctorAppointmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return AppointmentResource::collection(
            Appointment::query()
                ->with(['patient.patientProfile', 'clinic'])
                ->where('doctor_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    public function approve(
        AppointmentApprovalRequest $request,
        Appointment $appointment,
        ApproveAppointmentAction $approveAppointment,
    ): AppointmentResource {
        Gate::authorize('update', $appointment);

        return AppointmentResource::make($approveAppointment->handle($appointment, $request->user(), $request->validated()));
    }

    public function reject(
        AppointmentRejectionRequest $request,
        Appointment $appointment,
        RejectAppointmentAction $rejectAppointment,
    ): AppointmentResource {
        Gate::authorize('update', $appointment);

        return AppointmentResource::make($rejectAppointment->handle($appointment, $request->user(), $request->validated()));
    }

    public function reschedule(
        AppointmentRescheduleRequest $request,
        Appointment $appointment,
        RescheduleAppointmentAction $rescheduleAppointment,
    ): AppointmentResource {
        Gate::authorize('update', $appointment);

        return AppointmentResource::make($rescheduleAppointment->handle($appointment, $request->user(), $request->validated()));
    }

    public function complete(
        AppointmentApprovalRequest $request,
        Appointment $appointment,
        CompleteAppointmentAction $completeAppointment,
    ): AppointmentResource {
        Gate::authorize('update', $appointment);

        return AppointmentResource::make($completeAppointment->handle($appointment, $request->user(), $request->validated()));
    }
}
