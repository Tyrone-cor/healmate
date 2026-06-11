import { ClipboardList } from 'lucide-react';

export function EmptyState({
    title,
    description,
}: {
    title: string;
    description?: string;
}) {
    return (
        <div className="flex flex-col items-center justify-center gap-2 rounded-lg border border-dashed bg-muted/30 p-6 text-center">
            <div className="flex size-10 items-center justify-center rounded-full bg-accent text-accent-foreground">
                <ClipboardList className="size-5" />
            </div>
            <p className="text-sm font-medium text-foreground">{title}</p>
            {description && (
                <p className="max-w-md text-sm text-muted-foreground">
                    {description}
                </p>
            )}
        </div>
    );
}
