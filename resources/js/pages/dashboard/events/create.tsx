import {
    index,
    store,
} from '@/actions/App/Http/Controllers/Dashboard/DashboardEventController';
import { EventDetails } from '@/components/events/form/event-details';
import { EventMedia } from '@/components/events/form/event-media';
import { EventStands } from '@/components/events/form/event-stands';
import { Button, buttonVariants } from '@/components/ui/button';
import type { CityType, EventCategoryType } from '@/types/event';
import { Form, Head, Link } from '@inertiajs/react';

type Props = {
    categories: EventCategoryType[];
    cities: CityType[];
};

export default function DashboardEventCreatePage({
    categories,
    cities,
}: Props) {
    return (
        <div className="mx-auto max-w-300 space-y-8">
            <Head title="Create event" />
            <div>
                <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                    Create event
                </h1>
                <p className="mt-2 text-sm text-muted-foreground">
                    Share the details vendors need to know.
                </p>
            </div>

            <Form
                {...store.form()}
                className="space-y-6"
                encType="multipart/form-data"
            >
                {({ errors, processing }) => (
                    <>
                        <EventDetails
                            errors={errors}
                            categories={categories}
                            cities={cities}
                        />
                        <EventMedia errors={errors} />
                        <EventStands errors={errors} />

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
                            >
                                {processing ? 'Creating...' : 'Create event'}
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </div>
    );
}
