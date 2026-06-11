import { Head } from '@inertiajs/react';
import { StatCard } from '@/components/healmate/stat-card';
import { StatusBadge } from '@/components/healmate/status-badge';
import { formatDateTimeParts, formatTime } from '@/lib/utils';
import patient from '@/routes/patient';

type Schedule = {
    id: number;
    scheduled_date: string;
    scheduled_time: string;
    status: string;
    medicine_name_snapshot: string;
};

type Item = {
    id: number;
    medicine_name: string;
    medicine_strength: string | null;
    dosage_amount: string;
    specific_times: string[];
    schedules: Schedule[];
};

type Prescription = {
    id: number;
    diagnosis: string | null;
    general_instructions: string | null;
    status: string;
    items: Item[];
};

type Adherence = {
    total_scheduled: number;
    total_taken: number;
    total_missed: number;
    total_skipped: number;
    adherence_percentage: number;
    note: string;
};

export default function PrescriptionDetail({
    prescription,
    adherence,
}: {
    prescription: Prescription;
    adherence: Adherence;
}) {
    return (
        <>
            <Head title="Prescription Detail" />
            <div className="flex flex-col gap-5 p-4">
                <div className="flex flex-wrap items-center gap-3">
                    <h1 className="text-2xl font-semibold">
                        {prescription.diagnosis ?? 'Prescription'}
                    </h1>
                    <StatusBadge status={prescription.status} />
                </div>
                {prescription.general_instructions && (
                    <p className="rounded-lg border bg-white p-4 text-sm shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                        {prescription.general_instructions}
                    </p>
                )}

                <div className="grid gap-4 md:grid-cols-4">
                    <StatCard
                        label="Scheduled"
                        value={adherence.total_scheduled}
                    />
                    <StatCard label="Taken" value={adherence.total_taken} />
                    <StatCard label="Missed" value={adherence.total_missed} />
                    <StatCard
                        label="Adherence"
                        value={`${adherence.adherence_percentage}%`}
                    />
                </div>
                <p className="text-sm text-muted-foreground">
                    {adherence.note}
                </p>

                <div className="grid gap-4">
                    {prescription.items.map((item) => (
                        <section
                            key={item.id}
                            className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                        >
                            <h2 className="font-semibold">
                                {item.medicine_name} {item.medicine_strength}
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                {item.dosage_amount} at{' '}
                                {item.specific_times
                                    .map((time) => formatTime(time))
                                    .join(', ')}
                            </p>
                            <div className="mt-3 grid gap-2 md:grid-cols-2 xl:grid-cols-3">
                                {item.schedules.slice(0, 12).map((schedule) => (
                                    <div
                                        key={schedule.id}
                                        className="flex items-center justify-between gap-2 rounded-lg border bg-background/70 p-3 text-sm"
                                    >
                                        <span>
                                            {formatDateTimeParts(
                                                schedule.scheduled_date,
                                                schedule.scheduled_time,
                                            )}
                                        </span>
                                        <StatusBadge status={schedule.status} />
                                    </div>
                                ))}
                            </div>
                        </section>
                    ))}
                </div>
            </div>
        </>
    );
}

PrescriptionDetail.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Prescriptions', href: patient.prescriptions.index() },
    ],
};
