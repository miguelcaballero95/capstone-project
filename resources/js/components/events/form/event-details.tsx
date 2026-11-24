import { FormField } from '@/components/shared/form-field';
import { FormSection } from '@/components/shared/form-section';
import { Button } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { EventType } from '@/types/event';
import { format, isValid, parseISO } from 'date-fns';
import { CalendarDays, ChevronDownIcon } from 'lucide-react';
import { useState } from 'react';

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
    const [startDate, setStartDate] = useState<Date | undefined>(() => {
        if (!event?.start_date) return undefined;

        const date = parseISO(event.start_date);
        return isValid(date) ? date : undefined;
    });
    const [endDate, setEndDate] = useState<Date | undefined>(() => {
        if (!event?.end_date) return undefined;

        const date = parseISO(event.end_date);
        return isValid(date) ? date : undefined;
    });
    const dateFlag =
        event?.start_date &&
            event?.end_date &&
            event?.start_date !== event?.end_date
            ? true
            : false;
    const [isDateRange, setIsDateRange] = useState(dateFlag);

    const submittedEndDate = isDateRange ? endDate : startDate;

    return (
        <FormSection
            icon={<CalendarDays size={20} />}
            title="Event details"
            description="The basics: what it is, when it happens and where."
        >
            <FormField
                label="Event name"
                name="name"
                placeholder="Hamilton Summer Festival"
                errors={errors.name}
                value={event?.name || ''}
            />
            <Field orientation="horizontal" className="items-center">
                <Checkbox
                    id="dateRange"
                    checked={isDateRange}
                    onCheckedChange={(checked) =>
                        setIsDateRange(checked === true)
                    }
                />
                <FieldLabel htmlFor="dateRange">
                    Select a range of dates
                </FieldLabel>
            </Field>
            <FieldGroup className="grid gap-5 sm:grid-cols-2">
                <Field>
                    <FieldLabel htmlFor="startDate">
                        {isDateRange ? 'Start date' : 'Date'}
                    </FieldLabel>
                    <Popover>
                        <PopoverTrigger
                            render={
                                <Button
                                    id="startDate"
                                    variant="outline"
                                    data-empty={!startDate}
                                    className="data-[empty=true]:text-muted-foreground w-full min-w-0 justify-between text-left font-normal"
                                >
                                    <span className="min-w-0 truncate">
                                        {startDate
                                            ? format(startDate, 'PPP')
                                            : 'Pick a date'}
                                    </span>
                                    <ChevronDownIcon
                                        className="ml-2 shrink-0"
                                        data-icon="inline-end"
                                    />
                                </Button>
                            }
                        />
                        <PopoverContent className="w-auto p-0" align="start">
                            <Calendar
                                mode="single"
                                selected={startDate}
                                onSelect={setStartDate}
                                defaultMonth={startDate}
                            />
                        </PopoverContent>
                    </Popover>
                    {errors.startDate && (
                        <FieldDescription className="text-destructive">
                            {errors.startDate}
                        </FieldDescription>
                    )}
                </Field>
                {isDateRange && (
                    <Field>
                        <FieldLabel htmlFor="endDate">End date</FieldLabel>
                        <Popover>
                            <PopoverTrigger
                                render={
                                    <Button
                                        id="endDate"
                                        variant="outline"
                                        data-empty={!endDate}
                                        className="data-[empty=true]:text-muted-foreground w-full min-w-0 justify-between text-left font-normal"
                                    >
                                        <span className="min-w-0 truncate">
                                            {endDate
                                                ? format(endDate, 'PPP')
                                                : 'Pick a date'}
                                        </span>
                                        <ChevronDownIcon
                                            className="ml-2 shrink-0"
                                            data-icon="inline-end"
                                        />
                                    </Button>
                                }
                            />
                            <PopoverContent
                                className="w-auto p-0"
                                align="start"
                            >
                                <Calendar
                                    mode="single"
                                    selected={endDate}
                                    onSelect={setEndDate}
                                    defaultMonth={endDate}
                                />
                            </PopoverContent>
                        </Popover>
                        {errors.endDate && (
                            <FieldDescription className="text-destructive">
                                {errors.endDate}
                            </FieldDescription>
                        )}
                    </Field>
                )}
            </FieldGroup>
            <input
                type="hidden"
                name="startDate"
                value={startDate ? format(startDate, 'yyyy-MM-dd') : ''}
            />
            <input
                type="hidden"
                name="endDate"
                value={
                    submittedEndDate
                        ? format(submittedEndDate, 'yyyy-MM-dd')
                        : ''
                }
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
