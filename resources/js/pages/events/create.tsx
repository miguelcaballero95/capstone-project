import { FormField } from "@/components/shared/form-field";
import { Button } from "@/components/ui/button";
import { Calendar } from "@/components/ui/calendar";
import { Field, FieldLabel } from "@/components/ui/field";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { Form } from "@inertiajs/react";
import { format } from "date-fns/format";
import { ChevronDownIcon } from "lucide-react";
import { useState } from "react";

export default function CreateEventPage() {

    const [date, setDate] = useState<Date>()

    return (
        <div>
            <h1>Super amazing creating title</h1>
            <p>Some content for the create event page.</p>
            <Form action="/events" method="post">
                {({ errors, processing, submit }) => (
                    <>
                        <FormField
                            label="Event Name"
                            name="name"
                            type="text"
                            placeholder="Hamilton Summer Festival"
                            errors={errors.name}
                        />
                        <div className="grid grid-cols-2 gap-4">
                            <Field>
                                <FieldLabel htmlFor="date-picker-simple">Date</FieldLabel>
                                <Popover>
                                    <PopoverTrigger render={<Button variant={"outline"} data-empty={!date} className="w-53 justify-between text-left font-normal data-[empty=true]:text-muted-foreground">{date ? format(date, "PPP") : <span>Pick a date</span>}<ChevronDownIcon data-icon="inline-end" /></Button>} />
                                    <PopoverContent className="w-auto p-0" align="start">
                                        <Calendar
                                            mode="single"
                                            selected={date}
                                            onSelect={setDate}
                                            defaultMonth={date}
                                        />
                                    </PopoverContent>
                                </Popover>
                            </Field>
                            <FormField
                                label="Location"
                                name="location"
                                type="text"
                                placeholder="Bayfront Park, Hamilton"
                                errors={errors.location}

                            />
                        </div>
                    </>
                )}
            </Form>
        </div>
    )
}