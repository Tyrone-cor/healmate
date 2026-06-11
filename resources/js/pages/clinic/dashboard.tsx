import { Head } from '@inertiajs/react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { formatDateTimeParts } from '@/lib/utils';
import clinic from '@/routes/clinic';

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    patient: { name: string };
    doctor: { name: string };
    clinic?: { name: string };
};

export default function ClinicDashboard({
    appointments,
}: {
    appointments: Appointment[];
}) {
    return (
        <>
            <Head title="Clinic Dashboard" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Clinic Dashboard</h1>
                    <p className="text-sm text-muted-foreground">
                        Clinic-related appointment records for staff
                        coordination.
                    </p>
                </div>

                {appointments.length === 0 ? (
                    <EmptyState title="No clinic appointments available." />
                ) : (
                    <div className="overflow-x-auto rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-muted/60 text-muted-foreground">
                                <tr>
                                    <th className="px-4 py-3 font-medium">
                                        Patient
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Doctor
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Date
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
                                        <td className="px-4 py-3">
                                            {appointment.patient.name}
                                        </td>
                                        <td className="px-4 py-3">
                                            {appointment.doctor.name}
                                        </td>
                                        <td className="px-4 py-3">
                                            {formatDateTimeParts(
                                                appointment.requested_date,
                                                appointment.requested_time,
                                            )}
                                        </td>
                                        <td className="px-4 py-3">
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

ClinicDashboard.layout = {
    breadcrumbs: [{ title: 'Clinic', href: clinic.dashboard() }],
};
