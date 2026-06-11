import { Head } from '@inertiajs/react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import { formatDateTime } from '@/lib/utils';
import admin from '@/routes/admin';

type AuditLog = {
    id: number;
    action: string;
    description: string | null;
    ip_address: string | null;
    user_agent: string | null;
    created_at: string;
    actor: { name: string; email: string } | null;
};

export default function AdminAuditLogs({
    auditLogs,
}: {
    auditLogs: AuditLog[];
}) {
    return (
        <>
            <Head title="Audit Logs" />
            <div className="flex flex-col gap-5 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Audit Logs</h1>
                    <p className="text-sm text-muted-foreground">
                        Recent sensitive account, verification, appointment, and
                        prescription activity.
                    </p>
                </div>

                {auditLogs.length === 0 ? (
                    <EmptyState title="No audit entries have been recorded." />
                ) : (
                    <div className="overflow-x-auto rounded-lg border bg-white shadow-sm shadow-sky-100/60 dark:bg-card dark:shadow-none">
                        <table className="w-full min-w-[900px] text-left text-sm">
                            <thead className="bg-muted/60 text-muted-foreground">
                                <tr>
                                    <th className="px-4 py-3 font-medium">
                                        Time
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Actor
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Action
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Description
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Source
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {auditLogs.map((auditLog) => (
                                    <tr key={auditLog.id} className="border-t">
                                        <td className="px-4 py-3 align-top">
                                            {formatDateTime(
                                                auditLog.created_at,
                                            )}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <div className="font-medium">
                                                {auditLog.actor?.name ??
                                                    'System'}
                                            </div>
                                            {auditLog.actor && (
                                                <div className="text-muted-foreground">
                                                    {auditLog.actor.email}
                                                </div>
                                            )}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <StatusBadge
                                                status={auditLog.action}
                                            />
                                        </td>
                                        <td className="max-w-md px-4 py-3 align-top">
                                            {auditLog.description}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <div>{auditLog.ip_address}</div>
                                            <div className="max-w-64 truncate text-muted-foreground">
                                                {auditLog.user_agent}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </>
    );
}

AdminAuditLogs.layout = {
    breadcrumbs: [
        { title: 'Admin', href: admin.dashboard() },
        { title: 'Audit Logs', href: admin.auditLogs.index() },
    ],
};
