import { EventFilters } from "@/components/events/vendor/event-filters";
import { EventsGrid } from "@/components/events/vendor/events-grid";
import type { Category, City, EventSummary } from "@/types/event";
import { Head } from "@inertiajs/react";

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
        <div className="space-y-4">
            <Head title="Events" />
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
            <EventsGrid events={events} />
        </div>
    );
}
