import { Head, Link } from '@inertiajs/react';
import { CalendarClock } from 'lucide-react';
import {
    ChartCard,
    StatusBarChart,
    StatusPieChart,
    TrendLineChart,
} from '@/components/healmate/analytics-charts';
import type { ChartDatum } from '@/components/healmate/analytics-charts';
import { EmptyState } from '@/components/healmate/empty-state';
import { PageHeader } from '@/components/healmate/page-header';
import { RoleCalendar } from '@/components/healmate/role-calendar';
import type { CalendarEvent } from '@/components/healmate/role-calendar';
import { StatCard } from '@/components/healmate/stat-card';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { formatDateTimeParts } from '@/lib/utils';
import doctor from '@/routes/doctor';

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    patient: { name: string };
};

type Log = {
    id: number;
    status: string;
    medicine_schedule?: { medicine_name_snapshot: string };
};

type Props = {
    todayAppointments: Appointment[];
    pendingAppointments: Appointment[];
    recentLogs: Log[];
    appointmentStatusBreakdown: ChartDatum[];
    appointmentTrend: ChartDatum[];
    adherenceBreakdown: ChartDatum[];
    calendarEvents: CalendarEvent[];
};

export default function DoctorDashboard({
    todayAppointments,
    pendingAppointments,
    recentLogs,
    appointmentStatusBreakdown,
    appointmentTrend,
    adherenceBreakdown,
    calendarEvents,
}: Props) {
    return (
        <>
            <Head title="Doctor Dashboard" />
            <div className="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 md:p-6">
                <PageHeader
                    title="Doctor Dashboard"
                    description="Review requests, manage consultations, and monitor patient-reported medication adherence."
                    actions={
                        <Button asChild variant="outline">
                            <Link href={doctor.appointments.index()}>
                                <CalendarClock />
                                Appointments
                            </Link>
                        </Button>
                    }
                />

                <div className="grid gap-4 md:grid-cols-3">
                    <StatCard
                        label="Today"
                        value={todayAppointments.length}
                        description="Appointments scheduled for today"
                    />
                    <StatCard
                        label="Pending requests"
                        value={pendingAppointments.length}
                        trend={{
                            value: pendingAppointments.length,
                            label: 'Awaiting approval or reschedule',
                            direction:
                                pendingAppointments.length > 0
                                    ? 'down'
                                    : 'neutral',
                        }}
                    />
                    <StatCard
                        label="Recent adherence logs"
                        value={recentLogs.length}
                        description="Latest patient medicine updates"
                    />
                </div>

                <div className="grid gap-4">
                    <RoleCalendar
                        title="Appointment Calendar"
                        description="Consultations, checkups, and follow-up requests for this month."
                        events={calendarEvents}
                    />
                    <section className="rounded-lg border border-sky-100/80 bg-white shadow-sm shadow-sky-100/60 dark:border-sky-950 dark:bg-card dark:shadow-none">
                        <div className="border-b px-4 py-3">
                            <h2 className="font-medium">Pending Requests</h2>
                            <p className="text-sm text-muted-foreground">
                                Requests that still need a response.
                            </p>
                        </div>
                        <div className="grid gap-3 p-4">
                            {pendingAppointments.length === 0 ? (
                                <EmptyState title="No pending appointment requests." />
                            ) : (
                                pendingAppointments.map((appointment) => (
                                    <div
                                        key={appointment.id}
                                        className="flex flex-wrap items-center justify-between gap-3 rounded-lg border bg-muted/20 p-3"
                                    >
                                        <div className="min-w-0">
                                            <div className="truncate font-medium">
                                                {appointment.patient.name}
                                            </div>
                                            <div className="text-sm text-muted-foreground">
                                                {formatDateTimeParts(
                                                    appointment.requested_date,
                                                    appointment.requested_time,
                                                )}
                                            </div>
                                        </div>
                                        <StatusBadge
                                            status={appointment.status}
                                        />
                                    </div>
                                ))
                            )}
                        </div>
                    </section>
                </div>

                <div className="grid gap-4 xl:grid-cols-3">
                    <ChartCard
                        title="Appointment Activity"
                        description="Requests over the last 7 days."
                        className="xl:col-span-2"
                    >
                        <TrendLineChart data={appointmentTrend} />
                    </ChartCard>
                    <ChartCard
                        title="Appointment Status"
                        description="Your appointment workload by status."
                    >
                        <StatusPieChart data={appointmentStatusBreakdown} />
                    </ChartCard>
                </div>

                <ChartCard
                    title="Patient Adherence"
                    description="Medicine schedules linked to your prescriptions."
                >
                    <StatusBarChart data={adherenceBreakdown} />
                </ChartCard>
            </div>
        </>
    );
}

DoctorDashboard.layout = {
    breadcrumbs: [{ title: 'Doctor', href: doctor.dashboard() }],
};
