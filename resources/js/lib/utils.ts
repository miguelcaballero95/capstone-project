import type { ClassValue } from "clsx";
import { clsx } from "clsx";
import { twMerge } from "tailwind-merge";

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function formatDate(date: string) {
    const rawDate = new Date(date);

    return new Intl.DateTimeFormat("en-CA", {
        month: "short",
        day: "numeric",
        year: "numeric",
    }).format(rawDate);
}

export function formatEventDates(startDate: string, endDate: string): string {
    const startRaw = new Date(startDate);
    const endRaw = new Date(endDate);

    const start = formatDate(startDate);

    if (startDate === endDate) {
        return start;
    }

    const end = formatDate(endDate);

    return `${start} – ${end}`;
}

export function imageSrc(imagePath: string): string {
    return `/storage/${imagePath}`;
}
