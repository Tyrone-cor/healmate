import type { InertiaLinkProps } from '@inertiajs/react';
import { clsx } from 'clsx';
import type { ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function toUrl(url: NonNullable<InertiaLinkProps['href']>): string {
    return typeof url === 'string' ? url : url.url;
}

const philippineTimeZone = 'Asia/Manila';

const dateTimeFormatter = new Intl.DateTimeFormat('en-US', {
    timeZone: philippineTimeZone,
    month: 'long',
    day: 'numeric',
    year: 'numeric',
    hour: 'numeric',
    minute: '2-digit',
    hour12: true,
});

const dateFormatter = new Intl.DateTimeFormat('en-US', {
    timeZone: philippineTimeZone,
    month: 'long',
    day: 'numeric',
    year: 'numeric',
});

const timeFormatter = new Intl.DateTimeFormat('en-US', {
    timeZone: philippineTimeZone,
    hour: 'numeric',
    minute: '2-digit',
    hour12: true,
});

function normalizeDateTime(value: string): string {
    return value
        .trim()
        .replace(' ', 'T')
        .replace(/\.(\d{3})\d+(Z|[+-])/, '.$1$2');
}

function parseDateTime(value: string): Date | null {
    const parsedDate = new Date(normalizeDateTime(value));

    return Number.isNaN(parsedDate.getTime()) ? null : parsedDate;
}

function extractDatePart(value: string): string {
    return normalizeDateTime(value).match(/^(\d{4}-\d{2}-\d{2})/)?.[1] ?? value;
}

function extractTimePart(value: string): string {
    const normalizedValue = normalizeDateTime(value);

    return (
        normalizedValue.match(/T(\d{2}:\d{2}(?::\d{2})?)/)?.[1] ??
        normalizedValue.match(/^(\d{2}:\d{2}(?::\d{2})?)/)?.[1] ??
        value
    );
}

function formatPhilippineDateTime(value: Date): string {
    const parts = dateTimeFormatter.formatToParts(value);
    const part = (type: Intl.DateTimeFormatPartTypes): string =>
        parts.find((datePart) => datePart.type === type)?.value ?? '';

    return `${part('month')} ${part('day')}, ${part('year')}, ${part('hour')}:${part('minute')} ${part('dayPeriod')}`;
}

export function formatDateTime(
    value: string | null | undefined,
    fallback = 'Not set',
): string {
    if (!value) {
        return fallback;
    }

    const parsedDate = parseDateTime(value);

    return parsedDate ? formatPhilippineDateTime(parsedDate) : value;
}

export function formatDate(
    value: string | null | undefined,
    fallback = 'Not set',
): string {
    if (!value) {
        return fallback;
    }

    const parsedDate = parseDateTime(
        `${extractDatePart(value)}T00:00:00+08:00`,
    );

    return parsedDate ? dateFormatter.format(parsedDate) : value;
}

export function formatTime(
    value: string | null | undefined,
    fallback = 'Not set',
): string {
    if (!value) {
        return fallback;
    }

    const parsedDate = parseDateTime(
        `1970-01-01T${extractTimePart(value)}+08:00`,
    );

    return parsedDate ? timeFormatter.format(parsedDate) : value;
}

export function formatDateTimeParts(
    date: string | null | undefined,
    time: string | null | undefined,
    fallback = 'Not set',
): string {
    if (!date) {
        return fallback;
    }

    if (!time) {
        return formatDate(date, fallback);
    }

    return formatDateTime(
        `${extractDatePart(date)}T${extractTimePart(time)}+08:00`,
        fallback,
    );
}
