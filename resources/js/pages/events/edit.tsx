import {
    destroy,
    index,
    update,
} from '@/actions/App/Http/Controllers/EventController';
import { EventDetails } from '@/components/events/form/event-details';
import { EventMedia } from '@/components/events/form/event-media';
import { EventStands } from '@/components/events/form/event-stands';
import { Button, buttonVariants } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import type { EventCategoryType, EventType } from '@/types/event';
import { Form, Head, Link } from '@inertiajs/react';
import { Check, Trash } from 'lucide-react';

type Props = {
    event: EventType;
    categories: EventCategoryType[];
    cities: {
        value: string;
        label: string;
    }[];
    success?: string;
};

export default function EditEventPage({
    event,
    categories,
    cities,
    success,
}: Props) {
    return (
        <>
            <Head title="Edit Event" />
            <div className="mx-auto max-w-4xl space-y-4">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">
                            Edit Event
                        </h1>
                        <p className="text-sm text-slate-500">
                            Share the details vendors and visitors need to know.
                        </p>
                    </div>
                    <Form action={destroy(event.id)} method="delete">
                        <Button type="submit" variant="destructive">
                            <Trash />
                            Delete Event
                        </Button>
                    </Form>
                </div>
                {success && (
                    <div className="flex items-center justify-start gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 p-4">
                        <div className="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100">
                            <Check className="text-emerald-700" size={18} />
                        </div>
                        <p className="text-sm font-bold text-emerald-700">
                            {success}
                        </p>
                    </div>
                )}

                <Form
                    action={update(event.id)}
                    method="patch"
                    className="overflow-hidden rounded-xl bg-white shadow-md"
                    encType="multipart/form-data"
                >
                    {({ errors, processing, submit }) => (
                        <>
                            <EventDetails
                                errors={errors}
                                event={event}
                                categories={categories}
                                cities={cities}
                            />
                            <Separator />
                            <EventMedia errors={errors} event={event} />
                            <Separator />
                            <EventStands
                                errors={errors}
                                initialStands={event.stands}
                            />

                            <div className="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end md:px-8">
                                <Link
                                    href={index()}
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
                                    data-test="edit-event"
                                >
                                    {processing ? 'Saving...' : 'Edit Event'}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
