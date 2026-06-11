import { Form, Head } from '@inertiajs/react';
import { Filter } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { formatDateTimeParts } from '@/lib/utils';
import admin from '@/routes/admin';

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    scheduled_date: string | null;
    scheduled_time: string | null;
    appointment_type: string;
    reason_for_visit: string;
    patient: { name: string; email: string };
    doctor: { name: string; email: string };
    clinic: { name: string } | null;
};

type Props = {
    appointments: Appointment[];
    filters: { status: string };
};

const statuses = [
    '',
    'pending',
    'approved',
    'rejected',
    'rescheduled',
    'completed',
    'cancelled',
] as const;

export default function AdminAppointments({ appointments, filters }: Props) {
    return (
        <>
            <Head title="Appointments" />
            <div className="flex flex-col gap-5 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                    <div>
                        <h1 className="text-2xl font-semibold">Appointments</h1>
                        <p className="text-sm text-muted-foreground">
                            System-wide appointment monitoring across patients,
                            doctors, and clinics.
                        </p>
                    </div>
                    <Form
                        {...admin.appointments.index.form()}
                        className="flex gap-2"
                    >
                        <select
                            name="status"
                            defaultValue={filters.status}
                            className="h-9 rounded-md border bg-background px-3 text-sm"
                            aria-label="Appointment status"
                        >
                            {statuses.map((status) => (
                                <option key={status} value={status}>
                                    {status === ''
                                        ? 'All statuses'
                                        : status.replaceAll('_', ' ')}
                                </option>
                            ))}
                        </select>
                        <Button type="submit" variant="outline">
                            <Filter />
                            Filter
                        </Button>
                    </Form>
                </div>

                {appointments.length === 0 ? (
                    <EmptyState title="No appointments match the current filter." />
                ) : (
                    <div className="overflow-x-auto rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                        <table className="w-full min-w-[920px] text-left text-sm">
                            <thead className="bg-muted/60 text-muted-foreground">
                                <tr>
                                    <th className="px-4 py-3 font-medium">
                                        Patient
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Doctor
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Request
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Scheduled
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Clinic
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {appointments.map((appointment) => (
                                    <tr
                                        key={appointment.id}
                                        className="border-t"
                                    >
                                        <td className="px-4 py-3 align-top">
                                            <div className="font-medium">
                                                {appointment.patient.name}
                                            </div>
                                            <div className="text-muted-foreground">
                                                {appointment.patient.email}
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <div className="font-medium">
                                                {appointment.doctor.name}
                                            </div>
                                            <div className="text-muted-foreground">
                                                {appointment.doctor.email}
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <div>
                                                {formatDateTimeParts(
                                                    appointment.requested_date,
                                                    appointment.requested_time,
                                                )}
                                            </div>
                                            <div className="max-w-64 text-muted-foreground">
                                                {appointment.reason_for_visit}
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            {appointment.scheduled_date ? (
                                                formatDateTimeParts(
                                                    appointment.scheduled_date,
                                                    appointment.scheduled_time,
                                                )
                                            ) : (
                                                <span className="text-muted-foreground">
                                                    Not set
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            {appointment.clinic?.name ??
                                                'No clinic'}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <StatusBadge
                                                status={appointment.status}
                                            />
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </>
    );
}

AdminAppointments.layout = {
    breadcrumbs: [
        { title: 'Admin', href: admin.dashboard() },
        { title: 'Appointments', href: admin.appointments.index() },
    ],
};
