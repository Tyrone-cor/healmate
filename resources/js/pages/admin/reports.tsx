import { Head } from '@inertiajs/react';
import {
    ChartCard,
    StatusBarChart,
    StatusPieChart,
    TrendAreaChart,
    TrendLineChart,
} from '@/components/healmate/analytics-charts';
import type { ChartDatum } from '@/components/healmate/analytics-charts';
import { PageHeader } from '@/components/healmate/page-header';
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
    appointmentTrend: ChartDatum[];
    medicineTrend: ChartDatum[];
};

export default function AdminReports({
    metrics,
    appointmentsByStatus,
    medicineByStatus,
    appointmentTrend,
    medicineTrend,
}: Props) {
    const appointmentChartData =
        chartDataFromGroupedTotals(appointmentsByStatus);
    const medicineChartData = chartDataFromGroupedTotals(medicineByStatus);

    return (
        <>
            <Head title="Reports" />
            <div className="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 md:p-6">
                <PageHeader
                    title="Reports"
                    description="High-level platform usage, appointment activity, and medication adherence indicators."
                />

                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <StatCard
                        label="Users"
                        value={metrics.users}
                        description="Registered accounts"
                    />
                    <StatCard
                        label="Appointments"
                        value={metrics.appointments}
                        description="Total appointment records"
                    />
                    <StatCard
                        label="Completed appointments"
                        value={metrics.completed_appointments}
                        description="Closed consultations"
                    />
                    <StatCard
                        label="Active prescriptions"
                        value={metrics.active_prescriptions}
                        description="Active treatment plans"
                    />
                    <StatCard
                        label="Medicine schedules"
                        value={metrics.medicine_schedules}
                        description="Generated dose schedules"
                    />
                    <StatCard
                        label="Reported taken"
                        value={metrics.reported_taken}
                        description="Schedules marked as taken"
                    />
                    <StatCard
                        label="Reported adherence"
                        value={`${metrics.reported_adherence}%`}
                        trend={{
                            value: `${metrics.reported_adherence}%`,
                            label: 'Taken schedules divided by total schedules',
                            direction:
                                metrics.reported_adherence >= 80
                                    ? 'up'
                                    : metrics.reported_adherence >= 50
                                      ? 'neutral'
                                      : 'down',
                        }}
                    />
                </div>

                <div className="grid gap-4 xl:grid-cols-2">
                    <ChartCard
                        title="Appointment Trend"
                        description="Appointment requests over the last 14 days."
                    >
                        <TrendAreaChart data={appointmentTrend} />
                    </ChartCard>
                    <ChartCard
                        title="Medicine Schedule Trend"
                        description="Medicine schedules generated over the last 14 days."
                    >
                        <TrendLineChart data={medicineTrend} />
                    </ChartCard>
                </div>

                <div className="grid gap-4 xl:grid-cols-2">
                    <ChartCard
                        title="Appointments by Status"
                        description="System-wide appointment state distribution."
                    >
                        <StatusPieChart data={appointmentChartData} />
                    </ChartCard>
                    <ChartCard
                        title="Medicine by Status"
                        description="Medication schedule outcomes by status."
                    >
                        <StatusBarChart data={medicineChartData} />
                    </ChartCard>
                </div>

                <div className="grid gap-4 xl:grid-cols-2">
                    <StatusBreakdown
                        title="Appointment Status Details"
                        rows={appointmentsByStatus}
                    />
                    <StatusBreakdown
                        title="Medicine Status Details"
                        rows={medicineByStatus}
                    />
                </div>
            </div>
        </>
    );
}

function chartDataFromGroupedTotals(rows: GroupedTotal[]): ChartDatum[] {
    return rows.map((row) => ({
        name: row.status.replaceAll('_', ' '),
        status: row.status,
        total: row.total,
    }));
}

function StatusBreakdown({
    title,
    rows,
}: {
    title: string;
    rows: GroupedTotal[];
}) {
    return (
        <section className="rounded-lg border border-sky-100/80 bg-white shadow-sm shadow-sky-100/60 dark:border-sky-950 dark:bg-card dark:shadow-none">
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
