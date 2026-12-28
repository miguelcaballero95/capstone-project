import { show } from '@/routes/events';
import type { EventDetails, Stand } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    event: EventDetails;
    stand: Stand;
};

export const StandSummary = ({ event, stand }: Props) => {
    return (
        <section className="bg-card space-y-2 rounded-lg border p-5">
            <div className="flex items-start justify-between gap-3">
                <h2 className="min-w-0 text-xl font-semibold wrap-break-word">
                    {stand.label}
                </h2>
                {stand.size && (
                    <span className="text-muted-foreground shrink-0 text-sm tabular-nums">
                        {stand.size}
                    </span>
                )}
            </div>
            {stand.description && (
                <p className="text-muted-foreground max-w-prose text-sm">
                    {stand.description}
                </p>
            )}
            <Link
                href={show(event.id)}
                data-test="application-event-link"
                className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center text-sm font-semibold underline underline-offset-4 focus-visible:outline-2 md:min-h-9"
            >
                {event.name}
            </Link>
        </section>
    );
};
