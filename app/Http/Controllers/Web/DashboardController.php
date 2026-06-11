<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\MedicineIntakeLog;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        return redirect($request->user()->dashboardPath());
    }

    public function admin(): Response
    {
        return Inertia::render('admin/dashboard', [
            'stats' => [
                'total_users' => User::count(),
                'total_patients' => User::where('role', 'patient')->count(),
                'total_doctors' => User::where('role', 'doctor')->count(),
                'pending_doctor_verifications' => DoctorProfile::where('verification_status', 'pending')->count(),
                'total_appointments' => Appointment::count(),
                'appointments_today' => Appointment::whereDate('requested_date', today())->count(),
                'active_prescriptions' => Prescription::where('status', 'active')->count(),
            ],
            'pendingDoctors' => DoctorProfile::query()
                ->with('user')
                ->where('verification_status', 'pending')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }

    public function doctor(Request $request): Response
    {
        $doctor = $request->user();

        return Inertia::render('doctor/dashboard', [
            'todayAppointments' => Appointment::query()
                ->with(['patient', 'clinic'])
                ->where('doctor_id', $doctor->id)
                ->whereDate('scheduled_date', today())
                ->latest()
                ->get(),
            'pendingAppointments' => Appointment::query()
                ->with(['patient', 'clinic'])
                ->where('doctor_id', $doctor->id)
                ->where('status', 'pending')
                ->latest()
                ->limit(10)
                ->get(),
            'recentLogs' => MedicineIntakeLog::query()
                ->with('medicineSchedule.prescriptionItem.prescription.patient')
                ->whereHas('medicineSchedule.prescriptionItem.prescription', fn ($query) => $query->where('doctor_id', $doctor->id))
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function patient(Request $request): Response
    {
        $patient = $request->user();

        return Inertia::render('patient/dashboard', [
            'upcomingAppointments' => Appointment::query()
                ->with(['doctor.doctorProfile', 'clinic'])
                ->where('patient_id', $patient->id)
                ->whereIn('status', ['pending', 'approved', 'rescheduled'])
                ->orderBy('requested_date')
                ->limit(5)
                ->get(),
            'todaySchedules' => MedicineSchedule::query()
                ->where('patient_id', $patient->id)
                ->whereDate('scheduled_date', today())
                ->orderBy('scheduled_time')
                ->get(),
            'recentPrescriptions' => Prescription::query()
                ->with('doctor')
                ->where('patient_id', $patient->id)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function clinic(Request $request): Response
    {
        $clinicIds = $request->user()->clinics()->pluck('clinics.id');

        return Inertia::render('clinic/dashboard', [
            'appointments' => Appointment::query()
                ->with(['patient', 'doctor', 'clinic'])
                ->whereIn('clinic_id', $clinicIds)
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }
}
