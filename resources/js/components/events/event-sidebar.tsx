import type { EventDetails } from '@/types/event';
import {
    Building2,
    CalendarDays,
    Mail,
    MapPin,
    Store,
    Tag,
    type LucideIcon,
} from 'lucide-react';

type Props = {
    event: EventDetails;
};

type Detail = {
    label: string;
    icon: LucideIcon;
    value?: string;
};

const Details = ({ details }: { details: Detail[] }) => (
    <dl className="space-y-3 text-sm">
        {details.map(
            ({ label, icon: Icon, value }) =>
                value && (
                    <div key={label} className="flex items-start gap-2">
                        <dt>
                            <Icon
                                className="text-muted-foreground mt-0.5 size-4"
                                strokeWidth={1.5}
                                aria-hidden="true"
                            />
                            <span className="sr-only">{label}</span>
                        </dt>
                        <dd className="min-w-0 wrap-break-word tabular-nums">
                            {value}
                        </dd>
                    </div>
                ),
        )}
    </dl>
);

export const EventSidebar = ({ event }: Props) => {
    return (
        <aside className="space-y-6">
            {event.image_path ? (
                <img
                    src={event.image_path}
                    alt={event.name}
                    className="max-h-96 w-full rounded-xl border object-cover"
                />
            ) : (
                <div className="bg-muted text-muted-foreground flex aspect-4/3 items-center justify-center rounded-xl text-sm font-medium">
                    {event.category}
                </div>
            )}

            <section className="space-y-3">
                <h2 className="text-xl font-semibold">Event details</h2>
                <Details
                    details={[
                        {
                            label: 'Dates',
                            icon: CalendarDays,
                            value: event.dates,
                        },
                        {
                            label: 'Address',
                            icon: MapPin,
                            value: event.location,
                        },
                        { label: 'City', icon: Building2, value: event.city },
                        { label: 'Category', icon: Tag, value: event.category },
                    ]}
                />
            </section>

            <section className="space-y-3 border-t pt-6">
                <h2 className="text-xl font-semibold">Organizer</h2>
                <Details
                    details={[
                        {
                            label: 'Business name',
                            icon: Store,
                            value: event.organizer.business_name,
                        },
                        {
                            label: 'Email',
                            icon: Mail,
                            value: event.organizer.email,
                        },
                    ]}
                />
            </section>

            {event.map_path && (
                <section className="space-y-2 border-t pt-6">
                    <h2 className="text-xl font-semibold">Venue map</h2>
                    <img
                        src={event.map_path}
                        alt={`${event.name} venue map`}
                        className="w-full rounded-xl border object-contain"
                    />
                </section>
            )}
        </aside>
    );
};
