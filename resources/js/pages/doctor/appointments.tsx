import { Form, Head } from '@inertiajs/react';
import { Check, ClipboardPlus, RotateCw, X } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
                    <EmptyState title="No appointments assigned yet." />
                ) : (
                    <div className="grid gap-4">
                        {appointments.map((appointment) => (
                            <section
                                key={appointment.id}
                                className="rounded-lg border p-4"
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
                                            {appointment.requested_date} at{' '}
                                            {appointment.requested_time}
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
                                                <Button
                                                    type="submit"
                                                    className="w-full"
                                                    disabled={
                                                        appointment.status !==
                                                        'pending'
                                                    }
                                                >
                                                    <Check />
                                                    Approve
                                                </Button>
                                            </Form>
                                            <Form
                                                {...doctor.appointments.complete.form(
                                                    appointment.id,
                                                )}
                                            >
                                                <Button
                                                    type="submit"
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
                                                >
                                                    <ClipboardPlus />
                                                    Complete
                                                </Button>
                                            </Form>
                                        </div>

                                        <Form
                                            {...doctor.appointments.reject.form(
                                                appointment.id,
                                            )}
                                            className="grid gap-2"
                                        >
                                            <Input
                                                name="reason"
                                                placeholder="Rejection reason"
                                                required
                                            />
                                            <Button
                                                type="submit"
                                                variant="destructive"
                                                disabled={
                                                    appointment.status !==
                                                    'pending'
                                                }
                                            >
                                                <X />
                                                Reject
                                            </Button>
                                        </Form>

                                        <Form
                                            {...doctor.appointments.reschedule.form(
                                                appointment.id,
                                            )}
                                            className="grid gap-2"
                                        >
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
                                                    />
                                                </div>
                                            </div>
                                            <Input
                                                name="reason"
                                                placeholder="Reschedule reason"
                                            />
                                            <Button
                                                type="submit"
                                                variant="outline"
                                            >
                                                <RotateCw />
                                                Reschedule
                                            </Button>
                                        </Form>

                                        {appointment.status === 'completed' && (
                                            <Form
                                                {...doctor.appointments.prescriptions.store.form(
                                                    appointment.id,
                                                )}
                                                className="grid gap-2 rounded-lg border bg-muted/20 p-3"
                                            >
                                                <Input
                                                    name="diagnosis"
                                                    placeholder="Diagnosis or clinical note"
                                                />
                                                <Input
                                                    name="general_instructions"
                                                    placeholder="General instructions"
                                                />
                                                <Input
                                                    name="items[0][medicine_name]"
                                                    placeholder="Medicine name"
                                                    required
                                                />
                                                <div className="grid grid-cols-2 gap-2">
                                                    <Input
                                                        name="items[0][medicine_strength]"
                                                        placeholder="500mg"
                                                    />
                                                    <Input
                                                        name="items[0][dosage_amount]"
                                                        placeholder="1 capsule"
                                                        required
                                                    />
                                                </div>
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
                                                    />
                                                    <Input
                                                        name="items[0][end_date]"
                                                        type="date"
                                                        required
                                                    />
                                                </div>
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
                                                <Button type="submit">
                                                    <ClipboardPlus />
                                                    Create prescription
                                                </Button>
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
