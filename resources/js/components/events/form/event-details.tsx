import { FormField } from '@/components/shared/form-field';
import { FormSection } from '@/components/shared/form-section';
import {
    Field,
    FieldDescription,
    FieldLabel
} from '@/components/ui/field';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { EventType } from '@/types/event';
import { CalendarDays } from 'lucide-react';
import { EventDates } from './fields/event-dates';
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
    categories: {
        value: string;
        label: string;
    }[];
}
export const EventDetails = ({ event, categories, errors }: Props) => {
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
            <Field>
                <FieldLabel htmlFor="category">
                    Category
                </FieldLabel>
                <Select
                    name="category"
                    items={categories}
                // defaultValue={user.category}
                >
                    <SelectTrigger id="category">
                        <SelectValue placeholder="Select a category" />
                    </SelectTrigger>
                    <SelectContent>
                        {categories.map((category) => (
                            <SelectItem
                                key={category.value}
                                value={category.value}
                            >
                                {category.label}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                {errors.category && (
                    <FieldDescription className="text-destructive">
                        {errors.category}
                    </FieldDescription>
                )}
            </Field>
            <FormField
                label="Location"
                name="location"
                placeholder="Bayfront Park, Hamilton"
                errors={errors.location}
                value={event?.location || ''}
            />
            <Field>
                <FieldLabel htmlFor="description">Description</FieldLabel>
                <Textarea
                    id="description"
                    name="description"
                    placeholder="Tell us about your event..."
                    className="min-h-32"
                    defaultValue={event?.description || ''}
                />
                {errors.description && (
                    <FieldDescription className="text-destructive">
                        {errors.description}
                    </FieldDescription>
                )}
            </Field>
        </FormSection>
    );
};
