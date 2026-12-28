import type { EventSummary } from '@/types/event';
import { EmptyEvents } from './empty-events';
import { EventCard } from './event-card';

type Props = {
    events: EventSummary[];
    isFiltered: boolean;
};

export const EventsGrid = ({ events, isFiltered }: Props) => {
    if (events.length === 0) {
        return <EmptyEvents isFiltered={isFiltered} />;
    }

    // Goes from one column to three: nine cards would leave one alone in two.
    return (
        <ul className="grid gap-6 md:grid-cols-3">
            {events.map((event) => (
                <li key={event.id}>
                    <EventCard event={event} />
                </li>
            ))}
        </ul>
    );
};
