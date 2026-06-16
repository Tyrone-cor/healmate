import type { ReactNode } from 'react';

export function PageHeader({
    title,
    description,
    actions,
}: {
    title: string;
    description?: string;
    actions?: ReactNode;
}) {
    return (
        <div className="relative overflow-hidden rounded-lg border border-border/70 bg-card/80 p-5 shadow-[0_1px_2px_rgb(15_23_42/0.04),0_18px_48px_rgb(15_23_42/0.06)] backdrop-blur md:p-6 dark:bg-card/75 dark:shadow-none">
            <div className="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary via-emerald-500 to-amber-400" />
            <div className="flex flex-col justify-between gap-4 md:flex-row md:items-start">
                <div className="max-w-3xl">
                    <h1 className="text-2xl font-semibold md:text-3xl">
                        {title}
                    </h1>
                    {description && (
                        <p className="mt-1 text-sm leading-6 text-muted-foreground">
                            {description}
                        </p>
                    )}
                </div>
                {actions && (
                    <div className="flex flex-wrap items-center gap-2">
                        {actions}
                    </div>
                )}
            </div>
        </div>
    );
}
