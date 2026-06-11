import { Head } from '@inertiajs/react';
import { CalendarDays, Clock, Pill } from 'lucide-react';
import type { ReactNode } from 'react';
import { StatCard } from '@/components/healmate/stat-card';
import { StatusBadge } from '@/components/healmate/status-badge';
import { formatDate, formatDateTimeParts, formatTime } from '@/lib/utils';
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
    frequency_type: string;
    times_per_day: number;
    specific_times: string[];
    start_date: string;
    end_date: string;
    duration_days: number | null;
    meal_instruction: string;
    route: string;
    special_instructions: string | null;
    possible_side_effects_note: string | null;
    schedules: Schedule[];
};

type Prescription = {
    id: number;
    diagnosis: string | null;
    general_instructions: string | null;
    follow_up_date: string | null;
    status: string;
    items: Item[];
    doctor?: { name: string };
};

type Adherence = {
    total_scheduled: number;
    total_taken: number;
    total_missed: number;
    total_skipped: number;
    adherence_percentage: number;
    note: string;
};

const frequencyLabels: Record<string, string> = {
    once_daily: 'Once a day',
    twice_daily: 'Twice a day',
    three_times_daily: 'Three times a day',
    every_6_hours: 'Every 6 hours',
    every_8_hours: 'Every 8 hours',
    custom: 'Custom schedule',
};

const mealLabels: Record<string, string> = {
    before_meal: 'Before meal',
    after_meal: 'After meal',
    with_meal: 'With meal',
    no_instruction: 'No meal instruction',
};

const routeLabels: Record<string, string> = {
    oral: 'Oral',
    topical: 'Topical',
    injection: 'Injection',
    inhalation: 'Inhalation',
    other: 'Other',
};

function formatFrequency(value: string): string {
    return frequencyLabels[value] ?? value.replaceAll('_', ' ');
}

function medicineLabel(item: Item): string {
    return [item.medicine_name, item.medicine_strength].filter(Boolean).join(' ');
}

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
                    <h1 className="text-2xl font-semibold">Prescription</h1>
                    <StatusBadge status={prescription.status} />
                </div>

                <section className="grid gap-3 rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                    <div className="grid gap-1">
                        <h2 className="font-medium">Clinical Details</h2>
                        <p className="text-sm text-muted-foreground">
                            {prescription.doctor?.name ?? 'Doctor'} - Follow-up{' '}
                            {formatDate(prescription.follow_up_date, 'not set')}
                        </p>
                    </div>
                    {prescription.diagnosis && (
                        <div className="text-sm">
                            <span className="font-medium">Diagnosis: </span>
                            {prescription.diagnosis}
                        </div>
                    )}
                    {prescription.general_instructions && (
                        <div className="text-sm">
                            <span className="font-medium">
                                General instructions:{' '}
                            </span>
                            {prescription.general_instructions}
                        </div>
                    )}
                </section>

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
                            <div className="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                                <div>
                                    <h2 className="flex items-center gap-2 font-semibold">
                                        <Pill className="size-4" />
                                        {medicineLabel(item)}
                                    </h2>
                                    <p className="text-sm text-muted-foreground">
                                        {item.dosage_amount}
                                    </p>
                                </div>
                                <div className="grid gap-1 text-sm text-muted-foreground md:text-right">
                                    <span>
                                        {formatDate(item.start_date)} to{' '}
                                        {formatDate(item.end_date)}
                                    </span>
                                    <span>
                                        {item.duration_days ?? item.schedules.length}{' '}
                                        day
                                        {(item.duration_days ??
                                            item.schedules.length) === 1
                                            ? ''
                                            : 's'}
                                    </span>
                                </div>
                            </div>

                            <div className="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                                <DetailTile
                                    icon={<Clock className="size-4" />}
                                    label="Frequency"
                                    value={`${formatFrequency(
                                        item.frequency_type,
                                    )} (${item.times_per_day} ${
                                        item.times_per_day === 1
                                            ? 'time'
                                            : 'times'
                                    } daily)`}
                                />
                                <DetailTile
                                    icon={<Clock className="size-4" />}
                                    label="Intake times"
                                    value={item.specific_times
                                        .map((time) => formatTime(time))
                                        .join(', ')}
                                />
                                <DetailTile
                                    icon={<Pill className="size-4" />}
                                    label="Route"
                                    value={routeLabels[item.route] ?? item.route}
                                />
                                <DetailTile
                                    icon={<CalendarDays className="size-4" />}
                                    label="Meal"
                                    value={
                                        mealLabels[item.meal_instruction] ??
                                        item.meal_instruction
                                    }
                                />
                            </div>

                            {(item.special_instructions ||
                                item.possible_side_effects_note) && (
                                <div className="mt-4 grid gap-3 md:grid-cols-2">
                                    {item.special_instructions && (
                                        <div className="rounded-md border bg-background/70 p-3 text-sm">
                                            <div className="font-medium">
                                                Medicine instructions
                                            </div>
                                            <p className="text-muted-foreground">
                                                {item.special_instructions}
                                            </p>
                                        </div>
                                    )}
                                    {item.possible_side_effects_note && (
                                        <div className="rounded-md border bg-background/70 p-3 text-sm">
                                            <div className="font-medium">
                                                Side effects note
                                            </div>
                                            <p className="text-muted-foreground">
                                                {
                                                    item.possible_side_effects_note
                                                }
                                            </p>
                                        </div>
                                    )}
                                </div>
                            )}

                            <div className="mt-4">
                                <h3 className="text-sm font-medium">
                                    Generated Schedule
                                </h3>
                                <div className="mt-2 grid grid-cols-[repeat(auto-fit,minmax(210px,1fr))] gap-2">
                                    {item.schedules.map((schedule) => (
                                        <div
                                            key={schedule.id}
                                            className="flex items-center justify-between gap-2 rounded-md border bg-background/70 p-3 text-sm"
                                        >
                                            <span>
                                                {formatDateTimeParts(
                                                    schedule.scheduled_date,
                                                    schedule.scheduled_time,
                                                )}
                                            </span>
                                            <StatusBadge
                                                status={schedule.status}
                                            />
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </section>
                    ))}
                </div>
            </div>
        </>
    );
}

function DetailTile({
    icon,
    label,
    value,
}: {
    icon: ReactNode;
    label: string;
    value: string;
}) {
    return (
        <div className="rounded-md border bg-background/70 p-3 text-sm">
            <div className="flex items-center gap-2 text-muted-foreground">
                {icon}
                {label}
            </div>
            <div className="mt-1 font-medium">{value}</div>
        </div>
    );
}

PrescriptionDetail.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Prescriptions', href: patient.prescriptions.index() },
    ],
};
