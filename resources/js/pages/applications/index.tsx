import { show } from "@/actions/App/Http/Controllers/ApplicationController";
import { index } from "@/actions/App/Http/Controllers/EventController";
import { formatDate } from "@/lib/utils";
import { ApplicationType } from "@/types/event";
import { Link } from "@inertiajs/react";

type Props = {
    applications: ApplicationType[];
};

const statusStyles: Record<
    ApplicationType["status"],
    { label: string; badge: string; dot: string }
> = {
    pending: {
        label: "Pending",
        badge: "bg-amber-50 text-amber-800 ring-amber-600/20",
        dot: "bg-amber-500",
    },
    approved: {
        label: "Approved",
        badge: "bg-emerald-50 text-emerald-800 ring-emerald-600/20",
        dot: "bg-emerald-500",
    },
    rejected: {
        label: "Rejected",
        badge: "bg-red-50 text-red-800 ring-red-600/20",
        dot: "bg-red-500",
    },
};

export default function IndexApplicationPage({ applications }: Props) {
    return (
        <div>
            <header className="mb-8">
                <h1 className="text-3xl font-bold tracking-tight">
                    My applications
                </h1>
                <p className="text-muted-foreground mt-2 max-w-xl text-sm">
                    Track the stands you've applied for and see whether the
                    organizer has replied.
                </p>
            </header>

            {applications.length === 0 ? (
                <section className="border-border flex flex-col items-center rounded-2xl border border-dashed px-6 py-20 text-center">
                    <div
                        aria-hidden="true"
                        className="bg-muted text-muted-foreground mb-6 flex size-16 items-center justify-center rounded-full"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            className="size-8"
                        >
                            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" />
                            <path d="M14 3v5h5" />
                            <path d="M9 13h6M9 17h4" />
                        </svg>
                    </div>
                    <h2 className="text-xl font-semibold">
                        You haven't applied to any events yet
                    </h2>
                    <p className="text-muted-foreground mt-2 max-w-sm text-sm">
                        Pick an event, choose a stand, and send your
                        application. It will show up here once it's submitted.
                    </p>
                    <Link
                        href={index()}
                        className="bg-primary text-primary-foreground focus-visible:ring-ring mt-8 rounded-xl px-5 py-3 text-sm font-semibold shadow-sm transition hover:opacity-90 focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none"
                    >
                        Browse events
                    </Link>
                </section>
            ) : (
                <div className="border-border overflow-x-auto rounded-2xl border">
                    <table className="w-full min-w-160 text-left text-sm">
                        <caption className="sr-only">
                            Your stand applications
                        </caption>
                        <thead className="bg-muted/50 text-muted-foreground border-border border-b">
                            <tr>
                                <th
                                    scope="col"
                                    className="px-6 py-3 font-medium"
                                >
                                    Event and stand
                                </th>
                                <th
                                    scope="col"
                                    className="px-6 py-3 font-medium"
                                >
                                    Status
                                </th>
                                <th
                                    scope="col"
                                    className="px-6 py-3 font-medium"
                                >
                                    Submitted
                                </th>
                                <th
                                    scope="col"
                                    className="px-6 py-3 text-right font-medium"
                                >
                                    <span className="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-border divide-y">
                            {applications.map((application) => {
                                const status = statusStyles[application.status];

                                return (
                                    <tr
                                        key={application.id}
                                        className="hover:bg-muted/40 transition-colors"
                                    >
                                        <td className="px-6 py-4">
                                            <Link
                                                href={show(application.id)}
                                                className="focus-visible:ring-ring rounded font-semibold hover:underline focus-visible:ring-2 focus-visible:outline-none"
                                            >
                                                {application.event.name}
                                            </Link>
                                            <div className="mt-0.5">
                                                <Link
                                                    href={show(application.id)}
                                                    className="text-muted-foreground focus-visible:ring-ring rounded hover:underline focus-visible:ring-2 focus-visible:outline-none"
                                                >
                                                    Stand{" "}
                                                    {application.stand.label}
                                                </Link>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4">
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
                                        <td className="text-muted-foreground px-6 py-4 whitespace-nowrap">
                                            {formatDate(
                                                application.submitted_at,
                                            )}
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <Link
                                                href={show(application.id)}
                                                className="border-border hover:bg-muted focus-visible:ring-ring inline-flex rounded-lg border px-3 py-1.5 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:outline-none"
                                            >
                                                View application
                                            </Link>
                                        </td>
                                    </tr>
                                );
                            })}
                        </tbody>
                    </table>
                </div>
            )}
        </div>
    );
}
