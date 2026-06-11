import { Form, Head, useForm } from '@inertiajs/react';
import {
    Check,
    ClipboardPlus,
    FilePenLine,
    History,
    Plus,
    RotateCw,
    Trash2,
    X,
} from 'lucide-react';
import { useState } from 'react';
import type { FormEvent } from 'react';
import { ConfirmSubmitButton } from '@/components/healmate/confirm-submit-button';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { SubmitButton } from '@/components/healmate/submit-button';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    formatDate,
    formatDateTime,
    formatDateTimeParts,
    formatTime,
} from '@/lib/utils';
import doctor from '@/routes/doctor';

type PrescriptionItem = {
    id: number;
    medicine_name: string;
    medicine_strength: string | null;
    dosage_amount: string;
    frequency_type: string;
    times_per_day: number;
    specific_times: string[];
    start_date: string;
    end_date: string;
    meal_instruction: string;
    route: string;
    special_instructions: string | null;
    possible_side_effects_note: string | null;
};

type Prescription = {
    id: number;
    diagnosis: string | null;
    general_instructions: string | null;
    follow_up_date: string | null;
    status: string;
    created_at: string;
    updated_at: string;
    items: PrescriptionItem[];
};

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    reason_for_visit: string;
    patient: { name: string; email: string };
    prescriptions: Prescription[];
};

type PrescriptionItemForm = {
    medicine_name: string;
    medicine_strength: string;
    dosage_amount: string;
    frequency_type: string;
    times_per_day: number;
    specific_times: string[];
    start_date: string;
    end_date: string;
    meal_instruction: string;
    route: string;
    special_instructions: string;
    possible_side_effects_note: string;
};

type PrescriptionForm = {
    diagnosis: string;
    general_instructions: string;
    follow_up_date: string;
    status: string;
    items: PrescriptionItemForm[];
};

const frequencyOptions = [
    { value: 'once_daily', label: 'Once a day', times: ['08:00'] },
    { value: 'twice_daily', label: 'Twice a day', times: ['08:00', '20:00'] },
    {
        value: 'three_times_daily',
        label: 'Three times a day',
        times: ['08:00', '13:00', '20:00'],
    },
    {
        value: 'every_6_hours',
        label: 'Every 6 hours',
        times: ['00:00', '06:00', '12:00', '18:00'],
    },
    {
        value: 'every_8_hours',
        label: 'Every 8 hours',
        times: ['06:00', '14:00', '22:00'],
    },
    { value: 'custom', label: 'Custom', times: ['08:00'] },
];

const defaultItem = (): PrescriptionItemForm => ({
    medicine_name: '',
    medicine_strength: '',
    dosage_amount: '',
    frequency_type: 'once_daily',
    times_per_day: 1,
    specific_times: ['08:00'],
    start_date: '',
    end_date: '',
    meal_instruction: 'no_instruction',
    route: 'oral',
    special_instructions: '',
    possible_side_effects_note: '',
});

const defaultPrescription = (): PrescriptionForm => ({
    diagnosis: '',
    general_instructions: '',
    follow_up_date: '',
    status: 'active',
    items: [defaultItem()],
});

const prescriptionFormFrom = (prescription?: Prescription): PrescriptionForm =>
    prescription
        ? {
              diagnosis: prescription.diagnosis ?? '',
              general_instructions: prescription.general_instructions ?? '',
              follow_up_date: prescription.follow_up_date ?? '',
              status: prescription.status,
              items: prescription.items.map((item) => ({
                  medicine_name: item.medicine_name,
                  medicine_strength: item.medicine_strength ?? '',
                  dosage_amount: item.dosage_amount,
                  frequency_type: item.frequency_type,
                  times_per_day: item.times_per_day,
                  specific_times: item.specific_times,
                  start_date: item.start_date,
                  end_date: item.end_date,
                  meal_instruction: item.meal_instruction,
                  route: item.route,
                  special_instructions: item.special_instructions ?? '',
                  possible_side_effects_note:
                      item.possible_side_effects_note ?? '',
              })),
          }
        : defaultPrescription();

