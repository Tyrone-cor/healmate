import { Link } from '@inertiajs/react';
import AppLogo from '@/components/app-logo';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="grid min-h-svh bg-background lg:grid-cols-[minmax(0,0.95fr)_minmax(420px,1.05fr)]">
            <div className="relative hidden overflow-hidden border-r border-border/70 bg-card/70 p-10 lg:flex lg:flex-col lg:justify-between">
                <div className="absolute inset-0 bg-[linear-gradient(135deg,color-mix(in_oklch,var(--primary)_16%,transparent),transparent_42%),radial-gradient(circle_at_80%_20%,color-mix(in_oklch,var(--accent)_45%,transparent),transparent_24rem)]" />
                <Link
                    href={home()}
                    className="relative z-10 flex items-center gap-3"
                >
                    <AppLogo />
                </Link>
                <div className="relative z-10 max-w-md space-y-5">
                    <div className="inline-flex items-center rounded-full border border-primary/20 bg-background/70 px-3 py-1 text-xs font-medium text-primary shadow-xs">
                        Secure care workspace
                    </div>
                    <div className="space-y-3">
                        <h2 className="text-3xl font-semibold">
                            Coordinated care for patients, doctors, and clinics.
                        </h2>
                        <p className="text-sm leading-6 text-muted-foreground">
                            Appointments, prescriptions, medicine schedules, and
                            audit trails stay organized in one focused
                            workspace.
                        </p>
                    </div>
                    <div className="grid grid-cols-3 gap-3">
                        {['Appointments', 'Medicines', 'Reports'].map(
                            (item) => (
                                <div
                                    key={item}
                                    className="rounded-lg border border-border/70 bg-background/75 p-3 text-sm font-medium shadow-xs backdrop-blur"
                                >
                                    {item}
                                </div>
                            ),
                        )}
                    </div>
                </div>
            </div>

            <div className="flex min-h-svh items-center justify-center p-6 md:p-10">
                <div className="w-full max-w-md">
                    <div className="flex flex-col gap-8 rounded-lg border border-border/70 bg-card/90 p-6 shadow-[0_1px_2px_rgb(15_23_42/0.04),0_18px_48px_rgb(15_23_42/0.08)] backdrop-blur md:p-8 dark:shadow-none">
                        <div className="flex flex-col items-center gap-4">
                            <Link
                                href={home()}
                                className="flex items-center justify-center font-medium lg:hidden"
                            >
                                <AppLogo />
                                <span className="sr-only">{title}</span>
                            </Link>

                            <div className="space-y-2 text-center">
                                <h1 className="text-2xl font-semibold">
                                    {title}
                                </h1>
                                <p className="text-center text-sm leading-6 text-muted-foreground">
                                    {description}
                                </p>
                            </div>
                        </div>
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}
