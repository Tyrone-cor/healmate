export function EmptyState({ title }: { title: string }) {
    return (
        <div className="rounded-lg border border-dashed p-6 text-sm text-muted-foreground">
            {title}
        </div>
    );
}
