import { Form, Head } from '@inertiajs/react';
import { Check, ClipboardPlus, RotateCw, X } from 'lucide-react';
import { ConfirmSubmitButton } from '@/components/healmate/confirm-submit-button';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { SubmitButton } from '@/components/healmate/submit-button';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDateTimeParts } from '@/lib/utils';
import doctor from '@/routes/doctor';

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    reason_for_visit: string;
    patient: { name: string; email: string };
};

export default function DoctorAppointments({
    appointments,
}: {
    appointments: Appointment[];
}) {
    return (
        <>
            <Head title="Doctor Appointments" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Appointments</h1>
                    <p className="text-sm text-muted-foreground">
                        Approve, reject, reschedule, complete, and add
                        medication instructions.
                    </p>
                </div>

                {appointments.length === 0 ? (
                    <EmptyState
                        title="No appointments assigned yet."
                        description="Patient requests will appear here after booking."
                    />
                ) : (
                    <div className="grid gap-4">
                        {appointments.map((appointment) => (
                            <section
                                key={appointment.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div className="flex flex-col justify-between gap-4 xl:flex-row">
                                    <div className="space-y-2">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <h2 className="font-semibold">
                                                {appointment.patient.name}
                                            </h2>
                                            <StatusBadge
                                                status={appointment.status}
                                            />
                                        </div>
                                        <p className="text-sm text-muted-foreground">
                                            {appointment.patient.email}
                                        </p>
                                        <p className="text-sm">
                                            {formatDateTimeParts(
                                                appointment.requested_date,
                                                appointment.requested_time,
                                            )}
                                        </p>
                                        <p className="max-w-2xl text-sm">
                                            {appointment.reason_for_visit}
                                        </p>
                                    </div>

                                    <div className="grid gap-2 sm:min-w-96">
                                        <div className="grid grid-cols-2 gap-2">
                                            <Form
                                                {...doctor.appointments.approve.form(
                                                    appointment.id,
                                                )}
                                            >
                                                {({ processing }) => (
                                                    <SubmitButton
                                                        className="w-full"
                                                        disabled={
                                                            appointment.status !==
                                                            'pending'
                                                        }
                                                        processing={processing}
                                                        processingLabel="Approving..."
                                                    >
                                                        <Check />
                                                        Approve
                                                    </SubmitButton>
                                                )}
                                            </Form>
                                            <Form
                                                {...doctor.appointments.complete.form(
                                                    appointment.id,
                                                )}
                                            >
                                                {({ processing }) => (
                                                    <SubmitButton
                                                        variant="outline"
                                                        className="w-full"
                                                        disabled={
                                                            ![
                                                                'approved',
                                                                'rescheduled',
                                                            ].includes(
                                                                appointment.status,
                                                            )
                                                        }
                                                        processing={processing}
                                                        processingLabel="Completing..."
                                                    >
                                                        <ClipboardPlus />
                                                        Complete
                                                    </SubmitButton>
                                                )}
                                            </Form>
                                        </div>

                                        <Form
                                            {...doctor.appointments.reject.form(
                                                appointment.id,
                                            )}
                                            id={`reject-appointment-${appointment.id}`}
                                            className="grid gap-2"
                                        >
                                            {({ errors, processing }) => (
                                                <>
                                                    <Input
                                                        name="reason"
                                                        placeholder="Rejection reason"
                                                        required
                                                        aria-invalid={Boolean(
                                                            errors.reason,
                                                        )}
                                                    />
                                                    <InputError
                                                        message={errors.reason}
                                                    />
                                                    <ConfirmSubmitButton
                                                        formId={`reject-appointment-${appointment.id}`}
                                                        title="Reject this appointment?"
                                                        description="Rejecting notifies the patient and closes this appointment request."
                                                        confirmLabel="Reject appointment"
                                                        processing={processing}
                                                        processingLabel="Rejecting..."
                                                        disabled={
                                                            appointment.status !==
                                                            'pending'
                                                        }
                                                    >
                                                        <X />
                                                        Reject
                                                    </ConfirmSubmitButton>
                                                </>
                                            )}
                                        </Form>

                                        <Form
                                            {...doctor.appointments.reschedule.form(
                                                appointment.id,
                                            )}
                                            className="grid gap-2"
                                        >
                                            {({ errors, processing }) => (
                                                <>
                                                    <div className="grid grid-cols-2 gap-2">
                                                        <div className="grid gap-1">
                                                            <Label
                                                                htmlFor={`date-${appointment.id}`}
                                                            >
                                                                Date
                                                            </Label>
                                                            <Input
                                                                id={`date-${appointment.id}`}
                                                                name="scheduled_date"
                                                                type="date"
                                                                required
                                                                aria-invalid={Boolean(
                                                                    errors.scheduled_date,
                                                                )}
                                                            />
                                                            <InputError
                                                                message={
                                                                    errors.scheduled_date
                                                                }
                                                            />
                                                        </div>
                                                        <div className="grid gap-1">
                                                            <Label
                                                                htmlFor={`time-${appointment.id}`}
                                                            >
                                                                Time
                                                            </Label>
                                                            <Input
                                                                id={`time-${appointment.id}`}
                                                                name="scheduled_time"
                                                                type="time"
                                                                required
                                                                aria-invalid={Boolean(
                                                                    errors.scheduled_time,
                                                                )}
                                                            />
                                                            <InputError
                                                                message={
                                                                    errors.scheduled_time
                                                                }
                                                            />
                                                        </div>
                                                    </div>
                                                    <Input
                                                        name="reason"
                                                        placeholder="Reschedule reason"
                                                        aria-invalid={Boolean(
                                                            errors.reason,
                                                        )}
                                                    />
                                                    <InputError
                                                        message={errors.reason}
                                                    />
                                                    <SubmitButton
                                                        variant="outline"
                                                        processing={processing}
                                                        processingLabel="Rescheduling..."
                                                    >
                                                        <RotateCw />
                                                        Reschedule
                                                    </SubmitButton>
                                                </>
                                            )}
                                        </Form>

                                        {appointment.status === 'completed' && (
                                            <Form
                                                {...doctor.appointments.prescriptions.store.form(
                                                    appointment.id,
                                                )}
                                                className="grid gap-2 rounded-lg border bg-muted/20 p-3"
                                            >
                                                {({ errors, processing }) => (
                                                    <>
                                                        <Input
                                                            name="diagnosis"
                                                            placeholder="Diagnosis or clinical note"
                                                            aria-invalid={Boolean(
                                                                errors.diagnosis,
                                                            )}
                                                        />
                                                        <InputError
                                                            message={
                                                                errors.diagnosis
                                                            }
                                                        />
                                                        <Input
                                                            name="general_instructions"
                                                            placeholder="General instructions"
                                                            aria-invalid={Boolean(
                                                                errors.general_instructions,
                                                            )}
                                                        />
                                                        <InputError
                                                            message={
                                                                errors.general_instructions
                                                            }
                                                        />
                                                        <Input
                                                            name="items[0][medicine_name]"
                                                            placeholder="Medicine name"
                                                            required
                                                            aria-invalid={Boolean(
                                                                errors[
                                                                    'items.0.medicine_name'
                                                                ],
                                                            )}
                                                        />
                                                        <InputError
                                                            message={
                                                                errors[
                                                                    'items.0.medicine_name'
                                                                ]
                                                            }
                                                        />
                                                        <div className="grid grid-cols-2 gap-2">
                                                            <Input
                                                                name="items[0][medicine_strength]"
                                                                placeholder="500mg"
                                                                aria-invalid={Boolean(
                                                                    errors[
                                                                        'items.0.medicine_strength'
                                                                    ],
                                                                )}
                                                            />
                                                            <Input
                                                                name="items[0][dosage_amount]"
                                                                placeholder="1 capsule"
                                                                required
                                                                aria-invalid={Boolean(
                                                                    errors[
                                                                        'items.0.dosage_amount'
                                                                    ],
                                                                )}
                                                            />
                                                        </div>
                                                        <InputError
                                                            message={
                                                                errors[
                                                                    'items.0.medicine_strength'
                                                                ] ??
                                                                errors[
                                                                    'items.0.dosage_amount'
                                                                ]
                                                            }
                                                        />
                                                        <input
                                                            type="hidden"
                                                            name="items[0][frequency_type]"
                                                            value="three_times_daily"
                                                        />
                                                        <input
                                                            type="hidden"
                                                            name="items[0][specific_times][]"
                                                            value="08:00"
                                                        />
                                                        <input
                                                            type="hidden"
                                                            name="items[0][specific_times][]"
                                                            value="13:00"
                                                        />
                                                        <input
                                                            type="hidden"
                                                            name="items[0][specific_times][]"
                                                            value="20:00"
                                                        />
                                                        <div className="grid grid-cols-2 gap-2">
                                                            <Input
                                                                name="items[0][start_date]"
                                                                type="date"
                                                                required
                                                                aria-invalid={Boolean(
                                                                    errors[
                                                                        'items.0.start_date'
                                                                    ],
                                                                )}
                                                            />
                                                            <Input
                                                                name="items[0][end_date]"
                                                                type="date"
                                                                required
                                                                aria-invalid={Boolean(
                                                                    errors[
                                                                        'items.0.end_date'
                                                                    ],
                                                                )}
                                                            />
                                                        </div>
                                                        <InputError
                                                            message={
                                                                errors[
                                                                    'items.0.start_date'
                                                                ] ??
                                                                errors[
                                                                    'items.0.end_date'
                                                                ]
                                                            }
                                                        />
                                                        <input
                                                            type="hidden"
                                                            name="items[0][meal_instruction]"
                                                            value="after_meal"
                                                        />
                                                        <input
                                                            type="hidden"
                                                            name="items[0][route]"
                                                            value="oral"
                                                        />
                                                        <SubmitButton
                                                            processing={
                                                                processing
                                                            }
                                                            processingLabel="Creating..."
                                                        >
                                                            <ClipboardPlus />
                                                            Create prescription
                                                        </SubmitButton>
                                                    </>
                                                )}
                                            </Form>
                                        )}
                                    </div>
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

DoctorAppointments.layout = {
    breadcrumbs: [
        { title: 'Doctor', href: doctor.dashboard() },
        { title: 'Appointments', href: doctor.appointments.index() },
    ],
};
