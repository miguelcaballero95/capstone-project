import { ApplicationStatus } from '@/components/applications/application-status';
import { ApplicationDecision } from '@/components/dashboard/applications/application-decision';
import { ApplicationPanel } from '@/components/dashboard/applications/application-panel';
import { SuccessAlert } from '@/components/shared/alerts/success';
import { index } from '@/routes/dashboard/applications';
import type { DashboardApplication } from '@/types/event';
import { Head, Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

type Props = {
    application: DashboardApplication;
};

export default function DashboardApplicationShowPage({ application }: Props) {
    const vendorName =
        application.vendor.business_name || application.vendor.email;

    return (
        <div className="mx-auto grid max-w-300 gap-8 xl:grid-cols-[minmax(0,1fr)_320px] xl:items-start">
            <Head title={vendorName} />
            <div className="space-y-8">
                <header>
                    <Link
                        href={index()}
                        className="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-primary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring md:min-h-9"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        Applications
                    </Link>
                    <div className="flex flex-wrap items-center gap-x-4 gap-y-2">
                        <h1 className="text-3xl leading-tight font-bold wrap-break-word md:text-[2.5rem]">
                            {vendorName}
                        </h1>
                        <ApplicationStatus
                            applicationStatus={application.status}
                        />
                    </div>
                    <p className="mt-1 text-sm text-muted-foreground tabular-nums">
                        Applied for {application.stand.label} on{' '}
                        {application.submitted_at}
                    </p>
                </header>
                <SuccessAlert />
                <section className="space-y-3">
                    <h2 className="font-heading text-xl font-semibold">
                        Message
                    </h2>
                    <p className="max-w-prose text-lg leading-relaxed wrap-break-word whitespace-pre-line">
                        {application.message}
                    </p>
                </section>
                {application.status === 'pending' && (
                    <ApplicationDecision
                        key={application.id}
                        application={application}
                        vendorName={vendorName}
                    />
                )}
            </div>
            <ApplicationPanel application={application} />
        </div>
    );
}
