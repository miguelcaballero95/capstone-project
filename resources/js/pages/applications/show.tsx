import { ApplicationHeader } from '@/components/applications/application-header';
import { ApplicationStatus } from '@/components/applications/application-status';
import { ApplicationVendorActions } from '@/components/applications/application-vendor-actions';
import { StandSummary } from '@/components/applications/stand-summary';
import { SuccessAlert } from '@/components/shared/alerts/success';
import { index } from '@/routes/applications';
import type { Application, EventDetails, Stand } from '@/types/event';
import { Head } from '@inertiajs/react';

type Props = {
    application: Application;
    event: EventDetails;
    stand: Stand;
};

const outcomes: Record<Application['status'], string> = {
    pending:
        'The organizer has not decided yet. You can edit or delete your application until they do.',
    approved: 'The organizer approved your application. This stand is yours.',
    rejected: 'The organizer rejected this application.',
};

export default function ShowApplicationPage({
    application,
    event,
    stand,
}: Props) {
    return (
        <>
            <Head title="Application details" />
            <ApplicationHeader
                title="Application details"
                backHref={index()}
                backLabel="My applications"
            />
            <SuccessAlert />

            <section className="space-y-2">
                <ApplicationStatus applicationStatus={application.status} />
                <p className="max-w-prose text-lg">
                    {outcomes[application.status]}
                </p>
                <p className="text-muted-foreground text-sm tabular-nums">
                    Submitted {application.submitted_at}
                </p>
            </section>

            <StandSummary event={event} stand={stand} />

            <section className="space-y-2">
                <h2 className="text-xl font-semibold">Message of interest</h2>
                <p className="max-w-prose wrap-break-word whitespace-pre-line">
                    {application.message}
                </p>
            </section>

            {application.status === 'pending' && (
                <ApplicationVendorActions
                    key={application.id}
                    applicationId={application.id}
                />
            )}
        </>
    );
}
