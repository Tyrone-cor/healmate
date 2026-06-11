import { Form, Head } from '@inertiajs/react';
import { CalendarPlus, X } from 'lucide-react';
import { ConfirmSubmitButton } from '@/components/healmate/confirm-submit-button';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { SubmitButton } from '@/components/healmate/submit-button';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDateTimeParts } from '@/lib/utils';
import patient from '@/routes/patient';

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    reason_for_visit: string;
    doctor: { name: string };
};

type Doctor = {
    id: number;
    user_id: number;
    specialty: string;
    user: { name: string };
};

type Clinic = {
    id: number;
    name: string;
};

type Props = {
    appointments: Appointment[];
    doctors: Doctor[];
    clinics: Clinic[];
};

export default function PatientAppointments({
    appointments,
    doctors,
    clinics,
}: Props) {
    return (
        <>
            <Head title="My Appointments" />
            <div className="grid gap-5 p-4 xl:grid-cols-[380px_1fr]">
                <section className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                    <h1 className="text-xl font-semibold">Book Appointment</h1>
                    <Form
                        {...patient.appointments.store.form()}
                        className="mt-4 grid gap-4"
                    >
                        {({ errors, processing }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="doctor_id">Doctor</Label>
                                    <select
                                        id="doctor_id"
                                        name="doctor_id"
                                        required
                                        aria-invalid={Boolean(errors.doctor_id)}
                                        className="h-9 rounded-md border bg-background px-3 text-sm"
                                    >
                                        <option value="">Select doctor</option>
                                        {doctors.map((doctor) => (
                                            <option
                                                key={doctor.id}
                                                value={doctor.user_id}
                                            >
                                                {doctor.user.name} -{' '}
                                                {doctor.specialty}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.doctor_id} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="clinic_id">Clinic</Label>
                                    <select
                                        id="clinic_id"
                                        name="clinic_id"
                                        aria-invalid={Boolean(errors.clinic_id)}
                                        className="h-9 rounded-md border bg-background px-3 text-sm"
                                    >
                                        <option value="">
                                            No clinic selected
                                        </option>
                                        {clinics.map((clinic) => (
                                            <option
                                                key={clinic.id}
                                                value={clinic.id}
                                            >
                                                {clinic.name}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.clinic_id} />
                                </div>
                                <div className="grid grid-cols-2 gap-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="requested_date">
                                            Date
                                        </Label>
                                        <Input
                                            id="requested_date"
                                            type="date"
                                            name="requested_date"
                                            required
                                            aria-invalid={Boolean(
                                                errors.requested_date,
                                            )}
                                        />
                                        <InputError
                                            message={errors.requested_date}
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="requested_time">
                                            Time
                                        </Label>
                                        <Input
                                            id="requested_time"
                                            type="time"
                                            name="requested_time"
                                            required
                                            aria-invalid={Boolean(
                                                errors.requested_time,
                                            )}
                                        />
                                        <InputError
                                            message={errors.requested_time}
                                        />
                                    </div>
                                </div>
                                <input
                                    type="hidden"
                                    name="appointment_type"
                                    value="face_to_face"
                                />
                                <div className="grid gap-2">
                                    <Label htmlFor="reason">Reason</Label>
                                    <Input
                                        id="reason"
                                        name="reason"
                                        required
                                        aria-invalid={Boolean(errors.reason)}
                                    />
                                    <InputError message={errors.reason} />
                                </div>
                                <SubmitButton
                                    processing={processing}
                                    processingLabel="Requesting..."
                                >
                                    <CalendarPlus />
                                    Request appointment
                                </SubmitButton>
                            </>
                        )}
                    </Form>
                </section>

                <section className="rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                    <div className="border-b px-4 py-3">
                        <h2 className="font-medium">Appointment History</h2>
                    </div>
                    {appointments.length === 0 ? (
                        <div className="p-4">
                            <EmptyState
                                title="No appointments yet."
                                description="Requested checkups and status updates will appear here."
                            />
                        </div>
                    ) : (
                        <div className="divide-y">
                            {appointments.map((appointment) => (
                                <div
                                    key={appointment.id}
                                    className="flex flex-col justify-between gap-3 p-4 md:flex-row md:items-center"
                                >
                                    <div>
                                        <div className="font-medium">
                                            {appointment.doctor.name}
                                        </div>
                                        <div className="text-sm text-muted-foreground">
                                            {formatDateTimeParts(
                                                appointment.requested_date,
                                                appointment.requested_time,
                                            )}
                                        </div>
                                        <div className="text-sm">
                                            {appointment.reason_for_visit}
                                        </div>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <StatusBadge
                                            status={appointment.status}
                                        />
                                        {[
                                            'pending',
                                            'approved',
                                            'rescheduled',
                                        ].includes(appointment.status) && (
                                            <Form
                                                {...patient.appointments.cancel.form(
                                                    appointment.id,
                                                )}
                                                id={`cancel-appointment-${appointment.id}`}
                                            >
                                                {({ processing }) => (
                                                    <ConfirmSubmitButton
                                                        formId={`cancel-appointment-${appointment.id}`}
                                                        title="Cancel this appointment?"
                                                        description="This updates the appointment status and notifies the care team."
                                                        confirmLabel="Cancel appointment"
                                                        processing={processing}
                                                        processingLabel="Cancelling..."
                                                        variant="outline"
                                                        size="sm"
                                                    >
                                                        <X />
                                                        Cancel
                                                    </ConfirmSubmitButton>
                                                )}
                                            </Form>
                                        )}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

PatientAppointments.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Appointments', href: patient.appointments.index() },
    ],
};
