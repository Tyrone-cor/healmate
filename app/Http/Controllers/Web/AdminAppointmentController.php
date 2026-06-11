<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminAppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('admin/appointments', [
            'appointments' => Appointment::query()
                ->with(['patient', 'doctor', 'clinic'])
                ->when($request->string('status')->isNotEmpty(), fn ($query) => $query->where('status', $request->string('status')))
                ->latest()
                ->get(),
            'filters' => [
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }
}
