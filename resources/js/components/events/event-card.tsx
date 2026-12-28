import { show } from '@/routes/events';
import type { EventSummary } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    event: EventSummary;
};

export const EventCard = ({ event }: Props) => {
    return (
        <Link
            href={show(event.id)}
            data-test="event-card"
            className="group bg-card focus-visible:outline-ring hover:border-input flex h-full flex-col overflow-hidden rounded-lg border transition-colors focus-visible:outline-2 focus-visible:outline-offset-2"
        >
            {event.image_path ? (
                <img
                    src={event.image_path}
                    alt={event.name}
                    className="aspect-16/10 w-full object-cover"
                />
            ) : (
                <div className="bg-muted text-muted-foreground flex aspect-16/10 items-center justify-center px-4 text-center text-sm font-medium">
                    {event.category}
                </div>
            )}
            <div className="space-y-1 p-4">
                <h2 className="text-xl leading-snug font-semibold wrap-break-word group-hover:underline">
                    {event.name}
                </h2>
                <p className="text-sm tabular-nums">
                    {event.dates}, {event.city}
                </p>
                {/* Without an image the placeholder already names the category. */}
                {event.image_path && (
                    <p className="text-muted-foreground text-sm">
                        {event.category}
                    </p>
                )}
            </div>
        </Link>
    );
};
