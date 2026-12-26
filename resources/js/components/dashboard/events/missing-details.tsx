import { edit } from '@/routes/dashboard/events';
import type { DashboardEvent } from '@/types/event';
import { Link } from '@inertiajs/react';
import { TriangleAlert } from 'lucide-react';

type Props = {
    event: DashboardEvent;
};

export const MissingDetails = ({ event }: Props) => {
    const missing = [
        !event.description && 'Description',
        !event.image_path && 'Featured image',
        !event.location && 'Location',
        !event.map_path && 'Venue map image',
        event.stands.length === 0 && 'Stands',
    ].filter((label) => label !== false);

    if (missing.length === 0) {
        return null;
    }

    return (
        <section
            aria-labelledby="missing-details-title"
            className="bg-warning-surface rounded-lg border p-5"
        >
            <h2
                id="missing-details-title"
                className="font-heading flex items-center gap-2 text-xl font-semibold"
            >
                <TriangleAlert
                    className="text-warning size-5 shrink-0"
                    strokeWidth={1.5}
                    aria-hidden="true"
                />
                Finish setting up your event
            </h2>
            <ul className="mt-2 text-sm">
                {missing.map((label) => (
                    <li
                        key={label}
                        className="flex flex-wrap items-center justify-between gap-x-4"
                    >
                        <span>{label} is missing</span>
                        <Link
                            href={edit(event.id)}
                            className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center font-semibold underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
                        >
                            Edit event
                            <span className="sr-only">
                                , add {label.toLowerCase()}
                            </span>
                        </Link>
                    </li>
                ))}
            </ul>
        </section>
    );
};
