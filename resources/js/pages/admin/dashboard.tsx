import { Head, Link } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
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
};

export default function AdminDashboard({ stats, pendingDoctors }: Props) {
    return (
        <>
            <Head title="Admin Dashboard" />
            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                    <div>
                        <h1 className="text-2xl font-semibold">
                            Admin Dashboard
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Users, doctor verification, appointments, and active
                            prescription volume.
                        </p>
                    </div>
                    <Button asChild variant="outline">
                        <Link href={admin.doctorVerifications.index()}>
                            <ShieldCheck />
                            Review doctors
                        </Link>
                    </Button>
                </div>

                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Users" value={stats.total_users} />
                    <StatCard label="Patients" value={stats.total_patients} />
                    <StatCard label="Doctors" value={stats.total_doctors} />
                    <StatCard
                        label="Pending verification"
                        value={stats.pending_doctor_verifications}
                    />
                    <StatCard
                        label="Appointments"
                        value={stats.total_appointments}
                    />
                    <StatCard
                        label="Appointments today"
                        value={stats.appointments_today}
                    />
                    <StatCard
                        label="Active prescriptions"
                        value={stats.active_prescriptions}
                    />
                </div>

                <section className="rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                    <div className="border-b px-4 py-3">
                        <h2 className="font-medium">Pending Doctors</h2>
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
