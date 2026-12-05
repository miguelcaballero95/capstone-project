import { EventSummary } from '@/types/event';
import { Link } from '@inertiajs/react';
import { CalendarDays, ImageOff, MapPin, Sparkles } from 'lucide-react';

type Props = {
    event: EventSummary;
};

export const EventCard = ({ event }: Props) => {
    return (
        <article className="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
            <div className="h-52 overflow-hidden bg-linear-to-br from-blue-100 via-indigo-50 to-slate-100">
                {event.image_path ? (
                    <img
                        src={event.image_path}
                        alt={event.name ? `${event.name} cover` : 'Event cover'}
                        className="size-full object-cover transition duration-500 group-hover:scale-105"
                    />
                ) : (
                    <div className="flex size-full flex-col items-center justify-center gap-3 text-blue-700">
                        <div className="flex size-14 items-center justify-center rounded-2xl bg-white/80 shadow-sm">
                            <ImageOff className="size-7" aria-hidden="true" />
                        </div>
                        <span className="text-sm font-semibold">
                            Event image coming soon
                        </span>
                    </div>
                )}
            </div>
            <div className="flex flex-1 flex-col p-6">
                <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                    <Link
                        href={`/events/${event.id}`}
                        className="block underline"
                    >
                        {event.name}
                    </Link>
                </h2>
                {event.description && (
                    <p className="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">
                        {event.description}
                    </p>
                )}
                <div className="mt-5 flex flex-col gap-3 text-sm text-slate-600">
                    <div className="flex items-start gap-3">
                        <CalendarDays
                            className="mt-0.5 size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <span>{event.dates}</span>
                    </div>
                    <div className="flex items-start gap-3">
                        <MapPin
                            className="mt-0.5 size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <span>{event.city}</span>
                    </div>
                    <div className="flex items-start gap-3">
                        <Sparkles
                            className="mt-0.5 size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <span>{event.category}</span>
                    </div>
                </div>
            </div>
        </article>
    );
};
