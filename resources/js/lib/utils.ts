import type { InertiaLinkProps } from '@inertiajs/vue3';
import { clsx } from 'clsx';
import type { ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function formatDate(date: string | null): string {
    return date
        ? new Intl.DateTimeFormat(undefined, { dateStyle: 'medium' }).format(new Date(date))
        : 'Date unavailable';
}

export function formatDateTime(date: string | null): string {
    return date
        ? new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(
              new Date(date),
          )
        : 'Date unavailable';
}

export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}
