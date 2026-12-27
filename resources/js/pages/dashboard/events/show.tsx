import { EventPanel } from '@/components/dashboard/events/event-panel';
import { EventStandsTable } from '@/components/dashboard/events/event-stands-table';
import { MissingDetails } from '@/components/dashboard/events/missing-details';
import { buttonVariants } from '@/components/ui/button';
import { deleteMethod } from '@/actions/App/Http/Controllers/Dashboard/DashboardEventController';
import { edit, index } from '@/routes/dashboard/events';
import type { DashboardEvent } from '@/types/event';
import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Pencil, Trash } from 'lucide-react';

type Props = {
    event: DashboardEvent;
};

export default function DashboardEventShowPage({ event }: Props) {
    return (
        <div className="mx-auto grid max-w-300 gap-8 xl:grid-cols-[minmax(0,1fr)_320px] xl:items-start">
            <Head title={event.name} />
            <div className="space-y-8">
                <header>
                    <Link
                        href={
                            event.is_past
                                ? index({ query: { period: 'past' } })
                                : index()
                        }
                        className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center gap-1.5 text-sm font-medium underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 md:min-h-9"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        {event.is_past ? 'Past events' : 'Events'}
                    </Link>
                    <div className="flex flex-wrap items-start justify-between gap-4">
                        <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                            {event.name}
                        </h1>
                        {event.is_past ? (
                            <Link
                                href={deleteMethod(event.id)}
                                data-test="event-delete-button"
                                className={buttonVariants({
                                    variant: 'destructive',
                                    className: 'h-11 px-4 md:h-9',
                                })}
                            >
                                <Trash aria-hidden="true" />
                                Delete event
                            </Link>
                        ) : (
                            <Link
                                href={edit(event.id)}
                                data-test="event-edit-button"
                                className={buttonVariants({
                                    className: 'h-11 px-4 md:h-9',
                                })}
                            >
                                <Pencil aria-hidden="true" />
                                Edit event
                            </Link>
                        )}
                    </div>
                </header>
                {!event.is_past && <MissingDetails event={event} />}
                <EventStandsTable
                    eventId={event.id}
                    stands={event.stands}
                    isPast={event.is_past}
                />
                {event.description && (
                    <section className="space-y-2">
                        <h2 className="font-heading text-xl font-semibold">
                            Description
                        </h2>
                        <p className="max-w-prose whitespace-pre-line">
                            {event.description}
                        </p>
                    </section>
                )}
            </div>
            <EventPanel event={event} />
        </div>
    );
}
