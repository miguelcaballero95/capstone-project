import { EmptyEvents } from '@/components/dashboard/events/empty-events';
import { StallRows } from '@/components/dashboard/overview/stall-rows';
import { WaitingList } from '@/components/dashboard/overview/waiting-list';
import { buttonVariants } from '@/components/ui/button';
import { create, index } from '@/routes/dashboard/events';
import type {
    DashboardOverviewEvent,
    DashboardWaitingApplication,
} from '@/types/event';
import { Head, Link } from '@inertiajs/react';

type Props = {
    events: DashboardOverviewEvent[];
    waiting: DashboardWaitingApplication[];
    waitingCount: number;
    hasPastEvents: boolean;
};

const waitingSentence = (count: number) => {
    if (count === 0) {
        return 'No applications are waiting for your decision.';
    }

    return count === 1
        ? '1 application is waiting for your decision.'
        : `${count} applications are waiting for your decision.`;
};

export default function DashboardIndexPage({
    events,
    waiting,
    waitingCount,
    hasPastEvents,
}: Props) {
    const hasEvents = events.length > 0;
    // EmptyEvents has its own create button.
    const isNewOrganizer = !hasEvents && !hasPastEvents;

    return (
        <div className="max-w-300 space-y-10">
            <Head title="Dashboard" />
            <header className="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                        Dashboard
                    </h1>
                    {hasEvents && (
                        <p className="text-muted-foreground mt-2 tabular-nums">
                            {waitingSentence(waitingCount)}
                        </p>
                    )}
                </div>
                {!isNewOrganizer && (
                    <Link
                        href={create()}
                        className={buttonVariants({
                            className: 'h-11 px-4 md:h-9',
                        })}
                    >
                        Create event
                    </Link>
                )}
            </header>

            {isNewOrganizer && <EmptyEvents />}

            {!hasEvents && hasPastEvents && (
                <p className="bg-card font-heading rounded-lg border p-6 text-xl font-semibold">
                    You have no upcoming events.
                </p>
            )}

            {hasEvents && (
                <div className="space-y-3">
                    <StallRows events={events} />
                    <Link
                        href={index()}
                        className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center text-sm font-semibold underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
                    >
                        Manage events
                    </Link>
                </div>
            )}

            {waiting.length > 0 && <WaitingList applications={waiting} />}
        </div>
    );
}
