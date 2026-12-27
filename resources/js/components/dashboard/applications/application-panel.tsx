import { show } from '@/routes/dashboard/events';
import type { DashboardApplication } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    application: DashboardApplication;
};

const headingClass = 'font-heading text-xl font-semibold';

const linkClass =
    'text-primary focus-visible:outline-ring inline-flex min-h-11 items-center underline underline-offset-4 focus-visible:outline-2 md:min-h-9';

export const ApplicationPanel = ({ application }: Props) => {
    const { vendor, stand, event } = application;

    return (
        <aside className="divide-border divide-y text-sm">
            <section className="pb-5">
                <h2 className={headingClass}>Contact</h2>
                {vendor.business_name && (
                    <p className="mt-1 font-semibold wrap-break-word">
                        {vendor.business_name}
                    </p>
                )}
                <a
                    href={`mailto:${vendor.email}`}
                    className={`${linkClass} break-all`}
                >
                    {vendor.email}
                </a>
            </section>

            <section className="space-y-1 py-5">
                <h2 className={headingClass}>Stand</h2>
                <p className="flex flex-wrap justify-between gap-x-4">
                    <span className="font-semibold">{stand.label}</span>
                    {stand.size && (
                        <span className="text-muted-foreground tabular-nums">
                            {stand.size}
                        </span>
                    )}
                </p>
                {stand.description && (
                    <p className="text-muted-foreground">{stand.description}</p>
                )}
            </section>

            <section className="pt-5">
                <h2 className={headingClass}>Event</h2>
                <Link
                    href={show(event.id)}
                    className={`${linkClass} font-semibold`}
                >
                    {event.name}
                </Link>
                <p className="tabular-nums">{event.dates}</p>
                {event.location && <p>{event.location}</p>}
                <p>{event.city}</p>
            </section>
        </aside>
    );
};
