import { Head, Link } from '@inertiajs/react';
import { FileText } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/utils';
import patient from '@/routes/patient';

type Prescription = {
    id: number;
    diagnosis: string | null;
    status: string;
    follow_up_date: string | null;
    doctor?: { name: string };
};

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
                                className="flex flex-col justify-between gap-3 rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 md:flex-row md:items-center dark:bg-card dark:shadow-none"
                            >
                                <div>
                                    <div className="font-medium">
                                        {prescription.diagnosis ??
                                            'Medication instructions'}
                                    </div>
                                    <div className="text-sm text-muted-foreground">
                                        {prescription.doctor?.name ?? 'Doctor'}{' '}
                                        - Follow-up{' '}
                                        {formatDate(
                                            prescription.follow_up_date,
                                            'not set',
                                        )}
                                    </div>
                                </div>
                                <div className="flex items-center gap-2">
                                    <StatusBadge status={prescription.status} />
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
