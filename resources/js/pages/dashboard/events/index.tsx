import { EmptyEvents } from '@/components/events/empty-events';
import { OrganizerEventsTable } from '@/components/events/organizer/events-table';
import { Button, buttonVariants } from '@/components/ui/button';
import { index } from '@/routes/dashboard/events';
import { create } from '@/routes/events';
import { OrganizerEventSummary } from '@/types/event';
import { Head, Link } from '@inertiajs/react';

type Paginated<T> = {
    data: T[];
    from: number | null;
    to: number | null;
    total: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

type Props = {
    events: Paginated<OrganizerEventSummary>;
    period: 'upcoming' | 'past';
    hasPastEvents: boolean;
};

const PageLink = ({ url, label }: { url: string | null; label: string }) => {
    if (!url) {
        return (
            <Button variant="outline" className="h-11 px-4 md:h-9" disabled>
                {label}
            </Button>
        );
    }

    return (
        <Link
            href={url}
            className={buttonVariants({
                variant: 'outline',
                className: 'h-11 px-4 md:h-9',
            })}
        >
            {label}
        </Link>
    );
};

export default function DashboardEventIndexPage({
    events,
    period,
    hasPastEvents,
}: Props) {
    const isPast = period === 'past';
    const title = isPast ? 'Past events' : 'My events';

    return (
        <div className="space-y-8">
            <Head title={title} />
            <div className="flex flex-wrap items-end justify-between gap-4">
                <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                    {title}
                </h1>
                <div className="flex items-center gap-2">
                    {(isPast || hasPastEvents) && (
                        <Link
                            href={
                                isPast
                                    ? index()
                                    : index({ query: { period: 'past' } })
                            }
                            data-test="events-period-link"
                            className={buttonVariants({
                                variant: 'link',
                                className: 'h-11 md:h-9',
                            })}
                        >
                            {isPast ? 'Upcoming events' : 'Past events'}
                        </Link>
                    )}
                    <Link
                        href={create()}
                        className={buttonVariants({
                            className: 'h-11 px-4 md:h-9',
                        })}
                    >
                        Create event
                    </Link>
                </div>
            </div>

            {events.total > 0 ? (
                <OrganizerEventsTable
                    events={events.data}
                    pastEvents={isPast}
                />
            ) : !isPast && !hasPastEvents ? (
                <EmptyEvents isOrganizer={true} />
            ) : (
                <p className="bg-card font-heading rounded-lg border p-6 text-xl font-semibold md:p-8">
                    {isPast
                        ? 'You have no past events.'
                        : 'You have no upcoming events.'}
                </p>
            )}

            {events.last_page > 1 && (
                <nav
                    aria-label="Pagination"
                    className="flex flex-wrap items-center justify-between gap-4"
                >
                    <p className="text-muted-foreground text-sm tabular-nums">
                        {events.from && events.to
                            ? `${events.from}-${events.to} of ${events.total} events`
                            : `0 of ${events.total} events`}
                    </p>
                    <div className="flex gap-2">
                        <PageLink url={events.prev_page_url} label="Previous" />
                        <PageLink url={events.next_page_url} label="Next" />
                    </div>
                </nav>
            )}
        </div>
    );
}
