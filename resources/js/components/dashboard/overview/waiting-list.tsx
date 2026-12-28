import { index, show } from '@/routes/dashboard/applications';
import type { DashboardWaitingApplication } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    applications: DashboardWaitingApplication[];
};

export const WaitingList = ({ applications }: Props) => {
    return (
        <section aria-labelledby="waiting-title" className="space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <h2
                    id="waiting-title"
                    className="font-heading text-[1.5625rem] leading-[1.2] font-semibold tracking-[-0.01em]"
                >
                    Waiting for your decision
                </h2>
                <Link
                    href={index({ query: { status: 'pending' } })}
                    className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center text-sm font-semibold underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
                >
                    All applications
                </Link>
            </div>
            <ul className="divide-border bg-card divide-y overflow-hidden rounded-lg border text-sm">
                {applications.map((application) => (
                    <li
                        key={application.id}
                        data-test="waiting-row"
                        className="hover:bg-muted relative grid min-h-14 items-center gap-1 px-5 py-3 transition-colors md:grid-cols-[minmax(0,18rem)_minmax(0,1fr)_auto] md:gap-6"
                    >
                        <Link
                            href={show(application.id)}
                            data-test="waiting-link"
                            className="font-heading focus-visible:outline-ring text-base font-semibold wrap-break-word after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-offset-2"
                        >
                            {application.vendor_name}
                        </Link>
                        <p>
                            {application.stand_label}, {application.event_name}
                        </p>
                        <p className="text-muted-foreground tabular-nums">
                            <span className="sr-only">Submitted </span>
                            {application.submitted_at}
                        </p>
                    </li>
                ))}
            </ul>
        </section>
    );
};
