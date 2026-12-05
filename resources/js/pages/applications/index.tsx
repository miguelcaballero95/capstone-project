import { show } from '@/actions/App/Http/Controllers/ApplicationController';
import { index } from '@/actions/App/Http/Controllers/EventController';
import { buttonVariants } from '@/components/ui/button';
import { formatDate } from '@/lib/utils';
import { ApplicationType } from '@/types/event';
import { Link } from '@inertiajs/react';
import { ArrowRightIcon, EyeIcon, FileTextIcon } from 'lucide-react';

type Props = {
    applications: ApplicationType[];
};

const statusStyles: Record<
    ApplicationType['status'],
    { label: string; badge: string; dot: string }
> = {
    pending: {
        label: 'Pending',
        badge: 'bg-amber-50 text-amber-800 ring-amber-600/20',
        dot: 'bg-amber-500',
    },
    approved: {
        label: 'Approved',
        badge: 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
        dot: 'bg-emerald-500',
    },
    rejected: {
        label: 'Rejected',
        badge: 'bg-red-50 text-red-800 ring-red-600/20',
        dot: 'bg-red-500',
    },
};

export default function IndexApplicationPage({ applications }: Props) {
    return (
        <div className="space-y-8">
            <header>
                <h1 className="text-2xl font-bold tracking-tight">
                    My applications
                </h1>
                <p className="mt-2 max-w-xl text-sm text-slate-600">
                    Track the stands you've applied for and see whether the
                    organizer has replied.
                </p>
            </header>

            {applications.length === 0 ? (
                <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="flex min-h-96 flex-col items-center justify-center px-6 py-12 text-center">
                        <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-8 ring-blue-50/50">
                            <FileTextIcon
                                className="size-7"
                                aria-hidden="true"
                            />
                        </div>
                        <h2 className="mt-6 text-2xl font-extrabold tracking-tight text-slate-950">
                            You haven't applied to any events yet
                        </h2>
                        <p className="mt-3 max-w-md text-sm leading-6 text-slate-600 md:text-base">
                            Pick an event, choose a stand, and send your
                            application. It will show up here once it's
                            submitted.
                        </p>
                        <Link
                            href={index()}
                            className="bg-primary text-primary-foreground mt-7 inline-flex items-center justify-center gap-2.5 rounded-xl px-5 py-3 text-sm font-bold shadow-lg transition hover:-translate-y-0.5"
                        >
                            Browse events
                            <ArrowRightIcon
                                className="size-4"
                                aria-hidden="true"
                            />
                        </Link>
                    </div>
                </section>
            ) : (
                <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-160 text-left">
                            <caption className="sr-only">
                                Your stand applications
                            </caption>
                            <thead className="border-b border-slate-200 bg-slate-50/80">
                                <tr className="text-xs font-semibold tracking-wide text-slate-500 uppercase">
                                    <th scope="col" className="px-5 py-4">
                                        Event
                                    </th>
                                    <th scope="col" className="px-5 py-4">
                                        Stand
                                    </th>
                                    <th scope="col" className="px-5 py-4">
                                        Status
                                    </th>
                                    <th scope="col" className="px-5 py-4">
                                        Submitted
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-5 py-4 text-right"
                                    >
                                        <span className="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200">
                                {applications.map((application) => {
                                    const status =
                                        statusStyles[application.status];

                                    return (
                                        <tr
                                            key={application.id}
                                            className="transition-colors hover:bg-blue-50/40"
                                        >
                                            <td className="px-5 py-4 font-bold text-blue-700 underline">
                                                <Link
                                                    href={show(application.id)}
                                                >
                                                    {application.event.name}
                                                </Link>
                                            </td>
                                            <td className="px-5 py-4 text-sm text-slate-600">
                                                {application.stand.label}
                                            </td>
                                            <td className="px-5 py-4">
                                                <span
                                                    className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ${status.badge}`}
                                                >
                                                    <span
                                                        aria-hidden="true"
                                                        className={`size-1.5 rounded-full ${status.dot}`}
                                                    />
                                                    {status.label}
                                                </span>
                                            </td>
                                            <td className="px-5 py-4 text-sm whitespace-nowrap text-slate-600">
                                                {formatDate(
                                                    application.submitted_at,
                                                )}
                                            </td>
                                            <td className="px-5 py-4 text-right">
                                                <Link
                                                    href={show(application.id)}
                                                    className={buttonVariants({
                                                        variant: 'ghost',
                                                        size: 'sm',
                                                    })}
                                                >
                                                    <EyeIcon aria-hidden="true" />
                                                    View application
                                                    <span className="sr-only">
                                                        for{' '}
                                                        {application.event.name}
                                                    </span>
                                                </Link>
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}
        </div>
    );
}
