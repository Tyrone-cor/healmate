import { Form, Head, Link } from '@inertiajs/react';
import { CalendarPlus, Search } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import patient from '@/routes/patient';

type Doctor = {
    id: number;
    professional_title: string | null;
    specialty: string;
    years_of_experience: number | null;
    biography: string | null;
    consultation_fee: string | null;
    user: { name: string; email: string };
};

type Props = {
    doctors: Doctor[];
    filters: { search: string };
};

export default function PatientDoctors({ doctors, filters }: Props) {
    return (
        <>
            <Head title="Find Doctors" />
            <div className="flex flex-col gap-5 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                    <div>
                        <h1 className="text-2xl font-semibold">Find Doctors</h1>
                        <p className="text-sm text-muted-foreground">
                            Search verified doctors by name or specialty.
                        </p>
                    </div>
                    <Form
                        {...patient.doctors.index.form()}
                        className="flex w-full gap-2 md:max-w-md"
                    >
                        <Input
                            name="search"
                            defaultValue={filters.search}
                            placeholder="Specialty or doctor name"
                        />
                        <Button type="submit" variant="outline">
                            <Search />
                            Search
                        </Button>
                    </Form>
                </div>

                {doctors.length === 0 ? (
                    <EmptyState title="No verified doctors matched your search." />
                ) : (
                    <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        {doctors.map((doctor) => (
                            <section
                                key={doctor.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div>
                                    <h2 className="font-semibold">
                                        {doctor.professional_title ?? 'Dr.'}{' '}
                                        {doctor.user.name}
                                    </h2>
                                    <p className="text-sm text-muted-foreground">
                                        {doctor.specialty}
                                    </p>
                                </div>
                                <div className="mt-4 grid gap-2 text-sm">
                                    {doctor.years_of_experience !== null && (
                                        <div>
                                            {doctor.years_of_experience} years
                                            of experience
                                        </div>
                                    )}
                                    {doctor.consultation_fee && (
                                        <div>
                                            Consultation fee:{' '}
                                            {doctor.consultation_fee}
                                        </div>
                                    )}
                                    {doctor.biography && (
                                        <p className="line-clamp-4">
                                            {doctor.biography}
                                        </p>
                                    )}
                                </div>
                                <Button
                                    asChild
                                    variant="outline"
                                    className="mt-4 w-full"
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

PatientDoctors.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Find Doctors', href: patient.doctors.index() },
    ],
};
