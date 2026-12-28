import { edit, show } from '@/routes/dashboard/events';
import type { DashboardOverviewEvent } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    events: DashboardOverviewEvent[];
};

// The fill differs as well as the color, so the states don't rely on color alone.
const squares = {
    taken: { label: 'Taken', className: 'bg-success' },
    pending: {
        label: 'Has applications',
        className:
            'border border-warning bg-[linear-gradient(to_top_left,var(--warning)_50%,transparent_50%)]',
    },
    open: { label: 'Open', className: 'border border-input' },
};

const states = ['taken', 'pending', 'open'] as const;

const Square = ({ state }: { state: keyof typeof squares }) => (
    <span
        data-state={state}
        className={`size-4 shrink-0 rounded-[3px] ${squares[state].className}`}
    />
);

const summary = ({ taken, pending, open }: DashboardOverviewEvent) => {
    const text = `${taken} of ${taken + pending + open} taken`;

    return pending > 0 ? `${text}, ${pending} with applications` : text;
};

export const StallRows = ({ events }: Props) => {
    return (
        <section aria-labelledby="upcoming-title" className="space-y-3">
            <div className="flex flex-wrap items-end justify-between gap-3">
                <h2
                    id="upcoming-title"
                    className="font-heading text-[1.5625rem] leading-[1.2] font-semibold tracking-[-0.01em]"
                >
                    Upcoming events
                </h2>
                <ul className="text-muted-foreground flex flex-wrap gap-x-4 gap-y-1 text-sm">
                    {states.map((state) => (
                        <li key={state} className="flex items-center gap-1.5">
                            <span aria-hidden="true" className="flex">
                                <Square state={state} />
                            </span>
                            {squares[state].label}
                        </li>
                    ))}
                </ul>
            </div>
            <ul className="divide-border bg-card divide-y overflow-hidden rounded-lg border">
                {events.map((event) => {
                    const total = event.taken + event.pending + event.open;

                    return (
                        <li
                            key={event.id}
                            data-test="overview-event-row"
                            className="hover:bg-muted relative grid gap-3 p-5 transition-colors md:grid-cols-[minmax(0,18rem)_minmax(0,1fr)] md:gap-6"
                        >
                            <div>
                                <Link
                                    href={show(event.id)}
                                    data-test="overview-event-link"
                                    className="font-heading focus-visible:outline-ring text-xl font-semibold wrap-break-word after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-offset-2"
                                >
                                    {event.name}
                                </Link>
                                <p className="text-muted-foreground text-sm tabular-nums">
                                    {event.dates}, {event.city}
                                </p>
                            </div>
                            {total === 0 ? (
                                <div className="flex flex-wrap items-center justify-between gap-3">
                                    <p className="text-muted-foreground text-sm">
                                        No stands yet
                                    </p>
                                    <Link
                                        href={edit(event.id)}
                                        className="text-primary focus-visible:outline-ring relative z-10 inline-flex min-h-11 items-center text-sm font-semibold underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
                                    >
                                        Add stands
                                        <span className="sr-only">
                                            {' '}
                                            to {event.name}
                                        </span>
                                    </Link>
                                </div>
                            ) : (
                                <div className="space-y-2">
                                    <div
                                        aria-hidden="true"
                                        className="flex flex-wrap gap-1"
                                    >
                                        {states.flatMap((state) =>
                                            Array.from(
                                                { length: event[state] },
                                                (_, index) => (
                                                    <Square
                                                        key={`${state}-${index}`}
                                                        state={state}
                                                    />
                                                ),
                                            ),
                                        )}
                                    </div>
                                    <p className="text-sm tabular-nums">
                                        {summary(event)}
                                    </p>
                                </div>
                            )}
                        </li>
                    );
                })}
            </ul>
        </section>
    );
};
