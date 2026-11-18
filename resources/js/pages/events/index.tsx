import { EmptyEvents } from '@/components/events/empty-events';
import { EventCard } from '@/components/events/event-card';
import { buttonVariants } from '@/components/ui/button';
import { Link, usePage } from '@inertiajs/react';

type Props = {
    events: {
        id: number;
        name: string;
        description?: string;
        start_date: string;
        end_date?: string;
        location?: string;
        image_path?: string;
    }[];
}

export default function EventsPage({ events }: Props) {
    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === 'organizer';

    return (
        <div className="mx-auto max-w-7xl space-y-8">
            <div className="flex items-end justify-between">
                <h1 className="text-2xl font-bold tracking-tight">
                    {isOrganizer ? 'My Events' : 'Upcoming Events'}
                </h1>
                {isOrganizer && (
                    <Link href="/events/create" className={buttonVariants()}>
                        New Event
                    </Link>
                )}
            </div>
            {
                events.length === 0
                    ? (<EmptyEvents isOrganizer={isOrganizer} />)
                    : (
                        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
                            {events.map(event => (<EventCard key={event.id} event={event} isOrganizer={isOrganizer} />))}
                        </div>
                    )
            }
        </div>
    );
}
