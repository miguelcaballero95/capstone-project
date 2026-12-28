import { EventSidebar } from '@/components/events/event-sidebar';
import { usePage } from '@inertiajs/react';
import { PropsWithChildren } from 'react';

export default function ApplicationsLayout({ children }: PropsWithChildren) {
    const { event } = usePage().props;

    // The page content comes first in the DOM so small screens show it before the event.
    return (
        <div className="grid gap-8 lg:grid-cols-[360px_minmax(0,1fr)] lg:items-start">
            <div className="space-y-6 lg:col-start-2 lg:row-start-1">
                {children}
            </div>
            <div className="lg:col-start-1 lg:row-start-1">
                <EventSidebar event={event} />
            </div>
        </div>
    );
}
