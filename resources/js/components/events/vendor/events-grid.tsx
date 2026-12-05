import { EventSummary } from "@/types/event";
import { EmptyEvents } from "../empty-events";
import { EventCard } from "./event-card";

type Props = {
    events: EventSummary[];
};
export const EventsGrid = ({ events }: Props) => {
    if (events.length === 0) {
        return <EmptyEvents isOrganizer={false} />;
    }

    return (
        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {events.map((event) => (
                <EventCard key={event.id} event={event} />
            ))}
        </div>
    );
};
