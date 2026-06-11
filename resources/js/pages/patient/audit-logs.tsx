import { Form, Head, Link } from '@inertiajs/react';
import { Search } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { SubmitButton } from '@/components/healmate/submit-button';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDateTime } from '@/lib/utils';
import patient from '@/routes/patient';

type AuditUser = {
    id: number;
    name: string;
    email: string;
};

type AuditLog = {
    id: number;
    action: string;
    title: string;
    description: string | null;
    actor: AuditUser | null;
    subject: AuditUser | null;
    related: {
        label: string;
        appointment_id: number | null;
        prescription_id: number | null;
        medicine_status?: string | null;
    };
    status: string | null;
    created_at: string;
};

type Filters = {
    search: string;
    action: string;
    date_from: string;
    date_to: string;
    appointment_id: string;
    prescription_id: string;
    medicine_status: string;
};

type FilterOption = {
    value: string;
    label: string;
};

type FilterOptions = {
    actions: FilterOption[];
    medicineStatuses: FilterOption[];
};

export default function PatientAuditLogs({
    auditLogs,
    filters,
    filterOptions,
}: {
    auditLogs: AuditLog[];
    filters: Filters;
    filterOptions: FilterOptions;
}) {
    return (
        <>
            <Head title="My Audit Logs" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">My Audit Logs</h1>
                    <p className="text-sm text-muted-foreground">
                        Appointment, prescription, and medicine intake activity
                        recorded for your account.
                    </p>
                </div>

                <AuditFilters
                    filters={filters}
                    filterOptions={filterOptions}
                />

                {auditLogs.length === 0 ? (
                    <EmptyState title="No activity matches the current filters." />
                ) : (
                    <div className="rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                        <div className="divide-y">
                            {auditLogs.map((log) => (
                                <AuditLogRow key={log.id} log={log} />
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}

function AuditFilters({
    filters,
    filterOptions,
}: {
    filters: Filters;
    filterOptions: FilterOptions;
}) {
    return (
        <Form
            {...patient.auditLogs.index.form()}
            className="grid gap-3 rounded-lg border bg-white p-4 shadow-sm shadow-sky-100/60 md:grid-cols-3 lg:grid-cols-[repeat(7,minmax(0,1fr))] dark:bg-card dark:shadow-none"
        >
            {({ processing }) => (
                <>
                    <div className="grid min-w-0 gap-2 md:col-span-2">
                        <Label htmlFor="search">Patient name</Label>
                        <Input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            placeholder="Search your name"
                            className="w-full min-w-0"
                        />
                    </div>

                    <div className="grid min-w-0 gap-2">
                        <Label htmlFor="action">Action</Label>
                        <select
                            id="action"
                            name="action"
                            defaultValue={filters.action}
                            className="h-9 w-full min-w-0 rounded-md border bg-background px-3 text-sm"
                        >
                            <option value="">All actions</option>
                            {filterOptions.actions.map((action) => (
                                <option key={action.value} value={action.value}>
                                    {action.label}
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="grid min-w-0 gap-2">
                        <Label htmlFor="date_from">From</Label>
                        <Input
                            id="date_from"
                            name="date_from"
                            type="date"
                            defaultValue={filters.date_from}
                            className="w-full min-w-0"
                        />
                    </div>

                    <div className="grid min-w-0 gap-2">
                        <Label htmlFor="date_to">To</Label>
                        <Input
                            id="date_to"
                            name="date_to"
                            type="date"
                            defaultValue={filters.date_to}
                            className="w-full min-w-0"
                        />
                    </div>

                    <div className="grid min-w-0 gap-2">
                        <Label htmlFor="medicine_status">Intake status</Label>
                        <select
                            id="medicine_status"
                            name="medicine_status"
                            defaultValue={filters.medicine_status}
                            className="h-9 w-full min-w-0 rounded-md border bg-background px-3 text-sm"
                        >
                            <option value="">All statuses</option>
                            {filterOptions.medicineStatuses.map((status) => (
                                <option key={status.value} value={status.value}>
                                    {status.label}
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="grid min-w-0 gap-2">
                        <Label htmlFor="appointment_id">Appointment</Label>
                        <Input
                            id="appointment_id"
                            name="appointment_id"
                            defaultValue={filters.appointment_id}
                            placeholder="ID"
                            className="w-full min-w-0"
                        />
                    </div>

                    <div className="grid min-w-0 gap-2">
                        <Label htmlFor="prescription_id">Prescription</Label>
                        <Input
                            id="prescription_id"
                            name="prescription_id"
                            defaultValue={filters.prescription_id}
                            placeholder="ID"
                            className="w-full min-w-0"
                        />
                    </div>

                    <div className="flex min-w-0 items-end gap-2 md:col-span-3 lg:col-span-7">
                        <SubmitButton
                            processing={processing}
                            processingLabel="Filtering..."
                        >
                            <Search />
                            Filter
                        </SubmitButton>

                        <Button asChild variant="outline">
                            <Link href={patient.auditLogs.index()}>Clear</Link>
                        </Button>
                    </div>
                </>
            )}
        </Form>
    );
}

function AuditLogRow({ log }: { log: AuditLog }) {
    return (
        <div className="grid gap-3 p-4 md:grid-cols-[180px_1fr_auto] md:items-start">
            <div className="text-sm text-muted-foreground">
                {formatDateTime(log.created_at)}
            </div>
            <div className="grid gap-1">
                <div className="font-medium">{log.title}</div>
                <div className="text-sm text-muted-foreground">
                    {log.description}
                </div>
                <div className="text-sm">
                    <span className="text-muted-foreground">Actor: </span>
                    {log.actor?.name ?? 'System'}
                    {log.subject && (
                        <>
                            <span className="text-muted-foreground">
                                {' '}
                                - Affected:{' '}
                            </span>
                            {log.subject.name}
                        </>
                    )}
                </div>
                <div className="text-sm">
                    <span className="text-muted-foreground">Related: </span>
                    {log.related.label}
                </div>
            </div>
            <div className="flex flex-wrap gap-2 md:justify-end">
                <StatusBadge status={log.action} />
                {log.status && <StatusBadge status={log.status} />}
            </div>
        </div>
    );
}

PatientAuditLogs.layout = {
    breadcrumbs: [
        { title: 'Patient', href: patient.dashboard() },
        { title: 'Audit Logs', href: patient.auditLogs.index() },
    ],
};
