import { Head, Link } from '@inertiajs/react';
import { CalendarPlus, Pill } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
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
};

export default function PatientDashboard({
    upcomingAppointments,
    todaySchedules,
    recentPrescriptions,
}: Props) {
    return (
        <>
            <Head title="Patient Dashboard" />
            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                    <div>
                        <h1 className="text-2xl font-semibold">
                            Patient Dashboard
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Upcoming appointments, today&apos;s medicine
                            schedule, and recent instructions.
                        </p>
                    </div>
                    <div className="flex gap-2">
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
                    </div>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    <StatCard
                        label="Upcoming appointments"
                        value={upcomingAppointments.length}
                    />
                    <StatCard
                        label="Today's doses"
                        value={todaySchedules.length}
                    />
                    <StatCard
                        label="Recent prescriptions"
                        value={recentPrescriptions.length}
                    />
                </div>

                <section className="grid gap-3">
                    <h2 className="font-medium">Today&apos;s Medicines</h2>
                    {todaySchedules.length === 0 ? (
                        <EmptyState title="No medicine schedules for today." />
                    ) : (
                        <div className="grid gap-3 md:grid-cols-2">
                            {todaySchedules.map((schedule) => (
                                <div
                                    key={schedule.id}
                                    className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                                >
                                    <div className="flex items-center justify-between gap-3">
                                        <div>
                                            <div className="font-medium">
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
                                        <StatusBadge status={schedule.status} />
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

PatientDashboard.layout = {
    breadcrumbs: [{ title: 'Patient', href: patient.dashboard() }],
};
