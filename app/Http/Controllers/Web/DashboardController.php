<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\MedicineIntakeLog;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\User;
use BackedEnum;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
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
        $calendarAppointments = Appointment::query()
            ->with(['patient', 'doctor', 'clinic'])
            ->whereBetween('requested_date', [today()->startOfMonth(), today()->endOfMonth()])
            ->orderBy('requested_date')
            ->orderBy('requested_time')
            ->limit(80)
            ->get();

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
            'appointmentStatusBreakdown' => $this->statusBreakdown(Appointment::class),
            'userRoleBreakdown' => $this->statusBreakdown(User::class, 'role'),
            'appointmentTrend' => $this->appointmentTrend(),
            'calendarEvents' => $calendarAppointments->map(fn (Appointment $appointment): array => [
                'id' => $appointment->id,
                'date' => $appointment->requested_date->toDateString(),
                'time' => $this->formatTimeValue($appointment->requested_time),
                'title' => $appointment->patient->name.' with '.$appointment->doctor->name,
                'subtitle' => $appointment->clinic?->name ?? 'No clinic assigned',
                'status' => $this->enumValue($appointment->status),
            ]),
        ]);
    }

    public function doctor(Request $request): Response
    {
        $doctor = $request->user();
        $calendarAppointments = Appointment::query()
            ->with(['patient', 'clinic'])
            ->where('doctor_id', $doctor->id)
            ->whereBetween('requested_date', [today()->startOfMonth(), today()->endOfMonth()])
            ->orderBy('requested_date')
            ->orderBy('requested_time')
            ->limit(80)
            ->get();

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
            'appointmentStatusBreakdown' => $this->statusBreakdown(Appointment::class, 'status', fn ($query) => $query->where('doctor_id', $doctor->id)),
            'appointmentTrend' => $this->appointmentTrend(fn ($query) => $query->where('doctor_id', $doctor->id)),
            'adherenceBreakdown' => MedicineSchedule::query()
                ->selectRaw('medicine_schedules.status, count(*) as total')
                ->whereHas('prescriptionItem.prescription', fn ($query) => $query->where('doctor_id', $doctor->id))
                ->groupBy('medicine_schedules.status')
                ->orderBy('medicine_schedules.status')
                ->get()
                ->map(fn (MedicineSchedule $schedule): array => [
                    'name' => str($this->enumValue($schedule->status))->replace('_', ' ')->title()->toString(),
                    'status' => $this->enumValue($schedule->status),
                    'total' => (int) $schedule->total,
                ]),
            'calendarEvents' => $calendarAppointments->map(fn (Appointment $appointment): array => [
                'id' => $appointment->id,
                'date' => ($appointment->scheduled_date ?? $appointment->requested_date)->toDateString(),
                'time' => $this->formatTimeValue($appointment->scheduled_time ?? $appointment->requested_time),
                'title' => $appointment->patient->name,
                'subtitle' => $appointment->clinic?->name ?? 'Consultation',
                'status' => $this->enumValue($appointment->status),
            ]),
        ]);
    }

    public function patient(Request $request): Response
    {
        $patient = $request->user();
        $calendarSchedules = MedicineSchedule::query()
            ->where('patient_id', $patient->id)
            ->whereBetween('scheduled_date', [today()->startOfMonth(), today()->endOfMonth()])
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->limit(120)
            ->get();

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
            'medicineStatusBreakdown' => $this->statusBreakdown(MedicineSchedule::class, 'status', fn ($query) => $query->where('patient_id', $patient->id)),
            'medicineTrend' => $this->medicineTrend($patient->id),
            'appointmentTrend' => $this->appointmentTrend(fn ($query) => $query->where('patient_id', $patient->id)),
            'calendarEvents' => $calendarSchedules->map(fn (MedicineSchedule $schedule): array => [
                'id' => $schedule->id,
                'date' => $schedule->scheduled_date->toDateString(),
                'time' => $this->formatTimeValue($schedule->scheduled_time),
                'title' => $schedule->medicine_name_snapshot,
                'subtitle' => $schedule->dosage_snapshot,
                'status' => $this->enumValue($schedule->status),
            ]),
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
            'appointmentStatusBreakdown' => $this->statusBreakdown(Appointment::class, 'status', fn ($query) => $query->whereIn('clinic_id', $clinicIds)),
            'calendarEvents' => Appointment::query()
                ->with(['patient', 'doctor', 'clinic'])
                ->whereIn('clinic_id', $clinicIds)
                ->whereBetween('requested_date', [today()->startOfMonth(), today()->endOfMonth()])
                ->orderBy('requested_date')
                ->orderBy('requested_time')
                ->limit(80)
                ->get()
                ->map(fn (Appointment $appointment): array => [
                    'id' => $appointment->id,
                    'date' => ($appointment->scheduled_date ?? $appointment->requested_date)->toDateString(),
                    'time' => $this->formatTimeValue($appointment->scheduled_time ?? $appointment->requested_time),
                    'title' => $appointment->patient->name.' with '.$appointment->doctor->name,
                    'subtitle' => $appointment->clinic?->name,
                    'status' => $this->enumValue($appointment->status),
                ]),
        ]);
    }

    /**
     * @param  class-string  $model
     * @param  callable(Builder): void|null  $scope
     * @return array<int, array{name: string, status: string, total: int}>
     */
    private function statusBreakdown(string $model, string $column = 'status', ?callable $scope = null): array
    {
        $query = $model::query()->selectRaw($column.', count(*) as total');

        if ($scope) {
            $scope($query);
        }

        return $query
            ->groupBy($column)
            ->orderBy($column)
            ->get()
            ->map(fn ($row): array => [
                'name' => str($this->enumValue($row->{$column}))->replace('_', ' ')->title()->toString(),
                'status' => $this->enumValue($row->{$column}),
                'total' => (int) $row->total,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  callable(Builder): void|null  $scope
     * @return array<int, array{name: string, total: int}>
     */
    private function appointmentTrend(?callable $scope = null): array
    {
        $startDate = today()->subDays(6);
        $endDate = today();
        $query = Appointment::query()
            ->whereBetween('requested_date', [$startDate, $endDate])
            ->get(['requested_date']);

        if ($scope) {
            $query = tap(Appointment::query(), $scope)
                ->whereBetween('requested_date', [$startDate, $endDate])
                ->get(['requested_date']);
        }

        return collect(CarbonPeriod::create($startDate, $endDate))
            ->map(fn ($date): array => [
                'name' => $date->format('M j'),
                'total' => $query->filter(fn (Appointment $appointment): bool => $appointment->requested_date->isSameDay($date))->count(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{name: string, total: int}>
     */
    private function medicineTrend(int $patientId): array
    {
        $startDate = today();
        $endDate = today()->addDays(6);
        $schedules = MedicineSchedule::query()
            ->where('patient_id', $patientId)
            ->whereBetween('scheduled_date', [$startDate, $endDate])
            ->get(['scheduled_date']);

        return collect(CarbonPeriod::create($startDate, $endDate))
            ->map(fn ($date): array => [
                'name' => $date->format('M j'),
                'total' => $schedules->filter(fn (MedicineSchedule $schedule): bool => $schedule->scheduled_date->isSameDay($date))->count(),
            ])
            ->values()
            ->all();
    }

    private function enumValue(mixed $value): string
    {
        return $value instanceof BackedEnum ? (string) $value->value : (string) $value;
    }

    private function formatTimeValue(?string $time): ?string
    {
        return $time ? str($time)->substr(0, 5)->toString() : null;
    }
}
