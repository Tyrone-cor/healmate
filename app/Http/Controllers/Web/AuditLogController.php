<?php

namespace App\Http\Controllers\Web;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\MedicineSchedule;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class AuditLogController extends Controller
{
    public function doctor(Request $request): Response
    {
        $doctor = $request->user();
        $context = $this->doctorContext($doctor);
        $logs = $this->filteredLogs($request, $this->doctorQuery($doctor, $context))
            ->limit(300)
            ->get();

        $entries = $this->transformAndFilter($logs, $request, $doctor);
        $patientEntries = $entries->filter(fn (array $entry): bool => $entry['patient'] !== null);
        $ownEntries = $entries->filter(fn (array $entry): bool => ($entry['actor']['id'] ?? null) === $doctor->id);

        return Inertia::render('doctor/audit-logs', [
            'patientGroups' => $patientEntries
                ->groupBy(fn (array $entry): string => (string) $entry['patient']['id'])
                ->map(fn (Collection $group): array => [
                    'patient' => $group->first()['patient'],
                    'logs' => $group->values(),
                ])
                ->values(),
            'ownLogs' => $ownEntries->values(),
            'filters' => $this->filters($request),
            'filterOptions' => $this->filterOptions(),
        ]);
    }

    public function patient(Request $request): Response
    {
        $patient = $request->user();
        $context = $this->patientContext($patient);
        $logs = $this->filteredLogs($request, $this->patientQuery($patient, $context))
            ->limit(300)
            ->get();

        return Inertia::render('patient/audit-logs', [
            'auditLogs' => $this->transformAndFilter($logs, $request, $patient)->values(),
            'filters' => $this->filters($request),
            'filterOptions' => $this->filterOptions(),
        ]);
    }

    /**
     * @param  array{appointment_ids: Collection<int, int>, prescription_ids: Collection<int, int>, schedule_ids: Collection<int, int>, patient_ids: Collection<int, int>}  $context
     */
    private function doctorQuery(User $doctor, array $context): Builder
    {
        return AuditLog::query()
            ->with(['actor', 'subject', 'auditable'])
            ->latest()
            ->where(function (Builder $query) use ($doctor, $context): void {
                $query
                    ->where('actor_id', $doctor->id)
                    ->orWhere(fn (Builder $query) => $this->whereAuditableIn($query, new Appointment, $context['appointment_ids']))
                    ->orWhere(fn (Builder $query) => $this->whereAuditableIn($query, new Prescription, $context['prescription_ids']))
                    ->orWhere(fn (Builder $query) => $this->whereAuditableIn($query, new MedicineSchedule, $context['schedule_ids']))
                    ->orWhere(function (Builder $query) use ($context): void {
                        $query
                            ->where('subject_type', (new User)->getMorphClass())
                            ->whereIn('subject_id', $context['patient_ids']);
                    });
            });
    }

    /**
     * @param  array{appointment_ids: Collection<int, int>, prescription_ids: Collection<int, int>, schedule_ids: Collection<int, int>}  $context
     */
    private function patientQuery(User $patient, array $context): Builder
    {
        return AuditLog::query()
            ->with(['actor', 'subject', 'auditable'])
            ->latest()
            ->where(function (Builder $query) use ($patient, $context): void {
                $query
                    ->where('actor_id', $patient->id)
                    ->orWhere(function (Builder $query) use ($patient): void {
                        $query
                            ->where('subject_type', (new User)->getMorphClass())
                            ->where('subject_id', $patient->id);
                    })
                    ->orWhere(fn (Builder $query) => $this->whereAuditableIn($query, new Appointment, $context['appointment_ids']))
                    ->orWhere(fn (Builder $query) => $this->whereAuditableIn($query, new Prescription, $context['prescription_ids']))
                    ->orWhere(fn (Builder $query) => $this->whereAuditableIn($query, new MedicineSchedule, $context['schedule_ids']));
            });
    }

