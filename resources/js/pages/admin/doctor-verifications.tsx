import { Form, Head } from '@inertiajs/react';
import { Check, X } from 'lucide-react';
import { ConfirmSubmitButton } from '@/components/healmate/confirm-submit-button';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { SubmitButton } from '@/components/healmate/submit-button';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import admin from '@/routes/admin';

type Doctor = {
    id: number;
    professional_title: string | null;
    specialty: string;
    prc_license_number: string;
    verification_document_path: string | null;
    verification_status: string;
    user: { name: string; email: string };
};

export default function DoctorVerifications({
    doctors,
}: {
    doctors: Doctor[];
}) {
    return (
        <>
            <Head title="Doctor Verifications" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">
                        Doctor Verifications
                    </h1>
                    <p className="text-sm text-muted-foreground">
                        Review public doctor registrations before appointment
                        access is enabled.
                    </p>
                </div>

                {doctors.length === 0 ? (
                    <EmptyState
                        title="No pending doctor verification requests."
                        description="New doctor submissions will appear here for admin review."
                    />
                ) : (
                    <div className="grid gap-4">
                        {doctors.map((doctor) => (
                            <section
                                key={doctor.id}
                                className="rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none"
                            >
                                <div className="flex flex-col justify-between gap-3 lg:flex-row lg:items-start">
                                    <div className="space-y-2">
                                        <div>
                                            <h2 className="font-semibold">
                                                {doctor.professional_title ??
                                                    'Dr.'}{' '}
                                                {doctor.user.name}
                                            </h2>
                                            <p className="text-sm text-muted-foreground">
                                                {doctor.user.email}
                                            </p>
                                        </div>
                                        <div className="grid gap-2 text-sm sm:grid-cols-3">
                                            <div>
                                                <span className="text-muted-foreground">
                                                    Specialty
                                                </span>
                                                <div>{doctor.specialty}</div>
                                            </div>
                                            <div>
                                                <span className="text-muted-foreground">
                                                    PRC License
                                                </span>
                                                <div>
                                                    {doctor.prc_license_number}
                                                </div>
                                            </div>
                                            <div>
                                                <span className="text-muted-foreground">
                                                    Document
                                                </span>
                                                <div>
                                                    {doctor.verification_document_path ??
                                                        'Not uploaded'}
                                                </div>
                                            </div>
                                        </div>
                                        <StatusBadge
                                            status={doctor.verification_status}
                                        />
                                    </div>

                                    <div className="grid min-w-72 gap-3">
                                        <Form
                                            {...admin.doctorVerifications.update.form(
                                                doctor.id,
                                            )}
                                            className="grid gap-2"
                                        >
                                            {({ errors, processing }) => (
                                                <>
                                                    <input
                                                        type="hidden"
                                                        name="status"
                                                        value="verified"
                                                    />
                                                    <Label
                                                        htmlFor={`approve-remarks-${doctor.id}`}
                                                    >
                                                        Approval remarks
                                                    </Label>
                                                    <Input
                                                        id={`approve-remarks-${doctor.id}`}
                                                        name="remarks"
                                                        aria-invalid={Boolean(
                                                            errors.remarks,
                                                        )}
                                                    />
                                                    <InputError
                                                        message={errors.remarks}
                                                    />
                                                    <SubmitButton
                                                        className="w-full"
                                                        processing={processing}
                                                        processingLabel="Approving..."
                                                    >
                                                        <Check />
                                                        Approve
                                                    </SubmitButton>
                                                </>
                                            )}
                                        </Form>
                                        <Form
                                            {...admin.doctorVerifications.update.form(
                                                doctor.id,
                                            )}
                                            id={`reject-doctor-${doctor.id}`}
                                            className="grid gap-2"
                                        >
                                            {({ errors, processing }) => (
                                                <>
                                                    <input
                                                        type="hidden"
                                                        name="status"
                                                        value="rejected"
                                                    />
                                                    <Label
                                                        htmlFor={`reject-remarks-${doctor.id}`}
                                                    >
                                                        Rejection remarks
                                                    </Label>
                                                    <Input
                                                        id={`reject-remarks-${doctor.id}`}
                                                        name="remarks"
                                                        required
                                                        aria-invalid={Boolean(
                                                            errors.remarks,
                                                        )}
                                                    />
                                                    <InputError
                                                        message={errors.remarks}
                                                    />
                                                    <ConfirmSubmitButton
                                                        formId={`reject-doctor-${doctor.id}`}
                                                        title="Reject this doctor verification?"
                                                        description="The doctor will be notified and will not be able to accept appointments or issue medication instructions until verified."
                                                        confirmLabel="Reject verification"
                                                        processing={processing}
                                                        processingLabel="Rejecting..."
                                                        className="w-full"
                                                    >
                                                        <X />
                                                        Reject
                                                    </ConfirmSubmitButton>
                                                </>
                                            )}
                                        </Form>
                                    </div>
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

DoctorVerifications.layout = {
    breadcrumbs: [
        { title: 'Admin', href: admin.dashboard() },
        {
            title: 'Doctor Verifications',
            href: admin.doctorVerifications.index(),
        },
    ],
};
