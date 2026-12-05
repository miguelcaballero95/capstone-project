import { buttonVariants } from "@/components/ui/button";
import { EventSummary } from "@/types/event";
import { Link } from "@inertiajs/react";
import {
    CalendarDays,
    CircleCheck,
    Eye,
    ImageOff,
    MapPin,
    Pencil,
    TriangleAlert,
} from "lucide-react";

type Props = {
    events: EventSummary[];
    pastEvents?: boolean;
};

export const OrganizerEventsTable = ({ events, pastEvents = false }: Props) => {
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
                            {!pastEvents && (
                                <th className="w-64 px-5 py-4">Details</th>
                            )}
                            <th className="w-48 px-5 py-4 text-right">
                                <span className="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-200">
                        {events.map((event) => {
                            return (
                                <tr
                                    key={event.id}
                                    className="group transition-colors hover:bg-blue-50/40"
                                >
                                    <td className="px-5 py-4">
                                        <div className="flex size-16 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-linear-to-br from-blue-100 via-indigo-50 to-slate-100">
                                            {event.image_path ? (
                                                <img
                                                    src={event.image_path}
                                                    alt={`${event.name} cover`}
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
                                                    href={`/events/${event.id}`}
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
                                            <span>{event.dates}</span>
                                        </div>
                                    </td>
                                    <td className="px-5 py-4">
                                        <div className="flex items-start gap-2 text-sm text-slate-600">
                                            <MapPin
                                                className="mt-0.5 size-4 shrink-0 text-blue-700"
                                                aria-hidden="true"
                                            />
                                            <span className="line-clamp-2">
                                                {event.city}
                                            </span>
                                        </div>
                                    </td>
                                    {!pastEvents && (
                                        <td className="px-5 py-4">
                                            {event.is_complete ? (
                                                <span className="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-sm font-medium text-green-800 ring-1 ring-green-600/20 ring-inset">
                                                    <CircleCheck
                                                        className="size-4"
                                                        aria-hidden="true"
                                                    />
                                                    All details added
                                                </span>
                                            ) : (
                                                <div className="text-sm">
                                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 font-medium text-amber-800 ring-1 ring-amber-600/20 ring-inset">
                                                        <TriangleAlert
                                                            className="size-4"
                                                            aria-hidden="true"
                                                        />
                                                        Details missing
                                                    </span>
                                                    <p className="mt-1 text-slate-500">
                                                        Edit the event to add
                                                        all details.
                                                    </p>
                                                </div>
                                            )}
                                        </td>
                                    )}

                                    <td className="px-5 py-4">
                                        <div className="flex justify-end gap-1">
                                            <Link
                                                href={`/events/${event.id}`}
                                                className={buttonVariants({
                                                    variant: "ghost",
                                                    size: "sm",
                                                })}
                                            >
                                                <Eye />
                                                View
                                            </Link>
                                            {!pastEvents && (
                                                <Link
                                                    href={`/events/${event.id}/edit`}
                                                    className={buttonVariants({
                                                        variant: "ghost",
                                                        size: "sm",
                                                    })}
                                                >
                                                    <Pencil />
                                                    Edit
                                                </Link>
                                            )}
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
