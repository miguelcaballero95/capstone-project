import { index, update } from '@/actions/App/Http/Controllers/EventController';
import { EventDetails } from '@/components/events/form/event-details';
import { EventMedia } from '@/components/events/form/event-media';
import { EventStands } from '@/components/events/form/event-stands';
import { Button, buttonVariants } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import type { EventType } from '@/types/event';
import { Form, Head, Link } from '@inertiajs/react';

type Props = {
    event: EventType;
}

export default function EditEventPage({ event }: Props) {

    return (
        <>
            <Head title="Edit Event" />
            <div className="mx-auto max-w-4xl space-y-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        Edit Event
                    </h1>
                    <p className="text-sm text-slate-500">
                        Share the details vendors and visitors need to know.
                    </p>
                </div>

                <Form
                    action={update(event.id)}
                    method="post"
                    className="overflow-hidden rounded-xl bg-white shadow-md"
                    encType="multipart/form-data"
                >
                    {({ errors, processing, submit }) => (
                        <>
                            <EventDetails errors={errors} event={event} />
                            <Separator />
                            <EventMedia errors={errors} event={event} />
                            <Separator />
                            <EventStands errors={errors} initialStands={event.stands} />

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
                                        ? 'Saving...'
                                        : 'Edit Event'}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
