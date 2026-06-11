import { Form, Head } from '@inertiajs/react';
import { Save } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import admin from '@/routes/admin';

type Clinic = {
    id: number;
    name: string;
    description: string | null;
    address: string;
    contact_number: string | null;
    email: string | null;
    status: 'active' | 'inactive';
    appointments_count: number;
    creator: { name: string; email: string } | null;
    doctors: { id: number; name: string }[];
};

export default function AdminClinics({ clinics }: { clinics: Clinic[] }) {
    return (
        <>
            <Head title="Clinics" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Clinics</h1>
                    <p className="text-sm text-muted-foreground">
                        Review clinic ownership, appointment activity, and
                        public listing status.
                    </p>
                </div>

                {clinics.length === 0 ? (
                    <EmptyState title="No clinics have been created yet." />
                ) : (
                    <div className="grid gap-4">
                        {clinics.map((clinic) => (
                            <section
                                key={clinic.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div className="grid gap-4 xl:grid-cols-[1fr_420px]">
                                    <div className="space-y-3">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <h2 className="font-semibold">
                                                {clinic.name}
                                            </h2>
                                            <StatusBadge
                                                status={clinic.status}
                                            />
                                        </div>
                                        <p className="text-sm text-muted-foreground">
                                            {clinic.address}
                                        </p>
                                        {clinic.description && (
                                            <p className="max-w-3xl text-sm">
                                                {clinic.description}
                                            </p>
                                        )}
                                        <div className="grid gap-3 text-sm md:grid-cols-3">
                                            <div>
                                                <span className="text-muted-foreground">
                                                    Owner
                                                </span>
                                                <div>
                                                    {clinic.creator?.name ??
                                                        'Unassigned'}
                                                </div>
                                            </div>
                                            <div>
                                                <span className="text-muted-foreground">
                                                    Doctors
                                                </span>
                                                <div>
                                                    {clinic.doctors.length}
                                                </div>
                                            </div>
                                            <div>
                                                <span className="text-muted-foreground">
                                                    Appointments
                                                </span>
                                                <div>
                                                    {clinic.appointments_count}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <Form
                                        {...admin.clinics.update.form(
                                            clinic.id,
                                        )}
                                        className="grid gap-3"
                                    >
                                        <Input
                                            name="name"
                                            defaultValue={clinic.name}
                                            required
                                            aria-label="Clinic name"
                                        />
                                        <textarea
                                            name="description"
                                            defaultValue={
                                                clinic.description ?? ''
                                            }
                                            aria-label="Description"
                                            className="min-h-20 rounded-md border bg-background px-3 py-2 text-sm"
                                        />
                                        <Input
                                            name="address"
                                            defaultValue={clinic.address}
                                            required
                                            aria-label="Address"
                                        />
                                        <div className="grid gap-2 md:grid-cols-2">
                                            <Input
                                                name="contact_number"
                                                defaultValue={
                                                    clinic.contact_number ?? ''
                                                }
                                                placeholder="Contact number"
                                            />
                                            <Input
                                                name="email"
                                                type="email"
                                                defaultValue={
                                                    clinic.email ?? ''
                                                }
                                                placeholder="Email"
                                            />
                                        </div>
                                        <div className="grid gap-1">
                                            <Label
                                                htmlFor={`status-${clinic.id}`}
                                            >
                                                Listing status
                                            </Label>
                                            <select
                                                id={`status-${clinic.id}`}
                                                name="status"
                                                defaultValue={clinic.status}
                                                className="h-9 rounded-md border bg-background px-3 text-sm"
                                            >
                                                <option value="active">
                                                    Active
                                                </option>
                                                <option value="inactive">
                                                    Inactive
                                                </option>
                                            </select>
                                        </div>
                                        <Button type="submit">
                                            <Save />
                                            Save clinic
                                        </Button>
                                    </Form>
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

AdminClinics.layout = {
    breadcrumbs: [
        { title: 'Admin', href: admin.dashboard() },
        { title: 'Clinics', href: admin.clinics.index() },
    ],
};
