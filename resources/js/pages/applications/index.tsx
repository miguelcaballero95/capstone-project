import { show } from "@/actions/App/Http/Controllers/ApplicationController";
import { ApplicationStatus } from "@/components/applications/application-status";
import { EmptyApplications } from "@/components/applications/empty-applications";
import { SuccessAlert } from "@/components/shared/alerts/success";
import { buttonVariants } from "@/components/ui/button";
import { Application } from "@/types/event";
import { Head, Link, usePage } from "@inertiajs/react";
import { EyeIcon } from "lucide-react";

type Props = {
    applications: Application[];
};

export default function IndexApplicationPage({ applications }: Props) {
    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === "organizer";

    return (
        <div className="space-y-8">
            <Head title="Applications" />
            <header>
                <h1 className="text-2xl font-bold tracking-tight">
                    Applications
                </h1>
                <p className="mt-2 max-w-xl text-sm text-slate-600">
                    {isOrganizer
                        ? "See the applications you've received for your stands."
                        : "Track the stands you've applied for and see whether the organizer has replied."}
                </p>
            </header>
            <SuccessAlert />
            {applications.length === 0 ? (
                <EmptyApplications isOrganizer={isOrganizer} />
            ) : (
                <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-160 text-left">
                            <caption className="sr-only">
                                Stand applications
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
                                                <ApplicationStatus
                                                    applicationStatus={
                                                        application.status
                                                    }
                                                />
                                            </td>
                                            <td className="px-5 py-4 text-sm whitespace-nowrap text-slate-600">
                                                {application.submitted_at}
                                            </td>
                                            <td className="px-5 py-4 text-right">
                                                <Link
                                                    href={show(application.id)}
                                                    className={buttonVariants({
                                                        variant: "ghost",
                                                        size: "sm",
                                                    })}
                                                >
                                                    <EyeIcon aria-hidden="true" />
                                                    View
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
