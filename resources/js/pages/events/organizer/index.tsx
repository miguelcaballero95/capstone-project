import { EmptyEvents } from '@/components/dashboard/events/empty-events';
import { EventsTable } from '@/components/dashboard/events/events-table';
import { SuccessAlert } from '@/components/shared/alerts/success';
import { buttonVariants } from '@/components/ui/button';
import { create } from '@/routes/dashboard/events';
import { past } from '@/routes/events';
import { OrganizerEventSummary } from '@/types/event';
import { Head, Link } from '@inertiajs/react';

type Props = {
    events: OrganizerEventSummary[];
    hasPastEvents: boolean;
};

export default function OrganizerEvents({ events, hasPastEvents }: Props) {
    return (
        <div className="space-y-8">
            <Head title="My Events" />
            <div className="flex flex-wrap items-end justify-between gap-4">
                <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                    My events
                </h1>
                <div className="flex items-center gap-2">
                    {hasPastEvents && (
                        <Link
                            className={buttonVariants({ variant: 'link' })}
                            href={past()}
                        >
                            Past events
                        </Link>
                    )}
                    <Link href={create()} className={buttonVariants()}>
                        Create event
                    </Link>
                </div>
            </div>
            <SuccessAlert />
            {events.length === 0 ? (
                <EmptyEvents />
            ) : (
                <EventsTable events={events} />
            )}
        </div>
    );
}