const frequencyLabels: Record<string, string> = {
    once_daily: 'Once a day',
    twice_daily: 'Twice a day',
    three_times_daily: 'Three times a day',
    every_6_hours: 'Every 6 hours',
    every_8_hours: 'Every 8 hours',
    custom: 'Custom schedule',
};

const formatFrequency = (value: string): string =>
    frequencyLabels[value] ?? value.replaceAll('_', ' ');

const medicineLabel = (item: PrescriptionItem): string =>
    [item.medicine_name, item.medicine_strength].filter(Boolean).join(' ');

const canApprove = (appointment: Appointment): boolean =>
    appointment.status === 'pending';

const canReject = (appointment: Appointment): boolean =>
    appointment.status === 'pending';

const canReschedule = (appointment: Appointment): boolean =>
    ['pending', 'approved', 'rescheduled'].includes(appointment.status);

const canComplete = (appointment: Appointment): boolean =>
    ['approved', 'rescheduled'].includes(appointment.status);

const canCreatePrescription = (appointment: Appointment): boolean =>
    appointment.status === 'completed';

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
                        Manage checkups and create medication instructions after
                        the consultation is complete.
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
                                <div className="flex flex-col justify-between gap-4 xl:flex-row xl:items-start">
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

                                    <AppointmentActions
                                        appointment={appointment}
                                    />
                                </div>
                                <PrescriptionHistory
                                    appointment={appointment}
                                />
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

function AppointmentActions({ appointment }: { appointment: Appointment }) {
    const hasWorkflowActions =
        canApprove(appointment) ||
        canReject(appointment) ||
        canReschedule(appointment) ||
        canComplete(appointment);

    return (
        <div className="grid gap-3 sm:min-w-96">
            {hasWorkflowActions && (
                <>
                    <div className="grid gap-2 sm:grid-cols-2">
                        {canApprove(appointment) && (
                            <Form
                                {...doctor.appointments.approve.form(
                                    appointment.id,
                                )}
                            >
                                {({ processing }) => (
                                    <SubmitButton
                                        className="w-full"
                                        processing={processing}
                                        processingLabel="Approving..."
                                    >
                                        <Check />
                                        Approve
                                    </SubmitButton>
                                )}
                            </Form>
                        )}

                        {canComplete(appointment) && (
                            <Form
                                {...doctor.appointments.complete.form(
                                    appointment.id,
                                )}
                            >
                                {({ processing }) => (
                                    <SubmitButton
                                        variant="outline"
                                        className="w-full"
                                        processing={processing}
                                        processingLabel="Completing..."
                                    >
                                        <ClipboardPlus />
                                        Complete
                                    </SubmitButton>
                                )}
                            </Form>
                        )}
                    </div>

                    {canReject(appointment) && (
                        <RejectAppointmentForm appointment={appointment} />
                    )}

                    {canReschedule(appointment) && (
                        <RescheduleAppointmentForm appointment={appointment} />
                    )}
                </>
            )}

            {canCreatePrescription(appointment) &&
            appointment.prescriptions.length === 0 ? (
                <PrescriptionDialog appointment={appointment} mode="create" />
            ) : canCreatePrescription(appointment) ? (
                <p className="rounded-md border bg-muted/30 p-3 text-sm text-muted-foreground">
                    This appointment already has a prescription. Use Edit
                    Prescription in the history section to update it.
                </p>
            ) : (
                !hasWorkflowActions && (
                    <p className="rounded-md border bg-muted/30 p-3 text-sm text-muted-foreground">
                        No actions are available for this appointment status.
                    </p>
                )
            )}
        </div>
    );
}

