import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { cn } from '@/lib/utils';

export function StatCard({
    label,
    value,
    description,
    trend,
    className,
}: {
    label: string;
    value: string | number;
    description?: string;
    trend?: {
        label: string;
        value: string | number;
        direction?: 'up' | 'down' | 'neutral';
    };
    className?: string;
}) {
    const trendClasses = {
        up: 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300',
        down: 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-300',
        neutral:
            'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300',
    };

    return (
        <Card
            className={cn(
                'gap-3 rounded-lg border-sky-100/80 bg-white py-5 shadow-sm shadow-sky-100/60 dark:border-sky-950 dark:bg-card dark:shadow-none',
                className,
            )}
        >
            <CardHeader className="px-5">
                <CardTitle className="text-sm font-medium text-muted-foreground">
                    {label}
                </CardTitle>
            </CardHeader>
            <CardContent className="grid gap-3 px-5">
                <div className="flex items-end justify-between gap-3">
                    <div className="text-2xl font-semibold tracking-tight">
                        {value}
                    </div>
                    {trend && (
                        <div
                            className={cn(
                                'rounded-full border px-2 py-0.5 text-xs font-medium',
                                trendClasses[trend.direction ?? 'neutral'],
                            )}
                        >
                            {trend.value}
                        </div>
                    )}
                </div>
                {(description || trend?.label) && (
                    <p className="text-xs text-muted-foreground">
                        {trend?.label ?? description}
                    </p>
                )}
            </CardContent>
        </Card>
    );
}
