import { Link } from '@inertiajs/react';
import { format, isValid, parseISO } from 'date-fns';
import {
    CalendarDays,
    ImageOff,
    MapPin,
    Pencil,
    Sparkles,
} from 'lucide-react';

type Props = {
    event: {
        id: number;
        name: string;
        description?: string;
        start_date?: string;
        end_date?: string;
        location?: string;
        image_path?: string;
    };
    isOrganizer: boolean;
};

export const EventCard = ({ event, isOrganizer }: Props) => {
    const startDate = event.start_date ? parseISO(event.start_date) : null;
    const endDate = event.end_date ? parseISO(event.end_date) : null;
    const hasValidStartDate = startDate && isValid(startDate);
    const hasValidEndDate = endDate && isValid(endDate);
    const sameDate =
        hasValidStartDate &&
        hasValidEndDate &&
        format(startDate, 'yyyy-MM-dd') === format(endDate, 'yyyy-MM-dd');
    const dateLabel = sameDate
        ? format(startDate, 'MMM d, yyyy')
        : hasValidStartDate && hasValidEndDate
            ? `${format(startDate, 'MMM d, yyyy')} – ${format(endDate, 'MMM d, yyyy')}`
            : hasValidStartDate
                ? format(startDate, 'MMM d, yyyy')
                : 'Date to be announced';
    const missingDetails = [
        !event.name && 'event name',
        !hasValidStartDate && 'date',
        !event.location && 'location',
    ].filter(Boolean) as string[];
    const imageUrl = event.image_path
        ? event.image_path.startsWith('http') ||
            event.image_path.startsWith('/')
            ? event.image_path
            : `/storage/${event.image_path}`
        : null;

    return (
        <article className="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
            <div className=" h-52 overflow-hidden bg-linear-to-br from-blue-100 via-indigo-50 to-slate-100">
                {imageUrl ? (
                    <img
                        src={imageUrl}
                        alt={event.name ? `${event.name} cover` : 'Event cover'}
                        className="size-full object-cover transition duration-500 group-hover:scale-105"
                    />
                ) : (
                    <div className="flex size-full flex-col items-center justify-center gap-3 text-blue-700">
                        <div className="flex size-14 items-center justify-center rounded-2xl bg-white/80 shadow-sm">
                            <ImageOff className="size-7" aria-hidden="true" />
                        </div>
                        <span className="text-sm font-semibold">Event image coming soon</span>
                    </div>
                )}
            </div>
            <div className="flex flex-1 flex-col p-6">
                {isOrganizer && missingDetails.length > 0 && (
                    <div className="mb-4 flex items-start gap-2 rounded-xl bg-amber-50 px-3 py-2.5 text-xs font-semibold text-amber-800">
                        <Sparkles className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                        <span>Complete your event: add {missingDetails.join(', ')}.</span>
                    </div>
                )}
                <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                    {event.name}
                </h2>
                {event.description && (
                    <p className="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">
                        {event.description}
                    </p>
                )}
                <div className="mt-5 flex flex-col gap-3 text-sm text-slate-600">
                    <div className="flex items-start gap-3">
                        <CalendarDays className="mt-0.5 size-4 shrink-0 text-blue-700" aria-hidden="true" />
                        <span>{dateLabel}</span>
                    </div>
                    <div className="flex items-start gap-3">
                        <MapPin className="mt-0.5 size-4 shrink-0 text-blue-700" aria-hidden="true" />
                        <span>{event.location || 'Location to be announced'}</span>
                    </div>
                </div>
                {isOrganizer && (
                    <div className="mt-auto flex justify-end border-t border-slate-200 pt-5">
                        <Link
                            href={`/events/${event.id}/edit`}
                            className="inline-flex items-center gap-2 rounded-xl bg-blue-50 px-3.5 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-100"
                        >
                            <Pencil className="size-4" aria-hidden="true" />
                            Edit event
                        </Link>
                    </div>
                )}
            </div>
        </article>
    );
};