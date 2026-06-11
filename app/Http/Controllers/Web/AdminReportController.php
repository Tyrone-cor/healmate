<?php

namespace App\Http\Controllers\Web;

use App\Enums\MedicineScheduleStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AdminReportController extends Controller
{
    public function index(): Response
    {
        $totalSchedules = MedicineSchedule::count();
        $takenSchedules = MedicineSchedule::where('status', MedicineScheduleStatus::Taken)->count();

        return Inertia::render('admin/reports', [
            'metrics' => [
                'users' => User::count(),
                'appointments' => Appointment::count(),
                'completed_appointments' => Appointment::where('status', 'completed')->count(),
                'active_prescriptions' => Prescription::where('status', 'active')->count(),
                'medicine_schedules' => $totalSchedules,
                'reported_taken' => $takenSchedules,
                'reported_adherence' => $totalSchedules === 0 ? 0 : round(($takenSchedules / $totalSchedules) * 100, 2),
            ],
            'appointmentsByStatus' => Appointment::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->orderBy('status')
                ->get(),
            'medicineByStatus' => MedicineSchedule::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->orderBy('status')
                ->get(),
        ]);
    }
}
