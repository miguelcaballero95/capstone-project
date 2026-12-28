import { ApplicationsTable } from '@/components/dashboard/applications/applications-table';
import { EmptyApplications } from '@/components/dashboard/applications/empty-applications';
import { StatusFilter } from '@/components/shared/status-filter';
import { Pagination } from '@/components/shared/pagination';
import { index } from '@/routes/dashboard/applications';
import type {
    Application,
    DashboardApplicationRow,
    DashboardStandFilter,
} from '@/types/event';
import type { Paginated } from '@/types/pagination';
import { Head, Link } from '@inertiajs/react';

type Props = {
    applications: Paginated<DashboardApplicationRow>;
    status: Application['status'] | null;
    stand: DashboardStandFilter | null;
};

export default function DashboardApplicationIndexPage({
    applications,
    status,
    stand,
}: Props) {
    return (
        <div className="space-y-6">
            <Head title="Applications" />
            <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                Applications
            </h1>
            <StatusFilter
                status={status}
                hrefFor={(value) =>
                    index({ query: { status: value, stand: stand?.id } })
                }
            />
            {stand && (
                <div className="flex flex-wrap items-center gap-x-2 text-sm">
                    <p>
                        Showing applications for {stand.label} at{' '}
                        {stand.event_name}.
                    </p>
                    <Link
                        href={index()}
                        data-test="clear-stand-filter"
                        className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center font-semibold underline underline-offset-4 focus-visible:outline-2 md:min-h-9"
                    >
                        Show all
                    </Link>
                </div>
            )}
            {applications.total > 0 ? (
                <ApplicationsTable applications={applications.data} />
            ) : (
                <EmptyApplications
                    status={status}
                    hasStandFilter={stand !== null}
                />
            )}
            <Pagination paginator={applications} noun="applications" />
        </div>
    );
}
