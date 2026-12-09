import { EventDetails } from '@/types/event';
import { usePage } from '@inertiajs/react';
import {
    Building2,
    CalendarDays,
    ImageOff,
    Mail,
    MapPin,
    Tag,
} from 'lucide-react';

type Props = {
    event: EventDetails;
};
export const EventSidebar = ({ event }: Props) => {
    const { auth } = usePage().props;

    const isOrganizer = auth.user.role === 'organizer';

    return (
        <aside className="space-y-6 lg:sticky lg:top-6">
            <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                {event.image_path ? (
                    <img
                        src={event.image_path}
                        alt={`${event.name} poster`}
                        className="mx-auto max-h-[60vh] w-full object-contain"
                    />
                ) : (
                    <div className="flex aspect-3/4 flex-col items-center justify-center gap-3 bg-linear-to-br from-blue-100 via-indigo-50 to-slate-100 text-blue-700">
                        <ImageOff className="size-8" aria-hidden="true" />
                        <span className="text-sm font-semibold">
                            Event image coming soon
                        </span>
                    </div>
                )}
            </div>

            {!isOrganizer && (
                <section className="space-y-3">
                    <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                        Organizer
                    </h2>
                    {event.organizer.business_name && (
                        <div className="flex items-center gap-2">
                            <dt className="sr-only">Business Name</dt>
                            <Building2
                                className="size-4 shrink-0 text-blue-700"
                                aria-hidden="true"
                            />
                            <dd>{event.organizer.business_name}</dd>
                        </div>
                    )}
                    <div className="flex items-center gap-2">
                        <dt className="sr-only">Organizer email</dt>
                        <Mail
                            className="size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <dd>{event.organizer.email}</dd>
                    </div>
                </section>
            )}
            <section className="space-y-3">
                <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                    Event details
                </h2>
                <dl className="flex flex-col gap-3 text-slate-600 sm:flex-row sm:flex-wrap sm:gap-x-8 lg:flex-col">
                    <div className="flex items-center gap-2">
                        <dt className="sr-only">Date</dt>
                        <CalendarDays
                            className="size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <dd>{event.dates}</dd>
                    </div>
                    {event.location && (
                        <div className="flex items-center gap-2">
                            <dt className="sr-only">Location</dt>
                            <MapPin
                                className="size-4 shrink-0 text-blue-700"
                                aria-hidden="true"
                            />
                            <dd>{event.location}</dd>
                        </div>
                    )}
                    {event.city && (
                        <div className="flex items-center gap-2">
                            <dt className="sr-only">City</dt>
                            <Building2
                                className="size-4 shrink-0 text-blue-700"
                                aria-hidden="true"
                            />
                            <dd>{event.city}</dd>
                        </div>
                    )}

                    <div className="flex items-center gap-2">
                        <dt className="sr-only">Category</dt>
                        <Tag
                            className="size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <dd>{event.category}</dd>
                    </div>
                </dl>
            </section>

            {event.map_path && (
                <section className="space-y-3">
                    <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                        Venue map
                    </h2>
                    <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
                        <img
                            src={event.map_path}
                            alt={`${event.name} map`}
                            className="w-full rounded-xl object-contain"
                        />
                    </div>
                </section>
            )}
        </aside>
    );
};
