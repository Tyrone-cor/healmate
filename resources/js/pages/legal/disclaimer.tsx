import { Head } from '@inertiajs/react';

export default function Disclaimer() {
    return (
        <>
            <Head title="Medical Disclaimer" />
            <main className="mx-auto flex max-w-3xl flex-col gap-4 p-6">
                <h1 className="text-3xl font-semibold">Medical Disclaimer</h1>
                <p className="text-muted-foreground">
                    HealMate supports appointment management, digital medication
                    instructions, reminders, and patient-reported intake logs.
                </p>
                <p>
                    It does not replace professional medical judgment, emergency
                    care, or official medical consultation. Medicine intake logs
                    are patient-reported adherence records and are not absolute
                    proof that a medicine was taken.
                </p>
            </main>
        </>
    );
}
