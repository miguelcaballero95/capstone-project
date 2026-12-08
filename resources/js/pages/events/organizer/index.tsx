import { EmptyEvents } from "@/components/events/empty-events";
import { OrganizerEventsTable } from "@/components/events/organizer/events-table";
import { SuccessAlert } from "@/components/shared/alerts/success";
import { buttonVariants } from "@/components/ui/button";
import { EventSummary } from "@/types/event";
import { Head, Link } from "@inertiajs/react";

type Props = {
    events: EventSummary[];
    hasPastEvents: boolean;
};

export default function OrganizerEvents({ events, hasPastEvents }: Props) {
    return (
        <div className="space-y-8">
            <Head title="My Events" />
            <div className="flex items-end justify-between">
                <h1 className="text-2xl font-bold tracking-tight">My events</h1>
                <Link href="/events/create" className={buttonVariants()}>
                    New event
                </Link>
            </div>
            <SuccessAlert />
            {events.length === 0 ? (
                <EmptyEvents isOrganizer={true} />
            ) : (
                <div>
                    <OrganizerEventsTable events={events} />
                    {hasPastEvents && (
                        <div className="mt-8">
                            <Link
                                className={buttonVariants({ variant: "link" })}
                                href="/events/past"
                            >
                                View past events
                            </Link>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}
