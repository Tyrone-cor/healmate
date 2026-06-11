import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

export function StatCard({
    label,
    value,
}: {
    label: string;
    value: string | number;
}) {
    return (
        <Card className="gap-3 rounded-lg py-5">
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
