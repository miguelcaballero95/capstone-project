import { FormSection } from '@/components/shared/form-section';
import { EventCategoryType, EventType } from '@/types/event';
import { CalendarDays } from 'lucide-react';
import { EventCategory } from './fields/event-category';
import { EventDates } from './fields/event-dates';
import { EventDescription } from './fields/event-description';
import { EventLocation } from './fields/event-location';
import { EventName } from './fields/event-name';

interface Props {
    event?: EventType;
    errors: {
        name?: string;
        startDate?: string;
        endDate?: string;
        location?: string;
        description?: string;
        category?: string;
    };
    categories: EventCategoryType[];
}
export const EventDetails = ({ event, categories, errors }: Props) => {
    console.log(event);
    return (
        <FormSection
            icon={<CalendarDays size={20} />}
            title="Event details"
            description="The basics: what it is, when it happens and where."
        >
            <EventName
                value={event?.name}
                error={errors.name}
            />
            <EventDates
                initialStartDate={event?.start_date}
                initialEndDate={event?.end_date}
                errors={errors}
            />
            <EventCategory
                categories={categories}
                category={event?.category}
                error={errors.category}
            />
            <EventLocation
                value={event?.location}
                error={errors.location}
            />
            <EventDescription
                value={event?.description}
                error={errors.description}
            />
        </FormSection>
    );
};
