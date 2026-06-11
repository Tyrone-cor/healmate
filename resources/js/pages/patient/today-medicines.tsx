import { Form, Head } from '@inertiajs/react';
import { Check, Clock, SkipForward, X } from 'lucide-react';
import { EmptyState } from '@/components/medtrack/empty-state';
import { StatusBadge } from '@/components/medtrack/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import patient from '@/routes/patient';

type Schedule = {
    id: number;
    scheduled_time: string;
    medicine_name_snapshot: string;
    dosage_snapshot: string;
    instruction_snapshot: string | null;
    status: string;
};

export default function TodayMedicines({
    schedules,
}: {
    schedules: Schedule[];
}) {
    return (
        <>
            <Head title="Today's Medicines" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">
                        Today&apos;s Medicines
                    </h1>
                    <p className="text-sm text-muted-foreground">
                        Patient-reported medicine intake logs for today&apos;s
                        generated schedules.
                    </p>
                </div>

                {schedules.length === 0 ? (
                    <EmptyState title="No scheduled medicines today." />
                ) : (
                    <div className="grid gap-4 md:grid-cols-2">
                        {schedules.map((schedule) => (
                            <section
                                key={schedule.id}
                                className="rounded-lg border p-4"
                            >
                                <div className="flex items-start justify-between gap-3">
                                    <div>
                                        <h2 className="font-semibold">
                                            {schedule.medicine_name_snapshot}
                                        </h2>
                                        <p className="text-sm text-muted-foreground">
                                            {schedule.dosage_snapshot} ·{' '}
                                            {schedule.scheduled_time}
                                        </p>
                                        {schedule.instruction_snapshot && (
                                            <p className="mt-2 text-sm">
                                                {schedule.instruction_snapshot}
                                            </p>
                                        )}
                                    </div>
                                    <StatusBadge status={schedule.status} />
                                </div>

                                <div className="mt-4 grid gap-2">
                                    <div className="grid grid-cols-2 gap-2">
                                        <Form
                                            {...patient.medicineSchedules.taken.form(
                                                schedule.id,
                                            )}
                                        >
                                            <Button
                                                type="submit"
                                                className="w-full"
                                                disabled={
                                                    schedule.status !==
                                                    'pending'
                                                }
                                            >
                                                <Check />
                                                Taken
                                            </Button>
                                        </Form>
                                        <Form
                                            {...patient.medicineSchedules.missed.form(
                                                schedule.id,
                                            )}
                                        >
                                            <Button
                                                type="submit"
                                                variant="outline"
                                                className="w-full"
                                                disabled={
                                                    schedule.status !==
                                                    'pending'
                                                }
                                            >
                                                <X />
                                                Missed
                                            </Button>
                                        </Form>
                                    </div>
                                    <Form
                                        {...patient.medicineSchedules.skip.form(
                                            schedule.id,
                                        )}
                                        className="grid gap-2"
                                    >
                                        <Input
                                            name="reason"
                                            placeholder="Skip reason"
                                        />
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            disabled={
                                                schedule.status !== 'pending'
                                            }
                                        >
                                            <SkipForward />
                                            Skip
                                        </Button>
                                    </Form>
                                    <Form
                                        {...patient.medicineSchedules.snooze.form(
                                            schedule.id,
                                        )}
                                        className="grid gap-2"
                                    >
                                        <Input
                                            name="patient_note"
                                            placeholder="Snooze note"
                                        />
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            disabled={
                                                schedule.status !== 'pending'
                                            }
                                        >
                                            <Clock />
                                            Snooze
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

TodayMedicines.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: "Today's Medicines", href: patient.medicines.today() },
    ],
};
