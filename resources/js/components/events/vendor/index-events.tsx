import { CityType, EventCategoryType, EventType } from "@/types/event";
import { EmptyEvents } from "../empty-events";

import { EventFilters } from "./event-filters";
import { VendorGrid } from "./vendor-grid";

type Props = {
    events: EventType[];
    categories: EventCategoryType[];
    cities: CityType[];
    selectedCategory?: string;
    selectedCity?: string;
    search?: string;
};
export const VendorIndexEvents = (params: Props) => {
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
};
