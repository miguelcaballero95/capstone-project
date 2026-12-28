import { Button, buttonVariants } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { index } from '@/routes/events';
import type { Category, City } from '@/types/event';
import { Form, Link } from '@inertiajs/react';

type Props = {
    categories: Category[];
    cities: City[];
    selectedCategory: string | null;
    selectedCity: string | null;
    search: string | null;
    isFiltered: boolean;
};

type SelectFilterProps = {
    name: string;
    label: string;
    allLabel: string;
    options: Category[];
    selected: string | null;
};

const controlClass = 'bg-card h-11 w-full md:h-9';

const SelectFilter = ({
    name,
    label,
    allLabel,
    options,
    selected,
}: SelectFilterProps) => {
    // The empty value submits as "no filter".
    const items = [{ value: '', label: allLabel }, ...options];

    return (
        <div className="flex flex-col gap-2">
            <Label htmlFor={name}>{label}</Label>
            <Select name={name} items={items} defaultValue={selected ?? ''}>
                <SelectTrigger
                    id={name}
                    className={`${controlClass} data-[size=default]:h-11 md:data-[size=default]:h-9`}
                >
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    {items.map((item) => (
                        <SelectItem key={item.value} value={item.value}>
                            {item.label}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
        </div>
    );
};

export const EventFilters = ({
    categories,
    cities,
    selectedCategory,
    selectedCity,
    search,
    isFiltered,
}: Props) => {
    return (
        <Form action={index()}>
            {({ processing }) => (
                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_14rem_12rem_auto] lg:items-end">
                    <div className="space-y-2">
                        <Label htmlFor="search">Search</Label>
                        <Input
                            id="search"
                            name="search"
                            type="search"
                            placeholder="Name or description"
                            defaultValue={search ?? ''}
                            className={controlClass}
                        />
                    </div>
                    <SelectFilter
                        name="category"
                        label="Category"
                        allLabel="All categories"
                        options={categories}
                        selected={selectedCategory}
                    />
                    <SelectFilter
                        name="city"
                        label="City"
                        allLabel="All cities"
                        options={cities}
                        selected={selectedCity}
                    />
                    <div className="flex items-end gap-2">
                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="events-search-button"
                            className="h-11 px-4 md:h-9"
                        >
                            Search
                        </Button>
                        {isFiltered && (
                            <Link
                                href={index()}
                                className={buttonVariants({
                                    variant: 'link',
                                    className: 'h-11 md:h-9',
                                })}
                            >
                                Clear filters
                            </Link>
                        )}
                    </div>
                </div>
            )}
        </Form>
    );
};
