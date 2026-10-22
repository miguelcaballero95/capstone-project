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
import { Input } from '@/components/ui/input';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { Form, Head, Link } from '@inertiajs/react';
import { format } from 'date-fns/format';
import {
    CalendarDays,
    ChevronDownIcon,
    Images,
    LayoutGrid,
    Pencil,
    Plus,
    Store,
    Trash2,
} from 'lucide-react';
import { KeyboardEvent, useState } from 'react';

interface Stand {
    id: number;
    label: string;
    size: string;
    description: string;
}

const emptyStand = { label: '', size: '', description: '' };

export default function CreateEventPage() {
    const [date, setDate] = useState<Date>();
    const [stands, setStands] = useState<Stand[]>([]);
    const [draft, setDraft] = useState(emptyStand);
    const [editingId, setEditingId] = useState<number | null>(null);

    const resetDraft = () => {
        setDraft(emptyStand);
        setEditingId(null);
    };

    const saveStand = () => {
        if (!draft.label.trim()) return;

        if (editingId === null) {
            setStands([...stands, { id: Date.now(), ...draft }]);
        } else {
            setStands(
                stands.map((stand) =>
                    stand.id === editingId ? { ...stand, ...draft } : stand,
                ),
            );
        }

        resetDraft();
    };

    const editStand = (stand: Stand) => {
        setDraft({
            label: stand.label,
            size: stand.size,
            description: stand.description,
        });
        setEditingId(stand.id);
    };

    const removeStand = (id: number) => {
        setStands(stands.filter((stand) => stand.id !== id));
        if (editingId === id) resetDraft();
    };

    // Enter in a stand input should add the stand, not submit the event form
    const handleStandKeyDown = (event: KeyboardEvent<HTMLInputElement>) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            saveStand();
        }
    };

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
                                                        className="data-[empty=true]:text-muted-foreground w-full justify-between text-left font-normal"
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

                            <Separator />

                            <FormSection
                                icon={<LayoutGrid size={20} />}
                                title="Stands"
                                description="The spaces vendors can book at your event."
                            >
                                <div className="space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div className="grid gap-4 sm:grid-cols-2">
                                        <Field>
                                            <FieldLabel htmlFor="standLabel">
                                                Stand label
                                            </FieldLabel>
                                            <Input
                                                id="standLabel"
                                                placeholder="A1"
                                                className="bg-white"
                                                value={draft.label}
                                                onChange={(e) =>
                                                    setDraft({
                                                        ...draft,
                                                        label: e.target.value,
                                                    })
                                                }
                                                onKeyDown={handleStandKeyDown}
                                            />
                                        </Field>
                                        <Field>
                                            <FieldLabel htmlFor="standSize">
                                                Stand size
                                            </FieldLabel>
                                            <Input
                                                id="standSize"
                                                placeholder="10 x 10 ft"
                                                className="bg-white"
                                                value={draft.size}
                                                onChange={(e) =>
                                                    setDraft({
                                                        ...draft,
                                                        size: e.target.value,
                                                    })
                                                }
                                                onKeyDown={handleStandKeyDown}
                                            />
                                        </Field>
                                    </div>
                                    <Field>
                                        <FieldLabel htmlFor="standDescription">
                                            Stand description
                                        </FieldLabel>
                                        <Input
                                            id="standDescription"
                                            placeholder="Corner spot near the main entrance, power available"
                                            className="bg-white"
                                            value={draft.description}
                                            onChange={(e) =>
                                                setDraft({
                                                    ...draft,
                                                    description: e.target.value,
                                                })
                                            }
                                            onKeyDown={handleStandKeyDown}
                                        />
                                    </Field>
                                    <div className="flex justify-end gap-2">
                                        {editingId !== null && (
                                            <Button
                                                type="button"
                                                variant="outline"
                                                onClick={resetDraft}
                                            >
                                                Cancel
                                            </Button>
                                        )}
                                        <Button
                                            type="button"
                                            onClick={saveStand}
                                            disabled={!draft.label.trim()}
                                        >
                                            {editingId === null ? (
                                                <>
                                                    <Plus data-icon="inline-start" />
                                                    Add stand
                                                </>
                                            ) : (
                                                'Update stand'
                                            )}
                                        </Button>
                                    </div>
                                </div>

                                {stands.length === 0 ? (
                                    <div className="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-slate-200 px-6 py-10 text-center text-slate-500">
                                        <Store size={24} />
                                        <p className="text-sm font-semibold">
                                            No stands yet
                                        </p>
                                        <p className="text-xs text-slate-400">
                                            Stands you add will appear here.
                                        </p>
                                    </div>
                                ) : (
                                    <div className="overflow-x-auto rounded-xl border border-slate-200">
                                        <table className="w-full text-left text-sm">
                                            <thead className="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                                                <tr>
                                                    <th className="px-4 py-3">
                                                        Label
                                                    </th>
                                                    <th className="px-4 py-3">
                                                        Size
                                                    </th>
                                                    <th className="px-4 py-3">
                                                        Description
                                                    </th>
                                                    <th className="px-4 py-3 text-right">
                                                        <span className="sr-only">
                                                            Actions
                                                        </span>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y divide-slate-200">
                                                {stands.map((stand, index) => (
                                                    <tr
                                                        key={stand.id}
                                                        data-editing={
                                                            stand.id ===
                                                            editingId
                                                        }
                                                        className="data-[editing=true]:bg-blue-50"
                                                    >
                                                        <td className="px-4 py-3 font-semibold whitespace-nowrap">
                                                            {stand.label}
                                                        </td>
                                                        <td className="px-4 py-3 whitespace-nowrap text-slate-600">
                                                            {stand.size || '—'}
                                                        </td>
                                                        <td className="px-4 py-3 text-slate-600">
                                                            {stand.description ||
                                                                '—'}
                                                        </td>
                                                        <td className="px-4 py-3">
                                                            <div className="flex justify-end gap-1">
                                                                <Button
                                                                    type="button"
                                                                    variant="ghost"
                                                                    size="icon-sm"
                                                                    aria-label={`Edit stand ${stand.label}`}
                                                                    onClick={() =>
                                                                        editStand(
                                                                            stand,
                                                                        )
                                                                    }
                                                                >
                                                                    <Pencil />
                                                                </Button>
                                                                <Button
                                                                    type="button"
                                                                    variant="ghost"
                                                                    size="icon-sm"
                                                                    aria-label={`Delete stand ${stand.label}`}
                                                                    className="hover:bg-destructive/10 hover:text-destructive"
                                                                    onClick={() =>
                                                                        removeStand(
                                                                            stand.id,
                                                                        )
                                                                    }
                                                                >
                                                                    <Trash2 />
                                                                </Button>
                                                            </div>
                                                            <input
                                                                type="hidden"
                                                                name={`stands[${index}][label]`}
                                                                value={
                                                                    stand.label
                                                                }
                                                            />
                                                            <input
                                                                type="hidden"
                                                                name={`stands[${index}][size]`}
                                                                value={
                                                                    stand.size
                                                                }
                                                            />
                                                            <input
                                                                type="hidden"
                                                                name={`stands[${index}][description]`}
                                                                value={
                                                                    stand.description
                                                                }
                                                            />
                                                        </td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                )}
                                {errors.stands && (
                                    <FieldDescription className="text-destructive">
                                        {errors.stands}
                                    </FieldDescription>
                                )}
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
