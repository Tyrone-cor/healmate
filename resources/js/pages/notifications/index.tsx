import { Form, Head } from '@inertiajs/react';
import { Bell } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { Button } from '@/components/ui/button';
import { formatDateTime } from '@/lib/utils';
import notifications from '@/routes/notifications';

type NotificationItem = {
    id: string;
    data: {
        title?: string;
        message?: string;
    };
    read_at: string | null;
    created_at: string;
};

export default function NotificationsIndex({
    notifications: items,
}: {
    notifications: NotificationItem[];
}) {
    return (
        <>
            <Head title="Notifications" />
            <div className="flex flex-col gap-5 p-4">
                <div className="flex items-center gap-2">
                    <Bell className="size-5" />
                    <h1 className="text-2xl font-semibold">Notifications</h1>
                </div>
                {items.length === 0 ? (
                    <EmptyState title="No notifications yet." />
                ) : (
                    <div className="grid gap-3">
                        {items.map((item) => (
                            <section
                                key={item.id}
                                className="flex flex-col justify-between gap-3 rounded-lg border p-4 md:flex-row md:items-center"
                            >
                                <div>
                                    <div className="font-medium">
                                        {item.data.title ?? 'Notification'}
                                    </div>
                                    <div className="text-sm text-muted-foreground">
                                        {item.data.message}
                                    </div>
                                    <div className="mt-1 text-xs text-muted-foreground">
                                        {formatDateTime(item.created_at)}
                                    </div>
                                </div>
                                {!item.read_at && (
                                    <Form {...notifications.read.form(item.id)}>
                                        <Button
                                            type="submit"
                                            size="sm"
                                            variant="outline"
                                        >
                                            Mark read
                                        </Button>
                                    </Form>
                                )}
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}
