import { Form, Head } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { EmptyState } from '@/components/medtrack/empty-state';
import { StatusBadge } from '@/components/medtrack/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import doctor from '@/routes/doctor';

type Clinic = {
    id: number;
    name: string;
    description: string | null;
    address: string;
    contact_number: string | null;
    email: string | null;
    available_days: string[] | null;
    status: string;
    appointments_count: number;
};

const weekDays = [
    'monday',
    'tuesday',
    'wednesday',
    'thursday',
    'friday',
    'saturday',
    'sunday',
] as const;

export default function DoctorClinics({ clinics }: { clinics: Clinic[] }) {
    return (
        <>
            <Head title="My Clinics" />
            <div className="grid gap-5 p-4 xl:grid-cols-[380px_1fr]">
                <section className="rounded-lg border p-4">
                    <h1 className="text-xl font-semibold">Add Clinic</h1>
                    <Form
                        {...doctor.clinics.store.form()}
                        className="mt-4 grid gap-4"
                    >
                        <div className="grid gap-2">
                            <Label htmlFor="name">Clinic name</Label>
                            <Input id="name" name="name" required />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="description">Description</Label>
                            <textarea
                                id="description"
                                name="description"
                                className="min-h-24 rounded-md border bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="address">Address</Label>
                            <Input id="address" name="address" required />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="contact_number">
                                Contact number
                            </Label>
                            <Input id="contact_number" name="contact_number" />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="email">Email</Label>
                            <Input id="email" type="email" name="email" />
                        </div>
                        <div className="grid gap-2">
                            <Label>Available days</Label>
                            <div className="grid grid-cols-2 gap-2 text-sm">
                                {weekDays.map((day) => (
                                    <label
                                        key={day}
                                        className="flex items-center gap-2 rounded-md border px-3 py-2 capitalize"
                                    >
                                        <input
                                            type="checkbox"
                                            name="available_days[]"
                                            value={day}
                                        />
                                        {day}
                                    </label>
                                ))}
                            </div>
                        </div>
                        <Button type="submit">
                            <Plus />
                            Create clinic
                        </Button>
                    </Form>
                </section>

                <section className="rounded-lg border">
                    <div className="border-b px-4 py-3">
                        <h2 className="font-medium">My Clinics</h2>
                    </div>
                    {clinics.length === 0 ? (
                        <div className="p-4">
                            <EmptyState title="No clinics are linked to your account yet." />
                        </div>
                    ) : (
                        <div className="divide-y">
                            {clinics.map((clinic) => (
                                <div key={clinic.id} className="p-4">
                                    <div className="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                                        <div>
                                            <div className="flex flex-wrap items-center gap-2">
                                                <h3 className="font-medium">
                                                    {clinic.name}
                                                </h3>
                                                <StatusBadge
                                                    status={clinic.status}
                                                />
                                            </div>
                                            <p className="mt-1 text-sm text-muted-foreground">
                                                {clinic.address}
                                            </p>
                                            {clinic.description && (
                                                <p className="mt-2 max-w-2xl text-sm">
                                                    {clinic.description}
                                                </p>
                                            )}
                                        </div>
                                        <div className="text-sm">
                                            <div className="font-medium">
                                                {clinic.appointments_count}
                                            </div>
                                            <div className="text-muted-foreground">
                                                appointments
                                            </div>
                                        </div>
                                    </div>
                                    <div className="mt-3 flex flex-wrap gap-2 text-xs text-muted-foreground capitalize">
                                        {(clinic.available_days ?? []).map(
                                            (day) => (
                                                <span
                                                    key={day}
                                                    className="rounded-md border px-2 py-1"
                                                >
                                                    {day}
                                                </span>
                                            ),
                                        )}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

DoctorClinics.layout = {
    breadcrumbs: [
        { title: 'Doctor', href: doctor.dashboard() },
        { title: 'Clinics', href: doctor.clinics.index() },
    ],
};
