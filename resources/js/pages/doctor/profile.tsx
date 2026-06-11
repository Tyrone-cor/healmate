import { Form, Head } from '@inertiajs/react';
import { Save } from 'lucide-react';
import { StatusBadge } from '@/components/medtrack/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import doctor from '@/routes/doctor';

type DoctorProfile = {
    professional_title: string | null;
    specialty: string;
    prc_license_number: string;
    years_of_experience: number | null;
    biography: string | null;
    consultation_fee: string | null;
    contact_number: string | null;
    verification_document_path: string | null;
    verification_status: string;
    verification_remarks: string | null;
};

export default function DoctorProfilePage({
    profile,
}: {
    profile: DoctorProfile | null;
}) {
    return (
        <>
            <Head title="Doctor Profile" />
            <div className="grid gap-5 p-4 xl:grid-cols-[1fr_360px]">
                <section className="rounded-lg border p-4">
                    <h1 className="text-2xl font-semibold">Doctor Profile</h1>
                    <p className="text-sm text-muted-foreground">
                        Keep license, specialty, and appointment-facing details
                        current.
                    </p>

                    <Form
                        {...doctor.profile.update.form()}
                        className="mt-5 grid gap-4"
                    >
                        <div className="grid gap-3 md:grid-cols-2">
                            <div className="grid gap-2">
                                <Label htmlFor="professional_title">
                                    Professional title
                                </Label>
                                <Input
                                    id="professional_title"
                                    name="professional_title"
                                    defaultValue={
                                        profile?.professional_title ?? 'Dr.'
                                    }
                                />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="specialty">Specialty</Label>
                                <Input
                                    id="specialty"
                                    name="specialty"
                                    defaultValue={profile?.specialty ?? ''}
                                    required
                                />
                            </div>
                        </div>

                        <div className="grid gap-3 md:grid-cols-2">
                            <div className="grid gap-2">
                                <Label htmlFor="prc_license_number">
                                    PRC license number
                                </Label>
                                <Input
                                    id="prc_license_number"
                                    name="prc_license_number"
                                    defaultValue={
                                        profile?.prc_license_number ?? ''
                                    }
                                    required
                                />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="verification_document_path">
                                    Verification document path
                                </Label>
                                <Input
                                    id="verification_document_path"
                                    name="verification_document_path"
                                    defaultValue={
                                        profile?.verification_document_path ??
                                        ''
                                    }
                                />
                            </div>
                        </div>

                        <div className="grid gap-3 md:grid-cols-3">
                            <div className="grid gap-2">
                                <Label htmlFor="years_of_experience">
                                    Years of experience
                                </Label>
                                <Input
                                    id="years_of_experience"
                                    name="years_of_experience"
                                    type="number"
                                    min="0"
                                    defaultValue={
                                        profile?.years_of_experience ?? ''
                                    }
                                />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="consultation_fee">
                                    Consultation fee
                                </Label>
                                <Input
                                    id="consultation_fee"
                                    name="consultation_fee"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    defaultValue={
                                        profile?.consultation_fee ?? ''
                                    }
                                />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="contact_number">
                                    Contact number
                                </Label>
                                <Input
                                    id="contact_number"
                                    name="contact_number"
                                    defaultValue={profile?.contact_number ?? ''}
                                />
                            </div>
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="biography">Biography</Label>
                            <textarea
                                id="biography"
                                name="biography"
                                defaultValue={profile?.biography ?? ''}
                                className="min-h-32 rounded-md border bg-background px-3 py-2 text-sm"
                            />
                        </div>

                        <Button type="submit" className="w-fit">
                            <Save />
                            Save profile
                        </Button>
                    </Form>
                </section>

                <section className="rounded-lg border p-4">
                    <h2 className="font-medium">Verification</h2>
                    <div className="mt-3">
                        <StatusBadge
                            status={profile?.verification_status ?? 'pending'}
                        />
                    </div>
                    <p className="mt-3 text-sm text-muted-foreground">
                        Changing the PRC license number resets the profile to
                        pending verification.
                    </p>
                    {profile?.verification_remarks && (
                        <p className="mt-3 text-sm">
                            {profile.verification_remarks}
                        </p>
                    )}
                </section>
            </div>
        </>
    );
}

DoctorProfilePage.layout = {
    breadcrumbs: [
        { title: 'Doctor', href: doctor.dashboard() },
        { title: 'Profile', href: doctor.profile.edit() },
    ],
};
