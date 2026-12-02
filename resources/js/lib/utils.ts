import type { ClassValue } from 'clsx';
import { clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function formatDate(startDate: string, endDate: string): string {
    const startRaw = new Date(startDate);
    const endRaw = new Date(endDate);

    const start = new Intl.DateTimeFormat('en-CA', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    }).format(startRaw);

    if (startDate === endDate) {
        return start;
    }

    const end = new Intl.DateTimeFormat('en-CA', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    }).format(endRaw);

    return `${start} – ${end}`;
}

export function imageSrc(imagePath: string): string {
    return `/storage/${imagePath}`;
}
