import { index, store } from '@/actions/App/Http/Controllers/EventController';
import { EventDetails } from '@/components/events/form/event-details';
import { EventMedia } from '@/components/events/form/event-media';
import { EventStands } from '@/components/events/form/event-stands';
import { Button, buttonVariants } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { Form, Head, Link } from '@inertiajs/react';

type Props = {
    categories: {
        value: string;
        label: string;
    }[];
    cities: {
        value: string;
        label: string;
    }[];
};

export default function CreateEventPage({ categories, cities }: Props) {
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
                    action={store()}
                    method="post"
                    className="overflow-hidden rounded-xl bg-white shadow-md"
                    encType="multipart/form-data"
                >
                    {({ errors, processing, submit }) => (
                        <>
                            <EventDetails
                                errors={errors}
                                categories={categories}
                                cities={cities}
                            />
                            <Separator />
                            <EventMedia errors={errors} />
                            <Separator />
                            <EventStands errors={errors} />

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
