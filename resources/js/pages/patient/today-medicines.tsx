import { Form, Head } from '@inertiajs/react';
import { Check, Clock, SkipForward, X } from 'lucide-react';
import { ConfirmSubmitButton } from '@/components/healmate/confirm-submit-button';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { SubmitButton } from '@/components/healmate/submit-button';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { formatTime } from '@/lib/utils';
import patient from '@/routes/patient';

type Schedule = {
    id: number;
    scheduled_time: string;
    medicine_name_snapshot: string;
    dosage_snapshot: string;
    instruction_snapshot: string | null;
    status: string;
};

export default function TodayMedicines({
    schedules,
}: {
    schedules: Schedule[];
}) {
    return (
        <>
            <Head title="Today's Medicines" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">
                        Today&apos;s Medicines
                    </h1>
                    <p className="text-sm text-muted-foreground">
                        Patient-reported medicine intake logs for today&apos;s
                        generated schedules.
                    </p>
                </div>

                {schedules.length === 0 ? (
                    <EmptyState
                        title="No scheduled medicines today."
                        description="Generated medicine reminders for the day will appear here."
                    />
                ) : (
                    <div className="grid gap-4 md:grid-cols-2">
                        {schedules.map((schedule) => (
                            <section
                                key={schedule.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div className="flex items-start justify-between gap-3">
                                    <div>
                                        <h2 className="font-semibold">
                                            {schedule.medicine_name_snapshot}
                                        </h2>
                                        <p className="text-sm text-muted-foreground">
                                            {schedule.dosage_snapshot} at{' '}
                                            {formatTime(
                                                schedule.scheduled_time,
                                            )}
                                        </p>
                                        {schedule.instruction_snapshot && (
                                            <p className="mt-2 text-sm">
                                                {schedule.instruction_snapshot}
                                            </p>
                                        )}
                                    </div>
                                    <StatusBadge status={schedule.status} />
                                </div>

                                <div className="mt-4 grid gap-2">
                                    <div className="grid grid-cols-2 gap-2">
                                        <Form
                                            {...patient.medicineSchedules.taken.form(
                                                schedule.id,
                                            )}
                                        >
                                            {({ processing }) => (
                                                <SubmitButton
                                                    className="w-full"
                                                    disabled={
                                                        schedule.status !==
                                                        'pending'
                                                    }
                                                    processing={processing}
                                                    processingLabel="Marking..."
                                                >
                                                    <Check />
                                                    Taken
                                                </SubmitButton>
                                            )}
                                        </Form>
                                        <Form
                                            {...patient.medicineSchedules.missed.form(
                                                schedule.id,
                                            )}
                                            id={`missed-schedule-${schedule.id}`}
                                        >
                                            {({ processing }) => (
                                                <ConfirmSubmitButton
                                                    formId={`missed-schedule-${schedule.id}`}
                                                    title="Mark dose as missed?"
                                                    description="This records the dose as patient-reported missed and updates adherence reports."
                                                    confirmLabel="Mark missed"
                                                    processing={processing}
                                                    processingLabel="Marking..."
                                                    variant="outline"
                                                    className="w-full"
                                                    disabled={
                                                        schedule.status !==
                                                        'pending'
                                                    }
                                                >
                                                    <X />
                                                    Missed
                                                </ConfirmSubmitButton>
                                            )}
                                        </Form>
                                    </div>
                                    <Form
                                        {...patient.medicineSchedules.skip.form(
                                            schedule.id,
                                        )}
                                        id={`skip-schedule-${schedule.id}`}
                                        className="grid gap-2"
                                    >
                                        {({ errors, processing }) => (
                                            <>
                                                <Input
                                                    name="reason"
                                                    placeholder="Skip reason"
                                                    aria-invalid={Boolean(
                                                        errors.reason,
                                                    )}
                                                />
                                                <InputError
                                                    message={errors.reason}
                                                />
                                                <ConfirmSubmitButton
                                                    formId={`skip-schedule-${schedule.id}`}
                                                    title="Skip this dose?"
                                                    description="Skipping records this medicine schedule as patient-reported skipped."
                                                    confirmLabel="Skip dose"
                                                    processing={processing}
                                                    processingLabel="Skipping..."
                                                    variant="outline"
                                                    disabled={
                                                        schedule.status !==
                                                        'pending'
                                                    }
                                                >
                                                    <SkipForward />
                                                    Skip
                                                </ConfirmSubmitButton>
                                            </>
                                        )}
                                    </Form>
                                    <Form
                                        {...patient.medicineSchedules.snooze.form(
                                            schedule.id,
                                        )}
                                        id={`snooze-schedule-${schedule.id}`}
                                        className="grid gap-2"
                                    >
                                        {({ errors, processing }) => (
                                            <>
                                                <Input
                                                    name="patient_note"
                                                    placeholder="Snooze note"
                                                    aria-invalid={Boolean(
                                                        errors.patient_note,
                                                    )}
                                                />
                                                <InputError
                                                    message={
                                                        errors.patient_note
                                                    }
                                                />
                                                <ConfirmSubmitButton
                                                    formId={`snooze-schedule-${schedule.id}`}
                                                    title="Snooze this dose?"
                                                    description="Snoozing keeps the medicine visible while recording that the reminder was deferred."
                                                    confirmLabel="Snooze dose"
                                                    processing={processing}
                                                    processingLabel="Snoozing..."
                                                    variant="outline"
                                                    disabled={
                                                        schedule.status !==
                                                        'pending'
                                                    }
                                                >
                                                    <Clock />
                                                    Snooze
                                                </ConfirmSubmitButton>
                                            </>
                                        )}
                                    </Form>
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

TodayMedicines.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: "Today's Medicines", href: patient.medicines.today() },
    ],
};
