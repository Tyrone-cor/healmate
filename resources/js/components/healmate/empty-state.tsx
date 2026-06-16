import { ClipboardList } from 'lucide-react';

export function EmptyState({
    title,
    description,
}: {
    title: string;
    description?: string;
}) {
    return (
        <div className="flex flex-col items-center justify-center gap-3 rounded-lg border border-dashed border-primary/25 bg-gradient-to-br from-background via-muted/30 to-accent/30 p-8 text-center">
            <div className="flex size-12 items-center justify-center rounded-lg border border-primary/15 bg-background text-primary shadow-sm">
                <ClipboardList className="size-5" />
            </div>
            <p className="text-sm font-semibold text-foreground">{title}</p>
            {description && (
                <p className="max-w-md text-sm leading-6 text-muted-foreground">
                    {description}
                </p>
            )}
        </div>
    );
}
