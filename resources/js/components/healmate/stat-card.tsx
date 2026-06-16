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
                'group gap-3 overflow-hidden py-5 transition-[border-color,box-shadow,transform] hover:-translate-y-0.5 hover:border-primary/25 hover:shadow-[0_18px_48px_rgb(15_23_42/0.1)] dark:hover:shadow-none',
                className,
            )}
        >
            <CardHeader className="px-5 pb-0">
                <CardTitle className="text-sm font-medium text-muted-foreground">
                    {label}
                </CardTitle>
            </CardHeader>
            <CardContent className="grid gap-3 px-5">
                <div className="flex items-end justify-between gap-3">
                    <div className="text-3xl font-semibold">{value}</div>
                    {trend && (
                        <div
                            className={cn(
                                'rounded-full border px-2.5 py-1 text-xs font-medium shadow-xs',
                                trendClasses[trend.direction ?? 'neutral'],
                            )}
                        >
                            {trend.value}
                        </div>
                    )}
                </div>
                {(description || trend?.label) && (
                    <p className="text-xs leading-5 text-muted-foreground">
                        {trend?.label ?? description}
                    </p>
                )}
            </CardContent>
        </Card>
    );
}
