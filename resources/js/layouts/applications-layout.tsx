import {
    destroy,
    edit,
} from "@/actions/App/Http/Controllers/ApplicationController";
import { ApplicationStatus } from "@/components/applications/application-status";
import { EventSidebar } from "@/components/events/event-sidebar";
import { SuccessAlert } from "@/components/shared/alerts/success";
import { Button, buttonVariants } from "@/components/ui/button";
import { Form, Link, usePage } from "@inertiajs/react";
import { Pencil, Ruler, Store, Ticket, Trash } from "lucide-react";
import { PropsWithChildren } from "react";

type Props = {
    isShowPage?: boolean;
    isEditPage?: boolean;
    isCreatePage?: boolean;
};

export default function ApplicationsLayout({
    isShowPage = false,
    isEditPage = false,
    isCreatePage = false,
    children,
}: PropsWithChildren<Props>) {
    const { event, stand, application, auth } = usePage().props;
    const isOrganizer = auth.user.role === "organizer";
    return (
        <div className="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[380px_1fr] lg:items-start">
            <EventSidebar event={event} />
            <div className="space-y-6">
                <header className="flex flex-wrap items-start justify-between gap-4">
                    <h1 className="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        {application
                            ? "Application details"
                            : "Apply for stand " + stand.label}
                    </h1>
                    {!isOrganizer &&
                        isShowPage &&
                        application.status === "pending" && (
                            <div className="flex shrink-0 flex-wrap items-center gap-2">
                                <Link
                                    href={edit(application.id)}
                                    type="button"
                                    data-test="edit-application-button"
                                    className={buttonVariants({
                                        variant: "secondary",
                                        size: "lg",
                                    })}
                                >
                                    <Pencil aria-hidden="true" />
                                    Edit application
                                </Link>
                                <Form {...destroy.form(application.id)}>
                                    <Button
                                        type="submit"
                                        variant="destructive"
                                        size="lg"
                                        data-test="delete-application-button"
                                    >
                                        <Trash aria-hidden="true" />
                                        Delete application
                                    </Button>
                                </Form>
                            </div>
                        )}
                </header>
                <SuccessAlert />
                <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p className="mb-4 flex items-center gap-1.5 border-b border-slate-100 pb-3 text-sm font-semibold text-slate-600">
                        <Ticket
                            className="size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        {event.name}
                    </p>
                    <div className="flex items-start gap-3">
                        <div className="flex size-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <Store className="size-5" aria-hidden="true" />
                        </div>
                        <div className="min-w-0 flex-1">
                            <div className="flex items-start justify-between gap-3">
                                <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                                    {stand.label}
                                </h2>
                                {stand.size && (
                                    <span className="flex shrink-0 items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                        <Ruler
                                            className="size-3"
                                            aria-hidden="true"
                                        />
                                        {stand.size}
                                    </span>
                                )}
                            </div>
                            {stand.description && (
                                <p className="mt-2 max-w-prose text-sm leading-6 text-slate-600">
                                    {stand.description}
                                </p>
                            )}
                        </div>
                    </div>
                </section>

                <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <p className="mb-4">
                        <ApplicationStatus
                            applicationStatus={application.status}
                        />
                    </p>
                    {children}
                </section>
            </div>
        </div>
    );
}
