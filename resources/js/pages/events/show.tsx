import { EventSidebar } from '@/components/events/event-sidebar';
import { GuestStandsNotice } from '@/components/events/guest-stands-notice';
import { StandsGrid } from '@/components/events/stands-grid';
import { buttonVariants } from '@/components/ui/button';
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

    return (
        <div className="mx-auto grid gap-8 lg:grid-cols-[380px_1fr] lg:items-start">
            <Head title="Event" />
            <EventSidebar event={event} />
            <div className="space-y-4">
                <Link
                    href="/events"
                    className={
                        buttonVariants({ size: 'sm', variant: 'ghost' }) +
                        ' text-primary'
                    }
                >
                    <ArrowLeft aria-hidden="true" />
                    Back to events
                </Link>
                <header>
                    <h1 className="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        {event.name}
                    </h1>
                </header>
                {event.description && (
                    <section className="space-y-3">
                        <p className="max-w-prose leading-7 whitespace-pre-line text-slate-600">
                            {event.description}
                        </p>
                    </section>
                )}
                {user ? (
                    <StandsGrid
                        stands={event.stands ?? []}
                        canApply={user.role === 'vendor'}
                    />
                ) : (
                    <GuestStandsNotice />
                )}
            </div>
        </div>
    );
}
