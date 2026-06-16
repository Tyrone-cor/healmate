import type { ReactNode } from 'react';
import {
    Area,
    AreaChart,
    Bar,
    BarChart,
    CartesianGrid,
    Cell,
    Line,
    LineChart,
    Pie,
    PieChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { cn } from '@/lib/utils';

export type ChartDatum = {
    name: string;
    total: number;
    status?: string;
};

const chartColors = [
    'var(--chart-1)',
    'var(--chart-2)',
    'var(--chart-3)',
    'var(--chart-4)',
    'var(--chart-5)',
];

const axisStyle = {
    fill: 'var(--muted-foreground)',
    fontSize: 12,
};

function tooltipStyle() {
    return {
        background: 'var(--card)',
        border: '1px solid var(--border)',
        borderRadius: 8,
        color: 'var(--card-foreground)',
        boxShadow: '0 10px 30px rgb(15 23 42 / 0.12)',
    };
}

export function ChartCard({
    title,
    description,
    children,
    className,
}: {
    title: string;
    description?: string;
    children: ReactNode;
    className?: string;
}) {
    return (
        <Card className={cn('overflow-hidden', className)}>
            <CardHeader className="gap-1 border-b border-border/60 pb-4">
                <CardTitle className="text-base">{title}</CardTitle>
                {description && (
                    <CardDescription>{description}</CardDescription>
                )}
            </CardHeader>
            <CardContent className="pt-5">{children}</CardContent>
        </Card>
    );
}

export function StatusBarChart({ data }: { data: ChartDatum[] }) {
    return (
        <div className="h-72">
            <ResponsiveContainer width="100%" height="100%">
                <BarChart data={data} margin={{ left: -24, right: 12 }}>
                    <CartesianGrid
                        vertical={false}
                        stroke="var(--border)"
                        strokeDasharray="4 4"
                    />
                    <XAxis
                        dataKey="name"
                        tick={axisStyle}
                        tickLine={false}
                        axisLine={false}
                    />
                    <YAxis tick={axisStyle} tickLine={false} axisLine={false} />
                    <Tooltip cursor={false} contentStyle={tooltipStyle()} />
                    <Bar dataKey="total" radius={[6, 6, 0, 0]}>
                        {data.map((entry, index) => (
                            <Cell
                                key={entry.name}
                                fill={chartColors[index % chartColors.length]}
                            />
                        ))}
                    </Bar>
                </BarChart>
            </ResponsiveContainer>
        </div>
    );
}

export function TrendAreaChart({ data }: { data: ChartDatum[] }) {
    return (
        <div className="h-72">
            <ResponsiveContainer width="100%" height="100%">
                <AreaChart data={data} margin={{ left: -24, right: 12 }}>
                    <defs>
                        <linearGradient
                            id="trendFill"
                            x1="0"
                            y1="0"
                            x2="0"
                            y2="1"
                        >
                            <stop
                                offset="5%"
                                stopColor="var(--chart-1)"
                                stopOpacity={0.32}
                            />
                            <stop
                                offset="95%"
                                stopColor="var(--chart-1)"
                                stopOpacity={0.02}
                            />
                        </linearGradient>
                    </defs>
                    <CartesianGrid
                        vertical={false}
                        stroke="var(--border)"
                        strokeDasharray="4 4"
                    />
                    <XAxis
                        dataKey="name"
                        tick={axisStyle}
                        tickLine={false}
                        axisLine={false}
                    />
                    <YAxis tick={axisStyle} tickLine={false} axisLine={false} />
                    <Tooltip cursor={false} contentStyle={tooltipStyle()} />
                    <Area
                        type="monotone"
                        dataKey="total"
                        stroke="var(--chart-1)"
                        strokeWidth={2}
                        fill="url(#trendFill)"
                    />
                </AreaChart>
            </ResponsiveContainer>
        </div>
    );
}

export function TrendLineChart({ data }: { data: ChartDatum[] }) {
    return (
        <div className="h-72">
            <ResponsiveContainer width="100%" height="100%">
                <LineChart data={data} margin={{ left: -24, right: 12 }}>
                    <CartesianGrid
                        vertical={false}
                        stroke="var(--border)"
                        strokeDasharray="4 4"
                    />
                    <XAxis
                        dataKey="name"
                        tick={axisStyle}
                        tickLine={false}
                        axisLine={false}
                    />
                    <YAxis tick={axisStyle} tickLine={false} axisLine={false} />
                    <Tooltip cursor={false} contentStyle={tooltipStyle()} />
                    <Line
                        type="monotone"
                        dataKey="total"
                        stroke="var(--chart-2)"
                        strokeWidth={2}
                        dot={{ r: 3, fill: 'var(--chart-2)' }}
                        activeDot={{ r: 5 }}
                    />
                </LineChart>
            </ResponsiveContainer>
        </div>
    );
}

export function StatusPieChart({ data }: { data: ChartDatum[] }) {
    return (
        <div className="grid gap-4 lg:grid-cols-[1fr_180px] lg:items-center">
            <div className="h-72">
                <ResponsiveContainer width="100%" height="100%">
                    <PieChart>
                        <Tooltip contentStyle={tooltipStyle()} />
                        <Pie
                            data={data}
                            dataKey="total"
                            nameKey="name"
                            innerRadius="58%"
                            outerRadius="82%"
                            paddingAngle={3}
                        >
                            {data.map((entry, index) => (
                                <Cell
                                    key={entry.name}
                                    fill={
                                        chartColors[index % chartColors.length]
                                    }
                                />
                            ))}
                        </Pie>
                    </PieChart>
                </ResponsiveContainer>
            </div>
            <div className="grid gap-2">
                {data.map((entry, index) => (
                    <div
                        key={entry.name}
                        className="flex items-center justify-between gap-3 text-sm"
                    >
                        <div className="flex min-w-0 items-center gap-2">
                            <span
                                className="size-2.5 rounded-full"
                                style={{
                                    background:
                                        chartColors[index % chartColors.length],
                                }}
                            />
                            <span className="truncate text-muted-foreground">
                                {entry.name}
                            </span>
                        </div>
                        <span className="font-medium">{entry.total}</span>
                    </div>
                ))}
            </div>
        </div>
    );
}
