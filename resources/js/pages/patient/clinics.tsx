import { Form, Head, Link } from '@inertiajs/react';
import { CalendarPlus, Search } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import patient from '@/routes/patient';

type Clinic = {
    id: number;
    name: string;
    description: string | null;
    address: string;
    contact_number: string | null;
    email: string | null;
    available_days: string[] | null;
    doctors_count: number;
    status: string;
};

type Props = {
    clinics: Clinic[];
    filters: { search: string };
};

export default function PatientClinics({ clinics, filters }: Props) {
    return (
        <>
            <Head title="Clinics" />
            <div className="flex flex-col gap-5 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                    <div>
                        <h1 className="text-2xl font-semibold">Clinics</h1>
                        <p className="text-sm text-muted-foreground">
                            Browse active clinics connected to HealMate doctors.
                        </p>
                    </div>
                    <Form
                        {...patient.clinics.index.form()}
                        className="flex w-full gap-2 md:max-w-md"
                    >
                        <Input
                            name="search"
                            defaultValue={filters.search}
                            placeholder="Clinic name"
                        />
                        <Button type="submit" variant="outline">
                            <Search />
                            Search
                        </Button>
                    </Form>
                </div>

                {clinics.length === 0 ? (
                    <EmptyState title="No active clinics matched your search." />
                ) : (
                    <div className="grid gap-4 md:grid-cols-2">
                        {clinics.map((clinic) => (
                            <section
                                key={clinic.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div className="flex flex-wrap items-center gap-2">
                                    <h2 className="font-semibold">
                                        {clinic.name}
                                    </h2>
                                    <StatusBadge status={clinic.status} />
                                </div>
                                <p className="mt-2 text-sm text-muted-foreground">
                                    {clinic.address}
                                </p>
                                {clinic.description && (
                                    <p className="mt-3 text-sm">
                                        {clinic.description}
                                    </p>
                                )}
                                <div className="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                                    <div>
                                        <span className="text-muted-foreground">
                                            Doctors
                                        </span>
                                        <div>{clinic.doctors_count}</div>
                                    </div>
                                    <div>
                                        <span className="text-muted-foreground">
                                            Contact
                                        </span>
                                        <div>
                                            {clinic.contact_number ??
                                                clinic.email ??
                                                'Not listed'}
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
                                <Button
                                    asChild
                                    variant="outline"
                                    className="mt-4"
                                >
                                    <Link href={patient.appointments.index()}>
                                        <CalendarPlus />
                                        Book appointment
                                    </Link>
                                </Button>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

PatientClinics.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Clinics', href: patient.clinics.index() },
    ],
};
