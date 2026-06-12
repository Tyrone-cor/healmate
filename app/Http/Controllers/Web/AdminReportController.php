<?php

namespace App\Http\Controllers\Web;

use App\Enums\MedicineScheduleStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\User;
use Carbon\CarbonPeriod;
use Inertia\Inertia;
use Inertia\Response;

class AdminReportController extends Controller
{
    public function index(): Response
    {
        $totalSchedules = MedicineSchedule::count();
        $takenSchedules = MedicineSchedule::where('status', MedicineScheduleStatus::Taken)->count();
        $trendStart = today()->subDays(13);
        $trendEnd = today();
        $appointments = Appointment::query()
            ->whereBetween('requested_date', [$trendStart, $trendEnd])
            ->get(['requested_date']);
        $medicineSchedules = MedicineSchedule::query()
            ->whereBetween('scheduled_date', [$trendStart, $trendEnd])
            ->get(['scheduled_date']);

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
            'appointmentTrend' => collect(CarbonPeriod::create($trendStart, $trendEnd))
                ->map(fn ($date): array => [
                    'name' => $date->format('M j'),
                    'total' => $appointments->filter(fn (Appointment $appointment): bool => $appointment->requested_date->isSameDay($date))->count(),
                ])
                ->values()
                ->all(),
            'medicineTrend' => collect(CarbonPeriod::create($trendStart, $trendEnd))
                ->map(fn ($date): array => [
                    'name' => $date->format('M j'),
                    'total' => $medicineSchedules->filter(fn (MedicineSchedule $schedule): bool => $schedule->scheduled_date->isSameDay($date))->count(),
                ])
                ->values()
                ->all(),
        ]);
    }
}
