import { Head, Link } from '@inertiajs/react';
import { CalendarPlus, Pill } from 'lucide-react';
import {
    ChartCard,
    StatusBarChart,
    TrendAreaChart,
} from '@/components/healmate/analytics-charts';
import type { ChartDatum } from '@/components/healmate/analytics-charts';
import { EmptyState } from '@/components/healmate/empty-state';
import { PageHeader } from '@/components/healmate/page-header';
import { RoleCalendar } from '@/components/healmate/role-calendar';
import type { CalendarEvent } from '@/components/healmate/role-calendar';
import { StatCard } from '@/components/healmate/stat-card';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { formatTime } from '@/lib/utils';
import patient from '@/routes/patient';

type Appointment = {
    id: number;
    status: string;
    requested_date: string;
    requested_time: string;
    doctor: { name: string };
};

type Schedule = {
    id: number;
    scheduled_time: string;
    medicine_name_snapshot: string;
    status: string;
};

type Props = {
    upcomingAppointments: Appointment[];
    todaySchedules: Schedule[];
    recentPrescriptions: unknown[];
    medicineStatusBreakdown: ChartDatum[];
    medicineTrend: ChartDatum[];
    appointmentTrend: ChartDatum[];
    calendarEvents: CalendarEvent[];
};

export default function PatientDashboard({
    upcomingAppointments,
    todaySchedules,
    recentPrescriptions,
    medicineStatusBreakdown,
    medicineTrend,
    appointmentTrend,
    calendarEvents,
}: Props) {
    const completedDoses = todaySchedules.filter(
        (schedule) => schedule.status === 'taken',
    ).length;
    const missedDoses = todaySchedules.filter(
        (schedule) => schedule.status === 'missed',
    ).length;

    return (
        <>
            <Head title="Patient Dashboard" />
            <div className="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 md:p-6">
                <PageHeader
                    title="Patient Dashboard"
                    description="Upcoming appointments, today's medicine schedule, adherence trends, and care instructions."
                    actions={
                        <>
                            <Button asChild variant="outline">
                                <Link href={patient.appointments.index()}>
                                    <CalendarPlus />
                                    Book appointment
                                </Link>
                            </Button>
                            <Button asChild>
                                <Link href={patient.medicines.today()}>
                                    <Pill />
                                    Today&apos;s medicines
                                </Link>
                            </Button>
                        </>
                    }
                />

                <div className="grid gap-4 md:grid-cols-3">
                    <StatCard
                        label="Upcoming appointments"
                        value={upcomingAppointments.length}
                        description="Pending, approved, and rescheduled visits"
                    />
                    <StatCard
                        label="Today's doses"
                        value={todaySchedules.length}
                        trend={{
                            value: completedDoses,
                            label: `${missedDoses} missed today`,
                            direction:
                                missedDoses > 0
                                    ? 'down'
                                    : completedDoses > 0
                                      ? 'up'
                                      : 'neutral',
                        }}
                    />
                    <StatCard
                        label="Recent prescriptions"
                        value={recentPrescriptions.length}
                        description="Latest doctor medication instructions"
                    />
                </div>

                <div className="grid gap-4">
                    <RoleCalendar
                        title="Medication Calendar"
                        description="Missed, completed, and upcoming medicine schedules for this month."
                        events={calendarEvents}
                    />
                    <section className="rounded-lg border border-sky-100/80 bg-white shadow-sm shadow-sky-100/60 dark:border-sky-950 dark:bg-card dark:shadow-none">
                        <div className="border-b px-4 py-3">
                            <h2 className="font-medium">
                                Today&apos;s Medicines
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Intake times ordered by schedule.
                            </p>
                        </div>
                        <div className="grid gap-3 p-4">
                            {todaySchedules.length === 0 ? (
                                <EmptyState title="No medicine schedules for today." />
                            ) : (
                                todaySchedules.map((schedule) => (
                                    <div
                                        key={schedule.id}
                                        className="rounded-lg border bg-muted/20 p-4"
                                    >
                                        <div className="flex items-center justify-between gap-3">
                                            <div className="min-w-0">
                                                <div className="truncate font-medium">
                                                    {
                                                        schedule.medicine_name_snapshot
                                                    }
                                                </div>
                                                <div className="text-sm text-muted-foreground">
                                                    {formatTime(
                                                        schedule.scheduled_time,
                                                    )}
                                                </div>
                                            </div>
                                            <StatusBadge
                                                status={schedule.status}
                                            />
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </section>
                </div>

                <div className="grid gap-4 xl:grid-cols-3">
                    <ChartCard
                        title="7-day Medicine Load"
                        description="Scheduled doses for the next week."
                        className="xl:col-span-2"
                    >
                        <TrendAreaChart data={medicineTrend} />
                    </ChartCard>
                    <ChartCard
                        title="Medicine Status"
                        description="All medicine schedules by status."
                    >
                        <StatusBarChart data={medicineStatusBreakdown} />
                    </ChartCard>
                </div>

                <ChartCard
                    title="Appointment Requests"
                    description="Recent appointment booking activity."
                >
                    <TrendAreaChart data={appointmentTrend} />
                </ChartCard>
            </div>
        </>
    );
}

PatientDashboard.layout = {
    breadcrumbs: [{ title: 'Patient', href: patient.dashboard() }],
};
