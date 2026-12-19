import { OrganizerEventsTable } from '@/components/events/organizer/events-table';
import { buttonVariants } from '@/components/ui/button';
import { OrganizerEventSummary } from '@/types/event';
import { Head, Link } from '@inertiajs/react';

type Props = {
    events: OrganizerEventSummary[];
};

export default function PastEventsPage({ events }: Props) {
    return (
        <div className="mx-auto space-y-8">
            <Head title="Past Events" />
            <div className="">
                <h1 className="text-2xl font-bold tracking-tight">
                    My past events
                </h1>
            </div>
            <OrganizerEventsTable events={events} pastEvents={true} />
            <div className="mt-8">
                <Link
                    className={
                        buttonVariants({ variant: 'link' }) + ' ml-0 pl-0'
                    }
                    href="/events"
                >
                    View upcoming events
                </Link>
            </div>
        </div>
    );
}
