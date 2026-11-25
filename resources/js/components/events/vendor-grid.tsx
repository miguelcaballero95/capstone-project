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
import { Search, SlidersHorizontal } from 'lucide-react';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { EventCard } from './event-card';

type Props = {
    events: EventType[];
    categories: EventCategoryType[];
    cities: { value: string; label: string }[];
    selectedCategory?: string;
    selectedCity?: string;
};
export const VendorGrid = ({ events, categories, cities, selectedCategory, selectedCity }: Props) => {
    return (
        <div className="space-y-6">
            <div className="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white/70 p-3 lg:flex-row lg:items-center lg:justify-between">
                <Form method="get" action="/events">
                    {({ processing, submit }) => (
                        <div className="flex flex-col items-end gap-2 sm:flex-row">
                            <Field
                                orientation="vertical"
                                className="items-center gap-2 sm:w-auto"
                            >
                                <FieldLabel
                                    htmlFor="category"
                                    className="shrink-0 text-xs font-medium text-slate-500"
                                >
                                    Category
                                </FieldLabel>
                                <Select name="category" items={categories} defaultValue={selectedCategory}>
                                    <SelectTrigger
                                        id="category"
                                        className="w-full rounded-lg border-slate-200 bg-white sm:w-40"
                                    >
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
                            </Field>
                            <Field
                                orientation="vertical"
                                className="items-center gap-2 sm:w-auto"
                            >
                                <FieldLabel
                                    htmlFor="city"
                                    className="shrink-0 text-xs font-medium text-slate-500"
                                >
                                    Location
                                </FieldLabel>
                                <Select name="city" items={cities} defaultValue={selectedCity}>
                                    <SelectTrigger
                                        id="city"
                                        className="w-full rounded-lg border-slate-200 bg-white sm:w-40"
                                    >
                                        <SelectValue placeholder="Select a city" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {cities.map((city) => (
                                            <SelectItem
                                                key={city.value}
                                                value={city.value}
                                            >
                                                {city.label}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </Field>
                            <Button
                                type="submit"
                                disabled={processing}
                                onClick={submit}
                                className="gap-2 rounded-lg px-3 sm:w-auto"
                            >
                                <SlidersHorizontal
                                    className="size-4"
                                    aria-hidden="true"
                                />
                                Filter
                            </Button>
                        </div>
                    )}
                </Form>

                <Form method="get" action="/events">
                    {({ processing, submit }) => (
                        <div className="flex items-end gap-2 lg:w-80">
                            <Field>
                                <FieldLabel htmlFor="search" sr-only={true} />
                                <Input
                                    id="search"
                                    name="search"
                                    type="text"
                                    placeholder="Search events..."
                                    className="rounded-lg border-slate-200 bg-white"
                                />
                            </Field>
                            <Button
                                type="submit"
                                disabled={processing}
                                onClick={submit}
                                className="gap-2 rounded-lg px-3"
                            >
                                <Search className="size-4" aria-hidden="true" />
                                Search
                            </Button>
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
