import { Head } from '@inertiajs/react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { formatDateTime } from '@/lib/utils';
import doctor from '@/routes/doctor';

type Prescription = {
    id: number;
    diagnosis: string | null;
    status: string;
    created_at: string;
    patient?: { name: string };
};

export default function DoctorPrescriptions({
    prescriptions,
}: {
    prescriptions: Prescription[];
}) {
    return (
        <>
            <Head title="Prescriptions" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Prescriptions</h1>
                    <p className="text-sm text-muted-foreground">
                        Digital medication instructions issued after completed
                        appointments.
                    </p>
                </div>
                {prescriptions.length === 0 ? (
                    <EmptyState title="No prescriptions created yet." />
                ) : (
                    <div className="overflow-x-auto rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-muted/60 text-muted-foreground">
                                <tr>
                                    <th className="px-4 py-3 font-medium">
                                        Patient
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Diagnosis
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Status
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Created
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {prescriptions.map((prescription) => (
                                    <tr
                                        key={prescription.id}
                                        className="border-t"
                                    >
                                        <td className="px-4 py-3">
                                            {prescription.patient?.name ??
                                                'Patient'}
                                        </td>
                                        <td className="px-4 py-3">
                                            {prescription.diagnosis ??
                                                'No diagnosis note'}
                                        </td>
                                        <td className="px-4 py-3">
                                            <StatusBadge
                                                status={prescription.status}
                                            />
                                        </td>
                                        <td className="px-4 py-3">
                                            {formatDateTime(
                                                prescription.created_at,
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </>
    );
}

DoctorPrescriptions.layout = {
    breadcrumbs: [
        { title: 'Doctor', href: doctor.dashboard() },
        { title: 'Prescriptions', href: doctor.prescriptions.index() },
    ],
};
