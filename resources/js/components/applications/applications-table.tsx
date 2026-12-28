import { ApplicationStatus } from '@/components/applications/application-status';
import { show } from '@/routes/applications';
import type { VendorApplicationRow } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    applications: VendorApplicationRow[];
};

const cellClass = 'block md:table-cell md:px-5 md:py-3';

export const ApplicationsTable = ({ applications }: Props) => {
    return (
        <div className="bg-card overflow-hidden rounded-lg border">
            <table className="w-full text-left text-sm">
                <thead className="sr-only md:not-sr-only md:table-header-group">
                    <tr className="text-muted-foreground border-b">
                        <th className="px-5 py-3 font-semibold">Event</th>
                        <th className="px-5 py-3 font-semibold">Stand</th>
                        <th className="px-5 py-3 font-semibold">Submitted</th>
                        <th className="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody className="divide-border divide-y">
                    {applications.map((application) => (
                        <tr
                            key={application.id}
                            data-test="application-row"
                            className="hover:bg-muted relative block px-5 py-4 transition-colors md:table-row md:px-0 md:py-0"
                        >
                            <td className={cellClass}>
                                <Link
                                    href={show(application.id)}
                                    data-test="application-link"
                                    className="font-heading focus-visible:outline-ring text-base font-semibold wrap-break-word after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-offset-2"
                                >
                                    {application.event_name}
                                </Link>
                                <p className="text-muted-foreground tabular-nums">
                                    {application.event_dates},{' '}
                                    {application.city}
                                </p>
                            </td>
                            <td className={cellClass}>
                                {application.stand_label}
                            </td>
                            <td
                                className={`${cellClass} text-muted-foreground md:text-foreground tabular-nums md:whitespace-nowrap`}
                            >
                                <span className="md:sr-only">Submitted </span>
                                {application.submitted_at}
                            </td>
                            <td className={`${cellClass} mt-2 md:mt-0`}>
                                <ApplicationStatus
                                    applicationStatus={application.status}
                                />
                            </td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
};
