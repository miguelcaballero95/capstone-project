import { buttonVariants } from '@/components/ui/button';
import { edit } from '@/routes/dashboard/events';
import { show } from '@/routes/events';
import { OrganizerEventSummary } from '@/types/event';
import { Link } from '@inertiajs/react';
import { Pencil } from 'lucide-react';

type Props = {
    events: OrganizerEventSummary[];
    pastEvents?: boolean;
};

const chipClass =
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium';

const Dot = () => (
    <span
        className="size-1.5 rounded-full bg-current"
        aria-hidden="true"
    ></span>
);

export const EventsTable = ({ events, pastEvents = false }: Props) => {
    return (
        <div className="bg-card overflow-hidden rounded-lg border">
            <table className="w-full text-left text-sm">
                <thead className="sr-only md:not-sr-only md:table-header-group">
                    <tr className="text-muted-foreground border-b">
                        <th className="px-5 py-3 font-semibold">Event</th>
                        <th className="px-5 py-3 font-semibold">Dates</th>
                        <th className="px-5 py-3 font-semibold">City</th>
                        <th className="px-5 py-3 text-right font-semibold">
                            Stands taken
                        </th>
                        {!pastEvents && (
                            <>
                                <th className="px-5 py-3 font-semibold">
                                    Setup
                                </th>
                                <th className="px-5 py-3">
                                    <span className="sr-only">Actions</span>
                                </th>
                            </>
                        )}
                    </tr>
                </thead>
                <tbody className="divide-border divide-y">
                    {events.map((event) => (
                        <tr
                            key={event.id}
                            data-test="event-row"
                            className="hover:bg-muted relative block px-5 py-4 transition-colors md:table-row md:px-0 md:py-0"
                        >
                            <td className="block md:table-cell md:px-5 md:py-3">
                                <Link
                                    href={show(event.id)}
                                    data-test="event-link"
                                    className="font-heading focus-visible:outline-ring text-base font-semibold after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-offset-2"
                                >
                                    {event.name}
                                </Link>
                                <p className="text-muted-foreground">
                                    {event.category}
                                </p>
                            </td>
                            <td className="mt-2 block tabular-nums md:mt-0 md:table-cell md:px-5 md:py-3">
                                {event.dates}
                            </td>
                            <td className="text-muted-foreground md:text-foreground block md:table-cell md:px-5 md:py-3">
                                {event.city}
                            </td>
                            <td className="mt-2 block tabular-nums md:mt-0 md:table-cell md:px-5 md:py-3 md:text-right">
                                {event.taken_stands_count} of{' '}
                                {event.stands_count}
                                <span className="md:sr-only">
                                    {' '}
                                    stands taken
                                </span>
                            </td>
                            {!pastEvents && (
                                <>
                                    <td className="mt-2 block md:mt-0 md:table-cell md:px-5 md:py-3">
                                        {event.is_complete ? (
                                            <span
                                                className={`${chipClass} bg-success-surface text-success`}
                                            >
                                                <Dot />
                                                All details added
                                            </span>
                                        ) : (
                                            <span
                                                className={`${chipClass} bg-warning-surface text-warning`}
                                            >
                                                <Dot />
                                                Details missing
                                            </span>
                                        )}
                                    </td>
                                    <td className="mt-2 block md:mt-0 md:table-cell md:px-5 md:py-3 md:text-right">
                                        <Link
                                            href={edit(event.id)}
                                            data-test="event-edit-link"
                                            className={`${buttonVariants({ variant: 'ghost' })} relative z-10 h-9`}
                                        >
                                            <Pencil aria-hidden="true" />
                                            Edit
                                            <span className="sr-only">
                                                {event.name}
                                            </span>
                                        </Link>
                                    </td>
                                </>
                            )}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
};
