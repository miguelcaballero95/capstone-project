import { ApplicationStatus } from '@/components/applications/application-status';
import { buttonVariants } from '@/components/ui/button';
import { create, show } from '@/routes/applications';
import type { Stand } from '@/types/event';
import { Link } from '@inertiajs/react';
import clsx from 'clsx';

type Props = {
    stands: Stand[];
    canApply: boolean;
};

const StandState = ({
    stand,
    canApply,
}: {
    stand: Stand;
    canApply: boolean;
}) => {
    const isTaken = stand.applications.approved > 0;

    if (stand.application) {
        return (
            <div className="flex flex-wrap items-center justify-between gap-3">
                <p className="flex items-center gap-2 text-sm">
                    Your application
                    <ApplicationStatus
                        applicationStatus={stand.application.status}
                    />
                </p>
                <Link
                    href={show(stand.application.id)}
                    data-test="stand-application-link"
                    className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center text-sm font-semibold underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
                >
                    View application
                </Link>
            </div>
        );
    }

    if (isTaken) {
        return <p className="text-sm font-semibold">Taken</p>;
    }

    if (!canApply) {
        return <p className="text-success text-sm font-semibold">Open</p>;
    }

    return (
        <Link
            href={create({ query: { stand_id: stand.id } })}
            className={buttonVariants({ className: 'h-11 w-full md:h-9' })}
        >
            Apply for this stand
        </Link>
    );
};

export const StandsGrid = ({ stands, canApply }: Props) => {
    return (
        <section aria-labelledby="stands-title" className="space-y-4">
            <h2 id="stands-title" className="text-xl font-semibold">
                Stands
            </h2>
            {stands.length === 0 ? (
                <p className="text-muted-foreground">
                    This event has no stands yet.
                </p>
            ) : (
                <ul className="grid gap-4 sm:grid-cols-2">
                    {stands.map((stand) => (
                        <li
                            key={stand.id}
                            data-test="stand-card"
                            className={clsx(
                                'flex flex-col gap-3 rounded-lg border p-5',
                                stand.applications.approved > 0
                                    ? 'bg-muted'
                                    : 'bg-card',
                            )}
                        >
                            <div className="flex items-start justify-between gap-3">
                                <h3 className="min-w-0 text-xl font-semibold wrap-break-word">
                                    {stand.label}
                                </h3>
                                {stand.size && (
                                    <span className="text-muted-foreground shrink-0 text-sm tabular-nums">
                                        {stand.size}
                                    </span>
                                )}
                            </div>
                            {stand.description && (
                                <p className="text-muted-foreground text-sm">
                                    {stand.description}
                                </p>
                            )}
                            <div className="mt-auto pt-1">
                                <StandState stand={stand} canApply={canApply} />
                            </div>
                        </li>
                    ))}
                </ul>
            )}
        </section>
    );
};
