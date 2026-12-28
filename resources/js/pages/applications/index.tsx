import { ApplicationsTable } from '@/components/applications/applications-table';
import { EmptyApplications } from '@/components/applications/empty-applications';
import { SuccessAlert } from '@/components/shared/alerts/success';
import { Pagination } from '@/components/shared/pagination';
import { StatusFilter } from '@/components/shared/status-filter';
import { index } from '@/routes/applications';
import type { Application, VendorApplicationRow } from '@/types/event';
import type { Paginated } from '@/types/pagination';
import { Head } from '@inertiajs/react';

type Props = {
    applications: Paginated<VendorApplicationRow>;
    status: Application['status'] | null;
};

export default function ApplicationIndexPage({ applications, status }: Props) {
    return (
        <div className="space-y-6">
            <Head title="My applications" />
            <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                My applications
            </h1>
            <SuccessAlert />
            <StatusFilter
                status={status}
                hrefFor={(value) => index({ query: { status: value } })}
            />
            {applications.total > 0 ? (
                <ApplicationsTable applications={applications.data} />
            ) : (
                <EmptyApplications status={status} />
            )}
            <Pagination paginator={applications} noun="applications" />
        </div>
    );
}
