import { buttonVariants } from '@/components/ui/button';
import { EventType } from '@/types/event';
import { Link } from '@inertiajs/react';
import { Check } from 'lucide-react';
import { EmptyEvents } from '../empty-events';
import { OrganizerEventsTable } from './events-table';

type Props = {
    events: EventType[];
    success?: string;
};
export const OrganizerIndexEvents = ({ events, success }: Props) => {
    return (
        <div className="space-y-8">
            <div className="flex items-end justify-between">
                <h1 className="text-2xl font-bold tracking-tight">My Events</h1>
                <Link href="/events/create" className={buttonVariants()}>
                    New Event
                </Link>
            </div>
            {success && (
                <div className="flex items-center justify-start gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 p-4">
                    <div className="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100">
                        <Check className="text-emerald-700" size={18} />
                    </div>
                    <p className="text-sm font-bold text-emerald-700 uppercase">
                        {success}
                    </p>
                </div>
            )}
            {events.length === 0 ? (
                <EmptyEvents isOrganizer={true} />
            ) : (
                <div>
                    <OrganizerEventsTable events={events} />
                    <div className="mt-8">
                        <Link
                            className={buttonVariants({ variant: 'link' })}
                            href="/events/past"
                        >
                            View Past Events
                        </Link>
                    </div>
                </div>
            )}
        </div>
    );
};
