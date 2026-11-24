import { Field, FieldLabel } from '@/components/ui/field';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { EventCategoryType, EventType } from '@/types/event';
import { Form } from '@inertiajs/react';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { EventCard } from './event-card';

type Props = {
    events: EventType[];
    categories: EventCategoryType[];
};
export const VendorGrid = ({ events, categories }: Props) => {
    return (
        <div>
            <div>
                <Form method="get" action="/events">
                    {({ processing, submit }) => (
                        <div className="flex justify-start">
                            <Field orientation="horizontal">
                                <FieldLabel htmlFor="category">Category</FieldLabel>
                                <Select name="category" items={categories}>
                                    <SelectTrigger id="category">
                                        <SelectValue placeholder="Select a category" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {categories.map((category) => (
                                            <SelectItem key={category.value} value={category.value}>
                                                {category.label}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </Field>
                            <Field orientation="horizontal">
                                <FieldLabel htmlFor="location">Location</FieldLabel>
                                <Select name="location" items={categories}>
                                    <SelectTrigger id="location">
                                        <SelectValue placeholder="Select a location" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {categories.map((category) => (
                                            <SelectItem key={category.value} value={category.value}>
                                                {category.label}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </Field>
                            <Button type="submit">Filter</Button>
                        </div>
                    )}
                </Form>
                <Form method="get" action="/events">
                    {({ processing, submit }) => (
                        <div className="flex justify-start">
                            <Field orientation="horizontal">
                                <FieldLabel htmlFor="search" sr-only={true} />
                                <Input
                                    id="search"
                                    name="search"
                                    type="text"
                                    placeholder="Search events..."
                                />
                            </Field>
                            <Button type="submit">Search</Button>
                        </div>
                    )}
                </Form>
            </div>
            <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {events.map((event) => (
                    <EventCard key={event.id} event={event} />
                ))}
            </div>
        </div>
    );
};
