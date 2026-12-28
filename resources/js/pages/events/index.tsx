import { EventFilters } from '@/components/events/event-filters';
import { EventsGrid } from '@/components/events/events-grid';
import { Pagination } from '@/components/shared/pagination';
import type { Category, City, EventSummary } from '@/types/event';
import type { Paginated } from '@/types/pagination';
import { Head } from '@inertiajs/react';

type Props = {
    events: Paginated<EventSummary>;
    categories: Category[];
    cities: City[];
    selectedCategory: string | null;
    selectedCity: string | null;
    search: string | null;
};

export default function EventIndexPage({
    events,
    categories,
    cities,
    selectedCategory,
    selectedCity,
    search,
}: Props) {
    const isFiltered = Boolean(selectedCategory || selectedCity || search);

    return (
        <div className="space-y-8">
            <Head title="Events" />
            <header className="space-y-2">
                <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                    Upcoming events
                </h1>
                <p className="text-muted-foreground max-w-prose">
                    Markets and fairs across Ontario. Open an event to see its
                    details.
                </p>
            </header>

            <div className="space-y-4">
                <EventFilters
                    // Remounts the form so its fields follow the URL.
                    key={`${selectedCategory}-${selectedCity}-${search}`}
                    categories={categories}
                    cities={cities}
                    selectedCategory={selectedCategory}
                    selectedCity={selectedCity}
                    search={search}
                    isFiltered={isFiltered}
                />
                <p
                    role="status"
                    className="text-muted-foreground text-sm tabular-nums"
                >
                    {events.total} {events.total === 1 ? 'event' : 'events'}
                </p>
            </div>

            <EventsGrid events={events.data} isFiltered={isFiltered} />
            <Pagination paginator={events} noun="events" />
        </div>
    );
}
