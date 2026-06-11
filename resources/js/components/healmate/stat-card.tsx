import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { cn } from '@/lib/utils';

export function StatCard({
    label,
    value,
    className,
}: {
    label: string;
    value: string | number;
    className?: string;
}) {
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
            <CardContent className="px-5">
                <div className="text-2xl font-semibold">{value}</div>
            </CardContent>
        </Card>
    );
}
