import { OrganizerIndexEvents } from "@/components/events/organizer/index-events";
import { VendorIndexEvents } from "@/components/events/vendor/index-events";
import { CityType, EventCategoryType, EventType } from "@/types/event";
import { usePage } from "@inertiajs/react";

type Props = {
    events: EventType[];
    categories: EventCategoryType[];
    success?: string;
    cities: CityType[];
    selectedCategory?: string;
    selectedCity?: string;
    search?: string;
};

export default function EventsPage({
    events,
    categories,
    success,
    cities,
    selectedCategory,
    selectedCity,
    search,
}: Props) {
    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === "organizer";

    return (
        <>
            {isOrganizer ? (
                <OrganizerIndexEvents events={events} success={success} />
            ) : (
                <VendorIndexEvents
                    events={events}
                    categories={categories}
                    cities={cities}
                    selectedCategory={selectedCategory}
                    selectedCity={selectedCity}
                    search={search}
                />
            )}
        </>
    );
}
