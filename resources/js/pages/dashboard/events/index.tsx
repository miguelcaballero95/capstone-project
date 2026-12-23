import { EventsHeader } from '@/components/dashboard/events/events-header';
import { EventsList } from '@/components/dashboard/events/events-list';
import { SuccessAlert } from '@/components/shared/alerts/success';
import { Pagination } from '@/components/shared/pagination';
import type { EventPeriod, OrganizerEventSummary } from '@/types/event';
import type { Paginated } from '@/types/pagination';
import { Head } from '@inertiajs/react';

type Props = {
    events: Paginated<OrganizerEventSummary>;
    period: EventPeriod;
    hasPastEvents: boolean;
};

export default function DashboardEventIndexPage({
    events,
    period,
    hasPastEvents,
}: Props) {
    const title = period === 'past' ? 'Past events' : 'My events';

    return (
        <div className="space-y-8">
            <Head title={title} />
            <EventsHeader
                title={title}
                period={period}
                hasPastEvents={hasPastEvents}
            />
            <SuccessAlert />
            <EventsList
                events={events}
                period={period}
                hasPastEvents={hasPastEvents}
            />
            <Pagination paginator={events} noun="events" />
        </div>
    );
}
