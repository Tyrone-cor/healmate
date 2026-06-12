import { Head, Link } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import {
    ChartCard,
    StatusBarChart,
    StatusPieChart,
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
import admin from '@/routes/admin';

type Doctor = {
    id: number;
    specialty: string;
    prc_license_number: string;
    verification_status: string;
    user: { name: string; email: string };
};

type Props = {
    stats: Record<string, number>;
    pendingDoctors: Doctor[];
    appointmentStatusBreakdown: ChartDatum[];
    userRoleBreakdown: ChartDatum[];
    appointmentTrend: ChartDatum[];
    calendarEvents: CalendarEvent[];
};

export default function AdminDashboard({
    stats,
    pendingDoctors,
    appointmentStatusBreakdown,
    userRoleBreakdown,
    appointmentTrend,
    calendarEvents,
}: Props) {
    return (
        <>
            <Head title="Admin Dashboard" />
            <div className="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 md:p-6">
                <PageHeader
                    title="Admin Dashboard"
                    description="System health, user activity, doctor verification, appointments, and prescription volume."
                    actions={
                        <Button asChild variant="outline">
                            <Link href={admin.doctorVerifications.index()}>
                                <ShieldCheck />
                                Review doctors
                            </Link>
                        </Button>
                    }
                />

                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <StatCard
                        label="Users"
                        value={stats.total_users}
                        description="Registered platform accounts"
                    />
                    <StatCard
                        label="Patients"
                        value={stats.total_patients}
                        description="Patient role accounts"
                    />
                    <StatCard
                        label="Doctors"
                        value={stats.total_doctors}
                        description="Doctor role accounts"
                    />
                    <StatCard
                        label="Pending verification"
                        value={stats.pending_doctor_verifications}
                        trend={{
                            value: stats.pending_doctor_verifications,
                            label: 'Needs admin review',
                            direction:
                                stats.pending_doctor_verifications > 0
                                    ? 'down'
                                    : 'neutral',
                        }}
                    />
                    <StatCard
                        label="Appointments"
                        value={stats.total_appointments}
                        description="All appointment records"
                    />
                    <StatCard
                        label="Appointments today"
                        value={stats.appointments_today}
                        description="Requests scheduled for today"
                    />
                    <StatCard
                        label="Active prescriptions"
                        value={stats.active_prescriptions}
                        description="Currently active care plans"
                    />
                </div>

                <RoleCalendar
                    title="System Calendar"
                    description="Overall appointments, important schedules, and platform activity for the current month."
                    events={calendarEvents}
                />

                <div className="grid gap-4 xl:grid-cols-3">
                    <ChartCard
                        title="Appointment Trend"
                        description="Platform appointments over the last 7 days."
                        className="xl:col-span-2"
                    >
                        <TrendAreaChart data={appointmentTrend} />
                    </ChartCard>
                    <ChartCard
                        title="User Roles"
                        description="Distribution of active user roles."
                    >
                        <StatusPieChart data={userRoleBreakdown} />
                    </ChartCard>
                </div>

                <ChartCard
                    title="Appointment Status"
                    description="System-wide appointment state breakdown."
                >
                    <StatusBarChart data={appointmentStatusBreakdown} />
                </ChartCard>

                <section className="rounded-lg border border-sky-100/80 bg-white shadow-sm shadow-sky-100/60 dark:border-sky-950 dark:bg-card dark:shadow-none">
                    <div className="border-b px-4 py-3">
                        <h2 className="font-medium">Pending Doctors</h2>
                        <p className="text-sm text-muted-foreground">
                            Verification requests ordered by most recent.
                        </p>
                    </div>
                    {pendingDoctors.length === 0 ? (
                        <div className="p-4">
                            <EmptyState title="No pending verification requests." />
                        </div>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-muted/60 text-muted-foreground">
                                    <tr>
                                        <th className="px-4 py-3 font-medium">
                                            Doctor
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Specialty
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            PRC License
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {pendingDoctors.map((doctor) => (
                                        <tr
                                            key={doctor.id}
                                            className="border-t"
                                        >
                                            <td className="px-4 py-3">
                                                <div className="font-medium">
                                                    {doctor.user.name}
                                                </div>
                                                <div className="text-muted-foreground">
                                                    {doctor.user.email}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {doctor.specialty}
                                            </td>
                                            <td className="px-4 py-3">
                                                {doctor.prc_license_number}
                                            </td>
                                            <td className="px-4 py-3">
                                                <StatusBadge
                                                    status={
                                                        doctor.verification_status
                                                    }
                                                />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'Admin', href: admin.dashboard() }],
};
