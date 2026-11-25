import { EventType } from '@/types/event';
import { EventCard } from './event-card';

type Props = {
    events: EventType[];
};
export const VendorGrid = ({ events }: Props) => {
    return (

        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {events.map((event) => (
                <EventCard key={event.id} event={event} />
            ))}
        </div>

    );
};
