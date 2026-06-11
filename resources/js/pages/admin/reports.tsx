import { Head } from '@inertiajs/react';
import { StatCard } from '@/components/healmate/stat-card';
import { StatusBadge } from '@/components/healmate/status-badge';
import admin from '@/routes/admin';

type GroupedTotal = {
    status: string;
    total: number;
};

type Props = {
    metrics: Record<string, number>;
    appointmentsByStatus: GroupedTotal[];
    medicineByStatus: GroupedTotal[];
};

export default function AdminReports({
    metrics,
    appointmentsByStatus,
    medicineByStatus,
}: Props) {
    return (
        <>
            <Head title="Reports" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Reports</h1>
                    <p className="text-sm text-muted-foreground">
                        High-level platform usage and adherence indicators.
                    </p>
                </div>

                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Users" value={metrics.users} />
                    <StatCard
                        label="Appointments"
                        value={metrics.appointments}
                    />
                    <StatCard
                        label="Completed appointments"
                        value={metrics.completed_appointments}
                    />
                    <StatCard
                        label="Active prescriptions"
                        value={metrics.active_prescriptions}
                    />
                    <StatCard
                        label="Medicine schedules"
                        value={metrics.medicine_schedules}
                    />
                    <StatCard
                        label="Reported taken"
                        value={metrics.reported_taken}
                    />
                    <StatCard
                        label="Reported adherence"
                        value={`${metrics.reported_adherence}%`}
                    />
                </div>

                <div className="grid gap-4 xl:grid-cols-2">
                    <StatusBreakdown
                        title="Appointments by Status"
                        rows={appointmentsByStatus}
                    />
                    <StatusBreakdown
                        title="Medicine by Status"
                        rows={medicineByStatus}
                    />
                </div>
            </div>
        </>
    );
}

function StatusBreakdown({
    title,
    rows,
}: {
    title: string;
    rows: GroupedTotal[];
}) {
    return (
        <section className="rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
            <div className="border-b px-4 py-3">
                <h2 className="font-medium">{title}</h2>
            </div>
            <div className="divide-y">
                {rows.map((row) => (
                    <div
                        key={row.status}
                        className="flex items-center justify-between gap-4 p-4 text-sm"
                    >
                        <StatusBadge status={row.status} />
                        <span className="text-lg font-semibold">
                            {row.total}
                        </span>
                    </div>
                ))}
            </div>
        </section>
    );
}

AdminReports.layout = {
    breadcrumbs: [
        { title: 'Admin', href: admin.dashboard() },
        { title: 'Reports', href: admin.reports.index() },
    ],
};
