import { EventSidebar } from '@/components/events/event-sidebar';
import { GuestStandsNotice } from '@/components/events/guest-stands-notice';
import { StandsGrid } from '@/components/events/stands-grid';
import { index } from '@/routes/events';
import type { EventDetails } from '@/types/event';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

type Props = {
    event: EventDetails;
};

export default function EventShowPage({ event }: Props) {
    const {
        auth: { user },
    } = usePage().props;

    // The header comes first in the DOM so small screens show the name before the sidebar.
    return (
        <div className="grid gap-8 lg:grid-cols-[360px_minmax(0,1fr)] lg:grid-rows-[auto_1fr] lg:items-start">
            <Head title={event.name} />
            <header className="space-y-3 lg:col-start-2 lg:row-start-1">
                <Link
                    href={index()}
                    className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center gap-1.5 text-sm font-medium underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
                >
                    <ArrowLeft className="size-4" aria-hidden="true" />
                    Back to events
                </Link>
                <h1 className="text-3xl leading-tight font-bold wrap-break-word md:text-[2.5rem]">
                    {event.name}
                </h1>
                <p className="tabular-nums">
                    {event.dates}, {event.city}
                </p>
                {event.description && (
                    <p className="text-muted-foreground max-w-prose pt-2 whitespace-pre-line">
                        {event.description}
                    </p>
                )}
            </header>

            <div className="lg:col-start-2 lg:row-start-2">
                {user ? (
                    <StandsGrid
                        stands={event.stands ?? []}
                        canApply={user.role === 'vendor'}
                    />
                ) : (
                    <GuestStandsNotice />
                )}
            </div>

            <div className="lg:col-start-1 lg:row-span-2 lg:row-start-1">
                <EventSidebar event={event} />
            </div>
        </div>
    );
}