    private function filteredLogs(Request $request, Builder $query): Builder
    {
        return $query
            ->when($request->filled('action'), fn (Builder $query) => $query->where('action', $request->string('action')->toString()))
            ->when($request->filled('date_from'), fn (Builder $query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn (Builder $query) => $query->whereDate('created_at', '<=', $request->date('date_to')));
    }

    /**
     * @return array{appointment_ids: Collection<int, int>, prescription_ids: Collection<int, int>, schedule_ids: Collection<int, int>, patient_ids: Collection<int, int>}
     */
    private function doctorContext(User $doctor): array
    {
        $appointmentIds = Appointment::query()->where('doctor_id', $doctor->id)->pluck('id');
        $prescriptionIds = Prescription::query()->where('doctor_id', $doctor->id)->pluck('id');
        $scheduleIds = MedicineSchedule::query()
            ->whereHas('prescriptionItem.prescription', fn (Builder $query) => $query->where('doctor_id', $doctor->id))
            ->pluck('id');
        $patientIds = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->pluck('patient_id')
            ->merge(Prescription::query()->where('doctor_id', $doctor->id)->pluck('patient_id'))
            ->unique()
            ->values();

        return [
            'appointment_ids' => $appointmentIds,
            'prescription_ids' => $prescriptionIds,
            'schedule_ids' => $scheduleIds,
            'patient_ids' => $patientIds,
        ];
    }

    /**
     * @return array{appointment_ids: Collection<int, int>, prescription_ids: Collection<int, int>, schedule_ids: Collection<int, int>}
     */
    private function patientContext(User $patient): array
    {
        $appointmentIds = Appointment::query()->where('patient_id', $patient->id)->pluck('id');
        $prescriptionIds = Prescription::query()->where('patient_id', $patient->id)->pluck('id');
        $scheduleIds = MedicineSchedule::query()->where('patient_id', $patient->id)->pluck('id');

        return [
            'appointment_ids' => $appointmentIds,
            'prescription_ids' => $prescriptionIds,
            'schedule_ids' => $scheduleIds,
        ];
    }

    private function whereAuditableIn(Builder $query, Model $model, Collection $ids): Builder
    {
        return $query
            ->where('auditable_type', $model->getMorphClass())
            ->whereIn('auditable_id', $ids);
    }

    /**
     * @param  Collection<int, AuditLog>  $logs
     * @return Collection<int, array<string, mixed>>
     */
    private function transformAndFilter(Collection $logs, Request $request, User $viewer): Collection
    {
        return $logs
            ->map(fn (AuditLog $auditLog): array => $this->present($auditLog, $viewer))
            ->filter(fn (array $entry): bool => $this->matchesClientFilters($entry, $request))
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function present(AuditLog $auditLog, User $viewer): array
    {
        $auditLog->loadMissing(['actor', 'subject', 'auditable']);
        $auditable = $auditLog->auditable;

        if ($auditable instanceof Appointment) {
            $auditable->loadMissing(['patient', 'doctor']);
        } elseif ($auditable instanceof Prescription) {
            $auditable->loadMissing(['patient', 'doctor', 'appointment', 'items']);
        } elseif ($auditable instanceof MedicineSchedule) {
            $auditable->loadMissing(['patient', 'prescriptionItem.prescription.appointment', 'prescriptionItem.prescription.doctor']);
        }

        $patient = $this->patientFor($auditLog, $viewer);
        $related = $this->relatedFor($auditLog);
        $status = $auditLog->new_values['status'] ?? $related['status'] ?? null;

        return [
            'id' => $auditLog->id,
            'action' => $auditLog->action->value,
            'title' => $this->titleFor($auditLog),
            'description' => $auditLog->description,
            'actor' => $this->userSummary($auditLog->actor),
            'subject' => $this->userSummary($auditLog->subject instanceof User ? $auditLog->subject : null),
            'patient' => $this->userSummary($patient),
            'related' => $related,
            'status' => $status,
            'created_at' => $auditLog->created_at?->toISOString(),
        ];
    }

    private function titleFor(AuditLog $auditLog): string
    {
        $status = $auditLog->new_values['status'] ?? null;

        return match ($auditLog->action) {
            AuditAction::AppointmentStatusChanged => match ($status) {
                'pending' => 'Appointment booked',
                'approved' => 'Appointment approved',
                'rejected' => 'Appointment rejected',
                'rescheduled' => 'Appointment rescheduled',
                'completed' => 'Appointment completed',
                'cancelled' => 'Appointment cancelled',
                default => 'Appointment updated',
            },
            AuditAction::PrescriptionCreated => 'Prescription created',
            AuditAction::PrescriptionUpdated => 'Prescription edited',
            AuditAction::PrescriptionViewed => 'Prescription viewed',
            AuditAction::MedicineLogChanged => match ($status) {
                'taken' => 'Medicine marked as taken',
                'missed' => 'Medicine marked as missed',
                'skipped' => 'Medicine skipped',
                'snoozed' => 'Medicine snoozed',
                default => 'Medicine intake updated',
            },
            default => str($auditLog->action->value)->replace('_', ' ')->title()->toString(),
        };
    }

    private function patientFor(AuditLog $auditLog, User $viewer): ?User
    {
        $auditable = $auditLog->auditable;

        if ($auditable instanceof Appointment) {
            return $auditable->patient;
        }

        if ($auditable instanceof Prescription) {
            return $auditable->patient;
        }

        if ($auditable instanceof MedicineSchedule) {
            return $auditable->patient;
        }

        if ($auditLog->actor?->id === $viewer->id && $auditLog->actor?->role->value === 'patient') {
            return $auditLog->actor;
        }

        if ($auditLog->subject instanceof User && $auditLog->subject->role->value === 'patient') {
            return $auditLog->subject;
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function relatedFor(AuditLog $auditLog): array
    {
        $auditable = $auditLog->auditable;

        if ($auditable instanceof Appointment) {
            return [
                'type' => 'appointment',
                'id' => $auditable->id,
                'label' => 'Appointment #'.$auditable->id,
                'appointment_id' => $auditable->id,
                'status' => $auditLog->new_values['status'] ?? $auditable->status->value,
            ];
        }

        if ($auditable instanceof Prescription) {
            return [
                'type' => 'prescription',
                'id' => $auditable->id,
                'label' => $auditable->diagnosis ? 'Prescription: '.$auditable->diagnosis : 'Prescription #'.$auditable->id,
                'appointment_id' => $auditable->appointment_id,
                'prescription_id' => $auditable->id,
                'status' => $auditLog->new_values['status'] ?? $auditable->status->value,
            ];
        }

        if ($auditable instanceof MedicineSchedule) {
            $prescription = $auditable->prescriptionItem?->prescription;

            return [
                'type' => 'medicine_schedule',
                'id' => $auditable->id,
                'label' => $auditable->medicine_name_snapshot,
                'appointment_id' => $prescription?->appointment_id,
                'prescription_id' => $prescription?->id,
                'medicine_status' => $auditLog->new_values['status'] ?? $auditable->status->value,
                'status' => $auditLog->new_values['status'] ?? $auditable->status->value,
            ];
        }

        return [
            'type' => null,
            'id' => null,
            'label' => 'Record',
            'appointment_id' => null,
            'prescription_id' => null,
            'status' => $auditLog->new_values['status'] ?? null,
        ];
    }

    /**
     * @return array{id: int, name: string, email: string}|null
     */
    private function userSummary(?User $user): ?array
    {
        if (! $user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
    }

    private function matchesClientFilters(array $entry, Request $request): bool
    {
        $search = str($request->string('search')->toString())->lower()->toString();

        if ($search !== '' && ! str($entry['patient']['name'] ?? '')->lower()->contains($search)) {
            return false;
        }

        if ($request->filled('appointment_id') && (string) $entry['related']['appointment_id'] !== $request->string('appointment_id')->toString()) {
            return false;
        }

        if ($request->filled('prescription_id') && (string) $entry['related']['prescription_id'] !== $request->string('prescription_id')->toString()) {
            return false;
        }

        if ($request->filled('medicine_status') && ($entry['related']['medicine_status'] ?? null) !== $request->string('medicine_status')->toString()) {
            return false;
        }

        return true;
    }

    /**
     * @return array<string, string>
     */
    private function filters(Request $request): array
    {
        return [
            'search' => $request->string('search')->toString(),
            'action' => $request->string('action')->toString(),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
            'appointment_id' => $request->string('appointment_id')->toString(),
            'prescription_id' => $request->string('prescription_id')->toString(),
            'medicine_status' => $request->string('medicine_status')->toString(),
        ];
    }

    /**
     * @return array<string, array<int, array{value: string, label: string}>>
     */
    private function filterOptions(): array
    {
        return [
            'actions' => collect(AuditAction::cases())
                ->map(fn (AuditAction $action): array => [
                    'value' => $action->value,
                    'label' => str($action->value)->replace('_', ' ')->title()->toString(),
                ])
                ->values()
                ->all(),
            'medicineStatuses' => [
                ['value' => 'taken', 'label' => 'Taken'],
                ['value' => 'missed', 'label' => 'Missed'],
                ['value' => 'skipped', 'label' => 'Skipped'],
                ['value' => 'snoozed', 'label' => 'Snoozed'],
            ],
        ];
    }
}
