import { index } from "@/actions/App/Http/Controllers/ApplicationController";
import { show as showEvent } from "@/actions/App/Http/Controllers/EventController";
import { formatDate } from "@/lib/utils";
import { ApplicationType } from "@/types/event";
import { Link } from "@inertiajs/react";
import { ArrowLeftIcon, PencilIcon, Trash2Icon } from "lucide-react";

type Props = {
    application: ApplicationType;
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

const actionClasses =
    "border-border text-muted-foreground hover:bg-muted focus-visible:ring-ring inline-flex size-10 items-center justify-center rounded-xl border transition-colors focus-visible:ring-2 focus-visible:outline-none";

export default function ShowApplicationPage({ application }: Props) {
    const status = statusStyles[application.status];

    return (
        <div className="">
            <Link
                href={index()}
                className="text-muted-foreground hover:text-foreground focus-visible:ring-ring mb-6 inline-flex items-center gap-1.5 rounded text-sm transition-colors focus-visible:ring-2 focus-visible:outline-none"
            >
                <ArrowLeftIcon aria-hidden="true" className="size-4" />
                My applications
            </Link>

            <header className="mb-8 flex items-start justify-between gap-4">
                <div>
                    <span
                        className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ${status.badge}`}
                    >
                        <span
                            aria-hidden="true"
                            className={`size-1.5 rounded-full ${status.dot}`}
                        />
                        {status.label}
                    </span>
                    <h1 className="mt-3 text-3xl font-bold tracking-tight text-balance">
                        <Link
                            href={showEvent(application.event.id)}
                            className="focus-visible:ring-ring rounded underline-offset-4 hover:underline focus-visible:ring-2 focus-visible:outline-none"
                        >
                            {application.event.name}
                        </Link>
                    </h1>
                </div>

                {application.status === "pending" && (
                    <div className="flex shrink-0 gap-2">
                        <Link
                            href="#"
                            aria-label="Edit application"
                            title="Edit application"
                            className={actionClasses}
                        >
                            <PencilIcon aria-hidden="true" className="size-4" />
                        </Link>
                        <Link
                            href="#"
                            aria-label="Delete application"
                            title="Delete application"
                            className={`${actionClasses} hover:border-red-200 hover:bg-red-50 hover:text-red-700`}
                        >
                            <Trash2Icon aria-hidden="true" className="size-4" />
                        </Link>
                    </div>
                )}
            </header>

            <dl className="border-border divide-border divide-y rounded-2xl border">
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-muted-foreground text-sm">Stand</dt>
                    <dd className="text-lg font-semibold">
                        {application.stand.label}
                    </dd>
                </div>
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-muted-foreground text-sm">Submitted</dt>
                    <dd>{formatDate(application.submitted_at)}</dd>
                </div>
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-muted-foreground text-sm">
                        Your message
                    </dt>
                    <dd className="leading-relaxed whitespace-pre-line">
                        {application.message}
                    </dd>
                </div>
            </dl>
        </div>
    );
}
