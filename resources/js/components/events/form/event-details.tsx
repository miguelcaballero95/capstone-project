import { FormField } from "@/components/shared/form-field"
import { FormSection } from "@/components/shared/form-section"
import { Button } from "@/components/ui/button"
import { Calendar } from "@/components/ui/calendar"
import { Field, FieldDescription, FieldLabel } from "@/components/ui/field"
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover"
import { Textarea } from "@/components/ui/textarea"
import { format } from "date-fns"
import { CalendarDays, ChevronDownIcon } from "lucide-react"
import { useState } from "react"
import type { DateRange } from "react-day-picker"

interface Props {
    errors: {
        name?: string;
        date?: string;
        location?: string;
        description?: string;
    }
}
export const EventDetails = ({ errors }: Props) => {

    const [dateRange, setDateRange] = useState<DateRange | undefined>({
        from: new Date(),
        to: new Date(new Date().setDate(new Date().getDate() + 30)),
    });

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
            <div className="grid gap-5 sm:grid-cols-2">
                <Field>
                    <FieldLabel htmlFor="date">
                        Date
                    </FieldLabel>
                    <Popover>
                        <PopoverTrigger
                            render={
                                <Button
                                    id="date"
                                    variant="outline"
                                    data-empty={!dateRange}
                                    className="data-[empty=true]:text-muted-foreground w-full min-w-0 justify-between text-left font-normal"
                                >
                                    <span className="min-w-0 truncate">
                                        {dateRange?.from && dateRange?.to ? (
                                            format(dateRange.from, 'PPP') + ' - ' + format(dateRange.to, 'PPP')
                                        ) : (
                                            'Pick a date'
                                        )}
                                    </span>
                                    <ChevronDownIcon className="ml-2 shrink-0" data-icon="inline-end" />
                                </Button>
                            }
                        />
                        <PopoverContent
                            className="w-auto p-0"
                            align="start"
                        >
                            <Calendar
                                mode="range"
                                selected={dateRange}
                                onSelect={setDateRange}
                                defaultMonth={dateRange?.from}
                                numberOfMonths={2}
                            />
                        </PopoverContent>
                    </Popover>
                    <input
                        type="hidden"
                        name="startDate"
                        value={
                            dateRange?.from
                                ? format(dateRange.from, 'yyyy-MM-dd')
                                : ''
                        }
                    />
                    <input
                        type="hidden"
                        name="endDate"
                        value={
                            dateRange?.to
                                ? format(dateRange.to, 'yyyy-MM-dd')
                                : ''
                        }
                    />
                    {errors.date && (
                        <FieldDescription className="text-destructive">
                            {errors.date}
                        </FieldDescription>
                    )}
                </Field>
                <FormField
                    label="Location"
                    name="location"
                    placeholder="Bayfront Park, Hamilton"
                    errors={errors.location}
                />
            </div>
            <Field>
                <FieldLabel htmlFor="description">
                    Description
                </FieldLabel>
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
    )
}
