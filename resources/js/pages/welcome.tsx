import { Head, Link, usePage } from '@inertiajs/react';
import {
    Activity,
    ArrowRight,
    Bell,
    CalendarClock,
    CheckCircle2,
    ClipboardList,
    Pill,
    ShieldCheck,
    Stethoscope,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { Button } from '@/components/ui/button';
import { dashboard, login, register } from '@/routes';

const workflowItems = [
    {
        title: 'Appointments',
        value: '24',
        icon: CalendarClock,
        tone: 'bg-primary/10 text-primary',
    },
    {
        title: 'Medication plans',
        value: '86%',
        icon: Pill,
        tone: 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-300',
    },
    {
        title: 'Doctor reviews',
        value: '12',
        icon: Stethoscope,
        tone: 'bg-amber-500/10 text-amber-700 dark:text-amber-300',
    },
];

const timeline = [
    {
        title: 'Prescription created',
        meta: 'Dr. Reyes',
        status: 'Verified',
    },
    {
        title: 'Dose reminder queued',
        meta: '8:00 PM',
        status: 'Today',
    },
    {
        title: 'Follow-up approved',
        meta: 'Clinic A',
        status: 'Ready',
    },
];

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="HealMate" />
            <main className="min-h-screen overflow-hidden bg-background text-foreground">
                <header className="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-5 py-5 md:px-8">
                    <Link
                        href={auth.user ? dashboard() : login()}
                        prefetch
                        className="flex items-center gap-2"
                    >
                        <AppLogo />
                    </Link>

                    <nav className="flex items-center gap-2">
                        {auth.user ? (
                            <Button asChild>
                                <Link href={dashboard()} prefetch>
                                    Dashboard
                                    <ArrowRight />
                                </Link>
                            </Button>
                        ) : (
                            <>
                                <Button asChild variant="ghost">
                                    <Link href={login()}>Log in</Link>
                                </Button>
                                <Button asChild>
                                    <Link href={register()}>Register</Link>
                                </Button>
                            </>
                        )}
                    </nav>
                </header>

                <section className="mx-auto grid min-h-[calc(100vh-5rem)] w-full max-w-7xl items-center gap-10 px-5 pt-4 pb-12 md:px-8 lg:grid-cols-[minmax(0,0.95fr)_minmax(420px,1.05fr)]">
                    <div className="max-w-2xl space-y-8">
                        <div className="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-card/80 px-3 py-1 text-sm font-medium text-primary shadow-xs backdrop-blur">
                            <ShieldCheck className="size-4" />
                            Secure care coordination
                        </div>

                        <div className="space-y-5">
                            <h1 className="text-4xl font-semibold text-balance md:text-6xl">
                                A cleaner workspace for modern patient care.
                            </h1>
                            <p className="max-w-xl text-base leading-7 text-muted-foreground md:text-lg">
                                HealMate brings consultations, prescriptions,
                                medicine schedules, notifications, and audit
                                activity into one calm clinical dashboard.
                            </p>
                        </div>

                        <div className="flex flex-col gap-3 sm:flex-row">
                            {auth.user ? (
                                <Button asChild size="lg">
                                    <Link href={dashboard()} prefetch>
                                        Open dashboard
                                        <ArrowRight />
                                    </Link>
                                </Button>
                            ) : (
                                <>
                                    <Button asChild size="lg">
                                        <Link href={register()}>
                                            Create account
                                            <ArrowRight />
                                        </Link>
                                    </Button>
                                    <Button asChild size="lg" variant="outline">
                                        <Link href={login()}>Log in</Link>
                                    </Button>
                                </>
                            )}
                        </div>

                        <dl className="grid max-w-xl grid-cols-3 gap-3">
                            {[
                                ['4', 'roles'],
                                ['24/7', 'alerts'],
                                ['100%', 'audit trail'],
                            ].map(([value, label]) => (
                                <div
                                    key={label}
                                    className="rounded-lg border border-border/70 bg-card/75 p-4 shadow-xs backdrop-blur"
                                >
                                    <dt className="text-2xl font-semibold">
                                        {value}
                                    </dt>
                                    <dd className="mt-1 text-xs font-medium text-muted-foreground uppercase">
                                        {label}
                                    </dd>
                                </div>
                            ))}
                        </dl>
                    </div>

                    <div className="relative">
                        <div className="absolute -inset-6 rounded-[2rem] bg-[radial-gradient(circle_at_30%_20%,color-mix(in_oklch,var(--primary)_24%,transparent),transparent_32%),radial-gradient(circle_at_70%_80%,color-mix(in_oklch,var(--accent)_55%,transparent),transparent_34%)] blur-2xl" />
                        <div className="relative overflow-hidden rounded-lg border border-border/70 bg-card/90 shadow-[0_24px_70px_rgb(15_23_42/0.16)] backdrop-blur dark:shadow-none">
                            <div className="flex items-center justify-between border-b border-border/70 px-5 py-4">
                                <div>
                                    <p className="text-sm font-semibold">
                                        Care Overview
                                    </p>
                                    <p className="text-xs text-muted-foreground">
                                        Today
                                    </p>
                                </div>
                                <div className="flex items-center gap-2 rounded-full border bg-background/80 px-3 py-1 text-xs font-medium text-emerald-600 dark:text-emerald-300">
                                    <CheckCircle2 className="size-3.5" />
                                    Stable
                                </div>
                            </div>

                            <div className="grid gap-4 p-5">
                                <div className="grid gap-3 sm:grid-cols-3">
                                    {workflowItems.map((item) => (
                                        <div
                                            key={item.title}
                                            className="rounded-lg border border-border/70 bg-background/70 p-4 shadow-xs"
                                        >
                                            <div
                                                className={`mb-4 flex size-10 items-center justify-center rounded-lg ${item.tone}`}
                                            >
                                                <item.icon className="size-5" />
                                            </div>
                                            <div className="text-2xl font-semibold">
                                                {item.value}
                                            </div>
                                            <div className="mt-1 text-xs text-muted-foreground">
                                                {item.title}
                                            </div>
                                        </div>
                                    ))}
                                </div>

                                <div className="grid gap-4 lg:grid-cols-[1fr_0.75fr]">
                                    <div className="rounded-lg border border-border/70 bg-background/70 p-4 shadow-xs">
                                        <div className="mb-4 flex items-center justify-between">
                                            <div>
                                                <p className="text-sm font-semibold">
                                                    Adherence Trend
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    Last 7 days
                                                </p>
                                            </div>
                                            <Activity className="size-5 text-primary" />
                                        </div>
                                        <div className="flex h-36 items-end gap-2">
                                            {[52, 68, 64, 82, 74, 88, 92].map(
                                                (height, index) => (
                                                    <div
                                                        key={index}
                                                        className="flex flex-1 items-end rounded-md bg-muted"
                                                    >
                                                        <div
                                                            className="w-full rounded-md bg-gradient-to-t from-primary to-emerald-400"
                                                            style={{
                                                                height: `${height}%`,
                                                            }}
                                                        />
                                                    </div>
                                                ),
                                            )}
                                        </div>
                                    </div>

                                    <div className="rounded-lg border border-border/70 bg-background/70 p-4 shadow-xs">
                                        <div className="mb-4 flex items-center justify-between">
                                            <p className="text-sm font-semibold">
                                                Activity
                                            </p>
                                            <Bell className="size-5 text-amber-600 dark:text-amber-300" />
                                        </div>
                                        <div className="space-y-3">
                                            {timeline.map((item) => (
                                                <div
                                                    key={item.title}
                                                    className="flex items-start gap-3"
                                                >
                                                    <div className="mt-1 flex size-7 items-center justify-center rounded-lg bg-accent text-accent-foreground">
                                                        <ClipboardList className="size-3.5" />
                                                    </div>
                                                    <div className="min-w-0 flex-1">
                                                        <p className="truncate text-sm font-medium">
                                                            {item.title}
                                                        </p>
                                                        <p className="text-xs text-muted-foreground">
                                                            {item.meta}
                                                        </p>
                                                    </div>
                                                    <span className="rounded-md border bg-card px-2 py-1 text-xs font-medium text-muted-foreground">
                                                        {item.status}
                                                    </span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </>
    );
}
