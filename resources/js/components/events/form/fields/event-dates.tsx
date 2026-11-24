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
import { format, isValid, parseISO } from 'date-fns';
import { ChevronDownIcon } from 'lucide-react';
import { useState } from 'react';

type Props = {
    initialStartDate?: string;
    initialEndDate?: string;
    errors: {
        startDate?: string;
        endDate?: string;
    };
};

export const EventDates = ({
    initialStartDate,
    initialEndDate,
    errors,
}: Props) => {
    // Initialize start date state using the initial values.
    const [startDate, setStartDate] = useState<Date | undefined>(() => {
        if (!initialStartDate) return undefined;

        const date = parseISO(initialStartDate);
        return isValid(date) ? date : undefined;
    });

    // Initialize end date state using the initial values.
    const [endDate, setEndDate] = useState<Date | undefined>(() => {
        if (!initialEndDate) return undefined;

        const date = parseISO(initialEndDate);
        return isValid(date) ? date : undefined;
    });

    // Initial flag to determine if the event has a date range.
    const dateFlag =
        initialStartDate &&
        initialEndDate &&
        initialStartDate !== initialEndDate
            ? true
            : false;

    const [isDateRange, setIsDateRange] = useState(dateFlag);

    // Determine which end date to submit based on whether a date range is selected.
    const submittedEndDate = isDateRange ? endDate : startDate;

    return (
        <>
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
        </>
    );
};
