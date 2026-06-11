import { Head, Link } from '@inertiajs/react';
import { CalendarClock } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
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
};

export default function DoctorDashboard({
    todayAppointments,
    pendingAppointments,
    recentLogs,
}: Props) {
    return (
        <>
            <Head title="Doctor Dashboard" />
            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                    <div>
                        <h1 className="text-2xl font-semibold">
                            Doctor Dashboard
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Review requests, today&apos;s appointments, and
                            patient-reported medication logs.
                        </p>
                    </div>
                    <Button asChild variant="outline">
                        <Link href={doctor.appointments.index()}>
                            <CalendarClock />
                            Appointments
                        </Link>
                    </Button>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    <StatCard label="Today" value={todayAppointments.length} />
                    <StatCard
                        label="Pending requests"
                        value={pendingAppointments.length}
                    />
                    <StatCard
                        label="Recent adherence logs"
                        value={recentLogs.length}
                    />
                </div>

                <section className="rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                    <div className="border-b px-4 py-3">
                        <h2 className="font-medium">Pending Requests</h2>
                    </div>
                    <div className="grid gap-3 p-4">
                        {pendingAppointments.length === 0 ? (
                            <EmptyState title="No pending appointment requests." />
                        ) : (
                            pendingAppointments.map((appointment) => (
                                <div
                                    key={appointment.id}
                                    className="flex flex-wrap items-center justify-between gap-3 rounded-lg border bg-background/70 p-3"
                                >
                                    <div>
                                        <div className="font-medium">
                                            {appointment.patient.name}
                                        </div>
                                        <div className="text-sm text-muted-foreground">
                                            {formatDateTimeParts(
                                                appointment.requested_date,
                                                appointment.requested_time,
                                            )}
                                        </div>
                                    </div>
                                    <StatusBadge status={appointment.status} />
                                </div>
                            ))
                        )}
                    </div>
                </section>
            </div>
        </>
    );
}

DoctorDashboard.layout = {
    breadcrumbs: [{ title: 'Doctor', href: doctor.dashboard() }],
};
