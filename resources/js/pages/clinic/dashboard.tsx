import { Head } from '@inertiajs/react';
import {
    ChartCard,
    StatusBarChart,
} from '@/components/healmate/analytics-charts';
import type { ChartDatum } from '@/components/healmate/analytics-charts';
import { EmptyState } from '@/components/healmate/empty-state';
import { PageHeader } from '@/components/healmate/page-header';
import { RoleCalendar } from '@/components/healmate/role-calendar';
import type { CalendarEvent } from '@/components/healmate/role-calendar';
import { StatCard } from '@/components/healmate/stat-card';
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
    appointmentStatusBreakdown,
    calendarEvents,
}: {
    appointments: Appointment[];
    appointmentStatusBreakdown: ChartDatum[];
    calendarEvents: CalendarEvent[];
}) {
    return (
        <>
            <Head title="Clinic Dashboard" />
            <div className="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 md:p-6">
                <PageHeader
                    title="Clinic Dashboard"
                    description="Clinic appointment records, daily coordination, and appointment status visibility."
                />

                <div className="grid gap-4 md:grid-cols-3">
                    <StatCard
                        label="Clinic appointments"
                        value={appointments.length}
                        description="Latest appointment records"
                    />
                    <StatCard
                        label="Scheduled this month"
                        value={calendarEvents.length}
                        description="Appointments on the clinic calendar"
                    />
                    <StatCard
                        label="Status groups"
                        value={appointmentStatusBreakdown.length}
                        description="Distinct appointment states"
                    />
                </div>

                <RoleCalendar
                    title="Clinic Schedule"
                    description="Clinic appointments and coordination activity for this month."
                    events={calendarEvents}
                />

                <ChartCard
                    title="Clinic Appointment Status"
                    description="Status distribution for appointments assigned to your clinics."
                >
                    <StatusBarChart data={appointmentStatusBreakdown} />
                </ChartCard>

                {appointments.length === 0 ? (
                    <EmptyState title="No clinic appointments available." />
                ) : (
                    <div className="overflow-x-auto rounded-lg border border-sky-100/80 bg-white shadow-sm shadow-sky-100/60 dark:border-sky-950 dark:bg-card dark:shadow-none">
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
