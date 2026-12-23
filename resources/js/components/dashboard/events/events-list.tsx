import { EmptyEvents } from '@/components/events/empty-events';
import { OrganizerEventsTable } from '@/components/events/organizer/events-table';
import type { EventPeriod, OrganizerEventSummary } from '@/types/event';
import type { Paginated } from '@/types/pagination';

type Props = {
    events: Paginated<OrganizerEventSummary>;
    period: EventPeriod;
    hasPastEvents: boolean;
};

export const EventsList = ({ events, period, hasPastEvents }: Props) => {
    const isPast = period === 'past';

    if (events.total > 0) {
        return (
            <OrganizerEventsTable events={events.data} pastEvents={isPast} />
        );
    }

    if (!isPast && !hasPastEvents) {
        return <EmptyEvents isOrganizer={true} />;
    }

    return (
        <p className="bg-card font-heading rounded-lg border p-6 text-xl font-semibold md:p-8">
            {isPast
                ? 'You have no past events.'
                : 'You have no upcoming events.'}
        </p>
    );
};
