import { EventSidebar } from "@/components/events/event-sidebar";
import { MissingDetails } from "@/components/events/organizer/missing-details";
import { buttonVariants } from "@/components/ui/button";
import type { EventDetails } from "@/types/event";
import { Link, usePage } from "@inertiajs/react";
import { ArrowLeft, Ruler, Store } from "lucide-react";

type Props = {
    event: EventDetails;
};

export default function EventShowPage({ event }: Props) {
    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === "organizer";

    const stands = event.stands ?? [];
    return (
        <div className="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[380px_1fr] lg:items-start">
            <EventSidebar event={event} />
            <div className="space-y-4">
                <Link
                    href="/events"
                    className={
                        buttonVariants({ size: "sm", variant: "ghost" }) +
                        " text-primary"
                    }
                >
                    <ArrowLeft aria-hidden="true" />
                    Back to events
                </Link>
                {isOrganizer && <MissingDetails event={event} />}
                <h1 className="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                    {event.name}
                </h1>
                {event.description && (
                    <section className="space-y-3">
                        <p className="max-w-prose leading-7 whitespace-pre-line text-slate-600">
                            {event.description}
                        </p>
                    </section>
                )}

                <section className="space-y-4">
                    <div className="flex items-center gap-3">
                        <div className="flex size-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <Store className="size-5" aria-hidden="true" />
                        </div>
                        <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                            Stands ({stands.length})
                        </h2>
                    </div>
                    {stands.length === 0 ? (
                        <p className="text-sm text-slate-600">
                            No stands have been added to this event yet.
                        </p>
                    ) : (
                        <ul className="grid gap-4 sm:grid-cols-2">
                            {stands.map((stand) => (
                                <li
                                    key={stand.id}
                                    className="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                                >
                                    <div className="flex items-start justify-between gap-3">
                                        <h3 className="font-bold text-slate-950">
                                            {stand.label}
                                        </h3>
                                        {stand.size && (
                                            <span className="flex shrink-0 items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                <Ruler
                                                    className="size-3"
                                                    aria-hidden="true"
                                                />
                                                {stand.size}
                                            </span>
                                        )}
                                    </div>
                                    {stand.description && (
                                        <p className="mt-2 text-sm leading-6 text-slate-600">
                                            {stand.description}
                                        </p>
                                    )}
                                    <div className="mt-4 flex flex-col gap-2 border-t border-slate-100 pt-4">
                                        <p className="text-sm text-slate-600">
                                            Interested in this stand? Send your
                                            application.
                                        </p>
                                        <a
                                            href={`/applications/create?stand_id=${stand.id}`}
                                            className={buttonVariants({
                                                size: "sm",
                                            })}
                                        >
                                            Apply for this stand
                                        </a>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    )}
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
            </div>
        </div>
    );
}
