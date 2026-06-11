import { Head, Link } from '@inertiajs/react';
import { FileText } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { formatDate, formatTime } from '@/lib/utils';
import patient from '@/routes/patient';

type PrescriptionItem = {
    id: number;
    medicine_name: string;
    medicine_strength: string | null;
    dosage_amount: string;
    frequency_type: string;
    specific_times: string[];
    start_date: string;
    end_date: string;
};

type Prescription = {
    id: number;
    diagnosis: string | null;
    status: string;
    follow_up_date: string | null;
    doctor?: { name: string };
    items: PrescriptionItem[];
};

const frequencyLabels: Record<string, string> = {
    once_daily: 'Once a day',
    twice_daily: 'Twice a day',
    three_times_daily: 'Three times a day',
    every_6_hours: 'Every 6 hours',
    every_8_hours: 'Every 8 hours',
    custom: 'Custom schedule',
};

function formatFrequency(value: string): string {
    return frequencyLabels[value] ?? value.replaceAll('_', ' ');
}

function medicineLabel(item: PrescriptionItem): string {
    return [item.medicine_name, item.medicine_strength].filter(Boolean).join(' ');
}

export default function PatientPrescriptions({
    prescriptions,
}: {
    prescriptions: Prescription[];
}) {
    return (
        <>
            <Head title="My Prescriptions" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">My Prescriptions</h1>
                    <p className="text-sm text-muted-foreground">
                        Medication instructions and generated schedules from
                        completed consultations.
                    </p>
                </div>

                {prescriptions.length === 0 ? (
                    <EmptyState title="No prescriptions yet." />
                ) : (
                    <div className="grid gap-3">
                        {prescriptions.map((prescription) => (
                            <section
                                key={prescription.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                                    <div className="grid gap-3">
                                        <div>
                                            <div className="font-medium">
                                                Prescription
                                                {prescription.diagnosis
                                                    ? ` for ${prescription.diagnosis}`
                                                    : ''}
                                            </div>
                                            <div className="text-sm text-muted-foreground">
                                                {prescription.doctor?.name ??
                                                    'Doctor'}{' '}
                                                - Follow-up{' '}
                                                {formatDate(
                                                    prescription.follow_up_date,
                                                    'not set',
                                                )}
                                            </div>
                                        </div>

                                        <div className="grid gap-2">
                                            {prescription.items.map((item) => (
                                                <div
                                                    key={item.id}
                                                    className="rounded-md border bg-background/70 p-3 text-sm"
                                                >
                                                    <div className="font-medium">
                                                        {medicineLabel(item)}
                                                    </div>
                                                    <div className="text-muted-foreground">
                                                        {item.dosage_amount} -{' '}
                                                        {formatFrequency(
                                                            item.frequency_type,
                                                        )}{' '}
                                                        at{' '}
                                                        {item.specific_times
                                                            .map((time) =>
                                                                formatTime(
                                                                    time,
                                                                ),
                                                            )
                                                            .join(', ')}
                                                    </div>
                                                    <div className="text-muted-foreground">
                                                        {formatDate(
                                                            item.start_date,
                                                        )}{' '}
                                                        to{' '}
                                                        {formatDate(
                                                            item.end_date,
                                                        )}
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    </div>

                                    <div className="flex items-center gap-2">
                                        <StatusBadge
                                            status={prescription.status}
                                        />
                                        <Button asChild size="sm" variant="outline">
                                            <Link
                                                href={patient.prescriptions.show(
                                                    prescription.id,
                                                )}
                                            >
                                                <FileText />
                                                Details
                                            </Link>
                                        </Button>
                                    </div>
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

PatientPrescriptions.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Prescriptions', href: patient.prescriptions.index() },
    ],
};
