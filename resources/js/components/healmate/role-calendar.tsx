import { CalendarDays } from 'lucide-react';
import { EmptyState } from '@/components/healmate/empty-state';
import { StatusBadge } from '@/components/healmate/status-badge';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { cn, formatDate, formatTime } from '@/lib/utils';

export type CalendarEvent = {
    id: string | number;
    date: string;
    time?: string | null;
    title: string;
    subtitle?: string | null;
    status: string;
};

const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

const statusDotClasses: Record<string, string> = {
    pending: 'bg-amber-500',
    approved: 'bg-emerald-500',
    rescheduled: 'bg-violet-500',
    completed: 'bg-slate-500',
    taken: 'bg-emerald-500',
    missed: 'bg-rose-500',
    skipped: 'bg-zinc-500',
    snoozed: 'bg-violet-500',
    rejected: 'bg-rose-500',
    cancelled: 'bg-rose-500',
    no_show: 'bg-rose-500',
};

function dateKey(value: Date): string {
    const year = value.getFullYear();
    const month = String(value.getMonth() + 1).padStart(2, '0');
    const day = String(value.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

function eventDateKey(value: string): string {
    return value.match(/^(\d{4}-\d{2}-\d{2})/)?.[1] ?? value;
}

function calendarDays(anchorDate: Date): Date[] {
    const firstOfMonth = new Date(
        anchorDate.getFullYear(),
        anchorDate.getMonth(),
        1,
    );
    const start = new Date(firstOfMonth);
    start.setDate(1 - firstOfMonth.getDay());

    return Array.from({ length: 42 }, (_, index) => {
        const date = new Date(start);
        date.setDate(start.getDate() + index);

        return date;
    });
}

function calendarTitle(anchorDate: Date): string {
    return new Intl.DateTimeFormat('en-US', {
        month: 'long',
        year: 'numeric',
    }).format(anchorDate);
}

export function RoleCalendar({
    title,
    description,
    events,
    className,
}: {
    title: string;
    description?: string;
    events: CalendarEvent[];
    className?: string;
}) {
    const today = new Date();
    const currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const normalizedEvents = events
        .map((event) => ({ ...event, date: eventDateKey(event.date) }))
        .sort((first, second) =>
            `${first.date} ${first.time ?? ''}`.localeCompare(
                `${second.date} ${second.time ?? ''}`,
            ),
        );
    const eventsByDate = normalizedEvents.reduce<
        Record<string, CalendarEvent[]>
    >((groupedEvents, event) => {
        groupedEvents[event.date] ??= [];
        groupedEvents[event.date].push(event);

        return groupedEvents;
    }, {});
    const upcomingEvents = normalizedEvents
        .filter((event) => event.date >= dateKey(today))
        .slice(0, 5);

    return (
        <Card className={cn('overflow-hidden', className)}>
            <CardHeader className="flex flex-col justify-between gap-3 border-b border-border/60 md:flex-row md:items-start">
                <div>
                    <CardTitle className="flex items-center gap-2 text-base">
                        <CalendarDays className="size-4 text-primary" />
                        {title}
                    </CardTitle>
                    {description && (
                        <CardDescription>{description}</CardDescription>
                    )}
                </div>
                <div className="rounded-full border bg-background/80 px-3 py-1 text-xs font-medium text-muted-foreground shadow-xs">
                    {calendarTitle(currentMonth)}
                </div>
            </CardHeader>
            <CardContent className="grid gap-5 pt-5 xl:grid-cols-[minmax(0,1fr)_280px]">
                <div className="overflow-hidden rounded-lg border bg-background/60">
                    <div className="grid grid-cols-7 border-b bg-muted/60 text-center text-xs font-medium text-muted-foreground">
                        {weekdays.map((weekday) => (
                            <div key={weekday} className="px-2 py-2">
                                {weekday}
                            </div>
                        ))}
                    </div>
                    <div className="grid grid-cols-7">
                        {calendarDays(currentMonth).map((day) => {
                            const key = dateKey(day);
                            const dayEvents = eventsByDate[key] ?? [];
                            const isCurrentMonth =
                                day.getMonth() === currentMonth.getMonth();
                            const isToday = key === dateKey(today);

                            return (
                                <div
                                    key={key}
                                    className={cn(
                                        'min-h-24 border-r border-b bg-card/35 p-2 text-sm last:border-r-0',
                                        !isCurrentMonth &&
                                            'bg-muted/25 text-muted-foreground',
                                        isToday && 'bg-primary/10',
                                    )}
                                >
                                    <div
                                        className={cn(
                                            'flex size-7 items-center justify-center rounded-full text-xs font-medium',
                                            isToday &&
                                                'bg-primary text-primary-foreground',
                                        )}
                                    >
                                        {day.getDate()}
                                    </div>
                                    <div className="mt-2 grid gap-1">
                                        {dayEvents.slice(0, 2).map((event) => (
                                            <div
                                                key={`${event.id}-${event.status}`}
                                                className="flex min-w-0 items-center gap-1.5 rounded-md border border-border/50 bg-background/85 px-1.5 py-1 text-xs shadow-xs"
                                                title={event.title}
                                            >
                                                <span
                                                    className={cn(
                                                        'size-2 shrink-0 rounded-full',
                                                        statusDotClasses[
                                                            event.status
                                                        ] ?? 'bg-primary',
                                                    )}
                                                />
                                                <span className="truncate">
                                                    {event.time
                                                        ? formatTime(event.time)
                                                        : event.title}
                                                </span>
                                            </div>
                                        ))}
                                        {dayEvents.length > 2 && (
                                            <span className="text-xs text-muted-foreground">
                                                +{dayEvents.length - 2} more
                                            </span>
                                        )}
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>

                <div className="grid min-w-0 content-start gap-3 overflow-hidden">
                    <h3 className="text-sm font-medium">Upcoming</h3>

                    {upcomingEvents.length === 0 ? (
                        <EmptyState
                            title="No upcoming items."
                            description="New schedules will appear here when they are added."
                        />
                    ) : (
                        <div className="grid min-w-0 gap-2 overflow-hidden">
                            {upcomingEvents.map((event) => (
                                <div
                                    key={`${event.id}-${event.date}`}
                                    className="min-w-0 overflow-hidden rounded-lg border bg-background/70 p-3 shadow-xs"
                                >
                                    <div className="flex min-w-0 items-start justify-between gap-3">
                                        <div className="min-w-0 flex-1 overflow-hidden">
                                            <div className="truncate text-sm font-medium">
                                                {event.title}
                                            </div>

                                            {event.subtitle && (
                                                <div className="truncate text-xs text-muted-foreground">
                                                    {event.subtitle}
                                                </div>
                                            )}
                                        </div>

                                        <div className="shrink-0">
                                            <StatusBadge
                                                status={event.status}
                                            />
                                        </div>
                                    </div>

                                    <div className="mt-2 truncate text-xs text-muted-foreground">
                                        {formatDate(event.date)}
                                        {event.time
                                            ? ` at ${formatTime(event.time)}`
                                            : ''}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </CardContent>
        </Card>
    );
}
