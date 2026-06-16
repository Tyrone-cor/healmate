import AppLogoIcon from '@/components/app-logo-icon';

export default function AppLogo() {
    return (
        <>
            <div className="flex aspect-square size-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-cyan-500 via-primary to-emerald-500 text-white shadow-sm shadow-primary/25">
                <AppLogoIcon className="size-6" />
            </div>
            <div className="grid min-w-0 flex-1 text-left text-sm leading-none">
                <span className="truncate leading-tight font-semibold">
                    HealMate
                </span>
                <span className="mt-1 truncate text-xs leading-none text-sidebar-foreground/60">
                    Care operations
                </span>
            </div>
        </>
    );
}
