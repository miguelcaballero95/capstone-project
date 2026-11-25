import { EmptyEvents } from '@/components/events/empty-events';
import { EventFilters } from '@/components/events/event-filters';
import { OrganizerTable } from '@/components/events/organizer-table';
import { VendorGrid } from '@/components/events/vendor-grid';
import { buttonVariants } from '@/components/ui/button';
import { EventCategoryType, EventType } from '@/types/event';
import { Link, usePage } from '@inertiajs/react';
import { Check } from 'lucide-react';

type Props = {
    events: EventType[];
    categories: EventCategoryType[];
    success?: string;
    cities: { value: string; label: string }[];
    selectedCategory?: string;
    selectedCity?: string;
    search?: string;
};

export default function EventsPage({ events, categories, success, cities, selectedCategory, selectedCity, search }: Props) {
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
            {
                !isOrganizer && (
                    <EventFilters
                        categories={categories}
                        cities={cities}
                        selectedCategory={selectedCategory}
                        selectedCity={selectedCity}
                        search={search}
                    />)
            }
            {events.length === 0 ? (
                <EmptyEvents isOrganizer={isOrganizer} />
            ) : isOrganizer ? (
                <>
                    <OrganizerTable events={events} />
                    <div>
                        <Link
                            className={buttonVariants({ variant: 'link' })}
                            href="/events/past"
                        >
                            View Past Events
                        </Link>
                    </div>
                </>
            ) : (
                <VendorGrid events={events} />
            )}
        </div>
    );
}
