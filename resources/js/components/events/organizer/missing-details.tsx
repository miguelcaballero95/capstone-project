import type { EventDetails } from '@/types/event';
import { TriangleAlert } from 'lucide-react';

type Props = {
    event: EventDetails;
};

export const MissingDetails = ({ event }: Props) => {
    const missing = [
        !event.name && 'Name',
        !event.dates && 'Dates',
        !event.city && 'City',
        !event.category && 'Category',
        !event.description && 'Description',
        !event.image_path && 'Featured image',
        !event.location && 'Location',
        !event.map_path && 'Venue map image',
        !event.stands?.length && 'Stands',
    ].filter((label) => label !== false);

    if (missing.length === 0) return null;

    return (
        <section
            aria-labelledby="missing-details-title"
            className="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm"
        >
            <div className="flex items-center gap-3">
                <div className="flex size-7 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <TriangleAlert className="size-4" aria-hidden="true" />
                </div>
                <h2
                    id="missing-details-title"
                    className="font-extrabold tracking-tight text-slate-950"
                >
                    Finish setting up your event
                </h2>
            </div>
            <ul className="mt-3 list-disc pl-5 text-sm text-slate-700 marker:text-amber-500">
                {missing.map((label) => (
                    <li key={label}>
                        <span className="font-semibold text-slate-950">
                            {label}
                        </span>{' '}
                        is missing
                    </li>
                ))}
            </ul>
        </section>
    );
};
