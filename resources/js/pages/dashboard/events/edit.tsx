import {
    index,
    update,
} from '@/actions/App/Http/Controllers/Dashboard/DashboardEventController';
import { deleteMethod } from '@/actions/App/Http/Controllers/EventController';
import { EventDetails } from '@/components/events/form/event-details';
import { EventMedia } from '@/components/events/form/event-media';
import { EventStands } from '@/components/events/form/event-stands';
import { SuccessAlert } from '@/components/shared/alerts/success';
import { Button, buttonVariants } from '@/components/ui/button';
import type { CityType, EventCategoryType, EventType } from '@/types/event';
import { Form, Head, Link } from '@inertiajs/react';
import { Trash } from 'lucide-react';

type Props = {
    event: EventType;
    categories: EventCategoryType[];
    cities: CityType[];
};

export default function DashboardEventEditPage({
    event,
    categories,
    cities,
}: Props) {
    return (
        <div className="mx-auto max-w-300 space-y-8">
            <Head title="Edit event" />
            <div className="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                        Edit event
                    </h1>
                    <p className="text-muted-foreground mt-2 text-sm">
                        Share the details vendors need to know.
                    </p>
                </div>
                <Link
                    href={deleteMethod(event.id)}
                    className={buttonVariants({
                        variant: 'destructive',
                        className: 'h-11 px-4 md:h-9',
                    })}
                >
                    <Trash aria-hidden="true" />
                    Delete event
                </Link>
            </div>
            <SuccessAlert />

            <Form
                {...update.form(event.id)}
                className="space-y-6"
                encType="multipart/form-data"
            >
                {({ errors, processing }) => (
                    <>
                        <EventDetails
                            errors={errors}
                            event={event}
                            categories={categories}
                            cities={cities}
                        />
                        <EventMedia errors={errors} event={event} />
                        <EventStands
                            errors={errors}
                            initialStands={event.stands}
                        />

                        <div className="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <Link
                                href={index()}
                                className={buttonVariants({
                                    variant: 'outline',
                                    className: 'h-11 px-4',
                                })}
                            >
                                Cancel
                            </Link>
                            <Button
                                type="submit"
                                disabled={processing}
                                className="h-11 px-4"
                                data-test="edit-event"
                            >
                                {processing ? 'Saving...' : 'Save changes'}
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </div>
    );
}
