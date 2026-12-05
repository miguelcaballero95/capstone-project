import { OrganizerEventsTable } from "@/components/events/organizer/events-table";
import { buttonVariants } from "@/components/ui/button";
import { EventSummary } from "@/types/event";
import { Link } from "@inertiajs/react";

type Props = {
    events: EventSummary[];
};

export default function PastEventsPage({ events }: Props) {
    return (
        <div className="mx-auto max-w-7xl space-y-8">
            <div className="">
                <h1 className="text-2xl font-bold tracking-tight">
                    My Past Events
                </h1>
                <Link
                    className={
                        buttonVariants({ variant: "link" }) + " ml-0 pl-0"
                    }
                    href="/events"
                >
                    Go to Upcoming Events
                </Link>
            </div>
            <OrganizerEventsTable events={events} pastEvents={true} />
        </div>
    );
}
