import { FormSection } from '@/components/shared/form-section';
import { FieldGroup } from '@/components/ui/field';
import { EventCategoryType, EventType } from '@/types/event';
import { CalendarDays } from 'lucide-react';
import { EventCategory } from './fields/event-category';
import { EventCity } from './fields/event-city';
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
        city?: string;
    };
    categories: EventCategoryType[];
    cities: {
        value: string;
        label: string;
    }[];
}
export const EventDetails = ({ event, categories, errors, cities }: Props) => {
    return (
        <FormSection
            icon={<CalendarDays size={20} />}
            title="Event details"
            description="The basics: what it is, when it happens and where."
        >
            <EventName value={event?.name} error={errors.name} />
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
            <FieldGroup className="grid gap-5 sm:grid-cols-2">
                <EventLocation
                    value={event?.location}
                    error={errors.location}
                />
                <EventCity
                    cities={cities}
                    city={event?.city}
                    error={errors.city}
                />
            </FieldGroup>
            <EventDescription
                value={event?.description}
                error={errors.description}
            />
        </FormSection>
    );
};
