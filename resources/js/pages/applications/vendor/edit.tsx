import { ApplicationHeader } from '@/components/applications/application-header';
import { MessageField } from '@/components/applications/message-field';
import { StandSummary } from '@/components/applications/stand-summary';
import { Button, buttonVariants } from '@/components/ui/button';
import { show, update } from '@/routes/applications';
import type { Application, EventDetails, Stand } from '@/types/event';
import { Form, Head, Link } from '@inertiajs/react';

type Props = {
    stand: Stand;
    event: EventDetails;
    application: Application;
};

export default function EditApplicationPage({
    stand,
    event,
    application,
}: Props) {
    return (
        <>
            <Head title="Edit application" />
            <ApplicationHeader
                title="Edit application"
                backHref={show(application.id)}
                backLabel="Back to application"
            />
            <StandSummary event={event} stand={stand} />
            <Form {...update.form(application.id)} className="space-y-4">
                {({ errors, processing }) => (
                    <>
                        <MessageField
                            defaultValue={application.message}
                            error={errors.message}
                        />
                        <div className="flex flex-wrap gap-3">
                            <Button
                                type="submit"
                                disabled={processing}
                                data-test="update-application-button"
                                className="h-11 px-4 md:h-9"
                            >
                                Save changes
                            </Button>
                            <Link
                                href={show(application.id)}
                                className={buttonVariants({
                                    variant: 'outline',
                                    className: 'h-11 px-4 md:h-9',
                                })}
                            >
                                Cancel
                            </Link>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}
