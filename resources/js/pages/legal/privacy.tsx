import { Head } from '@inertiajs/react';

export default function Privacy() {
    return (
        <>
            <Head title="Privacy Notice" />
            <main className="mx-auto flex max-w-3xl flex-col gap-4 p-6">
                <h1 className="text-3xl font-semibold">Privacy Notice</h1>
                <p className="text-muted-foreground">
                    HealMate stores account, appointment, prescription,
                    reminder, and patient-reported intake information to support
                    healthcare coordination between patients, doctors, clinics,
                    and authorized staff.
                </p>
                <p>
                    Access is role-based. Patients can view their own records.
                    Doctors can view records connected to their appointments and
                    prescriptions. Administrative access is intended for
                    verification, safety, and system operations.
                </p>
                <p>
                    Sensitive actions are audited, including doctor verification
                    decisions, appointment status changes, prescription
                    creation, medicine log changes, role changes, and account
                    disabling.
                </p>
            </main>
        </>
    );
}
