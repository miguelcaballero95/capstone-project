import { buttonVariants } from '@/components/ui/button';
import { EventType } from '@/types/event';
import { Link } from '@inertiajs/react';
import { format, isValid, parseISO } from 'date-fns';
import { CalendarDays, ImageOff, MapPin, Pencil } from 'lucide-react';

type Props = {
    events: EventType[];
};

export const OrganizerEventsTable = ({ events }: Props) => {
    return (
        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div className="overflow-x-auto">
                <table className="w-full table-fixed text-left">
                    <thead className="border-b border-slate-200 bg-slate-50/80">
                        <tr className="text-xs font-semibold tracking-wide text-slate-500 uppercase">
                            <th className="w-28 px-5 py-4">
                                <span className="sr-only">Event image</span>
                            </th>
                            <th className="px-5 py-4">Event</th>
                            <th className="w-56 px-5 py-4">Date</th>
                            <th className="w-52 px-5 py-4">Location</th>
                            <th className="w-28 px-5 py-4 text-right">
                                <span className="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-200">
                        {events.map((event) => {
                            const startDate = event.start_date
                                ? parseISO(event.start_date)
                                : null;
                            const endDate = event.end_date
                                ? parseISO(event.end_date)
                                : null;
                            const hasValidStartDate =
                                startDate && isValid(startDate);
                            const hasValidEndDate = endDate && isValid(endDate);
                            const sameDate =
                                hasValidStartDate &&
                                hasValidEndDate &&
                                format(startDate, 'yyyy-MM-dd') ===
                                    format(endDate, 'yyyy-MM-dd');
                            const dateLabel = sameDate
                                ? format(startDate, 'MMM d, yyyy')
                                : hasValidStartDate && hasValidEndDate
                                  ? `${format(startDate, 'MMM d, yyyy')} – ${format(endDate, 'MMM d, yyyy')}`
                                  : hasValidStartDate
                                    ? format(startDate, 'MMM d, yyyy')
                                    : 'Date to be announced';
                            const imageUrl = event.image_path
                                ? `/storage/${event.image_path}`
                                : null;

                            return (
                                <tr
                                    key={event.id}
                                    className="group transition-colors hover:bg-blue-50/40"
                                >
                                    <td className="px-5 py-4">
                                        <div className="flex size-16 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-linear-to-br from-blue-100 via-indigo-50 to-slate-100">
                                            {imageUrl ? (
                                                <img
                                                    src={imageUrl}
                                                    alt={
                                                        event.name
                                                            ? `${event.name} cover`
                                                            : 'Event cover'
                                                    }
                                                    className="size-full object-cover"
                                                />
                                            ) : (
                                                <ImageOff
                                                    className="size-6 text-blue-700"
                                                    aria-label="Event image not available"
                                                />
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-5 py-4">
                                        <div className="min-w-0">
                                            <p className="truncate font-bold text-blue-700 underline">
                                                <Link
                                                    href={`/events/${event.id}/edit`}
                                                >
                                                    {event.name}
                                                </Link>
                                            </p>
                                            {event.description && (
                                                <p className="mt-1 line-clamp-1 text-sm text-slate-500">
                                                    {event.description}
                                                </p>
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-5 py-4">
                                        <div className="flex items-start gap-2 text-sm text-slate-600">
                                            <CalendarDays
                                                className="mt-0.5 size-4 shrink-0 text-blue-700"
                                                aria-hidden="true"
                                            />
                                            <span>{dateLabel}</span>
                                        </div>
                                    </td>
                                    <td className="px-5 py-4">
                                        <div className="flex items-start gap-2 text-sm text-slate-600">
                                            <MapPin
                                                className="mt-0.5 size-4 shrink-0 text-blue-700"
                                                aria-hidden="true"
                                            />
                                            <span className="line-clamp-2">
                                                {event.location ||
                                                    'Location to be announced'}
                                            </span>
                                        </div>
                                    </td>
                                    <td className="px-5 py-4">
                                        <div className="flex justify-end gap-1">
                                            <Link
                                                href={`/events/${event.id}/edit`}
                                                className={buttonVariants({
                                                    variant: 'ghost',
                                                    size: 'icon-sm',
                                                })}
                                                aria-label={`Edit ${event.name}`}
                                                title={`Edit ${event.name}`}
                                            >
                                                <Pencil />
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            );
                        })}
                    </tbody>
                </table>
            </div>
        </div>
    );
};
