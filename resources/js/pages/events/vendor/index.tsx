import { EmptyEvents } from "@/components/events/empty-events";
import { EventFilters } from "@/components/events/vendor/event-filters";
import { VendorGrid } from "@/components/events/vendor/vendor-grid";
import type { Category, City, EventSummary } from "@/types/event";

type Props = {
    events: EventSummary[];
    categories: Category[];
    cities: City[];
    selectedCategory?: string;
    selectedCity?: string;
    search?: string;
};

export default function VendorEvents(params: Props) {
    const {
        events,
        categories,
        cities,
        selectedCategory,
        selectedCity,
        search,
    } = params;

    return (
        <div className="space-y-8">
            <div className="flex items-end justify-between">
                <h1 className="text-2xl font-bold tracking-tight">
                    Upcoming Events
                </h1>
            </div>
            <EventFilters
                categories={categories}
                cities={cities}
                selectedCategory={selectedCategory}
                selectedCity={selectedCity}
                search={search}
            />
            {events.length === 0 ? (
                <EmptyEvents isOrganizer={false} />
            ) : (
                <VendorGrid events={events} />
            )}
        </div>
    );
}
