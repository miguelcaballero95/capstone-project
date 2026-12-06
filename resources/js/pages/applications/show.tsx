import { index } from "@/actions/App/Http/Controllers/ApplicationController";
import { show as showEvent } from "@/actions/App/Http/Controllers/EventController";
import { buttonVariants } from "@/components/ui/button";
import { formatDate } from "@/lib/utils";
import { ApplicationType } from "@/types/event";
import { Link } from "@inertiajs/react";
import { ArrowLeftIcon, InfoIcon, PencilIcon, Trash2Icon } from "lucide-react";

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

export default function ShowApplicationPage({ application }: Props) {
    const status = statusStyles[application.status];
    console.log("application", application);

    return (
        <div className="space-y-8">
            <Link
                href={index()}
                className={
                    buttonVariants({ size: "sm", variant: "ghost" }) +
                    " text-primary"
                }
            >
                <ArrowLeftIcon aria-hidden="true" />
                Back to my applications
            </Link>

            <header className="flex items-start justify-between gap-4">
                <div className="space-y-3">
                    <span
                        className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ${status.badge}`}
                    >
                        <span
                            aria-hidden="true"
                            className={`size-1.5 rounded-full ${status.dot}`}
                        />
                        {status.label}
                    </span>
                    <h1 className="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        <Link
                            href={showEvent(application.event.id)}
                            className="underline-offset-4 hover:underline"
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
                            className={buttonVariants({
                                variant: "outline",
                                size: "icon-lg",
                            })}
                        >
                            <PencilIcon aria-hidden="true" />
                        </Link>
                        <Link
                            href="#"
                            aria-label="Delete application"
                            title="Delete application"
                            className={buttonVariants({
                                variant: "destructive",
                                size: "icon-lg",
                            })}
                        >
                            <Trash2Icon aria-hidden="true" />
                        </Link>
                    </div>
                )}
            </header>

            {application.status === "approved" && (
                <div
                    role="note"
                    className="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-4 text-sm leading-6 text-slate-700"
                >
                    <InfoIcon
                        aria-hidden="true"
                        className="mt-0.5 size-4 shrink-0 text-blue-700"
                    />
                    <p>
                        If you have a question or want to change or cancel the
                        application, contact the organizer directly.
                    </p>
                </div>
            )}

            <dl className="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        Stand
                    </dt>
                    <dd className="font-bold text-slate-950">
                        {application.stand.label}
                    </dd>
                </div>
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        Submitted
                    </dt>
                    <dd className="text-slate-600">
                        {formatDate(application.submitted_at)}
                    </dd>
                </div>
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        Your message
                    </dt>
                    <dd className="max-w-prose leading-7 whitespace-pre-line text-slate-600">
                        {application.message}
                    </dd>
                </div>
            </dl>
        </div>
    );
}