function RejectAppointmentForm({ appointment }: { appointment: Appointment }) {
    return (
        <Form
            {...doctor.appointments.reject.form(appointment.id)}
            id={`reject-appointment-${appointment.id}`}
            className="grid gap-2"
        >
            {({ errors, processing }) => (
                <>
                    <Input
                        name="reason"
                        placeholder="Rejection reason"
                        required
                        aria-invalid={Boolean(errors.reason)}
                    />
                    <InputError message={errors.reason} />
                    <ConfirmSubmitButton
                        formId={`reject-appointment-${appointment.id}`}
                        title="Reject this appointment?"
                        description="Rejecting notifies the patient and closes this appointment request."
                        confirmLabel="Reject appointment"
                        processing={processing}
                        processingLabel="Rejecting..."
                        variant="outline"
                    >
                        <X />
                        Reject
                    </ConfirmSubmitButton>
                </>
            )}
        </Form>
    );
}

function RescheduleAppointmentForm({
    appointment,
}: {
    appointment: Appointment;
}) {
    return (
        <Form
            {...doctor.appointments.reschedule.form(appointment.id)}
            className="grid gap-2"
        >
            {({ errors, processing }) => (
                <>
                    <div className="grid grid-cols-2 gap-2">
                        <div className="grid gap-1">
                            <Label htmlFor={`date-${appointment.id}`}>
                                Date
                            </Label>
                            <Input
                                id={`date-${appointment.id}`}
                                name="scheduled_date"
                                type="date"
                                required
                                aria-invalid={Boolean(errors.scheduled_date)}
                            />
                            <InputError message={errors.scheduled_date} />
                        </div>
                        <div className="grid gap-1">
                            <Label htmlFor={`time-${appointment.id}`}>
                                Time
                            </Label>
                            <Input
                                id={`time-${appointment.id}`}
                                name="scheduled_time"
                                type="time"
                                required
                                aria-invalid={Boolean(errors.scheduled_time)}
                            />
                            <InputError message={errors.scheduled_time} />
                        </div>
                    </div>
                    <Input
                        name="reason"
                        placeholder="Reschedule reason"
                        aria-invalid={Boolean(errors.reason)}
                    />
                    <InputError message={errors.reason} />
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
    );
}

function PrescriptionHistory({ appointment }: { appointment: Appointment }) {
    if (appointment.prescriptions.length === 0) {
        return null;
    }

    return (
        <div className="mt-4 rounded-lg border bg-muted/20 p-4">
            <div className="flex items-center gap-2">
                <History className="size-4 text-muted-foreground" />
                <h3 className="font-medium">Prescription History</h3>
            </div>

            <div className="mt-3 grid gap-3">
                {appointment.prescriptions.map((prescription) => (
                    <section
                        key={prescription.id}
                        className="rounded-lg border bg-background p-4"
                    >
                        <div className="flex flex-col justify-between gap-3 lg:flex-row lg:items-start">
                            <div className="grid gap-2">
                                <div className="flex flex-wrap items-center gap-2">
                                    <h4 className="font-medium">
                                        {prescription.diagnosis ??
                                            'Clinical note not set'}
                                    </h4>
                                    <StatusBadge
                                        status={prescription.status}
                                    />
                                </div>
                                <div className="text-sm text-muted-foreground">
                                    Appointment:{' '}
                                    {formatDateTimeParts(
                                        appointment.requested_date,
                                        appointment.requested_time,
                                    )}
                                </div>
                                {prescription.general_instructions && (
                                    <p className="max-w-3xl text-sm">
                                        {prescription.general_instructions}
                                    </p>
                                )}
                                <div className="text-xs text-muted-foreground">
                                    Created{' '}
                                    {formatDateTime(prescription.created_at)} -
                                    Updated{' '}
                                    {formatDateTime(prescription.updated_at)}
                                </div>
                            </div>

                            <PrescriptionDialog
                                appointment={appointment}
                                mode="edit"
                                prescription={prescription}
                            />
                        </div>

                        <div className="mt-3 grid gap-2 md:grid-cols-2 xl:grid-cols-3">
                            {prescription.items.map((item) => (
                                <div
                                    key={item.id}
                                    className="rounded-md border bg-muted/20 p-3 text-sm"
                                >
                                    <div className="font-medium">
                                        {medicineLabel(item)}
                                    </div>
                                    <div className="text-muted-foreground">
                                        {item.dosage_amount} -{' '}
                                        {formatFrequency(item.frequency_type)}
                                    </div>
                                    <div className="text-muted-foreground">
                                        {item.specific_times
                                            .map((time) => formatTime(time))
                                            .join(', ')}
                                    </div>
                                    <div className="text-muted-foreground">
                                        {formatDate(item.start_date)} to{' '}
                                        {formatDate(item.end_date)}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </section>
                ))}
            </div>
        </div>
    );
}

function PrescriptionDialog({
    appointment,
    mode,
    prescription,
}: {
    appointment: Appointment;
    mode: 'create' | 'edit';
    prescription?: Prescription;
}) {
    const [open, setOpen] = useState(false);
    const form = useForm<PrescriptionForm>(prescriptionFormFrom(prescription));

    const updateItem = (
        index: number,
        updates: Partial<PrescriptionItemForm>,
    ) => {
        form.setData(
            'items',
            form.data.items.map((item, itemIndex) =>
                itemIndex === index ? { ...item, ...updates } : item,
            ),
        );
    };

    const addMedicine = () => {
        form.setData('items', [...form.data.items, defaultItem()]);
    };

    const removeMedicine = (index: number) => {
        form.setData(
            'items',
            form.data.items.filter((_, itemIndex) => itemIndex !== index),
        );
    };

    const addIntakeTime = (index: number) => {
        const item = form.data.items[index];
        const times = [...item.specific_times, '08:00'];

        updateItem(index, {
            specific_times: times,
            times_per_day: times.length,
            frequency_type: 'custom',
        });
    };

    const removeIntakeTime = (itemIndex: number, timeIndex: number) => {
        const item = form.data.items[itemIndex];
        const times = item.specific_times.filter(
            (_, index) => index !== timeIndex,
        );

        updateItem(itemIndex, {
            specific_times: times,
            times_per_day: times.length,
            frequency_type: 'custom',
        });
    };

    const updateIntakeTime = (
        itemIndex: number,
        timeIndex: number,
        value: string,
    ) => {
        const item = form.data.items[itemIndex];
        const times = item.specific_times.map((time, index) =>
            index === timeIndex ? value : time,
        );

        updateItem(itemIndex, {
            specific_times: times,
            times_per_day: times.length,
        });
    };

    const updateFrequency = (index: number, value: string) => {
        const frequency = frequencyOptions.find(
            (option) => option.value === value,
        );
        const times = frequency?.times ?? ['08:00'];

        updateItem(index, {
            frequency_type: value,
            specific_times: times,
            times_per_day: times.length,
        });
    };

    const submit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        const route =
            mode === 'edit' && prescription
                ? doctor.prescriptions.update(prescription.id)
                : doctor.appointments.prescriptions.store(appointment.id);

        form.submit(route, {
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                setOpen(false);
            },
        });
    };

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                <Button variant={mode === 'edit' ? 'outline' : 'default'}>
                    {mode === 'edit' ? <FilePenLine /> : <ClipboardPlus />}
                    {mode === 'edit'
                        ? 'Edit Prescription'
                        : 'Create Prescription'}
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92vh] overflow-y-auto sm:max-w-4xl">
                <DialogHeader>
                    <DialogTitle>
                        {mode === 'edit'
                            ? 'Edit Prescription'
                            : 'Create Prescription'}
                    </DialogTitle>
                    <DialogDescription>
                        {appointment.patient.name} -{' '}
                        {formatDateTimeParts(
                            appointment.requested_date,
                            appointment.requested_time,
                        )}
                    </DialogDescription>
                </DialogHeader>

                <form onSubmit={submit} className="grid gap-5">
                    <div className="grid gap-3 md:grid-cols-2">
                        <div className="grid gap-2">
                            <Label htmlFor={`diagnosis-${appointment.id}`}>
                                Diagnosis or clinical note
                            </Label>
                            <Input
                                id={`diagnosis-${appointment.id}`}
                                value={form.data.diagnosis}
                                onChange={(event) =>
                                    form.setData(
                                        'diagnosis',
                                        event.target.value,
                                    )
                                }
                                aria-invalid={Boolean(form.errors.diagnosis)}
                            />
                            <InputError message={form.errors.diagnosis} />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor={`follow-up-${appointment.id}`}>
                                Follow-up date
                            </Label>
                            <Input
                                id={`follow-up-${appointment.id}`}
                                type="date"
                                value={form.data.follow_up_date}
                                onChange={(event) =>
                                    form.setData(
                                        'follow_up_date',
                                        event.target.value,
                                    )
                                }
                                aria-invalid={Boolean(
                                    form.errors.follow_up_date,
                                )}
                            />
                            <InputError message={form.errors.follow_up_date} />
                        </div>
                        <div className="grid gap-2 md:col-span-2">
                            <Label htmlFor={`status-${appointment.id}`}>
                                Prescription status
                            </Label>
                            <select
                                id={`status-${appointment.id}`}
                                value={form.data.status}
                                onChange={(event) =>
                                    form.setData('status', event.target.value)
                                }
                                className="h-9 rounded-md border bg-background px-3 text-sm"
                                aria-invalid={Boolean(form.errors.status)}
                            >
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <InputError message={form.errors.status} />
                        </div>
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor={`instructions-${appointment.id}`}>
                            General prescription instructions
                        </Label>
                        <textarea
                            id={`instructions-${appointment.id}`}
                            value={form.data.general_instructions}
                            onChange={(event) =>
                                form.setData(
                                    'general_instructions',
                                    event.target.value,
                                )
                            }
                            className="min-h-20 rounded-md border bg-background px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                            aria-invalid={Boolean(
                                form.errors.general_instructions,
                            )}
                        />
                        <InputError
                            message={form.errors.general_instructions}
                        />
                    </div>

                    <div className="grid gap-4">
                        {form.data.items.map((item, index) => (
                            <MedicineFields
                                key={index}
                                item={item}
                                index={index}
                                canRemove={form.data.items.length > 1}
                                errors={form.errors}
                                onAddIntakeTime={addIntakeTime}
                                onRemove={removeMedicine}
                                onRemoveIntakeTime={removeIntakeTime}
                                onUpdate={updateItem}
                                onUpdateFrequency={updateFrequency}
                                onUpdateIntakeTime={updateIntakeTime}
                            />
                        ))}
                    </div>

                    <div className="flex flex-col gap-2 sm:flex-row sm:justify-between">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={addMedicine}
                        >
                            <Plus />
                            Add Medicine
                        </Button>
                        <SubmitButton
                            processing={form.processing}
                            processingLabel="Saving..."
                        >
                            <ClipboardPlus />
                            {mode === 'edit'
                                ? 'Update Prescription'
                                : 'Save Prescription'}
                        </SubmitButton>
                    </div>
                </form>
            </DialogContent>
        </Dialog>
    );
}

