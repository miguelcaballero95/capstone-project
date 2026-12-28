import { ApplicationHeader } from '@/components/applications/application-header';
import { MessageField } from '@/components/applications/message-field';
import { StandSummary } from '@/components/applications/stand-summary';
import { Button } from '@/components/ui/button';
import { store } from '@/routes/applications';
import { show } from '@/routes/events';
import type { EventDetails, Stand } from '@/types/event';
import { Form, Head } from '@inertiajs/react';

type Props = {
    stand: Stand;
    event: EventDetails;
};

export default function CreateApplicationPage({ stand, event }: Props) {
    const title = `Apply for stand ${stand.label}`;

    return (
        <>
            <Head title={title} />
            <ApplicationHeader
                title={title}
                backHref={show(event.id)}
                backLabel="Back to event"
            />
            <StandSummary event={event} stand={stand} />
            <Form action={store()} className="space-y-4">
                {({ errors, processing }) => (
                    <>
                        <input type="hidden" name="stand_id" value={stand.id} />
                        <MessageField error={errors.message} />
                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="submit-application-button"
                            className="h-11 px-4 md:h-9"
                        >
                            Send application
                        </Button>
                    </>
                )}
            </Form>
        </>
    );
}
