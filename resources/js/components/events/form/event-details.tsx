import { FormField } from '@/components/shared/form-field';
import { FormSection } from '@/components/shared/form-section';
import { Button } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import { Field, FieldDescription, FieldGroup, FieldLabel } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { Textarea } from '@/components/ui/textarea';
import { format } from 'date-fns';
import { CalendarDays, ChevronDownIcon } from 'lucide-react';
import { useState } from 'react';

interface Props {
    errors: {
        name?: string;
        startDate?: string;
        endDate?: string;
        location?: string;
        description?: string;
    };
}
export const EventDetails = ({ errors }: Props) => {

    const [startDate, setStartDate] = useState<Date>();
    const [endDate, setEndDate] = useState<Date>();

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
            />
            <FieldGroup className="grid gap-5 sm:grid-cols-2">
                <Field>
                    <FieldLabel htmlFor="startDate">Start Date</FieldLabel>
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
                                        {
                                            startDate
                                                ? format(startDate, 'PPP')
                                                : 'Pick a date'
                                        }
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
                    <input
                        type="hidden"
                        name="startDate"
                        value={
                            startDate
                                ? format(startDate, 'yyyy-MM-dd')
                                : ''
                        }
                    />
                    {errors.startDate && (
                        <FieldDescription className="text-destructive">
                            {errors.startDate}
                        </FieldDescription>
                    )}
                </Field>
                <Field className="">
                    <FieldLabel htmlFor="time-picker-optional">Time</FieldLabel>
                    <Input
                        type="time"
                        id="time-picker-optional"
                        step="1"
                        defaultValue="10:30:00"
                        className="appearance-none bg-background [&::-webkit-calendar-picker-indicator]:hidden [&::-webkit-calendar-picker-indicator]:appearance-none"
                    />
                </Field>
            </FieldGroup>
            <FieldGroup className="grid gap-5 sm:grid-cols-2">
                <Field>
                    <FieldLabel htmlFor="endDate">End Date</FieldLabel>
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
                        <PopoverContent className="w-auto p-0" align="start">
                            <Calendar
                                mode="single"
                                selected={endDate}
                                onSelect={setEndDate}
                                defaultMonth={endDate}
                            />
                        </PopoverContent>
                    </Popover>
                    <input
                        type="hidden"
                        name="endDate"
                        value={
                            endDate
                                ? format(endDate, 'yyyy-MM-dd')
                                : ''
                        }
                    />
                    {
                        errors.endDate &&
                        (
                            <FieldDescription className="text-destructive">
                                {errors.endDate}
                            </FieldDescription>
                        )}
                </Field>
                <Field className="">
                    <FieldLabel htmlFor="time-picker-optional">Time</FieldLabel>
                    <Input
                        type="time"
                        id="time-picker-optional"
                        step="1"
                        defaultValue="10:30:00"
                        className="appearance-none bg-background [&::-webkit-calendar-picker-indicator]:hidden [&::-webkit-calendar-picker-indicator]:appearance-none"
                    />
                </Field>
            </FieldGroup>
            <FormField
                label="Location"
                name="location"
                placeholder="Bayfront Park, Hamilton"
                errors={errors.location}
            />
            <Field>
                <FieldLabel htmlFor="description">Description</FieldLabel>
                <Textarea
                    id="description"
                    name="description"
                    placeholder="Tell us about your event..."
                    className="min-h-32"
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
