import { Form, Head } from '@inertiajs/react';
import { CalendarPlus, X } from 'lucide-react';
import { EmptyState } from '@/components/medtrack/empty-state';
import { StatusBadge } from '@/components/medtrack/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
                <section className="rounded-lg border p-4">
                    <h1 className="text-xl font-semibold">Book Appointment</h1>
                    <Form
                        {...patient.appointments.store.form()}
                        className="mt-4 grid gap-4"
                    >
                        <div className="grid gap-2">
                            <Label htmlFor="doctor_id">Doctor</Label>
                            <select
                                id="doctor_id"
                                name="doctor_id"
                                required
                                className="h-9 rounded-md border bg-background px-3 text-sm"
                            >
                                <option value="">Select doctor</option>
                                {doctors.map((doctor) => (
                                    <option
                                        key={doctor.id}
                                        value={doctor.user_id}
                                    >
                                        {doctor.user.name} · {doctor.specialty}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="clinic_id">Clinic</Label>
                            <select
                                id="clinic_id"
                                name="clinic_id"
                                className="h-9 rounded-md border bg-background px-3 text-sm"
                            >
                                <option value="">No clinic selected</option>
                                {clinics.map((clinic) => (
                                    <option key={clinic.id} value={clinic.id}>
                                        {clinic.name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="grid grid-cols-2 gap-2">
                            <div className="grid gap-2">
                                <Label htmlFor="requested_date">Date</Label>
                                <Input
                                    id="requested_date"
                                    type="date"
                                    name="requested_date"
                                    required
                                />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="requested_time">Time</Label>
                                <Input
                                    id="requested_time"
                                    type="time"
                                    name="requested_time"
                                    required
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
                            <Input id="reason" name="reason" required />
                        </div>
                        <Button type="submit">
                            <CalendarPlus />
                            Request appointment
                        </Button>
                    </Form>
                </section>

                <section className="rounded-lg border">
                    <div className="border-b px-4 py-3">
                        <h2 className="font-medium">Appointment History</h2>
                    </div>
                    {appointments.length === 0 ? (
                        <div className="p-4">
                            <EmptyState title="No appointments yet." />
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
                                            {appointment.requested_date} at{' '}
                                            {appointment.requested_time}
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
                                            >
                                                <Button
                                                    type="submit"
                                                    size="sm"
                                                    variant="outline"
                                                >
                                                    <X />
                                                    Cancel
                                                </Button>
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
