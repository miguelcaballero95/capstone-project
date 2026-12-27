import { buttonVariants } from '@/components/ui/button';
import { index } from '@/routes/dashboard/applications';
import { edit } from '@/routes/dashboard/events';
import type { DashboardStand } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    eventId: number;
    stands: DashboardStand[];
    isPast: boolean;
};

const chipClass =
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium';

const summary = (stands: DashboardStand[]) => {
    const taken = stands.filter((stand) => stand.is_taken).length;
    const pending = stands.reduce(
        (total, stand) => total + (stand.is_taken ? 0 : stand.pending_count),
        0,
    );
    const noun = pending === 1 ? 'application' : 'applications';

    return `${taken} of ${stands.length} taken, ${pending || 'no'} ${noun} pending`;
};

export const EventStandsTable = ({ eventId, stands, isPast }: Props) => {
    return (
        <section aria-labelledby="stands-title" className="space-y-3">
            <div>
                <h2
                    id="stands-title"
                    className="font-heading text-[1.5625rem] leading-[1.2] font-semibold tracking-[-0.01em]"
                >
                    Stands
                </h2>
                {stands.length > 0 && (
                    <p className="text-muted-foreground mt-1 text-sm tabular-nums">
                        {summary(stands)}
                    </p>
                )}
            </div>

            {stands.length === 0 ? (
                <div className="bg-card rounded-lg border p-6">
                    <p className="font-heading text-xl font-semibold">
                        This event has no stands yet.
                    </p>
                    {!isPast && (
                        <Link
                            href={edit(eventId)}
                            className={buttonVariants({
                                className: 'mt-4 h-11 px-4 md:h-9',
                            })}
                        >
                            Add stands
                        </Link>
                    )}
                </div>
            ) : (
                <div className="bg-card overflow-hidden rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="sr-only md:not-sr-only md:table-header-group">
                            <tr className="text-muted-foreground border-b">
                                <th className="px-5 py-3 font-semibold">
                                    Stand
                                </th>
                                <th className="px-5 py-3 font-semibold">
                                    Size
                                </th>
                                <th className="px-5 py-3 font-semibold">
                                    Status
                                </th>
                                <th className="px-5 py-3 text-right font-semibold">
                                    Pending
                                </th>
                                <th className="px-5 py-3">
                                    <span className="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-border divide-y">
                            {stands.map((stand) => (
                                <tr
                                    key={stand.id}
                                    data-test="stand-row"
                                    className="block px-5 py-4 md:table-row md:h-14 md:px-0 md:py-0"
                                >
                                    <td className="block md:table-cell md:px-5 md:py-3">
                                        <p className="font-heading text-base font-semibold">
                                            {stand.label}
                                        </p>
                                        {stand.description && (
                                            <p className="text-muted-foreground max-w-prose">
                                                {stand.description}
                                            </p>
                                        )}
                                    </td>
                                    <td className="text-muted-foreground block tabular-nums md:table-cell md:px-5 md:py-3">
                                        {stand.size}
                                    </td>
                                    <td className="mt-2 block md:mt-0 md:table-cell md:px-5 md:py-3">
                                        <span
                                            className={`${chipClass} ${stand.is_taken ? 'bg-success-surface text-success' : 'bg-muted text-muted-foreground'}`}
                                        >
                                            <span
                                                className="size-1.5 rounded-full bg-current"
                                                aria-hidden="true"
                                            ></span>
                                            {stand.is_taken ? 'Taken' : 'Open'}
                                        </span>
                                    </td>
                                    <td
                                        className={`mt-2 tabular-nums md:mt-0 md:table-cell md:px-5 md:py-3 md:text-right ${stand.is_taken ? 'hidden' : 'block'}`}
                                    >
                                        {stand.is_taken
                                            ? '–'
                                            : stand.pending_count}
                                        <span className="md:sr-only">
                                            {' '}
                                            pending
                                        </span>
                                    </td>
                                    <td className="block md:table-cell md:px-5 md:py-3 md:text-right">
                                        {!stand.is_taken &&
                                            stand.pending_count > 0 && (
                                                <Link
                                                    href={index({
                                                        query: {
                                                            stand: stand.id,
                                                            status: 'pending',
                                                        },
                                                    })}
                                                    data-test="stand-review-link"
                                                    className={buttonVariants({
                                                        variant: 'outline',
                                                        className:
                                                            'mt-2 h-11 px-4 md:mt-0 md:h-9',
                                                    })}
                                                >
                                                    Review{' '}
                                                    <span className="sr-only">
                                                        applications for stand{' '}
                                                        {stand.label}
                                                    </span>
                                                </Link>
                                            )}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </section>
    );
};
