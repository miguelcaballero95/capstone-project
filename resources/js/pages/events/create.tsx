import { FormSection } from '@/components/profile/form-section';
import { FormField } from '@/components/shared/form-field';
import { ImageUpload } from '@/components/shared/image-upload';
import { Button, buttonVariants } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import { Field, FieldDescription, FieldLabel } from '@/components/ui/field';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { Form, Head, Link } from '@inertiajs/react';
import { format } from 'date-fns/format';
import { CalendarDays, ChevronDownIcon, Images } from 'lucide-react';
import { useState } from 'react';

export default function CreateEventPage() {
    const [date, setDate] = useState<Date>();

    return (
        <>
            <Head title="Create Event" />
            <div className="mx-auto max-w-4xl space-y-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        Create Event
                    </h1>
                    <p className="text-sm text-slate-500">
                        Share the details vendors and visitors need to know.
                    </p>
                </div>

                <Form
                    action="/events"
                    method="post"
                    className="overflow-hidden rounded-xl bg-white shadow-md"
                >
                    {({ errors, processing, submit }) => (
                        <>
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
                                                        data-empty={!date}
                                                        className="w-full justify-between text-left font-normal data-[empty=true]:text-muted-foreground"
                                                    >
                                                        {date ? (
                                                            format(date, 'PPP')
                                                        ) : (
                                                            <span>
                                                                Pick a date
                                                            </span>
                                                        )}
                                                        <ChevronDownIcon data-icon="inline-end" />
                                                    </Button>
                                                }
                                            />
                                            <PopoverContent
                                                className="w-auto p-0"
                                                align="start"
                                            >
                                                <Calendar
                                                    mode="single"
                                                    selected={date}
                                                    onSelect={setDate}
                                                    defaultMonth={date}
                                                />
                                            </PopoverContent>
                                        </Popover>
                                        <input
                                            type="hidden"
                                            name="date"
                                            value={
                                                date
                                                    ? format(date, 'yyyy-MM-dd')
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

                            <Separator />

                            <FormSection
                                icon={<Images size={20} />}
                                title="Images"
                                description="A cover image for your listing and a map of the venue layout."
                            >
                                <div className="grid gap-5 sm:grid-cols-2">
                                    <ImageUpload
                                        label="Featured event image"
                                        name="featuredImage"
                                        hint="Shown on the event card."
                                        errors={errors.featuredImage}
                                    />
                                    <ImageUpload
                                        label="Event map image"
                                        name="mapImage"
                                        hint="Helps vendors find their stall."
                                        errors={errors.mapImage}
                                    />
                                </div>
                            </FormSection>

                            <div className="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end md:px-8">
                                <Link
                                    href="/events"
                                    className={buttonVariants({
                                        variant: 'outline',
                                    })}
                                >
                                    Cancel
                                </Link>
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    onClick={submit}
                                >
                                    {processing
                                        ? 'Creating...'
                                        : 'Create Event'}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