type MedicineFieldsProps = {
    item: PrescriptionItemForm;
    index: number;
    canRemove: boolean;
    errors: Partial<Record<string, string>>;
    onAddIntakeTime: (index: number) => void;
    onRemove: (index: number) => void;
    onRemoveIntakeTime: (itemIndex: number, timeIndex: number) => void;
    onUpdate: (index: number, updates: Partial<PrescriptionItemForm>) => void;
    onUpdateFrequency: (index: number, value: string) => void;
    onUpdateIntakeTime: (
        itemIndex: number,
        timeIndex: number,
        value: string,
    ) => void;
};

function MedicineFields({
    item,
    index,
    canRemove,
    errors,
    onAddIntakeTime,
    onRemove,
    onRemoveIntakeTime,
    onUpdate,
    onUpdateFrequency,
    onUpdateIntakeTime,
}: MedicineFieldsProps) {
    const error = (field: string) => errors[`items.${index}.${field}`];

    return (
        <section className="grid gap-4 rounded-lg border bg-muted/20 p-4">
            <div className="flex items-center justify-between gap-3">
                <h3 className="font-medium">Medicine {index + 1}</h3>
                {canRemove && (
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        onClick={() => onRemove(index)}
                    >
                        <Trash2 />
                        Remove
                    </Button>
                )}
            </div>

            <div className="grid gap-3 md:grid-cols-3">
                <div className="grid gap-2 md:col-span-2">
                    <Label htmlFor={`medicine-name-${index}`}>
                        Medicine name
                    </Label>
                    <Input
                        id={`medicine-name-${index}`}
                        value={item.medicine_name}
                        onChange={(event) =>
                            onUpdate(index, {
                                medicine_name: event.target.value,
                            })
                        }
                        required
                        aria-invalid={Boolean(error('medicine_name'))}
                    />
                    <InputError message={error('medicine_name')} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`medicine-strength-${index}`}>
                        Strength
                    </Label>
                    <Input
                        id={`medicine-strength-${index}`}
                        value={item.medicine_strength}
                        onChange={(event) =>
                            onUpdate(index, {
                                medicine_strength: event.target.value,
                            })
                        }
                        placeholder="500mg"
                        aria-invalid={Boolean(error('medicine_strength'))}
                    />
                    <InputError message={error('medicine_strength')} />
                </div>
            </div>

            <div className="grid gap-3 md:grid-cols-3">
                <div className="grid gap-2">
                    <Label htmlFor={`dosage-${index}`}>Dosage</Label>
                    <Input
                        id={`dosage-${index}`}
                        value={item.dosage_amount}
                        onChange={(event) =>
                            onUpdate(index, {
                                dosage_amount: event.target.value,
                            })
                        }
                        placeholder="1 capsule"
                        required
                        aria-invalid={Boolean(error('dosage_amount'))}
                    />
                    <InputError message={error('dosage_amount')} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`frequency-${index}`}>Frequency</Label>
                    <select
                        id={`frequency-${index}`}
                        value={item.frequency_type}
                        onChange={(event) =>
                            onUpdateFrequency(index, event.target.value)
                        }
                        className="h-9 rounded-md border bg-background px-3 text-sm"
                        aria-invalid={Boolean(error('frequency_type'))}
                    >
                        {frequencyOptions.map((option) => (
                            <option key={option.value} value={option.value}>
                                {option.label}
                            </option>
                        ))}
                    </select>
                    <InputError message={error('frequency_type')} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`route-${index}`}>Route</Label>
                    <select
                        id={`route-${index}`}
                        value={item.route}
                        onChange={(event) =>
                            onUpdate(index, { route: event.target.value })
                        }
                        className="h-9 rounded-md border bg-background px-3 text-sm"
                        aria-invalid={Boolean(error('route'))}
                    >
                        <option value="oral">Oral</option>
                        <option value="topical">Topical</option>
                        <option value="injection">Injection</option>
                        <option value="inhalation">Inhalation</option>
                        <option value="other">Other</option>
                    </select>
                    <InputError message={error('route')} />
                </div>
            </div>

            <div className="grid gap-3 md:grid-cols-3">
                <div className="grid gap-2">
                    <Label htmlFor={`start-date-${index}`}>Start date</Label>
                    <Input
                        id={`start-date-${index}`}
                        type="date"
                        value={item.start_date}
                        onChange={(event) =>
                            onUpdate(index, { start_date: event.target.value })
                        }
                        required
                        aria-invalid={Boolean(error('start_date'))}
                    />
                    <InputError message={error('start_date')} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`end-date-${index}`}>End date</Label>
                    <Input
                        id={`end-date-${index}`}
                        type="date"
                        value={item.end_date}
                        onChange={(event) =>
                            onUpdate(index, { end_date: event.target.value })
                        }
                        required
                        aria-invalid={Boolean(error('end_date'))}
                    />
                    <InputError message={error('end_date')} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`meal-${index}`}>Meal instruction</Label>
                    <select
                        id={`meal-${index}`}
                        value={item.meal_instruction}
                        onChange={(event) =>
                            onUpdate(index, {
                                meal_instruction: event.target.value,
                            })
                        }
                        className="h-9 rounded-md border bg-background px-3 text-sm"
                        aria-invalid={Boolean(error('meal_instruction'))}
                    >
                        <option value="no_instruction">No instruction</option>
                        <option value="before_meal">Before meal</option>
                        <option value="after_meal">After meal</option>
                        <option value="with_meal">With meal</option>
                    </select>
                    <InputError message={error('meal_instruction')} />
                </div>
            </div>

            <div className="grid gap-2">
                <div className="flex items-center justify-between gap-3">
                    <Label>Intake times</Label>
                    <Button
                        type="button"
                        size="sm"
                        variant="outline"
                        onClick={() => onAddIntakeTime(index)}
                    >
                        <Plus />
                        Add Time
                    </Button>
                </div>
                <div className="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    {item.specific_times.map((time, timeIndex) => (
                        <div key={timeIndex} className="flex gap-2">
                            <Input
                                type="time"
                                value={time}
                                onChange={(event) =>
                                    onUpdateIntakeTime(
                                        index,
                                        timeIndex,
                                        event.target.value,
                                    )
                                }
                                required
                                aria-invalid={Boolean(
                                    errors[
                                        `items.${index}.specific_times.${timeIndex}`
                                    ],
                                )}
                            />
                            {item.specific_times.length > 1 && (
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="icon"
                                    onClick={() =>
                                        onRemoveIntakeTime(index, timeIndex)
                                    }
                                    aria-label="Remove intake time"
                                >
                                    <Trash2 />
                                </Button>
                            )}
                        </div>
                    ))}
                </div>
                <InputError
                    message={
                        error('specific_times') ?? error('times_per_day')
                    }
                />
            </div>

            <div className="grid gap-3 md:grid-cols-2">
                <div className="grid gap-2">
                    <Label htmlFor={`special-instructions-${index}`}>
                        Medicine instructions
                    </Label>
                    <textarea
                        id={`special-instructions-${index}`}
                        value={item.special_instructions}
                        onChange={(event) =>
                            onUpdate(index, {
                                special_instructions: event.target.value,
                            })
                        }
                        className="min-h-20 rounded-md border bg-background px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        aria-invalid={Boolean(error('special_instructions'))}
                    />
                    <InputError message={error('special_instructions')} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`side-effects-${index}`}>
                        Side effects note
                    </Label>
                    <textarea
                        id={`side-effects-${index}`}
                        value={item.possible_side_effects_note}
                        onChange={(event) =>
                            onUpdate(index, {
                                possible_side_effects_note:
                                    event.target.value,
                            })
                        }
                        className="min-h-20 rounded-md border bg-background px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        aria-invalid={Boolean(
                            error('possible_side_effects_note'),
                        )}
                    />
                    <InputError
                        message={error('possible_side_effects_note')}
                    />
                </div>
            </div>
        </section>
    );
}

DoctorAppointments.layout = {
    breadcrumbs: [
        { title: 'Doctor', href: doctor.dashboard() },
        { title: 'Appointments', href: doctor.appointments.index() },
    ],
};
