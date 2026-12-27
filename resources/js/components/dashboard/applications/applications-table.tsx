import { ApplicationStatus } from '@/components/applications/application-status';
import { show } from '@/routes/dashboard/applications';
import type { DashboardApplicationRow } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    applications: DashboardApplicationRow[];
};

export const ApplicationsTable = ({ applications }: Props) => {
    return (
        <div className="bg-card overflow-hidden rounded-lg border">
            <table className="w-full text-left text-sm">
                <thead className="sr-only md:not-sr-only md:table-header-group">
                    <tr className="text-muted-foreground border-b">
                        <th className="px-5 py-3 font-semibold">Vendor</th>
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
                            className="hover:bg-muted relative block px-5 py-4 transition-colors md:table-row md:h-14 md:px-0 md:py-0"
                        >
                            <td className="block md:table-cell md:px-5 md:py-3">
                                <Link
                                    href={show(application.id)}
                                    data-test="application-link"
                                    className="font-heading focus-visible:outline-ring text-base font-semibold wrap-break-word after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-offset-2"
                                >
                                    {application.vendor_name}
                                </Link>
                            </td>
                            <td className="block md:table-cell md:px-5 md:py-3">
                                {application.event_name}
                            </td>
                            <td className="text-muted-foreground md:text-foreground block md:table-cell md:px-5 md:py-3">
                                {application.stand_label}
                            </td>
                            <td className="text-muted-foreground md:text-foreground block tabular-nums md:table-cell md:px-5 md:py-3 md:whitespace-nowrap">
                                <span className="md:sr-only">Submitted </span>
                                {application.submitted_at}
                            </td>
                            <td className="mt-2 block md:mt-0 md:table-cell md:px-5 md:py-3">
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
