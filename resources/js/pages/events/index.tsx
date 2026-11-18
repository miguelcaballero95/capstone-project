import { EmptyEvents } from '@/components/events/empty-events';
import { OrganizerTable } from '@/components/events/organizer-table';
import { VendorGrid } from '@/components/events/vendor-grid';
import { buttonVariants } from '@/components/ui/button';
import { EventSummary } from '@/types/event';
import { Link, usePage } from '@inertiajs/react';

type Props = {
    events: EventSummary[];
}

export default function EventsPage({ events }: Props) {
    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === 'organizer';
    return (
        <div className="mx-auto max-w-7xl space-y-8">
            <div className="flex items-end justify-between">
                <h1 className="text-2xl font-bold tracking-tight">
                    {isOrganizer ? 'My Events' : 'Upcoming Events'}
                </h1>
                {isOrganizer && (
                    <Link href="/events/create" className={buttonVariants()}>
                        New Event
                    </Link>
                )}
            </div>
            {
                events.length === 0
                    ? (<EmptyEvents isOrganizer={isOrganizer} />)
                    : (
                        isOrganizer ? <OrganizerTable events={events} /> : <VendorGrid events={events} />
                    )
            }
        </div>
    );
}
